<?php
/**
 * Test Harness for Tools Hub & Dedicated Standalone /tools/* Pages (UX-1c)
 *
 * Verifies:
 * 1. Template Files Existence & PHP Syntax Validity
 * 2. Virtual Router in functions.php:
 *    - All /tools/* subroutes registered to their corresponding templates
 *    - Canonical redirect disabled for /tools/* paths to guarantee HTTP 200
 * 3. Document Title Filter in functions.php:
 *    - Exact SEO-targeted title tags returned for all 8 tools & directory hub
 * 4. Header SEO Meta in header.php:
 *    - Custom meta description, OpenGraph title & desc configured for all /tools/* routes
 * 5. Standalone Tool Pages Content:
 *    - Exact search-intent targeted <h1> on all 8 tool pages + hub
 *    - Dual AdSense slots (.adsense-slot-above and .adsense-slot-after) on all pages
 *    - Editorial cross-link banner (.editorial-cross-link) linking to /editorial-analysis/ on all pages
 * 6. Hub Directory (page-tools.php):
 *    - Links to /tools/* canonical endpoints
 * 7. Home Page Integrity (index.php):
 *    - Zero inline tool widgets (clean Practice Strip link to /tools/)
 */

$theme_dir = dirname(__DIR__, 2) . '/theme/thehinduclub';
$functions_file = $theme_dir . '/functions.php';
$header_file    = $theme_dir . '/header.php';
$index_file     = $theme_dir . '/index.php';

$tool_files = array(
    'tools'                => $theme_dir . '/page-tools.php',
    'age-calculator'       => $theme_dir . '/page-age-calculator.php',
    'typing-tests'         => $theme_dir . '/page-typing-tests.php',
    'photo-resizer'        => $theme_dir . '/page-photo-resizer.php',
    'computer-proficiency' => $theme_dir . '/page-computer-proficiency.php',
    'exam-pc-tester'       => $theme_dir . '/page-exam-pc-tester.php',
    'mock-analyzer'        => $theme_dir . '/page-mock-analyzer.php',
    'rank-calculator'      => $theme_dir . '/page-rank-calculator.php',
);

$functions_content = file_get_contents($functions_file);
$header_content    = file_get_contents($header_file);
$index_content     = file_get_contents($index_file);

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

echo "--- 1. Template Files Existence & Syntax Checks ---\n";
foreach ($tool_files as $slug => $filepath) {
    assert_test(file_exists($filepath), "Template file exists: " . basename($filepath));
    exec("php -l " . escapeshellarg($filepath) . " 2>&1", $output, $return_var);
    assert_test($return_var === 0, "Template PHP syntax valid: " . basename($filepath));
}

echo "\n--- 2. Virtual Router in functions.php ---\n";
$expected_subroutes = array(
    'tools/age-calculator',
    'tools/typing-test',
    'tools/photo-resizer',
    'tools/rank-calculator',
    'tools/computer-proficiency',
    'tools/mock-analyzer',
    'tools/exam-pc-tester',
);

foreach ($expected_subroutes as $route) {
    assert_test(strpos($functions_content, "'$route'") !== false, "Route '$route' registered in functions.php early router");
}

assert_test(strpos($functions_content, "strpos(\$path, 'tools') === 0") !== false, "thehinduclub_disable_canonical_guess protects all /tools/* routes from 404 canonical redirect");

echo "\n--- 3. SEO Document Titles in functions.php ---\n";
assert_test(strpos($functions_content, 'thehinduclub_tools_document_title') !== false, "Document title filter function thehinduclub_tools_document_title exists");
assert_test(strpos($functions_content, 'add_filter(\'pre_get_document_title\', \'thehinduclub_tools_document_title\', 20)') !== false, "pre_get_document_title hooked with priority 20");

$expected_titles = array(
    'Age Calculator for Government Exams (UPSC/SSC/Banking)',
    'Typing Test for SSC/Railway Exam (WPM Checker)',
    'Passport Photo Resizer for UPSC/SSC Exam Forms',
    'Computer Proficiency Test (CPT) Simulator for SSC CGL',
    'SSC Normalization & Rank Predictor (Official Formula)',
    'Mock Test Score Analyzer & Percentile Predictor',
    'Exam PC & Browser Diagnostic Tester for CBT Exams',
    'Digital Tools Hub & Aspirant Utilities Directory — The Hindu Club',
);

foreach ($expected_titles as $title) {
    assert_test(strpos($functions_content, $title) !== false, "SEO title present in functions.php: \"$title\"");
}

