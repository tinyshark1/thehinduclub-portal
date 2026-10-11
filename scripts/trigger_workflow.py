"""
TheHindu.Club — Workflow Trigger & Monitor
===========================================
Dispatches a GitHub Actions workflow and streams job status and logs.
"""

import sys
import time
import requests
from set_github_secrets import HEADERS, REPO

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")


def trigger_and_monitor(post_type="setup_site"):
    url = f"https://api.github.com/repos/{REPO}/actions/workflows/daily_publish.yml/dispatches"
    payload = {
        "ref": "main",
        "inputs": {
            "post_type": post_type
        }
    }
    
    print(f"🚀 Dispatching workflow 'daily_publish.yml' with post_type='{post_type}' on '{REPO}'...")
    res = requests.post(url, headers=HEADERS, json=payload)
    if res.status_code not in (204, 201):
        print(f"❌ Failed to dispatch: {res.status_code} {res.text}")
        return False

    print("✅ Workflow dispatched successfully! Waiting for job to start...")
    time.sleep(6)

    # Monitor run
    runs_url = f"https://api.github.com/repos/{REPO}/actions/runs"
    latest_run = None
    for _ in range(10):
        r = requests.get(runs_url, headers=HEADERS)
        runs = r.json().get("workflow_runs", [])
        if runs:
            latest_run = runs[0]
            if latest_run.get("status") in ["queued", "in_progress"]:
                break
        time.sleep(3)

    if not latest_run:
        print("⚠️ Could not locate newly triggered run.")
        return False

    run_id = latest_run["id"]
    run_num = latest_run["run_number"]
    print(f"📡 Tracking Run #{run_num} (ID: {run_id})...")

    # Poll status
    while True:
        r_run = requests.get(f"https://api.github.com/repos/{REPO}/actions/runs/{run_id}", headers=HEADERS)
        run_data = r_run.json()
        status = run_data.get("status")
        conclusion = run_data.get("conclusion")
        print(f"  Status: {status} | Conclusion: {conclusion}")

        if status == "completed":
            break
        time.sleep(10)

    # Fetch job steps and logs
    r_jobs = requests.get(f"https://api.github.com/repos/{REPO}/actions/runs/{run_id}/jobs", headers=HEADERS)
    jobs = r_jobs.json().get("jobs", [])
    if jobs:
        job = jobs[0]
        print("\n--- Execution Steps ---")
        for s in job.get("steps", []):
            icon = "✅" if s.get("conclusion") == "success" else ("⚠️" if s.get("conclusion") == "skipped" else "❌")
            print(f"  {icon} {s.get('name')}: {s.get('conclusion')}")

        job_id = job["id"]
        r_log = requests.get(f"https://api.github.com/repos/{REPO}/actions/jobs/{job_id}/logs", headers=HEADERS)
        print("\n--- Output Logs ---")
        lines = r_log.text.splitlines()
        for line in lines[-45:]:
            print(line)

    return conclusion == "success"


if __name__ == "__main__":
    p_type = sys.argv[1] if len(sys.argv) > 1 else "setup_site"
    trigger_and_monitor(p_type)
