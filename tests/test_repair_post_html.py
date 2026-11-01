import pytest
from unittest.mock import MagicMock, patch
from scripts.repair_post_html import (
    repair_posts,
    fetch_posts,
    update_post_content,
    repair_post_html_structure,
    is_section_heading,
    clean_sentence_for_simulated,
)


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


# ---------------------------------------------------------------------------
# Entry 22: Structural Repair Tests (Headings, <br> split, simulated stripping)
# ---------------------------------------------------------------------------

def test_is_section_heading():
    assert is_section_heading("Context & Background Debate")
    assert is_section_heading("1. The Core Conflict")
    assert is_section_heading("Timeline of the Debate:")
    assert is_section_heading("Governance, Economic & Legal Dimensions")
    assert is_section_heading("General Studies Syllabus Linkage")
    assert is_section_heading("Hindi Summary")
    assert is_section_heading("Practice Questions")
    assert not is_section_heading("This is just a regular sentence discussing the debate.")


def test_clean_sentence_for_simulated():
    text = (
        "Several State Governments have petitioned the Union. "
        "The Petition (Simulated Context for Nov 2026) highlights historical precedents under Article 124. "
        "This standoff has impaired High Courts."
    )
    clean, removed = clean_sentence_for_simulated(text)
    assert "Simulated Context" not in clean
    assert len(removed) == 1
    assert "Simulated Context for Nov 2026" in removed[0]
    assert "Several State Governments" in clean
    assert "standoff has impaired" in clean


def test_repair_post_html_structure_wraps_headings_and_splits_br():
    input_html = """
    <div class="entry-content">
      <p>
        Context & Background Debate<br>
        The Supreme Court collegium deliberations on appointments have reignited federalism debates.<br>
        The Petition (Simulated Context for Nov 2026) highlights historical precedents.<br>
        This prolonged standoff has impaired judicial efficiency.
      </p>
      <p>The Core Conflict</p>
      <p>At the heart of the debate lies executive consultation vs judicial primacy.</p>
    </div>
    """
    repaired, reports = repair_post_html_structure(input_html)

    # 1. Section headings must be wrapped in <h2>
    assert "<h2>Context &amp; Background Debate</h2>" in repaired or "<h2>Context & Background Debate</h2>" in repaired
    assert "<h2>The Core Conflict</h2>" in repaired

    # 2. Sentences separated by <br> must be split into individual <p> tags
    assert "<p>The Supreme Court collegium deliberations on appointments have reignited federalism debates.</p>" in repaired
    assert "<p>This prolonged standoff has impaired judicial efficiency.</p>" in repaired

    # 3. Simulated sentence stripped and reported
    assert "Simulated Context" not in repaired
    assert len(reports) == 1
    assert "Simulated Context" in reports[0]


def test_repair_post_html_structure_handles_bare_lines():
    raw_lines = """<div class="entry-content">
Context & Background Debate
The Supreme Court deliberations on judicial appointments.
This prolonged standoff has impaired High Courts.
Timeline of the Debate
1993: Second Judges Case establishes the Collegium system.
</div>"""

    repaired, reports = repair_post_html_structure(raw_lines)
    assert "<h2>Context &amp; Background Debate</h2>" in repaired or "<h2>Context & Background Debate</h2>" in repaired
    assert "<h2>Timeline of the Debate</h2>" in repaired
    assert "<p>The Supreme Court deliberations on judicial appointments.</p>" in repaired
