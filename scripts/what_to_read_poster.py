"""
TheHindu.Club — What to Read Today (The Hindu & The Indian Express)
===================================================================
Guides civil services aspirants on what to read from today's national broadsheets:
The Hindu & The Indian Express (Editorials, Opinion, and Explained sections).
Maps each editorial, opinion piece, and explained report to the UPSC GS Papers I-IV syllabus,
highlights key terms, and explicitly filters out what to skip.

Rules:
- Labelled by paper ('The Hindu' or 'The Indian Express') with a direct link to the original.
- Summarises ONLY the headlines and lead text actually fetched.
- Zero full articles reproduced, zero invented articles or page numbers.
- Tools links point to production: https://www.thehindu.club/...

Run:
  python what_to_read_poster.py
  python what_to_read_poster.py --preview
"""

import os
import sys
import re
import json
import glob
import xml.etree.ElementTree as ET
from pathlib import Path
from datetime import datetime, timezone, timedelta
from typing import List, Dict, Any, Optional, Tuple
from urllib.parse import urlparse

import requests
import feedparser
from bs4 import BeautifulSoup

from config import (
    EDITORIAL_LABELS,
    TESTBOOK_AFFILIATE_URL,
    AMAZON_AFFILIATE_TAG,
    AUTO_PUBLISH,
)
from ai_client import generate_text, sanitize_error_message
from unified_publisher import publish as publish_post
from telegram_sharer import send_to_telegram

# Ensure UTF-8 console output across all platforms
if sys.stdout and hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass
if sys.stderr and hasattr(sys.stderr, "reconfigure"):
    try:
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

IST = timezone(timedelta(hours=5, minutes=30))
HEADERS = {"User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36"}


def clean_lead_text(raw_html: str, max_chars: int = 300) -> str:
    """Strip HTML tags and clean whitespace for lead snippet."""
    if not raw_html:
        return ""
    text = re.sub(r"<[^>]+>", " ", raw_html)
    text = " ".join(text.split())
    return text[:max_chars].strip()


def fetch_indian_express_articles() -> List[Dict[str, str]]:
    """
    Fetch genuine articles from Indian Express Editorials, Columns, and Explained feeds using feedparser.
    Returns list of dicts with title, link, lead_text, paper, section.
    """
    sections = [
        ("Editorials", "https://indianexpress.com/section/opinion/editorials/feed/"),
        ("Opinion Columns", "https://indianexpress.com/section/opinion/columns/feed/"),
        ("Explained", "https://indianexpress.com/section/explained/feed/"),
    ]
    articles: List[Dict[str, str]] = []

    print("[WHAT-TO-READ] 📰 Fetching Indian Express feeds (Editorials, Opinion, Explained)...")
    for sec_name, feed_url in sections:
        try:
            feed = feedparser.parse(feed_url)
            entries = getattr(feed, "entries", [])
            if not entries:
                # If feedparser direct request was blocked or empty, fallback via requests with headers
                resp = requests.get(feed_url, headers=HEADERS, timeout=12)
                if resp.status_code == 200:
                    feed = feedparser.parse(resp.content)
                    entries = getattr(feed, "entries", [])

            count = 0
            for it in entries:
                title = (getattr(it, "title", "") or "").strip()
                link = (getattr(it, "link", "") or "").strip()
                desc = getattr(it, "description", "") or getattr(it, "summary", "") or ""
                lead = clean_lead_text(desc, max_chars=250)

                if title and link and len(title) > 10:
                    articles.append({
                        "title": title,
                        "link": link,
                        "lead_text": lead,
                        "paper": "The Indian Express",
                        "section": sec_name,
                    })
                    count += 1
                    if count >= 3:  # Take top 3 per section
                        break
            print(f"  ✅ Indian Express {sec_name}: fetched {count} articles.")
        except Exception as e:
            print(f"  ⚠️ Error fetching Indian Express {sec_name}: {sanitize_error_message(str(e))}")

    return articles


