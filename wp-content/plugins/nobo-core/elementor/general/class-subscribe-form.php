<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
class Benariz_Subscribe_Form_Custom_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name(){
        return 'nt-custom-subscribe-form';
    }
    public function get_title(){
        return esc_html__( 'NT Subscribe Form', 'nobo-core' );
    }
    public function get_icon(){
        return 'eicon-form-horizontal';
    }
    public function get_categories(){
        return ["nt-elements", "general"];
    }
    protected function _register_controls() {

        $this->start_controls_section(
            'from_general_setting',
            [
                'label' => __('General', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'subscribtion_layout_selection',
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
        $this->add_control(
			'section_title',
			[
				'label' => esc_html__( 'Section Title', 'nobo-core' ),
				'type' => Controls_Manager::TEXTAREA,
				'default' => 'Get Latest Updates & Big Deals',
				'placeholder' => esc_html__( 'Type your title here', 'nobo-core' ),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
            ]
            ],
            
		);
        $this->add_control(
			'section_description',
			[
				'label' => esc_html__( 'Description', 'nobo-core' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => 'Sign up to your newsletters for all the latest update and our barnoi exclusive promotion.',
				'placeholder' => esc_html__( 'Type your description here', 'nobo-core' ),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
            ]
            ],
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'form_section',
            [
                'label' => __('Form Setting', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ],
        );
        $forms = $this->get_mc4wp_forms();
        $form_options = [];
        foreach ($forms as $form) {
            $form_options[$form->ID] = $form->post_title;
        }

        $this->add_control(
            'mc4wp_form_id',
            [
                'label' => esc_html__('Select MC4WP Form', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => $form_options,
                'default' => '',
                'description' => __('Select the Mailchimp form to display', 'nobo-core'),
            ],
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'bg_section',
            [
                'label' => __('Background', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
        );
        $this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'background',
				'types' => [ 'classic', 'gradient','image', 'video' ],
				'selector' => '{{WRAPPER}} .cta__section',
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/footer/cta-banner.png',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
		);
        $this->add_control(
            'overlay_color',
            [
                'label' => esc_html__('Overlay Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cta__section::before' => 'background-color: {{VALUE}} !important;',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'title_section',
            [
                'label' => __('Typography', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__section h3',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],

		);

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__section p',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'color_section',
            [
                'label' => __('Text Color', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
            ]
            ]
        );
        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Heading', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section h3' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'description_color',
			[
				'label' => esc_html__( 'Description', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section p' => 'color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'input_section',
            [
                'label' => __('Input Field', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
        );
        $this->add_control(
			'input_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .subcription__mailchimp-form form input' => 'background-color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                  ]
			],
		);
        $this->add_control(
			'input_text_color',
			[
				'label' => esc_html__( 'Text Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .subcription__mailchimp-form form input' => 'color: {{VALUE}}',
					'{{WRAPPER}} .subcription__mailchimp-form form input::placeholder' => 'color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
			],
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'input_text_typography',
                'label'=>__('Text Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__wrapper-1 form input',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
		);
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'input_border',
                'label' => __( 'Border', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .subcription__mailchimp-form form input',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_responsive_control(
			'input_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'nobo-core' ),
				'type' =>  Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .subcription__mailchimp-form form input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
			],
		);
        $this->add_responsive_control(
            'input_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem','custom'],
                'selectors' => [
                    '{{WRAPPER}} .subcription__mailchimp-form form input' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'button_section',
            [
                'label' => __('Button', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
        );
        $this->add_control(
			'button_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section form button' => 'background-color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                  ]
			],
		);
        $this->add_control(
			'button_bg_hover_color',
			[
				'label' => esc_html__( 'Background Hover Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section form button:hover' => 'background-color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                  ]
			],
		);
        $this->add_control(
			'button_text_color',
			[
				'label' => esc_html__( 'Text Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section form button' => 'color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
			],
		);
        $this->add_control(
			'button_text_hover_color',
			[
				'label' => esc_html__( 'Text Hover Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__section form button:hover' => 'color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
			],
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .cta__section form button',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ],
		);
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'label' => __( 'Border', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .cta__section form button',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_responsive_control(
			'button_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'nobo-core' ),
				'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .cta__section form button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
			],
		);
        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem','custom'],
                'selectors' => [
                    '{{WRAPPER}} .cta__section form button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-1'
                ]
            ]
        );

        $this->end_controls_section();

        // cta__section_2 style control
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );

        $this->add_control(
            'cta_2_title',
            [
                'label' => __('Heading', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Catch The Latest News & Exciting Deals!', 'nobo-core'),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_control(
            'cta_2_bgtitle',
            [
                'label' => __('Background Heading', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => __('UPDATE FASHION', 'nobo-core'),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_control(
            'cta_2_description',
            [
                'label' => __('Description', 'nobo-core'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __('Sign Up for Our Newsletter to Unlock Exclusive Barnoi Promotions and Stay Ahead with the Latest Updates', 'nobo-core'),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_control(
            'cta_2_image_bg',
            [
                'label' => __('CTA shape background', 'nobo-core'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . 'assets\img\subscription/subscription-bg_Shape.png',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_control(
            'cta_2_image',
            [
                'label' => __('CTA Image ', 'nobo-core'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . 'assets\img\subscription/subscription-bg.png',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem','custom'],
                'selectors' => [
                    '{{WRAPPER}} .cta__v2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );

        $this->add_responsive_control(
            'margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem','custom'],
                'selectors' => [
                    '{{WRAPPER}} .cta__v2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'cta_2_heading',
            [
                'label' => __('Heading', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'heading_2__typography',
                'label'=>__('Heading Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__title h3',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],

		);
        $this->add_control(
			'title_2_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__title h3' => 'color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();
        $this->start_controls_section(
            'cta_2_bgheading',
            [
                'label' => __('Background Heading', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'bg_heading_2__typography',
                'label'=>__('Heading Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .updatee__text h2',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],

		);
        $this->add_control(
			'bg_heading_2_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .updatee__text h2' => 'color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();
        $this->start_controls_section(
            'cta_2_content',
            [
                'label' => __('Descriprion', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'cta_2_content__typography',
                'label'=>__('Description Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__content p',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],

		);
        $this->add_control(
			'cta_2_content_color',
			[
				'label' => esc_html__( 'Description Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .cta__content p' => 'color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'button_2_section',
            [
                'label' => __('Button', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],
        );
        $this->add_control(
			'button_2_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .subscribe__btn' => 'background-color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                  ]
			],
		);
        $this->add_control(
			'button_2_text_color',
			[
				'label' => esc_html__( 'Text Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .subscribe__btn' => 'color: {{VALUE}}',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
			],
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'Button_typography',
				'selector' => '{{WRAPPER}} .subscribe__btn',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
            ],
		);
        $this->add_control(
			'button_2__border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'nobo-core' ),
				'type' =>  Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'selectors' => [
					'{{WRAPPER}} .subscribe__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-2'
                ]
			],
		);
        $this->end_controls_section();
        // cta__section_3 style control
        $this->start_controls_section(
            'content_section_3',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ]
            ]
        );
        $this->add_control(
			'section_title_3',
			[
				'label' => esc_html__( 'Section Title', 'nobo-core' ),
				'type' => Controls_Manager::TEXTAREA,
				'default' => 'Get Latest Updates & Big Deals',
				'placeholder' => esc_html__( 'Type your title here', 'nobo-core' ),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
            ]
            ],
            
		);
        $this->add_control(
			'section_description_3',
			[
				'label' => esc_html__( 'Description', 'nobo-core' ),
				'type' => Controls_Manager::WYSIWYG,
				'default' => 'Sign up to your newsletters for all the latest update and our barnoi exclusive promotion.',
				'placeholder' => esc_html__( 'Type your description here', 'nobo-core' ),
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
            ]
            ],
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'bg_section_3',
            [
                'label' => __('Background Image', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ]
            ],
        );
        $this->add_control(
            'section_background_image_3',
            [
                'label' => esc_html__( 'Background Image', 'nobo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
                'condition' => [
                    'subscribtion_layout_selection' => 'layout-3',
                ],
            ]
        );
        $this->add_control(
            'section_background_color_3',
            [
                'label' => esc_html__( 'Background Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff', 
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'subscribtion_layout_selection' => 'layout-3',
                ],
            ]
        );
        $this->add_control(
            'section_background_image_radius_3',
            [
                'label' => esc_html__( 'Image Border Radius', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],

                'default' => [
                    'unit' => 'px',
                    'size' => 12,
                ],
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'subscribtion_layout_selection' => 'layout-3',
                ],
            ]
        );
        $this->add_control(
            'section_background_image_margin_3',
            [
                'label' => esc_html__( 'Image Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
                'default' => [
                    'top' => '06',
                    'right' => '06',
                    'bottom' => '06',
                    'left' => '06',
                    'unit' => '%',
                ],
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'subscribtion_layout_selection' => 'layout-3',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'title_section_3',
            [
                'label' => __('Typography', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ]
            ],
        );

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'Title_Typography',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__section_medical h3',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ]
            ],

		);

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'Description_Typography',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .cta__section_medical p',
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ]
            ],
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button Style', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'subscribtion_layout_selection' => 'layout-3'
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __( 'Button Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .cta__section_medical form button',
            ]
        );
        $this->start_controls_tabs( 'button_style_tabs' );
        $this->start_controls_tab(
            'button_normal_tab',
            [
                'label' => __( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_text_color_3',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical form button' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'button_background_color_3',        
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical form button' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->start_controls_tab(
            'button_hover_tab',
            [
                'label' => __( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_hover_text_color_3',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical form button:hover' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'button_hover_background_color_3',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cta__section_medical form button:hover::after' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();
    }
    private function get_mc4wp_forms() {
        $args = [
            'post_type' => 'mc4wp-form',
            'posts_per_page' => -1,
        ];
        return get_posts($args);
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $form_id = $settings['mc4wp_form_id'];
        $background_image = !empty($settings['background_image']['url']) ? $settings['background_image']['url'] : get_template_directory_uri() . '/assets/img/footer/cta-banner.png';
        $background_image_3 = !empty($settings['section_background_image_3']['url']) ? $settings['section_background_image_3']['url'] : get_template_directory_uri() ;
        ?>
        <?php if($settings['subscribtion_layout_selection'] === 'layout-1'):?>
            <section
                style="background-image: url(<?php echo esc_url($background_image); ?>); background-repeat: no-repeat; background-position: center; background-size: cover;"
                class="cta__section subcription__mailchimp-form cta__wrapper-1 pt-100 pb-100">
                <div class="cta__overlay" style="background-color: <?php echo esc_attr($overlay_color); ?>;"></div>
                <div class="container-fluid">
                    <div class="row justify-content-center">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                        <h3><?php echo esc_attr( $settings['section_title'] ); ?></h3>
                        <p><?php echo esc_attr( $settings['section_description'] ); ?></p>
                        <div class="cta__subscribe subscribe__form-wrapper">
                        <?php 
                        if ($form_id) {
                            echo do_shortcode('[mc4wp_form id="' . esc_attr($form_id) . '"]');
                        }
                        ?>
                        </div>
                    </div>
                    </div>
                </div>
            </section>
        <?php elseif($settings['subscribtion_layout_selection'] === 'layout-2'):?>
            <section class="cta_wapper_2">
                <div class="cta__v2" style="background-image: url(<?php echo esc_url($settings['cta_2_image_bg']['url']); ?>);">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-xl-6 ">
                                <div class="cta-subs">
                                    <div class="cta__content">
                                        <div class="cta__title">
                                            <h3><?php echo esc_html($settings['cta_2_title']); ?></h3>
                                        </div>
                                        <p><?php echo esc_html($settings['cta_2_description']); ?></p>
                                        <div class="cta__subscribe">
                                            <?php 
                                            if ($form_id) {
                                                echo do_shortcode('[mc4wp_form id="' . esc_attr($form_id) . '"]');
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 text-center">
                                <div class="cta__img">
                                    <img src="<?php echo esc_url($settings['cta_2_image']['url']); ?>" alt="Image">
                                    <div class="updatee__text">
                                        <h2><?php echo esc_html($settings['cta_2_bgtitle']); ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php elseif($settings['subscribtion_layout_selection'] === 'layout-3'):?>
            <section
                style="background-image: url(<?php echo esc_url($background_image_3); ?>); background-repeat: no-repeat; background-position: center; background-size: cover;"
                class="cta__section_medical pt-100 pb-100">
                <div class="container">
                    <div class="row justify-content-center">
                    <div class="col-xl-8 text-center">
                        <h3><?php echo esc_attr( $settings['section_title_3'] ); ?></h3>
                        <p><?php echo esc_attr( $settings['section_description_3'] ); ?></p>
                        <div class="newsletter-form">
                        <?php 
                        if ($form_id) {
                            echo do_shortcode('[mc4wp_form id="' . esc_attr($form_id) . '"]');
                        }
                        ?>
                        </div>
                    </div>
                    </div>
                </div>
            </section>
        <?php else:  ?>
                <div class="cta__subscribe">
                    <?php 
                    if ($form_id) {
                        echo do_shortcode('[mc4wp_form id="' . esc_attr($form_id) . '"]');
                    }
                    ?>
                </div>
        <?php endif?>
        <?php
    }
}
$widgets_manager->register( new Benariz_Subscribe_Form_Custom_Widget());