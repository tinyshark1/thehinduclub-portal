<?php
/**
 * The Hindu Club Header Template
 *
 * @package TheHinduClub
 * @version 1.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Instant Theme Detection Script (Syncs with Device / Phone Settings) -->
  <script>
    (function() {
      const savedTheme = localStorage.getItem('thc_theme');
      const systemPrefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
      } else {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
      }
    })();
  </script>

  <!-- Tailwind Configuration -->
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            ashoka: {
              950: '#030812',
              900: '#06101E',
              800: '#0A192F',
              700: '#112240',
              600: '#1E3A5F'
            },
            officer: {
              green: '#046A38',
              emerald: '#059669',
              light: '#E8F5E9'
            },
            kesar: {
              400: '#F59E0B',
              500: '#D97706',
              600: '#B45309',
              light: '#FEF3C7'
            },
            parchment: {
              50: '#FAF9F6',
              100: '#F4F2EC'
            },
            night: {
              950: '#070D18',
              900: '#0B1424',
              850: '#0E1A2F',
              800: '#13213B',
              border: '#1F3154'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
            serif: ['"Newsreader"', 'Georgia', 'serif'],
            cinzel: ['"Cinzel"', 'serif'],
            mono: ['"JetBrains Mono"', 'monospace']
          }
        }
      }
    }
  </script>

  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-parchment-50 dark:bg-night-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col transition-colors selection:bg-kesar-light selection:text-kesar-600 dark:selection:bg-amber-900 dark:selection:text-amber-200'); ?>>
<?php wp_body_open(); ?>

  <!-- 1. LIVE ASPIRANT TELEMETRY RIBBON -->
  <aside class="bg-ashoka-900 dark:bg-black text-slate-300 text-xs py-2 px-4 border-b border-ashoka-700 dark:border-night-border transition-colors">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 font-mono">
      <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 bg-officer-green text-white px-2 py-0.5 rounded text-[11px] font-bold">
          <span class="w-2 h-2 rounded-full bg-emerald-300 animate-ping"></span>
          TODAY: <?php echo date('d M Y'); ?>
        </span>
        <span class="hidden sm:inline text-slate-500">|</span>
        <span class="hidden sm:inline text-slate-200">⏱️ UPSC Prelims 2026: <strong class="text-white">228 Days</strong></span>
        <span class="hidden md:inline text-slate-500">•</span>
        <span class="hidden md:inline text-slate-200">⏱️ SSC CGL Tier-1: <strong class="text-amber-400">19 Days</strong></span>
        <span class="hidden lg:inline text-slate-500">•</span>
        <span class="hidden lg:inline text-emerald-400 font-semibold">🟢 25,072 Active Vacancies</span>
      </div>

      <div class="flex items-center gap-3 ml-auto">
        <span class="hidden md:inline text-slate-400">⚡ 100% Free & Open Access</span>
        <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="inline-flex items-center gap-1 bg-sky-600 hover:bg-sky-500 text-white px-2.5 py-0.5 rounded text-xs font-sans font-semibold transition">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.121l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.535-.194 1.006.128.832.942z"/></svg>
          Telegram (10k+)
        </a>
      </div>
    </div>
  </aside>

  <!-- 2. BRAND HEADER -->
  <header class="bg-white dark:bg-night-900 border-b border-slate-200 dark:border-night-border sticky top-0 z-40 shadow-sm transition-colors">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
      
      <!-- Brand Seal -->
      <div class="flex items-center gap-3">
        <div class="w-11 h-11 rounded-lg bg-ashoka-800 dark:bg-night-800 text-amber-400 border border-ashoka-700 dark:border-night-border flex flex-col items-center justify-center shadow-sm shrink-0">
          <span class="font-cinzel font-bold text-sm leading-none">THC</span>
          <span class="text-[8px] font-mono tracking-tighter text-slate-300 dark:text-slate-400 uppercase mt-0.5">CLUB</span>
        </div>
        
        <div>
          <div class="flex items-center gap-2">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="text-xl sm:text-2xl font-cinzel font-bold tracking-wide text-ashoka-800 dark:text-white hover:text-ashoka-700 dark:hover:text-amber-400 transition-colors">
              THE HINDU CLUB
            </a>
            <span class="hidden sm:inline-block bg-emerald-50 dark:bg-emerald-950/40 text-officer-green dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
              STUDY SUITE
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
            From Daily Headlines to the Merit List • <span class="text-kesar-600 dark:text-amber-400 font-semibold">अख़बार से अफ़सर तक</span>
          </p>
        </div>
      </div>

      <!-- Omnisearch Trigger -->
      <div class="relative flex-1 max-w-md hidden md:block">
        <button 
          onclick="openSearchModal()" 
          class="w-full pl-9 pr-16 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white rounded-lg text-sm text-left flex items-center justify-between transition focus:outline-none"
        >
          <span class="flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="text-xs">Search Notes, Jobs, Tools...</span>
          </span>
          <kbd class="font-mono text-[10px] bg-slate-200 dark:bg-night-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300">⌘K</kbd>
        </button>
      </div>

      <!-- Controls: Theme Toggle + Fast Action Buttons -->
      <div class="flex items-center gap-2">
        <button 
          onclick="toggleTheme()" 
          id="themeToggleBtn"
          class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-night-border bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-night-700 transition"
          title="Toggle Theme"
        >
          <svg id="sunIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
          <svg id="moonIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.03 9.03 0 008.354-5.646z"/></svg>
        </button>

        <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="hidden sm:inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-800 dark:text-slate-200 px-3 py-2 rounded-lg text-xs font-bold transition">
          🛠️ 3 Tools
        </a>

        <button 
          onclick="openAuthModal()" 
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-ashoka-800 dark:border-amber-400/40 bg-ashoka-800 dark:bg-night-800 hover:bg-ashoka-700 text-white dark:text-amber-400 text-xs font-bold shadow-sm transition"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span>Sign In</span>
        </button>
      </div>
    </div>
  </header>
