"""
TheHindu.Club — What to Read in The Hindu Today (Daily 6:30 AM IST Initiative)
================================================================================
Guides civil services aspirants on what to read from today's The Hindu broadsheet,
mapping each editorial, lead article, and national report to the UPSC GS Papers I-IV syllabus,
highlighting key terms, and explicitly filtering out what to skip.

Supports:
1. Direct Hindu e-Paper PDF extraction from `epaper_inbox/`
2. Autonomous multi-model AI synthesis if no PDF is dropped
3. 100% automated WordPress REST API publishing and Telegram distribution

Run:
  python what_to_read_poster.py
  python what_to_read_poster.py --preview
"""

import os
import sys
import re
import json
import glob
from pathlib import Path
from datetime import datetime, timezone, timedelta

from config import (
    EDITORIAL_LABELS,
    TESTBOOK_AFFILIATE_URL,
    AMAZON_AFFILIATE_TAG,
)
from ai_client import generate_text
from unified_publisher import publish as publish_post
from telegram_sharer import send_to_telegram

IST = timezone(timedelta(hours=5, minutes=30))


def extract_text_from_epaper_pdf(pdf_path: str, max_pages: int = 16) -> str:
    """Extract text from the dropped e-paper PDF."""
    try:
        from pypdf import PdfReader
        reader = PdfReader(pdf_path)
        total_pages = len(reader.pages)
        print(f"[E-PAPER PARSER] Found PDF with {total_pages} pages: {pdf_path}")
        
        extracted_text = []
        # Target pages: All pages up to max_pages
        for i in range(min(total_pages, max_pages)):
            page_text = reader.pages[i].extract_text()
            if page_text:
                extracted_text.append(f"--- PAGE {i+1} ---\n{page_text}")
        
        full_content = "\n\n".join(extracted_text)
        print(f"[E-PAPER PARSER] ✅ Extracted {len(full_content)} characters from e-paper.")
        return full_content
    except Exception as e:
        print(f"[E-PAPER PARSER] ⚠️ Error parsing PDF: {e}")
        return ""


def find_today_epaper_pdf() -> str:
    """Check epaper_inbox for today's or the latest e-paper PDF."""
    root_dir = Path(__file__).resolve().parent.parent
    inbox = root_dir / "epaper_inbox"
    if not inbox.exists():
        return ""

    pdf_files = list(inbox.glob("*.pdf"))
    if not pdf_files:
        return ""

    # Sort by modification time, newest first
    pdf_files.sort(key=lambda p: p.stat().st_mtime, reverse=True)
    return str(pdf_files[0])


