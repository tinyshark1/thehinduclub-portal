<?php
/**
 * Template Name: SSC Computer Knowledge & CPT Simulator (CKT Qualifying Test)
 *
 * TheHindu CPT: Computer Proficiency & Knowledge Exam Simulator
 *
 * Implements official SSC CGL & CHSL Tier-II Section-III Module-I standards:
 * 20 Questions, 60 Marks, 15 Minutes, +3 / -1 negative marking.
 * Includes official TCS iON exam layout, authentic question bank, instant qualifying status (UR 18/60 cutoff),
 * and chapter-wise rapid revision notes.
 *
 * @package TheHinduClub
 * @version 1.0.9
 */

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1 space-y-6">

  <!-- TOP HERO & SEO BANNER -->
  <section class="text-center space-y-3 bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-8 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm">
    <div class="inline-flex items-center gap-2 bg-officer-light dark:bg-officer-dark/40 border border-officer-green/30 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
      <span>💻 Free Digital Platform: 100% Client-Side SSC Computer Knowledge Test (CKT) & CPT Simulator</span>
    </div>
    <h1 class="text-2xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
      Computer Proficiency Test (CPT) Simulator for SSC CGL & Court Exams
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-3xl mx-auto leading-relaxed">
      In SSC CGL Tier-II, <strong>Computer Knowledge is MANDATORY QUALIFYING</strong> (20 Questions • 60 Marks • 15 Minutes • -1 Negative Marking). Candidates scoring 320+ marks get disqualified if they fail the 18-mark UR computer cutoff! Practice authentic TCS iON mock sets and revise high-yield computer shortcuts for free.
    </p>
  </section>

  <!-- AdSense Ad Slot (Above Tool) -->
  <div class="adsense-slot-above my-4 flex justify-center text-center">
    <!-- TODO: replace with real IDs — RB adds directly to wp-config.php -->
    <?php thehinduclub_ad_slot(''); ?>
  </div>

  <!-- MODE SELECTOR BAR -->
  <div class="bg-white dark:bg-night-900 p-2.5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2">
      <button onclick="switchCptView('exam')" id="btnViewExam" class="px-4 py-2 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white font-bold text-xs font-mono transition shadow-sm flex items-center gap-1.5">
        <span>⏱️ 15-Minute Mock Exam</span>
      </button>
      <button onclick="switchCptView('revision')" id="btnViewRevision" class="px-4 py-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 font-bold text-xs font-mono transition flex items-center gap-1.5">
        <span>📖 Chapter Notes & Shortcuts</span>
      </button>
      <a href="<?php echo esc_url(home_url('/exam/cpt-test/')); ?>" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-officer-green hover:bg-emerald-700 text-white font-bold text-xs font-mono transition shadow-sm flex items-center gap-1.5 no-underline">
        <span>🚀 Full-Screen CBT Console (New Tab) ↗</span>
      </a>
    </div>

    <!-- Test Set Selector (for Exam View) -->
    <div class="flex items-center gap-2 text-xs font-mono" id="testSetSelectorCont">
      <span class="text-slate-500 hidden sm:inline">Select Set:</span>
      <select id="activeTestSet" onchange="loadTestSet()" class="p-1.5 rounded-lg border border-slate-300 dark:border-night-border bg-slate-50 dark:bg-night-850 text-slate-800 dark:text-slate-200 font-bold outline-none">
        <option value="1">Set 1: SSC CGL Tier-2 2024 Actual Pattern</option>
        <option value="2">Set 2: Cyber Security, OSI & MS Office 365</option>
        <option value="3">Set 3: CPU Architecture, Memory & Windows CLI</option>
      </select>
    </div>
  </div>

  <!-- VIEW 1: TIMED CPT MOCK EXAM VIEW (DEFAULT) -->
  <div id="cptExamView" class="space-y-6">

    <!-- TCS iON Candidate & Timer Status Ribbon -->
    <div class="bg-[#1E3A5F] text-white p-3 sm:p-4 rounded-2xl shadow-sm flex flex-wrap items-center justify-between gap-3 font-mono text-xs">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 bg-slate-200 text-slate-800 rounded-full flex items-center justify-center font-bold text-sm">
          💻
        </div>
        <div>
          <div class="font-bold text-amber-300">SSC CGL Tier-II Section-III Module-I</div>
          <div class="text-[11px] text-slate-300">Computer Knowledge Test (Qualifying)</div>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="bg-black/40 border border-white/20 px-3.5 py-1.5 rounded-xl flex items-center gap-2">
          <span class="text-slate-300 text-[11px] uppercase">Time Remaining:</span>
          <span class="text-base sm:text-lg font-bold text-amber-400 font-mono tracking-wider" id="examTimer">15:00</span>
        </div>
        <button onclick="submitExam()" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-4 py-2 rounded-xl text-xs uppercase tracking-wider transition shadow-sm">
          Submit Test
        </button>
      </div>
    </div>

    <!-- EXAM WORKBENCH: QUESTION PANEL + PALETTE -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

      <!-- LEFT 3 COLS: CURRENT QUESTION & OPTIONS -->
      <div class="lg:col-span-3 bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-5 sm:p-6 shadow-sm flex flex-col justify-between min-h-[460px] space-y-6">
        
        <!-- Question Header -->
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
          <div class="flex items-center gap-2 font-mono text-xs">
            <span class="font-bold text-ashoka-900 dark:text-white" id="qNumberDisplay">Question No. 1</span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500" id="qCategoryDisplay">Category: Computer Basics</span>
          </div>
          <div class="flex items-center gap-2 text-[11px] font-mono">
            <span class="text-emerald-600 dark:text-emerald-400 font-bold">+3.00</span>
            <span class="text-slate-300 dark:text-slate-700">|</span>
            <span class="text-rose-600 dark:text-rose-400 font-bold">-1.00</span>
          </div>
        </div>

        <!-- Question Text -->
        <div class="text-sm sm:text-base text-slate-800 dark:text-slate-100 font-sans leading-relaxed flex-1 space-y-4">
          <p id="qText" class="font-medium">
            Which among the following registers is used to keep track of the memory address of the next instruction to be executed by the CPU?
          </p>

          <!-- 4 Multiple Choice Options -->
          <div class="space-y-2.5 pt-2" id="optionsContainer">
            <!-- Dynamically rendered -->
          </div>
        </div>

        <!-- Action Footer -->
        <div class="border-t border-slate-100 dark:border-night-border pt-4 flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <button onclick="markForReviewAndNext()" class="px-3.5 py-2 rounded-xl bg-purple-100 dark:bg-purple-950/60 hover:bg-purple-200 text-purple-800 dark:text-purple-300 font-bold text-xs font-mono transition">
              🏷️ Mark for Review & Next
            </button>
            <button onclick="clearCurrentResponse()" class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 font-bold text-xs font-mono transition">
              ✖️ Clear Response
            </button>
          </div>

          <div class="flex items-center gap-2 ml-auto">
            <button onclick="prevQuestion()" id="btnPrev" class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 font-bold text-xs font-mono transition">
              ← Previous
            </button>
            <button onclick="saveAndNext()" id="btnNext" class="px-5 py-2 rounded-xl bg-officer-green hover:bg-officer-emerald text-white font-bold text-xs font-mono transition shadow-sm">
              Save & Next →
            </button>
          </div>
        </div>

      </div>

      <!-- RIGHT 1 COL: TCS iON 20-QUESTION PALETTE & LEGEND -->
      <div class="bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border p-4 sm:p-5 shadow-sm space-y-4">
        <h3 class="text-xs font-bold font-mono text-ashoka-900 dark:text-white uppercase border-b border-slate-100 dark:border-night-border pb-2">
          Question Palette (20 Questions)
        </h3>

        <!-- Status Legend -->
        <div class="grid grid-cols-2 gap-2 text-[10px] font-mono text-slate-600 dark:text-slate-400">
          <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded bg-emerald-500 text-white flex items-center justify-center font-bold text-[9px]" id="statAnsweredCount">0</span>
            <span>Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded bg-rose-500 text-white flex items-center justify-center font-bold text-[9px]" id="statNotAnsweredCount">1</span>
            <span>Not Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded bg-purple-600 text-white flex items-center justify-center font-bold text-[9px]" id="statReviewCount">0</span>
            <span>Marked Review</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-3.5 h-3.5 rounded bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center font-bold text-[9px]" id="statNotVisitedCount">19</span>
            <span>Not Visited</span>
          </div>
        </div>

        <!-- 20 Question Buttons Grid -->
        <div class="grid grid-cols-5 gap-2 pt-2 border-t border-slate-100 dark:border-night-border" id="paletteGrid">
          <!-- 1 to 20 dynamically populated -->
        </div>

        <!-- Qualifying Cutoff Target Reminder -->
        <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/40 text-[11px] font-mono text-amber-800 dark:text-amber-300 space-y-1">
          <div class="font-bold">🎯 Statutory Qualifying Cutoffs:</div>
          <div>• UR Category: <strong>18 / 60 M (30%)</strong></div>
          <div>• OBC / EWS: <strong>15 / 60 M (25%)</strong></div>
          <div>• SC / ST / PwBD: <strong>12 / 60 M (20%)</strong></div>
          <div>• CPT High-Rank Posts: <strong>~27+ Marks</strong></div>
        </div>
      </div>

    </div>

    <!-- TEST REPORT & RESULT SHEET (HIDDEN UNTIL SUBMISSION) -->
    <div id="cptResultSheet" class="hidden bg-gradient-to-b from-white to-slate-50 dark:from-night-900 dark:to-night-950 p-6 sm:p-8 rounded-2xl border-2 border-officer-green/30 dark:border-night-border shadow-lg space-y-6">
      
      <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 dark:border-night-border pb-4">
        <div>
          <span class="text-xs font-mono font-bold uppercase text-officer-green dark:text-emerald-400">
            Official Evaluation Sheet • CKT Module
          </span>
          <h2 class="text-xl sm:text-2xl font-bold text-ashoka-900 dark:text-white font-serif">
            SSC CGL Computer Knowledge Performance & Qualifying Verdict
          </h2>
        </div>
        <button onclick="retakeExam()" class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs font-mono rounded-xl shadow-sm transition">
          🔄 Retake Test / Next Set
        </button>
      </div>

      <!-- 4 Summary Metrics -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
          <span class="text-xs font-mono text-slate-500 uppercase">Total Marks Obtained</span>
          <div class="text-3xl font-extrabold text-slate-800 dark:text-white font-mono mt-1" id="resTotalMarks">42 / 60</div>
          <div class="text-xs text-slate-400 mt-1 font-sans">Max Marks: 60</div>
        </div>

        <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
          <span class="text-xs font-mono text-emerald-600 dark:text-emerald-400 uppercase">Correct Answers</span>
          <div class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 font-mono mt-1" id="resCorrectCount">15 (+45 M)</div>
          <div class="text-xs text-slate-400 mt-1 font-sans">Accuracy: <span id="resAccuracy">83.3%</span></div>
        </div>

        <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm text-center">
          <span class="text-xs font-mono text-rose-600 dark:text-rose-400 uppercase">Negative Deductions</span>
          <div class="text-3xl font-extrabold text-rose-600 dark:text-rose-400 font-mono mt-1" id="resWrongCount">3 (-3 M)</div>
          <div class="text-xs text-slate-400 mt-1 font-sans">Unattempted: <span id="resSkippedCount">2</span></div>
        </div>

        <div class="bg-white dark:bg-night-900 p-5 rounded-2xl border-2 border-emerald-500/40 shadow-sm text-center" id="resVerdictCard">
          <span class="text-xs font-mono uppercase font-bold text-emerald-600 dark:text-emerald-400">Qualifying Status</span>
          <div class="text-2xl font-extrabold font-mono mt-1 text-emerald-700 dark:text-emerald-400" id="resQualVerdict">
            QUALIFIED
          </div>
          <div class="text-xs text-slate-500 mt-1 font-sans" id="resQualSubtext">Eligible for CPT & Non-CPT Posts</div>
        </div>
      </div>

      <!-- Comprehensive Question-by-Question Solution Review -->
      <div class="bg-white dark:bg-night-900 p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-night-border space-y-4">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white font-serif uppercase tracking-wide border-b border-slate-100 dark:border-night-border pb-2">
          📑 Step-by-Step Question Breakdown & Official Explanations
        </h3>
        <div class="space-y-4 text-xs font-sans divide-y divide-slate-100 dark:divide-night-border" id="solutionReviewContainer">
          <!-- Dynamically populated -->
        </div>
      </div>

    </div>

  </div>

  <!-- VIEW 2: CHAPTER NOTES & RAPID REVISION SHORTCUTS (HIDDEN BY DEFAULT) -->
  <div id="cptRevisionView" class="hidden space-y-6">

    <div class="bg-white dark:bg-night-900 p-6 rounded-2xl border border-slate-200 dark:border-night-border shadow-sm space-y-6">
      
      <div>
        <span class="text-xs font-mono font-bold uppercase text-officer-green dark:text-emerald-400">Rapid Study Material</span>
        <h2 class="text-xl sm:text-2xl font-bold text-ashoka-900 dark:text-white font-serif">
          SSC Computer Knowledge High-Frequency Revision Deck
        </h2>
        <p class="text-xs text-slate-500 mt-1">Compiled from 2022–2025 Tier-II papers and official TCS exam questions.</p>
      </div>

      <!-- Chapter Tabs -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs font-mono font-bold">
        <button onclick="showChapter('windows')" id="chapBtn-windows" class="chap-tab active p-3 rounded-xl bg-ashoka-800 text-white text-center transition">
          1. Windows & Run Commands
        </button>
        <button onclick="showChapter('excel')" id="chapBtn-excel" class="chap-tab p-3 rounded-xl bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-center hover:bg-slate-200 transition">
          2. MS Excel & Word Shortcuts
        </button>
        <button onclick="showChapter('osi')" id="chapBtn-osi" class="chap-tab p-3 rounded-xl bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-center hover:bg-slate-200 transition">
          3. Networking & OSI 7 Layers
        </button>
        <button onclick="showChapter('cyber')" id="chapBtn-cyber" class="chap-tab p-3 rounded-xl bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-center hover:bg-slate-200 transition">
          4. Cyber Security & Malware
        </button>
      </div>

      <!-- Chapter 1: Windows & Run Commands -->
      <div id="chapContent-windows" class="chap-panel space-y-4">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">Windows OS & Run Box Commands (Frequently Tested in SSC CGL)</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse font-mono">
            <thead>
              <tr class="bg-slate-50 dark:bg-night-850 uppercase text-[11px] border-b border-slate-200 dark:border-night-border text-slate-600 dark:text-slate-300">
                <th class="p-2.5">Run Command</th>
                <th class="p-2.5">Target Windows Utility</th>
                <th class="p-2.5">Exam Relevance & Key Shortcut</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-night-border">
              <tr>
                <td class="p-2.5 font-bold text-sky-600 dark:text-sky-400">cleanmgr</td>
                <td class="p-2.5">Disk Cleanup Utility</td>
                <td class="p-2.5 font-sans">Frees disk space by deleting temporary files and cache.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-sky-600 dark:text-sky-400">dxdiag</td>
                <td class="p-2.5">DirectX Diagnostic Tool</td>
                <td class="p-2.5 font-sans">Inspects GPU, display drivers, sound, and system specs.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-sky-600 dark:text-sky-400">diskmgmt.msc</td>
                <td class="p-2.5">Disk Management Console</td>
                <td class="p-2.5 font-sans">Creates, shrinks, formats partitions (NTFS, FAT32).</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-sky-600 dark:text-sky-400">regedit</td>
                <td class="p-2.5">Windows Registry Editor</td>
                <td class="p-2.5 font-sans">Stores hierarchical database of OS & program configurations.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-sky-600 dark:text-sky-400">Ctrl + Shift + Esc</td>
                <td class="p-2.5">Direct Task Manager Launch</td>
                <td class="p-2.5 font-sans">Bypasses the Ctrl+Alt+Del lock screen directly to Task Manager.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Chapter 2: MS Excel & Word Shortcuts -->
      <div id="chapContent-excel" class="chap-panel hidden space-y-4">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">MS Excel & Word High-Yield Formulas & Shortcuts</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse font-mono">
            <thead>
              <tr class="bg-slate-50 dark:bg-night-850 uppercase text-[11px] border-b border-slate-200 dark:border-night-border text-slate-600 dark:text-slate-300">
                <th class="p-2.5">Shortcut / Formula</th>
                <th class="p-2.5">Application</th>
                <th class="p-2.5">SSC Exam Rule</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-night-border">
              <tr>
                <td class="p-2.5 font-bold text-emerald-600 dark:text-emerald-400">$A$1 (F4 Key)</td>
                <td class="p-2.5">Absolute Cell Referencing</td>
                <td class="p-2.5 font-sans">Freezes column and row so address does not shift when dragging formula.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-emerald-600 dark:text-emerald-400">Alt + Enter</td>
                <td class="p-2.5">New Line inside Excel Cell</td>
                <td class="p-2.5 font-sans">Forces a text line break within the same active spreadsheet cell.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-emerald-600 dark:text-emerald-400">Ctrl + Shift + ;</td>
                <td class="p-2.5">Insert Current Time</td>
                <td class="p-2.5 font-sans">Enters current system time; Ctrl + ; enters current date.</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-emerald-600 dark:text-emerald-400">Ctrl + K</td>
                <td class="p-2.5">Insert Hyperlink</td>
                <td class="p-2.5 font-sans">Universal shortcut across MS Word, Excel, PowerPoint, and Outlook.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Chapter 3: Networking & OSI -->
      <div id="chapContent-osi" class="chap-panel hidden space-y-4">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">OSI 7 Layers & Common Port Numbers</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs border-collapse font-mono">
            <thead>
              <tr class="bg-slate-50 dark:bg-night-850 uppercase text-[11px] border-b border-slate-200 dark:border-night-border text-slate-600 dark:text-slate-300">
                <th class="p-2.5">Layer No & Name</th>
                <th class="p-2.5">Protocol / Data Unit</th>
                <th class="p-2.5">Hardware Device</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-night-border">
              <tr>
                <td class="p-2.5 font-bold text-purple-600 dark:text-purple-400">Layer 7: Application</td>
                <td class="p-2.5">HTTP (80), HTTPS (443), DNS (53), SMTP (25), FTP (20/21)</td>
                <td class="p-2.5 font-sans">Web Browsers, Email Clients, Gateways</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-purple-600 dark:text-purple-400">Layer 4: Transport</td>
                <td class="p-2.5">TCP (Connection-oriented), UDP (Connectionless) • Segments</td>
                <td class="p-2.5 font-sans">Firewall, Load Balancer</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-purple-600 dark:text-purple-400">Layer 3: Network</td>
                <td class="p-2.5">IP (IPv4 32-bit, IPv6 128-bit), ICMP, ARP • Packets</td>
                <td class="p-2.5 font-sans">Router, Layer-3 Switch</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-purple-600 dark:text-purple-400">Layer 2: Data Link</td>
                <td class="p-2.5">Ethernet, MAC Address (48-bit hex) • Frames</td>
                <td class="p-2.5 font-sans">Switch, Bridge, NIC Card</td>
              </tr>
              <tr>
                <td class="p-2.5 font-bold text-purple-600 dark:text-purple-400">Layer 1: Physical</td>
                <td class="p-2.5">Bits (0s and 1s), Electrical/Optical signals</td>
                <td class="p-2.5 font-sans">Hub, Repeater, Cables (Cat6, Fiber)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Chapter 4: Cyber Security -->
      <div id="chapContent-cyber" class="chap-panel hidden space-y-4">
        <h3 class="text-sm font-bold text-ashoka-900 dark:text-white uppercase font-mono">Cyber Security Threats, Malware & Cryptography</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs font-sans">
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border space-y-1">
            <strong class="text-rose-600 dark:text-rose-400 font-mono font-bold">Worm vs Virus:</strong>
            <p class="text-slate-600 dark:text-slate-300">A <strong>Virus</strong> requires a host program and user execution to spread. A <strong>Worm</strong> is self-replicating and spreads across networks autonomously without human intervention.</p>
          </div>
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border space-y-1">
            <strong class="text-rose-600 dark:text-rose-400 font-mono font-bold">Trojan Horse:</strong>
            <p class="text-slate-600 dark:text-slate-300">Disguises itself as legitimate or harmless software (e.g. a game or utility) while secretly creating a backdoor for unauthorized remote access.</p>
          </div>
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border space-y-1">
            <strong class="text-rose-600 dark:text-rose-400 font-mono font-bold">Ransomware:</strong>
            <p class="text-slate-600 dark:text-slate-300">Malware that encrypts the victim's files using asymmetric cryptography and demands a ransom payment (often in cryptocurrency) for the decryption key.</p>
          </div>
          <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-100 dark:border-night-border space-y-1">
            <strong class="text-rose-600 dark:text-rose-400 font-mono font-bold">Symmetric vs Asymmetric:</strong>
            <p class="text-slate-600 dark:text-slate-300"><strong>Symmetric (AES, DES)</strong> uses the same secret key for encryption and decryption. <strong>Asymmetric (RSA, ECC)</strong> uses a Public Key to encrypt and a Private Key to decrypt.</p>
          </div>
        </div>
      </div>

    </div>

  </div>

  <!-- AdSense Ad Slot (After Tool) -->
  <div class="adsense-slot-after my-6 flex justify-center text-center">
    <!-- TODO: replace with real IDs — RB adds directly to wp-config.php -->
    <?php thehinduclub_ad_slot(''); ?>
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

  <!-- FAQ Section -->
  <?php if (function_exists('thehinduclub_render_tool_faq_accordion')) {
    thehinduclub_render_tool_faq_accordion('tools/computer-proficiency');
  } ?>

