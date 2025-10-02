<?php

/*** SZ Footer Areas ***/
if( !class_exists('Benariz_Footer_Areas') ){
	class Benariz_Footer_Areas{
		public $post_type;
		
		function __construct(){
			$this->post_type = 'benariz_footer_areas';
			add_action('init', array($this, 'register_post_type'));
		}
		
		function register_post_type(){
			$labels = array(
				'name' 				=> esc_html_x( 'Footer Areas', 'post type general name', 'nobo-core' ),
				'singular_name' 	=> esc_html_x( 'Footer Area', 'post type singular name', 'nobo-core' ),
				'add_new' 			=> esc_html_x( 'Add New', 'logo', 'nobo-core' ),
				'add_new_item' 		=> esc_html__( 'Add New', 'nobo-core' ),
				'edit_item' 		=> esc_html__( 'Edit Footer Area', 'nobo-core' ),
				'new_item' 			=> esc_html__( 'New Footer Area', 'nobo-core' ),
				'all_items' 		=> esc_html__( 'All Footer Areas', 'nobo-core' ),
				'view_item' 		=> esc_html__( 'View Footer Area', 'nobo-core' ),
				'search_items' 		=> esc_html__( 'Search Footer Area', 'nobo-core' ),
				'not_found' 		=> esc_html__( 'No Footer Areas Found', 'nobo-core' ),
				'not_found_in_trash'=> esc_html__( 'No Footer Areas Found In Trash', 'nobo-core' ),
				'parent_item_colon' => '',
				'menu_name' 		=> esc_html__( 'Footer Areas', 'nobo-core' )
			);
			$args = array(
				'labels' 			=> $labels,
				'public' 			=> true,
				'publicly_queryable'=> true,
				'show_ui' 			=> true,
				'show_in_menu' 		=> true,
				'query_var' 		=> true,
				'rewrite' 			=> array( 'slug' => $this->post_type ),
				'capability_type' 	=> 'post',
				'has_archive' 		=> false,
				'hierarchical' 		=> false,
				'supports' 			=> array( 'title', 'editor' ),
				'menu_position' 	=> 5,
			);
			register_post_type( $this->post_type, $args );
		}
	}
}
new Benariz_Footer_Areas();

/*** SZ Footer Areas ***/
if( !class_exists('Benariz_Category_Menu') ){
	class Benariz_Category_Menu{
		public $post_type;
		
		function __construct(){
			$this->post_type = 'benariz_category_menu';
			add_action('init', array($this, 'register_post_type'));
		}
		
		function register_post_type(){
			$labels = array(
				'name' 				=> esc_html_x( 'Category Menu', 'post type general name', 'nobo-core' ),
				'singular_name' 	=> esc_html_x( 'Category Menu', 'post type singular name', 'nobo-core' ),
				'add_new' 			=> esc_html_x( 'Add New', 'logo', 'nobo-core' ),
				'add_new_item' 		=> esc_html__( 'Add New', 'nobo-core' ),
				'edit_item' 		=> esc_html__( 'Edit Category Menu', 'nobo-core' ),
				'new_item' 			=> esc_html__( 'New Category Menu', 'nobo-core' ),
				'all_items' 		=> esc_html__( 'All Category Menu', 'nobo-core' ),
				'view_item' 		=> esc_html__( 'View Category Menu', 'nobo-core' ),
				'search_items' 		=> esc_html__( 'Search Category Menu', 'nobo-core' ),
				'not_found' 		=> esc_html__( 'No Category Menu Found', 'nobo-core' ),
				'not_found_in_trash'=> esc_html__( 'No Category Menu Found In Trash', 'nobo-core' ),
				'parent_item_colon' => '',
				'menu_name' 		=> esc_html__( 'Category Menu', 'nobo-core' )
			);
			$args = array(
				'labels' 			=> $labels,
				'public' 			=> true,
				'publicly_queryable'=> true,
				'show_ui' 			=> true,
				'show_in_menu' 		=> true,
				'query_var' 		=> true,
				'rewrite' 			=> array( 'slug' => $this->post_type ),
				'capability_type' 	=> 'post',
				'has_archive' 		=> false,
				'hierarchical' 		=> false,
				'supports' 			=> array( 'title', 'editor' ),
				'menu_position' 	=> 5,
			);
			register_post_type( $this->post_type, $args );
		}
	}
}
new Benariz_Category_Menu();

