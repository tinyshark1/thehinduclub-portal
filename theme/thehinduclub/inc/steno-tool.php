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
        'labels'              => $labels,
        'public'              => false,
        'publicly_queryable'  => false,
        'exclude_from_search' => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => false,
        'rewrite'             => false,
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 24,
        'menu_icon'           => 'dashicons-microphone',
        'supports'            => array('title', 'editor', 'custom-fields', 'excerpt'),
        'show_in_rest'        => false,
    );

    register_post_type('steno_passage', $args);

    // Register custom post meta (internal; not exposed to REST)
    register_post_meta('steno_passage', 'difficulty', array(
        'show_in_rest'      => false,
        'single'            => true,
        'type'              => 'string',
        'description'       => 'Difficulty level: easy, medium, or hard',
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));

    register_post_meta('steno_passage', 'exam_type', array(
        'show_in_rest'      => false,
        'single'            => true,
        'type'              => 'string',
        'description'       => 'Target Exam Type (SSC Steno / CPCT / UP Steno / High Court)',
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() { return current_user_can('edit_posts'); },
    ));

    register_post_meta('steno_passage', 'word_count', array(
        'show_in_rest'      => false,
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
 * Strictly checks the WordPress user meta (no email fallback).
 */
function thehinduclub_user_is_steno_subscriber($user_id = 0) {
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }

    if ($user_id) {
        $is_sub = get_user_meta($user_id, 'steno_subscriber', true);
        if ($is_sub === 'true' || $is_sub === true || $is_sub === '1' || $is_sub === 1) {
            return true;
        }
    }

    return false;
}

/**
 * Verify REST Nonce from request header
 * Accepts 'X-WP-Nonce' / 'x-wp-nonce' / 'x_wp_nonce'
 */
function thehinduclub_verify_steno_rest_nonce(WP_REST_Request $request) {
    $nonce = '';
    if (method_exists($request, 'get_header')) {
        $nonce = $request->get_header('x_wp_nonce');
        if (empty($nonce)) {
            $nonce = $request->get_header('x-wp-nonce');
        }
    }
    if (empty($nonce) && isset($_SERVER['HTTP_X_WP_NONCE'])) {
        $nonce = $_SERVER['HTTP_X_WP_NONCE'];
    }
    if (empty($nonce)) {
        return false;
    }
    return (bool) wp_verify_nonce($nonce, 'wp_rest');
}

/**
 * Register REST endpoints for Steno Tool & Server-Side Razorpay Payment Operations
 */
function thehinduclub_register_steno_routes() {
    register_rest_route('thehinduclub/v1', '/steno/passages', array(
        'methods'             => 'GET',
        'callback'            => 'thehinduclub_api_get_steno_passages',
        'permission_callback' => '__return_true',
    ));

    register_rest_route('thehinduclub/v1', '/steno/create-order', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_create_razorpay_order',
        'permission_callback' => function(WP_REST_Request $request) {
            if (!is_user_logged_in()) {
                return false;
            }
            return thehinduclub_verify_steno_rest_nonce($request);
        },
    ));

    register_rest_route('thehinduclub/v1', '/verify-payment', array(
        'methods'             => 'POST',
        'callback'            => 'thehinduclub_api_verify_razorpay_payment',
        'permission_callback' => function(WP_REST_Request $request) {
            if (!is_user_logged_in()) {
                return false;
            }
            return thehinduclub_verify_steno_rest_nonce($request);
        },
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
 * Sanitize steno passages for public/unprivileged view
 * Redacts full content for paid passages if the user is not an active subscriber.
 */
function thehinduclub_sanitize_steno_passages($passages, $is_subscriber = false) {
    $sanitized = array();
    foreach ($passages as $p) {
        $can_view = !empty($p['is_free']) || $is_subscriber;
        $sanitized[] = array(
            'id'         => $p['id'],
            'title'      => $p['title'],
            'content'    => $can_view ? $p['content'] : mb_substr($p['content'], 0, 120, 'UTF-8') . '... [Pro Subscription Required to Unlock Full Dictation]',
            'difficulty' => $p['difficulty'],
            'exam_type'  => $p['exam_type'],
            'word_count' => $p['word_count'],
            'is_free'    => !empty($p['is_free']),
            'locked'     => !$can_view,
        );
    }
    return $sanitized;
}

/**
 * Public REST endpoint to fetch passages (with content gated for non-subscribers)
 * Decides paid access strictly from the logged-in user, ignoring ?email= query param.
 */
function thehinduclub_api_get_steno_passages(WP_REST_Request $request) {
    // Decide paid access from the logged-in user only, not ?email=
    $is_subscriber = is_user_logged_in() && thehinduclub_user_is_steno_subscriber(get_current_user_id());
    $all_passages  = thehinduclub_get_all_steno_passages();
    $sanitized     = thehinduclub_sanitize_steno_passages($all_passages, $is_subscriber);

    return new WP_REST_Response(array(
        'success'       => true,
        'is_subscriber' => $is_subscriber,
        'passages'      => $sanitized,
    ), 200);
}

/**
 * Server-Side Razorpay Order Creation Endpoint
 *
 * Requirements:
 * - Requires authenticated user (logged in)
 * - Verifies X-WP-Nonce security header
 * - Reads WP_RAZORPAY_KEY and WP_RAZORPAY_SECRET
 * - Creates standard ₹99 order on Razorpay Orders API
 * - Returns generated order_id to client
 */
function thehinduclub_api_create_razorpay_order(WP_REST_Request $request) {
    if (!is_user_logged_in()) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'User must be signed in to initiate subscription order.',
        ), 401);
    }

    if (!thehinduclub_verify_steno_rest_nonce($request)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid or missing X-WP-Nonce security header.',
        ), 403);
    }

    $key = thehinduclub_get_razorpay_key();
    $secret = thehinduclub_get_razorpay_secret();

    if (empty($key) || empty($secret)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Razorpay credentials (WP_RAZORPAY_KEY or WP_RAZORPAY_SECRET) are not configured on the server.',
        ), 500);
    }

    $user_id = get_current_user_id();
    $amount  = 9900; // ₹99 in paise
    $receipt = 'steno_rcpt_' . $user_id . '_' . time();

    $order_payload = array(
        'amount'   => $amount,
        'currency' => 'INR',
        'receipt'  => $receipt,
        'notes'    => array(
            'user_id' => (string)$user_id,
            'plan'    => 'steno_pro_monthly',
        ),
    );

    if (function_exists('wp_remote_post')) {
        $response = wp_remote_post('https://api.razorpay.com/v1/orders', array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode($key . ':' . $secret),
                'Content-Type'  => 'application/json',
            ),
            'body'    => json_encode($order_payload),
            'timeout' => 20,
        ));

        if (is_wp_error($response)) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => 'Failed to connect to payment gateway: ' . $response->get_error_message(),
            ), 502);
        }

        $code = wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($code >= 200 && $code < 300 && !empty($body['id'])) {
            return new WP_REST_Response(array(
                'success'  => true,
                'order_id' => $body['id'],
                'amount'   => $amount,
                'key'      => $key,
            ), 200);
        }

        $err_desc = $body['error']['description'] ?? 'Failed to create order on payment gateway.';
        return new WP_REST_Response(array(
            'success' => false,
            'message' => $err_desc,
        ), 502);
    }

    return new WP_REST_Response(array(
        'success' => false,
        'message' => 'WordPress HTTP API unavailable.',
    ), 500);
}

