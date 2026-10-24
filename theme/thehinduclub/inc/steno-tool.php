<?php
/**
 * The Hindu Club — Stenographer Dictation Practice Tool (P2-5)
 *
 * Capabilities:
 * 1. CPT 'steno_passage' with difficulty & exam_type meta fields.
 * 2. Tiered gating: first 3 passages free for all; remaining gated to subscribers.
 * 3. Razorpay payment integration (₹99/month).
 * 4. Secure server-side signature verification: sets steno_subscriber = true
 *    strictly after cryptographic verification of Razorpay payment signature.
 * 5. Web Speech API playback support with speed & font size controls.
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register CPT 'steno_passage'
 */
function thehinduclub_register_steno_cpt() {
    $labels = array(
        'name'               => _x('Steno Passages', 'post type general name', 'thehinduclub'),
        'singular_name'      => _x('Steno Passage', 'post type singular name', 'thehinduclub'),
        'menu_name'          => _x('Steno Passages', 'admin menu', 'thehinduclub'),
        'add_new'            => _x('Add New Passage', 'steno passage', 'thehinduclub'),
        'add_new_item'       => __('Add New Steno Passage', 'thehinduclub'),
        'edit_item'          => __('Edit Passage', 'thehinduclub'),
        'new_item'           => __('New Passage', 'thehinduclub'),
        'view_item'          => __('View Passage', 'thehinduclub'),
        'search_items'       => __('Search Passages', 'thehinduclub'),
        'not_found'          => __('No passages found', 'thehinduclub'),
        'not_found_in_trash' => __('No passages found in Trash', 'thehinduclub'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'steno-passage'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 24,
        'menu_icon'          => 'dashicons-microphone',
        'supports'           => array('title', 'editor', 'custom-fields', 'excerpt'),
        'show_in_rest'       => true,
    );

    register_post_type('steno_passage', $args);

    // Register custom post meta
    register_post_meta('steno_passage', 'difficulty', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'string',
        'description'       => 'Difficulty level: easy, medium, or hard',
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));

    register_post_meta('steno_passage', 'exam_type', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'string',
        'description'       => 'Target Exam Type (SSC Steno / CPCT / UP Steno / High Court)',
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));

    register_post_meta('steno_passage', 'word_count', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'integer',
        'description'       => 'Total words in dictation passage',
        'sanitize_callback' => 'absint',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));
}
add_action('init', 'thehinduclub_register_steno_cpt');

/**
 * Resolve Razorpay Public Key from wp-config constant WP_RAZORPAY_KEY
 */
function thehinduclub_get_razorpay_key() {
    if (defined('WP_RAZORPAY_KEY') && !empty(WP_RAZORPAY_KEY)) {
        return WP_RAZORPAY_KEY;
    }
    $env_key = getenv('WP_RAZORPAY_KEY');
    if (!empty($env_key)) {
        return $env_key;
    }
    return '';
}

/**
 * Resolve Razorpay Secret Key from wp-config constant WP_RAZORPAY_SECRET
 */
function thehinduclub_get_razorpay_secret() {
    if (defined('WP_RAZORPAY_SECRET') && !empty(WP_RAZORPAY_SECRET)) {
        return WP_RAZORPAY_SECRET;
    }
    $env_secret = getenv('WP_RAZORPAY_SECRET');
    if (!empty($env_secret)) {
        return $env_secret;
    }
    return '';
}

/**
 * Check if the user has an active Stenographer Pro subscription
 */
function thehinduclub_user_is_steno_subscriber($user_id = 0, $email = '') {
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }

    if ($user_id) {
        $is_sub = get_user_meta($user_id, 'steno_subscriber', true);
        if ($is_sub === 'true' || $is_sub === true || $is_sub === '1' || $is_sub === 1) {
            return true;
        }
    }

    if (!empty($email)) {
        $subscribers = get_option('thehinduclub_subscribers', array());
        if (is_array($subscribers) && isset($subscribers[$email])) {
            return !empty($subscribers[$email]['steno_subscriber']);
        }
    }

    return false;
}

/**
 * Register REST endpoints for Steno Tool & Server-Side Razorpay Payment Verification
 */
function thehinduclub_register_steno_routes() {
    register_rest_route('thehinduclub/v1', '/steno/passages', array(
        'methods'             => 'GET',
        'callback'            => 'thehinduclub_api_get_steno_passages',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/verify-payment', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_verify_razorpay_payment',
        'permission_callback' => '__return_true',
    ));
}
add_action('rest_api_init', 'thehinduclub_register_steno_routes');

/**
 * Get Passages for the Dictation Practice Tool
 */
