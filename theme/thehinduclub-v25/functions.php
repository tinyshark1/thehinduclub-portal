<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 2.5.1
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('THEHINDUCLUB_VERSION')) {
    define('THEHINDUCLUB_VERSION', '2.5.1');
}

// SEC-1: Security hardening (user enumeration, XML-RPC, security headers, version leaks, login hygiene)
require_once __DIR__ . '/inc/security.php';

// P2-5: Stenographer Dictation Practice Tool (CPT, Web Speech TTS, Razorpay verification)
require_once __DIR__ . '/inc/steno-tool.php';

// P2-3: Profile Settings (Mode/Theme Deck & Avatar Picker relocated from home page)
require_once __DIR__ . '/inc/profile-settings.php';

// P2-6: Health Dashboard (Tools > THC Health)
require_once __DIR__ . '/inc/health-dashboard.php';

// P3-1: Cloudflare R2 PDF & Asset Storage (S3-compatible API, server-side SigV4 signing, cdn.thehindu.club)
require_once __DIR__ . '/inc/r2-uploader.php';
require_once __DIR__ . '/inc/r2-manifest.php';

// P3-5: Tools Technical SEO, WebApplication & FAQ Schema, XML Sitemaps
require_once __DIR__ . '/inc/tools-seo.php';
require_once __DIR__ . '/inc/exam-specs.php';
require_once __DIR__ . '/inc/sections.php';
require_once __DIR__ . '/inc/pyq-papers.php';

function thehinduclub_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    load_theme_textdomain('thehinduclub-v25', get_template_directory() . '/languages');

    register_nav_menus(array(
        'primary' => __('Primary Navigation Bar', 'thehinduclub-v25'),
        'tools'   => __('Tools Quick Strip', 'thehinduclub-v25'),
    ));
}
add_action('after_setup_theme', 'thehinduclub_theme_setup');

/**
 * UX-1b: Register structured post meta for What to Read flagship posts
 */
function thehinduclub_register_what_to_read_meta() {
    register_post_meta('post', 'thc_read_items', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'auth_callback' => function() { return current_user_can('edit_posts'); }
    ));
    register_post_meta('post', 'thc_skip_items', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'auth_callback' => function() { return current_user_can('edit_posts'); }
    ));
}
add_action('init', 'thehinduclub_register_what_to_read_meta');

/**
 * #48: Register structured post meta for 15-slot daily schedule and source deduplication
 */
function thehinduclub_register_schedule_meta() {
    register_post_meta('post', 'thc_slot', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'description'   => 'Daily schedule slot identifier (YYYY-MM-DD_HHMM)',
        'auth_callback' => function() { return current_user_can('edit_posts'); }
    ));
    register_post_meta('post', 'thc_type', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'description'   => 'Slot content type identifier (e.g. editorial_1, pib_1, quiz)',
        'auth_callback' => function() { return current_user_can('edit_posts'); }
    ));
    register_post_meta('post', 'thc_source_urls', array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'description'   => 'Primary source URLs utilized for autonomous slot generation',
        'auth_callback' => function() { return current_user_can('edit_posts'); }
    ));
}
add_action('init', 'thehinduclub_register_schedule_meta');

/**
 * P2-1: Register State PSC Angle custom meta field for Editorial posts
 */
function thehinduclub_register_state_psc_meta() {
    $post_types = array('post', 'editorial');
    foreach ($post_types as $pt) {
        register_post_meta($pt, 'state_psc_angle', array(
            'show_in_rest'      => true,
            'single'            => true,
            'type'              => 'string',
            'description'       => 'State PSC Exam Syllabus Matrix (UPPSC / BPSC / MPPSC / RPSC / etc.)',
            'sanitize_callback' => 'wp_kses_post',
            'auth_callback'     => function() {
                return current_user_can('edit_posts');
            },
        ));
    }
}
add_action('init', 'thehinduclub_register_state_psc_meta');

/**
 * P2-1: State PSC Angle Meta Box for Editorial post editing
 */
function thehinduclub_state_psc_meta_box() {
    $screens = array('post', 'editorial');
    foreach ($screens as $screen) {
        add_meta_box(
            'thc_state_psc_angle_box',
            __('🏛️ State PSC Angle (UPPSC / BPSC / MPPSC Syllabus Matrix)', 'thehinduclub'),
            'thehinduclub_render_state_psc_meta_box',
            $screen,
            'normal',
            'high'
        );
    }
}
add_action('add_meta_boxes', 'thehinduclub_state_psc_meta_box');

function thehinduclub_render_state_psc_meta_box($post) {
    wp_nonce_field('thehinduclub_state_psc_nonce', 'thehinduclub_state_psc_nonce_field');
    $val = get_post_meta($post->ID, 'state_psc_angle', true);
    ?>
    <p class="description" style="margin-bottom: 8px; color: #475569;">
        <?php _e('Provide state-level syllabus connections, previous year questions (PYQs), or governance applications for UPPSC, BPSC, MPPSC, RPSC, etc. If populated, a collapsible State PSC Angle box renders below the editorial content.', 'thehinduclub'); ?>
    </p>
    <textarea name="state_psc_angle" id="state_psc_angle" rows="6" style="width: 100%; font-family: monospace; font-size: 13px; line-height: 1.5; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px;" placeholder="e.g. UPPSC Mains Paper 5/6: Direct relevance to Uttar Pradesh Fiscal Management Act..."><?php echo esc_textarea($val); ?></textarea>
    <?php
}

function thehinduclub_save_state_psc_meta_box($post_id) {
    if (!isset($_POST['thehinduclub_state_psc_nonce_field']) || !wp_verify_nonce($_POST['thehinduclub_state_psc_nonce_field'], 'thehinduclub_state_psc_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['state_psc_angle'])) {
        $clean = wp_kses_post(wp_unslash(trim($_POST['state_psc_angle'])));
        if (!empty($clean)) {
            update_post_meta($post_id, 'state_psc_angle', $clean);
        } else {
            delete_post_meta($post_id, 'state_psc_angle');
        }
    }
}
add_action('save_post', 'thehinduclub_save_state_psc_meta_box');

/**
 * P2-4: Register GS Taxonomy for Internal Linking & UPSC GS Mapping
 */
function thehinduclub_register_gs_taxonomy() {
    $labels = array(
        'name'              => _x('GS Tags', 'taxonomy general name', 'thehinduclub-v25'),
        'singular_name'     => _x('GS Tag', 'taxonomy singular name', 'thehinduclub-v25'),
        'search_items'      => __('Search GS Tags', 'thehinduclub-v25'),
        'all_items'         => __('All GS Tags', 'thehinduclub-v25'),
        'parent_item'       => __('Parent GS Tag', 'thehinduclub-v25'),
        'parent_item_colon' => __('Parent GS Tag:', 'thehinduclub-v25'),
        'edit_item'         => __('Edit GS Tag', 'thehinduclub-v25'),
        'update_item'       => __('Update GS Tag', 'thehinduclub-v25'),
        'add_new_item'      => __('Add New GS Tag', 'thehinduclub-v25'),
        'new_item_name'     => __('New GS Tag Name', 'thehinduclub-v25'),
        'menu_name'         => __('GS Papers', 'thehinduclub-v25'),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'gs'),
        'show_in_rest'      => true,
    );

    foreach (array('post', 'editorial') as $pt) {
        register_taxonomy('gs_tag', $pt, $args);
    }
}
add_action('init', 'thehinduclub_register_gs_taxonomy');

/**
 * Invalidate cached related posts transient on post save/update
 */
function thehinduclub_clear_related_posts_transient($post_id) {
    delete_transient('thc_related_posts_' . $post_id);
}
add_action('save_post', 'thehinduclub_clear_related_posts_transient');


/**
 * Disable WordPress native emoji transformation
 * Prevents s.w.org external scripts and prevents Unicode 📅 from being turned into 
 * the static 'JUL 17' image sticker across prints, PDFs, and modern mobile browsers.
 */
function thehinduclub_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('tiny_mce_plugins', function($plugins) {
        if (is_array($plugins)) {
            return array_diff($plugins, array('wpemoji'));
        }
        return array();
    });
    add_filter('wp_resource_hints', function($urls, $relation_type) {
        if ('dns-prefetch' === $relation_type) {
            $emoji_svg_url = apply_filters('emoji_svg_url', 'https://s.w.org/images/core/emoji/');
            $urls = array_diff($urls, array($emoji_svg_url));
        }
        return $urls;
    }, 10, 2);
}
add_action('init', 'thehinduclub_disable_emojis');

/**
 * Universal Sanitizer for Calendar Stickers / Legacy 17 July Graphic
 * Removes 1f4c5 SVG images and normalizes 📅 in content and excerpts.
 */
function thehinduclub_sanitize_calendar_emoji($content) {
    if (empty($content)) {
        return $content;
    }
    // Remove any WordPress emoji img tags representing U+1F4C5 ("JUL 17")
    $content = preg_replace('/<img[^>]*1f4c5[^>]*>/i', '', $content);
    $content = preg_replace('/<img[^>]*alt=["\']📅["\'][^>]*>/iu', '', $content);
    // Replace raw calendar emoji with neutral spiral calendar
    $content = str_replace('📅', '🗓️', $content);
    return $content;
}
add_filter('the_content', 'thehinduclub_sanitize_calendar_emoji', 20);
add_filter('the_excerpt', 'thehinduclub_sanitize_calendar_emoji', 20);

/**
 * Universal Brand Cache Invalidation & LiteSpeed Purge
 * Ensures CDN and LiteSpeed immediately clear old cached HTML across all pages.
 */
function thehinduclub_cache_control() {
    // If version changed or purge flag passed or admin is browsing
    if (!empty($_GET['flush']) || !empty($_GET['nocache']) || !empty($_GET['purge']) || current_user_can('manage_options')) {
        if (has_action('litespeed_purge_all')) {
            do_action('litespeed_purge_all');
        }
        if (class_exists('\LiteSpeed\Purge')) {
            \LiteSpeed\Purge::purge_all();
        }
        @header('X-LiteSpeed-Purge: *');
        @header('Cache-Control: no-cache, no-store, must-revalidate, max-age=0, s-maxage=0');
        @header('Pragma: no-cache');
    }
}
add_action('init', 'thehinduclub_cache_control', 1);

function thehinduclub_on_theme_activation() {
    if (has_action('litespeed_purge_all')) {
        do_action('litespeed_purge_all');
    }
    if (class_exists('\LiteSpeed\Purge')) {
        \LiteSpeed\Purge::purge_all();
    }
}
add_action('after_switch_theme', 'thehinduclub_on_theme_activation');

function thehinduclub_enqueue_assets() {
    // Main stylesheet (pre-compiled pure CSS)
    wp_enqueue_style(
        'thehinduclub-style',
        get_stylesheet_uri(),
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'thehinduclub_enqueue_assets');


/**
 * Dual-Engine Permalink System:
 * 1. Global WordPress permalinks set to standard clean /%postname%/ (No .html on new posts!).
 * 2. Rewrite rule and custom post_link filter ensure all legacy imported Blogger posts
 *    natively live and resolve at their exact /YYYY/MM/slug.html URL.
 */
function thehinduclub_enforce_standard_permalinks() {
    $target = '/%postname%/';
    if (get_option('permalink_structure') !== $target) {
        update_option('permalink_structure', $target);
        flush_rewrite_rules(false);
    }
}
add_action('init', 'thehinduclub_enforce_standard_permalinks', 1);
add_action('after_switch_theme', 'thehinduclub_enforce_standard_permalinks');

function thehinduclub_blogger_rewrite_rules() {
    add_rewrite_rule('^([0-9]{4})/([0-9]{2})/([^/]+)\.html/?$', 'index.php?name=$matches[3]', 'top');
}
add_action('init', 'thehinduclub_blogger_rewrite_rules', 5);

function thehinduclub_custom_post_link($permalink, $post) {
    if (!$post || $post->post_type !== 'post') {
        return $permalink;
    }
    // Only legacy imported posts from Blogger keep the /YYYY/MM/slug.html structure
    $blogger_fn = get_post_meta($post->ID, '_blogger_filename', true);
    if (!empty($blogger_fn)) {
        return home_url(ltrim($blogger_fn, '/'));
    }
    $post_time = strtotime($post->post_date);
    if ($post_time && $post_time < strtotime('2026-01-01')) {
        $year = get_the_date('Y', $post);
        $month = get_the_date('m', $post);
        return home_url("/{$year}/{$month}/{$post->post_name}.html");
    }
    // Canonical section URL for all standard posts (B2/B4)
    if (function_exists('thehinduclub_filter_post_link')) {
        return thehinduclub_filter_post_link($permalink, $post, false);
    }
    return home_url("/{$post->post_name}/");
}
add_filter('post_link', 'thehinduclub_custom_post_link', 10, 2);

/**
 * AdSense ads.txt Interceptor
 * Serves the official Google AdSense authorized seller record on /ads.txt with HTTP 200.
 */
function thehinduclub_serve_ads_txt() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    if ($path === 'ads.txt') {
        header('Content-Type: text/plain; charset=utf-8');
        header('X-Robots-Tag: all');
        echo "google.com, pub-9196669065377363, DIRECT, f08c47fec0942fa0\n";
        exit;
    }
}
add_action('init', 'thehinduclub_serve_ads_txt', 0);

/**
 * Resolves 301 redirection target for retired job radar, job archives, and job posts.
 * Maps job URLs with exam keywords (SSC, Banking, Railway, UPSC) to the matching exam page, else home (/).
 *
 * @param string $uri Request URI or relative path
 * @return string|false Target URL on match, or false if not a job route
 */
function thehinduclub_get_job_301_redirect($uri) {
    // If a WP page object with a job slug exists in the database, prioritize 301 redirect
    if (function_exists('is_page') && is_page(array('job-radar', 'recruitment-radar', 'vacancies', 'jobs'))) {
        return home_url('/');
    }

    $parsed_path = parse_url($uri, PHP_URL_PATH);
    $path = trim($parsed_path ? $parsed_path : $uri, '/');
    $lower = strtolower($path);

    // 1. Exact job hubs & aliases
    if ($lower === 'job-radar' || $lower === 'recruitment-radar' || $lower === 'vacancies' || $lower === 'jobs') {
        return home_url('/');
    }

    // 2. Category, Tag, and Search Label archives for jobs
    if (
        strpos($lower, 'category/government-job') !== false ||
        strpos($lower, 'category/latest-jobs') !== false ||
        strpos($lower, 'category/sarkari-naukri') !== false ||
        strpos($lower, 'category/jobs') !== false ||
        strpos($lower, 'tag/job') !== false ||
        strpos($lower, 'tag/jobs') !== false ||
        strpos($lower, 'search/label/job') !== false ||
        strpos($lower, 'search/label/government-job') !== false ||
        strpos($lower, 'search/label/latest-job') !== false ||
        strpos($lower, 'search/label/sarkari-naukri') !== false
    ) {
        if (strpos($lower, 'ssc') !== false) {
            return home_url('/ssc-exams/');
        } elseif (strpos($lower, 'bank') !== false || strpos($lower, 'ibps') !== false) {
            return home_url('/banking-exams/');
        } elseif (strpos($lower, 'railway') !== false || strpos($lower, 'rrb') !== false) {
            return home_url('/other-exams/');
        } elseif (strpos($lower, 'upsc') !== false) {
            return home_url('/upsc-exams/');
        }
        return home_url('/');
    }

    // 3. Job notification post slugs or vacancy paths
    if (
        strpos($lower, 'latest-government-job-notifications') !== false ||
        strpos($lower, 'job-notification') !== false ||
        strpos($lower, 'job-vacancy') !== false ||
        strpos($lower, 'vacancies/') !== false
    ) {
        if (strpos($lower, 'ssc') !== false) {
            return home_url('/ssc-exams/');
        } elseif (strpos($lower, 'banking') !== false || strpos($lower, 'bank') !== false || strpos($lower, 'ibps') !== false) {
            return home_url('/banking-exams/');
        } elseif (strpos($lower, 'railway') !== false || strpos($lower, 'rrb') !== false) {
            return home_url('/other-exams/');
        } elseif (strpos($lower, 'upsc') !== false) {
            return home_url('/upsc-exams/');
        }
        return home_url('/');
    }

    return false;
}

/**
 * SEO & Redirection Engine
 * Eliminates 404s for legacy /tools/*.html paths, Blogger URLs, and social sitelinks, preserving Google search equity.
 */
