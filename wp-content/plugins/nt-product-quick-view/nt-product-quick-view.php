<?php
/**
 * Plugin Name: NT Product Quick View
 * Plugin URI: http://nobo.com
 * Description: Adds a quick view option for WooCommerce products.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-product-quick-view
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

// Enqueue scripts and styles
add_action('wp_enqueue_scripts', 'wc_product_quick_view_enqueue_scripts');
function wc_product_quick_view_enqueue_scripts() {
    wp_enqueue_style('wc-product-quick-view-style', plugins_url('quick-view.css', __FILE__), array(), '1.0.0');
    wp_enqueue_script('wc-product-quick-view-script', plugins_url('quick-view.js', __FILE__), array('jquery'), '1.0', true);
    wp_enqueue_script('wc-add-to-cart-variation');

    // Localize script to pass AJAX URL
    wp_localize_script('wc-product-quick-view-script', 'wc_quick_view', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}

// Load Quick View content via AJAX
add_action( 'wp_ajax_nopriv_quick_view', 'load_quick_view_content' );
add_action( 'wp_ajax_quick_view', 'load_quick_view_content' );

function load_quick_view_content() {
    if (isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $product = wc_get_product($product_id);
        

        if ($product) {
            ob_start();
            wc_get_template('quick-view-content.php', array('product' => $product), '', plugin_dir_path(__FILE__) . 'templates/');
            $content = ob_get_clean();
            if (empty($content)) {
                echo 'Error: No content generated.';
            } else {
                echo $content;
            }
        } else {
            echo 'Error: Product not found. Product ID: ' . esc_attr($product_id);
        }
    } else {
        echo 'Error: Invalid product ID.';
    }
    wp_die();
}


// Add Quick View button to product loop
add_action('woocommerce_after_shop_loop_item', 'wc_product_quick_view_button', 20);
function wc_product_quick_view_button() {
    global $product;
    echo '<a href="#" class="button wc-quick-view-button" data-product_id="' . esc_attr($product->get_id()) . '">' . esc_attr(__)('Quick View', 'nt-product-quick-view') . '</a>';
}

// Display the quick view button as a shortcode
function benariz_display_quickview_button_shortcode($atts) {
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
   
    echo '<button class="benariz__quickview-button wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Quick View"><i class="ri-eye-line"></i></button>';
 
    
    return ob_get_clean();
}
add_shortcode('benariz_quickview_button', 'benariz_display_quickview_button_shortcode');

// Load Quick View Modal
add_action('wp_footer', 'benariz_product_quick_view_modal');
function benariz_product_quick_view_modal() {
    ?>
        <div id="sz-product-modal" class="modal fade" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
				<div class="modal-content product__details-slider benariz__popup-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Product Options</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Product details will be loaded here via AJAX -->
                    </div>
				</div>
			</div>
		</div>
    <?php
}
