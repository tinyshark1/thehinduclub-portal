"""
TheHindu.Club — Cleanup Fake / Unverified Job Posts
===================================================
Targets legacy fake or unverified job notification posts:
Default IDs: 17, 25, 37, 41, 44, 45, 48, 60, 89 (also accepts --ids).

Behavior:
- Default mode is --dry-run (prints: ID | title | current status | would set to draft).
- Only --apply writes changes to WordPress.
- Strictly sets status="draft"; NO post deletes, NO content edits.
- Reads WP_URL, WP_USERNAME, WP_APP_PASSWORD strictly from environment variables.
- Never logs or prints credentials, never embeds credentials in URLs.
- Writes a structured JSON log of operations (id, title, old and new status) to scratch/drafted_fake_jobs_log.json.
"""

import os
import sys
import re
import json
import base64
import argparse
from pathlib import Path
from typing import List, Dict, Any, Optional

import requests

# Ensure UTF-8 output across all environments
if sys.stdout and hasattr(sys.stdout, "reconfigure"):
    try:
        sys.stdout.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass
if sys.stderr and hasattr(sys.stderr, "reconfigure"):
    try:
        sys.stderr.reconfigure(encoding="utf-8", errors="replace")
    except Exception:
        pass

SCRATCH_DIR = Path(__file__).resolve().parent.parent / "scratch"
SCRATCH_DIR.mkdir(parents=True, exist_ok=True)
DRAFT_LOG_FILE = SCRATCH_DIR / "drafted_fake_jobs_log.json"

DEFAULT_TARGET_IDS = [17, 25, 37, 41, 44, 45, 48, 60, 89]


def get_wp_auth_header() -> Dict[str, str]:
    """Generate Basic Auth header without leaking credentials."""
    username = os.environ.get("WP_USERNAME", "").strip()
    password = os.environ.get("WP_APP_PASSWORD", "").strip()

    if not username or not password:
        raise ValueError(
            "WP_USERNAME and WP_APP_PASSWORD must be configured in environment. "
            "Never hardcode credentials."
        )

    clean_password = password.replace(" ", "")
    user_pass = f"{username}:{clean_password}"
    encoded = base64.b64encode(user_pass.encode("utf-8")).decode("utf-8")
    return {
        "Authorization": f"Basic {encoded}",
        "Content-Type": "application/json",
        "User-Agent": "TheHinduClub-Cleanup/1.0",
    }


def get_clean_wp_base_url() -> str:
    """Return validated WordPress base URL without trailing slash."""
    url = os.environ.get("WP_URL", "").strip().rstrip("/")
    if not url:
        raise ValueError("WP_URL must be configured in environment.")
    if not url.startswith("http://") and not url.startswith("https://"):
        url = f"https://{url}"
    return url


def parse_target_ids(ids_arg: Optional[List[str]]) -> List[int]:
    """Parse comma or space separated post IDs. Exits 1 if invalid format."""
    if not ids_arg:
        return list(DEFAULT_TARGET_IDS)

    raw_combined = " ".join(str(item) for item in ids_arg).strip()
    if not raw_combined:
        return list(DEFAULT_TARGET_IDS)

    # Validate characters: must match ^[0-9, ]*$
    if not re.match(r"^[0-9,\s]*$", raw_combined):
        print(f"[CLEANUP] ❌ Invalid --ids provided: '{raw_combined}'. Must contain only digits, commas, and spaces.")
        sys.exit(1)

    resolved: List[int] = []
    for token in raw_combined.replace(",", " ").split():
        token_clean = token.strip()
        if token_clean.isdigit():
            val = int(token_clean)
            if val not in resolved:
                resolved.append(val)
        else:
            print(f"[CLEANUP] ❌ Invalid ID token: '{token_clean}'. Must be integer.")
            sys.exit(1)

    if not resolved:
        print(f"[CLEANUP] ❌ No valid IDs parsed from --ids input.")
        sys.exit(1)

    return resolved


def fetch_post_details(base_url: str, post_id: int, headers: Dict[str, str]) -> Optional[Dict[str, Any]]:
    """Fetch post title and current status using edit context."""
    endpoint = f"{base_url}/wp-json/wp/v2/posts/{post_id}?context=edit"
    try:
        resp = requests.get(endpoint, headers=headers, timeout=20)
        if resp.status_code == 200:
            return resp.json()
        elif resp.status_code == 404:
            print(f"[CLEANUP] ⚠️ Post #{post_id} not found on WordPress (HTTP 404).")
            return None
        else:
            print(f"[CLEANUP] ⚠️ Failed fetching Post #{post_id} (HTTP {resp.status_code}).")
            return None
    except Exception as e:
        print(f"[CLEANUP] ⚠️ Connection error fetching Post #{post_id}: {type(e).__name__}")
        return None


