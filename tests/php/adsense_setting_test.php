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
$GLOBALS['mock_filters'] = array();
$GLOBALS['mock_registered_settings'] = array();
$GLOBALS['mock_settings_fields'] = array();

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

if (!function_exists('get_option')) {
    function get_option($name, $default = false) {
        $passed_default = func_num_args() > 1;
        if (array_key_exists($name, $GLOBALS['mock_options'])) {
            return $GLOBALS['mock_options'][$name];
        }
        if ($passed_default) {
            $default_val = $default;
        } elseif (isset($GLOBALS['mock_registered_settings'][$name]['default'])) {
            $default_val = $GLOBALS['mock_registered_settings'][$name]['default'];
        } else {
            $default_val = false;
        }
        if (function_exists('apply_filters')) {
            $default_val = apply_filters("default_option_{$name}", $default_val, $name, $passed_default);
        }
        return $default_val;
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

if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('sanitize_text_field')) {
    function sanitize_text_field($str) {
        return trim(strip_tags((string)$str));
    }
}

if (!function_exists('register_setting')) {
    function register_setting($option_group, $option_name, $args = array()) {
        $GLOBALS['mock_registered_settings'][$option_name] = $args;
    }
}

if (!function_exists('add_settings_field')) {
    function add_settings_field($id, $title, $callback, $page, $section = 'default', $args = array()) {
        $GLOBALS['mock_settings_fields'][$id] = array(
            'id'       => $id,
            'title'    => $title,
            'callback' => $callback,
            'page'     => $page,
            'section'  => $section,
            'args'     => $args,
        );
    }
}

// Extract and eval the AdSense helper functions
$functions_code = file_get_contents($functions_file);

// Verify functions exist in code
assert_test(strpos($functions_code, 'function thehinduclub_get_adsense_client') !== false, "thehinduclub_get_adsense_client is defined");
assert_test(strpos($functions_code, 'function thehinduclub_get_default_ad_slots') !== false, "thehinduclub_get_default_ad_slots is defined");
assert_test(strpos($functions_code, 'function thehinduclub_ad_slot') !== false, "thehinduclub_ad_slot is defined");
assert_test(strpos($functions_code, 'function thehinduclub_register_adsense_settings') !== false, "thehinduclub_register_adsense_settings is defined");

// Extract the AdSense functions block and eval it in isolation
$clean_code = str_replace("\r\n", "\n", $functions_code);
preg_match('/function thehinduclub_get_adsense_client\(\).*?\n\}/s', $clean_code, $m1);
preg_match('/function thehinduclub_get_default_ad_slots\(\).*?\n\}/s', $clean_code, $m_def);
preg_match('/function thehinduclub_ad_slot\(.*?\n\}/s', $clean_code, $m2);

if (!function_exists('thehinduclub_get_adsense_client')) {
    if (!empty($m1[0])) {
        eval($m1[0]);
    }
}
if (!function_exists('thehinduclub_get_default_ad_slots')) {
    if (!empty($m_def[0])) {
        eval($m_def[0]);
    }
}
if (function_exists('thehinduclub_get_default_ad_slots')) {
    add_filter('default_option_thehinduclub_ad_slots', 'thehinduclub_get_default_ad_slots');
}
if (!function_exists('thehinduclub_ad_slot')) {
    if (!empty($m2[0])) {
        eval($m2[0]);
    }
}

$start_san = strpos($clean_code, 'function thehinduclub_sanitize_ad_slots');
$end_san   = strpos($clean_code, 'function thehinduclub_register_adsense_settings');
if (!function_exists('thehinduclub_sanitize_ad_slots') && $start_san !== false && $end_san !== false) {
    $m3_code = substr($clean_code, $start_san, $end_san - $start_san);
    eval($m3_code);
}

$start_reg = strpos($clean_code, 'function thehinduclub_register_adsense_settings');
$end_reg   = strpos($clean_code, "add_action('admin_init', 'thehinduclub_register_adsense_settings');");
if (!function_exists('thehinduclub_register_adsense_settings') && $start_reg !== false && $end_reg !== false) {
    $m4_code = substr($clean_code, $start_reg, $end_reg - $start_reg);
    eval($m4_code);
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

// 7. Test Entry 26: Manual AdSense Slot IDs Settings UI & Sanitization
thehinduclub_register_adsense_settings();

assert_test(isset($GLOBALS['mock_settings_fields']['thehinduclub_ad_slots']), "add_settings_field called for thehinduclub_ad_slots");

// Verify default slot IDs defined by thehinduclub_get_default_ad_slots()
$real_defaults = thehinduclub_get_default_ad_slots();
assert_test(is_array($real_defaults), "thehinduclub_get_default_ad_slots returns an array");
assert_test(isset($real_defaults['post_after_first_section']) && $real_defaults['post_after_first_section'] === '1699672938', "Default post_after_first_section is 1699672938");
assert_test(isset($real_defaults['post_end']) && $real_defaults['post_end'] === '1047122157', "Default post_end is 1047122157");
assert_test(isset($real_defaults['tool_below_result']) && $real_defaults['tool_below_result'] === '3533684693', "Default tool_below_result is 3533684693");
assert_test(isset($real_defaults['tools_hub_after']) && $real_defaults['tools_hub_after'] === '7690366218', "Default tools_hub_after is 7690366218");

// Verify register_setting registers all 4 real slot IDs in 'default'
assert_test(
    isset($GLOBALS['mock_registered_settings']['thehinduclub_ad_slots']['default']) &&
    $GLOBALS['mock_registered_settings']['thehinduclub_ad_slots']['default'] === $real_defaults,
    "register_setting('thehinduclub_ad_slots') registers all 4 real slot IDs in 'default' array"
);

// Verify get_option('thehinduclub_ad_slots') returns the 4 real slot IDs when option is unsaved
unset($GLOBALS['mock_options']['thehinduclub_ad_slots']);
$unsaved_slots = get_option('thehinduclub_ad_slots');
assert_test(is_array($unsaved_slots), "get_option('thehinduclub_ad_slots') returns an array when unsaved");
assert_test($unsaved_slots === $real_defaults, "get_option('thehinduclub_ad_slots') returns all 4 real slot IDs when nothing has been saved yet");

// Verify settings UI pre-fills all 4 real slot IDs on fresh install / unsaved option
ob_start();
call_user_func($GLOBALS['mock_settings_fields']['thehinduclub_ad_slots']['callback']);
$fresh_ui_output = ob_get_clean();

foreach ($real_defaults as $pos => $expected_val) {
    assert_test(
        strpos($fresh_ui_output, 'name="thehinduclub_ad_slots[' . $pos . ']"') !== false,
        "Fresh UI renders input with name='thehinduclub_ad_slots[$pos]'"
    );
    assert_test(
        strpos($fresh_ui_output, 'value="' . $expected_val . '"') !== false,
        "Fresh UI pre-fills real default slot ID '$expected_val' for position '$pos'"
    );
}

// Verify thehinduclub_ad_slot renders with the default slot ID when option is unsaved
$GLOBALS['mock_options']['thehinduclub_adsense_client'] = 'ca-pub-9196669065377363';
unset($GLOBALS['mock_options']['thehinduclub_ad_slots']);
ob_start();
thehinduclub_ad_slot('post_after_first_section');
$fresh_ad_output = ob_get_clean();
assert_test(
    strpos($fresh_ad_output, 'data-ad-slot="1699672938"') !== false,
    "thehinduclub_ad_slot renders default slot ID 1699672938 for post_after_first_section when unsaved"
);

// Verify settings UI populates custom values when option IS saved
$GLOBALS['mock_options']['thehinduclub_ad_slots'] = array(
    'post_after_first_section' => '1111111111',
    'post_end'                 => '2222222222',
    'tool_below_result'        => '3333333333',
    'tools_hub_after'          => '4444444444',
);

ob_start();
call_user_func($GLOBALS['mock_settings_fields']['thehinduclub_ad_slots']['callback']);
$slots_ui_output = ob_get_clean();

$expected_positions = array(
    'post_after_first_section' => '1111111111',
    'post_end'                 => '2222222222',
    'tool_below_result'        => '3333333333',
    'tools_hub_after'          => '4444444444',
);

foreach ($expected_positions as $pos => $expected_val) {
    assert_test(
        strpos($slots_ui_output, 'name="thehinduclub_ad_slots[' . $pos . ']"') !== false,
        "Settings UI renders input with name='thehinduclub_ad_slots[$pos]'"
    );
    assert_test(
        strpos($slots_ui_output, 'value="' . $expected_val . '"') !== false,
        "Settings UI populates correct value for position '$pos'"
    );
}

assert_test(
    strpos($slots_ui_output, 'Leave a position blank to skip that ad slot') !== false,
    "Settings UI includes description instructing user on how to obtain and configure slot IDs"
);

// Verify sanitize_callback for thehinduclub_ad_slots
assert_test(
    isset($GLOBALS['mock_registered_settings']['thehinduclub_ad_slots']['sanitize_callback']) &&
    $GLOBALS['mock_registered_settings']['thehinduclub_ad_slots']['sanitize_callback'] === 'thehinduclub_sanitize_ad_slots',
    "thehinduclub_ad_slots is registered with sanitize_callback 'thehinduclub_sanitize_ad_slots'"
);

// Test sanitization strips <script> tags and whitespace, drops non-scalar entries
$xss_input = array(
    'post_end'          => '<script>alert("xss")</script>9876543210',
    'tool_below_result' => "  1234567890\n",
    'malformed<tag>'    => '999',
    'invalid_nested'    => array('bad' => 'nested_array'),
);

$sanitized = thehinduclub_sanitize_ad_slots($xss_input);

assert_test(
    isset($sanitized['post_end']) && $sanitized['post_end'] === '9876543210',
    "thehinduclub_sanitize_ad_slots strips <script> tags from submitted slot ID"
);
assert_test(
    strpos($sanitized['post_end'], '<script>') === false,
    "thehinduclub_sanitize_ad_slots contains NO script tags"
);
assert_test(
    isset($sanitized['tool_below_result']) && $sanitized['tool_below_result'] === '1234567890',
    "thehinduclub_sanitize_ad_slots trims whitespace"
);
assert_test(
    !isset($sanitized['invalid_nested']),
    "thehinduclub_sanitize_ad_slots drops non-scalar nested arrays"
);
assert_test(
    isset($sanitized['malformedtag']),
    "thehinduclub_sanitize_ad_slots cleans malformed keys"
);

// Verify thehinduclub_ad_slot renders when thehinduclub_ad_slots option is set
$GLOBALS['mock_options']['thehinduclub_adsense_client'] = 'ca-pub-9196669065377363';
$GLOBALS['mock_options']['thehinduclub_ad_slots'] = array(
    'post_end' => '8888888888',
);

ob_start();
thehinduclub_ad_slot('post_end');
$slot_rendered_output = ob_get_clean();

assert_test(
    strpos($slot_rendered_output, 'data-ad-slot="8888888888"') !== false,
    "thehinduclub_ad_slot correctly reads and renders slot ID from thehinduclub_ad_slots option"
);

echo "\n==========================================\n";
echo "SUMMARY: Passed: $passed, Failed: $failed\n";
echo "==========================================\n";

if ($failed > 0) {
    exit(1);
}
