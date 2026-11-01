import os
import sys
from pathlib import Path

# Set dummy WP_URL before importing config
os.environ["WP_URL"] = "https://thehindu.club"

REPO_ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(REPO_ROOT / "scripts"))

from recategorise_posts import (
    recategorise_posts,
    is_dead_job_post,
    is_non_daily_post,
    DEAD_JOB_IDS,
    PAGE_TOOL_IDS,
)


def test_is_dead_job_post_detection():
    """Verify dead job notification detection by ID, title, slug, and category."""
    # By ID
    assert is_dead_job_post({"id": 104, "title": "Some Job"})[0] is True
    assert is_dead_job_post({"id": 17, "title": "Other"})[0] is True

    # By Title
    assert is_dead_job_post({"id": 999, "title": "Latest Government Job Notifications: 20 October 2026"})[0] is True
    assert is_dead_job_post({"id": 999, "title": "Active Vacancies in Central Ministries"})[0] is True
    assert is_dead_job_post({"id": 999, "title": "Sarkari Naukri Alerts 2026"})[0] is True

    # By Slug
    assert is_dead_job_post({"id": 999, "title": "Alert", "slug": "latest-government-job-notifications-oct-20"})[0] is True
    assert is_dead_job_post({"id": 999, "title": "Alert", "slug": "job-notification-2026"})[0] is True

    # By Category ID mapping
    cat_id_to_name = {99: "government-jobs"}
    assert is_dead_job_post({"id": 999, "title": "Alert", "categories": [99]}, cat_id_to_name=cat_id_to_name)[0] is True

    # Non-job post
    assert is_dead_job_post({"id": 5304, "title": "The Hindu Editorial Analysis: 30 October 2026"})[0] is False


def test_is_non_daily_post_detection():
    """Verify detection of static pages, interactive tools, and non-daily posts."""
    # By ID
    assert is_non_daily_post({"id": 21, "title": "About The Hindu Club"})[0] is True
    assert is_non_daily_post({"id": 20, "title": "Government Exam Age Calculator"})[0] is True
    assert is_non_daily_post({"id": 19, "title": "SSC CGL & CHSL Typing Test Simulator (DEST 2026)"})[0] is True

    # By Slug
    assert is_non_daily_post({"id": 999, "slug": "about-us", "title": "About"})[0] is True
    assert is_non_daily_post({"id": 999, "slug": "typing-test", "title": "Typing Test"})[0] is True
    assert is_non_daily_post({"id": 999, "slug": "age-calculator", "title": "Age Calculator"})[0] is True

    # By Missing Edition Date in Title
    assert is_non_daily_post({"id": 999, "title": "General UPSC Strategy Guide Without Date"})[0] is True

    # Valid daily post with edition date
    assert is_non_daily_post({"id": 5304, "title": "The Hindu Editorial Analysis: 30 October 2026"})[0] is False


