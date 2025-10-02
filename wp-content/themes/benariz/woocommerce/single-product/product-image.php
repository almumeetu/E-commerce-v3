<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
	'woocommerce_single_product_image_gallery_classes',
	array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	)
);
?>
<!-- <div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">
	<div class="woocommerce-product-gallery__wrapper">
		<?php
		if ( $post_thumbnail_id ) {
			$html = wc_get_gallery_image_html( $post_thumbnail_id, true );
		} else {
			$html  = '<div class="woocommerce-product-gallery__image--placeholder">';
			$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ), esc_html__( 'Awaiting product image', 'benariz' ) );
			$html .= '</div>';
		}

		echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

		do_action( 'woocommerce_product_thumbnails' );
		?>
	</div>
</div> -->
<?php
    $product_title = $product->get_name();
    // $product_image_id = $product->get_image_id();
    $product_image_url = wp_get_attachment_image_url( $post_thumbnail_id, 'large' );
    $product_gallery_ids = $product->get_gallery_image_ids();
    ?>
    <div class="offer__left">
        <div class="product-imgs d-flex">
            <div class="img-display">
                <div class="img-showcase">
                    <?php
                    $index = 1;

                    // Get the main product image ID and URL
                    $product_image_id = get_post_thumbnail_id($product->get_id()); 
                    $product_image_url = wp_get_attachment_image_url($product_image_id, 'large'); 
                    $product_image_url_thumbnail = wp_get_attachment_image_url($product_image_id, 'thumbnail'); 

                    // Check if the main product image exists
                    if ($product_image_url) {
                        echo '<img id="single__product-zoom" data-id="' . $index . '" class="zoom" src="' . esc_url($product_image_url) . '" data-zoom-image="' . esc_url($product_image_url) . '" alt="' . esc_attr($product_title) . '">';
                    }

                    // Loop through gallery images
                    $product_gallery_ids = $product->get_gallery_image_ids(); 
                    if (!empty($product_gallery_ids)) {
                        foreach ($product_gallery_ids as $gallery_image_id) {
                            $gallery_image_url = wp_get_attachment_image_url($gallery_image_id, 'large');
                            echo '<img data-id="' . $index . '" class="zoom-gallery" src="' . esc_url($gallery_image_url) . '" data-zoom-image="' . esc_url($gallery_image_url) . '" alt="' . esc_attr($product_title) . '">';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="img-select">
                    <?php
                    $index = 1;

                    // Check if the main product image exists
                    if ($product_image_url) {
                        echo '<div class="img-item">
                            <a href="#" data-id="' . esc_attr($index) . '" data-large="' . esc_url($product_image_url) . '">
                                <img src="' . esc_url($product_image_url_thumbnail) . '" alt="' . esc_attr($product_title) . '">
                            </a>
                        </div>';
                        $index++;
                    }

                    // Loop through gallery images
                    if (!empty($product_gallery_ids)) {
                        foreach ($product_gallery_ids as $gallery_image_id) {
                            $gallery_image_url = wp_get_attachment_image_url($gallery_image_id, 'large');
                            $gallery_image_url_thumbnail = wp_get_attachment_image_url($gallery_image_id, 'thumbnail'); // Get thumbnail URL for gallery images
                            
                            echo '<div class="img-item">
                                <a href="#" data-id="' . esc_attr($index) . '" data-large="' . esc_url($gallery_image_url) . '">
                                    <img src="' . esc_url($gallery_image_url_thumbnail) . '" alt="' . esc_attr($product_title) . '">
                                </a>
                            </div>';
                            $index++;
                        }
                    }
                    ?>
            </div>
        </div>
    </div>

  