<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Benariz_Popup_Gallery extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_popup_gallery';
    }

    public function get_title() {
        return __( 'NT Popup Gallery', 'nobo-core' );
    }

    public function get_icon() {
        return 'fa fa-image';
    }

    public function get_categories() {
        return [ 'nt-elements', 'general' ];
    }



    // Register Controls
    protected function _register_controls() {


        // Button Section
        $this->start_controls_section(
            'button_section',
            [
                'label' => __( 'Button', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
    
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Gallery Popup', 'nobo-core' ),
            ]
        );
    
        $this->end_controls_section(); 
        

        // Add Layout Selection Control 

        $this->start_controls_section(
            'layout_selection_section',
            [
                'label' => __( 'Content Selection', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'layout_type',
            [
                'label' => __( 'Select Layout', 'nobo-core' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'gallery',
                'options' => [
                    'gallery' => __( 'Popup Gallery', 'nobo-core' ),
                    'products' => __( 'Products Popup', 'nobo-core' ),
                ],
            ]
        );

        // Product Type (for Products layout only)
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

        $this->end_controls_section();


    
        // Gallery Images Section - show only for 'gallery' layout
        $this->start_controls_section(
            'gallery_section',
            [
                'label' => __( 'Gallery Images', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'layout_type' => 'gallery',
                ],
            ]
        );
            
        $this->add_control(
            'image_gallery',
            [
                'label' => __( 'Add Images', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
            ]
        );
    
        // Add control for captions
        $this->add_control(
            'show_captions',
            [
                'label' => __( 'Show Captions', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
    
        // Add control for columns
        $this->add_control(
            'columns',
            [
                'label' => __( 'Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '6' => __( '6 Columns', 'nobo-core' ),
                    '4' => __( '4 Columns', 'nobo-core' ),
                    '3' => __( '3 Columns', 'nobo-core' ),
                    '2' => __( '2 Columns', 'nobo-core' ),
                    '1' => __( '1 Column', 'nobo-core' ),
                ],
            ]
        );
    
        // Add control for image size
        $this->add_control(
            'image_size',
            [
                'label' => __( 'Image Size', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'full',
                'options' => [
                    'thumbnail' => __( 'Thumbnail', 'nobo-core' ),
                    'medium'    => __( 'Medium', 'nobo-core' ),
                    'large'     => __( 'Large', 'nobo-core' ),
                    'full'      => __( 'Full', 'nobo-core' ),
                    'custom'    => __( 'Custom', 'nobo-core' ),
                ],
            ]
        );

        // Custom Width
        $this->add_control(
            'custom_width',
            [
                'label' => __( 'Custom Width (px)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 2000,
                'default' => 600,
                'condition' => [
                    'image_size' => 'custom',
                ],
            ]
        );

        // Custom Height
        $this->add_control(
            'custom_height',
            [
                'label' => __( 'Custom Height (px)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 2000,
                'default' => 400,
                'condition' => [
                    'image_size' => 'custom',
                ],
            ]
        );

    
        $this->end_controls_section(); // End gallery section






    
        // Style Section for Button
        $this->start_controls_section(
            'style_button_section',
            [
                'label' => __( 'Button', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
    
        $this->add_control(
            'button_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .explore__btn' => 'color: {{VALUE}}',
                ],
            ]
        );
    
        $this->add_control(
            'button_background_color',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .explore__btn' => 'background-color: {{VALUE}}',
                ],
            ]
        );
    
        $this->add_control(
            'button_hover_color',
            [
                'label' => __( 'Hover Text Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .poppup__btn a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );
    
        $this->add_control(
            'button_hover_background_color',
            [
                'label' => __( 'Hover Background Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .poppup__btn a:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );
    
        $this->end_controls_section(); 

    
        // Style Section for Gallery Images
        $this->start_controls_section(
            'gallery_style_section',
            [
                'label' => __( 'Gallery Images', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Add border control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'border',
                'selector' => '{{WRAPPER}} .grid-item img',
            ]
        );

    
        $this->add_control(
            'border_radius',
            [
                'label' => __( 'Border Radius', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .grid-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
    
        $this->add_control(
            'image_spacing',
            [
                'label' => __( 'Spacing (Margin)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .grid-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    
        $this->end_controls_section(); 
    }
   
// Render Function
    protected function render() {
        $settings = $this->get_settings_for_display();
        $button_text = isset($settings['button_text']) ? $settings['button_text'] : __( 'Gallery Popup', 'nobo-core' );

        // Render the button
        echo '<div class="poppup__btn text-center">
                <a href="javascript:void(0);" class="explore__btn" id="openGalleryBtn">' . esc_html($button_text) . '</a>
            </div>';

        // Check the selected layout type
        if ($settings['layout_type'] === 'gallery') {
            // Gallery Popup Layout
            if (!empty($settings['image_gallery'])) {
                $col_class = 'col-xxl-' . (12 / $settings['columns']) . ' col-xl-' . (12 / $settings['columns']) . ' col-md-' . (12 / $settings['columns']) . ' col-sm-6';
                ?>
                <section class="image__gallery image__gallery-popup" id="galleryPopup">
                    <span class="gallery__close" id="closeGalleryBtn">&times;</span>
                    <div class="container-fluid">
                        <div class="row popup-gallery gallery">
                            <?php foreach ($settings['image_gallery'] as $image) :
                                $image_url = $settings['image_size'] === 'custom' 
                                    ? wp_get_attachment_image_url($image['id'], 'full') 
                                    : wp_get_attachment_image_url($image['id'], $settings['image_size']);
                                $img_style = $settings['image_size'] === 'custom' 
                                    ? 'width: ' . esc_attr($settings['custom_width']) . 'px; height: ' . esc_attr($settings['custom_height']) . 'px;'
                                    : '';
                                $caption = wp_get_attachment_caption($image['id']);
                                ?>
                                <div class="<?php echo esc_attr($col_class); ?> popup-item gallery-item mb-25">
                                    <a href="<?php echo esc_url($image_url); ?>" rel="lightbox">
                                        <img src="<?php echo esc_url($image_url); ?>" class="img-fluid" style="<?php echo esc_attr($img_style); ?>">
                                    </a>
                                    <?php if ($settings['show_captions'] === 'yes' && !empty($caption)) : ?>
                                        <p class="image-caption"><?php echo esc_html($caption); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>
                <?php
            }
        } elseif ($settings['layout_type'] === 'products') {
            $product_type = $settings['product_type'];
            $result_type = ucwords(str_replace('_', ' ', $product_type));
            
            // Set default items count
            $items_count = isset($settings['items_count']) ? intval($settings['items_count']) : 10; // Default to 10 if not set
            
            // Custom Query for Products based on type
            $args = [
                'post_type' => 'product',
                'post_status' => 'publish', // Corrected to 'publish'
            ];
            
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
                    $args['tax_query'] = [
                        [
                            'taxonomy' => 'product_visibility',
                            'field' => 'name',
                            'terms' => 'featured',
                        ],
                    ];
                    break;
            
                case 'new_arrivals':
                    $args['orderby'] = 'date';
                    $args['order'] = 'DESC';
                    break;
            
                case 'on_sale':
                    $args['meta_query'] = [
                        [
                            'key' => '_sale_price',
                            'value' => 0,
                            'compare' => '>',
                        ],
                    ];
                    break;
            
                case 'recent_viewed':
                    if (isset($_COOKIE['woocommerce_recently_viewed'])) {
                        $viewed_products = [];

                        if ( isset( $_COOKIE['woocommerce_recently_viewed'] ) && ! empty( $_COOKIE['woocommerce_recently_viewed'] ) ) {
                            // Split the cookie value into an array and sanitize each item as an integer
                            $product_ids = array_map( 'absint', explode( '|', wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) );
                            $viewed_products = array_reverse( $product_ids );
                        }
                        $args['post__in'] = $viewed_products;
                        $args['orderby'] = 'post__in';
                    } else {
                        $args['post__in'] = [0];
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
            



            // Products Popup Layout
            // Check if there are products
            if ($query->have_posts()) : ?>
                <div class="benariz__popup-content2 image__gallery-popup" id="galleryPopup">
                    <span class="close__product gallery__close" id="closeGalleryBtn">&times;</span>
                    <h4>Our Best Trending Product</h4>
                    <div class="related__product-wrapper p-relative">
                        <div class="related__product-title">
                            <div class="swiper__button-wrapper">
                                <div class="swiper-button-prev p-absolute"><i class="fa-light fa-arrow-left"></i></div>
                                <div class="swiper-button-next p-absolute"><i class="fa-light fa-arrow-right"></i></div>
                            </div>
                        </div>
                        <div class="swiper mySwipers">
                            <div class="swiper-wrapper">
                                <?php 
                                // Initialize a counter to track the number of products displayed
                                $counter = 0;
                                // Start a new swiper-slide
                                echo '<div class="swiper-slide"><div class="row">';
                                while ($query->have_posts()) : $query->the_post(); 
                                    ?>
                                    <div class="col-xl-3 col-md-6 col-12">
                                        <div class="f__product-small tab__product">
                                            <div class="f__product-img text-center">
                                                <?php 
                                                // Display product image
                                                $product_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
                                                ?>
                                                <img class="img-fluid" src="<?php echo esc_url($product_image[0]); ?>" alt="<?php the_title(); ?>">
                                                <div class="overlay">
                                                    <div class="icons">
                                                        <a href="#"><i class="fa-light fa-cart-shopping"></i></a>
                                                        <a href="#"><i class="fa-light fa-heart"></i></a>
                                                        <a href="#"><i class="fa-light fa-shuffle"></i></a>
                                                        <a href="#"><i class="fa-light fa-eye"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="featured__author d-flex">
                                                <div class="f__p-content">
                                                    <span><?php echo esc_attr(get_the_terms(get_the_ID(), 'product_cat')[0]->name); ?></span>
                                                    <h6><?php the_title(); ?></h6>
                                                    <ul class="d-flex">
                                                        <li class="brown"><a href="#"></a></li>
                                                        <li class="green"><a href="#"></a></li>
                                                        <li class="red"><a href="#"></a></li>
                                                        <li class="blue"><a href="#"></a></li>
                                                    </ul>
                                                </div>
                                                <div class="f__p-price">
                                                    <span class="old__price">
                                                        <?php echo esc_attr(wc_price(get_post_meta(get_the_ID(), '_regular_price', true))); ?>
                                                    </span>
                                                    <p class="current__price">
                                                        <?php echo esc_attr(wc_price(get_post_meta(get_the_ID(), '_price', true))); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
            
                                    <?php
                                    // Increment the counter
                                    $counter++;
                                    // Check if 4 products have been displayed
                                    if ($counter % 4 == 0) {
                                        // Close the current row and swiper-slide
                                        echo '</div></div>';
                                        // Start a new swiper-slide
                                        echo '<div class="swiper-slide"><div class="row">';
                                    }
                                endwhile;
            
                                // Close any remaining row and swiper-slide
                                echo '</div></div>'; // Closing the last row and slide
            
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
            else : 
                echo '<p>No products found</p>';
            endif; 

            // Reset post data
            wp_reset_postdata();
        }
    }


}

// Register the widget
$widgets_manager->register( new Benariz_Popup_Gallery() );



