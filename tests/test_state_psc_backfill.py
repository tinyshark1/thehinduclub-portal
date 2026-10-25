"""
Unit & Integration Test Suite for State PSC Backfill Engine (P3-3)
===================================================================
Tests:
1. Checkpoint state management: load, save, atomic update
2. Resumability: previously processed posts skipped in subsequent runs
3. Daily cost capping: halts execution when daily cap reached
4. Cost rollover: resets daily cost tracker when date changes
5. Batch processing: correct chunking and batch iteration
6. Claude AI parsing & deterministic syllabus mapping
7. Tag compilation: GS paper, Exam list (UPSC, UPPSC, BPSC, SSC), State PSC
8. Post meta updating: tags and state_psc_angle meta payloads
9. Health report logging: appends structured entry to scratch/health_report.json
10. Dry run mode: analyzes without making destructive remote mutations
"""

import os
import sys
import json
import unittest
from pathlib import Path
from unittest.mock import patch, MagicMock

# Add scripts directory to path
ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

from state_psc_backfill import (
    load_backfill_state,
    save_backfill_state,
    record_cost_usage,
    is_daily_cost_capped,
    log_to_health_report,
    analyze_batch_with_claude,
    _parse_ai_json,
    _generate_mock_claude_analysis,
    _generate_mock_editorial_posts,
    get_or_create_wp_tag,
    update_wp_post_tags_and_meta,
    run_state_psc_backfill,
    STATE_FILE,
    HEALTH_REPORT_FILE,
)


import tempfile

