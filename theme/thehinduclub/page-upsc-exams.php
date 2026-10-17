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
        <a href="https://upsc.gov.in/sites/default/files/Annual-Calendar-2026-engl-270524.pdf" 
           download="UPSC-Annual-Calendar-2026-2027-[thehindu.club].pdf"
           onclick="thcBrandedPdf(event, this.href, 'UPSC-Annual-Calendar-2026-2027-[thehindu.club].pdf')"
           class="inline-flex items-center justify-center gap-1.5 bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2.5 rounded-xl text-xs font-bold font-mono transition shadow">
          <span>📥 Download UPSC Calendar PDF [thehindu.club]</span>
        </a>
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
        <button onclick="filterUpscStatus('all')" class="upsc-tab active px-3 py-1.5 rounded-lg bg-white dark:bg-night-700 text-ashoka-900 dark:text-white shadow-xs transition">All (5)</button>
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
              <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="block text-[11px] text-sky-600 dark:text-sky-400 hover:underline mt-0.5">Check Cutoff in Reckoner →</a>
            </td>
            <td class="p-3.5 align-top font-mono text-[11px]">
              <span class="text-slate-500 dark:text-slate-400 block">Registration Closed 05 Mar</span>
              <span class="font-bold text-ashoka-800 dark:text-sky-400">Mains Concluded • Interview Soon</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">Mains Evaluation Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <a href="https://upsc.gov.in/sites/default/files/Notice-CSP-2026-engl-140224.pdf" 
                 download="UPSC-CSE-2026-Official-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'UPSC-CSE-2026-Official-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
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
              <span class="font-bold text-indigo-600 dark:text-indigo-400">CSE Prelims: 23 May 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Calendar Announced</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <a href="https://upsc.gov.in/examinations/annual-calendar" 
                 download="UPSC-Calendar-2027-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'UPSC-Calendar-2027-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 Calendar [thehindu.club]
              </a>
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
              <span class="font-bold text-slate-700 dark:text-slate-300">Exam: 13 April 2027</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-amber-50 dark:bg-amber-950/80 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700 px-2 py-0.5 rounded font-mono text-[10px] font-bold">🟡 UPCOMING</span>
              <p class="text-[10px] text-amber-600 dark:text-amber-400 mt-1">Notice in Dec 2026</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <a href="https://upsc.gov.in/examinations/active-examinations" 
                 download="UPSC-CDS-I-2027-Notice-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'UPSC-CDS-I-2027-Notice-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 Notice [thehindu.club]
              </a>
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
              <span class="font-bold text-slate-700 dark:text-slate-300">Written Exam Concluded 01 Sept</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">SSB Interview Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <a href="https://upsc.gov.in/examinations/active-examinations" 
                 download="UPSC-NDA-II-2026-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'UPSC-NDA-II-2026-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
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
              <span class="font-bold text-slate-700 dark:text-slate-300">Written Exam Concluded 04 Aug</span>
            </td>
            <td class="p-3.5 align-top text-center">
              <span class="inline-block bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded font-mono text-[10px] font-bold">APPLICATION CLOSED</span>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-1">PET / PST Stage</p>
            </td>
            <td class="p-3.5 align-top text-center space-y-1">
              <a href="https://upsc.gov.in" target="_blank" rel="noopener" class="block bg-slate-800 hover:bg-slate-700 text-white px-2.5 py-1 rounded text-xs font-bold transition">UPSC Portal ↗</a>
              <a href="https://upsc.gov.in/examinations/active-examinations" 
                 download="UPSC-CAPF-AC-2026-Notification-[thehindu.club].pdf"
                 onclick="thcBrandedPdf(event, this.href, 'UPSC-CAPF-AC-2026-Notification-[thehindu.club].pdf')"
                 class="block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition">
                📥 PDF [thehindu.club]
              </a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </section>

  <!-- 4. UPSC ASPIRANT STUDY SUITE -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-sans">
    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📰</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">The Hindu Daily Editorial Breakdown</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Structured GS-I to GS-IV syllabus alignment, key facts, and model Mains answers for Civil Services.</p>
      <a href="<?php echo esc_url(home_url('/#editorial-analysis')); ?>" class="inline-block text-sky-600 dark:text-sky-400 font-bold hover:underline">Read Today's Editorial →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">🎂</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">UPSC Cutoff Age Reckoner</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Reckon attempts & age eligibility strictly as of 01-08-2026 / 01-08-2027 with statutory category rules.</p>
      <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="inline-block text-emerald-600 dark:text-emerald-400 font-bold hover:underline">Check UPSC Age →</a>
    </div>

    <div class="p-4 rounded-xl border border-slate-200 dark:border-night-border bg-white dark:bg-night-900 space-y-2">
      <span class="text-2xl">📷</span>
      <h3 class="font-bold text-ashoka-900 dark:text-white">UPSC OTR Document Resizer</h3>
      <p class="text-slate-600 dark:text-slate-400 text-[11px]">Compress photo (20–300 KB) & signature (20–300 KB) strictly complying with UPSC One-Time Registration specs.</p>
      <a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="inline-block text-amber-600 dark:text-amber-400 font-bold hover:underline">Resize OTR Docs →</a>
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
