"""
tests/test_post_dates.py - Unit tests for correct post edition dates, stale sources, and jobs block (A4)
"""

from datetime import datetime, timezone, timedelta
from unittest.mock import MagicMock, patch
from scripts.wp_publisher import publish_post, extract_edition_date_from_title
from scripts.schedule_day import is_source_stale, IST


def test_extract_edition_date_from_title():
    assert extract_edition_date_from_title("What to Read in The Hindu Today — 25 October 2026") == "2026-10-25"
    assert extract_edition_date_from_title("The Hindu Editorial Analysis: 25 October 2026 | Key Topics") == "2026-10-25"
    assert extract_edition_date_from_title("Daily Current Affairs Digest: 25 Oct 2026 | PIB") == "2026-10-25"
    assert extract_edition_date_from_title("Generic Post Without Date") is None


def test_edition_date_25_oct_sets_exact_wp_date_and_date_gmt():
    """T3 Proof: unit test with an edition date of 25 Oct gives date 2026-10-25 and date_gmt."""
    mock_resp = MagicMock()
    mock_resp.status_code = 201
    mock_resp.json.return_value = {
        "id": 5278,
        "link": "https://thehindu.club/what-to-read-today-25-october-2026/",
        "status": "draft",
    }

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.post", return_value=mock_resp) as mock_post:
                # 1. Test when title has 25 October 2026 and date is not passed
                res = publish_post(
                    title="What to Read in The Hindu Today — 25 October 2026",
                    content="<p>Test content</p>",
                    is_draft=True,
                )
                assert mock_post.called
                payload = mock_post.call_args[1]["json"]
                assert payload["date"] == "2026-10-25T06:30:00"
                assert payload["date_gmt"] == "2026-10-25T01:00:00"
                assert payload["status"] == "draft"

                # 2. Test explicit edition date passed
                publish_post(
                    title="The Hindu Editorial Analysis: 25 October 2026",
                    content="<p>Test content</p>",
                    date="2026-10-25T08:30:00",
                    is_draft=True,
                )
                payload2 = mock_post.call_args[1]["json"]
                assert payload2["date"] == "2026-10-25T08:30:00"
                assert payload2["date_gmt"] == "2026-10-25T03:00:00"


def test_post_created_at_1100_for_0830_slot_has_slot_date_not_execution_time():
    """A4 Proof: post created at 11:00 for the 08:30 slot has date = today 08:30:00 (not 11:00)."""
    now_ist = datetime.now(IST)
    today_str = now_ist.strftime("%Y-%m-%d")
    slot_target_date = f"{today_str}T08:30:00"

    mock_resp = MagicMock()
    mock_resp.status_code = 201
    mock_resp.json.return_value = {"id": 1234, "link": "https://thehindu.club/editorial/", "status": "publish"}

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.post", return_value=mock_resp) as mock_post:
                # Execution happens, date passed is the slot's scheduled time
                res = publish_post(
                    title=f"The Hindu Editorial Analysis: Digital Privacy ({today_str})",
                    content="<p>Analysis</p>",
                    date=slot_target_date,
                    status="publish",
                )
                assert mock_post.called
                payload = mock_post.call_args[1]["json"]
                assert payload["date"] == f"{today_str}T08:30:00"
                assert payload["date_gmt"] == f"{today_str}T03:00:00"


def test_article_with_published_date_over_2_days_ago_is_rejected():
    """A4 Proof: test that an article with published date > 2 days ago is rejected as stale."""
    now_ist = datetime(2026, 10, 31, 10, 0, tzinfo=IST)

    # 1. Stale article (3 days old)
    stale_source = {
        "title": "Old Editorial",
        "link": "https://thehindu.com/old",
        "published": "2026-10-27 10:00:00",
    }
    is_stale, pub_d = is_source_stale(stale_source, max_days=2, now_dt=now_ist)
    assert is_stale is True
    assert pub_d == "2026-10-27"

    # 2. Fresh article (today)
    fresh_source = {
        "title": "Fresh Editorial",
        "link": "https://thehindu.com/fresh",
        "published": "2026-10-31 06:00:00",
    }
    is_stale2, pub_d2 = is_source_stale(fresh_source, max_days=2, now_dt=now_ist)
    assert is_stale2 is False
    assert pub_d2 == "2026-10-31"

    # 3. Exactly 1 day old (acceptable)
    yesterday_source = {
        "title": "Yesterday Editorial",
        "link": "https://thehindu.com/yesterday",
        "published": "2026-10-30 09:00:00",
    }
    is_stale3, pub_d3 = is_source_stale(yesterday_source, max_days=2, now_dt=now_ist)
    assert is_stale3 is False


def test_attempt_to_publish_job_or_recruitment_post_fails():
    """A4 Proof: test that any attempt to publish a post with 'job' or 'recruitment' fails with 'jobs retired'."""
    # 1. Job in title
    res1 = publish_post(title="Latest Bank PO Job Recruitment 2026", content="<p>Jobs</p>")
    assert "jobs retired" in res1.get("error", "")

    # 2. Recruitment in categories
    res2 = publish_post(title="SSC CGL Tier 1 Notice", content="<p>Notice</p>", categories=["Government Recruitment"])
    assert "jobs retired" in res2.get("error", "")

    # 3. Vacancy in tags
    res3 = publish_post(title="Railway Exam Update", content="<p>Update</p>", tags=["1000 Vacancies"])
    assert "jobs retired" in res3.get("error", "")

    # 4. Sarkari in title
    res4 = publish_post(title="Sarkari Result Update 2026", content="<p>Results</p>")
    assert "jobs retired" in res4.get("error", "")


def test_retroactive_publish_older_than_today_is_blocked():
    """A4 Proof: if date is older than today, status=publish is blocked; only draft allowed."""
    now_ist = datetime.now(IST)
    past_date = (now_ist - timedelta(days=5)).strftime("%Y-%m-%d")

    # Attempt to publish retroactively
    res = publish_post(
        title=f"The Hindu Editorial Analysis: Past Topic ({past_date})",
        content="<p>Content</p>",
        date=f"{past_date}T08:30:00",
        status="publish",
    )
    assert "error" in res
    assert "Retroactive publishing older than today is blocked" in res["error"]
