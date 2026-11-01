from datetime import datetime, timezone, timedelta
"""
tests/test_deduplication.py - Unit tests proving slot & type deduplication architecture (T4 & Entry 10 A2)
"""

import pytest
from datetime import datetime, timezone, timedelta
from unittest.mock import MagicMock, patch

now_ist = datetime.now(timezone(timedelta(hours=5, minutes=30)))
TODAY = now_ist.strftime("%Y-%m-%d")
TODAY_TITLE = f"{now_ist.day} {now_ist.strftime('%B %Y')}"

from scripts.wp_publisher import publish_post, find_existing_post, classify_post_type


@pytest.fixture(autouse=True)
def freeze_today():
    """Freeze today's IST date to 2026-10-31 so deduplication tests pass on any calendar date."""
    with patch("scripts.wp_publisher.get_now_ist", return_value=datetime(2026, 10, 31, 12, 0, tzinfo=timezone(timedelta(hours=5, minutes=30)))):
        yield



def test_two_runs_for_same_edition_date_create_only_one_post():
    """
    T4 Proof: Verify that two consecutive runs/retries for the same edition date
    create exactly one post in WordPress and skip the second run.
    """
    existing_posts = []

    def mock_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        resp.json.return_value = list(existing_posts)
        return resp

    def mock_post(url, headers=None, json=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 201
        new_post = {
            "id": 5279,
            "link": "https://thehindu.club/what-to-read-today-25-october-2026/",
            "status": json.get("status", "draft"),
            "title": {"rendered": json.get("title", "")},
            "date": json.get("date", "2026-10-25T06:30:00"),
            "meta": json.get("meta", {}),
        }
        existing_posts.append(new_post)
        resp.json.return_value = new_post
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get):
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post) as p_post:
                    # Run 1: First attempt creates the post
                    res1 = publish_post(
                        title="What to Read in The Hindu Today — 25 October 2026",
                        content="<p>Edition content 1</p>",
                        is_draft=True,
                        meta={"thc_slot": "2026-10-25_0600", "thc_type": "what_to_read"}
                    )
                    assert res1["id"] == 5279
                    assert p_post.call_count == 1

                    # Run 2: Second attempt (retry or duplicate cycle) for the same edition date
                    res2 = publish_post(
                        title="What to Read in The Hindu Today — 25 October 2026",
                        content="<p>Edition content 2</p>",
                        is_draft=True,
                        meta={"thc_slot": "2026-10-25_0600", "thc_type": "what_to_read"}
                    )
                    # Deduplication guard caught it!
                    assert res2["id"] == 5279
                    assert res2.get("action") == "skipped_duplicate"

                    # Crucial assertion: requests.post was NOT called a second time!
                    assert p_post.call_count == 1


def test_a2_proof_a_editorials_1_2_3_all_get_created_on_same_date():
    """
    Entry 10 A2 Proof (a):
    Editorial Analysis 1, 2, and 3 on the same date all get created without being
    falsely collapsed or killed as duplicates.
    """
    existing_posts = []

    def mock_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        resp.json.return_value = list(existing_posts)
        return resp

    def mock_post(url, headers=None, json=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 201
        pid = 6000 + len(existing_posts)
        new_post = {
            "id": pid,
            "link": f"https://thehindu.club/post-{pid}/",
            "status": json.get("status", "publish"),
            "title": {"rendered": json.get("title", "")},
            "date": json.get("date", f"{TODAY}T07:30:00"),
            "meta": json.get("meta", {}),
        }
        existing_posts.append(new_post)
        resp.json.return_value = new_post
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get):
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post) as p_post:
                    # Editorial 1
                    e1 = publish_post(
                        title=f"The Hindu Editorial Analysis: Supreme Court Privacy Verdict ({TODAY_TITLE})",
                        content="<p>Analysis 1</p>",
                        meta={"thc_slot": f"{TODAY}_0730", "thc_type": "editorial_1"}
                    )
                    assert e1["id"] == 6000

                    # Editorial 2
                    e2 = publish_post(
                        title=f"The Hindu Editorial Analysis #2: Semiconductor Supply Chains ({TODAY_TITLE})",
                        content="<p>Analysis 2</p>",
                        meta={"thc_slot": f"{TODAY}_0830", "thc_type": "editorial_2"}
                    )
                    assert e2["id"] == 6001

                    # Editorial 3
                    e3 = publish_post(
                        title=f"The Indian Express Editorial Analysis: Fiscal Federalism Reforms ({TODAY_TITLE})",
                        content="<p>Analysis 3</p>",
                        meta={"thc_slot": f"{TODAY}_1600", "thc_type": "editorial_3"}
                    )
                    assert e3["id"] == 6002

                    # All 3 were created successfully on the same date!
                    assert p_post.call_count == 3
                    assert len(existing_posts) == 3