class TestStatePSCBackfill(unittest.TestCase):

    def setUp(self):
        self.temp_dir = tempfile.TemporaryDirectory()
        self.mock_scratch = Path(self.temp_dir.name)
        self.mock_state_file = self.mock_scratch / "state_psc_checkpoint.json"
        self.mock_health_file = self.mock_scratch / "health_report.json"
        self.mock_incidents_file = self.mock_scratch / "autonomous_incidents.json"

        self.patchers = [
            patch("state_psc_backfill.SCRATCH_DIR", self.mock_scratch),
            patch("state_psc_backfill.STATE_FILE", self.mock_state_file),
            patch("state_psc_backfill.HEALTH_REPORT_FILE", self.mock_health_file),
            patch("state_psc_backfill.INCIDENTS_FILE", self.mock_incidents_file),
            patch("state_psc_backfill.INCIDENTS_LOG_FILE", self.mock_incidents_file),
        ]
        for p in self.patchers:
            p.start()

    def tearDown(self):
        for p in reversed(self.patchers):
            p.stop()
        self.temp_dir.cleanup()

    def test_load_and_save_backfill_state(self):
        """Verify checkpoint initialization, atomic saving, and reloading."""
        state = load_backfill_state()
        self.assertIn("daily_cost_tracker", state)
        self.assertEqual(len(state.get("processed_posts", {})), 0)

        # Add a processed post
        state["processed_posts"]["101"] = {
            "id": 101,
            "title": "Federalism and Taxes",
            "gs_tag": "GS2",
            "exams": ["UPSC", "UPPSC", "BPSC"],
            "has_state_psc_angle": True,
            "state_psc_angle": "UPPSC Mains Paper 5: Federal devolution",
        }
        save_backfill_state(state)
        self.assertTrue(self.mock_state_file.exists())

        # Reload
        reloaded = load_backfill_state()
        self.assertIn("101", reloaded["processed_posts"])
        self.assertEqual(reloaded["processed_posts"]["101"]["gs_tag"], "GS2")

    def test_daily_cost_tracker_and_capping(self):
        """Verify token usage records cost and triggers daily cap when exceeded."""
        state = load_backfill_state()
        self.assertFalse(is_daily_cost_capped(state, max_daily_cost=1.00))

        # Record small usage
        record_cost_usage(state, input_tokens=1000, output_tokens=200)
        self.assertGreater(state["daily_cost_tracker"]["cost_usd"], 0.0)
        self.assertFalse(is_daily_cost_capped(state, max_daily_cost=1.00))

        # Record large usage exceeding $0.05 cap
        record_cost_usage(state, input_tokens=100_000, output_tokens=20_000)
        self.assertTrue(is_daily_cost_capped(state, max_daily_cost=0.05))

    def test_date_rollover_resets_daily_cost(self):
        """Verify daily cost tracker resets to 0.0 when date changes."""
        state = load_backfill_state()
        state["daily_cost_tracker"] = {
            "date": "2026-01-01",
            "cost_usd": 0.95,
            "input_tokens": 50000,
            "output_tokens": 10000,
            "requests_count": 5,
        }
        save_backfill_state(state)

        reloaded = load_backfill_state()
        # Today's date should reset the tracker
        self.assertEqual(reloaded["daily_cost_tracker"]["cost_usd"], 0.0)
        self.assertEqual(reloaded["daily_cost_tracker"]["requests_count"], 0)

    def test_claude_ai_json_parsing(self):
        """Verify robust parsing of raw JSON and markdown-fenced AI responses."""
        raw_json = '[{"id": 42, "gs_tag": "GS2", "exams": ["UPSC", "UPPSC"], "state_psc_angle": "Test Angle"}]'
        fenced_json = f"```json\n{raw_json}\n```"

        p1 = _parse_ai_json(raw_json)
        self.assertIsNotNone(p1)
        self.assertEqual(len(p1), 1)
        self.assertEqual(p1[0]["id"], 42)

        p2 = _parse_ai_json(fenced_json)
        self.assertIsNotNone(p2)
        self.assertEqual(p2[0]["gs_tag"], "GS2")

    def test_deterministic_mock_claude_classification(self):
        """Verify syllabus classification assigns appropriate GS paper and exams."""
        mock_posts = [
            {"id": 1, "title": {"rendered": "The Future of Fiscal Federalism & Tax Devolution"}},
            {"id": 2, "title": {"rendered": "Supreme Court on Bail Jurisprudence & Article 21"}},
            {"id": 3, "title": {"rendered": "River Water Disputes & Flood Mitigation Management"}},
            {"id": 4, "title": {"rendered": "Civil Servant Code of Ethics and Discretionary Probity"}},
        ]

        results = _generate_mock_claude_analysis(mock_posts)
        self.assertEqual(len(results), 4)

        # Fiscal -> GS3, UPPSC/BPSC
        self.assertIn("GS3", results[0]["gs_tag"])
        self.assertIn("UPPSC", results[0]["exams"])
        self.assertTrue(len(results[0]["state_psc_angle"]) > 0)

        # Court/Bail -> GS2, UPSC/UPPSC/BPSC/SSC
        self.assertEqual(results[1]["gs_tag"], "GS2")
        self.assertIn("SSC", results[1]["exams"])
        self.assertIn("BPSC", results[1]["exams"])

        # River/Flood -> GS3, UPPSC
        self.assertEqual(results[2]["gs_tag"], "GS3")
        self.assertIn("State PSC Geography", results[2]["state_psc_angle"])

        # Ethics -> GS4
        self.assertEqual(results[3]["gs_tag"], "GS4")

    def test_batch_processing_and_resumability(self):
        """Verify batching processes posts and subsequent run resumes seamlessly."""
        # Run 1: Limit to 10 posts with batch size 5
        res1 = run_state_psc_backfill(
            limit=10,
            batch_size=5,
            max_daily_cost=1.00,
            dry_run=False,
            mock_claude=True,
            mock_wp=True,
        )
        self.assertEqual(res1["status"], "PASS")
        self.assertEqual(res1["posts_processed"], 10)
        self.assertEqual(res1["posts_tagged"], 10)
        self.assertEqual(res1["remaining"], 0)

        # Verify state saved 10 posts
        state1 = load_backfill_state()
        self.assertEqual(len(state1["processed_posts"]), 10)

        # Run 2: Immediately running again without force finds 0 pending posts
        res2 = run_state_psc_backfill(
            limit=10,
            batch_size=5,
            max_daily_cost=1.00,
            dry_run=False,
            mock_claude=True,
            mock_wp=True,
        )
        self.assertEqual(res2["status"], "SUCCESS")
        self.assertEqual(res2["posts_processed"], 0)

    def test_dry_run_mode_does_not_save_checkpoint(self):
        """Verify dry-run processes posts and prints without saving to checkpoint."""
        res = run_state_psc_backfill(
            limit=5,
            batch_size=5,
            dry_run=True,
            mock_claude=True,
            mock_wp=True,
        )
        self.assertEqual(res["status"], "PASS")
        self.assertEqual(res["posts_processed"], 5)
        # Checkpoint must remain empty
        state = load_backfill_state()
        self.assertEqual(len(state.get("processed_posts", {})), 0)

    def test_skip_post_on_unusable_ai_output(self):
        """Verify posts are skipped when AI output is unusable (never writes fallback/guessed tags)."""
        bad_ai_output = [
            {"id": 1001, "gs_tag": "INVALID_TAG", "exams": ["UPSC"]},  # bad gs_tag
            {"id": 1002, "gs_tag": "GS2", "exams": "NOT_A_LIST"},      # bad exams
        ]
        with patch("state_psc_backfill.analyze_batch_with_claude", return_value=(bad_ai_output, 100, 50)):
            res = run_state_psc_backfill(
                limit=2,
                batch_size=2,
                dry_run=False,
                mock_wp=True,
            )
            # Both posts must be skipped
            self.assertEqual(res["posts_processed"], 0)
            self.assertEqual(res["posts_tagged"], 0)

    def test_cost_cap_halts_run_cleanly(self):
        """Verify run halts gracefully when daily cost cap is exceeded mid-cycle."""
        # Pre-seed state with cost near cap
        state = load_backfill_state()
        state["daily_cost_tracker"]["cost_usd"] = 0.999
        save_backfill_state(state)

        res = run_state_psc_backfill(
            limit=20,
            batch_size=5,
            max_daily_cost=0.01,  # Lower than pre-seeded cost
            dry_run=True,
            mock_claude=True,
            mock_wp=True,
        )
        self.assertEqual(res["status"], "CAPPED")
        self.assertEqual(res["posts_processed"], 0)

    def test_health_report_logging(self):
        """Verify backfill execution appends run details to health_report.json."""
        run_state_psc_backfill(
            limit=5,
            batch_size=5,
            max_daily_cost=1.00,
            dry_run=True,
            mock_claude=True,
            mock_wp=True,
        )
        self.assertTrue(self.mock_health_file.exists())

        with open(self.mock_health_file, "r", encoding="utf-8") as f:
            reports = json.load(f)
            self.assertIsInstance(reports, list)
            latest = reports[-1]
            self.assertEqual(latest["bot"], "state_psc_backfill")
            self.assertIn(latest["status"], ["PASS", "PARTIAL_CAPPED"])
            self.assertIn("daily_cost_usd", latest)
            self.assertIn("posts_tagged", latest)


if __name__ == "__main__":
    unittest.main()
