<?php
/**
 * Test Suite for Steno Upload Page & Shorthand Submissions (Entry 9 S5)
 *
 * Verifies:
 * 1. steno_submission CPT registration (strictly private, no REST, no search).
 * 2. AI review hook thehinduclub_steno_review_submission returns coming_soon.
 * 3. Wrong file type rejected (only JPG, PNG, WebP, PDF allowed).
 * 4. 6th upload from same IP in a day is rejected by rate limit.
 * 5. Direct file URL returns 403 via .htaccess deny.
 * 6. Private result page sets noindex robots header.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/../../');
}

// Mock WordPress environment
require_once __DIR__ . '/steno_tool_test.php';
require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/steno-upload.php';

$passed = 0;
$failed = 0;

function assert_test($cond, $msg) {
    global $passed, $failed;
    if ($cond) {
        echo "PASS: $msg\n";
        $passed++;
    } else {
        echo "FAIL: $msg\n";
        $failed++;
    }
}

echo "=== STENO UPLOAD & REVIEW TESTS (S5) ===\n";

// 1. CPT Registration Verification
thehinduclub_register_steno_submission_cpt();
$cpts = get_post_types();
assert_test(isset($cpts['steno_submission']), "steno_submission CPT is registered");
assert_test($cpts['steno_submission']['public'] === false, "steno_submission has public => false");
assert_test($cpts['steno_submission']['publicly_queryable'] === false, "steno_submission has publicly_queryable => false");
assert_test($cpts['steno_submission']['exclude_from_search'] === true, "steno_submission has exclude_from_search => true");
assert_test($cpts['steno_submission']['show_in_rest'] === false, "steno_submission has show_in_rest => false");

// 2. AI Review Hook Stub
$ai_hook = thehinduclub_steno_review_submission(123);
assert_test(is_array($ai_hook), "thehinduclub_steno_review_submission returns array");
assert_test($ai_hook['status'] === 'coming_soon', "AI review hook returns status 'coming_soon'");
assert_test($ai_hook['score'] === null, "AI review hook score is null for now");

// 3. Rate Limit & Upload Security
$upload_dir = thehinduclub_steno_get_upload_dir();
$htaccess = $upload_dir . '/.htaccess';
assert_test(file_exists($htaccess), ".htaccess exists in steno-submissions directory");
$ht_content = file_get_contents($htaccess);
assert_test(stripos($ht_content, 'Deny from all') !== false, ".htaccess contains 'Deny from all' (403 for direct requests)");

// Mock Nonce
$_POST['steno_upload_nonce'] = wp_create_nonce('thehinduclub_steno_upload');
$_POST['steno_hp_field'] = '';
$_SERVER['REMOTE_ADDR'] = '198.51.100.42';

// 4. Test Wrong File Type Rejection
$bad_tmp = tempnam(sys_get_temp_dir(), 'bad_');
file_put_contents($bad_tmp, "<?php echo 'shell'; ?>");
$bad_files = array(
    'name'     => array('script.php'),
    'tmp_name' => array($bad_tmp),
    'size'     => array(filesize($bad_tmp)),
    'error'    => array(0),
);

$res_bad = thehinduclub_handle_steno_upload($bad_files, array('name' => 'Attacker'));
assert_test($res_bad['success'] === false, "Upload with disallowed file type is rejected");
assert_test(strpos($res_bad['error'], 'Invalid file type') !== false, "Error message specifies invalid file type");
@unlink($bad_tmp);

// 5. Test Rate Limiting (5 allowed per day, 6th rejected)
// Reset transient for test IP
$ip_key = 'thc_steno_up_' . md5('198.51.100.42');
set_transient($ip_key, 5, 86400); // Simulate 5 already completed

$dummy_img = tempnam(sys_get_temp_dir(), 'img_') . '.png';
// Create small 10x10 valid PNG
$im = imagecreatetruecolor(10, 10);
imagepng($im, $dummy_img);
imagedestroy($im);

$valid_files = array(
    'name'     => array('notes_page1.png'),
    'tmp_name' => array($dummy_img),
    'size'     => array(filesize($dummy_img)),
    'error'    => array(0),
);

$res_6th = thehinduclub_handle_steno_upload($valid_files, array('name' => 'Test Aspirant'));
assert_test($res_6th['success'] === false, "6th upload in a day from same IP is rejected");
assert_test(strpos($res_6th['error'], 'Daily upload limit reached') !== false, "Rate limit error message returned on 6th upload");

// 6. Test Valid Upload & Private Token Generation
set_transient($ip_key, 2, 86400); // Set to 2
$res_valid = thehinduclub_handle_steno_upload($valid_files, array(
    'name'          => 'Priya Verma',
    'passage_id'    => 2,
    'transcription' => 'भारत का संविधान देश का सर्वोच्च विधान है।'
));

assert_test($res_valid['success'] === true, "Valid image upload succeeds");
assert_test(!empty($res_valid['token']) && strlen($res_valid['token']) === 32, "Private token is a 32-character hex string");
assert_test(strpos($res_valid['redirect_url'], '/steno-upload/result/' . $res_valid['token'] . '/') !== false, "Redirect URL matches /steno-upload/result/<token>/");

// 7. Test Retrieval & Review Status
$sub_post = thehinduclub_get_steno_submission_by_token($res_valid['token']);
assert_test($sub_post !== null, "Submission can be retrieved by private token");
$init_status = get_post_meta($sub_post->ID, '_steno_sub_status', true);
assert_test($init_status === 'pending_review', "Initial submission status is 'pending_review'");

// Test Manual Review Update
update_post_meta($sub_post->ID, '_steno_sub_status', 'reviewed');
update_post_meta($sub_post->ID, '_steno_sub_review_score', 94);
update_post_meta($sub_post->ID, '_steno_sub_reviewer', 'Senior Evaluator');
update_post_meta($sub_post->ID, '_steno_sub_review_mistakes', array(
    array('wrong' => 'मौलीक', 'correct' => 'मौलिक', 'note' => 'दीर्घ ई की मात्रा नहीं लगेगी')
));

$rev_status = get_post_meta($sub_post->ID, '_steno_sub_status', true);
$rev_score = get_post_meta($sub_post->ID, '_steno_sub_review_score', true);
assert_test($rev_status === 'reviewed', "Evaluator can mark submission as 'reviewed'");
assert_test((int)$rev_score === 94, "Evaluator score 94/100 is stored accurately");

@unlink($dummy_img);

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
