<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class Benariz_Product_Grid_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'nt-product-grid';
    }

    public function get_title() {
        return __( 'NT Product Grid', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Tab Labels
        $this->add_control(
            'parent_category',
            [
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
            ]
        );
        $this->add_control(
            'product_type',
            [
                'label' => __( 'Product Type', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'new_arrivals' => __( 'New Arrivals', 'nobo-core' ),
                    'top_rated'    => __( 'Top Rated', 'nobo-core' ),
                    'on_sale'      => __( 'On Sale', 'nobo-core' ),
                    'best_selling' => __( 'Best Selling', 'nobo-core' ),
                ],
                'default' => 'new_arrivals',
            ]
        );

        // Number of items to show
        $this->add_control(
            'items_per_tab',
            [
                'label' => __( 'Items to Show', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 8,
                'min' => 1,
                'max' => 12,
            ]
        );
        // Number of columns
        $this->add_responsive_control(
            'columns',
            [
                'label' => __( 'Grid Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 6,
                'selectors' => [
                    '{{WRAPPER}} .product-grid-swiper .swiper-wrapper' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                    '{{WRAPPER}} .product-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
                
            ]
        );
        $this->add_control(
            'enable_slider',
            [
                'label' => __( 'Enable Slider', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'On', 'nobo-core' ),
                'label_off' => __( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        
        // Number of columns
        $this->add_control(
            'slider_columns',
            [
                'label' => __( 'Slider Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 6,
                'condition' => [
                    'enable_slider' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __( 'Autoplay', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'On', 'nobo-core' ),
                'label_off' => __( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'enable_slider' => 'yes',
                ],
            ]
        );
        
        $this->add_control(
            'autoplay_speed',
            [
                'label' => __( 'Autoplay Speed (ms)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'condition' => [
                    'enable_slider' => 'yes',
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_rating',
            [
                'label'        => esc_html__('Show Rating', 'nobo-core'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'nobo-core'),
                'label_off'    => esc_html__('No', 'nobo-core'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_control(
            'show_category',
            [
                'label'        => esc_html__('Show Category', 'nobo-core'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'nobo-core'),
                'label_off'    => esc_html__('No', 'nobo-core'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'show_color_variation',
            [
                'label'        => esc_html__('Show Variation Color', 'nobo-core'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'nobo-core'),
                'label_off'    => esc_html__('No', 'nobo-core'),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );

        $this->add_responsive_control(
            'overlay_button_position',
            [
                'label' => esc_html__('Icon Position', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'top' => [
                        'title' => esc_html__('Top', 'nobo-core'),
                        'icon' => 'eicon-arrow-up',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'nobo-core'),
                        'icon' => 'eicon-menu-bar',
                    ],
                    'bottom' => [
                        'title' => esc_html__('Bottom', 'nobo-core'),
                        'icon' => 'eicon-arrow-down',
                    ],
                ],
                'default' => 'bottom',
                'selectors_dictionary' => [
                    'top' => 'align-items: start !important; top: 60px !important;',
                    'center' => 'align-items: center; bottom: unset;',
                    'bottom' => 'align-items: end; bottom: 40px;',
                ],
                'selectors' => [
                    '{{WRAPPER}} .custom__product-widget .tab__area .tab__product .f__product-img .overlay .icons' => '{{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'content_align_items',
            [
                'label'   => esc_html__('Content Alignment', 'nobo-core'),
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'start' => [
                        'title' => esc_html__('Start', 'nobo-core'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'nobo-core'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'end' => [
                        'title' => esc_html__('End', 'nobo-core'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default' => 'center',
                'toggle'  => true,
                'selectors' => [
                    '{{WRAPPER}} .custom__product-widget .f__p-content' => 'align-items: {{VALUE}};',
                ],
                'description' => esc_html__('Choose how the product content should be aligned.', 'nobo-core'),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'product_style_section',
            [
                'label' => __( 'Product', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_category_typography',
                'label'=>__('Category Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-content .f__p-category',
                'condition' => [
                    'show_category' => 'yes',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_rating_typography',
                'label'=>__('Rating Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .custom__product-widget .product__review',
                'condition' => [
                    'show_rating' => 'yes',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_name_typography',
                'label'=>__('Heading Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-content h6',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'old_price_typography',
                'label'=>__('Old Price Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-price .old__price span',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_price_typography',
                'label'=>__('New Price Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-price .current__price span',
			]
		);
        $this->add_control(
			'category_color',
			[
				'label' => esc_html__( 'Category Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#414652',
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-content .f__p-category' => 'color: {{VALUE}}',
				],
                'condition' => [
                    'show_category' => 'yes',
                ],
			]
		);
        $this->add_control(
			'rating_color',
			[
				'label' => esc_html__( 'Rating Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#F3C640',
				'selectors' => [
					'{{WRAPPER}} .custom__product-widget .product__review' => 'color: {{VALUE}}',
				],
                'condition' => [
                    'show_rating' => 'yes',
                ],
			]
		);
        $this->add_control(
			'name_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-content h6' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'old_price_color',
			[
				'label' => esc_html__( 'Old Price Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#70747D',
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-price .old__price span' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Current Price Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-price .current__price span' => 'color: {{VALUE}};',
				],
			]
		);
        // Border Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'product_border',
                'label'    => esc_html__('Image Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .tab__product .f__product-img',
            ]
        );

        // Border Radius Control
        $this->add_control(
            'product_border_radius',
            [
                'label'      => esc_html__('Image Border Radius', 'nobo-core'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tab__product .f__product-img' => 'border-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .tab__product .f__product-img img' => 'border-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .tab__product .f__product-img .overlay' => 'border-radius: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->start_controls_tabs(
            'style_tabs'
        );
        
        $this->start_controls_tab(
            'style_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'normal_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#A57E60',
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'normal_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        $this->start_controls_tab(
            'style_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'hover_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i:hover' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#A57E60',
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay:hover i:hover' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        // Border Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'icon_border',
                'label'    => esc_html__('Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .tab__product .f__product-img .overlay i',
            ]
        );

        // Border Radius Control
        $this->add_control(
            'icon_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'nobo-core'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tab__product .f__product-img .overlay i' => 'border-radius: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'discount_style_section',
            [
                'label' => __( 'Discount', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'discount_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .product__discount' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'discount_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .product__discount' => 'background: {{VALUE}};',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'discount_typography',
                'label'=>__('Category Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .tab__area .tab__product .f__product-img .product__discount',
			]
		);
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'discount_border',
                'label'    => esc_html__('Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .tab__product .f__product-img .product__discount',
            ]
        );
        $this->add_control(
            'discount_border_radius',
            [
                'label'      => esc_html__('Border Radius', 'nobo-core'),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors'  => [
                    '{{WRAPPER}} .tab__product .f__product-img .product__discount' => 'border-radius: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'bg_style_section',
            [
                'label' => __( 'Background', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'product_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'bg_style_section_2',
            [
                'label' => __( 'Background Overlay', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'overlay_bg_color',
			[
				'label' => esc_html__( 'Overlay Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $items_per_tab = $settings['items_per_tab'];
        $columns = isset($settings['columns']) ? $settings['columns'] : 4;
        $product_type = $settings['product_type'];
        $parent = $settings['parent_category'];
    
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $items_per_tab,
            'tax_query' => [],
        ];
    
        if ($parent) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field'    => 'id',
                'terms'    => (array)$parent,
                'operator' => 'IN',
                'include_children' => true, 
            ];
            $args['tax_query'] = $tax_query;
        }
    
        switch ($product_type) {
            case 'new_arrivals':
                $args['orderby'] = 'date';
                $args['order'] = 'DESC';
                break;
            case 'top_rated':
                $args['meta_key'] = '_wc_average_rating';
                $args['orderby'] = 'meta_value_num';
                break;
            case 'on_sale':
                $args['meta_query'] = [
                    [
                        'key' => '_sale_price',
                        'value' => '',
                        'compare' => '!=',
                    ],
                ];
                break;
            case 'best_selling':
                $args['meta_key'] = 'total_sales';
                $args['orderby'] = 'meta_value_num';
                break;
            default:
                wp_send_json_error('Unknown product type');
                return;
        }
    
        $query = new WP_Query($args);
    
        if ($query->have_posts()) {
            ?>
            <div class="custom__product-widget"> 
                <?php if ('yes' === $settings['enable_slider']) : ?>
                    <div class="swiper swiper-container product-grid-swiper"
                         data-enable-slider="<?php echo esc_attr($settings['enable_slider']); ?>" 
                         data-columns="<?php echo esc_attr($settings['slider_columns']); ?>"
                         data-autoplay="<?php echo isset($settings['autoplay']) ? esc_attr($settings['autoplay']) : 'no'; ?>"
                         data-autoplay-speed="<?php echo isset($settings['autoplay_speed']) ? esc_attr($settings['autoplay_speed']) : '3000'; ?>">
                        <div class="swiper-wrapper">
                <?php else : ?>
                    <div class="product-grid"
                         style="display: grid; gap: 20px;">
                <?php endif; ?>
                        <?php while ($query->have_posts()) : $query->the_post();
                            global $product;
                            $product_id = $product->get_ID();
                            $default_image_url = wp_get_attachment_image_url($product->get_image_id(), 'medium');
                            $user_id = get_current_user_id();
                            $categories_name = wc_get_product_category_list($product_id, ', ');

                            $average_rating = $product->get_average_rating();
                            // Convert average rating to number of full stars, half stars, and empty stars
                            $full_stars = floor($average_rating);
                            $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - $full_stars - $half_star;
                        ?>
                            <div class="<?php echo ('yes' === $settings['enable_slider']) ? 'swiper-slide' : 'grid-item'; ?>">
                                <div class="product__grid-content">
                                    <div class="tab__area">
                                        <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type('variable')); ?>">
                                            <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url($default_image_url); ?>">
                                                <?php 
                                                    $regular_price = (float) $product->get_regular_price();
                                                    $sale_price = (float) $product->get_sale_price();
                                                    
                                                    if ($regular_price > 0 && $sale_price > 0) {
                                                        $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                                        echo '<span class="product__discount">' . esc_html($discount) . '% Off</span>';
                                                    }
                                                ?>
                                                <a href="<?php echo esc_url(get_permalink()); ?>">
                                                    <?php echo woocommerce_get_product_thumbnail('full'); ?>
                                                </a>
                                                <div class="overlay">
                                                    <div class="icons">
                                                        <?php 
                                                        if ($product->is_type('variable')) {
                                                            echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                        } else {
                                                            if (benariz_is_product_in_cart($product_id)) { 
                                                                echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
                                                            } else {
                                                                echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                            }
                                                        }
                                                        
                                                        if (benariz_is_product_in_wishlist($user_id, $product_id)) { 
                                                            echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
                                                        } else {
                                                            echo do_shortcode('[benariz_wishlist_button product_id="'. $product_id .'"]'); 
                                                        }
                                                        
                                                        if (benariz_is_product_in_compare_list($user_id, $product_id)) { 
                                                            echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
                                                        } else {
                                                            echo do_shortcode('[benariz_compare_button product_id="'. $product_id .'"]'); 
                                                        }
                                                        echo do_shortcode('[benariz_quickview_button product_id="'. $product_id .'"]'); 
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="featured__author">
                                                <div class="f__p-content d-flex">
                                                    <?php if ( 'yes' === $settings['show_rating'] ) : ?>
                                                        <div class="product__review d-flex">
                                                            <?php 
                                                            for ($i = 0; $i < $full_stars; $i++) {
                                                                echo '<i class="ri-star-fill"></i>';
                                                            }
                                                            if ($half_star) {
                                                                echo '<i class="ri-star-half-line"></i>';
                                                            }
                                                            for ($i = 0; $i < $empty_stars; $i++) {
                                                                echo '<i class="ri-star-line"></i>'; 
                                                            }
                                                            ?>                                                                            
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ( 'yes' === $settings['show_category'] ) : ?>
                                                        <span class="f__p-category"><?php echo wp_kses_post($categories_name); ?></span>
                                                    <?php endif; ?>
                                                    
                                                    <h6><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h6>
                                                    <div class="f__p-price">
                                                        <?php if ($product->is_type('variable')) : ?>
                                                            <p class="current__price"><?php echo wc_price($product->get_variation_price('min', true)); ?></p>
                                                        <?php else : ?>
                                                            <?php if ($product->is_on_sale()) : ?>
                                                                <span class="old__price"><?php echo wc_price($product->get_regular_price()); ?></span>
                                                                <p class="current__price"><?php echo wc_price($product->get_sale_price()); ?></p>
                                                            <?php else : ?>
                                                                <p class="current__price"><?php echo wc_price($product->get_regular_price()); ?></p>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ( 'yes' === $settings['show_color_variation'] ) : ?>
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
                                                    <?php endif; ?>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div> 
                </div> 
            <?php
        } else {
            echo __('No products found', 'benariz');
        }
    }
    
}
$widgets_manager->register( new Benariz_Product_Grid_Widget() );
