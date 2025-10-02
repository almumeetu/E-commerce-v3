<?php
/**
 * Edit account form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-edit-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_edit_account_form' ); 
// echo "<pre>";
// print_r($user);
?>

<form class="woocommerce-EditAccountForm edit-account" enctype="multipart/form-data" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?> >

	<?php do_action( 'woocommerce_edit_account_form_start' ); 
	$current_user_id = get_current_user_id();
	$billing_phone = get_user_meta( $current_user_id, 'billing_phone', true );
	$profile_picture = get_user_meta( $current_user_id, 'profile_picture', true );
	?>

	<div class="account__wrapper account__wrapper-details">
		<div class="title__sorts d-flex justify-content-between align-items-center border_b">
			<div class="wrapper__title">
				<h4>Account Details</h4>
				<h6>Personal Information</h6>
			</div>
		</div>
		<div class="personal__info--form">
			<div action="" class="acount__form">
				<div class="row c__reverse">
					<div class="col-12">
						<div class="from__input edit__account-input">
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
								<label for="profile_picture"><?php _e( 'Update Profile Picture', 'benariz' ); ?></label>
								<input type="file" name="profile_picture" id="profile_picture" accept="image/*">
							</p>
						</div>
					</div>
					<div class="col-6">
						<div class="from__input edit__account-input">
							<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
							    <label for="account_first_name"><?php esc_html_e( 'First name', 'benariz' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" />
							</p>
						</div>
					</div>
					<div class="col-6">
						<div class="from__input edit__account-input">
						    <p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last">
							    <label for="account_last_name"><?php esc_html_e( 'Last name', 'benariz' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" />
							</p>
						</div>
					</div>
					<div class="col-12">
						<div class="from__input edit__account-input">
						<span><em><?php esc_html_e( 'This will be how your name will be displayed in the account section and in reviews', 'benariz' ); ?></em></span>
						    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide edit__account-input">
							    <label for="account_last_name"><?php esc_html_e( 'Display name', 'benariz' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_display_name" id="account_display_name" value="<?php echo esc_attr( $user->display_name ); ?>" />
							</p>
						</div>
					</div>
					<div class="col-6">
						<div class="from__input edit__account-input">
						    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							    <label for="account_email"><?php esc_html_e( 'Email address', 'benariz' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" />
							</p>
						</div>
					</div>
					<div class="col-6">
						<div class="from__input edit__account-input">
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							    <label for="account_phone"><?php esc_html_e( 'Billing Phone', 'benariz' ); ?>&nbsp;<span class="required">*</span></label>
								<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_phone" id="account_phone" autocomplete="phone" value="<?php echo esc_attr( $billing_phone ); ?>" />
							</p>
						</div>
					</div>
				</div>
            </div>
        </div>
	
		<div class="clear"></div>
		
    </div>

	<?php
		/**
		 * Hook where additional fields should be rendered.
		 *
		 * @since 8.7.0
		 */
		do_action( 'woocommerce_edit_account_form_fields' );
	?>
    
	<div class="account__wrapper account__wrapper-details mt-50">
		<div class="title__sorts d-flex justify-content-between align-items-center border_b">
			<div class="wrapper__title">
				<h4>Account Settings</h4>
				<h6>Change Password</h6>
			</div>
		</div>
		<div class="personal__info--form">
			<p>We highly recommend you create a unique password-one that you don’’t use for any
				other websites. Noted: You can’t reuse your old password once you change it.</p>
			<div class="change__pass--form">
					<ul>
						<li> 
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
								<input type="password" placeholder="Current Password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_current" id="password_current" autocomplete="off" />
							</p>
						</li>
						<li> 
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
								<input type="password" placeholder="New Password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_1" id="password_1" autocomplete="off" />
							</p>
						</li>
						<li> 
							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
								<input type="password" placeholder="Confirm New Password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_2" id="password_2" autocomplete="off" />
							</p>
						</li>
					</ul>
			</div>
        </div>
	</div>
	<div class="clear"></div>

	<?php
		/**
		 * My Account edit account form.
		 *
		 * @since 2.6.0
		 */
		do_action( 'woocommerce_edit_account_form' );
	?>

	<p>
		<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
		<button type="submit" class="mt-30 explore__btn woocommerce-Button button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="save_account_details" value="<?php esc_attr_e( 'Save changes', 'benariz' ); ?>"><?php esc_html_e( 'Save changes', 'benariz' ); ?></button>
		<input type="hidden" name="action" value="save_account_details" />
	</p>

	<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
</form>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
