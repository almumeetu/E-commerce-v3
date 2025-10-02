<?php 
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) exit; 

class Benariz_Slider_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'custom_swiper_slider';
    }

    public function get_title() {
        return __( 'NT Slider', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'slider_layout_selection',
			[
				'label' => esc_html__( 'Select Layout', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Layout 1', 'nobo-core' ),
					'layout-2' => esc_html__( 'Layout 2', 'nobo-core' ),
					'layout-3' => esc_html__( 'Layout 3', 'nobo-core' ),
					'layout-4' => esc_html__( 'Layout 4', 'nobo-core' ),
					'layout-5' => esc_html__( 'Layout 5', 'nobo-core' ),
                    'layout-6' => esc_html__( 'Layout 6', 'nobo-core' ),
				],
			]
		);

        // Repeater for slides
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'top_title',
            [
                'label' => __( 'Top Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Starting At $15.00', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Explore our selection Of Luxury T-Shirts', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => __( 'Description', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere.', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label' => __( 'Button Text 1', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Explore Now', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'button_link',
            [
                'label' => __( 'Button Link 1', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $repeater->add_control(
            'button_text2',
            [
                'label' => __( 'Button Text 2', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'How We Work', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'button_link2',
            [
                'label' => __( 'Button Link 2', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'default' => [
                    'url' => '#',
                    'is_external' => true,
                    'nofollow' => true,
                ],
            ]
        );

        $repeater->add_control(
			'layout_selection',
			[
				'label' => esc_html__( 'Select Image Type', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'static-img',
				'options' => [
					'static-img'  => esc_html__( 'Static Image', 'nobo-core' ),
					'dynamic-img' => esc_html__( 'Dynamic Image', 'nobo-core' ),
				],
			]
		);
        $repeater->add_control(
            'product_title',
            [
                'label' => __( 'Product Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Product Name', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'layout_selection' => 'static-img',
                ]
            ]
        );
        $repeater->add_control(
            'product_category',
            [
                'label' => __( 'Product Category', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Product Category', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'layout_selection' => 'static-img',
                ]
            ]
        );
        $repeater->add_control(
            'image',
            [
                'label' => __( 'Slide Image', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/hero/hero-new.png',
                ],
                'condition' => [
                    'layout_selection' => 'static-img',
                ]
            ]
        );
        $repeater->add_control(
            'banner_image',
            [
                'label' => __( 'Banner Image', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/slider-v3/Image.png',
                ],
            ]
        );

        $repeater->add_control(
            'include_products',
            [
                'label' => esc_html__( 'Include Products', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'multiple' => false,
                'label_block' => true,
                'options' => $this->get_all_products(), // Fetch all products to list here
                'description' => esc_html__( 'Select products to include in the carousel', 'nobo-core' ),
                'condition' => [
                    'layout_selection' => 'dynamic-img',
                ]
            ]
        );
        $this->add_control(
            'promo_text',
            [
                'label' => __( 'Promo Text', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Brand New Collection', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'slider_layout_selection' => ['layout-3', 'layout-4'],
                ]
            ]
        );
        $this->add_control(
            'slides',
            [
                'label' => __( 'Slides', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'top_title' => __( 'Starting At $15.00', 'nobo-core' ),
                        'main_title' => __( 'Explore our selection Of Luxury T-Shirts', 'nobo-core' ),
                        'description' => __( 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere.', 'nobo-core' ),
                        'button_text' => __( 'Explore Now', 'nobo-core' ),
                    ],
                ],
                'title_field' => '{{{ top_title }}}',
            ]
        );

        $this->add_control(
            'video_type',
            [
                'label' => __('Video Type', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'youtube' => __('YouTube', 'nobo-core'),
                    'upload' => __('Upload', 'nobo-core'),
                ],
                'default' => 'youtube',
                'condition' => [
                    'slider_layout_selection' => [
                        'layout-1',
                        'layout-2',
                    ]
                ],
            ]
        );

        $this->add_control(
            'youtube_link',
            [
                'label' => __('YouTube Link', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'condition' => [
                    'video_type' => 'youtube',
                    'slider_layout_selection' =>[
                        'layout-1',
                        'layout-2',
                    ]
                ],
            ]
        );
        $this->add_control(
            'upload_video',
            [
                'label' => __('Upload Video', 'nobo-core'),
                'type' => Controls_Manager::MEDIA,
                'media_types' => ['video'],
                'condition' => [
                    'video_type' => 'upload',
                ],
            ]
        );

        $this->end_controls_section();


















        
        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
            ]
        );

        $this->add_control(
            'color_slide_1',
            [
                'label' => __( 'Top Title Color for Slide 1', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-slide-1 .sub__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'color_slide_2',
            [
                'label' => __( 'Top Title Color for Slide 2', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-slide-2 .sub__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'color_slide_3',
            [
                'label' => __( 'Top Title Color for Slide 3', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .color-slide-3 .sub__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'main_title_color',
            [
                'label' => __( 'Main Title Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide .main__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'main_title_span1',
            [
                'label' => __( 'Main Title Span Color - Slider 1', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide .color-span-1 span' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'main_title_span2',
            [
                'label' => __( 'Main Title Span Color - Slider 2', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide .color-span-2 span' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'main_title_span3',
            [
                'label' => __( 'Main Title Span Color - Slider 3', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide .color-span-3 span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __( 'Description Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-slide p' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'typography_section',
            [
                'label' => __( 'Typography', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .section__title span',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography_v2',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .slider__middle-wrapper .section__title .sub__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-2'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography_v3',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v3 .hero__left .section__title .sub__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-3'
                ],
			]
		);
         $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography_v4',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v4 .hero__left-text .section__title .sub__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-4'
                ],
			]
		);
         $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography_v5',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .sanitary__slider-content .sanitary__sub-title span',
                'condition' => [
                    'slider_layout_selection' => 'layout-5'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .section__title h1',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography_v2',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .slider__middle-wrapper .section__title .main__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-2'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography_v3',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v3 .hero__left .section__title .main__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-3'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography_v4',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v4 .hero__left-text .section__title .main__title',
                'condition' => [
                    'slider_layout_selection' => 'layout-4'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography_v5',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .sanitary__slider-content .sanitary__main-title h2',
                'condition' => [
                    'slider_layout_selection' => 'layout-5'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__area p',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v2',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .slider__middle-wrapper .section__title p',
                'condition' => [
                    'slider_layout_selection' => 'layout-2'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v3',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v3 .hero__left p',
                'condition' => [
                    'slider_layout_selection' => 'layout-3'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v4',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .hero__slider-v4 .hero__left-text p',
                'condition' => [
                    'slider_layout_selection' => 'layout-4'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v5',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .sanitary__slider-content p',
                'condition' => [
                    'slider_layout_selection' => 'layout-5'
                ],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'ex_button_section',
            [
                'label' => __( 'Explore Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} a.explore__btn',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography_v2',
				'selector' => '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .shop__btn-v3',
                'condition' => [
                    'slider_layout_selection' => 'layout-2'
                ],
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
				'selectors' => [
					'{{WRAPPER}} a.explore__btn' => 'color: {{VALUE}};',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .shop__btn-v3' => 'color: {{VALUE}};',
					'{{WRAPPER}} .hero__slider-v3 .jewelry__btn' => 'color: {{VALUE}};',
					'{{WRAPPER}} .hero__slider-v4 .equipment__btn' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'normal_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.explore__btn' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .shop__btn-v3' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v3 .jewelry__btn' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v4 .equipment__btn' => 'background: {{VALUE}};',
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
				'selectors' => [
					'{{WRAPPER}} a.explore__btn:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .shop__btn-v3:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v3 .jewelry__btn:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v4 .equipment__btn:hover' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.explore__btn:hover' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .shop__btn-v3:hover' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v3 .jewelry__btn:hover::after' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v4 .equipment__btn:hover::after' => 'background: {{VALUE}};',
                    '{{WRAPPER}} .hero__slider-v4 .equipment__btn::after' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        $this->end_controls_section();
        $this->start_controls_section(
            'simple_button_section',
            [
                'label' => __( 'Simple Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_layout_selection' =>[
                        'layout-1',
                        'layout-2',
                    ],
                ]
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'simple_button_typography',
				'selector' => '{{WRAPPER}} a.simple__button',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'simple_button_typography_v2',
				'selector' => '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .simple__button',
                'condition' => [
                    'slider_layout_selection' => 'layout-2'
                ],
			]
		);
        $this->start_controls_tabs(
            'simple_style_tabs'
        );
        
        $this->start_controls_tab(
            'simple_style_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'simple_normal_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.simple__button' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .simple__button ' => 'color: {{VALUE}} !important;',
				],
			]
		);
        $this->add_control(
			'simple_normal_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.simple__button' => 'background: {{VALUE}} !important;',
                    '{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .simple__button ' => 'background: {{VALUE}} !important;',
				],
			]
		);
        $this->end_controls_tab();
        $this->start_controls_tab(
            'simple_style_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'simple_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.simple__button:hover' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .simple__button:hover ' => 'color: {{VALUE}} !important;',
				],
			]
		);
        $this->add_control(
			'simple_hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.simple__button:hover' => 'background: {{VALUE}} !important;',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .simple__button:hover ' => 'background: {{VALUE}} !important;',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        $this->end_controls_section();
        $this->start_controls_section(
            'play_button_section',
            [
                'label' => __( 'Play Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_layout_selection' =>[
                        'layout-1',
                        'layout-2',
                    ],
                ]
            ]
        );
        $this->start_controls_tabs(
            'play_btn_tabs'
        );
        
        $this->start_controls_tab(
            'style_play_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'normal_play_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.play__btn' => 'color: {{VALUE}};',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .play__btn' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'normal_play_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.play__btn' => 'background: {{VALUE}};',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .play__btn' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        $this->start_controls_tab(
            'style_play_hover_tab_hover',
            [
                'label' => esc_html__( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'hover_play_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.play__btn:hover' => 'color: {{VALUE}};',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .play__btn:hover' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'hover_play_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} a.play__btn:hover' => 'background: {{VALUE}};',
					'{{WRAPPER}} .slider__middle-wrapper .section__title .heroBtn__wrapper .play__btn:hover' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        $this->end_controls_section();
        $this->start_controls_section(
            'section_pagination_style',
            [
                'label' => __('Slider', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
            ]
        );
        

        $this->add_responsive_control(
            'text_align'
            ,array(
                'label' 		=> esc_html__( 'Navigation Dots Text Align', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::CHOOSE
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-text-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-text-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-text-align-right'
					)
                )
				,'description' 	=> ''
				,'selectors' => array(
					'{{WRAPPER}} .swiper-pagination' => 'text-align: {{VALUE}}'
				)
            )
        );

        
        $this->add_control(
            'pagination_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'default' => [
                    'top' => 10,
                    'right' => 0,
                    'bottom' => 10,
                    'left' => 0,
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        $this->end_controls_section();
        $this->start_controls_section(
            'promo_text_section',
            [
                'label' => __( 'Promo Text', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'slider_layout_selection' => ['layout-3', 'layout-4']
                ],
            ]
        );
        $this->add_control(
			'promo_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .hero__slider-v3 .hero__right h3' => 'color: {{VALUE}};',
					'{{WRAPPER}} .hero__slider-v4 .hero__right h3' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'promo_text_typography',
				'selector' => '{{WRAPPER}} .hero__slider-v3 .hero__right h3',
                'condition' => [
                    'slider_layout_selection' => 'layout-3'
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'promo_text_typography_v2',
				'selector' => '{{WRAPPER}} .hero__slider-v4 .hero__right h3',
                'condition' => [
                    'slider_layout_selection' => 'layout-4'
                ],
			]
		);
        $this->end_controls_section();
        // Slider Settings area
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => __( 'Slider Settings', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'auto_play',
            [
                'label' => __( 'Autoplay', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __( 'Loop', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'navigation',
            [
                'label' => __( 'Navigation Arrows', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
            ]
        );

        $this->add_control(
            'pagination',
            [
                'label' => __( 'Pagination Dots', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'slider_layout_selection' => 'layout-1'
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $auto_play = isset($settings['auto_play']) ? $settings['auto_play'] : 'yes';
        $loop = isset($settings['loop']) ? $settings['loop'] : 'yes';
        
        $slider_layout = $settings['slider_layout_selection'];

        if(!empty($settings['text_align'])) {
        $slider_dots_align = $settings['text_align'];
        } else {
            $slider_dots_align = 'left';
        }
        if($slider_dots_align === 'left') {
            $class = 'margin-left';
        } else {
            $class = '';
        }
        $slide_count = count($settings['slides']);
        $colors = [
            isset($settings['color_slide_1']) ? $settings['color_slide_1'] : '#FF0000', 
            isset($settings['color_slide_2']) ? $settings['color_slide_2'] : '#00FF00', 
            isset($settings['color_slide_3']) ? $settings['color_slide_3'] : '#0000FF', 
        ];

        $colors_main_title_span = [
            isset($settings['main_title_span1']) ? $settings['main_title_span1'] : '#ff3900', 
            isset($settings['main_title_span2']) ? $settings['main_title_span2'] : '#c23b5a', 
            isset($settings['main_title_span3']) ? $settings['main_title_span3'] : '#af874c', 
        ];

        // HTML structure for the slider
        if($slider_layout === 'layout-1') {?>
        <div class="hero">
            <div class="swiper mySwipers" data-auto_play="<?php echo esc_attr($auto_play); ?>">
                <div class="swiper-wrapper">
                    <?php foreach ( $settings['slides'] as $index => $slide ) :
                    $color_index = $index % 3;
                    $top_title_color = $colors[$color_index];
                    $main_title_span_color = $colors_main_title_span[$color_index];
                    $color_class = 'color-slide-' . ($index % 3 + 1);
                    $color_span_class = 'color-span-' . ($index % 3 + 1);

                    if ($settings['video_type'] == 'youtube') {
                        $video_url = esc_url(isset($settings['youtube_link']) ? $settings['youtube_link'] : '');
                    } else {
                        $video_url = esc_url(isset($settings['upload_video']['url']) ? $settings['upload_video']['url'] : '');
                    }
                    ?>
                     <div class="swiper-slide <?php echo esc_attr($color_class); ?>">
                     <div class="hero__area">
                            <div class="container-fluid">
                                <div class="row align-items-center">
                                    <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-12">
                                        <div class="hero__left">
                                            <div class="section__title">
                                            <span class="sub__title"><?php echo esc_html( $slide['top_title'] ); ?></span>
                                             
                                            <h1 class="main__title <?php echo esc_attr($color_span_class); ?>">
                                                    <?php echo wp_kses_post( $slide['main_title'] ); ?>
                                                </h1>
                                            </div>
                                            <p><?php echo esc_html( $slide['description'] ); ?></p>
                                            <div class="heroBtn__wrapper d-flex align-items-center">
                                                <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="explore__btn">
                                                    <?php echo esc_html( $slide['button_text'] ); ?>
                                                </a>
                                                <a href="<?php echo esc_url( $slide['button_link2']['url'] ); ?>" class="simple__button">
                                                    <?php echo esc_html( $slide['button_text2'] ); ?>
                                                </a>
                                                <a href="<?php echo($video_url); ?>" data-fancybox="video-gallery" class="play__btn"><svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_2444_16590)">
                                                    <path d="M16 31C24.2843 31 31 24.2843 31 16C31 7.71573 24.2843 1 16 1C7.71573 1 1 7.71573 1 16C1 24.2843 7.71573 31 16 31Z" stroke="#F04A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M12.25 11.448C12.25 10.7321 12.25 10.3741 12.3996 10.1743C12.53 10.0001 12.7296 9.89115 12.9466 9.87565C13.1956 9.85787 13.4967 10.0514 14.0989 10.4386L21.1798 14.9906C21.7024 15.3265 21.9637 15.4945 22.0539 15.7081C22.1328 15.8947 22.1328 16.1053 22.0539 16.2919C21.9637 16.5055 21.7024 16.6735 21.1798 17.0094L14.0989 21.5614C13.4967 21.9486 13.1956 22.1421 12.9466 22.1243C12.7296 22.1088 12.53 21.9999 12.3996 21.8257C12.25 21.6259 12.25 21.2679 12.25 20.552V11.448Z" stroke="#F04A00" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    </g>
                                                    <defs>
                                                    <clipPath id="clip0_2444_16590">
                                                    <rect width="32" height="32" fill="white"/>
                                                    </clipPath>
                                                    </defs>
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-5 col-xl-5 col-lg-5 d-xl-block d-xxl-block d-lg-block">
                                        <div class="hero__image text-center">
                                            <?php if($slide['layout_selection'] == 'static-img') : ?>
                                            <a href="#"><img class="hero-image-1" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/hero/circle design.png');" src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt=""></a>
                                            <?php else : ?>
                                                <?php
                                                    $product_id = $slide['include_products'];
                                                    
                                                    $product = wc_get_product( $product_id );
                                                    if( $product) {
                                                        $product_url = get_permalink($product->get_id());
                                                        $product_image_id = $product->get_image_id();
                                                        $product_image_url = wp_get_attachment_image_url( $product_image_id, 'large' );
                                                    }    
                                                ?>
                                                  <a href="<?php echo esc_url( $product_url ); ?>"><img class="hero-image-1" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/hero/circle design.png');" src="<?php echo esc_url( $product_image_url ); ?>" alt=""></a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if ( 'yes' === $settings['navigation'] ) : ?>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                <?php endif; ?>
                <?php if ( 'yes' === $settings['pagination'] ) : ?>
                    <div class="swiper-pagination <?php echo esc_attr($class); ?>"></div>
                <?php endif; ?>
            </div>
        </div>
        <?php } elseif($slider_layout === 'layout-2') { 
            if ($settings['video_type'] == 'youtube') {
                $video_url = esc_url(isset($settings['youtube_link']) ? $settings['youtube_link'] : '');
            } else {
                $video_url = esc_url(isset($settings['upload_video']['url']) ? $settings['upload_video']['url'] : '');
            } ?>
        <section class="slider__v3">
            <div class="slider-opacity slider__main-wrapper d-flex" style="background: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/slider-v3/fashion-shape.png'), url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/slider-v3/product-bgg-shape.png')">
                <div class="slider__left-image" data-autoplay="<?php echo esc_attr($auto_play); ?>" data-loop="<?php echo esc_attr($loop); ?>">
                    <div class="left-banner-slider">
                        <div class="banner__slider-wrapper swiper">
                            <div class="swiper-wrapper">
                            <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                            <div class="swiper-slide">
                                <img class="wow animate__animated animate__zoomIn" data-wow-duration="1s" data-wow-delay="0.5s" src="<?php echo esc_url($slide['banner_image']['url']); ?>" alt="">
                            </div>
                            <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                if( !empty($settings['slides'][0]['banner_image']) ){
                    $resposive_bg_img = $settings['slides'][0]['banner_image']['url'];
                }
                ?>
                <div class="slider__middle-wrapper" style="background-image: url('<?php echo esc_url( $resposive_bg_img ); ?>">
                    <div class="section__title-slider slider-v3-title swiper">
                        <div class="swiper-wrapper">
                        <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                        <div class="section__title swiper-slide">
                            <span class="sub__title"><?php echo esc_html( $slide['top_title'] ); ?></span>
                            <h2 class="main__title"><?php echo wp_kses_post( $slide['main_title'] ); ?></h2>
                            <p><?php echo esc_html( $slide['description'] ); ?></p>
                            <div class="heroBtn__wrapper d-flex">
                                <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="shop__btn-v3"><?php echo esc_html( $slide['button_text'] ); ?></a>
                                <div class="video-btn">
                                    <a href="<?php echo esc_url( $slide['button_link2']['url'] ); ?>" class="simple__button"><?php echo esc_html( $slide['button_text2'] ); ?></a>
                                    <a href="<?php echo($video_url); ?>" class="play__btn" data-fancybox="video-gallery" ><i class="ri-play-circle-line"></i></a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="slider__paginations" style="background: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/slider-v3/Shape.png');">
                        <h4><span class="active__pagination">01</span> 
                        <span class="upcomming__pagination">/03</span></h4>
                    </div>
                </div>

                <div class="slider__card-wrapper p-relative">
                    <div class="product__slider-wrapper slider swiper">
                        <div class="swiper-wrapper">
                        <?php
                        foreach ( $settings['slides'] as $index => $slide ) :
                            // print_r($slide);
                            $product_id = $slide['include_products'];
                            // print_r($product_id);
                            
                            $product = wc_get_product( $product_id );
                            if( $product || $slide['layout_selection'] == 'dynamic-img' ) {
                                // print_r($product);
                                $product_title = $product->get_name();
                                $product_description = $product->get_short_description();
                                $product_url = get_permalink($product->get_id());
                                $product_image_id = $product->get_image_id();
                                $product_image_url = wp_get_attachment_image_url( $product_image_id, 'large' );
                            } else {
                                $product_image_url = $slide['image']['url'];
                                $product_title = $slide['product_title'];
                            }
                            
                        ?>
                        <div class="slider__single-card swiper-slide">
                            <div class="card__image">
                                <a href="<?php echo esc_url( $product_url ); ?>"><img src="<?php echo esc_url( $product_image_url ); ?>" alt=""></a>
                            </div>
                            <div class="card__author text-center">
                                <?php
                                if( $product || $slide['layout_selection'] == 'dynamic-img' ) {
                                    if( $product) {
                                        $category_ids = $product->get_category_ids(); 
                                        if ( ! empty( $category_ids ) ) {
                                            foreach ( $category_ids as $category_id ) {
                                                // Get the category object
                                                $category = get_term( $category_id, 'product_cat' );
                                
                                                $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                                                echo '<span> '. wp_kses_post($categories_name). ' </span>';
                                            }
                                        }
                                    }
                                } else {
                                    echo '<span>' .$slide['product_category']. '</span>';
                                }
                                ?>
                                <a href="<?php echo esc_url( $product_url ); ?>"><p><?php echo esc_html( $product_title ); ?></p></a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar" style="width: 30%"></div>
                    </div>
                </div>
            </div>
        </section>
        <?php } elseif($slider_layout === 'layout-3') { ?>
            <section class="hero__slider-v3" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/jewelry/jewlery-bg.png');">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-7 col-lg-7 col-md-7">
                            <div class="hero__left swiper">
                                <div class="swiper-wrapper">
                                <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                                <div class="hero__content-wrapper swiper-slide">
                                    <div class="section__title">
                                        <span class="sub__title" data-animate="top"><?php echo esc_html( $slide['top_title'] ); ?></span>
                                        <h1 class="main__title" data-animate="bottom"><?php echo wp_kses_post( $slide['main_title'] ); ?></h1>
                                    </div>
                                    <div class="description-wrapper" data-animate="bottom">
                                        <p><?php echo esc_html( $slide['description'] ); ?></p>
                                    </div>
                                    <div class="buttom__wrapper" data-animate="bottom">
                                        <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="jewelry__btn"><?php echo esc_html( $slide['button_text'] ); ?><i class="ri-arrow-right-up-line"></i></a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5">
                            <div class="hero__right">
                                <div class="hero__image text-end">
                                    <div class="jewelry__image-wrapper" data-auto_play="<?php echo esc_attr($auto_play); ?>" data-loop="<?php echo esc_attr($loop); ?>">
                                        <div class="swiper jewelry__image-slider">
                                        <div class="swiper-wrapper">
                                        <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                                        <?php if($slide['layout_selection'] == 'static-img') : ?>
                                            <div class="swiper-slide">
                                            <img class="hero-image-1" src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt="" data-index="<?php echo $index; ?>">
                                            </div>
                                            <?php else : ?>
                                                <?php
                                                    $product_id = $slide['include_products'];
                                                    // print_r($product_id);
                                                    
                                                    $product = wc_get_product( $product_id );
                                                    if( $product) {
                                                        $product_url = get_permalink($product->get_id());
                                                        $product_image_id = $product->get_image_id();
                                                        $product_image_url = wp_get_attachment_image_url( $product_image_id, 'large' );
                                                    }    
                                                ?>
                                                <div class="swiper-slide">
                                                  <a href="<?php echo esc_url( $product_url ); ?>"><img class="hero-image-1" src="<?php echo esc_url( $product_image_url ); ?>" alt="" data-index="<?php echo $index; ?>"></a>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="header-wrapper">
                                    <h3><?php echo esc_html( $settings['promo_text'] ); ?></h3>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php } elseif($slider_layout === 'layout-4') { ?>
            <div class="hero__slider-v4" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/medical-equipment/bg-shape.png');">
                <div class="slider-wrapper" style="background-image: url('<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/medical-equipment/bg-image.png');">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-xl-7 col-lg-6 col-md-12">
                                <div class="hero__left-text swiper">
                                    <div class="swiper-wrapper">
                                    <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                                    <div class="hero__content-wrapper swiper-slide">
                                        <div class="section__title">
                                            <span class="sub__title" data-animate="top"><?php echo esc_html( $slide['top_title'] ); ?></span>
                                            <h1 class="main__title" data-animate="bottom"><?php echo wp_kses_post( $slide['main_title'] ); ?></h1>
                                        </div>
                                        <div class="description-wrapper" data-animate="bottom">
                                            <p><?php echo esc_html( $slide['description'] ); ?></p>
                                        </div>
                                        <div class="buttom__wrapper" data-animate="bottom">
                                            <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="equipment__btn"><?php echo esc_html( $slide['button_text'] ); ?><i class="ri-arrow-drop-right-line"></i></a>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-6 col-md-12">
                                <div class="hero__right">
                                    <div class="hero__image text-end">
                                        <div class="equipment__image-wrapper" data-auto_play="<?php echo esc_attr($auto_play); ?>" data-loop="<?php echo esc_attr($loop); ?>">
                                            <div class="swiper equipment__image-slider">
                                            <div class="swiper-wrapper">
                                            <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                                            <?php if($slide['layout_selection'] == 'static-img') : ?>
                                                <div class="swiper-slide">
                                                <img class="hero-image-1" src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt="" data-index="<?php echo $index; ?>">
                                                </div>
                                                <?php else : ?>
                                                    <?php
                                                        $product_id = $slide['include_products'];
                                                        // print_r($product_id);
                                                        
                                                        $product = wc_get_product( $product_id );
                                                        if( $product) {
                                                            $product_url = get_permalink($product->get_id());
                                                            $product_image_id = $product->get_image_id();
                                                            $product_image_url = wp_get_attachment_image_url( $product_image_id, 'large' );
                                                        }    
                                                    ?>
                                                    <div class="swiper-slide">
                                                    <a href="<?php echo esc_url( $product_url ); ?>"><img class="hero-image-1" src="<?php echo esc_url( $product_image_url ); ?>" alt="" data-index="<?php echo $index; ?>"></a>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="header-wrapper">
                                        <h3><?php echo esc_html( $settings['promo_text'] ); ?></h3>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } elseif($slider_layout === 'layout-5') { ?>
            <div class="sanitary-slider-wrapper">
            <div class="swiper sanitarySwiper-2">
                <div class="swiper-wrapper"> 
                    <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt="" data-index="<?php echo $index; ?>" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" >
                            <div class="overlay__shape"></div>
                            <div class="sanitary__slider-content" data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span><?php echo esc_html( $slide['top_title'] ); ?></span>
                                </div>
                                <div class="sanitary__main-title <?php echo esc_attr($color_span_class); ?>">
                                    <h2> <?php echo wp_kses_post( $slide['main_title'] ); ?></h2>
                                </div>
                                <p><?php echo esc_html( $slide['description'] ); ?></p>
                                <div class="sanitary__slider-btn">
                                    <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="jewelry__btn"><?php echo esc_html( $slide['button_text'] ); ?> <i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                  
                </div>
                <div class="card-slider-wrpper">
                    <div class="white-shape-overlay"></div>
                    <div thumbsSlider class="swiper sanitarySwiper card-swiper">
                        <div class="swiper-wrapper card-slider">
                        <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                            <div class="swiper-slide card-slide">
                                <img class="slider-mainbg" src="<?php echo esc_url( $slide['image']['url'] ); ?>" alt="" data-index="<?php echo $index; ?>" alt="slider-1">
                            </div>      
                        <?php endforeach; ?>
                        </div>
                        <div class="swiper-button-next card-next"><i class="fa-solid fa-angle-right"></i></div>
                        <div class="swiper-button-prev card-next"><i class="fa-solid fa-angle-left"></i></div>
                    </div>
                </div>

            </div>
        </div>
        <?php }  elseif($slider_layout === 'layout-6') { ?>
            <div class="sanitary-slider-wrapper mt-100">
            <div class="swiper mySwiper2">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-01.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" >
                            <div class="overlay__shape"></div>
                            <div class="sanitary__slider-content" data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury <span>Meets Comfort</span></h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="#" class="jewelry__btn">See All Collection <i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-02.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" >
                            <div class="sanitary__slider-content" data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury <span>Meets Comfort</span></h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="" class="jewelry__btn">See All Collection<i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper">
                            <div class="sanitary__slider-content"  data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury <span>Meets Comfort</span></h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="" class="jewelry__btn">See All Collection<i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" >
                            <div class="sanitary__slider-content" data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury <span>Meets Comfort</span></h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="" class="jewelry__btn">See All Collection<i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" >
                            <div class="sanitary__slider-content" data-animate="right">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury <span>Meets Comfort</span></h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="" class="jewelry__btn">See All Collection<i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="slider-mainbg" data-animate="left">
                            <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                        </div>
                        <div class="sanitary__slider-content-wrapper" data-animate="right">
                            <div class="sanitary__slider-content">
                                <div class="sanitary__sub-title">
                                    <span>Decorate as you like.</span>
                                </div>
                                <div class="sanitary__main-title">
                                    <h2>Where Luxury Meets Comfort</h2>
                                </div>
                                <p>Step into a world of elegance and timeless
                                    beauty at our jewelry store, where every
                                    piece is crafted to perfection. From
                                    dazzling diamond rings to exquisite
                                    gold.</p>
                                <div class="sanitary__slider-btn">
                                    <a href="" class="jewelry__btn">See All Collection<i
                                            class="ri-arrow-right-up-line"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-slider-wrpper">
                    <div class="white-shape-overlay"></div>
                    <div thumbsSlider class="swiper mySwiper card-swiper">
                        <div class="swiper-wrapper card-slider">
                            <div class="swiper-slide card-slide">
                                <img class="slider-mainbg" src="/assets/img/sanitary/slider-bg-01.png" alt="slider-1">
                            </div>
                            <div class="swiper-slide card-slide">
                                <img src="/assets/img/sanitary/slider-bg-02.png" alt="slider-1">
                            </div>
                            <div class="swiper-slide card-slide">
                                <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                            </div>
                            <div class="swiper-slide card-slide">
                                <img src="/assets/img/sanitary/slider-bg-03.png" alt="slider-1">
                            </div>
                            <div class="swiper-slide card-slide">
                                <img src="/assets/img/sanitary/slider-bg-02.png" alt="slider-1">
                            </div>
                            <div class="swiper-slide card-slide">
                                <img src="/assets/img/sanitary/slider-bg-01.png" alt="slider-1">
                            </div>
                        </div>
                        <div class="swiper-button-next card-next"><i class="fa-solid fa-angle-right"></i></div>
                        <div class="swiper-button-prev card-next"><i class="fa-solid fa-angle-left"></i></div>
                    </div>
                </div>

            </div>
        </div> 

        <?php }
        

    }
}
$widgets_manager->register( new Benariz_Slider_Widget() );