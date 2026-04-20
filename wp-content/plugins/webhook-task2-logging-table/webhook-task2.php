<?php
/**
 * Plugin Name: Task 2 — Webhook Activity UX Improvements
 * Description: Logs webhook activity with refresh, timestamps, and improved UI readability.
 * Version: 2.0
 * Author: Joshua
 */

 // CREATE TABLE
register_activation_hook(__FILE__, 'wlt_create_webhook_logs_table');

function wlt_create_webhook_logs_table() {
    global $wpdb;

    $table_name = $wpdb->prefix . 'webhook_logs';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        status VARCHAR(20) NOT NULL,
        message TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}


// LOG FUNCTION
function wlt_log_webhook_event($status, $message = '') {
    global $wpdb;

    $table = $wpdb->prefix . 'webhook_logs';

    $wpdb->insert($table, [
        'status' => $status,
        'message' => $message,
        'created_at' => current_time('mysql')
    ]);
}

// HEALTH STATUS LOGIC
function wlt_get_webhook_health_status() {
    global $wpdb;

    $table = $wpdb->prefix . 'webhook_logs';
    $recent_time = date('Y-m-d H:i:s', strtotime('-30 seconds'));

    $recent_error = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE status = %s AND created_at >= %s",
            'error',
            $recent_time
        )
    );

    if ($recent_error > 0) return 'error';

    $recent_success = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE status = %s AND created_at >= %s",
            'success',
            $recent_time
        )
    );

    if ($recent_success > 0) return 'healthy';

    return 'no_activity';
}

// ADMIN MENU
add_action('admin_menu', 'wlt_add_test_menu');

function wlt_add_test_menu() {
    add_menu_page(
        'Webhook Logs',
        'Task 2 Webhooks',
        'manage_options',
        'webhook-test',
        'wlt_test_page'
    );
}

//  FETCH LOGS
function wlt_get_logs($limit = 20) {
    global $wpdb;
    $table = $wpdb->prefix . 'webhook_logs';

    return $wpdb->get_results(
        "SELECT * FROM $table ORDER BY created_at DESC LIMIT $limit"
    );
}

//  BADGE STYLE
function wlt_status_badge($status) {
    $map = [
        'success' => '#46b450',
        'error' => '#dc3232',
        'info' => '#00a0d2'
    ];

    $color = $map[$status] ?? '#777';

    return "<span style='
        padding:4px 10px;
        border-radius:12px;
        background:$color;
        color:white;
        font-size:12px;
        font-weight:600;
        text-transform:uppercase;
    '>$status</span>";
}

//  TEST PAGE UI
function wlt_test_page() {

    global $wpdb;

    // HANDLE ACTIONS FIRST
    if (isset($_POST['test_success'])) {
        wlt_log_webhook_event('success', 'Manual success test');
    }

    if (isset($_POST['test_error'])) {
        wlt_log_webhook_event('error', 'Manual error test');
    }

    if (isset($_POST['test_info'])) {
        wlt_log_webhook_event('info', 'Manual info test');
    }

    // REFRESH TIME (updated whenever page reloads or refresh clicked)
    $last_updated = current_time('mysql');

    // STATUS
    $status = wlt_get_webhook_health_status();

    $colors = [
        'healthy' => 'green',
        'error' => 'red',
        'no_activity' => 'gray'
    ];

    $labels = [
        'healthy' => 'Healthy',
        'error' => 'Error',
        'no_activity' => 'No Activity'
    ];

    $logs = wlt_get_logs();

    ?>
    <div class="wrap">
        <h1>Task 2 — Webhook Activity UX Improvements</h1>

        <!-- STATUS -->
        <h2 style="color: <?php echo $colors[$status]; ?>">
            Status: <?php echo $labels[$status]; ?>
        </h2>

        <!-- ACTIONS -->
        <form method="post" style="margin-bottom:15px;">
            <button name="test_success" class="button button-primary">Log Success</button>
            <button name="test_error" class="button button-secondary">Log Error</button>
            <button name="test_info" class="button">Log Info</button>

            <button type="submit" name="refresh" class="button" style="float:right;">
                Refresh
            </button>
        </form>

        <!-- LAST UPDATED -->
        <p style="margin-top:10px; font-style:italic; color:#666;">
            Last updated: <?php echo $last_updated; ?>
        </p>

        <!-- LOG TABLE -->
        <table class="widefat striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status</th>
                    <th>Message</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($logs)) : ?>
                    <?php foreach ($logs as $log) : ?>
                        <tr>
                            <td><?php echo $log->id; ?></td>
                            <td><?php echo wlt_status_badge($log->status); ?></td>
                            <td><?php echo esc_html($log->message); ?></td>
                            <td><?php echo $log->created_at; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4">No logs found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <p style="margin-top:10px; color:#666;">
            Recruiter view: newest logs appear at the top for quick scanning.
        </p>
    </div>
    <?php
}