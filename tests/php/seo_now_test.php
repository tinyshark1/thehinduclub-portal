<?php
/**
 * Test Suite for Entry 28 & Entry 29: SEO Audit "Now" Fixes
 * ========================================================
 * Verifies:
 * - Task 1: Typing test target phrase across functions.php, page-typing-tests.php, inc/tools-seo.php
 *   Target: "SSC CGL & CHSL Typing Test (WPM Checker)", zero "SSC/Railway" occurrences.
 * - Task 2: Editorial archive has single H1; embedded content demotes <h1> to <h2> via thc_demote_headings().
 *   Calls real function: thc_demote_headings('<h1 class="x">A</h1><p>b</p>') returns '<h2 class="x">A</h2><p>b</p>'.
 * - Task 3: No &amp;amp; double encoding in title tags and schema; decode before esc_attr() and plain title parts.
 *   Calls real function: thehinduclub_tools_document_title() returns a string with no '&amp;'.
 * - Task 4: Post permalinks and archive links collapse repeated slashes; no double slash // in URLs.
 *   Calls real function: thehinduclub_filter_post_link() with an empty section and slashed section returns no '//' after scheme.
 * - Task 5: One date per post: thc_get_post_display_date() with 'd M Y' and thc_get_post_display_iso() for schema.
 *   Calls real function: Post titled "13 October 2026" with WP date 12 Oct gives datePublished starting with '2026-10-13'.
 */

$root_dir = dirname(__DIR__, 2);
$theme_dir = $root_dir . '/theme/thehinduclub-v25';
$functions_file = $theme_dir . '/functions.php';
$header_file    = $theme_dir . '/header.php';
$single_file    = $theme_dir . '/single.php';
$editorial_file = $theme_dir . '/page-daily-editorial.php';
$typing_file    = $theme_dir . '/page-typing-tests.php';
$tools_seo_file = $theme_dir . '/inc/tools-seo.php';
$sections_file  = $theme_dir . '/inc/sections.php';

$passed = 0;
$failed = 0;

function assert_test($condition, $name, $detail = '') {
    global $passed, $failed;
    if ($condition) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name" . ($detail ? " ($detail)" : "") . "\n";
        $failed++;
    }
}

echo "=== Entry 28 & Entry 29: SEO Audit 'Now' Fixes Test Suite ===\n\n";

// 0. PHP Syntax on all modified files
$files_to_lint = array(
    'functions.php' => $functions_file,
    'header.php'    => $header_file,
    'page-daily-editorial.php' => $editorial_file,
    'page-typing-tests.php'    => $typing_file,
    'inc/tools-seo.php'        => $tools_seo_file,
    'inc/sections.php'         => $sections_file,
);

foreach ($files_to_lint as $label => $file_path) {
    assert_test(file_exists($file_path), "File exists: $label");
    $lint = shell_exec('php -l "' . $file_path . '" 2>&1');
    assert_test(strpos($lint, 'No syntax errors detected') !== false, "Valid PHP syntax: $label");
}

// ---------------------------------------------------------
// Mock WordPress Environment (Allows loading functions.php)
// ---------------------------------------------------------
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}
if (!defined('DAY_IN_SECONDS')) define('DAY_IN_SECONDS', 86400);
if (!defined('HOUR_IN_SECONDS')) define('HOUR_IN_SECONDS', 3600);
if (!defined('MINUTE_IN_SECONDS')) define('MINUTE_IN_SECONDS', 60);

if (!class_exists('WP_Sitemaps_Provider')) {
    class WP_Sitemaps_Provider {}
}

$GLOBALS['mock_options'] = array();
$GLOBALS['mock_filters'] = array();
$GLOBALS['mock_actions'] = array();
$GLOBALS['mock_posts'] = array();
$GLOBALS['mock_post_meta'] = array();

