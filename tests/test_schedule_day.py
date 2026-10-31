"""
Tests for 15-Slot Daily Autonomous Scheduler (#48)
===================================================
Verifies:
1. Slot Deduplication (re-runs never duplicate; fail-closed on auth query failure).
2. Skip when there is no source (never generate filler).
3. The quiz bot uses strictly same-day posts only.
4. Budget cap stops generation once DAILY_AI_BUDGET_USD is reached.
5. Telegram broadcast safeguard suppresses notifications for drafts and future posts.
6. Structured source references and post meta.
"""

import os
import sys
import json
from datetime import datetime, timezone, timedelta
from unittest.mock import patch, MagicMock
from pathlib import Path

import pytest

ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

from schedule_day import (
    run_scheduler,
    get_existing_slots,
    check_daily_health,
    render_source_references_html,
    generate_slot_0600_what_to_read,
    generate_slot_0730_editorial_1,
    generate_slot_1300_daily_quiz,
    generate_slot_1900_concept,
    SLOTS_REGISTRY,
    IST,
)
from ai_client import (
    is_daily_budget_exceeded,
    get_daily_ai_cost,
    reset_daily_ai_cost,
    record_ai_cost,
)
from telegram_sharer import send_to_telegram


# ---------------------------------------------------------------------------
# 1. Slot Deduplication Tests
# ---------------------------------------------------------------------------

def test_slot_dedupe_skips_existing_slots(monkeypatch):
    """Ensure that re-running a slot that already exists in WordPress skips it."""
    today_str = datetime.now(IST).strftime("%Y-%m-%d")
    existing_slot_id = f"{today_str}_0600"

    # Mock get_existing_slots to return that 06:00 slot already exists
    mock_audit = {
        "slots": {existing_slot_id},
        "posts": [{"title": "What to Read Today", "link": "https://thehindu.club/0600/", "status": "future", "slot": existing_slot_id}],
    }
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: mock_audit)

    mock_publish = MagicMock()
    monkeypatch.setattr("schedule_day.publish_post", mock_publish)

    # Run only 06:00 slot
    run_scheduler(slot_filter=existing_slot_id, dry_run=False, force=False)

    # publish_post should NOT be called because slot was skipped
    assert mock_publish.call_count == 0


def test_dedupe_fail_closed_on_auth_query_error(monkeypatch):
    """When the authenticated WordPress query fails (non-200 or exception), scheduler fails closed."""
    # Simulate API failure returning 'unknown'
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: "unknown")

    mock_publish = MagicMock()
    monkeypatch.setattr("schedule_day.publish_post", mock_publish)

    with pytest.raises(SystemExit) as exc_info:
        run_scheduler(window="morning", dry_run=False)

    assert exc_info.value.code == 1
    assert mock_publish.call_count == 0


def test_get_existing_slots_parses_meta_and_dates(monkeypatch):
    """Test that get_existing_slots parses post metadata and dates correctly."""
    today_str = datetime.now(IST).strftime("%Y-%m-%d")
    mock_response = MagicMock()
    mock_response.status_code = 200
    mock_response.json.return_value = [
        {
            "id": 101,
            "title": {"rendered": "What to Read Today"},
            "date": f"{today_str}T06:00:00",
            "link": "https://thehindu.club/what-to-read/",
            "status": "future",
            "meta": {"thc_slot": f"{today_str}_0600"},
        },
        {
            "id": 102,
            "title": {"rendered": "Old Post from Yesterday"},
            "date": "2026-10-20T06:00:00",
            "link": "https://thehindu.club/old-post/",
            "status": "publish",
            "meta": {"thc_slot": "2026-10-20_0600"},
        },
    ]

    monkeypatch.setattr("requests.get", lambda *args, **kwargs: mock_response)
    res = get_existing_slots(today_str, base_url="https://test.thehindu.club", username="admin", app_password="pwd")

    assert isinstance(res, dict)
    assert f"{today_str}_0600" in res["slots"]
    assert "2026-10-20_0600" in res["slots"]
    # Only today's post should be in res["posts"]
    assert len(res["posts"]) == 1
    assert res["posts"][0]["id"] == 101


