<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

class Benariz_Marquee_Widget extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-marquee-widget";
    }

    public function get_title() {
        return esc_html__("NT Marquee Scroll", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'fa fa-newspaper';
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Marquee Content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();
        $repeater->add_control(
            'marquee_link',
            [
                'label' => __('Link', 'nobo-core'),
                'type' => Controls_Manager::URL,
                'placeholder' => __('https://your-link.com', 'nobo-core'),
                'default' => [
                    'url' => '',
                    'is_external' => 'yes',
                    'nofollow' => '',
                ],
                'label_block' => true,
            ]
        );   
        $repeater->add_control(
            'marquee_item',
            [
                'label' => __('Marquee Item', 'nobo-core'),
                'type' => Controls_Manager::TEXTAREA,
                'placeholder' => __('Enter marquee text here', 'nobo-core'),
            ]
        );
        $this->add_control(
            'marquee_items',
            [
                'label' => __('Marquee Items', 'nobo-core'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['marquee_item' => __('Discounts 30% For Men Watches', 'nobo-core')],
                    
                ],
                'title_field' => '{{{ marquee_item }}}',
            ]
        );
        $this->add_control(
            'enable_divider',
            [
                'label' => __('Enable Divider', 'nobo-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'nobo-core'),
                'label_off' => __('No', 'nobo-core'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'divider_type',
            [
                'label' => __('Divider Type', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'text' => __('Text', 'nobo-core'),
                    'icon' => __('Icon', 'nobo-core'),
                ],
                'default' => 'text',
                'condition' => [
                    'enable_divider' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'divider_text',
            [
                'label' => __('Text', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => '•',
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'text',
                ],
            ]
        );
        $this->add_control(
            'divider_icon',
            [
                'label' => __('Icon', 'nobo-core'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-circle',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'icon',
                ],
            ]
        );
        $this->end_controls_section();

        // Styling Controls
        $this->start_controls_section(
            'marquee_style',
            [
                'label' => __('Marquee', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'marquee_background',
                'label' => __('Background', 'nobo-core'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .benariz__custom-marquee',
            ]
        );
        $this->add_responsive_control(
            'marquee_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'marquee_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'rem', '%'],
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'text_style',
            [
                'label' => __('Marquee Text', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'text_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-item' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'text_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .benariz__custom-marquee .marquee-item',
            ]
        );
        $this->add_control(
            'text_stroke_color',
            [
                'label' => __('Stroke Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-item' => '-webkit-text-stroke: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'text_stroke_width',
            [
                'label' => __('Stroke Width (px)', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'max' => 10,
                'step' => 1,
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-item' => '-webkit-text-stroke-width: {{VALUE}}px;',
                ],
            ]
        );
        $this->end_controls_section();

        // Divider Text/Icon Styling
        $this->start_controls_section(
            'divider_style',
            [
                'label' => __('Marquee Divider', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'enable_divider' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'divider_text_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-divider' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'text',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'divider_text_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .benariz__custom-marquee .marquee-divider',
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'text',
                ],
            ]
        );
        $this->add_control(
            'divider_text_stroke_color',
            [
                'label' => __('Text Stroke Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'text',
                ],
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-divider' => '-webkit-text-stroke-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'divider_text_stroke_width',
            [
                'label' => __('Text Stroke Width (px)', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 0,
                'min' => 0,
                'max' => 10,
                'step' => 1,
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'text',
                ],
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-divider' => '-webkit-text-stroke-width: {{VALUE}}px;',
                ],
            ]
        );
        $this->add_control(
            'divider_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-divider svg' => 'fill: {{VALUE}};',
                ],
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'icon',
                ],
            ]
        );
        $this->add_responsive_control(
            'divider_icon_size',
            [
                'label' => __('Icon Size', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 5,
                        'max' => 200,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .benariz__custom-marquee .marquee-divider svg' => 'height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'enable_divider' => 'yes',
                    'divider_type' => 'icon'
                ],
            ]
        );
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="benariz__custom-marquee">
            <div class="marquee__content">
                <?php 
                if (!empty($settings['marquee_items'])) {
                    foreach ($settings['marquee_items'] as $index => $item) {
                        $link_open = '';
                        $link_close = '';
    
                        if (!empty($item['marquee_link']['url'])) {
                            $this->add_link_attributes("link_$index", $item['marquee_link']);
                            $link_open = '<a ' . $this->get_render_attribute_string("link_$index") . '>';
                            $link_close = '</a>';
                        }
                        ?>
                        <?php echo esc_attr($link_open); ?><span class="marquee-item"><?php echo esc_html($item['marquee_item']); ?></span><?php echo esc_attr($link_close); ?>
    
                        <?php if ($settings['enable_divider'] === 'yes' && $index < count($settings['marquee_items']) - 1) : ?>
                            <?php if ($settings['divider_type'] === 'text') : ?>
                                <span class="marquee-divider"><?php echo esc_html($settings['divider_text']); ?></span>
                            <?php else : ?>
                                <?php if (!empty($settings['divider_icon'])) : ?>
                                    <span class="marquee-divider">
                                        <?php \Elementor\Icons_Manager::render_icon($settings['divider_icon'], ['aria-hidden' => 'true']); ?>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php }
                } ?>
            </div>
        </div>
        <?php
    }

}
$widgets_manager->register(new Benariz_Marquee_Widget());

