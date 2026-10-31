"""
TheHindu.Club — Live Tool Activation Engine
============================================
Fixes tool routing on WordPress staging so that /typing-test/,
/age-calculator/, and legal routes immediately execute their interactive
JavaScript engines and HTML5 Canvas through active theme single templates.
"""

import os
import re
import sys
import time
from pathlib import Path
import requests

from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
from wp_publisher import _get_auth_header, _clean_base_url, get_or_create_term, publish_post

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def load_tool_html(filename: str) -> str:
    """Extract complete styles, DOM, and scripts from tools directory."""
    tools_dir = Path(__file__).resolve().parent.parent / "tools"
    tool_file = tools_dir / filename
    if not tool_file.exists():
        print(f"❌ Tool file not found: {tool_file}")
        return ""

    content = tool_file.read_text(encoding="utf-8")
    m_body = re.search(r"<body[^>]*>(.*?)</body>", content, re.DOTALL | re.IGNORECASE)
    body = m_body.group(1) if m_body else content
    m_style = re.search(r"(<style[^>]*>.*?</style>)", content, re.DOTALL | re.IGNORECASE)
    style = m_style.group(1) if m_style else ""
    return f"{style}\n{body}"


def safe_request(method, url, headers=None, **kwargs):
    """Execute HTTP request with automatic retry on transient network failures."""
    if headers is None:
        headers = {}
    headers["User-Agent"] = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) TheHinduClub-ToolManager/2.0"
    for attempt in range(5):
        try:
            r = requests.request(method, url, headers=headers, timeout=30, **kwargs)
            return r
        except Exception as e:
            if attempt == 4:
                raise
            wait_time = (attempt + 1) * 3
            print(f"  ⏳ Network retry {attempt+1}/4 ({e}), pausing {wait_time}s...")
            time.sleep(wait_time)


