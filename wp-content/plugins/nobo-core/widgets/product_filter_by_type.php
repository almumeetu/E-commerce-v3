<?php

add_action('widgets_init', 'benariz_product_filter_by_type');

function benariz_product_filter_by_type()
{
	register_widget('Benariz_Product_Filter_Type_Widget');
}

if( !class_exists('Benariz_Product_Filter_Type_Widget') ){
	class Benariz_Product_Filter_Type_Widget extends WP_Widget {

		function __construct() {
			$widgetOps = array('classname' => 'product__type', 'description' => esc_html__('Product filter by Type', 'nobo-core'));
			parent::__construct('benariz_product_filter_by_type', esc_html__('SZ Product Type Filter', 'nobo-core'), $widgetOps);
		}

		function widget( $args, $instance ) {
            echo esc_attr($args['before_widget']);

            if (!empty($instance['title'])) {
                echo esc_html($args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title']);
            }

            // Retrieve the selected product type and number of items
            $product_type = !empty($instance['product_type']) ? $instance['product_type'] : 'new_arrivals';
            $items_count = !empty($instance['items_count']) ? $instance['items_count'] : 3;
            // Query products based on selected type
            $query_args = [
                'post_type' => 'product',
                'posts_per_page' => $items_count,
                'post_status' => 'publish',
            ];
    
            switch ($product_type) {
                case 'top_rated':
                    $query_args['meta_key'] = '_wc_average_rating';
                    $query_args['orderby'] = 'meta_value_num';
                    $query_args['order'] = 'DESC';
                    break;
                case 'best_selling':
                    $query_args['meta_key'] = 'total_sales';
                    $query_args['orderby'] = 'meta_value_num';
                    $query_args['order'] = 'DESC';
                    break;
                case 'new_arrivals':
                    $query_args['orderby'] = 'date';
                    $query_args['order'] = 'DESC';
                    break;
                case 'on_sale':
                    $query_args['meta_query'] = [
                        [
                            'key' => '_sale_price',
                            'value' => 0,
                            'compare' => '>',
                        ],
                    ];
                    break;
                case 'recently_view':
                    $viewed_products = $this->get_recently_viewed_products();
                    
                    if (empty($viewed_products)) {
                        echo esc_attr(__('No recently viewed products.', 'nobo-core'));
                        return;
                    }

                    // Query the recently viewed products
                    $query_args['post__in'] = $viewed_products;
                    $query_args['orderby'] = 'post__in';
                    break;
            }
       
    
            // Fetch the products
            $query = new WP_Query($query_args);
            if ($query->have_posts()) {
                
                echo '<div class="nt-product-widget">';
               
                while ($query->have_posts()) {
                    $query->the_post(); 
                    global $product;
                    $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                    ?>
                    
                    <div class="b__product d-flex mb-30">
                    <div class="b__product-img bp-1">
                    <a href="<?php echo esc_url(the_permalink()); ?>"><?php echo esc_attr(woocommerce_get_product_thumbnail('thumbnail')); ?></a>
                    </div>
                    <div class="b__product-content">
                        <h6><a href="<?php echo esc_url(the_permalink()); ?>"><?php echo esc_html(the_title()); ?></a></h6>
                        <span><?php echo wp_kses_post($categories_name); ?></span>
                        <div class="f__p-price">
                            <?php if ( $product->is_type( 'variable' ) ) : ?>
                                <?php
                                // Get variations and prices
                                $available_variations = $product->get_available_variations();
                                $min_price = $product->get_variation_price('min', true);
                                $max_price = $product->get_variation_price('max', true);
                                ?>
                                <?php if ( $min_price !== $max_price ) : ?>
                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?></p>
                                <?php else : ?>
                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?></p>
                                <?php endif; ?>
                            <?php else : ?>
                                <?php if ( $product->is_on_sale() ) : ?>
                               
                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_sale_price() )); ?></p>
                                <?php else : ?>
                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    </div>
                    <?php
                   
                }
                echo '</div>';
            }
    
            wp_reset_postdata();
    
            echo esc_attr($args['after_widget']);
			
		}
        public function get_recently_viewed_products() {
            if (empty($_COOKIE['woocommerce_recently_viewed'])) {
                return [];
            }
            // Retrieve and clean the viewed products from the cookie
            $viewed_products = isset($_COOKIE['woocommerce_recently_viewed']) 
            ? array_filter(array_map('absint', explode('|', sanitize_text_field($_COOKIE['woocommerce_recently_viewed'])))) 
            : array();        
            // Reverse the array to get the most recently viewed products first
            $viewed_products = array_reverse($viewed_products);
           
            // Return the last 3 viewed products
            return array_slice($viewed_products, 0, 20); 
        }
        
        // Widget settings form in the admin
        public function form($instance) {
            $product_type = !empty($instance['product_type']) ? $instance['product_type'] : 'new_arrivals';
            $items_count = !empty($instance['items_count']) ? $instance['items_count'] : 3;
            $title = !empty($instance['title']) ? $instance['title'] : __('Stock Status Filter', 'nobo-core');
            // Product Type Field
            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_attr_e('Title:', 'nobo-core'); ?></label> 
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
            </p>
            <p>
                <label for="<?php echo esc_attr( $this->get_field_id('product_type') ); ?>"><?php esc_attr_e('Select Product Type:', 'nobo-core'); ?></label>
                <select class="widefat" id="<?php echo esc_attr($this->get_field_id('product_type')); ?>" name="<?php echo esc_attr($this->get_field_name('product_type')); ?>">
                    <option value="top_rated" <?php selected($product_type, 'top_rated'); ?>><?php esc_attr_e('Top Rated', 'nobo-core'); ?></option>
                    <option value="best_selling" <?php selected($product_type, 'best_selling'); ?>><?php esc_attr_e('Best Selling', 'nobo-core'); ?></option>
                    <option value="new_arrivals" <?php selected($product_type, 'new_arrivals'); ?>><?php esc_attr_e('New Arrivals', 'nobo-core'); ?></option>
                    <option value="on_sale" <?php selected($product_type, 'on_sale'); ?>><?php esc_attr_e('On Sale', 'nobo-core'); ?></option>
                    <option value="recently_view" <?php selected($product_type, 'recently_view'); ?>><?php esc_attr_e('Recently Viewed', 'nobo-core'); ?></option>
                </select>
            </p>
            <!-- Items Count Field -->
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('items_count')); ?>"><?php esc_attr_e('Number of Items:', 'nobo-core'); ?></label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('items_count')); ?>" name="<?php echo esc_attr($this->get_field_name('items_count')); ?>" type="number" value="<?php echo esc_attr($items_count); ?>">
            </p>
            <?php
        }

            // Save widget settings
        public function update($new_instance, $old_instance) {
            $instance = [];
            $instance['title'] = (!empty($new_instance['title'])) ? wp_strip_all_tags($new_instance['title']) : '';
            $instance['product_type'] = (!empty($new_instance['product_type'])) ? wp_strip_all_tags($new_instance['product_type']) : '';
            $instance['items_count'] = (!empty($new_instance['items_count'])) ? wp_strip_all_tags($new_instance['items_count']) : '';
            return $instance;
        }


	}
}
