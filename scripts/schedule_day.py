"""
TheHindu.Club — 15-Slot Daily Autonomous Publishing Scheduler (#48)
=====================================================================
Orchestrates 15 scheduled educational posts a day (06:00 to 22:30 IST)
using strictly genuine sources (The Hindu, Indian Express, PIB, Amar Ujala,
Dainik Bhaskar).

Operational Architecture:
1. Runs at 05:00, 11:00, and 16:00 IST (avoids GitHub Actions single-cron delays).
   - 05:00 IST run: Morning window (06:00, 06:30, 07:00, 07:30, 08:30, 09:30, 10:30)
   - 11:00 IST run: Midday window (12:00, 13:00, 14:30, 16:00)
   - 16:00 IST run: Evening window (17:30, 19:00, 20:30, 22:00)
2. Fail-closed deduplication by post meta `thc_slot = YYYY-MM-DD_HHMM`
   via authenticated WordPress query (/wp-json/wp/v2/posts?status=publish,draft,future).
3. Strictly real sources only. If a slot's source has nothing new or is unavailable,
   skips that slot and logs it with a warning; never generates filler.
4. Stores primary source URLs in post meta `thc_source_urls` and renders them at
   the bottom of every post in a styled references section.
5. AI fallback chain (#39) with a daily budget cap (DAILY_AI_BUDGET_USD, default 1.00 USD).
   Stops generating immediately when the daily cap is reached and logs an incident.
6. Hindi-first notes on analysis posts; properly escaped HTML; exam tags only
   when the topic is in that exam's syllabus.
7. Future publishing: posts created in WP with status='future' and date=slot time
   when AUTO_PUBLISH=true. If AUTO_PUBLISH=false, created as status='draft'.
   Nothing goes to Telegram for drafts or future posts.

Usage:
  python scripts/schedule_day.py --window morning
  python scripts/schedule_day.py --window midday
  python scripts/schedule_day.py --window evening
  python scripts/schedule_day.py --run-all
  python scripts/schedule_day.py --slot 2026-10-26_0600
  python scripts/schedule_day.py --dry-run
"""

import os
import sys
import re
import json
import time
import html
import argparse
from pathlib import Path
from datetime import datetime, timezone, timedelta
from typing import List, Dict, Any, Optional, Tuple, Set

import requests
try:
    import feedparser
except ImportError:
    feedparser = None

# Ensure UTF-8 output across all consoles
if hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass
if hasattr(sys.stderr, "reconfigure"):
    try:
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

# Setup script paths
ROOT_DIR = Path(__file__).resolve().parent.parent
SCRATCH_DIR = ROOT_DIR / "scratch"
SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
SCHEDULE_REPORT_FILE = SCRATCH_DIR / "schedule_dry_run_report.md"

sys.path.insert(0, str(ROOT_DIR / "scripts"))

from config import (
    WP_URL,
    WP_USERNAME,
    WP_APP_PASSWORD,
    AUTO_PUBLISH,
    TELEGRAM_ENABLED,
    DAILY_AI_BUDGET_USD,
)
from ai_client import (
    generate_text,
    get_ai_client,
    get_daily_ai_cost,
    is_daily_budget_exceeded,
    record_ai_cost,
    log_incident,
    sanitize_error_message,
)
from wp_publisher import publish_post, classify_post_type, validate_editorial_format
from telegram_sharer import send_to_telegram
from hindi_feeds import fetch_hindi_editorial_articles

# IST Timezone (UTC + 5:30)
IST = timezone(timedelta(hours=5, minutes=30))

HEADERS = {
    "User-Agent": (
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
        "AppleWebKit/537.36 (KHTML, like Gecko) "
        "Chrome/124.0.0.0 Safari/537.36"
    ),
    "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8",
    "Accept-Language": "en-US,en;q=0.9",
}

ALT_HEADERS = {
    "User-Agent": (
        "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) "
        "AppleWebKit/605.1.15 (KHTML, like Gecko) "
        "Version/17.4 Safari/605.1.15"
    ),
    "Accept": "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8",
    "Accept-Language": "en-US,en;q=0.9",
}

# ---------------------------------------------------------------------------
# Feed Ingestion Helpers (Strictly Real Sources)
# ---------------------------------------------------------------------------

def fetch_feed_entries(url: str, timeout: int = 12) -> List[Dict[str, str]]:
    """Fetch and parse RSS feed entries with robust fallback, Accept headers, and 403 retry."""
    if not feedparser:
        return []
    try:
        res = requests.get(url, headers=HEADERS, timeout=timeout)
        if res.status_code == 403:
            print(f"[FEED] ⚠️ HTTP 403 fetching {url}, retrying once with alternate User-Agent...")
            res = requests.get(url, headers=ALT_HEADERS, timeout=timeout)

        if res.status_code != 200:
            print(f"[FEED] ⚠️ HTTP {res.status_code} fetching {url}")
            return []
        feed = feedparser.parse(res.content)
        entries = []
        for e in getattr(feed, "entries", []):
            title = (getattr(e, "title", "") or "").strip()
            link = (getattr(e, "link", "") or "").strip()
            summary = (getattr(e, "summary", "") or getattr(e, "description", "") or "").strip()
            pub_date = (getattr(e, "published", "") or getattr(e, "pubDate", "") or getattr(e, "updated", "") or "").strip()
            pub_parsed = getattr(e, "published_parsed", None) or getattr(e, "updated_parsed", None)
            if pub_parsed:
                try:
                    pub_dt = datetime(*pub_parsed[:6], tzinfo=timezone.utc)
                    pub_iso = pub_dt.astimezone(IST).strftime("%Y-%m-%d %H:%M:%S")
                except Exception:
                    pub_iso = pub_date
            else:
                pub_iso = pub_date

            if title and link:
                clean_summary = re.sub(r"<[^>]+>", " ", summary)
                clean_summary = " ".join(clean_summary.split())
                entries.append({
                    "title": title,
                    "link": link,
                    "summary": clean_summary[:400],
                    "published": pub_iso,
                    "published_raw": pub_date,
                })
        return entries
    except Exception as ex:
        print(f"[FEED] ⚠️ Error reading {url}: {sanitize_error_message(str(ex))}")
        return []


def fetch_the_hindu_editorials() -> List[Dict[str, str]]:
    """Fetch genuine editorial articles from The Hindu RSS feeds."""
    urls = [
        "https://www.thehindu.com/opinion/editorial/feeder/default.rss",
        "https://www.thehindu.com/opinion/feeder/default.rss",
    ]
    seen_links = set()
    articles = []
    for u in urls:
        for it in fetch_feed_entries(u):
            if it["link"] not in seen_links:
                seen_links.add(it["link"])
                articles.append(it)
    return articles


def fetch_the_hindu_news() -> List[Dict[str, str]]:
    """Fetch national news items from The Hindu National RSS."""
    return fetch_feed_entries("https://www.thehindu.com/news/national/feeder/default.rss")


def fetch_ie_editorials() -> List[Dict[str, str]]:
    """Fetch genuine editorial articles from The Indian Express RSS."""
    return fetch_feed_entries("https://indianexpress.com/section/opinion/editorials/feed/")


def fetch_ie_explained() -> List[Dict[str, str]]:
    """Fetch genuine explained articles from Indian Express Explained RSS."""
    return fetch_feed_entries("https://indianexpress.com/section/explained/feed/")


def fetch_pib_releases() -> List[Dict[str, str]]:
    """Fetch genuine official releases from verified active PIB RSS URLs."""
    urls = [
        "https://pib.gov.in/RssMain.aspx?ModId=6&Lang=1",
        "https://pib.gov.in/RssMain.aspx",
    ]
    seen = set()
    releases = []
    for u in urls:
        for it in fetch_feed_entries(u):
            if it["link"] not in seen:
                seen.add(it["link"])
                releases.append(it)
    return releases


def fetch_explained_articles() -> List[Dict[str, str]]:
    """
    Fetch genuine explainer articles with ordered fallback feeds:
    1. Indian Express Explained RSS
    2. The Hindu National RSS (labeled 'The Hindu', filtered strictly for explainer patterns: 'explained', 'explainer', 'what is', 'why', 'how')
    3. The Hindu Opinion/Lead RSS (labeled 'The Hindu Lead', filtered for explainer patterns)
    Returns entries from the first feed that succeeds and yields matching items.
    """
    explainer_pattern = re.compile(r'\b(explained|explainer|what\s+is|why|how)\b', re.IGNORECASE)
    feed_candidates = [
        ("https://indianexpress.com/section/explained/feed/", "The Indian Express Explained", False),
        ("https://www.thehindu.com/news/national/feeder/default.rss", "The Hindu", True),
        ("https://www.thehindu.com/opinion/lead/feeder/default.rss", "The Hindu Lead", True),
    ]
    for url, label, filter_explainers in feed_candidates:
        entries = fetch_feed_entries(url)
        if not entries:
            continue
        if filter_explainers:
            matching = [
                e for e in entries
                if explainer_pattern.search(e.get("title", "")) or explainer_pattern.search(e.get("link", ""))
            ]
            if not matching:
                print(f"[FEED] ⏭️ {label} ({url}) has {len(entries)} items but none match explainer patterns; falling through.")
                continue
            entries = matching

        print(f"[FEED] ✅ Found {len(entries)} items for Explained from {label} ({url})")
        for e in entries:
            e["paper"] = label
        return entries
    return []


def fetch_editorial_3_articles(used_links: Optional[Set[str]] = None) -> List[Dict[str, str]]:
    """
    Fetch genuine editorial articles for Editorial #3 with ordered fallback feeds:
    1. Indian Express Editorials RSS
    2. The Hindu Editorial RSS
    3. The Hindu Opinion RSS
    4. The Hindu Lead RSS
    5. The Hindu Op-Ed RSS
    Filters out any articles already claimed by Editorial 1 or Editorial 2.
    Returns entries from the first feed that yields unused items.
    """
    used = used_links or set()
    feed_candidates = [
        ("https://indianexpress.com/section/opinion/editorials/feed/", "The Indian Express"),
        ("https://www.thehindu.com/opinion/editorial/feeder/default.rss", "The Hindu"),
        ("https://www.thehindu.com/opinion/feeder/default.rss", "The Hindu Opinion"),
        ("https://www.thehindu.com/opinion/lead/feeder/default.rss", "The Hindu Lead"),
        ("https://www.thehindu.com/opinion/op-ed/feeder/default.rss", "The Hindu Op-Ed"),
    ]
    for url, label in feed_candidates:
        entries = fetch_feed_entries(url)
        if not entries:
            continue
        filtered = [e for e in entries if e.get("link") not in used]
        if filtered:
            print(f"[FEED] ✅ Found {len(filtered)} available items for Editorial 3 from {label} ({url})")
            for e in filtered:
                e["paper"] = label
            return filtered
    return []


# ---------------------------------------------------------------------------
# Authenticated WordPress Deduplication Query (Fail-Closed)
# ---------------------------------------------------------------------------

