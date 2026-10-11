<?php
/**
 * The Hindu Club Single Post Template
 *
 * @package TheHinduClub
 * @version 1.0.0
 */

get_header(); ?>

<div id="progressBar" class="fixed top-0 left-0 h-1 bg-officer-green dark:bg-amber-400 z-50 transition-all duration-75" style="width: 0%;"></div>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
  
  <article class="lg:col-span-8 space-y-6">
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

        <?php endwhile;
    endif; ?>
  </article>

  <!-- SIDEBAR -->
  <aside class="lg:col-span-4 space-y-6 sticky top-20">
    <div class="p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-3">
      <h4 class="text-xs font-mono uppercase font-bold text-officer-green dark:text-emerald-400">Fast Aspirant Engines</h4>
      <div class="space-y-2 text-xs">
        <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition">
          <span class="font-bold text-slate-800 dark:text-white">📷 Photo Resizer (20–50 KB)</span>
          <span class="text-slate-400">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition">
          <span class="font-bold text-slate-800 dark:text-white">⌨️ SSC 15-Min Typing Test</span>
          <span class="text-slate-400">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/age-calculator.html')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition">
          <span class="font-bold text-slate-800 dark:text-white">🎂 Age & Cutoff Reckoner</span>
          <span class="text-slate-400">→</span>
        </a>
      </div>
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
