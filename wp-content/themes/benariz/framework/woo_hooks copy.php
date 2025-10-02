<?php

// Remove related products section
remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta',1);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta',40);

// Function for product thubnail on shop page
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

remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
add_action('woocommerce_shop_loop_item_title', 'benariz_woocommerce_template_loop_product_title', 10); 

// Remove the existing reviews tab
function benariz_remove_reviews_tab($tabs) {
    if (isset($tabs['reviews'])) {
        unset($tabs['reviews']);
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'benariz_remove_reviews_tab', 98);

// Add a custom reviews tab
function benariz_add_custom_reviews_tab($tabs) {
    $tabs['custom_reviews'] = array(
        'title' => __('Reviews', 'benariz'),
        'priority' => 50,
        'callback' => 'custom_reviews_tab_content',
    );
    return $tabs;  
}
function benariz_apply_review_tab_filter() {
    global $benariz_option;

    if (($benariz_option['benariz_prod_review_tab'] ?? 0) == 1) {
        add_filter('woocommerce_product_tabs', 'benariz_add_custom_reviews_tab');
    }
}
add_action('template_redirect', 'benariz_apply_review_tab_filter');

// Callback function for custom reviews tab content
function custom_reviews_tab_content() {
    $comments = get_comments(array(
        'post_id' => get_the_ID(),
        'parent' => 0,
        'status' => 'approve'
        ));
        global $product; // Ensure you're within the product context
        $average_rating = number_format($product->get_average_rating(),1);
        $full_stars = floor($average_rating);
        $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
        $empty_stars = 5 - $full_stars - $half_star;
        ?>
        <div id="product__review" class="product__tabcontent ">
            <div class="review__content">
                <div class="row">
                    <div class="col-xl-4">
                    <div class="review__content-left">
                        <div class="pb-25">
                            <h2 class="average__rating">
                                <?php echo esc_html( $average_rating ); ?>
                            </h2>
                            <div class="product__rating">
                                <div class="ratings__text">Average Ratings</div>
                                <div class="rating_wrapper">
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
                                        $count_five_star_ratings = 0;
                                        $count_four_star_ratings = 0;
                                        $count_three_star_ratings = 0;
                                        $count_two_star_ratings = 0;
                                        $count_one_star_ratings = 0;
                                        $total_ratings =0;
                                        
                                        // Loop through comments
                                        $review_total_count=0;
                                        foreach ($comments as $comment) {
                                            $rating_count = get_comment_meta($comment->comment_ID, 'rating', true); // Get the rating from comment meta
                                            if ($rating_count) {
                                                $total_ratings++; // Increment the count for each valid rating
                                            }
                                            if ($rating_count == 5) {
                                                $count_five_star_ratings++;
                                            }
                                            else if($rating_count==4){
                                                $count_four_star_ratings++;
                                            }
                                            else if($rating_count==3){
                                                $count_three_star_ratings++;
                                            }
                                            else if($rating_count==2){
                                                $count_two_star_ratings++;
                                            }
                                            else if($rating_count==1){
                                                $count_one_star_ratings++;
                                            }
                                            
                                        } if($total_ratings>0){
                                        $five_star_of_total = ($count_five_star_ratings/$total_ratings)*100;
                                        $four_star_of_total = ($count_four_star_ratings/$total_ratings)*100;
                                        $three_star_of_total = ($count_three_star_ratings/$total_ratings)*100;
                                        $two_star_of_total = ($count_two_star_ratings/$total_ratings)*100;
                                        $one_star_of_total = ($count_one_star_ratings/$total_ratings)*100;
                                        
                                        }
                                        
                                        ?>
                                </div>
                                <div class="total__reviews">(Total <?php echo esc_html( $total_ratings ); ?> Reviews)</div>
                                </div>
                            </div>
                        </div>
                        <div class="product__progress-bar">
                            <div class="d-flex align-items-center">
                                <div class="rating__text">5 Star</div>
                                <div class="progress rating__bar flex-grow-1">
                                <div class="progress-bar rating__bar-fill" role="progressbar" style="width: <?php echo esc_html( $five_star_of_total );?>%;"></div>
                                </div>
                                <div class="rating__text rating__text-2"><?php echo esc_html( $count_five_star_ratings ); ?></div>
                            </div>
                        </div>
                        <div class="product__progress-bar">
                            <div class="d-flex align-items-center">
                                <div class="rating__text">4 Star</div>
                                <div class="progress rating__bar flex-grow-1">
                                <div class="progress-bar rating__bar-fill" role="progressbar" style="width: <?php echo esc_html( $four_star_of_total ); ?>%;"></div>
                                </div>
                                <div class="rating__text rating__text-2"><?php echo esc_html( $count_four_star_ratings ); ?></div>
                            </div>
                        </div>
                        <div class="product__progress-bar">
                            <div class="d-flex align-items-center">
                                <div class="rating__text">3 Star</div>
                                <div class="progress rating__bar flex-grow-1">
                                <div class="progress-bar rating__bar-fill" role="progressbar" style="width:<?php echo esc_html( $three_star_of_total ); ?>%;"></div>
                                </div>
                                <div class="rating__text rating__text-2"><?php echo esc_html( $count_three_star_ratings ); ?></div>
                            </div>
                        </div>
                        <div class="product__progress-bar">
                            <div class="d-flex align-items-center">
                                <div class="rating__text">2 Star</div>
                                <div class="progress rating__bar flex-grow-1">
                                <div class="progress-bar rating__bar-fill" role="progressbar" style="width: <?php echo esc_html( $two_star_of_total ); ?>%;"></div>
                                </div>
                                <div class="rating__text rating__text-2"><?php echo esc_html( $count_two_star_ratings ); ?></div>
                            </div>
                        </div>
                        <div class="product__progress-bar">
                            <div class="d-flex align-items-center">
                                <div class="rating__text">1 Star</div>
                                <div class="progress rating__bar flex-grow-1">
                                <div class="progress-bar rating__bar-fill" role="progressbar" style="width: <?php echo esc_html( $one_star_of_total ); ?>%;"></div>
                                </div>
                                <div class="rating__text rating__text-2"><?php echo esc_html( $count_one_star_ratings ); ?></div>
                            </div>
                        </div>
                        <div class="review__btn">
                            <a href="#" class="p__review-btn coupon__btn" data-bs-toggle="modal" data-bs-target="#reviewModal">Write A Review</a>
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                <button type="button" class="close text-end" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                                <h4>Write A Review</h4>
                                <div class="modal__note" id="modal__note">
                                    <label>Note: </label>
                                    <span>Your email address will not be published. Required fields are marked *</span>
                                </div>
                                <form id="custom-comment-form" method="post" enctype="multipart/form-data">
                                    <?php wp_nonce_field('custom_review_form', 'custom_review_nonce'); ?>
                                    <div class="modal__rating d-flex">
                                        <label>Your Review:</label>
                                        <input class="rating" name="rating" max="5" oninput="this.style.setProperty('--value', this.value)" step="1" type="range" value="5">
                                    </div>
                                    <div id="image-preview" class="image-preview-container"></div>
                                    <div class="upload__area text-center" onclick="document.getElementById('fileUpload').click();">
                                        <i class="ri-upload-cloud-2-line"></i>
                                        <span>Click to upload or drag and drop</span>
                                        <input onchange="previewImages(event)" type="file" id="fileUpload" name="review_images[]" id="review_image" multiple style="display: none">
                                    </div>
                                    <div class="p__name-email">
                                        <input type="text" class="form-control" name="comment_author" id="comment_author" placeholder="Your Name *" required>
                                        <input type="email" name="author_email" id="email" class="form-control" placeholder="Your E-mail*" required />
                                    </div>
                                    <textarea class="form-control" id="reviewContent" name="comment_content" rows="4" placeholder="Review Content" id="comment_content" required></textarea>
                                    <input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>"> <?php wp_nonce_field('custom_comment_form', 'custom_comment_nonce'); ?> 
                                    <div class="review__btn">
                                        <button class="p__review-btn" type="submit"><?php _e('Post Review', 'benariz'); ?></button>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                        <!-- modal end  -->
                    </div>
                    </div>
                    <div class="col-xl-8">
                    <div class="review__content-right">
                        <div class="p__top-review">
                            <?php if($comments){ ?>
                            <div class="dropdown">
                                <div type="button" class=" dropdown-toggle" data-bs-toggle="dropdown">
                                <select id="sort_reviews" name="sort_reviews">
                                    <option value="top_rated">Top Rated</option>
                                    <option value="low_rated">Low Rated</option>
                                    <option value="latest">Latest</option>
                                    <option value="oldest">Oldest</option>
                                </select>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <div id="sz-review-results"></div>
                        <!-- load more btn  -->
                        <div class="row justify-content-end">
                            <div class="col-xl-11">
                                <div class="top__review-btn">
                                <div id="loadMore" class="view__btn"> Load More </div>
                                <div id="seeLess" class="view__btn see__btn"> See Less </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <?

}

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
//add_action('woocommerce_after_add_to_cart_button', 'benariz_custom_sku_text');

/** Shop page Hooks  */
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
add_action('woocommerce_before_shop_loop_item_title', 'benariz_woocommerce_template_loop_product_thumbnail', 10);



// Function for product title
function benariz_woocommerce_template_loop_product_title() {
    global $product;
    ?>
    <a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a>
    <?php
}

remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
add_action('woocommerce_after_shop_loop_item_title', 'benariz_woocommerce_template_loop_price', 10); 

// Function for product price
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

// Function to add a custom product tab
function benariz_add_custom_product_tab($tabs) {
    global $benariz_option;

    if (!empty($benariz_option['benariz_prod_custom_tab']) && $benariz_option['benariz_prod_custom_tab']) {
        $tabs['benariz_custom_tab'] = array(
            'title'    => $benariz_option['benariz_prod_custom_tab_title'] ?? __('Custom Tab', 'benariz'),
            'priority' => 999,
            'callback' => 'benariz_custom_tab_content', 
        );
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'benariz_add_custom_product_tab');

// Callback function to display the custom tab content
function benariz_custom_tab_content() {
    global $benariz_option;
    echo wp_kses_post($benariz_option['benariz_prod_custom_tab_content'] ?? __('Your custom content goes here.', 'benariz'));
}

// Function for add specification tab on product details
function benariz_add_custom_specification_tab($tabs) {
    // Add a new tab
    global $product;
    $product_id = $product->get_id();
    $value = get_post_meta($product_id, 'ts_product_specification', true);
    if($value){
    $tabs['specification'] = array(
        'title'    => __('Specifications', 'benariz'),
        'priority' => 20, // Determines the order of the tab
        'callback' => 'benariz_specification_tab_content'
    );
   }
    return $tabs;
   
}
add_filter('woocommerce_product_tabs', 'benariz_add_custom_specification_tab');

// Function for specification tab content
function benariz_specification_tab_content() {
    global $product;
    $product_id = $product->get_id();
    $value = get_post_meta($product_id, 'ts_product_specification', true);
    ?>
     <div class='product__tabcontent '>
      <div class="additional__info-content ">
          <div class="col-xl-6">
             <?php echo  esc_attr($value);  ?>
          </div>
      </div>
     </div>
    <?php
    
}

// Remove the existing additional information tab
function remove_additional_information_tab($tabs) {
    // Check if the tab exists and remove it
    if (isset($tabs['additional_information'])) {
        unset($tabs['additional_information']);
    }
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'remove_additional_information_tab', 98);

// Function for review submission handler on product detail page
function benariz_handle_custom_comment_submission() {
    if (isset($_POST['custom_comment_nonce']) && wp_verify_nonce($_POST['custom_comment_nonce'], 'custom_comment_form')) {
        $comment_author = sanitize_text_field($_POST['comment_author']);
        $author_email = sanitize_text_field($_POST['author_email']);
        $comment_content = sanitize_textarea_field($_POST['comment_content']);
        $rating = intval($_POST['rating']);
        $post_id = intval($_POST['comment_post_ID']);

        // Create the comment array
        $commentdata = array(
            'comment_post_ID' => $post_id,
            'comment_author' => $comment_author,
            'author_email'   => $author_email,
            'comment_content' => $comment_content,
            'comment_type' => 'review',
            'comment_approved' => 0, // Set to 0 for manual approval
        );

        // Insert the comment
        $comment_id = wp_insert_comment($commentdata);

        // Add the rating as comment meta
        if ($comment_id && $rating) {
            add_comment_meta($comment_id, 'rating', $rating);
        }

        //Handle file upload
        
    //multiple image uploading
    if (isset($_FILES['review_images']) && count($_FILES['review_images']['name']) > 0) {
        $uploaded_files = $_FILES['review_images'];
        $upload_overrides = array('test_form' => false);
    
        // Loop through each uploaded file
        foreach ($uploaded_files['name'] as $key => $value) {
            if ($uploaded_files['name'][$key]) { // Ensure the file has a name
                $file = array(
                    'name'     => $uploaded_files['name'][$key],
                    'type'     => $uploaded_files['type'][$key],
                    'tmp_name' => $uploaded_files['tmp_name'][$key],
                    'error'    => $uploaded_files['error'][$key],
                    'size'     => $uploaded_files['size'][$key]
                );
    
                // Use the file array to handle the upload
                $_FILES = array("upload_attachment" => $file);
                $movefile = wp_handle_upload($_FILES['upload_attachment'], $upload_overrides);
    
                // Check for upload errors
                if ($movefile && !isset($movefile['error'])) {
                    // Save the file URL to the comment meta
                    $image_url = $movefile['url'];
                    add_comment_meta($comment_id, 'review_image', $image_url);
                } else {
                    // Handle the error
                    error_log('File upload error: ' . $movefile['error']);
                }
            }
        }
    }

        // Redirect or show a success message
        wp_redirect(get_permalink($post_id)); // Redirect to the product page
        exit;
    }
}
add_action('init', 'benariz_handle_custom_comment_submission');

//Remove Up-sells product from single product page
remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);

//add excert length for blog page in list view
function benariz_list_view_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'benariz_list_view_excerpt_length');

//add title length for blog page in list view
function benariz_list_view_trim_title($title) {

    $max_length = 48;
    if (is_page_template('blog-page-list-view.php') && mb_strlen($title) > $max_length) {
        $title = mb_substr($title, 0, $max_length) . '...'; 
    }
    return $title;
}
add_filter('the_title', 'benariz_list_view_trim_title');

// Add the Terms and Conditions checkbox to the WooCommerce checkout page
function benariz_terms_and_conditions_checkbox() {

    echo '<div class="custom-terms-checkbox">';
    echo '<div class="input-wrapper">';
    echo '<input type="checkbox" id="terms_and_conditions" name="terms_and_conditions" required />'; 
    echo '</div>';
    echo '<div class="checkbox-text-wrapper">';
    echo '<label for="terms_and_conditions"> I have read and agree to the <a href="' . esc_url( get_permalink( wc_get_page_id( 'terms' ) ) ) . '" target="_blank">terms and conditions</a>.*</label>';
    echo '</div>';
    echo '</div>';
}
add_action( 'woocommerce_review_order_before_submit', 'benariz_terms_and_conditions_checkbox', 9 );

// Add custom validation to check if the checkbox is ticked before placing the order
function benariz_terms_and_conditions_validation() {
    if ( ! isset( $_POST['terms_and_conditions'] ) ) {
        wc_add_notice( __( 'You must agree to the terms and conditions to proceed.', 'benariz' ), 'error' );
    }
}
add_action( 'woocommerce_checkout_process', 'benariz_terms_and_conditions_validation' );

// Remove cross sell display before cart total in cart page
remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display');


// Disable WooCommerce's default breadcrumb


function custom_breadcrumbs() {
    $breadcrumb = '<nav class="custom-breadcrumb">';
    $breadcrumb .= '<a href="' . home_url() . '">Home</a>';

    // Check if it's a single product page
    if ( is_singular( 'product' ) ) {
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label> ';
        $breadcrumb .= '<a href="' . get_post_type_archive_link( 'product' ) . '">Shop</a>';
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label>';
        $breadcrumb .= '<span>' . get_the_title() . '</span>';
    }
    // Check if it's a product category page
    elseif ( is_tax( 'product_cat' ) ) {
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label> ';
        $breadcrumb .= '<a href="' . get_post_type_archive_link( 'product' ) . '">Shop</a>';
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label>';
        $breadcrumb .= '<span>' . single_term_title( '', false ) . '</span>';
    }
    // Check if it's the Shop page (Product Archive)
    elseif ( is_post_type_archive( 'product' ) ) {
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label>';
        $breadcrumb .= '<span>Shop</span>';
    }
    // Check if it's a search page
    elseif ( is_search() && is_product() ) {
        // Custom breadcrumb for product search result page
        $search_query = get_search_query();
        $breadcrumb = '<nav class="custom-breadcrumb">';
        $breadcrumb .= '<a href="' . home_url() . '">Home</a>';
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label>';
        $breadcrumb .= '<a href="' . get_post_type_archive_link( 'product' ) . '">Shop</a>';
        $breadcrumb .= ' <label> <i class="fa-solid fa-arrow-right"></i> </label>';
        $breadcrumb .= '<span>Search results for: ' . esc_html( $search_query ) . '</span>';
        $breadcrumb .= '</nav>';
        echo ('$search_query');
        echo esc_attr($breadcrumb);
    }

    $breadcrumb .= '</nav>';
    
    echo esc_attr($breadcrumb);
}

// remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
// add_action( 'woocommerce_before_main_content', 'custom_breadcrumbs', 20 );

remove_action( 'woocommerce_available_downloads', 'woocommerce_order_downloads_table', 10 );
add_action( 'woocommerce_available_downloads', 'benariz_custom_woocommerce_downloads_with_images', 10, 1 );
function benariz_custom_woocommerce_downloads_with_images( $downloads ) {
    if ( empty( $downloads ) ) {
        return;
    }
    
    echo '<div class="woocommerce-downloads-items">';

    foreach ( $downloads as $download ) {
        $product = wc_get_product( $download['product_id'] );
        ?>
        <div class="single__download-item">
            <div class="download-product-image">
                <a href="<?php echo esc_url( $download['download_url'] ); ?>" class="woocommerce-MyAccount-downloads-file">
                    <?php echo wp_kses_post($product->get_image( 'thumbnail' )); ?>
                </a>
            </div>
            <div class="download-product-text">
                <?php echo esc_html( $download['product_name'] ); ?>
                <a class="explore__btn download__btn" href="<?php echo esc_url( $download['download_url'] ); ?>" class="woocommerce-MyAccount-downloads-file">
                Download
                </a>

            </div>
        </div>
        
        <?php
    }

    echo '</div>';
}

// My account - order details
// Remove the default order details action.
remove_action( 'woocommerce_view_order', 'woocommerce_order_details_table', 10 );

// Add custom order details action.
add_action( 'woocommerce_account_view-order_endpoint', 'benariz_custom_order_details_view', 10 );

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
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination' );
add_action( 'woocommerce_after_shop_loop', 'benariz_custom_after_shop_loop_pagination' );