# ---------------------------------------------------------------------------
# 2. Skip When There Is No Source Tests (Never Write Filler)
# ---------------------------------------------------------------------------

def test_skip_when_no_source_available(monkeypatch):
    """When external feeds return empty lists, slot generator returns None and is skipped."""
    # Mock feeds to return empty
    monkeypatch.setattr("schedule_day.fetch_the_hindu_editorials", lambda: [])
    monkeypatch.setattr("schedule_day.fetch_ie_editorials", lambda: [])
    monkeypatch.setattr("schedule_day.fetch_hindi_editorial_articles", lambda **kwargs: [])

    now = datetime.now(IST)
    result = generate_slot_0600_what_to_read(now, dry_run=False)
    assert result is None

    result_edit = generate_slot_0730_editorial_1(now, dry_run=False)
    assert result_edit is None


# ---------------------------------------------------------------------------
# 3. Daily Quiz Bot Uses ONLY Same-Day Posts Tests
# ---------------------------------------------------------------------------

def test_quiz_skips_when_no_today_posts(monkeypatch):
    """The quiz bot must skip and log if no posts are available for today yet."""
    now = datetime.now(IST)
    # Empty today_posts
    result = generate_slot_1300_daily_quiz(now, today_posts=[], dry_run=False)
    assert result is None


def test_quiz_generates_when_today_posts_exist(monkeypatch):
    """The quiz bot generates MCQs strictly referencing today's posts."""
    now = datetime.now(IST)
    today_posts = [
        {"title": "The Hindu Editorial Analysis: Fiscal Federalism", "link": "https://thehindu.club/editorial-1/"},
        {"title": "PIB Prelims Fact Sheet: Critical Minerals", "link": "https://thehindu.club/pib-1/"},
    ]

    # Mock AI generation response
    mock_ai_output = "<h2>10-MCQ Quiz</h2><ol><li>Question 1 on Fiscal Federalism...</li></ol>"
    monkeypatch.setattr("schedule_day.generate_text", lambda *args, **kwargs: mock_ai_output)

    result = generate_slot_1300_daily_quiz(now, today_posts=today_posts, dry_run=False)
    assert result is not None
    assert "Daily UPSC Prelims Quiz" in result["title"]
    assert len(result["sources"]) == 2
    assert "Fiscal Federalism" in result["sources"][0]["title"]
    assert "source-references" in result["content"]


# ---------------------------------------------------------------------------
# 4. Budget Cap Stops Generation Tests
# ---------------------------------------------------------------------------

def test_budget_cap_stops_generation(monkeypatch):
    """When daily expenditure meets or exceeds DAILY_AI_BUDGET_USD, generation stops."""
    monkeypatch.setenv("DAILY_AI_BUDGET_USD", "1.00")

    # Set accumulated cost to $1.05
    reset_daily_ai_cost(1.05)
    assert is_daily_budget_exceeded() is True

    # Try running the scheduler
    today_str = datetime.now(IST).strftime("%Y-%m-%d")
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: {"slots": set(), "posts": []})
    mock_publish = MagicMock()
    monkeypatch.setattr("schedule_day.publish_post", mock_publish)

    run_scheduler(slot_filter=f"{today_str}_0600", dry_run=False)

    # Because budget cap was exceeded, slot generation must be aborted
    assert mock_publish.call_count == 0

    # Reset cost back to 0.0
    reset_daily_ai_cost(0.0)
    assert is_daily_budget_exceeded() is False


# ---------------------------------------------------------------------------
# 5. Telegram Broadcast Safeguard Tests
# ---------------------------------------------------------------------------

def test_telegram_suppresses_drafts_and_future_posts(monkeypatch):
    """Ensure drafts and future posts are NEVER broadcast to Telegram."""
    monkeypatch.setenv("TELEGRAM_ENABLED", "true")
    monkeypatch.setenv("TELEGRAM_BOT_TOKEN", "mock_bot_token_12345")

    mock_post = MagicMock()
    monkeypatch.setattr("requests.post", mock_post)

    # 1. Draft post
    res_draft = send_to_telegram(title="Test Draft Post", url="https://thehindu.club/draft-post/", status="draft")
    assert res_draft is False
    assert mock_post.call_count == 0

    # 2. Future post
    res_future = send_to_telegram(title="Test Future Post", url="https://thehindu.club/future-post/", status="future")
    assert res_future is False
    assert mock_post.call_count == 0


