<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

class Benariz_Special_Day_Offer extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'special-day-offer';
    }

    public function get_title() {
        return __( 'NT Special Offer', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-woo-cart';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content Area', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'thumbnail_image',
            [
                'label' => __( 'Thumbnail Image', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/assets/img/tab-image.jpeg',
                ],
            ]
        );
        $this->add_control(
            'sub_title'
            ,array(
                'label'         => esc_html__( 'Sub Title', 'nobo-core' )
                ,'type'         => \Elementor\Controls_Manager::TEXT
                ,'default'      => esc_html__('Holyday Offer','nobo-core')
            )
        );
        $this->add_control(
            'main_title'
            ,array(
                'label'         => esc_html__( 'Title', 'nobo-core' )
                ,'type'         => \Elementor\Controls_Manager::TEXT
                ,'default'      => esc_html__('Holiday Gift Collection','nobo-core')
            )
        );
        $this->add_control(
            'description'
            ,array(
                'label'         => esc_html__( 'Title', 'nobo-core' )
                ,'type'         => \Elementor\Controls_Manager::TEXTAREA
                ,'default'      => esc_html__('Step into a world of elegance and timeless beauty at our jewelry store, where every piece is crafted to perfection. From dazzling diamond rings to exquisite gold.','nobo-core')
            )
        );
        $this->add_control(
            'button_text'
            ,array(
                'label'         => esc_html__( 'Button Text', 'nobo-core' )
                ,'type'         => \Elementor\Controls_Manager::TEXT
                ,'default'      => esc_html__('See All Collection','nobo-core')
            )
        );
        $this->add_control(
            'show_product_tab',
            [
                'label' => esc_html__( 'Show Product Tab', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'On', 'nobo-core' ),
                'label_off' => esc_html__( 'Off', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'tab_section',
            [
                'label' => __( 'Tab Area', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'show_product_tab' => 'yes',
                ],
            ]
        );
        // Tab Labels
        $this->add_control(
            'tab_labels',
            [
                'label' => __( 'Tab Labels', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'label',
                        'label' => __( 'Label', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => __( 'Tab Label', 'nobo-core' ),
                    ],
                    [
                        'name'          =>'parent_category'
                        ,'label' 		=> esc_html__( 'Select Category', 'nobo-core' )
                        ,'type' 		=> 'ts_autocomplete'
                        ,'default' 		=> array()
                        ,'options'		=> array()
                        ,'autocomplete'	=> array(
                            'type'		=> 'taxonomy'
                            ,'name'		=> 'product_cat'
                        )
                        ,'multiple' 	=> false
                        ,'sortable' 	=> false
                        ,'label_block' 	=> true
                        ,'description' 	=> esc_html__( 'Get direct children of this category', 'nobo-core' )
                    ],
                    [
                        'name' => 'product_type',
                        'label' => __( 'Product Type', 'nobo-core' ),
                        'type' => \Elementor\Controls_Manager::SELECT,
                        'options' => [
                            'new_arrivals' => __( 'New Arrivals', 'nobo-core' ),
                            'top_rated'    => __( 'Top Rated', 'nobo-core' ),
                            'on_sale'      => __( 'On Sale', 'nobo-core' ),
                            'best_selling' => __( 'Best Selling', 'nobo-core' ),
                        ],
                        'default' => 'new_arrivals',
                    ],
                ],
                'default' => [
                    [
                        'label' => __( 'New Arrivals', 'nobo-core' ),
                        'product_type' => 'new_arrivals',
                    ],
                    [
                        'label' => __( 'Top Rated', 'nobo-core' ),
                        'product_type' => 'top_rated',
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );
        $this->add_control(
            'items_per_tab',
            [
                'label' => __( 'Items Per Tab', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 12,
            ]
        );

        // Number of columns
        $this->add_control(
            'columns',
            [
                'label' => __( 'Columns', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 4,
                'min' => 1,
                'max' => 6,
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => __( 'Slider Settings', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                'condition' => [
                    'show_product_tab' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'auto_play',
            [
                'label' => __( 'Autoplay', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __( 'Loop', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'navigation_control',
            [
                'label' => __( 'Navigation Dot', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'nobo-core' ),
                'label_off' => __( 'No', 'nobo-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'typography_section',
            [
                'label' => __( 'Typography', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'sub_heading_typography',
                'label'=>__('Sub Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .special__day-offer .sub__title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
                'label'=>__('Heading','nobo-core'),
				'selector' => '{{WRAPPER}} .special__day-offer h2.main__title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
                'label'=>__('Description','nobo-core'),
				'selector' => '{{WRAPPER}} .special__day-offer .special__day-wrapper .tab__right-area p',
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'color_section',
            [
                'label' => __( 'Color', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'sub_heading_color',
			[
				'label' => esc_html__( 'Sub Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .sub__title' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'heading_color',
			[
				'label' => esc_html__( 'Heading Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .main__title' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'descriptin_color',
			[
				'label' => esc_html__( 'Description Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .special__day-wrapper .tab__right-area p' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'tab_hover_color',
			[
				'label' => esc_html__( 'Tab Hover Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer ul .nav-link.active' => 'color: {{VALUE}};',
					'{{WRAPPER}} .special__day-offer ul .nav-link.active::after' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'button_section',
            [
                'label' => __( 'Explore Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'selector' => '{{WRAPPER}} .special__day-offer .jewelry__btn',
			]
		);
        $this->start_controls_tabs(
            'style_tabs'
        );
        
        $this->start_controls_tab(
            'style_normal_tab',
            [
                'label' => esc_html__( 'Normal', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'normal_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .jewelry__btn' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'normal_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .jewelry__btn' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        $this->start_controls_tab(
            'style_hover_tab',
            [
                'label' => esc_html__( 'Hover', 'nobo-core' ),
            ]
        );
        $this->add_control(
			'hover_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .jewelry__btn:hover' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .special__day-offer .jewelry__btn:hover::after' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        $this->end_controls_section();
    }
    protected function render() {
        $settings = $this->get_settings_for_display();
        $thumbnail_image = $settings['thumbnail_image'];
        $sub_title = $settings['sub_title'];
        $main_title = $settings['main_title'];
        $descrption = $settings['description'];
        $button_text = $settings['button_text'];
        $default_tab = 0;
        $tab_levels = $settings['tab_labels'];
        $items_per_tab = $settings['items_per_tab'];
        $columns = $settings['columns'];
        $padding_class = $settings['show_product_tab'] === 'yes' ? '' : 'remove-padding';
        
        ?>
        <section class="special__day-offer">
            <div class="container-fluid">
                <div class="special__day-wrapper <?php echo esc_attr( $padding_class ); ?>">
                    <div class="row offer-content">
                        <div class="col-xl-4 col-lg-5 col-md-6">
                            <div class="img-wrapper">
                                <img src="<?php echo esc_url( $thumbnail_image['url'] ); ?>" alt="">
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-7 col-md-6">
                            <div class="tab__right-area">
                                <div class="section__title-tab">
                                    <span class="sub__title"><?php echo esc_html( $sub_title ); ?></span>
                                    <h2 class="main__title"><?php echo esc_html( $main_title ); ?></h2>
                                </div>
                                <div class="description-wrapper">
                                    <p><?php echo esc_html( $descrption ); ?></p>
                                </div>
                                <div class="buttom__wrapper">
                                    <a href="" class="jewelry__btn"><?php echo esc_html( $button_text ); ?><i class="ri-arrow-right-up-line"></i></a>
                                </div>
                                <?php if ( $settings['show_product_tab'] === 'yes' ) : ?>
                                <div class="nav-button-wrapper">
                                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                        <?php foreach ( $settings['tab_labels'] as $index => $tab ) : ?>
                                        <li class="nav-item" role="presentation">
                                        <button class="tablinks tab-link nav-link <?php echo ($index===0) ? 'active' : '' ; ?>" data-tab="<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $tab['label'] ); ?></button>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if ( $settings['show_product_tab'] === 'yes' ) : ?>
                    <div class="product__tab-carosel">
                        <div class="ajax-product-tabs" data-tab_levels='<?php echo wp_json_encode( $tab_levels ); ?>' data-items_per_tab="<?php echo esc_html( $items_per_tab ); ?>" data-columns="<?php echo esc_html( $columns ); ?>">
                            <!-- Default content to be replaced by AJAX -->
                            <div class="tab-content">
                                <!-- Product slides will be injected here by AJAX -->
                                <div class="loading">Loading...</div>
                            </div>                    
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
            </div>
            
        </section>
   

        <script type="text/javascript">
            (function($) {

                function initializeTabSwiper() {
                    var attribute = $('.ajax-product-tabs');
                    var column = attribute.data('columns');
                    var loop = '<?php echo esc_js( $settings['loop'] ); ?>';
                    var auto_play = '<?php echo esc_js( $settings['auto_play'] ); ?>';
                    var navigation_control = '<?php echo esc_js( $settings['navigation_control'] ); ?>';
                    
                    var enableLoop = loop === 'yes' ? true : false;
                    var enableAutoPlay = auto_play === 'yes' ? true : false;
                    var enableNavigationControl = navigation_control === 'yes' ? true : false;

                    if (typeof Swiper !== 'undefined') {
                        new Swiper('.content__slider', {
                        // slidesPerView: 3,
                        spaceBetween: 20,
                        loop: enableLoop,
                        speed: 600,
                        easing: 'ease-out', 
                        autoplay: (enableAutoPlay) ? {
                            delay: 3000,
                            disableOnInteraction: false
                        } : false,
                        pagination: (enableNavigationControl) ? {
                            el: document.querySelector('.content__slider .swiper-pagination'), 
                            clickable: true,
                        } : false,
                        breakpoints: {
                            1050: {
                            slidesPerView: column,  
                            spaceBetween: 20,  
                            },
                            768: {
                            slidesPerView: 2,  
                            spaceBetween: 20,  
                            },
                        },
                    });
                    }
                }

                function loadTabSpecialContent(tab) {
                    // var tab = $(this).data('tab');
                    var tabType = '<?php echo wp_json_encode( $settings['tab_labels'] ); ?>';
                    // console.log("tabType:", tabType);
                    var items = <?php echo esc_js( $settings['items_per_tab'] ); ?>;
                    var columns = <?php echo esc_js( $settings['columns'] ); ?>;

                    $.ajax({
                        url: '<?php echo wp_kses_post(admin_url( 'admin-ajax.php' )); ?>',
                        type: 'POST',
                        data: {
                            action: 'load_special_offer_tab_content',
                            tab: tab,
                            tabType: tabType,
                            items: items,
                            columns: columns
                        },
                        success: function(response) {
                            $('.tab-content').html(response);
                            initializeTabSwiper(); 
                        }
                    });
                }
                $(document).on('click', '.tab-link', function(e) {
                    e.preventDefault();
                    var tab = $(this).data('tab');
                    $('.tab-link').removeClass('active');
                    $(this).addClass('active');
                    loadTabSpecialContent(tab);
                });
                $('.tablinks.active').trigger('click');
            })(jQuery);
        </script>

        <?php
    }
}
$widgets_manager->register( new Benariz_Special_Day_Offer() );
?>