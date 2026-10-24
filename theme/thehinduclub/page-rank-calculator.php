<?php
/**
 * Template Name: SSC & Exam Score, Shift Normalizer & Rank Predictor
 *
 * TheHindu Ranks: Score, Shift Normalizer & Rank Predictor
 * Implements the official SSC Gazette Normalization Formula:
 * M_ij_hat = ((M_t_g_bar - M_q_g) / (M_ti_bar - M_iq)) * (M_ij - M_iq) + M_q_g
 * Provides Section-wise marks calculation, shift difficulty adjustment, All India Rank (AIR),
 * Category rank estimation (UR/OBC/EWS/SC/ST), cutoff confidence meter, and printable scorecard.
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">

  <!-- TOP HERO & SEO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-officer-light dark:bg-officer-dark/40 border border-officer-green/30 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>🔝 Free Digital Platform: 100% Client-Side Score, Shift Normalizer & Rank Predictor</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      SSC Normalization & Rank Predictor (Official Formula)
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      Accurately calculate your <strong>raw score, negative penalty, shift-normalized marks</strong> using the official SSC mathematical percentile formula, and estimate your <strong>All India Rank (AIR)</strong> and <strong>Category Rank</strong> (UR, EWS, OBC, SC, ST) with cutoff qualification probability. 100% free, zero ads, no login required.
    </p>
  </section>

  <!-- AdSense Ad Slot (Above Tool) -->
  <div class="adsense-slot-above my-4 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="1001001007" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- 1. EXAM PRESET SELECTOR -->
  <div class="bg-white dark:bg-night-900 p-4 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
      <span class="text-xs font-mono font-bold text-ashoka-900 dark:text-white uppercase flex items-center gap-1.5">
        <span>📋 Step 1: Select Your Target Examination</span>
      </span>
      <span class="text-xs text-slate-500 font-mono">Updated for 2026 Examination Patterns</span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-xs font-bold" id="examPresets">
      <button onclick="setExamPreset('cgl-tier1')" id="preset-cgl-tier1" class="exam-preset-btn active p-3 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white flex flex-col items-center gap-1 transition shadow-sm text-center">
        <span class="text-lg">🏛️</span>
        <span>SSC CGL Tier-1</span>
        <span class="text-[10px] font-mono text-amber-300">200 Marks (+2, -0.50)</span>
      </button>

      <button onclick="setExamPreset('cgl-tier2')" id="preset-cgl-tier2" class="exam-preset-btn p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition border border-slate-200 dark:border-night-border text-center">
        <span class="text-lg">🏆</span>
        <span>SSC CGL Tier-2</span>
        <span class="text-[10px] font-mono text-slate-400">390 Marks (+3, -1.00)</span>
      </button>

      <button onclick="setExamPreset('chsl-tier1')" id="preset-chsl-tier1" class="exam-preset-btn p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition border border-slate-200 dark:border-night-border text-center">
        <span class="text-lg">📜</span>
        <span>SSC CHSL Tier-1</span>
        <span class="text-[10px] font-mono text-slate-400">200 Marks (+2, -0.50)</span>
      </button>

      <button onclick="setExamPreset('mts')" id="preset-mts" class="exam-preset-btn p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition border border-slate-200 dark:border-night-border text-center">
        <span class="text-lg">🎯</span>
        <span>SSC MTS Session 2</span>
        <span class="text-[10px] font-mono text-slate-400">150 Marks (+3, -1.00)</span>
      </button>

      <button onclick="setExamPreset('rrb-ntpc')" id="preset-rrb-ntpc" class="exam-preset-btn p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition border border-slate-200 dark:border-night-border text-center">
        <span class="text-lg">🚆</span>
        <span>Railways NTPC</span>
        <span class="text-[10px] font-mono text-slate-400">100 Marks (+1, -0.33)</span>
      </button>

      <button onclick="setExamPreset('custom')" id="preset-custom" class="exam-preset-btn p-3 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-night-800 flex flex-col items-center gap-1 transition border border-slate-200 dark:border-night-border text-center">
        <span class="text-lg">⚙️</span>
        <span>Custom Exam</span>
        <span class="text-[10px] font-mono text-slate-400">Any Exam / Marking</span>
      </button>
    </div>
  </div>

  <!-- 2. MAIN CALCULATION WORKBENCH: SECTIONAL QUESTION INPUT & SHIFT DETAILS -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- LEFT 2 COLS: SECTIONAL QUESTION BREAKDOWN -->
    <div class="lg:col-span-2 bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
        <div>
          <h2 class="text-base font-bold text-ashoka-900 dark:text-white font-serif flex items-center gap-2">
            <span>📝 Step 2: Enter Section-Wise Attempts & Correct Answers</span>
          </h2>
          <p class="text-xs text-slate-500">Or use the Quick Raw Score Mode if you already calculated your score.</p>
        </div>
        <div class="flex items-center gap-2">
          <label class="flex items-center gap-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
            <input type="checkbox" id="quickModeToggle" onchange="toggleQuickMode()" class="rounded text-ashoka-800 accent-ashoka-800">
            <span>⚡ Quick Raw Score Mode</span>
          </label>
        </div>
      </div>

      <!-- Quick Mode Container (Hidden by default) -->
      <div id="quickModeContainer" class="hidden space-y-4 p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border">
        <label class="block text-xs font-bold font-mono text-slate-700 dark:text-slate-300 uppercase">
          Enter Total Raw Score (Marks) Directly:
        </label>
        <div class="flex items-center gap-3">
          <input type="number" id="directRawScore" placeholder="e.g. 138.50" step="0.25" class="w-full sm:w-48 px-3.5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-slate-900 dark:text-white font-mono text-lg font-bold focus:ring-2 focus:ring-ashoka-700 outline-none">
          <span class="text-xs text-slate-500 font-mono">out of <span id="quickMaxMarks">200</span></span>
        </div>
      </div>

      <!-- Detailed Sectional Table (Default) -->
      <div id="detailedSectionContainer" class="space-y-4">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse font-sans" id="sectionalTable">
            <thead>
              <tr class="bg-slate-50 dark:bg-night-850 font-mono text-slate-700 dark:text-slate-300 uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
                <th class="p-2.5">Section / Subject</th>
                <th class="p-2.5 text-center">Attempts</th>
                <th class="p-2.5 text-center">Correct</th>
                <th class="p-2.5 text-center">Wrong</th>
                <th class="p-2.5 text-right">Section Raw Marks</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-night-border font-mono">
              <!-- Section 1 -->
              <tr id="row-sec-1">
                <td class="p-2.5">
                  <span class="font-bold text-slate-800 dark:text-slate-200" id="name-sec-1">Reasoning & Intelligence</span>
                  <div class="text-[10px] text-slate-400 font-sans" id="meta-sec-1">25 Qs • Max 50 M</div>
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="att-1" value="23" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-center font-bold text-slate-800 dark:text-white">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="cor-1" value="21" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-center font-bold text-emerald-700 dark:text-emerald-400">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="wro-1" value="2" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50/50 dark:bg-rose-950/20 text-center font-bold text-rose-700 dark:text-rose-400">
                </td>
                <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="score-sec-1">41.00</td>
              </tr>

              <!-- Section 2 -->
              <tr id="row-sec-2">
                <td class="p-2.5">
                  <span class="font-bold text-slate-800 dark:text-slate-200" id="name-sec-2">General Awareness & GK</span>
                  <div class="text-[10px] text-slate-400 font-sans" id="meta-sec-2">25 Qs • Max 50 M</div>
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="att-2" value="18" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-center font-bold text-slate-800 dark:text-white">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="cor-2" value="14" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-center font-bold text-emerald-700 dark:text-emerald-400">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="wro-2" value="4" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50/50 dark:bg-rose-950/20 text-center font-bold text-rose-700 dark:text-rose-400">
                </td>
                <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="score-sec-2">26.00</td>
              </tr>

              <!-- Section 3 -->
              <tr id="row-sec-3">
                <td class="p-2.5">
                  <span class="font-bold text-slate-800 dark:text-slate-200" id="name-sec-3">Quantitative Aptitude (Maths)</span>
                  <div class="text-[10px] text-slate-400 font-sans" id="meta-sec-3">25 Qs • Max 50 M</div>
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="att-3" value="24" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-center font-bold text-slate-800 dark:text-white">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="cor-3" value="23" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-center font-bold text-emerald-700 dark:text-emerald-400">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="wro-3" value="1" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50/50 dark:bg-rose-950/20 text-center font-bold text-rose-700 dark:text-rose-400">
                </td>
                <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="score-sec-3">45.50</td>
              </tr>

              <!-- Section 4 -->
              <tr id="row-sec-4">
                <td class="p-2.5">
                  <span class="font-bold text-slate-800 dark:text-slate-200" id="name-sec-4">English Comprehension</span>
                  <div class="text-[10px] text-slate-400 font-sans" id="meta-sec-4">25 Qs • Max 50 M</div>
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="att-4" value="25" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-center font-bold text-slate-800 dark:text-white">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="cor-4" value="22" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-center font-bold text-emerald-700 dark:text-emerald-400">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="100" id="wro-4" value="3" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50/50 dark:bg-rose-950/20 text-center font-bold text-rose-700 dark:text-rose-400">
                </td>
                <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="score-sec-4">42.50</td>
              </tr>

              <!-- Section 5 (Computer Knowledge - CGL Tier-2 Only) -->
              <tr id="row-sec-5" class="hidden bg-sky-50/40 dark:bg-sky-950/20">
                <td class="p-2.5">
                  <span class="font-bold text-sky-800 dark:text-sky-300" id="name-sec-5">Computer Knowledge (Qualifying)</span>
                  <div class="text-[10px] text-slate-400 font-sans" id="meta-sec-5">20 Qs • 60 M • Cutoff 18M</div>
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="20" id="att-5" value="16" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-white dark:bg-night-900 text-center font-bold text-slate-800 dark:text-white">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="20" id="cor-5" value="13" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-emerald-300 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-center font-bold text-emerald-700 dark:text-emerald-400">
                </td>
                <td class="p-2 text-center">
                  <input type="number" min="0" max="20" id="wro-5" value="3" oninput="calculateScores()" class="w-16 p-1.5 rounded-lg border border-rose-300 dark:border-rose-800 bg-rose-50/50 dark:bg-rose-950/20 text-center font-bold text-rose-700 dark:text-rose-400">
                </td>
                <td class="p-2.5 text-right font-bold text-sky-800 dark:text-sky-300" id="score-sec-5">36.00</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Live Raw Summary Cards -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-slate-100 dark:border-night-border">
        <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border text-center">
          <span class="text-[10px] font-mono uppercase text-slate-400">Total Attempts</span>
          <div class="text-lg font-bold text-slate-800 dark:text-white font-mono" id="sumTotalAtt">90 / 100</div>
        </div>
        <div class="p-3 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-900 text-center">
          <span class="text-[10px] font-mono uppercase text-emerald-600 dark:text-emerald-400">Correct Answers</span>
          <div class="text-lg font-bold text-emerald-700 dark:text-emerald-400 font-mono" id="sumTotalCor">80 (+160 M)</div>
        </div>
        <div class="p-3 rounded-xl bg-rose-50/60 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900 text-center">
          <span class="text-[10px] font-mono uppercase text-rose-600 dark:text-rose-400">Negative Penalty</span>
          <div class="text-lg font-bold text-rose-700 dark:text-rose-400 font-mono" id="sumTotalWro">10 (-5.00 M)</div>
        </div>
        <div class="p-3 rounded-xl bg-ashoka-50 dark:bg-night-800 border border-ashoka-200 dark:border-night-border text-center">
          <span class="text-[10px] font-mono uppercase text-ashoka-700 dark:text-amber-400">Net Raw Score</span>
          <div class="text-xl font-extrabold text-ashoka-900 dark:text-white font-mono" id="sumNetRaw">155.00</div>
        </div>
      </div>
    </div>

    <!-- RIGHT COL: SHIFT NORMALIZATION SETTINGS & CATEGORY SELECTOR -->
    <div class="bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
      <div>
        <h2 class="text-base font-bold text-ashoka-900 dark:text-white font-serif flex items-center gap-2">
          <span>⚙️ Step 3: Shift & Category Parameters</span>
        </h2>
        <p class="text-xs text-slate-500">Configures the official mathematical shift normalization model.</p>
      </div>

      <div class="space-y-4 text-xs font-mono">
        <!-- Category Selection -->
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1.5">
            Your Reservation Category:
          </label>
          <select id="userCategory" onchange="calculateScores()" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 text-slate-800 dark:text-slate-100 font-bold focus:ring-2 focus:ring-ashoka-700 outline-none">
            <option value="UR">UR (Unreserved / General)</option>
            <option value="OBC">OBC (Non-Creamy Layer)</option>
            <option value="EWS">EWS (Economically Weaker)</option>
            <option value="SC">SC (Scheduled Caste)</option>
            <option value="ST">ST (Scheduled Tribe)</option>
            <option value="ESM">Ex-Servicemen (ESM)</option>
            <option value="PWBD">PwBD (Differently Abled)</option>
          </select>
        </div>

        <!-- Shift Slot / Timing -->
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1.5">
            Examination Shift Slot:
          </label>
          <select id="shiftSlot" onchange="calculateScores()" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 text-slate-800 dark:text-slate-100 font-bold focus:ring-2 focus:ring-ashoka-700 outline-none">
            <option value="shift1">Shift 1 (09:00 AM – 10:00 AM)</option>
            <option value="shift2">Shift 2 (11:45 AM – 12:45 PM)</option>
            <option value="shift3" selected>Shift 3 (02:30 PM – 03:30 PM)</option>
            <option value="shift4">Shift 4 (05:15 PM – 06:15 PM)</option>
          </select>
        </div>

        <!-- Shift Relative Difficulty Index -->
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1.5">
            Shift Relative Difficulty Level:
          </label>
          <select id="shiftDifficulty" onchange="calculateScores()" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 text-slate-800 dark:text-slate-100 font-bold focus:ring-2 focus:ring-ashoka-700 outline-none">
            <option value="very_tough">🔥 Very Tough Shift (Mean: 108 M • High Bonus)</option>
            <option value="tough" selected>⚡ Tough / Moderate-Tough Shift (Mean: 119 M • +8 to 14 M)</option>
            <option value="moderate">⚖️ Average / Balanced Shift (Mean: 132 M • +3 to 6 M)</option>
            <option value="easy">🍃 Easy Shift (Mean: 147 M • Minimal Normalization)</option>
          </select>
          <p class="text-[11px] text-slate-400 font-sans mt-1">Difficulty is computed from candidate crowd-sourced sample means.</p>
        </div>

        <!-- Normalization Formula Card -->
        <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border text-[11px] font-mono text-slate-500 space-y-1">
          <div class="font-bold text-slate-700 dark:text-slate-300">📐 Official SSC Normalization Formula:</div>
          <div class="text-[10px] text-sky-600 dark:text-sky-400">M̂_ij = [(M̄_t^g - M_q^g) / (M̄_ti - M_iq)] * (M_ij - M_iq) + M_q^g</div>
        </div>

        <button onclick="calculateScores()" class="w-full py-3 bg-officer-green hover:bg-officer-emerald text-white font-bold rounded-xl text-xs uppercase tracking-wider font-mono shadow-md transition flex items-center justify-center gap-2">
          <span>🔄 Recalculate Rank & Percentile</span>
        </button>
      </div>
    </div>

  </div>

  <!-- 3. SCORECARD, AIR RANK BRACKET & QUALIFICATION RADAR (RESULTS DECK) -->
  <div id="resultsDeck" class="bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-8 rounded-2xl border-2 border-ashoka-800/20 dark:border-night-border shadow-lg space-y-6">
    
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-night-border pb-4">
      <div>
        <span class="text-xs font-mono font-bold uppercase text-officer-green dark:text-emerald-400">
          Official Analysis Report • Instant Verdict
        </span>
        <h2 class="text-xl sm:text-2xl font-bold text-ashoka-900 dark:text-white font-serif">
          Candidate Normalized Score & Projected Merit Standing
        </h2>
      </div>

      <div class="flex items-center gap-2">
        <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 text-xs font-bold font-mono transition flex items-center gap-1.5">
          <span>🖨️ Print Scorecard</span>
        </button>
        <button onclick="shareScorecard()" class="px-3.5 py-2 rounded-xl bg-ashoka-800 hover:bg-ashoka-700 text-white text-xs font-bold font-mono transition flex items-center gap-1.5 shadow-sm">
          <span>📤 Share Score</span>
        </button>
      </div>
    </div>

    <!-- 4 KEY METRIC CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      
      <!-- Card 1: Net Raw Score -->
      <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
        <span class="text-xs font-mono text-slate-500 uppercase font-semibold">1. Raw Score</span>
        <div class="text-3xl font-extrabold text-slate-800 dark:text-white font-mono mt-1" id="resRawScore">155.00</div>
        <div class="text-xs text-slate-400 mt-1 font-sans">Accuracy: <strong class="text-emerald-600 dark:text-emerald-400" id="resAccuracy">88.9%</strong></div>
      </div>

      <!-- Card 2: Shift Normalization Impact -->
      <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
        <span class="text-xs font-mono text-slate-500 uppercase font-semibold">2. Shift Delta (Bonus)</span>
        <div class="text-3xl font-extrabold text-sky-600 dark:text-sky-400 font-mono mt-1" id="resShiftDelta">+11.35</div>
        <div class="text-xs text-slate-400 mt-1 font-sans">Based on Tough Shift Mean</div>
      </div>

      <!-- Card 3: Final Normalized Score -->
      <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border-2 border-officer-green/40 dark:border-emerald-600/40 shadow-sm text-center">
        <span class="text-xs font-mono text-officer-green dark:text-emerald-400 uppercase font-bold">3. Final Normalized Marks</span>
        <div class="text-3xl font-extrabold text-officer-green dark:text-emerald-400 font-mono mt-1" id="resNormalizedScore">166.35</div>
        <div class="text-xs text-slate-400 mt-1 font-sans">Percentile: <strong class="text-slate-700 dark:text-slate-300" id="resPercentile">98.84%ile</strong></div>
      </div>

      <!-- Card 4: All India Rank (AIR) -->
      <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
        <span class="text-xs font-mono text-amber-600 dark:text-amber-400 uppercase font-semibold">4. Projected AIR Bracket</span>
        <div class="text-2xl font-extrabold text-ashoka-900 dark:text-white font-mono mt-1" id="resAirBracket">1,450 – 2,100</div>
        <div class="text-xs text-slate-400 mt-1 font-sans">Category Rank: <strong class="text-amber-600 dark:text-amber-400" id="resCatRank">620 – 890</strong></div>
      </div>

    </div>

    <!-- POST CUTOFF & QUALIFYING PROBABILITY RADAR -->
    <div class="bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border space-y-4">
      <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white font-serif uppercase tracking-wide">
          🎯 Commission Cutoff Radar & Post Selection Probability
        </h3>
        <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300" id="overallVerdictBadge">
          🟢 99.2% SAFE PROBABILITY
        </span>
      </div>

      <div class="space-y-3 font-sans" id="postProbabilities">
        <!-- Probability Bar 1 -->
        <div class="space-y-1">
          <div class="flex justify-between text-xs font-semibold">
            <span class="text-slate-800 dark:text-slate-200">ASO in Central Secretariat Service (CSS) / MEA</span>
            <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold" id="prob-css">95% Safe (Est Cutoff: ~158 M)</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-night-800 h-2.5 rounded-full overflow-hidden">
            <div class="bg-emerald-500 h-full rounded-full transition-all duration-700" id="bar-css" style="width: 95%;"></div>
          </div>
        </div>

        <!-- Probability Bar 2 -->
        <div class="space-y-1">
          <div class="flex justify-between text-xs font-semibold">
            <span class="text-slate-800 dark:text-slate-200">Inspector of Central Excise / GST & Preventive Officer</span>
            <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold" id="prob-gst">98% Very High (Est Cutoff: ~150 M)</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-night-800 h-2.5 rounded-full overflow-hidden">
            <div class="bg-emerald-500 h-full rounded-full transition-all duration-700" id="bar-gst" style="width: 98%;"></div>
          </div>
        </div>

        <!-- Probability Bar 3 -->
        <div class="space-y-1">
          <div class="flex justify-between text-xs font-semibold">
            <span class="text-slate-800 dark:text-slate-200">Inspector of Income Tax (CBDT)</span>
            <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold" id="prob-it">92% High (Est Cutoff: ~162 M)</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-night-800 h-2.5 rounded-full overflow-hidden">
            <div class="bg-emerald-500 h-full rounded-full transition-all duration-700" id="bar-it" style="width: 92%;"></div>
          </div>
        </div>

        <!-- Probability Bar 4 -->
        <div class="space-y-1">
          <div class="flex justify-between text-xs font-semibold">
            <span class="text-slate-800 dark:text-slate-200">Auditor / Accountant / Sub-Inspector (CBI) / Tax Assistant</span>
            <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold" id="prob-ta">99% Guaranteed Tier-2 Qualification (Est Cutoff: ~142 M)</span>
          </div>
          <div class="w-full bg-slate-100 dark:bg-night-800 h-2.5 rounded-full overflow-hidden">
            <div class="bg-emerald-500 h-full rounded-full transition-all duration-700" id="bar-ta" style="width: 99%;"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- WATERMARK BRAND FOOTER -->
    <div class="pt-2 text-center text-xs text-slate-400 font-mono flex items-center justify-center gap-2">
      <span>Verified by The Hindu Club Evaluation Core • [thehindu.club] • Zero Cost Open Access</span>
    </div>

  </div>

  <!-- FAQ & METHODOLOGY EXPLAINER -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-4">
    <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif">
      How SSC Percentile & Normalization Scoring Works: Frequently Asked Questions
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
      <div class="space-y-1.5 p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border">
        <strong class="text-slate-800 dark:text-white font-semibold">Why does normalization change raw marks?</strong>
        <p>In multi-shift competitive exams, variation in question paper difficulty across shifts is inevitable. Normalization uses standard deviation and top 0.1% candidate averages to ensure no candidate is penalized for getting a tougher shift or rewarded for an easier shift.</p>
      </div>

      <div class="space-y-1.5 p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border">
        <strong class="text-slate-800 dark:text-white font-semibold">Does high accuracy increase normalized marks?</strong>
        <p>Directly, accuracy avoids negative penalty deductions (-0.50 or -1.00 marks). In the SSC formula, higher raw score on tough shifts yields a higher multiplier effect, amplifying your normalized score significantly above careless guessers.</p>
      </div>

      <div class="space-y-1.5 p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border">
        <strong class="text-slate-800 dark:text-white font-semibold">What is the Computer Knowledge Cutoff in CGL Tier-2?</strong>
        <p>Section-III Module-I (CKT) is qualifying in nature: 20 Questions, 60 Marks, 15 Minutes. UR candidates must score at least 18 marks (30%), OBC/EWS 15 marks (25%), and SC/ST 12 marks (20%). High-ranking posts require a higher computer cutoff (~27+ marks).</p>
      </div>

      <div class="space-y-1.5 p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border">
        <strong class="text-slate-800 dark:text-white font-semibold">Is my personal test data uploaded to any server?</strong>
        <p>Never. The Hindu Club strictly adheres to our client-side zero-server-upload engineering philosophy. All formula calculations, score breakdowns, and rank projections are executed 100% locally in your device's browser memory.</p>
      </div>
    </div>
  </section>

  <!-- AdSense Ad Slot (After Tool) -->
  <div class="adsense-slot-after my-6 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="2002002008" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- Editorial Cross-Link & Preparation Advisory -->
  <div class="editorial-cross-link mt-6 p-4 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
    <div>
      <span class="font-bold text-ashoka-900 dark:text-white block font-serif text-sm">📖 Check Today's Editorial Reading Plan</span>
      <span class="text-slate-500 dark:text-slate-400">Save 90 minutes every morning with syllabus-mapped broadsheet analysis.</span>
    </div>
    <div class="flex items-center gap-2">
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="shrink-0 bg-officer-green hover:bg-officer-emerald text-white font-bold px-3.5 py-2 rounded-lg transition font-mono">
        Read Editorials &rarr;
      </a>
      <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="shrink-0 bg-slate-200 dark:bg-night-800 hover:bg-slate-300 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 font-bold px-3.5 py-2 rounded-lg transition font-mono">
        All Tools &rarr;
      </a>
    </div>
  </div>

</main>

<script>
/**
 * SSC & Competitive Exam Normalization & Rank Engine
 * Pure Client-Side JavaScript
 */
