<?php

class Benariz_Contact_Form_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'nt-contact-form';
    }
    public function get_title() {
        return esc_html__('NT Contact Form', 'nobo-core');
    }
    public function get_icon() {
        return 'eicon-user-circle-o';
    }
    public function get_categories() {
        return ["nt-elements", "general"];
    }
    protected function _register_controls() {
        $forms_data = $this->get_contact_form_7_forms();
        $form_options = $forms_data['forms'];

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'contact_form_id',
            [
                'label' => __('Select Contact Form', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $form_options,
                'default' => '7632f71',
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'form_style_section',
            [
                'label' => __('Form Style', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'form_background_color',
            [
                'label' => __('Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'form_border',
                'label' => __('Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .wpcf7-form',
            ]
        );
        $this->add_control(
            'form_border_radius',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'form_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'form_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'field_style_section',
            [
                'label' => __('Form Fields', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        ); 
        $this->add_control(
            'field_background_color',
            [
                'label' => __('Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="text"], 
                {{WRAPPER}} .wpcf7-form input[type="email"],
                {{WRAPPER}} .wpcf7-form textarea' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'field_text_color',
            [
                'label' => __('Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="text"], 
                {{WRAPPER}} .wpcf7-form input[type="email"],
                {{WRAPPER}} .wpcf7-form textarea' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'field_placeholder_color',
            [
                'label' => __('Placeholder Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="text"]::placeholder, 
                {{WRAPPER}} .wpcf7-form input[type="email"]::placeholder,
                {{WRAPPER}} .wpcf7-form textarea::placeholder' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'field_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .wpcf7-form input[type="text"], 
            {{WRAPPER}} .wpcf7-form input[type="email"],
            {{WRAPPER}} .wpcf7-form textarea',
            ]
        );
        $this->add_control(
            'field_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="text"], 
                {{WRAPPER}} .wpcf7-form input[type="email"],
                {{WRAPPER}} .wpcf7-form textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'field_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="text"], 
                {{WRAPPER}} .wpcf7-form input[type="email"],
                {{WRAPPER}} .wpcf7-form textarea' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __('Submit Button', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'button_background_color',
            [
                'label' => __('Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="submit"]' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label' => __('Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="submit"]' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'submit_button_hover_color',
            [
                'label' => __('Hover Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="submit"]:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'submit_button_hover_bg_color',
            [
                'label' => __('Hover Background Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="submit"]:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .wpcf7-form input[type="submit"]',
            ]
        );
        $this->add_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .wpcf7-form input[type="submit"]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
    }

    private function get_contact_form_7_forms() {
        $forms = [];
        if (function_exists('wpcf7')) {
            $args = [
                'post_type' => 'wpcf7_contact_form',
                'posts_per_page' => -1,
            ];
            $contact_forms = get_posts($args);

            if (!empty($contact_forms)) {
                foreach ($contact_forms as $form) {
                    $forms[$form->ID] = $form->post_title;
                }
                $default_form_id = $contact_forms[0]->ID;
            }
        }
        return ['forms' => $forms, 'default' => $default_form_id ?? ''];
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $form_id = $settings['contact_form_id'];

        if (!empty($form_id)) {
            echo do_shortcode('[contact-form-7 id="' . esc_attr($form_id) . '"]');
        } else {
            echo '<p>' . esc_html(__('Please select a Contact Form.', 'nobo-core')) . '</p>';
        }
    }
}
$widgets_manager->register(new Benariz_Contact_Form_Widget());