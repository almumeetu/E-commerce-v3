<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Benariz_Flip_Product_Slider_Widget extends Benariz_Elementor_Widget_Base {

   public function get_name() {
      return 'flip_product_slider';
   }

   public function get_title() {
      return __( 'NT Flip Product Slider', 'nobo-core' );
   }

   public function get_icon() {
      return 'eicon-slider-album';
   }

   public function get_categories() {
    return array( 'nt-elements', 'woocommerce-elements' );
   }

   protected function _register_controls() {
      $this->start_controls_section(
         'content_section',
         [
            'label' => __( 'Content', 'nobo-core' ),
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
         ]
      );


        // Product Type Dropdown
        $this->add_control(
            'product_type',
            [
                'label' => __( 'Product Type', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'featured',
                'options' => [
                    'featured' => __( 'Featured Products', 'nobo-core' ),
                    'top_rated' => __( 'Top Rated Products', 'nobo-core' ),
                    'on_sale' => __( 'On Sale Products', 'nobo-core' ),
                    'best_selling' => __( 'Best Selling Products', 'nobo-core' ),
                ],
            ]
        );

      // Exclude Products
      $this->add_control(
        'include_products',
        [
            'label' => __( 'Include Products', 'nobo-core' ),
            'type' => \Elementor\Controls_Manager::SELECT2,
            'multiple' => true,
            'label_block' => true,
            'options' => $this->get_all_products(), // Fetch all products to list here
            'description' => __( 'Select products to include in the carousel', 'nobo-core' ),
        ]
    );

      // Number of products to show
      $this->add_control(
         'num_of_products',
         [
            'label' => __( 'Number of Products', 'nobo-core' ),
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3,
         ]
      );

      
        $this->add_control(
            'num_of_columns',
            [
                'label' => __( 'Number of Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '2', 
                'options' => [
                    '1' => __( '1 Column', 'nobo-core' ),
                    '2' => __( '2 Columns', 'nobo-core' ),
                    '3' => __( '3 Columns', 'nobo-core' ),
                    '4' => __( '4 Columns', 'nobo-core' ),
                ],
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
   }

   protected function render() {
    $settings = $this->get_settings_for_display();

    $product_type = $settings['product_type'];
    $num_of_products = $settings['num_of_products'];
    $include_products = !empty($settings['include_products']) ? $settings['include_products'] : [];
    $columns = isset($settings['num_of_columns']) ? $settings['num_of_columns'] : '2';
    $column_class = 'col-lg-' . (12 / $columns);

    // Get product query args based on user selections
    $args = [
        'post_type' => 'product',
        'posts_per_page' => $settings['num_of_products'],
        'post__in' => !empty($settings['include_products']) ? $settings['include_products'] : [],
    ];

    // Handle product type filter
    if ('featured' === $product_type) {
        $args['tax_query'][] = [
            'taxonomy' => 'product_visibility',
            'field' => 'name',
            'terms' => 'featured',
        ];
    } elseif ('on_sale' === $product_type) {
        $args['meta_query'] = [
            [
                'key' => '_sale_price',
                'value' => 0,
                'compare' => '>',
                'type' => 'NUMERIC',
            ],
        ];
    } elseif ('top_rated' === $product_type) {
        $args['meta_key'] = '_wc_average_rating';
        $args['orderby'] = 'meta_value_num';
        $args['order'] = 'DESC';
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) : ?>
      
       
            <div class="f__products-wrapper">
                <div class="">
                    <div class="row">
                        <div class="small__p-wrapper">
                            <div class="row">
                            <?php
                            $loop_count = 3;
                            while ($query->have_posts()) : $query->the_post();
                                $product = wc_get_product(get_the_ID());
                                $gallery_images = $product->get_gallery_image_ids();
                                $gallery_image_urls = [];

                                // Retrieve gallery image URLs
                                if (!empty($gallery_images)) {
                                    foreach ($gallery_images as $gallery_image_id) {
                                        $gallery_image_urls[] = wp_get_attachment_image_url($gallery_image_id, 'medium');
                                    }
                                }

                                // Convert gallery image URLs to a data attribute
                                $gallery_images_data = !empty($gallery_image_urls) ? htmlspecialchars(wp_json_encode($gallery_image_urls), ENT_QUOTES, 'UTF-8') : '';

                                // Get the main product image URL
                                $main_image_url = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                                $dynamic_class_suffix = $loop_count + 1;

                                //Variation images
                                $variation_image_urls = [];

                                if ( $product->is_type('variable') ) {
                                    // Handle variable products (with variations)
                                    $variations = $product->get_available_variations();
                                    if (!empty($variations)) {
                                        foreach ($variations as $variation) {
                                            $variation_image_id = $variation['image_id'];
                                            if (!empty($variation_image_id)) {
                                                $variation_image_urls[] = wp_get_attachment_image_url($variation_image_id, 'medium');
                                            }
                                        }
                                    }
                                } else {
                                    $variation_image_urls[] = $main_image_url;
                                }

                                // Convert variation image URLs to a data attribute
                                $variation_images_data = !empty($variation_image_urls) ? htmlspecialchars(wp_json_encode($variation_image_urls), ENT_QUOTES, 'UTF-8') : '';

                                ?>
                                <div class="<?php echo esc_attr($column_class); ?>">
                                    <div class="f__product f__product-small product-gallery-container" data-product_id="<?php echo esc_attr($product_id); ?>" data-gallery="<?php echo esc_attr($gallery_images_data); ?>" data-variation-images="<?php echo esc_attr($variation_images_data); ?>" data-main-image="<?php echo esc_url($main_image_url); ?>">
                                        <div class="f__product-img f__product-<?php echo esc_attr($dynamic_class_suffix); ?> text-center" data-default_image_url="<?php echo esc_url( $main_image_url ); ?>">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <a href="<?php echo esc_url(the_permalink()); ?>"><?php the_post_thumbnail('full', ['class' => 'img-fluid product-image']); ?></a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="featured__author d-flex">
                                            <div class="f__p-content">
                                                <span><?php echo wp_kses_post(wc_get_product_category_list($product->get_id())); ?></span>
                                                <h6> <a href="<?php echo esc_url(the_permalink()); ?>"><?php the_title(); ?></a></h6>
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
                                                            <span class="old__price"><?php echo wp_kses_post(wc_price($product->get_regular_price() )); ?></span>
                                                            <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_sale_price() )); ?></p>
                                                        <?php else : ?>
                                                            <p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></p>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php $loop_count++;
                            endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
      
    <?php endif;
    wp_reset_postdata();
   }
   


}
$widgets_manager->register( new Benariz_Flip_Product_Slider_Widget() );