/*** SZ Mega Menu ***/
if( !class_exists('Benariz_Mega_Menus') ){
	class Benariz_Mega_Menus{
		public $post_type = 'benariz_mega_menu';
		
		function __construct(){
			add_action( 'init', array($this, 'register_post_type') );
		}
		
		function register_post_type(){
			$labels = array(
				'name' 				=> esc_html_x( 'Mega Menus', 'post type general name', 'nobo-core' ),
				'singular_name' 	=> esc_html_x( 'Mega Menu', 'post type singular name', 'nobo-core' ),
				'add_new' 			=> esc_html_x( 'Add New', 'mega_menu', 'nobo-core' ),
				'add_new_item' 		=> esc_html__( 'Add New', 'nobo-core' ),
				'edit_item' 		=> esc_html__( 'Edit Mega Menu', 'nobo-core' ),
				'new_item' 			=> esc_html__( 'New Mega Menu', 'nobo-core' ),
				'all_items' 		=> esc_html__( 'All Mega Menus', 'nobo-core' ),
				'view_item' 		=> esc_html__( 'View Mega Menu', 'nobo-core' ),
				'search_items' 		=> esc_html__( 'Search Mega Menu', 'nobo-core' ),
				'not_found' 		=> esc_html__( 'No Mega Menus Found', 'nobo-core' ),
				'not_found_in_trash'=> esc_html__( 'No Mega Menus Found In Trash', 'nobo-core' ),
				'parent_item_colon' => '',
				'menu_name' 		=> esc_html__( 'Mega Menus', 'nobo-core' )
			);
			$args = array(
				'labels' 			=> $labels,
				'public' 			=> true,
				'publicly_queryable'=> true,
				'show_ui' 			=> true,
				'show_in_menu' 		=> true,
				'query_var' 		=> true,
				'rewrite' 			=> array( 'slug' => $this->post_type ),
				'capability_type' 	=> 'post',
				'has_archive' 		=> false,
				'hierarchical' 		=> false,
				'supports' 			=> array( 'title', 'editor' ),
				'menu_position' 	=> 5,
			);
			register_post_type( $this->post_type, $args );
		}
	}
}
new Benariz_Mega_Menus();

