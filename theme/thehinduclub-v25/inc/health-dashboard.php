<?php
/**
 * The Hindu Club — Autonomous Engine Health Dashboard (P2-6)
 *
 * Registers WP Admin Submenu under Tools > THC Health ('tools.php?page=thc-health').
 * Displays:
 * - Last bot run time and status (PASS/FAIL)
 * - Autonomous engine health metrics
 * - Emergency Kill Switch status (scratch/kill_switch.txt)
 * - Last 10 autonomous incidents (scratch/autonomous_incidents.json)
 * - Last 10 bot run executions (scratch/health_report.json)
 * - Capability restricted to manage_options (Administrator only)
 *
 * @package TheHinduClub
 * @version 2.2.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Resolve absolute path to a file inside the repository scratch/ directory
 *
 * @param string $filename
 * @return string Path if found or primary candidate path
 */
function thehinduclub_get_health_file_path($filename) {
    $candidates = array(
        dirname(__DIR__, 3) . '/scratch/' . $filename,
        dirname(__DIR__, 2) . '/scratch/' . $filename,
        ABSPATH . 'scratch/' . $filename,
        dirname(ABSPATH) . '/scratch/' . $filename,
        getcwd() . '/scratch/' . $filename,
    );

    foreach ($candidates as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }

    // Default to the repository root scratch directory
    return dirname(__DIR__, 3) . '/scratch/' . $filename;
}

/**
 * Retrieve and parse health reports from scratch/health_report.json
 *
 * @return array
 */
