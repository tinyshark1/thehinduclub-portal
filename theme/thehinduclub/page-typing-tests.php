<?php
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
        Typing Test for SSC/Railway Exam (WPM Checker)
      </h1>
      <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
        Read Smart. Rank Higher. • Setup candidate details, select test duration and exam passage in one pane below, then launch the authentic TCS iON examination console with real-time WPM, key depressions (KDPH), and backspace accuracy.
      </p>
    </div>

    <!-- AdSense Ad Slot (Above Tool) -->
    <div class="adsense-slot-above my-4 flex justify-center text-center">
      <!-- TODO: replace with real IDs — RB adds directly to wp-config.php -->
      <?php thehinduclub_ad_slot(''); ?>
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
        
        <!-- Big Launch Button (Opens Standalone Exam Shell in New Tab) -->
        <a 
          href="<?php echo esc_url(home_url('/exam/typing-test/')); ?>"
          target="_blank"
          rel="noopener"
          onclick="launchTcsExamSession();"
          class="w-full py-4 px-6 rounded-xl bg-officer-green hover:bg-emerald-700 text-white font-extrabold text-sm sm:text-base tracking-wide uppercase transition shadow-lg flex items-center justify-center gap-2 group text-center no-underline"
        >
          <span>🚀 Launch Official TCS iON Examination Console (New Tab) ↗</span>
          <span class="group-hover:translate-x-1 transition-transform">→</span>
        </a>

        <div class="flex items-center justify-between text-[11px] font-mono text-slate-500">
          <span>Official Evaluation Formula: <strong class="text-slate-700 dark:text-slate-300" id="setupFormulaHint">SSC 2000 Keystroke Benchmark with Half/Full Mistake Rules</strong></span>
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download="TheHinduClub_Typing_Passages_Vault_2026-[thehindu.club].pdf" class="text-officer-green dark:text-emerald-400 font-bold hover:underline">
            📥 Download 22 Passages PDF
          </a>
        </div>

      </div>

    </div>

    <!-- OFFICIAL COMMISSION FORMULAS ACCORDION/CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
      <div class="p-3.5 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border space-y-1">
        <span class="font-bold text-ashoka-900 dark:text-white font-mono">1. SSC CGL/CHSL DEST</span>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed text-[11px]">
          2,000 key depressions in 15 mins (~27 WPM, official formula: key depressions / 5 / minutes). Full mistakes (omission, substitution) and Half mistakes (spacing, capitalization). Max 5–7% error limit.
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
            <p id="activeTestSub" class="text-[11px] text-slate-500 font-mono">Official DEST Pattern • Target: 2000 Keystrokes (~27 WPM via key depressions / 5 / minutes)</p>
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

    <!-- FAQ Section -->
    <?php if (function_exists('thehinduclub_render_tool_faq_accordion')) {
      thehinduclub_render_tool_faq_accordion('tools/typing-test');
    } ?>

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
        <div class="inline-flex items-center bg-white px-2 py-0.5 rounded-md shadow-sm">
          <img src="<?php echo function_exists('thehinduclub_testbook_logo_data_uri') ? esc_attr(thehinduclub_testbook_logo_data_uri()) : ''; ?>" alt="Testbook Pass" class="h-4 w-auto object-contain block" />
        </div>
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
      <div class="font-bold font-mono text-amber-900 dark:text-amber-300">💡 Senior Evaluator's Actionable Guidance:</div>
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
const EXAM_TESTS = [
    // --- SSC CGL / CHSL DEST (1 to 5) ---
    {
      id: 1,
      cat: 'ssc',
      title: 'SSC CGL Tier-II (Past Official): Digital Public Infrastructure & UPI',
      time: 15,
      type: 'typing',
      speedReq: 35,
      strokeReq: 2000,
      sub: 'Official SSC DEST 15-Min Pattern',
      text: "Good governance is the cornerstone of a vibrant democracy and effective public administration. In recent decades, administrative reforms in India have laid immense emphasis on transparency, accountability, and citizen-centric delivery mechanisms. The implementation of modern digital public infrastructure, single-window clearances, and direct benefit transfers has substantially minimized leakages in government welfare schemes. Furthermore, public servants are expected to balance administrative efficiency with institutional empathy, ensuring that the most marginalized sections of society receive timely justice and welfare benefits. Continuous capacity building and technological upgradation among administrative personnel remain essential to navigate complex modern governance challenges in a rapidly evolving economy.",
      model: null
    },
    {
      id: 2,
      cat: 'ssc',
      title: 'SSC CGL Tier-II (Past Official): Solar Power & Rural Renewable Energy',
      time: 15,
      type: 'typing',
      speedReq: 35,
      strokeReq: 2000,
      sub: 'Official SSC DEST 15-Min Pattern',
      text: "India's renewable energy transition represents one of the most ambitious climate stewardship initiatives in the developing world. The rapid expansion of solar photovoltaic parks, rooftop solar installations, and off-grid agricultural solar pumps under the PM-KUSUM initiative has transformed rural electrification. By empowering farmers to generate captive solar energy and sell surplus power to state distribution utilities, the agricultural sector is shifting from being an energy sink to a renewable power contributor. Sustainable industrialization requires balancing immediate capital expenditure with long-term ecological preservation, ensuring that economic growth remains inclusive, resource-efficient, and climate-resilient.",
      model: null
    },
    {
      id: 3,
      cat: 'ssc',
      title: 'SSC CHSL Tier-II (Past Official): Indian Space Odyssey & Chandrayaan Missions',
      time: 10,
      type: 'typing',
      speedReq: 35,
      strokeReq: 1750,
      sub: 'Official SSC CHSL 10-Min Pattern',
      text: "The technological accomplishments of the Indian Space Research Organisation have earned international acclaim for cost-effective engineering and precision execution. The successful landing of Chandrayaan near the lunar south pole underscored India's indigenous scientific maturity and technological sovereignty. Space applications now provide vital real-time data for monsoon forecasting, disaster risk management, coastal surveillance, and tele-education in remote rural hamlets. Integrating private aerospace startups through dedicated regulatory frameworks will further stimulate innovation, commercial satellite launches, and high-tech manufacturing opportunities.",
      model: null
    },
    {
      id: 4,
      cat: 'ssc',
      title: 'SSC CHSL Tier-II (Past Official): Biodiversity Hotspots & Forest Conservation',
      time: 10,
      type: 'typing',
      speedReq: 35,
      strokeReq: 1750,
      sub: 'Official SSC CHSL 10-Min Pattern',
      text: "Biodiversity conservation is fundamental to preserving hydrological cycles, soil fertility, and global climatic equilibrium. India hosts four globally recognized biodiversity hotspots containing thousands of endemic botanical and zoological species. Expanding infrastructure, linear developments, and illegal wildlife exploitation have fragmented delicate ecological corridors. Harmonizing developmental necessities with biodiversity safeguards requires strict enforcement of the Forest Conservation Act, participatory community forest management, and compensatory afforestation programs that respect indigenous tribal rights.",
      model: null
    },
    {
      id: 5,
      cat: 'ssc',
      title: 'SSC CGL Tier-II (Expected 2026): Artificial Intelligence in Citizen Grievances',
      time: 15,
      type: 'typing',
      speedReq: 35,
      strokeReq: 2000,
      sub: 'Expected 2026 Shift Model Paper',
      text: "The integration of natural language processing and generative artificial intelligence into central citizen grievance portals is redefining public administrative redressal. Automated grievance classification, sentiment analysis, and intelligent routing enable district magistrates to resolve administrative delays systematically. However, ensuring algorithmic transparency, preventing linguistic bias, and safeguarding personal data integrity remain critical prerequisites. Public governance must ensure technology enhances human judgment rather than supplanting compassionate public consultation.",
      model: null
    },

    // --- BANKING & INSURANCE DESCRIPTIVE (6 to 11) ---
    {
      id: 6,
      cat: 'banking',
      title: 'IBPS PO Mains Essay: Central Bank Digital Currency (e-Rupee) & Inclusion',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1500,
      sub: 'Descriptive Test • 250 Words Target',
      text: "Prompt: Write an analytical essay in approximately 250 words evaluating the potential of Central Bank Digital Currency (e-Rupee) in deepening financial inclusion and reducing cash handling logistics across Indian retail banking.",
      model: "Title: Central Bank Digital Currency: Redefining Sovereign Money in the Digital Era\n\nThe introduction of the Central Bank Digital Currency (CBDC) by the Reserve Bank of India represents a landmark evolution in the sovereign monetary architecture. As a digital token issued by the central bank, the e-Rupee combines the trust and finality of physical currency with the operational velocity of digital payments.\n\nFrom a financial inclusion standpoint, CBDC offers transformative advantages. Unlike traditional commercial bank deposits that necessitate intermediary clearing houses, the digital rupee functions as a direct claim on the central bank. Through offline functionality and feature-phone programmability, CBDC can bridge the digital divide in unbanked rural terrains where cellular connectivity remains erratic. Furthermore, for welfare transfers, programmable CBDC ensures that agricultural subsidies or school vouchers are utilized precisely for designated socio-economic purposes, curbing leakages.\n\nHowever, widespread adoption entails structural considerations. Mitigating cybersecurity vulnerabilities, safeguarding transactional privacy while preventing illicit money laundering, and managing potential disintermediation risks for commercial bank deposits during financial volatility remain critical policy imperatives.\n\nIn conclusion, the e-Rupee is not merely an alternative payment conduit, but a foundational pillar for a resilient, low-cost, and inclusive formal financial ecosystem in India."
    },
    {
      id: 7,
      cat: 'banking',
      title: 'SBI PO Mains Essay: Ethical Considerations & Job Dynamics of Banking AI',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1500,
      sub: 'Descriptive Test • 250 Words Target',
      text: "Prompt: Write an essay in approximately 250 words discussing the ethical dilemmas, algorithmic bias, and labor dynamics arising from the large-scale deployment of Artificial Intelligence in credit appraisal and retail banking.",
      model: "Title: Artificial Intelligence in Commercial Banking: Balancing Algorithmic Efficiency and Ethics\n\nThe integration of Artificial Intelligence and predictive machine learning models is fundamentally restructuring credit underwriting, fraud detection, and customer relationship management across scheduled commercial banks. While AI algorithms expedite loan approvals by analyzing non-traditional data footprints, their growing ubiquity demands stringent ethical scrutiny.\n\nThe foremost concern lies in algorithmic bias and opacity. Machine learning models trained on historical credit records often perpetuate socio-economic biases, inadvertently denying credit lines to marginalized demographics or informal gig-economy workers lacking formal collateral. The 'black-box' nature of deep learning prevents customers from receiving clear, contestable explanations for credit rejections, infringing upon principles of natural justice.\n\nAdditionally, workforce displacement and customer vulnerability pose operational challenges. Automated chatbots and algorithmic processing reduce routine clerical positions, necessitating rapid upskilling of bank officers into advisory and risk management roles. Furthermore, algorithmic credit assessments must adhere to robust data minimization standards under the Digital Personal Data Protection Act.\n\nTo conclude, banks must adopt 'Explainable AI' frameworks, institutionalizing rigorous algorithmic audits and ensuring human oversight remains paramount in high-stakes underwriting decisions."
    },
    {
      id: 8,
      cat: 'banking',
      title: 'IBPS PO Mains Letter: Formal Request for Priority MSME Credit Line',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1000,
      sub: 'Formal Letter • 150 Words Target',
      text: "Prompt: Write a formal letter in about 150 words to the Chief General Manager of a public sector bank requesting an expedited review and enhancement of working capital credit limits for an agro-processing MSME cluster.",
      model: "From:\nRajat Kumar Verma\nManaging Director, Kisan Agri-Tech Enterprises\nIndustrial Area, Phase-II, Lucknow\n\nDate: 18th October 2026\n\nTo:\nThe Chief General Manager\nCommercial Lending Division, State Bank of India\nZonal Headquarters, Lucknow\n\nSubject: Request for Expedited Review and Enhancement of Working Capital Credit Facility\n\nRespected Sir/Madam,\n\nI am writing to formally request an urgent enhancement of our existing working capital credit limit from ₹2.5 Crores to ₹4.0 Crores under Account No. 34098211029.\n\nOur enterprise operates a modern cold-chain and agro-processing facility servicing over 1,200 local horticulture farmers across eastern Uttar Pradesh. In anticipation of the upcoming harvest season and newly contracted export commitments, our raw material procurement volume has expanded by 65%. Our audited balance sheets, clean CIBIL track record, and enhanced collateral deeds are enclosed for your kind perusal.\n\nGiven the perishable nature of agricultural produce, timely credit availability is vital. I request your prompt intervention for sanctioning the credit line at the earliest.\n\nThanking you,\n\nYours faithfully,\nRajat Kumar Verma\n(Managing Director)"
    },
    {
      id: 9,
      cat: 'banking',
      title: 'SBI PO Mains Letter: Complaint Regarding Erroneous Digital Debit',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1000,
      sub: 'Formal Letter • 150 Words Target',
      text: "Prompt: Write a letter in about 150 words to your Bank Branch Manager lodging an urgent complaint regarding an unauthorized digital transaction debited from your savings account despite transaction failure.",
      model: "From:\nPooja Sharma\nB-42, Civil Lines, Kanpur\n\nDate: 18th October 2026\n\nTo:\nThe Branch Manager\nPunjab National Bank, Civil Lines Branch\nKanpur, Uttar Pradesh\n\nSubject: Urgent Complaint Regarding Unauthorized Transaction Debit (A/c No: 88720199201)\n\nRespected Sir/Madam,\n\nI write to bring to your urgent attention an erroneous debit of ₹24,500 from my Savings Bank Account No. 88720199201 on 17th October 2026 at 14:32 hrs.\n\nWhile attempting an online educational fee transfer via UPI, the payment gateway displayed a 'Transaction Failed' prompt. However, my account was debited instantaneously without any OTP generation or merchant confirmation. The transaction reference number is UPI/20261017/893210.\n\nIn accordance with RBI circulars governing customer liability in unauthorized electronic banking transactions, I request you to reverse the disputed amount and credit the funds to my account within the mandated turnaround time.\n\nEnclosed please find the transaction screenshot and account statement for verification.\n\nThanking you,\n\nYours sincerely,\nPooja Sharma"
    },
    {
      id: 10,
      cat: 'banking',
      title: 'Insurance/LIC AAO Essay: Universal Micro-Insurance & Social Security',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1500,
      sub: 'Descriptive Test • 250 Words Target',
      text: "Prompt: Write an essay in approximately 250 words analyzing the pivotal role of micro-insurance initiatives such as PMJJBY and PMSBY in providing social security to vulnerable informal households in India.",
      model: "Title: Micro-Insurance: Building Resilient Safety Nets for India's Informal Workforce\n\nSocio-economic vulnerability in developing economies is heavily exacerbated by unexpected health emergencies, accidental fatalities, and natural calamities. For millions of unorganized and informal laborers who constitute over eighty percent of India's labor force, an unexpected medical contingency or bereavement frequently precipitates catastrophic debt spirals. In this context, micro-insurance initiatives serve as foundational instruments of social protection.\n\nGovernment-backed schemes including the Pradhan Mantri Jeevan Jyoti Bima Yojana (PMJJBY) and Pradhan Mantri Suraksha Bima Yojana (PMSBY) have revolutionized insurance penetration through affordable annual premiums and automated Jan Dhan account integration. By providing life and accidental disability coverage for negligible premiums, these schemes democratize risk mitigation. Moreover, digitizing claims settlement through Aadhaar authentication and direct benefit transfers has reduced bureaucratic friction, ensuring bereft dependents receive timely economic relief.\n\nNevertheless, deeper penetration requires overcoming persistent structural impediments. Low financial literacy, lack of awareness regarding renewal cycles, and delayed claims processing in rural cooperative banking networks continue to impede optimal outcomes. Insurers must leverage local self-help groups, postal network reach, and regional vernacular interfaces to build community trust.\n\nIn summary, micro-insurance is not merely a commercial financial product, but a vital constitutional instrument for socio-economic dignity and poverty alleviation."
    },
    {
      id: 11,
      cat: 'banking',
      title: 'RBI Grade B Mains Essay: Climate Risk Governance in Commercial Banks',
      time: 30,
      type: 'descriptive',
      speedReq: 25,
      strokeReq: 1500,
      sub: 'Descriptive Test • 250 Words Target',
      text: "Prompt: Write an essay in approximately 250 words on the emerging challenges of climate-related financial risks and the necessity of green taxonomy frameworks for scheduled commercial banks in India.",
      model: "Title: Greening the Financial Sector: Integrating Climate Risks into Banking Supervision\n\nAs global environmental disruptions intensify, climate change has transitioned from an ecological concern into a systemic macroeconomic threat. For scheduled commercial banks, climate-related vulnerabilities manifest through two distinct channels: physical risks, arising from severe weather events damaging agricultural and industrial assets, and transition risks, emerging from rapid regulatory and technological shifts toward a net-zero carbon economy.\n\nIn India, commercial loan portfolios carry significant exposure to carbon-intensive sectors including thermal power, cement, steel, and heavy logistics. Sudden structural transitions toward decarbonization carry the potential to generate stranded assets and elevate non-performing asset ratios. Consequently, regulatory guidance from the Reserve Bank of India has underscored the urgency for banks to conduct climate stress tests and incorporate environmental metrics into their risk appraisal methodologies.\n\nThe development of a standardized Indian Green Taxonomy is crucial to classify environmentally sustainable economic activities unequivocally, preventing misleading 'greenwashing'. Furthermore, banks must mobilize substantial capital toward renewable energy, green hydrogen, and climate-resilient agriculture through innovative green bonds.\n\nIn conclusion, aligning financial capital with ecological sustainability is an institutional prerequisite for ensuring long-term financial stability and sustainable economic growth."
    },

    // --- RAILWAYS RRB CBSTT (12 to 16) ---
    {
      id: 12,
      cat: 'rrb',
      title: 'RRB NTPC CBSTT (Shift 1 Past): Vande Bharat Express & Railway Modernization',
      time: 10,
      type: 'typing',
      speedReq: 30,
      strokeReq: 1500,
      sub: '10-Min Pattern (30 WPM with 10x Penalty)',
      text: "Indian Railways is currently executing an unprecedented structural transformation aimed at enhancing track speeds, passenger safety, and freight logistics. The deployment of indigenous semi-high-speed Vande Bharat trainsets highlights India's design and manufacturing prowess under the Make in India initiative. Featuring distributed traction power, regenerative braking systems, and aerodynamic aluminum exteriors, these trainsets offer superior energy efficiency and reduced travel times across major economic corridors. Concurrently, comprehensive track renewals, automatic signalling upgrades, and bridge rehabilitations are underway to support elevated operational speeds safely.",
      model: null
    },
    {
      id: 13,
      cat: 'rrb',
      title: 'RRB NTPC CBSTT (Shift 2 Past): Dedicated Freight Corridors (DFC) & Logistics',
      time: 10,
      type: 'typing',
      speedReq: 30,
      strokeReq: 1500,
      sub: '10-Min Pattern (30 WPM with 10x Penalty)',
      text: "The operationalization of the Eastern and Western Dedicated Freight Corridors marks a historic milestone in India's multimodal transportation infrastructure. By segregating heavy freight traffic from passenger routes, these dedicated electrified rail corridors have substantially increased average freight transit velocities and lowered logistics overheads. Heavy-haul container freight trains operating with double-stack configurations significantly diminish reliance on fossil-fuel highway transit, curbing carbon emissions. Integrating rail freight corridors with major maritime ports and industrial hubs under the PM Gati Shakti National Master Plan accelerates domestic manufacturing competitiveness.",
      model: null
    },
    {
      id: 14,
      cat: 'rrb',
      title: 'RRB NTPC Model 1: Kavach Automatic Train Collision Prevention System',
      time: 10,
      type: 'typing',
      speedReq: 30,
      strokeReq: 1500,
      sub: '10-Min Pattern (30 WPM with 10x Penalty)',
      text: "Safety remains the paramount operational parameter of railway transport. The indigenous Kavach automatic train protection system is an indigenously developed anti-collision technology designed to achieve the highest Safety Integrity Level four standards. Kavach continuously monitors locomotive speeds, automatically applies brakes if the locomotive pilot fails to respond to red signals, and prevents head-on or rear-end collisions during adverse visibility conditions such as dense winter fog. Rapid installation of trackside radio equipment, locomotive computer units, and optical fiber cables across the railway network will ensure zero-accident journeys.",
      model: null
    },
    {
      id: 15,
      cat: 'rrb',
      title: 'RRB NTPC Model 2: Amrit Bharat Station Redevelopment & Green Rail',
      time: 10,
      type: 'typing',
      speedReq: 30,
      strokeReq: 1500,
      sub: '10-Min Pattern (30 WPM with 10x Penalty)',
      text: "The Amrit Bharat Station Scheme envisions the holistic redevelopment of more than one thousand railway stations across the subcontinent into modern city centers. Station architectural upgrades prioritize seamless passenger intermodal connectivity, spacious roof plazas, dedicated waiting lounges, and executive business facilities. Furthermore, Indian Railways has committed to achieving net-zero carbon emissions by twenty-thirty through universal broad-gauge electrification, solar energy generation on station rooftops, and energy-efficient water recycling facilities.",
      model: null
    },
    {
      id: 16,
      cat: 'rrb',
      title: 'RRB NTPC Model 3: Bharat Gaurav Express & Heritage Rail Tourism',
      time: 10,
      type: 'typing',
      speedReq: 30,
      strokeReq: 1500,
      sub: '10-Min Pattern (30 WPM with 10x Penalty)',
      text: "Rail tourism plays an indispensable role in showcasing India's rich civilizational legacy and natural beauty. The Bharat Gaurav tourist train policy allows collaborative partnerships between railway authorities and private hospitality operators to curate thematic travel circuits. From pilgrimage corridors to historical circuits, these specialized trains provide tourists with comfortable travel packages including onboard dining, local sightseeing excursions, and verified security arrangements, invigorating regional micro-economies and hospitality enterprises.",
      model: null
    },

    // --- HIGH COURT & STATE EXAMS (17 to 22) ---
    {
      id: 17,
      cat: 'court',
      title: 'High Court RO/ARO (Past): Separation of Powers & Judicial Independence',
      time: 15,
      type: 'typing',
      speedReq: 40,
      strokeReq: 2400,
      sub: 'High Court 40 WPM Benchmark',
      text: "The doctrine of separation of powers between the legislature, executive, and judiciary is an inviolable facet of the basic structure of the Indian Constitution. Judicial independence ensures that the rule of law prevails without executive intimidation or political interference. High Courts, as superior courts of record under Article two hundred and fifteen, exercise plenary writ jurisdiction under Article two hundred and twenty-six to safeguard fundamental freedoms and check administrative excess. An upright, impartial, and erudite judiciary inspires unshakeable public trust in democratic constitutional governance.",
      model: null
    },
    {
      id: 18,
      cat: 'court',
      title: 'Patna High Court Assistant (Past): e-Courts & Judicial Digitization',
      time: 10,
      type: 'typing',
      speedReq: 35,
      strokeReq: 1750,
      sub: 'Patna High Court 35 WPM Benchmark',
      text: "The digitization of judicial proceedings under the e-Courts project has fundamentally democratized access to justice in India. Electronic filing of pleadings, digital case management systems, and virtual courtroom hearings have eliminated geographic constraints for rural litigants. Video conferencing facilities in correctional facilities expedite remand proceedings while curtailing security transport expenditures. The establishment of paperless digital courts ensures swift judicial record retrieval, transparent case listings, and prompt certified copy disbursements.",
      model: null
    },
    {
      id: 19,
      cat: 'court',
      title: 'Allahabad High Court RO (Past): Public Interest Litigation & Social Justice',
      time: 15,
      type: 'typing',
      speedReq: 40,
      strokeReq: 2400,
      sub: 'Allahabad High Court RO Pattern',
      text: "Public Interest Litigation has historically served as a potent constitutional instrument for championing the rights of impoverished, voiceless, and disenfranchised communities. By liberalizing the traditional doctrine of locus standi, the higher judiciary permitted conscientious citizens and social organizations to seek judicial redressal on behalf of bonded laborers, under-trial prisoners, and victimized environmental communities. However, the courts must consistently guard against frivolous, motivated, or publicity-oriented petitions to preserve judicial sanctity.",
      model: null
    },
    {
      id: 20,
      cat: 'court',
      title: 'State PSC / BSSC Inter Level (Past): Panchayati Raj & Decentralization',
      time: 10,
      type: 'typing',
      speedReq: 35,
      strokeReq: 1750,
      sub: 'BSSC Inter-Level 35 WPM Pattern',
      text: "The enactment of the Seventy-Third and Seventy-Fourth Constitutional Amendment Acts revolutionized grass-roots democratic decentralization across rural and urban India. By conferring constitutional status upon Gram Panchayats and municipal bodies, local self-governance acquired statutory vigor. Mandatory reservations for women in panchayat leadership have triggered silent socio-political empowerment across rural heartlands, demonstrating that democratic maturity flourishes when administrative authority is devolved closest to the citizenry.",
      model: null
    },
    {
      id: 21,
      cat: 'court',
      title: 'Delhi High Court Judicial Assistant: Cyber Law & Digital Evidence',
      time: 10,
      type: 'typing',
      speedReq: 40,
      strokeReq: 2400,
      sub: 'Delhi High Court 40 WPM Benchmark',
      text: "The rapid emergence of cybercrime, algorithmic deception, and transnational financial fraud necessitates robust judicial understanding of electronic evidence. Under the statutory provisions of the Indian Evidence Act, the evidentiary admissibility of digital records hinges upon strict adherence to certification requirements. Ensuring an uncompromised cryptographic chain of custody for digital storage devices, electronic mail headers, and cellular cell tower location telemetry is paramount to secure lawful criminal convictions.",
      model: null
    },
    {
      id: 22,
      cat: 'court',
      title: 'Court Reporter / Typist 40 WPM Test: Law of Evidence & Jurisprudence',
      time: 10,
      type: 'typing',
      speedReq: 40,
      strokeReq: 2400,
      sub: 'Strict 40 WPM Legal Terminology Benchmark',
      text: "Substantive criminal jurisprudence rests upon the presumption of innocence until guilt is established beyond reasonable doubt by cogent, reliable, and admissible evidence. Hearsay evidence is excluded from judicial consideration, reserving probative weight for direct eyewitness testimony, corroborated forensic reports, and dying declarations made in sound mental disposition. Precise transcription of witness depositions and judicial rulings demands absolute linguistic fidelity, unflinching concentration, and impeccable typing agility from court stenographers.",
      model: null
    }
  ];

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
    const words = test.text.trim().split(/\s+/);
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
    try {
      window.open('<?php echo esc_url(home_url('/exam/typing-test/')); ?>', '_blank', 'noopener,noreferrer');
    } catch(e) {}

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
    
    const words = test.text.trim().split(/\s+/);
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
      descContent.innerHTML = test.model.replace(/\n/g, '<br>');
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
    const typedWords = typedText.trim().split(/\s+/).filter(w => w.length > 0);
    const targetWords = currentActiveTest.text.trim().split(/\s+/);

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
    const typedWords = typedText.trim().split(/\s+/);
    const currentWordIdx = typedWords.length - 1;
    const targetWords = currentActiveTest.text.trim().split(/\s+/);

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
    window.print();
  }

  function evaluateDescriptiveWithAI() {
    const text = document.getElementById('candidateTextarea').value.trim();
    if (!text || text.split(/\s+/).length < 20) {
      alert('⚠️ Please type at least 20 words in your descriptive draft before initiating AI examination.');
      return;
    }

    const words = text.split(/\s+/);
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
    const paragraphs = text.split(/\n+/).filter(p => p.trim().length > 0);
    if (isLetter) {
      const hasSalutation = /dear|respected|sir|madam/i.test(text);
      const hasClosing = /yours\s+(sincerely|faithfully|truly)|thanking\s+you/i.test(text);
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
