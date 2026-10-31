"""
tests/test_deduplication.py - Unit test proving two runs for same edition date create one post (T4)
"""

from unittest.mock import MagicMock, patch
from scripts.wp_publisher import publish_post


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
        }
        existing_posts.append(new_post)
        resp.json.return_value = new_post
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.requests.get", side_effect=mock_get) as p_get:
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post) as p_post:
                    # Run 1: First attempt creates the post
                    res1 = publish_post(
                        title="What to Read in The Hindu Today — 25 October 2026",
                        content="<p>Edition content 1</p>",
                        is_draft=True,
                    )
                    assert res1["id"] == 5279
                    assert p_post.call_count == 1

                    # Run 2: Second attempt (retry or duplicate cycle) for the same edition date
                    res2 = publish_post(
                        title="What to Read in The Hindu Today — 25 October 2026",
                        content="<p>Edition content 2</p>",
                        is_draft=True,
                    )
                    # Deduplication guard caught it!
                    assert res2["id"] == 5279
                    assert res2.get("action") == "skipped_duplicate"

                    # Crucial assertion: requests.post was NOT called a second time!
                    assert p_post.call_count == 1

