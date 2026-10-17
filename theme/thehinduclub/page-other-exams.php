<?php
/**
 * Template Name: Railways & Other Govt Exams Hub 2026-2027
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- 1. HERO COMMISSION GATEWAY -->
  <div class="bg-gradient-to-br from-amber-950 via-ashoka-900 to-ashoka-800 text-white p-6 sm:p-8 rounded-2xl border border-amber-800/60 shadow-lg relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 bg-amber-500/20 text-amber-300 border border-amber-500/40 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
          <span>🚆 RAILWAYS RRB, DEFENCE & STATE PSC PORTAL • 2026–2027</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
          Railways & Other Government Careers Hub
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
          Comprehensive tracking for <strong>RRB NTPC, RRB ALP, Group D (Level-1), Technician, Defence & State PSCs</strong>. Direct official portal access and verified gazetted notifications.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
        <a href="https://rrbapply.gov.in" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 bg-white text-ashoka-900 hover:bg-slate-100 px-4 py-2.5 rounded-xl text-xs font-bold transition shadow">
          <span>Official rrbapply.gov.in Portal ↗</span>
        </a>
        <a href="https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/Annual_Calendar_RRB_2026.pdf" 
           download="RRB-Annual-Recruitment-Calendar-2026-2027-[thehindu.club].pdf"
           onclick="thcBrandedPdf(event, this.href, 'RRB-Annual-Recruitment-Calendar-2026-2027-[thehindu.club].pdf')"
           class="inline-flex items-center justify-center gap-1.5 bg-amber-600 hover:bg-amber-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold font-mono transition shadow">
          <span>📥 Download RRB Calendar PDF [thehindu.club]</span>
        </a>
      </div>
    </div>
  </div>

  <!-- 2. QUICK STATS BAR -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">RAILWAYS CENTRAL RECRUITMENT</span>
      <strong class="text-base text-slate-900 dark:text-white font-extrabold">50,000+ Posts</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">RRB ALP VACANCIES</span>
      <strong class="text-base text-emerald-600 dark:text-emerald-400 font-extrabold">18,799 Posts</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">NTPC CBT-1 EXAM</span>
      <strong class="text-base text-amber-600 dark:text-amber-400 font-extrabold">Dec 2026 / Jan 2027</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">AGE RELIEF</span>
      <strong class="text-base text-sky-600 dark:text-sky-400 font-extrabold">+3 Yrs COVID Relief</strong>
    </div>
  </div>

  <!-- 3. INTERACTIVE 3-TIER STATUS FILTER & LIVE TABLE -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      <div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">
          Railways RRB & Other Central Recruitments (Live Status)
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Verified against Railway Recruitment Control Board (RRCB) Centralized Employment Notices (CEN).
        </p>
      </div>

      <!-- 3-TIER TABS -->
      <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-night-800 rounded-xl text-xs font-bold" id="rrbTabs">
        <button onclick="filterRrbStatus('all')" class="rrb-tab active px-3 py-1.5 rounded-lg bg-white dark:bg-night-700 text-ashoka-900 dark:text-white shadow-xs transition">All (4)</button>
        <button onclick="filterRrbStatus('active')" class="rrb-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟢 Open / Live</button>
        <button onclick="filterRrbStatus('upcoming')" class="rrb-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟡 Upcoming</button>
        <button onclick="filterRrbStatus('closed')" class="rrb-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">⚪ Concluded / Closed</button>
      </div>
    </div>

    <!-- RRB TABLE -->
    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3.5">Board & Examination</th>
            <th class="p-3.5 text-right">Vacancies</th>
            <th class="p-3.5">Eligibility</th>
            <th class="p-3.5">Important Dates</th>
            <th class="p-3.5 text-center">Status</th>
            <th class="p-3.5 text-center">Downloads & Portal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          
          <!-- NTPC GRADUATE CEN 05/2024 -->
          <tr class="rrb-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">RRB NTPC Graduate Level (CEN 05/2024)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Station Master, Goods Train Manager, Chief Commercial Clerk</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">8,113</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree in Any Discipline (18–36 Yrs with Covid Relief)
              <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 20 Oct</span>
              <span class="font-bold text-amber-600 dark:text-amber-400">CBT-1 Exam: Dec 2026 / Jan 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Application Scrutiny On</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://rrbapply.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">RRB Portal ↗</a>
              <a href="https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/CEN_05_2024_NTPC_Graduates.pdf" 
                 download="RRB-NTPC-Graduate-CEN-05-2024-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'RRB-NTPC-Graduate-CEN-05-2024-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- RRB ALP CEN 01/2024 -->
          <tr class="rrb-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">RRB Assistant Loco Pilot (ALP CEN 01/2024)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Locomotive Engine Operators across 16 Zonal Railways</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">18,799</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Matriculation + ITI / Diploma in Engineering (18–33 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Concluded</span>
              <span class="font-bold text-emerald-600 dark:text-emerald-400">CBT-1 Exam: 25–29 Nov 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Exam Date Declared</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://rrbapply.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">RRB Portal ↗</a>
              <a href="https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/CEN_01_2024_ALP.pdf" 
                 download="RRB-ALP-CEN-01-2024-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'RRB-ALP-CEN-01-2024-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- RRB GROUP D LEVEL 1 UPCOMING -->
          <tr class="rrb-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">RRB Group 'D' (Level-1 Track Maintainer & Helper)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Track Maintainer Gr-IV, Pointsman, Assistant Workshop</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">30,000+ (Est.)</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              10th Pass / ITI from NCVT/SCVT (18–33 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Annual Calendar Roadmap</span>
              <span class="text-slate-500 dark:text-slate-400">Notice Expected: Q1 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://indianrailways.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Railways ↗</a>
              <a href="https://indianrailways.gov.in/railwayboard/uploads/directorate/rrb/Annual_Calendar_RRB_2026.pdf" 
                 download="RRB-Annual-Calendar-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'RRB-Annual-Calendar-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 Calendar [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- STATE PSC RADAR -->
          <tr class="rrb-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">State Public Service Commissions (BPSC / UPPSC / RPSC)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Combined State / Upper Subordinate & Administrative Services</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">1,200+</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree in Any Stream (21–40 Yrs depending on State)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-700 dark:text-slate-300 font-bold block">Rolling Annual Calendars</span>
              <span class="text-slate-500 dark:text-slate-400">State Civil Services Mains 2026–27</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 CALENDAR RADAR</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">State Notifications Active</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="<?php echo esc_url(home_url('/#job-radar')); ?>" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Radar Feed ↗</a>
              <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                Check State Age →
              </a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </section>

  <!-- 4. ASPIRANT STUDY & UTILITY SUITE -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-sans">
    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📷</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">Railways Document Formatter</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Resize candidate photograph (30–70 KB) and signature (30–70 KB) strictly complying with RRB specifications with -thehinduclub suffix.</p>
      <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="inline-block text-sky-600 dark:text-sky-400 font-bold hover:underline">Format RRB Photos →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">🎂</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">COVID Age Relief Reckoner</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Instant statutory reckoning with the official +3 years COVID-19 one-time age relaxation applicable to RRB CENs.</p>
      <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="inline-block text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Check RRB Eligibility →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">⚡</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">General Science & Current Affairs</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Daily 5-minute fast revision notes covering Physics, Chemistry, Indian Polity & National Current Affairs for CBT.</p>
      <a href="<?php echo esc_url(home_url('/#current-affairs')); ?>" class="inline-block text-amber-600 dark:text-amber-400 font-bold hover:underline">Read Today's Radar →</a>
    </div>
  </div>

</main>

<script>
  function filterRrbStatus(status) {
    document.querySelectorAll('.rrb-tab').forEach(b => {
      b.classList.remove('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
      b.classList.add('text-slate-600', 'dark:text-slate-400');
    });
    event.currentTarget.classList.add('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
    event.currentTarget.classList.remove('text-slate-600', 'dark:text-slate-400');

    document.querySelectorAll('.rrb-row').forEach(row => {
      if (status === 'all' || row.getAttribute('data-status') === status) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  function thcBrandedPdf(e, url, filename) {
    if (window.fetch && window.Blob && url.startsWith('http')) {
      fetch(url, { mode: 'cors' })
        .then(res => {
          if (!res.ok) throw new Error('CORS');
          return res.blob();
        })
        .then(blob => {
          e.preventDefault();
          const u = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = u;
          a.download = filename;
          document.body.appendChild(a);
          a.click();
          document.body.removeChild(a);
          URL.revokeObjectURL(u);
        })
        .catch(() => {});
    }
  }
</script>

<?php get_footer(); ?>
