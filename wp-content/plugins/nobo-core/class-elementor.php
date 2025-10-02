<?php  
if( !defined('ABSPATH') ){
    exit; // Exit if accessed directly.
}

class Benariz_Elementor_Addons{
	
	function __construct(){
		require_once 'elementor/ajax-functions.php';
		
		require_once 'elementor/autocomplete-control.php';
		
		require_once 'elementor/custom-icons.php';
		
		$this->add_ajax_actions();
		
		add_action( 'elementor/elements/categories_registered', array( $this, 'add_category' ) );
		
		add_action( 'elementor/widgets/register', array( $this, 'include_widgets' ) );
		
		//add_action( 'elementor/editor/before_enqueue_styles', array( $this, 'editor_before_enqueue_styles' ) );
		
		add_action( 'elementor/editor/after_register_scripts', array( $this, 'editor_after_register_scripts' ) );
		
		add_action( 'elementor/controls/controls_registered', array( $this, 'register_controls' ) );

		// wp-mail for password reset
		add_action( 'init', array( $this, 'benariz_handle_password_reset_request' ) );
		add_action( 'init', array( $this, 'handle_set_new_password' ) );
		
	}

	function benariz_handle_password_reset_request() {
		global $reset_status;
		global $user_reset_email;
	
		if (isset($_POST['reset_password'])) {
			if(isset($_POST['reset_email'])) {
				$user_email = sanitize_email(wp_unslash($_POST['reset_email']));
			}
			$user = get_user_by('email', $user_email);
	
			if ($user) {
				// Generate a unique token and store it in user meta
				$reset_token = wp_generate_password(20, false); 
				update_user_meta($user->ID, 'password_reset_token', $reset_token);
				update_user_meta($user->ID, 'password_reset_token_expiration', time() + DAY_IN_SECONDS); 
				update_user_meta($user->ID, 'password_reset_token_used', false); 
	
				// Create the reset link
				$reset_link = add_query_arg(['key' => $reset_token, 'email' => $user_email], home_url('/custom-reset-password'));
	
				// Send email
				$subject = 'Password Reset Request';
				$message = "Click the following link to reset your password: $reset_link\n\nThis link will expire in 24 hours.";
				wp_mail($user_email, $subject, $message);
	
				$reset_status = 'success';
				$user_reset_email = $user_email;
			} else {
				$reset_status = 'error';
			}
		}
	}

	/**
     * Handle the password reset form submission and verification
     */
    public function handle_set_new_password() {
        if (isset($_POST['set_new_password'])) {
            $new_password = isset($_POST['new_password']) ? sanitize_text_field(wp_unslash($_POST['new_password'])) : '';
			$confirm_password = isset($_POST['confirm_password']) ? sanitize_text_field(wp_unslash($_POST['confirm_password'])) : '';
			$user_email = isset($_POST['reset_email']) ? sanitize_email(wp_unslash($_POST['reset_email'])) : '';
			$reset_token = isset($_POST['reset_token']) ? sanitize_text_field(wp_unslash($_POST['reset_token'])) : '';


			global $benariz_option;
			$new_pass_mismatch_error = $benariz_option['benariz_acc_new_pass_mismatch_error'] ?? esc_html_e( 'Error: Passwords do not match.', 'nobo-core' );
			
            // Check if passwords match
            if ($new_password !== $confirm_password) {
                $_SESSION['password_reset_error'] = esc_html($new_pass_mismatch_error);
                return;
            }

            $user = get_user_by('email', $user_email);
            if ($user) {
                $stored_token = get_user_meta($user->ID, 'password_reset_token', true);
                $token_used = get_user_meta($user->ID, 'password_reset_token_used', true);
                $token_expiration = get_user_meta($user->ID, 'password_reset_token_expiration', true);

                // Check if the token is valid
                if ($reset_token === $stored_token && !$token_used && time() <= $token_expiration) {
                    $verification_code = wp_rand(1000, 9999);
                    update_user_meta($user->ID, 'password_reset_code', $verification_code);

                    $this->send_verification_email($user_email, $verification_code);

                    // Redirect to verification page with email and password as query params
                    $this->redirect_to_verification_page($user_email, $new_password);
                } else {
                    $_SESSION['password_reset_error'] = 'Error: Invalid or expired reset token.';
                }
            } else {
                $_SESSION['password_reset_error'] = 'Error: Email not found.';
            }
        }
    }

