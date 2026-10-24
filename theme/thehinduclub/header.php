<?php
/**
 * The Hindu Club Header Template
 *
 * @package TheHinduClub
 * @version 2.1.0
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

  <!-- Google AdSense Auto Ads Integration -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9196669065377363" crossorigin="anonymous"></script>
  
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
  <link rel="stylesheet" href="<?php echo esc_url(get_stylesheet_uri()); ?>?ver=1.1.2">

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

    $tool_seo_meta = array(
        'tools' => array(
            'title' => 'Digital Tools Hub & Aspirant Utilities Directory — The Hindu Club',
            'desc'  => 'Official The Hindu Club digital platform directory. 100% free client-side tools: Photo Resizer, 22-Exam Typing Simulator, Age Reckoner, and CPT Drills.'
        ),
        'tools/age-calculator' => array(
            'title' => 'Age Calculator for Government Exams (UPSC/SSC/Banking)',
            'desc'  => 'Calculate your exact age and category relaxation (OBC/SC/ST/PwBD) for UPSC CSE, SSC CGL/CHSL, IBPS, and Railways notifications as on any cutoff date.'
        ),
        'age-calculator' => array(
            'title' => 'Age Calculator for Government Exams (UPSC/SSC/Banking)',
            'desc'  => 'Calculate your exact age and category relaxation (OBC/SC/ST/PwBD) for UPSC CSE, SSC CGL/CHSL, IBPS, and Railways notifications as on any cutoff date.'
        ),
        'tools/typing-test' => array(
            'title' => 'Typing Test for SSC/Railway Exam (WPM Checker)',
            'desc'  => 'Official TCS iON pattern typing test simulator for SSC CGL, CHSL, RRB NTPC, and Court exams. Check real-time WPM, key depressions (KDPH), and backspace accuracy.'
        ),
        'typing-test' => array(
            'title' => 'Typing Test for SSC/Railway Exam (WPM Checker)',
            'desc'  => 'Official TCS iON pattern typing test simulator for SSC CGL, CHSL, RRB NTPC, and Court exams. Check real-time WPM, key depressions (KDPH), and backspace accuracy.'
        ),
        'tools/descriptive-typing' => array(
            'title' => 'Typing Test for SSC/Railway Exam (WPM Checker)',
            'desc'  => 'Official TCS iON pattern typing test simulator for SSC CGL, CHSL, RRB NTPC, and Court exams. Check real-time WPM, key depressions (KDPH), and backspace accuracy.'
        ),
        'descriptive-typing' => array(
            'title' => 'Typing Test for SSC/Railway Exam (WPM Checker)',
            'desc'  => 'Official TCS iON pattern typing test simulator for SSC CGL, CHSL, RRB NTPC, and Court exams. Check real-time WPM, key depressions (KDPH), and backspace accuracy.'
        ),
        'tools/photo-resizer' => array(
            'title' => 'Passport Photo Resizer for UPSC/SSC Exam Forms',
            'desc'  => 'Compress and resize passport photos (20–50 KB), signatures (10–20 KB), and thumb impressions for UPSC, SSC, IBPS, and State PSC forms. 100% offline client-side privacy.'
        ),
        'photo-resizer' => array(
            'title' => 'Passport Photo Resizer for UPSC/SSC Exam Forms',
            'desc'  => 'Compress and resize passport photos (20–50 KB), signatures (10–20 KB), and thumb impressions for UPSC, SSC, IBPS, and State PSC forms. 100% offline client-side privacy.'
        ),
        'tools/computer-proficiency' => array(
            'title' => 'Computer Proficiency Test (CPT) Simulator for SSC CGL',
            'desc'  => '15-minute qualifying computer proficiency test (CPT) drill for SSC CGL Tier-II, CHSL, and High Court exams. Practice MS Office, Windows, and Networking questions with instant scoring.'
        ),
        'computer-proficiency' => array(
            'title' => 'Computer Proficiency Test (CPT) Simulator for SSC CGL',
            'desc'  => '15-minute qualifying computer proficiency test (CPT) drill for SSC CGL Tier-II, CHSL, and High Court exams. Practice MS Office, Windows, and Networking questions with instant scoring.'
        ),
        'tools/exam-pc-tester' => array(
            'title' => 'Exam PC & Browser Diagnostic Tester for CBT Exams',
            'desc'  => 'Diagnose keyboard key functions, mouse click reliability, screen resolution, browser version, and internet latency for online CBT exam centers.'
        ),
        'exam-pc-tester' => array(
            'title' => 'Exam PC & Browser Diagnostic Tester for CBT Exams',
            'desc'  => 'Diagnose keyboard key functions, mouse click reliability, screen resolution, browser version, and internet latency for online CBT exam centers.'
        ),
        'tools/mock-analyzer' => array(
            'title' => 'Mock Test Score Analyzer & Percentile Predictor',
            'desc'  => 'Analyze mock test performance, negative marking penalty, accuracy percentage, and weak subject areas for UPSC, SSC, and Banking aspirants.'
        ),
        'mock-analyzer' => array(
            'title' => 'Mock Test Score Analyzer & Percentile Predictor',
            'desc'  => 'Analyze mock test performance, negative marking penalty, accuracy percentage, and weak subject areas for UPSC, SSC, and Banking aspirants.'
        ),
        'tools/rank-calculator' => array(
            'title' => 'SSC Normalization & Rank Predictor (Official Formula)',
            'desc'  => 'Calculate normalized marks, percentile score, and All India Rank (AIR) across exam shifts using official SSC Gazette normalization formulas.'
        ),
        'rank-calculator' => array(
            'title' => 'SSC Normalization & Rank Predictor (Official Formula)',
            'desc'  => 'Calculate normalized marks, percentile score, and All India Rank (AIR) across exam shifts using official SSC Gazette normalization formulas.'
        ),
    );

    $page_title = wp_get_document_title();
    $page_url = esc_url(get_permalink());

    if (isset($tool_seo_meta[$current_uri_path])) {
        $page_title = $tool_seo_meta[$current_uri_path]['title'];
        $page_desc  = $tool_seo_meta[$current_uri_path]['desc'];
        $page_url   = esc_url(home_url('/' . $current_uri_path . '/'));
    } elseif (is_front_page()) {
        $page_url = esc_url(home_url('/'));
        $page_desc = "Free UPSC, SSC & Banking preparation portal. Daily The Hindu editorial analysis, 5-minute current affairs, job alerts, and zero-server-upload photo resizer & typing tools.";
    } elseif (is_single()) {
        $post_excerpt = get_the_excerpt();
        $page_desc = !empty($post_excerpt) ? esc_attr(wp_strip_all_tags($post_excerpt)) : esc_attr(wp_trim_words(get_the_content(), 28));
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
      <?php if (is_page('photo-resizer') || strpos($page_url, 'photo-resizer') !== false) : ?>
      ,{
        "@type": "SoftwareApplication",
        "name": "SSC & UPSC Photo Resizer (20–50 KB)",
        "operatingSystem": "All Web Browsers (Chrome, Safari, Edge, Firefox, Mobile)",
        "applicationCategory": "UtilitiesApplication",
        "offers": { "@type": "Offer", "price": "0", "priceCurrency": "INR" },
        "description": "Client-side image cropper and compressor for UPSC, SSC, IBPS with date stamp and KB compression."
      }
      <?php elseif (is_page('typing-test') || strpos($page_url, 'typing-test') !== false) : ?>
      ,{
        "@type": "SoftwareApplication",
        "name": "SSC Typing Test & DEST Simulator (2000 KDPH)",
        "operatingSystem": "All Web Browsers",
        "applicationCategory": "EducationalApplication",
        "offers": { "@type": "Offer", "price": "0", "priceCurrency": "INR" },
        "description": "15-minute SSC CGL and CHSL typing test simulator calculating WPM, accuracy, and key depressions."
      }
      <?php elseif (is_page('age-calculator') || strpos($page_url, 'age-calculator') !== false) : ?>
      ,{
        "@type": "SoftwareApplication",
        "name": "Government Exam Age Eligibility Reckoner",
        "operatingSystem": "All Web Browsers",
        "applicationCategory": "UtilitiesApplication",
        "offers": { "@type": "Offer", "price": "0", "priceCurrency": "INR" },
        "description": "Calculates candidate age and cutoff eligibility for UPSC CSE, SSC, and Banking notifications."
      }
      <?php endif; ?>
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
      'upsc_year'        => 2027,
      'upsc_days'        => 215,
      'ssc_title'        => 'SSC CGL Tier-2',
      'ssc_days'         => 59,
      'vacancies_format' => '25,000+'
  );
  ?>
  <aside class="bg-ashoka-900 dark:bg-black text-slate-300 text-xs py-2 px-4 border-b border-ashoka-700 dark:border-night-border transition-colors" id="aspirantTelemetryRibbon" data-upsc-days="<?php echo esc_attr($thc_telemetry['upsc_days']); ?>" data-ssc-days="<?php echo esc_attr($thc_telemetry['ssc_days']); ?>" data-vacancies="<?php echo esc_attr($thc_telemetry['vacancies_format']); ?>">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 font-mono">
      <div class="flex items-center gap-3">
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
        <span class="hidden md:inline text-slate-500">•</span>
        <span class="hidden md:inline text-slate-200" id="ribbonSscTicker">⏱️ <?php echo esc_html($thc_telemetry['ssc_title']); ?>: <strong class="text-amber-400"><?php echo esc_html($thc_telemetry['ssc_days']); ?> Days</strong></span>
        <span class="hidden lg:inline text-slate-500">•</span>
        <span class="hidden lg:inline text-emerald-400 font-semibold" id="ribbonVacanciesTicker">🟢 <?php echo esc_html($thc_telemetry['vacancies_format']); ?> Active Vacancies</span>
      </div>

      <div class="flex items-center gap-3 ml-auto">
        <span class="hidden md:inline text-slate-400">⚡ 100% Free & Open Access</span>
        <a href="https://t.me/thehindubackups" target="_blank" rel="noopener" class="inline-flex items-center gap-1 bg-sky-600 hover:bg-sky-500 text-white px-2.5 py-0.5 rounded text-xs font-sans font-semibold transition" aria-label="Official Telegram Desk">
          <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.121l-6.871 4.326-2.962-.924c-.643-.204-.657-.643.136-.953l11.57-4.461c.535-.194 1.006.128.832.942z"/></svg>
          Telegram Desk
        </a>
      </div>
    </div>
  </aside>

  <!-- 2. BRAND HEADER -->
  <header class="bg-white dark:bg-night-900 border-b border-slate-200 dark:border-night-border sticky top-0 z-40 shadow-sm transition-colors">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
      
      <!-- Brand Logo & Centered Slogan (Universally Aligned) -->
      <div class="header-brand-block flex flex-col items-center justify-center text-center leading-none shrink-0" id="headerBrandBlock" style="display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; text-align:center !important; flex-shrink:0 !important; margin:0 !important; padding:0 !important;">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-flex items-center justify-center mx-auto" style="display:inline-flex !important; align-items:center !important; justify-content:center !important; margin:0 auto !important; text-align:center !important;" aria-label="The Hindu Club Home">
          <!-- Light Mode Logo: Red PDF Icon + Deep Black text on transparent background -->
          <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAMgAAAAiCAYAAAAah5Z6AAAQAElEQVR4AeybCZhdRbGAq8+5y+why5BtssxMZrLJTngSFAHZlEUgIPCJoLKERQFBDfjUB3wIsn2AEAIiIJtohOhD4amokJAgiGCCgSwzmSwMIftMZr3bOef9debeO+fOvRMgL37v8+MOXae7q6qrqquq+/TpGywp/hU9UPTAoB4oLpBBXVMkFD0gUlwgxSwoemAXHigukF04p0gqeqC4QIo5UPTALjzwL1wgu9BaJBU98G/igeIC+TcJVNHM/x8PZBfIgrO++LWu6fVrnfrRO3oba9q3TJ3Q+X4a3ps2oXPDiIqexBeO27zkNwvm/Pbvfy/bU+ZOq66umFpXd/SUSZNOQmYYKJaiB/5lHtB8I9eOa6ytPeTDKMkukGlr3/lW6daNE63erqElnTuHVLdtqxjVtt2HMW07Ksbt7CoNJ+J7V48cfXPbunW3zp8/v/TDKAjyjBkzpmzqpEkHAhdg5M1TGhqedoYMeUds+wX4rp00aVLWHvp7qtg4Y7/GurpP5UBt7aenNjQcPmXs2OEZRdOmTYtMra//BLZ9JsirfWw+UO1vbGwc4dMY79dpucozpa5uH2QF52DX1dUNYV410A+dXFu7L/RgMdCqGwfIUrlqm9KmYRP9GUCu/Wm9ildedDfCX4XwoH66/UXniq5DlF/HZUD7DQ0NU5VT56hzVVyG7tfYOLmu7uCJEyeWKN+eAnwyeXJ9/WG+jvSc0rpnpOez26rU98zlkypbZdK+wB0y5I8IXGDZ9uepP7D0OzPlxqWrV7yuLvG6gZ4e8Xq6+9qJhIgRcR1Hxk8Ybw448MDLbGPmLlu2rFzSf/UTJpw6vaHhBiZ75OTJkytBM4JnoJSXl0/wRG4TYx40xlwDwyzLmHE+izHbm5ub4357Dz4IeNQOhZ6ybftlOwih0CLULPRKS4+i9ksqlap2Re7DtpeCvNqHYf6QsrJ9jese59MY79dpmT6PZd1dU1MTxQfHT6mv/x1J++uoZS0JiSyB/ophI4CW1YfMEH6chX2LgrK0DW1h2PM+F4vFRlmW9ZziBgPlZZNRPX9trK//FYv83PHjxw8Fn1NMScnRJMbzIBcGZWk/5Lo/prarSkrqqX8B5PCojczhV6FQaCy0PVasUOhm5ObEBuELsfMX+G067d0uEcv6JPnm+xYhC9N5dyi4BLm3BdwHFuu9TZvO3Lhl+xWlnztppJzwBZFTvyjyeeoTTxU55XSRk2eJ7LO/IFQs/jOppEyqrZW6ffb56pZE4sGVixfrYlBFB8cSif8kmH8hiZZOaWj41eRJk36kK1eJCuFksg0jN2t7IBjP6xmIG7T/EQme53UXGgI+xgJtz9Acx0myYxRcpMzfc1zXYUw34GTGBGucHmttbU3hg32NZZ3AgjiJ+U4nAcan+arB3zRy5MjMxuJZrjvovF1jHGS5yGCHSksYpEL3CPRMsy3rNLGsR8sikT/qzhlk9ywrBV8yiMu0PWN8OzDeYa4FfaC8oVSq4NyVtjuALzsZlwJyi+dtIieUlov/CD1kd8HeBuQU/JQSz9uegxykY1VWVDxUve39u8affuZo6+65Ys67UMzd94u58VYxs68Q87OnJPa9GyQ5fG+Rt5aKtfAvkli5UibwNhm9fdvZa99++57rRKyKqoqOeDKZRLkYkTpA3w5zMISV1qfdpFIa6DznMxHXFeno49qzz40bN2rg83Smtez0XDe7eKIdHT2ZREnTg1UsZFk9JGyKORZMEsYqXp1fMAkZZ/DHfsMqK29LC/aY96A7mcWmwU6/U1y3oLy0jIIVug7G1sdYJJ/NMODnVNrGDCpbexwQ6LgREUPsKJL/Z0wqJpLdUGRP/BkTM8agPk9YB8mCujz8h0YwiRjwf1pkVpR3Zuj+ueLddYfID28QeWWJyMMPilz/A/F++ZRILCZOJCpueYgjV6dYV10m7UcfJu8ee7hEzjtLhj360MzJxxw2KlRemeR16ZEAORMgKK0ZRKdlecbTnMhgsjVxM5pcWcSebBAA3fkLBaENe7MOfGfr1rhhxgV1G+Oy+l3+VFb+jscg5tZL5TEZXZQ08wu2lGDIl6Y0NMyC6nDEKvhGhSY4JLZq1aoYbwTWkWI+GqCrlqPXHD3n+yM9L06tQJVbeHPqIvRSqZS+QQZNzLLu7oJzz5X2kXodnuflyzSmO7IbG0NQM5tfEl8XnG+Qb1dtMtZYW9t3Su/Bh8jO0WOkY8YM2d7RIVu2bZOehgZxS0oFr4njepKMRMQLh2R0sleqYj0S7+6Q3mTM8XZsTaxr3RguDYdtDMrqY+KOvtbTCFPR25skebI7dhqvlTFezsIJ8YEWhUDceBYuFuf8g/j4vQq4eTLHOU26wPElO4pEK+gkFkO753lsVFnWJPbvzPZyG3Hl5UimCRQck+Vy0scUZBSkZxhJ3CoW5k3TJk4cBeNW5DIkQ+2vVRe95GBvEB0HqF2DLiBb5BgJhU5GDq8GE0MvKrWXB/6isC0Ld4nfzuNg8+iIRpVegDQ4ilhO4wP5SuJ0E0fuW6mv0ssCf4Qef03BzTHhhMOZhePnA3KiGWCs3ngSQjF6kZHBZ2ro4oZCuujzNyucBt33Q4C/YK5ZO9vaQps+dbi0feUCee/wI2Xpiy9K674HSOvZ58jm006XjaGQbE8mJMlbUKMQt2xxwxEZXRKRodGoxFk3z4aHnR+1zbk4V41Gd18hEWwS/wYcshlY7lZVfQXb8gyGL4XssJ/wDQ33k+ir+EBrYcwLtM9GWtB4q3HixCk4+mki/jJj7wCuIZnm4K2nh1ZVvTK1ru4ExiCCJ8VyHA04KugECoixxrJOmlJXdxoL7Az9uEXm/gGW/ia7XIjdFUQCY1QezdySwfNdoW+SXGJ+rzZl23PDjkMOS0c+2cf0LWxj/GD6mODDdZ/xHGc/5n8kfn0JYEpBhr42R7XD9KOdt59uTpmk6yOmn2xcfuInLUtl9OlN0wJVvKSkROkB1ODN+vr6ccTvEQKxGL/eiZ3Xwv1t6jv46H+NRXMB/TiLNs+f5E0P9nbqJoIM/WDfjJyWNGwhZs9wS6XyT3MTiY3g1wM+nSTcSO48ypE+guz8N7QxJcz3FOVJj2kmn14k/75VW1s7EpuyxXp58eJ1Gxom71z3zHynZ8XbUtbQKMnebnE6O2Xb0/Pl3ccfle3P/U6S3d2SEiMp9rq4R0272rZkmG15kZBpFGPGZKUGGjijCtib5B3loz0ve6Tx+zwIrAX9DGQspJ4N1DFmDHAUE/wpE7kdNi0W15EzOMr9gc6p0POumhm7L2+tZ0n4U+HBVzxtWz/W8gJrcYNmLOs2PqafoT1fLOtRxs9gRKESyywA7MULuSzgHC4n/EDTLpzQgSHYHmZDOZEj0C3o9JMzQPab4DOJ2onMPJ3Yu8kkEttWNDUt8mz7ZPynN1T+2AGP/flon0LS6ULMyMxhgeYvahZsijeWLqQcunawuZubxpS2PwhI4H1w/gvE7zzGDS3ITy4wqXbmWWj+cXR1EcuDsO1gZAwBNCcUqpj7CMuyKpA/AfxwYCSgtDH4YRj6xnmhkIEvL9/QVwnvuWnQMTUicjjjbo3a9l84kmav461Zs2ZNmn7EEaOiD85bMeE7l0vNlRdJzfeulgn33CoT5t0pE6++RGqeWyDW2BqJ7723aOQT3GmpN7Ud5nDEuaoHlL7O0FO4kJ3dGLYVyAsQhoYAdUD5wNHgy8CdMXncuDHsGJUhz/sxuMytEKT8At1Cz9xpkyY15lN3G2Mcx7E4RvXiyLwEQqfDrZO/QAjKLn0RsCCCrDMBDWgALcSdVxa+TSOZTroVqEickFte7tP4VtFEeIaBmwIsfpMkHAfvKL6hemEuaJtnzAcmPjs6ooi0L3Xwh3/Nb1kPM69G/ILKfF5d8OTPG9DbEZrHA44iLjKG06gYKAFfd7FAdmJ3ocUlLPIuO5lsd0Xy8m2grEwfW9SOqWyYD3H0qlK8BdKt5SZBvJTrRcJixtSIm0xJ1Q23SunZ54obdyV0wAypuONe8cbX8XaJSTwWl3gcwPIUUlxjqWBagxf0WOwGNjs2G/HgfINR2CGrwpZ1DA47JMijjiYp/ps654iBvmrPmLN8Xoh+vQcetuep/XosypGGCsNR5gP9kDNoD3f4KF2PHXnfUPjCco3RTYiIDaKUqwWlJG3b4a1G7mpvt8DwJtULiAPQO6g/ILxTEo/vgDeMFvUpVX5xLauMmEcGUohDD78R9Qzmc/IslgqFuuFLDRy7q37a5v1x1mnKlzUsHuNGbMahUvHD2yVZtZckOtol8e4GPsRTEn9/kzi9vRJrfU8SoYhYMw8X2f8gifPRHvccriBcjjpe3iRUQRY8r4zoVLGiqbLYD9twvXC4BOP12yI7hmRAnLy4orn5FIQ+BCFnN2HH+wy4EMHIwYPbrcKOhUqvBHnMN09EiED27XTGYE4e/V+P0GOuxbGjgCYS0cF4TC9A7EP5i8LncZwPY7+ZXlMzjB8+D+PsPlO/FfrEiOo4lrbWVHllBRvaP9Bz/9utrTt04eZx9CF8Gwx5A39ebhF4TlAhqj7mAs8Y8U+wSeZtZgV4B6Is9B6vyP4FwmeyM6JaZORISdpc6/IWsRumSPjQgyV00EHiYm6qrFwip58pqeHDpfScr4iZvq8kPTdSbZknbbEed12vV4VmACe4TO4h1/O+QIDOIUIvWCJDMvRgjfjX6N8Iv34v0MwtnG/CGD0lF0swPK+Ob5TfE43HWEC6G2VZ6I/kVWkjm5JF724DXxsfCglAlxIHDUbaFzuY3/pC4wvgPJNKZezO1LlsxrhWd3eWhg8+D+T/0s2PbmJZ21ng6h9CkCtGe9jvbyLUHrtvVqbSBoCrt0ZcaHzZKS19HZmLxZjFZOsiPqZnw+uJ4wynxhSeweJ5TSaZPIoN7cCVa9bcqySMoWhrABjj24DD1acKOQwMimJrFL/6ducQ6TA4VdLZ6bCC8uxgTJyc/A1wBvGYD/vAYlxjRigSPVqJ8AuqdLe+K73Nq6Vz7QZxjC387ie9Pb0cp2KS3LlDQjNnijV9muxY/Jqsm/Nt2bnqbSkJl3nHevY/Jxx+wN+6Oru6TMAcYzh1GNO2qrn5+RUtLc/z0bUew6N9GvufGOxg6GJuZB6Hnn++FwHNA4H9o0ToGoI5kfo4wNeMLObNS01EQPwDnXExplxE6ErOH7xxBD8F8oeALs77wGV/twEXLJG4bWuCRXF6SZAQaPtzYzNQvgDab2rEV6HvInRs8TG7evA7QMi2fV9geGlmfgOGVMbCYaexsXEsN0L6Bj1lAN3vonOZlUqtohMl4RBHa2DxvFGKwjal5+3YSsMGpk4cYrGjWXCPwliXxhsxpoEY3sPb5Fyxbf0eUlIOoNtWH06ZOHEit0YcQ0QQSMlh8zsBH8ZBFDomTQqJHAjN9zl1TjGIZkdg6jnoTIfjkrxMXj4NQv8dIFVu4ehWqZjsAtGvy0S0TRWcpgAACfVJREFURLzycolFLXGjEel+b71sf2u5dKxeJQ7Xu93bt0mktkFkSp2Ea2qkNFwp66silX/7/mljh9ihcBgeslPlZgFDL8dpG9jlV+CUa3BiMkvsb3jw2QRAA5O3IzBLw6/YKXg29g/paxFQ5V9EfZ247nnwPED75qTnTY+7ru5oGoQquPN2IXAb3VTqlhVNTd8Dvs/OdgX2/w18XkFumGveEIGzaaudeTwgooCWPDpzM4wzViTyEm/Ci5Xpg4Azj6c8PHSBazMHwJ9eGgr93XLdf9L+qjGmLIehv/PKO+vWbbIdJ4Ru9Vc/Jd0iS48gTldHjJnlGXNUGp2t8KmHf7tqampKWQCXZQm5DZuFciEx3gEak3gGCvOvCxmzxAuF/gHxEd7u1SRioeQX5Oicw/hbTyW4QnL+GD+J+T4B33dzCIGObdseCQ5rAEmTcUOw5Xo2ldV07wQGFh3j/1MUxvfRkqGwtLduEDcclbKTTpBUyBK3eqT0Di+VZPUI8aqGSFtLs7z/4gtSe9V3xZv9Nblv9iEy7/z68S+GNv3B1FV+eUhllTiJPP9HjGWNRksDDtZVWWiBWFjkkay6Y+qOAXt/gcZ8/Au0V/ux/S3X5YUoMpXAzoL3JBxwZqi3d3NLS8tO5cLJEa0HArxsQpJJamEn3ouA9X1HDGQWCXO7EeaywEK+jsvn8DwNqnAZUegbRV+DVaajo4LbpOdJuJvyBeRi2PX94wxJUFAfdpRCq6ceCqiPcgXQQ88b+Od/aGrRN2be71BKYFLjiNPtyLsTQRonRQchJZa1LcIfC4BdMkjKtg20sYx/GUxeHMGJ6gH2gqcO24akfWUpLQjExuJFYxPTHmzKWyA6X2A4UPAKmfHhsrKycjaEwpuGMRXIbQAqgnrTbQ/8cm1nDUtEo2Ynv54vvfZq2bx0mbx1/Q+kef4vJFZWKZuWLZM3v/l1adu8WTY88ogsveRCuT72krx02n4y48iTxRpVunfT5ORn3GGRoXaCvYjZq/AB0O3iYCZUaMfwGGLcSKQEw/KSmTFW3PPiXjI5H6f2BOVCszkHf5pxZ9I+GagBGqW09Bv+bgczdBscKugECogcfalUqoxFUNChnkgoZVkFEzUr0vNsbcNbonUBiHihUESPffjiTuaypABPFoXNnDqdKBuLlUV+hAby9V8G3Le6peV1HebY9g781Kbt3QB+K/a2JvhjfoMfEY1J7OjsXADPk+h3dqUHZ45nbmFsgn0ApzFWWXd3iBi9R5J/ZJsZZ9nxeNjxPNQMkP3B3S426yeULet4PGnili18RwCd0tXd7dcxPnO6u3v8dk8iLi4HnVbTI2tqojLMlMj+iWqpckskNrHUJFwHuygquQAY1+UE4xVymsfOY8KeV0Idzhvqumw6JrJy3br1OOsSHF9wdxow7prKSER/ALKRmbfolBdLS6mjgF9s2y4fjBeGqO26Za7rhtDvLwRwOcVYFiJFjzEFFxnMme8YWb169Q6YL0dfwUsJeIUFSXy9KjGmoP3KMxhgYw+yr+ac/XiGh4W5Fdxbmf5HqvmW5A3yp9bW1l7PGD95CoxXex/bvHlzD0G+mqz/LXbQLMAJyjJmimdZpdjErgpiQIlXVZWtbG5ehL6CNiO/E9iGDqrcwVx5lzjR6F7o8N/qudTBe8hKEpfrVq1d6+vMLpA3E87vt5VUxNpLypy2aKmjtUJbOOq0Z/qREmdbRbnTHTfJvdvFq4kOlZ5QSkaXD5NR7SU7hoUr7up1YgQeFWkbUKhFd/1feqnUAtARIKewU4bUUUm9uTBGkzaHrh3bcXQn8FasWfNz+I/FAc8huNBOlgC/gTHXueHwJs65Om4o/fxiTIVl21l9luOU4+nsgskZ4Hkcz41CBfoLLhBXJDqtulr/GYOdMzbTMUbxGfku3zz/ZMwVGXKwxoOVIddl2o4lxuT5LMgr0t9j7t28dvR/CjqBm6J7oOQcaY3jPEpCFrq5gbVwQWYrG9NNfKf5H7R2e/sT4K4DOjIj2Pnaad+2as2aW6g9FmMHK+Mskvta+FYDTBUKhXYMG3aAaLVEosxVYwSlv6BPceorV1z3ZuBP/VRhuLecHPgi8bqVeCAiSBVxbXtI2JgRYEcBOQX9DuN0YfnfGUoExxS8lQj6JnG5S3EK2KeVyGJXrl0+evQRTWPHHbVq1PgjC8LI8Ucun1B7ZMteYw+rfLP3nKbl77z1+OZFyaaWlrcqlnbMfuWVV7+VdFMzMfxcZnAZ8HUMOctLJj/BTnDRqvXr12LAs9AvxzmXQLvYr133Ipz5MEehNVhzMeMuU5oCVl+Kk7/D8WAdNC0pArWI4J+UEpkJ/QzlU1BZ7PDHx1Kp/dB3i/66TKASyJuj9CAw7lL4v+bFYm+qUIXeVGoNgbgB+74R5GX817H7Gl7ZK7l6XQx9to4P8oD7Bgvszne2bu1hI/gjsq8M0unrm29OV1fX+6orDUl2+MeQdWaQV9vgzmfD2OQ4jv5jxiv98SIXK60QwH8pdl7gOs5hK1taTmT+L6V15FQr1q5dzzxnI+NL8D9M/TrJof+idicy2tPtLdR/pf9TnRc++SxJc19GEHPsQv6NjjH6PyRpvC4koY8Gpx/MhKWPs7m5Ob6qqek2OxY7lNPDyciarfOAejyrdgpzfxbZvyG+V6PrUmzx5wfPFbTn8mP0NniFWL/R6zhniOOcCO1KeM/g++wYFuPv+WZ8GVv/C9kXMaZvvOddaovcRh7oreGNzFPzMEsjll9lo5iJzUf4Y1x3ttqH4f/BPOeqzgxkF8gbb7yRvHvxq6/dsuiVRbctWfLyruBHS19/fcG9v/35wuNu32/RJ66L/PmzP9rvz3Me0Ssz2bht2yqUPA7cB8zFCfN1YWQUgnuTCd+D4+5f2dT0gF+vWfNgU1PTa5rQ4H4Oz33UDygwfh7wBM7O7lZpWbpLrYH2tPIpqCyc9uK6det0N2PuPqfHW+fXSg8C4+bB/8iqd9/N3oxt2LChjeRagH33BnmxZy4yfqk/bHHMWwf9Jzo+yAPu3hUtLc+h0V29du0yZN8dpNO/nzFPcvzQiwjYsiUFfn6QV9vgHtZLBuYSo/2kjlf8YADPPOx8SHUjOQkMWpDZjhz18/nUh5DYQ4C9kDGUWtsjqWfSv1DnhU/0tmegPIeYrWD8A+j9KXxvDGTI9NVv6ht4fuLPo7l5IfHcqnT8uhwZP0PXPOq+mDc1/Rj9C/U4pzwKarPKYPzd8D6tt3KKR/er8N6A7Aez45ub57GJvrB27drNygvP3Bxac/PjyGpK636AsT+h/xw2DcwxyS4QVVaEogeKHsj1QHGB5Pqj2Ct6IMcDxQWS445iJ88DH3NEcYF8zBOgOP1de6C4QHbtnyL1Y+6B4gL5mCdAcfq79sD/AgAA///h8VLuAAAABklEQVQDAJtHjvnIl2nzAAAAAElFTkSuQmCC" alt="theHINDU.club" class="h-8 sm:h-9 w-auto object-contain block dark:hidden mx-auto">
          <!-- Dark Mode Logo: Red PDF Icon + Crisp Pure White text on transparent background -->
          <img src="data:image/png;base64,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" alt="theHINDU.club" class="h-8 sm:h-9 w-auto object-contain hidden dark:block mx-auto">
        </a>
        <p class="brand-slogan text-[10px] sm:text-[11px] text-slate-500 dark:text-slate-400 font-medium tracking-tight mt-1 text-center w-full block" style="margin:3px 0 0 0 !important; text-align:center !important; width:100% !important; display:block !important; font-size:11px !important; font-weight:500 !important; line-height:1.2 !important; color:#64748b !important;">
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
            <kbd class="font-mono text-[10px] bg-slate-200 dark:bg-night-700 px-1.5 py-0.5 rounded text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-night-border hover:bg-slate-300 dark:hover:bg-night-600 transition cursor-pointer">⌘K</kbd>
          </button>
        </form>
      </div>

      <!-- Action Items: Theme Toggle + Fast Tools + Sign In -->
      <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
        
        <!-- THEME SWITCHER BUTTON -->
        <button 
          onclick="toggleTheme()" 
          id="themeToggleBtn"
          class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-night-border bg-slate-100 dark:bg-night-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-night-700 transition shrink-0"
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

        <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="inline-flex items-center gap-1.5 bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-night-border px-2.5 sm:px-3 py-1.5 rounded-lg text-xs font-bold transition shrink-0">
          <span>🛠️</span>
          <span class="hidden sm:inline">8 Digital Tools</span>
          <span class="sm:hidden">Tools</span>
        </a>

        <!-- ASPIRANT ACCOUNT & PROFILE CHIP -->
        <div class="relative shrink-0" id="headerUserWrapper">
          <button 
            onclick="handleHeaderUserClick()" 
            id="headerUserBtn"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-ashoka-800 dark:border-amber-400/40 bg-ashoka-800 dark:bg-night-800 hover:bg-ashoka-700 dark:hover:bg-night-700 text-white dark:text-amber-400 text-xs font-bold shadow-sm transition"
          >
            <span id="headerAvatarCircle" class="w-5 h-5 rounded-full bg-amber-400/20 text-amber-300 flex items-center justify-center text-xs">👤</span>
            <span id="headerUserLabel">Sign In</span>
            <svg id="headerUserChevron" class="w-3 h-3 text-slate-300 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </button>

          <!-- Aspirant Dropdown Menu (Logged In State) -->
          <div id="headerUserDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 z-50 text-xs space-y-1 animate-in fade-in zoom-in-95 duration-100">
            <div class="p-2.5 bg-slate-50 dark:bg-night-800 rounded-lg space-y-0.5 border border-slate-100 dark:border-night-borderSubtle">
              <div class="font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                <span id="dropdownAvatarIcon">🏛️</span>
                <span id="dropdownUserName">Candidate</span>
              </div>
              <p class="text-[10px] text-officer-green dark:text-emerald-400 font-mono" id="dropdownUserExam">UPSC Civil Services</p>
              <p class="text-[10px] text-slate-500 truncate" id="dropdownUserEmail">candidate@example.com</p>
            </div>

            <div class="pt-1 space-y-0.5">
              <button onclick="openProfileModal(true)" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
                <span>✏️</span> <span>Edit Profile & Avatar</span>
              </button>
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf" target="_blank" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>📄</span> Monthly Digest</span>
                <span class="text-[10px] text-officer-green font-mono font-bold">PDF ↓</span>
              </a>
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_UPSC_SSC_PYQ_Vault_2026.pdf'); ?>" download="TheHinduClub_UPSC_SSC_PYQ_Vault_2026-[thehindu.club].pdf" target="_blank" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center justify-between transition">
                <span class="flex items-center gap-2"><span>📚</span> Solved PYQ Vault</span>
                <span class="text-[10px] text-officer-green font-mono font-bold">PDF ↓</span>
              </a>
              <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="w-full text-left px-2.5 py-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-night-800 text-slate-700 dark:text-slate-300 flex items-center gap-2 transition">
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
            <div class="absolute left-0 mt-1 w-56 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 hidden group-hover:block z-50 animate-in fade-in zoom-in-95 duration-100">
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
              <a href="<?php echo esc_url(home_url('/descriptive-typing/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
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

          <!-- 4. Jobs -->
          <?php $is_jobs_active = is_page('job-radar') || (is_single() && has_category('job-radar')); ?>
          <a href="<?php echo esc_url(home_url('/job-radar/')); ?>" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_jobs_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>">
            <span>💼</span>
            <span>Jobs</span>
          </a>

          <!-- 5. More (Dropdown) -->
          <?php $is_more_active = is_page(array('tools', 'community', 'current-affairs', 'about')); ?>
          <div class="relative group">
            <button type="button" class="px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 <?php echo $is_more_active ? 'bg-white dark:bg-night-800 text-ashoka-800 dark:text-white font-bold shadow-sm' : 'hover:bg-white dark:hover:bg-night-800 hover:text-ashoka-800 dark:hover:text-white'; ?>" aria-haspopup="true">
              <span>📂</span>
              <span>More</span>
              <svg class="w-3 h-3 text-slate-400 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="absolute left-0 mt-1 w-56 bg-white dark:bg-night-900 border border-slate-200 dark:border-night-border rounded-xl shadow-xl p-2 hidden group-hover:block z-50 animate-in fade-in zoom-in-95 duration-100">
              <a href="<?php echo esc_url(home_url('/tools/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                <span class="text-sm">🛠️</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Digital Tools Hub</div>
                  <div class="text-[10px] text-slate-500 dark:text-slate-400">Photo Resizer, Age Reckoner...</div>
                </div>
              </a>
              <a href="<?php echo esc_url(home_url('/current-affairs/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                <span class="text-sm">⚡</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Current Affairs</div>
                  <div class="text-[10px] text-slate-500 dark:text-slate-400">5-Minute Prelims Fact Sheets</div>
                </div>
              </a>
              <a href="<?php echo esc_url(home_url('/community/')); ?>" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                <span class="text-sm">💬</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Aspirant Community</div>
                  <div class="text-[10px] text-slate-500 dark:text-slate-400">Debates, Queries & Peer Review</div>
                </div>
              </a>
              <a href="<?php echo esc_url(get_template_directory_uri() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf'); ?>" download target="_blank" class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50 dark:hover:bg-night-800 transition">
                <span class="text-sm">📄</span>
                <div>
                  <div class="font-bold text-slate-900 dark:text-white">Study PDFs & Dossiers</div>
                  <div class="text-[10px] text-slate-500 dark:text-slate-400">Monthly Compendiums & PYQs</div>
                </div>
              </a>
            </div>
          </div>

        </div>

        <div class="flex items-center gap-3">
          <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400 hidden xl:inline">Daily Hindu Broadsheet Roadmap</span>
          <a href="<?php echo esc_url(home_url('/editorial-analysis/')); ?>" class="text-[11px] font-mono text-ashoka-700 dark:text-sky-400 hover:underline flex items-center gap-1 font-bold">
            <span>Today's Editorial</span>
            <span>&rarr;</span>
          </a>
        </div>
      </div>
    </nav>
  </header>
