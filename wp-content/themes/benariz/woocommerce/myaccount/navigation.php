<?php
/**
 * My Account navigation
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/navigation.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_account_navigation' );
?>

<nav class="woocommerce-MyAccount-navigation" aria-label="<?php esc_html_e( 'Account pages', 'benariz' ); ?>">
	<ul>
		<?php
		// Define the icons for each menu item (using Font Awesome in this example).
		$menu_icons = array(
			'dashboard'       => 'ri-dashboard-horizontal-line',  // Dashboard icon
			'orders'          => 'ri-shopping-cart-2-line',   // Orders icon
			'downloads'       => 'ri-download-2-fill',        // Downloads icon
			'edit-address'    => 'ri-map-pin-line',  // Addresses icon
			'payment-methods' => 'ri-money-dollar-circle-line',     // Payment methods icon
			'edit-account'    => 'ri-user-3-line',            // Account details icon
			'my-notification'   => 'ri-notification-3-line', 
			'my-promo-code'      => 'ri-discount-percent-line',
			'customer-logout' => 'ri-logout-box-r-line',    // Logout icon
		);

		// Loop through the menu items and dynamically add icons.
		foreach ( wc_get_account_menu_items() as $endpoint => $label ) :
			$icon_class = isset( $menu_icons[ $endpoint ] ) ? $menu_icons[ $endpoint ] : 'fas fa-cog'; // Default icon if not defined
		?>
			<li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>">
					<i class="<?php echo esc_attr( $icon_class ); ?>"></i> <!-- Icon -->
					<?php echo esc_html( $label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
