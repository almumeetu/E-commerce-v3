<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package benariz
 */

get_header();
benariz_display_breadcrumb();
?>

<main id="primary" class="site-main">
<section class="search__results blog__grid">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <?php if ( have_posts() ) : ?>
                    <div class="row">
                        <?php
                        /* Start the Loop */
                        while ( have_posts() ) :
                            the_post();
                            get_template_part( 'template-parts/content', 'search' );

                        endwhile;
                        ?>
                    </div><!-- .row -->
                    
                    <?php echo benariz_pagination(); ?>

                <?php else : ?>

                    <?php get_template_part( 'template-parts/content', 'none' ); ?>

                <?php endif; ?>
            </div><!-- .col-lg-8 -->

            <div class="col-lg-4">
                <div class="filter__sidebar-area">
                    <?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
                        <?php dynamic_sidebar( 'blog-sidebar' ); ?>
                    <?php endif; ?>
                </div><!-- .filter__sidebar-area -->
            </div><!-- .col-lg-4 -->
        </div><!-- .row -->
    </div><!-- .container -->
</section>
</main><!-- #main -->


<?php
get_footer();
