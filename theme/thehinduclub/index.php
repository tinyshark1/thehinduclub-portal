<?php
/**
 * The Hindu Club Master Index Template
 *
 * Editorial-First Architecture (UX-1b)
 * Order:
 * 1. Header (UX-1a 5-item nav + search)
 * 2. Hero: "Today's Reading Plan" (Must Read + Skip Today)
 * 3. Stream Filter Chips (All, UPSC, SSC, State PSC, Banking)
 * 4. Latest Editorial Analyses (6 Stream-Responsive Compact Cards)
 * 5. Practice Strip (Daily Quiz, CBT Mocks, Tools Hub)
 * 6. Footer (PDFs, Community, Telegram, Legal)
 *
 * @package TheHinduClub
 * @version 2.4.0
 */

get_header();

// ============================================================================
// 1. DATA GATHERING: TODAY'S READING PLAN (FLAGSHIP)
// ============================================================================
$tz_kolkata = new DateTimeZone('Asia/Kolkata');
$today_ist  = new DateTime('now', $tz_kolkata);
$today_ymd  = $today_ist->format('Y-m-d');

// Query latest What to Read roadmap post
$wtr_query = new WP_Query(array(
    'posts_per_page' => 1,
    'category_name'  => 'what-to-read,what-to-read-in-the-hindu',
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC'
));

if (!$wtr_query->have_posts()) {
    $wtr_query = new WP_Query(array(
        'posts_per_page' => 1,
        's'              => 'What to Read in The Hindu Today',
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC'
    ));
}

$wtr_is_today   = false;
$wtr_date_label = $today_ist->format('d M Y');
$wtr_link       = home_url('/editorial-analysis/');
$read_items     = array();
$skip_items     = array();
$show_roadmap_card = false;

$wtr_show_card   = false;
$wtr_badge_label = '';

if ($wtr_query->have_posts()) {
    $wtr_post = $wtr_query->posts[0];
    $post_dt  = new DateTime($wtr_post->post_date, $tz_kolkata);

    // Calculate calendar day difference
    $today_midnight = new DateTime($today_ist->format('Y-m-d 00:00:00'), $tz_kolkata);
    $post_midnight  = new DateTime($post_dt->format('Y-m-d 00:00:00'), $tz_kolkata);
    $diff_days = (int) $post_midnight->diff($today_midnight)->format('%r%a');

    $wtr_date_label = $post_dt->format('d M Y');
    $wtr_link       = get_permalink($wtr_post->ID);

    if ($diff_days === 0) {
        $wtr_badge_label = "Today";
        $wtr_show_card   = true;
    } elseif ($diff_days === 1) {
        $wtr_badge_label = "Yesterday";
        $wtr_show_card   = true;
    } elseif ($diff_days <= 2 && $diff_days >= 0) {
        $wtr_badge_label = "Latest: " . $wtr_date_label;
        $wtr_show_card   = true;
    } else {
        // Hide card if post is more than 2 days old
        $wtr_show_card   = false;
    }
    $show_roadmap_card = $wtr_show_card;

    $meta_read = get_post_meta($wtr_post->ID, 'thc_read_items', true);
    $meta_skip = get_post_meta($wtr_post->ID, 'thc_skip_items', true);

    if (!empty($meta_read)) {
        $decoded = json_decode($meta_read, true);
        if (is_array($decoded)) $read_items = $decoded;
    }
    if (!empty($meta_skip)) {
        $decoded = json_decode($meta_skip, true);
        if (is_array($decoded)) $skip_items = $decoded;
    }
} else {
    // Fallback if no post yet
    $wtr_badge_label = "Today";
    $wtr_show_card   = true;
}

