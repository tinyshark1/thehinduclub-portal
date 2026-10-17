<?php
/**
 * The Hindu Club Theme Functions
 *
 * @package TheHinduClub
 * @version 1.0.8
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
        '1.0.8'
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

/**
 * REST API Endpoints: Email Signup with 6-Digit OTP Verification
 * Unlocks exclusive PDFs, model answers, and 22 exam typing series.
 */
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

    register_rest_route('thehinduclub/v1', '/subscriber-status', array(
        'methods'             => 'GET',
        'callback'            => 'thehinduclub_api_subscriber_status',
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

    // Generate secure 6-digit numeric OTP
    $otp = (string) mt_rand(100000, 999999);
    $cache_key = 'thc_otp_' . md5($email);
    set_transient($cache_key, $otp, 10 * MINUTE_IN_SECONDS);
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

    return new WP_REST_Response(array(
        'success' => true,
        'message' => '6-digit verification code sent to ' . $email,
        'mail_sent' => (bool)$sent,
        'dev_otp' => $otp // Available for local development / testing without live SMTP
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
    $saved_otp = get_transient($cache_key);

    if (!$saved_otp || $saved_otp !== $otp) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid or expired OTP code. Please request a new code.'
        ), 400);
    }

    // OTP matched! Clean up transient
    delete_transient($cache_key);
    $exam = get_transient('thc_exam_' . md5($email)) ?: 'UPSC & Competitive Exams';
    delete_transient('thc_exam_' . md5($email));

    // Record verified subscriber in WP database
    $subscribers = get_option('thehinduclub_subscribers', array());
    if (!is_array($subscribers)) $subscribers = array();
    $subscribers[$email] = array(
        'email'       => $email,
        'verified_at' => current_time('mysql'),
        'target_exam' => $exam,
        'status'      => 'verified'
    );
    update_option('thehinduclub_subscribers', $subscribers);

    // Generate secure subscriber token
    $token = hash_hmac('sha256', $email . 'thehinduclub_vault', wp_salt());

    return new WP_REST_Response(array(
        'success'  => true,
        'verified' => true,
        'email'    => $email,
        'token'    => $token,
        'message'  => 'Verification successful! Welcome to The Hindu Club Member Vault.'
    ), 200);
}

function thehinduclub_api_subscriber_status($request) {
    $email = sanitize_email($request->get_param('email'));
    if (empty($email)) {
        return new WP_REST_Response(array('verified' => false), 200);
    }
    $subscribers = get_option('thehinduclub_subscribers', array());
    $is_verified = isset($subscribers[$email]) && $subscribers[$email]['status'] === 'verified';
    return new WP_REST_Response(array(
        'verified' => $is_verified,
        'email'    => $email
    ), 200);
}

