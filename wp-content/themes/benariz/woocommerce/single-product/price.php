<?php
/**
 * Single Product Price
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/price.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
global $benariz_option;
$show_price = isset($benariz_option['benariz_prod_price']) ? $benariz_option['benariz_prod_price'] : '';

global $product;

if($show_price){
?>
<div class="f__p-price d-flex">
  <p class=" current__price"><?php echo wc_price($product->get_price()); ?></p>
  <span class="old__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>   
</div>
<?php } ?>