def generate_what_to_read():
    """Generate the daily 'What to Read in The Hindu Today' post."""
    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")
    date_compact = today.strftime("%d-%m-%Y")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Generating sample 'What to Read' roadmap.")
        sample_html = f"""
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-left:4px solid #046A38; padding:16px; border-radius:8px; margin-bottom:20px;">
            <h3 style="margin-top:0; color:#064e3b;">🎯 Daily Reading Objective for {date_str}</h3>
            <p style="margin:0; font-size:14px; color:#14532d; line-height:1.6;">
                Today's The Hindu broadsheet is heavily weighted toward <strong>GS Paper II (Fiscal Federalism & Supreme Court bail directives)</strong> and <strong>GS Paper III (RBI digital currency framework & Great Nicobar ecology)</strong>. Total recommended broadsheet reading time: <strong>45 Minutes</strong>.
            </p>
        </div>

        <h2>1. The Editorial Page (Page 6) — High Yield Analysis</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%; font-size:13px; margin-bottom:20px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Article / Column</th>
                <th>GS Paper Mapping</th>
                <th>Priority</th>
                <th>Why It Matters & Key Concepts</th>
            </tr>
            <tr>
                <td><strong>Lead Editorial: Fiscal Federalism at a Crossroads</strong></td>
                <td><span style="background:#f3e8ff; color:#6b21a8; padding:2px 6px; border-radius:4px; font-weight:bold;">GS II: Polity</span></td>
                <td><strong style="color:#059669;">MUST READ</strong></td>
                <td>Article 270 devolution, Terms of Reference of 16th Finance Commission, non-divisible cess proliferation. Note down Sarkaria Commission quotes.</td>
            </tr>
            <tr>
                <td><strong>Op-Ed: Reforming Pre-Trial Bail Procedures</strong></td>
                <td><span style="background:#f3e8ff; color:#6b21a8; padding:2px 6px; border-radius:4px; font-weight:bold;">GS II: Judiciary</span></td>
                <td><strong style="color:#059669;">MUST READ</strong></td>
                <td>Article 21 personal liberty vs undertrial detention under BNSS. Note 14-day mandatory hearing timeline.</td>
            </tr>
        </table>

        <h2>2. National, Economy & World Sections (Pages 8–14)</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%; font-size:13px; margin-bottom:20px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Headline</th>
                <th>Syllabus Mapping</th>
                <th>Actionable Notes for Aspirants</th>
            </tr>
            <tr>
                <td><strong>RBI Updates Offline CBDC Protocols</strong></td>
                <td><span style="background:#ecfdf5; color:#047857; padding:2px 6px; border-radius:4px; font-weight:bold;">GS III: Economy</span></td>
                <td>Near Field Communication (NFC) token exchange. Differentiate wholesale (e₹-W) vs retail (e₹-R). Section 22 of RBI Act.</td>
            </tr>
            <tr>
                <td><strong>Great Nicobar Port Wildlife Sanctuary Buffers</strong></td>
                <td><span style="background:#e0f2fe; color:#0369a1; padding:2px 6px; border-radius:4px; font-weight:bold;">GS III: Environment</span></td>
                <td>Nicobar megapode and leatherback turtle habitat conservation corridors. Strategic maritime transshipment vs ecological fragility.</td>
            </tr>
        </table>

        <h2>3. 🚫 What to Skip Today (Zero-Yield Filter)</h2>
        <div style="background:#fff1f2; border:1px solid #fecdd3; border-left:4px solid #e11d48; padding:14px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:18px; font-size:13px; color:#881337; line-height:1.6;">
                <li><strong>Local Party Campaign Rallies:</strong> High political rhetoric, zero institutional significance.</li>
                <li><strong>State Assembly Seat Speculation:</strong> Factual candidate lists carry no exam utility.</li>
                <li><strong>City Page Crime Briefs:</strong> Skip district police FIR registers.</li>
            </ul>
        </div>
        """
        return sample_html, date_str

    epaper_pdf = find_today_epaper_pdf()
    pdf_context = ""
    if epaper_pdf:
        print(f"[WHAT-TO-READ] 📰 Processing subscriber e-paper: {epaper_pdf}")
        raw_text = extract_text_from_epaper_pdf(epaper_pdf, max_pages=16)
        # Limit text snippet sent to AI to 35,000 characters
        pdf_context = raw_text[:35000] if raw_text else ""

    if pdf_context:
        ground_truth_context = f"GROUND TRUTH FROM TODAY'S THE HINDU E-PAPER:\n{pdf_context}\n"
    else:
        ground_truth_context = "Synthesize today's genuine ongoing national and international themes relevant to UPSC CSE 2026/2027."

    prompt = f"""You are a master UPSC Civil Services Examination mentor writing for "TheHindu.Club".
Today is {date_str}.

TASK:
Write the authoritative daily morning roadmap: "What to Read in The Hindu Today ({date_str}) | UPSC Syllabus Mapping & Aspirant Guide".

{ground_truth_context}

STRUCTURE:
1. **Executive Reading Summary**: Overall tone of today's newspaper, target reading time (e.g. 45-50 mins), and key GS papers prioritized today.
2. **Editorial & Opinion Page Analysis (Pages 6-7)**:
   - Provide a clean HTML table with columns: [Article Title & Author, GS Paper Mapping, Priority (Must Read / Optional), Why It Matters & Core Concepts].
   - Provide bullet points under each major article with exact constitutional articles, committee names, economic indicators, and Mains answer linkages.
3. **National, Economy, Science & Global Pages**:
   - Provide a clean HTML table with columns: [Headline, Syllabus Tag, Actionable Notes & Prelims Pointers].
4. **What to Skip Today (The Zero-Yield Filter)**:
   - Explicitly list 3-4 sections or political news stories that aspirants should SKIP to save study time (e.g., party internal disputes, crime blotters, election rallies).
5. **Quick Conceptual Micro-Drill**: One 4-option MCQ based on today's leading issue.

FORMAT: Return ONLY clean HTML body content with <h2>, <h3>, <p>, <table>, <tr>, <th>, <td>, <ul>, <li>, <strong>, <span> tags.
Do NOT use markdown. HTML only. Ensure tables are styled with border-collapse and clean borders.

TONE: Decisive, disciplined, authoritative gazetted officer mentor."""

    print(f"[AI ENGINE] Generating 'What to Read' roadmap for {date_str}...")
    try:
        content = generate_text(prompt)
        content = re.sub(r"^```(?:html)?\s*", "", content.strip())
        content = re.sub(r"\s*```$", "", content.strip())
        return content, date_str
    except Exception as e:
        print(f"[AI ENGINE] ❌ Error generating What to Read: {e}")
        sys.exit(1)