// Resilient default items when meta is not yet seeded
if (empty($read_items)) {
    $read_items = array(
        array(
            'title'    => '16th Finance Commission: Tax Devolution & Fiscal Federalism',
            'paper'    => 'GS-II / GS-III',
            'duration' => '12m',
            'why'      => 'Article 270 sharing formula, cess/surcharge expansion, and state fiscal space.'
        ),
        array(
            'title'    => 'Supreme Court Bail Directives: Personal Liberty under Article 21',
            'paper'    => 'GS-II Polity',
            'duration' => '10m',
            'why'      => 'Bail as rule vs jail as exception, undertrial overcrowding, and Section 436A.'
        ),
        array(
            'title'    => 'National Green Hydrogen Mission: SIGHT Program & Decarbonization',
            'paper'    => 'GS-III Ecology',
            'duration' => '8m',
            'why'      => 'Electrolyser domestic manufacturing incentives and net-zero 2070 roadmap.'
        ),
        array(
            'title'    => 'India-EFTA Trade Agreement: Investment Guarantees & IPR Norms',
            'paper'    => 'GS-II IR',
            'duration' => '9m',
            'why'      => '$100 Billion foreign direct investment commitment over 15 years.'
        )
    );
}

if (empty($skip_items)) {
    $skip_items = array(
        array(
            'title'  => 'Party political rallies, seat-sharing rhetoric & poll mudslinging',
            'reason' => 'Zero syllabus yield; purely partisan campaign noise.'
        ),
        array(
            'title'  => 'Domestic cricket commentaries & routine sporting scorecards',
            'reason' => 'Non-statutory news; outside competitive examination syllabus.'
        ),
        array(
            'title'  => 'City crime briefs, traffic diversions & local municipal hearings',
            'reason' => 'Localized administrative trivia with zero national policy relevance.'
        ),
        array(
            'title'  => 'Celebrity lifestyle interviews & entertainment industry reports',
            'reason' => 'Commercial feature content; skip completely.'
        )
    );
}
?>

