<?php
use Elementor\Controls_Manager;

class Benariz_Elementor_List_Elements_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'nt-list-elements';
    }

    public function get_title() {
        return esc_html__("NT List Elements", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'eicon-editor-list-ul';
    }


    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'list_type',
            [
                'label'   => __( 'List Type', 'nobo-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'number' => __( 'Numbered', 'nobo-core' ),
                    'icon'   => __( 'Icon', 'nobo-core' ),
                    'dot'    => __( 'Dot', 'nobo-core' ),
                ],
                'default' => 'dot',
            ]
        );
        $this->add_control(
            'icon_size',
            [
                'label' => __( 'Icon Size', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0.5,
                        'max' => 5,
                    ],
                    'rem' => [
                        'min' => 0.5,
                        'max' => 5,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 16,
                ],
                'condition' => [
                    'list_type' => 'icon', 
                ],
                'selectors' => [
                    '{{WRAPPER}} .custom-list .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'list_items',
            [
                'label' => __( 'List Items', 'nobo-core' ),
                'type'  => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name'  => 'item',
                        'label' => __( 'Item', 'nobo-core' ),
                        'type'  => \Elementor\Controls_Manager::TEXT,
                        'default' => __( 'List Item', 'nobo-core' ),
                    ],
                    [
                        'name' => 'icon_type',
                        'label' => __( 'Icon Type', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::CHOOSE,
                        'options' => [
                            'icon' => [
                                'title' => __( 'Icon', 'nobo-core' ),
                                'icon' => 'fa fa-star',
                            ],
                            'upload' => [
                                'title' => __( 'Upload', 'nobo-core' ),
                                'icon' => 'fa fa-upload',
                            ],
                        ],
                        'default' => 'icon',
                        'toggle' => false,
                    ],
                    [
                        'name' => 'icon',
                        'label' => __( 'Select Icon', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                            'value' => 'fas fa-check',
                            'library' => 'solid',
                        ],
                        'condition' => [
                            'icon_type' => 'icon',
                        ],
                    ],
                    [
                        'name' => 'upload_icon',
                        'label' => __( 'Upload Icon', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::MEDIA,
                        'media_types' => [ 'image' ],
                        'condition' => [
                            'icon_type' => 'upload',
                        ],
                    ],
                ],
                'title_field' => '{{{ item }}}',
                'default' => [
                    [
                        'item' => __( 'List Item 1', 'nobo-core' ),
                        'icon_type' => 'icon',
                        'icon' => [
                            'value' => 'fas fa-check',
                            'library' => 'solid',
                        ],
                    ],
                    [
                        'item' => __( 'List Item 2', 'nobo-core' ),
                        'icon_type' => 'icon',
                        'icon' => [
                            'value' => 'fas fa-check',
                            'library' => 'solid',
                        ],
                    ],
                    [
                        'item' => __( 'List Item 3', 'nobo-core' ),
                        'icon_type' => 'icon',
                        'icon' => [
                            'value' => 'fas fa-check',
                            'library' => 'solid',
                        ],
                    ],
                    [
                        'item' => __( 'List Item 4', 'nobo-core' ),
                        'icon_type' => 'icon',
                        'icon' => [
                            'value' => 'fas fa-check',
                            'library' => 'solid',
                        ],
                    ],
                ],
            ]
        );

        $this->end_controls_section();

   
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'List Elements', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'margin',
            [
                'label' => __( 'Margin', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem' ],
                'selectors' => [
                    '{{WRAPPER}} .custom-list ul li'  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'padding',
            [
                'label' => __( 'Padding', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem'],
                'selectors' => [
                    '{{WRAPPER}} .custom-list ul li' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'typography',
                'selector' => '{{WRAPPER}} .list-item',
            ]
        );

        // Text Color
        $this->add_control(
            'text_color',
            [
                'label' => __( 'Text Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .custom-list ul li' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .custom-list .elementor-icon' => 'color: {{VALUE}};', 
                ],
            ]
        );

        $this->end_controls_section();
    }

    // Code Rendering 
    protected function render() {
    $settings = $this->get_settings_for_display();
    $list_type = $settings['list_type'];
    $list_items = $settings['list_items'];
    ?>
    <div class="custom-list <?php echo esc_attr($list_type); ?>">
        <ul class="list-unstyled">
            <?php foreach ($list_items as $item) : ?>
                <li class="list-item">
                    <?php if ($list_type === 'icon') : ?>
                        <?php if ($item['icon_type'] === 'icon' && !empty($item['icon']['value'])) : ?>
                          <span class="elementor-icon"> <?php \Elementor\Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true']); ?> </span> 
                        <?php elseif ($item['icon_type'] === 'upload' && !empty($item['upload_icon']['url'])) : ?>
                            <img class="custom-icon-img" src="<?php echo esc_url($item['upload_icon']['url']); ?>" alt="<?php echo esc_attr($item['item']); ?>">
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php echo esc_html($item['item']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}
}
$widgets_manager->register(new Benariz_Elementor_List_Elements_Widget());
