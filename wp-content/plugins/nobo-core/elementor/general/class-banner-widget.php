<?php
use Elementor\Controls_Manager;
use Elementor\Repeater;

class Benariz_Elementor_Widget_Banner extends Benariz_Elementor_Widget_Base {
	public function get_name(){
        return 'ts-banner';
    }
	
	public function get_title(){
        return esc_html__( 'NT Banner', 'nobo-core' );
    }
	
	public function get_categories(){
        return array( 'nt-elements', 'general' );
    }
	
	public function get_icon(){
		return 'eicon-image';
	}
	
	protected function register_controls(){
		
		$this->start_controls_section(
            'banner_img'
            ,array(
                'label' 	=> esc_html__( 'Banner Image', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		$this->add_control(
			'left_image',
			[
				'label' => esc_html__( 'Left Image', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => get_template_directory_uri().'/assets/img/v-2/banner/banner-left.png',
				],
			]
		);
		$this->add_control(
			'center_image',
			[
				'label' => esc_html__( 'Center Image', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => get_template_directory_uri().'/assets/img/v-2/banner/banner-middle.png',
				],
			]
		);
		$this->add_control(
			'right_image',
			[
				'label' => esc_html__( 'Right Image', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => get_template_directory_uri().'/assets/img/v-2/banner/banner-right.png',
				],
			]
		);
		$this->end_controls_section();

		$this->start_controls_section(
            'section_heading'
            ,array(
                'label' 	=> esc_html__( 'Heading', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		
		$this->add_control(
            'st_heading_title'
            ,array(
                'label' 		=> esc_html__( 'First Heading', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> 'Explore Our Brand'		
                ,'description' 	=> ''
				,'rows'    => 3
            )
        );
		$this->add_control(
            'nd_heading_title'
            ,array(
                'label' 		=> esc_html__( 'Second Heading', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> 'New Collection'		
                ,'description' 	=> ''
				,'rows'    => 3
            )
        );
		$this->end_controls_section();
		$this->start_controls_section(
            'section_button'
            ,array(
                'label' 	=> esc_html__( 'Button', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		$this->add_control(
            'button_text'
            ,array(
                'label' 		=> esc_html__( 'Label', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXT
                ,'default' 		=> 'Shop Now'		
                ,'description' 	=> ''
            )
        );
		$this->add_control(
			'button_url',
			[
				'label' => esc_html__( 'URL', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::URL,
				'options' => [ 'url', 'is_external', 'nofollow' ],
				'default' => [
					'url' => '#',
					'is_external' => true,
					'nofollow' => true,
				],
				'label_block' => true,
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_description'
            ,array(
                'label' 	=> esc_html__( 'Top Description', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );

		$this->add_control(
            'description'
            ,array(
                'label' 		=> esc_html__( 'Content', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere.'		
                ,'description' 	=> ''
            )
        );					
		$this->end_controls_section();
		
		$this->start_controls_section(
            'section_play_sbutton'
            ,array(
                'label' 	=> esc_html__( 'Play Button', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		$this->add_control(
			'play_bg_image',
			[
				'label' => esc_html__( 'Background Image', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				'default' => [
					'url' => get_template_directory_uri().'/assets/img/v-2/banner/banner-small.png',
				],
			]
		);
		$this->add_control(
            'bottom_description'
            ,array(
                'label' 		=> esc_html__( 'Description', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> 'See the latest Fashion Trends are embracing bold expressions & sustainable choices.'		
                ,'description' 	=> ''
            )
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
		
		$this->start_controls_section(
            'section_social_link'
            ,array(
                'label' 	=> esc_html__( 'Social Link', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		$repeater = new Repeater();
		$repeater->add_control(
            'social_list',
            [
                'label' => __( 'Social', 'nobo-core' ),
                'type' => Controls_Manager::TEXT,
                'default' => 'facebook', 
            ]
        );
		$repeater->add_control(
            'social_link',
            [
                'label' => __( 'Link', 'nobo-core' ),
                'type' => Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'nobo-core' ),
                'label_block' => true,
                'default' => [
                    'url' => 'https://facebook.com', 
                ],
            ]
        );
		$this->add_control(
            'social_links',
            [
                'label' => __( 'Social Links', 'nobo-core' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ social_list }}}', 
                'default' => [
                    [
                        'social_list' => 'Facebook', 
                        'social_link' => [
                            'url' => 'https://facebook.com', 
                        ],
                    ],
                    [
                        'social_list' => 'X',
                        'social_link' => [
                            'url' => 'https://twitter.com',
                        ],
                    ],
                    [
                        'social_list' => 'Instagram',
                        'social_link' => [
                            'url' => 'https://instagram.com',
                        ],
                    ],
                    [
                        'social_list' => 'Pinterest ',
                        'social_link' => [
                            'url' => 'https://linkedin.com',
                        ],
                    ],
                    [
                        'social_list' => 'LinkedIn',
                        'social_link' => [
                            'url' => 'https://youtube.com',
                        ],
                    ],
                ],
            ]
        );
		$this->end_controls_section();
		$this->start_controls_section(
            'section_bg'
            ,array(
                'label' 	=> esc_html__( 'Background', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'section_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_first_heading'
            ,array(
                'label' 	=> esc_html__( 'First Heading', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'heading_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title h1' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title h1',
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_second_heading'
            ,array(
                'label' 	=> esc_html__( 'Second Heading', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'heading_second_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .text-stroke' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'heading_second_stroke_color',
			[
				'label' => esc_html__( 'Strock Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .text-stroke' => '-webkit-text-stroke-color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'heading_second_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .text-stroke',
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_button_style'
            ,array(
                'label' 	=> esc_html__( 'Button', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'button_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .simple__btnn' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'button_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .simple__btnn',
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_description_style'
            ,array(
                'label' 	=> esc_html__( 'Description', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'description_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .banner__bottom p' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'description_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .banner__bottom p',
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_play_btn_style'
            ,array(
                'label' 	=> esc_html__( 'Play Button', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'play_btn_text_color',
			[
				'label' => esc_html__( 'Text Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .left__img .sort__videos-wrapper .videoss p' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_control(
			'play_icon_text_color',
			[
				'label' => esc_html__( 'Icon Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .left__img .sort__videos-wrapper .videoss .overlay__videoss i' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'play_btn_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .left__img .sort__videos-wrapper .videoss p',
			]
		);
		$this->add_control(
			'play_btn_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .left__img .sort__videos-wrapper' => 'background-color: {{VALUE}}',
				],
			]
		);
		$this->end_controls_section();
		$this->start_controls_section(
            'section_social_style'
            ,array(
                'label' 	=> esc_html__( 'Social', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );
		$this->add_control(
			'social_text_color',
			[
				'label' => esc_html__( 'Color', 'nobo-core' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .banner2__social ul li a' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'social_typography',
				'label'=> esc_html('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .banner__v2 .banner__wrapper .middle__title .banner2__social ul li a',
			]
		);
		$this->end_controls_section();
	}
	
	protected function render(){
		$settings = $this->get_settings_for_display();

		$left_image = isset($settings['left_image']) ? $settings['left_image'] : '';
		$center_image = isset($settings['center_image']) ? $settings['center_image'] : '';
		$right_image = isset($settings['right_image']) ? $settings['right_image']: '';
		$play_bg_image = isset($settings['play_bg_image']) ? $settings['play_bg_image']: '';

		if ($settings['video_type'] == 'youtube') {
            $video_url = esc_url(isset($settings['youtube_link']) ? $settings['youtube_link'] : '');
        } else {
            $video_url = esc_url(isset($settings['upload_video']['url']) ? $settings['upload_video']['url'] : '');
        }
		
		$default = array(
			'banner_bg'							=> array( 'id' => '', 'url' => '' )
			,'st_heading_title'					=> 'Explore Our Brand'
			,'nd_heading_title'					=> 'New Collection'
			,'button_text'						=> 'button_text'
			,'button_url' 						=> array( 'url' => '#', 'is_external' => true, 'nofollow' => true )
			,'description'						=> 'Shop our selection of luxury t-shirts and polo shirts, the ultimate casual garments. We offer exclusive fabrics in cashmere.'
			,'b_description'					=> 'See the latest Fashion Trends are embracing bold expressions & sustainable choices.'
			,'h_align'							=> ''
			,'show_as_label'					=> false
			,'style_effect'						=> 'eff-zoom-in'
		);
		
		$settings = wp_parse_args( $settings, $default );
		//var_dump($settings);
		
		extract( $settings );
		// var_dump($link);
		// die();
		
		
		$classes = array();
		$classes[] = $style_effect;
		
		$allow_tags = array(
			'a'			=> array('href' => array(),'title' => array(),'style' => array())
			,'span'		=> array('class' => array(),'style' => array())
			,'div'		=> array('class' => array(),'style' => array())
			,'strong'	=> array('class' => array(),'style' => array())
			,'em'		=> array('class' => array(),'style' => array())
			,'br'		=> array('class' => array(),'style' => array())
		);
		?>
		<!-- For desktop Screen-->
		<div class="banner__v2 desktop-screen-banner">
            <div class="banner__wrapper d-flex p-relative">
                <div class="left__img">
                    <div class="">
                        <img src="<?php echo esc_url($left_image['url']); ?>" alt="banner img">
                        <div class="sort__videos-wrapper p-absolute">
                            <div class="videoss d-flex align-items-center">
                                <div class="overlay__videoss p-relative">
									<?php if($play_bg_image): ?>
                                    <img src="<?php echo esc_url($play_bg_image['url']) ;?>" alt="banner-img">
                                    <a href="<?php echo($video_url); ?>" data-fancybox="video-gallery"><i class="ri-play-circle-line"></i></a>
									<?php endif; ?>
                                </div>
								<?php if( $b_description ): ?>
                                	<p><?php echo wp_kses( $b_description, $allow_tags ); ?></p>
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="middle__title">
					<?php if( $st_heading_title ): ?>	
                    	<h1><?php echo wp_kses( $st_heading_title, $allow_tags ); ?></h1>
					<?php endif; ?>
                    <div>
						<?php if( $nd_heading_title ): ?>
                        	<h2 class="text-stroke"><?php echo wp_kses( $nd_heading_title, $allow_tags ); ?></h2>
						<?php endif; ?>
                        <a class="simple__btnn" href="<?php echo esc_url($button_url['url']) ?>"><?php echo esc_html($button_text); ?></a>
                    </div>

                    <div class="container">
                        <div class="row">
                            <div class="col-xl-5 col-lg-2 p-relative">
                                <div class="banner2__social">
                                    <nav>
										<?php if ( ! empty( $settings['social_links'] ) ) { ?>
                                        <ul>
											<?php foreach ( $settings['social_links'] as $social_link ) : ?>
                                            <li><a href="<?php echo esc_url( $social_link['social_link']['url'] ); ?>"><?php echo $social_link['social_list']; ?></a></li>
											<?php endforeach; ?>
                                        </ul>
										<?php } ?>
                                    </nav>
                                </div>
                            </div>
                            <div class="col-xl-7 col-lg-10">
                                <div class="banner__bottom">
									<?php if( $description ): ?>
                                    	<p><?php echo wp_kses( $description, $allow_tags ); ?></p>
									<?php endif; ?>
                                    <div class="bottom__img">
                                        <img src="<?php echo esc_url($center_image['url']); ?>" alt="banner img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="right__img p-relative">
                    <div class="p-absolute">
                        <img src="<?php echo esc_url($right_image['url']); ?>" alt="banner img">
                    </div>
                </div>
            </div>
        </div>

		<!-- For Tab screen Screen -->
		<div class="banner__v2 tablet-screen pt-60">
			<div class="row">
				<div class="col-md-3">
					<div class="banner__wrapper">
						<div class="left__img">
							<div class="">
								<img src="<?php echo esc_url($left_image['url']); ?>" alt="banner img">
								<div class="sort__videos-wrapper p-absolute">
									<div class="videoss d-flex align-items-center">
										<div class="overlay__videoss p-relative">
											<?php if($play_bg_image): ?>
											<img src="<?php echo esc_url($play_bg_image['url']) ;?>" alt="banner-img">
											<a href="<?php echo($video_url); ?>" data-fancybox="video-gallery"><i class="ri-play-circle-line"></i></a>
											<?php endif; ?>
										</div>
										<?php if( $b_description ): ?>
											<p><?php echo wp_kses( $b_description, $allow_tags ); ?></p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-9">
					<div class="banner__wrapper">
						<div class="middle__title">
							<?php if( $st_heading_title ): ?>	
							<h1><?php echo wp_kses( $st_heading_title, $allow_tags ); ?></h1>
							<?php endif; ?>
							<div>
								<?php if( $nd_heading_title ): ?>
									<h2 class="text-stroke"><?php echo wp_kses( $nd_heading_title, $allow_tags ); ?></h2>
								<?php endif; ?>
								<a class="simple__btnn" href="<?php echo esc_url($button_url['url']) ?>"><?php echo esc_html($button_text); ?></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-7">
					<div class="banner__wrapper">
						<div class="middle__title">
							<div class="p-relative">
								<div class="banner2__social">
									<nav>
										<?php if ( ! empty( $settings['social_links'] ) ) { ?>
                                        <ul>
											<?php foreach ( $settings['social_links'] as $social_link ) : ?>
                                            <li><a href="<?php echo esc_url( $social_link['social_link']['url'] ); ?>"><?php echo $social_link['social_list']; ?></a></li>
											<?php endforeach; ?>
                                        </ul>
										<?php } ?>
                                    </nav>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-5">
					<div class="banner__bottom">
						<?php if( $description ): ?>
							<p><?php echo wp_kses( $description, $allow_tags ); ?></p>
						<?php endif; ?>
						<div class="bottom__img">
							<img src="<?php echo esc_url($center_image['url']); ?>" alt="banner img">
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- For mobile screen -->
		<div class="banner__v2 mobile-screen-hero">
			<div class="banner__wrapper p-relative">
				<div class="left__img">
					<div class="">
						<img src="<?php echo esc_url($left_image['url']); ?>" alt="banner img">
						<div class="sort__videos-wrapper p-absolute">
							<div class="videoss d-flex align-items-center">
								<div class="overlay__videoss p-relative">
									<?php if($play_bg_image): ?>
									<img src="<?php echo esc_url($play_bg_image['url']) ;?>" alt="banner-img">
									<a href="<?php echo($video_url); ?>" data-fancybox="video-hero-banner"><i class="ri-play-circle-line"></i></a>
									<?php endif; ?>
								</div>
								<?php if( $b_description ): ?>
									<p><?php echo wp_kses( $b_description, $allow_tags ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="banner__wrapper">
				<div class="middle__title">
					<?php if( $st_heading_title ): ?>	
						<h1><?php echo wp_kses( $st_heading_title, $allow_tags ); ?></h1>
					<?php endif; ?>
					<div>
						<?php if( $nd_heading_title ): ?>
							<h2 class="text-stroke"><?php echo wp_kses( $nd_heading_title, $allow_tags ); ?></h2>
						<?php endif; ?>
						<a class="simple__btnn" href="<?php echo esc_url($button_url['url']) ?>"><?php echo esc_html($button_text); ?></a>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
$widgets_manager->register( new Benariz_Elementor_Widget_Banner() );