<main class="container-deck flex-1 py-5 space-y-6" id="primaryContent">

  <!-- ========================================================================
       2. TODAY'S READING PLAN (HERO — FULL WIDTH FLAGSHIP COMPONENT)
       ======================================================================== -->
  <?php if ($wtr_show_card): ?>
  <section class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-sm transition-colors" id="todaysReadingPlan">

    <!-- Hero Header Strip -->
    <div class="bg-gradient-to-r from-ashoka-900 via-ashoka-800 to-ashoka-900 dark:from-night-950 dark:via-night-900 dark:to-night-950 text-white p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-ashoka-700 dark:border-night-border">
      <div>
        <div class="flex items-center gap-2 mb-1">
          <span class="inline-flex items-center gap-1.5 bg-officer-green text-white px-2.5 py-0.5 rounded text-xs font-bold font-sans">
            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
            <span><?php echo esc_html($wtr_badge_label); ?></span><!-- YESTERDAY'S ROADMAP (LATEST) -->
          </span>
          <span class="text-xs text-slate-300 font-sans">• <?php echo esc_html($wtr_date_label); ?></span>
          <span class="text-xs text-amber-300 font-sans font-bold">• ≈45 min</span>
        </div>
        <h1 class="text-base sm:text-lg md:text-xl font-bold tracking-tight font-serif text-white break-words">
          What to Read &amp; What to Skip in The Hindu Today
        </h1>
        <p class="text-xs text-slate-300 mt-0.5 hidden sm:block">
          Syllabus-mapped editorial breakdown for UPSC CSE, State PSC, SSC &amp; Banking aspirants.
        </p>
      </div>

      <div class="shrink-0">
        <a href="<?php echo esc_url($wtr_link); ?>" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold px-4 py-2 rounded-xl text-xs shadow-sm transition">
          <span>Open Full Reading Plan</span>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
      </div>
    </div>

    <!-- Dual Column Grid: Must Read (Left) vs Skip Today (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-200 dark:divide-night-border">

      <!-- MUST READ ARTICLES (7 COLS) -->
      <div class="lg:col-span-7 p-4 sm:p-5 space-y-3">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-night-borderSubtle">
          <div class="flex items-center gap-2">
            <span class="text-emerald-600 dark:text-emerald-400 text-sm font-bold">📖 MUST READ TODAY</span>
            <span class="text-xs font-sans text-slate-500 dark:text-slate-400">(<?php echo count($read_items); ?> High-Yield Articles)</span>
          </div>
          <span class="text-[13px] font-sans text-officer-green dark:text-emerald-400 font-bold">Exam Relevance</span>
        </div>

        <div class="space-y-2.5">
          <?php foreach ($read_items as $item): ?>
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-night-800/60 border border-slate-200/80 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400/50 transition">
              <div class="flex items-start justify-between gap-2 mb-1">
                <h2 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                  <?php echo esc_html($item['title'] ?? ''); ?>
                </h2>
                <div class="flex items-center gap-1.5 shrink-0">
                  <span class="bg-ashoka-100 dark:bg-night-700 text-ashoka-800 dark:text-amber-300 text-xs font-sans px-2.5 py-0.5 rounded font-bold">
                    <?php echo esc_html($item['paper'] ?? 'GS'); ?>
                  </span>
                  <?php if (!empty($item['duration'])): ?>
                    <span class="text-[13px] text-slate-600 dark:text-slate-300 font-sans font-medium"><?php echo esc_html($item['duration']); ?></span>
                  <?php endif; ?>
                </div>
              </div>
              <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                <?php echo esc_html($item['why'] ?? ''); ?>
              </p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- SKIP TODAY ARTICLES (5 COLS) -->
      <div class="lg:col-span-5 p-4 sm:p-5 space-y-3 bg-slate-50/50 dark:bg-night-950/40">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-night-borderSubtle">
          <div class="flex items-center gap-2">
            <span class="text-rose-600 dark:text-rose-400 text-sm font-bold">⏩ SKIP TODAY</span>
            <span class="text-xs font-sans text-slate-500 dark:text-slate-400">(Save 90+ Minutes)</span>
          </div>
          <span class="text-[13px] font-sans font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/60 px-2 py-0.5 rounded border border-rose-200 dark:border-rose-900/50">Filter Out</span>
        </div>

        <div class="space-y-2">
          <?php foreach ($skip_items as $skip): ?>
            <div class="p-2.5 rounded-lg border border-dashed border-rose-200 dark:border-rose-900/40 bg-white dark:bg-night-900 text-xs">
              <div class="flex items-start gap-2">
                <span class="text-rose-500 shrink-0 mt-0.5 text-xs">✕</span>
                <div>
                  <strong class="text-slate-800 dark:text-slate-200 block text-xs">
                    Skip today: <?php echo esc_html($skip['title'] ?? ''); ?>
                  </strong>
                  <span class="text-[11px] text-slate-500 dark:text-slate-400 leading-normal block mt-0.5">
                    Reason: <?php echo esc_html($skip['reason'] ?? ''); ?>
                  </span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/40 text-[11px] text-amber-900 dark:text-amber-200 leading-relaxed font-sans">
          <strong>Aspirant Golden Rule:</strong> The Hindu broadsheet contains ~120,000 words. A ranker reads only ~18,000 words (the editorials and national policy columns).
        </div>
      </div>

    </div>
  </section>
<?php else: ?>
  <section class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-2xl shadow-sm p-4 sm:p-6 transition-colors" id="homeHeroDeck">
    <div class="flex items-center gap-2 mb-2">
      <span class="inline-flex items-center gap-1.5 bg-officer-green text-white px-2.5 py-0.5 rounded text-xs font-bold font-sans">
        <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
        <span>DAILY EDITORIAL DESK</span>
      </span>
      <span class="text-xs text-slate-500 dark:text-slate-400 font-sans">• <?php echo esc_html(wp_date('d F Y')); ?></span>
    </div>
    <h1 class="text-lg sm:text-xl md:text-2xl font-bold tracking-tight font-serif text-slate-900 dark:text-white break-words">
      Daily Editorial Analysis &amp; Current Affairs for Civil Services &amp; Competitive Exams
    </h1>
    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1 max-w-3xl leading-relaxed">
      Syllabus-mapped editorial breakdown, GS Papers I–IV synthesis, Prelims factsheets, and sovereign answer frameworks for UPSC CSE, State PSC, SSC &amp; Banking aspirants.
    </p>
  </section>
<?php endif; ?>

  <!-- ========================================================================
       3. STREAM FILTER CHIPS: [ALL] [UPSC] [SSC] [STATE PSC] [BANKING]
       ======================================================================== -->
  <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1 border-b border-slate-200 dark:border-night-border" id="streamFilterSection">
    <div>
      <h2 class="text-xs font-sans uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">
        Syllabus Filter
      </h2>
      <p class="text-sm font-bold text-slate-900 dark:text-white" id="streamFilterHeadline">
        Target Examination Feed
      </p>
    </div>

    <!-- 5 Stream Filter Chips (Reuses existing stream filter + localStorage) -->
    <div class="inline-flex max-w-full p-1 bg-slate-100 dark:bg-night-800 rounded-xl border border-slate-200 dark:border-night-border text-xs font-bold gap-1 overflow-x-auto whitespace-nowrap" id="examTabs" role="tablist">
      <button type="button" onclick="switchStreamFilter('all')" class="tab-btn-pill active" id="chip-all" role="tab" aria-selected="true">🌟 All Streams</button>
      <button type="button" onclick="switchStreamFilter('upsc')" class="tab-btn-pill" id="chip-upsc" role="tab" aria-selected="false">🏛️ UPSC CSE</button>
      <button type="button" onclick="switchStreamFilter('ssc')" class="tab-btn-pill" id="chip-ssc" role="tab" aria-selected="false">⚡ SSC CGL</button>
      <button type="button" onclick="switchStreamFilter('state-psc')" class="tab-btn-pill" id="chip-state-psc" role="tab" aria-selected="false">🏛️ State PSC</button>
      <button type="button" onclick="switchStreamFilter('banking')" class="tab-btn-pill" id="chip-banking" role="tab" aria-selected="false">🏦 Banking (IBPS/SBI)</button>
    </div>
  </section>

  <!-- ========================================================================
       4. LATEST EDITORIAL ANALYSES: 6 STREAM-RESPONSIVE COMPACT CARDS
       ======================================================================== -->
  <section class="space-y-4" id="editorialFeedSection">
    <div class="flex items-center justify-between">
      <h2 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <span>📰 Latest Editorial Analyses</span>
        <span class="text-xs font-normal text-slate-500 font-sans" id="streamFeedCounter">(Showing 6 In-Depth Analyses)</span>
      </h2>
      <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="text-xs font-bold text-ashoka-700 dark:text-sky-400 hover:underline flex items-center gap-1 font-sans">
        <span>All Editorials</span>
        <span>&rarr;</span>
      </a>
    </div>

    <?php
    $editorials_query = new WP_Query(array(
        'posts_per_page' => 6,
        'category_name'  => 'the-hindu-analysis,the-hindu-editorial-analysis,editorial-analysis,daily-current-affairs,current-affairs,upsc-daily-dose,for-upsc-ias-preparation',
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC'
    ));

    if (!$editorials_query->have_posts()) {
        $editorials_query = new WP_Query(array(
            'posts_per_page' => 6,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC'
        ));
    }
    ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="editorialCardsGrid">
      <?php if ($editorials_query->have_posts()): ?>
        <?php
        $card_idx = 0;
        while ($editorials_query->have_posts()): $editorials_query->the_post();
          $card_idx++;
          $post_id = get_the_ID();
          $post_categories = get_the_category();
          $cat_slugs = !empty($post_categories) ? wp_list_pluck($post_categories, 'slug') : array();
          $cat_slugs_str = implode(' ', $cat_slugs);

          // Assign syllabus tags based on title/category
          $title_lower = strtolower(get_the_title());
          $stream_tag = 'GS-II / GS-III';
          $stream_attr = 'all upsc';

          if (strpos($title_lower, 'judiciary') !== false || strpos($title_lower, 'court') !== false || strpos($title_lower, 'constitution') !== false || strpos($title_lower, 'bail') !== false) {
              $stream_tag = 'GS-II Polity';
              $stream_attr = 'all upsc';
          } elseif (strpos($title_lower, 'economy') !== false || strpos($title_lower, 'finance') !== false || strpos($title_lower, 'tax') !== false || strpos($title_lower, 'rbi') !== false || strpos($title_lower, 'bank') !== false) {
              $stream_tag = 'GS-III Economy';
              $stream_attr = 'all upsc banking ssc';
          } elseif (strpos($title_lower, 'climate') !== false || strpos($title_lower, 'hydrogen') !== false || strpos($title_lower, 'environment') !== false || strpos($title_lower, 'ecology') !== false) {
              $stream_tag = 'GS-III Environment';
              $stream_attr = 'all upsc';
          } elseif (strpos($title_lower, 'ssc') !== false || strpos($title_lower, 'cgl') !== false || strpos($title_lower, 'railway') !== false) {
              $stream_tag = 'SSC & Railways';
              $stream_attr = 'all ssc';
          }

          // P2-1: State PSC chip activation strictly requires: meta populated, state_psc tag, or state PSC category
          $state_psc_angle   = get_post_meta($post_id, 'state_psc_angle', true);
          $has_state_psc_tag = function_exists('has_tag') && has_tag(array('state_psc', 'state-psc'), $post_id);
          $is_state_psc_cat  = (strpos($cat_slugs_str, 'state-psc') !== false || strpos($cat_slugs_str, 'uppsc') !== false || strpos($cat_slugs_str, 'bpsc') !== false || strpos($cat_slugs_str, 'mppsc') !== false || strpos($cat_slugs_str, 'rpsc') !== false);

          if (!empty($state_psc_angle) || $has_state_psc_tag || $is_state_psc_cat) {
              if (strpos($stream_attr, 'state-psc') === false) {
                  $stream_attr .= ' state-psc';
              }
              if ($stream_tag === 'GS-II / GS-III') {
                  $stream_tag = 'State PSC';
              }
          }
        ?>
          <article class="editorial-card p-4 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:shadow-md transition flex flex-col justify-between" data-stream="<?php echo esc_attr($stream_attr); ?>">
            <div>
              <div class="flex items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-1.5 flex-wrap">
                  <span class="bg-ashoka-100 dark:bg-night-800 text-ashoka-800 dark:text-amber-400 text-[10px] font-sans px-2 py-0.5 rounded font-bold">
                    <?php echo esc_html($stream_tag); ?>
                  </span>
                  <?php if (!empty($state_psc_angle)): ?>
                    <span class="text-[9px] font-sans font-bold text-sky-700 dark:text-sky-300 bg-sky-50 dark:bg-night-850 px-1.5 py-0.5 rounded border border-sky-200 dark:border-sky-800/60" title="Includes State PSC Analysis">
                      🏛️ State PSC
                    </span>
                  <?php endif; ?>
                </div>
                <span class="text-[10px] text-slate-400 font-sans">
                  <?php echo esc_html(thc_get_post_display_date(get_the_ID(), 'd M Y')); ?>
                </span>
              </div>
              <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 hover:text-ashoka-700 dark:hover:text-amber-400 transition mb-1.5">
                <a href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
              </h3>
              <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                <?php echo esc_html(wp_strip_all_tags(get_the_excerpt())); ?>
              </p>
            </div>

            <div class="pt-3 mt-3 border-t border-slate-100 dark:border-night-borderSubtle flex items-center justify-between text-xs">
              <span class="text-[11px] font-sans text-slate-400">≈ 4 min read</span>
              <a href="<?php the_permalink(); ?>" class="text-ashoka-700 dark:text-sky-400 font-bold hover:underline font-sans text-xs">
                Read Analysis &rarr;
              </a>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- ========================================================================
       5. PRACTICE STRIP: 4 LINKS ONLY (CLEAN REPLACEMENT FOR INLINE WIDGETS)
       ======================================================================== -->
  <section class="space-y-3 pt-2" id="practiceStripSection">
    <div class="flex items-center justify-between">
      <h2 class="text-xs font-sans uppercase tracking-wider text-slate-500 dark:text-slate-400 font-bold">
        Practice &amp; Quick Launch Strip
      </h2>
      <span class="text-[11px] text-slate-400 font-sans">100% Free &amp; Client-Side Privacy</span>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs">

      <!-- 1. Daily Quiz -->
      <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="p-3.5 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400 transition group shadow-2xs">
        <div class="flex items-center gap-2 mb-1">
          <span class="text-xl group-hover:scale-110 transition-transform">📝</span>
          <strong class="text-slate-900 dark:text-white font-bold group-hover:text-ashoka-700 dark:group-hover:text-amber-400">Daily Quiz</strong>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
          10 High-Yield Prelims MCQs with statutory explanations.
        </p>
        <span class="inline-block mt-2 font-sans text-[10px] text-ashoka-700 dark:text-sky-400 font-bold">Launch Daily Test &rarr;</span>
      </a>

      <!-- 2. CBT Tests -->
      <a href="<?php echo esc_url(home_url('/test-series/')); ?>" class="p-3.5 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400 transition group shadow-2xs">
        <div class="flex items-center gap-2 mb-1">
          <span class="text-xl group-hover:scale-110 transition-transform">💻</span>
          <strong class="text-slate-900 dark:text-white font-bold group-hover:text-ashoka-700 dark:group-hover:text-amber-400">CBT Mocks</strong>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
          All India CBT console for UPSC, SSC &amp; Banking exams.
        </p>
        <span class="inline-block mt-2 font-sans text-[10px] text-ashoka-700 dark:text-sky-400 font-bold">Start CBT Mock &rarr;</span>
      </a>

      <!-- 3. Tools Hub -->
      <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="p-3.5 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400 transition group shadow-2xs">
        <div class="flex items-center gap-2 mb-1">
          <span class="text-xl group-hover:scale-110 transition-transform">🛠️</span>
          <strong class="text-slate-900 dark:text-white font-bold group-hover:text-ashoka-700 dark:group-hover:text-amber-400">Tools Hub</strong>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
          8 Offline engines: Photo Resizer, Age Reckoner, Typing.
        </p>
        <span class="inline-block mt-2 font-sans text-[10px] text-ashoka-700 dark:text-sky-400 font-bold">Explore All Tools &rarr;</span>
      </a>

      <!-- 4. Typing Simulator -->
      <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="p-3.5 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-ashoka-600 dark:hover:border-amber-400 transition group shadow-2xs">
        <div class="flex items-center gap-2 mb-1">
          <span class="text-xl group-hover:scale-110 transition-transform">⌨️</span>
          <strong class="text-slate-900 dark:text-white font-bold group-hover:text-ashoka-700 dark:group-hover:text-amber-400">Typing Test</strong>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
          15-Min SSC DEST &amp; CGL typing test engine with live WPM.
        </p>
        <span class="inline-block mt-2 font-sans text-[10px] text-ashoka-700 dark:text-sky-400 font-bold">Launch Simulator &rarr;</span>
      </a>

    </div>
  </section>

</main>

<!-- ==========================================================================
     INTERACTIVE STREAM SWITCHING & PERSISTENCE ENGINE
     ========================================================================== -->
<script>
  function switchStreamFilter(stream) {
    stream = (stream || 'all').toLowerCase();

    // 1. Highlight active chip
    const chips = document.querySelectorAll('#examTabs .tab-btn-pill');
    chips.forEach(c => {
      c.classList.remove('active');
      c.setAttribute('aria-selected', 'false');
    });

    const activeChip = document.getElementById('chip-' + stream);
    if (activeChip) {
      activeChip.classList.add('active');
      activeChip.setAttribute('aria-selected', 'true');
    }

    // 2. Filter Editorial Cards
    const cards = document.querySelectorAll('#editorialCardsGrid .editorial-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const streams = (card.getAttribute('data-stream') || '').toLowerCase().split(' ');
      if (stream === 'all' || streams.includes(stream)) {
        card.classList.remove('hidden');
        card.style.display = 'flex';
        visibleCount++;
      } else {
        card.classList.add('hidden');
        card.style.display = 'none';
      }
    });

    // 3. Update counter text
    const counter = document.getElementById('streamFeedCounter');
    if (counter) {
      counter.innerText = `(Showing ${visibleCount} Relevant Analyses)`;
    }

    // 4. Update headline
    const headline = document.getElementById('streamFilterHeadline');
    if (headline) {
      const streamNames = {
        'all': 'Target Examination Feed (All)',
        'upsc': 'UPSC CSE & Civil Services Feed',
        'ssc': 'SSC CGL & Central Staff Selection Feed',
        'state-psc': 'State PSC (UPPSC / BPSC) Feed',
        'banking': 'Banking (IBPS / SBI) Feed'
      };
      headline.innerText = streamNames[stream] || 'Target Examination Feed';
    }

    // 5. Persist to localStorage
    try {
      localStorage.setItem('thc_preferred_stream', stream);
    } catch(e) {}
  }

  // Restore saved stream filter on load
  document.addEventListener('DOMContentLoaded', () => {
    try {
      const saved = localStorage.getItem('thc_preferred_stream') || 'all';
      switchStreamFilter(saved);
    } catch(e) {
      switchStreamFilter('all');
    }
  });
</script>

<?php get_footer(); ?>
