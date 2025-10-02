<?php
/**
 * My Addresses
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-address.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'Billing address', 'benariz' ),
			'shipping' => __( 'Shipping address', 'benariz' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'Billing address', 'benariz' ),
		),
		$customer_id
	);
}

$oldcol = 1;
$col    = 1;
?>

<div class="account__wrapper">
<div class="wrapper__title-top">
<p>
	<?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'The following addresses will be used on the checkout page by default.', 'benariz' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</p>
<h4 class="address__heading">Addresses</h4>
</div>	

<?php if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) : ?>
	<div class="row u-columns woocommerce-Addresses col2-set addresses">
<?php endif; ?>

<?php foreach ( $get_addresses as $name => $address_title ) : ?>
	<?php
		// Get the current user ID
		$current_user_id = get_current_user_id();
		
		// Get individual address fields
		$first_name = get_user_meta( $current_user_id, $name . '_first_name', true );
		$last_name  = get_user_meta( $current_user_id, $name . '_last_name', true );
		$company    = get_user_meta( $current_user_id, $name . '_company', true );
		$address_1  = get_user_meta( $current_user_id, $name . '_address_1', true );
		$address_2  = get_user_meta( $current_user_id, $name . '_address_2', true );
		$city       = get_user_meta( $current_user_id, $name . '_city', true );
		$state      = get_user_meta( $current_user_id, $name . '_state', true );
		$postcode   = get_user_meta( $current_user_id, $name . '_postcode', true );
		$country    = get_user_meta( $current_user_id, $name . '_country', true );

		$col     = $col * -1;
		$oldcol  = $oldcol * -1;
	?>

	<div class="col-xxl-6 col-lg-6 col-md-6 col-sm-12 u-column<?php echo esc_attr($col < 0 ? 1 : 2); ?> col-<?php echo esc_attr($oldcol < 0 ? 1 : 2); ?> woocommerce-Address customer__address-area">
		<div class="customer__address">
			<header class="woocommerce-Address-title title">
				<h6><?php echo esc_html( $address_title ); ?></h6>
				<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="edit">
					<?php echo esc_html( $first_name ) ? esc_html__( 'Edit', 'benariz' ) : esc_html__( 'Add', 'benariz' ); ?>
				</a>
			</header>
			
			<div class="woocommerce-address-fields">
				<?php if ( $first_name ) : ?>
					<p><strong><?php echo esc_html( 'First Name' ); ?>:</strong> <?php echo esc_html( $first_name ); ?></p>
					<p><strong><?php echo esc_html( 'Last Name' ); ?>:</strong> <?php echo esc_html( $last_name ); ?></p>
					<p><strong><?php echo esc_html( 'Company' ); ?>:</strong> <?php echo esc_html( $company ); ?></p>
					<p><strong><?php echo esc_html( 'Address 1' ); ?>:</strong> <?php echo esc_html( $address_1 ); ?></p>
					<p><strong><?php echo esc_html( 'Address 2' ); ?>:</strong> <?php echo esc_html( $address_2 ); ?></p>
					<p><strong><?php echo esc_html( 'City' ); ?>:</strong> <?php echo esc_html( $city ); ?></p>
					<p><strong><?php echo esc_html( 'State' ); ?>:</strong> <?php echo esc_html( $state ); ?></p>
					<p><strong><?php echo esc_html( 'Postcode' ); ?>:</strong> <?php echo esc_html( $postcode ); ?></p>
					<p><strong><?php echo esc_html( 'Country' ); ?>:</strong> <?php echo esc_html( WC()->countries->countries[ $country ] ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'You have not set up this type of address yet.', 'benariz' ); ?></p>
				<?php endif; ?>
				
				<?php
					/**
					 * Used to output content after core address fields.
					 *
					 * @param string $name Address type.
					 * @since 8.7.0
					 */
					do_action( 'woocommerce_my_account_after_my_address', $name );
				?>
			</div>
		</div>
	</div>

<?php endforeach; ?>
</div>


<?php if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) : ?>
	</div>
	<?php
endif;
