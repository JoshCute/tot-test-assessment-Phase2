<?php
/**
 * Plugin Name: Task 6 — Whitelist Flow with Visible Customer Confirmation
 * Description: Implements Task 4 (Dynamic Consent), Task 5 (State Messaging), and Task 6 (Whitelist Bypass).
 * Version: 1.3
 * Author: Joshua
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// --- HELPER FUNCTIONS ---

// Check if restricted product is in the cart
function is_restricted_product_in_cart() {
    $restricted_slug = 'restricted'; 
    foreach ( WC()->cart->get_cart() as $cart_item ) {
        if ( has_term( $restricted_slug, 'product_cat', $cart_item['product_id'] ) ) {
            return true;
        }
    }
    return false;
}

// Check if the current user/session is whitelisted
function is_user_whitelisted() {
    return WC()->session->get( 'user_is_whitelisted' ) === true;
}

// --- TASK 6: SESSION HANDLER ---
// Captures the URL parameter and saves it to the session so it survives the checkout AJAX submission
add_action( 'template_redirect', 'set_whitelist_session_from_url' );
function set_whitelist_session_from_url() {
    if ( is_checkout() && isset( $_GET['whitelist'] ) ) {
        $is_whitelisted = ( $_GET['whitelist'] === 'true' );
        WC()->session->set( 'user_is_whitelisted', $is_whitelisted );
    }
}

// --- TASK 4 & 6: DYNAMIC CONSENT ---

// Conditionally display the consent checkbox (Only if NOT whitelisted)
add_action( 'woocommerce_review_order_before_submit', 'add_dynamic_verification_consent' );
function add_dynamic_verification_consent() {
    if ( is_restricted_product_in_cart() && ! is_user_whitelisted() ) {
        echo '<div class="dynamic-consent-wrapper" style="margin-bottom: 20px; padding: 10px; background: #fff3cd; border-left: 4px solid #ffeeba;">';
        woocommerce_form_field( 'restricted_consent', array(
            'type'          => 'checkbox',
            'class'         => array('form-row verification-consent'),
            'label_class'   => array('woocommerce-form__label woocommerce-form__label-for-checkbox checkbox'),
            'input_class'   => array('woocommerce-form__input woocommerce-form__input-checkbox input-checkbox'),
            'required'      => true,
            'label'         => '<strong>Required:</strong> I verify that I am eligible to purchase restricted items and consent to the specific verification terms.',
        ));
        echo '</div>';
    }
}

// Validate the checkbox upon checkout processing (Only if NOT whitelisted)
add_action( 'woocommerce_checkout_process', 'validate_dynamic_verification_consent' );
function validate_dynamic_verification_consent() {
    if ( is_restricted_product_in_cart() && ! is_user_whitelisted() ) {
        if ( ! isset( $_POST['restricted_consent'] ) || empty( $_POST['restricted_consent'] ) ) {
            wc_add_notice( __( 'You must agree to the restricted product verification terms to complete this purchase.', 'woocommerce' ), 'error' );
        }
    }
}

// --- TASK 5 & 6: UI MESSAGING ---

// Display Verification or Whitelist Messaging
add_action( 'woocommerce_before_checkout_form', 'display_dynamic_verification_messaging', 10 );
function display_dynamic_verification_messaging() {
    // TASK 6 UI: If whitelisted, show the bypass confirmation and skip the rest
    if ( is_user_whitelisted() && is_restricted_product_in_cart() ) {
        wc_print_notice( '🌟 <strong>Whitelist Active:</strong> Your account is pre-approved. The standard verification challenge has been bypassed.', 'success' );
        return; 
    }

    // TASK 5 UI: Standard verification states
    $verification_state = 'not_verified'; 
    if ( isset( $_GET['verify_state'] ) ) {
        $verification_state = sanitize_text_field( $_GET['verify_state'] );
    }

    switch ( $verification_state ) {
        case 'pending':
            wc_print_notice( '<strong>Verification Pending:</strong> Your submitted documents are currently under review. Please wait 24-48 hours for approval.', 'notice' );
            break;
        case 'rejected':
            wc_print_notice( '<strong>Verification Rejected:</strong> We could not verify your identity. <a href="#reupload" style="text-decoration: underline;">Click here to re-upload</a>.', 'error' );
            break;
        case 'approved':
            wc_print_notice( '<strong>Verification Approved:</strong> Your account is verified! You are cleared to purchase restricted items.', 'success' );
            break;
        case 'not_verified':
        default:
            if ( is_restricted_product_in_cart() ) {
                wc_print_notice( '<strong>Action Required:</strong> You are not verified. You must complete verification before purchasing restricted items.', 'error' );
            }
            break;
    }
}