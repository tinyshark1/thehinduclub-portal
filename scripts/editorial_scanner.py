"""
TheHindu.Club — Autonomous Daily Editorial Scanner Bot (P2-2)
=============================================================
Autonomous scanner that:
1. Verifies the emergency kill switch (`scratch/kill_switch.txt`).
2. Fetches The Hindu editorial section public page (no login required).
3. Uses Multi-Provider AI Engine (model: `claude-3-5-haiku-20241022` / multi-provider) to synthesize:
   - GS paper tag (GS1 / GS2 / GS3 / GS4)
   - Exam relevance (UPSC / UPPSC / BPSC / SSC / Banking)
   - 2-line "why read" syllabus anchor note
   - Read / skip recommendation (MUST_READ / SKIP)
4. Posts result to WordPress via REST API as a DRAFT post:
   - Post type: 'post'
   - Category: 'what-to-read'
   - Status: 'draft'
   - Post meta: thc_read_items, thc_skip_items, state_psc_angle
5. Robust retry logic: on failure, waits 60s and retries once (re-checking kill switch).
6. Logs run results to `scratch/health_report.json` (appends, keeping last 30).
7. Logs persistent errors to `scratch/autonomous_incidents.json`.

Security:
- All credentials read from environment variables: CLAUDE_API_KEY, WP_APP_PASSWORD, WP_USERNAME, WP_URL.
- Zero hardcoded credentials or API tokens.

Usage:
  python scripts/editorial_scanner.py
  python scripts/editorial_scanner.py --preview
  python scripts/editorial_scanner.py --retry-wait 2
"""

import os
import sys
import time
import json
import re
import html
import traceback
import argparse
from pathlib import Path
from datetime import datetime, timezone, timedelta
from typing import List, Dict, Any, Optional, Tuple

import requests
from bs4 import BeautifulSoup
try:
    import feedparser
except ImportError:
    feedparser = None


