<?php
/**
 * The Hindu Club — Stenography Answer Key & Evaluation Result Component
 *
 * Mandatory post-dictation evaluation engine and answer key display module.
 * Provides word-by-word diffing, SSC-standard full/half mistake auditing,
 * Hindi Devanagari NFC normalisation, and accessible visual scorecards.
 *
 * @package TheHinduClub
 * @version 2.5.0
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('esc_html')) {
    function esc_html($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('esc_attr')) {
    function esc_attr($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('esc_url')) {
    function esc_url($s) { return filter_var($s, FILTER_SANITIZE_URL); }
}
if (!function_exists('home_url')) {
    function home_url($p = '') { return 'https://thehindu.club' . $p; }
}
if (!function_exists('get_template_directory_uri')) {
    function get_template_directory_uri() { return 'https://thehindu.club/wp-content/themes/thehinduclub-v25'; }
}


require_once __DIR__ . '/exam-specs.php';

/**
 * Normalise text for stenography comparison.
 * Handles Unicode NFC normalisation, zero-width stripping, and punctuation equivalence.
 *
 * @param string $text Raw text input
 * @param string $lang 'english' or 'hindi'
 * @return string Normalised clean string
 */
function thehinduclub_steno_normalize_text($text, $lang = 'english') {
    if (!is_string($text) || $text === '') {
        return '';
    }

    // 1. Unicode NFC normalisation
    if (class_exists('Normalizer')) {
        $normalized = Normalizer::normalize($text, Normalizer::FORM_C);
        if ($normalized !== false) {
            $text = $normalized;
        }
    }

    // 2. Strip zero-width characters (ZWJ, ZWNJ, BOM, soft hyphen)
    $text = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}\x{00AD}]/u', '', $text);

    // 3. For Hindi, treat purna viram (।) and period (.) as identical punctuation
    if (strtolower($lang) === 'hindi') {
        $text = str_replace(array('।', '॥'), '.', $text);
    }

    return trim($text);
}

/**
 * Split text into word tokens by whitespace.
 * Never uses str_word_count() as it breaks multi-byte Devanagari characters.
 *
 * @param string $text
 * @param string $lang
 * @return array List of word tokens
 */
function thehinduclub_steno_tokenize_words($text, $lang = 'english') {
    $norm = thehinduclub_steno_normalize_text($text, $lang);
    if ($norm === '') {
        return array();
    }
    $tokens = preg_split('/\s+/u', $norm, -1, PREG_SPLIT_NO_EMPTY);
    return is_array($tokens) ? $tokens : array();
}

/**
 * Clean edge punctuation from a word token for linguistic comparison.
 *
 * @param string $token
 * @return string
 */
function thehinduclub_steno_clean_word($token) {
    // Strip leading and trailing punctuation while preserving internal hyphens/apostrophes
    return preg_replace('/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/u', '', (string) $token);
}

/**
 * Server-side evaluation of stenography transcription against original passage.
 * Follows Staff Selection Commission (SSC) Stenographer Grade C & D guidelines:
 * - Full Mistakes (1.0): Omission, Substitution, Addition
 * - Half Mistakes (0.5): Spelling (minor edit distance <= 2), Capitalization, Punctuation
 *
 * Score out of 100 = round(100 * (1 - (full + 0.5 * half) / total_words)), min 0
 *
 * @param string $original Original passage text
 * @param string $transcription Student typed transcription
 * @param string $exam_key Exam ID or label (e.g. 'ssc_c', 'ssc_d', 'high_court')
 * @param string $lang 'english' or 'hindi'
 * @param string $category 'ur' or 'reserved'
 * @return array Evaluation metrics and alignment
 */
