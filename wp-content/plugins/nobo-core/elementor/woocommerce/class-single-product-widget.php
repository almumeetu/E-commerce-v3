<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Benariz_Single_Product_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'single_product_widget';
    }

    public function get_title() {
        return __( 'NT Single Product', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-product-categories';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'layout_section',
            [
                'label' => esc_html__( 'Layout', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'select_layout',
			[
				'label' => esc_html__( 'Select Layout', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'limited-offer',
				'options' => [
					'' => esc_html__( 'Default', 'nobo-core' ),
					'limited-offer' => esc_html__( 'Limited Offer', 'nobo-core' ),
					'comming-soon'  => esc_html__( 'Comming Soon', 'nobo-core' ),
					'trending'  => esc_html__( 'Trending Now', 'nobo-core' ),
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'banner_section',
            [
                'label' => esc_html__( 'Promo Bnner', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'trending',
                    ],
                ],
            ]
        );
        $this->add_control(
			'banner_image',
			[
				'label' => esc_html__( 'Choose Banner Image', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => get_template_directory_uri()."/assets/img/v-2/comming-soon/Image (9).png",
				],
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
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
        $this->end_controls_section();
        // Image controls
        $this->start_controls_section(
            'product_images_section',
            [
                'label' => esc_html__( 'Product Images', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'selected_product',
            [
                'label' => esc_html__( 'Select Product', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'options' => $this->get_products_list(),
                'label_block' => true,
                'multiple' => false,
                'default' => '',
            ]
        );

        $this->end_controls_section();

        // Content controls
        $this->start_controls_section(
            'product_content_section',
            [
                'label' => esc_html__( 'Product Content Show/Hide', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'limited-offer',
                    ],
                ],
            ]
        );

        $this->add_control(
            'show_product_cat_name',
            [
                'label' => esc_html__( 'Show Category Name', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'show_product_title',
            [
                'label' => esc_html__( 'Show Product Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_product_review',
            [
                'label' => esc_html__( 'Show Product Review', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ],
            ]
        );
        
        $this->add_control(
            'show_product_description',
            [
                'label' => esc_html__( 'Show Product Description', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        
        $this->add_control(
            'show_product_price',
            [
                'label' => esc_html__( 'Show Product Price', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ],
            ]
        );

        $this->add_control(
            'show_count_down',
            [
                'label' => esc_html__( 'Show Counter', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_add_to_cart',
            [
                'label' => esc_html__( 'Show Add To Cart', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ],
            ]
        );
        $this->add_control(
            'show_wishlist',
            [
                'label' => esc_html__( 'Show Wishlist', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ],
            ]
        );
        
        $this->end_controls_section();

        $this->start_controls_section(
            'countdown_section',
            [
                'label' => esc_html__( 'Countdown Settings', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'limited-offer',
                    ],
                ],
            ]
        );

        $this->add_control(
            'countdown_end_date',
            [
                'label'       => esc_html__( 'Countdown End Date', 'nobo-core' ),
                'type'        => \Elementor\Controls_Manager::DATE_TIME,
                'picker'      => true,
                'default'     => date('Y-m-d H:i:s', strtotime('+56 days 12 hours 40 minutes 13 seconds')),
                'description' => esc_html__( 'Set the end date and time for the countdown.', 'nobo-core' ),
            ]
        );
    
        $this->end_controls_section();
        $this->start_controls_section(
            'button_section',
            [
                'label' => esc_html__( 'Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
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
        $this->start_controls_section(
            'style_promo_banner',
            [
                'label' => esc_html__( 'Promo Banner', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'trending',
                    ],
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography',
                'label' => 'Sub Heading Typography',
				'selector' => '{{WRAPPER}} .upcoming__wrapper .section__title .sub__title',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography_v3',
                'label' => 'Sub Heading Typography',
				'selector' => '{{WRAPPER}} .trends__right .section__title .sub__title',
                'condition' => [
                    'select_layout' => 'trending',
                ],
			]
		);
        $this->add_control(
			'sub_heading_color',
			[
				'label' => esc_html__( 'Sub Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .section__title .sub__title' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .section__title .sub__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label' => 'Heading Typography',
				'selector' => '{{WRAPPER}} .comming__soon-v2 .upcoming__wrapper .section__title .main__title',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography_v3',
                'label' => 'Heading Typography',
				'selector' => '{{WRAPPER}} .trends__right .section__title h3',
                'condition' => [
                    'select_layout' => 'trending',
                ],
			]
		);
        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .section__title .main__title' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .section__title h3' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'banner_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .comming__soon-v2' => 'background: {{VALUE}}',
				],
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'style_category',
            [
                'label' => esc_html__( 'Category', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_product_cat_name' => 'yes',
                ],
            ],
            
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography',
				'selector' => '{{WRAPPER}} .offer__content>span',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography_v2',
				'selector' => '{{WRAPPER}} .comming__soon-v2 .overlay__wrappers .overlay__pro .pro__content span',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography_v3',
				'selector' => '{{WRAPPER}} .trends__right .trending__product .trending__details>span',
                'condition' => [
                    'select_layout' => 'trending',
                ]
			]
		);
        $this->add_control(
			'category_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content>span' => 'color: {{VALUE}}',
					'{{WRAPPER}} .comming__soon-v2 .overlay__wrappers .overlay__pro .pro__content span' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .trending__product .trending__details span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_title',
            [
                'label' => esc_html__( 'Title', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_product_title' => 'yes',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'selector' => '{{WRAPPER}} .offer__content h4',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_v2',
				'selector' => '{{WRAPPER}} .comming__soon-v2 .overlay__wrappers .overlay__pro .pro__content h6',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_v3',
				'selector' => '{{WRAPPER}} .trends__right .trending__product .trending__details h6',
                'condition' => [
                    'select_layout' => 'trending',
                ]
			]
		);
        $this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content h4' => 'color: {{VALUE}}',
					'{{WRAPPER}} .comming__soon-v2 .overlay__wrappers .overlay__pro .pro__content h6' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .trending__product .trending__details h6' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'style_price_v3',
            [
                'label' => esc_html__( 'Price', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'select_layout' => 'trending',
                ]
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography_v3',
				'selector' => '{{WRAPPER}} .trends__right .trending__product .trending__details .price span',
			]
		);
        $this->add_control(
			'price_color_v3',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .trends__right .trending__product .trending__details .price span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();
        
        $this->start_controls_section(
            'style_review',
            [
                'label' => esc_html__( 'Review', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_product_review' => 'yes',
                    'select_layout' => 'limited-offer'
                ],
            ]
        );

        $this->add_control(
			'review_color',
			[
				'label' => esc_html__( 'Star Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content .product__reviews i' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_description',
            [
                'label' => esc_html__( 'Description', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_product_description' => 'yes',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'selector' => '{{WRAPPER}} .offer__content p',
                'condition' => [
                    'select_layout' => 'limited-offer'
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v2',
				'selector' => '{{WRAPPER}} .comming__soon-v2 .upcoming__wrapper p',
                'condition' => [
                    'select_layout' => 'comming-soon'
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_v3',
				'selector' => '{{WRAPPER}} .trends__right .trending__product p',
                'condition' => [
                    'select_layout' => 'trending'
                ]
			]
		);
        $this->add_control(
			'description_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content p' => 'color: {{VALUE}}',
					'{{WRAPPER}} .comming__soon-v2 .upcoming__wrapper p' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .trending__product p' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_price',
            [
                'label' => esc_html__( 'Price', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_product_price' => 'yes',
                    'select_layout' => 'limited-offer',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography',
				'selector' => '{{WRAPPER}} .offer__content .price',
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content .price' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_counter',
            [
                'label' => esc_html__( 'Counter', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'limitrd-offer',
                    ],
                    'show_count_down' => 'yes',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'counter_typography',
				'selector' => '{{WRAPPER}} .offer__content .counters .count h3',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'counter_typography_v2',
				'selector' => '{{WRAPPER}} .upcoming__wrapper .counters .count h3',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ]
			]
		);
        $this->add_control(
			'counter_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content .counters .count h3' => 'color: {{VALUE}}',
					'{{WRAPPER}} .upcoming__wrapper .counters .count h3' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'counter_label_typography',
                'label'=>esc_html__( 'Label Typography', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .offer__content .count span',
                'condition' => [
                    'select_layout' => 'limited-offer',
                ]
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'counter_label_typography_v2',
                'label'=>esc_html__( 'Label Typography', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .upcoming__wrapper .counters .count span',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ]
			]
		);
        $this->add_control(
			'counter_label_color',
			[
				'label' => esc_html__( 'Label Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content .count span' => 'color: {{VALUE}}',
					'{{WRAPPER}} .upcoming__wrapper .counters .count span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'style_button',
            [
                'label' => esc_html__( 'Button', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_add_to_cart' => 'yes',
                    'select_layout' => 'limited-offer',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .add__cart-btn a',
			]
		);
        $this->add_control(
			'button_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .add__cart-btn a' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'button_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .add__cart-btn a.main__btn' => 'background-color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'button_border',
				'selector' => '.add__cart-btn a.main__btn',
			]
		);
        $this->add_control(
			'wish_button_color',
			[
				'label' => esc_html__( 'Wishlist Button Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .offer__content .add__cart-btn i' => 'color: {{VALUE}}',
				],
                'condition' => [
                    'show_wishlist' => 'yes',
                ],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'style_button_v2',
            [
                'label' => esc_html__( 'Button', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'select_layout' => [
                        'comming-soon',
                        'trending',
                    ],
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography_v2',
				'selector' => '{{WRAPPER}} .upcoming__wrapper .explore__btn',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography_v3',
				'selector' => '{{WRAPPER}} .trends__right .explore__btn',
                'condition' => [
                    'select_layout' => 'trending',
                ],
			]
		);
        $this->start_controls_tabs(
            'style_tabs'
        );

        $this->start_controls_tab(
            'style_normal_button',
            [
                'label' => esc_html__( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'button_color_v2',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .explore__btn' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .explore__btn' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'button_bg_color_v2',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .explore__btn' => 'background : {{VALUE}}',
					'{{WRAPPER}} .trends__right .explore__btn' => 'background : {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'border',
				'selector' => '{{WRAPPER}} .upcoming__wrapper .explore__btn',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'border_v2',
				'selector' => '{{WRAPPER}} .trends__right .explore__btn',
                'condition' => [
                    'select_layout' => 'trending',
                ],
			]
		);
        $this->end_controls_tab();
        $this->start_controls_tab(
            'style_hover_button',
            [
                'label' => esc_html__( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'button_hover_color_v2',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .explore__btn:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .trends__right .explore__btn:hover' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'button_hover_bg_color_v2',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .upcoming__wrapper .explore__btn:hover' => 'background : {{VALUE}}',
					'{{WRAPPER}} .trends__right .explore__btn:hover' => 'background : {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'hover_border',
				'selector' => '{{WRAPPER}} .upcoming__wrapper .explore__btn:hover',
                'condition' => [
                    'select_layout' => 'comming-soon',
                ],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			[
				'name' => 'hover_border_v2',
				'selector' => '{{WRAPPER}} .trends__right .explore__btn:hover',
                'condition' => [
                    'select_layout' => 'trending',
                ],
			]
		);
        $this->end_controls_tab();
        $this->end_controls_tabs();
        
        $this->end_controls_section();
        
    }

    private function get_products_list() {
        $products = wc_get_products([
            'limit' => -1,
        ]);
        
        $options = [];
        foreach ( $products as $product ) {
            $options[ $product->get_id() ] = $product->get_name();
        }
        
        return $options;
    }
    

    protected function render() {
        $settings = $this->get_settings_for_display();
        $layout = $settings['select_layout'];
        $button_text = $settings['button_text'];
        $button_url = $settings['button_url'];
    
        // Get the selected product ID
        $product_id = $settings['selected_product'];
    
        // Fetch the product based on the selected ID
        $product = wc_get_product( $product_id );

        // echo "<pre>";
        // print_r($product);
    
        if ( ! $product ) {
            echo '<p>' . esc_attr(__( 'No product found.', 'nobo-core' ) ) . '</p>';
            return;
        }
    
        // Get product details
        $product_title = $product->get_name();
        $product_description = $product->get_short_description();
        $product_url = get_permalink($product->get_id());
        $product_price = number_format(floatval($product->get_price()), 2, '.', '');
        $product_image_id = $product->get_image_id();
        $product_gallery_ids = $product->get_gallery_image_ids();
        $currency_symbol = get_woocommerce_currency_symbol();
        $average_rating = $product->get_average_rating(); // Get the average rating
        $rating_count = $product->get_review_count(); // Get the number of reviews
    
        // Convert average rating to number of full stars, half stars, and empty stars
        $full_stars = floor($average_rating);
        $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
        $empty_stars = 5 - $full_stars - $half_star;
    
        // Get the main product image URL
        $product_image_url = wp_get_attachment_image_url( $product_image_id, 'large' );
        $countdown_end_date = !empty($settings['countdown_end_date']) ? $settings['countdown_end_date'] : '';
        if( $layout == 'limited-offer') {
        ?>
        <div class="limited__offer-area">
            <div class="container-fluid">

            <div class="row">
                <div class="col-xl-7">
                    <div class="offer__left">
                        <div class="product-imgs d-flex">
                            <div class="img-display">
                                <div class="img-showcase">
                                    <?php
                                    // Combine the main product image with the gallery images
                                    if ( $product_image_url ) {
                                        echo '<img src="' . esc_url( $product_image_url ) . '" alt="' . esc_attr( $product_title ) . '">';
                                    }

                                    // Display the gallery images
                                    if ( ! empty( $product_gallery_ids ) ) {
                                        foreach ( $product_gallery_ids as $gallery_image_id ) {
                                            $gallery_image_url = wp_get_attachment_image_url( $gallery_image_id, 'large' );
                                            echo '<img src="' . esc_url( $gallery_image_url ) . '" alt="' . esc_attr( $product_title ) . '">';
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="img-select">
                                <?php
                                $index = 1;

                                // Display the main product image as the first thumbnail
                                if ( $product_image_url ) {
                                    echo '<div class="img-item">
                                        <a href="#" data-id="' . esc_attr( $index ) . '">
                                            <img src="' . esc_url( $product_image_url ) . '" alt="' . esc_attr( $product_title ) . '">
                                        </a>
                                    </div>';
                                    $index++;
                                }

                                // Display the gallery thumbnails
                                if ( ! empty( $product_gallery_ids ) ) {
                                    foreach ( $product_gallery_ids as $gallery_image_id ) {
                                        $gallery_image_url = wp_get_attachment_image_url( $gallery_image_id, 'thumbnail' );
                                        echo '<div class="img-item">
                                            <a href="#" data-id="' . esc_attr( $index ) . '">
                                                <img src="' . esc_url( $gallery_image_url ) . '" alt="' . esc_attr( $product_title ) . '">
                                            </a>
                                        </div>';
                                        $index++;
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-xl-5">
                <div class="offer__content pt-50 pl-50">
                    <?php
                    $category_ids = $product->get_category_ids(); 
                    if ( ! empty( $category_ids ) ) {
                        foreach ( $category_ids as $category_id ) {
                            // Get the category object
                            $category = get_term( $category_id, 'product_cat' );
            
                            // Output the category name
                            if ( $category->parent == 0 && 'yes' === $settings['show_product_cat_name']) {
                                // Output the parent category name
                                $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                                echo '<span> '. wp_kses_post($categories_name). ' </span>';
                            }
                        }
                    }
                    ?>
                    <?php if ( 'yes' === $settings['show_product_title'] && ! empty( $product_title ) ) : ?>
                        <h4><?php echo esc_html( $product_title ); ?></h4>
                    <?php endif; ?>

                    <div class="product__reviews d-flex">
                        <?php 
                        // Display full stars
                        if ( 'yes' === $settings['show_product_review'] ) {
                        for ($i = 0; $i < $full_stars; $i++) {
                            echo '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                                </svg>';
                        }
                        // Display half star
                        if ($half_star) {
                            echo '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_3808_26908)">
                                <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#E8E8EA"/>
                                <g clip-path="url(#clip1_3808_26908)">
                                <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#FDB022"/>
                                </g>
                                </g>
                                <defs>
                                <clipPath id="clip0_3808_26908">
                                <rect width="20" height="20" fill="white"/>
                                </clipPath>
                                <clipPath id="clip1_3808_26908">
                                <rect width="10" height="20" fill="white"/>
                                </clipPath>
                                </defs>
                                </svg>';
                        }
                        }
                        ?>
                    </div>

                    <?php if ( 'yes' === $settings['show_product_description'] && ! empty( $product_description ) ) : ?>
                        <p><?php echo wp_kses_post( $product_description ); ?></p>
                    <?php endif; ?>

                    <?php if ( 'yes' === $settings['show_product_price'] && ! empty( $product_price ) ) : ?>
                        <h5 class="price"><?php echo esc_attr($currency_symbol); ?><?php echo wp_kses_post( $product_price ); ?></h5>
                    <?php endif; ?>
                    
                    <?php if ( 'yes' === $settings['show_count_down'] ) : ?>
                    <div class="counters d-flex" data-countdown_end_date="<?php echo esc_attr($countdown_end_date); ?>">
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-days">56</h3>
                                    <span>Days</span>
                                </div>
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-hours">12</h3>
                                    <span>Hours</span>
                                </div>
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-minutes">40</h3>
                                    <span>Mins</span>
                                </div>
                                <div class="count text-center">
                                    <h3 id="countdown-seconds">13</h3>
                                    <span>Sec</span>
                                </div>
                    </div>
                    <?php endif; ?>
                    <div class="add__cart-btn d-flex align-items-center">
                        <?php 
                        if ( 'yes' === $settings['show_add_to_cart']) { ?>
                            <a class="main__btn mr-30 add-to-cart product-quantity" data-product-id="<?php echo esc_attr( $product_id ); ?>" data-product-name="<?php echo esc_attr( $product_title ); ?>" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>">Add To Cart</a>
                        <?php }
                        global $wpdb;
                        $table_name = $wpdb->prefix . 'wishlist';
                        $user_id = get_current_user_id();
                        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND product_id = %d", $user_id, $product_id));
                        ?>
                        <?php 
                        if('yes' === $settings['show_wishlist']) {
                        if($exists) { ?>
                        <button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>
                        <?php  
                        } else { ?>
                        <a href="#" class="add-to-wishlist" data-product-id="<?php echo esc_attr( $product_id ); ?>"><i class="ri-heart-3-line"></i></a>
                        <?php
                        }}
                        ?>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>
        <?php 
        } 
        elseif( $layout == 'comming-soon' ){
        ?>
         <!-- Coming Soon Area Start Here -->
        <section class="comming__soon-v2">
            <div class="right__image responsive-view">
                <img src="<?php echo esc_url( $settings['banner_image']['url'] ); ?>" alt="img">
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-xxl-7 col-xl-6 col-lg-6 left-area">
                        <div class="upcoming__wrapper">
                            <div class="section__title">
                                <span class="sub__title">
                                    <?php echo esc_html( $settings['banner_sub_heading'] ); ?>
                                </span>
                                <h2 class="main__title">
                                    <?php echo esc_html( $settings['banner_heading'] ); ?>
                                </h2>
                            </div>
                            <div class="product-img-slider">
                                <div class="overlay__wrappers">
                                    <div class="overlay__pro ">
                                        <div class="image-container">
                                            <?php
                                            // Combine the main product image with the gallery images
                                            if ( $product_image_url ) {
                                                echo '<div class="gallery-slide-phone"><img src="' . esc_url( $product_image_url ) . '" alt="' . esc_attr( $product_title ) . '"></div>';
                                            }
                                            // Display the gallery images
                                            if ( ! empty( $product_gallery_ids ) ) {
                                                foreach ( $product_gallery_ids as $gallery_image_id ) {
                                                    $gallery_image_url = wp_get_attachment_image_url( $gallery_image_id, 'large' );
                                                    echo '<div class="gallery-slide-phone"><img src="' . esc_url( $gallery_image_url ) . '" alt="' . esc_attr( $product_title ) . '"></div>';
                                                }
                                            }
                                            ?>  
                                        </div>
                                        <div class="pro__content">
                                            <?php
                                                $category_ids = $product->get_category_ids(); 
                                                if ( ! empty( $category_ids ) ) {
                                                    foreach ( $category_ids as $category_id ) {
                                                        // Get the category object
                                                        $category = get_term( $category_id, 'product_cat' );
                                        
                                                        // Output the category name
                                                        if ( $category->parent == 0 && 'yes' === $settings['show_product_cat_name']) {
                                                            // Output the parent category name
                                                            $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                                                            echo '<span> '. wp_kses_post($categories_name). ' </span>';
                                                        }
                                                    }
                                                }
                                            ?>
                                            <?php if ( 'yes' === $settings['show_product_title'] && ! empty( $product_title ) ) : ?>
                                            <a href="<?php echo esc_url( $product_url ); ?>"><h6><?php echo esc_html( $product_title ); ?></h6></a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if ( 'yes' === $settings['show_product_description'] && ! empty( $product_description ) ) : ?>
                                <p><?php echo wp_kses_post( substr($product_description,0,142) ); ?></p>
                            <?php endif; ?>
                            <?php if ( 'yes' === $settings['show_count_down'] ) : ?>
                            <div class="counters d-flex" data-countdown_end_date="<?php echo esc_attr($countdown_end_date); ?>">
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-days">56</h3>
                                    <span>Days</span>
                                </div>
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-hours">12</h3>
                                    <span>Hours</span>
                                </div>
                                <div class="count mr-20 text-center">
                                    <h3 id="countdown-minutes">40</h3>
                                    <span>Mins</span>
                                </div>
                                <div class="count text-center">
                                    <h3 id="countdown-seconds">13</h3>
                                    <span>Sec</span>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div>
                                <?php if( $button_text ): ?>
                                <a href="<?php echo esc_url( $button_url['url'] ); ?>" class="explore__btn explore__btn-2"><?php echo esc_html( $button_text ); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>   
                    </div>
                    <div class="col-xxl-5 col-xl-6 col-lg-6 right-area">
                        <div class="overlay__wrappers">
                            <div class="overlay__pro ">
                                <div class="image-container">
                                    <?php
                                    // Combine the main product image with the gallery images
                                    if ( $product_image_url ) {
                                        echo '<div class="gallery-slide"><img src="' . esc_url( $product_image_url ) . '" alt="' . esc_attr( $product_title ) . '"></div>';
                                    }
                                    // Display the gallery images
                                    if ( ! empty( $product_gallery_ids ) ) {
                                        foreach ( $product_gallery_ids as $gallery_image_id ) {
                                            $gallery_image_url = wp_get_attachment_image_url( $gallery_image_id, 'large' );
                                            echo '<div class="gallery-slide"><img src="' . esc_url( $gallery_image_url ) . '" alt="' . esc_attr( $product_title ) . '"></div>';
                                        }
                                    }
                                    ?>  
                                </div>
                                <div class="pro__content">
                                    <?php
                                        $category_ids = $product->get_category_ids(); 
                                        if ( ! empty( $category_ids ) ) {
                                            foreach ( $category_ids as $category_id ) {
                                                // Get the category object
                                                $category = get_term( $category_id, 'product_cat' );
                                
                                                // Output the category name
                                                if ( $category->parent == 0 && 'yes' === $settings['show_product_cat_name']) {
                                                    // Output the parent category name
                                                    $categories_name = wc_get_product_category_list($product->get_ID(), ', ');
                                                    echo '<span> '. wp_kses_post($categories_name). ' </span>';
                                                }
                                            }
                                        }
                                    ?>
                                    <?php if ( 'yes' === $settings['show_product_title'] && ! empty( $product_title ) ) : ?>
                                    <a href="<?php echo esc_url( $product_url ); ?>"><h6><?php echo esc_html( $product_title ); ?></h6></a>
                                    <?php endif; ?>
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
        elseif( $layout == 'trending' ) {
            $trend_product = wc_get_product( $product_id );    
        ?>
        <!-- Trend Section Strat Here -->
        <section class="trendss">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-xl-6">
                        <?php
                        if ($trend_product->is_type('grouped')) : 
                        ?>
                        <div class="trends__left">
                            <?php 
                            echo $trend_product->get_image('full'); 
                            $grouped_products = $product->get_children();
                            if (!empty($grouped_products)) {
                                $i = 1;
                                foreach ($grouped_products as $grouped_product_id) {
                                    $grouped_product = wc_get_product($grouped_product_id);
                                    if( $i > 3 ) {
                                        break;
                                    }
                            ?>
                            <div class="trends__features-<?php echo $i; ?> trends__features-common">
                                <span class="list-item"><?php echo esc_html( $i ); ?></span>
                                <div class="p-relative">
                                    <div class="overlay__trends-<?php echo $i ; ?> overlay__trends-common">
                                        <?php echo $grouped_product->get_image(); ?>
                                        <div class="trends__author-overlay">
                                            <h6><?php echo esc_html( $grouped_product->get_name() ); ?></h6>
                                            <p class="pricess"><?php echo $grouped_product->get_price_html(); ?></p>
                                        </div>
                                        <div class="triangle-down"></div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                    $i++;
                                }
                            }
                            ?>
                        </div>
                        <?php else : ?>
                            <div class="trends__left">
                                <?php echo $trend_product->get_image('full'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-lg-5 col-xl-6">
                        <div class="trends__right pl-20">
                            <div class="row">
                                <div class="col-xl-12 text-left">
                                    <div class="section__title">
                                        <span class="sub__title">
                                            <?php echo esc_html( $settings['banner_sub_heading'] ); ?>
                                        </span>
                                        <h3>
                                            <?php echo esc_html( $settings['banner_heading'] ); ?>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                            <?php 
                            if ($trend_product->is_type('grouped')) : 
                                $grouped_products = $product->get_children();
                                if (!empty($grouped_products)) {
                                    $index = 1;
                                    foreach ($grouped_products as $grouped_product_id) {
                                        if( $index > 3 ) {
                                            break;
                                        }
                                        $grouped_product = wc_get_product($grouped_product_id);
                            ?>
                            <div class="trending__product d-flex p-relative">
                                <div class="indexing p-absolute">
                                    <h2>0<?php echo esc_html( $index ); ?></h2>
                                </div>
                                <div class="trending__img">
                                     <?php echo $grouped_product->get_image(); ?>
                                </div>
                                <div class="trending__details">
                                    <a href="<?php echo esc_html( get_permalink($grouped_product->get_id()) ); ?>"><h6><?php echo esc_html( $grouped_product->get_name() ); ?></h6></a>
                                    <?php
                                    $categories = $grouped_product->get_category_ids();
                                    if (!empty($categories)) {
                                        $category_names = [];
                                        foreach ($categories as $category_id) {
                                            $category = get_term($category_id, 'product_cat');
                                            if ($category && !is_wp_error($category)) {
                                                $category_names[] = $category->name;
                                            }
                                        }
                                        echo '<span>' . implode(', ', $category_names) . '</span>';
                                    }
                                    ?>
                                    <h4 class=" current__price price"><?php echo wc_price($grouped_product->get_price()); ?></h4>
                                </div>
                            </div>
                            <?php 
                                $index++;
                                }
                                }
                            ?>
                            <?php else: ?>
                            <div class="trending__product not-group-product d-flex p-relative">
                                <a href="<?php echo esc_url( get_permalink( $trend_product->get_id() ) ); ?>"><h6><?php echo esc_html( $trend_product->get_name() ); ?></h6></a>
                                <div class="f__p-price d-flex">
                                    <h4 class=" current__price price"><?php echo wc_price($trend_product->get_price()); ?></h4>
                                    <h4 class="old__price price"><?php echo wc_price( $trend_product->get_regular_price() ); ?></h4>   
                                </div>
                                <p><?php echo $trend_product->get_short_description(); ?></p>
                            </div>
                            <?php endif; ?>
                            <div class="buy__all">
                                <a href="<?php echo esc_url( get_permalink( $trend_product->get_id() ) ); ?>" class="explore__btn explore__btn-2">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trend Section End Here -->
        <?php
        }
    }
    
}
$widgets_manager->register( new Benariz_Single_Product_Widget() );
