<?php
/**
 * Previous Year Question Papers (PYQ) Engine for The Hindu Club
 *
 * Handles data loading from data/pyq_papers.json, CPT registration,
 * URL rewrites (/previous-year-question-papers/), breadcrumbs, and JSON-LD.
 *
 * @package TheHinduClub
 * @version 2.5.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * D1: Register pyq_paper Custom Post Type for WordPress admin & schema discovery.
 */
function thehinduclub_register_pyq_cpt() {
    register_post_type('pyq_paper', array(
        'labels' => array(
            'name'               => _x('PYQ Papers', 'post type general name', 'thehinduclub-v25'),
            'singular_name'      => _x('PYQ Paper', 'post type singular name', 'thehinduclub-v25'),
            'menu_name'          => _x('PYQ Papers', 'admin menu', 'thehinduclub-v25'),
            'all_items'          => __('All PYQ Papers', 'thehinduclub-v25'),
            'add_new_item'       => __('Add New Paper', 'thehinduclub-v25'),
            'edit_item'          => __('Edit Paper', 'thehinduclub-v25'),
            'view_item'          => __('View Paper', 'thehinduclub-v25'),
            'search_items'       => __('Search Papers', 'thehinduclub-v25'),
            'not_found'          => __('No papers found', 'thehinduclub-v25'),
        ),
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'has_archive'        => false,
        'rewrite'            => false,
        'supports'           => array('title', 'editor', 'custom-fields'),
        'menu_icon'          => 'dashicons-media-document',
    ));
}
add_action('init', 'thehinduclub_register_pyq_cpt');

/**
 * Load all PYQ papers from version-controlled data/pyq_papers.json.
 */
function thehinduclub_get_pyq_papers($exam_slug = null, $family = null, $year = null) {
    static $papers = null;
    if ($papers === null) {
        $paths = array(
            dirname(__DIR__) . '/data/pyq_papers.json',
            dirname(__DIR__, 2) . '/data/pyq_papers.json',
            dirname(__DIR__, 3) . '/data/pyq_papers.json',
        );
        if (defined('ABSPATH')) {
            $paths[] = ABSPATH . 'data/pyq_papers.json';
        }
        $papers = array();
        foreach ($paths as $p) {
            if (file_exists($p)) {
                $raw = file_get_contents($p);
                $decoded = json_decode($raw, true);
                if (is_array($decoded) && !empty($decoded)) {
                    // E21-5: The hub shows a paper only if its r2_url is present in the JSON
                    $papers = array_values(array_filter($decoded, function($item) {
                        return !empty($item['r2_url']);
                    }));
                    break;
                }
            }
        }
    }

    if (!$exam_slug && !$family && !$year) {
        return $papers;
    }

    return array_filter($papers, function($p) use ($exam_slug, $family, $year) {
        if ($exam_slug && (!isset($p['exam_slug']) || $p['exam_slug'] !== $exam_slug)) {
            return false;
        }
        if ($family && (!isset($p['exam_family']) || strtolower($p['exam_family']) !== strtolower($family))) {
            return false;
        }
        if ($year && (!isset($p['year']) || intval($p['year']) !== intval($year))) {
            return false;
        }
        return true;
    });
}

/**
 * Group papers by exam family with counts.
 */
function thehinduclub_get_pyq_families() {
    $papers = thehinduclub_get_pyq_papers();
    $families = array();
    foreach ($papers as $p) {
        $fam = $p['exam_family'] ?? 'Other';
        if (!isset($families[$fam])) {
            $families[$fam] = array(
                'family' => $fam,
                'count'  => 0,
                'exams'  => array(),
            );
        }
        $families[$fam]['count']++;
        $e_slug = $p['exam_slug'] ?? 'exam';
        $e_name = $p['exam_name'] ?? $e_slug;
        $families[$fam]['exams'][$e_slug] = $e_name;
    }
    ksort($families);
    return $families;
}

/**
 * D2: Add rewrite rules for PYQ hub and exam archives.
 */
