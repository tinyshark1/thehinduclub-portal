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


import tempfile
from pathlib import Path


class TestJobNotificationSourceTruth(unittest.TestCase):
    """Test suite for Official Job Notification Source-of-Truth Engine."""

    def setUp(self):
        self.orig_env = os.environ.copy()
        os.environ["WP_URL"] = "https://thehindu.club"
        os.environ["WP_USERNAME"] = "editor"
        os.environ["WP_APP_PASSWORD"] = "test-secret-password-12345"

        self.temp_dir = tempfile.TemporaryDirectory()
        self.mock_scratch = Path(self.temp_dir.name)
        self.patchers = [
            patch("scripts.draft_fake_job_posts.SCRATCH_DIR", self.mock_scratch),
            patch("scripts.draft_fake_job_posts.DRAFT_LOG_FILE", self.mock_scratch / "drafted_fake_jobs_log.json"),
            patch("scripts.job_notification_poster.log_incident"),
        ]
        for p in self.patchers:
            p.start()

    def tearDown(self):
        for p in reversed(self.patchers):
            p.stop()
        self.temp_dir.cleanup()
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

    def test_what_to_read_sanitizes_links_and_filters_unfetched_titles(self):
        """Rule a: Remove any link not in fetched links, and any table row not in fetched titles."""
        from scripts.what_to_read_poster import sanitize_and_filter_generated_content
        fetched = [
            {"title": "Fiscal Federalism in India", "link": "https://thehindu.com/opinion/fiscal", "paper": "The Hindu"},
            {"title": "Inflation Second Round Effects", "link": "https://indianexpress.com/article/inflation", "paper": "The Indian Express"},
            {"title": "Forex Rules and Remittances", "link": "https://indianexpress.com/article/forex", "paper": "The Indian Express"},
        ]
        raw_html = """
        <table>
            <tr><th>Paper</th><th>Title</th><th>Notes</th></tr>
            <tr><td>The Hindu</td><td><a href="https://thehindu.com/opinion/fiscal">Fiscal Federalism in India</a></td><td>Devolution</td></tr>
            <tr><td>The Indian Express</td><td><a href="https://unverified-hallucinated-site.com/fake">Inflation Second Round Effects</a></td><td>Core CPI</td></tr>
            <tr><td>Fake Paper</td><td><a href="https://random-link.com">Invented Title Not In Feed</a></td><td>Skip</td></tr>
        </table>
        """
        cleaned, surviving_count = sanitize_and_filter_generated_content(raw_html, fetched)
        # Surviving count must be 2 (the two matching rows)
        self.assertEqual(surviving_count, 2)
        # Hallucinated link must have been unwrapped
        self.assertNotIn("https://unverified-hallucinated-site.com/fake", cleaned)
        # The row with invented title must be completely removed
        self.assertNotIn("Invented Title Not In Feed", cleaned)
        self.assertNotIn("Fake Paper", cleaned)
        # The valid fetched title and valid link must remain
        self.assertIn("https://thehindu.com/opinion/fiscal", cleaned)
        self.assertIn("Fiscal Federalism in India", cleaned)

    def test_what_to_read_strict_domain_check(self):
        """Verify only true internal domains/relpaths are kept, and spoofed path domains are unwrapped."""
        from scripts.what_to_read_poster import sanitize_and_filter_generated_content
        fetched = [
            {"title": "Fiscal Federalism in India", "link": "https://thehindu.com/opinion/fiscal", "paper": "The Hindu"},
        ]
        raw_html = """
        <table>
            <tr><th>Paper</th><th>Title</th><th>Links</th></tr>
            <tr>
                <td>The Hindu</td>
                <td>Fiscal Federalism in India</td>
                <td>
                    <a href="https://www.thehindu.club/tools/">Legit Internal</a>
                    <a href="/photo-resizer/">Relative Internal</a>
                    <a href="https://evil-spoof.com/thehindu.club">Spoofed Path Domain</a>
                    <a href="https://phishing.site?ref=thehindu.club">Spoofed Query Domain</a>
                </td>
            </tr>
        </table>
        """
        cleaned, count = sanitize_and_filter_generated_content(raw_html, fetched)
        self.assertEqual(count, 1)
        self.assertIn('href="https://www.thehindu.club/tools/"', cleaned)
        self.assertIn('href="/photo-resizer/"', cleaned)
        self.assertNotIn('href="https://evil-spoof.com/thehindu.club"', cleaned)
        self.assertNotIn('href="https://phishing.site?ref=thehindu.club"', cleaned)

    def test_what_to_read_tightened_title_match_rejects_loose_overlap(self):
        """Verify rows sharing only common noise words do not match."""
        from scripts.what_to_read_poster import sanitize_and_filter_generated_content
        fetched = [
            {"title": "Constitutional Bench Verdict on Electoral Bonds", "link": "https://thehindu.com/bonds", "paper": "The Hindu"},
        ]
        raw_html = """
        <table>
            <tr><th>Paper</th><th>Title</th></tr>
            <tr><td>The Hindu</td><td>Today More Opinion News on Municipal Roads</td></tr>
        </table>
        """
        cleaned, count = sanitize_and_filter_generated_content(raw_html, fetched)
        self.assertEqual(count, 0)
        self.assertNotIn("Municipal Roads", cleaned)

    def test_what_to_read_meta_returns_empty_list_on_parse_failure(self):
        """Rule b: Delete hardcoded fallback read_items. On parse failure, meta gets empty lists."""
        from scripts.what_to_read_poster import extract_reading_plan_meta
        meta = extract_reading_plan_meta("<div>Invalid HTML without tables or lists</div>")
        self.assertEqual(json.loads(meta["thc_read_items"]), [])
        self.assertEqual(json.loads(meta["thc_skip_items"]), [])

    def test_job_notification_notice_date_vs_last_date(self):
        """Rule c: set last_date only when date is next to 'last date', 'closing date' or 'upto'."""
        from scripts.job_notification_poster import extract_last_date_from_text
        # Text without last date indicator
        self.assertIsNone(extract_last_date_from_text("31 Dec2026NOTICE REGARDING ADVT. NO. D-6/E-1/2025"))
        # Text with last date indicator
        res = extract_last_date_from_text("Application window closing date: 15-11-2026")
        self.assertIsNotNone(res)
        self.assertEqual(res[1], date(2026, 11, 15))

        res_upto = extract_last_date_from_text("Extended upto 29-Jun-26 for entries")
        self.assertIsNotNone(res_upto)
        self.assertEqual(res_upto[1], date(2026, 6, 29))

    def test_job_notification_drops_past_last_dates(self):
        """Rule d: Drop items whose last date has passed before the 3-item check."""
        today = date.today()
        yesterday = today - timedelta(days=2)
        tomorrow = today + timedelta(days=10)

        candidates = [
            {
                "name": "Expired Job Notification",
                "organization": "UPSC",
                "source_url": "https://upsc.gov.in/notice1",
                "last_date": yesterday.strftime("%d-%m-%Y"),
                "last_date_obj": yesterday,
            },
            {
                "name": "Active Job Notification",
                "organization": "UPSC",
                "source_url": "https://upsc.gov.in/notice2",
                "last_date": tomorrow.strftime("%d-%m-%Y"),
                "last_date_obj": tomorrow,
            }
        ]
        with patch("scripts.job_notification_poster.scrape_uppsc_notices", return_value=[]), \
             patch("scripts.job_notification_poster.scrape_ctet_notices", return_value=[]), \
             patch("scripts.job_notification_poster.scrape_navy_notices", return_value=[]), \
             patch("scripts.job_notification_poster.scrape_upsc_notices", return_value=candidates):
            verified = collect_verified_job_notifications()
            # Only the active future date item should survive
            self.assertEqual(len(verified), 1)
            self.assertEqual(verified[0]["name"], "Active Job Notification")

    def test_cleanup_script_invalid_ids_exits_1(self):
        """Rule h: parse_target_ids with non-matching characters exits 1."""
        with self.assertRaises(SystemExit) as cm:
            parse_target_ids(["17", "invalid_id_token", "25"])
        self.assertEqual(cm.exception.code, 1)

        with self.assertRaises(SystemExit) as cm:
            parse_target_ids(["17,abc,25"])
        self.assertEqual(cm.exception.code, 1)

    def test_cleanup_script_apply_failure_exits_1(self):
        """Rule h: exit 1 if any apply fails."""
        from scripts.draft_fake_job_posts import main as cleanup_main
        test_args = ["draft_fake_job_posts.py", "--apply", "--ids", "42"]
        mock_post_data = {
            "id": 42,
            "title": {"rendered": "Failed Post"},
            "status": "publish",
        }
        with patch.object(sys, "argv", test_args), \
             patch("scripts.draft_fake_job_posts.fetch_post_details", return_value=mock_post_data), \
             patch("scripts.draft_fake_job_posts.draft_post", return_value=False), \
             self.assertRaises(SystemExit) as cm:
            cleanup_main()
        self.assertEqual(cm.exception.code, 1)

    def test_what_to_read_fewer_than_3_fetched_exits_0(self):
        """Rule a: Fewer than 3 fetched items means no post, exit 0, log why."""
        from scripts.what_to_read_poster import generate_what_to_read
        with patch("scripts.what_to_read_poster.fetch_indian_express_articles", return_value=[{"title": "IE 1", "link": "https://ie.com/1", "paper": "IE", "section": "Ed", "lead_text": ""}]), \
             patch("scripts.what_to_read_poster.fetch_the_hindu_articles", return_value=[]), \
             patch("scripts.what_to_read_poster.find_today_epaper_pdf", return_value=None), \
             self.assertRaises(SystemExit) as cm:
            generate_what_to_read()
        self.assertEqual(cm.exception.code, 0)

    def test_what_to_read_surviving_fewer_than_3_exits_0(self):
        """Rule a: Fewer than 3 fetched items surviving after generation means no post, exit 0, log why."""
        from scripts.what_to_read_poster import generate_what_to_read
        sample_fetched = [
            {"title": "Valid Headline 1", "link": "https://thehindu.com/1", "paper": "The Hindu", "section": "Ed", "lead_text": ""},
            {"title": "Valid Headline 2", "link": "https://thehindu.com/2", "paper": "The Hindu", "section": "Ed", "lead_text": ""},
            {"title": "Valid Headline 3", "link": "https://indianexpress.com/3", "paper": "The Indian Express", "section": "Exp", "lead_text": ""},
        ]
        hallucinated_ai_response = """
        <table>
            <tr><th>Paper</th><th>Title</th><th>Notes</th></tr>
            <tr><td>The Hindu</td><td><a href="https://thehindu.com/1">Valid Headline 1</a></td><td>Notes</td></tr>
            <tr><td>The Hindu</td><td><a href="https://hallucinated.com">Completely Invented Title A</a></td><td>Notes</td></tr>
            <tr><td>The Hindu</td><td><a href="https://hallucinated.com">Completely Invented Title B</a></td><td>Notes</td></tr>
        </table>
        """
        with patch("scripts.what_to_read_poster.fetch_indian_express_articles", return_value=[sample_fetched[2]]), \
             patch("scripts.what_to_read_poster.fetch_the_hindu_articles", return_value=sample_fetched[:2]), \
             patch("scripts.what_to_read_poster.find_today_epaper_pdf", return_value=None), \
             patch("scripts.what_to_read_poster.generate_text", return_value=hallucinated_ai_response), \
             self.assertRaises(SystemExit) as cm:
            generate_what_to_read()
        self.assertEqual(cm.exception.code, 0)


if __name__ == "__main__":
    unittest.main()
