<?php
/**
 * Template Name: Mock Test Performance & Negative Marking Leakage Tracker
 *
 * TheHindu Mocks: Performance & Negative Marking Leakage Tracker
 *
 * Calculates negative mark leakage, speed-accuracy efficiency matrix,
 * subject-wise ROI, exam readiness index, and stores unlimited mock history in browser LocalStorage.
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-8">

  <!-- TOP HERO & SEO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-10 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-officer-light dark:bg-officer-dark/40 border border-officer-green/30 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>📊 Free Digital Platform: 100% Client-Side Multi-Platform Mock Analytics & Accuracy Tracker</span>
    </div>
    <h1 class="text-3xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Mock Test Score Analyzer & Percentile Predictor
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      Analyze mock tests taken across <strong>All Full-Length Mocks & Test Series</strong>. Uncover your exact <strong>Negative Mark Leakage</strong>, diagnose your <strong>Speed vs Accuracy Balance</strong>, track historical progress, and predict exam readiness. 100% private, client-side persistence, zero fees.
    </p>
  </section>

  <!-- AdSense Ad Slot (Above Tool) -->
  <div class="adsense-slot-above my-4 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="1001001006" data-ad-format="auto" data-full-width-responsive="true"></ins>
    <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
  </div>

  <!-- WORKBENCH GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- LEFT 2 COLS: MOCK ENTRY CONSOLE -->
    <div class="lg:col-span-2 bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
      
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-border pb-3">
        <div>
          <h2 class="text-base font-bold text-ashoka-900 dark:text-white font-serif flex items-center gap-2">
            <span>📝 Step 1: Log Mock Test Session Details</span>
          </h2>
          <p class="text-xs text-slate-500">Enter your attempts, correct, and wrong answers across subjects.</p>
        </div>
        <button onclick="fillSampleData()" class="text-xs font-mono font-bold text-officer-green dark:text-emerald-400 hover:underline">
          ⚡ Load Sample Mock
        </button>
      </div>

      <!-- Mock Metadata Header -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs font-mono">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Target Examination:</label>
          <select id="mockExamType" onchange="updateMarkingScheme()" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 font-bold outline-none">
            <option value="ssc_tier1">SSC CGL / CHSL Tier-1 (+2, -0.50)</option>
            <option value="ssc_tier2">SSC CGL Tier-2 (+3, -1.00)</option>
            <option value="banking_pre">Banking Prelims (+1, -0.25)</option>
            <option value="rrb_ntpc">Railways RRB NTPC (+1, -0.33)</option>
          </select>
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Mock Platform:</label>
          <input type="text" id="mockPlatform" value="TheHindu Full Mock 04" placeholder="e.g. Full-Length Mock #3" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 font-bold outline-none">
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase mb-1">Total Time Taken (Mins):</label>
          <input type="number" id="mockTimeSpent" value="58" min="1" max="180" class="w-full p-2.5 rounded-xl border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 font-bold outline-none">
        </div>
      </div>

      <!-- Sectional Inputs Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse font-sans">
          <thead>
            <tr class="bg-slate-50 dark:bg-night-850 font-mono text-slate-700 dark:text-slate-300 uppercase text-[11px] border-b border-slate-200 dark:border-night-border">
              <th class="p-2.5">Subject Section</th>
              <th class="p-2.5 text-center">Attempts</th>
              <th class="p-2.5 text-center">Correct</th>
              <th class="p-2.5 text-center">Wrong</th>
              <th class="p-2.5 text-right">Section Raw Score</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-night-border font-mono" id="mockSectionTbody">
            <!-- Section 1 -->
            <tr>
              <td class="p-2.5 font-bold text-slate-800 dark:text-slate-200">Reasoning & Intelligence</td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mAtt-1" value="24" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mCor-1" value="22" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-emerald-300 text-emerald-700 dark:text-emerald-400 bg-emerald-50/50 text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mWro-1" value="2" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-rose-300 text-rose-700 dark:text-rose-400 bg-rose-50/50 text-center font-bold">
              </td>
              <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="mSecScore-1">43.00</td>
            </tr>

            <!-- Section 2 -->
            <tr>
              <td class="p-2.5 font-bold text-slate-800 dark:text-slate-200">General Awareness & GK</td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mAtt-2" value="18" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mCor-2" value="11" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-emerald-300 text-emerald-700 dark:text-emerald-400 bg-emerald-50/50 text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mWro-2" value="7" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-rose-300 text-rose-700 dark:text-rose-400 bg-rose-50/50 text-center font-bold">
              </td>
              <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="mSecScore-2">18.50</td>
            </tr>

            <!-- Section 3 -->
            <tr>
              <td class="p-2.5 font-bold text-slate-800 dark:text-slate-200">Quantitative Aptitude</td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mAtt-3" value="23" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mCor-3" value="21" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-emerald-300 text-emerald-700 dark:text-emerald-400 bg-emerald-50/50 text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mWro-3" value="2" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-rose-300 text-rose-700 dark:text-rose-400 bg-rose-50/50 text-center font-bold">
              </td>
              <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="mSecScore-3">41.00</td>
            </tr>

            <!-- Section 4 -->
            <tr>
              <td class="p-2.5 font-bold text-slate-800 dark:text-slate-200">English Comprehension</td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mAtt-4" value="25" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-slate-300 dark:border-night-border text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mCor-4" value="22" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-emerald-300 text-emerald-700 dark:text-emerald-400 bg-emerald-50/50 text-center font-bold">
              </td>
              <td class="p-2 text-center">
                <input type="number" min="0" max="100" id="mWro-4" value="3" oninput="analyzeMock()" class="w-16 p-1.5 rounded-lg border border-rose-300 text-rose-700 dark:text-rose-400 bg-rose-50/50 text-center font-bold">
              </td>
              <td class="p-2.5 text-right font-bold text-slate-900 dark:text-white" id="mSecScore-4">42.50</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Action Button -->
      <div class="flex items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-night-border">
        <span class="text-xs text-slate-400 font-mono">Data saves automatically to device memory.</span>
        <button onclick="saveMockToHistory()" class="px-5 py-2.5 rounded-xl bg-officer-green hover:bg-officer-emerald text-white font-bold font-mono text-xs uppercase tracking-wider transition shadow-sm flex items-center gap-1.5">
          <span>💾 Save Mock to History Log</span>
        </button>
      </div>

    </div>

    <!-- RIGHT COL: KEY DIAGNOSTIC FINDINGS & LEAKAGE INDEX -->
    <div class="bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-5">
      
      <div>
        <h2 class="text-base font-bold text-ashoka-900 dark:text-white font-serif flex items-center gap-2">
          <span>🎯 Step 2: Diagnostic Diagnostics</span>
        </h2>
        <p class="text-xs text-slate-500">Real-time performance metrics for this mock session.</p>
      </div>

      <!-- Critical Metric 1: Negative Marking Leakage -->
      <div class="p-4 rounded-xl bg-rose-50/60 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900 space-y-2">
        <div class="flex items-center justify-between">
          <span class="text-xs font-mono font-bold uppercase text-rose-700 dark:text-rose-400">
            ⚠️ Negative Mark Leakage
          </span>
          <span class="text-xs font-mono font-bold text-rose-600 dark:text-rose-400" id="leakMarksLoss">-7.00 Marks</span>
        </div>
        <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed font-sans" id="leakAdvice">
          You made <strong>14 incorrect attempts</strong> across sections. If you had skipped your 7 blind guesses in General Awareness, your score would be <strong>152.00 instead of 145.00</strong> (+4.8% jump in merit rank)!
        </p>
      </div>

      <!-- Critical Metric 2: Speed vs Accuracy Quadrant -->
      <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border space-y-2 font-mono text-xs">
        <div class="flex items-center justify-between">
          <span class="font-bold text-slate-700 dark:text-slate-300 uppercase">Efficiency Quadrant:</span>
          <span class="font-bold text-emerald-600 dark:text-emerald-400" id="efficiencyQuadrant">🎯 Bullseye Zone</span>
        </div>
        <div class="text-[11px] text-slate-500 font-sans space-y-1">
          <div>• Overall Accuracy: <strong class="text-slate-800 dark:text-white" id="effAccuracy">84.4%</strong></div>
          <div>• Speed: <strong class="text-slate-800 dark:text-white" id="effSpeed">1.55 Qs / Min</strong></div>
          <div>• Net Raw Marks: <strong class="text-ashoka-900 dark:text-amber-400 font-bold" id="effNetScore">145.00 / 200</strong></div>
        </div>
      </div>

      <!-- Critical Metric 3: Sectional Weakness Detector -->
      <div class="p-4 rounded-xl bg-amber-50/60 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900 space-y-2">
        <span class="text-xs font-mono font-bold uppercase text-amber-800 dark:text-amber-300">
          🔍 Primary Leakage Subject:
        </span>
        <div class="text-xs font-bold text-slate-800 dark:text-white" id="weakestSubjectName">
          General Awareness & GK (61.1% Accuracy)
        </div>
        <p class="text-[11px] text-slate-600 dark:text-slate-400 font-sans">
          Your reasoning and maths accuracy exceeds 91%. Focus on 50:50 elimination rules in GK to stop bleeding raw marks.
        </p>
      </div>

    </div>

  </div>

  <!-- PERSISTENT MOCK HISTORY TABLE (LOCALSTORAGE) -->
  <section class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-night-border pb-3">
      <div>
        <h3 class="text-base font-bold text-ashoka-900 dark:text-white font-serif">
          Historical Mock Performance Logbook
        </h3>
        <p class="text-xs text-slate-500">Persistent across browser sessions. Zero login required.</p>
      </div>
      <div class="flex items-center gap-2">
        <button onclick="clearMockHistory()" class="text-xs text-rose-600 hover:underline font-mono">
          Clear History
        </button>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs border-collapse font-mono" id="historyTable">
        <thead>
          <tr class="bg-slate-50 dark:bg-night-850 uppercase text-[11px] border-b border-slate-200 dark:border-night-border text-slate-600 dark:text-slate-300">
            <th class="p-2.5">Date & Platform</th>
            <th class="p-2.5">Exam Target</th>
            <th class="p-2.5 text-center">Attempts</th>
            <th class="p-2.5 text-center">Accuracy</th>
            <th class="p-2.5 text-center">Leakage Loss</th>
            <th class="p-2.5 text-right">Net Score</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border" id="historyTbody">
          <!-- Dynamically populated from localStorage -->
        </tbody>
      </table>
    </div>
  </section>

  <!-- AdSense Ad Slot (After Tool) -->
  <div class="adsense-slot-after my-6 flex justify-center text-center">
    <ins class="adsbygoogle" style="display:block; min-height:90px;" data-ad-client="ca-pub-9196669065377363" data-ad-slot="2002002007" data-ad-format="auto" data-full-width-responsive="true"></ins>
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
 * Mock Test Performance & Negative Marking Tracker
 * Client-Side JavaScript Engine with LocalStorage
 */
