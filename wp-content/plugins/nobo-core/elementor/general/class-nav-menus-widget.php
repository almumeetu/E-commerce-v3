<?php

class Benariz_Navigation_Menu_Custom_Widget extends Benariz_Elementor_Widget_Base {
	
    public function get_name(){
        return 'nt-custom-nav-menu';
    }
    public function get_title(){
        return esc_html__( 'NT Nav Menu', 'nobo-core' );
    }
    public function get_icon(){
        return 'eicon-nav-menu';
    }
    public function get_categories(){
		return ["nt-elements", "general"];
    }
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'menu',
            [
                'label' => esc_html__( 'Select Menu', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_menus(),
                'default' => 'Main Menu',
            ]
        );
        $this->add_control(
			'menu_layout_type',
			[
				'label' => esc_html__( 'Menu Type', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'column' => [
						'title' => esc_html__( 'Vertical', 'nobo-core' ),
						'icon' => 'eicon-navigation-vertical',
					],
					'row' => [
						'title' => esc_html__( 'Horizontal', 'nobo-core' ),
						'icon' => 'eicon-navigation-horizontal',
					],
				],
				'default' => 'column',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul' => 'flex-direction: {{VALUE}};',
				],
			]
		);
        $this->add_responsive_control(
			'menu_align',
			[
				'label' => esc_html__( 'Vertical Menu Alignment', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'nobo-core' ),
						'icon' => 'eicon-h-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-h-align-center',
					],
                    'right' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'default' => 'column',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul' => 'text-align: {{VALUE}};',
				],
			]
		);
        $this->add_responsive_control(
			'menu_position',
			[
				'label' => esc_html__( 'Horizontal Menu Position', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => esc_html__( 'Lest', 'nobo-core' ),
						'icon' => 'eicon-align-start-h',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'nobo-core' ),
						'icon' => 'eicon-align-center-h',
					],
                    'flex-end' => [
						'title' => esc_html__( 'Right', 'nobo-core' ),
						'icon' => 'eicon-align-end-h',
					],
				],
				'default' => 'flex-start',
				'toggle' => true,
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul' => 'justify-content: {{VALUE}};',
				],
			]
		);
        

        $this->end_controls_section();

        $this->start_controls_section(
            'menu-style',
            [
                'label'=>esc_html__( 'Layout', 'nobo-core' ),
                'tab'=>\Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_responsive_control(
			'menu-distance',
			[
				'label' => esc_html__( 'Space Between', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'em' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'menu_typography',
                'label'=> esc_html__( 'Menu Typography', 'nobo-core' ),
				'selector' => '{{WRAPPER}} .nt-elementor-menu ul li a',
			]
		);
        $this->add_control(
			'menu_color',
			[
				'label' => esc_html__( 'Menu Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul li a' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'menu_hover_color',
			[
				'label' => esc_html__( 'Menu Hover Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
                'default'=>'#F04A00',
				'selectors' => [
					'{{WRAPPER}} .nt-elementor-menu ul li:hover a' => 'color: {{VALUE}} !important',
				],
			]
		);
        $this->end_controls_section();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $menu = $settings['menu'];

        if ( ! $menu ) {
            return;
        }

        wp_nav_menu([
            'menu' => $menu,
            'container' => 'div',
            'container_class' => 'nt-elementor-menu',
            'menu_class' => 'nt-elementor-menu',
        ]);
    }
    private function get_menus() {
        $menus = [];
        $all_menus = wp_get_nav_menus();
        foreach ( $all_menus as $menu ) {
            $menus[ $menu->term_id ] = $menu->name;
        }
        return $menus;
    }
}
$widgets_manager->register( new Benariz_Navigation_Menu_Custom_Widget() );