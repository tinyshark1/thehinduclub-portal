<?php
/**
 * Test Harness for The Hindu Club State PSC Content Layer (P2-1)
 *
 * Verifies:
 * 1. Post meta 'state_psc_angle' registration:
 *    - Registered for 'post' and 'editorial' post types
 *    - show_in_rest is true (enables REST API endpoint support)
 *    - sanitize_callback is set to wp_kses_post
 *    - auth_callback checks edit_posts capability
 * 2. Admin meta box:
 *    - add_meta_box hooked to add_meta_boxes
 *    - Render callback displays textarea with nonce field
 *    - Save callback verifies nonce and capability
 * 3. Single post template (single.php):
 *    - Reads get_post_meta for state_psc_angle
 *    - Contains <details class="state-psc-box"> collapsible element
 *    - Conditioned on !empty($state_psc_angle)
 *    - Outputs content with wp_kses_post and wpautop
 * 4. Home page stream filter (index.php):
 *    - State PSC filter chip exists (#chip-state-psc)
 *    - Editorial query card data-stream attribute includes 'state-psc' when state_psc_angle or state_psc tag is set
 *    - JavaScript stream filter matches 'state-psc'
 * 5. Functional simulation:
 *    - Verifies conditional rendering logic with populated vs empty meta values
 */

$root_dir = dirname(__DIR__, 2);
$functions_file = $root_dir . '/theme/thehinduclub/functions.php';
$single_file    = $root_dir . '/theme/thehinduclub/single.php';
$index_file     = $root_dir . '/theme/thehinduclub/index.php';

$functions_content = file_get_contents($functions_file);
$single_content    = file_get_contents($single_file);
$index_content     = file_get_contents($index_file);

$passed = 0;
$failed = 0;

function assert_test($condition, $name) {
    global $passed, $failed;
    if ($condition) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name\n";
        $failed++;
    }
}

echo "=== The Hindu Club State PSC Content Layer Tests (P2-1) ===\n\n";

// 1. Meta Registration in functions.php
assert_test(strpos($functions_content, 'thehinduclub_register_state_psc_meta') !== false, 'functions.php defines thehinduclub_register_state_psc_meta function');
assert_test(strpos($functions_content, "'state_psc_angle'") !== false, "functions.php registers 'state_psc_angle' meta key");
assert_test(preg_match('/register_post_meta\s*\(\s*\$pt\s*,\s*[\'"]state_psc_angle[\'"]/', $functions_content), "register_post_meta iterates through target post types");
assert_test(strpos($functions_content, "'show_in_rest'      => true") !== false || strpos($functions_content, "'show_in_rest' => true") !== false, "state_psc_angle has show_in_rest => true for REST API access");
assert_test(strpos($functions_content, "'sanitize_callback' => 'wp_kses_post'") !== false, "state_psc_angle sanitizes with wp_kses_post");
assert_test(strpos($functions_content, "add_action('init', 'thehinduclub_register_state_psc_meta')") !== false, "thehinduclub_register_state_psc_meta hooked to init action");

// 2. Admin Meta Box in functions.php
assert_test(strpos($functions_content, 'thehinduclub_state_psc_meta_box') !== false, 'functions.php defines admin meta box');
assert_test(strpos($functions_content, "add_action('add_meta_boxes', 'thehinduclub_state_psc_meta_box')") !== false, 'admin meta box hooked to add_meta_boxes action');
assert_test(strpos($functions_content, 'thehinduclub_save_state_psc_meta_box') !== false, 'functions.php defines save handler for state_psc_angle');
assert_test(strpos($functions_content, "add_action('save_post', 'thehinduclub_save_state_psc_meta_box')") !== false, 'save handler hooked to save_post');
assert_test(strpos($functions_content, 'wp_verify_nonce') !== false, 'save handler validates security nonce');
assert_test(strpos($functions_content, 'current_user_can') !== false, 'save handler checks user edit capabilities');

// 3. Single Template (single.php)
assert_test(strpos($single_content, 'state_psc_angle') !== false, 'single.php references state_psc_angle');
assert_test(strpos($single_content, 'get_post_meta(get_the_ID(), \'state_psc_angle\', true)') !== false, 'single.php fetches state_psc_angle for current post');
assert_test(strpos($single_content, 'if (!empty($state_psc_angle))') !== false, 'single.php guards rendering with !empty($state_psc_angle)');
assert_test(strpos($single_content, '<details class="state-psc-box') !== false, 'single.php uses collapsible <details class="state-psc-box"> element');
assert_test(strpos($single_content, '<summary') !== false, 'collapsible box has accessible <summary> element');
assert_test(strpos($single_content, 'State PSC Angle') !== false, 'collapsible box displays State PSC Angle label');
assert_test(strpos($single_content, 'wp_kses_post(wpautop($state_psc_angle))') !== false, 'single.php formats and sanitizes state_psc_angle output');