</main>

<script>
/**
 * Authentic SSC CGL Computer Knowledge & CPT Mock Engine
 * 20 Questions • 60 Marks • 15 Minutes
 */
const QUESTION_BANK_SET1 = [
  {
    id: 1,
    cat: 'CPU Architecture',
    q: 'Which among the following CPU registers is specifically designed to keep track of the memory address of the next instruction to be executed by the processor?',
    options: [
      'Memory Data Register (MDR)',
      'Program Counter (PC)',
      'Accumulator (AC)',
      'Instruction Register (IR)'
    ],
    correct: 1,
    exp: 'The Program Counter (PC) stores the memory address of the next sequential instruction to be fetched and executed. The Instruction Register (IR) holds the current instruction, and the MDR holds data read from/written to memory.'
  },
  {
    id: 2,
    cat: 'Computer Memory',
    q: 'Which level of Cache Memory is typically the fastest, smallest, and resides directly inside the CPU core close to the registers?',
    options: [
      'L3 Cache',
      'L2 Cache',
      'L1 Cache',
      'Virtual Memory'
    ],
    correct: 2,
    exp: 'L1 Cache is the fastest and smallest cache memory, directly built into each CPU core. L2 is slightly larger and slower, while L3 is shared across multiple cores.'
  },
  {
    id: 3,
    cat: 'Windows Administration',
    q: 'Which Windows Run dialog command is used to launch the native "Disk Cleanup" utility to delete cached system files and free drive space?',
    options: [
      'cleanmgr',
      'diskmgmt.msc',
      'dxdiag',
      'chkdsk'
    ],
    correct: 0,
    exp: 'cleanmgr opens Windows Disk Cleanup. diskmgmt.msc opens Disk Management, dxdiag opens DirectX Diagnostics, and chkdsk checks file system integrity.'
  },
  {
    id: 4,
    cat: 'MS Excel 365',
    q: 'In Microsoft Excel, what keyboard key is pressed while editing a cell formula to cycle through relative, absolute, and mixed cell references ($A$1, A$1, $A1, A1)?',
    options: [
      'F2',
      'F4',
      'F8',
      'F12'
    ],
    correct: 1,
    exp: 'Pressing F4 while a cell reference is selected cycles through absolute ($A$1), row-absolute (A$1), column-absolute ($A1), and relative (A1).'
  },
  {
    id: 5,
    cat: 'MS Word',
    q: 'Which keyboard shortcut in Microsoft Word applies or removes the "Strikethrough" effect on selected text in modern Office 365?',
    options: [
      'Ctrl + D followed by Alt + K',
      'Ctrl + Shift + S',
      'Ctrl + Alt + K',
      'Alt + Shift + X'
    ],
    correct: 0,
    exp: 'Ctrl + D opens the Font dialog box, where Alt + K toggles Strikethrough. In modern Word, there is no single-key default shortcut for Strikethrough.'
  },
  {
    id: 6,
    cat: 'Networking',
    q: 'At which layer of the OSI (Open Systems Interconnection) reference model does the "Router" operate to determine packet forwarding across different networks?',
    options: [
      'Layer 2 (Data Link Layer)',
      'Layer 3 (Network Layer)',
      'Layer 4 (Transport Layer)',
      'Layer 7 (Application Layer)'
    ],
    correct: 1,
    exp: 'Routers operate at Layer 3 (Network Layer) because they route packets using logical IP addresses. Switches operate at Layer 2 using physical MAC addresses.'
  },
  {
    id: 7,
    cat: 'Networking Protocols',
    q: 'Which among the following Internet protocols uses Port 443 by default for secure, encrypted web communication?',
    options: [
      'HTTP',
      'HTTPS',
      'FTP',
      'SSH'
    ],
    correct: 1,
    exp: 'HTTPS (HyperText Transfer Protocol Secure) operates over Port 443 with TLS encryption. Unencrypted HTTP uses Port 80, FTP uses Port 21, and SSH uses Port 22.'
  },
  {
    id: 8,
    cat: 'Cyber Security',
    q: 'A type of malicious software that encrypts user files and demands payment in cryptocurrency in exchange for the decryption key is known as:',
    options: [
      'Trojan Horse',
      'Spyware',
      'Ransomware',
      'Rootkit'
    ],
    correct: 2,
    exp: 'Ransomware (such as WannaCry, Locky) infects computers, encrypts sensitive data with strong cryptography, and extorts victims for ransom.'
  },
  {
    id: 9,
    cat: 'Windows Shortcuts',
    q: 'Which key combination immediately opens the Windows Task Manager directly, without displaying the intermediate lock screen options?',
    options: [
      'Ctrl + Alt + Del',
      'Ctrl + Shift + Esc',
      'Windows Key + T',
      'Alt + F4'
    ],
    correct: 1,
    exp: 'Ctrl + Shift + Esc opens Task Manager directly. Ctrl + Alt + Del opens the Windows Security screen.'
  },
  {
    id: 10,
    cat: 'Computer Hardware',
    q: 'What is the full form of NVMe, a high-speed storage interface protocol designed for modern Solid State Drives (SSDs)?',
    options: [
      'Non-Volatile Memory Express',
      'Network Virtual Memory Engine',
      'Native Variable Magnetic Encryption',
      'New Vector Multitasking Expansion'
    ],
    correct: 0,
    exp: 'NVMe stands for Non-Volatile Memory Express, an open logical-device interface specification for accessing non-volatile storage media attached via a PCI Express (PCIe) bus.'
  },
  {
    id: 11,
    cat: 'MS Excel 365',
    q: 'Which Excel function combines text strings from multiple cells into one continuous text string without using the ampersand (&) operator?',
    options: [
      'CONCATENATE or CONCAT',
      'TEXTJOIN',
      'VLOOKUP',
      'Both 1 and 2'
    ],
    correct: 3,
    exp: 'Both CONCATENATE / CONCAT and TEXTJOIN are native Excel functions used to join text strings from different cells.'
  },
  {
    id: 12,
    cat: 'Networking',
    q: 'How many bits are used in an IPv6 (Internet Protocol Version 6) address, compared to 32 bits in an IPv4 address?',
    options: [
      '64 bits',
      '128 bits',
      '256 bits',
      '512 bits'
    ],
    correct: 1,
    exp: 'IPv6 uses 128-bit addresses represented as 8 hexadecimal groups separated by colons (e.g. 2001:0db8:85a3::8a2e:0370:7334).'
  },
  {
    id: 13,
    cat: 'Cyber Security',
    q: 'What is the term for a deceptive attempt to steal sensitive personal information such as usernames, passwords, and credit card details by impersonating a trustworthy entity in an email?',
    options: [
      'Phishing',
      'Spooling',
      'DDoS Attack',
      'Port Scanning'
    ],
    correct: 0,
    exp: 'Phishing is a social engineering attack where fraudulent emails or fake websites mimic authentic banks or government portals to trick users.'
  },
  {
    id: 14,
    cat: 'Computer Architecture',
    q: 'Which component of the CPU is responsible for carrying out arithmetic operations (addition, subtraction) and logical decisions (AND, OR, NOT)?',
    options: [
      'Control Unit (CU)',
      'Arithmetic Logic Unit (ALU)',
      'Bus Interface Unit (BIU)',
      'Clock Generator'
    ],
    correct: 1,
    exp: 'The Arithmetic Logic Unit (ALU) performs fundamental arithmetic calculations and logical comparisons. The Control Unit directs the operation of the processor.'
  },
  {
    id: 15,
    cat: 'Windows File Systems',
    q: 'What is the primary default file system used by modern versions of Windows 10 and Windows 11 on the main OS drive?',
    options: [
      'FAT32',
      'exFAT',
      'NTFS (New Technology File System)',
      'ext4'
    ],
    correct: 2,
    exp: 'NTFS (New Technology File System) is the default Windows file system, supporting file permissions, encryption (EFS), compression, and files larger than 4 GB.'
  },
  {
    id: 16,
    cat: 'MS PowerPoint',
    q: 'Which key shortcut starts the PowerPoint slide show directly from the currently active/selected slide rather than from the beginning?',
    options: [
      'F5',
      'Shift + F5',
      'Ctrl + F5',
      'Alt + F5'
    ],
    correct: 1,
    exp: 'Shift + F5 starts the presentation from the current slide. Pressing F5 alone starts from Slide 1.'
  },
  {
    id: 17,
    cat: 'Internet & Web',
    q: 'Which system is known as the "Phonebook of the Internet", translating human-friendly domain names like "thehindu.club" into numeric IP addresses?',
    options: [
      'Dynamic Host Configuration Protocol (DHCP)',
      'Domain Name System (DNS)',
      'Simple Mail Transfer Protocol (SMTP)',
      'Address Resolution Protocol (ARP)'
    ],
    correct: 1,
    exp: 'The Domain Name System (DNS) maps human-readable domain names to machine-readable IP addresses.'
  },
  {
    id: 18,
    cat: 'Computer Hardware',
    q: 'In modern personal computers, what is the firmware interface standard that has replaced the legacy 16-bit BIOS (Basic Input/Output System)?',
    options: [
      'UEFI (Unified Extensible Firmware Interface)',
      'CMOS',
      'SATA',
      'POST'
    ],
    correct: 0,
    exp: 'UEFI (Unified Extensible Firmware Interface) replaces legacy BIOS, offering faster boot times, support for drives larger than 2.2 TB (GPT), and Secure Boot security.'
  },
  {
    id: 19,
    cat: 'Computer Memory',
    q: 'Which among the following types of memory is Non-Volatile, meaning it retains its stored contents even when the electrical power is completely switched off?',
    options: [
      'SRAM (Static RAM)',
      'DRAM (Dynamic RAM)',
      'ROM (Read-Only Memory)',
      'L2 Cache Memory'
    ],
    correct: 2,
    exp: 'ROM (Read-Only Memory) and Flash memory are non-volatile. RAM (SRAM, DRAM) and CPU cache are volatile and lose data when powered down.'
  },
  {
    id: 20,
    cat: 'Cyber Security',
    q: 'A computer network security device or software that monitors and filters incoming and outgoing network traffic based on predefined security rules is called a:',
    options: [
      'Repeater',
      'Firewall',
      'Modem',
      'Network Interface Card (NIC)'
    ],
    correct: 1,
    exp: 'A Firewall establishes a barrier between a trusted internal network and untrusted external networks (such as the Internet) to block unauthorized packets.'
  }
];

