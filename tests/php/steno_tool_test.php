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

function update_post_meta($post_id, $key, $value) {
    $GLOBALS['wp_post_meta'][$post_id][$key] = $value;
    return true;
}

function get_post_meta($post_id, $key, $single = true) {
    return $GLOBALS['wp_post_meta'][$post_id][$key] ?? '';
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

function get_users($args = array()) {
    $matched = array();
    foreach (($GLOBALS['wp_user_meta'] ?? array()) as $uid => $meta) {
        if (!empty($meta['steno_subscriber']) || !empty($meta['thehinduclub_steno_unlocked'])) {
            $matched[] = $uid;
        }
    }
    return $matched;
}

function register_rest_route($namespace, $route, $args = array()) {
    $GLOBALS['wp_rest_routes'][$namespace . $route] = $args;
    return true;
}

function wp_create_nonce($action = -1) {
    return substr(hash('sha256', 'mock_salt_' . $action), 0, 10);
}

function wp_verify_nonce($nonce, $action = -1) {
    if (empty($nonce)) return false;
    $expected = substr(hash('sha256', 'mock_salt_' . $action), 0, 10);
    return hash_equals($expected, (string)$nonce) ? 1 : false;
}

class WP_REST_Request {
    private $params = array();
    private $json_params = array();
    private $headers = array();

    public function __construct($params = array(), $json_params = array(), $headers = array()) {
        $this->params = $params;
        $this->json_params = $json_params;
        $this->headers = array();
        foreach ($headers as $k => $v) {
            $this->headers[strtolower(str_replace('-', '_', $k))] = $v;
            $this->headers[strtolower($k)] = $v;
        }
    }

    public function set_header($name, $val) {
        $this->headers[strtolower(str_replace('-', '_', $name))] = $val;
        $this->headers[strtolower($name)] = $val;
    }

    public function set_json_params($params) {
        $this->json_params = $params;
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

    public function get_header($name) {
        $normalized = strtolower(str_replace('-', '_', $name));
        return $this->headers[$normalized] ?? ($this->headers[strtolower($name)] ?? null);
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

if (!class_exists('WP_Query')) {
    class WP_Query {
        public $posts = array();
        public function __construct($args = array()) {
            if (!empty($args['meta_query']) && is_array($args['meta_query'])) {
                foreach ($args['meta_query'] as $mq) {
                    if (isset($mq['key'], $mq['value'])) {
                        foreach (($GLOBALS['wp_post_meta'] ?? array()) as $pid => $meta) {
                            if (isset($meta[$mq['key']]) && $meta[$mq['key']] === $mq['value']) {
                                $p = new stdClass();
                                $p->ID = $pid;
                                $p->post_title = $GLOBALS['wp_mock_posts'][$pid]['post_title'] ?? '';
                                $p->post_type = $GLOBALS['wp_mock_posts'][$pid]['post_type'] ?? '';
                                $this->posts[] = $p;
                            }
                        }
                    }
                }
            }
        }
        public function have_posts() { return !empty($this->posts); }
        public function the_post() {}
    }
}

if (!function_exists('get_post_types')) {
    function get_post_types() {
        return $GLOBALS['wp_post_types'] ?? array();
    }
}

if (!function_exists('wp_upload_dir')) {
    function wp_upload_dir() {
        $dir = sys_get_temp_dir() . '/wp_uploads';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        return array('basedir' => $dir, 'baseurl' => 'https://thehindu.club/wp-content/uploads');
    }
}

if (!function_exists('wp_mkdir_p')) {
    function wp_mkdir_p($target) {
        if (!is_dir($target)) @mkdir($target, 0755, true);
        return true;
    }
}

if (!function_exists('sanitize_file_name')) {
    function sanitize_file_name($name) {
        return preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $name);
    }
}

if (!function_exists('sanitize_textarea_field')) {
    function sanitize_textarea_field($str) {
        return is_scalar($str) ? trim(strip_tags((string)$str)) : '';
    }
}

if (!function_exists('wp_insert_post')) {
    function wp_insert_post($args) {
        static $id_counter = 1000;
        $id_counter++;
        $GLOBALS['wp_mock_posts'][$id_counter] = $args;
        return $id_counter;
    }
}

if (!function_exists('home_url')) {
    function home_url($path = '') {
        return 'https://thehindu.club' . ($path ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('set_transient')) {
    function set_transient($key, $val, $exp = 0) {
        $GLOBALS['wp_transients'][$key] = $val;
        return true;
    }
}

if (!function_exists('get_transient')) {
    function get_transient($key) {
        return $GLOBALS['wp_transients'][$key] ?? false;
    }
}

if (!defined('DAY_IN_SECONDS')) {
    define('DAY_IN_SECONDS', 86400);
}

class WP_Error {
    private $message;
    public function __construct($code = '', $message = '') {
        $this->message = $message;
    }
    public function get_error_message() {
        return $this->message;
    }
}

function is_wp_error($thing) {
    return $thing instanceof WP_Error;
}

function wp_remote_post($url, $args = array()) {
    $GLOBALS['last_remote_post'] = array('url' => $url, 'args' => $args);
    return array(
        'response' => array('code' => 200, 'message' => 'OK'),
        'body'     => json_encode(array('id' => 'order_rzp_server_created_123', 'status' => 'created')),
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

function wp_strip_all_tags($text) {
    return strip_tags($text);
}

function wp_reset_postdata() {}

// Load steno-tool.php
require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/steno-tool.php';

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

// 1. Verify CPT registration (steno_passage non-public and not in REST)
thehinduclub_register_steno_cpt();
assert_true(isset($GLOBALS['wp_post_types']['steno_passage']), "steno_passage post type is registered");
assert_true($GLOBALS['wp_post_types']['steno_passage']['public'] === false, "steno_passage has public => false");
assert_true($GLOBALS['wp_post_types']['steno_passage']['publicly_queryable'] === false, "steno_passage has publicly_queryable => false");
assert_true($GLOBALS['wp_post_types']['steno_passage']['exclude_from_search'] === true, "steno_passage has exclude_from_search => true");
assert_true($GLOBALS['wp_post_types']['steno_passage']['show_in_rest'] === false, "steno_passage has show_in_rest => false");
assert_true(isset($GLOBALS['wp_post_meta_registry']['steno_passage']['difficulty']), "difficulty post meta is registered");
assert_true($GLOBALS['wp_post_meta_registry']['steno_passage']['difficulty']['show_in_rest'] === false, "difficulty meta has show_in_rest => false");
assert_true(isset($GLOBALS['wp_post_meta_registry']['steno_passage']['exam_type']), "exam_type post meta is registered");
assert_true($GLOBALS['wp_post_meta_registry']['steno_passage']['exam_type']['show_in_rest'] === false, "exam_type meta has show_in_rest => false");
assert_true(isset($GLOBALS['wp_post_meta_registry']['steno_passage']['word_count']), "word_count post meta is registered");
assert_true($GLOBALS['wp_post_meta_registry']['steno_passage']['word_count']['show_in_rest'] === false, "word_count meta has show_in_rest => false");

// 2. Verify Razorpay keys fallback and environment loading (never hardcoded)
putenv('WP_RAZORPAY_KEY=rzp_test_testkey123');
putenv('WP_RAZORPAY_SECRET=test_secret_999');
assert_true(thehinduclub_get_razorpay_key() === 'rzp_test_testkey123', "Razorpay key loaded from WP_RAZORPAY_KEY env var without hardcoding");
assert_true(thehinduclub_get_razorpay_secret() === 'test_secret_999', "Razorpay secret loaded from WP_RAZORPAY_SECRET env var without hardcoding");

// 3. Verify Global Payments Flag THEHINDUCLUB_PAYMENTS_ENABLED (Entry 5)
putenv('THEHINDUCLUB_PAYMENTS_ENABLED=');
putenv('THC_STENO_PAYWALL=');
assert_true(thehinduclub_is_payments_enabled() === false, "THEHINDUCLUB_PAYMENTS_ENABLED defaults to false (launch safe)");
assert_true(thehinduclub_steno_paywall_enabled() === false, "When payments disabled, steno paywall is unconditionally false");

// When payments disabled, order creation returns safe 200 'not available' response
$disabled_order_resp = thehinduclub_api_create_razorpay_order(new WP_REST_Request());
assert_true($disabled_order_resp->get_status() === 200, "Disabled payments order creation returns safe HTTP 200");
$disabled_order_data = $disabled_order_resp->get_data();
assert_true($disabled_order_data['code'] === 'payments_disabled', "Disabled order response has code payments_disabled");
assert_true(strpos($disabled_order_data['message'], 'not available') !== false, "Disabled order response contains 'not available' message");

// When payments disabled, payment verify returns safe 200 'not available' response
$disabled_verify_resp = thehinduclub_api_verify_razorpay_payment(new WP_REST_Request());
assert_true($disabled_verify_resp->get_status() === 200, "Disabled payments verify returns safe HTTP 200");
$disabled_verify_data = $disabled_verify_resp->get_data();
assert_true($disabled_verify_data['code'] === 'payments_disabled', "Disabled verify response has code payments_disabled");

$all_free_passages = thehinduclub_get_all_steno_passages();
assert_true($all_free_passages[0]['is_free'] === true, "When paywall off, Passage 1 is free");
assert_true($all_free_passages[3]['is_free'] === true, "When paywall off, Passage 4 is free");
$sanitized_all_free = thehinduclub_sanitize_steno_passages($all_free_passages, false);
assert_true($sanitized_all_free[3]['locked'] === false, "When paywall off, Passage 4 is unlocked for non-subscriber");

// 4. Verify Paywall Enabled Mode when THEHINDUCLUB_PAYMENTS_ENABLED=true
putenv('THEHINDUCLUB_PAYMENTS_ENABLED=true');
putenv('THC_STENO_PAYWALL=true');
assert_true(thehinduclub_is_payments_enabled() === true, "THEHINDUCLUB_PAYMENTS_ENABLED enabled via environment variable");
assert_true(thehinduclub_steno_paywall_enabled() === true, "THC_STENO_PAYWALL enabled when payments flag is true");
$passages = thehinduclub_get_all_steno_passages();
assert_true(count($passages) >= 5, "At least 5 steno passages available in system");
assert_true($passages[0]['is_free'] === true, "Passage 1 is free tier");
assert_true($passages[1]['is_free'] === true, "Passage 2 is free tier");
assert_true($passages[2]['is_free'] === true, "Passage 3 is free tier");
assert_true($passages[3]['is_free'] === false, "Passage 4 is gated paid tier");
assert_true($passages[4]['is_free'] === false, "Passage 5 is gated paid tier");

// 4. Verify REST endpoint gating for non-subscribers
$GLOBALS['current_user_id'] = 0;
$req_anon = new WP_REST_Request(array('email' => 'candidate@thehindu.club'));
$resp_anon = thehinduclub_api_get_steno_passages($req_anon);
$data_anon = $resp_anon->get_data();
assert_true($data_anon['is_subscriber'] === false, "Anonymous user passing ?email= is NOT recognized as subscriber");
assert_true($data_anon['passages'][0]['locked'] === false, "Passage 1 is not locked for anonymous user");
assert_true($data_anon['passages'][2]['locked'] === false, "Passage 3 is not locked for anonymous user");
assert_true($data_anon['passages'][3]['locked'] === true, "Passage 4 is locked for anonymous user even with ?email=");
assert_true(strpos($data_anon['passages'][3]['content'], 'Pro Subscription Required') !== false, "Passage 4 contains gating message");

// 5. Verify Server-Side Order Creation & X-WP-Nonce Enforcement
$valid_nonce = wp_create_nonce('wp_rest');
$invalid_nonce = 'bad_tampered_nonce';

// Anonymous cannot create order (401)
$resp_order_anon = thehinduclub_api_create_razorpay_order(new WP_REST_Request());
assert_true($resp_order_anon->get_status() === 401, "Anonymous user cannot create order (HTTP 401)");

// Logged-in user without nonce fails with HTTP 403
$GLOBALS['current_user_id'] = 42;
$resp_order_no_nonce = thehinduclub_api_create_razorpay_order(new WP_REST_Request());
assert_true($resp_order_no_nonce->get_status() === 403, "Order creation without X-WP-Nonce fails with HTTP 403");

// Logged-in user with invalid nonce fails with HTTP 403
$resp_order_bad_nonce = thehinduclub_api_create_razorpay_order(new WP_REST_Request(array(), array(), array('X-WP-Nonce' => $invalid_nonce)));
assert_true($resp_order_bad_nonce->get_status() === 403, "Order creation with invalid X-WP-Nonce fails with HTTP 403");

// Logged-in user with valid nonce can create order (200)
$resp_order_user = thehinduclub_api_create_razorpay_order(new WP_REST_Request(array(), array(), array('X-WP-Nonce' => $valid_nonce)));
assert_true($resp_order_user->get_status() === 200, "Logged-in user 42 with valid X-WP-Nonce can create order (HTTP 200)");
$order_data = $resp_order_user->get_data();
assert_true($order_data['success'] === true && !empty($order_data['order_id']), "Order creation returns valid order_id");

// 6. Verify Cryptographic Signature Verification & X-WP-Nonce on Payment Callback
$secret = 'test_secret_999';
$order_id = 'order_thc_1001';
$payment_id = 'pay_real_987654';
$valid_signature = hash_hmac('sha256', $order_id . '|' . $payment_id, $secret);
$invalid_signature = 'bogus_tampered_signature_hex';

// Case A: Anonymous user cannot verify payment (HTTP 401)
$GLOBALS['current_user_id'] = 0;
$req_anon_verify = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
), array('X-WP-Nonce' => $valid_nonce));
$resp_anon_verify = thehinduclub_api_verify_razorpay_payment($req_anon_verify);
assert_true($resp_anon_verify->get_status() === 401, "Anonymous user cannot verify payment (HTTP 401)");

$GLOBALS['current_user_id'] = 42;

// Case B: Missing X-WP-Nonce fails with HTTP 403
$req_no_nonce = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
));
$resp_no_nonce = thehinduclub_api_verify_razorpay_payment($req_no_nonce);
assert_true($resp_no_nonce->get_status() === 403, "Payment verification without X-WP-Nonce fails with HTTP 403");

// Case C: Invalid X-WP-Nonce fails with HTTP 403
$req_bad_nonce = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
), array('X-WP-Nonce' => $invalid_nonce));
$resp_bad_nonce = thehinduclub_api_verify_razorpay_payment($req_bad_nonce);
assert_true($resp_bad_nonce->get_status() === 403, "Payment verification with invalid X-WP-Nonce fails with HTTP 403");

// Case D: Missing parameters returns 400
$req_missing = new WP_REST_Request(array(), array('razorpay_payment_id' => ''), array('X-WP-Nonce' => $valid_nonce));
$resp_missing = thehinduclub_api_verify_razorpay_payment($req_missing);
assert_true($resp_missing->get_status() === 400, "Missing payment details returns HTTP 400");

// Case E: Missing WP_RAZORPAY_SECRET must fail with HTTP 500
putenv('WP_RAZORPAY_SECRET=');
$req_verify_with_nonce = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
), array('X-WP-Nonce' => $valid_nonce));
$resp_no_secret = thehinduclub_api_verify_razorpay_payment($req_verify_with_nonce);
assert_true($resp_no_secret->get_status() === 500, "Missing WP_RAZORPAY_SECRET causes verify handler to fail with HTTP 500");
putenv('WP_RAZORPAY_SECRET=test_secret_999');