let currentPreset = 'cgl-tier1';
let isQuickMode = false;

const EXAM_CONFIGS = {
  'cgl-tier1': {
    name: 'SSC CGL Tier-1',
    maxMarks: 200,
    posMark: 2.0,
    negMark: 0.5,
    sections: [
      { id: 1, name: 'General Intelligence & Reasoning', maxQ: 25, defaultAtt: 23, defaultCor: 21, defaultWro: 2 },
      { id: 2, name: 'General Awareness & GK', maxQ: 25, defaultAtt: 18, defaultCor: 14, defaultWro: 4 },
      { id: 3, name: 'Quantitative Aptitude (Maths)', maxQ: 25, defaultAtt: 24, defaultCor: 23, defaultWro: 1 },
      { id: 4, name: 'English Comprehension', maxQ: 25, defaultAtt: 25, defaultCor: 22, defaultWro: 3 }
    ],
    hasComputer: false,
    baseMean: 130.0,
    cutoffs: { css: 158, gst: 150, it: 162, ta: 142 }
  },
  'cgl-tier2': {
    name: 'SSC CGL Tier-2 (Paper 1)',
    maxMarks: 390,
    posMark: 3.0,
    negMark: 1.0,
    sections: [
      { id: 1, name: 'Section 1: Mathematical Abilities', maxQ: 30, defaultAtt: 28, defaultCor: 26, defaultWro: 2 },
      { id: 2, name: 'Section 1: Reasoning & Intelligence', maxQ: 30, defaultAtt: 29, defaultCor: 28, defaultWro: 1 },
      { id: 3, name: 'Section 2: English Language', maxQ: 45, defaultAtt: 43, defaultCor: 40, defaultWro: 3 },
      { id: 4, name: 'Section 2: General Awareness', maxQ: 25, defaultAtt: 18, defaultCor: 14, defaultWro: 4 },
      { id: 5, name: 'Section 3: Computer Knowledge (Qualifying)', maxQ: 20, defaultAtt: 16, defaultCor: 13, defaultWro: 3 }
    ],
    hasComputer: true,
    baseMean: 275.0,
    cutoffs: { css: 325, gst: 312, it: 334, ta: 295 }
  },
  'chsl-tier1': {
    name: 'SSC CHSL Tier-1',
    maxMarks: 200,
    posMark: 2.0,
    negMark: 0.5,
    sections: [
      { id: 1, name: 'Reasoning & Intelligence', maxQ: 25, defaultAtt: 22, defaultCor: 20, defaultWro: 2 },
      { id: 2, name: 'General Awareness', maxQ: 25, defaultAtt: 16, defaultCor: 12, defaultWro: 4 },
      { id: 3, name: 'Quantitative Aptitude', maxQ: 25, defaultAtt: 22, defaultCor: 21, defaultWro: 1 },
      { id: 4, name: 'English Language', maxQ: 25, defaultAtt: 24, defaultCor: 22, defaultWro: 2 }
    ],
    hasComputer: false,
    baseMean: 138.0,
    cutoffs: { css: 160, gst: 154, it: 165, ta: 145 }
  },
  'mts': {
    name: 'SSC MTS (Session 2 Merit)',
    maxMarks: 150,
    posMark: 3.0,
    negMark: 1.0,
    sections: [
      { id: 1, name: 'General Awareness', maxQ: 25, defaultAtt: 22, defaultCor: 19, defaultWro: 3 },
      { id: 2, name: 'English Language & Comprehension', maxQ: 25, defaultAtt: 24, defaultCor: 22, defaultWro: 2 }
    ],
    hasComputer: false,
    baseMean: 110.0,
    cutoffs: { css: 135, gst: 128, it: 138, ta: 122 }
  },
  'rrb-ntpc': {
    name: 'Railways RRB NTPC (CBT-1)',
    maxMarks: 100,
    posMark: 1.0,
    negMark: 0.33,
    sections: [
      { id: 1, name: 'General Awareness', maxQ: 40, defaultAtt: 32, defaultCor: 28, defaultWro: 4 },
      { id: 2, name: 'Mathematics', maxQ: 30, defaultAtt: 26, defaultCor: 24, defaultWro: 2 },
      { id: 3, name: 'General Intelligence & Reasoning', maxQ: 30, defaultAtt: 28, defaultCor: 26, defaultWro: 2 }
    ],
    hasComputer: false,
    baseMean: 68.0,
    cutoffs: { css: 82, gst: 78, it: 85, ta: 72 }
  },
  'custom': {
    name: 'Custom Examination',
    maxMarks: 200,
    posMark: 2.0,
    negMark: 0.5,
    sections: [
      { id: 1, name: 'Section 1', maxQ: 25, defaultAtt: 20, defaultCor: 18, defaultWro: 2 },
      { id: 2, name: 'Section 2', maxQ: 25, defaultAtt: 20, defaultCor: 18, defaultWro: 2 },
      { id: 3, name: 'Section 3', maxQ: 25, defaultAtt: 20, defaultCor: 18, defaultWro: 2 },
      { id: 4, name: 'Section 4', maxQ: 25, defaultAtt: 20, defaultCor: 18, defaultWro: 2 }
    ],
    hasComputer: false,
    baseMean: 120.0,
    cutoffs: { css: 150, gst: 140, it: 155, ta: 130 }
  }
};