    /**
     * Send verification email with the verification code
     *
     * @param string $user_email
     * @param int $verification_code
     */
    private function send_verification_email($user_email, $verification_code) {
        $subject = 'Your Password Reset Verification Code';
        $message = "Your 4-digit verification code is: $verification_code";
        wp_mail($user_email, $subject, $message); // Use wp_mail to send the verification email
    }

    /**
     * Redirect user to verification page
     *
     * @param string $user_email
     * @param string $new_password
     */
    private function redirect_to_verification_page($user_email, $new_password) {
        $verification_page_url = home_url('/password-verification'); 
        $redirect_url = add_query_arg([
            'email' => urlencode($user_email),
            'password' => urlencode($new_password)
        ], $verification_page_url);

        wp_redirect($redirect_url);
        exit;
    }
	
	// function editor_before_enqueue_styles(){
	// 	$css_dir = plugin_dir_url( __FILE__ ) . 'css';
		
	// 	wp_enqueue_style( 'nt-admin-style', $css_dir . '/admin.css', array(), BENARIZ_VERSION );
	// }
	
	function editor_after_register_scripts(){
		$js_dir = plugin_dir_url( __FILE__ ) . 'js';

		wp_register_script( 'isotope', $js_dir . '/isotope.min.js', array(), BENARIZ_VERSION, true );
	}
	
	function add_ajax_actions(){
		add_action('wp_ajax_ts_blogs_load_items', 'ts_get_blog_items_content');
		add_action('wp_ajax_nopriv_ts_blogs_load_items', 'ts_get_blog_items_content');
		
		add_action('wp_ajax_ts_get_product_content_in_category_tab', 'ts_get_product_content_in_category_tab');
		add_action('wp_ajax_nopriv_ts_get_product_content_in_category_tab', 'ts_get_product_content_in_category_tab');
		
		add_action('wp_ajax_ts_elementor_autocomplete_load_options', array($this, 'autocomplete_load_options'));
		add_action('wp_ajax_nopriv_ts_elementor_autocomplete_load_options', array($this, 'autocomplete_load_options'));
		
		add_action('wp_ajax_ts_elementor_autocomplete_query', array($this, 'autocomplete_query'));
		add_action('wp_ajax_nopriv_ts_elementor_autocomplete_query', array($this, 'autocomplete_query'));
		
		add_action('wp_ajax_ts_elementor_lazy_load', array($this, 'elementor_lazy_load'));
		add_action('wp_ajax_nopriv_ts_elementor_lazy_load', array($this, 'elementor_lazy_load'));

		//sz ajax product tab
		add_action('wp_ajax_load_products_tab', array($this, 'load_products_tab'));
		add_action('wp_ajax_nopriv_load_products_tab', array($this, 'load_products_tab'));
	}
	
	function load_products_tab() {
		$tab = isset($_POST['tab']) ? intval($_POST['tab']) : 0;
        $products_per_tab = isset($_POST['products_per_tab']) ? intval($_POST['products_per_tab']) : 0;
		$carousel = $_POST['carousel'] === 'yes' ? 'yes' : 'no';
	
		$args = [
			'post_type' => 'product',
			'posts_per_page' => $products_per_tab,
		];
	
		switch ($tab) {
			case 0: // New Arrival
				$args['orderby'] = 'date';
				$args['order'] = 'DESC';
				break;
			case 1: // Hot Sales
				// Example: Query by sales count (adjust query as needed)
				$args['meta_key'] = 'total_sales';
				$args['orderby'] = 'meta_value_num';
				$args['order'] = 'DESC';
				break;
			case 2: // Regular Stock
				// Example: Regular products (adjust as needed)
				$args['meta_query'] = [
					[
						'key' => '_sale_price',
						'value' => 0,
						'compare' => '>',
						'type' => 'NUMERIC',
					],
				];
				break;
			case 3: // Top Rated
				$args['meta_key'] = '_wc_average_rating';
				$args['orderby'] = 'meta_value_num';
				$args['order'] = 'DESC';
				break;
			default:
				break;
		}
	
		$query = new WP_Query($args);
	
		if ($query->have_posts()) {
			echo '<div class="container">';
			echo '<div class="row products ' . ($carousel ? 'carousel' : '') . '">';
			while ($query->have_posts()) {
				$query->the_post();
				global $product;
				?>
				<div class="product col-lg-3">
					<?php echo get_the_post_thumbnail($product->get_id(), 'medium'); ?>
					<h2><?php the_title(); ?></h2>
					<span class="category"><?php echo esc_attr(wc_get_product_category_list($product->get_id())); ?></span>
					<span class="price"><?php echo esc_attr($product->get_price_html()); ?></span>
					<button class="add-to-cart" data-product_id="<?php echo esc_attr($product->get_id()); ?>">Add to Cart</button>
				</div>
				<?php
			}
			echo '</div>';
			echo '</div>';
		} else {
			echo '<p>' . esc_attr(__('No products found', 'nobo-core')) . '</p>';
		}
	
		wp_die();
	}
	function register_controls(){
		$controls_manager = \Elementor\Plugin::$instance->controls_manager;
		$controls_manager->register( new Benariz_Elementor_AutoComplete_Control() );
	}
	