// Case F: Removal of test_ / pay_test_ bypass: fake test tokens with invalid signature fail with 400
$req_fake_test = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => 'pay_test_bypass_attempt',
    'razorpay_signature'  => 'fake_sig',
), array('X-WP-Nonce' => $valid_nonce));
$resp_fake_test = thehinduclub_api_verify_razorpay_payment($req_fake_test);
assert_true($resp_fake_test->get_status() === 400, "pay_test_ bypass is removed and rejected with HTTP 400");

// Case G: Tampered / invalid signature returns 400 and does NOT grant subscriber status
$req_tampered = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $invalid_signature,
), array('X-WP-Nonce' => $valid_nonce));
$resp_tampered = thehinduclub_api_verify_razorpay_payment($req_tampered);
assert_true($resp_tampered->get_status() === 400, "Tampered signature returns HTTP 400");
assert_true(thehinduclub_user_is_steno_subscriber(42) === false, "User 42 is not granted subscription on invalid signature");

// Case H: Request spoofing test: attacker passes user_id = 999; only logged-in user 42 is unlocked
$req_valid = new WP_REST_Request(array(), array(
    'razorpay_order_id'   => $order_id,
    'razorpay_payment_id' => $payment_id,
    'razorpay_signature'  => $valid_signature,
    'user_id'             => 999,
    'email'               => 'hacker@example.com',
), array('X-WP-Nonce' => $valid_nonce));
$resp_valid = thehinduclub_api_verify_razorpay_payment($req_valid);
assert_true($resp_valid->get_status() === 200, "Valid cryptographic signature returns HTTP 200");
$resp_data = $resp_valid->get_data();
assert_true($resp_data['success'] === true && $resp_data['unlocked'] === true, "Response indicates subscription unlocked");
assert_true(thehinduclub_user_is_steno_subscriber(42) === true, "Logged-in user 42 meta steno_subscriber is true");
assert_true(thehinduclub_user_is_steno_subscriber(999) === false, "Target user 999 from request body is strictly NOT unlocked");