/*** SZ Team Members ***/
if( !class_exists('Benariz_Team_Members') ){
	class Benariz_Team_Members{
	
		public $post_type;
		public $thumb_size_name;
		public $thumb_size_array;
		
		function __construct(){
			$this->post_type = 'benariz_team';
			$this->thumb_size_name = 'benariz_team_thumb_image';
			$this->thumb_size_array = array(330, 360);
			$this->add_image_size();
			
			add_action('init', array($this, 'register_post_type'));
			
			if( is_admin() ){
				add_filter('enter_title_here', array($this, 'enter_title_here'));
				add_filter('manage_'.$this->post_type.'_posts_columns', array($this, 'custom_column_headers'), 10);
				add_action('manage_'.$this->post_type.'_posts_custom_column', array($this, 'custom_columns'), 10, 2);
			}
		}
		
		function add_image_size(){
			global $_wp_additional_image_sizes;
			if( !isset($_wp_additional_image_sizes[$this->thumb_size_name]) ){
				add_image_size($this->thumb_size_name, $this->thumb_size_array[0], $this->thumb_size_array[1], true);
			}
		}
		
		function register_post_type(){
			register_post_type($this->post_type, array(
				'labels' => array(
							'name' 					=> esc_html_x('Team Members', 'post type general name','nobo-core'),
							'singular_name' 		=> esc_html_x('Team Members', 'post type singular name','nobo-core'),
							'all_items' 			=> esc_html__('All Team Members', 'nobo-core'),
							'add_new' 				=> esc_html_x('Add Member', 'Team','nobo-core'),
							'add_new_item' 			=> esc_html__('Add Member','nobo-core'),
							'edit_item' 			=> esc_html__('Edit Member','nobo-core'),
							'new_item' 				=> esc_html__('New Member','nobo-core'),
							'view_item' 			=> esc_html__('View Member','nobo-core'),
							'search_items' 			=> esc_html__('Search Member','nobo-core'),
							'not_found' 			=> esc_html__('No Member found','nobo-core'),
							'not_found_in_trash' 	=> esc_html__('No Member found in Trash','nobo-core'),
							'parent_item_colon' 	=> '',
							'menu_name' 			=> esc_html__('Team Members','nobo-core'),
				)
				,'singular_label' 		=> esc_html__('Team','nobo-core')
				,'public' 				=> false
				,'publicly_queryable' 	=> true
				,'exclude_from_search' 	=> true
				,'show_ui' 				=> true
				,'show_in_menu' 		=> true
				,'capability_type' 		=> 'page'
				,'hierarchical' 		=> false
				,'supports'  			=> array('title', 'custom-fields', 'editor', 'thumbnail')
				,'has_archive' 			=> false
				,'rewrite' 				=> array('slug' => str_replace('benariz_', '', $this->post_type), 'with_front' => true)
				,'query_var' 			=> false
				,'can_export' 			=> true
				,'show_in_nav_menus' 	=> false
				,'menu_position' 		=> 5
				,'menu_icon' 			=> 'dashicons-menu'
			));	
		}
		
		function enter_title_here( $title ) {
			if( get_post_type() == $this->post_type ) {
				$title = esc_html__('Enter the member name here', 'nobo-core');
			}
			return $title;
		}
		
		function get_team_members( $args = array() ){
			$defaults = array(
				'limit' => 4
				,'orderby' => 'menu_order'
				,'order' => 'DESC'
				,'id' => 0
				,'size' => $this->thumb_size_name
			);

			$args = wp_parse_args($args, $defaults);

			$query_args = array();
			$query_args['post_type'] = $this->post_type;
			$query_args['posts_per_page'] = $args['limit'];
			$query_args['orderby'] = $args['orderby'];
			$query_args['order'] = $args['order'];

			if ( is_numeric($args['id']) && (intval($args['id']) > 0) ) {
				$query_args['p'] = intval( $args['id'] );
			}

			/* Whitelist checks */
			if ( !in_array($query_args['orderby'], array( 'none', 'ID', 'author', 'title', 'date', 'modified', 'parent', 'rand', 'comment_count', 'menu_order', 'meta_value', 'meta_value_num' )) ) {
				$query_args['orderby'] = 'date';
			}

			if ( !in_array( $query_args['order'], array( 'ASC', 'DESC' ) ) ) {
				$query_args['order'] = 'DESC';
			}

			if ( !in_array( $query_args['post_type'], get_post_types() ) ) {
				$query_args['post_type'] = $this->post_type;
			}

			/* The Query */
			$query = get_posts( $query_args );

			/* The Display */
			if ( !is_wp_error( $query ) && is_array( $query ) && count( $query ) > 0 ) {
				foreach ( $query as $k => $v ) {
					$meta = get_post_custom( $v->ID );

					/* Get the image */
					$query[$k]->image = $this->get_image( $v->ID, $args['size'] );

					/* Get custom meta data */
				}
			} else {
				$query = false;
			}

			return $query;
		}
		
		function get_image( $id, $size = '' ){
			$response = '';

			if ( has_post_thumbnail( $id ) ) {
				if ( ( is_int( $size ) || ( 0 < intval( $size ) ) ) && ! is_array( $size ) ) {
					$size = array( intval( $size ), intval( $size ) );
				} elseif ( ! is_string( $size ) && ! is_array( $size ) ) {
					$size = $this->thumb_size_array;
				}
				$response = get_the_post_thumbnail( intval( $id ), $size );
			}

			return $response;
		}
		
		function custom_columns( $column_name, $id ){
			global $wpdb, $post;

			$meta = get_post_custom( $id );
			switch ( $column_name ) {
				case 'image':
					$value = '';
					$value = $this->get_image( $id, 40 );
					echo esc_attr($value);
				break;
				case 'role':
					if( isset($meta['_role'][0]) ){
						echo esc_attr($meta['_role'][0]);
					}
					else{
						echo '';
					}
				break;
				default:
				break;

			}
		}
		
		function custom_column_headers( $defaults ){
			$new_columns = array( 'image' => esc_html__( 'Member Image', 'nobo-core' ), 'role' => esc_html__( 'Role', 'nobo-core' ) );
			$last_item = '';
			if( isset($defaults['title']) ) { $defaults['title'] = esc_html__('Member name', 'nobo-core'); }
			if( isset($defaults['date']) ) { unset($defaults['date']); }
			if( count($defaults) > 2 ) {
				$last_item = array_slice($defaults, -1);
				array_pop($defaults);
			}
			
			$defaults = array_merge($defaults, $new_columns);
			if( $last_item != '' ) {
				foreach ( $last_item as $k => $v ) {
					$defaults[$k] = $v;
					break;
				}
			}

			return $defaults;
		}
		
	}
}
global $ts_team_members;
$ts_team_members = new Benariz_Team_Members();