def fetch_hindi_editorial_articles() -> List[Dict[str, str]]:
    """
    Fetch genuine editorial and opinion articles from official Hindi broadsheet RSS feeds:
    - Amar Ujala: https://www.amarujala.com/rss/opinion.xml (fallback editors-pick.xml)
    - Dainik Bhaskar: https://www.bhaskar.com/rss-feed/1061/ (fallback category-1061.xml)

    If a feed fails, skips it and logs it; never fills in fake or invented items.
    """
    articles: List[Dict[str, str]] = []
    print("[WHAT-TO-READ] 📰 Fetching Hindi broadsheet editorial feeds (Amar Ujala & Dainik Bhaskar)...")

    # 1. Amar Ujala Opinion RSS
    au_urls = [
        "https://www.amarujala.com/rss/opinion.xml",
        "https://www.amarujala.com/rss/editors-pick.xml",
    ]
    au_fetched = False
    for url in au_urls:
        try:
            r = requests.get(url, headers=HEADERS, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    desc = getattr(it, "description", "") or getattr(it, "summary", "") or ""
                    lead = clean_lead_text(desc, max_chars=250)
                    if title and link and len(title) > 10:
                        articles.append({
                            "title": title,
                            "link": link,
                            "lead_text": lead,
                            "paper": "Amar Ujala",
                            "section": "Editorial & Opinion (Hindi)",
                        })
                        count += 1
                        if count >= 3:
                            break
                if count > 0:
                    print(f"  ✅ Amar Ujala RSS: fetched {count} genuine editorial articles.")
                    au_fetched = True
                    break
        except Exception as e:
            print(f"  ⚠️ Error fetching Amar Ujala RSS ({url}): {sanitize_error_message(str(e))}")

    if not au_fetched:
        print("  ⚠️ Amar Ujala feed failed or returned 0 entries; skipping without filler.")

    # 2. Dainik Bhaskar National / Editorial RSS
    db_urls = [
        "https://www.bhaskar.com/rss-feed/1061/",
        "https://www.bhaskar.com/rss-v1--category-1061.xml",
    ]
    db_fetched = False
    for url in db_urls:
        try:
            r = requests.get(url, headers=HEADERS, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                entries = getattr(feed, "entries", [])
                count = 0
                for it in entries:
                    title = (getattr(it, "title", "") or "").strip()
                    link = (getattr(it, "link", "") or "").strip()
                    desc = getattr(it, "description", "") or getattr(it, "summary", "") or ""
                    lead = clean_lead_text(desc, max_chars=250)
                    if title and link and len(title) > 10:
                        articles.append({
                            "title": title,
                            "link": link,
                            "lead_text": lead,
                            "paper": "Dainik Bhaskar",
                            "section": "Editorial & Opinion (Hindi)",
                        })
                        count += 1
                        if count >= 3:
                            break
                if count > 0:
                    print(f"  ✅ Dainik Bhaskar RSS: fetched {count} genuine articles.")
                    db_fetched = True
                    break
        except Exception as e:
            print(f"  ⚠️ Error fetching Dainik Bhaskar RSS ({url}): {sanitize_error_message(str(e))}")

    if not db_fetched:
        print("  ⚠️ Dainik Bhaskar feed failed or returned 0 entries; skipping without filler.")

    return articles



def extract_text_from_epaper_pdf(pdf_path: str, max_pages: int = 16) -> str:
    """Extract text from the dropped e-paper PDF."""
    try:
        from pypdf import PdfReader
        reader = PdfReader(pdf_path)
        total_pages = len(reader.pages)
        print(f"[E-PAPER PARSER] Found PDF with {total_pages} pages: {pdf_path}")

        extracted_text = []
        for i in range(min(total_pages, max_pages)):
            page_text = reader.pages[i].extract_text()
            if page_text:
                extracted_text.append(f"--- PAGE {i+1} ---\n{page_text}")

        full_content = "\n\n".join(extracted_text)
        print(f"[E-PAPER PARSER] ✅ Extracted {len(full_content)} characters from e-paper.")
        return full_content
    except Exception as e:
        print(f"[E-PAPER PARSER] ⚠️ Error parsing PDF: {sanitize_error_message(str(e))}")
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

    pdf_files.sort(key=lambda p: p.stat().st_mtime, reverse=True)
    return str(pdf_files[0])


def fetch_the_hindu_articles() -> List[Dict[str, str]]:
    """
    Fetch genuine articles from The Hindu editorial and opinion sections.
    Uses RSS feed and public editorial page.
    """
    articles: List[Dict[str, str]] = []
    print("[WHAT-TO-READ] 📰 Fetching The Hindu editorial and opinion feeds...")

    # 1. Try The Hindu RSS Feed
    rss_urls = [
        "https://www.thehindu.com/opinion/editorial/feeder/default.rss",
        "https://www.thehindu.com/opinion/feeder/default.rss",
    ]
    for url in rss_urls:
        try:
            resp = requests.get(url, headers=HEADERS, timeout=12)
            if resp.status_code == 200:
                root = ET.fromstring(resp.content)
                items = root.findall(".//item")
                for it in items:
                    title = (it.findtext("title") or "").strip()
                    link = (it.findtext("link") or "").strip()
                    desc = it.findtext("description") or ""
                    lead = clean_lead_text(desc, max_chars=250)

                    if title and link and len(title) > 15:
                        if not any(a["title"] == title for a in articles):
                            articles.append({
                                "title": title,
                                "link": link,
                                "lead_text": lead,
                                "paper": "The Hindu",
                                "section": "Editorial",
                            })
                            if len(articles) >= 6:
                                break
                if len(articles) >= 4:
                    print(f"  ✅ The Hindu RSS: extracted {len(articles)} articles.")
                    return articles
        except Exception as e:
            print(f"  ⚠️ Error parsing The Hindu RSS: {sanitize_error_message(str(e))}")

    # 2. Fallback to scraping public editorial section if RSS returns < 3
    if len(articles) < 3:
        try:
            page_url = "https://www.thehindu.com/opinion/editorial/"
            resp = requests.get(page_url, headers=HEADERS, timeout=12)
            if resp.status_code == 200:
                soup = BeautifulSoup(resp.text, "html.parser")
                for a_tag in soup.find_all("a", href=True):
                    href = a_tag["href"]
                    title = a_tag.get_text(strip=True)
                    if "/opinion/editorial/" in href and not href.endswith("/editorial/"):
                        if title and len(title) > 20 and not any(a["title"] == title for a in articles):
                            full_url = href if href.startswith("http") else f"https://www.thehindu.com{href}"
                            articles.append({
                                "title": title,
                                "link": full_url,
                                "lead_text": "See full editorial on The Hindu website.",
                                "paper": "The Hindu",
                                "section": "Editorial",
                            })
                            if len(articles) >= 6:
                                break
                print(f"  ✅ The Hindu Public Page: extracted {len(articles)} articles.")
        except Exception as e:
            print(f"  ⚠️ Error scraping The Hindu editorial page: {sanitize_error_message(str(e))}")

    return articles


def generate_what_to_read():
    """Generate the daily 'What to Read Today' roadmap with The Hindu & The Indian Express."""
    today = datetime.now(IST)
    date_str = today.strftime("%d %B %Y")

    if "--preview" in sys.argv:
        print("[PREVIEW] Running in preview mode. Generating sample roadmap with The Hindu & Indian Express.")
        sample_html = f"""
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-left:4px solid #046A38; padding:16px; border-radius:8px; margin-bottom:20px;">
            <h3 style="margin-top:0; color:#064e3b;">🎯 Dual-Broadsheet Reading Objective for {date_str}</h3>
            <p style="margin:0; font-size:14px; color:#14532d; line-height:1.6;">
                Today's synchronized reading covers both <strong>The Hindu</strong> and <strong>The Indian Express</strong>. Key thematic focus: <strong>GS Paper II (Centre-State fiscal autonomy & election jurisprudence)</strong> and <strong>GS Paper III (RBI forex rules & inflation dynamics)</strong>. Estimated focused reading time: <strong>45–50 Minutes</strong>.
            </p>
        </div>

        <h2>1. Editorials & Lead Opinions — High Yield Analysis</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%; font-size:13px; margin-bottom:20px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Paper</th>
                <th>Article Title & Link</th>
                <th>Syllabus Mapping</th>
                <th>Priority</th>
                <th>Why It Matters & Core Concepts</th>
            </tr>
            <tr>
                <td><strong>The Hindu</strong></td>
                <td><a href="https://www.thehindu.com/opinion/editorial/fiscal-federalism" target="_blank" rel="noopener noreferrer" style="color:#0284c7; font-weight:bold;">Lead Editorial: Fiscal Federalism at a Crossroads</a></td>
                <td><span style="background:#f3e8ff; color:#6b21a8; padding:2px 6px; border-radius:4px; font-weight:bold;">GS II: Polity</span></td>
                <td><strong style="color:#059669;">MUST READ</strong></td>
                <td>Article 270 devolution formula, Terms of Reference of 16th Finance Commission, and non-divisible cess proliferation.</td>
            </tr>
            <tr>
                <td><strong>The Indian Express</strong></td>
                <td><a href="https://indianexpress.com/article/opinion/editorials/inflation-effects" target="_blank" rel="noopener noreferrer" style="color:#0284c7; font-weight:bold;">The Problem is Inflation's Second-Round Effects</a></td>
                <td><span style="background:#ecfdf5; color:#047857; padding:2px 6px; border-radius:4px; font-weight:bold;">GS III: Economy</span></td>
                <td><strong style="color:#059669;">MUST READ</strong></td>
                <td>Core vs Headline CPI divergence, food price volatility spillover, and RBI Monetary Policy Committee policy stance.</td>
            </tr>
        </table>

        <h2>2. Indian Express 'Explained' & In-Depth Governance Reports</h2>
        <table border="1" cellpadding="8" style="border-collapse:collapse; width:100%; font-size:13px; margin-bottom:20px;">
            <tr style="background:#0A192F; color:#ffffff;">
                <th>Paper & Section</th>
                <th>Headline & Original Link</th>
                <th>Syllabus Tag</th>
                <th>Actionable Notes for Aspirants</th>
            </tr>
            <tr>
                <td><strong>The Indian Express (Explained)</strong></td>
                <td><a href="https://indianexpress.com/article/explained/rbi-forex-rules" target="_blank" rel="noopener noreferrer" style="color:#0284c7; font-weight:bold;">How Forex Rule Confusion Delays Service Payments</a></td>
                <td><span style="background:#ecfdf5; color:#047857; padding:2px 6px; border-radius:4px; font-weight:bold;">GS III: Economy</span></td>
                <td>Foreign Exchange Management Act (FEMA) documentation, electronic Export Declaration Forms, and software service export balances.</td>
            </tr>
            <tr>
                <td><strong>The Hindu (National)</strong></td>
                <td><a href="https://www.thehindu.com/news/national/supreme-court-bail" target="_blank" rel="noopener noreferrer" style="color:#0284c7; font-weight:bold;">Supreme Court Re-examines Personal Liberty & Bail Safeguards</a></td>
                <td><span style="background:#f3e8ff; color:#6b21a8; padding:2px 6px; border-radius:4px; font-weight:bold;">GS II: Judiciary</span></td>
                <td>Article 21 procedural due process, undertrial incarceration guidelines under BNSS, and statutory timelines for bail adjudication.</td>
            </tr>
        </table>

        <h2>3. 🚫 What to Skip Today (The Zero-Yield Filter)</h2>
        <div style="background:#fff1f2; border:1px solid #fecdd3; border-left:4px solid #e11d48; padding:14px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:18px; font-size:13px; color:#881337; line-height:1.6;">
                <li><strong>Local Party Campaign Rallies:</strong> High political rhetoric, zero institutional significance.</li>
                <li><strong>Seat-Sharing & Ticket Speculation:</strong> Speculative candidate rosters carry zero competitive examination utility.</li>
                <li><strong>City Police Crime Registers:</strong> Skip district FIR blotters and localized courtroom remand filings.</li>
            </ul>
        </div>
        """
        return sample_html, date_str

    # 1. Fetch live articles from both English and Hindi broadsheets
    ie_articles = fetch_indian_express_articles()
    th_articles = fetch_the_hindu_articles()
    hindi_articles = fetch_hindi_editorial_articles()
    all_fetched = th_articles + ie_articles + hindi_articles

    # Rule a: Fewer than 3 fetched items left means no post, exit 0, log why
    if len(all_fetched) < 3:
        print(f"[WHAT-TO-READ] 🛑 Fewer than 3 fetched items available ({len(all_fetched)} found). Skipping post creation to prevent publishing unverified content.")
        sys.exit(0)

    # Also check if subscriber PDF is available
    epaper_pdf = find_today_epaper_pdf()
    pdf_context = ""
    if epaper_pdf:
        print(f"[WHAT-TO-READ] 📰 Processing subscriber e-paper: {epaper_pdf}")
        raw_pdf_text = extract_text_from_epaper_pdf(epaper_pdf, max_pages=16)
        pdf_context = raw_pdf_text[:25000] if raw_pdf_text else ""

    # Build grounded article list
    ground_truth_lines = []
    if th_articles:
        ground_truth_lines.append("--- THE HINDU (Live Feed) ---")
        for a in th_articles:
            ground_truth_lines.append(f"• [{a['paper']} - {a['section']}] {a['title']}\n  URL: {a['link']}\n  Lead: {a['lead_text']}")

    if ie_articles:
        ground_truth_lines.append("\n--- THE INDIAN EXPRESS (Live Feed) ---")
        for a in ie_articles:
            ground_truth_lines.append(f"• [{a['paper']} - {a['section']}] {a['title']}\n  URL: {a['link']}\n  Lead: {a['lead_text']}")

    if hindi_articles:
        ground_truth_lines.append("\n--- HINDI BROADSHEETS: AMAR UJALA & DAINIK BHASKAR (Live Feed) ---")
        for a in hindi_articles:
            ground_truth_lines.append(f"• [{a['paper']} - {a['section']}] {a['title']}\n  URL: {a['link']}\n  Lead: {a['lead_text']}")

    if pdf_context:
        ground_truth_lines.append(f"\n--- THE HINDU SUBSCRIBER E-PAPER SNIPPET ---\n{pdf_context}")

    ground_truth_block = "\n".join(ground_truth_lines)

    if not ground_truth_block.strip():
        raise RuntimeError("Failed to fetch articles from feeds. Aborting to avoid inventing articles.")

    prompt = f"""You are a master UPSC Civil Services Examination mentor writing for "TheHindu.Club".
Today is {date_str}.

TASK:
Write the authoritative daily morning roadmap: "What to Read Today: {date_str} | National & Hindi Broadsheet Editorial, Opinion & Explained Roadmap".

CRITICAL SOURCE FIDELITY RULES:
1. Summarise ONLY the headlines and lead text actually fetched and provided below.
2. Label every single recommended article and table row clearly by paper ('The Hindu', 'The Indian Express', 'Amar Ujala', or 'Dainik Bhaskar') and include a direct clickable HTML link (<a href="...">) to the original article.
3. Hindi broadsheet items (Amar Ujala, Dainik Bhaskar) MUST be shown with their exact source name and original link.
4. DO NOT reproduce full articles.
5. DO NOT invent articles, authors, or page numbers.
6. Provide actionable GS Papers I-IV syllabus mapping and core syllabus concepts based strictly on the fetched text. Tag an exam only if the topic is in its syllabus, else omit.

ACTUALLY FETCHED GROUND TRUTH ARTICLES:
{ground_truth_block}

STRUCTURE:
1. **Executive Broadsheet Reading Summary**: Reading priority between broadsheets, target reading time (45-50 mins), and key GS papers prioritized.
2. **Editorials & Lead Opinions**:
   - Clean HTML table with columns: [Paper, Article Title & Link, GS Paper Mapping, Priority (Must Read / Optional), Why It Matters & Core Concepts].
3. **Hindi Broadsheet Insights (Amar Ujala & Dainik Bhaskar)**:
   - Clean HTML table with columns: [Hindi Paper, Column / Headline & Link, Exam & GS Syllabus Relevance, Core Editorial Pointers]. Include only if Hindi items were fetched above.
4. **Explained & In-Depth Governance Sections**:
   - Clean HTML table with columns: [Paper & Section, Headline & Link, Syllabus Tag, Actionable Notes & Prelims Pointers].
5. **What to Skip Today (The Zero-Yield Filter)**:
   - Explicitly list 3-4 sections or political campaign stories that aspirants should SKIP to save study time (e.g. seat-sharing quarrels, municipal crime briefs).
6. **Quick Conceptual Micro-Drill**: One 4-option MCQ based strictly on an issue in today's fetched articles.
3. **Explained & In-Depth Governance Sections**:
   - Clean HTML table with columns: [Paper & Section, Headline & Link, Syllabus Tag, Actionable Notes & Prelims Pointers].
4. **What to Skip Today (The Zero-Yield Filter)**:
   - Explicitly list 3-4 sections or political campaign stories that aspirants should SKIP to save study time (e.g. seat-sharing quarrels, municipal crime briefs).
5. **Quick Conceptual Micro-Drill**: One 4-option MCQ based strictly on an issue in today's fetched articles.

FORMAT: Return ONLY clean HTML body content with <h2>, <h3>, <p>, <table>, <tr>, <th>, <td>, <ul>, <li>, <strong>, <span>, <a> tags.
Do NOT use markdown backticks. HTML only. Ensure tables are styled with border-collapse and clean borders.
TONE: Decisive, disciplined, authoritative gazetted officer mentor."""

    print(f"[AI ENGINE] Synthesizing What to Read roadmap from verified feeds for {date_str}...")
    try:
        content = generate_text(prompt, bot_name="what_to_read")
        if not content or not content.strip():
            print(f"[WHAT-TO-READ] 🛑 All AI models failed. Skipping What to Read post for {date_str} (zero guessed content).")
            sys.exit(0)
        content = re.sub(r"^```(?:html)?\s*", "", content.strip())
        content = re.sub(r"\s*```$", "", content.strip())
        
        # Rule a: After generation, remove any link not in the fetched link set and any row whose title isn't a fetched title
        filtered_content, surviving_count = sanitize_and_filter_generated_content(content, all_fetched)
        if surviving_count < 3:
            print(f"[WHAT-TO-READ] 🛑 Fewer than 3 fetched items remaining after table filtering ({surviving_count}/3). Skipping post creation to prevent publishing unverified content.")
            sys.exit(0)

        return filtered_content, date_str, all_fetched
    except Exception as e:
        print(f"[AI ENGINE] ❌ Error generating What to Read: {sanitize_error_message(str(e))}")
        sys.exit(0)


def sanitize_and_filter_generated_content(
    raw_html: str,
    fetched_articles: List[Dict[str, str]]
) -> Tuple[str, int]:
    """
    Validates and cleans generated What to Read HTML:
    1. Removes any <a> link whose href is not in the set of fetched links.
    2. Removes any table row (<tr>) whose title isn't one of the fetched titles.
    3. Returns (cleaned_html, surviving_items_count).
    """
    if not raw_html:
        return "", 0

    soup = BeautifulSoup(raw_html, "html.parser")
    fetched_links = {a["link"].strip() for a in fetched_articles if a.get("link")}
    fetched_titles = [a["title"].strip() for a in fetched_articles if a.get("title")]

    # 1. Remove or unwrap any link not in fetched_links (preserve local internal site & telegram links)
    for a_tag in soup.find_all("a", href=True):
        href = a_tag["href"].strip()
        parsed = urlparse(href)
        netloc = (parsed.netloc or "").lower().split(":")[0]
        # Check actual host domain rather than loose text match
        is_internal = (
            not netloc  # relative path like /tools/
            or netloc == "thehindu.club"
            or netloc.endswith(".thehindu.club")
            or netloc in ("t.me", "telegram.me")
            or netloc.endswith(".t.me")
            or netloc in ("amazon.in", "www.amazon.in", "testbook.com", "www.testbook.com")
        )
        if not is_internal and href not in fetched_links:
            a_tag.unwrap()

    # 2. Filter table rows: remove any row whose title isn't one of the fetched titles
    surviving_count = 0
    noise_words = {
        "with", "from", "that", "this", "have", "were", "what", "which",
        "will", "been", "about", "their", "there", "these", "after",
        "today", "more", "over", "into", "page", "news", "read", "must",
        "lead", "opinion", "editorial", "explained"
    }

    for tr in soup.find_all("tr"):
        cells = tr.find_all("td")
        if not cells:
            continue  # Table header row (th)

        row_text = " ".join(c.get_text() for c in cells).lower()
        matched = False
        for ft in fetched_titles:
            ft_lower = ft.lower().strip()
            # 1. Exact title substring in table row
            if ft_lower in row_text:
                matched = True
                break

            # 2. Tightened title matching:
            # Require significant content words (>3 chars, excluding common noise/stopwords)
            ft_words = [w for w in re.sub(r"[^\w\s]", "", ft_lower).split() if len(w) > 3 and w not in noise_words]
            if len(ft_words) >= 3:
                # Check for consecutive 3-word n-gram sequence match
                for i in range(len(ft_words) - 2):
                    trigram = f"{ft_words[i]} {ft_words[i+1]} {ft_words[i+2]}"
                    if trigram in row_text:
                        matched = True
                        break
                if matched:
                    break

                # Alternatively, require at least 75% of content words present AND >= 3 matching words
                matching_words = sum(1 for w in ft_words if w in row_text)
                if matching_words >= 3 and (matching_words / len(ft_words)) >= 0.75:
                    matched = True
                    break

        if matched:
            surviving_count += 1
        else:
            # Row title is not in fetched titles; remove row to prevent hallucinated items
            tr.decompose()

    cleaned_html = str(soup)
    return cleaned_html, surviving_count


def build_what_to_read_html(raw_content: str, date_str: str) -> str:
    """Wrap What to Read content with The Hindu Club branding, production tools showcase, and CTAs."""

    banner = f"""
    <div style="background: linear-gradient(135deg, #0A192F 0%, #112240 100%); color: #ffffff; padding: 22px; border-radius: 12px; margin-bottom: 25px; border-left: 6px solid #D97706; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <div style="font-family: monospace; font-size: 11px; color: #fbbf24; text-transform: uppercase; letter-spacing: 0.1em; font-weight: bold; margin-bottom: 6px;">
            ⚡ DAILY MORNING 06:30 AM ASPIRANT INITIATIVE • THEHINDU.CLUB
        </div>
        <h1 style="font-family: serif; font-size: 24px; font-weight: bold; margin: 0 0 8px 0; color: #ffffff; line-height: 1.3;">
            What to Read Today: {date_str}
        </h1>
        <p style="font-size: 13px; color: #cbd5e1; margin: 0; line-height: 1.5;">
            Dual-Broadsheet Syllabus Mapping for <strong>The Hindu</strong> & <strong>The Indian Express</strong> (Editorials, Opinion & Explained). Focused 45-minute reading guide for UPSC CSE Prelims & Mains.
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
            <a href="https://www.thehindu.club/photo-resizer/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #1e40af; font-weight: 600; display: block;">📷 Photo & Sign Resizer (20–50 KB) &rarr;</a>
            <a href="https://www.thehindu.club/descriptive-typing/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #046A38; font-weight: 600; display: block;">⌨️ 22-Exam Typing Simulator &rarr;</a>
            <a href="https://www.thehindu.club/age-calculator/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #b45309; font-weight: 600; display: block;">🎂 Official Age & Cutoff Reckoner &rarr;</a>
            <a href="https://www.thehindu.club/tools/" style="padding: 8px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; text-decoration: none; color: #4338ca; font-weight: 600; display: block;">📁 All 8 Digital Platforms Vault &rarr;</a>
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
    """
    Extract structured read items and skip items from What to Read HTML.
    On parse failure or missing items, meta gets empty lists (no hardcoded fallbacks).
    """
    read_items = []
    skip_items = []

    try:
        soup = BeautifulSoup(raw_content, "html.parser")

        # 1. Parse tables for Must Read articles
        for row in soup.find_all("tr"):
            cells = row.find_all(["td", "th"])
            if len(cells) >= 3:
                row_text = " ".join([c.get_text() for c in cells])
                if "MUST READ" in row_text.upper() or "PRIORITY" not in row_text.upper():
                    title = cells[1].get_text(strip=True) if len(cells) > 3 else cells[0].get_text(strip=True)
                    paper = cells[0].get_text(strip=True) if len(cells) > 3 else "National"
                    why = cells[-1].get_text(strip=True) if len(cells) >= 3 else ""
                    if title and not any(h in title.lower() for h in ["article", "column", "headline", "paper"]):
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
        print(f"[WHAT-TO-READ] Note on meta extraction: {sanitize_error_message(str(e))}")

    # Rule b: On parse failure or empty parse, meta gets empty lists. No hardcoded fallback.
    return {
        "thc_read_items": json.dumps(read_items),
        "thc_skip_items": json.dumps(skip_items)
    }


def main():
    print("=" * 60)
    print("  TheHindu.Club — What to Read Today (06:30 AM IST)")
    print("  Covers: The Hindu & The Indian Express (Editorial & Explained)")
    if "--preview" in sys.argv:
        print("  [MODE: LOCAL PREVIEW ONLY - No publishing]")
    print("=" * 60)

    result_tuple = generate_what_to_read()
    raw_content = result_tuple[0]
    date_str = result_tuple[1]
    full_html = build_what_to_read_html(raw_content, date_str)

    title = f"What to Read Today: {date_str} | The Hindu & The Indian Express Editorial & Explained Roadmap"

    if "--preview" in sys.argv:
        preview_file = Path(__file__).resolve().parent.parent / "preview_what_to_read.html"
        preview_file.write_text(full_html, encoding="utf-8")
        print(f"\n✅ Preview successfully generated!\n   Saved to: {preview_file}")
        return

    # Extract structured reading plan JSON meta (returns empty list on failure)
    meta = extract_reading_plan_meta(raw_content)

    # Go-live switch: draft by default (AUTO_PUBLISH=false), live when AUTO_PUBLISH=true
    is_draft = not AUTO_PUBLISH or ("--draft" in sys.argv)
    
    # Tag an exam only when the topic is in its syllabus, else []
    exam_tags = set()
    for it in meta.get("read_items", []):
        for ex in it.get("exams", []):
            if ex in ("UPSC", "UPPSC", "BPSC", "SSC"):
                exam_tags.add(ex)

    labels = ["What to Read in The Hindu", "The Hindu Editorial Analysis"]
    if "UPSC" in exam_tags:
        labels.append("UPSC Preparation")
    for ex in sorted(list(exam_tags)):
        if ex not in labels:
            labels.append(ex)

    print(f"\n[PUBLISHING] Publishing What to Read {'draft' if is_draft else 'live'} post: '{title}'...")
    result = publish_post(title=title, content=full_html, labels=labels, is_draft=is_draft, meta=meta)

    post_url = result.get("url", "") if isinstance(result, dict) else str(result or "")

    if post_url:
        print(f"[PUBLISHING] ✅ Successfully created {'draft' if is_draft else 'post'}: {post_url}")
        if not is_draft:
            send_to_telegram(title=title, url=post_url)
        else:
            print("[TELEGRAM] ⏸️ Telegram posting paused while post is draft.")
    else:
        print(f"[PUBLISHING] ❌ Failed to {'save draft' if is_draft else 'publish'} post.")
        sys.exit(1)


if __name__ == "__main__":
    main()
