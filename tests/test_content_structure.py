import pytest
from bs4 import BeautifulSoup
from scripts.wp_publisher import (
    check_banned_phrases,
    calculate_takeaway_overlap,
    drop_takeaway_box,
    publish_post,
)
from scripts.schedule_day import (
    EDITORIAL_FORMAT,
    EDITORIAL_WRITING_RULES,
    generate_editorial_with_retry,
)


def validate_section_headings_are_h2(html: str) -> (bool, str):
    """Fails if any key section heading appears as a bare <p> tag or plain text."""
    soup = BeautifulSoup(html, "html.parser")
    required_headings = [
        "context & background",
        "the core conflict",
        "timeline",
        "key dimensions",
        "way forward",
        "gs syllabus linkage",
        "practice questions"
    ]
    for p in soup.find_all("p"):
        p_text = p.get_text().strip().lower()
        for rh in required_headings:
            if rh in p_text and len(p_text) < 60:
                return False, f"Heading '{rh}' appears as a bare <p> tag: {p}"
    return True, "ok"


def test_section_headings_as_bare_p_fails():
    bad_html = """
    <div class="thc-tldr"><h2>Executive Takeaway</h2><p>Real takeaway summary here.</p></div>
    <section class="thc-sec">
      <p>Context & Background</p>
      <p>This is the context explanation.</p>
    </section>
    """
    valid, msg = validate_section_headings_are_h2(bad_html)
    assert not valid
    assert "bare <p> tag" in msg


def test_section_headings_as_proper_h2_passes():
    good_html = """
    <div class="thc-tldr"><h2>Executive Takeaway</h2><p>Real takeaway summary here.</p></div>
    <section class="thc-sec">
      <h2>Context & Background</h2>
      <p>This is the context explanation.</p>
    </section>
    <section class="thc-sec">
      <h2>The Core Conflict</h2>
      <p>Explaining the conflict.</p>
    </section>
    """
    valid, msg = validate_section_headings_are_h2(good_html)
    assert valid


def test_executive_takeaway_overlap_detection_and_drop():
    duplicate_takeaway_html = """
    <div class="thc-tldr">
      <h2>Executive Takeaway</h2>
      <p>The Supreme Court collegium has recommended judicial appointments across high courts today.</p>
    </div>
    <section class="thc-sec">
      <h2>Context & Background</h2>
      <p>The Supreme Court collegium has recommended judicial appointments across high courts today in New Delhi.</p>
    </section>
    """
    overlap = calculate_takeaway_overlap(duplicate_takeaway_html)
    assert overlap > 0.60

    dropped = drop_takeaway_box(duplicate_takeaway_html)
    assert "thc-tldr" not in dropped
    assert "Context" in dropped and "Background" in dropped


def test_banned_phrases_blocked():
    banned_samples = [
        "The Petition (Simulated Context for Nov 2026)",
        "This is a hypothetical scenario for aspirants.",
        "Lorem ipsum dolor sit amet.",
        "As an AI, I cannot provide personal legal opinions.",
    ]
    for sample in banned_samples:
        found = check_banned_phrases(sample)
        assert len(found) > 0

    clean_sample = "<p>The parliamentary standing committee tabled its statutory report on criminal code revisions.</p>"
    assert len(check_banned_phrases(clean_sample)) == 0


def test_publish_post_blocks_banned_phrases():
    result = publish_post(
        title="Simulated Judicial Review",
        content="<p>This is a simulated context for aspirants.</p>",
        categories=["Editorial"],
    )
    assert result.get("status") == "blocked"
    assert "banned_phrases" in result.get("reason")


def test_hindi_summary_in_lang_hi_section():
    assert 'lang="hi"' in EDITORIAL_FORMAT
    assert 'thc-hindi' in EDITORIAL_FORMAT
    assert 'हिंदी में सार' in EDITORIAL_FORMAT


def test_banned_phrases_covers_simulated_context_and_hypothetical():
    """E24-6: Explicitly verify guard covers 'Simulated Context' and 'Hypothetical'."""
    res_sim = check_banned_phrases("<p>Editorial notes (Simulated Context for Nov 2026)</p>")
    assert any("simulated" in p for p in res_sim)
    assert "simulated context" in res_sim or "simulated" in res_sim

    res_hypo = check_banned_phrases("<p>A hypothetical case analysis for UPSC Mains.</p>")
    assert "hypothetical" in res_hypo

    # Verify publish_post blocks posts containing each phrase
    blocked_sim = publish_post(
        title="Simulated Context Test",
        content="<p>Analysis with Simulated Context included.</p>",
        categories=["Editorial"],
    )
    assert blocked_sim.get("status") == "blocked"
    assert blocked_sim.get("reason") == "banned_phrases"

    blocked_hypo = publish_post(
        title="Hypothetical Test",
        content="<p>An article discussing a Hypothetical formulation.</p>",
        categories=["Editorial"],
    )
    assert blocked_hypo.get("status") == "blocked"
    assert blocked_hypo.get("reason") == "banned_phrases"
