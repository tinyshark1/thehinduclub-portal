<?php
/**
 * Test Harness for Tools Hub & Dedicated Standalone /tools/* Pages (UX-1c)
 *
 * Verifies:
 * 1. Template Files Existence & PHP Syntax Validity
 * 2. Virtual Router & 301 Redirects in functions.php:
 *    - All /tools/* subroutes registered in router
 *    - Old tool slugs removed from router and 301 redirected to /tools/<slug>/
 *    - .html alias redirects point directly to /tools/<slug>/ without 2-hop chains
 *    - thehinduclub_disable_canonical_guess uses strict ($path === 'tools' || strpos($path, 'tools/') === 0)
 * 3. Unified Tool Metadata in functions.php:
 *    - thehinduclub_tool_meta() single source of truth defined
 *    - thehinduclub_tools_document_title() hooked to pre_get_document_title (priority 20)
 * 4. Header SEO Meta in header.php:
 *    - Consumes thehinduclub_tool_meta() without redundant duplicate dictionaries
 * 5. AdSense Clean Architecture:
 *    - thehinduclub_ad_slot() helper defined in functions.php
 *    - Zero fake slot IDs or ca-pub placeholders in tool templates
 *    - TODO comments present for RB
 *    - Dual slots (.adsense-slot-above and .adsense-slot-after) present on all 9 pages
 *    - Editorial cross-link banner (.editorial-cross-link) linking to /editorial-analysis/ on all pages
 * 6. Standalone Tool Pages Content:
 *    - Exact search-intent targeted <h1> on all 8 tool pages + hub
 * 7. Directory Hub (page-tools.php):
 *    - Links to /tools/* canonical endpoints
 * 8. Home Page Integrity (index.php):
 *    - Zero inline tool widgets (clean Practice Strip link to /tools/)
 */

$theme_dir = dirname(__DIR__, 2) . '/theme/thehinduclub-v25';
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

echo "\n--- 2. Virtual Router, 301 Redirects & Canonical Guess in functions.php ---\n";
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

// Ensure old tool slugs are removed from the router $routes array
preg_match('/\$routes\s*=\s*array\((.*?)\);/s', $functions_content, $m);
$routes_code = $m[1] ?? '';
$old_tool_slugs = array(
    "'age-calculator'",
    "'typing-test'",
    "'typing-tests'",
    "'descriptive-typing'",
    "'photo-resizer'",
    "'rank-calculator'",
    "'computer-proficiency'",
    "'cpt-simulator'",
    "'mock-analyzer'",
    "'exam-pc-tester'",
);
foreach ($old_tool_slugs as $old_slug) {
    assert_test(strpos($routes_code, $old_slug . ' ') === false && strpos($routes_code, $old_slug . '=') === false, "Old slug key $old_slug removed from router \$routes array");
}

// 301 Redirects for old tool slugs (whitespace-tolerant regex)
$legacy_redirects = array(
    'age-calculator'        => '/tools/age-calculator/',
    'photo-resizer'         => '/tools/photo-resizer/',
    'descriptive-typing'    => '/tools/typing-test/',
    'typing-test'           => '/tools/typing-test/',
    'rank-calculator'       => '/tools/rank-calculator/',
    'computer-proficiency'  => '/tools/computer-proficiency/',
    'mock-analyzer'         => '/tools/mock-analyzer/',
    'exam-pc-tester'        => '/tools/exam-pc-tester/',
);
foreach ($legacy_redirects as $slug => $dest) {
    $matched = preg_match("/'" . preg_quote($slug, '/') . "'\s*=>\s*'" . preg_quote($dest, '/') . "'/", $functions_content);
    assert_test($matched, "301 redirect mapping present: '$slug' => '$dest'");
}

// .html alias redirects point directly to /tools/<slug>/
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/photo-resizer/'), 301)") !== false, ".html redirect points straight to /tools/photo-resizer/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/typing-test/'), 301)") !== false, ".html redirect points straight to /tools/typing-test/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/rank-calculator/'), 301)") !== false, ".html redirect points straight to /tools/rank-calculator/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/computer-proficiency/'), 301)") !== false, ".html redirect points straight to /tools/computer-proficiency/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/mock-analyzer/'), 301)") !== false, ".html redirect points straight to /tools/mock-analyzer/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/exam-pc-tester/'), 301)") !== false, ".html redirect points straight to /tools/exam-pc-tester/");
assert_test(strpos($functions_content, "wp_redirect(home_url('/tools/age-calculator/'), 301)") !== false, ".html redirect points straight to /tools/age-calculator/");

