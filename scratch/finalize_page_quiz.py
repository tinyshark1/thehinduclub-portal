"""
Finalize theme/thehinduclub/page-quiz.php with:
1. 88 Packages
2. Master Portal Switcher (Live CBT Mocks vs Sovereign Resource Centre)
3. Sovereign Resource Centre HTML & JS
4. Dual Filtering Logic
5. Rich Question Bank additions
"""

import os
import sys
import json
import re

sys.stdout.reconfigure(encoding='utf-8')

target_file = os.path.join("theme", "thehinduclub", "page-quiz.php")
with open("scratch/page_quiz_pkg_replaced.php", "r", encoding="utf-8") as f:
    content = f.read()

# 1. ADD MASTER PORTAL VIEW SWITCHER & SOVEREIGN RESOURCE CENTRE HTML
portal_switcher_and_resource_html = """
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
"""

# Replace the beginning of STAGE 1 catalog pane to wrap in testsCatalogSection and add switcher
marker = '<!-- Exam Category Navigation Tabs -->'
if marker in content:
    content = content.replace(marker, portal_switcher_and_resource_html + '\n    ' + marker)
    # And close testsCatalogSection before PARTNER BANNER
    partner_marker = '<!-- PARTNER BANNER: Testbook Pass Pro -->'
    content = content.replace(partner_marker, '</div>\n\n    ' + partner_marker)

# 2. UPDATE FILTER JAVASCRIPT LOGIC
js_filter_replacement = """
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
"""

old_filter_pattern = re.compile(r'function filterCatalogByCommission\(cat\)\s*\{.*?function toggleCustomWizard', re.DOTALL)
content = old_filter_pattern.sub(js_filter_replacement + '\n\n  function toggleCustomWizard', content, count=1)

# 3. ADD QUESTION BANK POOLS: ga_sci, ga_env, ga_ca
qb_additions = """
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
"""

# Insert into QUESTION_BANK
qb_marker = 'ga_arch: ['
if qb_marker in content:
    content = content.replace(qb_marker, qb_additions + '\n    ' + qb_marker)

# Write updated page-quiz.php
with open(target_file, "w", encoding="utf-8") as f:
    f.write(content)

print(f"Successfully finalized {target_file}")
