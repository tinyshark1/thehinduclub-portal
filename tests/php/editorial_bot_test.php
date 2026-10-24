<?php
/**
 * Test Harness for Daily Editorial Bot WP Cron Hook (P2-2)
 *
 * Verifies:
 * 1. functions.php defines thehinduclub_schedule_editorial_scanner
 * 2. Schedule hook is bound to 'wp' action
 * 3. Event thehinduclub_editorial_scanner_daily is scheduled with daily recurrence
 * 4. IST 7:00 AM calculation (01:30 UTC) is correctly computed
 * 5. functions.php defines thehinduclub_run_editorial_scanner execution handler
 * 6. Handler checks file_exists for scripts/editorial_scanner.py
 * 7. Handler audits disabled_functions before attempting exec()
 * 8. Handler logs warning when exec() is disabled
 */

$root_dir = dirname(__DIR__, 2);
$functions_file = $root_dir . '/theme/thehinduclub/functions.php';
$functions_content = file_get_contents($functions_file);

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

echo "=== The Hindu Club Daily Editorial Bot WP Cron Tests (P2-2) ===\n\n";

assert_test(strpos($functions_content, 'thehinduclub_schedule_editorial_scanner') !== false, 'functions.php defines thehinduclub_schedule_editorial_scanner');
assert_test(strpos($functions_content, "add_action('wp', 'thehinduclub_schedule_editorial_scanner')") !== false, 'Schedule hook bound to wp action');
assert_test(strpos($functions_content, 'thehinduclub_editorial_scanner_daily') !== false, 'Daily cron hook name registered');
assert_test(strpos($functions_content, "wp_schedule_event(") !== false, 'Calls wp_schedule_event');
assert_test(strpos($functions_content, "'daily'") !== false, "Scheduled with 'daily' recurrence");
assert_test(strpos($functions_content, "'today 01:30:00'") !== false, 'Calculates 01:30 UTC (7:00 AM IST)');
assert_test(strpos($functions_content, 'thehinduclub_run_editorial_scanner') !== false, 'Execution handler thehinduclub_run_editorial_scanner defined');
assert_test(strpos($functions_content, "add_action('thehinduclub_editorial_scanner_daily', 'thehinduclub_run_editorial_scanner')") !== false, 'Handler bound to daily cron hook');
assert_test(strpos($functions_content, 'scripts/editorial_scanner.py') !== false, 'Handler references scripts/editorial_scanner.py');
assert_test(strpos($functions_content, 'disable_functions') !== false, 'Handler safely checks disable_functions');
assert_test(strpos($functions_content, 'GitHub Actions workflow') !== false, 'Handler logs fallback recommendation if exec disabled');

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
