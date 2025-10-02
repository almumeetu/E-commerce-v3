<?php

class Benariz_Heading_Custom_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name(){
        return 'nt-custom-heading';
    }
    public function get_title(){
        return esc_html__( 'NT Dual Heading', 'nobo-core' );
    }
    public function get_icon(){
        return 'eicon-t-letter';
    }
    public function get_categories(){
        return ["nt-elements", "general"];
    }
    protected function _register_controls(){
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'sub-heading-area',
			[
				'label' => esc_html__( 'Sub Heading', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your sub heading here', 'nobo-core' ),
			]
		);
        $this->add_control(
			'main-heading-area',
			[
				'label' => esc_html__( 'Heading', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Type your heading here', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your heading here', 'nobo-core' ),
			]
		);
        $this->add_control(
            'show_bottom_heading',
            [
                'label' => __( 'Show Bottom Heading', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
        $this->add_control(
			'bottom-heading-area',
			[
				'label' => esc_html__( 'Bottom Heading', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::TEXTAREA,
				'rows' => 10,
				'default' => esc_html__( 'Type your bottom heading here', 'nobo-core' ),
				'placeholder' => esc_html__( 'Type your bottom heading here', 'nobo-core' ),
                'condition' => [
                    'show_bottom_heading' => 'yes',
                ],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'heading_alignment',
            [
                'label' => esc_html__( 'Heading Alignment', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_responsive_control(
			'heading_position',
			[
				'label' => esc_html__( 'Heading Alignment', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'start' => [
						'title' => esc_html__( 'Lest', 'nobo-core' ),
						'icon' => 'eicon-align-start-h',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-align-center-h',
					],
                    'end' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-align-end-h',
					],
				],
				'default' => 'center',
				'toggle' => true,
			]
		);
		$this->add_responsive_control(
			'heading_justify',
			[
				'label' => esc_html__( 'Justify Content', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'nobo-core' ),
						'icon' => 'eicon-align-start-h',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-align-center-h',
					],
                    'end' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-align-end-h',
					],
				],
				'default' => 'center',
				'toggle' => true,
			]
		);
        $this->add_responsive_control(
			'sub-heading-distance',
			[
				'label' => esc_html__( 'Sub Heading Gap', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 500,
						'step' => 1,
					],
					'%em' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .section__title span' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'heading-distance',
			[
				'label' => esc_html__( 'Heading Gap', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 500,
						'step' => 1,
					],
					'%em' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .main__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Heading Color', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'sub_heading_color',
			[
				'label' => esc_html__( 'Sub Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} span.sub__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .main__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'bottom_heading_color',
			[
				'label' => esc_html__( 'Bottom Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} p.sub__title' => 'color: {{VALUE}}',
				],
                'condition' => [
                    'show_bottom_heading' => 'yes',
                ],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'typography_section',
            [
                'label' => esc_html__( 'Heading Typography', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography',
                'label'=> esc_html__( 'Sub Heading', 'nobo-core' ),
				'selector' => '{{WRAPPER}} span.sub__title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label'=> esc_html__( 'Heading', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .main__title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'bottom_heading_typography',
                'label'=> esc_html__( 'Bottom Heading', 'nobo-core' ),
				'selector' => '{{WRAPPER}} p.sub__title',
                'condition' => [
                    'show_bottom_heading' => 'yes',
                ],
			]
		);
        $this->end_controls_section();
    }
    protected function render(){
        $settings = $this->get_settings_for_display();
        ?>
		<div class="container p-0">
        <div class="row justify-content-<?php echo esc_html( $settings['heading_justify'] ); ?>">
               <div class="col-xl-12 text-<?php echo esc_html($settings['heading_position']);?> pl-10">
                  <div class="section__title">
                     <span class="sub__title">
                        <?php echo esc_html( $settings['sub-heading-area'] ); ?>
                     </span>
                     <h2 class="main__title">
                     <?php echo esc_html( $settings['main-heading-area'] ); ?>
                     </h2>
                     <?php if ( 'yes' === $settings['show_bottom_heading'] ) { ?>
                     <p class="sub__title">
                     <?php echo esc_html( $settings['bottom-heading-area'] ); ?>
                     </p>
                     <?php } ?>
                  </div>
               </div>
			   </div>
        </div>
	<?php
		}
}
$widgets_manager->register( new Benariz_Heading_Custom_Widget());
