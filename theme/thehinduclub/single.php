<?php
/**
 * The Hindu Club Single Post Template
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<div id="progressBar" class="fixed top-0 left-0 h-1 bg-officer-green dark:bg-amber-400 z-50 transition-all duration-75" style="width: 0%;"></div>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
  
  <article class="lg:col-span-8 min-w-0 space-y-6">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
          <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
            <span class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 px-2.5 py-1 rounded font-bold uppercase border border-amber-300 dark:border-amber-700">
              <?php 
              $cats = get_the_category();
              echo !empty($cats) ? esc_html($cats[0]->name) : 'EDITORIAL ANALYSIS';
              ?>
            </span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500 dark:text-slate-400">Published: <?php echo get_the_date('d M Y'); ?></span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500 dark:text-slate-400">⏱️ 5 Min Read</span>
          </div>

          <h1 class="text-3xl sm:text-4xl font-serif font-bold text-ashoka-900 dark:text-white leading-tight">
            <?php the_title(); ?>
          </h1>

          <?php if (has_post_thumbnail()) : ?>
            <div class="rounded-xl overflow-hidden shadow-sm my-4 border border-slate-200 dark:border-night-border">
              <?php the_post_thumbnail('full', array('class' => 'w-full h-auto object-cover')); ?>
            </div>
          <?php endif; ?>

          <div class="space-y-4 text-base text-slate-800 dark:text-slate-200 leading-relaxed font-sans entry-content">
            <?php the_content(); ?>
          </div>

          <!-- THE GAZETTED OFFICER'S ADMINISTRATIVE VERDICT -->
          <div class="my-6 p-5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border-l-4 border-officer-green dark:border-emerald-500">
            <div class="flex items-center gap-2 mb-2 font-mono text-xs uppercase font-bold text-officer-green dark:text-emerald-400">
              <span>🖋️ The Gazetted Officer's Administrative Verdict</span>
            </div>
            <p class="text-sm italic text-slate-800 dark:text-slate-200 leading-relaxed">
              “Administrative solutions must bridge constitutional ideals with ground realities. Policy analysis in competitive exams requires identifying the root institutional constraint, citing relevant bare acts, and proposing actionable, multi-stakeholder governance frameworks.”
            </p>
          </div>

          <!-- QUICK REVISION DRILL: EDITORIAL CONCEPTUAL RECALL -->
          <div class="my-6 bg-gradient-to-br from-slate-50 to-slate-100 dark:from-night-850 dark:to-night-800 border-2 border-emerald-500/40 rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2">
              <span class="text-xs font-bold font-mono text-slate-800 dark:text-slate-200 uppercase flex items-center gap-1.5">
                <span>🧠</span> Quick Revision Drill: Editorial Concept Check
              </span>
              <span class="text-[10px] font-mono text-officer-green dark:text-emerald-400 font-bold">HIGH-YIELD RECALL</span>
            </div>
            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
              Q. In competitive examination answers, which constitutional principle harmonizes fiscal devolution with state autonomy under Article 280?
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono">
              <button onclick="handleQuickDrill(this, true, 'Cooperative Federalism balances equitable revenue redistribution under Article 280 while preserving state fiscal capacity and policy autonomy.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(B) Cooperative Federalism</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Cooperative Federalism balances equitable revenue redistribution under Article 280 while preserving state fiscal capacity and policy autonomy.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(A) Unitary Centralization</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Cooperative Federalism balances equitable revenue redistribution under Article 280 while preserving state fiscal capacity and policy autonomy.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(C) Financial Emergency (Art 360)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Cooperative Federalism balances equitable revenue redistribution under Article 280 while preserving state fiscal capacity and policy autonomy.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(D) Judicial Review (Art 32)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
            </div>
            <div class="quick-drill-explanation hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>
          </div>

          <!-- EDITORIAL ACTION STRIP (PRINT & TELEGRAM) -->
          <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 dark:border-night-border text-xs no-print">
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-bold font-mono transition shadow-sm">
              <span>📄</span>
              <span>Download Editorial PDF</span>
            </button>
            <a href="https://t.me/thehindubackups" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sky-600 dark:text-sky-400 font-bold hover:underline">
              <span>✈️ Discuss on Telegram Community &rarr;</span>
            </a>
          </div>

        <?php endwhile;
    endif; ?>
  </article>

  <!-- SIDEBAR -->
  <aside class="lg:col-span-4 min-w-0 space-y-6 sticky top-20">
    <div class="p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-3">
      <h4 class="text-xs font-mono uppercase font-bold text-officer-green dark:text-emerald-400">Fast Aspirant Engines</h4>
      <div class="space-y-2 text-xs">
        <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">📷 Photo Resizer (20–50 KB)</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">⌨️ Multi-Exam Typing Test</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">🎂 Age & Cutoff Reckoner</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
      </div>
    </div>

    <!-- TESTBOOK PASS PRO SIDEBAR AD -->
    <div class="p-5 rounded-2xl bg-gradient-to-br from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white border border-indigo-400/30 shadow-lg space-y-3 relative overflow-hidden not-prose">
      <div class="flex items-center justify-between">
        <div class="inline-flex items-center bg-white px-2.5 py-1 rounded-lg shadow-sm">
          <img src="<?php echo esc_attr(thehinduclub_testbook_logo_data_uri()); ?>" alt="Testbook Pass" class="h-5 w-auto object-contain block" loading="lazy" />
        </div>
        <span class="bg-amber-400 text-slate-950 font-extrabold px-1.5 py-0.5 rounded text-[10px] font-mono">EXTRA 10% OFF</span>
      </div>
      <div class="space-y-1">
        <h4 class="text-sm font-bold text-white leading-snug">50,000+ Mocks &amp; PYQs</h4>
        <p class="text-[11px] text-indigo-100 leading-relaxed">
          TCS iON exam pattern test series for SSC CGL, RRB NTPC, Banking &amp; State PSCs.
        </p>
      </div>
      <div class="p-2 bg-white/10 rounded-lg text-center font-mono text-xs">
        <span class="text-[10px] text-indigo-200 block">Coupon Code:</span>
        <strong class="text-amber-300 font-bold tracking-wider">P39A74</strong>
      </div>
      <a href="https://testbook.com/invite/P39A74" target="_blank" rel="nofollow sponsored" class="block w-full py-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl text-xs font-bold text-center transition shadow">
        Get Testbook Pass Pro →
      </a>
    </div>
  </aside>

</main>

<script>
  window.addEventListener('scroll', () => {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    const bar = document.getElementById('progressBar');
    if (bar) bar.style.width = scrolled + '%';
  });
</script>

<?php get_footer(); ?>