if (!function_exists('home_url')) {
    function home_url($path = '/') {
        return 'https://thehindu.club' . ($path ? '/' . ltrim($path, '/') : '');
    }
}
if (!function_exists('user_trailingslashit')) {
    function user_trailingslashit($url) {
        return rtrim($url, '/') . '/';
    }
}
if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
}
if (!function_exists('esc_js')) {
    function esc_js($t) { return addslashes((string)$t); }
}
if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {
        $GLOBALS['mock_filters'][$hook][] = $callback;
    }
}
if (!function_exists('apply_filters')) {
    function apply_filters($hook, $value, ...$args) {
        if (!empty($GLOBALS['mock_filters'][$hook])) {
            foreach ($GLOBALS['mock_filters'][$hook] as $cb) {
                $value = call_user_func_array($cb, array_merge(array($value), $args));
            }
        }
        return $value;
    }
}
if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1) {
        $GLOBALS['mock_actions'][$hook][] = $callback;
    }
}
if (!function_exists('do_action')) {
    function do_action($hook, ...$args) {}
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
if (!function_exists('register_taxonomy')) {
    function register_taxonomy() {}
}
if (!function_exists('register_setting')) {
    function register_setting() {}
}
if (!function_exists('add_settings_field')) {
    function add_settings_field() {}
}
if (!function_exists('add_settings_section')) {
    function add_settings_section() {}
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
    function get_option($name, $default = false) {
        return $GLOBALS['mock_options'][$name] ?? $default;
    }
}
if (!function_exists('update_option')) {
    function update_option($name, $value) {
        $GLOBALS['mock_options'][$name] = $value;
        return true;
    }
}
if (!function_exists('wp_salt')) {
    function wp_salt() { return 'mock-salt-key'; }
}
if (!function_exists('sanitize_text_field')) {
    function sanitize_text_field($str) { return trim(strip_tags((string)$str)); }
}
if (!function_exists('wp_strip_all_tags')) {
    function wp_strip_all_tags($str) { return strip_tags((string)$str); }
}
if (!function_exists('wp_trim_words')) {
    function wp_trim_words($str, $words = 55) { return (string)$str; }
}
if (!function_exists('sanitize_html_class')) {
    function sanitize_html_class($class, $fallback = '') {
        $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$class);
        return $clean !== '' ? $clean : $fallback;
    }
}
if (!function_exists('is_admin')) {
    function is_admin() { return false; }
}
if (!function_exists('is_user_logged_in')) {
    function is_user_logged_in() { return false; }
}
if (!function_exists('current_user_can')) {
    function current_user_can() { return false; }
}
if (!function_exists('is_front_page')) {
    function is_front_page() { return false; }
}
if (!function_exists('is_page')) {
    function is_page($page = '') { return false; }
}
if (!function_exists('is_single')) {
    function is_single($post = '') { return true; }
}
if (!function_exists('is_category')) {
    function is_category() { return false; }
}
if (!function_exists('is_tag')) {
    function is_tag() { return false; }
}
if (!function_exists('is_search')) {
    function is_search() { return false; }
}
if (!function_exists('is_archive')) {
    function is_archive() { return false; }
}
if (!function_exists('has_category')) {
    function has_category($category = '', $post = null) { return false; }
}
if (!function_exists('get_post')) {
    function get_post($post_id = null) {
        if (is_object($post_id)) {
            return $post_id;
        }
        return $GLOBALS['mock_posts'][$post_id] ?? null;
    }
}
if (!function_exists('get_post_meta')) {
    function get_post_meta($id, $key = '', $single = false) {
        return $GLOBALS['mock_post_meta'][$id][$key] ?? ($single ? '' : array());
    }
}
if (!function_exists('get_the_terms')) {
    function get_the_terms($id, $taxonomy) { return false; }
}
if (!function_exists('get_the_ID')) {
    function get_the_ID() { return 1; }
}
if (!function_exists('get_the_title')) {
    function get_the_title($post = 0) {
        $p = get_post($post);
        return $p ? $p->post_title : 'Mock Title';
    }
}
if (!function_exists('get_the_date')) {
    function get_the_date($format = 'd M Y', $post = null) {
        $p = is_object($post) ? $post : get_post($post);
        if ($p && isset($p->post_date)) {
            return date($format, strtotime($p->post_date));
        }
        return date($format, strtotime('2026-10-12 08:30:00'));
    }
}
if (!function_exists('get_the_modified_date')) {
    function get_the_modified_date($format = 'd M Y', $post = null) {
        return date($format, strtotime('2026-10-12 10:00:00'));
    }
}
if (!function_exists('get_permalink')) {
    function get_permalink($post_id = 0) {
        return 'https://thehindu.club//editorial-analysis//13-october-2026-analysis/';
    }
}

