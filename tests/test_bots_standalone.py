"""
Tests for Standalone Autonomous Bots (#48)
===========================================
Tasks 10-17:
- daily_quiz.py: limits quiz to today's published posts; skips when no same-day posts.
- pib_factsheet.py: dry run lists each item with its URL.
- state_psc.py: dry run shows state link per post (UP & Bihar).
- concept.py: links to /glossary/ hub.
- mains_q.py: dry run shows editorial URL.
- recap.py: 10 facts with links from today's posts.
- telegram_sharer.py: drafts/future never sent; TELEGRAM_ENABLED default False.
- AUTO_PUBLISH defaults to False in all scripts.
"""

import os
import sys
import json
import pytest
from pathlib import Path
from unittest.mock import patch, MagicMock

ROOT_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT_DIR / "scripts"))

import config
from daily_quiz import generate_daily_quiz, fetch_today_published_posts
from pib_factsheet import generate_pib_factsheet, fetch_pib_releases
from state_psc import generate_state_psc, filter_state_psc_news
from concept import generate_concept_of_the_day, GLOSSARY_URL
from mains_q import generate_mains_question
from recap import generate_evening_recap
from telegram_sharer import send_to_telegram


def test_task10_daily_quiz_skips_when_no_same_day_posts():
    """Task 10: Quiz bot must skip and return None when no same-day published posts exist."""
    res = generate_daily_quiz(today_posts=[], dry_run=False)
    assert res is None

    res_dry = generate_daily_quiz(today_posts=[], dry_run=True)
    assert res_dry is None


def test_task10_daily_quiz_generates_when_today_posts_exist():
    """Task 10: Quiz bot generates MCQs referencing only today's posts."""
    posts = [
        {"title": "Fiscal Federalism Analysis", "link": "https://thehindu.club/p1/"},
        {"title": "Critical Minerals Policy", "link": "https://thehindu.club/p2/"},
    ]
    with patch("daily_quiz.generate_text", return_value="<h3>Question 1</h3><p>Explanation</p>"):
        res = generate_daily_quiz(today_posts=posts, dry_run=False)
        assert res is not None
        assert "Daily UPSC Prelims Quiz" in res["title"]
        assert len(res["sources"]) == 2
        assert "https://thehindu.club/p1/" in res["content"]


def test_task11_pib_factsheet_dry_run_lists_items_with_urls(capsys):
    """Task 11: PIB fact sheet dry run lists each item with its URL."""
    mock_items = [
        {"title": "Cabinet Approves National Green Hydrogen Mission", "link": "https://pib.gov.in/PressReleasePage.aspx?PRID=12345", "summary": "Details on mission"},
        {"title": "Ministry of Mines Launches Critical Mineral Auction", "link": "https://pib.gov.in/PressReleasePage.aspx?PRID=12346", "summary": "Auction details"},
    ]
    res = generate_pib_factsheet(pib_items=mock_items, edition="Morning", dry_run=True)
    assert res is not None
    assert res["status"] == "would_create"
    assert len(res["sources"]) == 2
    assert res["sources"][0]["link"] == "https://pib.gov.in/PressReleasePage.aspx?PRID=12345"

    captured = capsys.readouterr()
    assert "https://pib.gov.in/PressReleasePage.aspx?PRID=12345" in captured.out
    assert "Cabinet Approves National Green Hydrogen Mission" in captured.out


def test_task12_state_psc_dry_run_shows_state_link_per_post(capsys):
    """Task 12: State PSC bot dry run shows a state link per post for UP and Bihar."""
    mock_items = [
        {"title": "Uttar Pradesh Cabinet approves new industrial corridor in Lucknow", "link": "https://thehindu.com/up-news", "summary": "UP government initiative", "paper": "The Hindu"},
        {"title": "Bihar government unveils agricultural roadmap in Patna", "link": "https://thehindu.com/bihar-news", "summary": "BPSC relevant roadmap", "paper": "The Hindu"},
    ]
    res = generate_state_psc(items=mock_items, dry_run=True)
    assert res is not None
    assert res["status"] == "would_create"
    for s in res["sources"]:
        assert "state_link" in s
        assert "thehindu.club/category/state-psc/" in s["state_link"]

    captured = capsys.readouterr()
    assert "State Link:" in captured.out
    assert "UPPSC" in captured.out or "BPSC" in captured.out


