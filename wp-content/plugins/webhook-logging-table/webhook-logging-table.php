<?php
/**
 * Plugin Name: Task 1 — Webhook Health Status
 * Description: Logs webhook activity and shows health status.
 * Version: 1.0
 * Author: Joshua
 */

// ✅ CREATE TABLE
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

// ✅ LOG FUNCTION
function wlt_log_webhook_event($status, $message = '') {
    global $wpdb;

    $table = $wpdb->prefix . 'webhook_logs';

    $wpdb->insert($table, [
        'status' => $status,
        'message' => $message,
        'created_at' => current_time('mysql')
    ]);
}

// ✅ HEALTH STATUS LOGIC
function wlt_get_webhook_health_status() {
    global $wpdb;

    $table = $wpdb->prefix . 'webhook_logs';
    $recent_time = date('Y-m-d H:i:s', strtotime('-30 seconds'));

    // Check errors first
    $recent_error = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE status = %s AND created_at >= %s",
            'error',
            $recent_time
        )
    );

    if ($recent_error > 0) {
        return 'error';
    }

    // Check success
    $recent_success = $wpdb->get_var(
        $wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE status = %s AND created_at >= %s",
            'success',
            $recent_time
        )
    );

    if ($recent_success > 0) {
        return 'healthy';
    }

    return 'no_activity';
}

// ✅ ADMIN MENU
add_action('admin_menu', 'wlt_add_test_menu');

function wlt_add_test_menu() {
    add_menu_page(
        'Webhook Logs Test',
        'Task 1',
        'manage_options',
        'webhook-test',
        'wlt_test_page'
    );
}

// ✅ TEST PAGE
function wlt_test_page() {

    // 👉 HANDLE BUTTON FIRST (IMPORTANT FIX)
    if (isset($_POST['test_success'])) {
        wlt_log_webhook_event('success', 'Manual success test');
        echo '<div class="notice notice-success"><p>Logged SUCCESS</p></div>';
    }

    if (isset($_POST['test_error'])) {
        wlt_log_webhook_event('error', 'Manual error test');
        echo '<div class="notice notice-error"><p>Logged ERROR</p></div>';
    }

    // 👉 NOW GET UPDATED STATUS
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

    ?>
    <div class="wrap">
        <h1>Webhook Task 1 — Webhook Health Status UI</h1>

        <h2 style="color: <?php echo $colors[$status]; ?>">
            Webhook Status: <?php echo $labels[$status]; ?>
        </h2>

        <form method="post">
            <button name="test_success" class="button button-primary">Log Success</button>
            <button name="test_error" class="button button-secondary">Log Error</button>
        </form>
    </div>
    <?php
}