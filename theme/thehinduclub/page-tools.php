<?php
/**
 * Template Name: Tools Hub & Aspirant Digital Platforms Directory
 *
 * All-in-one free digital suite for competitive exam aspirants.
 * Includes Photo Resizer, 22-Test Typing Simulator, Stenographer Dictation,
 * Score & Rank Predictor, Computer Knowledge CPT Simulator, Mock Test Analyzer,
 * Exam PC Diagnostics, Age Cutoff Reckoner, and Standalone CBT Exam Catalog.
 *
 * @package TheHinduClub
 * @version 2.4.2
 */

get_header();

$tools = array(
    array(
        'badge'      => 'TheHindu Resizer',
        'badge_cls'  => 'bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800',
        'border_hvr' => 'hover:border-sky-500/50',
        'icon'       => '📷',
        'title'      => 'TheHindu Exam Document Resizer Studio',
        'desc'       => 'Client-side photo compressor, signature resizer, and Date-of-Photo (DOP) stamp generator for UPSC OTR (20–300 KB), SSC (20–50 KB), RRB (30–70 KB), and IBPS with zero server uploads.',
        'features'   => array(
            'Official UPSC, SSC & RRB Dimension Presets',
            'Name & Date of Photo (DOP) Stamp Generator',
            '100% In-Browser HTML5 Canvas Processing',
            'Authoritative 2026 Examination Matrix',
        ),
        'url'        => home_url('/tools/photo-resizer/'),
        'btn_text'   => 'Resize on TheHindu Resizer →',
        'btn_cls'    => 'bg-sky-600 hover:bg-sky-500 text-white',
    ),
    array(
        'badge'      => 'TheHindu Typing',
        'badge_cls'  => 'bg-blue-50 dark:bg-blue-950 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800',
        'border_hvr' => 'hover:border-blue-500/50',
        'icon'       => '⌨️',
        'title'      => 'TheHindu Multi-Exam Typing Simulator (22 Tests)',
        'desc'       => 'Real-time 15-minute SSC DEST pattern typing test simulator calculating net Words Per Minute (WPM), Key Depressions Per Hour (KDPH), backspace count, and accuracy percentage.',
        'features'   => array(
            '22 Authentic Commission Exam Passages',
            'Official 2000 Keys / 15 Min (~27 WPM) SSC Metric',
            'TCS iON Simulation Environment & Backspace Counter',
            'Real-Time Net WPM, KDPH & Accuracy Audits',
        ),
        'url'        => home_url('/tools/typing-test/'),
        'exam_url'   => home_url('/exam/typing-test/'),
        'btn_text'   => 'Launch Typing Simulator →',
        'btn_cls'    => 'bg-ashoka-700 hover:bg-ashoka-600 text-white',
    ),
    array(
        'badge'      => 'TheHindu Steno',
        'badge_cls'  => 'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800',
        'border_hvr' => 'hover:border-amber-500/50',
        'icon'       => '🎙️',
        'title'      => 'TheHindu Stenographer Audio Dictation Engine',
        'desc'       => 'Interactive English and Hindi stenography dictation simulator with Web Speech synthesizer, calibrated playback speeds (0.75x to 1.5x / 60 to 120 WPM), legal and parliamentary passages.',
        'features'   => array(
            '60 / 80 / 100 / 120 WPM Calibrated Speeds',
            'Native English & Hindi Web Speech Synthesis',
            '13 Authentic Parliamentary & Legal Passages',
            '100% Free Sovereign Audio Drills (No Paywall)',
        ),
        'url'        => home_url('/tools/dictation-practice/'),
        'exam_url'   => home_url('/exam/steno-dictation/'),
        'btn_text'   => 'Practice Steno Dictation →',
        'btn_cls'    => 'bg-amber-600 hover:bg-amber-500 text-white',
    ),
    array(
        'badge'      => 'TheHindu Age Reckoner',
        'badge_cls'  => 'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800',
        'border_hvr' => 'hover:border-amber-500/50',
        'icon'       => '🎂',
        'title'      => 'TheHindu Exam Age Eligibility Reckoner',
        'desc'       => 'Reckon exact age down to the day as of statutory commission cut-off dates (01-08-2026 for UPSC, 01-01-2026 for SSC). Computes OBC (+3y), SC/ST (+5y), PwBD, and ESM reservation relaxations.',
        'features'   => array(
            'Exact Years, Months & Days Breakdown',
            'UPSC CSE 2026 (21–32 Yrs as of 01-08-2026)',
            'SSC CGL 2026 (18–27 / 18–30 / 18–32 Yrs)',
            'Instant Category-wise Eligibility Verdict',
        ),
        'url'        => home_url('/tools/age-calculator/'),
        'btn_text'   => 'Reckon on TheHindu Age Reckoner →',
        'btn_cls'    => 'bg-amber-600 hover:bg-amber-700 text-white',
    ),
    array(
        'badge'      => 'TheHindu Ranks',
        'badge_cls'  => 'bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800',
        'border_hvr' => 'hover:border-officer-green/50',
        'icon'       => '🔝',
        'title'      => 'TheHindu Score, Normalizer & Rank Predictor',
        'desc'       => 'Mathematical shift normalization engine using official SSC Gazette formulas. Calculates positive score, negative marks, shift difficulty bonus, All India Rank (AIR), and category rank.',
        'features'   => array(
            'SSC CGL Tier-1/Tier-2 & CHSL Presets',
            'Official Gazette Normalization Formula',
            'AIR & Category Rank Range Estimator',
            'Post Cutoff Radar (ASO, Excise, IT, TA)',
        ),
        'url'        => home_url('/tools/rank-calculator/'),
        'btn_text'   => 'Calculate on TheHindu Ranks →',
        'btn_cls'    => 'bg-officer-green hover:bg-officer-emerald text-white',
    ),
    array(
        'badge'      => 'TheHindu CPT',
        'badge_cls'  => 'bg-indigo-50 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800',
        'border_hvr' => 'hover:border-indigo-500/50',
        'icon'       => '💻',
        'title'      => 'TheHindu Computer Knowledge & CPT Simulator',
        'desc'       => '15-minute qualifying computer proficiency test drill for SSC CGL Tier-II, CHSL, and High Court exams covering MS Word, MS Excel formulas, Windows OS, and Networking fundamentals.',
        'features'   => array(
            '15-Minute Exam Countdown Simulation',
            'Excel Formulas, Word & Networking Modules',
            'Official Qualifying Benchmark Radar',
            'Instant Post-Wise Qualifying Verdict',
        ),
        'url'        => home_url('/tools/computer-proficiency/'),
        'exam_url'   => home_url('/exam/cpt-test/'),
        'btn_text'   => 'Train on TheHindu CPT →',
        'btn_cls'    => 'bg-indigo-600 hover:bg-indigo-700 text-white',
    ),
    array(
        'badge'      => 'TheHindu Mocks',
        'badge_cls'  => 'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800',
        'border_hvr' => 'hover:border-amber-500/50',
        'icon'       => '📊',
        'title'      => 'TheHindu Mock Test Performance & Accuracy Tracker',
        'desc'       => 'Comprehensive analytics for full-length test series and competitive mocks. Uncovers your negative mark leakage, speed vs accuracy balance, weakest subject, and logs history in device memory.',
        'features'   => array(
            'Negative Mark Leakage Calculator',
            'Speed vs Accuracy Efficiency Quadrant',
            'Subject ROI & Error Minimization Advice',
            'LocalStorage Unlimited Mock History',
        ),
        'url'        => home_url('/tools/mock-analyzer/'),
        'btn_text'   => 'Track on TheHindu Mocks →',
        'btn_cls'    => 'bg-amber-600 hover:bg-amber-700 text-white',
    ),
    array(
        'badge'      => 'TheHindu Diagnostics',
        'badge_cls'  => 'bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border',
        'border_hvr' => 'hover:border-slate-500/50',
        'icon'       => '🛠️',
        'title'      => 'TheHindu Aspirant PC Diagnostics & Keyboard Tester',
        'desc'       => 'Test keyboard switch latency in milliseconds, detect key repeat lag, check TCS iON screen resolution compliance, and follow official Windows guides to disable sticky keys before real tests.',
        'features'   => array(
            'Millisecond Keyboard Latency Benchmark',
            'TCS iON Resolution & Viewport Verifier',
            'Windows Disk Cleanup (cleanmgr) Guide',
            'Sticky Keys Disabling Cheatsheet',
        ),
        'url'        => home_url('/tools/exam-pc-tester/'),
        'btn_text'   => 'Test on TheHindu Diagnostics →',
        'btn_cls'    => 'bg-slate-800 hover:bg-slate-700 text-white',
    ),
    array(
        'badge'      => 'TheHindu CBT Engine',
        'badge_cls'  => 'bg-rose-50 dark:bg-rose-950 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-800',
        'border_hvr' => 'hover:border-rose-500/50',
        'icon'       => '🎯',
        'title'      => 'TheHindu Standalone CBT Exam Simulator',
        'desc'       => 'Official TCS iON pattern online computer-based exam simulator strictly isolating candidates in a distraction-free exam shell with 5-color question palette and comprehensive scorecards.',
        'features'   => array(
            'Zero Chrome TCS iON Exam Console',
            'Official 5-State Palette (Answered/Marked/Not Visited)',
            'Sectional Timers & Auto-Submit Verification',
            'Comprehensive Scorecard & Answer Key Explanations',
        ),
        'url'        => home_url('/quiz/'),
        'btn_text'   => 'Browse Full Exam Series →',
        'btn_cls'    => 'bg-rose-700 hover:bg-rose-600 text-white',
    ),
);

