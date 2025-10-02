<?php
/**
 * Additional Information tab
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/tabs/additional-information.php.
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

defined( 'ABSPATH' ) || exit;

global $product;

$heading = apply_filters( 'woocommerce_product_additional_information_heading', __( 'Additional information', 'benariz' ) );

?>

<?php if ( $heading ) : ?>
<?php endif; ?>


<div id="additional__info" class="product__tabcontent ">
                  <div class="additional__info-content ">
                   <div class="col-xl-6">
                     <table class="table">
                        
                        <tbody>
                            <tr>
                                <td class="t__heading">Material</td>
                                <td class="t__content">80% cotton, 20% linen</td>
                            </tr>
                            <tr>
                                <td class="t__heading">Fabric Weight</td>
                                <td class="t__content">260g</td>
                            </tr>
                            <tr>
                                <td class="t__heading">Style</td>
                                <td class="t__content">Casual</td>
                            </tr>
                            <tr>
                                <td class="t__heading">Technics</td>
                                <td class="t__content">TIE DYED</td>
                            </tr>
                            <tr>
                                <td class="t__heading">Dimensions</td>
                                <td class="t__content">100 x 37 x 100 cm</td>
                            </tr>
                        </tbody>
                    </table>
                   </div>
                  </div>

 </div>
 <?php do_action( 'woocommerce_product_additional_information', $product ); ?>