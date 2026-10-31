"""
tests/test_recategorise_posts.py - Unit tests for post recategorisation and meta migration script (B5)
"""

from unittest.mock import MagicMock, patch
from scripts.recategorise_posts import recategorise_posts


def test_dry_run_changes_nothing():
    """Verify that --dry-run (default) performs 0 HTTP POST requests."""
    mock_posts = [
        {
            "id": 101,
            "title": {"rendered": "The Hindu Editorial Analysis: 20 October 2026"},
            "categories": [99],  # Old or missing category
            "meta": {},          # Missing thc_type
        },
        {
            "id": 102,
            "title": {"rendered": "Daily UPSC Prelims Quiz: 20 October 2026"},
            "categories": [],
            "meta": {},
        },
    ]

    with patch("scripts.recategorise_posts.requests.post") as mock_post:
        res = recategorise_posts(
            base_url="https://thehindu.club",
            username="admin",
            app_password="pwd",
            execute=False,
            mock_posts=mock_posts,
        )

        assert res["status"] == "success"
        assert res["updated"] == 2
        assert res["untouched"] == 0
        assert res["mode"] == "dry_run"
        # Zero HTTP POST calls made in dry-run
        assert mock_post.call_count == 0


def test_execute_updates_categories_and_meta():
    """Verify that --execute updates both category IDs and thc_type meta via WP REST API."""
    mock_posts = [
        {
            "id": 501,
            "title": {"rendered": "The Hindu Editorial Analysis: 20 October 2026"},
            "categories": [],
            "meta": {},
        },
        {
            "id": 502,
            "title": {"rendered": "Daily UPSC Prelims Quiz: 20 October 2026"},
            "categories": [],
            "meta": {},
        },
    ]

    mock_resp = MagicMock()
    mock_resp.status_code = 200

    with patch("scripts.recategorise_posts.requests.post", return_value=mock_resp) as mock_post:
        res = recategorise_posts(
            base_url="https://thehindu.club",
            username="admin",
            app_password="pwd",
            execute=True,
            mock_posts=mock_posts,
        )

        assert res["status"] == "success"
        assert res["updated"] == 2
        assert mock_post.call_count == 2

        # Check call 1 for editorial post
        call1_url = mock_post.call_args_list[0][0][0]
        call1_payload = mock_post.call_args_list[0][1]["json"]
        assert call1_url.endswith("/posts/501")
        assert 1 in call1_payload["categories"]  # Category 1 = Editorial Analysis
        assert call1_payload["meta"]["thc_type"] == "editorial_1"

        # Check call 2 for quiz post
        call2_url = mock_post.call_args_list[1][0][0]
        call2_payload = mock_post.call_args_list[1][1]["json"]
        assert call2_url.endswith("/posts/502")
        assert 3 in call2_payload["categories"]  # Category 3 = Daily Quiz
        assert call2_payload["meta"]["thc_type"] == "quiz"


def test_posts_already_in_correct_section_are_untouched():
    """Verify that posts with existing thc_type and matching primary category are untouched."""
    mock_posts = [
        {
            "id": 901,
            "title": {"rendered": "The Hindu Editorial Analysis: 31 October 2026"},
            "categories": [1],  # Already has Editorial Analysis (ID 1)
            "meta": {"thc_type": "editorial_1"},
        },
        {
            "id": 902,
            "title": {"rendered": "Daily UPSC Prelims Quiz: 31 October 2026"},
            "categories": [3],  # Already has Daily Quiz (ID 3)
            "meta": {"thc_type": "quiz"},
        },
    ]

    with patch("scripts.recategorise_posts.requests.post") as mock_post:
        res = recategorise_posts(
            base_url="https://thehindu.club",
            username="admin",
            app_password="pwd",
            execute=True,
            mock_posts=mock_posts,
        )

        assert res["status"] == "success"
        assert res["updated"] == 0
        assert res["untouched"] == 2
        # Zero HTTP POST calls because posts are already canonical
        assert mock_post.call_count == 0
