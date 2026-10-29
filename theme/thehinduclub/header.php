<?php
/**
 * The Hindu Club Header Template
 *
 * @package TheHinduClub
 * @version 2.4.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="light">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Native Favicon & App Icons -->
  <link rel="icon" type="image/x-icon" href="<?php echo esc_url(get_template_directory_uri() . '/favicon.ico'); ?>">
  <link rel="apple-touch-icon" href="<?php echo esc_url(get_template_directory_uri() . '/assets/images/site-icon-512.png'); ?>">

  <!-- Google Search Console & Verification Tags -->
  <meta content="UmEvSlliMExtVGtUVTBaaUt5SjZQL1BCTVZ4TGljeGl0SzZNSXZpUFNxZz01" name="dmca-site-verification" />

  <!-- Google Analytics 4 (GA4) Tracking -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-4RLL7WWXTS"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-4RLL7WWXTS');
  </script>

  <?php
  $adsense_client = function_exists('thehinduclub_get_adsense_client')
      ? thehinduclub_get_adsense_client()
      : (defined('THC_ADSENSE_CLIENT') ? THC_ADSENSE_CLIENT : get_option('thehinduclub_adsense_client', ''));
  if (!empty($adsense_client)) :
  ?>
  <!-- Google AdSense Auto Ads Integration -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo esc_attr($adsense_client); ?>" crossorigin="anonymous"></script>
  <?php endif; ?>
  
  <!-- Instant Robust Theme Engine (Dark / Light Switcher) -->
  <script>
    function applyTheme(themeName) {
      if (themeName === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
        if (document.body) {
          document.body.classList.add('dark');
          document.body.classList.remove('light');
        }
      } else {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
        if (document.body) {
          document.body.classList.add('light');
          document.body.classList.remove('dark');
        }
      }
      updateThemeIcons();
    }

    function updateThemeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      const sunIcon = document.getElementById('sunIcon');
      const moonIcon = document.getElementById('moonIcon');
      if (sunIcon && moonIcon) {
        if (isDark) {
          sunIcon.classList.remove('hidden');
          sunIcon.style.display = 'block';
          moonIcon.classList.add('hidden');
          moonIcon.style.display = 'none';
        } else {
          sunIcon.classList.add('hidden');
          sunIcon.style.display = 'none';
          moonIcon.classList.remove('hidden');
          moonIcon.style.display = 'block';
        }
      }
    }

    function toggleTheme() {
      const isDark = document.documentElement.classList.contains('dark');
      const newTheme = isDark ? 'light' : 'dark';
      applyTheme(newTheme);
      try {
        localStorage.setItem('thc_theme', newTheme);
      } catch(e) {}
    }

    // Immediate execution before DOM paint
    (function() {
      try {
        const savedTheme = localStorage.getItem('thc_theme');
        if (savedTheme === 'dark') {
          document.documentElement.classList.add('dark');
          document.documentElement.classList.remove('light');
        } else if (savedTheme === 'light') {
          document.documentElement.classList.add('light');
          document.documentElement.classList.remove('dark');
        } else {
          const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          if (prefersDark) {
            document.documentElement.classList.add('dark');
            document.documentElement.classList.remove('light');
          } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
          }
        }
      } catch(e) {}
    })();

    function openAuthModal() {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.remove('hidden');
      modal.style.display = 'flex';
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        const s1 = document.getElementById('otpStep1Area');
        const s2 = document.getElementById('otpStep2Area');
        const ps = document.getElementById('profileSetupArea');
        const ov = document.getElementById('otpVerifiedVaultArea');
        if (s1) s1.classList.add('hidden');
        if (s2) s2.classList.add('hidden');
        if (ps) ps.classList.add('hidden');
        if (ov) ov.classList.remove('hidden');
        const title = document.getElementById('authModalTitle');
        if (title) title.innerText = 'Aspirant Member Vault';
      } else {
        const s1 = document.getElementById('otpStep1Area');
        const s2 = document.getElementById('otpStep2Area');
        const ps = document.getElementById('profileSetupArea');
        const ov = document.getElementById('otpVerifiedVaultArea');
        if (s1) s1.classList.remove('hidden');
        if (s2) s2.classList.add('hidden');
        if (ps) ps.classList.add('hidden');
        if (ov) ov.classList.add('hidden');
        setTimeout(() => {
          const inp = document.getElementById('otpEmailInput');
          if (inp) inp.focus();
        }, 100);
      }
    }

    function closeAuthModal() {
      const modal = document.getElementById('authModal');
      if (!modal) return;
      modal.classList.add('hidden');
      modal.style.display = 'none';
    }

    function handleHeaderUserClick() {
      const sub = JSON.parse(localStorage.getItem('thc_subscriber') || 'null');
      if (sub && sub.verified) {
        const dropdown = document.getElementById('headerUserDropdown');
        if (dropdown) dropdown.classList.toggle('hidden');
      } else {
        openAuthModal();
      }
    }

    function updateUniversalPortalTime() {
      try {
        const now = new Date();
        const istOptions = { timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short', year: 'numeric' };
        const istLongOptions = { timeZone: 'Asia/Kolkata', day: 'numeric', month: 'long', year: 'numeric' };
        const istMonthDayOptions = { timeZone: 'Asia/Kolkata', day: '2-digit', month: 'short' };
        const istDayOptions = { timeZone: 'Asia/Kolkata', weekday: 'long' };
        
        const istDateStr = new Intl.DateTimeFormat('en-IN', istOptions).format(now);
        const istLongStr = new Intl.DateTimeFormat('en-IN', istLongOptions).format(now);
        const istMonthDay = new Intl.DateTimeFormat('en-IN', istMonthDayOptions).format(now);
        const istDayStr = new Intl.DateTimeFormat('en-IN', istDayOptions).format(now);

        const ribbonEl = document.getElementById('liveRibbonToday');
        if (ribbonEl) {
          ribbonEl.innerText = 'TODAY: ' + istDateStr;
        }

        const upscTarget = new Date('2027-05-23T09:30:00+05:30');
        const diffUpsc = Math.max(0, Math.ceil((upscTarget - now) / (1000 * 60 * 60 * 24)));
        const upscTicker = document.getElementById('ribbonUpscTicker');
        if (upscTicker) {
          upscTicker.innerHTML = `⏱️ UPSC CSE Prelims 2027: <strong class="text-white">${diffUpsc} Days</strong>`;
        }

        document.querySelectorAll('[data-auto-date="today"]').forEach(el => el.innerText = istDateStr);
        document.querySelectorAll('[data-auto-date="long"]').forEach(el => el.innerText = istLongStr);
        document.querySelectorAll('[data-auto-date="month-day"]').forEach(el => el.innerText = istMonthDay);
        document.querySelectorAll('[data-auto-day="long"]').forEach(el => el.innerText = `(${istDayStr})`);
      } catch(e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
      updateThemeIcons();
      updateUniversalPortalTime();
      setInterval(updateUniversalPortalTime, 60000);
    });
    window.addEventListener('load', () => {
      updateThemeIcons();
      updateUniversalPortalTime();
    });
  </script>

  <!-- Typography -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Pre-Compiled Pure CSS Design System (Zero FOUC, 100/100 Speed) -->
  <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>?ver=2.4.0">

  <!-- Direct Synchronous Tailwind CSS via CDN (Optional utility fallback) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            ashoka: {
              950: '#030812',
              900: '#06101E',
              800: '#0A192F',
              700: '#112240',
              600: '#1E3A5F',
              500: '#2A4E7E'
            },
            officer: {
              green: '#046A38',
              emerald: '#059669',
              light: '#E8F5E9',
              dark: '#034524'
            },
            kesar: {
              400: '#F59E0B',
              500: '#D97706',
              600: '#B45309',
              light: '#FEF3C7',
              dark: '#78350F'
            },
            parchment: {
              50: '#FAF9F6',
              100: '#F4F2EC',
              200: '#EAE6DD'
            },
            night: {
              950: '#070D18',
              900: '#0B1424',
              850: '#0E1A2F',
              800: '#13213B',
              750: '#182846',
              700: '#1C2E52',
              border: '#1F3154',
              borderSubtle: '#182744'
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
            serif: ['"Newsreader"', 'Georgia', 'serif'],
            cinzel: ['"Cinzel"', 'serif'],
            mono: ['"JetBrains Mono"', 'monospace']
          }
        }
      }
    };
  </script>

  <!-- Dynamic Technical SEO & Social Graph Meta Tags -->
  <?php
    $current_uri_path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
    $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
    if ($site_path && strpos($current_uri_path, $site_path) === 0) {
        $current_uri_path = trim(substr($current_uri_path, strlen($site_path)), '/');
    }

    $tool_meta = function_exists('thehinduclub_tool_meta') ? thehinduclub_tool_meta() : array();
    $page_seo_registry = function_exists('thehinduclub_get_site_pages_seo') ? thehinduclub_get_site_pages_seo() : array();
    $page_title = wp_get_document_title();
    $page_url = esc_url(get_permalink());

    $active_tool_slug = function_exists('thehinduclub_get_current_tool_slug') ? thehinduclub_get_current_tool_slug() : false;
    if ($active_tool_slug && isset($tool_meta[$active_tool_slug])) {
        $page_title = $tool_meta[$active_tool_slug]['title'];
        $page_desc  = $tool_meta[$active_tool_slug]['desc'];
        $page_url   = esc_url(home_url('/' . trim($active_tool_slug, '/') . '/'));
    } elseif (isset($tool_meta[$current_uri_path])) {
        $page_title = $tool_meta[$current_uri_path]['title'];
        $page_desc  = $tool_meta[$current_uri_path]['desc'];
        $page_url   = esc_url(home_url('/' . trim($current_uri_path, '/') . '/'));
    } elseif (isset($page_seo_registry[$current_uri_path])) {
        $page_title = $page_seo_registry[$current_uri_path]['title'];
        $page_desc  = $page_seo_registry[$current_uri_path]['desc'];
        $page_url   = esc_url($page_seo_registry[$current_uri_path]['canonical']);
    } elseif ($current_uri_path === 'glossary') {
        $page_title = 'UPSC & Civil Services Examination Glossary — Constitutional, Polity & Economy Terms';
        $page_desc  = 'Comprehensive glossary of essential UPSC and competitive examination terminology spanning Constitutional law, Indian polity, macroeconomics, and environment with bilingual definitions and official citations.';
        $page_url   = esc_url(home_url('/glossary/'));
    } elseif (is_front_page()) {
        $page_url = esc_url(home_url('/'));
        $page_desc = "Free UPSC, SSC & Banking preparation portal. Daily The Hindu editorial analysis, 5-minute current affairs, and zero-server-upload photo resizer & typing tools.";
    } elseif (is_single()) {
        $post_excerpt = get_the_excerpt();
        $page_desc = !empty($post_excerpt) ? esc_attr(wp_strip_all_tags($post_excerpt)) : esc_attr(wp_trim_words(get_the_content(), 28));
        $page_url = esc_url(get_permalink());
    } elseif (is_category()) {
        $cat_obj = get_queried_object();
        $page_url = (!empty($cat_obj) && isset($cat_obj->term_id)) ? esc_url(get_category_link($cat_obj->term_id)) : esc_url(home_url('/' . $current_uri_path . '/'));
        $cat_desc = (!empty($cat_obj) && isset($cat_obj->term_id)) ? category_description($cat_obj->term_id) : '';
        $page_desc = !empty($cat_desc) ? wp_strip_all_tags($cat_desc) : "Curated civil services study materials, editorial breakdowns, and notes under the " . single_cat_title('', false) . " category on The Hindu Club.";
        $page_title = single_cat_title('', false) . " — The Hindu Club";
    } elseif (is_tag()) {
        $tag_obj = get_queried_object();
        $page_url = (!empty($tag_obj) && isset($tag_obj->term_id)) ? esc_url(get_tag_link($tag_obj->term_id)) : esc_url(home_url('/' . $current_uri_path . '/'));
        $page_desc = "Explore all competitive examination study notes, editorials, and prelims questions tagged under " . single_tag_title('', false) . " on The Hindu Club.";
        $page_title = single_tag_title('', false) . " Exam Notes — The Hindu Club";
    } else {
        $page_desc = "The Hindu Club — Authoritative civil service editorial breakdowns, daily prelims current affairs, and examination utility engines.";
    }
    $page_desc = wp_strip_all_tags($page_desc);
  ?>
  <meta name="description" content="<?php echo esc_attr($page_desc); ?>">
  <link rel="canonical" href="<?php echo $page_url; ?>">

  <!-- OpenGraph / Facebook -->
  <meta property="og:type" content="<?php echo is_single() ? 'article' : 'website'; ?>">
  <meta property="og:title" content="<?php echo esc_attr($page_title); ?>">
  <meta property="og:description" content="<?php echo esc_attr($page_desc); ?>">
  <meta property="og:url" content="<?php echo $page_url; ?>">
  <meta property="og:site_name" content="The Hindu Club">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo esc_attr($page_title); ?>">
  <meta name="twitter:description" content="<?php echo esc_attr($page_desc); ?>">

  <!-- Dynamic Schema.org JSON-LD Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "WebSite",
        "@id": "<?php echo esc_url(home_url('/#website')); ?>",
        "url": "<?php echo esc_url(home_url('/')); ?>",
        "name": "The Hindu Club",
        "alternateName": ["TheHinduClub", "TheHindu.Club"],
        "description": "Daily UPSC Editorial Analysis, 5-Min Current Affairs & Civil Service Tools",
        "publisher": {
            "@type": "Organization",
            "name": "The Hindu Club",
            "url": "<?php echo esc_url(home_url('/')); ?>"
        },
        "potentialAction": {
          "@type": "SearchAction",
          "target": "<?php echo esc_url(home_url('/?s={search_term_string}')); ?>",
          "query-input": "required name=search_term_string"
        }
      }
      <?php if (is_single()) : ?>
      ,{
        "@type": "NewsArticle",
        "@id": "<?php echo $page_url; ?>#article",
        "isPartOf": { "@id": "<?php echo esc_url(home_url('/#website')); ?>" },
        "headline": "<?php echo esc_attr(get_the_title()); ?>",
        "datePublished": "<?php echo get_the_date('c'); ?>",
        "dateModified": "<?php echo get_the_modified_date('c'); ?>",
        "mainEntityOfPage": "<?php echo $page_url; ?>",
        "description": "<?php echo esc_attr($page_desc); ?>",
        "publisher": {
          "@type": "Organization",
          "name": "The Hindu Club",
          "url": "<?php echo esc_url(home_url('/')); ?>"
        },
        "author": {
          "@type": "Organization",
          "name": "The Hindu Club Editorial Board",
          "url": "<?php echo esc_url(home_url('/about/')); ?>"
        }
      }
      <?php endif; ?>
      <?php
      if ($active_tool_slug && function_exists('thehinduclub_get_tool_json_ld_schema')) :
          $tool_schemas = thehinduclub_get_tool_json_ld_schema($active_tool_slug);
          foreach ($tool_schemas as $ts) :
              echo ",\n" . json_encode($ts, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
          endforeach;
      endif;
      ?>
    ]
  }
  </script>

  <?php wp_head(); ?>
</head>
<body <?php body_class('bg-parchment-50 dark:bg-night-950 text-slate-900 dark:text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-kesar-light selection:text-kesar-600 dark:selection:bg-amber-900 dark:selection:text-amber-200'); ?>>
<?php wp_body_open(); ?>

  <!-- 1. LIVE ASPIRANT TELEMETRY RIBBON -->
  <?php 
  $thc_telemetry = function_exists('thehinduclub_get_live_telemetry') ? thehinduclub_get_live_telemetry() : array(
      'upsc_year' => 2027,
      'upsc_days' => 208,
  );
  ?>
  <aside class="bg-ashoka-900 dark:bg-black text-slate-300 text-xs py-1.5 sm:py-2 px-2.5 sm:px-4 border-b border-ashoka-700 dark:border-night-border transition-colors w-full max-w-full overflow-hidden" id="aspirantTelemetryRibbon" data-upsc-days="<?php echo esc_attr($thc_telemetry['upsc_days']); ?>">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2 sm:gap-3 font-mono">
      <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
        <span class="inline-flex items-center gap-1.5 bg-officer-green text-white px-2 py-0.5 rounded text-[11px] font-bold">
          <span class="w-2 h-2 rounded-full bg-emerald-300 animate-ping"></span>
          <span id="liveRibbonToday" data-auto-date="today">TODAY: <?php 
            $tz_kolkata = new DateTimeZone('Asia/Kolkata');
            $ist_now = new DateTime('now', $tz_kolkata);
            echo esc_html($ist_now->format('d M Y')); 
          ?></span>
        </span>
        <span class="hidden sm:inline text-slate-500">|</span>
        <span class="hidden sm:inline text-slate-200" id="ribbonUpscTicker">⏱️ UPSC CSE Prelims <?php echo esc_html($thc_telemetry['upsc_year']); ?>: <strong class="text-white"><?php echo esc_html($thc_telemetry['upsc_days']); ?> Days</strong></span>
      </div>

      <div class="flex items-center gap-2 sm:gap-3 ml-auto">
        <span class="hidden md:inline text-slate-400">⚡ 100% Free & Open Access</span>
        <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="inline-flex items-center gap-1 bg-sky-600 hover:bg-sky-500 text-white px-2 py-0.5 rounded text-[11px] sm:text-xs font-sans font-semibold transition" aria-label="Official Telegram Desk">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.121l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.535-.194 1.006.128.832.942z"/></svg>
          <span>Telegram Desk</span>
        </a>
      </div>
    </div>
  </aside>

  <!-- 2. BRAND HEADER -->
  <header class="bg-white dark:bg-night-900 border-b border-slate-200 dark:border-night-border sticky top-0 z-40 shadow-sm transition-colors w-full max-w-full">
    <div class="max-w-7xl mx-auto px-2.5 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between gap-1.5 sm:gap-4">
      
      <!-- Brand Logo & Centered Slogan (Universally Aligned) -->
      <div class="header-brand-block flex flex-col items-center justify-center text-center leading-none shrink-0" id="headerBrandBlock" style="display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; text-align:center !important; flex-shrink:0 !important; margin:0 !important; padding:0 !important;">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center justify-center mx-auto" style="display:inline-flex !important; align-items:center !important; justify-content:center !important; margin:0 auto !important; text-align:center !important;" aria-label="The Hindu Club Home">
          <!-- Light Mode Logo: Red PDF Icon + Deep Black text on transparent back          <img src="data:image/png;base64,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" alt="theHINDU.club" class="h-8 sm:h-9 w-auto max-w-[130px] min-[400px]:max-w-none object-contain block dark:hidden mx-auto">
          <!-- Dark Mode Logo: Red PDF Icon + Crisp Pure White text on transparent background -->
          <img src="data:image/png;base64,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" alt="theHINDU.club" class="h-8 sm:h-9 w-auto max-w-[130px] min-[400px]:max-w-none object-contain hidden dark:block mx-auto">
        </a>
        <p class="brand-slogan text-[13px] text-slate-700 dark:text-slate-200 font-semibold tracking-tight mt-1 text-center w-full block" style="margin:4px 0 0 0 !important; text-align:center !important; width:100% !important; display:block !important; font-size:13px !important; font-weight:600 !important; line-height:1.3 !important; color:#334155 !important;">
          Read Smart. Rank Higher.
        </p>
      </div>

      <!-- Quick Finder / Active Responsive Search Bar -->
      <div class="relative flex-1 min-w-0 max-w-xs md:max-w-sm lg:max-w-md hidden md:block">
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative m-0 w-full" id="headerSearchForm">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          </div>
          <input 
            type="search" 
            name="s" 
            id="headerSearchInput" 
            value="<?php echo esc_attr(get_search_query()); ?>"
            placeholder="Search Article 270, Photo Resizer, SSC CGL..." 
            autocomplete="off"
            class="w-full pl-9 pr-14 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-lg text-xs sm:text-sm transition focus:outline-none focus:ring-2 focus:ring-ashoka-700 dark:focus:ring-sky-500 focus:bg-white dark:focus:bg-night-900"
          >
          <button 
            type="button" 
            onclick="openSearchModal()" 
            title="Open Omnisearch (⌘K / Ctrl+K)" 
            class="absolute inset-y-0 right-0 pr-2 flex items-center"
          >
            <kbd class="font-sans text-[10px] bg-slate-200 dark:bg-night-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-night-border hover:bg-slate-300 dark:hover:bg-night-600 transition cursor-pointer">⌘K</kbd>
          </button>
        </form>
      </div>

      <!-- Action Items: Theme Toggle + Fast Tools + Sign In -->
      <div class="flex items-center gap-1 sm:gap-2 shrink-0">
        
        <!-- THEME SWITCHER BUTTON -->
        <button 
          onclick="toggleTheme()" 
          id="themeToggleBtn"
          class="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-lg border border-slate-200 dark:border-night-border bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-night-700 transition shrink-0"
          title="Toggle Light / Dark Mode"
          aria-label="Toggle Theme"
        >
          <svg id="sunIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <svg id="moonIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.03 9.03 0 008.354-5.646z"/>
          </svg>
        </button>

        <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-2 sm:px-3 py-1.5 rounded-lg text-xs font-bold transition shrink-0" title="8 Digital Tools">
          <span>🛠️</span>
          <span class="hidden sm:inline">8 Digital Tools</span>
          <span class="hidden min-[400px]:inline sm:hidden">Tools</span>
        </a>

        <!-- ASPIRANT ACCOUNT & PROFILE CHIP -->
        <div class="relative shrink-0" id="headerUserWrapper">
          <button 
            onclick="handleHeaderUserClick()" 
            id="headerUserBtn"
            class="inline-flex items-center gap-1 px-2 sm:px-3 py-1.5 rounded-lg border border-ashoka-800 dark:border-amber-400/40 bg-ashoka-800 dark:bg-night-800 hover:bg-ashoka-700 dark:hover:bg-night-700 text-white dark:text-amber-400 text-xs font-bold shadow-sm transition shrink-0"
            title="Sign In / Aspirant Vault"
          >
            <span id="headerAvatarCircle" class="w-5 h-5 rounded-full bg-amber-400/20 text-amber-300 flex items-center justify-center text-xs">👤</span>
            <span id="headerUserLabel" class="hidden min-[400px]:inline">Sign In</span>
            <svg id="headerUserChevron" class="w-3 h-3 text-slate-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </button>

          <!-- Aspirant Dropdown Menu (Logged In State) -->
          <div id="headerUserDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 z-50 text-xs space-y-1 animate-in fade-in zoom-in-95 duration-100">
            <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-lg space-y-0.5 border border-slate-100 dark:border-night-borderSubtle">
              <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                <span id="dropdownAvatarIcon">🏛️</span>
                <span id="dropdownUserName">Candidate</span>
              </div>
              <p class="text-[10px] text-officer-green dark:text-emerald-400 font-sans" id="dropdownUserExam">UPSC Civil Services</p>
              <p class="text-[10px] text-slate-500 truncate" id="dropdownUserEmail">candidate@example.com</p>
            </div>

            <div class="pt-1 space-y-0.5">
              <a href="<?php echo esc_url(home_url('/profile/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>⚙️</span> Study Desk &amp; Avatar</span>
                <span class="text-[10px] text-sky-600 dark:text-sky-400 font-sans">/profile/ &rarr;</span>
              </a>
              <button onclick="openProfileModal(true)" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
                <span>✏️</span> <span>Edit Profile Modal</span>
              </button>
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf" target="_blank" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>📄</span> Monthly Digest</span>
                <span class="text-[13px] text-officer-green font-sans font-bold">PDF ↓</span>
              </a>
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_UPSC_SSC_PYQ_Vault_2026.pdf'); ?>" download="TheHinduClub_UPSC_SSC_PYQ_Vault_2026-[thehindu.club].pdf" target="_blank" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>📚</span> Solved PYQ Vault</span>
                <span class="text-[13px] text-officer-green font-sans font-bold">PDF ↓</span>
              </a>
              <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
                <span>⌨️</span> <span>22 Exam Typing Tests</span>
              </a>
              <a href="<?php echo esc_url(home_url('/community/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
                <span>💬</span> <span>Community & Requests</span>
              </a>
            </div>

            <div class="pt-1 border-t border-slate-100 dark:border-night-border">
              <button onclick="logOutSubscriber()" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 text-rose-600 dark:text-rose-400 font-bold flex items-center gap-2 transition">
                <span>🚪</span> <span>Sign Out</span>
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- 5-Item Responsive Primary Navigation Bar (UX-1a) -->
    <nav class="hidden md:block bg-slate-50/95 dark:bg-night-950/95 border-t border-slate-200/80 dark:border-night-border px-4 py-1.5 transition-colors" id="desktopPrimaryNav" aria-label="<?php esc_attr_e('Main Navigation', 'thehinduclub'); ?>">
      <div class="max-w-7xl mx-auto flex items-center justify-between gap-4 text-xs font-semibold text-slate-600 dark:text-slate-300">
        <div class="flex items-center gap-1 lg:gap-2">
          
          <!-- 1. Today (Home) -->
          <?php $is_today_active = is_front_page() || is_home(); ?>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_today_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🏠</span>
            <span>Today</span>
          </a>

          <!-- 2. Editorials -->
          <?php $is_ed_active = is_page('editorial-analysis') || is_page('daily-editorial') || (is_single() && (has_category('daily-editorial') || has_category('editorial-analysis') || has_category('what-to-read'))); ?>
          <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_ed_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>📰</span>
            <span>Editorials</span>
          </a>

          <!-- 3. Practice (Dropdown) -->
          <?php $is_practice_active = is_page(array('test-series', 'quiz', 'descriptive-typing', 'typing-test', 'computer-proficiency')); ?>
          <div class="relative group">
            <a href="<?php echo esc_url(home_url('/test-series/')); ?>" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_practice_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
              <span>🎯</span>
              <span>Practice</span>
              <svg class="w-3 h-3 text-slate-400 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </a>
            <div class="absolute left-0 top-full pt-1.5 w-56 hidden group-hover:block group-focus-within:block z-50 animate-in fade-in zoom-in-95 duration-100 before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-2 before:block">
              <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2">
                <a href="<?php echo esc_url(home_url('/test-series/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                  <span class="text-sm">🎯</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">All India Test Series</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Authentic CBT Exam Console</div>
                  </div>
                </a>
                <a href="<?php echo esc_url(home_url('/quiz/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                  <span class="text-sm">📝</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Daily Prelims Quiz</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">High-Yield Static & Current MCQs</div>
                  </div>
                </a>
                <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                  <span class="text-sm">⌨️</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Typing & DEST Simulator</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">22 Govt Exam Formats</div>
                  </div>
                </a>
                <a href="<?php echo esc_url(home_url('/computer-proficiency/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                  <span class="text-sm">💻</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Computer Proficiency CPT</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Excel, Word & PPT Drills</div>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <!-- 4. Tools -->
          <?php $is_tools_active = is_page('tools') || strpos($_SERVER['REQUEST_URI'] ?? '', '/tools/') !== false; ?>
          <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_tools_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🛠️</span>
            <span>Tools</span>
          </a>

          <!-- 5. More (Dropdown) - UX-1a Fix #47 -->
          <?php $is_more_active = is_page(array('tools', 'community', 'current-affairs', 'about')); ?>
          <div class="relative group" id="desktopMoreMenuContainer">
            <button type="button" 
                    id="desktopMoreMenuBtn" 
                    class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_more_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>" 
                    aria-haspopup="true" 
                    aria-expanded="false" 
                    aria-controls="desktopMoreMenuPanel">
              <span>📂</span>
              <span>More</span>
              <svg id="desktopMoreMenuChevron" class="w-3 h-3 text-slate-400 group-hover:rotate-180 group-focus-within:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div id="desktopMoreMenuPanel" 
                 role="menu" 
                 aria-label="<?php esc_attr_e('More navigation links', 'thehinduclub'); ?>"
                 class="absolute left-0 top-full pt-1.5 w-56 hidden group-hover:block focus-within:block z-50 animate-in fade-in zoom-in-95 duration-100 before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-2 before:block">
              <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 space-y-0.5">
                <a role="menuitem" href="<?php echo esc_url(home_url('/tools/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 focus:bg-slate-50 dark:focus:bg-night-800 focus:outline-none transition">
                  <span class="text-sm">🛠️</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Digital Tools Hub</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Photo Resizer, Age Reckoner...</div>
                  </div>
                </a>
                <a role="menuitem" href="<?php echo esc_url(home_url('/current-affairs/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 focus:bg-slate-50 dark:focus:bg-night-800 focus:outline-none transition">
                  <span class="text-sm">⚡</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Current Affairs</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">5-Minute Prelims Fact Sheets</div>
                  </div>
                </a>
                <a role="menuitem" href="<?php echo esc_url(home_url('/community/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 focus:bg-slate-50 dark:focus:bg-night-800 focus:outline-none transition">
                  <span class="text-sm">💬</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Aspirant Community</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Debates, Queries & Peer Review</div>
                  </div>
                </a>
                <a role="menuitem" href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download target="_blank" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 focus:bg-slate-50 dark:focus:bg-night-800 focus:outline-none transition">
                  <span class="text-sm">📄</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Study PDFs & Dossiers</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Monthly Compendiums & PYQs</div>
                  </div>
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>
    </nav>

    <!-- Desktop Navigation More Menu Controller (Fix #47) -->
    <script>
      (function() {
        function initDesktopMoreMenu() {
          const container = document.getElementById('desktopMoreMenuContainer');
          const btn = document.getElementById('desktopMoreMenuBtn');
          const panel = document.getElementById('desktopMoreMenuPanel');
          if (!container || !btn || !panel) return;

          let closeTimer = null;
          const CLOSE_DELAY_MS = 150;

          function setHoverState(hovered) {
            if (closeTimer) {
              clearTimeout(closeTimer);
              closeTimer = null;
            }
            if (hovered) {
              container.classList.remove('is-closed');
              container.classList.add('is-hovered');
            } else {
              closeTimer = setTimeout(function() {
                container.classList.remove('is-hovered');
              }, CLOSE_DELAY_MS);
            }
          }

          function openMenu(setExpanded) {
            if (closeTimer) {
              clearTimeout(closeTimer);
              closeTimer = null;
            }
            container.classList.remove('is-closed');
            container.classList.add('is-open');
            if (setExpanded) {
              btn.setAttribute('aria-expanded', 'true');
            }
          }

          function closeMenu(returnFocus) {
            if (closeTimer) {
              clearTimeout(closeTimer);
              closeTimer = null;
            }
            container.classList.remove('is-open');
            container.classList.remove('is-hovered');
            container.classList.add('is-closed');
            btn.setAttribute('aria-expanded', 'false');
            if (returnFocus) {
              btn.focus();
            }
          }

          function toggleMenu() {
            const isExpanded = btn.getAttribute('aria-expanded') === 'true';
            if (isExpanded) {
              closeMenu(false);
            } else {
              openMenu(true);
            }
          }

          // Click toggle on trigger button
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            toggleMenu();
          });

          // Keyboard support on button
          btn.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              openMenu(true);
              const firstLink = panel.querySelector('a');
              if (firstLink) firstLink.focus();
            }
          });

          // Hover with ~150ms graceful close delay
          container.addEventListener('mouseenter', function() {
            setHoverState(true);
          });

          container.addEventListener('mouseleave', function() {
            setHoverState(false);
          });

          // Focus-within: when focus enters panel, keep it open
          panel.addEventListener('focusin', function() {
            if (closeTimer) clearTimeout(closeTimer);
            container.classList.remove('is-closed');
            container.classList.add('is-open');
          });

          panel.addEventListener('focusout', function(e) {
            if (!container.contains(e.relatedTarget) && btn.getAttribute('aria-expanded') !== 'true') {
              setHoverState(false);
            }
          });

          // Escape key closes menu and returns focus to button
          document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Esc') {
              const isOpen = container.classList.contains('is-open') || 
                             container.classList.contains('is-hovered') || 
                             container.contains(document.activeElement);
              if (isOpen) {
                closeMenu(true);
              }
            }
          });

          // Clicking outside closes the menu
          document.addEventListener('click', function(e) {
            if (!container.contains(e.target)) {
              closeMenu(false);
            }
          });
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', initDesktopMoreMenu);
        } else {
          initDesktopMoreMenu();
        }
      })();
    </script>
  </header>
