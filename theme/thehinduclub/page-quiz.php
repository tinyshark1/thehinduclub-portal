<?php
/**
 * Template Name: The Hindu Club Test Series & Authentic CBT Mock Arena
 * Description: All India Test Series portal inspired by TCS iON, Adda247 & Testbook with pre-exam instructions, sectional schemes, 4-section CBT console, test summary modal, and detailed result analytics.
 *
 * @package TheHinduClub
 * @version 1.2.0
 */

get_header(); ?>

<main class="container-deck flex-1 py-6 space-y-6" id="testSeriesApp">

  <!-- ========================================================================
       STAGE 0: CANDIDATE IDENTITY ONBOARDING MODAL
       ======================================================================== -->
  <div id="quizIdentityModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm transition-all hidden">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-5">
      <div class="text-center space-y-1.5">
        <div class="w-12 h-12 mx-auto rounded-xl bg-ashoka-800 text-amber-300 flex items-center justify-center text-xl font-bold font-mono">
          🎯
        </div>
        <h3 class="text-xl font-bold text-slate-900 dark:text-white font-cinzel">Aspirant Hall Ticket Gate</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Configure your candidate identity for authentic TCS iON CBT test series hall tickets & All-India scorecards.</p>
      </div>

      <div class="space-y-4 text-xs">
        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Candidate Full Name <span class="text-rose-500">*</span></label>
          <input type="text" id="candidateNameInput" placeholder="e.g. Rahul Sharma" class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-semibold focus:outline-none focus:ring-2 focus:ring-ashoka-800">
        </div>

        <div>
          <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">Target Examination Commission</label>
          <select id="candidateTargetCommission" class="w-full px-3 py-2.5 bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border rounded-xl text-slate-900 dark:text-white font-medium focus:outline-none">
            <option value="ssc">⚡ Staff Selection Commission (SSC CGL / CHSL)</option>
            <option value="banking">🏦 Banking (SBI PO / IBPS PO / Clerk / RBI)</option>
            <option value="railways">🚆 Indian Railways (RRB NTPC / Group D / ALP)</option>
            <option value="upsc">🏛️ Union Public Service Commission (UPSC CSE / CDS / NDA)</option>
          </select>
        </div>

        <button onclick="saveCandidateIdentity()" class="w-full py-3 bg-officer-green hover:bg-emerald-600 text-white font-bold rounded-xl text-xs shadow-md transition flex items-center justify-center gap-2">
          <span>Enter Test Series Arena</span>
          <span>→</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       STAGE 1: TEST SERIES CATALOG & EXAM PACKAGES HUB (Adda247 / Testbook Style)
       ======================================================================== -->
  <section id="tsCatalogPane" class="space-y-6">
    
    <!-- Hero Banner with Candidate Greeting & Live Stats -->
    <div class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-indigo-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl relative overflow-hidden">
      <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2">
          <div class="inline-flex items-center gap-2 bg-amber-500/20 border border-amber-400/30 text-amber-300 text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase">
            <span>🎯 OFFICIAL ALL INDIA TEST SERIES • TCS iON CBT SIMULATOR</span>
          </div>
          <h1 class="font-cinzel text-2xl sm:text-3xl font-bold tracking-tight text-white">
            Welcome, <span id="displayCandidateName" class="text-amber-400">Candidate</span>!
          </h1>
          <p class="text-slate-300 text-xs sm:text-sm max-w-2xl leading-relaxed">
            Attempt official exam-day based papers, full mock tests, and authentic previous year solved papers (PYQs). Adheres 100% to official commission marking schemes, negative penalties, and sectional timers.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 shrink-0">
          <button onclick="promptCandidateIdentityChange()" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs font-mono px-3.5 py-2.5 rounded-xl transition flex items-center gap-2">
            <span>👤</span>
            <span>Edit Profile (<strong id="btnCandidateName" class="text-amber-300">Candidate</strong>)</span>
          </button>
          <a href="#customMockAnchor" onclick="toggleCustomWizard()" class="bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold font-mono px-4 py-2.5 rounded-xl transition shadow-md flex items-center gap-1.5">
            <span>⚙️</span>
            <span>Custom Mock Wizard</span>
          </a>
        </div>
      </div>
    </div>

    
    <!-- ====================================================================
         MASTER PORTAL SWITCHER: LIVE CBT MOCK ARENA vs SOVEREIGN RESOURCE CENTRE
         ==================================================================== -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 p-2.5 bg-slate-100 dark:bg-night-800 rounded-2xl border border-slate-200 dark:border-night-border shadow-xs">
      <div class="flex items-center gap-2 w-full sm:w-auto" id="portalViewSwitchers">
        <button onclick="switchPortalSection('tests')" id="portalBtnTests" class="flex-1 sm:flex-initial px-5 py-2.5 rounded-xl font-bold font-mono text-xs bg-ashoka-800 text-white shadow transition flex items-center justify-center gap-2">
          <span>🎯</span>
          <span>Live CBT Mock Arena (88 Packages)</span>
        </button>
        <button onclick="switchPortalSection('resources')" id="portalBtnResources" class="flex-1 sm:flex-initial px-5 py-2.5 rounded-xl font-bold font-mono text-xs bg-white dark:bg-night-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition border border-slate-200 dark:border-night-border flex items-center justify-center gap-2">
          <span>📚</span>
          <span>Sovereign Resource Centre (Prelims • Mains • Descriptive)</span>
        </button>
      </div>

      <div class="text-[11px] font-mono text-slate-500 dark:text-slate-400 px-3 flex items-center gap-1.5">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>100% Rewritten • Verified Commission Standards</span>
      </div>
    </div>

    <!-- ====================================================================
         SOVEREIGN RESOURCE CENTRE (PRELIMS, MAINS & DESCRIPTIVE REPOSITORIES)
         ==================================================================== -->
    <div id="sovereignResourcesSection" class="hidden space-y-6">
      
      <!-- Resource Centre Banner -->
      <div class="p-6 rounded-2xl bg-gradient-to-r from-ashoka-950 via-slate-900 to-indigo-950 text-white border border-ashoka-800/60 shadow-lg space-y-2">
        <div class="inline-flex items-center gap-2 bg-amber-500/20 text-amber-300 text-[11px] font-mono font-bold px-3 py-1 rounded-full border border-amber-400/30 uppercase">
          <span>🏛️ THE HINDU CLUB SOVEREIGN ACADEMIC REPOSITORY</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold font-cinzel text-white">
          Sovereign Rewritten Compendiums, Dossiers &amp; Mind Maps
        </h2>
        <p class="text-xs sm:text-sm text-slate-300 max-w-3xl leading-relaxed">
          Zero 3rd-party claims. Every formula, theorem, and editorial breakdown is synthesized, rewritten from first principles, and stamped under The Hindu Club sovereign academic seal (Section 52 of Indian Copyright Act).
        </p>
      </div>

      <!-- Resource Commission Quick Filter Tabs -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-2 shadow-xs">
        <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap custom-scroll pb-1 text-xs font-semibold text-slate-600 dark:text-slate-300" id="resourceCategoryTabs">
          <button onclick="filterResourcesByCommission('all')" class="res-cat-tab px-4 py-2 rounded-lg bg-ashoka-800 text-white font-bold transition shrink-0" data-rcat="all">
            🌟 All Streams (6 Sovereign Compendiums)
          </button>
          <button onclick="filterResourcesByCommission('ssc')" class="res-cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-rcat="ssc">
            ⚡ SSC Resource Centre
          </button>
          <button onclick="filterResourcesByCommission('banking')" class="res-cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-rcat="banking">
            🏦 Banking Resource Centre
          </button>
          <button onclick="filterResourcesByCommission('railways')" class="res-cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-rcat="railways">
            🚆 Railways Resource Centre
          </button>
          <button onclick="filterResourcesByCommission('upsc')" class="res-cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-rcat="upsc">
            🏛️ UPSC Resource Centre
          </button>
        </div>
      </div>

      <!-- Resource Grid by Tier: Prelims, Mains & Descriptive -->
      <div id="resourceContainersHolder" class="space-y-8">
        
        <!-- SECTION 1: PRELIMS RESOURCES -->
        <div class="space-y-4 res-tier-block" data-tier="prelims">
          <div class="flex items-center gap-2 border-b border-slate-200 dark:border-night-border pb-2">
            <span class="text-xl">📖</span>
            <h3 class="font-bold text-base text-slate-900 dark:text-white font-cinzel">
              Stage 1: Prelims High-Yield Formulae, Theorems &amp; Rapid Notes
            </h3>
            <span class="bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
              OBJECTIVE SCORING
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            
            <!-- Card 1: SSC GS Master Vault -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="ssc">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-emerald-100 text-emerald-800 border-emerald-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    ⚡ SSC &amp; RRB PRELIMS
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • 5 Pages</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  SSC General Studies Master Vault 2026: Architecture &amp; Polity
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Synthesized from 169+ Parmar SSC dossiers. In-depth comparative tables on Mauryan polished art, Nagara/Dravida/Vesara temple styles, and Articles 243A–243ZG local governance.
                </p>
                <div class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400">
                  ✓ Sarnath Capital Animals • Rekha Deula • Hoysala Stellate Schist
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

            <!-- Card 2: Advance Maths Formula Vault -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="ssc railways">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-blue-100 text-blue-800 border-blue-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    ⚡ SSC &amp; RAILWAYS MATHS
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • Sovereign FRB</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  Advance Mathematics Master Formula Vault: Algebra &amp; Geometry
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Euler sum transformations, reciprocal recursion (x⁵+1/x⁵), triangle centers (Incenter r=Δ/s, Circumcenter R=abc/4Δ, Centroid 2:1), and tangent-secant theorems.
                </p>
                <div class="text-[10px] font-mono text-blue-600 dark:text-blue-400">
                  ✓ Appollonius Theorem • Euler Line HG:GO=2:1 • Ptolemy Cyclic Quad
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Advance_Maths_Formula_Vault_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

            <!-- Card 3: Railway General Science Master Dossier -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="railways">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-amber-100 text-amber-800 border-amber-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    🚆 RRB NTPC &amp; GROUP D
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • General Science</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  Railway General Science High-Yield Master Dossier: Physics, Chemistry &amp; Bio
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Newtonian mechanics, optical lenses &amp; mirrors, commercial chemical formulations (POP, Bleaching Powder, Washing Soda), human blood groups, and plant hormones.
                </p>
                <div class="text-[10px] font-mono text-amber-600 dark:text-amber-400">
                  ✓ Work &amp; Power Formulae • pH Scale • Double Circulation • Phytohormones
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Railway_General_Science_Master_Dossier_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

          </div>
        </div>

        <!-- SECTION 2: MAINS RESOURCES -->
        <div class="space-y-4 res-tier-block" data-tier="mains">
          <div class="flex items-center gap-2 border-b border-slate-200 dark:border-night-border pb-2">
            <span class="text-xl">📝</span>
            <h3 class="font-bold text-base text-slate-900 dark:text-white font-cinzel">
              Stage 2: Mains Analytical Dossiers &amp; Financial Frameworks
            </h3>
            <span class="bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
              ANALYTICAL RIGOR
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            
            <!-- Card 4: UPSC Prelims & Mains Compendium -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="upsc">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-kesar-100 text-kesar-800 border-kesar-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    🏛️ UPSC CSE MAINS GS 1-4
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • Sovereign Edition</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  UPSC Civil Services Prelims &amp; Mains Thematic Compendium
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Articles 14 &amp; 21 climate jurisprudence (M.K. Ranjitsinh 2024), 16th Finance Commission tax sharing matrix, Panchamrit net-zero commitments, and Gazetted Officer verdicts.
                </p>
                <div class="text-[10px] font-mono text-kesar-600 dark:text-kesar-400">
                  ✓ Basic Structure Doctrine • FRBM Glide Path • Gazetted Officer Rubric
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_UPSC_Prelims_Mains_Editorial_Compendium_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

            <!-- Card 5: Banking Financial Awareness Mains Dossier -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="banking">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-indigo-100 text-indigo-800 border-indigo-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    🏦 SBI PO &amp; IBPS PO MAINS
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • 3 Pages</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  Banking &amp; Financial Awareness Mains Dossier: RBI &amp; PSL
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Liquidity adjustment corridor (Repo, SDF uncollateralized facility, MSF), Priority Sector Lending (40% total with 10% SMF sub-target), and Prompt Corrective Action trigger metrics.
                </p>
                <div class="text-[10px] font-mono text-indigo-600 dark:text-indigo-400">
                  ✓ Uncollateralized SDF • Net NPA ≥ 6% Trigger • Basel-III CRAR
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

          </div>
        </div>

        <!-- SECTION 3: DESCRIPTIVE & LANGUAGE RESOURCES -->
        <div class="space-y-4 res-tier-block" data-tier="descriptive">
          <div class="flex items-center gap-2 border-b border-slate-200 dark:border-night-border pb-2">
            <span class="text-xl">✍️</span>
            <h3 class="font-bold text-base text-slate-900 dark:text-white font-cinzel">
              Stage 3: Descriptive English, 100 Grammar Rules &amp; Letter/Essay Rubrics
            </h3>
            <span class="bg-rose-100 dark:bg-rose-950 text-rose-800 dark:text-rose-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">
              DESCRIPTIVE MASTERY
            </span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            
            <!-- Card 6: 100 Golden Rules of Grammar -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="ssc banking upsc">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-rose-100 text-rose-800 border-rose-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    ✍️ ALL COMMISSIONS ENGLISH
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">PDF • 4 Pages</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  100 Golden Rules of English Grammar &amp; Error Detection Mastery
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Synthesized from top exam faculties. Subject-verb agreement with correlative conjunctions, negative adverb inversion (Hardly/Scarcely with When, No Sooner with Than), and gerund rules.
                </p>
                <div class="text-[10px] font-mono text-rose-600 dark:text-rose-400">
                  ✓ Inversion Syntax • Hyphenated Nouns • Dangling Participles
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Free Sovereign PDF</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_100_Golden_Rules_English_Grammar_Mastery_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 Download PDF</span>
                </a>
              </div>
            </div>

            <!-- Card 7: Descriptive Letter & Essay Rubric -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="banking upsc">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-indigo-100 text-indigo-800 border-indigo-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    ✍️ DESCRIPTIVE WRITING
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">RUBRIC &amp; TEMPLATES</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  Mains Descriptive English: Formal Letter &amp; DPI Essay Framework
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Standard 150-word formal letter format addressing Banking Ombudsman under RBI Integrated Ombudsman Scheme (2021) and 250-word model essay on Digital Public Infrastructure (UPI &amp; CBDC).
                </p>
                <div class="text-[10px] font-mono text-indigo-600 dark:text-indigo-400">
                  ✓ Formal Salutation • Deficiency in Service Clause • 250-W Essay
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">Interactive Model</span>
                <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="px-4 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>📥 View Rubric</span>
                </a>
              </div>
            </div>

            <!-- Card 8: SSC DEST Typing Simulator -->
            <div class="res-card bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4" data-comm="ssc">
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span class="bg-emerald-100 text-emerald-800 border-emerald-300 border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
                    ⌨️ SKILL TEST SIMULATOR
                  </span>
                  <span class="text-[10px] font-mono text-slate-400">INTERACTIVE TOOL</span>
                </div>
                <h4 class="font-bold text-slate-900 dark:text-white text-base">
                  SSC CGL &amp; CHSL DEST Typing Simulator (2000 Strokes in 15 Min)
                </h4>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                  Authentic commission typing interface with live keystroke evaluation, backspace penalty metrics, full/half mistake auditing, and net words per minute (WPM) calculations.
                </p>
                <div class="text-[10px] font-mono text-emerald-600 dark:text-emerald-400">
                  ✓ 15-Minute Official Countdown • Zero Server Lag • Client Canvas
                </div>
              </div>
              <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
                <span class="text-[11px] font-mono text-slate-500">100% Free Tool</span>
                <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="px-4 py-2 bg-officer-green hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
                  <span>Launch Simulator →</span>
                </a>
              </div>
            </div>

          </div>
        </div>

      </div>

    </div>

    <!-- ====================================================================
         LIVE CBT TESTS CATALOG SECTION (WRAPPED FOR SWITCHING)
         ==================================================================== -->
    <div id="testsCatalogSection" class="space-y-6">

    <!-- Exam Category Navigation Tabs -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-2 shadow-xs">
      <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap custom-scroll pb-1 text-xs font-semibold text-slate-600 dark:text-slate-300" id="examCategoryTabs">
        <button onclick="filterCatalogByCommission('all')" class="cat-tab px-4 py-2 rounded-lg bg-ashoka-800 text-white font-bold transition shrink-0" data-cat="all">
          🌟 All Examinations (50+ Tests)
        </button>
        <button onclick="filterCatalogByCommission('ssc')" class="cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-cat="ssc">
          ⚡ SSC (CGL, CHSL, CPO, MTS, GD)
        </button>
        <button onclick="filterCatalogByCommission('banking')" class="cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-cat="banking">
          🏦 Banking (SBI, IBPS, RBI)
        </button>
        <button onclick="filterCatalogByCommission('railways')" class="cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-cat="railways">
          🚆 Railways (RRB NTPC, Group D, ALP)
        </button>
        <button onclick="filterCatalogByCommission('upsc')" class="cat-tab px-4 py-2 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 transition shrink-0" data-cat="upsc">
          🏛️ UPSC Civil Services & Defence
        </button>
      </div>
    </div>

    <!-- Sub-Filter Pills (Mocks / PYQ / Sectional / Speed Drills) -->
    <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
      <div class="flex flex-wrap items-center gap-2" id="testTypePills">
        <span class="text-slate-500 dark:text-slate-400 font-mono text-[11px] font-bold">Filter By Type:</span>
        <button onclick="filterCatalogByType('all')" class="type-pill px-3 py-1 rounded-full bg-slate-200 dark:bg-night-800 text-slate-900 dark:text-white font-bold border border-slate-300 dark:border-night-border" data-type="all">All</button>
        <button onclick="filterCatalogByType('exam_day')" class="type-pill px-3 py-1 rounded-full bg-white dark:bg-night-900 text-slate-600 dark:text-slate-400 hover:border-ashoka-800 border border-slate-200 dark:border-night-border" data-type="exam_day">Exam Day Based</button>
        <button onclick="filterCatalogByType('full')" class="type-pill px-3 py-1 rounded-full bg-white dark:bg-night-900 text-slate-600 dark:text-slate-400 hover:border-ashoka-800 border border-slate-200 dark:border-night-border" data-type="full">Full Mocks</button>
        <button onclick="filterCatalogByType('pyq')" class="type-pill px-3 py-1 rounded-full bg-white dark:bg-night-900 text-slate-600 dark:text-slate-400 hover:border-ashoka-800 border border-slate-200 dark:border-night-border" data-type="pyq">Official PYQs</button>
        <button onclick="filterCatalogByType('sectional')" class="type-pill px-3 py-1 rounded-full bg-white dark:bg-night-900 text-slate-600 dark:text-slate-400 hover:border-ashoka-800 border border-slate-200 dark:border-night-border" data-type="sectional">Sectional Drills</button>
      </div>

      <div class="text-[11px] font-mono text-slate-500">
        Showing <span id="catalogCountDisplay" class="font-bold text-officer-green">8</span> Active Test Packages
      </div>
    </div>

    <!-- Official Test Packages Grid (Matches Adda247 Card Layout) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="testCardsGrid">
      <!-- Test Cards Populated Dynamically via JavaScript -->
    </div>

    </div>

    <!-- PARTNER BANNER: Testbook Pass Pro -->
    <div class="p-5 rounded-2xl bg-gradient-to-r from-amber-50 to-orange-50 dark:from-night-900 dark:to-night-800 border-2 border-amber-300 dark:border-amber-700/60 flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-2xl shrink-0">
          🎯
        </div>
        <div>
          <h4 class="font-bold text-slate-900 dark:text-white text-sm">Need 50,000+ TCS iON Mocks & Previous Year Papers?</h4>
          <p class="text-xs text-slate-600 dark:text-slate-300">Unlock Testbook Pass Pro with maximum candidate fee reduction using official referral voucher.</p>
        </div>
      </div>
      <a href="https://testbook.com/invite/P39A74" target="_blank" rel="noopener" class="shrink-0 px-5 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-extrabold rounded-xl text-xs transition shadow font-mono">
        Apply Code P39A74 & Unlock →
      </a>
    </div>

    <!-- OPTIONAL 5-STEP GUIDED CUSTOM MOCK WIZARD (Accordion) -->
    <div id="customMockAnchor" class="hidden bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">
      <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
        <div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white font-cinzel">⚙️ Guided Custom Test Generator</h3>
          <p class="text-xs text-slate-500">Pick any custom examination, question scale, or specific duration format.</p>
        </div>
        <button onclick="toggleCustomWizard()" class="text-xs font-mono text-slate-400 hover:text-slate-600">✕ Close Wizard</button>
      </div>

      <!-- Commission Selection -->
      <div class="space-y-2">
        <span class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300 uppercase">1. Select Target Commission:</span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs" id="commissionGrid">
          <div onclick="setCommission('ssc')" class="commission-card active p-3 rounded-xl border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800 cursor-pointer transition" data-commission="ssc">
            <span class="text-xl">⚡</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1">Staff Selection (SSC)</div>
            <div class="text-[10px] text-slate-500 font-mono">CGL, CHSL, CPO, MTS</div>
          </div>
          <div onclick="setCommission('banking')" class="commission-card p-3 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 cursor-pointer transition" data-commission="banking">
            <span class="text-xl">🏦</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1">Banking & Insurance</div>
            <div class="text-[10px] text-slate-500 font-mono">SBI, IBPS, RBI</div>
          </div>
          <div onclick="setCommission('railways')" class="commission-card p-3 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 cursor-pointer transition" data-commission="railways">
            <span class="text-xl">🚆</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1">Railways (RRB)</div>
            <div class="text-[10px] text-slate-500 font-mono">NTPC, Group D, ALP</div>
          </div>
          <div onclick="setCommission('upsc')" class="commission-card p-3 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 cursor-pointer transition" data-commission="upsc">
            <span class="text-xl">🏛️</span>
            <div class="font-bold text-slate-900 dark:text-white mt-1">UPSC & Defence</div>
            <div class="text-[10px] text-slate-500 font-mono">Civil Services, CDS</div>
          </div>
        </div>
      </div>

      <!-- Specific Exam Grid -->
      <div class="space-y-2">
        <span class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300 uppercase">2. Select Specific Examination:</span>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs" id="examSubGrid"></div>
      </div>

      <!-- Duration Scale Selection -->
      <div class="space-y-2">
        <span class="text-xs font-mono font-bold text-slate-700 dark:text-slate-300 uppercase">3. Choose Duration Scale:</span>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs" id="durationGrid">
          <div onclick="setDurationFormat('official')" class="duration-card active p-3 rounded-xl border-2 border-ashoka-800 dark:border-amber-400 bg-slate-50 dark:bg-night-800 cursor-pointer transition" data-scale="official">
            <div class="font-bold text-slate-900 dark:text-white flex items-center justify-between">
              <span>Official Full Pattern</span>
              <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded font-mono" id="officialCardBadge">60 MIN</span>
            </div>
            <p class="text-[10px] text-slate-500 mt-1">Full official duration and marking scheme</p>
          </div>
          <div onclick="setDurationFormat('sectional')" class="duration-card p-3 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 cursor-pointer transition" data-scale="sectional">
            <div class="font-bold text-slate-900 dark:text-white flex items-center justify-between">
              <span>Sectional Drill</span>
              <span class="text-[10px] bg-sky-100 text-sky-800 px-2 py-0.5 rounded font-mono">20 MIN</span>
            </div>
            <p class="text-[10px] text-slate-500 mt-1">20 Minutes speed mock</p>
          </div>
          <div onclick="setDurationFormat('express')" class="duration-card p-3 rounded-xl border border-slate-200 dark:border-night-border hover:border-ashoka-800 cursor-pointer transition" data-scale="express">
            <div class="font-bold text-slate-900 dark:text-white flex items-center justify-between">
              <span>Express Revision</span>
              <span class="text-[10px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded font-mono">10 MIN</span>
            </div>
            <p class="text-[10px] text-slate-500 mt-1">10 Quick practice questions</p>
          </div>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 dark:border-night-border flex justify-end">
        <button onclick="launchConfiguredCustomTest()" class="px-8 py-3 bg-officer-green hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow transition font-mono">
          Launch Custom Mock Test →
        </button>
      </div>
    </div>

  </section>

  <!-- ========================================================================
       STAGE 2: PRE-EXAM GENERAL INSTRUCTIONS SCREEN (Matching Screenshots 1, 2, 3, 4)
       ======================================================================== -->
  <section id="tsInstructionsPane" class="hidden bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-lg overflow-hidden flex flex-col min-h-[82vh]">
    
    <!-- Top Header Ribbon (Matching Adda247 Screenshot) -->
    <div class="bg-white dark:bg-night-900 border-b border-slate-200 dark:border-night-border px-6 py-4 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-bold text-slate-900 dark:text-white text-base sm:text-lg" id="instExamTitle">
          SSC CGL Exam Day Based Paper (30 Sep 2026)
        </h2>
        <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 font-mono mt-0.5">
          General Instructions
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="text-right text-xs font-mono text-slate-600 dark:text-slate-300 hidden sm:block">
          <div>Candidate: <strong id="instCandidateName" class="text-ashoka-800 dark:text-amber-400">Candidate</strong></div>
          <div class="text-[11px] text-slate-400">System No: C-024 • Server Online</div>
        </div>
        <div class="w-12 h-12 rounded-full bg-slate-200 dark:bg-night-800 border-2 border-slate-300 dark:border-slate-700 flex items-center justify-center text-slate-500 text-2xl font-bold overflow-hidden shrink-0">
          👤
        </div>
      </div>
    </div>

    <!-- Metadata Ribbon: Questions | Marks | Duration | Text Size | Language -->
    <div class="bg-sky-50 dark:bg-night-800 border-b border-sky-100 dark:border-night-border px-6 py-2.5 flex flex-wrap items-center justify-between gap-3 text-xs font-mono">
      <div class="flex flex-wrap items-center gap-4 text-slate-700 dark:text-slate-300">
        <span>Total Questions: <strong class="text-slate-900 dark:text-white" id="instMetaQCount">100</strong></span>
        <span>|</span>
        <span>Maximum Marks: <strong class="text-slate-900 dark:text-white" id="instMetaMaxMarks">200</strong></span>
        <span>|</span>
        <span>Duration: <strong class="text-slate-900 dark:text-white" id="instMetaDuration">60 mins</strong></span>
      </div>

      <div class="flex items-center gap-3">
        <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
          <span>Text Size:</span>
          <span class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded text-[11px]">Normal</span>
        </div>
        <div class="flex items-center gap-1.5 text-slate-600 dark:text-slate-300">
          <span>Language:</span>
          <span class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border px-2 py-0.5 rounded text-[11px] font-bold text-officer-green">ENGLISH</span>
        </div>
      </div>
    </div>

    <!-- Instructions Scrollable Body (Matching Adda247 Screenshots 1-4) -->
    <div class="p-6 sm:p-8 space-y-6 text-xs text-slate-700 dark:text-slate-300 leading-relaxed overflow-y-auto max-h-[62vh] custom-scroll">
      
      <div class="font-bold text-sm text-slate-900 dark:text-white border-b border-slate-200 dark:border-night-border pb-2">
        Please read the instructions carefully
      </div>

      <div class="space-y-4">
        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 dark:text-slate-200">General Instructions:</h4>
        <ol class="list-decimal pl-5 space-y-2">
          <li>Total duration of examination is <strong id="instBodyDurationText">60 minutes</strong>.</li>
          <li>The clock will be set at the server. The countdown timer in the top right corner of screen will display the remaining time available for you to complete the examination. When the timer reaches zero, the examination will end by itself. You will not be required to end or submit your examination.</li>
          <li>The Question Palette displayed on the right side of screen will show the status of each question using one of the following symbols:</li>
        </ol>

        <!-- Official TCS iON / Adda247 Symbols Table -->
        <div class="overflow-x-auto border border-amber-200 dark:border-night-border rounded-xl">
          <table class="w-full text-xs text-left border-collapse">
            <thead>
              <tr class="bg-amber-100/70 dark:bg-night-800 text-slate-800 dark:text-slate-200 font-bold border-b border-amber-200 dark:border-night-border">
                <th class="py-2.5 px-4 w-32 text-center">Symbols</th>
                <th class="py-2.5 px-4">Description</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-night-border">
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-4 h-4 rounded-full border-2 border-slate-400 inline-block align-middle"></span>
                </td>
                <td class="py-3 px-4">Option Not chosen</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-4 h-4 rounded-full border-2 border-sky-600 bg-sky-600 inline-flex items-center justify-center align-middle text-white text-[10px]">●</span>
                </td>
                <td class="py-3 px-4">Option chosen as correct (By clicking on it again you can delete your option and choose another option if desired.)</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-7 h-7 rounded bg-sky-600 text-white font-mono font-bold inline-flex items-center justify-center text-xs shadow-xs">37</span>
                </td>
                <td class="py-3 px-4">Question number shown in blue color indicates that you have not yet attempted the question.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-7 h-7 rounded bg-emerald-600 text-white font-mono font-bold inline-flex items-center justify-center text-xs shadow-xs">20</span>
                </td>
                <td class="py-3 px-4">Question number shown in green color indicates that you have answered the question.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-7 h-7 rounded bg-amber-500 text-white font-mono font-bold inline-flex items-center justify-center text-xs shadow-xs">35</span>
                </td>
                <td class="py-3 px-4">You have not yet answered the question, but marked it for coming back for review later, if time permits.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="w-7 h-7 rounded bg-purple-600 text-white font-mono font-bold inline-flex items-center justify-center text-xs shadow-xs relative">
                    37
                    <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full bg-emerald-500 text-white text-[9px] flex items-center justify-center">✓</span>
                  </span>
                </td>
                <td class="py-3 px-4">You have answered the question, but marked it for review later, if time permits.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="px-2.5 py-1 rounded bg-sky-600 text-white text-[10px] font-bold font-mono">Save and Next</span>
                </td>
                <td class="py-3 px-4">Clicking on this will save your current response and take you to the next question.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="px-2.5 py-1 rounded bg-slate-200 text-slate-800 text-[10px] font-bold font-mono">Previous</span>
                </td>
                <td class="py-3 px-4">Clicking on this will take you to the previous question.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="px-2.5 py-1 rounded bg-purple-100 text-purple-800 border border-purple-300 text-[10px] font-bold font-mono">Mark for Review</span>
                </td>
                <td class="py-3 px-4">By clicking on this button, you can mark the question for review later. Please note that if you answer the question and mark for review, the question will be treated as answered and evaluated even if you do not review it.</td>
              </tr>
              <tr>
                <td class="py-3 px-4 text-center">
                  <span class="px-2.5 py-1 rounded bg-slate-100 text-slate-700 border border-slate-300 text-[10px] font-bold font-mono">Clear Response</span>
                </td>
                <td class="py-3 px-4">By clicking on this button, you can unmark the chosen option for the active question.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Highlighted Statutory Rule in Red (Direct from Adda247 Screenshot) -->
        <div class="p-3 rounded-lg bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 text-rose-700 dark:text-rose-300 font-semibold text-[11px] leading-relaxed">
          The Marked for Review status for a question simply indicates that you would like to look at that question again. <strong class="underline">If a question is answered and Marked for Review, your answer for that question will be considered in the evaluation.</strong>
        </div>

        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 dark:text-slate-200 pt-2">Navigating to a Question:</h4>
        <ol class="list-decimal pl-5 space-y-2" start="4">
          <li>You can click on the "<strong class="font-mono">></strong>" arrow which appears to the left of question palette to collapse the question palette thereby maximizing the question window. To view the question palette again, you can click on "<strong class="font-mono"><</strong>" which appears on the right side of question window.</li>
          <li>You can click on your "Profile" image on top right corner of your screen to change the language during the exam for entire question paper.</li>
          <li>To navigate to the bottom or top of the question area without scrolling, you may use page navigation shortcuts.</li>
          <li>To answer a question, do the following:
            <ul class="list-disc pl-5 mt-1 space-y-1">
              <li>Click on the question number in the Question Palette at the right of your screen to go to that numbered question directly. By selecting answer to this question and thereafter going to the next question directly from question palette does NOT save your answer to the current question.</li>
              <li>Click on <strong>Save & Next</strong> to save your answer for the current question and then go to the next question.</li>
              <li>Click on <strong>Mark for Review & Next</strong> to save your answer for the current question, mark it for review, and then go to the next question.</li>
            </ul>
          </li>
        </ol>

        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800 dark:text-slate-200 pt-2">Navigating through Sections:</h4>
        <ol class="list-decimal pl-5 space-y-2" start="8">
          <li>Sections in this question paper are displayed on the top bar of the screen. Questions in a section can be viewed by clicking on the section name. The section you are currently viewing is highlighted.</li>
          <li>After clicking the Save & Next button on the last question for a section, you will automatically be taken to the first question of the next section.</li>
          <li>You can shuffle between sections and questions anytime during the examination as per your convenience.</li>
        </ol>

      </div>

    </div>

    <!-- Bottom Action Bar (Next > Button) -->
    <div class="mt-auto border-t border-slate-200 dark:border-night-border px-6 py-4 bg-slate-50 dark:bg-night-800 flex items-center justify-between">
      <button onclick="returnToCatalog()" class="px-5 py-2 rounded-xl border border-slate-300 dark:border-night-border text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-night-700 font-mono text-xs font-bold transition">
        ← Exit Instructions
      </button>

      <button onclick="proceedToDeclaration()" class="px-8 py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-extrabold rounded-xl text-xs shadow-md transition font-mono flex items-center gap-1.5">
        <span>Next</span>
        <span>&gt;</span>
      </button>
    </div>

  </section>

  <!-- ========================================================================
       STAGE 3: SECTIONAL SCHEME & CANDIDATE DECLARATION (Screenshot 5 middle-right)
       ======================================================================== -->
  <section id="tsDeclarationPane" class="hidden bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-lg p-6 sm:p-8 space-y-6">
    
    <!-- Title & Exam Header -->
    <div class="border-b border-slate-200 dark:border-night-border pb-4">
      <h2 class="font-bold text-slate-900 dark:text-white text-lg sm:text-xl font-cinzel" id="declExamTitle">
        SSC CGL Exam Day Based Paper (30 Sep 2026)
      </h2>
      <p class="text-xs text-slate-500 font-mono mt-1">Sectional Examination Breakdown & Candidate Statutory Undertaking</p>
    </div>

    <!-- Sectional Schema Table (Matching Adda247 Screenshot) -->
    <div class="overflow-x-auto border border-slate-200 dark:border-night-border rounded-xl">
      <table class="w-full text-xs text-left border-collapse">
        <thead>
          <tr class="bg-slate-100 dark:bg-night-800 text-slate-900 dark:text-white font-bold border-b border-slate-200 dark:border-night-border">
            <th class="py-3 px-4">Section Name</th>
            <th class="py-3 px-4 text-center">No. of Questions</th>
            <th class="py-3 px-4 text-center">Max Marks</th>
            <th class="py-3 px-4 text-center">Negative Marking</th>
            <th class="py-3 px-4 text-center">Duration</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-night-border font-mono" id="declSectionalTableBody">
          <!-- Populated dynamically based on exam -->
        </tbody>
      </table>
    </div>

    <!-- Default Language Selector -->
    <div class="p-4 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-4 text-xs">
      <div>
        <label class="block font-bold text-slate-900 dark:text-white mb-1">Choose your default language:</label>
        <p class="text-slate-500 text-[11px]">Please note that you can also toggle question language during the test.</p>
      </div>
      <select id="declLanguageSelect" class="px-4 py-2 bg-white dark:bg-night-900 border border-slate-300 dark:border-night-border rounded-lg text-slate-900 dark:text-white font-bold text-xs focus:outline-none">
        <option value="en">English (Default)</option>
        <option value="hi">Hindi (हिंदी)</option>
      </select>
    </div>

    <!-- Declaration Checkbox (Exact Text from TCS iON / Adda247) -->
    <div class="p-4 bg-amber-50/70 dark:bg-night-800 border-2 border-amber-300 dark:border-amber-700/60 rounded-xl space-y-3">
      <label class="flex items-start gap-3 cursor-pointer text-xs text-slate-800 dark:text-slate-200 leading-relaxed">
        <input type="checkbox" id="declUnderTakingCheckbox" onchange="toggleBeginButton()" class="mt-0.5 w-4 h-4 rounded text-officer-green accent-officer-green focus:ring-officer-green shrink-0">
        <span>
          <strong>Declaration:</strong> I have read and understood all the instructions above. All computer hardware allotted to me are in proper working condition. I declare that I am not in possession of any unauthorized paper, cellular phone, bluetooth devices, or prohibited electronics in the examination hall. I agree that in the event of violation, my candidature is liable to be cancelled immediately.
        </span>
      </label>
    </div>

    <!-- Action Bar (I Am Ready to Begin Button) -->
    <div class="pt-4 border-t border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-4">
      <button onclick="returnToInstructions()" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 font-mono text-xs font-bold transition">
        &lt; Back to Instructions
      </button>

      <button id="btnReadyToBegin" onclick="launchLiveExam()" disabled class="px-10 py-3.5 bg-sky-600 disabled:bg-slate-300 dark:disabled:bg-night-800 disabled:text-slate-400 text-white font-extrabold rounded-xl text-xs sm:text-sm shadow-lg transition font-mono cursor-not-allowed">
        I AM READY TO BEGIN 🚀
      </button>
    </div>

  </section>

  <!-- ========================================================================
       STAGE 4: AUTHENTIC TCS iON EXAMINATION CONSOLE (Screenshots top-left & bottom-left)
       ======================================================================== -->
  <section id="tsConsolePane" class="hidden space-y-3">
    
    <!-- Top Section Tabs Ribbon (Reasoning, GA, Quants, English) -->
    <div class="bg-slate-100 dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-1.5 shadow-xs flex items-center gap-2 overflow-x-auto custom-scroll" id="cbtSectionTabsBar">
      <!-- Section Tabs populated dynamically -->
    </div>

    <!-- Exam Header Bar: Candidate Info + Timer Display -->
    <div class="bg-[#1E3A5F] text-white p-3 rounded-xl border-b-4 border-amber-500 flex flex-wrap items-center justify-between gap-3 text-xs font-mono shadow-md">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-slate-200 text-slate-900 rounded-lg flex items-center justify-center font-bold text-xl shrink-0">
          👤
        </div>
        <div>
          <div class="font-bold text-amber-300 text-sm" id="cbtCandidateNameHeader">Candidate Name</div>
          <div class="text-[11px] text-slate-300">Roll: <span id="cbtCandidateRoll">THC-2026-9481</span> • System: C-024</div>
        </div>
      </div>

      <div class="flex items-center gap-4">
        <div class="text-right hidden sm:block">
          <div class="text-[10px] uppercase text-slate-300">Exam Mode</div>
          <div class="font-bold text-emerald-400 text-xs" id="cbtExamBadge">SSC CGL TIER-1 CBT</div>
        </div>
        <div class="p-2.5 bg-black/50 rounded-lg border border-white/20 text-center min-w-[120px]">
          <div class="text-[9px] uppercase tracking-wider text-slate-400">Time Left</div>
          <div class="text-xl font-bold text-amber-400 tracking-wider" id="cbtTimerDisplay">59:59</div>
        </div>
      </div>
    </div>

    <!-- Main Two-Column Exam Screen -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
      
      <!-- Left Question Viewpane (8 cols) -->
      <div class="lg:col-span-8 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-6 shadow-sm flex flex-col justify-between min-h-[480px]">
        
        <div>
          <!-- Question Meta Bar -->
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3 mb-4 text-xs font-mono">
            <div class="flex items-center gap-2">
              <span class="font-bold text-slate-900 dark:text-white" id="cbtQNumHeader">Question No. 1</span>
              <span class="bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 px-2 py-0.5 rounded text-[10px]" id="cbtSectionBadge">Section: Reasoning</span>
            </div>
            <div class="flex items-center gap-3">
              <span class="text-emerald-600 font-bold" id="cbtPosMarks">+2.00</span>
              <span class="text-rose-500 font-bold" id="cbtNegMarks">-0.50</span>
            </div>
          </div>

          <!-- Question Body -->
          <div class="space-y-4">
            <p class="text-sm sm:text-base font-semibold text-slate-800 dark:text-slate-100 leading-relaxed" id="cbtQuestionText">
              Loading examination question...
            </p>

            <!-- 4 Radio Options -->
            <div class="space-y-2.5 pt-2" id="cbtOptionsContainer">
              <!-- Dynamically Populated -->
            </div>
          </div>
        </div>

        <!-- Question Bottom Action Toolbar (Matching Adda247 / TCS iON) -->
        <div class="pt-6 border-t border-slate-100 dark:border-night-border flex flex-wrap items-center justify-between gap-2 text-xs font-bold font-mono">
          <div class="flex items-center gap-2">
            <button onclick="markCbtForReview()" class="px-3.5 py-2.5 rounded-lg bg-purple-100 dark:bg-purple-950/80 hover:bg-purple-200 text-purple-800 dark:text-purple-300 border border-purple-300 dark:border-purple-800 transition">
              Mark for Review & Next
            </button>
            <button onclick="clearCbtResponse()" class="px-3.5 py-2.5 rounded-lg bg-slate-100 dark:bg-night-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border transition">
              Clear Response
            </button>
            <button onclick="prevCbtQuestion()" class="px-3.5 py-2.5 rounded-lg border border-slate-300 dark:border-night-border hover:bg-slate-100 text-slate-600 dark:text-slate-400 transition">
              &lt; Previous
            </button>
          </div>

          <div class="flex items-center gap-2">
            <button onclick="saveAndNextCbt()" class="px-6 py-2.5 rounded-lg bg-officer-green hover:bg-emerald-600 text-white transition shadow-sm">
              Save & Next →
            </button>
            <button onclick="openTestSummaryModal()" class="px-4 py-2.5 rounded-lg bg-ashoka-900 hover:bg-ashoka-800 text-white transition font-mono">
              Submit Test
            </button>
          </div>
        </div>

      </div>

      <!-- Right Palette Viewpane (4 cols) -->
      <div class="lg:col-span-4 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-4 shadow-sm space-y-4">
        
        <!-- Candidate Identity Badge -->
        <div class="flex items-center gap-3 border-b border-slate-100 dark:border-night-border pb-3">
          <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-night-800 flex items-center justify-center text-slate-600 text-xl font-bold shrink-0">
            👤
          </div>
          <div class="text-xs font-mono">
            <div class="font-bold text-slate-900 dark:text-white" id="cbtSideCandidateName">Candidate</div>
            <div class="text-[10px] text-slate-400">Roll: <span id="cbtSideRoll">THC-2026-9481</span></div>
          </div>
        </div>

        <!-- Official TCS 5-State Legend -->
        <div class="grid grid-cols-2 gap-2 text-[10px] font-mono border-b border-slate-100 dark:border-night-border pb-3">
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-emerald-600 text-white flex items-center justify-center font-bold text-[10px]" id="legCountAnswered">0</span>
            <span class="text-slate-600 dark:text-slate-400">Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-rose-500 text-white flex items-center justify-center font-bold text-[10px]" id="legCountNotAnswered">0</span>
            <span class="text-slate-600 dark:text-slate-400">Not Answered</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300 flex items-center justify-center font-bold text-[10px]" id="legCountNotVisited">25</span>
            <span class="text-slate-600 dark:text-slate-400">Not Visited</span>
          </div>
          <div class="flex items-center gap-1.5">
            <span class="w-4 h-4 rounded bg-amber-500 text-white flex items-center justify-center font-bold text-[10px]" id="legCountReview">0</span>
            <span class="text-slate-600 dark:text-slate-400">Marked for Review</span>
          </div>
          <div class="col-span-2 flex items-center gap-1.5 pt-1">
            <span class="w-4 h-4 rounded bg-purple-600 text-white flex items-center justify-center font-bold text-[9px] relative shrink-0">
              ●<span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 rounded-full bg-emerald-400"></span>
            </span>
            <span class="text-slate-600 dark:text-slate-400 leading-tight">Ans & Marked for Review (Evaluated)</span>
          </div>
        </div>

        <!-- Question Buttons Matrix for Active Section -->
        <div class="space-y-1.5">
          <div class="flex items-center justify-between text-xs font-mono font-bold text-slate-700 dark:text-slate-300 uppercase">
            <span>Question Palette:</span>
            <span class="text-officer-green text-[11px]" id="cbtPaletteSectionLabel">Section 1</span>
          </div>
          <div class="grid grid-cols-5 gap-2 max-h-56 overflow-y-auto p-1 custom-scroll" id="cbtPaletteGrid">
            <!-- Buttons dynamically generated -->
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
          <button onclick="openTestSummaryModal()" class="w-full py-3 bg-ashoka-900 dark:bg-amber-500 hover:bg-ashoka-800 dark:hover:bg-amber-600 text-white dark:text-slate-950 font-extrabold text-xs rounded-xl shadow-md transition font-mono">
            SUBMIT EXAMINATION 🏁
          </button>
        </div>

      </div>

    </div>

  </section>

  <!-- ========================================================================
       STAGE 5: TEST SUMMARY CONFIRMATION MODAL (Matching Screenshot 5 top-right)
       ======================================================================== -->
  <div id="tsSummaryModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm transition-all hidden">
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-5">
      
      <div class="border-b border-slate-100 dark:border-night-border pb-3">
        <h3 class="text-lg font-bold text-slate-900 dark:text-white font-cinzel">Test Summary</h3>
        <p class="text-xs text-slate-500 font-mono">Your response summary across all examination sections:</p>
      </div>

      <!-- Sectional Summary Table (Exact replica of Adda247 Modal) -->
      <div class="overflow-x-auto border border-slate-200 dark:border-night-border rounded-xl">
        <table class="w-full text-xs text-left border-collapse">
          <thead>
            <tr class="bg-slate-100 dark:bg-night-800 text-slate-900 dark:text-white font-bold border-b border-slate-200 dark:border-night-border font-mono text-[11px]">
              <th class="py-2.5 px-3">Section Name</th>
              <th class="py-2.5 px-2 text-center">No. of Qs</th>
              <th class="py-2.5 px-2 text-center text-emerald-600">Answered</th>
              <th class="py-2.5 px-2 text-center text-rose-500">Not Answered</th>
              <th class="py-2.5 px-2 text-center text-amber-500">Marked Review</th>
              <th class="py-2.5 px-2 text-center text-purple-600">Ans & Review</th>
              <th class="py-2.5 px-2 text-center text-slate-400">Not Visited</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-night-border font-mono" id="summaryModalTableBody">
            <!-- Populated dynamically via renderTestSummaryModal() -->
          </tbody>
        </table>
      </div>

      <!-- Warning Note in Amber/Red -->
      <div class="p-3 bg-amber-50 dark:bg-amber-950/30 border border-amber-300 dark:border-amber-800 rounded-xl text-xs text-amber-900 dark:text-amber-200 flex items-start gap-2">
        <span class="text-base">⚠️</span>
        <div class="leading-relaxed">
          <strong>Are you sure you want to submit the examination?</strong> Once submitted, you cannot change any answers or revisit questions. Your final scorecard will be generated immediately.
        </div>
      </div>

      <!-- Modal Action Buttons -->
      <div class="flex items-center justify-between pt-2">
        <button onclick="closeTestSummaryModal()" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-night-border text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-night-800 font-mono text-xs font-bold transition">
          Cancel (Return to Test)
        </button>

        <button onclick="finalSubmitExam()" class="px-7 py-2.5 bg-officer-green hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow transition font-mono">
          Yes, Submit Final Exam →
        </button>
      </div>

    </div>
  </div>

  <!-- ========================================================================
       STAGE 6: RESULT & PERFORMANCE ANALYTICS DASHBOARD (Screenshot 5 middle-left)
       ======================================================================== -->
  <section id="tsScorecardPane" class="hidden space-y-6">
    
    <!-- Hero Scorecard Banner -->
    <div class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-emerald-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl space-y-4">
      <div class="inline-flex items-center gap-2 bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-3 py-1 rounded-full text-xs font-mono font-bold">
        <span>🏆 ALL INDIA PERFORMANCE SCORECARD</span>
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold font-cinzel">
        Examination Completed: <span id="scoreCandidateName">Candidate</span>
      </h2>
      <p class="text-slate-300 text-xs sm:text-sm" id="scoreExamSubhead">
        Review your speed, accuracy, and net qualifying merit score against statutory cutoffs.
      </p>

      <!-- 6 Metrics Badges Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 font-mono text-xs pt-2">
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">FINAL NET SCORE</span>
          <strong class="text-xl text-amber-400 font-extrabold" id="scoreFinalMarks">0.00</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">PREDICTED RANK</span>
          <strong class="text-xl text-sky-300 font-extrabold" id="scoreRank">Rank 142</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">PERCENTILE</span>
          <strong class="text-xl text-emerald-400 font-extrabold" id="scorePercentile">98.4%</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">ACCURACY RATE</span>
          <strong class="text-xl text-emerald-300 font-extrabold" id="scoreAccuracy">0%</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">CORRECT / WRONG</span>
          <strong class="text-xl text-white font-extrabold" id="scoreCounts">0 / 0</strong>
        </div>
        <div class="p-3 bg-white/10 rounded-xl border border-white/20 text-center">
          <span class="text-slate-300 text-[10px] block">TIME CONSUMED</span>
          <strong class="text-xl text-purple-300 font-extrabold" id="scoreTimeTaken">0m</strong>
        </div>
      </div>
    </div>

    <!-- Sectional Breakdown Matrix Cards -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-4">
      <h3 class="text-base font-bold text-slate-900 dark:text-white font-cinzel">
        📊 Section-Wise Performance & Accuracy Breakdown:
      </h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="scorecardSectionCards">
        <!-- Rendered dynamically -->
      </div>
    </div>

    <!-- Retake or Browse More Tests Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 p-4 bg-white dark:bg-night-900 rounded-xl border border-slate-200 dark:border-night-border text-xs font-bold font-mono">
      <span class="text-slate-700 dark:text-slate-300">Ready to attempt another mock test or explore PYQs?</span>
      <div class="flex items-center gap-2">
        <button onclick="window.print()" class="px-4 py-2 border border-slate-300 dark:border-night-border hover:bg-slate-100 rounded-lg transition">
          🖨️ Print Scorecard
        </button>
        <button onclick="returnToCatalog()" class="px-5 py-2 bg-ashoka-800 hover:bg-ashoka-700 text-white rounded-lg transition">
          ← Back to Test Series Catalog
        </button>
      </div>
    </div>

    <!-- Verified Detailed Solutions Breakdown with Filter Tabs -->
    <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-3">
        <h3 class="text-base font-bold text-slate-900 dark:text-white font-mono flex items-center gap-2">
          <span>📖</span>
          <span>Question-by-Question Verified Solutions & Citations:</span>
        </h3>

        <!-- Filter Pills: All | Correct | Incorrect | Unattempted -->
        <div class="flex items-center gap-1.5 text-xs font-mono" id="solFilterPills">
          <button onclick="filterSolutions('all')" class="sol-pill px-3 py-1 rounded-lg bg-ashoka-800 text-white font-bold" data-sol="all">All</button>
          <button onclick="filterSolutions('correct')" class="sol-pill px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-emerald-600 hover:bg-slate-200" data-sol="correct">Correct (✓)</button>
          <button onclick="filterSolutions('wrong')" class="sol-pill px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-rose-600 hover:bg-slate-200" data-sol="wrong">Incorrect (✗)</button>
          <button onclick="filterSolutions('unattempted')" class="sol-pill px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-500 hover:bg-slate-200" data-sol="unattempted">Unattempted (○)</button>
        </div>
      </div>

      <div id="cbtSolutionsList" class="space-y-4 text-xs">
        <!-- Rendered dynamically -->
      </div>
    </div>

    <!-- Testbook Pass Pro Affiliate Banner -->
    <?php echo thehinduclub_render_testbook_banner("Ready for 50,000+ Full-Length Mocks? — Testbook Pass Pro", "Claim Discount with Code P39A74 →"); ?>

  </section>

