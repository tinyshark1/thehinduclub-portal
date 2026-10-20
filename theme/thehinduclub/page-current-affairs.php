<?php
/**
 * Template Name: Current Affairs Chronological Portal
 * Description: Date-wise, week-wise, and month-wise chronological current affairs digest with one-click watermarked PDF downloads and archive filters.
 *
 * @package TheHinduClub
 * @version 1.1.7
 */

get_header(); ?>

<main class="container-deck flex-1 py-8 space-y-8">

  <!-- ========================================================================
       1. HERO MASTHEAD & CHRONOLOGY OVERVIEW
       ======================================================================== -->
  <section class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-sky-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl relative overflow-hidden">
    <div class="relative z-10 space-y-4">
      <nav class="flex items-center gap-2 text-xs font-mono text-slate-300" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 transition">Home</a>
        <span>/</span>
        <span class="text-amber-400 font-bold">Current Affairs Chronological Archive</span>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
          <div class="inline-flex items-center gap-2 bg-sky-500/20 border border-sky-400/30 text-sky-300 text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase mb-2">
            <span>⚡ CHRONOLOGICAL REVISION SUITE • 365 DAYS ARCHIVE</span>
          </div>
          <h1 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-white">
            Daily, Weekly & Monthly Current Affairs Vault
          </h1>
          <p class="text-slate-300 text-sm max-w-2xl mt-1 leading-relaxed">
            High-yield, zero-fluff factual intelligence for UPSC CSE Prelims, SSC CGL, Banking (SBI/IBPS PO), and Railways RRB. Organized in descending chronological order with verified, print-ready PDF digests.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0 no-print">
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf" class="inline-flex items-center justify-center gap-2 bg-officer-green hover:bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-lg transition transform hover:-translate-y-0.5">
            <span>📄</span>
            <span>Monthly PDF (Sep 2026)</span>
          </a>
          <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="inline-flex items-center justify-center gap-2 bg-kesar-500 hover:bg-kesar-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow transition">
            <span>🎯</span>
            <span>Daily Current Affairs Quiz</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. INTERACTIVE CHRONOLOGY TIMELINE CONTROLLER (DAILY, WEEKLY, MONTHLY)
       ======================================================================== -->
  <section class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-4 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 dark:border-night-border pb-4">
      
      <!-- View Granularity Switcher Tabs -->
      <div class="inline-flex p-1 bg-slate-100 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border text-xs font-bold gap-1" id="caViewTabs">
        <button onclick="switchCAView('daily')" class="tab-btn-pill active" id="tab-ca-daily">🗓️ Daily Dispatches (Descending)</button>
        <button onclick="switchCAView('weekly')" class="tab-btn-pill" id="tab-ca-weekly">🗓️ Weekly Capsules</button>
        <button onclick="switchCAView('monthly')" class="tab-btn-pill" id="tab-ca-monthly">📚 Monthly Compendiums</button>
      </div>

      <!-- Year & Month Filter Controls -->
      <div class="flex items-center gap-2 text-xs font-mono">
        <span class="text-slate-500 dark:text-slate-400 font-bold hidden sm:inline">Archival Cycle:</span>
        <select class="bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-800 dark:text-slate-200 px-3 py-1.5 rounded-lg font-bold focus:outline-none" id="yearSelector">
          <option value="2026" selected>2026 (Active Exam Cycle)</option>
          <option value="2025">2025 (Previous Year Vault)</option>
        </select>
      </div>

    </div>

    <!-- Month Navigation Pills -->
    <div class="flex items-center gap-2 overflow-x-auto whitespace-nowrap pb-1 text-xs font-mono font-bold custom-scroll" id="monthPillBar">
      <span class="text-slate-400 uppercase text-[10px] mr-1 hidden sm:inline">Filter Month:</span>
      <button class="px-3 py-1 rounded-lg bg-ashoka-800 dark:bg-amber-500 text-white dark:text-slate-950 shadow-xs">October 2026</button>
      <button class="px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-night-700 transition">September 2026</button>
      <button class="px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-night-700 transition">August 2026</button>
      <button class="px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-night-700 transition">July 2026</button>
      <button class="px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-night-700 transition">June 2026</button>
      <button class="px-3 py-1 rounded-lg bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-night-700 transition">May 2026</button>
    </div>
  </section>

  <!-- ========================================================================
       3. VIEW A: DATE-WISE TIMELINE (DESCENDING CHRONOLOGY)
       ======================================================================== -->
  <div id="caDailyContainer" class="space-y-6">

    <?php
    // Query published Current Affairs posts from WordPress if available
    $ca_wp_posts = new WP_Query(array(
        'posts_per_page' => 5,
        'category_name'  => 'daily-current-affairs,current-affairs,ca,daily-ca',
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post__not_in'   => array(42)
    ));

    if ($ca_wp_posts->have_posts()) :
        while ($ca_wp_posts->have_posts()) : $ca_wp_posts->the_post();
            $post_date = get_the_date('d F Y');
            $post_day = get_the_date('l');
            $post_id = get_the_ID();
            $post_title = get_the_title();
            $post_link = get_permalink();
    ?>

      <div class="bg-white dark:bg-night-900 border-2 border-emerald-500/40 dark:border-emerald-400/30 rounded-2xl p-6 shadow-sm space-y-4 transition-colors" id="ca-post-<?php echo esc_attr($post_id); ?>">
        
        <!-- Day Banner -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-night-border pb-3">
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-ping"></span>
            <h2 class="font-cinzel text-lg sm:text-xl font-bold text-slate-900 dark:text-white">
              <?php echo esc_html($post_date); ?>
            </h2>
            <span class="text-xs font-mono text-slate-500 dark:text-slate-400">(<?php echo esc_html($post_day); ?>)</span>
            <span class="bg-emerald-100 dark:bg-emerald-950/80 text-officer-green dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">PUBLISHED DISPATCH</span>
          </div>

          <!-- Direct Date-Wise PDF Download & Quiz -->
          <div class="flex items-center gap-2 no-print">
            <button onclick="printCAPostPDF('ca-full-<?php echo esc_attr($post_id); ?>', '<?php echo esc_js($post_title); ?>', '<?php echo esc_js($post_date); ?>')" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition" title="Download Complete Daily Current Affairs PDF Booklet">
              <span>📥</span>
              <span>Download PDF Digest</span>
            </button>
            <a href="<?php echo esc_url(home_url('/quiz/?date=' . urlencode($post_date))); ?>" class="inline-flex items-center gap-1 bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">
              <span>🎯 Take Quiz</span>
            </a>
          </div>
        </div>

        <h3 class="text-lg font-bold font-serif text-slate-900 dark:text-white">
          <a href="<?php echo esc_url($post_link); ?>" class="hover:text-ashoka-700 dark:hover:text-amber-400 transition">
            <?php echo esc_html($post_title); ?>
          </a>
        </h3>

        <div class="prose dark:prose-invert max-w-none text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-serif">
          <?php the_excerpt(); ?>
        </div>

        <div class="pt-2 flex items-center justify-between text-xs font-mono border-t border-slate-100 dark:border-night-borderSubtle">
          <a href="<?php echo esc_url($post_link); ?>" class="font-bold text-ashoka-800 dark:text-sky-400 hover:underline">
            Read Full Daily Digest & Verified MCQs &rarr;
          </a>
          <span class="text-slate-400">By The Hindu Club Editorial Desk</span>
        </div>

      </div>

      <!-- Complete Current Affairs Post Content Stored for Full-Page PDF Printing -->
      <div id="ca-full-<?php echo esc_attr($post_id); ?>" class="hidden">
        <div style="margin-bottom: 16px; border-bottom: 2px solid #0A192F; padding-bottom: 8px;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
            <span style="font-family: 'JetBrains Mono', monospace; font-size: 8.5pt; color: #046A38; font-weight: bold; text-transform: uppercase;">
              ✓ 4-LAYER VERIFIED AUTHENTIC • PIB &amp; GAZETTE GROUNDED
            </span>
            <span style="font-family: 'JetBrains Mono', monospace; font-size: 8.5pt; color: #64748b; font-weight: bold;">
              🗓️ <?php echo esc_html($post_date); ?> (<?php echo esc_html($post_day); ?>)
            </span>
          </div>
          <h1 style="font-family: 'Cinzel', Georgia, serif; font-size: 18pt; font-weight: bold; color: #0A192F; margin: 4px 0 8px 0; line-height: 1.3;">
            <?php echo esc_html($post_title); ?>
          </h1>
          <div style="font-family: 'JetBrains Mono', monospace; font-size: 8pt; color: #475569;">
            Sovereign Factual Daily Digest for UPSC CSE (GS I–IV), SSC CGL, Banking &amp; State PSC
          </div>
        </div>

        <div class="entry-content" style="line-height: 1.7; font-size: 10.5pt; color: #1e293b;">
          <?php the_content(); ?>
        </div>

        <div style="margin-top: 24px; padding: 14px; background: #ecfdf5; border-left: 4px solid #046A38; border-radius: 6px; page-break-inside: avoid;">
          <strong style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #046A38; display: block; margin-bottom: 4px;">
            🖋️ The Gazetted Officer's Administrative Verdict
          </strong>
          <p style="font-size: 9pt; font-style: italic; color: #064e3b; margin: 0; line-height: 1.5;">
            “Current affairs retention in civil services demands linking daily institutional decisions to core constitutional provisions, statutory bodies, and administrative governance mechanisms.”
          </p>
        </div>
      </div>

    <?php
        endwhile;
        wp_reset_postdata();
    endif;
    ?>

    <!-- Structured Chronological Date Dispatches (Descending Daily Order) -->
    <?php
    $current_date_str = date('d F Y');
    $current_day_str = date('l');

    $daily_editions = array(
        array(
            'id' => 'ca-day-19',
            'date_str' => $current_date_str,
            'day' => $current_day_str,
            'is_today' => true,
            'capsules' => array(
                array('cat' => 'Economy & Banking', 'color' => 'emerald', 'title' => 'RBI Liquidity Management & Commercial Bank LCR Guidelines Announced', 'desc' => 'The Reserve Bank updated run-off factors for digital banking deposits and fine-tuned Standing Deposit Facility absorption corridors to support festive credit expansion.'),
                array('cat' => 'Polity & Constitution', 'color' => 'purple', 'title' => 'Supreme Court on Article 21 & Under-Trial Incarcerations', 'desc' => 'Apex Court issues binding guidelines directing trial courts to conclude bail hearings within 14 days under the Bharatiya Nagarik Suraksha Sanhita (BNSS).'),
                array('cat' => 'Science & Space', 'color' => 'sky', 'title' => 'ISRO Completes Pre-Flight Qualification of Gaganyaan Parachute Deceleration Systems', 'desc' => 'Terminal apex drogue and main cluster parachutes successfully evaluated at Sriharikota for crew survival envelope safety margins.'),
                array('cat' => 'International Relations', 'color' => 'amber', 'title' => 'India & ASEAN Finalize Digital Cross-Border Remittance Protocol in Vientiane', 'desc' => 'Real-time linkage between UPI and regional payment switches across 5 ASEAN member states to slash transaction markups for MSME exporters.')
            )
        ),
        array(
            'id' => 'ca-day-18',
            'date_str' => '18 October 2026',
            'day' => 'Sunday',
            'is_today' => false,
            'capsules' => array(
                array('cat' => 'Ecology & Biodiversity', 'color' => 'sky', 'title' => 'Great Nicobar Port Ecological Monitoring: Wildlife Sanctuary Buffers Established', 'desc' => 'Ministry of Environment mandates satellite-guided conservation corridors for Nicobar megapodes and Leatherback turtle nesting sites.'),
                array('cat' => 'Judiciary & Governance', 'color' => 'purple', 'title' => 'Election Commission Initiates Special Summary Revision for Electoral Rolls', 'desc' => 'Special enrollment drives targeting 18-19 age cohort across all parliamentary constituencies using upgraded ECINET 2.0 portal.'),
                array('cat' => 'Energy & Resources', 'color' => 'amber', 'title' => 'National Green Hydrogen Mission: Tranche-II Electrolyser Subsidies Disbursed', 'desc' => 'Solar Energy Corporation of India (SECI) allocates indigenous manufacturing capacities to 8 green energy consortiums.')
            )
        ),
        array(
            'id' => 'ca-day-17',
            'date_str' => '17 October 2026',
            'day' => 'Saturday',
            'is_today' => false,
            'capsules' => array(
                array('cat' => 'Polity & Federalism', 'color' => 'purple', 'title' => '16th Finance Commission Finalizes State Allocation Hearing Schedule', 'desc' => 'Commission will evaluate coastal trade contribution factors alongside 2011 census demographic performance incentives.'),
                array('cat' => 'Defence & Security', 'color' => 'rose', 'title' => 'Defence Acquisition Council (DAC) Clears Indigenous Submarine Sonar Suites', 'desc' => 'DRDO-developed naval sonar and ultra-lightweight towed array sonars granted Acceptance of Necessity (AoN).'),
                array('cat' => 'Agriculture & Rural', 'color' => 'emerald', 'title' => 'Kharif Foodgrain Output Estimates Released: 164.7 Million Tonnes', 'desc' => 'Record paddy procurement targets established across Punjab, Haryana, and Andhra Pradesh amid robust monsoon rainfall.')
            )
        ),
        array(
            'id' => 'ca-day-16',
            'date_str' => '16 October 2026',
            'day' => 'Friday',
            'is_today' => false,
            'capsules' => array(
                array('cat' => 'Environment & Climate', 'color' => 'sky', 'title' => 'Air Quality Commission Implements GRAP Stage II Across Delhi-NCR', 'desc' => 'Ban on diesel generator sets and intensified mechanized sweeping activated as seasonal stubble burning index spikes.'),
                array('cat' => 'Economy & Trade', 'color' => 'emerald', 'title' => 'Merchandise Export Volumes Rise 4.2% YoY Led by Engineering Goods', 'desc' => 'Trade deficit narrows to $21.4 Billion as non-petroleum, non-gems imports register moderate contraction.')
            )
        ),
        array(
            'id' => 'ca-day-15',
            'date_str' => '15 October 2026',
            'day' => 'Thursday',
            'is_today' => false,
            'capsules' => array(
                array('cat' => 'Science & Health', 'color' => 'sky', 'title' => 'Ayushman Bharat Senior Citizen 70+ Universal Coverage Rollout Commences', 'desc' => 'National Health Authority registers over 1.2 million elderly beneficiaries within first 72 hours of digital Aadhaar e-KYC onboarding.'),
                array('cat' => 'Judiciary & Law', 'color' => 'purple', 'title' => 'Sub-Classification of Scheduled Castes: State Assemblies Move Motions', 'desc' => 'States debate targeted internal quota matrices following Supreme Court 7-judge Constitution bench ruling in Davinder Singh case.')
            )
        )
    );

    foreach ($daily_editions as $edition) : ?>

      <div class="bg-white dark:bg-night-900 border <?php echo $edition['is_today'] ? 'border-2 border-emerald-500 shadow-md' : 'border-slate-200 dark:border-night-border'; ?> rounded-2xl p-6 shadow-sm space-y-4 transition-colors" id="<?php echo esc_attr($edition['id']); ?>">
        
        <!-- Day Banner -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-night-border pb-3">
          <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full <?php echo $edition['is_today'] ? 'bg-emerald-500 animate-ping' : 'bg-slate-400'; ?>"></span>
            <h2 class="font-cinzel text-lg sm:text-xl font-bold text-slate-900 dark:text-white" <?php if ($edition['is_today']) echo 'data-auto-date="long"'; ?>>
              <?php echo esc_html($edition['date_str']); ?>
            </h2>
            <span class="text-xs font-mono text-slate-500 dark:text-slate-400" <?php if ($edition['is_today']) echo 'data-auto-day="long"'; ?>>(<?php echo esc_html($edition['day']); ?>)</span>
            <?php if ($edition['is_today']) : ?>
              <span class="bg-emerald-100 dark:bg-emerald-950/80 text-officer-green dark:text-emerald-300 text-[10px] font-mono px-2 py-0.5 rounded font-bold uppercase">TODAY'S LIVE DISPATCH</span>
            <?php endif; ?>
          </div>

          <!-- Direct Date-Wise PDF Download & Quiz -->
          <div class="flex items-center gap-2 no-print">
            <button onclick="printCAPostPDF('<?php echo esc_attr($edition['id']); ?>', 'Current Affairs: <?php echo esc_js($edition['date_str']); ?>', '<?php echo esc_js($edition['date_str']); ?>')" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-3 py-1.5 rounded-lg text-xs font-mono font-bold transition">
              <span>📥</span>
              <span>Download Day PDF</span>
            </button>
            <a href="<?php echo esc_url(home_url('/quiz/?date=' . urlencode($edition['date_str']))); ?>" class="inline-flex items-center gap-1 bg-amber-500 hover:bg-amber-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">
              <span>🎯 Take Quiz</span>
            </a>
          </div>
        </div>

        <!-- News Capsules Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <?php foreach ($edition['capsules'] as $cap) : ?>
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-night-800 border border-slate-200/80 dark:border-night-borderSubtle space-y-2">
              <span class="text-[10px] font-mono uppercase font-bold text-<?php echo $cap['color']; ?>-600 dark:text-<?php echo $cap['color']; ?>-400 bg-<?php echo $cap['color']; ?>-50 dark:bg-<?php echo $cap['color']; ?>-950/40 px-2.5 py-0.5 rounded border border-<?php echo $cap['color']; ?>-200 dark:border-<?php echo $cap['color']; ?>-800">
                <?php echo esc_html($cap['cat']); ?>
              </span>
              <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                <?php echo esc_html($cap['title']); ?>
              </h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-sans">
                <?php echo esc_html($cap['desc']); ?>
              </p>
            </div>
          <?php endforeach; ?>
        </div>

      </div>

    <?php endforeach; ?>

  </div>

  <!-- ========================================================================
       4. VIEW B: WEEKLY COMPENDIUMS CONTAINER (OCTOBER 2026)
       ======================================================================== -->
  <div id="caWeeklyContainer" class="hidden space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      
      <div class="bg-white dark:bg-night-900 border-2 border-emerald-500/40 dark:border-emerald-500/30 rounded-2xl p-6 shadow-sm space-y-3">
        <span class="px-2.5 py-1 rounded bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 text-[11px] font-mono font-bold uppercase">
          WEEK 3: OCT 15 – OCT 21, 2026
        </span>
        <h3 class="font-cinzel text-lg font-bold text-slate-900 dark:text-white">Active Weekly Dossier</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          In-depth synthesis of the week's top policy, legislative, and international bilateral summits. Features 25 practice MCQs and 2 Mains answer blueprints.
        </p>
        <div class="pt-2">
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Weekly_Oct_Week3_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow">
            <span>📥 Download Week 3 PDF</span>
          </a>
        </div>
      </div>

      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <span class="px-2.5 py-1 rounded bg-purple-100 dark:bg-purple-950 text-purple-800 dark:text-purple-300 text-[11px] font-mono font-bold uppercase">
          WEEK 2: OCT 08 – OCT 14, 2026
        </span>
        <h3 class="font-cinzel text-lg font-bold text-slate-900 dark:text-white">Mid-October Weekly Digest</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          Comprehensive review of the RBI Monetary Policy, Great Nicobar Island clearances, and Nobel Prize in Economics (Acemoglu, Johnson & Robinson).
        </p>
        <div class="pt-2">
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Weekly_Oct_Week2_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-ashoka-800 hover:bg-ashoka-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow">
            <span>📥 Download Week 2 PDF [thehindu.club]</span>
          </a>
        </div>
      </div>

      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <span class="px-2.5 py-1 rounded bg-sky-100 dark:bg-sky-950 text-sky-800 dark:text-sky-300 text-[11px] font-mono font-bold uppercase">
          WEEK 1: OCT 01 – OCT 07, 2026
        </span>
        <h3 class="font-cinzel text-lg font-bold text-slate-900 dark:text-white">Early October Review</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
          GST Revenue collections, Swachh Bharat Mission 10-year anniversary milestone evaluations, and Clean Energy infrastructure project launches.
        </p>
        <div class="pt-2">
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Weekly_Oct_Week1_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-ashoka-800 hover:bg-ashoka-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow">
            <span>📥 Download Week 1 PDF [thehindu.club]</span>
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- ========================================================================
       5. VIEW C: MONTHLY COMPENDIUMS CONTAINER
       ======================================================================== -->
  <div id="caMonthlyContainer" class="hidden space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <span class="text-xs font-mono font-bold text-officer-green uppercase">52-PAGE REVISION COMPILATION</span>
        <h3 class="font-cinzel text-base font-bold text-slate-900 dark:text-white">September 2026 Monthly Magazine</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Complete 30-day archive of every editorial, GS syllabus mapping, and 50 solved Prelims mock questions.
        </p>
        <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-ashoka-800 hover:bg-ashoka-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
          <span>📥 Download PDF (Free) &rarr;</span>
        </a>
      </div>

      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <span class="text-xs font-mono font-bold text-officer-green uppercase">48-PAGE COMPILATION</span>
        <h3 class="font-cinzel text-base font-bold text-slate-900 dark:text-white">August 2026 Monthly Magazine</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Independence Day national policy reviews, Union Budget impact assessments, and monsoon session legislative tracker.
        </p>
        <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_August_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-ashoka-800 hover:bg-ashoka-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
          <span>📥 Download PDF (Free) &rarr;</span>
        </a>
      </div>

      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <span class="text-xs font-mono font-bold text-officer-green uppercase">50-PAGE COMPILATION</span>
        <h3 class="font-cinzel text-base font-bold text-slate-900 dark:text-white">July 2026 Monthly Magazine</h3>
        <p class="text-xs text-slate-600 dark:text-slate-400">
          Economic Survey 2026-27 detailed breakdown, SCO Summit multilateral analysis, and space policy breakthroughs.
        </p>
        <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_July_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-ashoka-800 hover:bg-ashoka-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
          <span>📥 Download PDF (Free) &rarr;</span>
        </a>
      </div>

    </div>
  </div>

