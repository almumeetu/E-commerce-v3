<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class Benariz_Upcoming_Product_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'nt-upcoming-product';
    }

    public function get_title() {
        return __( 'NT Upcoming Product', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-cart';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'banner_section',
            [
                'label' => esc_html__( 'Top Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'banner_sub_heading',
			[
				'label' => esc_html__( 'Sub Heading', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Coming Soon', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
			]
		);
        $this->add_control(
			'banner_heading',
			[
				'label' => esc_html__( 'Heading', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 1,
				'default' => esc_html__( 'Upcoming New Arrival', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your heading here', 'nobo-core' ),
			]
		);
        $this->add_control(
            'show_description',
            [
                'label' => __( 'Show Description', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
			'description-area',
			[
				'label' => esc_html__( 'Description', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Expect a vibrant mix of sustainable materials, gender-fluid silhouettes, & eye-catching colors that resonate with a new generation of fashion.', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your description here', 'nobo-core' ),
                'condition' => [
                    'show_description' => 'yes',
                ],
			]
		);
        $this->add_control(
            'show_count_down',
            [
                'label' => esc_html__( 'Show Counter', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'nobo-core' ),
                'label_off' => esc_html__( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'autoplay_enable',
            [
                'label' => esc_html__('Enable Autoplay', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__('Yes', 'nobo-core'),
                'label_off' => esc_html__('No', 'nobo-core'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'autoplay_delay',
            [
                'label' => esc_html__('Autoplay Delay (ms)', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1000,
                'step' => 500,
                'default' => 2000,
                'condition' => [
                    'autoplay_enable' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'button_section',
            [
                'label' => esc_html__( 'Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'button_text',
			[
				'label' => esc_html__( 'Text', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'See All Collections', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your title here', 'nobo-core' ),
			]
		);
        $this->add_control(
			'button_url',
			[
				'label' => esc_html__( 'Url', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::URL,
				'options' => [ 'url', 'is_external', 'nofollow' ],
				'default' => [
					'url' => '/shop',
					'is_external' => true,
					'nofollow' => true,
				],
				'label_block' => true,
			]
		);
        $this->end_controls_section();

        // Style Section
        // Heading Style Starts
        $this->start_controls_section(
            'subheading_style_section',
            [
                'label' => esc_html__( 'Sub-heading', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'sub_heading_color',
			[
				'label' => esc_html__( 'Sub Heading Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__area span.sub__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography',
                'label'=> esc_html__( 'Sub Heading', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .upcoming__area span.sub__title',
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'heading_style_section',
            [
                'label' => esc_html__( 'Heading', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__area .main__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label'=> esc_html__( 'Typography', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .upcoming__area .main__title',
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'description_style_section',
            [
                'label' => esc_html__( 'Description', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'description_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__area p.upcoming_description' => 'color: {{VALUE}}',
				],
                'condition' => [
                    'show_description' => 'yes',
                ],
			]
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
                'label'=> esc_html__( 'Description', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .upcoming__area p.upcoming_description',
                'condition' => [
                    'show_description' => 'yes',
                ],
			]
		);
        $this->end_controls_section();

        // Countdown Style Starts
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Countdown', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'count_background',
                'label' => __( 'Background', 'nobo-core' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .upcoming-counters .count',
            ]
        );
        $this->add_responsive_control(
            'count_width',
            [
                'label' => __( 'Width', 'nobo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vw' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'vw' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    
        $this->add_responsive_control(
            'count_height',
            [
                'label' => __( 'Height', 'nobo-core' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'vh' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'vh' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'count_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'count_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'count_border',
                'label' => __( 'Border', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .upcoming-counters .count',
            ]
        );
        $this->add_responsive_control(
            'count_border_radius',
            [
                'label' => __( 'Border Radius', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'number_color',
            [
                'label' => __( 'Number Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count h3' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'label' => __( 'Number Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .upcoming-counters .count h3',
            ]
        );
        $this->add_control(
            'label_color',
            [
                'label' => __( 'Label Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .upcoming-counters .count span' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => __( 'Label Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .upcoming-counters .count span',
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'section_button_style',
            [
                'label' => __('Button', 'nobo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label'     => __('Text Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .upcoming__area .jewelry__btn' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'button_text_hover_color',
            [
                'label'     => __('Text Hover Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .upcoming__area .jewelry__btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_hover_bg_color',
            [
                'label'     => __('Hover Background Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .upcoming__area .jewelry__btn::after' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .upcoming__area .jewelry__btn',
            ]
        );
        $this->add_responsive_control(
            'btn_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .upcoming__area .jewelry__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'button_border',
                'label'     => __('Border', 'nobo-core'),
                'selector'  => '{{WRAPPER}} .upcoming__area .jewelry__btn',
            ]
        );
        $this->add_control(
            'button_border_radius',
            [
                'label'      => __('Border Radius', 'nobo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .upcoming__area .jewelry__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

       
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $button_text = $settings['button_text'];
        $button_url = $settings['button_url'];
        $description = !empty($settings['description-area']) ? $settings['description-area'] : '';
        $autoplay_enable = $settings['autoplay_enable'] === 'yes' ? 'true' : 'false';
        $autoplay_delay = isset($settings['autoplay_delay']) ? $settings['autoplay_delay'] : 3000;

        // Query for scheduled products
        $args = [
            'post_type'      => 'product',
            'post_status'    => 'future',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'ASC',
        ];
        $query = new WP_Query($args);

        ?>
         <!-- Upcoming Area Start Here -->
        <section class="upcoming__area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-12 col-sm-12 left-area">
                        <div class="upcoming__wrapper-left">
                            <div class="section__title">
                                <span class="sub__title">
                                    <?php echo esc_html( $settings['banner_sub_heading'] ); ?>
                                </span>
                                <h2 class="main__title">
                                    <?php echo esc_html( $settings['banner_heading'] ); ?>
                                </h2>
                                <?php if ( 'yes' === $settings['show_description'] ) { ?>
                                    <p class="upcoming_description">
                                    <?php echo esc_html( $description ); ?>
                                    </p>
                                <?php } ?>
                                <?php if ( 'yes' === $settings['show_count_down'] ) : 
                                    if ($query->have_posts()) {
                                        $first_product = true;
                                        while ($query->have_posts()) {
                                            $query->the_post();
                                            global $product;
                                            $publish_date = get_post_time('U', true, get_the_ID());
                                            // Get product's scheduled date (timestamp)
                                            if ($first_product) {
                                                ?>
                                                <div class="upcoming-counters counters d-flex" data-time="<?php echo esc_attr($publish_date); ?>">
                                                    <div class="count text-center">
                                                        <h3 class="count-days">00</h3>
                                                        <span>Days</span>
                                                    </div>
                                                    <div class="count text-center">
                                                        <h3 class="count-hours">00</h3>
                                                        <span>Hours</span>
                                                    </div>
                                                    <div class="count text-center">
                                                        <h3 class="count-minutes">00</h3>
                                                        <span>Mins</span>
                                                    </div>
                                                    <div class="count text-center">
                                                        <h3 class="count-seconds">00</h3>
                                                        <span>Sec</span>
                                                    </div>
                                                </div>
                                                <?php
                                                $first_product = false;
                                            }
                                            
                                        } 
                                    } else {
                                        echo '<p>' . esc_html__('No upcoming products found.', 'nobo-core') . '</p>';
                                    }
                                    wp_reset_postdata(); ?>                                    
                                <?php endif; ?>
                            </div>
                            <div class="btn__wrapper">
                                <?php if( $button_text ): ?>
                                <a href="<?php echo esc_url( $button_url['url'] ); ?>" class="jewelry__btn"><?php echo esc_html( $button_text ); ?> <i class="ri-arrow-right-up-line"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>   
                    </div>
                    <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12 col-sm-12 right-area">
                        <div class="upcoming__wrapper-right">
                            <div class="product__tab-carosel">
                                <div class="content__slider1 swiper"
                                data-autoplay="<?php echo esc_attr($autoplay_enable); ?>" 
                                data-delay="<?php echo esc_attr($autoplay_delay); ?>">
                                    <div class="tab__content-wrapper swiper-wrapper">
                                        <?php
                                        if ($query->have_posts()) :
                                            while ($query->have_posts()) :
                                                $query->the_post();
                                                $product_image = get_the_post_thumbnail_url(get_the_ID()); // Default image if no thumbnail
                                                $product_title = get_the_title();
                                                $product_categories = wc_get_product(get_the_ID())->get_categories(', ');
                                                ?>
                                                <div class="single-item swiper-slide">
                                                    <div class="product-image">
                                                        <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_title); ?>">
                                                    </div>
                                                    <div class="product-info">
                                                        <p><?php echo sanitize_text_field($product_categories); ?></p>
                                                        <h5><?php echo esc_html($product_title); ?></h5>
                                                    </div>
                                                </div>
                                            <?php
                                            endwhile;
                                            wp_reset_postdata();
                                        else :
                                            echo '<p>' . esc_html__('No upcoming products found.', 'nobo-core') . '</p>';
                                        endif;
                                        ?>
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                        </div>    
                    </div>
                    
                </div>
            </div>
        </section>
        <!-- Coming Soon Area End Here -->
        <?php
        
    }
}
$widgets_manager->register( new Benariz_Upcoming_Product_Widget() );