def test_a2_proof_b_pib1_pib2_quiz_recap_all_get_created():
    """
    Entry 10 A2 Proof (b):
    PIB 1, PIB 2, Quiz, and Recap on one date all get created without being collapsed into 'other'.
    """
    existing_posts = []

    def mock_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        resp.json.return_value = list(existing_posts)
        return resp

    def mock_post(url, headers=None, json=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 201
        pid = 7000 + len(existing_posts)
        new_post = {
            "id": pid,
            "link": f"https://thehindu.club/post-{pid}/",
            "status": json.get("status", "publish"),
            "title": {"rendered": json.get("title", "")},
            "date": json.get("date", f"{TODAY}T10:30:00"),
            "meta": json.get("meta", {}),
        }
        existing_posts.append(new_post)
        resp.json.return_value = new_post
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get):
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post) as p_post:
                    # PIB 1 (Morning)
                    r_pib1 = publish_post(
                        title="PIB 5-Minute Prelims Fact Sheet (Morning Edition): {TODAY_TITLE}",
                        content="<p>PIB Morning</p>",
                        meta={"thc_slot": f"{TODAY}_1030", "thc_type": "pib_1"}
                    )
                    assert r_pib1["id"] == 7000

                    # PIB 2 (Afternoon/Evening)
                    r_pib2 = publish_post(
                        title="PIB 5-Minute Prelims Fact Sheet (Afternoon Edition): {TODAY_TITLE}",
                        content="<p>PIB Afternoon</p>",
                        meta={"thc_slot": f"{TODAY}_1430", "thc_type": "pib_2"}
                    )
                    assert r_pib2["id"] == 7001

                    # Quiz
                    r_quiz = publish_post(
                        title="Daily UPSC Prelims Quiz (10 MCQs): {TODAY_TITLE} | Testing Today's Current Affairs",
                        content="<p>Quiz 10 MCQs</p>",
                        meta={"thc_slot": f"{TODAY}_1300", "thc_type": "quiz"}
                    )
                    assert r_quiz["id"] == 7002

                    # Recap
                    r_recap = publish_post(
                        title="Evening Current Affairs & Editorial Recap (10 Key Facts): {TODAY_TITLE}",
                        content="<p>Evening Recap</p>",
                        meta={"thc_slot": f"{TODAY}_2200", "thc_type": "evening_recap"}
                    )
                    assert r_recap["id"] == 7003

                    # All 4 were created distinctly!
                    assert p_post.call_count == 4
                    assert len(existing_posts) == 4


