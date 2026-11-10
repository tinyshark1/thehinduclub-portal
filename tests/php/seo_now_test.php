<?php
/**
 * Test Suite for Entry 28: SEO Audit "Now" Fixes
 * ==============================================
 * Verifies:
 * - Task 1: Typing test target phrase across functions.php, page-typing-tests.php, inc/tools-seo.php
 *   Target: "SSC CGL & CHSL Typing Test (WPM Checker)", zero "SSC/Railway" occurrences.
 * - Task 2: Editorial archive has single H1; embedded content demotes <h1> to <h2> via thc_demote_headings().
 * - Task 3: No &amp;amp; double encoding in title tags and schema; decode before esc_attr() and plain title parts.
 * - Task 4: Post permalinks and archive links collapse repeated slashes; no double slash // in URLs.
 * - Task 5: One date per post: thc_get_post_display_date() with 'd M Y' used consistently.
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

echo "=== Entry 28: SEO Audit 'Now' Fixes Test Suite ===\n\n";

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
// Mock WordPress Environment
// ---------------------------------------------------------
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

$GLOBALS['mock_options'] = array();
$GLOBALS['mock_filters'] = array();
$GLOBALS['mock_posts'] = array();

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
    function add_action() {}
}
if (!function_exists('get_option')) {
    function get_option($name, $default = false) {
        return $GLOBALS['mock_options'][$name] ?? $default;
    }
}
if (!function_exists('get_post')) {
    function get_post($post_id) {
        return $GLOBALS['mock_posts'][$post_id] ?? null;
    }
}
if (!function_exists('get_the_date')) {
    function get_the_date($format = 'd M Y', $post = null) {
        $p = is_object($post) ? $post : (isset($GLOBALS['mock_posts'][$post]) ? $GLOBALS['mock_posts'][$post] : null);
        if ($p && isset($p->post_date)) {
            return date($format, strtotime($p->post_date));
        }
        return date($format, strtotime('2026-10-12 08:00:00'));
    }
}
if (!function_exists('get_permalink')) {
    function get_permalink($post_id = 0) {
        return 'https://thehindu.club//editorial-analysis//13-october-2026-analysis/';
    }
}

// Load tools-seo.php and sections.php
require_once $tools_seo_file;
require_once $sections_file;

// Extract target functions from functions.php for isolated execution
$functions_code = file_get_contents($functions_file);
$clean_func_code = str_replace("\r\n", "\n", $functions_code);

// thehinduclub_tool_meta
preg_match('/function thehinduclub_tool_meta\(\).*?(?=function thehinduclub_get_site_pages_seo)/s', $clean_func_code, $m_meta);
if (!function_exists('thehinduclub_tool_meta') && !empty($m_meta[0])) {
    eval($m_meta[0]);
}

// thc_demote_headings
preg_match('/function thc_demote_headings\(.*?\n\}/s', $clean_func_code, $m_demote);
if (!function_exists('thc_demote_headings') && !empty($m_demote[0])) {
    eval($m_demote[0]);
}

// thehinduclub_sanitize_title_parts
preg_match('/function thehinduclub_sanitize_title_parts\(.*?\n\}/s', $clean_func_code, $m_parts);
if (!function_exists('thehinduclub_sanitize_title_parts') && !empty($m_parts[0])) {
    eval($m_parts[0]);
}

// thehinduclub_tools_document_title
preg_match('/function thehinduclub_tools_document_title\(.*?\n\}/s', $clean_func_code, $m_doc_title);
if (!function_exists('thehinduclub_tools_document_title') && !empty($m_doc_title[0])) {
    // Needs stub for thehinduclub_get_site_pages_seo if not defined
    if (!function_exists('thehinduclub_get_site_pages_seo')) {
        function thehinduclub_get_site_pages_seo() {
            return array(
                'editorial-analysis' => array(
                    'title' => 'Daily Editorial Analysis &amp; Mains Framework — The Hindu Club',
                ),
            );
        }
    }
    eval($m_doc_title[0]);
}

// thc_get_post_display_date
preg_match('/function thc_get_post_display_date\(.*?\n\}/s', $clean_func_code, $m_date);
if (!function_exists('thc_get_post_display_date') && !empty($m_date[0])) {
    eval($m_date[0]);
}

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
assert_test(strpos($functions_code, 'SSC/Railway') === false, "functions.php contains zero occurrences of 'SSC/Railway'");
assert_test(strpos($typing_code, 'SSC/Railway') === false, "page-typing-tests.php contains zero occurrences of 'SSC/Railway'");
$tools_seo_code = file_get_contents($tools_seo_file);
assert_test(strpos($tools_seo_code, 'SSC/Railway') === false, "inc/tools-seo.php contains zero occurrences of 'SSC/Railway'");

echo "\n-- Task 2: Editorial Archive Single H1 & Heading Demotion --\n";
assert_test(function_exists('thc_demote_headings'), "thc_demote_headings function exists");

// Test thc_demote_headings unit logic
$sample_post_html = '<h1 class="entry-title font-bold">Today\'s Editorial Lead</h1><p>Intro paragraph</p><H1 id="pt2">Second Section</H1><div class="card"><h2>Keep H2</h2><h3>Keep H3</h3></div>';
$demoted_html = thc_demote_headings($sample_post_html);

assert_test(strpos($demoted_html, '<h2 class="entry-title font-bold">Today\'s Editorial Lead</h2>') !== false, "Demotes lowercase <h1 class=...> to <h2 class=...>");
assert_test(strpos($demoted_html, '<h2 id="pt2">Second Section</h2>') !== false, "Demotes uppercase <H1 id=...> to <h2 id=...>");
assert_test(strpos($demoted_html, '<h1') === false && strpos($demoted_html, '<H1') === false, "Zero <h1> tags remain in demoted output");
assert_test(strpos($demoted_html, '<h2>Keep H2</h2>') !== false, "Existing <h2> preserved without change");
assert_test(strpos($demoted_html, '<h3>Keep H3</h3>') !== false, "Existing <h3> preserved without change");
assert_test(thc_demote_headings('') === '', "Empty string input returns empty string");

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

// Test thehinduclub_tools_document_title decoding
$_SERVER['REQUEST_URI'] = '/tools/typing-test/';
$doc_title_typing = thehinduclub_tools_document_title('Fallback');
assert_test(strpos($doc_title_typing, 'SSC CGL & CHSL') !== false, "thehinduclub_tools_document_title returns decoded typing test title with plain &");
assert_test(strpos($doc_title_typing, '&amp;') === false, "thehinduclub_tools_document_title contains no &amp;");

$_SERVER['REQUEST_URI'] = '/editorial-analysis/';
$doc_title_ed = thehinduclub_tools_document_title('Fallback');
assert_test(strpos($doc_title_ed, 'Daily Editorial Analysis & Mains Framework') !== false, "thehinduclub_tools_document_title returns decoded editorial title with plain &");
assert_test(strpos($doc_title_ed, '&amp;') === false, "thehinduclub_tools_document_title contains no &amp; for editorial-analysis");

// Test simulated header.php escaping:
// Core wp_get_document_title() returns HTML-escaped string with &amp;.
// header.php decodes before esc_attr() so output contains &amp; exactly once, never &amp;amp;.
$core_simulated_title = 'SSC CGL &amp; CHSL Typing Test (WPM Checker) &#8212; The Hindu Club';
$decoded_page_title = html_entity_decode($core_simulated_title, ENT_QUOTES, 'UTF-8');
$rendered_attr = esc_attr($decoded_page_title);
assert_test(strpos($rendered_attr, '&amp;amp;') === false, "Output attribute never contains &amp;amp;");
assert_test(strpos($rendered_attr, 'SSC CGL &amp; CHSL') !== false, "Output attribute properly escapes plain & to single &amp;");

$header_code = file_get_contents($header_file);
assert_test(strpos($header_code, '$page_title = html_entity_decode((string)$page_title, ENT_QUOTES, \'UTF-8\');') !== false, "header.php decodes \$page_title before output attributes");
assert_test(strpos($header_code, 'html_entity_decode(get_the_title(), ENT_QUOTES, \'UTF-8\')') !== false, "header.php decodes headline schema before esc_attr");

echo "\n-- Task 4: Archive Link Slashes & Double-Slash Guard --\n";
assert_test(function_exists('thehinduclub_filter_post_link'), "thehinduclub_filter_post_link function exists");

// Mock post object
$mock_post = (object) array(
    'ID'        => 999,
    'post_type' => 'post',
);

// 1. Empty section
$link_empty_section = thehinduclub_filter_post_link('https://thehindu.club/?p=999', $mock_post, false);
// With mock post without custom taxonomy, filter resolves canonical section or empty
assert_test(strpos($link_empty_section, '://') !== false, "Generated link has protocol");
$path_part = substr($link_empty_section, strpos($link_empty_section, '://') + 3);
assert_test(strpos($path_part, '//') === false, "Path contains no repeated slashes: '$link_empty_section'");

// 2. Test slash collapse regex directly
$test_double_slash_url = 'https://thehindu.club//editorial-analysis//13-october-2026-analysis//';
$collapsed_url = preg_replace('#(?<!:)//+#', '/', $test_double_slash_url);
assert_test($collapsed_url === 'https://thehindu.club/editorial-analysis/13-october-2026-analysis/', "Collapse regex successfully normalizes repeated slashes");

// 3. Check page-daily-editorial.php uses regex collapse on permalinks
assert_test(strpos($editorial_code, "preg_replace('#(?<!:)//+#', '/', (string)get_permalink())") !== false, "page-daily-editorial.php normalizes \$lead_permalink and \$arc_link with regex");

echo "\n-- Task 5: One Date Per Post (thc_get_post_display_date) --\n";
assert_test(function_exists('thc_get_post_display_date'), "thc_get_post_display_date function exists");

// Case A: Post title contains "13 October 2026" but post_date is "2026-10-12"
$mock_post_1 = (object) array(
    'ID'         => 101,
    'post_title' => 'The Hindu Editorial Analysis 13 October 2026: Fiscal Devolution & Article 270',
    'post_date'  => '2026-10-12 21:00:00',
);
$GLOBALS['mock_posts'][101] = $mock_post_1;

$date_display_short = thc_get_post_display_date(101, 'd M Y');
assert_test($date_display_short === '13 Oct 2026', "thc_get_post_display_date with 'd M Y' extracts '13 Oct 2026' from title date (expected 13 Oct 2026, got $date_display_short)");

// Case B: Post title contains abbreviated month "13 Oct 2026"
$mock_post_2 = (object) array(
    'ID'         => 102,
    'post_title' => 'Daily Analysis 13 Oct 2026 - Centre-State Relations',
    'post_date'  => '2026-10-12 18:00:00',
);
$GLOBALS['mock_posts'][102] = $mock_post_2;
$date_display_short2 = thc_get_post_display_date(102, 'd M Y');
assert_test($date_display_short2 === '13 Oct 2026', "thc_get_post_display_date parses '13 Oct 2026' from title");

// Case C: Post without title date falls back to post_date
$mock_post_3 = (object) array(
    'ID'         => 103,
    'post_title' => 'General Topic Analysis Without Any Date in Headline',
    'post_date'  => '2026-10-12 14:30:00',
);
$GLOBALS['mock_posts'][103] = $mock_post_3;
$date_display_short3 = thc_get_post_display_date(103, 'd M Y');
assert_test($date_display_short3 === '12 Oct 2026', "thc_get_post_display_date falls back to post_date when no title date exists");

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
