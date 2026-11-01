<?php
/**
 * Test Suite for Phase 3 Tools SEO & Structured Data (P3-5)
 * ==========================================================
 * Verifies:
 * 1. WebApplication and FAQ schema definitions for all /tools/* pages
 * 2. FAQPage schema compliance with Schema.org rich results guidelines
 * 3. XML Sitemap Provider registering /tools/ and all 8 utilities
 * 4. robots.txt declaration of sitemap-tools.xml
 * 5. Canonical link tag resolution with strict trailing slashes
 * 6. ads.txt file presence and AdSense publisher verification
 */

$root_dir = dirname(__DIR__, 2);
$theme_dir = $root_dir . '/theme/thehinduclub-v25';
$tools_seo_file = $theme_dir . '/inc/tools-seo.php';
$functions_file = $theme_dir . '/functions.php';
$header_file    = $theme_dir . '/header.php';
$ads_txt_file   = $root_dir . '/ads.txt';

$passed = 0;
$failed = 0;

function assert_test($condition, $name) {
    global $passed, $failed;
    if ($condition) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name\n";
        $failed++;
    }
}

// 1. Files & Syntax
assert_test(file_exists($tools_seo_file), "inc/tools-seo.php exists");
$lint = shell_exec('php -l "' . $tools_seo_file . '" 2>&1');
assert_test(strpos($lint, 'No syntax errors detected') !== false, "inc/tools-seo.php has valid PHP syntax");

assert_test(file_exists($ads_txt_file), "ads.txt exists in root directory");
$ads_content = trim(file_get_contents($ads_txt_file));
assert_test(strpos($ads_content, 'google.com, pub-9196669065377363, DIRECT, f08c47fec0942fa0') !== false, "ads.txt contains valid AdSense publisher record");

// 2. Integration in functions.php and header.php
$functions_code = file_get_contents($functions_file);
$header_code    = file_get_contents($header_file);

assert_test(strpos($functions_code, "require_once __DIR__ . '/inc/tools-seo.php'") !== false, "functions.php requires inc/tools-seo.php");
assert_test(strpos($header_code, "thehinduclub_get_tool_json_ld_schema") !== false, "header.php injects tool JSON-LD schema dynamically");
assert_test(strpos($header_code, '<link rel="canonical" href="<?php echo $page_url; ?>">') !== false, "header.php renders canonical link tag");

// 3. Mock WordPress environment and load tools-seo.php
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

if (!function_exists('home_url')) {
    function home_url($path = '/') {
        return 'https://www.thehindu.club' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
}

if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1) {
        $GLOBALS['wp_actions'][$hook][] = $callback;
    }
}

if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {
        $GLOBALS['wp_filters'][$hook][] = $callback;
    }
}

if (!function_exists('remove_action')) {
    function remove_action($hook, $callback, $priority = 10) {
        $GLOBALS['wp_removed_actions'][$hook][] = $callback;
        return true;
    }
}

if (!class_exists('WP_Sitemaps_Provider')) {
    abstract class WP_Sitemaps_Provider {
        protected $name;
        protected $object_type;
        abstract public function get_url_list($page_num, $object_subtype = '');
        abstract public function get_max_num_pages($object_subtype = '');
    }
}

require_once $tools_seo_file;

// 4. Test Registry Coverage
assert_test(function_exists('thehinduclub_get_tools_seo_registry'), "thehinduclub_get_tools_seo_registry is defined");
$registry = thehinduclub_get_tools_seo_registry();

