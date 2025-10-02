<?php
/**
 * benariz functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package benariz
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function benariz_setup() {
	/* Add editor-style.css file*/
	add_editor_style();
	
	/* Add Theme Support */
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
	add_theme_support( 'post-formats', array( 'audio', 'gallery', 'quote', 'video' ) );		
	
	add_theme_support( 'post-thumbnails' );
	
	add_theme_support( 'automatic-feed-links' );
	
	add_theme_support( 'title-tag' );
	
	add_theme_support( 'custom-header' );
	
	$defaults = array(
		'default-color'         => ''
		,'default-image'        => ''
	);
	add_theme_support( 'custom-background', $defaults );
	
	add_theme_support( 'woocommerce' );
	
	add_theme_support( 'wc-product-gallery-slider' );

	remove_theme_support( 'widgets-block-editor' );
	
	if ( ! isset( $content_width ) ){ $content_width = 1200; }
	
	/* Translation */
	load_theme_textdomain( 'benariz', get_template_directory() . '/languages' );
	
	/* Register Menu Location */
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Navigation', 'benariz' ),
	) );
    register_nav_menus( array(
		'category-dropdown' => esc_html__( 'Category Menu', 'benariz' ),
	) );
	register_nav_menus( array(
		'vertical' => esc_html__( 'Vertical Navigation', 'benariz' ),
	) );
	register_nav_menus( array(
		'mobile' => esc_html__( 'Mobile Navigation', 'benariz' ),
	) );
	register_nav_menus( array(
		'top_header' => esc_html__( 'Header Top Navigation', 'benariz' ),
	) );
}
add_action( 'after_setup_theme', 'benariz_setup' );


/**
 * Enqueue scripts and styles.
 */
function benariz_scripts() {
	wp_enqueue_style( 'benariz-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'benariz-style', 'rtl', 'replace' );

	wp_enqueue_script( 'benariz-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
    wp_enqueue_style( "google-fonts2", "https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap", null );
	wp_enqueue_style( "google-fonts", "https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap", null );
    wp_enqueue_style( "bootstrap-css", get_template_directory_uri()."/assets/css/bootstrap.css");
    wp_enqueue_style( "animate-css", get_template_directory_uri()."/assets/css/animate.css");
    wp_enqueue_style( "swippebundle-css", "https://unpkg.com/swiper/swiper-bundle.min.css", null );
    wp_enqueue_style( "sz-fancybox-css", get_template_directory_uri()."/assets/css/fancybox.css");
    wp_enqueue_style( "remixicon-css", get_template_directory_uri()."/assets/css/remixicon.css");
    wp_enqueue_style( "font-awesome-css", get_template_directory_uri()."/assets/css/fontawesome.min.css");
    wp_enqueue_style( "spacing-css", get_template_directory_uri()."/assets/css/spacing.css");
    wp_enqueue_style( "main-css", get_template_directory_uri()."/assets/sass/main.css");

    // practice
    wp_enqueue_style( 'main-styles', get_template_directory_uri() . '/assets/sass/style.css' );

    wp_enqueue_script('wc-cart-fragments');
    wp_enqueue_script( "theme-main-js", get_template_directory_uri()."/assets/js/theme-main.js", array("jquery"), null,true );
    wp_localize_script('theme-main-js', 'ajaxurl', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'checkout_url'  => wc_get_checkout_url(),
    ));


    wp_enqueue_script( "bootstrap-bundle-js", get_template_directory_uri()."/assets/js/bootstrap-bundle.js", array("jquery"), null,true );
    wp_enqueue_script( "sz-fancybox-popup-js", get_template_directory_uri()."/assets/js/fancybox.umd.js", array("jquery"), null,true );
    wp_enqueue_script( "wow-js", get_template_directory_uri()."/assets/js/wow.js", array("jquery"), null,true );
    wp_enqueue_script( "isotope-js", get_template_directory_uri()."/assets/js/isotope-pkgd.js", array("jquery"), null,true );
    wp_enqueue_script( "main-js", get_template_directory_uri()."/assets/js/main.js", array("jquery"), null,true );
    wp_enqueue_script( "login-register-js", get_template_directory_uri()."/assets/js/login-register.js", array("jquery"), null,true );
    wp_enqueue_script( "woo-reviews-filter-js", get_template_directory_uri()."/assets/js/woo-reviews-filter.js", array("jquery"), null,true );
    wp_localize_script('woo-reviews-filter-js', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'product_id' => get_the_ID(),
        'nonce' => wp_create_nonce('custom_comment_nonce')
    ));
    wp_enqueue_script( "swippebundle-js", "https://unpkg.com/swiper/swiper-bundle.min.js", null );

    if ( is_shop() || is_product_category()) {
        wp_enqueue_script( 'shop-ajax', get_template_directory_uri() . '/assets/js/shop-ajax.js', array( 'jquery' ), null, true );

        // Localize the script with the AJAX URL
        wp_localize_script( 'shop-ajax', 'woocommerce_params', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
        ));
    }
    
    wp_enqueue_script( "elevatezoom", get_template_directory_uri()."/assets/js/elevatezoom.min.js", array("jquery"), null,true );
}
add_action( 'wp_enqueue_scripts', 'benariz_scripts' );

//Enqueue admin srcipt
function benariz_admin_script_enqueue(){
    wp_enqueue_media();
    wp_enqueue_script( "admin-main-js", get_template_directory_uri()."/assets/js/admin-main.js", array("jquery"), null,true );
}
add_action( 'admin_enqueue_scripts', 'benariz_admin_script_enqueue' );

function benariz_enqueue_styles() {
    wp_enqueue_style( 'benariz-main-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'benariz_enqueue_styles' );


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Theme options.
 */
require get_template_directory() . '/inc/benariz-framework/benariz-options/benariz-options.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}


require_once get_template_directory().'/framework/init.php';	

// AJAX Handler for load more button in shop page
function benariz_load_more_products_ajax_handler() {
    $ppp = (isset($_POST['ppp'])) ? $_POST['ppp'] : 6;
    $paged = (isset($_POST['paged'])) ? $_POST['paged'] : 1;

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $ppp,
        'paged' => $paged,
    );

    $query = new WP_Query($args);

    if($query->have_posts()) :
        while($query->have_posts()): $query->the_post();

            wc_get_template_part('content', 'product');

        endwhile;
    endif;

    wp_die();
}
add_action('wp_ajax_load_more_products', 'benariz_load_more_products_ajax_handler'); 
add_action('wp_ajax_nopriv_load_more_products', 'benariz_load_more_products_ajax_handler'); 


function benariz_add_elementor_support_for_custom_post_type() {
    // Replace 'custom_post_type' with your custom post type slug.
    add_post_type_support( 'benariz_footer_areas', 'elementor' );
	add_post_type_support( 'benariz_mega_menu', 'elementor' );
	add_post_type_support( 'benariz_category_menu', 'elementor' );
}

add_action( 'init', 'benariz_add_elementor_support_for_custom_post_type' );

//get footer block content
function get_elementor_content( $post_id ) {
    // Check if Elementor is active by checking if the class exists
    if ( class_exists( '\Elementor\Plugin' ) ) {
        $document = \Elementor\Plugin::$instance->documents->get( $post_id );

        // Check if the document is built with Elementor
        if ( $document && $document->is_built_with_elementor() ) {
            return \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $post_id );
        }
    }

    // Fallback to regular post content if Elementor is not active or the document is not built with Elementor
    return get_post_field( 'post_content', $post_id );
}

// Function to get the selected footer block content
function get_selected_footer_block_content() {
    // Assuming $benariz_options is the global variable for your Redux options
    global $benariz_option;

    $footer_block_id = isset( $benariz_option['benariz-footer-blocks'] ) ? $benariz_option['benariz-footer-blocks'] : '';

    if ( ! empty( $footer_block_id ) ) {
        return get_elementor_content( $footer_block_id );
    }

    return '';
}

// Hook into 'plugins_loaded' to ensure Elementor is available
add_action( 'plugins_loaded', 'check_elementor_and_register_content_functions' );

function check_elementor_and_register_content_functions() {
    if ( ! class_exists( '\Elementor\Plugin' ) ) {
        // Elementor is not active, avoid executing the dependent functions
        return;
    }

    // Your other initialization code can go here, or just use the functions defined above
}



//recently viewed products
function benariz_update_recently_viewed_products() {
    if (is_product()) {
        global $post;
        $viewed_products = isset($_COOKIE['woocommerce_recently_viewed']) ? explode('|', $_COOKIE['woocommerce_recently_viewed']) : [];
        if (!in_array($post->ID, $viewed_products)) {
            $viewed_products[] = $post->ID;
            $viewed_products = array_slice($viewed_products, -5); // Limit to last 5 viewed products
            setcookie('woocommerce_recently_viewed', implode('|', array_map('absint', $viewed_products)), time() + (86400 * 30), COOKIEPATH);
        }
    }
}
add_action('template_redirect', 'benariz_update_recently_viewed_products');

//recommendations product calculations
function benariz_track_abandoned_cart_products( $cart_item_data, $product_id ) {
    if ( ! WC()->session ) {
        return $cart_item_data;
    }

    $abandoned_cart = WC()->session->get( 'abandoned_cart', array() );
    if ( ! isset( $abandoned_cart[ $product_id ] ) ) {
        $abandoned_cart[ $product_id ] = 0;
    }

    $abandoned_cart[ $product_id ]++;
    WC()->session->set( 'abandoned_cart', $abandoned_cart );

    return $cart_item_data;
}
add_filter( 'woocommerce_add_cart_item_data', 'benariz_track_abandoned_cart_products', 10, 2 );

// Clear abandoned cart on checkout
function benariz_clear_abandoned_cart_data_on_checkout( $order_id ) {
    WC()->session->set( 'abandoned_cart', array() );
}
add_action( 'woocommerce_thankyou', 'benariz_clear_abandoned_cart_data_on_checkout' );

function get_abandoned_cart_recommendations( $limit = 5 ) {
    if ( ! WC()->session ) {
        return array();
    }

    $abandoned_cart = WC()->session->get( 'abandoned_cart', array() );

    if ( empty( $abandoned_cart ) ) {
        return array();
    }

    // Sort products by their count, descending
    arsort( $abandoned_cart );

    // Get top products
    $recommended_product_ids = array_slice( array_keys( $abandoned_cart ), 0, $limit, true );

    return $recommended_product_ids;
}

// Customer also bought product calculations
function get_customers_also_bought_products( $product_id, $limit = 5 ) {
    global $wpdb;

    // Get all orders containing the product
    $orders = $wpdb->get_col( $wpdb->prepare(
        "
        SELECT DISTINCT order_id
        FROM {$wpdb->prefix}woocommerce_order_items
        WHERE order_item_id IN (
            SELECT order_item_id
            FROM {$wpdb->prefix}woocommerce_order_itemmeta
            WHERE meta_key = '_product_id'
            AND meta_value = %d
        )
        ",
        $product_id
    ) );

    if ( ! $orders ) {
        return array();
    }

    // Get all products bought in those orders, excluding the current product
    $product_ids = $wpdb->get_col( $wpdb->prepare(
        "
        SELECT DISTINCT meta_value
        FROM {$wpdb->prefix}woocommerce_order_itemmeta
        WHERE meta_key = '_product_id'
        AND order_item_id IN (
            SELECT order_item_id
            FROM {$wpdb->prefix}woocommerce_order_items
            WHERE order_id IN (" . implode( ',', array_map( 'absint', $orders ) ) . ")
        )
        AND meta_value != %d
        ",
        $product_id
    ) );

    // Get product counts
    $product_counts = array_count_values( $product_ids );

    // Sort products by count, descending
    arsort( $product_counts );

    // Get top products
    $recommended_product_ids = array_slice( array_keys( $product_counts ), 0, $limit, true );

    return $recommended_product_ids;
}

// Function to calculate product recommendations
function get_combined_recommendations( $limit = 5 ) {
    $purchased_products = is_array( get_customers_also_bought_products( get_the_ID() ) ) ? get_customers_also_bought_products( get_the_ID() ) : array();
    $abandoned_cart_products = is_array( get_abandoned_cart_recommendations() ) ? get_abandoned_cart_recommendations() : array();
    $recently_viewed = is_array( benariz_update_recently_viewed_products() ) ? benariz_update_recently_viewed_products() : array();


    // Combine arrays and remove duplicates
    $combined_ids = array_unique( array_merge( $purchased_products, $abandoned_cart_products, $recently_viewed ) );

    // Limit the number of recommendations
    return array_slice( $combined_ids, 0, $limit );
}

// Function to display product recommendations
function benariz_display_combined_recommendations() {
    if ( ! is_product() ) {
        return;
    }

    $recommended_product_ids = get_combined_recommendations();

    if ( ! empty( $recommended_product_ids ) ) {
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => 5,
            'post__in'       => $recommended_product_ids,
            'orderby'        => 'post__in',
        );

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) {
            echo '<h2>' . __( 'Recommended Products', 'benariz' ) . '</h2>';
            echo '<ul class="products columns-4">';

            while ( $query->have_posts() ) {
                $query->the_post();
                wc_get_template_part( 'content', 'product' );
            }

            echo '</ul>';
        } else {
            echo '<p>No recommendations found.</p>';
        }

        wp_reset_postdata();
    } else {
        echo '<p>No recommendations found.</p>';
    }
}
add_action( 'woocommerce_after_single_product_summary', 'benariz_display_combined_recommendations', 20 );
remove_action( 'woocommerce_after_single_product_summary', 'benariz_display_combined_recommendations', 20 );

// function to get top rated products
function get_top_rated_products($number_of_products = 5) {
	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => $number_of_products,
		'meta_key'       => '_wc_average_rating',
		'orderby'       => 'meta_value_num',
		'order'         => 'DESC',
		'post_status'   => 'publish'
	);

	$query = new WP_Query($args);

	return $query->posts;
}

// Function for ajax search
function benariz_get_top_rated_products_live_search() {
    if ( ! defined('DOING_AJAX') || ! DOING_AJAX ) {
        wp_die('Not an AJAX request');
    }
    // Get the query parameter
    $query = isset($_GET['query']) ? sanitize_text_field($_GET['query']) : '';

    // Query for products based on user input
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 5, 
        's' => $query,
        'meta_key' => '_wc_average_rating',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    );

    $query = new WP_Query($args);
    if ($query->have_posts()) {
        echo '<div class="row g-3">';
        $item_count = 0;
        while ($query->have_posts()) {
            $query->the_post();
            $product_name = get_the_title();
            $product_price = wc_get_price_to_display(get_product(get_the_ID()));
            $product_image = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $product_link = get_permalink();
            
            if ($item_count < 4) {
                echo '<div class="col-lg-6">';
                echo '<div class="card">';
                echo '<a href="' . esc_url($product_link) . '">';
                echo '<img src="' . esc_url($product_image) . '" class="card-img-top" alt="' . esc_attr($product_name) . '">';
                echo '</a>';
                echo '<div class="card-body">';
                echo '<h5 class="card-title"><a href="' . esc_url($product_link) . '">' . esc_html($product_name) . '</a></h5>';
                echo '<p class="card-text">$' . esc_html($product_price) . '</p>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                $item_count++;
            } else {
                break;
            }
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<div class="alert alert-info">No products found.</div>';
    }

    wp_die();
}
add_action('wp_ajax_get_top_rated_products_live_search', 'benariz_get_top_rated_products_live_search');
add_action('wp_ajax_nopriv_get_top_rated_products_live_search', 'benariz_get_top_rated_products_live_search');


