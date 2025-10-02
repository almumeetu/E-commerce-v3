<?php

class Benariz_Elementor_FAQ_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_faq_widget';
    }

    public function get_title() {
        return __( 'NT FAQ Widget', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function _register_controls() {

        // Initialize Repeater
        $repeater = new \Elementor\Repeater();

        // FAQ Question Control
        $repeater->add_control(
            'faq_question',
            [
                'label' => __( 'FAQ Question', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Enter your question here', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        // FAQ Answer Control
        $repeater->add_control(
            'faq_answer',
            [
                'label' => __( 'Answer', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Enter your answer here', 'nobo-core' ),
                'label_block' => true,
            ]
        );

        // FAQ Repeater
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'FAQ CONTENT', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Add the repeater control
        $this->add_control(
            'faqs_list_item',  
            [
                'label' => __( 'FAQ List Item', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'faq_question' => __( 'What payment methods do you accept?', 'nobo-core' ),
                        'faq_answer' => __( 'We accept Visa, MasterCard, PayPal, and bank transfers.', 'nobo-core' ),
                    ],
                    [
                        'faq_question' => __( 'How can I track my order after confirmation?', 'nobo-core' ),
                        'faq_answer' => __( 'You will receive an email with tracking information after the order has been shipped.', 'nobo-core' ),
                    ],
                ],
                'title_field' => '{{{ faq_question }}}',
            ]
        );

        $this->end_controls_section();

        // Add Style Section for FAQ QUESTION
        $this->start_controls_section(
            'faq_question',
            [
                'label' => __( 'QUESTION', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );


        // Add style Control
        $this->add_responsive_control(
            'faq_button_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem'], 
                'selectors' => [
                    '{{WRAPPER}} .accordion-button' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'faq_button_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em','rem'], 
                'selectors' => [
                    '{{WRAPPER}} .accordion-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
				'selector' => '{{WRAPPER}} .accordion-button',
			]
		);

        $this->add_control(
            'faq_text_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .accordion-button' => 'color: {{VALUE}};',
                ],
            ]
        );

         $this->add_control(
            'faq_background',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .accordion-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
        
       // Add Style Section for FAQ ANSWER
        $this->start_controls_section(
            'faq_answer',
            [
                'label' => __( 'ANSWER', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Add style control for FAQ Answer
        $this->add_responsive_control(
            'faq_answer_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'], 
                'selectors' => [
                    '{{WRAPPER}} .accordion-body' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'faq_answer_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem'], 
                'selectors' => [
                    '{{WRAPPER}} .accordion-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
    	$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'faq_answer_typography',
                'label' => __('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .accordion-body p',
			]
		);

         $this->add_responsive_control(
            'faq_answer_color',
            [
                'label' => __('Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .accordion-body p' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'faq_answer_background',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .accordion-body' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Ensure you're using the correct control name for the repeater
        if ( ! empty( $settings['faqs_list_item'] ) ) : ?>
        <section class="benariz__faq">
            <div class="container">
                <div class="col-xl-8 col-lg-8 col-md-10 col-sm-12 mx-auto">
                    <div class="benariz__faq-wrapper">
                        <div class="accordion" id="faqAccordion">
                            <?php 
                            foreach ( $settings['faqs_list_item'] as $index => $faq ) :
                                // Set up unique ID for each accordion item
                                $collapse_id = 'collapse' . $index;
                                $is_open = ( $index == 0 ) ? 'show' : ''; // Keep the first one open by default
                                $aria_expanded = ( $index == 0 ) ? 'true' : 'false'; ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button d-flex justify-content-between" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>" aria-expanded="<?php echo esc_attr( $aria_expanded ); ?>" aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                                            <span><?php echo esc_html( $faq['faq_question'] ); ?></span>
                                            <i class="fa-regular <?php echo ($index == 0) ? 'fa-minus' : 'fa-plus'; ?> icon__toggle"></i>
                                        </button>
                                    </h2>
                                    <div id="<?php echo esc_attr( $collapse_id ); ?>" class="accordion-collapse collapse <?php echo esc_attr( $is_open ); ?>" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p><?php echo esc_html( $faq['faq_answer'] ); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
        endif;
    }
}

$widgets_manager->register( new Benariz_Elementor_FAQ_Widget() );




