<?php
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

class Benariz_Infobox_Widget02 extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-infobox02";
    }

    public function get_title() {
        return esc_html__("NT Infobox02", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return "eicon-image-rollover";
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
            'media_type',
            [
                'label' => __('Choose Media', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'image' => __('Image', 'nobo-core'),
                    'icon' => __('Icon', 'nobo-core'),
                ],
                'default' => 'image',
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => __('Image', 'nobo-core'),
                'type' => Controls_Manager::MEDIA,
                'condition' => [
                    'media_type' => 'image',
                ],
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/shpping/shipping.png',
                ],
            ]
        );
        $this->add_control(
            'icon',
            [
                'label' => __('Icon', 'nobo-core'),
                'type' => Controls_Manager::ICONS,
                'condition' => [
                    'media_type' => 'icon',
                ],
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
            ]
        );

        
        $this->add_control(
            'media_position',
            [
                'label' => __('Media Position', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'left' => __('Left', 'nobo-core'),
                    'top-middle' => __('Top', 'nobo-core'),
                    'right' => __('Right', 'nobo-core'),
                ],
                'default' => 'left',
            ]
        );
        $this->add_responsive_control(
            'top_alignment',
            [
                'label' => __('Alignment', 'nobo-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'nobo-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'nobo-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'nobo-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .shipping__content' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'media_position' => 'top-middle',
                ]
            ]
        );
        $this->add_responsive_control(
            'alignment_right',
            [
                'label' => __('Alignment', 'nobo-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'nobo-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'nobo-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'nobo-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'right',
                'selectors' => [
                    '{{WRAPPER}} .shipping__content' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'media_position' => 'right',
                ]
            ]
        );
        $this->add_responsive_control(
            'left_alignment',
            [
                'label' => __('Alignment', 'nobo-core'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'nobo-core'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'nobo-core'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'nobo-core'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .shipping__content' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'media_position' => 'left',
                ]
            ]
        );
        $this->add_control(
            'title',
            [
                'label' => __('Title', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Free Shipping', 'nobo-core'),
                'placeholder' => __('Enter your title here', 'nobo-core'),
            ]
        );
        $this->add_control(
            'title_url',
            [
                'label' => __('Title URL', 'nobo-core'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'nobo-core'),
                'default' => [
                    'url' => '',
                    'is_external' => false,
                    'nofollow' => false,
                ],
                'show_external' => true,
            ]
        );
        $this->add_control(
            'description',
            [
                'label' => __('Description', 'nobo-core'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('When ordering over $100', 'nobo-core'),
                'placeholder' => __('Enter your description here', 'nobo-core'),
            ]
        );
        $this->end_controls_section();

        // Image Style
        $this->start_controls_section(
            'image_section',
            [
                'label' => __('Image', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'media_type' => 'image',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_width',
            [
                'label' => __('Size', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 1,
                        'max' => 200,
                    ],
                    '%' => [
                        'min' => 1,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .free__shipping img' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'image',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'image',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'image',
                ],
            ]
        );
        $this->end_controls_section();

        //Icon Style
        $this->start_controls_section(
            'icon_section',
            [
                'label' => __('Icon', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'media_type' => 'icon',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .media-wrapper i, {{WRAPPER}} .media-wrapper svg' => 'fill: {{VALUE}}; color: {{VALUE}};',
                ],
                'condition' => [
                    'media_type' => 'icon',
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
                    'size' => 50,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .media-wrapper i, {{WRAPPER}} .media-wrapper svg' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'icon',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .media-wrapper i, {{WRAPPER}} .media-wrapper svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'icon',
                ],
            ]
        );
        $this->add_responsive_control(
            'icon_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .media-wrapper i, {{WRAPPER}} .media-wrapper svg' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'media_type' => 'icon',
                ],
            ]
        );

        $this->end_controls_section();

        //Title Style
        $this->start_controls_section(
            'title_section',
            [
                'label' => __('Title', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'title_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping h6' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .free__shipping h6',
            ]
        );

        $this->add_responsive_control(
            'title_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping h6' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'title_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping h6' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();

        // Description Style
        $this->start_controls_section(
            'description_section',
            [
                'label' => __('Description', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_responsive_control(
            'description_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping p' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .free__shipping p',
            ]
        );

        $this->add_responsive_control(
            'description_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'description_padding',
            [   
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'selectors' => [
                    '{{WRAPPER}} .free__shipping p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display(); ?>

        <div class="benariz__shipping-info">
            <div class="free__shipping <?php echo ($settings['media_position'] === 'top-middle') ? 'text-center' : 'd-flex align-items-center'; ?>">

                <?php if ($settings['media_position'] === 'left'): ?>
                    <div class="media-wrapper">
                        <?php if ($settings['media_type'] === 'image'): ?>
                            <a href="#"><img src="<?php echo esc_url($settings['image']['url']); ?>" alt="shipping icon"></a>
                        <?php else: ?>
                            <a href="#">
                                <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="shipping__content">
                    <?php if ($settings['media_position'] === 'top-middle'): ?>
                        <div class="media-wrapper">
                            <?php if ($settings['media_type'] === 'image'): ?>
                                <a href="#"><img src="<?php echo esc_url($settings['image']['url']); ?>" alt="shipping icon"></a>
                            <?php else: ?>
                                <a href="#">
                                    <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php
                    $title_url = !empty($settings['title_url']['url']) ? esc_url($settings['title_url']['url']) : '#';
                    $is_external = $settings['title_url']['is_external'] ? 'target="_blank"' : '';
                    $nofollow = $settings['title_url']['nofollow'] ? 'rel="nofollow"' : '';
                    ?>
                    <div class="shipping__text">
                        <a href="<?php echo esc_url($title_url); ?>" <?php echo esc_attr($is_external); ?> <?php echo esc_attr($nofollow); ?>>
                            <h6><?php echo esc_html($settings['title']); ?></h6>
                        </a>
                        <p><?php echo wp_kses_post($settings['description']); ?></p>
                    </div>
                </div>

                <?php if ($settings['media_position'] === 'right'): ?>
                    <div class="media-wrapper">
                        <?php if ($settings['media_type'] === 'image'): ?>
                            <a href="#"><img src="<?php echo esc_url($settings['image']['url']); ?>" alt="shipping icon"></a>
                        <?php else: ?>
                            <a href="#">
                                <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    <?php
    }

}
$widgets_manager->register(new Benariz_Infobox_Widget02());

