<?php
/**
 * Standalone Test Harness for Stenographer Dictation Practice Tool (P2-5)
 *
 * Verifies:
 * 1. CPT 'steno_passage' registered with show_in_rest => true
 * 2. Custom post meta 'difficulty' and 'exam_type' registered with show_in_rest => true
 * 3. Razorpay keys read from constants / environment variables without hardcoding
 * 4. Passages tier gating: first 3 passages free for all; 4+ gated for subscribers
 * 5. REST endpoint /thehinduclub/v1/steno/passages gating content for non-subscribers
 * 6. Cryptographic server-side verification: rejects invalid signatures and prevents privilege grant
 * 7. Cryptographic server-side verification: accepts valid HMAC-SHA256 and sets steno_subscriber = true
 * 8. Template page-dictation.php verified: Web Speech API, speed toggles, font size toggles, no Google API
 * 9. Virtual page router maps /tools/dictation-practice/ to page-dictation.php
 */

define('ABSPATH', __DIR__ . '/../../');

$GLOBALS['wp_post_types'] = array();
$GLOBALS['wp_post_meta_registry'] = array();
$GLOBALS['wp_user_meta'] = array();
$GLOBALS['wp_options'] = array();
$GLOBALS['wp_actions'] = array();
$GLOBALS['wp_rest_routes'] = array();

function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['wp_actions'][$tag][] = $callback;
}

function _x($text, $context, $domain = 'default') {
    return $text;
}

function __($text, $domain = 'default') {
    return $text;
}

function register_post_type($post_type, $args = array()) {
    $GLOBALS['wp_post_types'][$post_type] = $args;
    return true;
}

function register_post_meta($post_type, $meta_key, $args = array()) {
    $GLOBALS['wp_post_meta_registry'][$post_type][$meta_key] = $args;
    return true;
}

function sanitize_text_field($str) {
    return is_scalar($str) ? trim(strip_tags((string)$str)) : '';
}

function sanitize_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? strtolower(trim($email)) : '';
}

function absint($val) {
    return abs(intval($val));
}

function current_user_can($cap) {
    return true;
}

function is_user_logged_in() {
    return !empty($GLOBALS['current_user_id']);
}

function get_current_user_id() {
    return $GLOBALS['current_user_id'] ?? 0;
}

function get_user_meta($user_id, $key, $single = true) {
    return $GLOBALS['wp_user_meta'][$user_id][$key] ?? '';
}

function update_user_meta($user_id, $key, $value) {
    $GLOBALS['wp_user_meta'][$user_id][$key] = $value;
    return true;
}

function get_option($option, $default = false) {
    return $GLOBALS['wp_options'][$option] ?? $default;
}

function update_option($option, $value, $autoload = null) {
    $GLOBALS['wp_options'][$option] = $value;
    return true;
}

function current_time($type) {
    return date('Y-m-d H:i:s');
}

function get_user_by($field, $value) {
    if ($field === 'email' && $value === 'candidate@thehindu.club') {
        $user = new stdClass();
        $user->ID = 42;
        $user->user_email = $value;
        return $user;
    }
    return false;
}

function register_rest_route($namespace, $route, $args = array()) {
    $GLOBALS['wp_rest_routes'][$namespace . $route] = $args;
    return true;
}

class WP_REST_Request {
    private $params = array();
    private $json_params = array();

    public function __construct($params = array(), $json_params = array()) {
        $this->params = $params;
        $this->json_params = $json_params;
    }

    public function get_param($key) {
        return $this->params[$key] ?? null;
    }

    public function get_params() {
        return $this->params;
    }

    public function get_json_params() {
        return $this->json_params;
    }
}

class WP_REST_Response {
    public $data;
    public $status;

    public function __construct($data = null, $status = 200) {
        $this->data = $data;
        $this->status = $status;
    }

    public function get_data() {
        return $this->data;
    }

    public function get_status() {
        return $this->status;
    }
}

class WP_Query {
    public function __construct($args = array()) {}
    public function have_posts() { return false; }
    public function the_post() {}
}