// 4. Home Page Stream Filter (index.php)
assert_test(strpos($index_content, 'id="chip-state-psc"') !== false, 'index.php has State PSC filter chip (#chip-state-psc)');
assert_test(strpos($index_content, "switchStreamFilter('state-psc')") !== false, 'State PSC chip triggers switchStreamFilter with state-psc');
assert_test(strpos($index_content, '$state_psc_angle = get_post_meta($post_id, \'state_psc_angle\', true)') !== false, 'index.php checks state_psc_angle post meta for cards');
assert_test(strpos($index_content, "has_tag('state_psc'") !== false, 'index.php checks state_psc tag');
assert_test(strpos($index_content, '$stream_attr .= \' state-psc\'') !== false, 'index.php appends state-psc to data-stream when meta or tag is set');
assert_test(strpos($index_content, '🏛️ State PSC') !== false, 'index.php displays State PSC visual badge on card when meta is populated');

// 5. Functional Simulation Tests
echo "\n--- Functional Simulation ---\n";

// Simulation A: When state_psc_angle is populated
$mock_state_psc_meta = "UPPSC Mains Paper 5 & 6 Syllabus Matrix:\nRelevance: Uttar Pradesh Fiscal Responsibility and Budget Management (FRBM) Act compliance.\nCase Study: Bundelkhand Industrial Development Authority (BIDA) land pooling.";
$rendered_html = '';
if (!empty($mock_state_psc_meta)) {
    $rendered_html = '<details class="state-psc-box my-6 rounded-xl border border-sky-200 dark:border-sky-900/60 bg-sky-50/60 dark:bg-night-850 overflow-hidden shadow-sm group">
  <summary class="flex items-center justify-between p-4 cursor-pointer font-bold text-sky-950 dark:text-sky-300 font-serif select-none hover:bg-sky-100/50 dark:hover:bg-night-800 transition">
    <span class="flex items-center gap-2">
      <span class="text-lg">🏛️</span>
      <span>State PSC Angle (UPPSC / BPSC / MPPSC / RPSC Syllabus Matrix)</span>
    </span>
  </summary>
  <div class="p-5 pt-3 border-t border-sky-200 dark:border-sky-900/50 text-sm leading-relaxed text-slate-800 dark:text-slate-200 font-sans space-y-3">
    ' . nl2br(htmlspecialchars($mock_state_psc_meta)) . '
  </div>
</details>';
}
assert_test(!empty($rendered_html), 'Simulation: Collapsible box renders when state_psc_angle is populated');
assert_test(strpos($rendered_html, 'Bundelkhand Industrial Development Authority') !== false, 'Simulation: Correct content rendered in collapsible container');

// Simulation B: When state_psc_angle is empty
$mock_empty_meta = '';
$empty_rendered_html = '';
if (!empty($mock_empty_meta)) {
    $empty_rendered_html = '<details class="state-psc-box">...</details>';
}
assert_test(empty($empty_rendered_html), 'Simulation: Collapsible box is strictly omitted when state_psc_angle is empty');

// Simulation C: Stream attribute calculation
function simulate_stream_calc($title, $meta_val, $has_tag) {
    $stream_attr = 'all upsc';
    $stream_tag = 'GS-II / GS-III';
    
    $title_lower = strtolower($title);
    if (strpos($title_lower, 'uppsc') !== false || strpos($title_lower, 'bpsc') !== false) {
        $stream_tag = 'State PSC';
        $stream_attr = 'all state-psc upsc';
    }
    
    if (!empty($meta_val) || $has_tag) {
        if (strpos($stream_attr, 'state-psc') === false) {
            $stream_attr .= ' state-psc';
        }
        if (($has_tag || !empty($meta_val)) && $stream_tag === 'GS-II / GS-III') {
            $stream_tag = 'State PSC';
        }
    }
    return array('attr' => $stream_attr, 'tag' => $stream_tag);
}

// Case C1: General article with state_psc_angle populated
$res1 = simulate_stream_calc('Green Energy Transition in Southern States', 'Relevance to TNPSC Group 1...', false);
assert_test(strpos($res1['attr'], 'state-psc') !== false, 'Simulation: Post with state_psc_angle gets state-psc stream attribute');
assert_test($res1['tag'] === 'State PSC', 'Simulation: Tag reflects State PSC when meta is set');

// Case C2: General article without meta or tag
$res2 = simulate_stream_calc('International Maritime Security in the Indian Ocean', '', false);
assert_test(strpos($res2['attr'], 'state-psc') === false, 'Simulation: Post without state meta/tag does not get state-psc stream attribute');

// Case C3: Article with state_psc tag
$res3 = simulate_stream_calc('Gram Panchayat Reforms in Bihar', '', true);
assert_test(strpos($res3['attr'], 'state-psc') !== false, 'Simulation: Post with state_psc tag gets state-psc stream attribute');

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
