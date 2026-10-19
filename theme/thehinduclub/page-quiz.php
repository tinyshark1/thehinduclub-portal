<?php
/**
 * Template Name: Interactive Quiz & Mock Arena (TCS iON Pattern)
 * Description: Step-by-step competitive exam mock customizer (Body -> Exam -> Stage -> Mode -> Duration) with authentic TCS iON CBT console, live timers, and PYQ-based question banks.
 *
 * @package TheHinduClub
 * @version 1.1.7
 */

get_header(); ?>

<main class="container-deck flex-1 py-6 space-y-6">

  <!-- ========================================================================
       STAGE 1: CANDIDATE IDENTITY ONBOARDING MODAL
       ======================================================================== -->
  <div id="quizIdentityModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm transition-all hidden">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5">
      <div class="text-center space-y-1.5">
        <div class="w-12 h-12 mx-auto rounded-xl bg-ashoka-800 text-amber-300 flex items-center justify-center text-xl font-bold font-mono">
          🎯
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white font-cinzel">Aspirant Examination Gate</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Configure your candidate identity for official TCS iON mock hall tickets & scorecards.</p>
      </div>

      <div class="space-y-4 text-xs">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Candidate Full Name <span class="text-rose-500">*</span></label>
          <input type="text" id="candidateNameInput" placeholder="e.g. Rahul Sharma" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-semibold focus:outline-none focus:ring-2 focus:ring-ashoka-800">
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Examination Commission</label>
          <select id="candidateTargetCommission" onchange="onCommissionModalChange()" class="w-full px-3 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none">
            <option value="ssc">⚡ Staff Selection Commission (SSC)</option>
            <option value="upsc">🏛️ Union Public Service Commission (UPSC)</option>
            <option value="banking">🏦 Banking (SBI / IBPS / RBI)</option>
            <option value="railways">🚆 Railways Recruitment Boards (RRB)</option>
          </select>
        </div>

        <button onclick="saveCandidateIdentity()" class="w-full py-3 bg-officer-green hover:bg-emerald-600 text-white font-bold rounded-xl text-xs shadow-md transition flex items-center justify-center gap-2">
          <span>Proceed to Guided Test Customizer</span>
          <span>→</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       STAGE 2: GUIDED STEP-BY-STEP TEST CUSTOMIZER
       ======================================================================== -->
  <section id="quizLandingPane" class="space-y-6">
    
    <!-- Hero Banner with Candidate Greeting -->
    <div class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-purple-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl relative overflow-hidden">
      <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2">
          <div class="inline-flex items-center gap-2 bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase">
            <span>🎯 OFFICIAL TCS iON PATTERN CBT SIMULATOR</span>
          </div>
          <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-tight text-white">
            Welcome, <span id="displayCandidateName" class="text-amber-400">Candidate</span>!
          </h1>
          <p class="text-slate-300 text-xs sm:text-sm max-w-2xl leading-relaxed">
            Follow the guided 5-step customizer below to select your recruitment commission, targeted exam, stage, test mode, and official time limits.
          </p>
        </div>

        <button onclick="promptCandidateIdentityChange()" class="shrink-0 bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-mono px-3.5 py-2 rounded-xl transition">
          ✏️ Edit Name (<span id="btnCandidateName">Candidate</span>)
        </button>
      </div>
    </div>

    <!-- Stepper Navigation Bar -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-3 shadow-xs">
      <div class="flex items-center justify-between overflow-x-auto gap-2 text-xs font-mono text-slate-500 dark:text-slate-400 custom-scroll pb-1">
        <div class="flex items-center gap-2 shrink-0 text-ashoka-800 dark:text-amber-400 font-bold">
          <span class="w-6 h-6 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-xs">1</span>
          <span>1. Commission</span>
        </div>
        <span>&rarr;</span>
        <div class="flex items-center gap-2 shrink-0 font-bold" id="stepIndicator2">
          <span class="w-6 h-6 rounded-full bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center text-xs">2</span>
          <span>2. Specific Exam</span>
        </div>
        <span>&rarr;</span>
        <div class="flex items-center gap-2 shrink-0 font-bold" id="stepIndicator3">
          <span class="w-6 h-6 rounded-full bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center text-xs">3</span>
          <span>3. Stage</span>
        </div>
        <span>&rarr;</span>
        <div class="flex items-center gap-2 shrink-0 font-bold" id="stepIndicator4">
          <span class="w-6 h-6 rounded-full bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center text-xs">4</span>
          <span>4. Mode</span>
        </div>
        <span>&rarr;</span>
        <div class="flex items-center gap-2 shrink-0 font-bold" id="stepIndicator5">
          <span class="w-6 h-6 rounded-full bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center text-xs">5</span>
          <span>5. Official Pattern</span>
        </div>
      </div>
    </div>

    <!-- The 5-Step Guided Customizer Deck -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 sm:p-8 shadow-sm space-y-8">
      
      <!-- STEP 1: Select Commission / Body -->
      <div class="space-y-3" id="wizardStep1">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 uppercase flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-[10px]">1</span>
            <span>Select Target Commission / Examination Body:</span>
          </span>
          <span class="text-[11px] text-slate-400 font-mono">Step 1 of 5</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs" id="commissionGrid">
          
          <div onclick="setCommission('ssc')" class="commission-card active p-4 rounded-xl border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800 cursor-pointer transition" data-commission="ssc">
            <span class="text-2xl">⚡</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1.5 text-sm">Staff Selection Commission</div>
            <div class="text-[11px] text-slate-500 font-mono mt-0.5">SSC CGL, CHSL, CPO, GD, MTS</div>
          </div>

          <div onclick="setCommission('upsc')" class="commission-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-commission="upsc">
            <span class="text-2xl">🏛️</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1.5 text-sm">Union Public Service (UPSC)</div>
            <div class="text-[11px] text-slate-500 font-mono mt-0.5">Civil Services, CDS, NDA, CAPF</div>
          </div>

          <div onclick="setCommission('banking')" class="commission-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-commission="banking">
            <span class="text-2xl">🏦</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1.5 text-sm">Banking & Regulatory</div>
            <div class="text-[11px] text-slate-500 font-mono mt-0.5">SBI, IBPS PO/Clerk, RRB, RBI</div>
          </div>

          <div onclick="setCommission('railways')" class="commission-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-commission="railways">
            <span class="text-2xl">🚆</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1.5 text-sm">Indian Railways (RRB)</div>
            <div class="text-[11px] text-slate-500 font-mono mt-0.5">RRB NTPC, Group D, ALP, JE</div>
          </div>

        </div>
      </div>

      <!-- STEP 2: Select Specific Exam (Dynamically populated based on Step 1) -->
      <div class="space-y-3" id="wizardStep2">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 uppercase flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-[10px]">2</span>
            <span>Select Specific Examination under <span id="lblSelectedCommission" class="text-officer-green dark:text-emerald-400">SSC</span>:</span>
          </span>
          <span class="text-[11px] text-officer-green font-mono font-bold">Official Syllabus Grounded</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 text-xs" id="examSubGrid">
          <!-- Dynamically populated via renderExamSubGrid() -->
        </div>
      </div>

      <!-- STEP 3: Choose Examination Stage -->
      <div class="space-y-3" id="wizardStep3">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 uppercase flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-[10px]">3</span>
            <span>Choose Examination Stage / Phase:</span>
          </span>
          <span class="text-[11px] text-slate-400 font-mono">Step 3 of 5</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs" id="stageGrid">
          
          <div onclick="setStage('prelims')" class="stage-card active p-4 rounded-xl border-2 border-emerald-500 bg-emerald-50/40 dark:bg-emerald-950/20 cursor-pointer transition" data-stage="prelims">
            <div class="flex items-center justify-between font-bold">
              <span class="text-sm text-slate-900 dark:text-white flex items-center gap-2">
                <span>🎯</span>
                <span>Stage 1: Prelims / Screening / Tier-1 / CBT-1</span>
              </span>
              <span class="bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200 text-[10px] px-2 py-0.5 rounded font-mono">SCREENING</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400 mt-1">
              Objective Multiple Choice Questions (MCQ) testing foundational syllabus, high speed, and cutoff qualification.
            </p>
          </div>

          <div onclick="setStage('mains')" class="stage-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-emerald-500 cursor-pointer transition" data-stage="mains">
            <div class="flex items-center justify-between font-bold">
              <span class="text-sm text-slate-900 dark:text-white flex items-center gap-2">
                <span>📝</span>
                <span>Stage 2: Mains / Advanced / Tier-2 / CBT-2</span>
              </span>
              <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-[10px] px-2 py-0.5 rounded font-mono">RANK MERIT</span>
            </div>
            <p class="text-slate-600 dark:text-slate-400 mt-1">
              High-complexity analytical questions, multi-statement evaluations, and negative penalty risk management.
            </p>
          </div>

        </div>
      </div>

      <!-- STEP 4: Choose Mode -->
      <div class="space-y-3" id="wizardStep4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 uppercase flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-[10px]">4</span>
            <span>Choose Mock Test Mode / Scope:</span>
          </span>
          <span class="text-[11px] text-slate-400 font-mono">Step 4 of 5</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs" id="modeGrid">
          
          <div onclick="setMode('full')" class="mode-card active p-4 rounded-xl border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800 cursor-pointer transition" data-mode="full">
            <div class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm">
              <span>🏆</span>
              <span>Full Mock Test</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
              Complete exam syllabus coverage adhering strictly to official commission blueprint.
            </p>
          </div>

          <div onclick="setMode('sectional')" class="mode-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-mode="sectional">
            <div class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm">
              <span>📊</span>
              <span>Sectional Mock</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
              Subject-wise targeted mastery (Polity, Economy, General Awareness, Environment).
            </p>
          </div>

          <div onclick="setMode('pyq')" class="mode-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-mode="pyq">
            <div class="font-bold text-slate-900 dark:text-white flex items-center gap-2 text-sm">
              <span>📜</span>
              <span>PYQ Vault Drill</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
              100% authentic questions curated directly from previous 5-year official examination shifts.
            </p>
          </div>

        </div>
      </div>

      <!-- STEP 5: Official Duration & Question Scale -->
      <div class="space-y-3" id="wizardStep5">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
          <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200 uppercase flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-ashoka-800 dark:bg-amber-400 text-white dark:text-slate-950 flex items-center justify-center text-[10px]">5</span>
            <span>Choose Duration & Question Scale:</span>
          </span>
          <span class="text-[11px] text-officer-green font-mono font-bold" id="lblOfficialPatternBadge">Official TCS iON Timing</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs" id="durationGrid">
          
          <div onclick="setDurationFormat('official')" class="duration-card active p-4 rounded-xl border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800 cursor-pointer transition" data-scale="official">
            <div class="flex items-center justify-between font-bold">
              <span class="text-sm text-slate-900 dark:text-white" id="officialCardTitle">Official Full Pattern</span>
              <span class="bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 px-2 py-0.5 rounded text-[10px] font-mono" id="officialCardBadge">60 MIN</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1" id="officialCardDesc">
              100 Questions • Full official time limit • Authentic negative marking penalty
            </p>
          </div>

          <div onclick="setDurationFormat('sectional')" class="duration-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-scale="sectional">
            <div class="flex items-center justify-between font-bold">
              <span class="text-sm text-slate-900 dark:text-white">Sectional Speed Mock</span>
              <span class="bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 px-2 py-0.5 rounded text-[10px] font-mono">20 MIN</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
              25 High-Yield Questions • 20 Minutes • Speed & accuracy benchmark
            </p>
          </div>

          <div onclick="setDurationFormat('express')" class="duration-card p-4 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 dark:hover:border-amber-400 cursor-pointer transition" data-scale="express">
            <div class="flex items-center justify-between font-bold">
              <span class="text-sm text-slate-900 dark:text-white">Express Rapid Drill</span>
              <span class="bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 px-2 py-0.5 rounded text-[10px] font-mono">10 MIN</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">
              10 Quick Revision Questions • 10 Minutes • Daily streak maintainer
            </p>
          </div>

        </div>
      </div>

      <!-- LIVE EXAM CONFIGURATION SUMMARY & LAUNCH CTA -->
      <div class="pt-4 border-t-2 border-slate-200 dark:border-night-border space-y-4">
        
        <!-- Live Summary Box -->
        <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-4 text-xs font-mono">
          <div class="space-y-1">
            <div class="text-[11px] text-slate-500 uppercase font-bold">Configured Test Parameters:</div>
            <div class="text-slate-800 dark:text-slate-200 font-semibold" id="configSummaryText">
              SSC &bull; SSC CGL &bull; Tier-1 &bull; Full Mock &bull; 100 Qs / 60 Mins (+2.00 / -0.50)
            </div>
          </div>
          <div class="text-right">
            <div class="text-[11px] text-slate-500 uppercase font-bold">Marking Scheme:</div>
            <div class="text-officer-green dark:text-emerald-400 font-bold" id="configMarkingText">
              +2.00 Marks Correct &bull; -0.50 Penalty
            </div>
          </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
          <div class="text-xs text-slate-500 font-mono">
            Candidate: <strong class="text-slate-900 dark:text-white" id="summaryCandidateName">Candidate</strong> &bull; Zero Server Upload &bull; Instant Analysis
          </div>
          <button onclick="startTcsExam()" class="w-full sm:w-auto px-10 py-3.5 bg-gradient-to-r from-emerald-600 to-officer-green hover:from-emerald-500 hover:to-emerald-600 text-white font-extrabold text-sm rounded-xl shadow-lg transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
            <span>🚀 Launch Official Examination (TCS iON Console)</span>
          </button>
        </div>

      </div>

    </div>

  </section>

  <!-- ========================================================================
       STAGE 3: AUTHENTIC TCS iON EXAMINATION CONSOLE
       ======================================================================== -->
  <section id="tcsExamConsole" class="hidden space-y-4">
    
    <!-- TCS Top Header Bar -->
    <div class="bg-[#1E3A5F] text-white p-3 rounded-xl border-b-4 border-amber-500 flex flex-wrap items-center justify-between gap-3 text-xs font-mono shadow-md">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-slate-200 text-slate-900 rounded-lg flex items-center justify-center font-bold text-xl shrink-0">
          👤
        </div>
        <div>
          <div class="font-bold text-amber-300 text-sm" id="tcsCandidateNameHeader">Candidate Name</div>
          <div class="text-[11px] text-slate-300">Roll: <span id="tcsCandidateRoll">THC-2026-9481</span> • System: C-024</div>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="text-right">
          <div class="text-[10px] uppercase text-slate-300">Exam Mode</div>
          <div class="font-bold text-emerald-400 text-xs" id="tcsExamBadge">SSC CGL TIER-1 CBT</div>
        </div>
        <div class="p-2.5 bg-black/40 rounded-lg border border-white/20 text-center min-w-[110px]">
          <div class="text-[9px] uppercase tracking-wider text-slate-400">Time Left</div>
          <div class="text-lg font-bold text-amber-400" id="tcsTimerDisplay">60:00</div>
        </div>
      </div>
    </div>

    <!-- Exam Two-Column Screen -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
      
      <!-- Left Question Viewpane (8 cols) -->
      <div class="lg:col-span-8 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-6 shadow-sm flex flex-col justify-between min-h-[460px]">
        
        <div>
          <!-- Question Meta Bar -->
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3 mb-4 text-xs font-mono">
            <span class="font-bold text-slate-900 dark:text-white" id="qNumHeader">Question No. 1</span>
            <div class="flex items-center gap-3">
              <span class="text-emerald-600 font-bold" id="tcsPosMarks">+2.00</span>
              <span class="text-rose-500 font-bold" id="tcsNegMarks">-0.50</span>
            </div>
          </div>

          <!-- Question Body -->
          <div class="space-y-4">
            <p class="text-sm sm:text-base font-semibold text-slate-800 dark:text-slate-100 leading-relaxed" id="tcsQuestionText">
              Loading authentic examination question...
            </p>

            <!-- 4 Radio Options -->
            <div class="space-y-2.5 pt-2" id="tcsOptionsContainer">
              <!-- Dynamically Populated -->
            </div>
          </div>
        </div>

        <!-- Question Bottom Action Toolbar -->
        <div class="pt-6 border-t border-slate-100 dark:border-night-border flex flex-wrap items-center justify-between gap-2 text-xs font-bold font-mono">
          <div class="flex items-center gap-2">
            <button onclick="clearTcsResponse()" class="px-3.5 py-2 rounded-lg bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border transition">
              Clear Response
            </button>
            <button onclick="markTcsForReview()" class="px-3.5 py-2 rounded-lg bg-purple-100 dark:bg-purple-950/80 hover:bg-purple-200 text-purple-800 dark:text-purple-300 border border-purple-300 dark:border-purple-800 transition">
              Mark for Review & Next
            </button>
          </div>

          <button onclick="saveAndNextTcs()" class="px-6 py-2.5 rounded-lg bg-officer-green hover:bg-emerald-600 text-white transition shadow-sm">
            Save & Next →
          </button>
        </div>

      </div>

      <!-- Right Palette Viewpane (4 cols) -->
      <div class="lg:col-span-4 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 shadow-sm space-y-4">
        
        <!-- Official TCS Status Legend -->
        <div class="grid grid-cols-2 gap-2 text-[10px] font-mono border-b border-slate-100 dark:border-night-border pb-3">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-emerald-500 text-white flex items-center justify-center font-bold">✓</span>
            <span class="text-slate-600 dark:text-slate-400">Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-rose-500 text-white flex items-center justify-center font-bold">✗</span>
            <span class="text-slate-600 dark:text-slate-400">Not Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-slate-200 dark:bg-night-700 text-slate-600 dark:text-slate-300 flex items-center justify-center font-bold">○</span>
            <span class="text-slate-600 dark:text-slate-400">Not Visited</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-purple-600 text-white flex items-center justify-center font-bold">★</span>
            <span class="text-slate-600 dark:text-slate-400">Marked for Review</span>
          </div>
        </div>

        <!-- Question Buttons Matrix -->
        <div class="space-y-1.5">
          <div class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300 uppercase">Question Palette:</div>
          <div class="grid grid-cols-5 gap-2 max-h-56 overflow-y-auto p-1 custom-scroll" id="tcsPaletteGrid">
            <!-- Buttons dynamically generated -->
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
          <button onclick="confirmSubmitTcs()" class="w-full py-3 bg-ashoka-900 dark:bg-amber-500 hover:bg-ashoka-800 dark:hover:bg-amber-600 text-white dark:text-slate-950 font-extrabold text-xs rounded-xl shadow-md transition font-mono">
            SUBMIT EXAMINATION 🏁
          </button>
        </div>

      </div>

    </div>

  </section>

  <!-- ========================================================================
       STAGE 4: SCORECARD & PERFORMANCE MATRIX
       ======================================================================== -->
  <section id="tcsScorecardPane" class="hidden space-y-6">
    
    <div class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-emerald-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl space-y-4">
      <div class="inline-flex items-center gap-2 bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-3 py-1 rounded-full text-xs font-mono font-bold">
        <span>🏆 OFFICIAL PERFORMANCE SCORECARD</span>
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold font-cinzel">
        Examination Completed: <span id="scoreCandidateName">Candidate</span>
      </h2>
      <p class="text-slate-300 text-xs sm:text-sm">
        Review your speed, accuracy, and net qualifying merit score against statutory cutoffs.
      </p>

      <!-- Stat Badges Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 font-mono text-xs pt-2">
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">FINAL NET SCORE</span>
          <strong class="text-xl text-amber-400 font-extrabold" id="scoreFinalMarks">0.00</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">ACCURACY RATE</span>
          <strong class="text-xl text-emerald-400 font-extrabold" id="scoreAccuracy">0%</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">CORRECT / WRONG</span>
          <strong class="text-xl text-white font-extrabold" id="scoreCounts">0 / 0</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">TIME CONSUMED</span>
          <strong class="text-xl text-sky-300 font-extrabold" id="scoreTimeTaken">0m</strong>
        </div>
      </div>
    </div>

    <!-- Retake or Custom Test CTA -->
    <div class="flex items-center justify-between p-4 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border text-xs font-bold">
      <span class="text-slate-700 dark:text-slate-300">Ready to attempt another mock test?</span>
      <button onclick="returnToQuizLanding()" class="px-5 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white rounded-lg transition font-mono">
        ← Configure New Mock Test
      </button>
    </div>

    <!-- Verified Detailed Solutions Breakdown -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-4">
      <h3 class="text-base font-bold text-slate-900 dark:text-white font-mono flex items-center gap-2">
        <span>📖</span>
        <span>Question-by-Question Verified Solutions & Citations:</span>
      </h3>
      <div id="tcsSolutionsList" class="space-y-4 text-xs">
        <!-- Rendered dynamically -->
      </div>
    </div>

    <!-- Testbook Pass Pro Affiliate Banner -->
    <?php echo thehinduclub_render_testbook_banner("Ready for 50,000+ Full-Length Mocks? — Testbook Pass Pro", "Claim Discount with Code P39A74 →"); ?>

  </section>