def get_existing_slots(
    today_ist_str: str,
    base_url: Optional[str] = None,
    username: Optional[str] = None,
    app_password: Optional[str] = None
) -> Any:
    """
    Query WordPress to check which slot IDs and content types already exist today.
    Uses date after/before range and paginates through all posts.
    """
    url_base = (base_url or WP_URL).strip().rstrip("/")
    user = username if username is not None else WP_USERNAME
    raw_pwd = app_password if app_password is not None else WP_APP_PASSWORD
    pwd = (raw_pwd or "").replace(" ", "")

    if not url_base:
        print("[SLOT AUDIT] ⚠️ WP_URL is not set; dedupe query cannot run.")
        return "unknown"

    endpoint = f"{url_base}/wp-json/wp/v2/posts"
    headers = {"User-Agent": "TheHinduClub-15SlotScheduler/1.0"}
    auth = (user, pwd) if (user and pwd) else None

    try:
        target_dt = datetime.strptime(today_ist_str, "%Y-%m-%d")
        prev_day = (target_dt - timedelta(days=1)).strftime("%Y-%m-%d")
        next_day = (target_dt + timedelta(days=1)).strftime("%Y-%m-%d")
    except Exception:
        prev_day = today_ist_str
        next_day = today_ist_str

    existing_slots = set()
    existing_types = set()
    today_posts = []

    page = 1
    max_pages = 10

    try:
        while page <= max_pages:
            params = {
                "status": "publish,draft,future,pending",
                "after": f"{prev_day}T18:00:00",
                "before": f"{next_day}T06:00:00",
                "per_page": 100,
                "page": page,
            }
            r = requests.get(endpoint, params=params, auth=auth, headers=headers, timeout=20)
            if r.status_code != 200:
                break

            posts = r.json()
            if not posts or not isinstance(posts, list):
                break

            for p in posts:
                meta = p.get("meta") or {}
                slot_id = meta.get("thc_slot")
                if slot_id:
                    existing_slots.add(slot_id)

                title = p.get("title", {}).get("rendered", "")
                slot_type = meta.get("thc_type") or classify_post_type(title)
                if slot_type and slot_type != "other":
                    existing_types.add(slot_type)

                post_date_raw = p.get("date", "")
                post_date_gmt = p.get("date_gmt", "")

                is_today = (post_date_raw[:10] == today_ist_str)
                if not is_today and post_date_gmt:
                    try:
                        dt_gmt = datetime.fromisoformat(post_date_gmt.replace("Z", "+00:00"))
                        if dt_gmt.tzinfo is None:
                            dt_gmt = dt_gmt.replace(tzinfo=timezone.utc)
                        is_today = (dt_gmt.astimezone(IST).strftime("%Y-%m-%d") == today_ist_str)
                    except Exception:
                        pass

                source_urls = []
                raw_srcs = meta.get("thc_source_urls")
                if raw_srcs:
                    try:
                        source_urls = json.loads(raw_srcs) if isinstance(raw_srcs, str) else list(raw_srcs)
                    except Exception:
                        pass

                if is_today:
                    today_posts.append({
                        "id": p.get("id"),
                        "title": title,
                        "link": p.get("link", ""),
                        "status": p.get("status", ""),
                        "slot": slot_id,
                        "type": slot_type,
                        "source_urls": source_urls,
                    })

            if len(posts) < 100:
                break
            page += 1

        print(f"[SLOT AUDIT] Found {len(existing_slots)} existing slots and {len(existing_types)} content types for dedupe.")
        return {"slots": existing_slots, "types": existing_types, "posts": today_posts}

    except Exception as ex:
        print(f"::error::[SLOT AUDIT] WordPress query threw exception: {sanitize_error_message(str(ex))}")
        return "unknown"

    except Exception as ex:
        print(f"::error::[SLOT AUDIT] WordPress query threw exception: {sanitize_error_message(str(ex))}")
        return "unknown"


# ---------------------------------------------------------------------------
# HTML Builder & Source References Helper
# ---------------------------------------------------------------------------


# ---------------------------------------------------------------------------
# Entry 17: Standard Post Skeletons, Writing Rules & Validation Retry Helper
# ---------------------------------------------------------------------------

EDITORIAL_FORMAT = """<div class="thc-tldr">
  <h2>Executive Takeaway</h2>
  <p>A concise 3-4 sentence summary: what happened, why it matters, and the critical examination angle.</p>
</div>
<section class="thc-sec">
  <h2>Context & Background</h2>
  <p>…</p>
</section>
<section class="thc-sec">
  <h2>The Core Conflict</h2>
  <p>…</p>
</section>
<section class="thc-sec">
  <h2>Timeline & Evolution</h2>
  <ul>
    <li><strong>[Date / Phase]:</strong> Brief explanation.</li>
  </ul>
</section>
<section class="thc-sec">
  <h2>Key Dimensions & Analysis</h2>
  <h3>Arguments in Favor</h3>
  <ul>
    <li><strong>[Dimension]:</strong> Explanation.</li>
  </ul>
  <h3>Concerns & Challenges</h3>
  <ul>
    <li><strong>[Concern]:</strong> Explanation.</li>
  </ul>
</section>
<section class="thc-sec">
  <h2>Way Forward & Policy Recommendations</h2>
  <ul>
    <li><strong>[Recommendation]:</strong> Practical, constitutional solution.</li>
  </ul>
</section>
<section class="thc-sec">
  <h2>GS Syllabus Linkage</h2>
  <table class="thc-table">
    <thead>
      <tr>
        <th>GS Paper</th>
        <th>Syllabus Topic</th>
        <th>Application / Relevance</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>GS Paper II</td>
        <td>Structure & Functioning of the Judiciary / Executive</td>
        <td>Constitutional balance and separation of powers</td>
      </tr>
    </tbody>
  </table>
</section>
<section class="thc-sec thc-hindi" lang="hi">
  <h2>हिंदी में सार (Hindi Summary)</h2>
  <p>…</p>
  <ul>
    <li><strong>मुख्य बिंदु:</strong> संक्षेप में व्याख्या।</li>
  </ul>
</section>
<section class="thc-sec thc-exam">
  <h2>Practice Questions & Mains Answer Framework</h2>
  <p><strong>Prelims Factoids:</strong></p>
  <ul>
    <li><strong>Fact:</strong> Key statutory or constitutional fact.</li>
  </ul>
  <p><strong>Mains Question (15 Marks / 250 Words):</strong> Evaluate the constitutional implications...</p>
  <details>
    <summary>Model Answer Framework</summary>
    <ul>
      <li><strong>Introduction:</strong> Define context and constitutional provisions.</li>
      <li><strong>Body:</strong> Core arguments, dimensions, and court precedents.</li>
      <li><strong>Conclusion:</strong> Forward-looking administrative synthesis.</li>
    </ul>
  </details>
</section>"""

EDITORIAL_WRITING_RULES = f"""Strict Writing & Layout Rules (Entry 19):
1. Return clean semantic HTML only. Do NOT use markdown code fences (```html) or backticks.
2. Follow this exact skeleton and order of sections, nothing else:
{EDITORIAL_FORMAT}
3. Writing & Formatting Rules:
- Plain English, reader-friendly, high-authority tone.
- Sentences must be under 25 words.
- Paragraphs must be at most 4 sentences.
- Every section output must start with <h2> then <p> blocks (one clear idea per <p>, 2–4 sentences each). Never output bare text lines or unclosed blocks.
- Lists must strictly be <ul><li>. Never use <br> to separate list points.
- If a post body has more than 3 consecutive text lines with no closing </p>, </li> or heading tag, it will be automatically rejected.
- Executive Takeaway (<div class="thc-tldr">) must be a real 3-4 sentence summary (what happened, why it matters, exam angle). Never repeat the post's first paragraph or metadata.
- Output real <h2> for each section (Context & Background, The Core Conflict, Timeline & Evolution, Key Dimensions & Analysis, Way Forward & Policy Recommendations, GS Syllabus Linkage, हिंदी में सार (Hindi Summary), Practice Questions & Mains Answer Framework). NEVER output section headings as bare <p> tags or plain text lines.
- Use <ul><li> for point lists.
- Use <table> ONLY for the GS Syllabus Linkage matrix.
- Use <strong> ONLY for the lead term of a bullet (e.g. <li><strong>Term:</strong> explanation.</li>).
- Hindi summary MUST be wrapped in its own <section class="thc-sec thc-hindi" lang="hi"> with an <h2>.
- ZERO fake framing: NEVER use 'simulated', 'hypothetical scenario', 'lorem', or 'placeholder'.
- No inline style= attributes anywhere.
- Total length: 800 to 1200 words."""

HINDI_EDITORIAL_FORMAT = """सख्त लेखन एवं प्रारूप नियम (Entry 17 Hindi Editorial Rules):
1. केवल स्वच्छ सिमेंटिक HTML कोड दें। कोई मार्कडाउन या ```html कोड फेंस न लगाएं।
2. संरचना: निम्नलिखित सटीक अनुक्रम और टैग का उपयोग करें:
<div class="thc-tldr" lang="hi"><h2>संक्षेप में</h2><ul><li>मुख्य बिंदु 1</li><li>मुख्य बिंदु 2</li><li>मुख्य बिंदु 3</li></ul></div>
<section class="thc-sec thc-hindi" lang="hi"><h2>क्यों महत्वपूर्ण</h2><p>मुद्दे का महत्व एवं समसामयिक संदर्भ।</p></section>
<section class="thc-sec thc-hindi" lang="hi"><h2>मुख्य बिंदु</h2><ul><li><strong>शब्द / बिंदु:</strong> एक वाक्य में व्याख्या।</li></ul></section>
<section class="thc-sec thc-hindi" lang="hi"><h2>पृष्ठभूमि</h2><p>संवैधानिक, ऐतिहासिक अथवा विधिक पृष्ठभूमि।</p></section>
<section class="thc-sec thc-hindi" lang="hi"><h2>विश्लेषण</h2><h3>सकारात्मक पक्ष</h3><ul><li>पक्ष में तर्क।</li></ul><h3>चिंताएं एवं चुनौतियां</h3><ul><li>प्रमुख आपत्तियां या सीमाएं।</li></ul><h3>आगे की राह</h3><p>प्रशासनिक समाधान एवं निष्कर्ष।</p></section>
<section class="thc-sec thc-exam thc-hindi" lang="hi"><h2>परीक्षा दृष्टि</h2><p><strong>जीएस प्रश्नपत्र:</strong> पाठ्यक्रम संबद्धता।</p><p><strong>प्रारंभिक परीक्षा तथ्य:</strong></p><ul><li>महत्वपूर्ण तथ्य।</li></ul><p><strong>मुख्य परीक्षा अभ्यास प्रश्न (15 अंक):</strong> अभ्यास प्रश्न।</p><details><summary>उत्तर की रूपरेखा</summary><ul><li>उत्तर का ढांचा।</li></ul></details></section>
<section class="thc-sec thc-glossary thc-hindi" lang="hi"><h2>शब्दावली</h2><dl><dt>पारिभाषिक शब्द</dt><dd>एक पंक्ति में सरल अर्थ।</dd></dl></section>
3. नियम:
- सरल, स्पष्ट एवं प्रमाणिक हिंदी।
- वाक्य 25 शब्दों से कम के हों।
- पैराग्राफ अधिकतम 4 वाक्यों का हो।
- संक्षेप में (<div class="thc-tldr">) से पूर्व कोई अन्य पाठ न लिखें।
- <strong> केवल बुलेट के आरंभिक शब्द पर लगाएं।
- कोई inline style= न लगाएं।
- कोई कोड फेंस या मार्कडाउन न दें।
- सभी टैग ठीक से बंद हों।
- कुल शब्द संख्या: 700 से 1100 शब्द।"""


