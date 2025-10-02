<?php
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' ); ?>

<div class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ); ?>">
    <?php if ( ! WC()->cart->is_empty() ) : ?>
        <?php
        do_action( 'woocommerce_before_mini_cart_contents' );

        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

            if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                $product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
                $thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                $product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                ?>
                <div class="wpc-cart-item">
                    <?php echo esc_attr($thumbnail); ?>
                    <div class="wpc-cart-item-info">
                        <h4><?php echo esc_attr($product_name); ?></h4>
                        <span><?php echo esc_attr($product_price); ?></span>
                    </div>
                    <a href="#" class="remove" data-product-key="<?php echo esc_attr($cart_item_key); ?>">Remove</a>
                </div>
                <?php
            }
        }

        do_action( 'woocommerce_mini_cart_contents' );
        ?>
    <?php else : ?>
        <p class="woocommerce-mini-cart__empty-message"><?php esc_html_e( 'No products in the cart.', 'sz-product-compare' ); ?></p>
    <?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
