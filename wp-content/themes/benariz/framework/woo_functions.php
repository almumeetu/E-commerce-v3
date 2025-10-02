<?php

// Fuction to add custom SKU text
function benariz_custom_sku_text(){
        global $benariz_option;
        $show_sku = isset($benariz_option['benariz_prod_sku']) ? $benariz_option['benariz_prod_sku'] : '';
        $show_delivery = isset($benariz_option['benariz_prod_delivery']) ? $benariz_option['benariz_prod_delivery'] : '';
        $show_express_delivery = isset($benariz_option['benariz_prod_express_delivery']) ? $benariz_option['benariz_prod_express_delivery'] : '';
        $show_return = isset($benariz_option['benariz_prod_return']) ? $benariz_option['benariz_prod_return'] : '';

        global $product;
        $product_id = $product->get_id();
        $delivery_note = $express_delivery_note = get_option('normal_delivery_note', ''); 
        $express_delivery_note =  get_option('fast_delivery_note', ''); 
        $return_note = get_option('return_note', '');
        ?>
        <div class="product_meta product__content-bottom">
        
            <?php do_action( 'woocommerce_product_meta_start' ); ?>
        
            <?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>
                <?php if($show_sku){ ?>
                    <div class="p__key-value">
                        <label class="sku_wrapper"><?php esc_html_e( 'SKU:', 'benariz' ); ?> </label>
                        <span class="sku">
                            <?php 
                            $sku = $product->get_sku();
                            echo esc_html( $sku ? $sku : __( 'N/A', 'benariz' ) ); 
                            ?>
                        </span>
                    </div>
                <?php } ?>
            <?php endif; ?>
            <?php do_action( 'woocommerce_product_meta_end' ); ?>

            <?php if($delivery_note){ ?>
                <?php if($show_delivery){ ?>
                    <div class="p__key-value">
                        <label class=""><?php esc_html_e( 'Delivery:', 'benariz' ); ?> </label>
                        <span class="ku"><?php echo esc_html( $delivery_note, 'benariz' );?></span>
                    </div>
                <?php } ?>
            <?php } ?>
            <?php if($express_delivery_note){ ?>
                <?php if($show_express_delivery){ ?>
                    <div class="p__key-value">
                        <label class=""><?php esc_html_e( 'First Delivery:', 'benariz' ); ?> </label>
                        <span class="ku"><?php echo esc_html( $express_delivery_note, 'benariz' );?></span>
                    </div>
                <?php } ?>
            <?php } ?>
            <?php if($return_note){ ?>
                <?php if($show_return){ ?>
                    <div class="p__key-value">
                        <label class=""><?php esc_html_e( 'Return:', 'benariz' ); ?> </label>
                        <span class="ku"><?php echo esc_html( $return_note, 'benariz' ); ?></span>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
        <?php
}

function benariz_woocommerce_template_loop_product_title() {
    global $product;
    ?>
    <a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a>
    <?php
}

function benariz_woocommerce_template_loop_product_thumbnail() {
    global $product;
    $product_id = $product->get_ID();
    $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' );
    $user_id = get_current_user_id();
    ?>
        <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url( $default_image_url ); ?>">
                
            <a href="<?php echo the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('full'); ?></a>
        
            <div class="overlay">
                <div class="icons">
                <?php 
                if($product->is_type('variable')) {
                    echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                } else {
                    if (benariz_is_product_in_cart($product_id)) { 
                        echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
                    } else {
                            echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                    }
                }
                
                if (benariz_is_product_in_wishlist($user_id, $product_id)) { 
                echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
                } else {
                    echo do_shortcode('[benariz_wishlist_button product_id="'. $product_id .'"]'); 
                }
                if (benariz_is_product_in_compare_list($user_id, $product_id)) { 
                    echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
                    } else {
                        echo do_shortcode('[benariz_compare_button product_id="'. $product_id .'"]'); 
                }
                echo do_shortcode('[benariz_quickview_button product_id="'. $product_id .'"]'); 
                ?>
                <!-- <a href="#"><i class="fa-light fa-cart-shopping"></i></a> -->
                
                <!-- <a href="#"><i class="fa-light fa-heart"></i></a>
                <a href="#"><i class="fa-light fa-shuffle"></i></a>
                <a href="#"><i class="fa-light fa-eye"></i></a> -->
                </div>
            </div>

        </div>
    <?php
}

function benariz_woocommerce_template_loop_price() {
    global $product;
    $product_id = $product->get_ID();
    ?>
    <div class="featured__author">
    <div class="f__p-price">
                    <?php
                        $product = wc_get_product( $product_id );

                        if ( $product->is_type( 'variable' ) ) :
                            // Get variations and prices for variable products
                            $min_price = $product->get_variation_price('min', true);
                            $max_price = $product->get_variation_price('max', true);
                            if ( $min_price !== $max_price ) :
                                ?>
                                <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                            <?php else : ?>
                                <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                            <?php endif;

                            elseif ( $product->is_type( 'simple' ) ) :
                                // Price for simple products
                                if ( $product->is_on_sale() ) : ?>
                                    <span class="old__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                    <p class="current__price"><?php echo wc_price( $product->get_sale_price() ); ?></p>
                                <?php else : ?>
                                    <p class="current__price"><?php echo wc_price( $product->get_regular_price() ); ?></p>
                                <?php endif;

                            elseif ( $product->is_type( 'grouped' ) ) :
                                // Prices for grouped products
                                $children = $product->get_children(); // Array of child product IDs
                                $prices = array();
                                foreach ( $children as $child_id ) {
                                    $child_product = wc_get_product( $child_id );
                                    if ( $child_product ) {
                                        $prices[] = $child_product->get_price(); // Collect prices of each child product
                                    }
                                }
                                if ( ! empty( $prices ) ) :
                                    $min_price = min( $prices );
                                    $max_price = max( $prices );
                                    if ( $min_price !== $max_price ) :
                                        ?>
                                        <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                    <?php else : ?>
                                        <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                    <?php endif;
                                endif;

                            elseif ( $product->is_type( 'external' ) ) :
                                // Price for external/affiliate products
                                $price = $product->get_price();
                                if ( $price ) : ?>
                                    <p class="current__price"><?php echo wc_price( $price ); ?></p>
                                <?php endif;

                            endif;
                        ?>
        </div>
    </div>
    <?php
}

// Remove the default action for woocommerce_after_shop_loop
function benariz_custom_after_shop_loop_pagination() {

    global $wp_query;
    
    // Check if there are multiple pages to display pagination
    if ($wp_query->max_num_pages <= 1) return;

    // Get the current page and the total number of pages
    $current_page = max(1, get_query_var('paged'), get_query_var('page'));
    $total_pages = $wp_query->max_num_pages;

    echo '<div class="shop__pagination woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">';
    
    if ($total_pages > 0) {
        echo '<ul class="custom__pagination">';
        // Previous Page Link
        //if ($current_page > 1) {
            echo '<li class="prev-arrow"><a id="prev-arrow" class="prev pagination-arrow" href="' . esc_url(get_pagenum_link($current_page - 1)) . '" data-page="' . ($current_page - 1) . '"><i class="ri-arrow-left-line" aria-hidden="true"></i></a></li>';
        //}

        // Loop through pages
        for ($i = 1; $i <= $total_pages; $i++) {
            $active_class = ($i == $current_page) ? ' current' : '';
            echo '<li class="pagination__list"><a class="page-numbers' . $active_class . '" href="' . esc_url(get_pagenum_link($i)) . '" data-page="' . $i . '">' . $i . '</a></li>';
        }

        // Next Page Link
        if ($current_page < $total_pages) {
            echo '<li class="pagination__list"><a id="next-arrow" class="next pagination-arrow" href="' . esc_url(get_pagenum_link($current_page + 1)) . '" data-page="' . ($current_page + 1) . '"><i class="ri-arrow-right-line" aria-hidden="true"></i></a></li>';
        }

        echo '</ul>';
    }
    
    echo '</div>';

}

function benariz_custom_order_details_view( $order_id ) {
    // Retrieve the order.
    $order = wc_get_order( $order_id );

    if ( ! $order ) {
        echo '<p>' . esc_html__( 'Order not found.', 'benariz' ) . '</p>';
        return;
    }

    // Order details.
    $order_number = $order->get_order_number();
    $order_date = wc_format_datetime( $order->get_date_created() );
    $order_status = wc_get_order_status_name( $order->get_status() );
    if($order_status === 'Completed') {
        $li_class = 'completed';
    } elseif($order_status === 'Processing') {
        $li_class = 'processing';
    } elseif($order_status === 'Cancelled') {
        $li_class = 'canceled';
    } elseif($order_status === 'On hold') {
        $li_class = 'onhold';
    } elseif($order_status === 'Refunded' || $order_status === 'Pending payment') {
        $li_class = 'refunded';
    } elseif($order_status === 'Failed') {
        $li_class = 'failed';
    }

    // Customer details.
    $billing_first_name = $order->get_billing_first_name();
    $billing_email = $order->get_billing_email();
    $billing_phone = $order->get_billing_phone();
    $billing_company = $order->get_billing_company();
    $payment_method = $order->get_payment_method_title();
    $billing_address_1 = $order->get_billing_address_1();
    $billing_city = $order->get_billing_city();
    $billing_postcode = $order->get_billing_postcode();
    $billing_country = $order->get_billing_country();
    $formatted_billing_address = $billing_address_1 . ', ' . $billing_city . ', ' . $billing_postcode . ', ' . WC()->countries->countries[ $billing_country ];

    // Payment details.
    $subtotal = $order->get_subtotal();
    $tax = $order->get_total_tax();
    $shipping = $order->get_shipping_total();
    $total = $order->get_total();
    $payment_status = $order->is_paid() ? 'Paid' : 'Pending';

    $currency_symbol = get_woocommerce_currency_symbol();
    ?>

    <div class="">
        <div class="order_det">
            <div class="content">
                <div class="ord__details-top">
                    <div class="ord__no">
                        <h3>Order No #<?php echo esc_html( $order_number ); ?><span class="order__status statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></span></h3>
                        <p>Order Confirm Date: <span><?php echo esc_html( $order_date ); ?></span></p>
                    </div>
                    <div class="ord__btn-wrapper d-flex">
                        <div> 
                            <?php 
                            if($order_status != 'cancelled' && $order_status != 'completed') {
                            ?>
                            <a href="#" class="cancell__order-button view__btn">Cancel Order</a> 
                                <!-- Popup Modal for Cancel Order -->
                                <div id="cancelOrderPopup" class="cancell__order-popup">
                                    <div class="popup-content">
                                    <button id="closePopup" class="close-popup-btn">&times;</button>
                                        <h5>Cancel Your Orders</h5>
                                        <p>Your request will be solved in 48 hours</p>
                                        <div class="alert__area d-flex">
                                            <span><i class="fa fa-warning"></i></span>
                                            <span class="alert__message">We value your feedback! Please take a moment to share your reasons for canceling this order, 
                                                so we can enhance our service for you and other customers.</span>
                                        </div>
                                        <p class="reasons__heading">Reasons for Cancellation</p>
                                        <form id="cancelOrderForm" class="reasons__form">
                                        
                                            <input type="hidden" name="order_id" value="<?php echo esc_html($order_id); ?>">
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Wrong Shipping Address"> Wrong Shipping Address</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Found a Better Price Elsewhere"> Found a Better Price Elsewhere</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Item Not Needed Anymore"> Item Not Needed Anymore</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Delayed Shipping"> Delayed Shipping</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Unsatisfactory Customer Service"> Unsatisfactory Customer Service</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Shipping Costs Too High"> Shipping Costs Too High</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Order Placed by Mistake"> Order Placed by Mistake</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Technical Difficulties on the Website"> Technical Difficulties on the Website</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Waiting Too Long for Delivery"> Waiting Too Long for Delivery</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Difficulty with Returns or Exchanges"> Difficulty with Returns or Exchanges</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Lack of Trust in the Seller"> Lack of Trust in the Seller</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Preference for Local Purchase"> Preference for Local Purchase</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Concerns about Product Quality"> Concerns about Product Quality</label><br>
                                            <label><input type="checkbox" name="cancellation_reason[]" value="Others"> Others</label><br>
                                            <p class="reasons__heading">Additional Comments:</p>
                                            <textarea id="additional_comments" name="additional_comments" rows="4" cols="60" placeholder="Writing Comments"></textarea>
                                            <button type="submit" class="submit-cancel-order explore__btn">Cancel Order</button>
                                        </form>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <div><a href="#" data-order-id="<?php echo esc_attr( $order_id ); ?>" class="explore__btn order__buy-all d-inline">Buy All</a></div>
                        <div>
                            <a href="#" class="print__icon">
                                <i class="ri-printer-line"></i>
                            </a>
                        </div>

                    </div>
                </div>
                <div class="ordered__title d-flex justify-content-between align-items-center">
                    <h5>Items Ordered</h5>
                </div>

                <?php 
                $express_delivery_charge = '';
                foreach ( $order->get_items() as $item_id => $item ) :
                    $product = $item->get_product();
                    $express_delivery = $item->get_meta( 'Express Delivery' );

                    if ( $product ) :
                        $product_name = $item->get_name();
                        $product_image = wp_get_attachment_image_src( $product->get_image_id(), 'medium' )[0];
                        $quantity = $item->get_quantity();
                        $price = ($item->get_total() / $quantity);
                        $delivery_type = $express_delivery ? 'Fast' : 'Normal';
                        $delivery_date = DateTime::createFromFormat('F j, Y', $order_date);
                        if ($express_delivery) {
                            // Add 1 day for express delivery
                            $delivery_date->modify('+1 day');
                            if ( empty($express_delivery_charge) ) {
                                $express_delivery_charge = get_option('fast_delivery_charge');
                            }
                        } else {
                            // Add 3 days for standard delivery
                            $delivery_date->modify('+3 days');
                        }
                        $estimated_delivery = $delivery_date->format('d F, Y');
                        $attributes = [];
                        // Loop through the meta data to get attributes dynamically
                        foreach ( $item->get_meta_data() as $meta ) {
                            $key = $meta->key;
                            $value = $meta->value;
                
                            // Check for attribute keys that start with 'pa_'
                            if ( strpos( $key, 'pa_' ) === 0 ) {
                                $attributes[$key] = $value;
                            }
                        }
                        ?>
                        <div class="single__order border_b">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="ordered__product-img">
                                        <a href="#"><img src="<?php echo esc_url( $product_image ); ?>" alt="Product image"></a>
                                    </div>
                                    </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="products__description">
                                        <ul>
                                        <h5><?php echo esc_html( $product_name ); ?></h5>
                                        <?php if ( ! empty( $attributes ) ) : ?>
                                            <?php foreach ( $attributes as $attr_key => $attr_value ) : ?>
                                                <li><?php echo esc_html( ucfirst( str_replace( 'pa_', '', $attr_key ) ) ); ?>: <span><?php echo esc_html( $attr_value ); ?></span></li>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <li>Quantity : <span><?php echo esc_html( $quantity ); ?></span></li>
                                        <li>Price : <span><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $price ); ?></span></li>
                                        <li>Subtotal : <span><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $price * $quantity ); ?></span></li>
                                        <li>Delivery Type : <span><?php echo esc_html( $delivery_type ); ?></span></li>
                                        <li>Estimated Delivery : <span><?php echo esc_html( $estimated_delivery ); ?></span></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-12">
                                    <div class="buy__simple-btn">
                                        <a href="#" class="orders__buy-again" data-quantity="<?php echo esc_html($quantity); ?>" data-product-id="<?php echo esc_html($product->get_id()); ?>">Buy Again</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif;
                endforeach; ?>

                <div class="row info__detailss">
                    <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12 mb-30">
                        <div class="customer__details commom_details">
                            <h5>Customer Details</h5>
                            <div class="customer__inffo">
                                <ul>
                                    <li>
                                        <div class="namee"> Name <span>:</span></div>
                                        <div class="namee__content">
                                            <p><span>: </span> <?php echo esc_html( $billing_first_name ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> E-mail <span>:</span></div>
                                        <div class="namee__content">
                                            <p><span>: </span><?php echo esc_html( $billing_email ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> Phone <span>:</span></div>
                                        <div class="namee__content">
                                            <p><span>: </span> <?php echo esc_html( $billing_phone ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> Billing Address <span>:</span></div>
                                        <div class="namee__content">
                                            <p><span>: </span> <?php echo esc_html( $formatted_billing_address ); ?></p>
                                        </div>
                                    </li>
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 mb-30">
                        <div class="payment_details commom_details">
                            <h5>Payment Details</h5>
                            <div class="payment__inffo">
                                <ul>
                                    <li>
                                        <div class="namee"> Subtotal</div>
                                        <div class="namee__content">
                                            <p><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $subtotal ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> Shipping</div>
                                        <div class="namee__content">
                                            <p><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $shipping ); ?></p>
                                        </div>
                                    </li>
                                    <?php
                                    if(!empty($express_delivery_charge)) {
                                        ?>
                                         <li>
                                            <div class="namee">Fast Delivery Charge</div>
                                            <div class="namee__content">
                                                <p><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $express_delivery_charge ); ?></p>
                                            </div>
                                        </li>
                                        <?php
                                    } 
                                    ?>
                                    <li>
                                        <div class="namee"> Total</div>
                                        <div class="namee__content">
                                            <p><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $total ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> Payment Method</div>
                                        <div class="namee__content">
                                            <p><?php echo esc_html( $payment_method ); ?></p>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="namee"> Payment Status</div>
                                        <div class="namee__content">
                                            <p class="<?php echo esc_attr( $payment_status === 'Paid' ? 'paid_color' : 'pending_color' ); ?>"> <i
                                                    class="ri-checkbox-circle-fill"></i> <?php echo esc_html( $payment_status ); ?></p>
                                        </div>
                                    </li>
                                   
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="order_det print__order-details">
            <div class="content">
                <div class="ord__details-top">
                    <div class="ord__no">
                        <h3>Order No #<?php echo esc_html( $order_number ); ?><span class="order__status statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></span></h3>
                        <p>Order Confirm Date: <span><?php echo esc_html( $order_date ); ?></span></p>
                    </div>
                    
                </div>
                <div class="ordered__title d-flex justify-content-between align-items-center">
                    <h4>Items Ordered</h4>
                </div>

                <?php 
                $express_delivery_charge = '';
                foreach ( $order->get_items() as $item_id => $item ) :
                    $product = $item->get_product();
                    $express_delivery = $item->get_meta( 'Express Delivery' );

                    if ( $product ) :
                        $product_name = $item->get_name();
                        $product_image = wp_get_attachment_image_src( $product->get_image_id(), 'medium' )[0];
                        $quantity = $item->get_quantity();
                        $price = ($item->get_total() / $quantity);
                        $delivery_type = $express_delivery ? 'Fast' : 'Normal';
                        $delivery_date = DateTime::createFromFormat('F j, Y', $order_date);
                        if ($express_delivery) {
                            // Add 1 day for express delivery
                            $delivery_date->modify('+1 day');
                            if ( empty($express_delivery_charge) ) {
                                $express_delivery_charge = get_option('fast_delivery_charge');
                            }
                        } else {
                            // Add 3 days for standard delivery
                            $delivery_date->modify('+3 days');
                        }
                        $estimated_delivery = $delivery_date->format('d F, Y');
                        $attributes = [];
                        // Loop through the meta data to get attributes dynamically
                        foreach ( $item->get_meta_data() as $meta ) {
                            $key = $meta->key;
                            $value = $meta->value;
                
                            // Check for attribute keys that start with 'pa_'
                            if ( strpos( $key, 'pa_' ) === 0 ) {
                                $attributes[$key] = $value;
                            }
                        }
                        ?>
                        <div class="ordered__details border_b ">
                            <div class="ordered__product d-flex align-items-center">
                                <div class="products__des">
                                        <ul>
                                        <h5><?php echo esc_html( $product_name ); ?></h5>
                                        <?php if ( ! empty( $attributes ) ) : ?>
                                            <?php foreach ( $attributes as $attr_key => $attr_value ) : ?>
                                                <li><?php echo esc_html( ucfirst( str_replace( 'pa_', '', $attr_key ) ) ); ?>: <span><?php echo esc_html( $attr_value ); ?></span></li>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                        <li>Quantity : <span><?php echo esc_html( $quantity ); ?></span></li>
                                        <li>Price : <span><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $price ); ?></span></li>
                                        <li>Subtotal : <span><?php echo esc_html($currency_symbol); ?><?php echo esc_html( $price * $quantity ); ?></span></li>
                                        <li>Delivery Type : <span><?php echo esc_html( $delivery_type ); ?></span></li>
                                        <li>Estimated Delivery : <span><?php echo esc_html( $estimated_delivery ); ?></span></li>
                                        </ul>
                                </div>
                            
                            </div>
                        </div>
                    <?php endif;
                endforeach; ?>

                <div class="row info__detailss customer-payment-wrapper">
                    
                        <div class="customer__details commom_details">
                            <h5>Customer Details</h5>
                            <div class="customer__inffo">
                                <ul>
                                    <li>
                                        <div class="namee"> Name: <span><?php echo esc_html( $billing_first_name ); ?></span></div>
                                    </li>
                                    <li>
                                        <div class="namee"> E-mail: <span><?php echo esc_html( $billing_email ); ?></span></div>
                                    </li>
                                    <li>
                                        <div class="namee"> Phone: <span><?php echo esc_html( $billing_phone ); ?></span></div>
                                    </li>
                                    <li>
                                        <div class="namee"> Billing Address: <span><?php echo esc_html( $formatted_billing_address ); ?></span></div>
                                    </li>
                                    
                                </ul>
                            </div>
                        </div>
                   
                   
                        <div class="payment_details commom_details">
                            <h5>Payment Details</h5>
                            <div class="payment__inffo">
                                <ul>
                                    <li>
                                        <div class="namee"> Subtotal: <?php echo esc_html($currency_symbol); ?><?php echo esc_html( $subtotal ); ?></div>
                                    </li>
                                    <li>
                                        <div class="namee"> Shipping: <?php echo esc_html($currency_symbol); ?><?php echo esc_html( $shipping ); ?></div>
                                    </li>
                                    <?php
                                    if(!empty($express_delivery_charge)) {
                                        ?>
                                         <li>
                                            <div class="namee">Fast Delivery Charge: <?php echo esc_html($currency_symbol); ?><?php echo esc_html( $express_delivery_charge ); ?></div> 
                                        </li>
                                        <?php
                                    } 
                                    ?>
                                    <li>
                                        <div class="namee"> Total: <?php echo esc_html($currency_symbol); ?><?php echo esc_html( $total ); ?></div>
                                    </li>
                                    <li>
                                        <div class="namee"> Payment Method: <span><?php echo esc_html( $payment_method ); ?></span></div>
                                    </li>
                                    <li>
                                        <div class="namee"> Payment Status:<span class="<?php echo esc_attr( $payment_status === 'Paid' ? 'paid_color' : 'pending_color' ); ?>"><i class="ri-checkbox-circle-fill"></i> <?php echo esc_html( $payment_status ); ?></span></div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
    </div>

    <?php
}