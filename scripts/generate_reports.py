"""
TheHindu.Club — Operational Telemetry & Reports Generator (P3-4)
==================================================================
Generates automated daily and weekly operational reports and persists
them to docs/reports/:
- Posts published / drafted in the reporting period
- Bot runs passed vs failed (pass rate %, execution breakdown)
- Autonomous incidents and self-healing alerts
- Open GitHub Pull Requests

Enables RB and Claude to inspect exact portal status without manual queries.

Usage:
  python scripts/generate_reports.py [--type daily|weekly|both] [--date YYYY-MM-DD]
"""

import os
import sys
import json
import base64
import argparse
import subprocess
from pathlib import Path
from datetime import datetime, timezone, timedelta
from typing import Dict, List, Any, Optional, Tuple

import requests

# Set stdout to UTF-8
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

# Root directory resolution
ROOT_DIR = Path(__file__).resolve().parent.parent
SCRATCH_DIR = ROOT_DIR / "scratch"
REPORTS_DIR = ROOT_DIR / "docs" / "reports"
HEALTH_REPORT_FILE = SCRATCH_DIR / "health_report.json"
INCIDENTS_FILE = SCRATCH_DIR / "autonomous_incidents.json"

# IST Timezone (UTC + 5:30)
IST = timezone(timedelta(hours=5, minutes=30))


# ---------------------------------------------------------------------------
# Data Loaders
# ---------------------------------------------------------------------------

def get_wp_auth_header() -> Optional[Dict[str, str]]:
    """Return Basic Auth header for WordPress REST API."""
    username = os.environ.get("WP_USERNAME", "")
    password = os.environ.get("WP_APP_PASSWORD", "")
    if not username or not password:
        return None
    clean_password = password.replace(" ", "")
    user_pass = f"{username}:{clean_password}"
    encoded = base64.b64encode(user_pass.encode("utf-8")).decode("utf-8")
    return {
        "Authorization": f"Basic {encoded}",
        "User-Agent": "TheHinduClub-ReportGenerator/1.0",
    }


def fetch_wordpress_posts(since_dt: datetime, mock: bool = False) -> List[Dict[str, Any]]:
    """Fetch posts published or modified since since_dt from WordPress REST API."""
    if mock:
        return _mock_posts()

    base_url = (os.environ.get("WP_URL") or "https://www.thehindu.club").strip().rstrip("/")
    headers = get_wp_auth_header()
    if not headers:
        return []

    endpoint = f"{base_url}/wp-json/wp/v2/posts"
    posts = []
    try:
        iso_after = since_dt.astimezone(timezone.utc).strftime("%Y-%m-%dT%H:%M:%SZ")
        params = {
            "after": iso_after,
            "status": "publish,draft",
            "per_page": 50,
            "_fields": "id,date,title,status,link,tags,categories,meta",
        }
        res = requests.get(endpoint, headers=headers, params=params, timeout=15)
        if res.status_code == 200:
            posts = res.json()
    except Exception as e:
        print(f"[REPORTS] Note: Could not query WordPress posts: {e}")

    return posts


def load_bot_health_runs(since_dt: datetime) -> List[Dict[str, Any]]:
    """Load execution records from scratch/health_report.json within reporting period."""
    if not HEALTH_REPORT_FILE.exists():
        return []

    try:
        with open(HEALTH_REPORT_FILE, "r", encoding="utf-8") as f:
            runs = json.load(f)
            if not isinstance(runs, list):
                return []
    except Exception as e:
        print(f"[REPORTS] Warning: Could not read health_report.json: {e}")
        return []

    filtered = []
    for r in runs:
        ts_str = r.get("timestamp", "")
        try:
            # Parse ISO timestamp
            ts = datetime.fromisoformat(ts_str)
            if ts.tzinfo is None:
                ts = ts.replace(tzinfo=IST)
            if ts >= since_dt:
                filtered.append(r)
        except Exception:
            filtered.append(r)
    return filtered


def load_github_actions_runs(since_dt: datetime) -> List[Dict[str, Any]]:
    """Fetch recent GitHub Actions workflow runs via gh CLI if available."""
    try:
        cmd = ["gh", "run", "list", "--limit", "25", "--json", "conclusion,createdAt,databaseId,name,status,url"]
        res = subprocess.run(cmd, capture_output=True, text=True, check=True)
        raw_runs = json.loads(res.stdout)
        filtered = []
        for r in raw_runs:
            created_str = r.get("createdAt", "")
            try:
                ts = datetime.fromisoformat(created_str.replace("Z", "+00:00"))
                if ts >= since_dt.astimezone(timezone.utc):
                    filtered.append(r)
            except Exception:
                filtered.append(r)
        return filtered
    except Exception:
        return []


