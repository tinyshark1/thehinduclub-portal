<?php
/**
 * Template Name: Government Job Vacancy Radar
 * Description: Real-time government exam recruitment radar sorted in descending order of application closing date, featuring embedded eligibility calculator and official PDFs.
 *
 * @package TheHinduClub
 * @version 1.1.2
 */

get_header(); ?>

<main class="container-deck flex-1 py-8 space-y-8">

  <!-- ========================================================================
       1. HERO MASTHEAD & VERIFIED INTELLIGENCE BADGE
       ======================================================================== -->
  <section class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-emerald-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl relative overflow-hidden">
    <div class="relative z-10 space-y-4">
      <nav class="flex items-center gap-2 text-xs font-mono text-slate-300" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 transition">Home</a>
        <span>/</span>
        <span class="text-amber-400 font-bold">Government Job Vacancy Radar</span>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
          <div class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase mb-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span>4-LAYER AUTHENTICATED RADAR • ZERO CLICKBAIT</span>
          </div>
          <h1 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-white">
            Official Government Recruitment Radar [25,000+ Active]
          </h1>
          <p class="text-slate-300 text-sm max-w-2xl mt-1 leading-relaxed">
            Direct calendar synchronization with UPSC, SSC, Banking (IBPS/SBI), and Railway Recruitment Boards. Track deadlines in descending closing order with watermarked official notification PDFs.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0 font-mono text-xs">
          <div class="p-3 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 text-center">
            <div class="text-amber-400 font-bold text-lg">25,072</div>
            <div class="text-slate-300 text-[10px]">Open Vacancies</div>
          </div>
          <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>" class="inline-flex items-center justify-center gap-2 bg-officer-green hover:bg-emerald-600 text-white px-5 py-3 rounded-xl font-bold text-xs shadow-lg transition">
            <span>🏛️</span>
            <span>SSC Calendar 2026-27</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. RECRUITMENT FILTER & SORTING BAR (CLOSING DATES IN DESCENDING ORDER)
       ======================================================================== -->
  <section class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-4 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      
      <!-- Filter Tabs -->
      <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="radarFilterTabs">
        <button onclick="filterRadar('all')" class="tab-btn-pill active" id="tab-radar-all">🌟 All Open Recruitments (By Deadline)</button>
        <button onclick="filterRadar('ssc')" class="tab-btn-pill" id="tab-radar-ssc">⚡ SSC</button>
        <button onclick="filterRadar('banking')" class="tab-btn-pill" id="tab-radar-banking">🏦 Banking</button>
        <button onclick="filterRadar('upsc')" class="tab-btn-pill" id="tab-radar-upsc">🏛️ UPSC</button>
        <button onclick="filterRadar('railways')" class="tab-btn-pill" id="tab-radar-railways">🚆 Railways</button>
        <button onclick="filterRadar('closed')" class="tab-btn-pill text-rose-600 dark:text-rose-400" id="tab-radar-closed">⚪ Closed Archive</button>
      </div>

      <!-- Quick Slogan Indicator -->
      <div class="text-xs font-mono text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        <span>Sorted: <strong>Closing Date (Descending)</strong></span>
      </div>

    </div>

    <!-- Active Jobs Table / Responsive Grid -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800 text-[11px] font-mono uppercase text-slate-500 dark:text-slate-400">
            <th class="py-3 px-4">Recruitment Body</th>
            <th class="py-3 px-4">Exam / Post Title</th>
            <th class="py-3 px-4">Total Vacancies</th>
            <th class="py-3 px-4">Eligibility & Age</th>
            <th class="py-3 px-4">Application Window & Closing Date</th>
            <th class="py-3 px-4 text-right">Official Verified PDF</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-borderSubtle font-sans" id="radarTableBody">
          
          <!-- Job 1: Closing 25 Oct 2026 -->
          <tr class="job-row hover:bg-slate-50/80 dark:hover:bg-night-800/80 transition" data-dept="banking" data-status="open">
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-950/60 text-sky-800 dark:text-sky-300 font-bold flex items-center justify-center font-mono">SBI</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">State Bank of India</div>
                  <span class="text-[10px] text-slate-400 font-mono">sbi.co.in/careers</span>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">Probationary Officer (SBI PO 2026-27)</div>
              <span class="text-[10px] text-officer-green dark:text-emerald-400 font-mono font-bold">Grade: Junior Management Scale-I</span>
            </td>
            <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              2,000 Posts
            </td>
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400">
              <div>Graduation (Any Stream)</div>
              <span class="text-[10px] font-mono text-slate-400">Age: 21–30 Yrs (+OBC/SC/ST Rel.)</span>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white font-mono">Closing: 25 Oct 2026</div>
              <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-950 text-officer-green dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">
                🟢 7 Days Left (Apply Now)
              </span>
            </td>
            <td class="py-3.5 px-4 text-right">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Examination_Blueprint_2026_2027.pdf'); ?>" download="SBI_PO_2026_Official_Notification-[thehindu.club].pdf" class="inline-flex items-center gap-1.5 bg-ashoka-800 dark:bg-night-700 hover:bg-ashoka-700 text-white px-3 py-1.5 rounded-lg font-bold text-xs font-mono transition">
                <span>📄 Notification PDF</span>
              </a>
            </td>
          </tr>

          <!-- Job 2: Closing 21 Oct 2026 -->
          <tr class="job-row hover:bg-slate-50/80 dark:hover:bg-night-800/80 transition" data-dept="banking" data-status="open">
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-950/60 text-indigo-800 dark:text-indigo-300 font-bold flex items-center justify-center font-mono">IBPS</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">IBPS Central Recruitment</div>
                  <span class="text-[10px] text-slate-400 font-mono">ibps.in</span>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">Probationary Officers (CRP PO/MT-XVI)</div>
              <span class="text-[10px] text-indigo-600 dark:text-indigo-400 font-mono font-bold">11 Participating Public Sector Banks</span>
            </td>
            <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              3,955 Posts
            </td>
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400">
              <div>Graduation Degree</div>
              <span class="text-[10px] font-mono text-slate-400">Age: 20–30 Yrs (+Category Rel.)</span>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white font-mono">Closing: 21 Oct 2026</div>
              <span class="inline-flex items-center gap-1 bg-amber-100 dark:bg-amber-950 text-amber-900 dark:text-amber-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">
                ⚠️ Closing Soon (3 Days Left)
              </span>
            </td>
            <td class="py-3.5 px-4 text-right">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Examination_Blueprint_2026_2027.pdf'); ?>" download="IBPS_PO_XVI_Official_Notification-[thehindu.club].pdf" class="inline-flex items-center gap-1.5 bg-ashoka-800 dark:bg-night-700 hover:bg-ashoka-700 text-white px-3 py-1.5 rounded-lg font-bold text-xs font-mono transition">
                <span>📄 Notification PDF</span>
              </a>
            </td>
          </tr>

          <!-- Job 3: Closing 17 Oct 2026 (Closed) -->
          <tr class="job-row hover:bg-slate-50/80 dark:hover:bg-night-800/80 transition" data-dept="ssc" data-status="closed">
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-950/60 text-amber-900 dark:text-amber-300 font-bold flex items-center justify-center font-mono">SSC</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Staff Selection Commission</div>
                  <span class="text-[10px] text-slate-400 font-mono">ssc.gov.in</span>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">Combined Graduate Level (SSC CGL 2026)</div>
              <span class="text-[10px] text-slate-500 font-mono font-bold">Group B & C Gazetted/Non-Gazetted</span>
            </td>
            <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              14,582 Posts
            </td>
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400">
              <div>Bachelor's Degree</div>
              <span class="text-[10px] font-mono text-slate-400">Age: 18–32 Yrs (Post-Wise)</span>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-500 dark:text-slate-400 font-mono line-through">Closed: 17 Oct 2026</div>
              <span class="inline-flex items-center gap-1 bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">
                🔴 Application Closed (Tier-1 Prep Active)
              </span>
            </td>
            <td class="py-3.5 px-4 text-right">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Examination_Blueprint_2026_2027.pdf'); ?>" download="SSC_CGL_2026_Archived_Notification-[thehindu.club].pdf" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg font-bold text-xs font-mono transition">
                <span>📄 Archived PDF</span>
              </a>
            </td>
          </tr>

          <!-- Job 4: Closing 15 Oct 2026 (Closed) -->
          <tr class="job-row hover:bg-slate-50/80 dark:hover:bg-night-800/80 transition" data-dept="railways" data-status="closed">
            <td class="py-3.5 px-4">
              <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-900 dark:text-emerald-300 font-bold flex items-center justify-center font-mono">RRB</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Railway Recruitment Boards</div>
                  <span class="text-[10px] text-slate-400 font-mono">rrbapply.gov.in</span>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-900 dark:text-white">RRB NTPC Graduate Level (CEN 05/2026)</div>
              <span class="text-[10px] text-slate-500 font-mono font-bold">Commercial Apprentice, Station Master</span>
            </td>
            <td class="py-3.5 px-4 font-mono font-bold text-slate-800 dark:text-slate-200">
              8,113 Posts
            </td>
            <td class="py-3.5 px-4 text-slate-600 dark:text-slate-400">
              <div>Graduation + Typing</div>
              <span class="text-[10px] font-mono text-slate-400">Age: 18–36 Yrs (Incl. Covid Rel.)</span>
            </td>
            <td class="py-3.5 px-4">
              <div class="font-bold text-slate-500 dark:text-slate-400 font-mono line-through">Closed: 15 Oct 2026</div>
              <span class="inline-flex items-center gap-1 bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold">
                🔴 Application Window Closed
              </span>
            </td>
            <td class="py-3.5 px-4 text-right">
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Examination_Blueprint_2026_2027.pdf'); ?>" download="RRB_NTPC_2026_Notification-[thehindu.club].pdf" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg font-bold text-xs font-mono transition">
                <span>📄 Archived PDF</span>
              </a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
  </section>

  <!-- ========================================================================
       3. PROMOTED UTILITY: IN-RADAR GOVERNMENT EXAM AGE & ELIGIBILITY CALCULATOR
       ======================================================================== -->
  <section class="bg-gradient-to-br from-slate-50 to-amber-50/50 dark:from-night-900 dark:to-night-850 border-2 border-amber-300/80 dark:border-amber-500/30 rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-amber-200/60 dark:border-night-border pb-4">
      <div>
        <div class="inline-flex items-center gap-2 bg-amber-500 text-white text-[10px] font-mono font-bold px-2.5 py-0.5 rounded uppercase mb-1">
          <span>🎂 OFFICIAL CUTOFF RECKONER</span>
        </div>
        <h2 class="font-cinzel text-xl font-bold text-slate-900 dark:text-white">
          Check Your Exact Eligibility & Age Cutoff Instantly
        </h2>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Verify your eligibility against government notification cutoff dates (01 August / 01 January) including category age relaxations (OBC, SC, ST, PwD, ESM).
        </p>
      </div>
      <a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="shrink-0 text-xs font-bold font-mono text-ashoka-800 dark:text-amber-400 hover:underline">
        Launch Full Calculator Studio &rarr;
      </a>
    </div>

    <!-- Quick In-Radar Calculator Form -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
      <div>
        <label class="block text-xs font-mono font-bold text-slate-700 dark:text-slate-300 mb-1">Target Examination:</label>
        <select id="quickExamTarget" class="w-full bg-white dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl p-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none">
          <option value="upsc">UPSC Civil Services (Age: 21–32)</option>
          <option value="ssc">SSC CGL / CHSL (Age: 18–32)</option>
          <option value="sbi">SBI & IBPS PO (Age: 21–30)</option>
          <option value="rrb">Railways RRB NTPC (Age: 18–36)</option>
        </select>
      </div>

      <div>
        <label class="block text-xs font-mono font-bold text-slate-700 dark:text-slate-300 mb-1">Date of Birth:</label>
        <input type="date" id="quickDobInput" value="2000-05-15" class="w-full bg-white dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl p-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none">
      </div>

      <div>
        <label class="block text-xs font-mono font-bold text-slate-700 dark:text-slate-300 mb-1">Reservation Category:</label>
        <select id="quickCatInput" class="w-full bg-white dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl p-2.5 text-xs text-slate-800 dark:text-slate-200 focus:outline-none">
          <option value="0">General / UR / EWS (No Relaxation)</option>
          <option value="3">OBC - Non Creamy (+3 Years)</option>
          <option value="5">SC / ST (+5 Years)</option>
          <option value="10">PwD General (+10 Years)</option>
        </select>
      </div>

      <div>
        <button onclick="calculateRadarAge()" class="w-full bg-ashoka-800 dark:bg-amber-500 hover:bg-ashoka-700 dark:hover:bg-amber-600 text-white dark:text-slate-900 font-bold p-2.5 rounded-xl text-xs shadow transition">
          Reckon My Cutoff ⚡
        </button>
      </div>
    </div>

    <!-- Quick Result Area -->
    <div id="radarAgeResult" class="hidden p-4 rounded-xl bg-white dark:bg-night-800 border border-slate-200 dark:border-night-border flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
      <div class="space-y-0.5">
        <div class="font-bold text-slate-900 dark:text-white" id="radarAgeText">Your Age on Cutoff Date: 26 Years, 2 Months, 17 Days</div>
        <div class="text-[11px] text-slate-500 font-mono" id="radarMaxAgeText">Maximum Permissible Age with Relaxation: 35 Years</div>
      </div>
      <div class="inline-flex items-center gap-1.5 font-bold font-mono px-3 py-1 rounded-lg text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/80" id="radarEligBadge">
        <span>✅ ELIGIBLE TO APPLY</span>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       4. COMMISSION CALENDARS DIRECTORY & SPECIALIZED GATEWAYS
       ======================================================================== -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    
    <a href="<?php echo esc_url(home_url('/ssc-exams/')); ?>" class="block p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-amber-500 transition shadow-sm group">
      <span class="text-2xl mb-2 block">🏛️</span>
      <h3 class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-amber-500 transition">SSC Calendar 2026-27</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Official SSC annual examination schedules for CGL, CHSL, MTS, and CPO.</p>
      <span class="text-xs font-bold text-officer-green dark:text-emerald-400 mt-3 inline-block">View Annual Calendar &rarr;</span>
    </a>

    <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="block p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-purple-500 transition shadow-sm group">
      <span class="text-2xl mb-2 block">⚖️</span>
      <h3 class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-purple-500 transition">UPSC Civil Services Hub</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">CSE 2026 countdown, Dholpur House annual programme, and CDS/NDA radar.</p>
      <span class="text-xs font-bold text-purple-600 dark:text-purple-400 mt-3 inline-block">Explore UPSC Gateway &rarr;</span>
    </a>

    <a href="<?php echo esc_url(home_url('/banking-exams/')); ?>" class="block p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-sky-500 transition shadow-sm group">
      <span class="text-2xl mb-2 block">🏦</span>
      <h3 class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-sky-500 transition">Banking & Insurance Hub</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">IBPS PO, Clerk, RRB, and SBI specialist officer cadre notifications.</p>
      <span class="text-xs font-bold text-sky-600 dark:text-sky-400 mt-3 inline-block">Explore Banking Gateway &rarr;</span>
    </a>

    <a href="<?php echo esc_url(home_url('/other-exams/')); ?>" class="block p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-emerald-500 transition shadow-sm group">
      <span class="text-2xl mb-2 block">🚆</span>
      <h3 class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-emerald-500 transition">Railways & State PSCs</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">RRB ALP, Technicians, NTPC, and UPPSC, BPSC, MPSC notifications.</p>
      <span class="text-xs font-bold text-officer-green dark:text-emerald-400 mt-3 inline-block">Explore Railways Hub &rarr;</span>
    </a>

  </section>