let questions = [...QUESTION_BANK_SET1];
let currentIndex = 0;
let userAnswers = {}; // { qIndex: selectedOptionIndex }
let reviewStatus = {}; // { qIndex: true/false }
let timerSeconds = 15 * 60; // 15:00
let timerInterval = null;
let isSubmitted = false;

function initPalette() {
  const grid = document.getElementById('paletteGrid');
  grid.innerHTML = '';
  for (let i = 0; i < 20; i++) {
    const btn = document.createElement('button');
    btn.id = 'palBtn-' + i;
    btn.innerText = i + 1;
    btn.onclick = () => jumpToQuestion(i);
    btn.className = 'w-8 h-8 rounded-lg font-mono font-bold text-xs flex items-center justify-center transition border border-slate-200 dark:border-night-border bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300';
    grid.appendChild(btn);
  }
  updatePaletteUI();
}

function renderQuestion() {
  const q = questions[currentIndex];
  document.getElementById('qNumberDisplay').innerText = 'Question No. ' + (currentIndex + 1) + ' of 20';
  document.getElementById('qCategoryDisplay').innerText = 'Category: ' + q.cat;
  document.getElementById('qText').innerText = q.q;

  const optCont = document.getElementById('optionsContainer');
  optCont.innerHTML = '';

  q.options.forEach((optText, optIdx) => {
    const isChecked = userAnswers[currentIndex] === optIdx;
    const label = document.createElement('label');
    label.className = 'flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition ' +
      (isChecked 
        ? 'border-ashoka-700 dark:border-sky-500 bg-ashoka-50/50 dark:bg-sky-950/30' 
        : 'border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-850');

    label.innerHTML = `
      <input type="radio" name="optRadio" value="${optIdx}" ${isChecked ? 'checked' : ''} onchange="selectOption(${optIdx})" class="w-4 h-4 text-ashoka-800 accent-ashoka-800">
      <span class="font-mono text-xs font-bold text-slate-500">(${String.fromCharCode(65 + optIdx)})</span>
      <span class="text-xs sm:text-sm text-slate-800 dark:text-slate-200 font-medium">${optText}</span>
    `;
    optCont.appendChild(label);
  });

  // Toggle prev/next button text
  document.getElementById('btnPrev').disabled = currentIndex === 0;
  document.getElementById('btnNext').innerText = currentIndex === 19 ? 'Save & Review →' : 'Save & Next →';

  updatePaletteUI();
}