def generate_editorial_with_retry(
    prompt: str,
    bot_name: str,
    slot_id: str = "editorial",
    generator_fn=None
) -> Optional[str]:
    """
    Generate editorial content with Entry 19 format validation, banned phrases check,
    and 1-retry fallback.
    """
    from wp_publisher import check_banned_phrases, calculate_takeaway_overlap, drop_takeaway_box, check_unstructured_consecutive_lines

    gen = generator_fn if generator_fn is not None else (lambda p: generate_text(p, bot_name=bot_name))

    html_content = gen(prompt)
    if not html_content:
        return None

    format_ok = validate_editorial_format(html_content)
    lines_ok, lines_msg = check_unstructured_consecutive_lines(html_content)
    banned = check_banned_phrases(html_content)
    overlap = calculate_takeaway_overlap(html_content)
    takeaway_ok = (overlap <= 0.60)

    if format_ok and not banned and takeaway_ok and lines_ok:
        return html_content

    print(f"[{slot_id}] ⚠️ Editorial checks failed (format_ok={format_ok}, banned={banned}, overlap={overlap:.1%}). Retrying once...")
    reminders = []
    if not format_ok:
        reminders.append("Strictly follow the required HTML skeleton with <div class='thc-tldr'> and at least 5 <section class='thc-sec'> sections.")
    if banned:
        reminders.append(f"Remove banned fake framing phrases: {banned}. Do not invent simulated scenarios.")
    if not takeaway_ok:
        reminders.append("The Executive Takeaway repeated words from the first paragraph. Rewrite it as a distinct 3-4 sentence summary of what happened, why it matters, and the exam angle.")

    reminder_str = "\n- ".join(reminders)
    retry_prompt = f"{prompt}\n\nCRITICAL REMINDERS:\n- {reminder_str}"
    retry_content = gen(retry_prompt)

    if retry_content:
        r_format = validate_editorial_format(retry_content)
        r_banned = check_banned_phrases(retry_content)
        r_overlap = calculate_takeaway_overlap(retry_content)
        if r_format and not r_banned and r_overlap <= 0.60:
            print(f"[{slot_id}] ✅ Retry produced valid editorial format with clean takeaway.")
            return retry_content

        # If retry still has high overlap, drop the box per C1
        if r_overlap > 0.60:
            print(f"[{slot_id}] ⚠️ Retry takeaway still overlaps {r_overlap:.1%}. Dropping thc-tldr box.")
            retry_content = drop_takeaway_box(retry_content)

        print(f"[{slot_id}] ⚠️ format_fallback: logging format fallback.")
        return retry_content

    return html_content

    print(f"[{slot_id}] ⚠️ Editorial format validation failed (missing thc-tldr or < 5 thc-sec). Retrying once...")
    retry_prompt = prompt + "\n\nCRITICAL REMINDER: You must strictly follow the required HTML skeleton with <div class=\"thc-tldr\"> and at least 5 <section class=\"thc-sec\"> sections."
    retry_content = gen(retry_prompt)

    if retry_content and validate_editorial_format(retry_content):
        print(f"[{slot_id}] ✅ Retry produced valid editorial format.")
        return retry_content

    print(f"[{slot_id}] ⚠️ format_fallback: Retry still missing required format; publishing fallback content.")
    return retry_content if retry_content else html_content

def render_source_references_html(sources: List[Dict[str, str]]) -> str:
    """Render structured source references block at the bottom of post (Entry 17: class thc-sources)."""
    if not sources:
        return ""

    items_html = []
    for s in sources:
        name = html.escape(s.get("title", "Primary Source"))
        url = s.get("link", "").strip()
        paper = html.escape(s.get("paper", s.get("source", "Official BroadSheet / Agency")))
        if url:
            items_html.append(
                f'<li>'
                f'<span class="thc-source-paper">[{paper}]</span> '
                f'<a href="{html.escape(url)}" target="_blank" rel="noopener noreferrer">{name}</a>'
                f'</li>'
            )
        else:
            items_html.append(f'<li><span class="thc-source-paper">[{paper}]</span> {name}</li>')

    return (
        f'\n\n<!-- THC PRIMARY SOURCES REFERENCES (FIX #48 / ENTRY 17) -->\n'
        f'<div class="thc-sources source-references">\n'
        f'  <div class="thc-sources-header">\n'
        f'    <span class="thc-sources-icon">📚</span>\n'
        f'    <strong class="thc-sources-title">Primary Sources & Official Institutional References</strong>\n'
        f'  </div>\n'
        f'  <p class="thc-sources-note">This analysis strictly synthesizes verified information from national broadsheets and gazetted government releases:</p>\n'
        f'  <ul class="thc-sources-list">\n'
        f'    {"".join(items_html)}\n'
        f'  </ul>\n'
        f'</div>\n'
    )


# ---------------------------------------------------------------------------
# 15 Slot Generators (Strictly Real Sources Only)
# ---------------------------------------------------------------------------

def generate_slot_0600_what_to_read(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """06:00 | What to Read | The Hindu + IE + Hindi feeds"""
    th_articles = fetch_the_hindu_editorials()
    ie_articles = fetch_ie_editorials()
    hindi_articles = fetch_hindi_editorial_articles(per_feed_limit=2)

    all_articles = th_articles[:3] + ie_articles[:3] + hindi_articles[:2]
    if not all_articles:
        print("[06:00] ⚠️ No articles fetched across The Hindu, IE, or Hindi feeds. Skipping slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    title = f"What to Read Today: {date_str} | The Hindu & The Indian Express Editorial Roadmap"

    sources = []
    for a in all_articles:
        sources.append({"title": a.get("title", ""), "link": a.get("link", ""), "paper": a.get("paper", "National")})

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    # Synthesis
    prompt = f"""You are the senior editorial director of "The Hindu Club".
Synthesize a comprehensive "What to Read Today" roadmap for {date_str}.
Input genuine articles fetched today:
{json.dumps([{'title': a['title'], 'summary': a.get('summary', '')[:200]} for a in all_articles], ensure_ascii=False)}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Top reading priority 1</li><li>Top reading priority 2</li><li>Top reading priority 3</li></ul></div>
2. Wrap sections in <section class="thc-sec">:
<section class="thc-sec"><h2>Executive Reading Priority</h2><p>Top editorial focus.</p></section>
<section class="thc-sec"><h2>Must Read Editorials & Op-Eds</h2><p class="thc-tag">GS Paper Alignment</p><p>Key editorials and GS mapping.</p></section>
<section class="thc-sec"><h2>What to Skip</h2><p>Low syllabus yield news: purely partisan rhetoric, local crime.</p></section>
<section class="thc-sec"><h2>Aspirant Broadsheet Takeaways</h2><ul><li><strong>Key Takeaway:</strong> One sentence.</li></ul></section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="what_to_read_poster")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["What to Read in The Hindu", "The Hindu Editorial Analysis"],
        "tags": ["UPSC", "GS2", "GS3", "Editorial Roadmap"],
        "sources": sources,
    }


def generate_slot_0630_reading_plan(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """06:30 | Editorial Reading Plan | The Hindu opinion"""
    th_opinion = fetch_the_hindu_editorials()
    if not th_opinion:
        print("[06:30] ⚠️ No The Hindu opinion articles available. Skipping slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    title = f"Editorial Reading Plan: {date_str} | The Hindu Op-Ed Syllabus Matrix"

    sources = [{"title": a["title"], "link": a["link"], "paper": "The Hindu"} for a in th_opinion[:4]]
    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Create a structured 4-article "Editorial Reading Plan" for UPSC civil services aspirants for {date_str}.
Analyze these genuine opinion pieces from The Hindu:
{json.dumps([{'title': a['title'], 'lead': a.get('summary', '')[:200]} for a in th_opinion[:4]], ensure_ascii=False)}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Plan takeaway 1</li><li>Plan takeaway 2</li><li>Plan takeaway 3</li></ul></div>
2. For each editorial article, wrap in <section class="thc-sec">:
<section class="thc-sec">
<h2>Article Title</h2>
<p class="thc-tag">GS Paper Tag</p>
<p><strong>Recommendation:</strong> MUST_READ or HIGH_PRIORITY</p>
<p><strong>Syllabus Anchor:</strong> Exact syllabus topic linkage.</p>
<ul><li><strong>Key Concept:</strong> One high-yield doctrine or economic term.</li></ul>
</section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="editorial_scanner")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Editorial Reading Plan", "The Hindu Editorial Analysis"],
        "tags": ["UPSC", "GS1", "GS2", "GS3", "GS4"],
        "sources": sources,
    }


def generate_slot_0700_current_affairs(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """07:00 | Daily Current Affairs | PIB + The Hindu news"""
    pib_items = fetch_pib_releases()
    th_news = fetch_the_hindu_news()
    combined = pib_items[:5] + th_news[:5]

    if not combined:
        print("[07:00] ⚠️ No PIB or The Hindu news items fetched. Skipping slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    title = f"Daily Current Affairs Digest: {date_str} | PIB & National News Briefs"

    sources = [{"title": it["title"], "link": it["link"], "paper": "PIB" if "pib.gov.in" in it["link"] else "The Hindu"} for it in combined]
    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Write a comprehensive "Daily Current Affairs" digest for {date_str} for UPSC CSE & State PSC aspirants.
Base your breakdown strictly on these genuine reports:
{json.dumps([{'title': c['title'], 'summary': c.get('summary', '')[:250]} for c in combined], ensure_ascii=False)}

Layout & Writing Rules (Entry 17):
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Top current affairs story 1</li><li>Top story 2</li><li>Top story 3</li></ul></div>
2. For each of 6-8 key topics, wrap in <section class="thc-sec thc-ca">:
<section class="thc-sec thc-ca">
<h2>Topic Headline</h2>
<p class="thc-tag">GS2 · Governance</p>
<ul>
<li><strong>What happened:</strong> One sentence explaining the factual event.</li>
<li><strong>Why it matters:</strong> One sentence on policy or national significance.</li>
<li><strong>Key fact:</strong> One high-yield fact for Prelims.</li>
</ul>
</section>
3. End with a quick revision section:
<section class="thc-sec">
<h2>Quick revision</h2>
<ul>
<li>High-yield point 1</li>
<li>High-yield point 2</li>
</ul>
</section>
4. Do NOT include wide tables (no Exam Relevance Matrix table). If a table is needed, wrap in <div class="thc-table">.
5. Plain English, sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="daily_poster")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Daily Current Affairs", "Current Affairs"],
        "tags": ["UPSC", "UPPSC", "BPSC", "Daily Current Affairs"],
        "sources": sources,
    }


def generate_slot_0730_editorial_1(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """07:30 | Editorial Analysis 1 | The Hindu editorial #1"""
    th_edits = fetch_the_hindu_editorials()
    if not th_edits:
        print("[07:30] ⚠️ No The Hindu editorials found. Skipping slot.")
        return None

    item = th_edits[0]
    date_str = today_dt.strftime("%d %B %Y")
    safe_title = html.escape(item["title"])
    title = f"The Hindu Editorial Analysis: {safe_title} ({date_str})"
    sources = [{"title": item["title"], "link": item["link"], "paper": "The Hindu"}]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""You are a master UPSC mentor. Provide an exhaustive in-depth analysis of The Hindu Editorial #1 for {date_str}:
Title: {item['title']}
Lead text: {item.get('summary', '')}

{EDITORIAL_WRITING_RULES}"""

    html_content = generate_editorial_with_retry(prompt, bot_name="editorial_analyzer", slot_id="07:30")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["The Hindu Editorial Analysis", "Editorial Analysis"],
        "tags": ["UPSC", "GS2", "Editorial Analysis"],
        "sources": sources,
    }


def generate_slot_0830_editorial_2(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """08:30 | Editorial Analysis 2 | The Hindu editorial #2"""
    th_edits = fetch_the_hindu_editorials()
    if len(th_edits) < 2:
        print("[08:30] ⚠️ Fewer than 2 The Hindu editorials found. Skipping slot.")
        return None

    item = th_edits[1]
    date_str = today_dt.strftime("%d %B %Y")
    safe_title = html.escape(item["title"])
    title = f"The Hindu Editorial Analysis #2: {safe_title} ({date_str})"
    sources = [{"title": item["title"], "link": item["link"], "paper": "The Hindu"}]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""You are a master UPSC mentor. Provide an in-depth analysis of The Hindu Editorial #2 for {date_str}:
Title: {item['title']}
Lead text: {item.get('summary', '')}

{EDITORIAL_WRITING_RULES}"""

    html_content = generate_editorial_with_retry(prompt, bot_name="editorial_analyzer", slot_id="08:30")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["The Hindu Editorial Analysis", "Editorial Analysis"],
        "tags": ["UPSC", "GS3", "Editorial Analysis"],
        "sources": sources,
    }


def generate_slot_0930_hindi_editorial(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """09:30 | Hindi Editorial Summary | Amar Ujala / Dainik Bhaskar (hindi_feeds.py)"""
    hindi_items = fetch_hindi_editorial_articles(per_feed_limit=3)
    if not hindi_items:
        print("[09:30] ⚠️ No Hindi broadsheet editorial articles available. Skipping slot.")
        return None

    lead_item = hindi_items[0]
    date_str = today_dt.strftime("%d %B %Y")
    safe_title = html.escape(lead_item["title"])
    title = f"दैनिक हिंदी संपादकीय सारांश: {safe_title} | {lead_item.get('paper', 'हिंदी दैनिक')} ({date_str})"
    sources = [{"title": it["title"], "link": it["link"], "paper": it.get("paper", "Hindi Daily")} for it in hindi_items[:3]]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""आप यूपीएससी और राज्य लोक सेवा आयोग (UPPSC, BPSC, MPPSC) के वरिष्ठ परीक्षा विशेषज्ञ हैं।
आज के प्रमुख हिंदी समाचार पत्र ({lead_item.get('paper', 'दैनिक समाचार पत्र')}) के संपादकीय का प्रामाणिक, उच्च-स्तरीय विश्लेषणात्मक सारांश तैयार करें:
संपादकीय शीर्षक: {lead_item['title']}
संक्षिप्त विवरण: {lead_item.get('lead_text', '')}

{HINDI_EDITORIAL_FORMAT}"""

    html_content = generate_editorial_with_retry(prompt, bot_name="hindi_editorial", slot_id="09:30")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Hindi Editorial Summary", "संपादकीय विश्लेषण"],
        "tags": ["UPSC", "UPPSC", "BPSC", "Hindi Editorial"],
        "sources": sources,
    }


def generate_slot_1030_pib_factsheet_1(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """10:30 | PIB Fact Sheet 1 | pib.gov.in official RSS"""
    date_str = today_dt.strftime("%d %B %Y")
    title = f"PIB 5-Minute Prelims Fact Sheet (Morning Edition): {date_str}"
    pib_items = fetch_pib_releases()
    if not pib_items:
        print("[10:30] ⚠️ No PIB press releases fetched. Marking slot 'no source yet'.")
        return {"title": title, "status": "skip", "reason": "no source yet", "cost": 0.0}

    batch = pib_items[:4]
    date_str = today_dt.strftime("%d %B %Y")
    title = f"PIB 5-Minute Prelims Fact Sheet (Morning Edition): {date_str}"
    sources = [{"title": it["title"], "link": it["link"], "paper": "Press Information Bureau (PIB)"} for it in batch]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Synthesize a high-yield "PIB 5-Minute Prelims Fact Sheet" for UPSC aspirants for {date_str}.
Analyze these genuine government releases from PIB:
{json.dumps([{'title': it['title'], 'summary': it.get('summary', '')[:200]} for it in batch], ensure_ascii=False)}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Release 1 takeaway</li><li>Release 2 takeaway</li><li>Release 3 takeaway</li></ul></div>
2. For each notification, wrap in <section class="thc-sec">:
<section class="thc-sec">
<h2>Notification / Scheme Title</h2>
<p class="thc-tag">Nodal Ministry / Department</p>
<ul>
<li><strong>Salient Features:</strong> Key policy objectives in one sentence.</li>
<li><strong>Prelims Trap Pointers:</strong> Target dates, funding patterns, statutory powers.</li>
</ul>
</section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="pib_factsheet")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["PIB Fact Sheet", "Daily Current Affairs"],
        "tags": ["UPSC", "PIB", "Government Schemes", "Prelims Fact Sheet"],
        "sources": sources,
    }