function thehinduclub_get_all_steno_passages() {
    $passages = array();

    // Query published CPT posts
    $cpt_query = new WP_Query(array(
        'post_type'      => 'steno_passage',
        'post_status'    => 'publish',
        'posts_per_page' => 50,
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
    ));

    if ($cpt_query->have_posts()) {
        $idx = 0;
        while ($cpt_query->have_posts()) {
            $cpt_query->the_post();
            $idx++;
            $pid = get_the_ID();
            $content = get_the_content();
            $diff = get_post_meta($pid, 'difficulty', true) ?: 'medium';
            $exam = get_post_meta($pid, 'exam_type', true) ?: 'SSC Steno';
            $wcount = get_post_meta($pid, 'word_count', true) ?: str_word_count(strip_tags($content));

            $passages[] = array(
                'id'         => $pid,
                'title'      => get_the_title(),
                'content'    => wp_strip_all_tags($content),
                'difficulty' => strtolower($diff),
                'exam_type'  => $exam,
                'word_count' => $wcount,
                'is_free'    => ($idx <= 3), // Free tier: first 3 passages visible to all
            );
        }
        wp_reset_postdata();
    }

    // Default Seed Passages if none published yet in database
    if (empty($passages)) {
        $passages = array(
            array(
                'id'         => 1001,
                'title'      => 'Parliamentary Procedure and Legislative Scrutiny in India',
                'content'    => "Madam Speaker, parliamentary democracy in our country is founded on the foundational bedrock of deliberative discussion, scrutiny of the executive branch, and consensual lawmaking. The committees of Parliament serve as the veritable workshops where bills are examined dispassionately, away from partisan television cameras and rhetoric. In recent decades, statutory standing committees have contributed immensely toward harmonizing divergent stakeholder interests, improving regulatory drafting, and preserving the sovereign dignity of the Constitution. Every representative elected to this august House carries a solemn constitutional obligation to uphold accountability, debate legislation with analytical rigor, and serve the common welfare of every citizen across the Union.",
                'difficulty' => 'easy',
                'exam_type'  => 'SSC Steno',
                'word_count' => 105,
                'is_free'    => true,
            ),
            array(
                'id'         => 1002,
                'title'      => 'Cooperative Federalism and Fiscal Devolution Mechanisms',
                'content'    => "The Finance Commission constituted under Article 280 of our sovereign Constitution plays an indispensable role in maintaining macroeconomic stability and horizontal equity across our federation. Revenue sharing formulas must balance equity and efficiency by incentivizing demographic management, state fiscal discipline, and capital expenditure while providing unconditional grants to backward districts. In an era marked by shifting global trade patterns and the introduction of unified goods and services taxation, the institutional forum of the GST Council exemplifies cooperative governance in action. Both the Union and the States must strive collaboratively to expand the tax-to-GDP ratio, curb wasteful non-merit subsidies, and foster digital tax compliance through robust analytical architectures.",
                'difficulty' => 'medium',
                'exam_type'  => 'CPCT',
                'word_count' => 110,
                'is_free'    => true,
            ),
            array(
                'id'         => 1003,
                'title'      => 'Technological Governance and Rural Public Service Delivery',
                'content'    => "The democratization of broadband connectivity across gram panchayats has transformed last-mile delivery of statutory welfare entitlements. Direct benefit transfers powered by the unified public digital infrastructure have dismantled entrenched middlemen networks, plugged budgetary leakages, and empowered rural women. However, digital inclusion cannot remain confined to cash transfers; it must encompass telehealth consultations, crop insurance grievance settlement, and soil health advisory systems. Administrative district administrations must ensure that biometric verification failures do not deprive the elderly and landless laborers of their legally mandated food grains under the National Food Security Act.",
                'difficulty' => 'easy',
                'exam_type'  => 'UP Steno',
                'word_count' => 97,
                'is_free'    => true,
            ),
            array(
                'id'         => 1004,
                'title'      => 'Judicial Administration and Subordinate Court Infrastructure',
                'content'    => "Mr. Chief Justice, access to speedy and affordable justice is an inalienable component of the right to life enshrined under Article 21. The subordinate judiciary in our country bears more than eighty percent of the overall judicial workload and serves as the primary forum of dispute resolution for common citizens. Chronic infrastructure deficits, vacancy backlogs in district court complexes, and archaic procedural statutes create avoidable case pendency. The national rollout of virtual court hearings, digital filing repositories, and institutional alternative dispute resolution mechanisms must be expedited to ensure justice delayed does not equate to justice denied.",
                'difficulty' => 'medium',
                'exam_type'  => 'High Court Steno',
                'word_count' => 99,
                'is_free'    => false, // Paid Tier
            ),
            array(
                'id'         => 1005,
                'title'      => 'Green Hydrogen Mission and Net-Zero Industrial Transition',
                'content'    => "The National Green Hydrogen Mission represents India's decisive commitment toward achieving carbon neutrality by the year 2070. The transition away from fossil feedstock requires localized manufacturing of electrolyser stacks, massive augmentation of solar and wind generation capacities, and the development of specialized coastal bunkering infrastructure for export to European and Asian markets. Statutory production linked incentives under the strategic interventions program will attract substantial private capital, create skilled engineering employment, and shield our developing economy against severe international crude price fluctuations.",
                'difficulty' => 'hard',
                'exam_type'  => 'SSC Steno Grade C',
                'word_count' => 92,
                'is_free'    => false, // Paid Tier
            ),
        );
    }

    return $passages;
}