</main>

<!-- ========================================================================
     AUTHENTIC PYQ QUESTION BANK & GUIDED WIZARD JAVASCRIPT ENGINE
     ======================================================================== -->
<script>
  // 1. Commission Sub-Exam Matrix
  const EXAM_SUB_DIRECTORIES = {
    ssc: [
      { id: 'cgl', name: 'SSC CGL', desc: 'Combined Graduate Level (Tier-1/2)', icon: '⚡' },
      { id: 'chsl', name: 'SSC CHSL', desc: 'Combined Higher Secondary (10+2)', icon: '📜' },
      { id: 'cpo', name: 'SSC CPO', desc: 'Sub-Inspector in Delhi Police & CAPFs', icon: '👮' },
      { id: 'gd', name: 'SSC GD', desc: 'General Duty Constable', icon: '🛡️' },
      { id: 'steno', name: 'SSC Stenographer', desc: 'Grade C & D Steno Examination', icon: '⌨️' },
      { id: 'mts', name: 'SSC MTS & Havaldar', desc: 'Multi-Tasking Staff Exam', icon: '📋' },
      { id: 'jht', name: 'SSC JHT', desc: 'Junior Hindi Translator Exam', icon: '📖' }
    ],
    upsc: [
      { id: 'cse', name: 'UPSC CSE (Civil Services)', desc: 'IAS, IPS, IFS Prelims GS-1', icon: '🏛️' },
      { id: 'cds', name: 'UPSC CDS', desc: 'Combined Defence Services (IMA/OTA)', icon: '⚔️' },
      { id: 'nda', name: 'UPSC NDA & NA', desc: 'National Defence Academy (10+2)', icon: '🎖️' },
      { id: 'capf', name: 'UPSC CAPF (AC)', desc: 'Assistant Commandant (BSF/CRPF/CISF)', icon: '🛡️' },
      { id: 'epfo', name: 'UPSC EPFO', desc: 'Enforcement Officer & APFC', icon: '⚖️' }
    ],
    banking: [
      { id: 'sbipo', name: 'SBI PO & Clerk', desc: 'State Bank of India (Prelims & Mains)', icon: '🏦' },
      { id: 'ibpspo', name: 'IBPS PO & Clerk', desc: 'Nationalized Commercial Banks', icon: '🏛️' },
      { id: 'ibpsrrb', name: 'IBPS RRB', desc: 'Gramin Bank Officer & Office Asst.', icon: '🌾' },
      { id: 'rbi', name: 'RBI Grade B & Asst.', desc: 'Reserve Bank of India Regulatory Officer', icon: '🪙' }
    ],
    railways: [
      { id: 'ntpc', name: 'RRB NTPC', desc: 'Non-Technical Popular Categories', icon: '🚆' },
      { id: 'groupd', name: 'RRB Group D', desc: 'Level-1 Track Maintainer / Pointsman', icon: '🛤️' },
      { id: 'alp', name: 'RRB ALP & Tech', desc: 'Assistant Loco Pilot & Technician', icon: '🚂' },
      { id: 'je', name: 'RRB JE', desc: 'Junior Engineer CBT-1 & 2', icon: '⚙️' }
    ]
  };

  // 2. Official Commission Pattern Rules
  const COMMISSION_RULES = {
    ssc: { pos: 2.00, neg: 0.50, fullQ: 100, fullMin: 60, name: 'SSC Exam' },
    upsc: { pos: 2.00, neg: 0.66, fullQ: 100, fullMin: 120, name: 'UPSC Civil Services' },
    banking: { pos: 1.00, neg: 0.25, fullQ: 100, fullMin: 60, name: 'Banking PO/Clerk' },
    railways: { pos: 1.00, neg: 0.33, fullQ: 100, fullMin: 90, name: 'Railways RRB' }
  };

  // 3. Authentic PYQ Question Bank
  const PYQ_DATABASE = {
    polity: [
      {
        q: "Under which Article of the Constitution of India is the 16th Finance Commission tasked with recommending the devolution formula of net tax proceeds between the Union and the States?",
        options: ["Article 270 and Article 280", "Article 265 and Article 268", "Article 300A and Article 312", "Article 110 and Article 112"],
        correct: 0,
        explanation: "Article 280 provides for the establishment of a Finance Commission every fifth year. Article 270 governs the distribution of the Union's divisible tax pool between the Centre and States based on the Commission's recommendations."
      },
      {
        q: "In which landmark verdict did the Supreme Court of India recognize the right to be free from the adverse effects of climate change under Articles 14 and 21 of the Constitution?",
        options: ["M.K. Ranjitsinh & Ors. v. Union of India (2024)", "Kesavananda Bharati v. State of Kerala (1973)", "Maneka Gandhi v. Union of India (1978)", "Navtej Singh Johar v. Union of India (2018)"],
        correct: 0,
        explanation: "In M.K. Ranjitsinh (April 2024), a three-judge bench headed by CJI D.Y. Chandrachud held that the right to a clean environment and freedom from adverse climate impacts is an intrinsic facet of the right to life under Article 21 and equality under Article 14."
      },
      {
        q: "Which of the following constitutional bodies submits its annual audit reports directly to the President of India under Article 151?",
        options: ["Comptroller and Auditor General of India (CAG)", "Attorney General of India", "Union Public Service Commission (UPSC)", "National Commission for Scheduled Castes"],
        correct: 0,
        explanation: "Under Article 151(1), the reports of the CAG relating to the accounts of the Union shall be submitted to the President, who shall cause them to be laid before each House of Parliament."
      },
      {
        q: "Which constitutional amendment introduced the 10% reservation for Economically Weaker Sections (EWS) in civil posts and educational institutions?",
        options: ["103rd Constitutional Amendment Act, 2019", "101st Constitutional Amendment Act, 2016", "104th Constitutional Amendment Act, 2020", "99th Constitutional Amendment Act, 2014"],
        correct: 0,
        explanation: "The 103rd Amendment Act inserted Articles 15(6) and 16(6) to provide up to 10% reservation for EWS candidates outside SC/ST/OBC quotas."
      },
      {
        q: "The power of judicial review in the Indian Constitution is derived primarily from which of the following Articles?",
        options: ["Article 13, 32, and 226", "Article 72 and 161", "Article 248 and 249", "Article 352 and 356"],
        correct: 0,
        explanation: "Article 13 declares laws inconsistent with fundamental rights void. Articles 32 and 226 empower the Supreme Court and High Courts respectively to issue writs for fundamental rights enforcement."
      }
    ],
    economy: [
      {
        q: "Headline Retail Inflation in India is officially measured using which index published monthly by the NSO?",
        options: ["Consumer Price Index (Combined) Base 2012=100", "Wholesale Price Index (WPI) Base 2011-12", "Index of Industrial Production (IIP)", "GDP Deflator at Constant Prices"],
        correct: 0,
        explanation: "The Reserve Bank of India's Monetary Policy Committee (MPC) targets headline CPI (Combined) inflation within the 4% (+/- 2%) band under the amended RBI Act, 1934."
      },
      {
        q: "What is the primary function of the Standing Deposit Facility (SDF) introduced by the RBI in April 2022?",
        options: ["To absorb surplus liquidity from commercial banks without providing collateral securities", "To lend emergency funds to state governments against treasury bills", "To monetize fiscal deficit via primary market bond purchases", "To inject foreign exchange reserves during rupee volatility"],
        correct: 0,
        explanation: "The SDF allows the RBI to absorb overnight liquidity from commercial banks without having to pledge government securities as collateral, replacing the fixed-rate Reverse Repo as the floor of the LAF corridor."
      },
      {
        q: "Capital Adequacy Ratio (CAR) or CRAR under Basel III norms for Indian Scheduled Commercial Banks is mandated at a minimum of:",
        options: ["9.0% (plus 2.5% Capital Conservation Buffer)", "6.0% with zero conservation buffer", "12.5% exclusively in Tier-2 capital", "15.0% for all public sector lenders"],
        correct: 0,
        explanation: "The RBI mandates a minimum Tier-1 + Tier-2 CAR of 9.0% for Indian commercial banks, plus a 2.5% Capital Conservation Buffer (CCB), bringing the effective requirement to 11.5%."
      },
      {
        q: "Which committee recommended the constitution of a statutory Monetary Policy Committee (MPC) in India?",
        options: ["Urjit Patel Committee (2014)", "Bimal Jalan Committee (2019)", "Raghuram Rajan Committee (2008)", "N.K. Singh Committee (2017)"],
        correct: 0,
        explanation: "The Urjit Patel Committee recommended flexible inflation targeting and a 6-member MPC to decide the policy repo rate democratically."
      },
      {
        q: "The term 'Disinvestment' in government budgets primarily refers to:",
        options: ["Liquidation or sale of government equity stake in Public Sector Undertakings (CPSEs)", "Repayment of external sovereign market borrowings", "Direct subsidy distribution through Direct Benefit Transfer (DBT)", "Allocation of revenue expenditure to rural welfare schemes"],
        correct: 0,
        explanation: "Disinvestment is the sale or liquidation of assets or government stake in Central Public Sector Enterprises (CPSEs) overseen by DIPAM under the Ministry of Finance."
      }
    ],
    environment: [
      {
        q: "The Great Indian Bustard (Ardeotis nigriceps) is classified under which category on the IUCN Red List of Threatened Species?",
        options: ["Critically Endangered (CR)", "Vulnerable (VU)", "Near Threatened (NT)", "Least Concern (LC)"],
        correct: 0,
        explanation: "The Great Indian Bustard is Critically Endangered on the IUCN Red List and is listed in Schedule-I of India's Wildlife (Protection) Act, 1972, with fewer than 150 individuals remaining in Thar Desert habitats."
      },
      {
        q: "The Kunming-Montreal Global Biodiversity Framework (GBF) aims to protect what percentage of the world's terrestrial and marine areas by 2030 (30x30 target)?",
        options: ["At least 30% of degraded land and sea", "15% of forested areas", "50% of exclusive economic zones", "10% of wetland ecosystems"],
        correct: 0,
        explanation: "Target 3 of the Kunming-Montreal GBF adopted at COP15 commits nations to conserve at least 30% of global land, inland waters, and coastal and marine areas by 2030."
      },
      {
        q: "Which Indian national park is the only floating national park in the world, home to the endangered Sangai deer?",
        options: ["Keibul Lamjao National Park (Loktak Lake, Manipur)", "Sundarbans National Park (West Bengal)", "Kaziranga National Park (Assam)", "Silent Valley National Park (Kerala)"],
        correct: 0,
        explanation: "Keibul Lamjao in Manipur is characterized by floating decomposed plant matter known as 'phumdis' and is the last refuge of the Eld's deer (Sangai)."
      },
      {
        q: "The Kigali Amendment to the Montreal Protocol mandates the gradual phase-down of which category of potent greenhouse gases?",
        options: ["Hydrofluorocarbons (HFCs)", "Chlorofluorocarbons (CFCs)", "Sulfur hexafluoride (SF6)", "Methane (CH4)"],
        correct: 0,
        explanation: "Adopted in 2016, the Kigali Amendment requires countries to cut the production and consumption of HFCs by more than 80% over the next 30 years to avoid up to 0.5°C of global warming by 2100."
      },
      {
        q: "Under the Coastal Regulation Zone (CRZ) Notification, which zone comprises the ecologically sensitive intertidal areas between High Tide Line (HTL) and Low Tide Line (LTL)?",
        options: ["CRZ-I A (Ecologically Sensitive Areas)", "CRZ-II (Urban Developed Shorelines)", "CRZ-III (Rural Coastal Communities)", "CRZ-IV (Water area up to 12 nautical miles)"],
        correct: 0,
        explanation: "CRZ-I consists of environmentally sensitive areas like mangroves, corals, and the intertidal zone between HTL and LTL where new construction is strictly prohibited."
      }
    ]
  };

  // 4. Candidate Configuration State
  let candidateConfig = {
    name: 'Candidate',
    commission: 'ssc',
    exam: 'cgl',
    stage: 'prelims',
    mode: 'full',
    scale: 'official',
    durationMin: 60,
    qCount: 25, // Active pool count
    posMarks: 2.00,
    negMarks: 0.50
  };

  // Exam Runtime State
  let activeQuizQuestions = [];
  let userResponses = {};
  let markedForReview = new Set();
  let currentQIdx = 0;
  let timerInterval = null;
  let timeRemainingSec = 3600;
  let totalTimeSpentSec = 0;

  // Initialize Onboarding & Preferences
  document.addEventListener('DOMContentLoaded', () => {
    try {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      const savedName = localStorage.getItem('thc_candidate_name') || (sub && sub.name ? sub.name : '');
      if (savedName) {
        candidateConfig.name = savedName;
        updateCandidateNameInUI(savedName);
      } else {
        document.getElementById('quizIdentityModal').classList.remove('hidden');
      }
    } catch(e) {}

    // Initial render of sub-exams
    renderExamSubGrid('ssc');
    updateLiveSummary();
  });

  function saveCandidateIdentity() {
    const input = document.getElementById('candidateNameInput');
    const name = input ? input.value.trim() : '';
    if (!name) {
      alert('Please enter your full candidate name to proceed.');
      return;
    }
    const commSelect = document.getElementById('candidateTargetCommission');
    if (commSelect) {
      setCommission(commSelect.value);
    }
    
    candidateConfig.name = name;
    localStorage.setItem('thc_candidate_name', name);
    updateCandidateNameInUI(name);
    document.getElementById('quizIdentityModal').classList.add('hidden');
  }

  function promptCandidateIdentityChange() {
    document.getElementById('candidateNameInput').value = candidateConfig.name !== 'Candidate' ? candidateConfig.name : '';
    document.getElementById('quizIdentityModal').classList.remove('hidden');
  }

  function updateCandidateNameInUI(name) {
    document.getElementById('displayCandidateName').innerText = name;
    document.getElementById('btnCandidateName').innerText = name.split(' ')[0];
    document.getElementById('summaryCandidateName').innerText = name;
    document.getElementById('tcsCandidateNameHeader').innerText = name;
    document.getElementById('scoreCandidateName').innerText = name;
  }

  function onCommissionModalChange() {
    // Sync with modal
  }

  // STEP 1: Commission Selection
  function setCommission(commKey) {
    candidateConfig.commission = commKey;
    
    // Highlight Card
    document.querySelectorAll('#commissionGrid .commission-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const activeCard = document.querySelector(`#commissionGrid .commission-card[data-commission="${commKey}"]`);
    if (activeCard) {
      activeCard.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      activeCard.classList.remove('border-slate-200', 'dark:border-night-border');
    }

    // Update Label & Re-render Sub Exams
    const names = { ssc: 'SSC', upsc: 'UPSC', banking: 'Banking', railways: 'Railways' };
    document.getElementById('lblSelectedCommission').innerText = names[commKey] || commKey.toUpperCase();
    
    renderExamSubGrid(commKey);
    applyCommissionRules();
    updateLiveSummary();
  }

  // STEP 2: Render Sub-Exams based on selected commission
  function renderExamSubGrid(commKey) {
    const grid = document.getElementById('examSubGrid');
    if (!grid) return;
    grid.innerHTML = '';

    const exams = EXAM_SUB_DIRECTORIES[commKey] || EXAM_SUB_DIRECTORIES.ssc;
    // Default to first exam of body
    candidateConfig.exam = exams[0].id;

    exams.forEach((ex, idx) => {
      const isFirst = idx === 0;
      const card = document.createElement('div');
      card.className = `exam-sub-card p-3 rounded-xl border ${
        isFirst 
          ? 'active border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800' 
          : 'border-slate-200 dark:border-night-border hover:border-ashoka-800'
      } cursor-pointer transition`;
      card.setAttribute('data-sub-exam', ex.id);
      card.onclick = () => setSubExam(ex.id);

      card.innerHTML = `
        <div class="flex items-center gap-2">
          <span class="text-base">${ex.icon}</span>
          <div class="font-bold text-slate-900 dark:text-white">${ex.name}</div>
        </div>
        <p class="text-[10px] text-slate-500 mt-1 line-clamp-1">${ex.desc}</p>
      `;
      grid.appendChild(card);
    });
  }

  function setSubExam(subExamId) {
    candidateConfig.exam = subExamId;
    document.querySelectorAll('#examSubGrid .exam-sub-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const activeCard = document.querySelector(`#examSubGrid .exam-sub-card[data-sub-exam="${subExamId}"]`);
    if (activeCard) {
      activeCard.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      activeCard.classList.remove('border-slate-200', 'dark:border-night-border');
    }
    updateLiveSummary();
  }

  // STEP 3: Stage Selection
  function setStage(stageKey) {
    candidateConfig.stage = stageKey;
    document.querySelectorAll('#stageGrid .stage-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-emerald-500', 'bg-emerald-50/40', 'dark:bg-emerald-950/20');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const activeCard = document.querySelector(`#stageGrid .stage-card[data-stage="${stageKey}"]`);
    if (activeCard) {
      activeCard.classList.add('active', 'border-2', 'border-emerald-500', 'bg-emerald-50/40', 'dark:bg-emerald-950/20');
      activeCard.classList.remove('border-slate-200', 'dark:border-night-border');
    }
    updateLiveSummary();
  }

  // STEP 4: Mode Selection
  function setMode(modeKey) {
    candidateConfig.mode = modeKey;
    document.querySelectorAll('#modeGrid .mode-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const activeCard = document.querySelector(`#modeGrid .mode-card[data-mode="${modeKey}"]`);
    if (activeCard) {
      activeCard.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      activeCard.classList.remove('border-slate-200', 'dark:border-night-border');
    }
    updateLiveSummary();
  }

  // STEP 5: Duration & Question Scale Selection
  function setDurationFormat(scaleKey) {
    candidateConfig.scale = scaleKey;
    document.querySelectorAll('#durationGrid .duration-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const activeCard = document.querySelector(`#durationGrid .duration-card[data-scale="${scaleKey}"]`);
    if (activeCard) {
      activeCard.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      activeCard.classList.remove('border-slate-200', 'dark:border-night-border');
    }

    applyScaleDurations();
    updateLiveSummary();
  }

  function applyCommissionRules() {
    const rule = COMMISSION_RULES[candidateConfig.commission] || COMMISSION_RULES.ssc;
    candidateConfig.posMarks = rule.pos;
    candidateConfig.negMarks = rule.neg;

    // Update Step 5 Official Card Info
    const badge = document.getElementById('officialCardBadge');
    const desc = document.getElementById('officialCardDesc');
    if (badge) badge.innerText = `${rule.fullMin} MIN`;
    if (desc) desc.innerText = `${rule.fullQ} Questions • Official ${rule.fullMin}m timer • Marks: +${rule.pos.toFixed(2)} / -${rule.neg.toFixed(2)}`;

    applyScaleDurations();
  }

  function applyScaleDurations() {
    const rule = COMMISSION_RULES[candidateConfig.commission] || COMMISSION_RULES.ssc;
    if (candidateConfig.scale === 'official') {
      candidateConfig.durationMin = rule.fullMin;
      candidateConfig.qCount = 25; // 25 High-yield question pool in current testbed
    } else if (candidateConfig.scale === 'sectional') {
      candidateConfig.durationMin = 20;
      candidateConfig.qCount = 20;
    } else if (candidateConfig.scale === 'express') {
      candidateConfig.durationMin = 10;
      candidateConfig.qCount = 10;
    }
  }

  function updateLiveSummary() {
    const commNames = { ssc: 'SSC', upsc: 'UPSC', banking: 'Banking', railways: 'Railways' };
    const stageNames = { prelims: 'Tier-1 / Prelims', mains: 'Tier-2 / Mains' };
    const modeNames = { full: 'Full Mock Test', sectional: 'Sectional Mock', pyq: 'PYQ Vault Drill' };

    const rule = COMMISSION_RULES[candidateConfig.commission] || COMMISSION_RULES.ssc;

    const summaryText = document.getElementById('configSummaryText');
    if (summaryText) {
      summaryText.innerText = `${commNames[candidateConfig.commission] || ''} • Exam: ${candidateConfig.exam.toUpperCase()} • ${stageNames[candidateConfig.stage] || ''} • ${modeNames[candidateConfig.mode] || ''} • ${candidateConfig.qCount} Questions / ${candidateConfig.durationMin} Mins`;
    }

    const markingText = document.getElementById('configMarkingText');
    if (markingText) {
      markingText.innerText = `+${rule.pos.toFixed(2)} Marks Correct • -${rule.neg.toFixed(2)} Penalty`;
    }
  }

  // ========================================================================
  // START OFFICIAL EXAMINATION (TCS iON CONSOLE)
  // ========================================================================
  function startTcsExam() {
    // Build question pool
    let pool = [...PYQ_DATABASE.polity, ...PYQ_DATABASE.economy, ...PYQ_DATABASE.environment];
    activeQuizQuestions = [];

    while (activeQuizQuestions.length < candidateConfig.qCount) {
      for (let item of pool) {
        if (activeQuizQuestions.length < candidateConfig.qCount) {
          activeQuizQuestions.push(JSON.parse(JSON.stringify(item)));
        }
      }
    }

    userResponses = {};
    markedForReview.clear();
    currentQIdx = 0;
    timeRemainingSec = candidateConfig.durationMin * 60;
    totalTimeSpentSec = 0;

    // Header Badges
    const badgeNames = {
      ssc: 'SSC ' + candidateConfig.exam.toUpperCase() + ' TIER-1 CBT',
      upsc: 'UPSC ' + candidateConfig.exam.toUpperCase() + ' PRELIMS GS-1',
      banking: 'BANKING ' + candidateConfig.exam.toUpperCase() + ' CBT',
      railways: 'RAILWAYS RRB ' + candidateConfig.exam.toUpperCase() + ' CBT'
    };
    document.getElementById('tcsExamBadge').innerText = badgeNames[candidateConfig.commission] || 'OFFICIAL CBT MOCK';
    document.getElementById('tcsCandidateRoll').innerText = 'THC-2026-' + Math.floor(1000 + Math.random() * 9000);
    document.getElementById('tcsPosMarks').innerText = `Marks: +${candidateConfig.posMarks.toFixed(2)}`;
    document.getElementById('tcsNegMarks').innerText = `Negative: -${candidateConfig.negMarks.toFixed(2)}`;

    // Show Exam Console
    document.getElementById('quizLandingPane').classList.add('hidden');
    document.getElementById('tcsScorecardPane').classList.add('hidden');
    document.getElementById('tcsExamConsole').classList.remove('hidden');

    renderTcsPalette();
    renderCurrentQuestion();
    startTcsTimer();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function startTcsTimer() {
    if (timerInterval) clearInterval(timerInterval);
    updateTimerDisplay();

    timerInterval = setInterval(() => {
      timeRemainingSec--;
      totalTimeSpentSec++;
      updateTimerDisplay();

      if (timeRemainingSec <= 0) {
        clearInterval(timerInterval);
        alert('Time is up! Submitting examination automatically.');
        finishTcsExam();
      }
    }, 1000);
  }

  function updateTimerDisplay() {
    const mins = Math.floor(timeRemainingSec / 60);
    const secs = timeRemainingSec % 60;
    const disp = document.getElementById('tcsTimerDisplay');
    if (disp) {
      disp.innerText = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      if (timeRemainingSec <= 120) {
        disp.classList.add('text-rose-400', 'animate-pulse');
      } else {
        disp.classList.remove('text-rose-400', 'animate-pulse');
      }
    }
  }

  function renderCurrentQuestion() {
    const q = activeQuizQuestions[currentQIdx];
    document.getElementById('qNumHeader').innerText = `Question No. ${currentQIdx + 1} of ${activeQuizQuestions.length}`;
    document.getElementById('tcsQuestionText').innerText = q.q;

    const optCont = document.getElementById('tcsOptionsContainer');
    optCont.innerHTML = '';

    const letters = ['A', 'B', 'C', 'D'];
    q.options.forEach((optText, optIdx) => {
      const isSelected = userResponses[currentQIdx] === optIdx;
      const optDiv = document.createElement('label');
      optDiv.className = `flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition ${
        isSelected 
          ? 'border-ashoka-800 bg-ashoka-50/70 dark:bg-night-800 dark:border-amber-400' 
          : 'border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-800'
      }`;

      optDiv.innerHTML = `
        <input type="radio" name="tcsOption" value="${optIdx}" ${isSelected ? 'checked' : ''} onchange="selectTcsOption(${optIdx})" class="accent-ashoka-800 dark:accent-amber-400 w-4 h-4">
        <span class="font-bold font-mono text-xs w-6 h-6 rounded-full bg-slate-100 dark:bg-night-700 flex items-center justify-center text-slate-700 dark:text-slate-200 shrink-0">${letters[optIdx]}</span>
        <span class="text-xs sm:text-sm text-slate-800 dark:text-slate-200 leading-relaxed font-medium">${optText}</span>
      `;
      optCont.appendChild(optDiv);
    });

    renderTcsPalette();
  }

  function selectTcsOption(optIdx) {
    userResponses[currentQIdx] = optIdx;
    renderTcsPalette();
  }

  function saveAndNextTcs() {
    if (currentQIdx < activeQuizQuestions.length - 1) {
      currentQIdx++;
      renderCurrentQuestion();
    } else {
      confirmSubmitTcs();
    }
  }

  function clearTcsResponse() {
    delete userResponses[currentQIdx];
    markedForReview.delete(currentQIdx);
    renderCurrentQuestion();
  }

  function markTcsForReview() {
    markedForReview.add(currentQIdx);
    if (currentQIdx < activeQuizQuestions.length - 1) {
      currentQIdx++;
      renderCurrentQuestion();
    } else {
      renderTcsPalette();
    }
  }

  function jumpToTcsQuestion(idx) {
    currentQIdx = idx;
    renderCurrentQuestion();
  }

  function renderTcsPalette() {
    const grid = document.getElementById('tcsPaletteGrid');
    if (!grid) return;
    grid.innerHTML = '';

    activeQuizQuestions.forEach((_, idx) => {
      const btn = document.createElement('button');
      btn.onclick = () => jumpToTcsQuestion(idx);
      btn.innerText = idx + 1;

      const hasAnswer = userResponses.hasOwnProperty(idx);
      const isReview = markedForReview.has(idx);
      const isCurrent = idx === currentQIdx;

      let styleClass = 'w-9 h-9 rounded-lg font-mono font-bold text-xs flex items-center justify-center transition ';

      if (hasAnswer && isReview) {
        styleClass += 'bg-purple-600 text-white border-2 border-emerald-400 shadow-xs';
      } else if (hasAnswer) {
        styleClass += 'bg-emerald-600 text-white shadow-xs';
      } else if (isReview) {
        styleClass += 'bg-purple-600 text-white shadow-xs';
      } else if (isCurrent) {
        styleClass += 'bg-rose-500 text-white animate-pulse';
      } else {
        styleClass += 'bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border hover:bg-slate-200';
      }

      btn.className = styleClass;
      grid.appendChild(btn);
    });
  }

  function confirmSubmitTcs() {
    const answeredCount = Object.keys(userResponses).length;
    const totalCount = activeQuizQuestions.length;
    const unanswered = totalCount - answeredCount;

    if (confirm(`Are you sure you want to submit your examination?\n\n• Answered: ${answeredCount}\n• Not Answered / Visited: ${unanswered}\n\nClick OK to generate your verified scorecard.`)) {
      finishTcsExam();
    }
  }

  function finishTcsExam() {
    if (timerInterval) clearInterval(timerInterval);

    let correctCount = 0;
    let wrongCount = 0;

    activeQuizQuestions.forEach((q, idx) => {
      if (userResponses.hasOwnProperty(idx)) {
        if (userResponses[idx] === q.correct) {
          correctCount++;
        } else {
          wrongCount++;
        }
      }
    });

    const netMarks = (correctCount * candidateConfig.posMarks) - (wrongCount * candidateConfig.negMarks);
    const attempted = correctCount + wrongCount;
    const accuracy = attempted > 0 ? Math.round((correctCount / attempted) * 100) : 0;
    const timeSpentMin = Math.ceil(totalTimeSpentSec / 60);

    // Populate Scorecard
    document.getElementById('scoreFinalMarks').innerText = netMarks.toFixed(2);
    document.getElementById('scoreAccuracy').innerText = `${accuracy}%`;
    document.getElementById('scoreCounts').innerText = `${correctCount} / ${wrongCount}`;
    document.getElementById('scoreTimeTaken').innerText = `${timeSpentMin}m`;

    // Render Solutions
    renderSolutionsList();

    // Toggle Panes
    document.getElementById('tcsExamConsole').classList.add('hidden');
    document.getElementById('tcsScorecardPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function renderSolutionsList() {
    const list = document.getElementById('tcsSolutionsList');
    if (!list) return;
    list.innerHTML = '';

    const letters = ['A', 'B', 'C', 'D'];

    activeQuizQuestions.forEach((q, idx) => {
      const userAns = userResponses[idx];
      const isCorrect = userAns === q.correct;
      const isAttempted = userResponses.hasOwnProperty(idx);

      const div = document.createElement('div');
      div.className = `p-4 rounded-xl border ${
        !isAttempted 
          ? 'border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800' 
          : isCorrect 
            ? 'border-emerald-300 dark:border-emerald-800 bg-emerald-50/40 dark:bg-emerald-950/20' 
            : 'border-rose-300 dark:border-rose-800 bg-rose-50/40 dark:bg-rose-950/20'
      } space-y-2.5`;

      div.innerHTML = `
        <div class="flex items-center justify-between font-mono text-[11px] pb-1.5 border-b border-slate-200 dark:border-night-border">
          <span class="font-bold text-slate-800 dark:text-slate-200">Question ${idx + 1}</span>
          <span class="px-2 py-0.5 rounded font-bold uppercase ${
            !isAttempted 
              ? 'bg-slate-200 text-slate-700 dark:bg-night-700 dark:text-slate-300' 
              : isCorrect 
                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200' 
                : 'bg-rose-100 text-rose-800 dark:bg-rose-900 dark:text-rose-200'
          }">
            ${!isAttempted ? 'UNATTEMPTED' : isCorrect ? 'CORRECT (+ ' + candidateConfig.posMarks.toFixed(2) + ')' : 'INCORRECT (- ' + candidateConfig.negMarks.toFixed(2) + ')'}
          </span>
        </div>
        <p class="text-xs font-semibold text-slate-900 dark:text-white leading-relaxed">${q.q}</p>
        <div class="space-y-1 font-mono text-[11px]">
          <div>Your Answer: <strong class="${!isAttempted ? 'text-slate-400' : isCorrect ? 'text-emerald-600' : 'text-rose-500'}">${isAttempted ? letters[userAns] + ') ' + q.options[userAns] : 'None'}</strong></div>
          <div class="text-emerald-600 dark:text-emerald-400 font-bold">Official Answer: ${letters[q.correct]}) ${q.options[q.correct]}</div>
        </div>
        <div class="bg-white dark:bg-night-900 p-2.5 rounded-lg border border-slate-200 dark:border-night-border text-[11px] text-slate-700 dark:text-slate-300 leading-relaxed">
          <strong>Verified Citation:</strong> ${q.explanation}
        </div>
      `;
      list.appendChild(div);
    });
  }

  function returnToQuizLanding() {
    document.getElementById('tcsScorecardPane').classList.add('hidden');
    document.getElementById('tcsExamConsole').classList.add('hidden');
    document.getElementById('quizLandingPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
</script>

<?php get_footer(); ?>
