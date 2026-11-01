"""
Tests for HTML content sanitization and tag-balancing (Entry 16).
Ensures unclosed inline tags (like <strong> in AI callouts) are closed before
subsequent block elements, preventing CSS grid collapse or layout bugs in WordPress.
"""

from unittest.mock import MagicMock, patch
from bs4 import BeautifulSoup
import pytest

from scripts.wp_publisher import sanitize_post_html, publish_post


def test_unclosed_strong_followed_by_paragraph():
    """
    Entry 16 Requirement 2:
    Feed content with deliberately unclosed <strong> followed by other block content,
    assert the output has the tag properly closed and no other content gets nested inside it.
    """
    raw_html = "<strong>Executive Takeaway:\n<p>Following paragraph text</p>"
    clean_html = sanitize_post_html(raw_html)

    soup = BeautifulSoup(clean_html, "html.parser")
    strong = soup.find("strong")
    p = soup.find("p")

    # 1. strong tag exists and is closed
    assert strong is not None
    # 2. Text of strong matches the headline
    assert "Executive Takeaway:" in strong.text
    # 3. Following paragraph is NOT nested inside strong
    assert p not in strong.descendants
    # 4. Paragraph exists as a sibling following strong
    assert p is not None
    assert p.text == "Following paragraph text"


def test_unclosed_strong_in_callout_does_not_trap_sidebar():
    """
    Real root-cause scenario from DevTools:
    AI Executive Takeaway callout has unclosed <strong> inside a container div.
    Ensure subsequent layout blocks (such as the sidebar div) are never swallowed into <strong>.
    """
    raw_html = """
    <div class="callout bg-amber-50">
        <strong>Executive Takeaway:
        <p>Key strategic takeaway point for UPSC aspirants.</p>
    </div>
    <div class="lg:col-span-4 sidebar space-y-6">
        <div class="sidebar-widget">Widget Content</div>
    </div>
    """
    clean_html = sanitize_post_html(raw_html)

    soup = BeautifulSoup(clean_html, "html.parser")
    strong = soup.find("strong")
    sidebar = soup.find("div", class_="sidebar")

    assert strong is not None
    assert sidebar is not None
    # Sidebar must be an independent top-level block, NOT inside <strong>
    assert sidebar not in strong.descendants
    # Sidebar must contain its widget
    assert "Widget Content" in sidebar.text


def test_unclosed_other_inline_tags():
    """Verify em, i, b, a tags are also properly balanced and closed."""
    raw_html = "<p><em>Unclosed emphasis\n<div>New section block</div>"
    clean_html = sanitize_post_html(raw_html)

    soup = BeautifulSoup(clean_html, "html.parser")
    em = soup.find("em")
    div = soup.find("div")

    assert em is not None
    assert div is not None
    assert div not in em.descendants


def test_publish_post_choke_point_sanitizes_content():
    """
    Entry 16 Requirement 1:
    Verify publish_post() passes content through sanitize_post_html()
    so every bot's content is automatically balanced at the single choke point.
    """
    raw_content = "<strong>Unclosed bold heading\n<p>Body paragraph</p>"

    captured_payload = {}

    def mock_post(url, headers=None, json=None, timeout=None):
        nonlocal captured_payload
        captured_payload = json
        resp = MagicMock()
        resp.status_code = 201
        resp.json.return_value = {
            "id": 9999,
            "link": "https://thehindu.club/test-post/",
            "status": "publish",
        }
        return resp

    with patch("scripts.wp_publisher._clean_base_url", return_value="https://thehindu.club"):
        with patch("scripts.wp_publisher._get_auth_header", return_value={"Authorization": "Basic test"}):
            with patch("scripts.wp_publisher.find_existing_post", return_value=None):
                with patch("scripts.wp_publisher.requests.post", side_effect=mock_post):
                    res = publish_post(
                        title="The Hindu Editorial Analysis: 1 November 2026",
                        content=raw_content,
                        is_draft=False,
                    )
                    assert res["id"] == 9999
                    assert "content" in captured_payload

                    # Check that the posted content was sanitized
                    sent_soup = BeautifulSoup(captured_payload["content"], "html.parser")
                    p = sent_soup.find("p")
                    strong = sent_soup.find("strong")
                    assert strong is not None
                    assert p not in strong.descendants


def test_sanitize_already_balanced_html_preserved():
    """Already well-formed HTML should remain valid and intact."""
    valid_html = "<div class=\"box\"><p><strong>Bold Title:</strong> Description text.</p></div>"
    clean_html = sanitize_post_html(valid_html)
    soup = BeautifulSoup(clean_html, "html.parser")
    assert soup.find("strong").text == "Bold Title:"
    assert soup.find("p") is not None


def test_sanitize_empty_and_none_safe():
    """Sanitizer safely returns empty string or unmodified for falsy inputs."""
    assert sanitize_post_html("") == ""
    assert sanitize_post_html(None) is None