def test_recategorise_posts_skip_rules_and_duplicates():
    """
    Test recategorise_posts end-to-end on simulated dataset:
    - Dead jobs skipped & added to trash list
    - Static pages / tools skipped & added to trash list
    - Duplicate daily posts for same date/slot deduplicated (oldest kept, newer sent to trash)
    - Valid daily posts updated
    """
    mock_posts = [
        # Dead job posts
        {"id": 104, "title": "Latest Government Job Notifications: 20 October 2026", "slug": "latest-government-job-notifications-20-october-2026"},
        {"id": 94, "title": "Latest Government Job Notifications: 20 October 2026", "slug": "latest-government-job-notifications-20-october-2026-2"},
        {"id": 89, "title": "Latest Government Job Notifications: 19 October 2026", "slug": "latest-government-job-notifications-19-october-2026"},

        # Static pages & tools
        {"id": 21, "title": "About The Hindu Club", "slug": "about"},
        {"id": 20, "title": "Government Exam Age Calculator & Statutory Cutoff Reckoner", "slug": "age-calculator"},
        {"id": 19, "title": "SSC CGL & CHSL Typing Test Simulator (DEST 2026)", "slug": "typing-test"},

        # Triplicate daily posts for 25 October 2026 What to Read
        {"id": 5276, "title": "What to Read in The Hindu Today — 25 October 2026", "categories": [], "meta": {}},
        {"id": 5278, "title": "What to Read in The Hindu Today — 25 October 2026", "categories": [], "meta": {}},
        {"id": 5279, "title": "What to Read in The Hindu Today — 25 October 2026", "categories": [], "meta": {}},

        # Canonical distinct daily posts
        {"id": 5304, "title": "The Hindu Editorial Analysis: 30 October 2026 | Key Takeaways", "categories": [], "meta": {}},
        {"id": 5302, "title": "Daily Current Affairs: 30 October 2026 | UPSC, SSC", "categories": [], "meta": {}},
    ]

    res = recategorise_posts(execute=False, mock_posts=mock_posts)
    assert res["status"] == "success"
    assert res["total_posts"] == 11

    # Check trash list
    trash_ids = {item["id"] for item in res["trash_list"]}
    # All 3 dead jobs must be in trash
    assert {104, 94, 89}.issubset(trash_ids)
    # All 3 static pages must be in trash
    assert {21, 20, 19}.issubset(trash_ids)
    # The duplicate posts 5278 and 5279 must be in trash, but NOT 5276
    assert 5278 in trash_ids
    assert 5279 in trash_ids
    assert 5276 not in trash_ids

    # 3 jobs + 3 pages + 2 duplicates = 8 trash items
    assert res["skipped_to_trash"] == 8
    # 3 canonical daily posts (5276, 5304, 5302)
    assert res["canonical_daily_count"] == 3
    assert res["updated"] == 3



def test_recategorise_posts_duplicate_drafts_report():
    """
    Entry 15: Verify duplicate drafts are flagged against published posts,
    published posts take canonical priority even if draft has lower ID,
    and duplicate_drafts report contains draft ID, title, and published post ID.
    """
    mock_posts = [
        # Published posts
        {
            "id": 5304,
            "status": "publish",
            "title": "Editorial Reading Plan — 30 October 2026",
            "categories": [13],
            "meta": {"thc_type": "editorial_plan"},
        },
        {
            "id": 5310,
            "status": "publish",
            "title": "Daily Current Affairs: 31 October 2026",
            "categories": [11],
            "meta": {"thc_type": "current_affairs"},
        },
        # Draft with lower ID duplicating published 5304
        {
            "id": 5001,
            "status": "draft",
            "title": "Editorial Reading Plan — 30 October 2026",
            "categories": [],
            "meta": {},
        },
        # Draft duplicating published 5310
        {
            "id": 5400,
            "status": "draft",
            "title": "Daily Current Affairs: 31 October 2026",
            "categories": [],
            "meta": {},
        },
        # Legitimate future post without duplicate
        {
            "id": 5500,
            "status": "publish",
            "title": "What to Read Today: 1 November 2026",
            "categories": [],
            "meta": {},
        },
    ]

    res = recategorise_posts(execute=False, mock_posts=mock_posts)
    assert res["status"] == "success"
    assert res["duplicate_drafts_count"] == 2

    draft_ids = {d["id"] for d in res["duplicate_drafts"]}
    assert draft_ids == {5001, 5400}

    # Verify draft 5001 maps to canonical published 5304
    d5001 = next(d for d in res["duplicate_drafts"] if d["id"] == 5001)
    assert d5001["canonical_id"] == 5304
    assert d5001["status"] == "draft"

    # Verify draft 5400 maps to canonical published 5310
    d5400 = next(d for d in res["duplicate_drafts"] if d["id"] == 5400)
    assert d5400["canonical_id"] == 5310
    assert d5400["status"] == "draft"

    # Canonical count must be 3 (5304, 5310, 5500)
    assert res["canonical_daily_count"] == 3
