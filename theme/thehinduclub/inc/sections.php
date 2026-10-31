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
 * @param WP_Post|int $post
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
    $categories = get_the_category($post->ID);
    $cat_map = thehinduclub_get_category_section_map();
    if (!empty($categories) && is_array($categories)) {
        foreach ($categories as $cat) {
            $slug = sanitize_title($cat->slug);
            if (isset($cat_map[$slug])) {
                return $cat_map[$slug];
            }
            $name_slug = sanitize_title($cat->name);
            if (isset($cat_map[$name_slug])) {
                return $cat_map[$name_slug];
            }
        }
    }

    // 3. Fallback based on post title matching
    $title_lower = strtolower($post->post_title);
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