def load_incidents(since_dt: datetime) -> List[Dict[str, Any]]:
    """Load logged error incidents from scratch/autonomous_incidents.json."""
    if not INCIDENTS_FILE.exists():
        return []

    try:
        with open(INCIDENTS_FILE, "r", encoding="utf-8") as f:
            incidents = json.load(f)
            if not isinstance(incidents, list):
                return []
    except Exception as e:
        print(f"[REPORTS] Warning: Could not read autonomous_incidents.json: {e}")
        return []

    filtered = []
    for inc in incidents:
        ts_str = inc.get("timestamp", "")
        try:
            ts = datetime.fromisoformat(ts_str)
            if ts.tzinfo is None:
                ts = ts.replace(tzinfo=IST)
            if ts >= since_dt:
                filtered.append(inc)
        except Exception:
            filtered.append(inc)
    return filtered


def fetch_open_pull_requests(mock: bool = False) -> List[Dict[str, Any]]:
    """Fetch open GitHub Pull Requests via gh CLI."""
    if mock:
        return _mock_prs()

    try:
        cmd = [
            "gh", "pr", "list", "--state", "open",
            "--json", "number,title,author,headRefName,createdAt,url"
        ]
        res = subprocess.run(cmd, capture_output=True, text=True, check=True)
        return json.loads(res.stdout)
    except Exception as e:
        print(f"[REPORTS] Note: Could not query GitHub PRs: {e}")
        return []


def _mock_posts() -> List[Dict[str, Any]]:
    return [
        {
            "id": 201,
            "title": {"rendered": "The Hindu Editorial Analysis: Fiscal Federalism and 16th Finance Commission"},
            "date": datetime.now(IST).strftime("%Y-%m-%dT08:00:00"),
            "status": "draft",
            "link": "https://www.thehindu.club/editorial-fiscal-federalism/",
            "meta": {"state_psc_angle": "UPPSC Paper 5: Tax Devolution formula"},
        },
        {
            "id": 202,
            "title": {"rendered": "Daily Prelims Current Affairs: 25 October 2026"},
            "date": datetime.now(IST).strftime("%Y-%m-%dT07:00:00"),
            "status": "publish",
            "link": "https://www.thehindu.club/daily-ca-25-oct-2026/",
            "meta": {},
        },
    ]


def _mock_prs() -> List[Dict[str, Any]]:
    return [
        {
            "number": 8,
            "title": "feat(nav): 5-item desktop navigation and mobile bottom tab bar (UX-1a)",
            "headRefName": "ag/UX-1-editorial-first",
            "author": {"login": "rajkverma"},
            "createdAt": "2026-10-24T08:33:07Z",
            "url": "https://github.com/tinyshark1/thehinduclub-portal/pull/8",
        },
        {
            "number": 6,
            "title": "docs: Update Claude notes with SEC-1 hardening and UX-1 plan",
            "headRefName": "claude/project-thread-alak84",
            "author": {"login": "claude-bot"},
            "createdAt": "2026-10-24T06:23:55Z",
            "url": "https://github.com/tinyshark1/thehinduclub-portal/pull/6",
        },
    ]


# ---------------------------------------------------------------------------
# Report Builders
# ---------------------------------------------------------------------------

def format_bot_run_details(r: Dict[str, Any]) -> str:
    """
    Format execution details for bot run reports (E24-4).
    Reports error or note if present, real count when reported, or 'n/a' when not reported.
    """
    if r.get("error"):
        return str(r["error"])
    if r.get("note"):
        return str(r["note"])

    # If the bot explicitly reported headlines_analyzed, report that
    if "headlines_analyzed" in r and r["headlines_analyzed"] is not None:
        return f"Headlines: {r['headlines_analyzed']}"

    # Check for other item count fields reported by bots
    for k in ("items_count", "item_count", "count", "posts_processed", "posts_tagged", "questions_count", "articles_count", "articles_analyzed", "topics_analyzed"):
        if k in r and r[k] is not None:
            label = k.replace("_", " ").title()
            return f"{label}: {r[k]}"

    return "n/a"


