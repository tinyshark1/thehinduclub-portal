"""
tests/test_section_links_sync.py - Unit test verifying home page cards, archives, and sitemaps use canonical section URLs (B4)
"""

import json
import subprocess
from pathlib import Path

ROOT_DIR = Path(__file__).resolve().parent.parent


def test_home_and_archive_cards_render_section_permalinks():
    """Verify that calling get_permalink() or rendering post cards outputs the canonical /<section>/<slug>/ URL."""
    php_code = """
    define('ABSPATH', true);
    function home_url($path = '') { return 'https://thehindu.club/' . ltrim($path, '/'); }
    function user_trailingslashit($url) { return rtrim($url, '/') . '/'; }
    function get_post_meta($id, $key, $single = false) {
        if ($key === 'thc_type') {
            return $id === 101 ? 'editorial_1' : ($id === 102 ? 'quiz' : 'current_affairs');
        }
        return '';
    }
    function sanitize_title($str) { return strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '-', $str)); }
    function get_the_category($id) { return array(); }

    require_once 'theme/thehinduclub-v25/inc/sections.php';

    // The functions.php thehinduclub_custom_post_link implementation
    function thehinduclub_custom_post_link($permalink, $post) {
        if (!$post || !isset($post->post_type) || $post->post_type !== 'post') {
            return $permalink;
        }
        if (function_exists('thehinduclub_filter_post_link')) {
            return thehinduclub_filter_post_link($permalink, $post, false);
        }
        return home_url('/' . $post->post_name . '/');
    }

    $posts = array(
        (object) array('ID' => 101, 'post_type' => 'post', 'post_name' => 'editorial-analysis-post', 'post_date' => '2026-10-31 08:30:00', 'post_title' => 'Editorial Post'),
        (object) array('ID' => 102, 'post_type' => 'post', 'post_name' => 'daily-upsc-quiz', 'post_date' => '2026-10-31 13:00:00', 'post_title' => 'Quiz Post'),
        (object) array('ID' => 103, 'post_type' => 'post', 'post_name' => 'pib-current-affairs', 'post_date' => '2026-10-31 07:00:00', 'post_title' => 'CA Post'),
    );

    $card_links = array();
    foreach ($posts as $p) {
        $link = thehinduclub_custom_post_link('https://thehindu.club/' . $p->post_name . '/', $p);
        $card_links[$p->ID] = $link;
    }

    echo json_encode($card_links);
    """
    res = subprocess.run(["php", "-r", php_code], cwd=str(ROOT_DIR), capture_output=True, text=True, check=True)
    card_links = json.loads(res.stdout)

    assert card_links["101"] == "https://thehindu.club/editorial-analysis/editorial-analysis-post/"
    assert card_links["102"] == "https://thehindu.club/quiz/daily-upsc-quiz/"
    assert card_links["103"] == "https://thehindu.club/current-affairs/pib-current-affairs/"


def test_sitemap_urls_include_section_prefix():
    """Verify that sitemaps building URLs from get_permalink() receive the canonical section."""
    php_code = """
    define('ABSPATH', true);
    function home_url($path = '') { return 'https://thehindu.club/' . ltrim($path, '/'); }
    function user_trailingslashit($url) { return rtrim($url, '/') . '/'; }
    function get_post_meta($id, $key, $single = false) {
        if ($key === 'thc_type') return 'concept';
        return '';
    }
    function sanitize_title($str) { return strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '-', $str)); }
    function get_the_category($id) { return array(); }

    require_once 'theme/thehinduclub-v25/inc/sections.php';

    $post = (object) array(
        'ID' => 201,
        'post_type' => 'post',
        'post_name' => 'basic-structure-doctrine',
        'post_title' => 'Basic Structure Doctrine',
    );

    $sitemap_url = thehinduclub_filter_post_link('https://thehindu.club/basic-structure-doctrine/', $post, false);
    echo $sitemap_url;
    """
    res = subprocess.run(["php", "-r", php_code], cwd=str(ROOT_DIR), capture_output=True, text=True, check=True)
    assert res.stdout.strip() == "https://thehindu.club/upsc-exams/basic-structure-doctrine/"
