"""
TheHindu.Club — Smart Daily Publishing Dispatcher
===================================================
Robust, foolproof scheduler that eliminates GitHub Actions cron jitter,
guarantees that daily editorial analyses are never skipped, and orchestrates
the full publishing cadence:

1. 06:30 AM IST: What to Read in The Hindu Today (what_to_read_poster.py)
2. 07:00 AM IST: Daily Current Affairs (daily_poster.py)
3. 08:00 AM IST: Editorial Analysis & Mains Model Answer (editorial_analyzer.py)
4. 11:00 AM IST: Government Job Notifications (job_notification_poster.py)

Usage:
  python daily_dispatch.py --action=auto
  python daily_dispatch.py --action=what_to_read
  python daily_dispatch.py --action=editorial
  python daily_dispatch.py --action=current_affairs
  python daily_dispatch.py --action=jobs
  python daily_dispatch.py --action=all
"""

import re
import sys
import os
import subprocess
import argparse
import time
import requests
from datetime import datetime, timezone, timedelta

IST = timezone(timedelta(hours=5, minutes=30))
try:
    from config import WP_URL, WP_USERNAME, WP_APP_PASSWORD, AUTO_PUBLISH, TELEGRAM_ENABLED
except ImportError:
    WP_URL = os.environ.get("WP_URL") or "https://www.thehindu.club"
    WP_USERNAME = os.environ.get("WP_USERNAME", "")
    WP_APP_PASSWORD = os.environ.get("WP_APP_PASSWORD", "")
    AUTO_PUBLISH = os.environ.get("AUTO_PUBLISH", "false").strip().lower() in ("true", "1", "yes")
    TELEGRAM_ENABLED = os.environ.get("TELEGRAM_ENABLED", "false").strip().lower() in ("true", "1", "yes")


def get_today_published_posts(wp_url=None, username=None, app_password=None):
    """
    Query WordPress to check which post types have already been created or published today.

    Uses WP_USERNAME and WP_APP_PASSWORD with Basic Auth and parameter
    status=publish,draft,future so that existing drafts and scheduled posts
    are detected, preventing duplicate bot runs on scheduled cycles.

    If authenticated query fails or throws, does NOT fall back to public query.
    Logs ::error and returns "unknown" (failing closed).
    """
    base_url = (wp_url or os.environ.get("WP_URL") or WP_URL or "https://www.thehindu.club").rstrip("/")
    user = username if username is not None else os.environ.get("WP_USERNAME", WP_USERNAME)
    raw_pwd = app_password if app_password is not None else os.environ.get("WP_APP_PASSWORD", WP_APP_PASSWORD)
    pwd = (raw_pwd or "").replace(" ", "")

    today_dt = datetime.now(IST)
    today_ist = today_dt.strftime("%Y-%m-%d")
    today_readable = today_dt.strftime("%d %B %Y").lower()
    today_readable_alt = today_dt.strftime("%d %b %Y").lower()

    published = {
        "what_to_read": False,
        "current_affairs": False,
        "editorial": False,
        "editorial_scanner": False,
        "jobs": False,
    }

    url = f"{base_url}/wp-json/wp/v2/posts"
    headers = {"User-Agent": "TheHinduClub-DailyDispatch/2.0"}

    # Query with status=publish,draft,future when authenticated
    if user and pwd:
        auth = (user, pwd)
        params = {
            "status": "publish,draft,future",
            "per_page": 50,
        }
    else:
        auth = None
        params = {
            "per_page": 50,
        }

    try:
        r = requests.get(url, params=params, auth=auth, headers=headers, timeout=15)
        # If the query fails, do NOT fall back to public query. Log ::error and return "unknown"
        if r.status_code != 200:
            if auth:
                print(f"::error::[DISPATCH AUDIT] Authenticated WordPress query failed with HTTP {r.status_code}")
            else:
                print(f"::error::[DISPATCH AUDIT] WordPress query failed with HTTP {r.status_code}")
            return "unknown"

        posts = r.json()
        for p in posts:
            post_date_raw = p.get("date", "")
            post_date_gmt = p.get("date_gmt", "")
            title = p.get("title", {}).get("rendered", "").strip().lower()

            # Determine post IST date from date or date_gmt
            post_ist_date = post_date_raw[:10]
            if post_date_gmt:
                try:
                    dt_gmt = datetime.fromisoformat(post_date_gmt.replace("Z", "+00:00"))
                    if dt_gmt.tzinfo is None:
                        dt_gmt = dt_gmt.replace(tzinfo=timezone.utc)
                    post_ist_date = dt_gmt.astimezone(IST).strftime("%Y-%m-%d")
                except Exception:
                    pass

            is_today = (
                (post_ist_date == today_ist)
                or (post_date_raw[:10] == today_ist)
                or (today_readable in title)
                or (today_readable_alt in title)
            )
            if not is_today:
                continue

            normalized = re.sub(r"^(the\s+hindu\s+|daily\s+|latest\s+government\s+)", "", title).strip()

            if title.startswith("what to read") or normalized.startswith("what to read"):
                published["what_to_read"] = True
            elif title.startswith("editorial reading plan") or normalized.startswith("editorial reading plan"):
                published["editorial_scanner"] = True
            elif title.startswith("editorial analysis") or normalized.startswith("editorial analysis"):
                published["editorial"] = True
            elif title.startswith("current affairs") or normalized.startswith("current affairs"):
                published["current_affairs"] = True
            elif title.startswith("job notifications") or normalized.startswith("job notifications"):
                published["jobs"] = True

        print(f"[DISPATCH AUDIT] Status for today ({today_ist}): {published}")
        return published

    except Exception as e:
        print(f"::error::[DISPATCH AUDIT] WordPress query threw exception: {e}")
        return "unknown"


