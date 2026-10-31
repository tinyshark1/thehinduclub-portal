"""
tests/test_post_dates.py - Unit tests for correct post edition dates (T3)
"""

from unittest.mock import MagicMock, patch
from scripts.wp_publisher import publish_post, extract_edition_date_from_title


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