	function add_category(){
		Elementor\Plugin::instance()->elements_manager->add_category(
            'nt-elements'
            ,array(
                'title' 	=> esc_html__( 'SZ Elements', 'nobo-core' )
                ,'icon'  	=> 'fa fa-plug'
            )
		);
	}
	
	function include_widgets( $widgets_manager ){
		require_once 'elementor/class-base-widget.php';
		
		$general_elements = array(
			'class-banner-widget',
			'class-infobox-widget02',
			'class-blog-widget',
			'class-slider-widget',
			'class-subscription-form-widget',
			'class-team-members-widget',
			'class-heading-widget',
			'class-nav-menus-widget',
			'class-subscribe-form',
			'class-shop-now-button',
			'class-brand-carousel',
			'class-tab-widget',
			'class-blog-counter',
			'class-brand-carousel',
			'class-tab-widget',
			'class-counter-widget',
			'class-popup-widget',
			'class-countdown-widget',
			'class-contact-form',
			'class-image-carousel',
			'class-marquee-widget',
			'class-pricing-table',
			'class-nt-pricing-table1',
			'class-parallax-widget',
			'class-testimonial-widget',
			'class-faq-widget',
			'class-list-elements',
			'class-table-widget',
			'class-popup-gallery',
			'class-image-gallery-widget',
			'class-recent-posts-widget',
			'class-discount-card-widget',
			'class-from-subscribe-widget',
		);
		
		if( class_exists('MC4WP_MailChimp') ){
            array_push($general_elements, 'mailchimp');
        }
		
		$general_elements = apply_filters( 'benariz_general_elements_array', $general_elements );
		foreach( $general_elements as $element ){
			$path = plugin_dir_path( __FILE__ ) . '/elementor/general/' . $element . '.php';
			if( file_exists( $path ) ){
				require_once $path;
			}
		}
		
		$woocommerce_elements = array(
			'class-ajax-products-tab-widget'
			,'class-list-product-category-widget'
			,'class-product-carousel-widget'
			,'class-single-product-widget'
			,'class-product-carousel'
			,'class-products-category'
			,'class-product-type-widget'
			,'class-product-gallery-flip-widget'
			,'class-product-grid'
			,'class-upcoming-product'
			,'class-special-day-offer'
			,'class-best-deal'
			,'class-product-tab'
			,'class-hotspot-product'

		);
		
		$woocommerce_elements = apply_filters( 'benariz_woocommerce_elements_array', $woocommerce_elements );
		foreach( $woocommerce_elements as $element ){
			$path = plugin_dir_path( __FILE__ ) . '/elementor/woocommerce/' . $element . '.php';
			if( file_exists( $path ) ){
				require_once $path;
			}
		}
	}
	
