<?php  
class TS_Shortcodes{
	
	function __construct(){
		$this->add_shortcodes();
		add_action('wp_enqueue_scripts', array($this, 'register_scripts'));
		add_action('admin_enqueue_scripts', array($this, 'register_admin_scripts'));
	}
	
	function add_shortcodes(){
		add_shortcode('benariz_recently_viewed_products', array($this, 'display_recently_viewed_products'));
		add_shortcode('benariz_top_rated_products', array($this, 'display_top_rated_products'));
		add_shortcode('benariz_related_products', array($this, 'benariz_related_products_shortcode'));
		add_shortcode('count_product_reviews', array($this, 'benariz_count_product_reviews_shortcode'));
		add_shortcode('custom_reset_password', array($this, 'benariz_custom_password_reset_page'));
		add_shortcode('custom_verification_form', array($this, 'benariz_custom_verification_shortcode'));
	}

	// related products on single product page
	function benariz_related_products_shortcode( $atts ) {
		// Shortcode attributes and defaults
		$atts = shortcode_atts( array(
			'number_of_products' => 6,
			'post_id'            => get_the_ID(),
		), $atts, 'related_products' );
	
		$post_id = intval( $atts['post_id'] );
		if ( !$post_id ) {
			$post_id = 152;
		}
	
		$number_of_products = intval( $atts['number_of_products'] );
		// Get related products based on the post ID
		$related_products = wc_get_related_products( $post_id, $number_of_products );

		// Exclude the current product from the related products list
		$related_products = array_diff( $related_products, array( $post_id ) );
	
		if ( empty( $related_products ) ) {
			return '<p>' . __( 'No related products found.', 'nobo-core' ) . '</p>';
		}
	
		// Query related products
		$args = array(
			'post_type'      => 'product',
			'orderby'        => 'post__in',
			'post__in'       => $related_products,
			'posts_per_page' => $number_of_products,
		);
	
		$query = new WP_Query( $args );
	
		if ( !$query->have_posts() ) {
			return '<p>' . __( 'No related products found.', 'nobo-core' ) . '</p>';
		}
	
		// Start output buffering
		ob_start();
	
		?>
		<section class="related__product">
			<div class="container-fluid">
				<div class="related__product-wrapper">
					<div class="related__product-title p-relative">
						<h3>You may also like</h3>
						<div class="swiper__button-wrapper p-absolute">
							<div class="active swiper-button-prev p-absolute"><i class="ri-arrow-left-line"></i></div>
							<div class="active swiper-button-next p-absolute"><i class="ri-arrow-right-line"></i></div>
						</div>
					</div>
					<div class="swiper mySwiperrr">
						<div class="swiper-wrapper">
						<?php
						while ( $query->have_posts() ) {
							$query->the_post();
							global $product;
							$product_id = $product->get_ID();
							$user_id = get_current_user_id();
							$categories_name = wc_get_product_category_list( $product_id, ', ' );
							?>
							<div class="swiper-slide">
								<div class="">
									<div class="f__product tab__product" data-product_id="<?php echo esc_attr( $product_id ); ?>" data-is-variable="<?php echo esc_attr( $product->is_type( 'variable' ) ); ?>">
										<div class="f__product-small tab__product">
											<div class="f__product-img text-center">
												<a href="<?php the_permalink(); ?>"><img class="img-fluid" src="<?php echo esc_url( wp_get_attachment_image_src( $product->get_image_id(), 'full' )[0] ); ?>" alt="tab-1"></a>
												<div class="overlay">
													<div class="icons">
														<?php
														if ( $product->is_type( 'variable' ) ) {
															echo do_shortcode( '[benariz_add_to_cart product_id="' . $product_id . '"]' );
														} else {
															if ( benariz_is_product_in_cart( $product_id ) ) {
																echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
															} else {
																echo do_shortcode( '[benariz_add_to_cart product_id="' . $product_id . '"]' );
															}
														}
														if ( benariz_is_product_in_wishlist( $user_id, $product_id ) ) {
															echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
														} else {
															echo do_shortcode( '[benariz_wishlist_button product_id="' . $product_id . '"]' );
														}
														if ( benariz_is_product_in_compare_list( $user_id, $product_id ) ) {
															echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
														} else {
															echo do_shortcode( '[benariz_compare_button product_id="' . $product_id . '"]' );
														}
														echo do_shortcode( '[benariz_quickview_button product_id="' . $product_id . '"]' );
														?>
													</div>
												</div>
											</div>
											<div class="featured__author d-flex">
												<div class="f__p-content">
													<span><?php echo wp_kses_post( $categories_name ); ?></span>
													<h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
													<ul class="d-flex color-options">
														<?php
														$attributes = $product->get_attributes();
														$first = true;

														if (isset($attributes['pa_color'])) {
															$color_terms = wc_get_product_terms($product->get_id(), 'pa_color', ['fields' => 'all']);
															
															// Only get variations if the product is of type 'variable'
															$variation_data = $product->is_type('variable') ? $product->get_available_variations() : [];
															
															// Set the default price for simple and grouped products
															$default_price = '';

															if ($product->is_type('simple')) {
																// For simple products, get the price directly
																$default_price = wc_price($product->get_price());
															} elseif ($product->is_type('grouped')) {
																// For grouped products, get the minimum price of grouped items
																$children_prices = [];
																$children = $product->get_children();
																foreach ($children as $child_id) {
																	$child_product = wc_get_product($child_id);
																	if ($child_product) {
																		$children_prices[] = $child_product->get_price();
																	}
																}
																if (!empty($children_prices)) {
																	$default_price = wc_price(min($children_prices));
																}
															}

															foreach ($color_terms as $term) {
																$color_data = get_term_meta($term->term_id, 'benariz_product_color_config', true);
																$color_data = unserialize($color_data);
																$hex_color = esc_attr($color_data['benariz_color_color'] ?? '#000');
																$color_shown = false;
																$active_class = $first ? 'active__border' : '';

																if ($product->is_type('variable')) {
																	// Loop through variations for variable products
																	foreach ($variation_data as $variation) {
																		$variation_color = sanitize_title($variation['attributes']['attribute_pa_color']);
																		$term_slug = sanitize_title($term->name);

																		// Check if variation color is set to any value or matches the term slug
																		if ($variation_color === $term_slug || $variation_color === 'any') {
																			$price = wc_price($variation['display_price']);

																			echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
																			echo '<a href="#" class="color-option ' . esc_attr($term_slug) . '" data-color="' . esc_attr($term_slug) . '" data-price="' . esc_attr($price) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
																			echo '</li>';

																			$color_shown = true;
																			$first = false;
																		}
																	}
																} else {
																	// For simple and grouped products, use the default price
																	echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
																	echo '<a href="#" class="color-option ' . esc_attr($term->slug) . '" data-color="' . esc_attr($term->slug) . '" data-price="' . esc_attr($default_price) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
																	echo '</li>';
																	$color_shown = true;
																	$first = false;
																}

																// If color wasn't shown in any variation, show it as an option
																if (!$color_shown) {
																	echo '<li class="list__color product__variation-color ' . esc_attr($active_class) . '" data-border-color="' . esc_attr($hex_color) . '">';
																	echo '<a href="#" class="color-option ' . esc_attr($term->slug) . '" data-color="' . esc_attr($term->slug) . '" data-bg-color="' . esc_attr($hex_color) . '"></a>';
																	echo '</li>';
																	$first = false;
																}
															}
														}
														?>
                                                    </ul>
												</div>
												<div class="f__p-price">
													<?php
													if ( $product->is_type( 'variable' ) ) {
														$min_price = $product->get_variation_price( 'min', true );
														?>
														<p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )) ; ?></p>
													<?php } else {
														if ( $product->is_on_sale() ) {
															?>
															<span class="old__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price())); ?></span>
															<p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_sale_price() )) ; ?></p>
														<?php } else { ?>
															<p class="current__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )) ; ?></p>
														<?php } ?>
													<?php } ?>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php } ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
		wp_reset_postdata();
		return ob_get_clean();
	}
	

	// Count product review on single product page
	function benariz_count_product_reviews_shortcode($atts) {
		// Extract attributes and set defaults
		$atts = shortcode_atts(
			array(
				'id' => get_the_ID(), // Default product ID to 0
			),
			$atts,
			'count_product_reviews'
		);
	
	
		// Get the product object
		global $product;
		$average_rating = $product->get_average_rating(); // Get the average rating
			$rating_count = $product->get_review_count(); // Get the number of reviews
		
			// Convert average rating to number of full stars, half stars, and empty stars
			$full_stars = floor($average_rating);
			$half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
			$empty_stars = 5 - $full_stars - $half_star;
		?>
	
		<div class="product__review d-flex">
							<?php 
						// Display full stars
					   
						for ($i = 0; $i < $full_stars; $i++) {
							echo '<i class="fa-sharp fa-solid fa-star"></i>';
						}
						// Display half star
						if ($half_star) {
							echo '<i class="fa-duotone fa-solid fa-star-half-stroke"></i>';
						}
						
						?>
				 <span>(<?php echo esc_html( $rating_count );?> Reviews)</span>
								
		</div>
		<?php
	}

	// Password Reset Form with Expiration and Token Validation
	function benariz_custom_password_reset_page() {
		if (isset($_GET['key']) && isset($_GET['email'])) {
			$user_email = isset($_GET['email']) ? sanitize_email(wp_unslash($_GET['email'])) : '';
			$reset_token = sanitize_text_field($_GET['key']);
			$user = get_user_by('email', $user_email);

			if ($user) {
				// Retrieve token, expiration, and usage status
				$stored_token = get_user_meta($user->ID, 'password_reset_token', true);
				$token_expiration = get_user_meta($user->ID, 'password_reset_token_expiration', true);
				$token_used = get_user_meta($user->ID, 'password_reset_token_used', true);

				// Check if the token is expired or already used
				if ($reset_token !== $stored_token || $token_used || time() > $token_expiration) {
					?>
					<div class="container">
						<div class="row">
							<div class="col-12 login__register-wrap reset__link-expired">
								<div class="error__message">
									<p class="reset__error-message">
									Error: This password reset link is invalid, expired, or has already been used. <span id="request__new-reset-link">Request a new link</span>
									</p>
								</div>
							</div>
						</div>
					</div>
					<?php
				} else {
					// Token is valid, show password reset form
					ob_start();
					?>
					<!-- Password Reset Form -->
					<section class="login__register-wrap">
						<?php
						global $benariz_option;
						$new_pass_heading = esc_html($benariz_option['benariz_acc_new_pass_heading'] ?? 'Enter your new password');
						$new_pass_text = $benariz_option['benariz_acc_new_pass_text'] ?? 'Enter your password and submit. You will receive a verification code. After entering the verification code, your password will be changed.';
						$new_pass_placeholder = $benariz_option['benariz_acc_new_pass_placeholder'] ?? esc_html__('New Password', 'nobo-core');
						$confirm_pass_placeholder = $benariz_option['benariz_acc_confirm_pass_placeholder'] ?? esc_html__('Confirm Password', 'nobo-core');
						$new_pass_button_text = esc_html($benariz_option['benariz_acc_new_pass_btn'] ?? esc_html_e( 'Set New Password', 'nobo-core' ));
						?>
						<div class="container">
							<div class="row">
								<div class="col-lg-6 col-md-6 col-sm-12 p-0">
									<div class="login__image">
										<img src="<?php echo esc_url(get_template_directory_uri()) ; ?>/assets/img/login-register.png" class="img-fluid" alt="Login Register Image" />
									</div>
								</div>
								<div class="col-lg-6 col-md-6 col-sm-12 p-0 login__right-area">
									<div class="form__wrapper">
										<div class="custom-reset-password form__field">
											<div class="logo">
												<?php
												if (function_exists('the_custom_logo')) {
													the_custom_logo();
												} else {
													echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
													bloginfo('name');
													echo '</a>';
												}
												?>
											</div>
											<h4 class="main-title"><?php echo esc_html($new_pass_heading); ?></h4>
											<p class="sub-title"><?php echo esc_html($new_pass_text); ?></p>
											
											<?php if (isset($_SESSION['password_reset_error'])): ?>
												<div class="error__message">
													<p class="reset__error-message"><?php echo esc_html($_SESSION['password_reset_error']); ?></p>
												</div>
												<?php unset($_SESSION['password_reset_error']); ?>
											<?php endif; ?>

											<form method="post" id="new_password_form">
												<p class="form__input-field">
													<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="new_password" id="new_password" placeholder="<?php echo esc_attr( $new_pass_placeholder ); ?>" required />
													<span class="password__show-icon"><i class="ri-eye-off-fill" id="toggleNewPassword" aria-hidden="true"></i></span>
												</p>
												<p class="form__input-field">
													<input type="password" name="confirm_password" id="confirm_password" placeholder="<?php echo esc_attr( $confirm_pass_placeholder ); ?>" required />
													<span class="password__show-icon"><i class="ri-eye-off-fill" id="toggleConfirmPassword" aria-hidden="true"></i></span>
												</p>
												<input type="hidden" name="reset_email" value="<?php echo esc_attr($user_email); ?>">
												<input type="hidden" name="reset_token" value="<?php echo esc_attr($reset_token); ?>">

												<div class="login__register-submit">
													<p class="form-row form-row-wide">
														<button type="submit" class="explore__btn woocommerce-button button woocommerce-form-confirm-password__submit" name="set_new_password"><?php echo esc_html($new_pass_button_text); ?></button>
													</p>
												</div>
											</form>
										</div>
									</div>
								</div> <!-- end col-lg-6 right area -->
							</div> <!-- end main row -->
						</div> <!-- end container -->
					</section>
					<?php
					return ob_get_clean();
				}
			} else {
				return '<p>Error: Invalid email address.</p>';
			}
		} else {
			return '<p>Error: Missing reset details.</p>';
		}
	}

	// Passowrd reset Verification form
	function benariz_custom_verification_shortcode($atts) {
	
		if (isset($_GET['email']) && isset($_GET['password'])) {
			$user_email = isset($_GET['email']) ? sanitize_email(wp_unslash($_GET['email'])) : '';
			$new_password = sanitize_text_field(wp_unslash($_GET['password']));

			ob_start();
			?>
			<section class="login__register-wrap">
				<?php
				global $benariz_option;
				$verification_heading = esc_html($benariz_option['benariz_acc_verification_heading'] ?? 'Enter Verification Code');
				$verification_button_text = esc_html($benariz_option['benariz_acc_verification_btn'] ?? esc_html_e( 'Verify', 'nobo-core' ));
				?>
				<div class="container">
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-12 p-0">
							<div class="login__image">
							<img src="<?php echo esc_url(get_template_directory_uri()) ; ?>/assets/img/login-register.png" class="img-fluid" alt="Login Register Image" />
							</div>
						</div>
						<div class="col-lg-6 col-md-6 col-sm-12 p-0 login__right-area">
							<div class="form__wrapper">
								<div class="form__field verification_wrapper">
									<div class="logo">
										<?php
										if (function_exists('the_custom_logo')) {
											the_custom_logo();
										} else {
											echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
											bloginfo('name');
											echo '</a>';
										}
										?>
									</div>
									<h4 class="main-title"><?php echo esc_html($verification_heading); ?></h4>
									<p class="sub-title">We’ve sent a code to <?php echo esc_attr($user_email); ?></p>
									
									<?php if (isset($_SESSION['verification_message'])): ?>
										<div class="error__message ">
											<p class="reset__error-message"><?php echo esc_html($_SESSION['verification_message']); ?></p>
										</div>
										<?php unset($_SESSION['verification_message']); ?>
									<?php endif; ?>

									<?php if (isset($_SESSION['verification_success_message'])): ?>
										<div class="success__message ">
											<p class="reset__success-message"><?php echo wp_kses_post($_SESSION['verification_success_message']); ?></p>
										</div>
										<?php unset($_SESSION['verification_success_message']); ?>
									<?php endif; ?>

									<div id="verifyForm">
										<form method="post" id="verification_form">
											<div class="verification-inputs">
											<input type="text" name="digit1" maxlength="1" required oninput="moveToNext(this, 'digit2')" />
											<input type="text" name="digit2" maxlength="1" required oninput="moveToNext(this, 'digit3')" />
											<input type="text" name="digit3" maxlength="1" required oninput="moveToNext(this, 'digit4')" />
											<input type="text" name="digit4" maxlength="1" required oninput="validateAndSubmit()" />
											</div>
											<input type="hidden" name="verification_email" value="<?php echo esc_attr($user_email); ?>">
											<input type="hidden" name="new_password" value="<?php echo esc_attr($new_password); ?>">
											
											<div class="login__register-submit">
												<p class="form-row form-row-wide">
													<button type="submit" class="explore__btn woocommerce-button button woocommerce-form-verify__submit" name="submit_verification"><?php echo esc_html($verification_button_text); ?></button>
												</p>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div> <!-- end col-lg-6 right area -->
					</div> <!-- end main row -->
				</div> <!-- end container -->
			</section>
			<?php
			return ob_get_clean();
		} else {
			return '<p>Error: Missing verification details.</p>';
		}
	}

	function display_recently_viewed_products() {
		if ( empty( $_COOKIE['woocommerce_recently_viewed'] ) ) {
			return '<p>No recently viewed products.</p>';
		}

		$viewed_products = [];

		if ( isset( $_COOKIE['woocommerce_recently_viewed'] ) && ! empty( $_COOKIE['woocommerce_recently_viewed'] ) ) {
			// Split the cookie value into an array and sanitize each item as an integer
			$product_ids = array_map( 'absint', explode( '|', wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) );
			$viewed_products = array_reverse( $product_ids );
		}

		$args = array(
			'post_type'      => 'product',
			'posts_per_page' => 5,
			'post__in'       => $viewed_products,
			'orderby'        => 'post__in'
		);

		$query = new WP_Query( $args );

		if ( ! $query->have_posts() ) {
			return '<p>No recently viewed products.</p>';
		}

		ob_start();

		echo '<ul class="recently-viewed-products">';

		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}

		echo '</ul>';

		wp_reset_postdata();

		return ob_get_clean();
    }

	// Function to display top-rated products
	function display_top_rated_products($atts) {
		ob_start();
		$atts = shortcode_atts(array(
			'number' => 5
		), $atts, 'top_rated_products');
	
		$number_of_products = intval($atts['number']);
		$top_rated_products = get_top_rated_products($number_of_products);
	
		if (!empty($top_rated_products)) {
			echo '<ul class="top-rated-products">';
			foreach ($top_rated_products as $product) {
				$product_obj = wc_get_product($product->ID);
				$rating = $product_obj->get_average_rating();
				$rating_html = wc_get_rating_html($rating, $product_obj->get_rating_count());
	
				echo '<li>';
				echo '<a href="' . esc_url(get_permalink($product->ID)) . '">';
				echo esc_attr($product->post_title);
				echo '<br />';
				echo wp_kses_post($rating_html);
				echo '</a>';
				echo '</li>';
			}
			echo '</ul>';
		} else {
			echo 'No top-rated products found.';
		}
	
		return ob_get_clean();
	}
	function register_scripts(){
		$js_dir = plugin_dir_url( __FILE__ ) . 'js';
		$css_dir = plugin_dir_url( __FILE__ ) . 'css';

		wp_deregister_style( 'swiper' ); /* remove swiper css from other plugins */
		wp_dequeue_style( 'swiper' );

		wp_enqueue_style( 'swiper', $css_dir . '/swiper-bundle.min.css', array(), BENARIZ_VERSION );
		
		wp_enqueue_script( 'ts-script', $js_dir . '/themesky.js', array('jquery'), BENARIZ_VERSION, true );

     
		
		wp_enqueue_script( 'swiper', $js_dir . '/swiper-bundle.min.js', array(), BENARIZ_VERSION, true );

        wp_enqueue_style( 'slick-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css' );
        wp_enqueue_script( 'slick-carousel', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array( 'jquery' ), '1.8.1', true );
		
	
        wp_enqueue_script( 'custom-product-carousel', $js_dir . '/custom-product-carousel.js', array(), BENARIZ_VERSION, true );
		wp_register_script( 'isotope', $js_dir . '/isotope.min.js', array(), BENARIZ_VERSION, true );
		
		if( defined('ICL_LANGUAGE_CODE') ){
			$ajax_uri = admin_url('admin-ajax.php?lang='.ICL_LANGUAGE_CODE, 'relative');
		}
		else{
			$ajax_uri = admin_url('admin-ajax.php', 'relative');
		}
		$data = array(
			'ajax_uri'						=> $ajax_uri
			,'blog_nonce'					=> wp_create_nonce( 'ts-blog-nonce' )
			,'product_tabs_nonce'			=> wp_create_nonce( 'ts-product-tabs-nonce' )
			,'elementor_lazy_load_nonce'	=> wp_create_nonce( 'ts-elementor-lazy-load-nonce' )
		);
		wp_localize_script('ts-script', 'themesky_params', $data);
	}
	
	function register_admin_scripts(){
		global $post_type;
		$css_dir = plugin_dir_url( __FILE__ ).'css';
		
		//wp_enqueue_style( 'ts-admin-style', $css_dir . '/admin.css', array(), BENARIZ_VERSION );
		
		if( !empty($post_type) && is_string($post_type) && 'ts_size_chart' == $post_type ){
			wp_enqueue_style( 'select2', $css_dir . '/select2.css', array(), BENARIZ_VERSION );
		}
	}


	
	
}
new TS_Shortcodes();
?>