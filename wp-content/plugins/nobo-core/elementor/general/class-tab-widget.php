<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;

class Benariz_Tab_Widget extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-tab-widget";
    }

    public function get_title() {
        return esc_html__("NT Tab", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'eicon-tabs';
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'tab_title',
            [
                'label' => __('Title', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Tab Title', 'nobo-core'),
                'label_block' => true,
            ]
        );

        // Tab content control
        $repeater->add_control(
            'tab_content',
            [
                'label' => __('Content', 'nobo-core'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __('Tab Content goes here.', 'nobo-core'),
                'label_block' => true,
            ]
        );

        // Adding the repeater control to allow dynamic tabs
        $this->add_control(
            'tabs',
            [
                'label' => __('Tabs', 'nobo-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tab_title' => __('Our Mission', 'nobo-core'),
                        'tab_content' => __('Fashionable content invites us to embark on a fashion-forward journey, where creativity knows no bounds and self-expression is celebrated.', 'nobo-core'),
                    ],
                    [
                        'tab_title' => __('Our Vision', 'nobo-core'),
                        'tab_content' => __('Vision content goes here.', 'nobo-core'),
                    ],
                ],
                'title_field' => '{{{ tab_title }}}',
                'prevent_empty' => false,
                'min' => 1,
            ]
        );
        // Add alignment control
        $this->add_responsive_control(
            'tab_heading_alignment',
            [
                'label' => __('Title Alignment', 'nobo-core'),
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
                    '{{WRAPPER}} .benariz__tab-widget .nav-tabs' => 'justify-content: {{VALUE}};',
                ],
                'default' => 'left',
                'toggle' => true,
            ]
        );


        $this->end_controls_section();

        // Styling Section for Tabs Heading
        $this->start_controls_section(
            'style_tabs_section',
            [
                'label' => __('Title', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'tab_heading_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .nav-link' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'tab_heading_active_color',
            [
                'label' => __('Active Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .active' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tab_heading_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .nav-link',
            ]
        );

        $this->add_responsive_control(
            'tab_heading_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .nav-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_heading_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .nav-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Styling Section for Tabs Content
        $this->start_controls_section(
            'style_content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'tab_content_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .tab-pane p' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'tab_content_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .tab-pane p',
            ]
        );

        $this->add_responsive_control(
            'tab_content_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .tab-pane p' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'tab_content_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .tab-pane' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

    }


    protected function render() {
        $settings = $this->get_settings_for_display();
        if (!empty($settings['tabs'])) {
            ?>
            <div class="benariz__tab-widget" >
                <ul class="nav nav-tabs" role="tablist">
                    <?php
                    $i = 0;
                    foreach ($settings['tabs'] as $index => $item) {
                        $active_class = $i === 0 ? 'active' : '';
                        ?>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link <?php echo esc_attr($active_class); ?>" id="tab-<?php echo esc_attr($index); ?>" data-bs-toggle="tab"
                                href="#content-<?php echo esc_attr($index); ?>" role="tab" aria-controls="content-<?php echo esc_attr($index); ?>"
                                aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                                <?php echo esc_attr($item['tab_title']); ?>
                            </a>
                        </li>
                        <?php
                        $i++;
                    }
                    ?>
                </ul>
                <div class="tab-content">
                    <?php
                    $i = 0;
                    foreach ($settings['tabs'] as $index => $item) {
                        $active_class = $i === 0 ? 'show active' : '';
                        ?>
                        <div class="tab-pane fade <?php echo esc_attr($active_class); ?>" id="content-<?php echo esc_attr($index); ?>" role="tabpanel"
                            aria-labelledby="tab-<?php echo esc_attr($index); ?>">
                            <p><?php echo esc_attr($item['tab_content']); ?></p>
                        </div>
                        <?php
                        $i++;
                    }
                    ?>
                </div>
            </div>
            <?php
        }
    }








}
$widgets_manager->register(new Benariz_Tab_Widget());

