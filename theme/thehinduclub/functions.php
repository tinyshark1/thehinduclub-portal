<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 1.0.9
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
        '1.0.9'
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
        wp_redirect(home_url('/descriptive-typing/'), 301);
        exit;
    }
    if (strpos($uri, '/exam-typing/') !== false || strpos($uri, '/typing/') !== false || strpos($uri, '/descriptive-evaluator/') !== false || strpos($uri, '/ai-evaluator/') !== false) {
        wp_redirect(home_url('/descriptive-typing/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/rank-calculator.html') !== false || strpos($uri, '/rank-calculator.html') !== false || strpos($uri, '/score-calculator/') !== false || strpos($uri, '/score-calculator.html') !== false) {
        wp_redirect(home_url('/rank-calculator/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/computer-proficiency.html') !== false || strpos($uri, '/computer-proficiency.html') !== false || strpos($uri, '/cpt-test/') !== false || strpos($uri, '/cpt/') !== false || strpos($uri, '/cpt.html') !== false) {
        wp_redirect(home_url('/computer-proficiency/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/mock-analyzer.html') !== false || strpos($uri, '/mock-analyzer.html') !== false || strpos($uri, '/mock-test-analyzer/') !== false) {
        wp_redirect(home_url('/mock-analyzer/'), 301);
        exit;
    }
    if (strpos($uri, '/tools/exam-pc-tester.html') !== false || strpos($uri, '/exam-pc-tester.html') !== false || strpos($uri, '/pc-tester/') !== false) {
        wp_redirect(home_url('/exam-pc-tester/'), 301);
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
add_filter('robots_txt', 'thehinduclub_robots_txt', 10, 2);

/**
 * Zero-404 Virtual Page Router
 * Automatically maps standard portal tool, exam and community URLs to theme template files.
 * Eliminates the need to manually create pages in WordPress admin on fresh installations.
 */
function thehinduclub_virtual_page_router($template) {
    global $wp_query;

    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
    
    // Normalize path if WordPress is installed in a subdirectory
    $site_path = trim(parse_url(home_url(), PHP_URL_PATH) ?? '', '/');
    if ($site_path && strpos($path, $site_path) === 0) {
        $path = trim(substr($path, strlen($site_path)), '/');
    }

    $routes = array(
        'descriptive-typing'    => 'page-typing-tests.php',
        'typing-test'           => 'page-typing-tests.php',
        'typing-tests'          => 'page-typing-tests.php',
        'photo-resizer'         => 'page-photo-resizer.php',
        'rank-calculator'       => 'page-rank-calculator.php',
        'computer-proficiency'  => 'page-computer-proficiency.php',
        'mock-analyzer'         => 'page-mock-analyzer.php',
        'exam-pc-tester'        => 'page-exam-pc-tester.php',
        'age-calculator'        => 'page-age-calculator.php',
        'tools'                 => 'page-tools.php',
        'upsc-exams'            => 'page-upsc-exams.php',
        'ssc-exams'             => 'page-ssc-exams.php',
        'banking-exams'         => 'page-banking-exams.php',
        'other-exams'           => 'page-other-exams.php',
        'community'             => 'page-community.php',
    );

    if (isset($routes[$path])) {
        $theme_file = get_template_directory() . '/' . $routes[$path];
        if (file_exists($theme_file)) {
            status_header(200);
            if ($wp_query) {
                $wp_query->is_404 = false;
                $wp_query->is_page = true;
                $wp_query->is_singular = true;
            }
            return $theme_file;
        }
    }

    return $template;
}
add_filter('template_include', 'thehinduclub_virtual_page_router', 99);

/**
 * Theme-bundled PDF downloads (Monthly Digest & Project Masterplan).
 * Only files shipped inside the theme are served; no request parameter can make the
 * server fetch a remote URL.
 */
function thehinduclub_handle_branded_pdf_downloads() {
    $uri = $_SERVER['REQUEST_URI'] ?? '';

    // Direct bundled theme PDFs interception (Monthly Digest & Project Masterplan)
    if (strpos($uri, 'TheHinduClub_Monthly_Digest_September_2026.pdf') !== false) {
        $pdf_file = get_template_directory() . '/assets/pdf/TheHinduClub_Monthly_Digest_September_2026.pdf';
        if (file_exists($pdf_file)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="TheHinduClub_Monthly_Digest_September_2026-[thehindu.club].pdf"');
            header('Content-Length: ' . filesize($pdf_file));
            header('Pragma: public');
            header('Cache-Control: public, max-age=86400');
            readfile($pdf_file);
            exit;
        }
    }

    if (strpos($uri, 'TheHinduClub_Project_Masterplan.pdf') !== false) {
        $pdf_file = get_template_directory() . '/assets/pdf/TheHinduClub_Project_Masterplan.pdf';
        if (file_exists($pdf_file)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="TheHinduClub_Project_Masterplan-[thehindu.club].pdf"');
            header('Content-Length: ' . filesize($pdf_file));
            header('Pragma: public');
            header('Cache-Control: public, max-age=86400');
            readfile($pdf_file);
            exit;
        }
    }
}
add_action('template_redirect', 'thehinduclub_handle_branded_pdf_downloads');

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
    if (!current_user_can('edit_others_posts')) {
        return;
    }
    if (isset($_POST['thc_official_reply'])) {
        update_post_meta($post_id, '_thc_official_reply', wp_kses_post($_POST['thc_official_reply']));
    }
}

/**
 * Migration from wp_options to CPT thc_community_post
 * Runs in batches of 50 only while thc_community_migrated !== '1'
 */
add_action('admin_init', 'thehinduclub_maybe_migrate_community_posts');
function thehinduclub_maybe_migrate_community_posts() {
    if (get_option('thc_community_migrated') === '1') {
        return;
    }

    $legacy_posts = get_option('thehinduclub_community_posts', null);
    if ($legacy_posts === null) {
        $legacy_posts = thehinduclub_get_initial_community_posts();
        update_option('thehinduclub_community_posts', $legacy_posts, false);
    }
    if (!is_array($legacy_posts) || empty($legacy_posts)) {
        update_option('thc_community_migrated', '1', false);
        return;
    }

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

        $post_status = ($post_data['status'] ?? 'approved') === 'approved' ? 'publish' : 'pending';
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
            update_post_meta($inserted_id, '_thc_legacy_id', $legacy_id);
            update_post_meta($inserted_id, '_thc_author_name', sanitize_text_field($post_data['author_name'] ?? 'Candidate'));
            update_post_meta($inserted_id, '_thc_author_avatar', sanitize_text_field($post_data['author_avatar'] ?? 'avatar_1'));
            update_post_meta($inserted_id, '_thc_target_exam', sanitize_text_field($post_data['target_exam'] ?? 'General Competitive Exams'));
            update_post_meta($inserted_id, '_thc_category', sanitize_text_field($post_data['category'] ?? 'study_request'));
            update_post_meta($inserted_id, '_thc_upvotes', (int) ($post_data['upvotes'] ?? 1));
            update_post_meta($inserted_id, '_thc_official_reply', wp_kses_post($post_data['official_reply'] ?? ''));

            $migrated++;
            $processed++;
        }
    }

    update_option('thc_community_migrated_count', $migrated, false);

    if ($migrated >= count($legacy_posts)) {
        update_option('thc_community_migrated', '1', false);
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
 * Initial Seeding for Aspirant Community & Request Board
 */
function thehinduclub_get_initial_community_posts() {
    return array(
        array(
            'id'            => 'post_1',
            'author_name'   => 'Aditya Sharma',
            'author_avatar' => 'avatar_1',
            'target_exam'   => 'UPSC Civil Services 2026',
            'category'      => 'pdf_request',
            'title'         => 'Request: 2026 Union Budget & Economic Survey Gist with GS-III Prelims Infographics',
            'content'       => 'Could the team prepare an authoritative chapter-by-chapter gist of the Economic Survey with specific focus on Capital Expenditure, Fiscal Deficit trends, and Green Hydrogen Mission? Having direct quotes from The Hindu editorial commentaries would make it an ideal quick-revision desk reference.',
            'created_at'    => '2026-10-17 14:30:00',
            'upvotes'       => 142,
            'status'        => 'approved',
            'official_reply'=> 'Added to high-priority editorial queue! Digest will be compiled and released in the PDF Vault by end of month.'
        ),
        array(
            'id'            => 'post_2',
            'author_name'   => 'Pooja Verma',
            'author_avatar' => 'avatar_2',
            'target_exam'   => 'UPSC CSE & State PCS',
            'category'      => 'editorial_debate',
            'title'         => 'GS-II Analysis: Delimitation Commission & Fiscal Federalism concerns',
            'content'       => 'In today’s Hindu lead editorial regarding Delimitation after the upcoming census, the author notes the asymmetry in Southern vs Northern legislative representation. How can we frame this balanced answer in GS-II without taking a partisan political stance? Looking for constitutional precedents (Articles 81 & 82).',
            'created_at'    => '2026-10-18 08:15:00',
            'upvotes'       => 89,
            'status'        => 'approved',
            'official_reply'=> 'Focus your Mains answer on the 84th Constitutional Amendment Act (freeze till 2026) and 15th Finance Commission horizontal devolution criteria (balancing population control incentives with demographic equity).'
        ),
        array(
            'id'            => 'post_3',
            'author_name'   => 'Vikramjeet Singh',
            'author_avatar' => 'avatar_8',
            'target_exam'   => 'SSC CGL Tier-II DEST',
            'category'      => 'typing_help',
            'title'         => 'SSC CGL Tier-II DEST: Is 5% error margin safe on the 2000 keystroke simulator?',
            'content'       => 'I just attempted Test #3 (TCS iON Pattern) on The Hindu Club typing simulator. Scored 36 WPM with 3.2% error rate. Are backspace and arrow keys strictly permitted in the actual exam hall? The UI here matches TCS iON exactly!',
            'created_at'    => '2026-10-18 09:20:00',
            'upvotes'       => 76,
            'status'        => 'approved',
            'official_reply'=> 'Yes! In official SSC CGL DEST, full editing with Backspace and arrow keys is 100% permitted within the active 15-minute window. Keep your error rate below 5% for UR and you will comfortably qualify.'
        ),
        array(
            'id'            => 'post_4',
            'author_name'   => 'Dr. Ananya Roy',
            'author_avatar' => 'avatar_3',
            'target_exam'   => 'UPSC CSE 2026',
            'category'      => 'pdf_request',
            'title'         => 'Request: Environmental Conventions, Ramsar Sites & National Parks Map Book',
            'content'       => 'Please release a high-resolution PDF map booklet correlating all newly declared Ramsar Wetlands and Tiger Reserves with rivers and protected species for Prelims 2026.',
            'created_at'    => '2026-10-18 09:45:00',
            'upvotes'       => 115,
            'status'        => 'approved',
            'official_reply'=> 'Team is drafting the high-res cartography sheet. It will be available for download in the Member Vault next week.'
        )
    );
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
    $email = sanitize_email($request->get_header('X-THC-Email') ?: ($request->get_param('email') ?? ''));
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
    set_transient('thc_exam_' . md5($email), $exam, 10 * MINUTE_IN_SECONDS);

    // Branded HTML Email Template
    $subject = 'Your The Hindu Club Access Code: ' . $otp;
    $message = '
    <div style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; max-width: 580px; margin: 0 auto; padding: 32px 24px; border: 1px solid #e2e8f0; border-radius: 16px; background-color: #ffffff;">
        <div style="text-align: center; margin-bottom: 24px;">
            <h1 style="color: #0A192F; font-size: 26px; font-weight: 800; margin: 0; letter-spacing: -0.5px;">The Hindu Club</h1>
            <p style="color: #046A38; font-size: 13px; font-weight: 700; margin: 6px 0 0 0; text-transform: uppercase; letter-spacing: 0.5px;">From Newspaper to Officer • Free Aspirant Membership</p>
        </div>
        <div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 24px;">
            <p style="color: #475569; font-size: 14px; font-weight: 600; margin: 0 0 12px 0;">Your 6-Digit Verification Code:</p>
            <div style="font-family: \'Courier New\', Courier, monospace; font-size: 38px; font-weight: 900; letter-spacing: 8px; color: #046A38; margin: 12px 0;">' . esc_html($otp) . '</div>
            <p style="color: #94a3b8; font-size: 12px; margin: 8px 0 0 0;">Valid for the next 10 minutes. Zero spam policy.</p>
        </div>
        <p style="color: #334155; font-size: 14px; line-height: 1.6; margin: 0 0 16px 0;">
            Use this code on <a href="' . esc_url(home_url('/')) . '" style="color: #046A38; font-weight: 700; text-decoration: none;">TheHindu.Club</a> to unlock your lifetime unrestricted access to:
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

    // The code never goes back in the response. For local testing without SMTP,
    // enable WP_DEBUG_LOG and read it from wp-content/debug.log.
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
            // Too many wrong guesses: burn the code so brute force is pointless
            delete_transient($cache_key);
        } else {
            set_transient($cache_key, $saved, 10 * MINUTE_IN_SECONDS);
        }
        return $invalid;
    }

    // Clean up transient
    delete_transient($cache_key);
    $exam = get_transient('thc_exam_' . md5($email)) ?: 'UPSC & Competitive Exams';
    delete_transient('thc_exam_' . md5($email));

    // Record verified subscriber in WP database
    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers)) $subscribers = array();
    
    $existing = $subscribers[$email] ?? array();
    $has_profile = !empty($existing['name']);

    $subscribers[$email] = array_merge($existing, array(
        'email'       => $email,
        'verified_at' => $existing['verified_at'] ?? current_time('mysql'),
        'target_exam' => $existing['target_exam'] ?? $exam,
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
            'name'   => $existing['name'] ?? '',
            'phone'  => $existing['phone'] ?? '',
            'avatar' => $existing['avatar'] ?? 'avatar_1',
            'exam'   => $existing['target_exam'] ?? $exam,
        ),
        'message'     => 'Verification successful! Welcome to The Hindu Club.'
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
    // Ensure initial seeding/migration has run
    if (get_option('thc_community_migrated') !== '1') {
        thehinduclub_maybe_migrate_community_posts();
    }

    $posts = get_posts(array(
        'post_type'      => 'thc_community_post',
        'post_status'    => 'publish',
        'posts_per_page' => 100,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    $response = array();
    foreach ($posts as $p) {
        $response[] = array(
            'id'             => (string) $p->ID,
            'title'          => $p->post_title,
            'content'        => $p->post_content,
            'category'       => (string) (get_post_meta($p->ID, '_thc_category', true) ?: 'study_request'),
            'target_exam'    => (string) (get_post_meta($p->ID, '_thc_target_exam', true) ?: 'General Competitive Exams'),
            'author_name'    => (string) (get_post_meta($p->ID, '_thc_author_name', true) ?: 'Candidate'),
            'author_avatar'  => (string) (get_post_meta($p->ID, '_thc_author_avatar', true) ?: 'avatar_1'),
            'upvotes'        => (int) get_post_meta($p->ID, '_thc_upvotes', true),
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

    // Profanity / Inappropriate words check
    if (thehinduclub_contains_inappropriate_words($title) || thehinduclub_contains_inappropriate_words($content)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Your message contains language that violates our civil service decorum policy. Please use respectful and professional phrasing.'
        ), 422);
    }

    $author_name   = sanitize_text_field($subscriber['name'] ?: 'Candidate');
    $author_avatar = sanitize_text_field($subscriber['avatar'] ?: 'avatar_1');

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
    $upvotes = (int) get_post_meta($post_id, '_thc_upvotes', true) + 1;
    update_post_meta($post_id, '_thc_upvotes', $upvotes);

    return new WP_REST_Response(array(
        'success' => true,
        'upvotes' => $upvotes
    ), 200);
}

