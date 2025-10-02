<?php
/**
 * Login Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/form-login.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

global $reset_status;
global $user_reset_email;
global $benariz_option;

$login_heading = esc_html($benariz_option['benariz_acc_login_heading'] ?? 'Welcome Back!');
$login_text = esc_html($benariz_option['benariz_acc_login_text'] ?? 'We’re excited to welcome you to our online shop. Your arrival marks something great.');
$login_placeholder = $benariz_option['benariz_acc_login_placeholder'] ?? esc_html__('E-mail/ Username', 'benariz');
$login_pass_placeholder = $benariz_option['benariz_acc_login_pass_placeholder'] ?? esc_html__('Password', 'benariz');
$lost_password_text = esc_html($benariz_option['benariz_acc_login_lost_pass'] ?? __('Lost Your Password?', 'benariz'));
$remember_me_text = esc_html($benariz_option['benariz_acc_login_remember'] ?? esc_html_e( 'Remember me', 'benariz' ));
$login_button_text = esc_html($benariz_option['benariz_acc_login_btn'] ?? esc_html_e( 'Log in', 'benariz' ));
$login_error_message_text = $benariz_option['benariz_acc_login_error_message'] ?? esc_html_e( 'Error: Incorrect username or password. Please try again.', 'benariz' );

$register_heading = esc_html($benariz_option['benariz_acc_register_heading'] ?? 'Create an Account');
$register_text = $benariz_option['benariz_acc_register_text'] ?? 'Your personal data will be used to support your experience throughout this website <a href="#">privacy policy</a>';
$register_user_placeholder = $benariz_option['benariz_acc_register_user_placeholder'] ?? esc_html__('Username', 'benariz');
$register_email_placeholder = $benariz_option['benariz_acc_register_email_placeholder'] ?? esc_html__('E-mail Address', 'benariz');
$register_pass_placeholder = $benariz_option['benariz_acc_register_pass_placeholder'] ?? esc_html__('Password', 'benariz');
$privacy_policy_text = esc_html($benariz_option['benariz_acc_register_policy'] ?? esc_html_e( 'I accept the Terms/ privacy policy.', 'benariz' ));
$register_button_text = esc_html($benariz_option['benariz_acc_register_btn'] ?? esc_html_e( 'Register', 'benariz' ));

$reset_heading = esc_html($benariz_option['benariz_acc_reset_heading'] ?? 'Reset Your Password');
$reset_text = $benariz_option['benariz_acc_reset_text'] ?? 'Lost your password? Please enter your email address. You will receive a link to create a new password via email.';
$reset_email_placeholder = $benariz_option['benariz_acc_reset_user_placeholder'] ?? esc_html__('E-mail Address', 'benariz');
$reset_button_text = esc_html($benariz_option['benariz_acc_reset_btn'] ?? esc_html_e( 'Reset Password', 'benariz' ));
$reset_error_message_text = $benariz_option['benariz_acc_reset_error_message'] ?? esc_html_e( 'Error: Please Provide Correct Email Address', 'benariz' );




?>

<section class="login__register-wrap">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-md-6 col-sm-12 p-0 login__left-area">
				<div class="login__image">
				  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/login-register.png" class="img-fluid" alt="Login Register Image" />
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-sm-12 p-0 login__right-area">
				<div class="form__wrapper">
					<div class="login__register-buttons">
						<button id="loginBtn" class="btn login__button active"><span>Login</span></button>
						<button id="registerBtn" class="btn register__button"><span>Register</span></button>
					</div>
					<!-- Login Form -->
					<div id="loginForm" class="login__form" data-status="<?php echo esc_attr($reset_status); ?>">
						<div class="form__field">
							<div class="logo">
								<?php
								if (function_exists('the_custom_logo')) {
									the_custom_logo();
								} else {
									// Fallback: You can add an image as a default logo or the site title if no logo is set
									echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
									bloginfo('name');
									echo '</a>';
								}
								?>
							</div>
							<h4 class="main-title"><?php echo esc_html($login_heading); ?></h4>
							<p class="sub-title"><?php echo nl2br(esc_html($login_text)); ?></p>
							<!-- Check for any error messages -->
							<?php if ( isset( $_GET['login'] ) && $_GET['login'] === 'failed' ) : ?>
								<div class="error__message">
									<p class="reset__error-message"><?php echo esc_html($login_error_message_text); ?></p>
								</div>
							<?php endif; ?>
							<form class="woocommerce-form woocommerce-form-login login" method="post">

								<?php do_action( 'woocommerce_login_form_start' ); ?>

								<p class="form__input-field woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
									<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" placeholder="<?php echo esc_attr( $login_placeholder ); ?>" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" /><?php // @codingStandardsIgnoreLine ?>
								</p>
								<p class="form__input-field woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
									<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" placeholder="<?php echo esc_attr( $login_pass_placeholder ); ?>" autocomplete="current-password" />
									<span class="password__show-icon"><i class="ri-eye-off-fill" id="togglePassword" style="" aria-hidden="true"></i></span>
								</p>

								<?php do_action( 'woocommerce_login_form' ); ?>
								<p class="form-row form-row-wide">
									<label class="form__remember-me woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
										<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php echo esc_html($remember_me_text); ?></span>
									</label>
									<button id="resetPasswordBtn" class="lost__password"><?php echo esc_html($lost_password_text); ?></button>
								</p>
								<div class="login__register-submit">
									<p class="form-row form-row-wide">
									<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
									<button type="submit" class="explore__btn woocommerce-button button woocommerce-form-login__submit<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="login" value="<?php esc_attr_e( 'Log in', 'benariz' ); ?>"><?php echo esc_html($login_button_text ); ?></button>
									</p>
								</div>
								<?php do_action( 'woocommerce_login_form_end' ); ?>

							</form>
						</div>
					</div>
					<!-- Reset Message - Display only after submission -->
					
					<!-- Registration Form -->
					<div id="registerForm" class="register__form">
					    <div class="form__field">
							<div class="logo">
								<?php
								if (function_exists('the_custom_logo')) {
									the_custom_logo();
								} else {
									// Fallback: You can add an image as a default logo or the site title if no logo is set
									echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
									bloginfo('name');
									echo '</a>';
								}
								?>
							</div>
							<h4 class="main-title"><?php echo esc_html($register_heading); ?></h4>
							<p class="sub-title"><?php echo wp_kses( $register_text, array( 'a' => array( 'href' => array() ) ) ); ?></p>
							<form method="post" id="registration_form">
								<p class="form__input-field">
									<input type="text" name="user_login" id="user_login" placeholder="<?php echo esc_attr( $register_user_placeholder); ?>" required />
								</p>
								<p class="form__input-field">
									<input type="email" name="user_email" id="user_email" placeholder="<?php echo esc_attr( $register_email_placeholder ); ?>" required />
								</p>
								<p class="form__input-field">
									<input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="user_password" id="user_password" placeholder="<?php echo esc_attr( $register_pass_placeholder ); ?>" required />
									<span class="password__show-icon"><i class="ri-eye-off-fill" id="togglePasswordRegister" style="" aria-hidden="true"></i></span>
								</p>
								<p class="form-row form-row-wide">
									<label class="form__remember-me woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
										<input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" id="rememberme2" value="forever" /> <span><?php echo esc_html($privacy_policy_text); ?></span>
									</label>
									
								</p>
								<div class="login__register-submit">
									<p class="form-row form-row-wide">
									<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
									<button type="submit" class="explore__btn woocommerce-button button woocommerce-form-register__submit<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="register" value="<?php esc_attr_e( 'Register', 'benariz' ); ?>"> <?php echo esc_html($register_button_text); ?> </button>
									</p>
								</div>
							</form>
						</div>
					</div>
					<!-- Reset Password Form -->
					<div id="resetPasswordForm" class="reset__password-form">
					    <div class="form__field">
							<div class="logo">
								<?php
								if (function_exists('the_custom_logo')) {
									the_custom_logo();
								} else {
									// Fallback: You can add an image as a default logo or the site title if no logo is set
									echo '<a href="' . esc_url(home_url('/')) . '" class="navbar-brand">';
									bloginfo('name');
									echo '</a>';
								}
								?>
							</div>
							<h4 class="main-title"><?php echo esc_html($reset_heading); ?></h4>
							<p class="sub-title"><?php echo esc_html($reset_text); ?></p>
							
							<!-- Reset Message - Display only after submission -->
							<div id="resetMessage" class="reset__message">
								<?php 
								if($reset_status === 'success') {
									?>
									<p class="reset__success-message">A password reset link has been sent to <?php echo esc_attr($user_reset_email); ?></p>
									<?php
								} else {
									?>
									<p class="reset__error-message"><?php echo esc_html($reset_error_message_text); ?></p>
									<?php
								}
								?>
							</div>

							<form method="post" id="reset_password_form">
								<p class="form__input-field">
									<input type="email" name="reset_email" id="reset_email" placeholder="<?php echo esc_attr( $reset_email_placeholder ); ?>" required />
								</p>
								<div class="login__register-submit">
									<!-- <p>
										<input type="submit explore__btn" name="reset_password" value="Submit" />
									</p> -->
									<p class="form-row form-row-wide">
										<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>
										<button id="reset__password-button" type="submit" class="reset__password-button explore__btn woocommerce-button button <?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="reset_password" value="<?php esc_attr_e( 'Reset Password', 'benariz' ); ?>"><?php echo esc_html($reset_button_text); ?></button>
									</p>
								</div>
							</form>
					</div>
				</div>
			</div> <!-- end col-lg-6 right area -->
		</div> <!-- end main row -->
	</div>

</section>