$tool_count = count($tools);
?>

<main class="max-w-6xl w-full mx-auto px-2.5 sm:px-4 py-6 sm:py-8 flex-1 space-y-8">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-4 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3 py-1 rounded-full text-[11px] sm:text-xs font-mono font-bold max-w-full text-center flex-wrap justify-center">
      <span>🚀 Complete Aspirant Suite • <?php echo $tool_count; ?> Sovereign Digital Tools • 100% Free Forever • Zero Server Uploads</span>
    </div>
    <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif break-words">
      <?php echo $tool_count; ?> Digital Tools &amp; Aspirant Utilities Hub
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      High-precision sovereign tools designed specifically for Indian competitive examination candidates (SSC CGL/CHSL, UPSC Civil Services, IBPS/SBI PO, and Railways). No subscriptions, no paywalls, zero data tracking.
    </p>
  </section>

  <!-- TOP ADSENSE SLOT (ABOVE FOLD) -->
  <div class="adsense-slot-above w-full text-center my-4 overflow-hidden rounded-xl border border-dashed border-slate-200 dark:border-night-border bg-slate-50/50 dark:bg-night-800/30 p-2">
    <!-- TODO: replace with real IDs — RB adds directly to wp-config.php -->
    <?php thehinduclub_ad_slot(''); ?>
  </div>

  <!-- PRIMARY DIGITAL PLATFORMS GRID (Count matches heading exactly) -->
  <section class="space-y-4">
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2.5">
      <h2 class="text-xs sm:text-sm font-mono font-bold uppercase tracking-wider text-slate-800 dark:text-slate-200 flex items-center gap-2">
        <span>⚡</span>
        <span>Aspirant Utilities Directory (<?php echo $tool_count; ?> Active Engines)</span>
      </h2>
      <span class="text-[11px] font-mono text-emerald-600 dark:text-emerald-400 font-bold hidden sm:inline">
        100% Client-Side • Verified Free
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($tools as $t): ?>
        <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between <?php echo esc_attr($t['border_hvr']); ?> hover:shadow-md transition">
          <div class="space-y-4">
            <div class="flex items-center justify-between">
              <span class="text-3xl"><?php echo esc_html($t['icon']); ?></span>
              <span class="text-[10px] font-mono font-bold uppercase px-2 py-0.5 rounded <?php echo esc_attr($t['badge_cls']); ?>">
                <?php echo esc_html($t['badge']); ?>
              </span>
            </div>
            <div>
              <h3 class="text-lg font-bold text-ashoka-900 dark:text-white"><?php echo esc_html($t['title']); ?></h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
                <?php echo esc_html($t['desc']); ?>
              </p>
            </div>
            <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
              <?php foreach ($t['features'] as $f): ?>
                <li>✓ <?php echo esc_html($f); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border space-y-2">
            <a href="<?php echo esc_url($t['url']); ?>" class="block w-full text-center <?php echo esc_attr($t['btn_cls']); ?> font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
              <?php echo esc_html($t['btn_text']); ?>
            </a>
            <?php if (!empty($t['exam_url'])): ?>
              <a href="<?php echo esc_url($t['exam_url']); ?>" target="_blank" rel="noopener" class="block w-full text-center bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 font-bold py-2 px-3 rounded-xl text-[11px] font-mono border border-slate-300 dark:border-night-border transition">
                <span>⚡ Open CBT Exam Console (New Tab) ↗</span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- POST-TOOL ADSENSE SLOT -->
  <div class="adsense-slot-after w-full text-center my-6 overflow-hidden rounded-xl border border-dashed border-slate-200 dark:border-night-border bg-slate-50/50 dark:bg-night-800/30 p-2">
    <!-- TODO: replace with real IDs — RB adds directly to wp-config.php -->
    <?php thehinduclub_ad_slot(''); ?>
  </div>

  <!-- EDITORIAL CROSS-LINK BANNER -->
  <section class="editorial-cross-link bg-gradient-to-r from-ashoka-900 via-ashoka-800 to-officer-green text-white p-6 rounded-2xl shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="space-y-1 text-center sm:text-left">
      <div class="inline-flex items-center gap-1.5 text-xs font-mono uppercase tracking-wider text-amber-300 font-bold">
        <span>📖 UPSC &amp; SSC Daily Preparation</span>
      </div>
      <h3 class="text-lg font-bold">Boost Your GS &amp; Current Affairs with Editorial Breakdowns</h3>
      <p class="text-xs text-slate-200 max-w-xl">
        Pair your exam prep with our daily synthesized Hindu editorial analyses, prelims pointer briefs, and vocabulary builder.
      </p>
    </div>
    <div class="flex items-center gap-3 shrink-0">
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-sm">
        Read Today's Analysis →
      </a>
      <a href="<?php echo esc_url(home_url('/current-affairs/')); ?>" class="bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2.5 rounded-xl text-xs border border-white/20 transition">
        Current Affairs 5-Min Recaps →
      </a>
    </div>
  </section>

  <!-- FAQ SECTION -->
  <?php if (function_exists('thehinduclub_render_tool_faq_accordion')) {
    thehinduclub_render_tool_faq_accordion('tools');
  } ?>

</main>

<?php get_footer(); ?>
