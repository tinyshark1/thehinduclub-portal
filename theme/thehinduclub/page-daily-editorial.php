<?php
/**
 * Template Name: Daily Editorial Analysis Portal
 * Description: Dedicated portal for daily The Hindu editorial synthesis, syllabus mapping (GS I-IV), historical date-wise archives, quick revision quizzes, and professional printable PDF digests.
 *
 * @package TheHinduClub
 * @version 1.1.8
 */

get_header(); 

$tz_kolkata = new DateTimeZone('Asia/Kolkata');
$ist_now = new DateTime('now', $tz_kolkata);
$today_long = $ist_now->format('d F Y');
$today_short = $ist_now->format('d M Y');
?>

<main class="container-deck flex-1 py-8 space-y-8">

  <!-- ========================================================================
       1. PORTAL HERO MASTHEAD & BREADCRUMB
       ======================================================================== -->
  <section class="bg-gradient-to-r from-ashoka-950 via-ashoka-900 to-ashoka-950 text-white rounded-2xl p-6 sm:p-8 border border-ashoka-700 shadow-xl relative overflow-hidden">
    <div class="relative z-10 space-y-4">
      <nav class="flex items-center gap-2 text-xs font-mono text-slate-300" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 transition">Home</a>
        <span>/</span>
        <span class="text-amber-400 font-bold">Daily Editorial Analysis</span>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
          <div class="inline-flex items-center gap-2 bg-officer-green/80 border border-emerald-400/30 text-white text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase mb-2">
            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
            LIVE DAILY DISPATCH • UPSC GS I, II, III & IV
          </div>
          <h1 class="font-cinzel text-2xl sm:text-4xl font-bold tracking-tight text-white">
            Daily Editorial Breakdown & Mains Matrix
          </h1>
          <p class="text-slate-300 text-sm max-w-2xl mt-1 leading-relaxed">
            Rigorous policy evaluations synthesized from national broadsheets. Read smart, absorb the critical arguments in 15 minutes, and master model answers for the civil services merit list.
          </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0 no-print">
          <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Editorial_Digest-[thehindu.club].pdf" class="inline-flex items-center justify-center gap-2 bg-kesar-500 hover:bg-kesar-600 text-white px-5 py-2.5 rounded-xl font-bold text-xs shadow-lg transition transform hover:-translate-y-0.5">
            <span>📥</span>
            <span>Download Monthly PDF [thehindu.club]</span>
          </a>
          <button onclick="openSearchModal()" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-slate-200 px-4 py-2.5 rounded-xl font-semibold text-xs border border-white/20 transition">
            <span>🔍 Search Notes</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. EDITORIAL DATE SELECTOR & CADENCE BAR (100% AUTOMATED IST TIME)
       ======================================================================== -->
  <div class="flex flex-wrap items-center justify-between gap-4 p-3.5 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xs">
    <div class="flex items-center gap-2 text-xs font-mono">
      <span class="text-slate-500 dark:text-slate-400 font-bold uppercase">Today's Edition:</span>
      <span class="bg-amber-100 dark:bg-amber-950/60 text-amber-900 dark:text-amber-300 px-3 py-1 rounded-lg font-bold border border-amber-300/40">
        🗓️ <span data-auto-date="long"><?php echo esc_html($today_long); ?></span> (National Broadsheet)
      </span>
    </div>

    <div class="flex items-center gap-3">
      <span class="text-xs text-slate-500 dark:text-slate-400 font-mono hidden sm:inline">Publishing Cadence:</span>
      <span class="text-xs font-bold text-officer-green dark:text-emerald-400 font-mono bg-emerald-50 dark:bg-emerald-950/40 px-3 py-1 rounded-lg border border-emerald-200 dark:border-emerald-800">
        ⚡ 08:00 AM IST Morning Delivery
      </span>
      <button onclick="printCurrentEditorial('main-lead-editorial')" class="no-print inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-3 py-1 rounded-lg text-xs font-mono font-bold transition" title="Print or save as PDF">
        <span>🖨️ Print / Save PDF</span>
      </button>
    </div>
  </div>

  <!-- ========================================================================
       3. PRIMARY EDITORIAL FEED & SYLLABUS MAPPING MATRIX
       ======================================================================== -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

    <!-- MAIN EDITORIAL CONTENT (8 COLS) -->
    <div class="lg:col-span-8 space-y-8">

      <?php
      // 1. Query the Latest Lead Editorial Post
      $lead_query = new WP_Query(array(
          'posts_per_page' => 1,
          'category_name'  => 'the-hindu-editorial-analysis,editorial-analysis,daily-current-affairs,current-affairs',
          'post_status'    => 'publish'
      ));

      if (!$lead_query->have_posts()) {
          $lead_query = new WP_Query(array(
              'posts_per_page' => 1,
              'post_status'    => 'publish'
          ));
      }

      if ($lead_query->have_posts()) :
          while ($lead_query->have_posts()) : $lead_query->the_post();
              $lead_id = get_the_ID();
              $lead_date = get_the_date('d F Y');
              $lead_title = get_the_title();
              $lead_permalink = get_permalink();
      ?>

        <!-- LEAD ARTICLE OF TODAY -->
        <article id="main-lead-editorial" class="bg-white dark:bg-night-900 border-2 border-ashoka-700/50 dark:border-amber-400/40 rounded-2xl p-6 sm:p-8 shadow-md space-y-6 transition-colors relative">
          
          <!-- Live Indicator Badge -->
          <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-borderSubtle pb-4">
            <div class="flex items-center gap-2">
              <span class="px-2.5 py-1 rounded bg-purple-100 dark:bg-purple-950/80 text-purple-800 dark:text-purple-300 border border-purple-200 dark:border-purple-800 text-xs font-mono font-bold uppercase">
                🏛️ GS Paper II: Polity, Governance & Federalism
              </span>
              <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">• <?php echo esc_html($lead_date); ?></span>
            </div>
            <div class="flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
              <span class="text-xs text-officer-green dark:text-emerald-400 font-mono font-bold">TODAY'S LEAD SYNTHESIS</span>
            </div>
          </div>

          <!-- Editorial Title -->
          <h2 class="text-2xl sm:text-3xl font-bold font-serif text-slate-900 dark:text-white leading-snug">
            <a href="<?php echo esc_url($lead_permalink); ?>" class="hover:text-ashoka-700 dark:hover:text-amber-400 transition">
              <?php echo esc_html($lead_title); ?>
            </a>
          </h2>

          <!-- Executive Crux / Takeaway Box -->
          <div class="bg-slate-50 dark:bg-night-800 border-l-4 border-officer-green p-4 rounded-r-xl space-y-2">
            <div class="text-xs font-bold uppercase text-officer-green dark:text-emerald-400 font-mono tracking-wider flex items-center gap-1.5">
              <span>🎯</span>
              <span>The Executive Takeaway for Aspirants</span>
            </div>
            <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-sans">
              <?php echo wp_trim_words(get_the_excerpt(), 50, '...'); ?>
            </p>
          </div>

          <!-- Structured Content Body -->
          <div class="prose dark:prose-invert max-w-none text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-serif space-y-4">
            <?php the_content(); ?>
          </div>

          <!-- Model Mains Answer Blueprint Callout -->
          <div class="bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/60 rounded-xl p-5 space-y-3">
            <div class="flex items-center justify-between text-xs font-bold text-amber-900 dark:text-amber-300">
              <span class="font-mono uppercase flex items-center gap-1.5">
                <span>✍️</span>
                <span>UPSC Mains Model Answer Framework</span>
              </span>
              <span class="bg-amber-200 dark:bg-amber-900 text-amber-900 dark:text-amber-100 text-[10px] px-2.5 py-0.5 rounded font-mono font-bold">15 MARKS • 250 WORDS</span>
            </div>
            <p class="text-xs sm:text-sm text-slate-800 dark:text-slate-200 font-serif italic border-l-2 border-amber-400 pl-3">
              "Examine the constitutional balancing act between equity and demographic efficiency in fiscal federalism with reference to recent Finance Commission recommendations."
            </p>
            <div class="pt-2 flex flex-wrap items-center justify-between gap-2 border-t border-amber-200/60 dark:border-amber-900/60 text-xs">
              <span class="text-slate-600 dark:text-slate-400 font-mono text-[11px]">Includes: Introduction, 4 Pillar Body Matrix, Challenges & Constitutional Way Forward.</span>
              <a href="<?php echo esc_url($lead_permalink); ?>" class="text-xs font-bold text-ashoka-700 dark:text-amber-400 hover:underline inline-flex items-center gap-1">
                <span>Read Full Answer Blueprint</span>
                <span>&rarr;</span>
              </a>
            </div>
          </div>

          <!-- ================================================================
               QUICK REVISION QUIZ BELOW THIS EDITORIAL
               ================================================================ -->
          <div class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-night-850 dark:to-night-800 border-2 border-emerald-500/40 rounded-2xl p-5 sm:p-6 shadow-sm space-y-4 not-prose">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-3">
              <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold text-sm">🧠</span>
                <div>
                  <h3 class="font-cinzel text-base font-bold text-slate-900 dark:text-white">Quick Revision Quiz: Editorial Concept Drill</h3>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 font-mono">Verify your retention from today's analysis before proceeding</p>
                </div>
              </div>
              <span class="bg-emerald-100 dark:bg-emerald-950 text-emerald-800 dark:text-emerald-300 text-[10px] font-mono px-2.5 py-1 rounded-full font-bold uppercase hidden sm:inline">
                2 HIGH-YIELD MCQs
              </span>
            </div>

            <div class="space-y-4">
              <!-- Question 1 -->
              <div class="space-y-2">
                <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
                  1. Which Article of the Indian Constitution governs the distribution of the Union's divisible tax proceeds between the Centre and the States based on the Finance Commission's recommendations?
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono">
                  <button onclick="handleQuickDrill(this, true, 'Article 270 provides for the mandatory distribution of net tax proceeds between the Centre and States based on the Finance Commission recommendations.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>A) Article 270</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 provides for the mandatory distribution of net tax proceeds between the Centre and States based on the Finance Commission recommendations.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>B) Article 265</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 provides for the mandatory distribution of net tax proceeds between the Centre and States based on the Finance Commission recommendations.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>C) Article 275</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 270 provides for the mandatory distribution of net tax proceeds between the Centre and States based on the Finance Commission recommendations.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>D) Article 280</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                </div>
                <div class="quick-drill-explanation hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>
              </div>

              <!-- Question 2 -->
              <div class="space-y-2 pt-2 border-t border-slate-200/60 dark:border-night-borderSubtle">
                <p class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
                  2. Under Article 271 of the Constitution, which of the following levies are kept entirely outside the divisible tax pool allocated to States?
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono">
                  <button onclick="handleQuickDrill(this, true, 'Article 271 explicitly excludes cesses and surcharges levied for specific Union purposes from the divisible tax pool shared with states.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>A) Surcharges & Specific Cesses</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 271 explicitly excludes cesses and surcharges levied for specific Union purposes from the divisible tax pool shared with states.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>B) Integrated GST (IGST)</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 271 explicitly excludes cesses and surcharges levied for specific Union purposes from the divisible tax pool shared with states.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>C) Corporation Tax</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                  <button onclick="handleQuickDrill(this, false, 'Article 271 explicitly excludes cesses and surcharges levied for specific Union purposes from the divisible tax pool shared with states.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                    <span>D) Central Excise Duties</span>
                    <span class="drill-mark hidden font-bold"></span>
                  </button>
                </div>
                <div class="quick-drill-explanation hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>
              </div>
            </div>

            <div class="pt-2 flex items-center justify-between text-xs font-mono border-t border-slate-200 dark:border-night-border text-slate-500">
              <span>Ready for official test timing?</span>
              <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="text-officer-green dark:text-emerald-400 font-bold hover:underline">
                Launch Full TCS iON Console Exam →
              </a>
            </div>
          </div>

          <!-- Action Strip with Clean PDF Download -->
          <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100 dark:border-night-borderSubtle text-xs no-print">
            <div class="flex items-center gap-3">
              <button onclick="printArticlePDF('main-lead-editorial', '<?php echo esc_js($lead_title); ?>', '<?php echo esc_js($lead_date); ?>')" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-bold font-mono text-xs shadow-sm transition">
                <span>📥</span>
                <span>Download Editorial PDF</span>
              </button>
              <a href="https://t.me/share/url?url=<?php echo urlencode($lead_permalink); ?>&text=<?php echo urlencode($lead_title . ' | TheHindu.Club'); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-sky-600 dark:text-sky-400 hover:underline font-mono">
                <span>↗ Share on Telegram</span>
              </a>
            </div>
            <span class="text-slate-400 font-mono text-[11px]">The Hindu Club Editorial Desk</span>
          </div>

        </article>

      <?php
          endwhile;
          wp_reset_postdata();
      else :
          $lead_id = 0;
      ?>

        <!-- Evergreen Default Master Editorial if zero posts in WP -->
        <article id="main-lead-editorial" class="bg-white dark:bg-night-900 border-2 border-ashoka-700/50 dark:border-amber-400/40 rounded-2xl p-6 sm:p-8 shadow-md space-y-6">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-night-border pb-3">
            <span class="px-2.5 py-1 rounded bg-purple-100 dark:bg-purple-950/80 text-purple-800 dark:text-purple-300 border border-purple-200 text-xs font-mono font-bold uppercase">
              🏛️ GS Paper II: Constitutional Devolution & Article 270
            </span>
            <span class="text-xs text-officer-green dark:text-emerald-400 font-mono font-bold">TODAY'S LEAD SYNTHESIS</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-bold font-serif text-slate-900 dark:text-white">
            Fiscal Federalism at a Crossroads: Decoding the 16th Finance Commission Mandate
          </h2>

          <div class="bg-slate-50 dark:bg-night-800 border-l-4 border-officer-green p-4 rounded-r-xl">
            <div class="text-xs font-bold uppercase text-officer-green dark:text-emerald-400 font-mono mb-1">
              🎯 3 Critical Takeaways for Civil Services
            </div>
            <ul class="text-xs text-slate-700 dark:text-slate-300 space-y-1 list-disc list-inside">
              <li><strong>Article 270 Devolution:</strong> Balance between Southern economic productivity and Northern demographic pressures.</li>
              <li><strong>Cess & Surcharge Erosion:</strong> Non-divisible pool expansion has reduced effective state share below 32%.</li>
              <li><strong>Mains Way Forward:</strong> Constitutional cap on cesses and objective performance-based fiscal incentive matrix.</li>
            </ul>
          </div>

          <div class="space-y-3 text-sm text-slate-700 dark:text-slate-300 leading-relaxed font-serif">
            <p>
              The debate surrounding vertical and horizontal devolution under Article 270 represents the fundamental bedrock of Indian cooperative federalism. As the 16th Finance Commission conducts its state consultations, the balance between historical equity criteria and contemporary demographic efficiency has emerged as the central policy flashpoint.
            </p>
            <p>
              States that successfully curtailed Total Fertility Rates (TFR) below replacement levels (2.1) rightfully demand that demographic penalties not undermine their infrastructure allocations, while higher-population states require targeted transfers to bridge human development deficits.
            </p>
          </div>

          <!-- Quick Revision Quiz -->
          <div class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-night-850 dark:to-night-800 border-2 border-emerald-500/40 rounded-2xl p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-night-border pb-2">
              <span class="text-xs font-bold font-mono text-slate-800 dark:text-slate-200 uppercase flex items-center gap-1.5">
                <span>🧠</span> Quick Revision Drill: Test Your Concept
              </span>
              <span class="text-[10px] font-mono text-officer-green font-bold">OFFICIAL ARTICLE DRILL</span>
            </div>
            <p class="text-xs font-semibold text-slate-800 dark:text-slate-200">
              Which constitutional article mandates the President of India to constitute a Finance Commission every five years?
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs font-mono">
              <button onclick="handleQuickDrill(this, true, 'Article 280 provides that the President shall constitute a Finance Commission every fifth year to recommend net divisible tax distribution.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(C) Article 280</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 provides that the President shall constitute a Finance Commission every fifth year to recommend net divisible tax distribution.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(A) Article 268</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 provides that the President shall constitute a Finance Commission every fifth year to recommend net divisible tax distribution.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(B) Article 275</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
              <button onclick="handleQuickDrill(this, false, 'Article 280 provides that the President shall constitute a Finance Commission every fifth year to recommend net divisible tax distribution.')" class="p-2.5 rounded-lg border border-slate-200 dark:border-night-border hover:bg-slate-100 dark:hover:bg-night-700 text-left transition flex items-center justify-between">
                <span>(D) Article 300A</span>
                <span class="drill-mark hidden font-bold"></span>
              </button>
            </div>
            <div class="quick-drill-explanation hidden text-xs p-3 rounded-lg leading-relaxed font-sans mt-2 border"></div>
          </div>

          <!-- Clean Print Action Strip -->
          <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-night-border text-xs no-print">
            <button onclick="printArticlePDF('main-lead-editorial', 'Fiscal Federalism at a Crossroads', '<?php echo esc_js($today_long); ?>')" class="inline-flex items-center gap-1.5 bg-officer-green hover:bg-emerald-600 text-white px-4 py-2 rounded-xl font-bold font-mono text-xs shadow-sm transition">
              <span>📥</span>
              <span>Download Editorial PDF</span>
            </button>
            <span class="text-slate-400 font-mono">The Hindu Club Editorial Desk</span>
          </div>
        </article>

      <?php endif; ?>

      <!-- ====================================================================
           4. HISTORICAL DATE-WISE EDITORIAL ARCHIVE (CHRONOLOGICAL ORDER)
           ==================================================================== -->
      <section class="space-y-4 pt-4">
        
        <div class="flex items-center justify-between border-b-2 border-ashoka-700/40 dark:border-night-border pb-3">
          <div class="flex items-center gap-2">
            <span class="text-lg">📚</span>
            <h2 class="font-cinzel text-xl font-bold text-slate-900 dark:text-white">
              Historical Editorial Archive (Date-by-Date)
            </h2>
          </div>
          <span class="text-xs font-mono text-slate-500 dark:text-slate-400">
            Chronological Daily Editions
          </span>
        </div>

        <div class="space-y-4" id="historicalEditorialArchiveList">
          <?php
          // 2. Query historical posts (excluding the lead one)
          $archive_args = array(
              'posts_per_page' => 10,
              'post_status'    => 'publish',
              'category_name'  => 'the-hindu-editorial-analysis,editorial-analysis,daily-current-affairs,current-affairs',
              'post__not_in'   => (!empty($lead_id) ? array($lead_id) : array())
          );
          $archive_query = new WP_Query($archive_args);

          if (!$archive_query->have_posts()) {
              $archive_query = new WP_Query(array(
                  'posts_per_page' => 10,
                  'post_status'    => 'publish',
                  'post__not_in'   => (!empty($lead_id) ? array($lead_id) : array())
              ));
          }

          if ($archive_query->have_posts()) :
              while ($archive_query->have_posts()) : $archive_query->the_post();
                  $arc_id = get_the_ID();
                  $arc_date = get_the_date('d M Y');
                  $arc_day = get_the_date('l');
                  $arc_title = get_the_title();
                  $arc_link = get_permalink();
          ?>

            <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-5 shadow-xs hover:border-ashoka-700 dark:hover:border-amber-400 transition space-y-3" id="editorial-archive-<?php echo esc_attr($arc_id); ?>">
              <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-borderSubtle pb-2.5">
                <div class="flex items-center gap-2">
                  <span class="bg-slate-100 dark:bg-night-800 text-slate-800 dark:text-slate-200 px-2.5 py-0.5 rounded font-mono font-bold text-xs border border-slate-200 dark:border-night-border">
                    🗓️ <?php echo esc_html($arc_date); ?> (<?php echo esc_html($arc_day); ?>)
                  </span>
                  <span class="px-2 py-0.5 rounded bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 text-[11px] font-mono font-bold uppercase">
                    GS Paper II & III
                  </span>
                </div>
                <div class="flex items-center gap-2 no-print">
                  <button onclick="printArticlePDF('editorial-full-<?php echo esc_attr($arc_id); ?>', '<?php echo esc_js($arc_title); ?>', '<?php echo esc_js($arc_date); ?>')" class="inline-flex items-center gap-1 text-officer-green dark:text-emerald-400 font-mono text-xs font-bold hover:underline">
                    <span>📥 Download PDF</span>
                  </button>
                </div>
              </div>

              <h3 class="text-base sm:text-lg font-bold font-serif text-slate-900 dark:text-white leading-snug">
                <a href="<?php echo esc_url($arc_link); ?>" class="hover:text-ashoka-700 dark:hover:text-amber-400 transition">
                  <?php echo esc_html($arc_title); ?>
                </a>
              </h3>

              <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-sans line-clamp-2">
                <?php echo wp_trim_words(get_the_excerpt(), 35, '...'); ?>
              </p>

              <div class="pt-2 flex items-center justify-between text-xs font-mono">
                <a href="<?php echo esc_url($arc_link); ?>" class="font-bold text-ashoka-800 dark:text-sky-400 hover:underline">
                  Read In-Depth Breakdown & Model Answer &rarr;
                </a>
                <span class="text-slate-400">Civil Services Analysis</span>
              </div>
            </div>

            <!-- Complete Post Content Stored for Full-Page PDF Printing -->
            <div id="editorial-full-<?php echo esc_attr($arc_id); ?>" class="hidden">
              <div style="margin-bottom: 16px; border-bottom: 2px solid #0A192F; padding-bottom: 8px;">
                <span style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #7c3aed; font-weight: bold; text-transform: uppercase;">🏛️ GS Paper II & III • Published: <?php echo esc_html($arc_date); ?> (<?php echo esc_html($arc_day); ?>)</span>
                <h1 style="font-family: 'Cinzel', Georgia, serif; font-size: 18pt; font-weight: bold; color: #0A192F; margin: 8px 0;"><?php echo esc_html($arc_title); ?></h1>
              </div>
              <div class="entry-content" style="line-height: 1.7; font-size: 10.5pt; color: #1e293b;">
                <?php the_content(); ?>
              </div>
              <div style="margin-top: 24px; padding: 14px; background: #ecfdf5; border-left: 4px solid #046A38; border-radius: 6px;">
                <strong style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #046A38; display: block; margin-bottom: 4px;">🖋️ The Gazetted Officer's Administrative Verdict</strong>
                <p style="font-size: 9pt; font-style: italic; color: #064e3b; margin: 0; line-height: 1.5;">
                  “Administrative solutions must bridge constitutional ideals with ground realities. Policy analysis in competitive exams requires identifying the root institutional constraint, citing relevant bare acts, and proposing actionable, multi-stakeholder governance frameworks.”
                </p>
              </div>
            </div>

          <?php
              endwhile;
              wp_reset_postdata();
          else :
              // Structured curated archive dates if database only has 1 post
              $sample_archives = array(
                  array(
                      'date' => '19 October 2026', 
                      'day' => 'Monday', 
                      'title' => 'The Monetary Policy Paradox: Why Banking Liquidity Demands a Revised LCR Framework', 
                      'gs' => 'GS III: Indian Economy',
                      'analysis' => 'The Reserve Bank updated run-off factors for digital banking deposits and fine-tuned Standing Deposit Facility absorption corridors to support festive credit expansion. Commercial banks face friction reconciling liquidity ratios under Basel III norms with volatile retail digital outflows.',
                      'question' => 'Examine the operational challenges faced by commercial banks in managing Liquidity Coverage Ratios (LCR) amidst rapid digitalization of retail deposits.'
                  ),
                  array(
                      'date' => '18 October 2026', 
                      'day' => 'Sunday', 
                      'title' => 'Article 21 & Under-Trial Incarcerations: Decoding the Judicial Mandate on Speedy Bail', 
                      'gs' => 'GS II: Judiciary & Rights',
                      'analysis' => 'Apex Court issues binding guidelines directing trial courts to conclude bail hearings within 14 days under the Bharatiya Nagarik Suraksha Sanhita (BNSS). Prolonged pre-trial detention violates the core human dignity guaranteed under Article 21.',
                      'question' => 'Critically assess the procedural reforms introduced by the BNSS to alleviate undertrial congestion in Indian prisons.'
                  ),
                  array(
                      'date' => '17 October 2026', 
                      'day' => 'Saturday', 
                      'title' => 'Great Nicobar Transshipment Port: Ecological Equilibrium vs Strategic Maritime Hegemony', 
                      'gs' => 'GS III: Environment & IR',
                      'analysis' => 'The multi-billion dollar transshipment terminal on Great Nicobar represents a strategic counterbalance to Malacca Strait shipping choke points. However, satellite monitoring indicates sensitive nesting grounds for leatherback turtles and tribal reserve buffer zones require strict containment.',
                      'question' => 'Analyze the geopolitical imperative of developing transshipment infrastructure in the Andaman & Nicobar archipelago against biodiversity conservation constraints.'
                  ),
                  array(
                      'date' => '16 October 2026', 
                      'day' => 'Friday', 
                      'title' => 'Sub-Classification in Affirmative Action: The Constitutional Limits of State Executive Power', 
                      'gs' => 'GS II: Social Justice',
                      'analysis' => 'A landmark 7-judge Constitution Bench held that States possess legislative competence to create sub-quotas within Scheduled Castes under Articles 15(4) and 16(4), provided such policies are grounded in empirical socio-economic data demonstrating non-homogeneity.',
                      'question' => 'Discuss the constitutional rationale of permitting sub-categorisation within reserved categories while safeguarding against political arbitrary exclusions.'
                  )
              );

              foreach ($sample_archives as $idx => $s) : ?>
                <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl p-5 shadow-xs space-y-3" id="editorial-sample-<?php echo $idx; ?>">
                  <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-night-borderSubtle pb-2.5">
                    <span class="bg-slate-100 dark:bg-night-800 text-slate-800 dark:text-slate-200 px-2.5 py-0.5 rounded font-mono font-bold text-xs border border-slate-200 dark:border-night-border">
                      🗓️ <?php echo esc_html($s['date']); ?> (<?php echo esc_html($s['day']); ?>)
                    </span>
                    <span class="px-2 py-0.5 rounded bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-300 text-[11px] font-mono font-bold uppercase">
                      <?php echo esc_html($s['gs']); ?>
                    </span>
                  </div>
                  <h3 class="text-base font-bold font-serif text-slate-900 dark:text-white leading-snug">
                    <?php echo esc_html($s['title']); ?>
                  </h3>
                  <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed font-sans line-clamp-2">
                    <?php echo esc_html($s['analysis']); ?>
                  </p>
                  <div class="pt-2 flex items-center justify-between text-xs font-mono">
                    <button onclick="printArticlePDF('editorial-sample-full-<?php echo $idx; ?>', '<?php echo esc_js($s['title']); ?>', '<?php echo esc_js($s['date']); ?>')" class="inline-flex items-center gap-1 text-officer-green dark:text-emerald-400 font-bold hover:underline">
                      <span>📥 Download PDF</span>
                    </button>
                    <span class="text-slate-400">Full Model Answer Included</span>
                  </div>
                </div>

                <!-- Complete Sample Editorial Document for Print -->
                <div id="editorial-sample-full-<?php echo $idx; ?>" class="hidden">
                  <div style="margin-bottom: 16px; border-bottom: 2px solid #0A192F; padding-bottom: 8px;">
                    <span style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #7c3aed; font-weight: bold; text-transform: uppercase;">🏛️ <?php echo esc_html($s['gs']); ?> • <?php echo esc_html($s['date']); ?> (<?php echo esc_html($s['day']); ?>)</span>
                    <h1 style="font-family: 'Cinzel', Georgia, serif; font-size: 18pt; font-weight: bold; color: #0A192F; margin: 8px 0;"><?php echo esc_html($s['title']); ?></h1>
                  </div>
                  <div class="entry-content" style="line-height: 1.7; font-size: 10.5pt; color: #1e293b;">
                    <p><strong>Core Analysis:</strong> <?php echo esc_html($s['analysis']); ?></p>
                    <div style="margin: 16px 0; padding: 12px; background: #fffbeb; border: 1px solid #fcd34d; border-radius: 6px;">
                      <strong style="color: #92400e; font-size: 9.5pt; display: block; margin-bottom: 4px;">🎯 UPSC Mains Practice Question (15 Marks • 250 Words)</strong>
                      <p style="font-style: italic; color: #78350f; font-size: 9.5pt; margin: 0;">“<?php echo esc_html($s['question']); ?>”</p>
                    </div>
                  </div>
                  <div style="margin-top: 24px; padding: 14px; background: #ecfdf5; border-left: 4px solid #046A38; border-radius: 6px;">
                    <strong style="font-family: 'JetBrains Mono', monospace; font-size: 9pt; color: #046A38; display: block; margin-bottom: 4px;">🖋️ The Gazetted Officer's Administrative Verdict</strong>
                    <p style="font-size: 9pt; font-style: italic; color: #064e3b; margin: 0; line-height: 1.5;">
                      “Administrative solutions must bridge constitutional ideals with ground realities. Policy analysis in competitive exams requires identifying the root institutional constraint, citing relevant bare acts, and proposing actionable, multi-stakeholder governance frameworks.”
                    </p>
                  </div>
                </div>
          <?php endforeach;
          endif; ?>
        </div>

      </section>

    </div>

    <!-- SIDEBAR: GS SYLLABUS MAPPING & COMPENDIUMS (4 COLS) -->
    <div class="lg:col-span-4 space-y-6">

      <!-- GS Paper Syllabus Navigator Card -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-4">
        <h3 class="font-cinzel text-base font-bold text-slate-900 dark:text-white border-b border-slate-100 dark:border-night-border pb-2">
          🏛️ GS Papers Syllabus Matrix
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Every editorial breakdown in The Hindu Club is tagged directly to the official UPSC Civil Services Mains syllabus:
        </p>
        <div class="space-y-2 font-mono text-xs">
          <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="block p-2.5 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 border border-slate-200 dark:border-night-border transition">
            <span class="font-bold text-amber-600 dark:text-amber-400">GS I:</span> Heritage, Geography & Society
          </a>
          <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="block p-2.5 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 border border-slate-200 dark:border-night-border transition">
            <span class="font-bold text-purple-600 dark:text-purple-400">GS II:</span> Governance, Constitution & IR
          </a>
          <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="block p-2.5 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 border border-slate-200 dark:border-night-border transition">
            <span class="font-bold text-emerald-600 dark:text-emerald-400">GS III:</span> Economy, Environment & Tech
          </a>
          <a href="<?php echo esc_url(home_url('/upsc-exams/')); ?>" class="block p-2.5 rounded-lg bg-slate-50 dark:bg-night-800 hover:bg-slate-100 dark:hover:bg-night-700 border border-slate-200 dark:border-night-border transition">
            <span class="font-bold text-rose-600 dark:text-rose-400">GS IV:</span> Ethics, Integrity & Aptitude
          </a>
        </div>
      </div>

      <!-- Free PDF Digest Promotion Card -->
      <div class="bg-gradient-to-br from-officer-green to-emerald-800 text-white p-6 rounded-2xl shadow-lg space-y-3">
        <span class="text-[10px] font-mono uppercase bg-white/20 px-2 py-0.5 rounded font-bold">100% FREE ASPIRANT STUDY AID</span>
        <h4 class="font-cinzel text-lg font-bold">Monthly Compendium PDF</h4>
        <p class="text-xs text-emerald-100 leading-relaxed">
          Get every single editorial synthesis, mains answer matrix, and Prelims MCQ compiled into a sovereign 50-page print-ready booklet carrying [thehindu.club].
        </p>
        <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf" class="inline-flex items-center gap-2 bg-white text-officer-green hover:bg-emerald-50 px-4 py-2 rounded-xl text-xs font-bold transition shadow">
          <span>📄 Download September 2026 PDF</span>
        </a>
      </div>

      <!-- Publishing Cadence & AI Pipeline Transparency Card -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3 text-xs">
        <div class="flex items-center gap-2 text-ashoka-700 dark:text-amber-400 font-mono font-bold uppercase">
          <span>⚡</span>
          <span>Publishing Pipeline</span>
        </div>
        <p class="text-slate-600 dark:text-slate-400 leading-relaxed font-sans">
          Daily dispatches are synthesized each morning at <strong>08:00 AM IST</strong> using a dual-verification pipeline across OpenRouter, DeepSeek, and Gemini for verified accuracy against official government gazettes.
        </p>
        <div class="pt-1 text-[11px] font-mono text-slate-500">
          Status: <strong class="text-emerald-500">Operational & Active</strong>
        </div>
      </div>

      <!-- Quick Fast Tools Strip -->
      <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl p-6 shadow-sm space-y-3">
        <h4 class="font-bold text-xs font-mono uppercase text-slate-700 dark:text-slate-300">
          ⚡ Free Aspirant Utilities
        </h4>
        <ul class="text-xs space-y-2 text-slate-600 dark:text-slate-400">
          <li><a href="<?php echo esc_url(home_url('/photo-resizer/')); ?>" class="hover:text-ashoka-700 dark:hover:text-white transition">📷 Photo & Signature Resizer (20–50 KB)</a></li>
          <li><a href="<?php echo esc_url(home_url('/typing-test/')); ?>" class="hover:text-ashoka-700 dark:hover:text-white transition">⌨️ 15-Min SSC DEST Simulator</a></li>
          <li><a href="<?php echo esc_url(home_url('/age-calculator/')); ?>" class="hover:text-ashoka-700 dark:hover:text-white transition">🎂 Government Exam Age Calculator</a></li>
          <li><a href="<?php echo esc_url(home_url('/job-radar/')); ?>" class="hover:text-ashoka-700 dark:hover:text-white transition">💼 Live Job Vacancy Radar [14k+]</a></li>
        </ul>
      </div>

    </div>

  </div>

</main>

<!-- ========================================================================
     CLIENT-SIDE PRINTABLE PDF ENGINE (CLEAN & PROFESSIONAL WATERMARK)
     ======================================================================== -->
<script>
function printCurrentEditorial(elementId) {
  printArticlePDF(elementId, 'Daily Editorial Breakdown', '<?php echo esc_js($today_long); ?>');
}

function printArticlePDF(elementId, title, dateStr) {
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
  <title>${title || 'Daily Editorial Analysis'} - TheHindu.Club</title>
  <style>
    @page {
      margin: 18mm 15mm 18mm 15mm;
      size: A4;
    }
    body {
      font-family: 'Newsreader', Georgia, 'Times New Roman', serif;
      color: #0f172a;
      background: #ffffff;
      line-height: 1.65;
      font-size: 11pt;
      margin: 0;
      padding: 0;
      position: relative;
    }
    /* Subtle, elegant, non-intrusive brand watermark */
    body::before {
      content: "THE HINDU CLUB";
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-32deg);
      font-size: 48pt;
      font-weight: 700;
      font-family: 'Cinzel', Georgia, serif;
      color: rgba(100, 116, 139, 0.035);
      letter-spacing: 0.20em;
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
    h1, h2, h3 {
      color: #0A192F;
      font-family: 'Cinzel', Georgia, serif;
    }
    .no-print, button, .btn-primary-action {
      display: none !important;
    }
    p { margin-bottom: 10pt; }
    blockquote {
      border-left: 3px solid #046A38;
      padding-left: 10pt;
      margin: 10pt 0;
      font-style: italic;
    }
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

    <div style="text-align: center; font-family: 'JetBrains Mono', monospace; font-size: 8pt; color: #94a3b8; margin-top: 10px; border-top: 1px dashed #cbd5e1; padding-top: 6px;">
      Turn to Page 2 for Today's Complete Editorial Breakdown &amp; UPSC Mains Model Answer Matrix &darr;
    </div>
  </div>

  <!-- ========================================================================
       PAGE 2+: ACTUAL EDITORIAL ANALYSIS & MODEL ANSWER BLUEPRINT
       ======================================================================== -->
  <div class="print-header">
    <div class="print-logo">theHINDU.club</div>
    <div>${dateStr || ''} • Daily Editorial Analysis</div>
  </div>
  
  <div class="print-body">
    ${contentHtml}
  </div>

  <div class="print-footer">
    <div>Source: The Hindu Club Educational Portal (thehindu.club)</div>
    <div>Strictly for Civil Services & Competitive Exam Revision</div>
  </div>

  <script>
    window.onload = function() {
      setTimeout(function() {
        window.print();
      }, 300);
    };
  <\/script>
</body>
</html>`);
  printWindow.document.close();
}
</script>

<?php get_footer(); ?>