def build_what_to_read_html(raw_content, date_str):
    """Wrap What to Read content with The Hindu Club branding, tools showcase, and affiliate CTAs."""

    banner = f"""
    <div style="background: linear-gradient(135deg, #0A192F 0%, #112240 100%); color: #ffffff; padding: 22px; border-radius: 12px; margin-bottom: 25px; border-left: 6px solid #D97706; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <div style="font-family: monospace; font-size: 11px; color: #fbbf24; text-transform: uppercase; letter-spacing: 0.1em; font-weight: bold; margin-bottom: 6px;">
            ⚡ DAILY MORNING 06:30 AM ASPIRANT INITIATIVE • THEHINDU.CLUB
        </div>
        <h1 style="font-family: serif; font-size: 24px; font-weight: bold; margin: 0 0 8px 0; color: #ffffff; line-height: 1.3;">
            What to Read in The Hindu Today: {date_str}
        </h1>
        <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 1.5;">
            Syllabus-mapped guidance for UPSC CSE Prelims & Mains. Cut broadsheet reading time from 2.5 hours to 45 focused minutes.
        </p>
    </div>
    """

    tools_cta = f"""
    <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 10px; padding: 18px; margin: 30px 0; font-family: sans-serif;">
        <div style="font-weight: bold; font-size: 14px; color: #0A192F; margin-bottom: 6px; font-family: serif;">
            🛠️ Complement Your Morning Reading with TheHindu Suite (100% Free & Offline):
        </div>
        <p style="font-size: 12px; color: #64748b; margin: 0 0 12px 0;">Zero server uploads • 100% client-side privacy.</p>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; font-size: 12px;">
            <a href="https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #1e40af; font-weight: 600; display: block;">📷 Photo & Sign Resizer (20–50 KB) &rarr;</a>
            <a href="https://mediumturquoise-dog-510606.hostingersite.com/descriptive-typing/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #046A38; font-weight: 600; display: block;">⌨️ 22-Exam Typing Simulator &rarr;</a>
            <a href="https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #b45309; font-weight: 600; display: block;">🎂 Official Age & Cutoff Reckoner &rarr;</a>
            <a href="https://mediumturquoise-dog-510606.hostingersite.com/tools/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #4338ca; font-weight: 600; display: block;">📁 All 8 Digital Platforms Vault &rarr;</a>
        </div>
    </div>
    """

    footer = f"""
    <div style="margin-top: 35px; padding-top: 18px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #64748b; text-align: center;">
        <p style="margin: 0 0 8px 0;">
            Published daily at 06:30 AM IST by <strong>The Hindu Club Editorial Desk</strong>.
        </p>
        <p style="margin: 0;">
            Join our discussion community & download daily PDF compendiums on Telegram: 
            <a href="https://t.me/thehindubackups" style="color: #0284c7; font-weight: bold; text-decoration: none;">@thehindubackups</a>
        </p>
    </div>
    """

    return banner + raw_content + tools_cta + footer


