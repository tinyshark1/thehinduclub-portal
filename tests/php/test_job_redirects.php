<?php
/**
 * Test Harness for The Hindu Club 301 Redirection Map for Retired Job Routes
 *
 * Verifies that:
 * 1. /job-radar/, /recruitment-radar/, /vacancies/, /jobs/ redirect 301 to home (/)
 * 2. Category/tag archives with 'ssc' redirect to /ssc-exams/
 * 3. Category/tag archives with 'bank' or 'ibps' redirect to /banking-exams/
 * 4. Category/tag archives with 'railway' or 'rrb' redirect to /other-exams/
 * 5. Category/tag archives with 'upsc' redirect to /upsc-exams/
 * 6. Other job categories/tags redirect to home (/)
 * 7. Job post slugs with 'ssc' redirect to /ssc-exams/
 * 8. Job post slugs with 'bank' redirect to /banking-exams/
 * 9. Job post slugs with 'railway' redirect to /other-exams/
 * 10. Job post slugs with 'upsc' redirect to /upsc-exams/
 * 11. General job post slugs redirect to home (/)
 * 12. Non-job routes return false (no redirect triggered)
 */

if (!function_exists('home_url')) {
    function home_url($path = '/') {
        return 'https://thehindu.club' . ($path === '/' ? '/' : '/' . ltrim($path, '/'));
    }
}

$GLOBALS['mock_is_page_slug'] = null;
if (!function_exists('is_page')) {
    function is_page($slug = '') {
        global $mock_is_page_slug;
        if (empty($mock_is_page_slug)) return false;
        if (is_array($slug)) {
            return in_array($mock_is_page_slug, $slug, true);
        }
        return $mock_is_page_slug === $slug;
    }
}

// Extract thehinduclub_get_job_301_redirect from functions.php if not defined
$functions_content = file_get_contents(dirname(__DIR__, 2) . '/theme/thehinduclub-v25/functions.php');
if (!function_exists('thehinduclub_get_job_301_redirect')) {
    if (preg_match('/function thehinduclub_get_job_301_redirect\(\$uri\)\s*\{(.*?)\n\}/s', $functions_content, $matches)) {
        eval('function thehinduclub_get_job_301_redirect($uri) {' . $matches[1] . '}');
    } else {
        die("Could not extract thehinduclub_get_job_301_redirect from functions.php\n");
    }
}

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

$test_cases = [
    // 1. Hubs
    '/job-radar/' => 'https://thehindu.club/',
    '/job-radar' => 'https://thehindu.club/',
    '/recruitment-radar/' => 'https://thehindu.club/',
    '/vacancies/' => 'https://thehindu.club/',
    '/jobs' => 'https://thehindu.club/',

    // 2. Archives by Exam
    '/category/government-jobs-ssc/' => 'https://thehindu.club/ssc-exams/',
    '/category/latest-jobs-banking/' => 'https://thehindu.club/banking-exams/',
    '/category/latest-jobs-ibps/' => 'https://thehindu.club/banking-exams/',
    '/category/sarkari-naukri-railway/' => 'https://thehindu.club/other-exams/',
    '/category/sarkari-naukri-rrb/' => 'https://thehindu.club/other-exams/',
    '/category/jobs-upsc/' => 'https://thehindu.club/upsc-exams/',
    '/category/government-jobs/' => 'https://thehindu.club/',
    '/tag/job-openings/' => 'https://thehindu.club/',

    // 3. Post Slugs
    '/latest-government-job-notifications-12-october-2026-active-vacancies/' => 'https://thehindu.club/',
    '/latest-government-job-notifications-12-october-2026-ssc-banking-railways-state-psc/' => 'https://thehindu.club/ssc-exams/',
    '/job-notification-ibps-po-2026/' => 'https://thehindu.club/banking-exams/',
    '/job-notification-railway-rrb-ntpc-2026/' => 'https://thehindu.club/other-exams/',
    '/job-vacancy-upsc-civil-services-2026/' => 'https://thehindu.club/upsc-exams/',
    '/vacancies/state-psc-recruitment-2026/' => 'https://thehindu.club/',

    // 4. Non-job routes (should NOT redirect)
    '/' => false,
    '/tools/' => false,
    '/quiz/' => false,
    '/daily-editorial/' => false,
    '/upsc-exams/' => false,
];

foreach ($test_cases as $route => $expected) {
    $result = thehinduclub_get_job_301_redirect($route);
    $cond = ($result === $expected);
    assert_test($cond, "Route: $route -> " . ($result === false ? 'false' : $result));
}

// 5. Verify 301 works even while a WP page object with job slug exists in the database
foreach (['job-radar', 'recruitment-radar', 'vacancies', 'jobs'] as $page_slug) {
    $GLOBALS['mock_is_page_slug'] = $page_slug;
    $page_result = thehinduclub_get_job_301_redirect('/any-subpath/');
    assert_test(
        $page_result === 'https://thehindu.club/',
        "WP Page '$page_slug' exists in DB -> triggers 301 to https://thehindu.club/"
    );
}
$GLOBALS['mock_is_page_slug'] = null;

// 6. Verify early template_redirect priority 1 hook
$has_early_hook = preg_match("/add_action\(\s*['\"]template_redirect['\"]\s*,\s*['\"]thehinduclub_seo_redirects['\"]\s*,\s*1\s*\)/", $functions_content);
assert_test($has_early_hook === 1, "thehinduclub_seo_redirects registered on template_redirect at priority 1 (runs before WP renders page template)");

echo "\nTotal passed: $passed, Total failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
echo "All 301 job redirect tests passed!\n";
