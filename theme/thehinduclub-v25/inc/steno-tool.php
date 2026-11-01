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

require_once __DIR__ . '/exam-specs.php';
require_once __DIR__ . '/steno-result.php';
require_once __DIR__ . '/steno-upload.php';

/**
 * Register CPT 'steno_passage'
 */
function thehinduclub_register_steno_cpt() {
    $labels = array(
        'name'               => _x('Steno Passages', 'post type general name', 'thehinduclub-v25'),
        'singular_name'      => _x('Steno Passage', 'post type singular name', 'thehinduclub-v25'),
        'menu_name'          => _x('Steno Passages', 'admin menu', 'thehinduclub-v25'),
        'add_new'            => _x('Add New Passage', 'steno passage', 'thehinduclub-v25'),
        'add_new_item'       => __('Add New Steno Passage', 'thehinduclub-v25'),
        'edit_item'          => __('Edit Passage', 'thehinduclub-v25'),
        'new_item'           => __('New Passage', 'thehinduclub-v25'),
        'view_item'          => __('View Passage', 'thehinduclub-v25'),
        'search_items'       => __('Search Passages', 'thehinduclub-v25'),
        'not_found'          => __('No passages found', 'thehinduclub-v25'),
        'not_found_in_trash' => __('No passages found in Trash', 'thehinduclub-v25'),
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

    register_post_meta('steno_passage', 'steno_language', array(
        'show_in_rest'      => false,
        'single'            => true,
        'type'              => 'string',
        'description'       => 'Passage Language: english or hindi',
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
 * Global Payments & Razorpay Feature Flag (Entry 5)
 * Controls whether payment, subscription, upgrade, and checkout controls are active.
 * Default: false (OFF for launch).
 * Can be explicitly enabled via constant THEHINDUCLUB_PAYMENTS_ENABLED = true or env var.
 *
 * @return bool
 */
function thehinduclub_is_payments_enabled() {
    if (defined('THEHINDUCLUB_PAYMENTS_ENABLED')) {
        return (bool) THEHINDUCLUB_PAYMENTS_ENABLED;
    }
    $env = getenv('THEHINDUCLUB_PAYMENTS_ENABLED');
    if ($env !== false && $env !== '') {
        return in_array(strtolower(trim((string)$env)), array('1', 'true', 'yes', 'on'), true);
    }
    if (defined('WP_RAZORPAY_ENABLED')) {
        return (bool) WP_RAZORPAY_ENABLED;
    }
    $env_rzp = getenv('WP_RAZORPAY_ENABLED');
    if ($env_rzp !== false && $env_rzp !== '') {
        return in_array(strtolower(trim((string)$env_rzp)), array('true', '1', 'yes', 'on'), true);
    }
    return false; // Default: OFF for launch
}

/**
 * Check if the Stenographer Pro Paywall is enabled.
 * Controlled by global payment flag THEHINDUCLUB_PAYMENTS_ENABLED and THC_STENO_PAYWALL (default: false).
 * When false, every passage is 100% free and no payment UI shows.
 * Payment backend code remains intact.
 */
function thehinduclub_steno_paywall_enabled() {
    if (!thehinduclub_is_payments_enabled()) {
        return false;
    }
    if (defined('THC_STENO_PAYWALL')) {
        return (bool) THC_STENO_PAYWALL;
    }
    $env = getenv('THC_STENO_PAYWALL');
    if ($env !== false && $env !== '') {
        return in_array(strtolower((string)$env), array('1', 'true', 'yes', 'on'), true);
    }
    return (bool) get_option('thc_steno_paywall', false);
}

/**
 * Check if the user has an active Stenographer Pro subscription
 * Strictly enforces 30-day subscription expiry timestamp in user meta 'steno_subscription_expiry'.
 * If an existing subscriber has a legacy unlock flag without an expiry timestamp, automatically
 * sets an expiry date of 30 days from today and enforces expiry on all subsequent checks.
 */
function thehinduclub_user_is_steno_subscriber($user_id = 0) {
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }

    if (!$user_id) {
        return false;
    }

    $expiry = (int) get_user_meta($user_id, 'steno_subscription_expiry', true);

    // If an existing subscriber has legacy flag but missing/empty expiry, migrate them (30 days from today)
    if (empty($expiry)) {
        $is_sub = get_user_meta($user_id, 'steno_subscriber', true);
        $unlocked = get_user_meta($user_id, 'thehinduclub_steno_unlocked', true);
        if ($is_sub === 'true' || $is_sub === true || $is_sub === '1' || $is_sub === 1 ||
            $unlocked === 'true' || $unlocked === true || $unlocked === '1' || $unlocked === 1) {
            $expiry = time() + (30 * 86400);
            update_user_meta($user_id, 'steno_subscription_expiry', $expiry);
        }
    }

    // Strictly enforce expiry on every access check
    return ($expiry > 0 && $expiry > time());
}

/**
 * Get remaining days on user's Stenographer Pro subscription
 *
 * @param int $user_id
 * @return int Days remaining (0 if expired or not subscribed)
 */
function thehinduclub_steno_get_subscription_days_left($user_id = 0) {
    if (!$user_id && is_user_logged_in()) {
        $user_id = get_current_user_id();
    }

    if (!$user_id) {
        return 0;
    }

    // Calling the access check ensures legacy users are migrated if needed
    if (!thehinduclub_user_is_steno_subscriber($user_id)) {
        return 0;
    }

    $expiry = (int) get_user_meta($user_id, 'steno_subscription_expiry', true);
    if ($expiry > time()) {
        return (int) ceil(($expiry - time()) / 86400);
    }

    return 0;
}

/**
 * Add a 30-day expiry date to every existing subscriber who lacks one.
 */
function thehinduclub_migrate_existing_steno_subscribers() {
    if (!function_exists('get_users') || !function_exists('update_user_meta')) {
        return;
    }
    if (get_option('thc_steno_existing_subscribers_migrated')) {
        return;
    }

    $users = get_users(array(
        'meta_query' => array(
            'relation' => 'OR',
            array('key' => 'steno_subscriber', 'value' => array('1', 'true', true), 'compare' => 'IN'),
            array('key' => 'thehinduclub_steno_unlocked', 'value' => array('1', 'true', true), 'compare' => 'IN'),
        ),
        'fields' => 'ID',
    ));

    $expiry_30_days = time() + (30 * 86400);
    if (!empty($users)) {
        foreach ($users as $uid) {
            $existing_expiry = (int) get_user_meta($uid, 'steno_subscription_expiry', true);
            if (empty($existing_expiry)) {
                update_user_meta($uid, 'steno_subscription_expiry', $expiry_30_days);
            }
        }
    }
    update_option('thc_steno_existing_subscribers_migrated', 1);
}
add_action('init', 'thehinduclub_migrate_existing_steno_subscribers');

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
            $lang = get_post_meta($pid, 'steno_language', true) ?: 'english';
            $diff = get_post_meta($pid, 'difficulty', true) ?: 'medium';
            $exam = get_post_meta($pid, 'exam_type', true) ?: 'SSC Steno';
            $wcount = get_post_meta($pid, 'word_count', true);
            if (!$wcount) {
                $wcount = ($lang === 'hindi') ? count(preg_split('/\s+/u', trim(wp_strip_all_tags($content)))) : str_word_count(strip_tags($content));
            }

            $is_free_meta = get_post_meta($pid, 'is_free', true);
            $is_free = in_array(strtolower((string)$is_free_meta), array('1', 'true', 'yes', 'free'), true);
            $paywall_on = thehinduclub_steno_paywall_enabled();

            $passages[] = array(
                'id'         => $pid,
                'title'      => get_the_title(),
                'content'    => wp_strip_all_tags($content),
                'language'   => strtolower($lang),
                'difficulty' => strtolower($diff),
                'exam_type'  => $exam,
                'word_count' => (int)$wcount,
                'is_free'    => (!$paywall_on) ? true : $is_free, // When paywall off: all free. When paywall on: strictly explicit flag
            );
        }
        wp_reset_postdata();
    }

    // Default Seed Passages if none published yet in database (3 Free, 10 Paid - Hindi & English)
    if (empty($passages)) {
        $passages = array(
            // --- 3 FREE PASSAGES ---
            array(
                'id'         => 1001,
                'title'      => 'Parliamentary Procedure and Legislative Scrutiny in India',
                'content'    => "Madam Speaker, parliamentary democracy in our country is founded on the foundational bedrock of deliberative discussion, scrutiny of the executive branch, and consensual lawmaking. The committees of Parliament serve as the veritable workshops where bills are examined dispassionately, away from partisan television cameras and rhetoric. In recent decades, statutory standing committees have contributed immensely toward harmonizing divergent stakeholder interests, improving regulatory drafting, and preserving the sovereign dignity of the Constitution. Every representative elected to this august House carries a solemn constitutional obligation to uphold accountability, debate legislation with analytical rigor, and serve the common welfare of every citizen across the Union.",
                'language'   => 'english',
                'difficulty' => 'easy',
                'exam_type'  => 'SSC Steno',
                'word_count' => 105,
                'is_free'    => true,
            ),
            array(
                'id'         => 1002,
                'title'      => 'भारतीय संविधान एवं लोकतांत्रिक संस्थाओं की शुचिता',
                'content'    => "माननीय अध्यक्ष महोदय, हमारी लोकतांत्रिक व्यवस्था का आधार स्तंभ भारतीय संविधान की प्रस्तावना में निहित संप्रभुता, समाजवाद, पंथनिरपेक्षता और बंधुत्व के शाश्वत आदर्श हैं। संसद केवल कानूनों के निर्माण का स्थान नहीं है, अपितु यह देश के करोड़ों नागरिकों की आशाओं और आकांक्षाओं का जीवंत प्रतीक है। जब विधायी संस्थाएं जनहित के मुद्दों पर गंभीरतापूर्वक विचार-विमर्श करती हैं, तो राष्ट्र का प्रत्येक वर्ग सशक्त अनुभव करता है। हमें यह सुनिश्चित करना होगा कि कार्यपालिका की जवाबदेही निरंतर बनी रहे और वित्तीय संसाधनों का आवंटन समाज के अंतिम पायदान पर खड़े व्यक्ति तक पहुंचे।",
                'language'   => 'hindi',
                'difficulty' => 'medium',
                'exam_type'  => 'SSC Steno',
                'word_count' => 84,
                'is_free'    => true,
            ),
            array(
                'id'         => 1003,
                'title'      => 'Cooperative Federalism and Fiscal Devolution Mechanisms',
                'content'    => "The Finance Commission constituted under Article 280 of our sovereign Constitution plays an indispensable role in maintaining macroeconomic stability and horizontal equity across our federation. Revenue sharing formulas must balance equity and efficiency by incentivizing demographic management, state fiscal discipline, and capital expenditure while providing unconditional grants to backward districts. In an era marked by shifting global trade patterns and the introduction of unified goods and services taxation, the institutional forum of the GST Council exemplifies cooperative governance in action. Both the Union and the States must strive collaboratively to expand the tax-to-GDP ratio, curb wasteful non-merit subsidies, and foster digital tax compliance through robust analytical architectures.",
                'language'   => 'english',
                'difficulty' => 'medium',
                'exam_type'  => 'CPCT',
                'word_count' => 110,
                'is_free'    => true,
            ),
            // --- 10 PAID PASSAGES (P3-2 Seed) ---
            array(
                'id'         => 1004,
                'title'      => 'न्यायिक प्रशासन एवं अधीनस्थ न्यायालयों में लंबित प्रकरण',
                'content'    => "मुख्य न्यायाधीश महोदय, त्वरित एवं सुलभ न्याय प्राप्त करना संविधान के अनुच्छेद 21 के अंतर्गत जीवन के मौलिक अधिकार का एक अपरिहार्य अंग है। हमारे देश की अधीनस्थ न्यायपालिका कुल न्यायिक कार्यभार का अस्सी प्रतिशत से अधिक वहन करती है और सामान्य नागरिकों के विवादों के समाधान का प्राथमिक मंच है। न्यायालय परिसरों में आधारभूत संरचना की कमी, न्यायाधीशों के रिक्त पद और जटिल प्रक्रियात्मक नियम अनावश्यक विलंब का कारण बनते हैं। न्याय में विलंब वास्तव में न्याय से वंचित किए जाने के समान है। अतः ई-कोर्ट्स परियोजना, आभासी सुनवाई और राष्ट्रीय न्यायिक डेटा ग्रिड के माध्यम से न्याय व्यवस्था का आधुनिकीकरण अत्यंत आवश्यक है।",
                'language'   => 'hindi',
                'difficulty' => 'medium',
                'exam_type'  => 'High Court Steno',
                'word_count' => 96,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1005,
                'title'      => 'Technological Governance and Rural Public Service Delivery',
                'content'    => "The democratization of broadband connectivity across gram panchayats has transformed last-mile delivery of statutory welfare entitlements. Direct benefit transfers powered by the unified public digital infrastructure have dismantled entrenched middlemen networks, plugged budgetary leakages, and empowered rural women. However, digital inclusion cannot remain confined to cash transfers; it must encompass telehealth consultations, crop insurance grievance settlement, and soil health advisory systems. Administrative district administrations must ensure that biometric verification failures do not deprive the elderly and landless laborers of their legally mandated food grains under the National Food Security Act.",
                'language'   => 'english',
                'difficulty' => 'easy',
                'exam_type'  => 'UP Steno',
                'word_count' => 97,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1006,
                'title'      => 'संसदीय समितियां एवं विधायी जवाबदेही का महत्व',
                'content'    => "उपाध्यक्ष महोदय, संसदीय प्रवर और स्थायी समितियां संसद की सूक्ष्म प्रयोगशालाओं के समान कार्य करती हैं। जब किसी जटिल तकनीकी विधेयक को सदन में प्रस्तुत किया जाता है, तो समय के अभाव में उस पर बिंदुवार चर्चा संभव नहीं हो पाती। ऐसी स्थिति में स्थायी समितियां विषय विशेषज्ञों, नागरिक समाज के प्रतिनिधियों और विभागीय सचिवों को आमंत्रित कर कानून के प्रत्येक प्रावधान का विस्तृत विश्लेषण करती हैं। दलीय राजनीति से ऊपर उठकर सर्वसम्मति से प्रस्तुत की गई रिपोर्टें विधायी गुणवत्ता को समृद्ध बनाती हैं। लोकतांत्रिक प्रक्रिया को सुदृढ़ रखने हेतु विधेयकों को समितियों के पास भेजने की परंपरा का दृढ़तापूर्वक पालन होना चाहिए।",
                'language'   => 'hindi',
                'difficulty' => 'hard',
                'exam_type'  => 'Parliamentary Reporter',
                'word_count' => 97,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1007,
                'title'      => 'Judicial Administration and Subordinate Court Infrastructure',
                'content'    => "Mr. Chief Justice, access to speedy and affordable justice is an inalienable component of the right to life enshrined under Article 21. The subordinate judiciary in our country bears more than eighty percent of the overall judicial workload and serves as the primary forum of dispute resolution for common citizens. Chronic infrastructure deficits, vacancy backlogs in district court complexes, and archaic procedural statutes create avoidable case pendency. The national rollout of virtual court hearings, digital filing repositories, and institutional alternative dispute resolution mechanisms must be expedited to ensure justice delayed does not equate to justice denied.",
                'language'   => 'english',
                'difficulty' => 'medium',
                'exam_type'  => 'High Court Steno',
                'word_count' => 99,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1008,
                'title'      => 'राजकोषीय नीति एवं मुद्रास्फीति प्रबंधन के आयाम',
                'content'    => "रिजर्व बैंक के गवर्नर महोदय, मौद्रिक नीति समिति और राजकोषीय प्राधिकरणों के मध्य निरंतर सामंजस्य आर्थिक संवृद्धि का मूलाधार है। वैश्विक आपूर्ति श्रृंखला में अवरोधों और कच्चे तेल के मूल्यों में उतार-चढ़ाव के कारण जब मुद्रास्फीति बढ़ती है, तो इसका सबसे गंभीर प्रभाव मध्यम और निर्धन वर्ग पर पड़ता है। नीतिगत ब्याज दरों का निर्धारण करते समय विकास को गति देने और मूल्य स्थिरता बनाए रखने के दोहरे लक्ष्यों में संतुलन साधना एक संवेदनशील कार्य है। सरकार द्वारा किए जा रहे पूंजीगत व्यय और आधारभूत संरचना निवेश से दीर्घकालिक उत्पादकता में वृद्धि होगी, जिससे देश आत्मनिर्भरता की दिशा में अग्रसर होगा।",
                'language'   => 'hindi',
                'difficulty' => 'medium',
                'exam_type'  => 'SSC Steno Grade C',
                'word_count' => 94,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1009,
                'title'      => 'Green Hydrogen Mission and Net-Zero Industrial Transition',
                'content'    => "The National Green Hydrogen Mission represents India's decisive commitment toward achieving carbon neutrality by the year 2070. The transition away from fossil feedstock requires localized manufacturing of electrolyser stacks, massive augmentation of solar and wind generation capacities, and the development of specialized coastal bunkering infrastructure for export to European and Asian markets. Statutory production linked incentives under the strategic interventions program will attract substantial private capital, create skilled engineering employment, and shield our developing economy against severe international crude price fluctuations.",
                'language'   => 'english',
                'difficulty' => 'hard',
                'exam_type'  => 'SSC Steno Grade C',
                'word_count' => 92,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1010,
                'title'      => 'डिजिटल सार्वजनिक अवसंरचना एवं समावेशी आर्थिक विकास',
                'content'    => "आदरणीय सभापति महोदय, एकीकृत भुगतान इंटरफेस अर्थात यूपीआई ने वित्तीय लेन-देन की दुनिया में एक क्रांतिकारी परिवर्तन उत्पन्न किया है। रेहड़ी-पटरी विक्रेताओं से लेकर बड़े व्यापारिक प्रतिष्ठानों तक, डिजिटल भुगतान ने अर्थव्यवस्था में अभूतपूर्व पारदर्शिता और गतिशीलता प्रदान की है। जन-धन, आधार और मोबाइल की त्रिमूर्ति ने करोड़ों वंचित परिवारों को औपचारिक बैंकिंग प्रणाली से जोड़कर आर्थिक स्वावलंबन का मार्ग प्रशस्त किया है। अब हमारा लक्ष्य डिजिटल ऋण और सूक्ष्म बीमा योजनाओं को ग्रामीण क्षेत्रों में सुलभ कराना है, ताकि किसान और छोटे उद्यमी साहूकारों के चंगुल से मुक्त हो सकें।",
                'language'   => 'hindi',
                'difficulty' => 'easy',
                'exam_type'  => 'State Steno',
                'word_count' => 88,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1011,
                'title'      => 'Sovereign Space Exploration and Commercial Satellite Launch Capabilities',
                'content'    => "The transformation of the national space sector through public-private partnerships has catapulted the domestic aerospace ecosystem into the premier league of satellite launch providers. Opening up orbital launch vehicles, satellite fabrication facilities, and deep-space telemetry ground stations to domestic space-tech startups accelerates technological indigenization and fosters high-skilled employment. From navigational constellations safeguarding territorial borders to geospatial disaster warning mechanisms empowering coastal fishermen, sovereign space applications remain tethered directly to socioeconomic empowerment and national technological sovereignty.",
                'language'   => 'english',
                'difficulty' => 'medium',
                'exam_type'  => 'ISRO / SSC Steno',
                'word_count' => 93,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1012,
                'title'      => 'जलवायु परिवर्तन एवं नवीकरणीय ऊर्जा संक्रमण की अनिवार्यता',
                'content'    => "पर्यावरण मंत्री महोदय, ग्लोबल वार्मिंग और अप्रत्याशित मौसमी आपदाएं आज संपूर्ण मानव सभ्यता के समक्ष सबसे गंभीर संकट हैं। वनों का अंधाधुंध कटान, अनियंत्रित औद्योगिकीकरण और जीवाश्म ईंधनों का अत्यधिक दहन हमारी भावी पीढ़ियों के अस्तित्व को संकट में डाल रहा है। भारत ने सौर ऊर्जा और पवन ऊर्जा के विस्तार में विश्व स्तर पर अनुकरणीय नेतृत्व प्रस्तुत किया है। अंतरराष्ट्रीय सौर गठबंधन की स्थापना और कार्बन उत्सर्जन में कमी के संकल्प हमारे पर्यावरण संरक्षण के प्रति दृढ़ समर्पण को दर्शाते हैं। प्रत्येक नागरिक को पर्यावरण अनुकूल जीवनशैली अपनानी होगी।",
                'language'   => 'hindi',
                'difficulty' => 'hard',
                'exam_type'  => 'UP Steno',
                'word_count' => 86,
                'is_free'    => false, // 100% Free Access
            ),
            array(
                'id'         => 1013,
                'title'      => 'Strategic Semiconductor Manufacturing and Supply Chain Resilience',
                'content'    => "The geopolitical contestation over advanced lithography, silicon fabrication, and wafer testing has demonstrated that technological self-reliance is inseparable from sovereign national security. Fabricating cutting-edge microchips domestically cushions telecommunications networks, defense avionics, and automotive supply chains against external trade embargoes and maritime choke-point disruptions. State-backed fiscal incentives coupled with specialized cleanroom infrastructure and world-class universities will nurture an elite cohort of VLSI design engineers, establishing the nation as a trusted node in global semiconductor value chains.",
                'language'   => 'english',
                'difficulty' => 'hard',
                'exam_type'  => 'SSC Steno Grade C',
                'word_count' => 91,
                'is_free'    => false, // 100% Free Access
            ),
        );
    }
 
    if (!thehinduclub_steno_paywall_enabled()) {
        foreach ($passages as &$p) {
            $p['is_free'] = true;
        }
        unset($p);
    }

    return $passages;
}

