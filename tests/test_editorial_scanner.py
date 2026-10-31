"""
Unit & Integration Test Suite for Editorial Scanner Bot (P2-2)
==============================================================
Tests:
1. Public scraper extracts headlines from The Hindu public editorial page
2. Scraper raises RuntimeError when < 3 headlines found (no fake backup headlines)
3. Syllabus analyzer raises RuntimeError when CLAUDE_API_KEY missing (no keyword fallback)
4. Syllabus analyzer correctly parses valid Claude JSON response
5. HTML post builder escapes headlines and model text with html.escape()
6. Missing WP credentials raises RuntimeError (ensures FAIL + incident logging)
7. Kill switch immediate abort
8. Kill switch re-check before retry halts attempt 2
9. Retry logic & error logging to autonomous_incidents.json on fatal error
"""

import os
import sys
import json
import html
import unittest
from unittest.mock import patch, MagicMock
from pathlib import Path

# Add project root and scripts/ to sys.path
ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

from editorial_scanner import (
    check_kill_switch,
    fetch_public_editorial_headlines,
    analyze_headlines_with_claude,
    build_editorial_post_html,
    execute_scan_and_publish,
    run_with_retry,
    log_run_to_health_report,
    log_autonomous_incident,
    KILL_SWITCH_FILE,
    HEALTH_REPORT_FILE,
    INCIDENTS_FILE,
)


import tempfile