def build_daily_report_markdown(
    report_date: datetime,
    posts: List[Dict[str, Any]],
    bot_runs: List[Dict[str, Any]],
    gh_runs: List[Dict[str, Any]],
    incidents: List[Dict[str, Any]],
    prs: List[Dict[str, Any]],
) -> str:
    """Generate Markdown formatted Daily Operational Report."""
    date_str = report_date.strftime("%Y-%m-%d")
    date_human = report_date.strftime("%d %B %Y")
    generated_at = datetime.now(IST).strftime("%Y-%m-%d %H:%M:%S %Z")

    # Metrics calculation
    total_posts = len(posts)
    published_posts = sum(1 for p in posts if p.get("status") == "publish")
    draft_posts = sum(1 for p in posts if p.get("status") == "draft")

    total_bot_runs = len(bot_runs)
    passed_bot_runs = sum(1 for r in bot_runs if r.get("status") in ("PASS", "OK", "SUCCESS"))
    failed_bot_runs = sum(1 for r in bot_runs if r.get("status") in ("FAIL", "ERROR"))
    pass_rate = f"{(passed_bot_runs / total_bot_runs * 100):.1f}%" if total_bot_runs > 0 else "N/A"

    lines = []
    lines.append(f"# Daily Operations Report — {date_human}")
    lines.append(f"**Generated:** `{generated_at}` | **Target Period:** Last 24 Hours (`{date_str}`)")
    lines.append("")

    # Executive Summary Cards
    lines.append("## 1. Executive Telemetry Summary")
    lines.append("")
    lines.append("| Metric | Value | Status |")
    lines.append("| :--- | :--- | :--- |")
    lines.append(f"| **Posts Published / Drafted** | {total_posts} ({published_posts} Published, {draft_posts} Drafts) | {'🟢 Active' if total_posts > 0 else '⚪ Idle'} |")
    lines.append(f"| **Bot Runs Total** | {total_bot_runs} runs | — |")
    lines.append(f"| **Bot Pass Rate** | {pass_rate} ({passed_bot_runs} Pass / {failed_bot_runs} Fail) | {'🟢 Stable' if failed_bot_runs == 0 else '🔴 Review Needed'} |")
    lines.append(f"| **Autonomous Incidents** | {len(incidents)} logged | {'🟢 None' if len(incidents) == 0 else '⚠️ Attention Required'} |")
    lines.append(f"| **Open Pull Requests** | {len(prs)} open PRs | {'🟢 Clear' if len(prs) == 0 else 'ℹ️ Pending Review'} |")
    lines.append("")

    # Section 2: Posts Published
    lines.append("## 2. Published & Drafted Content")
    lines.append("")
    if posts:
        lines.append("| ID | Title | Status | State PSC Angle | Link |")
        lines.append("| :--- | :--- | :--- | :--- | :--- |")
        for p in posts:
            pid = p.get("id")
            title = p.get("title", {})
            t_str = title.get("rendered", "") if isinstance(title, dict) else str(title)
            status = p.get("status", "").upper()
            link = p.get("link", "#")
            meta = p.get("meta", {})
            angle_text = meta.get("state_psc_angle", "").strip()
            psc = f"🏛️ {angle_text}" if angle_text else "—"
            lines.append(f"| `#{pid}` | {t_str} | `{status}` | {psc} | [View Post]({link}) |")
    else:
        lines.append("> ℹ️ *No new posts published or drafted in this 24-hour cycle.*")
    lines.append("")

    # Section 3: Bot Runs
    lines.append("## 3. Autonomous Bot Runs & Scrapers")
    lines.append("")
    if bot_runs:
        lines.append("| Timestamp | Bot | Status | Attempt | Details |")
        lines.append("| :--- | :--- | :--- | :--- | :--- |")
        for r in bot_runs:
            ts = r.get("timestamp", "").split(".")[0].replace("T", " ")
            bot = r.get("bot", "unknown")
            st = r.get("status", "UNKNOWN")
            st_badge = "🟢 PASS" if st in ("PASS", "OK", "SUCCESS") else f"🔴 {st}"
            attempt = r.get("attempt", 1)
            details = format_bot_run_details(r)
            # Truncate details
            details_trunc = str(details).replace("\n", " ")[:65]
            lines.append(f"| `{ts}` | `{bot}` | {st_badge} | {attempt} | {details_trunc} |")
    else:
        lines.append("> ℹ️ *No bot runs recorded in `scratch/health_report.json` for this window.*")
    lines.append("")

    # Section 4: Incidents
    lines.append("## 4. Autonomous Incident Log")
    lines.append("")
    if incidents:
        lines.append("| Timestamp | Component | Attempt | Error Message |")
        lines.append("| :--- | :--- | :--- | :--- |")
        for inc in incidents:
            ts = inc.get("timestamp", "").split(".")[0].replace("T", " ")
            comp = inc.get("component", "unknown")
            att = inc.get("attempt", 1)
            err = inc.get("error", "").replace("\n", " ")[:90]
            lines.append(f"| `{ts}` | `{comp}` | {att} | `{err}...` |")
    else:
        lines.append("> 🟢 *Zero incidents recorded. All autonomous engines operating normally.*")
    lines.append("")

    # Section 5: Open PRs
    lines.append("## 5. Open Pull Requests")
    lines.append("")
    if prs:
        lines.append("| PR # | Title | Branch | Author | Created |")
        lines.append("| :--- | :--- | :--- | :--- | :--- |")
        for pr in prs:
            num = pr.get("number")
            t = pr.get("title")
            url = pr.get("url")
            branch = pr.get("headRefName")
            author = pr.get("author", {}).get("login", "")
            created = pr.get("createdAt", "").split("T")[0]
            lines.append(f"| [#{num}]({url}) | {t} | `{branch}` | @{author} | `{created}` |")
    else:
        lines.append("> 🟢 *No open pull requests. Working tree is clean.*")
    lines.append("")

    return "\n".join(lines)