// Ajax search: on focus, on input
function benariz_ajax_search() {
    global $wpdb;

    // Get the query and category parameters
    $currency_symbol = get_woocommerce_currency_symbol();
    $query = isset($_GET['query']) ? sanitize_text_field($_GET['query']) : '';
    $category = isset($_GET['category']) ? intval($_GET['category']) : '';

    // Ensure this is an AJAX request
    if ( ! defined('DOING_AJAX') || ! DOING_AJAX ) {
        wp_die('Not an AJAX request');
    }

    // Prepare the SQL query
    $search_query = '%' . $wpdb->esc_like($query) . '%';

    // Build the SQL query to include category filter if selected
    $category_filter = '';
    if ($category) {
        $category_filter = $wpdb->prepare("AND tr.term_taxonomy_id = %d", $category);
    }

    $sql = $wpdb->prepare("
    SELECT DISTINCT p.ID, p.post_title, pm.meta_value AS price,
           (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_thumbnail_id') AS thumbnail_id,
           (SELECT GROUP_CONCAT(t.name) FROM {$wpdb->terms} t
            INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id
            INNER JOIN {$wpdb->term_relationships} tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
            WHERE tr.object_id = p.ID AND tt.taxonomy = 'product_cat') AS categories
    FROM {$wpdb->posts} p
    INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
    LEFT JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
    LEFT JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
    WHERE p.post_type = 'product'
    AND p.post_status = 'publish'
    AND pm.meta_key = '_price'
    AND p.post_title LIKE %s
    $category_filter
    GROUP BY p.ID
    ORDER BY (SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = p.ID AND meta_key = '_wc_average_rating') DESC
    LIMIT 5
", $search_query);


    $results = $wpdb->get_results($sql);

    if ($results) {
        echo '<div class="row g-3">';
        $item_count = 0;
        foreach ($results as $product) {
            $product_name = $product->post_title;
            $product_price = wc_get_price_to_display(get_product($product->ID));
            $product_image = wp_get_attachment_image_src($product->thumbnail_id, 'medium')[0];
            $product_link = get_permalink($product->ID);
            $product_categories = $product->categories ? $product->categories : 'No categories';
            
            if ($item_count < 4) {
                echo '<div class="col-lg-12 col-md-12 col-sm-12">';
                echo '<div class="card">';
                echo '<a href="' . esc_url($product_link) . '">';
                echo '<img src="' . esc_url($product_image) . '" class="card-img-top" alt="' . esc_attr($product_name) . '">';
                echo '</a>';
                echo '<div class="card-body">';
                echo '<h6 class="card-title product__title"><a href="' . esc_url($product_link) . '">' . esc_html($product_name) . '</a></h6>';
                // echo '<div class="card-text-wrapper">';
                echo '<p class="card-text">'. esc_attr($currency_symbol) .' ' . esc_html($product_price) . '</p>';
                // echo '<p class="card-text"><small>' . esc_html($product_categories) . '</small></p>';
                // echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                $item_count++;
            } else {
                break;
            }
        }
        echo '</div>';
        
        if (count($results) > 4) {
            // Construct the URL for the "View all results" link
            $search_url = esc_url(home_url('/')) . '?s=' . urlencode($query) . '&post_type=' . urlencode('product');
            echo '<div class="text-center mt-3 mb-3"><a href="' . $search_url . '" class="btn btn-search explore__btn">View all results</a></div>';
        }
    } else {
        echo '<div class="alert alert-info">No products found.</div>';
    }

    wp_die();
}

add_action('wp_ajax_ajax_search', 'benariz_ajax_search');
add_action('wp_ajax_nopriv_ajax_search', 'benariz_ajax_search');


// Function to display mega menu admin menus area
function display_mega_menu($menu_id, $item_id) {
    // Retrieve the content of the "benariz_mega_menu" post
    $menu_post = get_post($menu_id);
    $enable_mega_menu = get_post_meta($item_id, '_menu_item_enable_mega_menu', true);
    if ($menu_post && $enable_mega_menu && $menu_post->post_type === 'benariz_mega_menu') {
        if (class_exists('Elementor\Plugin')) {
            return \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($menu_id);
        } else {
            return apply_filters('the_content', $menu_post->post_content);
        }
    }
    return '';
}


function benariz_add_mega_menu_id_field($item_id, $item, $depth, $args) {
    // Retrieve the stored values for the current menu item
    $menu_id = get_post_meta($item_id, '_menu_item_mega_menu_id', true);
    $enable_mega_menu = get_post_meta($item_id, '_menu_item_enable_mega_menu', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-enable-mega-menu-<?php echo esc_attr($item_id); ?>">
            <input type="checkbox" id="edit-menu-item-enable-mega-menu-<?php echo esc_attr($item_id); ?>" name="menu-item-enable-mega-menu[<?php echo esc_attr($item_id); ?>]" value="1" <?php checked($enable_mega_menu, '1'); ?> />
            <?php _e('Enable Mega Menu', 'benariz'); ?>
        </label>
    </p>

    <p class="description description-wide <?php echo esc_attr($enable_mega_menu) ? '' : 'hidden'; ?>" id="mega-menu-dropdown-<?php echo esc_attr($item_id); ?>">
        <label for="edit-menu-item-mega-menu-id-<?php echo esc_attr($item_id); ?>">
            <?php _e('Select Mega Menu', 'benariz'); ?><br>
            <select id="edit-menu-item-mega-menu-id-<?php echo esc_attr($item_id); ?>" class="widefat" name="menu-item-mega-menu-id[<?php echo esc_attr($item_id); ?>]">
                <option value=""><?php _e('Select Mega Menu', 'benariz'); ?></option>
                <?php
                $mega_menus = get_posts(array('post_type' => 'benariz_mega_menu', 'numberposts' => -1));
                foreach ($mega_menus as $mega_menu) {
                    echo '<option value="' . esc_attr($mega_menu->ID) . '" ' . selected($menu_id, $mega_menu->ID, false) . '>' . esc_html($mega_menu->post_title) . '</option>';
                }
                ?>
            </select>
        </label>
    </p>
    <script>
        jQuery(document).ready(function($) {
            $('#edit-menu-item-enable-mega-menu-<?php echo esc_attr($item_id); ?>').change(function() {
                $('#mega-menu-dropdown-<?php echo esc_attr($item_id); ?>').toggleClass('hidden', !this.checked);
            });
        });
    </script>
    <?php
}
add_action('wp_nav_menu_item_custom_fields', 'benariz_add_mega_menu_id_field', 10, 4);


function benariz_save_mega_menu_id_field($menu_id, $menu_item_db_id) {
    $enable_mega_menu = isset($_POST['menu-item-enable-mega-menu'][$menu_item_db_id]) ? '1' : '0';
    update_post_meta($menu_item_db_id, '_menu_item_enable_mega_menu', $enable_mega_menu);

    if (isset($_POST['menu-item-mega-menu-id'][$menu_item_db_id])) {
        $mega_menu_id = absint($_POST['menu-item-mega-menu-id'][$menu_item_db_id]);
        update_post_meta($menu_item_db_id, '_menu_item_mega_menu_id', $mega_menu_id);
    }

    if (isset($_POST['menu-item-icon-image'][$menu_item_db_id])) {
        $icon_image = esc_url_raw($_POST['menu-item-icon-image'][$menu_item_db_id]);
        update_post_meta($menu_item_db_id, '_menu_item_icon_image', $icon_image);
    }
}
add_action('wp_update_nav_menu_item', 'benariz_save_mega_menu_id_field', 10, 2);


// function benariz_save_mega_menu_id_field($menu_id, $menu_item_db_id) {
//     // Save the "Enable Mega Menu" checkbox value
//     $enable_mega_menu = isset($_POST['menu-item-enable-mega-menu'][$menu_item_db_id]) ? '1' : '0';
//     update_post_meta($menu_item_db_id, '_menu_item_enable_mega_menu', $enable_mega_menu);

//     // Save the selected mega menu ID
//     if (isset($_POST['menu-item-mega-menu-id'][$menu_item_db_id])) {
//         $mega_menu_id = absint($_POST['menu-item-mega-menu-id'][$menu_item_db_id]);
//         update_post_meta($menu_item_db_id, '_menu_item_mega_menu_id', $mega_menu_id);
//     }

//    // Save the selected image ID
// }
// add_action('wp_update_nav_menu_item', 'benariz_save_mega_menu_id_field', 10, 2);

//Function to count post views
function benariz_increment_post_views() {
    if (is_single()) {
        global $post;
        $post_id = $post->ID;
        $views = get_post_meta($post_id, 'views', true);

        if ($views === '') {
            $views = 0;
        } else {
            $views++;
        }

        update_post_meta($post_id, 'views', $views);
    }
}
add_action('wp', 'benariz_increment_post_views');


// AJax color swatches
function benariz_load_color_image() {
    if (isset($_POST['color']) && isset($_POST['product_id'])) {
        $color = sanitize_text_field($_POST['color']);
        $product_id = intval($_POST['product_id']);
        $product = wc_get_product($product_id);

        // Get the available product variations
        $available_variations = $product->get_available_variations();

      
        foreach ($available_variations as $variation) {
            $attributes = $variation['attributes'];

            if (isset($attributes['attribute_pa_color']) && $attributes['attribute_pa_color'] === $color) {
               
                $image_id = $variation['image_id'];
                $image_url = wp_get_attachment_image_url($image_id, 'full');

              
                wp_send_json_success(array('image_url' => $image_url));
            }
        }

        
        wp_send_json_error(array('message' => 'No image found for this color.'));
    }

    wp_die();
}
add_action('wp_ajax_load_color_image', 'benariz_load_color_image');
add_action('wp_ajax_nopriv_load_color_image', 'benariz_load_color_image');

// Function to Load tab content on products tab widget
function benariz_load_tab_content() {
    $tabIndex = intval( $_POST['tab'] );
    $tabType = json_decode( stripslashes( $_POST['tabType'] ), true );
    $items = intval( $_POST['items'] );
    $columns = intval( $_POST['columns'] );
    $content_layout =  !empty(stripslashes($_POST['layout'])) ? stripslashes($_POST['layout']) : 'slider-view';

    if ( ! isset( $tabType[$tabIndex] ) ) {
        wp_send_json_error( 'Invalid tab index' );
    }

    $product_type = $tabType[$tabIndex]['product_type'];
    $parent = $tabType[$tabIndex]['parent_category'];

    $args = [
        'post_type' => 'product',
        'posts_per_page' => $items,
        'tax_query' => [],
    ];
    if ($parent) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field'    => 'id',
            'terms'    => (array)$parent,
            'operator' => 'IN',
            'include_children' => true, 
        ];
        $args['tax_query'] = $tax_query;
    }

    switch ( $product_type ) {
        case 'new_arrivals':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'top_rated':
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
            break;
        case 'on_sale':
            $args['meta_query'] = [
                [
                    'key' => '_sale_price',
                    'value' => '',
                    'compare' => '!=',
                ],
            ];
            break;
        case 'best_selling':
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
            break;
        default:
            wp_send_json_error( 'Unknown product type' );
            break;
    }

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        if ( $content_layout === 'slider-view' ) {
        ?>
            <div class="swiper swiper-container sz-swiper-container">
                <div class="swiper-wrapper">
                    <?php
                    while ($query->have_posts()) : $query->the_post();
                    global $product; 
                    $product_id = $product->get_ID();
                    $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'medium' );
                    $user_id = get_current_user_id();
                    $categories_name = wc_get_product_category_list($product_id, ', ');
                        ?>
                        <div class="swiper-slide">
                            <div class="">
                                <div class="">
                                    <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type( 'variable' )) ?>">
                                        <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url( $default_image_url ); ?>">
                                       
                                            <a href="<?php echo the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('full'); ?></a>
                                      
                                            <div class="overlay">
                                                <div class="icons">
                                                    <?php 
                                                    if($product->is_type('variable')) {
                                                        echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                    } else {
                                                        if (benariz_is_product_in_cart($product_id)) { 
                                                            echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
                                                        } else {
                                                                echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                        }
                                                    }
                                                    
                                                    if (benariz_is_product_in_wishlist($user_id, $product_id)) { 
                                                    echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
                                                    } else {
                                                        echo do_shortcode('[benariz_wishlist_button product_id="'. $product_id .'"]'); 
                                                    }
                                                    if (benariz_is_product_in_compare_list($user_id, $product_id)) { 
                                                        echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
                                                        } else {
                                                            echo do_shortcode('[benariz_compare_button product_id="'. $product_id .'"]'); 
                                                    }
                                                    echo do_shortcode('[benariz_quickview_button product_id="'. $product_id .'"]'); 
                                                    ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="featured__author d-flex">
                                            <div class="f__p-content">
                                                <span><?php echo wp_kses_post($categories_name); ?></span>
                                                <h6><a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a></h6>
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
                                            </div>
                                            <div class="f__p-price">
                                                <?php if ( esc_attr($product->is_type( 'variable' ) )) : ?>
                                                    <?php
                                                    // Get variations and prices
                                                    $available_variations = $product->get_available_variations();
                                                    $min_price = $product->get_variation_price('min', true);
                                                    $max_price = $product->get_variation_price('max', true);
                                                    ?>
                                                    <?php if ( $min_price !== $max_price ) : ?>
                                                        <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                                    <?php else : ?>
                                                        <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                                    <?php endif; ?>
                                                <?php else : ?>
                                                    <?php if ( $product->is_on_sale() ) : ?>
                                                        <span class="old__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                                        <p class="current__price"><?php echo wc_price( $product->get_sale_price() ); ?></p>
                                                    <?php else : ?>
                                                        <p class="current__price"><?php echo wc_price( $product->get_regular_price() ); ?></p>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    ?>
                </div>
                <div class="active swiper-button-next"><i class="ri-arrow-right-line"></i></div>
                <div class="active swiper-button-prev"><i class="ri-arrow-left-line"></i></div>
            </div>
        <?php
        } else {
            ?>
        <div class="best__deal-area product__tab-area">
            <div class="best-deal-product-wrapper">
                <div class="row">
                    <?php
                    while ($query->have_posts()) : $query->the_post();
                    global $product; 
                    $product_id = $product->get_ID();
                    $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'medium' );
                    $user_id = get_current_user_id();
                    $average_rating = $product->get_average_rating(); // Get the average rating
                    $rating_count = $product->get_review_count(); // Get the number of reviews
                
                    // Convert average rating to number of full stars, half stars, and empty stars
                    $full_stars = floor($average_rating);
                    $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                    $empty_stars = 5 - $full_stars - $half_star;
                    ?>
                    <div class="col-xl-<?php echo esc_attr(12/$columns); ?> col-lg-4 col-md-6 col-sm-6 col-12 mt-40 single-product-card">
                        <div class="best-deal-item">
                            <div class="f__product tab__product" data-product_id="<?php echo esc_attr($product_id); ?>" data-is-variable="<?php echo esc_attr($product->is_type( 'variable' )) ?>">
                                <div class="f__product-img text-center" data-default_image_url="<?php echo esc_url( $default_image_url ); ?>">
                                
                                    <a href="<?php echo the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('full'); ?></a>
                                
                                    <div class="overlay">
                                        <div class="icons">
                                            <?php 
                                            if($product->is_type('variable')) {
                                                echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                            } else {
                                                if (benariz_is_product_in_cart($product_id)) { 
                                                    echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a></button>';
                                                } else {
                                                        echo do_shortcode('[benariz_add_to_cart product_id="'. $product_id .'"]'); 
                                                }
                                            }
                                            
                                            if (benariz_is_product_in_wishlist($user_id, $product_id)) { 
                                            echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>';
                                            } else {
                                                echo do_shortcode('[benariz_wishlist_button product_id="'. $product_id .'"]'); 
                                            }
                                            if (benariz_is_product_in_compare_list($user_id, $product_id)) { 
                                                echo '<button  class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'. esc_url(get_site_url()) .'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>';
                                                } else {
                                                    echo do_shortcode('[benariz_compare_button product_id="'. $product_id .'"]'); 
                                            }
                                            echo do_shortcode('[benariz_quickview_button product_id="'. $product_id .'"]'); 
                                            ?>
                                        </div>
                                    </div>

                                </div>
                                <div class="content-area">
                                    <div class="product__review justify-content-center d-flex">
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
                                    </div>
                                    <div class="f__p-content">
                                        <h6><a href="<?php echo the_permalink(); ?>"><?php the_title(); ?></a></h6>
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
                                    </div>
                                    <div class="f__p-price">
                                        <?php if ( esc_attr($product->is_type( 'variable' ) )) : ?>
                                            <?php
                                            // Get variations and prices
                                            $available_variations = $product->get_available_variations();
                                            $min_price = $product->get_variation_price('min', true);
                                            $max_price = $product->get_variation_price('max', true);
                                            ?>
                                            <?php if ( $min_price !== $max_price ) : ?>
                                                <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                            <?php else : ?>
                                                <p class="current__price"><?php echo wc_price( $min_price ); ?></p>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <?php if ( $product->is_on_sale() ) : ?>
                                                <span class="old__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                                <span class="current__price"><?php echo wc_price( $product->get_sale_price() ); ?></span>
                                            <?php else : ?>
                                                <span class="current__price"><?php echo wc_price( $product->get_regular_price() ); ?></span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        <?php
        }
    } else {
        echo __('No products found', 'benariz');
    }

    wp_die(); // Ensure no extra output is sent
}
add_action('wp_ajax_load_tab_content', 'benariz_load_tab_content');
add_action('wp_ajax_nopriv_load_tab_content', 'benariz_load_tab_content');