function thehinduclub_seo_redirects() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    
    // Check if on a WP page with a job slug even if a page object exists in the database
    if (function_exists('is_page') && is_page(array('job-radar', 'recruitment-radar', 'vacancies', 'jobs'))) {
        wp_redirect(home_url('/'), 301);
        exit;
    }

    // 301 redirects for retired job radar, archives, and posts
    $job_redirect = thehinduclub_get_job_301_redirect($uri);
    if ($job_redirect) {
        wp_redirect($job_redirect, 301);
        exit;
    }

    // Telegram Sitelink 302 redirection to official verified broadcast desk
    if (rtrim($uri, '/') === '/telegram' || strpos($uri, '/telegram/') !== false) {
        wp_redirect('https://t.me/thehindubackups', 302);
        exit;
    }

    // Tools aliases & 301 preservation (Direct to /tools/<slug>/ without intermediate hops)
    if (strpos($uri, '/tools/photo-resizer.html') !== false || strpos($uri, '/photo-resizer.html') !== false) {
        wp_redirect(home_url('/tools/photo-resizer/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/typing-test.html') !== false || strpos($uri, '/typing-test.html') !== false) {
        wp_redirect(home_url('/tools/typing-test/'), 301);
        exit;
    }
    if (strpos($uri, '/exam-typing/') !== false || strpos($uri, '/typing/') !== false || strpos($uri, '/descriptive-evaluator/') !== false || strpos($uri, '/ai-evaluator/') !== false) {
        wp_redirect(home_url('/tools/typing-test/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/rank-calculator.html') !== false || strpos($uri, '/rank-calculator.html') !== false || strpos($uri, '/score-calculator/') !== false || strpos($uri, '/score-calculator.html') !== false) {
        wp_redirect(home_url('/tools/rank-calculator/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/computer-proficiency.html') !== false || strpos($uri, '/computer-proficiency.html') !== false || strpos($uri, '/cpt-test/') !== false || strpos($uri, '/cpt/') !== false || strpos($uri, '/cpt.html') !== false) {
        wp_redirect(home_url('/tools/computer-proficiency/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/mock-analyzer.html') !== false || strpos($uri, '/mock-analyzer.html') !== false || strpos($uri, '/mock-test-analyzer/') !== false) {
        wp_redirect(home_url('/tools/mock-analyzer/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/exam-pc-tester.html') !== false || strpos($uri, '/exam-pc-tester.html') !== false || strpos($uri, '/pc-tester/') !== false) {
        wp_redirect(home_url('/tools/exam-pc-tester/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/age-calculator.html') !== false || strpos($uri, '/age-calculator.html') !== false) {
        wp_redirect(home_url('/tools/age-calculator/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/dictation.html') !== false || strpos($uri, '/dictation.html') !== false) {
        wp_redirect(home_url('/tools/dictation-practice/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/index.html') !== false || strpos($uri, '/tools.html') !== false || strpos($uri, '/aspirant_command_deck.html') !== false) {
        wp_redirect(home_url('/tools/'), 301);
        exit;
    }

    // Legacy Blogger Static & Policy Pages
    if (strpos($uri, 'mydisclaimer.html') !== false) {
        wp_redirect(home_url('/disclaimer/'), 301);
        exit;
    }
    if (strpos($uri, 'privacy-policy.html') !== false) {
        wp_redirect(home_url('/privacy-policy/'), 301);
        exit;
    }
    if (strpos($uri, 'terms-and-conditions.html') !== false) {
        wp_redirect(home_url('/disclaimer/'), 301);
        exit;
    }

    // Sample Current Affairs URL fallback if post not yet created in database
    if (strpos($uri, 'daily-current-affairs-13-october-2026') !== false) {
        $target = get_page_by_path('daily-current-affairs-13-october-2026-for-upsc-ssc-banking-exams-thehindu-club', OBJECT, 'post');
        if (!$target) {
            wp_redirect(home_url('/current-affairs/'), 302);
            exit;
        }
    }

    // Comprehensive Legacy Blogger URL pattern: /YYYY/MM/post-title.html (handles ?m=1, uppercase, and trailing params)
    $req_path = parse_url($uri, PHP_URL_PATH) ?? '';
    if (preg_match('#^/(\d{4})/(\d{2})/([^/]+)\.html$#i', $req_path, $matches)) {
        $slug = sanitize_title($matches[3]);
        
        // 1. Direct slug match
        $found_posts = get_posts(array(
            'name'           => $slug,
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'numberposts'    => 1,
            'suppress_filters' => false
        ));
        
        // 2. Fallback: meta lookup by original Blogger filename
        if (empty($found_posts)) {
            $found_posts = get_posts(array(
                'meta_key'       => '_blogger_filename',
                'meta_value'     => $req_path,
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'numberposts'    => 1,
                'suppress_filters' => false
            ));
        }

        if (!empty($found_posts)) {
            $post_obj = $found_posts[0];
            $post_year = intval(get_the_date('Y', $post_obj));
            
            // If new post (2026+) accessed with .html: 301 redirect to clean modern URL!
            if ($post_year >= 2026) {
                wp_redirect(home_url("/{$post_obj->post_name}/"), 301);
                exit;
            }
            
            // If legacy Blogger post: serve natively at /YYYY/MM/post-title.html!
            if (!empty($_GET['m'])) {
                wp_redirect(home_url($req_path), 301);
                exit;
            }
            return; // Native 1:1 match!
        }
    }

    // Comprehensive Legacy Blogger Static Pages: /p/page-slug.html (Google Sitelinks Protection)
    if (preg_match('#^/p/([^/]+)\.html$#i', $req_path, $p_matches)) {
        $p_slug = sanitize_title($p_matches[1]);
        
        // Exact Sitelinks Mappings from Google Search Console & Serp
        if (strpos($p_slug, 'telegram') !== false) {
            wp_redirect('https://t.me/thehindubackups', 301);
            exit;
        }
        if (strpos($p_slug, 'upsc-cse-ias-materials') !== false || strpos($p_slug, 'free-upsc-resources') !== false || strpos($p_slug, 'standard-books') !== false || strpos($p_slug, 'books-notes') !== false) {
            wp_redirect(home_url('/upsc-exams/'), 301);
            exit;
        }
        if (strpos($p_slug, 'how-to-download-hindu') !== false || strpos($p_slug, 'download-newspaper') !== false || strpos($p_slug, 'download-hindu') !== false) {
            wp_redirect(home_url('/editorial-analysis/'), 301);
            exit;
        }
        if (strpos($p_slug, 'quiz') !== false) {
            wp_redirect(home_url('/quiz/'), 301);
            exit;
        }
        if (strpos($p_slug, 'toppers-answer-sheet') !== false) {
            wp_redirect(home_url('/upsc-exams/'), 301);
            exit;
        }
        if (strpos($p_slug, 'prelims') !== false || strpos($p_slug, 'previous-year') !== false || strpos($p_slug, 'pyq') !== false) {
            wp_redirect(home_url('/quiz/'), 301);
            exit;
        }
        if (strpos($p_slug, 'about') !== false) {
            wp_redirect(home_url('/about/'), 301);
            exit;
        }
        if (strpos($p_slug, 'disclaimer') !== false || strpos($p_slug, 'terms') !== false) {
            wp_redirect(home_url('/disclaimer/'), 301);
            exit;
        }
        if (strpos($p_slug, 'privacy') !== false) {
            wp_redirect(home_url('/privacy-policy/'), 301);
            exit;
        }
        if (strpos($p_slug, 'current') !== false || strpos($p_slug, 'daily-top') !== false) {
            wp_redirect(home_url('/current-affairs/'), 301);
            exit;
        }
        
        // Fallback: check if WordPress page exists with this slug
        $target_page = get_page_by_path($p_slug, OBJECT, array('page', 'post'));
        if ($target_page) {
            wp_redirect(get_permalink($target_page->ID), 301);
            exit;
        }
        
        // Universal safety net: Redirect to home page with 301 (ZERO 404s for Googlebot)
        wp_redirect(home_url('/'), 301);
        exit;
    }

    // Legacy Blogger Label/Category URLs: /search/label/CategoryName
    if (preg_match('#^/search/label/([^/?&#]+)#i', $req_path, $cat_matches)) {
        $raw_cat = urldecode($cat_matches[1]);
        $cat_slug = sanitize_title($raw_cat);
        
        // Sitelink 3: "Government Exam Study ... /search/label/THE HINDU REVIEW"
        if (stripos($raw_cat, 'HINDU REVIEW') !== false || stripos($raw_cat, 'EDITORIAL') !== false || stripos($raw_cat, 'ANALYSIS') !== false) {
            wp_redirect(home_url('/editorial-analysis/'), 301);
            exit;
        }
        if (stripos($raw_cat, 'CURRENT') !== false || stripos($raw_cat, 'CA') !== false) {
            wp_redirect(home_url('/current-affairs/'), 301);
            exit;
        }
        if (stripos($raw_cat, 'JOB') !== false || stripos($raw_cat, 'GOVERNMENT') !== false) {
            wp_redirect(home_url('/'), 301);
            exit;
        }
        if (stripos($raw_cat, 'UPSC') !== false) {
            wp_redirect(home_url('/upsc-exams/'), 301);
            exit;
        }
        
        $cat_obj = get_category_by_slug($cat_slug);
        if ($cat_obj) {
            wp_redirect(get_category_link($cat_obj->term_id), 301);
            exit;
        } else {
            wp_redirect(home_url('/editorial-analysis/'), 301);
            exit;
        }
    }

    // Legacy Blogger RSS feeds: /feeds/posts/default -> /feed/
    if (strpos($req_path, '/feeds/posts/default') !== false) {
        wp_redirect(home_url('/feed/'), 301);
        exit;
    }

    // Common shorthand routes preventing 404 errors
    $clean_path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    if ($clean_path === 'editorial') {
        wp_redirect(home_url('/editorial-analysis/'), 301);
        exit;
    }
    if ($clean_path === 'daily-current-affairs') {
        wp_redirect(home_url('/current-affairs/'), 301);
        exit;
    }
    if ($clean_path === 'terms' || $clean_path === 'terms-of-service' || $clean_path === 'terms-and-conditions') {
        wp_redirect(home_url('/disclaimer/'), 301);
        exit;
    }
    if ($clean_path === 'privacy') {
        wp_redirect(home_url('/privacy-policy/'), 301);
        exit;
    }
    if ($clean_path === 'pyq' || $clean_path === 'pyq-vault') {
        wp_redirect(home_url('/previous-year-question-papers/'), 301);
        exit;
    }
    if ($clean_path === 'digest' || $clean_path === 'monthly-digest') {
        $digest = function_exists('thehinduclub_get_current_monthly_digest') ? thehinduclub_get_current_monthly_digest() : null;
        if ($digest && !empty($digest['url'])) {
            wp_redirect($digest['url'], 302);
            exit;
        }
        wp_redirect(home_url('/current-affairs/'), 302);
        exit;
    }
    if ($clean_path === 'dictation' || $clean_path === 'tools/dictation') {
        wp_redirect(home_url('/tools/dictation-practice/'), 301);
        exit;
    }
}
add_action('template_redirect', 'thehinduclub_seo_redirects', 1);

/**
 * Direct Template Fallback for Tools and Utilities
 * Ensures that all canonical tools (/tools/<slug>/ and legacy aliases) load their respective templates
 * with HTTP 200 even before a corresponding WordPress post or page object is created in the database.
 */
function thehinduclub_tools_template_fallback($template) {
    if (is_404()) {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');

        $templates_map = array(
            'tools'                      => 'page-tools.php',
            'tools/photo-resizer'        => 'page-photo-resizer.php',
            'photo-resizer'              => 'page-photo-resizer.php',
            'tools/typing-test'          => 'page-typing-tests.php',
            'typing-test'                => 'page-typing-tests.php',
            'tools/age-calculator'       => 'page-age-calculator.php',
            'age-calculator'             => 'page-age-calculator.php',
            'tools/dictation-practice'   => 'page-dictation.php',
            'dictation-practice'         => 'page-dictation.php',
            'dictation'                  => 'page-dictation.php',
            'tools/dictation'            => 'page-dictation.php',
            'tools/rank-calculator'      => 'page-rank-calculator.php',
            'rank-calculator'            => 'page-rank-calculator.php',
            'tools/computer-proficiency' => 'page-computer-proficiency.php',
            'computer-proficiency'       => 'page-computer-proficiency.php',
            'tools/mock-analyzer'        => 'page-mock-analyzer.php',
            'mock-analyzer'              => 'page-mock-analyzer.php',
            'tools/exam-pc-tester'       => 'page-exam-pc-tester.php',
            'exam-pc-tester'             => 'page-exam-pc-tester.php',
            'tools/ai-evaluator'         => 'page-typing-tests.php',
            'ai-evaluator'               => 'page-typing-tests.php',
            'glossary'                   => 'page-glossary.php',
        );

        if (isset($templates_map[$path])) {
            $file = get_template_directory() . '/' . $templates_map[$path];
            if (file_exists($file)) {
                status_header(200);
                return $file;
            }
        }
    }
    return $template;
}
add_filter('template_include', 'thehinduclub_tools_template_fallback', 99);

/**
 * Filter robots.txt for Google Search Engine Optimization
 */
function thehinduclub_robots_txt($output, $public) {
    if (!$public) {
        return $output;
    }
    $custom = "User-agent: *\n";
    $custom .= "Allow: /\n";
    $custom .= "Disallow: /wp-admin/\n";
    $custom .= "Allow: /wp-admin/admin-ajax.php\n";
    $custom .= "Disallow: /wp-includes/\n";
    $custom .= "Disallow: /readme.html\n";
    $custom .= "Disallow: /license.txt\n\n";
    $custom .= "Sitemap: " . esc_url(home_url('/wp-sitemap.xml')) . "\n";
    $custom .= "Sitemap: " . esc_url(home_url('/sitemap-hubs.xml')) . "\n";
    $custom .= "Sitemap: " . esc_url(home_url('/sitemap-tools.xml')) . "\n";
    return $custom;
}
add_filter('robots_txt', 'thehinduclub_robots_txt', 10, 2);

/**
 * Early Virtual Page Router & Canonical Redirect Hijack Shield
 * Executes at priority 0 on template_redirect BEFORE WordPress core redirect_canonical runs.
 * Prevents WordPress from falsely guessing and redirecting /current-affairs/ to a 2021 post.
 */
function thehinduclub_early_page_router() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    
    // Normalize path if WordPress is in a subdirectory
    $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
    if ($site_path && strpos($path, $site_path) === 0) {
        $path = trim(substr($path, strlen($site_path)), '/');
    }

    $routes = array(
        'daily-editorial'       => 'page-daily-editorial.php',
        'editorial-analysis'    => 'page-daily-editorial.php',
        'editorial'             => 'page-daily-editorial.php',
        'current-affairs'       => 'page-current-affairs.php',
        'current-affairs-digest'=> 'page-current-affairs.php',
        'ca'                    => 'page-current-affairs.php',
        'pyq'                   => 'page-quiz.php',
        'quiz'                  => 'page-quiz.php',
        'daily-quiz'            => 'page-quiz.php',
        'quizzes'               => 'page-quiz.php',
        'tools/dictation-practice'    => 'page-dictation.php',
        'tools/age-calculator'        => 'page-age-calculator.php',
        'tools/typing-test'           => 'page-typing-tests.php',
        'tools/photo-resizer'         => 'page-photo-resizer.php',
        'tools/rank-calculator'       => 'page-rank-calculator.php',
        'tools/computer-proficiency'  => 'page-computer-proficiency.php',
        'tools/cpt-simulator'         => 'page-computer-proficiency.php',
        'tools/mock-analyzer'         => 'page-mock-analyzer.php',
        'tools/exam-pc-tester'        => 'page-exam-pc-tester.php',
        'tools/ai-evaluator'          => 'page-typing-tests.php',
        'ai-evaluator'                => 'page-typing-tests.php',
        'upsc-exams'            => 'page-upsc-exams.php',
        'ssc-exams'             => 'page-ssc-exams.php',
        'banking-exams'         => 'page-banking-exams.php',
        'other-exams'           => 'page-other-exams.php',
        'community'             => 'page-community.php',
        'about'                 => 'page-about.php',
        'privacy-policy'        => 'page-privacy-policy.php',
        'privacy'               => 'page-privacy-policy.php',
        'disclaimer'            => 'page-disclaimer.php',
        'terms'                 => 'page-disclaimer.php',
        'terms-and-conditions'  => 'page-disclaimer.php',
        'contact'               => 'page-contact.php',
        'profile'               => 'page-profile.php',
        'my-account'            => 'page-profile.php',
        'glossary'              => 'page-glossary.php',
    );

    // 301 Permanent Redirects for legacy standalone tool slugs to /tools/<canonical-slug>/
    $legacy_tool_redirects = array(
        'test-series'               => '/quiz/',
        'mock-tests'                => '/quiz/',
        'age-calculator'            => '/tools/age-calculator/',
        'photo-resizer'             => '/tools/photo-resizer/',
        'descriptive-typing'        => '/tools/typing-test/',
        'typing-test'               => '/tools/typing-test/',
        'typing-tests'              => '/tools/typing-test/',
        'tools/typing-tests'        => '/tools/typing-test/',
        'tools/descriptive-typing'  => '/tools/typing-test/',
        'rank-calculator'           => '/tools/rank-calculator/',
        'computer-proficiency'      => '/tools/computer-proficiency/',
        'cpt-simulator'             => '/tools/computer-proficiency/',
        'mock-analyzer'             => '/tools/mock-analyzer/',
        'exam-pc-tester'            => '/tools/exam-pc-tester/',
        'dictation-practice'        => '/tools/dictation-practice/',
    );
    if (isset($legacy_tool_redirects[$path])) {
        wp_redirect(home_url($legacy_tool_redirects[$path]), 301);
        exit;
    }

        // T7: Custom XML Sitemaps for Hubs & Tools
    if ($path === 'sitemap-hubs.xml') {
        status_header(200);
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $hubs = array(
            '/ssc-exams/' => array('freq' => 'daily', 'pri' => '0.9'),
            '/upsc-exams/' => array('freq' => 'daily', 'pri' => '0.9'),
            '/banking-exams/' => array('freq' => 'daily', 'pri' => '0.9'),
            '/other-exams/' => array('freq' => 'daily', 'pri' => '0.8'),
            '/quiz/' => array('freq' => 'daily', 'pri' => '0.9'),
            '/current-affairs/' => array('freq' => 'daily', 'pri' => '1.0'),
            '/editorial-analysis/' => array('freq' => 'daily', 'pri' => '1.0'),
            '/community/' => array('freq' => 'daily', 'pri' => '0.7'),
            '/glossary/' => array('freq' => 'weekly', 'pri' => '0.8'),
            '/tools/' => array('freq' => 'daily', 'pri' => '0.9'),
        );
        foreach ($hubs as $hub => $m) {
            echo '  <url>' . "\n";
            echo '    <loc>' . esc_url(home_url($hub)) . '</loc>' . "\n";
            echo '    <changefreq>' . $m['freq'] . '</changefreq>' . "\n";
            echo '    <priority>' . $m['pri'] . '</priority>' . "\n";
            echo '  </url>' . "\n";
        }
        echo '</urlset>';
        exit;
    }

    if ($path === 'sitemap-tools.xml') {
        status_header(200);
        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $tools = array(
            '/tools/photo-resizer/',
            '/tools/typing-test/',
            '/tools/age-calculator/',
            '/tools/rank-calculator/',
            '/tools/computer-proficiency/',
            '/tools/mock-analyzer/',
            '/tools/exam-pc-tester/',
            '/tools/dictation-practice/',
            '/tools/ai-evaluator/',
        );
        foreach ($tools as $t_path) {
            echo '  <url>' . "\n";
            echo '    <loc>' . esc_url(home_url($t_path)) . '</loc>' . "\n";
            echo '    <changefreq>weekly</changefreq>' . "\n";
            echo '    <priority>0.8</priority>' . "\n";
            echo '  </url>' . "\n";
        }
        echo '</urlset>';
        exit;
    }

    // M1: Standalone CBT Exam Shell route (/exam/<test-id>/ or /exam/)
    if ($path === 'exam' || strpos($path, 'exam/') === 0) {
        remove_action('template_redirect', 'redirect_canonical');
        status_header(200);
        $file = get_template_directory() . '/exam-shell.php';
        if (file_exists($file)) {
            load_template($file);
            exit;
        }
    }

    // Section archive pagination: /editorial-analysis/page/N/ and /current-affairs/page/N/
    // Without this, WordPress resolves the path as a missing page and returns 404.
    if (preg_match('#^(editorial-analysis|current-affairs)/page/([0-9]+)$#', $path, $pg_match)) {
        $pg_section = $pg_match[1];
        $pg_number  = (int) $pg_match[2];
        if ($pg_number <= 1) {
            // /page/1/ duplicates the hub, so send it there
            wp_redirect(home_url('/' . $pg_section . '/'), 301);
            exit;
        }
        $pg_templates = array(
            'editorial-analysis' => 'page-daily-editorial.php',
            'current-affairs'    => 'page-current-affairs.php',
        );
        $pg_file = get_template_directory() . '/' . $pg_templates[$pg_section];
        if (file_exists($pg_file)) {
            remove_action('template_redirect', 'redirect_canonical');
            status_header(200);
            global $wp_query;
            if ($wp_query) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $wp_query->is_singular = true;
            }
            set_query_var('paged', $pg_number);
            include $pg_file;
            exit;
        }
    }

    if (isset($routes[$path])) {
        // Prevent core WordPress redirect_canonical from guessing 404
        remove_action('template_redirect', 'redirect_canonical');

        $theme_file = get_template_directory() . '/' . $routes[$path];
        if (file_exists($theme_file)) {
            status_header(200);
            global $wp_query;
            if ($wp_query) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $wp_query->is_singular = true;
            }
            include $theme_file;
            exit;
        }
    }
}
add_action('template_redirect', 'thehinduclub_early_page_router', 0);

/**
 * Filter to disable 404 guess redirect for virtual routes and tools
 */
function thehinduclub_disable_canonical_guess($redirect_url) {
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '', '/');
    if ($path === 'current-affairs' || $path === 'editorial-analysis' || $path === 'tools' || strpos($path, 'tools/') === 0 || $path === 'profile' || $path === 'my-account' || $path === 'dictation-practice' || $path === 'tools/dictation-practice') {
        return false;
    }
    return $redirect_url;
}
add_filter('redirect_canonical', 'thehinduclub_disable_canonical_guess', 10, 1);

/**
 * Single Source of Truth for Tool Metadata (UX-1c)
 * Used by pre_get_document_title filter and header.php SEO/OpenGraph tags.
 */
function thehinduclub_tool_meta() {
    if (function_exists('thehinduclub_get_tools_seo_registry')) {
        $registry = thehinduclub_get_tools_seo_registry();
        $meta = array();
        foreach ($registry as $slug => $item) {
            $meta[$slug] = array(
                'title' => $item['name'] . ' — The Hindu Club',
                'desc'  => $item['desc'],
            );
        }
        return $meta;
    }

    return array(
        'tools' => array(
            'title' => 'Digital Tools Hub & Aspirant Utilities Directory — The Hindu Club',
            'desc'  => 'Official The Hindu Club digital platform directory. 100% free client-side tools: Photo Resizer, 22-Exam Typing Simulator, Age Reckoner, and CPT Drills.',
        ),
        'tools/dictation-practice' => array(
            'title' => 'Stenography Audio Dictation & Transcription Engine (80/100/120 WPM) — The Hindu Club',
            'desc'  => 'Interactive English and Hindi stenography dictation simulator with variable speed controls (0.75x/1.0x/1.25x), legal/administrative passages, and font customization.',
        ),
        'tools/age-calculator' => array(
            'title' => 'Age Calculator for Government Exams (UPSC/SSC/Banking)',
            'desc'  => 'Calculate your exact age and category relaxation (OBC/SC/ST/PwBD) for UPSC CSE, SSC CGL/CHSL, IBPS, and Railways notifications as on any cutoff date.',
        ),
        'tools/typing-test' => array(
            'title' => 'SSC CGL & CHSL Typing Test (WPM Checker) — The Hindu Club',
            'desc'  => 'Official TCS iON pattern typing test for SSC CGL, CHSL, RRB NTPC and court exams. Check net WPM, key depressions (KDPH), backspace count and accuracy in real time.',
        ),
        'tools/photo-resizer' => array(
            'title' => 'Passport Photo Resizer for UPSC/SSC Exam Forms',
            'desc'  => 'Compress and resize passport photos (20–50 KB), signatures (10–20 KB), and thumb impressions for UPSC, SSC, IBPS, and State PSC forms. 100% offline client-side privacy.',
        ),
        'tools/computer-proficiency' => array(
            'title' => 'Computer Proficiency Test (CPT) Simulator for SSC CGL',
            'desc'  => '15-minute qualifying computer proficiency test (CPT) drill for SSC CGL Tier-II, CHSL, and High Court exams. Practice MS Office, Windows, and Networking questions with instant scoring.',
        ),
        'tools/rank-calculator' => array(
            'title' => 'SSC Normalization & Rank Predictor (Official Formula)',
            'desc'  => 'Calculate normalized marks, percentile score, and All India Rank (AIR) across exam shifts using official SSC Gazette normalization formulas.',
        ),
        'tools/mock-analyzer' => array(
            'title' => 'Mock Test Score Analyzer & Percentile Predictor',
            'desc'  => 'Analyze mock test performance, negative marking penalty, accuracy percentage, and weak subject areas for UPSC, SSC, and Banking aspirants.',
        ),
        'tools/exam-pc-tester' => array(
            'title' => 'Exam PC & Browser Diagnostic Tester for CBT Exams',
            'desc'  => 'Diagnose keyboard key functions, mouse click reliability, screen resolution, browser version, and internet latency for online CBT exam centers.',
        ),
    );
}

/**
 * Authoritative Static & Virtual Pages SEO Registry (PR D)
 * Guarantees every single page and hub has a unique meta description, authoritative canonical, and title.
 */
function thehinduclub_get_site_pages_seo() {
    return array(
        'daily-editorial' => array(
            'title'     => 'Daily Editorial Analysis & Mains Matrix — The Hindu Club',
            'desc'      => 'Daily national broadsheet editorial syntheses broken down for UPSC CSE Mains GS Papers I–IV, including arguments, counter-perspectives, and model questions.',
            'canonical' => home_url('/daily-editorial/'),
        ),
        'editorial-analysis' => array(
            'title'     => 'Daily Editorial Analysis & Mains Matrix — The Hindu Club',
            'desc'      => 'Daily national broadsheet editorial syntheses broken down for UPSC CSE Mains GS Papers I–IV, including arguments, counter-perspectives, and model questions.',
            'canonical' => home_url('/daily-editorial/'),
        ),
        'editorial' => array(
            'title'     => 'Daily Editorial Analysis & Mains Matrix — The Hindu Club',
            'desc'      => 'Daily national broadsheet editorial syntheses broken down for UPSC CSE Mains GS Papers I–IV, including arguments, counter-perspectives, and model questions.',
            'canonical' => home_url('/daily-editorial/'),
        ),
        'current-affairs' => array(
            'title'     => 'Daily Current Affairs Digest (PIB & Gazette Grounded) — The Hindu Club',
            'desc'      => 'Factual 5-minute daily current affairs digest for UPSC CSE Prelims, SSC CGL, Banking, and State PSCs with zero promotional noise.',
            'canonical' => home_url('/current-affairs/'),
        ),
        'current-affairs-digest' => array(
            'title'     => 'Daily Current Affairs Digest (PIB & Gazette Grounded) — The Hindu Club',
            'desc'      => 'Factual 5-minute daily current affairs digest for UPSC CSE Prelims, SSC CGL, Banking, and State PSCs with zero promotional noise.',
            'canonical' => home_url('/current-affairs/'),
        ),
        'ca' => array(
            'title'     => 'Daily Current Affairs Digest (PIB & Gazette Grounded) — The Hindu Club',
            'desc'      => 'Factual 5-minute daily current affairs digest for UPSC CSE Prelims, SSC CGL, Banking, and State PSCs with zero promotional noise.',
            'canonical' => home_url('/current-affairs/'),
        ),
        'quiz' => array(
            'title'     => 'Daily Prelims Revision Quiz & Test Series — The Hindu Club',
            'desc'      => 'Daily high-yield prelims revision quizzes and test series designed to test factual retention across Polity, Economy, History, and Environment.',
            'canonical' => home_url('/quiz/'),
        ),
        'test-series' => array(
            'title'     => 'Daily Prelims Revision Quiz & Test Series — The Hindu Club',
            'desc'      => 'Daily high-yield prelims revision quizzes and test series designed to test factual retention across Polity, Economy, History, and Environment.',
            'canonical' => home_url('/quiz/'),
        ),
        'daily-quiz' => array(
            'title'     => 'Daily Prelims Revision Quiz & Test Series — The Hindu Club',
            'desc'      => 'Daily high-yield prelims revision quizzes and test series designed to test factual retention across Polity, Economy, History, and Environment.',
            'canonical' => home_url('/quiz/'),
        ),
        'mock-tests' => array(
            'title'     => 'Daily Prelims Revision Quiz & Test Series — The Hindu Club',
            'desc'      => 'Daily high-yield prelims revision quizzes and test series designed to test factual retention across Polity, Economy, History, and Environment.',
            'canonical' => home_url('/quiz/'),
        ),
        'upsc-exams' => array(
            'title'     => 'UPSC Civil Services Examination Hub & Calendar — The Hindu Club',
            'desc'      => 'Comprehensive UPSC Civil Services (CSE IAS/IPS/IFS), CDS, NDA, and CAPF recruitment calendar, syllabus breakdowns, and preparation roadmaps.',
            'canonical' => home_url('/upsc-exams/'),
        ),
        'ssc-exams' => array(
            'title'     => 'SSC Exams Recruitment & Examination Radar — The Hindu Club',
            'desc'      => 'Staff Selection Commission (SSC) recruitment hub covering CGL, CHSL, CPO, MTS, and Steno syllabus, cutoff trends, and official guidelines.',
            'canonical' => home_url('/ssc-exams/'),
        ),
        'banking-exams' => array(
            'title'     => 'Banking & Insurance Exams Recruitment Hub — The Hindu Club',
            'desc'      => 'Banking and insurance recruitment hub covering IBPS PO/Clerk, SBI PO/JA, and RBI Grade B exam patterns, syllabi, and practice strategies.',
            'canonical' => home_url('/banking-exams/'),
        ),
        'other-exams' => array(
            'title'     => 'Railways & Defence Government Recruitment Hub — The Hindu Club',
            'desc'      => 'Railways RRB NTPC, ALP, State PSC, High Court, and Defence recruitment radar, official notifications, and eligibility reckoning.',
            'canonical' => home_url('/other-exams/'),
        ),
        'community' => array(
            'title'     => 'Aspirant Community & Discussion Forum — The Hindu Club',
            'desc'      => 'Aspirant community forum for peer doubt resolution, editorial discussion, answer evaluation requests, and civil service study circles.',
            'canonical' => home_url('/community/'),
        ),
        'about' => array(
            'title'     => 'About The Hindu Club — Sovereign Aspirant Mentorship',
            'desc'      => 'About The Hindu Club: A sovereign, independent educational initiative delivering structured civil service editorial syntheses and client-side utilities.',
            'canonical' => home_url('/about/'),
        ),
        'privacy-policy' => array(
            'title'     => 'Privacy Policy & Client-Side Data Security — The Hindu Club',
            'desc'      => 'Privacy Policy for The Hindu Club: Strict client-side data privacy, zero server document uploads, and transparent cookie handling.',
            'canonical' => home_url('/privacy-policy/'),
        ),
        'privacy' => array(
            'title'     => 'Privacy Policy & Client-Side Data Security — The Hindu Club',
            'desc'      => 'Privacy Policy for The Hindu Club: Strict client-side data privacy, zero server document uploads, and transparent cookie handling.',
            'canonical' => home_url('/privacy-policy/'),
        ),
        'disclaimer' => array(
            'title'     => 'Disclaimer & Fair Dealing Legal Terms — The Hindu Club',
            'desc'      => 'Fair dealing legal disclaimer under Section 52 of the Indian Copyright Act and non-commercial educational review terms of The Hindu Club.',
            'canonical' => home_url('/disclaimer/'),
        ),
        'terms' => array(
            'title'     => 'Disclaimer & Fair Dealing Legal Terms — The Hindu Club',
            'desc'      => 'Fair dealing legal disclaimer under Section 52 of the Indian Copyright Act and non-commercial educational review terms of The Hindu Club.',
            'canonical' => home_url('/disclaimer/'),
        ),
        'contact' => array(
            'title'     => 'Contact & Aspirant Support Desk — The Hindu Club',
            'desc'      => 'Contact The Hindu Club mentorship desk for editorial feedback, copyright queries, tool suggestions, or technical support.',
            'canonical' => home_url('/contact/'),
        ),
        'profile' => array(
            'title'     => 'Personalize Your Study Desk — The Hindu Club',
            'desc'      => 'Aspirant Member Vault & study desk settings: customize your target exam, track study cadence, and manage device preferences.',
            'canonical' => home_url('/profile/'),
        ),
        'glossary' => array(
            'title'     => 'UPSC & Civil Services Examination Glossary — The Hindu Club',
            'desc'      => 'Comprehensive glossary of essential UPSC and competitive examination terminology spanning Constitutional law, Indian polity, macroeconomics, and environment with bilingual definitions and official citations.',
            'canonical' => home_url('/glossary/'),
        ),
    );
}

/**
 * Filter document title for dedicated /tools/*, standalone tool pages, and core virtual hubs (PR D)
 */
function thehinduclub_tools_document_title($title) {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
    if ($site_path && strpos($path, $site_path) === 0) {
        $path = trim(substr($path, strlen($site_path)), '/');
    }

    $tool_meta = thehinduclub_tool_meta();
    if (isset($tool_meta[$path]['title'])) {
        return html_entity_decode((string)$tool_meta[$path]['title'], ENT_QUOTES, 'UTF-8');
    }

    $page_seo = thehinduclub_get_site_pages_seo();
    if (isset($page_seo[$path]['title'])) {
        return html_entity_decode((string)$page_seo[$path]['title'], ENT_QUOTES, 'UTF-8');
    }

    return is_string($title) ? html_entity_decode($title, ENT_QUOTES, 'UTF-8') : $title;
}
add_filter('pre_get_document_title', 'thehinduclub_tools_document_title', 20);

/**
 * Ensure document title parts are plain text without pre-escaped entities.
 * Escaping happens strictly once at the output point.
 *
 * @param array $parts
 * @return array
 */
function thehinduclub_sanitize_title_parts($parts) {
    if (is_array($parts)) {
        foreach ($parts as $key => $val) {
            if (is_string($val)) {
                $parts[$key] = html_entity_decode($val, ENT_QUOTES, 'UTF-8');
            }
        }
    }
    return $parts;
}
add_filter('document_title_parts', 'thehinduclub_sanitize_title_parts', 99);

/**
 * Retrieve Google AdSense Publisher Client ID
 * Returns empty string by default so no ads or external AdSense scripts render until explicitly configured.
 * Checks constant THC_ADSENSE_CLIENT first, then WordPress option 'thehinduclub_adsense_client'.
 *
 * @return string Publisher ID (e.g. 'ca-pub-9196669065377363') or empty string if disabled.
 */
function thehinduclub_get_adsense_client() {
    $client = '';
    if (defined('THC_ADSENSE_CLIENT') && !empty(THC_ADSENSE_CLIENT)) {
        $client = trim((string)THC_ADSENSE_CLIENT);
    } else {
        $client = trim((string)get_option('thehinduclub_adsense_client', ''));
    }

    // Strictly validate format: accept only ^ca-pub-\d{16}$, else treat as empty
    if (!preg_match('/^ca-pub-\d{16}$/', $client)) {
        return '';
    }

    return $client;
}

/**
 * Render AdSense Ad Slot (UX-1c)
 * Renders an accessible responsive AdSense ad unit.
 * Renders nothing if $slot_id is empty or if AdSense client ID is not configured (empty default).
 */
/**
 * AdSense Switchboard (Entry 11 A1)
 * Evaluates whether advertisements are strictly permitted on the current route.
 * Returns false on:
 *   - Any /exam/ URL or exam-shell.php
 *   - Steno / dictation practice pages
 *   - Typing tests while a test is actively running
 *   - Quiz pages
 *   - Profile, user account, login, or registration pages
 *   - 404 error pages
 *   - Search result pages
 *   - WordPress Admin dashboard
 *
 * @return bool True if manual non-intrusive ads are permitted, false otherwise.
 */
function thehinduclub_ads_allowed() {
    if (function_exists('is_admin') && is_admin()) {
        return false;
    }
    if (function_exists('is_404') && is_404()) {
        return false;
    }
    if (function_exists('is_search') && is_search()) {
        return false;
    }

    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim((string)parse_url($uri, PHP_URL_PATH), '/');

    // 1. Exam shell / any /exam/ URL
    if (strpos($path, 'exam') === 0 || strpos($uri, '/exam/') !== false || basename($path) === 'exam-shell.php') {
        return false;
    }

    // 2. Steno / dictation pages
    if (
        strpos($path, 'dictation') !== false ||
        strpos($path, 'steno') !== false ||
        (function_exists('is_page') && (is_page('dictation') || is_page('dictation-practice') || is_page('steno-upload')))
    ) {
        return false;
    }

    // 3. Quiz pages
    if (
        strpos($path, 'quiz') !== false ||
        (function_exists('is_page') && is_page('quiz'))
    ) {
        return false;
    }

    // 4. Sign-in, register, account, profile pages
    if (
        strpos($path, 'profile') !== false ||
        strpos($path, 'my-account') !== false ||
        strpos($path, 'login') !== false ||
        strpos($path, 'register') !== false ||
        (function_exists('is_page') && (is_page('profile') || is_page('my-account')))
    ) {
        return false;
    }

    // 5. Typing test while running (query param or mode)
    if (isset($_GET['test_running']) || isset($_GET['running']) || (isset($_GET['mode']) && $_GET['mode'] === 'test')) {
        return false;
    }

    return true;
}

/**
 * Renders an accessible, non-intrusive manual AdSense ad unit (Entry 11 A2 & A3).
 *
 * Strict Rules:
 *   - Never renders if thehinduclub_ads_allowed() is false.
 *   - Reads slot ID from WP options (option 'thehinduclub_ad_slots' array or 'thehinduclub_ad_slot_' . $position)
 *     or constant THC_AD_SLOT_<POSITION>.
 *   - Empty slot ID renders NOTHING (zero empty blank boxes / zero layout shift).
 *   - Maximum 3 slots rendered per page.
 *   - Wrapper has fixed reserved height (min-height 100px mobile / 250px desktop) to eliminate CLS.
 *   - Non-intrusive: static relative flow, z-index 10 (well below menus and modals).
 *
 * @param string $position Slot identifier or explicit slot ID.
 */
function thehinduclub_ad_slot($position = '') {
    static $slots_rendered = 0;

    // A3: Enforce max 3 ad slots per page
    if ($slots_rendered >= 3) {
        return;
    }

    // A1: Check switchboard
    if (function_exists('thehinduclub_ads_allowed') && !thehinduclub_ads_allowed()) {
        return;
    }

    $client = function_exists('thehinduclub_get_adsense_client') ? thehinduclub_get_adsense_client() : '';
    $position = trim((string)$position);

    // Support force test mode (for check_mobile_widths / CLS bounding-box verification)
    $force_test = (defined('THC_FORCE_ADS') && THC_FORCE_ADS) || isset($_GET['force_ad_slots']);

    if (empty($client) && !$force_test) {
        return;
    }

    // Resolve slot ID from option or constant
    $slot_id = '';
    if (function_exists('get_option')) {
        $default_slots = function_exists('thehinduclub_get_default_ad_slots') ? thehinduclub_get_default_ad_slots() : array();
        $slots_map = get_option('thehinduclub_ad_slots', $default_slots);
        if (!is_array($slots_map)) {
            $slots_map = $default_slots;
        }
        if (array_key_exists($position, $slots_map)) {
            $slot_id = trim((string)$slots_map[$position]);
        } elseif (isset($default_slots[$position])) {
            $slot_id = trim((string)$default_slots[$position]);
        }
        if (empty($slot_id)) {
            $slot_id = trim((string)get_option('thehinduclub_ad_slot_' . $position, ''));
        }
    }
    if (empty($slot_id) && !empty($position)) {
        $const_name = 'THC_AD_SLOT_' . strtoupper(str_replace(array('-', ' '), '_', $position));
        if (defined($const_name)) {
            $slot_id = constant($const_name);
        }
    }
    // Direct slot ID fallback if purely numeric
    if (empty($slot_id) && ctype_digit($position)) {
        $slot_id = $position;
    }

    // Empty slot ID renders absolutely nothing (no blank box)
    if (empty($slot_id) && !$force_test) {
        return;
    }

    $slots_rendered++;
    $pos_class = !empty($position) ? ' thc-ad-pos-' . (function_exists('sanitize_html_class') ? sanitize_html_class($position) : preg_replace('/[^a-zA-Z0-9_-]/', '', $position)) : '';
    ?>
    <div class="thc-ad-slot<?php echo esc_attr($pos_class); ?>" data-ad-position="<?php echo esc_attr($position); ?>">
      <div class="thc-ad-label">Advertisement</div>
      <div class="thc-ad-wrapper">
        <?php if ($force_test && empty($slot_id)) : ?>
          <div class="thc-ad-dummy" style="width:100%; height:100%; min-height:100px; background:#f1f5f9; border:1px dashed #cbd5e1; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:12px; font-family:monospace;">
            Dummy Ad Unit (<?php echo esc_html($position ?: 'slot'); ?>)
          </div>
        <?php else : ?>
          <ins class="adsbygoogle"
               style="display:block; min-height:100px; width:100%;"
               data-ad-client="<?php echo esc_attr($client); ?>"
               data-ad-slot="<?php echo esc_attr($slot_id); ?>"
               data-ad-format="auto"
               data-full-width-responsive="true"></ins>
          <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        <?php endif; ?>
      </div>
    </div>
    <?php
}

/**
 * Default manual AdSense Slot IDs by position (Entry 26).
 * Pre-fills standard high-performing AdSense slot IDs so manual setup is zero-touch.
 *
 * @return array<string, string>
 */
function thehinduclub_get_default_ad_slots() {
    return array(
        'post_after_first_section' => '1699672938',
        'post_end'                 => '1047122157',
        'tool_below_result'        => '3533684693',
        'tools_hub_after'          => '7690366218',
    );
}
add_filter('default_option_thehinduclub_ad_slots', 'thehinduclub_get_default_ad_slots');

/**
 * Sanitize callback for thehinduclub_ad_slots setting array
 *
 * @param mixed $input
 * @return array
 */
function thehinduclub_sanitize_ad_slots($input) {
    if (!is_array($input)) {
        return array();
    }
    $sanitized = array();
    foreach ($input as $pos => $val) {
        $clean_pos = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$pos);
        if (empty($clean_pos)) {
            continue;
        }
        if (!is_scalar($val)) {
            continue;
        }
        $str = preg_replace('@<(script|style)[^>]*?>.*?</\\1>@si', '', (string)$val);
        $clean_val = trim(strip_tags($str));
        if (function_exists('sanitize_text_field')) {
            $clean_val = sanitize_text_field($clean_val);
        }
        $sanitized[$clean_pos] = $clean_val;
    }
    return $sanitized;
}

/**
 * Register Google AdSense Setting in WordPress Admin Settings
 */
function thehinduclub_register_adsense_settings() {
    register_setting('general', 'thehinduclub_adsense_client', array(
        'type'              => 'string',
        'description'       => 'Google AdSense Publisher Client ID (e.g., ca-pub-9196669065377363)',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => '',
        'show_in_rest'      => false,
    ));

    $default_slots = function_exists('thehinduclub_get_default_ad_slots') ? thehinduclub_get_default_ad_slots() : array(
        'post_after_first_section' => '1699672938',
        'post_end'                 => '1047122157',
        'tool_below_result'        => '3533684693',
        'tools_hub_after'          => '7690366218',
    );

    register_setting('general', 'thehinduclub_ad_slots', array(
        'type'              => 'array',
        'description'       => 'Manual AdSense Slot IDs by position',
        'sanitize_callback' => 'thehinduclub_sanitize_ad_slots',
        'default'           => $default_slots,
        'show_in_rest'      => false,
    ));

    add_settings_field(
        'thehinduclub_adsense_client',
        'Google AdSense Client ID',
        function() {
            $val = get_option('thehinduclub_adsense_client', '');
            echo '<input type="text" name="thehinduclub_adsense_client" value="' . esc_attr($val) . '" class="regular-text" placeholder="ca-pub-xxxxxxxxxxxxxxxx" />';
            echo '<p class="description">Leave empty to disable AdSense auto ads and slot rendering across the portal.</p>';
        },
        'general'
    );

    add_settings_field(
        'thehinduclub_ad_slots',
        'Google AdSense Slot IDs',
        function() {
            $defaults = function_exists('thehinduclub_get_default_ad_slots') ? thehinduclub_get_default_ad_slots() : array();
            $slots = get_option('thehinduclub_ad_slots', $defaults);
            if (!is_array($slots)) {
                $slots = $defaults;
            }
            $positions = array(
                'post_after_first_section' => 'Single Post (After First Section)',
                'post_end'                 => 'Single Post (End of Post)',
                'tool_below_result'        => 'Tool Pages (Below Result Box)',
                'tools_hub_after'          => 'Tools Hub (After Grid)',
            );
            echo '<fieldset>';
            foreach ($positions as $pos_key => $pos_label) {
                $val = array_key_exists($pos_key, $slots) ? $slots[$pos_key] : (isset($defaults[$pos_key]) ? $defaults[$pos_key] : '');
                echo '<p style="margin-bottom:8px;">';
                echo '<label for="thc_slot_' . esc_attr($pos_key) . '" style="display:inline-block; width:240px; font-weight:600;">' . esc_html($pos_label) . ':</label> ';
                echo '<input type="text" id="thc_slot_' . esc_attr($pos_key) . '" name="thehinduclub_ad_slots[' . esc_attr($pos_key) . ']" value="' . esc_attr($val) . '" class="regular-text" placeholder="e.g. 1234567890" style="width:200px;" />';
                echo '</p>';
            }
            echo '<p class="description">Leave a position blank to skip that ad slot. Get these numeric IDs from AdSense &rarr; Ads &rarr; By ad unit &rarr; Display ads &rarr; create an ad unit for each position.</p>';
            echo '</fieldset>';
        },
        'general'
    );
}
add_action('admin_init', 'thehinduclub_register_adsense_settings');

/**
 * Automatic Content Sanitizer for Legacy Blogger Posts
 * Strips keyword spam blocks, raw legacy ads, and repairs broken Blogger download shortcodes.
 */
/**
 * Injects a non-intrusive manual AdSense slot at the first section boundary of a single post (Entry 11 A3).
 * Strictly complies with placement rules:
 *   - Never between a heading and its text.
 *   - Never inside lists, tables, or blockquotes.
 *   - Placed after the first full section boundary before the next <h2>.
 */
function thehinduclub_inject_post_ad_slot($content) {
    if (!function_exists('is_singular') || !is_singular('post')) {
        return $content;
    }
    if (!function_exists('thehinduclub_ads_allowed') || !thehinduclub_ads_allowed()) {
        return $content;
    }
    if (function_exists('is_admin') && is_admin()) {
        return $content;
    }

    // Look for </p> followed by an <h2 (first full section boundary)
    $pos = false;
    if (preg_match('/<\/p>\s*(?=<h2\b)/i', $content, $match, PREG_OFFSET_CAPTURE)) {
        $pos = $match[0][1] + strlen('</p>');
    } elseif (preg_match('/(<\/p>.*?<\/p>)/is', $content, $match, PREG_OFFSET_CAPTURE)) {
        // Fallback: after 2nd paragraph if no h2 headings
        $pos = $match[1][1] + strlen($match[1][0]);
    }

    if ($pos !== false) {
        ob_start();
        thehinduclub_ad_slot('post_after_first_section');
        $slot_html = ob_get_clean();
        if (!empty($slot_html)) {
            $content = substr_replace($content, "\n" . $slot_html . "\n", $pos, 0);
        }
    }

    return $content;
}
add_filter('the_content', 'thehinduclub_inject_post_ad_slot', 12);

function thehinduclub_clean_legacy_post_content($content) {
    if (!is_singular('post')) {
        return $content;
    }
    // 1. Remove keyword-stuffing blocks (<h6><i>...</i></h6> or similar clusters at end of post)
    $content = preg_replace('/<h6>\s*<i[^>]*>.*?<\/i>\s*<\/h6>/is', '', $content);
    $content = preg_replace('/<i style="text-align:\s*justify;">.*?current affairs.*?<\/i>/is', '', $content);
    
    // 2. Turn broken Blogger download shortcodes like {getButton} into sleek modern buttons
    $content = preg_replace('/\{getButton\}\s*\$text=\{([^}]+)\}\s*\$icon=\{[^}]*\}\s*\$color=\{[^}]*\}/i', '<span class="inline-block px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-sm text-xs">$1</span>', $content);
    
    // 3. Remove inline raw adsense scripts (since Auto Ads is now active in head)
    $content = preg_replace('/<script[^>]*adsbygoogle[^>]*>.*?<\/script>/is', '', $content);
    $content = preg_replace('/<ins[^>]*adsbygoogle[^>]*>.*?<\/ins>/is', '', $content);
    
    return $content;
}
add_filter('the_content', 'thehinduclub_clean_legacy_post_content', 9);

/**
 * Verified Branded PDF Download & Serving Engine.
 * Strictly serves verified, watermarked PDF documents stored in the theme repo.
 * Prevents 404s and blocks unverified remote fetches.
 */
function thehinduclub_handle_branded_pdf_downloads() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = parse_url($uri, PHP_URL_PATH) ?? '';

    // Direct theme PDFs interception -> Redirect to Cloudflare R2 CDN or Exam Hub
    if (preg_match('#/(TheHinduClub_[a-zA-Z0-9_\-]+)\.pdf$#i', $path, $matches)) {
        $pdf_name = $matches[1] . '.pdf';
        if (function_exists('thehinduclub_r2_is_configured') && thehinduclub_r2_is_configured()) {
            wp_redirect(thehinduclub_r2_get_public_url('pdfs/' . $pdf_name), 301);
            exit;
        }
        if (stripos($pdf_name, 'ssc') !== false) {
                wp_redirect(home_url('/ssc-exams/'), 302);
                exit;
            } elseif (stripos($pdf_name, 'upsc') !== false) {
                wp_redirect(home_url('/upsc-exams/'), 302);
                exit;
            } elseif (stripos($pdf_name, 'ibps') !== false || stripos($pdf_name, 'banking') !== false || stripos($pdf_name, 'sbi') !== false) {
                wp_redirect(home_url('/banking-exams/'), 302);
                exit;
            } elseif (stripos($pdf_name, 'rrb') !== false || stripos($pdf_name, 'railway') !== false) {
                wp_redirect(home_url('/other-exams/'), 302);
                exit;
            } else {
                wp_redirect(home_url('/'), 302);
                exit;
            }
        }
    }
add_action('template_redirect', 'thehinduclub_handle_branded_pdf_downloads');

/**
 * Safe Verified PDF Button Renderer.
 * Checks whether the verified watermarked PDF exists locally in the theme repository.
 * If the PDF is NOT ready in the repo, returns empty string so the button is NOT VISIBLE to the viewer.
 *
 * @param string $pdf_filename PDF file name (served via Cloudflare R2 CDN)
 * @param string $download_label Button text label
 * @param string $css_classes Tailwind CSS styling classes
 * @return string HTML button or empty string if not ready
 */
function thehinduclub_render_verified_pdf_button($pdf_filename, $download_label = '📥 PDF [thehindu.club]', $css_classes = 'block bg-slate-100 dark:bg-night-800 hover:bg-slate-200 dark:hover:bg-night-700 text-slate-700 dark:text-slate-300 px-2 py-1 rounded text-[10px] font-mono border border-slate-200 dark:border-night-border transition') {
    if (empty($pdf_filename)) {
        return '';
    }
    // E24-3: Check that object exists in R2 manifest before returning button
    if (!function_exists('thehinduclub_r2_object_exists') || !thehinduclub_r2_object_exists($pdf_filename)) {
        return '';
    }
    // E20-1: PDFs out of the theme. Theme contains zero local PDFs.
    // If Cloudflare R2 is configured and file exists on R2, serve via CDN; otherwise do not render.
    if (function_exists('thehinduclub_r2_is_configured') && thehinduclub_r2_is_configured()) {
        $file_url = thehinduclub_r2_get_public_url('pdfs/' . $pdf_filename);
        $branded_name = pathinfo($pdf_filename, PATHINFO_FILENAME) . '-[thehindu.club].pdf';
        return sprintf(
            '<a href="%s" download="%s" class="%s" title="Official PDF Digest [thehindu.club]"><span>%s</span></a>',
            esc_url($file_url),
            esc_attr($branded_name),
            esc_attr($css_classes),
            esc_html($download_label)
        );
    }
    return '';
}

/**
 * Profanity & Inappropriate Language Filter
 * Ensures discussions and study requests maintain strict civil service decorum.
 */
function thehinduclub_contains_inappropriate_words($text) {
    $profanities = array(
        'abuse', 'bastard', 'bitch', 'crap', 'damn', 'dick', 'fuck', 'idiot', 'moron',
        'piss', 'porn', 'scam', 'shit', 'slut', 'spam', 'stupid', 'whore',
        'chutiya', 'bhenchod', 'madarchod', 'gandu', 'harami', 'saala', 'kamina', 'randi'
    );
    $text_lower = strtolower($text);
    foreach ($profanities as $word) {
        if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $text_lower)) {
            return true;
        }
    }
    return false;
}