def test_telegram_allows_publish_status(monkeypatch):
    """Ensure published posts trigger Telegram push when enabled."""
    monkeypatch.setattr("telegram_sharer.TELEGRAM_ENABLED", True)
    monkeypatch.setattr("telegram_sharer.TELEGRAM_BOT_TOKEN", "123456:ABC-DEF")

    mock_resp = MagicMock()
    mock_resp.json.return_value = {"ok": True}
    monkeypatch.setattr("requests.post", lambda *args, **kwargs: mock_resp)

    res_live = send_to_telegram(title="Live Post", url="https://thehindu.club/live-post/", status="publish")
    assert res_live is True


# ---------------------------------------------------------------------------
# 6. Source References & HTML Structure
# ---------------------------------------------------------------------------

def test_render_source_references_html():
    """Verify that source references HTML creates accessible backlinks."""
    sources = [
        {"title": "The Hindu Editorial: Fiscal Ties", "link": "https://www.thehindu.com/editorial/1", "paper": "The Hindu"},
        {"title": "PIB Press Release: Tax Devolution", "link": "https://pib.gov.in/release/2", "paper": "PIB"},
    ]
    html_block = render_source_references_html(sources)

    assert "source-references" in html_block
    assert "https://www.thehindu.com/editorial/1" in html_block
    assert "The Hindu Editorial: Fiscal Ties" in html_block
    assert "https://pib.gov.in/release/2" in html_block
    assert "Press Information Bureau" not in html_block or "PIB" in html_block


# ---------------------------------------------------------------------------
# 7. Health Check (<12 Slots Alert, No Auto-Repair)
# ---------------------------------------------------------------------------

def test_check_daily_health_passes_when_at_least_12_slots(monkeypatch):
    """When 12 or more slots are detected, health check returns True."""
    mock_slots = {f"2026-10-26_{i:02d}00" for i in range(12)}
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: {"slots": mock_slots, "posts": []})

    result = check_daily_health("2026-10-26")
    assert result is True


def test_check_daily_health_fails_when_under_12_slots(monkeypatch):
    """When under 12 slots are detected, health check returns False and logs alert without auto-repair."""
    mock_slots = {f"2026-10-26_{i:02d}00" for i in range(8)}
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: {"slots": mock_slots, "posts": []})

    mock_incident = MagicMock()
    monkeypatch.setattr("schedule_day.log_incident", mock_incident)

    result = check_daily_health("2026-10-26")
    assert result is False
    assert mock_incident.call_count >= 1
    assert "Health Check Alert" in mock_incident.call_args[0][1]


def test_check_daily_health_fail_closed_on_unknown(monkeypatch):
    """When WP query fails, health check fails closed (returns False)."""
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: "unknown")

    result = check_daily_health("2026-10-26")
    assert result is False



# ---------------------------------------------------------------------------
# 8. Step A3: Catch-up & Elimination of "Missed schedule"
# ---------------------------------------------------------------------------

def test_slot_run_past_time_creates_publish_status(monkeypatch):
    """When schedule_day runs and slot time is in the past for today, status is publish directly (not future)."""
    import schedule_day
    monkeypatch.setattr("schedule_day.AUTO_PUBLISH", True)
    now_simulated = datetime(2026, 10, 31, 16, 0, tzinfo=IST)

    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: {"slots": set(), "types": set(), "posts": []})
    mock_publish = MagicMock(return_value={"id": 999, "url": "https://thehindu.club/test-post/"})
    monkeypatch.setattr("schedule_day.publish_post", mock_publish)

    mock_gen = lambda *args, **kwargs: {
        "title": "The Hindu Editorial Analysis: 31 October 2026",
        "content": "<p>Analysis</p>",
        "categories": ["Editorial Analysis"],
        "tags": ["UPSC"],
        "sources": [{"title": "Editorial", "link": "https://www.thehindu.com/test"}],
        "cost": 0.0,
    }

    new_registry = []
    for item in schedule_day.SLOTS_REGISTRY:
        if item[0] == "07:30":
            new_registry.append((item[0], item[1], item[2], item[3], mock_gen, item[5]))
        else:
            new_registry.append(item)
    monkeypatch.setattr("schedule_day.SLOTS_REGISTRY", new_registry)

    run_scheduler(slot_filter="2026-10-31_0730", dry_run=False, now_dt=now_simulated)

    assert mock_publish.call_count == 1
    call_kwargs = mock_publish.call_args[1]
    assert call_kwargs["status"] == "publish", f"Expected 'publish' for past slot, got {call_kwargs['status']}"
    assert call_kwargs["date"] == "2026-10-31T07:30:00"


