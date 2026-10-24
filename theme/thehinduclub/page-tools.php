<?php
/**
 * Template Name: Tools Hub & Aspirant Digital Platforms Directory
 *
 * All-in-one free digital suite for competitive exam aspirants.
 * Includes Photo Resizer, 22-Test Typing Simulator, AI Descriptive Evaluator,
 * Score & Rank Predictor, Computer Knowledge CPT Simulator, Mock Test Analyzer,
 * Exam PC Diagnostics, and Age Cutoff Reckoner.
 *
 * @package TheHinduClub
 * @version 1.0.8
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">
  
  <!-- HERO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🚀 Complete Aspirant Digital Suite • 100% Free Forever • Zero Server Uploads</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Digital Tools & Aspirant Utilities Hub
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      High-precision, ad-free, sovereign tools designed specifically for Indian competitive examination candidates (SSC CGL/CHSL, UPSC Civil Services, IBPS/SBI PO, and Railways). No subscriptions, no paywalls, zero data tracking.
    </p>
  </section>

  <!-- TOP ADSENSE SLOT (ABOVE FOLD) -->
  <div class="adsense-slot-above w-full text-center my-4 overflow-hidden rounded-xl border border-dashed border-slate-200 dark:border-night-border bg-slate-50/50 dark:bg-night-800/30 p-2">
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
         data-ad-slot="1001001000"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- 9 PRIMARY THEHINDU DIGITAL PLATFORMS GRID -->
  <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- PLATFORM 1: THEHINDU RANKS -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-officer-green/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">🔝</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded">
            TheHindu Ranks
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Score, Normalizer & Rank Predictor</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Mathematical shift normalization engine using official SSC Gazette formulas. Calculates positive score, negative marks, shift difficulty bonus, All India Rank (AIR), and category rank (UR/OBC/EWS/SC/ST).
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ SSC CGL Tier-1/Tier-2 & CHSL Presets</li>
          <li>✓ Official Percentile & Normalization Formula</li>
          <li>✓ AIR & Category Rank Range Estimator</li>
          <li>✓ Post Cutoff Radar (ASO, Excise, IT, TA)</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/rank-calculator/')); ?>" class="block w-full text-center bg-officer-green hover:bg-officer-emerald text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Calculate on TheHindu Ranks →
        </a>
      </div>
    </div>

    <!-- PLATFORM 2: THEHINDU CPT -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-sky-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">💻</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800 px-2 py-0.5 rounded">
            TheHindu CPT
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Computer Knowledge & CPT Simulator</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            SSC CGL/CHSL Tier-II Section-III Module-I mandatory qualifying simulator. 20 Questions, 60 Marks, 15 Minutes timed countdown with official TCS iON question palette and 18/60 cutoff assessment.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Authentic 15-Minute Mock Exam Timer</li>
          <li>✓ Official Marking (+3 Correct, -1 Incorrect)</li>
          <li>✓ Statutory Qualifying Verdict (UR 18M Cutoff)</li>
          <li>✓ Windows, Excel & Cyber Security Notes</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/computer-proficiency/')); ?>" class="block w-full text-center bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Launch 15-Min TheHindu CPT →
        </a>
      </div>
    </div>

    <!-- PLATFORM 3: THEHINDU TYPING -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">⌨️</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded">
            TheHindu Typing
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Multi-Exam Typing Simulator (22 Tests)</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Engineered to official TCS iON exam standards: 22 real commission tests for SSC CGL Tier-II (2000 Strokes), IBPS/SBI PO Mains Descriptive, Railways RRB CBSTT (10x penalty rule), and High Courts.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ 22 Authentic Commission Passages</li>
          <li>✓ Real-Time 15m / 10m Countdown Clock</li>
          <li>✓ RRB 10x Negative Word Penalty Engine</li>
          <li>✓ TCS iON Skin & Strict Error Counter</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="block w-full text-center bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Start TheHindu Typing →
        </a>
      </div>
    </div>

    <!-- PLATFORM 4: THEHINDU EVALUATOR -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-purple-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">📝</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-purple-50 dark:bg-purple-950 text-purple-700 dark:text-purple-400 border border-purple-200 dark:border-purple-800 px-2 py-0.5 rounded">
            TheHindu Evaluator
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu AI Descriptive Exam Evaluator</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Automated heuristic AI evaluation for banking and civil services essays and formal letters. Evaluates structure, vocabulary density, formal transitions, word count compliance, and provides 25-mark scoring.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Instant 25-Mark Rubric Assessment</li>
          <li>✓ Essay & Formal Letter Layout Validator</li>
          <li>✓ Administrative Vocabulary Detection</li>
          <li>✓ Actionable Senior Examiner Feedback</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="block w-full text-center bg-purple-700 hover:bg-purple-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Open TheHindu Evaluator Console →
        </a>
      </div>
    </div>

    <!-- PLATFORM 5: THEHINDU MOCKS -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-amber-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">📊</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded">
            TheHindu Mocks
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Mock Test Performance & Accuracy Tracker</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Comprehensive analytics for full-length test series and competitive mocks. Uncovers your negative mark leakage, speed vs accuracy balance, weakest subject, and logs history in device memory.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Negative Mark Leakage Calculator</li>
          <li>✓ Speed vs Accuracy Efficiency Quadrant</li>
          <li>✓ Subject ROI & Error Minimization Advice</li>
          <li>✓ LocalStorage Unlimited Mock History</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/mock-analyzer/')); ?>" class="block w-full text-center bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Track on TheHindu Mocks →
        </a>
      </div>
    </div>

    <!-- PLATFORM 6: THEHINDU DIAGNOSTICS -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-slate-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">🛠️</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-night-border px-2 py-0.5 rounded">
            TheHindu Diagnostics
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Aspirant PC Diagnostics & Keyboard Tester</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Test keyboard switch latency in milliseconds, detect key repeat lag, check TCS iON screen resolution compliance, and follow official Windows guides to disable sticky keys before real tests.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Millisecond Keyboard Latency Benchmark</li>
          <li>✓ TCS iON Resolution & Viewport Verifier</li>
          <li>✓ Windows Disk Cleanup (cleanmgr) Guide</li>
          <li>✓ Sticky Keys Disabling Cheatsheet</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/exam-pc-tester/')); ?>" class="block w-full text-center bg-slate-800 hover:bg-slate-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Test on TheHindu Diagnostics →
        </a>
      </div>
    </div>

    <!-- PLATFORM 7: THEHINDU RESIZER -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-sky-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">📷</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-sky-50 dark:bg-sky-950 text-sky-700 dark:text-sky-400 border border-sky-200 dark:border-sky-800 px-2 py-0.5 rounded">
            TheHindu Resizer
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Exam Document Resizer Studio</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Compress passport photos to 20–50 KB, signatures to 10–20 KB, and handwritten declarations to 50–100 KB. Features live Date-of-Photo (DOP) stamp overlay and white background converter for UPSC, RRB, SSC & Banking.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ UPSC OTR (350×350 px, Name & DOP within 10 days)</li>
          <li>✓ Railways RRB (30–70 KB, Running Hand Signature)</li>
          <li>✓ SSC CGL / CHSL (3.5×4.5 cm with DOP)</li>
          <li>✓ 100% In-Browser Compression (Zero Uploads)</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" class="block w-full text-center bg-sky-600 hover:bg-sky-500 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Resize on TheHindu Resizer →
        </a>
      </div>
    </div>

    <!-- PLATFORM 8: THEHINDU AGE RECKONER -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-amber-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">🎂</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded">
            TheHindu Age Reckoner
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Exam Age Eligibility Reckoner</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Reckon your exact age down to the day as of statutory commission cut-off dates (01-08-2026 for UPSC, 01-01-2026 for SSC). Computes OBC (+3y), SC/ST (+5y), PwBD, and ESM reservation relaxations.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Exact Years, Months & Days Breakdown</li>
          <li>✓ UPSC CSE 2026 (21–32 Yrs as of 01-08-2026)</li>
          <li>✓ SSC CGL 2026 (18–27 / 18–30 / 18–32 Yrs)</li>
          <li>✓ Instant Category-wise Eligibility Verdict</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="block w-full text-center bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Reckon on TheHindu Age Reckoner →
        </a>
      </div>
    </div>

    <!-- PLATFORM 9: THEHINDU COMMUNITY -->
    <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm flex flex-col justify-between hover:border-emerald-500/50 hover:shadow-md transition">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-3xl">💬</span>
          <span class="text-[10px] font-mono font-bold uppercase bg-emerald-50 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-2 py-0.5 rounded">
            TheHindu Community
          </span>
        </div>
        <div>
          <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">TheHindu Aspirant Forum & Request Board</h2>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 leading-relaxed">
            Sovereign community where civil service aspirants request custom study PDFs, discuss daily editorial breakdowns, share typing benchmarks, and collaborate with verified candidates across India.
          </p>
        </div>
        <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-1.5 font-mono">
          <li>✓ Study Notes & PDF Request Desk</li>
          <li>✓ Daily Hindu Editorial Mains Debates</li>
          <li>✓ Upvoting & Official Desk Responses</li>
          <li>✓ Strict Decorum & Profanity Filter</li>
        </ul>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-night-border">
        <a href="<?php echo esc_url(home_url('/community/')); ?>" class="block w-full text-center bg-officer-green hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition shadow-sm">
          Enter TheHindu Community →
        </a>
      </div>
    </div>

  </section>

  <!-- POST-TOOL ADSENSE SLOT -->
  <div class="adsense-slot-after w-full text-center my-6 overflow-hidden rounded-xl border border-dashed border-slate-200 dark:border-night-border bg-slate-50/50 dark:bg-night-800/30 p-2">
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-XXXXXXXXXXXXXXXX"
         data-ad-slot="2002002009"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- EDITORIAL CROSS-LINK BANNER -->
  <section class="editorial-cross-link bg-gradient-to-r from-ashoka-900 via-ashoka-800 to-officer-green text-white p-6 rounded-2xl shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="space-y-1 text-center sm:text-left">
      <div class="inline-flex items-center gap-1.5 text-xs font-mono uppercase tracking-wider text-amber-300 font-bold">
        <span>📖 UPSC & SSC Daily Preparation</span>
      </div>
      <h3 class="text-lg font-bold">Boost Your GS & Current Affairs with Editorial Breakdowns</h3>
      <p class="text-xs text-slate-200 max-w-xl">
        Pair your exam prep with our daily synthesized Hindu editorial analyses, prelims pointer briefs, and vocabulary builder.
      </p>
    </div>
    <div class="flex items-center gap-3 shrink-0">
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="bg-amber-400 hover:bg-amber-300 text-slate-900 font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-sm">
        Daily Editorials →
      </a>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2.5 rounded-xl text-xs border border-white/20 transition">
        Home
      </a>
    </div>
  </section>

  <!-- 4 ONE-CLICK VERIFIED EXAM CALENDARS -->
  <section class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
      <div>
        <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif">
          Official Examination Calendars & Recruitment Radars 2026–2027
        </h3>
        <p class="text-xs text-slate-500">Live 4-layer verified schedules with official commission PDF downloads.</p>
      </div>
      <span class="text-xs font-mono font-bold bg-emerald-50 dark:bg-emerald-950 text-officer-green dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 px-3 py-1 rounded-full">
        ✓ 4-Layer Verified
      </span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs">
      <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>" class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-ashoka-600 transition flex flex-col justify-between gap-2 group">
        <div>
          <span class="text-xl">🏛️</span>
          <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-ashoka-600 dark:group-hover:text-amber-400">SSC Central Hub</div>
          <div class="text-[10px] text-slate-500 font-sans mt-0.5">CGL, CHSL, MTS, CPO</div>
        </div>
        <span class="text-officer-green dark:text-emerald-400 font-bold text-[11px]">View Calendar →</span>
      </a>

      <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>" class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-emerald-600 transition flex flex-col justify-between gap-2 group">
        <div>
          <span class="text-xl">🏦</span>
          <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">Banking Hub</div>
          <div class="text-[10px] text-slate-500 font-sans mt-0.5">IBPS, SBI, RBI, ESIC</div>
        </div>
        <span class="text-officer-green dark:text-emerald-400 font-bold text-[11px]">View Calendar →</span>
      </a>

      <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-purple-600 transition flex flex-col justify-between gap-2 group">
        <div>
          <span class="text-xl">⚖️</span>
          <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-purple-600 dark:group-hover:text-purple-400">UPSC CSE Hub</div>
          <div class="text-[10px] text-slate-500 font-sans mt-0.5">Civil Services, CDS, NDA</div>
        </div>
        <span class="text-officer-green dark:text-emerald-400 font-bold text-[11px]">View Calendar →</span>
      </a>

      <a href="<?php echo esc_url(home_url('/other-exams/')); ?>" class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-amber-600 transition flex flex-col justify-between gap-2 group">
        <div>
          <span class="text-xl">🚆</span>
          <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-amber-600 dark:group-hover:text-amber-400">Railways Hub</div>
          <div class="text-[10px] text-slate-500 font-sans mt-0.5">RRB NTPC, ALP, Group D</div>
        </div>
        <span class="text-officer-green dark:text-emerald-400 font-bold text-[11px]">View Calendar →</span>
      </a>
    </div>
  </section>

</main>

<?php get_footer(); ?>
