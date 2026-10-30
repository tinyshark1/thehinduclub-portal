#!/usr/bin/env python3
"""
TheHindu.Club — Mains Practice Question Bot (Slot 20:30)
========================================================
Formulates 1 UPSC Mains question (15 Marks / 250 Words) with a model answer outline
derived directly from today's editorial. In dry run mode, shows the editorial URL.
"""

import os
import sys
import re
import json
import html
from datetime import datetime, timezone, timedelta
from typing import List, Dict, Any, Optional

import requests
import feedparser

from config import (
    WP_URL,
    WP_USERNAME,
    WP_APP_PASSWORD,
    AUTO_PUBLISH,
)
from ai_client import generate_text, is_daily_budget_exceeded, sanitize_error_message

IST = timezone(timedelta(hours=5, minutes=30))

EDITORIAL_FEEDS = [
    ("The Hindu Editorial", "https://www.thehindu.com/opinion/editorial/feeder/default.rss"),
    ("Indian Express Opinion", "https://indianexpress.com/section/opinion/editorials/feed/"),
]


def fetch_lead_editorial() -> Optional[Dict[str, str]]:
    """Fetch today's lead editorial from The Hindu or Indian Express RSS."""
    headers = {"User-Agent": "TheHinduClub-MainsQBot/1.0"}
    for name, url in EDITORIAL_FEEDS:
        try:
            r = requests.get(url, headers=headers, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                for entry in getattr(feed, "entries", []):
                    title = getattr(entry, "title", "").strip()
                    link = getattr(entry, "link", "").strip()
                    summary = getattr(entry, "summary", "") or getattr(entry, "description", "")
                    if title and link:
                        return {
                            "title": title,
                            "link": link,
                            "summary": re.sub(r"<[^>]+>", " ", summary).strip()[:350],
                            "paper": name,
                        }
        except Exception as ex:
            print(f"[MAINS Q] ⚠️ Error fetching {name}: {sanitize_error_message(str(ex))}")
    return None


def generate_mains_question(
    editorial_item: Optional[Dict[str, str]] = None,
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate 1 UPSC Mains question with model answer outline from today's editorial.
    In dry run mode, shows the editorial URL.
    """
    item = editorial_item if editorial_item is not None else fetch_lead_editorial()
    if not item:
        print("[MAINS Q] ⚠️ No editorial fetched. Skipping Mains Question slot.")
        return None

    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    title = f"Daily Mains Answer Practice (Question & Answer Outline): {date_str}"
    sources = [{"title": item["title"], "link": item["link"], "paper": item.get("paper", "Editorial Broadsheet")}]

    if dry_run:
        print(f"[MAINS Q DRY-RUN] Showing editorial URL and question outline source:")
        print(f"  • Editorial Title: {item['title']}")
        print(f"  • Editorial URL:   {item['link']}")
        print(f"  • Publication:     {item.get('paper', 'Broadsheet')}")
        return {
            "title": title,
            "sources": sources,
            "editorial_url": item["link"],
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[MAINS Q] 🛑 Daily AI budget cap reached. Halting Mains question generation.")
        return None

    prompt = f"""Formulate 1 rigorous UPSC Mains Examination Question based on today's lead editorial:
Editorial Title: {item['title']}
Editorial Context: {item.get('summary', '')}
Source URL: {item['link']}

Provide a complete model answer blueprint:
1. <h2>Mains Practice Question (15 Marks / 250 Words)</h2>
2. <h2>Approach & Answer Structuring Matrix (30-second plan)</h2>
3. <h2>Model Introduction (20-30 words: defining context / constitutional article)</h2>
4. <h2>Body Section 1: Core Arguments & Dimensions with Institutional Data</h2>
5. <h2>Body Section 2: Counter-perspectives, Challenges & Federal/Socio-economic friction</h2>
6. <h2>Way Forward: Recommendations from Committee Reports / Supreme Court Dicta</h2>
7. <h2>Conclusion: Forward-looking sovereign synthesis</h2>
Return semantic HTML only."""

    html_content = generate_text(prompt, bot_name="mains_q")
    if not html_content:
        return None

    source_html = f'<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Editorial Source</h3><ul><li><a href="{item["link"]}" target="_blank" rel="noopener">{html.escape(item["title"])}</a> ({item.get("paper", "Editorial")})</li></ul></div>'

    return {
        "title": title,
        "content": html_content + source_html,
        "categories": ["Mains Answer Practice", "UPSC Mains"],
        "tags": ["UPSC", "Mains Practice", "Answer Writing", "GS2"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="Mains Practice Question Bot")
    parser.add_argument("--dry-run", action="store_true", help="Show editorial URL without publishing")
    args = parser.parse_args()

    res = generate_mains_question(dry_run=args.dry_run)
    if res:
        print(f"[MAINS Q] Result: {res['title']}")


if __name__ == "__main__":
    main()