function thehinduclub_pyq_rewrite_rules() {
    add_rewrite_tag('%thc_pyq_hub%', '([^&]+)');
    add_rewrite_tag('%thc_pyq_exam%', '([^&]+)');

    add_rewrite_rule('^previous-year-question-papers/([^/]+)/?$', 'index.php?thc_pyq_exam=$matches[1]', 'top');
    add_rewrite_rule('^previous-year-question-papers/?$', 'index.php?thc_pyq_hub=1', 'top');
}
add_action('init', 'thehinduclub_pyq_rewrite_rules');

/**
 * 301 Redirect for /pyq/ and /pyq-papers/ aliases.
 */
function thehinduclub_pyq_legacy_redirects() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH), '/');

    if ($path === 'pyq' || $path === 'pyq-papers' || $path === 'previous-year-papers') {
        wp_safe_redirect(home_url('/previous-year-question-papers/'), 301);
        exit;
    }
}
add_action('template_redirect', 'thehinduclub_pyq_legacy_redirects');

/**
 * Template loader for PYQ Hub and Exam Archive.
 */
function thehinduclub_pyq_template_include($template) {
    $hub = get_query_var('thc_pyq_hub');
    $exam = get_query_var('thc_pyq_exam');

    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $path = trim(parse_url($uri, PHP_URL_PATH), '/');

    if ($hub || $exam || strpos($path, 'previous-year-question-papers') === 0) {
        $custom_tpl = dirname(__DIR__) . '/page-previous-year-papers.php';
        if (file_exists($custom_tpl)) {
            return $custom_tpl;
        }
    }
    return $template;
}
add_filter('template_include', 'thehinduclub_pyq_template_include');

/**
 * D5: JSON-LD Schema Generator for BreadcrumbList and ItemList.
 */
function thehinduclub_render_pyq_schema($exam_slug = null) {
    $papers = thehinduclub_get_pyq_papers($exam_slug);
    $is_exam = !empty($exam_slug);

    $base_url = home_url('/previous-year-question-papers/');
    $current_url = $is_exam ? home_url('/previous-year-question-papers/' . sanitize_title($exam_slug) . '/') : $base_url;

    // 1. BreadcrumbList
    $breadcrumb_items = array(
        array(
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => 'Home',
            'item'     => home_url('/'),
        ),
        array(
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => 'Previous Year Question Papers',
            'item'     => $base_url,
        ),
    );

    if ($is_exam && !empty($papers)) {
        $first = reset($papers);
        $breadcrumb_items[] = array(
            '@type'    => 'ListItem',
            'position' => 3,
            'name'     => $first['exam_name'] ?? ucfirst($exam_slug),
            'item'     => $current_url,
        );
    }

    $breadcrumb_schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $breadcrumb_items,
    );

    // 2. ItemList
    $list_elements = array();
    $pos = 1;
    foreach ($papers as $p) {
        $list_elements[] = array(
            '@type'    => 'ListItem',
            'position' => $pos++,
            'name'     => $p['title'],
            'url'      => $p['pdf_url'],
            'description' => sprintf('%s (%d) Official Question Paper PDF Download. Size: %s, Pages: %d.', $p['exam_name'], $p['year'], $p['file_size'], $p['page_count']),
        );
        if ($pos > 30) break; // Schema top items bound
    }

    $itemlist_schema = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'ItemList',
        'name'            => ($is_exam && !empty($papers)) ? (reset($papers)['exam_name'] . ' Previous Year Question Papers') : ($is_exam ? ucfirst($exam_slug) . ' Previous Year Question Papers' : 'All India Previous Year Question Papers Repository'),
        'description'     => 'Official commission question paper PDFs across UPSC, Defence, Teaching, SSC, Banking and State PSCs with zero login walls and direct Cloudflare R2 downloads.',
        'url'             => $current_url,
        'numberOfItems'   => count($papers),
        'itemListElement' => $list_elements,
    );

    echo "\n<!-- The Hindu Club PYQ Structured Data Schema -->\n";
    echo '<script type="application/ld+json">' . json_encode($breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
    echo '<script type="application/ld+json">' . json_encode($itemlist_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}