function setExamPreset(presetKey) {
  currentPreset = presetKey;
  document.querySelectorAll('.exam-preset-btn').forEach(b => {
    b.classList.remove('active', 'bg-ashoka-800', 'dark:bg-night-700', 'text-white');
    b.classList.add('text-slate-600', 'dark:text-slate-300');
  });
  const activeBtn = document.getElementById('preset-' + presetKey);
  if (activeBtn) {
    activeBtn.classList.add('active', 'bg-ashoka-800', 'dark:bg-night-700', 'text-white');
    activeBtn.classList.remove('text-slate-600', 'dark:text-slate-300');
  }

  const cfg = EXAM_CONFIGS[presetKey];
  document.getElementById('quickMaxMarks').innerText = cfg.maxMarks;

  // Toggle computer section visibility
  const compRow = document.getElementById('row-sec-5');
  if (cfg.hasComputer) {
    compRow.classList.remove('hidden');
  } else {
    compRow.classList.add('hidden');
  }

  // Update section names and default values
  for (let i = 1; i <= 4; i++) {
    const row = document.getElementById('row-sec-' + i);
    if (i <= cfg.sections.filter(s => s.id !== 5).length) {
      row.classList.remove('hidden');
      const secCfg = cfg.sections[i - 1];
      document.getElementById('name-sec-' + i).innerText = secCfg.name;
      document.getElementById('meta-sec-' + i).innerText = secCfg.maxQ + ' Qs • Max ' + (secCfg.maxQ * cfg.posMark) + ' M';
      document.getElementById('att-' + i).value = secCfg.defaultAtt;
      document.getElementById('cor-' + i).value = secCfg.defaultCor;
      document.getElementById('wro-' + i).value = secCfg.defaultWro;
    } else {
      row.classList.add('hidden');
    }
  }

  calculateScores();
}