function selectOption(optIdx) {
  userAnswers[currentIndex] = optIdx;
  updatePaletteUI();
}

function clearCurrentResponse() {
  delete userAnswers[currentIndex];
  renderQuestion();
}

function markForReviewAndNext() {
  reviewStatus[currentIndex] = true;
  if (currentIndex < 19) {
    currentIndex++;
  }
  renderQuestion();
}

function saveAndNext() {
  reviewStatus[currentIndex] = false;
  if (currentIndex < 19) {
    currentIndex++;
    renderQuestion();
  } else {
    jumpToQuestion(19);
  }
}

function prevQuestion() {
  if (currentIndex > 0) {
    currentIndex--;
    renderQuestion();
  }
}

function jumpToQuestion(idx) {
  currentIndex = idx;
  renderQuestion();
}

function updatePaletteUI() {
  let answered = 0;
  let notAnswered = 0;
  let reviewed = 0;
  let notVisited = 0;

  for (let i = 0; i < 20; i++) {
    const btn = document.getElementById('palBtn-' + i);
    if (!btn) continue;

    const hasAnswer = userAnswers.hasOwnProperty(i);
    const isReview = reviewStatus[i] === true;
    const isCurrent = i === currentIndex;

    btn.className = 'w-8 h-8 rounded-lg font-mono font-bold text-xs flex items-center justify-center transition border ';

    if (isCurrent) {
      btn.classList.add('ring-2', 'ring-amber-400', 'scale-105');
    }

    if (isReview) {
      btn.classList.add('bg-purple-600', 'text-white', 'border-purple-700');
      reviewed++;
    } else if (hasAnswer) {
      btn.classList.add('bg-emerald-500', 'text-white', 'border-emerald-600');
      answered++;
    } else if (i <= currentIndex) {
      btn.classList.add('bg-rose-500', 'text-white', 'border-rose-600');
      notAnswered++;
    } else {
      btn.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-600', 'dark:text-slate-300', 'border-slate-200', 'dark:border-night-border');
      notVisited++;
    }
  }

  document.getElementById('statAnsweredCount').innerText = answered;
  document.getElementById('statNotAnsweredCount').innerText = notAnswered;
  document.getElementById('statReviewCount').innerText = reviewed;
  document.getElementById('statNotVisitedCount').innerText = notVisited;
}

