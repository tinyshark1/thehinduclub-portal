<?php
/**
 * Test Suite for Stenography Answer Key & Result Evaluation Engine (S2)
 *
 * Verifies:
 * 1. Exact match scores 100, 0 errors, qualified.
 * 2. 10% wrong words scores 90 with 10.0% error rate.
 * 3. Half mistake evaluation (spelling distance <= 2, punctuation/case = 0.5).
 * 4. Hindi Devanagari normalization: NFC vs NFD equivalence, ZWJ/ZWNJ stripping, purna viram equivalence.
 * 5. Exam cutoff rules (SSC Grade C 5%, SSC Grade D 7%).
 * 6. Guard test: ensures every dictation template includes the steno-result component.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/../../');
}

require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/exam-specs.php';
require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/steno-result.php';

$passed = 0;
$failed = 0;

function assert_true($cond, $msg) {
    global $passed, $failed;
    if ($cond) {
        echo "PASS: $msg\n";
        $passed++;
    } else {
        echo "FAIL: $msg\n";
        $failed++;
    }
}

echo "=== STENO RESULT ENGINE UNIT TESTS (S2) ===\n";

// Test 1: Exact Match Scoring
$passage100 = "The Constitution of India is the supreme law of the land. It lays down the framework defining fundamental political principles.";
$res1 = thehinduclub_evaluate_steno_transcription($passage100, $passage100, 'ssc_d', 'english', 'ur');
assert_true($res1['score_out_of_100'] === 100, "Exact match score is exactly 100");
assert_true($res1['total_penalty'] === 0.0, "Exact match penalty is 0.0");
assert_true($res1['error_percent'] === 0.0, "Exact match error percent is 0.0%");
assert_true($res1['is_qualified'] === true, "Exact match is qualified for SSC Grade D");

// Test 2: 10% Wrong Words Scoring
// 20 words original, 2 wrong words = 10% error -> Score 90
$orig20 = "one two three four five six seven eight nine ten eleven twelve thirteen fourteen fifteen sixteen seventeen eighteen nineteen twenty";
$stud20 = "one two WRONG1 four five six seven eight nine ten eleven twelve WRONG2 fourteen fifteen sixteen seventeen eighteen nineteen twenty";
$res2 = thehinduclub_evaluate_steno_transcription($orig20, $stud20, 'ssc_d', 'english', 'ur');
assert_true($res2['total_words'] === 20, "Total words count is 20");
assert_true($res2['full_mistakes'] === 2, "Full mistakes count is 2 (substitutions)");
assert_true($res2['total_penalty'] === 2.0, "Total penalty is 2.0");
assert_true($res2['error_percent'] === 10.0, "10% wrong words gives error percent of 10.0%");
assert_true($res2['score_out_of_100'] === 90, "10% wrong words gives score out of 100 = 90");
assert_true($res2['is_qualified'] === false, "10% error fails SSC Grade D (cutoff 7.0%)");

// Test 3: Half Mistakes (Minor spelling and punctuation differences)
$origHalf = "parliament government democracy nation";
$studHalf = "parliment governmnt Democracy nation."; // parliment (dist 1), governmnt (dist 1), Case diff, Punctuation diff
$resHalf = thehinduclub_evaluate_steno_transcription($origHalf, $studHalf, 'ssc_d', 'english', 'ur');
assert_true($resHalf['half_mistakes'] >= 2, "Spelling differences within edit distance <= 2 count as half mistakes");
assert_true($resHalf['score_out_of_100'] >= 50, "Half mistakes penalize only 0.5 each instead of full 1.0");

// Test 4: Hindi Devanagari NFC vs NFD Equivalence
// Using Devanagari with decomposed vs composed characters (e.g. k + virama + s vs ksha, or vowel signs)
$hindiRawNFC = "भारत का संविधान देश का सर्वोच्च विधान है। यह नागरिकों के मौलिक अधिकारों की रक्षा करता है।";
if (class_exists('Normalizer')) {
    $hindiRawNFD = Normalizer::normalize($hindiRawNFC, Normalizer::FORM_D);
} else {
    $hindiRawNFD = $hindiRawNFC;
}

$resHindiNFC = thehinduclub_evaluate_steno_transcription($hindiRawNFC, $hindiRawNFC, 'ssc_d', 'hindi', 'ur');
$resHindiNFD = thehinduclub_evaluate_steno_transcription($hindiRawNFC, $hindiRawNFD, 'ssc_d', 'hindi', 'ur');
assert_true($resHindiNFC['score_out_of_100'] === 100, "Hindi exact match scores 100");
assert_true($resHindiNFD['score_out_of_100'] === 100, "Hindi NFD input normalized to NFC scores exactly 100");
assert_true($resHindiNFC['score_out_of_100'] === $resHindiNFD['score_out_of_100'], "Hindi NFC vs NFD input gives identical score");

// Test 5: Hindi Zero-Width Character Stripping & Purna Viram Equivalence
$hindiWithZWJ = "भारत\xE2\x80\x8D का संविधान देश का सर्वोच्च विधान है।"; // With ZWJ
$hindiWithPeriod = "भारत का संविधान देश का सर्वोच्च विधान है."; // Period instead of purna viram
$resHindiPunct = thehinduclub_evaluate_steno_transcription($hindiWithZWJ, $hindiWithPeriod, 'ssc_d', 'hindi', 'ur');
assert_true($resHindiPunct['full_mistakes'] === 0, "Hindi ZWJ and period vs purna viram produces 0 full mistakes");
assert_true($resHindiPunct['score_out_of_100'] >= 95, "Punctuation equivalence preserves high accuracy score");

// Test 6: Exam Cutoff Limits
$cutoffC = thehinduclub_get_steno_error_limit('ssc_c', 'ur');
$cutoffD = thehinduclub_get_steno_error_limit('ssc_d', 'ur');
$cutoffCourt = thehinduclub_get_steno_error_limit('high_court', 'ur');
assert_true($cutoffC === 5.0, "SSC Grade C allowed error limit is 5.0%");
assert_true($cutoffD === 7.0, "SSC Grade D allowed error limit is 7.0%");
assert_true($cutoffCourt === 5.0, "High Court allowed error limit is 5.0%");

// Test 7: Guard Test — All Dictation Templates Include Result Component
$themeDir = __DIR__ . '/../../theme/thehinduclub-v25';
$files = glob($themeDir . '/*.php');
$checkedTemplates = 0;
foreach ($files as $f) {
    $src = file_get_contents($f);
    if (strpos($src, 'StenoPacingEngine') !== false || strpos($src, 'dictationConsole') !== false) {
        $checkedTemplates++;
        $hasResultCall = (strpos($src, 'steno-result') !== false || strpos($src, 'thehinduclub_render_steno_result_component') !== false);
        assert_true($hasResultCall, "Dictation template " . basename($f) . " includes the steno-result component");
    }
}
assert_true($checkedTemplates >= 1, "At least 1 dictation player template was verified by guard test");

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
