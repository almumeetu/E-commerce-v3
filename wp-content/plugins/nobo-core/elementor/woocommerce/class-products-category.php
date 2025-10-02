<?php

class Benariz_Elementor_Widget_Product_Category extends Benariz_Elementor_Widget_Base {
    
    public function get_name(){
        return 'nt-custom-product-category';
    }
    public function get_title(){
        return esc_html__( 'NT Product Category', 'nobo-core' );
    }
    public function get_icon(){
        return 'eicon-product-related';
    }
    public function get_categories(){
        return array( 'nt-elements', 'woocommerce-elements' );
    }
    protected function register_controls(){
        $this->start_controls_section(
            'section_general'
            ,array(
                'label' 	=> esc_html__( 'General', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_CONTENT
            )
        );
        $this->add_control(
			'layout_selection',
			[
				'label' => esc_html__( 'Select Layout', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Layout One', 'nobo-core' ),
					'layout-2' => esc_html__( 'Layout Two', 'nobo-core' ),
					'layout-3' => esc_html__( 'Layout Three', 'nobo-core' ),
					'layout-4' => esc_html__( 'Layout Four', 'nobo-core' ),
					'layout-5' => esc_html__( 'Layout Five', 'nobo-core' ),
				],
			]
		);
        // Layout-4 control
        $this->add_control(
            'slides_per_view',
            [
                'label'   => __('Slides Per View', 'nobo-core'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 10,
                'step'    => 1,
                'default' => 6,
                'condition'    => [
                    'layout_selection' => ['layout-4', 'layout-5']
                ]
            ]
        );
        // Autoplay Enable Control(Layout-4)
        $this->add_control(
            'autoplay_enable',
            [
                'label'   => __('Enable Autoplay', 'nobo-core'),
                'type'    => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'nobo-core'),
                'label_off' => __('No', 'nobo-core'),
                'default' => 'yes',
                'condition' => [
                    'layout_selection' => ['layout-4', 'layout-5'],
                ],
            ]
        );

        // Autoplay Delay Control(Layout-4)
        $this->add_control(
            'autoplay_delay',
            [
                'label'   => __('Autoplay Delay (ms)', 'nobo-core'),
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'min'     => 1000,
                'max'     => 10000,
                'step'    => 100,
                'default' => 3000,
                'condition' => [
                    'layout_selection' => ['layout-4', 'layout-5'],
                    'autoplay_enable' => 'yes',
                ],
            ]
        );

        // Navigation ON/OFF(Layout-4)
        $this->add_control(
            'show_navigation',
            [
                'label'        => esc_html__('Navigation Button', 'nobo-core'),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'nobo-core'),
                'label_off'    => esc_html__('Hide', 'nobo-core'),
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition' => [
                    'layout_selection' => ['layout-4', 'layout-5'],
                ],
            ]
        );

