<?php
/**
 * Standalone Test Harness for THC Health Dashboard (P2-6)
 *
 * Verifies:
 * 1. Submenu page registered under 'tools.php' with slug 'thc-health' and capability 'manage_options'
 * 2. Access control: non-admin users without 'manage_options' are denied with wp_die (403)
 * 3. Health report reader parses scratch/health_report.json correctly
 * 4. Autonomous incidents reader parses scratch/autonomous_incidents.json and caps at 10 items
 * 5. Kill switch detector correctly identifies presence/absence of scratch/kill_switch.txt
 * 6. Admin dashboard output contains last bot run time, pass/fail status, and incident reports
 * 7. functions.php requires inc/health-dashboard.php
 */

define('ABSPATH', __DIR__ . '/../../');

$GLOBALS['wp_submenus'] = array();
$GLOBALS['wp_actions']  = array();
$GLOBALS['current_user_caps'] = array();
$GLOBALS['wp_die_called'] = false;
$GLOBALS['wp_die_status'] = null;

function add_action($tag, $callback, $priority = 10, $accepted_args = 1) {
    $GLOBALS['wp_actions'][$tag][] = $callback;
}

function _x($text, $context, $domain = 'default') {
    return $text;
}

function __($text, $domain = 'default') {
    return $text;
}

