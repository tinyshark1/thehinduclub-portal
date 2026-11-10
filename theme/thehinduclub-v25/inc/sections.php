<?php
/**
 * Canonical Section Mappings and Routing Architecture (#B1, #B2, #B3)
 *
 * Maps THC post content types and categories to canonical menu sections:
 * - /editorial-analysis/
 * - /current-affairs/
 * - /quiz/
 * - /upsc-exams/
 * - /glossary/
 * - /other-exams/
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Valid canonical menu section slugs.
 *
 * @return array
 */
function thehinduclub_get_valid_sections() {
    return array(
        'editorial-analysis',
        'current-affairs',
        'quiz',
        'upsc-exams',
        'glossary',
        'other-exams',
    );
}

/**
 * Primary canonical mapping from thc_type to section slug.
 *
 * @return array
 */
function thehinduclub_get_type_section_map() {
    return array(
        'what_to_read'    => 'editorial-analysis',
        'reading_plan'    => 'editorial-analysis',
        'editorial_1'     => 'editorial-analysis',
        'editorial_2'     => 'editorial-analysis',
        'editorial_3'     => 'editorial-analysis',
        'hindi_editorial' => 'editorial-analysis',
        'current_affairs' => 'current-affairs',
        'pib_1'           => 'current-affairs',
        'pib_2'           => 'current-affairs',
        'explained'       => 'current-affairs',
        'evening_recap'   => 'current-affairs',
        'quiz'            => 'quiz',
        'concept'         => 'upsc-exams',
        'mains_answer'    => 'upsc-exams',
        'state_psc'       => 'other-exams',
        'glossary'        => 'glossary',
    );
}

/**
 * Secondary mapping from category slug/name to canonical section slug.
 *
 * @return array
 */
function thehinduclub_get_category_section_map() {
    return array(
        // Editorial Analysis
        'editorial-analysis'     => 'editorial-analysis',
        'editorials'             => 'editorial-analysis',
        'editorial'              => 'editorial-analysis',
        'editorial-reading-plan' => 'editorial-analysis',
        'editorial-summary'      => 'editorial-analysis',
        'what-to-read'           => 'editorial-analysis',

        // Current Affairs
        'current-affairs'        => 'current-affairs',
        'daily-current-affairs'  => 'current-affairs',
        'pib-fact-sheet'         => 'current-affairs',
        'pib'                    => 'current-affairs',
        'explained-decoded'      => 'current-affairs',
        'explained'              => 'current-affairs',
        'evening-recap'          => 'current-affairs',
        'recap'                  => 'current-affairs',

        // Quiz
        'quiz'                   => 'quiz',
        'daily-quiz'             => 'quiz',
        'mcqs'                   => 'quiz',
        'prelims-quiz'           => 'quiz',

        // UPSC Exams
        'upsc-exams'             => 'upsc-exams',
        'upsc'                   => 'upsc-exams',
        'general-studies'        => 'upsc-exams',
        'gs-paper-1'             => 'upsc-exams',
        'gs-paper-2'             => 'upsc-exams',
        'gs-paper-3'             => 'upsc-exams',
        'gs-paper-4'             => 'upsc-exams',
        'concept-of-the-day'     => 'upsc-exams',
        'concept'                => 'upsc-exams',
        'mains-answer'           => 'upsc-exams',
        'mains-answer-writing'   => 'upsc-exams',

        // Other Exams
        'other-exams'            => 'other-exams',
        'state-psc'              => 'other-exams',
        'bpsc'                   => 'other-exams',
        'uppsc'                  => 'other-exams',
        'banking'                => 'other-exams',
        'ssc'                    => 'other-exams',
        'rrb'                    => 'other-exams',

        // Glossary
        'glossary'               => 'glossary',
        'key-terms'              => 'glossary',
        'vocabulary'             => 'glossary',
    );
}

