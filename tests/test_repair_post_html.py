import pytest
from unittest.mock import MagicMock, patch
from scripts.repair_post_html import repair_posts, fetch_posts, update_post_content


def test_fetch_posts_mocked():
    mock_resp = MagicMock()
    mock_resp.json.return_value = [{"id": 1, "title": {"rendered": "Test"}}]
    mock_resp.raise_for_status.return_value = None

    with patch("requests.get", return_value=mock_resp):
        posts = fetch_posts("https://example.com", {"Auth": "test"}, status="publish", per_page=10)
        assert len(posts) == 1
        assert posts[0]["id"] == 1


def test_update_post_content_mocked():
    mock_resp = MagicMock()
    mock_resp.raise_for_status.return_value = None

    with patch("requests.post", return_value=mock_resp):
        res = update_post_content("https://example.com", {"Auth": "test"}, 123, "<p>clean</p>")
        assert res is True


def test_repair_posts_dry_run_does_not_call_post():
    mock_posts = [
        {
            "id": 101,
            "title": {"rendered": "Unclosed Post"},
            "content": {"raw": "<div><strong>Unclosed content<p>Next paragraph</p>"},
        },
        {
            "id": 102,
            "title": {"rendered": "Clean Post"},
            "content": {"raw": "<p>Already balanced</p>"},
        }
    ]

    with patch("scripts.repair_post_html._clean_base_url", return_value="https://test.local"), \
         patch("scripts.repair_post_html._get_auth_header", return_value={"Auth": "ok"}), \
         patch("scripts.repair_post_html.fetch_posts", return_value=mock_posts), \
         patch("scripts.repair_post_html.update_post_content") as mock_update:

        summary = repair_posts(dry_run=True, per_page=10, status="publish")
        assert summary["scanned"] == 2
        assert summary["needs_repair"] == 1
        assert summary["repaired"] == 0
        mock_update.assert_not_called()


def test_repair_posts_execute_calls_post():
    mock_posts = [
        {
            "id": 101,
            "title": {"rendered": "Unclosed Post"},
            "content": {"raw": "<div><strong>Unclosed content<p>Next paragraph</p>"},
        }
    ]

    with patch("scripts.repair_post_html._clean_base_url", return_value="https://test.local"), \
         patch("scripts.repair_post_html._get_auth_header", return_value={"Auth": "ok"}), \
         patch("scripts.repair_post_html.fetch_posts", return_value=mock_posts), \
         patch("scripts.repair_post_html.update_post_content", return_value=True) as mock_update:

        summary = repair_posts(dry_run=False, per_page=10, status="publish")
        assert summary["scanned"] == 1
        assert summary["needs_repair"] == 1
        assert summary["repaired"] == 1
        mock_update.assert_called_once()
