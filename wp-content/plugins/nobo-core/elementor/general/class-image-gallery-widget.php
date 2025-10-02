<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

class Benariz_Image_Gallery_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_image_gallery_widget';
    }

    public function get_title() {
        return __( 'NT Image Gallery', 'nobo-core' );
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

        // Start content tab
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'image_gallery',
            [
                'label' => __( 'Add Images', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
            ]
        );

        // Add control for captions
        $this->add_control(
            'show_captions',
            [
                'label' => __( 'Show Captions', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        // Add control for columns
        $this->add_control(
            'columns',
            [
                'label' => __( 'Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '6' => __( '6 Columns', 'nobo-core' ),
                    '4' => __( '4 Columns', 'nobo-core' ),
                    '3' => __( '3 Columns', 'nobo-core' ),
                    '2' => __( '2 Columns', 'nobo-core' ),
                    '1' => __( '1 Column', 'nobo-core' ),
                ],
            ]
        );


        $this->add_control(
            'image_size',
            [
                'label' => __( 'Image Size', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'full',
                'options' => [
                    'thumbnail' => __( 'Thumbnail', 'nobo-core' ),
                    'medium'    => __( 'Medium', 'nobo-core' ),
                    'large'     => __( 'Large', 'nobo-core' ),
                    'full'      => __( 'Full', 'nobo-core' ),
                    'custom'    => __( 'Custom', 'nobo-core' ),
                ],
            ]
        );

        // Custom Width
        $this->add_control(
            'custom_width',
            [
                'label' => __( 'Custom Width (px)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 2000,
                'default' => 600,
                'condition' => [
                    'image_size' => 'custom',
                ],
            ]
        );

        // Custom Height
        $this->add_control(
            'custom_height',
            [
                'label' => __( 'Custom Height (px)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 2000,
                'default' => 400,
                'condition' => [
                    'image_size' => 'custom',
                ],
            ]
        );

        // End content tab
        $this->end_controls_section();

        //=========================================
        //====== Start the styles section==========
        //=========================================

        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Image', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Add border control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'border',
                'selector' => '{{WRAPPER}} .grid-item img',
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => __( 'Border Radius', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .grid-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_spacing',
            [
                'label' => __( 'Spacing (Margin)', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .grid-item' => 'margin-bottom: {{SIZE}}{{UNIT}};',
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
    
        if (!empty($settings['image_gallery'])) {
            $col_class = 'col-xxl-' . (12 / $settings['columns']) . ' col-xl-' . (12 / $settings['columns']) . ' col-md-' . (12 / $settings['columns']) . ' col-sm-6';
            ?>
            <section class="image__gallery">
                <div class="container-fluid">
                    <div class="row popup-gallery">
                        <?php foreach ($settings['image_gallery'] as $image) :
                            if ($settings['image_size'] === 'custom') {
                                $image_url = wp_get_attachment_image_url($image['id'], 'full');
                                $custom_width = $settings['custom_width'] . 'px';
                                $custom_height = $settings['custom_height'] . 'px';
                                $img_style = 'width: ' . esc_attr($custom_width) . '; height: ' . esc_attr($custom_height) . ';';
                            } else {
                                $image_url = wp_get_attachment_image_url($image['id'], $settings['image_size']);
                                $img_style = '';
                            }
                             
                             $caption = wp_get_attachment_caption( $image['id'] );
                             ?>
                            <div class="<?php echo esc_attr($col_class); ?> popup-item mb-25">
                                    <a href="<?php echo esc_url($image_url); ?>" rel="lightbox">
                                        <img src="<?php echo esc_url($image_url); ?>" class="img-fluid" style="<?php echo esc_url($img_style); ?>">
                                    </a>
                                    <?php  if ( $settings['show_captions'] === 'yes' && !empty($caption) ) : ?>
                                            <p class="image-caption"><?php echo esc_html( $caption ); ?></p>
                                    <?php endif; ?> 
                            </div>

                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php }
    }
}

// Register the widget
$widgets_manager->register(new Benariz_Image_Gallery_Widget());