def extract_reading_plan_meta(raw_content: str) -> dict:
    """Extract structured read items and skip items from What to Read HTML."""
    read_items = []
    skip_items = []

    try:
        from bs4 import BeautifulSoup
        soup = BeautifulSoup(raw_content, "html.parser")

        # 1. Parse tables for Must Read articles
        for row in soup.find_all("tr"):
            cells = row.find_all(["td", "th"])
            if len(cells) >= 3:
                row_text = " ".join([c.get_text() for c in cells])
                if "MUST READ" in row_text.upper() or "PRIORITY" not in row_text.upper():
                    title = cells[0].get_text(strip=True)
                    paper = cells[1].get_text(strip=True) if len(cells) > 1 else "GS"
                    why = cells[3].get_text(strip=True) if len(cells) > 3 else (cells[2].get_text(strip=True) if len(cells) > 2 else "")
                    if title and not any(h in title.lower() for h in ["article", "column", "headline"]):
                        read_items.append({
                            "title": title[:100],
                            "paper": paper[:30],
                            "duration": "10m",
                            "why": why[:200]
                        })
                        if len(read_items) >= 4:
                            break

        # 2. Parse What to Skip
        for li in soup.find_all("li"):
            text = li.get_text(strip=True)
            if ":" in text:
                parts = text.split(":", 1)
                skip_items.append({
                    "title": parts[0].strip()[:80],
                    "reason": parts[1].strip()[:150]
                })
            else:
                skip_items.append({
                    "title": text[:80],
                    "reason": "Low syllabus relevance; filter out."
                })
            if len(skip_items) >= 4:
                break
    except Exception as e:
        print(f"[WHAT-TO-READ] Note on meta extraction: {e}")

    # Fallback to high-yield defaults if empty
    if not read_items:
        read_items = [
            {
                "title": "Lead Editorial: Fiscal Federalism & Finance Commission",
                "paper": "GS-II / GS-III",
                "duration": "12m",
                "why": "Article 270 devolution, non-divisible cess proliferation, and state fiscal space."
            },
            {
                "title": "Supreme Court Directives on Personal Liberty & Bail",
                "paper": "GS-II Polity",
                "duration": "10m",
                "why": "Article 21 safeguards, undertrial incarceration limits, and BNSS provisions."
            },
            {
                "title": "Green Hydrogen Ecosystem & National Decarbonization",
                "paper": "GS-III Ecology",
                "duration": "8m",
                "why": "Electrolyser domestic manufacturing incentives and net-zero 2070 roadmap."
            },
            {
                "title": "India-EFTA Trade & Economic Partnership Agreement",
                "paper": "GS-II IR",
                "duration": "10m",
                "why": "$100B investment commitment, IPR balance, and manufacturing linkages."
            }
        ]

    if not skip_items:
        skip_items = [
            {
                "title": "Party political rallies, seat-sharing rhetoric & poll mudslinging",
                "reason": "Zero syllabus yield; purely partisan campaign noise."
            },
            {
                "title": "Domestic sporting tournaments & match scorecards",
                "reason": "Non-statutory news; outside competitive examination syllabus."
            },
            {
                "title": "City crime briefs, traffic diversions & municipal hearings",
                "reason": "Localized administrative trivia with zero national policy relevance."
            },
            {
                "title": "Celebrity lifestyle interviews & entertainment industry reports",
                "reason": "Commercial feature content; skip completely."
            }
        ]

    return {
        "thc_read_items": json.dumps(read_items),
        "thc_skip_items": json.dumps(skip_items)
    }


def main():
    print("=" * 60)
    print("  TheHindu.Club — What to Read in The Hindu Today (06:30 AM IST)")
    if "--preview" in sys.argv:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    print("=" * 60)

    raw_content, date_str = generate_what_to_read()
    full_html = build_what_to_read_html(raw_content, date_str)

    title = f"What to Read in The Hindu Today: {date_str} | UPSC Syllabus Mapping & Editorial Roadmap"

    if "--preview" in sys.argv:
        preview_file = Path(__file__).resolve().parent.parent / "preview_what_to_read.html"
        preview_file.write_text(full_html, encoding="utf-8")
        print(f"\n✅ Preview successfully generated!\n   Saved to: {preview_file}")
        return

    # Extract structured reading plan JSON meta
    meta = extract_reading_plan_meta(raw_content)

    # Publish to configured platform
    labels = ["What to Read in The Hindu", "The Hindu Editorial Analysis", "UPSC Preparation", "Civil Services"]
    print(f"\n[PUBLISHING] Publishing What to Read post: '{title}'...")
    result = publish_post(title=title, content=full_html, labels=labels, is_draft=False, meta=meta)

    post_url = result.get("url", "") if isinstance(result, dict) else str(result or "")

    if post_url:
        print(f"[PUBLISHING] ✅ Successfully published: {post_url}")
        
        # Share to Telegram
        try:
            send_to_telegram(
                title=f"What to Read in The Hindu Today ({date_str})",
                url=post_url,
                snippet="Daily 06:30 AM Aspirant Roadmap: GS Papers I-IV Article-by-Article Syllabus Mapping, Model Answer Pointers, and What to Skip Today."
            )
        except Exception as tg_err:
            print(f"[TELEGRAM] ⚠️ Telegram share notice: {tg_err}")
    else:
        print("[PUBLISHING] ❌ Failed to publish post.")
        sys.exit(1)


if __name__ == "__main__":
    main()
