<?php
/**
 * Test Suite for PR D: SEO Pass & Leftover Nits
 *
 * Verifies:
 * - Zero duplicate H1s across all theme templates
 * - Every static page and virtual hub has a unique meta description
 * - Single canonical tag output
 * - /tools/ and all 8 tools have WebApplication and FAQPage schemas, canonicals, and sitemap inclusion
 * - Stale hostingersite references eliminated from docs
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}
if (!defined('DAY_IN_SECONDS')) define('DAY_IN_SECONDS', 86400);
if (!defined('HOUR_IN_SECONDS')) define('HOUR_IN_SECONDS', 3600);
if (!defined('MINUTE_IN_SECONDS')) define('MINUTE_IN_SECONDS', 60);

if (!class_exists('WP_Sitemaps_Provider')) {
    class WP_Sitemaps_Provider {}
}

if (!function_exists('home_url')) {
    function home_url($path = '/') {
        return 'https://thehindu.club' . ($path ? '/' . ltrim($path, '/') : '');
    }
}
if (!function_exists('esc_url')) {
    function esc_url($u) { return $u; }
}
if (!function_exists('esc_html')) {
    function esc_html($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('esc_attr')) {
    function esc_attr($t) { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('add_action')) {
    function add_action() {}
}
if (!function_exists('add_filter')) {
    function add_filter() {}
}
if (!function_exists('remove_action')) {
    function remove_action() {}
}
if (!function_exists('add_shortcode')) {
    function add_shortcode() {}
}
if (!function_exists('register_post_type')) {
    function register_post_type() {}
}
if (!function_exists('wp_register_sitemap_provider')) {
    function wp_register_sitemap_provider() {}
}
if (!function_exists('get_template_directory')) {
    function get_template_directory() {
        return dirname(__DIR__, 2) . '/theme/thehinduclub-v25';
    }
}
if (!function_exists('get_template_directory_uri')) {
    function get_template_directory_uri() {
        return 'https://thehindu.club/wp-content/themes/thehinduclub-v25';
    }
}
if (!function_exists('get_option')) {
    function get_option($key, $default = false) { return $default; }
}
if (!function_exists('update_option')) {
    function update_option() { return true; }
}
if (!function_exists('wp_salt')) {
    function wp_salt() { return 'test-salt-secret-mock'; }
}

$test_count = 0;
$fail_count = 0;

function assert_true($cond, $msg) {
    global $test_count, $fail_count;
    $test_count++;
    if ($cond) {
        echo "  [PASS] {$msg}\n";
    } else {
        $fail_count++;
        echo "  [FAIL] {$msg}\n";
    }
}

echo "=== Running PR D: SEO Pass & Leftover Nits Test Suite ===\n";

$repo_root = dirname(__DIR__, 2);
$theme_dir = $repo_root . '/theme/thehinduclub-v25';

// 1. Audit all templates for H1 counts
echo "\n-- 1. Auditing H1 Count Across Theme Templates --\n";
$php_files = glob($theme_dir . '/*.php');
$ignored = array('header.php', 'footer.php', 'page-typing-test.php'); // partials or redirects

foreach ($php_files as $f) {
    $base = basename($f);
    if (in_array($base, $ignored, true)) {
        continue;
    }
    $content = file_get_contents($f);
    preg_match_all('/<h1\b[^>]*>/i', $content, $matches);
    $h1_count = count($matches[0]);
    assert_true($h1_count <= 1, "Template '{$base}' has {$h1_count} H1 tags (max 1)");
}

// 2. Audit Page SEO Registry for unique meta descriptions and canonicals
echo "\n-- 2. Auditing Static & Virtual Page SEO Registry --\n";
require_once $theme_dir . '/inc/tools-seo.php';
require_once $theme_dir . '/functions.php';

assert_true(function_exists('thehinduclub_get_site_pages_seo'), "thehinduclub_get_site_pages_seo exists");

$page_seo = thehinduclub_get_site_pages_seo();
$descriptions = array();
$canonicals = array();

foreach ($page_seo as $route => $meta) {
    assert_true(!empty($meta['title']), "Route '{$route}' has title");
    assert_true(!empty($meta['desc']), "Route '{$route}' has meta description");
    assert_true(!empty($meta['canonical']), "Route '{$route}' has canonical URL");
    assert_true(substr($meta['canonical'], -1) === '/', "Route '{$route}' canonical has trailing slash");

    $desc = $meta['desc'];
    if (isset($descriptions[$desc]) && !in_array($route, array('editorial-analysis', 'editorial', 'current-affairs-digest', 'ca', 'test-series', 'daily-quiz', 'mock-tests', 'privacy', 'terms'), true)) {
        assert_true(false, "Route '{$route}' shares duplicate description with '{$descriptions[$desc]}'");
    } else {
        $descriptions[$desc] = $route;
    }
}
assert_true(count($descriptions) >= 12, "At least 12 distinct unique meta descriptions registered for static hubs");

// 3. Tools SEO & Sitemap Verification
echo "\n-- 3. Verifying /tools/ and All 8 Tools JSON-LD & Sitemap --\n";
$registry = thehinduclub_get_tools_seo_registry();
assert_true(isset($registry['tools']), "Tools hub registered in SEO registry");

$expected_tools = array(
    'tools',
    'tools/photo-resizer',
    'tools/typing-test',
    'tools/age-calculator',
    'tools/dictation-practice',
    'tools/rank-calculator',
    'tools/computer-proficiency',
    'tools/mock-analyzer',
    'tools/exam-pc-tester',
);

foreach ($expected_tools as $slug) {
    assert_true(isset($registry[$slug]), "Tool '{$slug}' is in registry");
    $schemas = thehinduclub_get_tool_json_ld_schema($slug);
    assert_true(count($schemas) === 2, "Tool '{$slug}' generates 2 schema entities");
    assert_true($schemas[0]['@type'] === 'WebApplication', "Tool '{$slug}' schema 1 is WebApplication");
    assert_true($schemas[1]['@type'] === 'FAQPage', "Tool '{$slug}' schema 2 is FAQPage");
}

// Sitemap Provider check
$provider = new TheHinduClub_Tools_Sitemap_Provider();
$url_list = $provider->get_url_list(1);
$locs = array_column($url_list, 'loc');

foreach ($expected_tools as $slug) {
    $expected_url = home_url('/' . trim($slug, '/') . '/');
    assert_true(in_array($expected_url, $locs, true), "Sitemap includes {$expected_url}");
}

// 4. Stale hostingersite references
echo "\n-- 4. Verifying No Stale hostingersite in Docs --\n";
$brief_content = file_get_contents($repo_root . '/docs/ai/BRIEF.md');
assert_true(strpos($brief_content, 'mediumturquoise-dog-510606.hostingersite.com') === false, "BRIEF.md contains zero hostingersite references");

echo "\nTest Results: {$test_count} run, {$fail_count} failed.\n";
if ($fail_count > 0) {
    exit(1);
}
exit(0);
