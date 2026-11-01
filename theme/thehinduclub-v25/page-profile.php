<?php
/**
 * The Hindu Club — Aspirant Profile & Settings Template (P2-3)
 *
 * Route: /profile/ or /my-account/
 * Houses Mode Deck, Visual Theme Engine, and 10-Avatar Selector.
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

get_header(); ?>

<main class="container-deck flex-1 py-8 px-4 sm:px-6 space-y-6" id="profileSettingsPage">
    <div class="max-w-3xl mx-auto text-center space-y-2 mb-2">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold bg-ashoka-100 dark:bg-night-800 text-ashoka-800 dark:text-amber-400 border border-ashoka-300 dark:border-night-border">
            <span>⚙️ ASPIRANT PREFERENCES</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold font-serif text-slate-900 dark:text-white">
            Personalize Your Study Desk
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
            Configure your target examination commissions, reading contrast theme, and civil service avatar. All settings persist locally and sync across your devices.
        </p>
    </div>

    <?php
    if (function_exists('thehinduclub_render_profile_settings')) {
        thehinduclub_render_profile_settings();
    }
    ?>
</main>

<?php get_footer(); ?>
