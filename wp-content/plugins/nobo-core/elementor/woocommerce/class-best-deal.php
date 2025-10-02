<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

class Benariz_Best_Deal extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'best-deal';
    }

    public function get_title() {
        return __( 'NT Best Deal', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-product-info';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content Area', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'display_tittle_area',
            [
                'label' => __( 'Display Title Area', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'yes' => __( 'Yes', 'nobo-core' ),
                'no' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Sub Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'TODAYS OFFRE', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'title',
            [
                'label' => __( 'Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Best Deals Of The Day', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'countdown_end_date',
            [
                'label'       => esc_html__( 'Countdown End Date', 'nobo-core' ),
                'type'        => \Elementor\Controls_Manager::DATE_TIME,
                'picker'      => true,
                'default'     => date('Y-m-d H:i:s', strtotime('+56 days 12 hours 40 minutes 13 seconds')),
                'description' => esc_html__( 'Set the end date and time for the countdown.', 'nobo-core' ),
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'product_section',
            [
                'label' => __( 'Product Area', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'include_products',
            [
                'label' => esc_html__( 'Include Products', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'label_block' => true,
                'options' => $this->get_all_products(), // Fetch all products to list here
                'description' => esc_html__( 'Select products to include in the list', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'display_button',
            [
                'label' => __( 'Display Button', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'yes' => __( 'Yes', 'nobo-core' ),
                'no' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'See All Collection', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'display_button' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'button_link',
            [
                'label' => __( 'Button Link', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'show_external' => true,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'condition' => [
                    'display_button' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'top_section_style',
            [
                'label' => __( 'Title Area', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'sub_title_color',
            [
                'label' => __( 'Sub Title Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best-deal-title-wrapper .sub__title' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'title_color',
            [
                'label' => __( 'Title Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best-deal-title-wrapper .main__title' => 'color: {{VALUE}}',
                ],
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'border_color',
            [
                'label' => __( 'Border Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best-deal-title-wrapper .border-line-wrapper hr' => 'background-color: {{VALUE}}',
                ],
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'sub_title_typography',
                'label' => __( 'Sub Title Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .best-deal-title-wrapper .sub__title',
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __( 'Title Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .best-deal-title-wrapper .main__title',
                'condition' => [
                    'display_tittle_area' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button Style', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'display_button' => 'yes',
                ],
            ]
        );
        $this->add_responsive_control(
            'button_alignment',
            [
                'label' => __( 'Button Alignment', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => __( 'Left', 'nobo-core' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'nobo-core' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'flex-end' => [
                        'title' => __( 'Right', 'nobo-core' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .button__wrapper' => 'justify-content: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __( 'Button Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .equipment__btn',
            ]
        );
        $this->start_controls_tabs( 'button_style_tabs' );
        $this->start_controls_tab(
            'button_normal_tab',
            [
                'label' => __( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .equipment__btn' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'button_background_color',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .equipment__btn' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
            'button_hover_tab',
            [
                'label' => __( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_hover_text_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .equipment__btn:hover' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'button_hover_background_color',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .equipment__btn:hover::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
        $this->end_controls_section();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $sub_title = !empty($settings['sub_title']) ? $settings['sub_title'] : 'TODAYS OFFRE';
        $title = !empty($settings['title']) ? $settings['title'] : 'Best Deals Of The Day';
        $countdown_end_date = !empty($settings['countdown_end_date']) ? $settings['countdown_end_date'] : date('Y-m-d H:i:s', strtotime('+56 days 12 hours 40 minutes 13 seconds'));
        $include_products = !empty($settings['include_products']) ? $settings['include_products'] : [];
        $button_text = !empty($settings['button_text']) ? $settings['button_text'] : 'See All Collection';
        $button_link = !empty($settings['button_link']['url']) ? $settings['button_link']['url'] : '#';

        $args = [
            'post_type' => 'product',
            'post__in' => $include_products,
            'tax_query' => [],
        ];
        ?>
        <section class="best__deal-area">
            <div class="container-fluid">
                <?php if ( 'yes' === $settings['display_tittle_area'] ) : ?>
                <div class="best-deal-title-wrapper">
                    <div class="row">
                        <div class="col-xl-7 col-xl-6 col-lg-7">
                            <div class="best-deal-title-wrapper">
                            <span class="sub__title"><?php echo esc_html($sub_title); ?></span>
                            <h2 class="main__title"><?php echo esc_html($title); ?></h2>
                            </div>
                        </div>
                        <div class="col-xxl-2 col-xl-2 col-lg-2 d-none d-xxl-block">
                        </div>
                        <div class="col-xxl-3 col-xl-5 col-lg-5 d-flex count-down-area">
                            <div class="count-down-wrapper">
                                <div class="counters best-deal-counters d-flex" data-countdown_end_date="<?php echo esc_attr($countdown_end_date); ?>">
                                    <div class="count text-center">
                                        <h3 id="countdown-days">56</h3>
                                        <span>Days</span>
                                    </div>
                                    <div class="count text-center">
                                        <h3 id="countdown-hours">12</h3>
                                        <span>Hours</span>
                                    </div>
                                    <div class="count text-center">
                                        <h3 id="countdown-minutes">40</h3>
                                        <span>Mins</span>
                                    </div>
                                    <div class="count text-center">
                                        <h3 id="countdown-seconds">13</h3>
                                        <span>Sec</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php
                $query = new WP_Query( $args );
                if ( $query->have_posts() ) {
                ?>
                <div class="best-deal-product-wrapper">
                    <div class="row">
                        <?php
                        while ($query->have_posts()) : $query->the_post();
                        global $product; 
                        $product_id = $product->get_ID();
                        $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'medium' );
                        $user_id = get_current_user_id();
                        $average_rating = $product->get_average_rating(); // Get the average rating
                        $rating_count = $product->get_review_count(); // Get the number of reviews
                    
                        // Convert average rating to number of full stars, half stars, and empty stars
                        $full_stars = floor($average_rating);
                        $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                        $empty_stars = 5 - $full_stars - $half_star;
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mt-30 single-product-card">
                            <div class="best-deal-item">
                                <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type( 'variable' )) ?>">
                                    <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url( $default_image_url ); ?>">
                                    
                                        <a href="<?php echo the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('full'); ?></a>
                                    
                                        <div class="overlay">
                                            <div class="icons">
                                                <?php 
                                                if($product->is_type('variable')) {
                                                    echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                } else {
                                                    if (benariz_is_product_in_cart($product_id)) { 
                                                        echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
                                                    } else {
                                                            echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                    }
                                                }
                                                
                                                if (benariz_is_product_in_wishlist($user_id, $product_id)) { 
                                                echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
                                                } else {
                                                    echo do_shortcode('[benariz_wishlist_button product_id="'. $product_id .'"]'); 
                                                }
                                                if (benariz_is_product_in_compare_list($user_id, $product_id)) { 
                                                    echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
                                                    } else {
                                                        echo do_shortcode('[benariz_compare_button product_id="'. $product_id .'"]'); 
                                                }
                                                echo do_shortcode('[benariz_quickview_button product_id="'. $product_id .'"]'); 
                                                ?>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="content-area">
                                        <div class="product__review justify-content-center d-flex">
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
                                        </div>
                                        <div class="f__p-content">
                                            <h6><a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a></h6>
                                            <ul class="d-flex color-options">
                                                <?php
                                                $attributes = $product->get_attributes();
                                                $first = true;

                                                if (isset($attributes['pa_color'])) {
                                                    $color_terms = wc_get_product_terms($product->get_id(), 'pa_color', ['fields' => 'all']);
                                                    
                                                    // Only get variations if the product is of type 'variable'
                                                    $variation_data = $product->is_type('variable') ? $product->get_available_variations() : [];
                                                    
                                                    // Set the default price for simple and grouped products
                                                    $default_price = '';

                                                    if ($product->is_type('simple')) {
                                                        // For simple products, get the price directly
                                                        $default_price = wc_price($product->get_price());
                                                    } elseif ($product->is_type('grouped')) {
                                                        // For grouped products, get the minimum price of grouped items
                                                        $children_prices = [];
                                                        $children = $product->get_children();
                                                        foreach ($children as $child_id) {
                                                            $child_product = wc_get_product($child_id);
                                                            if ($child_product) {
                                                                $children_prices[] = $child_product->get_price();
                                                            }
                                                        }
                                                        if (!empty($children_prices)) {
                                                            $default_price = wc_price(min($children_prices));
                                                        }
                                                    }

                                                    foreach ($color_terms as $term) {
                                                        $color_data = get_term_meta($term->term_id, 'benariz_product_color_config', true);
                                                        $color_data = unserialize($color_data);
                                                        $hex_color = esc_attr($color_data['benariz_color_color'] ?? '#000');
                                                        $color_shown = false;
                                                        $active_class = $first ? 'active__border' : '';

                                                        if ($product->is_type('variable')) {
                                                            // Loop through variations for variable products
                                                            foreach ($variation_data as $variation) {
                                                                $variation_color = sanitize_title($variation['attributes']['attribute_pa_color']);
                                                                $term_slug = sanitize_title($term->name);

                                                                // Check if variation color is set to any value or matches the term slug
                                                                if ($variation_color === $term_slug || $variation_color === 'any') {
                                                                    $price = wc_price($variation['display_price']);

                                                                    echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
                                                                    echo '<a href="#" class="color-option ' . esc_attr($term_slug) . '" data-color="' . esc_attr($term_slug) . '" data-price="' . esc_attr($price) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
                                                                    echo '</li>';

                                                                    $color_shown = true;
                                                                    $first = false;
                                                                }
                                                            }
                                                        } else {
                                                            // For simple and grouped products, use the default price
                                                            echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
                                                            echo '<a href="#" class="color-option ' . esc_attr($term->slug) . '" data-color="' . esc_attr($term->slug) . '" data-price="' . esc_attr($default_price) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
                                                            echo '</li>';
                                                            $color_shown = true;
                                                            $first = false;
                                                        }

                                                        // If color wasn't shown in any variation, show it as an option
                                                        if (!$color_shown) {
                                                            echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
                                                            echo '<a href="#" class="color-option ' . esc_attr($term->slug) . '" data-color="' . esc_attr($term->slug) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
                                                            echo '</li>';
                                                            $first = false;
                                                        }
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                        <div class="f__p-price">
                                            <?php if ( esc_attr($product->is_type( 'variable' ) )) : ?>
                                                <?php
                                                // Get variations and prices
                                                $available_variations = $product->get_available_variations();
                                                $min_price = $product->get_variation_price('min', true);
                                                $max_price = $product->get_variation_price('max', true);
                                                ?>
                                                <?php if ( $min_price !== $max_price ) : ?>
                                                    <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                                <?php else : ?>
                                                    <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <?php if ( $product->is_on_sale() ) : ?>
                                                    <span class="old__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                                    <span class="current__price"><?php echo wc_price( $product->get_sale_price() ); ?></span>
                                                <?php else : ?>
                                                    <span class="current__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <?php } ?>
                <?php wp_reset_postdata(); ?>
                <?php if ( 'yes' === $settings['display_button'] ) : ?>
                <div class="button__wrapper" data-animate="bottom">
                    <a href="<?php echo esc_url($button_link); ?>" class="equipment__btn"><?php echo esc_html( $button_text ); ?><i class="ri-arrow-drop-right-line"></i></a>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}
$widgets_manager->register( new Benariz_Best_Deal() );
?>