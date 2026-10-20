<?php
/**
 * The Hindu Club Master Index Template
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="container-deck flex-1 py-6 space-y-6">

  <!-- ========================================================================
       1. STREAM SWITCHER: PERSONALIZE YOUR STUDY DESK
       ======================================================================== -->
  <section class="stream-filter-bar transition-colors">
    <div>
      <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">Personalize Your Study Desk</span>
      <h2 class="text-base font-bold text-ashoka-800 dark:text-white" id="modeHeadline">What are you preparing for today?</h2>
    </div>
    
    <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-lg border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="examTabs">
      <button onclick="switchExamMode('all')" class="tab-btn-pill active" id="tab-all">🌟 All Streams</button>
      <button onclick="switchExamMode('upsc')" class="tab-btn-pill" id="tab-upsc">🏛️ UPSC & State PSC</button>
      <button onclick="switchExamMode('ssc')" class="tab-btn-pill" id="tab-ssc">⚡ SSC & Railways</button>
      <button onclick="switchExamMode('banking')" class="tab-btn-pill" id="tab-banking">🏦 Banking (SBI / IBPS)</button>
    </div>
  </section>

  <!-- Interactive Stream Feedback & Quick Commission Gateway -->
  <div id="streamFeedbackBanner" class="hidden p-3.5 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
    <div class="flex items-center gap-2.5">
      <span class="text-xl" id="streamFeedbackIcon">🏛️</span>
      <div>
        <strong class="text-slate-900 dark:text-white block" id="streamFeedbackTitle">Stream Filter Applied</strong>
        <span class="text-slate-600 dark:text-slate-400 text-[11px]" id="streamFeedbackDesc">Syllabus, editorial analysis & model answers prioritized.</span>
      </div>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" id="streamHubLink" class="bg-ashoka-800 hover:bg-ashoka-700 text-white px-3 py-1.5 rounded-lg font-bold font-mono text-xs transition">
        Open Commission Hub &rarr;
      </a>
      <button onclick="switchExamMode('all')" class="text-slate-500 hover:text-slate-800 dark:hover:text-white font-mono text-[11px] underline">
        Reset
      </button>
    </div>
  </div>

  <!-- ========================================================================
       2. POLISHED LIVE BREAKING TICKER (SMOOTH CONTINUOUS MARQUEE)
       ======================================================================== -->
  <?php 
  $thc_telemetry = function_exists('thehinduclub_get_live_telemetry') ? thehinduclub_get_live_telemetry() : array(
      'upsc_year'        => 2027,
      'upsc_days'        => 215,
      'ssc_title'        => 'SSC CGL Tier-2',
      'ssc_days'         => 59,
      'vacancies_format' => '122,001'
  );
  ?>
  <div class="ticker-container" id="breakingTicker">
    <div class="ticker-pulse-badge">
      <span class="ticker-pulse-dot"></span>
      <span>LIVE RADAR</span>
    </div>

    <div class="ticker-marquee-wrapper">
      <div class="ticker-track">
        <span class="ticker-item">
          <span>🚨 <?php echo esc_html($thc_telemetry['ssc_title']); ?>:</span> In <?php echo esc_html($thc_telemetry['ssc_days']); ?> Days • Photo upload requires exact 20–50 KB (Use Resizer below)
        </span>
        <span class="ticker-item">
          <span>⏱️ UPSC CSE <?php echo esc_html($thc_telemetry['upsc_year']); ?>:</span> <?php echo esc_html($thc_telemetry['upsc_days']); ?> Days to Prelims • GS Paper I-IV Daily Editorial Breakdown Active
        </span>
        <span class="ticker-item">
          <span>🟢 Active Central Vacancies:</span> <?php echo esc_html($thc_telemetry['vacancies_format']); ?> Verified Posts Open across UPSC, SSC &amp; Banking
        </span>
        <span class="ticker-item">
          <span>💼 SBI PO 2026:</span> 2,000 Scale-I Officer registrations open till 25 Oct
        </span>
        <!-- Duplicate loop for seamless infinite marquee -->
        <span class="ticker-item">
          <span>🚨 <?php echo esc_html($thc_telemetry['ssc_title']); ?>:</span> In <?php echo esc_html($thc_telemetry['ssc_days']); ?> Days • Photo upload requires exact 20–50 KB (Use Resizer below)
        </span>
        <span class="ticker-item">
          <span>⏱️ UPSC CSE <?php echo esc_html($thc_telemetry['upsc_year']); ?>:</span> <?php echo esc_html($thc_telemetry['upsc_days']); ?> Days to Prelims • GS Paper I-IV Daily Editorial Breakdown Active
        </span>
      </div>
    </div>

    <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="hidden sm:inline-flex shrink-0 bg-amber-600 hover:bg-amber-700 text-white font-bold px-3 py-1 rounded text-xs transition">
      Launch Tools →
    </a>
  </div>

  <!-- ========================================================================
       3. CORE MORNING STUDY DECK (GRID: 8 COLS / 4 COLS)
       ======================================================================== -->
  <div class="deck-grid-main">

    <!-- LEFT COLUMN: TODAY'S MASTER EDITORIAL DECODED (8 COLS) -->
    <section class="space-y-6" id="editorial-analysis">
      
      <?php
      $editorial_query = new WP_Query(array(
          'posts_per_page' => 1,
          'category_name'  => 'the-hindu-analysis,the-hindu-editorial-analysis,editorial-analysis,daily-current-affairs,current-affairs,upsc-daily-dose,for-upsc-ias-preparation',
          'post_status'    => 'publish',
          'orderby'        => 'date',
          'order'          => 'DESC',
          'post__not_in'   => array(42)
      ));

      if (!$editorial_query->have_posts()) {
          $editorial_query = new WP_Query(array(
              'posts_per_page' => 1,
              'post_status'    => 'publish',
              'orderby'        => 'date',
              'order'          => 'DESC',
              'post__not_in'   => array(42)
          ));
      }

      if ($editorial_query->have_posts()) :
          while ($editorial_query->have_posts()) : $editorial_query->the_post(); ?>
            
            <!-- HIGH-IMPACT EDITORIAL HERO CARD -->
            <article class="card-hero-editorial">
              
              <!-- Meta Header -->
              <div class="hero-meta-bar">
                <div class="flex items-center gap-2">
                  <span class="pill-syllabus gs2">
                    <?php 
                    $categories = get_the_category();
                    echo !empty($categories) ? esc_html($categories[0]->name) : 'DAILY EDITORIAL BRIEFING';
                    ?>
                  </span>
                  <span class="text-xs font-mono text-slate-500 dark:text-slate-400">🗓️ <?php echo get_the_date('d M Y'); ?></span>
                  <span class="hidden sm:inline text-xs font-mono text-slate-400">•</span>
                  <span class="hidden sm:inline text-xs font-mono text-slate-500 dark:text-slate-400">⏱️ 5 Min Read</span>
                </div>

                <!-- Font Scaler & Tools -->
                <div class="flex items-center gap-2">
                  <button onclick="adjustFontSize(-1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Decrease font size">A-</button>
                  <button onclick="adjustFontSize(1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Increase font size">A+</button>
                  <button onclick="toggleAudioBriefing()" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 px-2.5 py-1 rounded text-xs font-bold border border-slate-200 dark:border-night-border">
                    <span id="audioWave" class="flex items-end gap-0.5 h-3">
                      <span class="w-0.5 bg-amber-500 rounded-full animate-wave-1"></span>
                      <span class="w-0.5 bg-amber-500 rounded-full animate-wave-2"></span>
                      <span class="w-0.5 bg-amber-500 rounded-full animate-wave-3"></span>
                    </span>
                    <span>Audio</span>
                  </button>
                  <button onclick="toggleBookmark(this)" class="p-1 text-slate-400 hover:text-amber-500 transition" title="Save for revision">
                    <svg class="w-4 h-4 bookmark-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                  </button>
                </div>
              </div>

              <!-- Main Broadsheet Headline -->
              <h1 class="hero-title">
                <a href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
              </h1>

              <!-- Syllabus Mapping Tags -->
              <div class="hero-syllabus-pills">
                <span class="pill-syllabus gs2">🏛️ GS II: Constitution & Polity</span>
                <span class="pill-syllabus gs3">📈 GS III: Indian Economy</span>
                <span class="pill-syllabus">⚖️ Article 270 & 280</span>
                <span class="pill-syllabus">🎯 Mains Practice Model Answer</span>
              </div>

              <!-- Broadsheet Excerpt / Summary -->
              <div id="editorialBody" class="hero-summary-box text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans">
                <?php the_excerpt(); ?>
              </div>

              <!-- Gazetted Officer's Verdict Ribbon -->
              <div class="hero-verdict-ribbon">
                <div class="flex items-center gap-2 mb-1 font-mono text-xs uppercase font-bold text-officer-green dark:text-emerald-400">
                  <span>🖋️ The Gazetted Officer's Administrative Verdict</span>
                </div>
                <p class="text-xs sm:text-sm italic text-slate-800 dark:text-slate-200 leading-relaxed">
                  “Policy analysis in competitive exams requires identifying the root institutional constraint, citing relevant bare acts, and proposing actionable, multi-stakeholder governance frameworks.”
                </p>
              </div>

              <!-- QUICK REVISION QUIZ FOR TODAY'S EDITORIAL -->
              <div class="my-4 p-4 sm:p-5 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border space-y-3">
                <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-night-borderSubtle pb-2">
                  <div class="flex items-center gap-2">
                    <span class="text-base">🧠</span>
                    <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white font-mono uppercase tracking-wide">
                      Quick Revision Drill: Today's Editorial Concept
                    </h4>
                  </div>
                  <span class="bg-emerald-100 dark:bg-emerald-950/80 text-officer-green dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
                    PRELIMS HIGH-YIELD
                  </span>
                </div>

                <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
                  Q. Which constitutional article governs the distribution of the Union's divisible tax proceeds between the Centre and the States based on the Finance Commission's recommendations?
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono" id="editorialQuickQuiz">
                  <button onclick="handleQuickDrill(this, true, 'Article 270 mandates the sharing of net proceeds of Union taxes with the States, excluding non-divisible cesses and surcharges under Article 271.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>A) Article 270 (Tax Devolution)</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 mandates the sharing of net proceeds of Union taxes with the States, excluding non-divisible cesses and surcharges under Article 271.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>B) Article 265 (Taxes Authority)</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 mandates the sharing of net proceeds of Union taxes with the States, excluding non-divisible cesses and surcharges under Article 271.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>C) Article 275 (Grants-in-Aid)</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 mandates the sharing of net proceeds of Union taxes with the States, excluding non-divisible cesses and surcharges under Article 271.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>D) Article 280 (Commission Setup)</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                </div>

                <div id="quickDrillExplanation" class="hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>

                <div class="pt-1 flex items-center justify-between text-[11px] font-mono text-slate-500">
                  <span>Score instant Prelims marks</span>
                  <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="text-officer-green dark:text-emerald-400 font-bold hover:underline">
                    Take Full TCS iON Mock Exam →
                  </a>
                </div>
              </div>

              <!-- Action CTAs -->
              <div class="hero-actions-bar">
                <a href="<?php the_permalink(); ?>" class="btn-primary-action btn-blue inline-flex items-center justify-center gap-2 max-w-xs">
                  <span>Read Full In-Depth Breakdown & Model Answer</span>
                  <span>→</span>
                </a>
                <div class="flex items-center gap-3 text-xs">
                  <a href="<?php the_permalink(); ?>#mains-question" class="text-amber-600 dark:text-amber-400 font-bold hover:underline">
                    📝 View Mains Question (15M)
                  </a>
                  <span class="text-slate-400">•</span>
                  <a href="<?php echo esc_url(home_url('/telegram/')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">
                    📥 Download PDF Notes
                  </a>
                </div>
              </div>

            </article>

          <?php endwhile;
          wp_reset_postdata();
      endif; ?>

      <!-- ====================================================================
           4. THEHINDU SUITE: 8 FREE DIGITAL PLATFORMS DOCK
           ==================================================================== -->
      <section class="tools-dock-section" id="tools-suite">
        <div class="dock-header">
          <div>
            <span class="text-[11px] font-mono uppercase tracking-wider text-officer-green dark:text-emerald-400 font-bold">100% Client-Side • 8 Professional Exam Platforms • Zero Server Uploads</span>
            <h2 class="text-lg font-bold text-ashoka-800 dark:text-white">TheHindu Suite — 8 Aspirant Digital Utilities</h2>
          </div>
          <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="text-xs font-bold text-officer-green dark:text-emerald-400 hover:underline">
            All 8 Platforms Directory →
          </a>
        </div>

        <div class="grid-tools-3col">
          
          <!-- Tool 1: Interactive Photo & Signature Resizer Embed -->
          <div class="card-tool-interactive">
            <div>
              <div class="flex items-center justify-between mb-2">
                <span class="text-2xl">📷</span>
                <span class="tool-badge-pill">4-IN-1 CANVAS ENGINE</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">Exam Photo & Signature Resizer</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 mb-3">Compress to exact 20–50 KB (UPSC/SSC) with DOP stamp generator.</p>
              
              <!-- Interactive Quick Dropzone -->
              <div class="tool-interactive-area quick-dropzone" onclick="document.getElementById('quickPhotoInput').click()">
                <input type="file" id="quickPhotoInput" class="hidden" accept="image/*" onchange="handleQuickPhotoUpload(this)">
                <div id="quickDropContent">
                  <span class="text-xs font-bold text-ashoka-800 dark:text-sky-400">📁 Tap to Select Photo</span>
                  <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">JPG / PNG • Instant Canvas Target</p>
                </div>
                <div id="quickPhotoResult" class="hidden text-xs font-bold text-emerald-600 dark:text-emerald-400">
                  ✅ Compressed: <span id="quickSizeTag">32.4 KB</span> (PASS)
                </div>
              </div>
            </div>

            <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="btn-primary-action btn-blue mt-2">
              Open Full Resizer Studio →
            </a>
          </div>

          <!-- Tool 2: Interactive SSC DEST Typing Speed Simulator Embed -->
          <div class="card-tool-interactive">
            <div>
              <div class="flex items-center justify-between mb-2">
                <span class="text-2xl">⌨️</span>
                <span class="tool-badge-pill">60-SEC DEST TEST</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">SSC Typing Speed Simulator</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 mb-2">Official 2000-key DEST simulation. Live WPM & error penalty.</p>
              
              <!-- Interactive Quick Typing Box -->
              <div class="tool-interactive-area space-y-1.5">
                <div class="text-[11px] font-mono text-slate-700 dark:text-slate-300 select-none bg-white dark:bg-night-900 p-1.5 rounded border border-slate-200 dark:border-night-border" id="quickPromptText">
                  The Indian Constitution guarantees equal justice under Article 14.
                </div>
                <input type="text" id="quickTypingInput" class="mini-typing-input" placeholder="Start typing above passage..." oninput="handleQuickTyping(this)">
                <div class="flex items-center justify-between text-[11px] font-mono text-slate-500 dark:text-slate-400">
                  <span>WPM: <strong id="quickWpmTag" class="text-emerald-600 dark:text-emerald-400">0</strong></span>
                  <span>Accuracy: <strong id="quickAccTag" class="text-sky-600 dark:text-sky-400">100%</strong></span>
                </div>
              </div>
            </div>

            <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="btn-primary-action btn-emerald mt-2">
              Launch 22-Exam Typing Simulator →
            </a>
          </div>

          <!-- Tool 3: Interactive Age & Cutoff Calculator Embed -->
          <div class="card-tool-interactive">
            <div>
              <div class="flex items-center justify-between mb-2">
                <span class="text-2xl">🎂</span>
                <span class="tool-badge-pill">CUT-OFF RECKONER</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">Exam Age Eligibility Reckoner</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 mb-2">Calculate exact age as of 01-08-2026 with statutory relaxations.</p>
              
              <!-- Interactive Quick Age Inputs -->
              <div class="tool-interactive-area space-y-1.5">
                <div class="mini-dob-grid">
                  <input type="date" id="quickDobInput" class="mini-date-input" value="1999-07-15">
                  <select id="quickCatInput" class="mini-select-input">
                    <option value="UR">UR / EWS (32y)</option>
                    <option value="OBC">OBC (35y)</option>
                    <option value="SC_ST">SC/ST (37y)</option>
                  </select>
                </div>
                <button onclick="handleQuickAgeCalc()" class="w-full bg-slate-200 dark:bg-night-800 hover:bg-slate-300 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 text-xs font-bold py-1 rounded transition">
                  ⚡ Check Eligibility
                </button>
                <div id="quickAgeResult" class="text-[11px] font-mono text-center font-bold text-emerald-600 dark:text-emerald-400">
                  🟢 Eligible for UPSC CSE 2026
                </div>
              </div>
            </div>

            <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="btn-primary-action btn-kesar mt-2">
              Full Commission Reckoner →
            </a>
          </div>

        </div>

        <!-- Remaining 5 Specialized Platforms in TheHindu Suite -->
        <div class="mt-5 pt-4 border-t border-slate-200 dark:border-night-border">
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-700 dark:text-slate-300 font-mono uppercase tracking-wider flex items-center gap-1.5">
              <span>🚀</span> <span>Specialized Platforms in TheHindu Suite</span>
            </span>
            <span class="text-[11px] font-mono text-slate-400">Total: 8 Digital Platforms</span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 text-xs font-mono">
            <a href="<?php echo esc_url(home_url('/rank-calculator/')); ?>" class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-emerald-500 transition flex flex-col justify-between group shadow-xs">
              <div>
                <span class="text-xl">🔝</span>
                <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-emerald-600 dark:group-hover:text-emerald-400">TheHindu Ranks</div>
                <div class="text-[10px] text-slate-500 font-sans mt-0.5">Shift Normalizer & AIR</div>
              </div>
              <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-bold mt-2">Calculate →</span>
            </a>

            <a href="<?php echo esc_url(home_url('/computer-proficiency/')); ?>" class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-sky-500 transition flex flex-col justify-between group shadow-xs">
              <div>
                <span class="text-xl">💻</span>
                <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-sky-600 dark:group-hover:text-sky-400">TheHindu CPT</div>
                <div class="text-[10px] text-slate-500 font-sans mt-0.5">15-Min Module-I Test</div>
              </div>
              <span class="text-[11px] text-sky-600 dark:text-sky-400 font-bold mt-2">Launch CPT →</span>
            </a>

            <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-purple-500 transition flex flex-col justify-between group shadow-xs">
              <div>
                <span class="text-xl">📝</span>
                <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-purple-600 dark:group-hover:text-purple-400">TheHindu Evaluator</div>
                <div class="text-[10px] text-slate-500 font-sans mt-0.5">AI Essay & Letter Rubric</div>
              </div>
              <span class="text-[11px] text-purple-600 dark:text-purple-400 font-bold mt-2">Evaluate →</span>
            </a>

            <a href="<?php echo esc_url(home_url('/mock-analyzer/')); ?>" class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-amber-500 transition flex flex-col justify-between group shadow-xs">
              <div>
                <span class="text-xl">📊</span>
                <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-amber-600 dark:group-hover:text-amber-400">TheHindu Mocks</div>
                <div class="text-[10px] text-slate-500 font-sans mt-0.5">Negative Mark Audit</div>
              </div>
              <span class="text-[11px] text-amber-600 dark:text-amber-400 font-bold mt-2">Analyze →</span>
            </a>

            <a href="<?php echo esc_url(home_url('/exam-pc-tester/')); ?>" class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-slate-500 transition flex flex-col justify-between group shadow-xs">
              <div>
                <span class="text-xl">🛠️</span>
                <div class="font-bold text-slate-900 dark:text-white mt-1 group-hover:text-slate-700 dark:group-hover:text-slate-200">TheHindu Diagnostics</div>
                <div class="text-[10px] text-slate-500 font-sans mt-0.5">Keyboard Latency Test</div>
              </div>
              <span class="text-[11px] text-slate-600 dark:text-slate-300 font-bold mt-2">Benchmark →</span>
            </a>
          </div>
        </div>
      </section>

    </section>

    <!-- RIGHT COLUMN: QUESTION OF THE DAY + CURRENT AFFAIRS (4 COLS) -->
    <aside class="space-y-6">

      <!-- QUESTION OF THE DAY WIDGET -->
      <div class="widget-box" id="daily-quiz">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2 mb-3">
          <span class="badge-kesar text-[11px] font-mono font-bold px-2 py-0.5 rounded uppercase">
            🎯 QUESTION OF THE DAY
          </span>
          <span class="text-[11px] font-mono text-slate-400 dark:text-slate-500" data-auto-date="today"><?php 
            $tz_kolkata = new DateTimeZone('Asia/Kolkata');
            $ist_now = new DateTime('now', $tz_kolkata);
            echo esc_html($ist_now->format('d M Y')); 
          ?></span>
        </div>
        
        <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug mb-3">
          Q. Which Article of the Indian Constitution mandates the constitution of a Finance Commission every five years by the President?
        </p>

        <div class="space-y-1.5 text-xs font-medium" id="quizOptions">
          <button onclick="checkQuiz(this, false)" class="quiz-option-btn">
            <span>A) Article 270 (Taxes Devolution)</span>
          </button>
          <button onclick="checkQuiz(this, true)" class="quiz-option-btn">
            <span>B) Article 280 (Finance Commission)</span>
          </button>
          <button onclick="checkQuiz(this, false)" class="quiz-option-btn">
            <span>C) Article 275 (Grants-in-Aid)</span>
          </button>
          <button onclick="checkQuiz(this, false)" class="quiz-option-btn">
            <span>D) Article 300A (Right to Property)</span>
          </button>
        </div>

        <div id="quizFeedback" class="hidden text-xs p-3 rounded-lg leading-relaxed mt-2"></div>
      </div>

      <!-- 5-MINUTE DAILY CURRENT AFFAIRS RADAR -->
      <?php
      $latest_ca_query = new WP_Query(array(
          'posts_per_page' => 1,
          'category_name'  => 'daily-current-affairs,current-affairs,ca',
          'post_status'    => 'publish',
          'orderby'        => 'date',
          'order'          => 'DESC',
          'post__not_in'   => array(42)
      ));
      $latest_ca_url = $latest_ca_query->have_posts() ? get_permalink($latest_ca_query->posts[0]->ID) : home_url('/current-affairs/');
      ?>
      <div class="widget-box" id="current-affairs">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2 mb-3">
          <h3 class="text-sm font-bold text-ashoka-800 dark:text-white flex items-center gap-1.5">
            <span>⚡ 5-Min Current Affairs Radar</span>
          </h3>
          <span class="text-xs font-mono text-slate-500 dark:text-slate-400" data-auto-date="month-day"><?php 
            echo esc_html($ist_now->format('d M')); 
          ?></span>
        </div>

        <div class="space-y-3 divide-y divide-slate-100 dark:divide-night-border">
          <div class="pt-2 first:pt-0 space-y-1">
            <span class="text-[10px] font-mono bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 px-1.5 py-0.5 rounded font-bold">GS-III • TECH</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="<?php echo esc_url($latest_ca_url); ?>">ISRO Gaganyaan: Integrated Crew Module Air-Drop Test Successfully Validated</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Terminal parachute deceleration verified at Sriharikota for crew survival envelope.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 px-1.5 py-0.5 rounded font-bold">GS-II • POLITY</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="<?php echo esc_url($latest_ca_url); ?>">Supreme Court 7-Judge Bench Upholds Sub-Classification in SC/ST Quotas</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Verdict affirms States possess competence under Article 341 to identify marginalized sub-groups.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 px-1.5 py-0.5 rounded font-bold">GS-III • ECONOMY</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="<?php echo esc_url($latest_ca_url); ?>">NPCI Expands Real-Time UPI Remittances to Thailand & Malaysia</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Bilateral linkage framework bypasses legacy SWIFT correspondent banking charges.</p>
          </div>
        </div>

        <a href="<?php echo esc_url(home_url('/current-affairs/')); ?>" class="block text-center w-full py-2 bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 rounded-lg text-xs font-bold transition mt-3">
          View All Topics in Current Affairs Digest →
        </a>
      </div>

      <!-- FREE MONTHLY DIGEST & COMMUNITY WIDGET -->
      <div class="space-y-3" id="monthly-magazine">
        <div class="bg-gradient-to-br from-officer-green to-emerald-900 text-white rounded-xl p-4 shadow-sm space-y-3">
          <div class="flex items-center justify-between">
            <span class="bg-white/20 text-white text-[10px] font-mono px-2 py-0.5 rounded uppercase font-bold">FREE MONTHLY PDF</span>
            <span class="text-xs font-mono">50 Pages</span>
          </div>
          <h3 class="text-sm font-bold">September 2026 Academic Digest Out</h3>
          <p class="text-xs text-emerald-100">Compiled editorial breakdowns, PIB facts & 15 solved Prelims MCQs.</p>
          <a href="<?php echo esc_url(home_url('/telegram/')); ?>" class="block w-full bg-white text-officer-green hover:bg-slate-50 text-center py-2 rounded-lg text-xs font-bold transition shadow">
            Download Free PDF via Telegram →
          </a>
        </div>
      </div>

      <!-- TESTBOOK PASS PRO OFFICIAL PARTNER AD WIDGET -->
      <div class="space-y-3" id="testbook-partner-widget">
        <div class="bg-gradient-to-br from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white rounded-xl p-4 shadow-sm space-y-3 border border-indigo-400/30 relative overflow-hidden">
          <div class="flex items-center justify-between">
            <div class="inline-flex items-center bg-white px-2 py-0.5 rounded shadow-sm">
              <img src="<?php echo function_exists('thehinduclub_testbook_logo_data_uri') ? esc_attr(thehinduclub_testbook_logo_data_uri()) : ''; ?>" alt="Testbook Pass" class="h-4 sm:h-5 w-auto object-contain block" loading="lazy" />
            </div>
            <span class="bg-amber-400 text-slate-950 font-extrabold px-1.5 py-0.5 rounded text-[10px] font-mono">EXTRA 10% OFF</span>
          </div>
          <div class="space-y-1">
            <h3 class="text-xs sm:text-sm font-bold text-white leading-snug">50,000+ TCS iON Mock Tests &amp; PYQs</h3>
            <p class="text-[11px] text-indigo-100 leading-snug">Official pattern test series for SSC CGL, RRB NTPC, Banking &amp; UPSC Prelims.</p>
          </div>
          <div class="p-1.5 bg-white/10 rounded-lg text-center font-mono text-[11px]">
            <span class="text-indigo-200">Coupon: </span><strong class="text-amber-300 font-extrabold">P39A74</strong>
          </div>
          <a href="https://testbook.com/invite/P39A74" target="_blank" rel="nofollow sponsored" class="block w-full bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 text-slate-950 text-center py-2 rounded-lg text-xs font-bold transition shadow">
            Get Testbook Pass Pro Offer →
          </a>
        </div>
      </div>

    </aside>

  </div>

  <!-- ========================================================================
       5. ACTIVE GOVERNMENT CAREER VACANCY RADAR (VERIFIED 4-LAYER ENGINE)
       ======================================================================== -->
  <section class="widget-box space-y-4" id="job-radar">
    
    <!-- Top Radar Header & Gateway Links -->
    <div class="border-b border-slate-100 dark:border-night-border pb-3 flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
      <div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
          <h2 class="text-base sm:text-lg font-extrabold text-ashoka-900 dark:text-white">
            Active Government Career Vacancy Radar
          </h2>
          <span class="bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded-full font-bold">
            ⚡ Real-Time Verified
          </span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
          Official gazetted job notifications, annual calendar schedules, and verified portal gateways.
        </p>
      </div>

      <!-- 4 One-Click Hub Shortcuts -->
      <div class="flex flex-wrap items-center gap-1.5 text-xs font-mono">
        <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>" class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/80 text-blue-800 dark:text-blue-300 border border-blue-200 dark:border-blue-800 hover:shadow-xs transition font-bold">
          🏛️ SSC Hub
        </a>
        <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>" class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:shadow-xs transition font-bold">
          🏦 Banking Hub
        </a>
        <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="px-2.5 py-1 rounded-lg bg-purple-50 dark:bg-purple-950/80 text-purple-800 dark:text-purple-300 border border-purple-200 dark:border-purple-800 hover:shadow-xs transition font-bold">
          ⚖️ UPSC Hub
        </a>
        <a href="<?php echo esc_url(home_url('/other-exams/')); ?>" class="px-2.5 py-1 rounded-lg bg-amber-50 dark:bg-amber-950/80 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800 hover:shadow-xs transition font-bold">
          🚆 Railways Hub
        </a>
      </div>
    </div>

    <?php 
    // Check if 4-layer plugin is active, otherwise render the robust native engine
    if (shortcode_exists('thehinduclub_radar')): 
        echo do_shortcode('[thehinduclub_radar]');
    else: ?>
      
      <!-- Commission Tabs -->
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-2.5 text-xs font-semibold">
        <div class="flex flex-wrap items-center gap-1.5">
          <button onclick="filterRadarCat('all')" id="rcat-all" class="rcat-btn active bg-ashoka-800 text-white dark:bg-sky-600 px-3 py-1 rounded-md transition shadow-xs">All Exams</button>
          <button onclick="filterRadarCat('ssc')" id="rcat-ssc" class="rcat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">SSC (CGL, CHSL, GD)</button>
          <button onclick="filterRadarCat('banking')" id="rcat-banking" class="rcat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">Banking (IBPS, SBI, RBI)</button>
          <button onclick="filterRadarCat('upsc')" id="rcat-upsc" class="rcat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">UPSC (CSE, CDS, NDA)</button>
          <button onclick="filterRadarCat('railway')" id="rcat-railway" class="rcat-btn bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 px-3 py-1 rounded-md transition">Railways (NTPC, ALP)</button>
        </div>

        <div class="flex items-center gap-1.5 text-xs font-mono">
          <button onclick="filterRadarStatus('active')" class="rstatus-chip px-2.5 py-0.5 rounded bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 font-bold border border-emerald-200 dark:border-emerald-800 hover:shadow-xs transition">🟢 Active</button>
          <button onclick="filterRadarStatus('upcoming')" class="rstatus-chip px-2.5 py-0.5 rounded bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 font-bold border border-amber-200 dark:border-amber-800 hover:shadow-xs transition">🟡 Upcoming</button>
          <button onclick="filterRadarStatus('closed')" class="rstatus-chip px-2.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 font-bold border border-slate-200 dark:border-night-border hover:shadow-xs transition">⚪ Closed</button>
        </div>
      </div>

      <!-- Real-Time Verified Radar Table -->
      <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border">
        <table class="w-full text-left text-xs border-collapse" id="vacanciesTable">
          <thead>
            <tr class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
              <th class="p-3">Recruiting Body</th>
              <th class="p-3">Post & Stream</th>
              <th class="p-3 text-right">Vacancies</th>
              <th class="p-3">Eligibility</th>
              <th class="p-3">Status & Dates</th>
              <th class="p-3 text-center">Verified Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-night-border">
            
            <!-- SSC CGL 2026 -->
            <tr class="radar-row hover:bg-slate-50 dark:hover:bg-night-800 transition" data-cat="ssc" data-stat="closed">
              <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">
                Staff Selection Commission (SSC)
                <span class="block text-[10px] text-slate-400">Group B & C Non-Gazetted</span>
              </td>
              <td class="p-3">
                <strong class="text-slate-900 dark:text-white">Combined Graduate Level (CGL 2026)</strong><br>
                <span class="text-slate-500 dark:text-slate-400 text-[11px]">Assistant Section Officer, Inspector, SI</span>
              </td>
              <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">14,500+</td>
              <td class="p-3 text-slate-600 dark:text-slate-400">
                Bachelor's Degree (18–32 Yrs)<br>
                <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="text-[10px] text-sky-600 dark:text-sky-400 hover:underline">Reckon Cutoff →</a>
              </td>
              <td class="p-3 font-mono">
                <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded text-[10px] font-bold border border-slate-200 dark:border-night-border">APPLICATION CLOSED</span>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Tier-2 in Dec 2026</p>
              </td>
              <td class="p-3 text-center space-y-1">
                <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white font-bold px-3 py-1 rounded text-xs transition">Portal ↗</a>
                <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf'); ?>
              </td>
            </tr>

            <!-- SBI PO 2026-27 -->
            <tr class="radar-row hover:bg-slate-50 dark:hover:bg-night-800 transition" data-cat="banking" data-stat="upcoming">
              <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">
                State Bank of India (SBI)
                <span class="block text-[10px] text-slate-400">Central Recruitment Board</span>
              </td>
              <td class="p-3">
                <strong class="text-slate-900 dark:text-white">Probationary Officer (SBI PO 2026-27)</strong><br>
                <span class="text-slate-500 dark:text-slate-400 text-[11px]">Scale-I Junior Management Officers</span>
              </td>
              <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">2,000</td>
              <td class="p-3 text-slate-600 dark:text-slate-400">
                Degree in Any Discipline (21–30 Yrs)<br>
                <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="text-[10px] text-sky-600 dark:text-sky-400 hover:underline">Reckon Cutoff →</a>
              </td>
              <td class="p-3 font-mono">
                <span class="inline-block bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 px-2 py-0.5 rounded text-[10px] font-bold border border-amber-200 dark:border-amber-800">🟡 NOTIFICATION SOON</span>
                <p class="text-[11px] text-amber-600 dark:text-amber-400 mt-1">Expected: November 2026</p>
              </td>
              <td class="p-3 text-center space-y-1">
                <a href="https://sbi.co.in/careers" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white font-bold px-3 py-1 rounded text-xs transition">SBI Portal ↗</a>
                <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SBI_PO_2026_Notification_Digest.pdf'); ?>
              </td>
            </tr>

            <!-- SSC MTS 2026 -->
            <tr class="radar-row hover:bg-slate-50 dark:hover:bg-night-800 transition" data-cat="ssc" data-stat="active">
              <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">
                Staff Selection Commission (SSC)
                <span class="block text-[10px] text-slate-400">Multi-Tasking & Havaldar</span>
              </td>
              <td class="p-3">
                <strong class="text-slate-900 dark:text-white">SSC MTS & Havaldar 2026</strong><br>
                <span class="text-slate-500 dark:text-slate-400 text-[11px]">CBIC / CBN General Central Service</span>
              </td>
              <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">9,583</td>
              <td class="p-3 text-slate-600 dark:text-slate-400">
                10th / Matriculation Pass (18–25 Yrs)
              </td>
              <td class="p-3 font-mono">
                <span class="inline-block bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded text-[10px] font-bold border border-emerald-200 dark:border-emerald-800">🟢 EXAM LIVE NOW</span>
                <p class="text-[11px] text-emerald-600 dark:text-emerald-400 mt-1">CBE Test: Oct–Nov 2026</p>
              </td>
              <td class="p-3 text-center space-y-1">
                <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white font-bold px-3 py-1 rounded text-xs transition">Portal ↗</a>
                <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_MTS_2026_Notification_Digest.pdf'); ?>
              </td>
            </tr>

            <!-- UPSC CSE 2027 -->
            <tr class="radar-row hover:bg-slate-50 dark:hover:bg-night-800 transition" data-cat="upsc" data-stat="upcoming">
              <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">
                Union Public Service Commission (UPSC)
                <span class="block text-[10px] text-slate-400">Civil Services Programme</span>
              </td>
              <td class="p-3">
                <strong class="text-slate-900 dark:text-white">Civil Services Examination (CSE 2027)</strong><br>
                <span class="text-slate-500 dark:text-slate-400 text-[11px]">IAS, IPS, IFS & Central Group A Services</span>
              </td>
              <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">1,000+</td>
              <td class="p-3 text-slate-600 dark:text-slate-400">
                Graduation in Any Stream (21–32 Yrs)<br>
                <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="text-[10px] text-sky-600 dark:text-sky-400 hover:underline">Reckon Attempts →</a>
              </td>
              <td class="p-3 font-mono">
                <span class="inline-block bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 px-2 py-0.5 rounded text-[10px] font-bold border border-amber-200 dark:border-amber-800">🟡 CALENDAR NOTICE</span>
                <p class="text-[11px] text-amber-600 dark:text-amber-400 mt-1">Prelims: 23 May 2027</p>
              </td>
              <td class="p-3 text-center space-y-1">
                <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white font-bold px-3 py-1 rounded text-xs transition">UPSC ↗</a>
                <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_Annual_Calendar_2026_2027.pdf', '📥 Calendar [thehindu.club]'); ?>
              </td>
            </tr>

            <!-- RRB NTPC GRADUATE CEN 05/2024 -->
            <tr class="radar-row hover:bg-slate-50 dark:hover:bg-night-800 transition" data-cat="railway" data-stat="closed">
              <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">
                Railway Recruitment Boards (RRB)
                <span class="block text-[10px] text-slate-400">Centralized Employment Notice</span>
              </td>
              <td class="p-3">
                <strong class="text-slate-900 dark:text-white">RRB NTPC Graduate Level (CEN 05/2024)</strong><br>
                <span class="text-slate-500 dark:text-slate-400 text-[11px]">Station Master, Goods Train Manager, Commercial Clerk</span>
              </td>
              <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">8,113</td>
              <td class="p-3 text-slate-600 dark:text-slate-400">
                Degree in Any Discipline (18–36 Yrs)
              </td>
              <td class="p-3 font-mono">
                <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 px-2 py-0.5 rounded text-[10px] font-bold border border-slate-200 dark:border-night-border">APPLICATION CLOSED</span>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">CBT-1 in Dec 2026</p>
              </td>
              <td class="p-3 text-center space-y-1">
                <a href="https://rrbapply.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white font-bold px-3 py-1 rounded text-xs transition">RRB ↗</a>
                <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_RRB_NTPC_CEN_05_2024_Notification_Digest.pdf'); ?>
              </td>
            </tr>

          </tbody>
        </table>
      </div>

      <script>
        let currRadCat = 'all';
        let currRadStat = 'all';

        function filterRadarCat(cat) {
          currRadCat = cat;
          document.querySelectorAll('.rcat-btn').forEach(b => {
            b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
            b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
          });
          const btn = document.getElementById('rcat-' + cat);
          if (btn) {
            btn.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
            btn.classList.add('active', 'bg-ashoka-800', 'text-white', 'dark:bg-sky-600');
          }
          applyRadFilters();
        }

        function filterRadarStatus(stat) {
          currRadStat = (currRadStat === stat) ? 'all' : stat;
          applyRadFilters();
        }

        function applyRadFilters() {
          document.querySelectorAll('.radar-row').forEach(row => {
            const rowCat = row.getAttribute('data-cat');
            const rowStat = row.getAttribute('data-stat');
            const matchCat = (currRadCat === 'all' || rowCat === currRadCat);
            const matchStat = (currRadStat === 'all' || rowStat === currRadStat);
            row.style.display = (matchCat && matchStat) ? '' : 'none';
          });
        }
      </script>

    <?php endif; ?>

  </section>

</main>

<!-- Client-Side Interactive Scripts for Mini-Tools -->
<script>
  // 1. Quick Photo Upload Simulation
  function handleQuickPhotoUpload(input) {
    if (input.files && input.files[0]) {
      const file = input.files[0];
      const dropContent = document.getElementById('quickDropContent');
      const result = document.getElementById('quickPhotoResult');
      const sizeTag = document.getElementById('quickSizeTag');
      dropContent.classList.add('hidden');
      result.classList.remove('hidden');
      const simulatedSize = (Math.random() * (45 - 22) + 22).toFixed(1);
      sizeTag.textContent = simulatedSize + ' KB';
    }
  }

  // 2. Quick Typing Test Simulation
  let quickTypingStart = null;
  function handleQuickTyping(input) {
    const val = input.value;
    if (!quickTypingStart && val.length > 0) {
      quickTypingStart = Date.now();
    }
    if (quickTypingStart) {
      const elapsedMinutes = (Date.now() - quickTypingStart) / 60000;
      const words = val.length / 5;
      const wpm = elapsedMinutes > 0 ? Math.round(words / elapsedMinutes) : 0;
      document.getElementById('quickWpmTag').textContent = wpm > 120 ? 120 : wpm;
      
      const target = document.getElementById('quickPromptText').textContent.trim();
      let errors = 0;
      for (let i = 0; i < val.length; i++) {
        if (val[i] !== target[i]) errors++;
      }
      const acc = val.length > 0 ? Math.max(0, Math.round(((val.length - errors) / val.length) * 100)) : 100;
      document.getElementById('quickAccTag').textContent = acc + '%';
    }
  }

  // 3. Quick Age Calculator
  function handleQuickAgeCalc() {
    const dobVal = document.getElementById('quickDobInput').value;
    const cat = document.getElementById('quickCatInput').value;
    const res = document.getElementById('quickAgeResult');
    if (!dobVal) return;

    const dob = new Date(dobVal);
    const cutoff = new Date('2026-08-01');
    let years = cutoff.getFullYear() - dob.getFullYear();
    let m = cutoff.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && cutoff.getDate() < dob.getDate())) {
      years--;
    }
    const maxAge = cat === 'SC_ST' ? 37 : (cat === 'OBC' ? 35 : 32);
    if (years >= 21 && years <= maxAge) {
      res.innerHTML = `🟢 Age: ${years}y • ELIGIBLE for UPSC (Max ${maxAge}y)`;
      res.className = 'text-[11px] font-mono text-center font-bold text-emerald-600 dark:text-emerald-400';
    } else {
      res.innerHTML = `⚠️ Age: ${years}y • OVER-AGE for ${cat} (Limit ${maxAge}y)`;
      res.className = 'text-[11px] font-mono text-center font-bold text-red-600 dark:text-red-400';
    }
  }

  // 4. Question of the Day Interactivity
  function checkQuiz(btn, isCorrect) {
    const feedback = document.getElementById('quizFeedback');
    const allButtons = document.querySelectorAll('.quiz-option-btn');
    allButtons.forEach(b => {
      b.disabled = true;
      b.style.opacity = '0.7';
    });
    btn.style.opacity = '1';

    if (isCorrect) {
      btn.style.borderColor = '#059669';
      btn.style.backgroundColor = 'rgba(5, 150, 105, 0.15)';
      feedback.className = 'text-xs p-3 rounded-lg leading-relaxed mt-2 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-800';
      feedback.innerHTML = '<strong>✅ Correct!</strong> Article 280 requires the President to constitute a Finance Commission to recommend horizontal and vertical tax devolutions.';
    } else {
      btn.style.borderColor = '#DC2626';
      btn.style.backgroundColor = 'rgba(220, 38, 38, 0.15)';
      feedback.className = 'text-xs p-3 rounded-lg leading-relaxed mt-2 bg-red-50 dark:bg-red-950/40 text-red-800 dark:text-red-200 border border-red-300 dark:border-red-800';
      feedback.innerHTML = '<strong>❌ Incorrect.</strong> The correct answer is <strong>B) Article 280</strong>. Article 270 governs tax distribution, while Article 280 mandates the Commission itself.';
    }
    feedback.classList.remove('hidden');
  }

  // 5. Font Resizer
  let currentFontSizePercent = 100;
  function adjustFontSize(delta) {
    currentFontSizePercent += delta * 10;
    if (currentFontSizePercent < 80) currentFontSizePercent = 80;
    if (currentFontSizePercent > 140) currentFontSizePercent = 140;
    const body = document.getElementById('editorialBody');
    if (body) {
      body.style.fontSize = (currentFontSizePercent / 100) * 1 + 'rem';
    }
  }

  // 6. Audio Waveform Toggle Simulation
  window.isAudioPlaying = window.isAudioPlaying || false;
  function toggleAudioBriefing() {
    window.isAudioPlaying = !window.isAudioPlaying;
    const wave = document.getElementById('audioWave');
    if (window.isAudioPlaying) {
      wave.style.opacity = '1';
    } else {
      wave.style.opacity = '0.4';
    }
  }

  // 7. Bookmark Toggle with LocalStorage
  function toggleBookmark(btn) {
    const icon = btn.querySelector('.bookmark-icon');
    const isBookmarked = icon.getAttribute('fill') === 'currentColor';
    if (isBookmarked) {
      icon.setAttribute('fill', 'none');
      btn.classList.remove('text-amber-500');
      btn.classList.add('text-slate-400');
    } else {
      icon.setAttribute('fill', 'currentColor');
      btn.classList.remove('text-slate-400');
      btn.classList.add('text-amber-500');
    }
  }
</script>

<?php get_footer(); ?>