// Function to load color variation in Hotspot Product widget
add_action('wp_ajax_get_product_colors', 'get_product_colors_callback');
add_action('wp_ajax_nopriv_get_product_colors', 'get_product_colors_callback');

function get_product_colors_callback() {
    if (!isset($_POST['product_id'])) {
        wp_send_json_error('Invalid product ID');
    }

    $product_id = intval($_POST['product_id']);
    $product = wc_get_product($product_id);
    if (!$product) {
        wp_send_json_error('Product not found');
    }

    $attributes = $product->get_attributes();
    $colorOptions = '';

    if (isset($attributes['pa_color'])) {
        $color_terms = wc_get_product_terms($product->get_id(), 'pa_color', ['fields' => 'all']);
        foreach ($color_terms as $term) {
            $color_data = get_term_meta($term->term_id, 'benariz_product_color_config', true);
            $color_data = unserialize($color_data);
            $hex_color = esc_attr($color_data['benariz_color_color'] ?? '#000');
            $colorOptions .= '<li class="list__color product__variation-color" data-border-color="' . $hex_color . '">
                                 <a href="#" class="color-option ' . esc_attr($term->slug) . '" data-color="' . esc_attr($term->slug) . '" data-bg-color="' . $hex_color . '"></a>
                             </li>';
        }
    }

    wp_send_json_success($colorOptions);
}

// Function to Load special offer tab content on products tab widget
function benariz_load_special_offer_tab_content() {
    $tabIndex = intval( $_POST['tab'] );
    $tabType = json_decode( stripslashes( $_POST['tabType'] ), true );
    $items = intval( $_POST['items'] );
    $columns = intval( $_POST['columns'] );

    if ( ! isset( $tabType[$tabIndex] ) ) {
        wp_send_json_error( 'Invalid tab index' );
    }

    $product_type = $tabType[$tabIndex]['product_type'];
    $parent = $tabType[$tabIndex]['parent_category'];

    $args = [
        'post_type' => 'product',
        'posts_per_page' => $items,
        'tax_query' => [],
    ];
    if ($parent) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field'    => 'id',
            'terms'    => (array)$parent,
            'operator' => 'IN',
            'include_children' => true, 
        ];
        $args['tax_query'] = $tax_query;
    }

    switch ( $product_type ) {
        case 'new_arrivals':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'top_rated':
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
            break;
        case 'on_sale':
            $args['meta_query'] = [
                [
                    'key' => '_sale_price',
                    'value' => '',
                    'compare' => '!=',
                ],
            ];
            break;
        case 'best_selling':
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
            break;
        default:
            wp_send_json_error( 'Unknown product type' );
            break;
    }

    $query = new WP_Query( $args );

    if ( $query->have_posts() ) {
        ?>
            <div class="swiper content__slider">
                <div class="swiper-wrapper tab__content-wrapper">
                    <?php
                        while ($query->have_posts()) : $query->the_post();
                        global $product; 
                        $product_id = $product->get_ID();
                        $default_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'medium' );
                        $user_id = get_current_user_id();
                        $categories_name = wc_get_product_category_list($product_id, ', ');

                        $regular_price = (float) $product->get_regular_price();
                        $sale_price = (float) $product->get_sale_price();
                        
                        if ( $regular_price > 0 && $sale_price > 0 ) {
                            $discount = round((( $regular_price - $sale_price ) / $regular_price) * 100);
                        }
                        ?>
                        <div class="single-item swiper-slide">
                            <div class="product-image">
                                <?php if( $sale_price > 0) : ?>
                                <span><?php echo esc_html( $discount ); ?>% off</span>
                                <?php endif; ?>
                                <a href="<?php echo the_permalink(); ?>"><?php echo woocommerce_get_product_thumbnail('full'); ?></a>
                            </div>
                            <div class="product-info">
                                <?php 
                                $title = get_the_title(); 
                                $title_words = explode(' ', $title); 
                                $short_title = implode(' ', array_slice($title_words, 0, 3)); 
                                ?>
                                <p><?php echo wp_kses_post($categories_name); ?></p>
                                <h5><a href="<?php echo the_permalink(); ?>"><?php echo esc_html( $short_title ); ?></a></h5>
                                <div class="product-price">
                                    <?php if ($sale_price) : ?>
                                        <!-- Display the old price and current sale price -->
                                        <span class="old-price"><?php echo wc_price($regular_price); ?></span>
                                        <span class="new-price"><?php echo wc_price($sale_price); ?></span>
                                        
                                    <?php else : ?>
                                        <!-- Display only the regular price if there's no sale -->
                                        <span class="new-price"><?php echo wc_price($regular_price); ?></span>
                                    <?php endif; ?>
                                    <p><?php echo $tab['tab_title']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        <?php
    } else {
        echo __('No products found', 'benariz');
    }

    wp_die(); // Ensure no extra output is sent
}
add_action('wp_ajax_load_special_offer_tab_content', 'benariz_load_special_offer_tab_content');
add_action('wp_ajax_nopriv_load_special_offer_tab_content', 'benariz_load_special_offer_tab_content');

// Related products shortcode


// Shop page ajax filter based on different attributes
function benariz_shop_ajax_filter_products() {
    $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
    $products_per_page = isset($_POST['products_per_page']) ? intval($_POST['products_per_page']) : 12;
    $search_query = isset($_POST['search_query']) ? sanitize_text_field($_POST['search_query']) : '';
    $current_category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : '';
    $orderby = isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'date';

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => $products_per_page,
        'paged' => $paged,
        'meta_query' => array(),
        'tax_query' => array(
            'relation' => 'AND',
        ),
    );


    switch ($orderby) {
        case 'popularity':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = 'total_sales';
            $args['order'] = 'DESC';
            break;
        case 'rating':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_wc_average_rating';
            $args['order'] = 'DESC';
            break;
        case 'date':
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
        case 'date-asc':
            $args['orderby'] = 'date';
            $args['order'] = 'ASC';
            break;
        case 'price':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
            $args['order'] = 'ASC';
            break;
        case 'price-desc':
            $args['orderby'] = 'meta_value_num';
            $args['meta_key'] = '_price';
            $args['order'] = 'DESC';
            break;
        default:
            $args['orderby'] = 'date';
            $args['order'] = 'DESC';
            break;
    }

    if ( ! empty( $search_query ) ) {
        $args['s'] = $search_query; // Include the search query in the WP_Query args
    }
    if ( ! empty( $current_category ) ) {
        $args['tax_query'][] = array(
            'taxonomy' => 'product_cat',
            'field'    => 'slug',
            'terms'    => $current_category,
        );
    }

    if ( isset( $_POST['filters'] ) ) {
        parse_str( $_POST['filters'], $filters );
        // Handle price filters
        if ( isset( $filters['min_price'] ) && isset( $filters['max_price'] ) ) {
            $args['meta_query'][] = array(
                'key' => '_price',
                'value' => array( $filters['min_price'], $filters['max_price'] ),
                'compare' => 'BETWEEN',
                'type' => 'NUMERIC',
            );
        }
        // Dynamic handling of all attributes (categories, brands, and other attributes)
        if ( ! empty( $filters['filters'] ) ) {
             if ( in_array('onsale', $filters['filters']) ) {
                $product_ids_on_sale = wc_get_product_ids_on_sale();
                $args['post__in'] = $product_ids_on_sale;
            }

            if ( in_array('instock', $filters['filters']) ) {
                $args['meta_query'][] = array(
                    'key'     => '_stock_status',
                    'value'   => 'instock',
                    'compare' => '=',
                );
            }
            foreach ( $filters['filters'] as $filter_url ) {
                $parsed_url = parse_url( $filter_url );

                // Check for product categories
                if ( isset( $parsed_url['path'] ) && strpos( $parsed_url['path'], '/product-category/' ) !== false ) {
                    $category_slug = basename( $parsed_url['path'] );
                
                    // Get the category object
                    $category = get_term_by( 'slug', $category_slug, 'product_cat' );
                
                    // Initialize the terms array
                    $terms = array($category_slug); // Start with the parent category
                
                    // Check if category has children
                    if ( $category && ! is_wp_error( $category ) ) {
                        // Get child categories
                        $child_terms = get_term_children( $category->term_id, 'product_cat' );
                
                        if ( ! empty( $child_terms ) ) {
                            foreach ( $child_terms as $child_term_id ) {
                                $child_term = get_term( $child_term_id, 'product_cat' );
                                if ( ! is_wp_error( $child_term ) ) {
                                    $terms[] = $child_term->slug; // Add each child category slug
                                }
                            }
                        }
                    }
                   
                
                    // Build the tax query
                    $args['tax_query'][] = array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $terms,
                        'operator' => 'IN',
                    );
                }
                
                // Extract any other attribute from query parameters
                if ( isset( $parsed_url['query'] ) ) {
                    parse_str( $parsed_url['query'], $query_params );
                    
                    foreach ( $query_params as $taxonomy_slug => $term_slug ) {
                        if ( $taxonomy_slug === 'rating_filter' ) {
                            $args['meta_query'][] = array(
                                'key'     => '_wc_average_rating',
                                'value'   => intval( $term_slug ),
                                'compare' => '=',
                                'type'    => 'NUMERIC',
                            );
                        } elseif ( strpos( $taxonomy_slug, 'filter_' ) === 0 ) {
                            $attribute_slug = str_replace( 'filter_', '', $taxonomy_slug );
                            $args['tax_query'][] = array(
                                'relation' => 'OR',
                                array(
                                    'taxonomy' => 'pa_' . $attribute_slug,
                                    'field'    => 'slug',
                                    'terms'    => $term_slug, // Specific term, e.g., 'calvin-klein'
                                ),
                                array(
                                    'taxonomy' => 'pa_' . $attribute_slug,
                                    'field'    => 'slug',
                                    'terms'    => array(), // Products with "Any" attribute (no specific term)
                                    'operator' => 'NOT IN', // Use 'NOT IN' to include products without a specific term set
                                ),
                            );
                        }
                    }
                }
            }
        }
    }



    // Query products
    $query = new WP_Query( $args );
    $total_filtered_products = $query->found_posts; 
    if ( $query->have_posts() ) {
        ob_start();
        woocommerce_product_loop_start();
        while ( $query->have_posts() ) {
            $query->the_post();
            wc_get_template_part( 'content', 'product' );
        }
        woocommerce_product_loop_end();
        $products_html = ob_get_clean();
        wp_send_json_success([
            'products_html' => $products_html,
            'total_products' => $total_filtered_products,
            'current_page'   => $paged,
        ]);
    } else {
        wp_send_json_error([
            'products_html' => "No products found matching your criteria.",
            'total_products' => $total_filtered_products,
            'current_page'   => $paged,
        ]);
    }

    wp_reset_postdata();
    die();
}
add_action( 'wp_ajax_filter_products', 'benariz_shop_ajax_filter_products' );
add_action( 'wp_ajax_nopriv_filter_products', 'benariz_shop_ajax_filter_products' );


// Shop product per page dropdown
function benariz_custom_woocommerce_products_per_page_dropdown() {
    // Get the selected number of products per page, default is 12
    $per_page = isset( $_GET['products_per_page'] ) ? intval( $_GET['products_per_page'] ) : 12;
    ?>
    <div class="products-per-page-dropdown">
        <label for="products-per-page" class="show__label">Show: </label>
        <select id="products-per-page" name="products-per-page" class="custom-select" placeholder="12"> 
            <option value="12" <?php selected( $per_page, 12 ); ?>>12</option>
            <option value="24" <?php selected( $per_page, 24 ); ?>>24</option>
            <option value="36" <?php selected( $per_page, 36 ); ?>>36</option>
            <option value="48" <?php selected( $per_page, 48 ); ?>>48</option>
        </select>
    </div>
    <?php
}
add_action( 'woocommerce_before_shop_loop', 'benariz_custom_woocommerce_products_per_page_dropdown', 20 );

// Product per page
function benariz_custom_loop_shop_per_page( $products ) {
    // Check if the user selected a value from the dropdown
    if ( isset( $_GET['products_per_page'] ) ) {
        $products = intval( $_GET['products_per_page'] );
    } else {
        $products = 12; 
    }
    return $products;
}
add_action( 'woocommerce_before_shop_loop', 'benariz_custom_woocommerce_products_per_page_dropdown', 20 );

// Set default sorting to "Sort by popularity"
function benariz_default_catalog_orderby_popularity( $sort_by ) {
    return 'popularity'; 
}
add_filter( 'woocommerce_default_catalog_orderby', 'benariz_default_catalog_orderby_popularity' );

// Apply "Sort by popularity" when no order is selected
function benariz_sort_by_popularity( $args ) {
    if ( ! isset( $_GET['orderby'] ) ) { 
        $args['orderby'] = 'meta_value_num'; 
        $args['meta_key'] = 'total_sales';   
        $args['order'] = 'DESC';          
    }
    return $args;
}
add_filter( 'woocommerce_get_catalog_ordering_args', 'benariz_sort_by_popularity' );

// Modify the query to handle 'Oldest' sorting
function benariz_sort_by_oldest( $args ) {
    if ( isset( $_GET['orderby'] ) && 'date-asc' === $_GET['orderby'] ) {
        $args['orderby'] = 'date';
        $args['order'] = 'ASC';
    }
    return $args;
}
add_filter( 'woocommerce_get_catalog_ordering_args', 'benariz_sort_by_oldest' );

// Remove sort by from dropdown in shop page
function custom_woocommerce_catalog_orderby( $catalog_orderby_options ) {
    // Keep only the order options without modifying them
    return array(
        'menu_order' => __( 'Default sorting', 'benariz' ),
        'popularity' => __( 'Popularity', 'benariz' ),
        'rating'     => __( 'Average rating', 'benariz' ),
        'date'       => __( 'Latest', 'benariz' ),
        'date-asc'   => __( 'Oldest', 'benariz' ),
        'price'      => __( 'Price: low to high', 'benariz' ),
        'price-desc' => __( 'Price: high to low', 'benariz' ),
    );
}
add_filter( 'woocommerce_catalog_orderby', 'custom_woocommerce_catalog_orderby' );


// Step 3: Preserve both 'orderby' and 'paged' parameters in pagination
function custom_preserve_orderby_pagination( $args ) {
    if ( isset( $_GET['orderby'] ) ) {
        $args['add_args']['orderby'] = sanitize_text_field( $_GET['orderby'] );
    }
    return $args;
}
add_filter( 'woocommerce_pagination_args', 'custom_preserve_orderby_pagination' );

// Step 4: Ensure 'orderby' is retained in pagination links
function custom_paginate_links_fix( $link ) {
    if ( isset( $_GET['orderby'] ) ) {
        $link = add_query_arg( 'orderby', sanitize_text_field( $_GET['orderby'] ), $link );
    }
    return $link;
}
add_filter( 'paginate_links', 'custom_paginate_links_fix' );





// Single product page & Modal popup buy now and redirect to cart page
function benariz_custom_add_to_cart_and_redirect() {
   
    if(!empty($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
    }
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1; 
    $quantities = isset($_POST['quantities']) ? $_POST['quantities'] : []; // for group product 
    $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
    $variation = isset($_POST['variation']) ? $_POST['variation'] : array();

    if (!$product_id) {
        wp_send_json_error(array('message' => 'Invalid product ID.'));
    }
    if (!empty($quantities)) {
        $allAdded = true;

        foreach ($quantities as $child_id => $child_quantity) {
            if ($child_quantity > 0) {
                $result = WC()->cart->add_to_cart($child_id, intval($child_quantity));
                if (!$result) {
                    $allAdded = false;
                }
            }
        }

        if ($allAdded) {
            wp_send_json_success();
        } else {
            wp_send_json_error(array('message' => 'Failed to add some items to the cart.'));
        }
    } else {
        // If variation is set, add it to the cart with the correct quantity
        // If it's a variable product, add it to the cart with variations
        if ($variation_id) {
            $result = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation); 
        } else {
            // For simple products
            $result = WC()->cart->add_to_cart($product_id, $quantity); 
        }
    }


    if ($result) {
        wp_send_json_success();
    } else {
        wp_send_json_error(array('message' => 'Failed to add to cart.'));
    }

    wp_die();
}
add_action( 'wp_ajax_add_to_cart_and_redirect', 'benariz_custom_add_to_cart_and_redirect' );
add_action( 'wp_ajax_nopriv_add_to_cart_and_redirect', 'benariz_custom_add_to_cart_and_redirect' );


