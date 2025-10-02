<?php
/**
 * Plugin Name: NT Wishlist
 * Plugin URI: http://nobo.com
 * Description: Adds wishlist functionality to WooCommerce.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-wishlist
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

function create_wishlist_table()
{
    global $wpdb;

    if (is_multisite()) {
        // Loop through each blog and create the table
        $blog_ids = get_sites(array('fields' => 'ids'));
        foreach ($blog_ids as $blog_id) {
            switch_to_blog($blog_id);
            benariz_create_table();
            restore_current_blog();
        }
    } else {
        benariz_create_table();
    }
}

// Helper function to create wishlist table
function benariz_create_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'wishlist';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        user_id mediumint(9) NOT NULL,
        product_id mediumint(9) NOT NULL,
        quantity mediumint(9) NOT NULL,
        date_added datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

register_activation_hook(__FILE__, 'create_wishlist_table');

function benariz_on_new_site_create($new_site)
{
    if (isset($new_site->blog_id)) {
        switch_to_blog($new_site->blog_id);
        benariz_create_table(); // Function to create the wishlist table
        restore_current_blog();
    }
}
add_action('wp_initialize_site', 'benariz_on_new_site_create');


// Add wishlist button to product pages
function benariz_display_wishlist_button()
{
    global $product, $benariz_option;
    if (($benariz_option['benariz_wishlist_btn'] ?? 0) == 1) {

    // Get current product and user
        $product_id = $product->get_id();
        $user_id = get_current_user_id();

        $wishlist_btn_text = $benariz_option['benariz_wishlist_btn_text'] ?? esc_html__('Add to Wishlist', 'benariz');

        global $wpdb;
        $table_name = $wpdb->prefix . 'wishlist';
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND product_id = %d", $user_id, $product_id));

        if ($exists) {
            echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'.esc_url(get_site_url()).'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
        } else {
            echo "<div class='add__to-wishlist'>";
            echo '<a href="#" class="add-to-wishlist" data-site-url="'.esc_url(get_site_url()).'" data-product-id="' .esc_attr($product_id ) . '"><i class="ri-heart-3-line"></i> ' . esc_html($wishlist_btn_text) . '</a>';
            echo "</div>";
        }
    }
}
add_action('woocommerce_after_add_to_cart_button', 'benariz_display_wishlist_button', 5);

// Display the wishlist button as a shortcode
function benariz_display_wishlist_button_shortcode($atts)
{
    global $wpdb;

    $atts = shortcode_atts(array(
        'product_id' => null,
    ), $atts);

    if (!$atts['product_id']) {
        return ''; // No product ID provided, return nothing.
    }

    $user_id = get_current_user_id();
    $product_id = intval($atts['product_id']);
    ob_start();

    // Logged-in users
    if ($user_id) {
        if (benariz_is_product_in_wishlist($user_id, $product_id)) {
            echo '<button class="wishlist-view-link wpc-tooltip-cart" data-tooltip="Already Added" data-product-id="' . esc_attr($product_id) . '" data-logged-in="true"><i class="ri-heart-3-line"></i> </button>';
        } else {
            echo '<button class="add-to-wishlist wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Wishlist" data-logged-in="true"><i class="ri-heart-3-line"></i></button>';
        }
    } else {
        // Non-logged-in users
        echo '<button class="add-to-wishlist wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Wishlist" data-logged-in="false"><i class="ri-heart-3-line"></i></button>';
    }


    return ob_get_clean();
}
add_shortcode('benariz_wishlist_button', 'benariz_display_wishlist_button_shortcode');

function benariz_add_to_wishlist($user_id, $product_id, $quantity) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'wishlist';

    // Insert the product into the wishlist table
    $inserted = $wpdb->insert(
        $table_name,
        array(
            'user_id'    => $user_id,
            'product_id' => $product_id,
            'quantity'   => $quantity,
            'date_added' => current_time('mysql')
        )
    );

    // Clear cache for this user-product combination to reflect the new state
    $cache_key = "wishlist_{$user_id}_{$product_id}";
    wp_cache_delete($cache_key, 'wishlist');

    return $inserted !== false; // Return true if inserted successfully
}

function benariz_handle_add_to_wishlist() {
    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $user_id = get_current_user_id();

    if ($product_id) {
        // Check if the user is logged in
        if ($user_id) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'wishlist';

            // Check if the product is already in the wishlist
            $exists = benariz_is_product_in_wishlist($user_id, $product_id);

            if ($exists) {
                wp_send_json_error(array('message' => 'Product is already in the wishlist'));
            } else {
                if (benariz_add_to_wishlist($user_id, $product_id, $quantity)) {
                    wp_send_json_success(array('message' => 'Product added to wishlist', 'product_name' => get_the_title($product_id)));
                } else {
                    wp_send_json_error(array('message' => 'Failed to add to wishlist'));
                }
            }
        } else {
            // Non-logged-in user: handle with localStorage (JS-side storage)
            wp_send_json_success(array('message' => 'Product added to guest wishlist', 'is_guest' => true, 'product_name' => get_the_title($product_id)));
        }
    } else {
        wp_send_json_error(array('message' => 'Failed to add to wishlist'));
    }
}
add_action('wp_ajax_add_to_wishlist', 'benariz_handle_add_to_wishlist');
add_action('wp_ajax_nopriv_add_to_wishlist', 'benariz_handle_add_to_wishlist');


// function to check product is wishlist or not
function benariz_is_product_in_wishlist($user_id, $product_id) {
    // Define a unique cache key based on user and product IDs
    $cache_key = "wishlist_{$user_id}_{$product_id}";

    // Try to get the result from cache
    $exists = wp_cache_get($cache_key, 'wishlist');

    // If no cached result is found, perform the database query
    if (false === $exists) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wishlist';
        // Execute the database query to check if the product is in the wishlist
        $exists = (bool) $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->prefix}wishlist WHERE user_id = %d AND product_id = %d",
            $user_id,
            $product_id
        ));

        // Store the result in cache for 1 hour
        wp_cache_set($cache_key, $exists, 'wishlist', 30 * DAY_IN_SECONDS);
    }

    return $exists;
}


// Handles AJAX request to remove an item from the wishlist.
function benariz_handle_remove_from_wishlist() {

    if(!empty($_POST['wishlist_id'])) {
        $wishlist_id = intval($_POST['wishlist_id']);
    }
    $user_id = get_current_user_id();

    if ($user_id && $wishlist_id) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wishlist';

        // Check cache for the wishlist item first
        $cache_key = "wishlist_item_{$user_id}_{$wishlist_id}";
        $wishlist_item = wp_cache_get($cache_key, 'wishlist');

        // If the item is in the cache, use the cached value
        if ($wishlist_item === false) {
            // Item not found in cache, fetch from database
            $wishlist_item = $wpdb->get_row($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wishlist WHERE id = %d AND user_id = %d",
                $wishlist_id,
                $user_id
            ));
            if ($wishlist_item) {
                // Cache the item for future reference
                wp_cache_set($cache_key, $wishlist_item, 'wishlist', 30 * DAY_IN_SECONDS); // Cache for 1 hour
            }
        }

        // If the item exists, proceed with removal
        if ($wishlist_item) {
            // Perform the delete operation
            $deleted = $wpdb->delete($table_name, array('id' => $wishlist_id, 'user_id' => $user_id));

            if ($deleted) {
                // Clear cache for this user's wishlist item
                wp_cache_delete($cache_key, 'wishlist'); // Delete cached item

                // Optionally clear other related caches like the user's full wishlist (if cached)
                $user_cache_key = "wishlist_{$user_id}";
                wp_cache_delete($user_cache_key, 'wishlist');

                wp_send_json_success(array('message' => 'Product removed from wishlist', 'product_name' => get_the_title($product_id)));
            } else {
                wp_send_json_error(array('message' => 'Failed to remove product from wishlist'));
            }
        } else {
            wp_send_json_error(array('message' => 'Product not found in wishlist'));
        }
    } else {
        wp_send_json_error(array('message' => 'Invalid request'));
    }
}

add_action('wp_ajax_remove_from_wishlist', 'benariz_handle_remove_from_wishlist');
add_action('wp_ajax_nopriv_remove_from_wishlist', 'benariz_handle_remove_from_wishlist');


function benariz_display_user_wishlist()
{
    if ( is_user_logged_in() ) {
        // Logged-in user wishlist handling
        global $wpdb;
        $user_id = get_current_user_id();
        $table_name = $wpdb->prefix . 'wishlist';
    
        // Check if the wishlist items are cached
        $cache_key = "wishlist_items_{$user_id}";
        $wishlist_items = wp_cache_get($cache_key, 'wishlist');
    
        // If not cached, fetch from the database and cache the result
        if (false === $wishlist_items) {
            $wishlist_items = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}wishlist WHERE user_id = %d",
                $user_id
            ));
    
            // Cache the result for 30 days
            wp_cache_set($cache_key, $wishlist_items, 'wishlist', 30 * DAY_IN_SECONDS);
        }
        
        if ($wishlist_items) {
            ?>
            <section class="wishlist__table">
                <div class="container">

                    <div class="table__wrapper">
                        <table>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th class="out__of-stock">Stock Status</th>
                                <th>Remove</th>
                                <th></th>
                            </tr>
                            <?php

                            foreach ($wishlist_items as $item) {
                                $product = wc_get_product($item->product_id);
                                $stock_quantity = $product->get_stock_quantity();
                                if ($product) {
                                    ?>
                                    <tr class="table__content">
                                        <td>
                                            <div class="product__content">
                                                <img src="<?php echo esc_url(wp_get_attachment_url($product->get_image_id())); ?>"
                                                    alt="<?php echo esc_url($product->get_name()); ?>">
                                                <h5><a href="<?php echo esc_attr($product->get_permalink()); ?>"><?php echo esc_attr($product->get_name()); ?></a>
                                                </h5>
                                            </div>

                                        </td>
                                        <td><?php echo wp_kses_post($product->get_price_html()); ?></td>
                                        <td class="out__of-stock">
                                            <?php
                                            if ($stock_quantity > 0 || $product->get_stock_status() == 'instock') {
                                                ?>
                                                <div class="product-stock">
                                                    <span> In Stock</span>
                                                </div>
                                                <?php
                                            } else {
                                                ?>
                                                <span> Out of Stock</span>
                                                <?php
                                            }
                                            ?>
                                        </td>
                                        <td>
                                        <i class="ri-delete-bin-line remove-from-wishlist" data-product-name="<?php echo esc_html($product->get_name()); ?>" data-wishlist-id="<?php echo esc_html($item->id); ?>"></i>
                                        </td>
                                        <td>
                                            <?php
                                            if($product->get_type() === "grouped"){
                                                ?>
                                                <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                  <button disabled>Add To Cart </button>
                                                </div>
                                                <?php
                                            }else{
                                                if($stock_quantity>0 || $product->get_stock_status() == 'instock') {
                                                    ?>
                                                    <div class="main__btn coupon__btn add-to-cart product-quantity" data-site-url="<?php echo esc_url(get_site_url());?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>" data-product-name="<?php echo esc_attr($product->get_name()); ?>">
                                                    <button>Add To Cart</button>
                                                    </div>
                                                
                                                    <?php
                                                }
                                                else {
                                                    ?>
                                                    <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                    <button disabled>Add To Cart </button>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                           
                                        </td>
                                    </tr>
                                    <?php
                                } else {
                                    echo '<div class="col-lg-4 col-md-4 col-sm-6 col-12">';
                                    echo '<p>Product not found</p>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </section>
            <!-- Show for small screen  -->
            <section class="wishlist__table-small">
                <div class="benariz__wishlist-message"></div>
                <div class="container-fluid">
                    <ul class="wishlist__table-content row">
                             <?php 
                             foreach ($wishlist_items as $item) {
                                $product = wc_get_product($item->product_id);
                                $stock_quantity = $product->get_stock_quantity();
                                if ($product) {
                                    ?>
                                     <li class="table__content col-md-6 col-sm-12">
                                        <div class="wishlist__wrapper">
                                            <div class="wishlist__item-wrapper d-flex">
                                                <div class="product__thumbnail">
                                                    <a href="<?php echo esc_url($product->get_permalink()); ?>">
                                                        <img src="<?php echo esc_url(wp_get_attachment_url($product->get_image_id())); ?>"
                                                        alt="<?php echo esc_url($product->get_name()); ?>">
                                                    </a>
                                                </div>

                                                <div class="wishlist__product-details">
                                                    <div class="product__name">
                                                        <h5><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_attr($product->get_name()); ?></a>
                                                        </h5>
                                                    </div>

                                                    <table class="wishlist__details-table">
                                                        <tbody>
                                                            <tr>
                                                                <td class="label">
                                                                </td>
                                                                <td class="value">
                                                                    <span><?php echo $product->get_price_html(); ?></span>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="additional__info-wrapper">
                                                <table class="additional__info">

                                                    <tbody>
                                                        <tr>
                                                            <td class="label">
                                                            <?php
                                                                if ($stock_quantity > 0 || $product->get_stock_status() == 'instock') {
                                                                    ?>
                                                                    <i class="ri-check-line"></i>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <i class="ri-close-line out__stock-color"></i>
                                                                    <?php
                                                                }
                                                                ?>
                                                                
                                                            </td>
                                                            <td class="value">
                                                                <span class="wishlist-in-stock">
                                                                    <?php
                                                                    if ($stock_quantity > 0 || $product->get_stock_status() == 'instock') {
                                                                        ?>
                                                                            <span> In Stock</span>
                                                                        <?php
                                                                    } else {
                                                                        ?>
                                                                        <span class="out__stock-color"> Out of Stock</span>
                                                                        <?php
                                                                    }
                                                                    ?>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <!-- Add to cart button -->
                                                <?php
                                                if($product->get_type() === "grouped"){
                                                    ?>
                                                    <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                        <button disabled>Add To Cart </button>
                                                    </div>
                                                    <?php
                                                }else{
                                                    if($stock_quantity>0 || $product->get_stock_status() == 'instock') {
                                                        ?>
                                                        
                                                        <div class="product__add-cart main__btn coupon__btn add-to-cart product-quantity" data-product-name="<?php echo esc_attr($product->get_name()); ?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                            <button>Add To Cart</button>
                                                        </div>
                                                        <?php
                                                    }
                                                    else {
                                                        ?>
                                                        <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                            <button disabled>Add To Cart</button>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                                <!-- Change wishlist -->
                                                <div class="product__remove">
                                                    <i class="ri-delete-bin-line remove-from-wishlist" data-product-name="<?php echo esc_attr($product->get_name()); ?>" data-wishlist-id="<?php echo esc_html($item->id); ?>"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <?php
                                } else {
                                    echo '<div class="col-lg-4 col-md-4 col-sm-6 col-12">';
                                    echo '<p>Product not found</p>';
                                    echo '</div>';
                                }
                             }
                             
                             ?>
                            

                           
                    </ul>
                </div>
            </section>
            <!-- Show for small screen  -->
            <?php
        } else {
            echo '<div class = "wc-empty-cart-message">';
            echo '<div class = "woocommerce-info">';
            echo '<p>Your wishlist is empty.</p>';
            echo '</div>';
            echo '</div>';
            echo '<p class="return-to-shop">';
			echo '<a class="button empty-cart-btn explore__btn wc-backward<'. esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ).'" href="'. esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ).'">Return to shop</a>';
	        echo '</p>';
        }
    } else {
        // Non-logged-in users: fetch wishlist items from localStorage (handled by JavaScript)
        ?>
        <section class="wishlist__table">
            <div class="benariz__wishlist-message"></div>
            <div class="container">
                <div class="table__wrapper">
                    <table>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th class="out__of-stock">Stock Status</th>
                            <th>Remove</th>
                            <th></th>
                        </tr>
                        <tbody id="guest-wishlist-items">
                            <!-- Wishlist items for guests will be injected here by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <section class="wishlist__table-small">
                <div class="benariz__wishlist-message"></div>
                <div class="container-fluid">
                    <ul id="guest__wishlist-items-mobile" class="wishlist__table-content">

                    </ul>
                </div>
        </section>
        <?php
    }
}
add_shortcode('user_wishlist', 'benariz_display_user_wishlist');


function get_wishlist_count() {
    if (is_user_logged_in()) {
        global $wpdb;
        $user_id = get_current_user_id();
        $table_name = $wpdb->prefix . 'wishlist';

        // Check if the wishlist count is cached
        $cache_key = "wishlist_count_{$user_id}";
        $count = wp_cache_get($cache_key, 'wishlist');

        // If not cached, fetch from the database and cache the result
        if (false === $count) {
            $count = $wpdb->get_var($wpdb->prepare(
                "SELECT SUM(quantity) FROM {$wpdb->prefix}wishlist WHERE user_id = %d",
                $user_id
            ));

            wp_cache_set($cache_key, $count, 'wishlist', 30 * DAY_IN_SECONDS); 
        }

        return $count > 0 ? $count:0;
    }
    return 0;
}


function benariz_handle_get_wishlist_count()
{
    if (is_user_logged_in()) {
        $count = get_wishlist_count();
        wp_send_json_success(array('count' => $count, 'product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error(array('message' => 'User not logged in'));
    }
}
add_action('wp_ajax_get_wishlist_count', 'benariz_handle_get_wishlist_count');
add_action('wp_ajax_nopriv_get_wishlist_count', 'benariz_handle_get_wishlist_count');



function ajax_add_to_cart() {

    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }
    $product_status = WC()->cart->add_to_cart($product_id);

    if ($product_status) {
        wp_send_json_success(array(
            'message' => 'Product added to cart',
            'cart_url' => wc_get_cart_url(),
            'product_name' => get_the_title($product_id)
        ));
    } else {
        wp_send_json_error(array(
            'message' => 'Failed to add product to cart',
        ));
    }

    wp_die();
}
add_action('wp_ajax_add_to_cart', 'ajax_add_to_cart');
add_action('wp_ajax_nopriv_add_to_cart', 'ajax_add_to_cart');

function benariz_handle_add_to_cart_wishlist() {

    if(!empty($_POST['product_id']) || !empty($_POST['quantity'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
    }

    if ($product_id && $quantity > 0) {
        $product = wc_get_product($product_id);

        if (!$product) {
            wp_send_json_error(array('message' => 'Invalid product ID'));
            return;
        }

        $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);

        if ($cart_item_key) {
            wp_send_json_success(array('message' => 'Product added to cart', 'product_name' => get_the_title($product_id)));
        } else {
            wp_send_json_error(array('message' => 'Failed to add product to cart'));
        }
    } else {
        wp_send_json_error(array('message' => 'Invalid product ID or quantity'));
    }
}
add_action('wp_ajax_add_to_cart', 'benariz_handle_add_to_cart_wishlist');
add_action('wp_ajax_nopriv_add_to_cart', 'benariz_handle_add_to_cart_wishlist');

function benariz_handle_remove_from_cart_wishlist()
{
    if ( ! empty( $_POST['cart_item_key'] ) ) {
        $cart_item_key = sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) );
    } else {
        $cart_item_key = ''; 
    }

    if ($cart_item_key) {
        WC()->cart->remove_cart_item($cart_item_key);

        // Update cart details after removal
        $cart_count = WC()->cart->get_cart_contents_count();
        $cart_total = WC()->cart->get_cart_total(); // This will include the currency symbol

        wp_send_json_success(array('count' => $cart_count, 'total' => $cart_total, 'product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error(array('message' => 'Invalid cart item key'));
    }
}
add_action('wp_ajax_remove_from_cart', 'benariz_handle_remove_from_cart_wishlist');
add_action('wp_ajax_nopriv_remove_from_cart', 'benariz_handle_remove_from_cart_wishlist');


function benariz_get_cart_details_wishlist()
{
    $cart_count = WC()->cart->get_cart_contents_count();
    $cart_total = WC()->cart->get_cart_contents_total();
    $formatted_cart_total = number_format(floatval($cart_total), 2, '.', '');

    wp_send_json_success(array(
        'count' => $cart_count,
        'total' => $formatted_cart_total,
        'product_name' => get_the_title($product_id)
    ));
}
add_action('wp_ajax_get_cart_details', 'benariz_get_cart_details_wishlist');
add_action('wp_ajax_nopriv_get_cart_details', 'benariz_get_cart_details_wishlist');


function benariz_enqueue_wishlist_scripts()
{
    wp_enqueue_script('wishlist-ajax', plugin_dir_url(__FILE__) . 'wishlist-ajax.js', array('theme-main-js', 'jquery'), '1.0.0', true);

    wp_localize_script('wishlist-ajax', 'wishlist_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'is_user_logged_in' => is_user_logged_in() ? 1 : 0,
    ));
}
add_action('wp_enqueue_scripts', 'benariz_enqueue_wishlist_scripts');

// PHP handler for non-logged in user wishlist item
function benariz_get_product_details() {

    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $product = wc_get_product($product_id);
    }

    if ($product) {
        $product_data = array(
            'id' => $product->get_id(),
            'name' => $product->get_name(),
            'url' => $product->get_permalink(),
            'image' => wp_get_attachment_url($product->get_image_id()),
            'price' => $product->get_price_html(),
            'is_in_stock' => $product->is_in_stock()
        );
        wp_send_json_success(array('product' => $product_data, 'product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error(array('message' => 'Product not found'));
    }
}
add_action('wp_ajax_get_product_details', 'benariz_get_product_details');
add_action('wp_ajax_nopriv_get_product_details', 'benariz_get_product_details'); 


