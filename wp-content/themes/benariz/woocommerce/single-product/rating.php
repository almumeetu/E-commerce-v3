<?php
/**
 * Single Product Rating
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/rating.php.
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

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
global $benariz_option;
$show_product_rating = isset($benariz_option['benariz_prod_rating']) ? $benariz_option['benariz_prod_rating'] : '';

global $product;

if($show_product_rating){
    if ( ! wc_review_ratings_enabled() ) {
        return;
    }

        $average_rating = $product->get_average_rating(); // Get the average rating
        $rating_count = $product->get_review_count(); // Get the number of reviews
    
        // Convert average rating to number of full stars, half stars, and empty stars
        $full_stars = floor($average_rating);
        $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
        $empty_stars = 5 - $full_stars - $half_star;
    ?>

    <div class="product__review d-flex">
        <?php 
        // Display full stars
        
        for ($i = 0; $i < $full_stars; $i++) {
            echo '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                </svg>';
        }
        // Display half star
        if ($half_star) {
            for($i=0; $i<$half_star;$i++){
            echo '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_3808_26908)">
                <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#E8E8EA"/>
                <g clip-path="url(#clip1_3808_26908)">
                <path d="M9.53834 1.60996C9.70914 1.19932 10.2909 1.19932 10.4617 1.60996L12.5278 6.57744C12.5998 6.75056 12.7626 6.86885 12.9495 6.88383L18.3123 7.31376C18.7556 7.3493 18.9354 7.90256 18.5976 8.19189L14.5117 11.6919C14.3693 11.8139 14.3071 12.0053 14.3506 12.1876L15.5989 17.4208C15.7021 17.8534 15.2315 18.1954 14.8519 17.9635L10.2606 15.1592C10.1006 15.0615 9.89938 15.0615 9.73937 15.1592L5.14806 17.9635C4.76851 18.1954 4.29788 17.8534 4.40108 17.4208L5.64939 12.1876C5.69289 12.0053 5.6307 11.8139 5.48831 11.6919L1.40241 8.19189C1.06464 7.90256 1.24441 7.3493 1.68773 7.31376L7.05054 6.88383C7.23744 6.86885 7.40024 6.75056 7.47225 6.57744L9.53834 1.60996Z" fill="#FDB022"/>
                </g>
                </g>
                <defs>
                <clipPath id="clip0_3808_26908">
                <rect width="20" height="20" fill="white"/>
                </clipPath>
                <clipPath id="clip1_3808_26908">
                <rect width="10" height="20" fill="white"/>
                </clipPath>
                </defs>
                </svg>';
            }
        }
        if($empty_stars){
            for($i=0;$i<$empty_stars;$i++){
            echo '<svg width="20" height="20" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_2538_10484)">
                <path d="M7.53834 1.50987C7.70914 1.09922 8.29086 1.09922 8.46166 1.50987L9.99874 5.20546C10.0707 5.37858 10.2336 5.49686 10.4204 5.51185L14.4102 5.8317C14.8535 5.86724 15.0332 6.42049 14.6955 6.70983L11.6557 9.31368C11.5133 9.43566 11.4512 9.62705 11.4947 9.80943L12.4234 13.7027C12.5265 14.1353 12.0559 14.4772 11.6764 14.2454L8.26063 12.1591C8.10062 12.0614 7.89938 12.0614 7.73937 12.1591L4.32363 14.2454C3.94408 14.4772 3.47345 14.1353 3.57665 13.7027L4.50534 9.80943C4.54884 9.62705 4.48665 9.43566 4.34426 9.31368L1.30453 6.70983C0.966758 6.4205 1.14652 5.86724 1.58985 5.8317L5.57955 5.51185C5.76645 5.49686 5.92925 5.37858 6.00126 5.20546L7.53834 1.50987Z" fill="#E8E8EA"/>
                </g>
                <defs>
                <clipPath id="clip0_2538_10484">
                <rect width="20" height="20" fill="white"/>
                </clipPath>
                </defs>
                </svg>';
            }
        }
        
        ?>
        <span>(<?php echo esc_html( $rating_count );?> Reviews)</span>
                            
    </div>
    <?php
}