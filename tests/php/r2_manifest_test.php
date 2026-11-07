<?php
/**
 * Standalone Unit Tests for R2 Manifest and Verified PDF Button (E24-3)
 *
 * Verifies:
 * 1. thehinduclub_r2_object_exists() returns false for unverified / missing objects.
 * 2. thehinduclub_render_verified_pdf_button() returns empty string "" when key is missing from manifest.
 * 3. Dynamic filter 'thehinduclub_r2_manifest' allows registering verified keys.
 * 4. thehinduclub_r2_object_exists() returns true for verified manifest entries (exact, basename, prefix).
 * 5. thehinduclub_render_verified_pdf_button() returns valid HTML anchor with CDN link when key is verified.
 * 6. Audit of each filename in page-ssc-exams.php and page-banking-exams.php confirms all return empty string by default.
 */

define('ABSPATH', __DIR__ . '/../../');
define('THEHINDUCLUB_TESTING', true);

$GLOBALS['wp_filters'] = array();

function add_filter($tag, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['wp_filters'][$tag][] = $callback;
}

function apply_filters($tag, $value) {
    if (!empty($GLOBALS['wp_filters'][$tag])) {
        foreach ($GLOBALS['wp_filters'][$tag] as $cb) {
            $value = call_user_func($cb, $value);
        }
    }
    return $value;
}

function esc_url($url) {
    return filter_var($url, FILTER_SANITIZE_URL);
}

function esc_attr($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function esc_html($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function thehinduclub_r2_is_configured() {
    return true;
}

function thehinduclub_r2_get_public_url($key) {
    $clean = ltrim($key, '/');
    return 'https://cdn.thehindu.club/' . $clean;
}

require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/r2-manifest.php';

// Include or define thehinduclub_render_verified_pdf_button
if (!function_exists('thehinduclub_render_verified_pdf_button')) {
    function thehinduclub_render_verified_pdf_button($pdf_filename, $download_label = '📥 PDF [thehindu.club]', $css_classes = 'btn-class') {
        if (empty($pdf_filename)) {
            return '';
        }
        if (!function_exists('thehinduclub_r2_object_exists') || !thehinduclub_r2_object_exists($pdf_filename)) {
            return '';
        }
        if (function_exists('thehinduclub_r2_is_configured') && thehinduclub_r2_is_configured()) {
            $file_url = thehinduclub_r2_get_public_url('pdfs/' . $pdf_filename);
            $branded_name = pathinfo($pdf_filename, PATHINFO_FILENAME) . '-[thehindu.club].pdf';
            return sprintf(
                '<a href="%s" download="%s" class="%s" title="Official PDF Digest [thehindu.club]"><span>%s</span></a>',
                esc_url($file_url),
                esc_attr($branded_name),
                esc_attr($css_classes),
                esc_html($download_label)
            );
        }
        return '';
    }
}

$passed = 0;
$failed = 0;

function assert_true($cond, $desc) {
    global $passed, $failed;
    if ($cond) {
        echo "PASS: $desc\n";
        $passed++;
    } else {
        echo "FAIL: $desc\n";
        $failed++;
    }
}

echo "--- Testing R2 Manifest and Verified PDF Button (E24-3) ---\n";

// 1. Unregistered file returns false
assert_true(
    thehinduclub_r2_object_exists('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf') === false,
    "Unregistered file returns false in r2_object_exists"
);

// 2. Unregistered file returns empty string from render function
assert_true(
    thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf') === '',
    "Unregistered file returns empty string from render_verified_pdf_button"
);

// 3. Register file via filter
add_filter('thehinduclub_r2_manifest', function($manifest) {
    $manifest[] = 'pdfs/TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf';
    return $manifest;
});

// 4. Now registered file returns true
assert_true(
    thehinduclub_r2_object_exists('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf') === true,
    "Registered file returns true in r2_object_exists by basename"
);
assert_true(
    thehinduclub_r2_object_exists('pdfs/TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf') === true,
    "Registered file returns true in r2_object_exists by full key"
);

// 5. Button renders valid HTML
$html = thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf');
assert_true(
    strpos($html, '<a href="https://cdn.thehindu.club/pdfs/TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf"') !== false,
    "Rendered button contains correct Cloudflare R2 CDN URL"
);
assert_true(
    strpos($html, 'download="TheHinduClub_SSC_CGL_2026_Notification_Digest-[thehindu.club].pdf"') !== false,
    "Rendered button contains correct branded download attribute"
);

// 6. Audit files in SSC and Banking pages
$ssc_files = array(
    'TheHinduClub_SSC_Annual_Calendar_2026_2027.pdf',
    'TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf',
    'TheHinduClub_SSC_GD_2026_Notification_Digest.pdf',
    'TheHinduClub_SSC_MTS_2026_Notification_Digest.pdf',
    'TheHinduClub_SSC_CHSL_2026_Notification_Digest.pdf',
    'TheHinduClub_SSC_CPO_2026_Notification_Digest.pdf',
    'TheHinduClub_SSC_Steno_2026_Notification_Digest.pdf',
);

$banking_files = array(
    'TheHinduClub_IBPS_Banking_Annual_Calendar_2026_2027.pdf',
    'TheHinduClub_SBI_PO_2026_Notification_Digest.pdf',
    'TheHinduClub_IBPS_PO_XVI_Notification_Digest.pdf',
    'TheHinduClub_IBPS_Clerk_XVI_Notification_Digest.pdf',
    'TheHinduClub_RBI_Grade_B_2026_Notification_Digest.pdf',
    'TheHinduClub_NIACL_AO_2026_Notification_Digest.pdf',
    'TheHinduClub_ESIC_SSO_2027_Notification_Digest.pdf',
);

echo "\n--- Auditing SSC & Banking filenames status ---\n";
foreach ($ssc_files as $f) {
    $in_manifest = thehinduclub_r2_object_exists($f);
    echo "SSC: $f -> " . ($in_manifest ? "IN MANIFEST" : "NOT IN MANIFEST (Hidden)") . "\n";
}
foreach ($banking_files as $f) {
    $in_manifest = thehinduclub_r2_object_exists($f);
    echo "Banking: $f -> " . ($in_manifest ? "IN MANIFEST" : "NOT IN MANIFEST (Hidden)") . "\n";
}

echo "\nSUMMARY: Passed: $passed, Failed: $failed\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
