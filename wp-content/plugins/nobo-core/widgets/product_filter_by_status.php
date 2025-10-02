<?php
add_action('widgets_init', 'benariz_product_filter_by_status');

function benariz_product_filter_by_status()
{
	register_widget('Benariz_Product_Filter_By_Status');
}

if( !class_exists('Benariz_Product_Filter_By_Status') ){
	class Benariz_Product_Filter_By_Status extends WP_Widget {

		function __construct() {
			$widgetOps = array('classname' => 'product__filter-status', 'description' => esc_html__('Product filter by Status', 'nobo-core'));
			parent::__construct('benariz_product_filter_by_status', esc_html__('SZ Product filter by Status', 'nobo-core'), $widgetOps);
		}

		function widget( $args, $instance ) {
            echo wp_kses_post($args['before_widget']);
        
            if (!empty($instance['title'])) {
                echo wp_kses_post($args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title']);
            }
    
            // Display the stock status checkboxes
            $this->display_stock_status_filter();
            
            echo wp_kses_post($args['after_widget']);
			
		}

        // Display the stock status checkboxes
        public function display_stock_status_filter() {
            $onsale_count = $this->get_product_count_by_status('onsale');
            $instock_count = $this->get_product_count_by_status('instock');
            ?>
            
                <label><input class="filter__status" type="checkbox" name="filters[]" value="onsale"> On Sale (<?php echo esc_attr($onsale_count); ?>)</label><br>
                <label><input class="filter__status" type="checkbox" name="filters[]" value="instock"> In Stock (<?php echo esc_attr($instock_count); ?>)</label><br>
            
            <?php
        }
        private function get_product_count_by_status($status) {
            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => -1,
                'post_status'    => 'publish',
            );
        
            if ($status === 'onsale') {
                $product_ids_on_sale = wc_get_product_ids_on_sale();
                $args['post__in'] = $product_ids_on_sale;
            } elseif ($status === 'instock') {
                $args['meta_query'] = array(
                    array(
                        'key'     => '_stock_status',
                        'value'   => 'instock',
                        'compare' => '=',
                    ),
                );
            }
        
            $query = new WP_Query($args);
        
            return $query->found_posts;
        }

        // Widget settings form in the admin
        public function form($instance) {
            $title = !empty($instance['title']) ? $instance['title'] : __('Stock Status Filter', 'nobo-core');
            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_attr_e('Title:', 'nobo-core'); ?></label> 
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
            </p>
            <?php
        }

            // Save widget settings
        public function update($new_instance, $old_instance) {
            $instance = array();
            $instance['title'] = (!empty($new_instance['title'])) ? wp_strip_all_tags($new_instance['title']) : '';
            return $instance;
        }


	}
}