// Directly require real theme files
require_once $tools_seo_file;
require_once $sections_file;
require_once $functions_file;

echo "\n-- Task 1: Typing Test Target Phrase Alignment --\n";
// Check tool_meta
$tool_meta = thehinduclub_tool_meta();
assert_test(isset($tool_meta['tools/typing-test']), "thehinduclub_tool_meta has 'tools/typing-test'");
$meta_title = $tool_meta['tools/typing-test']['title'] ?? '';
$meta_desc  = $tool_meta['tools/typing-test']['desc'] ?? '';

assert_test(strpos($meta_title, 'SSC CGL & CHSL Typing Test (WPM Checker)') !== false, "tool_meta title matches target phrase: '$meta_title'");
assert_test(strpos($meta_desc, 'Official TCS iON pattern typing test for SSC CGL, CHSL, RRB NTPC and court exams') !== false, "tool_meta desc mentions SSC CGL, CHSL, RRB NTPC and court exams");
assert_test(strpos($meta_desc, 'Check net WPM, key depressions (KDPH), backspace count and accuracy in real time.') !== false, "tool_meta desc mentions net WPM, KDPH, backspace count and accuracy");

// Check tools SEO registry
$seo_registry = thehinduclub_get_tools_seo_registry();
assert_test(isset($seo_registry['tools/typing-test']), "tools SEO registry has 'tools/typing-test'");
$seo_name = $seo_registry['tools/typing-test']['name'] ?? '';
assert_test($seo_name === 'SSC CGL & CHSL Typing Test (WPM Checker)', "tools SEO registry schema 'name' is exact target phrase: '$seo_name'");

// Check page-typing-tests.php H1
$typing_code = file_get_contents($typing_file);
preg_match('/<h1[^>]*>(.*?)<\/h1>/s', $typing_code, $h1_match);
$h1_content = trim($h1_match[1] ?? '');
assert_test(strpos($h1_content, 'SSC CGL & CHSL Typing Test (WPM Checker)') !== false, "page-typing-tests.php H1 contains target phrase: '$h1_content'");

// Check schema output from thehinduclub_get_tool_json_ld_schema
$json_ld = thehinduclub_get_tool_json_ld_schema('tools/typing-test');
assert_test(!empty($json_ld) && isset($json_ld[0]['name']), "JSON-LD schema generated for tools/typing-test");
assert_test($json_ld[0]['name'] === 'SSC CGL & CHSL Typing Test (WPM Checker)', "JSON-LD name matches target phrase: '{$json_ld[0]['name']}'");
assert_test(strpos($json_ld[0]['name'], 'SSC/Railway') === false, "JSON-LD schema name contains zero 'SSC/Railway'");

// Check simulated header rendered meta and title
$_SERVER['REQUEST_URI'] = '/tools/typing-test/';
$current_tool = thehinduclub_tool_meta()['tools/typing-test'];
$rendered_title = html_entity_decode($current_tool['title'], ENT_QUOTES, 'UTF-8');
$rendered_desc  = esc_attr($current_tool['desc']);
assert_test(strpos($rendered_title, 'SSC CGL & CHSL') !== false, "Rendered <title> contains 'SSC CGL & CHSL'");
assert_test(strpos($rendered_title, 'SSC/Railway') === false, "Rendered <title> contains zero 'SSC/Railway'");
assert_test(strpos($rendered_desc, 'SSC CGL, CHSL') !== false, "Rendered meta description contains 'SSC CGL, CHSL'");
assert_test(strpos($rendered_desc, 'SSC/Railway') === false, "Rendered meta description contains zero 'SSC/Railway'");
assert_test(strpos($h1_content, 'SSC/Railway') === false, "Rendered <h1> contains zero 'SSC/Railway'");

// Check zero occurrences of "SSC/Railway" across changed files
$functions_code = file_get_contents($functions_file);
assert_test(strpos($functions_code, 'SSC/Railway') === false, "functions.php contains zero occurrences of 'SSC/Railway'");
assert_test(strpos($typing_code, 'SSC/Railway') === false, "page-typing-tests.php contains zero occurrences of 'SSC/Railway'");
$tools_seo_code = file_get_contents($tools_seo_file);
assert_test(strpos($tools_seo_code, 'SSC/Railway') === false, "inc/tools-seo.php contains zero occurrences of 'SSC/Railway'");

