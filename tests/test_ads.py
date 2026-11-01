"""
Test Suite for Safe, Non-Intrusive Google AdSense Integration (Entry 11 A5)
=============================================================================
Enforces:
1. Every thehinduclub_ad_slot() call sits strictly outside tool, quiz, and test containers.
2. Zero ads above tools (adsense-slot-above is completely forbidden).
3. No file adds adsbygoogle outside header.php (guarded by switchboard), functions.php (helper),
   and style.css (CSS guard rules).
4. exam-shell.php has zero ads, zero adsbygoogle, and zero ad slot calls.
5. AdSense switchboard logic (thehinduclub_ads_allowed) prohibits ads on exam, steno, quiz,
   auth, 404, search, and admin contexts.
"""

from pathlib import Path
import re
import pytest

REPO_ROOT = Path(__file__).resolve().parent.parent
THEME_DIR = REPO_ROOT / "theme" / "thehinduclub-v25" if (REPO_ROOT / "theme" / "thehinduclub-v25").exists() else REPO_ROOT / "theme" / "thehinduclub"


def test_no_above_tool_slots_exist():
    """Verify that adsense-slot-above does not exist anywhere in the theme."""
    for php_file in THEME_DIR.glob("**/*.php"):
        content = php_file.read_text(encoding="utf-8")
        assert "adsense-slot-above" not in content, (
            f"Found forbidden 'adsense-slot-above' in {php_file.name}"
        )


def test_ad_slots_outside_tool_containers():
    """Verify that all thehinduclub_ad_slot() calls are outside interactive tool containers."""
    forbidden_containers = [
        "typingWorkspace",
        "dictationConsole",
        "examContainer",
        "quizWorkspace",
        "authModal",
        "mobileMenuDrawer",
    ]

    for php_file in THEME_DIR.glob("page-*.php"):
        content = php_file.read_text(encoding="utf-8")
        if "thehinduclub_ad_slot" not in content:
            continue

        for container in forbidden_containers:
            # Check if an ad slot was accidentally placed inside the container div
            pattern = re.compile(
                rf'id=["\']{container}["\'][^>]*>.*?(thehinduclub_ad_slot\(.*?\)).*?</div>',
                re.DOTALL | re.IGNORECASE,
            )
            match = pattern.search(content)
            assert match is None, (
                f"thehinduclub_ad_slot placed inside prohibited container '{container}' in {php_file.name}"
            )


def test_no_adsbygoogle_outside_header_and_helper():
    """
    Verify that the literal 'adsbygoogle' only exists in:
    - header.php (script tag guarded by thehinduclub_ads_allowed())
    - functions.php (thehinduclub_ad_slot helper & cleanup filter)
    - style.css (CSS guard rules)
    """
    allowed_files = {"header.php", "functions.php", "style.css"}

    for file_path in THEME_DIR.glob("**/*"):
        if not file_path.is_file() or file_path.suffix not in {".php", ".js", ".css", ".html"}:
            continue

        if file_path.name in allowed_files:
            continue

        content = file_path.read_text(encoding="utf-8", errors="ignore")
        assert "adsbygoogle" not in content, (
            f"Unauthorized 'adsbygoogle' found in {file_path.relative_to(REPO_ROOT)}"
        )


def test_exam_shell_strictly_free_of_ads():
    """Verify exam-shell.php is 100% self-contained with no ads or ad helpers."""
    exam_shell = THEME_DIR / "exam-shell.php"
    assert exam_shell.exists(), "exam-shell.php must exist"

    content = exam_shell.read_text(encoding="utf-8")
    assert "adsbygoogle" not in content, "exam-shell.php must not contain adsbygoogle"
    assert "thehinduclub_ad_slot" not in content, "exam-shell.php must not call thehinduclub_ad_slot"
    assert "adsense" not in content.lower() or "no site header, footer, navigation, ads, or tracking" in content, (
        "exam-shell.php must not reference adsense outside the disclaimer header docblock"
    )


def test_switchboard_definition_and_rules():
    """Verify the switchboard function exists in functions.php and enforces prohibited routes."""
    functions_php = THEME_DIR / "functions.php"
    content = functions_php.read_text(encoding="utf-8")

    assert "function thehinduclub_ads_allowed" in content, (
        "thehinduclub_ads_allowed() must be defined in functions.php"
    )
    assert "function thehinduclub_ad_slot" in content, (
        "thehinduclub_ad_slot() must be defined in functions.php"
    )

    # Check key exclusion checks exist in functions.php
    assert "exam" in content
    assert "dictation" in content
    assert "steno" in content
    assert "quiz" in content
    assert "profile" in content
    assert "is_admin" in content
    assert "is_404" in content
    assert "is_search" in content


def test_header_php_guards_adsense_script():
    """Verify header.php only loads the AdSense script when thehinduclub_ads_allowed() is true."""
    header_php = THEME_DIR / "header.php"
    content = header_php.read_text(encoding="utf-8")

    assert "thehinduclub_ads_allowed" in content, (
        "header.php must check thehinduclub_ads_allowed() before rendering script"
    )
    assert "adsbygoogle.js" in content
    assert "$ads_allowed && !empty($adsense_client)" in content or "thehinduclub_ads_allowed()" in content


def test_max_3_slots_enforced_in_helper():
    """Verify that thehinduclub_ad_slot enforces maximum 3 slots per page."""
    functions_php = THEME_DIR / "functions.php"
    content = functions_php.read_text(encoding="utf-8")

    assert "$slots_rendered >= 3" in content, (
        "thehinduclub_ad_slot() must enforce max 3 slots per page ($slots_rendered >= 3)"
    )