// Case I: Replay attack prevention: second attempt with exact same payment ID returns HTTP 409 Conflict
$resp_reuse = thehinduclub_api_verify_razorpay_payment($req_valid);
assert_true($resp_reuse->get_status() === 409, "Reused payment ID is rejected with HTTP 409 Conflict");

// Case J: Now that user 42 is subscriber, passages endpoint returns all passages unlocked for user 42
$req_sub = new WP_REST_Request();
$resp_sub = thehinduclub_api_get_steno_passages($req_sub);
$data_sub = $resp_sub->get_data();
assert_true($data_sub['is_subscriber'] === true, "Logged-in user 42 recognized as subscriber");
assert_true($data_sub['passages'][3]['locked'] === false, "Passage 4 is unlocked for subscriber");
assert_true(strpos($data_sub['passages'][3]['content'], 'Pro Subscription Required') === false, "Passage 4 returns full content for subscriber");

// 7. Template Inspection and Sovereign Pacing Verification (Entry 9 S1)
$template_content = file_get_contents(__DIR__ . '/../../theme/thehinduclub-v25/page-dictation.php');
assert_true(strpos($template_content, 'window.speechSynthesis') !== false, "Template implements Web Speech API speechSynthesis");
assert_true(strpos($template_content, 'SpeechSynthesisUtterance') !== false, "Template uses SpeechSynthesisUtterance");
assert_true(strpos($template_content, 'setSpeed(60)') !== false || strpos($template_content, 'setSpeed(0.75)') !== false, "Template has 60 WPM speed selector");
assert_true(strpos($template_content, 'setSpeed(80)') !== false || strpos($template_content, 'setSpeed(1.0)') !== false, "Template has 80 WPM speed selector");
assert_true(strpos($template_content, 'setSpeed(100)') !== false || strpos($template_content, 'setSpeed(1.25)') !== false, "Template has 100 WPM speed selector");
assert_true(strpos($template_content, 'setSpeed(120)') !== false, "Template has 120 WPM speed selector");
assert_true(strpos($template_content, 'setFontSize') !== false, "Template implements font size toggles (A-, A, A+)");
assert_true(strpos($template_content, 'google.com/speech') === false, "No Google Speech / Google API dependencies found in template");
assert_true(strpos($template_content, 'pay_test_') === false, "Mock pay_test_ fallback completely removed from page-dictation.php");
assert_true(strpos($template_content, 'StenoPacingEngine') !== false, "Template implements sovereign pacing engine for accurate WPM");
assert_true(strpos($template_content, 'transcriptionInput') !== false, "Template contains transcription textarea for student input");
assert_true(strpos($template_content, 'thehinduclub_sanitize_steno_passages') !== false, "Template invokes server-side passage sanitization");