def run_script(script_name):
    """Run a publishing script in the same interpreter."""
    script_path = os.path.join(os.path.dirname(__file__), script_name)
    print(f"\n============================================================")
    print(f"[DISPATCHER] Launching: {script_name}...")
    print(f"============================================================")
    cmd = [sys.executable, script_path]
    res = subprocess.run(cmd)
    if res.returncode != 0:
        print(f"[DISPATCHER] ❌ Error: {script_name} exited with code {res.returncode}")
        return False
    print(f"[DISPATCHER] ✅ {script_name} completed successfully.")
    return True


def main():
    parser = argparse.ArgumentParser(description="TheHindu.Club Daily Dispatcher")
    parser.add_argument("--action", default="auto", help="Action to perform: auto, what_to_read, current_affairs, editorial, jobs, all")
    parser.add_argument("--schedule", default="", help="GitHub cron schedule string if available")
    args = parser.parse_args()

    action = args.action.lower()
    schedule = args.schedule.strip()

    published = get_today_published_posts()
    if published == "unknown":
        print("[DISPATCHER] 🛑 Published post status is unknown (query failed or threw). Failing closed: skipping post creation.")
        return

    if action == "what_to_read":
        if published.get("what_to_read"):
            print("[DISPATCHER] ⏭️ What to Read already exists for today. Skipping duplicate.")
            return
        run_script("what_to_read_poster.py")
        return
    elif action in ("editorial_scanner", "scanner"):
        if published.get("editorial_scanner"):
            print("[DISPATCHER] ⏭️ Editorial Scanner already exists for today. Skipping duplicate.")
            return
        run_script("editorial_scanner.py")
        return
    elif action == "editorial":
        if published.get("editorial"):
            print("[DISPATCHER] ⏭️ Editorial Analysis already exists for today. Skipping duplicate.")
            return
        run_script("editorial_analyzer.py")
        return
    elif action == "current_affairs":
        if published.get("current_affairs"):
            print("[DISPATCHER] ⏭️ Daily Current Affairs already exists for today. Skipping duplicate.")
            return
        run_script("daily_poster.py")
        return
    elif action == "all":
        if not published.get("what_to_read"):
            run_script("what_to_read_poster.py")
            time.sleep(5)
        else:
            print("[DISPATCHER] ⏭️ What to Read already exists for today. Skipping duplicate.")

        if not published.get("editorial_scanner"):
            run_script("editorial_scanner.py")
            time.sleep(5)
        else:
            print("[DISPATCHER] ⏭️ Editorial Scanner already exists for today. Skipping duplicate.")

        if not published.get("current_affairs"):
            run_script("daily_poster.py")
            time.sleep(5)
        else:
            print("[DISPATCHER] ⏭️ Daily Current Affairs already exists for today. Skipping duplicate.")

        if not published.get("editorial"):
            run_script("editorial_analyzer.py")
        else:
            print("[DISPATCHER] ⏭️ Editorial Analysis already exists for today. Skipping duplicate.")
        return

    # AUTO MODE (Determines what to run based on schedule and missing posts)
    # Explicit schedule matching
    if schedule == "0 1 * * *" or schedule == "00 1 * * *":
        # 6:30 AM IST
        if not published.get("what_to_read"):
            run_script("what_to_read_poster.py")
        else:
            print("[DISPATCHER] ⏭️ What to Read already exists for today. Skipping duplicate.")
        return
    elif schedule == "30 1 * * *":
        # 7:00 AM IST
        if not published.get("current_affairs"):
            run_script("daily_poster.py")
        else:
            print("[DISPATCHER] ⏭️ Daily Current Affairs already exists for today. Skipping duplicate.")
        return
    elif schedule == "0 2 * * *" or schedule == "00 2 * * *":
        # 7:30 AM IST
        if not published.get("editorial_scanner"):
            run_script("editorial_scanner.py")
        else:
            print("[DISPATCHER] ⏭️ Editorial Scanner already exists for today. Skipping duplicate.")
        return
    elif schedule == "30 2 * * *":
        # 8:00 AM IST
        if not published.get("editorial"):
            run_script("editorial_analyzer.py")
        else:
            print("[DISPATCHER] ⏭️ Editorial Analysis already exists for today. Skipping duplicate.")
        return

    # Fallback / Jitter-Resilient Logic: Check current IST time and publish any missing posts
    now_ist = datetime.now(IST)
    hour = now_ist.hour
    minute = now_ist.minute
    print(f"[DISPATCHER] Current IST Time: {now_ist.strftime('%H:%M:%S')} (Hour: {hour})")

    # In morning hours or catch-up runs:
    if not published.get("what_to_read") and hour >= 6:
        run_script("what_to_read_poster.py")
        time.sleep(15)
        published["what_to_read"] = True

    if not published.get("editorial_scanner") and hour >= 7:
        run_script("editorial_scanner.py")
        time.sleep(15)
        published["editorial_scanner"] = True

    if not published.get("current_affairs") and hour >= 7:
        run_script("daily_poster.py")
        time.sleep(15)
        published["current_affairs"] = True

    if not published.get("editorial") and hour >= 8:
        run_script("editorial_analyzer.py")
        published["editorial"] = True

    print("\n[DISPATCHER] ✅ Dispatch cycle complete.")


if __name__ == "__main__":
    main()
