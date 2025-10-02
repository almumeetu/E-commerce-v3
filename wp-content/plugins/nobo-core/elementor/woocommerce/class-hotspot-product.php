<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

class Benariz_Hotspot_Product extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'nt-hotspot-product';
    }

    public function get_title() {
        return __( 'NT Hotspot Product', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-image-hotspot';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    // Fetch WooCommerce products for dropdown selection

    private function get_products() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return [];
        }
    
        $products = wc_get_products( [ 'limit' => -1 ] ); // Fetch all products
        $options = [];
    
        if ( ! empty( $products ) ) {
            foreach ( $products as $product ) {
                if ( $product ) {
                    $options[$product->get_id()] = $product->get_name();
                }
            }
        }
    
        return $options;
    }
    
    

    protected function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Content', 'nobo-core' ),
            ]
        );
    
        $this->add_control(
            'background_image',
            [
                'label' => __( 'Background Image', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );
    
        // Ensure $options is always set
        $options = $this->get_products();
        if (empty($options)) {
            $options = ['' => __('No Products Found', 'nobo-core')];
        }
    
        $this->add_control(
            'hotspots',
            [
                'label' => __( 'Hotspots', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'product_id',
                        'label' => __( 'Select Product', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::SELECT2,
                        'options' => $options,
                        'default' => key($options), // Select first product by default
                        'label_block' => true,
                    ],
                    [
                        'name' => 'position_x',
                        'label' => __( 'Position X (%)', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 50,
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 100,
                            ],
                        ],
                    ],
                    [
                        'name' => 'position_y',
                        'label' => __( 'Position Y (%)', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::SLIDER,
                        'default' => [
                            'size' => 50,
                        ],
                        'range' => [
                            'px' => [
                                'min' => 0,
                                'max' => 100,
                            ],
                        ],
                    ],
                ],
                'default' => [
                    [
                        'product_id' => key($options),
                        'position_x' => ['size' => 50],
                        'position_y' => ['size' => 50],
                    ]
                ],
                'title_field' => '{{{ product_id ? product_id : "Select a Product" }}}',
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
                    '{{WRAPPER}} .hotspot__product-container .f__p-content' => 'align-items: {{VALUE}};',
                ],
                'description' => esc_html__('Choose how the product content should be aligned.', 'nobo-core'),
            ]
        );
    
        $this->end_controls_section();

        //Style Section Starts
        $this->start_controls_section(
            'product_style_section',
            [
                'label' => __( 'Product', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        // Product Image
        $this->add_control(
            'product_image_style',
            [
                'label' => esc_html__('Product Image', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
            // Border Control
            $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name'     => 'product_border',
                'label'    => esc_html__('Image Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .hotspot__product-container .tab__product .f__product-img',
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
                    '{{WRAPPER}} .hotspot__product-container .tab__product .f__product-img' => 'border-radius: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .hotspot__product-container .tab__product .f__product-img img' => 'border-radius: {{SIZE}}{{UNIT}};'
                ],
            ]
        );
        // Rating
        $this->add_control(
            'rating_style',
            [
                'label' => esc_html__('Rating', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_rating_typography',
                'label'=>__('Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .hotspot__product-container .product__review',
			]
		);
        $this->add_control(
			'rating_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#F3C640',
				'selectors' => [
					'{{WRAPPER}} .hotspot__product-container .product__review' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_responsive_control(
            'rating_margin',
            [
                'label' => esc_html__('Margin', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .hotspot__product-container .product__review' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Heading
        $this->add_control(
            'heading_style',
            [
                'label' => esc_html__('Heading', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_name_typography',
                'label'=>__('Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content h6',
			]
		);
        $this->add_control(
			'name_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
				'selectors' => [
					'{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content h6' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_responsive_control(
            'name_padding',
            [
                'label' => esc_html__('Padding', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content h6' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Price
        $this->add_control(
            'price_style',
            [
                'label' => esc_html__('Price', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography',
                'label'=>__('Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content span',
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#111827',
				'selectors' => [
					'{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content span' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_responsive_control(
            'price_padding',
            [
                'label' => esc_html__('Padding', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .hotspot__product-container .featured__author .f__p-content span' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();
        //Style Section Ends
    }
    
    
    
    protected function render()
    {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="hotspot__product">
            <div class="hotspot__product-container">
                <div class="row">
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <div class="hotspot__area">
                            <img src="<?php echo esc_url($settings['background_image']['url']); ?>" alt="Hotspot Background">
                            <?php if (!empty($settings['hotspots'])) : ?>
                                <?php foreach ($settings['hotspots'] as $hotspot):
                                    $product = wc_get_product($hotspot['product_id']);
                                    if (!$product) continue;
                                    ?>
                                    <div class="hotspot" style="left: <?php echo esc_attr($hotspot['position_x']['size']); ?>%; top: <?php echo esc_attr($hotspot['position_y']['size']); ?>%;"
                                         data-product-id="<?php echo esc_attr($product->get_id()); ?>" 
                                         data-product-title="<?php echo esc_attr($product->get_name()); ?>" 
                                         data-product-image="<?php echo esc_url(get_the_post_thumbnail_url($product->get_id())); ?>" 
                                         data-product-price="<?php echo esc_attr($product->get_price_html()); ?>"
                                         data-product-rating="<?php echo esc_attr($product->get_average_rating()); ?>"
                                         >
                                        <span class="hotspot__dot"></span>
                                        <div class="hotspot__popup">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url($product->get_id())); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <div class="single__product-wrapper">
                            <?php 
                            // Display the first product by default
                            if (!empty($settings['hotspots'])) :
                                $first_hotspot = $settings['hotspots'][0];
                                $first_product = wc_get_product($first_hotspot['product_id']);
                                if ($first_product) :
                                ?>
                                <!-- original  -->
                                <div class="tab__area">
                                    <?php 
                                    if (!empty($settings['hotspots'])) :
                                        $first_hotspot = $settings['hotspots'][0];
                                        $first_product = wc_get_product($first_hotspot['product_id']);
                                        if ($first_product) :
                                            $product_id = $first_product->get_id();
                                            $default_image_url = get_the_post_thumbnail_url($product_id, 'full');
                                    ?>
                                    <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($first_product->is_type('variable')); ?>">
                                        <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url($default_image_url); ?>">
                                            <a href="<?php echo esc_url(get_permalink($product_id)); ?>">
                                                <?php echo $first_product->get_image('full'); ?>
                                            </a>
                                        </div>
                                        <div class="featured__author">
                                            <div class="f__p-content">
                                                <!-- Product Rating  -->
                                                <div class="product__review d-flex">
                                                    <?php 
                                                    $average_rating = $first_product->get_average_rating();
                                                    // Convert average rating to number of full stars, half stars, and empty stars
                                                    $full_stars = floor($average_rating);
                                                    $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                                                    $empty_stars = 5 - $full_stars - $half_star;
                                                    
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
                                                <!-- Product Rating  -->
                                                <h6><a href="<?php echo esc_url(get_permalink($product_id)); ?>"><?php echo esc_html($first_product->get_name()); ?></a></h6>
                                                <div class="f__p-price">
                                                    <?php if ($first_product->is_type('variable')) : ?>
                                                        <p class="current__price"><?php echo wc_price($first_product->get_variation_price('min', true)); ?></p>
                                                    <?php else : ?>
                                                        <?php if ($first_product->is_on_sale()) : ?>
                                                            <span class="old__price"><?php echo wc_price($first_product->get_regular_price()); ?></span>
                                                            <p class="current__price"><?php echo wc_price($first_product->get_sale_price()); ?></p>
                                                        <?php else : ?>
                                                            <p class="current__price"><?php echo wc_price($first_product->get_regular_price()); ?></p>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                                <!-- color variation  -->
                                                <ul class="d-flex color-options">
                                                    <?php
                                                    $attributes = $first_product->get_attributes();
                                                    $first = true;


                                                    if (isset($attributes['pa_color'])) {
                                                        $color_terms = wc_get_product_terms($first_product->get_id(), 'pa_color', ['fields' => 'all']);
                                                        
                                                        // Only get variations if the product is of type 'variable'
                                                        $variation_data = $first_product->is_type('variable') ? $first_product->get_available_variations() : [];
                                                        
                                                        // Set the default price for simple and grouped products
                                                        $default_price = '';

                                                        if ($first_product->is_type('simple')) {
                                                            // For simple products, get the price directly
                                                            $default_price = wc_price($first_product->get_price());
                                                        } elseif ($first_product->is_type('grouped')) {
                                                            // For grouped products, get the minimum price of grouped items
                                                            $children_prices = [];
                                                            $children = $first_product->get_children();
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

                                                            if ($first_product->is_type('variable')) {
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
                                                <!-- color variation  -->
                                            </div>
                                        </div>
                                    </div>
                                    <?php 
                                        endif;
                                    endif;
                                    ?>
                                </div>
                                <!-- original  -->
                                
                            <?php 
                                endif;
                            endif; 
                            ?>
                        </div>

                    </div>
                </div>

            </div>

        </div>
        <?php
    }
    
}
$widgets_manager->register( new Benariz_Hotspot_Product() );
?>