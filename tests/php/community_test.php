<?php
/**
 * Standalone Test Harness for The Hindu Club Community CPT & Moderation (P0-5a)
 *
 * Verifies:
 * 1. No seed posts on empty legacy option
 * 2. Pending post hidden from public GET
 * 3. 401 when signed out (submit & upvote)
 * 4. 409 on second vote
 * 5. Upvote count derived from voters + legacy count
 * 6. Migration lock preventing concurrent runs & duplicate migration
 */

// Define WordPress Environment Stubs
define('ABSPATH', __DIR__ . '/');
define('DAY_IN_SECONDS', 86400);
define('HOUR_IN_SECONDS', 3600);
define('MINUTE_IN_SECONDS', 60);

$_SERVER['REMOTE_ADDR'] = '127.0.0.1';

// In-Memory Storage
$GLOBALS['wp_options']           = array();
$GLOBALS['wp_transients']        = array();
$GLOBALS['wp_posts']             = array();
$GLOBALS['wp_post_meta']         = array();
$GLOBALS['wp_current_user_caps'] = array();
$GLOBALS['wp_next_post_id']      = 1;

function thc_test_reset() {
    $GLOBALS['wp_options']           = array();
    $GLOBALS['wp_transients']        = array();
    $GLOBALS['wp_posts']             = array();
    $GLOBALS['wp_post_meta']         = array();
    $GLOBALS['wp_current_user_caps'] = array();
    $GLOBALS['wp_next_post_id']      = 1;
}

// WordPress API Stubs
function get_option($name, $default = false) {
    return array_key_exists($name, $GLOBALS['wp_options']) ? $GLOBALS['wp_options'][$name] : $default;
}

function update_option($name, $value, $autoload = null) {
    $GLOBALS['wp_options'][$name] = $value;
    return true;
}

function add_option($name, $value, $deprecated = '', $autoload = 'yes') {
    if (array_key_exists($name, $GLOBALS['wp_options'])) {
        return false;
    }
    $GLOBALS['wp_options'][$name] = $value;
    return true;
}

function delete_option($name) {
    unset($GLOBALS['wp_options'][$name]);
    return true;
}

function get_transient($key) {
    return $GLOBALS['wp_transients'][$key] ?? false;
}

function set_transient($key, $val, $exp = 0) {
    $GLOBALS['wp_transients'][$key] = $val;
    return true;
}

function delete_transient($key) {
    unset($GLOBALS['wp_transients'][$key]);
    return true;
}

function get_post_meta($post_id, $key = '', $single = false) {
    if (empty($key)) {
        return $GLOBALS['wp_post_meta'][$post_id] ?? array();
    }
    $entries = $GLOBALS['wp_post_meta'][$post_id][$key] ?? array();
    if ($single) {
        return count($entries) > 0 ? $entries[0] : '';
    }
    return $entries;
}

function add_post_meta($post_id, $key, $value, $unique = false) {
    if (!isset($GLOBALS['wp_post_meta'][$post_id])) {
        $GLOBALS['wp_post_meta'][$post_id] = array();
    }
    if (!isset($GLOBALS['wp_post_meta'][$post_id][$key])) {
        $GLOBALS['wp_post_meta'][$post_id][$key] = array();
    }
    if ($unique && count($GLOBALS['wp_post_meta'][$post_id][$key]) > 0) {
        return false;
    }
    $GLOBALS['wp_post_meta'][$post_id][$key][] = $value;
    return true;
}

function update_post_meta($post_id, $key, $value, $prev_value = '') {
    if (!isset($GLOBALS['wp_post_meta'][$post_id])) {
        $GLOBALS['wp_post_meta'][$post_id] = array();
    }
    $GLOBALS['wp_post_meta'][$post_id][$key] = array($value);
    return true;
}

function delete_post_meta($post_id, $key, $value = '') {
    unset($GLOBALS['wp_post_meta'][$post_id][$key]);
    return true;
}