// Verification that full text of paid passages is NOT leaked in page source for non-subscribers
$paid_text_full_4 = "justice delayed does not equate to justice denied";
$paid_text_full_5 = "international crude price fluctuations";
$sanitized_guest = thehinduclub_sanitize_steno_passages($passages, false);
assert_true(strpos($sanitized_guest[3]['content'], $paid_text_full_4) === false, "Full text of paid passage 4 is not in sanitized guest content");
assert_true(strpos($sanitized_guest[4]['content'], $paid_text_full_5) === false, "Full text of paid passage 5 is not in sanitized guest content");
assert_true($sanitized_guest[3]['locked'] === true, "Paid passage 4 is locked for non-subscriber");
assert_true($sanitized_guest[4]['locked'] === true, "Paid passage 5 is locked for non-subscriber");
assert_true(strpos($template_content, $paid_text_full_4) === false, "Full text of paid passage 4 is not present in template page source");
assert_true(strpos($template_content, $paid_text_full_5) === false, "Full text of paid passage 5 is not present in template page source");

// Multi-byte (Devanagari / Hindi) UTF-8 truncation test
$hindi_test_passage = array(
    array(
        'id'         => 9999,
        'title'      => 'हिंदी डिक्टेशन',
        'content'    => 'माननीय अध्यक्ष महोदय, भारतीय संविधान के अनुच्छेद 280 के अंतर्गत गठित वित्त आयोग हमारे परिसंघ में समष्टि आर्थिक स्थिरता और क्षैतिज निष्पक्षता बनाए रखने में अपरिहार्य भूमिका निभाता है। राजस्व साझाकरण सूत्रों को जनसांख्यिकीय प्रबंधन, राज्य राजकोषीय अनुशासन और पूंजीगत व्यय को प्रोत्साहित करते हुए पिछड़े जिलों को बिना शर्त अनुदान प्रदान करके समानता और दक्षता को संतुलित करना चाहिए।',
        'difficulty' => 'medium',
        'exam_type'  => 'SSC Steno Hindi',
        'word_count' => 65,
        'is_free'    => false,
    ),
);
$sanitized_hindi = thehinduclub_sanitize_steno_passages($hindi_test_passage, false);
assert_true(mb_strlen(str_replace('... [Pro Subscription Required to Unlock Full Dictation]', '', $sanitized_hindi[0]['content']), 'UTF-8') === 120, "mb_substr cuts exactly 120 multi-byte UTF-8 characters for Hindi passage");
assert_true(strpos($sanitized_hindi[0]['content'], 'समानता और दक्षता') === false, "Full Hindi content beyond 120 characters is properly withheld");