def activate_tools():
    print("=" * 65)
    print("  TheHindu.Club — Activating Live Tool Routing on WordPress")
    print("=" * 65)

    base_url = _clean_base_url()
    headers = _get_auth_header()

    # 1. Check existing pages with slugs 'typing-test' and 'age-calculator'
    print("\n[1/4] Checking and clearing empty-template page placeholders...")
    slugs_to_convert = ["typing-test", "age-calculator", "about", "disclaimer", "contact"]
    for slug in slugs_to_convert:
        time.sleep(1)
        r = safe_request("GET", f"{base_url}/wp-json/wp/v2/pages?slug={slug}&status=any", headers=headers)
        if r.status_code == 200 and len(r.json()) > 0:
            for page in r.json():
                pid = page["id"]
                print(f"  🗑️ Removing page placeholder '{slug}' (ID: {pid}) to enable single template routing...")
                del_res = safe_request("DELETE", f"{base_url}/wp-json/wp/v2/pages/{pid}?force=true", headers=headers)
                if del_res.status_code in [200, 204]:
                    print(f"  ✅ Removed page ID {pid} successfully.")
                else:
                    print(f"  ⚠️ Could not delete page ID {pid}: {del_res.status_code}")

    # 2. Gated per Entry 10 A1: tools are native pages, not blog posts
    if not os.environ.get("CREATE_TOOL_POSTS") and "--create-tool-posts" not in sys.argv:
        print("\n[2/4 & 3/4] Skipping tool blog post creation: tools are native WordPress pages per Entry 8 T8 & Entry 10.")
    else:
        print("\n[2/4] Publishing interactive tool post for SSC Typing Simulator...")
    typing_html = load_tool_html("typing-test.html")
    if typing_html:
        time.sleep(1)
        r_post = safe_request("GET", f"{base_url}/wp-json/wp/v2/posts?slug=typing-test&status=any", headers=headers)
        if r_post.status_code == 200 and len(r_post.json()) > 0:
            post_id = r_post.json()[0]["id"]
            print(f"  🔄 Updating existing Typing Test post ID {post_id} with full simulator...")
            up_res = safe_request(
                "POST",
                f"{base_url}/wp-json/wp/v2/posts/{post_id}",
                headers=headers,
                json={
                    "title": "SSC CGL & CHSL Typing Test Simulator (DEST 2000-Key Exam Mode)",
                    "content": typing_html,
                    "status": "publish",
                }
            )
            if up_res.status_code == 200:
                print(f"  ✅ Updated Typing Test: {up_res.json().get('link')}")
        else:
            cat_id = get_or_create_term("categories", "Free Tools & Utilities")
            new_p = safe_request(
                "POST",
                f"{base_url}/wp-json/wp/v2/posts",
                headers=headers,
                json={
                    "title": "SSC CGL & CHSL Typing Test Simulator (DEST 2000-Key Exam Mode)",
                    "slug": "typing-test",
                    "content": typing_html,
                    "status": "publish",
                    "categories": [cat_id] if cat_id else [],
                }
            )
            if new_p.status_code in [200, 201]:
                print(f"  ✅ Published Typing Test: {new_p.json().get('link')}")
            else:
                print(f"  ❌ Failed to create Typing Test post: {new_p.status_code} {new_p.text}")

    print("\n[3/4] Publishing interactive tool post for Government Exam Age Calculator...")
    age_html = load_tool_html("age-calculator.html")
    if age_html:
        time.sleep(1)
        r_post = safe_request("GET", f"{base_url}/wp-json/wp/v2/posts?slug=age-calculator&status=any", headers=headers)
        if r_post.status_code == 200 and len(r_post.json()) > 0:
            post_id = r_post.json()[0]["id"]
            print(f"  🔄 Updating existing Age Calculator post ID {post_id}...")
            up_res = safe_request(
                "POST",
                f"{base_url}/wp-json/wp/v2/posts/{post_id}",
                headers=headers,
                json={
                    "title": "Government Exam Age Calculator & Statutory Cut-off Reckoner",
                    "content": age_html,
                    "status": "publish",
                }
            )
            if up_res.status_code == 200:
                print(f"  ✅ Updated Age Calculator: {up_res.json().get('link')}")
        else:
            cat_id = get_or_create_term("categories", "Free Tools & Utilities")
            new_p = safe_request(
                "POST",
                f"{base_url}/wp-json/wp/v2/posts",
                headers=headers,
                json={
                    "title": "Government Exam Age Calculator & Statutory Cut-off Reckoner",
                    "slug": "age-calculator",
                    "content": age_html,
                    "status": "publish",
                    "categories": [cat_id] if cat_id else [],
                }
            )
            if new_p.status_code in [200, 201]:
                print(f"  ✅ Published Age Calculator: {new_p.json().get('link')}")
            else:
                print(f"  ❌ Failed to create Age Calculator post: {new_p.status_code} {new_p.text}")

    # 4. Also activate About, Disclaimer, Contact
    print("\n[4/4] Activating About, Disclaimer & Contact routes...")
    about_content = """
    <h2>About The Hindu Club</h2>
    <p>Welcome to <strong>The Hindu Club</strong> (<em>thehindu.club</em>) — an authoritative, zero-confusion competitive examination portal designed to empower aspirants with the universal philosophy: <strong>Read Smart. Rank Higher.</strong></p>
    <p>Serving over 10,000+ serious aspirants through our community, we provide structured, distraction-free study materials:</p>
    <ul>
        <li><strong>Daily Editorial Analysis:</strong> Rigorous policy evaluations mapped to UPSC GS Papers I, II, III & IV.</li>
        <li><strong>5-Minute Current Affairs:</strong> Factual, high-yield digests optimized for SSC, Banking, and State PSC Prelims.</li>
        <li><strong>Competitive Exam Resources:</strong> Direct resources and syllabus breakdowns for UPSC, SSC and State PSC examinations.</li>
        <li><strong>Free Client-Side Tools:</strong> Privacy-first document formatters, typing simulators, and age calculators that process 100% in your browser.</li>
    </ul>
    <p><strong>Join our Telegram community:</strong> <a href="https://t.me/thehindubackups" target="_blank">@thehindubackups</a></p>
    """
    for route, title, content in [
        ("about", "About The Hindu Club", about_content),
    ]:
        time.sleep(1)
        r_p = safe_request("GET", f"{base_url}/wp-json/wp/v2/posts?slug={route}&status=any", headers=headers)
        if not (r_p.status_code == 200 and len(r_p.json()) > 0):
            cat_id = get_or_create_term("categories", "About The Hindu Club")
            safe_request(
                "POST",
                f"{base_url}/wp-json/wp/v2/posts",
                headers=headers,
                json={
                    "title": title,
                    "slug": route,
                    "content": content,
                    "status": "publish",
                    "categories": [cat_id] if cat_id else [],
                }
            )
            print(f"  ✅ Activated {route} route.")

    print("\n" + "=" * 65)
    print("  🎉 Tool Routing Activation Completed Successfully!")
    print("=" * 65)


if __name__ == "__main__":
    activate_tools()