/**
 * Community Topics CPT, Moderation & wp_options Migration (P0-5a)
 */

add_action('init', 'thehinduclub_register_community_cpt');
function thehinduclub_register_community_cpt() {
    register_post_type('thc_community_post', array(
        'labels' => array(
            'name'               => 'Community Topics',
            'singular_name'      => 'Community Topic',
            'menu_name'          => 'Community Topics',
            'all_items'          => 'All Topics',
            'edit_item'          => 'Edit Topic',
            'view_item'          => 'View Topic',
            'search_items'       => 'Search Topics',
            'not_found'          => 'No topics found',
            'not_found_in_trash' => 'No topics found in trash',
        ),
        'public'              => false,
        'publicly_queryable'  => false,
        'show_in_rest'        => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-format-chat',
        'supports'            => array('title', 'editor'),
        'capability_type'     => 'post',
        'map_meta_cap'        => true,
    ));
}

// Custom columns for Community Topics list table
add_filter('manage_thc_community_post_posts_columns', 'thehinduclub_community_columns');
function thehinduclub_community_columns($columns) {
    return array(
        'cb'            => $columns['cb'],
        'title'         => 'Topic Title',
        'thc_author'    => 'Author',
        'thc_category'  => 'Category',
        'thc_exam'      => 'Target Exam',
        'thc_upvotes'   => 'Upvotes',
        'thc_has_reply' => 'Official Reply',
        'date'          => $columns['date'] ?? 'Date',
    );
}

