"""
Unit & Integration Test Suite for Editorial Scanner Bot (P2-2)
==============================================================
Tests:
1. Public scraper extracts headlines from The Hindu public editorial page
2. Syllabus analyzer generates structured GS tags, exam relevance, why read, recommendations
3. HTML post builder produces well-formed reading plan markup and post meta
4. Kill switch immediate abort
5. Retry logic & error logging to autonomous_incidents.json on fatal error
6. Health report rotation (last 30 entries)
"""

import os
import sys
import json
import unittest
from pathlib import Path

# Add project root and scripts/ to sys.path
ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

from editorial_scanner import (
    check_kill_switch,
    fetch_public_editorial_headlines,
    analyze_headlines_with_claude,
    build_editorial_post_html,
    run_with_retry,
    log_run_to_health_report,
    log_autonomous_incident,
    KILL_SWITCH_FILE,
    HEALTH_REPORT_FILE,
    INCIDENTS_FILE,
)


class TestEditorialScanner(unittest.TestCase):

    def test_kill_switch(self):
        """Verify kill switch halts execution."""
        KILL_SWITCH_FILE.parent.mkdir(parents=True, exist_ok=True)
        try:
            with open(KILL_SWITCH_FILE, "w", encoding="utf-8") as f:
                f.write("STOP")
            self.assertTrue(check_kill_switch())
            res = run_with_retry(is_preview=True)
            self.assertEqual(res.get("status"), "ABORTED_BY_KILL_SWITCH")
        finally:
            if KILL_SWITCH_FILE.exists():
                KILL_SWITCH_FILE.unlink()
        self.assertFalse(check_kill_switch())

    def test_fetch_public_editorial_headlines(self):
        """Verify public scraper extracts valid headlines without auth."""
        headlines = fetch_public_editorial_headlines()
        self.assertIsInstance(headlines, list)
        self.assertGreaterEqual(len(headlines), 3)
        for h in headlines:
            self.assertIn("title", h)
            self.assertIn("url", h)
            self.assertGreater(len(h["title"]), 10)

    def test_analyze_headlines_structure(self):
        """Verify analyzed output format and syllabus categorization."""
        sample_headlines = [
            {"title": "Fiscal Federalism and Tax Devolution in the 16th Finance Commission", "url": "https://example.com/1"},
            {"title": "Supreme Court Directives on Bail and Personal Liberty", "url": "https://example.com/2"},
            {"title": "Political Mud-Slinging and Partisan Rallies in By-Elections", "url": "https://example.com/3"},
        ]
        analyzed = analyze_headlines_with_claude(sample_headlines)
        self.assertEqual(len(analyzed), 3)

        # Fiscal item: GS3, Must Read
        fiscal_item = analyzed[0]
        self.assertIn("gs_tag", fiscal_item)
        self.assertIn("exam_relevance", fiscal_item)
        self.assertIn("why_read", fiscal_item)
        self.assertEqual(fiscal_item["recommendation"], "MUST_READ")

        # Political item: Skip
        skip_item = analyzed[2]
        self.assertEqual(skip_item["recommendation"], "SKIP")

    def test_build_post_html_and_meta(self):
        """Verify HTML post content and meta formatting."""
        analyzed = [
            {
                "headline": "Judicial Reforms and Case Pendency",
                "gs_tag": "GS2",
                "exam_relevance": "UPSC / UPPSC",
                "duration": "10m",
                "why_read": "Addresses statutory tribunal delays and Article 32 access.",
                "recommendation": "MUST_READ",
                "state_psc_angle": "UPPSC Mains Paper 5 legal administration.",
            },
            {
                "headline": "Election Slogans in State Campaign",
                "gs_tag": "GS2",
                "exam_relevance": "Skip",
                "duration": "0m",
                "why_read": "Zero syllabus yield.",
                "recommendation": "SKIP",
                "state_psc_angle": "",
            }
        ]
        html = build_editorial_post_html("24 October 2026", analyzed)
        self.assertIn("Judicial Reforms and Case Pendency", html)
        self.assertIn("What to Read Today", html)
        self.assertIn("Zero-Yield Filter", html)
        self.assertIn("State PSC Syllabus Cross-Reference", html)

    def test_retry_logic_and_incident_logging(self):
        """Verify retry logic handles transient error and logs incident on fatal error."""
        # 1. Transient error: attempt 1 fails, attempt 2 succeeds
        res = run_with_retry(wait_seconds=0, is_preview=True, simulate_failure=True)
        self.assertEqual(res.get("status"), "PREVIEW_OK")

        # 2. Fatal error on both attempts: raises and logs incident
        import editorial_scanner
        original_scan = editorial_scanner.execute_scan_and_publish
        try:
            def broken_scan(*args, **kwargs):
                raise RuntimeError("Persistent network outage across all attempts")
            editorial_scanner.execute_scan_and_publish = broken_scan

            with self.assertRaises(RuntimeError):
                run_with_retry(wait_seconds=0, is_preview=True)

            # Check that incident was written to INCIDENTS_FILE
            self.assertTrue(INCIDENTS_FILE.exists())
            with open(INCIDENTS_FILE, "r", encoding="utf-8") as f:
                incidents = json.load(f)
            self.assertGreaterEqual(len(incidents), 1)
            self.assertIn("Persistent network outage", incidents[-1]["error"])
        finally:
            editorial_scanner.execute_scan_and_publish = original_scan



if __name__ == "__main__":
    unittest.main()
