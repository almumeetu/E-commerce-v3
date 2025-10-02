<?php
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Repeater;

class Benariz_Elementor_card_Widget extends Benariz_Elementor_Widget_Base {

public function get_name() {
    return 'benariz_discount_card';
}

public function get_title() {
    return __( 'NT Discount Card', 'nobo-core' );
}

public function get_icon() {
    return 'eicon-single-product';
}

public function get_categories() {
    return [ 'general' ];
}

protected function _register_controls() {

    $this->start_controls_section(
        'content_section',
        [
            'label' => __('Content', 'nobo-core'),
            'tab' => Controls_Manager::TAB_CONTENT,
        ]
    );

    // Layout Selection
    $this->add_control(
        'card_layout_selection',
        [
            'label' => esc_html__( 'Select Layout', 'nobo-core' ),
            'type' => Controls_Manager::SELECT,
            'default' => 'layout-1',
            'options' => [
                'layout-1'  => esc_html__( 'Layout One', 'nobo-core' ),
                'layout-2' => esc_html__( 'Layout Two', 'nobo-core' ),
                'layout-3' => esc_html__( 'Layout Three', 'nobo-core' ),
            ],
        ]
    );

    // Background Image
    $this->add_control(
        'card_wrapper_bg_color',
        [
            'label'     => esc_html__('Background Color', 'nobo-core'),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#F6F2EF',
            'selectors' => [
                '{{WRAPPER}} .discount__card-wrapper' => 'background-color: {{VALUE}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );
    $this->add_control(
        'card_wrapper_bg_color_v3',
        [
            'label'     => esc_html__('Background Color', 'nobo-core'),
            'type'      => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__card-wrapper__v3' => 'background-color: {{VALUE}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->add_control(
        'background_image',
        [
            'label' => __('Background Image', 'nobo-core'),
            'type' => Controls_Manager::MEDIA,
            'default' => [
                'url' => get_template_directory_uri() . '/assets/img/discount-banner/Background.png',
            ],
        ]
    );
    $this->add_control(
        'card_image',
        [
            'label'   => esc_html__('Image', 'nobo-core'),
            'type'    => Controls_Manager::MEDIA,
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );
    $this->add_control(
        'card_image_v3',
        [
            'label'   => esc_html__('Image', 'nobo-core'),
            'type'    => Controls_Manager::MEDIA,
            'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );

    $this->add_control(
        'card_image_v3_position',
        [
            'label'   => esc_html__('Image Position', 'nobo-core'),
            'type'    => Controls_Manager::SELECT,
            'options' => [
                'row'         => esc_html__('Left', 'nobo-core'), // Default Left
                'row-reverse' => esc_html__('Right', 'nobo-core'),
            ],
            'default'   => 'row', // Ensures Left is selected by default
            'selectors' => [
                '{{WRAPPER}} .discount__content__v3' => 'flex-direction: {{VALUE}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    
    
    $this->add_control(
        'banner_sub_title',
        [
            'label' => esc_html__( 'Sub Title', 'nobo-core' ),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__( 'Gold & Diamond', 'nobo-core' ),
            'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );
    // Title
    $this->add_control(
        'banner_title',
        [
            'label' => __('Title', 'nobo-core'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Get 40% Off on Men\'s T-shirt!', 'nobo-core'),
            'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
            'condition' => [
                'card_layout_selection' => 'layout-1',
            ],
            
        ]
    );
    $this->add_control(
        'banner_title_v2',
        [
            'label' => __('Title', 'nobo-core'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Awesome Gold & Diamond Ring', 'nobo-core'),
            'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
            
        ]
    );
    $this->add_control(
        'banner_title_v3',
        [
            'label' => __('Main Title', 'nobo-core'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Hand Sanitizer Collections', 'nobo-core'),
            'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
            
        ]
    );
    // Description
    $this->add_control(
        'show_bottom_heading',
        [
            'label' => __( 'Show Description', 'nobo-core' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'nobo-core' ),
            'label_off' => __( 'No', 'nobo-core' ),
            'return_value' => 'yes',
            'default' => 'no',
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );
    $this->add_control(
        'banner_description',
        [
            'label' => __('Description', 'nobo-core'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Fashion trends are always fascinating, aren’t they? Let’s dive into some of the latest fashion trends.', 'nobo-core'),
            'label_block' => true,
            'condition' => [
                'show_bottom_heading' => 'yes',
            ],
        ]
    );
    // Description layout-3
    $this->add_control(
        'show_bottom_heading_v3',
        [
            'label' => __( 'Show Description', 'nobo-core' ),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', 'nobo-core' ),
            'label_off' => __( 'No', 'nobo-core' ),
            'return_value' => 'yes',
            'default' => 'yes',
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->add_control(
        'banner_description_v3',
        [
            'label' => __('Description', 'nobo-core'),
            'type' => Controls_Manager::TEXTAREA,
            'default' => __('Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere.', 'nobo-core'),
            'label_block' => true,
            'condition' => [
                'show_bottom_heading_v3' => 'yes',
            ],
        ]
    );
    // **Switcher Showing Button**
    $this->add_control(
        'enable_button',
        [
            'label' => __('Enable Button', 'nobo-core'),
            'type' => Controls_Manager::SWITCHER,
            'label_on' => __('Show', 'nobo-core'),
            'label_off' => __('Hide', 'nobo-core'),
            'return_value' => 'yes',
            'default' => 'yes',
        ]
    );
    // Button Text
    $this->add_control(
        'button_text',
        [
            'label' => __('Button Text', 'nobo-core'),
            'type' => Controls_Manager::TEXT,
            'default' => __('Shop Now', 'nobo-core'),
            'label_block' => true,
            'condition' => [
                'enable_button' => 'yes',
            ],
        ]
    );

    // Button URL
    $this->add_control(
        'button_link',
        [
            'label' => __('Button Link', 'nobo-core'),
            'type' => Controls_Manager::URL,
            'placeholder' => __('https://your-link.com', 'nobo-core'),
            'default' => [
                'url' => '#',
            ],
            'label_block' => true,
            'condition' => [
                'enable_button' => 'yes', 
            ],
        ]
    );

    $this->end_controls_section();

    $this->start_controls_section(
        'style_section',
        [
            'label' => __('Style', 'nobo-core'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]
    );
    $this->add_responsive_control(
        'content_v3_img_gap',
        [
            'label'      => esc_html__('Gap Between Image & Content', 'nobo-core'),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range'      => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'default'    => [
                'unit' => 'px',
                'size' => 40, // Default gap value
            ],
            'selectors'  => [
                '{{WRAPPER}} .discount__card-wrapper__v3 .discount__content__v3' => 'gap: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
     $this->add_control(
        'content_gap_v3',
        [
            'label' => __('Gap Between Items', 'nobo-core'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', '%','rem','custom'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'default' => [
                'size' => 28,
                'unit' => 'px',
            ],
            'selectors' => [
                '{{WRAPPER}} .discount__info__v3 h3' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .discount__info__v3 p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->add_control(
        'content_gap_left_v3',
        [
            'label' => __('Content gap Left', 'nobo-core'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', '%','rem','custom'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'default' => [
                'size' => 60,
                'unit' => 'px',
            ],
            'selectors' => [
                '{{WRAPPER}} .discount__content__v3' => 'padding-left: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_typography_v3',
            'label'=>__('Title Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__info__v3 h3', 
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ],

    );
    $this->add_control(
        'title_color_v3',
        [
            'label' => esc_html__( 'Title Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__info__v3 h3' => 'color: {{VALUE}}',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_typography',
            'label'=>__('Description Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__info__v3 p', 
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ],

    );

    $this->add_control(
        'description_color_v3',
        [
            'label' => esc_html__( 'Description Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__info__v3 p' => 'color: {{VALUE}}',
            ],
            'condition' => [
                'show_bottom_heading_v3' => 'yes',
            ],
        ]
    );    
    $this->add_responsive_control(
        'content_img_gap',
        [
            'label'      => esc_html__('Gap Between Image & Content', 'nobo-core'),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['px'],
            'range'      => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'default'    => [
                'unit' => 'px',
                'size' => 40, // Default gap value
            ],
            'selectors'  => [
                '{{WRAPPER}} .discount__card-wrapper .discount__content' => 'gap: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );
    
     $this->add_control(
        'content_gap',
        [
            'label' => __('Gap Between Items', 'nobo-core'),
            'type' => Controls_Manager::SLIDER,
            'size_units' => ['px', 'em', '%','rem','custom'],
            'range' => [
                'px' => [
                    'min' => 0,
                    'max' => 100,
                    'step' => 1,
                ],
            ],
            'default' => [
                'size' => 28,
                'unit' => 'px',
            ],
            'selectors' => [
                '{{WRAPPER}} .discount__banner-wrapper h4' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .discount__banner-wrapper p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .discount__info .sub__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .discount__info h3' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                '{{WRAPPER}} .discount__info p' => 'margin-bottom: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-1',
            ],
        ]
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_typography',
            'label'=>__('Title Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__banner-wrapper h4', 
            'condition' => [
                'card_layout_selection' => 'layout-1',
            ],
        ],

    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'subtitle_v2_typography',
            'label'=>__('Sub Title Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__content .sub__title',
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ],

    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'title_v2_typography',
            'label'=>__('Title Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__content .main__title',
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ],

    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'description_typography',
            'label'=>__('Description Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__banner-wrapper p',
            'condition' => [
                'card_layout_selection' => 'layout-1',
                'show_bottom_heading' => 'yes',
            ],
        ],
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'description_v2_typography',
            'label'=>__('Description Typography','nobo-core'),
            'selector' => '{{WRAPPER}} .discount__content .card_description',
            'condition' => [
                'card_layout_selection' => 'layout-2',
                'show_bottom_heading' => 'yes',
            ],
        ],
    );

    $this->add_control(
        'subtitle_color',
        [
            'label' => esc_html__( 'Sub Title Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__content .sub__title' => 'color: {{VALUE}}',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ]
        ]
    );

    $this->add_control(
        'title_color',
        [
            'label' => esc_html__( 'Title Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__banner-wrapper h4' => 'color: {{VALUE}}',
                '{{WRAPPER}} .discount__content .main__title' => 'color: {{VALUE}}',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-1',
            ],
        ]
    );
    
    $this->add_control(
        'description_color',
        [
            'label' => esc_html__( 'Description Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .discount__banner-wrapper p' => 'color: {{VALUE}}',
                '{{WRAPPER}} .discount__content .card_description' => 'color: {{VALUE}}',
            ],
            'condition' => [
                'show_bottom_heading' => 'yes',
            ],
        ]
    );    

    $this->add_responsive_control(
        'image_width',
        [
            'label'      => esc_html__('Image Width', 'nobo-core'),
            'type'       => \Elementor\Controls_Manager::SLIDER,
            'size_units' => ['%', 'px'],
            'range'      => [
                'px' => [
                    'min' => 50,
                    'max' => 1000,
                ],
                '%'  => [
                    'min' => 10,
                    'max' => 100,
                ],
            ],
            'default'    => [
                'unit' => 'px',
                'size' => 350,    
            ],
            'selectors'  => [
                '{{WRAPPER}} .discount__image img' => 'width: {{SIZE}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-2',
            ],
        ]
    );

    $this->end_controls_section();
    $this->start_controls_section(
        'button_section_img',
        [
            'label' => __('image', 'nobo-core'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ],
    );
    $this->add_control(
        'img_border_radius_v4',
        [
            'label'      => __('image Border Radius', 'nobo-core'),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => ['px', '%', 'em', 'rem', 'custom'],
            'selectors'  => [
                '{{WRAPPER}} .discount__card-wrapper__v3' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
            'condition' => [
                'card_layout_selection' => 'layout-3',
            ],
        ]
    );
    $this->end_controls_section();
    $this->start_controls_section(
        'button_section',
        [
            'label' => __('Button', 'nobo-core'),
            'tab' => Controls_Manager::TAB_STYLE,
            'condition' => [
            'enable_button' => 'yes',
            ],
        ],
    );
    $this->add_control(
        'button_bg_color',
        [
            'label' => esc_html__( 'Background Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .shop__now-small-btn' => 'background-color: {{VALUE}}',
                '{{WRAPPER}} .discount__content .jewelry__btn' => 'background-color: {{VALUE}}',
            ],
        ],
    );
    $this->add_control(
        'button_text_color',
        [
            'label' => esc_html__( 'Text Color', 'nobo-core' ),
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .shop__now-small-btn' => 'color: {{VALUE}}',
                '{{WRAPPER}} .discount__content .jewelry__btn' => 'color: {{VALUE}}',
            ],
        ],
    );
    $this->add_group_control(
        Group_Control_Typography::get_type(),
        [
            'name' => 'Button_typography',
            'selector' => '{{WRAPPER}} .shop__now-small-btn', '{{WRAPPER}} .discount__content .jewelry__btn',
        ],
    );
    $this->add_control(
        'button__border_radius',
        [
            'label' => esc_html__( 'Border Radius', 'nobo-core' ),
            'type' =>  Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
            'selectors' => [
                '{{WRAPPER}} .shop__now-small-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                '{{WRAPPER}} .discount__content .jewelry__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ],
    );
    $this->end_controls_section();
}

protected function render() {
    $settings = $this->get_settings_for_display();
            
        // Get Values
        $image = $settings['card_image'];
        $image_v3 = $settings['card_image_v3'];
        $background_image = $settings['background_image']['url'];
        $title = $settings['banner_title'];
        $title_v2 = $settings['banner_title_v2'];
        $title_v3 = $settings['banner_title_v3'];
        $description = $settings['banner_description'];
        $description_v3 = $settings['banner_description_v3'];
        $button_text = $settings['button_text'];  
        $button_link = $settings['button_link']['url'];
        $enable_button = $settings['enable_button'];

        if($settings['card_layout_selection'] === 'layout-1') :?>
            <section class="discount__banner">
                <div class="container">
                    <div class="row">
                        <div class="discount__banner-wrapper" style="background-image: url('<?php echo esc_url($background_image); ?>');">
                            <h4><?php echo  wp_kses_post($title); ?></h4>
                            <p><?php echo  wp_kses_post($description); ?></p>
                            <?php if ($enable_button === 'yes') : ?>
                                <a href="<?php echo esc_url($button_link); ?>" class="shop__now-small-btn"><?php echo  wp_kses_post($button_text); ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php elseif($settings['card_layout_selection'] === 'layout-2') : ?>
            <section class="discount__banner-v2">
                <div class="discount__container">
                    <div class="row g-0">
                        <div class="discount__card-wrapper" style="background-image: url('<?php echo esc_url($background_image); ?>');">
                            <div class="discount__content">
                                <?php if (!empty($image['url'])) : ?>
                                    <div class="discount__image">
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="discount__info">
                                    <div class="section__title">
                                        <span class="sub__title">
                                            <?php echo esc_html( $settings['banner_sub_title'] ); ?>
                                        </span>
                                        <h3 class="main__title">
                                            <?php echo wp_kses_post($title_v2); ?>
                                        </h3>
                                        <?php if ( 'yes' === $settings['show_bottom_heading'] ) { ?>
                                            <p class="card_description">
                                                <?php echo wp_kses_post($description); ?>
                                            </p>
                                        <?php } ?>
                                    </div>
                                    <?php if ($enable_button === 'yes') : ?>
                                        <a href="<?php echo esc_url($button_link); ?>" class="jewelry__btn"><?php echo  wp_kses_post($button_text); ?><i class="ri-arrow-right-up-line"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif;?>
        <?php if($settings['card_layout_selection'] === 'layout-3') : ?>
            <section class="discount__banner-v3">
                <div class="discount__container">
                    <div class="row g-0">
                        <div class="discount__card-wrapper__v3" style="background-image: url('<?php echo esc_url($background_image); ?>');">
                            <div class="discount__content__v3">
                                <?php if (!empty($image_v3['url'])) : ?>
                                    <div class="discount__image__v3">
                                        <img src="<?php echo esc_url($image_v3['url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="discount__info__v3">
                                    <div class="section__title__v3">
                                        <h3 class="main__title__v3">
                                            <?php echo wp_kses_post($title_v3); ?>
                                        </h3>
                                        <?php if ( 'yes' === $settings['show_bottom_heading_v3'] ) { ?>
                                            <p class="card_description__v3">
                                                <?php echo wp_kses_post($description_v3); ?>
                                            </p>
                                        <?php } ?>
                                    </div>
                                    <?php if ($enable_button === 'yes') : ?>
                                        <a href="<?php echo esc_url($button_link); ?>" class="medical__btn"><?php echo  wp_kses_post($button_text); ?><i class="ri-arrow-drop-right-line"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif;
}
}
$widgets_manager->register( new Benariz_Elementor_card_Widget() );

       
