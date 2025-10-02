<?php
use Elementor\Controls_Manager;

class Benariz_Subscription_Form_Widget extends Benariz_Elementor_Widget_Base {

	public function get_name(){
        return 'ts-mailchimp';
    }
	
	public function get_title(){
        return esc_html__( 'NT Mailchimp', 'nobo-core' );
    }
	
	public function get_categories(){
        return ["nt-elements", "general"];
    }
	
	public function get_icon(){
		return 'eicon-email-field';
	}

    public function get_custom_post_options( $post_type = 'post' ){
		$args = array(
				'post_type'				=> $post_type
				,'post_status'			=> 'publish'
				,'posts_per_page'		=> -1
			);
			
		$posts = array();
		
		$query_obj = new WP_Query($args);
		if( $query_obj->have_posts() ){
			foreach( $query_obj->posts as $p ){
				$posts[$p->ID] = $p->post_title;
			}
		}
		
		return $posts;
	}
	
	protected function register_controls(){
		$this->start_controls_section(
            'section_general'
            ,array(
                'label' 	=> esc_html__( 'General', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_CONTENT
            )
        );
		
		$this->add_control(
            'form'
            ,array(
                'label' 		=> esc_html__( 'Form', 'nobo-core' )
                ,'type' 		=> Controls_Manager::SELECT
                ,'default' 		=> ''
				,'options'		=> $this->get_custom_post_options( 'mc4wp-form' )			
                ,'description' 	=> ''
            )
        );
		
		$this->add_control(
            'title'
            ,array(
                'label' 		=> esc_html__( 'Title', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> ''		
                ,'description' 	=> ''
            )
        );

		$this->add_control(
            'intro_text'
            ,array(
                'label' 		=> esc_html__( 'Intro text', 'nobo-core' )
                ,'type' 		=> Controls_Manager::TEXTAREA
                ,'default' 		=> ''		
                ,'description' 	=> ''
            )
        );
		
		$this->add_control(
            'layout'
            ,array(
                'label' 		=> esc_html__( 'Layout', 'nobo-core' )
                ,'type' 		=> Controls_Manager::CHOOSE
				,'default' 		=> 'vertical'
				,'options' => array(
					'vertical' => array(
						'title' => esc_html__( 'Vertical', 'nobo-core' )
						,'icon' => 'eicon-arrow-down'
					)
					,'horizontal' => array(
						'title' => esc_html__( 'Horizontal', 'nobo-core' )
						,'icon' => 'eicon-arrow-right'
					)
				)
				,'description' 	=> ''
            )
        );
		
		$this->add_control(
            'button_style'
            ,array(
                'label' 		=> esc_html__( 'Button Style', 'nobo-core' )
                ,'type' 		=> Controls_Manager::SELECT
                ,'default' 		=> 'default'
				,'options'		=> array(
									'default'	=> esc_html__( 'Default', 'nobo-core' )
									,'inside'	=> esc_html__( 'Inside', 'nobo-core' )
								)			
                ,'description' 	=> ''
            )
        );
		
		$this->add_responsive_control(
			'form_width'
			,array(
				'label' => esc_html__( 'Form Max Width(%)', 'nobo-core' )
				,'type' => Controls_Manager::SLIDER
				,'size_units' => array( '%' )
				,'default' => array(
					'size' => 100
				)
				,'range' => array(
					'%' => array(
						'min' => 0
						,'max' => 100
					)
				)
				,'selectors' => array(
					'{{WRAPPER}} .subscribe-widget form' => 'max-width: {{SIZE}}%;'
				)
				,'condition'	=> array( 'layout' => 'vertical' )
			)
		);
		
		$this->add_responsive_control(
			'title_width'
			,array(
				'label' => esc_html__( 'Title Width(%)', 'nobo-core' )
				,'type' => Controls_Manager::SLIDER
				,'size_units' => array( '%' )
				,'default' => array()
				,'range' => array(
					'%' => array(
						'min' => 0
						,'max' => 100
					)
				)
				,'selectors' => array(
					'{{WRAPPER}} .mailchimp-subscription .widget-title-wrapper' => 'width: {{SIZE}}%;'
				)
			)
		);
		
		$this->add_responsive_control(
			'form_gap'
			,array(
				'label' => esc_html__( 'Content Gap(px)', 'nobo-core' )
				,'type' => Controls_Manager::SLIDER
				,'size_units' => array( 'px' )
				,'default' => array(
					'size' => 20
				)
				,'range' => array(
					'px' => array(
						'min' => 0
						,'max' => 100
					)
				)
				,'selectors' => array(
					'{{WRAPPER}} .mailchimp-subscription' => 'gap: {{SIZE}}px;'
				)
			)
		);
		
		$this->add_responsive_control(
            'ts_alignment'
            ,array(
                'label' 		=> esc_html__( 'Alignment', 'nobo-core' )
                ,'type' 		=> Controls_Manager::CHOOSE
				,'options' => array(
					'left' => array(
						'title' => esc_html__( 'Left', 'nobo-core' )
						,'icon' => 'eicon-text-align-left'
					)
					,'center' => array(
						'title' => esc_html__( 'Center', 'nobo-core' )
						,'icon' => 'eicon-text-align-center'
					)
					,'right' => array(
						'title' => esc_html__( 'Right', 'nobo-core' )
						,'icon' => 'eicon-text-align-right'
					)
				)
				,'prefix_class' => 'ts-align%s'
				,'description' 	=> ''
            )
        );
		
		$this->end_controls_section();
		
		$this->start_controls_section(
            'section_style'
            ,array(
                'label' 	=> esc_html__( 'Style', 'nobo-core' )
                ,'tab'   	=> Controls_Manager::TAB_STYLE
            )
        );

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type()
			,array(
				'label' 	=> esc_html__( 'Title Typography', 'nobo-core' )
				,'name' 	=> 'title_typography'
				,'selector'	=> '{{WRAPPER}} .ts-mailchimp-subscription-shortcode .widget-container .widget-title-wrapper .widget-title'
				,'fields_options'	=> array(
					'font_size'	=> array(
						'default'	=> array(
							'size' 	=> '36'
							,'unit' => 'px'
						)
						,'size_units' => array( 'px', 'em', 'rem', 'vw' )
					)
				)
				,'exclude'	=> array('font_family', 'text_transform', 'font_style', 'text_decoration', 'line_height', 'letter_spacing', 'word_spacing')
			)
		);
		
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type()
			,array(
				'label' 	=> esc_html__( 'Intro Text Typography', 'nobo-core' )
				,'name' 	=> 'intro_typography'
				,'selector'	=> '{{WRAPPER}} .mailchimp-subscription .newsletter'
				,'fields_options'	=> array(
					'font_size'	=> array(
						'default'	=> array(
							'size' 	=> '15'
							,'unit' => 'px'
						)
						,'size_units' => array( 'px', 'em', 'rem', 'vw' )
					)
				)
				,'exclude'	=> array('font_family', 'font_weight', 'text_transform', 'font_style', 'text_decoration', 'line_height', 'letter_spacing', 'word_spacing')
			)
		);
		
		$this->add_control(
            'title_color'
            ,array(
                'label'     	=> esc_html__( 'Title Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mailchimp-subscription .widget-title' => 'color: {{VALUE}}'
				)
				,'separator'	=> 'before'
            )
        );
		
		$this->add_control(
            'intro_color'
            ,array(
                'label'     	=> esc_html__( 'Intro Text Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mailchimp-subscription .newsletter' => 'color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'input_background'
            ,array(
                'label'     	=> esc_html__( 'Input Background Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email input[type="email"]' => 'background: {{VALUE}}; border-color: {{VALUE}}'
				)
				,'separator'	=> 'before'
            )
        );
		
		$this->add_control(
            'input_color'
            ,array(
                'label'     	=> esc_html__( 'Input Text Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email input[type="email"]' => 'color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'input_border'
            ,array(
                'label'     	=> esc_html__( 'Input Border Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email input[type="email"]' => 'border-color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'input_background_hover'
            ,array(
                'label'     	=> esc_html__( 'Input Background Color Hover', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email:hover input[type="email"]' => 'background: {{VALUE}}; border-color: {{VALUE}}'
				)
				,'separator'	=> 'before'
            )
        );
		
		$this->add_control(
            'input_color_hover'
            ,array(
                'label'     	=> esc_html__( 'Input Text Color Hover', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email:hover input[type="email"]' => 'color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'input_border_hover'
            ,array(
                'label'     	=> esc_html__( 'Input Border Color Hover', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email:hover input[type="email"]' => 'border-color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'button_background'
            ,array(
                'label'     	=> esc_html__( 'Button Background Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email .button' => 'background: {{VALUE}}; border-color: {{VALUE}}'
				)
				,'separator'	=> 'before'
            )
        );
		
		$this->add_control(
            'button_color'
            ,array(
                'label'     	=> esc_html__( 'Button Text Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email .button' => 'color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'button_hover_background'
            ,array(
                'label'     	=> esc_html__( 'Button Hover Background Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email .button:hover' => 'background: {{VALUE}}; border-color: {{VALUE}}'
				)
            )
        );
		
		$this->add_control(
            'button_hover_color'
            ,array(
                'label'     	=> esc_html__( 'Button Hover Text Color', 'nobo-core' )
                ,'type'     	=> Controls_Manager::COLOR
				,'default'  	=> ''
				,'selectors'	=> array(
					'{{WRAPPER}} .mc4wp-form .subscribe-email .button:hover' => 'color: {{VALUE}}'
				)
            )
        );

		$this->end_controls_section();
	}
	
	protected function render(){
		$settings = $this->get_settings_for_display();
		
		$default = array(
			'title'				=> ''
			,'intro_text'		=> ''
			,'form'				=> ''
			,'ts_alignment'		=> ''
			,'button_style'		=> 'default'
		);
		
		$settings = wp_parse_args( $settings, $default );
		
		extract( $settings );
		
		if( !class_exists('Benariz_Mailchimp_Subscription_Widget') ){
			return;
		}
		
		$args = array(
			'before_widget' => '<section class="widget-container %s">'
			,'after_widget' => '</section>'
			,'before_title' => '<div class="widget-title-wrapper"><h3 class="widget-title heading-title">'
			,'after_title'  => '</h3></div>'
		);

		$title = wp_kses($title, array('br' => array()));
		$instance = compact('title', 'intro_text', 'form');
		
		$classes = array();
		$classes[] = 'style-' . $layout;
		$classes[] = 'button-' . $button_style;
		
		echo '<div class="ts-mailchimp-subscription-shortcode '.implode(' ', esc_attr($classes)).'" >';
		
		the_widget('Benariz_Mailchimp_Subscription_Widget', $instance, $args);
		
		echo '</div>';
	}
}
$widgets_manager->register( new Benariz_Subscription_Form_Widget() );