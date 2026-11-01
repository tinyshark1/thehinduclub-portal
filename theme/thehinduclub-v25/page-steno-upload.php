<?php
/**
 * Template Name: Steno Upload
 *
 * Route: /steno-upload/ and /steno-upload/result/<token>/
 * Capabilities:
 * - Upload handwritten shorthand notebook photos/PDFs (max 3 files, 5 MB each)
 * - Server-side EXIF/GPS stripping, rate limiting (5/day/IP), honeypot anti-spam
 * - Private token-based result screen with noindex headers
 * - Under-review status indicator and evaluated scorecard
 *
 * @package TheHinduClub
 * @version 2.5.0
 */

// Check if token request
$token = (function_exists('get_query_var') ? get_query_var('steno_token') : '') ?: sanitize_text_field($_GET['token'] ?? '');
$submission = null;
if (!empty($token)) {
    $submission = thehinduclub_get_steno_submission_by_token($token);
}

// Security: If on a token result page, enforce strict noindex
if ($token) {
    header('X-Robots-Tag: noindex, nofollow', true);
}

// Handle POST Form Submission
$upload_error = '';
$upload_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'thehinduclub_upload_shorthand') {
    $meta = array(
        'name'          => sanitize_text_field($_POST['candidate_name'] ?? ''),
        'passage_id'    => (int)($_POST['passage_id'] ?? 0),
        'transcription' => sanitize_textarea_field($_POST['transcription'] ?? ''),
    );

    $res = thehinduclub_handle_steno_upload($_FILES['steno_files'] ?? array(), $meta);
    if ($res['success']) {
        wp_safe_redirect($res['redirect_url']);
        exit;
    } else {
        $upload_error = $res['error'] ?? 'An error occurred during upload. Please try again.';
    }
}

get_header();

// Fetch passages for selector
$passages = thehinduclub_get_all_steno_passages();
$pre_selected_passage_id = (int)($_GET['passage_id'] ?? 0);
$pre_filled_transcription = sanitize_textarea_field($_GET['transcription'] ?? ($_GET['student_text'] ?? ''));
?>

<!-- Header Breadcrumb Banner -->
<header class="bg-gradient-to-r from-slate-900 via-night-900 to-slate-900 border-b border-slate-800 text-white py-10 px-4 sm:px-6">
  <div class="max-w-4xl mx-auto space-y-3">
    <div class="flex items-center gap-2 text-xs font-mono text-emerald-400 font-bold uppercase tracking-wide">
      <a href="<?php echo esc_url(home_url('/tools/dictation-practice/')); ?>" class="hover:underline flex items-center gap-1">
        <span>&larr;</span> <span>Dictation Simulator</span>
      </a>
      <span>/</span>
      <span>Handwritten Shorthand Evaluation</span>
    </div>
    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-white tracking-tight">
      <?php echo $submission ? 'Shorthand Notebook Evaluation Report' : 'Upload Handwritten Shorthand Notebook'; ?>
    </h1>
    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
      <?php if ($submission): ?>
        Private evaluation record for token <code class="font-mono text-emerald-400"><?php echo esc_html($token); ?></code>. Strictly confidential.
      <?php else: ?>
        Upload clear photos or scans of your shorthand outlines from your practice session. Evaluators verify stroke proportions, vowel placements, and outline accuracy.
      <?php endif; ?>
    </p>
  </div>
</header>

