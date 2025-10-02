<?php
/*
Template Name: Blog Page List View
*/
get_header();
benariz_display_breadcrumb();
global $benariz_option;
?>
<section class="blog__list">
   <div class="container-fluid">
      <div class="<?php echo esc_attr(($benariz_option['benariz_blog_layout'] ?? '') == "1-1-0" ? "row d-flex flex-row-reverse" : "row"); ?>">
         <div class="<?php echo esc_attr(($benariz_option['benariz_blog_layout'] ?? '') == "0-1-0" ? "col-xl-12 col-lg-12" : (($benariz_option['benariz_blog_layout'] ?? '') == "1-1-0" ? "col-xl-8 col-lg-8 col-md-12" : "col-xl-8 col-lg-8 col-md-12")); ?>">
            <div class="row list-post-blog">
            <?php
             $posts_per_page = get_option('posts_per_page');
             $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;          
             $args = array(
                'post_type' => 'post', 
                'posts_per_page' => $posts_per_page, 
                'paged' => $paged,  
             );
            $blog_posts = new WP_Query($args);
            if ($blog_posts->have_posts()) :
                while ($blog_posts->have_posts()) : $blog_posts->the_post();
            ?>
            <div class="blog__list-post col-xl-12 col-lg-12 col-md-6">
               <div class="row">
               <?php if(($benariz_option['benariz_blog_thumbnail'] ?? 0) == 1) : ?>
                  <div class="col-xl-4 col-lg-4">
                     <div class="blog__list-img">
                        <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => get_the_title())); ?>
                        <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default-img.png" class="img-fluid" alt="default image">
                        <?php endif; ?>
                     </div>
                  </div>
               <?php endif; ?>
                  <div class=" <?php echo esc_attr(($benariz_option['benariz_blog_thumbnail'] ?? 0) == 1 ? "col-xl-8 col-lg-8" : "col-xl-12 col-lg-12"); ?>">
                     <div class="blog__list-content">
                        <div class="blog__author">
                           <?php if(($benariz_option['benariz_blog_date'] ?? 0) == 1) : ?>
                              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Vector.png" alt="blog-icon">
                              <?php
                                 $date = new DateTime(get_the_date());
                                 $formattedDate = $date->format('d F, Y');
                              ?>
                              <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                                 <span><?php echo esc_html($formattedDate); ?></span>
                              </a>
                           <?php endif; ?>
                           <?php if(($benariz_option['benariz_blog_reading_time'] ?? 0) == 1) : ?>
                              <span class="ml-20"><?php echo esc_html(benariz_reading_time()); ?> <?php esc_html_e('min read', 'benariz'); ?></span>
                           <?php endif; ?>
                           <?php if(($benariz_option['benariz_blog_author'] ?? 0) == 1) : ?>
                              <img class="ml-20 mr-10" src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Ellipse.png"
                                 alt="dot">
                              <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                 <span><?php esc_html_e('By:', 'benariz'); ?> <?php echo esc_html(get_the_author_meta('display_name')); ?></span>
                              </a>
                           <?php endif; ?>
                        </div>
                        <div class="blog__heading">
                           <?php if(($benariz_option['benariz_blog_title'] ?? 0) == 1) : ?>
                              <a href="<?php echo esc_url(the_permalink()); ?>">
                                 <h4><?php esc_html(  the_title() ); ?></h4>
                              </a>
                           <?php endif; ?>
                        </div>
                        <?php if(($benariz_option['benariz_blog_excerpt'] ?? 0) == 1) : ?>
                           <?php echo esc_html(the_excerpt()); ?>
                        <?php endif; ?>
                        <div class="blog__content-bottom d-flex justify-content-between">
                        <?php if(($benariz_option['benariz_blog_read_more'] ?? 0) == 1) : ?>
                           <a href="<?php echo esc_url(the_permalink()); ?>" class="read__more">Read More</a>
                        <?php endif; ?>
                        <?php if(($benariz_option['benariz_blog_total_view'] ?? 0) == 1) : ?>
                           <div>
                              <a href=""><img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Vector@3x.png"
                                 alt="blog-icon">
                                 <?php
                                    $views = get_post_meta(get_the_ID(), 'views', true);
                                    if (!$views) {
                                       $views = 0;
                                       update_post_meta(get_the_ID(), 'views', $views);
                                    }
                                ?>
                              <span><?php echo esc_html($views); ?> Views</span></a>
                           </div>
                        <?php endif; ?>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endwhile; ?>
            <div class="col-12">
               <?php echo benariz_pagination($blog_posts); ?>
            </div>
            <?php else : ?>
            <p>No posts found.</p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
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