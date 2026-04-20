<?php
/**
 * Plugin Name: task 4v2 -  Dynamic Verification Consent
 * Description: Conditionally shows verification consent at checkout based on user, cart, and payment method.
 * Version: 1.2
 * Author: Joshua
 */


// 1. Helper function to check if a restricted product is in the cart
function is_restricted_product_in_cart() {
    $restricted_slug = 'restricted'; // Matches your category slug
    
    // Loop through cart items
    foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
        $product_id = $cart_item['product_id'];
        // Check if the product belongs to the restricted category
        if ( has_term( $restricted_slug, 'product_cat', $product_id ) ) {
            return true;
        }
    }
    return false;
}

// 2. Conditionally display the consent checkbox right before the submit button
add_action( 'woocommerce_review_order_before_submit', 'add_dynamic_verification_consent' );
function add_dynamic_verification_consent() {
    if ( is_restricted_product_in_cart() ) {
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

// 3. Validate the checkbox upon checkout processing
add_action( 'woocommerce_checkout_process', 'validate_dynamic_verification_consent' );
function validate_dynamic_verification_consent() {
    // Only require validation if a restricted product is actually in the cart
    if ( is_restricted_product_in_cart() ) {
        if ( ! isset( $_POST['restricted_consent'] ) || empty( $_POST['restricted_consent'] ) ) {
            wc_add_notice( __( 'You must agree to the restricted product verification terms to complete this purchase.', 'your-text-domain' ), 'error' );
        }
    }
}