// Function for single product page review ajax fumctionality
function benariz_sort_reviews_callback() {
    if (!isset($_POST['product_id']) || !isset($_POST['sort_option']) || !isset($_POST['page'])) {
        wp_send_json_error('Invalid request');
        wp_die();
    }

    $product_id = intval($_POST['product_id']);
    $sort_option = sanitize_text_field($_POST['sort_option']);
    $current_page = intval($_POST['page']);
    $reviews_per_page = 2;

    // Set up arguments for fetching comments
    $args = array(
        'post_id'   => $product_id,
        'parent'    => 0,
        'status'    => 'approve',
        'post_type' => 'product',
        'number'    => $reviews_per_page,
        'offset'    => ($current_page - 1) * $reviews_per_page
    );

    // Set sorting based on the selected option
    switch ($sort_option) {
        case 'top_rated':
            $args['meta_key'] = 'rating';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'DESC';
            break;
        case 'low_rated':
            $args['meta_key'] = 'rating';
            $args['orderby'] = 'meta_value_num';
            $args['order'] = 'ASC';
            break;
        case 'oldest':
            $args['orderby'] = 'comment_date';
            $args['order'] = 'ASC';
            break;
        case 'latest':
        default:
            $args['orderby'] = 'comment_date';
            $args['order'] = 'DESC';
            break;
    }

    $comments = get_comments($args);
    if ($comments) {
        foreach ($comments as $comment) {
            $avatar = get_avatar($comment->comment_author_email, 60);
            $author_rating = get_comment_meta($comment->comment_ID, 'rating', true);
            $empty_stars = 5 - (int)$author_rating;
            $user_id = $comment->user_id;
            $profile_link = $user_id ? get_author_posts_url($user_id) : $comment->comment_author_url;
            ?>
            <div class="row justify-content-end">
                <div class="col-xl-11">
                    <div class="top__review">
                        <div class="row">
                            <div class="col-xl-1">
                                <a href="<?php echo esc_url($profile_link); ?>">
                                    <?php echo wp_kses($avatar, array(
                                        'img' => array(
                                            'src' => array(),
                                            'alt' => array(),
                                            'class' => array(),
                                            'width' => array(),
                                            'height' => array(),
                                            'srcset' => array(),
                                            'decoding' => array(),
                                        ),
                                    )); ?>
                                </a>
                            </div>
                            <div class="col-xl-11">
                                <div class="reviewer__content">
                                    <div class="reviewer__content-top d-flex justify-content-between">
                                        <h4><?php echo esc_html($comment->comment_author); ?></h4>
                                        <a href="#">
                                            <i class="ri-calendar-schedule-line"></i><span><?php echo esc_attr(get_comment_date('', $comment->comment_ID)); ?></span>
                                        </a>
                                    </div>
                                    <div class="star__rating">
                                        <?php
                                        for ($i = 0; $i < $author_rating; $i++) {
                                            echo '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                                                </svg>';
                                        }
                                        for ($i = 0; $i < $empty_stars; $i++) {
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
                                        ?>
                                    </div>
                                    <p><?php echo esc_html($comment->comment_content); ?></p>
                                    <div class="review" id="review-<?php echo esc_html($comment->comment_ID); ?>">
                                        <div class="gallery-sz">
                                            <?php 
                                            $images = get_comment_meta($comment->comment_ID, 'review_image', false);
                                            if ($images) {
                                                foreach ($images as $image) {
                                                    ?>
                                                    <a data-fancybox="gallery-<?php echo esc_html($comment->comment_ID); ?>" href="<?php echo esc_url($image); ?>">
                                                        <img class="review_image" src="<?php echo esc_url($image); ?>" alt="review-img">
                                                    </a>
                                                    <?php 
                                                }
                                            } 
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            $replies = get_comments(array(
                'post_id' => $product_id,
                'status'  => 'approve',
                'parent'  => $comment->comment_ID,
                'orderby' => 'comment_date',
                'order'   => 'ASC',
            ));

            if ($replies) {
                ?>
                <div class="row justify-content-end">
                    <?php 
                    foreach ($replies as $reply) {
                        $reply_avatar = get_avatar($reply->comment_author_email, 55);
                        ?>
                        <div class="col-xl-10">
                            <div class="top__review-reply p-relative">
                                <div class="row">
                                    <div class="col-xl-1">
                                        <a href="#">
                                            <?php echo wp_kses($reply_avatar, array(
                                                'img' => array(
                                                    'src' => array(),
                                                    'alt' => array(),
                                                    'class' => array(),
                                                    'width' => array(),
                                                    'height' => array(),
                                                    'srcset' => array(),
                                                    'decoding' => array(),
                                                ),
                                            )); 
                                            ?>
                                        </a>
                                    </div>
                                    <div class="col-xl-11">
                                        <div class="reviewer__content">
                                            <div class="reviewer__content-top d-flex justify-content-between">
                                                <h4><?php echo esc_html($reply->comment_author); ?></h4>
                                                <a href="#">
                                                    <i class="fal fa-calendar-alt"></i><span><?php echo esc_attr(get_comment_date('', $comment->comment_ID)); ?></span>
                                                </a>
                                            </div>
                                            <p><?php echo esc_html($reply->comment_content); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="p__triangle p-absolute"></div>
                            </div>
                        </div>
                        <?php
                    } 
                    ?>
                </div>
                <?php
            }
        }
    } else {
        ?>
        <div class="row justify-content-end">
            <div class="col-xl-11 no-review-text">
                <?php echo '<p>' . __('No reviews left.', 'benariz') . '</p>'; ?>
            </div>
        </div>
        <?php
    }

    // Output the buffer and clear it
    $output = ob_get_clean();

    // Calculate total comments for pagination
    $total_comments = count(get_comments(array(
        'post_id'   => $product_id,
        'status'    => 'approve',
        'post_type' => 'product'
    )));

    wp_send_json_success(array('data' => $output, 'total' => $total_comments));
    wp_die(); 
}

add_action('wp_ajax_sort_reviews', 'benariz_sort_reviews_callback');
add_action('wp_ajax_nopriv_sort_reviews', 'benariz_sort_reviews_callback');

// Single product page ajax review submission handler
function benariz_handle_comment_submission() {
    if (!isset($_POST['custom_review_nonce']) || !wp_verify_nonce($_POST['custom_review_nonce'], 'custom_review_form')) {
        wp_send_json_error(array('message' => 'Nonce verification failed.'));
        exit;
    }

    $comment_author = sanitize_text_field($_POST['comment_author']);
    $author_email = sanitize_email($_POST['author_email']);
    $comment_content = sanitize_textarea_field($_POST['comment_content']);
    $rating = intval($_POST['rating']);
    $post_id = intval($_POST['comment_post_ID']);

    // Create the comment array
    $commentdata = array(
        'comment_post_ID' => $post_id,
        'comment_author' => $comment_author,
        'author_email'   => $author_email,
        'comment_content' => $comment_content,
        'comment_type' => 'review',
        'comment_approved' => 0, 
    );

    // Insert the comment
    $comment_id = wp_insert_comment($commentdata);

    // Add the rating as comment meta
    if ($comment_id && $rating) {
        add_comment_meta($comment_id, 'rating', $rating);
    }

    // Handle file uploads
    if (isset($_FILES['review_images']) && count($_FILES['review_images']['name']) > 0) {
        $uploaded_files = $_FILES['review_images'];
        $upload_overrides = array('test_form' => false);

        foreach ($uploaded_files['name'] as $key => $value) {
            if ($uploaded_files['name'][$key]) {
                $file = array(
                    'name'     => $uploaded_files['name'][$key],
                    'type'     => $uploaded_files['type'][$key],
                    'tmp_name' => $uploaded_files['tmp_name'][$key],
                    'error'    => $uploaded_files['error'][$key],
                    'size'     => $uploaded_files['size'][$key]
                );

                $_FILES = array("upload_attachment" => $file);
                $movefile = wp_handle_upload($_FILES['upload_attachment'], $upload_overrides);

                if ($movefile && !isset($movefile['error'])) {
                    $image_url = $movefile['url'];
                    add_comment_meta($comment_id, 'review_image', $image_url);
                } else {
                    error_log('File upload error: ' . $movefile['error']);
                }
            }
        }
    }

    // Respond to the AJAX request
    if ($comment_id) {
        wp_send_json_success();
    } else {
        wp_send_json_error(array('message' => 'Comment submission failed.'));
    }
}
add_action('wp_ajax_handle_custom_comment_submission', 'benariz_handle_comment_submission');
add_action('wp_ajax_nopriv_handle_custom_comment_submission', 'benariz_handle_comment_submission');


 //Session start 
if (!session_id()) {
    session_start();
}

// Redirect on login failure
function benariz_handle_login_failed($username) {
    $login_url = home_url( '/my-account/' ); 
    wp_redirect( add_query_arg( 'login', 'failed', $login_url ) );
    exit;
}
add_action('wp_login_failed', 'benariz_handle_login_failed');

function benariz_login_redirect($redirect_to, $user) {
    // Check if the user is a customer
    if ( isset( $user->roles ) && is_array( $user->roles ) && in_array( 'customer', $user->roles ) ) {
        return home_url('/dashboard');  
    } elseif ( isset( $user->roles ) && is_array( $user->roles ) && in_array( 'administrator', $user->roles )) {
        return admin_url();
    }
    return $redirect_to;  
}
add_filter( 'woocommerce_login_redirect', 'benariz_login_redirect', 10, 2 );  

// User registration handler on login page
function benariz_handle_user_registration() {
    if (isset($_POST['register'])) {
        $username = sanitize_user($_POST['user_login']);
        $email = sanitize_email($_POST['user_email']);
        $password = $_POST['user_password'];

        $user_data = array(
            'user_login' => $username,
            'user_email' => $email,
            'user_pass'  => $password,
            'role'       => 'customer' 
        );

        $user_id = wp_insert_user($user_data);

        if (!is_wp_error($user_id)) {
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
            wp_redirect(home_url('/my-account')); 
            exit;
        } else {
            echo 'Error: ' . $user_id->get_error_message();
        }
    }
}
add_action('init', 'benariz_handle_user_registration');


// Password reset request email link handler
//The portion code move to core plugin ; class-elementor.php file


// Password Reset Form with Expiration and Token Validation
//The portion code move to core plugin ; class-shortcodes.php file


// Verification form
//The portion code move to core plugin ; class-shortcodes.php file


 // Handle setting new password and sending verification code
// The portion code move to core plugin ; class-elementor.php file


// Handle verification code submission & error message
function benariz_handle_verification_code_submission() {
    if (isset($_POST['submit_verification'])) {
        $verification_code = sanitize_text_field($_POST['digit1'] . $_POST['digit2'] . $_POST['digit3'] . $_POST['digit4']);
        $user_email = sanitize_email($_POST['verification_email']);
        $new_password = sanitize_text_field($_POST['new_password']);
        $user = get_user_by('email', $user_email);

        global $benariz_option;
        $verification_invalid_error = $benariz_option['benariz_acc_verification_code_invalid_error'] ?? esc_html_e( 'Verification code is invalid! Try again.', 'benariz' );
        
        if ($user) {
            $stored_code = get_user_meta($user->ID, 'password_reset_code', true);
            
            if ($verification_code === $stored_code) {
                $user_data = array(
                    'ID'        => $user->ID,
                    'user_pass' => $new_password 
                );
                
                $updated_user_password = wp_update_user($user_data);
                update_user_meta($user->ID, 'password_reset_token_used', true);
                
                if (is_wp_error($updated_user_password)) {
                    $_SESSION['verification_message'] = 'Error updating user password: ' . $updated_user_password->get_error_message();
                } else {
                    $_SESSION['verification_success_message'] = wp_kses(
                        'Password reset successfully! <a href="' . esc_url(home_url('/my-account')) . '">Click here to login</a>',
                        array(
                            'a' => array(
                                'href' => array()
                            )
                        )
                    );                  
                    delete_user_meta($user->ID, 'password_reset_code');
                }
            } else {
                $_SESSION['verification_message'] = esc_html($verification_invalid_error);
            }
        } else {
            $_SESSION['verification_message'] = 'No user found with this email.';
        }
    }
}
add_action('init', 'benariz_handle_verification_code_submission');

//Woocommerce default price filter range change
function benariz_custom_price_filter_step( $step ) {
    return 5; 
}
add_filter( 'woocommerce_price_filter_widget_step', 'benariz_custom_price_filter_step' );

// On hover price slider currency symbol
function benariz_custom_woocommerce_price_slider_params() {
    // Get the WooCommerce currency symbol
    $currency_symbol = get_woocommerce_currency_symbol();

    // Add the currency symbol to the slider parameters
    wp_localize_script( 'wc-price-slider', 'woocommerce_price_slider_params', array(
        'currency_symbol' => $currency_symbol,
    ));
}
add_action( 'wp_enqueue_scripts', 'benariz_custom_woocommerce_price_slider_params', 20 );


// Display color attributes value in front-end

function add_color_to_layered_nav_term_html($term_html, $term, $link, $count) {
    // Get the taxonomy of the current term
    $taxonomy = $term->taxonomy;

    // Check if the current taxonomy is the color attribute (replace 'pa_color' with your actual color attribute slug)
    if ($taxonomy === 'pa_color') {
        $color_data = get_term_meta($term->term_id, 'benariz_product_color_config', true);

        if ($color_data) {
            $color_data = unserialize($color_data);
            $color_value = isset($color_data['benariz_color_color']) ? esc_attr($color_data['benariz_color_color']) : '#ffffff';

            // Modify the HTML to include the color and add a data-color attribute for JS check
            $term_html = '<a href="' . esc_url($link) . '" style="background-color: ' . $color_value . '; padding: 2px 8px; border-radius: 3px;" data-color="' . $color_value . '">' . esc_html($term->name) . '</a> <span class="count">(' . esc_html($count) . ')</span>';
        }
    }

    return $term_html;
}

add_filter('woocommerce_layered_nav_term_html', 'add_color_to_layered_nav_term_html', 10, 4);

// Add progress bar to WooCommerce cart, checkout, and thank you pages
function benariz_woocommerce_progress_bar() {

    if (is_cart()) {
        $step = 0;
    } elseif (is_checkout() && !is_order_received_page()) {
        $step = 1;
    } elseif (is_order_received_page()) {
        $step = 2;
    } else {
        return;
    }

    ?>
    <div class="progress__bar-top">
        <div class="container">
            <div class="progress-bar">
                <ul class="progress">
                    <li></li>
                    <li class="<?php echo esc_attr($step >= 0) ? 'active' : ''; ?>">
                        <span class="<?php echo esc_attr($step >= 0) ? 'active' : ''; ?>">Shopping Cart </span>
                    </li>
                    <li class="<?php echo esc_attr($step >= 1) ? 'active' : ''; ?>">
                        <span class="<?php echo esc_attr($step >= 1) ? 'active' : ''; ?>">Checkout</span>
                    </li>
                    <li class="<?php echo esc_attr($step >= 2) ? 'active' : ''; ?>">
                        <span class="order-complete <?php echo esc_attr($step >= 2) ? 'active' : ''; ?>">Order Complete </span>
                    </li>
                    <li class="<?php echo esc_attr($step >= 2) ? 'active' : ''; ?>">
                    </li>
                </ul>
                <div class="bar">
                    <div class="fill"></div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
add_action('woocommerce_before_cart', 'benariz_woocommerce_progress_bar',1);
add_action('woocommerce_before_checkout_form', 'benariz_woocommerce_progress_bar', 5);
add_action('woocommerce_before_thankyou', 'benariz_woocommerce_progress_bar');

// Breadcrumb option settings
function benariz_display_breadcrumb() {
    global $post;
    if (is_page() && !is_front_page()) {
        $breadcrumb_page_title = get_post_meta($post->ID, 'ts_benariz_show_page_title', true);
        ?>
        <div class="breadcrumb-container">
            <div class="container-fluid">
                <?php if($breadcrumb_page_title){ ?>
                    <div class="page-header">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                    </div>
                <?php } ?>
                <span class="breadcrumb-text">
                    <?php
                            /**
                             * woocommerce_before_main_content hook.
                             *
                             * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                             * @hooked woocommerce_breadcrumb - 20
                             */
                            do_action( 'woocommerce_before_main_content' );
                    ?>
                </span>
            </div>
        </div>
        <?php
    }
    elseif (is_post_type_archive('product') || is_tax('product_cat')) {
        ?>
            <div class="breadcrumb-container">
                <div class="container-fluid">
                    <div class="page-header">
                        <h1 class="page-title"><?php woocommerce_page_title(); ?> </h1>
                    </div>
                    <span class="breadcrumb-text">
                        <?php
                                /**
                                 * woocommerce_before_main_content hook.
                                 *
                                 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                                 * @hooked woocommerce_breadcrumb - 20
                                 */
                                do_action( 'woocommerce_before_main_content' );
                        ?>
                    </span>
                </div>
            </div>
        <?php
    }
    elseif (is_singular('product') || is_single() || is_archive()) {
        ?>
        <div class="breadcrumb-container">
            <div class="container-fluid">
                <div class="page-header">
                    <h1 class="page-title">
                        <?php 
                        if (is_archive()) {
                            echo get_the_archive_title();
                        } else {
                            the_title(); 
                        }
                        ?> 
                    </h1>
                </div>
                <span class="breadcrumb-text">
                    <?php
                    // This hook ensures the WooCommerce breadcrumb is displayed on the single product page
                    do_action('woocommerce_before_main_content');
                    ?>
                </span>
            </div>
        </div>
        <?php
    }
    elseif (is_search()) {
        ?>
        <div class="breadcrumb-container">
            <div class="container-fluid">   
                <div class="page-header">
                    <h1 class="page-title">
                        <?php
                        /* translators: %s: search query. */
                        printf( esc_html__( 'Search Results for: %s', 'benariz' ), '<span>"' . get_search_query() . '"</span>' );
                        ?>
                    </h1>
                </div>
                <span class="breadcrumb-text">
                    <?php
                    // This hook ensures the WooCommerce breadcrumb is displayed on the search results page
                    do_action('woocommerce_before_main_content');
                    ?>
                </span>
            </div>
        </div>
        <?php
    }
}

// Customize WooCommerce breadcrumbs
function benariz_woocommerce_breadcrumbs( $args ) {
    $args['delimiter'] = '<label> <i class="ri-arrow-right-line"></i> </label>';
    $args['wrap_before'] = '<nav class="custom-breadcrumb">'; 
    $args['wrap_after'] = '</nav>';
    $args['before'] = '<span class="breadcrumb-item">'; 
    $args['after'] = '</span>';
    
    return $args;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'benariz_woocommerce_breadcrumbs' );


// Search results modification based on post type
function filter_search_results_based_on_post_type( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $post_type = isset( $_GET['post_type'] ) ? $_GET['post_type'] : '';

        if ( $post_type === 'product' ) {
            $query->set( 'post_type', 'product' );
        } else {
            $query->set( 'post_type', 'post' );
        }
        // if ( ! is_admin() && $query->is_main_query() && ( is_archive() || is_search() ) ) {
        //     $query->set( 'posts_per_page', 6 );
        // }
    }
}
add_action( 'pre_get_posts', 'filter_search_results_based_on_post_type' );

// Function to count average reading time
function benariz_reading_time() {
    // Get the post content and strip it from HTML tags and shortcodes
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags(strip_shortcodes($content)));

    // Average reading speed is 200 words per minute
    $reading_time = ceil($word_count / 200);

    return $reading_time;
}


