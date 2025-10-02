<?php
global $benariz_option;


 $topbar_switcher = isset($benariz_option['benariz-header-topbar']) ? $benariz_option['benariz-header-topbar'] : '';
 $topbar_promo_text_1 = isset($benariz_option['benariz-topbar-text-1']) ? $benariz_option['benariz-topbar-text-1'] : '';
 $topbar_promo_text_2 = isset($benariz_option['benariz-topbar-text-2']) ? $benariz_option['benariz-topbar-text-2'] : '';
 $topbar_promo_text_3 = isset($benariz_option['benariz-topbar-text-3']) ? $benariz_option['benariz-topbar-text-3'] : '';
 $call_center_number = isset($benariz_option['benariz-hotline-number']) ? $benariz_option['benariz-hotline-number'] : '';
 $header_contact_number = isset($benariz_option['benariz-contact-no']) ? $benariz_option['benariz-contact-no'] : '';
 $support_text = isset($benariz_option['benariz-support-text']) ? $benariz_option['benariz-support-text'] : '';

 $header_location_icon = isset($benariz_option['benariz-location-icon']) ? $benariz_option['benariz-location-icon'] : '';
 $header_location_text = isset($benariz_option['benariz-location-text']) ? $benariz_option['benariz-location-text'] : '';
 $header_location_url = isset($benariz_option['benariz-location-url']) ? $benariz_option['benariz-location-url'] : '';

?>

<!-- header area start -->
      <header>
         <div class="header__area">
            <div class="header__wrapper">
               <?php if($topbar_switcher){ ?>
               <div class="header__top-area">
                  <div class="container-fluid">
                     <div class="row align-items-center">
                        <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-7 col-sm-7 col-12">
                           <div class="top__nav">
                              <ul>
                              <?php
                              wp_nav_menu(array(
                                       'theme_location' => 'top_header',
                                       'container' => false,
                                       'menu_class' => '',
                                       'items_wrap' => '<ul>%3$s</ul>',
                                    ));
                              ?>
                              </ul>
                           </div>
                        </div>
                        <div class="col-xxl-6 col-xl-4 col-lg-5 text-center d-none d-xxl-block d-xl-block d-lg-block text-center">
                           <div class="header__notification">
                              <p class="notification_header"><?php echo esc_html($topbar_promo_text_1); ?></p>
                              <p class="notification_header"><?php echo esc_html($topbar_promo_text_2); ?></p>
                              <p class="notification_header"><?php echo esc_html($topbar_promo_text_3); ?></p>
                           </div>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-3 col-md-5 col-sm-5 col-12 ">
                           <div class="lanCur__changer justify-content-end d-flex">
                              <i class="<?php echo esc_attr($header_location_icon); ?>"></i>
                             <a href="<?php echo esc_url($header_location_url); ?>"><p><?php echo esc_html($header_location_text); ?></p></a> 
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <?php } ?>
               <div class="header__mid-area">
                  <div class="container-fluid">
                     <div class="row align-items-center justify-content-center ">
                        <div class="col-xxl-3 col-xl-4 col-lg-3 col-md-7 col-sm-7 col-12">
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
                        <div class="col-xxl-6 col-xl-4 col-lg-4 d-none d-xxl-block d-xl-block d-lg-block text-center">
                              <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                                 <div class="search__bar">
                                    <div class="search__category">
                                       <div class="search__feild d-flex">
                                          <input type="hidden" name="post_type" value="product" />	
                                          <input type="search" class="search-field" name="s" placeholder="Search a item" value="<?php echo get_search_query(); ?>">
                                          <button type="button" id="voice-search-btn"><i class="ri-mic-line"></i></button>
                                          <button type="submit" class="search-submit search__icon">
                                          <i class="ri-search-line"></i>
                                          </button>
                                          <div class="search-suggestions"></div>
                                       </div>
                                    </div>
                                 </div>
                                 
                              </form>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-lg-5 col-md-5 col-sm-5 col-12 ">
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
                                 <a href="<?php echo esc_url(get_site_url()); ?>/my-wishlist"><li class="wishlist"><span class="wishlist-count"><?php echo esc_html($wishlist_count_total); ?></span><i class="ri-heart-3-line"></i>Wishlist</li></a>
								         <a href="<?php echo esc_url(get_site_url()); ?>/cart"><li class="shop"><i class="ri-shopping-cart-2-line"></i><span class="sz-cart-total"><?php echo wp_kses_post($cart_totals); ?></span> <span class="cart-count"><?php echo esc_html($cart_count); ?></li></a>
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
                                             <span><?php echo esc_attr( ucfirst( strtolower( $username ) ) ); ?></span>
                                             <?php

                                          } else {
                                             ?>
                                              <i class="ri-user-3-line"></i>
                                              <span class="not__login-username"><?php echo esc_attr( ucfirst( strtolower( $username ) ) ); ?></span>
                                             <?php

                                          }
                                       } else {
                                          ?>
                                           <i class="ri-user-3-line"></i>
                                           <span class="not__login-username">Login</span>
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
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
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
               </div>
               <div class="header__main-area">
                  <div class="container-fluid">
                     <div class="row align-items-center">
                        <div class="col-xxxl-3 col-xxl-3 col-xl-3 col-lg-3 col-md-2 col-sm-2 col-10 text-end">
                           <div class="dropdown__multilevel-menu">
                              <div class="dropdown__menu-toggle text-end">
                                 <span><i class="ri-menu-2-line"></i></span><span class="all_categories">Browse Categories</span>
                              </div>
                              <nav>
                              <div class="dropdown__menu-content">
                                 <!-- Add 'All Categories' item as static text -->
                                 <ul class="menu">
                                       <li class="all-categories-item">
                                          <div class="all__categories-text">
                                             <span><i class="ri-menu-2-line"></i></span>
                                             <span class="all_categories">Browse All Categories</span>
                                             <span><i class="ri-arrow-down-s-line"></i></span>
                                          </div>
                                          <?php
                                          wp_nav_menu(array(
                                             'theme_location' => 'category-dropdown', // Use the registered menu slug
                                             'walker'        => new My_Custom_Walker_Category_Menu(),
                                             'items_wrap'    => '<ul class="sub-menu">%3$s</ul>', // Adjust the wrap for submenu
                                             'depth'         => 2, // Set depth for multi-level menu
                                             'container'     => 'div', 
                                             'container_class' => 'dropdown__category-menu',
                                          ));
                                          ?>
                                       </li>
                                 </ul>
                              </div>
                              </nav>
                           </div>
                        </div>
                        <div class="col-xxxl-6 col-xxl-7 col-xl-9 col-lg-9 col-md-10 col-sm-10 col-2">
                           <div class="main__menu">
                              <div class="menu-toggle text-end">
                                 <span><i class="ri-menu-3-line"></i></span>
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
                        <div class="col-xxxl-3 col-xxl-2 d-none d-xxxl-block d-xxl-block">
                           <div class="support__center d-flex align-items-center">
                              <i class="ri-customer-service-line"></i>
                              <div class="help__no">
                                 <a href="tel:<?php echo esc_attr( $header_contact_number ); ?>"><span><?php echo esc_html($call_center_number); ?></span>
                                 <p><?php echo esc_html($support_text); ?></p></a>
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