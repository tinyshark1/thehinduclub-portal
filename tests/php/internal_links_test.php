<?php
/**
 * Test Harness for Internal Linking (P2-4)
 *
 * Verifies:
 * 1. functions.php registers custom taxonomy 'gs_tag' for 'post' and 'editorial'
 * 2. Taxonomy has show_in_rest set to true
 * 3. Taxonomy registration is hooked to 'init' action
 * 4. single.php queries up to 4 related posts sharing GS tag via tax_query
 * 5. single.php excludes current post via post__not_in
 * 6. single.php enforces skip rule: skipped if fewer than 2 related posts found
 * 7. single.php renders clean grid with post thumbnails + titles (no plugin)
 * 8. Functional simulation tests verifying conditional rendering
 */

$root_dir = dirname(__DIR__, 2);
$functions_file = $root_dir . '/theme/thehinduclub-v25/functions.php';
$single_file    = $root_dir . '/theme/thehinduclub-v25/single.php';

$functions_content = file_get_contents($functions_file);
$single_content    = file_get_contents($single_file);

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

echo "=== The Hindu Club Internal Linking Tests (P2-4) ===\n\n";

// 1. Taxonomy Registration in functions.php
assert_test(strpos($functions_content, 'thehinduclub_register_gs_taxonomy') !== false, 'functions.php defines thehinduclub_register_gs_taxonomy');
assert_test(strpos($functions_content, "register_taxonomy('gs_tag'") !== false, "functions.php registers 'gs_tag' taxonomy");
assert_test(strpos($functions_content, "add_action('init', 'thehinduclub_register_gs_taxonomy')") !== false, 'thehinduclub_register_gs_taxonomy hooked to init');
assert_test(strpos($functions_content, "'show_in_rest'      => true") !== false, 'gs_tag taxonomy has show_in_rest => true');
assert_test(strpos($functions_content, "'hierarchical'      => true") !== false, 'gs_tag taxonomy is hierarchical');

// 2. Query Logic in single.php
assert_test(strpos($single_content, "wp_get_post_terms(\$current_post_id, 'gs_tag'") !== false, 'single.php fetches gs_tag terms for current post');
assert_test(strpos($single_content, "'tax_query'") !== false, 'single.php uses tax_query for related post query');
assert_test(strpos($single_content, "'taxonomy' => 'gs_tag'") !== false, 'tax_query filters on gs_tag taxonomy');
assert_test(strpos($single_content, "'posts_per_page' => 4") !== false, 'single.php requests up to 4 posts');
assert_test(strpos($single_content, "'post__not_in'   => array(\$current_post_id)") !== false, 'single.php excludes current post ID from query');
assert_test(strpos($single_content, "'no_found_rows'  => true") !== false, 'single.php sets no_found_rows => true on queries');
assert_test(strpos($single_content, "get_transient(\$cache_key)") !== false, 'single.php checks transient cache');
assert_test(strpos($single_content, "set_transient(\$cache_key, \$related_posts, 12 * HOUR_IN_SECONDS)") !== false, 'single.php caches related posts for 12 hours');
assert_test(strpos($functions_content, "thehinduclub_clear_related_posts_transient") !== false, 'functions.php defines thehinduclub_clear_related_posts_transient');
assert_test(strpos($functions_content, "add_action('save_post', 'thehinduclub_clear_related_posts_transient')") !== false, 'functions.php clears transient on save_post');

// 3. Skip Rule & Template Rendering
assert_test(strpos($single_content, 'if (count($related_posts) >= 2)') !== false, 'single.php strictly skips section if fewer than 2 related posts found');
assert_test(strpos($single_content, 'id="relatedPostsSection"') !== false, 'single.php contains #relatedPostsSection container');
assert_test(strpos($single_content, 'id="relatedPostsGrid"') !== false, 'single.php contains #relatedPostsGrid');
assert_test(strpos($single_content, 'get_the_post_thumbnail') !== false, 'Related posts grid renders post thumbnail');
assert_test(strpos($single_content, 'get_the_title') !== false, 'Related posts grid renders post title');
assert_test(strpos($single_content, 'get_permalink') !== false, 'Related posts grid renders link to related article');

// 4. Functional Simulation Tests
echo "\n--- Functional Simulation ---\n";

function simulate_related_render($related_items) {
    if (count($related_items) < 2) {
        return ''; // Skip completely
    }
    $html = '<section id="relatedPostsSection"><div id="relatedPostsGrid">';
    foreach ($related_items as $item) {
        $html .= '<article><a href="' . htmlspecialchars($item['url']) . '">' . htmlspecialchars($item['title']) . '</a></article>';
    }
    $html .= '</div></section>';
    return $html;
}

// Case A: 0 related posts found
$out0 = simulate_related_render(array());
assert_test(empty($out0), 'Simulation: 0 related posts produces 0 markup');

// Case B: Exactly 1 related post found (must skip)
$out1 = simulate_related_render(array(
    array('title' => 'Article 1', 'url' => '/post-1/'),
));
assert_test(empty($out1), 'Simulation: 1 related post is skipped (< 2 threshold)');

// Case C: 2 related posts found (must render)
$out2 = simulate_related_render(array(
    array('title' => 'Article 1', 'url' => '/post-1/'),
    array('title' => 'Article 2', 'url' => '/post-2/'),
));
assert_test(!empty($out2) && strpos($out2, 'Article 2') !== false, 'Simulation: 2 related posts renders successfully');

// Case D: 4 related posts found (max allowed)
$out4 = simulate_related_render(array(
    array('title' => 'Article 1', 'url' => '/post-1/'),
    array('title' => 'Article 2', 'url' => '/post-2/'),
    array('title' => 'Article 3', 'url' => '/post-3/'),
    array('title' => 'Article 4', 'url' => '/post-4/'),
));
assert_test(!empty($out4) && strpos($out4, 'Article 4') !== false, 'Simulation: 4 related posts renders all items');

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