function custom_quantity_input_buttons($product_quantity, $cart_item_key, $cart_item) {
    $product_quantity = '<div class="quantity-input-container">';
    $product_quantity .= '<button class="qty-btn-decrease" type="button">-</button>';
    $product_quantity .= woocommerce_quantity_input( array(
        'input_name'   => "cart[{$cart_item_key}][qty]",
        'input_value'  => $cart_item['quantity'],
        'max_value'    => $cart_item['data']->get_max_purchase_quantity(),
        'min_value'    => '1',
        'product_name' => $cart_item['data']->get_name(),
    ), $cart_item['data'], false );  // false is needed to prevent echoing the quantity input
    $product_quantity .= '<button class="qty-btn-increase" type="button">+</button>';
    $product_quantity .= '</div>';
    return $product_quantity;
}
add_filter('woocommerce_cart_item_quantity', 'custom_quantity_input_buttons', 10, 4);

// My account, add new menu items
function benariz_add_custom_account_menu_item( $items ) {
    // Store the logout item and unset it
    $logout = $items['customer-logout'];
    unset( $items['customer-logout'] );
    // Insert new item in the array
    $items['my-notification'] = __( 'Notifications', 'benariz' ); // 'custom-section' is the slug for the menu item
    $items['my-promo-code'] = __( 'Promo Code', 'benariz' );

    $items['customer-logout'] = $logout;

    return $items;
}
add_filter( 'woocommerce_account_menu_items', 'benariz_add_custom_account_menu_item' );

function benariz_custom_menu_item_endpoint() {
    add_rewrite_endpoint( 'my-notification', EP_ROOT | EP_PAGES );
    add_rewrite_endpoint( 'my-promo-code', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'benariz_custom_menu_item_endpoint' );

function benariz_notification_section_content() {
    $current_user_id = get_current_user_id(); // Get current logged-in user ID
    $customer_orders = wc_get_orders(array(
        'customer' => $current_user_id, // Filter by customer ID
        'limit'    => -1, // Get all orders for the user
    ));

    $order_status_icons = array(
        'pending'    => get_template_directory_uri() . '/assets/img/account/notifications/pending.png',
        'processing' => get_template_directory_uri() . '/assets/img/account/notifications/processing.png',
        'on-hold'    => get_template_directory_uri() . '/assets/img/account/notifications/on-hold.png',
        'completed'  => get_template_directory_uri() . '/assets/img/account/notifications/completed.png',
        'cancelled'  => get_template_directory_uri() . '/assets/img/account/notifications/cancelled.png',
        'refunded'   => get_template_directory_uri() . '/assets/img/account/notifications/refunded.png',
        'failed'     => get_template_directory_uri() . '/assets/img/account/notifications/cancelled.png',
    );    
    ?>
    <div class="account__wrapper">
        <div class="title__sorts title__sorts-notifications d-flex justify-content-between">
            <div class="wrapper__title">
                <h4>My Notifications</h4>
            </div>
            <div class="filter-dropdown">
                <label for="notification-filter" class="visually-hidden">Filter Notifications</label>
                <select id="notification-filter" class="form-select">
                    <option value="latest">Latest</option>
                    <option value="oldest">Oldest</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <div class="notification__area">
            <?php $unread_count = benariz_get_unread_notification_count(); ?>
            <div class="notification__label d-flex justify-content-between align-items-center">
                <div>
                    <ul class="d-flex">
                        <li class="mr-10 active_all"><a href="#" class="active" id="all_tab">All</a></li>
                        <li><a href="#" id="unread_tab" class="unread_count">Unread (<?php echo esc_attr($unread_count); ?>)</a></li>
                    </ul>
                </div>
                <div class="read__mark">
                    <a href="#" id="mark_all_as_read"><i class="ri-check-double-line"></i> Mark All As Read</a>
                </div>
            </div>

            <div id="notifications_wrapper" class="notifications-scroll">
                <?php
                foreach ($customer_orders as $order) :
                    $status = $order->get_status();
                    $order_date = wc_format_datetime($order->get_date_created());
                    $order_id = $order->get_id();
                    $order_status_text = wc_get_order_status_name($status);
                    $status_icon = isset($order_status_icons[$status]) ? $order_status_icons[$status] : get_template_directory_uri() .'/assets/img/account/notifications/default.png';

                    $current_user_id = get_current_user_id();
                    $notifications = get_user_notification($current_user_id);

                    $is_read = 0; // Default to unread

                    foreach ($notifications as $notification) {
                        if ($notification->order_id == $order_id) {
                            $is_read = $notification->is_read; // Fetch the read status
                            ?>
                            <div class="single__notifications <?php echo esc_attr($is_read ? '' : 'graay_bg'); ?>" data-order-id="<?php echo esc_attr($order_id); ?>" data-is-read="<?php echo esc_attr($is_read); ?>">
                                <div class="row align-items-center">
                                    <div class="col-xxl-10 col-xl-10 col-lg-10 col-md-10 col-sm-10 col-12">
                                        <div class="notifications__flex d-flex align-items-start">
                                            <div class="notifications__icon">
                                                <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="notification-link" data-order-id="<?php echo esc_attr($order_id); ?>">
                                                    <img src="<?php echo esc_url($status_icon); ?>" alt="notification-icon">
                                                </a>
                                            </div>
                                            <div class="notifications__text d-flex">
                                                <h6><?php echo esc_html($order_status_text); ?></h6>
                                                <p class="notifications__date"><?php echo esc_html($order_date); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-2 col-sm-2 col-12 p-0">
                                        <div class="notifications__control-icon text-end">
                                            <ul class="d-flex justify-content-end">
                                                <li><a href="#"><i class="ri-check-line"></i></a></li>
                                                <li><a href="#" class="notification__delete" data-order-id="<?php echo esc_attr($order_id); ?>"><i class="ri-delete-bin-line"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="notifications__text-bottom">
                                            <p><?php echo "Your order #$order_id is currently $order_status_text."; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            break; // Exit loop once the notification is found
                        }
                    }
                endforeach;
                ?>
            </div>
        </div>
    </div>




    <?php
}
add_action( 'woocommerce_account_my-notification_endpoint', 'benariz_notification_section_content' );

// Create user notifications table
function benariz_create_notifications_table() {
    
    global $wpdb;

    // Set the name of the table
    $table_name = $wpdb->prefix . 'account_notifications';

    // SQL to create the notifications table
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        order_id INT NOT NULL,
        order_status VARCHAR(255) NOT NULL,
        is_read TINYINT(1) DEFAULT 0, -- 0 for unread, 1 for read
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    // Include the file that contains the dbDelta function
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    // Create the table
    dbDelta($sql);
}
// Hook the function to the 'after_switch_theme' action to create the table when the theme is activated
add_action('after_switch_theme', 'benariz_create_notifications_table');


// Insert order details in notification table
function benariz_insert_order_notification($order_id) {

    if (!is_user_logged_in()) return; // Ensure user is logged in

    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';

    $user_id = get_current_user_id();

    // Prepare the notification data
    $data = [
        'user_id' => $user_id,
        'order_id' => $order_id,
        'order_status' => 'processing',
        'is_read' => 0, // Unread by default
        'created_at' => current_time('mysql') // Current timestamp
    ];

    // Insert the notification into the database
    $wpdb->insert($table_name, $data);
}
add_action('woocommerce_thankyou', 'benariz_insert_order_notification', 10, 1);

/**
 * Get notifications for a specific user.
 *
 * @param int $user_id The ID of the user for whom to retrieve notifications.
 * @return array An array of notifications for the user.
 */
function get_user_notification($user_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';

    // Prepare the SQL query to get notifications
    $query = $wpdb->prepare("SELECT * FROM $table_name WHERE user_id = %d ORDER BY created_at DESC", $user_id);

    // Execute the query and return results
    $notifications = $wpdb->get_results($query);

    // If there are no notifications, return an empty array
    if (empty($notifications)) {
        return [];
    }

    return $notifications;
}

// Account notification read unread handler on click
function benariz_mark_notification_read() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Get the current user ID and order ID from the AJAX request
    $user_id = get_current_user_id();
    $order_id = intval($_POST['order_id']);

    // print_r($user_id); die();

    // Update the notification status to "read" (assuming you're using a table to store notifications)
    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';
    $updated = $wpdb->update(
        $table_name,
        ['is_read' => 1], // Set as read
        ['user_id' => $user_id, 'order_id' => $order_id]
    );

    if ($updated !== false) {
        // Recalculate the unread count
        $unread_count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND is_read = 0",
            $user_id
        ));

        // Send the updated unread count in the response
        wp_send_json_success([
            'unread_count' => $unread_count
        ]);
    } else {
        wp_send_json_error('Failed to mark as read');
    }
}
add_action('wp_ajax_mark_notification_read', 'benariz_mark_notification_read');

// Function when mark all as read clicked
function benariz_mark_all_notifications_read() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Get the current logged-in user ID
    $user_id = get_current_user_id();

    // Update all unread notifications (is_read = 0) to read (is_read = 1) for this user
    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';
    
    $updated = $wpdb->update(
        $table_name,
        ['is_read' => 1], // Set all as read
        ['user_id' => $user_id, 'is_read' => 0] // Only update unread notifications
    );

    if ($updated !== false) {
        wp_send_json_success(); // Send success response
    } else {
        wp_send_json_error('Failed to mark all as read'); // Send error response
    }
}
add_action('wp_ajax_mark_all_notifications_read', 'benariz_mark_all_notifications_read');

// Function to delete notification from my account
function benariz_delete_notification() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Get the current logged-in user ID and the order ID from the AJAX request
    $user_id = get_current_user_id();
    $order_id = intval($_POST['order_id']);

    // Delete the notification for the user from the custom table
    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';

    // Perform the delete query
    $deleted = $wpdb->delete(
        $table_name,
        ['user_id' => $user_id, 'order_id' => $order_id]
    );

    if ($deleted !== false) {
        wp_send_json_success(); // Send success response if delete was successful
    } else {
        wp_send_json_error('Failed to delete notification');
    }
}
// Hook the AJAX action for logged-in users
add_action('wp_ajax_delete_notification', 'benariz_delete_notification');

// Function to handle dropdown notifications filter in my account
function benariz_filter_notifications() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Get the current user ID
    $user_id = get_current_user_id();
    global $wpdb;
    $table_name = $wpdb->prefix . 'account_notifications';

    // Retrieve the filter value from the AJAX request
    $filter = isset($_POST['filter']) ? sanitize_text_field($_POST['filter']) : 'latest';

    // Build the query to fetch filtered notifications
    $query = "SELECT * FROM $table_name WHERE user_id = %d";
    
    // Add conditions to the query based on the selected filter
    if ($filter == 'oldest') {
        $query .= " ORDER BY created_at ASC";
    } elseif ($filter == 'latest') {
        $query .= " ORDER BY created_at DESC";
    } elseif (in_array($filter, ['processing', 'completed', 'failed', 'cancelled'])) {
        $query .= $wpdb->prepare(" AND order_status = %s", $filter);
    }

    // Execute the query
    $notifications = $wpdb->get_results($wpdb->prepare($query, $user_id));
    $unread_count = count(array_filter($notifications, function($notification) {
        return $notification->is_read == 0; 
    }));

    $order_status_icons = array(
        'pending'    => get_template_directory_uri() . '/assets/img/account/notifications/pending.png',
        'processing' => get_template_directory_uri() . '/assets/img/account/notifications/processing.png',
        'on-hold'    => get_template_directory_uri() . '/assets/img/account/notifications/on-hold.png',
        'completed'  => get_template_directory_uri() . '/assets/img/account/notifications/completed.png',
        'cancelled'  => get_template_directory_uri() . '/assets/img/account/notifications/cancelled.png',
        'refunded'   => get_template_directory_uri() . '/assets/img/account/notifications/refunded.png',
        'failed'     => get_template_directory_uri() . '/assets/img/account/notifications/cancelled.png',
    );  

    // Check if notifications are found
    if (!empty($notifications)) {
        // Generate the HTML for the notifications
        ob_start();
        foreach ($notifications as $notification) {
            $is_read = $notification->is_read; 
            $order_status = $notification->order_status; 
            $status_icon = isset($order_status_icons[$status]) ? $order_status_icons[$status] : get_template_directory_uri() .'/assets/img/account/notifications/default.png';
            
            ?>
            <div class="single__notifications <?php echo esc_attr($notification->is_read ? '' : 'graay_bg'); ?>" data-order-id="<?php echo esc_attr($notification->order_id); ?>" data-is-read="<?php echo esc_attr($notification->is_read); ?>">
                <div class="row align-items-center">
                    <div class="col-xxl-10 col-xl-10 col-lg-10 col-md-10 col-sm-10 col-12">
                        <div class="notifications__flex d-flex align-items-start">
                            <div class="notifications__icon">
                                <a href="#" class="notification-link" data-order-id="<?php echo esc_attr($order_id); ?>">
                                    <img src="<?php echo esc_url($status_icon); ?>" alt="notification-icon">
                                </a>
                            </div>
                            <div class="notifications__text d-flex">
                                <h6><?php echo esc_html(ucfirst(strtolower($order_status))); ?></h6>
                                <p class="notifications__date"><?php echo esc_html($notification->created_at); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-xl-2 col-lg-2 col-md-2 col-sm-2 col-12 p-0">
                        <div class="notifications__control-icon text-end">
                            <ul class="d-flex justify-content-end">
                                <li><a href="#"><i class="ri-check-line"></i></a></li>
                                <li><a href="#" class="notification__delete" data-order-id="<?php echo esc_attr($notification->order_id); ?>"><i class="fa-regular fa-trash-can"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="notifications__text-bottom">
                            <p><?php echo sprintf('Your order #%d is currently %s.', esc_html($notification->order_id), esc_html($order_status)); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        $notifications_html = ob_get_clean();

       

        // Send a successful response back to the AJAX call
        wp_send_json_success([
            'notifications_html' => $notifications_html,
            'unread_count' => $unread_count,
        ]);
    } else {
        // No notifications found for the selected filter
        wp_send_json_error('No notifications found');
    }
}
add_action('wp_ajax_filter_notifications', 'benariz_filter_notifications');