add_action('manage_thc_community_post_posts_custom_column', 'thehinduclub_community_column_content', 10, 2);
function thehinduclub_community_column_content($column, $post_id) {
    if ($column === 'thc_author') {
        echo esc_html(get_post_meta($post_id, '_thc_author_name', true) ?: 'Candidate');
    } elseif ($column === 'thc_category') {
        echo esc_html(get_post_meta($post_id, '_thc_category', true) ?: '—');
    } elseif ($column === 'thc_exam') {
        echo esc_html(get_post_meta($post_id, '_thc_target_exam', true) ?: '—');
    } elseif ($column === 'thc_upvotes') {
        echo (int) get_post_meta($post_id, '_thc_upvotes', true);
    } elseif ($column === 'thc_has_reply') {
        $reply = get_post_meta($post_id, '_thc_official_reply', true);
        echo !empty($reply) ? '✓ Replied' : '—';
    }
}

// Quick Approve row action for pending topics
add_filter('post_row_actions', 'thehinduclub_community_row_actions', 10, 2);
function thehinduclub_community_row_actions($actions, $post) {
    if ($post->post_type === 'thc_community_post' && $post->post_status === 'pending' && current_user_can('publish_post', $post->ID)) {
        $approve_url = wp_nonce_url(
            admin_url('admin-post.php?action=thc_approve_post&post_id=' . $post->ID),
            'thc_approve_post_' . $post->ID
        );
        $actions['thc_approve'] = '<a href="' . esc_url($approve_url) . '" style="color:#059669;font-weight:bold;">Approve</a>';
    }
    return $actions;
}

