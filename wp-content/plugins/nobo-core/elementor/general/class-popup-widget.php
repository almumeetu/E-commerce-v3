<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class Benariz_Popup_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return "nt-popup-widget";
    }

    public function get_title() {
        return esc_html__("NT Popup Video", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'eicon-play';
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
			'popup_video_selection',
			[
				'label' => esc_html__( 'Select style', 'nobo-core' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1'  => esc_html__( 'Style One', 'nobo-core' ),
					'style-2' => esc_html__( 'Style Two', 'nobo-core' ),
				],
			]
		);
        $this->add_control(
            'video_type',
            [
                'label' => __('Video Type', 'nobo-core'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'youtube' => __('YouTube', 'nobo-core'),
                    'upload' => __('Upload', 'nobo-core'),  
                ],
                'default' => 'youtube',
            ]
        );

        $this->add_control(
            'youtube_link',
            [
                'label' => __('YouTube Link', 'nobo-core'),
                'type' => Controls_Manager::TEXT,
                'default' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'condition' => [
                    'video_type' => 'youtube',
                ],
            ]
        );
        $this->add_control(
            'upload_video',
            [
                'label' => __('Upload Video', 'nobo-core'),
                'type' => Controls_Manager::MEDIA,
                'media_types' => ['video'],
                'condition' => [
                    'video_type' => 'upload',
                ],
            ]
        );
        $this->end_controls_section();

        // Button Style Controls
        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __('Style', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'button_size',
            [
                'label' => __('Button Size', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 50,
                        'max' => 300,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 120,
                ],
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );

        $this->add_control(
            'button_background_color',
            [
                'label' => __('Background Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#F04A00',
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );
        // Icon Style Controls
        $this->add_control(
            'icon_size',
            [
                'label' => __('Icon Size', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%', 'em'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 45,
                ],
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => __('Icon Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'default' => '#FAFAFB',
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video i' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );
        $this->add_control(
            'button_icon_divider',
            [
                'type' => Controls_Manager::DIVIDER,
                'style' => 'solid',
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );
        $this->add_control(
            'button_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );

        $this->add_control(
            'button_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border',
                'label' => __('Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .benariz__popup-video',
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );

        // Border Radius Control
        $this->add_control(
            'button_border_radius',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],

                'selectors' => [
                    '{{WRAPPER}} .benariz__popup-video' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-1',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'typography',
                'label'    => __( 'Typography', 'nobo-core' ),
                'selector' => '{{WRAPPER}} .play-button-wapper',
                'condition' => [
                    'popup_video_selection' => 'style-2',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-2',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'button_border_2',
                'label' => __('Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .play-button-wapper',
                'condition' => [
                    'popup_video_selection' => 'style-2',
                ],
            ]
        );

        // Border Radius Control
        $this->add_control(
            'button_border_radius_2',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],

                'selectors' => [
                    '{{WRAPPER}} .play-button-wapper' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'popup_video_selection' => 'style-2',
                ],
            ]
        );
        $this->end_controls_section();

    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $video_url = '';

if (!empty($settings) && isset($settings['video_type'])) {
    if ($settings['video_type'] == 'youtube' && !empty($settings['youtube_link'])) {
        $video_url = esc_url($settings['youtube_link']);
    } elseif (!empty($settings['upload_video']['url'])) {
        $video_url = esc_url($settings['upload_video']['url']);
    }
} 
        ?>
        
        <?php if($settings['popup_video_selection'] === 'style-1'):?>
            <div class="gallery">
                <a href="<?php echo esc_url($video_url); ?>" data-fancybox="video-gallery">
                    <div class="benariz__popup-video">
                        <i class="ri-play-large-fill"></i>
                    </div>
                </a>
            </div>
        <?php elseif($settings['popup_video_selection'] === 'style-2'):?>
            <div class="play-button-main-wapper">
            <div class="play-button-wapper">
                <a href="<?php echo esc_url($video_url); ?>" data-fancybox="video-gallery">Play Video</a>
            </div>
            </div>
        <?php endif; ?>
        <?php
    }
}
$widgets_manager->register(new Benariz_Popup_Widget());
