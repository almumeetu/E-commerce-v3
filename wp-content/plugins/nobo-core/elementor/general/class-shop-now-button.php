<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
class Benariz_Elementor_Custom_Widget_Shop_Now extends Benariz_Elementor_Widget_Base {
    
    public function get_name() {
        return 'benariz_shop_now_widget';
    }

    public function get_title() {
        return __('NT Button', 'nobo-core');
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['general','nt-elements'];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'button_style_selection',
			[
				'label' => esc_html__( 'Select style', 'nobo-core' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1'  => esc_html__( 'Style One', 'nobo-core' ),
					'style-2' => esc_html__( 'Style Two', 'nobo-core' ),
					'style-3' => esc_html__( 'Style Three', 'nobo-core' ),
                    'style-4' => esc_html__( 'Style Four', 'nobo-core' ),
				],
			]
		);
        $this->add_control(
            'button_text',
            [
                'label'   => __( 'Button Text', 'nobo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => __( 'Enter Your Text', 'nobo-core' ),
                'condition' => [
                    'button_style_selection' => ['style-1','style-3','style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'button_link',
            [
                'label'       => __( 'Button Link', 'nobo-core' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'default'     => [
                    'url' => '#',
                ],
                'dynamic'     => [
                    'active' => true,
                ],
                'condition' => [
                    'button_style_selection' => ['style-1','style-3','style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'benariz_button_position',
            [
                'label'   => esc_html__( 'Button Position', 'nobo-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .btn-wrapper, {{WRAPPER}} .btn__wrapper' => 'display:flex;justify-content: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-3', 'style-4'],
                ],
            ]
        );
        
        
        $this->add_control(
            'nt-button-allignment',
            [
                'label'   => esc_html__( 'Alignment', 'nobo-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                     '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn' => 'text-align: {{options}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1','style-3'],
                ],
            ]
        );
        
        $this->end_controls_section();
        
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Style', 'nobo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'button_color',
            [
                'label'     => __( 'Background Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn'  => 'background-color: {{VALUE}};',
                  
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        $this->add_control(
            'button_color_hover',
            [
                'label'     => __( 'Background hover Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop__btn:hover, {{WRAPPER}} .jewelry__btn::after'  => 'background-color: {{VALUE}};',
                  
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        $this->add_control(
            'text_color',
            [
                'label'     => __( 'Text Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'text_color_hover',
            [
                'label'     => __( 'Text Color (Hover)', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop__btn:hover, {{WRAPPER}} .jewelry__btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'border',
                'selector' =>  '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn',
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'label'    => __( 'Typography', 'nobo-core' ),
                'selector' =>  '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn',
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'border_2',
                'selector' =>  '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn',
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'border_color',
            [
                'label'     => __( 'Border Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                     '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'button_padding',
            [
                'label'      => __( 'Button Padding', 'nobo-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                     '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        
        $this->add_control(
            'button_border_radius',
            [
                'label'      => __( 'Border Radius', 'nobo-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                     '{{WRAPPER}} .shop__btn, {{WRAPPER}} .jewelry__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'button_style_selection' => ['style-1', 'style-4'],
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
                'condition'    => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        $this->add_control(
            'button_text_2',
            [
                'label'   => __( 'Button Text', 'nobo-core' ),
                'type'    => Controls_Manager::TEXT,
                'default' => __( 'Enter Your Text', 'nobo-core' ),
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        ); $this->add_control(
            'button_link_2',
            [
                'label'       => __( 'Button Link', 'nobo-core' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'default'     => [
                    'url' => '#',
                ],
                'dynamic'     => [
                    'active' => true,
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'benariz_button_position_2',
            [
                'label'   => esc_html__( 'Button Position', 'nobo-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'nobo-core' ),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .btn-primary-wrapper' => 'display:flex;justify-content: {{options}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'nt-button-allignment_2',
            [
                'label'   => esc_html__( 'Alignment', 'nobo-core' ),
                'type'    => Controls_Manager::CHOOSE,
                'default' => 'left',
                'options' => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'nobo-core' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .shop_primary__btn' => 'text-align: {{options}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Style', 'nobo-core' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_color_2',
            [
                'label'     => __( 'Background Button Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop_primary__btn' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'text_color_2',
            [
                'label'     => __( 'Text Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop_primary__btn' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'text_color_hover_2',
            [
                'label'     => __( 'Text Color (Hover)', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop_primary__btn:hover' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'border',
                'selector' => '{{WRAPPER}} .shop_primary__btn',
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography_2',
                'label'    => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .shop_primary__btn',
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'border_shop_primary',
                'selector' => '{{WRAPPER}} .shop_primary__btn',
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'border_color_2',
            [
                'label'     => __( 'Border Color', 'nobo-core' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .shop_primary__btn' => 'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'button_padding_2',
            [
                'label'      => __( 'Button Padding', 'nobo-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .shop_primary__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        
        $this->add_control(
            'button_border_radius_2',
            [
                'label'      => __( 'Border Radius', 'nobo-core' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors'  => [
                    '{{WRAPPER}} .shop_primary__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'button_style_selection' => 'style-2',
                ],
            ]
        );
        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if (isset($settings['button_style_selection']) && $settings['button_style_selection'] === 'style-2') {
            $button_text = isset($settings['button_text_2']) ? $settings['button_text_2'] : '';
        } else {
            $button_text = isset($settings['button_text']) ? $settings['button_text'] : '';
        }
        
        $button_link = isset($settings['button_link']['url']) ? $settings['button_link']['url'] : '#'; 
    
        ?>
        <?php if ( 'style-1' === $settings['button_style_selection'] ) : ?>
            <div class="btn-wrapper">
                <a href="<?php echo esc_url( $button_link ); ?>" class="shop__btn">
                    <?php echo esc_html( $button_text ); ?>
                </a>
            </div>
        <?php elseif ( 'style-2' === $settings['button_style_selection'] ) : ?>
            <div class="btn-primary-wrapper">
                <a href="<?php echo esc_url( $button_link ); ?>" class="shop_primary__btn">
                    <?php echo esc_html( $button_text ); ?>
                </a>
            </div>
        <?php elseif ( 'style-3' === $settings['button_style_selection'] ) : ?>
            <div class="btn-primary-wrapper btn-wrapper">
                <a href="<?php echo esc_url( $button_link ); ?>" class="equipment__btn">
                    <?php echo esc_html( $button_text ); ?> <i class="ri-arrow-drop-right-line"></i>
                </a>
            </div>
        <?php elseif ( 'style-4' === $settings['button_style_selection'] ) : ?>
            <div class="btn__wrapper">
                <a href="<?php echo esc_url( $button_link ); ?>" class="jewelry__btn">
                    <?php echo esc_html( $button_text ); ?> <i class="ri-arrow-right-up-line"></i>
                </a>
            </div>
        <?php endif; ?>
        <?php
    }  
}
$widgets_manager->register( new Benariz_Elementor_Custom_Widget_Shop_Now() );
?>