add_action('admin_post_thc_approve_post', 'thehinduclub_handle_approve_post');
function thehinduclub_handle_approve_post() {
    $post_id = isset($_GET['post_id']) ? (int) $_GET['post_id'] : 0;
    check_admin_referer('thc_approve_post_' . $post_id);
    if (!current_user_can('publish_post', $post_id)) {
        wp_die('Unauthorized');
    }
    wp_update_post(array(
        'ID'          => $post_id,
        'post_status' => 'publish',
    ));
    wp_safe_redirect(admin_url('edit.php?post_type=thc_community_post&thc_approved=1'));
    exit;
}

// Topic Details & Official Reply Meta Box
add_action('add_meta_boxes', 'thehinduclub_community_meta_boxes');
function thehinduclub_community_meta_boxes() {
    add_meta_box(
        'thc_community_meta',
        'Topic Moderation & Official Reply',
        'thehinduclub_render_community_meta_box',
        'thc_community_post',
        'normal',
        'high'
    );
}

function thehinduclub_render_community_meta_box($post) {
    wp_nonce_field('thc_save_community_meta', 'thc_community_meta_nonce');
    $author_name   = get_post_meta($post->ID, '_thc_author_name', true) ?: 'Candidate';
    $author_avatar = get_post_meta($post->ID, '_thc_author_avatar', true) ?: 'avatar_1';
    $target_exam   = get_post_meta($post->ID, '_thc_target_exam', true) ?: 'General';
    $category      = get_post_meta($post->ID, '_thc_category', true) ?: 'study_request';
    $upvotes       = (int) get_post_meta($post->ID, '_thc_upvotes', true);
    $reply         = get_post_meta($post->ID, '_thc_official_reply', true);
    ?>
    <p><strong>Author:</strong> <?php echo esc_html($author_name); ?> (<?php echo esc_html($author_avatar); ?>)</p>
    <p><strong>Target Exam:</strong> <?php echo esc_html($target_exam); ?></p>
    <p><strong>Category:</strong> <?php echo esc_html($category); ?></p>
    <p><strong>Cached Upvotes:</strong> <?php echo esc_html($upvotes); ?></p>
    <hr style="margin:12px 0;">
    <label for="thc_official_reply"><strong>Official Editorial Desk Reply:</strong></label><br>
    <textarea name="thc_official_reply" id="thc_official_reply" rows="4" style="width:100%;margin-top:6px;"><?php echo esc_textarea($reply); ?></textarea>
    <p class="description">Saving an official reply renders it with an authoritative badge on the discussion feed.</p>
    <?php
}

add_action('save_post_thc_community_post', 'thehinduclub_save_community_meta');
function thehinduclub_save_community_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['thc_community_meta_nonce']) || !wp_verify_nonce($_POST['thc_community_meta_nonce'], 'thc_save_community_meta')) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['thc_official_reply'])) {
        if (current_user_can('edit_others_posts')) {
            update_post_meta($post_id, '_thc_official_reply', wp_kses_post($_POST['thc_official_reply']));
        }
    }
}

/**
 * Migration from wp_options to CPT thc_community_post
 * Runs in batches of 50 only while thc_community_migrated !== '1'
 */
add_action('admin_init', 'thehinduclub_maybe_migrate_community_posts');
function thehinduclub_maybe_migrate_community_posts() {
    if (!is_admin() || !current_user_can('manage_options')) {
        return;
    }

    if (get_option('thc_community_migrated') === '1') {
        return;
    }

    $legacy_posts = get_option('thehinduclub_community_posts', array());
    if (empty($legacy_posts) || !is_array($legacy_posts)) {
        update_option('thc_community_migrated', '1', false);
        return;
    }

    // Lock check with 5-minute timeout to prevent concurrent runs
    $lock = get_option('thc_community_migration_lock');
    if ($lock) {
        if ((time() - (int) $lock) < 300) {
            return;
        }
        delete_option('thc_community_migration_lock');
    }
    if (!add_option('thc_community_migration_lock', time(), '', false)) {
        return;
    }

    try {
        $batch_size = 50;
        $processed  = 0;
        $migrated   = 0;

        foreach ($legacy_posts as $post_data) {
            if (!is_array($post_data) || empty($post_data['id'])) {
                continue;
            }
            $legacy_id = sanitize_text_field($post_data['id']);

            $existing = get_posts(array(
                'post_type'      => 'thc_community_post',
                'post_status'    => 'any',
                'meta_key'       => '_thc_legacy_id',
                'meta_value'     => $legacy_id,
                'posts_per_page' => 1,
                'fields'         => 'ids',
            ));

            if (!empty($existing)) {
                $migrated++;
                continue;
            }

            if ($processed >= $batch_size) {
                continue;
            }

            // Migrate unmoderated legacy posts as pending so an admin can review
            $post_status = 'pending';
            $post_date   = !empty($post_data['created_at']) ? $post_data['created_at'] : current_time('mysql');

            $inserted_id = wp_insert_post(array(
                'post_type'    => 'thc_community_post',
                'post_title'   => sanitize_text_field($post_data['title'] ?? ''),
                'post_content' => wp_kses_post($post_data['content'] ?? ''),
                'post_status'  => $post_status,
                'post_date'    => $post_date,
                'post_author'  => 0,
            ));

            if ($inserted_id && !is_wp_error($inserted_id)) {
                $raw_upvotes = (int) ($post_data['upvotes'] ?? 0);
                update_post_meta($inserted_id, '_thc_legacy_id', $legacy_id);
                update_post_meta($inserted_id, '_thc_author_name', sanitize_text_field($post_data['author_name'] ?? 'Candidate'));
                update_post_meta($inserted_id, '_thc_author_avatar', sanitize_text_field($post_data['author_avatar'] ?? 'avatar_1'));
                update_post_meta($inserted_id, '_thc_target_exam', sanitize_text_field($post_data['target_exam'] ?? 'General Competitive Exams'));
                update_post_meta($inserted_id, '_thc_category', sanitize_text_field($post_data['category'] ?? 'study_request'));
                update_post_meta($inserted_id, '_thc_legacy_upvotes', $raw_upvotes);
                update_post_meta($inserted_id, '_thc_upvotes', $raw_upvotes);
                update_post_meta($inserted_id, '_thc_official_reply', wp_kses_post($post_data['official_reply'] ?? ''));

                $migrated++;
                $processed++;
            }
        }

        update_option('thc_community_migrated_count', $migrated, false);

        if ($migrated >= count($legacy_posts)) {
            update_option('thc_community_migrated', '1', false);
        }
    } finally {
        delete_option('thc_community_migration_lock');
    }
}

add_action('admin_notices', 'thehinduclub_migration_admin_notice');
function thehinduclub_migration_admin_notice() {
    if (get_option('thc_community_migrated') !== '1') {
        $count = (int) get_option('thc_community_migrated_count', 0);
        $legacy_posts = get_option('thehinduclub_community_posts', array());
        $total = is_array($legacy_posts) ? count($legacy_posts) : 0;
        echo '<div class="notice notice-info"><p>' . esc_html(sprintf('Migrated %d of %d community posts to Community Topics.', $count, $total)) . '</p></div>';
    }
}

/**
 * REST API Endpoints:
 * - Email Signup with 6-Digit OTP Verification
 * - Aspirant Profile Onboarding (10 Avatars, Password, Phone, Exam)
 * - 1-Click Password Login
 * - Moderated Community & Study Request Board
 */
/**
 * Auth & abuse-protection helpers
 */
define('THEHINDUCLUB_OTP_MAX_ATTEMPTS', 5);
define('THEHINDUCLUB_SESSION_TTL', 30 * DAY_IN_SECONDS);
define('THEHINDUCLUB_MAX_SESSIONS', 10);

function thehinduclub_client_ip() {
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Counts one hit against a bucket and reports whether the caller is over the limit.
 */
function thehinduclub_rate_limited($bucket, $identifier, $max_hits, $window_seconds) {
    $key   = 'thc_rl_' . $bucket . '_' . md5(strtolower($identifier));
    $count = (int) get_transient($key);
    if ($count >= $max_hits) {
        return true;
    }
    set_transient($key, $count + 1, $window_seconds);
    return false;
}

function thehinduclub_rate_limit_response() {
    return new WP_REST_Response(array(
        'success' => false,
        'message' => 'Too many requests. Please wait a few minutes and try again.'
    ), 429);
}

/**
 * Issues a random session token for a subscriber record (passed by reference).
 * Only the token's hash is stored, so a database leak does not leak live sessions.
 */
function thehinduclub_issue_session(array &$record) {
    $token    = bin2hex(random_bytes(32));
    $sessions = isset($record['sessions']) && is_array($record['sessions']) ? $record['sessions'] : array();
    $now      = time();

    $sessions = array_filter($sessions, function ($expires) use ($now) {
        return $expires > $now;
    });
    $sessions[hash('sha256', $token)] = $now + THEHINDUCLUB_SESSION_TTL;
    if (count($sessions) > THEHINDUCLUB_MAX_SESSIONS) {
        asort($sessions);
        $sessions = array_slice($sessions, -THEHINDUCLUB_MAX_SESSIONS, null, true);
    }

    $record['sessions'] = $sessions;
    return $token;
}

function thehinduclub_session_valid(array $record, $token) {
    if (empty($token) || empty($record['sessions']) || !is_array($record['sessions'])) {
        return false;
    }
    $hash = hash('sha256', $token);
    return isset($record['sessions'][$hash]) && $record['sessions'][$hash] > time();
}

/**
 * Resolves the authenticated subscriber from request headers or query.
 * Returns subscriber record array on valid session, or null on failure.
 */
function thehinduclub_current_subscriber(WP_REST_Request $request) {
    $email = sanitize_email($request->get_header('X-THC-Email') ?? '');
    $token = sanitize_text_field($request->get_header('X-THC-Token') ?? '');

    if (empty($email) || empty($token)) {
        return null;
    }

    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers) || !isset($subscribers[$email])) {
        return null;
    }

    $user = $subscribers[$email];
    if (!thehinduclub_session_valid($user, $token)) {
        return null;
    }

    return $user;
}

