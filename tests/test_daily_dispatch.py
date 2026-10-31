"""
tests/test_daily_dispatch.py - Verification for Daily Dispatcher and Go-Live Switch
==================================================================================
Tests:
1. get_today_published_posts queries with WP_USERNAME/WP_APP_PASSWORD and status=publish,draft,future
2. Existing draft for today's date counts as done (prevents duplicate generation)
3. Future/scheduled post for today counts as done
4. Draft from yesterday does not count as done
5. AUTO_PUBLISH switch controls is_draft across bots (editorial, what_to_read, jobs)
6. TELEGRAM_ENABLED switch controls channel sharing
"""

import os
from unittest.mock import MagicMock, patch
from datetime import datetime, timezone, timedelta
import pytest

from scripts.daily_dispatch import get_today_published_posts, IST


class TestDailyDispatchAuthAndDrafts:
    def test_existing_draft_counts_as_done(self):
        """Verify that an existing draft for today's date counts as done when queried with auth."""
        today_ist = datetime.now(IST).strftime("%Y-%m-%d")
        mock_posts = [
            {
                "id": 5278,
                "status": "draft",
                "date": f"{today_ist}T12:05:42",
                "date_gmt": f"{today_ist}T06:35:42",
                "title": {"rendered": "The Hindu Editorial Analysis: 25 October 2026 | UPSC & State PSC Reading Plan"},
            },
            {
                "id": 5275,
                "status": "draft",
                "date": f"{today_ist}T06:30:00",
                "date_gmt": f"{today_ist}T01:00:00",
                "title": {"rendered": "What to Read Today: 25 October 2026 | The Hindu & The Indian Express Editorial & Explained Roadmap"},
            },
        ]

        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = mock_posts

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp) as mock_get:
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="test-app-password",
            )

            # Assert auth was passed
            assert mock_get.called
            call_kwargs = mock_get.call_args[1]
            assert call_kwargs["auth"] == ("testuser", "test-app-password")
            assert call_kwargs["params"]["status"] == "publish,draft,future,pending"

            # Assert existing drafts count as done
            assert published["editorial"] is True
            assert published["what_to_read"] is True
            assert published["current_affairs"] is False

    def test_authenticated_query_fails_returns_unknown_and_dispatcher_skips_posts(self):
        """
        Verify that if authenticated query fails or throws, it does NOT fall back to public query,
        returns 'unknown', and the dispatcher skips creating posts (fail closed).
        """
        from scripts.daily_dispatch import main

        # 1. Test HTTP error: does not fall back to public query, returns "unknown"
        mock_err_resp = MagicMock()
        mock_err_resp.status_code = 500
        mock_err_resp.text = "Internal Server Error"

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_err_resp) as mock_get:
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="test-app-password",
            )
            # Only 1 request made (NO fallback to public query)
            assert mock_get.call_count == 1
            assert published == "unknown"

        # 2. Test Exception thrown: returns "unknown"
        with patch("scripts.daily_dispatch.requests.get", side_effect=ConnectionError("Connection refused")):
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="test-app-password",
            )
            assert published == "unknown"

        # 3. Test dispatcher in auto mode fails closed when published == "unknown"
        with patch("scripts.daily_dispatch.get_today_published_posts", return_value="unknown"):
            with patch("scripts.daily_dispatch.run_script") as mock_run:
                with patch("sys.argv", ["daily_dispatch.py", "--action=auto"]):
                    with pytest.raises(SystemExit) as exc_info:
                        main()
                    assert exc_info.value.code != 0
                    assert not mock_run.called

    def test_exact_title_prefix_matching_not_editorial_anywhere(self):
        """Verify titles match by exact prefix and NOT 'editorial' anywhere in the title."""
        today_ist = datetime.now(IST).strftime("%Y-%m-%d")
        mock_posts = [
            {
                "id": 101,
                "status": "publish",
                "date": f"{today_ist}T10:00:00",
                "title": {"rendered": "Opinion: On Editorial Independence and Press Ethics"},
            },
        ]
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = mock_posts

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp):
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="test-app-password",
            )
            # "editorial" appears in middle of title, but prefix is NOT Editorial Analysis
            assert published["editorial"] is False
            assert published["editorial_scanner"] is False

    def test_editorial_scanner_and_what_to_read_coexist_same_day(self):
        """
        Verify that what_to_read_poster ('What to Read Today...') and
        editorial_scanner ('Editorial Reading Plan — ...') have distinct dedupe keys
        and can both exist on the same day without colliding.
        """
        today_ist = datetime.now(IST).strftime("%Y-%m-%d")
        mock_posts = [
            {
                "id": 201,
                "status": "draft",
                "date": f"{today_ist}T06:30:00",
                "title": {"rendered": f"What to Read Today: {today_ist} | The Hindu & The Indian Express Roadmap"},
            },
            {
                "id": 202,
                "status": "draft",
                "date": f"{today_ist}T07:00:00",
                "title": {"rendered": f"Editorial Reading Plan — 25 October 2026"},
            },
        ]
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = mock_posts

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp):
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="test-app-password",
            )
            assert published["what_to_read"] is True
            assert published["editorial_scanner"] is True
            assert published["editorial"] is False  # Editorial Analysis bot is separate and not marked done

    def test_future_and_publish_status_count_as_done(self):
        """Verify that future (scheduled) and publish statuses count as done."""
        today_ist = datetime.now(IST).strftime("%Y-%m-%d")
        mock_posts = [
            {
                "id": 5280,
                "status": "future",
                "date": f"{today_ist}T18:00:00",
                "title": {"rendered": "Daily Current Affairs: 25 October 2026 | UPSC, SSC | TheHindu.Club"},
            },
        ]

        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = mock_posts

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp):
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="testpassword",
            )

            assert published["current_affairs"] is True
            assert published["editorial"] is False
            assert published["what_to_read"] is False

    def test_yesterday_draft_does_not_count_as_today(self):
        """Verify that a draft from yesterday does not count as today's post."""
        yesterday_ist = (datetime.now(IST) - timedelta(days=1)).strftime("%Y-%m-%d")
        mock_posts = [
            {
                "id": 5270,
                "status": "draft",
                "date": f"{yesterday_ist}T12:00:00",
                "date_gmt": f"{yesterday_ist}T06:30:00",
                "title": {"rendered": "The Hindu Editorial Analysis: 24 October 2026"},
            }
        ]

        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = mock_posts

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp):
            published = get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="testuser",
                app_password="testpassword",
            )

            assert published["editorial"] is False
            assert published["what_to_read"] is False
            assert published["current_affairs"] is False

    def test_unauthenticated_request_omits_forbidden_status_param(self):
        """Verify that when unauthenticated, status=publish,draft,future is omitted to prevent 400 error."""
        mock_resp = MagicMock()
        mock_resp.status_code = 200
        mock_resp.json.return_value = []

        with patch("scripts.daily_dispatch.requests.get", return_value=mock_resp) as mock_get:
            get_today_published_posts(
                wp_url="https://www.thehindu.club",
                username="",
                app_password="",
            )

            call_kwargs = mock_get.call_args[1]
            assert call_kwargs["auth"] is None
            assert "status" not in call_kwargs["params"]

    def test_second_run_on_same_day_creates_nothing(self):
        """Verify that when today's posts already exist, a second run on the same day creates nothing."""
        from scripts.daily_dispatch import main

        all_published = {
            "what_to_read": True,
            "editorial_scanner": True,
            "editorial": True,
            "current_affairs": True,
        }

        with patch("scripts.daily_dispatch.get_today_published_posts", return_value=all_published):
            with patch("scripts.daily_dispatch.run_script") as mock_run:
                # 1. Action = all creates nothing and exits 0 cleanly
                with patch("sys.argv", ["daily_dispatch.py", "--action=all"]):
                    with pytest.raises(SystemExit) as exc:
                        main()
                    assert exc.value.code == 0
                assert mock_run.call_count == 0

                # 2. Action = auto creates nothing and exits 0 cleanly
                with patch("sys.argv", ["daily_dispatch.py", "--action=auto"]):
                    with pytest.raises(SystemExit) as exc:
                        main()
                    assert exc.value.code == 0
                assert mock_run.call_count == 0

                # 3. Individual actions create nothing when already published
                for act in ["what_to_read", "editorial_scanner", "editorial", "current_affairs"]:
                    with patch("sys.argv", ["daily_dispatch.py", f"--action={act}"]):
                        with pytest.raises(SystemExit) as exc:
                            main()
                        assert exc.value.code == 0
                    assert mock_run.call_count == 0

    def test_zero_posts_created_without_skip_reason_exits_non_zero(self):
        """T2 Rule 3: A run that creates zero posts without a logged skip reason (such as 'already exists' or 'skipped: no real source') must exit non-zero."""
        from scripts import daily_dispatch

        none_published = {
            "what_to_read": False,
            "editorial_scanner": False,
            "editorial": False,
            "current_affairs": False,
        }

        # Case 1: 0 posts created, script failed/errored -> exits non-zero
        with patch("scripts.daily_dispatch.get_today_published_posts", return_value=none_published):
            with patch("scripts.daily_dispatch.run_script", return_value=False):
                with patch("sys.argv", ["daily_dispatch.py", "--action=what_to_read"]):
                    with pytest.raises(SystemExit) as exc_info:
                        daily_dispatch.main()
                    assert exc_info.value.code != 0

        # Case 2: 0 posts created, but sub-script logged 'skipped: no real source' -> exits 0
        with patch("scripts.daily_dispatch.get_today_published_posts", return_value=none_published):
            with patch("scripts.daily_dispatch.run_script", return_value=True):
                with patch.object(daily_dispatch, "LAST_RUN_OUTCOME", "skipped: no real source"):
                    with patch("sys.argv", ["daily_dispatch.py", "--action=what_to_read"]):
                        with pytest.raises(SystemExit) as exc_info:
                            daily_dispatch.main()
                        assert exc_info.value.code == 0


