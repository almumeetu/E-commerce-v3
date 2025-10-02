<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; 
}

class Benariz_Ajax_Product_Tabs_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'ajax_product_tabs';
    }

    public function get_title() {
        return __( 'NT Ajax Product Tabs', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Sub Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Discover the latest trends', 'nobo-core' ),
            ]
        );

        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Explore our exclusive collections & flow in style', 'nobo-core' ),
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label'   => __( 'Alignment', 'nobo-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'right',
                'options' => [
                    'left'  => __( 'Left', 'nobo-core' ),
                    'center' => __( 'Center', 'nobo-core' ),
                    'right' => __( 'Right', 'nobo-core' ),
                ],
            ]
        );
        $this->add_control(
            'content-layout',
            [
                'label'   => __( 'Content Layout', 'nobo-core' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'slider-view',
                'options' => [
                    'slider-view'  => __( 'Slider View', 'nobo-core' ),
                    'grid-view' => __( 'Grid View', 'nobo-core' ),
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

        // Number of items to show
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
            'title_style_section',
            [
                'label' => __( 'Title', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
                'label'=>__('Sub Title Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .section__title .sub__title',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
                'label'=>__('Title Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .section__title .main__title',
			]
		);
        $this->add_control(
			'sub_title_color',
			[
				'label' => esc_html__( 'Sub Title Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .section__title .sub__title' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .main__title' => 'color: {{VALUE}}',
				],
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
            'product_style_section',
            [
                'label' => __( 'Product', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'content-layout' => 'slider-view',
                ],
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_category_typography',
                'label'=>__('Category Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-content span',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_name_typography',
                'label'=>__('Name Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-content h6',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'old_price_typography',
                'label'=>__('Old Price Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-price .old__price',
			]
		);
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'product_price_typography',
                'label'=>__('Price Typography','nobo-core'),
				'selector' => '{{WRAPPER}} .featured__author .f__p-price .current__price',
			]
		);
        $this->add_control(
			'category_color',
			[
				'label' => esc_html__( 'Category Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-content span' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
			'name_color',
			[
				'label' => esc_html__( 'Category Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-content h6' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'old_price_color',
			[
				'label' => esc_html__( 'Old Price Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-price .old__price' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Old Price Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .featured__author .f__p-price .current__price' => 'color: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'button_style_section',
            [
                'label' => __( 'Button', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'content-layout' => 'slider-view',
                ],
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
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'normal_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i' => 'background: {{VALUE}};',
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
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay i:hover' => 'color: {{VALUE}};',
				],
			]
		);
        $this->add_control(
			'hover_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay:hover i:hover' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_tab();
        
        
        $this->end_controls_tabs();
        $this->end_controls_section();

        $this->start_controls_section(
            'bg_style_section',
            [
                'label' => __( 'Backgroud', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'content-layout' => 'slider-view',
                ],
            ]
        );
        $this->add_control(
			'product_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
        $this->start_controls_section(
            'bg_style_section_2',
            [
                'label' => __( 'Backgroud', 'nobo-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'content-layout' => 'slider-view',
                ],
            ]
        );
        $this->add_control(
			'overlay_bg_color',
			[
				'label' => esc_html__( 'Overlay Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .tab__area .tab__product .f__product-img .overlay' => 'background: {{VALUE}};',
				],
			]
		);
        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $default_tab = 0;
        $tab_levels = $settings['tab_labels'];
        $items_per_tab = $settings['items_per_tab'];
        $columns = $settings['columns'];
        $content_layout = ($settings['content-layout'] == 'grid-view') ? 'grid-view' : 'slider-view';

        $alignment = isset($settings['alignment']) ? $settings['alignment'] : 'right';
        ?>
        <section class="<?php echo ($content_layout == 'slider-view') ? 'tab__area': 'product__grid-view'; ?>">
         <div class="container-fluid">
            <div class="row">
                <?php if ($alignment === 'right'): ?>
                    <div class="col-xl-7 col-lg-12 col-md-12 col-12">
                        <div class="section__title">
                            <span class="sub__title">
                                <?php echo esc_attr($settings['sub_title']); ?>
                            </span>
                            <h2 class="main__title tab__title pb-50">
                            <?php echo esc_attr($settings['main_title']); ?>
                            </h2>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-12 col-md-12 col-12 p-relative">
                        <!-- Tab links -->
                        <div class="tab tab-right p-absolute">
                            <?php foreach ( $settings['tab_labels'] as $index => $tab ) : ?>
                                <button class="tablinks active tab-link active" data-tab="<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $tab['label'] ); ?></button>
                            <?php endforeach; ?>
                        </div>                        
                    </div>
                <?php elseif ($alignment === 'left'): ?>   
                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 left__content">
                        <div class="section__title">
                            <span class="sub__title">
                                <?php echo esc_attr($settings['sub_title']); ?>
                            </span>
                            <h2 class="main__title tab__title">
                            <?php echo esc_attr($settings['main_title']); ?>
                            </h2>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 left__content-tab">
                        <!-- Tab links -->
                        <div class="tab">
                            <?php foreach ( $settings['tab_labels'] as $index => $tab ) : ?>
                                <button class="tablinks active tab-link active" data-tab="<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $tab['label'] ); ?></button>
                            <?php endforeach; ?>
                        </div>                        
                    </div>
                <?php elseif ($alignment === 'center'): ?>   
                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 right__content">
                        <div class="section__title">
                            <span class="sub__title">
                                <?php echo esc_attr($settings['sub_title']); ?>
                            </span>
                            <h2 class="main__title tab__title">
                            <?php echo esc_attr($settings['main_title']); ?>
                            </h2>
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-12 right__content-tab">
                        <!-- Tab links -->
                        <div class="tab">
                            <?php foreach ( $settings['tab_labels'] as $index => $tab ) : ?>
                                <button class="tablinks active tab-link active" data-tab="<?php echo esc_attr( $index ); ?>"><?php echo esc_html( $tab['label'] ); ?></button>
                            <?php endforeach; ?>
                        </div>                        
                    </div>
                <?php endif ?>
            </div>
            <div class="ajax-product-tabs" data-tab_levels='<?php echo wp_json_encode( $tab_levels ); ?>' data-layout="<?php echo wp_json_encode( $content_layout ); ?>" data-items_per_tab="<?php echo esc_html( $items_per_tab ); ?>" data-columns="<?php echo esc_html( $columns ); ?>">
                <div class="tab-content">
                <!-- Default content to be replaced by AJAX -->
                    <div class="swiper-container sz-swiper-container">
                        <div class="swiper-wrapper">
                            <!-- Product slides will be injected here by AJAX -->
                        </div>
                        <!-- Add Pagination -->
                      
                        <!-- Add Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div>
                    <div class="loading">Loading...</div>
                </div>
            </div>
        </div>
        </section>
   

        <script type="text/javascript">
            (function($) {

                function initializeSwiper() {
                    if (typeof Swiper !== 'undefined') {
                        new Swiper('.sz-swiper-container', {
                            slidesPerView: <?php echo esc_js( $settings['columns'] ); ?>,
                            spaceBetween: 10,
                            navigation: {
                                nextEl: '.swiper-button-next',
                                prevEl: '.swiper-button-prev',
                            },
                        breakpoints: {
                        320: {
                            slidesPerView: 1,
                            spaceBetween: 10,
                        },
                        612: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                        },
                        
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 40,
                        },
                       }
                        });
                    }
                }

                function loadTabContent(tab) {
                    //var tab = $(this).data('tab');
                    var tabType = '<?php echo wp_json_encode( $settings['tab_labels'] ); ?>';
                    //console.log("tabType:", tabType);
                    var items = <?php echo esc_js( $settings['items_per_tab'] ); ?>;
                    var columns = <?php echo esc_js( $settings['columns'] ); ?>;
                    var layout = '<?php echo esc_js( $settings['content-layout'] ); ?>';

                    $.ajax({
                        url: '<?php echo wp_kses_post(admin_url( 'admin-ajax.php' )); ?>',
                        type: 'POST',
                        data: {
                            action: 'load_tab_content',
                            tab: tab,
                            tabType: tabType,
                            items: items,
                            columns: columns,
                            layout: layout,
                        },
                        success: function(response) {
                            $('.tab-content').html(response);
                            initializeSwiper(); 

                            // Reinitialize styles after AJAX
                            $('.list__color.product__variation-color').each(function() {
                                let borderColor = $(this).data('border-color');
                                let bgColor = $(this).find('.color-option').data('bg-color');
                                
                                $(this).css('border-color', borderColor);
                                $(this).find('.color-option').css('background-color', bgColor);
                            });
                        }
                    });
                }
                $(document).on('click', '.tab-link', function(e) {
                    e.preventDefault();
                    var tab = $(this).data('tab');
                    $('.tab-link').removeClass('active');
                    $(this).addClass('active');
                    loadTabContent(tab);
                });
                
                $(document).ready(function() {
                    // Color option click event
                    $(document).on('click', '.color-option', function(e) {
                        e.preventDefault();
                        var $this = $(this);

                        // Remove the active class from all color options
                        $this.closest('.color-options').find('.active__border').removeClass('active__border');
                        
                        // Add the active class to the clicked color option
                        $this.closest('li').addClass('active__border');
                    });
                });
                
                    // Load default tab content
                $('.tab [data-tab="0"]').trigger('click');
            })(jQuery);
        </script>

        <?php
    }
}
$widgets_manager->register( new Benariz_Ajax_Product_Tabs_Widget() );