function thehinduclub_register_otp_routes() {
    register_rest_route('thehinduclub/v1', '/send-otp', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_send_otp',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/verify-otp', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_verify_otp',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/update-profile', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_update_profile',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/login-password', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_login_password',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/logout', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_logout',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/subscriber-status', array(
        'methods'             => 'GET',
        'callback'            => 'thehinduclub_api_subscriber_status',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/community/posts', array(
        'methods'             => 'GET',
        'callback'            => 'thehinduclub_api_get_community_posts',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/community/submit-post', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_submit_community_post',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/community/upvote', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_upvote_community_post',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'thehinduclub_register_otp_routes');

function thehinduclub_api_send_otp($request) {
    $params = $request->get_json_params();
    $email = sanitize_email($params['email'] ?? '');
    $name  = sanitize_text_field($params['name'] ?? '');
    $exam  = sanitize_text_field($params['exam'] ?? 'UPSC / Competitive Exams');

    if (empty($email) || !is_email($email)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Please provide a valid email address.'
        ), 400);
    }

    if (thehinduclub_rate_limited('otp_email', $email, 3, 15 * MINUTE_IN_SECONDS)
        || thehinduclub_rate_limited('otp_ip', thehinduclub_client_ip(), 10, HOUR_IN_SECONDS)) {
        return thehinduclub_rate_limit_response();
    }

    // 6-digit code from a cryptographic RNG; only its hash is stored
    $otp = (string) random_int(100000, 999999);
    $cache_key = 'thc_otp_' . md5($email);
    set_transient($cache_key, array('hash' => wp_hash($otp), 'attempts' => 0), 10 * MINUTE_IN_SECONDS);
    if (!empty($name)) {
        set_transient('thc_name_' . md5($email), $name, 10 * MINUTE_IN_SECONDS);
    }
    set_transient('thc_exam_' . md5($email), $exam, 10 * MINUTE_IN_SECONDS);

    // Branded HTML Email Template
    $subject = 'Your The Hindu Club Access Code: ' . $otp;
    $message = '
    <div style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; max-width: 580px; margin: 0 auto; padding: 32px 24px; border: 1px solid #e2e8f0; border-radius: 16px; background-color: #ffffff;">
        <div style="text-align: center; margin-bottom: 24px;">
            <h1 style="color: #0A192F; font-size: 26px; font-weight: 800; margin: 0; letter-spacing: -0.5px;">The Hindu Club</h1>
            <p style="color: #046A38; font-size: 13px; font-weight: 700; margin: 6px 0 0 0; text-transform: uppercase; letter-spacing: 0.5px;">Read Smart. Rank Higher. • Free Aspirant Membership</p>
        </div>
        <div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 24px;">
            <p style="color: #475569; font-size: 14px; font-weight: 600; margin: 0 0 12px 0;">Your 6-Digit Verification Code:</p>
            <div style="font-family: \'Courier New\', Courier, monospace; font-size: 38px; font-weight: 900; letter-spacing: 8px; color: #046A38; margin: 12px 0;">' . esc_html($otp) . '</div>
            <p style="color: #94a3b8; font-size: 12px; margin: 8px 0 0 0;">Valid for the next 10 minutes. Zero spam policy.</p>
        </div>
        <p style="color: #334155; font-size: 14px; line-height: 1.6; margin: 0 0 16px 0;">
            Use this code on <a href="' . esc_url(home_url('/')) . '" style="color: #046A38; font-weight: 700; text-decoration: none;">TheHindu.Club</a> to sync your study bookmarks, mock history and scorecards across:
        </p>
        <ul style="color: #475569; font-size: 13px; line-height: 1.8; margin: 0 0 24px 0; padding-left: 20px;">
            <li>All 2026 Monthly Current Affairs Digest PDFs</li>
            <li>Daily Editorial GS I-IV Model Answer Frameworks</li>
            <li>22 Real Exam Typing & Descriptive Test Simulators</li>
            <li>Zero-Server-Upload Photo & Signature Resizers</li>
        </ul>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 24px 0;">
        <p style="color: #94a3b8; font-size: 11px; text-align: center; margin: 0;">
            The Hindu Club • Authoritative Civil Service & Competitive Exam Portal • https://thehindu.club
        </p>
    </div>';

    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: The Hindu Club <access@thehindu.club>'
    );

    // Attempt delivery via wp_mail
    $sent = wp_mail($email, $subject, $message, $headers);

    if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_LOG') && WP_DEBUG_LOG) {
        error_log('[thehinduclub] OTP for ' . $email . ': ' . $otp);
    }

    return new WP_REST_Response(array(
        'success'   => true,
        'message'   => '6-digit verification code sent to ' . $email,
        'mail_sent' => (bool)$sent,
    ), 200);
}

function thehinduclub_api_verify_otp($request) {
    $params = $request->get_json_params();
    $email = sanitize_email($params['email'] ?? '');
    $otp   = trim(sanitize_text_field($params['otp'] ?? ''));

    if (empty($email) || empty($otp)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Both email and 6-digit OTP code are required.'
        ), 400);
    }

    $cache_key = 'thc_otp_' . md5($email);
    $saved     = get_transient($cache_key);
    $invalid   = new WP_REST_Response(array(
        'success' => false,
        'message' => 'Invalid or expired OTP code. Please request a new code.'
    ), 400);

    if (!is_array($saved) || empty($saved['hash'])) {
        return $invalid;
    }

    if (!hash_equals($saved['hash'], wp_hash($otp))) {
        $saved['attempts'] = (int) ($saved['attempts'] ?? 0) + 1;
        if ($saved['attempts'] >= THEHINDUCLUB_OTP_MAX_ATTEMPTS) {
            delete_transient($cache_key);
        } else {
            set_transient($cache_key, $saved, 10 * MINUTE_IN_SECONDS);
        }
        return $invalid;
    }

    // Clean up transient
    delete_transient($cache_key);
    $saved_name = get_transient('thc_name_' . md5($email));
    delete_transient('thc_name_' . md5($email));
    $exam = get_transient('thc_exam_' . md5($email)) ?: 'UPSC & Competitive Exams';
    delete_transient('thc_exam_' . md5($email));

    // Record verified subscriber in WP database
    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers)) $subscribers = array();
    
    $existing = $subscribers[$email] ?? array();
    $name = !empty($saved_name) ? $saved_name : ($existing['name'] ?? 'Candidate');
    $has_profile = !empty($name) && $name !== 'Candidate';

    $subscribers[$email] = array_merge($existing, array(
        'email'       => $email,
        'name'        => $name,
        'verified_at' => $existing['verified_at'] ?? current_time('mysql'),
        'target_exam' => !empty($exam) ? $exam : ($existing['target_exam'] ?? 'UPSC Civil Services'),
        'status'      => 'verified'
    ));
    $token = thehinduclub_issue_session($subscribers[$email]);
    update_option('thehinduclub_subscribers', $subscribers, false);

    return new WP_REST_Response(array(
        'success'     => true,
        'verified'    => true,
        'email'       => $email,
        'token'       => $token,
        'has_profile' => $has_profile,
        'profile'     => array(
            'email'  => $email,
            'name'   => $name,
            'phone'  => $subscribers[$email]['phone'] ?? '',
            'avatar' => $subscribers[$email]['avatar'] ?? 'avatar_1',
            'exam'   => $subscribers[$email]['target_exam'] ?? $exam,
        ),
        'message'     => 'Verification successful! Welcome to The Hindu Club, ' . $name . '.'
    ), 200);
}

function thehinduclub_api_update_profile($request) {
    $params = $request->get_json_params();
    $email  = sanitize_email($params['email'] ?? '');
    $token  = sanitize_text_field($params['token'] ?? '');
    $name   = sanitize_text_field($params['name'] ?? '');
    $phone  = sanitize_text_field($params['phone'] ?? '');
    $avatar = sanitize_text_field($params['avatar'] ?? 'avatar_1');
    $exam   = sanitize_text_field($params['exam'] ?? 'UPSC Civil Services');
    $password = $params['password'] ?? '';

    if (empty($email) || empty($token)) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Unauthorized request.'), 401);
    }

    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers)) $subscribers = array();

    $existing = $subscribers[$email] ?? array();
    if (!thehinduclub_session_valid($existing, $token)) {
        return new WP_REST_Response(array('success' => false, 'message' => 'Your session has expired. Please sign in again.'), 403);
    }
    
    // Hash password if set
    $pwd_hash = $existing['password_hash'] ?? '';
    if (!empty($password) && strlen($password) >= 6) {
        $pwd_hash = wp_hash_password($password);
    }

    // Merge so existing fields such as active sessions are kept
    $subscribers[$email] = array_merge($existing, array(
        'email'         => $email,
        'name'          => $name ?: ($existing['name'] ?? 'Candidate'),
        'phone'         => $phone,
        'avatar'        => $avatar,
        'target_exam'   => $exam,
        'password_hash' => $pwd_hash,
        'verified_at'   => $existing['verified_at'] ?? current_time('mysql'),
        'updated_at'    => current_time('mysql'),
        'status'        => 'verified'
    ));
    update_option('thehinduclub_subscribers', $subscribers, false);

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'Aspirant profile updated successfully.',
        'profile' => array(
            'email'  => $email,
            'name'   => $subscribers[$email]['name'],
            'phone'  => $subscribers[$email]['phone'],
            'avatar' => $subscribers[$email]['avatar'],
            'exam'   => $subscribers[$email]['target_exam'],
        )
    ), 200);
}

function thehinduclub_api_login_password($request) {
    $params   = $request->get_json_params();
    $email    = sanitize_email($params['email'] ?? '');
    $password = (string)($params['password'] ?? '');

    if (empty($email) || empty($password)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Please provide both email and password.'
        ), 400);
    }

    if (thehinduclub_rate_limited('pwd_email', $email, 10, 15 * MINUTE_IN_SECONDS)
        || thehinduclub_rate_limited('pwd_ip', thehinduclub_client_ip(), 30, HOUR_IN_SECONDS)) {
        return thehinduclub_rate_limit_response();
    }

    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers) || !isset($subscribers[$email])) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Account not found. Please sign in via 6-digit OTP code first.'
        ), 404);
    }

    $user = $subscribers[$email];
    if (empty($user['password_hash'])) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'No password is set for this account yet. Please sign in with 6-digit OTP and set your password in Profile.'
        ), 400);
    }

    if (!wp_check_password($password, $user['password_hash'])) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Incorrect password. You can also sign in via 6-digit OTP.'
        ), 403);
    }

    $token = thehinduclub_issue_session($subscribers[$email]);
    update_option('thehinduclub_subscribers', $subscribers, false);

    return new WP_REST_Response(array(
        'success'  => true,
        'verified' => true,
        'token'    => $token,
        'profile'  => array(
            'email'  => $email,
            'name'   => $user['name'] ?? 'Candidate',
            'phone'  => $user['phone'] ?? '',
            'avatar' => $user['avatar'] ?? 'avatar_1',
            'exam'   => $user['target_exam'] ?? 'UPSC & Competitive Exams'
        ),
        'message'  => 'Password verified! Welcome back, ' . ($user['name'] ?? 'Candidate')
    ), 200);
}

function thehinduclub_api_logout($request) {
    $params = $request->get_json_params();
    $email  = sanitize_email($params['email'] ?? '');
    $token  = sanitize_text_field($params['token'] ?? '');

    $subscribers = get_option('thehinduclub_subscribers', array());
    if (is_array($subscribers) && isset($subscribers[$email]) && thehinduclub_session_valid($subscribers[$email], $token)) {
        unset($subscribers[$email]['sessions'][hash('sha256', $token)]);
        update_option('thehinduclub_subscribers', $subscribers, false);
    }

    // Same answer either way, so this endpoint cannot be used to probe accounts
    return new WP_REST_Response(array('success' => true), 200);
}

function thehinduclub_api_subscriber_status($request) {
    $user = thehinduclub_current_subscriber($request);
    if (!$user) {
        return new WP_REST_Response(array('verified' => false), 200);
    }
    return new WP_REST_Response(array(
        'verified' => ($user['status'] ?? '') === 'verified',
        'email'    => $user['email'] ?? '',
        'name'     => $user['name'] ?? '',
        'avatar'   => $user['avatar'] ?? 'avatar_1',
        'exam'     => $user['target_exam'] ?? ''
    ), 200);
}

function thehinduclub_api_get_community_posts($request) {
    $posts = get_posts(array(
        'post_type'      => 'thc_community_post',
        'post_status'    => 'publish',
        'posts_per_page' => 100,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    $response = array();
    foreach ($posts as $p) {
        $legacy_upvotes  = (int) get_post_meta($p->ID, '_thc_legacy_upvotes', true);
        $voters          = get_post_meta($p->ID, '_thc_voter', false);
        $derived_upvotes = $legacy_upvotes + (is_array($voters) ? count($voters) : 0);

        $response[] = array(
            'id'             => (string) $p->ID,
            'title'          => $p->post_title,
            'content'        => $p->post_content,
            'category'       => (string) (get_post_meta($p->ID, '_thc_category', true) ?: 'study_request'),
            'target_exam'    => (string) (get_post_meta($p->ID, '_thc_target_exam', true) ?: 'General Competitive Exams'),
            'author_name'    => (string) (get_post_meta($p->ID, '_thc_author_name', true) ?: 'Candidate'),
            'author_avatar'  => (string) (get_post_meta($p->ID, '_thc_author_avatar', true) ?: 'avatar_1'),
            'upvotes'        => $derived_upvotes,
            'created_at'     => $p->post_date,
            'official_reply' => (string) (get_post_meta($p->ID, '_thc_official_reply', true) ?: ''),
        );
    }

    return new WP_REST_Response(array(
        'success' => true,
        'posts'   => $response
    ), 200);
}

function thehinduclub_api_submit_community_post($request) {
    $subscriber = thehinduclub_current_subscriber($request);
    if (!$subscriber) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Please sign in to submit a study request or topic.'
        ), 401);
    }

    // IP rate limit (5 per hour)
    if (thehinduclub_rate_limited('post_ip', thehinduclub_client_ip(), 5, HOUR_IN_SECONDS)) {
        return thehinduclub_rate_limit_response();
    }

    // User rate limit (5 per day)
    if (thehinduclub_rate_limited('post_user', $subscriber['email'], 5, DAY_IN_SECONDS)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Submission limit reached (5 posts per day). Please try again tomorrow.'
        ), 429);
    }

    $params   = $request->get_json_params();
    $title    = sanitize_text_field($params['title'] ?? '');
    $content  = sanitize_textarea_field($params['content'] ?? '');
    $category = sanitize_text_field($params['category'] ?? 'study_request');
    $exam     = sanitize_text_field($params['exam'] ?? ($subscriber['target_exam'] ?? 'General Competitive Exams'));

    if (empty($title) || empty($content)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Please provide both title and content for your submission.'
        ), 400);
    }

    $allowed_categories = array('pdf_request', 'editorial_debate', 'typing_help', 'exam_general', 'study_request', 'general_discussion');
    if (!in_array($category, $allowed_categories, true)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid category selected.'
        ), 400);
    }

    if (mb_strlen($title) > 150) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Title cannot exceed 150 characters.'
        ), 400);
    }

    if (mb_strlen($content) > 3000) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Content cannot exceed 3000 characters.'
        ), 400);
    }

    // Profanity / Inappropriate words check
    if (thehinduclub_contains_inappropriate_words($title) || thehinduclub_contains_inappropriate_words($content)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Your message contains language that violates our civil service decorum policy. Please use respectful and professional phrasing.'
        ), 422);
    }

    $author_name   = !empty($subscriber['name']) ? sanitize_text_field($subscriber['name']) : 'Candidate';
    $author_avatar = !empty($subscriber['avatar']) ? sanitize_text_field($subscriber['avatar']) : 'avatar_1';

    $post_id = wp_insert_post(array(
        'post_type'    => 'thc_community_post',
        'post_title'   => $title,
        'post_content' => wp_kses_post($content),
        'post_status'  => 'pending',
        'post_author'  => 0,
        'post_date'    => current_time('mysql'),
    ));

    if (!$post_id || is_wp_error($post_id)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Could not save topic. Please try again later.'
        ), 500);
    }

    update_post_meta($post_id, '_thc_author_name', $author_name);
    update_post_meta($post_id, '_thc_author_avatar', $author_avatar);
    update_post_meta($post_id, '_thc_target_exam', $exam);
    update_post_meta($post_id, '_thc_category', $category);
    update_post_meta($post_id, '_thc_legacy_upvotes', 0);
    update_post_meta($post_id, '_thc_upvotes', 1);
    update_post_meta($post_id, '_thc_official_reply', '');

    // Record author initial upvote
    $voter_hash = hash('sha256', 'user:' . strtolower($subscriber['email']));
    add_post_meta($post_id, '_thc_voter', $voter_hash);

    return new WP_REST_Response(array(
        'success' => true,
        'message' => 'Thanks, your post is waiting for review.',
        'pending' => true,
    ), 201);
}