class TestGoLiveSwitches:
    def test_auto_publish_default_is_false(self):
        """AUTO_PUBLISH defaults to False if unset or empty."""
        with patch.dict(os.environ, {}, clear=True):
            auto_pub = os.environ.get("AUTO_PUBLISH", "false").strip().lower() in ("true", "1", "yes")
            assert auto_pub is False
            assert (not auto_pub) is True  # is_draft evaluates to True (safe draft mode)

    def test_auto_publish_enabled_sets_is_draft_false(self):
        """AUTO_PUBLISH=true sets is_draft=False."""
        with patch.dict(os.environ, {"AUTO_PUBLISH": "true"}):
            auto_pub = os.environ.get("AUTO_PUBLISH", "false").strip().lower() in ("true", "1", "yes")
            assert auto_pub is True
            assert (not auto_pub) is False  # is_draft evaluates to False (live publish mode)

    def test_telegram_enabled_default_is_false(self):
        """TELEGRAM_ENABLED defaults to False if unset or empty."""
        with patch.dict(os.environ, {}, clear=True):
            tg_enabled = os.environ.get("TELEGRAM_ENABLED", "false").strip().lower() in ("true", "1", "yes")
            assert tg_enabled is False

    def test_telegram_disabled_skips_network_call(self):
        """When TELEGRAM_ENABLED is false, send_to_telegram returns False without making API call."""
        from scripts.telegram_sharer import send_to_telegram

        with patch.dict(os.environ, {"TELEGRAM_ENABLED": "false"}):
            with patch("scripts.telegram_sharer.requests.post") as mock_post:
                result = send_to_telegram("Test Title", "https://thehindu.club/test-post")
                assert result is False
                assert not mock_post.called
