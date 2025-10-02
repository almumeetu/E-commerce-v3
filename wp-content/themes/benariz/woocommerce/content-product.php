<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
global $benariz_option;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
$product_id = $product->get_ID();
$default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' );
$user_id = get_current_user_id();
$categories_name = wc_get_product_category_list($product_id, ', ');
?>
<div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_columns'] ?? 0) == '6' ? "col-xl-2 col-lg-2 col-md-4 col-sm-12 product-grid-view single__product-wrapper" : (($benariz_option['benariz_prod_cat_columns'] ?? 0) == '4' ? "col-xl-3 col-lg-3 col-md-4 col-sm-12 product-grid-view single__product-wrapper" : (($benariz_option['benariz_prod_cat_columns'] ?? 0) == '2' ? "col-xl-6 col-lg-6 col-md-6 col-sm-12 product-grid-view single__product-wrapper" : "col-xl-4 col-lg-4 col-md-6 col-sm-12 product-grid-view single__product-wrapper"))); ?>">
    <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type('variable')); ?>">
        <?php if (($benariz_option['benariz_prod_cat_thumbnail'] ?? 0) == 1) : ?>
            <?php do_action('woocommerce_before_shop_loop_item_title'); ?>
        <?php endif; ?>
        
        <div class="featured__author d-flex">
            <div class="f__p-content">
                <?php if (($benariz_option['benariz_prod_cat_cat'] ?? 0) == 1) : ?>
                    <span><?php echo wp_kses_post($categories_name); ?></span>
                <?php endif; ?>
                <?php if (($benariz_option['benariz_prod_cat_title'] ?? 0) == 1) : ?>
                    <h6><?php do_action('woocommerce_shop_loop_item_title'); ?></h6>
                <?php endif; ?>
                <?php if (($benariz_option['benariz_prod_cat_variation'] ?? 0) == 1) : ?>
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
                <?php endif; ?>
            </div>
            <?php if (($benariz_option['benariz_prod_cat_price'] ?? 0) == 1) : ?>
                <?php do_action('woocommerce_after_shop_loop_item_title'); ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="col-lg-12 product-list-view single__product-wrapper">
    <div class="list__products-wrapper">
        <div class="f__product list__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type('variable')); ?>">
            <div class="row">
                <div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_thumbnail'] ?? 0) == 1 ? "col-xl-3 col-md-4 col-sm-12" : "d-none"); ?>">
                    <?php do_action('woocommerce_before_shop_loop_item_title'); ?>
                </div>
                <div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_thumbnail'] ?? 0) == 1 ? "col-xl-9 col-md-8 col-sm-12" : "col-xl-12 col-md-12 col-sm-12"); ?>">
                    <div class="list__product-content">
                        <?php if (($benariz_option['benariz_prod_cat_cat'] ?? 0) == 1) : ?>
                            <span><?php echo wp_kses_post($categories_name); ?></span>
                        <?php endif; ?>
                        <?php if (($benariz_option['benariz_prod_cat_title'] ?? 0) == 1) : ?>
                            <h4><?php do_action('woocommerce_shop_loop_item_title'); ?></h4>
                        <?php endif; ?>
                        <?php if (($benariz_option['benariz_prod_cat_desc'] ?? 0) == 1) : ?>
                            <p><?php echo esc_html($product->get_short_description()); ?></p>
                        <?php endif; ?>
                        <?php if (($benariz_option['benariz_prod_cat_price'] ?? 0) == 1) : ?>
                            <?php do_action('woocommerce_after_shop_loop_item_title'); ?>
                        <?php endif; ?>
                        <?php if (($benariz_option['benariz_prod_cat_variation'] ?? 0) == 1) : ?>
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

                        <?php endif; ?>
                        <?php if (($benariz_option['benariz_prod_cat_size'] ?? 0) == 1) : ?>
                            <div class="p-size">
                                <?php
                                if (isset($attributes['pa_size'])) { 
                                    $size_term_ids = $attributes['pa_size']->get_options();
                                    $size_names = array_map('esc_html', array_map(function ($id) {
                                        return get_term_by('id', $id, 'pa_size')->name ?? '';
                                    }, $size_term_ids));
                                    ?>
                                    <p><label for="size">Available Sizes: </label> <?php echo implode(', ', $size_names); ?></p>
                                    <?php
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


