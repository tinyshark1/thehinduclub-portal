<?php
/**
 * The Hindu Club Header Template
 *
 * @package TheHinduClub
 * @version 2.4.5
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
  $ads_allowed = function_exists('thehinduclub_ads_allowed') ? thehinduclub_ads_allowed() : true;
  $adsense_client = function_exists('thehinduclub_get_adsense_client')
      ? thehinduclub_get_adsense_client()
      : (defined('THC_ADSENSE_CLIENT') ? THC_ADSENSE_CLIENT : get_option('thehinduclub_adsense_client', ''));
  if ($ads_allowed && !empty($adsense_client)) :
  ?>
  <!-- Google AdSense Manual Slots Only (Auto Ads disabled / suppressed) -->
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
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400;1,6..72,500&family=Noto+Sans+Devanagari:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Pre-Compiled Pure CSS Design System (Zero FOUC, 100/100 Speed) -->
  <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>?ver=<?php echo esc_attr(wp_get_theme()->get('Version')); ?>">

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

    // Ensure $page_title is strictly plain text (decode any pre-escaped entities like &amp; or &#038;)
    // so esc_attr() at the output point escapes exactly once and never produces &amp;amp;.
    $page_title = html_entity_decode((string)$page_title, ENT_QUOTES, 'UTF-8');
  ?>
  <meta name="description" content="<?php echo esc_attr($page_desc); ?>">
  <link rel="canonical" href="<?php echo $page_url; ?>">

  <!-- OpenGraph / Facebook -->
  <meta property="og:type" content="<?php echo is_single() ? 'article' : 'website'; ?>">
  <meta property="og:title" content="<?php echo esc_attr($page_title); ?>">
  <meta property="og:description" content="<?php echo esc_attr($page_desc); ?>">
  <meta property="og:url" content="<?php echo $page_url; ?>">
  <meta property="og:site_name" content="The Hindu Club">
  <meta property="og:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/site-icon-512.png'); ?>">

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo esc_attr($page_title); ?>">
  <meta name="twitter:description" content="<?php echo esc_attr($page_desc); ?>">
  <meta name="twitter:image" content="<?php echo esc_url(get_template_directory_uri() . '/assets/images/site-icon-512.png'); ?>">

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
        "headline": "<?php echo esc_attr(html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8')); ?>",
        "datePublished": "<?php echo esc_attr(function_exists('thc_get_post_display_iso') ? thc_get_post_display_iso() : get_the_date('c')); ?>",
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
  <!-- Dynamic Header Height Measurement for Sticky Sidebar (Entry 21) -->
  <script>
    (function() {
      function measureHeader() {
        var header = document.querySelector('header');
        if (header) {
          var h = header.offsetHeight;
          if (h > 0) {
            document.documentElement.style.setProperty('--thc-header-height', h + 'px');
          }
        }
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', measureHeader);
      } else {
        measureHeader();
      }
      window.addEventListener('resize', measureHeader);
    })();
  </script>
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
                    <!-- Light Mode Logo: Red PDF Icon + Deep Black text on transparent background -->
          <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo.png'); ?>" alt="theHINDU.club" class="h-8 sm:h-9 w-auto max-w-[130px] min-[400px]:max-w-none object-contain block dark:hidden mx-auto" width="206" height="34">
          <!-- Dark Mode Logo: Red PDF Icon + Crisp Pure White text on transparent background -->
          <img src="<?php echo esc_url(get_template_directory_uri() . '/images/logo-dark.png'); ?>" alt="theHINDU.club" class="h-8 sm:h-9 w-auto max-w-[130px] min-[400px]:max-w-none object-contain hidden dark:block mx-auto" width="206" height="34">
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
            class="w-full pl-9 pr-14 py-2 bg-slate-50 dark:bg-night-800 border border-slate-200 dark:border-night-border text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 rounded-full text-xs sm:text-sm transition focus:outline-none focus:ring-2 focus:ring-ashoka-700 dark:focus:ring-sky-500 focus:bg-white dark:focus:bg-night-900"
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

        <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="inline-flex items-center gap-1 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-2 sm:px-3 py-1.5 rounded-lg text-xs font-bold transition shrink-0" title="Exam Tools">
          <span>🛠️</span>
          <span class="hidden min-[400px]:inline">Exam Tools</span>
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
                <span id="dropdownUserName"></span>
              </div>
              <p class="text-[10px] text-officer-green dark:text-emerald-400 font-sans" id="dropdownUserExam"></p>
              <p class="text-[10px] text-slate-500 truncate" id="dropdownUserEmail"></p>
            </div>

            <div class="pt-1 space-y-0.5">
              <a href="<?php echo esc_url(home_url('/profile/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>⚙️</span> Study Desk &amp; Avatar</span>
                <span class="text-xs text-sky-600 dark:text-sky-400 font-sans">&rarr;</span>
              </a>
              <button onclick="openProfileModal(true)" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
                <span>✏️</span> <span>Edit Profile Modal</span>
              </button>
              <a href="<?php echo esc_url(home_url('/previous-year-question-papers/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>📚</span> Previous Year Question Papers</span>
                <span class="text-xs text-amber-500 font-sans font-bold">&rarr;</span>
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

    <!-- Primary Navigation Bar (Entry 14) -->
    <?php
    $nav_uri_path = $current_uri_path ?? trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
    $nav_active_tool = $active_tool_slug ?? (function_exists('thehinduclub_get_current_tool_slug') ? thehinduclub_get_current_tool_slug() : false);

    $is_typing_active = ($nav_uri_path === 'tools/typing-test' || $nav_uri_path === 'typing-test' || is_page('typing-test') || in_array($nav_active_tool, array('tools/typing-test', 'typing-test')));
    $is_steno_active  = ($nav_uri_path === 'tools/dictation-practice' || $nav_uri_path === 'dictation-practice' || is_page('dictation-practice') || in_array($nav_active_tool, array('tools/dictation-practice', 'dictation-practice')));
    $is_photo_active  = ($nav_uri_path === 'tools/photo-resizer' || $nav_uri_path === 'photo-resizer' || is_page('photo-resizer') || in_array($nav_active_tool, array('tools/photo-resizer', 'photo-resizer')));
    $is_tools_active  = ($nav_uri_path === 'tools' || is_page('tools') || $nav_active_tool === 'tools') && !$is_typing_active && !$is_steno_active && !$is_photo_active;

    $is_today_active  = is_front_page() || is_home() || $nav_uri_path === '';
    $is_ed_active     = is_page(array('editorial-analysis', 'daily-editorial')) || in_array($nav_uri_path, array('editorial-analysis', 'daily-editorial')) || (is_single() && (has_category('daily-editorial') || has_category('editorial-analysis') || has_category('what-to-read')));
    $is_practice_active = is_page(array('test-series', 'quiz', 'descriptive-typing', 'computer-proficiency')) || in_array($nav_uri_path, array('test-series', 'quiz', 'descriptive-typing', 'computer-proficiency', 'tools/computer-proficiency'));
    $is_more_active   = is_page(array('community', 'current-affairs', 'about')) || in_array($nav_uri_path, array('community', 'current-affairs', 'about'));
    ?>
    <nav class="hidden md:block bg-slate-50/95 dark:bg-night-950/95 border-t border-slate-200/80 dark:border-night-border px-4 py-1.5 transition-colors" id="desktopPrimaryNav" aria-label="<?php esc_attr_e('Main Navigation', 'thehinduclub-v25'); ?>">
      <div class="max-w-7xl mx-auto flex items-center justify-between gap-2 text-xs font-semibold text-slate-600 dark:text-slate-300">
        <div class="flex items-center gap-1 xl:gap-2 flex-nowrap whitespace-nowrap">
          
          <!-- 1. Today (Home) -->
          <a href="<?php echo esc_url(home_url('/')); ?>" <?php echo $is_today_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_today_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🏠</span>
            <span>Today</span>
          </a>

          <!-- 2. Editorials -->
          <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" <?php echo $is_ed_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_ed_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>📰</span>
            <span>Editorials</span>
          </a>

          <!-- 3. Typing Test -->
          <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" <?php echo $is_typing_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_typing_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>⌨️</span>
            <span>Typing<span class="hidden lg:inline"> Test</span></span>
          </a>

          <!-- 4. Steno -->
          <a href="<?php echo esc_url(home_url('/tools/dictation-practice/')); ?>" <?php echo $is_steno_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_steno_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🎧</span>
            <span>Steno</span>
          </a>

          <!-- 5. Photo Resizer -->
          <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" <?php echo $is_photo_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_photo_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🖼️</span>
            <span>Photo<span class="hidden lg:inline"> Resizer</span></span>
          </a>

          <!-- 6. Practice (Dropdown) -->
          <div class="relative group shrink-0">
            <a href="<?php echo esc_url(home_url('/test-series/')); ?>" <?php echo $is_practice_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_practice_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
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
                <a href="<?php echo esc_url(home_url('/tools/computer-proficiency/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                  <span class="text-sm">💻</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">Computer Proficiency CPT</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Excel, Word & PowerPoint</div>
                  </div>
                </a>
              </div>
            </div>
          </div>

          <!-- PYQ Papers (D5) -->
          <a href="<?php echo esc_url(home_url('/previous-year-question-papers/')); ?>" class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white">
            <span>📚</span>
            <span>PYQ Papers</span>
          </a>

          <!-- 7. Tools (All Tools) -->
          <a href="<?php echo esc_url(home_url('/tools/')); ?>" <?php echo $is_tools_active ? 'aria-current="page"' : ''; ?> class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shrink-0 <?php echo $is_tools_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>🛠️</span>
            <span>All Tools</span>
          </a>

          <!-- 8. More (Dropdown) -->
          <div class="relative group shrink-0" id="desktopMoreMenuContainer">
            <button type="button" 
                    id="desktopMoreMenuBtn" 
                    class="px-2.5 lg:px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_more_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>" 
                    aria-haspopup="true" 
                    aria-expanded="false" 
                    aria-controls="desktopMoreMenuPanel">
              <span>📂</span>
              <span>More</span>
              <svg id="desktopMoreMenuChevron" class="w-3 h-3 text-slate-400 group-hover:rotate-180 group-focus-within:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div id="desktopMoreMenuPanel" 
                 role="menu" 
                 aria-label="<?php esc_attr_e('More navigation links', 'thehinduclub-v25'); ?>"
                 class="absolute left-0 top-full pt-1.5 w-56 hidden group-hover:block focus-within:block z-50 animate-in fade-in zoom-in-95 duration-100 before:content-[''] before:absolute before:top-0 before:left-0 before:right-0 before:h-2 before:block">
              <div class="bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 space-y-0.5">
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
                <a role="menuitem" href="<?php echo esc_url(home_url('/previous-year-question-papers/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 focus:bg-slate-50 dark:focus:bg-night-800 focus:outline-none transition">
                  <span class="text-sm">📚</span>
                  <div>
                    <div class="font-bold text-slate-900 dark:text-white">PYQ Question Papers</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400">Official Commission Gazettes</div>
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

  <!-- MOBILE QUICK-TOOLS CHIP ROW (Entry 14) - Non-sticky directly under header bar -->
  <nav class="md:hidden bg-slate-50/95 dark:bg-night-950/95 border-b border-slate-200/80 dark:border-night-border px-3 py-1.5 transition-colors" id="mobileQuickToolsNav" aria-label="<?php esc_attr_e('Quick Tools Navigation', 'thehinduclub-v25'); ?>">
    <div class="flex items-center gap-1.5 overflow-x-auto whitespace-nowrap scrollbar-none py-0.5">
      
      <!-- 1. Typing -->
      <a href="<?php echo esc_url(home_url('/tools/typing-test/')); ?>" <?php echo $is_typing_active ? 'aria-current="page"' : ''; ?> class="min-h-[40px] px-3 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 transition shrink-0 <?php echo $is_typing_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm border border-slate-300 dark:border-night-border' : 'bg-slate-100/80 dark:bg-night-900/80 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-night-border hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
        <span>⌨️</span>
        <span>Typing</span>
      </a>

      <!-- 2. Steno -->
      <a href="<?php echo esc_url(home_url('/tools/dictation-practice/')); ?>" <?php echo $is_steno_active ? 'aria-current="page"' : ''; ?> class="min-h-[40px] px-3 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 transition shrink-0 <?php echo $is_steno_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm border border-slate-300 dark:border-night-border' : 'bg-slate-100/80 dark:bg-night-900/80 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-night-border hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
        <span>🎧</span>
        <span>Steno</span>
      </a>

      <!-- 3. Photo -->
      <a href="<?php echo esc_url(home_url('/tools/photo-resizer/')); ?>" <?php echo $is_photo_active ? 'aria-current="page"' : ''; ?> class="min-h-[40px] px-3 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 transition shrink-0 <?php echo $is_photo_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm border border-slate-300 dark:border-night-border' : 'bg-slate-100/80 dark:bg-night-900/80 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-night-border hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
        <span>🖼️</span>
        <span>Photo</span>
      </a>

      <!-- 4. All tools → -->
      <a href="<?php echo esc_url(home_url('/tools/')); ?>" <?php echo $is_tools_active ? 'aria-current="page"' : ''; ?> class="min-h-[40px] px-3 rounded-lg text-xs font-semibold inline-flex items-center gap-1 transition shrink-0 <?php echo $is_tools_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm border border-slate-300 dark:border-night-border' : 'bg-slate-100/80 dark:bg-night-900/80 text-slate-700 dark:text-slate-300 border border-slate-200/80 dark:border-night-border hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
        <span>All tools</span>
        <span class="text-xs">&rarr;</span>
      </a>

    </div>
  </nav>