echo "\n-- Task 2: Editorial Archive Single H1 & Heading Demotion --\n";
assert_test(function_exists('thc_demote_headings'), "thc_demote_headings function exists in loaded functions.php");

// Test thc_demote_headings unit logic (Real function execution)
$sample_post_html = '<h1 class="entry-title font-bold">Today\'s Editorial Lead</h1><p>Intro paragraph</p><H1 id="pt2">Second Section</H1><div class="card"><h2>Keep H2</h2><h3>Keep H3</h3></div>';
$demoted_html = thc_demote_headings($sample_post_html);

assert_test(strpos($demoted_html, '<h2 class="entry-title font-bold">Today\'s Editorial Lead</h2>') !== false, "Demotes lowercase <h1 class=...> to <h2 class=...>");
assert_test(strpos($demoted_html, '<h2 id="pt2">Second Section</h2>') !== false, "Demotes uppercase <H1 id=...> to <h2 id=...>");
assert_test(strpos($demoted_html, '<h1') === false && strpos($demoted_html, '<H1') === false, "Zero <h1> tags remain in demoted output");
assert_test(strpos($demoted_html, '<h2>Keep H2</h2>') !== false, "Existing <h2> preserved without change");
assert_test(strpos($demoted_html, '<h3>Keep H3</h3>') !== false, "Existing <h3> preserved without change");
assert_test(thc_demote_headings('') === '', "Empty string input returns empty string");

// Entry 29 requirement: thc_demote_headings('<h1 class="x">A</h1><p>b</p>') must return '<h2 class="x">A</h2><p>b</p>'
$entry29_h1_test = thc_demote_headings('<h1 class="x">A</h1><p>b</p>');
assert_test($entry29_h1_test === '<h2 class="x">A</h2><p>b</p>', "Entry 29: thc_demote_headings('<h1 class=\"x\">A</h1><p>b</p>') returns '<h2 class=\"x\">A</h2><p>b</p>'");

// Test page-daily-editorial.php static H1 count
$editorial_code = file_get_contents($editorial_file);
preg_match_all('/<h1\b[^>]*>/i', $editorial_code, $all_h1s);
assert_test(count($all_h1s[0]) === 1, "page-daily-editorial.php contains exactly one static <h1> tag (found: " . count($all_h1s[0]) . ")");

// Verify both embedded content renders use thc_demote_headings
$demote_calls = substr_count($editorial_code, 'thc_demote_headings');
assert_test($demote_calls >= 2, "page-daily-editorial.php wraps both embedded the_content calls with thc_demote_headings (found: $demote_calls)");

echo "\n-- Task 3: &amp;amp; Double-Escaping Elimination --\n";
assert_test(function_exists('thehinduclub_sanitize_title_parts'), "thehinduclub_sanitize_title_parts function exists");
$raw_parts = array(
    'title' => 'SSC CGL &amp; CHSL Typing Test (WPM Checker)',
    'site'  => 'The Hindu Club &amp; Portal',
);
$sanitized_parts = thehinduclub_sanitize_title_parts($raw_parts);
assert_test($sanitized_parts['title'] === 'SSC CGL & CHSL Typing Test (WPM Checker)', "thehinduclub_sanitize_title_parts decodes &amp; to plain &");
assert_test($sanitized_parts['site'] === 'The Hindu Club & Portal', "thehinduclub_sanitize_title_parts decodes site part to plain &");

// Test real thehinduclub_tools_document_title()
$_SERVER['REQUEST_URI'] = '/tools/typing-test/';
$doc_title_typing = thehinduclub_tools_document_title('Fallback');
assert_test(strpos($doc_title_typing, 'SSC CGL & CHSL') !== false, "thehinduclub_tools_document_title returns decoded typing test title with plain &");
assert_test(strpos($doc_title_typing, '&amp;') === false, "Entry 29: thehinduclub_tools_document_title returns a string with no &amp; (got '$doc_title_typing')");

$_SERVER['REQUEST_URI'] = '/editorial-analysis/';
$doc_title_ed = thehinduclub_tools_document_title('Fallback');
assert_test(strpos($doc_title_ed, 'Daily Editorial Analysis & Mains') !== false, "thehinduclub_tools_document_title returns decoded editorial title with plain &");
assert_test(strpos($doc_title_ed, '&amp;') === false, "thehinduclub_tools_document_title contains no &amp; for editorial-analysis");

