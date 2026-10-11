<?php
/**
 * The Hindu Club Main Index / Homepage Template
 *
 * @package TheHinduClub
 * @version 1.0.0
 */

get_header(); ?>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6 space-y-6">

  <!-- EXAM MODE SWITCHER -->
  <section class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-4 shadow-sm transition-colors">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
      <div>
        <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">Personalize Your Study Desk</span>
        <h2 class="text-base font-bold text-ashoka-800 dark:text-white">What are you preparing for today?</h2>
      </div>
      
      <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-lg border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="examTabs">
        <button class="tab-btn active px-3.5 py-1.5 rounded-md transition" onclick="switchExamMode('all')">🌟 All Streams</button>
        <button class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 transition" onclick="switchExamMode('upsc')">🏛️ UPSC & State PSC</button>
        <button class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 transition" onclick="switchExamMode('ssc')">⚡ SSC & Railways</button>
        <button class="tab-btn px-3.5 py-1.5 rounded-md text-slate-600 dark:text-slate-300 transition" onclick="switchExamMode('banking')">🏦 Banking</button>
      </div>
    </div>
  </section>

  <!-- URGENT NOTIFICATION TICKER -->
  <div class="bg-amber-50 dark:bg-amber-950/40 border-l-4 border-amber-500 dark:border-amber-400 p-3 rounded-r-lg flex items-center justify-between gap-3 text-xs sm:text-sm transition-colors">
    <div class="flex items-center gap-2">
      <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
      <span class="font-bold text-amber-900 dark:text-amber-300">URGENT NOTICE:</span>
      <span class="text-amber-800 dark:text-amber-200">SSC CGL 2026 Tier-1 notification announced with 14,500+ vacancies. Photo upload requires exact 20–50 KB compression.</span>
    </div>
    <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="shrink-0 bg-amber-600 hover:bg-amber-700 text-white font-bold px-3 py-1 rounded text-xs transition">
      Resize Photo Now →
    </a>
  </div>

  <!-- CORE STUDY DECK (8 COLS / 4 COLS) -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    
    <!-- LEFT: EDITORIAL POSTS (8 COLS) -->
    <section class="lg:col-span-8 space-y-6">
      <?php
      if (have_posts()) :
          while (have_posts()) : the_post(); ?>
            <article class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-6 shadow-sm space-y-4 transition-colors">
              <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
                <span class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 px-2.5 py-0.5 rounded text-xs font-mono font-bold uppercase">
                  <?php 
                  $cats = get_the_category();
                  echo !empty($cats) ? esc_html($cats[0]->name) : 'EDITORIAL ANALYSIS';
                  ?>
                </span>
                <span class="text-xs font-mono text-slate-500"><?php echo get_the_date('d M Y'); ?></span>
              </div>

              <h2 class="text-2xl font-serif font-bold text-ashoka-900 dark:text-white leading-snug">
                <a href="<?php the_permalink(); ?>" class="hover:text-ashoka-700 dark:hover:text-amber-400 transition">
                  <?php the_title(); ?>
                </a>
              </h2>

              <div class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-sans line-clamp-3">
                <?php the_excerpt(); ?>
              </div>

              <div class="pt-2 flex items-center justify-between border-t border-slate-100 dark:border-night-border">
                <a href="<?php the_permalink(); ?>" class="text-xs font-bold text-sky-600 dark:text-sky-400 hover:underline">
                  Read Full Mains Analysis & Framework →
                </a>
                <span class="text-xs font-mono text-slate-400">⏱️ 5 Min Read</span>
              </div>
            </article>
          <?php endwhile;
      else : ?>
        <p class="text-slate-600 dark:text-slate-400 text-sm">No analysis published yet. Check back at 07:00 IST!</p>
      <?php endif; ?>

      <!-- 3 TOOLS DOCK -->
      <section class="space-y-3" id="tools-suite">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-bold text-ashoka-800 dark:text-white">Essential Aspirant Utilities Dock</h3>
          <span class="text-xs font-mono text-slate-500">100% Client-Side • Zero Uploads</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between">
            <div>
              <span class="text-2xl">📷</span>
              <h4 class="text-sm font-bold text-ashoka-900 dark:text-white mt-2">Photo, Sign & Declaration Resizer</h4>
              <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Photo (20–50 KB), Signature (10–20 KB), Declaration (50–100 KB) & DOP stamp.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="mt-4 block bg-ashoka-800 hover:bg-ashoka-700 text-white text-center py-2 rounded-lg text-xs font-bold">Open Resizer →</a>
          </div>

          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between">
            <div>
              <span class="text-2xl">⌨️</span>
              <h4 class="text-sm font-bold text-ashoka-900 dark:text-white mt-2">SSC Typing Simulator</h4>
              <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Official 15-Min DEST test with WPM & penalties.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="mt-4 block bg-officer-green hover:bg-emerald-700 text-white text-center py-2 rounded-lg text-xs font-bold">Start 15-Min Test →</a>
          </div>

          <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 flex flex-col justify-between">
            <div>
              <span class="text-2xl">🎂</span>
              <h4 class="text-sm font-bold text-ashoka-900 dark:text-white mt-2">Age & Cutoff Calculator</h4>
              <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">Calculates OBC/SC/ST/PwBD relaxations.</p>
            </div>
            <a href="<?php echo esc_url(home_url('/tools/age-calculator.html')); ?>" class="mt-4 block bg-kesar-600 hover:bg-amber-700 text-white text-center py-2 rounded-lg text-xs font-bold">Check Eligibility →</a>
          </div>
        </div>
      </section>

    </section>

    <!-- RIGHT: RADAR & QUIZ (4 COLS) -->
    <aside class="lg:col-span-4 space-y-6">
      
      <!-- Daily Question of the Day -->
      <div class="bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border p-5 shadow-sm space-y-4">
        <span class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 text-[11px] font-mono font-bold px-2 py-0.5 rounded uppercase">🎯 Question of the Day</span>
        <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
          Q. Which Article of the Indian Constitution mandates the constitution of a Finance Commission every 5 years?
        </p>
        <div class="space-y-2 text-xs font-medium">
          <button onclick="alert('Incorrect! Article 270 covers the divisible pool. Answer is Art. 280.');" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-800">A) Article 270</button>
          <button onclick="alert('Correct! Article 280 governs the appointment of the Finance Commission by the President.');" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-800">B) Article 280 (Correct)</button>
          <button onclick="alert('Incorrect! Article 275 covers statutory grants-in-aid.');" class="w-full text-left p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-800">C) Article 275</button>
        </div>
      </div>

      <!-- Testbook Affiliate Card -->
      <div class="bg-gradient-to-br from-indigo-700 to-indigo-900 text-white rounded-xl p-4 shadow-sm space-y-3">
        <span class="bg-amber-400 text-slate-900 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">CODE: HINDUCLUB</span>
        <h4 class="text-sm font-bold">50,000+ Mock Tests on Testbook</h4>
        <p class="text-xs text-indigo-100">Practice real TCS interface mocks for SSC, Banking & UPSC.</p>
        <a href="https://testbook.com" target="_blank" rel="noopener" class="block w-full bg-white text-indigo-900 text-center py-2 rounded-lg text-xs font-bold">Get Pass Pro with Discount →</a>
      </div>

    </aside>

  </div>

</main>

<?php get_footer(); ?>