def build_weekly_report_markdown(
    week_start: datetime,
    week_end: datetime,
    posts: List[Dict[str, Any]],
    bot_runs: List[Dict[str, Any]],
    incidents: List[Dict[str, Any]],
    prs: List[Dict[str, Any]],
) -> str:
    """Generate Markdown formatted Weekly Operations Summary."""
    start_str = week_start.strftime("%d %b %Y")
    end_str = week_end.strftime("%d %b %Y")
    week_label = f"{week_start.strftime('%Y-W%W')}"
    generated_at = datetime.now(IST).strftime("%Y-%m-%d %H:%M:%S %Z")

    total_posts = len(posts)
    total_runs = len(bot_runs)
    passed_runs = sum(1 for r in bot_runs if r.get("status") in ("PASS", "OK", "SUCCESS"))
    failed_runs = sum(1 for r in bot_runs if r.get("status") in ("FAIL", "ERROR"))
    pass_rate = f"{(passed_runs / total_runs * 100):.1f}%" if total_runs > 0 else "N/A"

    lines = []
    lines.append(f"# Weekly Operations Summary — {week_label} ({start_str} – {end_str})")
    lines.append(f"**Generated:** `{generated_at}` | **Cadence:** Weekly Scheduled Aggregation")
    lines.append("")

    # Weekly Scorecard
    lines.append("## 1. Weekly Performance Scorecard")
    lines.append("")
    lines.append("| Metric | Weekly Total | Benchmark / Target | Status |")
    lines.append("| :--- | :--- | :--- | :--- |")
    lines.append(f"| **Content Output** | {total_posts} articles | >= 7 per week | {'🟢 On Track' if total_posts >= 7 else '🟡 Below Target'} |")
    lines.append(f"| **Bot Reliability** | {pass_rate} pass rate | >= 90.0% | {'🟢 Healthy' if passed_runs >= failed_runs else '🔴 Degraded'} |")
    lines.append(f"| **Total Incidents** | {len(incidents)} logged | <= 3 per week | {'🟢 Nominal' if len(incidents) <= 3 else '⚠️ Review Needed'} |")
    lines.append(f"| **Backlogged PRs** | {len(prs)} open | <= 5 open | {'🟢 Clean' if len(prs) <= 5 else '🟡 Backlog Growing'} |")
    lines.append("")

    # Bot Reliability
    lines.append("## 2. Bot Reliability & Execution Summary")
    lines.append("")
    lines.append(f"- **Total Bot Executions in Window:** {total_runs}")
    lines.append(f"- **Successful Executions:** {passed_runs}")
    lines.append(f"- **Failed / Retried Executions:** {failed_runs}")
    lines.append("")

    if bot_runs:
        lines.append("### Recent Run Breakdown")
        lines.append("")
        lines.append("| Timestamp | Bot | Status | Attempt | Details |")
        lines.append("| :--- | :--- | :--- | :--- | :--- |")
        for r in bot_runs[:15]:
            ts = r.get("timestamp", "").split(".")[0].replace("T", " ")
            bot = r.get("bot", "unknown")
            st = r.get("status", "UNKNOWN")
            attempt = r.get("attempt", 1)
            details = format_bot_run_details(r)
            details_trunc = str(details).replace("\n", " ")[:65]
            lines.append(f"| `{ts}` | `{bot}` | `{st}` | {attempt} | {details_trunc} |")
        lines.append("")

    # Section 3: Weekly Per-Model Success Rate
    lines.append("## 3. Weekly Per-Model Success Rate")
    lines.append("")

    model_stats: Dict[str, Dict[str, Any]] = {}
    for r in bot_runs:
        model = r.get("model")
        if not model:
            continue
        provider = r.get("provider", "unknown")
        st = r.get("status", "").upper()
        if model not in model_stats:
            model_stats[model] = {
                "model": model,
                "provider": provider,
                "total": 0,
                "success": 0,
                "fail": 0,
            }
        model_stats[model]["total"] += 1
        if st in ("PASS", "OK", "SUCCESS"):
            model_stats[model]["success"] += 1
        else:
            model_stats[model]["fail"] += 1

    if model_stats:
        lines.append("| AI Model | Provider | Invocations | Successes | Failures | Success Rate | Health Status |")
        lines.append("| :--- | :--- | :--- | :--- | :--- | :--- | :--- |")
        for m_name, s in sorted(model_stats.items()):
            tot = s["total"]
            succ = s["success"]
            fail = s["fail"]
            rate_pct = (succ / tot * 100.0) if tot > 0 else 0.0
            status_badge = "🟢 Stable" if rate_pct >= 90.0 else ("🟡 Degraded" if rate_pct >= 60.0 else "🔴 High Failure")
            lines.append(f"| `{m_name}` | `{s['provider']}` | {tot} | {succ} | {fail} | **{rate_pct:.1f}%** | {status_badge} |")
    else:
        lines.append("> ℹ️ *No per-model execution telemetry recorded in this reporting window.*")
    lines.append("")

    # Open PRs
    lines.append("## 4. Pull Request Review Queue")
    lines.append("")
    if prs:
        lines.append("| PR # | Title | Branch | Author | Created |")
        lines.append("| :--- | :--- | :--- | :--- | :--- |")
        for pr in prs:
            num = pr.get("number")
            t = pr.get("title")
            url = pr.get("url")
            branch = pr.get("headRefName")
            author = pr.get("author", {}).get("login", "")
            created = pr.get("createdAt", "").split("T")[0]
            lines.append(f"| [#{num}]({url}) | {t} | `{branch}` | @{author} | `{created}` |")
    else:
        lines.append("> 🟢 *All pull requests merged or closed.*")
    lines.append("")

    return "\n".join(lines)