// Function to handle dropdown orders filter in my account
function benariz_filter_orders() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Retrieve the filter value and current page from the AJAX request
    $filter = isset($_POST['filter']) ? sanitize_text_field($_POST['filter']) : 'latest';
    $current_page = isset($_POST['paged']) ? intval($_POST['paged']) : 1;

    // Determine the order status and sorting criteria based on the filter value
    $order_status = '';
    $orderby = 'date';
    $order = 'DESC';

    switch ($filter) {
        case 'latest':
            $orderby = 'date';
            $order = 'DESC';
            break;
        case 'oldest':
            $orderby = 'date';
            $order = 'ASC';
            break;
        case 'processing':
            $order_status = 'wc-processing';
            break;
        case 'completed':
            $order_status = 'wc-completed';
            break;
        case 'failed':
            $order_status = 'wc-failed';
            break;
        case 'cancelled':
            $order_status = 'wc-cancelled';
            break;
    }

    // Query the orders based on the filter value and pagination
    $args = array(
        'customer_id' => get_current_user_id(),
        'orderby'     => $orderby,
        'order'       => $order,
        'paginate'    => true,   // Paginate the results
        'page'        => $current_page,
        'limit'       => -1,     // Display 10 orders per page
       // 'status' => array('wc-failed'),
    );

    // If a specific status is selected, add it to the query
    if (!empty($order_status)) {
        $args['status'] = array($order_status);
    }


    // Get the orders for the current page and filter
    $customer_orders = wc_get_orders($args);
    // echo "<pre>";
    // print_r($customer_orders);
    //  die();

    // Check if orders are found
    if ($customer_orders->total > 0) {
        ob_start();
        ?>
        <div class="orders__heading">
            <div class="p-relative">
                <div class="order__no border_t">
                    <div class="row align-items-center">
                        <div class="col-xxl-3 col-md-3 col-12">
                            <li>Order No.</li>
                        </div>
                        <div class="col-xxl-4 col-md-4 col-12">
                            <li>Date <span></span></li>
                        </div>
                        <div class="col-xxl-2 col-md-2 col-12">
                            <li>Amount</li>
                        </div>
                        <div class="col-xxl-3 col-md-3 col-12">
                            <div class="d-flex justify-content-between">
                                <li>Status</li>
                                <li>Action</li>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        foreach ($customer_orders->orders as $customer_order) {
            $order = wc_get_order($customer_order->get_id());
            $order_id = $order->get_id();
            $order_date = wc_format_datetime($order->get_date_created());
            $order_total = $order->get_total();
            $order_status = wc_get_order_status_name($order->get_status());

            // Determine the class based on order status
            if ($order_status === 'Completed') {
                $li_class = 'completed';
            } elseif ($order_status === 'Processing') {
                $li_class = 'processing';
            } elseif ($order_status === 'Cancelled') {
                $li_class = 'canceled';
            } elseif ($order_status === 'On hold') {
                $li_class = 'onhold';
            } elseif ($order_status === 'Refunded' || $order_status === 'Pending payment') {
                $li_class = 'refunded';
            } elseif ($order_status === 'Failed') {
                $li_class = 'failed';
            }
            ?>
            <!-- Display the order information -->
            <details name="faq">
                <summary class="p-relative">
                    <div class="order__no border_t">
                        <div class="row align-items-center">
                            <div class="col-xxl-3 col-md-3 col-12">
                                <li>#<?php echo esc_attr($order_id); ?></li>
                            </div>
                            <div class="col-xxl-4 col-md-4 col-12">
                                <li><span><?php echo esc_attr($order_date); ?></span></li>
                            </div>
                            <div class="col-xxl-2 col-md-2 col-12">
                                <li><span>$<?php echo esc_attr($order_total); ?></span></li>
                            </div>
                            <div class="col-xxl-3 col-md-3 col-12">
                                <li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
                            </div>
                        </div>
                    </div>
                </summary>
                <div class="content">
                    <div class="ordered__title d-flex justify-content-between align-items-center">
                        <h5>Items Ordered</h5>
                        <div class="d-flex">
                            <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="view__btn d-inline">View Details</a>
                            <a href="#" data-order-id="<?php echo esc_attr($order->get_id()); ?>" class="explore__btn order__buy-all d-inline">Buy All</a>
                        </div>
                    </div>

                    <!-- Loop through the items in the order -->
                    <?php 
                    // echo "<pre>";
                    // print_r($order->get_items());
                    // die();
                    foreach ($order->get_items() as $item_id => $item) :
                        $product = $item->get_product(); 
                        if (!$product) { 
                            continue; // Skip if no valid product is found
                        }
                        $product_name = $product->get_name();
                        $product_image = wp_get_attachment_image_src(get_post_thumbnail_id($product->get_id()), 'thumbnail')[0];
                        $product_price = wc_price($product->get_price());
                        $product_qty = $item->get_quantity();
                        $product_subtotal = wc_price($item->get_total());
                    ?>
                    <div class="ordered__details border_b d-flex justify-content-between align-items-center">
                        <div class="ordered__product d-flex align-items-center">
                            <a class="ordered__product-img" href="<?php echo get_permalink($product->get_id()); ?>">
                                <img src="<?php echo esc_attr($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>">
                            </a>
                            <div class="products__des">
                                <ul>
                                    <li>
                                        <h6><?php echo esc_html($product_name); ?></h6>
                                        <div class="mini_reverse d-flex">
                                            <ul class="first_ul">
                                                <li>Price: <span><?php echo wp_kses_post($product_price); ?></span></li>
                                                <li>Subtotal: <span><?php echo wp_kses_post($product_subtotal); ?></span></li>
                                            </ul>
                                            <ul class="second_ul">
                                                <li>Quantity: <span><?php echo esc_attr($product_qty); ?></span></li>
                                                <li>Estimated Delivery: <span>30 June, 2024</span></li>
                                            </ul>
                                        </div>
                                        <a href="#" class="orders__buy-again" data-quantity="<?php echo esc_html($product_qty); ?>" data-product-id="<?php echo esc_html($product->get_id()); ?>">Buy Again</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </details>
            <?php
        }

        // Output the pagination only if more than 10 results
        $total_pages = ceil($customer_orders->total / 10);
        if ($total_pages > 1) {
            ?>
            <!-- <div class="orders__pagination page__ajax-pagination woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">
                <ul class="page-numbers-ajax custom__pagination">
                    <?php if ($current_page > 1) : ?>
                        <li class="prev-arrow"><a id="prev-arrow" class="prev pagination-arrow" href="#" data-status="<?php echo esc_attr($filter); ?>"  data-page="<?php echo esc_attr($current_page - 1); ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i></a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li class="next-arrow"><a class="page-numbers-ajax" href="#" data-status="<?php echo esc_attr($filter); ?>"  data-page="<?php echo esc_attr($i); ?>"><?php echo esc_attr($i); ?></a></li>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages) : ?>
                        <li><a id="next-arrow" class="next pagination-arrow" href="#" data-status="<?php echo esc_attr($filter); ?>" data-page="<?php echo esc_attr($current_page + 1); ?>"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>
                    <?php endif; ?>
                </ul>
            </div> -->
            <?php

        }

        $orders_html = ob_get_clean();

        // Send a successful response back to the AJAX call
        wp_send_json_success([
            'orders_html' => $orders_html,
            'totalPages' => $total_pages,
            'has_more_pages' => $total_pages > $current_page,
        ]);
    } else {
        // No orders found for the selected filter
        wp_send_json_error('No orders found');
    }
}
add_action('wp_ajax_filter_orders', 'benariz_filter_orders');

function benariz_filter_orders2() {
    // Ensure the user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error('User not logged in');
        return;
    }

    // Retrieve the filter value and current page from the AJAX request
    $filter = isset($_POST['filter']) ? sanitize_text_field($_POST['filter']) : 'latest';
    $current_page = isset($_POST['paged']) ? intval($_POST['paged']) : 1;

    // Determine the order status and sorting criteria based on the filter value
    $order_status = '';
    $orderby = 'date';
    $order = 'DESC';

    switch ($filter) {
        case 'latest':
            $orderby = 'date';
            $order = 'DESC';
            break;
        case 'oldest':
            $orderby = 'date';
            $order = 'ASC';
            break;
        case 'processing':
            $order_status = 'wc-processing';
            break;
        case 'completed':
            $order_status = 'wc-completed';
            break;
        case 'failed':
            $order_status = 'wc-failed';
            break;
        case 'cancelled':
            $order_status = 'wc-cancelled';
            break;
    }

    // Query the orders based on the filter value and pagination
    $args = array(
        'customer_id' => get_current_user_id(),
        'orderby'     => $orderby,
        'order'       => $order,
        'paginate'    => true,   // Paginate the results
        'page'        => $current_page,
        'limit'       => 10,     // Display 10 orders per page
    );

    // If a specific status is selected, add it to the query
    if (!empty($order_status)) {
        $args['status'] = array($order_status);
    }


    // Get the orders for the current page and filter
    $customer_orders = wc_get_orders($args);
    // echo "<pre>";
    // print_r($customer_orders);
    //  die();

    // Check if orders are found
    if ($customer_orders->total > 0) {
        ob_start();
        ?>
        <div class="orders__heading">
            <div class="p-relative">
                <div class="order__no border_t">
                    <div class="row align-items-center">
                        <div class="col-xxl-3 col-md-3 col-12">
                            <li>Order No.</li>
                        </div>
                        <div class="col-xxl-4 col-md-4 col-12">
                            <li>Date <span></span></li>
                        </div>
                        <div class="col-xxl-2 col-md-2 col-12">
                            <li>Amount</li>
                        </div>
                        <div class="col-xxl-3 col-md-3 col-12">
                            <div class="d-flex justify-content-between">
                                <li>Status</li>
                                <li>Action</li>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        foreach ($customer_orders->orders as $customer_order) {
            $order = wc_get_order($customer_order->get_id());
            $order_id = $order->get_id();
            $order_date = wc_format_datetime($order->get_date_created());
            $order_total = $order->get_total();
            $order_status = wc_get_order_status_name($order->get_status());

            // Determine the class based on order status
            if ($order_status === 'Completed') {
                $li_class = 'completed';
            } elseif ($order_status === 'Processing') {
                $li_class = 'processing';
            } elseif ($order_status === 'Cancelled') {
                $li_class = 'canceled';
            } elseif ($order_status === 'On hold') {
                $li_class = 'onhold';
            } elseif ($order_status === 'Refunded' || $order_status === 'Pending payment') {
                $li_class = 'refunded';
            } elseif ($order_status === 'Failed') {
                $li_class = 'failed';
            }
            ?>
            <!-- Display the order information -->
            <details name="faq">
                <summary class="p-relative">
                    <div class="order__no border_t">
                        <div class="row align-items-center">
                            <div class="col-xxl-3 col-md-3 col-12">
                                <li>#<?php echo esc_attr($order_id); ?></li>
                            </div>
                            <div class="col-xxl-4 col-md-4 col-12">
                                <li><span><?php echo esc_attr($order_date); ?></span></li>
                            </div>
                            <div class="col-xxl-2 col-md-2 col-12">
                                <li><span>$<?php echo esc_attr($order_total); ?></span></li>
                            </div>
                            <div class="col-xxl-3 col-md-3 col-12">
                                <li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
                            </div>
                        </div>
                    </div>
                </summary>
                <div class="content">
                    <div class="ordered__title d-flex justify-content-between align-items-center">
                        <h5>Items Ordered</h5>
                        <div class="d-flex">
                            <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="view__btn d-inline">View Details</a>
                            <a href="#" data-order-id="<?php echo esc_attr($order->get_id()); ?>" class="explore__btn order__buy-all d-inline">Buy All</a>
                        </div>
                    </div>

                    <!-- Loop through the items in the order -->
                    <?php foreach ($order->get_items() as $item_id => $item) :
                        $product = $item->get_product();
                        $product_name = $product->get_name();
                        $product_image = wp_get_attachment_image_src(get_post_thumbnail_id($product->get_id()), 'thumbnail')[0];
                        $product_price = wc_price($product->get_price());
                        $product_qty = $item->get_quantity();
                        $product_subtotal = wc_price($item->get_total());
                    ?>
                    <div class="ordered__details border_b d-flex justify-content-between align-items-center">
                        <div class="ordered__product d-flex align-items-center">
                            <a class="ordered__product-img" href="<?php echo get_permalink($product->get_id()); ?>">
                                <img src="<?php echo esc_attr($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>">
                            </a>
                            <div class="products__des">
                                <ul>
                                    <li>
                                        <h6><?php echo esc_html($product_name); ?></h6>
                                        <div class="mini_reverse d-flex">
                                            <ul class="first_ul">
                                                <li>Price: <span><?php echo wp_kses_post($product_price); ?></span></li>
                                                <li>Subtotal: <span><?php echo wp_kses_post($product_subtotal); ?></span></li>
                                            </ul>
                                            <ul class="second_ul">
                                                <li>Quantity: <span><?php echo esc_attr($product_qty); ?></span></li>
                                                <li>Estimated Delivery: <span>30 June, 2024</span></li>
                                            </ul>
                                        </div>
                                        <a href="#" class="orders__buy-again" data-quantity="<?php echo esc_html($product_qty); ?>" data-product-id="<?php echo esc_html($product->get_id()); ?>">Buy Again</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </details>
            <?php
        }

        // Output the pagination only if more than 10 results
        $total_pages = ceil($customer_orders->total / 10);
        if ($total_pages > 1) {
            ?>
            <div class="orders__pagination page__ajax-pagination woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">
                <ul class="page-numbers-ajax custom__pagination">
                    <?php if ($current_page > 1) : ?>
                        <li class="prev-arrow"><a id="prev-arrow" class="prev pagination-arrow" href="#" data-status="<?php echo esc_attr($filter); ?>"  data-page="<?php echo esc_attr($current_page - 1); ?>"><i class="fa fa-arrow-left" aria-hidden="true"></i></a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li class="next-arrow"><a class="page-numbers-ajax" href="#" data-status="<?php echo esc_attr($filter); ?>"  data-page="<?php echo esc_attr($i); ?>"><?php echo esc_attr($i); ?></a></li>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages) : ?>
                        <li><a id="next-arrow" class="next pagination-arrow" href="#" data-status="<?php echo esc_attr($filter); ?>" data-page="<?php echo esc_attr($current_page + 1); ?>"><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php

        }

        $orders_html = ob_get_clean();

        // Send a successful response back to the AJAX call
        wp_send_json_success([
            'orders_html' => $orders_html,
            'totalPages' => $total_pages,
            'has_more_pages' => $total_pages > $current_page,
        ]);
    } else {
        // No orders found for the selected filter
        wp_send_json_error('No orders found');
    }
}
add_action('wp_ajax_filter_orders2', 'benariz_filter_orders2');

