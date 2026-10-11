<?php
/**
 * The Hindu Club Master Index Template
 *
 * @package TheHinduClub
 * @version 1.0.1
 */

get_header(); ?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6 space-y-6">

  <!-- 3. THE INNOVATION: ASPIRANT EXAM MODE SWITCHER -->
  <section class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-4 shadow-sm transition-colors">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
      <div>
        <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">Personalize Your Study Desk</span>
        <h2 class="text-base font-bold text-ashoka-800 dark:text-white" id="modeHeadline">What are you preparing for today?</h2>
      </div>
      
      <!-- Interactive Mode Switcher Buttons -->
      <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-lg border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="examTabs">
        <button onclick="switchExamMode('all')" class="tab-btn active px-3.5 py-1.5 rounded-md transition" id="tab-all">
          🌟 All Streams
        </button>
        <button onclick="switchExamMode('upsc')" class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition" id="tab-upsc">
          🏛️ UPSC & State PSC
        </button>
        <button onclick="switchExamMode('ssc')" class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition" id="tab-ssc">
          ⚡ SSC & Railways
        </button>
        <button onclick="switchExamMode('banking')" class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition" id="tab-banking">
          🏦 Banking (SBI / IBPS)
        </button>
      </div>
    </div>
    
    <!-- Dynamic Stream Filter Notification Ribbon -->
    <div id="streamFilterNotice" class="hidden mt-3 pt-3 border-t border-slate-100 dark:border-night-border text-xs flex items-center justify-between text-slate-600 dark:text-slate-300">
      <span id="streamFilterNoticeText" class="font-medium">Curating syllabus for your stream...</span>
      <button onclick="switchExamMode('all')" class="text-sky-600 dark:text-sky-400 font-bold underline hover:text-sky-800">Reset to All Streams</button>
    </div>
  </section>

  <!-- 4. URGENT NOTIFICATION TICKER -->
  <div class="bg-amber-50 dark:bg-amber-950/40 border-l-4 border-amber-500 dark:border-amber-400 p-3 rounded-r-lg flex items-center justify-between gap-3 text-xs sm:text-sm transition-colors">
    <div class="flex items-center gap-2">
      <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
      <span class="font-bold text-amber-900 dark:text-amber-300">URGENT NOTICE:</span>
      <span class="text-amber-800 dark:text-amber-200">SSC CGL 2026 Tier-1 notification announced with 14,500+ vacancies. Photo upload requires exact 20–50 KB compression.</span>
    </div>
    <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="shrink-0 bg-amber-600 hover:bg-amber-700 dark:bg-amber-500 dark:hover:bg-amber-600 text-white font-bold px-3 py-1 rounded text-xs transition">
      Resize Photo Now →
    </a>
  </div>

  <!-- 5. CORE MORNING STUDY DECK (GRID: 8 COLS / 4 COLS) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- LEFT COLUMN: TODAY'S MASTER EDITORIAL DECODED (8 COLS) -->
    <section class="lg:col-span-8 space-y-6" id="editorial-analysis">
      
      <?php
      // Check if WordPress has published posts
      $editorial_query = new WP_Query(array(
          'posts_per_page' => 1,
          'post_status'    => 'publish'
      ));

      $has_custom_post = false;
      if ($editorial_query->have_posts()) {
          while ($editorial_query->have_posts()) {
              $editorial_query->the_post();
              if (get_the_title() !== 'Hello world!') {
                  $has_custom_post = true;
                  ?>
                  <article class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-5 transition-colors relative">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
                      <div class="flex items-center gap-2">
                        <span class="badge-kesar text-xs font-bold px-2.5 py-1 rounded-md uppercase font-mono">
                          <?php 
                          $categories = get_the_category();
                          echo !empty($categories) ? esc_html($categories[0]->name) : 'DAILY EDITORIAL BRIEFING';
                          ?>
                        </span>
                        <span class="text-slate-400 dark:text-slate-600">•</span>
                        <span class="text-xs font-mono text-slate-500 dark:text-slate-400"><?php echo get_the_date('d M Y'); ?></span>
                      </div>
                      <div class="flex items-center gap-2">
                        <button onclick="adjustFontSize(-1)" class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono">A-</button>
                        <button onclick="adjustFontSize(1)" class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono">A+</button>
                        <button onclick="toggleAudioBriefing()" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 px-2 py-1 rounded text-xs font-bold">🎧 Audio</button>
                        <button onclick="toggleBookmark(this)" class="p-1 text-slate-400 hover:text-amber-500">
                          <svg class="w-4 h-4 bookmark-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                        </button>
                      </div>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-serif font-bold text-ashoka-900 dark:text-white leading-snug">
                      <a href="<?php the_permalink(); ?>" class="hover:text-ashoka-700 dark:hover:text-amber-400 transition">
                        <?php the_title(); ?>
                      </a>
                    </h1>

                    <?php if (has_post_thumbnail()) : ?>
                      <div class="relative w-full h-56 sm:h-64 rounded-xl overflow-hidden bg-slate-900 border border-slate-200 dark:border-night-border">
                        <?php the_post_thumbnail('full', array('class' => 'w-full h-full object-cover opacity-90 contrast-105')); ?>
                      </div>
                    <?php endif; ?>

                    <div id="editorialBody" class="space-y-4 text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans">
                      <?php the_excerpt(); ?>
                    </div>

                    <div class="pt-2 flex items-center justify-between border-t border-slate-100 dark:border-night-border">
                      <a href="<?php the_permalink(); ?>" class="text-xs font-bold text-sky-600 dark:text-sky-400 hover:underline">
                        Read Full Analytical Breakdown & Model Answer →
                      </a>
                      <span class="text-xs font-mono text-slate-400">⏱️ 5 Min Read</span>
                    </div>
                  </article>
                  <?php
              }
          }
          wp_reset_postdata();
      }

      // If no custom post exists yet, display the master 16th Finance Commission analysis
      if (!$has_custom_post) : ?>
        <article class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-5 transition-colors relative">
          
          <!-- Category & Badge Ribbon -->
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
            <div class="flex items-center gap-2">
              <span class="badge-kesar text-xs font-bold px-2.5 py-1 rounded-md uppercase font-mono">
                GS PAPER II • CONSTITUTION & GOVERNANCE
              </span>
              <span class="text-slate-400 dark:text-slate-600">•</span>
              <span class="text-xs font-mono text-slate-500 dark:text-slate-400">Syllabus Ref: Art. 270 Fiscal Devolution</span>
            </div>
            
            <div class="flex items-center gap-2">
              <div class="flex items-center bg-slate-100 dark:bg-night-800 rounded px-1.5 py-0.5 border border-slate-200 dark:border-night-border text-[11px] font-mono text-slate-600 dark:text-slate-300">
                <button onclick="adjustFontSize(-1)" class="px-1 hover:text-black dark:hover:text-white" title="Decrease font size">A-</button>
                <span class="text-slate-300 dark:text-slate-600 px-0.5">|</span>
                <button onclick="adjustFontSize(1)" class="px-1 hover:text-black dark:hover:text-white" title="Increase font size">A+</button>
              </div>

              <button onclick="toggleAudioBriefing()" id="audioBtn" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-750 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-2.5 py-1 rounded text-xs font-bold transition">
                <span id="audioIcon">🎧</span>
                <span id="audioLabel" class="hidden sm:inline">5 Min Audio</span>
              </button>

              <button onclick="toggleBookmark(this)" class="p-1 text-slate-400 hover:text-amber-500 transition" title="Save Editorial to Bookmarks">
                <svg class="w-4 h-4 bookmark-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
              </button>
            </div>
          </div>

          <!-- Editorial Headline -->
          <h1 class="text-2xl sm:text-3xl font-serif font-bold text-ashoka-900 dark:text-white leading-snug">
            Balancing Federalism: Navigating Fiscal Devolution & Cesses in the 16th Finance Commission
          </h1>

          <!-- Meta Ribbon -->
          <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-slate-500 dark:text-slate-400">
            <span>✍️ Mentorship Board</span>
            <span>•</span>
            <span>⏱️ 5 Min Read</span>
            <span>•</span>
            <span class="text-officer-green dark:text-emerald-400 font-bold">✓ Published Today at 07:00 IST</span>
          </div>

          <!-- Editorial Image -->
          <div class="relative w-full h-56 sm:h-64 rounded-xl overflow-hidden bg-slate-900 border border-slate-200 dark:border-night-border">
            <img class="w-full h-full object-cover opacity-90 contrast-105" src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?q=80&w=1200&auto=format&fit=crop" alt="North Block Ministry of Finance, New Delhi">
            <div class="absolute bottom-2 left-2 bg-ashoka-900/80 backdrop-blur text-white text-[10px] font-mono px-2 py-1 rounded border border-ashoka-700">
              FILE PLATE: FIN-COMMISSION-2026-GS2
            </div>
          </div>

          <!-- Core Analytical Body -->
          <div id="editorialBody" class="space-y-4 text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans transition-all">
            <p>
              The 16th Finance Commission, chaired by Dr. Arvind Panagariya, faces a delicate constitutional balance. Under <strong class="text-ashoka-800 dark:text-amber-300 font-bold">Article 270</strong>, the gross tax revenue of the Union is shareable with States. However, the unchecked rise in earmarked cesses and surcharges—which stay out of the divisible pool—has compressed the actual devolution to States far below the recommended 41% baseline.
            </p>
            <p>
              This asymmetrical extraction strains cooperative federalism, forcing sub-national governments to absorb burgeoning developmental expenditure while their borrowing space remains tethered by rigid Fiscal Responsibility and Budget Management (FRBM) glide paths. Reconciling <strong class="text-ashoka-800 dark:text-amber-300 font-bold">horizontal equity</strong> with growth performance criteria remains the decisive challenge for the Republic’s fiscal cohesion.
            </p>
          </div>

          <!-- Key Constitutional Anchor Chips -->
          <div class="flex flex-wrap gap-2 pt-1">
            <span class="bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-300 text-xs px-2.5 py-1 rounded font-mono font-medium"># Article 270</span>
            <span class="bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-300 text-xs px-2.5 py-1 rounded font-mono font-medium"># Divisible Pool</span>
            <span class="bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-300 text-xs px-2.5 py-1 rounded font-mono font-medium"># Horizontal Equity</span>
            <span class="bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-300 text-xs px-2.5 py-1 rounded font-mono font-medium"># FRBM Glide Path</span>
            <span class="bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-300 text-xs px-2.5 py-1 rounded font-mono font-medium"># Cess Proliferation</span>
          </div>

          <!-- THE GAZETTED OFFICER'S VERDICT -->
          <div class="bg-emerald-50 dark:bg-emerald-950/30 border-l-4 border-officer-green dark:border-emerald-500 p-4 rounded-r-lg">
            <div class="flex items-center gap-2 mb-1">
              <span class="text-officer-green dark:text-emerald-400 font-bold text-xs uppercase tracking-wider font-mono">
                🖋️ The Gazetted Officer's Administrative Verdict (Exam Takeaway)
              </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-800 dark:text-slate-200 leading-relaxed italic">
              “Fiscal federalism cannot endure if sub-national spending burdens expand while revenue autonomy contracts. An institutional constitutional amendment capping non-shareable cesses at 10% of gross tax revenue is imperative to restore trust between the Union and States.”
            </p>
          </div>

          <!-- UPSC MAINS PRACTICE DRILL WITH REVEALABLE MODEL FRAMEWORK -->
          <div class="bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border rounded-lg p-4 space-y-3">
            <div class="flex items-center justify-between">
              <span class="bg-ashoka-800 dark:bg-night-700 text-amber-300 text-[11px] font-bold font-mono px-2 py-0.5 rounded uppercase">
                UPSC MAINS 2026 DRILL
              </span>
              <span class="text-xs font-mono text-slate-500 dark:text-slate-400 font-semibold">GS-II • 15 Marks • 250 Words</span>
            </div>
            <p class="text-sm font-serif font-bold text-ashoka-900 dark:text-white">
              “The proliferation of cesses and surcharges challenges the constitutional spirit of cooperative federalism. Critically analyze the institutional mechanisms required to safeguard state fiscal autonomy.”
            </p>
            
            <button onclick="toggleAnswer()" class="text-xs font-bold text-sky-700 dark:text-sky-400 hover:text-sky-900 dark:hover:text-sky-300 flex items-center gap-1 focus:outline-none">
              <span id="answerToggleText">📖 Click to Reveal Model Answer Framework</span>
              <svg id="answerChevron" class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <!-- Model Answer Accordion -->
            <div id="modelAnswerContent" class="hidden bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded p-4 text-xs space-y-2 text-slate-700 dark:text-slate-300 leading-relaxed">
              <p><strong class="text-ashoka-900 dark:text-amber-300">1. Introduction (30 Words):</strong> Define Article 270 and the constitutional role of the Finance Commission as the balance wheel of Indian fiscal federalism.</p>
              <p><strong class="text-ashoka-900 dark:text-amber-300">2. Core Critique (100 Words):</strong> Explain how Article 271 allows the Union to levy surcharges outside the divisible pool. Highlight that cesses grew from 8% of gross tax in 2011 to nearly 20% in 2024, shrinking effective State devolution.</p>
              <p><strong class="text-ashoka-900 dark:text-amber-300">3. Institutional Way Forward (80 Words):</strong> Constitutional cap on cesses; sunset clauses on all welfare surcharges; empowerment of the Inter-State Council for prior fiscal consultation.</p>
              <p><strong class="text-ashoka-900 dark:text-amber-300">4. Conclusion (40 Words):</strong> Quote Sarkaria Commission on cooperative federalism being the cornerstone of democratic governance.</p>
            </div>
          </div>

        </article>
      <?php endif; ?>

      <!-- 6. THE 3 FREE ESSENTIAL TOOLS DOCK -->
      <section class="space-y-3" id="tools-suite">
        <div class="flex items-center justify-between">
          <div>
            <span class="text-[11px] font-mono uppercase tracking-wider text-officer-green dark:text-emerald-400 font-bold">100% Client-Side • No Uploads</span>
            <h2 class="text-lg font-bold text-ashoka-800 dark:text-white">Essential Aspirant Utilities Dock</h2>
          </div>
          <span class="text-xs font-mono text-slate-500 dark:text-slate-400 hidden sm:inline">Zero Latency • Runs In-Browser</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          
          <!-- Tool 1: Photo, Sign & Declaration Resizer -->
          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between hover:border-ashoka-700 dark:hover:border-sky-500 hover:shadow-md transition">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-2xl">📷</span>
                <span class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">4-IN-1 TOOL</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">Photo, Sign & Declaration Resizer</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400">Compress Photo (20–50 KB), Signature (10–20 KB), Declaration (50–100 KB) & Thumb. With DOP stamp generator & paper whitener.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="mt-4 block w-full bg-ashoka-800 dark:bg-night-700 hover:bg-ashoka-700 dark:hover:bg-night-600 text-white text-center py-2 rounded-lg text-xs font-bold transition">
              Open Resizer →
            </a>
          </div>

          <!-- Tool 2: SSC Typing Simulator -->
          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between hover:border-ashoka-700 dark:hover:border-emerald-500 hover:shadow-md transition">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-2xl">⌨️</span>
                <span class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">15-MIN DEST</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">SSC Typing Speed Simulator</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400">Official DEST 2000-key test. Real-time net WPM, accuracy %, and official SSC penalty.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="mt-4 block w-full bg-officer-green hover:bg-emerald-700 text-white text-center py-2 rounded-lg text-xs font-bold transition">
              Start 15-Min Test →
            </a>
          </div>

          <!-- Tool 3: Age & Cutoff Calculator -->
          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between hover:border-ashoka-700 dark:hover:border-amber-500 hover:shadow-md transition">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-2xl">🎂</span>
                <span class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">CUTOFF RECKONER</span>
              </div>
              <h3 class="text-sm font-bold text-ashoka-900 dark:text-white">Government Exam Age Calculator</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400">Check cutoff eligibility as of 01-08-2026 with statutory OBC (+3y), SC/ST (+5y) relaxations.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/age-calculator.html')); ?>" class="mt-4 block w-full bg-kesar-600 dark:bg-amber-600 hover:bg-amber-700 dark:hover:bg-amber-500 text-white text-center py-2 rounded-lg text-xs font-bold transition">
              Check Eligibility →
            </a>
          </div>

        </div>
      </section>

    </section>

    <!-- RIGHT COLUMN: QUESTION OF THE DAY + CURRENT AFFAIRS (4 COLS) -->
    <aside class="lg:col-span-4 space-y-6">

      <!-- QUESTION OF THE DAY -->
      <div class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-5 shadow-sm space-y-4 transition-colors" id="daily-quiz">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="badge-kesar text-[11px] font-mono font-bold px-2 py-0.5 rounded uppercase">
            🎯 QUESTION OF THE DAY
          </span>
          <span class="text-[11px] font-mono text-slate-400 dark:text-slate-500"><?php echo date('d M Y'); ?></span>
        </div>
        
        <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
          Q. Which Article of the Indian Constitution mandates the constitution of a Finance Commission every five years by the President?
        </p>

        <!-- Interactive Options -->
        <div class="space-y-2 text-xs font-medium" id="quizOptions">
          <button onclick="checkQuiz(this, false)" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border dark:bg-night-800 hover:bg-slate-50 dark:hover:bg-night-700 text-slate-900 dark:text-slate-200 transition flex items-center justify-between">
            <span>A) Article 270</span>
            <span class="indicator"></span>
          </button>
          <button onclick="checkQuiz(this, true)" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border dark:bg-night-800 hover:bg-slate-50 dark:hover:bg-night-700 text-slate-900 dark:text-slate-200 transition flex items-center justify-between">
            <span>B) Article 280</span>
            <span class="indicator"></span>
          </button>
          <button onclick="checkQuiz(this, false)" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border dark:bg-night-800 hover:bg-slate-50 dark:hover:bg-night-700 text-slate-900 dark:text-slate-200 transition flex items-center justify-between">
            <span>C) Article 275</span>
            <span class="indicator"></span>
          </button>
          <button onclick="checkQuiz(this, false)" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border dark:bg-night-800 hover:bg-slate-50 dark:hover:bg-night-700 text-slate-900 dark:text-slate-200 transition flex items-center justify-between">
            <span>D) Article 300A</span>
            <span class="indicator"></span>
          </button>
        </div>

        <div id="quizFeedback" class="hidden text-xs p-3 rounded-lg leading-relaxed"></div>
      </div>

      <!-- 5-MINUTE DAILY CURRENT AFFAIRS RADAR -->
      <div class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-5 shadow-sm space-y-4 transition-colors" id="current-affairs">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <h3 class="text-sm font-bold text-ashoka-800 dark:text-white flex items-center gap-1.5">
            <span>⚡ Daily Current Affairs Radar</span>
          </h3>
          <span class="text-xs font-mono text-slate-500 dark:text-slate-400"><?php echo date('d M'); ?></span>
        </div>

        <div class="space-y-3.5 divide-y divide-slate-100 dark:divide-night-border">
          <div class="pt-2 first:pt-0 space-y-1">
            <span class="text-[10px] font-mono bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 px-1.5 py-0.5 rounded font-bold">GS-III • TECH</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="#">ISRO Gaganyaan: Integrated Crew Module Air-Drop Test Successfully Validated</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Terminal parachute deceleration verified at Sriharikota for crew survival envelope.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 px-1.5 py-0.5 rounded font-bold">GS-II • POLITY</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="#">Supreme Court 7-Judge Bench Upholds Sub-Classification in SC/ST Quotas</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Verdict affirms States possess competence under Article 341 to identify marginalized sub-groups.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 px-1.5 py-0.5 rounded font-bold">GS-III • ECONOMY</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="#">NPCI Expands Real-Time UPI Remittances to Thailand & Malaysia</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Bilateral linkage framework bypasses legacy SWIFT correspondent banking charges.</p>
          </div>

          <div class="pt-2 space-y-1">
            <span class="text-[10px] font-mono bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-300 px-1.5 py-0.5 rounded font-bold">GS-III • ENVIRONMENT</span>
            <h4 class="text-xs font-bold text-slate-900 dark:text-slate-100 hover:text-sky-700 dark:hover:text-sky-400 transition">
              <a href="#">National Green Hydrogen Mission Allocates ₹4,440 Cr SIGHT Subsidies</a>
            </h4>
            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">Incentive tranche targets domestic manufacturing of indigenous electrolysers.</p>
          </div>
        </div>

        <a href="#" class="block text-center w-full py-2 bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 rounded-lg text-xs font-bold transition">
          View All 18 Topics in Digest →
        </a>
      </div>

      <!-- PARTNERSHIP & DIGEST CARDS -->
      <div class="space-y-3" id="monthly-magazine">
        <div class="bg-gradient-to-br from-officer-green to-emerald-900 text-white rounded-xl p-4 shadow-sm space-y-3">
          <div class="flex items-center justify-between">
            <span class="bg-white/20 text-white text-[10px] font-mono px-2 py-0.5 rounded uppercase font-bold">FREE MONTHLY PDF</span>
            <span class="text-xs font-mono">50 Pages</span>
          </div>
          <h3 class="text-sm font-bold">September 2026 Academic Digest Out</h3>
          <p class="text-xs text-emerald-100">Compiled editorial breakdowns, PIB facts & 15 solved Prelims MCQs.</p>
          <a href="<?php echo esc_url(home_url('/TheHinduClub_Monthly_Digest_September_2026.pdf')); ?>" download class="block w-full bg-white text-officer-green hover:bg-slate-50 text-center py-2 rounded-lg text-xs font-bold transition shadow">
            Download Free PDF (24 MB)
          </a>
        </div>

        <div class="bg-gradient-to-br from-indigo-700 to-indigo-900 text-white rounded-xl p-4 shadow-sm space-y-3">
          <div class="flex items-center justify-between">
            <span class="bg-white/20 text-white text-[10px] font-mono px-2 py-0.5 rounded uppercase font-bold">OFFICIAL TEST PARTNER</span>
            <span class="bg-amber-400 text-slate-900 text-[10px] font-mono px-2 py-0.5 rounded font-bold">CODE: HINDUCLUB</span>
          </div>
          <h3 class="text-sm font-bold">Practice 50,000+ Mock Tests on Testbook</h3>
          <p class="text-xs text-indigo-100">Real-time exam replication for SSC CGL, Banking & State PSC.</p>
          <a href="https://testbook.com" target="_blank" rel="noopener" class="block w-full bg-white text-indigo-900 hover:bg-slate-50 text-center py-2 rounded-lg text-xs font-bold transition shadow">
            Get Pass Pro with Discount →
          </a>
        </div>
      </div>

    </aside>

  </div>

  <!-- 7. ACTIVE GOVERNMENT CAREER VACANCY RADAR -->
  <section class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border overflow-hidden shadow-sm transition-colors" id="job-radar">
    <div class="p-4 bg-slate-50 dark:bg-night-850 border-b border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-3">
      <div>
        <div class="flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-full bg-officer-green"></span>
          <h2 class="text-base font-bold text-ashoka-800 dark:text-white">Active Government Career Vacancy Radar</h2>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400">Official gazetted job notifications with active online application windows.</p>
      </div>
      <div class="flex items-center gap-2 text-xs font-mono">
        <span class="text-slate-500 dark:text-slate-400">Live Tally:</span>
        <span class="bg-ashoka-800 dark:bg-night-700 text-white px-2 py-1 rounded font-bold">25,072 Open Posts</span>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse" id="vacanciesTable">
        <thead>
          <tr class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3">Recruiting Body</th>
            <th class="p-3">Post & Stream</th>
            <th class="p-3 text-right">Vacancies</th>
            <th class="p-3">Eligibility</th>
            <th class="p-3">Last Date</th>
            <th class="p-3 text-center">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          <tr class="job-row ssc hover:bg-slate-50 dark:hover:bg-night-800 transition">
            <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">Staff Selection Commission (SSC)</td>
            <td class="p-3"><strong class="text-slate-900 dark:text-white">Combined Graduate Level (CGL 2026)</strong><br><span class="text-slate-500 dark:text-slate-400">Group B & C Non-Gazetted</span></td>
            <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">14,500+</td>
            <td class="p-3 text-slate-600 dark:text-slate-400">Bachelor's Degree (18–32 Yrs)</td>
            <td class="p-3 font-mono text-red-600 dark:text-red-400 font-bold">30 Oct 2026</td>
            <td class="p-3 text-center">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="bg-ashoka-800 dark:bg-night-700 hover:bg-ashoka-700 dark:hover:bg-night-600 text-white font-bold px-3 py-1.5 rounded transition">Apply Online</a>
            </td>
          </tr>
          <tr class="job-row banking hover:bg-slate-50 dark:hover:bg-night-800 transition">
            <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">State Bank of India (SBI)</td>
            <td class="p-3"><strong class="text-slate-900 dark:text-white">Probationary Officer (SBI PO 2026)</strong><br><span class="text-slate-500 dark:text-slate-400">Scale-I Officers</span></td>
            <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">2,000</td>
            <td class="p-3 text-slate-600 dark:text-slate-400">Degree in Any Discipline (21–30 Yrs)</td>
            <td class="p-3 font-mono text-slate-800 dark:text-slate-300 font-bold">25 Oct 2026</td>
            <td class="p-3 text-center">
              <a href="https://sbi.co.in" target="_blank" rel="noopener" class="bg-slate-800 dark:bg-night-700 hover:bg-slate-700 dark:hover:bg-night-600 text-white font-bold px-3 py-1.5 rounded transition">Apply Online</a>
            </td>
          </tr>
          <tr class="job-row ssc railways hover:bg-slate-50 dark:hover:bg-night-800 transition">
            <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">Railway Recruitment Board (RRB)</td>
            <td class="p-3"><strong class="text-slate-900 dark:text-white">NTPC Graduate Level</strong><br><span class="text-slate-500 dark:text-slate-400">Station Master, Goods Train Manager</span></td>
            <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">8,113</td>
            <td class="p-3 text-slate-600 dark:text-slate-400">Bachelor's Degree (18–33 Yrs)</td>
            <td class="p-3 font-mono text-amber-600 dark:text-amber-400 font-bold">Upcoming Window</td>
            <td class="p-3 text-center">
              <a href="#" class="bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 font-bold px-3 py-1.5 rounded border border-slate-200 dark:border-night-border transition">View Notice</a>
            </td>
          </tr>
          <tr class="job-row upsc hover:bg-slate-50 dark:hover:bg-night-800 transition">
            <td class="p-3 font-bold font-mono text-ashoka-800 dark:text-amber-400">Union Public Service Commission (UPSC)</td>
            <td class="p-3"><strong class="text-slate-900 dark:text-white">Combined Defence Services (CDS II)</strong><br><span class="text-slate-500 dark:text-slate-400">IMA, INA, AFA, OTA</span></td>
            <td class="p-3 text-right font-mono font-bold text-slate-900 dark:text-slate-200">459</td>
            <td class="p-3 text-slate-600 dark:text-slate-400">Degree / Engineering Graduate</td>
            <td class="p-3 font-mono text-officer-green dark:text-emerald-400 font-bold">Active Registration</td>
            <td class="p-3 text-center">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="bg-ashoka-800 dark:bg-night-700 hover:bg-ashoka-700 dark:hover:bg-night-600 text-white font-bold px-3 py-1.5 rounded transition">Apply Online</a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

</main>

<?php get_footer(); ?>
