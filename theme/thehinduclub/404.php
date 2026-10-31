<?php
/**
 * 404 Recovery Hub - The Hindu Club
 *
 * Ensures that if a user mistypes a URL, they are immediately guided
 * back to the essential tools, exam hubs, or editorial analyses without friction.
 *
 * @package TheHinduClub
 * @version 1.1.0
 */

get_header(); ?>

<main class="max-w-4xl w-full mx-auto px-4 py-12 flex-1 space-y-8 font-sans text-center">
  
  <div class="space-y-4">
    <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 flex items-center justify-center text-3xl">
      🧭
    </div>
    <span class="text-xs font-mono uppercase tracking-wider text-amber-600 dark:text-amber-400 font-bold">
      Page Not Found • Aspirant Recovery Deck
    </span>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Looking for a Study Desk or Tool?
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-lg mx-auto leading-relaxed">
      The requested link does not exist or may have been relocated. Use the search bar below or explore the essential digital pillars.
    </p>
  </div>

  <!-- QUICK SEARCH BOX -->
  <div class="max-w-md mx-auto">
    <div class="relative">
      <input 
        type="text" 
        id="recoverySearch"
        placeholder="Search editorial analyses, tools, or exam hubs..." 
        onkeydown="if(event.key==='Enter') openSearchModal()"
        class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-800 text-slate-900 dark:text-white text-xs shadow-sm focus:outline-none focus:ring-2 focus:ring-officer-green"
      >
      <button onclick="openSearchModal()" class="absolute right-2 top-2 px-3 py-1.5 bg-ashoka-900 dark:bg-sky-600 hover:bg-ashoka-800 text-white rounded-lg text-xs font-bold transition">
        Search
      </button>
    </div>
  </div>

  <!-- RECOVERY SHORTCUT GRID -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 text-left pt-4">
    <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" class="p-3.5 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 hover:border-officer-green transition shadow-xs">
      <span class="text-xl">📷</span>
      <h2 class="text-xs font-bold text-slate-900 dark:text-white mt-1">Photo Resizer</h2>
      <p class="text-[11px] text-slate-500 dark:text-slate-400">Strict 20–50 KB SSC/UPSC compression</p>
    </a>

    <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="p-3.5 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 hover:border-officer-green transition shadow-xs">
      <span class="text-xl">⌨️</span>
      <h2 class="text-xs font-bold text-slate-900 dark:text-white mt-1">22 Typing Tests</h2>
      <p class="text-[11px] text-slate-500 dark:text-slate-400">SSC DEST, Banking PO & RRB TST</p>
    </a>

    <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="p-3.5 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 hover:border-officer-green transition shadow-xs">
      <span class="text-xl">🎂</span>
      <h2 class="text-xs font-bold text-slate-900 dark:text-white mt-1">Age Reckoner</h2>
      <p class="text-[11px] text-slate-500 dark:text-slate-400">Official gazette cutoff reckoning</p>
    </a>

    <a href="<?php echo esc_url(home_url('/tools/rank-calculator/')); ?>" class="p-3.5 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 hover:border-officer-green transition shadow-xs">
      <span class="text-xl">🔝</span>
      <h2 class="text-xs font-bold text-slate-900 dark:text-white mt-1">Rank Predictor</h2>
      <p class="text-[11px] text-slate-500 dark:text-slate-400">Shift normalization & AIR calculator</p>
    </a>
  </div>

  <!-- EXAM HUBS SHORTCUTS -->
  <div class="flex flex-wrap items-center justify-center gap-2 pt-2">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="bg-officer-green hover:bg-officer-emerald text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-xs">
      ← Return to Main Desk
    </a>
    <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>" class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 px-3 py-2 rounded-xl text-xs font-bold transition">
      SSC Radar
    </a>
    <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 px-3 py-2 rounded-xl text-xs font-bold transition">
      UPSC Radar
    </a>
    <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>" class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 px-3 py-2 rounded-xl text-xs font-bold transition">
      Banking Radar
    </a>
    <a href="<?php echo esc_url(home_url('/other-exams/')); ?>" class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 px-3 py-2 rounded-xl text-xs font-bold transition">
      Railways Radar
    </a>
  </div>

</main>

<?php get_footer(); ?>