def test_start_of_run_sweeper_publishes_past_future_posts(monkeypatch):
    """Sweeper finds past posts with status=future and thc_slot, and updates them to publish."""
    now_simulated = datetime(2026, 10, 31, 12, 0, tzinfo=IST)

    mock_future_posts = [
        # Past post with thc_slot -> should be published
        {
            "id": 101,
            "title": {"rendered": "Missed Morning Post"},
            "date": "2026-10-31T08:30:00",
            "status": "future",
            "meta": {"thc_slot": "2026-10-31_0830"},
        },
        # Future post with thc_slot (14:30 > 12:00) -> should NOT be published
        {
            "id": 102,
            "title": {"rendered": "Upcoming Afternoon Post"},
            "date": "2026-10-31T14:30:00",
            "status": "future",
            "meta": {"thc_slot": "2026-10-31_1430"},
        },
        # Past post without thc_slot -> should NOT be touched
        {
            "id": 103,
            "title": {"rendered": "User Scheduled Post"},
            "date": "2026-10-31T07:00:00",
            "status": "future",
            "meta": {},
        },
    ]

    mock_get = MagicMock()
    mock_get.return_value.status_code = 200
    mock_get.return_value.json.return_value = mock_future_posts

    mock_post = MagicMock()
    mock_post.return_value.status_code = 200

    monkeypatch.setattr("schedule_day.requests.get", mock_get)
    monkeypatch.setattr("schedule_day.requests.post", mock_post)

    from schedule_day import sweep_and_publish_missed_schedule
    swept = sweep_and_publish_missed_schedule(
        now_ist=now_simulated,
        base_url="https://thehindu.club",
        username="admin",
        app_password="pwd",
        dry_run=False,
    )

    assert swept == 1
    assert mock_post.call_count == 1
    post_url = mock_post.call_args[0][0]
    post_payload = mock_post.call_args[1]["json"]
    assert post_url.endswith("/posts/101")
    assert post_payload == {"status": "publish"}


def test_dry_run_simulated_1600_ist_catches_up_missing_morning_and_midday_slots(monkeypatch, capsys):
    """Running scheduler at 16:00 IST with evening window auto-catches up missing earlier slots."""
    now_simulated = datetime(2026, 10, 31, 16, 0, tzinfo=IST)
    monkeypatch.setattr("schedule_day.get_existing_slots", lambda d: {"slots": set(), "types": set(), "posts": []})

    # Run evening window at 16:00 IST (simulated)
    run_scheduler(window="evening", dry_run=True, now_dt=now_simulated)
    captured = capsys.readouterr().out

    # Should detect earlier morning and midday slots as missed and queue them
    assert "[AUTO-CATCHUP] Missed earlier slot detected: [06:00] What to Read" in captured
    assert "[AUTO-CATCHUP] Missed earlier slot detected: [07:30] Editorial Analysis 1" in captured
    assert "[AUTO-CATCHUP] Missed earlier slot detected: [13:00] Daily Quiz (10 MCQs)" in captured


def test_cron_2330_utc_generates_correct_next_day_ist_date():
    """Verify 23:30 UTC corresponds to 05:00 IST of the next calendar day."""
    utc_time = datetime(2026, 10, 31, 23, 30, 0, tzinfo=timezone.utc)
    ist_time = utc_time.astimezone(IST)

    assert ist_time.hour == 5
    assert ist_time.minute == 0
    assert ist_time.strftime("%Y-%m-%d") == "2026-11-01"
