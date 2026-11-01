<?php
/**
 * Test Harness for The Hindu Club Related Reading & Backlinks Block (PR B.4)
 */

$single_content = file_get_contents(dirname(__DIR__, 2) . '/theme/thehinduclub-v25/single.php');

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

// 1. Heading check
assert_test(strpos($single_content, 'Related reading') !== false, 'Single template has Related reading heading');

// 2. Query caps at 4
assert_test(strpos($single_content, "'posts_per_page' => 4") !== false, 'Queries related posts up to 4 posts');

// 3. Transient caching
assert_test(strpos($single_content, 'get_transient($cache_key)') !== false, 'Retrieves related posts from transient cache');
assert_test(strpos($single_content, 'set_transient($cache_key') !== false, 'Caches related posts in transient');

// 4. Backlinks
assert_test(strpos($single_content, "home_url('/tools/')") !== false, 'Includes backlink to /tools/');
assert_test(strpos($single_content, '$matching_exam_url') !== false, 'Includes backlink to matching exam page');
assert_test(strpos($single_content, "home_url('/upsc-exams/')") !== false, 'Includes fallback to /upsc-exams/');
assert_test(strpos($single_content, "home_url('/ssc-exams/')") !== false, 'Includes matching /ssc-exams/');
assert_test(strpos($single_content, "home_url('/banking-exams/')") !== false, 'Includes matching /banking-exams/');

// 5. Escaping
assert_test(strpos($single_content, 'esc_html(get_the_title') !== false, 'Escapes post title in related reading');
assert_test(strpos($single_content, 'esc_url(get_permalink') !== false, 'Escapes post permalink in related reading');
assert_test(strpos($single_content, 'esc_url($matching_exam_url)') !== false, 'Escapes matching exam URL');
assert_test(strpos($single_content, 'esc_html($matching_exam_name)') !== false, 'Escapes matching exam name');

echo "\nTotal passed: $passed, Total failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
echo "All related reading tests passed!\n";
