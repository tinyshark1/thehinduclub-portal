"""
tests/test_readable_posts.py

Entry 17 Automated Tests for Readable Post Skeleton, Layout, and Validation:
1. Editorial prompt contains EDITORIAL_FORMAT skeleton and writing rules.
2. The validator / sanitizer strips style=, fences, and <script>/<style>/<font>, preserving thc-* classes.
3. Fake LLM output missing thc-tldr triggers exactly one retry, then logs format_fallback and returns content.
"""

import io
import re
import sys
import pytest
from scripts.schedule_day import (
    EDITORIAL_FORMAT,
    EDITORIAL_WRITING_RULES,
    HINDI_EDITORIAL_FORMAT,
    generate_editorial_with_retry,
)
from scripts.wp_publisher import (
    sanitize_post_html,
    validate_editorial_format,
    publish_post,
)


# ===========================================================================
# Test (a): Editorial Prompt Contains the Required Skeleton & Rules
# ===========================================================================

def test_editorial_prompt_contains_skeleton_and_rules():
    """Verify that EDITORIAL_FORMAT and EDITORIAL_WRITING_RULES contain all required sections and constraints."""
    # Check core skeleton sections
    assert '<div class="thc-tldr"><h2>In short</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec"><h2>Why it matters</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec"><h2>Key points</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec"><h2>Background</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec"><h2>Analysis</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec thc-exam"><h2>Exam angle</h2>' in EDITORIAL_FORMAT
    assert '<section class="thc-sec thc-hindi" lang="hi">' in EDITORIAL_FORMAT
    assert '<section class="thc-sec thc-glossary"><h2>Glossary</h2>' in EDITORIAL_FORMAT

    # Check writing rules
    assert "sentences must be under 25 words" in EDITORIAL_WRITING_RULES.lower()
    assert "paragraphs must be at most 4 sentences" in EDITORIAL_WRITING_RULES.lower()
    assert "no inline style=" in EDITORIAL_WRITING_RULES.lower()
    assert "700 to 1100 words" in EDITORIAL_WRITING_RULES.lower()

    # Check Hindi skeleton
    assert 'lang="hi"' in HINDI_EDITORIAL_FORMAT
    assert "संक्षेप में" in HINDI_EDITORIAL_FORMAT
    assert "क्यों महत्वपूर्ण" in HINDI_EDITORIAL_FORMAT
    assert "मुख्य बिंदु" in HINDI_EDITORIAL_FORMAT
    assert "परीक्षा दृष्टि" in HINDI_EDITORIAL_FORMAT
    assert "शब्दावली" in HINDI_EDITORIAL_FORMAT


# ===========================================================================
# Test (b): Sanitizer Strips style=, Fences, <script>, and Keeps thc-* Classes
# ===========================================================================

def test_sanitizer_strips_style_fences_and_scripts():
    """Verify that sanitize_post_html cleans malicious / noisy HTML while preserving THC structure."""
    dirty_html = """```html
<script>alert('xss');</script>
<style>.hidden { display: none; }</style>
<div class="thc-tldr" style="background: yellow; color: black; font-size: 20px;">
  <h2>In short</h2>
  <ul>
    <li>Point 1</li>
    <li>Point 2</li>
    <li>Point 3</li>
  </ul>
</div>
<section class="thc-sec" style="margin-top: 50px;">
  <h2>Why it matters</h2>
  <p style="color: blue;">Plain context text with <font color="red">unwrapped font</font>.</p>
</section>
```"""

    clean_html = sanitize_post_html(dirty_html)

    # Must strip markdown code fences
    assert "```" not in clean_html

    # Must decompose <script> and <style>
    assert "<script" not in clean_html
    assert "alert" not in clean_html
    assert "<style" not in clean_html

    # Must strip all style= attributes
    assert "style=" not in clean_html

    # Must unwrap <font> but preserve text
    assert "<font" not in clean_html
    assert "unwrapped font" in clean_html

    # Must keep thc-* classes
    assert 'class="thc-tldr"' in clean_html
    assert 'class="thc-sec"' in clean_html


