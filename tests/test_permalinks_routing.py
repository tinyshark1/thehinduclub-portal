"""
tests/test_permalinks_routing.py - Unit tests for post permalink filtering and rewrite rules (B2)
"""

import json
import re
import subprocess
from pathlib import Path
from scripts.sections import VALID_SECTIONS

ROOT_DIR = Path(__file__).resolve().parent.parent


def test_php_post_link_filter_returns_canonical_section_url():
    """Verify in PHP that thehinduclub_filter_post_link outputs /<section>/<slug>/."""
    php_code = """
    define('ABSPATH', true);
    function home_url($path = '') { return 'https://thehindu.club/' . ltrim($path, '/'); }
    function user_trailingslashit($url) { return rtrim($url, '/') . '/'; }
    function get_post_meta($id, $key, $single) {
        if ($key === 'thc_type') {
            global $mock_thc_type;
            return $mock_thc_type;
        }
        return '';
    }
    function sanitize_title($str) { return strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '-', $str)); }
    function get_the_category($id) { return array(); }

    require_once 'theme/thehinduclub-v25/inc/sections.php';

    global $mock_thc_type;

    $cases = array(
        array('type' => 'editorial_1', 'slug' => 'the-hindu-editorial-31-oct-2026', 'expected' => 'https://thehindu.club/editorial-analysis/the-hindu-editorial-31-oct-2026/'),
        array('type' => 'quiz', 'slug' => 'daily-upsc-quiz-31-oct-2026', 'expected' => 'https://thehindu.club/quiz/daily-upsc-quiz-31-oct-2026/'),
        array('type' => 'pib_1', 'slug' => 'pib-prelims-factsheet-31-oct-2026', 'expected' => 'https://thehindu.club/current-affairs/pib-prelims-factsheet-31-oct-2026/'),
        array('type' => 'concept', 'slug' => 'concept-of-the-day-31-oct-2026', 'expected' => 'https://thehindu.club/upsc-exams/concept-of-the-day-31-oct-2026/'),
        array('type' => 'state_psc', 'slug' => 'state-psc-focus-31-oct-2026', 'expected' => 'https://thehindu.club/other-exams/state-psc-focus-31-oct-2026/'),
        array('type' => 'glossary', 'slug' => 'glossary-fiscal-deficit', 'expected' => 'https://thehindu.club/glossary/glossary-fiscal-deficit/'),
    );

    $results = array();
    foreach ($cases as $c) {
        $mock_thc_type = $c['type'];
        $post = (object) array(
            'ID' => 123,
            'post_type' => 'post',
            'post_name' => $c['slug'],
            'post_title' => 'Test Title',
        );
        $filtered = thehinduclub_filter_post_link('https://thehindu.club/' . $c['slug'] . '/', $post, false);
        $results[] = array('type' => $c['type'], 'actual' => $filtered, 'expected' => $c['expected']);
    }

    echo json_encode($results);
    """
    res = subprocess.run(["php", "-r", php_code], cwd=str(ROOT_DIR), capture_output=True, text=True, check=True)
    results = json.loads(res.stdout)

    for item in results:
        assert item["actual"] == item["expected"], f"Mismatch for {item['type']}: {item['actual']} != {item['expected']}"


def test_php_post_link_filter_ignores_non_posts():
    """Verify that pages or custom post types are not modified by the filter."""
    php_code = """
    define('ABSPATH', true);
    function home_url($path = '') { return 'https://thehindu.club/' . ltrim($path, '/'); }
    function user_trailingslashit($url) { return rtrim($url, '/') . '/'; }
    function get_post_meta($id, $key, $single) { return ''; }
    function sanitize_title($str) { return $str; }
    function get_the_category($id) { return array(); }

    require_once 'theme/thehinduclub-v25/inc/sections.php';

    $page = (object) array(
        'ID' => 456,
        'post_type' => 'page',
        'post_name' => 'contact',
    );
    $orig = 'https://thehindu.club/contact/';
    $filtered = thehinduclub_filter_post_link($orig, $page, false);
    echo $filtered;
    """
    res = subprocess.run(["php", "-r", php_code], cwd=str(ROOT_DIR), capture_output=True, text=True, check=True)
    assert res.stdout.strip() == "https://thehindu.club/contact/"


def test_section_rewrite_regex():
    """Verify rewrite regex matches canonical post paths and excludes pagination and other hubs."""
    sections_regex = "|".join(VALID_SECTIONS)
    pattern = re.compile(rf"^({sections_regex})/(?!page|feed|amp|embed)([^/]+)/?$")

    # 1. Valid single post URLs -> MUST match
    m1 = pattern.match("editorial-analysis/the-hindu-editorial-31-oct-2026/")
    assert m1 is not None
    assert m1.group(1) == "editorial-analysis"
    assert m1.group(2) == "the-hindu-editorial-31-oct-2026"

    m2 = pattern.match("quiz/daily-upsc-quiz/")
    assert m2 is not None
    assert m2.group(1) == "quiz"
    assert m2.group(2) == "daily-upsc-quiz"

    # 2. Section hub (no 2nd slug) -> MUST NOT match
    assert pattern.match("editorial-analysis/") is None
    assert pattern.match("current-affairs/") is None

    # 3. Section pagination (/editorial-analysis/page/2/) -> MUST NOT match (preserved for page archive)
    assert pattern.match("editorial-analysis/page/2/") is None
    assert pattern.match("quiz/page/3/") is None

    # 4. Tools and other hubs -> MUST NOT match
    assert pattern.match("tools/age-calculator/") is None
    assert pattern.match("exam/cbt-mock/") is None
    assert pattern.match("steno/dictation-portal/") is None
