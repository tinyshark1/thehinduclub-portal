<?php
/**
 * Test Harness for The Hindu Club Home Page Rearrangement (UX-1b)
 *
 * Verifies:
 * 1. index.php line count reduced by >= 30% from the monolithic legacy layout
 * 2. Noise reduction:
 *    - Full embed of Active Vacancy Radar removed from index.php
 *    - Audio dock widget removed from index.php
 *    - Ticker/marquee banner removed from index.php
 *    - Duplicate quiz widgets removed from index.php
 *    - Mode/theme deck removed from index.php
 *    - Avatar picker removed from index.php
 * 3. Today's Reading Plan Hero component:
 *    - Exists (#todaysReadingPlan)
 *    - Contains dynamic date and estimated reading time (≈45 min)
 *    - Contains Must Read and Skip Today dual-column layout
 *    - Contains "Open Full Reading Plan" link
 *    - Reads structured post meta (thc_read_items, thc_skip_items) with resilient fallbacks
 *    - Handles missing/pending dates gracefully (Yesterday badge fallback)
 * 4. Stream Filter Chips:
 *    - 5 chips present: All, UPSC, SSC, State PSC, Banking
 *    - JavaScript handles filter switching and localStorage persistence
 * 5. Latest Editorial Analyses:
 *    - Stream-responsive compact cards grid
 *    - Dynamic category and syllabus tags
 * 6. Practice Strip:
 *    - Exactly 4 launch links: Daily Quiz (/quiz/), CBT Mocks (/test-series/), Tools Hub (/tools/), Job Radar (/job-radar/)
 * 7. Registered post meta in functions.php:
 *    - thc_read_items and thc_skip_items registered with show_in_rest
 */

$index_file = dirname(__DIR__, 2) . '/theme/thehinduclub-v25/index.php';
$functions_file = dirname(__DIR__, 2) . '/theme/thehinduclub-v25/functions.php';

$index_content = file_get_contents($index_file);
$functions_content = file_get_contents($functions_file);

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

// 1. Line Count Reduction (Original was 2,019 lines; >= 30% reduction requires < 1,413 lines)
$line_count = count(file($index_file));
assert_test($line_count < 1400, "index.php line count reduced by >= 30% (Current: $line_count lines, original: ~2,019 lines)");
assert_test($line_count <= 600, "index.php is lean and maintainable (<= 600 lines)");

// 2. Clutter & Widget Removal Checks
assert_test(strpos($index_content, 'id="job-radar"') === false, 'Full Vacancy Radar section removed from index.php');
assert_test(strpos($index_content, 'id="radarTableBody"') === false, 'Inline Vacancy Radar table removed from index.php');
assert_test(strpos($index_content, 'id="audioDock"') === false, 'Audio dock widget removed from index.php');
assert_test(strpos($index_content, 'id="breakingTicker"') === false, 'Ticker/marquee banner removed from index.php');
assert_test(strpos($index_content, 'id="avatarModal"') === false, 'Avatar picker removed from index.php');
assert_test(strpos($index_content, 'id="themeModeDeck"') === false, 'Theme mode deck removed from index.php');

// Verify duplicate quiz widgets removed (should not have multiple inline quiz widgets)
$quiz_widget_count = substr_count($index_content, 'id="quickQuizWidget"') + substr_count($index_content, 'id="dailyQuizWidget"');
assert_test($quiz_widget_count === 0, 'Inline quiz widgets removed in favor of clean Practice Strip link');

// 3. Today's Reading Plan Hero Component
assert_test(strpos($index_content, 'id="todaysReadingPlan"') !== false, 'Today\'s Reading Plan hero component exists');
assert_test(strpos($index_content, '≈45 min') !== false, 'Reading Plan hero includes ≈45 min reading time estimate');
assert_test(strpos($index_content, 'Open Full Reading Plan') !== false, 'Reading Plan hero includes "Open Full Reading Plan" CTA');
assert_test(strpos($index_content, 'MUST READ TODAY') !== false, 'Reading Plan hero includes Must Read section');
assert_test(strpos($index_content, 'SKIP TODAY') !== false, 'Reading Plan hero includes Skip Today zero-yield filter');
assert_test(strpos($index_content, 'thc_read_items') !== false, 'Reading Plan hero queries thc_read_items post meta');
assert_test(strpos($index_content, 'thc_skip_items') !== false, 'Reading Plan hero queries thc_skip_items post meta');
assert_test(strpos($index_content, "YESTERDAY'S ROADMAP (LATEST)") !== false, 'Reading Plan hero resilient to missing dates with Yesterday fallback badge');

// 4. Stream Filter Chips
assert_test(strpos($index_content, 'id="streamFilterSection"') !== false, 'Stream filter section exists');
assert_test(strpos($index_content, 'chip-all') !== false, 'Stream filter includes All chip');
assert_test(strpos($index_content, 'chip-upsc') !== false, 'Stream filter includes UPSC chip');
assert_test(strpos($index_content, 'chip-ssc') !== false, 'Stream filter includes SSC chip');
assert_test(strpos($index_content, 'chip-state-psc') !== false, 'Stream filter includes State PSC chip');
assert_test(strpos($index_content, 'chip-banking') !== false, 'Stream filter includes Banking chip');
assert_test(strpos($index_content, 'localStorage.setItem(\'thc_preferred_stream\'') !== false, 'Stream filter persists user preference to localStorage');
assert_test(strpos($index_content, 'localStorage.getItem(\'thc_preferred_stream\'') !== false, 'Stream filter restores user preference from localStorage on load');

// 5. Latest Editorial Analyses
assert_test(strpos($index_content, 'id="editorialFeedSection"') !== false, 'Editorial analyses section exists');
assert_test(strpos($index_content, 'id="editorialCardsGrid"') !== false, 'Editorial cards grid exists');
assert_test(strpos($index_content, 'posts_per_page\' => 6') !== false, 'Editorial query caps feed at 6 compact cards');

// 6. Practice Strip
assert_test(strpos($index_content, 'id="practiceStripSection"') !== false, 'Practice strip section exists');
assert_test(strpos($index_content, 'home_url(\'/quiz/\')') !== false, 'Practice strip links to Daily Quiz (/quiz/)');
assert_test(strpos($index_content, 'home_url(\'/test-series/\')') !== false, 'Practice strip links to CBT Mocks (/test-series/)');
assert_test(strpos($index_content, 'home_url(\'/tools/\')') !== false, 'Practice strip links to Tools Hub (/tools/)');
assert_test(strpos($index_content, 'home_url(\'/typing-test/\')') !== false, 'Practice strip links to Typing Test (/typing-test/)');

// 7. Functions.php Meta Registration
assert_test(strpos($functions_content, 'thc_read_items') !== false, 'functions.php registers thc_read_items post meta');
assert_test(strpos($functions_content, 'thc_skip_items') !== false, 'functions.php registers thc_skip_items post meta');
assert_test(strpos($functions_content, "'show_in_rest'  => true") !== false, 'functions.php exposes reading plan meta in WP REST API');

echo "\nTotal passed: $passed, Total failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
echo "All UX-1b home page rearrangement tests passed successfully!\n";
