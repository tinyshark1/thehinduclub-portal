#!/usr/bin/env python3
"""
TheHindu.Club — Daily UPSC Prelims Quiz Bot (Slot 13:00)
=========================================================
Strict Rule: Limit the daily quiz strictly to today's published posts.
Never write filler; if no posts have been published today, skip the slot.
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
from ai_client import generate_text, is_daily_budget_exceeded, log_incident

IST = timezone(timedelta(hours=5, minutes=30))


def fetch_today_published_posts(
    today_ist_str: Optional[str] = None,
    base_url: Optional[str] = None,
    username: Optional[str] = None,
    app_password: Optional[str] = None,
) -> List[Dict[str, Any]]:
    """
    Query WordPress for posts published strictly TODAY (status='publish').
    Returns an empty list if none exist or if query fails.
    """
    import requests

    date_str = today_ist_str or datetime.now(IST).strftime("%Y-%m-%d")
    url_base = (base_url or WP_URL).strip().rstrip("/")
    user = username if username is not None else WP_USERNAME
    raw_pwd = app_password if app_password is not None else WP_APP_PASSWORD
    pwd = (raw_pwd or "").replace(" ", "")

    if not url_base:
        return []

    endpoint = f"{url_base}/wp-json/wp/v2/posts"
    headers = {"User-Agent": "TheHinduClub-DailyQuiz/1.0"}
    auth = (user, pwd) if (user and pwd) else None
    params = {
        "status": "publish",
        "after": f"{date_str}T00:00:00",
        "before": f"{date_str}T23:59:59",
        "per_page": 50,
    }

    try:
        r = requests.get(endpoint, params=params, auth=auth, headers=headers, timeout=20)
        if r.status_code != 200:
            print(f"[QUIZ] ⚠️ WP query returned HTTP {r.status_code}")
            return []
        posts = r.json()
        published_today = []
        for p in posts:
            p_date = p.get("date", "")
            if p_date.startswith(date_str) and p.get("status") == "publish":
                published_today.append({
                    "id": p.get("id"),
                    "title": html.unescape(p.get("title", {}).get("rendered", "")),
                    "link": p.get("link", ""),
                    "status": "publish",
                })
        return published_today
    except Exception as ex:
        print(f"[QUIZ] ⚠️ Failed to query published posts: {ex}")
        return []


def generate_daily_quiz(
    today_posts: List[Dict[str, Any]],
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate 10 UPSC Prelims MCQs based ONLY on today's published posts.
    Skips if today_posts is empty.
    """
    if not today_posts:
        print("[QUIZ] ⚠️ No published posts found for today. Strict rule: quiz uses ONLY today's published posts. Skipping slot.")
        return None

    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    title = f"Daily UPSC Prelims Quiz (10 MCQs): {date_str} | Testing Today's Editorials & Current Affairs"
    sources = [{"title": p["title"], "link": p.get("link", ""), "paper": "The Hindu Club Post"} for p in today_posts]

    if dry_run:
        print(f"[QUIZ DRY-RUN] Would create quiz from {len(today_posts)} today's published post(s):")
        for s in sources:
            print(f"  • {s['title']} ({s['link']})")
        return {
            "title": title,
            "sources": sources,
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[QUIZ] 🛑 Daily AI budget cap reached. Halting quiz generation.")
        return None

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

    # Render source references block
    source_html = '<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Source References & Today\'s Reading</h3><ul>'
    for s in sources:
        source_html += f'<li><a href="{s["link"]}" target="_blank" rel="noopener">{html.escape(s["title"])}</a></li>'
    source_html += '</ul></div>'

    excerpt = f"Daily UPSC Prelims Practice Quiz (10 MCQs) for {date_str}: Rigorously fact-checked questions testing today's national broadsheet editorials and current affairs with complete explanations."
    return {
        "title": title,
        "content": html_content + source_html,
        "excerpt": excerpt,
        "categories": ["Daily Quiz", "UPSC Prelims Practice"],
        "tags": ["UPSC", "Prelims Quiz", "Daily MCQs"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="Daily Quiz Bot (today's published posts only)")
    parser.add_argument("--dry-run", action="store_true", help="Perform dry run without AI calls or publishing")
    args = parser.parse_args()

    posts = fetch_today_published_posts()
    if not posts and args.dry_run:
        posts = [
            {"id": 99991, "title": "What to Read Today: 31 October 2026 | Editorial & Explained Roadmap", "link": "https://thehindu.club/what-to-read-today-31-october-2026/", "status": "publish"},
            {"id": 99992, "title": "Daily Current Affairs: 31 October 2026 | National & Economy Briefs", "link": "https://thehindu.club/daily-current-affairs-31-october-2026/", "status": "publish"}
        ]
    res = generate_daily_quiz(posts, dry_run=args.dry_run)
    if res:
        print(f"[QUIZ] Result: {res['title']}")
        if "excerpt" in res:
            print(f"[QUIZ] Excerpt: {res['excerpt']}")
    else:
        print("[QUIZ] Skipped (no same-day published posts or budget exceeded).")


if __name__ == "__main__":
    main()
