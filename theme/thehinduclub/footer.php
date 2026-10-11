<?php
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
            <li><a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="hover:text-white transition">SSC/UPSC Photo Resizer (20–50 KB)</a></li>
            <li><a href="<?php echo esc_url(home_url('/typing-test/')); ?>" class="hover:text-white transition">Live 15-Min SSC Typing Simulator</a></li>
            <li><a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="hover:text-white transition">Official Age & Cutoff Reckoner</a></li>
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

      <div class="border-t border-ashoka-700 dark:border-night-border pt-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-400 font-mono gap-3">
        <p>© 2026 TheHindu.Club — All Rights Reserved.</p>
        <div class="flex items-center gap-3">
          <a href="<?php echo esc_url(home_url('/about/')); ?>" class="hover:text-white transition">About</a>
          <span>•</span>
          <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="hover:text-white transition">Privacy Policy</a>
          <span>•</span>
          <a href="<?php echo esc_url(home_url('/disclaimer/')); ?>" class="hover:text-white transition">Disclaimer</a>
          <span>•</span>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="hover:text-white transition">Contact</a>
        </div>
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
        <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
          <div class="font-bold text-sky-600 dark:text-sky-400">📷 SSC / UPSC Photo Resizer (20–50 KB)</div>
          <div class="text-slate-500 dark:text-slate-400">Client-side offline image compressor with DOP stamp</div>
        </a>
        <a href="<?php echo esc_url(home_url('/typing-test/')); ?>" class="block p-2.5 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 border border-transparent hover:border-slate-200 dark:hover:border-night-border transition">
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