function thehinduclub_evaluate_steno_transcription($original, $transcription, $exam_key = 'ssc_d', $lang = 'english', $category = 'ur') {
    $orig_tokens = thehinduclub_steno_tokenize_words($original, $lang);
    $stud_tokens = thehinduclub_steno_tokenize_words($transcription, $lang);

    $m = count($orig_tokens);
    $n = count($stud_tokens);

    if ($m === 0) {
        return array(
            'total_words'      => 0,
            'full_mistakes'    => 0,
            'half_mistakes'    => 0,
            'total_penalty'    => 0.0,
            'error_percent'    => 0.0,
            'score_out_of_100' => 100,
            'is_qualified'     => true,
            'cutoff_percent'   => thehinduclub_get_steno_error_limit($exam_key, $category),
            'mistakes'         => array(),
            'alignment'        => array(),
        );
    }

    // Build Needleman-Wunsch Alignment Matrix
    $dp = array_fill(0, $m + 1, array_fill(0, $n + 1, 0));
    for ($i = 0; $i <= $m; $i++) {
        $dp[$i][0] = $i;
    }
    for ($j = 0; $j <= $n; $j++) {
        $dp[0][$j] = $j;
    }

    for ($i = 1; $i <= $m; $i++) {
        $o_clean = mb_strtolower(thehinduclub_steno_clean_word($orig_tokens[$i - 1]), 'UTF-8');
        for ($j = 1; $j <= $n; $j++) {
            $s_clean = mb_strtolower(thehinduclub_steno_clean_word($stud_tokens[$j - 1]), 'UTF-8');
            $cost = ($o_clean === $s_clean && $o_clean !== '') ? 0 : 1;
            $dp[$i][$j] = min(
                $dp[$i - 1][$j - 1] + $cost, // Match / Substitution
                $dp[$i - 1][$j] + 1,         // Omission
                $dp[$i][$j - 1] + 1          // Addition
            );
        }
    }

    // Backtrack to extract optimal alignment
    $i = $m;
    $j = $n;
    $collapsed = array();
    while ($i > 0 || $j > 0) {
        $o_clean = ($i > 0) ? mb_strtolower(thehinduclub_steno_clean_word($orig_tokens[$i - 1]), 'UTF-8') : '';
        $s_clean = ($j > 0) ? mb_strtolower(thehinduclub_steno_clean_word($stud_tokens[$j - 1]), 'UTF-8') : '';
        $cost = ($i > 0 && $j > 0 && $o_clean === $s_clean && $o_clean !== '') ? 0 : 1;

        if ($i > 0 && $j > 0 && $dp[$i][$j] === $dp[$i - 1][$j - 1] + $cost) {
            if ($cost === 0) {
                $collapsed[] = array('match', $orig_tokens[$i - 1], $stud_tokens[$j - 1]);
            } else {
                $collapsed[] = array('substitution', $orig_tokens[$i - 1], $stud_tokens[$j - 1]);
            }
            $i--;
            $j--;
        } elseif ($i > 0 && $dp[$i][$j] === $dp[$i - 1][$j] + 1) {
            $collapsed[] = array('omission', $orig_tokens[$i - 1], null);
            $i--;
        } else {
            $collapsed[] = array('addition', null, $stud_tokens[$j - 1]);
            $j--;
        }
    }
    $collapsed = array_reverse($collapsed);

    // Audit mistakes per SSC Guidelines
    $full_mistakes = 0;
    $half_mistakes = 0;
    $mistakes_list = array();
    $alignment = array();

    foreach ($collapsed as $op) {
        $type = $op[0];
        $orig_w = $op[1];
        $stud_w = $op[2];

        if ($type === 'match') {
            if ($orig_w === $stud_w) {
                $alignment[] = array('status' => 'correct', 'original' => $orig_w, 'student' => $stud_w);
            } else {
                // Same root word but punctuation or capitalization difference -> Half mistake
                $half_mistakes++;
                $alignment[] = array('status' => 'half_mistake', 'original' => $orig_w, 'student' => $stud_w, 'note' => 'Punctuation or Case difference');
                $mistakes_list[] = array(
                    'type'     => 'Half Mistake (Punctuation/Case)',
                    'penalty'  => 0.5,
                    'student'  => $stud_w,
                    'original' => $orig_w,
                );
            }
        } elseif ($type === 'substitution') {
            // Check if minor spelling error (edit distance <= 2 for words >= 4 chars)
            $clean_o = mb_strtolower(thehinduclub_steno_clean_word($orig_w), 'UTF-8');
            $clean_s = mb_strtolower(thehinduclub_steno_clean_word($stud_w), 'UTF-8');
            $dist = levenshtein($clean_o, $clean_s);

            if ($dist >= 0 && $dist <= 2 && mb_strlen($clean_o, 'UTF-8') >= 4) {
                // Classified as Spelling mistake (0.5 half mistake) per SSC rules
                $half_mistakes++;
                $alignment[] = array('status' => 'half_mistake', 'original' => $orig_w, 'student' => $stud_w, 'note' => 'Spelling error (edit dist ' . $dist . ')');
                $mistakes_list[] = array(
                    'type'     => 'Half Mistake (Spelling)',
                    'penalty'  => 0.5,
                    'student'  => $stud_w,
                    'original' => $orig_w,
                );
            } else {
                // Full substitution (1.0)
                $full_mistakes++;
                $alignment[] = array('status' => 'substitution', 'original' => $orig_w, 'student' => $stud_w);
                $mistakes_list[] = array(
                    'type'     => 'Full Mistake (Substitution)',
                    'penalty'  => 1.0,
                    'student'  => $stud_w,
                    'original' => $orig_w,
                );
            }
        } elseif ($type === 'omission') {
            $full_mistakes++;
            $alignment[] = array('status' => 'omission', 'original' => $orig_w, 'student' => null);
            $mistakes_list[] = array(
                'type'     => 'Full Mistake (Omission)',
                'penalty'  => 1.0,
                'student'  => '[Omitted]',
                'original' => $orig_w,
            );
        } elseif ($type === 'addition') {
            $full_mistakes++;
            $alignment[] = array('status' => 'addition', 'original' => null, 'student' => $stud_w);
            $mistakes_list[] = array(
                'type'     => 'Full Mistake (Addition)',
                'penalty'  => 1.0,
                'student'  => $stud_w,
                'original' => '[None]',
            );
        }
    }

    $total_penalty = $full_mistakes + (0.5 * $half_mistakes);
    $error_percent = ($m > 0) ? round(($total_penalty / $m) * 100, 2) : 0.0;
    $score_out_of_100 = ($m > 0) ? max(0, (int) round(100 * (1.0 - ($total_penalty / $m)))) : 0;

    $cutoff = thehinduclub_get_steno_error_limit($exam_key, $category);
    $is_qualified = ($error_percent <= $cutoff);

    return array(
        'total_words'      => $m,
        'student_words'    => $n,
        'full_mistakes'    => $full_mistakes,
        'half_mistakes'    => $half_mistakes,
        'total_penalty'    => $total_penalty,
        'error_percent'    => $error_percent,
        'score_out_of_100' => $score_out_of_100,
        'is_qualified'     => $is_qualified,
        'cutoff_percent'   => $cutoff,
        'mistakes'         => $mistakes_list,
        'alignment'        => $alignment,
    );
}

