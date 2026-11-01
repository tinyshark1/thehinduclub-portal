"""
The Hindu Club — Post Recategorisation & Meta Migration Script (#B5)
===================================================================
Scans all WordPress posts to ensure:
1. Every post has a valid `thc_type` post meta.
2. Every post has its canonical section's primary category assigned.

Skip & Clean-up Filters:
- Skips dead job notifications (Entry 8 T5: job slugs, categories, titles, or IDs).
- Skips static pages & tools (#21 About, #20 Age Calculator, #19 Typing Test, or non-daily posts).
- Deduplicates multiple daily posts for the same slot/date (keeps oldest post ID, skips newer duplicates).
- Prints all skipped/trashable posts in an "RB to trash" summary list at the end.

Default mode is --dry-run (safe simulation).
Use --execute to perform live REST API updates.

Usage:
  python scripts/recategorise_posts.py --dry-run
  python scripts/recategorise_posts.py --execute
"""

import sys
import os
import re
import argparse
from typing import List, Dict, Any, Optional, Set, Tuple
import requests

if hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8")
    except Exception:
        pass

from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD
from wp_publisher import classify_post_type, get_or_create_term, extract_edition_date_from_title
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

# Entry 8 T5 & Entry 13b: Dead job post IDs, slugs, and categories
DEAD_JOB_IDS: Set[int] = {104, 94, 89, 60, 48, 45, 44, 41, 37, 25, 17}
DEAD_JOB_SLUG_PREFIXES: Tuple[str, ...] = (
    "latest-government-job",
    "government-job",
    "sarkari-naukri",
    "job-notification",
    "active-vacancies",
)
DEAD_JOB_CATEGORIES: Set[str] = {
    "government-job",
    "government-job-notifications",
    "government-jobs",
    "latest-jobs",
    "sarkari-naukri",
    "result",
    "vacancies",
}

# Entry 13b: Static pages, interactive tools, and non-daily posts
PAGE_TOOL_IDS: Set[int] = {21, 20, 19}
PAGE_TOOL_SLUGS: Set[str] = {
    "about",
    "about-us",
    "age-calculator",
    "typing-test",
    "dictation",
    "steno-upload",
    "tools",
    "privacy-policy",
    "terms",
    "disclaimer",
    "contact",
}


def _get_title(post: Dict[str, Any]) -> str:
    """Helper to safely extract rendered or string title."""
    raw = post.get("title", "")
    if isinstance(raw, dict):
        return raw.get("rendered", "")
    return str(raw or "")


def is_dead_job_post(post: Dict[str, Any], cat_id_to_name: Optional[Dict[int, str]] = None) -> Tuple[bool, str]:
    """Check if a post is a retired government job notification (Entry 8 T5 & Entry 13b)."""
    pid = post.get("id")
    if pid in DEAD_JOB_IDS:
        return True, f"Dead Job ID #{pid} (Entry 8 T5)"

    slug = (post.get("slug") or "").strip().lower()
    if any(slug.startswith(pfx) for pfx in DEAD_JOB_SLUG_PREFIXES) or "job-notification" in slug:
        return True, f"Dead Job Slug '{slug}'"

    title = _get_title(post)
    t_lower = title.lower()

    if any(k in t_lower for k in ("job notification", "government job", "sarkari naukri", "active vacancies")):
        return True, "Dead Job Title Keyword"

    if classify_post_type(title) == "jobs":
        return True, "Classified as Job Post"

    # Category checks
    if cat_id_to_name:
        for cid in post.get("categories") or []:
            cname = cat_id_to_name.get(cid, "").lower()
            if cname in DEAD_JOB_CATEGORIES or any(jc in cname for jc in ("job", "sarkari", "vacanc")):
                return True, f"Dead Job Category '{cname}'"

    return False, ""


def is_non_daily_post(post: Dict[str, Any]) -> Tuple[bool, str]:
    """Check if post is a static page, interactive tool, or non-daily article."""
    pid = post.get("id")
    if pid in PAGE_TOOL_IDS:
        return True, f"Static Page / Tool ID #{pid}"

    slug = (post.get("slug") or "").strip().lower()
    if slug in PAGE_TOOL_SLUGS:
        return True, f"Static Page / Tool Slug '{slug}'"

    title = _get_title(post)

    # Check for edition date in title
    edition_date = extract_edition_date_from_title(title)
    if not edition_date:
        return True, "No edition date in title (Non-daily content)"

    return False, ""


def fetch_all_categories(base_url: str, auth: tuple, headers: dict) -> Tuple[Dict[str, int], Dict[int, str]]:
    """Fetch existing categories mapping slug and name to category ID and vice versa."""
    endpoint = f"{base_url}/wp-json/wp/v2/categories"
    name_to_id = {}
    id_to_name = {}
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
                    name_to_id[name] = cid
                    name_to_id[slug] = cid
                    id_to_name[cid] = slug
            if len(cats) < 100:
                break
            page += 1
        except Exception as e:
            print(f"[MIGRATION] Warning fetching categories: {e}")
            break
    return name_to_id, id_to_name



