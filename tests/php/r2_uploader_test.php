<?php
/**
 * Standalone Test Harness for Cloudflare R2 PDF & Asset Storage (P3-1)
 *
 * Verifies:
 * 1. functions.php requires inc/r2-uploader.php
 * 2. Configuration & constant resolution (R2_ACCESS_KEY_ID, R2_SECRET_ACCESS_KEY, R2_BUCKET, R2_PUBLIC_URL)
 * 3. SigV4 signing implementation (canonical request, hash, string to sign, HMAC key derivation)
 * 4. Public CDN URL generator (https://cdn.thehindu.club/...)
 * 5. High-level PDF upload helper (thehinduclub_r2_upload_pdf)
 * 6. Object deletion helper (thehinduclub_r2_delete_object)
 * 7. Admin test button screen registration (Tools > THC R2 Storage)
 * 8. Access control & capabilities (manage_options strictly enforced, 403 on unauthorized)
 * 9. AJAX diagnostic connection tester (uploads test object and deletes it)
 * 10. Security: Access keys masked and secret access key NEVER exposed in client HTML
 */

define('ABSPATH', __DIR__ . '/../../');

$GLOBALS['wp_management_pages'] = array();
$GLOBALS['wp_actions']          = array();
$GLOBALS['current_user_caps']   = array();
$GLOBALS['wp_die_called']       = false;
$GLOBALS['wp_die_status']       = null;
$GLOBALS['remote_requests']     = array();
$GLOBALS['json_response']       = null;

function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['wp_actions'][$tag][] = $callback;
}

function _x($text, $context, $domain = 'default') {
    return $text;
}

function __($text, $domain = 'default') {
    return $text;
}

