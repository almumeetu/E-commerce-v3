<?php
use Elementor\Repeater;
class Benariz_Pricing_Table extends Benariz_Elementor_Widget_Base{
    public function get_name() {
        return 'nt-custom-pricing';
    }

    public function get_title() {
        return __( 'NT Pricing Table', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-price-table';
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }
    protected function _register_controls(){
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Heading', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'title',
			[
				'label' => esc_html__( 'Title', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Enter your title', 'nobo-core' ),
                'default' => esc_html('Basic Plan')
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Heading', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .plane__title h6' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label' => 'Typography',
				'selector' => '{{WRAPPER}} .plane__title h6',
			]
		);

        $this->end_controls_section();
        $this->start_controls_section(
            'pricing_section',
            [
                'label' => __('Pricing', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'symbol',
			[
				'label' => esc_html__( 'Symbol', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '$', 'nobo-core' ),
			]
		);
        $this->add_control(
			'price',
			[
				'label' => esc_html__( 'Price', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'default' => esc_html__( '39', 'nobo-core' ),
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'pricing_section_style',
            [
                'label' => __('Pricing', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'symbol_color',
			[
				'label' => esc_html__( 'Symbol Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .plane__title .prefer__color span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Price Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .plane__title .prefer__color h4' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'price_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .plane__title .prefer__color' => 'background-color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'pricing_typography',
                'label' => 'Typography',
				'selector' => '{{WRAPPER}} .plane__title .prefer__color h4',
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'features_section',
            [
                'label' => __( 'Features', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'icon',
            [
                'label' => __( 'Icon', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-check',
                    'library' => 'fa-solid',
                ],
            ]
        );
        $repeater->add_control(
            'list_item',
            [
                'label' => __( 'Item Text', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( 'Enter list item', 'nobo-core' ),
            ]
        );
        $repeater->add_control(
            'icon_color',
            [
                'label' => __( 'Icon Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#F04A00',
                'selectors' => [
                    '{{WRAPPER}} .icon-list-widget li i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .icon-list-widget li svg' => 'fill: {{VALUE}}',
                ],
            ]
        );
        $repeater->add_control(
            'text_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#414652',
                'selectors' => [
                    '{{WRAPPER}} .icon-list-widget li' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'icon_list',
            [
                'label' => __( 'Icon List', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                    [
                        'list_item' => __( 'Access to All Bundled Plugins', 'nobo-core' ),
                    ],
                ],
                'title_field' => '{{{ list_item }}}',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'features_section_style',
            [
                'label' => __( 'Features', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'features_typography',
                'label' => 'Typography',
				'selector' => '{{WRAPPER}} .plane__content ul li',
			]
		);
        $this->add_control(
			'icon-size',
			[
				'label' => esc_html__( 'Icon Size', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .icon-list-widget li svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
			'icon-spacing',
			[
				'label' => esc_html__( 'Icon Spacing', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .plane .icon-list-widget li' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
			'list_position',
			[
				'label' => esc_html__( 'List Position', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'nobo-core' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .plane .icon-list-widget li' => 'justify-content: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'divider-color',
			[
				'label' => esc_html__( 'Divider Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .plane .icon-list-widget li' => 'border-color: {{VALUE}}',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'footer_section',
            [
                'label' => __( 'Footer', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'button-text',
			[
				'label' => esc_html__( 'Button Text', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Buy Now', 'nobo-core' ),
			]
		);
        $this->add_control(
			'button_link',
			[
				'label' => esc_html__( 'Link', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::URL,
				'options' => [ 'url', 'is_external', 'nofollow' ],
				'default' => [
					'url' => 'www.example.com',
					'is_external' => true,
					'nofollow' => true,
				],
				'label_block' => true,
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'footer_section_style',
            [
                'label' => __( 'Footer', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'button-text-color',
			[
				'label' => esc_html__( 'Text Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing__btn .explore__btn' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'features_typography',
                'label' => 'Typography',
				'selector' => '{{WRAPPER}} .pricing__btn .explore__btn',
			]
		);
        $this->add_control(
			'button-bg-color',
			[
				'label' => esc_html__( 'Button Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing__btn .explore__btn' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'button_position',
			[
				'label' => esc_html__( 'Position', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'nobo-core' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => 'left',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .plane .pricing__btn' => 'text-align: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'ribbon_section',
            [
                'label' => __('Ribbon', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'show_ribbon',
			[
				'label' => esc_html__( 'Show Ribbon', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'nobo-core' ),
				'label_off' => esc_html__( 'Hide', 'nobo-core' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
        $this->add_control(
			'ribbon-text',
			[
				'label' => esc_html__( 'Text', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Popular', 'nobo-core' ),
                'condition' =>[
                    'show_ribbon' => 'yes',
                ]
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'ribbon_style_section',
            [
                'label' => __('Ribbon', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' =>[
                    'show_ribbon' => 'yes',
                ]
            ]
        );
        $this->add_control(
			'ribbon-text-color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .popular__overlay span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'features_typography',
                'label' => 'Typography',
				'selector' => '{{WRAPPER}} .popular__overlay span',
			]
		);
        $this->add_control(
			'ribbon-bg-color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .popular__overlay span' => 'background-color: {{VALUE}}',
				],
			]
		);
    }
    protected function render(){
		$settings = $this->get_settings_for_display();
		?>
		<div class="plane basic__plane">
			<div class="plane__title p-relative">
				<?php if (!empty($settings['show_ribbon'])) { ?>
					<div class="popular__overlay">
						<span><?php echo esc_html($settings['ribbon-text']); ?></span>
					</div>
				<?php } ?>
				<h6><?php echo esc_html($settings['title']); ?></h6>
				<div class="pricee d-flex p-absolute prefer__color">
					<div class="d-flex">
						<span><?php echo esc_html($settings['symbol']); ?></span>
						<h4><?php echo esc_html($settings['price']); ?></h4>
					</div>
				</div>
			</div>
			<div class="icon-list-widget plane__content">
				<ul>
					<?php
					foreach ($settings['icon_list'] as $item) :
						// Check if the keys exist before accessing them
						$icon = isset($item['icon']) ? $item['icon'] : null;
						$text = isset($item['list_item']) ? $item['list_item'] : '';
						$icon_color = isset($item['icon_color']) ? $item['icon_color'] : '';
						$text_color = isset($item['text_color']) ? $item['text_color'] : '';
						?>
						<li style="color: <?php echo esc_attr($text_color); ?>;">
							<?php 
							if ($icon) {
								\Elementor\Icons_Manager::render_icon($icon, [
									'aria-hidden' => 'true', 
									'style' => "color: $icon_color; fill: $icon_color;",
								]);
							}
							?>
							<?php echo esc_html($text); ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="pricing__btn">
				<a href="<?php echo esc_url($settings['button_link']['url']); ?>" class="explore__btn"><?php echo esc_html($settings['button-text']); ?></a>
			</div>
		</div>
		<?php
	}
	
}
$widgets_manager->register( new Benariz_Pricing_Table());