// Orders 
function custom_woocommerce_order_pagination_ajax() {
    // Ensure user is logged in
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'You need to be logged in to view orders.'));
    }

    // Set the page number from AJAX data
    $current_page = !empty($_POST['page']) ? intval($_POST['page']) : 1;
    $customer_orders = wc_get_orders(array(
        'customer' => get_current_user_id(),
        'paginate' => true,
        'paged' => $current_page,
        'limit' => 10, // Number of orders per page
    ));

   
    // Start buffering output
    ob_start();
    ?>
    <div class="orders__heading">
        <div class="p-relative">
            <div class="order__no border_t">
                <div class="row align-items-center">
                    <div class="col-xxl-3 col-md-3 col-12">
                        <li>Order No.</li>
                    </div>
                    <div class="col-xxl-4 col-md-4 col-12">
                        <li>Date <span></span></li>
                    </div>
                    <div class="col-xxl-2 col-md-2 col-12">
                        <li>Amount</span></li>
                    </div>
                    <div class="col-xxl-3 col-md-3 col-12">
                        <div class="d-flex justify-content-between">
                        <li>Status</li>
                        <li>Action</li>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php

    // Include your order display code here (only the section within the loop to display orders)
    if ($customer_orders->orders) {
        foreach ($customer_orders->orders as $customer_order) {
            $order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
					$item_count = $order->get_item_count() - $order->get_item_count_refunded();

					$order_id = $order->get_id();
					$order_date = wc_format_datetime($order->get_date_created());
					$order_total = $order->get_total();
					$order_status = wc_get_order_status_name($order->get_status());
					
					if($order_status === 'Completed') {
						$li_class = 'completed';
					} elseif($order_status === 'Processing') {
						$li_class = 'processing';
					} elseif($order_status === 'Cancelled') {
						$li_class = 'canceled';
					} elseif($order_status === 'On hold') {
						$li_class = 'onhold';
					} elseif($order_status === 'Refunded' || $order_status === 'Pending payment') {
						$li_class = 'refunded';
					} elseif($order_status === 'Failed') {
						$li_class = 'failed';
					}
                    ?>
                    	<details name="faq" id="orders__details">
						<summary class="p-relative">
							<div class="order__no border_t">
								<div class="row align-items-center">
									<div class="col-xxl-3 col-md-3 col-12">
										<li>#<?php echo esc_attr($order_id); ?></li>
									</div>
									<div class="col-xxl-4 col-md-4 col-12">
										<li><span><?php echo esc_attr($order_date); ?></span></li>
									</div>
									<div class="col-xxl-2 col-md-2 col-12">
										<li> <span>$<?php echo esc_attr($order_total); ?></span></li>
									</div>
									<div class="col-xxl-3 col-md-3 col-12">
										<li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
									</div>
								</div>
							</div>
							<div class="order__no order__no--mobile border_t">
								<div class="row align-items-center">
									<div class="col-xxl-3 col-md-3 col-12">
										<li>Order No: #<?php echo esc_attr($order_id); ?></li>
									</div>
									<div class="col-xxl-4 col-md-4 col-12">
										<li>Date: <span><?php echo esc_attr($order_date); ?></span></li>
									</div>
									<div class="col-xxl-2 col-md-2 col-12">
										<li>Amount: <span>$<?php echo esc_attr($order_total); ?></span></li>
									</div>
									<div class="col-xxl-3 col-md-3 col-12">
										<li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
									</div>
								</div>
							</div>
						</summary>

						<div class="content">
							<div class="ordered__title d-flex justify-content-between align-items-center">
								<h5>Items Ordered</h5>
								<div class="d-flex">
								
									<?php 
									if($order_status != 'Cancelled' && $order_status != 'Completed') {
									?>
									<!-- <a href="#" class="cancell__order-button view__btn">Cancel Order</a> -->
									<?php
									}
									?>
									
								
									<a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="view__btn d-inline">View Details</a>
									<a href="#" data-order-id="<?php echo esc_attr( $order->get_id() ); ?>" class="explore__btn order__buy-all d-inline">Buy All</a>
									
								</div>
								
							</div>

							<?php foreach ($order->get_items() as $item_id => $item) :
								$product = $item->get_product();
								$product_name = $product->get_name();
								$product_image = wp_get_attachment_image_src(get_post_thumbnail_id($product->get_id()), 'thumbnail')[0];
								$product_price = wc_price($product->get_price());
								$product_qty = $item->get_quantity();
								$product_subtotal = wc_price($item->get_total());
							?>

							<div class="ordered__details border_b d-flex justify-content-between align-items-center">
								<div class="ordered__product d-flex align-items-center">
									<a class="ordered__product-img" href="<?php echo get_permalink($product->get_id()); ?>">
										<img src="<?php echo esc_attr($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>">
									</a>
									<div class="products__des">
										<ul>
											<li>
												<h6><?php echo esc_html($product_name); ?></h6>
												<div class="mini_reverse d-flex">
													<ul class="first_ul">
														<li>Price: <span><?php echo wp_kses_post($product_price); ?></span></li>
														<li>Subtotal: <span><?php echo wp_kses_post($product_subtotal); ?></span></li>
													</ul>
													<ul class="second_ul">
														<li>Quantity: <span><?php echo esc_attr($product_qty); ?></span></li>
														<li>Estimated Delivery: <span>30 June, 2024</span></li>
													</ul>
												</div>
												<a href="#" class="orders__buy-again" data-quantity="<?php echo esc_html($product_qty); ?>" data-product-id="<?php echo esc_html($product->get_id()); ?>">Buy Again</a>
											</li>
										</ul>
									</div>
								</div>
							

								<!-- Popup Modal for Cancel Order -->
								<div id="cancelOrderPopup" class="cancell__order-popup">
									<div class="popup-content">
									<button id="closePopup" class="close-popup-btn">&times;</button>
										<h5>Cancel Your Orders</h5>
										<p>Your request will be solved in 48 hours</p>
										<div class="alert__area d-flex">
											<span><i class="fa fa-warning"></i></span>
											<span class="alert__message">We value your feedback! Please take a moment to share your reasons for canceling this order, 
												so we can enhance our service for you and other customers.</span>
										</div>
										<p class="reasons__heading">Reasons for Cancellation</p>
										<form id="cancelOrderForm" class="reasons__form">
										
											<input type="hidden" name="order_id" value="<?php echo esc_html($order_id); ?>">
											<label><input type="checkbox" name="cancellation_reason[]" value="Wrong Shipping Address"> Wrong Shipping Address</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Found a Better Price Elsewhere"> Found a Better Price Elsewhere</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Item Not Needed Anymore"> Item Not Needed Anymore</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Delayed Shipping"> Delayed Shipping</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Unsatisfactory Customer Service"> Unsatisfactory Customer Service</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Shipping Costs Too High"> Shipping Costs Too High</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Order Placed by Mistake"> Order Placed by Mistake</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Technical Difficulties on the Website"> Technical Difficulties on the Website</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Waiting Too Long for Delivery"> Waiting Too Long for Delivery</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Difficulty with Returns or Exchanges"> Difficulty with Returns or Exchanges</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Lack of Trust in the Seller"> Lack of Trust in the Seller</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Preference for Local Purchase"> Preference for Local Purchase</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Concerns about Product Quality"> Concerns about Product Quality</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Others"> Others</label><br>
											<p class="reasons__heading">Additional Comments:</p>
											<textarea id="additional_comments" name="additional_comments" rows="4" cols="60" placeholder="Writing Comments"></textarea>
											<button type="submit" class="submit-cancel-order explore__btn">Cancel Order</button>
										</form>
									</div>
								</div>
							</div>

							<?php endforeach; ?>
						</div>
					</details>
                    <?php

        }
    } else {
        echo '<p>No orders found.</p>';
    }

    $orders_html = ob_get_clean();

    // Send paginated orders and pagination navigation links back as JSON
    wp_send_json_success(array(
        'orders_html' => $orders_html,
        'has_more_pages' => $customer_orders->max_num_pages > $current_page,
    ));
}
add_action('wp_ajax_nopriv_load_orders_pagination', 'custom_woocommerce_order_pagination_ajax');
add_action('wp_ajax_load_orders_pagination', 'custom_woocommerce_order_pagination_ajax');





// Function to calculate total unread notifications
function benariz_get_unread_notification_count() {
    global $wpdb;
    $user_id = get_current_user_id(); // Get the current logged-in user ID

    // Query the account_notifications table for unread notifications
    $table_name = $wpdb->prefix . 'account_notifications';
    $unread_count = $wpdb->get_var( $wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE user_id = %d AND is_read = 0",
        $user_id
    ));

    return $unread_count;
}

// Update order status in account_notifications table in the database
function benariz_update_account_notification_on_order_status_change($order_id, $old_status, $new_status, $order) {
    global $wpdb;
    
    // Define your custom table name
    $table_name = $wpdb->prefix . 'account_notifications';

    // Prepare your data (order ID and new status)
    $data = array(
        'order_status' => $new_status,
        'is_read' => 0
    );
    
    // Define where to update (by order ID)
    $where = array(
        'order_id' => $order_id // Assuming your custom table has an 'order_id' column
    );
    
    // Update the custom table with the new status
    $updated = $wpdb->update($table_name, $data, $where);

    // Optional: Check if the update was successful
    if ($updated !== false) {
        // Successfully updated
    } else {
        // Handle errors or log issues
    }
}
add_action('woocommerce_order_status_changed', 'benariz_update_account_notification_on_order_status_change', 10, 4);


function benariz_promo_code_section_content() {
    ?>
        <?php
            $user_id = get_current_user_id();
            $user_coupon_code = get_user_meta($user_id, 'coupon_code', true);
            $user_coupon_code_lowercase = strtolower($user_coupon_code);
            if (!empty($user_coupon_code)) {
            // Fetch the WooCommerce coupon object using the coupon code
            $coupon = new WC_Coupon($user_coupon_code);
            }
            $expiration_date = '';
            if ($coupon->get_id()) {
                // Get the expiration date (if set)
                $expiration_date = $coupon->get_date_expires();
                
                // Format the expiration date if it's available
                if ($expiration_date) {
                    $expiration_date = $expiration_date->date('d M, Y');
                } else {
                    $expiration_date = 'No expiration date'; 
                }
            } else {
                $expiration_date = 'Coupon not found'; 
            }

            if ($coupon && $coupon->get_code() === $user_coupon_code_lowercase) {
            // Get the maximum usage limit for the coupon
            $usage_limit = $coupon->get_usage_limit();

            // Set default if no usage limit is defined for the coupon
            if (empty($usage_limit)) {
                $usage_limit = 10;
            }
        }
        ?>
        <div class="account__wrapper promo__wrapper">
            <div class="title__sorts">
                <div class="wrapper__title">
                    <h4>My Promo Code</h4>
                    <p>You can use this promo code a maximum of <span class="coupon__usage-limit"><?php echo esc_attr($usage_limit);?> times</span>, so make sure to share it only with your close ones.</p>
                </div>
            </div>

            <div class="promo__code--box">
                <div>
                    <h6 class="text-center mt-20">Expiration Date: <?php echo esc_html($expiration_date); ?></h6>
                    <h4>
                        <span id="coupon-code"><?php echo esc_html($user_coupon_code); ?></span>
                        <i class="ri-file-copy-line copy-icon" style="cursor: pointer;" title="Copy to clipboard"></i>
                    </h4>
                </div>
            </div>

            <div class="promo__icon text-end">
                <div class="p__social-icon">
                    <nav>
                        <ul>
                            <li><a href="https://www.facebook.com/messages/" target="_blank" rel="noopener noreferrer"><i class="ri-facebook-circle-fill"></i></a></li>
                            <li><a href="#"><i class="ri-whatsapp-fill"></i></a></li>
                            <li><a href="#"><i class="ri-instagram-fill"></i></a></li>
                            <li><a href="https://www.linkedin.com/messaging/" target="_blank" rel="noopener noreferrer"><i class="ri-twitter-x-line"></i></a></li>
                            <li><a href="#"><i class="ri-pinterest-fill"></i></a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
                  
    <?php
}
add_action( 'woocommerce_account_my-promo-code_endpoint', 'benariz_promo_code_section_content' );

// Display the "Coupon Code" field in the user profile
function benariz_add_coupon_code_field($user) {
    ?>
    <h3><?php _e("Set Your Customer Coupon Code Here", "benariz"); ?></h3>
    <p>This coupon code should be match with woocommerce coupon code to get the discount. If you don't set the coupon code, please <a href="/wp-admin/edit.php?post_type=shop_coupon">click here</a></p>
    <table class="form-table">
        <tr>
            <th><label for="coupon_code"><?php _e("Coupon Code", 'benariz'); ?></label></th>
            <td>
                <input type="text" name="coupon_code" id="coupon_code" value="<?php echo esc_attr(get_the_author_meta('coupon_code', $user->ID)); ?>" class="regular-text" /><br />
                <span class="description"><?php _e("Enter the user's coupon code.", 'benariz'); ?></span>
            </td>
        </tr>
    </table>
    <?php
}
add_action('show_user_profile', 'benariz_add_coupon_code_field');  
add_action('edit_user_profile', 'benariz_add_coupon_code_field');

// Save the "Coupon Code" field when the user profile is updated
function benariz_save_coupon_code_field($user_id) {
    if (!current_user_can('edit_user', $user_id)) {
        return false;
    }

    update_user_meta($user_id, 'coupon_code', sanitize_text_field($_POST['coupon_code']));
}
add_action('personal_options_update', 'benariz_save_coupon_code_field');  
add_action('edit_user_profile_update', 'benariz_save_coupon_code_field'); 


// Add sliding sidebar or mini cart HTML to the footer
function benariz_add_sidebar_html() {
    ?>
    <div id="wpc-cart-sidebar" class="wpc-cart-sidebar">
        <div class="wpc-cart-sidebar-content">
            <div class="sibebar__header d-flex justify-content-between mt-20">
            <h5>Shopping Cart</h5>
            <button id="wpc-close-sidebar"><i class="fa fa-close"></i></button>
            </div>
            <div id="wpc-cart-items"></div>
        </div>
    </div>
    <?php
}
add_action('wp_footer', 'benariz_add_sidebar_html');

// My account , orders buy again functionality
function benariz_ajax_orders_buy_again() {
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($product_id && $quantity) {
        WC()->cart->add_to_cart($product_id, $quantity);
        wp_send_json_success();
    } else {
        wp_send_json_error('Invalid product or quantity.');
    }
}
add_action('wp_ajax_orders_buy_again', 'benariz_ajax_orders_buy_again');

// Get order items for the "Buy All" functionality
function benariz_ajax_get_buy_all_order_items() {
    if ( ! isset( $_POST['order_id'] ) ) {
        wp_send_json_error( 'Invalid order ID.' );
    }

    $order_id = intval( $_POST['order_id'] );
    $order = wc_get_order( $order_id );

    if ( ! $order ) {
        wp_send_json_error( 'Order not found.' );
    }

    $products = array();

    // Loop through the order items
    foreach ( $order->get_items() as $item ) {
        $product_id = $item->get_product_id();
        $quantity   = $item->get_quantity();

        // Add each product ID and quantity to the products array
        $products[] = array(
            'product_id' => $product_id,
            'quantity'   => $quantity,
        );
    }

    wp_send_json_success( array( 'products' => $products ) );
}
add_action( 'wp_ajax_get_buy_all_order_items', 'benariz_ajax_get_buy_all_order_items' );


// Handle AJAX request to get cart contents, sidebar cart/ mini cart contents
function benariz_ajax_get_cart_contents() {
    ob_start();
    woocommerce_mini_cart();
    $mini_cart = ob_get_clean();
    wp_send_json_success($mini_cart);
}
add_action('wp_ajax_wpc_get_cart_contents', 'benariz_ajax_get_cart_contents');
add_action('wp_ajax_nopriv_wpc_get_cart_contents', 'benariz_ajax_get_cart_contents');

// Handle AJAX request to remove product from side cart/minicart
function benariz_ajax_remove_from_side_cart() {
    $cart_item_key = sanitize_text_field($_POST['product_key']);
    if ($cart_item_key && WC()->cart->remove_cart_item($cart_item_key)) {
        wp_send_json_success();
    } else {
        wp_send_json_error('Unable to remove product from cart.');
    }
}
add_action('wp_ajax_wpc_remove_from_cart', 'benariz_ajax_remove_from_side_cart');
add_action('wp_ajax_nopriv_wpc_remove_from_cart', 'benariz_ajax_remove_from_side_cart');

// Register the meta box for page breadcrumb image in page option
function benariz_register_custom_meta_boxes() {
    add_meta_box(
        'custom_breadcrumb_image_meta_box',
        'Breadcrumb Image',
        'benariz_breadcrumb_image_meta_box_callback', 
        'page', 
        'normal',
        'high' 
    );
}
add_action('add_meta_boxes', 'benariz_register_custom_meta_boxes');

function benariz_breadcrumb_image_meta_box_callback($post) {
    $breadcrumb_image_url = get_post_meta($post->ID, '_breadcrumb_image_url', true);
    ?>
    <p>
        <input type="hidden" name="breadcrumb_image_url" id="breadcrumb_image_url" value="<?php echo esc_url($breadcrumb_image_url); ?>" style="width: 60%;" />
        <img id="custom-featured-image-preview" src="<?php echo esc_url($breadcrumb_image_url); ?>" style="max-width: 100%; display: <?php echo esc_url($breadcrumb_image_url) ? 'block' : 'none'; ?>;" />
        <input type="button" id="custom_featured_image_remove_button" class="button" value="Remove Image" style="display: <?php echo esc_url($breadcrumb_image_url) ? 'inline-block' : 'none'; ?>;" />
        <input type="button" id="custom_featured_image_button" class="button" value="Set Breadcrumb Image" />
    </p>
    <?php
}
function benariz_save_custom_meta_box_data($post_id) {

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return $post_id;
    if (!isset($_POST['breadcrumb_image_url'])) return $post_id;

    $breadcrumb_image_url = sanitize_text_field($_POST['breadcrumb_image_url']);
    
    update_post_meta($post_id, '_breadcrumb_image_url', $breadcrumb_image_url);
}
add_action('save_post', 'benariz_save_custom_meta_box_data');