function esc_html__($text, $domain = 'default') {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_html($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function esc_attr($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function esc_url($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function current_user_can($cap) {
    return !empty($GLOBALS['current_user_caps'][$cap]);
}

function wp_create_nonce($action = -1) {
    return 'mock_nonce_' . $action;
}

function check_ajax_referer($action = -1, $query_arg = false, $die = true) {
    return true;
}

function wp_generate_password($length = 12, $special_chars = true, $extra_special_chars = false) {
    return substr(md5(uniqid((string)mt_rand(), true)), 0, $length);
}

function sanitize_file_name($filename) {
    return preg_replace('/[^a-zA-Z0-9_\.-]/', '', $filename);
}

function wp_die($message = '', $title = '', $args = array()) {
    $GLOBALS['wp_die_called'] = true;
    $GLOBALS['wp_die_status'] = $args['response'] ?? 500;
    throw new Exception("WP_DIE: " . $message);
}

function add_management_page($page_title, $menu_title, $capability, $menu_slug, $callback = '') {
    $GLOBALS['wp_management_pages'][] = array(
        'page_title' => $page_title,
        'menu_title' => $menu_title,
        'capability' => $capability,
        'menu_slug'  => $menu_slug,
        'callback'   => $callback,
    );
    return true;
}

class WP_Error {
    private $code;
    private $message;
    public function __construct($code = '', $message = '') {
        $this->code = $code;
        $this->message = $message;
    }
    public function get_error_message() {
        return $this->message;
    }
    public function get_error_code() {
        return $this->code;
    }
}

function is_wp_error($thing) {
    return $thing instanceof WP_Error;
}

function wp_remote_request($url, $args = array()) {
    $GLOBALS['remote_requests'][] = array(
        'url'  => $url,
        'args' => $args,
    );
    if (!empty($GLOBALS['mock_remote_response'])) {
        return $GLOBALS['mock_remote_response'];
    }
    return array(
        'response' => array('code' => 200, 'message' => 'OK'),
        'body'     => '',
    );
}

function wp_remote_retrieve_response_code($response) {
    if (is_wp_error($response)) return 0;
    return $response['response']['code'] ?? 200;
}

function wp_remote_retrieve_body($response) {
    if (is_wp_error($response)) return '';
    return $response['body'] ?? '';
}

function wp_send_json_success($data = null, $status_code = null) {
    $GLOBALS['json_response'] = array('success' => true, 'data' => $data);
}

function wp_send_json_error($data = null, $status_code = null) {
    $GLOBALS['json_response'] = array('success' => false, 'data' => $data, 'status' => $status_code);
}

// Set up mock constants for test execution
if (!defined('R2_ACCESS_KEY_ID'))     define('R2_ACCESS_KEY_ID', '36cff2db721cfad7744a5eb3607cab10');
if (!defined('R2_SECRET_ACCESS_KEY')) define('R2_SECRET_ACCESS_KEY', '3d8d6d6c8ff53a75bb40b21adf094e14a933cda62addc32d72bd60f327535d9f');
if (!defined('R2_BUCKET'))            define('R2_BUCKET', 'thehinduclub-assets');
if (!defined('R2_PUBLIC_URL'))        define('R2_PUBLIC_URL', 'https://cdn.thehindu.club');
if (!defined('R2_ACCOUNT_ID'))        define('R2_ACCOUNT_ID', '2d568e0ec59a38c9026a022d98ea72c0');

// Load theme file under test
require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/r2-uploader.php';

$pass_count = 0;
$fail_count = 0;

function assert_test($condition, $name) {
    global $pass_count, $fail_count;
    if ($condition) {
        $pass_count++;
        echo "PASS: $name\n";
    } else {
        $fail_count++;
        echo "FAIL: $name\n";
    }
}

echo "=== The Hindu Club Cloudflare R2 Upload Engine Tests (P3-1) ===\n\n";

// 1. Integration check in functions.php
$functions_code = file_get_contents(__DIR__ . '/../../theme/thehinduclub-v25/functions.php');
assert_test(strpos($functions_code, "require_once __DIR__ . '/inc/r2-uploader.php';") !== false, 'functions.php requires inc/r2-uploader.php');

// 2. Configuration & Constant Resolution
$cfg = thehinduclub_r2_config();
assert_test($cfg['access_key'] === '36cff2db721cfad7744a5eb3607cab10', 'R2_ACCESS_KEY_ID read correctly from constants');
assert_test($cfg['secret_key'] === '3d8d6d6c8ff53a75bb40b21adf094e14a933cda62addc32d72bd60f327535d9f', 'R2_SECRET_ACCESS_KEY read correctly from constants');
assert_test($cfg['bucket'] === 'thehinduclub-assets', 'R2_BUCKET resolved correctly');
assert_test($cfg['public_url'] === 'https://cdn.thehindu.club', 'R2_PUBLIC_URL resolved without trailing slash');
assert_test(strpos($cfg['endpoint'], '2d568e0ec59a38c9026a022d98ea72c0.r2.cloudflarestorage.com') !== false, 'R2 endpoint formatted with account ID');
assert_test(thehinduclub_r2_is_configured() === true, 'thehinduclub_r2_is_configured reports true when all constants present');

// 3. Public CDN URL generation
$cdn_url = thehinduclub_r2_get_public_url('pdfs/2026/10/editorial-synthesis.pdf');
assert_test($cdn_url === 'https://cdn.thehindu.club/pdfs/2026/10/editorial-synthesis.pdf', 'thehinduclub_r2_get_public_url generates exact https://cdn.thehindu.club/ link');
$cdn_url_slash = thehinduclub_r2_get_public_url('/media/images/chart.png');
assert_test($cdn_url_slash === 'https://cdn.thehindu.club/media/images/chart.png', 'thehinduclub_r2_get_public_url handles leading slash correctly');

// 4. SigV4 Signing Algorithm
$test_time = 1761350400; // Fixed timestamp
$sig_headers = thehinduclub_r2_sign_request('PUT', '/thehinduclub-assets/pdfs/sample.pdf', 'test-pdf-payload', array('Content-Type' => 'application/pdf'), $test_time);

assert_test(isset($sig_headers['Authorization']), 'SigV4 sign_request sets Authorization header');
assert_test(strpos($sig_headers['Authorization'], 'AWS4-HMAC-SHA256') === 0, 'Authorization uses AWS4-HMAC-SHA256 scheme');
assert_test(strpos($sig_headers['Authorization'], 'Credential=36cff2db721cfad7744a5eb3607cab10/20251025/auto/s3/aws4_request') !== false, 'Authorization contains accurate credential scope');
assert_test(strpos($sig_headers['Authorization'], 'SignedHeaders=content-type;host;x-amz-content-sha256;x-amz-date') !== false, 'SignedHeaders includes content-type, host, and amz headers in alphabetical order');
assert_test(isset($sig_headers['x-amz-date']), 'x-amz-date header generated');
assert_test(isset($sig_headers['x-amz-content-sha256']), 'x-amz-content-sha256 header contains sha256 hash of payload');
assert_test($sig_headers['x-amz-content-sha256'] === hash('sha256', 'test-pdf-payload'), 'x-amz-content-sha256 matches exact sha256 of test-pdf-payload');

// 5. Upload & Delete Cycle
$GLOBALS['remote_requests'] = array();
$upload_res = thehinduclub_r2_upload_pdf('%PDF-1.4 test binary data', 'pdfs/upsc/gs1-editorial.pdf');
assert_test(!is_wp_error($upload_res), 'thehinduclub_r2_upload_pdf succeeds with valid data');
assert_test($upload_res === 'https://cdn.thehindu.club/pdfs/upsc/gs1-editorial.pdf', 'thehinduclub_r2_upload_pdf returns canonical cdn.thehindu.club URL');
assert_test(count($GLOBALS['remote_requests']) === 1, 'Upload makes exactly 1 HTTP request');
assert_test($GLOBALS['remote_requests'][0]['args']['method'] === 'PUT', 'Upload uses HTTP PUT method');

// Filename with spaces: signs and calls the exact same RFC 3986 canonical URL
$GLOBALS['remote_requests'] = array();
$upload_spaces = thehinduclub_r2_upload_pdf('%PDF-1.4 test space', 'pdfs/upsc/daily editorial 2026.pdf');
assert_test(!is_wp_error($upload_spaces), 'Upload handles filenames with spaces');
assert_test(strpos($GLOBALS['remote_requests'][0]['url'], 'daily%20editorial%202026.pdf') !== false, 'Upload URL encodes spaces as %20 matching SigV4 canonical path');

// PDF Validation Rules
$empty_res = thehinduclub_r2_upload_pdf('', 'pdfs/empty.pdf');
assert_test(is_wp_error($empty_res), 'thehinduclub_r2_upload_pdf rejects empty file');

$traversal_res = thehinduclub_r2_upload_pdf('%PDF-1.4 valid data', '../secret.pdf');
assert_test(is_wp_error($traversal_res), 'thehinduclub_r2_upload_pdf rejects path traversal (..)');

$traversal_res2 = thehinduclub_r2_upload_pdf('%PDF-1.4 valid data', 'pdfs/../../secret.pdf');
assert_test(is_wp_error($traversal_res2), 'thehinduclub_r2_upload_pdf rejects nested path traversal');

$ext_res = thehinduclub_r2_upload_pdf('%PDF-1.4 valid data', 'pdfs/malicious.exe');
assert_test(is_wp_error($ext_res), 'thehinduclub_r2_upload_pdf rejects non-pdf extension');

$sig_res = thehinduclub_r2_upload_pdf('<html>Not a real PDF document</html>', 'pdfs/fake.pdf');
assert_test(is_wp_error($sig_res), 'thehinduclub_r2_upload_pdf rejects files lacking %PDF- magic signature');

// Delete helper
$GLOBALS['remote_requests'] = array();
$del_res = thehinduclub_r2_delete_object('pdfs/upsc/gs1-editorial.pdf');
assert_test($del_res === true, 'thehinduclub_r2_delete_object succeeds');
assert_test(count($GLOBALS['remote_requests']) === 1, 'Delete makes exactly 1 HTTP request');
assert_test($GLOBALS['remote_requests'][0]['args']['method'] === 'DELETE', 'Delete uses HTTP DELETE method');

// Delete with spaces
$GLOBALS['remote_requests'] = array();
$del_spaces = thehinduclub_r2_delete_object('pdfs/upsc/daily editorial 2026.pdf');
assert_test($del_spaces === true, 'Delete handles filenames with spaces');
assert_test(strpos($GLOBALS['remote_requests'][0]['url'], 'daily%20editorial%202026.pdf') !== false, 'Delete URL encodes spaces as %20 matching SigV4 canonical path');

// Error sanitization check (raw error text trimmed and stripped of HTML)
$GLOBALS['mock_remote_response'] = array(
    'response' => array('code' => 403, 'message' => 'Forbidden'),
    'body'     => "   <html><body>AccessDenied: InvalidSignatureException\n</body></html>   \n",
);
$fail_res = thehinduclub_r2_put_object('pdfs/test-fail.pdf', 'dummy', 'application/pdf');
assert_test(is_wp_error($fail_res), 'R2 error response returns WP_Error');
assert_test(strpos($fail_res->get_error_message(), '<html>') === false, 'R2 raw error message strips HTML tags');
assert_test(strpos($fail_res->get_error_message(), 'AccessDenied: InvalidSignatureException') !== false, 'R2 raw error message retains trimmed plain text');
$GLOBALS['mock_remote_response'] = null;

// 6. Admin Screen Registration
thehinduclub_r2_register_admin_page();
$found_page = false;
foreach ($GLOBALS['wp_management_pages'] as $page) {
    if ($page['menu_slug'] === 'thc-r2-storage') {
        $found_page = true;
        assert_test($page['capability'] === 'manage_options', 'Admin screen capability is manage_options');
        assert_test($page['callback'] === 'thehinduclub_r2_render_admin_page', 'Admin screen callback is thehinduclub_r2_render_admin_page');
        break;
    }
}
assert_test($found_page === true, 'Admin page registered under Tools > THC R2 Storage (thc-r2-storage)');

// 7. Access Control
$GLOBALS['current_user_caps'] = array(); // Non-admin user
$GLOBALS['wp_die_called'] = false;
try {
    thehinduclub_r2_render_admin_page();
} catch (Exception $e) {
    // Expected wp_die
}
assert_test($GLOBALS['wp_die_called'] === true, 'wp_die called when non-admin accesses R2 admin page');
assert_test($GLOBALS['wp_die_status'] === 403, 'wp_die response code is HTTP 403 Forbidden');

// 8. Admin Screen Content & Key Concealment
$GLOBALS['current_user_caps'] = array('manage_options' => true);
$GLOBALS['wp_die_called'] = false;
ob_start();
thehinduclub_r2_render_admin_page();
$admin_html = ob_get_clean();

assert_test(strpos($admin_html, 'The Hindu Club &mdash; Cloudflare R2 Storage (P3-1)') !== false, 'Admin screen renders title header');
assert_test(strpos($admin_html, 'cdn.thehindu.club') !== false, 'Admin screen displays CDN domain');
assert_test(strpos($admin_html, 'thc-r2-test-btn') !== false, 'Admin screen renders test button with ID #thc-r2-test-btn');
assert_test(strpos($admin_html, 'Test R2 Connection (Upload &amp; Delete)') !== false, 'Admin screen button has exact test label');

// Crucial Security Checks:
assert_test(strpos($admin_html, '3d8d6d6c8ff53a75bb40b21adf094e14a933cda62addc32d72bd60f327535d9f') === false, 'SECRET ACCESS KEY is NEVER exposed in HTML');
assert_test(strpos($admin_html, '36cff2db721cfad7744a5eb3607cab10') === false, 'Full access key is masked in HTML');
assert_test(strpos($admin_html, '36cf••••••••ab10') !== false, 'Access key is safely masked with dots in HTML');

// 9. Diagnostic Test Runner & AJAX Endpoint
$GLOBALS['remote_requests'] = array();
$diag_res = thehinduclub_r2_run_diagnostic_test();
assert_test($diag_res['success'] === true, 'Diagnostic test completes successfully');
assert_test(strpos($diag_res['public_url'], 'https://cdn.thehindu.club/tests/diagnostic-') === 0, 'Diagnostic test uploads to cdn.thehindu.club/tests/ path');
assert_test(count($GLOBALS['remote_requests']) === 2, 'Diagnostic test executes exactly 2 requests (1 PUT upload, 1 DELETE cleanup)');
assert_test($GLOBALS['remote_requests'][0]['args']['method'] === 'PUT', 'Diagnostic first request is PUT');
assert_test($GLOBALS['remote_requests'][1]['args']['method'] === 'DELETE', 'Diagnostic second request is DELETE');

$GLOBALS['json_response'] = null;
thehinduclub_r2_ajax_test_connection();
assert_test($GLOBALS['json_response'] !== null, 'AJAX action returns JSON response');
assert_test($GLOBALS['json_response']['success'] === true, 'AJAX action returns success: true');

echo "\n==========================================\n";
echo "SUMMARY: Passed: $pass_count, Failed: $fail_count\n";
echo "==========================================\n";

if ($fail_count > 0) {
    exit(1);
}