def draft_post(base_url: str, post_id: int, headers: Dict[str, str]) -> bool:
    """Update post status to draft. Strictly no deletes, no content edits."""
    endpoint = f"{base_url}/wp-json/wp/v2/posts/{post_id}"
    payload = {"status": "draft"}
    try:
        resp = requests.post(endpoint, headers=headers, json=payload, timeout=20)
        if resp.status_code in (200, 201):
            return True
        else:
            print(f"[CLEANUP] ❌ Failed drafting Post #{post_id} (HTTP {resp.status_code}).")
            return False
    except Exception as e:
        print(f"[CLEANUP] ❌ Connection error updating Post #{post_id}: {type(e).__name__}")
        return False


def run_cleanup(target_ids: List[int], is_apply: bool = False) -> List[Dict[str, Any]]:
    """Execute cleanup in dry-run or apply mode."""
    headers = get_wp_auth_header()
    base_url = get_clean_wp_base_url()

    mode_label = "APPLY" if is_apply else "DRY-RUN (default)"
    print("=" * 75)
    print(f"THE HINDU CLUB — CLEANUP FAKE JOB POSTS ({mode_label})")
    print(f"Target Post IDs: {target_ids}")
    print("=" * 75)

    log_entries: List[Dict[str, Any]] = []

    for pid in target_ids:
        post_data = fetch_post_details(base_url, pid, headers)
        if not post_data:
            log_entries.append({
                "id": pid,
                "title": "[NOT FOUND OR ERROR]",
                "old_status": "unknown",
                "new_status": "unknown",
                "applied": False,
            })
            continue

        raw_title = post_data.get("title", {})
        title = raw_title.get("rendered") or raw_title.get("raw") or f"Post #{pid}"
        # Strip simple HTML if rendered
        title_clean = title.replace("&#8211;", "-").replace("&amp;", "&").strip()
        current_status = post_data.get("status", "unknown")

        if not is_apply:
            # Dry-run: print ID | title | current status | would set to draft
            print(f"{pid} | {title_clean} | current status: {current_status} | would set to draft")
            log_entries.append({
                "id": pid,
                "title": title_clean,
                "old_status": current_status,
                "new_status": "draft" if current_status != "draft" else current_status,
                "applied": False,
                "action": "would set to draft" if current_status != "draft" else "already draft",
            })
        else:
            # Apply mode
            if current_status == "draft":
                print(f"{pid} | {title_clean} | status is already draft (skipping update)")
                log_entries.append({
                    "id": pid,
                    "title": title_clean,
                    "old_status": current_status,
                    "new_status": "draft",
                    "applied": True,
                })
            else:
                success = draft_post(base_url, pid, headers)
                new_st = "draft" if success else current_status
                status_msg = f"{current_status} -> draft" if success else f"FAILED (kept {current_status})"
                print(f"{pid} | {title_clean} | {status_msg}")
                log_entries.append({
                    "id": pid,
                    "title": title_clean,
                    "old_status": current_status,
                    "new_status": new_st,
                    "applied": success,
                })

    # Write log to scratch/drafted_fake_jobs_log.json
    try:
        with open(DRAFT_LOG_FILE, "w", encoding="utf-8") as f:
            json.dump(log_entries, f, indent=2, ensure_ascii=False)
        print(f"\n[CLEANUP] 📝 Audit log written to: {DRAFT_LOG_FILE}")
    except Exception as e:
        print(f"[CLEANUP] ⚠️ Warning: Failed writing JSON log file: {e}")

    print("=" * 75)
    return log_entries


def main():
    parser = argparse.ArgumentParser(description="Cleanup fake/unverified job posts to draft status.")
    parser.add_argument(
        "--apply",
        action="store_true",
        help="Write status=draft to WordPress. If omitted, runs in dry-run mode.",
    )
    parser.add_argument(
        "--dry-run",
        action="store_true",
        help="Dry run mode. Print status changes without writing to WordPress.",
    )
    parser.add_argument(
        "--ids",
        nargs="*",
        help="Optional target post IDs (e.g. --ids 17 25 37 or --ids 17,25,37).",
    )

    args = parser.parse_args()
    # Default is dry-run unless --apply is explicitly passed (and --dry-run is not forcing dry-run)
    is_apply = args.apply and not args.dry_run
    target_ids = parse_target_ids(args.ids)

    log_entries = run_cleanup(target_ids, is_apply=is_apply)
    if is_apply:
        any_failed = any(not entry.get("applied", False) for entry in log_entries)
        if any_failed:
            print("\n[CLEANUP] ❌ One or more post updates failed in apply mode.")
            sys.exit(1)


if __name__ == "__main__":
    main()
