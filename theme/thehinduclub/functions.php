<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 1.0.6
 */

if (!defined('ABSPATH')) {
    exit;
}

function thehinduclub_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');

    register_nav_menus(array(
        'primary' => __('Primary Navigation Bar', 'thehinduclub'),
        'tools'   => __('Tools Quick Strip', 'thehinduclub'),
    ));
}
add_action('after_setup_theme', 'thehinduclub_theme_setup');

function thehinduclub_enqueue_assets() {
    // Main stylesheet (pre-compiled pure CSS)
    wp_enqueue_style(
        'thehinduclub-style',
        get_stylesheet_uri(),
        array(),
        '1.0.6'
    );
}
add_action('wp_enqueue_scripts', 'thehinduclub_enqueue_assets');

// Custom post type for jobs
function thehinduclub_register_cpts() {
    register_post_type('job_vacancy', array(
        'labels' => array(
            'name'          => __('Vacancies', 'thehinduclub'),
            'singular_name' => __('Job Vacancy', 'thehinduclub'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'vacancies'),
        'supports'     => array('title', 'editor', 'thumbnail', 'custom-fields'),
        'menu_icon'    => 'dashicons-id-alt',
        'show_in_rest' => true,
    ));
}
add_action('init', 'thehinduclub_register_cpts');

/**
 * SEO & Redirection Engine
 * Eliminates 404s for legacy /tools/*.html paths and old Blogger URLs, preserving Google search equity.
 */
function thehinduclub_seo_redirects() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    
    // Tools aliases & 301 preservation
    if (strpos($uri, '/tools/photo-resizer.html') !== false || strpos($uri, '/photo-resizer.html') !== false) {
        wp_redirect(home_url('/photo-resizer/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/typing-test.html') !== false || strpos($uri, '/typing-test.html') !== false) {
        wp_redirect(home_url('/typing-test/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/age-calculator.html') !== false || strpos($uri, '/age-calculator.html') !== false) {
        wp_redirect(home_url('/age-calculator/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/index.html') !== false || strpos($uri, '/tools.html') !== false) {
        wp_redirect(home_url('/tools/'), 301);
        exit;
    }

    // Legacy Blogger URL pattern: /YYYY/MM/post-title.html
    if (preg_match('#^/\d{4}/\d{2}/([^/]+)\.html$#i', $uri, $matches)) {
        $slug = sanitize_title($matches[1]);
        $target_post = get_page_by_path($slug, OBJECT, 'post');
        if ($target_post) {
            wp_redirect(get_permalink($target_post->ID), 301);
            exit;
        }
    }
}
add_action('template_redirect', 'thehinduclub_seo_redirects');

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
    return $custom;
}
/**
 * Official Branded PDF Download Proxy
 * Ensures every notification PDF downloaded carries the domain name '[thehindu.club]'
 */
function thehinduclub_handle_branded_pdf_downloads() {
    if (isset($_GET['thc_download']) && !empty($_GET['file']) && !empty($_GET['name'])) {
        $file_url = esc_url_raw($_GET['file']);
        $raw_name = sanitize_file_name($_GET['name']);
        
        if (strpos($raw_name, '[thehindu.club]') === false) {
            $raw_name = preg_replace('/\.pdf$/i', '', $raw_name) . '-[thehindu.club].pdf';
        }
        
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $raw_name . '"');
        header('Pragma: public');
        header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
        
        $response = wp_remote_get($file_url, array('timeout' => 15, 'sslverify' => false));
        if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
            echo wp_remote_retrieve_body($response);
            exit;
        } else {
            wp_redirect($file_url);
            exit;
        }
    }
}
add_action('template_redirect', 'thehinduclub_handle_branded_pdf_downloads');
