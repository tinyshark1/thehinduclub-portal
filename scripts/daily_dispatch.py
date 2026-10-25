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
        "jobs": False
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
        # Fallback if authenticated query failed due to status permissions
        if r.status_code != 200 and auth:
            print(f"[DISPATCH AUDIT] ⚠️ Authenticated query returned HTTP {r.status_code}, falling back to public posts.")
            r = requests.get(url, params={"per_page": 50}, headers=headers, timeout=10)

        if r.status_code == 200:
            posts = r.json()
            for p in posts:
                post_date_raw = p.get("date", "")
                post_date_gmt = p.get("date_gmt", "")
                title = p.get("title", {}).get("rendered", "").lower()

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

                if "what to read" in title:
                    published["what_to_read"] = True
                elif "editorial" in title:
                    published["editorial"] = True
                elif "current affairs" in title:
                    published["current_affairs"] = True
                elif "job" in title or "recruitment" in title or "vacanc" in title:
                    published["jobs"] = True

        print(f"[DISPATCH AUDIT] Status for today ({today_ist}): {published}")
    except Exception as e:
        print(f"[DISPATCH AUDIT] ⚠️ Unable to fetch posts ({e}), proceeding with scheduled task.")
    
    return published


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

    print(f"[DISPATCHER] Action: {action} | Schedule trigger: '{schedule}'")

    if action == "what_to_read":
        run_script("what_to_read_poster.py")
        return
    elif action in ("editorial_scanner", "scanner"):
        run_script("editorial_scanner.py")
        return
    elif action == "editorial":
        run_script("editorial_analyzer.py")
        return
    elif action == "current_affairs":
        run_script("daily_poster.py")
        return
    elif action == "jobs":
        run_script("job_notification_poster.py")
        return
    elif action == "all":
        run_script("what_to_read_poster.py")
        time.sleep(15)
        run_script("daily_poster.py")
        time.sleep(15)
        run_script("editorial_analyzer.py")
        time.sleep(15)
        run_script("job_notification_poster.py")
        return

    # AUTO MODE (Determines what to run based on schedule and missing posts)
    published = get_today_published_posts()

    # Explicit schedule matching
    if schedule == "0 1 * * *" or schedule == "00 1 * * *":
        # 6:30 AM IST
        if not published["what_to_read"]:
            run_script("what_to_read_poster.py")
        else:
            print("[DISPATCHER] ⏭️ What to Read already exists for today. Skipping duplicate.")
        return
    elif schedule == "30 1 * * *":
        # 7:00 AM IST
        if not published["current_affairs"]:
            run_script("daily_poster.py")
        else:
            print("[DISPATCHER] ⏭️ Daily Current Affairs already exists for today. Skipping duplicate.")
        return
    elif schedule == "30 2 * * *":
        # 8:00 AM IST
        if not published["editorial"]:
            run_script("editorial_analyzer.py")
        else:
            print("[DISPATCHER] ⏭️ Editorial Analysis already exists for today. Skipping duplicate.")
        return
    elif schedule == "30 5 * * *":
        # 11:00 AM IST
        if not published["jobs"]:
            run_script("job_notification_poster.py")
        else:
            print("[DISPATCHER] ⏭️ Job Notifications already exists for today. Skipping duplicate.")
        return

    # Fallback / Jitter-Resilient Logic: Check current IST time and publish any missing posts
    now_ist = datetime.now(IST)
    hour = now_ist.hour
    minute = now_ist.minute
    print(f"[DISPATCHER] Current IST Time: {now_ist.strftime('%H:%M:%S')} (Hour: {hour})")

    # In morning hours or catch-up runs:
    if not published["what_to_read"] and hour >= 6:
        run_script("what_to_read_poster.py")
        time.sleep(15)
        published["what_to_read"] = True

    if not published["current_affairs"] and hour >= 7:
        run_script("daily_poster.py")
        time.sleep(15)
        published["current_affairs"] = True

    if not published["editorial"] and hour >= 8:
        run_script("editorial_analyzer.py")
        time.sleep(15)
        published["editorial"] = True

    if not published["jobs"] and hour >= 11:
        run_script("job_notification_poster.py")
        published["jobs"] = True

    print("\n[DISPATCHER] ✅ Dispatch cycle complete.")


if __name__ == "__main__":
    main()