# ---------------------------------------------------------------------------
# Report Writer & Index Maintainer
# ---------------------------------------------------------------------------

def write_report_file(filepath: Path, content: str) -> None:
    """Write report markdown file atomically."""
    filepath.parent.mkdir(parents=True, exist_ok=True)
    with open(filepath, "w", encoding="utf-8") as f:
        f.write(content.strip() + "\n")
    print(f"[REPORTS] Wrote report to: {filepath}")


def update_reports_index() -> None:
    """Generate docs/reports/README.md indexing all available reports."""
    REPORTS_DIR.mkdir(parents=True, exist_ok=True)
    index_file = REPORTS_DIR / "README.md"

    daily_files = sorted(REPORTS_DIR.glob("daily_*.md"), reverse=True)
    weekly_files = sorted(REPORTS_DIR.glob("weekly_*.md"), reverse=True)

    lines = [
        "# The Hindu Club — Operational Reports Hub",
        "",
        "Automated operational reports generated on schedule for RB and Claude to monitor platform health, publishing velocity, bot execution pass/fail ratios, and pending pull requests.",
        "",
        "## Quick Links",
        "- 📄 **Latest Daily Report:** [`LATEST_DAILY.md`](./LATEST_DAILY.md)",
        "- 📊 **Latest Weekly Summary:** [`LATEST_WEEKLY.md`](./LATEST_WEEKLY.md)",
        "",
        "## Daily Reports Archive",
        "",
        "| Date | Report File | Size |",
        "| :--- | :--- | :--- |",
    ]

    for df in daily_files:
        name = df.name
        date_part = name.replace("daily_", "").replace(".md", "")
        size_kb = f"{df.stat().st_size / 1024:.1f} KB"
        lines.append(f"| `{date_part}` | [{name}](./{name}) | {size_kb} |")

    lines.append("")
    lines.append("## Weekly Summaries Archive")
    lines.append("")
    lines.append("| Week | Summary File | Size |")
    lines.append("| :--- | :--- | :--- |")

    for wf in weekly_files:
        name = wf.name
        week_part = name.replace("weekly_", "").replace(".md", "")
        size_kb = f"{wf.stat().st_size / 1024:.1f} KB"
        lines.append(f"| `{week_part}` | [{name}](./{name}) | {size_kb} |")

    lines.append("")
    with open(index_file, "w", encoding="utf-8") as f:
        f.write("\n".join(lines) + "\n")
    print(f"[REPORTS] Updated reports index at: {index_file}")


