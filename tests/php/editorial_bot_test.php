<?php
/**
 * Test Harness for Daily Editorial Bot Dispatch & Scheduling Architecture (P2-2)
 *
 * Verifies:
 * 1. functions.php does NOT contain WP-cron exec (removed for shared hosting reliability)
 * 2. .github/workflows/daily_editorial_scanner.yml exists
 * 3. Workflow defines schedule cron: '30 1 * * *' (7:00 AM IST / 01:30 UTC)
 * 4. Workflow injects required repo secrets (CLAUDE_API_KEY / ANTHROPIC_API_KEY, WP_USERNAME, WP_APP_PASSWORD)
 * 5. Workflow executes scripts/editorial_scanner.py
 * 6. scripts/editorial_scanner.py file exists
 */

$root_dir = dirname(__DIR__, 2);
$functions_file = $root_dir . '/theme/thehinduclub-v25/functions.php';
$functions_content = file_get_contents($functions_file);

$workflow_file = $root_dir . '/.github/workflows/daily_editorial_scanner.yml';
$workflow_exists = file_exists($workflow_file);
$workflow_content = $workflow_exists ? file_get_contents($workflow_file) : '';

$script_file = $root_dir . '/scripts/editorial_scanner.py';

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

echo "=== The Hindu Club Daily Editorial Bot Architecture Tests (P2-2) ===\n\n";

// functions.php cleanliness (no fragile WP-cron exec on shared hosting)
assert_test(strpos($functions_content, 'thehinduclub_schedule_editorial_scanner') === false, 'functions.php does NOT contain thehinduclub_schedule_editorial_scanner');
assert_test(strpos($functions_content, 'thehinduclub_run_editorial_scanner') === false, 'functions.php does NOT contain thehinduclub_run_editorial_scanner');

// GitHub Actions Workflow scheduling & secrets
assert_test($workflow_exists, '.github/workflows/daily_editorial_scanner.yml exists');
assert_test(strpos($workflow_content, "'30 1 * * *'") !== false, "Workflow defines cron: '30 1 * * *' (7:00 AM IST / 01:30 UTC)");
assert_test(strpos($workflow_content, 'CLAUDE_API_KEY') !== false, 'Workflow injects CLAUDE_API_KEY secret');
assert_test(strpos($workflow_content, 'WP_USERNAME') !== false, 'Workflow injects WP_USERNAME secret');
assert_test(strpos($workflow_content, 'WP_APP_PASSWORD') !== false, 'Workflow injects WP_APP_PASSWORD secret');
assert_test(strpos($workflow_content, 'scripts/editorial_scanner.py') !== false, 'Workflow executes scripts/editorial_scanner.py');

// Python scanner script existence
assert_test(file_exists($script_file), 'scripts/editorial_scanner.py exists');

echo "\nSummary: $passed passed, $failed failed.\n";
if ($failed > 0) {
    exit(1);
}
exit(0);
