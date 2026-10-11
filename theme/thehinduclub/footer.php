<?php
/**
 * The Hindu Club Footer Template
 *
 * @package TheHinduClub
 * @version 1.0.0
 */
?>
  <!-- SOVEREIGN FOOTER -->
  <footer class="bg-ashoka-900 dark:bg-night-950 text-slate-300 border-t border-ashoka-700 dark:border-night-border mt-12 py-10 px-4 transition-colors">
    <div class="max-w-7xl mx-auto space-y-8">
      
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-ashoka-700 dark:border-night-border pb-6">
        <div>
          <div class="flex items-center gap-2">
            <span class="font-cinzel text-xl font-bold text-white tracking-wide">THE HINDU CLUB</span>
            <span class="bg-emerald-50 dark:bg-emerald-950/40 text-officer-green dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800 text-[9px] font-mono px-2 py-0.5 rounded font-bold uppercase">INDEPENDENT SUITE</span>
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
            <li><a href="<?php echo esc_url(home_url('/tools/')); ?>" class="hover:text-white transition">All Tools Directory</a></li>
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
        <p>© <?php echo date('Y'); ?> TheHindu.Club — All Rights Reserved.</p>
        <p>100% Client-Side Privacy • Zero User Tracking</p>
      </div>

    </div>
  </footer>

  <!-- AUTH MODAL -->
  <div id="authModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-md w-full p-6 shadow-2xl relative space-y-5">
      <button onclick="closeAuthModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 dark:hover:text-white transition p-1">✕</button>
      <div class="text-center space-y-1">
        <h3 class="text-lg font-bold text-ashoka-900 dark:text-white font-cinzel">Join The Hindu Club</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Save notes, bookmark Mains questions, and track daily MCQ streaks.</p>
      </div>
      <form onsubmit="event.preventDefault(); closeAuthModal(); alert('Welcome to The Hindu Club!');" class="space-y-3 text-xs">
        <div>
          <label class="font-bold text-slate-700 dark:text-slate-300">Email Address</label>
          <input type="email" required placeholder="aspirant@example.com" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none">
        </div>
        <div>
          <label class="font-bold text-slate-700 dark:text-slate-300">Password</label>
          <input type="password" required placeholder="••••••••" class="w-full px-3 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-lg text-slate-900 dark:text-white focus:outline-none">
        </div>
        <button type="submit" class="w-full mt-2 py-2.5 bg-ashoka-800 hover:bg-ashoka-700 text-white rounded-lg font-bold text-xs shadow">
          Sign In to Study Deck →
        </button>
      </form>
    </div>
  </div>

  <script>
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
    // Live Device Setting Listener (Changes theme dynamically if phone/OS switches theme in real time)
    const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
    if (colorSchemeQuery.addEventListener) {
      colorSchemeQuery.addEventListener('change', function(e) {
        if (!localStorage.getItem('thc_theme_manual_locked')) {
          if (e.matches) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
          } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
          }
          updateThemeIcons();
        }
      });
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      if (isDark) {
        document.documentElement.classList.remove('dark');
        document.documentElement.classList.add('light');
        localStorage.setItem('thc_theme', 'light');
        localStorage.setItem('thc_theme_manual_locked', 'true');
      } else {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
        localStorage.setItem('thc_theme', 'dark');
        localStorage.setItem('thc_theme_manual_locked', 'true');
      }
      updateThemeIcons();
    }
    document.addEventListener('DOMContentLoaded', updateThemeIcons);
    function openAuthModal() { document.getElementById('authModal').classList.remove('hidden'); }
    function closeAuthModal() { document.getElementById('authModal').classList.add('hidden'); }
  </script>

  <?php wp_footer(); ?>
</body>
</html>