function thehinduclub_get_health_report_data() {
    $path = thehinduclub_get_health_file_path('health_report.json');
    if (!file_exists($path)) {
        return array();
    }

    $raw = @file_get_contents($path);
    if (empty($raw)) {
        return array();
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : array();
}

/**
 * Retrieve and parse autonomous incidents from scratch/autonomous_incidents.json
 *
 * @param int $limit Maximum number of latest incidents to return
 * @return array
 */
function thehinduclub_get_autonomous_incidents_data($limit = 10) {
    $path = thehinduclub_get_health_file_path('autonomous_incidents.json');
    if (!file_exists($path)) {
        return array();
    }

    $raw = @file_get_contents($path);
    if (empty($raw)) {
        return array();
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return array();
    }

    // Reverse to display newest first
    $reversed = array_reverse($data);
    return array_slice($reversed, 0, $limit);
}

/**
 * Check if the autonomous emergency kill switch is currently active
 *
 * @return bool
 */
function thehinduclub_is_kill_switch_active() {
    $path = thehinduclub_get_health_file_path('kill_switch.txt');
    return file_exists($path);
}

/**
 * Register Admin Menu Subpage: Tools > THC Health
 */
function thehinduclub_register_health_admin_page() {
    add_submenu_page(
        'tools.php',
        __('THC Autonomous Engine Health', 'thehinduclub-v25'),
        __('THC Health', 'thehinduclub-v25'),
        'manage_options',
        'thc-health',
        'thehinduclub_render_health_admin_page'
    );
}
add_action('admin_menu', 'thehinduclub_register_health_admin_page');

/**
 * Render THC Health Admin Dashboard Page
 */
function thehinduclub_render_health_admin_page() {
    if (!current_user_can('manage_options')) {
        wp_die(
            esc_html__('Access Denied: You do not have sufficient permissions to access the Autonomous Engine Health Dashboard.', 'thehinduclub-v25'),
            esc_html__('Unauthorized', 'thehinduclub-v25'),
            array('response' => 403)
        );
    }

    $reports = thehinduclub_get_health_report_data();
    $incidents = thehinduclub_get_autonomous_incidents_data(10);
    $is_killed = thehinduclub_is_kill_switch_active();

    // Latest Run Summary
    $latest_run = !empty($reports) ? end($reports) : null;
    $total_runs = count($reports);

    $last_run_time = 'No executions recorded yet';
    $last_status   = 'UNKNOWN';
    $last_bot      = 'N/A';
    $last_model    = 'N/A';
    $last_attempt  = 1;
    $last_details  = '';

    if ($latest_run) {
        $last_run_time = $latest_run['timestamp'] ?? 'Unknown';
        if (strtotime($last_run_time)) {
            $last_run_time = date_i18n('d M Y, h:i:s A (T)', strtotime($last_run_time));
        }
        $last_status  = strtoupper($latest_run['status'] ?? ($latest_run['wp_status'] ?? 'UNKNOWN'));
        $last_bot     = $latest_run['bot'] ?? 'editorial_scanner';
        $last_model   = $latest_run['model'] ?? 'claude-3-5-haiku-20241022';
        $last_attempt = $latest_run['attempt'] ?? 1;

        if (isset($latest_run['headlines_analyzed'])) {
            $last_details = "Analyzed " . intval($latest_run['headlines_analyzed']) . " headlines &bull; Draft: " . esc_html($latest_run['post_title'] ?? '');
        } elseif (isset($latest_run['issues']) && is_array($latest_run['issues'])) {
            $last_details = implode('; ', array_slice($latest_run['issues'], 0, 2));
        }
    }

    $is_passing = in_array($last_status, array('PASS', 'OK', 'SUCCESS', 'REACHABLE'));
    ?>
    <div class="wrap thc-health-wrap" style="max-width: 1200px;">
        <h1 class="wp-heading-inline" style="font-family: Georgia, serif; font-weight: bold; color: #046A38; display: flex; align-items: center; gap: 8px;">
            <span class="dashicons dashicons-heart" style="font-size: 32px; width: 32px; height: 32px; color: #046A38;"></span>
            <span>The Hindu Club &mdash; Autonomous Engine Health</span>
        </h1>
        <hr class="wp-header-end">

        <!-- Kill Switch Alert Banner -->
        <?php if ($is_killed): ?>
            <div class="notice notice-error" style="border-left-color: #d63638; background: #fff5f5; padding: 12px 16px; margin: 16px 0;">
                <p style="font-weight: bold; margin: 0; color: #d63638; font-size: 14px;">
                    ⚠️ EMERGENCY KILL SWITCH ACTIVE (<code>scratch/kill_switch.txt</code>)
                </p>
                <p style="margin: 4px 0 0 0; font-size: 12px; color: #646970;">
                    All autonomous publishing cycles and web scrapers are suspended. Remove or rename <code>scratch/kill_switch.txt</code> to resume autonomous runs.
                </p>
            </div>
        <?php else: ?>
            <div class="notice notice-success inline" style="border-left-color: #046A38; background: #f0fdf4; padding: 10px 16px; margin: 16px 0;">
                <p style="font-weight: 600; margin: 0; color: #046A38; font-size: 13px;">
                    🟢 Engine Active: Autonomous daily cron and editorial scanner are armed and operational.
                </p>
            </div>
        <?php endif; ?>

        <!-- Health Metrics Summary Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin: 20px 0;">
            
            <!-- Card 1: Last Run Status -->
            <div class="card" style="margin: 0; padding: 18px; border-top: 4px solid <?php echo $is_passing ? '#046A38' : '#d63638'; ?>; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #646970; letter-spacing: 0.5px;">Last Execution Status</div>
                <div style="margin-top: 8px; display: flex; align-items: center; gap: 8px;">
                    <span style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: <?php echo $is_passing ? '#046A38' : '#d63638'; ?>;"></span>
                    <strong style="font-size: 22px; color: <?php echo $is_passing ? '#046A38' : '#d63638'; ?>; font-family: monospace;">
                        <?php echo esc_html($last_status); ?>
                    </strong>
                </div>
                <div style="font-size: 12px; color: #646970; margin-top: 6px;">
                    Attempt: <?php echo esc_html($last_attempt); ?> &bull; Bot: <code><?php echo esc_html($last_bot); ?></code>
                </div>
            </div>

            <!-- Card 2: Last Run Time -->
            <div class="card" style="margin: 0; padding: 18px; border-top: 4px solid #1e40af; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #646970; letter-spacing: 0.5px;">Last Run Time</div>
                <div style="font-size: 15px; font-weight: bold; color: #1e293b; margin-top: 8px; font-family: monospace;">
                    <?php echo esc_html($last_run_time); ?>
                </div>
                <div style="font-size: 12px; color: #646970; margin-top: 6px;">
                    AI Engine: <code><?php echo esc_html($last_model); ?></code>
                </div>
            </div>

            <!-- Card 3: Execution History Total -->
            <div class="card" style="margin: 0; padding: 18px; border-top: 4px solid #f59e0b; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #646970; letter-spacing: 0.5px;">Rolling Health History</div>
                <div style="font-size: 22px; font-weight: bold; color: #1e293b; margin-top: 8px; font-family: monospace;">
                    <?php echo intval($total_runs); ?> Runs Logged
                </div>
                <div style="font-size: 12px; color: #646970; margin-top: 6px;">
                    Retaining last 30 execution audits
                </div>
            </div>

            <!-- Card 4: Incidents Recorded -->
            <div class="card" style="margin: 0; padding: 18px; border-top: 4px solid <?php echo empty($incidents) ? '#046A38' : '#e11d48'; ?>; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; color: #646970; letter-spacing: 0.5px;">Active Autonomous Incidents</div>
                <div style="font-size: 22px; font-weight: bold; color: <?php echo empty($incidents) ? '#046A38' : '#e11d48'; ?>; margin-top: 8px; font-family: monospace;">
                    <?php echo count($incidents); ?> In Log
                </div>
                <div style="font-size: 12px; color: #646970; margin-top: 6px;">
                    <?php echo empty($incidents) ? 'Zero failures detected' : 'Requires administrative review below'; ?>
                </div>
            </div>

        </div>

        <!-- SECTION: AUTONOMOUS INCIDENTS (LAST 10) -->
        <div style="margin: 30px 0 20px 0;">
            <h2 style="font-size: 16px; font-weight: bold; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-warning" style="color: <?php echo empty($incidents) ? '#046A38' : '#d63638'; ?>;"></span>
                <span>Autonomous Incidents (Last 10 Logged)</span>
            </h2>

            <?php if (empty($incidents)): ?>
                <div style="background: #ffffff; border: 1px solid #c3c4c7; border-radius: 6px; padding: 24px; text-align: center;">
                    <div style="font-size: 28px; margin-bottom: 6px;">🛡️</div>
                    <strong style="color: #046A38; font-size: 14px; display: block;">Zero Autonomous Incidents Recorded</strong>
                    <span style="font-size: 12px; color: #646970;">All bot scrapers, AI failovers, and REST draft dispatch systems are running cleanly without uncaught exceptions.</span>
                </div>
            <?php else: ?>
                <table class="wp-list-table widefat striped table-view-list" style="border-radius: 6px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th style="width: 180px; font-weight: 700;">Timestamp (IST)</th>
                            <th style="width: 140px; font-weight: 700;">Component</th>
                            <th style="width: 80px; font-weight: 700;">Attempt</th>
                            <th style="font-weight: 700;">Error &amp; Stack Trace</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($incidents as $idx => $inc): 
                            $inc_time = $inc['timestamp'] ?? 'N/A';
                            if (strtotime($inc_time)) {
                                $inc_time = date_i18n('d M Y, h:i A', strtotime($inc_time));
                            }
                            $component = $inc['component'] ?? 'unknown';
                            $attempt   = $inc['attempt'] ?? 1;
                            $error_msg = $inc['error'] ?? 'Unspecified runtime exception';
                            $trace     = $inc['traceback'] ?? '';
                        ?>
                            <tr>
                                <td style="font-family: monospace; font-size: 12px;">
                                    <?php echo esc_html($inc_time); ?>
                                </td>
                                <td>
                                    <span class="badge" style="background: #f1f5f9; color: #334155; padding: 2px 6px; border-radius: 4px; font-family: monospace; font-size: 11px;">
                                        <?php echo esc_html($component); ?>
                                    </span>
                                </td>
                                <td style="font-family: monospace; font-size: 12px;">
                                    #<?php echo esc_html($attempt); ?>
                                </td>
                                <td>
                                    <strong style="color: #d63638; display: block; font-size: 13px;">
                                        <?php echo esc_html($error_msg); ?>
                                    </strong>
                                    <?php if (!empty($trace)): ?>
                                        <details style="margin-top: 6px;">
                                            <summary style="cursor: pointer; font-size: 11px; color: #1e40af; font-family: monospace;">
                                                View Complete Traceback &darr;
                                            </summary>
                                            <pre style="background: #0f172a; color: #f8fafc; padding: 10px; border-radius: 4px; font-size: 11px; line-height: 1.4; overflow-x: auto; margin-top: 6px; max-height: 200px;"><?php echo esc_html($trace); ?></pre>
                                        </details>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- SECTION: RECENT BOT RUNS (LAST 10) -->
        <div style="margin: 30px 0 20px 0;">
            <h2 style="font-size: 16px; font-weight: bold; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                <span class="dashicons dashicons-chart-line" style="color: #046A38;"></span>
                <span>Recent Execution History (Last 10 Runs)</span>
            </h2>

            <?php if (empty($reports)): ?>
                <div style="background: #ffffff; border: 1px solid #c3c4c7; border-radius: 6px; padding: 20px; text-align: center; color: #646970;">
                    No execution reports recorded yet in <code>scratch/health_report.json</code>.
                </div>
            <?php else: 
                $recent_runs = array_slice(array_reverse($reports), 0, 10);
            ?>
                <table class="wp-list-table widefat striped table-view-list" style="border-radius: 6px; overflow: hidden;">
                    <thead>
                        <tr>
                            <th style="width: 180px; font-weight: 700;">Timestamp</th>
                            <th style="width: 140px; font-weight: 700;">Bot Name</th>
                            <th style="width: 90px; font-weight: 700;">Status</th>
                            <th style="width: 120px; font-weight: 700;">Model</th>
                            <th style="font-weight: 700;">Execution Summary</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_runs as $run): 
                            $r_time = $run['timestamp'] ?? 'N/A';
                            if (strtotime($r_time)) {
                                $r_time = date_i18n('d M Y, h:i A', strtotime($r_time));
                            }
                            $r_bot    = $run['bot'] ?? 'editorial_scanner';
                            $r_status = strtoupper($run['status'] ?? ($run['wp_status'] ?? 'UNKNOWN'));
                            $r_model  = $run['model'] ?? 'claude-3-5-haiku-20241022';
                            $r_pass   = in_array($r_status, array('PASS', 'OK', 'SUCCESS', 'REACHABLE'));

                            $summary = '';
                            if (isset($run['headlines_analyzed'])) {
                                $summary = "Analyzed " . intval($run['headlines_analyzed']) . " headlines &bull; Draft: " . esc_html($run['post_title'] ?? '');
                            } elseif (isset($run['issues']) && is_array($run['issues'])) {
                                $summary = esc_html(implode('; ', array_slice($run['issues'], 0, 2)));
                            } else {
                                $summary = "Attempt " . intval($run['attempt'] ?? 1);
                            }
                        ?>
                            <tr>
                                <td style="font-family: monospace; font-size: 12px;"><?php echo esc_html($r_time); ?></td>
                                <td><code><?php echo esc_html($r_bot); ?></code></td>
                                <td>
                                    <span style="display: inline-block; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; font-family: monospace; background: <?php echo $r_pass ? '#dcfce7; color: #15803d;' : '#fee2e2; color: #b91c1c;'; ?>">
                                        <?php echo esc_html($r_status); ?>
                                    </span>
                                </td>
                                <td style="font-size: 11px; font-family: monospace;"><?php echo esc_html($r_model); ?></td>
                                <td style="font-size: 12px; color: #475569;"><?php echo $summary; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <div style="margin-top: 24px; padding: 12px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 12px; color: #64748b;">
            💡 <strong>Note:</strong> Data is synchronized directly from local repository files <code>scratch/health_report.json</code> and <code>scratch/autonomous_incidents.json</code>.
        </div>
    </div>
    <?php
}