$required_tools = array(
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

foreach ($required_tools as $rt) {
    assert_test(isset($registry[$rt]), "Registry defines tool '$rt'");
}

// 5. Schema.org WebApplication & FAQPage Validation
foreach ($required_tools as $rt) {
    $schemas = thehinduclub_get_tool_json_ld_schema($rt);
    assert_test(count($schemas) === 2, "Tool '$rt' generates both WebApplication and FAQPage schemas");

    $web_app = $schemas[0];
    $faq_page = $schemas[1];

    assert_test($web_app['@type'] === 'WebApplication', "Tool '$rt' has schema type WebApplication");
    assert_test(!empty($web_app['name']), "Tool '$rt' WebApplication has name");
    assert_test(strpos($web_app['url'], 'https://www.thehindu.club/') === 0, "Tool '$rt' url is canonical HTTPS");
    assert_test(substr($web_app['url'], -1) === '/', "Tool '$rt' canonical URL has trailing slash");
    assert_test(!empty($web_app['applicationCategory']), "Tool '$rt' has applicationCategory");
    assert_test($web_app['offers']['price'] === '0', "Tool '$rt' offers free price 0");

    assert_test($faq_page['@type'] === 'FAQPage', "Tool '$rt' has schema type FAQPage");
    assert_test(!empty($faq_page['mainEntity']) && is_array($faq_page['mainEntity']), "Tool '$rt' has FAQ mainEntity list");
    assert_test(count($faq_page['mainEntity']) >= 2, "Tool '$rt' has at least 2 comprehensive FAQs");

    foreach ($faq_page['mainEntity'] as $idx => $q_entity) {
        assert_test($q_entity['@type'] === 'Question', "Tool '$rt' FAQ $idx is type Question");
        assert_test(!empty($q_entity['name']), "Tool '$rt' FAQ $idx has question name");
        assert_test($q_entity['acceptedAnswer']['@type'] === 'Answer', "Tool '$rt' FAQ $idx has type Answer");
        assert_test(!empty($q_entity['acceptedAnswer']['text']), "Tool '$rt' FAQ $idx has answer text");
    }
}

// 6. Canonical Slug Detection
$_SERVER['REQUEST_URI'] = '/tools/photo-resizer/';
assert_test(thehinduclub_get_current_tool_slug() === 'tools/photo-resizer', "Detects canonical /tools/photo-resizer/");

$_SERVER['REQUEST_URI'] = '/photo-resizer/';
assert_test(thehinduclub_get_current_tool_slug() === 'tools/photo-resizer', "Resolves legacy alias /photo-resizer/ to canonical tools/photo-resizer");

$_SERVER['REQUEST_URI'] = '/tools/dictation-practice/';
assert_test(thehinduclub_get_current_tool_slug() === 'tools/dictation-practice', "Detects canonical /tools/dictation-practice/");

$_SERVER['REQUEST_URI'] = '/dictation-practice/';
assert_test(thehinduclub_get_current_tool_slug() === 'tools/dictation-practice', "Resolves legacy /dictation-practice/ to canonical tools/dictation-practice");

$_SERVER['REQUEST_URI'] = '/tools/';
assert_test(thehinduclub_get_current_tool_slug() === 'tools', "Detects Tools Hub /tools/");

// 7. Sitemap Provider
assert_test(class_exists('TheHinduClub_Tools_Sitemap_Provider'), "TheHinduClub_Tools_Sitemap_Provider class exists");
$provider = new TheHinduClub_Tools_Sitemap_Provider();
$urls = $provider->get_url_list(1);
assert_test(count($urls) === 9, "Sitemap provider lists all 9 tool endpoints");

$locs = array_column($urls, 'loc');
assert_test(in_array('https://www.thehindu.club/tools/', $locs), "Sitemap includes /tools/ hub URL");
assert_test(in_array('https://www.thehindu.club/tools/dictation-practice/', $locs), "Sitemap includes /tools/dictation-practice/");
assert_test(in_array('https://www.thehindu.club/tools/photo-resizer/', $locs), "Sitemap includes /tools/photo-resizer/");

// 8. robots.txt Sitemap Directive
$dummy_robots = "User-agent: *\nAllow: /\n";
$filtered_robots = thehinduclub_tools_robots_txt($dummy_robots, true);
assert_test(strpos($filtered_robots, 'Sitemap: https://www.thehindu.club/sitemap-tools.xml') !== false, "robots.txt includes sitemap-tools.xml");

// 9. Core rel_canonical removal
assert_test(isset($GLOBALS['wp_removed_actions']['wp_head']), "remove_action called for wp_head");
assert_test(in_array('rel_canonical', $GLOBALS['wp_removed_actions']['wp_head']), "Default core rel_canonical is removed to avoid duplicate tags");

echo "\n==========================================\n";
echo "SUMMARY: Passed: $passed, Failed: $failed\n";
echo "==========================================\n";

if ($failed > 0) {
    exit(1);
}