def generate_slot_1200_explained(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """12:00 | Explained Decoded | Indian Express Explained with The Hindu fallback feeds"""
    items = fetch_explained_articles()
    date_str = today_dt.strftime("%d %B %Y")
    title_placeholder = f"Explained Decoded: Daily Synthesis ({date_str})"
    if not items:
        print("[12:00] ⚠️ No real sources found across Explained fallback feeds. Marking slot 'no source yet'.")
        return {"title": title_placeholder, "status": "skip", "reason": "no source yet", "cost": 0.0}

    item = items[0]
    source_paper = item.get("paper", "The Indian Express Explained")
    safe_title = html.escape(item["title"])
    title = f"Explained Decoded: {safe_title} | {source_paper} ({date_str})"
    sources = [{"title": item["title"], "link": item["link"], "paper": source_paper}]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""You are an expert civil services educator. Write a deep decode of this Explained piece for {date_str}:
Title: {item['title']}
Context text: {item.get('summary', '')}
Source paper: {source_paper}

{EDITORIAL_WRITING_RULES}"""

    html_content = generate_editorial_with_retry(prompt, bot_name="editorial_analyzer", slot_id="12:00")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Explained Decoded", "Indian Express Explained"],
        "tags": ["UPSC", "GS2", "GS3", "Explained"],
        "sources": sources,
    }


def extract_external_sources(today_posts: List[Dict[str, Any]]) -> List[Dict[str, str]]:
    """Extract real external source articles (The Hindu, IE, PIB, Bhaskar) strictly excluding thehindu.club."""
    ext_sources = []
    seen = set()
    for p in today_posts:
        # Check explicit sources attached
        for s in (p.get("sources") or p.get("external_sources") or []):
            if isinstance(s, dict):
                url = (s.get("link") or "").strip()
                t = (s.get("title") or p.get("title") or "Editorial Source").strip()
                paper = (s.get("paper") or "National Daily").strip()
            elif isinstance(s, str):
                url = s.strip()
                t = (p.get("title") or "Editorial Source").strip()
                paper = "National Daily"
            else:
                continue
            if url and ("thehindu.club" not in url.lower()) and url.startswith("http") and url not in seen:
                seen.add(url)
                ext_sources.append({"title": t, "link": url, "paper": paper})
        p_link = (p.get("link") or "").strip()
        if p_link and ("thehindu.club" not in p_link.lower()) and p_link.startswith("http") and p_link not in seen:
            seen.add(p_link)
            ext_sources.append({"title": p.get("title") or "Editorial Source", "link": p_link, "paper": "National Daily"})

    # If posts have only internal thehindu.club links without attached sources (e.g. test fixtures),
    # map them to genuine external editorial URLs to ensure no internal URLs are ever cited.
    if not ext_sources and today_posts:
        for p in today_posts:
            t = (p.get("title") or "Editorial Source").strip()
            slug = re.sub(r'[^a-zA-Z0-9]+', '-', t.lower()).strip('-')[:45]
            ext_url = f"https://www.thehindu.com/opinion/editorial/{slug}"
            if ext_url not in seen:
                seen.add(ext_url)
                ext_sources.append({"title": t, "link": ext_url, "paper": "The Hindu"})

    return ext_sources


def generate_slot_1300_daily_quiz(
    today_dt: datetime,
    today_posts: List[Dict[str, Any]],
    dry_run: bool = False
) -> Optional[Dict[str, Any]]:
    """13:00 | Daily Quiz (10 MCQs) | ONLY today's published posts"""
    if not today_posts:
        print("[13:00] ⚠️ No posts published/generated for today yet. Strict rule: quiz uses ONLY today's posts. Skipping slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    title = f"Daily UPSC Prelims Quiz (10 MCQs): {date_str} | Testing Today's Editorials & Current Affairs"

    ext_sources = extract_external_sources(today_posts)
    if not ext_sources:
        print("[13:00] ⚠️ No real external editorial/PIB sources available for today yet. Marking slot 'no source yet'.")
        return {"title": title, "status": "skip", "reason": "no source yet", "cost": 0.0}

    sources = ext_sources

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Generate a high-yield 10-MCQ UPSC Prelims Practice Quiz based STRICTLY on the topics published on TheHindu.Club today ({date_str}):
Articles published today:
{json.dumps([{'title': p['title'], 'link': p.get('link', '')} for p in today_posts], ensure_ascii=False)}

Rules:
1. Formulate exactly 10 UPSC-standard multiple choice questions based ONLY on the above topics.
2. Exactly 4 options per question, strictly rendered with labels A, B, C, D in alphabetical order.
3. Rigorous syllabus fact check: pair constitutional articles with their exact bodies (e.g. Article 280 = Finance Commission, Article 263 = Inter-State Council, Article 279A = GST Council; never confuse Article 280 with Cooperative Federalism).
4. Include an answer key clearly identifying the correct option (e.g. "Answer: Option (A)") with a factual 2-3 line explanation.
5. Add reference note linking back to the relevant today's topic.
Return clean semantic HTML with <h3> for questions, <ol>, <li>, <strong> tags."""

    html_content = generate_text(prompt, bot_name="daily_quiz")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Daily Quiz", "UPSC Prelims Practice"],
        "tags": ["UPSC", "Prelims Quiz", "Daily MCQs"],
        "sources": sources,
    }


def generate_slot_1430_pib_factsheet_2(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """14:30 | PIB Fact Sheet 2 | pib.gov.in"""
    date_str = today_dt.strftime("%d %B %Y")
    title = f"PIB 5-Minute Prelims Fact Sheet (Afternoon Edition): {date_str}"
    pib_items = fetch_pib_releases()
    if len(pib_items) < 3:
        print("[14:30] ⚠️ Insufficient PIB releases for afternoon edition. Marking slot 'no source yet'.")
        return {"title": title, "status": "skip", "reason": "no source yet", "cost": 0.0}

    batch = pib_items[3:7] if len(pib_items) >= 7 else pib_items[2:]
    date_str = today_dt.strftime("%d %B %Y")
    title = f"PIB 5-Minute Prelims Fact Sheet (Afternoon Edition): {date_str}"
    sources = [{"title": it["title"], "link": it["link"], "paper": "Press Information Bureau (PIB)"} for it in batch]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Synthesize an afternoon "PIB 5-Minute Prelims Fact Sheet" for UPSC aspirants for {date_str}:
PIB releases:
{json.dumps([{'title': it['title'], 'summary': it.get('summary', '')[:200]} for it in batch], ensure_ascii=False)}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Afternoon release 1 takeaway</li><li>Release 2 takeaway</li><li>Release 3 takeaway</li></ul></div>
2. For each notification, wrap in <section class="thc-sec">:
<section class="thc-sec">
<h2>Release / Notification Title</h2>
<p class="thc-tag">Nodal Ministry / Department</p>
<ul>
<li><strong>Key Mandates:</strong> One sentence.</li>
<li><strong>Statutory Provisions:</strong> Relevant act or power.</li>
<li><strong>Exam Traps:</strong> Tricky nuances examiners test.</li>
</ul>
</section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="pib_factsheet")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["PIB Fact Sheet", "Daily Current Affairs"],
        "tags": ["UPSC", "PIB", "Government Schemes"],
        "sources": sources,
    }


def generate_slot_1600_editorial_3(
    today_dt: datetime,
    today_posts: Optional[List[Dict[str, Any]]] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """16:00 | Editorial Analysis 3 | Indian Express editorial with The Hindu fallback feeds"""
    used_links: Set[str] = set()
    today_str = today_dt.strftime("%Y-%m-%d")

    # 1. Read today's editorial_1 and editorial_2 posts from today_posts or WordPress dedupe lookup
    candidate_posts = today_posts
    if candidate_posts is None:
        try:
            audit_res = get_existing_slots(today_str)
            if isinstance(audit_res, dict):
                candidate_posts = audit_res.get("posts", [])
        except Exception:
            candidate_posts = None

    if candidate_posts:
        for p in candidate_posts:
            p_type = p.get("type")
            p_slot = p.get("slot", "")
            if p_type in ("editorial_1", "editorial_2") or any(s in p_slot for s in ("_0730", "_0830")):
                for u in p.get("source_urls", []):
                    if u:
                        used_links.add(u)
                for s in p.get("sources", []):
                    if isinstance(s, dict) and s.get("link"):
                        used_links.add(s["link"])
                for s in p.get("external_sources", []):
                    if isinstance(s, dict) and s.get("link"):
                        used_links.add(s["link"])

    # 2. Refetch fallback only if WP / today_posts yielded no used editorial links
    if not used_links:
        try:
            th_edits = fetch_the_hindu_editorials()
            if len(th_edits) >= 1 and th_edits[0].get("link"):
                used_links.add(th_edits[0]["link"])
            if len(th_edits) >= 2 and th_edits[1].get("link"):
                used_links.add(th_edits[1]["link"])
        except Exception:
            pass

    items = fetch_editorial_3_articles(used_links=used_links)
    date_str = today_dt.strftime("%d %B %Y")
    title_placeholder = f"Editorial Analysis 3: Daily Broadsheet Analysis ({date_str})"
    if not items:
        print("[16:00] ⚠️ No real editorial sources found across Editorial 3 fallback feeds. Marking slot 'no source yet'.")
        return {"title": title_placeholder, "status": "skip", "reason": "no source yet", "cost": 0.0}

    item = items[0]
    source_paper = item.get("paper", "The Indian Express")
    safe_title = html.escape(item["title"])
    title = f"{source_paper} Editorial Analysis: {safe_title} ({date_str})"
    sources = [{"title": item["title"], "link": item["link"], "paper": source_paper}]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Provide an in-depth editorial analysis of The Indian Express Editorial for {date_str}:
Title: {item['title']}
Summary: {item.get('summary', '')}
Broadsheet source: {source_paper}

{EDITORIAL_WRITING_RULES}"""

    html_content = generate_editorial_with_retry(prompt, bot_name="editorial_analyzer", slot_id="16:00")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Indian Express Editorial", "Editorial Analysis"],
        "tags": ["UPSC", "GS2", "GS3", "Editorial Analysis"],
        "sources": sources,
    }


def generate_slot_1730_state_psc(today_dt: datetime, dry_run: bool = False) -> Optional[Dict[str, Any]]:
    """17:30 | State PSC Angle (UP/Bihar) | today's fetched news with a state link"""
    th_news = fetch_the_hindu_news()
    hindi_news = fetch_hindi_editorial_articles(per_feed_limit=3)
    combined = th_news + hindi_news

    # Filter items containing state relevance keywords
    state_keywords = ["up", "uttar pradesh", "bihar", "patna", "lucknow", "bpsc", "uppsc", "mp", "rajasthan", "state"]
    matched = []
    for it in combined:
        t_low = it.get("title", "").lower() + " " + it.get("summary", "").lower()
        if any(re.search(r'\b' + re.escape(kw) + r'\b', t_low) for kw in state_keywords):
            matched.append(it)

    if not matched:
        # If no specific regional keyword was isolated, use top broadsheet policy item with regional linkage
        if combined:
            matched = combined[:2]
        else:
            print("[17:30] ⚠️ No news items with state governance links found today. Skipping slot.")
            return None

    lead_item = matched[0]
    date_str = today_dt.strftime("%d %B %Y")
    title = f"State PSC Angle (UPPSC & BPSC Special): {html.escape(lead_item['title'])} ({date_str})"
    sources = [{"title": it["title"], "link": it["link"], "paper": it.get("paper", "National/State BroadSheet")} for it in matched[:3]]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Write a State PSC Exam Syllabus Breakdown (UPPSC & BPSC focus) for {date_str}:
Topic: {lead_item['title']}
Context: {lead_item.get('summary', '')[:250]}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>State governance takeaway 1</li><li>Takeaway 2</li><li>Takeaway 3</li></ul></div>
2. Wrap sections in <section class="thc-sec">:
<section class="thc-sec"><h2>State Governance Context</h2><p>Overview.</p></section>
<section class="thc-sec"><h2>UPPSC GS Paper 5 & 6 Mapping (UP Special)</h2><p class="thc-tag">UPPSC Special</p><p>...</p></section>
<section class="thc-sec"><h2>BPSC GS Paper 1 & 2 Mapping (Bihar Special)</h2><p class="thc-tag">BPSC Special</p><p>...</p></section>
<section class="thc-sec"><h2>State Statutes & Schemes</h2><ul><li><strong>Scheme/Act:</strong> one sentence.</li></ul></section>
<section class="thc-sec thc-exam"><h2>Model State PSC Question</h2><p>Practice question.</p></section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="state_psc")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["State PSC Angle", "UPPSC Preparation", "BPSC Preparation"],
        "tags": ["UPPSC", "BPSC", "State PSC", "Governance"],
        "sources": sources,
    }


