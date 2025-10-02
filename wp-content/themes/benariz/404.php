<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package benariz
 */

 get_header();
 ?>
 
 <main id="primary" class="site-main">
			 <section class="error-404 not-found mt-120 mb-80">
				 <div class="container-md">
						 <div class="page-404-wrapper">
							 <div class="row">
								 <div class="col-xl-12 col-sm-offset-1  text-center">
									 <div class="four-zero-four-bg mb-40">
									 <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/404.png' ); ?>" />
									 </div>
									 <div class="title-404-content">
										 <h3 class="404-title">
											 <?php esc_html_e( 'Oops... Page Not Found!', 'benariz' ); ?>
										 </h3>
										 <p><?php esc_html_e( 'Sorry! This Page Is Not Available !', 'benariz' ); ?></p>
									   <a href="<?php echo esc_url(home_url());?>" class="main__btn"><?php _e( 'Go to Home', 'benariz' ); ?></a>
									 </div>
								 </div>
							 </div>
						 </div>
				 </div>
			 </section>
		 </main>
 <?php
 get_footer();
 