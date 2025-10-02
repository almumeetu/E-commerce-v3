<?php
/**
 * My Account page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/my-account.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
$current_user = wp_get_current_user(); 
$user_id = $current_user->ID;

// Get the user's profile image URL from user meta
$profile_picture = get_user_meta($user_id, 'profile_picture', true);
$first_name = ucwords(strtolower($current_user->user_firstname));
$last_name = ucwords(strtolower($current_user->user_lastname));
$gravatar_url = get_avatar_url($user_id, array('size' => 150)); 
?>
<div class="page-container">
	<section class="container-fluid my__account order__details mt-50">
			<div class="row">
				<div class="col-xl-3 col-lg-4">
				
						<div class="account__profile p-relative">
							<div class="account__img p-absolute">
								<form method="post" class="woocommerce-EditAccountForm edit-account" enctype="multipart/form-data">
									<?php if ($profile_picture) : ?>
										<!-- Show custom uploaded profile picture -->
										<img id="profile-picture-preview" src="<?php echo esc_url($profile_picture); ?>" alt="Profile Picture" />
									<?php else : ?>
										<!-- Fallback to Gravatar if no custom profile picture -->
										<img id="profile-picture-preview" src="<?php echo esc_url($gravatar_url); ?>" alt="Gravatar Profile Picture" />
									<?php endif; ?>

									<!-- <button id="upload-profile-picture" class="button"><?php _e('Upload Profile Picture', 'benariz'); ?></button> -->
									<input type="hidden" name="profile_picture" id="profile-picture" value="<?php echo esc_attr($profile_picture); ?>" />	
								</form>
							</div>
							<div class="account__name text-center">
								<h5><?php echo esc_html($current_user->display_name); ?></h5>
								<span class="username">@<?php echo esc_html($current_user->user_login); ?></span>
							</div>
							<div class="my__settings">
							<?php do_action( 'woocommerce_account_navigation' ); ?>
							</div>
						</div>
				
				</div>
				<div class="col-xl-9 col-lg-8">
					<div class="woocommerce-MyAccount-content">
						<?php
							/**
							 * My Account content.
							 *
							 * @since 2.6.0
							 */
							do_action( 'woocommerce_account_content' );
						?>
					</div>
				</div>
			</div>

	</section>
</div>

