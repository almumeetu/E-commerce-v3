<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class Benariz_Image_Carousel extends Benariz_Elementor_Widget_Base {
    public function get_name() {
        return "nt-image-carousel";
    }

    public function get_title() {
        return esc_html__("NT Image Carousel", "nobo-core");
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    protected function register_controls() {
        // Carousel Settings
        $this->start_controls_section(
            'carousel_settings',
            [
                'label' => __('Carousel Settings', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'slides_per_view',
            [
                'label' => __('Slides Per View', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3,
                'min' => 1,
                'max' => 10,
                'description' => __('Set the number of slides visible at a time.', 'nobo-core'),
            ]
        );

        $this->add_control(
            'autoplay_delay',
            [
                'label' => __('Autoplay Delay (ms)', 'nobo-core'),
                'type' => Controls_Manager::NUMBER,
                'default' => 1000,
                'min' => 0,
                'description' => __('Set the delay for autoplay in milliseconds.', 'nobo-core'),
            ]
        );

        $this->add_control(
            'carousel_images',
            [
                'label' => __('Carousel Images', 'nobo-core'),
                'type' => Controls_Manager::GALLERY,
                'description' => __('Add images from the media library.', 'nobo-core'),
            ]
        );
        $this->add_control(
            'space_between_slides',
            [
                'label' => __('Space Between Images', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                ],
                'default' => ['size' => 30],
                'description' => __('Set the space between carousel images.', 'nobo-core'),
            ]
        );
        

        $this->end_controls_section();

        // Navigation Section
        $this->start_controls_section(
            'navigation_section',
            [
                'label' => __('Navigation', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'show_navigation',
            [
                'label' => __('Show Navigation Arrows', 'nobo-core'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'nobo-core'),
                'label_off' => __('Hide', 'nobo-core'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Image Style Section
        $this->start_controls_section(
            'image_style_section',
            [
                'label' => __('Image Style', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'label' => __('Image Border', 'nobo-core'),
                'selector' => '{{WRAPPER}} .carousel-image',
            ]
        );

        $this->add_control(
            'image_border_radius',
            [
                'label' => __('Border Radius', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => ['min' => 0, 'max' => 100],
                    '%' => ['min' => 0, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .carousel-image' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $slides_per_view = $settings['slides_per_view'];
        $auto_play = $settings['autoplay_delay'];
        $images = $settings['carousel_images'];
        $space_between_slides = $settings['space_between_slides']['size'];


        if (!empty($images)) : ?>
            <div class="benariz__image-carousel" data-auto_play="<?php echo esc_attr($auto_play); ?>"
                data-slides_per_view="<?php echo esc_attr($slides_per_view); ?>"
                data-space_between="<?php echo esc_attr($space_between_slides); ?>">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <?php foreach ($images as $image): ?>
                            <div class="swiper-slide">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="" class="carousel-image">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Navigation Arrows -->
                    <?php if ($settings['show_navigation'] === 'yes'): ?>
                        <div class="benariz__carousel-btn">
                            <div class="swiper-button-next">
                                <i class="fa-light fa-arrow-right"></i>
                            </div>
                            <div class="swiper-button-prev">
                                <i class="fa-light fa-arrow-left"></i>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif;
    }



    

}
$widgets_manager->register(new Benariz_Image_Carousel());