/**
 * Output the HTML template and client-side JavaScript engine for the Steno Answer Key.
 * Can be included in any template that executes stenography tests.
 */
function thehinduclub_render_steno_result_component() {
    $error_specs = thehinduclub_get_steno_error_limits();
    ?>
    <div id="stenoResultRoot" class="hidden mt-8 space-y-6 print:m-0 print:p-0">
      <!-- Top Scoreboard & Qualification Banner -->
      <div id="stenoScoreBanner" class="p-6 rounded-2xl border transition shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div>
            <div class="flex items-center gap-2 mb-1">
              <span id="stenoExamBadge" class="text-xs font-mono font-bold uppercase tracking-wider px-2.5 py-1 rounded-md bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300">
                SSC Stenographer Grade D
              </span>
              <span id="stenoSpeedBadge" class="text-xs font-mono font-bold px-2.5 py-1 rounded-md bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300">
                80 WPM
              </span>
            </div>
            <h2 id="stenoStatusHeading" class="text-2xl font-extrabold tracking-tight">
              <!-- Rendered Dynamically -->
            </h2>
            <p id="stenoStatusSub" class="text-sm mt-1 text-slate-600 dark:text-slate-400">
              <!-- Rendered Dynamically -->
            </p>
          </div>
          <div class="flex items-baseline gap-3 shrink-0">
            <div class="text-right">
              <div class="text-xs font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400">Score out of 100</div>
              <div id="stenoScoreNum" class="text-4xl sm:text-5xl font-black font-mono">--</div>
            </div>
          </div>
        </div>

        <!-- 4-Metric Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-6 pt-6 border-t border-slate-200 dark:border-night-border">
          <div class="p-3 rounded-xl bg-white dark:bg-night-850 border border-slate-100 dark:border-night-border/50 text-center">
            <div class="text-[11px] font-mono uppercase text-slate-500">Error Rate</div>
            <div id="stenoStatErrorRate" class="text-xl font-bold font-mono mt-0.5 text-slate-900 dark:text-white">0%</div>
            <div id="stenoStatCutoff" class="text-[10px] font-mono text-slate-500 mt-0.5">Cutoff: 7.0%</div>
          </div>
          <div class="p-3 rounded-xl bg-white dark:bg-night-850 border border-slate-100 dark:border-night-border/50 text-center">
            <div class="text-[11px] font-mono uppercase text-slate-500">Full Mistakes</div>
            <div id="stenoStatFull" class="text-xl font-bold font-mono mt-0.5 text-rose-600 dark:text-rose-400">0</div>
            <div class="text-[10px] font-mono text-slate-500 mt-0.5">Omit/Sub/Add</div>
          </div>
          <div class="p-3 rounded-xl bg-white dark:bg-night-850 border border-slate-100 dark:border-night-border/50 text-center">
            <div class="text-[11px] font-mono uppercase text-slate-500">Half Mistakes</div>
            <div id="stenoStatHalf" class="text-xl font-bold font-mono mt-0.5 text-purple-600 dark:text-purple-400">0</div>
            <div class="text-[10px] font-mono text-slate-500 mt-0.5">Spell/Case/Punct</div>
          </div>
          <div class="p-3 rounded-xl bg-white dark:bg-night-850 border border-slate-100 dark:border-night-border/50 text-center">
            <div class="text-[11px] font-mono uppercase text-slate-500">Word Count</div>
            <div id="stenoStatWords" class="text-xl font-bold font-mono mt-0.5 text-slate-900 dark:text-white">0 / 0</div>
            <div class="text-[10px] font-mono text-slate-500 mt-0.5">Typed / Dictated</div>
          </div>
        </div>
      </div>

      <!-- Action Buttons Bar -->
      <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border print:hidden">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="window.StenoResultEngine.restartTest()" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold font-mono bg-white dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 text-slate-800 dark:text-slate-100 rounded-lg border border-slate-200 dark:border-night-border transition shadow-sm">
            <span>🔄</span> Try Again
          </button>
          <button type="button" onclick="window.StenoResultEngine.nextPassage()" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold font-mono bg-kesar-500 hover:bg-kesar-600 text-white rounded-lg transition shadow-sm">
            <span>⏭️</span> Next Passage
          </button>
          <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold font-mono bg-white dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 text-slate-800 dark:text-slate-100 rounded-lg border border-slate-200 dark:border-night-border transition shadow-sm">
            <span>🖨️</span> Download / Print Result (PDF)
          </button>
        </div>
        <div>
          <a id="stenoUploadNotebookBtn" href="<?php echo esc_url(home_url('/steno-upload/')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold font-mono bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition shadow-sm">
            <span>📤</span> Upload Shorthand Notebook for Review &rarr;
          </a>
        </div>
      </div>

      <!-- Word-by-Word Diff Viewer with Accessible Legend -->
      <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border overflow-hidden shadow-sm">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-night-border/80 flex flex-col md:flex-row md:items-center justify-between gap-3">
          <div>
            <h3 class="font-bold text-base sm:text-lg flex items-center gap-2 text-slate-900 dark:text-white">
              <span>🔍</span> Word-by-Word Comparison & Answer Key
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              Every word in your transcription audited against the authentic examination dictation passage.
            </p>
          </div>

          <!-- Accessible Legend (Symbols + Labels + Color) -->
          <div class="flex flex-wrap items-center gap-2 text-[11px] font-mono">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50">
              <span aria-hidden="true">✓</span> Correct
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800/50 line-through">
              <span aria-hidden="true">✗</span> Omission [-1.0]
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50">
              <span aria-hidden="true">⇄</span> Substitution [-1.0]
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800/50 underline decoration-dashed">
              <span aria-hidden="true">+</span> Addition [-1.0]
            </span>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border border-purple-200 dark:border-purple-800/50">
              <span aria-hidden="true">½</span> Half Mistake [-0.5]
            </span>
          </div>
        </div>

        <!-- Rendered Diff Flow -->
        <div id="stenoDiffContainer" class="p-5 sm:p-6 text-base sm:text-lg leading-relaxed font-sans max-h-96 overflow-y-auto bg-slate-50/40 dark:bg-night-950/30">
          <!-- Populated by JS -->
        </div>
      </div>

      <!-- 2-Column Side-by-Side Reference -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Original Passage -->
        <div class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-4">
          <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-night-border/80">
            <h4 class="font-bold text-sm text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
              <span>📖</span> Full Dictation Answer Key (Original)
            </h4>
            <span id="stenoOriginalCount" class="text-xs font-mono text-slate-500">0 words</span>
          </div>
          <div id="stenoOriginalFullText" class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-sans max-h-60 overflow-y-auto">
            <!-- Full original text -->
          </div>
        </div>

        <!-- Student's Typed Text -->
        <div class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-4">
          <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100 dark:border-night-border/80">
            <h4 class="font-bold text-sm text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
              <span>✍️</span> Your Submitted Transcription
            </h4>
            <span id="stenoStudentCount" class="text-xs font-mono text-slate-500">0 words</span>
          </div>
          <div id="stenoStudentFullText" class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-sans max-h-60 overflow-y-auto whitespace-pre-wrap">
            <!-- Student raw transcription -->
          </div>
        </div>
      </div>

      <!-- Actionable "Mistakes to Fix" List -->
      <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border overflow-hidden shadow-sm">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-night-border/80">
          <h3 class="font-bold text-base text-slate-900 dark:text-white flex items-center gap-2">
            <span>📝</span> Mistakes to Fix (Itemised Audit)
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            Targeted list of all errors for shorthand speed drill and outline correction.
          </p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs font-mono border-collapse">
            <thead>
              <tr class="bg-slate-50 dark:bg-night-800 text-slate-600 dark:text-slate-300 border-b border-slate-200 dark:border-night-border">
                <th class="p-3 w-12 text-center">#</th>
                <th class="p-3">Your Word (Transcribed)</th>
                <th class="p-3">Correct Word (Original)</th>
                <th class="p-3">Error Classification</th>
                <th class="p-3 text-right">Penalty</th>
              </tr>
            </thead>
            <tbody id="stenoMistakesTableBody" class="divide-y divide-slate-100 dark:divide-night-border/60">
              <!-- Populated by JS -->
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Embedded Print Stylesheet for Result Screen -->
    <style>
      @media print {
        body { background: #fff !important; color: #000 !important; }
        header, footer, nav, #stenoHeader, #stenoControls, #stenoTranscriptionStage, .print\\:hidden { display: none !important; }
        #stenoResultRoot { display: block !important; margin: 0 !important; padding: 0 !important; }
        .max-h-96, .max-h-60 { max-height: none !important; overflow: visible !important; }
      }
    </style>

    <!-- Client-side StenoResultEngine JS Module -->
    <script>
      (function() {
        const EXAM_SPECS = <?php echo json_encode($error_specs); ?>;

        function normalizeText(text, lang) {
          if (!text) return "";
          // 1. NFC normalise
          let s = text.normalize ? text.normalize("NFC") : text;
          // 2. Strip zero-width chars (ZWJ, ZWNJ, BOM, soft hyphen)
          s = s.replace(/[\u200B-\u200D\uFEFF\u00AD]/g, '');
          // 3. For Hindi, treat purna viram and period equivalently
          if (lang && lang.toLowerCase() === 'hindi') {
            s = s.replace(/[।॥]/g, '.');
          }
          return s.trim();
        }

        function tokenize(text, lang) {
          const norm = normalizeText(text, lang);
          if (!norm) return [];
          return norm.split(/\s+/).filter(Boolean);
        }

        function cleanWord(token) {
          return (token || '').replace(/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/gu, '');
        }

        function levenshtein(a, b) {
          const an = a ? a.length : 0;
          const bn = b ? b.length : 0;
          if (an === 0) return bn;
          if (bn === 0) return an;
          const matrix = [];
          for (let i = 0; i <= bn; i++) matrix[i] = [i];
          for (let j = 0; j <= an; j++) matrix[0][j] = j;
          for (let i = 1; i <= bn; i++) {
            for (let j = 1; j <= an; j++) {
              if (b.charAt(i - 1) === a.charAt(j - 1)) {
                matrix[i][j] = matrix[i - 1][j - 1];
              } else {
                matrix[i][j] = Math.min(
                  matrix[i - 1][j - 1] + 1, // substitution
                  Math.min(matrix[i][j - 1] + 1, matrix[i - 1][j] + 1) // insertion, deletion
                );
              }
            }
          }
          return matrix[bn][an];
        }

        function evaluate(original, transcription, optionsOrLang, optExamKey, optCategory) {
          let lang = 'english';
          let examKey = 'ssc_d';
          let category = 'ur';

          if (typeof optionsOrLang === 'object' && optionsOrLang !== null) {
            lang = optionsOrLang.lang || 'english';
            examKey = optionsOrLang.examKey || 'ssc_d';
            category = optionsOrLang.category || 'ur';
          } else {
            lang = optionsOrLang || 'english';
            examKey = optExamKey || 'ssc_d';
            category = optCategory || 'ur';
          }
          const origTokens = tokenize(original, lang);
          const studTokens = tokenize(transcription, lang);
          const m = origTokens.length;
          const n = studTokens.length;

          // Default exam limits
          let examRule = EXAM_SPECS[examKey] || EXAM_SPECS['ssc_d'];
          let cutoff = (category === 'reserved') ? examRule.reserved_max_error_percent : examRule.ur_max_error_percent;

          if (m === 0) {
            return {
              totalWords: 0, studentWords: 0, fullMistakes: 0, halfMistakes: 0,
              totalPenalty: 0, errorPercent: 0, score: 100, isQualified: true,
              cutoff: cutoff, mistakes: [], alignment: []
            };
          }

          // LCS DP Table
          const dp = Array.from({ length: m + 1 }, () => new Uint16Array(n + 1));
          for (let i = 0; i < m; i++) {
            const oClean = cleanWord(origTokens[i]).toLowerCase();
            for (let j = 0; j < n; j++) {
              const sClean = cleanWord(studTokens[j]).toLowerCase();
              if (oClean === sClean && oClean !== '') {
                dp[i + 1][j + 1] = dp[i][j] + 1;
              } else {
                dp[i + 1][j + 1] = Math.max(dp[i + 1][j], dp[i][j + 1]);
              }
            }
          }

          // Backtrack
          let i = m, j = n;
          const rawOps = [];
          while (i > 0 || j > 0) {
            const oClean = i > 0 ? cleanWord(origTokens[i - 1]).toLowerCase() : '';
            const sClean = j > 0 ? cleanWord(studTokens[j - 1]).toLowerCase() : '';

            if (i > 0 && j > 0 && oClean === sClean && oClean !== '') {
              rawOps.push({ type: 'match', orig: origTokens[i - 1], stud: studTokens[j - 1] });
              i--; j--;
            } else if (j > 0 && (i === 0 || dp[i][j - 1] >= dp[i - 1][j])) {
              rawOps.push({ type: 'addition', orig: null, stud: studTokens[j - 1] });
              j--;
            } else if (i > 0 && (j === 0 || dp[i][j - 1] < dp[i - 1][j])) {
              rawOps.push({ type: 'omission', orig: origTokens[i - 1], stud: null });
              i--;
            }
          }
          rawOps.reverse();

          // Collapse adjacent omission + addition into substitution
          const collapsed = [];
          let idx = 0;
          while (idx < rawOps.length) {
            const op = rawOps[idx];
            if (op.type === 'omission' && idx + 1 < rawOps.length && rawOps[idx + 1].type === 'addition') {
              collapsed.push({ type: 'substitution', orig: op.orig, stud: rawOps[idx + 1].stud });
              idx += 2;
            } else if (op.type === 'addition' && idx + 1 < rawOps.length && rawOps[idx + 1].type === 'omission') {
              collapsed.push({ type: 'substitution', orig: rawOps[idx + 1].orig, stud: op.stud });
              idx += 2;
            } else {
              collapsed.push(op);
              idx++;
            }
          }

          let fullMistakes = 0;
          let halfMistakes = 0;
          const mistakes = [];
          const alignment = [];

          collapsed.forEach(op => {
            if (op.type === 'match') {
              if (op.orig === op.stud) {
                alignment.push({ status: 'correct', orig: op.orig, stud: op.stud });
              } else {
                halfMistakes++;
                alignment.push({ status: 'half_mistake', orig: op.orig, stud: op.stud, note: 'Case/Punctuation' });
                mistakes.push({
                  type: 'Half Mistake (Punctuation/Case)',
                  penalty: 0.5,
                  student: op.stud,
                  original: op.orig
                });
              }
            } else if (op.type === 'substitution') {
              const co = cleanWord(op.orig).toLowerCase();
              const cs = cleanWord(op.stud).toLowerCase();
              const dist = levenshtein(co, cs);
              if (dist <= 2 && co.length >= 4) {
                halfMistakes++;
                alignment.push({ status: 'half_mistake', orig: op.orig, stud: op.stud, note: 'Spelling error' });
                mistakes.push({
                  type: 'Half Mistake (Spelling)',
                  penalty: 0.5,
                  student: op.stud,
                  original: op.orig
                });
              } else {
                fullMistakes++;
                alignment.push({ status: 'substitution', orig: op.orig, stud: op.stud });
                mistakes.push({
                  type: 'Full Mistake (Substitution)',
                  penalty: 1.0,
                  student: op.stud,
                  original: op.orig
                });
              }
            } else if (op.type === 'omission') {
              fullMistakes++;
              alignment.push({ status: 'omission', orig: op.orig, stud: null });
              mistakes.push({
                type: 'Full Mistake (Omission)',
                penalty: 1.0,
                student: '[Omitted]',
                original: op.orig
              });
            } else if (op.type === 'addition') {
              fullMistakes++;
              alignment.push({ status: 'addition', orig: null, stud: op.stud });
              mistakes.push({
                type: 'Full Mistake (Addition)',
                penalty: 1.0,
                student: op.stud,
                original: '[None]'
              });
            }
          });

          const totalPenalty = fullMistakes + (0.5 * halfMistakes);
          const errorPercent = m > 0 ? parseFloat(((totalPenalty / m) * 100).toFixed(2)) : 0;
          const score = m > 0 ? Math.max(0, Math.round(100 * (1.0 - (totalPenalty / m)))) : 0;
          const isQualified = errorPercent <= cutoff;

          return {
            totalWords: m,
            studentWords: n,
            fullMistakes: fullMistakes,
            halfMistakes: halfMistakes,
            totalPenalty: totalPenalty,
            errorPercent: errorPercent,
            score: score,
            isQualified: isQualified,
            cutoff: cutoff,
            mistakes: mistakes,
            alignment: alignment
          };
        }

        function renderResult(resultOrOrig, metaOrStud, optionalMeta) {
          let result, meta;
          if (typeof resultOrOrig === 'string') {
            meta = optionalMeta || {};
            meta.originalText = resultOrOrig;
            meta.studentText = metaOrStud || '';
            result = evaluate(resultOrOrig, metaOrStud || '', meta);
          } else {
            result = resultOrOrig;
            meta = metaOrStud || {};
          }
          const root = document.getElementById('stenoResultRoot');
          if (!root) return;
          root.classList.remove('hidden');

          // Exam and speed labels
          const examBadge = document.getElementById('stenoExamBadge');
          if (examBadge) examBadge.textContent = meta.examTitle || 'Stenography Skill Test';

          const speedBadge = document.getElementById('stenoSpeedBadge');
          if (speedBadge) speedBadge.textContent = (meta.speedWpm || 80) + ' WPM';

          // Score & Qualifying Status Banner
          const banner = document.getElementById('stenoScoreBanner');
          const heading = document.getElementById('stenoStatusHeading');
          const sub = document.getElementById('stenoStatusSub');
          const scoreNum = document.getElementById('stenoScoreNum');

          if (scoreNum) scoreNum.textContent = result.score;

          if (result.isQualified) {
            banner.className = 'p-6 rounded-2xl border transition shadow-sm bg-emerald-50/70 dark:bg-emerald-950/20 border-emerald-300 dark:border-emerald-800 text-emerald-950 dark:text-emerald-100';
            heading.textContent = '🎉 QUALIFIED — SKILL TEST CLEARED';
            heading.className = 'text-2xl font-extrabold tracking-tight text-emerald-800 dark:text-emerald-300';
            sub.textContent = `Your error rate of ${result.errorPercent}% is within the official permissible cutoff of ${result.cutoff}%. Outstanding transcription accuracy!`;
          } else {
            banner.className = 'p-6 rounded-2xl border transition shadow-sm bg-rose-50/70 dark:bg-rose-950/20 border-rose-300 dark:border-rose-800 text-rose-950 dark:text-rose-100';
            heading.textContent = '⚠️ NOT QUALIFIED — CUTOFF MISSED';
            heading.className = 'text-2xl font-extrabold tracking-tight text-rose-800 dark:text-rose-300';
            sub.textContent = `Your error rate of ${result.errorPercent}% exceeds the maximum permissible limit of ${result.cutoff}%. Review your outline omissions and spelling below.`;
          }

          // 4-Card Stats
          const statErrorRate = document.getElementById('stenoStatErrorRate');
          if (statErrorRate) statErrorRate.textContent = result.errorPercent + '%';

          const statCutoff = document.getElementById('stenoStatCutoff');
          if (statCutoff) statCutoff.textContent = 'Cutoff: ' + result.cutoff + '%';

          const statFull = document.getElementById('stenoStatFull');
          if (statFull) statFull.textContent = result.fullMistakes;

          const statHalf = document.getElementById('stenoStatHalf');
          if (statHalf) statHalf.textContent = result.halfMistakes;

          const statWords = document.getElementById('stenoStatWords');
          if (statWords) statWords.textContent = `${result.studentWords} / ${result.totalWords}`;

          // Word-by-word diff output
          const diffContainer = document.getElementById('stenoDiffContainer');
          if (diffContainer) {
            let diffHtml = '';
            result.alignment.forEach(item => {
              if (item.status === 'correct') {
                diffHtml += `<span class="inline-block px-1 py-0.5 m-0.5 rounded text-emerald-700 dark:text-emerald-300 font-medium" title="Correct: ${escapeHtml(item.orig)}">${escapeHtml(item.stud)}</span> `;
              } else if (item.status === 'omission') {
                diffHtml += `<span class="inline-flex items-center gap-0.5 px-1 py-0.5 m-0.5 rounded bg-rose-100 dark:bg-rose-950/70 text-rose-700 dark:text-rose-300 line-through border border-rose-300 dark:border-rose-800/60 font-semibold" title="Omitted word: ${escapeHtml(item.orig)}"><span class="text-[10px] font-mono no-underline uppercase" aria-hidden="true">[OMIT]</span>${escapeHtml(item.orig)}</span> `;
              } else if (item.status === 'substitution') {
                diffHtml += `<span class="inline-flex items-center gap-0.5 px-1 py-0.5 m-0.5 rounded bg-amber-100 dark:bg-amber-950/70 text-amber-900 dark:text-amber-200 border border-amber-300 dark:border-amber-800/60 font-semibold" title="Substituted: expected '${escapeHtml(item.orig)}', typed '${escapeHtml(item.stud)}'"><span class="text-[10px] font-mono uppercase" aria-hidden="true">[SUB]</span>${escapeHtml(item.stud)} <span class="text-[11px] font-mono text-slate-500 font-normal">(${escapeHtml(item.orig)})</span></span> `;
              } else if (item.status === 'addition') {
                diffHtml += `<span class="inline-flex items-center gap-0.5 px-1 py-0.5 m-0.5 rounded bg-blue-100 dark:bg-blue-950/70 text-blue-800 dark:text-blue-200 border border-blue-300 dark:border-blue-800/60 font-semibold underline decoration-dashed" title="Extra word added: ${escapeHtml(item.stud)}"><span class="text-[10px] font-mono uppercase no-underline" aria-hidden="true">[EXTRA]</span>${escapeHtml(item.stud)}</span> `;
              } else if (item.status === 'half_mistake') {
                diffHtml += `<span class="inline-flex items-center gap-0.5 px-1 py-0.5 m-0.5 rounded bg-purple-100 dark:bg-purple-950/70 text-purple-900 dark:text-purple-200 border border-purple-300 dark:border-purple-800/60 font-semibold" title="Half Mistake: expected '${escapeHtml(item.orig)}', typed '${escapeHtml(item.stud)}'"><span class="text-[10px] font-mono uppercase" aria-hidden="true">[HALF]</span>${escapeHtml(item.stud)} <span class="text-[11px] font-mono text-slate-500 font-normal">(${escapeHtml(item.orig)})</span></span> `;
              }
            });
            diffContainer.innerHTML = diffHtml;
          }

          // Full reference passages
          const origFull = document.getElementById('stenoOriginalFullText');
          if (origFull) origFull.textContent = meta.originalText || '';

          const origCount = document.getElementById('stenoOriginalCount');
          if (origCount) origCount.textContent = `${result.totalWords} words`;

          const studFull = document.getElementById('stenoStudentFullText');
          if (studFull) studFull.textContent = meta.studentText || '';

          const studCount = document.getElementById('stenoStudentCount');
          if (studCount) studCount.textContent = `${result.studentWords} words`;

          // Mistakes table
          const tbody = document.getElementById('stenoMistakesTableBody');
          if (tbody) {
            if (result.mistakes.length === 0) {
              tbody.innerHTML = '<tr><td colspan="5" class="p-6 text-center text-emerald-600 font-bold">✨ Flawless transcription! Zero mistakes recorded.</td></tr>';
            } else {
              let rows = '';
              result.mistakes.forEach((m, idx) => {
                const penaltyBadge = m.penalty === 1.0 
                  ? '<span class="px-1.5 py-0.5 rounded bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300 font-bold">-1.0 (Full)</span>'
                  : '<span class="px-1.5 py-0.5 rounded bg-purple-100 text-purple-700 dark:bg-purple-950 dark:text-purple-300 font-bold">-0.5 (Half)</span>';
                rows += `
                  <tr class="hover:bg-slate-50 dark:hover:bg-night-850">
                    <td class="p-3 text-center text-slate-400">${idx + 1}</td>
                    <td class="p-3 font-semibold text-rose-600 dark:text-rose-400">${escapeHtml(m.student)}</td>
                    <td class="p-3 font-semibold text-emerald-600 dark:text-emerald-400">${escapeHtml(m.original)}</td>
                    <td class="p-3 text-slate-600 dark:text-slate-300">${escapeHtml(m.type)}</td>
                    <td class="p-3 text-right">${penaltyBadge}</td>
                  </tr>
                `;
              });
              tbody.innerHTML = rows;
            }
          }

          // Update upload notebook link with passage and result details
          const uploadBtn = document.getElementById('stenoUploadNotebookBtn');
          if (uploadBtn) {
            const originBase = (window.location && window.location.origin && window.location.origin !== 'null') ? window.location.origin : 'https://thehindu.club';
            const uploadUrl = new URL(uploadBtn.getAttribute('href'), originBase);
            uploadUrl.searchParams.set('passage_id', meta.passageId || '1');
            uploadUrl.searchParams.set('score', result.score);
            uploadUrl.searchParams.set('errors', result.totalPenalty);
            uploadUrl.searchParams.set('from', 'result');
            uploadBtn.setAttribute('href', uploadUrl.toString());
          }

          // Smooth scroll to results
          root.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function escapeHtml(str) {
          if (!str) return '';
          return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
        }

        // Export engine globally
        window.StenoResultEngine = {
          normalizeText: normalizeText,
          tokenize: tokenize,
          cleanWord: cleanWord,
          levenshtein: levenshtein,
          evaluate: evaluate,
          renderResult: renderResult,
          restartTest: function() {
            if (typeof window.stenoRestartTest === 'function') {
              window.stenoRestartTest();
            } else {
              window.location.reload();
            }
          },
          nextPassage: function() {
            if (typeof window.stenoNextPassage === 'function') {
              window.stenoNextPassage();
            } else {
              window.location.reload();
            }
          }
        };
      })();
    </script>
    <?php
}