def fetch_hindi_editorial_articles() -> List[Dict[str, str]]:
    """
    Fetch genuine editorial and opinion articles from official Hindi broadsheet RSS feeds:
    - Amar Ujala: https://www.amarujala.com/rss/opinion.xml (fallback editors-pick.xml)
    - Dainik Bhaskar: https://www.bhaskar.com/rss-feed/1061/ (fallback category-1061.xml)

    If a feed fails, skips it and logs it; never fills in fake or invented items.
    """
    if not feedparser:
        print("[HINDI FEEDS] ⚠️ feedparser not installed; skipping Hindi feeds.")
        return []

    headers = {
        "User-Agent": (
            "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
            "AppleWebKit/537.36 (KHTML, like Gecko) "
            "Chrome/124.0.0.0 Safari/537.36"
        ),
        "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
    }
    articles: List[Dict[str, str]] = []

    # 1. Amar Ujala Opinion RSS
    au_urls = [
        "https://www.amarujala.com/rss/opinion.xml",
        "https://www.amarujala.com/rss/editors-pick.xml",
    ]
    au_fetched = False
    for url in au_urls:
        try:
            r = requests.get(url, headers=headers, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    if title and link and len(title) > 10:
                        articles.append({
                            "title": title,
                            "url": link,
                            "source": "Amar Ujala",
                        })
                        count += 1
                        if count >= 3:
                            break
                if count > 0:
                    print(f"[HINDI FEEDS] ✅ Amar Ujala RSS: fetched {count} genuine editorial articles.")
                    au_fetched = True
                    break
        except Exception as e:
            print(f"[HINDI FEEDS] ⚠️ Amar Ujala feed ({url}) error: {sanitize_error_message(str(e))}")

    if not au_fetched:
        print("[HINDI FEEDS] ⚠️ Amar Ujala feed failed or returned 0 entries; skipping without filler.")

    # 2. Dainik Bhaskar National / Editorial RSS
    db_urls = [
        "https://www.bhaskar.com/rss-feed/1061/",
        "https://www.bhaskar.com/rss-v1--category-1061.xml",
    ]
    db_fetched = False
    for url in db_urls:
        try:
            r = requests.get(url, headers=headers, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    if title and link and len(title) > 10:
                        articles.append({
                            "title": title,
                            "url": link,
                            "source": "Dainik Bhaskar",
                        })
                        count += 1
                        if count >= 3:
                            break
                if count > 0:
                    print(f"[HINDI FEEDS] ✅ Dainik Bhaskar RSS: fetched {count} genuine articles.")
                    db_fetched = True
                    break
        except Exception as e:
            print(f"[HINDI FEEDS] ⚠️ Dainik Bhaskar feed ({url}) error: {sanitize_error_message(str(e))}")

    if not db_fetched:
        print("[HINDI FEEDS] ⚠️ Dainik Bhaskar feed failed or returned 0 entries; skipping without filler.")

    return articles

# Ensure Windows console handles UTF-8 gracefully without charmap exceptions
if sys.platform == "win32":
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

# Paths
ROOT_DIR = Path(__file__).resolve().parent.parent
SCRATCH_DIR = ROOT_DIR / "scratch"
KILL_SWITCH_FILE = SCRATCH_DIR / "kill_switch.txt"
HEALTH_REPORT_FILE = SCRATCH_DIR / "health_report.json"
INCIDENTS_FILE = SCRATCH_DIR / "autonomous_incidents.json"

# Import bot model constant from config
try:
    from config import EDITORIAL_BOT_MODEL
except ImportError:
    try:
        from scripts.config import EDITORIAL_BOT_MODEL
    except ImportError:
        EDITORIAL_BOT_MODEL = os.environ.get("EDITORIAL_BOT_MODEL", "claude-3-5-haiku-20241022")

try:
    from ai_client import get_ai_client, VALID_GS_TAGS, VALID_EXAM_TAGS, sanitize_error_message
except ImportError:
    try:
        from scripts.ai_client import get_ai_client, VALID_GS_TAGS, VALID_EXAM_TAGS, sanitize_error_message
    except ImportError:
        VALID_GS_TAGS = {"GS1", "GS2", "GS3", "GS4"}
        VALID_EXAM_TAGS = {"UPSC", "UPPSC", "BPSC", "SSC"}
        get_ai_client = None
        sanitize_error_message = lambda x: str(x)

# IST Timezone (UTC + 5:30)
IST = timezone(timedelta(hours=5, minutes=30))


def check_kill_switch() -> bool:
    """
    Check if the emergency kill switch is engaged.
    If scratch/kill_switch.txt exists, halts all bot execution immediately.
    """
    if KILL_SWITCH_FILE.exists():
        print(f"[KILL SWITCH] Active! '{KILL_SWITCH_FILE}' detected. Aborting execution.")
        return True
    return False


def log_run_to_health_report(entry: Dict[str, Any]) -> None:
    """
    Append an execution entry to scratch/health_report.json, maintaining
    a rolling window of the last 30 entries.
    """
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    history: List[Dict[str, Any]] = []

    if entry.get("error"):
        entry["error"] = sanitize_error_message(entry["error"])

    if HEALTH_REPORT_FILE.exists():
        try:
            with open(HEALTH_REPORT_FILE, "r", encoding="utf-8") as f:
                content = json.load(f)
                if isinstance(content, list):
                    history = content
        except Exception as e:
            print(f"[HEALTH] Warning: Could not read existing health report: {e}")

    history.append(entry)
    # Maintain last 30 runs
    trimmed = history[-30:]

    try:
        with open(HEALTH_REPORT_FILE, "w", encoding="utf-8") as f:
            json.dump(trimmed, f, indent=2, ensure_ascii=False)
        print(f"[HEALTH] Logged run to '{HEALTH_REPORT_FILE}' (history depth: {len(trimmed)})")
    except Exception as e:
        print(f"[HEALTH] Error saving health report: {e}")


def log_autonomous_incident(incident: Dict[str, Any]) -> None:
    """
    Log an error incident with traceback to scratch/autonomous_incidents.json.
    """
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
    incidents: List[Dict[str, Any]] = []

    if incident.get("error"):
        incident["error"] = sanitize_error_message(incident["error"])
    if incident.get("traceback"):
        incident["traceback"] = sanitize_error_message(incident["traceback"])

    if INCIDENTS_FILE.exists():
        try:
            with open(INCIDENTS_FILE, "r", encoding="utf-8") as f:
                content = json.load(f)
                if isinstance(content, list):
                    incidents = content
        except Exception as e:
            print(f"[INCIDENT] Warning: Could not read existing incidents log: {e}")

    incidents.append(incident)
    # Keep last 50 incidents
    trimmed = incidents[-50:]

    try:
        with open(INCIDENTS_FILE, "w", encoding="utf-8") as f:
            json.dump(trimmed, f, indent=2, ensure_ascii=False)
        print(f"[INCIDENT] Fatal error logged to '{INCIDENTS_FILE}'")
    except Exception as e:
        print(f"[INCIDENT] Error saving incident log: {e}")


def fetch_public_editorial_headlines() -> List[Dict[str, str]]:
    """
    Fetch editorial headlines from The Hindu public editorial section.
    Requires no login — parses publicly accessible headlines and URLs.
    If fewer than 3 headlines are found, raises an error so retry & incident logging kick in.
    """
    url = "https://www.thehindu.com/opinion/editorial/"
    headers = {
        "User-Agent": (
            "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
            "AppleWebKit/537.36 (KHTML, like Gecko) "
            "Chrome/124.0.0.0 Safari/537.36 (TheHinduClub/2.2 Bot)"
        ),
        "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
        "Accept-Language": "en-US,en;q=0.9",
    }

    print(f"[SCRAPER] Fetching public editorial headlines from: {url}")
    headlines: List[Dict[str, str]] = []

    try:
        resp = requests.get(url, headers=headers, timeout=20)
        if resp.status_code == 200:
            soup = BeautifulSoup(resp.text, "html.parser")

            # Look for article headline blocks in opinion/editorial listing
            candidate_links = soup.select(
                "h3.title a, h2.title a, .element a.sub-title, div.story-card-news a, .editorial-card a, h1.title a"
            )

            seen_titles = set()
            for link in candidate_links:
                title = link.get_text(strip=True)
                href = link.get("href", "")
                if not href.startswith("http"):
                    href = f"https://www.thehindu.com{href}"

                # Filter editorial headlines: exclude generic navs, short text, or duplicates
                if title and len(title) > 20 and title not in seen_titles:
                    # Ignore section labels
                    if any(x in title.lower() for x in ["editorial", "comment", "opinion", "read more", "letters"]):
                        continue
                    seen_titles.add(title)
                    headlines.append({"title": title, "url": href})
                    if len(headlines) >= 6:
                        break

            # Fallback CSS selectors if page structure altered
            if len(headlines) < 3:
                for a_tag in soup.find_all("a", href=True):
                    href = a_tag["href"]
                    if "/opinion/editorial/" in href and not href.endswith("/editorial/"):
                        title = a_tag.get_text(strip=True)
                        if title and len(title) > 20 and title not in seen_titles:
                            seen_titles.add(title)
                            full_url = href if href.startswith("http") else f"https://www.thehindu.com{href}"
                            headlines.append({"title": title, "url": full_url})
                            if len(headlines) >= 6:
                                break
                    if len(headlines) >= 6:
                        break

            print(f"[SCRAPER] Successfully extracted {len(headlines)} public editorial headlines.")
        else:
            print(f"[SCRAPER] Warning: Server responded with status {resp.status_code}.")
    except Exception as e:
        print(f"[SCRAPER] Network or parsing exception: {e}")

    # If fewer than 3 headlines found, raise an error so retry and incident logging kick in.
    if len(headlines) < 3:
        raise RuntimeError(
            f"Insufficient public editorial headlines scraped from The Hindu: found {len(headlines)}, expected >= 3. "
            "Raising error to trigger automatic retry and incident logging."
        )

    return headlines


def analyze_headlines_with_ai(headlines: List[Dict[str, str]]) -> Tuple[List[Dict[str, Any]], str]:
    """Analyze editorial headlines using the multi-provider provider-agnostic AI client."""
    claude_key = os.environ.get("CLAUDE_API_KEY") or os.environ.get("ANTHROPIC_API_KEY", "")
    openrouter_key = os.environ.get("OPENROUTER_API_KEY", "")
    deepseek_key = os.environ.get("DEEPSEEK_API_KEY", "")
    gemini_key = os.environ.get("GEMINI_API_KEY", "")

    if not any([claude_key, openrouter_key, deepseek_key, gemini_key]):
        raise RuntimeError("CLAUDE_API_KEY is missing or not configured in environment. Cannot synthesize editorial blueprint without AI engine.")

    headlines_text = "\n".join([f"- {h['title']}" for h in headlines])
    
    prompt = (
        "You are the senior editorial director for The Hindu Club (thehindu.club), an authoritative civil services preparation portal.\n"
        "Analyze these daily editorial headlines from The Hindu:\n\n"
        f"{headlines_text}\n\n"
        "For each headline, generate a structured analysis with the following fields:\n"
        "1. 'headline': Exact headline text\n"
        "2. 'gs_tag': GS paper mapping ('GS1', 'GS2', 'GS3', or 'GS4')\n"
        "3. 'exams': List of relevant exams from ['UPSC', 'UPPSC', 'BPSC', 'SSC']. Tag an exam only if the topic is in that exam's syllabus, else []\n"
        "4. 'notes_hi': 2 lines in Hindi (Devanagari script) summarizing key statutory provisions, constitutional articles, or governance dilemmas\n"
        "5. 'notes_en': Exactly 2 lines in English with the same facts, constitutional articles, and provisions as the Hindi notes\n"
        "6. 'why_read': English summary of core examination anchors (kept for compatibility)\n"
        "7. 'duration': Estimated reading time ('8m', '10m', '12m')\n"
        "8. 'recommendation': 'MUST_READ' for high-yield examination topics, or 'SKIP' for purely partisan politics, crime, sports, or entertainment\n"
        "9. 'state_psc_angle': 1-2 lines on specific relevance to UPPSC / BPSC / MPPSC syllabus or state governance if applicable, else empty string\n\n"
        "Respond ONLY with a valid JSON array of objects. Do not include markdown code block backticks if possible, or wrap cleanly in ```json."
    )

    client = get_ai_client() if get_ai_client else None
    if client:
        data, provider, model = client.generate_json_with_fallback(
            prompt=prompt,
            schema_type="headline_analysis",
            bot_name="editorial_scanner",
            allowed_gs=VALID_GS_TAGS,
            allowed_exams=VALID_EXAM_TAGS,
        )
        if not data or not isinstance(data, list) or len(data) == 0:
            raise RuntimeError("AI client failed to provide usable analysis across all configured providers and models.")
        
        # Map back source and url from original headlines
        headline_map = {h["title"].strip().lower(): h for h in headlines}
        for item in data:
            h_text = (item.get("headline") or "").strip().lower()
            matched = headline_map.get(h_text)
            if not matched:
                for title_key, orig in headline_map.items():
                    if title_key in h_text or h_text in title_key:
                        matched = orig
                        break
            if matched:
                item["url"] = matched.get("url", "")
                item["source"] = matched.get("source", "The Hindu")
            else:
                item.setdefault("source", "The Hindu")
                item.setdefault("url", "")

        print(f"[AI] Successfully analyzed {len(data)} headlines using model '{model}' ({provider}).")
        return data, model or EDITORIAL_BOT_MODEL

    raise RuntimeError("Multi-provider AI client not available.")


_LAST_MODEL_USED: str = ""

def analyze_headlines_with_claude(headlines: List[Dict[str, str]]) -> List[Dict[str, Any]]:
    """Legacy compatibility function for analyze_headlines_with_ai."""
    global _LAST_MODEL_USED
    data, model = analyze_headlines_with_ai(headlines)
    _LAST_MODEL_USED = model
    return data


def build_editorial_post_html(date_str: str, analyzed_items: List[Dict[str, Any]]) -> str:
    """Build high-yield HTML content for the What to Read draft post with proper HTML escaping."""
    must_reads = [x for x in analyzed_items if x.get("recommendation") == "MUST_READ"]
    skips = [x for x in analyzed_items if x.get("recommendation") == "SKIP"]

    # Rule 2.b: Check if any items have non-empty exam tags
    has_any_exams = any(
        (isinstance(x.get("exams"), list) and len(x.get("exams")) > 0) or
        (isinstance(x.get("exam_relevance"), str) and x.get("exam_relevance").strip() and x.get("exam_relevance").strip() != "[]") or
        (isinstance(x.get("exams"), str) and x.get("exams").strip() and x.get("exams").strip() != "[]")
        for x in must_reads
    )

    html_parts = [
        f'<div class="reading-plan-header" style="background:#f8fafc; border:1.5px solid #cbd5e1; border-left:5px solid #046A38; border-radius:10px; padding:16px 20px; margin-bottom:24px;">',
        f'  <h2 style="margin:0 0 8px 0; color:#0A192F; font-family:Georgia, serif; font-size:18px;">🎯 Sovereign Daily Reading Blueprint — {html.escape(date_str)}</h2>',
        f'  <p style="margin:0; color:#475569; font-size:13px; line-height:1.5;">',
        f'    Automated syllabus triage for UPSC CSE, State PSC (UPPSC, BPSC), and competitive examinations. Synthesized daily at 07:00 AM IST.',
        f'  </p>',
        f'</div>',
        f'',
        f'<h3 style="color:#046A38; font-family:Georgia, serif; border-bottom:2px solid #046A38; padding-bottom:6px;">📖 What to Read Today ({len(must_reads)} High-Yield Analyses)</h3>',
        f'<div style="overflow-x:auto; margin-bottom:24px;">',
        f'  <table style="width:100%; border-collapse:collapse; font-size:13px; text-align:left;">',
        f'    <thead>',
        f'      <tr style="background:#0A192F; color:#ffffff;">',
        f'        <th style="padding:10px; border:1px solid #1e293b;">Editorial Headline</th>',
        f'        <th style="padding:10px; border:1px solid #1e293b; width:75px;">GS Paper</th>',
    ]

    # Rule 2.b: No exam cell when empty
    if has_any_exams:
        html_parts.append(f'        <th style="padding:10px; border:1px solid #1e293b; width:130px;">Target Exam</th>')

    html_parts.extend([
        f'        <th style="padding:10px; border:1px solid #1e293b;">Why Read (Syllabus Anchor)</th>',
        f'      </tr>',
        f'    </thead>',
        f'    <tbody>',
    ])

    for item in must_reads:
        h_headline = html.escape(str(item.get("headline", "")))
        h_gs_tag = html.escape(str(item.get("gs_tag", "")))

        # Exam text parsing
        exam_val = item.get("exams") or item.get("exam_relevance")
        if isinstance(exam_val, list):
            exam_text = ", ".join(str(e) for e in exam_val if e)
        else:
            exam_text = str(exam_val or "").strip()
            if exam_text == "[]":
                exam_text = ""
        h_exam = html.escape(exam_text)

        # Rule 2.a: Notes Hindi-first (Devanagari summary first, English below), same facts in both
        notes_hi = item.get("notes_hi") or ""
        notes_en = item.get("notes_en") or item.get("why_read") or ""

        if not notes_hi and item.get("why_read"):
            why_text = item.get("why_read", "")
            has_devanagari = any("\u0900" <= ch <= "\u097F" for ch in why_text)
            if has_devanagari and "\n" in why_text:
                parts = why_text.split("\n", 1)
                notes_hi = parts[0].strip()
                notes_en = parts[1].strip()
            elif has_devanagari:
                notes_hi = why_text
                notes_en = ""
            else:
                notes_en = why_text

        h_notes_hi = html.escape(str(notes_hi).strip())
        h_notes_en = html.escape(str(notes_en).strip())

        notes_parts = []
        if h_notes_hi:
            notes_parts.append(f'<div class="notes-hi" style="font-weight:600; color:#0f172a; margin-bottom:6px; line-height:1.5;">{h_notes_hi}</div>')
        if h_notes_en:
            notes_parts.append(f'<div class="notes-en" style="font-size:12px; color:#475569; line-height:1.4;">{h_notes_en}</div>')
        notes_rendered = "".join(notes_parts) if notes_parts else "—"

        # Check source and link
        item_url = item.get("url", "")
        item_source = item.get("source", "The Hindu")
        if item_url:
            headline_link = f'<a href="{html.escape(item_url)}" target="_blank" rel="noopener noreferrer" style="color:#0A192F; text-decoration:underline;">{h_headline}</a>'
        else:
            headline_link = h_headline
        source_label = f'<span style="display:inline-block; margin-top:4px; font-size:11px; color:#64748b; font-weight:normal;">Source: <strong>{html.escape(item_source)}</strong></span>'

        row_cells = [
            f'      <tr style="border-bottom:1px solid #e2e8f0;">',
            f'        <td style="padding:10px; border:1px solid #e2e8f0; font-weight:bold; color:#0A192F;">{headline_link}<br/>{source_label}</td>',
            f'        <td style="padding:10px; border:1px solid #e2e8f0; font-family:monospace; color:#046A38; font-weight:bold;">{h_gs_tag}</td>',
        ]
        if has_any_exams:
            exam_cell_content = h_exam if h_exam else '<span style="color:#94a3b8; font-style:italic;">—</span>'
            row_cells.append(f'        <td style="padding:10px; border:1px solid #e2e8f0; font-size:12px; color:#475569;">{exam_cell_content}</td>')

        row_cells.extend([
            f'        <td style="padding:10px; border:1px solid #e2e8f0; color:#334155; line-height:1.5;">{notes_rendered}</td>',
            f'      </tr>',
        ])
        html_parts.extend(row_cells)

    html_parts.extend([
        f'    </tbody>',
        f'  </table>',
        f'</div>',
    ])

    if skips:
        html_parts.extend([
            f'<h3 style="color:#991b1b; font-family:Georgia, serif; margin-top:28px; border-bottom:2px solid #ef4444; padding-bottom:6px;">🛑 Zero-Yield Filter: What to Skip Today</h3>',
            f'<div style="background:#fff1f2; border:1px solid #fecdd3; border-radius:10px; padding:14px 18px; margin-bottom:24px;">',
            f'  <ul style="margin:0; padding-left:20px; font-size:13px; color:#881337; line-height:1.6;">',
        ])
        for s in skips:
            s_head = html.escape(str(s.get("headline", "")))
            s_why = html.escape(str(s.get("why_read", "")))
            html_parts.append(f'    <li><strong>{s_head}</strong> — {s_why}</li>')
        html_parts.extend([
            f'  </ul>',
            f'</div>',
        ])

    state_angles = [html.escape(str(x["state_psc_angle"])) for x in must_reads if x.get("state_psc_angle")]
    if state_angles:
        html_parts.extend([
            f'<div style="background:#eff6ff; border:1px solid #bfdbfe; border-left:4px solid #2563eb; border-radius:8px; padding:14px 18px; margin-top:20px;">',
            f'  <h4 style="margin:0 0 6px 0; color:#1e40af; font-family:Georgia, serif; font-size:14px;">🏛️ State PSC Syllabus Cross-Reference (UPPSC / BPSC / MPPSC)</h4>',
            f'  <p style="margin:0; font-size:13px; color:#1e3a8a; line-height:1.5;">{" ".join(state_angles)}</p>',
            f'</div>',
        ])

    return "\n".join(html_parts)


def execute_scan_and_publish(is_preview: bool = False) -> Dict[str, Any]:
    """Execute scraping, Claude analysis, and WordPress REST API draft posting."""
    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")
    post_title = f"Editorial Reading Plan — {date_str}"

    print(f"\n==================================================")
    print(f"THE HINDU CLUB — DAILY EDITORIAL SCANNER ({date_str})")
    print(f"==================================================")

    # Dedupe check: 1 post per bot per day
    if not is_preview:
        try:
            from daily_dispatch import get_today_published_posts
            pub_status = get_today_published_posts()
            if pub_status != "unknown" and pub_status.get("editorial_scanner"):
                print("[SCANNER] ⏭️ Editorial Scanner post already exists for today. Skipping duplicate run (creates nothing).")
                return {
                    "status": "ALREADY_PUBLISHED",
                    "items": [],
                    "post_title": post_title,
                }
        except Exception:
            pass

    # 1. Scrape public headlines and fetch genuine Hindi editorial articles
    the_hindu_headlines = fetch_public_editorial_headlines()
    for h in the_hindu_headlines:
        h.setdefault("source", "The Hindu")

    hindi_articles = fetch_hindi_editorial_articles()
    hindi_headlines = []
    for h in hindi_articles:
        hindi_headlines.append({
            "title": h["title"],
            "url": h["url"],
            "source": h["source"],
        })

    all_headlines = the_hindu_headlines + hindi_headlines
    if not all_headlines:
        raise ValueError("Failed to retrieve any public editorial headlines.")

    # 2. Analyze with Multi-Provider AI client
    analyzed = analyze_headlines_with_claude(all_headlines)
    model_used = _LAST_MODEL_USED or EDITORIAL_BOT_MODEL

    # 3. Format structured metadata for UX-1b Hero & P2-1 State PSC
    read_items = []
    skip_items = []
    state_psc_notes = []

    for item in analyzed:
        item_title = item.get("headline") or item.get("title", "")
        item["model"] = model_used
        print(f"[AI ITEM] Model '{model_used}' answered item: '{item_title[:60]}' -> GS: {item.get('gs_tag') or item.get('gs_paper')} | Exam: {item.get('exam_relevance') or item.get('exams')}")
        rec = item.get("recommendation", "MUST_READ")
        if rec == "MUST_READ":
            read_items.append({
                "title": item_title,
                "paper": item.get("gs_tag") or item.get("gs_paper", "GS2"),
                "time": item.get("duration", "10m"),
                "why": item.get("why_read", ""),
                "model": model_used,
            })
            if item.get("state_psc_angle"):
                state_psc_notes.append(item["state_psc_angle"])
        else:
            skip_items.append({
                "title": item_title,
                "reason": item.get("why_read", "Zero exam yield"),
                "model": model_used,
            })

    post_meta = {
        "thc_read_items": json.dumps(read_items, ensure_ascii=False),
        "thc_skip_items": json.dumps(skip_items, ensure_ascii=False),
        "state_psc_angle": "\n\n".join(state_psc_notes),
    }

    # 4. Generate post HTML content
    html_content = build_editorial_post_html(date_str, analyzed)

    if is_preview:
        print("\n--- [PREVIEW MODE] Draft Post Content ---")
        print(f"Title: {post_title}")
        print(f"Meta thc_read_items count: {len(read_items)}")
        print(f"Meta thc_skip_items count: {len(skip_items)}")
        print(f"Meta state_psc_angle populated: {bool(state_psc_notes)}")
        print(f"Model used: {model_used}")
        print("HTML length:", len(html_content))
        return {
            "status": "PREVIEW_OK",
            "items": analyzed,
            "post_title": post_title,
            "post_id": None,
            "post_status": "draft",
            "model_used": model_used,
        }

    # 5. Post to WordPress as Draft Post via REST API
    wp_username = os.environ.get("WP_USERNAME", "")
    wp_password = os.environ.get("WP_APP_PASSWORD", "")
    wp_url = (os.environ.get("WP_URL") or "").rstrip("/")

    if not wp_url:
        msg = "WordPress URL missing: WP_URL must be configured in environment."
        print(f"[WP] Error: {msg}")
        raise RuntimeError(msg)

    if not wp_username or not wp_password:
        msg = "WordPress authentication credentials missing: WP_USERNAME and WP_APP_PASSWORD must be configured in environment."
        print(f"[WP] Error: {msg}")
        raise RuntimeError(msg)

    # Import wp_publisher helper
    sys.path.insert(0, str(ROOT_DIR / "scripts"))
    try:
        from wp_publisher import publish_post
        from config import AUTO_PUBLISH
        is_draft = not AUTO_PUBLISH
        gs_tags = [x.get("gs_tag") for x in analyzed if x.get("gs_tag")]
        unique_gs = sorted(list(set(gs_tags)))
        
        # Tag an exam only when the topic is in its syllabus, else []
        exam_tags = set()
        for x in analyzed:
            for ex in x.get("exams", []):
                if ex in VALID_EXAM_TAGS:
                    exam_tags.add(ex)
        sorted_exams = sorted(list(exam_tags))
        
        post_tags = ["Editorial Analysis", "What to Read"] + sorted_exams + unique_gs
        result = publish_post(
            title=post_title,
            content=html_content,
            categories=["what-to-read"],
            tags=post_tags,
            is_draft=is_draft,
            meta=post_meta,
        )
        post_id = result.get("id") if result else None
        post_status = "draft" if is_draft else "publish"
        print(f"[WP] [OK] Successfully created {post_status} post in WordPress! ID: {post_id}")
        return {
            "status": "PUBLISHED_DRAFT" if is_draft else "PUBLISHED_LIVE",
            "items": analyzed,
            "post_title": post_title,
            "post_id": post_id,
            "post_status": post_status,
            "model_used": model_used,
        }
    except Exception as e:
        print(f"[WP] [FAIL] Failed to post draft to WordPress: {e}")
        raise


def run_with_retry(wait_seconds: int = 60, is_preview: bool = False, simulate_failure: bool = False) -> Dict[str, Any]:
    """
    Orchestrate run with kill switch check, 1 automatic retry after wait_seconds,
    logging to health_report.json, and incident logging on fatal error.
    """
    if check_kill_switch():
        entry = {
            "timestamp": datetime.now(IST).isoformat(),
            "bot": "editorial_scanner",
            "status": "ABORTED",
            "reason": "kill_switch.txt present",
        }
        log_run_to_health_report(entry)
        return {"status": "ABORTED_BY_KILL_SWITCH"}

    for attempt in (1, 2):
        print(f"\n[SCANNER] Starting run (Attempt {attempt} of 2)...")
        try:
            if simulate_failure and attempt == 1:
                raise ConnectionError("Simulated network failure on attempt 1 for test verification")
            
            res = execute_scan_and_publish(is_preview=is_preview)
            model_name = res.get("model_used") or EDITORIAL_BOT_MODEL
            print(f"[SCANNER] Answered by model: {model_name}")
            
            # Log successful run to health_report.json
            log_run_to_health_report({
                "timestamp": datetime.now(IST).isoformat(),
                "bot": "editorial_scanner",
                "status": "PASS",
                "attempt": attempt,
                "model": model_name,
                "headlines_analyzed": len(res.get("items", [])),
                "post_title": res.get("post_title"),
                "post_id": res.get("post_id"),
                "post_status": res.get("post_status", "draft"),
            })
            return res

        except Exception as e:
            error_msg = str(e)
            print(f"[SCANNER] Attempt {attempt} failed: {error_msg}")
            
            if attempt == 1:
                print(f"[SCANNER] Waiting {wait_seconds}s before second attempt...")
                time.sleep(wait_seconds)
                # Re-check the kill switch before the retry (:544)
                if check_kill_switch():
                    print("[SCANNER] Kill switch detected before retry attempt. Aborting.")
                    entry = {
                        "timestamp": datetime.now(IST).isoformat(),
                        "bot": "editorial_scanner",
                        "status": "ABORTED",
                        "reason": "kill_switch.txt present before retry",
                    }
                    log_run_to_health_report(entry)
                    return {"status": "ABORTED_BY_KILL_SWITCH"}
            else:
                # Fatal failure on attempt 2: record in both health report and incidents file
                log_run_to_health_report({
                    "timestamp": datetime.now(IST).isoformat(),
                    "bot": "editorial_scanner",
                    "status": "FAIL",
                    "attempt": attempt,
                    "error": error_msg,
                })
                log_autonomous_incident({
                    "timestamp": datetime.now(IST).isoformat(),
                    "component": "editorial_scanner",
                    "attempt": attempt,
                    "error": error_msg,
                    "traceback": traceback.format_exc(),
                })
                raise RuntimeError(f"Editorial scanner bot failed after {attempt} attempts: {error_msg}") from e

    return {"status": "ERROR"}


def main():
    parser = argparse.ArgumentParser(description="The Hindu Club Daily Editorial Scanner Bot")
    parser.add_argument("--preview", action="store_true", help="Dry run without publishing to WordPress")
    parser.add_argument("--retry-wait", type=int, default=60, help="Seconds to wait between retry attempts (default: 60)")
    parser.add_argument("--simulate-failure", action="store_true", help="Simulate failure on attempt 1 for test verification")
    args = parser.parse_args()

    try:
        result = run_with_retry(
            wait_seconds=args.retry_wait,
            is_preview=args.preview,
            simulate_failure=args.simulate_failure,
        )
        print("\n[SCANNER] Execution result:", json.dumps(result, indent=2, default=str))
    except Exception as e:
        print(f"\n[SCANNER] Fatal execution error: {e}")
        sys.exit(1)


if __name__ == "__main__":
    main()
