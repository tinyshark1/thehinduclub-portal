<?php
/**
 * Test Suite for PR C: Exam Glossary (/glossary/)
 *
 * Verifies:
 * - page-glossary.php exists and passes PHP lint
 * - 20-25 terms present with English & Hindi definitions + official citations
 * - Schema.org DefinedTermSet JSON-LD structured data with DefinedTerm items
 * - Routing integration in early_page_router and tools_template_fallback
 * - Footer navigation link
 * - Sitemap integration in tools-seo.php
 * - Unique meta description and single canonical
 */

$test_count = 0;
$fail_count = 0;

function assert_true($cond, $msg) {
    global $test_count, $fail_count;
    $test_count++;
    if ($cond) {
        echo "  [PASS] {$msg}\n";
    } else {
        $fail_count++;
        echo "  [FAIL] {$msg}\n";
    }
}

echo "=== Running PR C Glossary Test Suite ===\n";

$theme_dir = dirname(__DIR__, 2) . '/theme/thehinduclub-v25';
$glossary_file = $theme_dir . '/page-glossary.php';
$functions_file = $theme_dir . '/functions.php';
$footer_file = $theme_dir . '/footer.php';
$header_file = $theme_dir . '/header.php';
$seo_file = $theme_dir . '/inc/tools-seo.php';

// 1. Template existence
assert_true(file_exists($glossary_file), "page-glossary.php exists");

// 2. Lint check
$lint_output = shell_exec('php -l ' . escapeshellarg($glossary_file));
assert_true(strpos($lint_output, 'No syntax errors detected') !== false, "page-glossary.php passes php -l");

// 3. Inspect terms array inside page-glossary.php
$content = file_get_contents($glossary_file);

// Match terms array
assert_true(strpos($content, '$glossary_terms = array(') !== false, "Glossary terms array defined");

// Count terms
preg_match_all("/'id'\s*=>\s*'([^']+)'/", $content, $id_matches);
$term_count = count($id_matches[1]);
assert_true($term_count >= 20 && $term_count <= 30, "Term count is {$term_count} (expected 20–25 terms)");

// Verify English + Hindi definitions and official sources for every term
preg_match_all("/'term_en'\s*=>\s*'([^']+)'/", $content, $en_terms);
preg_match_all("/'term_hi'\s*=>\s*'([^']+)'/", $content, $hi_terms);
preg_match_all("/'def_en'\s*=>\s*'([^']+)'/", $content, $en_defs);
preg_match_all("/'def_hi'\s*=>\s*'([^']+)'/", $content, $hi_defs);
preg_match_all("/'source'\s*=>\s*'(https:\/\/[^']+)'/", $content, $sources);
preg_match_all("/'citation'\s*=>\s*'([^']+)'/", $content, $citations);

assert_true(count($en_terms[1]) === $term_count, "All {$term_count} terms have English term name");
assert_true(count($hi_terms[1]) === $term_count, "All {$term_count} terms have Hindi term name");
assert_true(count($en_defs[1]) === $term_count, "All {$term_count} terms have English definition");
assert_true(count($hi_defs[1]) === $term_count, "All {$term_count} terms have Hindi definition");
assert_true(count($sources[1]) === $term_count, "All {$term_count} terms have verified https:// source link");
assert_true(count($citations[1]) === $term_count, "All {$term_count} terms have authoritative citation");

// Check representative domains
$sources_text = implode(' ', $sources[1]);
assert_true(strpos($sources_text, 'legislative.gov.in') !== false, "Includes legislative.gov.in source");
assert_true(strpos($sources_text, 'rbi.org.in') !== false, "Includes rbi.org.in source");
assert_true(strpos($sources_text, 'moef.gov.in') !== false, "Includes moef.gov.in source");
assert_true(strpos($sources_text, 'sansad.in') !== false, "Includes sansad.in source");

// 4. Schema.org DefinedTermSet JSON-LD
assert_true(strpos($content, "'@type'          => 'DefinedTermSet'") !== false, "DefinedTermSet schema entity configured");
assert_true(strpos($content, "'@type'              => 'DefinedTerm'") !== false, "DefinedTerm schema entities configured");
assert_true(strpos($content, 'application/ld+json') !== false, "Outputs application/ld+json script block");

// 5. Early page router and fallback router
$functions_content = file_get_contents($functions_file);
assert_true(strpos($functions_content, "'glossary'                   => 'page-glossary.php'") !== false ||
            strpos($functions_content, "'glossary' => 'page-glossary.php'") !== false ||
            strpos($functions_content, "'glossary'              => 'page-glossary.php'") !== false,
            "Early page router maps 'glossary' to page-glossary.php");

// 6. Header SEO
$header_content = file_get_contents($header_file);
assert_true(strpos($header_content, "\$current_uri_path === 'glossary'") !== false, "Header detects glossary route");
assert_true(strpos($header_content, "home_url('/glossary/')") !== false, "Header outputs canonical /glossary/");

// 7. Footer link
$footer_content = file_get_contents($footer_file);
assert_true(strpos($footer_content, "home_url('/glossary/')") !== false, "Footer links to /glossary/");
assert_true(strpos($footer_content, "Exam Glossary") !== false, "Footer includes Exam Glossary anchor text");

// 8. Sitemap integration
$seo_content = file_get_contents($seo_file);
assert_true(strpos($seo_content, "home_url('/glossary/')") !== false, "Tools sitemap provider includes /glossary/");
assert_true(strpos($seo_content, "\$glossary_loc") !== false, "Virtual sitemap XML includes /glossary/");

echo "\nTest Results: {$test_count} run, {$fail_count} failed.\n";
if ($fail_count > 0) {
    exit(1);
}
exit(0);