def test_a2_proof_c_running_same_window_twice_creates_nothing_new():
    """
    Entry 10 A2 Proof (c):
    Running the same window twice creates nothing new on the second pass.
    """
    existing_posts = []

    def mock_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        resp.json.return_value = list(existing_posts)
        return resp

    def mock_post(url, headers=None, json=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 201
        pid = 8000 + len(existing_posts)
        new_post = {
            "id": pid,
            "link": f"https://thehindu.club/post-{pid}/",
            "status": json.get("status", "future"),
            "title": {"rendered": json.get("title", "")},
            "date": json.get("date", f"{TODAY}T06:00:00"),
            "meta": json.get("meta", {}),
        }
        existing_posts.append(new_post)
        resp.json.return_value = new_post
        return resp

    window_slots = [
        (f"What to Read Today: {TODAY_TITLE}", f"{TODAY}_0600", "what_to_read"),
        (f"Editorial Reading Plan: {TODAY_TITLE}", f"{TODAY}_0630", "reading_plan"),
        (f"Daily Current Affairs Digest: {TODAY_TITLE}", f"{TODAY}_0700", "current_affairs"),
    ]

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get):
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post) as p_post:
                    # Pass 1: Initial window execution
                    for title, slot_id, slot_type in window_slots:
                        res = publish_post(title=title, content="<p>Content</p>", meta={"thc_slot": slot_id, "thc_type": slot_type})
                        assert res.get("action") != "skipped_duplicate"

                    assert p_post.call_count == 3
                    assert len(existing_posts) == 3

                    # Pass 2: Re-running the exact same window
                    for title, slot_id, slot_type in window_slots:
                        res = publish_post(title=title, content="<p>Content</p>", meta={"thc_slot": slot_id, "thc_type": slot_type})
                        assert res.get("action") == "skipped_duplicate"
                        assert res.get("skipped_duplicate") is True

                    # requests.post count MUST REMAIN 3! Zero new posts created.
                    assert p_post.call_count == 3


def test_a2_proof_d_query_with_120_posts_that_day_still_finds_match():
    """
    Entry 10 A2 Proof (d):
    A query with 120 posts that day paginates properly and still finds the match on page 2.
    """
    # Create 120 dummy posts for {TODAY_TITLE}
    posts_120 = []
    for i in range(1, 121):
        posts_120.append({
            "id": 9000 + i,
            "title": {"rendered": f"Historical Archive Digest #{i} - 31 October 2026"},
            "date": f"{TODAY}T12:00:00",
            "status": "publish",
            "meta": {
                "thc_slot": f"{TODAY}_{i:04d}",
                "thc_type": f"type_{i}",
            }
        })

    # Put our target match in page 2 (item 115)
    posts_120[114]["meta"]["thc_slot"] = f"{TODAY}_0730"
    posts_120[114]["meta"]["thc_type"] = "editorial_1"
    posts_120[114]["title"]["rendered"] = f"The Hindu Editorial Analysis: Target Slot ({TODAY_TITLE})"

    def mock_paginated_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        page = params.get("page", 1)
        per_page = params.get("per_page", 100)
        start_idx = (page - 1) * per_page
        end_idx = start_idx + per_page
        page_items = posts_120[start_idx:end_idx]
        resp.json.return_value = page_items
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_paginated_get):
                # Search for target slot 2026-10-31_0730
                match = find_existing_post(
                    title=f"The Hindu Editorial Analysis: Target Slot ({TODAY_TITLE})",
                    edition_date=f"{TODAY}",
                    thc_slot=f"{TODAY}_0730",
                    thc_type="editorial_1",
                )

                assert match is not None
                assert match["id"] == 9115
                assert match["action"] == "skipped_duplicate"
                assert match["skipped_duplicate"] is True



def test_find_existing_post_catches_duplicate_draft_by_title():
    """
    Entry 15: find_existing_post must search across publish, draft, future, pending
    and flag duplicates by normalized title.
    """
    mock_draft = {
        "id": 9991,
        "link": "https://thehindu.club/?p=9991",
        "status": "draft",
        "title": {"rendered": "Editorial Reading Plan — 30 October 2026"},
        "date": "2026-10-30T06:00:00",
        "meta": {},
    }

    def mock_get(url, headers=None, params=None, timeout=None):
        resp = MagicMock()
        resp.status_code = 200
        # If status matches draft, return the mock draft
        if params and params.get("status") == "draft":
            resp.json.return_value = [mock_draft]
        else:
            resp.json.return_value = []
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get):
                existing = find_existing_post("Editorial Reading Plan — 30 October 2026")
                assert existing is not None
                assert existing["id"] == 9991
                assert existing["status"] == "draft"
                assert existing["action"] == "skipped_duplicate"