        $this->add_responsive_control(
            'columns'
            ,array(
                'label'     	=> esc_html__( 'Columns', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::NUMBER
				,'default'  	=> 3
				,'min'      	=> 1
                ,'laptop_default' => 4
                ,'tablet_default' => 3
                ,'mobile_default' => 1
                ,'devices' => [ 'desktop', 'laptop', 'tablet', 'mobile' ]
                ,'condition' => [
                    'layout_selection!' => ['layout-4', 'layout-5'],
                ]
            )
        );
        $this->add_control(
            'limit'
            ,array(
                'label'     	=> esc_html__( 'Limit', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::NUMBER
				,'default'  	=> 3
				,'min'      	=> 1
            )
        );
        $this->add_control(
			'ts_hr_3'
			,array(
                'type' 		=> \Elementor\Controls_Manager::DIVIDER
            )
		);
        $this->add_control(
            'show_title'
            ,array(
                'label' 		=> esc_html__( 'Show Category Title', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '1'
				,'return_value' => '1'
				,'label_on'		=> 	esc_html__( 'Show', 'nobo-core' )
				,'label_off'	=> 	esc_html__( 'Hide', 'nobo-core' )			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );
        $this->add_control(
            'show_product_count'
            ,array(
                'label' 		=> esc_html__( 'Show Product Count', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '1'
				,'return_value' => '1'
				,'label_on'		=> 	esc_html__( 'Show', 'nobo-core' )
				,'label_off'	=> 	esc_html__( 'Hide', 'nobo-core' )			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );
        $this->add_control(
            'hide_empty'
            ,array(
                'label' 		=> esc_html__( 'Hide empty product categories', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '1'
				,'return_value' => '1'
				,'label_on'		=> esc_html__( 'Yes', 'nobo-core' )
				,'label_off'	=> esc_html__( 'No', 'nobo-core' )			
                ,'description' 	=> ''
            )
        );
        $this->add_control(
            'first_level'
            ,array(
                'label' 		=> esc_html__( 'Only display the first level', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '0'
				,'return_value' => '1'			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );
        $this->add_control(
            'parent'
            ,array(
                'label' 		=> esc_html__( 'Parent', 'nobo-core' )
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
        $this->add_control(
            'ids'
            ,array(
                'label' 		=> esc_html__( 'Specific categories', 'nobo-core' )
                ,'type' 		=> 'ts_autocomplete'
                ,'default' 		=> array()
				,'options'		=> array()
				,'autocomplete'	=> array(
					'type'		=> 'taxonomy'
					,'name'		=> 'product_cat'
				)
				,'multiple' 	=> true
				,'label_block' 	=> true
            )
        );
		$this->add_control(
			'hr_4'
			,array(
                'type' 		=> \Elementor\Controls_Manager::DIVIDER
            )
		);
        $this->add_control(
            'view_shop_button_text'
            ,array(
                'label'         => esc_html__( 'Shop Now Button Text', 'nobo-core' )
                ,'type'         => \Elementor\Controls_Manager::TEXT
                ,'default'      => esc_html__('Shop Now','nobo-core')
                ,'placeholder'  => esc_html__( "Shop Now", 'nobo-core' )
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );
        $this->add_responsive_control(
			'cat-row-gap'
			,array(
				'label' => esc_html__( 'Item Row Gap', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::SLIDER
				,'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'custom' )
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
				,'selectors' => array(
					'{{WRAPPER}} .categories__wrapper .categories2' => 'margin-bottom: {{SIZE}}{{UNIT}};'
				)
			)
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'section_button'
            ,array(
                'label' 	=> esc_html__( 'Button Settings', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_CONTENT
            )
        );
        $this->add_control(
            'display_button',
            [
                'label' => __( 'Display Button', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'yes' => __( 'Yes', 'nobo-core' ),
                'no' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'See All Collection', 'nobo-core' ),
                'label_block' => true,
                'condition' => [
                    'display_button' => 'yes',
                ],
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
                'condition' => [
                    'display_button' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_layout_style'
            ,array(
                'label' 	=> esc_html__( 'Layout', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_STYLE
            )
        );
        $this->add_control(
            'box_shadow_disable'
            ,array(
                'label' 		=> esc_html__( 'Disable Box Shadow', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '1'
				,'return_value' => '1'
				,'label_on'		=> 	esc_html__( 'Hide', 'nobo-core' )
				,'label_off'	=> 	esc_html__( 'Show', 'nobo-core' )			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
            )
        );
        $this->add_control(
            'top_border_enable'
            ,array(
                'label' 		=> esc_html__( 'Enable Top Border', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '0'
				,'return_value' => '1'
				,'label_on'		=> 	esc_html__( 'Show', 'nobo-core' )
				,'label_off'	=> 	esc_html__( 'Hide', 'nobo-core' )			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
            )
        );
        $this->add_control(
            'round_shape_img'
            ,array(
                'label' 		=> esc_html__( 'Enable Round Image', 'nobo-core' )
                ,'type' 		=> \Elementor\Controls_Manager::SWITCHER
                ,'default' 		=> '0'
				,'return_value' => '1'
				,'label_on'		=> 	esc_html__( 'Show', 'nobo-core' )
				,'label_off'	=> 	esc_html__( 'Hide', 'nobo-core' )			
                ,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
            )
        );
        $this->add_control(
            'default_image',
            [
                'label' => __('Default Image', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri().'/assets/img/shop-categories/womens-cat.png', // Set the URL to your default image
                ],
            ]
        );
        $this->add_responsive_control(
			'cat-title-size'
			,array(
				'label' => esc_html__( 'Category Title Size', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::SLIDER
				,'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'custom' )
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
				,'selectors' => array(
					'{{WRAPPER}} .category .category__author h5' => 'font-size: {{SIZE}}{{UNIT}};'
				)
			)
		);

        $this->add_control(
			'cat-title_position'
			,array(
				'label' => esc_html__( 'Category Title Position', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::CHOOSE
				,'default' => 'left'
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-h-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-h-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-h-align-right'
					)
                    ),
                'selectors' => array(
					'{{WRAPPER}} .category .category__author h5' => 'text-align: {{options}};'
				)
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
			)
		);
        $this->add_control(
            'text_color'
            ,array(
                'label'     	=> esc_html__( 'Title Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .category .category__author h5' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_layout_2',
                'label' => 'Category Typography',
				'selector' => '{{WRAPPER}} .categories__wrapper .categories2 .categories2__content h6',
                'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
			]
		);
        $this->add_control(
            'category_color_layout_2'
            ,array(
                'label'     	=> esc_html__( 'Category Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .categories__wrapper .categories2 .categories2__content h6' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
            )
        );
        $this->add_control(
			'layout-2-category-position'
			,array(
				'label' => esc_html__( 'Category Position', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::CHOOSE
				,'default' => 'left'
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-h-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-h-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-h-align-right'
					)
                    ),
                'selectors' => array(
					'{{WRAPPER}} .categories__wrapper .categories2 .categories2__content h6' => 'text-align: {{options}};'
				)
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
			)
		);
        $this->add_control(
			'hr_5'
			,array(
                'type' 		=> \Elementor\Controls_Manager::DIVIDER
            )
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_layout_2',
                'label' => 'Text Typography',
				'selector' => '{{WRAPPER}} .categories__wrapper .categories2 .categories2__content span',
                'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
			]
		);
        $this->add_control(
            'text_color_layout_2'
            ,array(
                'label'     	=> esc_html__( 'Text Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .categories__wrapper .categories2 .categories2__content span' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
            )
        );
        $this->add_control(
			'layout-2-text-position'
			,array(
				'label' => esc_html__( 'Text Position', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::CHOOSE
				,'default' => 'left'
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-h-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-h-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-h-align-right'
					)
                    ),
                'selectors' => array(
					'{{WRAPPER}} .categories__wrapper .categories2 .categories2__content span' => 'text-align: {{options}};'
				)
                ,'condition'    => [
                    'layout_selection' => 'layout-2'
                ]
			)
		);
        $this->add_responsive_control(
			'cat-count-text-size'
			,array(
				'label' => esc_html__( 'Text Size', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::SLIDER
				,'size_units' => array( 'px', '%', 'em', 'rem', 'vw', 'custom' )
				,'range' => array(
					'px' => array(
						'min' => 0
						,'max' => 100
					)
				)
				,'selectors' => array(
					'{{WRAPPER}} .category .category__author span' => 'font-size: {{SIZE}}{{UNIT}};'
				)
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
			)
		);
        $this->add_control(
			'cat-text-position'
			,array(
				'label' => esc_html__( 'Text Position', 'nobo-core' )
				,'type' => \Elementor\Controls_Manager::CHOOSE
				,'default' => 'left'
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-h-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-h-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-h-align-right'
					)
                    ),
                'selectors' => array(
					'{{WRAPPER}} .category .category__author' => 'text-align: {{options}};'
				)
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
			)
		);
        $this->add_control(
            'cat-text-color'
            ,array(
                'label'     	=> esc_html__( 'Text Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .category .category__author span' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                ,'condition'    => [
                    'layout_selection' => 'layout-1'
                ]
            )
        );

        $this->add_control(
			'hr_6'
			,array(
                'type' 		=> \Elementor\Controls_Manager::DIVIDER
            )
		);

        $this->end_controls_section();
        $this->start_controls_section(
            'section_content_style_v3'
            ,array(
                'label' 	=> esc_html__( 'Content', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_STYLE
                ,'condition'    => [
                    'layout_selection' => 'layout-3'
                ]
            )
        );
        $this->add_control(
            'text_color_layout_3'
            ,array(
                'label'     	=> esc_html__( 'Category Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .cat__v3-wrapper .cat__3 .cat__3-name h6' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                
            )
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_layout_3',
                'label' => 'Category Typography',
				'selector' => '{{WRAPPER}} .cat__v3-wrapper .cat__3 .cat__3-name h6',
			]
		);
        $this->add_control(
            'description_color_layout_3'
            ,array(
                'label'     	=> esc_html__( 'Description Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .cat__v3-wrapper .cat__3 .cat__3-name span' => 'color: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                
            )
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography_layout_3',
                'label' => 'Description Typography',
				'selector' => '{{WRAPPER}} .cat__v3-wrapper .cat__3 .cat__3-name span',
			]
		);
        $this->add_control(
            'bg_color_layout_3'
            ,array(
                'label'     	=> esc_html__( 'Background Color', 'nobo-core' )
                ,'type'     	=> \Elementor\Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .cat__v3-wrapper .cat__3' => 'background: {{VALUE}} !important;'
				)
				,'description' 	=> ''
                
            )
        );
        $this->end_controls_section();

        // Layout 4 Style
        
        $this->start_controls_section(
            'section_content_style_v4'
            ,array(
                'label' 	=> esc_html__( 'Content', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_STYLE
                ,'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            )
        );

        $this->add_control(
            'heading_text_style',
            [
                'label' => esc_html__('Heading Text', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );

        $this->add_control(
            'heading_v4_color',
            [
                'label' => esc_html__('Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__4-heading h6 a' => 'color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'heading_v4_typography',
                'selector' => '{{WRAPPER}} .cat__4-heading h6 a',
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );

        // Number of Products Style Control
        $this->add_control(
            'product_count_v4',
            [
                'label' => esc_html__('Product Count Text', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );

        $this->add_control(
            'product_count_v4_color',
            [
                'label' => esc_html__('Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__4-info span' => 'color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );
        
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'product_count_typography',
                'selector' => '{{WRAPPER}} .cat__4-info span',
                'condition'    => [
                    'layout_selection' => 'layout-4'
                ]
            ]
        );

        $this->end_controls_section();

        // Swiper Button Style Control
        $this->start_controls_section(
            'button_style_v4'
            ,array(
                'label' 	=> esc_html__( 'Button', 'nobo-core' )
                ,'tab'   	=> \Elementor\Controls_Manager::TAB_STYLE
                ,'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            )
        );

        $this->add_control(
            'button_v4_color',
            [
                'label' => esc_html__('Button Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next::after, {{WRAPPER}} .cat__v4-section .swiper-button-prev::after' => 'color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'button_v4_hover_color',
            [
                'label' => esc_html__('Hover Button Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'transition: color 0.3s ease-in-out;',
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next::after, {{WRAPPER}} .cat__v4-section .swiper-button-prev::after' => 'transition: color 0.3s ease-in-out;',

                    '{{WRAPPER}} .cat__v4-section .swiper-button-next:hover, {{WRAPPER}} .cat__v4-section .swiper-button-prev:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next:hover::after, {{WRAPPER}} .cat__v4-section .swiper-button-prev:hover::after' => 'color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'button_v4_bg_color',
            [
                'label' => esc_html__('Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'background-color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_control(
            'button_v4_bg_hover_color',
            [
                'label' => esc_html__('Hover Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'transition: background-color 0.3s ease-in-out;',
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next:hover, {{WRAPPER}} .cat__v4-section .swiper-button-prev:hover' => 'background-color: {{VALUE}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_responsive_control(
            'button_v4_width',
            [
                'label' => esc_html__('Width', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_responsive_control(
            'button_v4_height',
            [
                'label' => esc_html__('Height', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_v4_border',
                'selector' => '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev',
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_responsive_control(
            'button_v4_border_radius',
            [
                'label' => esc_html__('Border Radius', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'button_v4_box_shadow',
                'selector' => '{{WRAPPER}} .cat__v4-section .swiper-button-next, {{WRAPPER}} .cat__v4-section .swiper-button-prev',
                'condition'    => [
                    'layout_selection' => 'layout-4',
                    'show_navigation' => 'yes'
                ]
            ]
        );

        $this->end_controls_section();

    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        $disable_box_shadow = isset($settings['box_shadow_disable']) ? $settings['box_shadow_disable'] : '';
        $enable_top_border = isset($settings['top_border_enable']) ? $settings['top_border_enable'] : '';
        $enable_round_img = isset($settings['round_shape_img']) ? $settings['round_shape_img'] : '';

        $desktop_columns = isset( $settings['columns'] ) ? $settings['columns'] : 3;
        $laptop_columns = isset( $settings['columns_laptop'] ) ? $settings['columns_laptop'] : 4;
        $tablet_columns  = isset( $settings['columns_tablet'] ) ? $settings['columns_tablet'] : 3;
        $mobile_columns  = isset( $settings['columns_mobile'] ) ? $settings['columns_mobile'] : 1;

        $default = array(
            'title'                         => '',
            'title_alignment'               => '',
            'image_type'                    => 'default',
            'img_position'                  => 'left',
            'stretch_content'               => 0,
            'parents'                       => '',
            'per_page'                      => 4,
            'columns'                       => 6,
            'first_level'                   => 0,
            'parent'                        => '',
            'child_of'                      => 0,
            'ids'                           => '',
            'hide_empty'                    => 1,
            'show_title'                    => 1,
            'show_product_count'            => 1,
            'view_shop_button_text'         => 'Shop Now',
        );
        
        $settings = wp_parse_args($settings, $default);
        extract($settings); 
        $default_image_url = $settings['default_image']['url'];
        if (!class_exists('WooCommerce')) {
            return;
        }
        
        if (is_admin() && !wp_doing_ajax()) { 
            add_action('woocommerce_before_subcategory_title', 'woocommerce_subcategory_thumbnail', 10);
        }
        
        // if ($image_type == 'icon') {
        //     remove_action('woocommerce_before_subcategory_title', 'woocommerce_subcategory_thumbnail', 10);
        //     add_action('woocommerce_before_subcategory_title', array($this, 'category_icon'), 10);
        // }
        
        if ($first_level) {
            $parent = $child_of = 0;
        }
    
        $parent = is_array($parent) ? implode('', $parent) : $parent;
        $child_of = is_array($child_of) ? implode('', $child_of) : $child_of;
    
        $args = array(
            'taxonomy'    => 'product_cat',
            'orderby'     => 'name',
            'order'       => 'ASC',
            'hide_empty'  => $hide_empty,
            'pad_counts'  => true,
            'parent'      => $parent,
            'child_of'    => $child_of,
            'number'      => $limit
        );
        
        if ($ids) {
            $args['include'] = $ids;
            $args['orderby'] = 'include';
        }
        
        $product_categories = get_terms($args);
        
        $old_woocommerce_loop_columns = wc_get_loop_prop('columns');
        wc_set_loop_prop('columns', $columns);
        wc_set_loop_prop('is_shortcode', true);
        
        if (count($product_categories) > 0) :
            $classes = array();
            $classes[] = 'ts-product-category-wrapper ts-product ts-shortcode woocommerce';
            $classes[] = 'style-' . $image_type;
            $classes[] = 'columns-' . $columns;
            $classes[] = 'ts-image-position-' . $img_position;
            
            if ($stretch_content) {
                $classes[] = 'stretch-content';
            }
            
        
            $data_attr = array();
            ?>
        <?php if($settings['layout_selection'] === 'layout-1'){ ?>
            <div class="shop__categories">
                <div class="container-fluid">  
                    <div class="best__product-category">
                    <div class="row product-category">
                    <?php foreach ($product_categories as $category): static  $i=1;?>
                        <div class="col-xxl-<?php echo absint(floor(12 / $columns)); ?> col-xl-<?php echo absint(floor(12 / $columns)); ?>  col-lg-<?php echo absint(floor(12 / $columns)); ?>  col-md-<?php echo absint(floor(12 / $tablet_columns)); ?> col-sm-<?php echo absint(floor(12 / $mobile_columns)); ?>">
                            <div style="background: url('<?php echo esc_html( get_template_directory_uri()); ?>/assets/img/shop-categories/bg-cat.png') no-repeat left bottom;" class="category category-<?php if($i>3){echo esc_html($i%3+1);} else{echo esc_html($i);} ?> d-flex align-items-center justify-content-between">
                                <div class="pl-30 category__author p-relative">
                                    <?php if ($show_title): ?>
                                        <h5><?php echo esc_html($category->name); ?></h5>
                                    <?php endif; ?>
                                    <span>Smart and Casual</span>
                                    <?php if ($view_shop_button_text): ?>
                                        <a href="<?php echo esc_url(get_term_link($category)); ?>" class="shop__btn"><?php echo esc_html($view_shop_button_text); ?></a>
                                    <?php endif; ?>
                                    
                                    <div class="count__products p-absolute">
                                    <?php if ($show_product_count): ?>
                                        <a href="<?php echo esc_url(get_term_link($category)); ?>"><img src="<?php echo esc_html(get_template_directory_uri()); ?>/assets/img/shop-categories/Vector.png" alt="icon"> <?php echo esc_html($category->count); ?> Products</a>
                                        <?php endif; ?>
                                    </div>
                                    
                                </div>
                                <div class="category__img">
                                <?php 
                                //    do_action('woocommerce_before_subcategory_title', $category);
                                
                                    $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                                    $image_src = wp_get_attachment_image_src( $thumbnail_id, 'custom-category-thumb' );
                                    if ($image_src) {
                                        $image_url = $image_src[0];
                                    } else {
                                        // Handle the case where the image is not found
                                        $image_url = $default_image_url;// Provide a fallback image URL
                                    }
                                    
                                ?>
                                <img src="<?php echo esc_url( $image_url);?>" alt="">
                                </div>
                            </div>
                        </div>
                        <?php $i++; endforeach; ?>  
                    </div>
                    </div>
                </div>
            </div>
        <?php } else if($settings['layout_selection'] === 'layout-2'){ ?>
            <div class="categories__wrapper">
                <div class="row">
                    <?php foreach ($product_categories as $category):?>
                        <div class="col-xxl-<?php echo esc_attr(floor(12 / $columns)); ?> col-xl-<?php echo esc_attr(floor(12 / $laptop_columns)); ?> col-lg-3 col-md-<?php echo esc_attr(floor(12 / $tablet_columns)); ?> col-sm-<?php echo esc_attr(floor(12 / $mobile_columns)); ?>">
                            <div class="categories2">
                                <div class="categories2__img <?php echo ($enable_round_img) ?  'round__shape-image' : ''; ?>">
                                    <?php 
                                    
                                        $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                                        $image_src = wp_get_attachment_image_src( $thumbnail_id, 'custom-category-thumb' );
                                        if ($image_src) {
                                            $image_url = $image_src[0];
                                        } else {
                                            $image_url = $default_image_url;
                                        }
                                        
                                    ?>
                                    <a href="<?php echo esc_url(get_term_link($category)); ?>"><img src="<?php echo esc_url( $image_url);?>" alt="categories img"></a>
                                </div>
                                <div class="categories2__content <?php echo ($disable_box_shadow) ?  'disable__box-shadow' : ''; ?> <?php echo ($enable_top_border) ?  'enable__top-border' : ''; ?>">
                                    <h6><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></h6>
                                    <span><?php echo esc_html($category->count); ?>  Products</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?> 
                </div>
            </div>
        <?php } else if($settings['layout_selection'] === 'layout-3'){  ?>
            <section class="category-v3">
                <div class="container-fluid">
                    <div class="cat__v3-wrapper">
                        <div class="row">
                            <?php foreach ($product_categories as $category):?>
                            <div class="col-xxl-<?php echo esc_attr(floor(12 / $columns)); ?> col-xl-<?php echo esc_attr(floor(12 / $laptop_columns)); ?> col-lg-<?php echo esc_attr(floor(12 / $laptop_columns)); ?> col-md-<?php echo esc_attr(floor(12 / $tablet_columns)); ?> col-sm-<?php echo esc_attr(floor(12 / $mobile_columns)); ?> col-12 mb-60">
                                    <div class="cat__3 d-flex align-items-center">
                                        <div class="cat__3-img">
                                            <?php 
                                    
                                                $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                                                $image_src = wp_get_attachment_image_src( $thumbnail_id, 'custom-category-thumb' );
                                                if ($image_src) {
                                                    $image_url = $image_src[0];
                                                } else {
                                                    $image_url = $default_image_url;
                                                }

                                                // Get the full category description
                                                $description = $category->description;
                                                $words = explode(' ', $description);
                                                $first_three_words = array_slice($words, 0, 3);
                                            ?>
                                            <a href="<?php echo esc_url(get_term_link($category)); ?>"><img src="<?php echo esc_url( $image_url);?>" alt="category image"></a>
                                        </div>
                                        <div class="cat__3-name">
                                            <h6><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></h6>
                                            <?php if(!empty( $category->description )) : ?>
                                            <span><?php echo esc_html(implode(' ', $first_three_words)); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                            </div>
                            <?php endforeach; ?> 
                        </div>
                    </div>
                </div>
            </section>
        <?php } else if($settings['layout_selection'] === 'layout-4'){  ?>
            <div class="cat__v4-section">
                <div class="container-fluid">
                    <div class="category-v4 swiper"
                        data-slides_per_view="<?php echo esc_attr($settings['slides_per_view']); ?>" 
                        data-auto_play="<?php echo esc_attr($settings['autoplay_delay']); ?>"
                        data-enable_autoplay="<?php echo esc_attr($settings['autoplay_enable']); ?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($product_categories as $category):?>
                                <div class="category__4-wrapper swiper-slide">
                                    <div class="cat__4-img">
                                        <?php 
                                            $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                                            $image_src = wp_get_attachment_image_src( $thumbnail_id, 'custom-category-thumb' );
                                            if ($image_src) {
                                                $image_url = $image_src[0];
                                            } else {
                                                $image_url = $default_image_url;
                                            }
                                        ?>
                                        <a href="<?php echo esc_url(get_term_link($category)); ?>"><img src="<?php echo esc_url( $image_url);?>" alt="category image"></a>
                                        <div class="cat__4-info">
                                            <div class="cat__4-heading">
                                                <h6><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></h6>
                                            </div>
                                            <span><?php echo esc_html($category->count); ?>  Products</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>


                    </div>
                </div>
                <!-- Swiper Navigation-->
                <?php if ( 'yes' === $settings['show_navigation'] ) : ?>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                <?php endif; ?>
            </div>
            
        <?php } else if($settings['layout_selection'] === 'layout-5'){  ?>
            <div class="category_v5">
                <div class="container-fluid">
                    <div class="category-carrousel category-v4 swiper" data-slides_per_view="<?php echo esc_attr($settings['slides_per_view']); ?>" 
                        data-auto_play="<?php echo esc_attr($settings['autoplay_delay']); ?>"
                        data-enable_autoplay="<?php echo esc_attr($settings['autoplay_enable']); ?>">
                        <div class="swiper-wrapper category-container">
                            <?php foreach ($product_categories as $category):?>
                                <div class="category__5-wrapper swiper-slide">
                                    <div class="cat__5-img">
                                        <?php 
                                            // Get the icon attachment ID from term meta
                                            $category_icon = get_term_meta( $category->term_id, 'icon_id', true );
                                            $category_icon_url = wp_get_attachment_image_src( $category_icon, 'custom-category-thumb' );

                                            if ($category_icon_url) {
                                                $icon_url = $category_icon_url[0];
                                            } else {
                                                $icon_url = $default_image_url; // Default icon URL
                                            }
                                        ?>
                                        <a href="<?php echo esc_url(get_term_link($category)); ?>"><img src="<?php echo esc_url( $icon_url);?>" alt="category image"></a>
                                        <div class="cat__5-info">
                                            <div class="cat__5-heading">
                                                <h6><a href="<?php echo esc_url(get_term_link($category)); ?>"><?php echo esc_html($category->name); ?></a></h6>
                                            </div>
                                            <span><?php echo esc_html($category->count); ?>  Products</span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Swiper Navigation-->
                        <?php if ( 'yes' === $settings['show_navigation'] ) : ?>
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        <?php endif; ?>
                    </div>
                    <?php if($settings['display_button']) : ?>
                    <div class="buttom__wrapper">
                        <a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="equipment__btn"><?php echo esc_html( $settings['button_text'] ); ?><i class="ri-arrow-drop-right-line"></i></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php }   
        endif;
        
        if ($image_type == 'icon') {
            add_action('woocommerce_before_subcategory_title', 'woocommerce_subcategory_thumbnail', 10);
            remove_action('woocommerce_before_subcategory_title', array($this, 'category_icon'), 10);
        }
        
        wc_set_loop_prop('columns', $old_woocommerce_loop_columns);
        wc_set_loop_prop('is_shortcode', false);
    }
        

}
$widgets_manager->register( new Benariz_Elementor_Widget_Product_Category() );
?>
 