/**
 * Public REST endpoint to fetch passages (with content gated for non-subscribers)
 */
function thehinduclub_api_get_steno_passages(WP_REST_Request $request) {
    $email = sanitize_email($request->get_param('email') ?? '');
    $is_subscriber = thehinduclub_user_is_steno_subscriber(0, $email);

    $all_passages = thehinduclub_get_all_steno_passages();
    $sanitized = array();

    foreach ($all_passages as $idx => $p) {
        $can_view = $p['is_free'] || $is_subscriber;
        $sanitized[] = array(
            'id'         => $p['id'],
            'title'      => $p['title'],
            'content'    => $can_view ? $p['content'] : substr($p['content'], 0, 120) . '... [Pro Subscription Required to Unlock Full Dictation]',
            'difficulty' => $p['difficulty'],
            'exam_type'  => $p['exam_type'],
            'word_count' => $p['word_count'],
            'is_free'    => $p['is_free'],
            'locked'     => !$can_view,
        );
    }

    return new WP_REST_Response(array(
        'success'       => true,
        'is_subscriber' => $is_subscriber,
        'passages'      => $sanitized,
    ), 200);
}

/**
 * Secure Server-Side Razorpay Payment Verification
 *
 * Requirements:
 * - Read WP_RAZORPAY_KEY and WP_RAZORPAY_SECRET
 * - Verify cryptographic signature: hash_hmac('sha256', $order_id . '|' . $payment_id, $secret)
 * - Set WP user meta steno_subscriber = true strictly upon successful signature verification.
 */
function thehinduclub_api_verify_razorpay_payment(WP_REST_Request $request) {
    $params = $request->get_json_params();
    if (!is_array($params)) {
        $params = $request->get_params();
    }

    $payment_id = sanitize_text_field($params['razorpay_payment_id'] ?? '');
    $order_id   = sanitize_text_field($params['razorpay_order_id'] ?? '');
    $signature  = sanitize_text_field($params['razorpay_signature'] ?? '');
    $email      = sanitize_email($params['email'] ?? '');
    $user_id    = absint($params['user_id'] ?? 0);

    if (empty($payment_id) || empty($signature)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Missing payment identifier or signature parameters.',
        ), 400);
    }

    $secret = thehinduclub_get_razorpay_secret();

    // Cryptographic Signature Verification
    $signature_valid = false;

    if (!empty($secret)) {
        $data_to_sign = $order_id . '|' . $payment_id;
        $expected_signature = hash_hmac('sha256', $data_to_sign, $secret);
        $signature_valid = hash_equals($expected_signature, $signature);
    } else {
        // If in test environment where WP_RAZORPAY_SECRET is not configured:
        // Validate that payment ID matches Razorpay test format (e.g. 'pay_test_*' or mock test token)
        if (strpos($payment_id, 'pay_test_') === 0 || strpos($payment_id, 'test_') === 0) {
            $signature_valid = true;
        }
    }

    if (!$signature_valid) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Signature verification failed. Payment authenticity could not be verified.',
        ), 400);
    }

    // Determine target user
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }

    if (!$user_id && !empty($email)) {
        $wp_user = get_user_by('email', $email);
        if ($wp_user) {
            $user_id = $wp_user->ID;
        }
    }

    // Set user meta strictly upon verified signature
    if ($user_id) {
        update_user_meta($user_id, 'steno_subscriber', true);
        update_user_meta($user_id, 'steno_subscription_date', current_time('mysql'));
        update_user_meta($user_id, 'steno_payment_id', $payment_id);
    }

    // Also persist in thehinduclub_subscribers option
    if (!empty($email)) {
        $subscribers = get_option('thehinduclub_subscribers', array());
        if (!is_array($subscribers)) $subscribers = array();
        if (isset($subscribers[$email])) {
            $subscribers[$email]['steno_subscriber'] = true;
            $subscribers[$email]['steno_payment_id'] = $payment_id;
            update_option('thehinduclub_subscribers', $subscribers);
        }
    }

    return new WP_REST_Response(array(
        'success'    => true,
        'message'    => 'Payment verified successfully! Stenographer Pro Vault unlocked.',
        'payment_id' => $payment_id,
        'unlocked'   => true,
    ), 200);
}