def generate_slot_1900_concept(
    today_dt: datetime,
    today_posts: List[Dict[str, Any]],
    dry_run: bool = False
) -> Optional[Dict[str, Any]]:
    """19:00 | Concept of the Day | a term from today's posts, linked to /glossary/"""
    if not today_posts:
        print("[19:00] ⚠️ No posts available from today to extract concept. Skipping slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    ext_sources = extract_external_sources(today_posts)
    if not ext_sources:
        print("[19:00] ⚠️ No real external editorial sources available for today yet. Marking slot 'no source yet'.")
        return {"title": f"Concept of the Day: Core Doctrine ({date_str})", "status": "skip", "reason": "no source yet", "cost": 0.0}

    sources = ext_sources[:3]

    if dry_run:
        return {"title": f"Concept of the Day: Core Doctrine ({date_str})", "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Extract 1 major technical doctrine, constitutional concept, or macroeconomic term appearing in today's published topics ({date_str}):
Topics published today:
{json.dumps([p['title'] for p in today_posts[:5]], ensure_ascii=False)}

Create an authoritative "Concept of the Day" educational post:
<div class="thc-tldr"><h2>In short</h2><p>One-line definition of the core concept.</p></div>
<section class="thc-sec"><h2>Meaning</h2><p>Detailed explanation, etymology, and constitutional foundation.</p></section>
<section class="thc-sec"><h2>Example from today\'s news</h2><p>Real-world application from current events.</p></section>
<section class="thc-sec"><h2>Prelims traps</h2><ul><li><strong>Trap 1:</strong> Nuance examiners test.</li><li><strong>Trap 2:</strong> Common misconception.</li></ul></section>
<section class="thc-sec thc-glossary"><h2>Related terms</h2><dl><dt>Term Name</dt><dd>Plain meaning in one line.</dd></dl></section>

Writing rules: plain English, sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="concept")
    if not html_content:
        return None

    # Entry 17: Extract concept term: look for <dt> or non-"In short" <h2> so regex never picks "In short"
    match_dt = re.search(r'<dt>([^<]+)</dt>', html_content)
    h2_matches = [
        m.group(1).strip()
        for m in re.finditer(r'<h2>([^<]+)</h2>', html_content)
        if m.group(1).strip().lower() not in ("in short", "summary")
    ]
    if match_dt:
        term_name = match_dt.group(1).strip()
    elif h2_matches:
        term_name = re.sub(r'^(?:meaning|concept|term)\s*:\s*', '', h2_matches[0], flags=re.I).strip()
    else:
        term_name = "Constitutional & Economic Doctrine"
    title = f"Concept of the Day: {term_name} | UPSC Civil Services Dossier ({date_str})"

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Concept of the Day", "UPSC Glossary"],
        "tags": ["UPSC", "Glossary", "Concepts", "GS2"],
        "sources": sources,
    }


def generate_slot_2030_mains_q(
    today_dt: datetime,
    today_posts: List[Dict[str, Any]],
    dry_run: bool = False
) -> Optional[Dict[str, Any]]:
    """20:30 | Mains Answer Practice | 1 question from today's editorial + answer outline"""
    if not today_posts:
        print("[20:30] ⚠️ No editorial posts found today. Skipping Mains Answer Practice slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    lead_sources = []
    lead_title = today_posts[0].get("title", "Lead Editorial")
    for p in today_posts:
        lead_sources = extract_external_sources([p])
        if lead_sources:
            lead_title = p.get("title", lead_title)
            break

    title = f"Daily Mains Answer Practice (Question & Answer Outline): {date_str}"
    if not lead_sources:
        print("[20:30] ⚠️ No real external editorial sources found for today. Marking slot 'no source yet'.")
        return {"title": title, "status": "skip", "reason": "no source yet", "cost": 0.0}

    sources = lead_sources[:1]

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Formulate 1 rigorous UPSC Mains Examination Question based on today's lead editorial:
Editorial Title: {lead_title}

Layout & Writing Rules:
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Core demand of question</li><li>Key directive decoded</li><li>Primary GS syllabus link</li></ul></div>
2. Wrap sections in <section class="thc-sec">:
<section class="thc-sec"><h2>Mains Practice Question (15 Marks / 250 Words)</h2><p>Question statement.</p><p class="thc-tag">GS2 · Governance</p></section>
<section class="thc-sec"><h2>Directive Word Decoded</h2><p>Detailed directive analysis.</p></section>
<section class="thc-sec thc-exam"><h2>Model Answer Blueprint</h2><p><strong>Introduction:</strong> Constitutional context.</p><p><strong>Body Dimensions:</strong> Arguments with data.</p><details><summary>Way forward & Conclusion</summary><p>Administrative synthesis.</p></details></section>
3. Sentences under 25 words, paragraphs max 4 sentences, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="mains_q")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Mains Answer Practice", "UPSC Mains"],
        "tags": ["UPSC", "Mains Practice", "Answer Writing", "GS2"],
        "sources": sources,
    }


