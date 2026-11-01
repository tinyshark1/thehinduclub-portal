<?php
/**
 * Test Harness for Profile Settings Relocation (P2-3)
 *
 * Verifies:
 * 1. Home page (index.php) does NOT contain mode/theme deck or avatar picker widget
 * 2. functions.php requires inc/profile-settings.php
 * 3. Router maps /profile/ and /my-account/ to page-profile.php
 * 4. Router disables canonical guess 404 for profile and my-account
 * 5. inc/profile-settings.php defines thehinduclub_render_profile_settings()
 * 6. Shortcodes [thehinduclub_profile_settings] and [thc_profile_settings] registered
 * 7. woocommerce_edit_account_form hook is registered
 * 8. All 10 official civil service avatars are present in the avatar picker
 * 9. Custom photo upload mechanism is supported
 * 10. Study mode deck provides 4 streams (All, UPSC, SSC, Banking)
 * 11. Theme engine provides 4 contrast themes (Light, Dark, Sepia, Focus Reader)
 * 12. page-profile.php exists and renders the profile settings component
 * 13. header.php user dropdown links to /profile/
 */

$root_dir = dirname(__DIR__, 2);
$index_file     = $root_dir . '/theme/thehinduclub-v25/index.php';
$functions_file = $root_dir . '/theme/thehinduclub-v25/functions.php';
$profile_file   = $root_dir . '/theme/thehinduclub-v25/page-profile.php';
$inc_file       = $root_dir . '/theme/thehinduclub-v25/inc/profile-settings.php';
$header_file    = $root_dir . '/theme/thehinduclub-v25/header.php';

$index_content     = file_get_contents($index_file);
$functions_content = file_get_contents($functions_file);
$profile_content   = file_get_contents($profile_file);
$inc_content       = file_get_contents($inc_file);
$header_content    = file_get_contents($header_file);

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

echo "=== The Hindu Club Profile Settings Relocation Tests (P2-3) ===\n\n";

// 1. Home Page Cleanliness (No Mode Deck or Avatar Picker on index.php)
assert_test(strpos($index_content, 'id="avatarPickerGrid"') === false, 'index.php does not contain avatar picker widget');
assert_test(strpos($index_content, 'id="themeDeckSection"') === false, 'index.php does not contain theme deck widget');
assert_test(strpos($index_content, 'id="studyDeskBar"') === false, 'index.php does not contain legacy study desk bar');

// 2. Integration in functions.php
assert_test(strpos($functions_content, 'inc/profile-settings.php') !== false, 'functions.php requires inc/profile-settings.php');
assert_test(strpos($functions_content, "'profile'               => 'page-profile.php'") !== false, 'Router maps /profile/ to page-profile.php');
assert_test(strpos($functions_content, "'my-account'            => 'page-profile.php'") !== false, 'Router maps /my-account/ to page-profile.php');
assert_test(strpos($functions_content, "\$path === 'profile' || \$path === 'my-account'") !== false, 'Canonical guess disabled for profile and my-account routes');

// 3. Component Architecture (inc/profile-settings.php)
assert_test(strpos($inc_content, 'function thehinduclub_render_profile_settings') !== false, 'inc/profile-settings.php defines thehinduclub_render_profile_settings()');
assert_test(strpos($inc_content, "add_shortcode('thehinduclub_profile_settings'") !== false, 'Shortcode [thehinduclub_profile_settings] registered');
assert_test(strpos($inc_content, "add_shortcode('thc_profile_settings'") !== false, 'Shortcode [thc_profile_settings] registered');
assert_test(strpos($inc_content, "add_action('woocommerce_edit_account_form'") !== false, 'Hooked to woocommerce_edit_account_form');

// 4. Study Mode Deck (4 Target Streams)
assert_test(strpos($inc_content, 'setProfileStream(\'all\')') !== false, 'Stream deck supports All Streams');
assert_test(strpos($inc_content, 'setProfileStream(\'upsc\')') !== false, 'Stream deck supports UPSC CSE & State PSC');
assert_test(strpos($inc_content, 'setProfileStream(\'ssc\')') !== false, 'Stream deck supports SSC CGL & Central Recruitment');
assert_test(strpos($inc_content, 'setProfileStream(\'banking\')') !== false, 'Stream deck supports Banking (IBPS / SBI)');

// 5. Visual Theme Engine (4 Themes)
assert_test(strpos($inc_content, 'setProfileTheme(\'light\')') !== false, 'Theme deck supports Sovereign Light');
assert_test(strpos($inc_content, 'setProfileTheme(\'dark\')') !== false, 'Theme deck supports Ashoka Dark');
assert_test(strpos($inc_content, 'setProfileTheme(\'sepia\')') !== false, 'Theme deck supports Eye-Care Sepia');
assert_test(strpos($inc_content, 'setProfileTheme(\'reader\')') !== false, 'Theme deck supports Focus Reader');

// 6. 10 Official Civil Service Avatars
$avatars = array(
    'District Magistrate',
    'Superintendent of Police',
    'Judicial Magistrate',
    'Ashok Stambh',
    'Bengal Tiger',
    'Soaring Falcon',
    'Principal Secretary',
    'Cyber Officer',
    'Mains Scribe',
    'The Navigator'
);
foreach ($avatars as $av) {
    assert_test(strpos($inc_content, "'$av'") !== false, "Avatar picker contains '$av'");
}

// 7. Custom Photo Upload Support
assert_test(strpos($inc_content, 'handleCustomAvatarUpload') !== false, 'Custom photo upload handler implemented');
assert_test(strpos($inc_content, 'removeCustomAvatar') !== false, 'Custom photo removal handler implemented');

// 8. Template & Header Link
assert_test(strpos($profile_content, 'thehinduclub_render_profile_settings') !== false, 'page-profile.php invokes thehinduclub_render_profile_settings()');
assert_test(strpos($header_content, "home_url('/profile/')") !== false, 'header.php user dropdown links directly to /profile/');

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
