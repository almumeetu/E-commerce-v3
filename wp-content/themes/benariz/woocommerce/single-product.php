<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $benariz_option;
$product_detalis_breadcrumb = isset($benariz_option['benariz_prod_breadcrumb']) ? $benariz_option['benariz_prod_breadcrumb'] : '';

get_header( 'shop' ); ?>
    <?php if($product_detalis_breadcrumb){ ?>
		<div class="single_product_breadcrumb_wrap">
			<?php
				benariz_display_breadcrumb();
			?>
		</div>
	<?php } ?>

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<section class="product__details-slider">
			  <div class="container-fluid">
				<?php wc_get_template_part( 'content', 'single-product' ); ?>	     
		      </div>
			</section>

		<?php endwhile; // end of the loop. ?>
    
	<?php
	if (($benariz_option['benariz_prod_related'] ?? 0) == 1) : 
		echo do_shortcode('[benariz_related_products]');
	endif;
		/**
		 * woocommerce_after_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action( 'woocommerce_after_main_content' );

		
	?>

	<?php
		/**
		 * woocommerce_sidebar hook.
		 *
		 * @hooked woocommerce_get_sidebar - 10
		 */
		do_action( 'woocommerce_sidebar' );
		
	?>

<?php
get_footer( 'shop' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */

