<?php
/**
 * The Hindu Club Standard Page Template
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-4xl w-full mx-auto px-4 py-8 flex-1 space-y-6">
  
  <article class="space-y-6 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 sm:p-10 shadow-sm transition-colors">
    
    <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="text-slate-500 hover:text-ashoka-800 dark:hover:text-amber-400">HOME</a>
      <span class="text-slate-400">/</span>
      <span class="text-officer-green dark:text-emerald-400 uppercase font-bold"><?php the_title(); ?></span>
    </div>

    <h1 class="text-3xl sm:text-4xl font-serif font-bold text-ashoka-900 dark:text-white leading-tight">
      <?php the_title(); ?>
    </h1>

    <div class="border-t border-slate-100 dark:border-night-border pt-2"></div>

    <div class="space-y-4 text-base text-slate-800 dark:text-slate-200 leading-relaxed font-sans entry-content prose dark:prose-invert max-w-none">
      <?php
      if (have_posts()) :
          while (have_posts()) : the_post();
              the_content();
          endwhile;
      endif;
      ?>
    </div>

  </article>

</main>

<?php get_footer(); ?>
