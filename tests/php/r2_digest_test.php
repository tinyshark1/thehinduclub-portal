<?php
/**
 * Unit tests for thehinduclub_get_current_monthly_digest() in inc/r2-uploader.php
 */

define('ABSPATH', __DIR__ . '/../../');

$options_store = array();
$mock_current_time = array('F' => 'November', 'Y' => '2026');

function current_time($type) {
    global $mock_current_time;
    return $mock_current_time[$type] ?? date($type);
}

function get_option($key, $default = false) {
    global $options_store;
    return $options_store[$key] ?? $default;
}

function esc_url($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

function esc_attr($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function esc_html($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function __($text, $domain = 'default') {
    return $text;
}

function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {
    // mock
}

function get_template_directory() {
    return dirname(__DIR__, 2) . '/theme/thehinduclub-v25';
}

function get_template_directory_uri() {
    return 'https://thehindu.club/wp-content/themes/thehinduclub-v25';
}

require_once get_template_directory() . '/inc/r2-uploader.php';

$passed = 0;
$failed = 0;

function assert_test($cond, $name) {
    global $passed, $failed;
    if ($cond) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name\n";
        $failed++;
    }
}

echo "--- Testing thehinduclub_get_current_monthly_digest() ---\n";

// Case 1: Today is November 2026, but only September 2026 digest exists locally
$mock_current_time = array('F' => 'November', 'Y' => '2026');
$digest = thehinduclub_get_current_monthly_digest();
assert_test($digest === null, "Stale September 2026 digest returns null when current month is November 2026");

// Case 2: Today is September 2026 (matching existing local file)
$mock_current_time = array('F' => 'September', 'Y' => '2026');
$digest_sept = thehinduclub_get_current_monthly_digest();
assert_test($digest_sept !== null, "Matching September 2026 digest returns array");
assert_test(isset($digest_sept['url']) && strpos($digest_sept['url'], 'TheHinduClub_Monthly_Digest_September_2026.pdf') !== false, "Digest URL points to September 2026 PDF");
assert_test($digest_sept['is_r2'] === false, "Local digest has is_r2 === false");
assert_test($digest_sept['month'] === 'September' && $digest_sept['year'] === '2026', "Digest month and year match September 2026");

// Case 3: Today is November 2026, and R2 option is set for November 2026
$mock_current_time = array('F' => 'November', 'Y' => '2026');
$options_store['thehinduclub_monthly_digest'] = array(
    'month' => 'November',
    'year'  => '2026',
    'url'   => 'https://cdn.thehindu.club/pdfs/TheHinduClub_Monthly_Digest_November_2026.pdf',
);
$digest_nov_r2 = thehinduclub_get_current_monthly_digest();
assert_test($digest_nov_r2 !== null, "R2 current-month digest returns array");
assert_test($digest_nov_r2['is_r2'] === true, "R2 digest has is_r2 === true");
assert_test($digest_nov_r2['url'] === 'https://cdn.thehindu.club/pdfs/TheHinduClub_Monthly_Digest_November_2026.pdf', "R2 URL returned correctly");

echo "\nSUMMARY: Passed: $passed, Failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
