<?php
/**
 * Plugin Name: Task 8 — Admin Verification Components Reference
 * Description: Adds an admin help page/tab that lists supported verification components and how to use them.
 * Version: 1.0
 * Author: Joshua
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Add the menu item to the WordPress admin sidebar
add_action( 'admin_menu', 'add_verification_reference_page' );
function add_verification_reference_page() {
    add_menu_page(
        'Verification Docs',                   // Page title (Browser tab)
        'Verification Docs',                   // Menu title (Sidebar text)
        'manage_woocommerce',                  // Capability required (Shop managers/admins)
        'verification-reference',              // Menu slug
        'render_verification_reference_page',  // Callback function to render the page
        'dashicons-book-alt',                  // Icon (Standard WP book icon)
        58                                     // Position (Right below WooCommerce)
    );
}

// 2. Render the admin page HTML
function render_verification_reference_page() {
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">🛡️ Verification System Documentation</h1>
        <p>Welcome to the store verification reference guide. Below are the supported components, parameters, and workflows you can use to manage restricted orders.</p>
        
        <hr class="wp-header-end">

        <h2>1. State Messaging Overrides (URL Parameters)</h2>
        <p>Use these URL parameters on the checkout page to simulate or force different verification UI states. This is useful for testing or linking customers from support emails.</p>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:25%">Component / Parameter</th>
                    <th style="width:25%">Usage</th>
                    <th>Expected Result</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><code>?verify_state=pending</code></strong></td>
                    <td>Append to checkout URL</td>
                    <td>Displays a blue notice indicating documents are under review.</td>
                </tr>
                <tr>
                    <td><strong><code>?verify_state=rejected</code></strong></td>
                    <td>Append to checkout URL</td>
                    <td>Displays a red error notice with a link to re-upload ID.</td>
                </tr>
                <tr>
                    <td><strong><code>?verify_state=approved</code></strong></td>
                    <td>Append to checkout URL</td>
                    <td>Displays a green success message clearing the customer.</td>
                </tr>
            </tbody>
        </table>

        <h2 style="margin-top: 30px;">2. The Whitelist Bypass Flow</h2>
        <p>You can bypass the standard restricted item challenge (the consent checkbox) for pre-approved customers.</p>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:25%">Component / Parameter</th>
                    <th style="width:25%">Usage</th>
                    <th>Expected Result</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong><code>?whitelist=true</code></strong></td>
                    <td>Append to checkout URL</td>
                    <td>Hides the consent checkbox, displays a "Whitelist Active" banner, and skips order quarantine. Saves to session.</td>
                </tr>
                <tr>
                    <td><strong><code>?whitelist=false</code></strong></td>
                    <td>Append to checkout URL</td>
                    <td>Removes the whitelist session, re-enabling standard verification restrictions.</td>
                </tr>
            </tbody>
        </table>

        <h2 style="margin-top: 30px;">3. Order Management & Quarantine</h2>
        <p>How restricted orders are represented in the WooCommerce dashboard.</p>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:25%">Component</th>
                    <th style="width:25%">Where to find it</th>
                    <th>What it means</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Quarantined Status</strong></td>
                    <td>WooCommerce > Orders</td>
                    <td>A restricted item was purchased without whitelist approval. The order requires manual staff review.</td>
                </tr>
                <tr>
                    <td><strong>Verification Meta Box</strong></td>
                    <td>Inside any individual Order screen</td>
                    <td>A quick-reference panel showing the exact verification status and whether the order is clear or quarantined.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <?php
}