/**
 * Determine canonical section slug for a given post.
 *
 * @param WP_Post|int|object $post
 * @return string Canonical section slug (e.g. 'editorial-analysis')
 */
function thehinduclub_get_post_section($post) {
    if (is_numeric($post)) {
        $post = get_post($post);
    }
    if (!$post || !isset($post->ID)) {
        return 'editorial-analysis';
    }

    // 1. Check thc_type meta
    $thc_type = get_post_meta($post->ID, 'thc_type', true);
    $type_map = thehinduclub_get_type_section_map();
    if (!empty($thc_type) && isset($type_map[$thc_type])) {
        return $type_map[$thc_type];
    }

    // 2. Check post categories
    if (function_exists('get_the_category')) {
        $categories = get_the_category($post->ID);
        $cat_map = thehinduclub_get_category_section_map();
        if (!empty($categories) && is_array($categories)) {
            foreach ($categories as $cat) {
                if (isset($cat->slug)) {
                    $slug = sanitize_title($cat->slug);
                    if (isset($cat_map[$slug])) {
                        return $cat_map[$slug];
                    }
                }
                if (isset($cat->name)) {
                    $name_slug = sanitize_title($cat->name);
                    if (isset($cat_map[$name_slug])) {
                        return $cat_map[$name_slug];
                    }
                }
            }
        }
    }

    // 3. Fallback based on post title matching
    $title = isset($post->post_title) ? $post->post_title : '';
    $title_lower = strtolower($title);
    if (strpos($title_lower, 'editorial') !== false || strpos($title_lower, 'what to read') !== false) {
        return 'editorial-analysis';
    }
    if (strpos($title_lower, 'current affairs') !== false || strpos($title_lower, 'pib') !== false || strpos($title_lower, 'explained') !== false) {
        return 'current-affairs';
    }
    if (strpos($title_lower, 'quiz') !== false || strpos($title_lower, 'mcq') !== false) {
        return 'quiz';
    }
    if (strpos($title_lower, 'mains') !== false || strpos($title_lower, 'concept') !== false) {
        return 'upsc-exams';
    }
    if (strpos($title_lower, 'state psc') !== false || strpos($title_lower, 'uppsc') !== false || strpos($title_lower, 'bpsc') !== false) {
        return 'other-exams';
    }
    if (strpos($title_lower, 'glossary') !== false) {
        return 'glossary';
    }

    return 'editorial-analysis';
}

/**
 * Filter post_link to return /<section>/<slug>/ for standard posts (B2).
 *
 * @param string $permalink Existing permalink
 * @param WP_Post $post Post object
 * @param bool $leavename Whether to leave the post name as %postname%
 * @return string Filtered canonical permalink
 */
function thehinduclub_filter_post_link($permalink, $post, $leavename) {
    if (!$post || !isset($post->post_type) || $post->post_type !== 'post') {
        return $permalink;
    }

    // Keep default for drafts without slug or numeric query strings (?p=123)
    if (strpos($permalink, '?p=') !== false && empty($post->post_name)) {
        return $permalink;
    }

    $section = function_exists('apply_filters') ? apply_filters('thehinduclub_post_section', thehinduclub_get_post_section($post), $post) : thehinduclub_get_post_section($post);
    $slug = $leavename ? '%postname%' : (isset($post->post_name) ? $post->post_name : '');
    if (empty($slug)) {
        return $permalink;
    }

    $clean_section = trim((string)$section, '/');
    $clean_slug = ltrim((string)$slug, '/');
    $path = !empty($clean_section) ? $clean_section . '/' . $clean_slug : $clean_slug;
    $path = preg_replace('#/+#', '/', $path);

    $url = home_url(user_trailingslashit($path));
    // Collapse any repeated slashes after the scheme (e.g. https:// or http://)
    return preg_replace('#(?<!:)//+#', '/', $url);
}
if (function_exists('add_filter')) {
    add_filter('post_link', 'thehinduclub_filter_post_link', 10, 3);
}

