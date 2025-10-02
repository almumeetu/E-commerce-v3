<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class Benariz_Parallax_Widget extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-parallax";
    }
    public function get_title() {
        return esc_html__("NT Parallax", "nobo-core");
    }
    public function get_categories() {
        return ["nt-elements", "general"];
    }
    public function get_icon() {
        return "eicon-image-rollover";
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'background_image',
            [
                'label' => __( 'Background Image', 'nobo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => plugins_url( 'nobo-core/images/parallax-img.png' ),
                ],
            ]
        );
        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Sub Title', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Starting at $ 15.00', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Make Your Lifestyle More Luxurious', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'description',
            [
                'label' => __( 'Description', 'nobo-core' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __( 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Explore Now', 'nobo-core' ),
            ]
        );
        $this->add_control(
            'button_link',
            [
                'label' => __( 'Button Link', 'nobo-core' ),
                'type' => Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'options' => [ 'url', 'is_external', 'nofollow' ],
                'default' => [
                    'is_external' => true,
                    'nofollow' => false,
                ],
            ]
        );
        $this->end_controls_section();

            // Style Section for Sub Title
        $this->start_controls_section(
            'sub_title_style_section',
            [
                'label' => __( 'Sub Title', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'sub_title_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .sub__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'sub_title_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .sub__title',
            ]
        );
        $this->add_responsive_control(
            'sub_title_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .sub__title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'sub_title_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .sub__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style Section for Main Title
        $this->start_controls_section(
            'main_title_style_section',
            [
                'label' => __( 'Main Title', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'main_title_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .main__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'main_title_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .main__title',
            ]
        );
        $this->add_responsive_control(
            'main_title_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .main__title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'main_title_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .main__title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style Section for Parallax Text
        $this->start_controls_section(
            'parallax_text_style_section',
            [
                'label' => __( 'Description', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'parallax_text_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .parallax__text' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'parallax_text_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .parallax__text',
            ]
        );
        $this->add_responsive_control(
            'parallax_text_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .parallax__text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'parallax_text_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .parallax__text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Style Section for Button
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'button_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .main__btn a',
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .main__btn a' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_background_color',
            [
                'label' => __( 'Background', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .main__btn a' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'label' => __( 'Border', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .main__btn',
            ]
        );
        $this->add_responsive_control(
            'button_border_radius',
            [
                'label' => __( 'Border Radius', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .main__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'button_padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .main__btn a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'button_margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .main__btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'button_hover_text_color',
            [
                'label' => __( 'Color on Hover', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .main__btn a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_hover_background_color',
            [
                'label' => __( 'Background on Hover', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .main__btn:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'button_hover_border',
                'label' => __( 'Border on Hover', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .main__btn:hover',
            ]
        );
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $button_url = $settings['button_link']['url'];
        $is_external = $settings['button_link']['is_external'] ? ' target="_blank"' : '';
        $nofollow = $settings['button_link']['nofollow'] ? ' rel="nofollow"' : '';
        ?>

        <div class="benariz__parallax-section" style="background-image: url('<?php echo esc_url( $settings['background_image']['url'] ); ?>');">
            <div class="content">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12">
                            <div class="section__title">
                                <p class="sub__title"><?php echo esc_html( $settings['sub_title'] ); ?></p>
                                <h1 class="main__title"><?php echo esc_html( $settings['main_title'] ); ?></h1>
                            </div>
                            <p class="parallax__text"><?php echo esc_html( $settings['description'] ); ?></p>
                            <div class="main__btn popup__btn ">
                                <a href="<?php echo esc_url( $button_url ); ?>"<?php echo esc_attr($is_external . $nofollow); ?>><?php echo esc_html( $settings['button_text'] ); ?></a>
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
        </div>

        <?php
    }

 
   

   

}
$widgets_manager->register(new Benariz_Parallax_Widget());
