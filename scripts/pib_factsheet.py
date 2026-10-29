#!/usr/bin/env python3
"""
TheHindu.Club — PIB Fact Sheet Bot (Slots 10:30 & 14:30)
=========================================================
Synthesizes 5-minute Prelims Fact Sheets directly from official pib.gov.in RSS feeds.
Dry run mode lists each item with its URL.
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

PIB_RSS_FEEDS = [
    "https://pib.gov.in/RssMain.aspx?ModId=6&Lang=1",
    "https://pib.gov.in/RssFeeds.aspx",
]


def fetch_pib_releases(feed_urls: Optional[List[str]] = None) -> List[Dict[str, str]]:
    """Fetch genuine official press releases from PIB RSS feeds."""
    urls = feed_urls or PIB_RSS_FEEDS
    headers = {"User-Agent": "TheHinduClub-PIBFastSheetBot/1.0 (Civil Services Educational Desk)"}
    seen = set()
    releases = []

    for u in urls:
        try:
            resp = requests.get(u, headers=headers, timeout=15)
            if resp.status_code != 200:
                continue
            feed = feedparser.parse(resp.content)
            for entry in getattr(feed, "entries", []):
                link = (getattr(entry, "link", "") or "").strip()
                title = (getattr(entry, "title", "") or "").strip()
                summary = (getattr(entry, "summary", "") or getattr(entry, "description", "") or "").strip()
                if title and link and link not in seen:
                    clean_summary = re.sub(r"<[^>]+>", " ", summary)
                    clean_summary = " ".join(clean_summary.split())
                    seen.add(link)
                    releases.append({
                        "title": title,
                        "link": link,
                        "summary": clean_summary[:400],
                        "published": getattr(entry, "published", ""),
                    })
        except Exception as ex:
            print(f"[PIB] ⚠️ Error fetching {u}: {sanitize_error_message(str(ex))}")

    return releases


def generate_pib_factsheet(
    pib_items: Optional[List[Dict[str, str]]] = None,
    edition: str = "Morning",
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate PIB 5-Minute Prelims Fact Sheet.
    In dry run, lists each item with its URL.
    """
    items = pib_items if pib_items is not None else fetch_pib_releases()
    if not items:
        print("[PIB] ⚠️ No official PIB releases fetched. Skipping slot.")
        return None

    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    batch = items[:4]
    title = f"PIB 5-Minute Prelims Fact Sheet ({edition} Edition): {date_str}"
    sources = [{"title": it["title"], "link": it["link"], "paper": "Press Information Bureau (PIB)"} for it in batch]

    if dry_run:
        print(f"[PIB DRY-RUN] {edition} Edition — Listing official items with URLs:")
        for it in batch:
            print(f"  • {it['title']} -> {it['link']}")
        return {
            "title": title,
            "items": batch,
            "sources": sources,
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[PIB] 🛑 Daily AI budget cap reached. Halting PIB fact sheet generation.")
        return None

    prompt = f"""Synthesize a high-yield "PIB 5-Minute Prelims Fact Sheet" ({edition} Edition) for UPSC civil services aspirants for {date_str}.
Analyze these genuine government releases from Press Information Bureau (PIB):
{json.dumps([{'title': it['title'], 'summary': it.get('summary', '')[:250], 'url': it['link']} for it in batch], ensure_ascii=False)}

For each release:
1. <h3>[Ministry/Department Name]: Notification / Scheme Title</h3>
2. <p><strong>Nodal Authority & Constitutional/Statutory Basis:</strong> State explicitly.</p>
3. <p><strong>Key Mandate & Objectives:</strong> 3 crisp bullet points.</p>
4. <p><strong>Prelims Trap Alerts:</strong> Target milestones, central vs centrally sponsored funding pattern, statutory regulatory bodies.</p>
Return semantic HTML only with clean tags (<h3>, <p>, <ul>, <li>, <strong>)."""

    html_content = generate_text(prompt, bot_name="pib_factsheet")
    if not html_content:
        return None

    source_html = '<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Official Gazette & PIB Releases</h3><ul>'
    for s in sources:
        source_html += f'<li><a href="{s["link"]}" target="_blank" rel="noopener">{html.escape(s["title"])}</a></li>'
    source_html += '</ul></div>'

    return {
        "title": title,
        "content": html_content + source_html,
        "categories": ["PIB Fact Sheet", "Daily Current Affairs"],
        "tags": ["UPSC", "PIB", "Government Schemes", "Prelims Fact Sheet"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="PIB Fact Sheet Bot")
    parser.add_argument("--dry-run", action="store_true", help="List each PIB item with its URL without publishing")
    parser.add_argument("--edition", default="Morning", choices=["Morning", "Afternoon"], help="Edition label")
    args = parser.parse_args()

    items = fetch_pib_releases()
    res = generate_pib_factsheet(items, edition=args.edition, dry_run=args.dry_run)
    if res:
        print(f"[PIB] Result: {res['title']}")
        if args.dry_run:
            for it in res.get("sources", []):
                print(f"  URL: {it['link']}")


if __name__ == "__main__":
    main()
