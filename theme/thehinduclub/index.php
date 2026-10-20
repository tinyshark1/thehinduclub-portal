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
  <section class="stream-filter-bar transition-colors" id="studyDeskBar">
    <div>
      <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">Personalize Your Study Desk</span>
      <h2 class="text-base font-bold text-ashoka-800 dark:text-white" id="modeHeadline">What are you preparing for today?</h2>
    </div>
    
    <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-lg border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="examTabs">
      <button type="button" onclick="switchExamMode('all')" class="tab-btn-pill active" id="tab-all">🌟 All Streams</button>
      <button type="button" onclick="switchExamMode('upsc')" class="tab-btn-pill" id="tab-upsc">🏛️ UPSC & State PSC</button>
      <button type="button" onclick="switchExamMode('ssc')" class="tab-btn-pill" id="tab-ssc">⚡ SSC & Railways</button>
      <button type="button" onclick="switchExamMode('banking')" class="tab-btn-pill" id="tab-banking">🏦 Banking (SBI / IBPS)</button>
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
      <button type="button" onclick="switchExamMode('all')" class="text-slate-500 hover:text-slate-800 dark:hover:text-white font-mono text-[11px] underline">
        Reset to All Streams
      </button>
    </div>
  </div>

  <script>
    // Immediate early-bound switchExamMode function
    window.switchExamMode = function(mode, showFeedback) {
      if (typeof showFeedback === 'undefined') showFeedback = true;
      mode = (mode || 'all').toLowerCase();
      if (!['all', 'upsc', 'ssc', 'banking'].includes(mode)) mode = 'all';

      // 1. Highlight tab button
      var allTabs = document.querySelectorAll('#examTabs .tab-btn-pill, .tab-btn');
      for (var i = 0; i < allTabs.length; i++) {
        allTabs[i].classList.remove('active');
      }
      var activeBtn = document.getElementById('tab-' + mode);
      if (activeBtn) activeBtn.classList.add('active');

      // 2. Update Headline & Feedback Banner
      var banner = document.getElementById('streamFeedbackBanner');
      var icon = document.getElementById('streamFeedbackIcon');
      var title = document.getElementById('streamFeedbackTitle');
      var desc = document.getElementById('streamFeedbackDesc');
      var hubLink = document.getElementById('streamHubLink');
      var headline = document.getElementById('modeHeadline');

      var streamName = 'All Streams';

      if (mode === 'all') {
        if (banner) banner.classList.add('hidden');
        if (headline) headline.innerText = 'What are you preparing for today?';
      } else {
        if (banner) banner.classList.remove('hidden');
        if (mode === 'upsc') {
          streamName = 'UPSC Civil Services & State PSC';
          if (icon) icon.innerText = '🏛️';
          if (title) title.innerText = 'Personalized Study Desk: UPSC Civil Services & State PSC';
          if (desc) desc.innerText = 'GS Paper I–IV syllabus matrix, Daily Editorial breakdown & Mains model answer blueprints prioritized.';
          if (hubLink) {
            hubLink.href = '<?php echo esc_url(home_url('/upsc-exams/')); ?>';
            hubLink.innerText = 'Open UPSC Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for UPSC & State PSC';
        } else if (mode === 'ssc') {
          streamName = 'SSC & Railways Central Hub';
          if (icon) icon.innerText = '⚡';
          if (title) title.innerText = 'Personalized Study Desk: SSC & Railways Central Hub';
          if (desc) desc.innerText = 'SSC CGL Tier-2 Architecture & Polity Vault, DEST typing simulators & photo resizer prioritized.';
          if (hubLink) {
            hubLink.href = '<?php echo esc_url(home_url('/ssc-exams/')); ?>';
            hubLink.innerText = 'Open SSC Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for SSC & Railways';
        } else if (mode === 'banking') {
          streamName = 'Banking & Insurance Hub';
          if (icon) icon.innerText = '🏦';
          if (title) title.innerText = 'Personalized Study Desk: Banking & Insurance Hub';
          if (desc) desc.innerText = 'RBI Monetary Policy, PSL targets, Descriptive letter & essay simulators prioritized.';
          if (hubLink) {
            hubLink.href = '<?php echo esc_url(home_url('/banking-exams/')); ?>';
            hubLink.innerText = 'Open Banking Central Hub →';
          }
          if (headline) headline.innerText = 'Preparing for Banking (SBI / IBPS)';
        }
      }

      // 3. Switch Core Study Decks
      var streamPanels = {
        all: document.getElementById('deck-stream-all'),
        upsc: document.getElementById('deck-stream-upsc'),
        ssc: document.getElementById('deck-stream-ssc'),
        banking: document.getElementById('deck-stream-banking')
      };
      Object.keys(streamPanels).forEach(function(key) {
        var el = streamPanels[key];
        if (el) {
          if (key === mode) {
            el.classList.remove('hidden');
            el.classList.remove('animate-streamFadeIn', 'animate-streamFlash');
            void el.offsetWidth;
            el.classList.add('animate-streamFlash');
          } else {
            el.classList.add('hidden');
          }
        }
      });

      // 4. Switch Question of the Day & 5-Min Radar
      var targetRightStream = (mode === 'all') ? 'upsc' : mode;
      var quizPanels = {
        upsc: document.getElementById('quiz-panel-upsc'),
        ssc: document.getElementById('quiz-panel-ssc'),
        banking: document.getElementById('quiz-panel-banking')
      };
      Object.keys(quizPanels).forEach(function(key) {
        var el = quizPanels[key];
        if (el) {
          if (key === targetRightStream) {
            el.classList.remove('hidden');
            el.classList.remove('animate-streamFadeIn', 'animate-streamFlash');
            void el.offsetWidth;
            el.classList.add('animate-streamFlash');
          } else {
            el.classList.add('hidden');
          }
        }
      });

      var radarPanels = {
        upsc: document.getElementById('radar-panel-upsc'),
        ssc: document.getElementById('radar-panel-ssc'),
        banking: document.getElementById('radar-panel-banking')
      };
      Object.keys(radarPanels).forEach(function(key) {
        var el = radarPanels[key];
        if (el) {
          if (key === targetRightStream) {
            el.classList.remove('hidden');
            el.classList.remove('animate-streamFadeIn', 'animate-streamFlash');
            void el.offsetWidth;
            el.classList.add('animate-streamFlash');
          } else {
            el.classList.add('hidden');
          }
        }
      });

      var qBadge = document.getElementById('quizStreamBadge');
      if (qBadge) {
        if (mode === 'ssc') qBadge.innerText = '🎯 QUESTION OF THE DAY • SSC & RAILWAYS';
        else if (mode === 'banking') qBadge.innerText = '🎯 QUESTION OF THE DAY • BANKING';
        else qBadge.innerText = '🎯 QUESTION OF THE DAY • UPSC & STATE PSC';
      }

      var rTag = document.getElementById('radarStreamTag');
      if (rTag) {
        if (mode === 'ssc') rTag.innerText = 'SSC & RAILWAYS RADAR';
        else if (mode === 'banking') rTag.innerText = 'BANKING RADAR';
        else if (mode === 'upsc') rTag.innerText = 'UPSC RADAR';
        else rTag.innerText = 'ALL STREAMS';
      }

      // 5. Toast Feedback
      if (showFeedback && typeof showToast === 'function') {
        var iconMap = { all: '🌟', upsc: '🏛️', ssc: '⚡', banking: '🏦' };
        showToast((iconMap[mode] || '✓') + ' Switched to ' + streamName + '!');
      }

      // 6. Sticky Persistence (localStorage + URL hash)
      try {
        localStorage.setItem('thc_preferred_stream', mode);
        if (window.history && window.history.replaceState) {
          var newHash = (mode === 'all') ? '' : ('#' + mode);
          window.history.replaceState(null, null, window.location.pathname + window.location.search + newHash);
        }
      } catch(e) {}
    };

    // Auto-initialize from URL hash or localStorage immediately
    (function() {
      try {
        var hash = (window.location.hash || '').replace('#', '').toLowerCase();
        var saved = localStorage.getItem('thc_preferred_stream');
        var initial = hash || saved || 'all';
        if (['all', 'upsc', 'ssc', 'banking'].includes(initial)) {
          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
              window.switchExamMode(initial, false);
            });
          } else {
            window.switchExamMode(initial, false);
          }
        }
      } catch(e) {}
    })();
  </script>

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

    <!-- LEFT COLUMN: TODAY'S MASTER EDITORIAL & MULTI-STREAM STUDY DECKS (8 COLS) -->
    <section class="space-y-6" id="editorial-analysis">
      
            <!-- ====================================================================
           STREAM 0: ALL STREAMS MASTER GATEWAY (DEFAULT UNIFIED STUDY DESK)
           ==================================================================== -->
      <div id="deck-stream-all" class="stream-panel animate-streamFadeIn space-y-6">
        
        <!-- UNIFIED NATIONAL EDITORIAL HERO CARD -->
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
              <article class="card-hero-editorial">
                <!-- Meta Header -->
                <div class="hero-meta-bar">
                  <div class="flex items-center gap-2">
                    <span class="pill-syllabus gs2">
                      🌟 ALL STREAMS DAILY EDITORIAL
                    </span>
                    <span class="text-xs font-mono text-slate-500 dark:text-slate-400">🗓️ <?php echo get_the_date('d M Y'); ?></span>
                    <span class="hidden sm:inline text-xs font-mono text-slate-400">•</span>
                    <span class="hidden sm:inline text-xs font-mono text-slate-500 dark:text-slate-400">⏱️ Multi-Exam Briefing</span>
                  </div>

                  <div class="flex items-center gap-2">
                    <button onclick="adjustFontSize(-1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Decrease font size">A-</button>
                    <button onclick="adjustFontSize(1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Increase font size">A+</button>
                    <button onclick="toggleAudioBriefing()" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 px-2.5 py-1 rounded text-xs font-bold border border-slate-200 dark:border-night-border">
                      <span id="audioWaveAll" class="flex items-end gap-0.5 h-3">
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-1"></span>
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-2"></span>
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-3"></span>
                      </span>
                      <span>Audio</span>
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
                  <span class="pill-syllabus gs2">🏛️ UPSC GS-II &amp; III</span>
                  <span class="pill-syllabus bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300">⚡ SSC CGL Tier-2 GK</span>
                  <span class="pill-syllabus bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-300">🏦 Banking &amp; Financial Awareness</span>
                  <span class="pill-syllabus bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300">🚆 Railways RRB NTPC</span>
                </div>

                <!-- Broadsheet Excerpt -->
                <div class="hero-summary-box text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans">
                  <?php the_excerpt(); ?>
                </div>

                <!-- Action CTAs -->
                <div class="hero-actions-bar">
                  <a href="<?php the_permalink(); ?>" class="btn-primary-action btn-blue inline-flex items-center justify-center gap-2 max-w-xs">
                    <span>Read Complete Editorial Breakdown</span>
                    <span>→</span>
                  </a>
                  <div class="flex items-center gap-3 text-xs">
                    <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="text-amber-600 dark:text-amber-400 font-bold hover:underline">
                      🎯 Attempt 88 CBT Mocks
                    </a>
                    <span class="text-slate-400">•</span>
                    <a href="<?php echo esc_url(home_url('/quiz/?view=resources')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">
                      📚 Sovereign Resource Centre
                    </a>
                  </div>
                </div>
              </article>
            <?php endwhile;
            wp_reset_postdata();
        endif; ?>

        <!-- TRI-STREAM INTERACTIVE SPOTLIGHT GATEWAYS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          
          <!-- UPSC Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-kesar-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-kesar-200 dark:border-amber-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">🏛️</span>
                <span class="text-[10px] font-mono font-bold text-kesar-700 dark:text-amber-400 uppercase bg-kesar-100 dark:bg-kesar-950 px-2 py-0.5 rounded">215 Days to Prelims</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">UPSC &amp; State PSC Desk</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                Daily GS Papers I–IV synthesis, bare act citations, climate jurisprudence under Art 21, and Gazetted Officer verdicts.
              </p>
            </div>
            <button onclick="switchExamMode('upsc')" class="w-full py-2.5 px-3 bg-ashoka-900 hover:bg-ashoka-800 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to UPSC Desk</span>
              <span>→</span>
            </button>
          </div>

          <!-- SSC Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-emerald-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-emerald-200 dark:border-emerald-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">⚡</span>
                <span class="text-[10px] font-mono font-bold text-emerald-700 dark:text-emerald-400 uppercase bg-emerald-100 dark:bg-emerald-950 px-2 py-0.5 rounded">Tier-2: 58 Days</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">SSC &amp; Railways Hub</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                Indian Architecture &amp; Temple Orders (Vesara, Nagara, Hoysala), Art 243 Local Governance, and 100 Golden Grammar Rules.
              </p>
            </div>
            <button onclick="switchExamMode('ssc')" class="w-full py-2.5 px-3 bg-officer-green hover:bg-emerald-600 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to SSC Desk</span>
              <span>→</span>
            </button>
          </div>

          <!-- Banking Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-indigo-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-indigo-200 dark:border-indigo-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">🏦</span>
                <span class="text-[10px] font-mono font-bold text-indigo-700 dark:text-indigo-400 uppercase bg-indigo-100 dark:bg-indigo-950 px-2 py-0.5 rounded">SBI PO Active</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">Banking &amp; Insurance Desk</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                RBI Monetary Corridor (Repo, Uncollateralized SDF, MSF), Priority Sector Lending 40% targets, and Descriptive Letter/Essay rubrics.
              </p>
            </div>
            <button onclick="switchExamMode('banking')" class="w-full py-2.5 px-3 bg-indigo-800 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to Banking Desk</span>
              <span>→</span>
            </button>
          </div>

        </div>

        <!-- SOVEREIGN COMPENDIUMS QUICK DOWNLOADS BAR -->
        <div class="p-4 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-xs space-y-3">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
            <div class="flex items-center gap-2">
              <span class="text-lg">📥</span>
              <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white font-cinzel">
                Official Sovereign Compendiums (Rewritten &amp; Verified)
              </h4>
            </div>
            <span class="text-[10px] font-mono text-emerald-600 font-bold uppercase">100% Free Downloads</span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-[11px] font-mono">
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_UPSC_Prelims_Mains_Editorial_Compendium_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-kesar-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🏛️ UPSC GS-1-4</strong>
              <span class="text-[9px] text-slate-500">Mains &amp; Prelims PDF</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-emerald-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">⚡ SSC GS Vault</strong>
              <span class="text-[9px] text-slate-500">Architecture &amp; Art</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Advance_Maths_Formula_Vault_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-blue-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">📐 Advance Maths</strong>
              <span class="text-[9px] text-slate-500">Algebra &amp; Geometry</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-indigo-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🏦 Banking Dossier</strong>
              <span class="text-[9px] text-slate-500">RBI &amp; PSL Targets</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Railway_General_Science_Master_Dossier_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-amber-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🚆 Railway Science</strong>
              <span class="text-[9px] text-slate-500">Physics, Chem &amp; Bio</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_100_Golden_Rules_English_Grammar_Mastery_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-rose-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">📖 100 Grammar Rules</strong>
              <span class="text-[9px] text-slate-500">Error Detection PDF</span>
            </a>
          </div>
        </div>

      </div>

      <!-- STREAM 1: UPSC & STATE PSC DEDICATED STUDY DECK -->
      <div id="deck-stream-upsc" class="stream-panel hidden animate-streamFadeIn space-y-6">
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
      </div>

      <!-- ====================================================================
           STREAM 2: SSC CGL TIER-2 & RRB NTPC MASTER STUDY DECK
           ==================================================================== -->
      <div id="deck-stream-ssc" class="stream-panel hidden animate-streamFadeIn space-y-6">
        <article class="card-hero-editorial border-2 border-emerald-500/30 dark:border-emerald-600/40">
          
          <!-- Meta Header -->
          <div class="hero-meta-bar">
            <div class="flex items-center gap-2">
              <span class="pill-syllabus bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700">
                ⚡ SSC CGL TIER-2 &amp; RRB NTPC GA VAULT
              </span>
              <span class="text-xs font-mono text-slate-500 dark:text-slate-400">🗓️ <?php 
                $tz_kolkata = new DateTimeZone('Asia/Kolkata');
                $ist_now = new DateTime('now', $tz_kolkata);
                echo esc_html($ist_now->format('d M Y')); 
              ?></span>
              <span class="hidden sm:inline text-xs font-mono text-slate-400">•</span>
              <span class="hidden sm:inline text-xs font-mono text-slate-500 dark:text-slate-400">⏱️ High-Yield Synthesis</span>
            </div>

            <div class="flex items-center gap-2">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 rounded text-xs font-bold font-mono transition shadow-xs">
                <span>📥 Free Master PDF</span>
              </a>
            </div>
          </div>

          <!-- Main Headline -->
          <h1 class="hero-title">
            <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>">
              Indian Architecture, Temple Orders (Nagara, Dravida, Vesara) &amp; Local Self-Governance (Part IX/IXA) Master Dossier
            </a>
          </h1>

          <!-- Syllabus Mapping Tags -->
          <div class="hero-syllabus-pills">
            <span class="pill-syllabus bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300">🏛️ Mauryan Art &amp; Sarnath Pillar</span>
            <span class="pill-syllabus bg-purple-100 dark:bg-purple-950 text-purple-800 dark:text-purple-300">🛕 Kalinga Rekha Deula &amp; Hoysala Stellate</span>
            <span class="pill-syllabus bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300">⚖️ Art. 243X Municipal Tax Powers</span>
            <span class="pill-syllabus bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300">🎯 50 Solved PYQs Available</span>
          </div>

          <!-- Summary Matrix -->
          <div class="hero-summary-box text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans space-y-3">
            <p>
              <strong>1. Mauryan Sculptures &amp; Sarnath Capital:</strong> Crafted from buff-colored Chunar sandstone. The Didarganj Yakshini exemplifies secular court craftsmanship featuring the famous mirror-like <em>Mauryan Polish</em>. Sarnath's abacus features the Lion, Elephant, Bull, and Horse separated by 24-spoked wheels, bearing the National Motto <em>Satyameva Jayate</em> (Mundaka Upanishad).
            </p>
            <p>
              <strong>2. Classical Temple Typologies Matrix:</strong>
              <br/>• <strong>Nagara Style (North):</strong> Curvilinear beehive <em>Shikhara</em> crowned by ribbed <em>Amalaka</em> and <em>Kalasha</em>. Notable sub-schools include Odisha (Lingaraja &amp; Konark Sun Temple with <em>Rekha Deula</em> sanctum and <em>Jagamohana</em> assembly hall), Khajuraho (<em>Panchayatana</em> layout on high <em>Jagati</em> plinth), and Solanki (Modhera Sun Temple with <em>Surya Kund</em> stepwell).
              <br/>• <strong>Dravida Style (South):</strong> Stepped pyramidal <em>Vimana</em> over the sanctum, colossal entrance gateways (<em>Gopurams</em>) towering higher than the sanctum, and mandatory temple tanks (<em>Kalyani</em>). Masterpiece: Brihadisvara Temple at Thanjavur (Chola King Rajaraja I).
              <br/>• <strong>Vesara Order (Deccan Hybrid):</strong> Fusion of Nagara curvilinear spires and Dravidian tiers, perfected by the Hoysalas (Belur &amp; Halebidu) using chloritic schist soapstone on star-shaped (<em>stellate</em>) ground plans (UNESCO World Heritage Site 2023).
            </p>
            <p>
              <strong>3. Local Self-Government Constitutional Code:</strong>
              <br/>• <strong>Article 243X:</strong> Empowers Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees authorized by the State Legislature.
              <br/>• <strong>Article 243I / 243Y:</strong> State Finance Commission appointed every 5 years by the Governor.
              <br/>• <strong>Article 243K / 243ZA:</strong> Independent State Election Commission for Panchayats and ULBs.
            </p>
          </div>

          <!-- Gazetted Officer's Verdict Ribbon -->
          <div class="hero-verdict-ribbon">
            <div class="flex items-center gap-2 mb-1 font-mono text-xs uppercase font-bold text-officer-green dark:text-emerald-400">
              <span>⚡ SSC CGL Tier-2 &amp; RRB NTPC Strategy Note</span>
            </div>
            <p class="text-xs sm:text-sm italic text-slate-800 dark:text-slate-200 leading-relaxed">
              “In SSC CGL Tier-2 General Awareness, 4 to 6 questions directly target temple architectural anatomy (e.g. Amalaka, Rekha Deula, Stellate plan) and specific local governance articles (243A–243ZG). Always cross-reference statutory articles rather than memorizing generic bullet points.”
            </p>
          </div>

          <!-- Quick Revision Quiz -->
          <div class="my-4 p-4 sm:p-5 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-night-borderSubtle pb-2">
              <div class="flex items-center gap-2">
                <span class="text-base">🧠</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white font-mono uppercase tracking-wide">
                  Quick Revision Drill: SSC Architecture PYQ
                </h4>
              </div>
              <span class="bg-emerald-100 dark:bg-emerald-950/80 text-officer-green dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
                SSC TIER-2 HIGH YIELD
              </span>
            </div>

            <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
              Q. Which medieval Indian dynasty perfected the Vesara architectural style characterized by soft soapstone carvings and star-shaped (stellate) ground plans?
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono" id="sscQuickQuiz">
              <button onclick="handleQuickDrill(this, true, 'The Hoysala dynasty (Belur, Halebidu, Somanathapura) utilized soft chloritic schist soapstone to execute star-shaped (stellate) ground plans with multiple tiered shrines.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>A) Hoysala Dynasty (Belur &amp; Halebidu)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'The Hoysala dynasty (Belur, Halebidu, Somanathapura) utilized soft chloritic schist soapstone to execute star-shaped (stellate) ground plans with multiple tiered shrines.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>B) Chola Dynasty (Thanjavur)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'The Hoysala dynasty (Belur, Halebidu, Somanathapura) utilized soft chloritic schist soapstone to execute star-shaped (stellate) ground plans with multiple tiered shrines.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>C) Solanki Dynasty (Modhera)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'The Hoysala dynasty (Belur, Halebidu, Somanathapura) utilized soft chloritic schist soapstone to execute star-shaped (stellate) ground plans with multiple tiered shrines.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>D) Eastern Ganga Dynasty (Konark)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
            </div>

            <div class="hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>

            <div class="pt-1 flex items-center justify-between text-[11px] font-mono text-slate-500">
              <span>Score +3.00 Tier-2 Marks (Neg: -1.00)</span>
              <a href="<?php echo esc_url(home_url('/quiz/?test=ssc_cgl_day_based_2026')); ?>" class="text-officer-green dark:text-emerald-400 font-bold hover:underline">
                Take Full SSC CGL Mock Exam →
              </a>
            </div>
          </div>

          <!-- Action CTAs -->
          <div class="hero-actions-bar">
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download class="btn-primary-action btn-blue inline-flex items-center justify-center gap-2 max-w-xs">
              <span>📥 Download Sovereign SSC GS Vault (PDF)</span>
            </a>
            <div class="flex items-center gap-3 text-xs">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_100_Golden_Rules_English_Grammar_Mastery_2026.pdf'); ?>" download class="text-amber-600 dark:text-amber-400 font-bold hover:underline">
                📖 100 Golden Grammar Rules PDF
              </a>
              <span class="text-slate-400">•</span>
              <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="text-emerald-600 dark:text-emerald-400 font-bold hover:underline">
                ⌨️ Practice SSC DEST Typing (2000 Strokes)
              </a>
            </div>
          </div>

        </article>
      </div>

      <!-- ====================================================================
           STREAM 3: BANKING & INSURANCE MASTER STUDY DECK (SBI PO / IBPS PO)
           ==================================================================== -->
      <div id="deck-stream-banking" class="stream-panel hidden animate-streamFadeIn space-y-6">
        <article class="card-hero-editorial border-2 border-indigo-500/30 dark:border-indigo-600/40">
          
          <!-- Meta Header -->
          <div class="hero-meta-bar">
            <div class="flex items-center gap-2">
              <span class="pill-syllabus bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-300 border border-indigo-300 dark:border-indigo-700">
                🏦 BANKING &amp; FINANCIAL AWARENESS DOSSIER
              </span>
              <span class="text-xs font-mono text-slate-500 dark:text-slate-400">🗓️ <?php echo esc_html($ist_now->format('d M Y')); ?></span>
              <span class="hidden sm:inline text-xs font-mono text-slate-400">•</span>
              <span class="hidden sm:inline text-xs font-mono text-slate-500 dark:text-slate-400">⏱️ SBI PO &amp; IBPS PO Mains</span>
            </div>

            <div class="flex items-center gap-2">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-xs font-bold font-mono transition shadow-xs">
                <span>📥 Free Banking PDF</span>
              </a>
            </div>
          </div>

          <!-- Main Headline -->
          <h1 class="hero-title">
            <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>">
              RBI Monetary Policy Framework, Priority Sector Lending (PSL) &amp; Mains Descriptive Writing Masterclass
            </a>
          </h1>

          <!-- Syllabus Mapping Tags -->
          <div class="hero-syllabus-pills">
            <span class="pill-syllabus bg-blue-100 dark:bg-blue-950 text-blue-800 dark:text-blue-300">📈 Policy Repo, SDF &amp; MSF</span>
            <span class="pill-syllabus bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300">💼 PSL 40% (SMF 10% Sub-Target)</span>
            <span class="pill-syllabus bg-purple-100 dark:bg-purple-950 text-purple-800 dark:text-purple-300">🛡️ PCA Framework &amp; Net NPA > 6%</span>
            <span class="pill-syllabus bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300">📝 Formal Letters &amp; 250W Essay Rubric</span>
          </div>

          <!-- Summary Matrix -->
          <div class="hero-summary-box text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans space-y-3">
            <p>
              <strong>1. Monetary Policy Operating Framework:</strong> Under the amended RBI Act, 1934, the 6-member Monetary Policy Committee (MPC) targets headline CPI-Combined inflation at 4% (+/- 2%). The LAF corridor operates with the <strong>Policy Repo Rate</strong> as the benchmark, bounded below by the <strong>Standing Deposit Facility (SDF)</strong> (Repo - 25 bps, uncollateralized liquidity absorption) and bounded above by the <strong>Marginal Standing Facility (MSF)</strong> (Repo + 25 bps, overnight emergency borrowing via SLR dip). CRR stands at 4.50% and SLR at 18.00%.
            </p>
            <p>
              <strong>2. Priority Sector Lending (PSL) Mandates:</strong>
              <br/>• <strong>Total PSL Target:</strong> <strong>40% of ANBC</strong> for Domestic Scheduled Commercial Banks and Foreign Banks with 20+ branches (75% for RRBs and Small Finance Banks).
              <br/>• <strong>Agriculture:</strong> 18% of ANBC, with a mandatory sub-target of <strong>10% earmarked for Small and Marginal Farmers (SMFs)</strong>.
              <br/>• <strong>Micro Enterprises:</strong> 7.5% of ANBC.
              <br/>• <strong>Weaker Sections:</strong> 12% of ANBC.
            </p>
            <p>
              <strong>3. Asset Quality &amp; Prompt Corrective Action (PCA):</strong>
              <br/>• <strong>SMA Classification:</strong> SMA-0 (1–30 days overdue), SMA-1 (31–60 days), SMA-2 (61–90 days). An asset becomes an NPA once overdue exceeds 90 days.
              <br/>• <strong>PCA Trigger Thresholds:</strong> Evaluated on Capital (CRAR &amp; CET-1), Asset Quality (Net NPA ratio &ge; 6.0%), and Leverage. Triggers mandatory restrictions on dividend payouts, profit distribution, and branch network expansion.
            </p>
            <p>
              <strong>4. Descriptive Writing Masterclass:</strong> Includes full model scripts for Formal Complaint to Branch Manager regarding unauthorized UPI debit under RBI Zero-Liability framework, and 250-word model essay on "Digital Public Infrastructure (DPI) &amp; Cross-Border Remittances".
            </p>
          </div>

          <!-- Gazetted Officer's Verdict Ribbon -->
          <div class="hero-verdict-ribbon">
            <div class="flex items-center gap-2 mb-1 font-mono text-xs uppercase font-bold text-officer-green dark:text-emerald-400">
              <span>🏦 Banking PO Examination Strategy Note</span>
            </div>
            <p class="text-xs sm:text-sm italic text-slate-800 dark:text-slate-200 leading-relaxed">
              “In SBI PO and IBPS PO Mains, examiners penalize generic descriptions. Candidates who cite exact regulatory norms (e.g. 10% SMF sub-target in PSL, SDF uncollateralized mechanism, or RBI turnaround time of 10 working days for disputed UPI chargebacks) consistently clear the top quartile.”
            </p>
          </div>

          <!-- Quick Revision Quiz -->
          <div class="my-4 p-4 sm:p-5 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-night-borderSubtle pb-2">
              <div class="flex items-center gap-2">
                <span class="text-base">🧠</span>
                <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white font-mono uppercase tracking-wide">
                  Quick Revision Drill: Banking Awareness MCQ
                </h4>
              </div>
              <span class="bg-indigo-100 dark:bg-indigo-950/80 text-indigo-700 dark:text-indigo-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
                BANKING MAINS HIGH YIELD
              </span>
            </div>

            <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
              Q. Under current Reserve Bank of India PSL guidelines, what is the mandatory sub-target earmarked specifically for Small and Marginal Farmers (SMFs) for domestic scheduled commercial banks?
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono" id="bankingQuickQuiz">
              <button onclick="handleQuickDrill(this, true, 'While the overall agriculture target is 18% of ANBC, the specific sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>A) 10% of ANBC</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'While the overall agriculture target is 18% of ANBC, the specific sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>B) 7.5% of ANBC</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'While the overall agriculture target is 18% of ANBC, the specific sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>C) 18% of ANBC</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'While the overall agriculture target is 18% of ANBC, the specific sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>D) 12% of ANBC</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
            </div>

            <div class="hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>

            <div class="pt-1 flex items-center justify-between text-[11px] font-mono text-slate-500">
              <span>Score Instant Banking Marks</span>
              <a href="<?php echo esc_url(home_url('/quiz/?test=sbi_po_prelims_mock')); ?>" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline">
                Take Full SBI PO Mock Exam →
              </a>
            </div>
          </div>

          <!-- Action CTAs -->
          <div class="hero-actions-bar">
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="btn-primary-action btn-blue inline-flex items-center justify-center gap-2 max-w-xs">
              <span>📥 Download Banking Mains Dossier (PDF)</span>
            </a>
            <div class="flex items-center gap-3 text-xs">
              <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline">
                📝 Descriptive Typing &amp; AI Evaluator
              </a>
              <span class="text-slate-400">•</span>
              <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">
                💼 View 2,000 SBI PO Open Vacancies
              </a>
            </div>
          </div>

        </article>
      </div>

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
          <span class="badge-kesar text-[11px] font-mono font-bold px-2 py-0.5 rounded uppercase" id="quizStreamBadge">
            🎯 QUESTION OF THE DAY • UPSC
          </span>
          <span class="text-[11px] font-mono text-slate-400 dark:text-slate-500" data-auto-date="today"><?php 
            $tz_kolkata = new DateTimeZone('Asia/Kolkata');
            $ist_now = new DateTime('now', $tz_kolkata);
            echo esc_html($ist_now->format('d M Y')); 
          ?></span>
        </div>
        
        <!-- UPSC QUESTION OF THE DAY -->
        <div id="quiz-panel-upsc" class="stream-quiz-panel animate-streamFadeIn space-y-3">
          <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
            Q. Which Article of the Indian Constitution mandates the constitution of a Finance Commission every five years by the President?
          </p>

          <div class="space-y-1.5 text-xs font-medium quiz-options-group" id="quizOptions-upsc">
            <button onclick="checkQuiz(this, false, 'Article 280 requires the President to constitute a Finance Commission every 5 years to recommend horizontal and vertical tax devolutions.', 'B) Article 280 (Finance Commission)')" class="quiz-option-btn">
              <span>A) Article 270 (Taxes Devolution)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, true, 'Article 280 requires the President to constitute a Finance Commission every 5 years to recommend horizontal and vertical tax devolutions.', 'B) Article 280 (Finance Commission)')" class="quiz-option-btn">
              <span>B) Article 280 (Finance Commission)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Article 280 requires the President to constitute a Finance Commission every 5 years to recommend horizontal and vertical tax devolutions.', 'B) Article 280 (Finance Commission)')" class="quiz-option-btn">
              <span>C) Article 275 (Grants-in-Aid)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Article 280 requires the President to constitute a Finance Commission every 5 years to recommend horizontal and vertical tax devolutions.', 'B) Article 280 (Finance Commission)')" class="quiz-option-btn">
              <span>D) Article 300A (Right to Property)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
          </div>
          <div class="quiz-feedback-box hidden text-xs p-3 rounded-lg leading-relaxed mt-2"></div>
        </div>

        <!-- SSC & RAILWAYS QUESTION OF THE DAY -->
        <div id="quiz-panel-ssc" class="stream-quiz-panel hidden animate-streamFadeIn space-y-3">
          <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
            Q. Which constitutional article specifically empowers Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees?
          </p>

          <div class="space-y-1.5 text-xs font-medium quiz-options-group" id="quizOptions-ssc">
            <button onclick="checkQuiz(this, false, 'Article 243X provides the specific financial powers for Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees.', 'C) Article 243X (Municipal Tax Powers)')" class="quiz-option-btn">
              <span>A) Article 243Q (Constitution of ULBs)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Article 243X provides the specific financial powers for Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees.', 'C) Article 243X (Municipal Tax Powers)')" class="quiz-option-btn">
              <span>B) Article 243W (Powers &amp; Responsibilities)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, true, 'Article 243X provides the specific financial powers for Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees.', 'C) Article 243X (Municipal Tax Powers)')" class="quiz-option-btn">
              <span>C) Article 243X (Municipal Tax Powers)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Article 243X provides the specific financial powers for Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees.', 'C) Article 243X (Municipal Tax Powers)')" class="quiz-option-btn">
              <span>D) Article 243ZA (Elections to Municipalities)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
          </div>
          <div class="quiz-feedback-box hidden text-xs p-3 rounded-lg leading-relaxed mt-2"></div>
        </div>

        <!-- BANKING QUESTION OF THE DAY -->
        <div id="quiz-panel-banking" class="stream-quiz-panel hidden animate-streamFadeIn space-y-3">
          <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
            Q. Under current Reserve Bank of India PSL guidelines, what is the mandatory sub-target earmarked specifically for Small and Marginal Farmers (SMFs) for domestic scheduled commercial banks?
          </p>

          <div class="space-y-1.5 text-xs font-medium quiz-options-group" id="quizOptions-banking">
            <button onclick="checkQuiz(this, true, 'Under revised RBI PSL guidelines, while overall agriculture is 18%, the sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.', 'A) 10% of ANBC (or CEOBE)')" class="quiz-option-btn">
              <span>A) 10% of ANBC (or CEOBE)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Under revised RBI PSL guidelines, while overall agriculture is 18%, the sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.', 'A) 10% of ANBC (or CEOBE)')" class="quiz-option-btn">
              <span>B) 7.5% of ANBC (Micro Enterprises)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Under revised RBI PSL guidelines, while overall agriculture is 18%, the sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.', 'A) 10% of ANBC (or CEOBE)')" class="quiz-option-btn">
              <span>C) 18% of ANBC (Total Agriculture)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
            <button onclick="checkQuiz(this, false, 'Under revised RBI PSL guidelines, while overall agriculture is 18%, the sub-target earmarked for Small and Marginal Farmers is 10% of ANBC.', 'A) 10% of ANBC (or CEOBE)')" class="quiz-option-btn">
              <span>D) 12% of ANBC (Weaker Sections)</span>
              <span class="indicator font-bold text-xs"></span>
            </button>
          </div>
          <div class="quiz-feedback-box hidden text-xs p-3 rounded-lg leading-relaxed mt-2"></div>
        </div>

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
          <span class="text-xs font-mono text-slate-500 dark:text-slate-400" id="radarStreamTag">ALL STREAMS</span>
        </div>

        <!-- UPSC RADAR PANEL -->
        <div id="radar-panel-upsc" class="stream-radar-panel animate-streamFadeIn space-y-3 divide-y divide-slate-100 dark:divide-night-border">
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
              <a href="<?php echo esc_url($latest_ca_url); ?>">16th Finance Commission Terms of Reference: State Divisible Pool Review</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Cess and surcharge inclusion debated under Article 270 devolution formula.</p>
          </div>
        </div>

        <!-- SSC & RAILWAYS RADAR PANEL -->
        <div id="radar-panel-ssc" class="stream-radar-panel hidden animate-streamFadeIn space-y-3 divide-y divide-slate-100 dark:divide-night-border">
          <div class="pt-2 first:pt-0 space-y-1">
            <span class="text-[10px] font-mono bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 px-1.5 py-0.5 rounded font-bold">SSC CGL • GA</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400 transition">
              <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>">Hoysala Sacred Ensembles (Belur, Halebidu, Somanathapura) UNESCO Fact Sheet</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Karnataka's 12th-century star-shaped chloritic schist shrines featured in Tier-2 syllabus.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 px-1.5 py-0.5 rounded font-bold">RAILWAYS NTPC</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-amber-700 dark:hover:text-amber-400 transition">
              <a href="<?php echo esc_url(home_url('/other-exams/')); ?>">Indian Railways Kavach 4.0 Collision Avoidance Deployment Across 10,000 KM</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Indigenous SIL-4 certified automatic train protection system rolled out on Golden Quadrilateral.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 px-1.5 py-0.5 rounded font-bold">STATIC GK • CULTURE</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-purple-700 dark:hover:text-purple-400 transition">
              <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>">Sangeet Natak Akademi Amrit Awards Conferred for Classical &amp; Folk Dance Masters</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Key awards for Sattriya, Kuchipudi, and Cheraw bamboo dance practitioners.</p>
          </div>
        </div>

        <!-- BANKING RADAR PANEL -->
        <div id="radar-panel-banking" class="stream-radar-panel hidden animate-streamFadeIn space-y-3 divide-y divide-slate-100 dark:divide-night-border">
          <div class="pt-2 first:pt-0 space-y-1">
            <span class="text-[10px] font-mono bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 px-1.5 py-0.5 rounded font-bold">RBI • MONETARY POLICY</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-indigo-700 dark:hover:text-indigo-400 transition">
              <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>">RBI MPC Unanimously Retains Repo Rate with SDF Corridor Stability</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Liquidity absorption via uncollateralized Standing Deposit Facility pegged at Repo - 25 bps.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 px-1.5 py-0.5 rounded font-bold">DIGITAL BANKING</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-blue-700 dark:hover:text-blue-400 transition">
              <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>">NPCI Expands Real-Time UPI Remittances to Thailand &amp; Malaysia</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Bilateral linkage framework bypasses legacy SWIFT correspondent banking charges.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 px-1.5 py-0.5 rounded font-bold">PSL NORMS</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-emerald-700 dark:hover:text-emerald-400 transition">
              <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>">Priority Sector Lending: Credit Target for Small &amp; Marginal Farmers Enforced at 10%</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Commercial banks mandate verification of land holding records under PM-KISAN database.</p>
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

  // 4. Question of the Day: Defer to unified checkQuiz in footer.php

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