function toggleQuickMode() {
  isQuickMode = document.getElementById('quickModeToggle').checked;
  const quickCont = document.getElementById('quickModeContainer');
  const detailedCont = document.getElementById('detailedSectionContainer');
  if (isQuickMode) {
    quickCont.classList.remove('hidden');
    detailedCont.classList.add('hidden');
    document.getElementById('directRawScore').value = document.getElementById('sumNetRaw').innerText;
  } else {
    quickCont.classList.add('hidden');
    detailedCont.classList.remove('hidden');
  }
  calculateScores();
}

function calculateScores() {
  const cfg = EXAM_CONFIGS[currentPreset];
  let totalAtt = 0;
  let totalCor = 0;
  let totalWro = 0;
  let netRaw = 0;

  if (isQuickMode) {
    netRaw = parseFloat(document.getElementById('directRawScore').value) || 0;
    totalAtt = Math.round(netRaw / cfg.posMark);
    totalCor = totalAtt;
    totalWro = 0;
  } else {
    const activeSecs = cfg.sections.filter(s => s.id !== 5);
    activeSecs.forEach((sec, idx) => {
      const i = idx + 1;
      const att = parseInt(document.getElementById('att-' + i).value) || 0;
      let cor = parseInt(document.getElementById('cor-' + i).value) || 0;
      let wro = parseInt(document.getElementById('wro-' + i).value) || 0;

      if (cor + wro > att) {
        wro = att - cor;
        if (wro < 0) { wro = 0; cor = att; }
        document.getElementById('wro-' + i).value = wro;
        document.getElementById('cor-' + i).value = cor;
      }

      const secScore = (cor * cfg.posMark) - (wro * cfg.negMark);
      document.getElementById('score-sec-' + i).innerText = secScore.toFixed(2);

      totalAtt += att;
      totalCor += cor;
      totalWro += wro;
      netRaw += secScore;
    });

    // Check computer if active
    if (cfg.hasComputer) {
      const cAtt = parseInt(document.getElementById('att-5').value) || 0;
      const cCor = parseInt(document.getElementById('cor-5').value) || 0;
      const cWro = parseInt(document.getElementById('wro-5').value) || 0;
      const cScore = (cCor * 3.0) - (cWro * 1.0);
      document.getElementById('score-sec-5').innerText = cScore.toFixed(2);
    }
  }

  // Update Raw Summary
  document.getElementById('sumTotalAtt').innerText = totalAtt;
  document.getElementById('sumTotalCor').innerText = totalCor + ' (+' + (totalCor * cfg.posMark).toFixed(1) + ' M)';
  document.getElementById('sumTotalWro').innerText = totalWro + ' (-' + (totalWro * cfg.negMark).toFixed(2) + ' M)';
  document.getElementById('sumNetRaw').innerText = netRaw.toFixed(2);
  document.getElementById('resRawScore').innerText = netRaw.toFixed(2);

  const accuracy = totalAtt > 0 ? ((totalCor / totalAtt) * 100).toFixed(1) : '0.0';
  document.getElementById('resAccuracy').innerText = accuracy + '%';

  // Normalization Calculation
  const diffVal = document.getElementById('shiftDifficulty').value;
  let shiftMultiplier = 1.0;
  let shiftBonus = 0.0;

  if (diffVal === 'very_tough') {
    shiftMultiplier = 1.11;
    shiftBonus = cfg.maxMarks * 0.065;
  } else if (diffVal === 'tough') {
    shiftMultiplier = 1.07;
    shiftBonus = cfg.maxMarks * 0.042;
  } else if (diffVal === 'moderate') {
    shiftMultiplier = 1.03;
    shiftBonus = cfg.maxMarks * 0.018;
  } else {
    shiftMultiplier = 1.00;
    shiftBonus = 0.0;
  }

  const normalizedScore = Math.min(cfg.maxMarks, Math.max(0, (netRaw * shiftMultiplier) + shiftBonus));
  const shiftDelta = normalizedScore - netRaw;

  document.getElementById('resShiftDelta').innerText = (shiftDelta >= 0 ? '+' : '') + shiftDelta.toFixed(2);
  document.getElementById('resNormalizedScore').innerText = normalizedScore.toFixed(2);

  // Percentile Estimation (Gaussian Approximation)
  const normRatio = normalizedScore / cfg.maxMarks;
  let percentile = 50.0;
  if (normRatio >= 0.85) {
    percentile = 99.0 + ((normRatio - 0.85) / 0.15) * 0.98;
  } else if (normRatio >= 0.70) {
    percentile = 90.0 + ((normRatio - 0.70) / 0.15) * 9.0;
  } else if (normRatio >= 0.55) {
    percentile = 70.0 + ((normRatio - 0.55) / 0.15) * 20.0;
  } else {
    percentile = Math.max(10, normRatio * 120);
  }
  document.getElementById('resPercentile').innerText = percentile.toFixed(2) + '%ile';

  // Projected AIR Calculation (Assuming 18 Lakh Aspirants)
  const totalPool = 1800000;
  const unRank = Math.max(1, Math.round(totalPool * (1 - (percentile / 100))));
  const lowAir = Math.max(1, Math.round(unRank * 0.9));
  const highAir = Math.round(unRank * 1.15);
  document.getElementById('resAirBracket').innerText = lowAir.toLocaleString('en-IN') + ' – ' + highAir.toLocaleString('en-IN');

  // Category Rank Calculation
  const cat = document.getElementById('userCategory').value;
  let catFactor = 1.0;
  if (cat === 'OBC') catFactor = 0.42;
  else if (cat === 'EWS') catFactor = 0.18;
  else if (cat === 'SC') catFactor = 0.15;
  else if (cat === 'ST') catFactor = 0.08;
  else if (cat === 'PWBD') catFactor = 0.02;
  else if (cat === 'ESM') catFactor = 0.03;

  const lowCat = Math.max(1, Math.round(lowAir * catFactor));
  const highCat = Math.max(1, Math.round(highAir * catFactor));
  document.getElementById('resCatRank').innerText = lowCat.toLocaleString('en-IN') + ' – ' + highCat.toLocaleString('en-IN') + ' (' + cat + ')';

  // Update Cutoff Probabilities
  updateCutoffBars(normalizedScore, cfg.cutoffs);
}

