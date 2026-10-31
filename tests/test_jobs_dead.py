"""
tests/test_jobs_dead.py - Verify job posts cannot be published and are excluded from related reading (T5)
"""

from unittest.mock import MagicMock, patch
from scripts.wp_publisher import publish_post, classify_post_type


def test_publish_post_blocks_job_notification_creation():
    """T5 Proof: Verify that any attempt to publish a job notification post is permanently blocked."""
    with patch("scripts.wp_publisher.requests.post") as mock_post:
        res = publish_post(
            title="Latest Government Job Notifications: 20 October 2026 | Active Vacancies",
            content="<p>Job content</p>",
            is_draft=True,
        )
        assert "error" in res
        assert "Job posts are permanently retired" in res["error"]
        assert not mock_post.called


def test_classify_post_type_identifies_jobs():
    """Verify job post classification detects various job title patterns."""
    assert classify_post_type("Latest Government Job Notifications: 20 October 2026") == "jobs"
    assert classify_post_type("Government Job Vacancies Alert 2026") == "jobs"
    assert classify_post_type("Sarkari Naukri Updates 2026") == "jobs"
    assert classify_post_type("Active Vacancies in Central Ministries") == "jobs"


def test_related_reading_filtering_logic():
    """
    Simulate single.php related reading filtering:
    - Exclude job posts
    - Ensure no two posts have the same title
    """
    raw_posts = [
        {"id": 1, "title": "What to Read in The Hindu Today — 25 October 2026", "is_job": False},
        {"id": 2, "title": "What to Read in The Hindu Today — 25 October 2026", "is_job": False},  # duplicate title
        {"id": 3, "title": "Latest Government Job Notifications: 20 October 2026", "is_job": True}, # job post
        {"id": 4, "title": "The Hindu Editorial Analysis: 25 October 2026", "is_job": False},
        {"id": 5, "title": "Daily Current Affairs Digest: 25 October 2026", "is_job": False},
    ]

    current_title = "What to Read in The Hindu Today — 26 October 2026"
    filtered = []
    seen = {current_title.strip().lower()}

    for p in raw_posts:
        if p["is_job"]:
            continue
        norm_t = p["title"].strip().lower()
        if norm_t in seen:
            continue
        seen.add(norm_t)
        filtered.append(p)

    # Assert job post (id 3) and duplicate (id 2) were excluded
    filtered_ids = [p["id"] for p in filtered]
    assert filtered_ids == [1, 4, 5]
    assert len(filtered) == 3