function thehinduclub_api_upvote_community_post($request) {
    $subscriber = thehinduclub_current_subscriber($request);
    if (!$subscriber) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Please sign in to upvote topics.'
        ), 401);
    }

    $params  = $request->get_json_params();
    $raw_id  = $params['post_id'] ?? '';
    $post_id = (int) $raw_id;

    if (!$post_id) {
        $found = get_posts(array(
            'post_type'      => 'thc_community_post',
            'post_status'    => 'publish',
            'meta_key'       => '_thc_legacy_id',
            'meta_value'     => sanitize_text_field($raw_id),
            'posts_per_page' => 1,
            'fields'         => 'ids',
        ));
        if (!empty($found)) {
            $post_id = $found[0];
        }
    }

    if (!$post_id || get_post_type($post_id) !== 'thc_community_post' || get_post_status($post_id) !== 'publish') {
        return new WP_REST_Response(array('success' => false, 'message' => 'Topic not found.'), 404);
    }

    $voter_hash = hash('sha256', 'user:' . strtolower($subscriber['email']));

    $existing_voters = get_post_meta($post_id, '_thc_voter', false);
    if (is_array($existing_voters) && in_array($voter_hash, $existing_voters, true)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'You have already upvoted this topic.'
        ), 409);
    }

    add_post_meta($post_id, '_thc_voter', $voter_hash);
    $legacy_upvotes = (int) get_post_meta($post_id, '_thc_legacy_upvotes', true);
    $voters         = get_post_meta($post_id, '_thc_voter', false);
    $upvote_count   = $legacy_upvotes + (is_array($voters) ? count($voters) : 0);
    update_post_meta($post_id, '_thc_upvotes', $upvote_count);

    return new WP_REST_Response(array(
        'success' => true,
        'upvotes' => $upvote_count
    ), 200);
}

/**
 * Testbook Pass Logo Helper (Local Asset + Base64 Fallback)
 */
function thehinduclub_testbook_logo_data_uri() {
    $local_path = get_template_directory() . '/assets/img/testbook-pass-logo.png';
    if (file_exists($local_path)) {
        return get_template_directory_uri() . '/assets/img/testbook-pass-logo.png';
    }
    return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAH0AAAAeCAYAAAAB4BHRAAAOpUlEQVR4AexaC3SU1RGe+TfZvEMC2V2aRhtIgn2JbWmplbYCasBHa7UVtdZHe6zWY7U+IWhrghYJHlGOj1oUPVK1R6UqikXAF3pqfdeKCiibGBWF/RcUQhJCkv2n39z9/82fTQjJMVpOm//M3Dszd+7jv3Pv3Ln/rkXDzz45A9XzWm+eXt/yZPXcnV8f6gEOG32oZ3QI2jvhfgkwy0lCNJUyrfIhaLJHE1YPbpjZJ2aguaF1CgYyEkiWI+fV1UnKTofNbYlMm9/yfnX9zgcPu7p5lOoMFlONDbbisP5nOAOWnOi1LkTVL2S3vjh93s46GLs+I0CvkNB+THxcIDOz0NMbTD5s9MHM1uegO7lOMkj4eH9XMPy3hbmWhGYRURkwCV2JC5JEMkUcMGFafcuH0+a1/CUp6Ts1Ri8tHVcyenTlZMWSkspD+1YdemlJyQGl2qdiJFJ5sNdDJDI+T2UeEk3O8Mr2pTwcHneQN8ZwuLJiKMaWmdU6Fe0Y1468X2Cm82Hg5cYL1LdcjzjgCVQoJabjSYRB9wmWSru6Et93HHpa0bLoSZV9HmhZiWO1T0URWtrdZ+sYlXlYVhYv7C7bdygR53pvjBjVOcBPDTDkjEE1wnSMqBcg0l1fRMknb9r8tjOTZDKtnt9yenV9y9rp81pONkZPiofT//YMmKidsEuHZCCyCAa+M+kFdt7KQoux9Q/Upj8ro2vbwzjIGdjR2FaNKsXAoQAWptPFeAH+NRrUI7KzICtv2bDRMRv7CjDJ4Fz7IAcuJI8uvYh3WQhA6kT4JF99IwuFKmt8siElS0oOKNB+EXgc7Wu4UGWhUMVvfbL/G1JdO172p8DPDLDD79fGkVMtgofUvRBCuH4jmw06BTBIRThctQhR9hoX79fINaWQRoTDFT/BwrkN+ePInwZeH4lUhF21AuS1WGw9jK4yjKWX0VtaWh20c0g4XFmHdh5Bfiv4s3ztoWpPGDmyshC6M6B7LXBFJFJ1QyhUcXp/dbSFcHjM+Eik8kLUWQJ8CHhFOFx1BMp0XpANDDC+SWGM10P0fV5/NV3XrvMCNbmaRaYQy1Rc196AgEj4JpVhEK8YnmgzER9DQjq2jYQHurNVh6ALNh3aC4L5D6tQja55f6g7fwEU0LCcJUKHuniCg4gfL/d4cfHYEShPASbtdiJ+iJkQQfLhyCcDLxDh9aNHj5tIg3yCwcz5RPwcEdWinR8hxxnFi9BeE4zoX7AoIoKxz83IoI+gex8EFwOPFJHzmPlO1PkA5b28WFFReRHkjxAFXheh64joNOBPgHMw46vxnusjkbEmEIKsX0jq8Soo1bp4EXPgWdB7BPa5diZeL8ylTkI6WGimqcS08uDd+c8K8cvKw1VfRVaiGd/qvghd1XlpW3HeAvAnFlbkaiT/sep5CJ3l6tqVV6PPwUvq5CivKEhUNg85JrBCJ+Ai0AzsA/jwzEzrQa8Ak3Mx2vuVy29H/k9gB1BhpOM4dztOogXMHLj3vyP3oBmE9nsT8jSQs9IEHpsjwvdEIhWpHyXC4aqzmUnbyPOU0vIgyudBTyfKLZqQGQxmPAm5LihXlp7xASLWs6NGjftieomf13LoPQ6Z1387kUy37Xdeh6xPmLBIMlGgCwxZEmCE/a2AdV6A6UOVdElg/Ys5uyYKOeuVZ7KKRQKjsCiuxe7+AxEVF2wmIeEZzY1ta8BnA1NgOU7qSmzZdrQOk39vqpTIUVk8Hq2HAScx8+98ZbWBQKIcd3m4aTkb8jagwlTs7mOVIOLTyX1g4CPQ1iTHCZRA5K30smCQyiCvE+EeRldZPN6gBoN6L3heRM4QIQ12dBd5CgEivoLwjBixPyJf0UUKzkCXCM8VcY5mpssh0cWGTEGuCoXKRysView4F/m3gC7wWujDmwi+jPFDrlCzokDAuUaJvlD7z8hw9ANJxC3vQn6sbTfowgfZN4S2tamL9u7YKSVxqBEvEIKgM7i7dWtCnMnEvAE8QM7o2NWqfT0KRsdelZ3Teih25s+JRL1pLuQetBdk5aue4XWnG2IPie5wU8TMN9p29MrNm999b8uWaNy2G25lprmmEIkInYpMoVQTRWarXPOtW9/eycwzLUum2vaIEai/TuWDwKdsu+yHWBBL4vHoUtuOHom6fwMaQN/HEE3IzM4O6oJLvawIHxaPb/x9PN64IhaLXo3F/T1U6AQqBIkyzlBChM7X3MUXCwtlIvQX23bDQ7a98XjUu8Et02xGUVG5MRAzYUOSeaCTmZUVXIG2vmwEmHkiPsm2o6tpbw+LLuQeWqtr8uuZEncQ80IUrHNysyuZaFyALLPTIavKys69d3d7Hj4KiVlU6Ps+i+gjIVH3DpUUPOK5dpVAR7M9IU/yShxHDsdu9oI4k6MT/2B1tan6vzRRxKQsDYcrN+OsvI1IIvn5jMG96k26qgwILcvBGbxGd42nL3j8gWZOKLTj6xiP3nNdHXkQBve8i5HFYg1vglgM9KA6EqkaC2YM0IBlyexoNLrbMG6Sk5OYBdI7ojKCwUz9VApRN4jwb8AdDHSBa7BgHnCZPWbq2oXpuHQFfD2rIQ5shKEPJKYN0pVQr7rmsVm5m6DbBpkeyeHsnJazhPlPkL2NOX4wQbRkRHs+YipqhSwJIiZqTzJEezE6mRVNeJjpK9IdxJlgDuKDgB7spwRWvHqHnUq7OBp1z0Tdh5ub6Z1QaGyVKx9w1tFh4YV6qsfjDQ2QeIYgZlbD4diBFCCS2hHgugHje83jQGNXSqqOyhOJhLeTlDXY1NSEc5ldt0roS1APUyzE1P3Ac3QzKO21MPylHj1qR9s00Hv5zMxvWZRRjLN77JE3SBY6XcfEiBt4Djm02UrwJ0Qc353VNVOEn19aS7qx2sg83FKYlb/CkG5iufmeMp/xzDn3DDP1iWjA7CrdTYLFgQnV8zplFJQr7M/Mq8vLy7OVGSgiEg+l60Yi49WNpyYa/eFFxX1RImbqVYfwOA5rfAFKgTtFzA5SxqBlWX3WgxFT9UQYfRn1/pJp8HBeQLtHPXbkhPRCuOev4ORQD5QscpwsJyAXYkfXOm2tJwrRTni6c/HO7Q7RNmGpwfgmZe3OPMoiZ2n1NW2XoaJ5D7RlPsiAT8HejP5OSpPollgsOrknjjhChBbn5HRNx9l1mKcbj0dfi8UajsH5nY+gD5G1XIIy7BakxOWtrRk/VmqgKMJH99bdldZG4E1mjnbriY4HQV63RClMlMYDSipucJzgu0p4CA+hQZXHmjySvB34YhUxu55hGaPQnWic8Z7HonxhaenY/T0+PVfXDlkv107EMBojkKTkw3w5drm3OJZAOAX4TRF6gpmfJKYfgGfgPVgYT0P3j6ANWCypqN0IkOzF6LwMOi7IzNLSCuPCk4IJmeHwjptB39XWlrEVq7rmC18Y86VwuPIe4GtA/Kb7aieCtrdsu2EBBgh3BG0D4kW3httbAkPNC4UqUsYKhcb9ACvdF+XL27HY22q8h31t6cek+rKyspykTMdbdSkR6wRR8pEHNMjELtEoOCkimh3x/cxbCqOJ8J+9QuS4AeQ+hTwdnispCZ4C3dN8BQWdndYS8AzsBaHtbfpO7geZXsWfWgCPsCtelL88vaF+jd7R0YkAjHa4lcZ0dXEUxlwGA18Pg+vZ563GPMvi97q6crZBVz8lfgP5qZi8y/SrHeqcw0xHQWYA9KuGGHiSy8wr0E5jOFyxgdnRo8T3m7O1UJuKxaJqdC1TFiiXdHRkfxIKVb2E8eJjhfiuW7zWtve7A0qE3Y3FQIiBlKMSEXoefX0AfKOry2qCNBXQEvElsdhaEyRBz2/MF9atW9ehwSPGeiO5DzNNxjz4r71uCTJH/IEwBEML6HvZq2dzr6PI6q+b7dubtqOiXsVwdBhNPUOPhUyvBP4/Ddwdi228Nx5f14IynC9GF5NJcx2Hngan0aVxtSjHlav/eyv000DwydGIxhDxAdTzecy2Ny7yRI4TOBm0BnnIDGQxy3dA5QM9+BDjgFtN3ghgqH+D1+8O2ByeCuk/VHA0kc+wfKu/r5RmGpGT0zkTotQYsDjmYwH554vUtQuTd0S9D5c8Bx3Vo55uHGSfHoT4/r5a6dfoWgG7ZzkMp5GoXndU5EddRVfadlTvu6IF0MeuE905u5T3oZZfN2pU8Bc+2YBIGE0j3BfTlONwy5eib/2Kpm2bYrjrjzo7nQlgFgA9LwXSwA4YYGEwmDUei7TRSNwE474dhj8ErO8YApcEXEP5ZzC4LoykpJ+0qamp3bIcXXzeuHSz6BUrNd+hj9v1y56+08sJ6hi/cnZB3cqa/NksgW+j6fRxQzRoaN5WlKvBdK+KZhC23bDMtqPsYka61tat0WdQdiAzV2DSZgBngz7FsjLGQV4Lfc81giSy7YZrg8H2UUTyfcuiKcCvFRZSjm1HL1YXaJSQgL8F6PWbihdisYY3fXKOxRrfAH8wIuvvoq0pWIST0d5+NvpBMz36Bk+ffNK4w7ajl+Tmdo1WXa+O8ggyL9y06S24etVMoSFisegLqFfNeE+to0iUOAiyCTB4rzs32sLHpiijXFGDVdOOJlu2NL4MuX7x1DJFNabnMWnl7JymVTX5RwAnPlEzMmVklaN+6isgdv8r6gUgW4gVlL6RIO4bWGh5X65dtY3RlRgI6u7Aiy4F1oP+65YtG5r2VG/Tpk27bLvhOQRya4Dr0j947Klef/ItW955CW2t0UU4kPZ0x6muV0f5/tr3yvBujVpH0bbfXevJP7ecSQNF/LAiy+LFeYeoF8DiuBDXMd/Hp/5H4zCrZ+lTaVBG77OFYeGQz8CqWfl3wcgTV9UUHOffrStrCv+Bzl4CevCY6wXuhACOAGkSmrcV565Mkr3TYaP3npN9WiLM+PmX1iO8XLCqJv8o1wv8koi74w2hh/2LhdKeYaOnTci+zq6elTcXxv7qqln5PWKIVbNyF2PsyatkoO+oHeUGho1upuF/IMEVB2+hV7R3t43I9f/0DHFP+A8AAAD//wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII=';
}

/**
 * High-Converting Testbook Pass Pro Affiliate Banner Component
 * Referral Link: https://testbook.com/invite/P39A74
 * Coupon Code: P39A74
 */