class TestEditorialScanner(unittest.TestCase):

    def setUp(self):
        self.temp_dir = tempfile.TemporaryDirectory()
        self.mock_scratch = Path(self.temp_dir.name)
        self.patchers = [
            patch("editorial_scanner.SCRATCH_DIR", self.mock_scratch),
            patch("editorial_scanner.HEALTH_REPORT_FILE", self.mock_scratch / "health_report.json"),
            patch("editorial_scanner.INCIDENTS_FILE", self.mock_scratch / "autonomous_incidents.json"),
            patch("editorial_scanner.KILL_SWITCH_FILE", self.mock_scratch / "kill_switch.txt"),
        ]
        for p in self.patchers:
            p.start()

    def tearDown(self):
        for p in reversed(self.patchers):
            p.stop()
        self.temp_dir.cleanup()

    def test_kill_switch(self):
        """Verify kill switch halts execution immediately."""
        kill_file = self.mock_scratch / "kill_switch.txt"
        with open(kill_file, "w", encoding="utf-8") as f:
            f.write("STOP")
        self.assertTrue(check_kill_switch())
        res = run_with_retry(is_preview=True)
        self.assertEqual(res.get("status"), "ABORTED_BY_KILL_SWITCH")

    def test_kill_switch_before_retry(self):
        """Verify kill switch re-check before attempt 2 halts retry."""
        import editorial_scanner
        original_scan = editorial_scanner.execute_scan_and_publish

        try:
            call_count = 0
            def fail_and_arm_kill_switch(*args, **kwargs):
                nonlocal call_count
                call_count += 1
                # Arm kill switch on attempt 1 failure
                with open(self.mock_scratch / "kill_switch.txt", "w", encoding="utf-8") as f:
                    f.write("STOP")
                raise ConnectionError("Attempt 1 failure to trigger retry check")

            editorial_scanner.execute_scan_and_publish = fail_and_arm_kill_switch
            res = run_with_retry(wait_seconds=0, is_preview=True)
            self.assertEqual(res.get("status"), "ABORTED_BY_KILL_SWITCH")
            self.assertEqual(call_count, 1)  # Did not run attempt 2
        finally:
            editorial_scanner.execute_scan_and_publish = original_scan

    def test_fetch_public_editorial_headlines(self):
        """Verify public scraper extracts valid headlines or raises if < 3."""
        try:
            headlines = fetch_public_editorial_headlines()
            self.assertIsInstance(headlines, list)
            self.assertGreaterEqual(len(headlines), 3)
            for h in headlines:
                self.assertIn("title", h)
                self.assertIn("url", h)
        except RuntimeError as e:
            # If network is offline, must raise RuntimeError without fake backup headlines
            self.assertIn("Insufficient public editorial headlines", str(e))

    def test_insufficient_headlines_raises(self):
        """Verify that when fewer than 3 headlines are found, RuntimeError is raised."""
        with patch("requests.get") as mock_get:
            mock_resp = MagicMock()
            mock_resp.status_code = 200
            mock_resp.text = "<html><body>No headlines here</body></html>"
            mock_get.return_value = mock_resp

            with self.assertRaises(RuntimeError) as ctx:
                fetch_public_editorial_headlines()
            self.assertIn("Insufficient public editorial headlines", str(ctx.exception))

    def test_analyze_headlines_missing_key_raises(self):
        """Verify that missing CLAUDE_API_KEY raises RuntimeError (no keyword fallback)."""
        env_backup = os.environ.copy()
        try:
            os.environ.pop("CLAUDE_API_KEY", None)
            os.environ.pop("ANTHROPIC_API_KEY", None)
            with self.assertRaises(RuntimeError) as ctx:
                analyze_headlines_with_claude([{"title": "Test Title", "url": "https://example.com"}])
            self.assertIn("CLAUDE_API_KEY is missing", str(ctx.exception))
        finally:
            os.environ.clear()
            os.environ.update(env_backup)

    def test_analyze_headlines_with_claude_success(self):
        """Verify Claude API analysis parsing."""
        mock_response_data = [
            {
                "headline": "Fiscal Federalism and 16th Finance Commission",
                "gs_tag": "GS3",
                "exam_relevance": "UPSC / UPPSC",
                "duration": "10m",
                "notes_hi": "16वें वित्त आयोग और अंतर-राज्यीय राजकोषीय समता पर विश्लेषण।",
                "notes_en": "Article 270 tax devolution formula and interstate horizontal equity.",
                "why_read": "Article 270 tax devolution formula and interstate horizontal equity.",
                "recommendation": "MUST_READ",
                "state_psc_angle": "UPPSC Mains Paper 5: State fiscal capacity."
            }
        ]

        with patch("requests.post") as mock_post:
            mock_resp = MagicMock()
            mock_resp.status_code = 200
            mock_resp.json.return_value = {
                "content": [{"type": "text", "text": "```json\n" + json.dumps(mock_response_data) + "\n```"}]
            }
            mock_post.return_value = mock_resp

            with patch.dict(os.environ, {"CLAUDE_API_KEY": "test-key-123"}):
                res = analyze_headlines_with_claude([{"title": "Fiscal Federalism", "url": "https://example.com"}])
                self.assertEqual(len(res), 1)
                self.assertEqual(res[0]["gs_tag"], "GS3")
                self.assertEqual(res[0]["recommendation"], "MUST_READ")

    def test_html_escaping(self):
        """Verify headlines and model texts are properly html.escaped."""
        analyzed = [
            {
                "headline": "Judiciary & Rights: 'Bail' <Directives> & Reforms",
                "gs_tag": "GS2",
                "exam_relevance": "UPSC & State PSC",
                "duration": "10m",
                "why_read": "Article 21 > Article 19 trade-offs & \"Liberty\" directives.",
                "recommendation": "MUST_READ",
                "state_psc_angle": "UPPSC & BPSC <Governance> analysis.",
            },
            {
                "headline": "Celebrity <Scandal> & 'Mud-Slinging'",
                "gs_tag": "GS2",
                "exam_relevance": "Skip",
                "duration": "0m",
                "why_read": "Zero yield & \"partisan\" noise.",
                "recommendation": "SKIP",
                "state_psc_angle": "",
            }
        ]
        html_out = build_editorial_post_html("24 October 2026", analyzed)
        self.assertIn("&lt;Directives&gt;", html_out)
        self.assertIn("&gt; Article 19", html_out)
        self.assertIn("&lt;Scandal&gt;", html_out)
        self.assertIn("&lt;Governance&gt;", html_out)
        self.assertNotIn("<Directives>", html_out)
        self.assertNotIn("<Scandal>", html_out)

    def test_missing_wp_url_raises_error(self):
        """Verify missing WP_URL raises RuntimeError."""
        with patch.dict(os.environ, {"WP_URL": "", "WP_USERNAME": "admin", "WP_APP_PASSWORD": "password"}, clear=False):
            with patch("editorial_scanner.fetch_public_editorial_headlines") as mock_scrape:
                mock_scrape.return_value = [{"title": "Headline 1", "url": "http://1"}, {"title": "Headline 2", "url": "http://2"}, {"title": "Headline 3", "url": "http://3"}]
                with patch("editorial_scanner.analyze_headlines_with_claude") as mock_ai:
                    mock_ai.return_value = [{"headline": "Headline 1", "gs_tag": "GS2", "exam_relevance": "UPSC", "duration": "10m", "why_read": "Why", "recommendation": "MUST_READ", "state_psc_angle": ""}]
                    with self.assertRaises(RuntimeError) as ctx:
                        execute_scan_and_publish(is_preview=False)
                    self.assertIn("WordPress URL missing", str(ctx.exception))

    def test_missing_wp_credentials_raises_error(self):
        """Verify missing WP login credentials raises RuntimeError."""
        with patch("daily_dispatch.get_today_published_posts", return_value={"what_to_read": False, "current_affairs": False, "editorial": False, "editorial_scanner": False, "jobs": False}), patch.dict(os.environ, {"WP_URL": "https://thehindu.club", "WP_USERNAME": "", "WP_APP_PASSWORD": ""}):
            with patch("editorial_scanner.fetch_public_editorial_headlines") as mock_scrape:
                mock_scrape.return_value = [{"title": "Headline 1", "url": "http://1"}, {"title": "Headline 2", "url": "http://2"}, {"title": "Headline 3", "url": "http://3"}]
                with patch("editorial_scanner.analyze_headlines_with_claude") as mock_ai:
                    mock_ai.return_value = [{"headline": "Headline 1", "gs_tag": "GS2", "exam_relevance": "UPSC", "duration": "10m", "why_read": "Why", "recommendation": "MUST_READ", "state_psc_angle": ""}]
                    with self.assertRaises(RuntimeError) as ctx:
                        execute_scan_and_publish(is_preview=False)
                    self.assertIn("WordPress authentication credentials missing", str(ctx.exception))

    def test_retry_logic_and_incident_logging(self):
        """Verify retry logic handles transient error and logs incident on fatal error."""
        import editorial_scanner
        original_scan = editorial_scanner.execute_scan_and_publish

        try:
            # 1. Transient error: attempt 1 fails, attempt 2 succeeds
            attempt_count = 0
            def transient_scan(*args, **kwargs):
                nonlocal attempt_count
                attempt_count += 1
                if attempt_count == 1:
                    raise ConnectionError("Transient network timeout on attempt 1")
                return {"status": "PREVIEW_OK", "items": [], "post_title": "Test Title", "post_id": None}

            editorial_scanner.execute_scan_and_publish = transient_scan
            res = run_with_retry(wait_seconds=0, is_preview=True)
            self.assertEqual(res.get("status"), "PREVIEW_OK")
            self.assertEqual(attempt_count, 2)

            # 2. Fatal error on both attempts: raises and logs incident
            def broken_scan(*args, **kwargs):
                raise RuntimeError("Persistent network outage across all attempts")

            editorial_scanner.execute_scan_and_publish = broken_scan
            with self.assertRaises(RuntimeError):
                run_with_retry(wait_seconds=0, is_preview=True)

            target_incidents_file = self.mock_scratch / "autonomous_incidents.json"
            self.assertTrue(target_incidents_file.exists())
            with open(target_incidents_file, "r", encoding="utf-8") as f:
                incidents = json.load(f)
            self.assertGreaterEqual(len(incidents), 1)
            self.assertIn("Persistent network outage", incidents[-1]["error"])
        finally:
            editorial_scanner.execute_scan_and_publish = original_scan

    def test_bot_v2_hindi_notes_present_and_escaped(self):
        """Rule 2.a: Notes Hindi-first (Devanagari summary first, English below), same facts in both. Escape all output."""
        analyzed = [
            {
                "headline": "Judicial Reforms & Rights <Critical>",
                "gs_tag": "GS2",
                "exams": ["UPSC"],
                "notes_hi": "अनुच्छेद 21 और व्यक्तिगत स्वतंत्रता पर सर्वोच्च न्यायालय के दिशा-निर्देश & सुधार।",
                "notes_en": "Supreme Court guidelines on Article 21 & personal liberty safeguards.",
                "recommendation": "MUST_READ",
                "state_psc_angle": "UPPSC Mains Paper 5: <Judiciary>",
            }
        ]
        html_out = build_editorial_post_html("25 October 2026", analyzed)
        # Verify Hindi Devanagari text is present
        self.assertIn("अनुच्छेद 21", html_out)
        self.assertIn("सर्वोच्च न्यायालय", html_out)
        # Verify English text is present
        self.assertIn("Supreme Court guidelines on Article 21", html_out)
        # Verify Hindi comes first in markup before English
        hi_pos = html_out.find("अनुच्छेद 21")
        en_pos = html_out.find("Supreme Court guidelines on Article 21")
        self.assertLess(hi_pos, en_pos)
        # Verify HTML escaping
        self.assertIn("&lt;Critical&gt;", html_out)
        self.assertNotIn("<Critical>", html_out)
        self.assertIn("&amp; सुधार", html_out)

    def test_bot_v2_empty_exam_list_accepted_no_exam_cell(self):
        """Rule 2.b: Accept empty exams list. No exam cell when empty."""
        analyzed = [
            {
                "headline": "Science and Quantum Computing Breakthrough",
                "gs_tag": "GS3",
                "exams": [],  # Empty exam list
                "notes_hi": "क्वांटम कंप्यूटिंग और क्रिप्टोग्राफी में राष्ट्रीय मिशन।",
                "notes_en": "National mission in quantum computing and cryptography.",
                "recommendation": "MUST_READ",
                "state_psc_angle": "",
            }
        ]
        html_out = build_editorial_post_html("25 October 2026", analyzed)
        # No Target Exam column header or cell
        self.assertNotIn("Target Exam", html_out)
        self.assertIn("क्वांटम कंप्यूटिंग", html_out)

    def test_bot_v2_exam_validation_accepts_empty_and_rejects_invalid(self):
        """Rule 2.c: Accept empty exam list, reject invalid exam."""
        from ai_client import MultiProviderAIClient
        client = MultiProviderAIClient(skip_startup_model_check=True)
        # 1. Empty exam list must be accepted
        valid_empty = json.dumps([
            {
                "headline": "Quantum Tech",
                "gs_tag": "GS3",
                "exams": [],
                "notes_hi": "क्वांटम कंप्यूटिंग प्रौद्योगिकी।",
                "notes_en": "Quantum computing technology notes.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed = client.validate_response(valid_empty, schema_type="headline_analysis")
        self.assertEqual(parsed[0]["exams"], [])

        # 2. Valid exam list must be accepted
        valid_exams = json.dumps([
            {
                "headline": "Fiscal Federalism",
                "gs_tag": "GS2",
                "exams": ["UPSC", "UPPSC"],
                "notes_hi": "राजकोषीय संघवाद और आयोग।",
                "notes_en": "Fiscal federalism and commission.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed2 = client.validate_response(valid_exams, schema_type="headline_analysis")
        self.assertEqual(parsed2[0]["exams"], ["UPSC", "UPPSC"])

        # 3. Invalid exam in list must be rejected with ValueError
        invalid_exams = json.dumps([
            {
                "headline": "Fiscal Federalism",
                "gs_tag": "GS2",
                "exams": ["INVALID_EXAM_NAME"],
                "notes_hi": "राजकोषीय संघवाद।",
                "notes_en": "Fiscal federalism.",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(invalid_exams, schema_type="headline_analysis")
        self.assertIn("invalid exam", str(ctx.exception).lower())

    def test_bot_v2_must_read_notes_devanagari_and_english_enforced(self):
        """Rule 1.a: validate_response: every MUST_READ item needs notes_hi containing Devanagari and non-empty notes_en, else raise ValueError."""
        from ai_client import MultiProviderAIClient
        client = MultiProviderAIClient(skip_startup_model_check=True)

        # 1. Missing notes_hi raises ValueError
        missing_notes_hi = json.dumps([
            {
                "headline": "Electoral Reforms",
                "gs_tag": "GS2",
                "exams": ["UPSC"],
                "notes_en": "Electoral reforms notes in English.",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(missing_notes_hi, schema_type="headline_analysis")
        self.assertIn("missing required 'notes_hi'", str(ctx.exception))

        # 2. notes_hi without Devanagari raises ValueError (no silent English-only post)
        english_only_notes_hi = json.dumps([
            {
                "headline": "Electoral Reforms",
                "gs_tag": "GS2",
                "exams": ["UPSC"],
                "notes_hi": "This is purely English notes masquerading as Hindi.",
                "notes_en": "Valid English notes.",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(english_only_notes_hi, schema_type="headline_analysis")
        self.assertIn("must contain Devanagari Hindi text", str(ctx.exception))

        # 3. Missing or empty notes_en raises ValueError
        empty_notes_en = json.dumps([
            {
                "headline": "Electoral Reforms",
                "gs_tag": "GS2",
                "exams": ["UPSC"],
                "notes_hi": "चुनावी सुधार और जनप्रतिनिधित्व अधिनियम।",
                "notes_en": "   ",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(empty_notes_en, schema_type="headline_analysis")
        self.assertIn("missing required non-empty 'notes_en'", str(ctx.exception))

        # 4. Valid Devanagari notes_hi and non-empty notes_en succeeds
        valid_notes = json.dumps([
            {
                "headline": "Electoral Reforms",
                "gs_tag": "GS2",
                "exams": ["UPSC"],
                "notes_hi": "चुनाव आयोग की शक्तियां और अनुच्छेद 324।",
                "notes_en": "Powers of Election Commission under Article 324.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed = client.validate_response(valid_notes, schema_type="headline_analysis")
        self.assertEqual(len(parsed), 1)
        self.assertIn("अनुच्छेद 324", parsed[0]["notes_hi"])

        # 5. Recommendation SKIP does not require notes_hi / notes_en
        skip_item = json.dumps([
            {
                "headline": "Local Sports Match",
                "gs_tag": "GS1",
                "exams": [],
                "recommendation": "SKIP",
            }
        ])
        parsed_skip = client.validate_response(skip_item, schema_type="headline_analysis")
        self.assertEqual(len(parsed_skip), 1)
        self.assertEqual(parsed_skip[0]["recommendation"], "SKIP")

    def test_bot_v2_string_exam_tags_validation(self):
        """Rule 1.b: String exam tags follow the same rule as lists: every tag must be in allowed exams, empty is OK."""
        from ai_client import MultiProviderAIClient
        client = MultiProviderAIClient(skip_startup_model_check=True)

        # 1. String with valid exams (comma/slash separated)
        valid_str = json.dumps([
            {
                "headline": "Monetary Policy",
                "gs_tag": "GS3",
                "exams": "UPSC, UPPSC",
                "notes_hi": "मौद्रिक नीति समिति और मुद्रास्फीति लक्ष्यीकरण।",
                "notes_en": "Monetary Policy Committee and inflation targeting framework.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed = client.validate_response(valid_str, schema_type="headline_analysis")
        self.assertEqual(parsed[0]["exams"], "UPSC, UPPSC")

        # 2. String with slash separator
        valid_str_slash = json.dumps([
            {
                "headline": "Monetary Policy",
                "gs_tag": "GS3",
                "exams": "UPSC / BPSC",
                "notes_hi": "मौद्रिक नीति।",
                "notes_en": "Monetary policy notes.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed2 = client.validate_response(valid_str_slash, schema_type="headline_analysis")
        self.assertEqual(parsed2[0]["exams"], "UPSC / BPSC")

        # 3. Empty string or empty brackets string is OK
        valid_empty_str = json.dumps([
            {
                "headline": "Cultural Heritage",
                "gs_tag": "GS1",
                "exams": "",
                "notes_hi": "सांस्कृतिक विरासत।",
                "notes_en": "Cultural heritage notes.",
                "recommendation": "MUST_READ",
            },
            {
                "headline": "Art Architecture",
                "gs_tag": "GS1",
                "exams": "[]",
                "notes_hi": "कला और स्थापत्य कला।",
                "notes_en": "Art and architecture.",
                "recommendation": "MUST_READ",
            }
        ])
        parsed_empty = client.validate_response(valid_empty_str, schema_type="headline_analysis")
        self.assertEqual(len(parsed_empty), 2)

        # 4. String with invalid exam tag raises ValueError
        invalid_str = json.dumps([
            {
                "headline": "Banking Regulations",
                "gs_tag": "GS3",
                "exams": "UPSC, Banking",
                "notes_hi": "बैंकिंग विनियमन।",
                "notes_en": "Banking regulation notes.",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(invalid_str, schema_type="headline_analysis")
        self.assertIn("invalid exam", str(ctx.exception).lower())
        self.assertIn("banking", str(ctx.exception).lower())

        # 5. String with multi-word invalid exam tag raises ValueError
        invalid_str_psc = json.dumps([
            {
                "headline": "State Governance",
                "gs_tag": "GS2",
                "exams": "State PSC",
                "notes_hi": "राज्य शासन।",
                "notes_en": "State governance.",
                "recommendation": "MUST_READ",
            }
        ])
        with self.assertRaises(ValueError) as ctx:
            client.validate_response(invalid_str_psc, schema_type="headline_analysis")
        self.assertIn("invalid exam", str(ctx.exception).lower())

    def test_hindi_editorial_feeds_parsing_and_error_handling(self):
        """Verify Amar Ujala and Dainik Bhaskar feeds parse genuine items, and skip gracefully on error."""
        from editorial_scanner import fetch_hindi_editorial_articles

        sample_rss = """<?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0">
          <channel>
            <title>Editorial Feed</title>
            <item>
              <title>संपादकीय: न्यायिक सुधार और संविधान</title>
              <link>https://www.amarujala.com/columns/opinion/judicial-reforms-2026</link>
              <description>न्यायिक सुधारों पर विशेष विश्लेषण</description>
            </item>
          </channel>
        </rss>"""

        # 1. Successful parse returns genuine items with source and link
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.content = sample_rss.encode("utf-8")

        with patch("hindi_feeds.requests.get", return_value=mock_resp):
            items = fetch_hindi_editorial_articles()
            self.assertTrue(len(items) >= 1)
            first = items[0]
            self.assertEqual(first["source"], "Amar Ujala")
            self.assertEqual(first["url"], "https://www.amarujala.com/columns/opinion/judicial-reforms-2026")
            self.assertIn("संपादकीय", first["title"])

        # 2. When feed fails (e.g. HTTP 500), skips without inventing items
        mock_fail = MagicMock()
        mock_fail.status_code = 500
        with patch("hindi_feeds.requests.get", return_value=mock_fail):
            items = fetch_hindi_editorial_articles()
            self.assertEqual(len(items), 0)

    def test_hindi_url_validation_rejects_javascript_and_foreign_hosts(self):
        """Verify that only https links from amarujala.com and bhaskar.com are accepted."""
        from hindi_feeds import is_valid_hindi_article_url

        # Valid https URLs
        self.assertTrue(is_valid_hindi_article_url("https://www.amarujala.com/columns/opinion/article-1"))
        self.assertTrue(is_valid_hindi_article_url("https://amarujala.com/editorial/article-2"))
        self.assertTrue(is_valid_hindi_article_url("https://www.bhaskar.com/national/editorial-3"))
        self.assertTrue(is_valid_hindi_article_url("https://epaper.bhaskar.com/article-4"))

        # Rejection: javascript: pseudo-protocols
        self.assertFalse(is_valid_hindi_article_url("javascript:alert(document.domain)"))
        self.assertFalse(is_valid_hindi_article_url("javascript:void(0)"))

        # Rejection: foreign / untrusted hosts
        self.assertFalse(is_valid_hindi_article_url("https://foreign-spam-host.com/article"))
        self.assertFalse(is_valid_hindi_article_url("https://evilbhaskar.com/opinion"))
        self.assertFalse(is_valid_hindi_article_url("https://fakeamarujala.com/opinion"))
        self.assertFalse(is_valid_hindi_article_url("https://google.com"))

        # Rejection: non-https schemes
        self.assertFalse(is_valid_hindi_article_url("http://www.amarujala.com/opinion"))
        self.assertFalse(is_valid_hindi_article_url("http://www.bhaskar.com/opinion"))
        self.assertFalse(is_valid_hindi_article_url("ftp://www.amarujala.com/feed"))

        # Rejection: malformed, empty, None
        self.assertFalse(is_valid_hindi_article_url(""))
        self.assertFalse(is_valid_hindi_article_url(None))

    def test_hindi_feed_fetcher_rejects_malicious_items(self):
        """Ensure feed fetcher drops items with javascript: links or foreign hosts from RSS feeds."""
        from hindi_feeds import fetch_hindi_editorial_articles

        malicious_rss = """<?xml version="1.0" encoding="UTF-8"?>
        <rss version="2.0">
          <channel>
            <title>Editorial Feed with Injected Links</title>
            <item>
              <title>संपादकीय: दुर्भावनापूर्ण जावास्क्रिप्ट लिंक परीक्षण</title>
              <link>javascript:alert(1)</link>
              <description>खतरनाक लिंक</description>
            </item>
            <item>
              <title>संपादकीय: विदेशी स्पैम डोमेन लिंक परीक्षण</title>
              <link>https://foreign-spam-site.com/exploit</link>
              <description>विदेशी डोमेन</description>
            </item>
            <item>
              <title>संपादकीय: गैर-एचटीटीपीएस असुरक्षित लिंक</title>
              <link>http://www.amarujala.com/unencrypted</link>
              <description>असुरक्षित प्रोटोकॉल</description>
            </item>
            <item>
              <title>संपादकीय: वैध अमर उजाला आलेख लिंक</title>
              <link>https://www.amarujala.com/columns/opinion/valid-editorial-2026</link>
              <description>वैध विश्लेषण</description>
            </item>
          </channel>
        </rss>"""

        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.content = malicious_rss.encode("utf-8")

        with patch("hindi_feeds.requests.get", return_value=mock_resp):
            items = fetch_hindi_editorial_articles()
            # 1 valid https item per feed (Amar Ujala + Dainik Bhaskar) = 2 items total
            self.assertEqual(len(items), 2)
            for item in items:
                self.assertEqual(item["url"], "https://www.amarujala.com/columns/opinion/valid-editorial-2026")
                self.assertNotIn("javascript", item["url"])
                self.assertNotIn("foreign", item["url"])

    def test_editorial_html_renders_source_name_and_link(self):
        """Verify that HTML builder renders source name and clickable link."""
        from editorial_scanner import build_editorial_post_html

        sample_items = [
            {
                "headline": "Election Reforms and Democratic Trust",
                "gs_tag": "GS2",
                "exams": ["UPSC", "UPPSC"],
                "notes_hi": "चुनाव सुधार और लोकतंत्र।",
                "notes_en": "Election reforms notes.",
                "recommendation": "MUST_READ",
                "source": "Amar Ujala",
                "url": "https://www.amarujala.com/columns/opinion/election-reforms",
            }
        ]

        html_out = build_editorial_post_html("25 October 2026", sample_items)
        self.assertIn("Source: <strong>Amar Ujala</strong>", html_out)
        self.assertIn("https://www.amarujala.com/columns/opinion/election-reforms", html_out)
        self.assertIn("Election Reforms and Democratic Trust", html_out)


if __name__ == "__main__":
    unittest.main()
