<?php
/**
 * Template Name: SSC Exams Hub & Calendar 2026-2027
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- 1. HERO COMMISSION GATEWAY -->
  <div class="bg-gradient-to-br from-ashoka-950 via-ashoka-900 to-ashoka-800 text-white p-6 sm:p-8 rounded-2xl border border-ashoka-700 shadow-lg relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 bg-kesar-500/20 text-amber-300 border border-kesar-500/40 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
          <span>🏛️ STAFF SELECTION COMMISSION • CENTRAL EXAM HUB 2026–2027</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
          SSC Recruitment & Examination Radar
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
          Comprehensive real-time tracking for <strong>CGL, CHSL, MTS, GD Constable, CPO & Stenographer</strong>. Verified against the official SSC Gazetted Annual Programme.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
        <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 bg-white text-ashoka-900 hover:bg-slate-100 px-4 py-2.5 rounded-xl text-xs font-bold transition shadow">
          <span>Official ssc.gov.in Portal ↗</span>
        </a>
        <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_Annual_Calendar_2026_2027.pdf', '📥 Download SSC Calendar PDF [thehindu.club]', 'inline-flex items-center justify-center gap-1.5 bg-sky-600 hover:bg-sky-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold font-mono transition shadow'); ?>
      </div>
    </div>
  </div>

  <!-- 2. QUICK STATS BAR -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">ANNUAL SSC VACANCIES</span>
      <strong class="text-base text-slate-900 dark:text-white font-extrabold">65,000+ Posts</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">ACTIVE EXAMS NOW</span>
      <strong class="text-base text-emerald-600 dark:text-emerald-400 font-extrabold">MTS & CGL Tier-1</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">NEXT BIG NOTIFICATION</span>
      <strong class="text-base text-amber-600 dark:text-amber-400 font-extrabold">CGL 2027 (May)</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">DEST BENCHMARK</span>
      <strong class="text-base text-sky-600 dark:text-sky-400 font-extrabold">2000 Keys / 15 Min</strong>
    </div>
  </div>

  <!-- 3. INTERACTIVE 3-TIER STATUS FILTER & LIVE TABLE -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      <div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">
          All SSC Gazetted Examinations (Live Status Breakdown)
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Click any filter tab below to review active recruitment, upcoming calendar schedules, and concluded cycles.
        </p>
      </div>

      <!-- 3-TIER TABS -->
      <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-night-800 rounded-xl text-xs font-bold" id="statusTabs">
        <button onclick="filterSscStatus('all')" class="ssc-tab active px-3 py-1.5 rounded-lg bg-white dark:bg-night-700 text-ashoka-900 dark:text-white shadow-xs transition">All (7)</button>
        <button onclick="filterSscStatus('active')" class="ssc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟢 Open / Ongoing</button>
        <button onclick="filterSscStatus('upcoming')" class="ssc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟡 Upcoming</button>
        <button onclick="filterSscStatus('closed')" class="ssc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">⚪ Concluded / Closed</button>
      </div>
    </div>

    <!-- SSC TABLE -->
    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border">
      <table class="w-full text-left text-xs border-collapse" id="sscTable">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3.5">Exam Name & Post</th>
            <th class="p-3.5 text-right">Vacancies</th>
            <th class="p-3.5">Eligibility & Age Cutoff</th>
            <th class="p-3.5">Application Window & Exam Date</th>
            <th class="p-3.5 text-center">Status</th>
            <th class="p-3.5 text-center">Downloads & Portal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          
          <!-- CGL 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC CGL 2026 (Combined Graduate Level)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Assistant Section Officer, Income Tax Inspector, Central Excise</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">14,500+</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree (18–32 Yrs as of 01-08-2026)
              <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Window: 24 Jun – 27 Jul 2026</span>
              <span class="font-bold text-ashoka-800 dark:text-sky-400">Tier-2 Exam: December 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Tier-1 Done • Tier-2 in Dec</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf'); ?>
              <a href="<?php echo esc_url(home_url('/previous-year-question-papers/ssc-cgl/')); ?>" class="block bg-amber-600 hover:bg-amber-500 text-white px-2 py-1 rounded text-[10px] font-bold font-mono transition">SSC CGL PYQs 📥</a>
            </td>
          </tr>

          <!-- GD CONSTABLE 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC GD Constable 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">CAPFs (BSF, CISF, CRPF, SSB, ITBP, AR, SSF)</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">39,481</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              10th / Matriculation Pass (18–23 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Window: 05 Sept – 14 Oct 2026</span>
              <span class="font-bold text-ashoka-800 dark:text-sky-400">CBE Exam: Jan–Feb 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">CBE Exam in Jan 2027</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_GD_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- MTS 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="active">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC MTS & Havaldar 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">General Central Service Group C Non-Gazetted</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">9,583</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              10th Pass (18–25 / 27 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Concluded</span>
              <span class="font-bold text-emerald-600 dark:text-emerald-400">Exam Live: Oct–Nov 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟢 EXAM ONGOING</span>
              <p class="text-[10px] text-emerald-600 dark:text-emerald-400 mt-1">Computer Based Test</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_MTS_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- CHSL 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC CHSL (10+2) 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">LDC, JSA & Data Entry Operator (DEO)</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">3,712</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              12th Standard Pass (18–27 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Concluded</span>
              <span class="font-bold text-ashoka-800 dark:text-sky-400">Tier-2 DEST: Nov 2026</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Tier-2 Typing Live Soon</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="block bg-emerald-700 hover:bg-emerald-600 text-white px-2 py-1 rounded text-[10px] font-bold font-mono transition">Practice DEST →</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CHSL_2026_Notification_Digest.pdf'); ?>
              <a href="<?php echo esc_url(home_url('/previous-year-question-papers/ssc-chsl/')); ?>" class="block bg-amber-600 hover:bg-amber-500 text-white px-2 py-1 rounded text-[10px] font-bold font-mono transition">SSC CHSL PYQs 📥</a>
            </td>
          </tr>

          
          <!-- SSC CPO 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC CPO (Sub-Inspector in Delhi Police &amp; CAPFs 2026)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Sub-Inspector (Executive) in Delhi Police &amp; SI (GD) in BSF, CISF, CRPF, ITBP, SSB</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">4,187</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree in Any Discipline + LMV Driving License for Delhi Police (20–25 Yrs)
              <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Concluded 28 Mar 2026</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Paper-I Concluded • PET/PST Stage</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: SSC Notice 3/1/2026-P&amp;P-II (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">PET / PST Physical Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">SSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CPO_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- SSC STENOGRAPHER GRADE C & D 2026 -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="active">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC Stenographer Grade 'C' &amp; 'D' Examination 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Stenographer Gr C (Group B Non-Gazetted) &amp; Gr D (Group C) across Ministries</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">2,006</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              12th Standard Pass from a recognized Board (18–30 Yrs Gr C / 18–27 Yrs Gr D)
              <a href="<?php echo esc_url(home_url('/tools/dictation-practice/')); ?>" class="block text-[11px] text-amber-600 dark:text-amber-400 font-bold hover:underline mt-0.5">Practice Steno Dictation →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-officer-green dark:text-emerald-400 font-bold block">Admit Card Stage</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">CBT Exam: Dec 2026 (80/100 WPM Skill)</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: SSC Notice 3/2/2026-P&amp;P-II (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-emerald-50 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟢 ONGOING</span>
              <p class="text-[10px] text-emerald-600 dark:text-emerald-400 mt-1">CBT in Dec 2026</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">SSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_Steno_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- CGL 2027 UPCOMING -->
          <tr class="ssc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">SSC CGL 2027 (Upcoming Annual Roadmap)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">All Central Ministries Group B & C Non-Gazetted</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">12,000+ (Est.)</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree (18–32 Yrs as of 01-08-2027)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: 15 May 2027</span>
              <span class="text-slate-500 dark:text-slate-400">Tier-1 Exam: Sept 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://ssc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_Annual_Calendar_2026_2027.pdf', '📥 Calendar [thehindu.club]'); ?>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </section>

  <!-- 4. DEDICATED SSC JOB PROFILES & COMPREHENSIVE EXAM BREAKDOWNS -->
  <section class="space-y-6">
    <div class="border-b border-slate-200 dark:border-night-border pb-3">
      <h2 class="text-xl font-bold text-ashoka-900 dark:text-white flex items-center gap-2">
        <span>📋</span>
        <span>Dedicated Examination Breakdowns & Crucial Eligibility</span>
      </h2>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        In-depth blueprint for each Staff Selection Commission recruitment stream. Regularly updated with official gazetted notifications.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Exam 1: SSC CGL -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex items-start justify-between gap-3">
          <div>
            <span class="inline-block bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded uppercase">GRADUATE LEVEL</span>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-1">SSC CGL (Combined Graduate Level)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Assistant Section Officer (CSS/MEA), Inspector (CGST/Excise), Sub-Inspector (CBI/NIA)</p>
          </div>
          <span class="text-2xl">🏛️</span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs font-mono bg-slate-50 dark:bg-night-800 p-3 rounded-xl border border-slate-100 dark:border-night-border">
          <div>
            <span class="text-slate-400 block text-[10px]">VACANCIES</span>
            <strong class="text-slate-800 dark:text-slate-200">14,500+ Posts</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">PAY SCALE</span>
            <strong class="text-slate-800 dark:text-slate-200">Level 4 to Level 8</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">ELIGIBILITY</span>
            <span class="text-slate-700 dark:text-slate-300">Any Bachelor's Degree</span>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">AGE LIMIT</span>
            <span class="text-slate-700 dark:text-slate-300">18–32 Yrs (+Rel.)</span>
          </div>
        </div>

        <div class="space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
          <div class="font-bold text-slate-800 dark:text-slate-200 text-[11px] font-mono">SELECTION SCHEME:</div>
          <p class="leading-relaxed text-[11px]">
            • <strong>Tier-1:</strong> 100 MCQs (200 Marks) Qualifying CBE (General Intelligence, GA, Quant, English).<br>
            • <strong>Tier-2:</strong> Paper-I (Section 1: Math & Reasoning | Section 2: English & GA | Section 3: Computer Knowledge + DEST 2000 Keys in 15 Min).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 dark:border-night-border">
          <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CGL_2026_Notification_Digest.pdf', '📥 CGL Digest PDF [thehindu.club]', 'inline-flex items-center gap-1.5 bg-ashoka-800 hover:bg-ashoka-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-mono font-bold transition'); ?>
          <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="inline-flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/60 hover:bg-emerald-100 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition">
            <span>⌨️ CGL DEST Test</span>
          </a>
          <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono transition">
            <span>🎂 Age Reckoner</span>
          </a>
        </div>
      </div>

      <!-- Exam 2: SSC CHSL -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex items-start justify-between gap-3">
          <div>
            <span class="inline-block bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded uppercase">HIGHER SECONDARY (10+2)</span>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-1">SSC CHSL (10+2 Level)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">Lower Division Clerk (LDC), Junior Secretariat Assistant (JSA), Data Entry Operator (DEO)</p>
          </div>
          <span class="text-2xl">📝</span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs font-mono bg-slate-50 dark:bg-night-800 p-3 rounded-xl border border-slate-100 dark:border-night-border">
          <div>
            <span class="text-slate-400 block text-[10px]">VACANCIES</span>
            <strong class="text-slate-800 dark:text-slate-200">3,712 Posts</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">PAY SCALE</span>
            <strong class="text-slate-800 dark:text-slate-200">Level 2 & Level 4</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">ELIGIBILITY</span>
            <span class="text-slate-700 dark:text-slate-300">12th Standard Pass</span>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">AGE LIMIT</span>
            <span class="text-slate-700 dark:text-slate-300">18–27 Yrs (+Rel.)</span>
          </div>
        </div>

        <div class="space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
          <div class="font-bold text-slate-800 dark:text-slate-200 text-[11px] font-mono">SELECTION SCHEME:</div>
          <p class="leading-relaxed text-[11px]">
            • <strong>Tier-1:</strong> 100 MCQs (200 Marks) CBE.<br>
            • <strong>Tier-2:</strong> Session I (Objective Mathematical Abilities, Reasoning, English & GA) + Session II (Typing Test 35 WPM English / 30 WPM Hindi & DEO DEST 8000 key depressions/hr).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 dark:border-night-border">
          <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_CHSL_2026_Notification_Digest.pdf', '📥 CHSL Digest PDF [thehindu.club]', 'inline-flex items-center gap-1.5 bg-ashoka-800 hover:bg-ashoka-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-mono font-bold transition'); ?>
          <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="inline-flex items-center gap-1 bg-emerald-50 dark:bg-emerald-950/60 hover:bg-emerald-100 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition">
            <span>⌨️ CHSL Typing Test</span>
          </a>
          <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono transition">
            <span>🎂 Age Reckoner</span>
          </a>
        </div>
      </div>

      <!-- Exam 3: SSC MTS & Havaldar -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex items-start justify-between gap-3">
          <div>
            <span class="inline-block bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded uppercase">MATRICULATION PASS</span>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-1">SSC MTS & Havaldar (CBIC / CBN)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">General Central Service Group C Non-Gazetted, Non-Ministerial</p>
          </div>
          <span class="text-2xl">🛡️</span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs font-mono bg-slate-50 dark:bg-night-800 p-3 rounded-xl border border-slate-100 dark:border-night-border">
          <div>
            <span class="text-slate-400 block text-[10px]">VACANCIES</span>
            <strong class="text-slate-800 dark:text-slate-200">9,583 Posts</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">PAY SCALE</span>
            <strong class="text-slate-800 dark:text-slate-200">Pay Level 1 (7th CPC)</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">ELIGIBILITY</span>
            <span class="text-slate-700 dark:text-slate-300">10th / Matriculation</span>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">AGE LIMIT</span>
            <span class="text-slate-700 dark:text-slate-300">18–25 / 18–27 Yrs</span>
          </div>
        </div>

        <div class="space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
          <div class="font-bold text-slate-800 dark:text-slate-200 text-[11px] font-mono">SELECTION SCHEME:</div>
          <p class="leading-relaxed text-[11px]">
            • <strong>Session-I:</strong> Numerical and Mathematical Ability & Reasoning (No negative marking).<br>
            • <strong>Session-II:</strong> General Awareness & English Language (1 mark negative for wrong answer; merit decided solely on Session-II) + PET/PST for Havaldar posts.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 dark:border-night-border">
          <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_MTS_2026_Notification_Digest.pdf', '📥 MTS Digest PDF [thehindu.club]', 'inline-flex items-center gap-1.5 bg-ashoka-800 hover:bg-ashoka-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-mono font-bold transition'); ?>
          <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono transition">
            <span>🎂 Age Reckoner</span>
          </a>
        </div>
      </div>

      <!-- Exam 4: SSC GD Constable -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex items-start justify-between gap-3">
          <div>
            <span class="inline-block bg-purple-100 dark:bg-purple-950 text-purple-800 dark:text-purple-300 text-[10px] font-mono font-bold px-2.5 py-0.5 rounded uppercase">ARMED FORCES</span>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white mt-1">SSC GD Constable (CAPFs & SSF)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">BSF, CISF, CRPF, SSB, ITBP, Assam Rifles, Secretariat Security Force</p>
          </div>
          <span class="text-2xl">🎖️</span>
        </div>

        <div class="grid grid-cols-2 gap-2 text-xs font-mono bg-slate-50 dark:bg-night-800 p-3 rounded-xl border border-slate-100 dark:border-night-border">
          <div>
            <span class="text-slate-400 block text-[10px]">VACANCIES</span>
            <strong class="text-slate-800 dark:text-slate-200">39,481 Posts</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">PAY SCALE</span>
            <strong class="text-slate-800 dark:text-slate-200">Pay Level 3 (₹21,700–69,100)</strong>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">ELIGIBILITY</span>
            <span class="text-slate-700 dark:text-slate-300">10th Class Matriculation</span>
          </div>
          <div>
            <span class="text-slate-400 block text-[10px]">AGE LIMIT</span>
            <span class="text-slate-700 dark:text-slate-300">18–23 Yrs (+Rel.)</span>
          </div>
        </div>

        <div class="space-y-1.5 text-xs text-slate-600 dark:text-slate-400">
          <div class="font-bold text-slate-800 dark:text-slate-200 text-[11px] font-mono">SELECTION SCHEME:</div>
          <p class="leading-relaxed text-[11px]">
            • <strong>CBE Exam:</strong> 80 Questions / 160 Marks in 60 Minutes (Intelligence, GA, Math, English/Hindi).<br>
            • <strong>PET & PST:</strong> Male: 5 km in 24 mins; Female: 1.6 km in 8½ mins + Detailed Medical Examination (DME).
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100 dark:border-night-border">
          <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_SSC_GD_2026_Notification_Digest.pdf', '📥 GD Digest PDF [thehindu.club]', 'inline-flex items-center gap-1.5 bg-ashoka-800 hover:bg-ashoka-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-mono font-bold transition'); ?>
          <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono transition">
            <span>🎂 Age Reckoner</span>
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- 5. SSC ASPIRANT ESSENTIAL TOOLS RADAR -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-sans">
    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📷</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">SSC Photo & Sign Resizer</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Resize photo strictly to 20–50 KB (350x450 px) with DOP stamp and signature to 10–20 KB per official SSC notice (checked 31 Oct 2026).</p>
      <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" class="inline-block text-sky-600 dark:text-sky-400 font-bold hover:underline">Launch Photo Tool →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">⌨️</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">Official SSC DEST Simulator</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Exact 15-minute 2000-key depression engine with real-time error penalty calculation.</p>
      <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="inline-block text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Start DEST Practice →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">🎂</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">SSC Age Cutoff Reckoner</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Instant statutory age reckoning as of 01-08-2026 with OBC/SC/ST/ESM relaxation rules.</p>
      <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-block text-amber-600 dark:text-amber-400 font-bold hover:underline">Check SSC Eligibility →</a>
    </div>
  </div>

</main>

<script>
  function filterSscStatus(status) {
    document.querySelectorAll('.ssc-tab').forEach(b => {
      b.classList.remove('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
      b.classList.add('text-slate-600', 'dark:text-slate-400');
    });
    event.currentTarget.classList.add('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
    event.currentTarget.classList.remove('text-slate-600', 'dark:text-slate-400');

    document.querySelectorAll('.ssc-row').forEach(row => {
      if (status === 'all' || row.getAttribute('data-status') === status) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }
</script>

<?php get_footer(); ?>
