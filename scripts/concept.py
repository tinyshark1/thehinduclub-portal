#!/usr/bin/env python3
"""
TheHindu.Club — Concept of the Day Bot (Slot 19:00)
====================================================
Extracts and explains a foundational constitutional, macroeconomic, or governance
concept from today's coverage and links directly to /glossary/.
"""

import os
import sys
import re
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
GLOSSARY_URL = "https://www.thehindu.club/glossary/"


def generate_concept_of_the_day(
    today_posts: Optional[List[Dict[str, Any]]] = None,
    today_dt: Optional[datetime] = None,
    dry_run: bool = False,
) -> Optional[Dict[str, Any]]:
    """
    Generate Concept of the Day, with mandatory backlink to /glossary/.
    """
    posts = today_posts or []
    if not posts:
        # Fallback to standard core syllabus concepts if no posts today
        posts = [{"title": "Fiscal Federalism & Finance Commission Devolution", "link": GLOSSARY_URL}]

    dt = today_dt or datetime.now(IST)
    date_str = dt.strftime("%d %B %Y")
    sources = [{"title": p["title"], "link": p.get("link", GLOSSARY_URL), "paper": "The Hindu Club"} for p in posts[:3]]
    sources.append({"title": "Civil Services Glossary Hub", "link": GLOSSARY_URL, "paper": "The Hindu Club Reference"})

    title = f"Concept of the Day: Core Doctrine ({date_str})"

    if dry_run:
        print(f"[CONCEPT DRY-RUN] Would create Concept of the Day linking to {GLOSSARY_URL}")
        for s in sources:
            print(f"  • {s['title']} -> {s['link']}")
        return {
            "title": title,
            "sources": sources,
            "cost": 0.0,
            "status": "would_create",
        }

    if is_daily_budget_exceeded():
        print("[CONCEPT] 🛑 Daily AI budget cap reached. Halting concept generation.")
        return None

    prompt = f"""Extract 1 major technical doctrine, constitutional concept, or macroeconomic term appearing in today's published topics ({date_str}):
Topics published today:
{json.dumps([p['title'] for p in posts[:5]], ensure_ascii=False)}

Create an authoritative "Concept of the Day" educational post:
1. <h2>Concept Definition & Etymology / Constitutional Foundation</h2>
2. <h2>Detailed Explanation & Real-World Context in Today's News</h2>
3. <h2>UPSC Prelims Traps & Nuances (How examiners test this)</h2>
4. <h2>Explore Related Terminology in our <a href="{GLOSSARY_URL}" style="color:#0284c7; text-decoration:underline;">Civil Services Glossary Hub</a></h2>
Return semantic HTML with <h2>, <p>, <ul>, <li>, <strong> tags."""

    html_content = generate_text(prompt, bot_name="concept")
    if not html_content:
        return None

    # Ensure link to glossary is present
    if GLOSSARY_URL not in html_content and "/glossary/" not in html_content:
        html_content += f'<p class="mt-4">Explore complete definitions in our <a href="{GLOSSARY_URL}">Civil Services Glossary</a>.</p>'

    # Extract concept term if possible from H1 or H2
    match = re.search(r'<h2>([^<]+)</h2>', html_content)
    term_name = match.group(1).strip() if match else "Constitutional & Economic Doctrine"
    post_title = f"Concept of the Day: {term_name} | UPSC Civil Services Dossier ({date_str})"

    source_html = f'<div class="source-references mt-8 pt-4 border-t border-slate-200"><h3>Glossary & Source References</h3><ul>'
    for s in sources:
        source_html += f'<li><a href="{s["link"]}" target="_blank" rel="noopener">{html.escape(s["title"])}</a></li>'
    source_html += '</ul></div>'

    return {
        "title": post_title,
        "content": html_content + source_html,
        "categories": ["Concept of the Day", "UPSC Glossary"],
        "tags": ["UPSC", "Glossary", "Concepts", "GS2"],
        "sources": sources,
    }


def main():
    import argparse
    parser = argparse.ArgumentParser(description="Concept of the Day Bot")
    parser.add_argument("--dry-run", action="store_true", help="Perform dry run without publishing")
    args = parser.parse_args()

    res = generate_concept_of_the_day(dry_run=args.dry_run)
    if res:
        print(f"[CONCEPT] Result: {res['title']}")


if __name__ == "__main__":
    main()
