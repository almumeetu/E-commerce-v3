<?php 
/*** Metaboxes class ***/
class Benariz_Metaboxes{
	function __construct(){
		if( is_admin() ){
			add_action('add_meta_boxes', array($this, 'add_meta_boxes'));
			add_action('save_post', array($this, 'save_meta_boxes'));
		}
	}
	
	function add_meta_boxes(){
		$datas = array(
					array(
						'id' 			=> 'page_options'
						,'label' 		=> esc_html__('Page Options', 'nobo-core')
						,'post_type'	=> 'page'
						,'priority'		=> 'high'
					)
					,array(
						'id'			=> 'testimonial_options'
						,'label'		=> esc_html__('Testimonial Details', 'nobo-core')
						,'post_type'	=> 'benariz_testimonial'
					)
					,array(
						'id'			=> 'team_options'
						,'label'		=> esc_html__('Member Information', 'nobo-core')
						,'post_type'	=> 'benariz_team'
					)
					,array(
						'id'			=> 'logo_options'
						,'label'		=> esc_html__('Logo Options', 'nobo-core')
						,'post_type'	=> 'benariz_logo'
					)
					,array(
						'id'			=> 'product_options'
						,'label'		=> esc_html__('Product Options', 'nobo-core')
						,'post_type'	=> 'product'
					)
					,array(
						'id'			=> 'post_options'
						,'label'		=> esc_html__('Post Options', 'nobo-core')
						,'post_type'	=> 'post'
					)
					,array(
						'id'			=> 'post_gallery'
						,'label'		=> esc_html__('Post Gallery', 'nobo-core')
						,'post_type'	=> 'post'
						,'context'		=> 'side'
						,'priority'		=> 'low'
					)
					,array(
						'id'			=> 'size_chart_options'
						,'label'		=> esc_html__('Size Chart Options', 'nobo-core')
						,'post_type'	=> 'ts_size_chart'
					),
					array(
						'id' => 'product_custom_meta',
						'label'=> esc_html__( 'Delivery Info', 'nobo-core' ),
						'description'=>esc_html__( 'If you want to provide express/ first delivery service then your can add here your information.', 'nobo-core' ),
						'post_type'=>'product'
					),
					array(
						'id' => 'product_specification',
						'label'=> esc_html__( 'Product Specification', 'nobo-core' ),
						'post_type'=>'product'
					),
					array(
						'id' => 'express_delivery_enable',
						'label'=> esc_html__( 'Express Delivery Option', 'nobo-core' ),
						'post_type'=>'product',
						'context'		=> 'side',
						'priority'		=> 'default'
					),
					array(
						'id' => 'brand_url',
						'label'=> esc_html__( 'Brand URL', 'nobo-core' ),
						'post_type'=>'brands'
					)

				);
		$this->add_meta_box($datas);
	}
	
	function add_meta_box( $datas ){
		foreach( $datas as $data ){
			$context = 'normal';
			$priority = 'high';
			if( isset($data['context']) ){
				$context = $data['context'];
			}
			if( isset($data['priority']) ){
				$priority = $data['priority'];
			}
			add_meta_box($data['id'], $data['label'], array($this, 'meta_box_callback'), $data['post_type'], $context, $priority, array('file_name'=>$data['id']));
		}
	}
	
	function save_meta_boxes( $post_id ){
		if( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ){
			return;
		}
		
		if( wp_is_post_revision($post_id) ){
			return;
		}
		
		if( isset($_POST['post_type']) ){
			if ( 'page' == $_POST['post_type'] ) {
				if ( !current_user_can('edit_page', $post_id) ) {
					return $post_id;
				}
			} else {
				if ( !current_user_can('edit_post', $post_id) ) {
					return $post_id;
				}
			}
		}

		foreach( $_POST as $key => $value ){
			if( strpos($key, 'ts_') !== false ){
				update_post_meta($post_id, $key, $value);
			}
		}
	}
	
	function meta_box_callback( $post, $para ){
		$file_name = isset($para['args']['file_name'])?$para['args']['file_name']:'';
		$file = $file_name.'.php';
		$options = array();
		include $file;
		$options = apply_filters('ts_metabox_options_'.$file_name, $options);
		$this->generate_field_html($options);
	}

