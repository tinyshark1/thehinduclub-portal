import os
import base64
import re

def main():
    root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    assets_logo = os.path.join(root, 'assets', 'logo.png')
    with open(assets_logo, 'rb') as f:
        logo_b64 = base64.b64encode(f.read()).decode('utf-8')

    logo_src = f"data:image/png;base64,{logo_b64}"

    theme_dir = os.path.join(root, 'theme', 'thehinduclub')

    # 1. HEADER.PHP
    header_content = f'''<?php
/**
 * The Hindu Club Header Template
 *
 * @package TheHinduClub
 * @version 1.0.1
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Instant Theme Detection Script (Syncs with Device / Phone Settings) -->
  <script>
    (function() {{
      const savedTheme = localStorage.getItem('thc_theme');
      const systemPrefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
      if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {{
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
      }} else {{
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
      }}
    }})();
  </script>

  <!-- Typography -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Direct Synchronous Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {{
      darkMode: 'class',
      theme: {{
        extend: {{
          colors: {{
            ashoka: {{
              950: '#030812',
              900: '#06101E',
              800: '#0A192F',
              700: '#112240',
              600: '#1E3A5F',
              500: '#2A4E7E'
            }},
            officer: {{
              green: '#046A38',
              emerald: '#059669',
              light: '#E8F5E9',
              dark: '#034524'
            }},
            kesar: {{
              400: '#F59E0B',
              500: '#D97706',
              600: '#B45309',
              light: '#FEF3C7',
              dark: '#78350F'
            }},
            parchment: {{
              50: '#FAF9F6',
              100: '#F4F2EC',
              200: '#EAE6DD'
            }},
            night: {{
              950: '#070D18',
              900: '#0B1424',
              850: '#0E1A2F',
              800: '#13213B',
              750: '#182846',
              700: '#1C2E52',
              border: '#1F3154',
              borderSubtle: '#182744'
            }}
          }},
          fontFamily: {{
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
            serif: ['"Newsreader"', 'Georgia', 'serif'],
            cinzel: ['"Cinzel"', 'serif'],
            mono: ['"JetBrains Mono"', 'monospace']
          }}
        }}
      }}
    }};
  </script>

  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-parchment-50 dark:bg-night-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-kesar-light selection:text-kesar-600 dark:selection:bg-amber-900 dark:selection:text-amber-200'); ?>>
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
        <span class="hidden sm:inline text-slate-200">⏱️ UPSC CSE Prelims: <strong class="text-white">228 Days</strong></span>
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
      
      <!-- Brand Logo (Embedded Base64: 100% Zero-404 Guarantee) -->
      <div class="flex items-center gap-3">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2">
          <img src="{logo_src}" alt="theHINDU.club" class="h-8 sm:h-9 w-auto object-contain bg-white dark:bg-white/95 px-2 py-1 rounded-md shadow-sm">
        </a>
        <div class="hidden sm:block">
          <div class="flex items-center gap-2">
            <span class="text-xs font-mono font-bold uppercase tracking-wider text-ashoka-800 dark:text-slate-200">EXAM PORTAL</span>
            <span class="bg-emerald-50 dark:bg-emerald-950/40 text-officer-green dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
              STUDY SUITE
            </span>
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">
            From Daily Headlines to the Merit List • <span class="text-kesar-600 dark:text-amber-400 font-semibold">अख़बार से अफ़सर तक</span>
          </p>
        </div>
      </div>

      <!-- Quick Finder / Instant Omnisearch Bar -->
      <div class="relative flex-1 max-w-md hidden md:block">
        <button 
          onclick="openSearchModal()" 
          class="w-full pl-9 pr-16 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white rounded-lg text-sm text-left flex items-center justify-between transition focus:outline-none focus:ring-2 focus:ring-ashoka-700 dark:focus:ring-sky-500"
        >
          <span class="flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <span class="text-xs text-slate-500 dark:text-slate-400">Search Article 270, Photo Resizer, SSC CGL...</span>
          </span>
          <kbd class="font-mono text-[10px] bg-slate-200 dark:bg-night-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-night-border">⌘K</kbd>
        </button>
      </div>

      <!-- Action Items: Theme Toggle + Fast Tools + Sign In -->
      <div class="flex items-center gap-2">
        
        <!-- THEME SWITCHER BUTTON -->
        <button 
          onclick="toggleTheme()" 
          id="themeToggleBtn"
          class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-night-border bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-night-700 transition"
          title="Toggle Light / Dark Mode"
          aria-label="Toggle Theme"
        >
          <svg id="sunIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <svg id="moonIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.03 9.03 0 008.354-5.646z"/>
          </svg>
        </button>

        <a href="#tools-suite" class="hidden sm:inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-transparent dark:border-night-border px-3 py-2 rounded-lg text-xs font-bold transition">
          <span>🛠️ 3 Tools</span>
        </a>

        <!-- SIGN IN / JOIN CLUB BUTTON -->
        <button 
          onclick="openAuthModal()" 
          id="headerUserBtn"
          class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-ashoka-800 dark:border-amber-400/40 bg-ashoka-800 dark:bg-night-800 hover:bg-ashoka-700 dark:hover:bg-night-700 text-white dark:text-amber-400 text-xs font-bold shadow-sm transition"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          <span id="headerUserLabel">Sign In</span>
        </button>

      </div>
    </div>

    <!-- Category Navigation Strip -->
    <nav class="bg-slate-50 dark:bg-night-950 border-t border-slate-200 dark:border-night-border px-4 py-1.5 overflow-x-auto whitespace-nowrap custom-scroll transition-colors">
      <div class="max-w-7xl mx-auto flex items-center gap-1 text-xs font-semibold text-slate-600 dark:text-slate-300">
        <a href="#editorial-analysis" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-white transition">📰 Daily Editorial Breakdown</a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="#current-affairs" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-white transition">⚡ 5-Min Current Affairs</a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="#daily-quiz" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-white transition">🎯 Question of the Day</a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="#job-radar" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-white transition">💼 Active Job Radar <span class="bg-red-500 text-white px-1.5 py-0.2 rounded-full text-[10px] ml-1">14k+</span></a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-sky-400 text-sky-700 dark:text-sky-400 transition">📷 Photo Resizer (20-50 KB)</a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-emerald-400 text-emerald-700 dark:text-emerald-400 transition">⌨️ SSC Typing Simulator</a>
        <span class="text-slate-300 dark:text-slate-700">/</span>
        <a href="<?php echo esc_url(home_url('/tools/age-calculator.html')); ?>" class="px-3 py-1.5 rounded-md hover:bg-white dark:hover:bg-night-850 hover:text-ashoka-800 dark:hover:text-amber-400 text-amber-700 dark:text-amber-400 transition">🎂 Age Reckoner</a>
      </div>
    </nav>
  </header>
'''
    with open(os.path.join(theme_dir, 'header.php'), 'w', encoding='utf-8') as f:
        f.write(header_content)
    print("header.php updated.")

    # 2. FOOTER.PHP
    footer_content = '''<?php
/**
 * The Hindu Club Footer Template
 *
 * @package TheHinduClub
 * @version 1.0.1
 */
?>
  <!-- DIGNIFIED SOVEREIGN FOOTER (COMPLETELY LEGALLY INDEPENDENT) -->
  <footer class="bg-ashoka-900 dark:bg-night-950 text-slate-300 border-t border-ashoka-700 dark:border-night-border mt-12 py-10 px-4 transition-colors">
    <div class="max-w-7xl mx-auto space-y-8">
      
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-ashoka-700 dark:border-night-border pb-6">
        <div>
          <div class="flex items-center gap-2">
            <span class="font-cinzel text-xl font-bold text-white tracking-wide">THE HINDU CLUB</span>
            <span class="badge-gazetted text-[9px] font-mono px-2 py-0.5 rounded font-bold uppercase">INDEPENDENT SUITE</span>
          </div>
          <p class="text-xs text-slate-400 mt-1">
            Democratizing Civil Services & Competitive Exam Intelligence Across India • अख़बार से अफ़सर तक
          </p>
        </div>
        <div class="text-xs font-mono text-slate-400">
          Built with pride for Bharat's future administrators.
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-xs">
        <div>
          <h4 class="font-bold text-amber-400 uppercase font-mono mb-2">Essential Fast Tools</h4>
          <ul class="space-y-1.5 text-slate-300">
            <li><a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="hover:text-white transition">SSC/UPSC Photo Resizer (20–50 KB)</a></li>
            <li><a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="hover:text-white transition">Live 15-Min SSC Typing Simulator</a></li>
            <li><a href="<?php echo esc_url(home_url('/tools/age-calculator.html')); ?>" class="hover:text-white transition">Official Age & Cutoff Reckoner</a></li>
            <li><a href="<?php echo esc_url(home_url('/tools/index.html')); ?>" class="hover:text-white transition">All Tools Directory</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-bold text-amber-400 uppercase font-mono mb-2">Daily Study Cadence</h4>
          <ul class="space-y-1.5 text-slate-300">
            <li><span class="text-slate-400">07:00 IST:</span> Daily Current Affairs Digest</li>
            <li><span class="text-slate-400">08:00 IST:</span> Editorial Analysis & Mains Framework</li>
            <li><span class="text-slate-400">11:00 IST:</span> Government Job Vacancy Radar</li>
            <li><span class="text-slate-400">21:00 IST:</span> Daily Prelims Revision MCQ</li>
          </ul>
        </div>
        <div>
          <h4 class="font-bold text-amber-400 uppercase font-mono mb-2">Legal & Fair Dealing Notice</h4>
          <p class="text-slate-400 text-[11px] leading-relaxed">
            The Hindu Club is an independent academic research and educational portal. It is <strong>not affiliated with, endorsed by, or associated with The Hindu newspaper (Kasturi & Sons Ltd.)</strong>. All analysis and commentary are published strictly under Section 52 of the Indian Copyright Act for non-commercial educational review and study.
          </p>
        </div>
      </div>

      <div class="border-t border-ashoka-700 dark:border-night-border pt-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500 font-mono gap-2">
        <p>© 2026 TheHindu.Club — All Rights Reserved.</p>
        <p>100% Client-Side Privacy • Zero User Tracking</p>
      </div>

    </div>
  </footer>

  <!-- OMNISEARCH MODAL (TRIGGERED VIA COMMAND+K / CTRL+K OR SEARCH BAR) -->
  <div id="searchModal" class="fixed inset-0 z-50 hidden flex items-start justify-center pt-20 p-4 bg-black/60 backdrop-blur-sm transition-opacity">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-xl w-full p-4 shadow-2xl space-y-4 animate-in fade-in zoom-in-95 duration-150">
      <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <input 
          type="text" 
          id="omniSearchInput"
          oninput="handleOmniSearch(this.value)"
          placeholder="Search by topic, article, tool or job vacancy..." 
          class="w-full pl-11 pr-12 py-3 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-ashoka-800 dark:focus:ring-sky-500"
        >
        <button onclick="closeSearchModal()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-xs font-mono text-slate-400 hover:text-slate-600 dark:hover:text-white">
          ESC
        </button>
      </div>

      <!-- Live Search Results Container -->
      <div class="max-h-80 overflow-y-auto space-y-2 text-xs" id="omniResults">
        <div class="text-[11px] font-mono text-slate-400 uppercase tracking-wider px-2">Quick Shortcuts</div>
        <a href="#editorial-analysis" onclick="closeSearchModal()" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
          <div class="font-bold text-slate-900 dark:text-white">📰 16th Finance Commission & Article 270 Analysis</div>
          <div class="text-slate-500 dark:text-slate-400">GS Paper II • Published today at 07:00 IST</div>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/photo-resizer.html')); ?>" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
          <div class="font-bold text-sky-600 dark:text-sky-400">📷 SSC / UPSC Photo Resizer (20–50 KB)</div>
          <div class="text-slate-500 dark:text-slate-400">Client-side offline image compressor with DOP stamp</div>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/typing-test.html')); ?>" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
          <div class="font-bold text-emerald-600 dark:text-emerald-400">⌨️ 15-Minute Official DEST Typing Simulator</div>
          <div class="text-slate-500 dark:text-slate-400">Measure key depressions and SSC error penalties</div>
        </a>
        <a href="#job-radar" onclick="closeSearchModal()" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
          <div class="font-bold text-amber-600 dark:text-amber-400">💼 SSC CGL 2026 (14,500+ Vacancies)</div>
          <div class="text-slate-500 dark:text-slate-400">Application deadline: 30 Oct 2026</div>
        </a>
      </div>
    </div>
  </div>

  <!-- AUDIO BRIEFING FLOATING DOCK -->
  <div id="audioDock" class="fixed bottom-4 left-4 right-4 md:left-auto md:right-4 md:w-96 z-40 hidden bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-4 shadow-2xl animate-in slide-in-from-bottom duration-200">
    <div class="flex items-center justify-between gap-3 mb-2">
      <div class="flex items-center gap-2">
        <div class="w-8 h-8 rounded-lg bg-ashoka-800 dark:bg-night-800 text-amber-400 flex items-center justify-center font-bold text-xs">
          🎧
        </div>
        <div>
          <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">16th Finance Commission Digest</h4>
          <span class="text-[10px] font-mono text-slate-400">Audio Briefing • 5m 24s</span>
        </div>
      </div>
      <button onclick="toggleAudioBriefing()" class="text-slate-400 hover:text-slate-700 dark:hover:text-white p-1">
        ✕
      </button>
    </div>

    <!-- Waveform & Play Controls -->
    <div class="flex items-center justify-between gap-3 bg-slate-50 dark:bg-night-800 p-2.5 rounded-xl border border-slate-100 dark:border-night-border">
      <button id="playPauseBtn" onclick="togglePlayPause()" class="w-8 h-8 rounded-full bg-ashoka-800 dark:bg-amber-500 text-white dark:text-slate-950 flex items-center justify-center text-xs font-bold transition">
        ▶
      </button>

      <!-- Waveform Bars -->
      <div class="flex items-center gap-1 flex-1 h-5 justify-center">
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-1"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-2"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-3"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-4"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-2"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-1"></span>
        <span class="w-1 bg-ashoka-700 dark:bg-sky-400 rounded-full animate-wave-3"></span>
      </div>

      <!-- Playback Speed -->
      <button onclick="cycleAudioSpeed(this)" class="px-2 py-1 bg-white dark:bg-night-700 border border-slate-200 dark:border-night-border rounded text-[10px] font-mono font-bold text-slate-700 dark:text-slate-300">
        1.0x
      </button>
    </div>
  </div>

  <!-- ASPIRANT MEMBERSHIP & SIGNUP MODAL -->
  <div id="authModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-md w-full p-6 shadow-2xl relative space-y-5 animate-in fade-in zoom-in-95 duration-150">
      
      <!-- Close Button -->
      <button onclick="closeAuthModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 dark:hover:text-white transition p-1">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>

      <!-- Modal Header -->
      <div class="text-center space-y-1">
        <div class="w-12 h-12 mx-auto rounded-xl bg-ashoka-800 dark:bg-night-800 text-amber-400 flex items-center justify-center border border-ashoka-700 dark:border-night-border mb-2">
          <span class="font-cinzel font-bold text-base">THC</span>
        </div>
        <h3 class="text-lg font-bold text-ashoka-900 dark:text-white font-cinzel">Join The Hindu Club</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Save notes, bookmark Mains questions, and track daily MCQ streaks.</p>
      </div>

      <!-- Auth Tabs: Sign In / Create Account -->
      <div class="flex p-1 bg-slate-100 dark:bg-night-800 rounded-lg text-xs font-bold">
        <button onclick="switchAuthTab('login')" id="authTabLogin" class="flex-1 py-2 rounded-md bg-white dark:bg-night-700 text-ashoka-800 dark:text-white shadow-sm transition">
          Sign In
        </button>
        <button onclick="switchAuthTab('signup')" id="authTabSignup" class="flex-1 py-2 rounded-md text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
          Create Account
        </button>
      </div>

      <!-- Form Inputs -->
      <form onsubmit="handleAuthSubmit(event)" class="space-y-3 text-xs">
        <div id="signupNameField" class="hidden space-y-1">
          <label class="font-bold text-slate-700 dark:text-slate-300">Full Name</label>
          <input type="text" id="userNameInput" placeholder="e.g. Rajat Verma" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-ashoka-800">
        </div>

        <div class="space-y-1">
          <label class="font-bold text-slate-700 dark:text-slate-300">Email Address</label>
          <input type="email" required placeholder="aspirant@example.com" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-ashoka-800">
        </div>

        <div class="space-y-1">
          <label class="font-bold text-slate-700 dark:text-slate-300">Password</label>
          <input type="password" required placeholder="••••••••" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-ashoka-800">
        </div>

        <div id="signupExamField" class="hidden space-y-1">
          <label class="font-bold text-slate-700 dark:text-slate-300">Target Examination</label>
          <select class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-ashoka-800">
            <option>UPSC Civil Services (CSE 2026)</option>
            <option>SSC CGL / CHSL</option>
            <option>State PSC (UPPSC, BPSC, MPSC, MPPSC)</option>
            <option>Banking (SBI PO / IBPS PO)</option>
            <option>Railways (RRB NTPC)</option>
          </select>
        </div>

        <button type="submit" id="authSubmitBtn" class="w-full mt-2 py-2.5 bg-ashoka-800 hover:bg-ashoka-700 dark:bg-amber-500 dark:hover:bg-amber-600 text-white dark:text-slate-950 rounded-lg font-bold text-xs shadow transition">
          Continue to Study Deck →
        </button>
      </form>

      <!-- Member Perks Checklist -->
      <div class="p-3 bg-slate-50 dark:bg-night-800 rounded-lg text-[11px] text-slate-600 dark:text-slate-300 space-y-1">
        <div class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-white">
          <span>✓</span> 100% Free Aspirant Membership Perks:
        </div>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-normal">
          • Auto-save Mains model answers • Track daily MCQ accuracy streaks • Zero ad popups • Instant Telegram alerts.
        </p>
      </div>

    </div>
  </div>

  <!-- Toast Notification -->
  <div id="appToast" class="fixed bottom-5 right-5 z-50 hidden bg-ashoka-800 dark:bg-night-800 text-white border border-ashoka-700 dark:border-amber-400/30 px-4 py-3 rounded-xl shadow-xl text-xs flex items-center gap-2">
    <span class="text-emerald-400 font-bold" id="toastIcon">✓</span>
    <span id="toastMsg">Welcome! Study account verified.</span>
  </div>

  <!-- JAVASCRIPT: INSTANT INTERACTION LOGIC & SYSTEM CONTROLLERS -->
  <script>
    const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function applyTheme(themeName) {
      if (themeName === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
      } else {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
      }
      updateThemeIcons();
    }

    function updateThemeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      const sunIcon = document.getElementById('sunIcon');
      const moonIcon = document.getElementById('moonIcon');
      if (sunIcon && moonIcon) {
        if (isDark) {
          sunIcon.classList.remove('hidden');
          moonIcon.classList.add('hidden');
        } else {
          sunIcon.classList.add('hidden');
          moonIcon.classList.remove('hidden');
        }
      }
    }

    if (colorSchemeQuery.addEventListener) {
      colorSchemeQuery.addEventListener('change', function(e) {
        if (!localStorage.getItem('thc_theme_manual_locked')) {
          applyTheme(e.matches ? 'dark' : 'light');
          showToast(e.matches ? '📱 Switched to Dark Mode (device sync)' : '📱 Switched to Light Mode (device sync)');
        }
      });
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      const newTheme = isDark ? 'light' : 'dark';
      applyTheme(newTheme);
      localStorage.setItem('thc_theme', newTheme);
      localStorage.setItem('thc_theme_manual_locked', 'true');
      showToast(newTheme === 'dark' ? '🌙 Dark Mode Activated' : '☀️ Light Mode Activated');
    }

    document.addEventListener('DOMContentLoaded', updateThemeIcons);

    function switchExamMode(mode) {
      document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('active', 'bg-ashoka-800', 'text-white', 'dark:bg-night-700');
        b.classList.add('text-slate-600', 'dark:text-slate-300');
      });
      const activeBtn = document.getElementById('tab-' + mode);
      if (activeBtn) {
        activeBtn.classList.add('active', 'bg-ashoka-800', 'text-white');
        activeBtn.classList.remove('text-slate-600', 'dark:text-slate-300');
      }

      const rows = document.querySelectorAll('.job-row');
      rows.forEach(r => {
        if (mode === 'all') {
          r.classList.remove('hidden');
        } else {
          if (r.classList.contains(mode)) {
            r.classList.remove('hidden');
          } else {
            r.classList.add('hidden');
          }
        }
      });

      const notice = document.getElementById('streamFilterNotice');
      const noticeText = document.getElementById('streamFilterNoticeText');
      if (notice && noticeText) {
        if (mode === 'all') {
          notice.classList.add('hidden');
        } else {
          const names = {
            upsc: '🏛️ Filter Active: UPSC CSE & State Administrative Services syllabus curated.',
            ssc: '⚡ Filter Active: SSC CGL, CHSL & Railway Vacancies prioritize.',
            banking: '🏦 Filter Active: SBI PO, IBPS & RBI Grade B streams highlighted.'
          };
          noticeText.innerText = names[mode] || 'Stream filter active.';
          notice.classList.remove('hidden');
        }
      }
    }

    let userFontSize = 16;
    function adjustFontSize(delta) {
      userFontSize = Math.min(22, Math.max(13, userFontSize + delta));
      const el = document.getElementById('editorialBody');
      if (el) {
        el.style.fontSize = userFontSize + 'px';
        el.style.lineHeight = (userFontSize * 1.6) + 'px';
      }
    }

    function checkQuiz(btn, isCorrect) {
      const parent = document.getElementById('quizOptions');
      if (!parent) return;
      const buttons = parent.querySelectorAll('button');
      buttons.forEach(b => {
        b.disabled = true;
        b.classList.remove('hover:bg-slate-50', 'dark:hover:bg-night-700');
      });

      const feedback = document.getElementById('quizFeedback');
      if (isCorrect) {
        btn.classList.add('bg-emerald-50', 'dark:bg-emerald-950/60', 'border-emerald-500', 'text-officer-green', 'dark:text-emerald-300', 'font-bold');
        btn.querySelector('.indicator').innerText = '✓ Correct';
        if (feedback) {
          feedback.className = 'text-xs p-3 rounded-lg leading-relaxed bg-emerald-50 dark:bg-emerald-950/40 text-emerald-900 dark:text-emerald-200 border border-emerald-300 dark:border-emerald-700';
          feedback.innerHTML = '<strong>Explanation:</strong> Under Article 280, the President constitutes the Finance Commission every five years to recommend the distribution of net tax proceeds between the Union and States.';
          feedback.classList.remove('hidden');
        }
      } else {
        btn.classList.add('bg-rose-50', 'dark:bg-rose-950/60', 'border-rose-500', 'text-rose-700', 'dark:text-rose-300');
        btn.querySelector('.indicator').innerText = '✗ Incorrect';
        buttons.forEach(b => {
          if (b.innerText.includes('Article 280')) {
            b.classList.add('bg-emerald-50', 'dark:bg-emerald-950/60', 'border-emerald-500', 'text-officer-green', 'dark:text-emerald-300', 'font-bold');
            b.querySelector('.indicator').innerText = '✓ Correct Answer';
          }
        });
        if (feedback) {
          feedback.className = 'text-xs p-3 rounded-lg leading-relaxed bg-rose-50 dark:bg-rose-950/40 text-rose-900 dark:text-rose-200 border border-rose-300 dark:border-rose-700';
          feedback.innerHTML = '<strong>Explanation:</strong> Incorrect. The correct answer is <strong>Article 280</strong>. Article 270 governs the divisible pool, while Article 275 covers statutory grants-in-aid.';
          feedback.classList.remove('hidden');
        }
      }
    }

    function toggleAnswer() {
      const content = document.getElementById('modelAnswerContent');
      const chevron = document.getElementById('answerChevron');
      const label = document.getElementById('answerToggleText');
      if (content) {
        const isHidden = content.classList.contains('hidden');
        if (isHidden) {
          content.classList.remove('hidden');
          chevron.classList.add('rotate-180');
          label.innerText = '📖 Hide Model Answer Framework';
        } else {
          content.classList.add('hidden');
          chevron.classList.remove('rotate-180');
          label.innerText = '📖 Click to Reveal Model Answer Framework';
        }
      }
    }

    function toggleAudioBriefing() {
      const dock = document.getElementById('audioDock');
      if (dock) {
        dock.classList.toggle('hidden');
      }
    }

    let isAudioPlaying = false;
    function togglePlayPause() {
      isAudioPlaying = !isAudioPlaying;
      const btn = document.getElementById('playPauseBtn');
      if (btn) {
        btn.innerText = isAudioPlaying ? '❚❚' : '▶';
      }
    }

    const speeds = ['1.0x', '1.25x', '1.5x', '2.0x'];
    let speedIdx = 0;
    function cycleAudioSpeed(btn) {
      speedIdx = (speedIdx + 1) % speeds.length;
      btn.innerText = speeds[speedIdx];
    }

    function toggleBookmark(btn) {
      const icon = btn.querySelector('.bookmark-icon');
      if (icon) {
        const isSaved = icon.getAttribute('fill') === 'currentColor';
        if (isSaved) {
          icon.setAttribute('fill', 'none');
          btn.classList.remove('text-amber-500');
          btn.classList.add('text-slate-400');
          showToast('Removed from reading bookmarks.');
        } else {
          icon.setAttribute('fill', 'currentColor');
          btn.classList.remove('text-slate-400');
          btn.classList.add('text-amber-500');
          showToast('Saved to your Aspirant Bookmarks!');
        }
      }
    }

    function openSearchModal() {
      const modal = document.getElementById('searchModal');
      if (modal) {
        modal.classList.remove('hidden');
        document.getElementById('omniSearchInput').focus();
      }
    }
    function closeSearchModal() {
      const modal = document.getElementById('searchModal');
      if (modal) modal.classList.add('hidden');
    }

    window.addEventListener('keydown', function(e) {
      if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        openSearchModal();
      }
      if (e.key === 'Escape') {
        closeSearchModal();
        closeAuthModal();
      }
    });

    function openAuthModal() {
      const m = document.getElementById('authModal');
      if (m) m.classList.remove('hidden');
    }
    function closeAuthModal() {
      const m = document.getElementById('authModal');
      if (m) m.classList.add('hidden');
    }
    function switchAuthTab(tab) {
      const btnLogin = document.getElementById('authTabLogin');
      const btnSignup = document.getElementById('authTabSignup');
      const nameField = document.getElementById('signupNameField');
      const examField = document.getElementById('signupExamField');
      const submitBtn = document.getElementById('authSubmitBtn');

      if (tab === 'signup') {
        btnLogin.className = 'flex-1 py-2 rounded-md text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition';
        btnSignup.className = 'flex-1 py-2 rounded-md bg-white dark:bg-night-700 text-ashoka-800 dark:text-white shadow-sm transition';
        nameField.classList.remove('hidden');
        examField.classList.remove('hidden');
        submitBtn.innerText = 'Create Free Aspirant Account →';
      } else {
        btnSignup.className = 'flex-1 py-2 rounded-md text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition';
        btnLogin.className = 'flex-1 py-2 rounded-md bg-white dark:bg-night-700 text-ashoka-800 dark:text-white shadow-sm transition';
        nameField.classList.add('hidden');
        examField.classList.add('hidden');
        submitBtn.innerText = 'Sign In to Study Deck →';
      }
    }

    function handleAuthSubmit(e) {
      e.preventDefault();
      closeAuthModal();
      showToast('✓ Welcome back! Study session synced.');
      const label = document.getElementById('headerUserLabel');
      if (label) label.innerText = 'Rajat (Aspirant)';
    }

    function showToast(msg) {
      const toast = document.getElementById('appToast');
      const msgEl = document.getElementById('toastMsg');
      if (toast && msgEl) {
        msgEl.innerText = msg;
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 3500);
      }
    }
  </script>

<?php wp_footer(); ?>
</body>
</html>
'''
    with open(os.path.join(theme_dir, 'footer.php'), 'w', encoding='utf-8') as f:
        f.write(footer_content)
    print("footer.php updated.")

    # 3. INDEX.PHP (FULL RICH DASHBOARD WITH WORDPRESS INTEGRATION)
    index_content = '''<?php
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
'''
    with open(os.path.join(theme_dir, 'index.php'), 'w', encoding='utf-8') as f:
        f.write(index_content)
    print("index.php updated.")

    # 4. FUNCTIONS.PHP (Clean up enqueueing to not mess with direct Tailwind in head)
    functions_content = '''<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 1.0.1
 */

if (!defined('ABSPATH')) {
    exit;
}

function thehinduclub_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    register_nav_menus(array(
        'primary' => __('Primary Navigation Bar', 'thehinduclub'),
        'tools'   => __('Tools Quick Strip', 'thehinduclub'),
    ));
}
add_action('after_setup_theme', 'thehinduclub_theme_setup');

function thehinduclub_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'thehinduclub-style',
        get_stylesheet_uri(),
        array(),
        '1.0.1'
    );
}
add_action('wp_enqueue_scripts', 'thehinduclub_enqueue_assets');

// Custom post type for jobs
function thehinduclub_register_cpts() {
    register_post_type('job_vacancy', array(
        'labels' => array(
            'name'          => __('Vacancies', 'thehinduclub'),
            'singular_name' => __('Job Vacancy', 'thehinduclub'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'vacancies'),
        'supports'     => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon'    => 'dashicons-id-alt',
        'show_in_rest' => true,
    ));
}
add_action('init', 'thehinduclub_register_cpts');
'''
    with open(os.path.join(theme_dir, 'functions.php'), 'w', encoding='utf-8') as f:
        f.write(functions_content)
    print("functions.php updated.")

if __name__ == '__main__':
    main()
