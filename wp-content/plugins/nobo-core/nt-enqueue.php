<?php
function benariz_enqueue_custom_product_tabs_scripts() {
    $js_dir = plugin_dir_url( __FILE__ ) . 'js';
	$css_dir = plugin_dir_url( __FILE__ ) . 'css';
    wp_enqueue_style( 'nt-widget-style', $css_dir . '/elementor-widget.css', array(), '1.0' );
    wp_enqueue_script( 'elementor-widget-js', $js_dir . '/elementor-widget.js', array('jquery'), '1.0', true );

    // Enqueue Lightbox CSS and JS 
    wp_enqueue_style( 'simple-lightbox-style', $css_dir . '/simple-lightbox.min.css', array(), '1.0' );
    wp_enqueue_script( 'simple-lightbox-js', $js_dir . '/simple-lightbox.jquery.min.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'video-lightbox-js', $js_dir . '/videoLightning.min.js', array('jquery'), '1.0', true );

    //wp_enqueue_script('custom-product-tabs', get_template_directory_uri() . '/js/nt-product-tab.js', ['jquery'], '1.0', true);
    wp_localize_script('custom-product-tabs', 'custom_product_tabs_params', [
        'ajax_url' => admin_url('admin-ajax.php'),
    ]);
    wp_localize_script('elementor-widget-js', 'customSwiperData', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'product_id' => get_the_ID() // This assumes you are on a single product page
    ));
   // wp_enqueue_style('custom-product-tabs-style', get_template_directory_uri() . '/css/custom-product-tabs.css');
}
add_action('wp_enqueue_scripts', 'benariz_enqueue_custom_product_tabs_scripts');

// Enqueue scripts and styles
// function be_enqueue_ajax_products_tab_widget_assets() {
//     wp_enqueue_style('slick-carousel', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
//     wp_enqueue_style('slick-carousel-theme', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
//     wp_enqueue_script('slick-carousel', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
//     wp_enqueue_script('custom-product-tabs-ajax', plugin_dir_url(__FILE__) . 'js/ajax-products-tab-widget.js', array('jquery'), null, true);

//     wp_localize_script( 'custom-product-tabs-ajax', 'customProductTabs', array(
//         'ajaxurl' => admin_url( 'admin-ajax.php' ),
//     ));
// }
// add_action('wp_enqueue_scripts', 'be_enqueue_ajax_products_tab_widget_assets');

function enqueue_custom_scripts() {
    
    // Localize script to pass ajax_url
    wp_localize_script('hotspot-script', 'ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');


