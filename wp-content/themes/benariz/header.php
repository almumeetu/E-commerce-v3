<?php
/**
 * Header file 
 */
global $benariz_option;
$header_layout_img = isset( $benariz_option['benariz_header_layout'] ) ? $benariz_option['benariz_header_layout'] : '';
$header_layout = '';

preg_match('/header_(.*?)\.(png|jpg)/', $header_layout_img, $matches);

if (isset($matches[1])) {
   $header_layout = $matches[1];
} else {
   $header_layout = 'v1';
}

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<div id="preloader">
    <div class="spinner"></div>
</div>

<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'benariz' ); ?></a>

   <?php
   if ($header_layout == 'v1') {
      get_template_part('templates/headers/header', 'v1'); 
   } elseif ($header_layout == 'v2') {
      get_template_part('templates/headers/header', 'v2');
   } elseif ($header_layout == 'v3') {
      get_template_part( 'templates/headers/header', 'v3' );
   } elseif ($header_layout == 'v4'){
      get_template_part( 'templates/headers/header', 'v4' );
   } elseif ($header_layout == 'v5'){
      get_template_part( 'templates/headers/header', 'v5' );
   } else {
      get_template_part( 'templates/headers/header', 'v6' );
   }
   
   $is_breadcrumb_enable = get_post_meta(get_the_ID(), 'ts_benariz_show_breadcrumb', true);
   if( $is_breadcrumb_enable ) {
      benariz_display_breadcrumb();
   }

   ?>
   <!-- Toast message Area -->
   <div id="toast__message-area">
   </div>