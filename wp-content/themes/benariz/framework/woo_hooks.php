<?php
add_action('woocommerce_after_add_to_cart_button', 'benariz_custom_sku_text', 25);

// Remove Default Related Products
add_action('init', function () {
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15);
});

// Remove and Replace Default Hooks in Shop Page
add_action('init', function () {
    remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10);
    add_action('woocommerce_shop_loop_item_title', 'benariz_woocommerce_template_loop_product_title', 10);

    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);
    remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
    add_action('woocommerce_before_shop_loop_item_title', 'benariz_woocommerce_template_loop_product_thumbnail', 10);

    remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
    remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10);
    add_action('woocommerce_after_shop_loop_item_title', 'benariz_woocommerce_template_loop_price', 10);
    
    // Remove Default Pagination and Add Custom One
    remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination');
    add_action('woocommerce_after_shop_loop', 'benariz_custom_after_shop_loop_pagination');

    remove_action( 'woocommerce_view_order', 'woocommerce_order_details_table', 10 );
    add_action( 'woocommerce_account_view-order_endpoint', 'benariz_custom_order_details_view', 10 );
    
    // Custom Product Tabs
    // add_filter('woocommerce_product_tabs', 'benariz_add_custom_product_tab');
    // add_filter('woocommerce_product_tabs', 'benariz_add_custom_specification_tab');
    // add_filter('woocommerce_product_tabs', 'remove_additional_information_tab', 98);
});

// Remove the default WooCommerce review tab
add_filter('woocommerce_product_tabs', function ($tabs) {
    unset($tabs['reviews']); // Remove the Reviews tab
    return $tabs;
}, 99);

// Add a custom review tab
function benariz_apply_review_tab_filter() {
    global $benariz_option;
    
    if (($benariz_option['benariz_prod_review_tab'] ?? 0) == 1) {
        add_filter('woocommerce_product_tabs', function ($tabs) {
            $tabs['custom_reviews'] = [
                'title'    => __('Reviews', 'benariz'),
                'priority' => 50,
                'callback' => 'custom_reviews_tab_content',
            ];
            global $product;
            $product_id = $product->get_id();
            $value = get_post_meta($product_id, 'ts_product_specification', true);
            if($value){
                $tabs['specification'] = array(
                    'title'    => __('Specifications', 'benariz'),
                    'priority' => 60, // Determines the order of the tab
                    'callback' => 'benariz_specification_tab_content'
                );
            }
            // Custom Tab 
            global $benariz_option;
            if (($benariz_option['benariz_prod_custom_tab'] ?? 0) == 1) {
                $tabs['benariz_custom_tab'] = array(
                    'title'    => $benariz_option['benariz_prod_custom_tab_title'] ?? __('Custom Tab', 'benariz'),
                    'priority' => 999,
                    'callback' => 'benariz_custom_tab_content', 
                );
            }
            return $tabs;
        });
    }
}
add_action('template_redirect', 'benariz_apply_review_tab_filter');

// Custom review tab content function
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
        <?php

}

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

// Callback function to display the custom tab content
function benariz_custom_tab_content() {
    global $benariz_option;
    echo wp_kses_post($benariz_option['benariz_prod_custom_tab_content'] ?? __('Your custom content goes here.', 'benariz'));
}





