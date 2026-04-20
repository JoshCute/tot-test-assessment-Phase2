<?php
/**
 * Plugin Name: Task 7 — Quarantine & Order Status Transparency
 * Description: Improves visibility of verification/quarantine state in order admin (status labels, notes, or visible markers).
 * Version: 1.1
 * Author: Joshua
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// --- HELPER FUNCTION ---
if ( ! function_exists( 'is_user_whitelisted' ) ) {
    function is_user_whitelisted() {
        if ( isset( WC()->session ) ) {
            return WC()->session->get( 'user_is_whitelisted' ) === true;
        }
        return false;
    }
}

// --- TASK 7 CORE LOGIC ---

// 1. Register the custom "Quarantined" order status
if ( ! function_exists( 'register_quarantine_order_status' ) ) {
    add_action( 'init', 'register_quarantine_order_status' );
    function register_quarantine_order_status() {
        register_post_status( 'wc-quarantined', array(
            'label'                     => 'Quarantined',
            'public'                    => true,
            'show_in_admin_status_list' => true,
            'show_in_admin_all_list'    => true,
            'exclude_from_search'       => false,
            'label_count'               => _n_noop( 'Quarantined <span class="count">(%s)</span>', 'Quarantined <span class="count">(%s)</span>' )
        ) );
    }
}

// 2. Add the custom status to the WooCommerce dropdown lists
if ( ! function_exists( 'add_quarantine_to_order_statuses' ) ) {
    add_filter( 'wc_order_statuses', 'add_quarantine_to_order_statuses' );
    function add_quarantine_to_order_statuses( $order_statuses ) {
        $new_statuses = array();
        foreach ( $order_statuses as $key => $status ) {
            $new_statuses[ $key ] = $status;
            if ( 'wc-on-hold' === $key ) { 
                $new_statuses['wc-quarantined'] = 'Quarantined';
            }
        }
        return $new_statuses;
    }
}

// 3. Process the order at checkout to set status and generate the "reason trail"
if ( ! function_exists( 'process_quarantine_on_checkout' ) ) {
    add_action( 'woocommerce_checkout_order_processed', 'process_quarantine_on_checkout', 10, 3 );
    function process_quarantine_on_checkout( $order_id, $posted_data, $order ) {
        $has_restricted = false;
        foreach ( $order->get_items() as $item ) {
            if ( has_term( 'restricted', 'product_cat', $item->get_product_id() ) ) {
                $has_restricted = true;
                break;
            }
        }

        if ( $has_restricted ) {
            if ( is_user_whitelisted() ) {
                $order->update_meta_data( '_verification_status', 'Approved (Whitelisted)' );
                $order->add_order_note( '✅ Verification bypassed: Customer is whitelisted for restricted items.' );
            } else {
                $order->update_meta_data( '_verification_status', 'Pending Verification' );
                $order->update_status( 'wc-quarantined', '🚨 Order quarantined: Cart contains restricted items and customer requires manual verification.' );
            }
            $order->save();
        } else {
            $order->update_meta_data( '_verification_status', 'Not Required' );
            $order->save();
        }
    }
}

// 4. Create a custom Meta Box in the WooCommerce Admin UI for quick staff visibility
if ( ! function_exists( 'add_verification_admin_meta_box' ) ) {
    add_action( 'add_meta_boxes', 'add_verification_admin_meta_box', 99 );
    add_action( 'add_meta_boxes_woocommerce_page_wc-orders', 'add_verification_admin_meta_box', 99 );

    function add_verification_admin_meta_box() {
        add_meta_box(
            'verification_status_box',
            '🛡️ Verification & Quarantine Status',
            'render_verification_admin_meta_box',
            array('shop_order', 'woocommerce_page_wc-orders'),
            'side',
            'high'
        );
    }
}

if ( ! function_exists( 'render_verification_admin_meta_box' ) ) {
    function render_verification_admin_meta_box( $post_or_order_object ) {
        $order = ( $post_or_order_object instanceof WC_Order ) ? $post_or_order_object : wc_get_order( $post_or_order_object->ID );
        if ( ! $order ) return;

        $verification_status = $order->get_meta( '_verification_status' );
        $order_status = $order->get_status();

        if ( ! $verification_status ) $verification_status = 'Not Required';

        echo '<div style="padding: 12px; background: #f8f9fa; border: 1px solid #c3c4c7; border-radius: 4px;">';
        
        if ( $order_status === 'quarantined' ) {
            echo '<p style="margin-top:0;"><strong>Quarantine State:</strong> <br><span style="color: #d63638; font-weight: bold; font-size: 14px;">🚨 QUARANTINED</span></p>';
        } else {
            echo '<p style="margin-top:0;"><strong>Quarantine State:</strong> <br><span style="color: #00a32a; font-weight: bold; font-size: 14px;">✅ CLEARED / NONE</span></p>';
        }

        echo '<p><strong>Verification Status:</strong> <br><strong>' . esc_html( $verification_status ) . '</strong></p>';
        
        echo '<hr style="margin: 15px 0;">';
        echo '<p style="font-size: 12px; color: #646970; margin-bottom:0;"><em>Check the <strong>Order Notes</strong> section on this page to read the automated reason trail for these statuses.</em></p>';
        echo '</div>';
    }
}