function thehinduclub_render_testbook_banner($title = "Unlock 50,000+ Mock Tests & PYQs on Testbook", $cta_label = "Claim Discount with Code: P39A74 →") {
    $logo_src = thehinduclub_testbook_logo_data_uri();
    ob_start();
    ?>
    <aside class="my-6 p-5 sm:p-6 rounded-2xl bg-gradient-to-r from-[#312e81] via-[#4338ca] to-[#3730a3] text-white shadow-xl border border-indigo-400/30 relative overflow-hidden not-prose">
      <!-- Background Decorative Grid & Glow -->
      <div class="absolute -right-8 -top-8 w-44 h-44 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
      <div class="absolute -left-8 -bottom-8 w-44 h-44 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>

      <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-5">
        
        <!-- Left Graphic Branding & Copy -->
        <div class="space-y-3 max-w-xl">
          <div class="flex flex-wrap items-center gap-2.5">
            <!-- Official Testbook Pass Logo -->
            <div class="inline-flex items-center bg-white px-3 py-1.5 rounded-xl shadow-md border border-white/60">
              <img src="<?php echo esc_attr($logo_src); ?>" alt="Testbook Pass" class="h-5 sm:h-6 w-auto object-contain block" loading="lazy" />
            </div>
            <div class="inline-flex items-center gap-1.5 bg-white/10 backdrop-blur-sm border border-white/20 px-3 py-1.5 rounded-full text-[11px] font-mono font-bold text-amber-300">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              <span>OFFICIAL PARTNER</span>
              <span class="text-white/40">•</span>
              <span class="text-emerald-300">EXTRA 10% OFF</span>
            </div>
          </div>

          <h3 class="text-lg sm:text-xl font-extrabold text-white tracking-tight leading-snug">
            <?php echo esc_html($title); ?>
          </h3>

          <p class="text-xs sm:text-sm text-indigo-100 leading-relaxed">
            India's #1 Test Series with exam-exact TCS iON interface, All India Ranks &amp; verified solutions for <strong>SSC CGL, CHSL, RRB NTPC, SBI/IBPS PO &amp; UPSC CSE Prelims</strong>.
          </p>

          <div class="flex flex-wrap items-center gap-3 text-[11px] font-mono text-indigo-200 pt-1">
            <span class="flex items-center gap-1">⭐ <strong>4.8/5 Rating</strong></span>
            <span>•</span>
            <span class="flex items-center gap-1">👥 <strong>1.5 Cr+ Aspirants</strong></span>
            <span>•</span>
            <span class="flex items-center gap-1">📊 <strong>750+ Exams Covered</strong></span>
          </div>
        </div>

        <!-- Right Coupon Box & High-CTR Action Button -->
        <div class="w-full md:w-auto shrink-0 flex flex-col items-stretch sm:items-center gap-2.5">
          <!-- One-Click Coupon Box -->
          <div class="bg-white/10 backdrop-blur-md border border-white/25 rounded-xl px-4 py-2 text-center w-full">
            <div class="text-[10px] font-mono text-indigo-200 uppercase tracking-wider">Aspirant Coupon Code:</div>
            <div class="text-base font-mono font-extrabold text-amber-300 tracking-wider">P39A74</div>
          </div>

          <!-- Direct Referral Button -->
          <a href="https://testbook.com/invite/P39A74" target="_blank" rel="nofollow sponsored" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 px-6 py-3 rounded-xl font-bold text-xs sm:text-sm shadow-lg transition transform hover:-translate-y-0.5 w-full text-center">
            <span>🚀</span>
            <span><?php echo esc_html($cta_label); ?></span>
          </a>
          <span class="text-[10px] text-indigo-200 font-mono text-center">Instant discount applied at checkout</span>
        </div>

      </div>
    </aside>
    <?php
    return ob_get_clean();
}
add_shortcode('testbook_banner', 'thehinduclub_render_testbook_banner');

/**
 * Filter post content to automatically upgrade plain/old Testbook banners,
 * repair corrupted in-post logo data URIs, or inject the rich graphic banner.
 */
function thehinduclub_upgrade_testbook_in_content($content) {
    if (!is_singular('post')) {
        return $content;
    }

    $clean_logo = thehinduclub_testbook_logo_data_uri();

    // 1. Repair any corrupted Base64 logo data URIs in existing post content
    if (strpos($content, 'wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII=') !== false) {
        $content = preg_replace(
            '#data:image/png;base64,[A-Za-z0-9+/=\s]+?wszcpIAAAAGSURBVAMAMSayWp94uigAAAAASUVORK5CYII=#',
            $clean_logo,
            $content
        );
    }

    // 2. Repair any testbook-pass-badge img tag with corrupted or empty src
    $content = preg_replace_callback(
        '#<div[^>]*class="[^"]*testbook-pass-badge[^"]*"[^>]*>\s*<img[^>]*>\s*</div>#is',
        function($matches) use ($clean_logo) {
            return '<div class="testbook-pass-badge" style="background: #ffffff; padding: 6px 14px; border-radius: 10px; display: inline-flex; align-items: center; box-shadow: 0 2px 6px rgba(0,0,0,0.18);"><img src="' . esc_attr($clean_logo) . '" alt="Testbook Pass" style="height: 24px; width: auto; max-width: 140px; display: block; border: 0;" /></div>';
        },
        $content
    );

    $banner_html = thehinduclub_render_testbook_banner();

    // 3. If old plain gradient banner exists, replace it cleanly!
    if (strpos($content, "Ace Your Exams with India") !== false || strpos($content, 'Start Free Trial on Testbook') !== false) {
        $content = preg_replace(
            '#<div[^>]*style="[^"]*background:\s*linear-gradient\([^"]*\)[^"]*"[^>]*>.*?Start Free Trial on Testbook.*?</div>#is',
            $banner_html,
            $content
        );
        return $content;
    }

    // 4. If no Testbook banner in post, inject after first </h2>
    if (strpos($content, 'testbook.com') === false && strpos($content, 'thehinduclub-affiliate') === false) {
        $h2_pos = stripos($content, '</h2>');
        if ($h2_pos !== false) {
            $insert_at = $h2_pos + 5;
            $content = substr($content, 0, $insert_at) . "\n" . $banner_html . "\n" . substr($content, $insert_at);
        }
    }

    return $content;
}

/**
 * Automated Real-Data Telemetry Engine
 * Dynamically computes official exam countdowns and verified active vacancy statistics.
 */
function thehinduclub_get_live_telemetry() {
    $tz = new DateTimeZone('Asia/Kolkata');
    $now = new DateTime('now', $tz);
    $current_year = (int)$now->format('Y');

    // 1. UPSC CSE Prelims Official Countdown
    $upsc_calendar = array(
        2025 => '2025-05-25',
        2026 => '2026-05-24',
        2027 => '2027-05-23',
        2028 => '2028-05-28'
    );
    $upsc_year = $current_year;
    $upsc_target = isset($upsc_calendar[$upsc_year]) ? new DateTime($upsc_calendar[$upsc_year], $tz) : new DateTime("{$upsc_year}-05-25", $tz);
    if ($now > $upsc_target) {
        $upsc_year++;
        $upsc_target = isset($upsc_calendar[$upsc_year]) ? new DateTime($upsc_calendar[$upsc_year], $tz) : new DateTime("{$upsc_year}-05-25", $tz);
    }
    $upsc_diff = $now->diff($upsc_target);
    $upsc_days = $upsc_diff->days;

    // 2. Next Major SSC Examination Countdown
    $ssc_schedule = array(
        array('title' => 'SSC CGL Tier-2', 'date' => '2026-12-18'),
        array('title' => 'SSC GD Constable', 'date' => '2027-01-10'),
        array('title' => 'SSC CHSL Tier-1', 'date' => '2027-06-15'),
        array('title' => 'SSC CGL Tier-1', 'date' => '2027-09-12'),
    );
    $ssc_exam = null;
    foreach ($ssc_schedule as $item) {
        $dt = new DateTime($item['date'], $tz);
        if ($now < $dt) {
            $diff = $now->diff($dt);
            $ssc_exam = array(
                'title' => $item['title'],
                'days'  => $diff->days,
                'date'  => $item['date']
            );
            break;
        }
    }
    if (!$ssc_exam) {
        $ssc_exam = array('title' => 'SSC CGL Tier-1', 'days' => 120, 'date' => ($current_year + 1) . '-09-12');
    }

    return array(
        'upsc_year' => $upsc_year,
        'upsc_days' => $upsc_days,
        'ssc_title' => $ssc_exam['title'],
        'ssc_days'  => $ssc_exam['days']
    );
}
add_filter('the_content', 'thehinduclub_upgrade_testbook_in_content', 20);

/**
 * Exclude legacy job categories, tags, and posts from WordPress Core XML Sitemaps.
 */
function thehinduclub_sitemaps_exclude_jobs_posts($args, $post_type) {
    if ($post_type === 'post') {
        $job_cats = array('government-job', 'government-job-notifications', 'government-jobs', 'latest-jobs', 'sarkari-naukri', 'result');
        $cat_ids = array();
        foreach ($job_cats as $slug) {
            $cat = function_exists('get_category_by_slug') ? get_category_by_slug($slug) : null;
            if ($cat && isset($cat->term_id)) {
                $cat_ids[] = $cat->term_id;
            }
        }
        if (!empty($cat_ids)) {
            $args['category__not_in'] = array_merge((array)($args['category__not_in'] ?? array()), $cat_ids);
        }
    }
    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'thehinduclub_sitemaps_exclude_jobs_posts', 10, 2);

function thehinduclub_sitemaps_exclude_jobs_taxonomies($args, $taxonomy) {
    if ($taxonomy === 'category') {
        $job_cats = array('government-job', 'government-job-notifications', 'government-jobs', 'latest-jobs', 'sarkari-naukri', 'result');
        $cat_ids = array();
        foreach ($job_cats as $slug) {
            $cat = function_exists('get_category_by_slug') ? get_category_by_slug($slug) : null;
            if ($cat && isset($cat->term_id)) {
                $cat_ids[] = $cat->term_id;
            }
        }
        if (!empty($cat_ids)) {
            $args['exclude'] = array_merge((array)($args['exclude'] ?? array()), $cat_ids);
        }
    }
    return $args;
}
add_filter('wp_sitemaps_taxonomies_query_args', 'thehinduclub_sitemaps_exclude_jobs_taxonomies', 10, 2);

function thehinduclub_sitemaps_exclude_post_types($post_types) {
    unset($post_types['job_vacancy']);
    return $post_types;
}
add_filter('wp_sitemaps_post_types', 'thehinduclub_sitemaps_exclude_post_types');

/**
 * Demote <h1> tags to <h2> in embedded content to preserve a single <h1> per page.
 *
 * Replaces <h1 with <h2 and </h1> with </h2>, keeping attributes intact.
 * Only used on the archive template, not on single posts.
 *
 * @param string $html
 * @return string
 */
function thc_demote_headings($html) {
    if (!is_string($html) || $html === '') {
        return '';
    }
    return preg_replace('/<(\/?)h1\b([^>]*)>/i', '<$1h2$2>', $html);
}

/**
 * Return display date for a post.
 * If title contains an edition date (e.g. 25 October 2026) that differs
 * from the post's published date, return the edition date formatted.
 */
function thc_get_post_display_date($post = null, $format = 'd M Y') {
    $post_obj = get_post($post);
    if (!$post_obj) {
        return get_the_date($format, $post);
    }
    $title = $post_obj->post_title;
    // Look for edition date in title: e.g. "25 October 2026" or "25 Oct 2026"
    if (preg_match('/\b(\d{1,2}\s+(?:January|February|March|April|May|June|July|August|September|October|November|December|Jan|Feb|Mar|Apr|Jun|Jul|Aug|Sep|Oct|Nov|Dec)\s+\d{4})\b/i', $title, $m)) {
        $edition_ts = strtotime($m[1]);
        if ($edition_ts !== false) {
            $wp_date_str = get_the_date('Y-m-d', $post_obj);
            $edition_date_str = date('Y-m-d', $edition_ts);
            if ($edition_date_str !== $wp_date_str) {
                // If format includes time or ISO-8601 ('c'), preserve post's publish time component
                if (strpos($format, 'c') !== false || strpos($format, 'H') !== false || strpos($format, 'h') !== false) {
                    $raw_post_date = isset($post_obj->post_date) ? (string)$post_obj->post_date : '';
                    $time_part = '08:00:00';
                    if ($raw_post_date && preg_match('/\b(\d{2}:\d{2}:\d{2})\b/', $raw_post_date, $tm)) {
                        $time_part = $tm[1];
                    }
                    $edition_ts = strtotime($edition_date_str . ' ' . $time_part) ?: $edition_ts;
                }
                return function_exists('date_i18n') ? date_i18n($format, $edition_ts) : date($format, $edition_ts);
            }
        }
    }
    return get_the_date($format, $post_obj);
}

/**
 * Return ISO-8601 display date for structured data (datePublished).
 * Matches the displayed edition date if present in title.
 *
 * @param WP_Post|int|null $post
 * @return string
 */
function thc_get_post_display_iso($post = null) {
    return thc_get_post_display_date($post, 'c');
}

/**
 * T5 Guard: Check if a post is a retired government job notification post.
 */
function thehinduclub_is_job_post($post_id) {
    $p = get_post($post_id);
    if (!$p) return false;
    $slug = $p->post_name;
    if (preg_match('/^(latest-government-job|government-job|sarkari-naukri|job-notification|active-vacancies)/i', $slug) ||
        strpos($slug, 'job-notification') !== false) {
        return true;
    }
    $title = strtolower($p->post_title);
    if (strpos($title, 'government job notification') !== false || strpos($title, 'sarkari naukri') !== false || strpos($title, 'active vacancies') !== false) {
        return true;
    }
    $job_cats = array('government-job', 'government-job-notifications', 'government-jobs', 'latest-jobs', 'sarkari-naukri', 'result');
    if (has_category($job_cats, $p)) {
        return true;
    }
    return false;
}

/**
 * T5 Guard: Exclude job categories and post types from main queries, home, listings, and search.
 */
function thehinduclub_exclude_jobs_from_queries($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    $job_cats = array('government-job', 'government-job-notifications', 'government-jobs', 'latest-jobs', 'sarkari-naukri', 'result');
    $cat_ids = array();
    foreach ($job_cats as $slug) {
        $cat = function_exists('get_category_by_slug') ? get_category_by_slug($slug) : null;
        if ($cat && isset($cat->term_id)) {
            $cat_ids[] = $cat->term_id;
        }
    }
    if (!empty($cat_ids)) {
        $existing = (array) $query->get('category__not_in');
        $query->set('category__not_in', array_unique(array_merge($existing, $cat_ids)));
    }
}
add_action('pre_get_posts', 'thehinduclub_exclude_jobs_from_queries');

/**
 * T7: Remove users sitemap provider to prevent author username exposure.
 */
add_filter('wp_sitemaps_add_provider', function($provider, $name) {
    if ($name === 'users') {
        return false;
    }
    return $provider;
}, 10, 2);

/**
 * T7: Exclude pages whose canonical URL is under /tools/.
 */
function thehinduclub_sitemaps_exclude_legacy_tool_pages($args, $post_type) {
    if ($post_type === 'page') {
        $legacy_tool_slugs = array('photo-resizer', 'typing-test', 'typing-tests', 'descriptive-typing', 'age-calculator', 'rank-calculator', 'computer-proficiency', 'cpt-simulator', 'mock-analyzer', 'exam-pc-tester', 'dictation-practice');
        global $wpdb;
        if (!empty($wpdb)) {
            $slug_placeholders = implode("','", array_map('esc_sql', $legacy_tool_slugs));
            $page_ids = $wpdb->get_col("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name IN ('$slug_placeholders')");
            if (!empty($page_ids)) {
                $args['post__not_in'] = array_merge((array)($args['post__not_in'] ?? array()), array_map('intval', $page_ids));
            }
        }
    }
    return $args;
}
add_filter('wp_sitemaps_pages_query_args', 'thehinduclub_sitemaps_exclude_legacy_tool_pages', 10, 2);

/**
 * Entry 17: Add anchor IDs to THC post section headings for TOC jump-links.
 */
function thehinduclub_add_thc_sec_heading_ids($content) {
    if (strpos($content, 'thc-sec') === false && strpos($content, 'thc-tldr') === false) {
        return $content;
    }

    return preg_replace_callback(
        '#(<(?:section|div)[^>]*class="[^"]*(?:thc-sec|thc-tldr)[^"]*"[^>]*>[\s\S]*?<h2)([^>]*>)(.*?)(</h2>)#i',
        function ($matches) {
            $prefix = $matches[1];
            $attrs = $matches[2];
            $title = $matches[3];
            $suffix = $matches[4];

            if (stripos($attrs, 'id=') !== false || stripos($prefix, 'id=') !== false) {
                return $matches[0];
            }

            $clean_title = trim(strip_tags($title));
            $clean_id = sanitize_title($clean_title);
            if (empty($clean_id)) {
                $clean_id = 'section-' . substr(md5($clean_title), 0, 6);
            }
            return $prefix . ' id="' . esc_attr($clean_id) . '"' . $attrs . $title . $suffix;
        },
        $content
    );
}
add_filter('the_content', 'thehinduclub_add_thc_sec_heading_ids');


/**
 * A4: One-time copy of theme mods and customizer settings from old slug (thehinduclub)
 * to new slug (thehinduclub-v25) when theme is switched/activated.
 */
function thehinduclub_v25_migrate_theme_mods() {
    $new_slug = get_stylesheet();
    $old_slug = 'thehinduclub';
    if ($new_slug !== $old_slug) {
        $new_mods = get_option('theme_mods_' . $new_slug);
        $old_mods = get_option('theme_mods_' . $old_slug);
        if (empty($new_mods) && !empty($old_mods)) {
            update_option('theme_mods_' . $new_slug, $old_mods);
        }
    }
}
add_action('after_switch_theme', 'thehinduclub_v25_migrate_theme_mods');