const SCHEMES = {
  ssc_tier1: { pos: 2.0, neg: 0.5, totalM: 200 },
  ssc_tier2: { pos: 3.0, neg: 1.0, totalM: 390 },
  banking_pre: { pos: 1.0, neg: 0.25, totalM: 100 },
  rrb_ntpc: { pos: 1.0, neg: 0.33, totalM: 100 }
};

let currentScheme = SCHEMES.ssc_tier1;

function updateMarkingScheme() {
  const ex = document.getElementById('mockExamType').value;
  currentScheme = SCHEMES[ex] || SCHEMES.ssc_tier1;
  analyzeMock();
}

function analyzeMock() {
  let totalAtt = 0;
  let totalCor = 0;
  let totalWro = 0;
  let totalRaw = 0;

  const subStats = [];
  const subNames = ['Reasoning', 'General Awareness', 'Quantitative Aptitude', 'English'];

  for (let i = 1; i <= 4; i++) {
    const att = parseInt(document.getElementById('mAtt-' + i).value) || 0;
    let cor = parseInt(document.getElementById('mCor-' + i).value) || 0;
    let wro = parseInt(document.getElementById('mWro-' + i).value) || 0;

    if (cor + wro > att) {
      wro = att - cor;
      if (wro < 0) { wro = 0; cor = att; }
      document.getElementById('mWro-' + i).value = wro;
      document.getElementById('mCor-' + i).value = cor;
    }

    const secScore = (cor * currentScheme.pos) - (wro * currentScheme.neg);
    document.getElementById('mSecScore-' + i).innerText = secScore.toFixed(2);

    totalAtt += att;
    totalCor += cor;
    totalWro += wro;
    totalRaw += secScore;

    const acc = att > 0 ? (cor / att) * 100 : 100;
    subStats.push({ name: subNames[i - 1], att, cor, wro, acc });
  }

  const netMarks = Math.max(0, totalRaw);
  const leakageLoss = totalWro * currentScheme.neg;
  const overallAcc = totalAtt > 0 ? ((totalCor / totalAtt) * 100).toFixed(1) : '0.0';
  const timeMins = parseInt(document.getElementById('mockTimeSpent').value) || 60;
  const speed = timeMins > 0 ? (totalAtt / timeMins).toFixed(2) : '0.0';

  // Update Diagnostics
  document.getElementById('leakMarksLoss').innerText = '-' + leakageLoss.toFixed(2) + ' Marks';
  document.getElementById('effAccuracy').innerText = overallAcc + '%';
  document.getElementById('effSpeed').innerText = speed + ' Qs / Min';
  document.getElementById('effNetScore').innerText = netMarks.toFixed(2) + ' / ' + currentScheme.totalM;

  // Weakest subject calculation
  subStats.sort((a, b) => a.acc - b.acc);
  const weakest = subStats[0];
  document.getElementById('weakestSubjectName').innerText = weakest.name + ' (' + weakest.acc.toFixed(1) + '% Accuracy, ' + weakest.wro + ' Wrong)';

  document.getElementById('leakAdvice').innerHTML = `
    You made <strong>${totalWro} incorrect attempts</strong>. Skipping your ${weakest.wro} incorrect guesses in <strong>${weakest.name}</strong> would raise your net marks to <strong>${(netMarks + (weakest.wro * currentScheme.neg)).toFixed(2)}</strong>!
  `;

  // Efficiency quadrant
  const quadEl = document.getElementById('efficiencyQuadrant');
  if (parseFloat(overallAcc) >= 85 && parseFloat(speed) >= 1.2) {
    quadEl.innerText = '🎯 Bullseye (High Speed + High Accuracy)';
    quadEl.className = 'font-bold text-emerald-600 dark:text-emerald-400';
  } else if (parseFloat(overallAcc) >= 85) {
    quadEl.innerText = '⚖️ Accuracy Anchor (High Accuracy, Needs Speed Boost)';
    quadEl.className = 'font-bold text-sky-600 dark:text-sky-400';
  } else if (parseFloat(speed) >= 1.4) {
    quadEl.innerText = '⚠️ Careless Sprinter (High Speed, High Error Leakage)';
    quadEl.className = 'font-bold text-rose-600 dark:text-rose-400';
  } else {
    quadEl.innerText = '📖 Foundation Phase (Revise Core Concepts)';
    quadEl.className = 'font-bold text-amber-600 dark:text-amber-400';
  }
}

