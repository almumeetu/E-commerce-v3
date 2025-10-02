<?php
if (isset($args['product']) && $args['product'] instanceof WC_Product) {
    global $product;
    $product = $args['product'];
    $product_id = $product->get_id();
    $attachment_ids = $product->get_gallery_image_ids(); 
    $average_rating = $product->get_average_rating(); 
    $rating_count = $product->get_review_count(); 

    // Convert average rating to number of full stars, half stars, and empty stars
    $full_stars = floor($average_rating);
    $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
    $empty_stars = 5 - $full_stars - $half_star;
    ?>
    <div id="modal__message" class="modal__message"></div>
    <div class="container">
        <div class="quick__view-product" data-product_id="<?php echo esc_attr($product_id); ?>">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <!-- Product Image Gallery with Thumbnails Below -->
                    <div class="quick__view-image">
                        <!-- Main Image -->
                        <div class="main-image">
                            <?php echo wp_kses_post($product->get_image('large')); ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="quick__view-content featured__author product__content">

                        <h4><a href="<?php echo esc_attr(get_permalink($product_id)); ?>"><?php echo esc_html($product->get_name()); ?></a></h4>
                        <div class="product__review d-flex">
                            <?php 
                            // Display full stars
                            
                            for ($i = 0; $i < $full_stars; $i++) {
                                echo '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                                    </svg>';
                            }
                            // Display half star
                            if ($half_star) {
                                for($i=0; $i<$half_star;$i++){
                                echo '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_3808_26908)">
                                    <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#E8E8EA"/>
                                    <g clip-path="url(#clip1_3808_26908)">
                                    <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#FDB022"/>
                                    </g>
                                    </g>
                                    <defs>
                                    <clipPath id="clip0_3808_26908">
                                    <rect width="20" height="20" fill="white"/>
                                    </clipPath>
                                    <clipPath id="clip1_3808_26908">
                                    <rect width="10" height="20" fill="white"/>
                                    </clipPath>
                                    </defs>
                                    </svg>';
                                }
                            }
                            if($empty_stars){
                                for($i=0;$i<$empty_stars;$i++){
                                echo '<svg width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_2538_10484)">
                                    <path d="M7.53834 1.50987C7.70914 1.09922 8.29086 1.09922 8.46166 1.50987L9.99874 5.20546C10.0707 5.37858 10.2336 5.49686 10.4204 5.51185L14.4102 5.8317C14.8535 5.86724 15.0332 6.42049 14.6955 6.70983L11.6557 9.31368C11.5133 9.43566 11.4512 9.62705 11.4947 9.80943L12.4234 13.7027C12.5265 14.1353 12.0559 14.4772 11.6764 14.2454L8.26063 12.1591C8.10062 12.0614 7.89938 12.0614 7.73937 12.1591L4.32363 14.2454C3.94408 14.4772 3.47345 14.1353 3.57665 13.7027L4.50534 9.80943C4.54884 9.62705 4.48665 9.43566 4.34426 9.31368L1.30453 6.70983C0.966758 6.4205 1.14652 5.86724 1.58985 5.8317L5.57955 5.51185C5.76645 5.49686 5.92925 5.37858 6.00126 5.20546L7.53834 1.50987Z" fill="#E8E8EA"/>
                                    </g>
                                    <defs>
                                    <clipPath id="clip0_2538_10484">
                                    <rect width="20" height="20" fill="white"/>
                                    </clipPath>
                                    </defs>
                                    </svg>';
                                }
                            }
                            
                            ?>
                            <span>(<?php echo esc_html( $rating_count );?> Reviews)</span>
                                            
                        </div>
                        <div class="f__p-price d-flex">
                            <p class=" current__price"><?php echo wp_kses_post(wc_price($product->get_price())); ?></p>
                            <span class="old__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price()));?></span>   
                        </div>
                        <div class="quick-view-description product__content-middle"><p><p><?php echo esc_attr($product->get_short_description()); ?></p></p></div>
                        <?php 
                        if ($product->is_type('simple') || $product->is_type('variable') || $product->is_type('grouped')) {
                            if ($product->is_in_stock()) {
                                    $stock_quantity = $product->get_stock_quantity();

                                    if ($stock_quantity > 0) {
                                        ?>
                                            <div class="product-stock">
                                                <span><i class="ri-circle-fill"></i> Only <?php  echo wp_kses_post( $stock_quantity );?> in Stock Right Now</span>
                                            </div>
                                        <?php
                                    } elseif ( $product->is_in_stock() ) { 
                                        ?>
                                        <div class="product-stock">
                                        <span><i class="ri-circle-fill"></i> In Stock</span>
                                        </div>
                                        <?php
                                    }
                                    else {
                                        ?>
                                            <div class="product-stock">
                                                <span><i class="ri-circle-fill"></i> Out of Stock</span>
                                            </div>
                                        <?php
                                    }
                            }
                        }
                        ?>
                        <!-- Handle different product types -->
                         
                        <?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>
                            <?php 
                            if ($product->is_type('variable')) {
                            $available_variations = $product->get_available_variations(); 
                            }
                            ?>

                            <form class="cart group_quantity_wrapper variations_form" data-product_variations="<?php echo esc_attr( wp_json_encode( $available_variations ) ); ?>" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>

                                <?php if ($product->is_type('variable')) : ?>

                                    <!-- Variable Product Variations -->
                                    <?php
                                    $attributes = $product->get_attributes();
                                    foreach ($attributes as $attribute_name => $options) :
                                        $taxonomy = wc_sanitize_taxonomy_name($attribute_name);
                                    ?>
                                        <div class="variation-row">
                                            <label for="<?php echo esc_attr($taxonomy); ?>"><?php echo esc_attr(wc_attribute_label($attribute_name)); ?></label>
                                            <select name="attribute_<?php echo esc_attr($taxonomy); ?>" class="attribute-selector" data-attribute_name="attribute_<?php echo esc_attr($taxonomy); ?>">
                                                <option value=""><?php esc_html_e('Choose an option', 'sz-product-quick-view'); ?></option>
                                                <?php foreach ($options->get_terms() as $term) : ?>
                                                    <option value="<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                    <input type="hidden" name="is_variable" value="1" />
                                    <input type="hidden" name="variation_id" class="variation_id" value="0" />

                                
                                <?php elseif ($product->is_type('grouped')) : ?>
                                        <!-- Display grouped product child items -->
                                        <form class="grouped_form group_quantity_wrapper cart grouped_form" data-product_id="<?php echo esc_attr($product_id); ?>" method="post" enctype='multipart/form-data'>
                                            <table class="grouped-product-table woocommerce-grouped-product-list group_table">
                                            <h5>What's in the Box.</h5>
                                                <tbody>
                                                    <?php
                                                    $grouped_products = $product->get_children(); // Get child products
                                                    foreach ($grouped_products as $child_id) {
                                                        $child_product = wc_get_product($child_id);
                                                        if ($child_product && $child_product->is_in_stock()) {
                                                            ?>
                                                            <tr class="product__quantity">
                                                                <td class="grouped-product-name">
                                                                    <label for="product-<?php echo esc_attr($child_id); ?>">
                                                                        <?php echo esc_html($child_product->get_name()); ?>
                                                                    </label>
                                                                </td>
                                                                
                                                                <td class="grouped-product-quantity quantity__selector d-flex">
                                                                    <div onclick="decreaseValueGroup(<?php echo esc_attr($child_product->get_id()); ?>)" class="d-flex align-items-center justify-content-center quantity__btn minus">-</div>
                                                                    <?php
                                                                    // Quantity input for each child product
                                                                    woocommerce_quantity_input(
                                                                        array(
                                                                            'input_name'  => 'quantity[' . esc_attr($child_id) . ']',
                                                                            'input_value' => isset($_POST['quantity'][$child_id]) ? wc_stock_amount(absint(wp_unslash($_POST['quantity'][$child_id]))) : 0,
                                                                            'min_value'   => '0', // Allow zero quantity for grouped products
                                                                            'max_value'   => $child_product->get_max_purchase_quantity(),
                                                                        )
                                                                    );
                                                                    ?>
                                                                    <div onclick="increaseValueGroup(<?php echo esc_attr($child_product->get_id()); ?>)" class="d-flex align-items-center justify-content-center quantity__btn plus">+</div>
                                                                </td>
                                                                <td class="grouped-product-price">
                                                                    <?php echo wp_kses_post(wc_price($child_product->get_price())); ?>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                            <input type="hidden" name="is_grouped" value="1" />
                                            <button type="submit" name="add-to-cart" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" class="view__btn modal__ajax-cart">
                                                <?php echo esc_html__('Add to Cart', 'sz-product-quick-view'); ?>
                                            </button>
                                            <button id="buy-now-button" type="button" name="buy-now" value="<?php echo esc_attr($product->get_id()); ?>" class="explore__btn">Buy Now</button>

                                            <div class="single__after-cart"> 
                                                <?php do_action('woocommerce_after_add_to_cart_button'); ?>
                                            </div>
                                        </form>    
                                
                                <?php elseif ($product->is_type('external')) : ?>
                                <!-- Display external product link -->
                                <div class="external__product">

                                    <a href="<?php echo esc_url($product->get_product_url()); ?>" target="_blank" rel="nofollow" class="view__btn external-product-button">
                                        <?php echo esc_html($product->single_add_to_cart_text()); ?>
                                    </a>
                                </div>

                                <div class="single__after-cart"> 
                                    <?php do_action('woocommerce_after_add_to_cart_button'); ?>
                                </div>
                                
                                <?php else : ?>

                                    <!-- For non-variable products like simple -->
                                    <input type="hidden" name="is_variable" value="0" />

                                <?php endif; ?>

                                <!-- Generalized  Field for Simple and variable products -->
                                 <?php if ($product->is_type('simple') || $product->is_type('variable')) {
                                    ?>
                                    <div class="product__quantity variable-<?php echo esc_attr($product->is_type('variable')); ?>">
                                        <div class="size">
                                            <label for="quantity">Quantity: </label>
                                        </div>
                                        <div class="quantity__selector d-flex">
                                            <div onclick="decreaseValue()" class="d-flex align-items-center justify-content-center quantity__btn minus">-</div>
                                            <?php
                                            woocommerce_quantity_input(
                                                array(
                                                    'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
                                                    'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
                                                    'input_value' => isset($_POST['quantity']) ? wc_stock_amount(absint(wp_unslash($_POST['quantity']))) : $product->get_min_purchase_quantity(),
                                                    'class'       => 'qty',
                                                )
                                            );
                                            ?>
                                            <div onclick="increaseValue()" class="d-flex align-items-center justify-content-center quantity__btn plus">+</div>
                                        </div>
                                    </div>

                                    <!-- Common Add to Cart and Buy Now Buttons for All Products -->
                                    <button type="submit" name="add-to-cart" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" value="<?php echo esc_attr( $product->get_id() ); ?>" class="view__btn modal__ajax-cart">
                                        <?php echo esc_html( $product->single_add_to_cart_text() ); ?>
                                    </button>

                                    <button id="buy-now-button" type="button" name="buy-now" value="<?php echo esc_attr( $product->get_id() ); ?>" class="explore__btn">Buy Now</button>

                                    <div class="single__after-cart">
                                        <?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
                                    </div>
                                <?php }
                             ?>
                            </form>

                        <?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
}
?>