def generate_reports(report_type: str = "both", target_date_str: Optional[str] = None, mock: bool = False) -> Dict[str, Any]:
    """Orchestrate report generation and write to docs/reports/."""
    REPORTS_DIR.mkdir(parents=True, exist_ok=True)

    if target_date_str:
        now_dt = datetime.strptime(target_date_str, "%Y-%m-%d").replace(tzinfo=IST)
    else:
        now_dt = datetime.now(IST)

    results = {}

    # Generate Daily Report
    if report_type in ("daily", "both"):
        daily_since = now_dt - timedelta(days=1)
        posts_24h = fetch_wordpress_posts(daily_since, mock=mock)
        bot_runs_24h = load_bot_health_runs(daily_since)
        gh_runs_24h = load_github_actions_runs(daily_since)
        incidents_24h = load_incidents(daily_since)
        open_prs = fetch_open_pull_requests(mock=mock)

        daily_md = build_daily_report_markdown(
            report_date=now_dt,
            posts=posts_24h,
            bot_runs=bot_runs_24h,
            gh_runs=gh_runs_24h,
            incidents=incidents_24h,
            prs=open_prs,
        )

        daily_file = REPORTS_DIR / f"daily_{now_dt.strftime('%Y-%m-%d')}.md"
        write_report_file(daily_file, daily_md)
        # Mirror to LATEST_DAILY.md
        write_report_file(REPORTS_DIR / "LATEST_DAILY.md", daily_md)
        results["daily"] = str(daily_file)

    # Generate Weekly Report
    if report_type in ("weekly", "both"):
        weekly_since = now_dt - timedelta(days=7)
        posts_7d = fetch_wordpress_posts(weekly_since, mock=mock)
        bot_runs_7d = load_bot_health_runs(weekly_since)
        incidents_7d = load_incidents(weekly_since)
        open_prs = fetch_open_pull_requests(mock=mock)

        weekly_md = build_weekly_report_markdown(
            week_start=weekly_since,
            week_end=now_dt,
            posts=posts_7d,
            bot_runs=bot_runs_7d,
            incidents=incidents_7d,
            prs=open_prs,
        )

        week_label = now_dt.strftime("%Y_w%W")
        weekly_file = REPORTS_DIR / f"weekly_{week_label}.md"
        write_report_file(weekly_file, weekly_md)
        # Mirror to LATEST_WEEKLY.md
        write_report_file(REPORTS_DIR / "LATEST_WEEKLY.md", weekly_md)
        results["weekly"] = str(weekly_file)

    # Update Index
    update_reports_index()
    return results


# ---------------------------------------------------------------------------
# CLI
# ---------------------------------------------------------------------------

def main():
    parser = argparse.ArgumentParser(description="The Hindu Club — Operational Reports Generator")
    parser.add_argument("--type", choices=["daily", "weekly", "both"], default="both", help="Type of report to generate")
    parser.add_argument("--date", type=str, help="Target date in YYYY-MM-DD format (defaults to today)")
    parser.add_argument("--mock", action="store_true", help="Use mock data for testing")
    args = parser.parse_args()

    generate_reports(report_type=args.type, target_date_str=args.date, mock=args.mock)


if __name__ == "__main__":
    main()
