<?php 
class Benariz_Product_Filter_By_Color{
	public $attr_slug = 'pa_color';
	public function __construct(){
		$this->init_handle();
		add_action( 'init', array($this, 'add_image_size') );
		add_action( 'admin_enqueue_scripts', array($this, 'register_admin_scripts') );
	}
	
	function init_handle(){
		add_action( $this->attr_slug . '_edit_form_fields', array($this, 'edit_color_attribute'), 1000, 2 );
		add_action( $this->attr_slug . '_add_form_fields', array($this, 'add_color_attribute'), 1000 );
		
		add_action( 'created_term', array($this, 'save_color_fields'), 10,3 );
		add_action( 'edit_term', array($this, 'save_color_fields'), 10,3 );
		add_action( 'delete_term', array($this, 'remove_color_fields'), 10,3 );
	}
	
	function add_image_size(){
		if( !class_exists('WooCommerce') ){
			return;
		}
		$attribute_name_array = wc_get_attribute_taxonomy_names();
		$taxonomy_exists = in_array($this->attr_slug, $attribute_name_array);
		if( $taxonomy_exists ){
			add_image_size('benariz_prod_color_thumb', 46, 46, true);
		}
	}
	
	function register_admin_scripts(){
		wp_enqueue_style( 'wp-color-picker');
		wp_enqueue_script( 'wp-color-picker');
	}
	
	function edit_color_attribute( $term, $taxonomy ){
		$placeholder = wc_placeholder_img_src();
		$datas = get_term_meta($term->term_id, 'benariz_product_color_config', true);
		if( strlen($datas) > 0 ){
			$datas = unserialize($datas);	
		}else{
			$datas = array(
						'benariz_color_color' 				=> "#ffffff"
						,'benariz_color_image' 				=> 0
					);
		}
		
		if( absint($datas['benariz_color_image']) > 0 ){
			$image = wp_get_attachment_thumb_url( $datas['benariz_color_image'] );
		}
		else{
			$image = $placeholder;
		}
		?>
		<tr class="form-field">
			<th scope="row" valign="top"><label><?php esc_html_e( 'Color', 'nobo-core' ); ?></label></th>
			<td>
				<input name="benariz_color_color" class="nt-color-picker" data-default-color="<?php echo esc_attr($datas['benariz_color_color']);?>" type="text" value="<?php echo esc_attr($datas['benariz_color_color']);?>" size="40" aria-required="true">
				<p class="description"><?php esc_html_e( 'Use color picker to pick one color.', 'nobo-core' ); ?></p>
			</td>
		</tr>

		<tr class="form-field">
			<td>
				<input name="benariz_color_image" type="hidden" class="benariz_color_image" value="<?php echo absint($datas['benariz_color_image']);?>" />
			</td>
		</tr>
		<script type="text/javascript">
			jQuery(function($){
				"use strict";

				$('.nt-color-picker').wpColorPicker();
			});
		</script>
		<?php
	}
	
	function add_color_attribute(){
		$placeholder = wc_placeholder_img_src();
		?>
		<div class="form-field">
			<label><?php esc_html_e( 'Color', 'nobo-core' ); ?></label>
			<input name="benariz_color_color" class="nt-color-picker" data-default-color="#ffffff" type="text" value="#ffffff" size="40" aria-required="true">
			<p class="description"><?php esc_html_e( 'Use color picker to pick one color.', 'nobo-core' ); ?></p>
		</div>

		<div class="form-field">
	
			<input name="benariz_color_image" type="hidden" class="benariz_color_image" value="" />

		</div>
		
		<script type="text/javascript">
			jQuery(function($){
				"use strict";
				$('.nt-color-picker').wpColorPicker();
				
			});
		</script>
		<?php
	}
	
	function save_color_fields( $term_id, $tt_id, $taxonomy ){
		if( isset($_POST['benariz_color_color'], $_POST['benariz_color_image']) ){
			$datas = array();
			$datas['benariz_color_color'] = $_POST['benariz_color_color'];
			$datas['benariz_color_image'] = $_POST['benariz_color_image'];
			update_term_meta( $term_id, 'benariz_product_color_config', serialize($datas) );
		}
	}
	
	function remove_color_fields( $term_id, $tt_id, $taxonomy ){
		delete_term_meta( $term_id, 'benariz_product_color_config' );
	}
}
new Benariz_Product_Filter_By_Color();
?>