/*** TS Testimonial ***/
if( !class_exists('Benariz_Testimonials') ){
	class Benariz_Testimonials{
		public $post_type;
		public $thumb_size_name;
		public $thumb_size_array;
		
		function __construct(){
			$this->post_type = 'benariz_testimonial';
			$this->thumb_size_name = 'benariz_testimonial_thumb';
			$this->thumb_size_array = array(180, 180);
			$this->add_image_size();
			
			add_action('init', array($this, 'register_post_type'));
			add_action('init', array($this, 'register_taxonomy'));
			
			if( is_admin() ){
				add_filter('enter_title_here', array($this, 'enter_title_here'));
				add_filter('manage_'.$this->post_type.'_posts_columns', array($this, 'custom_column_headers'), 10);
				add_action('manage_'.$this->post_type.'_posts_custom_column', array($this, 'custom_columns'), 10, 2);
			}
		}
		
		function add_image_size(){
			global $_wp_additional_image_sizes;
			if( !isset($_wp_additional_image_sizes[$this->thumb_size_name]) ){
				add_image_size($this->thumb_size_name, $this->thumb_size_array[0], $this->thumb_size_array[1], true);
			}
		}
		
		function register_post_type(){
			$labels = array(
				'name' 				=> esc_html_x( 'Testimonials', 'post type general name', 'nobo-core' ),
				'singular_name' 	=> esc_html_x( 'Testimonial', 'post type singular name', 'nobo-core' ),
				'add_new' 			=> esc_html_x( 'Add New', 'testimonial', 'nobo-core' ),
				'add_new_item' 		=> esc_html__( 'Add New Testimonial', 'nobo-core' ),
				'edit_item' 		=> esc_html__( 'Edit Testimonial', 'nobo-core' ),
				'new_item' 			=> esc_html__( 'New Testimonial', 'nobo-core' ),
				'all_items' 		=> esc_html__( 'All Testimonials', 'nobo-core' ),
				'view_item' 		=> esc_html__( 'View Testimonial', 'nobo-core' ),
				'search_items' 		=> esc_html__( 'Search Testimonials', 'nobo-core' ),
				'not_found' 		=> esc_html__( 'No Testimonials Found', 'nobo-core' ),
				'not_found_in_trash'=> esc_html__( 'No Testimonials Found In Trash', 'nobo-core' ),
				'parent_item_colon' => '',
				'menu_name' 		=> esc_html__( 'Testimonials', 'nobo-core' )
			);
			$args = array(
				'labels' 			=> $labels,
				'public' 			=> false,
				'publicly_queryable'=> true,
				'show_ui' 			=> true,
				'show_in_menu' 		=> true,
				'query_var' 		=> true,
				'rewrite' 			=> array( 'slug' => $this->post_type ),
				'capability_type' 	=> 'post',
				'has_archive' 		=> 'ts_testimonials',
				'hierarchical' 		=> false,
				'supports' 			=> array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'menu_position' 	=> 5,
				'menu_icon' 		=> 'dashicons-menu'
			);
			register_post_type( $this->post_type, $args );
		}
		
		function register_taxonomy(){
			$args = array(
					'labels' => array(
								'name'                => esc_html_x( 'Categories', 'taxonomy general name', 'nobo-core' ),
								'singular_name'       => esc_html_x( 'Category', 'taxonomy singular name', 'nobo-core' ),
								'search_items'        => esc_html__( 'Search Categories', 'nobo-core' ),
								'all_items'           => esc_html__( 'All Categories', 'nobo-core' ),
								'parent_item'         => esc_html__( 'Parent Category', 'nobo-core' ),
								'parent_item_colon'   => esc_html__( 'Parent Category:', 'nobo-core' ),
								'edit_item'           => esc_html__( 'Edit Category', 'nobo-core' ),
								'update_item'         => esc_html__( 'Update Category', 'nobo-core' ),
								'add_new_item'        => esc_html__( 'Add New Category', 'nobo-core' ),
								'new_item_name'       => esc_html__( 'New Category Name', 'nobo-core' ),
								'menu_name'           => esc_html__( 'Categories', 'nobo-core' )
								)
					,'public' 				=> true
					,'hierarchical' 		=> true
					,'show_ui' 				=> true
					,'show_admin_column' 	=> true
					,'query_var' 			=> true
					,'show_in_nav_menus' 	=> false
					,'show_tagcloud' 		=> false
					);
			register_taxonomy('ts_testimonial_cat', $this->post_type, $args);
		}
		
		function enter_title_here( $title ) {
			if( get_post_type() == $this->post_type ) {
				$title = esc_html__('Enter the customer\'s name here', 'nobo-core');
			}
			return $title;
		}
		
		function get_image( $id, $size = '' ){
			$response = '';
			if( $size == '' ){
				$size = $this->thumb_size_array[0];
			}
			if ( has_post_thumbnail( $id ) ) {
				if ( ( is_int( $size ) || ( 0 < intval( $size ) ) ) && ! is_array( $size ) ) {
					$size = array( intval( $size ), intval( $size ) );
				} elseif ( ! is_string( $size ) && ! is_array( $size ) ) {
					$size = $this->thumb_size_array;
				}
				$response = get_the_post_thumbnail( intval( $id ), $size );
			} else {
				$gravatar_email = get_post_meta( $id, 'ts_gravatar_email', true );
				if ( '' != $gravatar_email && is_email( $gravatar_email ) ) {
					$response = get_avatar( $gravatar_email, $size );
				}
			}

			return $response;
		}
		
		function custom_columns( $column_name, $id ){
			global $wpdb, $post;

			$meta = get_post_custom( $id );
			switch ( $column_name ) {
				case 'image':
					$value = '';
					$value = $this->get_image( $id, 40 );
					echo esc_attr($value);
				break;
				default:
				break;

			}
		}
		
		function custom_column_headers( $defaults ){
			$new_columns = array( 'image' => esc_html__( 'Image', 'nobo-core' ) );
			$last_item = '';
			
			if( isset($defaults['date']) ) { unset($defaults['date']); }
			if( count($defaults) > 2 ) {
				$last_item = array_slice($defaults, -1);
				array_pop($defaults);
			}
			
			$defaults = array_merge($defaults, $new_columns);
			if( $last_item != '' ) {
				foreach ( $last_item as $k => $v ) {
					$defaults[$k] = $v;
					break;
				}
			}

			return $defaults;
		}
	}
}
global $ts_testimonials;
$ts_testimonials = new Benariz_Testimonials();

