"""
tests/test_sections_mapping.py - Unit test verifying PHP and Python section mappings match 1:1 (B1)
"""

import json
import subprocess
from pathlib import Path
from scripts.sections import SLOT_TYPE_SECTION_MAP, VALID_SECTIONS, get_post_section
from scripts.schedule_day import SLOTS_REGISTRY

ROOT_DIR = Path(__file__).resolve().parent.parent


def test_every_registry_slot_type_has_valid_section():
    """Verify that every slot registered in SLOTS_REGISTRY maps to a valid section."""
    for item in SLOTS_REGISTRY:
        time_str, name, bot, win, gen_fn, slot_type = item
        assert slot_type in SLOT_TYPE_SECTION_MAP, f"Slot type {slot_type} missing from SLOT_TYPE_SECTION_MAP"
        section = SLOT_TYPE_SECTION_MAP[slot_type]
        assert section in VALID_SECTIONS, f"Section {section} for {slot_type} not in VALID_SECTIONS"


def test_php_and_python_type_section_maps_match_1_to_1():
    """Execute PHP CLI to extract thehinduclub_get_type_section_map() and assert exact 1:1 match with Python."""
    php_code = """
    define('ABSPATH', true);
    require_once 'theme/thehinduclub-v25/inc/sections.php';
    echo json_encode(array(
        'sections' => thehinduclub_get_valid_sections(),
        'map' => thehinduclub_get_type_section_map()
    ));
    """
    res = subprocess.run(["php", "-r", php_code], cwd=str(ROOT_DIR), capture_output=True, text=True, check=True)
    php_data = json.loads(res.stdout)

    php_sections = php_data["sections"]
    php_map = php_data["map"]

    # 1. Sections list matches 1:1
    assert set(php_sections) == set(VALID_SECTIONS)

    # 2. Key count matches
    assert len(php_map) == len(SLOT_TYPE_SECTION_MAP)

    # 3. Every type and destination section matches exactly
    for slot_type, py_section in SLOT_TYPE_SECTION_MAP.items():
        assert slot_type in php_map, f"PHP map missing slot type {slot_type}"
        assert php_map[slot_type] == py_section, f"Mismatch for {slot_type}: PHP={php_map[slot_type]} vs Py={py_section}"


def test_get_post_section_fallbacks():
    """Test get_post_section with categories and title strings."""
    assert get_post_section(category="Editorial Analysis") == "editorial-analysis"
    assert get_post_section(category="PIB Fact Sheet") == "current-affairs"
    assert get_post_section(category="Daily Quiz") == "quiz"
    assert get_post_section(category="General Studies") == "upsc-exams"
    assert get_post_section(category="State PSC") == "other-exams"
    assert get_post_section(category="Key Terms") == "glossary"

    assert get_post_section(title="The Hindu Editorial 31 Oct") == "editorial-analysis"
    assert get_post_section(title="Daily Current Affairs Digest") == "current-affairs"
    assert get_post_section(title="Daily UPSC Prelims Quiz") == "quiz"
    assert get_post_section(title="Concept of the Day") == "upsc-exams"
