#!/usr/bin/env python3
"""
TheHindu.Club — Evening Recap Bot (Slot 22:00)
==============================================
Synthesizes 10 essential facts and hyperlinks strictly from today's coverage/posts.
"""

import os
import sys
import json
import html
from datetime import datetime, timezone, timedelta
from typing import List, Dict, Any, Optional

from config import (
    WP_URL,
    WP_USERNAME,
    WP_APP_PASSWORD,
    AUTO_PUBLISH,
)
from ai_client import generate_text, is_daily_budget_exceeded

IST = timezone(timedelta(hours=5, minutes=30))


def generate_evening_recap(
    today_posts: List[Dict[str, Any]],
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate Evening Recap with 10 key facts and links from today's posts.
    Skips if today_posts is empty.
    """
    if not today_posts:
        print("[RECAP] ⚠️ No posts published/scheduled for today to recap. Skipping slot.")
        return None

    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    title = f"Evening Current Affairs & Editorial Recap (10 Key Facts): {date_str}"
    sources = [{"title": p["title"], "link": p.get("link", ""), "paper": "The Hindu Club"} for p in today_posts]

    if dry_run:
        print(f"[RECAP DRY-RUN] Would create recap with 10 facts linking {len(today_posts)} today's posts:")
        for s in sources:
            print(f"  • {s['title']} -> {s['link']}")
        return {
            "title": title,
            "sources": sources,
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[RECAP] 🛑 Daily AI budget cap reached. Halting Evening Recap generation.")
        return None

    prompt = f"""Synthesize a crisp "Evening Current Affairs & Editorial Recap" for {date_str} based on today's coverage:
Today's published posts:
{json.dumps([{'title': p['title'], 'link': p.get('link', '')} for p in today_posts], ensure_ascii=False)}

Requirements:
- Exactly 10 essential factual bullet points for UPSC Prelims.
- Include hyperlinks back to the respective today's posts where applicable.
- Cover committees, constitutional articles, economic indicators, and statutory bodies.
Return semantic HTML only with <ol> and <li> tags."""

    html_content = generate_text(prompt, bot_name="recap")
    if not html_content:
        return None

    source_html = '<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Today\'s Reading References</h3><ul>'
    for s in sources:
        source_html += f'<li><a href="{s["link"]}" target="_blank" rel="noopener">{html.escape(s["title"])}</a></li>'
    source_html += '</ul></div>'

    return {
        "title": title,
        "content": html_content + source_html,
        "categories": ["Evening Recap", "Daily Current Affairs"],
        "tags": ["UPSC", "Daily Recap", "Current Affairs"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="Evening Recap Bot")
    parser.add_argument("--dry-run", action="store_true", help="Perform dry run without publishing")
    args = parser.parse_args()

    # In standalone CLI, can query WP or accept posts
    res = generate_evening_recap([], dry_run=args.dry_run)
    if res:
        print(f"[RECAP] Result: {res['title']}")


if __name__ == "__main__":
    main()