echo "\n--- 4. Header SEO Meta & OpenGraph in header.php ---\n";
assert_test(strpos($header_content, '$tool_seo_meta') !== false, "Header defines \$tool_seo_meta dictionary");
assert_test(strpos($header_content, 'tools/age-calculator') !== false, "Header maps tools/age-calculator SEO metadata");
assert_test(strpos($header_content, 'tools/typing-test') !== false, "Header maps tools/typing-test SEO metadata");
assert_test(strpos($header_content, 'tools/photo-resizer') !== false, "Header maps tools/photo-resizer SEO metadata");
assert_test(strpos($header_content, 'tools/computer-proficiency') !== false, "Header maps tools/computer-proficiency SEO metadata");
assert_test(strpos($header_content, 'tools/rank-calculator') !== false, "Header maps tools/rank-calculator SEO metadata");
assert_test(strpos($header_content, 'tools/mock-analyzer') !== false, "Header maps tools/mock-analyzer SEO metadata");
assert_test(strpos($header_content, 'tools/exam-pc-tester') !== false, "Header maps tools/exam-pc-tester SEO metadata");

echo "\n--- 5. Tool Pages Targeted H1 & AdSense & Editorial Cross-Links ---\n";
$h1_targets = array(
    'tools'                => 'Digital Tools & Aspirant Utilities Hub',
    'age-calculator'       => 'Age Calculator for Government Exams (UPSC/SSC/Banking)',
    'typing-tests'         => 'Typing Test for SSC/Railway Exam (WPM Checker)',
    'photo-resizer'        => 'Passport Photo Resizer for UPSC/SSC Exam Forms',
    'computer-proficiency' => 'Computer Proficiency Test (CPT) Simulator',
    'rank-calculator'      => 'SSC Normalization & Rank Predictor (Official Formula)',
    'mock-analyzer'        => 'Mock Test Score Analyzer & Percentile Predictor',
    'exam-pc-tester'       => 'Exam PC & Browser Diagnostic Tester for CBT Exams',
);

foreach ($tool_files as $slug => $filepath) {
    $content = file_get_contents($filepath);
    $target_h1 = $h1_targets[$slug];
    
    assert_test(strpos($content, $target_h1) !== false, basename($filepath) . " contains targeted H1 ($target_h1)");
    assert_test(strpos($content, 'adsense-slot-above') !== false, basename($filepath) . " contains .adsense-slot-above");
    assert_test(strpos($content, 'adsense-slot-after') !== false, basename($filepath) . " contains .adsense-slot-after");
    assert_test(strpos($content, 'editorial-cross-link') !== false, basename($filepath) . " contains .editorial-cross-link banner");
    assert_test(strpos($content, 'editorial-analysis') !== false, basename($filepath) . " editorial cross-link links to /editorial-analysis/");
}

echo "\n--- 6. Directory Hub (/tools/) Linking ---\n";
$hub_content = file_get_contents($tool_files['tools']);
assert_test(strpos($hub_content, '/tools/rank-calculator/') !== false, "Hub links to /tools/rank-calculator/");
assert_test(strpos($hub_content, '/tools/computer-proficiency/') !== false, "Hub links to /tools/computer-proficiency/");
assert_test(strpos($hub_content, '/tools/typing-test/') !== false, "Hub links to /tools/typing-test/");
assert_test(strpos($hub_content, '/tools/mock-analyzer/') !== false, "Hub links to /tools/mock-analyzer/");
assert_test(strpos($hub_content, '/tools/exam-pc-tester/') !== false, "Hub links to /tools/exam-pc-tester/");
assert_test(strpos($hub_content, '/tools/photo-resizer/') !== false, "Hub links to /tools/photo-resizer/");
assert_test(strpos($hub_content, '/tools/age-calculator/') !== false, "Hub links to /tools/age-calculator/");

echo "\n--- 7. Home Page Noise Isolation Check ---\n";
assert_test(strpos($index_content, 'id="canvasPreview"') === false, "Photo resizer canvas absent from index.php");
assert_test(strpos($index_content, 'id="testTypingArea"') === false, "Typing test workbench absent from index.php");
assert_test(strpos($index_content, 'id="cptContainer"') === false, "CPT simulator workbench absent from index.php");
assert_test(strpos($index_content, 'id="calcAgeBtn"') === false, "Age calculator workbench absent from index.php");
assert_test(strpos($index_content, 'home_url(\'/tools/\')') !== false, "index.php links to /tools/ via high-speed Practice Strip");

echo "\n==========================================\n";
echo "SUMMARY: Passed: $passed, Failed: $failed\n";
echo "==========================================\n";

if ($failed > 0) {
    exit(1);
}
exit(0);