	function autocomplete_load_options(){
		check_ajax_referer( 'nt-elementor-autocomplete-nonce', 'security' );
		
		if( isset( $_POST['selected_values'] ) ){
			$results = array();
			
			$query_type = $_POST['query_type'];
			$query_name = $_POST['query_name'];
			$include = explode( ',', $_POST['selected_values'] );
			
			if( $query_type == 'post' ){
				$args = array(
					'post_type'			=> $query_name
					,'post_status'		=> 'publish'
					,'posts_per_page'	=> -1
					,'post__in'			=> $include
					,'orderby'			=> 'post__in'
				);
				
				$posts = new WP_Query( $args );
				if( $posts->have_posts() ){
					$results['ids'] = array();
					$results['names'] = array();
					foreach( $posts->posts as $p ){
						$results['ids'][] 	= $p->ID;
						$results['names'][] = $this->autocomplete_format_name( $p->post_title, $p->ID );
					}
					die( wp_json_encode($results) );
				}
			}
			else{ /* taxonomy */
				$args = array(
					'taxonomy'		=> $query_name
					,'hide_empty'	=> false
					,'fields'		=> 'id=>name'
				);
				
				$args['include'] = $include;
				$args['orderby'] = 'include';
				
				$terms = get_terms( $args );
				
				if( is_array($terms) && !empty($terms) ){
					$results['ids'] = array_keys( $terms );
					$results['names'] = array_values( $terms );
					
					foreach( $results['names'] as $k => $name ){
						$results['names'][$k] = $this->autocomplete_format_name( $name, $results['ids'][$k] );
					}
					
					die( wp_json_encode($results) );
				}
			}
		}
		
		die(0);
	}
	
	function autocomplete_query(){
		check_ajax_referer( 'nt-elementor-autocomplete-nonce', 'security' );
		
		$results = array();
		
		if( isset( $_GET['search_term'] ) ){
			$search_term = esc_sql( $_GET['search_term'] );
			$query_type = $_GET['query_type'];
			$query_name = $_GET['query_name'];

			if( $query_type == 'post' ){
				$args = array(
					'post_type'			=> $query_name
					,'post_status'		=> 'publish'
					,'posts_per_page'	=> -1
					,'s'				=> $search_term
				);
				
				$posts = new WP_Query( $args );
				if( $posts->have_posts() ){
					foreach( $posts->posts as $p ){
						$results[] 	= array( 'id' => $p->ID, 'text' => $this->autocomplete_format_name( $p->post_title, $p->ID ) );
					}
				}
			}
			else{ /* taxonomy */
				$args = array(
					'taxonomy'		=> $query_name
					,'hide_empty'	=> false
					,'fields'		=> 'id=>name'
					,'name__like'	=> $search_term
				);
				
				$terms = get_terms( $args );
				if( is_array($terms) ){
					foreach( $terms as $id => $name ){
						$results[] = array( 'id' => $id, 'text' => $this->autocomplete_format_name( $name, $id ) );
					}
				}
			}
		}
		
		die( wp_json_encode($results) );
	}
	
	function autocomplete_format_name( $name, $id ){
		return $name . ' [' . esc_html__('ID', 'nobo-core') . ': ' . $id . ']';
	}
	
	function elementor_lazy_load(){
		check_ajax_referer( 'nt-elementor-lazy-load-nonce', 'security' );
		
		if( !( isset($_POST['widget_id']) && $widget_id = sanitize_text_field( $_POST['widget_id'] ) ) ){
			wp_send_json_error( esc_html__('Widget id is invalid', 'nobo-core') );
		}
		
		if( !( isset($_POST['post_id']) && $post_id = absint( $_POST['post_id'] ) ) ){
			wp_send_json_error( esc_html__('Post id is invalid', 'nobo-core') );
		}
		
		$document_data = '';

		$document = \Elementor\Plugin::instance()->documents->get( $post_id );
		
		if( $document ){
			$document_data = $document->get_elements_data();
		}
		
		if( empty( $document_data ) ){
			wp_send_json_error( esc_html__('Can not get document data', 'nobo-core') );
		}
		
		$findings = array();

		\Elementor\Plugin::instance()->db->iterate_data( $document_data, function( $element ) use ( $widget_id, &$findings ){
			if( $widget_id === $element['id'] ){
				$findings[] = $element;
			}
		});
		
		if( !( isset($findings[0]) && $widget_data_instance = $findings[0] ) ){
			wp_send_json_error( esc_html__('No element found in document', 'nobo-core') );
		}
		
		$widget_data_instance['settings']['lazy_load'] = '';
		
		$new_widget = \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data_instance );
		
		do_action('benariz_elementor_lazy_load_get_content_before');
		
		ob_start();
		$new_widget->print_element();
		$widget_data = ob_get_clean();
		
		if( empty($widget_data) ){
			wp_send_json_error( esc_html__('Empty element data!', 'nobo-core') );
		}

		wp_send_json_success( $widget_data );
	}
}
new Benariz_Elementor_Addons();