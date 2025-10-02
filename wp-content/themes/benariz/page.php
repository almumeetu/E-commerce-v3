<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 * Testing
 * @package benariz
 */

get_header();
$page_layout = get_post_meta(get_the_ID(), 'ts_benariz_page_layout', true);


// Set up the classes or styles based on the selected layout
if ($page_layout == 'full_width') {
    $body_class = 'full-width-layout';
	$side_bar_class ='no-side-bar-layout';
} elseif ($page_layout == 'left_sidebar') {
    $body_class = 'left-sidebar-layout';
	$side_bar_class ='';
} elseif ($page_layout == 'right_sidebar') {
    $body_class = 'right-sidebar-layout';
	$side_bar_class ='';
}elseif ($page_layout == 'default') {
    $body_class = 'default';
	$side_bar_class ='no-side-bar-layout';
}else {
    $body_class = 'default-layout'; 
}
?>
<div class="<?php echo (is_page() && !is_front_page()) ? (($page_layout=='default') ? "" : "container-fluid") : "" ?>">
	<div class="<?php echo esc_attr($body_class); ?> <?php echo esc_attr($page_layout!='full_width')? 'row':''?>">
		<div class="main-content-wrapper <?php echo (($page_layout!='full_width') ? ($page_layout=='default' ? "":"col-lg-8 col-xl-8") : "")?>">
			<main id="primary" class="site-main">
				<!-- Coming from theme settings -->	
				<?php global $benariz_option; 
				?> 	
				<!-- <h3 class="test-title"><?php echo esc_html($benariz_option['softzino_preloader_text']); ?></h3>
				<div class="sass">
				<h4 class="sass-title">Sass Title test</h4>
				</div> -->
				<?php
				while ( have_posts() ) :
					the_post();

					get_template_part( 'template-parts/content', 'page' );

					// If comments are open or we have at least one comment, load up the comment template.
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;

				endwhile; // End of the loop.
				?>

			</main><!-- #main -->
		</div>
		<div class="sidebar-wrapper <?php echo (esc_attr($page_layout!='full_width') ? ($page_layout=='default' ? "":"col-lg-4 col-xl-4") : "")?> <?php echo esc_attr($side_bar_class); ?>">
			<?php
				get_sidebar();
			?>
		</div>
	</div>
</div>

<?php
get_footer();