// Test simulated header.php escaping:
// Before fix: core wp_get_document_title() returns HTML-escaped string with &amp;. Running esc_attr() produces &amp;amp;.
$core_simulated_title = 'SSC CGL &amp; CHSL Typing Test (WPM Checker) &#8212; The Hindu Club';
$unfixed_rendered_attr = esc_attr($core_simulated_title);
assert_test(strpos($unfixed_rendered_attr, '&amp;amp;') !== false, "Evidence (Task 3 bug reproduced): esc_attr(core_title) produces double-encoded '&amp;amp;'");

// After fix: decode before esc_attr() produces single &amp;
$decoded_page_title = html_entity_decode($core_simulated_title, ENT_QUOTES, 'UTF-8');
$rendered_attr = esc_attr($decoded_page_title);
assert_test(strpos($rendered_attr, '&amp;amp;') === false, "Fixed output attribute never contains &amp;amp;");
assert_test(strpos($rendered_attr, 'SSC CGL &amp; CHSL') !== false, "Fixed output attribute properly escapes plain & to single &amp;");

$header_code = file_get_contents($header_file);
assert_test(strpos($header_code, '$page_title = html_entity_decode((string)$page_title, ENT_QUOTES, \'UTF-8\');') !== false, "header.php decodes \$page_title before output attributes");
assert_test(strpos($header_code, 'html_entity_decode(get_the_title(), ENT_QUOTES, \'UTF-8\')') !== false, "header.php decodes headline schema before esc_attr");

echo "\n-- Task 4: Archive Link Slashes & Double-Slash Guard --\n";
assert_test(function_exists('thehinduclub_filter_post_link'), "thehinduclub_filter_post_link function exists");

// Mock post objects
$mock_post = (object) array(
    'ID'        => 999,
    'post_type' => 'post',
    'post_name' => 'sample-test-post',
);

// Entry 29 requirement: thehinduclub_filter_post_link with an empty section and a slashed section
// 1. Empty section
$empty_section_filter = function($section, $post) { return ''; };
add_filter('thehinduclub_post_section', $empty_section_filter);
$link_empty_section = thehinduclub_filter_post_link('https://thehindu.club/?p=999', $mock_post, false);
$GLOBALS['mock_filters']['thehinduclub_post_section'] = array(); // clear

assert_test(strpos($link_empty_section, '://') !== false, "Generated link has scheme");
$path_empty = substr($link_empty_section, strpos($link_empty_section, '://') + 3);
assert_test(strpos($path_empty, '//') === false, "Entry 29: thehinduclub_filter_post_link with empty section returns no '//' after scheme ('$link_empty_section')");

// 2. Slashed section
$slashed_section_filter = function($section, $post) { return '/editorial-analysis/'; };
add_filter('thehinduclub_post_section', $slashed_section_filter);
$link_slashed_section = thehinduclub_filter_post_link('https://thehindu.club/?p=999', $mock_post, false);
$GLOBALS['mock_filters']['thehinduclub_post_section'] = array(); // clear

$path_slashed = substr($link_slashed_section, strpos($link_slashed_section, '://') + 3);
assert_test(strpos($path_slashed, '//') === false, "Entry 29: thehinduclub_filter_post_link with slashed section returns no '//' after scheme ('$link_slashed_section')");

// 3. Test collapse regex directly
$test_double_slash_url = 'https://thehindu.club//editorial-analysis//13-october-2026-analysis//';
$collapsed_url = preg_replace('#(?<!:)//+#', '/', $test_double_slash_url);
assert_test($collapsed_url === 'https://thehindu.club/editorial-analysis/13-october-2026-analysis/', "Collapse regex successfully normalizes repeated slashes");

// 4. Check page-daily-editorial.php uses regex collapse on permalinks
assert_test(strpos($editorial_code, "preg_replace('#(?<!:)//+#', '/', (string)get_permalink())") !== false, "page-daily-editorial.php normalizes \$lead_permalink and \$arc_link with regex");

