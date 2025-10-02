<?php

class Benariz_Custom_Product_Type_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name()
    {
        return 'nt-custom-product-type';
    }
    public function get_title()
    {
        return esc_html__('NT Product Type', 'nobo-core');
    }
    public function get_icon()
    {
        return 'eicon-gallery-group';
    }
    public function get_categories()
    {
        return array( 'nt-elements', 'woocommerce-elements' );
    }
    protected function register_controls()
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'parent_category'
            ,array(
                'label' 		=> esc_html__( 'Select Category', 'nobo-core' )
                ,'type' 		=> 'ts_autocomplete'
                ,'default' 		=> array()
				,'options'		=> array()
				,'autocomplete'	=> array(
					'type'		=> 'taxonomy'
					,'name'		=> 'product_cat'
				)
				,'multiple' 	=> false
				,'sortable' 	=> false
				,'label_block' 	=> true
				,'description' 	=> esc_html__( 'Get direct children of this category', 'nobo-core' )
            )
        );
        $this->add_control(
            'product_type',
            [
                'label' => __('Select Product Type', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'top_rated' => __('Top Rated Products', 'nobo-core'),
                    'best_selling' => __('Best Selling Products', 'nobo-core'),
                    'featured' => __('Featured Products', 'nobo-core'),
                    'new_arrivals' => __('New Arrivals', 'nobo-core'),
                    'on_sale' => __('On Sale Products', 'nobo-core'),
                    'recent_viewed' => __('Recently Viewed Products', 'nobo-core'),
                    //'related'        => __( 'Related Products', 'nobo-core' ),
                    'recommended' => __('Recommended Products', 'nobo-core'),
                ],
                'default' => 'new_arrivals',
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label' => esc_html__('Custom Title', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Show', 'nobo-core'),
                'label_off' => esc_html__('Hide', 'nobo-core'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        $this->add_control(
            'item_custom_title',
            [
                'label' => esc_html__('Description', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'rows' => 6,
                'default' => esc_html__('Default Title', 'nobo-core'),
                'placeholder' => esc_html__('Type your Title here', 'nobo-core'),
                'condition' => [
                    'show_title' => 'yes',
                ]
            ]
        );

        $this->add_control(
            'items_count',
            [
                'label' => __('Total items', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 50,
                'default' => 3,
            ]
        );

        $this->add_control(
            'products_per_slide',
            [
                'label' => __('Number of Items Per Slide', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 50,
                'default' => 3,
            ]
        );

        $this->add_control(
            'default_image',
            [
                'label' => __('Default Image', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/best-selling/product-5.png', // Set the URL to your default image
                ],
            ]
        );
        // $this->add_control(
        //     'total_count',
        //     [
        //         'label' => __( 'Total Items', 'nobo-core' ),
        //         'type' => \Elementor\Controls_Manager::NUMBER,
        //         'min' => 1,
        //         'max' => 50,
        //         'default' => 3,
        //     ]
        // );

        $this->end_controls_section();
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Heading Style', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'label' => esc_html__('Heading Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .best__selling-item .selling__wrapper h4',
            ]
        );
        $this->add_control(
            'heading_color',
            [
                'label' => __('Heading Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .selling__wrapper h4' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'product_style_section',
            [
                'label' => __('Product Style', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'product_heading',
                'label' => esc_html__('Product Title', 'nobo-core'),
                'selector' => '{{WRAPPER}} .selling__wrapper .b__product .b__product-content h6',
            ]
        );
        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .selling__wrapper .b__product .b__product-content h6' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'product_category',
                'label' => esc_html__('Product Category', 'nobo-core'),
                'selector' => '{{WRAPPER}} .selling__wrapper .b__product .b__product-content span',
            ]
        );
        $this->add_control(
            'category_color',
            [
                'label' => __('Category Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .selling__wrapper .b__product .b__product-content>span' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'product_price',
                'label' => esc_html__('Product Price', 'nobo-core'),
                'selector' => '{{WRAPPER}} .selling__wrapper .b__product .b__product-content p',
            ]
        );
        $this->add_control(
            'price_color',
            [
                'label' => __('Price Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .selling__wrapper .b__product .b__product-content p' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'navigation_style_section',
            [
                'label' => __('Navigation Button Style', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon-border_color',
            [
                'label' => __('Border Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .swiper-button-next, .best__selling-item .swiper-button-prev' => 'outline-color: {{VALUE}} !important',
                ],
            ]
        );


        $this->add_control(
            'icon_color',
            [
                'label' => __('Icon Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .best__selling-item .swiper-button-next i, .best__selling-item .swiper-button-prev i' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_section();




    }
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $product_type = $settings['product_type'];
        $items_count = $settings['items_count'];
        $default_image_url = $settings['default_image']['url'];
        $show_title = $settings['show_title'];
        $parent = $settings['parent_category'];

        $result_type = ucwords(str_replace('_', ' ', $product_type));

        $parent = is_array($parent) ? implode('', $parent) : $parent;
        // Custom Query for Products based on type
        $args = [
            'post_type' => 'product',
            //'posts_per_page' => $items_count,
            'post_status' => 'published',
            'tax_query' => [],
        ];
        if ($parent) {
            $tax_query = [
                'relation' => 'AND',
            ];
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field'    => 'id',
                'terms'    => (array)$parent,
                'operator' => 'IN',
                'include_children' => true, 
            ];
            if (isset($args['tax_query'])) {
                $args['tax_query'] = array_merge($args['tax_query'], $tax_query);
            } else {
                $args['tax_query'] = $tax_query;
            }

        }

        switch ($settings['product_type']) {
            case 'top_rated':
                $args['meta_key'] = '_wc_average_rating';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;

            case 'best_selling':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                $args['order'] = 'DESC';
                break;

            case 'featured':
                $featured_tax_query = [
                    [
                        'taxonomy' => 'product_visibility',
                        'field'    => 'name',
                        'terms'    => 'featured',
                    ],
                ];

                // Merge with existing tax_query if any
                if (isset($args['tax_query'])) {
                    $args['tax_query'] = array_merge($args['tax_query'], $featured_tax_query);
                } else {
                    $args['tax_query'] = $featured_tax_query;
                }
                break;

            case 'new_arrivals':
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
                break;

            case 'on_sale':
                $args['meta_query'] = array(
                    array(
                        'key' => '_sale_price',
                        'value' => 0,
                        'compare' => '>',
                    ),
                );
                break;

            case 'recent_viewed':
                if (isset($_COOKIE['woocommerce_recently_viewed'])) {
                    $viewed_products = [];

                    if ( isset( $_COOKIE['woocommerce_recently_viewed'] ) && ! empty( $_COOKIE['woocommerce_recently_viewed'] ) ) {
                        // Sanitize and validate each product ID to ensure they are integers
                        $product_ids = array_filter( 
                            array_map( 'absint', explode( '|', wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) ), 
                            'is_numeric' 
                        );
                        $viewed_products = array_reverse( $product_ids );
                    }                    

                    $args['post__in'] = $viewed_products;
                    $args['orderby'] = 'post__in';
                } else {
                    $args['post__in'] = array(0);
                }
                break;

            case 'recommended':
                $recommended_product_ids = get_combined_recommendations();
                $args['post__in'] = $recommended_product_ids;
                $args['orderby'] = 'post__in'; // Maintain order of recommendations
                break;
        }
        $args['posts_per_page'] = $items_count; 
        $query = new WP_Query($args);

        if ($query->have_posts()) {
            ?>
            <section class="best__selling-item" data-dynamic_class="<?php echo esc_attr($product_type); ?>">
                <div class="">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                            <div class="selling__wrapper top__rated">
                                <div class="selling__title p-relative">
                                    <h4><?php echo ($show_title === 'yes') ? esc_html($settings['item_custom_title']) : esc_html($result_type); ?>
                                    </h4>
                                    <div class="swipper__btn p-absolute">
                                        <div
                                            class="active swiper-button-next swiper-button-next-<?php echo esc_html($product_type); ?>">
                                            <i class="ri-arrow-right-line"></i>
                                        </div>
                                        <div
                                            class="active swiper-button-prev swiper-button-prev-<?php echo esc_html($product_type); ?>">
                                            <i class="ri-arrow-left-line"></i>
                                        </div>
                                    </div>
                                </div>

                                <?php
                                $products_per_slide = !empty($settings['products_per_slide']) ? intval($settings['products_per_slide']) : 3; // Dynamically control products per slide
                                $query = new WP_Query($args);
                                $total_products = $query->found_posts; // Get total number of products
                                $product_count = 0; // Track product count
                                ?>

                                <div class="swiper mySwiperr-<?php echo esc_html($product_type); ?>">
                                    <div class="swiper-wrapper">
                                        <?php
                                        // Loop through products
                                        while ($query->have_posts()) {
                                            $query->the_post();
                                            global $product;
                                            $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                                            static $bg = 1;
                                            
                                            if ($product_count % $products_per_slide === 0) { // Start a new slide
                                                if ($product_count !== 0) { // Close previous slide div if not the first slide
                                                    echo '</div>';
                                                }
                                                echo '<div class="swiper-slide">'; // Start new slide
                                            }

                                            // Product HTML inside the slide
                                            ?>
                                            <div class="b__product">
                                            <div class="b__product-img bp-<?php if ($bg > 8) {
                                                            echo esc_html($bg % 8);
                                                        } else {
                                                            echo esc_html($bg);
                                                        } ?>">
                                                    <a href="<?php echo esc_url(the_permalink()); ?>"> 
                                                        <img src="<?php echo esc_url(wp_get_attachment_image_src($product->get_image_id(), 'thumbnail')[0]); ?>" alt="product">
                                                    </a>
                                                </div>
                                                <?php $bg++; ?>
                                                <div class="b__product-content">
                                                    <h6><a href="<?php echo esc_url(the_permalink()); ?>"><?php the_title(); ?></a></h6>
                                                    <span><?php echo wp_kses_post($categories_name); ?></span>
                                                    <p><?php echo wp_kses_post(wc_price($product->get_price())); ?></p>
                                                </div>
                                            </div>
                                            <?php

                                            $product_count++;
                                        }

                                        // Close the last slide div if it was opened
                                        if ($product_count > 0) {
                                            echo '</div>';
                                        }

                                        wp_reset_postdata(); // Reset post data after query
                                        ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <?php

        } else {
            echo esc_attr(__('No products found.', 'nobo-core'));
        }
    }

}
$widgets_manager->register(new Benariz_Custom_Product_Type_Widget());
?>