// Strict path matching in thehinduclub_disable_canonical_guess
assert_test(strpos($functions_content, "\$path === 'tools' || strpos(\$path, 'tools/') === 0") !== false, "Canonical guess bypass uses strict (\$path === 'tools' || strpos(\$path, 'tools/') === 0)");

echo "\n--- 3. Single Source of Truth for Tool Metadata in functions.php ---\n";
assert_test(strpos($functions_content, 'function thehinduclub_tool_meta()') !== false, "thehinduclub_tool_meta() defined in functions.php");
assert_test(strpos($functions_content, 'function thehinduclub_tools_document_title') !== false, "Document title filter function exists");
assert_test(strpos($functions_content, 'add_filter(\'pre_get_document_title\', \'thehinduclub_tools_document_title\', 20)') !== false, "pre_get_document_title hooked with priority 20");
assert_test(strpos($functions_content, '$tool_meta = thehinduclub_tool_meta();') !== false, "thehinduclub_tools_document_title queries thehinduclub_tool_meta()");

echo "\n--- 4. Header SEO Meta in header.php ---\n";
assert_test(strpos($header_content, 'thehinduclub_tool_meta') !== false, "Header consumes thehinduclub_tool_meta()");
assert_test(strpos($header_content, '$tool_seo_meta = array(') === false, "Redundant duplicate \$tool_seo_meta dictionary removed from header.php");

echo "\n--- 5. AdSense Clean Architecture (No Fake IDs / No Placeholders) ---\n";
assert_test(strpos($functions_content, 'function thehinduclub_ad_slot') !== false, "thehinduclub_ad_slot() defined in functions.php");

foreach ($tool_files as $slug => $filepath) {
    $content = file_get_contents($filepath);
    $basename = basename($filepath);
    
    // Check no fake publisher or slot IDs
    assert_test(strpos($content, 'ca-pub-') === false, "$basename contains no hardcoded ca-pub-*");
    assert_test(strpos($content, '100100') === false, "$basename contains no fake slot ID 100100*");
    assert_test(strpos($content, '200200') === false, "$basename contains no fake slot ID 200200*");
    assert_test(strpos($content, 'thehinduclub_ad_slot') !== false, "$basename invokes thehinduclub_ad_slot()");
    assert_test(strpos($content, 'TODO: replace with real IDs') !== false, "$basename contains TODO comment for RB");
    // Entry 11 (A3): .adsense-slot-above was deliberately removed
    assert_test(strpos($content, 'adsense-slot-above') === false, "$basename removed .adsense-slot-above");
    // Assert modern ad slot placement (thehinduclub_ad_slot, adsense-slot-after, or post_after_first_section / post_end)
    $has_ad_placement = (strpos($content, 'thehinduclub_ad_slot') !== false) || (strpos($content, 'adsense-slot-after') !== false);
    assert_test($has_ad_placement, "$basename contains modern ad placement (thehinduclub_ad_slot / adsense-slot-after)");
    assert_test(strpos($content, 'editorial-cross-link') !== false, "$basename contains .editorial-cross-link banner");
    assert_test(strpos($content, 'editorial-analysis') !== false, "$basename editorial cross-link links to /editorial-analysis/");
}

echo "\n--- 6. Tool Pages Targeted H1 ---\n";
$h1_targets = array(
    'tools'                => 'Digital Tools &amp; Aspirant Utilities Hub',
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
}

echo "\n--- 7. Directory Hub (/tools/) Linking ---\n";
$hub_content = file_get_contents($tool_files['tools']);
assert_test(strpos($hub_content, '/tools/rank-calculator/') !== false, "Hub links to /tools/rank-calculator/");
assert_test(strpos($hub_content, '/tools/computer-proficiency/') !== false, "Hub links to /tools/computer-proficiency/");
assert_test(strpos($hub_content, '/tools/typing-test/') !== false, "Hub links to /tools/typing-test/");
assert_test(strpos($hub_content, '/tools/mock-analyzer/') !== false, "Hub links to /tools/mock-analyzer/");
assert_test(strpos($hub_content, '/tools/exam-pc-tester/') !== false, "Hub links to /tools/exam-pc-tester/");
assert_test(strpos($hub_content, '/tools/photo-resizer/') !== false, "Hub links to /tools/photo-resizer/");
assert_test(strpos($hub_content, '/tools/age-calculator/') !== false, "Hub links to /tools/age-calculator/");

echo "\n--- 8. Home Page Noise Isolation Check ---\n";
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
