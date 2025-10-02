<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
class Benariz_Subscribe_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name(){
        return 'nt-subscribe';
    }
    public function get_title(){
        return esc_html__( 'NT Subscribe', 'nobo-core' );
    }
    public function get_icon(){
        return 'eicon-form-horizontal';
    }
    public function get_categories(){
        return ["nt-elements", "general"];
    }
    protected function _register_controls() {

        $this->start_controls_section(
            'form_section',
            [
                'label' => __('Form Setting', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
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
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $form_options,
                'default' => '',
                'description' => __('Select the Mailchimp form to display', 'nobo-core'),
            ],
        );

        $this->end_controls_section();

        // cta__section_2 style control 
        $this->start_controls_section(
            'style_tabs_section',
            [
                'label' => __('Button', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'button_2_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .subscribe__btn' => 'background-color: {{VALUE}}',
				],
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
			],
		);
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'Button_typography',
				'selector' => '{{WRAPPER}} .subscribe__btn',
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
			],
		);
        $this->end_controls_section();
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
        ?>
            <section class="cta_wapper_2">
                <div class="cta__v2">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="cta__content">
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
                </div>
            </section>
        <?php
    }
}
$widgets_manager->register( new Benariz_Subscribe_Widget());