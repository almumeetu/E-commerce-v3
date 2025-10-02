<?php
global $benariz_option;


 $topbar_switcher = isset($benariz_option['benariz-header-topbar']) ? $benariz_option['benariz-header-topbar'] : '';
 $topbar_promo_text_1 = isset($benariz_option['benariz-topbar-text-1']) ? $benariz_option['benariz-topbar-text-1'] : '';
 $topbar_promo_text_2 = isset($benariz_option['benariz-topbar-text-2']) ? $benariz_option['benariz-topbar-text-2'] : '';
 $topbar_promo_text_3 = isset($benariz_option['benariz-topbar-text-3']) ? $benariz_option['benariz-topbar-text-3'] : '';

 $header_button_text = isset($benariz_option['benariz-button-text']) ? $benariz_option['benariz-button-text'] : '';
 $header_button_url = isset($benariz_option['benariz-button-url']) ? $benariz_option['benariz-button-url'] : '';
 $header_contact_number = isset($benariz_option['benariz-contact-no']) ? $benariz_option['benariz-contact-no'] : '';
 $call_center_number = isset($benariz_option['benariz-hotline-number']) ? $benariz_option['benariz-hotline-number'] : '';

 $facebook_url = isset($benariz_option['benariz-facebook-url']) ? $benariz_option['benariz-facebook-url'] : '';
 $instagram_url = isset($benariz_option['benariz-intagram-url']) ? $benariz_option['benariz-intagram-url'] : '';
 $linkedin_url = isset($benariz_option['benariz-linkedin-url']) ? $benariz_option['benariz-linkedin-url'] : '';
 $x_url = isset($benariz_option['benariz-x-url']) ? $benariz_option['benariz-x-url'] : '';