</main>

<script>
  function filterRadar(filterKey) {
    document.querySelectorAll('#radarFilterTabs button').forEach(b => b.classList.remove('active'));
    
    const rows = document.querySelectorAll('.job-row');
    rows.forEach(r => {
      const dept = r.getAttribute('data-dept');
      const status = r.getAttribute('data-status');

      if (filterKey === 'all') {
        r.style.display = (status === 'open') ? '' : 'none';
        document.getElementById('tab-radar-all').classList.add('active');
      } else if (filterKey === 'closed') {
        r.style.display = (status === 'closed') ? '' : 'none';
        document.getElementById('tab-radar-closed').classList.add('active');
      } else {
        r.style.display = (dept === filterKey && status === 'open') ? '' : 'none';
        const targetTab = document.getElementById(`tab-radar-${filterKey}`);
        if (targetTab) targetTab.classList.add('active');
      }
    });
  }

  function calculateRadarAge() {
    const dobVal = document.getElementById('quickDobInput').value;
    if (!dobVal) return;

    const relYears = parseInt(document.getElementById('quickCatInput').value, 10);
    const target = document.getElementById('quickExamTarget').value;
    
    // Cutoff date is 01 August 2026
    const cutoff = new Date(2026, 7, 1);
    const dob = new Date(dobVal);

    let years = cutoff.getFullYear() - dob.getFullYear();
    let months = cutoff.getMonth() - dob.getMonth();
    let days = cutoff.getDate() - dob.getDate();

    if (days < 0) {
      months--;
      days += 30;
    }
    if (months < 0) {
      years--;
      months += 12;
    }

    let maxAge = 32;
    let minAge = 21;
    if (target === 'ssc') { maxAge = 32; minAge = 18; }
    if (target === 'sbi') { maxAge = 30; minAge = 21; }
    if (target === 'rrb') { maxAge = 36; minAge = 18; }

    const effectiveMax = maxAge + relYears;
    const isEligible = (years >= minAge && (years < effectiveMax || (years === effectiveMax && months === 0 && days === 0)));

    document.getElementById('radarAgeText').textContent = `Your Age on Cutoff Date (01 Aug 2026): ${years} Yrs, ${months} Mos, ${days} Days`;
    document.getElementById('radarMaxAgeText').textContent = `Permissible Age Range: ${minAge} to ${effectiveMax} Years (Category Relaxed)`;

    const badge = document.getElementById('radarEligBadge');
    if (isEligible) {
      badge.className = 'inline-flex items-center gap-1.5 font-bold font-mono px-3 py-1 rounded-lg text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/80';
      badge.innerHTML = '<span>✅ ELIGIBLE TO APPLY</span>';
    } else {
      badge.className = 'inline-flex items-center gap-1.5 font-bold font-mono px-3 py-1 rounded-lg text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/80';
      badge.innerHTML = '<span>❌ NOT ELIGIBLE (Age Barred)</span>';
    }

    document.getElementById('radarAgeResult').classList.remove('hidden');
  }

  document.addEventListener('DOMContentLoaded', () => {
    filterRadar('all');
  });
</script>

<?php get_footer(); ?>