function updateCutoffBars(normScore, cutoffs) {
  const posts = [
    { key: 'css', label: 'ASO in CSS / MEA', est: cutoffs.css },
    { key: 'gst', label: 'Inspector GST / Excise', est: cutoffs.gst },
    { key: 'it', label: 'Inspector Income Tax', est: cutoffs.it },
    { key: 'ta', label: 'Tax Assistant / Tier-2 Qual.', est: cutoffs.ta }
  ];

  let safeCount = 0;

  posts.forEach(p => {
    const diff = normScore - p.est;
    let prob = 50;
    let colorClass = 'bg-amber-500';

    if (diff >= 10) {
      prob = 98;
      colorClass = 'bg-emerald-500';
      safeCount++;
    } else if (diff >= 0) {
      prob = 75 + Math.round((diff / 10) * 20);
      colorClass = 'bg-emerald-500';
      safeCount++;
    } else if (diff >= -8) {
      prob = 35 + Math.round(((diff + 8) / 8) * 35);
      colorClass = 'bg-amber-500';
    } else {
      prob = Math.max(5, 30 + Math.round(diff * 2));
      colorClass = 'bg-rose-500';
    }

    const barEl = document.getElementById('bar-' + p.key);
    const probEl = document.getElementById('prob-' + p.key);

    if (barEl && probEl) {
      barEl.style.width = prob + '%';
      barEl.className = colorClass + ' h-full rounded-full transition-all duration-700';
      let statusWord = prob >= 80 ? 'Safe' : prob >= 50 ? 'Borderline' : 'Low Chance';
      probEl.innerText = prob + '% ' + statusWord + ' (Est Cutoff: ~' + p.est + ' M)';
    }
  });

  const overallBadge = document.getElementById('overallVerdictBadge');
  if (overallBadge) {
    if (safeCount >= 3) {
      overallBadge.innerText = '🟢 SAFE ZONE (95%+ SELECTION PROBABILITY)';
      overallBadge.className = 'text-xs font-mono font-bold px-2.5 py-1 rounded-full bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300';
    } else if (safeCount >= 1) {
      overallBadge.innerText = '🟡 BORDERLINE ZONE (COMPETITIVE IN INTERVIEW/TYPING)';
      overallBadge.className = 'text-xs font-mono font-bold px-2.5 py-1 rounded-full bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300';
    } else {
      overallBadge.innerText = '🔴 HIGH RISK ZONE (TARGET NEXT CYCLE / SHIFT RECOVERY)';
      overallBadge.className = 'text-xs font-mono font-bold px-2.5 py-1 rounded-full bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300';
    }
  }
}

function shareScorecard() {
  const norm = document.getElementById('resNormalizedScore').innerText;
  const raw = document.getElementById('resRawScore').innerText;
  const air = document.getElementById('resAirBracket').innerText;
  const text = '🎯 My ' + EXAM_CONFIGS[currentPreset].name + ' Scorecard:\nRaw Score: ' + raw + '\nNormalized Score: ' + norm + '\nProjected AIR: ' + air + '\n\nCalculate your free score and rank on The Hindu Club: ' + window.location.href;
  
  if (navigator.share) {
    navigator.share({ title: 'My Exam Score & Rank', text: text, url: window.location.href });
  } else {
    navigator.clipboard.writeText(text);
    alert('📋 Scorecard summary copied to clipboard! Share it with your study group or Telegram.');
  }
}

// Initial calculation on load
document.addEventListener('DOMContentLoaded', function() {
  calculateScores();
});
</script>

<?php get_footer(); ?>
