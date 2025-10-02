<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Benariz_Product_Carousel_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_product_carousel';
    }

    public function get_title() {
        return __( 'NT Product Carousel', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-slider-push';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {

        // Content tab
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'first_level'
            ,array(
                'label' 		=> esc_html__( 'Only display the first level', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '0'
				,'return_value' => '1'			
                ,'description' 	=> ''
            )
        );

        $this->add_control(
            'parent_category'
            ,array(
                'label' 		=> esc_html__( 'Parent Category', 'nobo-core' )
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
				,'condition'	=> array( 'first_level!' => '1' )
            )
        );

        $this->add_control(
            'child_of'
            ,array(
                'label' 		=> esc_html__( 'Child of', 'nobo-core' )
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
				,'description' 	=> esc_html__( 'Get all descendents of this category', 'nobo-core' )
				,'condition'	=> array( 'first_level!' => '1' )
            )
        );

        // Product Type Dropdown
        $this->add_control(
            'product_type',
            [
                'label' => esc_html__( 'Product Type', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'featured',
                'options' => [
                    'featured' => esc_html__( 'Featured Products', 'nobo-core' ),
                    'top_rated' => esc_html__( 'Top Rated Products', 'nobo-core' ),
                    'on_sale' => esc_html__( 'On Sale Products', 'nobo-core' ),
                    'best_selling' => esc_html__( 'Best Selling Products', 'nobo-core' ),
                ],
            ]
        );

        // Number of Products
        $this->add_control(
            'number_of_products',
            [
                'label' => esc_html__( 'Number of Products', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );

            // Exclude Products
        $this->add_control(
            'include_products',
            [
                'label' => esc_html__( 'Include Products', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'multiple' => true,
                'label_block' => true,
                'options' => $this->get_all_products(), // Fetch all products to list here
                'description' => esc_html__( 'Select products to include in the carousel', 'nobo-core' ),
            ]
        );

        $this->end_controls_section();

        // Style tab for slider
        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Slider Settings', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'auto_play',
            [
                'label' => esc_html__( 'Autoplay', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'nobo-core' ),
                'label_off' => esc_html__( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay_speed',
            [
                'label' => esc_html__( 'Autoplay Speed (ms)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'condition' => [
                    'auto_play' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'slider_navigation',
            [
                'label' => esc_html__( 'Slider Navigation', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'nobo-core' ),
                'label_off' => esc_html__( 'Hide', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_category',
            [
                'label' => esc_html__( 'Category', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography',
				'selector' => '{{WRAPPER}} .featured__author span a',
			]
		);
        $this->add_control(
			'category_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author span a' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_title',
            [
                'label' => esc_html__( 'Title', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .featured__author h6',
			]
		);
        $this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author h6' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_price',
            [
                'label' => esc_html__( 'Price', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography',
				'selector' => '{{WRAPPER}} .current__price span',
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .current__price span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_navigation',
            [
                'label' => esc_html__( 'Navigation Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition'=>[
                    'slider_navigation'=>'yes'
                ]
            ]
        );
        $this->add_control(
			'navigation_color',
			[
				'label' => esc_html__( 'Icon Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .product__carousel .swiper-button-next i, .product__carousel .swiper-button-prev i' => 'color: {{VALUE}}',
				],
                
			]
		);
        $this->add_control(
			'navigation_outline_color',
			[
				'label' => esc_html__( 'Border Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .product__carousel .swiper-button-next i, .product__carousel .swiper-button-prev i' => 'outline-color: {{VALUE}}',
				],
                
			]
		);
        $this->end_controls_section();
    }

  
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $auto_play = $settings['auto_play'];
        $autoplay_speed = $settings['autoplay_speed'];
        $slider_navigation = $settings['slider_navigation'];
        $first_level = $settings['first_level'];
        $parent = $settings['parent_category'];
        $child_of = $settings['child_of'];

        $product_type = $settings['product_type'];
        $number_of_products = $settings['number_of_products'];
        $include_products = !empty($settings['include_products']) ? $settings['include_products'] : [];

        if ($first_level) {
            $parent = $child_of = 0;
        }
    
        $parent = is_array($parent) ? implode('', $parent) : $parent;
        $child_of = is_array($child_of) ? implode('', $child_of) : $child_of;

        // Get product query args based on user selections
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $settings['number_of_products'],
            'post__in' => !empty($settings['include_products']) ? $settings['include_products'] : [],
            'tax_query' => []
        ];

        if ($parent || $child_of) {
            $tax_query = [
                'relation' => 'AND',
            ];

            if ($parent) {
                $tax_query[] = [
                    'taxonomy' => 'product_cat',
                    'field'    => 'id',
                    'terms'    => (array)$parent,
                    'operator' => 'IN',
                    'include_children' => false, 
                ];
            }

            if ($child_of) {
                $tax_query[] = [
                    'taxonomy' => 'product_cat',
                    'field'    => 'id',
                    'terms'    => (array)$child_of,
                    'operator' => 'IN',
                    'include_children' => true, 
                ];
            }

            $args['tax_query'] = $tax_query;
        }

        if ( 'featured' === $settings['product_type'] ) {
            $args['tax_query'][] = [
                'taxonomy' => 'product_visibility',
                'field' => 'name',
                'terms' => 'featured',
            ];
        } elseif ( 'on_sale' === $settings['product_type'] ) {
            $args['meta_query'] = [
                [
                    'key' => '_sale_price',
                    'value' => 0,
                    'compare' => '>',
                    'type' => 'NUMERIC',
                ]
            ];
        } elseif ( 'top_rated' === $settings['product_type'] ) {
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
        }

        // The WP Query
        $query = new WP_Query($args);



        if ( $query->have_posts() ) : ?>
        
           
                <div class="f__products-wrapper">
                    <div class="f__product-carousel">

                        
                        <div class="row">
                    
                            <div class="swiper mySwiperr product__carousel" data-auto_play="<?php echo esc_html( $auto_play ); ?>" data-autoplay_speed="<?php echo esc_html( $autoplay_speed ); ?>">
                                <div class="swiper-wrapper">
                                    <?php while ( $query->have_posts() ) : $query->the_post(); global $product; 
                                    $product_id = $product->get_ID();
                                    $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
                                    $categories_name = wc_get_product_category_list($product_id, ', ');
                                    // echo $default_image_url;
                                    ?>
                                        <div class="swiper-slide f__product" data-product_id="<?php echo esc_attr($product_id); ?>">
                                            <div class="benariz_product_image f__product-img f__product-1 text-center" data-default_image_url="<?php echo esc_url( $default_image_url ); ?>">
                                                <a href="<?php echo  esc_url(the_permalink()); ?>"> <?php echo wp_kses_post( woocommerce_get_product_thumbnail('full') ); ?></a>
                                            </div>
                                            <div class="featured__author d-flex">
                                            <div class="f__p-content">
                                                    <span><?php echo wp_kses_post($categories_name); ?></span>
                                                    <h6><a href="<?php echo esc_url(the_permalink()); ?>"><?php the_title(); ?></a></h6>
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
                                                            <span class="old__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></span>
                                                            <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_sale_price() )); ?></p>
                                                        <?php else : ?>
                                                            <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></p>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                </div>

                                <?php if ( $settings['slider_navigation'] === 'yes' ) : ?>
                                    <div class="swiper-button-next"><i class="ri-arrow-right-line"></i></div>
                                    <div class="swiper-button-prev"><i class="ri-arrow-left-line"></i></div>
                                <?php endif; ?>
                            </div>
                    
                        </div>
                    </div>
                </div>
          
           
            <?php endif;

            // Reset the global post object after the query
            wp_reset_postdata();
    }     
    
}
$widgets_manager->register( new Benariz_Product_Carousel_Widget() );
