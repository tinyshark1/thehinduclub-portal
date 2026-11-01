"""
The Hindu Club — Post Recategorisation & Meta Migration Script (#B5)
===================================================================
Scans all WordPress posts to ensure:
1. Every post has a valid `thc_type` post meta.
2. Every post has its canonical section's primary category assigned.

Default mode is --dry-run (safe simulation).
Use --execute to perform live REST API updates.

Usage:
  python scripts/recategorise_posts.py --dry-run
  python scripts/recategorise_posts.py --execute
"""

import sys
import os
import argparse
from typing import List, Dict, Any, Optional, Set
import requests

if hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8")
    except Exception:
        pass

from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
from wp_publisher import classify_post_type, get_or_create_term
from sections import get_post_section, SLOT_TYPE_SECTION_MAP

# Canonical Primary Category Name for each section
SECTION_PRIMARY_CATEGORY: Dict[str, str] = {
    "editorial-analysis": "Editorial Analysis",
    "current-affairs": "Current Affairs",
    "quiz": "Daily Quiz",
    "upsc-exams": "UPSC Exams",
    "glossary": "Glossary",
    "other-exams": "Other Exams",
}


def fetch_all_categories(base_url: str, auth: tuple, headers: dict) -> Dict[str, int]:
    """Fetch existing categories mapping slug and name to category ID."""
    endpoint = f"{base_url}/wp-json/wp/v2/categories"
    cat_map = {}
    page = 1
    while page <= 5:
        try:
            r = requests.get(endpoint, params={"per_page": 100, "page": page}, auth=auth, headers=headers, timeout=15)
            if r.status_code != 200:
                break
            cats = r.json()
            if not cats or not isinstance(cats, list):
                break
            for c in cats:
                cid = c.get("id")
                name = c.get("name", "").strip().lower()
                slug = c.get("slug", "").strip().lower()
                if cid:
                    cat_map[name] = cid
                    cat_map[slug] = cid
            if len(cats) < 100:
                break
            page += 1
        except Exception as e:
            print(f"[MIGRATION] Warning fetching categories: {e}")
            break
    return cat_map


def fetch_all_posts(base_url: str, auth: tuple, headers: dict) -> List[Dict[str, Any]]:
    """Paginate and retrieve all posts across publish, draft, future, pending."""
    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    all_posts = []
    page = 1
    max_pages = 20
    while page <= max_pages:
        params = {
            "status": "publish,draft,future,pending",
            "per_page": 100,
            "page": page,
        }
        try:
            r = requests.get(endpoint, params=params, auth=auth, headers=headers, timeout=20)
            if r.status_code != 200:
                break
            posts = r.json()
            if not posts or not isinstance(posts, list):
                break
            all_posts.extend(posts)
            if len(posts) < 100:
                break
            page += 1
        except Exception as e:
            print(f"[MIGRATION] Warning fetching posts (page {page}): {e}")
            break
    return all_posts