<main class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
  <?php if ($submission): 
    // --- PRIVATE TOKEN RESULT VIEW ---
    $post_id    = $submission->ID;
    $status     = get_post_meta($post_id, '_steno_sub_status', true) ?: 'pending_review';
    $candidate  = get_post_meta($post_id, '_steno_sub_candidate', true) ?: 'Anonymous Aspirant';
    $passage_id = get_post_meta($post_id, '_steno_sub_passage_id', true);
    $score      = get_post_meta($post_id, '_steno_sub_review_score', true);
    $reviewer   = get_post_meta($post_id, '_steno_sub_reviewer', true) ?: 'Evaluation Team';
    $mistakes   = get_post_meta($post_id, '_steno_sub_review_mistakes', true) ?: array();
    $transcript = get_post_meta($post_id, '_steno_sub_transcription', true);
    $date       = get_post_meta($post_id, '_steno_sub_submitted_at', true);
  ?>
    <section class="space-y-6">
      
      <!-- Status Card -->
      <?php if ($status === 'reviewed'): ?>
        <div class="p-6 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-300 dark:border-emerald-800 text-emerald-950 dark:text-emerald-100 shadow-sm space-y-4">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold bg-emerald-600 text-white">
              <span>✅</span> <span>EVALUATION COMPLETE</span>
            </span>
            <span class="text-xs font-mono text-emerald-700 dark:text-emerald-300">Reviewed by <?php echo esc_html($reviewer); ?></span>
          </div>

          <div class="flex items-baseline gap-3">
            <span class="text-5xl font-extrabold font-mono text-emerald-700 dark:text-emerald-400"><?php echo esc_html($score ?? 0); ?></span>
            <span class="text-lg text-slate-500 font-mono">/ 100 Overall Score</span>
          </div>
          <p class="text-xs leading-relaxed">
            Your shorthand outlines and typed transcription have been thoroughly audited by the evaluation committee. Detailed stroke corrections are listed below.
          </p>
        </div>
      <?php else: ?>
        <div class="p-6 rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-300 dark:border-amber-800 text-amber-950 dark:text-amber-100 shadow-sm space-y-3">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold bg-amber-600 text-white">
              <span>⏳</span> <span>UNDER REVIEW — COMING SOON</span>
            </span>
            <span class="text-xs font-mono text-amber-700 dark:text-amber-300">Submission #<?php echo esc_html(substr($token, 0, 8)); ?></span>
          </div>
          <h3 class="text-lg font-bold font-serif">Your Shorthand Outlines Have Been Received</h3>
          <p class="text-xs leading-relaxed text-amber-800 dark:text-amber-200">
            Our evaluators are reviewing your handwritten strokes against statutory Pitman and Hindi shorthand dictionaries. Bookmark this private link to check back for your full scorecard.
          </p>
          <div class="pt-2 text-[11px] font-mono text-amber-700 dark:text-amber-400">
            Private token: <code><?php echo esc_html($token); ?></code> • Submitted on <?php echo esc_html($date); ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Mistakes to Fix Table (If Reviewed) -->
      <?php if ($status === 'reviewed' && !empty($mistakes)): ?>
        <div class="p-6 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-4">
          <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white flex items-center gap-2">
            <span>🔍</span> <span>Specific Shorthand Mistakes to Fix</span>
          </h3>
          <div class="overflow-x-auto">
            <table class="w-full text-left text-xs font-mono border-collapse">
              <thead>
                <tr class="bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 border-b border-slate-200 dark:border-night-border">
                  <th class="p-3">#</th>
                  <th class="p-3 text-rose-600 dark:text-rose-400">Identified Error</th>
                  <th class="p-3 text-emerald-600 dark:text-emerald-400">Correct Outline / Rule</th>
                  <th class="p-3">Evaluator Notes</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-night-800">
                <?php foreach ($mistakes as $idx => $m): ?>
                  <tr>
                    <td class="p-3 text-slate-400"><?php echo $idx + 1; ?></td>
                    <td class="p-3 font-semibold text-rose-600 dark:text-rose-400"><?php echo esc_html($m['wrong'] ?? '-'); ?></td>
                    <td class="p-3 font-semibold text-emerald-600 dark:text-emerald-400"><?php echo esc_html($m['correct'] ?? '-'); ?></td>
                    <td class="p-3 text-slate-600 dark:text-slate-300"><?php echo esc_html($m['note'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>

      <!-- Candidate Submitted Details -->
      <div class="p-6 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-4 text-xs">
        <h3 class="text-sm font-bold font-serif text-slate-900 dark:text-white flex items-center gap-2">
          <span>📝</span> <span>Submission Metadata</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-mono">
          <div>
            <span class="text-slate-400 block">Candidate Name</span>
            <strong class="text-slate-800 dark:text-slate-200 text-sm"><?php echo esc_html($candidate); ?></strong>
          </div>
          <div>
            <span class="text-slate-400 block">Passage Reference</span>
            <strong class="text-slate-800 dark:text-slate-200 text-sm">Passage #<?php echo esc_html($passage_id); ?></strong>
          </div>
        </div>

        <?php if (!empty($transcript)): ?>
          <div class="space-y-1 pt-2">
            <span class="text-slate-400 font-mono block">Submitted Typed Transcription</span>
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border font-mono whitespace-pre-wrap max-h-48 overflow-y-auto">
              <?php echo esc_html($transcript); ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Action Links -->
        <div class="pt-4 flex items-center gap-3">
          <a href="<?php echo esc_url(home_url('/tools/dictation-practice/')); ?>" class="px-4 py-2 rounded-xl bg-officer-green text-white font-mono font-bold text-xs hover:bg-emerald-600 transition">
            Practice Another Dictation &rarr;
          </a>
          <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono font-bold text-xs hover:bg-slate-200 transition">
            Print / Save PDF
          </button>
        </div>
      </div>

    </section>

  <?php else: 
    // --- UPLOAD FORM VIEW ---
  ?>
    <section class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-6">
      
      <?php if (!empty($upload_error)): ?>
        <div class="p-4 rounded-xl bg-rose-50 dark:bg-rose-950/60 border border-rose-300 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs flex items-start gap-2">
          <span>⚠️</span>
          <p><?php echo esc_html($upload_error); ?></p>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="action" value="thehinduclub_upload_shorthand">
        <?php wp_nonce_field('thehinduclub_steno_upload', 'steno_upload_nonce'); ?>
        
        <!-- Honeypot Anti-Spam (Hidden from real users) -->
        <div style="display: none !important;">
          <label for="steno_hp_field">Leave this empty</label>
          <input type="text" name="steno_hp_field" id="steno_hp_field" tabindex="-1" autocomplete="off">
        </div>

        <!-- Candidate Name -->
        <div class="space-y-1.5">
          <label class="block text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300">
            Aspirant Name (Optional)
          </label>
          <input type="text" name="candidate_name" placeholder="e.g. Rahul Sharma" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-white dark:bg-night-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
          <p class="text-[11px] text-slate-400 font-mono">No login required. Used only to personalize your evaluation report.</p>
        </div>

        <!-- Passage Selection -->
        <div class="space-y-1.5">
          <label class="block text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300">
            Select Dictated Passage <span class="text-rose-500">*</span>
          </label>
          <select name="passage_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-white dark:bg-night-800 text-slate-900 dark:text-white text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
            <option value="">-- Choose Passage --</option>
            <?php foreach ($passages as $p): ?>
              <option value="<?php echo esc_attr($p['id']); ?>" <?php selected($p['id'], $pre_selected_passage_id); ?>>
                Passage #<?php echo esc_html($p['id']); ?> — <?php echo esc_html($p['title']); ?> (<?php echo esc_html(strtoupper($p['language'])); ?>, <?php echo esc_html($p['word_count']); ?> words)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Typed Transcription (Optional reference) -->
        <div class="space-y-1.5">
          <label class="block text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300">
            Your Typed Transcription (Optional)
          </label>
          <textarea name="transcription" rows="4" placeholder="Paste your transcribed text here to compare outlines directly with your typing..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-white dark:bg-night-800 text-slate-900 dark:text-white text-sm font-mono focus:ring-2 focus:ring-emerald-500 focus:outline-hidden"><?php echo esc_textarea($pre_filled_transcription); ?></textarea>
        </div>

        <!-- File Upload Dropzone -->
        <div class="space-y-1.5">
          <label class="block text-xs font-mono font-bold uppercase text-slate-700 dark:text-slate-300">
            Upload Shorthand Notebook Pages (Max 3 Files) <span class="text-rose-500">*</span>
          </label>
          <div class="border-2 border-dashed border-slate-300 dark:border-night-border hover:border-emerald-500 rounded-2xl p-6 text-center space-y-2 bg-slate-50/50 dark:bg-night-850/50 transition">
            <span class="text-3xl block">📸</span>
            <div class="text-xs text-slate-600 dark:text-slate-300 font-medium">
              <label for="steno_files" class="text-officer-green font-bold hover:underline cursor-pointer">
                Click to browse files
              </label>
              <span>or drag and drop notebook photos here</span>
            </div>
            <input type="file" name="steno_files[]" id="steno_files" multiple accept=".jpg,.jpeg,.png,.webp,.pdf" required class="hidden" onchange="updateSelectedFiles(this)">
            <p class="text-[11px] font-mono text-slate-400">Accepted: JPG, PNG, WebP, PDF • Max 5 MB each • Max 3 files</p>
            <div id="fileSelectionBadge" class="hidden text-xs font-mono text-emerald-600 dark:text-emerald-400 font-bold pt-2"></div>
          </div>
        </div>

        <!-- Privacy & Protection Notice -->
        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border text-xs text-slate-500 dark:text-slate-400 space-y-1 font-mono">
          <div class="flex items-center gap-1.5 font-bold text-slate-700 dark:text-slate-300">
            <span>🔒</span> <span>Privacy &amp; Data Safeguards:</span>
          </div>
          <p>
            1. All uploaded photos are stripped of EXIF and GPS geolocation metadata upon arrival.<br>
            2. Files are stored in an encrypted non-public directory blocked from search engine crawlers (`noindex`).<br>
            3. All submissions and images are automatically and permanently purged after 30 days.
          </p>
        </div>

        <!-- Submit Button -->
        <div>
          <button type="submit" class="w-full bg-officer-green hover:bg-emerald-600 text-white font-bold font-mono text-sm py-3.5 px-6 rounded-xl shadow-md transition flex items-center justify-center gap-2">
            <span>📤</span> <span>Submit Shorthand Notebook for Review &rarr;</span>
          </button>
        </div>

      </form>
    </section>
  <?php endif; ?>
</main>

<script>
function updateSelectedFiles(input) {
  const badge = document.getElementById('fileSelectionBadge');
  if (!badge) return;
  if (input.files && input.files.length > 0) {
    badge.innerText = `Selected ${input.files.length} file(s): ` + Array.from(input.files).map(f => f.name).join(', ');
    badge.classList.remove('hidden');
  } else {
    badge.classList.add('hidden');
  }
}
</script>

<?php get_footer(); ?>