/*** TS Logos ***/
if( !class_exists('Benariz_Logos') ){
	class Benariz_Logos{
		public $post_type;
		public $thumb_size_name;
		public $thumb_size_array;
		
		function __construct(){
			$this->post_type = 'benariz_logo';
			$this->thumb_size_name = 'benariz_logo_thumb';
			$size_options = get_option('benariz_logo_setting', array());
			$logo_width = isset($size_options['size']['width'])?$size_options['size']['width']:180;
			$logo_height = isset($size_options['size']['height'])?$size_options['size']['height']:60;
			$crop = isset($size_options['size']['crop']) && !$size_options['size']['crop']?false:true;
			$this->thumb_size_array = array($logo_width, $logo_height, $crop);
			$this->add_image_size();
			
			add_action('init', array($this, 'register_post_type'));
			add_action('init', array($this, 'register_taxonomy'));
			
			if( is_admin() ){
				add_action('admin_menu', array( $this, 'register_setting_page' ));
			}
		}
		
		function add_image_size(){
			global $_wp_additional_image_sizes;
			if( !isset($_wp_additional_image_sizes[$this->thumb_size_name]) ){
				add_image_size($this->thumb_size_name, $this->thumb_size_array[0], $this->thumb_size_array[1], $this->thumb_size_array[2]);
			}
		}
		
		function register_post_type(){
			$labels = array(
				'name' 				=> esc_html_x( 'Logos', 'post type general name', 'nobo-core' ),
				'singular_name' 	=> esc_html_x( 'Logo', 'post type singular name', 'nobo-core' ),
				'add_new' 			=> esc_html_x( 'Add New', 'logo', 'nobo-core' ),
				'add_new_item' 		=> esc_html__( 'Add New Logo', 'nobo-core' ),
				'edit_item' 		=> esc_html__( 'Edit Logo', 'nobo-core' ),
				'new_item' 			=> esc_html__( 'New Logo', 'nobo-core' ),
				'all_items' 		=> esc_html__( 'All Logos', 'nobo-core' ),
				'view_item' 		=> esc_html__( 'View Logo', 'nobo-core' ),
				'search_items' 		=> esc_html__( 'Search Logos', 'nobo-core' ),
				'not_found' 		=> esc_html__( 'No Logos Found', 'nobo-core' ),
				'not_found_in_trash'=> esc_html__( 'No Logos Found In Trash', 'nobo-core' ),
				'parent_item_colon' => '',
				'menu_name' 		=> esc_html__( 'Logos', 'nobo-core' )
			);
			$args = array(
				'labels' 			=> $labels,
				'public' 			=> false,
				'publicly_queryable'=> true,
				'show_ui' 			=> true,
				'show_in_menu' 		=> true,
				'query_var' 		=> true,
				'rewrite' 			=> array( 'slug' => str_replace('benariz_', '', $this->post_type) ),
				'capability_type' 	=> 'post',
				'has_archive' 		=> false,
				'hierarchical' 		=> false,
				'supports' 			=> array( 'title', 'thumbnail' ),
				'menu_position' 	=> 5,
				'menu_icon' 		=> 'dashicons-menu'
			);
			register_post_type( $this->post_type, $args );
		}
		
		function register_taxonomy(){
			$args = array(
					'labels' => array(
								'name'                => esc_html_x( 'Categories', 'taxonomy general name', 'nobo-core' ),
								'singular_name'       => esc_html_x( 'Category', 'taxonomy singular name', 'nobo-core' ),
								'search_items'        => esc_html__( 'Search Categories', 'nobo-core' ),
								'all_items'           => esc_html__( 'All Categories', 'nobo-core' ),
								'parent_item'         => esc_html__( 'Parent Category', 'nobo-core' ),
								'parent_item_colon'   => esc_html__( 'Parent Category:', 'nobo-core' ),
								'edit_item'           => esc_html__( 'Edit Category', 'nobo-core' ),
								'update_item'         => esc_html__( 'Update Category', 'nobo-core' ),
								'add_new_item'        => esc_html__( 'Add New Category', 'nobo-core' ),
								'new_item_name'       => esc_html__( 'New Category Name', 'nobo-core' ),
								'menu_name'           => esc_html__( 'Categories', 'nobo-core' )
								)
					,'public' 				=> true
					,'hierarchical' 		=> true
					,'show_ui' 				=> true
					,'show_admin_column' 	=> true
					,'query_var' 			=> true
					,'show_in_nav_menus' 	=> false
					,'show_tagcloud' 		=> false
					);
			register_taxonomy('ts_logo_cat', $this->post_type, $args);
		}
		
		function register_setting_page(){
			add_submenu_page('edit.php?post_type='.$this->post_type, esc_html__('Logo Settings','nobo-core'), 
						esc_html__('Settings','nobo-core'), 'manage_options', 'nt-logo-settings', array($this, 'setting_page_content'));
		}
		
		function setting_page_content(){
			$options_default = array(
							'size' => array(
								'width' => 180
								,'height' => 60
								,'crop' => 1
							)
							,'responsive' => array(
								'break_point'	=> array(0, 300, 450, 600, 715, 900)
								,'item'			=> array(1, 2, 3, 4, 5, 6)
							)
						);
						
			$options = get_option('ts_logo_setting', $options_default);
			if(isset($_POST['ts_logo_save_setting'])){
				$options['size']['width'] = $_POST['width'];
				$options['size']['height'] = $_POST['height'];
				$options['size']['crop'] = $_POST['crop'];
				$options['responsive']['break_point'] = $_POST['responsive']['break_point'];
				$options['responsive']['item'] = $_POST['responsive']['item'];
				update_option('ts_logo_setting', $options);
			}
			if( isset($_POST['ts_logo_reset_setting']) ){
				update_option('ts_logo_setting', $options_default);
				$options = $options_default;
			}
			?>
			<h2 class="ts-logo-settings-page-title"><?php esc_html_e('Logo Settings','nobo-core'); ?></h2>
			<div id="ts-logo-setting-page-wrapper">
				<form method="post">
					<h3><?php esc_html_e('Image Size', 'nobo-core'); ?></h3>
					<p class="description"><?php esc_html_e('You must regenerate thumbnails after changing','nobo-core'); ?></p>
					<table class="form-table">
						<tbody>
							<tr>
								<th scope="row"><label><?php esc_html_e('Image width','nobo-core'); ?></label></th>
								<td>
									<input type="number" min="1" step="1" name="width" value="<?php echo esc_attr($options['size']['width']); ?>" />
									<p class="description"><?php esc_html_e('Input image width (In pixels)','nobo-core'); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label><?php esc_html_e('Image height','nobo-core'); ?></label></th>
								<td>
									<input type="number" min="1" step="1" name="height" value="<?php echo esc_attr($options['size']['height']); ?>" />
									<p class="description"><?php esc_html_e('Input image height (In pixels)','nobo-core'); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row"><label><?php esc_html_e('Crop','nobo-core'); ?></label></th>
								<td>
									<select name="crop">
										<option value="1" <?php echo ($options['size']['crop']==1)?'selected':''; ?>>Yes</option>
										<option value="0" <?php echo ($options['size']['crop']==0)?'selected':''; ?>>No</option>
									</select>
									<p class="description"><?php esc_html_e('Crop image after uploading','nobo-core'); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
					<h3><?php esc_html_e('Slider Responsive Options', 'nobo-core'); ?></h3>
					<div class="responsive-options-wrapper">
						<ul>
							<?php foreach( $options['responsive']['break_point'] as $k => $break){ ?>
							<li>
								<label><?php esc_html_e('Breakpoint from','nobo-core'); ?></label>
								<input name="responsive[break_point][]" type="number" min="0" step="1" value="<?php echo (int)$break; ?>" class="small-text" />
								<span>px</span>
								<input name="responsive[item][]" type="number" min="0" step="1" value="<?php echo (int)$options['responsive']['item'][$k]; ?>" class="small-text" />
								<label><?php esc_html_e('Items','nobo-core'); ?></label>
							</li>
							<?php } ?>
						</ul>
					</div>
					
					<input type="submit" name="ts_logo_save_setting" value="<?php esc_html_e('Save changes','nobo-core'); ?>" class="button button-primary" />
					<input type="submit" name="ts_logo_reset_setting" value="<?php esc_html_e('Reset','nobo-core'); ?>" class="button" />
				</form>
			</div>
			<script type="text/javascript">
				jQuery(function($){
					"use strict";
					$('input[name="ts_logo_reset_setting"]').on('click', function(e){
						var ok = confirm('Do you want to reset all settings?');
						if( !ok ){
							e.preventDefault();
						}
					});
				});
			</script>
			<?php
		}
	}
}
new Benariz_Logos();

