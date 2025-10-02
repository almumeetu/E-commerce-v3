<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class Benariz_Brand_Carousel extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-brand-carousel";
    }

    public function get_title() {
        return esc_html__("NT Brand Carousel", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'eicon-carousel';
    }

    protected function register_controls() {
        $this->start_controls_section(
            'carousel_settings',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slides_per_view',
            [
                'label' => __('Slides Per View', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 10,
                'description' => __('Set the number of slides visible at a time.', 'nobo-core'),
                'condition' => [
                    'enable_slider' => 'yes', 
                ],
            ]
        );

        $this->add_control(
            'enable_slider',
            [
                'label' => __('Enable Slider', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'default' => 'yes',
                'options' => [
                    'yes' => __('Yes', 'nobo-core'),
                    'no' => __('No', 'nobo-core'),
                ],
            ]
        );
        $this->add_control(
            'select_brand_layout',
            [
                'label' => __('Select Layout', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'default' => 'layout-1',
                'options' => [
                    'layout-1' => __('Layout 1', 'nobo-core'),
                    'layout-2' => __('Layout 2', 'nobo-core'),
                ],
                'condition' => [
                    'enable_slider' => 'no',
                ],
            ]
        );
        $this->add_control(
            'items_to_show',
            [
                'label' => __('Total Items to Show', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 8,
                'min' => 2,
                'max' => 8,
                'description' => __('Set the number of Items between 2 to 8.', 'nobo-core'),
            ]
        );
        $this->add_control(
            'select_column',
            [
                'label' => __('Grid Columns', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => __('2 Column', 'nobo-core'),
                    '3' => __('3 Column', 'nobo-core'),
                    '4' => __('4 Column', 'nobo-core'),
                ],
                'condition' => [
                    'enable_slider' => 'no',
                    'select_brand_layout' => 'layout-2',
                ],
            ]
        );
        $this->add_responsive_control(
            'grid_columns',
            [
                'label' => __('Grid Columns', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'condition' => [
                    'enable_slider' => 'no',
                    'select_brand_layout' => 'layout-1',
                ],
                'description' => __('Number of columns in the grid.', 'esoftzino-core'),
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => __('Autoplay Delay (ms)', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 1000,
                'min' => 0,
                'description' => __('Set the delay for autoplay in milliseconds.', 'nobo-core'),
                'condition' => [
                    'enable_slider' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'right_title',
            [
                'label' => __( 'Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'More Then 500+ Brand Are Connected With Us', 'nobo-core' ),
                'label_block' => true,
                'rows' => 2,
            ]
        );
        $this->add_control(
            'right_description',
            [
                'label' => __( 'Description', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments.', 'nobo-core' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'See All Brands', 'nobo-core' ),
                'label_block' => true,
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
            ]
        );
        $this->end_controls_section();

        // Next and Prev btn 
        $this->start_controls_section(
            'navigation_section',
            [
                'label' => __('Navigation', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => __('Show Navigation Arrows', 'nobo-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'nobo-core'),
                'label_off' => __('Hide', 'nobo-core'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();


        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Carousel Background', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'background',
                'label' => __('Background', 'nobo-core'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .benariz__brand-carousel',
            ]
        );


        $this->end_controls_section();

        $this->start_controls_section(
            'brand_image_style_section',
            [
                'label' => __('Brand Image', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'brand_image_border',
                'label' => __('Image Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .brand-image',
            ]
        );

        $this->add_control(
            'brand_image_border_radius',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .brand-image' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        // Get the user-defined slides per view and grid columns
        $slides_per_view = $settings['slides_per_view'];
        $auto_play = $settings['autoplay_delay'];
        $grid_columns = isset($settings['grid_columns']) ? $settings['grid_columns'] : 4; // Default to 4 columns for grid
        $is_slider_enabled = isset($settings['enable_slider']) && $settings['enable_slider'] === 'yes';
        $items_to_show = isset($settings['items_to_show']) ? $settings['items_to_show'] : 8;
        $select_column = isset($settings['select_column']) ? $settings['select_column'] : 4;
        $item_classes = '';

        $row_count = ceil($items_to_show / $select_column);

        if( $row_count == 3 ) {
            if( $select_column == 4 ) {
                $item_classes = 'col-xl-3 col-lg-3 col-md-3 col-sm-4 col-6 brand-single-item';
            } else if( $select_column == 3 ) {
                $item_classes = 'col-xl-4 col-lg-4 col-md-4 col-sm-4 col-6 brand-single-item-3col';
            } else if( $select_column == 2 ) {
                $item_classes = 'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 brand-single-item-2col';
            }
        } else if( $row_count == 2 ) {
            if( $select_column == 4 ) {
                $item_classes = 'col-xl-3 col-lg-3 col-md-3 col-sm-4 col-6 brand-single-item';
            } else if( $select_column == 3 ) {
                $item_classes = 'col-xl-4 col-lg-4 col-md-4 col-sm-4 col-6 brand-single-item-3col';
            } else if( $select_column == 2 ) {
                $item_classes = 'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 brand-single-item-2col';
            }
        } else if( $row_count == 1 ) {
            if( $select_column == 4 ) {
                $item_classes = 'col-xl-3 col-lg-3 col-md-3 col-sm-4 col-6 brand-single-item brand-single-item-1row';
            } else if( $select_column == 3 ) {
                $item_classes = 'col-xl-4 col-lg-4 col-md-4 col-sm-4 col-6 brand-single-item-3col';
            } else if( $select_column == 2 ) {
                $item_classes = 'col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 brand-single-item-2col';
            }
        }

        $args = array(
            'post_type' => 'benariz_brand_logo',
            'posts_per_page' => $items_to_show,
        );

        $brands_query = new WP_Query($args);

        if ($brands_query->have_posts()) :
            // If slider is enabled, display the carousel
            if ($is_slider_enabled) :
            ?>
                <div class="benariz__brand-carousel" data-auto_play="<?php echo esc_attr($auto_play); ?>"
                    data-slides_per_view="<?php echo esc_attr($slides_per_view); ?>">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                            <?php while ($brands_query->have_posts()):
                                $brands_query->the_post();
                                $brand_link = get_post_meta(get_the_ID(), 'ts_brand_url', true);
                                $escaped_link = esc_url($brand_link);
                                ?>
                                <div class="swiper-slide">
                                    <?php if (has_post_thumbnail()): ?>
                                        <a href="<?php echo esc_url($escaped_link); ?>" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>"
                                                alt="<?php echo esc_attr(get_the_title()); ?>" class="brand-image">
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <!-- Navigation Arrows -->
                        <?php if ($settings['show_navigation'] === 'yes'): ?>
                            <div class="benariz__carousel-btn">
                                <div class="swiper-button-next">
                                    <i class="fa-light fa-arrow-right"></i>
                                </div>
                                <div class="swiper-button-prev">
                                    <i class="fa-light fa-arrow-left"></i>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php
            else : // If slider is disabled, display a grid layout
                if( $settings['select_brand_layout'] =='layout-1') :
            ?>
                <div class="benariz__brand-grid" style="display: grid; grid-template-columns: repeat(<?php echo esc_attr($grid_columns); ?>, 1fr); gap: 20px;">
                    <?php while ($brands_query->have_posts()):
                        $brands_query->the_post();
                        $brand_link = get_post_meta(get_the_ID(), 'ts_brand_url', true);
                        $escaped_link = esc_url($brand_link);
                        ?>
                        <div class="brand-item">
                            <?php if (has_post_thumbnail()): ?>
                                <a href="<?php echo esc_url($escaped_link); ?>" target="_blank" rel="noopener noreferrer">
                                    <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>" class="brand-image">
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php
            else: 
            ?>
            <div class="brand__area-v2">
                <div class="container-fluid">
                    <div class="row brand-area-wrapper">
                        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                            <div class="brand-left-area">
                                <div class="row">
                                    <?php while ($brands_query->have_posts()):
                                        $brands_query->the_post();
                                        $brand_link = get_post_meta(get_the_ID(), 'ts_brand_url', true);
                                        $escaped_link = esc_url($brand_link);
                                    ?>
                                    <div class="<?php echo esc_attr( $item_classes ); ?>">
                                        <?php if (has_post_thumbnail()): ?>
                                        <a href="<?php echo esc_url($escaped_link); ?>" target="_blank" rel="noopener noreferrer">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="brand-image">
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                            <div class="brand-right-area">
                                <h4><?php echo esc_html( $settings['right_title'] ); ?></h4>
                                <p><?php echo esc_html( $settings['right_description'] ); ?></p>
                                <div class="buttom__wrapper" data-animate="bottom">
                                    <a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="equipment__btn"><?php echo esc_html( $settings['button_text'] ); ?><i class="ri-arrow-drop-right-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            endif;
            endif;

        endif;

        wp_reset_postdata();
    }


}
$widgets_manager->register(new Benariz_Brand_Carousel());

