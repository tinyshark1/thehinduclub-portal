import requests
import sys
from set_github_secrets import HEADERS, REPO

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

r = requests.get(f"https://api.github.com/repos/{REPO}/actions/runs", headers=HEADERS)
runs = r.json().get("workflow_runs", [])
if runs:
    latest = runs[0]
    run_id = latest["id"]
    r_jobs = requests.get(f"https://api.github.com/repos/{REPO}/actions/runs/{run_id}/jobs", headers=HEADERS)
    jobs = r_jobs.json().get("jobs", [])
    if jobs:
        job = jobs[0]
        print(f"Run #{latest['run_number']} ({latest['display_title']})")
        print(f"Status: {job.get('status')} | Conclusion: {job.get('conclusion')}")
        for s in job.get("steps", []):
            print(f"  • {s.get('name')}: {s.get('status')} ({s.get('conclusion')})")
        job_id = job["id"]
        r_log = requests.get(f"https://api.github.com/repos/{REPO}/actions/jobs/{job_id}/logs", headers=HEADERS)
        print("\n--- Recent Logs ---")
        for line in r_log.text.splitlines()[-35:]:
            print(line)
