"""
Script to update theme/thehinduclub/index.php with #deck-stream-all and refine stream decks.
"""

import os
import sys

sys.stdout.reconfigure(encoding='utf-8')

index_file = os.path.join("theme", "thehinduclub", "index.php")
with open(index_file, "r", encoding="utf-8") as f:
    content = f.read()

deck_all_html = """      <!-- ====================================================================
           STREAM 0: ALL STREAMS MASTER GATEWAY (DEFAULT UNIFIED STUDY DESK)
           ==================================================================== -->
      <div id="deck-stream-all" class="stream-panel animate-streamFadeIn space-y-6">
        
        <!-- UNIFIED NATIONAL EDITORIAL HERO CARD -->
        <?php
        $editorial_query = new WP_Query(array(
            'posts_per_page' => 1,
            'category_name'  => 'the-hindu-analysis,the-hindu-editorial-analysis,editorial-analysis,daily-current-affairs,current-affairs,upsc-daily-dose,for-upsc-ias-preparation',
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'post__not_in'   => array(42)
        ));

        if (!$editorial_query->have_posts()) {
            $editorial_query = new WP_Query(array(
                'posts_per_page' => 1,
                'post_status'    => 'publish',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post__not_in'   => array(42)
            ));
        }

        if ($editorial_query->have_posts()) :
            while ($editorial_query->have_posts()) : $editorial_query->the_post(); ?>
              <article class="card-hero-editorial">
                <!-- Meta Header -->
                <div class="hero-meta-bar">
                  <div class="flex items-center gap-2">
                    <span class="pill-syllabus gs2">
                      🌟 ALL STREAMS DAILY EDITORIAL
                    </span>
                    <span class="text-xs font-mono text-slate-500 dark:text-slate-400">🗓️ <?php echo get_the_date('d M Y'); ?></span>
                    <span class="hidden sm:inline text-xs font-mono text-slate-400">•</span>
                    <span class="hidden sm:inline text-xs font-mono text-slate-500 dark:text-slate-400">⏱️ Multi-Exam Briefing</span>
                  </div>

                  <div class="flex items-center gap-2">
                    <button onclick="adjustFontSize(-1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Decrease font size">A-</button>
                    <button onclick="adjustFontSize(1)" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border text-xs font-mono font-bold" title="Increase font size">A+</button>
                    <button onclick="toggleAudioBriefing()" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 px-2.5 py-1 rounded text-xs font-bold border border-slate-200 dark:border-night-border">
                      <span id="audioWaveAll" class="flex items-end gap-0.5 h-3">
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-1"></span>
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-2"></span>
                        <span class="w-0.5 bg-amber-500 rounded-full animate-wave-3"></span>
                      </span>
                      <span>Audio</span>
                    </button>
                  </div>
                </div>

                <!-- Main Broadsheet Headline -->
                <h1 class="hero-title">
                  <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                  </a>
                </h1>

                <!-- Syllabus Mapping Tags -->
                <div class="hero-syllabus-pills">
                  <span class="pill-syllabus gs2">🏛️ UPSC GS-II &amp; III</span>
                  <span class="pill-syllabus bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300">⚡ SSC CGL Tier-2 GK</span>
                  <span class="pill-syllabus bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-300">🏦 Banking &amp; Financial Awareness</span>
                  <span class="pill-syllabus bg-amber-100 dark:bg-amber-950 text-amber-800 dark:text-amber-300">🚆 Railways RRB NTPC</span>
                </div>

                <!-- Broadsheet Excerpt -->
                <div class="hero-summary-box text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-sans">
                  <?php the_excerpt(); ?>
                </div>

                <!-- Action CTAs -->
                <div class="hero-actions-bar">
                  <a href="<?php the_permalink(); ?>" class="btn-primary-action btn-blue inline-flex items-center justify-center gap-2 max-w-xs">
                    <span>Read Complete Editorial Breakdown</span>
                    <span>→</span>
                  </a>
                  <div class="flex items-center gap-3 text-xs">
                    <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="text-amber-600 dark:text-amber-400 font-bold hover:underline">
                      🎯 Attempt 88 CBT Mocks
                    </a>
                    <span class="text-slate-400">•</span>
                    <a href="<?php echo esc_url(home_url('/quiz/?view=resources')); ?>" class="text-sky-600 dark:text-sky-400 font-bold hover:underline">
                      📚 Sovereign Resource Centre
                    </a>
                  </div>
                </div>
              </article>
            <?php endwhile;
            wp_reset_postdata();
        endif; ?>

        <!-- TRI-STREAM INTERACTIVE SPOTLIGHT GATEWAYS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          
          <!-- UPSC Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-kesar-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-kesar-200 dark:border-amber-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">🏛️</span>
                <span class="text-[10px] font-mono font-bold text-kesar-700 dark:text-amber-400 uppercase bg-kesar-100 dark:bg-kesar-950 px-2 py-0.5 rounded">215 Days to Prelims</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">UPSC &amp; State PSC Desk</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                Daily GS Papers I–IV synthesis, bare act citations, climate jurisprudence under Art 21, and Gazetted Officer verdicts.
              </p>
            </div>
            <button onclick="switchExamMode('upsc')" class="w-full py-2.5 px-3 bg-ashoka-900 hover:bg-ashoka-800 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to UPSC Desk</span>
              <span>→</span>
            </button>
          </div>

          <!-- SSC Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-emerald-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-emerald-200 dark:border-emerald-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">⚡</span>
                <span class="text-[10px] font-mono font-bold text-emerald-700 dark:text-emerald-400 uppercase bg-emerald-100 dark:bg-emerald-950 px-2 py-0.5 rounded">Tier-2: 58 Days</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">SSC &amp; Railways Hub</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                Indian Architecture &amp; Temple Orders (Vesara, Nagara, Hoysala), Art 243 Local Governance, and 100 Golden Grammar Rules.
              </p>
            </div>
            <button onclick="switchExamMode('ssc')" class="w-full py-2.5 px-3 bg-officer-green hover:bg-emerald-600 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to SSC Desk</span>
              <span>→</span>
            </button>
          </div>

          <!-- Banking Gateway Card -->
          <div class="p-5 rounded-2xl bg-gradient-to-b from-indigo-50/60 to-white dark:from-night-800 dark:to-night-900 border-2 border-indigo-200 dark:border-indigo-700/40 shadow-xs flex flex-col justify-between space-y-4">
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <span class="text-xl">🏦</span>
                <span class="text-[10px] font-mono font-bold text-indigo-700 dark:text-indigo-400 uppercase bg-indigo-100 dark:bg-indigo-950 px-2 py-0.5 rounded">SBI PO Active</span>
              </div>
              <h3 class="font-bold text-slate-900 dark:text-white text-base">Banking &amp; Insurance Desk</h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                RBI Monetary Corridor (Repo, Uncollateralized SDF, MSF), Priority Sector Lending 40% targets, and Descriptive Letter/Essay rubrics.
              </p>
            </div>
            <button onclick="switchExamMode('banking')" class="w-full py-2.5 px-3 bg-indigo-800 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold font-mono transition flex items-center justify-center gap-1.5 shadow-xs">
              <span>Switch to Banking Desk</span>
              <span>→</span>
            </button>
          </div>

        </div>

        <!-- SOVEREIGN COMPENDIUMS QUICK DOWNLOADS BAR -->
        <div class="p-4 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-xs space-y-3">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-2">
            <div class="flex items-center gap-2">
              <span class="text-lg">📥</span>
              <h4 class="font-bold text-xs sm:text-sm text-slate-900 dark:text-white font-cinzel">
                Official Sovereign Compendiums (Rewritten &amp; Verified)
              </h4>
            </div>
            <span class="text-[10px] font-mono text-emerald-600 font-bold uppercase">100% Free Downloads</span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 text-[11px] font-mono">
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_UPSC_Prelims_Mains_Editorial_Compendium_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-kesar-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🏛️ UPSC GS-1-4</strong>
              <span class="text-[9px] text-slate-500">Mains &amp; Prelims PDF</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_SSC_General_Studies_Master_Vault_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-emerald-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">⚡ SSC GS Vault</strong>
              <span class="text-[9px] text-slate-500">Architecture &amp; Art</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Advance_Maths_Formula_Vault_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-blue-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">📐 Advance Maths</strong>
              <span class="text-[9px] text-slate-500">Algebra &amp; Geometry</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Banking_Financial_Awareness_Mains_Descriptive_Dossier_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-indigo-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🏦 Banking Dossier</strong>
              <span class="text-[9px] text-slate-500">RBI &amp; PSL Targets</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Railway_General_Science_Master_Dossier_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-amber-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">🚆 Railway Science</strong>
              <span class="text-[9px] text-slate-500">Physics, Chem &amp; Bio</span>
            </a>
            <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_100_Golden_Rules_English_Grammar_Mastery_2026.pdf'); ?>" download class="p-2.5 rounded-xl border border-slate-200 dark:border-night-border hover:border-rose-400 bg-slate-50 dark:bg-night-800 transition flex flex-col justify-between space-y-1">
              <strong class="text-slate-900 dark:text-white">📖 100 Grammar Rules</strong>
              <span class="text-[9px] text-slate-500">Error Detection PDF</span>
            </a>
          </div>
        </div>

      </div>
"""

# Replace in index.php: make #deck-stream-upsc hidden by default and insert #deck-stream-all before it
target_str = '<!-- STREAM 1: UPSC & STATE PSC (DEFAULT STUDY DECK) -->\n      <div id="deck-stream-upsc" class="stream-panel animate-streamFadeIn space-y-6">'
replacement_str = deck_all_html + '\n      <!-- STREAM 1: UPSC & STATE PSC DEDICATED STUDY DECK -->\n      <div id="deck-stream-upsc" class="stream-panel hidden animate-streamFadeIn space-y-6">'

if target_str in content:
    content = content.replace(target_str, replacement_str)
    with open(index_file, "w", encoding="utf-8") as f:
        f.write(content)
    print("Successfully updated theme/thehinduclub/index.php with #deck-stream-all!")
else:
    print("Target string not found in index.php!")
