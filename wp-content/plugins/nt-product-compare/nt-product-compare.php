<?php
/**
 * Plugin Name: NT Product Compare
 * Plugin URI: http://nobo.com
 * Description: A custom plugin to compare WooCommerce products.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-product-compare
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}
// Enqueue scripts and styles
function benariz_compare_enqueue_scripts() {
    wp_enqueue_style('wpc-style', plugins_url('style.css', __FILE__), array(), '1.0.0');
    wp_enqueue_script('wpc-script', plugins_url('nt-product-compare.js', __FILE__), array('jquery'), '1.0.0', true);

    // Localize the script with new data
    wp_localize_script('wpc-script', 'wpc_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'cart_url' => wc_get_cart_url(),
        'checkout_url' => wc_get_checkout_url(),
    ));
}
add_action('wp_enqueue_scripts', 'benariz_compare_enqueue_scripts');

// Add compare button to product pages
function benariz_add_compare_button() {
    global $product, $benariz_option;
    if (($benariz_option['benariz_compare_btn'] ?? 0) == 1) {
        $product_id = $product->get_id();
        $user_id = get_current_user_id();

        $compare_btn_text = $benariz_option['benariz_compare_btn_text'] ?? esc_html__('Compare Product', 'benariz');

        if (benariz_is_product_in_compare_list($user_id, $product_id)) {
            echo '<button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()).'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
        } else {
            echo "<div class='add__to-compare'>";
            echo '<a href="'. esc_url(get_site_url()).'/product-compare" class="wpc-compare-button" data-product-id="' . esc_attr($product->get_id()) . '"><i class="ri-shuffle-line"></i> ' . esc_html($compare_btn_text) . '</a>';
            echo "</div>";
        }
    }
}
add_action('woocommerce_after_add_to_cart_button', 'benariz_add_compare_button', 10);
// add_action('woocommerce_after_add_to_cart_button', 'benariz_add_compare_button', 10);

// Add compare button as shortcode
function benariz_display_compare_button_shortcode($atts) {
    $atts = shortcode_atts(array(
        'product_id' => null,
    ), $atts);

    if (!$atts['product_id']) {
        return ''; // No product ID provided, return nothing.
    }

    $user_id = get_current_user_id();
    $product_id = intval($atts['product_id']);

    ob_start();

    if (benariz_is_product_in_compare_list($user_id, $product_id)) {
        echo '<button class="wishlist-view-link wpc-tooltip-cart" data-tooltip="Already Added"><i class="ri-shuffle-line"></i> </button>';
    } else {
        echo '<button class="wpc-compare-button wpc-tooltip-cart" data-site-url="'. esc_url(get_site_url()) .'" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Compare"><i class="ri-shuffle-line"></i></button>';
    }
    
    return ob_get_clean();
}
add_shortcode('benariz_compare_button', 'benariz_display_compare_button_shortcode');

// Function to check if product is in compare list
function benariz_is_product_in_compare_list($user_id, $product_id) {

    $compare_list = isset($_COOKIE['wpc_compare_list']) 
    ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['wpc_compare_list'])), true) 
    : array();
    
    return in_array($product_id, $compare_list);
}


// Handle AJAX requests to add/remove product from compare list
// function benariz_ajax_compare_product() {
//     if(!empty($_POST['product_id'])) {
//         $product_id = intval($_POST['product_id']);
//     }

//     $compare_list = isset($_COOKIE['wpc_compare_list']) 
//     ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['wpc_compare_list'])), true) 
//     : array();

//     if (in_array($product_id, $compare_list)) {
//         wp_send_json_error('This product is already in your compare list.');
//     } else {
//         $compare_list[] = $product_id;
//         if (count($compare_list) > 3) {
//             array_shift($compare_list);
//         }
//         setcookie('wpc_compare_list', wp_json_encode($compare_list), time() + (86400 * 30), '/');
//         wp_send_json_success(array('compare_list' => $compare_list, 'product_name' => get_the_title($product_id)));
//     }
// }
function benariz_ajax_compare_product() {
    if (!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }

    $compare_list = isset($_COOKIE['wpc_compare_list']) 
        ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['wpc_compare_list'])), true) 
        : array();

    if (in_array($product_id, $compare_list)) {
        wp_send_json_error(array('message' => 'This product is already in your compare list.'));
    } else {
        $compare_list[] = $product_id;
        if (count($compare_list) > 3) {
            array_shift($compare_list);
        }
        
        setcookie('wpc_compare_list', wp_json_encode($compare_list), time() + (86400 * 30), '/');

        $remaining_count = 3 - count($compare_list);

        wp_send_json_success(array(
            'compare_list' => $compare_list,
            'product_name' => get_the_title($product_id),
            'compare_count' => count($compare_list),
            'remaining_slots' => $remaining_count
        ));
    }
}

add_action('wp_ajax_wpc_compare_product', 'benariz_ajax_compare_product');
add_action('wp_ajax_nopriv_wpc_compare_product', 'benariz_ajax_compare_product');

// Handle AJAX request to delete product from compare list

function benariz_ajax_delete_compare_product() {
    // Start output buffering
    ob_start();

    // Validate and sanitize product ID
    if (empty($_POST['product_id'])) {
        wp_send_json_error(array('data' => 'Product ID is missing.'));
    }

    $product_id = intval($_POST['product_id']);

    // Retrieve the compare list from the cookie
    $compare_list = isset($_COOKIE['wpc_compare_list'])
        ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['wpc_compare_list'])), true)
        : array();

    // Ensure the product is in the compare list and remove it
    if (($key = array_search($product_id, $compare_list)) !== false) {
        unset($compare_list[$key]);
    } else {
        wp_send_json_error(array('data' => 'Product not found in compare list.'));
    }

    // Update the cookie with the modified compare list
    setcookie('wpc_compare_list', wp_json_encode(array_values($compare_list)), time() + (86400 * 30), '/');

    // If compare list is empty, return "no products" message
    if (empty($compare_list)) {
        wp_send_json_success(array(
            'data' => '<div class="wc-empty-cart-message">
                        <div class="woocommerce-info">
                            <p class="compare-list">No products to compare.</p>
                        </div>
                        <p class="return-to-shop">
                            <a class="button empty-cart-btn explore__btn wc-backward" href="' . esc_url(wc_get_page_permalink('shop')) . '">Return to shop</a>
                        </p>
                    </div>',
            'product_row' => ''
        ));
    }

    // Start building the compare table
    ?>
    <table class="response-table">
        <tr class="row">
            <th class="col">Product</th>
            <?php foreach ($compare_list as $product_id) : 
                $product = wc_get_product($product_id);
                $category_names = implode(', ', wp_list_pluck(get_the_terms($product_id, 'product_cat'), 'name'));
            ?>
                <td class="col">
                    <div class="product__top">
                        <div class="product__remove">
                            <button class="wpc-delete-button" data-product-id="<?php echo esc_attr($product_id); ?>">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                        <div><?php echo $product->get_image('small'); ?></div>
                        <div class="f__p-content">
                            <span><?php echo esc_html($category_names); ?></span>
                            <h6><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h6>
                        </div>
                    </div>
                </td>
            <?php endforeach; ?>

            <!-- Empty slot for adding new products -->
            <?php if (count($compare_list) < 3) : ?>
                <td class="col">
                    <div class="image__placeholder compare__product-btn"></div>
                </td>
            <?php endif; ?>
        </tr>

        <!-- Row for prices -->
        <tr class="row">
            <th class="col">Price</th>
            <?php foreach ($compare_list as $product_id) :
                $product = wc_get_product($product_id); ?>
                <td class="col"><?php echo wp_kses_post($product->get_price_html()); ?></td>
            <?php endforeach; ?>
            <?php if (count($compare_list) < 3) : ?>
                <td class="col"></td>
            <?php endif; ?>
        </tr>

        <!-- Row for availability -->
        <tr class="row">
            <th class="col">Availability</th>
            <?php foreach ($compare_list as $product_id) :
                $product = wc_get_product($product_id);
                $availability = $product->is_in_stock() ? 'In Stock' : 'Out of Stock'; ?>
                <td class="col"><?php echo esc_html($availability); ?></td>
            <?php endforeach; ?>
            <?php if (count($compare_list) < 3) : ?>
                <td class="col"></td>
            <?php endif; ?>
        </tr>
    </table>
    <?php

    // Fetch product row for the popup (re-add to the compare list)
    $product = wc_get_product($product_id);
    $product_row = '<tr class="table__content" data-product-id="' . esc_attr($product_id) . '">
        <td>
            <div class="product__content">
                ' . $product->get_image('thumbnail') . '
                <h5>' . esc_html($product->get_name()) . '</h5>
            </div>
        </td>
        <td>' . wc_price($product->get_price()) . '</td>
        <td>
            <button class="wpc-compare-button wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Compare">
                <i class="ri-shuffle-line"></i>
            </button>
        </td>
    </tr>';

    // Send the updated data via AJAX response
    wp_send_json_success(array(
        'data' => ob_get_clean(),
        'product_name' => get_the_title($product_id),
        'compare_count' => count($compare_list), // Send updated count
    ));
}

add_action('wp_ajax_wpc_delete_compare_product', 'benariz_ajax_delete_compare_product');
add_action('wp_ajax_nopriv_wpc_delete_compare_product', 'benariz_ajax_delete_compare_product');

// Handle AJAX request to add product to cart with quantity
function benariz_ajax_add_to_cart_compare() {

    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($product_id && $quantity) {
        WC()->cart->add_to_cart($product_id, $quantity);
        wp_send_json_success(array('product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error('Invalid product or quantity.');
    }
}
add_action('wp_ajax_wpc_add_to_cart', 'benariz_ajax_add_to_cart_compare');
add_action('wp_ajax_nopriv_wpc_add_to_cart', 'benariz_ajax_add_to_cart_compare');


// Handle AJAX request to remove product from cart
function benariz_ajax_remove_compare_from_cart() {
    if(!empty($_POST['product_key'])) {
        $cart_item_key = sanitize_text_field(wp_unslash($_POST['product_key']));
    }
    if ($cart_item_key && WC()->cart->remove_cart_item($cart_item_key)) {
        wp_send_json_success(array('product_name' => get_the_title($product_id)));
    } else {
        wp_send_json_error('Compare: Unable to remove product from cart.');
    }
}
add_action('wp_ajax_wpc_remove_from_cart', 'benariz_ajax_remove_compare_from_cart');
add_action('wp_ajax_nopriv_wpc_remove_from_cart', 'benariz_ajax_remove_compare_from_cart');



// Shortcode to display compare page
function benariz_compare_page_shortcode() {
    $compare_list = isset($_COOKIE['wpc_compare_list']) 
    ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['wpc_compare_list'])), true) 
    : array();

    if (empty($compare_list)) {
        return '<div class = "wc-empty-cart-message"><div class = "woocommerce-info"><p>No products to compare.</p></div></div> <p class="return-to-shop"><a class="button empty-cart-btn explore__btn wc-backward<'. esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ).'" href="'. esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ).'">Return to shop</a></p>';
    }
    ?>
    <section class="compare__table">
         <div class="">

            <div class="compare__table-wrapper table-responsive">
                <table>
                        <!-- Row for product images -->
                        <tr class="row">
                            <th class="col">Product</th>
                            <?php
                                foreach($compare_list as $product_id) { 
                                    $product = wc_get_product($product_id);
                                    $category_ids = $product->get_category_ids();
                                    $categories = [];
                                    foreach ($category_ids as $id) {
                                        $categories[] = get_term($id)->name;
                                    }
                            ?>
                            <td class="col">
                                <div class="product__top">
                                    <div class="product__remove">
                                        <button class="wpc-delete-button" data-product-id="<?php echo esc_html( $product_id ); ?>"><i class="ri-close-line"></i></button> 
                                    </div>
                                    <div><?php echo wp_kses_post(( $product->get_image('small') )) ; ?></div>
                                    <div class="f__p-content">
                                        <span><?php echo esc_attr(implode(', ', $categories)); ?></span>
                                        <h6><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h6>
                                    </div>
                                </div>
                            </td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                            <td class="col">
                                <div  class="image__placeholder compare__product-btn"></div>
                                <!-- Popup Modal for Compare Product  -->
                                <div id="compareProductOverlay" class="compare__product-overlay"></div>
                                <div id="compareProductPopup" class="compare__product-popup">
                                    <button id="closePopup" class="close-popup-btn">&times;</button>
                                    <div class="compare__popup-content">

                                    <input type="text" class="benariz__compare-search" placeholder="Search for a product...">
                                    <?php
                                    $user_id = get_current_user_id();
                                    $args = array(
                                        'post_type'      => 'product',
                                        'posts_per_page' => -1 
                                    );
                                    $loop = new WP_Query($args);

                                    if ($loop->have_posts()) : ?>
                                        <div class="benariz_product-table wishlist__table-style">
                                            <div class="table__wrapper">
                                                <table class="compare__product-table">
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Price</th>
                                                        <th>Compare</th>
                                                    </tr>
                                                    <?php while ($loop->have_posts()) : $loop->the_post(); 
                                                        global $product;

                                                        // Get product data
                                                        $product_id = $product->get_id();
                                                        $product_name = get_the_title();
                                                        $product_price = $product->get_price_html();
                                                        $product_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail');

                                                        // Check if the product is already in the compare list
                                                        if (!benariz_is_product_in_compare_list($user_id, $product_id)) : ?>
                                                            <tr class="table__content">
                                                                <td>
                                                                    <div class="product__content">
                                                                        <img src="<?php echo esc_url($product_image[0]); ?>" alt="<?php echo esc_attr($product_name); ?>">
                                                                        <h5><?php echo esc_attr($product_name); ?></h5>
                                                                    </div>
                                                                </td>
                                                                <td><?php echo $product_price; ?></td>
                                                                <td>
                                                                <button class="wpc-compare-button wpc-tooltip-cart" data-product-id="<?php echo esc_attr($product_id); ?>" data-tooltip="Add to Compare"><i class="ri-shuffle-line"></i></button>
                                                                </td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    <?php endwhile; ?>
                                                </table>   
                                            </div>
                                        </div>

                                    <?php 
                                        wp_reset_postdata();
                                    else : 
                                        echo '<p>No products found.</p>';
                                    endif;
                                    ?>
                                    </div>

                                </div>
                            </td>
                            <?php } ?>
                        </tr>

                        <!-- Row for price -->
                        <tr class="row">
                            <th class="col">Price</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $product = wc_get_product($product_id);
                            ?>
                            <td class="col"><span class="compare__price"><?php echo wp_kses_post($product->get_price_html()); ?></span></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for availability -->
                        <tr class="row">
                            <th class="col">Availability</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $product = wc_get_product($product_id);
                                    $stock_status = $product->get_stock_status();
                                    if ($stock_status === 'instock') {
                                        $availablity = 'In Stock';
                                    } elseif ($stock_status === 'outofstock') {
                                        $availablity = 'Out of Stock';
                                    } elseif ($stock_status === 'onbackorder') {
                                        $availablity = 'On Back Order';
                                    }
                            ?>
                            <td class="col"><?php echo esc_html($availablity); ?></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for rating -->
                        <tr class="row">
                            <th class="col">Rating</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $product = wc_get_product($product_id);
                                    $average_rating = number_format($product->get_average_rating(),1);
                            ?>
                            <td class="col">
                                <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                                </svg>(<?php echo esc_html($average_rating); ?>)
                            </td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for fabric -->
                        <tr class="row">
                            <th class="col">Fabric</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $fabric = wp_get_post_terms($product_id, 'pa_fabric');
                                    $fabric_attributes = [];
                                    foreach($fabric as $id){
                                        $fabric_attributes[] = $id->name;
                                    }
                            ?>
                            <td class="col"><?php echo esc_attr((!$fabric_attributes)? '-' : implode(', ', $fabric_attributes)); ?></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for color -->
                        <tr class="row">
                            <th class="col">Color</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $product = wc_get_product($product_id);
                                    $color_attributes = $product->get_attribute('pa_color');        
                            ?>
                            <td class="col"><?php echo (!$color_attributes)?'-': esc_html($color_attributes); ?></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for weight -->
                        <tr class="row">
                            <th class="col">Weight</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $weight = wp_get_post_terms($product_id, 'pa_weight');
                                    $weight_attributes = [];
                                    foreach($weight as $id){
                                        if (is_object($id) && isset($id->name)) {
                                            // If $id is an object, access the name property
                                            $weight_attributes[] = $id->name;
                                        } elseif (is_array($id) && isset($id['name'])) {
                                            // If $id is an array, access the name key
                                            $weight_attributes[] = $id['name'];
                                        } else {
                                            // Handle the case where name is not available
                                            $weight_attributes[] = '-'; 
                                        }
                                        
                                    }
                            ?>
                            <td class="col"><?php echo esc_attr((!$weight_attributes)? '-' : implode(', ', $weight_attributes)); ?></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for brand -->
                        <tr class="row">
                            <th class="col">Brand</th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $brands = wp_get_post_terms($product_id, 'pa_brand');
                                    $brand_attributes = [];
                                    foreach($brands as $brand){
                                        $brand_attributes[] = $brand->name;
                                    }
                            ?>
                            <td class="col"><?php echo esc_attr((!$brand_attributes)? '-' : implode(', ', $brand_attributes)); ?></td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>

                        <!-- Row for actions -->
                        <tr class="row">
                            <th class="col"></th>
                            <?php 
                                foreach($compare_list as $product_id){
                                    $product = wc_get_product($product_id);
                                    $stock_status = $product->get_stock_status();
                                    if ($stock_status === 'instock') {
                                        $availablity = 'In Stock';
                                    } elseif ($stock_status === 'outofstock') {
                                        $availablity = 'Out of Stock';
                                    } elseif ($stock_status === 'onbackorder') {
                                        $availablity = 'On Back Order';
                                    }
                            ?>
                            <td class="col">
                                <?php if($product->get_type() === "grouped"){ ?>
                                    <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                        <button disabled>Add To Cart </button>
                                    </div>
                                <?php } else { ?>
                                <?php if($stock_status === 'instock' || $stock_status === 'onbackorder'){ ?>
                                    <div class=""><a href="#" class="button compare__btn explore__btn wpc-add-to-cart-button" data-product-id="<?php echo esc_html($product_id); ?>">Add to cart</a></div>
                                <?php }else { ?>
                                    <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                        <button disabled>Add To Cart</button>
                                    </div>
                                <?php } 
                                    }
                                ?>
                            </td>
                            <?php } ?>
                            <?php if(count($compare_list)<3){ ?>
                                <td class="col"></td>
                            <?php } ?>
                        </tr>
                    </table>
                </div>
            </div>

    </section>
    <?php
}
add_shortcode('wpc_compare_page', 'benariz_compare_page_shortcode');


// Ensure WooCommerce is active before overriding templates
if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {

    // Override WooCommerce mini-cart template
    function wpc_override_woocommerce_template($template, $template_name, $template_path) {
        global $woocommerce;

        $_template = $template;
        if (!$template_path) {
            $template_path = $woocommerce->template_url;
        }

        $plugin_path = untrailingslashit(plugin_dir_path(__FILE__)) . '/woocommerce/';

        // Look within passed path within the theme - this is priority
        $template = locate_template(
            array(
                $template_path . $template_name,
                $template_name
            )
        );

        // Modification: Look within your plugin
        if (!$template && file_exists($plugin_path . $template_name)) {
            $template = $plugin_path . $template_name;
        }

        // Use default template
        if (!$template) {
            $template = $_template;
        }

        return $template;
    }
    add_filter('woocommerce_locate_template', 'wpc_override_woocommerce_template', 10, 3);
}




