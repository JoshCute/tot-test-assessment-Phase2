<?php
/**
 * Plugin Name: task 4 -  Dynamic Verification Consent
 * Description: Conditionally shows verification consent at checkout based on user, cart, and payment method.
 * Version: 1.2
 * Author: Joshua
 */

if (!defined('ABSPATH')) exit;

/**
 * Check if cart contains restricted product (by category slug)
 */
function dvc_has_restricted_product() {
    if (!WC()->cart) return false;

    foreach (WC()->cart->get_cart() as $cart_item) {
        $product_id = $cart_item['product_id'];

        if (has_term('restricted', 'product_cat', $product_id)) {
            return true;
        }
    }
    return false;
}

/**
 * Get selected payment method (robust)
 */
function dvc_get_payment_method() {
    $payment_method = '';

    if (isset($_POST['payment_method'])) {
        $payment_method = sanitize_text_field($_POST['payment_method']);
    } elseif (WC()->session) {
        $payment_method = WC()->session->get('chosen_payment_method');
    }

    return $payment_method;
}

/**
 * Core condition logic
 */
function dvc_should_show_consent() {

    if (!WC()->cart) return false;

    $is_guest = !is_user_logged_in();
    $has_restricted = dvc_has_restricted_product();
    $payment_method = dvc_get_payment_method();

    return ($is_guest && $has_restricted && $payment_method === 'cod');
}

/**
 * Display consent checkbox
 */
add_action('woocommerce_review_order_before_submit', function () {

    if (dvc_should_show_consent()) {

        echo '<div id="verification-consent" style="margin:15px 0; padding:12px; border:2px solid #cc0000; background:#fff5f5;">';

        woocommerce_form_field('verification_consent', [
            'type' => 'checkbox',
            'class' => ['form-row'],
            'label' => '<strong style="color:#cc0000;">⚠ Verification required for restricted items</strong>',
            'required' => true,
        ]);

        echo '<small style="display:block;color:#555;margin-top:5px;">
        Reason: Guest + Restricted Product + Cash on Delivery
        </small>';

        echo '</div>';
    }
});

/**
 * Validate before order placement
 */
add_action('woocommerce_checkout_process', function () {

    if (dvc_should_show_consent()) {
        if (empty($_POST['verification_consent'])) {
            wc_add_notice('Please agree to the verification requirement before placing your order.', 'error');
        }
    }
});

/**
 * Save consent to order meta
 */
add_action('woocommerce_checkout_create_order', function ($order) {

    if (isset($_POST['verification_consent'])) {
        $order->update_meta_data('verification_consent', 'Agreed');
    } else {
        $order->update_meta_data('verification_consent', 'Not Required');
    }
});

/**
 * Show consent in admin order page
 */
add_action('woocommerce_admin_order_data_after_billing_address', function ($order) {

    $consent = $order->get_meta('verification_consent');

    if ($consent) {
        echo '<p><strong>Verification Consent:</strong> ' . esc_html($consent) . '</p>';
    }
});

/**
 * Ensure checkout refresh when payment changes
 */
add_action('wp_footer', function () {
    if (is_checkout()) {
        ?>
        <script>
        jQuery(function($){
            $('form.checkout').on('change', 'input[name="payment_method"]', function(){
                $('body').trigger('update_checkout');
            });
        });
        </script>
        <?php
    }
});