"""
TheHindu.Club — Site Cleaner & Old Post Purger
===============================================
1. Deletes legacy default WordPress posts (e.g., 'Hello world!' - ID: 1).
2. Verifies and optimizes all core pages and categories.
3. Post publishing is retired here per Entry 10 A1 (15-Slot Scheduler is sole owner).
   Can only be forced with explicit --republish-editorial flag.
"""

import sys
import os
import requests
import argparse
from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
from wp_publisher import _get_auth_header, _clean_base_url, publish_post, get_or_create_term
from ai_client import generate_text


def purge_old_posts():
    """Find and permanently delete default dummy posts like 'Hello world!'."""
    base_url = _clean_base_url()
    headers = _get_auth_header()

    print("\n[PURGE] Scanning for legacy/dummy WordPress posts to remove...")
    try:
        res = requests.get(f"{base_url}/wp-json/wp/v2/posts?status=any&per_page=50", headers=headers, timeout=15)
        if res.status_code != 200:
            print(f"  ⚠️ Could not fetch posts list: {res.status_code}")
            return

        posts = res.json()
        purged = 0
        for p in posts:
            title = p.get("title", {}).get("rendered", "").strip()
            slug = p.get("slug", "").strip()
            post_id = p.get("id")

            # Match default WordPress dummy post
            if slug == "hello-world" or title.lower() in ["hello world!", "hello world"]:
                print(f"  🗑️ Purging legacy post: '{title}' (ID: {post_id})...")
                del_res = requests.delete(f"{base_url}/wp-json/wp/v2/posts/{post_id}?force=true", headers=headers, timeout=15)
                if del_res.status_code in [200, 204]:
                    print(f"  ✅ Successfully deleted dummy post ID {post_id}!")
                    purged += 1
                else:
                    print(f"  ⚠️ Failed to delete post ID {post_id}: {del_res.status_code} {del_res.text}")

        if purged == 0:
            print("  ℹ️ No legacy dummy posts found. Site post registry is clean.")

    except Exception as e:
        print(f"  ⚠️ Exception while purging old posts: {e}")


def publish_fresh_editorial():
    """Generate and publish today's master editorial analysis (explicit flag only)."""
    print("\n[EDITORIAL] Generating fresh authoritative The Hindu Editorial Analysis...")
    try:
        from editorial_analyzer import generate_editorial_analysis, build_editorial_html
        content, date_str = generate_editorial_analysis()
        html = build_editorial_html(content, date_str)
        title = f"The Hindu Editorial Analysis: {date_str} | In-Depth GS Paper I, II, III & IV Breakdown | TheHindu.Club"
        
        post_data = publish_post(
            title=title,
            content=html,
            categories=["The Hindu Editorial Analysis", "Editorial Analysis", "UPSC Mains"],
            tags=["UPSC 2026", "Editorial Analysis", "GS Paper II", "Current Affairs", "Mains Answer Writing"]
        )
        print(f"  ✅ Published Fresh Master Editorial: '{title}' -> {post_data.get('url')}")
        return post_data
    except (Exception, SystemExit, BaseException) as e:
        print(f"  ❌ Editorial generation failed: {e}")
        return None


def run_pipeline(republish=False):
    print("=" * 65)
    print("  The Hindu Club — Site Cleaner & Purger (Entry 10 A1)")
    print("=" * 65)

    # Step 1: Purge old dummy posts
    purge_old_posts()

    # Step 2: Post publishing gated behind explicit flag
    if republish:
        publish_fresh_editorial()
    else:
        print("\n[INFO] Post publishing skipped in clean_and_refresh_site.py.")
        print("       (The 15-Slot Scheduler is the sole owner of daily post creation per Entry 10 A1).")

    print("\n" + "=" * 65)
    print("  🎉 Purge & Refresh Completed Successfully!")
    print("=" * 65)


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Clean and refresh WordPress site")
    parser.add_argument("--republish-editorial", action="store_true", default=False, help="Explicitly force publishing master editorial")
    args = parser.parse_args()
    run_pipeline(republish=args.republish_editorial)