/**
 * Register rewrite rules for canonical post URLs (B2).
 * Form: ^(editorial-analysis|current-affairs|quiz|upsc-exams|glossary|other-exams)/(?!page|feed|amp|embed)([^/]+)/?$
 * Target: index.php?name=$matches[2]
 */
function thehinduclub_add_section_rewrite_rules() {
    $sections = thehinduclub_get_valid_sections();
    $sections_regex = implode('|', $sections);

    add_rewrite_rule(
        '^(' . $sections_regex . ')/(?!page|feed|amp|embed)([^/]+)/?$',
        'index.php?name=$matches[2]',
        'top'
    );
}
if (function_exists('add_action')) {
    add_action('init', 'thehinduclub_add_section_rewrite_rules');
}

/**
 * Canonical 301 single-hop redirect handler (B3).
 *
 * Handles:
 * 1. Old /<slug>/ -> /<section>/<slug>/
 * 2. Old /<slug>.html -> /<section>/<slug>/
 * 3. Never breaks hubs (/editorial-analysis/), pagination (/page/2/), tools (/tools/...), or pages.
 */
function thehinduclub_section_canonical_redirect() {
    if (is_admin() || (defined('DOING_CRON') && DOING_CRON) || (defined('REST_REQUEST') && REST_REQUEST) || is_feed()) {
        return;
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $path = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
    if (empty($path)) {
        return;
    }

    $is_html = false;
    if (substr($path, -5) === '.html') {
        $path = substr($path, 0, -5);
        $is_html = true;
    }

    $segments = explode('/', $path);
    $valid_sections = thehinduclub_get_valid_sections();

    // Reserved paths that must never be redirected as post slugs
    $reserved_roots = array_merge($valid_sections, array(
        'tools', 'exam', 'community', 'downloads', 'steno', 'contact', 'about', 'privacy', 'terms',
        'wp-admin', 'wp-login.php', 'wp-json', 'wp-content', 'wp-includes',
        'feed', 'sitemap', 'robots.txt'
    ));

    // Case 1: Bare single segment: /<slug>/ or /<slug>.html
    if (count($segments) === 1) {
        $slug = $segments[0];
        if (in_array($slug, $reserved_roots, true)) {
            return;
        }

        $posts = get_posts(array(
            'name'           => $slug,
            'post_type'      => 'post',
            'post_status'    => array('publish', 'draft', 'future'),
            'posts_per_page' => 1,
            'no_found_rows'  => true,
        ));

        if (!empty($posts)) {
            $canonical_url = get_permalink($posts[0]);
            wp_redirect($canonical_url, 301);
            exit;
        }
    }

    // Case 2: Section URL with .html: /<section>/<slug>.html
    if ($is_html && count($segments) === 2 && in_array($segments[0], $valid_sections, true)) {
        $slug = $segments[1];
        $posts = get_posts(array(
            'name'           => $slug,
            'post_type'      => 'post',
            'post_status'    => array('publish', 'draft', 'future'),
            'posts_per_page' => 1,
            'no_found_rows'  => true,
        ));

        if (!empty($posts)) {
            $canonical_url = get_permalink($posts[0]);
            wp_redirect($canonical_url, 301);
            exit;
        }
    }

    // Case 3: If on single post, ensure URL has canonical section prefix
    if (is_single()) {
        $post = get_queried_object();
        if ($post && isset($post->post_type) && $post->post_type === 'post') {
            $canonical_url = get_permalink($post);
            $canonical_path = trim(parse_url($canonical_url, PHP_URL_PATH) ?? '', '/');
            if ($path !== $canonical_path && !empty($canonical_path)) {
                wp_redirect($canonical_url, 301);
                exit;
            }
        }
    }
}
if (function_exists('add_action')) {
    add_action('template_redirect', 'thehinduclub_section_canonical_redirect', 1);
}
