<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class Benariz_Countdown_Widget extends Benariz_Elementor_Widget_Base {
    public function get_name()
    {
        return "nt-countdown";
    }
    public function get_title()
    {
        return esc_html__("NT Countdown Timer", "nobo-core");
    }
    public function get_categories()
    {
        return ["nt-elements", "general"];
    }
    public function get_icon()
    {
        return "eicon-countdown";
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'countdown_date',
            [
                'label' => __( 'Countdown Date', 'nobo-core' ),
                'type' => Controls_Manager::DATE_TIME,
                'default' => date( 'Y-m-d H:i', strtotime( '+1 week' ) ),
            ]
        );
        $this->end_controls_section();

        //Countdown Style Starts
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
                'selector' => '{{WRAPPER}} .count',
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
                    '{{WRAPPER}} .count' => 'width: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .count' => 'height: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .count' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
                    '{{WRAPPER}} .count' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'count_border',
                'label' => __( 'Border', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .count',
            ]
        );
        $this->add_responsive_control(
            'count_border_radius',
            [
                'label' => __( 'Border Radius', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                
                'selectors' => [
                    '{{WRAPPER}} .count' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'count_text_align',
            [
                'label' => __( 'Text Align', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __( 'Left', 'nobo-core' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __( 'Center', 'nobo-core' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __( 'Right', 'nobo-core' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .count' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();

        //Countdown Number Style Starts
        $this->start_controls_section(
            'number_section',
            [
                'label' => __( 'Number', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'number_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .count h3' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'number_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .count h3',
            ]
        );
        $this->end_controls_section();

        //Countdown Label Style Starts
        $this->start_controls_section(
            'label_section',
            [
                'label' => __( 'Label', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'label_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .count span' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'label_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .count span',
            ]
        );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $countdown_date = $settings['countdown_date'];
        ?>
        <div class="countdown__counters counters d-flex justify-content-center" data-countdown-date="<?php echo esc_attr($countdown_date); ?>">
            <div class="count">
                <h3 id="days">0</h3>
                <span>Days</span>
            </div>
            <div class="count">
                <h3 id="hours">0</h3>
                <span>Hours</span>
            </div>
            <div class="count">
                <h3 id="minutes">0</h3>
                <span>Mins</span>
            </div>
            <div class="count">
                <h3 id="seconds">0</h3>
                <span>Sec</span>
            </div>
        </div>
        <?php
    }

   

   

}
$widgets_manager->register(new Benariz_Countdown_Widget());
