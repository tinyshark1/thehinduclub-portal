<?php
/**
 * Template Name: UPSC Civil Services Hub & Calendar 2026-2027
 *
 * @package TheHinduClub
 * @version 1.0.5
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8 font-sans">
  
  <!-- 1. HERO COMMISSION GATEWAY -->
  <div class="bg-gradient-to-br from-ashoka-950 via-ashoka-900 to-indigo-950 text-white p-6 sm:p-8 rounded-2xl border border-ashoka-700 shadow-lg relative overflow-hidden">
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-2 bg-kesar-500/20 text-amber-300 border border-kesar-500/40 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
          <span>⚖️ DHOLPUR HOUSE GATEWAY • ALL INDIA & CENTRAL SERVICES</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
          UPSC Examinations & Civil Services Hub
        </h1>
        <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
          Official programme tracking for <strong>IAS, IPS, IFS (Civil Services CSE), CDS, NDA, CAPF (AC) & ESE</strong>. Verified against the official Union Public Service Commission Annual Programme.
        </p>
      </div>

      <!-- Quick Actions -->
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
        <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 bg-white text-ashoka-900 hover:bg-slate-100 px-4 py-2.5 rounded-xl text-xs font-bold transition shadow">
          <span>Official upsc.gov.in Portal ↗</span>
        </a>
        <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_Annual_Calendar_2026_2027.pdf', '📥 Download UPSC Calendar PDF [thehindu.club]', 'inline-flex items-center justify-center gap-1.5 bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold font-mono transition shadow'); ?>
      </div>
    </div>
  </div>

  <!-- 2. QUICK STATS BAR -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">CIVIL SERVICES PRELIMS</span>
      <strong class="text-base text-slate-900 dark:text-white font-extrabold">23 May 2027</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">CSE 2026 STATUS</span>
      <strong class="text-base text-amber-600 dark:text-amber-400 font-extrabold">Mains Evaluation</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">NEXT NOTIFICATION</span>
      <strong class="text-base text-emerald-600 dark:text-emerald-400 font-extrabold">CDS I (Dec 2026)</strong>
    </div>
    <div class="bg-white dark:bg-night-900 p-3.5 rounded-xl border border-slate-200 dark:border-night-border shadow-xs">
      <span class="text-slate-500 dark:text-slate-400 block text-[11px]">EDITORIAL SYLLABUS TAGS</span>
      <strong class="text-base text-sky-600 dark:text-sky-400 font-extrabold">GS Papers I–IV</strong>
    </div>
  </div>

  <!-- 3. INTERACTIVE 3-TIER STATUS FILTER & LIVE TABLE -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      <div>
        <h2 class="text-lg font-bold text-ashoka-900 dark:text-white">
          UPSC Examinations Programme (Gazetted Calendar Status)
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Strictly aligned with UPSC's official gazetted annual examination schedule.
        </p>
      </div>

      <!-- 3-TIER TABS -->
      <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-night-800 rounded-xl text-xs font-bold" id="upscTabs">
        <button onclick="filterUpscStatus('all')" class="upsc-tab active px-3 py-1.5 rounded-lg bg-white dark:bg-night-700 text-ashoka-900 dark:text-white shadow-xs transition">All (6)</button>
        <button onclick="filterUpscStatus('active')" class="upsc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟢 Active</button>
        <button onclick="filterUpscStatus('upcoming')" class="upsc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">🟡 Upcoming (2027)</button>
        <button onclick="filterUpscStatus('closed')" class="upsc-tab px-3 py-1.5 rounded-lg text-slate-600 dark:text-slate-400 hover:text-ashoka-900 dark:hover:text-white transition">⚪ Concluded / Closed</button>
      </div>
    </div>

    <!-- UPSC TABLE -->
    <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-night-border">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-800 text-slate-700 dark:text-slate-300 font-mono uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
            <th class="p-3.5">Examination & Cadre</th>
            <th class="p-3.5 text-right">Vacancies</th>
            <th class="p-3.5">Eligibility</th>
            <th class="p-3.5">Important Dates</th>
            <th class="p-3.5 text-center">Status</th>
            <th class="p-3.5 text-center">Downloads & Portal</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border">
          
          <!-- CSE 2026 -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">Civil Services Examination (CSE 2026)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">IAS, IPS, IFS, IRS (Group A Central Services)</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">1,056</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree in Any Discipline (21–32 Yrs as of 01-08-2026)
              <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 05 Mar 2026</span>
              <span class="font-bold text-ashoka-800 dark:text-sky-400">Mains Concluded • Mains Evaluation / DAF-II Expected</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: UPSC CSE 2026 Notice (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Mains Evaluation Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_CSE_2026_Notification_Digest.pdf'); ?>
              <a href="<?php echo esc_url(home_url('/previous-year-question-papers/upsc-cse/')); ?>" class="block bg-amber-600 hover:bg-amber-500 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC PYQ Papers 📥</a>
            </td>
          </tr>

          <!-- CSE 2027 UPCOMING -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">Civil Services Examination (CSE 2027 Prelims)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">IAS, IPS, IFS & Central Group A Services 2027</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">1,000+ (Est.)</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Graduation in Any Discipline (21–32 Yrs as of 01-08-2027)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: 10 Feb 2027</span>
              <span class="font-bold text-indigo-600 dark:text-indigo-400">CSE Prelims: 23 May 2027 (Sunday)</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: UPSC Annual Calendar (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_Annual_Calendar_2026_2027.pdf', '📥 Calendar [thehindu.club]'); ?>
            </td>
          </tr>

          <!-- CDS I 2027 UPCOMING -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">Combined Defence Services (CDS I 2027)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">IMA, INA, Air Force Academy & OTA</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">457</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Degree in Engineering / Arts / Science (19–24 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: 11 Dec 2026</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Exam: 18 April 2027 (Sunday)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Notice in Dec 2026</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_CDS_I_2027_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          
          <!-- ESE 2027 UPCOMING -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="upcoming">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">Engineering Services Examination (ESE 2027)</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Civil, Mechanical, Electrical, Electronics &amp; Telecom Engineering</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">232 (Est.)</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Degree in Engineering in relevant engineering discipline (21–30 Yrs as of 01-01-2027)
              <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-amber-600 dark:text-amber-400 font-bold block">Notice: 18 Sep 2026</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Prelims: 07 Feb 2027 (Sunday)</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: UPSC Calendar Notice (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_ESE_2027_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- NDA II 2026 -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">NDA & NA Examination (II) 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">Army, Navy and Air Force wings of NDA & INAC</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">404</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              12th Class Pass of 10+2 pattern (16.5–19.5 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Written Exam Concluded 01 Sept 2026</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: UPSC NDA II Notice (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">SSB Interview Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_NDA_II_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

          <!-- CAPF AC 2026 -->
          <tr class="upsc-row hover:bg-slate-50/80 dark:hover:bg-night-800/60 transition" data-status="closed">
            <td class="p-3.5 align-top">
              <strong class="text-sm text-slate-900 dark:text-white block">CAPF (Assistant Commandants) 2026</strong>
              <span class="text-slate-500 dark:text-slate-400 text-[11px]">BSF, CRPF, CISF, ITBP & SSB</span>
            </td>
            <td class="p-3.5 align-top text-right font-mono font-bold text-slate-900 dark:text-slate-200">506</td>
            <td class="p-3.5 align-top text-slate-600 dark:text-slate-400">
              Bachelor's Degree in Any Discipline (20–25 Yrs)
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">Written Exam Concluded 04 Aug 2026</span>
              <span class="text-[10px] text-emerald-600 dark:text-emerald-400 block mt-0.5 font-sans">Verified: UPSC CAPF AC Notice (checked 31 Oct 2026)</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">PET / PST Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <?php echo thehinduclub_render_verified_pdf_button('TheHinduClub_UPSC_CAPF_AC_2026_Notification_Digest.pdf'); ?>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
    <!-- PYQ Banner (Entry 19 D5) -->
    <div class="mt-6 bg-gradient-to-r from-ashoka-950 via-night-900 to-ashoka-950 border border-amber-500/30 rounded-xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div>
        <h3 class="font-cinzel text-lg font-bold text-white flex items-center gap-2">
          <span>📚</span> Official UPSC Previous Year Question Papers (2024–2020)
        </h3>
        <p class="text-xs text-slate-300 mt-1">Download official CSE Prelims, Mains GS I–IV, CDS, NDA, and ESE question papers directly from official gazettes via Cloudflare R2 CDN.</p>
      </div>
      <a href="<?php echo esc_url(home_url('/previous-year-question-papers/upsc-cse/')); ?>" class="shrink-0 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-lg text-xs font-mono transition shadow">Browse UPSC PYQs →</a>
    </div>
  </div>

  </section>

  <!-- 4. UPSC ASPIRANT STUDY SUITE -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-sans">
    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📰</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">The Hindu Daily Editorial Breakdown</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Structured GS-I to GS-IV syllabus alignment, key facts, and model Mains answers for Civil Services.</p>
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="inline-block text-sky-600 dark:text-sky-400 font-bold hover:underline">Read Today's Editorial →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">🎂</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">UPSC Cutoff Age Reckoner</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Reckon attempts & age eligibility strictly as of 01-08-2026 / 01-08-2027 with statutory category rules.</p>
      <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="inline-block text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Check UPSC Age →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📷</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">UPSC OTR Document Resizer</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Compress photo (20–300 KB, 350x350–1000x1000 px) & signature (20–300 KB) complying with official UPSC OTR notice (checked 31 Oct 2026).</p>
      <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" class="inline-block text-amber-600 dark:text-amber-400 font-bold hover:underline">Resize OTR Docs →</a>
    </div>
  </div>

</main>

<script>
  function filterUpscStatus(status) {
    document.querySelectorAll('.upsc-tab').forEach(b => {
      b.classList.remove('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
      b.classList.add('text-slate-600', 'dark:text-slate-400');
    });
    event.currentTarget.classList.add('active', 'bg-white', 'dark:bg-night-700', 'text-ashoka-900', 'dark:text-white', 'shadow-xs');
    event.currentTarget.classList.remove('text-slate-600', 'dark:text-slate-400');

    document.querySelectorAll('.upsc-row').forEach(row => {
      if (status === 'all' || row.getAttribute('data-status') === status) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }
</script>

<?php get_footer(); ?>
