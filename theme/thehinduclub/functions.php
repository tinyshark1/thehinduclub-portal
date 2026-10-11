<?php
/**
 * The Hindu Club Theme Functions & Definitions
 *
 * @package TheHinduClub
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

function thehinduclub_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 630, true);

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    // Register Navigation Menus
    register_nav_menus(array(
        'primary' => __('Primary Category Navigation', 'thehinduclub'),
        'footer'  => __('Footer Directory Links', 'thehinduclub'),
    ));
}
add_action('after_setup_theme', 'thehinduclub_setup');

/**
 * Enqueue scripts and styles
 */
function thehinduclub_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'thehinduclub-fonts',
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,500&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap',
        array(),
        null
    );

    // Tailwind CSS
    wp_enqueue_script(
        'thehinduclub-tailwindcss',
        'https://cdn.tailwindcss.com',
        array(),
        '3.4.0',
        false
    );

    // Main Theme Stylesheet
    wp_enqueue_style('thehinduclub-style', get_stylesheet_uri(), array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'thehinduclub_scripts');

/**
 * Register Custom Post Type: Job Vacancy Radar
 */
function thehinduclub_register_cpts() {
    register_post_type('job_vacancy', array(
        'labels' => array(
            'name'          => __('Job Vacancies', 'thehinduclub'),
            'singular_name' => __('Job Vacancy', 'thehinduclub'),
            'add_new_item'  => __('Add New Job Vacancy', 'thehinduclub'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-id-alt',
        'supports'     => array('title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'thehinduclub_register_cpts');