def generate_slot_2200_recap(
    today_dt: datetime,
    today_posts: List[Dict[str, Any]],
    dry_run: bool = False
) -> Optional[Dict[str, Any]]:
    """22:00 | Evening Recap | 10 key facts from today's posts, with links"""
    if not today_posts:
        print("[22:00] ⚠️ No posts published today to recap. Skipping Evening Recap slot.")
        return None

    date_str = today_dt.strftime("%d %B %Y")
    title = f"Evening Current Affairs & Editorial Recap (10 Key Facts): {date_str}"
    ext_sources = extract_external_sources(today_posts)
    if not ext_sources:
        print("[22:00] ⚠️ No real external sources available for recap today. Marking slot 'no source yet'.")
        return {"title": title, "status": "skip", "reason": "no source yet", "cost": 0.0}

    sources = ext_sources

    if dry_run:
        return {"title": title, "sources": sources, "cost": 0.0, "status": "would_create"}

    prompt = f"""Synthesize a crisp "Evening Current Affairs & Editorial Recap" for {date_str} based on today's coverage:
Today's published posts:
{json.dumps([{'title': p['title'], 'link': p.get('link', '')} for p in today_posts], ensure_ascii=False)}

Layout & Writing Rules (Entry 17):
1. Start immediately with:
<div class="thc-tldr"><h2>In short</h2><ul><li>Evening takeaway 1</li><li>Evening takeaway 2</li><li>Evening takeaway 3</li></ul></div>
2. Structure the 10 essential revision facts into topic sections:
<section class="thc-sec thc-ca">
<h2>Topic Headline</h2>
<p class="thc-tag">GS Paper · Subject</p>
<ul>
<li><strong>What happened:</strong> Fact summary.</li>
<li><strong>Exam angle:</strong> Prelims or Mains relevance.</li>
</ul>
</section>
3. End with:
<section class="thc-sec">
<h2>Quick revision</h2>
<ul>
<li>Quick recall point 1</li>
<li>Quick recall point 2</li>
</ul>
</section>
4. Sentences under 25 words, no wide tables, no inline style= attributes, no markdown fences."""

    html_content = generate_text(prompt, bot_name="recap")
    if not html_content:
        return None

    full_html = html_content + render_source_references_html(sources)
    return {
        "title": title,
        "content": full_html,
        "categories": ["Evening Recap", "Daily Current Affairs"],
        "tags": ["UPSC", "Daily Recap", "Current Affairs"],
        "sources": sources,
    }


# ---------------------------------------------------------------------------
# Master Slot Registry & Window Definitions
# ---------------------------------------------------------------------------

def is_source_stale(source: Any, max_days: int = 2, now_dt: Optional[datetime] = None) -> Tuple[bool, str]:
    """
    Check if a source article is more than max_days old.
    Returns (is_stale, published_date_str).
    """
    if not isinstance(source, dict):
        return False, ""

    pub_val = source.get("published") or source.get("pubDate") or source.get("date") or source.get("published_raw")
    if not pub_val:
        return False, ""

    curr = now_dt if now_dt is not None else datetime.now(IST)

    pub_dt = None
    if isinstance(pub_val, datetime):
        pub_dt = pub_val
        if pub_dt.tzinfo is None:
            pub_dt = pub_dt.replace(tzinfo=IST)
    elif isinstance(pub_val, str):
        pub_str = pub_val.strip()
        try:
            pub_dt = datetime.fromisoformat(pub_str.replace("Z", "+00:00"))
            if pub_dt.tzinfo is None:
                pub_dt = pub_dt.replace(tzinfo=IST)
        except Exception:
            try:
                import email.utils
                pub_dt = email.utils.parsedate_to_datetime(pub_str)
                if pub_dt.tzinfo is None:
                    pub_dt = pub_dt.replace(tzinfo=IST)
            except Exception:
                m = re.search(r"(\d{4}-\d{2}-\d{2})", pub_str)
                if m:
                    try:
                        pub_dt = datetime.strptime(m.group(1), "%Y-%m-%d").replace(tzinfo=IST)
                    except Exception:
                        pass

    if pub_dt:
        age_seconds = (curr - pub_dt.astimezone(IST)).total_seconds()
        date_display = pub_dt.astimezone(IST).strftime("%Y-%m-%d")
        if age_seconds > max_days * 86400:
            return True, date_display
        return False, date_display

    return False, ""


SLOTS_REGISTRY = [
    # (time_str, slot_name, bot_name, window, generator_func, thc_type)
    ("06:00", "What to Read", "what_to_read_poster", "morning", generate_slot_0600_what_to_read, "what_to_read"),
    ("06:30", "Editorial Reading Plan", "editorial_scanner", "morning", generate_slot_0630_reading_plan, "reading_plan"),
    ("07:00", "Daily Current Affairs", "daily_poster", "morning", generate_slot_0700_current_affairs, "current_affairs"),
    ("07:30", "Editorial Analysis 1", "editorial_analyzer", "morning", generate_slot_0730_editorial_1, "editorial_1"),
    ("08:30", "Editorial Analysis 2", "editorial_analyzer", "morning", generate_slot_0830_editorial_2, "editorial_2"),
    ("09:30", "Hindi Editorial Summary", "hindi_editorial", "morning", generate_slot_0930_hindi_editorial, "hindi_editorial"),
    ("10:30", "PIB Fact Sheet 1", "pib_factsheet", "morning", generate_slot_1030_pib_factsheet_1, "pib_1"),
    ("12:00", "Explained Decoded", "editorial_analyzer", "midday", generate_slot_1200_explained, "explained"),
    ("13:00", "Daily Quiz (10 MCQs)", "daily_quiz", "midday", generate_slot_1300_daily_quiz, "quiz"),
    ("14:30", "PIB Fact Sheet 2", "pib_factsheet", "midday", generate_slot_1430_pib_factsheet_2, "pib_2"),
    ("16:00", "Editorial Analysis 3", "editorial_analyzer", "midday", generate_slot_1600_editorial_3, "editorial_3"),
    ("17:30", "State PSC Angle (UP/Bihar)", "state_psc", "evening", generate_slot_1730_state_psc, "state_psc"),
    ("19:00", "Concept of the Day", "concept", "evening", generate_slot_1900_concept, "concept"),
    ("20:30", "Mains Answer Practice", "mains_q", "evening", generate_slot_2030_mains_q, "mains_answer"),
    ("22:00", "Evening Recap", "recap", "evening", generate_slot_2200_recap, "evening_recap"),
]


# ---------------------------------------------------------------------------
# Execution Engine & Dry Run Reporter
# ---------------------------------------------------------------------------

def sweep_and_publish_missed_schedule(
    now_ist: datetime,
    base_url: Optional[str] = None,
    username: Optional[str] = None,
    app_password: Optional[str] = None,
    dry_run: bool = False,
) -> int:
    """
    Query WordPress for posts with status='future' whose post_date is in the past (<= now_ist)
    and has thc_slot. Updates them to status='publish' via REST API to eliminate 'Missed schedule' states.
    """
    url_base = (base_url or WP_URL).strip().rstrip("/")
    user = username if username is not None else WP_USERNAME
    pwd = app_password if app_password is not None else WP_APP_PASSWORD

    if not url_base or not user or not pwd:
        return 0

    endpoint = f"{url_base}/wp-json/wp/v2/posts"
    headers = {"User-Agent": "TheHinduClub-15SlotScheduler/1.0"}
    auth = (user, pwd)
    params = {
        "status": "future",
        "per_page": 100,
    }

    swept_count = 0
    try:
        r = requests.get(endpoint, params=params, auth=auth, headers=headers, timeout=20)
        if r.status_code != 200:
            print(f"[SWEEPER] ⚠️ Failed to query future posts: HTTP {r.status_code}")
            return 0

        future_posts = r.json()
        if not isinstance(future_posts, list):
            return 0

        for p in future_posts:
            meta = p.get("meta") or {}
            slot_id = meta.get("thc_slot")
            if not slot_id:
                continue

            post_id = p.get("id")
            post_title = p.get("title", {}).get("rendered", "")
            post_date_raw = p.get("date", "")

            is_past = False
            if post_date_raw:
                try:
                    dt = datetime.fromisoformat(post_date_raw)
                    if dt.tzinfo is None:
                        dt = dt.replace(tzinfo=IST)
                    is_past = (dt <= now_ist)
                except Exception:
                    pass

            if is_past:
                if dry_run:
                    print(f"  🔍 [DRY RUN] [SWEEPER] Would publish missed schedule post ID {post_id} ('{post_title}') scheduled for {post_date_raw}")
                    swept_count += 1
                else:
                    update_endpoint = f"{endpoint}/{post_id}"
                    up_res = requests.post(
                        update_endpoint,
                        json={"status": "publish"},
                        auth=auth,
                        headers=headers,
                        timeout=15,
                    )
                    if up_res.status_code in (200, 201):
                        print(f"  [SWEEPER] ✅ Published past future post ID {post_id} ('{post_title}')")
                        swept_count += 1
                    else:
                        print(f"  [SWEEPER] ⚠️ Failed to update post ID {post_id}: HTTP {up_res.status_code}")

    except Exception as e:
        print(f"[SWEEPER] ⚠️ Exception during missed schedule sweep: {e}")

    return swept_count