// 8. P3-2: 30-Day Expiry Engine & Days Left Calculations
$test_user_id = 99;
$GLOBALS['current_user_id'] = $test_user_id;

// Case K: User with future expiry (15 days ahead) is subscriber
$GLOBALS['wp_user_meta'][$test_user_id]['steno_subscription_expiry'] = time() + (15 * 86400);
assert_true(thehinduclub_user_is_steno_subscriber($test_user_id) === true, "User with future expiry is recognized as subscriber");
assert_true(thehinduclub_steno_get_subscription_days_left($test_user_id) === 15, "Days left accurately computes 15 days");

// Case L: User with expired subscription (past timestamp) is NOT subscriber
$GLOBALS['wp_user_meta'][$test_user_id]['steno_subscription_expiry'] = time() - 3600;
assert_true(thehinduclub_user_is_steno_subscriber($test_user_id) === false, "User with expired timestamp is NOT recognized as subscriber");
assert_true(thehinduclub_steno_get_subscription_days_left($test_user_id) === 0, "Days left for expired user returns 0");

// Case M: Payment verification sets 30-day expiry date in user meta
$GLOBALS['current_user_id'] = $test_user_id;
$pay_id_new = 'pay_steno_30day_' . time();
$order_id_new = 'order_steno_30day_' . time();
$secret_m = thehinduclub_get_razorpay_secret();
$sig_new = hash_hmac('sha256', $order_id_new . '|' . $pay_id_new, $secret_m);
$valid_nonce_30d = wp_create_nonce('wp_rest');
$req_30d = new WP_REST_Request('POST', array(
    'razorpay_payment_id' => $pay_id_new,
    'razorpay_order_id'   => $order_id_new,
    'razorpay_signature'  => $sig_new,
), array('X-WP-Nonce' => $valid_nonce_30d));
$resp_30d = thehinduclub_api_verify_razorpay_payment($req_30d);
assert_true($resp_30d->get_status() === 200, "Payment verification succeeds with HTTP 200");
$data_30d = $resp_30d->get_data();
assert_true($data_30d['days_left'] === 30, "Response returns exactly 30 days left for fresh payment");
$saved_expiry = $GLOBALS['wp_user_meta'][$test_user_id]['steno_subscription_expiry'];
assert_true($saved_expiry >= time() + (29 * 86400), "User meta steno_subscription_expiry is set to 30 days from now");