/**
 * Sanitize steno passages for public/unprivileged view
 * Redacts full content for paid passages if the user is not an active subscriber and paywall is enabled.
 */
function thehinduclub_sanitize_steno_passages($passages, $is_subscriber = false) {
    $paywall_on = thehinduclub_steno_paywall_enabled();
    $sanitized = array();
    foreach ($passages as $p) {
        $is_free = (!$paywall_on) ? true : !empty($p['is_free']);
        $can_view = $is_free || $is_subscriber;
        $sanitized[] = array(
            'id'         => $p['id'],
            'title'      => $p['title'],
            'content'    => $can_view ? $p['content'] : mb_substr($p['content'], 0, 120, 'UTF-8') . '... [Pro Subscription Required to Unlock Full Dictation]',
            'language'   => $p['language'] ?? 'english',
            'difficulty' => $p['difficulty'],
            'exam_type'  => $p['exam_type'],
            'word_count' => $p['word_count'],
            'is_free'    => $is_free,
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
    $user_id       = is_user_logged_in() ? get_current_user_id() : 0;
    $is_subscriber = thehinduclub_user_is_steno_subscriber($user_id);
    $days_left     = thehinduclub_steno_get_subscription_days_left($user_id);
    $all_passages  = thehinduclub_get_all_steno_passages();
    $sanitized     = thehinduclub_sanitize_steno_passages($all_passages, $is_subscriber);

    return new WP_REST_Response(array(
        'success'       => true,
        'is_subscriber' => $is_subscriber,
        'days_left'     => $days_left,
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
    if (!thehinduclub_is_payments_enabled()) {
        return new WP_REST_Response(array(
            'success' => false,
            'code'    => 'payments_disabled',
            'message' => 'Online payments and subscriptions are currently not available. All practice materials are free.',
        ), 200);
    }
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
    if (!thehinduclub_is_payments_enabled()) {
        return new WP_REST_Response(array(
            'success' => false,
            'code'    => 'payments_disabled',
            'message' => 'Online payments and subscriptions are currently not available. All practice materials are free.',
        ), 200);
    }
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

    // Unlock ONLY the logged-in user with a 30-day subscription expiry date
    $now = time();
    $current_expiry = (int) get_user_meta($user_id, 'steno_subscription_expiry', true);
    $duration = 30 * 86400; // 30 calendar days
    $new_expiry = ($current_expiry > $now) ? ($current_expiry + $duration) : ($now + $duration);

    update_user_meta($user_id, 'steno_subscription_expiry', $new_expiry);
    update_user_meta($user_id, 'steno_subscriber', true); // Backward compatibility
    update_user_meta($user_id, 'steno_subscription_date', current_time('mysql'));
    update_user_meta($user_id, 'steno_payment_id', $payment_id);
    update_user_meta($user_id, 'steno_order_id', $order_id);

    $days_left = (int) ceil(($new_expiry - $now) / 86400);

    return new WP_REST_Response(array(
        'success'     => true,
        'message'     => 'Payment verified successfully! Stenographer Pro Vault unlocked for 30 days.',
        'payment_id'  => $payment_id,
        'unlocked'    => true,
        'days_left'   => $days_left,
        'expiry_date' => date('Y-m-d H:i:s', $new_expiry),
    ), 200);
}

/**
 * CSV Importer for 'steno_passage' CPT (P3-2)
 *
 * Expected CSV columns (case-insensitive):
 * title, text, language, difficulty, exam
 *
 * @param string $csv_input Raw CSV text string or absolute path to a CSV file.
 * @return array Import summary with counts and any errors.
 */
function thehinduclub_import_steno_passages_csv($csv_input) {
    $rows = array();

    if (is_file($csv_input) && file_exists($csv_input)) {
        $handle = fopen($csv_input, 'r');
        if ($handle !== false) {
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = $data;
            }
            fclose($handle);
        }
    } else {
        $lines = preg_split('/\r\n|\r|\n/', trim($csv_input));
        foreach ($lines as $line) {
            if (strlen(trim($line)) > 0) {
                $rows[] = str_getcsv($line);
            }
        }
    }

    if (empty($rows)) {
        return array('success' => false, 'error' => 'CSV input is empty or invalid.');
    }

    $header = array_shift($rows);
    $header_map = array();
    foreach ($header as $col_idx => $col_name) {
        $normalized = strtolower(trim($col_name));
        $header_map[$normalized] = $col_idx;
    }

    if (!isset($header_map['title']) || !isset($header_map['text'])) {
        return array(
            'success' => false,
            'error'   => "Missing required CSV headers. Expected 'title' and 'text'. Found: " . implode(', ', $header),
        );
    }

    $title_idx = $header_map['title'];
    $text_idx  = $header_map['text'];
    $lang_idx  = $header_map['language'] ?? null;
    $diff_idx  = $header_map['difficulty'] ?? null;
    $exam_idx  = $header_map['exam'] ?? null;
    $speed_idx = $header_map['speed_wpm'] ?? ($header_map['speed'] ?? null);
    $dur_idx   = $header_map['duration_min'] ?? ($header_map['duration'] ?? null);
    $source_idx = $header_map['source'] ?? null;
    $free_idx  = $header_map['is_free'] ?? ($header_map['free'] ?? ($header_map['tier'] ?? null));

    $imported = 0;
    $updated  = 0;
    $errors   = array();
    $index    = 0;

    foreach ($rows as $row) {
        $index++;
        if (empty($row) || !isset($row[$title_idx]) || trim($row[$title_idx]) === '') {
            continue;
        }

        $title      = sanitize_text_field(trim($row[$title_idx]));
        $text       = isset($row[$text_idx]) ? trim($row[$text_idx]) : '';
        $language   = ($lang_idx !== null && isset($row[$lang_idx])) ? sanitize_text_field(strtolower(trim($row[$lang_idx]))) : 'english';
        $difficulty = ($diff_idx !== null && isset($row[$diff_idx])) ? sanitize_text_field(strtolower(trim($row[$diff_idx]))) : 'medium';
        $exam       = ($exam_idx !== null && isset($row[$exam_idx])) ? sanitize_text_field(trim($row[$exam_idx])) : 'ssc_d';
        $speed_wpm  = ($speed_idx !== null && isset($row[$speed_idx]) && is_numeric(trim($row[$speed_idx]))) ? (int)trim($row[$speed_idx]) : 80;
        $dur_min    = ($dur_idx !== null && isset($row[$dur_idx]) && is_numeric(trim($row[$dur_idx]))) ? (int)trim($row[$dur_idx]) : 10;
        $source_val = ($source_idx !== null && isset($row[$source_idx])) ? sanitize_text_field(trim($row[$source_idx])) : 'The Hindu Club Standard Rubric';
        
        $is_free = false;
        if ($free_idx !== null && isset($row[$free_idx])) {
            $raw_free = strtolower(trim($row[$free_idx]));
            $is_free = in_array($raw_free, array('1', 'true', 'yes', 'free'), true);
        }

        if (empty($text)) {
            $errors[] = "Row {$index} ('{$title}'): Text content cannot be empty.";
            continue;
        }

        // Standardize language
        if ($language !== 'hindi' && $language !== 'english') {
            $language = 'english';
        }

        // Standardize difficulty
        if (!in_array($difficulty, array('easy', 'medium', 'hard'), true)) {
            $difficulty = 'medium';
        }

        // Calculate word count (Devanagari multi-byte whitespace split vs English words)
        $word_count = ($language === 'hindi') ? count(preg_split('/\s+/u', trim($text))) : str_word_count(strip_tags($text));

        // Check if passage exists by title
        $existing_id = 0;
        if (function_exists('get_page_by_title')) {
            $page = get_page_by_title($title, OBJECT, 'steno_passage');
            if ($page && !empty($page->ID)) {
                $existing_id = $page->ID;
            }
        }

        if (!$existing_id && class_exists('WP_Query')) {
            $check_q = new WP_Query(array(
                'post_type'              => 'steno_passage',
                'title'                  => $title,
                'post_status'            => 'any',
                'posts_per_page'         => 1,
                'fields'                 => 'ids',
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            ));
            if (!empty($check_q->posts)) {
                $existing_id = $check_q->posts[0];
            }
        }

        $post_data = array(
            'post_title'   => $title,
            'post_content' => $text,
            'post_status'  => 'publish',
            'post_type'    => 'steno_passage',
        );

        if ($existing_id) {
            $post_data['ID'] = $existing_id;
            $res = function_exists('wp_update_post') ? wp_update_post($post_data) : true;
            if (is_wp_error($res) || !$res) {
                $errors[] = "Row {$index}: Failed to update post '{$title}'.";
                continue;
            }
            $post_id = $existing_id;
            $updated++;
        } else {
            $post_id = function_exists('wp_insert_post') ? wp_insert_post($post_data) : (1000 + $index);
            if (is_wp_error($post_id) || !$post_id) {
                $errors[] = "Row {$index}: Failed to insert post '{$title}'.";
                continue;
            }
            $imported++;
        }

        update_post_meta($post_id, 'steno_language', $language);
        update_post_meta($post_id, 'difficulty', $difficulty);
        update_post_meta($post_id, 'exam_type', $exam);
        update_post_meta($post_id, 'word_count', (int)$word_count);
        update_post_meta($post_id, 'is_free', $is_free ? '1' : '0');
        update_post_meta($post_id, 'speed_wpm', $speed_wpm);
        update_post_meta($post_id, 'duration_min', $dur_min);
        update_post_meta($post_id, 'source', $source_val);
    }

    return array(
        'success'  => true,
        'imported' => $imported,
        'updated'  => $updated,
        'total'    => ($imported + $updated),
        'errors'   => $errors,
    );
}

/**
 * Register Admin Submenu for CSV Import under 'steno_passage'
 */
function thehinduclub_register_steno_admin_menu() {
    add_submenu_page(
        'edit.php?post_type=steno_passage',
        __('Import Steno CSV', 'thehinduclub-v25'),
        __('Import CSV / Seed', 'thehinduclub-v25'),
        'manage_options',
        'steno-csv-import',
        'thehinduclub_render_steno_csv_import_page'
    );
}
add_action('admin_menu', 'thehinduclub_register_steno_admin_menu');

/**
 * Render Admin CSV Import and Seeding Page
 */
function thehinduclub_render_steno_csv_import_page() {
    if (!current_user_can('manage_options')) {
        wp_die(__('Unauthorized access.', 'thehinduclub-v25'));
    }

    $message = '';
    $error   = '';

    // Handle Seed Button
    if (isset($_POST['thc_steno_seed_action']) && check_admin_referer('thc_steno_seed_verify')) {
        $seed_file = get_template_directory() . '/data/steno_passages_seed.csv';
        if (file_exists($seed_file)) {
            $res = thehinduclub_import_steno_passages_csv($seed_file);
            if ($res['success']) {
                $message = "Successfully seeded {$res['total']} official passages ({$res['imported']} new, {$res['updated']} updated) across Hindi and English.";
            } else {
                $error = $res['error'] ?? 'Seed operation failed.';
            }
        } else {
            $error = "Seed CSV file not found at " . esc_html($seed_file);
        }
    }

    // Handle File Upload
    if (isset($_FILES['steno_csv_file']) && check_admin_referer('thc_steno_upload_verify')) {
        $uploaded = $_FILES['steno_csv_file'];
        if (!empty($uploaded['tmp_name']) && is_uploaded_file($uploaded['tmp_name'])) {
            $ext = strtolower(pathinfo($uploaded['name'], PATHINFO_EXTENSION));
            if ($ext !== 'csv') {
                $error = "Uploaded file must be a valid .csv file.";
            } else {
                $res = thehinduclub_import_steno_passages_csv($uploaded['tmp_name']);
                if ($res['success']) {
                    $message = "CSV imported successfully! {$res['imported']} new passages created, {$res['updated']} updated.";
                    if (!empty($res['errors'])) {
                        $message .= " (" . count($res['errors']) . " row notices).";
                    }
                } else {
                    $error = $res['error'] ?? 'CSV parsing failed.';
                }
            }
        } else {
            $error = "No CSV file selected for upload.";
        }
    }

    ?>
    <div class="wrap">
        <h1 style="display:flex; align-items:center; gap:8px;">
            <span class="dashicons dashicons-microphone" style="font-size:30px; width:30px; height:30px;"></span>
            Stenographer Passage CSV Importer &amp; Seeder (P3-2)
        </h1>
        <p style="color:#64748b; font-size:14px;">
            Import competitive exam dictation passages into the <code>steno_passage</code> repository. Requires columns: <code>title, text, language, difficulty, exam</code>.
        </p>

        <?php if (!empty($message)): ?>
            <div class="notice notice-success is-dismissible" style="border-left-color:#046A38;"><p><strong><?php echo esc_html($message); ?></strong></p></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="notice notice-error is-dismissible"><p><strong><?php echo esc_html($error); ?></strong></p></div>
        <?php endif; ?>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; max-width:1100px; margin-top:20px;">
            <!-- Box 1: One-Click Official Seed -->
            <div style="background:#fff; border:1px solid #cbd5e1; border-radius:10px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin-top:0; color:#0A192F;">🌟 Seed Official 13 Passages (Hindi &amp; English)</h3>
                <p style="color:#475569; font-size:13px; line-height:1.5;">
                    Populates the database with the pre-bundled 3 free and 10 paid examination passages from <code>data/steno_passages_seed.csv</code>.
                </p>
                <form method="post">
                    <?php wp_nonce_field('thc_steno_seed_verify'); ?>
                    <input type="hidden" name="thc_steno_seed_action" value="1">
                    <button type="submit" class="button button-primary" style="background:#046A38; border-color:#046A38;">
                        Seed Official Passages
                    </button>
                </form>
            </div>

            <!-- Box 2: Custom CSV Upload -->
            <div style="background:#fff; border:1px solid #cbd5e1; border-radius:10px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
                <h3 style="margin-top:0; color:#0A192F;">📤 Upload Custom CSV File</h3>
                <p style="color:#475569; font-size:13px; line-height:1.5;">
                    Format: <code>title, text, language, difficulty, exam</code> (comma separated, text enclosed in quotes).
                </p>
                <form method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('thc_steno_upload_verify'); ?>
                    <p>
                        <input type="file" name="steno_csv_file" accept=".csv" required>
                    </p>
                    <p>
                        <button type="submit" class="button button-secondary">
                            Upload and Import CSV
                        </button>
                    </p>
                </form>
            </div>
        </div>
    </div>
    <?php
}