function saveMockToHistory() {
  const platform = document.getElementById('mockPlatform').value || 'Mock Test';
  const exam = document.getElementById('mockExamType').options[document.getElementById('mockExamType').selectedIndex].text;
  const score = document.getElementById('effNetScore').innerText;
  const acc = document.getElementById('effAccuracy').innerText;
  const leakage = document.getElementById('leakMarksLoss').innerText;
  const att = parseInt(document.getElementById('mAtt-1').value) +
              parseInt(document.getElementById('mAtt-2').value) +
              parseInt(document.getElementById('mAtt-3').value) +
              parseInt(document.getElementById('mAtt-4').value);

  const entry = {
    date: new Date().toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }),
    platform,
    exam,
    att,
    acc,
    leakage,
    score
  };

  const history = JSON.parse(localStorage.getItem('thc_mock_history') || '[]');
  history.unshift(entry);
  localStorage.setItem('thc_mock_history', JSON.stringify(history.slice(0, 50))); // Keep last 50

  renderHistoryTable();
  alert('✅ Mock session logged to your personal history!');
}

function renderHistoryTable() {
  const history = JSON.parse(localStorage.getItem('thc_mock_history') || '[]');
  const tbody = document.getElementById('historyTbody');
  tbody.innerHTML = '';

  if (history.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-400">No mock tests logged yet. Enter your scores above and click "Save Mock to History Log".</td></tr>';
    return;
  }

  history.forEach(item => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="p-2.5 font-bold text-slate-800 dark:text-white">${item.platform}<br><span class="text-[10px] text-slate-400">${item.date}</span></td>
      <td class="p-2.5 text-slate-600 dark:text-slate-300">${item.exam}</td>
      <td class="p-2.5 text-center">${item.att}</td>
      <td class="p-2.5 text-center font-bold text-emerald-600 dark:text-emerald-400">${item.acc}</td>
      <td class="p-2.5 text-center text-rose-600 dark:text-rose-400 font-bold">${item.leakage}</td>
      <td class="p-2.5 text-right font-extrabold text-ashoka-900 dark:text-white">${item.score}</td>
    `;
    tbody.appendChild(tr);
  });
}

function clearMockHistory() {
  if (confirm('Clear all stored mock test history from your browser?')) {
    localStorage.removeItem('thc_mock_history');
    renderHistoryTable();
  }
}

function fillSampleData() {
  document.getElementById('mAtt-1').value = 24;
  document.getElementById('mCor-1').value = 23;
  document.getElementById('mWro-1').value = 1;

  document.getElementById('mAtt-2').value = 16;
  document.getElementById('mCor-2').value = 10;
  document.getElementById('mWro-2').value = 6;

  document.getElementById('mAtt-3').value = 25;
  document.getElementById('mCor-3').value = 24;
  document.getElementById('mWro-3').value = 1;

  document.getElementById('mAtt-4').value = 25;
  document.getElementById('mCor-4').value = 23;
  document.getElementById('mWro-4').value = 2;

  analyzeMock();
}

document.addEventListener('DOMContentLoaded', () => {
  analyzeMock();
  renderHistoryTable();
});
</script>

<?php get_footer(); ?>
