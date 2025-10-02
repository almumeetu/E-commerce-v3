<?php
/*
Template Name: Blog Page
*/

get_header();
global $benariz_option;
?>
<section class="blog__grid">
    <div class="container-fluid">
        <div class="<?php echo esc_attr(($benariz_option['benariz_blog_layout'] ?? '') == "1-1-0" ? "row d-flex flex-row-reverse" : "row"); ?>">
            <div class="<?php echo esc_attr(($benariz_option['benariz_blog_layout'] ?? '') == "0-1-0" ? "col-xl-12 col-lg-12" : (($benariz_option['benariz_blog_layout'] ?? '') == "1-1-0" ? "col-xl-8 col-lg-8" : "col-xl-8 col-lg-8")); ?>">
                <div class="blog__grid-left">
                    <div class="row">
                        <?php
                        $paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;
                        $args = array(
                            'post_type' => 'post', 
                            'posts_per_page' => get_option('posts_per_page'), 
                            'paged' => $paged,  
                        );
                        $blog_posts = new WP_Query($args);
                        // Loop through the posts
                        if ($blog_posts->have_posts()) :
                            while ($blog_posts->have_posts()) : $blog_posts->the_post(); 
                            ?>
                                <div class="<?php echo esc_attr(($benariz_option['benariz_blog_columns'] ?? 2) == 1 ? "col-xl-12 col-lg-12 col-md-12 col-sm-12" : (($benariz_option['benariz_blog_columns'] ?? 2) == 3 ? "col-xl-4 col-lg-4 col-md-4 col-sm-12" : "col-xl-6 col-lg-6 col-md-6 col-sm-12")); ?>">
                                    <article class="single__blog">
                                        <div class="single__blog-wrapper">
                                            <div class="blog__img">
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php if (has_post_thumbnail()) : ?>
                                                        <?php if(($benariz_option['benariz_blog_thumbnail'] ?? 1) == 1) : ?>
                                                            <?php the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => esc_attr(get_the_title()))); ?>
                                                        <?php endif; ?>
                                                    <?php else : ?>
                                                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/default-image.png'); ?>" class="img-fluid" alt="<?php esc_attr_e('default image', 'benariz'); ?>">
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                            <div class="blog__content">
                                                <div class="blog__author d-flex justify-content-between">
                                                    <div class="blog__author-left">
                                                        <?php if(($benariz_option['benariz_blog_date'] ?? 1) == 1) : ?>
                                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector.png'); ?>" alt="<?php esc_attr_e('blog-icon', 'benariz'); ?>">
                                                            <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                                                                <span><?php echo esc_html(get_the_date()); ?></span>
                                                            </a>
                                                        <?php endif; ?>
                                                        <?php if(($benariz_option['benariz_blog_reading_time'] ?? 1) == 1) : ?>
                                                            <span class="ml-20"><?php echo esc_html(benariz_reading_time()); ?> <?php esc_html_e('min read', 'benariz'); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="blog__author-right">
                                                    <?php if(($benariz_option['benariz_blog_author'] ?? 1) == 1) : ?>
                                                        <img class="ml-10" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Ellipse.png'); ?>" alt="<?php esc_attr_e('dot', 'benariz'); ?>">
                                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                                            <span><?php esc_html_e('By:', 'benariz'); ?> <?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                                                        </a>
                                                    <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="blog__heading">
                                                <?php if(($benariz_option['benariz_blog_title'] ?? 1) == 1) : ?>
                                                    <a href="<?php the_permalink(); ?>">
                                                        <h4><?php echo esc_html(get_the_title()); ?></h4>
                                                    </a>
                                                <?php endif; ?>
                                                </div>
                                                <div class="benariz__blog-excerpt">
                                                    <?php if(($benariz_option['benariz_blog_excerpt'] ?? 1) == 1) : ?>
                                                        <?php echo esc_html(the_excerpt()); ?>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="blog__content-bottom d-flex justify-content-between">
                                                    <?php if(($benariz_option['benariz_blog_read_more'] ?? 1) == 1) : ?>
                                                        <a href="<?php the_permalink(); ?>" class="read__more"><?php esc_html_e('Read More', 'benariz'); ?></a>
                                                    <?php endif; ?>
                                                    <?php if(($benariz_option['benariz_blog_total_view'] ?? 1) == 1) : ?>
                                                        <div>
                                                            <a href="#">
                                                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector@3x.png'); ?>" alt="<?php esc_attr_e('blog-icon', 'benariz'); ?>">
                                                                <?php
                                                                $views = get_post_meta(get_the_ID(), 'views', true);
                                                                if (!$views) {
                                                                    $views = 0;
                                                                    update_post_meta(get_the_ID(), 'views', absint($views));
                                                                }
                                                                ?>
                                                                <span><?php echo esc_html($views); ?> <?php esc_html_e('Views', 'benariz'); ?></span>
                                                            </a>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            <?php endwhile; ?>
                            <div class="col-12">
                                <?php echo benariz_pagination($blog_posts); ?>
                            </div>
                        <?php else : ?>
                            <p><?php esc_html_e('No posts found.', 'benariz'); ?></p>
                        <?php endif; ?>
                        <?php wp_reset_postdata(); ?>
                    </div>
                </div>
            </div>
            <div class="<?php echo esc_attr(($benariz_option['benariz_blog_layout'] ?? '') == "0-1-0" ? "col-xl-12 col-lg-12" : (($benariz_option['benariz_blog_layout'] ?? '') == "1-1-0" ? "col-xl-4 col-lg-4" : "col-xl-4 col-lg-4")); ?>">
                <div class="filter__sidebar-area">
                    <?php 
                    if (($benariz_option['benariz_blog_layout'] ?? '') === "1-1-0") {
                        if (is_active_sidebar($benariz_option['benariz_blog_left_sidebar'] ?? '')) {
                            dynamic_sidebar(esc_attr($benariz_option['benariz_blog_left_sidebar'] ?? ''));
                        }
                    } else {
                        if (is_active_sidebar($benariz_option['benariz_blog_right_sidebar'] ?? '')) {
                            dynamic_sidebar(esc_attr($benariz_option['benariz_blog_right_sidebar'] ?? ''));
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>
