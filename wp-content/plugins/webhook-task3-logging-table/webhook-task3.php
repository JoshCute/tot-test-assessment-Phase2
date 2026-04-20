<?php
/**
 * Plugin Name: Task 3 — Webhook Route Configuration (UI Toggle)
 * Description: Environment-based webhook routing with admin UI toggle.
 * Version: 2.0
 * Author: Joshua
 */

// ✅ SET DEFAULT OPTIONS ON ACTIVATION
register_activation_hook(__FILE__, function () {

    add_option('wlt_environment', 'production'); // default
    add_option('wlt_default_webhook_route', home_url('/wp-json/webhook/v1/receive'));
    add_option('wlt_dev_webhook_route', home_url('/wp-json/webhook/v1/dev-receive'));
});

// ✅ GET CURRENT ENVIRONMENT (FROM DB)
function wlt_get_environment() {
    return get_option('wlt_environment', 'production');
}

// ✅ GET ACTIVE ROUTE (CORE LOGIC)
function wlt_get_active_webhook_route() {

    $env = wlt_get_environment();

    $default = get_option('wlt_default_webhook_route');
    $dev = get_option('wlt_dev_webhook_route');

    if ($env !== 'production') {
        return $dev;
    }

    return $default;
}

// ✅ REGISTER WEBHOOK ROUTES (RUNTIME)
add_action('rest_api_init', function () {

    register_rest_route('webhook/v1', '/receive', [
        'methods' => 'POST',
        'callback' => 'wlt_handle_webhook',
    ]);

    register_rest_route('webhook/v1', '/dev-receive', [
        'methods' => 'POST',
        'callback' => 'wlt_handle_webhook',
    ]);
});

// ✅ WEBHOOK HANDLER
function wlt_handle_webhook($request) {

    $data = $request->get_json_params();

    return [
        'status' => 'received',
        'environment' => wlt_get_environment(),
        'data' => $data
    ];
}

// ✅ SEND TEST WEBHOOK (PROVES RUNTIME)
function wlt_send_test_webhook() {

    $url = wlt_get_active_webhook_route();

    return wp_remote_post($url, [
        'body' => json_encode([
            'event' => 'test_event',
            'time' => current_time('mysql')
        ]),
        'headers' => [
            'Content-Type' => 'application/json'
        ]
    ]);
}

// ✅ ADMIN MENU
add_action('admin_menu', function () {
    add_menu_page(
        'Webhook Config',
        'Task 3 Config',
        'manage_options',
        'webhook-config',
        'wlt_settings_page'
    );
});

// ✅ SETTINGS PAGE
function wlt_settings_page() {

    // SAVE SETTINGS
    if (isset($_POST['save_routes'])) {

        update_option('wlt_environment', sanitize_text_field($_POST['environment']));
        update_option('wlt_default_webhook_route', esc_url_raw($_POST['default_route']));
        update_option('wlt_dev_webhook_route', esc_url_raw($_POST['dev_route']));

        echo '<div class="notice notice-success"><p>Settings updated</p></div>';
    }

    // SEND TEST WEBHOOK
    if (isset($_POST['send_test'])) {

        $url = wlt_get_active_webhook_route();
        $response = wlt_send_test_webhook();

        echo '<div class="notice notice-info">
                <p>Test webhook sent.</p>
                <p><strong>Environment:</strong> ' . esc_html(wlt_get_environment()) . '</p>
                <p><strong>Route used:</strong> ' . esc_html($url) . '</p>
              </div>';
    }

    $active_route = wlt_get_active_webhook_route();
    $current_env = wlt_get_environment();

    ?>
    <div class="wrap">
        <h1>Webhook Configuration</h1>

        <!-- ENV DISPLAY -->
        <p>
            <strong>Current Environment:</strong>
            <?php echo esc_html($current_env); ?>
        </p>

        <!-- CURRENT ROUTE -->
        <h2>Current webhook route:</h2>
        <code style="font-size:14px; background:#f6f7f7; padding:5px 10px; display:inline-block;">
            <?php echo esc_html($active_route); ?>
        </code>

        <hr>

        <form method="post">

            <!-- ✅ ENVIRONMENT TOGGLE -->
            <h3>Environment Mode</h3>
            <select name="environment" style="width:200px;">
                <option value="production" <?php selected($current_env, 'production'); ?>>
                    Production
                </option>
                <option value="non-production" <?php selected($current_env, 'non-production'); ?>>
                    Non-Production
                </option>
            </select>

            <hr>

            <!-- ROUTES -->
            <h3>Production Route</h3>
            <input type="text" name="default_route"
                value="<?php echo esc_attr(get_option('wlt_default_webhook_route')); ?>"
                style="width:100%;" />

            <h3>Non-Production Route</h3>
            <input type="text" name="dev_route"
                value="<?php echo esc_attr(get_option('wlt_dev_webhook_route')); ?>"
                style="width:100%;" />

            <br><br>

            <button class="button button-primary" name="save_routes">
                Save Settings
            </button>

            <hr>

            <!-- TEST BUTTON -->
            <h3>Test Webhook</h3>
            <button class="button" name="send_test">
                Send Test Webhook
            </button>

        </form>
    </div>
    <?php
}