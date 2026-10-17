<?php
/**
 * Template Name: Banking & Insurance Exams Hub & Calendar 2026-2027
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- 1. HERO COMMISSION GATEWAY -->
  <div class="bg-gradient-to-br from-emerald-950 via-ashoka-900 to-ashoka-800 text-white p-6 sm:p-8 rounded-2xl border border-emerald-800/60 shadow-lg relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
          <span>🏦 BANKING & INSURANCE SECTOR RECRUITMENT RADAR • 2026–2027</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
          Banking & Insurance Exams Hub
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
          Comprehensive tracking for <strong>IBPS PO/Clerk, SBI PO/Clerk, RBI Grade B, ESIC & NIACL AO</strong>. Official tentative annual calendars and gazetted recruitment circulars.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
        <a href="https://ibps.in" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 bg-white text-emerald-950 hover:bg-slate-100 px-4 py-2.5 rounded-xl text-xs font-bold transition shadow">
          <span>Official ibps.in Portal ↗</span>
        </a>
        <a href="https://ibps.in/wp-content/uploads/Tentative_Calendar_CRP_2026_27.pdf" 
           download="IBPS-Banking-Annual-Calendar-2026-2027-[thehindu.club].pdf"
           onclick="thcBrandedPdf(event, this.href, 'IBPS-Banking-Annual-Calendar-2026-2027-[thehindu.club].pdf')"
           class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold font-mono transition shadow">
          <span>📥 Download Banking Calendar PDF [thehindu.club]</span>
        </a>
      </div>
    </div>
  </div>

  <!-- 2. QUICK STATS BAR -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">ANNUAL BANKING POSTS</span>
      <strong class="text-base text-slate-900 dark:text-white font-extrabold">40,000+ Posts</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">UPCOMING APEX RECRUITMENT</span>
      <strong class="text-base text-amber-600 dark:text-amber-400 font-extrabold">SBI PO 2026-27</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">MAINS DESCRIPTIVE EXAMS</span>
      <strong class="text-base text-emerald-600 dark:text-emerald-400 font-extrabold">IBPS PO (30 Nov)</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">SIGN & THUMB SPECS</span>
      <strong class="text-base text-sky-600 dark:text-sky-400 font-extrabold">10–20 KB / Black Ink</strong>
    </div>
  </div>

  <!-- 3. INTERACTIVE 3-TIER STATUS FILTER & LIVE TABLE -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      <div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">
          Banking & Insurance Recruitment Radar (Live Status)
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Strictly verified against IBPS, SBI, RBI, and General Insurance Corporation gazetted schedules.
        </p>
      </div>

      <!-- 3-TIER TABS -->
      <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-night-800 rounded-xl text-xs font-bold" id="bankingTabs">
        <button onclick="filterBankingStatus('all')" class="bank-tab active px-3 py-1.5 rounded-lg bg-white dark:bg-night-700 text-ashoka-900 dark:text-white shadow-xs transition">All (6)</button>
        <button onclick="filterBankingStatus('active')" class="bank-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟢 Open / Live</button>
        <button onclick="filterBankingStatus('upcoming')" class="bank-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟡 Upcoming</button>
        <button onclick="filterBankingStatus('closed')" class="bank-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">⚪ Concluded / Closed</button>
      </div>
    </div>

    <!-- BANKING TABLE -->
    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3.5">Organization & Post</th>
            <th class="p-3.5 text-right">Vacancies</th>
            <th class="p-3.5">Eligibility</th>
            <th class="p-3.5">Important Dates</th>
            <th class="p-3.5 text-center">Status</th>
            <th class="p-3.5 text-center">Downloads & Portal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          
          <!-- SBI PO 2026-27 -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">State Bank of India (SBI PO 2026-27)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Probationary Officers (Scale-I Junior Management)</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">2,000</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Graduation in Any Discipline (21–30 Yrs)
              <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: November 2026</span>
              <span class="text-slate-500 dark:text-slate-400">Prelims: Jan 2027 • Mains: Feb 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Notification in Nov</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://sbi.co.in/careers" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">SBI Portal ↗</a>
              <a href="https://sbi.co.in/web/careers/current-openings" 
                 download="SBI-PO-Recruitment-Guidelines-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'SBI-PO-Recruitment-Guidelines-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 Guidelines [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- IBPS PO XVI -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">IBPS CRP PO/MT-XVI (2026)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">11 Participating Nationalised Banks</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">4,458</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree (20–30 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 28 Aug</span>
              <span class="font-bold text-emerald-600 dark:text-emerald-400">Mains Exam: 30 Nov 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Mains on 30 Nov</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ibps.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">IBPS Portal ↗</a>
              <a href="https://ibps.in/wp-content/uploads/Detailed_Advt_CRP_PO_XVI.pdf" 
                 download="IBPS-PO-XVI-Official-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'IBPS-PO-XVI-Official-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- IBPS CLERK XVI -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">IBPS CRP Clerical-XVI (2026)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Customer Service Associates across Public Sector Banks</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">6,128</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Graduate Degree + Computer Proficiency (20–28 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 28 Jul</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Mains Concluded: 13 Oct 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Final Result Awaited</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ibps.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">IBPS Portal ↗</a>
              <a href="https://ibps.in/wp-content/uploads/Detailed_Advt_CRP_Clerk_XVI.pdf" 
                 download="IBPS-Clerk-XVI-Official-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'IBPS-Clerk-XVI-Official-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- RBI GRADE B -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">RBI Grade 'B' Officers 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">General, DEPR & DSIM Streams</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">94</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Min 60% Marks in Graduation (21–30 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 16 Aug</span>
              <span class="font-bold text-sky-600 dark:text-sky-400">Phase-2 Exam: 19 Oct 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Phase-2 Descriptive</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://rbi.org.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">RBI Portal ↗</a>
              <a href="https://rbi.org.in/opportunities/recruitment.aspx" 
                 download="RBI-Grade-B-2026-Official-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'RBI-Grade-B-2026-Official-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- NIACL AO -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">NIACL AO (Scale-I) 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Generalists & Specialists (Public Sector General Insurance)</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">170</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Graduation with min 60% marks (21–30 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 29 Sept</span>
              <span class="font-bold text-emerald-600 dark:text-emerald-400">Phase-2: 17 Nov 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Phase-2 in Nov</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://newindia.co.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">NIACL Portal ↗</a>
              <a href="https://newindia.co.in/portal/careers" 
                 download="NIACL-AO-2026-Official-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'NIACL-AO-2026-Official-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

          <!-- ESIC SSO 2027 -->
          <tr class="bank-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">ESIC Social Security Officer (SSO 2027)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Ministry of Labour & Employment, Govt of India</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">450+ (Est.)</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Degree in Any Discipline (21–27 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: December 2026</span>
              <span class="text-slate-500 dark:text-slate-400">Phase-1 Exam: Feb 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://esic.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">ESIC Portal ↗</a>
              <a href="https://esic.gov.in/recruitments" 
                 download="ESIC-SSO-Recruitment-Circular-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'ESIC-SSO-Recruitment-Circular-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 Circular [thehindu.club]
              </a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </section>

  <!-- 4. BANKING ASPIRANT ESSENTIAL TOOLS RADAR -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-sans">
    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">✍️</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">IBPS Declaration & Sign Resizer</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Resize handwritten declaration (50–100 KB) and signature (10–20 KB). Downloaded with mandatory -thehinduclub suffix.</p>
      <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="inline-block text-sky-600 dark:text-sky-400 font-bold hover:underline">Format Banking Docs →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">🎂</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">Banking Age Reckoner</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Instant statutory age reckoning for SBI PO (21–30) and IBPS Clerk (20–28) with statutory category relaxations.</p>
      <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="inline-block text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Check Banking Age →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📰</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">Daily Financial Current Affairs</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Daily Banking Awareness, RBI MPC decisions, Repo Rate updates, and SEBI circulars condensed for Mains.</p>
      <a href="<?php echo esc_url(home_url('/#current-affairs')); ?>" class="inline-block text-amber-600 dark:text-amber-400 font-bold hover:underline">Read Today's Radar →</a>
    </div>
  </div>

</main>

<script>
  function filterBankingStatus(status) {
    document.querySelectorAll('.bank-tab').forEach(b => {
      b.classList.remove('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
      b.classList.add('text-slate-600', 'dark:text-slate-400');
    });
    event.currentTarget.classList.add('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
    event.currentTarget.classList.remove('text-slate-600', 'dark:text-slate-400');

    document.querySelectorAll('.bank-row').forEach(row => {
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