def test_validate_editorial_format():
    """Verify validate_editorial_format correctly accepts and rejects post structures."""
    # Complete valid post
    valid_post = """
    <div class="thc-tldr"><h2>In short</h2><ul><li>Point 1</li><li>Point 2</li><li>Point 3</li></ul></div>
    <section class="thc-sec"><h2>Why it matters</h2><p>Context</p></section>
    <section class="thc-sec"><h2>Key points</h2><ul><li><strong>Term:</strong> fact.</li></ul></section>
    <section class="thc-sec"><h2>Background</h2><p>Past history.</p></section>
    <section class="thc-sec"><h2>Analysis</h2><p>Arguments.</p></section>
    <section class="thc-sec thc-exam"><h2>Exam angle</h2><p>GS Paper.</p></section>
    """
    assert validate_editorial_format(valid_post) is True

    # Missing thc-tldr
    missing_tldr = """
    <section class="thc-sec"><h2>Why it matters</h2><p>Context</p></section>
    <section class="thc-sec"><h2>Key points</h2><p>Points</p></section>
    <section class="thc-sec"><h2>Background</h2><p>History</p></section>
    <section class="thc-sec"><h2>Analysis</h2><p>Analysis</p></section>
    <section class="thc-sec thc-exam"><h2>Exam angle</h2><p>GS Paper</p></section>
    """
    assert validate_editorial_format(missing_tldr) is False

    # Fewer than 5 thc-sec sections
    few_sections = """
    <div class="thc-tldr"><h2>In short</h2><ul><li>Point 1</li></ul></div>
    <section class="thc-sec"><h2>Section 1</h2><p>Context</p></section>
    <section class="thc-sec"><h2>Section 2</h2><p>Points</p></section>
    """
    assert validate_editorial_format(few_sections) is False


# ===========================================================================
# Test (c): Missing thc-tldr Triggers 1 Retry Then format_fallback
# ===========================================================================

def test_missing_format_triggers_one_retry_then_fallback(capsys):
    """Verify that output missing thc-tldr triggers exactly one retry before falling back."""
    call_count = 0
    prompts_received = []

    def fake_llm_always_invalid(prompt):
        nonlocal call_count
        call_count += 1
        prompts_received.append(prompt)
        # Returns HTML missing thc-tldr
        return "<section class='thc-sec'><h2>Analysis</h2><p>Wall of text without in-short box.</p></section>"

    result = generate_editorial_with_retry(
        prompt="Write editorial on Article 280",
        bot_name="test_bot",
        slot_id="07:30",
        generator_fn=fake_llm_always_invalid
    )

    # Exactly 2 calls: initial call + 1 retry
    assert call_count == 2
    assert "CRITICAL REMINDER" in prompts_received[1]

    # Captured logs must contain format_fallback
    captured = capsys.readouterr()
    assert "format_fallback" in captured.out

    # Output is published anyway (never fails or raises)
    assert result is not None
    assert "Wall of text without in-short box." in result


def test_format_retry_succeeds_on_second_attempt():
    """Verify that if retry satisfies format, valid content is returned without format_fallback."""
    call_count = 0

    def fake_llm_succeeds_on_retry(prompt):
        nonlocal call_count
        call_count += 1
        if call_count == 1:
            return "<section class='thc-sec'><h2>Missing TLDR</h2></section>"
        # Valid output on second attempt
        return """
        <div class="thc-tldr"><h2>In short</h2><ul><li>1</li><li>2</li><li>3</li></ul></div>
        <section class="thc-sec"><h2>Sec 1</h2></section>
        <section class="thc-sec"><h2>Sec 2</h2></section>
        <section class="thc-sec"><h2>Sec 3</h2></section>
        <section class="thc-sec"><h2>Sec 4</h2></section>
        <section class="thc-sec"><h2>Sec 5</h2></section>
        """

    result = generate_editorial_with_retry(
        prompt="Write editorial",
        bot_name="test_bot",
        slot_id="08:30",
        generator_fn=fake_llm_succeeds_on_retry
    )

    assert call_count == 2
    assert validate_editorial_format(result) is True