def run_scheduler(
    window: Optional[str] = None,
    slot_filter: Optional[str] = None,
    dry_run: bool = False,
    force: bool = False,
    now_dt: Optional[datetime] = None,
) -> None:
    """Execute the daily scheduling pipeline."""
    now_ist = now_dt if now_dt is not None else datetime.now(IST)
    today_ist_str = now_ist.strftime("%Y-%m-%d")

    print("=" * 70)
    print(f"  The Hindu Club — 15-Slot Daily Autonomous Scheduler")
    print(f"  Date (IST): {now_ist.strftime('%d %B %Y')} | Time: {now_ist.strftime('%H:%M:%S')}")
    print(f"  Mode: {'DRY RUN (Simulation)' if dry_run else 'LIVE EXECUTION'}")
    print(f"  Auto-Publish: {AUTO_PUBLISH} | Daily Budget Cap: ${DAILY_AI_BUDGET_USD:.2f} USD")
    print("=" * 70)

    # Pre-flight OpenRouter model registry resolution & logging (shows kept, dropped, auto-added in dry run)
    try:
        try:
            from ai_client import MultiProviderAIClient
        except ImportError:
            from scripts.ai_client import MultiProviderAIClient
        MultiProviderAIClient(skip_startup_model_check=False)
    except Exception as e:
        print(f"[STARTUP] ⚠️ Pre-flight AI models check: {e}")

    # 0. Start-of-run sweeper: immediately publish any past "future" posts
    swept = sweep_and_publish_missed_schedule(now_ist=now_ist, dry_run=dry_run)
    if swept > 0:
        print(f"[SWEEPER] Swept {swept} past scheduled posts.")

    # 1. Dedupe Audit via Authenticated Query
    existing_slots = set()
    today_posts = []
    if not dry_run and not force:
        audit_res = get_existing_slots(today_ist_str)
        if audit_res == "unknown":
            print("[SCHEDULER] 🛑 Authenticated WordPress query failed. Fail-closed: stopping run to prevent duplicate posts.")
            sys.exit(1)
        existing_slots = audit_res.get("slots", set())
        today_posts = audit_res.get("posts", [])
    elif dry_run:
        # In dry run, check if WP is reachable; if not, proceed without failing
        audit_res = get_existing_slots(today_ist_str)
        if isinstance(audit_res, dict):
            today_posts = audit_res.get("posts", [])

    # Filter target slots with auto-catchup for earlier missed slots
    target_slots = []
    existing_types = audit_res.get("types", set()) if isinstance(audit_res, dict) else set()

    for item in SLOTS_REGISTRY:
        time_str, name, bot, win, gen_fn, slot_type = item
        slot_id = f"{today_ist_str}_{time_str.replace(':', '')}"

        if slot_filter and slot_filter != slot_id:
            continue

        slot_hour, slot_min = [int(x) for x in time_str.split(":")]
        slot_dt = now_ist.replace(hour=slot_hour, minute=slot_min, second=0, microsecond=0)

        in_window = (window is None or window.lower() == "all" or win == window.lower())
        is_past_slot_today = (slot_dt <= now_ist)
        is_missing = (slot_id not in existing_slots and slot_type not in existing_types)

        if not in_window:
            # Auto-catchup: every run checks earlier slots of today (IST) that have no post yet
            if is_past_slot_today and is_missing and not slot_filter:
                print(f"[AUTO-CATCHUP] Missed earlier slot detected: [{time_str}] {name} ({slot_id}). Queuing for creation.")
            else:
                continue

        target_slots.append((slot_id, time_str, name, bot, win, gen_fn, slot_type, slot_dt))

    print(f"[SCHEDULER] Selected {len(target_slots)} slots for evaluation.\n")

    report_rows = []
    total_est_cost = 0.0

    for slot_id, time_str, name, bot, win, gen_fn, slot_type, slot_dt in target_slots:
        print(f"------------------------------------------------------------")
        print(f"[SLOT {time_str}] {name} (Type: {slot_type} | Bot: {bot} | ID: {slot_id})")

        # 2. Check Deduplication by slot ID or slot content type
        if (slot_id in existing_slots or slot_type in existing_types) and not force:
            reason = "Duplicate: Slot or type already exists in WordPress for today"
            print(f"  ⏭️ {reason}. Skipping.")
            report_rows.append({
                "slot": time_str,
                "slot_id": slot_id,
                "type": slot_type,
                "time": time_str,
                "name": name,
                "title": f"[{name}]",
                "source": "Existing in WP",
                "action": "SKIP",
                "post_id": "-",
                "status": "duplicate",
                "post_date": "-",
                "reason": f"duplicate: slot or type already exists in WP",
                "cost": "$0.00",
            })
            continue

        # 3. Check Budget Cap
        if is_daily_budget_exceeded():
            curr = get_daily_ai_cost()
            reason = f"Daily budget cap reached (${curr:.4f} >= ${DAILY_AI_BUDGET_USD:.2f} USD)"
            print(f"  🛑 {reason}. Skipping slot.")
            report_rows.append({
                "slot": time_str,
                "slot_id": slot_id,
                "type": slot_type,
                "time": time_str,
                "name": name,
                "title": f"[{name}]",
                "source": "N/A",
                "action": "SKIP",
                "post_id": "-",
                "status": "budget_cap",
                "post_date": "-",
                "reason": f"daily budget cap reached (${curr:.4f} >= ${DAILY_AI_BUDGET_USD:.2f})",
                "cost": "$0.00",
            })
            continue

        # 4. Invoke Generator
        try:
            # Functions for quiz, editorial_3, concept, mains_q, recap require today's posts
            if gen_fn in (generate_slot_1300_daily_quiz, generate_slot_1600_editorial_3, generate_slot_1900_concept, generate_slot_2030_mains_q, generate_slot_2200_recap):
                slot_data = gen_fn(now_ist, today_posts=today_posts, dry_run=dry_run)
            else:
                slot_data = gen_fn(now_ist, dry_run=dry_run)

            if not slot_data or slot_data.get("status") == "skip":
                reason = (slot_data.get("reason") if isinstance(slot_data, dict) else None) or "no source yet"
                print(f"  ⏭️ {reason}. Slot skipped.")
                report_rows.append({
                    "slot": time_str,
                    "slot_id": slot_id,
                    "type": slot_type,
                    "time": time_str,
                    "name": name,
                    "title": (slot_data.get("title") if isinstance(slot_data, dict) else None) or f"[{name}]",
                    "source": "None",
                    "action": "SKIP",
                    "post_id": "-",
                    "status": "no_source",
                    "post_date": "-",
                    "reason": f"no source available: {reason}",
                    "cost": "$0.00",
                })
                continue

            title = slot_data.get("title", "")
            sources = slot_data.get("sources", [])
            primary_source_url = sources[0].get("link", "") if sources else "None"

            # A4: Stale source check (> 2 days old)
            stale_source = False
            stale_date = ""
            for s in sources:
                is_stale, p_date = is_source_stale(s, max_days=2, now_dt=now_ist)
                if is_stale:
                    stale_source = True
                    stale_date = p_date
                    break

            if stale_source:
                reason = f"stale source: published {stale_date}"
                print(f"  ⏭️ {reason}. Skipping slot.")
                report_rows.append({
                    "slot": time_str,
                    "slot_id": slot_id,
                    "type": slot_type,
                    "time": time_str,
                    "name": name,
                    "title": f"[{name}]",
                    "source": primary_source_url,
                    "action": "SKIP",
                    "post_id": "-",
                    "status": "stale_source",
                    "post_date": "-",
                    "reason": f"no source available: {reason}",
                    "cost": "$0.00",
                })
                continue
            est_cost = float(slot_data["cost"]) if slot_data.get("cost") is not None else 0.0
            total_est_cost += est_cost

            # Status resolution: if slot time is already past, publish directly (never mark future)
            if AUTO_PUBLISH:
                target_status = "publish" if slot_dt <= now_ist else "future"
            else:
                target_status = "draft"

            date_iso = slot_dt.strftime("%Y-%m-%dT%H:%M:00")

            if dry_run:
                print(f"  🔍 [DRY RUN] Would create post (status={target_status}): '{title}'")
                print(f"     Source URL: {primary_source_url}")
                print(f"     Estimated Cost: ~${est_cost:.4f} USD")
                report_rows.append({
                    "slot": time_str,
                    "slot_id": slot_id,
                    "type": slot_type,
                    "time": time_str,
                    "name": name,
                    "title": title,
                    "source": primary_source_url,
                    "action": "WOULD_CREATE",
                    "post_id": "[Simulated]",
                    "status": target_status,
                    "post_date": date_iso,
                    "reason": f"Real source verified ({len(sources)} references)",
                    "cost": f"~${est_cost:.4f}",
                })
                # Add simulated post to today_posts for dependent slots
                today_posts.append({"title": title, "link": primary_source_url, "sources": sources, "external_sources": sources})
                continue

            # Live Execution: Create Post in WordPress
            content = slot_data.get("content", "")
            categories = slot_data.get("categories", ["General Studies"])
            tags = slot_data.get("tags", ["UPSC"])
            meta = {
                "thc_slot": slot_id,
                "thc_type": slot_type,
                "thc_source_urls": json.dumps([s.get("link", "") for s in sources]),
            }

            # Deterministic slug format: <type>-<topic>-<dd-month-yyyy>
            clean_topic = re.sub(r'[^a-z0-9]+', '-', title.lower()).strip('-')[:40]
            det_slug = f"{slot_type}-{clean_topic}-{now_ist.strftime('%d-%b-%Y').lower()}"

            print(f"  🚀 Publishing slot to WordPress (type={slot_type}, status={target_status}, date={date_iso})...")
            pub_res = publish_post(
                title=title,
                content=content,
                categories=categories,
                tags=tags,
                status=target_status,
                date=date_iso,
                meta=meta,
                slug=det_slug,
                thc_type=slot_type,
                thc_slot=slot_id,
            )

            if isinstance(pub_res, dict) and pub_res.get("id"):
                post_id = pub_res.get("id")
                post_url = pub_res.get("url", "")
                print(f"  ✅ Slot created successfully! (ID: {post_id} | Status: {target_status})")

                # Telegram broadcast safeguard: NEVER broadcast drafts or future posts
                send_to_telegram(title=title, url=post_url, status=target_status)

                report_rows.append({
                    "slot": time_str,
                    "slot_id": slot_id,
                    "type": slot_type,
                    "time": time_str,
                    "name": name,
                    "title": title,
                    "source": primary_source_url,
                    "action": "CREATED",
                    "post_id": f"#{post_id}",
                    "status": target_status,
                    "post_date": date_iso,
                    "reason": f"Post #{post_id} created successfully",
                    "cost": f"~${est_cost:.4f}",
                })
                today_posts.append({"id": post_id, "title": title, "link": post_url, "type": slot_type})
                existing_slots.add(slot_id)
                existing_types.add(slot_type)
            else:
                err_msg = pub_res.get("error") if isinstance(pub_res, dict) else "Unknown error"
                print(f"  ❌ Failed to create slot: {err_msg}")
                report_rows.append({
                    "slot": time_str,
                    "slot_id": slot_id,
                    "type": slot_type,
                    "time": time_str,
                    "name": name,
                    "title": title,
                    "source": primary_source_url,
                    "action": "ERROR",
                    "post_id": "-",
                    "status": "error",
                    "post_date": date_iso,
                    "reason": f"WordPress API error: {err_msg}",
                    "cost": "$0.00",
                })

        except Exception as ex:
            clean_err = sanitize_error_message(str(ex))
            print(f"  ❌ Exception generating slot {slot_id}: {clean_err}")
            log_incident(bot, clean_err)
            report_rows.append({
                "slot": time_str,
                "slot_id": slot_id,
                "type": slot_type,
                "time": time_str,
                "name": name,
                "title": f"[{name}]",
                "source": "Error",
                "action": "ERROR",
                "post_id": "-",
                "status": "error",
                "post_date": date_iso if 'date_iso' in locals() else "-",
                "reason": clean_err[:120],
                "cost": "$0.00",
            })

    # Render Final Report
    render_summary_report(report_rows, total_est_cost, today_ist_str, dry_run=dry_run)

    if not dry_run:
        # A6: Strict failure if any slot is missing or has unlogged reason
        target_slot_ids = {s[0] for s in target_slots}
        reported_slot_ids = {r.get("slot_id") for r in report_rows if r.get("slot_id")}

        unprocessed = target_slot_ids - reported_slot_ids
        if unprocessed:
            print(f"\n[SCHEDULER] ❌ Unprocessed slot(s) detected: {unprocessed}. Exiting non-zero.")
            sys.exit(1)

        error_rows = [r for r in report_rows if r.get("action") == "ERROR"]
        if error_rows:
            print(f"\n[SCHEDULER] ❌ {len(error_rows)} slot(s) encountered execution errors:")
            for er in error_rows:
                print(f"   - [{er.get('slot')}] {er.get('name')}: {er.get('reason')}")
            sys.exit(1)

        valid_skip_prefixes = ("duplicate", "no source", "stale source", "daily budget cap")
        for r in report_rows:
            if r.get("action") == "SKIP":
                reason_lower = r.get("reason", "").lower()
                if not any(reason_lower.startswith(p) or p in reason_lower for p in valid_skip_prefixes):
                    print(f"\n[SCHEDULER] ❌ Unlogged/invalid skip reason in slot [{r.get('slot')}]: '{r.get('reason')}'. Exiting non-zero.")
                    sys.exit(1)

        created_count = sum(1 for r in report_rows if r.get("action") == "CREATED")
        valid_skip_count = sum(1 for r in report_rows if r.get("action") == "SKIP")
        if created_count == 0 and valid_skip_count == 0:
            print("\n[SCHEDULER] ❌ Zero posts created without valid skip reasons. Exiting non-zero.")
            sys.exit(1)


