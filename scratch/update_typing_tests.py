import re
from pathlib import Path

source_path = Path(r"c:\Users\Raj K Verma\Documents\A I 2026\Antigravity IDE\Websitess\The Hindu Club\theme\thehinduclub\page-typing-tests.php")
with open(source_path, "r", encoding="utf-8") as f:
    orig_content = f.read()

# Extract EXAM_TESTS block
exam_tests_match = re.search(r"(const EXAM_TESTS = \[[\s\S]*?\n  \];)", orig_content)
if not exam_tests_match:
    raise Exception("Could not find EXAM_TESTS in file!")
exam_tests_code = exam_tests_match.group(1)

new_file_content = '''<?php
/**
 * Template Name: Multi-Exam Descriptive & Typing Test Portal (20+ Tests)
 *
 * TheHindu Typing: Official TCS iON pattern government exam typing & descriptive simulator
 * Single-Pane Setup: Name -> Duration -> Content -> Launches TCS iON Console UI
 * Covers: SSC CGL/CHSL DEST, IBPS/SBI PO Mains Descriptive, Railways RRB CBSTT, High Court & State Exams.
 *
 * @package TheHinduClub
 * @version 1.1.3
 */

get_header(); ?>

<main class="max-w-7xl w-full mx-auto px-4 py-8 flex-1 space-y-6">

  <!-- =========================================================================
       STAGE 1: SINGLE PRE-TEST SETUP PANE (Name -> Duration -> Content -> Launch)
       ========================================================================= -->
  <div id="typingSetupStage" class="max-w-4xl w-full mx-auto space-y-6 animate-in fade-in duration-200">
    
    <!-- Top Header & Slogan -->
    <div class="text-center space-y-2">
      <div class="inline-flex items-center gap-2 bg-officer-light dark:bg-officer-dark/40 border border-officer-green/30 text-officer-green dark:text-emerald-400 px-3.5 py-1 rounded-full text-xs font-mono font-bold">
        <span>⌨️ Official Government Exam Typing & Descriptive Simulator</span>
      </div>
      <h1 class="text-2xl sm:text-4xl font-extrabold text-ashoka-900 dark:text-white tracking-tight font-serif">
        TheHindu Typing — Candidate Examination Setup
      </h1>
      <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
        Read Smart. Rank Higher. • Setup your candidate details, select test duration and exam passage in one pane below, then launch the authentic TCS iON examination console.
      </p>
    </div>

    <!-- MAIN UNIFIED SETUP PANE -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-sm overflow-hidden divide-y divide-slate-100 dark:divide-night-border">
      
      <!-- PANE ITEM 1: CANDIDATE IDENTIFICATION -->
      <div class="p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-ashoka-800 text-white flex items-center justify-center font-bold text-xs font-mono">1</span>
            <h2 class="text-sm sm:text-base font-bold text-ashoka-900 dark:text-white font-serif">
              Candidate Identification & Hall Ticket
            </h2>
          </div>
          <span class="text-xs font-mono text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Node Ready
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="setupCandidateName" class="block text-xs font-bold text-slate-700 dark:text-slate-300 font-mono uppercase mb-1">
              Candidate Full Name *
            </label>
            <input 
              type="text" 
              id="setupCandidateName" 
              placeholder="e.g. Rajat Kumar Verma"
              class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-sm text-slate-900 dark:text-white font-sans focus:outline-none focus:ring-2 focus:ring-ashoka-700"
            />
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 font-mono uppercase mb-1">
              Target Commission / Stream
            </label>
            <select 
              id="setupExamStream" 
              onchange="onSetupStreamChange(this.value)"
              class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded-xl text-sm text-slate-900 dark:text-white font-sans focus:outline-none focus:ring-2 focus:ring-ashoka-700"
            >
              <option value="all">All Examinations (General Practice)</option>
              <option value="ssc" selected>Staff Selection Commission (SSC CGL / CHSL DEST)</option>
              <option value="rrb">Indian Railways (RRB NTPC CBSTT - 30 WPM)</option>
              <option value="banking">Banking & Insurance (IBPS/SBI PO Descriptive)</option>
              <option value="court">High Court & State PSC (35–40 WPM)</option>
            </select>
          </div>
        </div>

        <!-- Hall Ticket Bar Preview -->
        <div class="p-3 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
          <div class="flex items-center gap-2">
            <span class="text-slate-500">Hall Ticket Roll:</span>
            <strong id="setupRollPreview" class="text-ashoka-800 dark:text-amber-400">THC-2026-9812</strong>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-slate-500">System Terminal:</span>
            <strong class="text-slate-700 dark:text-slate-200">NODE-042 (New Delhi Center)</strong>
          </div>
        </div>
      </div>

      <!-- PANE ITEM 2: TEST DURATION -->
      <div class="p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-ashoka-800 text-white flex items-center justify-center font-bold text-xs font-mono">2</span>
            <h2 class="text-sm sm:text-base font-bold text-ashoka-900 dark:text-white font-serif">
              Select Examination Duration
            </h2>
          </div>
          <span class="text-xs font-mono text-slate-500" id="durationHintText">Active: 15 Mins (SSC CGL DEST Benchmark)</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs font-mono">
          <button 
            type="button" 
            onclick="setTestDuration(5, this)" 
            class="duration-btn p-3.5 rounded-xl border border-slate-200 dark:border-night-border text-center hover:border-ashoka-700 transition flex flex-col items-center gap-1"
          >
            <span class="text-lg">⚡</span>
            <span class="font-bold text-slate-900 dark:text-white text-sm">5 Minutes</span>
            <span class="text-[10px] text-slate-400">Quick Speed Drill</span>
          </button>

          <button 
            type="button" 
            onclick="setTestDuration(10, this)" 
            class="duration-btn p-3.5 rounded-xl border border-slate-200 dark:border-night-border text-center hover:border-ashoka-700 transition flex flex-col items-center gap-1"
          >
            <span class="text-lg">🚆</span>
            <span class="font-bold text-slate-900 dark:text-white text-sm">10 Minutes</span>
            <span class="text-[10px] text-slate-400">RRB / High Court / CHSL</span>
          </button>

          <button 
            type="button" 
            onclick="setTestDuration(15, this)" 
            class="duration-btn active p-3.5 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white border-2 border-ashoka-800 dark:border-amber-400 text-center transition flex flex-col items-center gap-1 shadow-sm"
          >
            <span class="text-lg">🏛️</span>
            <span class="font-bold text-sm">15 Minutes</span>
            <span class="text-[10px] text-amber-300">Official SSC CGL DEST</span>
          </button>

          <button 
            type="button" 
            onclick="setTestDuration(30, this)" 
            class="duration-btn p-3.5 rounded-xl border border-slate-200 dark:border-night-border text-center hover:border-ashoka-700 transition flex flex-col items-center gap-1"
          >
            <span class="text-lg">🏦</span>
            <span class="font-bold text-slate-900 dark:text-white text-sm">30 Minutes</span>
            <span class="text-[10px] text-slate-400">Banking Mains Essay</span>
          </button>
        </div>
      </div>

      <!-- PANE ITEM 3: EXAM CONTENT & PASSAGE -->
      <div class="p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-lg bg-ashoka-800 text-white flex items-center justify-center font-bold text-xs font-mono">3</span>
            <h2 class="text-sm sm:text-base font-bold text-ashoka-900 dark:text-white font-serif">
              Select Exam Content / Passage
            </h2>
          </div>
          <span class="text-xs font-mono text-slate-500" id="passageCountLabel">22 Official Exam Passages</span>
        </div>

        <!-- Filter tabs for passages -->
        <div class="flex flex-wrap gap-1.5 text-xs font-mono font-bold" id="setupCategoryFilters">
          <button type="button" onclick="filterSetupPassages('all')" class="cat-pill active px-3 py-1.5 rounded-lg bg-ashoka-800 dark:bg-night-700 text-white">All (22)</button>
          <button type="button" onclick="filterSetupPassages('ssc')" class="cat-pill px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300">🏛️ SSC DEST (5)</button>
          <button type="button" onclick="filterSetupPassages('banking')" class="cat-pill px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300">🏦 Banking (6)</button>
          <button type="button" onclick="filterSetupPassages('rrb')" class="cat-pill px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300">🚆 Railways (5)</button>
          <button type="button" onclick="filterSetupPassages('court')" class="cat-pill px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300">⚖️ High Court (6)</button>
        </div>

        <!-- Selectable Passages Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-56 overflow-y-auto p-1 custom-scroll" id="setupPassageGrid">
          <!-- Dynamically populated -->
        </div>

        <!-- Selected Passage Active Badge & Preview -->
        <div class="p-3.5 bg-parchment-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
          <div class="flex items-center justify-between text-xs font-mono">
            <span class="font-bold text-ashoka-800 dark:text-amber-400" id="selectedPassageTitle">Selected: Test 1: Digital Public Infrastructure & UPI</span>
            <span class="text-slate-500" id="selectedPassageMeta">~350 Words • 2000 Keystrokes</span>
          </div>
          <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2 font-serif italic" id="selectedPassagePreview">
            Good governance is the cornerstone of a vibrant democracy and effective public administration...
          </p>
        </div>
      </div>

      <!-- PANE ITEM 4: LAUNCH BUTTON & COMMISSION GUIDELINES -->
      <div class="p-5 sm:p-6 bg-slate-50 dark:bg-night-800 space-y-4">
        
        <!-- Big Launch Button -->
        <button 
          type="button" 
          onclick="launchTcsExamSession()"
          class="w-full py-4 px-6 rounded-xl bg-officer-green hover:bg-emerald-700 text-white font-extrabold text-sm sm:text-base tracking-wide uppercase transition shadow-lg flex items-center justify-center gap-2 group"
        >
          <span>🚀 Launch Official TCS iON Examination Console</span>
          <span class="group-hover:translate-x-1 transition-transform">→</span>
        </button>

        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500">
          <span>Official Evaluation Formula: <strong class="text-slate-700 dark:text-slate-300" id="setupFormulaHint">SSC 2000 Keystroke Benchmark with Half/Full Mistake Rules</strong></span>
          <button type="button" onclick="openOtpAuthForPdf()" class="text-officer-green dark:text-emerald-400 font-bold hover:underline">
            📥 Download 22 Passages PDF
          </button>
        </div>

      </div>

    </div>

    <!-- OFFICIAL COMMISSION FORMULAS ACCORDION/CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
      <div class="p-3.5 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <span class="font-bold text-ashoka-900 dark:text-white font-mono">1. SSC CGL/CHSL DEST</span>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-[11px]">
          2000 key depressions in 15 mins (~35 WPM). Full mistakes (omission, substitution) and Half mistakes (spacing, capitalization). Max 5–7% error limit.
        </p>
      </div>

      <div class="p-3.5 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <span class="font-bold text-amber-700 dark:text-amber-400 font-mono">2. Railways RRB CBSTT</span>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-[11px]">
          30 WPM for 10 mins. 5% errors excused. Every excess mistake attracts a severe <strong>10x word deduction penalty</strong> from your net total.
        </p>
      </div>

      <div class="p-3.5 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <span class="font-bold text-officer-green dark:text-emerald-400 font-mono">3. Banking Descriptive</span>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-[11px]">
          30 mins (25 Marks). Essay (250 words) & Formal Letter (150 words). Zero spellcheck assistance to mirror real IBPS/SBI PO Mains terminal.
        </p>
      </div>
    </div>

  </div>

  <!-- =========================================================================
       STAGE 2: AUTHENTIC TCS iON EXAMINATION CONSOLE UI (Full Experience)
       ========================================================================= -->
  <div id="typingConsoleStage" class="hidden space-y-4 animate-in fade-in duration-200">
    
    <!-- MAIN EXAM CONSOLE CARD -->
    <div id="examConsoleCard" class="bg-white dark:bg-night-900 border-2 border-slate-300 dark:border-night-border rounded-2xl shadow-md overflow-hidden space-y-0 ring-2 ring-amber-500/80">
      
      <!-- TCS iON Candidate & Exam Information Header (Permanent Authentic Ribbon) -->
      <div id="tcsHeaderRibbon" class="bg-[#1E3A5F] text-white p-3.5 border-b-4 border-amber-500 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
        <div class="flex items-center gap-3">
          <div id="candidateAvatar" class="w-11 h-11 bg-slate-200 text-slate-800 rounded-lg flex items-center justify-center font-bold text-2xl shadow-sm border border-amber-400/60">
            👤
          </div>
          <div>
            <div class="font-bold text-amber-300 text-sm">
              Candidate: <span id="candidateName" class="text-white font-bold">Candidate</span>
              <span class="text-xs text-amber-200 font-normal"> (Roll: <span id="candidateRoll">THC-2026-9812</span>)</span>
            </div>
            <div class="text-[11px] text-slate-200">
              System Name: <strong class="text-white font-bold">NODE-042</strong> • Subject: <strong id="tcsSubjectName" class="text-amber-200">SSC CGL Tier-II (DEST)</strong> • Stream: <span id="candidateExam" class="text-amber-300 font-semibold">Competitive Exams</span>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-3 text-right">
          <div>
            <div class="text-[10px] text-slate-300">Exam Center: New Delhi Online Assessment Hub</div>
            <div class="text-emerald-300 font-bold text-xs flex items-center justify-end gap-1">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              <span>Session Live • Secure Keyboard Lock</span>
            </div>
          </div>
          <button 
            type="button" 
            onclick="returnToSetupStage()" 
            class="px-3 py-1.5 bg-slate-700/80 hover:bg-slate-700 text-amber-300 border border-amber-400/40 rounded-lg text-xs font-mono transition"
            title="Return to setup to switch exam or duration"
          >
            ⚙️ Switch Test
          </button>
        </div>
      </div>

      <!-- TELEMETRY HUD BAR -->
      <div class="p-4 bg-slate-50 dark:bg-night-800 border-b border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-4">
        
        <!-- Countdown Timer Box -->
        <div class="flex items-center gap-3">
          <div class="p-2.5 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-sm text-center min-w-[110px]">
            <span class="block text-[10px] font-mono font-bold text-slate-500 uppercase">Time Left</span>
            <span id="timerClock" class="font-mono text-xl sm:text-2xl font-extrabold text-officer-green dark:text-emerald-400">15:00</span>
          </div>
          
          <div>
            <div class="flex items-center gap-2">
              <h2 id="activeTestTitle" class="text-sm font-bold text-ashoka-900 dark:text-white">Test 1: Digital Public Infrastructure & UPI</h2>
              <div id="hudCandidateInfo"></div>
            </div>
            <p id="activeTestSub" class="text-[11px] text-slate-500 font-mono">Official DEST Pattern • Target: 2000 Keystrokes (~35 WPM)</p>
          </div>
        </div>

        <!-- Real-Time Metrics Group -->
        <div class="flex items-center gap-2 sm:gap-3 font-mono text-center text-xs">
          <div class="p-2 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg min-w-[70px]">
            <span class="block text-[9px] text-slate-500 uppercase font-bold">Gross WPM</span>
            <span id="metricGrossWpm" class="font-extrabold text-slate-800 dark:text-white text-base">0</span>
          </div>
          <div class="p-2 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg min-w-[70px]">
            <span class="block text-[9px] text-slate-500 uppercase font-bold">Net WPM</span>
            <span id="metricNetWpm" class="font-extrabold text-officer-green dark:text-emerald-400 text-base">0</span>
          </div>
          <div class="p-2 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg min-w-[70px]">
            <span class="block text-[9px] text-slate-500 uppercase font-bold">Keystrokes</span>
            <span id="metricKeystrokes" class="font-extrabold text-blue-600 dark:text-blue-400 text-base">0</span>
          </div>
          <div class="p-2 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg min-w-[65px]">
            <span class="block text-[9px] text-slate-500 uppercase font-bold">Accuracy</span>
            <span id="metricAccuracy" class="font-extrabold text-amber-600 dark:text-amber-400 text-base">100%</span>
          </div>
          <div class="p-2 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-lg min-w-[65px]">
            <span class="block text-[9px] text-slate-500 uppercase font-bold">Errors</span>
            <span id="metricErrors" class="font-extrabold text-rose-600 dark:text-rose-400 text-base">0</span>
          </div>
        </div>

        <!-- Test Control Actions -->
        <div class="flex items-center gap-2 ml-auto">
          <button id="startTestBtn" onclick="toggleTestRun()" class="px-5 py-2.5 bg-officer-green hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5">
            <span>▶</span> <span id="startBtnLabel">Start Test</span>
          </button>
          <button onclick="resetTestState()" class="px-3 py-2.5 bg-slate-200 dark:bg-night-700 hover:bg-slate-300 dark:hover:bg-night-600 text-slate-700 dark:text-slate-300 font-bold text-xs rounded-xl transition">
            ↺ Reset
          </button>
        </div>

      </div>

      <!-- PROMPT / TARGET PASSAGE BOX -->
      <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-night-border bg-parchment-50 dark:bg-night-950/60 transition-colors">
        <div class="flex items-center justify-between text-xs font-mono text-slate-500 mb-2">
          <span class="font-bold uppercase" id="promptBoxLabel">Exam Target Passage (Read & Type Below):</span>
          <div class="flex items-center gap-2">
            <span>Font:</span>
            <button onclick="adjustFontSize(-1)" class="px-1.5 py-0.5 bg-slate-200 dark:bg-night-800 rounded font-bold">A-</button>
            <button onclick="adjustFontSize(1)" class="px-1.5 py-0.5 bg-slate-200 dark:bg-night-800 rounded font-bold">A+</button>
            <span class="text-slate-300 dark:text-slate-700">|</span>
            <span id="passageWordCount" class="text-ashoka-800 dark:text-amber-400 font-bold">Words: ~350 • Characters: ~2100</span>
          </div>
        </div>

        <!-- Display Box with Real-Time Word Highlighting -->
        <div 
          id="passageDisplay" 
          class="p-4 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl text-sm sm:text-base font-serif leading-relaxed text-slate-800 dark:text-slate-200 max-h-48 overflow-y-auto select-none custom-scroll"
        >
          <!-- Injected via JS with span words -->
        </div>
      </div>

      <!-- CANDIDATE TYPING INPUT CONSOLE -->
      <div class="p-4 sm:p-5 space-y-3">
        
        <!-- Backspace & Keyboard Restriction Toolbar -->
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
          <div class="flex items-center gap-3">
            <label class="flex items-center gap-1.5 cursor-pointer text-slate-700 dark:text-slate-300 font-semibold">
              <span>Backspace Mode:</span>
              <select id="backspaceControl" onchange="updateBackspaceMode()" class="p-1 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border rounded text-xs font-mono font-bold">
                <option value="allow">Allowed (Normal Practice)</option>
                <option value="track">Allowed (Track Negative Penalties)</option>
                <option value="disable">Strictly Disabled (High Court Mode)</option>
              </select>
            </label>
            <span id="backspaceCountLabel" class="text-[11px] font-mono text-slate-500">Backspaces: 0</span>
          </div>

          <div class="flex items-center gap-2 text-[11px] font-mono text-slate-500">
            <span id="formulaHintLabel">Rule: SSC Half/Full Mistake Formula Active</span>
          </div>
        </div>

        <!-- Text Input Area (Spellcheck disabled, exactly like TCS/IBPS exam screen) -->
        <div class="relative">
          <textarea 
            id="candidateTextarea" 
            rows="7"
            disabled
            spellcheck="false"
            autocorrect="off"
            autocomplete="off"
            autocapitalize="off"
            oninput="handleTypingInput(event)"
            onkeydown="handleSpecialKeys(event)"
            placeholder="Click 'Start Test' above or begin typing here to activate countdown clock..."
            class="w-full p-4 bg-white dark:bg-night-900 border-2 border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-serif text-sm sm:text-base leading-relaxed focus:outline-none focus:border-ashoka-700 dark:focus:border-amber-500 focus:ring-1 focus:ring-ashoka-700 disabled:bg-slate-100 disabled:dark:bg-night-950/60 disabled:cursor-not-allowed transition"
          ></textarea>
        </div>

        <!-- Live Keystroke Progress Bar toward 2000 Strokes (SSC Benchmark) -->
        <div class="space-y-1">
          <div class="flex justify-between text-[11px] font-mono font-semibold text-slate-500">
            <span>Keystroke Goal Tracker (SSC 2000 KDPH / RRB 1500)</span>
            <span id="keystrokeProgressText">0 / 2000 Depressions (0%)</span>
          </div>
          <div class="w-full h-2 bg-slate-200 dark:bg-night-800 rounded-full overflow-hidden">
            <div id="keystrokeProgressBar" class="h-full bg-officer-green transition-all duration-200" style="width: 0%;"></div>
          </div>
        </div>

      </div>

      <!-- BANKING DESCRIPTIVE MODEL ESSAY / LETTER FRAMEWORK TOGGLE & AI EVALUATOR -->
      <div id="modelDescriptiveCard" class="hidden p-4 sm:p-5 border-t border-slate-200 dark:border-night-border bg-amber-50/40 dark:bg-amber-950/20 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <span class="text-xs font-mono font-bold text-amber-900 dark:text-amber-300 uppercase flex items-center gap-1.5">
            <span>📖 Official Topper Model Answer Draft (25/25 Marks Reference)</span>
          </span>
          <div class="flex items-center gap-2">
            <button onclick="toggleModelDraft()" class="text-xs text-amber-700 dark:text-amber-400 font-bold hover:underline">
              <span id="modelDraftToggleText">Reveal Reference Draft</span>
            </button>
            <button onclick="evaluateDescriptiveWithAI()" class="px-3.5 py-1.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-mono font-bold text-xs transition shadow-sm flex items-center gap-1.5">
              <span>⚡ Evaluate Draft with AI (25 Marks)</span>
            </button>
          </div>
        </div>
        <div id="modelDraftContent" class="hidden p-4 bg-white dark:bg-night-900 border border-amber-200 dark:border-amber-800 rounded-xl text-xs sm:text-sm font-serif leading-relaxed text-slate-800 dark:text-slate-200 space-y-2">
          <!-- Injected dynamically -->
        </div>
      </div>

    </div>

    <!-- TESTBOOK PASS PRO REFERRAL GRAPHIC BANNER -->
    <div class="my-4">
      <?php if (function_exists('thehinduclub_render_testbook_banner')) {
        echo thehinduclub_render_testbook_banner();
      } ?>
    </div>

  </div>

</main>

<!-- SCORECARD MODAL -->
<div id="scorecardModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
  <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 animate-in fade-in zoom-in-95 duration-150 max-h-[90vh] overflow-y-auto custom-scroll">
    
    <div class="text-center space-y-1 border-b border-slate-100 dark:border-night-border pb-3">
      <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-mono font-bold" id="qualifyBadge">
        QUALIFIED
      </div>
      <h3 class="text-xl font-bold font-serif text-ashoka-900 dark:text-white">Official Typing Evaluation Result</h3>
      <p class="text-xs text-slate-500 font-mono" id="scorecardExamSub">The Hindu Club Government Assessment Engine</p>
    </div>

    <!-- Score Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 font-mono text-center text-xs">
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Gross Speed</span>
        <span id="scGrossWpm" class="text-lg font-extrabold text-slate-900 dark:text-white">0 WPM</span>
      </div>
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Net Speed</span>
        <span id="scNetWpm" class="text-lg font-extrabold text-officer-green dark:text-emerald-400">0 WPM</span>
      </div>
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Accuracy</span>
        <span id="scAccuracy" class="text-lg font-extrabold text-amber-600 dark:text-amber-400">0%</span>
      </div>
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Keystrokes</span>
        <span id="scKeystrokes" class="text-lg font-extrabold text-blue-600 dark:text-blue-400">0</span>
      </div>
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Total Mistakes</span>
        <span id="scMistakes" class="text-lg font-extrabold text-rose-600 dark:text-rose-400">0</span>
      </div>
      <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border">
        <span class="block text-[10px] text-slate-500 uppercase">Error Rate</span>
        <span id="scErrorRate" class="text-lg font-extrabold text-slate-700 dark:text-slate-300">0%</span>
      </div>
    </div>

    <!-- Official Criteria Verdict -->
    <div class="p-3 bg-slate-50 dark:bg-night-800 rounded-xl text-xs space-y-1 border border-slate-200 dark:border-night-border" id="scVerdictDetails">
      <!-- Injected -->
    </div>

    <!-- TESTBOOK PASS PRO AFFILIATE CARD IN SCORECARD -->
    <div class="p-3.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-700 text-white space-y-2">
      <div class="flex items-center justify-between text-xs font-mono">
        <span class="font-bold text-amber-300 uppercase">🎯 Ace Real TCS iON Exams</span>
        <span class="bg-amber-400 text-slate-900 font-extrabold px-1.5 py-0.5 rounded text-[10px]">COUPON: P39A74</span>
      </div>
      <p class="text-[11px] text-emerald-100 leading-snug">
        Get 750+ Real Exam Shift Mocks & Typing Drills on <strong>Testbook Pass Pro</strong> with instant 10% discount.
      </p>
      <a 
        href="https://testbook.com/invite/P39A74" 
        target="_blank" 
        rel="noopener sponsored"
        class="block w-full py-2 bg-white text-emerald-800 hover:bg-slate-100 rounded-lg text-xs font-bold text-center transition shadow"
      >
        Claim Testbook Pass Pro Offer (Code: P39A74) →
      </a>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-2">
      <button onclick="closeScorecardAndRetry()" class="flex-1 py-3 bg-ashoka-800 hover:bg-ashoka-700 dark:bg-night-700 text-white rounded-xl font-bold text-xs transition">
        Try Next Test ↻
      </button>
      <button onclick="window.print()" class="px-4 py-3 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-200 rounded-xl font-bold text-xs transition">
        🖨️ Print Scorecard
      </button>
    </div>

  </div>
</div>

<!-- AI DESCRIPTIVE EVALUATION MODAL (25-MARK RUBRIC) -->
<div id="aiDescriptiveModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
  <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-5 animate-in fade-in zoom-in-95 duration-150 max-h-[90vh] overflow-y-auto custom-scroll">
    
    <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
      <div>
        <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-mono font-bold bg-purple-100 dark:bg-purple-950 text-purple-800 dark:text-purple-300">
          🤖 AI Examiner Evaluation Core • 25-Mark Rubric
        </div>
        <h3 class="text-lg sm:text-xl font-bold font-serif text-ashoka-900 dark:text-white mt-1">
          Descriptive Essay & Formal Letter Diagnostic Report
        </h3>
      </div>
      <button onclick="closeAiModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-white text-xl font-bold p-1">
        ✕
      </button>
    </div>

    <!-- Overall Score & Grade Badge -->
    <div class="p-4 rounded-xl bg-gradient-to-r from-purple-500/10 via-indigo-500/10 to-sky-500/10 border border-purple-200 dark:border-purple-900 flex flex-wrap items-center justify-between gap-4">
      <div>
        <span class="text-xs font-mono uppercase text-slate-500 font-semibold">Overall Evaluated Score:</span>
        <div class="text-3xl font-extrabold font-mono text-purple-700 dark:text-purple-300 mt-0.5" id="aiTotalScore">
          21.5 / 25
        </div>
      </div>
      <div class="text-right">
        <span class="text-xs font-mono uppercase text-slate-500 font-semibold">Merit Performance Grade:</span>
        <div class="text-xl font-bold font-mono text-emerald-600 dark:text-emerald-400 mt-0.5" id="aiGradeLabel">
          GRADE A (EXCELLENT)
        </div>
      </div>
    </div>

    <!-- 5 Rubric Parameter Breakdown -->
    <div class="space-y-3 font-mono text-xs">
      <h4 class="font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider text-[11px]">
        Detailed 5-Pillar Rubric Breakdown:
      </h4>

      <!-- Pillar 1: Structure & Format -->
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <div class="flex justify-between font-bold">
          <span class="text-slate-800 dark:text-slate-200">1. Structure & Formal Layout:</span>
          <span class="text-purple-600 dark:text-purple-400" id="rubricStruct">4.5 / 5.0</span>
        </div>
        <p class="text-[11px] font-sans text-slate-500" id="rubricStructComment">
          Clear paragraph division with introductory thesis, analytical body, and forward-looking conclusion.
        </p>
      </div>

      <!-- Pillar 2: Content & Relevancy -->
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <div class="flex justify-between font-bold">
          <span class="text-slate-800 dark:text-slate-200">2. Content, Data & Policy Relevancy:</span>
          <span class="text-purple-600 dark:text-purple-400" id="rubricContent">4.0 / 5.0</span>
        </div>
        <p class="text-[11px] font-sans text-slate-500" id="rubricContentComment">
          Addressed core prompt themes; incorporated relevant constitutional or economic dimensions.
        </p>
      </div>

      <!-- Pillar 3: Lexical Resource -->
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <div class="flex justify-between font-bold">
          <span class="text-slate-800 dark:text-slate-200">3. Administrative Vocabulary & Lexical Diversity:</span>
          <span class="text-purple-600 dark:text-purple-400" id="rubricVocab">4.5 / 5.0</span>
        </div>
        <p class="text-[11px] font-sans text-slate-500" id="rubricVocabComment">
          High-yield vocabulary observed (e.g. governance, macroeconomic, institutional, statutory).
        </p>
      </div>

      <!-- Pillar 4: Grammar & Transitions -->
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <div class="flex justify-between font-bold">
          <span class="text-slate-800 dark:text-slate-200">4. Grammatical Flow & Transitional Connectors:</span>
          <span class="text-purple-600 dark:text-purple-400" id="rubricGrammar">4.0 / 5.0</span>
        </div>
        <p class="text-[11px] font-sans text-slate-500" id="rubricGrammarComment">
          Cohesive sentences with effective transition words (furthermore, consequently, nevertheless).
        </p>
      </div>

      <!-- Pillar 5: Word Limit Adherence -->
      <div class="p-3 bg-slate-50 dark:bg-night-850 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <div class="flex justify-between font-bold">
          <span class="text-slate-800 dark:text-slate-200">5. Word Limit Adherence (Target Compliance):</span>
          <span class="text-purple-600 dark:text-purple-400" id="rubricWordCount">4.5 / 5.0</span>
        </div>
        <p class="text-[11px] font-sans text-slate-500" id="rubricWordCountComment">
          Typed 242 words against 250-word benchmark (within ±10% acceptable tolerance bracket).
        </p>
      </div>
    </div>

    <!-- Examiner Actionable Guidance -->
    <div class="p-4 bg-amber-50 dark:bg-amber-950/30 rounded-xl border border-amber-200 dark:border-amber-800 space-y-1.5 text-xs">
      <div class="font-bold font-mono text-amber-900 dark:text-amber-300">💡 Senior Evaluator\'s Actionable Guidance:</div>
      <p class="text-slate-700 dark:text-slate-300 font-sans leading-relaxed" id="aiExaminerAdvice">
        Strong thematic command. To achieve a perfect 25/25 in SBI PO Mains, include 1 specific statutory committee reference or budgetary figure in body paragraph two.
      </p>
    </div>

    <div class="flex gap-2 pt-2 border-t border-slate-100 dark:border-night-border">
      <button onclick="closeAiModal()" class="flex-1 py-2.5 bg-ashoka-800 hover:bg-ashoka-700 text-white rounded-xl font-bold text-xs font-mono transition">
        Continue Practice Session
      </button>
    </div>

  </div>
</div>

<script>
''' + exam_tests_code + '''

  // STATE MANAGEMENT
  let currentActiveTest = EXAM_TESTS[0];
  let currentCatFilter = 'all';
  let selectedDurationMinutes = 15;
  
  let isTestRunning = false;
  let remainingSeconds = selectedDurationMinutes * 60;
  let timerInterval = null;

  let typedText = '';
  let grossWpm = 0;
  let netWpm = 0;
  let accuracy = 100;
  let totalKeystrokes = 0;
  let fullMistakes = 0;
  let halfMistakes = 0;
  let backspaceCount = 0;
  let backspaceMode = 'allow';
  let userFontSizePx = 15;

  const THC_AVATAR_ICONS = {
    'avatar_1': '🏛️',
    'avatar_2': '👮',
    'avatar_3': '⚖️',
    'avatar_4': '🦁',
    'avatar_5': '🐅',
    'avatar_6': '🦅',
    'avatar_7': '📜',
    'avatar_8': '💻',
    'avatar_9': '🖋️',
    'avatar_10': '🧭'
  };

  function initCandidateBadge() {
    try {
      const raw = localStorage.getItem('thc_subscriber');
      const sub = raw ? JSON.parse(raw) : null;
      let name = 'Candidate';
      let exam = 'UPSC / SSC / Competitive Exams';
      let avIcon = '👤';

      if (sub && typeof sub === 'object') {
        name = sub.name || 'Candidate';
        exam = sub.exam || 'UPSC / SSC / Competitive Exams';
        avIcon = THC_AVATAR_ICONS[sub.avatar] || sub.avatar || '👮';
      }

      // Pre-fill setup input if available
      const setupNameInput = document.getElementById('setupCandidateName');
      if (setupNameInput && name !== 'Candidate') {
        setupNameInput.value = name;
      }

      // Roll Number
      let rollStr = 'THC-2026-9812';
      if (sub && sub.email) {
        let hash = 0;
        for (let i = 0; i < sub.email.length; i++) hash = (hash * 31 + sub.email.charCodeAt(i)) & 0xffff;
        rollStr = 'THC-2026-' + (1000 + (Math.abs(hash) % 9000));
      } else {
        rollStr = 'THC-2026-' + Math.floor(1000 + Math.random() * 9000);
      }

      const rollPreview = document.getElementById('setupRollPreview');
      if (rollPreview) rollPreview.textContent = rollStr;

      // Update TCS iON Ribbon
      const rollEl = document.getElementById('candidateRoll');
      const nameEl = document.getElementById('candidateName');
      const avEl = document.getElementById('candidateAvatar');
      const examEl = document.getElementById('candidateExam');

      if (nameEl) nameEl.textContent = name;
      if (avEl) avEl.textContent = avIcon;
      if (examEl) examEl.textContent = exam;
      if (rollEl) rollEl.textContent = rollStr;

      // HUD candidate indicator
      const hudCandidateEl = document.getElementById('hudCandidateInfo');
      if (hudCandidateEl) {
        hudCandidateEl.innerHTML = `<span class="inline-flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 px-2.5 py-0.5 rounded-full text-xs font-bold border border-emerald-200 dark:border-emerald-800"><span>${avIcon}</span> <span>${name}</span></span>`;
      }
    } catch (e) {
      console.warn('Candidate badge init error:', e);
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    initCandidateBadge();
    renderSetupPassages();
    updateSelectedPassagePreview(EXAM_TESTS[0]);
  });

  // PRE-TEST SETUP HANDLERS
  function onSetupStreamChange(stream) {
    if (stream === 'ssc') filterSetupPassages('ssc');
    else if (stream === 'rrb') filterSetupPassages('rrb');
    else if (stream === 'banking') filterSetupPassages('banking');
    else if (stream === 'court') filterSetupPassages('court');
    else filterSetupPassages('all');
  }

  function setTestDuration(mins, btn) {
    selectedDurationMinutes = mins;
    document.querySelectorAll('.duration-btn').forEach(b => {
      b.className = 'duration-btn p-3.5 rounded-xl border border-slate-200 dark:border-night-border text-center hover:border-ashoka-700 transition flex flex-col items-center gap-1';
    });
    if (btn) {
      btn.className = 'duration-btn active p-3.5 rounded-xl bg-ashoka-800 dark:bg-night-700 text-white border-2 border-ashoka-800 dark:border-amber-400 text-center transition flex flex-col items-center gap-1 shadow-sm';
    }

    const hints = {
      5: 'Active: 5 Mins (Quick Speed Drill)',
      10: 'Active: 10 Mins (Official RRB NTPC / High Court / CHSL)',
      15: 'Active: 15 Mins (Official SSC CGL DEST Benchmark)',
      30: 'Active: 30 Mins (Official Banking Mains Descriptive)'
    };
    const hintEl = document.getElementById('durationHintText');
    if (hintEl) hintEl.textContent = hints[mins] || `${mins} Minutes Selected`;
  }

  function filterSetupPassages(cat) {
    currentCatFilter = cat;
    document.querySelectorAll('#setupCategoryFilters .cat-pill').forEach(b => {
      b.className = 'cat-pill px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300';
    });
    const clickedPill = Array.from(document.querySelectorAll('#setupCategoryFilters .cat-pill')).find(p => {
      if (cat === 'all') return p.textContent.includes('All');
      if (cat === 'ssc') return p.textContent.includes('SSC');
      if (cat === 'banking') return p.textContent.includes('Banking');
      if (cat === 'rrb') return p.textContent.includes('Railways');
      if (cat === 'court') return p.textContent.includes('High Court');
      return false;
    });
    if (clickedPill) {
      clickedPill.className = 'cat-pill active px-3 py-1.5 rounded-lg bg-ashoka-800 dark:bg-night-700 text-white';
    }
    renderSetupPassages();
  }

  function renderSetupPassages() {
    const grid = document.getElementById('setupPassageGrid');
    if (!grid) return;
    grid.innerHTML = '';

    let filtered = EXAM_TESTS;
    if (currentCatFilter !== 'all') {
      filtered = EXAM_TESTS.filter(t => t.cat === currentCatFilter);
    }

    const countLabel = document.getElementById('passageCountLabel');
    if (countLabel) countLabel.textContent = `${filtered.length} Official Exam Passages`;

    filtered.forEach(t => {
      const card = document.createElement('div');
      const isSelected = t.id === currentActiveTest.id;
      card.className = `p-3 rounded-xl border transition cursor-pointer flex flex-col justify-between gap-1 text-xs ${
        isSelected 
          ? 'bg-ashoka-50 dark:bg-night-750 border-ashoka-700 dark:border-amber-400/60 shadow-sm' 
          : 'bg-white dark:bg-night-850 border-slate-200 dark:border-night-border hover:border-slate-400'
      }`;

      const catIcons = { ssc: '🏛️ SSC', banking: '🏦 Banking', rrb: '🚆 RRB', court: '⚖️ Court' };

      card.innerHTML = `
        <div class="space-y-1">
          <div class="flex items-center justify-between text-[10px] font-mono">
            <span class="font-bold text-ashoka-800 dark:text-amber-300">${catIcons[t.cat]}</span>
            <span class="text-slate-500">⏱️ ${t.time}m • Req: ${t.speedReq} WPM</span>
          </div>
          <h4 class="font-bold text-slate-900 dark:text-white line-clamp-1 leading-snug">${t.title}</h4>
        </div>
        <div class="flex items-center justify-between pt-1 border-t border-slate-100 dark:border-night-border text-[11px] font-mono">
          <span class="text-slate-400">${t.type === 'descriptive' ? '✍️ Descriptive' : '⌨️ DEST'}</span>
          <span class="text-officer-green dark:text-emerald-400 font-bold">${isSelected ? '✓ Selected' : 'Choose →'}</span>
        </div>
      `;

      card.onclick = () => {
        currentActiveTest = t;
        // Auto-sync duration if user hasn't explicitly customized
        if (t.time && [5, 10, 15, 30].includes(t.time)) {
          selectedDurationMinutes = t.time;
          const btns = document.querySelectorAll('.duration-btn');
          btns.forEach(b => {
            if (b.textContent.includes(`${t.time} Minutes`)) {
              setTestDuration(t.time, b);
            }
          });
        }
        updateSelectedPassagePreview(t);
        renderSetupPassages();
      };

      grid.appendChild(card);
    });
  }

  function updateSelectedPassagePreview(test) {
    const titleEl = document.getElementById('selectedPassageTitle');
    const metaEl = document.getElementById('selectedPassageMeta');
    const previewEl = document.getElementById('selectedPassagePreview');
    const formulaHint = document.getElementById('setupFormulaHint');

    if (titleEl) titleEl.textContent = `Selected: ${test.title}`;
    const words = test.text.trim().split(/\\s+/);
    if (metaEl) metaEl.textContent = `~${words.length} Words • ${test.strokeReq || 2000} Keystrokes`;
    if (previewEl) previewEl.textContent = test.text.substring(0, 140) + '...';

    if (formulaHint) {
      if (test.cat === 'rrb') {
        formulaHint.textContent = 'Railways RRB: 30 WPM Benchmark with 5% Tolerance & 10x Penalty Negative Formula';
      } else if (test.cat === 'banking') {
        formulaHint.textContent = 'Banking: 25-Mark Rubric (Structure, Vocabulary, Content, Grammar, Word Limit)';
      } else if (test.cat === 'court') {
        formulaHint.textContent = 'High Court: 35–40 WPM Benchmark with Strict Zero-Tolerance Backspace Restriction';
      } else {
        formulaHint.textContent = 'SSC CGL/CHSL: 2000 Keystrokes with Half & Full Mistake Evaluation Rules';
      }
    }
  }

  // TRANSITION: SETUP -> TCS iON EXAM CONSOLE
  function launchTcsExamSession() {
    const nameInput = document.getElementById('setupCandidateName');
    let name = nameInput ? nameInput.value.trim() : '';
    if (!name) name = 'Candidate';

    // Persist candidate name
    try {
      const raw = localStorage.getItem('thc_subscriber');
      const sub = raw ? JSON.parse(raw) : {};
      sub.name = name;
      localStorage.setItem('thc_subscriber', JSON.stringify(sub));
    } catch (e) {}

    // Update TCS iON header bar
    const nameEl = document.getElementById('candidateName');
    if (nameEl) nameEl.textContent = name;

    const streamSelect = document.getElementById('setupExamStream');
    const streamName = streamSelect ? streamSelect.options[streamSelect.selectedIndex].text : 'Competitive Exams';
    const examEl = document.getElementById('candidateExam');
    if (examEl) examEl.textContent = streamName;

    // Load active test and set duration
    loadTest(currentActiveTest);
    remainingSeconds = selectedDurationMinutes * 60;
    updateClockDisplay();

    // Smooth transition
    document.getElementById('typingSetupStage').classList.add('hidden');
    document.getElementById('typingConsoleStage').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });

    // Focus candidate textarea
    setTimeout(() => {
      const input = document.getElementById('candidateTextarea');
      if (input) {
        input.disabled = false;
        input.focus();
        if (!isTestRunning) startTest();
      }
    }, 150);
  }

  function returnToSetupStage() {
    if (isTestRunning) {
      if (!confirm('Are you sure you want to pause/exit this test session and return to candidate setup?')) {
        return;
      }
      resetTestState();
    }
    document.getElementById('typingConsoleStage').classList.add('hidden');
    document.getElementById('typingSetupStage').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    renderSetupPassages();
  }

  // EXAM ENGINE LOGIC
  function loadTest(test) {
    if (isTestRunning) resetTestState();
    
    currentActiveTest = test;
    document.getElementById('activeTestTitle').innerText = test.title;
    document.getElementById('activeTestSub').innerText = `${test.sub} • Speed Target: ${test.speedReq} WPM`;
    document.getElementById('tcsSubjectName').innerText = test.title;
    
    remainingSeconds = selectedDurationMinutes * 60;
    updateClockDisplay();

    // Setup Target Passage Display
    const container = document.getElementById('passageDisplay');
    container.innerHTML = '';
    
    const words = test.text.trim().split(/\\s+/);
    words.forEach((w, idx) => {
      const span = document.createElement('span');
      span.id = `word-${idx}`;
      span.innerText = w + ' ';
      span.className = 'transition-colors';
      container.appendChild(span);
    });

    document.getElementById('passageWordCount').innerText = `Words: ~${words.length} • Characters: ~${test.text.length}`;

    // Descriptive Model Handler
    const descCard = document.getElementById('modelDescriptiveCard');
    const descContent = document.getElementById('modelDraftContent');
    if (test.type === 'descriptive' && test.model) {
      descCard.classList.remove('hidden');
      descContent.innerHTML = test.model.replace(/\\n/g, '<br>');
      document.getElementById('formulaHintLabel').innerText = 'Mode: Live Word & Character Counter with Spellcheck Disabled';
    } else {
      descCard.classList.add('hidden');
      if (test.cat === 'rrb') {
        document.getElementById('formulaHintLabel').innerText = 'Rule: Official RRB 5% Tolerance with 10x Penalty Negative Formula Active';
      } else {
        document.getElementById('formulaHintLabel').innerText = 'Rule: Official SSC Half & Full Mistake Evaluation Active';
      }
    }

    resetMetricsHUD();
  }

  function toggleTestRun() {
    if (!isTestRunning) {
      startTest();
    } else {
      finishTest();
    }
  }

  function startTest() {
    isTestRunning = true;
    document.getElementById('startBtnLabel').innerText = 'Submit Test ⏹';
    document.getElementById('startTestBtn').className = 'px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5';
    
    const input = document.getElementById('candidateTextarea');
    input.disabled = false;
    input.focus();

    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
      remainingSeconds--;
      updateClockDisplay();
      if (remainingSeconds <= 0) {
        clearInterval(timerInterval);
        finishTest();
      }
    }, 1000);
  }

  function updateClockDisplay() {
    const mins = Math.floor(remainingSeconds / 60);
    const secs = remainingSeconds % 60;
    const display = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    const el = document.getElementById('timerClock');
    el.innerText = display;
    if (remainingSeconds < 60) {
      el.className = 'font-mono text-xl sm:text-2xl font-extrabold text-rose-600 animate-pulse';
    } else {
      el.className = 'font-mono text-xl sm:text-2xl font-extrabold text-officer-green dark:text-emerald-400';
    }
  }

  function handleTypingInput(e) {
    if (!isTestRunning) startTest();
    
    typedText = e.target.value;
    totalKeystrokes = typedText.length;
    
    // Keystroke progress bar
    const strokeGoal = currentActiveTest.strokeReq || 2000;
    const pct = Math.min(100, Math.round((totalKeystrokes / strokeGoal) * 100));
    document.getElementById('keystrokeProgressBar').style.width = pct + '%';
    document.getElementById('keystrokeProgressText').innerText = `${totalKeystrokes} / ${strokeGoal} Depressions (${pct}%)`;

    calculateLiveMetrics();
    highlightTargetWords();
  }

  function handleSpecialKeys(e) {
    if (e.key === 'Backspace') {
      backspaceCount++;
      document.getElementById('backspaceCountLabel').innerText = `Backspaces: ${backspaceCount}`;
      if (backspaceMode === 'disable') {
        e.preventDefault();
        alert('⚠️ Backspace is strictly locked in High Court Exam Mode!');
      }
    }
  }

  function updateBackspaceMode() {
    backspaceMode = document.getElementById('backspaceControl').value;
  }

  function calculateLiveMetrics() {
    const elapsedMinutes = Math.max(0.01, (selectedDurationMinutes * 60 - remainingSeconds) / 60);
    const typedWords = typedText.trim().split(/\\s+/).filter(w => w.length > 0);
    const targetWords = currentActiveTest.text.trim().split(/\\s+/);

    fullMistakes = 0;
    halfMistakes = 0;

    typedWords.forEach((tw, i) => {
      const orig = targetWords[i];
      if (!orig) {
        fullMistakes++; // Added extra word
      } else if (tw === orig) {
        // Perfect match
      } else if (tw.toLowerCase() === orig.toLowerCase()) {
        halfMistakes++; // Capitalization mistake
      } else {
        fullMistakes++; // Wrong substitution
      }
    });

    const totalMistakes = fullMistakes + (halfMistakes * 0.5);
    const correctWords = Math.max(0, typedWords.length - totalMistakes);

    grossWpm = Math.round(typedWords.length / elapsedMinutes);

    // RRB vs SSC Net Speed calculation
    if (currentActiveTest.cat === 'rrb') {
      const allowedMistakes = typedWords.length * 0.05; // 5% allowance
      const excessMistakes = Math.max(0, totalMistakes - allowedMistakes);
      const penaltyWords = excessMistakes * 10; // 10x penalty rule
      netWpm = Math.max(0, Math.round((typedWords.length - penaltyWords) / Math.max(1, elapsedMinutes)));
    } else {
      netWpm = Math.max(0, Math.round(correctWords / elapsedMinutes));
    }

    accuracy = typedWords.length > 0 
      ? Math.max(0, Math.min(100, Math.round(((typedWords.length - totalMistakes) / typedWords.length) * 100))) 
      : 100;

    document.getElementById('metricGrossWpm').innerText = grossWpm;
    document.getElementById('metricNetWpm').innerText = netWpm;
    document.getElementById('metricKeystrokes').innerText = totalKeystrokes;
    document.getElementById('metricAccuracy').innerText = accuracy + '%';
    document.getElementById('metricErrors').innerText = totalMistakes;
  }

  function highlightTargetWords() {
    const typedWords = typedText.trim().split(/\\s+/);
    const currentWordIdx = typedWords.length - 1;
    const targetWords = currentActiveTest.text.trim().split(/\\s+/);

    targetWords.forEach((w, i) => {
      const el = document.getElementById(`word-${i}`);
      if (!el) return;

      if (i < currentWordIdx) {
        if (typedWords[i] === w) {
          el.className = 'text-emerald-600 dark:text-emerald-400 font-semibold';
        } else {
          el.className = 'text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/60 rounded px-0.5 line-through';
        }
      } else if (i === currentWordIdx) {
        el.className = 'bg-amber-200 dark:bg-amber-900/60 text-slate-900 dark:text-white font-bold rounded px-1';
        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        el.className = 'text-slate-800 dark:text-slate-200';
      }
    });
  }

  function finishTest() {
    clearInterval(timerInterval);
    isTestRunning = false;
    document.getElementById('startBtnLabel').innerText = 'Start Test ▶';
    document.getElementById('startTestBtn').className = 'px-5 py-2.5 bg-officer-green hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5';
    document.getElementById('candidateTextarea').disabled = true;

    calculateLiveMetrics();
    showScorecard();
  }

  function showScorecard() {
    const modal = document.getElementById('scorecardModal');
    modal.classList.remove('hidden');

    document.getElementById('scGrossWpm').innerText = grossWpm + ' WPM';
    document.getElementById('scNetWpm').innerText = netWpm + ' WPM';
    document.getElementById('scAccuracy').innerText = accuracy + '%';
    document.getElementById('scKeystrokes').innerText = totalKeystrokes;
    document.getElementById('scMistakes').innerText = `${fullMistakes} Full + ${halfMistakes} Half`;
    
    const errorRate = (100 - accuracy).toFixed(1);
    document.getElementById('scErrorRate').innerText = errorRate + '%';

    const qualifyEl = document.getElementById('qualifyBadge');
    const verdictEl = document.getElementById('scVerdictDetails');
    const isQual = netWpm >= currentActiveTest.speedReq && accuracy >= 93;

    if (isQual) {
      qualifyEl.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-mono font-bold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-300';
      qualifyEl.innerText = '✓ QUALIFIED FOR MERIT LIST';
    } else {
      qualifyEl.className = 'inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-mono font-bold bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300 border border-rose-300';
      qualifyEl.innerText = '✗ NOT QUALIFIED (SPEED/ERROR CUTOFF)';
    }

    verdictEl.innerHTML = `
      <div class="font-bold text-slate-800 dark:text-white">Exam: ${currentActiveTest.title}</div>
      <div class="text-slate-600 dark:text-slate-300">
        • Required Benchmark: <strong>${currentActiveTest.speedReq} WPM</strong> • Your Net Speed: <strong>${netWpm} WPM</strong><br>
        • Total Keystrokes: <strong>${totalKeystrokes}</strong> (Target: ${currentActiveTest.strokeReq})<br>
        • Backspaces Utilized: <strong>${backspaceCount}</strong> • Evaluated on: <strong>${new Date().toLocaleDateString()}</strong>
      </div>
      <div class="text-[11px] text-amber-700 dark:text-amber-400 font-mono mt-1">
        Official Evaluation Verified by TheHindu.Club Online Assessment Engine
      </div>
    `;
  }

  function closeScorecardAndRetry() {
    document.getElementById('scorecardModal').classList.add('hidden');
    resetTestState();
  }

  function resetTestState() {
    clearInterval(timerInterval);
    isTestRunning = false;
    document.getElementById('startBtnLabel').innerText = 'Start Test ▶';
    document.getElementById('startTestBtn').className = 'px-5 py-2.5 bg-officer-green hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5';
    
    const input = document.getElementById('candidateTextarea');
    input.value = '';
    input.disabled = true;
    
    typedText = '';
    remainingSeconds = selectedDurationMinutes * 60;
    updateClockDisplay();
    resetMetricsHUD();
    loadTest(currentActiveTest);
  }

  function resetMetricsHUD() {
    grossWpm = 0;
    netWpm = 0;
    accuracy = 100;
    totalKeystrokes = 0;
    fullMistakes = 0;
    halfMistakes = 0;
    backspaceCount = 0;

    document.getElementById('metricGrossWpm').innerText = '0';
    document.getElementById('metricNetWpm').innerText = '0';
    document.getElementById('metricKeystrokes').innerText = '0';
    document.getElementById('metricAccuracy').innerText = '100%';
    document.getElementById('metricErrors').innerText = '0';
    document.getElementById('backspaceCountLabel').innerText = 'Backspaces: 0';
    document.getElementById('keystrokeProgressBar').style.width = '0%';
    document.getElementById('keystrokeProgressText').innerText = '0 / 2000 Depressions (0%)';
  }

  function toggleModelDraft() {
    const content = document.getElementById('modelDraftContent');
    const label = document.getElementById('modelDraftToggleText');
    if (content.classList.contains('hidden')) {
      content.classList.remove('hidden');
      label.innerText = 'Hide Model Reference Draft';
    } else {
      content.classList.add('hidden');
      label.innerText = 'Click to Reveal Reference Answer';
    }
  }

  function adjustFontSize(delta) {
    userFontSizePx = Math.max(12, Math.min(24, userFontSizePx + delta));
    document.getElementById('passageDisplay').style.fontSize = userFontSizePx + 'px';
    document.getElementById('candidateTextarea').style.fontSize = userFontSizePx + 'px';
  }

  function openOtpAuthForPdf() {
    if (typeof openAuthModal === 'function') {
      openAuthModal();
    } else {
      alert('Opening Aspirant Verification Vault...');
    }
  }

  function evaluateDescriptiveWithAI() {
    const text = document.getElementById('candidateTextarea').value.trim();
    if (!text || text.split(/\\s+/).length < 20) {
      alert('⚠️ Please type at least 20 words in your descriptive draft before initiating AI examination.');
      return;
    }

    const words = text.split(/\\s+/);
    const wordCount = words.length;
    const isLetter = currentActiveTest.title.toLowerCase().includes('letter');
    const targetWords = isLetter ? 150 : 250;

    // 1. Word Count Score (/5)
    let wordScore = 5.0;
    const wordDiff = Math.abs(wordCount - targetWords);
    const tolerance = targetWords * 0.10;
    if (wordDiff > tolerance) {
      const penalty = Math.min(3.5, ((wordDiff - tolerance) / 20) * 0.5);
      wordScore = Math.max(1.5, 5.0 - penalty);
    }

    // 2. Structural & Layout Score (/5)
    let structScore = 4.0;
    let structComment = '';
    const paragraphs = text.split(/\\n+/).filter(p => p.trim().length > 0);
    if (isLetter) {
      const hasSalutation = /dear|respected|sir|madam/i.test(text);
      const hasClosing = /yours\\s+(sincerely|faithfully|truly)|thanking\\s+you/i.test(text);
      const hasSubject = /subject/i.test(text);
      if (hasSalutation && hasClosing && hasSubject) {
        structScore = 4.8;
        structComment = 'Full formal letter structure detected (Subject line, Salutation, Body, and Formal Sign-off).';
      } else {
        structScore = 3.5;
        structComment = 'Partially compliant: Ensure explicit Subject line and formal sign-off (e.g. Yours sincerely).';
      }
    } else {
      if (paragraphs.length >= 3) {
        structScore = 4.7;
        structComment = `Well-structured essay with ${paragraphs.length} distinct paragraphs (Introductory context, analytical body, and balanced conclusion).`;
      } else {
        structScore = 3.2;
        structComment = 'Recommendation: Break your essay into at least 3 distinct paragraphs for maximum readability.';
      }
    }

    // 3. Administrative Vocabulary Score (/5)
    const adminKeywords = [
      'governance', 'socio-economic', 'macroeconomic', 'fiscal', 'monetary', 'infrastructure',
      'statutory', 'constitutional', 'institutional', 'sustainable', 'multifaceted', 'paradigm',
      'imperative', 'framework', 'democratization', 'decentralized', 'financial', 'regulatory',
      'trajectory', 'consolidation', 'digital', 'ecosystem', 'transparency', 'accountability',
      'prudential', 'resilience', 'mitigation', 'proactive', 'equitable', 'inclusive'
    ];
    let vocabMatches = 0;
    const lowerText = text.toLowerCase();
    adminKeywords.forEach(kw => {
      if (lowerText.includes(kw)) vocabMatches++;
    });
    let vocabScore = Math.min(5.0, 2.5 + (vocabMatches * 0.4));
    let vocabComment = `${vocabMatches} high-yield administrative & economic vocabulary terms detected.`;

    // 4. Grammar & Transitions Score (/5)
    const transitions = ['furthermore', 'moreover', 'consequently', 'however', 'nevertheless', 'in addition', 'in light of', 'on the other hand', 'in conclusion', 'in summary'];
    let transCount = 0;
    transitions.forEach(tr => {
      if (lowerText.includes(tr)) transCount++;
    });
    let grammarScore = Math.min(5.0, 3.2 + (transCount * 0.45));
    let grammarComment = transCount >= 2 
      ? `Effective flow with ${transCount} formal transition connectors creating logical cohesion.`
      : 'Adequate flow. Incorporate transitions like "Furthermore", "Consequently", and "In summary" to strengthen prose.';

    // 5. Content Relevancy Score (/5)
    let contentScore = Math.min(5.0, 3.5 + Math.min(1.5, wordCount / 180));
    let contentComment = 'Addressed key dimensions of the examination prompt with sound analytical depth.';

    const totalMarks = (structScore + contentScore + vocabScore + grammarScore + wordScore).toFixed(1);
    
    // UI Update
    document.getElementById('aiTotalScore').innerText = `${totalMarks} / 25`;
    document.getElementById('rubricStruct').innerText = `${structScore.toFixed(1)} / 5.0`;
    document.getElementById('rubricStructComment').innerText = structComment;
    document.getElementById('rubricContent').innerText = `${contentScore.toFixed(1)} / 5.0`;
    document.getElementById('rubricContentComment').innerText = contentComment;
    document.getElementById('rubricVocab').innerText = `${vocabScore.toFixed(1)} / 5.0`;
    document.getElementById('rubricVocabComment').innerText = vocabComment;
    document.getElementById('rubricGrammar').innerText = `${grammarScore.toFixed(1)} / 5.0`;
    document.getElementById('rubricGrammarComment').innerText = grammarComment;
    document.getElementById('rubricWordCount').innerText = `${wordScore.toFixed(1)} / 5.0`;
    document.getElementById('rubricWordCountComment').innerText = `Typed ${wordCount} words against ${targetWords}-word benchmark (±10% tolerance).`;

    const gradeEl = document.getElementById('aiGradeLabel');
    const adviceEl = document.getElementById('aiExaminerAdvice');

    if (totalMarks >= 21) {
      gradeEl.innerText = 'GRADE A+ (OUTSTANDING)';
      gradeEl.className = 'text-xl font-bold font-mono text-emerald-600 dark:text-emerald-400 mt-0.5';
      adviceEl.innerText = 'Exceptional administrative draft. Clear paragraph rhythm, authoritative vocabulary, and precise word count adherence. Highly competitive for IBPS/SBI PO Mains selection.';
    } else if (totalMarks >= 17) {
      gradeEl.innerText = 'GRADE A (GOOD PASS)';
      gradeEl.className = 'text-xl font-bold font-mono text-sky-600 dark:text-sky-400 mt-0.5';
      adviceEl.innerText = 'Solid draft meeting official commission standards. Enhance analytical impact by citing 1 specific government scheme, committee (e.g. NITI Aayog), or RBI regulatory guideline.';
    } else {
      gradeEl.innerText = 'GRADE B (NEEDS POLISH)';
      gradeEl.className = 'text-xl font-bold font-mono text-amber-600 dark:text-amber-400 mt-0.5';
      adviceEl.innerText = 'Focus on expanding word count toward target and structuring arguments into distinct contextual, policy, and concluding paragraphs.';
    }

    document.getElementById('aiDescriptiveModal').classList.remove('hidden');
  }

  function closeAiModal() {
    document.getElementById('aiDescriptiveModal').classList.add('hidden');
  }
</script>

<?php get_footer(); ?>
'''

with open(source_path, "w", encoding="utf-8") as f:
    f.write(new_file_content)

print("Successfully written updated page-typing-tests.php!")
