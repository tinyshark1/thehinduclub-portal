<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 1.0.1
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
    // Main stylesheet
    wp_enqueue_style(
        'thehinduclub-style',
        get_stylesheet_uri(),
        array(),
        '1.0.1'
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
