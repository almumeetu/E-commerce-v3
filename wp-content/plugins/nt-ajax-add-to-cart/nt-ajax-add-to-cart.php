<?php
/**
 * Plugin Name: NT Ajax Add to Cart
 * Plugin URI: http://nobo.com
 * Description: Adds Ajax Add to Cart functionality to WooCommerce.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-ajax-cart
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Add to Cart button shortcode
function benariz_display_add_to_cart_button_shortcode($atts) {
    $atts = shortcode_atts(array(
        'product_id' => null,
        'variation_id' => null, 
    ), $atts);

    if (!$atts['product_id']) {
        return ''; 
    }

    $product_id = intval($atts['product_id']);
    $variation_id = isset($atts['variation_id']) ? intval($atts['variation_id']) : null;

    ob_start();
    
    $product = wc_get_product($product_id);
    
    if (!$product) {
        return ''; // Product not found
    }

    // Check if it's a variable product
    if ($product->is_type('variable')) {
        // Display "Select Options" button for variable products
        $product_link = get_permalink( $product->get_id() );
        echo '<a href="' . esc_url( $product_link ) . '" class="wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '"data-site-url="'.esc_url(get_site_url()).'" data-tooltip="Select Options">
                <i class="ri-arrow-right-line"></i> 
            </a>';
    } else {
        // For simple products
        if (benariz_is_product_in_cart($product_id)) {
            echo '<button class="sz-already-in-cart-button wpc-tooltip-cart" data-tooltip="Already Added" disabled><i class="ri-shopping-cart-2-line"></i></button>';
        } else {
            echo '<button class="sz-add-to-cart-button wpc-tooltip-cart" data-tooltip="Add to Cart" data-site-url="'. esc_url(get_site_url()) .'" data-product-id="' . esc_attr($product_id) . '">
                <i class="ri-shopping-cart-2-line"></i>
            </button>';
        }
    }

    return ob_get_clean();
}
add_shortcode('benariz_add_to_cart', 'benariz_display_add_to_cart_button_shortcode');

function benariz_is_product_in_cart($product_id) {
    if ( function_exists('WC') && WC()->cart && ! is_admin() ) {  
        foreach ( WC()->cart->get_cart() as $cart_item ) {
            if ( $cart_item['product_id'] == $product_id ) {
                return true; // Product is in the cart
            }
        }
    }
    return false; // Product is not in the cart
}

/**
 * Check if selected attributes for a variable product are in the cart.
 *
 * @param int $product_id The product ID.
 * @return bool True if any selected attributes are in the cart, false otherwise.
 */
function are_selected_attributes_in_cart($product_id) {
    // Check if the product exists and is a variable product
    if (!$product_id || !wc_get_product($product_id) || 'variable' !== wc_get_product($product_id)->get_type()) {
        return false;
    }

    $product = wc_get_product($product_id);
    $attributes = $product->get_attributes();
    $selected_attributes = array();

    // Get selected variations from the product
    $variations = $product->get_available_variations();
    
    foreach ($variations as $variation) {
        foreach ($variation['attributes'] as $attribute_name => $attribute_value) {
            $attribute_name = str_replace('attribute_', '', $attribute_name);
            if (!isset($selected_attributes[$attribute_name])) {
                $selected_attributes[$attribute_name] = false;
            }
            // Mark the attribute as true if it's selected
            if (!empty($attribute_value)) {
                $selected_attributes[$attribute_name] = true;
            }
        }
    }

    // Get cart items
    $cart = WC()->cart->get_cart();
    
    foreach ($cart as $cart_item) {
        $cart_product = wc_get_product($cart_item['product_id']);
        
        if ('variable' === $cart_product->get_type()) {
            $cart_variations = $cart_product->get_available_variations();
            
            foreach ($cart_variations as $variation) {
                foreach ($variation['attributes'] as $attribute_name => $attribute_value) {
                    $attribute_name = str_replace('attribute_', '', $attribute_name);
                    if (isset($selected_attributes[$attribute_name]) && $selected_attributes[$attribute_name] && $attribute_value) {
                        return true;
                    }
                }
            }
        }
    }

    return false;
}

function benariz_enqueue_cart_scripts() {
    wp_enqueue_script('sz-cart-ajax', plugin_dir_url(__FILE__) . 'ajax-add-to-cart.js', array('jquery'), '1.0.0', true);

    wp_localize_script('sz-cart-ajax', 'benariz_cart_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
    ));

    if (function_exists('is_product') && is_product()) {
        // Enqueue WooCommerce scripts for variations
        wp_enqueue_script('wc-add-to-cart-variation');
    }
}
add_action('wp_enqueue_scripts', 'benariz_enqueue_cart_scripts');

function benariz_ajax_add_to_cart() {

    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1; 
    $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : []; // for group product in the popup
    $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
    $variation = isset($_POST['variation']) ? $_POST['variation'] : array();

    if (!$product_id) {
        wp_send_json_error(array('message' => 'Invalid product ID.'));
    }

    if (!empty($quantities)) {
        $allAdded = true;

        foreach ($quantities as $child_id => $child_quantity) {
            if ($child_quantity > 0) {
                $result = WC()->cart->add_to_cart($child_id, intval($child_quantity));
                if (!$result) {
                    $allAdded = false;
                }
            }
        }

        if ($allAdded) {
            wp_send_json_success(array('product_name' => get_the_title($product_id)));
        } else {
            wp_send_json_error(array('message' => 'Failed to add some items to the cart.'));
        }
    } else {
        // If it's a variable product, add it to the cart with variations
        if ($variation_id) {
            $result = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation); 
        } else {
            // For simple products
            $result = WC()->cart->add_to_cart($product_id, $quantity); 
        }
    }


    if ($result) {
        wp_send_json_success(array('product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error(array('message' => 'Failed to add to cart.'));
    }

    wp_die();
}
add_action('wp_ajax_benariz_add_to_cart', 'benariz_ajax_add_to_cart');
add_action('wp_ajax_nopriv_benariz_add_to_cart', 'benariz_ajax_add_to_cart');