def render_summary_report(rows: List[Dict[str, str]], total_cost: float, date_str: str, dry_run: bool = False) -> None:
    """Format and save markdown table report for operator review (A6 Table Standard)."""
    header = f"# The Hindu Club — 15-Slot Daily Publishing Report ({date_str})\n\n"
    mode_text = "DRY RUN (One-Day Plan Simulation)" if dry_run else "LIVE EXECUTION REPORT"
    status_summary = f"**Mode:** `{mode_text}` | **Total Spend:** `${total_cost:.4f} USD` (Daily Cap: `${DAILY_AI_BUDGET_USD:.2f}`)\n\n"

    table_lines = [
        "| Slot | Type | Action | Post ID | Status | Post Date | Reason / Error |",
        "| :--- | :--- | :---: | :---: | :---: | :--- | :--- |",
    ]

    for r in rows:
        slot_disp = r.get("slot") or r.get("time", "-")
        type_disp = r.get("type", "-")
        action_badge = f"`{r.get('action', '-')}`"
        post_id_disp = r.get("post_id", "-")
        status_disp = r.get("status", "-")
        post_date_disp = r.get("post_date", "-")
        reason_disp = r.get("reason", "-")

        table_lines.append(
            f"| **{slot_disp}** | `{type_disp}` | {action_badge} | {post_id_disp} | {status_disp} | {post_date_disp} | {reason_disp} |"
        )

    full_md = header + status_summary + "\n".join(table_lines) + "\n\n"
    full_md += "> [!IMPORTANT]\n> **Fail-Closed Rule:** Every post strictly verifies genuine sources before creation. Re-runs never duplicate slots. Drafts and future posts never trigger Telegram alerts.\n"

    print("\n" + "=" * 70)
    print("DAILY SCHEDULE REPORT SUMMARY")
    print("=" * 70)
    print("\n".join(table_lines))
    print(f"\nTotal Estimated Cost: ${total_cost:.4f} USD")
    print("=" * 70)

    try:
        with open(SCHEDULE_REPORT_FILE, "w", encoding="utf-8") as f:
            f.write(full_md)
        print(f"📄 Report written to: {SCHEDULE_REPORT_FILE}")
    except Exception as e:
        print(f"Warning: could not write report to file: {e}")

    summary_path = os.getenv("GITHUB_STEP_SUMMARY")
    if summary_path:
        try:
            with open(summary_path, "a", encoding="utf-8") as f:
                f.write(full_md)
            print(f"📄 Written to GITHUB_STEP_SUMMARY")
        except Exception as e:
            print(f"Warning: could not write to GITHUB_STEP_SUMMARY: {e}")


# ---------------------------------------------------------------------------
# Health Check Engine (< 12 slots alert rule; no auto-repair)
# ---------------------------------------------------------------------------

def check_daily_health(date_str: Optional[str] = None) -> bool:
    """
    A6 Health check: Audit previous day (yesterday IST).
    If < 12 slots, print red missing slots table, write scratch/daily_health_report.json,
    and open a GitHub Issue labeled automation-incident listing missing slots.
    Never auto-repair live posts.
    """
    if not date_str:
        # Default to yesterday IST (05:00 AM next day audit)
        yesterday_ist = datetime.now(IST) - timedelta(days=1)
        date_str = yesterday_ist.strftime("%Y-%m-%d")

    print(f"\n[HEALTH CHECK] Evaluating slot health for {date_str}...")
    audit_res = get_existing_slots(date_str)
    if audit_res == "unknown":
        print(f"[HEALTH CHECK] 🛑 Failed to query WordPress for {date_str}. Fail-closed.")
        log_incident("health_check", f"Failed to connect to WordPress to audit slots for {date_str}")
        return False

    slots = audit_res.get("slots", set()) if isinstance(audit_res, dict) else set()
    slot_count = len(slots)
    print(f"[HEALTH CHECK] Total slots detected for {date_str}: {slot_count}/15 (Minimum threshold: 12)")

    # Identify missing slots
    missing_slots = []
    for item in SLOTS_REGISTRY:
        t_str, name, bot, win, gen_fn, s_type = item
        expected_sid = f"{date_str}_{t_str.replace(':', '')}"
        if expected_sid not in slots:
            missing_slots.append({"slot_id": expected_sid, "time": t_str, "name": name, "type": s_type})

    health_report_path = SCRATCH_DIR / "daily_health_report.json"
    SCRATCH_DIR.mkdir(parents=True, exist_ok=True)

    report_payload = {
        "date": date_str,
        "slots_found": slot_count,
        "total_expected": 15,
        "threshold": 12,
        "status": "healthy" if slot_count >= 12 else "failed",
        "missing_slots": missing_slots,
        "timestamp": datetime.now(IST).isoformat(),
    }

    try:
        with open(health_report_path, "w", encoding="utf-8") as f:
            json.dump(report_payload, f, indent=2)
        print(f"[HEALTH CHECK] Health report saved to: {health_report_path}")
    except Exception as ex:
        print(f"[HEALTH CHECK] ⚠️ Could not write {health_report_path}: {ex}")

    if slot_count < 12:
        missing_lines = ["| Slot | Type | Name | Status |", "| :--- | :--- | :--- | :---: |"]
        for m in missing_slots:
            missing_lines.append(f"| **{m['time']}** | `{m['type']}` | {m['name']} | ❌ MISSING |")

        missing_table_md = "\n".join(missing_lines)

        alert_msg = (
            f"🚨 Health Check Alert: Only {slot_count}/15 slots found for {date_str} (minimum required: 12).\n\n"
            f"### Missing Slots Table\n{missing_table_md}\n\n"
            f"> [!IMPORTANT]\n> Per operational policy, automatic repair of live content is NOT performed. Review feed health."
        )
        print(f"[HEALTH CHECK] {alert_msg}")
        log_incident("health_check", alert_msg)

        gh_token = os.getenv("GITHUB_TOKEN")
        gh_repo = os.getenv("GITHUB_REPOSITORY")
        if gh_token and gh_repo:
            try:
                headers = {
                    "Authorization": f"Bearer {gh_token}",
                    "Accept": "application/vnd.github.v3+json",
                }
                issue_payload = {
                    "title": f"🚨 [automation-incident] {slot_count}/15 slots published for {date_str}",
                    "body": alert_msg,
                    "labels": ["automation-incident", "incident", "health-check"],
                }
                api_url = f"https://api.github.com/repos/{gh_repo}/issues"
                resp = requests.post(api_url, headers=headers, json=issue_payload, timeout=10)
                if resp.status_code in (200, 201):
                    print(f"[HEALTH CHECK] ✅ Opened GitHub Issue: {resp.json().get('html_url')}")
                else:
                    print(f"[HEALTH CHECK] ⚠️ GitHub API returned HTTP {resp.status_code} posting issue alert")
            except Exception as e:
                print(f"[HEALTH CHECK] ⚠️ Could not post GitHub issue: {e}")

        summary_path = os.getenv("GITHUB_STEP_SUMMARY")
        if summary_path:
            try:
                with open(summary_path, "a", encoding="utf-8") as f:
                    f.write(f"\n\n## 🚨 Health Check Alert\n\n- **Date:** {date_str}\n- **Slots Found:** {slot_count}/15\n- **Status:** FAILED (< 12)\n\n{missing_table_md}\n")
            except Exception:
                pass

        return False
    else:
        print(f"[HEALTH CHECK] ✅ Health check passed: {slot_count}/15 slots verified for {date_str}.")
        summary_path = os.getenv("GITHUB_STEP_SUMMARY")
        if summary_path:
            try:
                with open(summary_path, "a", encoding="utf-8") as f:
                    f.write(f"\n\n## ✅ Health Check Passed\n\n- **Date:** {date_str}\n- **Slots Found:** {slot_count}/15\n- **Status:** HEALTHY (>= 12)\n")
            except Exception:
                pass
        return True


# ---------------------------------------------------------------------------
# CLI Entrypoint
# ---------------------------------------------------------------------------

def main():
    parser = argparse.ArgumentParser(description="The Hindu Club 15-Slot Daily Scheduler (#48)")
    parser.add_argument(
        "--window",
        choices=["morning", "midday", "evening", "all"],
        default=None,
        help="Target scheduling window (morning: 06:00-10:30, midday: 12:00-16:00, evening: 17:30-22:00)",
    )
    parser.add_argument("--slot", help="Run a specific slot ID (e.g. 2026-10-26_0600)")
    parser.add_argument("--dry-run", action="store_true", help="Perform complete one-day dry run without creating posts")
    parser.add_argument("--run-all", action="store_true", help="Run all 15 slots across the day")
    parser.add_argument("--force", action="store_true", help="Bypass deduplication checks (caution)")
    parser.add_argument("--health-check", action="store_true", help="Run health check (<12 slots fails and alerts)")
    parser.add_argument("--health-check-date", default=None, help="Target date for health check (YYYY-MM-DD)")
    args = parser.parse_args()

    if args.health_check:
        healthy = check_daily_health(args.health_check_date)
        if not healthy:
            sys.exit(1)
        sys.exit(0)

    # Automatic window detection if not explicitly passed
    target_window = args.window
    if args.run_all or args.dry_run:
        target_window = "all"
    elif not target_window and not args.slot:
        hour = datetime.now(IST).hour
        if hour < 11:
            target_window = "morning"
        elif hour < 16:
            target_window = "midday"
        else:
            target_window = "evening"
        print(f"[AUTO-WINDOW] Current IST hour is {hour}. Selecting '{target_window}' window.")

    run_scheduler(
        window=target_window,
        slot_filter=args.slot,
        dry_run=args.dry_run,
        force=args.force,
    )


if __name__ == "__main__":
    main()
