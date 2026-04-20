<?php
/**
 * Plugin Name: Task 5 — Verification State Messaging UX
 * Description: Conditionally shows verification consent at checkout based on user, cart, and payment method.
 * Version: 1.2
 * Author: Joshua
 */


// 4. Display Verification State Messaging at Checkout
add_action( 'woocommerce_before_checkout_form', 'display_dynamic_verification_messaging', 10 );

function display_dynamic_verification_messaging() {
    // We default to 'not_verified'
    $verification_state = 'not_verified'; 
    
    // RECRUITER TEST MODE: Allow state to be overridden by a URL parameter 
    // Example: yoursite.com/checkout/?verify_state=pending
    if ( isset( $_GET['verify_state'] ) ) {
        $verification_state = sanitize_text_field( $_GET['verify_state'] );
    }

    // Output the correct message and UI color based on the state
    switch ( $verification_state ) {
        case 'pending':
            // Renders a blue/neutral informational banner
            wc_print_notice( '<strong>Verification Pending:</strong> Your submitted documents are currently under review. Please wait 24-48 hours for approval.', 'notice' );
            break;
            
        case 'rejected':
            // Renders a red error banner
            wc_print_notice( '<strong>Verification Rejected:</strong> We could not verify your identity. <a href="#reupload" style="text-decoration: underline;">Click here to upload a clearer image of your ID</a>.', 'error' );
            break;
            
        case 'approved':
            // Renders a green success banner
            wc_print_notice( '<strong>Verification Approved:</strong> Your account is verified! You are cleared to purchase restricted items.', 'success' );
            break;
            
        case 'not_verified':
        default:
            // Renders a red error banner demanding action
            wc_print_notice( '<strong>Action Required:</strong> You are not verified. You must complete verification before purchasing restricted items. <a href="#start-verification" style="text-decoration: underline;">Start Verification Now</a>.', 'error' );
            break;
    }
}