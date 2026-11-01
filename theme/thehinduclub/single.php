<?php
/**
 * The Hindu Club Single Post Template
 *
 * @package TheHinduClub
 * @version 2.4.0
 */

get_header(); ?>

<div id="progressBar" class="fixed top-0 left-0 h-1 bg-officer-green dark:bg-amber-400 z-50 transition-all duration-75" style="width: 0%;"></div>

<main class="max-w-6xl w-full mx-auto px-2.5 sm:px-4 py-6 sm:py-8 flex-1 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-start">
  
  <article class="lg:col-span-8 min-w-0 space-y-6">
    <?php
    if (have_posts()) :
        while (have_posts()) : the_post(); ?>
          <!-- EXECUTIVE PDF COVER PAGE (PRINT-ONLY: APPEARS ON PAGE 1 OF PDF DOWNLOADS) -->
          <div class="print-only print-cover-page" style="page-break-after: always; break-after: page; min-height: 92vh; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 24px;">
            <!-- Brand Masthead -->
            <div style="border-bottom: 3px solid #0A192F; padding-bottom: 14px; margin-bottom: 18px;">
              <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                  <div class="brand-title" style="font-family: 'Cinzel', Georgia, serif; font-size: 24pt; font-weight: 800; color: #0A192F; margin: 0; line-height: 1;">theHINDU.club</div>
                  <p style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #046A38; font-weight: bold; margin: 4px 0 0 0; text-transform: uppercase; letter-spacing: 0.08em;">
                    Read Smart. Rank Higher. • Sovereign Civil Services Study Platform
                  </p>
                </div>
                <div style="text-align: right; font-family: 'JetBrains Mono', monospace; font-size: 8.5pt; color: #64748b;">
                  <div>Published: <?php echo esc_html(thc_get_post_display_date(get_the_ID(), 'd M Y')); ?></div>
                  <div>UPSC CSE • SSC CGL • BANKING • STATE PSC</div>
                </div>
              </div>
            </div>

            <!-- About The Hindu Club Introduction -->
            <div style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-left: 5px solid #046A38; border-radius: 8px; padding: 12px 14px; margin-bottom: 16px;">
              <h2 style="font-family: 'Cinzel', serif; font-size: 11pt; font-weight: bold; color: #0A192F; margin: 0 0 4px 0;">
                About The Hindu Club
              </h2>
              <p style="font-size: 8.5pt; line-height: 1.45; color: #334155; margin: 0;">
                The Hindu Club (<strong><a href="<?php echo esc_url(home_url('/')); ?>" style="color: #046A38; text-decoration: underline;">thehindu.club</a></strong>) is an independent, non-commercial educational repository engineered for serious competitive examination aspirants. We synthesize daily national broadsheet journalism into structured GS Papers I–IV editorial breakdowns, 5-minute factual current affairs dispatches, and Gazetted Officer administrative answer blueprints. All tools and mock platforms are 100% free, run offline on client-side canvas, and guarantee zero user data tracking.
              </p>
            </div>

            <!-- The 8 Digital Aspirant Platforms Showcase (With One-Click Clickable Links) -->
            <div style="margin-bottom: 16px;">
              <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1.5px solid #e2e8f0; padding-bottom: 4px; margin-bottom: 8px;">
                <h3 style="font-family: 'Cinzel', serif; font-size: 10pt; font-weight: bold; color: #0A192F; margin: 0; text-transform: uppercase;">
                  🚀 TheHindu Suite — 8 Free Aspirant Digital Utilities (Tap to Launch)
                </h3>
                <span style="font-family: 'JetBrains Mono', monospace; font-size: 7.5pt; color: #046A38; font-weight: bold;">100% Client-Side • Zero Server Upload</span>
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 8pt;">
                
                <!-- Tool 1 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    📷 <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" style="color: #1e40af; text-decoration: underline;">Exam Photo & Signature Resizer</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Compress to exact 20–50 KB (UPSC, SSC, Banking) offline in canvas with Date-of-Photo (DOP) stamp generator.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Launch Resizer → thehindu.club/tools/photo-resizer</a>
                </div>

                <!-- Tool 2 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    ⌨️ <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" style="color: #1e40af; text-decoration: underline;">TheHindu Typing Simulator</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    22 real exam patterns (SSC CGL DEST, CHSL, RRB, High Court) with live WPM, backspace rules & error penalty.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Launch Simulator → thehindu.club/tools/typing-test</a>
                </div>

                <!-- Tool 3 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    🎂 <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" style="color: #1e40af; text-decoration: underline;">Official Age & Cutoff Reckoner</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Calculate exact age as of 01-08-2026 with statutory relaxations (OBC: 3y, SC/ST: 5y, PwBD: 10y) across 15+ commissions.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Check Cutoff → thehindu.club/tools/age-calculator</a>
                </div>

                <!-- Tool 4 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    🔝 <a href="<?php echo esc_url(home_url('/tools/rank-calculator/')); ?>" style="color: #1e40af; text-decoration: underline;">TheHindu Score & Rank Predictor</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Multi-shift normalizer & percentile estimator. Calculates shift difficulty coefficient and predicted Cutoff index.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/rank-calculator/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Predict Rank → thehindu.club/tools/rank-calculator</a>
                </div>

                <!-- Tool 5 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    💻 <a href="<?php echo esc_url(home_url('/tools/computer-proficiency/')); ?>" style="color: #1e40af; text-decoration: underline;">Computer CPT Exam Simulator</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Interactive hands-on Excel spreadsheet & PowerPoint module simulator for SSC CGL Tier-2 Module-I qualifying cutoff.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/computer-proficiency/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Practice CPT → thehindu.club/tools/computer-proficiency</a>
                </div>

                <!-- Tool 6 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    📊 <a href="<?php echo esc_url(home_url('/tools/mock-analyzer/')); ?>" style="color: #1e40af; text-decoration: underline;">Mock Performance & Leakage Tracker</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Negative mark auditor that analyzes unforced errors, blind guessing penalties, and accuracy vs speed quadrants.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/mock-analyzer/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Audit Mocks → thehindu.club/tools/mock-analyzer</a>
                </div>

                <!-- Tool 7 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    🛠️ <a href="<?php echo esc_url(home_url('/tools/exam-pc-tester/')); ?>" style="color: #1e40af; text-decoration: underline;">Exam PC & Keyboard Diagnostics</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Tests key switch latency, detects sticky/ghost keys, and audits TCS iON browser compatibility before test day.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/exam-pc-tester/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Benchmark PC → thehindu.club/tools/exam-pc-tester</a>
                </div>

                <!-- Tool 8 -->
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
                  <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
                    📁 <a href="<?php echo esc_url(home_url('/tools/')); ?>" style="color: #1e40af; text-decoration: underline;">All Digital Platforms Vault & PYQs</a>
                  </div>
                  <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
                    Central launchpad with direct links to all 8 platforms, annual commission calendars, and sovereign PDF compendiums.
                  </p>
                  <a href="<?php echo esc_url(home_url('/tools/')); ?>" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Explore Vault → thehindu.club/tools</a>
                </div>

              </div>
            </div>

            <!-- Aspirant Community Banner & Testbook Pass Promotion -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 8pt; border-top: 1.5px solid #e2e8f0; padding-top: 10px;">
              <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; padding: 8px 10px;">
                <div style="font-weight: bold; color: #1e40af;">✈️ Join Official Telegram Channel</div>
                <p style="margin: 2px 0 4px 0; color: #475569; font-size: 7.5pt;">Instant PDF notifications, daily editorial summaries, and exam alerts.</p>
                <a href="https://t.me/thehindubackups" style="color: #2563eb; font-weight: bold; font-family: 'JetBrains Mono', monospace; font-size: 7.5pt;">t.me/thehindubackups (10,000+ Aspirants) →</a>
              </div>

              <div style="background: #fefce8; border: 1px solid #fef08a; border-radius: 6px; padding: 8px 10px;">
                <div style="font-weight: bold; color: #854d0e;">🎯 Testbook Pass Pro (Discount Code: P39A74)</div>
                <p style="margin: 2px 0 4px 0; color: #713f12; font-size: 7.5pt;">50,000+ TCS iON Mocks & PYQs for SSC CGL, RRB, Banking & State PSC.</p>
                <a href="https://testbook.com/invite/P39A74" style="color: #ca8a04; font-weight: bold; font-family: 'JetBrains Mono', monospace; font-size: 7.5pt;">testbook.com/invite/P39A74 →</a>
              </div>
            </div>


          </div>

          <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
            <span class="bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 px-2.5 py-1 rounded font-bold uppercase border border-amber-300 dark:border-amber-700">
              <?php 
              $cats = get_the_category();
              echo !empty($cats) ? esc_html($cats[0]->name) : 'EDITORIAL ANALYSIS';
              ?>
            </span>
            <span class="text-slate-400">•</span>
            <span class="text-slate-500 dark:text-slate-400">Published: <?php echo esc_html(thc_get_post_display_date(get_the_ID(), 'd M Y')); ?></span>
            <span class="text-slate-400">•</span>
            <?php
            $thc_content_clean = strip_tags(get_the_content());
            $thc_word_count = str_word_count($thc_content_clean);
            $thc_reading_time = max(1, (int)ceil($thc_word_count / 200));
            ?>
            <span class="text-slate-500 dark:text-slate-400">⏱️ <?php echo esc_html($thc_reading_time); ?> Min Read</span>
          </div>

          <h1 class="text-2xl sm:text-3xl md:text-4xl font-serif font-bold text-ashoka-900 dark:text-white leading-tight break-words">
            <?php the_title(); ?>
          </h1>

          <?php if (has_post_thumbnail()) : ?>
            <div class="rounded-xl overflow-hidden shadow-sm my-4 border border-slate-200 dark:border-night-border">
              <?php the_post_thumbnail('full', array('class' => 'w-full h-auto object-cover')); ?>
            </div>
          <?php endif; ?>

          <?php
          $thc_raw_content = get_the_content();
          $thc_toc_items = array();
          if (strpos($thc_raw_content, 'thc-sec') !== false) {
              if (preg_match_all('#<section[^>]*class="[^"]*thc-sec[^"]*"[^>]*>[\s\S]*?<h2[^>]*>(.*?)</h2>#i', $thc_raw_content, $thc_h2_matches)) {
                  foreach ($thc_h2_matches[1] as $thc_h2_raw) {
                      $thc_h2_text = trim(strip_tags($thc_h2_raw));
                      if (!empty($thc_h2_text)) {
                          $thc_h2_slug = sanitize_title($thc_h2_text);
                          if (empty($thc_h2_slug)) {
                              $thc_h2_slug = 'section-' . substr(md5($thc_h2_text), 0, 6);
                          }
                          $thc_toc_items[] = array(
                              'title' => $thc_h2_text,
                              'id' => $thc_h2_slug,
                          );
                      }
                  }
              }
          }
          if (!empty($thc_toc_items)) : ?>
            <!-- Entry 17: Collapsible On this page TOC for thc-sec posts -->
            <details class="thc-toc my-4 p-4 rounded-xl border border-slate-200 dark:border-night-border bg-slate-50 dark:bg-night-850">
              <summary class="font-bold text-sm text-ashoka-900 dark:text-slate-100 cursor-pointer select-none flex items-center justify-between">
                <span class="flex items-center gap-2">
                  <span>📑</span>
                  <span>On this page</span>
                </span>
                <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">Jump to section ▼</span>
              </summary>
              <nav class="mt-3 pt-2 border-t border-slate-200 dark:border-night-border">
                <ul class="space-y-1.5 text-sm">
                  <?php foreach ($thc_toc_items as $toc_entry) : ?>
                    <li>
                      <a href="#<?php echo esc_attr($toc_entry['id']); ?>" class="text-officer-green dark:text-emerald-400 hover:underline">
                        <?php echo esc_html($toc_entry['title']); ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </nav>
            </details>
          <?php endif; ?>

          <div class="space-y-4 text-base text-slate-800 dark:text-slate-200 leading-relaxed font-sans entry-content">
            <?php the_content(); ?>
          </div>

          <?php
          $state_psc_angle = get_post_meta(get_the_ID(), 'state_psc_angle', true);
          if (!empty($state_psc_angle)) : ?>
            <!-- P2-1: STATE PSC ANGLE COLLAPSIBLE BOX -->
            <details class="state-psc-box my-6 rounded-xl border border-sky-200 dark:border-sky-900/60 bg-sky-50/60 dark:bg-night-850 overflow-hidden shadow-sm group">
              <summary class="flex items-center justify-between p-4 cursor-pointer font-bold text-sky-950 dark:text-sky-300 font-serif select-none hover:bg-sky-100/50 dark:hover:bg-night-800 transition">
                <span class="flex items-center gap-2">
                  <span class="text-lg">🏛️</span>
                  <span>State PSC Angle (UPPSC / BPSC / MPPSC / RPSC Syllabus Matrix)</span>
                </span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-950 px-2.5 py-1 rounded border border-sky-300 dark:border-sky-800 flex items-center gap-1.5 shrink-0">
                  <span>State Specifics</span>
                  <span class="text-[10px] group-open:rotate-180 transition-transform">▼</span>
                </span>
              </summary>
              <div class="p-5 pt-3 border-t border-sky-200 dark:border-sky-900/50 text-sm leading-relaxed text-slate-800 dark:text-slate-200 font-sans space-y-3">
                <?php echo wp_kses_post(wpautop($state_psc_angle)); ?>
              </div>
            </details>
          <?php endif; ?>

          <!-- THE GAZETTED OFFICER'S ADMINISTRATIVE VERDICT -->
          <div class="my-6 p-5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border-l-4 border-officer-green dark:border-emerald-500">
            <div class="flex items-center gap-2 mb-2 font-mono text-xs uppercase font-bold text-officer-green dark:text-emerald-400">
              <span>🖋️ The Gazetted Officer's Administrative Verdict</span>
            </div>
            <p class="text-sm italic text-slate-800 dark:text-slate-200 leading-relaxed">
              “Administrative solutions must bridge constitutional ideals with ground realities. Policy analysis in competitive exams requires identifying the root institutional constraint, citing relevant bare acts, and proposing actionable, multi-stakeholder governance frameworks.”
            </p>
          </div>

          <!-- QUICK REVISION DRILL: EDITORIAL CONCEPTUAL RECALL -->
          <div class="my-6 bg-gradient-to-br from-slate-50 to-slate-100 dark:from-night-850 dark:to-night-800 border-2 border-emerald-500/40 rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2">
              <span class="text-xs font-bold font-mono text-slate-800 dark:text-slate-200 uppercase flex items-center gap-1.5">
                <span>🧠</span> Quick Revision Drill: Editorial Concept Check
              </span>
              <span class="text-[10px] font-mono text-officer-green dark:text-emerald-400 font-bold">HIGH-YIELD RECALL</span>
            </div>
            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
              Q. Under Article 280 of the Constitution of India, which institutional body is constituted by the President to recommend the distribution of net tax proceeds between the Union and the States?
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono">
              <button onclick="handleQuickDrill(this, true, 'Article 280 mandates that the President shall constitute a Finance Commission every fifth year to recommend net tax devolution principles and grants-in-aid under Article 275.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(A) Finance Commission</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 mandates that the President shall constitute a Finance Commission every fifth year to recommend net tax devolution principles and grants-in-aid under Article 275.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(B) GST Council (Art 279A)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 mandates that the President shall constitute a Finance Commission every fifth year to recommend net tax devolution principles and grants-in-aid under Article 275.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(C) Inter-State Council (Art 263)</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 mandates that the President shall constitute a Finance Commission every fifth year to recommend net tax devolution principles and grants-in-aid under Article 275.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(D) NITI Aayog</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
            </div>
            <div class="quick-drill-explanation hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>
          </div>

          <!-- B.4: RELATED READING BLOCK (4 POSTS BY GS TAG/CATEGORY + BACKLINKS TO /tools/ AND EXAM PAGE) -->
          <?php
          $current_post_id = get_the_ID();
          $cache_key = 'thc_related_posts_' . $current_post_id;
          $related_posts = get_transient($cache_key);

          if (false === $related_posts) {
              $related_posts = array();

              // 1. Query by GS taxonomy (gs_tag)
              $gs_terms = wp_get_post_terms($current_post_id, 'gs_tag', array('fields' => 'ids'));
              if (!empty($gs_terms) && !is_wp_error($gs_terms)) {
                  $related_query = new WP_Query(array(
                      'post_type'      => 'post',
                      'posts_per_page' => 4,
                      'post__not_in'   => array($current_post_id),
                      'post_status'    => 'publish',
                      'no_found_rows'  => true,
                      'tax_query'      => array(
                          array(
                              'taxonomy' => 'gs_tag',
                              'field'    => 'term_id',
                              'terms'    => $gs_terms,
                          ),
                      ),
                  ));
                  if ($related_query->have_posts()) {
                      $related_posts = $related_query->posts;
                  }
              }

              // 2. Fallback: If fewer than 4 posts by gs_tag, match by category
              if (count($related_posts) < 4) {
                  $post_cats = wp_get_post_categories($current_post_id);
                  if (!empty($post_cats)) {
                      $needed = 4 - count($related_posts);
                      $exclude_ids = array_merge(array($current_post_id), wp_list_pluck($related_posts, 'ID'));
                      $fallback_query = new WP_Query(array(
                          'post_type'      => 'post',
                          'posts_per_page' => $needed,
                          'post__not_in'   => $exclude_ids,
                          'post_status'    => 'publish',
                          'no_found_rows'  => true,
                          'category__in'   => $post_cats,
                      ));
                      if ($fallback_query->have_posts()) {
                          $related_posts = array_merge($related_posts, $fallback_query->posts);
                      }
                  }
              }

              // 3. Fallback: If still fewer than 4 posts, fill from recent published posts
              if (count($related_posts) < 4) {
                  $needed = 4 - count($related_posts);
                  $exclude_ids = array_merge(array($current_post_id), wp_list_pluck($related_posts, 'ID'));
                  $recent_query = new WP_Query(array(
                      'post_type'      => 'post',
                      'posts_per_page' => $needed,
                      'post__not_in'   => $exclude_ids,
                      'post_status'    => 'publish',
                      'no_found_rows'  => true,
                  ));
                  if ($recent_query->have_posts()) {
                      $related_posts = array_merge($related_posts, $recent_query->posts);
                  }
              }

              // T5 Guard: Filter out job posts and duplicate titles
              $filtered_related = array();
              $seen_titles = array(strtolower(trim(get_the_title($current_post_id))));

              foreach ($related_posts as $rp) {
                  if (function_exists('thehinduclub_is_job_post') && thehinduclub_is_job_post($rp->ID)) {
                      continue;
                  }
                  $norm_title = strtolower(trim($rp->post_title));
                  if (in_array($norm_title, $seen_titles)) {
                      continue;
                  }
                  $seen_titles[] = $norm_title;
                  $filtered_related[] = $rp;
                  if (count($filtered_related) >= 4) {
                      break;
                  }
              }
              $related_posts = $filtered_related;

              // Cache for 12 hours
              set_transient($cache_key, $related_posts, 12 * HOUR_IN_SECONDS);
          }

          // Determine matching exam hub URL based on post tags, categories, and title
          $post_tags = wp_get_post_tags($current_post_id, array('fields' => 'names'));
          $tag_str = strtolower(implode(' ', is_array($post_tags) ? $post_tags : array()));
          $title_str = strtolower(get_the_title($current_post_id));
          $combined_exam_str = $tag_str . ' ' . $title_str;

          $matching_exam_url = home_url('/upsc-exams/');
          $matching_exam_name = 'UPSC CSE Hub';
          if (strpos($combined_exam_str, 'ssc') !== false) {
              $matching_exam_url = home_url('/ssc-exams/');
              $matching_exam_name = 'SSC CGL & CHSL Portal';
          } elseif (strpos($combined_exam_str, 'bank') !== false || strpos($combined_exam_str, 'ibps') !== false) {
              $matching_exam_url = home_url('/banking-exams/');
              $matching_exam_name = 'Banking & IBPS Portal';
          } elseif (strpos($combined_exam_str, 'railway') !== false || strpos($combined_exam_str, 'rrb') !== false || strpos($combined_exam_str, 'state psc') !== false || strpos($combined_exam_str, 'uppsc') !== false || strpos($combined_exam_str, 'bpsc') !== false) {
              $matching_exam_url = home_url('/other-exams/');
              $matching_exam_name = 'State PSC & Other Exams Portal';
          }
          ?>
          <section class="related-posts-section my-8 pt-6 border-t-2 border-slate-200 dark:border-night-border" id="relatedReadingSection">
            <div class="flex items-center justify-between mb-4">
              <h3 class="text-sm font-bold font-serif text-slate-900 dark:text-white flex items-center gap-2">
                <span>📚</span>
                <span>Related reading</span>
              </h3>
              <span class="text-[11px] font-mono text-officer-green dark:text-emerald-400 font-bold uppercase">Syllabus Context</span>
            </div>

            <?php if (!empty($related_posts)) : ?>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-5" id="relatedReadingGrid">
                <?php foreach ($related_posts as $rel_post) : ?>
                  <article class="p-3.5 rounded-xl bg-slate-50 dark:bg-night-850 border border-slate-200 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400 transition flex gap-3 group">
                    <?php if (has_post_thumbnail($rel_post->ID)) : ?>
                      <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0 border border-slate-200 dark:border-night-border">
                        <?php echo get_the_post_thumbnail($rel_post->ID, 'thumbnail', array('class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform')); ?>
                      </div>
                    <?php else : ?>
                      <div class="w-16 h-16 rounded-lg bg-ashoka-100 dark:bg-night-800 text-ashoka-800 dark:text-amber-400 flex items-center justify-center text-xl shrink-0 border border-slate-200 dark:border-night-border font-bold">
                        📰
                      </div>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1 flex flex-col justify-between">
                      <h4 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 group-hover:text-ashoka-700 dark:group-hover:text-amber-400 transition leading-snug">
                        <a href="<?php echo esc_url(get_permalink($rel_post->ID)); ?>">
                          <?php echo esc_html(get_the_title($rel_post->ID)); ?>
                        </a>
                      </h4>
                      <div class="flex items-center justify-between text-[10px] text-slate-400 font-mono mt-1 pt-1 border-t border-slate-100 dark:border-night-borderSubtle">
                        <span><?php echo esc_html(thc_get_post_display_date($rel_post->ID, 'd M Y')); ?></span>
                        <span class="text-ashoka-700 dark:text-sky-400 font-bold">Read &rarr;</span>
                      </div>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <!-- Backlinks: Offline Tools Suite and Matching Exam Page -->
            <div class="p-3.5 rounded-xl bg-slate-100 dark:bg-night-800 border border-slate-200 dark:border-night-border flex flex-wrap items-center justify-between gap-3 text-xs">
              <div class="flex items-center gap-2">
                <span class="text-base">🧭</span>
                <span class="font-bold text-slate-800 dark:text-slate-200">Aspirant Launchpad:</span>
              </div>
              <div class="flex flex-wrap items-center gap-2">
                <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white dark:bg-night-900 border border-slate-300 dark:border-night-border text-slate-700 dark:text-slate-300 font-bold hover:text-ashoka-700 dark:hover:text-white transition shadow-2xs">
                  <span>🛠️</span>
                  <span>Aspirant Tools Suite</span>
                </a>
                <a href="<?php echo esc_url($matching_exam_url); ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-ashoka-800 hover:bg-ashoka-700 dark:bg-sky-600 dark:hover:bg-sky-500 text-white font-bold transition shadow-2xs">
                  <span>🎯</span>
                  <span><?php echo esc_html($matching_exam_name); ?> &rarr;</span>
                </a>
              </div>
            </div>
          </section>

          <?php thehinduclub_ad_slot('post_end'); ?>

          <!-- EDITORIAL ACTION STRIP (PRINT & TELEGRAM) -->
          <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 dark:border-night-border text-xs no-print">
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-bold font-mono transition shadow-sm">
              <span>📄</span>
              <span>Download Editorial PDF</span>
            </button>
            <a href="https://t.me/thehindubackups" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sky-600 dark:text-sky-400 font-bold hover:underline">
              <span>✈️ Discuss on Telegram Community &rarr;</span>
            </a>
          </div>

        <?php endwhile;
    endif; ?>
  </article>

  <!-- SIDEBAR -->
  <aside class="lg:col-span-4 min-w-0 space-y-6 sticky top-20">
    <div class="p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border shadow-sm space-y-3">
      <h4 class="text-xs font-mono uppercase font-bold text-officer-green dark:text-emerald-400">Fast Aspirant Engines</h4>
      <div class="space-y-2 text-xs">
        <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">📷 Photo Resizer (20–50 KB)</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">⌨️ Multi-Exam Typing Test</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
        <a href="<?php echo esc_url(home_url('/tools/age-calculator/')); ?>" class="flex items-center justify-between p-2 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 transition gap-2">
          <span class="font-bold text-slate-800 dark:text-white truncate">🎂 Age & Cutoff Reckoner</span>
          <span class="text-slate-400 shrink-0">→</span>
        </a>
      </div>
    </div>

    <!-- TESTBOOK PASS PRO SIDEBAR AD -->
    <div class="p-5 rounded-2xl bg-gradient-to-br from-[#1E1B4B] via-[#312E81] to-[#4338CA] text-white border border-indigo-400/30 shadow-lg space-y-3 relative overflow-hidden not-prose">
      <div class="flex items-center justify-between">
        <div class="inline-flex items-center bg-white px-2.5 py-1 rounded-lg shadow-sm">
          <img src="<?php echo esc_attr(thehinduclub_testbook_logo_data_uri()); ?>" alt="Testbook Pass" class="h-5 w-auto object-contain block" loading="lazy" />
        </div>
        <span class="bg-amber-400 text-slate-950 font-extrabold px-1.5 py-0.5 rounded text-[10px] font-mono">EXTRA 10% OFF</span>
      </div>
      <div class="space-y-1">
        <h4 class="text-sm font-bold text-white leading-snug">50,000+ Mocks &amp; PYQs</h4>
        <p class="text-[11px] text-indigo-100 leading-relaxed">
          TCS iON exam pattern test series for SSC CGL, RRB NTPC, Banking &amp; State PSCs.
        </p>
      </div>
      <div class="p-2 bg-white/10 rounded-lg text-center font-mono text-xs">
        <span class="text-[10px] text-indigo-200 block">Coupon Code:</span>
        <strong class="text-amber-300 font-bold tracking-wider">P39A74</strong>
      </div>
      <a href="https://testbook.com/invite/P39A74" target="_blank" rel="nofollow sponsored" class="block w-full py-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 rounded-xl text-xs font-bold text-center transition shadow">
        Get Testbook Pass Pro →
      </a>
    </div>
  </aside>

</main>

<script>
  window.addEventListener('scroll', () => {
    const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
    const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrolled = (winScroll / height) * 100;
    const bar = document.getElementById('progressBar');
    if (bar) bar.style.width = scrolled + '%';
  });
</script>

<?php get_footer(); ?>