function esc_html__($text, $domain = 'default') {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function esc_html($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function esc_attr($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

function current_user_can($cap) {
    return !empty($GLOBALS['current_user_caps'][$cap]);
}

function date_i18n($format, $timestamp) {
    return date($format, $timestamp);
}

function wp_die($message = '', $title = '', $args = array()) {
    $GLOBALS['wp_die_called'] = true;
    $GLOBALS['wp_die_status'] = $args['response'] ?? 500;
    throw new Exception("WP_DIE: " . $message);
}

function add_submenu_page($parent_slug, $page_title, $menu_title, $capability, $menu_slug, $callback = '') {
    $GLOBALS['wp_submenus'][] = array(
        'parent_slug' => $parent_slug,
        'page_title'  => $page_title,
        'menu_title'  => $menu_title,
        'capability'  => $capability,
        'menu_slug'   => $menu_slug,
        'callback'    => $callback,
    );
    return true;
}

// Load health-dashboard.php
require_once __DIR__ . '/../../theme/thehinduclub-v25/inc/health-dashboard.php';

// Test harness
$assertions = 0;
function assert_true($condition, $message) {
    global $assertions;
    $assertions++;
    if (!$condition) {
        echo "FAIL: $message\n";
        exit(1);
    }
    echo "PASS: $message\n";
}

// 1. Verify admin menu registration
thehinduclub_register_health_admin_page();
assert_true(count($GLOBALS['wp_submenus']) === 1, "Submenu page registered in WordPress");
$menu = $GLOBALS['wp_submenus'][0];
assert_true($menu['parent_slug'] === 'tools.php', "Registered under parent 'tools.php'");
assert_true($menu['menu_slug'] === 'thc-health', "Registered with slug 'thc-health' (tools.php?page=thc-health)");
assert_true($menu['capability'] === 'manage_options', "Capability is strictly 'manage_options' (admin-only)");
assert_true($menu['menu_title'] === 'THC Health', "Menu title is 'THC Health'");
assert_true($menu['callback'] === 'thehinduclub_render_health_admin_page', "Callback is 'thehinduclub_render_health_admin_page'");

// 2. Verify Access Control (Unauthorized access denied)
$GLOBALS['current_user_caps'] = array(); // Non-admin (no manage_options)
$GLOBALS['wp_die_called'] = false;
$GLOBALS['wp_die_status'] = null;

try {
    thehinduclub_render_health_admin_page();
    assert_true(false, "Non-admin access must throw wp_die");
} catch (Exception $e) {
    assert_true($GLOBALS['wp_die_called'] === true, "wp_die called for user without manage_options");
    assert_true($GLOBALS['wp_die_status'] === 403, "wp_die response code is HTTP 403 Forbidden");
}

// 3. Verify Health Report Data Retrieval
$reports = thehinduclub_get_health_report_data();
assert_true(is_array($reports), "Health report data returned as array");
assert_true(count($reports) > 0, "Health report has recorded runs from scratch/health_report.json");
$last_report = end($reports);
assert_true(isset($last_report['timestamp']), "Health report entry contains timestamp");
assert_true(isset($last_report['status']) || isset($last_report['wp_status']), "Health report entry contains status");

// 4. Verify Autonomous Incidents Data Retrieval
$incidents = thehinduclub_get_autonomous_incidents_data(10);
assert_true(is_array($incidents), "Autonomous incidents returned as array");
assert_true(count($incidents) <= 10, "Autonomous incidents list capped at 10 items");
if (!empty($incidents)) {
    assert_true(isset($incidents[0]['error']), "Incident record contains error message");
    assert_true(isset($incidents[0]['component']), "Incident record contains component name");
    assert_true(isset($incidents[0]['timestamp']), "Incident record contains timestamp");
}

// 5. Verify Kill Switch Detection
$kill_switch_file = thehinduclub_get_health_file_path('kill_switch.txt');
if (file_exists($kill_switch_file)) {
    unlink($kill_switch_file);
}
assert_true(thehinduclub_is_kill_switch_active() === false, "Kill switch correctly reports inactive when file is absent");

// Create temporary kill switch
file_put_contents($kill_switch_file, "KILL");
assert_true(thehinduclub_is_kill_switch_active() === true, "Kill switch correctly reports active when file exists");

// 6. Verify Dashboard Output Rendering for Administrator
$GLOBALS['current_user_caps'] = array('manage_options' => true); // Admin user
ob_start();
thehinduclub_render_health_admin_page();
$output_with_kill = ob_get_clean();

assert_true(strpos($output_with_kill, 'EMERGENCY KILL SWITCH ACTIVE') !== false, "Dashboard renders kill switch banner when active");
assert_true(strpos($output_with_kill, 'The Hindu Club') !== false, "Dashboard renders title header");
assert_true(strpos($output_with_kill, 'Last Execution Status') !== false, "Dashboard renders Last Execution Status card");
assert_true(strpos($output_with_kill, 'Last Run Time') !== false, "Dashboard renders Last Run Time card");
assert_true(strpos($output_with_kill, 'Autonomous Incidents') !== false, "Dashboard renders Autonomous Incidents section");
assert_true(strpos($output_with_kill, 'Recent Execution History') !== false, "Dashboard renders Recent Execution History section");

// Clean up temporary kill switch
if (file_exists($kill_switch_file)) {
    unlink($kill_switch_file);
}
assert_true(thehinduclub_is_kill_switch_active() === false, "Kill switch cleanly removed after test");

ob_start();
thehinduclub_render_health_admin_page();
$output_without_kill = ob_get_clean();
assert_true(strpos($output_without_kill, 'Engine Active') !== false, "Dashboard displays Engine Active notice when kill switch is absent");

// 7. Verify functions.php Integration & Hardening
$functions_code = file_get_contents(__DIR__ . '/../../theme/thehinduclub-v25/functions.php');
assert_true(strpos($functions_code, 'inc/health-dashboard.php') !== false, "functions.php requires inc/health-dashboard.php");

$dashboard_code = file_get_contents(__DIR__ . '/../../theme/thehinduclub-v25/inc/health-dashboard.php');
assert_true(strpos($dashboard_code, "'UNKNOWN'") !== false, "health-dashboard.php defaults missing status to UNKNOWN");
assert_true(strpos($dashboard_code, "intval(\$latest_run['headlines_analyzed'])") !== false, "health-dashboard.php uses intval() on latest headlines_analyzed");
assert_true(strpos($dashboard_code, "intval(\$run['headlines_analyzed'])") !== false, "health-dashboard.php uses intval() on run headlines_analyzed");

echo "\nAll $assertions assertions PASSED successfully!\n";
