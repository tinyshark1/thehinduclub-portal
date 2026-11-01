<?php
/**
 * Template Name: Previous Year Question Papers Hub & Archive
 * Description: High-speed, dark-mode accessible official previous year question papers repository.
 *
 * @package TheHinduClub
 * @version 2.5.0
 */

$exam_slug = function_exists('get_query_var') ? get_query_var('thc_pyq_exam') : '';
if (!$exam_slug) {
    $uri_parts = explode('/', trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/'));
    if (count($uri_parts) >= 2 && $uri_parts[0] === 'previous-year-question-papers' && !empty($uri_parts[1])) {
        $exam_slug = sanitize_title($uri_parts[1]);
    }
}

$all_papers = thehinduclub_get_pyq_papers();
$filtered_papers = $exam_slug ? thehinduclub_get_pyq_papers($exam_slug) : $all_papers;
$families = thehinduclub_get_pyq_families();

$current_exam_name = '';
if ($exam_slug && !empty($filtered_papers)) {
    $first = reset($filtered_papers);
    $current_exam_name = $first['exam_name'] ?? ucfirst($exam_slug);
}

// Meta title & description
if ($exam_slug && $current_exam_name) {
    $page_heading = esc_html($current_exam_name) . ' Previous Year Question Papers';
    $page_subtitle = 'Official Commission Question Papers with Direct PDF Downloads & Official Portals';
} else {
    $page_heading = 'Previous Year Question Papers (PYQ) Repository';
    $page_subtitle = 'Download 100% authentic question paper PDFs directly from official commission gazettes. Zero login walls, zero paywalls.';
}

get_header(); ?>

<main class="max-w-6xl w-full mx-auto px-3 sm:px-6 py-6 sm:py-8 flex-1 space-y-8">

  <!-- ========================================================================
       1. BREADCRUMBS & HERO MASTHEAD
       ======================================================================== -->
  <section class="bg-gradient-to-r from-ashoka-950 via-night-900 to-ashoka-950 text-white rounded-2xl p-6 sm:p-8 border border-slate-700/60 shadow-xl relative overflow-hidden">
    <div class="relative z-10 space-y-4">
      <nav class="flex flex-wrap items-center gap-2 text-xs font-mono text-slate-300" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-amber-400 transition">Home</a>
        <span>/</span>
        <?php if ($exam_slug && $current_exam_name) : ?>
          <a href="<?php echo esc_url(home_url('/previous-year-question-papers/')); ?>" class="hover:text-amber-400 transition">Previous Year Papers</a>
          <span>/</span>
          <span class="text-amber-400 font-bold"><?php echo esc_html($current_exam_name); ?></span>
        <?php else : ?>
          <span class="text-amber-400 font-bold">Previous Year Question Papers</span>
        <?php endif; ?>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
          <div class="inline-flex items-center gap-2 bg-officer-green/80 border border-emerald-400/30 text-white text-[11px] font-mono px-3 py-1 rounded-full font-bold uppercase mb-2">
            <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
            100% AUTHENTIC • CLOUDFLARE R2 CDN
          </div>
          <h1 class="font-cinzel text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white">
            <?php echo esc_html($page_heading); ?>
          </h1>
          <p class="text-slate-300 text-xs sm:text-sm max-w-2xl mt-1 leading-relaxed">
            <?php echo esc_html($page_subtitle); ?>
          </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <div class="bg-white/10 dark:bg-night-800/80 border border-white/20 px-4 py-3 rounded-xl text-center">
            <span class="block text-2xl font-bold text-amber-400 font-mono"><?php echo count($filtered_papers); ?></span>
            <span class="text-[10px] uppercase font-mono text-slate-300 tracking-wider">Verified Papers</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. EXAM FAMILIES CHIPS (HUB VIEW)
       ======================================================================== -->
  <?php if (!$exam_slug) : ?>
  <section class="space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-cinzel text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <span>🏛️</span>
        <span>Browse by Exam Family</span>
      </h2>
      <span class="text-xs font-mono text-slate-500 dark:text-slate-400"><?php echo count($families); ?> Categories</span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
      <?php foreach ($families as $fam_name => $fam_data) : ?>
        <button onclick="filterFamily('<?php echo esc_attr(strtolower($fam_name)); ?>')" class="family-btn p-3.5 rounded-xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-amber-500 dark:hover:border-amber-400 text-left transition group shadow-2xs" data-family="<?php echo esc_attr(strtolower($fam_name)); ?>">
          <div class="flex items-center justify-between mb-1">
            <span class="text-xs font-bold text-slate-800 dark:text-white group-hover:text-amber-500 dark:group-hover:text-amber-400 transition">
              <?php echo esc_html($fam_name); ?>
            </span>
            <span class="text-[10px] font-mono bg-slate-100 dark:bg-night-800 text-slate-600 dark:text-slate-300 px-1.5 py-0.5 rounded">
              <?php echo intval($fam_data['count']); ?>
            </span>
          </div>
          <span class="text-[11px] text-slate-400 block truncate">
            <?php echo esc_html(implode(', ', array_slice($fam_data['exams'], 0, 2))); ?>
          </span>
        </button>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========================================================================
       3. CLIENT-SIDE FILTERS (NO PAGE RELOAD)
       ======================================================================== -->
  <section class="p-4 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xs space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-3 text-xs">
      <div class="flex flex-wrap items-center gap-2 flex-1 min-w-[200px]">
        <input type="text" id="pyqSearchInput" placeholder="Search papers by keyword (e.g. GS Paper 1, CSAT, English)..." class="w-full sm:w-80 px-3 py-2 rounded-lg bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border text-slate-900 dark:text-white text-xs focus:ring-2 focus:ring-amber-500 outline-hidden" onkeyup="applyFilters()" />
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <!-- Family Filter -->
        <?php if (!$exam_slug) : ?>
        <select id="filterFamily" class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border text-slate-800 dark:text-slate-200 text-xs" onchange="applyFilters()">
          <option value="">All Exam Families</option>
          <?php foreach ($families as $fam_name => $fam_data) : ?>
            <option value="<?php echo esc_attr(strtolower($fam_name)); ?>"><?php echo esc_html($fam_name); ?></option>
          <?php endforeach; ?>
        </select>
        <?php endif; ?>

        <!-- Year Filter -->
        <select id="filterYear" class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border text-slate-800 dark:text-slate-200 text-xs" onchange="applyFilters()">
          <option value="">All Years</option>
          <?php
          $years = array_unique(array_column($filtered_papers, 'year'));
          rsort($years);
          foreach ($years as $yr) : ?>
            <option value="<?php echo esc_attr($yr); ?>"><?php echo esc_html($yr); ?></option>
          <?php endforeach; ?>
        </select>

        <!-- Language Filter -->
        <select id="filterLang" class="px-3 py-2 rounded-lg bg-slate-50 dark:bg-night-800 border border-slate-300 dark:border-night-border text-slate-800 dark:text-slate-200 text-xs" onchange="applyFilters()">
          <option value="">All Languages</option>
          <option value="English">English</option>
          <option value="Bilingual">Bilingual</option>
          <option value="Hindi">Hindi</option>
        </select>

        <button onclick="resetFilters()" class="px-3 py-2 text-xs font-mono text-slate-500 hover:text-slate-900 dark:hover:text-white transition">
          Reset
        </button>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       4. PAPERS LISTING (TABLE / CARDS)
       ======================================================================== -->
  <section class="space-y-4">
    <div class="flex items-center justify-between">
      <h2 class="font-cinzel text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <span>📄</span>
        <span>Question Papers Catalog</span>
      </h2>
      <span id="activeCount" class="text-xs font-mono text-officer-green dark:text-emerald-400 font-bold">
        Showing <?php echo count($filtered_papers); ?> papers
      </span>
    </div>

    <div class="space-y-3" id="pyqList">
      <?php if (empty($filtered_papers)) : ?>
        <div class="p-8 text-center bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border text-slate-500">
          <p class="font-bold text-base text-slate-700 dark:text-slate-300">Official commission question papers are currently being catalogued and synced to Cloudflare R2 CDN.</p>
          <p class="text-xs mt-1 text-slate-500 dark:text-slate-400">All papers are ingested exclusively from official commission portals (.gov.in / .nic.in). Please check back shortly.</p>
        </div>
      <?php endif; ?>
      <?php foreach ($filtered_papers as $paper) : ?>
        <article class="pyq-item p-4 sm:p-5 rounded-2xl bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border hover:border-slate-300 dark:hover:border-slate-700 transition flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-2xs"
                 data-family="<?php echo esc_attr(strtolower($paper['exam_family'] ?? '')); ?>"
                 data-exam="<?php echo esc_attr(strtolower($paper['exam_slug'] ?? '')); ?>"
                 data-year="<?php echo esc_attr($paper['year'] ?? ''); ?>"
                 data-lang="<?php echo esc_attr($paper['language'] ?? ''); ?>"
                 data-title="<?php echo esc_attr(strtolower($paper['title'] . ' ' . $paper['paper_type'])); ?>">
          
          <div class="space-y-2 flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-[10px] font-mono font-bold uppercase px-2 py-0.5 rounded bg-ashoka-100 dark:bg-night-800 text-ashoka-800 dark:text-amber-400 border border-slate-200 dark:border-night-border">
                <?php echo esc_html($paper['exam_family']); ?>
              </span>
              <span class="text-[10px] font-mono text-slate-400">•</span>
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">
                <?php echo esc_html($paper['exam_name']); ?>
              </span>
              <span class="text-[10px] font-mono text-slate-400">•</span>
              <span class="text-[11px] font-mono font-bold text-amber-600 dark:text-amber-400">
                <?php echo esc_html($paper['year']); ?>
              </span>
            </div>

            <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug">
              <?php echo esc_html($paper['title']); ?>
            </h3>

            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 dark:text-slate-400 font-mono">
              <span>Shift: <?php echo esc_html($paper['shift_date']); ?></span>
              <span>•</span>
              <span>Lang: <?php echo esc_html($paper['language']); ?></span>
              <span>•</span>
              <span>Size: <?php echo esc_html($paper['file_size']); ?></span>
              <span>•</span>
              <span>Pages: <?php echo intval($paper['page_count']); ?></span>
            </div>
          </div>

          <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100 dark:border-night-border">
            <a href="<?php echo esc_url($paper['source_url']); ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-2 rounded-xl text-xs font-bold font-mono text-slate-600 dark:text-slate-400 hover:text-ashoka-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-night-800 transition">
              <span>🏛️ Official Source</span>
            </a>
            <a href="<?php echo esc_url($paper['pdf_url']); ?>" download target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-officer-green hover:bg-emerald-600 text-white font-bold text-xs font-mono transition shadow-sm">
              <span>📥 Download PDF</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div id="noResultsMsg" class="hidden p-8 text-center bg-white dark:bg-night-900 rounded-2xl border border-slate-200 dark:border-night-border text-slate-500">
      <p class="font-bold text-base text-slate-700 dark:text-slate-300">No question papers match your selected filters.</p>
      <p class="text-xs mt-1">Try resetting the filters or searching with a different term.</p>
      <button onclick="resetFilters()" class="mt-4 px-4 py-2 bg-ashoka-800 text-white rounded-xl text-xs font-bold">Reset Filters</button>
    </div>
  </section>

</main>

<!-- Client-side filtering script -->
<script>
function applyFilters() {
  const search = (document.getElementById('pyqSearchInput')?.value || '').toLowerCase().trim();
  const family = (document.getElementById('filterFamily')?.value || '').toLowerCase();
  const year = document.getElementById('filterYear')?.value || '';
  const lang = (document.getElementById('filterLang')?.value || '').toLowerCase();

  const items = document.querySelectorAll('.pyq-item');
  let visibleCount = 0;

  items.forEach(item => {
    const iFamily = item.getAttribute('data-family') || '';
    const iYear = item.getAttribute('data-year') || '';
    const iLang = (item.getAttribute('data-lang') || '').toLowerCase();
    const iTitle = item.getAttribute('data-title') || '';

    let match = true;
    if (search && !iTitle.includes(search)) match = false;
    if (family && iFamily !== family) match = false;
    if (year && iYear !== year) match = false;
    if (lang && !iLang.includes(lang)) match = false;

    if (match) {
      item.style.display = '';
      visibleCount++;
    } else {
      item.style.display = 'none';
    }
  });

  const countBadge = document.getElementById('activeCount');
  if (countBadge) countBadge.textContent = `Showing ${visibleCount} papers`;

  const noResults = document.getElementById('noResultsMsg');
  if (noResults) {
    noResults.classList.toggle('hidden', visibleCount > 0);
  }
}

function filterFamily(fam) {
  const select = document.getElementById('filterFamily');
  if (select) {
    select.value = fam;
    applyFilters();
  }
}

function resetFilters() {
  const search = document.getElementById('pyqSearchInput');
  if (search) search.value = '';
  const family = document.getElementById('filterFamily');
  if (family) family.value = '';
  const year = document.getElementById('filterYear');
  if (year) year.value = '';
  const lang = document.getElementById('filterLang');
  if (lang) lang.value = '';
  applyFilters();
}
</script>

<?php
// Render JSON-LD schema
thehinduclub_render_pyq_schema($exam_slug);

get_footer();