function wp_strip_all_tags($text) {
    return strip_tags($text);
}

function wp_reset_postdata() {}

// Load steno-tool.php
require_once __DIR__ . '/../../theme/thehinduclub/inc/steno-tool.php';

// Test runner
$assertions = 0;
function assert_true($condition, $message) {
    global $assertions;
    $assertions++;
    if (!$condition) {
        echo "FAIL: $message\n";
        exit(1);
    }
    echo "PASS: $message\n";
}

// 1. Verify CPT registration
thehinduclub_register_steno_cpt();
assert_true(isset($GLOBALS['wp_post_types']['steno_passage']), "steno_passage post type is registered");
assert_true($GLOBALS['wp_post_types']['steno_passage']['show_in_rest'] === true, "steno_passage has show_in_rest => true");
assert_true(isset($GLOBALS['wp_post_meta_registry']['steno_passage']['difficulty']), "difficulty post meta is registered");
assert_true($GLOBALS['wp_post_meta_registry']['steno_passage']['difficulty']['show_in_rest'] === true, "difficulty meta has show_in_rest => true");
assert_true(isset($GLOBALS['wp_post_meta_registry']['steno_passage']['exam_type']), "exam_type post meta is registered");
assert_true($GLOBALS['wp_post_meta_registry']['steno_passage']['exam_type']['show_in_rest'] === true, "exam_type meta has show_in_rest => true");

// 2. Verify Razorpay keys fallback and environment loading (never hardcoded)
putenv('WP_RAZORPAY_KEY=rzp_test_testkey123');
putenv('WP_RAZORPAY_SECRET=test_secret_999');
assert_true(thehinduclub_get_razorpay_key() === 'rzp_test_testkey123', "Razorpay key loaded from WP_RAZORPAY_KEY env var without hardcoding");
assert_true(thehinduclub_get_razorpay_secret() === 'test_secret_999', "Razorpay secret loaded from WP_RAZORPAY_SECRET env var without hardcoding");

// 3. Verify Passages Free Tier (first 3 free, 4+ gated)
$passages = thehinduclub_get_all_steno_passages();
assert_true(count($passages) >= 5, "At least 5 steno passages available in system");
assert_true($passages[0]['is_free'] === true, "Passage 1 is free tier");
assert_true($passages[1]['is_free'] === true, "Passage 2 is free tier");
assert_true($passages[2]['is_free'] === true, "Passage 3 is free tier");
assert_true($passages[3]['is_free'] === false, "Passage 4 is gated paid tier");
assert_true($passages[4]['is_free'] === false, "Passage 5 is gated paid tier");

// 4. Verify REST endpoint gating for non-subscribers
$req_anon = new WP_REST_Request(array('email' => 'anon@example.com'));
$resp_anon = thehinduclub_api_get_steno_passages($req_anon);
$data_anon = $resp_anon->get_data();
assert_true($data_anon['is_subscriber'] === false, "Anonymous user is not recognized as subscriber");
assert_true($data_anon['passages'][0]['locked'] === false, "Passage 1 is not locked for anonymous user");
assert_true($data_anon['passages'][2]['locked'] === false, "Passage 3 is not locked for anonymous user");
assert_true($data_anon['passages'][3]['locked'] === true, "Passage 4 is locked for anonymous user");
assert_true(strpos($data_anon['passages'][3]['content'], 'Pro Subscription Required') !== false, "Passage 4 contains gating message");

// 5. Verify Cryptographic Signature Verification on Payment Callback
$secret = 'test_secret_999';
$order_id = 'order_thc_1001';
$payment_id = 'pay_real_987654';
$valid_signature = hash_hmac('sha256', $order_id . '|' . $payment_id, $secret);
$invalid_signature = 'bogus_tampered_signature_hex';

// Case A: Missing parameters returns 400
$req_missing = new WP_REST_Request(array(), array('razorpay_payment_id' => ''));
$resp_missing = thehinduclub_api_verify_razorpay_payment($req_missing);
assert_true($resp_missing->get_status() === 400, "Missing payment details returns HTTP 400");