def _normalize_title_for_dedupe(title: str) -> str:
    """Normalize title for fuzzy/exact duplicate matching."""
    t = (title or "").strip().lower()
    t = re.sub(r"[\u2010\u2011\u2012\u2013\u2014\u2015]", "-", t)
    t = re.sub(r"[\u2018\u2019]", "'", t)
    t = re.sub(r"[\u201c\u201d]", '"', t)
    t = re.sub(r"\s+", " ", t)
    return t


def post_canonical_priority(p: Dict[str, Any]) -> Tuple[int, int]:
    """Sort key for canonical post priority:
    1. Status: publish (0) > future (1) > pending (2) > draft (3) > other (4)
    2. ID: lower (older) ID first.
    """
    status_order = {
        "publish": 0,
        "future": 1,
        "pending": 2,
        "draft": 3,
    }
    st = p.get("status", "publish")
    priority = status_order.get(st, 4)
    pid = p.get("id", 0)
    return (priority, pid)


def fetch_all_posts(base_url: str, auth: tuple, headers: dict) -> List[Dict[str, Any]]:
    """Paginate and retrieve all posts across publish, draft, future, pending."""
    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    all_posts = []
    seen_ids = set()
    statuses = ["publish", "draft", "future", "pending"]
    for status in statuses:
        page = 1
        max_pages = 20
        while page <= max_pages:
            params = {
                "status": status,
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
                for post in posts:
                    pid = post.get("id")
                    if pid and pid not in seen_ids:
                        seen_ids.add(pid)
                        all_posts.append(post)
                if len(posts) < 100:
                    break
                page += 1
            except Exception as e:
                print(f"[MIGRATION] Warning fetching posts status={status} (page {page}): {e}")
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

    # Fetch posts & category maps
    if mock_posts is not None:
        posts = mock_posts
        cat_cache = {
            "editorial analysis": 13,
            "editorial-analysis": 13,
            "current affairs": 11,
            "current-affairs": 11,
            "daily quiz": 3,
            "quiz": 3,
            "upsc exams": 4,
            "other exams": 5,
            "glossary": 6,
        }
        cat_id_to_name = {
            13: "editorial-analysis",
            11: "current-affairs",
            3: "daily-quiz",
            4: "upsc-exams",
            5: "other-exams",
            6: "glossary",
            99: "government-jobs",
        }
    else:
        if not url_base or not user or not pwd:
            print("[MIGRATION] 🛑 Missing WP_URL, WP_USERNAME or WP_APP_PASSWORD credentials.")
            return {"status": "error", "message": "Missing credentials"}
        cat_cache, cat_id_to_name = fetch_all_categories(url_base, auth, headers)
        posts = fetch_all_posts(url_base, auth, headers)

    print(f"[MIGRATION] Scanning {len(posts)} posts for category and meta alignment...\n")

    trash_list: List[Dict[str, Any]] = []
    daily_candidates: List[Dict[str, Any]] = []

    # -------------------------------------------------------------
    # Pass 1: Filter dead job posts & non-daily tools / pages
    # -------------------------------------------------------------
    for p in posts:
        is_job, job_reason = is_dead_job_post(p, cat_id_to_name)
        if is_job:
            trash_list.append({
                "id": p.get("id"),
                "title": _get_title(p),
                "reason": f"Dead Job Post: {job_reason}",
                "category": "dead_job",
            })
            continue

        is_page, page_reason = is_non_daily_post(p)
        if is_page:
            trash_list.append({
                "id": p.get("id"),
                "title": _get_title(p),
                "reason": f"Non-Daily / Page: {page_reason}",
                "category": "non_daily",
            })
            continue

        daily_candidates.append(p)

    duplicate_drafts: List[Dict[str, Any]] = []

    # -------------------------------------------------------------
    # Pass 2A: Exact/Normalized Title Matching against Published Posts
    # Catch any draft/pending/future post duplicating a published post
    # -------------------------------------------------------------
    published_by_title: Dict[str, Dict[str, Any]] = {}
    for p in daily_candidates:
        if p.get("status") == "publish":
            norm_t = _normalize_title_for_dedupe(_get_title(p))
            if norm_t and norm_t not in published_by_title:
                published_by_title[norm_t] = p

    filtered_daily_candidates: List[Dict[str, Any]] = []
    for p in daily_candidates:
        st = p.get("status", "publish")
        norm_t = _normalize_title_for_dedupe(_get_title(p))
        if st != "publish" and norm_t in published_by_title:
            canonical = published_by_title[norm_t]
            dup_item = {
                "id": p.get("id"),
                "title": _get_title(p),
                "status": st,
                "canonical_id": canonical.get("id"),
                "canonical_title": _get_title(canonical),
                "reason": f"Draft Duplicate of Published Post #{canonical.get('id')} ('{_get_title(canonical)[:45]}')",
                "category": "duplicate_draft",
            }
            duplicate_drafts.append(dup_item)
            trash_list.append(dup_item)
        else:
            filtered_daily_candidates.append(p)

    # -------------------------------------------------------------
    # Pass 2B: Deduplicate daily posts by (edition_date, slot_type)
    # Published posts take canonical priority over drafts; lowest ID wins
    # -------------------------------------------------------------
    slot_groups: Dict[Tuple[str, str], List[Dict[str, Any]]] = {}
    for p in filtered_daily_candidates:
        title = _get_title(p)
        ed_date = extract_edition_date_from_title(title) or ""
        meta = p.get("meta") or {}
        stype = meta.get("thc_type") or classify_post_type(title)
        if stype in ("other", "jobs"):
            sec_guess = get_post_section(title=title)
            stype = "editorial_1" if sec_guess == "editorial-analysis" else "current_affairs"

        key = (ed_date, stype)
        slot_groups.setdefault(key, []).append(p)

    valid_daily_posts: List[Tuple[Dict[str, Any], str]] = []
    for key, group in slot_groups.items():
        # Sort by canonical priority: published first, then lowest ID
        group.sort(key=post_canonical_priority)
        canonical_post = group[0]
        valid_daily_posts.append((canonical_post, key[1]))

        # Subsequent posts in the same slot are duplicates
        for dup in group[1:]:
            dup_st = dup.get("status", "publish")
            if dup_st in ("draft", "pending", "future"):
                dup_item = {
                    "id": dup.get("id"),
                    "title": _get_title(dup),
                    "status": dup_st,
                    "canonical_id": canonical_post.get("id"),
                    "canonical_title": _get_title(canonical_post),
                    "reason": f"Draft Duplicate of Post #{canonical_post.get('id')} ({key[0]} {key[1]})",
                    "category": "duplicate_draft",
                }
                duplicate_drafts.append(dup_item)
                trash_list.append(dup_item)
            else:
                trash_list.append({
                    "id": dup.get("id"),
                    "title": _get_title(dup),
                    "reason": f"Duplicate of Post #{canonical_post.get('id')} ({key[0]} {key[1]})",
                    "category": "duplicate",
                })

    # -------------------------------------------------------------
    # Pass 3: Align categories and thc_type on canonical daily posts
    # -------------------------------------------------------------
    updated_count = 0
    untouched_count = 0

    for p, slot_type in valid_daily_posts:
        pid = p.get("id")
        title = _get_title(p)
        meta = p.get("meta") or {}
        existing_thc_type = meta.get("thc_type")
        current_cat_ids = set(p.get("categories") or [])

        canonical_section = get_post_section(thc_type=slot_type, title=title)
        target_cat_name = SECTION_PRIMARY_CATEGORY.get(canonical_section, "Editorial Analysis")

        target_cat_id = cat_cache.get(target_cat_name.lower())
        if not target_cat_id and execute and not mock_posts:
            target_cat_id = get_or_create_term("categories", target_cat_name)
            if target_cat_id:
                cat_cache[target_cat_name.lower()] = target_cat_id
                cat_id_to_name[target_cat_id] = target_cat_name.lower()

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

    # -------------------------------------------------------------
    # Report Section: Dedicated Duplicate Drafts Report (RB to trash)
    # -------------------------------------------------------------
    print("\n" + "=" * 70)
    print("  DUPLICATE DRAFTS REPORT (RB TO TRASH)")
    print("=" * 70)
    if not duplicate_drafts:
        print("  None. No duplicate drafts found duplicating published posts.")
    else:
        print(f"Found {len(duplicate_drafts)} duplicate drafts in WordPress:")
        for d in sorted(duplicate_drafts, key=lambda x: x.get("id") or 0):
            print(f"  • Draft Post #{d['id']}: '{d['title'][:50]}' [{d.get('status')}] -> Duplicates Post #{d.get('canonical_id')} ('{d.get('canonical_title', '')[:40]}')")

    # -------------------------------------------------------------
    # Report Section: RB to trash
    # -------------------------------------------------------------
    print("\n" + "=" * 70)
    print("  RB TO TRASH — SKIPPED POSTS & DUPLICATES")
    print("=" * 70)
    if not trash_list:
        print("  None. All posts are valid canonical daily articles.")
    else:
        print(f"Found {len(trash_list)} posts to be trashed / cleaned up in WordPress:")
        for item in sorted(trash_list, key=lambda x: x.get("id") or 0):
            print(f"  • Post #{item['id']}: '{item['title'][:55]}' [{item['reason']}]")

    print("\n" + "=" * 70)
    print(f"MIGRATION SUMMARY: {updated_count} canonical daily posts to update, {untouched_count} untouched.")
    print(f"RB TO TRASH SUMMARY: {len(trash_list)} skipped/trashable posts.")
    print("=" * 70)

    return {
        "status": "success",
        "total_posts": len(posts),
        "updated": updated_count,
        "untouched": untouched_count,
        "skipped_to_trash": len(trash_list),
        "trash_list": trash_list,
        "canonical_daily_count": len(valid_daily_posts),
        "duplicate_drafts": duplicate_drafts,
        "duplicate_drafts_count": len(duplicate_drafts),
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
