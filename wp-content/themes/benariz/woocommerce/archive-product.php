<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
global $benariz_option;
?>
<div class="page-container">
	<div class="benariz__shop-breadcrumb-area">
		<?php benariz_display_breadcrumb(); ?>
	</div>
	<div id="main-content">
		<div id="primary" class="site-content">

		<?php if ( woocommerce_product_loop() ) : ?>
		  <section class="shop__product-wrapper ">	
            <div class="container-fluid">
				<div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_layout'] ?? "0-1-0") == "0-1-1" ? "row d-flex flex-row-reverse" : "row"); ?>">
					<div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_layout'] ?? "0-1-0") == "0-1-0" ? "d-none" : (($benariz_option['benariz_prod_cat_layout'] ?? "1-0-0") == "1-1-0" ? "col-lg-3 shop__left-area" : "col-lg-3 shop__left-area")); ?>">
						<button id="toggle-filter" class="btn explore__btn">Toggle Filter</button>
						<form id="filter-products-form">
							<div id="filter__sidebar" class="filter__sidebar-area">
								<h3 class="filter_heading"><button id="close-filter" type="button" class="close-filter" aria-label="Close">×</button></h3>
								
								<!-- Existing filter sections -->
								<?php 
									if (is_active_sidebar(esc_attr($benariz_option['benariz_prod_cat_left_sidebar'] ?? '')) && ($benariz_option['benariz_prod_cat_layout'] === '1-1-0')) :
										dynamic_sidebar(esc_attr($benariz_option['benariz_prod_cat_left_sidebar']));
									endif; 
									if (is_active_sidebar(esc_attr($benariz_option['benariz_prod_cat_right_sidebar'] ?? '')) && ($benariz_option['benariz_prod_cat_layout'] === '0-1-1')) :
										dynamic_sidebar(esc_attr($benariz_option['benariz_prod_cat_right_sidebar']));
									endif;
								?>
							</div>
						</form>	
					</div>
					<div class="<?php echo esc_attr(($benariz_option['benariz_prod_cat_layout'] ?? "0-1-0") == "0-1-0" ? "col-xl-12 col-lg-12 shop__right-area" : (($benariz_option['benariz_prod_cat_layout'] ?? "1-0-0") == "1-1-0" ? "col-lg-9 col-lg-9 shop__right-area" : "col-lg-9 col-lg-9 shop__right-area")); ?>">
						<div class="row">
							<div class="listing__header">
								<div class="shop__view-toggle view__options">
									<span>View as:</span> <button id="shop__grid-view" class="active"><i class="ri-grid-fill"></i></button>
									<button id="shop__list-view"><i class="ri-list-check"></i></button>
								</div>
								<div class="before-loop-wrapper sorting__options">
									<?php do_action( 'woocommerce_before_shop_loop' ); ?>
								</div>
							</div>
							<div class="woocommerce-filters-selected">
								<div class="d-flex filters__wrapper">
									<div class="selected-filters"></div>
									<button class="clear-filters">Clear Filters </button>
								</div>
							</div>
						</div>
						<div class="woocommerce shop__main-products tab__area">
							<?php
							woocommerce_product_loop_start();
							if( wc_get_loop_prop( 'total' ) ){
								while ( have_posts() ){
									the_post();
									do_action( 'woocommerce_shop_loop' );
									wc_get_template_part( 'content', 'product' );
								}
							}
							woocommerce_product_loop_end();
							?>
						</div>
						<div id="pagination-container" class="after-loop-wrapper shop__pagination">
							<?php do_action( 'woocommerce_after_shop_loop' ); ?>
						</div>
					</div>
				</div>
			</div>
		  </section>
			
		<?php else: ?>
			<?php do_action( 'woocommerce_no_products_found' ); ?>
		<?php endif; ?>

	<?php
		do_action( 'woocommerce_after_main_content' );
	?>
		</div>
	</div>
</div>

<?php get_footer(); ?>