	function generate_field_html( $options ){
		global $post;
		$defaults = array(
							'id'			=> ''
							,'label' 		=> ''
							,'desc'			=> ''
							,'type'			=> 'text'
							,'options'		=> array() /* Use for select box */
							,'default'		=> ''
							);
		foreach( $options as $option ){
			$option = wp_parse_args($option, $defaults);
			
			if( $option['id'] == '' )
				continue;
			
			$post_meta_value = get_post_meta($post->ID, 'ts_'.$option['id'], true);
			if( $post_meta_value == '' )
				$post_meta_value = $option['default'];
			$html = '';
			
			switch( $option['type'] ){
				case 'text':
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<input type="text" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'" value="'.$post_meta_value.'" />';
							if( strlen($option['desc']) > 0 ){
								$html .= '<p class="description">'.$option['desc'].'</p>';
							}
						$html .= '</div>';
					$html .= '</div>';
				break;
				
				case 'select':
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<select name="ts_'.$option['id'].'" id="ts_'.$option['id'].'">';
							foreach( $option['options'] as $key => $value ){
								$html .= '<option value="'.$key.'" '.selected($key, $post_meta_value, false).'>'.$value.'</option>';
							}
							$html .= '</select>';
							if( strlen($option['desc']) > 0 ){
								$html .= '<p class="description">'.$option['desc'].'</p>';
							}
						$html .= '</div>';
					$html .= '</div>';
				break;
				
				case 'multi_select':
					wp_enqueue_script('selectWoo');
					if( $post_meta_value ){
						$post_meta_value = explode(',', $post_meta_value);
					}
					if( !is_array($post_meta_value) ){
						$post_meta_value = array();
					}
					$html .= '<div class="ts-meta-box-field multi-select">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<input type="hidden" name="ts_'.$option['id'].'" class="select-value" value="" />';
							$html .= '<select id="ts_'.$option['id'].'" multiple="multiple">';
							foreach( $option['options'] as $key => $value ){
								$html .= '<option value="'.$key.'" '. (in_array($key, $post_meta_value)?'selected="selected"':'') .'>'.$value.'</option>';
							}
							$html .= '</select>';
							if( strlen($option['desc']) > 0 ){
								$html .= '<p class="description">'.$option['desc'].'</p>';
							}
						$html .= '</div>';
					$html .= '</div>';
				break;

				case 'radio':
				$html .= '<div class="ts-meta-box-field">';
					$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
					$html .= '<div class="field">';

						foreach( $option['options'] as $key => $value ){
							$html .= '<label>';
								$html .= '<input type="radio" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'_'.$key.'" value="'.$key.'" '.checked($key, $post_meta_value, false).'>';
								$html .= $value;
							$html .= '</label><br>';
						}

						if( strlen($option['desc']) > 0 ){
							$html .= '<p class="description">'.$option['desc'].'</p>';
						}
						
					$html .= '</div>';
				$html .= '</div>';
				break;

				case 'checkbox':
				$html .= '<div class="ts-meta-box-field">';
					$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
					$html .= '<div class="field">';
						$html .= '<input type="checkbox" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'" value="1" ';

						
						if (!empty($post_meta_value) && $post_meta_value == '1') {
							$html .= 'checked="checked"'; 
						}

						$html .= ' />'; 
						if (strlen($option['desc']) > 0) {
							$html .= '<p class="description">'.$option['desc'].'</p>';
						}
					$html .= '</div>';
				$html .= '</div>';
				break;

				case 'textarea':
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<textarea name="ts_'.$option['id'].'" id="ts_'.$option['id'].'">'.$post_meta_value.'</textarea>';
						if( strlen($option['desc']) > 0 ){
							$html .= '<p class="description">'.$option['desc'].'</p>';
						}
						$html .= '</div>';
					$html .= '</div>';
				break;
				
				case 'editor':
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$editor_settings = array(
								'textarea_name' => 'ts_' . $option['id']
								,'editor_css' 	=> '<style>#wp-ts_' . $option['id'] . '-editor-container .wp-editor-area{height:175px;}</style>'
							);
							ob_start();
								wp_editor( $post_meta_value, 'ts_' . $option['id'], $editor_settings );
							$html .= ob_get_clean();
						if( strlen($option['desc']) > 0 ){
							$html .= '<p class="description">'.$option['desc'].'</p>';
						}
						$html .= '</div>';
					$html .= '</div>';
				break;
				
				case 'upload':
					$post_meta_value = trim($post_meta_value);  
					$image_url = get_post_meta( $post->ID, 'ts_benariz_bg_breadcrumbs_img', true );
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<input type="text" class="breadcrumb_upload_field" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'" value="'.$post_meta_value.'" style="width: 70%;" />'; 
							$html .= '<button type="button" class="button" id="custom_featured_image_button">Set Featured Image</button>'; 
							$html .= '<button type="button" class="button" id="custom_featured_image_remove_button">Remove Image</button>'; 
							if (strlen($option['desc']) > 0) {
								$html .= '<p class="description">'.$option['desc'].'</p>';
							}
							if ($post_meta_value) {
								$html .= '<img class="preview-image" src="'.$post_meta_value.'" />'; 
								$html .= '<p><img id="custom-featured-image-preview" src="'.$image_url.'" style="max-width: 100%; height: auto;"></p>';
							}
						$html .= '</div>';
					$html .= '</div>';
					?>
					<?php
				break;
			
				case 'heading':
					$html .= '<div class="ts-meta-box-field ts-heading-box">';
						$html .= '<h2 class="ts-meta-box-heading">'.$option['label'].'</h2>';
						if( strlen($option['desc']) > 0 ){
							$html .= '<p class="description">'.$option['desc'].'</p>';
						}
					$html .= '</div>';
				break;
				
				case 'gallery':
					$attachment_ids = array();
					if( $post_meta_value != '' ){
						$attachment_ids = explode(',', $post_meta_value);
					}
					
					$html .= '<div class="ts-meta-box-field ts-gallery-box '.(isset($option['class'])?$option['class']:'').'">';
						$html .= '<ul class="images">';
							foreach( $attachment_ids as $attachment_id ){
							$html .= '<li class="image">';
								$html .= '<span class="del-image"></span>';
								$html .= wp_get_attachment_image( $attachment_id, 'thumbnail', false, array('data-id'=> $attachment_id) );
							$html .= '</li>';
							}
						$html .= '</ul>';
						$html .= '<input type="hidden" class="meta-value" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'" value="'.$post_meta_value.'" />';
						$html .= '<a href="#" class="add-image">'.esc_html__('Add Images', 'nobo-core').'</a>';
					$html .= '</div>';
				break;
				
				case 'colorpicker':
					$html .= '<div class="ts-meta-box-field">';
						$html .= '<label for="ts_'.$option['id'].'">'.$option['label'].'</label>';
						$html .= '<div class="field">';
							$html .= '<input type="text" class="layout-colorpicker" name="ts_'.$option['id'].'" id="ts_'.$option['id'].'" value="'.$post_meta_value.'" />'; // Color picker input field
							if( strlen($option['desc']) > 0 ){
								$html .= '<p class="description">'.$option['desc'].'</p>'; // Display description
							}
						$html .= '</div>';
					$html .= '</div>';
				break;

				
				case 'table':
					$simple_table = isset($option['simple_table']) && $option['simple_table'];

						if ($post_meta_value) {
							$post_meta_value = json_decode($post_meta_value, true);
						}

						if (!is_array($post_meta_value)) {
							$post_meta_value = array(array('', ''), array('', '')); // Default 2x2 table
						}

						$number_col = count($post_meta_value[0]);

						$html = '<div class="ts-meta-box-field table ' . ($simple_table ? 'simple-table' : '') . '">';
						$html .= '<label for="ts_' . $option['id'] . '">' . $option['label'] . '</label>';
						$html .= '<div class="field">';
						$html .= '<input type="hidden" name="ts_' . $option['id'] . '" class="table-value" value="" />';
						$html .= '<table id="ts_' . $option['id'] . '">';

						if (!$simple_table) {
							$html .= '<thead><tr>';
							for ($i = 0; $i < $number_col; $i++) {
								$html .= '<td>';
								$html .= '<a href="#" class="add-col table-button">+</a>';
								$html .= '<a href="#" class="del-col table-button">-</a>';
								$html .= '</td>';
							}
							$html .= '<td></td>';
							$html .= '</tr></thead>';
						}

						$html .= '<tbody>';
						foreach ($post_meta_value as $row) {
							$html .= '<tr>';
							foreach ($row as $value) {
								$html .= '<td>';
								$html .= '<input type="text" value="' . esc_attr(str_replace('"', '&quot;', $value)) . '">';
								$html .= '</td>';
							}
							$html .= '<td>';
							$html .= '<a href="#" class="add-row table-button">+</a>';
							$html .= '<a href="#" class="del-row table-button">-</a>';
							$html .= '</td>';
							$html .= '</tr>';
						}
						$html .= '</tbody>';

						$html .= '</table>';

						if (strlen($option['desc']) > 0) {
							$html .= '<p class="description">' . $option['desc'] . '</p>';
						}

						$html .= '</div>';
					$html .= '</div>';
				break;
				
				default:
				break;
			}
			
			echo trim($html);
		}
	}	
}

new Benariz_Metaboxes();
?>
<?php
