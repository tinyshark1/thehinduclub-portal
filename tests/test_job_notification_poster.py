"""
The Hindu Club — Job Notification Poster & Cleanup Test Suite (Source of Truth Engine)
======================================================================================
Tests:
1. Missing date skips the item.
2. Missing or unverified source skips the item.
3. Extra date in model output drops the item (Anti-Hallucination Guardrail).
4. Extra number/vacancies in model output drops the item.
5. Matching dates and numbers pass anti-hallucination validation.
6. "LIVE" status marked only if today is between start and last date.
7. Fewer than 3 verified items exits 0 without posting.
8. Secrets never appear in logs or error messages.
9. draft_fake_job_posts.py defaults to dry-run (prints status, never writes).
10. draft_fake_job_posts.py --apply updates status to draft only and writes JSON log.
"""

import os
import sys
import json
import unittest
from datetime import date, datetime, timedelta
from unittest.mock import patch, MagicMock

# UTF-8 stdout/stderr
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

# Add scripts directory to sys.path
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "..")))
sys.path.insert(0, os.path.abspath(os.path.join(os.path.dirname(__file__), "../scripts")))

from scripts.job_notification_poster import (
    is_allowed_official_source,
    parse_date_string,
    is_live_status,
    verify_anti_hallucination,
    collect_verified_job_notifications,
    generate_job_notifications,
    OFFICIAL_SOURCE_ALLOWLIST,
)
from scripts.draft_fake_job_posts import (
    parse_target_ids,
    fetch_post_details,
    draft_post,
    run_cleanup,
    DEFAULT_TARGET_IDS,
)
from scripts.ai_client import sanitize_error_message


