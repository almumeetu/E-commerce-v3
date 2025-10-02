<?php
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;

class Benariz_Testimonial_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_testimonial_widget';
    }

    public function get_title() {
        return __( 'NT Testimonial', 'nobo-core' );
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'fa fa-comments';
    }

    //=========================================
    //====== Start the Controls section========
    //=========================================

    protected function _register_controls() {

        // Start the section for testimonials
        $this->start_controls_section(
            'testimonial_section',
            [
                'label' => __( 'Testimonials', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Add the repeater control for the testimonials
        $repeater = new Repeater();

        // Client image control
        $repeater->add_control(
            'client_image',
            [
                'label' => __( 'Client Image', 'nobo-core' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(), // Default placeholder image URL
                ],
            ]
        );
        

        // Client name control
        $repeater->add_control(
            'client_name',
            [
                'label' => __( 'Client Name', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Courtney Henry', 'nobo-core' ),
            ]
        );

        // Client position control
        $repeater->add_control(
            'client_position',
            [
                'label' => __( 'Client Designation', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Sales Manager', 'nobo-core' ),
            ]
        );

        // Testimonial content control
        $repeater->add_control(
            'testimonial_content',
            [
                'label' => __( 'Testimonial Content', 'nobo-core' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __( 'Testimonial text goes here', 'nobo-core' ),
            ]
        );

        // Star rating control
        $repeater->add_control(
            'star_rating',
            [
                'label' => __( 'Star Rating', 'nobo-core' ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    '5' => __( '★★★★★', 'nobo-core' ),
                    '4' => __( '★★★★', 'nobo-core' ),
                    '3' => __( '★★★', 'nobo-core' ),
                    '2' => __( '★★', 'nobo-core' ),
                    '1' => __( '★', 'nobo-core' ),
                ],
                'default' => '5',
            ]
        );

        // Add the repeater control
        $this->add_control(
            'testimonials',
            [
                'label' => __( 'Testimonials', 'nobo-core' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'client_name' => __( 'Courtney Henry', 'nobo-core' ),
                        'testimonial_content' => __( 'Testimonial content goes here.', 'nobo-core' ),
                    ],
                    [
                        'client_name' => __( 'John Doe', 'nobo-core' ),
                        'testimonial_content' => __( 'Second testimonial content goes here.', 'nobo-core' ),
                    ],
                    [
                        'client_name' => __( 'Jane Doe', 'nobo-core' ),
                        'testimonial_content' => __( 'Third testimonial content goes here.', 'nobo-core' ),
                    ],
                ],
                'title_field' => '{{{ client_name }}}',
            ]
        );

        // Icon control
        $this->add_control(
            'icon',
            [
                'label' => esc_html__( 'Icon', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa-solid fa-quote-right',
                    'library' => 'fa-sharp',
                ],
            ]
        );


        // Slides Per View Control
        $this->add_control(
            'slidesperview',
            [
                'label' => esc_html__( 'Slides Per View', 'nobo-core' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 3, 
                'min' => 1,
                'max' => 10,
                'step' => 1,
            ]
        );

        // Slides Control
        $this->add_control(
            'slides',
            [
                'label' => esc_html__( 'Slides', 'nobo-core' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 1, 
                'min' => 1,
                'max' => 10,
                'step' => 1,
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => __( 'Show Navigation', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'No',
            ]
        );


        // Autoplay Control
        $this->add_control(
            'autoplay',
            [
                'label' => esc_html__( 'Autoplay', 'nobo-core' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Autoplay Delay Control
        $this->add_control(
            'autoplay_delay',
            [
                'label' => esc_html__( 'Autoplay Delay (ms)', 'nobo-core' ),
                'type' => Controls_Manager::NUMBER,
                'default' => 2000,
                'min' => 1000,
                'max' => 10000,
                'step' => 100,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );


        $this->end_controls_section();


        //=========================================
        //====== Start the styles section==========
        //=========================================
        //Name Style Control
        $this->start_controls_section(
            'name_style',
            [
                'label' => __( 'Name', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

         // Typography control for testimonial title (Client Name)
         $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .client__des h6',
            ]
        );

        // Control for testimonial title color
        $this->add_control(
            'title_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#002366',
                'selectors' => [
                    '{{WRAPPER}} .client__des h6' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();



        //Position Style Control
        $this->start_controls_section(
            'position_style',
            [
                'label' => __( 'Designation', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // Typography control for testimonial subtitle (Client Position)
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'subtitle_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .client__des span',
            ]
        );

        // Control for testimonial Sub title color
        $this->add_control(
            'subtitle_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#70747D',
                'selectors' => [
                    '{{WRAPPER}} .client__des span' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();


        //Content Style Control
        $this->start_controls_section(
            'content_style',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'content_typography',
                'label' => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .testimonial__content p',
            ]
        );

        // Control for testimonial content color
        $this->add_control(
            'content_color',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#70747D',
                'selectors' => [
                    '{{WRAPPER}} .testimonial__content p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();


        //Icon Style Control
        $this->start_controls_section(
            'icon_style',
            [
                'label' => __( 'Icon', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'icon_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .testimonial__icon i, {{WRAPPER}} .testimonial__icon svg' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_width',
            [
                'label' => __('Size', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 500,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 30,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .testimonial__icon i, {{WRAPPER}} .testimonial__icon svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Control for star rating color
        $this->add_control(
            'star_color',
            [
                'label' => __( 'Star Color', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#f39c12',
                'selectors' => [
                    '{{WRAPPER}} .client__reviews li a i' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();



        $this->start_controls_section(
            'testimonial',
            [
                'label' => __( 'Testimonial Background', 'nobo-core' ),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        // control for testimonial background color
        $this->add_control(
            'testimonial_background_color',
            [
                'label' => __( 'Background', 'nobo-core' ),
                'type' => Controls_Manager::COLOR,
                'default' => '#fff', // Default background color
                'selectors' => [
                    '{{WRAPPER}} .testimonial' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();
    }


    //=========================================
    //====== Start the Render section==========
    //=========================================

    protected function render() {
    $settings = $this->get_settings_for_display();
    $icon = $settings['icon'];
    $slidesPerView = $settings['slidesperview'];
    $slides = $settings['slides'];
    $autoplay = $settings['autoplay'] === 'yes'; // Check if autoplay is enabled
    $autoplay_delay = $settings['autoplay_delay'];
    $totalSlides = count($settings['testimonials']); // Total number of testimonials
    $show_navigation = ($settings['show_navigation'] === 'yes') ? 'true' : 'false';

    // Ensure slidesPerGroup does not exceed total slides
    $slidesPerGroup = min($slides, $totalSlides); 
    ?>
    <section class="testimonial__wrapper">
        <div class="swiper testimonial-swiper" 
            data-autoplay="<?php echo esc_attr($autoplay ? 'true' : 'false'); ?>" 
            data-autoplay-delay="<?php echo esc_attr($autoplay_delay); ?>"
            data-show-navigation="<?php echo esc_attr($show_navigation); ?>">
            <div class="swiper-wrapper">
                <?php foreach ($settings['testimonials'] as $testimonial) : ?>
                    <div class="swiper-slide">
                        <div class="testimonial">
                            <div class="testimonial__title d-flex justify-content-between align-items-center">
                                <div class="client__author d-flex align-items-center">
                                    <div class="client__img">
                                        <img src="<?php echo esc_url($testimonial['client_image']['url']); ?>" alt="client image">
                                    </div>
                                    <div class="client__des">
                                        <h6><?php echo esc_html($testimonial['client_name']); ?></h6>
                                        <span><?php echo esc_html($testimonial['client_position']); ?></span>
                                    </div>
                                </div>
                                <div class="testimonial__icon" data-slides="<?php echo esc_attr($slides); ?>">                                     
                                    <?php \Elementor\Icons_Manager::render_icon($icon, ['aria-hidden' => 'true']);?>
                                </div>
                            </div>
                            <div class="testimonial__content" data-slideperview="<?php echo esc_attr($slidesPerView); ?>">
                                <p><?php echo esc_html($testimonial['testimonial_content']); ?></p>
                            </div>
                            <div class="client__reviews">
                                <ul class="d-flex">
                                    <?php for ($i = 0; $i < $testimonial['star_rating']; $i++) : ?>
                                        <li><a href="#"><i class="fa-sharp fa-solid fa-star"></i></a></li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div> 
            <!-- Navigation buttons -->
            <?php if ('true' === $show_navigation) : ?>
                <div class="swiper-button-prev"><i class="fa-light fa-arrow-left"></i></div>
                <div class="swiper-button-next"><i class="fa-light fa-arrow-right"></i></div>
            <?php endif; ?>
        </div>
    </section>
    <?php
}


}

// Register the widget
$widgets_manager->register(new Benariz_Testimonial_Widget());