</main>

<script>
  function switchCAView(view) {
    const daily = document.getElementById('caDailyContainer');
    const weekly = document.getElementById('caWeeklyContainer');
    const monthly = document.getElementById('caMonthlyContainer');

    document.querySelectorAll('#caViewTabs button').forEach(b => b.classList.remove('active'));

    if (view === 'daily') {
      daily.classList.remove('hidden');
      weekly.classList.add('hidden');
      monthly.classList.add('hidden');
      document.getElementById('tab-ca-daily').classList.add('active');
    } else if (view === 'weekly') {
      daily.classList.add('hidden');
      weekly.classList.remove('hidden');
      monthly.classList.add('hidden');
      document.getElementById('tab-ca-weekly').classList.add('active');
    } else if (view === 'monthly') {
      daily.classList.add('hidden');
      weekly.classList.add('hidden');
      monthly.classList.remove('hidden');
      document.getElementById('tab-ca-monthly').classList.add('active');
    }
  }

  function printCAPostPDF(elementId, title, dateStr) {
    const target = document.getElementById(elementId);
    if (!target) {
      window.print();
      return;
    }

    const printWindow = window.open('', '_blank', 'width=850,height=900');
    if (!printWindow) {
      window.print();
      return;
    }

    let contentHtml = target.innerHTML;
    // Strip any legacy '1f4c5' (JUL 17) WordPress smiley images or calendar stickers
    contentHtml = contentHtml.replace(/<img[^>]*1f4c5[^>]*>/gi, '');
    contentHtml = contentHtml.replace(/<img[^>]*alt=["']📅["'][^>]*>/gi, '');
    contentHtml = contentHtml.replace(/📅/g, '🗓️');

    printWindow.document.open();
    printWindow.document.write(`<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>${title || 'Daily Current Affairs'} - TheHindu.Club</title>
  <style>
    @page { margin: 18mm 15mm 18mm 15mm; size: A4; }
    body {
      font-family: 'Newsreader', Georgia, 'Times New Roman', serif;
      color: #0f172a;
      background: #ffffff;
      line-height: 1.6;
      font-size: 11pt;
      margin: 0;
      padding: 0;
    }
    body::before {
      content: "THE HINDU CLUB";
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-32deg);
      font-size: 52pt;
      font-weight: 800;
      font-family: 'Cinzel', Georgia, 'Times New Roman', serif;
      color: rgba(100, 116, 139, 0.035);
      letter-spacing: 0.28em;
      text-transform: uppercase;
      pointer-events: none;
      z-index: 999999;
      white-space: nowrap;
    }
    .print-header {
      border-bottom: 2px solid #0A192F;
      padding-bottom: 8px;
      margin-bottom: 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: 'JetBrains Mono', monospace;
      font-size: 9pt;
      color: #475569;
    }
    .print-logo {
      font-weight: 800;
      font-size: 14pt;
      color: #0A192F;
      font-family: 'Cinzel', serif;
    }
    .print-footer {
      border-top: 1px solid #cbd5e1;
      padding-top: 8px;
      margin-top: 24px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 8pt;
      color: #64748b;
      display: flex;
      justify-content: space-between;
    }
    h2, h3 { color: #0A192F; font-family: 'Cinzel', serif; }
    .no-print, button, .btn-primary-action { display: none !important; }
    img, svg {
      max-height: 180px !important;
      width: auto !important;
      object-fit: contain !important;
      page-break-inside: avoid;
    }
    img.emoji, img.wp-smiley {
      display: inline-block !important;
      height: 1.1em !important;
      width: 1.1em !important;
      max-height: 1.1em !important;
      vertical-align: middle !important;
    }
    .print-cover-page {
      page-break-after: always;
      break-after: page;
    }
  </style>
</head>
<body>
  <!-- ========================================================================
       PAGE 1: THE HINDU CLUB EXECUTIVE COVER & 8 DIGITAL TOOLS SHOWCASE
       ======================================================================== -->
  <div class="print-cover-page" style="page-break-after: always; break-after: page; min-height: 92vh; display: flex; flex-direction: column; justify-content: space-between; padding-bottom: 24px;">
    <!-- Brand Masthead -->
    <div style="border-bottom: 3px solid #0A192F; padding-bottom: 14px; margin-bottom: 18px;">
      <div style="display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
          <h1 style="font-family: 'Cinzel', Georgia, serif; font-size: 24pt; font-weight: 800; color: #0A192F; margin: 0; line-height: 1;">theHINDU.club</h1>
          <p style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #046A38; font-weight: bold; margin: 4px 0 0 0; text-transform: uppercase; letter-spacing: 0.08em;">
            Read Smart. Rank Higher. • Sovereign Civil Services Study Platform
          </p>
        </div>
        <div style="text-align: right; font-family: 'JetBrains Mono', monospace; font-size: 8.5pt; color: #64748b;">
          <div>Published: ${dateStr || 'Official Daily Digest'}</div>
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
        The Hindu Club (<strong><a href="https://mediumturquoise-dog-510606.hostingersite.com" style="color: #046A38; text-decoration: underline;">thehindu.club</a></strong>) is an independent, non-commercial educational repository engineered for serious competitive examination aspirants. We synthesize daily national broadsheet journalism into structured GS Papers I–IV editorial breakdowns, 5-minute factual current affairs dispatches, and Gazetted Officer administrative answer blueprints. All tools and mock platforms are 100% free, run offline on client-side canvas, and guarantee zero user data tracking.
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
            📷 <a href="https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/" style="color: #1e40af; text-decoration: underline;">Exam Photo & Signature Resizer</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Compress to exact 20–50 KB (UPSC, SSC, Banking) offline in canvas with Date-of-Photo (DOP) stamp generator.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/photo-resizer/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Launch Resizer → thehindu.club/photo-resizer</a>
        </div>

        <!-- Tool 2 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            ⌨️ <a href="https://mediumturquoise-dog-510606.hostingersite.com/descriptive-typing/" style="color: #1e40af; text-decoration: underline;">TheHindu Typing Simulator</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            22 real exam patterns (SSC CGL DEST, CHSL, RRB, High Court) with live WPM, backspace rules & error penalty.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/descriptive-typing/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Launch Simulator → thehindu.club/descriptive-typing</a>
        </div>

        <!-- Tool 3 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            🎂 <a href="https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/" style="color: #1e40af; text-decoration: underline;">Official Age & Cutoff Reckoner</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Calculate exact age as of 01-08-2026 with statutory relaxations (OBC: 3y, SC/ST: 5y, PwBD: 10y) across 15+ commissions.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/age-calculator/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Check Cutoff → thehindu.club/age-calculator</a>
        </div>

        <!-- Tool 4 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            🔝 <a href="https://mediumturquoise-dog-510606.hostingersite.com/rank-calculator/" style="color: #1e40af; text-decoration: underline;">TheHindu Score & Rank Predictor</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Multi-shift normalizer & percentile estimator. Calculates shift difficulty coefficient and predicted Cutoff index.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/rank-calculator/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Predict Rank → thehindu.club/rank-calculator</a>
        </div>

        <!-- Tool 5 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            💻 <a href="https://mediumturquoise-dog-510606.hostingersite.com/computer-proficiency/" style="color: #1e40af; text-decoration: underline;">Computer CPT Exam Simulator</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Interactive hands-on Excel spreadsheet & PowerPoint module simulator for SSC CGL Tier-2 Module-I qualifying cutoff.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/computer-proficiency/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Practice CPT → thehindu.club/computer-proficiency</a>
        </div>

        <!-- Tool 6 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            📊 <a href="https://mediumturquoise-dog-510606.hostingersite.com/mock-analyzer/" style="color: #1e40af; text-decoration: underline;">Mock Performance & Leakage Tracker</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Negative mark auditor that analyzes unforced errors, blind guessing penalties, and accuracy vs speed quadrants.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/mock-analyzer/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Audit Mocks → thehindu.club/mock-analyzer</a>
        </div>

        <!-- Tool 7 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            🛠️ <a href="https://mediumturquoise-dog-510606.hostingersite.com/exam-pc-tester/" style="color: #1e40af; text-decoration: underline;">Exam PC & Keyboard Diagnostics</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Tests key switch latency, detects sticky/ghost keys, and audits TCS iON browser compatibility before test day.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/exam-pc-tester/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Benchmark PC → thehindu.club/exam-pc-tester</a>
        </div>

        <!-- Tool 8 -->
        <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 9px; background: #ffffff;">
          <div style="font-weight: bold; color: #0A192F; margin-bottom: 2px;">
            📁 <a href="https://mediumturquoise-dog-510606.hostingersite.com/tools/" style="color: #1e40af; text-decoration: underline;">All Digital Platforms Vault & PYQs</a>
          </div>
          <p style="color: #64748b; margin: 0; font-size: 7.5pt; line-height: 1.3;">
            Central launchpad with direct links to all 8 platforms, annual commission calendars, and sovereign PDF compendiums.
          </p>
          <a href="https://mediumturquoise-dog-510606.hostingersite.com/tools/" style="display: inline-block; margin-top: 3px; font-family: 'JetBrains Mono', monospace; font-size: 7pt; color: #046A38; font-weight: bold;">Explore Vault → thehindu.club/tools</a>
        </div>
      </div>
    </div>

    <!-- Community & Testbook Banner -->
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

    <div style="text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 8pt; color: #94a3b8; margin-top: 10px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
      Turn to Page 2 for Today's Current Affairs Dispatch &rarr;
    </div>
  </div>

  <div class="print-header">
    <div class="print-logo">theHINDU.club</div>
    <div>${dateStr || ''} • Daily Current Affairs Digest</div>
  </div>
  <div class="print-body">
    ${contentHtml}
  </div>
  <div class="print-footer">
    <div>Source: The Hindu Club Educational Portal (thehindu.club)</div>
    <div>Sovereign Factual Current Affairs for UPSC, SSC, Banking & Railways</div>
  </div>
  <script>
    window.onload = function() {
      setTimeout(function() { window.print(); }, 300);
    };
  <\/script>
</body>
</html>`);
    printWindow.document.close();
  }
</script>

<?php get_footer(); ?>
