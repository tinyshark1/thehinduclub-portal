"""
Unit & Integration Test Suite for Operational Reports Generator (P3-4)
========================================================================
Tests:
1. Daily report generation and formatting
2. Weekly report generation and scorecard calculation
3. Latest mirror file creation (LATEST_DAILY.md & LATEST_WEEKLY.md)
4. Reports archive README.md indexing
5. Accurate telemetry aggregation for bot runs, incidents, and PRs
6. Graceful rendering for empty / zero-event reporting periods
"""

import os
import sys
import json
import unittest
import tempfile
from pathlib import Path
from datetime import datetime, timezone, timedelta
from unittest.mock import patch

# Add scripts directory to path
ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

from generate_reports import (
    build_daily_report_markdown,
    build_weekly_report_markdown,
    generate_reports,
    update_reports_index,
    write_report_file,
    format_bot_run_details,
    REPORTS_DIR,
    IST,
)


class TestGenerateReports(unittest.TestCase):

    def setUp(self):
        self.temp_dir = tempfile.TemporaryDirectory()
        self.mock_reports_dir = Path(self.temp_dir.name)
        self.patcher = patch("generate_reports.REPORTS_DIR", self.mock_reports_dir)
        self.patcher.start()

    def tearDown(self):
        self.patcher.stop()
        self.temp_dir.cleanup()

    def test_build_daily_report_markdown(self):
        """Verify daily report contains executive summary, posts, runs, incidents, and PRs."""
        today = datetime.now(IST)
        mock_posts = [{
            "id": 101,
            "title": {"rendered": "Bail Jurisprudence Under Article 21"},
            "status": "publish",
            "link": "https://thehindu.club/post-101",
            "meta": {"state_psc_angle": "UPPSC Paper 5 Relevance"},
        }]
        mock_runs = [{
            "timestamp": today.isoformat(),
            "bot": "editorial_scanner",
            "status": "PASS",
            "attempt": 1,
            "headlines_analyzed": 6,
        }]
        mock_incidents = [{
            "timestamp": today.isoformat(),
            "component": "editorial_scanner",
            "attempt": 2,
            "error": "Sample transient timeout",
        }]
        mock_prs = [{
            "number": 42,
            "title": "feat: test pull request",
            "headRefName": "test-branch",
            "author": {"login": "rajkverma"},
            "createdAt": "2026-10-25T01:00:00Z",
            "url": "https://github.com/tinyshark1/thehinduclub-portal/pull/42",
        }]

        md = build_daily_report_markdown(
            report_date=today,
            posts=mock_posts,
            bot_runs=mock_runs,
            gh_runs=[],
            incidents=mock_incidents,
            prs=mock_prs,
        )

        self.assertIn("Daily Operations Report", md)
        self.assertIn("Bail Jurisprudence Under Article 21", md)
        self.assertIn("editorial_scanner", md)
        self.assertIn("Sample transient timeout", md)
        self.assertIn("#42", md)
        self.assertIn("UPPSC Paper 5 Relevance", md)

    def test_build_weekly_report_markdown(self):
        """Verify weekly report calculates scorecard, pass rates, and PR queue."""
        now = datetime.now(IST)
        week_start = now - timedelta(days=7)
        mock_runs = [
            {"status": "PASS", "bot": "editorial_scanner", "timestamp": now.isoformat()},
            {"status": "PASS", "bot": "state_psc_backfill", "timestamp": now.isoformat()},
            {"status": "FAIL", "bot": "editorial_scanner", "timestamp": now.isoformat()},
        ]

        md = build_weekly_report_markdown(
            week_start=week_start,
            week_end=now,
            posts=[],
            bot_runs=mock_runs,
            incidents=[],
            prs=[],
        )

        self.assertIn("Weekly Operations Summary", md)
        self.assertIn("Weekly Performance Scorecard", md)
        self.assertIn("66.7% pass rate", md)
        self.assertIn("All pull requests merged or closed", md)

    def test_generate_reports_end_to_end(self):
        """Verify generate_reports produces physical files and mirrors to LATEST."""
        results = generate_reports(report_type="both", mock=True)

        self.assertIn("daily", results)
        self.assertIn("weekly", results)

        daily_path = Path(results["daily"])
        weekly_path = Path(results["weekly"])
        latest_daily = self.mock_reports_dir / "LATEST_DAILY.md"
        latest_weekly = self.mock_reports_dir / "LATEST_WEEKLY.md"
        index_file = self.mock_reports_dir / "README.md"

        self.assertTrue(daily_path.exists())
        self.assertTrue(weekly_path.exists())
        self.assertTrue(latest_daily.exists())
        self.assertTrue(latest_weekly.exists())
        self.assertTrue(index_file.exists())

        # Check content in LATEST mirrors
        with open(latest_daily, "r", encoding="utf-8") as f:
            daily_content = f.read()
            self.assertIn("Daily Operations Report", daily_content)

        with open(latest_weekly, "r", encoding="utf-8") as f:
            weekly_content = f.read()
            self.assertIn("Weekly Operations Summary", weekly_content)

        with open(index_file, "r", encoding="utf-8") as f:
            index_content = f.read()
            self.assertIn("Operational Reports Hub", index_content)

    def test_format_bot_run_details_real_counts_and_na(self):
        """E24-4: Verify format_bot_run_details reports real item counts or 'n/a', not 'Headlines: 0'."""
        # 1. Error takes precedence
        self.assertEqual(format_bot_run_details({"error": "Timeout occurred"}), "Timeout occurred")
        # 2. Note takes precedence
        self.assertEqual(format_bot_run_details({"note": "DAILY_COST_CAP_REACHED"}), "DAILY_COST_CAP_REACHED")
        # 3. Explicit headlines_analyzed
        self.assertEqual(format_bot_run_details({"headlines_analyzed": 12}), "Headlines: 12")
        self.assertEqual(format_bot_run_details({"headlines_analyzed": 0}), "Headlines: 0")
        # 4. Other real item counts
        self.assertEqual(format_bot_run_details({"posts_processed": 5}), "Posts Processed: 5")
        self.assertEqual(format_bot_run_details({"questions_count": 10}), "Questions Count: 10")
        self.assertEqual(format_bot_run_details({"items_count": 8}), "Items Count: 8")
        # 5. Bot without any count reports 'n/a', never 'Headlines: 0'
        self.assertEqual(format_bot_run_details({"bot": "daily_quiz", "status": "PASS"}), "n/a")
        self.assertEqual(format_bot_run_details({}), "n/a")


if __name__ == "__main__":
    unittest.main()