// Case N: Legacy Subscriber without expiry is automatically migrated on access check to 30 days from today
$legacy_user_id = 77;
$GLOBALS['wp_user_meta'][$legacy_user_id] = array('steno_subscriber' => 'true'); // No steno_subscription_expiry
assert_true(thehinduclub_user_is_steno_subscriber($legacy_user_id) === true, "Legacy subscriber is recognized upon access check");
$migrated_expiry = $GLOBALS['wp_user_meta'][$legacy_user_id]['steno_subscription_expiry'] ?? 0;
assert_true($migrated_expiry >= time() + (29 * 86400), "Legacy subscriber gets 30-day expiry timestamp added automatically");

// Case O: Expired subscriber is blocked even if legacy flag was true
$GLOBALS['wp_user_meta'][$legacy_user_id]['steno_subscription_expiry'] = time() - 100; // Past expiry
assert_true(thehinduclub_user_is_steno_subscriber($legacy_user_id) === false, "Expired legacy subscriber is blocked on access check");

// Case P: Free passages are strictly the ones explicitly flagged free, not first N by order
$custom_passages = array(
    array(
        'id'         => 8001,
        'title'      => 'First Passage but Paid',
        'content'    => 'This is the first passage by index/order but marked is_free false.',
        'language'   => 'english',
        'difficulty' => 'easy',
        'exam_type'  => 'SSC',
        'word_count' => 12,
        'is_free'    => false, // Explicitly paid despite being first (#0)
    ),
    array(
        'id'         => 8002,
        'title'      => 'Second Passage but Free',
        'content'    => 'This is the second passage by index/order but marked is_free true.',
        'language'   => 'english',
        'difficulty' => 'easy',
        'exam_type'  => 'SSC',
        'word_count' => 12,
        'is_free'    => true, // Explicitly free
    ),
);
$guest_custom_sanitized = thehinduclub_sanitize_steno_passages($custom_passages, false);
assert_true($guest_custom_sanitized[0]['locked'] === true, "Passage at index 0 with is_free=false is locked for non-subscriber");
assert_true($guest_custom_sanitized[1]['locked'] === false, "Passage at index 1 with is_free=true is free/unlocked for non-subscriber");

