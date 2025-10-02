<?php

function benariz_get_theme_options( $key = '', $default = '' ){
	global $benariz_theme_options;
	
	if( !$key ){
		return $benariz_theme_options;
	}
	else if( isset($benariz_theme_options[$key]) ){
		return $benariz_theme_options[$key];
	}
	else{
		return $default;
	}
}

// Blog Page Excerpt Functions 
function benariz_custom_excerpt_length($length) {
    global $benariz_option;
    
    $excerpt_length = isset($benariz_option['benariz_blog_excerpt_max_words']) ? (int) $benariz_option['benariz_blog_excerpt_max_words'] : 20;
    return $excerpt_length === -1 ? 55 : $excerpt_length;
}
add_filter('excerpt_length', 'benariz_custom_excerpt_length', 999);

function benariz_custom_excerpt_more($more) {    
	global $benariz_option; 
    return isset($benariz_option['benariz_blog_excerpt_max_words']) && $benariz_option['benariz_blog_excerpt_max_words'] == -1 ? '' : '...';
}
add_filter('excerpt_more', 'benariz_custom_excerpt_more');

function benariz_custom_excerpt_strip_tags($excerpt) {  
	global $benariz_option;  
    // Check if the setting to strip tags is enabled
    $strip_tags = isset($benariz_option['benariz_blog_excerpt_strip_tags']) ? $benariz_option['benariz_blog_excerpt_strip_tags'] : false;
	$excerpt_length = isset($benariz_option['benariz_blog_excerpt_max_words']) ? (int) $benariz_option['benariz_blog_excerpt_max_words'] : 20;

    if ($strip_tags) {
        $excerpt = wp_strip_all_tags($excerpt);
    }

	if ($excerpt_length !== -1) {
        $words = explode(' ', $excerpt);
        if (count($words) > $excerpt_length) {
            $excerpt = implode(' ', array_slice($words, 0, $excerpt_length)) . '...';
        }
    }
    return $excerpt;
}
add_filter('the_excerpt', 'benariz_custom_excerpt_strip_tags', 10);

// Blog Page Post per Page Function
function benariz_set_products_per_page( $query ) {
    global $benariz_option; 

    if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'product' ) ) {
        $products_per_page = isset( $benariz_option['benariz_prod_cat_per_page'] ) ? intval( $benariz_option['benariz_prod_cat_per_page'] ) : 12;
        $query->set( 'posts_per_page', $products_per_page );
    }
}
add_action( 'pre_get_posts', 'benariz_set_products_per_page' );