function wp_insert_post($args, $wp_error = false) {
    $id = $GLOBALS['wp_next_post_id']++;
    $post = (object) array(
        'ID'           => $id,
        'post_title'   => $args['post_title'] ?? '',
        'post_content' => $args['post_content'] ?? '',
        'post_status'  => $args['post_status'] ?? 'draft',
        'post_type'    => $args['post_type'] ?? 'post',
        'post_date'    => $args['post_date'] ?? date('Y-m-d H:i:s'),
        'post_author'  => $args['post_author'] ?? 0,
    );
    $GLOBALS['wp_posts'][$id] = $post;
    return $id;
}

function get_posts($args = array()) {
    $matched = array();
    foreach ($GLOBALS['wp_posts'] as $id => $post) {
        if (!empty($args['post_type']) && $args['post_type'] !== 'any' && $post->post_type !== $args['post_type']) {
            continue;
        }
        if (!empty($args['post_status']) && $args['post_status'] !== 'any' && $post->post_status !== $args['post_status']) {
            continue;
        }
        if (!empty($args['meta_key'])) {
            $meta_vals = $GLOBALS['wp_post_meta'][$id][$args['meta_key']] ?? array();
            if (!in_array($args['meta_value'], $meta_vals, false)) {
                continue;
            }
        }
        $matched[] = (!empty($args['fields']) && $args['fields'] === 'ids') ? $id : $post;
    }
    return $matched;
}

function get_post_type($post_id) {
    return isset($GLOBALS['wp_posts'][$post_id]) ? $GLOBALS['wp_posts'][$post_id]->post_type : false;
}

function get_post_status($post_id) {
    return isset($GLOBALS['wp_posts'][$post_id]) ? $GLOBALS['wp_posts'][$post_id]->post_status : false;
}

function is_wp_error($thing) {
    return false;
}

function current_user_can($cap, ...$args) {
    return !empty($GLOBALS['wp_current_user_caps'][$cap]);
}

function is_admin() {
    return true;
}

function sanitize_text_field($str) {
    return trim(strip_tags((string)$str));
}

function sanitize_textarea_field($str) {
    return trim(strip_tags((string)$str));
}

function sanitize_email($email) {
    return filter_var((string)$email, FILTER_SANITIZE_EMAIL);
}