// Case Q: Batch migration of all existing subscribers via thehinduclub_migrate_existing_steno_subscribers()
$unmigrated_sub_id = 88;
$GLOBALS['wp_user_meta'][$unmigrated_sub_id] = array('thehinduclub_steno_unlocked' => '1'); // No expiry
$GLOBALS['wp_options']['thc_steno_existing_subscribers_migrated'] = false; // Reset migration flag
thehinduclub_migrate_existing_steno_subscribers();
$batch_migrated_expiry = $GLOBALS['wp_user_meta'][$unmigrated_sub_id]['steno_subscription_expiry'] ?? 0;
assert_true($batch_migrated_expiry >= time() + (29 * 86400), "Batch migration adds 30-day expiry to existing subscribers");

// 9. P3-2: 13 Seed Passages (3 Free, 10 Paid - Hindi & English)
$all_seeds = thehinduclub_get_all_steno_passages();
assert_true(count($all_seeds) === 13, "Default seed contains exactly 13 passages");
$free_count = 0;
$paid_count = 0;
$hindi_count = 0;
$english_count = 0;
foreach ($all_seeds as $s) {
    if (!empty($s['is_free'])) { $free_count++; } else { $paid_count++; }
    if (($s['language'] ?? '') === 'hindi') { $hindi_count++; } else { $english_count++; }
}
assert_true($free_count === 3, "Exactly 3 passages in free tier");
assert_true($paid_count === 10, "Exactly 10 passages in paid tier");
assert_true($hindi_count >= 4, "Includes multiple authentic Hindi (Devanagari) passages");
assert_true($english_count >= 5, "Includes multiple authentic English passages");

