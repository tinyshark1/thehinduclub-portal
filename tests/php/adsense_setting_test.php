<?php
/**
 * Test Suite for AdSense Wiring & Setting Fallbacks
 * =================================================
 * Verifies that Google AdSense scripts and ad units render ONLY when explicitly configured,
 * and render nothing by default (empty defaults).
 */

$root_dir = dirname(__DIR__, 2);
$theme_dir = $root_dir . '/theme/thehinduclub-v25';
$functions_file = $theme_dir . '/functions.php';
$header_file    = $theme_dir . '/header.php';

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

// 1. PHP Syntax validation
$lint_functions = shell_exec('php -l "' . $functions_file . '" 2>&1');
assert_test(strpos($lint_functions, 'No syntax errors detected') !== false, "functions.php has valid PHP syntax");

$lint_header = shell_exec('php -l "' . $header_file . '" 2>&1');
assert_test(strpos($lint_header, 'No syntax errors detected') !== false, "header.php has valid PHP syntax");

// 2. Mock WordPress Environment
if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

$GLOBALS['mock_options'] = array();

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

if (!function_exists('sanitize_html_class')) {
    function sanitize_html_class($class, $fallback = '') {
        $clean = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$class);
        return $clean !== '' ? $clean : $fallback;
    }
}

if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url) {
        return filter_var($url, FILTER_SANITIZE_URL);
    }
}

if (!function_exists('add_action')) {
    function add_action($hook, $callback, $priority = 10, $accepted_args = 1) {}
}

if (!function_exists('add_filter')) {
    function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {}
}

if (!function_exists('register_setting')) {
    function register_setting($option_group, $option_name, $args = array()) {}
}

if (!function_exists('add_settings_field')) {
    function add_settings_field($id, $title, $callback, $page, $section = 'default', $args = array()) {}
}

// Extract and eval the AdSense helper functions
$functions_code = file_get_contents($functions_file);

// Verify functions exist in code
assert_test(strpos($functions_code, 'function thehinduclub_get_adsense_client') !== false, "thehinduclub_get_adsense_client is defined");
assert_test(strpos($functions_code, 'function thehinduclub_ad_slot') !== false, "thehinduclub_ad_slot is defined");
assert_test(strpos($functions_code, 'function thehinduclub_register_adsense_settings') !== false, "thehinduclub_register_adsense_settings is defined");

// Extract the AdSense functions block and eval it in isolation
$clean_code = str_replace("\r\n", "\n", $functions_code);
preg_match('/function thehinduclub_get_adsense_client\(\).*?\n\}/s', $clean_code, $m1);
preg_match('/function thehinduclub_ad_slot\(.*?\n\}/s', $clean_code, $m2);

if (!function_exists('thehinduclub_get_adsense_client')) {
    if (!empty($m1[0])) {
        eval($m1[0]);
    }
}
if (!function_exists('thehinduclub_ad_slot')) {
    if (!empty($m2[0])) {
        eval($m2[0]);
    }
}

// 3. Test Empty Default Behavior
$GLOBALS['mock_options']['thehinduclub_adsense_client'] = '';
$client = thehinduclub_get_adsense_client();
assert_test($client === '', "thehinduclub_get_adsense_client returns empty string by default");

ob_start();
thehinduclub_ad_slot('9876543210');
$ad_output = ob_get_clean();
assert_test(empty($ad_output), "thehinduclub_ad_slot outputs nothing when client is empty");

ob_start();
thehinduclub_ad_slot('');
$ad_empty_slot = ob_get_clean();
assert_test(empty($ad_empty_slot), "thehinduclub_ad_slot outputs nothing when slot_id is empty");

// 4. Test Configured Behavior via WordPress Option
$test_pub_id = 'ca-pub-9196669065377363';
$GLOBALS['mock_options']['thehinduclub_adsense_client'] = $test_pub_id;
$client_configured = thehinduclub_get_adsense_client();
assert_test($client_configured === $test_pub_id, "thehinduclub_get_adsense_client returns option value when configured with valid ca-pub format");

ob_start();
thehinduclub_ad_slot('1234567890');
$ad_active_output = ob_get_clean();
assert_test(strpos($ad_active_output, 'class="adsbygoogle"') !== false, "thehinduclub_ad_slot outputs adsbygoogle container when configured");
assert_test(strpos($ad_active_output, 'data-ad-client="' . $test_pub_id . '"') !== false, "thehinduclub_ad_slot outputs correct data-ad-client");
assert_test(strpos($ad_active_output, 'data-ad-slot="1234567890"') !== false, "thehinduclub_ad_slot outputs correct data-ad-slot");

// 5. Test Strict Format Validation (^ca-pub-\d{16}$)
$invalid_clients = array(
    'invalid-client',
    'pub-9196669065377363',           // missing ca-
    'ca-pub-919666906537',            // 12 digits (too short)
    'ca-pub-91966690653773631',        // 17 digits (too long)
    'ca-pub-919666906537736a',        // non-digit character
    '<script>alert("xss")</script>',   // XSS attempt
    'ca-pub-9196669065377363; DROP',   // SQL injection attempt
    'ca-pub- 9196669065377363',       // whitespace inside
);

foreach ($invalid_clients as $inv) {
    $GLOBALS['mock_options']['thehinduclub_adsense_client'] = $inv;
    $res = thehinduclub_get_adsense_client();
    assert_test($res === '', "Invalid client '$inv' is rejected and treated as empty string");

    ob_start();
    thehinduclub_ad_slot('1234567890');
    $inv_ad_output = ob_get_clean();
    assert_test(empty($inv_ad_output), "thehinduclub_ad_slot outputs nothing for invalid client '$inv'");
}

// 6. Test Header Script Tag Logic
$header_code = file_get_contents($header_file);
assert_test(strpos($header_code, 'thehinduclub_get_adsense_client') !== false, "header.php checks thehinduclub_get_adsense_client()");
assert_test(strpos($header_code, '!empty($adsense_client)') !== false, "header.php conditionally renders only when client is not empty");
assert_test(strpos($header_code, '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9196669065377363"') === false, "header.php contains NO hardcoded ca-pub publisher ID");

echo "\n==========================================\n";
echo "SUMMARY: Passed: $passed, Failed: $failed\n";
echo "==========================================\n";

if ($failed > 0) {
    exit(1);
}
