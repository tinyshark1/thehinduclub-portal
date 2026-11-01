#!/usr/bin/env python3
"""
scripts/repair_post_html.py - Entry 18 Post HTML Sanitization & Repair Tool

Scans existing WordPress posts via REST API, runs the Entry 16/17 HTML
sanitizer (balances unclosed tags, strips markdown fences, inline style=,
<script>, <style>, <font> tags), and updates posts whose HTML actually changed.

Defaults to --dry-run. Only modifies posts when --execute is passed.
"""

import argparse
import difflib
import sys
from pathlib import Path
from typing import Dict, Any, List

# Ensure scripts dir is on python path
sys.path.insert(0, str(Path(__file__).resolve().parent))

try:
    from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
    from wp_publisher import _get_auth_header, _clean_base_url, sanitize_post_html
except ImportError:
    from scripts.config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
    from scripts.wp_publisher import _get_auth_header, _clean_base_url, sanitize_post_html

import requests

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def fetch_posts(base_url: str, headers: Dict[str, str], status: str = "publish", per_page: int = 100) -> List[Dict[str, Any]]:
    """Fetch posts from WordPress REST API with edit context to get raw content."""
    url = f"{base_url}/wp-json/wp/v2/posts"
    params = {
        "status": status,
        "per_page": per_page,
        "context": "edit",
        "_fields": "id,title,slug,status,content,date",
    }
    resp = requests.get(url, headers=headers, params=params, timeout=30)
    resp.raise_for_status()
    return resp.json()


def update_post_content(base_url: str, headers: Dict[str, str], post_id: int, clean_content: str) -> bool:
    """Update post content in WordPress via REST API."""
    url = f"{base_url}/wp-json/wp/v2/posts/{post_id}"
    resp = requests.post(url, headers=headers, json={"content": clean_content}, timeout=30)
    resp.raise_for_status()
    return True


def repair_posts(dry_run: bool = True, per_page: int = 100, status: str = "publish") -> Dict[str, Any]:
    """Audit and optionally repair post HTML."""
    mode_label = "DRY-RUN (No changes applied)" if dry_run else "EXECUTE (Live updates enabled)"
    print("=" * 80)
    print(f"THE HINDU CLUB — POST HTML REPAIR ENGINE (Entry 18)")
    print(f"Mode: {mode_label}")
    print("=" * 80)

    try:
        base_url = _clean_base_url()
        headers = _get_auth_header()
    except Exception as e:
        print(f"[!] Authentication/Config error: {e}")
        return {"scanned": 0, "needs_repair": 0, "repaired": 0, "posts": []}

    print(f"Connecting to {base_url} to fetch status='{status}' posts (max {per_page})...")
    try:
        posts = fetch_posts(base_url, headers, status=status, per_page=per_page)
    except Exception as e:
        print(f"[!] Failed to fetch posts: {e}")
        return {"scanned": 0, "needs_repair": 0, "repaired": 0, "posts": []}

    print(f"Fetched {len(posts)} posts for audit.\n")

    repaired_count = 0
    needs_repair_count = 0
    results = []

    for post in posts:
        post_id = post.get("id")
        title = post.get("title", {}).get("raw") or post.get("title", {}).get("rendered") or f"Post #{post_id}"
        raw_content = post.get("content", {}).get("raw", "")
        if not raw_content and "rendered" in post.get("content", {}):
            raw_content = post["content"]["rendered"]

        clean_content = sanitize_post_html(raw_content)

        if clean_content != raw_content:
            needs_repair_count += 1
            print(f"--------------------------------------------------------------------------------")
            print(f"Post ID: {post_id} | Title: {title}")
            print(f"Diff Summary:")

            diff = list(difflib.unified_diff(
                raw_content.splitlines(keepends=True),
                clean_content.splitlines(keepends=True),
                fromfile=f"post_{post_id}_original.html",
                tofile=f"post_{post_id}_sanitized.html",
                n=1,
            ))
            for line in diff[:25]:
                sys.stdout.write(f"  {line}")
            if len(diff) > 25:
                print(f"  ... [+{len(diff) - 25} more diff lines]")

            if not dry_run:
                try:
                    update_post_content(base_url, headers, post_id, clean_content)
                    print(f"  --> [SUCCESS] Updated post {post_id} on WordPress.")
                    repaired_count += 1
                except Exception as e:
                    print(f"  --> [ERROR] Failed to update post {post_id}: {e}")
            else:
                print(f"  --> [DRY-RUN] Skipped live update for post {post_id}.")

            results.append({
                "id": post_id,
                "title": title,
                "changed": True,
                "diff_lines": len(diff),
            })
        else:
            results.append({
                "id": post_id,
                "title": title,
                "changed": False,
                "diff_lines": 0,
            })

    print("\n" + "=" * 80)
    print("REPAIR SUMMARY:")
    print(f"  Total posts scanned:    {len(posts)}")
    print(f"  Posts needing repair:   {needs_repair_count}")
    print(f"  Posts updated in live:  {repaired_count}")
    print("=" * 80)

    return {
        "scanned": len(posts),
        "needs_repair": needs_repair_count,
        "repaired": repaired_count,
        "posts": results,
    }


def main():
    parser = argparse.ArgumentParser(description="Repair and sanitize post HTML on WordPress.")
    parser.add_argument("--execute", action="store_true", help="Apply updates to live WordPress site (default: dry-run only).")
    parser.add_argument("--dry-run", action="store_true", default=True, help="Run without applying changes (default: True).")
    parser.add_argument("--limit", type=int, default=100, help="Maximum number of posts to inspect.")
    parser.add_argument("--status", type=str, default="publish", help="Post status to query (publish, draft, etc.).")
    args = parser.parse_args()

    is_dry_run = not args.execute if args.execute else True
    repair_posts(dry_run=is_dry_run, per_page=args.limit, status=args.status)


if __name__ == "__main__":
    main()