// 10. P3-2: CSV Importer for steno_passage
assert_true(function_exists('thehinduclub_import_steno_passages_csv'), "thehinduclub_import_steno_passages_csv is defined");
$sample_csv = "title,text,language,difficulty,exam\n" .
              "\"Test Judicial Passage\",\"Mr. Speaker, this is a test passage for CSV import validation.\",english,easy,\"High Court\"\n" .
              "\"परीक्षण हिंदी डिक्टेशन\",\"माननीय अध्यक्ष महोदय, यह एक परीक्षण हिंदी डिक्टेशन है।\",hindi,medium,\"SSC Steno\"";
$import_res = thehinduclub_import_steno_passages_csv($sample_csv);
assert_true($import_res['success'] === true, "CSV importer parses valid CSV text successfully");
assert_true($import_res['imported'] === 2, "CSV importer created exactly 2 test passages");

// Verify Seed CSV file exists and imports cleanly
$seed_file_path = __DIR__ . '/../../theme/thehinduclub-v25/data/steno_passages_seed.csv';
assert_true(file_exists($seed_file_path), "steno_passages_seed.csv exists on filesystem");
$file_import_res = thehinduclub_import_steno_passages_csv($seed_file_path);
assert_true($file_import_res['success'] === true, "steno_passages_seed.csv imports successfully");
assert_true($file_import_res['total'] >= 13, "steno_passages_seed.csv contains at least 13 valid rows");

// Verify invalid CSV missing headers is rejected
$bad_csv = "heading,body\n\"Bad Passage\",\"Bad text\"";
$bad_res = thehinduclub_import_steno_passages_csv($bad_csv);
assert_true($bad_res['success'] === false, "CSV missing required headers is rejected with error");

// 11. Router and Functions.php inspection
$functions_content = file_get_contents(__DIR__ . '/../../theme/thehinduclub-v25/functions.php');
assert_true(strpos($functions_content, 'inc/steno-tool.php') !== false, "functions.php requires inc/steno-tool.php");
assert_true(preg_match("/'tools\/dictation-practice'\s*=>\s*'page-dictation\.php'/", $functions_content) === 1, "functions.php maps tools/dictation-practice to page-dictation.php");
assert_true(preg_match("/'dictation-practice'\s*=>\s*'page-dictation\.php'/", $functions_content) === 1, "functions.php maps dictation-practice to page-dictation.php");
assert_true(strpos($functions_content, "\$path === 'tools/dictation-practice'") !== false, "functions.php canonical guess shield protects tools/dictation-practice");

echo "\nAll $assertions assertions PASSED successfully!\n";


if (!function_exists('wp_nonce_field')) {
    function wp_nonce_field($action = -1, $name = '_wpnonce', $referer = true, $echo = true) {
        $html = '<input type="hidden" name="' . htmlspecialchars($name) . '" value="mock_nonce">';
        if ($echo) echo $html;
        return $html;
    }
}

if (!function_exists('esc_textarea')) {
    function esc_textarea($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('selected')) {
    function selected($val1, $val2, $echo = true) {
        $res = ($val1 == $val2) ? ' selected="selected"' : '';
        if ($echo) echo $res;
        return $res;
    }
}