class TestJobNotificationSourceTruth(unittest.TestCase):
    """Test suite for Official Job Notification Source-of-Truth Engine."""

    def setUp(self):
        self.orig_env = os.environ.copy()
        os.environ["WP_URL"] = "https://thehindu.club"
        os.environ["WP_USERNAME"] = "editor"
        os.environ["WP_APP_PASSWORD"] = "test-secret-password-12345"

    def tearDown(self):
        os.environ.clear()
        os.environ.update(self.orig_env)

    def test_official_source_allowlist(self):
        """Verify only allowed government domains are permitted."""
        allowed = [
            "https://ssc.gov.in/notices/123",
            "https://www.ibps.in/crp-po",
            "https://upsc.gov.in/examinations/notifications",
            "https://sbi.co.in/web/careers/current-openings",
            "https://bpsc.bih.nic.in/notices",
            "https://uppsc.up.nic.in/Open_PDF.aspx?id=1",
            "https://www.drdo.gov.in/careers",
            "https://www.joinindiannavy.gov.in/en/event/officers",
            "https://ctet.nic.in/public-notice",
            "https://rrbcdg.gov.in/notice.php",
            "https://rrbapply.gov.in",
        ]
        for url in allowed:
            self.assertTrue(is_allowed_official_source(url), f"Expected {url} to be allowed")

        disallowed = [
            "https://sarkariresult.com/latest-jobs",
            "https://freejobalert.com/police-jobs",
            "https://fakejobs.org/notice",
            "https://random-blog.com/ssc-vacancies",
            "",
            None,
        ]
        for url in disallowed:
            self.assertFalse(is_allowed_official_source(url), f"Expected {url} to be disallowed")

    def test_missing_date_skips_item(self):
        """Rule 2: Missing last date skips the item."""
        mock_candidates = [
            # Item 1: Valid date
            {
                "name": "UPPSC Medical Health Officer Advt D-6",
                "organization": "UPPSC",
                "vacancies": "45",
                "start_date": "See official notification",
                "last_date": "31-12-2026",
                "source_url": "https://uppsc.up.nic.in/notice",
            },
            # Item 2: Missing last date -> MUST BE SKIPPED
            {
                "name": "Hypothetical Vacancy Without Deadline",
                "organization": "UPSC",
                "vacancies": "100",
                "start_date": "See official notification",
                "last_date": "See official notification",  # Missing date!
                "source_url": "https://upsc.gov.in/notice",
            },
            # Item 3: Empty last date -> MUST BE SKIPPED
            {
                "name": "Another Notice Without Date",
                "organization": "CTET",
                "vacancies": "See official notification",
                "start_date": "See official notification",
                "last_date": "",  # Empty date!
                "source_url": "https://ctet.nic.in/notice",
            },
        ]

        with patch("scripts.job_notification_poster.scrape_uppsc_notices", return_value=[mock_candidates[0]]), \
             patch("scripts.job_notification_poster.scrape_upsc_notices", return_value=[mock_candidates[1]]), \
             patch("scripts.job_notification_poster.scrape_ctet_notices", return_value=[mock_candidates[2]]), \
             patch("scripts.job_notification_poster.scrape_navy_notices", return_value=[]):
            verified = collect_verified_job_notifications()
            self.assertEqual(len(verified), 1)
            self.assertEqual(verified[0]["name"], "UPPSC Medical Health Officer Advt D-6")

    def test_extra_date_in_model_output_drops_item(self):
        """Rule 3: Extra date in model output drops the item."""
        scraped_text = (
            "NOTICE REGARDING ADVT. NO. D-6/E-1/2025, MEDICAL HEALTH. "
            "Total vacancies: 45 posts. Last date for online application: 31 Dec 2026."
        )

        # Output with hallucinated date (15 Jan 2027) not in scraped text
        hallucinated_model_output = (
            "UPPSC Medical Health Officers. Total 45 vacancies announced. "
            "Application deadline extended to 15 Jan 2027. Apply online."
        )

        passed = verify_anti_hallucination(scraped_text, hallucinated_model_output)
        self.assertFalse(passed, "Anti-hallucination check must fail and drop item with extra date.")

    def test_extra_number_in_model_output_drops_item(self):
        """Rule 3: Extra number / vacancy count in model output drops the item."""
        scraped_text = (
            "NOTICE REGARDING ADVT. NO. D-6/E-1/2025, MEDICAL HEALTH. "
            "Total vacancies: 45 posts. Last date: 31 Dec 2026."
        )

        # Output with hallucinated vacancy number (1500 instead of 45)
        hallucinated_model_output = (
            "UPPSC Medical Health Officers. Massive recruitment of 1500 vacancies announced. "
            "Last date to apply is 31 Dec 2026."
        )

        passed = verify_anti_hallucination(scraped_text, hallucinated_model_output)
        self.assertFalse(passed, "Anti-hallucination check must fail and drop item with hallucinated number.")

    def test_valid_scraped_numbers_and_dates_pass(self):
        """Rule 3: Verifies factual output containing only scraped numbers and dates passes."""
        scraped_text = (
            "UPPSC Advt D-6/E-1/2025: 45 Medical Officer posts. "
            "Application window active. Last date: 31-12-2026."
        )
        truthful_output = (
            "UPPSC Medical Officer Recruitment (Advt D-6/E-1/2025). "
            "45 posts notified. Last date is 31-12-2026."
        )
        passed = verify_anti_hallucination(scraped_text, truthful_output)
        self.assertTrue(passed)

    def test_is_live_status_logic(self):
        """Rule 4: Mark LIVE only if today is strictly between start and last date."""
        today = date(2026, 10, 25)

        # Currently active window: 01 Oct 2026 to 15 Nov 2026
        self.assertTrue(is_live_status(date(2026, 10, 1), date(2026, 11, 15), today))

        # Closed window: 01 Aug 2026 to 10 Sep 2026
        self.assertFalse(is_live_status(date(2026, 8, 1), date(2026, 9, 10), today))

        # Upcoming window: 01 Dec 2026 to 31 Dec 2026
        self.assertFalse(is_live_status(date(2026, 12, 1), date(2026, 12, 31), today))

        # Missing start date -> cannot verify between start and last -> not LIVE
        self.assertFalse(is_live_status(None, date(2026, 11, 15), today))

    def test_fewer_than_three_verified_items_exits_zero(self):
        """Rule 6: Fewer than 3 verified items means no post (exit 0, log why)."""
        mock_candidates = [
            {
                "name": "Single Verified Post",
                "organization": "UPPSC",
                "vacancies": "10",
                "start_date": "See official notification",
                "last_date": "30-11-2026",
                "source_url": "https://uppsc.up.nic.in/notice",
            }
        ]

        with patch("scripts.job_notification_poster.collect_verified_job_notifications", return_value=mock_candidates), \
             patch("scripts.job_notification_poster.log_incident") as mock_incident:
            with self.assertRaises(SystemExit) as ctx:
                generate_job_notifications()
            # Exit code must be 0
            self.assertEqual(ctx.exception.code, 0)
            mock_incident.assert_called_once()
            self.assertIn("Fewer than 3 verified", mock_incident.call_args[0][1])

    def test_secrets_never_appear_in_logs(self):
        """Rule 9: Secrets and credentials never appear in incident or telemetry logs."""
        raw_error = (
            "Failed connecting to https://thehindu.club/wp-json/wp/v2/posts?key=AIzaSyDummyGeminiKey "
            "with password test-secret-password-12345 and user_id=user_3KYuEQ9awo3CLka8ZssaRZZPWdY"
        )
        cleaned = sanitize_error_message(raw_error)

        self.assertNotIn("test-secret-password-12345", cleaned)
        self.assertNotIn("AIzaSyDummyGeminiKey", cleaned)
        self.assertNotIn("user_3KYuEQ9awo3CLka8ZssaRZZPWdY", cleaned)
        self.assertNotIn("https://thehindu.club", cleaned)
        self.assertIn("[REDACTED_SECRET]", cleaned)
        self.assertIn("[URL]", cleaned)

    def test_cleanup_fake_job_posts_dry_run_default(self):
        """Part A: Verify cleanup script runs in dry-run mode by default and does not POST."""
        mock_post_data = {
            "id": 17,
            "title": {"rendered": "Fake SSC CGL 2026 50,000 Vacancies"},
            "status": "publish",
        }

        with patch("scripts.draft_fake_job_posts.fetch_post_details", return_value=mock_post_data), \
             patch("scripts.draft_fake_job_posts.draft_post") as mock_draft:
            # Run in default dry-run mode (is_apply=False)
            logs = run_cleanup([17], is_apply=False)

            self.assertEqual(len(logs), 1)
            self.assertEqual(logs[0]["id"], 17)
            self.assertEqual(logs[0]["old_status"], "publish")
            self.assertEqual(logs[0]["action"], "would set to draft")
            self.assertFalse(logs[0]["applied"])
            # Must NOT call draft_post
            mock_draft.assert_not_called()

    def test_cleanup_fake_job_posts_apply_writes_draft_status(self):
        """Part A: Verify cleanup script with is_apply=True sends POST status=draft."""
        mock_post_data = {
            "id": 25,
            "title": {"rendered": "Fake SBI PO 10,000 Vacancies Announced"},
            "status": "publish",
        }

        with patch("scripts.draft_fake_job_posts.fetch_post_details", return_value=mock_post_data), \
             patch("scripts.draft_fake_job_posts.draft_post", return_value=True) as mock_draft:
            logs = run_cleanup([25], is_apply=True)

            self.assertEqual(len(logs), 1)
            self.assertEqual(logs[0]["id"], 25)
            self.assertEqual(logs[0]["old_status"], "publish")
            self.assertEqual(logs[0]["new_status"], "draft")
            self.assertTrue(logs[0]["applied"])
            # Must call draft_post
            mock_draft.assert_called_once()
            call_args = mock_draft.call_args[0]
            self.assertEqual(call_args[0], "https://thehindu.club")
            self.assertEqual(call_args[1], 25)
            self.assertIn("Authorization", call_args[2])


if __name__ == "__main__":
    unittest.main()