function startTimer() {
  if (timerInterval) clearInterval(timerInterval);
  timerSeconds = 15 * 60;

  timerInterval = setInterval(() => {
    if (timerSeconds <= 0) {
      clearInterval(timerInterval);
      submitExam();
      return;
    }
    timerSeconds--;
    const mins = Math.floor(timerSeconds / 60);
    const secs = timerSeconds % 60;
    const timeStr = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
    const timerEl = document.getElementById('examTimer');
    if (timerEl) {
      timerEl.innerText = timeStr;
      if (timerSeconds <= 120) {
        timerEl.classList.add('text-rose-400', 'animate-pulse');
      }
    }
  }, 1000);
}

function submitExam() {
  if (isSubmitted) return;
  if (!confirm('Are you sure you want to submit your SSC Computer Knowledge Test now?')) return;

  clearInterval(timerInterval);
  isSubmitted = true;

  let correctCount = 0;
  let wrongCount = 0;
  let skippedCount = 0;

  for (let i = 0; i < 20; i++) {
    if (!userAnswers.hasOwnProperty(i)) {
      skippedCount++;
    } else if (userAnswers[i] === questions[i].correct) {
      correctCount++;
    } else {
      wrongCount++;
    }
  }

  const rawMarks = (correctCount * 3.0) - (wrongCount * 1.0);
  const totalMarks = Math.max(0, rawMarks);
  const accuracy = (correctCount + wrongCount > 0) ? ((correctCount / (correctCount + wrongCount)) * 100).toFixed(1) : '0.0';

  // Update UI Elements
  document.getElementById('resTotalMarks').innerText = totalMarks.toFixed(1) + ' / 60';
  document.getElementById('resCorrectCount').innerText = correctCount + ' (+' + (correctCount * 3) + ' M)';
  document.getElementById('resWrongCount').innerText = wrongCount + ' (-' + wrongCount + ' M)';
  document.getElementById('resSkippedCount').innerText = skippedCount;
  document.getElementById('resAccuracy').innerText = accuracy + '%';

  // Qualifying Evaluation
  const verdCard = document.getElementById('resVerdictCard');
  const verdTitle = document.getElementById('resQualVerdict');
  const verdSub = document.getElementById('resQualSubtext');

  if (totalMarks >= 27) {
    verdTitle.innerText = 'QUALIFIED (CPT POSTS)';
    verdTitle.className = 'text-xl font-extrabold font-mono mt-1 text-emerald-700 dark:text-emerald-400';
    verdSub.innerText = 'Eligible for ASO, Central Excise & All Gazetted Posts';
    verdCard.className = 'bg-white dark:bg-night-900 p-5 rounded-2xl border-2 border-emerald-500 shadow-sm text-center';
  } else if (totalMarks >= 18) {
    verdTitle.innerText = 'QUALIFIED (NON-CPT)';
    verdTitle.className = 'text-xl font-extrabold font-mono mt-1 text-emerald-600 dark:text-emerald-400';
    verdSub.innerText = 'Cleared UR Minimum Standard (18M). Aim for 27+ for ASO';
    verdCard.className = 'bg-white dark:bg-night-900 p-5 rounded-2xl border-2 border-amber-500 shadow-sm text-center';
  } else {
    verdTitle.innerText = 'NOT QUALIFIED ⚠️';
    verdTitle.className = 'text-xl font-extrabold font-mono mt-1 text-rose-600 dark:text-rose-400';
    verdSub.innerText = 'Below UR 18M Cutoff. Disqualified from final merit list';
    verdCard.className = 'bg-white dark:bg-night-900 p-5 rounded-2xl border-2 border-rose-500 shadow-sm text-center';
  }

  // Populate Solutions Review
  const solCont = document.getElementById('solutionReviewContainer');
  solCont.innerHTML = '';

  questions.forEach((q, idx) => {
    const userChoice = userAnswers[idx];
    const isCorrect = userChoice === q.correct;
    const isSkipped = userChoice === undefined;

    const row = document.createElement('div');
    row.className = 'pt-3 space-y-2';

    let statusBadge = '';
    if (isCorrect) {
      statusBadge = '<span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300 font-mono font-bold">+3 M Correct</span>';
    } else if (isSkipped) {
      statusBadge = '<span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 dark:bg-night-800 dark:text-slate-300 font-mono">0 M Skipped</span>';
    } else {
      statusBadge = '<span class="px-2 py-0.5 rounded bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300 font-mono font-bold">-1 M Incorrect</span>';
    }

    row.innerHTML = `
      <div class="flex items-center justify-between">
        <span class="font-bold text-slate-800 dark:text-white font-mono">Q${idx + 1}. [${q.cat}]</span>
        ${statusBadge}
      </div>
      <p class="text-slate-700 dark:text-slate-300">${q.q}</p>
      <div class="text-[11px] font-mono space-y-1">
        <div class="text-emerald-700 dark:text-emerald-400 font-bold">✓ Correct Answer: (${String.fromCharCode(65 + q.correct)}) ${q.options[q.correct]}</div>
        ${!isCorrect && !isSkipped ? `<div class="text-rose-600 dark:text-rose-400">✗ Your Choice: (${String.fromCharCode(65 + userChoice)}) ${q.options[userChoice]}</div>` : ''}
      </div>
      <div class="p-2.5 rounded-lg bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border text-[11px] text-slate-600 dark:text-slate-400">
        <strong>💡 Official Explanation:</strong> ${q.exp}
      </div>
    `;
    solCont.appendChild(row);
  });

  // Reveal Result Sheet and scroll to it
  const resSheet = document.getElementById('cptResultSheet');
  resSheet.classList.remove('hidden');
  resSheet.scrollIntoView({ behavior: 'smooth' });
}