def recategorise_posts(
    base_url: Optional[str] = None,
    username: Optional[str] = None,
    app_password: Optional[str] = None,
    execute: bool = False,
    mock_posts: Optional[List[Dict[str, Any]]] = None,
) -> Dict[str, Any]:
    """Execute post recategorisation and meta migration."""
    url_base = (base_url or WP_URL).strip().rstrip("/")
    user = username if username is not None else WP_USERNAME
    pwd = app_password if app_password is not None else WP_APP_PASSWORD

    mode_name = "LIVE EXECUTION (--execute)" if execute else "DRY RUN (--dry-run default)"
    print("=" * 70)
    print("  The Hindu Club — Post Recategorisation & Meta Migration")
    print(f"  Target: {url_base} | Mode: {mode_name}")
    print("=" * 70)

    auth = (user, pwd) if (user and pwd) else None
    headers = {"User-Agent": "TheHinduClub-Recategoriser/1.0"}

    # Fetch posts
    if mock_posts is not None:
        posts = mock_posts
        cat_cache = {
            "editorial analysis": 1,
            "current affairs": 2,
            "daily quiz": 3,
            "upsc exams": 4,
            "other exams": 5,
            "glossary": 6,
        }
    else:
        if not url_base or not user or not pwd:
            print("[MIGRATION] 🛑 Missing WP_URL, WP_USERNAME or WP_APP_PASSWORD credentials.")
            return {"status": "error", "message": "Missing credentials"}
        cat_cache = fetch_all_categories(url_base, auth, headers)
        posts = fetch_all_posts(url_base, auth, headers)

    print(f"[MIGRATION] Scanning {len(posts)} posts for category and meta alignment...\n")

    updated_count = 0
    untouched_count = 0
    skipped_count = 0

    for p in posts:
        pid = p.get("id")
        title = p.get("title", {}).get("rendered", "") if isinstance(p.get("title"), dict) else str(p.get("title", ""))
        meta = p.get("meta") or {}
        existing_thc_type = meta.get("thc_type")
        current_cat_ids = set(p.get("categories") or [])

        # 1. Determine slot content type
        slot_type = existing_thc_type or classify_post_type(title)
        if slot_type == "other" or slot_type == "jobs":
            # If classify_post_type couldn't determine type, try title keywords
            sec_guess = get_post_section(title=title)
            # Default to editorial_1 or current_affairs
            slot_type = "editorial_1" if sec_guess == "editorial-analysis" else "current_affairs"

        # 2. Determine canonical section
        canonical_section = get_post_section(thc_type=slot_type, title=title)
        target_cat_name = SECTION_PRIMARY_CATEGORY.get(canonical_section, "Editorial Analysis")

        # Resolve target category ID
        target_cat_id = cat_cache.get(target_cat_name.lower())
        if not target_cat_id and execute and not mock_posts:
            target_cat_id = get_or_create_term("categories", target_cat_name)
            if target_cat_id:
                cat_cache[target_cat_name.lower()] = target_cat_id

        # 3. Check if updates are needed
        needs_meta_update = not existing_thc_type
        needs_cat_update = target_cat_id and (target_cat_id not in current_cat_ids)

        if not needs_meta_update and not needs_cat_update:
            untouched_count += 1
            continue

        updated_count += 1
        new_cat_ids = list(current_cat_ids | ({target_cat_id} if target_cat_id else set()))

        if not execute:
            actions = []
            if needs_meta_update:
                actions.append(f"set thc_type='{slot_type}'")
            if needs_cat_update:
                actions.append(f"add category='{target_cat_name}' (ID {target_cat_id})")
            print(f"  🔍 [DRY RUN] Would update Post #{pid} ('{title[:50]}'): {', '.join(actions)}")
        else:
            payload: Dict[str, Any] = {}
            if needs_cat_update:
                payload["categories"] = new_cat_ids
            if needs_meta_update:
                payload["meta"] = {"thc_type": slot_type}

            endpoint = f"{url_base}/wp-json/wp/v2/posts/{pid}"
            try:
                res = requests.post(endpoint, json=payload, auth=auth, headers=headers, timeout=15)
                if res.status_code in (200, 201):
                    print(f"  ✅ [UPDATED] Post #{pid} ('{title[:50]}') -> thc_type='{slot_type}', cat='{target_cat_name}'")
                else:
                    print(f"  ❌ [ERROR] Failed to update Post #{pid}: HTTP {res.status_code}")
            except Exception as e:
                print(f"  ❌ [EXCEPTION] Updating Post #{pid}: {e}")

    print("\n" + "=" * 70)
    print(f"MIGRATION SUMMARY: {updated_count} to update, {untouched_count} already canonical.")
    print("=" * 70)

    return {
        "status": "success",
        "total_posts": len(posts),
        "updated": updated_count,
        "untouched": untouched_count,
        "mode": "execute" if execute else "dry_run",
    }


def main():
    parser = argparse.ArgumentParser(description="Recategorise existing WordPress posts and set thc_type meta.")
    parser.add_argument("--execute", action="store_true", help="Perform live updates via REST API (default is dry-run)")
    parser.add_argument("--dry-run", action="store_true", default=True, help="Simulate updates without changing WordPress data")
    args = parser.parse_args()

    execute_flag = args.execute
    recategorise_posts(execute=execute_flag)


if __name__ == "__main__":
    main()
