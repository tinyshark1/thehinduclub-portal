#!/usr/bin/env python3
"""
TheHindu.Club — State PSC Bot (UP & Bihar) (Slot 17:30)
========================================================
Maps today's fetched national & regional broadsheet news to UPPSC & BPSC syllabus.
In dry run mode, shows a state link per post.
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
from hindi_feeds import fetch_hindi_editorial_articles

IST = timezone(timedelta(hours=5, minutes=30))


def fetch_national_and_regional_news() -> List[Dict[str, str]]:
    """Fetch broadsheet news from The Hindu, Indian Express, and Hindi broadsheets."""
    feeds = [
        ("The Hindu National", "https://www.thehindu.com/news/national/feeder/default.rss"),
        ("The Hindu States", "https://www.thehindu.com/news/states/feeder/default.rss"),
        ("Indian Express India", "https://indianexpress.com/section/india/feed/"),
    ]
    headers = {"User-Agent": "TheHinduClub-StatePSCBot/1.0"}
    items = []
    seen = set()

    for name, url in feeds:
        try:
            r = requests.get(url, headers=headers, timeout=12)
            if r.status_code == 200:
                feed = feedparser.parse(r.content)
                for entry in getattr(feed, "entries", [])[:5]:
                    link = getattr(entry, "link", "")
                    title = getattr(entry, "title", "")
                    summary = getattr(entry, "summary", "") or getattr(entry, "description", "")
                    if link and title and link not in seen:
                        seen.add(link)
                        items.append({
                            "title": title.strip(),
                            "link": link.strip(),
                            "summary": re.sub(r"<[^>]+>", " ", summary).strip()[:300],
                            "paper": name,
                        })
        except Exception as ex:
            print(f"[STATE PSC] ⚠️ Error reading {name}: {sanitize_error_message(str(ex))}")

    # Also add Hindi broadsheet articles
    try:
        hindi = fetch_hindi_editorial_articles(per_feed_limit=3)
        for h in hindi:
            if h.get("link") and h["link"] not in seen:
                seen.add(h["link"])
                items.append({
                    "title": h.get("title", ""),
                    "link": h.get("link", ""),
                    "summary": h.get("lead_text", "")[:300],
                    "paper": h.get("paper", "Hindi Broadsheet"),
                })
    except Exception as ex:
        print(f"[STATE PSC] ⚠️ Error loading Hindi feeds: {sanitize_error_message(str(ex))}")

    return items


def filter_state_psc_news(items: List[Dict[str, str]]) -> List[Dict[str, Any]]:
    """Filter items relevant to UP and Bihar, associating state link / syllabus mapping."""
    up_keywords = ["up", "uttar pradesh", "lucknow", "varanasi", "kanpur", "ayodhya", "prayagraj", "uppsc", "yogi"]
    bihar_keywords = ["bihar", "patna", "gaya", "nalanda", "muzaffarpur", "bpsc", "nitish"]

    classified = []
    for it in items:
        text = (it.get("title", "") + " " + it.get("summary", "")).lower()
        has_up = any(re.search(r'\b' + re.escape(kw) + r'\b', text) for kw in up_keywords)
        has_bihar = any(re.search(r'\b' + re.escape(kw) + r'\b', text) for kw in bihar_keywords)

        if has_up and has_bihar:
            state_link = "https://thehindu.club/category/state-psc/ (UPPSC GS 5/6 & BPSC GS 1/2)"
            state_label = "UP & Bihar Combined"
        elif has_up:
            state_link = "https://thehindu.club/category/state-psc/uppsc/ (UPPSC GS Paper 5 & 6 Focus)"
            state_label = "Uttar Pradesh (UPPSC)"
        elif has_bihar:
            state_link = "https://thehindu.club/category/state-psc/bpsc/ (BPSC GS Paper 1 & 2 Focus)"
            state_label = "Bihar (BPSC)"
        else:
            # Policy item with broad state governance relevance
            state_link = "https://thehindu.club/category/state-psc/ (State Administration & Federal Devolution)"
            state_label = "Federal / State Governance"

        item_copy = dict(it)
        item_copy["state_link"] = state_link
        item_copy["state_label"] = state_label
        classified.append(item_copy)

    # Sort so explicit state mentions come first
    classified.sort(key=lambda x: 0 if ("UP" in x["state_label"] or "Bihar" in x["state_label"]) else 1)
    return classified


def generate_state_psc(
    items: Optional[List[Dict[str, str]]] = None,
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate State PSC post for UPPSC and BPSC.
    In dry run mode, displays a state link per post.
    """
    all_items = items if items is not None else fetch_national_and_regional_news()
    if not all_items:
        print("[STATE PSC] ⚠️ No news items fetched. Skipping slot.")
        return None

    classified = filter_state_psc_news(all_items)
    matched = classified[:3]
    lead = matched[0]
    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    title = f"State PSC Angle (UPPSC & BPSC Special): {html.escape(lead['title'])} ({date_str})"
    sources = [{"title": it["title"], "link": it["link"], "paper": it.get("paper", "Broadsheet"), "state_link": it["state_link"]} for it in matched]

    if dry_run:
        print(f"[STATE PSC DRY-RUN] Showing state link per post ({len(matched)} post(s)):")
        for s in sources:
            print(f"  • Post: {s['title']}")
            print(f"    Source URL: {s['link']}")
            print(f"    State Link: {s['state_link']}")
        return {
            "title": title,
            "sources": sources,
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[STATE PSC] 🛑 Daily AI budget cap reached. Halting State PSC generation.")
        return None

    prompt = f"""Write a State PSC Exam Syllabus Breakdown (UPPSC & BPSC focus) for {date_str}:
Lead Topic: {lead['title']}
Context: {lead.get('summary', '')[:250]}
Associated State Link: {lead['state_link']}

Structure:
1. <h2>State Governance Context</h2>
2. <h2>UPPSC General Studies Paper 5 & 6 Mapping (Uttar Pradesh Special)</h2>
3. <h2>BPSC General Studies Paper 1 & 2 Mapping (Bihar Special)</h2>
4. <h2>Relevant State Statutes, Schemes & Budgetary Allocations</h2>
5. <h2>Model State PCS Mains Practice Question</h2>
Return semantic HTML only."""

    html_content = generate_text(prompt, bot_name="state_psc")
    if not html_content:
        return None

    source_html = '<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Source References & State Syllabi</h3><ul>'
    for s in sources:
        source_html += f'<li><a href="{s["link"]}" target="_blank" rel="noopener">{html.escape(s["title"])}</a> — State Link: <a href="{s["state_link"].split()[0]}">{s["state_link"]}</a></li>'
    source_html += '</ul></div>'

    return {
        "title": title,
        "content": html_content + source_html,
        "categories": ["State PSC Angle", "UPPSC Preparation", "BPSC Preparation"],
        "tags": ["UPPSC", "BPSC", "State PSC", "Governance"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="State PSC Bot (UP & Bihar)")
    parser.add_argument("--dry-run", action="store_true", help="Show state link per post without publishing")
    args = parser.parse_args()

    res = generate_state_psc(dry_run=args.dry_run)
    if res:
        print(f"[STATE PSC] Result: {res['title']}")


if __name__ == "__main__":
    main()