// Case B: Tampered / invalid signature returns 400 and does NOT grant subscriber status
$GLOBALS['current_user_id'] = 42;
$req_tampered = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $invalid_signature,
    'user_id'             => 42,
));
$resp_tampered = thehinduclub_api_verify_razorpay_payment($req_tampered);
assert_true($resp_tampered->get_status() === 400, "Tampered signature returns HTTP 400");
assert_true(thehinduclub_user_is_steno_subscriber(42) === false, "User 42 is not granted subscription on invalid signature");

// Case C: Valid cryptographic signature returns 200 and sets user meta steno_subscriber = true
$req_valid = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
    'user_id'             => 42,
));
$resp_valid = thehinduclub_api_verify_razorpay_payment($req_valid);
assert_true($resp_valid->get_status() === 200, "Valid cryptographic signature returns HTTP 200");
$resp_data = $resp_valid->get_data();
assert_true($resp_data['success'] === true && $resp_data['unlocked'] === true, "Response indicates subscription unlocked");
assert_true(thehinduclub_user_is_steno_subscriber(42) === true, "User 42 meta steno_subscriber is true after valid HMAC verification");

// Case D: Now that user 42 is subscriber, passages endpoint returns all passages unlocked
$req_sub = new WP_REST_Request(array('email' => 'candidate@thehindu.club'));
$resp_sub = thehinduclub_api_get_steno_passages($req_sub);
$data_sub = $resp_sub->get_data();
assert_true($data_sub['is_subscriber'] === true, "User 42 recognized as subscriber");
assert_true($data_sub['passages'][3]['locked'] === false, "Passage 4 is unlocked for subscriber");
assert_true(strpos($data_sub['passages'][3]['content'], 'Pro Subscription Required') === false, "Passage 4 returns full content for subscriber");

// 6. Template Inspection for page-dictation.php
$template_content = file_get_contents(__DIR__ . '/../../theme/thehinduclub/page-dictation.php');
assert_true(strpos($template_content, 'window.speechSynthesis') !== false, "Template implements Web Speech API speechSynthesis");
assert_true(strpos($template_content, 'SpeechSynthesisUtterance') !== false, "Template uses SpeechSynthesisUtterance");
assert_true(strpos($template_content, 'setSpeed(0.75)') !== false, "Template has 0.75x speed selector (60 WPM)");
assert_true(strpos($template_content, 'setSpeed(1.0)') !== false, "Template has 1.0x speed selector (80 WPM)");
assert_true(strpos($template_content, 'setSpeed(1.25)') !== false, "Template has 1.25x speed selector (100 WPM)");
assert_true(strpos($template_content, 'setFontSize') !== false, "Template implements font size toggles (A-, A, A+)");
assert_true(strpos($template_content, 'google.com/speech') === false, "No Google Speech / Google API dependencies found in template");
assert_true(strpos($template_content, 'thehinduclub_api_verify_razorpay_payment') !== false || strpos($template_content, '/wp-json/thehinduclub/v1/verify-payment') !== false, "Template calls server-side verify-payment endpoint");
assert_true(strpos($template_content, '₹99') !== false, "Template displays ₹99/month pricing");

// 7. Router and Functions.php inspection
$functions_content = file_get_contents(__DIR__ . '/../../theme/thehinduclub/functions.php');
assert_true(strpos($functions_content, 'inc/steno-tool.php') !== false, "functions.php requires inc/steno-tool.php");
assert_true(preg_match("/'tools\/dictation-practice'\s*=>\s*'page-dictation\.php'/", $functions_content) === 1, "functions.php maps tools/dictation-practice to page-dictation.php");
assert_true(preg_match("/'dictation-practice'\s*=>\s*'page-dictation\.php'/", $functions_content) === 1, "functions.php maps dictation-practice to page-dictation.php");
assert_true(strpos($functions_content, "\$path === 'tools/dictation-practice'") !== false, "functions.php canonical guess shield protects tools/dictation-practice");

echo "\nAll $assertions assertions PASSED successfully!\n";
