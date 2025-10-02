<?php
/**
 * Order Teacking
 * Template Name:  Order Tracking
 */

// Make sure WooCommerce is active
if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

get_header(); // Load the header

// Check if the user is logged in
if ( is_user_logged_in() ) {
    // If logged in, allow them to view order details or input an order ID
    ?>

    <!-- Allow logged-in users to search for a specific order by order ID -->
    <div class="container-fluid">
        <div class="tracking-form">
            <div class="form-content-wrap">
                <h3>Track Your Order </h3>
                <p>To track your order please enter your Order ID in the box below and press the "Track" button. This was given to you on your receipt and in the confirmation email you should have received.</p>
            </div>
            <?php
                if ( isset($_GET['order_id']) && !empty($_GET['order_id']) ) {

                    if ( isset($_GET['track_order_nonce']) && !empty($_GET['track_order_nonce']) ) {
                        if ( !isset($_GET['track_order_nonce']) || !wp_verify_nonce($_GET['track_order_nonce'], 'track_order_nonce_action') ) {
                            echo '<p class="error">Security check failed. Please try again.</p>';
                            return;
                        }
                    }
                    $order_id = sanitize_text_field($_GET['order_id']);

                    $order = wc_get_order($order_id);

                    if ( $order ) {
                        $order_details_url = $order->get_view_order_url();
                        wp_redirect($order_details_url);
                        exit;
                    } else {

                        echo '<p class="error">Sorry, no order found with that ID.</p>';
                        ?>
                    <?php
                    }
                }
            ?>
            <form action="" method="get">
                <p class= "tracking-input">
                    <input type="text" id="order_id" name="order_id" placeholder="Order Id*" required>
                    <input class="explore__btn track_btn" type="submit" value="Track">
                </p>
                <?php wp_nonce_field( 'track_order_nonce_action', 'track_order_nonce' ); ?>
            </form>
        </div>
    </div>

    <?php
}else {
        wp_redirect( wc_get_page_permalink( 'myaccount' ) );
        exit;
    ?>
    <?php
}


get_footer(); // Load the footer