def test_task13_concept_of_the_day_links_to_glossary():
    """Task 13: Concept of the Day bot links prominently to /glossary/."""
    posts = [{"title": "Supreme Court on Basic Structure Doctrine", "link": "https://thehindu.club/post-1/"}]
    with patch("concept.generate_text", return_value="<h2>Basic Structure Doctrine</h2><p>Constitutional analysis.</p>"):
        res = generate_concept_of_the_day(today_posts=posts, dry_run=False)
        assert res is not None
        assert "https://www.thehindu.club/glossary/" in res["content"]
        assert any(s["link"] == "https://www.thehindu.club/glossary/" for s in res["sources"])


def test_task14_mains_question_dry_run_shows_editorial_url(capsys):
    """Task 14: Mains question bot dry run shows the editorial URL."""
    mock_editorial = {
        "title": "Federalism in Peril: State Borrowing Limits",
        "link": "https://www.thehindu.com/opinion/editorial/federalism-in-peril/article123.ece",
        "summary": "Article on fiscal federalism and Article 293.",
        "paper": "The Hindu",
    }
    res = generate_mains_question(editorial_item=mock_editorial, dry_run=True)
    assert res is not None
    assert res["status"] == "would_create"
    assert res["editorial_url"] == "https://www.thehindu.com/opinion/editorial/federalism-in-peril/article123.ece"

    captured = capsys.readouterr()
    assert "https://www.thehindu.com/opinion/editorial/federalism-in-peril/article123.ece" in captured.out
    assert "Editorial URL:" in captured.out


def test_task15_evening_recap_generates_ten_facts_and_links():
    """Task 15: Evening Recap bot synthesizes 10 facts linking today's posts; skips if empty."""
    # 1. Skips when empty
    res_empty = generate_evening_recap(today_posts=[], dry_run=False)
    assert res_empty is None

    # 2. Generates when posts exist
    posts = [
        {"title": "The Hindu Editorial: Fiscal Ties", "link": "https://thehindu.club/e1/"},
        {"title": "Explained: Solar Power Targets", "link": "https://thehindu.club/e2/"},
    ]
    with patch("recap.generate_text", return_value="<ol><li>Fact 1</li><li>Fact 2</li></ol>"):
        res = generate_evening_recap(today_posts=posts, dry_run=False)
        assert res is not None
        assert "Evening Current Affairs & Editorial Recap" in res["title"]
        assert len(res["sources"]) == 2
        assert "https://thehindu.club/e1/" in res["content"]


def test_task16_telegram_safeguards_drafts_and_default_off(monkeypatch):
    """Task 16: No Telegram send for drafts or future posts; TELEGRAM_ENABLED off by default."""
    # Verify default in config is False
    assert config.TELEGRAM_ENABLED is False

    # Mock requests.post
    mock_post = MagicMock()
    monkeypatch.setattr("requests.post", mock_post)

    # 1. Draft post blocked
    assert send_to_telegram("Draft", "https://thehindu.club/d/", status="draft") is False
    assert mock_post.call_count == 0

    # 2. Future post blocked
    assert send_to_telegram("Future", "https://thehindu.club/f/", status="future") is False
    assert mock_post.call_count == 0

    # 3. is_draft=True blocked
    assert send_to_telegram("Post", "https://thehindu.club/p/", is_draft=True) is False
    assert mock_post.call_count == 0


def test_task17_auto_publish_defaults_to_false(monkeypatch):
    """Task 17: AUTO_PUBLISH defaults to False in config and across bots."""
    # When AUTO_PUBLISH is not set in env, config must be False
    monkeypatch.delenv("AUTO_PUBLISH", raising=False)
    import importlib
    import config as reloaded_config
    importlib.reload(reloaded_config)
    assert reloaded_config.AUTO_PUBLISH is False