echo "\n-- Task 5: One Date Per Post (thc_get_post_display_date & thc_get_post_display_iso) --\n";
assert_test(function_exists('thc_get_post_display_date'), "thc_get_post_display_date function exists");
assert_test(function_exists('thc_get_post_display_iso'), "thc_get_post_display_iso function exists");

// Case A: Post title contains "13 October 2026" but post_date is "2026-10-12 08:30:00"
$mock_post_1 = (object) array(
    'ID'         => 101,
    'post_title' => 'The Hindu Editorial Analysis 13 October 2026: Fiscal Devolution & Article 270',
    'post_date'  => '2026-10-12 08:30:00',
);
$GLOBALS['mock_posts'][101] = $mock_post_1;

$date_display_short = thc_get_post_display_date(101, 'd M Y');
assert_test($date_display_short === '13 Oct 2026', "thc_get_post_display_date with 'd M Y' extracts '13 Oct 2026' from title date (expected 13 Oct 2026, got $date_display_short)");

// Entry 29 requirement: Post titled "13 October 2026" with WP date 12 Oct gives datePublished starting with 2026-10-13
$date_iso_published = thc_get_post_display_iso(101);
assert_test(strpos($date_iso_published, '2026-10-13') === 0, "Entry 29: Post titled '13 October 2026' with WP date 12 Oct gives datePublished starting with '2026-10-13' (got '$date_iso_published')");

// Case B: Post title contains abbreviated month "13 Oct 2026"
$mock_post_2 = (object) array(
    'ID'         => 102,
    'post_title' => 'Daily Analysis 13 Oct 2026 - Centre-State Relations',
    'post_date'  => '2026-10-12 18:00:00',
);
$GLOBALS['mock_posts'][102] = $mock_post_2;
$date_display_short2 = thc_get_post_display_date(102, 'd M Y');
assert_test($date_display_short2 === '13 Oct 2026', "thc_get_post_display_date parses '13 Oct 2026' from title");
$date_iso_published2 = thc_get_post_display_iso(102);
assert_test(strpos($date_iso_published2, '2026-10-13') === 0, "thc_get_post_display_iso parses '13 Oct 2026' from title (got '$date_iso_published2')");

// Case C: Post without title date falls back to post_date
$mock_post_3 = (object) array(
    'ID'         => 103,
    'post_title' => 'General Topic Analysis Without Any Date in Headline',
    'post_date'  => '2026-10-12 14:30:00',
);
$GLOBALS['mock_posts'][103] = $mock_post_3;
$date_display_short3 = thc_get_post_display_date(103, 'd M Y');
assert_test($date_display_short3 === '12 Oct 2026', "thc_get_post_display_date falls back to post_date when no title date exists");
$date_iso_published3 = thc_get_post_display_iso(103);
assert_test(strpos($date_iso_published3, '2026-10-12') === 0, "thc_get_post_display_iso falls back to post_date when no title date exists (got '$date_iso_published3')");

// Check header.php datePublished integration
assert_test(strpos($header_code, 'thc_get_post_display_iso') !== false, "header.php uses thc_get_post_display_iso() for schema datePublished");
assert_test(strpos($header_code, '"dateModified": "<?php echo get_the_modified_date(\'c\'); ?>"') !== false, "header.php keeps get_the_modified_date('c') unchanged");

// Check single.php lines 31 and 175
$single_code = file_get_contents($single_file);
assert_test(strpos($single_code, "Published: <?php echo esc_html(thc_get_post_display_date(get_the_ID(), 'd M Y')); ?>") !== false, "single.php uses thc_get_post_display_date with 'd M Y'");

// Check page-daily-editorial.php date calls
assert_test(strpos($editorial_code, "thc_get_post_display_date(\$lead_id, 'd M Y')") !== false, "page-daily-editorial.php uses 'd M Y' for lead edition date");
assert_test(strpos($editorial_code, "thc_get_post_display_date(get_the_ID(), 'd M Y')") !== false, "page-daily-editorial.php uses 'd M Y' for lead article date");
assert_test(strpos($editorial_code, "thc_get_post_display_date(\$arc_id, 'd M Y')") !== false, "page-daily-editorial.php uses 'd M Y' for archive article date");

echo "\n==========================================\n";
echo "SUMMARY: Passed: $passed, Failed: $failed\n";
echo "==========================================\n";

if ($failed > 0) {
    exit(1);
}