/**
 * Secure Server-Side Razorpay Payment Verification
 *
 * Requirements:
 * - Requires authenticated user (logged in)
 * - Verifies X-WP-Nonce security header
 * - Read WP_RAZORPAY_SECRET; if missing, handler MUST fail immediately with 500
 * - Verify cryptographic signature: hash_hmac('sha256', $order_id . '|' . $payment_id, $secret)
 * - Check used payment IDs and reject reuse (409 Conflict)
 * - Unlock ONLY the logged-in user (never user_id or email from request)
 * - Record used payment ID to prevent replay attacks
 */
function thehinduclub_api_verify_razorpay_payment(WP_REST_Request $request) {
    if (!is_user_logged_in()) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'User must be signed in to verify payment and activate subscription.',
        ), 401);
    }

    if (!thehinduclub_verify_steno_rest_nonce($request)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Invalid or missing X-WP-Nonce security header.',
        ), 403);
    }

    $user_id = get_current_user_id();

    $params = $request->get_json_params();
    if (!is_array($params)) {
        $params = $request->get_params();
    }

    $payment_id = sanitize_text_field($params['razorpay_payment_id'] ?? '');
    $order_id   = sanitize_text_field($params['razorpay_order_id'] ?? '');
    $signature  = sanitize_text_field($params['razorpay_signature'] ?? '');

    if (empty($payment_id) || empty($order_id) || empty($signature)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Missing payment identifier, order ID, or signature parameters.',
        ), 400);
    }

    $secret = thehinduclub_get_razorpay_secret();
    if (empty($secret)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Razorpay secret key (WP_RAZORPAY_SECRET) is not configured on the server.',
        ), 500);
    }

    // Check used payment IDs to reject replay / reuse attacks
    $used_payments = get_option('thc_used_payment_ids', array());
    if (!is_array($used_payments)) {
        $used_payments = array();
    }
    if (isset($used_payments[$payment_id])) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'This payment ID has already been processed and cannot be reused.',
        ), 409);
    }

    // Cryptographic Signature Verification (strictly server-side; no test_ bypass)
    $data_to_sign = $order_id . '|' . $payment_id;
    $expected_signature = hash_hmac('sha256', $data_to_sign, $secret);

    if (!hash_equals($expected_signature, $signature)) {
        return new WP_REST_Response(array(
            'success' => false,
            'message' => 'Signature verification failed. Payment authenticity could not be verified.',
        ), 400);
    }

    // Record used payment ID to prevent reuse
    $used_payments[$payment_id] = array(
        'user_id'   => $user_id,
        'order_id'  => $order_id,
        'timestamp' => time(),
        'date'      => current_time('mysql'),
    );
    update_option('thc_used_payment_ids', $used_payments);

    // Unlock ONLY the logged-in user (never a user_id or email from the request)
    update_user_meta($user_id, 'steno_subscriber', true);
    update_user_meta($user_id, 'steno_subscription_date', current_time('mysql'));
    update_user_meta($user_id, 'steno_payment_id', $payment_id);
    update_user_meta($user_id, 'steno_order_id', $order_id);

    return new WP_REST_Response(array(
        'success'    => true,
        'message'    => 'Payment verified successfully! Stenographer Pro Vault unlocked.',
        'payment_id' => $payment_id,
        'unlocked'   => true,
    ), 200);
}
