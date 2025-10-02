<?php
if( post_password_required() ){
    return;
}
?>
<div id="comments" class="comments-area blog__details">
	<div class="blog__comment">
		<?php if ( have_comments() ) : ?>
			<header class="heading-wrapper comments-title">
				<h4 class="heading-title">
				<?php
					echo '<span>' . get_comments_number() . '</span>';
					echo _n('Comment', 'Comments ', get_comments_number(), 'benariz');
				?>
				</h4>
			</header>
			<ol class="commentlist">
				<?php wp_list_comments( array( 'callback' => 'benariz_list_comments', 'style' => 'ol' ) ); ?>
				<div class="row justify-content-end">
					<div class="col-lg-9 col-sm-11 col-xl-4">
						<div class="top__review-btn">
							<div id="seeLessComment" class="view__btn see__btn">
								See Less
							</div>
							<div id="loadMoreComment" class="view__btn">
								Load More
							</div>
						</div>
					</div>
				</div>
			</ol>
			<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<nav id="comment-nav-below" class="navigation" role="navigation">
				<div class="nav-previous"><?php previous_comments_link( esc_html__( 'Older Comments', 'benariz' ) ); ?></div>
				<div class="nav-next"><?php next_comments_link( esc_html__( 'Newer Comments', 'benariz' ) ); ?></div>
			</nav>
			<?php endif; ?>
			<?php
			if ( ! comments_open() && get_comments_number() ) : ?>
				<p class="nocomments"><?php esc_html_e( 'Comments are closed.' , 'benariz' ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<div class="post__review-content">
		<?php benariz_comment_form(); ?>
	</div>
</div>
