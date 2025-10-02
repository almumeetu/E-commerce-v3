<?php
/**
 * Plugin Name: NT Social Share
 * Plugin URI: http://nobo.com
 * Description: Adds social sharing buttons to WooCommerce product pages.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-social-share
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Include the main class
require_once plugin_dir_path( __FILE__ ) . 'includes/class-social-share.php';

// Initialize the plugin
function benariz_social_share_init() {
    $plugin = new NT_Social_Share();
    $plugin->init();
}
add_action( 'plugins_loaded', 'benariz_social_share_init' );