function is_email($email) {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function wp_kses_post($str) {
    return (string)$str;
}

function current_time($type) {
    return date('Y-m-d H:i:s');
}

function wp_hash($data) {
    return hash('sha256', (string)$data);
}

function wp_hash_password($pwd) {
    return password_hash((string)$pwd, PASSWORD_DEFAULT);
}

function wp_check_password($pwd, $hash) {
    return password_verify((string)$pwd, (string)$hash);
}

function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {}
function add_filter($tag, $callback, $priority = 10, $accepted_args = 1) {}
function register_post_type($post_type, $args = array()) {}
function register_nav_menus($locations = array()) {}
function add_theme_support($feature, ...$args) {}
function add_shortcode($tag, $callback) {}
function register_rest_route($namespace, $route, $args = array()) {}
function __($text, $domain = '') { return $text; }
function esc_html($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function esc_url($url) { return filter_var((string)$url, FILTER_SANITIZE_URL); }
function esc_textarea($str) { return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8'); }
function wp_die($msg = '') { throw new Exception("wp_die: $msg"); }
function check_admin_referer($action) { return true; }
function wp_safe_redirect($location) { return true; }
function admin_url($path = '') { return 'http://localhost/wp-admin/' . ltrim($path, '/'); }
function rest_url($path = '') { return 'http://localhost/wp-json/' . ltrim($path, '/'); }
function wp_nonce_url($actionurl, $action = -1, $name = '_wpnonce') { return $actionurl; }
function wp_nonce_field($action = -1, $name = '_wpnonce', $referer = true, $echo = true) {}
function add_meta_box(...$args) {}
function wp_verify_nonce($nonce, $action = -1) { return true; }
function wp_mail($to, $subject, $message, $headers = '', $attachments = array()) { return true; }

class WP_REST_Request {
    private $headers = array();
    private $params  = array();

    public function __construct($headers = array(), $params = array()) {
        foreach ($headers as $k => $v) {
            $this->headers[strtolower($k)] = $v;
        }
        $this->params = $params;
    }

    public function get_header($name) {
        return $this->headers[strtolower($name)] ?? null;
    }

    public function get_param($name) {
        return $this->params[$name] ?? null;
    }

    public function get_json_params() {
        return $this->params;
    }
}

class WP_REST_Response {
    public $data;
    public $status;

    public function __construct($data, $status = 200) {
        $this->data   = $data;
        $this->status = $status;
    }

    public function get_status() {
        return $this->status;
    }

    public function get_data() {
        return $this->data;
    }
}

// Require Theme Functions
require_once dirname(__DIR__, 2) . '/theme/thehinduclub-v25/functions.php';

// Assertions Helper
$pass_count = 0;
function assert_test($condition, $name) {
    global $pass_count;
    if ($condition) {
        echo "PASS: $name\n";
        $pass_count++;
    } else {
        echo "FAIL: $name\n";
        exit(1);
    }
}

// Helper to seed a valid subscriber with an active session
function create_test_subscriber($email, $name = 'Aditya Test') {
    $subscribers = get_option('thehinduclub_subscribers', array());
    $subscribers[$email] = array(
        'email'       => $email,
        'name'        => $name,
        'avatar'      => 'avatar_1',
        'target_exam' => 'UPSC CSE 2026',
        'status'      => 'verified',
        'sessions'    => array(),
    );
    $token = thehinduclub_issue_session($subscribers[$email]);
    update_option('thehinduclub_subscribers', $subscribers, false);
    return array('email' => $email, 'token' => $token);
}

// ==========================================
// TEST 1: No seed posts on empty legacy option
// ==========================================
thc_test_reset();
$GLOBALS['wp_current_user_caps']['manage_options'] = true;
// Legacy option is empty / not set
thehinduclub_maybe_migrate_community_posts();
assert_test(get_option('thc_community_migrated') === '1', 'Migration sets thc_community_migrated = "1" on empty option');
assert_test(count($GLOBALS['wp_posts']) === 0, 'No fake seed posts inserted when legacy option is empty');

// ==========================================
// TEST 2: Pending post hidden from public GET
// ==========================================
thc_test_reset();
$id_pending = wp_insert_post(array(
    'post_type'    => 'thc_community_post',
    'post_title'   => 'Pending Moderation Request',
    'post_content' => 'Please do not show me publicly yet',
    'post_status'  => 'pending',
));
$id_published = wp_insert_post(array(
    'post_type'    => 'thc_community_post',
    'post_title'   => 'Approved Topic',
    'post_content' => 'Public discussion on GS-II',
    'post_status'  => 'publish',
));
update_post_meta($id_published, '_thc_legacy_upvotes', 5);

$get_req = new WP_REST_Request();
$get_res = thehinduclub_api_get_community_posts($get_req);
$posts = $get_res->get_data()['posts'];

assert_test(count($posts) === 1, 'Public GET returns exactly published posts');
assert_test($posts[0]['id'] === (string)$id_published, 'Pending post is hidden from public GET feed');

// ==========================================
// TEST 3: 401 when signed out (submit & upvote)
// ==========================================
thc_test_reset();
$submit_req = new WP_REST_Request(array(), array(
    'title'    => 'Unauthorized Post',
    'content'  => 'This should fail with 401',
    'category' => 'study_request'
));
$submit_res = thehinduclub_api_submit_community_post($submit_req);
assert_test($submit_res->get_status() === 401, 'Anonymous submit returns 401');

$upvote_req = new WP_REST_Request(array(), array('post_id' => 999));
$upvote_res = thehinduclub_api_upvote_community_post($upvote_req);
assert_test($upvote_res->get_status() === 401, 'Anonymous upvote returns 401');

// ==========================================
// TEST 4: 409 on second vote
// ==========================================
thc_test_reset();
$sub = create_test_subscriber('candidate@test.com', 'Rohan Sharma');
$pub_id = wp_insert_post(array(
    'post_type'    => 'thc_community_post',
    'post_title'   => 'Great Topic',
    'post_content' => 'Let us discuss',
    'post_status'  => 'publish',
));
update_post_meta($pub_id, '_thc_legacy_upvotes', 0);

$vote_headers = array('X-THC-Email' => $sub['email'], 'X-THC-Token' => $sub['token']);
$vote_req1 = new WP_REST_Request($vote_headers, array('post_id' => $pub_id));
$vote_res1 = thehinduclub_api_upvote_community_post($vote_req1);
assert_test($vote_res1->get_status() === 200, 'First upvote succeeds with 200');

$vote_req2 = new WP_REST_Request($vote_headers, array('post_id' => $pub_id));
$vote_res2 = thehinduclub_api_upvote_community_post($vote_req2);
assert_test($vote_res2->get_status() === 409, 'Duplicate upvote returns 409 conflict');

// ==========================================
// TEST 5: Upvote count derived from voters + legacy
// ==========================================
thc_test_reset();
$sub_a = create_test_subscriber('sub_a@test.com', 'Candidate A');
$sub_b = create_test_subscriber('sub_b@test.com', 'Candidate B');
$post_id = wp_insert_post(array(
    'post_type'    => 'thc_community_post',
    'post_title'   => 'Legacy Topic',
    'post_content' => 'Has legacy votes',
    'post_status'  => 'publish',
));
update_post_meta($post_id, '_thc_legacy_upvotes', 20);

// Vote from Subscriber A
$req_a = new WP_REST_Request(array('X-THC-Email' => $sub_a['email'], 'X-THC-Token' => $sub_a['token']), array('post_id' => $post_id));
$res_a = thehinduclub_api_upvote_community_post($req_a);
assert_test($res_a->get_data()['upvotes'] === 21, 'Upvotes derived correctly after 1st vote (20 + 1 = 21)');

// Vote from Subscriber B
$req_b = new WP_REST_Request(array('X-THC-Email' => $sub_b['email'], 'X-THC-Token' => $sub_b['token']), array('post_id' => $post_id));
$res_b = thehinduclub_api_upvote_community_post($req_b);
assert_test($res_b->get_data()['upvotes'] === 22, 'Upvotes derived correctly after 2nd vote (20 + 2 = 22)');

$feed_res = thehinduclub_api_get_community_posts(new WP_REST_Request());
assert_test($feed_res->get_data()['posts'][0]['upvotes'] === 22, 'GET community posts returns dynamically derived upvote total');

// ==========================================
// TEST 6: Migration lock & deduplication
// ==========================================
thc_test_reset();
$GLOBALS['wp_current_user_caps']['manage_options'] = true;
update_option('thehinduclub_community_posts', array(
    array(
        'id'          => 'legacy_101',
        'title'       => 'Legacy Post 101',
        'content'     => 'Legacy Content',
        'upvotes'     => 15,
        'category'    => 'pdf_request',
        'author_name' => 'Original Poster',
    )
));

// Lock is active (simulating concurrent run)
update_option('thc_community_migration_lock', time());
thehinduclub_maybe_migrate_community_posts();
assert_test(count($GLOBALS['wp_posts']) === 0, 'Active migration lock prevents concurrent migration');

// Release lock and run migration
delete_option('thc_community_migration_lock');
thehinduclub_maybe_migrate_community_posts();
assert_test(count($GLOBALS['wp_posts']) === 1, 'Migration processes legacy posts once lock is free');
assert_test($GLOBALS['wp_posts'][1]->post_status === 'pending', 'Legacy posts migrated with pending status');
assert_test(get_option('thc_community_migrated') === '1', 'Migration sets thc_community_migrated flag to 1 upon completion');

// Re-running migration does not duplicate posts
thehinduclub_maybe_migrate_community_posts();
assert_test(count($GLOBALS['wp_posts']) === 1, 'Re-running migration does not insert duplicate posts');

echo "\nAll $pass_count tests passed successfully!\n";