/* Register Brands post type */
if( !class_exists('Benariz_Brand_Logo') ){
	class Benariz_Brand_Logo{
		public $post_type;
		
		function __construct(){
			$this->post_type = 'benariz_brand_logo';
			add_action('init', array($this, 'register_post_type'));
		}
		
		function register_post_type(){
			$labels = array(
				'name'               => _x( 'Brands', 'Post Type General Name', 'nobo-core' ),
				'singular_name'      => _x( 'Brand', 'Post Type Singular Name', 'nobo-core' ),
				'menu_name'          => __( 'Brands', 'nobo-core' ),
				'all_items'          => __( 'All Brands', 'nobo-core' ),
				'view_item'          => __( 'View Brand', 'nobo-core' ),
				'add_new_item'       => __( 'Add New Brand', 'nobo-core' ),
				'add_new'            => __( 'Add New', 'nobo-core' ),
				'edit_item'          => __( 'Edit Brand', 'nobo-core' ),
				'update_item'        => __( 'Update Brand', 'nobo-core' ),
				'search_items'       => __( 'Search Brand', 'nobo-core' ),
				'not_found'          => __( 'Not Found', 'nobo-core' ),
				'not_found_in_trash' => __( 'Not found in Trash', 'nobo-core' ),
			);
			$args = array(
				'label'               => __( 'brands', 'nobo-core' ),
				'description'         => __( 'Brand information and logos', 'nobo-core' ),
				'labels'              => $labels,
				'supports'            => array( 'title', 'thumbnail' ),
				'public'              => true,
				'hierarchical'        => false,
				'has_archive'         => true,
				'menu_position'       => 5,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-store',
				'rewrite'             => array( 'slug' => 'brands' ),
			);
			register_post_type( $this->post_type, $args );
		}
	}
}
new Benariz_Brand_Logo();


