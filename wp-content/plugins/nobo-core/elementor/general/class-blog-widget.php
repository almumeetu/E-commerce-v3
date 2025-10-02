<?php
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;

class Benariz_Blog_Widget extends Benariz_Elementor_Widget_Base {
    public function get_name()
    {
        return "nt-blogs";
    }

    public function get_title()
    {
        return esc_html__("NT Blogs", "nobo-core");
    }
    public function get_categories()
    {
        return ["nt-elements", "general"];
    }

    public function get_icon()
    {
        return 'eicon-posts-ticker';
    }

    protected function _register_controls()
    {
        $this->start_controls_section(
            'blog_general_setting',
            [
                'label' => __('General', 'nobo-core'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'blog_layout_selection',
			[
				'label' => esc_html__( 'Select Layout', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'default' => 'layout-1',
				'options' => [
					'layout-1'  => esc_html__( 'Layout One', 'nobo-core' ),
					'layout-2' => esc_html__( 'Layout Two', 'nobo-core' ),
					'layout-3' => esc_html__( 'Layout Three', 'nobo-core' ),
					'layout-4' => esc_html__( 'Layout Four', 'nobo-core' ),
				],
			]
		);
        
        $this->add_control(
            'info_icon_color',
            [
                'label' => __('Icon Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v2-wrapper i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blog__v2-wrapper svg circle' => 'fill: {{VALUE}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->end_controls_section();
        // Style Section img
        $this->start_controls_section(
            'style_section_title',
            [
                'label' => __('blog image', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'border',
                'label'     => __('Border Image', 'nobo-core'),
                'selector'  => '{{WRAPPER}} .blog__img',
            ]
        );
        $this->add_control(
            'post_border_radius',
            [
                'label'      => __('Border Radius', 'nobo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .blog__img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'post_img_border_radius',
            [
                'label'      => __('image Border Radius', 'nobo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .blog__img img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'blog_img_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .blog__img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->end_controls_section();
        // Style Section for content
        $this->start_controls_section(
            'style_section_blog',
            [
                'label' => __('blog content', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'border_v4',
                'label'     => __('Border content', 'nobo-core'),
                'selector'  => '{{WRAPPER}} .blog__content',
            ]
        );
        $this->add_responsive_control(
            'blog_content_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors' => [
                    '{{WRAPPER}} .blog__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_control(
            'content_border_radius',
            [
                'label'      => __('Border Radius', 'nobo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em', 'rem', 'custom'],
                'selectors'  => [
                    '{{WRAPPER}} .blog__content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'style_section_title',
            [
                'label' => __('Title', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'title_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} h4' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blogimg__content-small h6, .blog__img .blogimg__content h6' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blog__v3-content .blog__title' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blog__v4 .blog__heading h4' => 'color: {{VALUE}};'
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} h4',
                'condition'    => [
                    'blog_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_v2_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v2-wrapper h6',
                'condition'    => [
                    'blog_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_v3_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v3-content .blog__title',
                'condition'    => [
                    'blog_layout_selection' => 'layout-3'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_v4_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v4 .blog__heading h4',
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_responsive_control(
            'title_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} h4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_responsive_control(
            'title_margin',
            [
                'label' => __('Margin', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'style_section_info',
            [
                'label' => __('Meta Info', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
            'info_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__author a' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .publish__details span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blog__v3 .blog__v3-wrapper .single__blog .blog__image .blog__v3-content .date__author .date p' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'meta_v4_icon_color',
            [
                'label' => __('Icon Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .blog__author i' => 'color: {{VALUE}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'info_v_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__author a',
                'condition'    => [
                    'blog_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'info_v2_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .publish__details span',
                'condition'    => [
                    'blog_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'info_v3_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v3 .blog__v3-wrapper .single__blog .blog__image .blog__v3-content .date__author .date p',
                'condition'    => [
                    'blog_layout_selection' => 'layout-3'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'info_v4_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v4 .blog__author',
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'style_v4_description',
            [
                'label' => __('Description', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_control(
            'description_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .benariz__blog-excerpt' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_v4_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v4 .benariz__blog-excerpt',
            ]
        );
        $this->end_controls_section();
        
        $this->start_controls_section(
            'style_section_link',
            [
                'label' => __('Link', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'blog_layout_selection' => [
                        'layout-2',
                        'layout-3',
                    ]
                ]
            ]
        );
        $this->add_control(
            'link_color',
            [
                'label' => __('Color', 'nobo-core'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v2-wrapper .simple__btn' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .blog__v3-content .simple__btn-v3' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'link_v2_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v2-wrapper .simple__btn',
                'condition'    => [
                    'blog_layout_selection' => 'layout-2'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'link_v3_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v3-content .simple__btn-v3',
                'condition'    => [
                    'blog_layout_selection' => 'layout-3'
                ]
            ]
        );
        $this->end_controls_section();

        // Style Section for Image
        $this->start_controls_section(
            'style_section_image',
            [
                'label' => __('Image', 'nobo-core'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'blog_layout_selection' => 'layout-1'
                ]
            ]
        );
        $this->add_responsive_control(
            'image_width',
            [
                'label' => __('Width', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500, 
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100, 
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .blog__img img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Height', 'nobo-core'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 500, 
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100, 
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .blog__img img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        $this->start_controls_section(
            'section_button_style',
            [
                'label' => __('Button', 'nobo-core'),
                'tab'   => Controls_Manager::TAB_STYLE,
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
                
            ]
        );
        $this->add_control(
            'button_text_color',
            [
                'label'     => __('Text Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .jewelry__btn' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_control(
            'button_text_hover_color',
            [
                'label'     => __('Text Hover Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .jewelry__btn:hover' => 'color: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'button_hover_bg_color',
            [
                'label'     => __('Hover Background Color', 'nobo-core'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .jewelry__btn::after' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'btn_v4_typography',
                'label' => __('Typography', 'nobo-core'),
                'selector' => '{{WRAPPER}} .blog__v4 .jewelry__btn',
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_responsive_control(
            'btn_v4_padding',
            [
                'label' => __('Padding', 'nobo-core'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .blog__v4 .jewelry__btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition'    => [
                    'blog_layout_selection' => 'layout-4'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'      => 'button_border',
                'label'     => __('Border', 'nobo-core'),
                'selector'  => '{{WRAPPER}} .blog__v4 .jewelry__btn',
            ]
        );
        $this->add_control(
            'button_border_radius',
            [
                'label'      => __('Border Radius', 'nobo-core'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .blog__v4 .jewelry__btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'button_text_decoration',
            [
                'label'   => __('Text Decoration', 'nobo-core'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'none'         => __('None', 'nobo-core'),
                    'underline'    => __('Underline', 'nobo-core'),
                    'overline'     => __('Overline', 'nobo-core'),
                    'line-through' => __('Line Through', 'nobo-core'),
                ],
                'default'   => 'none', // Default: No decoration
                'selectors' => [
                    '{{WRAPPER}} .medical-read-more' => 'text-decoration: {{VALUE}};',
                ],
            ]
        );
        $this->add_control(
            'card_icon_v4_visibility',
            [
                'label'        => esc_html__('Show Icon', 'nobo-core'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Show', 'nobo-core'),
                'label_off'    => esc_html__('Hide', 'nobo-core'),
                'return_value' => 'yes',
                'default'      => 'yes', 
                'condition'    => [
                    'blog_layout_selection' => 'layout-4',
                ],
            ]
        );
        $this->end_controls_section();
    }

    private function track_post_views($post_id)
    {
        $views = get_post_meta($post_id, 'views', true);
        return $views ? $views : '0';
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $show_icon = $settings['card_icon_v4_visibility'] === 'yes';
        $args = [
            'post_type' => 'post',
            'posts_per_page' => 3,
        ];
        $query = new WP_Query($args);

        if($settings['blog_layout_selection'] === 'layout-1') :
            if ($query->have_posts()): ?>
                <div class="blog__area">
                    <div class="container-fluid">
                        <div class="row">
                            <?php
                            $post_count = 0;
                            while ($query->have_posts()):
                                $query->the_post();
                                $post_count++;

                                $post_id = get_the_ID();
                                $view_counts = $this->track_post_views($post_id);

                                $word_count = str_word_count(wp_strip_all_tags(get_the_content()));
                                $reading_time = ceil($word_count / 200);
                                if ($post_count == 1): ?>
                                    <div class="col-xxl-6 col-xl-5 col-lg-12 col-md-12 col-12">
                                        <div class="blog-post blog-show">
                                            <div class="blog__img main__blog">
                                                <?php if (has_post_thumbnail()): ?>
                                                    <a href="<?php the_permalink(); ?>">
                                                        <img class="img-fluid" src="<?php echo esc_url(get_the_post_thumbnail_url(), 'medium'); ?>"
                                                            alt="<?php the_title_attribute(); ?>">
                                                    </a>

                                                <?php endif; ?>
                                            </div>
                                            <div class="blog__author">
                                                <div class="blog-meta">
                                                    <div class="date">
                                                        <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                                                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/blog/blog-icon/Vector.png"
                                                            alt="Author Icon" />
                                                            <span><?php echo get_the_date('j F, Y'); ?></span>
                                                        </a>
                                                    </div>
                                                    <div class="read-time">
                                                        <span><?php echo esc_attr($reading_time); ?>
                                                        min read</span>
                                                    </div>
                                                    <div class="author">
                                                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/blog/blog-icon/Ellipse.png" alt="Author Icon" />
                                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">By: <?php the_author(); ?></a>
                                                    </div>
                                                    <div class="blog__views">
                                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector@3x.png'); ?>"alt="blog-icon">
                                                        <span><?php echo esc_html($view_counts); ?> Views</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="<?php the_permalink(); ?>">
                                                <h4><?php the_title(); ?></h4>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-xl-7 col-lg-12 col-md-12 col-12">
                                        <div class="row ">
                                        <?php else: ?>
                                            <div class="col-xl-12 col-md-6">
                                                <div class="blog-post blog-hide d-flex mb-4">
                                                    <div class="row">
                                                        <div class="col-xl-6">
                                                            <div class="blog__img">
                                                                <?php if (has_post_thumbnail()): ?>
                                                                    <a href="<?php the_permalink(); ?>">
                                                                        <img class="img-fluid"
                                                                            src="<?php echo esc_url(get_the_post_thumbnail_url()); ?>"
                                                                            alt="<?php the_title_attribute(); ?>">
                                                                    </a>

                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <?php
                                                            $blog_title = substr(get_the_title(), 0, 71) . '..'; 
                                                            ?>
                                                            <div class="small__blog-author blog__author">
                                                                <a href="<?php the_permalink(); ?>">
                                                                    <h4><?php echo esc_html( $blog_title ); ?></h4>
                                                                </a>
                                                                <div class="blog__author">
                                                                    <div class="blog-meta">
                                                                        <div class="date">
                                                                            <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                                                                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/blog/blog-icon/Vector.png"
                                                                                alt="Author Icon" />
                                                                                <span><?php echo get_the_date('j F, Y'); ?></span>
                                                                            </a>
                                                                        </div>
                                                                        <div class="read-time">
                                                                            <span><?php echo esc_attr($reading_time); ?>
                                                                            min read</span>
                                                                        </div>
                                                                        <div class="author">
                                                                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/blog/blog-icon/Ellipse.png" alt="Author Icon" />
                                                                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">By: <?php the_author(); ?></a>
                                                                        </div>
                                                                        <div class="blog__views">
                                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector@3x.png'); ?>"alt="blog-icon">
                                                                            <span><?php echo esc_html($view_counts); ?> Views</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                <?php endif; ?>
                            <?php endwhile;
                                    wp_reset_postdata(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;
        elseif($settings['blog_layout_selection'] === 'layout-2') :?>
            <?php 
                $args = [
                    'post_type' => 'post',
                    'posts_per_page' => 1,
                ];
                $query = new WP_Query($args);
            ?>
            <div class="con">
                <div class="blog__v2-wrapper">
                    <div class="row">
                        <?php if ($query->have_posts()): ?>
                            <div class="col-xl-5 col-lg-6 col-md-12">
                                <?php while ($query->have_posts()): $query->the_post(); ?>
                                    <div class="blog__v2">
                                        <div class="blog__img">
                                            <a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(get_the_post_thumbnail_url(), 'medium'); ?>" alt="<?php the_title_attribute(); ?>"></a>
                                            <div class="blogimg__content">
                                                <div class="publish__details d-flex align-items-center">
                                                    <div class="date d-flex align-items-center">
                                                        <i class="ri-calendar-schedule-line"></i>
                                                        <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>"><span><?php echo get_the_date('j F, Y'); ?></span></a>
                                                    </div>
                                                    <div class="by__admin d-flex align-items-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8"
                                                            viewBox="0 0 8 8" fill="none">
                                                            <circle cx="4" cy="4" r="4"
                                                                transform="matrix(1.3176e-08 1 1 -1.07925e-08 0 0)"
                                                                fill="#A0A3A9" />
                                                        </svg>
                                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><span>By : <?php the_author(); ?></span></a>
                                                    </div>
                                                </div>
                                                <h6><a href="<?php the_permalink(); ?>"><?php echo esc_html(wp_trim_words(get_the_title(), 10, '...')); ?></a></h6>
                                                <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 10)) . '...'; ?></p>
                                                <a href="<?php the_permalink(); ?>" class="simple__btn">Read More</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                                <?php wp_reset_postdata(); ?>
                            </div>
                        <?php endif; ?>
                        <div class="col-xl-7 col-lg-6 col-md-12 right-small-blog">
                            <?php 
                                $args = [
                                    'post_type' => 'post',
                                    'offset'  => 1,
                                    'posts_per_page' => 2,
                                ];
                                $query = new WP_Query($args);
                            ?>
                            <?php if ($query->have_posts()): ?>
                                <?php while ($query->have_posts()): $query->the_post(); ?>
                                    <div class="small__blog mb-30">
                                        <div class="row">
                                            <div class="col-xl-5 col-lg-12 col-md-4 ">
                                                <div class="blog__img blog__right">
                                                <a href="<?php the_permalink(); ?>"><img src="<?php echo esc_url(get_the_post_thumbnail_url(), 'medium'); ?>" alt="<?php the_title_attribute(); ?>"></a>
                                                </div>
                                            </div>
                                            <div class="col-xl-7 col-lg-12 col-md-8 ">
                                                <div class="blogimg__content-small">
                                                    <div class="publish__details d-flex">
                                                        <div class="date d-flex align-items-center">
                                                            <i class="ri-calendar-schedule-line"></i>
                                                            <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>"><span><?php echo get_the_date('j F, Y'); ?></span></a>
                                                        </div>
                                                        <div class="by__admin d-flex align-items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8"
                                                                viewBox="0 0 8 8" fill="none">
                                                                <circle cx="4" cy="4" r="4"
                                                                    transform="matrix(1.3176e-08 1 1 -1.07925e-08 0 0)"
                                                                    fill="#A0A3A9" />
                                                            </svg>
                                                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><span>By : <?php the_author(); ?></span></a>
                                                        </div>
                                                    </div>
                                                    <h6><a href="<?php the_permalink(); ?>"><?php echo esc_html(wp_trim_words( get_the_title(),12, '...' )); ?></a></h6>
                                                    <a href="<?php the_permalink(); ?>" class="simple__btn">Read More</a>
                                                </div>
                                            </div>
                                        </div>    
                                    </div>
                                <?php endwhile; ?>
                                <?php wp_reset_postdata(); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif($settings['blog_layout_selection'] === 'layout-3') : ?>
            <section class="blog__v3">
                <div class="container-fluid">
                    <?php 
                        $args = [
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                        ];
                        $query = new WP_Query($args);
                        if ($query->have_posts()):
                    ?>
                    <div class="blog__v3-wrapper">
                        <div class="row">
                            <?php while ($query->have_posts()): $query->the_post(); ?>
                            <div class="col-xl-4 col-lg-6 col-md-12 col-12 mb-30">
                                <div class="single__blog">
                                    <div class="blog__image">
                                        <a href="<?php the_permalink(); ?>">
                                            <img src="<?php echo esc_url(get_the_post_thumbnail_url(), 'full'); ?>" alt="<?php the_title_attribute(); ?>">
                                        </a>
                                        <div class="blog__v3-content">
                                            <div class="date__author d-flex">
                                                <div class="date d-flex meta-info">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <path d="M7.80952 5.52381V4H9.33333V5.52381H13.9048V4H15.4286V5.52381H18.4762C18.897 5.52381 19.2381 5.86493 19.2381 6.28571V10.0952H17.7143V7.04762H15.4286V8.57143H13.9048V7.04762H9.33333V8.57143H7.80952V7.04762H5.52381V17.7143H10.0952V19.2381H4.7619C4.34112 19.2381 4 18.897 4 18.4762V6.28571C4 5.86493 4.34112 5.52381 4.7619 5.52381H7.80952ZM15.4286 12.381C13.7454 12.381 12.381 13.7454 12.381 15.4286C12.381 17.1117 13.7454 18.4762 15.4286 18.4762C17.1117 18.4762 18.4762 17.1117 18.4762 15.4286C18.4762 13.7454 17.1117 12.381 15.4286 12.381ZM10.8571 15.4286C10.8571 12.9038 12.9038 10.8571 15.4286 10.8571C17.9533 10.8571 20 12.9038 20 15.4286C20 17.9533 17.9533 20 15.4286 20C12.9038 20 10.8571 17.9533 10.8571 15.4286ZM14.6667 13.1429V15.7442L16.4136 17.4911L17.4911 16.4136L16.1905 15.113V13.1429H14.6667Z" fill="#70747D"/>
                                                    </svg>
                                                    <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>"><p><?php echo get_the_date('j F, Y'); ?></p></a>
                                                </div>
                                                <div class="author meta-info date">
                                                    <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>"><p>By: <?php the_author(); ?></p></a>
                                                </div>
                                            </div>
                                            <h5 class="blog__title">
                                                <a href="<?php the_permalink(); ?>"><?php echo esc_html(wp_trim_words(get_the_title(), 9, '..')); ?></a>
                                            </h5>
                                            <a href="<?php the_permalink(); ?>" class="simple__btn simple__btn-v3" ><?php echo esc_html__('Read More', 'nobo-core'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php elseif($settings['blog_layout_selection'] === 'layout-4') : ?>
            <section class="blog__v4">
                <div class="container-fluid">
                    <?php 
                        $args = [
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                        ];
                        $query = new WP_Query($args);
                        if ($query->have_posts()):
                    ?>
                    <div class="blog__v4-wrapper">
                        <div class="row">
                            <?php while ($query->have_posts()): $query->the_post(); ?>
                                <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 mb-30 medical-v4">
                                    <article class="single__blog">
                                        <div class="single__blog-wrapper">
                                            <div class="blog__img">
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php if (has_post_thumbnail()) : ?>
                                                        <?php the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => esc_attr(get_the_title()))); ?>
                                                    <?php else : ?>
                                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/default-image.png'); ?>" class="img-fluid" alt="<?php esc_attr_e('default image', 'benariz'); ?>">
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                            <div class="blog__content">
                                                <div class="blog__author d-flex">
                                                    <div class="blog__author-left">
                                                        <i class="ri-calendar-schedule-line"></i>
                                                        <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                                                            <span><?php echo esc_html(get_the_date()); ?></span>
                                                        </a>
                                                    </div>
                                                    <div class="blog__author-right">
                                                        <i class="ri-user-line"></i>
                                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                            <span><?php esc_html_e('By:', 'benariz'); ?> <?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="blog__heading">
                                                    <a href="<?php the_permalink(); ?>">
                                                        <h4><?php echo esc_html(wp_trim_words(get_the_title(), 10)); ?></h4>
                                                    </a>
                                                </div>
                                                <div class="benariz__blog-excerpt">
                                                    <?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?>
                                                </div>
                                                <div class="jewelry__btn">
                                                    <div class="btn__wrapper">
                                                        <a href="<?php the_permalink(); ?>" class="medical-read-more"><?php esc_html_e('Read More', 'benariz'); ?></a>
                                                        <?php if ($show_icon) : ?>
                                                            <i class="ri-arrow-right-up-line"></i>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; 
    }

}
$widgets_manager->register(new Benariz_Blog_Widget());