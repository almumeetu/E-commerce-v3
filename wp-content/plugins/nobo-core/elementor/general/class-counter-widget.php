<?php

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class Benariz_Blog_Counter extends Benariz_Elementor_Widget_Base
{
    public function get_name()
    {
        return "nt-blog-counter";
    }

    public function get_title()
    {
        return esc_html__("NT Counter", "nobo-core");
    }

    public function get_categories()
    {
        return ["nt-elements", "general"];
    }

    public function get_icon()
    {
        return 'eicon-counter';
    }

    protected function _register_controls() {
        $repeater = new \Elementor\Repeater();
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $repeater->add_control(
            'counter_number', [
                'label' => __( 'Counter Number', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( '50+' , 'nobo-core' ),
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'counter_label', [
                'label' => __( 'Counter Label', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Happy Customers' , 'nobo-core' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'counters',
            [
                'label' => __( 'Counters', 'nobo-core' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ counter_number }}} - {{{ counter_label }}}',
            ]
        );
        $this->end_controls_section(); 

        $this->start_controls_section(
            'section_style',
            [
                'label' => __('Style', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $repeater->add_control(
            'counter_number_color',
            [
                'label' => __( 'Number Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-number' => 'color: {{VALUE}}',
                ],
            ]
        );
        $repeater->add_control(
            'counter_label_color',
            [
                'label' => __( 'Label Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .counter-label' => 'color: {{VALUE}}',
                ],
            ]
        );
        $repeater->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'counter_number_typography',
                'label' => __( 'Number Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .counter-number',
            ]
        );
        $repeater->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'counter_label_typography',
                'label' => __( 'Label Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .counter-label',
            ]
        );
        

        $this->end_controls_section(); 
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="custom-counter-widget">
            <?php if ( $settings['counters'] ) : ?>
                <?php foreach ( $settings['counters'] as $counter ) : ?>
                    <div class="counter-item elementor-repeater-item-<?php echo esc_attr($counter['_id']); ?>">
                        <div class="counter-number" style="color: <?php echo esc_attr($counter['counter_number_color']); ?>;">
                            <?php echo esc_html( $counter['counter_number'] ); ?>
                        </div>
                        <div class="counter-label" style="color: <?php echo esc_attr($counter['counter_label_color']); ?>">
                            <?php echo esc_html( $counter['counter_label'] ); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php
    }

   
}

$widgets_manager->register(new Benariz_Blog_Counter());