</main>

<!-- ========================================================================
     AUTHENTIC TEST SERIES ENGINE, MULTI-SECTION QUESTION BANK & JAVASCRIPT LOGIC
     ======================================================================== -->
<script>
  // 1. MASTER TEST CATALOG PACKAGES (Adda247 / Testbook Style)
  const TEST_PACKAGES = [
  {
    "id": "ssc_cgl_day_based_2026",
    "commission": "ssc",
    "type": "exam_day",
    "title": "SSC CGL Exam Day Based Paper (30 Sep 2026)",
    "badge": "SSC CGL TIER-1",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_chsl_day_based_2026",
    "commission": "ssc",
    "type": "exam_day",
    "title": "SSC CHSL (10+2) Exam Day Real-Shift Simulator",
    "badge": "SSC CHSL (10+2)",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cpo_day_based_2026",
    "commission": "ssc",
    "type": "exam_day",
    "title": "SSC CPO Sub-Inspector Paper-1 Exam Day Live Mock",
    "badge": "SSC CPO SI",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning & Intelligence",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga",
        "name": "General Knowledge & GS",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "ssc_mts_day_based_2026",
    "commission": "ssc",
    "type": "exam_day",
    "title": "SSC MTS & Havaldar Exam Day Speed Simulator",
    "badge": "SSC MTS TIER-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 90,
    "marks": 270,
    "durationMin": 90,
    "posMarks": 3.0,
    "negMarks": 1.0,
    "sections": [
      {
        "id": "quants",
        "name": "Numerical Ability",
        "qCount": 20,
        "marks": 60
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 20,
        "marks": 60
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 75
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 75
      }
    ]
  },
  {
    "id": "ssc_cgl_tier1_full_mock1",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CGL Tier-1 All India Live Mock Test 1",
    "badge": "SSC CGL TIER-1",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cgl_tier1_full_mock2",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CGL Tier-1 All India Live Mock Test 2 (High Accuracy)",
    "badge": "SSC CGL TIER-1",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cgl_tier2_gs_vault",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CGL Tier-2 All India GS Master Mock (Architecture & Polity Vault)",
    "badge": "SSC CGL TIER-2",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 25,
    "marks": 75,
    "durationMin": 30,
    "posMarks": 3.0,
    "negMarks": 1.0,
    "sections": [
      {
        "id": "ga_arch",
        "name": "Indian Architecture & Culture",
        "qCount": 10,
        "marks": 30
      },
      {
        "id": "ga_polity",
        "name": "Polity & Local Governance (Art 243)",
        "qCount": 10,
        "marks": 30
      },
      {
        "id": "ga_static",
        "name": "Static GK & Classical Dances",
        "qCount": 5,
        "marks": 15
      }
    ]
  },
  {
    "id": "ssc_cgl_tier2_full_model",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CGL Tier-2 Full Model Examination (Session I: Sec 1 & 2)",
    "badge": "SSC CGL TIER-2",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 300,
    "durationMin": 120,
    "posMarks": 3.0,
    "negMarks": 1.0,
    "sections": [
      {
        "id": "quants",
        "name": "Mathematical Abilities",
        "qCount": 30,
        "marks": 90
      },
      {
        "id": "reasoning",
        "name": "Reasoning & Intelligence",
        "qCount": 30,
        "marks": 90
      },
      {
        "id": "english",
        "name": "English Language & Comprehension",
        "qCount": 25,
        "marks": 75
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 15,
        "marks": 45
      }
    ]
  },
  {
    "id": "ssc_chsl_mock_1",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CHSL T-I Full Mock Test 1 (Exam Level)",
    "badge": "SSC CHSL (10+2)",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_chsl_mock_2",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CHSL T-I Full Mock Test 2 (Speed Booster)",
    "badge": "SSC CHSL (10+2)",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cpo_full_mock_1",
    "commission": "ssc",
    "type": "full",
    "title": "SSC CPO Sub-Inspector Paper-1 All India Live Benchmark Mock",
    "badge": "SSC CPO SI",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga",
        "name": "General Knowledge",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "ssc_gd_full_mock_1",
    "commission": "ssc",
    "type": "full",
    "title": "SSC GD Constable All India Live Benchmark Mock",
    "badge": "SSC GD CONSTABLE",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 80,
    "marks": 160,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "Intelligence & Reasoning",
        "qCount": 20,
        "marks": 40
      },
      {
        "id": "ga",
        "name": "General Knowledge",
        "qCount": 20,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Elementary Mathematics",
        "qCount": 20,
        "marks": 40
      },
      {
        "id": "english",
        "name": "English / Hindi Language",
        "qCount": 20,
        "marks": 40
      }
    ]
  },
  {
    "id": "ssc_cgl_pyq_2025",
    "commission": "ssc",
    "type": "pyq",
    "title": "SSC CGL Tier-1 Official Shift Solved PYQ Paper 1",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Studies",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Numerical Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cgl_pyq_2024_shift2",
    "commission": "ssc",
    "type": "pyq",
    "title": "SSC CGL Tier-1 Official Shift-2 Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Studies",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Numerical Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Comprehension",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_chsl_pyq_official",
    "commission": "ssc",
    "type": "pyq",
    "title": "SSC CHSL Tier-1 Official Shift Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 60,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_cpo_pyq_official",
    "commission": "ssc",
    "type": "pyq",
    "title": "SSC CPO Sub-Inspector Paper-1 Official Solved PYQ",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga",
        "name": "General Knowledge",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "ssc_mts_pyq_official",
    "commission": "ssc",
    "type": "pyq",
    "title": "SSC MTS Non-Technical Official Solved Shift PYQ",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 90,
    "marks": 270,
    "durationMin": 90,
    "posMarks": 3.0,
    "negMarks": 1.0,
    "sections": [
      {
        "id": "quants",
        "name": "Numerical Aptitude",
        "qCount": 20,
        "marks": 60
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 20,
        "marks": 60
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 25,
        "marks": 75
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 25,
        "marks": 75
      }
    ]
  },
  {
    "id": "ssc_grammar_100_rules_drill",
    "commission": "ssc",
    "type": "sectional",
    "title": "100 Golden Rules English Grammar Speed Mastery Drill",
    "badge": "ENGLISH DRILL",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 20,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "english",
        "name": "Golden Grammar Rules & Spotting Errors",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_arch_art_drill",
    "commission": "ssc",
    "type": "sectional",
    "title": "SSC CGL Indian Architecture & Temple Art High-Yield Drill",
    "badge": "ARCHITECTURE DRILL",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 20,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "ga_arch",
        "name": "Indian Temple Styles & Mauryan Art",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_advance_maths_drill",
    "commission": "ssc",
    "type": "sectional",
    "title": "SSC CGL Advance Maths (Algebra & Geometry Theorems) Drill",
    "badge": "MATHS SPEED DRILL",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 25,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "quants",
        "name": "Algebra, Triangles & Circles Theorems",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_reasoning_speed_drill",
    "commission": "ssc",
    "type": "sectional",
    "title": "SSC Reasoning (Syllogisms, Coding & Series) 25-Q Drill",
    "badge": "REASONING DRILL",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 20,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "reasoning",
        "name": "Syllogism, Coding & Direction Tests",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ssc_ckm_computer_drill",
    "commission": "ssc",
    "type": "sectional",
    "title": "SSC CGL Tier-2 Computer Knowledge Module (CKM) Qualifying Drill",
    "badge": "COMPUTER QUALIFYING",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 20,
    "marks": 60,
    "durationMin": 15,
    "posMarks": 3.0,
    "negMarks": 1.0,
    "sections": [
      {
        "id": "ga_static",
        "name": "Computer Architecture & Networking Basics",
        "qCount": 20,
        "marks": 60
      }
    ]
  },
  {
    "id": "sbi_po_day_based_2026",
    "commission": "banking",
    "type": "exam_day",
    "title": "SBI PO Prelims Exam Day Based Live Simulator (Exact 20-Min Timer)",
    "badge": "SBI PO PRELIMS",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_po_day_based_2026",
    "commission": "banking",
    "type": "exam_day",
    "title": "IBPS PO Prelims Exam Day Live Test (Official Shift Pattern)",
    "badge": "IBPS PO PRELIMS",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "sbi_clerk_day_based_2026",
    "commission": "banking",
    "type": "exam_day",
    "title": "SBI Clerk Prelims Exam Day Speed Sprint (High Cutoff Mock)",
    "badge": "SBI CLERK",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Numerical Ability",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_rrb_po_day_based_2026",
    "commission": "banking",
    "type": "exam_day",
    "title": "IBPS RRB Officer Scale-I Prelims Exam Day Mock (Composite 45 Min)",
    "badge": "IBPS RRB PO",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 80,
    "marks": 80,
    "durationMin": 45,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 40,
        "marks": 40
      }
    ]
  },
  {
    "id": "sbi_po_prelims_mock1",
    "commission": "banking",
    "type": "full",
    "title": "SBI PO Prelims All-India Live Mock Test 1",
    "badge": "SBI PO PRELIMS",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "sbi_po_prelims_mock2",
    "commission": "banking",
    "type": "full",
    "title": "SBI PO Prelims All-India Live Mock Test 2 (Moderate-Hard)",
    "badge": "SBI PO PRELIMS",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "sbi_po_mains_mock1",
    "commission": "banking",
    "type": "full",
    "title": "SBI PO Mains All India Live Benchmark Mock (Data Analysis & GA)",
    "badge": "SBI PO MAINS",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 75,
    "marks": 150,
    "durationMin": 90,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "quants",
        "name": "Data Analysis & Interpretation",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "reasoning",
        "name": "Reasoning & Computer Aptitude",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "General & Banking Awareness",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ibps_po_prelims_mock1",
    "commission": "banking",
    "type": "full",
    "title": "IBPS PO Prelims All-India Live Mock Test 1",
    "badge": "IBPS PO PRELIMS",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_po_prelims_mock2",
    "commission": "banking",
    "type": "full",
    "title": "IBPS PO Prelims All-India Live Mock Test 2",
    "badge": "IBPS PO PRELIMS",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "sbi_clerk_prelims_mock1",
    "commission": "banking",
    "type": "full",
    "title": "SBI Clerk Prelims Benchmark Mock Test 1",
    "badge": "SBI CLERK",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Numerical Ability",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_clerk_prelims_mock1",
    "commission": "banking",
    "type": "full",
    "title": "IBPS Clerk Prelims Benchmark Mock Test 1",
    "badge": "IBPS CLERK",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Numerical Ability",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "rbi_grade_b_phase1_mock",
    "commission": "banking",
    "type": "full",
    "title": "RBI Grade B Phase-1 All India Benchmark Mock Test",
    "badge": "RBI GRADE B",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "ga_eco",
        "name": "General & Economic Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "english",
        "name": "English Language",
        "qCount": 15,
        "marks": 15
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 15,
        "marks": 15
      }
    ]
  },
  {
    "id": "sbi_po_pyq_2025",
    "commission": "banking",
    "type": "pyq",
    "title": "SBI PO Prelims Official Memory Based Solved PYQ 2025",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_po_pyq_2025",
    "commission": "banking",
    "type": "pyq",
    "title": "IBPS PO Prelims Official Memory Based Solved PYQ 2025",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "sbi_clerk_pyq_official",
    "commission": "banking",
    "type": "pyq",
    "title": "SBI Clerk Prelims Official Shift Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "quants",
        "name": "Numerical Ability",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 35,
        "marks": 35
      }
    ]
  },
  {
    "id": "ibps_rrb_po_pyq_official",
    "commission": "banking",
    "type": "pyq",
    "title": "IBPS RRB Officer Scale-I Official Shift Solved PYQ",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 80,
    "marks": 80,
    "durationMin": 45,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 40,
        "marks": 40
      }
    ]
  },
  {
    "id": "rbi_grade_b_ga_pyq",
    "commission": "banking",
    "type": "pyq",
    "title": "RBI Grade B Phase-1 GA & Economic Awareness Solved PYQ",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 50,
    "marks": 50,
    "durationMin": 45,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "ga_eco",
        "name": "Economic & Financial Awareness",
        "qCount": 50,
        "marks": 50
      }
    ]
  },
  {
    "id": "banking_financial_mains_mock",
    "commission": "banking",
    "type": "sectional",
    "title": "Banking & Financial Awareness Phase-I Mock Test (RBI & PSL)",
    "badge": "BANKING AWARENESS",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 20,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "ga_eco",
        "name": "Banking & Financial Awareness",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "ibps_clerk_speed_drill",
    "commission": "banking",
    "type": "sectional",
    "title": "IBPS PO / Clerk High-Speed Sectional Mock (Quants & DI)",
    "badge": "IBPS DRILL",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 50,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "quants",
        "name": "Quantitative Aptitude",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "reasoning",
        "name": "Reasoning Ability",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "banking_puzzle_drill",
    "commission": "banking",
    "type": "sectional",
    "title": "Banking Reasoning (Puzzles & Seating Arrangements) Speed Drill",
    "badge": "PUZZLE SPEED DRILL",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 25,
    "marks": 25,
    "durationMin": 20,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "reasoning",
        "name": "Puzzles, Box & Circular Arrangements",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "banking_english_drill",
    "commission": "banking",
    "type": "sectional",
    "title": "Banking English (Reading Comprehension & Cloze Test) Drill",
    "badge": "ENGLISH SPEED DRILL",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 30,
    "marks": 30,
    "durationMin": 20,
    "posMarks": 1.0,
    "negMarks": 0.25,
    "sections": [
      {
        "id": "english",
        "name": "Comprehension, Cloze Test & Error Spotting",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "banking_rbi_corridor_drill",
    "commission": "banking",
    "type": "sectional",
    "title": "RBI Monetary Policy & Priority Sector Lending (PSL) Specialist Drill",
    "badge": "RBI POLICY DRILL",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 20,
    "posMarks": 2.0,
    "negMarks": 0.5,
    "sections": [
      {
        "id": "ga_eco",
        "name": "Repo, SDF, MSF & Priority Sector Targets",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "rrb_ntpc_day_based_2026",
    "commission": "railways",
    "type": "exam_day",
    "title": "RRB NTPC CBT-1 Exam Day Based Mock (100 Qs / 90 Mins)",
    "badge": "RRB NTPC CBT-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_group_d_day_based_2026",
    "commission": "railways",
    "type": "exam_day",
    "title": "RRB Group D Exam Day Live Simulator (100 Qs / 90 Mins)",
    "badge": "RRB GROUP D",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "ga",
        "name": "Current Affairs & GK",
        "qCount": 20,
        "marks": 20
      }
    ]
  },
  {
    "id": "rrb_alp_cbt1_day_based_2026",
    "commission": "railways",
    "type": "exam_day",
    "title": "RRB ALP (Assistant Loco Pilot) CBT-1 Exam Day Mock",
    "badge": "RRB ALP CBT-1",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 75,
    "marks": 75,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 10,
        "marks": 10
      }
    ]
  },
  {
    "id": "rrb_ntpc_cbt2_day_based_2026",
    "commission": "railways",
    "type": "exam_day",
    "title": "RRB NTPC CBT-2 Level 5/6 Exam Day Benchmark Paper",
    "badge": "RRB NTPC CBT-2",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_cbt1_mock",
    "commission": "railways",
    "type": "full",
    "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 1",
    "badge": "RAILWAYS RRB",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_cbt1_mock2",
    "commission": "railways",
    "type": "full",
    "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 2",
    "badge": "RAILWAYS RRB",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_cbt1_mock3",
    "commission": "railways",
    "type": "full",
    "title": "RRB NTPC CBT-1 All India Benchmark Mock Test 3",
    "badge": "RAILWAYS RRB",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_cbt2_mock1",
    "commission": "railways",
    "type": "full",
    "title": "RRB NTPC CBT-2 All India Full Length Mock Test 1",
    "badge": "RAILWAYS RRB",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence & Reasoning",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_group_d_mock1",
    "commission": "railways",
    "type": "full",
    "title": "RRB Group D All India Live Mock Test 1",
    "badge": "RRB GROUP D",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "ga",
        "name": "Current Affairs & GK",
        "qCount": 20,
        "marks": 20
      }
    ]
  },
  {
    "id": "rrb_group_d_mock2",
    "commission": "railways",
    "type": "full",
    "title": "RRB Group D All India Live Mock Test 2",
    "badge": "RRB GROUP D",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "ga",
        "name": "Current Affairs & GK",
        "qCount": 20,
        "marks": 20
      }
    ]
  },
  {
    "id": "rrb_alp_cbt1_full_mock",
    "commission": "railways",
    "type": "full",
    "title": "RRB ALP (Assistant Loco Pilot) CBT-1 Full Mock Test",
    "badge": "RRB ALP CBT-1",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 75,
    "marks": 75,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 10,
        "marks": 10
      }
    ]
  },
  {
    "id": "rrb_technician_mock",
    "commission": "railways",
    "type": "full",
    "title": "RRB Technician Grade-III All India Mock Test",
    "badge": "RRB TECHNICIAN",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science & Basic Physics",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_pyq_shift1",
    "commission": "railways",
    "type": "pyq",
    "title": "RRB NTPC CBT-1 Official Shift Solved PYQ Paper (Shift 1)",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_ntpc_pyq_shift2",
    "commission": "railways",
    "type": "pyq",
    "title": "RRB NTPC CBT-1 Official Shift Solved PYQ Paper (Shift 2)",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_group_d_pyq_official",
    "commission": "railways",
    "type": "pyq",
    "title": "RRB Group D Official Shift Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 90,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "ga",
        "name": "Current Affairs",
        "qCount": 20,
        "marks": 20
      }
    ]
  },
  {
    "id": "rrb_alp_pyq_official",
    "commission": "railways",
    "type": "pyq",
    "title": "RRB ALP CBT-1 Official Shift Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 75,
    "marks": 75,
    "durationMin": 60,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "quants",
        "name": "Mathematics",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "reasoning",
        "name": "General Intelligence",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga_sci",
        "name": "General Science",
        "qCount": 20,
        "marks": 20
      },
      {
        "id": "ga",
        "name": "General Awareness",
        "qCount": 10,
        "marks": 10
      }
    ]
  },
  {
    "id": "rrb_ntpc_polity_pyq_mock",
    "commission": "railways",
    "type": "pyq",
    "title": "RRB NTPC Indian Polity & Constitution Official PYQ Test",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 25,
    "marks": 25,
    "durationMin": 20,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Constitution & Local Governance",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "rrb_general_science_drill",
    "commission": "railways",
    "type": "sectional",
    "title": "RRB General Science (Physics, Chemistry & Biology) Rapid 30-Q Drill",
    "badge": "SCIENCE DRILL",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 30,
    "marks": 30,
    "durationMin": 20,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "Physics, Chemistry & Biology PYQs",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_maths_speed_drill",
    "commission": "railways",
    "type": "sectional",
    "title": "RRB Mathematics (Arithmetic & Fast Calculation) Booster Drill",
    "badge": "MATHS SPEED DRILL",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 30,
    "marks": 30,
    "durationMin": 25,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "quants",
        "name": "Arithmetic & Numerical Speed Hacks",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_reasoning_drill",
    "commission": "railways",
    "type": "sectional",
    "title": "RRB General Intelligence (Analogy, Series & Direction) Drill",
    "badge": "REASONING DRILL",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 30,
    "marks": 30,
    "durationMin": 20,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "reasoning",
        "name": "Series, Analogy & Venn Diagrams",
        "qCount": 30,
        "marks": 30
      }
    ]
  },
  {
    "id": "rrb_railway_gk_drill",
    "commission": "railways",
    "type": "sectional",
    "title": "Indian Railways Static GK, Zones & Tech Facts Drill",
    "badge": "RAILWAY GK DRILL",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 25,
    "marks": 25,
    "durationMin": 15,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_static",
        "name": "Railway History, Zones & Modern Rolling Stock",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "rrb_ca_budget_drill",
    "commission": "railways",
    "type": "sectional",
    "title": "RRB Current Affairs & Railway Union Budget Capsule Drill",
    "badge": "BUDGET & CA DRILL",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 25,
    "marks": 25,
    "durationMin": 15,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga",
        "name": "Union Budget 2026-27 & Rail Capex Outlay",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "upsc_cse_day_based_2026",
    "commission": "upsc",
    "type": "exam_day",
    "title": "UPSC CSE Prelims 2026 GS Paper-1 Exam Day Simulation",
    "badge": "UPSC CSE GS-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Governance",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Social Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Ecology",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science, Tech & Current Events",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_csat_day_based_2026",
    "commission": "upsc",
    "type": "exam_day",
    "title": "UPSC CSE Prelims CSAT Paper-2 Exam Day Speed Simulator (80 Qs)",
    "badge": "UPSC CSAT",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 80,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.5,
    "negMarks": 0.83,
    "sections": [
      {
        "id": "english",
        "name": "Reading Comprehension",
        "qCount": 30,
        "marks": 75
      },
      {
        "id": "reasoning",
        "name": "Logical Reasoning & Analytical Ability",
        "qCount": 25,
        "marks": 62.5
      },
      {
        "id": "quants",
        "name": "Basic Numeracy & Data Interpretation",
        "qCount": 25,
        "marks": 62.5
      }
    ]
  },
  {
    "id": "upsc_cds_day_based_2026",
    "commission": "upsc",
    "type": "exam_day",
    "title": "UPSC CDS-I Examination GAT Exam Day Live Test",
    "badge": "UPSC CDS",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "english",
        "name": "English Language",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Knowledge & Science",
        "qCount": 50,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_nda_day_based_2026",
    "commission": "upsc",
    "type": "exam_day",
    "title": "UPSC NDA & NA General Ability Test (GAT) Exam Day Mock",
    "badge": "UPSC NDA",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "english",
        "name": "English",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "ga_sci",
        "name": "General Science & Physics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga",
        "name": "History, Geography & GK",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "upsc_cse_gs1_mock",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 1",
    "badge": "UPSC CSE GS-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Constitution",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Geography",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science & Current Affairs",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_cse_gs1_mock2",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 2",
    "badge": "UPSC CSE GS-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Constitution",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Geography",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science & Current Affairs",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_cse_gs1_mock3",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CSE Prelims 2026 GS Paper-1 All India Mock 3",
    "badge": "UPSC CSE GS-1",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Constitution",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Geography",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science & Current Affairs",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_csat_full_mock1",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CSE Prelims CSAT Paper-2 All India Mock Test 1",
    "badge": "UPSC CSAT",
    "badgeColor": "bg-blue-100 text-blue-800 border-blue-300",
    "qCount": 80,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.5,
    "negMarks": 0.83,
    "sections": [
      {
        "id": "english",
        "name": "Reading Comprehension",
        "qCount": 30,
        "marks": 75
      },
      {
        "id": "reasoning",
        "name": "Logical Reasoning & Analytical Ability",
        "qCount": 25,
        "marks": 62.5
      },
      {
        "id": "quants",
        "name": "Basic Numeracy & Data Interpretation",
        "qCount": 25,
        "marks": 62.5
      }
    ]
  },
  {
    "id": "upsc_cds_maths_mock",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CDS Elementary Mathematics Full Length Mock Test",
    "badge": "UPSC CDS MATHS",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "quants",
        "name": "Arithmetic, Algebra & Trigonometry",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "quants",
        "name": "Geometry, Mensuration & Statistics",
        "qCount": 50,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_cds_gk_mock",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CDS General Knowledge & Current Affairs Full Mock",
    "badge": "UPSC CDS GK",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "ga_sci",
        "name": "General Science (Physics, Chem, Bio)",
        "qCount": 40,
        "marks": 40
      },
      {
        "id": "ga_polity",
        "name": "Indian Polity & History",
        "qCount": 35,
        "marks": 35
      },
      {
        "id": "ga_ca",
        "name": "Geography & Defence Affairs",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "upsc_nda_gat_full_mock",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC NDA Mathematics & GAT Full Length Mock Test",
    "badge": "UPSC NDA",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "english",
        "name": "English Vocabulary & Grammar",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "ga_sci",
        "name": "Physics & Chemistry",
        "qCount": 30,
        "marks": 30
      },
      {
        "id": "ga",
        "name": "History, Geography & Current Events",
        "qCount": 20,
        "marks": 20
      }
    ]
  },
  {
    "id": "upsc_capf_paper1_mock",
    "commission": "upsc",
    "type": "full",
    "title": "UPSC CAPF (Assistant Commandants) Paper-1 General Ability Mock",
    "badge": "UPSC CAPF AC",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 100,
    "marks": 250,
    "durationMin": 120,
    "posMarks": 2.5,
    "negMarks": 0.83,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Indian Polity & Economy",
        "qCount": 30,
        "marks": 75
      },
      {
        "id": "ga_sci",
        "name": "General Science & Tech",
        "qCount": 25,
        "marks": 62.5
      },
      {
        "id": "ga_ca",
        "name": "History, Geography & Security Affairs",
        "qCount": 25,
        "marks": 62.5
      },
      {
        "id": "quants",
        "name": "General Mental Ability",
        "qCount": 20,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_cse_pyq_2025",
    "commission": "upsc",
    "type": "pyq",
    "title": "UPSC CSE Prelims 2025 GS-1 Official Solved Question Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Constitution",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Geography",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science & Current Affairs",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_cse_pyq_2024",
    "commission": "upsc",
    "type": "pyq",
    "title": "UPSC CSE Prelims 2024 GS-1 Official Solved Question Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Polity & Constitution",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_eco",
        "name": "Economy & Development",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_env",
        "name": "Environment & Geography",
        "qCount": 25,
        "marks": 50
      },
      {
        "id": "ga_ca",
        "name": "Science & Current Affairs",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_csat_pyq_2025",
    "commission": "upsc",
    "type": "pyq",
    "title": "UPSC CSE Prelims 2025 CSAT Official Solved Paper with Explanations",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 80,
    "marks": 200,
    "durationMin": 120,
    "posMarks": 2.5,
    "negMarks": 0.83,
    "sections": [
      {
        "id": "english",
        "name": "Comprehension Passages",
        "qCount": 30,
        "marks": 75
      },
      {
        "id": "reasoning",
        "name": "Logical Reasoning & Syllogisms",
        "qCount": 25,
        "marks": 62.5
      },
      {
        "id": "quants",
        "name": "Quant & Permutations-Combinations",
        "qCount": 25,
        "marks": 62.5
      }
    ]
  },
  {
    "id": "upsc_cds_nda_gat",
    "commission": "upsc",
    "type": "pyq",
    "title": "UPSC CDS / NDA General Ability Test (GAT) Mock",
    "badge": "DEFENCE CDS/NDA",
    "badgeColor": "bg-slate-100 text-slate-800 border-slate-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "english",
        "name": "English",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "ga",
        "name": "General Knowledge",
        "qCount": 50,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_nda_pyq_official",
    "commission": "upsc",
    "type": "pyq",
    "title": "UPSC NDA GAT Official Shift Solved PYQ Paper",
    "badge": "OFFICIAL PYQ",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 100,
    "marks": 100,
    "durationMin": 120,
    "posMarks": 1.0,
    "negMarks": 0.33,
    "sections": [
      {
        "id": "english",
        "name": "English Grammar & Vocab",
        "qCount": 50,
        "marks": 50
      },
      {
        "id": "ga_sci",
        "name": "General Science & Physics",
        "qCount": 25,
        "marks": 25
      },
      {
        "id": "ga",
        "name": "Social Studies & Current Affairs",
        "qCount": 25,
        "marks": 25
      }
    ]
  },
  {
    "id": "upsc_polity_constitution_drill",
    "commission": "upsc",
    "type": "sectional",
    "title": "UPSC Indian Polity & Constitution (Articles 1-395 & Judgments) Drill",
    "badge": "POLITY SPECIALIST",
    "badgeColor": "bg-amber-100 text-amber-800 border-amber-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_polity",
        "name": "Articles 1-395, Basic Structure & Judgments",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_economy_budget_drill",
    "commission": "upsc",
    "type": "sectional",
    "title": "UPSC Economy, Monetary Policy & 16th Finance Commission Drill",
    "badge": "ECONOMY DRILL",
    "badgeColor": "bg-indigo-100 text-indigo-800 border-indigo-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_eco",
        "name": "Inflation Targeting, Devolution & FRBM Act",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_env_biodiversity_drill",
    "commission": "upsc",
    "type": "sectional",
    "title": "UPSC Environment, Ecology & IUCN Red List Species Drill",
    "badge": "ENVIRONMENT DRILL",
    "badgeColor": "bg-emerald-100 text-emerald-800 border-emerald-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_env",
        "name": "IUCN Species, Protected Areas & Climate Accords",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_history_culture_drill",
    "commission": "upsc",
    "type": "sectional",
    "title": "UPSC Modern History & Indian Temple Architecture Drill",
    "badge": "ART & CULTURE DRILL",
    "badgeColor": "bg-purple-100 text-purple-800 border-purple-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_arch",
        "name": "Mauryan Art, Temple Styles & Freedom Movement",
        "qCount": 25,
        "marks": 50
      }
    ]
  },
  {
    "id": "upsc_sci_tech_ai_drill",
    "commission": "upsc",
    "type": "sectional",
    "title": "UPSC Science & Tech, AI Mission & Space Exploration Drill",
    "badge": "SCI-TECH DRILL",
    "badgeColor": "bg-sky-100 text-sky-800 border-sky-300",
    "qCount": 25,
    "marks": 50,
    "durationMin": 30,
    "posMarks": 2.0,
    "negMarks": 0.66,
    "sections": [
      {
        "id": "ga_ca",
        "name": "IndiaAI, Gaganyaan, Semiconductor & DPI",
        "qCount": 25,
        "marks": 50
      }
    ]
  }
];

  // 2. MULTI-SECTION AUTHENTIC QUESTION BANK
  const QUESTION_BANK = {
    // SECTION 1: REASONING
    reasoning: [
      {
        q: "Statements: \n1. Some rivers are mountains.\n2. All mountains are clouds.\nConclusions: \nI. Some clouds are rivers.\nII. All rivers are clouds.",
        options: ["Only Conclusion I follows", "Only Conclusion II follows", "Both I and II follow", "Neither I nor II follows"],
        correct: 0,
        explanation: "Rivers overlap with mountains, and since all mountains are entirely inside clouds, the overlapping portion of rivers is definitely inside clouds. Therefore, Some clouds are rivers is definitively true."
      },
      {
        q: "In a certain code language, 'EXAMINATION' is written as 'FYBNJOBUJPO'. How will 'COMMISSION' be written in that code language?",
        options: ["DPNNJTTJPO", "DPNNISSJPO", "DONNJTTJPO", "EPMMJTTJPO"],
        correct: 0,
        explanation: "Each letter is shifted forward by +1: C(+1)=D, O(+1)=P, M(+1)=N, M(+1)=N, I(+1)=J, S(+1)=T, S(+1)=T, I(+1)=J, O(+1)=P, N(+1)=O. Hence, DPNNJTTJPO."
      },
      {
        q: "Select the related number pair from the given alternatives: 14 : 210 :: 18 : ?",
        options: ["342", "324", "360", "306"],
        correct: 0,
        explanation: "Pattern: n : (n² + n). Here, 14² + 14 = 196 + 14 = 210. Similarly, 18² + 18 = 324 + 18 = 342."
      },
      {
        q: "Pointing to a photograph, a woman says: 'He is the only son of the wife of the father of my brother.' How is the man in the photograph related to the woman?",
        options: ["Brother", "Father", "Maternal Uncle", "Cousin"],
        correct: 0,
        explanation: "'Father of my brother' = Woman's father. 'Wife of my father' = Woman's mother. 'Only son of my mother' = Woman's brother. Hence, the man is her brother."
      },
      {
        q: "A person travels 12 km North, then turns Right and travels 5 km. How far and in which direction is he now from his starting point?",
        options: ["13 km North-East", "17 km North", "13 km North-West", "15 km East"],
        correct: 0,
        explanation: "Using Pythagoras theorem: Distance = √(12² + 5²) = √(144 + 25) = √169 = 13 km. Direction is North-East."
      }
    ],

    // SECTION 2: GENERAL AWARENESS (CORE)
    ga: [
      {
        q: "Under which Article of the Constitution of India is the Finance Commission constituted by the President every fifth year?",
        options: ["Article 280", "Article 270", "Article 300A", "Article 110"],
        correct: 0,
        explanation: "Article 280 provides for the establishment of a Finance Commission to recommend net tax devolution principles between the Union and States."
      },
      {
        q: "In which landmark verdict did the Supreme Court of India recognize freedom from adverse climate change effects under Articles 14 and 21?",
        options: ["M.K. Ranjitsinh & Ors. v. Union of India (2024)", "Kesavananda Bharati v. State of Kerala (1973)", "Maneka Gandhi v. Union of India (1978)", "Navtej Singh Johar v. Union of India (2018)"],
        correct: 0,
        explanation: "In M.K. Ranjitsinh (April 2024), a bench headed by CJI D.Y. Chandrachud linked clean climate rights directly to the fundamental right to life (Art 21) and equality (Art 14)."
      },
      {
        q: "The Reserve Bank of India officially targets headline inflation measured through which index?",
        options: ["Consumer Price Index (Combined) Base 2012=100", "Wholesale Price Index (WPI) Base 2011-12", "Index of Industrial Production (IIP)", "GDP Deflator at Constant Prices"],
        correct: 0,
        explanation: "The RBI Monetary Policy Committee targets headline CPI (Combined) inflation within the 4% (+/- 2%) band under the amended RBI Act, 1934."
      },
      {
        q: "The Great Indian Bustard (Ardeotis nigriceps) is classified under which category on the IUCN Red List of Threatened Species?",
        options: ["Critically Endangered (CR)", "Vulnerable (VU)", "Near Threatened (NT)", "Least Concern (LC)"],
        correct: 0,
        explanation: "The Great Indian Bustard is Critically Endangered and protected under Schedule-I of the Wildlife (Protection) Act, 1972, with primary breeding habitats in Desert National Park (Rajasthan)."
      },
      {
        q: "Which constitutional amendment introduced the 10% reservation for Economically Weaker Sections (EWS)?",
        options: ["103rd Constitutional Amendment Act, 2019", "101st Constitutional Amendment Act, 2016", "104th Constitutional Amendment Act, 2020", "99th Constitutional Amendment Act, 2014"],
        correct: 0,
        explanation: "The 103rd Amendment inserted Articles 15(6) and 16(6) to provide up to 10% reservation for EWS outside SC/ST/OBC quotas."
      }
    ],

    // SECTION 2B: INDIAN ARCHITECTURE & ART (PARMAR SSC SYNTHESIS)
    
    // SECTION 2C: GENERAL SCIENCE (RRB NTPC, GROUP D & ALP)
    ga_sci: [
      {
        q: "In an electric circuit, what is the equivalent resistance when two resistors of 6 Ω and 12 Ω are connected in parallel?",
        options: ["4 Ω", "18 Ω", "9 Ω", "2 Ω"],
        correct: 0,
        explanation: "For parallel resistors: 1/R_eq = 1/R₁ + 1/R₂ = 1/6 + 1/12 = 3/12 = 1/4. Hence, R_eq = 4 Ω."
      },
      {
        q: "Which plant hormone is exclusively gaseous in nature and regulates the ripening of fruits?",
        options: ["Ethylene", "Auxin", "Gibberellin", "Abscisic Acid"],
        correct: 0,
        explanation: "Ethylene (C₂H₄) is the only gaseous phytohormone responsible for triggering climacteric fruit ripening and leaf abscission."
      },
      {
        q: "What is the chemical name and formula of Plaster of Paris (POP)?",
        options: ["Calcium sulphate hemihydrate (CaSO₄·½H₂O)", "Calcium sulphate dihydrate (CaSO₄·2H₂O)", "Calcium oxychloride (CaOCl₂)", "Sodium hydrogen carbonate (NaHCO₃)"],
        correct: 0,
        explanation: "Plaster of Paris is Calcium sulphate hemihydrate (CaSO₄·½H₂O), prepared by carefully heating Gypsum at 373 K."
      },
      {
        q: "If an object is placed at the center of curvature (C) in front of a concave mirror, where is the image formed?",
        options: ["At the center of curvature (C), real, inverted and same size", "At the principal focus (F), virtual and diminished", "Beyond C, real and enlarged", "Between C and F, real and diminished"],
        correct: 0,
        explanation: "When an object is placed at C in front of a concave mirror, the reflected rays converge at C, producing a real, inverted image of the exact same size."
      },
      {
        q: "Which human organ is commonly termed the 'graveyard of Red Blood Cells (RBCs)'?",
        options: ["Spleen", "Liver", "Bone Marrow", "Kidney"],
        correct: 0,
        explanation: "The Spleen filters worn-out and aged erythrocytes (RBCs after their ~120 day lifespan) and breaks them down, hence termed the graveyard of RBCs."
      }
    ],

    // SECTION 2D: UPSC ENVIRONMENT & ECOLOGY
    ga_env: [
      {
        q: "Which of the following Ramsar wetland sites in India is famous for floating vegetation islands known as 'Phumdis'?",
        options: ["Loktak Lake (Manipur)", "Chilika Lake (Odisha)", "Keoladeo National Park (Rajasthan)", "Wular Lake (Jammu & Kashmir)"],
        correct: 0,
        explanation: "Loktak Lake in Manipur is the only floating national park in the world (Keibul Lamjao), famous for Phumdis and the endangered Sangai brow-antlered deer."
      },
      {
        q: "Under India's updated Panchamrit climate commitments presented at COP26/COP28, what is the targeted non-fossil energy capacity by 2030?",
        options: ["500 GW", "175 GW", "300 GW", "750 GW"],
        correct: 0,
        explanation: "India committed to achieving 500 GW of non-fossil fuel electricity generation capacity by the year 2030."
      }
    ],

    // SECTION 2E: CENTRAL CURRENT AFFAIRS & TECH (INDIA-AI & DPI)
    ga_ca: [
      {
        q: "Under the IndiaAI Mission approved by the Union Cabinet, how many graphics processing units (GPUs) are targeted to be provisioned as sovereign compute capacity?",
        options: ["10,000 or more GPUs", "2,500 GPUs", "50,000 GPUs", "1,000 GPUs"],
        correct: 0,
        explanation: "The IndiaAI Mission establishes an AI compute infrastructure of 10,000+ GPUs to democratize AI compute access for Indian startups and researchers."
      },
      {
        q: "Which bilateral linkage enabled real-time cross-border retail remittances between India's UPI and Singapore's payment system?",
        options: ["UPI - PayNow Linkage", "UPI - Pix Linkage", "UPI - PromptPay Linkage", "UPI - Jaywan Linkage"],
        correct: 0,
        explanation: "The UPI-PayNow linkage launched between the Reserve Bank of India and Monetary Authority of Singapore enables seamless peer-to-peer cross-border remittances."
      }
    ],

    ga_arch: [
      {
        q: "The Didarganj Yakshini sculpture, discovered near Patna, is celebrated as a masterpiece of Mauryan court art. Which distinctive surface finish characterizes this sculpture?",
        options: ["Mirror-like lustrous Mauryan polish", "Glazed terracotta enamel", "Rough unpolished granite", "Lime stucco plaster overlay"],
        correct: 0,
        explanation: "The Didarganj Yakshi (3rd century BCE) was sculpted from fine-grained Chunar sandstone and burnished with the famous mirror-like glossy 'Mauryan Polish'."
      },
      {
        q: "Which medieval Indian dynasty perfected the Vesara temple style characterized by soft soapstone carvings and star-shaped (stellate) ground plans?",
        options: ["Hoysala Dynasty (Belur & Halebidu)", "Chola Dynasty (Thanjavur)", "Solanki Dynasty (Modhera)", "Eastern Ganga Dynasty (Konark)"],
        correct: 0,
        explanation: "The Hoysalas of Karnataka employed soft chloritic schist soapstone to construct star-shaped (stellate) multiple shrines on a common platform, inscribed as UNESCO World Heritage in 2023."
      },
      {
        q: "In the Odisha/Kalinga school of Nagara temple architecture, what is the assembly/prayer hall (Mandapa) adjoining the sanctum known as?",
        options: ["Jagamohana", "Rekha Deula", "Natamandira", "Bhogamandira"],
        correct: 0,
        explanation: "In Kalinga temple architecture, the tall curvilinear sanctum tower is called Rekha Deula, while the square pillared assembly hall with a stepped pyramidal roof is known as the Jagamohana."
      },
      {
        q: "On the abacus of the Sarnath Lion Capital of Ashoka, which four animals are carved in high relief?",
        options: ["Lion, Elephant, Bull, and Horse", "Tiger, Rhino, Elephant, and Deer", "Lion, Leopard, Bull, and Camel", "Bull, Peacock, Horse, and Elephant"],
        correct: 0,
        explanation: "The circular abacus of the Sarnath Capital depicts a galloping Horse (West), a Bull (South), an Elephant (East), and a Lion (North), separated by 24-spoked Dharmachakras."
      },
      {
        q: "In classical Buddhist Stupa architecture, which element represents the sacred square railed balcony crowning the hemispherical dome (Anda)?",
        options: ["Harmika", "Medhi", "Torana", "Vedika"],
        correct: 0,
        explanation: "The Harmika is the square railed balcony atop the Anda representing the abode of the gods, supporting the central mast (Yashti) and triple umbrella (Chhatra)."
      }
    ],

    // SECTION 2C: POLITY & LOCAL GOVERNANCE (RRB NTPC & SSC PYQS)
    ga_polity: [
      {
        q: "Under the 74th Constitutional Amendment Act, which Article specifically empowers Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees?",
        options: ["Article 243X", "Article 243Q", "Article 243W", "Article 243ZA"],
        correct: 0,
        explanation: "Article 243X provides constitutional financial authority for Municipalities to levy, collect, and appropriate local taxes, duties, tolls, and fees as authorized by the State Legislature."
      },
      {
        q: "Which constitutional article provides for the constitution of a State Finance Commission by the Governor every five years to review the financial position of Panchayats?",
        options: ["Article 243I", "Article 243K", "Article 280", "Article 243D"],
        correct: 0,
        explanation: "Article 243I mandates the Governor of a State to constitute a State Finance Commission every five years. Under Article 243Y, this commission also reviews the finances of Municipalities."
      },
      {
        q: "The superintendence, direction, and conduct of all elections to Panchayats are vested in an independent State Election Commission under which Article?",
        options: ["Article 243K", "Article 324", "Article 243A", "Article 243E"],
        correct: 0,
        explanation: "Article 243K establishes the State Election Commission for Panchayats (and Article 243ZA for Municipalities), whose Commissioner is appointed by the Governor."
      },
      {
        q: "Under which Article of the Constitution can Parliament establish Administrative Tribunals (such as the Central Administrative Tribunal - CAT) for public service disputes?",
        options: ["Article 323A", "Article 323B", "Article 136", "Article 226"],
        correct: 0,
        explanation: "Article 323A empowers Parliament to establish Administrative Tribunals for disputes concerning the recruitment and conditions of service of civil servants (implemented via Administrative Tribunals Act 1985)."
      },
      {
        q: "The 73rd Constitutional Amendment Act, 1992 added the Eleventh Schedule to the Constitution. How many functional items are placed within the purview of Panchayats in this schedule?",
        options: ["29 functional items", "18 functional items", "22 functional items", "12 functional items"],
        correct: 0,
        explanation: "The 11th Schedule contains 29 functional items for Panchayats. The 12th Schedule (Municipalities) contains 18 functional items."
      }
    ],

    // SECTION 2D: STATIC GK & DANCES
    ga_static: [
      {
        q: "The Sattriya classical dance of India was introduced in the 15th century CE by which revered Vaishnavite saint and social reformer?",
        options: ["Srimanta Sankardev", "Chaitanya Mahaprabhu", "Purandara Dasa", "Tyagaraja"],
        correct: 0,
        explanation: "Sattriya was originated by Mahapurush Srimanta Sankardev in Assam as an accompaniment to the Ankia Naat (one-act plays) in Vaishnavite Sattras (monasteries)."
      },
      {
        q: "The characteristic 'Tribhanga' posture (three bends in body at neck, torso, and knee) is a signature hallmark of which classical dance?",
        options: ["Odissi", "Bharatanatyam", "Kathak", "Kathakali"],
        correct: 0,
        explanation: "The Tribhanga (three body bends) and Chowk (square stance) are fundamental stances of Odissi classical dance, echoing temple sculptures of Konark."
      },
      {
        q: "Cheraw is an ancient traditional folk dance involving rhythmic bamboo staves striking the ground. Which North-Eastern state is famous for Cheraw?",
        options: ["Mizoram", "Tripura", "Nagaland", "Meghalaya"],
        correct: 0,
        explanation: "Cheraw (Bamboo Dance) is the signature folk dance of Mizoram, performed during festivals such as Chapchar Kut."
      }
    ],

    // SECTION 2E: BANKING & FINANCIAL ECONOMY
    ga_eco: [
      {
        q: "What is the mandatory overall Priority Sector Lending (PSL) target for domestic scheduled commercial banks (excluding RRBs and Small Finance Banks)?",
        options: ["40% of Adjusted Net Bank Credit (ANBC)", "75% of ANBC", "18% of ANBC", "50% of ANBC"],
        correct: 0,
        explanation: "Domestic Scheduled Commercial Banks must allocate 40% of ANBC or Credit Equivalent of Off-Balance Sheet Exposure (CEOBE) to Priority Sector Lending."
      },
      {
        q: "Under revised RBI guidelines, what is the specific PSL sub-target earmarked for Small and Marginal Farmers (SMFs)?",
        options: ["10% of ANBC", "18% of ANBC", "7.5% of ANBC", "12% of ANBC"],
        correct: 0,
        explanation: "Out of the 18% total agriculture PSL target, 10% is specifically earmarked for Small and Marginal Farmers (SMFs)."
      },
      {
        q: "Which monetary policy instrument functions as the lower bound of the Liquidity Adjustment Facility (LAF) corridor and absorbs liquidity without requiring collateral?",
        options: ["Standing Deposit Facility (SDF)", "Reverse Repo Rate", "Marginal Standing Facility (MSF)", "Bank Rate"],
        correct: 0,
        explanation: "The Standing Deposit Facility (SDF), set at Repo - 25 bps, enables RBI to absorb surplus liquidity from commercial banks without providing government securities as collateral."
      },
      {
        q: "Under RBI asset classification norms, an account where principal or interest is overdue for 61 to 90 days is classified as which Special Mention Account?",
        options: ["SMA-2", "SMA-1", "SMA-0", "Sub-standard Asset"],
        correct: 0,
        explanation: "SMA-0: 1 to 30 days overdue; SMA-1: 31 to 60 days overdue; SMA-2: 61 to 90 days overdue. Beyond 90 days, it is classified as an NPA."
      }
    ],

    // SECTION 3: QUANTITATIVE APTITUDE
    quants: [
      {
        q: "A shopkeeper sells an article for ₹840 at a gain of 20%. If he had sold it for ₹735, what would have been his profit or loss percentage?",
        options: ["5% Profit", "5% Loss", "8% Profit", "7.5% Loss"],
        correct: 0,
        explanation: "Cost Price = 840 / 1.20 = ₹700. If sold for ₹735, Profit = 735 - 700 = ₹35. Profit % = (35 / 700) * 100 = 5% Profit."
      },
      {
        q: "A can complete a piece of work in 12 days, while B can complete it in 18 days. If they work together for 4 days, what fraction of work remains to be done?",
        options: ["4/9", "5/9", "1/3", "2/5"],
        correct: 0,
        explanation: "Total work = LCM(12, 18) = 36 units. Efficiency: A = 3 units/day, B = 2 units/day. Combined = 5 units/day. In 4 days = 20 units done. Remaining = 16 units. Fraction = 16/36 = 4/9."
      },
      {
        q: "A train running at a speed of 72 km/h crosses a 250 m long platform in 26 seconds. What is the length of the train?",
        options: ["270 meters", "250 meters", "280 meters", "300 meters"],
        correct: 0,
        explanation: "Speed in m/s = 72 * (5/18) = 20 m/s. Total distance in 26s = 20 * 26 = 520 m. Length of train = 520 - 250 = 270 meters."
      },
      {
        q: "What will be the compound interest on a sum of ₹16,000 at 10% per annum for 2 years compounded annually?",
        options: ["₹3,360", "₹3,200", "₹3,500", "₹3,640"],
        correct: 0,
        explanation: "Amount = 16,000 * (1.10)² = 16,000 * 1.21 = ₹19,360. CI = 19,360 - 16,000 = ₹3,360."
      },
      {
        q: "The ratio of present ages of A and B is 4 : 5. Six years hence, their ages will be in the ratio 6 : 7. What is the present age of A?",
        options: ["12 years", "15 years", "18 years", "24 years"],
        correct: 0,
        explanation: "Let ages be 4x and 5x. (4x + 6) / (5x + 6) = 6 / 7 => 28x + 42 = 30x + 36 => 2x = 6 => x = 3. Age of A = 4 * 3 = 12 years."
      }
    ],

    // SECTION 4: ENGLISH COMPREHENSION & 100 GOLDEN RULES (AMAN SIR SYNTHESIS)
    english: [
      {
        q: "Identify the grammatically correct sentence involving possessive forms:",
        options: ["I have decided that I will not work at your company anymore.", "I have decided that I will not work at yours company anymore.", "Their is the best proposal submitted to the ministry.", "The max speed of this car is greater than your."],
        correct: 0,
        explanation: "Possessive adjectives (your, my, their) qualify a noun ('your company'). Possessive pronouns (yours, theirs) stand alone without nouns."
      },
      {
        q: "Spot the error: 'He introduced (A) / to the Chairman (B) / as the General Secretary of the party (C) / No error (D)'",
        options: ["He introduced", "to the Chairman", "as the General Secretary of the party", "No error"],
        correct: 0,
        explanation: "Verbs like 'introduce, avail, adapt, exert' when used transitively without a direct object must take a reflexive pronoun: 'He introduced himself'."
      },
      {
        q: "Spot the error: 'The climate of Shimla (A) / is substantially cooler (B) / than Delhi (C) / during peak winter (D)'",
        options: ["than Delhi", "The climate of Shimla", "is substantially cooler", "during peak winter"],
        correct: 0,
        explanation: "Out-of-class comparison: The climate of Shimla must be compared to the climate of Delhi. Replace 'than Delhi' with 'than that of Delhi'."
      },
      {
        q: "Which relative pronoun must be used: 'This is the only candidate _____ has cleared both the CBT and the descriptive test.'",
        options: ["that", "who", "whom", "which"],
        correct: 0,
        explanation: "After limiting words like 'the only, the same, all, none, nothing', the relative pronoun 'that' is mandatory in standard examination grammar."
      },
      {
        q: "Correct inversion structure: 'Hardly _____ the inquiry when fresh audit discrepancies were detected.'",
        options: ["had the officer initiated", "the officer had initiated", "did the officer initiated", "has the officer initiate"],
        correct: 0,
        explanation: "When restrictive negative adverbs like 'Hardly, Scarcely' begin a sentence, partial inversion (Auxiliary + Subject + Main Verb) is mandatory: 'Hardly had the officer initiated...'"
      },
      {
        q: "Conditional sentence: 'If I _____ the Governor of the Reserve Bank, I would implement stricter cyber fraud firewalls.'",
        options: ["were", "was", "am", "had been"],
        correct: 0,
        explanation: "In hypothetical/imaginary conditionals (Type-2), the subjunctive 'were' is used for all subjects (including I, He, She)."
      }
    ]
  };

  // 3. APPLICATION RUNTIME STATE
  let activePackage = null;
  let candidateName = 'Candidate';
  let activeSections = [];
  let currentSectionIdx = 0;
  let activeQuestions = [];
  let userAnswers = {};
  let reviewStatus = new Set(); // Set of qIndices marked for review
  let visitedStatus = new Set(); // Set of qIndices visited
  let currentQIdx = 0;
  let examTimerInterval = null;
  let timeRemainingSec = 3600;
  let totalTimeSpentSec = 0;

  // Initialize Onboarding & Render Catalog
  document.addEventListener('DOMContentLoaded', () => {
    try {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      const savedName = localStorage.getItem('thc_candidate_name') || (sub && sub.name ? sub.name : '');
      if (savedName) {
        candidateName = savedName;
        updateCandidateNameInUI(savedName);
      } else {
        document.getElementById('quizIdentityModal').classList.remove('hidden');
      }
    } catch(e) {}

    renderTestCatalog('all', 'all');
  });

  function saveCandidateIdentity() {
    const input = document.getElementById('candidateNameInput');
    const name = input ? input.value.trim() : '';
    if (!name) {
      alert('Please enter your full candidate name to proceed.');
      return;
    }
    candidateName = name;
    localStorage.setItem('thc_candidate_name', name);
    updateCandidateNameInUI(name);
    document.getElementById('quizIdentityModal').classList.add('hidden');
  }

  function promptCandidateIdentityChange() {
    document.getElementById('candidateNameInput').value = candidateName !== 'Candidate' ? candidateName : '';
    document.getElementById('quizIdentityModal').classList.remove('hidden');
  }

  function updateCandidateNameInUI(name) {
    document.getElementById('displayCandidateName').innerText = name;
    document.getElementById('btnCandidateName').innerText = name.split(' ')[0];
    document.getElementById('instCandidateName').innerText = name;
    document.getElementById('cbtCandidateNameHeader').innerText = name;
    document.getElementById('cbtSideCandidateName').innerText = name;
    document.getElementById('scoreCandidateName').innerText = name;
  }

  // RENDER TEST CATALOG (Adda247 Card Layout)
  function renderTestCatalog(commFilter = 'all', typeFilter = 'all') {
    const grid = document.getElementById('testCardsGrid');
    if (!grid) return;
    grid.innerHTML = '';

    const filtered = TEST_PACKAGES.filter(pkg => {
      const commMatch = commFilter === 'all' || pkg.commission === commFilter;
      const typeMatch = typeFilter === 'all' || pkg.type === typeFilter;
      return commMatch && typeMatch;
    });

    document.getElementById('catalogCountDisplay').innerText = filtered.length;

    filtered.forEach(pkg => {
      const card = document.createElement('div');
      card.className = "bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between space-y-4";
      
      const secTags = pkg.sections.map(s => `<span class="bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-slate-300 text-[10px] px-2 py-0.5 rounded font-mono">${s.name.split(' ')[0]} (${s.qCount})</span>`).join(' ');

      card.innerHTML = `
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="${pkg.badgeColor} border text-[10px] font-mono font-bold px-2.5 py-0.5 rounded-full uppercase">
              ${pkg.badge}
            </span>
            <span class="text-[11px] font-mono text-emerald-600 dark:text-emerald-400 font-bold">100% Free Mock</span>
          </div>

          <h3 class="font-bold text-slate-900 dark:text-white text-base leading-snug">
            ${pkg.title}
          </h3>

          <div class="grid grid-cols-3 gap-2 text-center text-xs font-mono py-2 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-100 dark:border-night-border">
            <div>
              <span class="text-[10px] text-slate-400 block">QUESTIONS</span>
              <strong class="text-slate-800 dark:text-slate-200">${pkg.qCount} Qs</strong>
            </div>
            <div>
              <span class="text-[10px] text-slate-400 block">MAX MARKS</span>
              <strong class="text-slate-800 dark:text-slate-200">${pkg.marks} M</strong>
            </div>
            <div>
              <span class="text-[10px] text-slate-400 block">DURATION</span>
              <strong class="text-officer-green font-bold">${pkg.durationMin} Min</strong>
            </div>
          </div>

          <div class="space-y-1.5 pt-1">
            <div class="text-[10px] font-mono text-slate-400 uppercase">Sectional Breakdown:</div>
            <div class="flex flex-wrap gap-1.5">
              ${secTags}
            </div>
          </div>
        </div>

        <div class="pt-3 border-t border-slate-100 dark:border-night-border flex items-center justify-between">
          <div class="text-[11px] text-slate-500 font-mono">
            +${pkg.posMarks.toFixed(2)} / -${pkg.negMarks.toFixed(2)}
          </div>
          <button onclick="selectPackageAndOpenInstructions('${pkg.id}')" class="px-5 py-2.5 bg-officer-green hover:bg-emerald-600 text-white font-bold text-xs rounded-xl shadow transition font-mono flex items-center gap-1.5">
            <span>Start Free Mock</span>
            <span>&rarr;</span>
          </button>
        </div>
      `;
      grid.appendChild(card);
    });
  }

  
  // ========================================================================
  // DUAL-FILTERING CONTROLLER & MASTER VIEW SWITCHER
  // ========================================================================
  let currentCommissionFilter = 'all';
  let currentTypeFilter = 'all';

  function switchPortalSection(view) {
    const testSec = document.getElementById('testsCatalogSection');
    const resSec = document.getElementById('sovereignResourcesSection');
    const btnTests = document.getElementById('portalBtnTests');
    const btnRes = document.getElementById('portalBtnResources');

    if (view === 'resources') {
      if (testSec) testSec.classList.add('hidden');
      if (resSec) resSec.classList.remove('hidden');
      if (btnTests) {
        btnTests.classList.remove('bg-ashoka-800', 'text-white', 'shadow');
        btnTests.classList.add('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
      }
      if (btnRes) {
        btnRes.classList.remove('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
        btnRes.classList.add('bg-ashoka-800', 'text-white', 'shadow');
      }
    } else {
      if (resSec) resSec.classList.add('hidden');
      if (testSec) testSec.classList.remove('hidden');
      if (btnRes) {
        btnRes.classList.remove('bg-ashoka-800', 'text-white', 'shadow');
        btnRes.classList.add('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
      }
      if (btnTests) {
        btnTests.classList.remove('bg-white', 'dark:bg-night-900', 'text-slate-700', 'dark:text-slate-300');
        btnTests.classList.add('bg-ashoka-800', 'text-white', 'shadow');
      }
    }
  }

  function filterCatalogByCommission(cat) {
    currentCommissionFilter = cat;
    document.querySelectorAll('#examCategoryTabs .cat-tab').forEach(b => {
      b.classList.remove('bg-ashoka-800', 'text-white', 'font-bold');
      b.classList.add('hover:bg-slate-100', 'dark:hover:bg-night-800');
    });
    const activeBtn = document.querySelector(`#examCategoryTabs .cat-tab[data-cat="${cat}"]`);
    if (activeBtn) {
      activeBtn.classList.add('bg-ashoka-800', 'text-white', 'font-bold');
      activeBtn.classList.remove('hover:bg-slate-100', 'dark:hover:bg-night-800');
    }
    renderTestCatalog(currentCommissionFilter, currentTypeFilter);
    filterResourcesByCommission(cat);
  }

  function filterCatalogByType(type) {
    currentTypeFilter = type;
    document.querySelectorAll('#testTypePills .type-pill').forEach(b => {
      b.classList.remove('bg-slate-200', 'dark:bg-night-800', 'text-slate-900', 'dark:text-white', 'font-bold');
      b.classList.add('bg-white', 'dark:bg-night-900', 'text-slate-600', 'dark:text-slate-400');
    });
    const activeBtn = document.querySelector(`#testTypePills .type-pill[data-type="${type}"]`);
    if (activeBtn) {
      activeBtn.classList.add('bg-slate-200', 'dark:bg-night-800', 'text-slate-900', 'dark:text-white', 'font-bold');
      activeBtn.classList.remove('bg-white', 'dark:bg-night-900', 'text-slate-600', 'dark:text-slate-400');
    }
    renderTestCatalog(currentCommissionFilter, currentTypeFilter);
  }

  function filterResourcesByCommission(cat) {
    document.querySelectorAll('#resourceCategoryTabs .res-cat-tab').forEach(b => {
      b.classList.remove('bg-ashoka-800', 'text-white', 'font-bold');
      b.classList.add('hover:bg-slate-100', 'dark:hover:bg-night-800');
    });
    const activeBtn = document.querySelector(`#resourceCategoryTabs .res-cat-tab[data-rcat="${cat}"]`);
    if (activeBtn) {
      activeBtn.classList.add('bg-ashoka-800', 'text-white', 'font-bold');
      activeBtn.classList.remove('hover:bg-slate-100', 'dark:hover:bg-night-800');
    }

    const cards = document.querySelectorAll('.res-card');
    cards.forEach(card => {
      const commStr = card.getAttribute('data-comm') || '';
      if (cat === 'all' || commStr.includes(cat)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }


  function toggleCustomWizard() {
    const wiz = document.getElementById('customMockAnchor');
    if (wiz) wiz.classList.toggle('hidden');
  }

  // ========================================================================
  // STAGE 2: INSTRUCTIONS INITIALIZATION
  // ========================================================================
  function selectPackageAndOpenInstructions(pkgId) {
    const pkg = TEST_PACKAGES.find(p => p.id === pkgId) || TEST_PACKAGES[0];
    activePackage = pkg;

    // Populate Instructions Screen
    document.getElementById('instExamTitle').innerText = pkg.title;
    document.getElementById('declExamTitle').innerText = pkg.title;
    document.getElementById('instMetaQCount').innerText = pkg.qCount;
    document.getElementById('instMetaMaxMarks').innerText = pkg.marks;
    document.getElementById('instMetaDuration').innerText = `${pkg.durationMin} mins`;
    document.getElementById('instBodyDurationText').innerText = `${pkg.durationMin} minutes`;

    // Toggle Panes
    document.getElementById('tsCatalogPane').classList.add('hidden');
    document.getElementById('tsInstructionsPane').classList.remove('hidden');
    document.getElementById('tsDeclarationPane').classList.add('hidden');
    document.getElementById('tsConsolePane').classList.add('hidden');
    document.getElementById('tsScorecardPane').classList.add('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function returnToCatalog() {
    document.getElementById('tsInstructionsPane').classList.add('hidden');
    document.getElementById('tsDeclarationPane').classList.add('hidden');
    document.getElementById('tsConsolePane').classList.add('hidden');
    document.getElementById('tsScorecardPane').classList.add('hidden');
    document.getElementById('tsCatalogPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // ========================================================================
  // STAGE 3: SECTIONAL SCHEME & DECLARATION
  // ========================================================================
  function proceedToDeclaration() {
    if (!activePackage) activePackage = TEST_PACKAGES[0];

    // Populate Sectional Table
    const tbody = document.getElementById('declSectionalTableBody');
    tbody.innerHTML = '';

    activePackage.sections.forEach(s => {
      const tr = document.createElement('tr');
      tr.className = "hover:bg-slate-50 dark:hover:bg-night-800 transition";
      tr.innerHTML = `
        <td class="py-2.5 px-4 font-bold text-slate-800 dark:text-slate-200">${s.name}</td>
        <td class="py-2.5 px-4 text-center">${s.qCount}</td>
        <td class="py-2.5 px-4 text-center">${s.marks}</td>
        <td class="py-2.5 px-4 text-center text-rose-500">-${activePackage.negMarks.toFixed(2)}</td>
        <td class="py-2.5 px-4 text-center text-slate-500">${activePackage.durationMin} Mins</td>
      `;
      tbody.appendChild(tr);
    });

    // Reset Checkbox & Button
    document.getElementById('declUnderTakingCheckbox').checked = false;
    const btn = document.getElementById('btnReadyToBegin');
    btn.disabled = true;
    btn.classList.add('cursor-not-allowed', 'bg-slate-300', 'dark:bg-night-800');
    btn.classList.remove('bg-sky-600', 'hover:bg-sky-500');

    document.getElementById('tsInstructionsPane').classList.add('hidden');
    document.getElementById('tsDeclarationPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function returnToInstructions() {
    document.getElementById('tsDeclarationPane').classList.add('hidden');
    document.getElementById('tsInstructionsPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function toggleBeginButton() {
    const chk = document.getElementById('declUnderTakingCheckbox');
    const btn = document.getElementById('btnReadyToBegin');
    if (chk && chk.checked) {
      btn.disabled = false;
      btn.classList.remove('cursor-not-allowed', 'bg-slate-300', 'dark:bg-night-800');
      btn.classList.add('bg-sky-600', 'hover:bg-sky-500');
    } else {
      btn.disabled = true;
      btn.classList.add('cursor-not-allowed', 'bg-slate-300', 'dark:bg-night-800');
      btn.classList.remove('bg-sky-600', 'hover:bg-sky-500');
    }
  }

  // ========================================================================
  // STAGE 4: LAUNCH LIVE CBT CONSOLE
  // ========================================================================
  function launchLiveExam() {
    if (!activePackage) activePackage = TEST_PACKAGES[0];

    // Build Sectional Questions Pool
    activeSections = activePackage.sections;
    activeQuestions = [];

    activeSections.forEach((sec, sIdx) => {
      // Pick matching question bank pool or fallback
      let bankKey = sec.id.toLowerCase();
      if (QUESTION_BANK[bankKey]) {
        // Direct match found
      } else if (bankKey.includes('arch')) bankKey = 'ga_arch';
      else if (bankKey.includes('polity')) bankKey = 'ga_polity';
      else if (bankKey.includes('static')) bankKey = 'ga_static';
      else if (bankKey.includes('eco') || bankKey.includes('bank')) bankKey = 'ga_eco';
      else if (bankKey.includes('reason')) bankKey = 'reasoning';
      else if (bankKey.includes('quant') || bankKey.includes('math') || bankKey.includes('numer')) bankKey = 'quants';
      else if (bankKey.includes('eng')) bankKey = 'english';
      else if (bankKey.includes('ga') || bankKey.includes('general')) bankKey = 'ga';
      else bankKey = 'ga';

      const pool = QUESTION_BANK[bankKey] || QUESTION_BANK.ga;

      // Duplicate or pick pool up to sec.qCount (for high-yield mock testing)
      for (let i = 0; i < sec.qCount; i++) {
        const item = pool[i % pool.length];
        activeQuestions.push({
          qId: activeQuestions.length,
          secIdx: sIdx,
          secName: sec.name,
          secLocalNum: i + 1,
          q: item.q,
          options: item.options,
          correct: item.correct,
          explanation: item.explanation
        });
      }
    });

    // Reset Runtime Counters
    userAnswers = {};
    reviewStatus.clear();
    visitedStatus.clear();
    currentQIdx = 0;
    currentSectionIdx = 0;
    timeRemainingSec = activePackage.durationMin * 60;
    totalTimeSpentSec = 0;

    // Header Badges
    document.getElementById('cbtExamBadge').innerText = activePackage.badge;
    const rollNum = 'THC-2026-' + Math.floor(1000 + Math.random() * 9000);
    document.getElementById('cbtCandidateRoll').innerText = rollNum;
    document.getElementById('cbtSideRoll').innerText = rollNum;
    document.getElementById('cbtPosMarks').innerText = `+${activePackage.posMarks.toFixed(2)}`;
    document.getElementById('cbtNegMarks').innerText = `-${activePackage.negMarks.toFixed(2)}`;

    // Render Section Tabs
    renderCbtSectionTabs();

    // Show Exam Console
    document.getElementById('tsDeclarationPane').classList.add('hidden');
    document.getElementById('tsConsolePane').classList.remove('hidden');

    visitedStatus.add(0);
    renderCurrentCbtQuestion();
    startCbtTimer();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function renderCbtSectionTabs() {
    const tabsBar = document.getElementById('cbtSectionTabsBar');
    if (!tabsBar) return;
    tabsBar.innerHTML = '';

    activeSections.forEach((sec, idx) => {
      const btn = document.createElement('button');
      btn.onclick = () => switchCbtSection(idx);

      const isActive = idx === currentSectionIdx;
      btn.className = `px-3.5 py-1.5 rounded-lg text-xs font-mono font-bold transition shrink-0 flex items-center gap-2 ${
        isActive 
          ? 'bg-ashoka-800 text-white shadow-xs' 
          : 'bg-white dark:bg-night-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-night-border hover:bg-slate-50'
      }`;

      // Calculate answered in this section
      const secQs = activeQuestions.filter(q => q.secIdx === idx);
      const ansCount = secQs.filter(q => userAnswers.hasOwnProperty(q.qId)).length;

      btn.innerHTML = `
        <span>${sec.name}</span>
        <span class="text-[10px] ${isActive ? 'bg-amber-400 text-slate-950' : 'bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300'} px-1.5 py-0.2 rounded-full font-mono">${ansCount}/${sec.qCount}</span>
      `;
      tabsBar.appendChild(btn);
    });
  }

  function switchCbtSection(secIdx) {
    currentSectionIdx = secIdx;
    // Jump to first question of this section
    const targetQ = activeQuestions.find(q => q.secIdx === secIdx);
    if (targetQ) {
      currentQIdx = targetQ.qId;
      visitedStatus.add(currentQIdx);
      renderCbtSectionTabs();
      renderCurrentCbtQuestion();
    }
  }

  function startCbtTimer() {
    if (examTimerInterval) clearInterval(examTimerInterval);
    updateCbtTimerDisplay();

    examTimerInterval = setInterval(() => {
      timeRemainingSec--;
      totalTimeSpentSec++;
      updateCbtTimerDisplay();

      if (timeRemainingSec <= 0) {
        clearInterval(examTimerInterval);
        alert('Time is up! Submitting examination automatically.');
        finalSubmitExam();
      }
    }, 1000);
  }

  function updateCbtTimerDisplay() {
    const mins = Math.floor(timeRemainingSec / 60);
    const secs = timeRemainingSec % 60;
    const disp = document.getElementById('cbtTimerDisplay');
    if (disp) {
      disp.innerText = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
      if (timeRemainingSec <= 180) {
        disp.classList.add('text-rose-400', 'animate-pulse');
      } else {
        disp.classList.remove('text-rose-400', 'animate-pulse');
      }
    }
  }

  function renderCurrentCbtQuestion() {
    const q = activeQuestions[currentQIdx];
    currentSectionIdx = q.secIdx;

    document.getElementById('cbtQNumHeader').innerText = `Question No. ${q.secLocalNum} of ${activeSections[q.secIdx].qCount}`;
    document.getElementById('cbtSectionBadge').innerText = `Section: ${q.secName}`;
    document.getElementById('cbtPaletteSectionLabel').innerText = q.secName;
    document.getElementById('cbtQuestionText').innerText = q.q;

    // Render Options
    const optCont = document.getElementById('cbtOptionsContainer');
    optCont.innerHTML = '';
    const letters = ['A', 'B', 'C', 'D'];

    q.options.forEach((optText, optIdx) => {
      const isSelected = userAnswers[currentQIdx] === optIdx;
      const optDiv = document.createElement('label');
      optDiv.className = `flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition ${
        isSelected 
          ? 'border-ashoka-800 bg-ashoka-50/70 dark:bg-night-800 dark:border-amber-400 ring-1 ring-ashoka-800' 
          : 'border-slate-200 dark:border-night-border hover:bg-slate-50 dark:hover:bg-night-800'
      }`;

      optDiv.innerHTML = `
        <input type="radio" name="cbtOption" value="${optIdx}" ${isSelected ? 'checked' : ''} onchange="selectCbtOption(${optIdx})" class="accent-ashoka-800 dark:accent-amber-400 w-4 h-4">
        <span class="font-bold font-mono text-xs w-6 h-6 rounded-full bg-slate-100 dark:bg-night-700 flex items-center justify-center text-slate-700 dark:text-slate-200 shrink-0">${letters[optIdx]}</span>
        <span class="text-xs sm:text-sm text-slate-800 dark:text-slate-200 leading-relaxed font-medium">${optText}</span>
      `;
      optCont.appendChild(optDiv);
    });

    renderCbtSectionTabs();
    renderCbtPalette();
  }

  function selectCbtOption(optIdx) {
    userAnswers[currentQIdx] = optIdx;
    renderCbtPalette();
    renderCbtSectionTabs();
  }

  function saveAndNextCbt() {
    if (currentQIdx < activeQuestions.length - 1) {
      currentQIdx++;
      visitedStatus.add(currentQIdx);
      renderCurrentCbtQuestion();
    } else {
      openTestSummaryModal();
    }
  }

  function prevCbtQuestion() {
    if (currentQIdx > 0) {
      currentQIdx--;
      visitedStatus.add(currentQIdx);
      renderCurrentCbtQuestion();
    }
  }

  function clearCbtResponse() {
    delete userAnswers[currentQIdx];
    reviewStatus.delete(currentQIdx);
    renderCurrentCbtQuestion();
  }

  function markCbtForReview() {
    reviewStatus.add(currentQIdx);
    if (currentQIdx < activeQuestions.length - 1) {
      currentQIdx++;
      visitedStatus.add(currentQIdx);
      renderCurrentCbtQuestion();
    } else {
      renderCbtPalette();
      renderCbtSectionTabs();
    }
  }

  function jumpToCbtQuestion(qIdx) {
    currentQIdx = qIdx;
    visitedStatus.add(qIdx);
    renderCurrentCbtQuestion();
  }

  // RENDER QUESTION PALETTE (Active Section Only)
  function renderCbtPalette() {
    const grid = document.getElementById('cbtPaletteGrid');
    if (!grid) return;
    grid.innerHTML = '';

    const secQuestions = activeQuestions.filter(q => q.secIdx === currentSectionIdx);

    let countAns = 0;
    let countNotAns = 0;
    let countNotVis = 0;
    let countRev = 0;
    let countAnsRev = 0;

    secQuestions.forEach(q => {
      const idx = q.qId;
      const isAns = userAnswers.hasOwnProperty(idx);
      const isRev = reviewStatus.has(idx);
      const isVis = visitedStatus.has(idx);
      const isCurr = idx === currentQIdx;

      const btn = document.createElement('button');
      btn.onclick = () => jumpToCbtQuestion(idx);
      btn.innerText = q.secLocalNum;

      let btnClass = "w-8 h-8 rounded-lg font-mono font-bold text-xs flex items-center justify-center transition relative ";

      if (isAns && isRev) {
        countAnsRev++;
        btnClass += "bg-purple-600 text-white";
        btn.innerHTML = `${q.secLocalNum}<span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400"></span>`;
      } else if (isAns) {
        countAns++;
        btnClass += "bg-emerald-600 text-white shadow-xs";
      } else if (isRev) {
        countRev++;
        btnClass += "bg-amber-500 text-white shadow-xs";
      } else if (isVis) {
        countNotAns++;
        btnClass += "bg-rose-500 text-white shadow-xs";
      } else {
        countNotVis++;
        btnClass += "bg-slate-200 dark:bg-night-700 text-slate-700 dark:text-slate-300";
      }

      if (isCurr) {
        btnClass += " ring-2 ring-amber-400 ring-offset-1";
      }

      btn.className = btnClass;
      grid.appendChild(btn);
    });

    // Update Side Counters
    document.getElementById('legCountAnswered').innerText = countAns;
    document.getElementById('legCountNotAnswered').innerText = countNotAns;
    document.getElementById('legCountNotVisited').innerText = countNotVis;
    document.getElementById('legCountReview').innerText = countRev;
  }

  // ========================================================================
  // STAGE 5: TEST SUMMARY MODAL (Screenshot 5 top-right)
  // ========================================================================
  function openTestSummaryModal() {
    const modal = document.getElementById('tsSummaryModal');
    if (!modal) return;

    const tbody = document.getElementById('summaryModalTableBody');
    tbody.innerHTML = '';

    let totQ = 0, totAns = 0, totNotAns = 0, totRev = 0, totAnsRev = 0, totNotVis = 0;

    activeSections.forEach((sec, sIdx) => {
      const secQs = activeQuestions.filter(q => q.secIdx === sIdx);
      let sAns = 0, sNotAns = 0, sRev = 0, sAnsRev = 0, sNotVis = 0;

      secQs.forEach(q => {
        const isAns = userAnswers.hasOwnProperty(q.qId);
        const isRev = reviewStatus.has(q.qId);
        const isVis = visitedStatus.has(q.qId);

        if (isAns && isRev) sAnsRev++;
        else if (isAns) sAns++;
        else if (isRev) sRev++;
        else if (isVis) sNotAns++;
        else sNotVis++;
      });

      totQ += sec.qCount;
      totAns += sAns;
      totNotAns += sNotAns;
      totRev += sRev;
      totAnsRev += sAnsRev;
      totNotVis += sNotVis;

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="py-2.5 px-3 font-semibold text-slate-800 dark:text-slate-200">${sec.name}</td>
        <td class="py-2.5 px-2 text-center">${sec.qCount}</td>
        <td class="py-2.5 px-2 text-center text-emerald-600 font-bold">${sAns}</td>
        <td class="py-2.5 px-2 text-center text-rose-500 font-bold">${sNotAns}</td>
        <td class="py-2.5 px-2 text-center text-amber-500 font-bold">${sRev}</td>
        <td class="py-2.5 px-2 text-center text-purple-600 font-bold">${sAnsRev}</td>
        <td class="py-2.5 px-2 text-center text-slate-400 font-bold">${sNotVis}</td>
      `;
      tbody.appendChild(tr);
    });

    // Total Row
    const totalTr = document.createElement('tr');
    totalTr.className = "bg-slate-50 dark:bg-night-800 font-bold border-t-2 border-slate-200 dark:border-night-border";
    totalTr.innerHTML = `
      <td class="py-2.5 px-3">TOTAL</td>
      <td class="py-2.5 px-2 text-center">${totQ}</td>
      <td class="py-2.5 px-2 text-center text-emerald-600">${totAns}</td>
      <td class="py-2.5 px-2 text-center text-rose-500">${totNotAns}</td>
      <td class="py-2.5 px-2 text-center text-amber-500">${totRev}</td>
      <td class="py-2.5 px-2 text-center text-purple-600">${totAnsRev}</td>
      <td class="py-2.5 px-2 text-center text-slate-400">${totNotVis}</td>
    `;
    tbody.appendChild(totalTr);

    modal.classList.remove('hidden');
  }

  function closeTestSummaryModal() {
    document.getElementById('tsSummaryModal').classList.add('hidden');
  }

  // ========================================================================
  // STAGE 6: FINAL SUBMIT & RESULT ANALYTICS (Screenshot 5 middle-left)
  // ========================================================================
  function finalSubmitExam() {
    closeTestSummaryModal();
    if (examTimerInterval) clearInterval(examTimerInterval);

    let totalCorrect = 0;
    let totalWrong = 0;

    // Sectional Stats
    const secStats = activeSections.map((sec, sIdx) => ({
      name: sec.name,
      total: sec.qCount,
      correct: 0,
      wrong: 0,
      unattempted: 0,
      marks: 0
    }));

    activeQuestions.forEach((q, idx) => {
      const sStat = secStats[q.secIdx];
      if (userAnswers.hasOwnProperty(idx)) {
        if (userAnswers[idx] === q.correct) {
          totalCorrect++;
          sStat.correct++;
        } else {
          totalWrong++;
          sStat.wrong++;
        }
      } else {
        sStat.unattempted++;
      }
    });

    // Calculate Marks
    secStats.forEach(s => {
      s.marks = (s.correct * activePackage.posMarks) - (s.wrong * activePackage.negMarks);
    });

    const netScore = (totalCorrect * activePackage.posMarks) - (totalWrong * activePackage.negMarks);
    const attempted = totalCorrect + totalWrong;
    const accuracy = attempted > 0 ? Math.round((totalCorrect / attempted) * 100) : 0;
    const timeSpentMin = Math.ceil(totalTimeSpentSec / 60);

    // Realistic Percentile & Rank simulation
    const percentile = Math.min(99.9, Math.max(45.0, (netScore / activePackage.marks) * 100 + 12.5)).toFixed(1);
    const simulatedRank = Math.max(1, Math.round((100 - percentile) * 85 + Math.random() * 15));

    // Populate Scorecard Hero
    document.getElementById('scoreFinalMarks').innerText = `${netScore.toFixed(2)} / ${activePackage.marks}`;
    document.getElementById('scoreRank').innerText = `Rank ${simulatedRank}`;
    document.getElementById('scorePercentile').innerText = `${percentile}%`;
    document.getElementById('scoreAccuracy').innerText = `${accuracy}%`;
    document.getElementById('scoreCounts').innerText = `${totalCorrect} / ${totalWrong}`;
    document.getElementById('scoreTimeTaken').innerText = `${timeSpentMin}m`;
    document.getElementById('scoreExamSubhead').innerText = `${activePackage.title} • Completed on ${new Date().toLocaleDateString('en-GB')}`;

    // Render Section-Wise Cards
    const secContainer = document.getElementById('scorecardSectionCards');
    secContainer.innerHTML = '';
    secStats.forEach(s => {
      const secAcc = (s.correct + s.wrong) > 0 ? Math.round((s.correct / (s.correct + s.wrong)) * 100) : 0;
      const card = document.createElement('div');
      card.className = "p-4 bg-slate-50 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border space-y-2";
      card.innerHTML = `
        <div class="font-bold text-slate-900 dark:text-white text-xs truncate">${s.name}</div>
        <div class="flex items-center justify-between text-xs font-mono">
          <span class="text-slate-500">Net Score:</span>
          <strong class="text-officer-green dark:text-emerald-400 font-bold">${s.marks.toFixed(2)}</strong>
        </div>
        <div class="flex items-center justify-between text-xs font-mono">
          <span class="text-slate-500">Correct / Wrong:</span>
          <span><strong class="text-emerald-600">${s.correct}</strong> / <strong class="text-rose-500">${s.wrong}</strong></span>
        </div>
        <div class="flex items-center justify-between text-xs font-mono">
          <span class="text-slate-500">Accuracy:</span>
          <strong>${secAcc}%</strong>
        </div>
      `;
      secContainer.appendChild(card);
    });

    // Render Detailed Solutions
    renderDetailedSolutionsList('all');

    // Toggle to Scorecard
    document.getElementById('tsConsolePane').classList.add('hidden');
    document.getElementById('tsScorecardPane').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function renderDetailedSolutionsList(filterMode = 'all') {
    const list = document.getElementById('cbtSolutionsList');
    if (!list) return;
    list.innerHTML = '';

    const letters = ['A', 'B', 'C', 'D'];

    activeQuestions.forEach((q, idx) => {
      const userAns = userAnswers[idx];
      const isAttempted = userAnswers.hasOwnProperty(idx);
      const isCorrect = userAns === q.correct;

      if (filterMode === 'correct' && (!isAttempted || !isCorrect)) return;
      if (filterMode === 'wrong' && (!isAttempted || isCorrect)) return;
      if (filterMode === 'unattempted' && isAttempted) return;

      const card = document.createElement('div');
      card.className = `p-4 rounded-xl border ${
        !isAttempted 
          ? 'border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-800' 
          : isCorrect 
            ? 'border-emerald-300 dark:border-emerald-800 bg-emerald-50/40 dark:bg-emerald-950/20' 
            : 'border-rose-300 dark:border-rose-800 bg-rose-50/40 dark:bg-rose-950/20'
      } space-y-2.5`;

      card.innerHTML = `
        <div class="flex items-center justify-between font-mono text-[11px] pb-1.5 border-b border-slate-200 dark:border-night-border">
          <span class="font-bold text-slate-800 dark:text-slate-200">${q.secName} • Q.${q.secLocalNum}</span>
          <span class="px-2 py-0.5 rounded font-bold uppercase ${
            !isAttempted 
              ? 'bg-slate-200 text-slate-700 dark:bg-night-700 dark:text-slate-300' 
              : isCorrect 
                ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200' 
                : 'bg-rose-100 text-rose-800 dark:bg-rose-900 dark:text-rose-200'
          }">
            ${!isAttempted ? 'UNATTEMPTED' : isCorrect ? 'CORRECT (+ ' + activePackage.posMarks.toFixed(2) + ')' : 'INCORRECT (- ' + activePackage.negMarks.toFixed(2) + ')'}
          </span>
        </div>
        <p class="text-xs font-semibold text-slate-900 dark:text-white leading-relaxed whitespace-pre-line">${q.q}</p>
        <div class="space-y-1 font-mono text-[11px]">
          <div>Your Answer: <strong class="${!isAttempted ? 'text-slate-400' : isCorrect ? 'text-emerald-600' : 'text-rose-500'}">${isAttempted ? letters[userAns] + ') ' + q.options[userAns] : 'None'}</strong></div>
          <div class="text-emerald-600 dark:text-emerald-400 font-bold">Official Answer: ${letters[q.correct]}) ${q.options[q.correct]}</div>
        </div>
        <div class="bg-white dark:bg-night-900 p-2.5 rounded-lg border border-slate-200 dark:border-night-border text-[11px] text-slate-700 dark:text-slate-300 leading-relaxed">
          <strong>Verified Explanation & Citation:</strong> ${q.explanation}
        </div>
      `;
      list.appendChild(card);
    });
  }

  function filterSolutions(mode) {
    document.querySelectorAll('#solFilterPills .sol-pill').forEach(b => {
      b.classList.remove('bg-ashoka-800', 'text-white', 'font-bold');
      b.classList.add('bg-slate-100', 'dark:bg-night-800', 'hover:bg-slate-200');
    });
    const activeBtn = document.querySelector(`#solFilterPills .sol-pill[data-sol="${mode}"]`);
    if (activeBtn) {
      activeBtn.classList.add('bg-ashoka-800', 'text-white', 'font-bold');
      activeBtn.classList.remove('bg-slate-100', 'dark:bg-night-800');
    }
    renderDetailedSolutionsList(mode);
  }

  // ========================================================================
  // CUSTOM WIZARD COMMISSION / SUB-EXAM LOGIC
  // ========================================================================
  const SUB_EXAMS = {
    ssc: [
      { id: 'cgl', name: 'SSC CGL' },
      { id: 'chsl', name: 'SSC CHSL' },
      { id: 'cpo', name: 'SSC CPO' },
      { id: 'mts', name: 'SSC MTS' }
    ],
    banking: [
      { id: 'sbipo', name: 'SBI PO' },
      { id: 'ibpspo', name: 'IBPS PO' },
      { id: 'clerk', name: 'IBPS Clerk' }
    ],
    railways: [
      { id: 'ntpc', name: 'RRB NTPC' },
      { id: 'groupd', name: 'RRB Group D' },
      { id: 'alp', name: 'RRB ALP' }
    ],
    upsc: [
      { id: 'cse', name: 'UPSC CSE' },
      { id: 'cds', name: 'UPSC CDS' },
      { id: 'nda', name: 'UPSC NDA' }
    ]
  };

  let customConfig = { commission: 'ssc', subExam: 'cgl', scale: 'official' };

  function setCommission(comm) {
    customConfig.commission = comm;
    document.querySelectorAll('#commissionGrid .commission-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const active = document.querySelector(`#commissionGrid .commission-card[data-commission="${comm}"]`);
    if (active) {
      active.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      active.classList.remove('border-slate-200', 'dark:border-night-border');
    }
    renderSubExams(comm);
  }

  function renderSubExams(comm) {
    const grid = document.getElementById('examSubGrid');
    if (!grid) return;
    grid.innerHTML = '';
    const list = SUB_EXAMS[comm] || SUB_EXAMS.ssc;
    customConfig.subExam = list[0].id;

    list.forEach((ex, idx) => {
      const card = document.createElement('div');
      card.className = `p-2.5 rounded-xl border cursor-pointer font-bold transition text-center ${
        idx === 0 ? 'border-2 border-ashoka-800 bg-slate-50 dark:bg-night-800' : 'border-slate-200 dark:border-night-border'
      }`;
      card.innerText = ex.name;
      card.onclick = () => {
        customConfig.subExam = ex.id;
        document.querySelectorAll('#examSubGrid div').forEach(d => d.className = "p-2.5 rounded-xl border cursor-pointer font-bold transition text-center border-slate-200 dark:border-night-border");
        card.className = "p-2.5 rounded-xl border cursor-pointer font-bold transition text-center border-2 border-ashoka-800 bg-slate-50 dark:bg-night-800";
      };
      grid.appendChild(card);
    });
  }

  function setDurationFormat(scale) {
    customConfig.scale = scale;
    document.querySelectorAll('#durationGrid .duration-card').forEach(c => {
      c.classList.remove('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      c.classList.add('border-slate-200', 'dark:border-night-border');
    });
    const active = document.querySelector(`#durationGrid .duration-card[data-scale="${scale}"]`);
    if (active) {
      active.classList.add('active', 'border-2', 'border-ashoka-800', 'dark:border-amber-400', 'bg-slate-50', 'dark:bg-night-800');
      active.classList.remove('border-slate-200', 'dark:border-night-border');
    }
  }

  function launchConfiguredCustomTest() {
    // Match package or create custom package
    const matched = TEST_PACKAGES.find(p => p.commission === customConfig.commission) || TEST_PACKAGES[0];
    const customPkg = JSON.parse(JSON.stringify(matched));
    customPkg.title = `${customConfig.subExam.toUpperCase()} Custom Mock Test (${customConfig.scale.toUpperCase()})`;
    if (customConfig.scale === 'sectional') {
      customPkg.durationMin = 20;
      customPkg.qCount = 25;
    } else if (customConfig.scale === 'express') {
      customPkg.durationMin = 10;
      customPkg.qCount = 10;
    }
    activePackage = customPkg;
    selectPackageAndOpenInstructions(customPkg.id);
  }
</script>

<?php get_footer(); ?>
