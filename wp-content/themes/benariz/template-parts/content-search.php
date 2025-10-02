<?php
/**
 * Template part for displaying results in search pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package benariz
 */

?>

<div class="col-lg-6 col-md-6 col-sm-12">
    <article class="single__blog" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="single__blog-wrapper">
			<div class="blog__img">
				<a href="<?php the_permalink(); ?>">
					<?php if (has_post_thumbnail()) : ?>
						<?php the_post_thumbnail('full', array('class' => 'img-fluid', 'alt' => esc_attr(get_the_title()))); ?>
					<?php else : ?>
						<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/default-image.png'); ?>" class="img-fluid" alt="<?php esc_attr_e('default image', 'benariz'); ?>">
					<?php endif; ?>
				</a>
			</div>
			<div class="blog__content">
				<div class="blog__author d-flex justify-content-between">
					<div class="blog__author-left">
						<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Vector.png'); ?>" alt="<?php esc_attr_e('blog-icon', 'benariz'); ?>">
						<a href="<?php echo esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))); ?>">
							<span><?php echo esc_html(get_the_date()); ?></span>
                        </a>
						<span class="ml-20"><?php echo esc_html(benariz_reading_time()); ?> <?php esc_html_e('min read', 'benariz'); ?></span>
					</div>
					<div class="blog__author-right">
						<img class="ml-10" src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/blog/blog-icon/Ellipse.png'); ?>" alt="<?php esc_attr_e('dot', 'benariz'); ?>">
						<a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
							<span><?php esc_html_e('By:', 'benariz'); ?> <?php echo esc_html(get_the_author()); ?></span>
                        </a>
					</div>
				</div>
				<div class="blog__heading">
					<a href="<?php the_permalink(); ?>">
						<h4><?php echo esc_html(get_the_title()); ?></h4>
					</a>
				</div>
				<div class="blog__content-bottom d-flex justify-content-between">
					<a href="<?php the_permalink(); ?>" class="read__more"><?php esc_html_e('Read More', 'benariz'); ?></a>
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
				</div>
			</div>
		</div>
    </article><!-- #post-<?php the_ID(); ?> -->
</div><!-- .col-lg-6 -->


