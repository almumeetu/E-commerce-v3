<?php
get_header();
global $benariz_option;
?>
<div class="single_product_breadcrumb_wrap" style="background: url('<?php echo get_template_directory_uri()?>/assets/img/shop-page/Catagory Background Banner.png');">
   <?php
      benariz_display_breadcrumb();
   ?>
</div>
<section class="blog__details">
   <div class="container-fluid">
      <div class="<?php echo esc_attr(($benariz_option['benariz_blog_details_layout'] ?? '') == "1-1-0" ? "row d-flex flex-row-reverse" : "row"); ?>">
        <?php 
          if (have_posts()) :
            while (have_posts()) : the_post();
        ?>
         <div class="<?php echo esc_attr(($benariz_option['benariz_blog_details_layout'] ?? 0) == "0-1-0" ? "col-xl-12 col-lg-12" : (($benariz_option['benariz_blog_details_layout'] ?? 0) == "1-1-0" ? "col-xl-8 col-lg-8" : "col-xl-8 col-lg-8")); ?>">
            <article class="single__post">
               <div class="post__image">
                  <?php if (has_post_thumbnail()) : ?>
                     <?php if(($benariz_option['benariz_blog_details_thumbnail'] ?? 0) == 1) : ?>
                        <?php the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => get_the_title())); ?>
                     <?php endif; ?>
                  <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default-img.png" class="img-fluid" alt="default image">
                  <?php endif; ?>
               </div>
               <div class="blog__author d-flex justify-content-between">
                  <div class="blog__author-left">
                     <?php
                        $date = new DateTime(get_the_date());
                        $formattedDate = $date->format('d F, Y');
                     ?>
                     <?php if(($benariz_option['benariz_blog_details_date'] ?? 0) == 1) : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Vector.png" alt="blog-icon">
                        <a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
                           <span><?php echo esc_html($formattedDate);?></span>
                        </a>
                     <?php endif; ?>
                     <?php if(($benariz_option['benariz_blog_details_reading_time'] ?? 0) == 1) : ?>
                        <span class="ml-20"><?php echo esc_html(benariz_reading_time()); ?> <?php esc_html_e('min read', 'benariz'); ?></span>
                     <?php endif; ?>
                     <?php if(($benariz_option['benariz_blog_details_author'] ?? 0) == 1) : ?>
                        <img class="ml-20 mr-10" src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Ellipse.png" alt="dot">
                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                           <span><?php esc_html_e('By:', 'benariz'); ?> <?php echo esc_html(get_the_author()); ?></span>
                        </a>
                     <?php endif; ?>
                  </div>
                  <?php if(($benariz_option['benariz_blog_details_total_views'] ?? 0) == 1) : ?>
                     <div class="blog__author-right">
                        <a href="#"><img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Vector@3x.png" alt="blog-icon">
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
               <div class="blog__heading">
               <?php if(($benariz_option['benariz_blog_details_title'] ?? 0) == 1) : ?>
                        <a href="">
                           <h3><?php esc_html(  the_title() ); ?></h3>
                        </a>
               <?php endif; ?>
               </div>
               <div class="blog__post-content">
               <?php if(($benariz_option['benariz_blog_details_content'] ?? 0) == 1) : ?>
                  <?php the_content(); ?>
               <?php endif; ?>
               </div>
            </article>
            <?php
               $tags = get_the_tags();
            ?>
            <div class="tag__share d-flex justify-content-between">
               <?php if($tags){ ?>
                  <?php if(($benariz_option['benariz_blog_details_tags'] ?? 0) == 1) : ?>
                     <div class="blog__tags-content">
                        <label> Related Tags:</label>
                        <?php foreach($tags as $tag){ ?>
                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"><?php echo esc_html( $tag->name ); ?></a>
                        <?php } ?>
                     </div>
                  <?php endif; ?>
               <?php } ?>
               <?php if(($benariz_option['benariz_blog_details_sharing'] ?? 0) == 1) : ?>
                 <?php echo do_shortcode('[nt_social_share]'); ?>
               <?php endif; ?>
            </div>
            <?php if(($benariz_option['benariz_blog_details_author_box'] ?? 0) == 1) : ?>
               <div class="top__review">
                  <div class="d-flex author-area justify-content-start">
                     <?php
                     $author_name = get_the_author();
                     $author_id = get_the_author_meta('ID'); 
                     $author_bio = get_the_author_meta('description', $author_id);
                     ?>
                     <div class="avatar-wrapper">
                        <div>
                           <div class="reviewer__img">
                              <?php echo get_avatar($author_id, 100); ?>
                           </div>
                        </div>
                     </div>
                     <div class="content-wraper">
                        <div class="reviewer__content">
                           <div class="reviewer__content-top">
                              <h5><?php echo esc_html($author_name); ?></h5>
                              <div class="p__social-icon">
                                 <nav>
                                    <ul>
                                       <li><a href="#"><i class="ri-facebook-circle-fill"></i></a></li>
                                       <li><a href="#"><i class="ri-instagram-line"></i></a></li>
                                       <li><a href="#"><i class="ri-linkedin-box-fill"></i></a></li>
                                       <li><a href="#"><i class="ri-pinterest-fill"></i></a></li>
                                    </ul>
                                 </nav>
                              </div>
                           </div>
                           <p><?php echo esc_html( $author_bio ); ?></p>
                        </div>
                     </div>
                  </div>
               </div>
            <?php endif; ?>
            <?php if(($benariz_option['benariz_blog_details_navigation'] ?? 0) == 1) : ?>
               <div class="blog__post-btn">
                  <?php
                  $prev_post = get_next_post();
                  $next_post = get_previous_post();
                  ?>
                  <div class="row">
                     <div class="col-3">
                        <?php if($prev_post): ?>
                        <div class="post__btn-left left-post">
                           <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>"><i class="ri-arrow-left-line"></i></a>
                           <span>Previous Post</span>
                        </div>
                        <?php else:{ ?>
                           <div class="post__btn-left post__btn-last left-post">
                              <a><i class="ri-arrow-left-line"></i></a>
                              <span>Last Post</span>
                           </div>
                        <?php }endif; ?>
                     </div>
                     <div class="col-6 btn-line">
                        <div class="post__btn-line"></div>
                     </div>
                     <div class="col-3">
                        <?php if($next_post): ?>
                        <div class="post__btn-left post__btn-right">
                           <span>Next Post</span>
                           <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>"><i class="ri-arrow-right-line"></i></a>
                        </div>
                        <?php else: ?>
                           <div class="post__btn-left post__btn-right post__btn-last">
                              <span>Last Post</span>
                              <a><i class="ri-arrow-right-line"></i></a>
                           </div>
                        <?php endif; ?>
                     </div>
                  </div>
               </div>
            <?php endif; ?>
            <!-- comment section  -->
            <div class="blog__comment">
               <?php if(($benariz_option['benariz_blog_details_comment'] ?? 0) == 1) : ?>
                     <?php
                        if (comments_open() || get_comments_number()) :
                           comments_template();
                        endif;
                     ?>
               <?php endif; ?>
            </div>
         </div>
         <?php endwhile; ?>
         <?php else : ?>
         <p><?php _e('Sorry, no posts matched your criteria.', 'benariz'); ?></p>
         <?php endif; ?>
         <div class="<?php echo esc_attr(($benariz_option['benariz_blog_details_layout'] ?? '') == "0-1-0" ? "d-none" : (($benariz_option['benariz_blog_details_layout'] ?? 0) == "1-1-0" ? "col-xl-4 col-lg-4" : "col-xl-4 col-lg-4")); ?>">
            <div class="filter__sidebar-area">
               <?php 
               if (($benariz_option['benariz_blog_details_layout'] ?? '') === "1-1-0") {
                  if (is_active_sidebar($benariz_option['benariz_blog_details_left_sidebar'] ?? '')) {
                        dynamic_sidebar(esc_attr($benariz_option['benariz_blog_details_left_sidebar'] ?? ''));
                  }
               } else {
                  if (is_active_sidebar($benariz_option['benariz_blog_details_right_sidebar'] ?? '')) {
                        dynamic_sidebar(esc_attr($benariz_option['benariz_blog_details_right_sidebar'] ?? ''));
                  }
               }
               ?>
            </div>
         </div>
      </div>
   </div>
</section>
<?php
get_footer();