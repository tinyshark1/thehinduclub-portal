"""
Pytest configuration & fixtures for The Hindu Club portal tests.
================================================================
Guarantees that test runs never touch tracked files in scratch/ or docs/reports/.
"""

import sys
from pathlib import Path
import pytest

ROOT_DIR = Path(__file__).resolve().parent.parent
if str(ROOT_DIR) not in sys.path:
    sys.path.insert(0, str(ROOT_DIR))
if str(ROOT_DIR / "scripts") not in sys.path:
    sys.path.insert(0, str(ROOT_DIR / "scripts"))


@pytest.fixture(autouse=True)
def isolate_scratch_and_reports(tmp_path, monkeypatch):
    """
    Automatically redirect all scratch files and reports directory to tmp_path
    for every test executed via pytest.
    """
    fake_scratch = tmp_path / "scratch"
    fake_scratch.mkdir(parents=True, exist_ok=True)
    fake_reports = tmp_path / "reports"
    fake_reports.mkdir(parents=True, exist_ok=True)

    # Patch scripts.ai_client and ai_client
    for prefix in ("scripts.ai_client", "ai_client"):
        monkeypatch.setattr(f"{prefix}.SCRATCH_DIR", fake_scratch, raising=False)
        monkeypatch.setattr(f"{prefix}.INCIDENTS_FILE", fake_scratch / "autonomous_incidents.json", raising=False)
        monkeypatch.setattr(f"{prefix}.HEALTH_REPORT_FILE", fake_scratch / "health_report.json", raising=False)
        monkeypatch.setattr(f"{prefix}.BUDGET_TRACKER_FILE", fake_scratch / "ai_daily_budget_tracker.json", raising=False)

    # Patch scripts.schedule_day and schedule_day
    for prefix in ("scripts.schedule_day", "schedule_day"):
        monkeypatch.setattr(f"{prefix}.SCRATCH_DIR", fake_scratch, raising=False)
        monkeypatch.setattr(f"{prefix}.SCHEDULE_REPORT_FILE", fake_scratch / "schedule_dry_run_report.md", raising=False)

    # Patch scripts.editorial_scanner and editorial_scanner
    for prefix in ("scripts.editorial_scanner", "editorial_scanner"):
        monkeypatch.setattr(f"{prefix}.SCRATCH_DIR", fake_scratch, raising=False)
        monkeypatch.setattr(f"{prefix}.HEALTH_REPORT_FILE", fake_scratch / "health_report.json", raising=False)
        monkeypatch.setattr(f"{prefix}.INCIDENTS_FILE", fake_scratch / "autonomous_incidents.json", raising=False)
        monkeypatch.setattr(f"{prefix}.KILL_SWITCH_FILE", fake_scratch / "kill_switch.txt", raising=False)

    # Patch scripts.state_psc_backfill and state_psc_backfill
    for prefix in ("scripts.state_psc_backfill", "state_psc_backfill"):
        monkeypatch.setattr(f"{prefix}.SCRATCH_DIR", fake_scratch, raising=False)
        monkeypatch.setattr(f"{prefix}.STATE_FILE", fake_scratch / "state_psc_checkpoint.json", raising=False)
        monkeypatch.setattr(f"{prefix}.HEALTH_REPORT_FILE", fake_scratch / "health_report.json", raising=False)
        monkeypatch.setattr(f"{prefix}.INCIDENTS_FILE", fake_scratch / "autonomous_incidents.json", raising=False)
        monkeypatch.setattr(f"{prefix}.INCIDENTS_LOG_FILE", fake_scratch / "autonomous_incidents.json", raising=False)

    # Patch generate_reports
    for prefix in ("scripts.generate_reports", "generate_reports"):
        monkeypatch.setattr(f"{prefix}.REPORTS_DIR", fake_reports, raising=False)
        monkeypatch.setattr(f"{prefix}.SCRATCH_DIR", fake_scratch, raising=False)
        monkeypatch.setattr(f"{prefix}.HEALTH_REPORT_FILE", fake_scratch / "health_report.json", raising=False)
        monkeypatch.setattr(f"{prefix}.INCIDENTS_FILE", fake_scratch / "autonomous_incidents.json", raising=False)