?>

    <header>
        <div class="header__area header__area-v4">
            <div class="header__wrapper">
				<?php if($topbar_switcher){ ?>
                <div class="header__top-area">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-5 col-sm-7 col-12">
                                <div class="top__nav">
                                    <a href="tel:<?php echo esc_attr( $header_contact_number ); ?>"><p class="m-0">Call Us 24/7: <span><?php echo esc_html( $call_center_number ); ?></span> </p></a>
                                </div>
                            </div>
                            <div
                                class="col-xxl-6 col-xl-4 col-lg-5 text-center d-none d-xxl-block d-xl-block d-lg-block text-center">
                                <div class="header__notification">
									<p class="notification_header"><?php echo esc_html($topbar_promo_text_1); ?></p>
									<p class="notification_header"><?php echo esc_html($topbar_promo_text_2); ?></p>
									<p class="notification_header"><?php echo esc_html($topbar_promo_text_3); ?></p>
								</div>
                            </div>
                            <div class="col-xxl-3 col-xl-4 col-lg-3 col-md-7 col-sm-5 col-12 ">
                                <div class="top__nav-social">
									<ul>
                                        <li><a href="<?php echo esc_url( $facebook_url ); ?>"><i class="ri-facebook-fill"></i></a></li>
                                        <li><a href="<?php echo esc_url( $instagram_url ); ?>"><i class="ri-instagram-line"></i></a></li>
                                        <li><a href="<?php echo esc_url( $linkedin_url ); ?>"><i class="ri-linkedin-fill"></i></a></li>
                                        <li><a href="<?php echo esc_url( $x_url ); ?>"><i class="ri-twitter-x-line"></i></a></li>
                                    </ul>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
				<?php } ?>
                <div class="header__mid-area">
                    <div class="container-fluid">
                        <div class="row align-items-center header-main-menu">
                            <div class="header__main-area col-xxl-5 col-xl-6 col-lg-7 col-md-1 col-sm-2">
                                <div class="main__menu">
									<div class="menu-toggle text-start">
										<span><i class="ri-menu-2-line"></i></span>
									</div>
									<nav id="nav">
										<div class="menu-content">
											<span class="back-btn">&larr; Back</span> <!-- Back Button for Mobile -->
											<!-- <span class="close-menu">&times;</span>  -->
											<?php
											wp_nav_menu(array(
												'theme_location' => 'primary',
												'container' => 'div',
												'container_class' => 'main-menu',
												'menu_class' => 'menu',
												'items_wrap' => '<ul class="menu-items">%3$s</ul>',
												'walker' => new My_Custom_Walker_Nav_Menu()
											));
											?>
										</div>
									</nav>
								</div>
                            </div>

                            <div class="col-xxxl-2 col-xxl-2 col-xl-2 col-lg-2 col-md-3 col-sm-4">	
                                <div class="logo">
                                    <?php
									if (function_exists('the_custom_logo')) {
										the_custom_logo();
									} else {
										// Fallback: You can add an image as a default logo or the site title if no logo is set
										echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
										bloginfo('name');
										echo '</a>';
									}
									?>
                                </div>
                            </div>
                            <div class="col-xxxl-5 col-xxl-5 col-xl-4 col-lg-3 col-md-8 col-sm-6 account__area-wrapper">
								<div class="search-overlay">
									<div class="search-overlay-content">
										<button class="close-search">
											<i class="ri-close-line"></i> 
										</button>
										<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" onsubmit="return adjustCategoryParam();">
												<div class="search__bar">
													<div class="search__category">
													<div class="search__feild d-flex">
														<input type="hidden" name="post_type" value="product" />	
														<input type="search" class="search-field" name="s" placeholder="Search a item" value="<?php echo get_search_query(); ?>">
														<button type="button" id="voice-search-btn"><i class="ri-mic-line"></i></button>
														<button type="submit" class="search-submit search__icon">
														<img src="<?php echo get_template_directory_uri(); ?>/assets/img/icon/search-refraction.png" alt="Search">
														</button>
														<div class="search-suggestions"></div>
													</div>
													</div>
												</div>
										</form>
									</div>
								</div>
                                <div class="wishlist__account">
                                    <ul>
										<?php
										$wishlist_count = get_wishlist_count();
										if(!empty($wishlist_count)) {
											$wishlist_count_total = $wishlist_count;
										} else {
											$wishlist_count_total = 0;
										}
										$cart_count = WC()->cart->get_cart_contents_count();
										$cart_totals = WC()->cart->get_cart_total();
										?>
										<li class="search-icon-li">
											<button class="search-icon">
											<i class="ri-search-line"></i>
											</button>
										</li>
										<a href="<?php echo esc_url(get_site_url()); ?>/my-account">
											<li class="account">
											<?php
											$current_user_id = get_current_user_id();
											$user_info = get_userdata($current_user_id);
											if ($user_info) {
												$username = $user_info->user_login;
											}
											$profile_picture = get_user_meta($current_user_id, 'profile_picture', true);
											?>
											<?php
											if(is_user_logged_in()) {
												if ($profile_picture) {
													?>
													<img id="profile-picture-preview" src="<?php echo esc_url($profile_picture); ?>" alt="Profile Picture" />
													<?php

												} else {
													?>
													<i class="ri-user-3-line"></i>
													<?php

												}
											} else {
												?>
												<i class="ri-user-3-line"></i>
												<?php
											}
											?>
										
												<!-- Dropdown content -->
											<?php   if ( is_user_logged_in() ) {
												?>
												<div class="dropdown-content">
													<a href="<?php echo esc_url(get_site_url()); ?>/my-account/orders">Orders</a>
													<a href="<?php echo esc_url(get_site_url()); ?>/my-account/edit-address">Address</a>
													<a href="<?php echo esc_url(get_site_url()); ?>/my-account/edit-account">Account Settings</a>
													<a href="<?php echo esc_url(get_site_url()); ?>/my-account/my-notification">Notifications</a>
													<a href="<?php echo esc_url(get_site_url()); ?>/my-account/my-promo-code">Promo Code</a>
													<a href="<?php echo wp_logout_url(); ?>">Logout</a>
												</div>
												<?php
											}
											?>
											</li>
										</a>
										<a href="<?php echo esc_url(get_site_url()); ?>/cart"><li class="shop"><i class="ri-shopping-cart-2-line"></i><span class="cart-count"><?php echo esc_html($cart_count); ?></span></li></a>
										<a href="<?php echo esc_url(get_site_url()); ?>/my-wishlist"><li class="wishlist"><span class="wishlist-count"><?php echo esc_html($wishlist_count_total); ?></span><i class="ri-heart-3-line"></i></li></a>		 
									</ul>
                                    <div class="buttom__wrapper">
                                        <a href="<?php echo esc_url($header_button_url); ?>" class="jewelry__btn"><?php echo esc_html($header_button_text); ?><i class="ri-arrow-right-up-line"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header area end -->