// Orders cancell functionality

// Cancellation reasone in admin
function benariz_cancellation_reasons_to_order_details($order) {
    $order_id = $order->get_id();

    // Get the cancellation reasons from the wp_options table
    $cancellation_reasons = get_option('order_cancellation_reason_' . $order_id);
    $additional_comments_ = get_option('order_cancellation_additional_comments_' . $order_id);
    $reasons_array = explode(',', $cancellation_reasons);

    if (!empty($reasons_array)) {
        echo "<div class='admin__order-cancel-reasons'>";
        echo "<h3>Cancellation Reasons</h3>";
        echo '<ul>';
        foreach ($reasons_array as $reason) {
            echo '<li>' . esc_html($reason) . '</li>';
        }
        echo '</ul>';
        echo "<h3>Addional Comments:</h3>";
        echo '<li>' . esc_html($additional_comments_) . '</li>';
        echo "</div>";
    } else {
        echo '<p>' . __('No cancellation reasons recorded.', 'benariz') . '</p>';
    }
}
add_action('woocommerce_admin_order_data_after_order_details', 'benariz_cancellation_reasons_to_order_details');

// Handle order cancellation via AJAX and save data in wp_options
function benariz_handle_order_cancellation() {
    if (isset($_POST['form_data'])) {
        parse_str($_POST['form_data'], $form_data);
        $order_id = intval($form_data['order_id']);
        $reasons = isset($form_data['cancellation_reason']) ? $form_data['cancellation_reason'] : [];

        $additional_comments = isset($form_data['additional_comments']) ? $form_data['additional_comments'] : '';

        if ($order_id && !empty($reasons)) {
            // Convert the reasons array into a comma-separated string
            $reasons_string = implode(', ', $reasons);

            // Save the reasons in the wp_options table using a unique key for the order
            update_option('order_cancellation_reason_' . $order_id, $reasons_string);
            update_option('order_cancellation_additional_comments_' . $order_id, $additional_comments);
            // Optionally update the order status to 'cancelled'
            $order = wc_get_order($order_id);
            $order->update_status('cancelled');

            wp_send_json_success('Order cancelled and reason saved successfully.');
        } else {
            wp_send_json_error('Invalid order or reasons.');
        }
    } else {
        wp_send_json_error('No form data received.');
    }
    wp_die();
}
add_action('wp_ajax_cancel_order', 'benariz_handle_order_cancellation');

// Add Fast Delivery Charge field to WooCommerce settings
function benariz_fast_delivery_charge_setting($settings) {
    $settings[] = array(
        'title'    => __('Delivery Option Setting', 'benariz'),
        'type'     => 'title',
        'desc'     => __('Set the charge for fast delivery.', 'benariz'),
        'id'       => 'fast_delivery_settings',
    );

    $settings[] = array(
        'title'    => __('Normal Delivery Note', 'benariz'),
        'desc'     => __('Enter the amount to charge for fast delivery.', 'benariz'),
        'id'       => 'normal_delivery_note',
        'type'     => 'text',
        'css'      => 'min-width:300px;',
        'default'  => 'Estimated Delivery Date 30 June, 2024',
        'desc_tip' => true,
    );

    $settings[] = array(
        'title'    => __('Fast Delivery Note', 'benariz'),
        'desc'     => __('Enter the amount to charge for fast delivery.', 'benariz'),
        'id'       => 'fast_delivery_note',
        'type'     => 'text',
        'css'      => 'min-width:300px;',
        'default'  => 'Estimated Express Delivery Date 30 June, 2024',
        'desc_tip' => true,
    );

    $settings[] = array(
        'title'    => __('Fast Delivery Charge Amount', 'benariz'),
        'desc'     => __('Enter the amount to charge for fast delivery.', 'benariz'),
        'id'       => 'fast_delivery_charge',
        'type'     => 'number',
        'css'      => 'min-width:300px;',
        'default'  => '0', 
        'desc_tip' => true,
    );

    $settings[] = array(
        'title'    => __('Return Note', 'benariz'),
        'desc'     => __('Enter the amount to charge for fast delivery.', 'benariz'),
        'id'       => 'return_note',
        'type'     => 'text',
        'css'      => 'min-width:300px;',
        'default'  => 'Within 45 Days of Purchase',
        'desc_tip' => true,
    );

    $settings[] = array(
        'type' => 'sectionend',
        'id'   => 'fast_delivery_settings',
    );

    return $settings;
}
add_filter('woocommerce_general_settings', 'benariz_fast_delivery_charge_setting');

// Display express delivery option on the product details page
function benariz_express_delivery_option() {
    global $product;
    
    $product_id = $product->get_id();
    $express_delivery = get_post_meta($product_id, 'ts_get_express_delivery', true);
    
    if ($express_delivery) {
        echo '<div class="express-delivery-option">';
        echo '<label for="express_delivery_checkbox">';
        echo '<input type="checkbox" id="express_delivery_checkbox" name="express_delivery_checkbox" value="yes" />';
        echo __('Do you want Express Delivery?', 'benariz');
        echo '</label>';
        echo '</div>';
    }
}
add_action('woocommerce_after_add_to_cart_button', 'benariz_express_delivery_option');

// Save express delivery option to cart when added to the cart
function benariz_save_express_delivery_option_to_cart($cart_item_data, $product_id) {
    if (isset($_POST['express_delivery_checkbox']) && $_POST['express_delivery_checkbox'] == 'yes') {
        $cart_item_data['express_delivery'] = 'yes';
    }
    return $cart_item_data;
}
add_filter('woocommerce_add_cart_item_data', 'benariz_save_express_delivery_option_to_cart', 10, 2);

// Display express delivery option in the cart
function benariz_display_express_delivery_option_in_cart($item_data, $cart_item) {
    if (isset($cart_item['express_delivery']) && $cart_item['express_delivery'] == 'yes') {
        $item_data[] = array(
            'name' => __('Express Delivery', 'benariz'),
            'value' => __('Yes', 'benariz')
        );
    }
    return $item_data;
}
add_filter('woocommerce_get_item_data', 'benariz_display_express_delivery_option_in_cart', 10, 2);

// Apply extra fee for express delivery
function benariz_apply_express_delivery_fee_per_product() {

    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        if (isset($cart_item['express_delivery']) && $cart_item['express_delivery'] == 'yes') {

            $express_delivery_fee = get_option('fast_delivery_charge', 0);
            $product_qty = $cart_item['quantity'];
            $total_fee = $express_delivery_fee;
            
            WC()->cart->add_fee(__('Express Delivery Fee', 'benariz'), $total_fee);
        }
    }
}
add_action('woocommerce_cart_calculate_fees', 'benariz_apply_express_delivery_fee_per_product');

//Display delivery option in checkout page
function benariz_display_express_delivery_fee_in_checkout() {
    $express_delivery_fee_total = 0;  
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        if (isset($cart_item['express_delivery']) && $cart_item['express_delivery'] == 'yes') {
            $express_delivery_fee = get_option('fast_delivery_charge', 0);
            $product_qty = $cart_item['quantity'];
            $total_fee = $express_delivery_fee;
            $express_delivery_fee_total += $total_fee;
        }
    }
    if ($express_delivery_fee_total > 0) {
        echo '<tr class="express-delivery-fee">
                <th>' . __('Express Delivery Fee', 'benariz') . '</th>
                <td></td>
                <td><span class="amount">' . wc_price($express_delivery_fee_total) . '</span></td>
              </tr>';
    }
}
add_action('woocommerce_review_order_before_order_total', 'benariz_display_express_delivery_fee_in_checkout');

// Save express delivery option in the order item meta
function benariz_save_express_delivery_option_in_order( $item, $cart_item_key, $values, $order ) {
    if ( isset( $values['express_delivery'] ) ) {
        $item->add_meta_data( __( 'Express Delivery', 'benariz' ), $values['express_delivery'] );
    }
}
add_action( 'woocommerce_checkout_create_order_line_item', 'benariz_save_express_delivery_option_in_order', 10, 4 );

// Display the express delivery status in the admin order details for each item
function benariz_display_express_delivery_in_admin_order( $item_id, $item ) {
    $express_delivery = $item->get_meta( 'Express Delivery' );
    if ( $express_delivery ) {
        echo '<p><strong>' . __( 'Express Delivery:', 'benariz' ) . '</strong> ' . esc_html( $express_delivery ) . '</p>';
    }
}
add_action( 'woocommerce_admin_order_item_values', 'benariz_display_express_delivery_in_admin_order', 10, 2 );

// Save the profile picture in user account
function benariz_save_profile_picture($user_id) {
    if ( isset( $_FILES['profile_picture'] ) && !empty( $_FILES['profile_picture']['name'] ) ) {
       $uploaded_file = wp_handle_upload( $_FILES['profile_picture'], array( 'test_form' => false ) );

       if ( isset( $uploaded_file['url'] ) ) {
           $profile_picture_url = esc_url_raw( $uploaded_file['url'] );
           update_user_meta( $user_id, 'profile_picture', $profile_picture_url );
       }
   }
}
add_action('woocommerce_save_account_details', 'benariz_save_profile_picture', 12);


// Single product page; number of sales count in the last 24 hours

function benariz_get_product_sales_last_24_hours($product_id) {
    $sales_count = 0;

    // Set up the date range for the last 24 hours
    $date_24_hours_ago = (new DateTime('24 hours ago'))->format('Y-m-d H:i:s');

    // Query WooCommerce orders from the last 24 hours
    $args = array(
        'limit'        => -1, 
        'status'       => 'completed', 
        'date_created' => '>' . $date_24_hours_ago, 
    );

    $orders = wc_get_orders($args);

    // Loop through each order to get product quantities
    foreach ($orders as $order) {
        foreach ($order->get_items() as $item) {
            if ($item->get_product_id() == $product_id) {
                $sales_count += $item->get_quantity();
            }
        }
    }

    return $sales_count;
}


function benariz_display_sales_count() {
    global $product;
    global $benariz_option;
    if (($benariz_option['benariz_selling_update'] ?? 0) == 1) {
            $sales_count = benariz_get_product_sales_last_24_hours($product->get_id());

        if ($sales_count > 0) {
            // Determine singular or plural message
            $message = $sales_count === 1 
                ? '1 item sold in last 24 hours' 
                : "{$sales_count} items sold in last 24 hours";

            echo '<div class="recent-sales-count"><span><i class="ri-circle-fill"></i>' . esc_html($message) . '</span></div>';
        }
    }
}
add_action('woocommerce_after_add_to_cart_button', 'benariz_display_sales_count');



// Enqueue the AJAX script
function enqueue_ajax_script() {
    wp_enqueue_script('password-reset-ajax', get_template_directory_uri() . '/assets/js/login-register.js', array('jquery'), null, true);
    wp_localize_script('password-reset-ajax', 'resetAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('reset_password_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_script');


/* Install Required Plugins */
add_action( 'tgmpa_register', 'benariz_register_required_plugins' );
function benariz_register_required_plugins(){
    $plugins = array(

        array(
            'name'                => 'Nobo Core'
            ,'slug'               => 'nobo-core'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nobo-core.zip'
            ,'required'           => true
            ,'version'            => '1.0.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Social Share'
            ,'slug'               => 'nt-social-share'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-social-share.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Ajax Add to Cart'
            ,'slug'               => 'nt-ajax-add-to-cart'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-ajax-add-to-cart.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Free Shipping Campaign'
            ,'slug'               => 'nt-free-shipping-campaign'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-free-shipping-campaign.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Product Compare'
            ,'slug'               => 'nt-product-compare'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-product-compare.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Product Quick View'
            ,'slug'               => 'nt-product-quick-view'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-product-quick-view.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

        ,array(
            'name'                => 'NT Wishlist'
            ,'slug'               => 'nt-wishlist'
            ,'source'             => 'https://assets.nobothemes.com/plugins/benariz/nt-wishlist.zip'
            ,'required'           => true
            ,'version'            => '1.0'
            ,'force_activation'   => false
            ,'force_deactivation' => false
        )

		,array(
            'name'                => 'One Click Demo Import'
            ,'slug'               => 'one-click-demo-import'
            ,'required'         => true
            ,'force_activation' => false
        )
		,array(
            'name'                => 'Redux Framework'
            ,'slug'               => 'redux-framework'
            ,'required'         => true
            ,'force_activation' => false
        )
		,array(
            'name'                => 'Elementor'
            ,'slug'               => 'elementor'
            ,'required'         => true
            ,'force_activation' => false
        )
		,array(
            'name'                => 'Contact Form 7'
            ,'slug'               => 'contact-form-7'
            ,'required'         => true
            ,'force_activation' => false
        )
		,array(
            'name'                => 'MailChimp for WordPress'
            ,'slug'               => 'mailchimp-for-wp'
            ,'required'         => true
            ,'force_activation' => false
        )
        ,array(
            'name'                => 'WooCommerce'
            ,'slug'               => 'woocommerce'
            ,'required'         => true
            ,'force_activation' => false
        )

    );

    $config = array(
		'id'           	=> 'tgmpa'
		,'default_path' => ''
		,'menu'         => 'tgmpa-install-plugins'
		,'parent_slug'  => 'themes.php'
		,'capability'   => 'edit_theme_options'
		,'has_notices'  => true
		,'dismissable'  => true
		,'dismiss_msg'  => ''
		,'is_automatic' => false
		,'message'      => ''
	);

    tgmpa( $plugins, $config );
}

//Remove Sale Flash Badge From Single Product Page
add_filter('woocommerce_sale_flash', '__return_empty_string');

function benariz_pagination($query = null) {
    if (!$query) {
        global $wp_query;
        $query = $wp_query;
    }

    $big = 999999999; // Need an unlikely integer

    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $query->max_num_pages,
        'prev_text' => __('<i class="ri-arrow-left-line"></i>', 'benariz'),
        'next_text' => __('<i class="ri-arrow-right-line"></i>', 'benariz'),
        'end_size'  => 1,
        'mid_size'  => 2,
        'type' => 'array'
    ));

    if (is_array($pages)) {
        $pagination = '<div class="blog__pagination"><ul class="pagination">';
        foreach ($pages as $page) {
            $pagination .= "<li>$page</li>";
        }
        $pagination .= '</ul></div>';
        return $pagination;
    }

    return '';
}

// Track product views in single product pages
function benariz_track_product_views() {
    if (is_singular('product')) {
        global $post;
        $product_id = $post->ID;

        // Check if session exists
        if (!session_id()) {
            session_start();
        }

        // Prevent duplicate views within the same session
        if (!isset($_SESSION['viewed_products'][$product_id])) {
            $views = get_post_meta($product_id, 'product_views', true);
            $views = !empty($views) ? intval($views) : 0;
            update_post_meta($product_id, 'product_views', $views + 1);

            // Store in session to prevent re-counting
            $_SESSION['viewed_products'][$product_id] = time();
        }
    }
}
add_action('wp', 'benariz_track_product_views');


function benariz_ajax_get_product_views() {
    if (!isset($_POST['product_id'])) {
        wp_send_json_error(['message' => 'Invalid product ID']);
        wp_die();
    }

    $product_id = intval($_POST['product_id']);
    $views = get_post_meta($product_id, 'product_views', true);
    
    wp_send_json_success(['views' => !empty($views) ? $views : 0]);
    wp_die();
}
add_action('wp_ajax_get_product_views', 'benariz_ajax_get_product_views');
add_action('wp_ajax_nopriv_get_product_views', 'benariz_ajax_get_product_views');

function benariz_display_product_views() {
    global $post;
    if( is_single() ) {
    ?>
    <div id="product-view-count" data-product-id="<?php echo esc_attr($post->ID); ?>">
    <i class="ri-eye-line"></i><span id="view-count">Loading...</span> <span>people are viewing this product right now!</span>
    </div>
    <?php
    }
}
add_action('woocommerce_after_add_to_cart_button', 'benariz_display_product_views', 15);


// My account, orders per page change for hide pagination and implement scroll
function benariz_woocommerce_my_account_orders_per_page( $args ) {
    $args['posts_per_page'] = -1; // Change this number to set the orders per page
    return $args;
}
add_filter( 'woocommerce_my_account_my_orders_query', 'benariz_woocommerce_my_account_orders_per_page' );


// Compare Product Count
function benariz_get_compare_count() {
    if (isset($_COOKIE['wpc_compare_list'])) {
        $compare_list = json_decode(stripslashes($_COOKIE['wpc_compare_list']), true);
        return is_array($compare_list) ? count($compare_list) : 0;
    }
    return 0;
}