function retakeExam() {
  userAnswers = {};
  reviewStatus = {};
  currentIndex = 0;
  isSubmitted = false;
  document.getElementById('cptResultSheet').classList.add('hidden');
  initPalette();
  renderQuestion();
  startTimer();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function switchCptView(view) {
  const examView = document.getElementById('cptExamView');
  const revView = document.getElementById('cptRevisionView');
  const btnExam = document.getElementById('btnViewExam');
  const btnRev = document.getElementById('btnViewRevision');

  if (view === 'exam') {
    examView.classList.remove('hidden');
    revView.classList.add('hidden');
    btnExam.className = 'px-4 py-2 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white font-bold text-xs font-mono transition shadow-sm flex items-center gap-1.5';
    btnRev.className = 'px-4 py-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 font-bold text-xs font-mono transition flex items-center gap-1.5';
  } else {
    examView.classList.add('hidden');
    revView.classList.remove('hidden');
    btnRev.className = 'px-4 py-2 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white font-bold text-xs font-mono transition shadow-sm flex items-center gap-1.5';
    btnExam.className = 'px-4 py-2 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 font-bold text-xs font-mono transition flex items-center gap-1.5';
  }
}

function showChapter(chapKey) {
  document.querySelectorAll('.chap-tab').forEach(b => {
    b.classList.remove('active', 'bg-ashoka-800', 'text-white');
    b.classList.add('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
  });
  const act = document.getElementById('chapBtn-' + chapKey);
  if (act) {
    act.classList.add('active', 'bg-ashoka-800', 'text-white');
    act.classList.remove('bg-slate-100', 'dark:bg-night-800', 'text-slate-700', 'dark:text-slate-300');
  }

  document.querySelectorAll('.chap-panel').forEach(p => p.classList.add('hidden'));
  const pnl = document.getElementById('chapContent-' + chapKey);
  if (pnl) pnl.classList.remove('hidden');
}

function loadTestSet() {
  retakeExam();
}

// Initial bootstrap
document.addEventListener('DOMContentLoaded', () => {
  initPalette();
  renderQuestion();
  startTimer();
});
</script>

<?php get_footer(); ?>
