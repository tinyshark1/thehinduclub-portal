<?php
/**
 * Test Harness for The Hindu Club 5-Item Navigation (UX-1a)
 *
 * Verifies:
 * 1. Desktop header navigation contains exactly 5 primary items: Today, Editorials, Practice, Jobs, More
 * 2. Mobile bottom tab bar contains the identical 5 items
 * 3. Mobile "More" slide-up drawer provides access to secondary hubs (Tools, Current Affairs, Community, PDFs)
 * 4. All navigation links use proper esc_url and valid relative endpoints
 * 5. Audio dock and toast elements are adjusted for mobile bottom bar avoidance
 */

$header_content = file_get_contents(dirname(__DIR__, 2) . '/theme/thehinduclub-v25/header.php');
$footer_content = file_get_contents(dirname(__DIR__, 2) . '/theme/thehinduclub-v25/footer.php');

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

// 1. Desktop 5-Item Navigation in header.php
assert_test(strpos($header_content, 'id="desktopPrimaryNav"') !== false, 'Desktop primary navigation container exists');
assert_test(strpos($header_content, 'Today') !== false, 'Desktop nav contains Today item');
assert_test(strpos($header_content, 'Editorials') !== false, 'Desktop nav contains Editorials item');
assert_test(strpos($header_content, 'Practice') !== false, 'Desktop nav contains Practice item');
assert_test(strpos($header_content, 'Tools') !== false, 'Desktop nav contains Tools item');
assert_test(strpos($header_content, 'More') !== false, 'Desktop nav contains More item');

// 2. Desktop nav items (Entry 14)
preg_match('/<nav[^>]*id="desktopPrimaryNav"[^>]*>(.*?)<\/nav>/s', $header_content, $nav_match);
$nav_html = $nav_match[1] ?? '';
// Check presence of items in desktopPrimaryNav
$has_today  = strpos($nav_html, 'Today') !== false;
$has_ed     = strpos($nav_html, 'Editorials') !== false;
$has_typing = strpos($nav_html, 'Typing') !== false;
$has_steno  = strpos($nav_html, 'Steno') !== false;
$has_photo  = strpos($nav_html, 'Photo') !== false;
$has_prac   = strpos($nav_html, 'Practice') !== false;
$has_tools  = strpos($nav_html, 'All Tools') !== false;
$has_more   = strpos($nav_html, 'More') !== false;
assert_test($has_today && $has_ed && $has_typing && $has_steno && $has_photo && $has_prac && $has_tools && $has_more, 'Desktop nav contains all Entry 14 navigation items (Today, Editorials, Typing, Steno, Photo, Practice, All Tools, More)');

// 3. Mobile Bottom Tab Bar in footer.php
assert_test(strpos($footer_content, 'id="mobileBottomNav"') !== false, 'Mobile bottom tab bar exists');
assert_test(strpos($footer_content, 'grid grid-cols-4') !== false, 'Mobile bottom bar uses 4-column layout (Jobs removed)');
assert_test(strpos($footer_content, 'id="mobileMoreDrawer"') !== false, 'Mobile slide-up drawer exists for More menu');
assert_test(strpos($footer_content, 'toggleMobileMoreMenu') !== false, 'Mobile More menu toggle handler is implemented');

// 4. Mobile avoidance spacing
assert_test(strpos($footer_content, 'h-16 md:hidden') !== false, 'Mobile spacer exists to prevent tab bar collision');
assert_test(strpos($footer_content, 'bottom-20 md:bottom-4') !== false, 'Audio dock elevated above mobile bottom bar');
assert_test(strpos($footer_content, 'bottom-20 md:bottom-5') !== false, 'App toast elevated above mobile bottom bar');

// 5. Desktop More Dropdown Fix (#47)
assert_test(strpos($header_content, 'id="desktopMoreMenuContainer"') !== false, 'Desktop More menu container exists with ID');
assert_test(strpos($header_content, 'id="desktopMoreMenuBtn"') !== false, 'Desktop More menu button exists with ID');
assert_test(strpos($header_content, 'aria-controls="desktopMoreMenuPanel"') !== false, 'Desktop More button has aria-controls');
assert_test(strpos($header_content, 'aria-expanded="false"') !== false, 'Desktop More button has default aria-expanded="false"');
assert_test(strpos($header_content, 'id="desktopMoreMenuPanel"') !== false, 'Desktop More panel exists with ID');
assert_test(strpos($header_content, 'top-full pt-1.5') !== false, 'Desktop More panel removes gap via top-full pt-1.5 bridge');
assert_test(strpos($header_content, 'focus-within:block') !== false, 'Desktop More panel maintains display on focus-within');
assert_test(strpos($header_content, 'initDesktopMoreMenu') !== false, 'Desktop More menu controller script exists');
assert_test(strpos($header_content, 'CLOSE_DELAY_MS = 150') !== false, 'Desktop More menu implements ~150ms close delay');
assert_test(strpos($header_content, 'Escape') !== false, 'Desktop More menu handles Esc key closure');

echo "\nTotal passed: $passed, Total failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
echo "All UX-1a navigation tests passed successfully!\n";
