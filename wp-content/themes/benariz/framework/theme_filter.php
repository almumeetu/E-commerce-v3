<?php
/*** Comment ***/
function benariz_list_comments( $comment, $args, $depth ){
    switch ( $comment->comment_type ) :
        case '' :
        case 'comment' :
    ?>
    <li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
        <div class="blog__commentlist" style="margin-left: <?php echo esc_attr( $depth * 30 ) . 'px'; ?>">
            <div id="comment-<?php comment_ID(); ?>"  class="comment-wrapper pt-30">
                <div class="d-flex">
                    <div class="reviewer-wrapper">
                        <div class="avatar reviewer__img">
                            <?php echo get_avatar( $comment, 64, 'mystery' ); ?>
                        </div>
                    </div>
                    <div class="review-wrapper">
                        <div class="reviewer__content">
                            <div class="comment-detail reviewer__content-top">
                                <?php if ( $comment->comment_approved == '0' ) : ?>
                                <em class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'benariz' ); ?></em>
                                <?php endif; ?>
                                <div class="comment-meta-actions">
                                    <div class="comment-meta reviewer__content-top">
                                        <span class="author">
                                            <?php echo sprintf( '<h5><a href="%1$s" rel="external nofollow" class="url">%2$s</a></h5>', get_comment_author_url(), get_comment_author() ); ?>
                                        </span>
                                        <?php
                                            $date = new DateTime(get_comment_date());
                                            $commentDate = $date->format('d F, Y');
                                        ?>
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/blog-icon/Vector.png" alt="blog-icon">
                                        <span class="date-time"><?php echo esc_html($commentDate); ?></span>
                                        <div class="comment-text"><?php comment_text(); ?></div>
                                    </div>
                                    <div class="comment-actions">
                                        <div class="blog__comment-reply">
                                            <?php if( is_user_logged_in() ): ?>
                                            <span class="edit"><?php edit_comment_link( esc_html__( 'Edit', 'benariz' ), '' ); ?></span>
                                            <?php endif;?>
                                            <span class="reply"><?php comment_reply_link( array_merge( $args, array( 'add_below' => 'comment', 'depth' => $depth, 'max_depth' => $args['max_depth'], 'respond_id' => 'comment-wrapper' ) ) ); ?></span>
                                        </div>
                                        <div class="p__triangle p-absolute"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    <?php
            break;
        case 'pingback'  :
        case 'trackback' :
    ?>

    <li class="post pingback">
        <p><?php esc_html_e( 'Pingback:', 'benariz' ); ?> <?php comment_author_link(); ?><?php edit_comment_link( esc_html__( '(Edit)', 'benariz' ), ' ' ); ?></p>
    <?php
            break;
    endswitch;
}

function benariz_comment_form( $args = array(), $post_id = null ){

    global $user_identity;
    if( null === $post_id ){
        $post_id = get_the_ID();
    }
    $allowed_html = array(
        'div'   => array( 'class' => array() )
        ,'p'    => array( 'class' => array() )
        ,'span' => array( 'class' => array() )
        ,'a'    => array( 'href' => array(), 'title' => array(), 'rel' => array() )
    );
    $commenter = wp_get_current_commenter();
    $req = get_option( 'require_name_email' );
    $aria_req = ( $req ? " aria-required='true'" : '' );
    $comment_author = '';
    $comment_author_email = '';
    $comment_checkbox_value='';
    extract(array_filter(array(
        'comment_author'        =>  esc_attr($commenter['comment_author'])
        ,'comment_author_email' =>  esc_attr($commenter['comment_author_email'])
    )), EXTR_OVERWRITE);
    $fields =  array(
        'author'    => '<div class="input-wrapper"><p class="author"><input id="author" placeholder="Your Name*" class="input-text form-control" name="author" type="text" value="'. $comment_author .'" size="30"' . $aria_req . ' />' . '</p>'
        ,'email'    => '<p><input id="email" placeholder="Your E-mail*" class="input-text form-control" name="email" type="email" value="'. $comment_author_email .'" size="30"' . $aria_req . '/>' . '</p></div>'
        ,'checkbox'    => '<div class="form-check"><input id="checkbox" class="input-text form-check-input" name="checkbox" type="checkbox" value="'. $comment_checkbox_value .'" size="30"' . $aria_req . '/><label class="form-check-label" for="checkbox">Save my name, email, and website in this browser for the next time I comment'.'</label>'. '</div>'
    );
    $required_text = sprintf( ' ' . wp_kses( __('Required fields are marked %s','benariz'), $allowed_html ), '<span class="required">*</span>' );
    $defaults = array(
        'fields'                => apply_filters( 'comment_form_default_fields', $fields )
        ,'fields_before'        => '<div class="info-wrapper p__name-email">'
        ,'fields_after'         => '</div>'
        ,'comment_field'        => '<div class="message-wrapper"><p><label for="comment">' .esc_html__('Comment*', 'benariz'). '</label><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea></p></div>'
        ,'must_log_in'          => '<p class="must-log-in">' .  sprintf( __( 'You must be <a href="%s">logged in</a> to post a comment.', 'benariz' ), wp_login_url( apply_filters( 'the_permalink', get_permalink( $post_id ) ) ) ) . '</p>'
        ,'logged_in_as'         => '<p class="logged-in-as">' . sprintf( __( 'Logged in as <a href="%1$s">%2$s</a>. <a href="%3$s" title="Log out of this account">Log out?</a>', 'benariz' ), admin_url( 'profile.php' ), $user_identity, wp_logout_url( apply_filters( 'the_permalink', get_permalink( $post_id ) ) ) ) . '</p>'
        ,'comment_notes_before' => '<div class="modal__note"><label>Note: </label><span>'. esc_html__( 'Your email address will not be published. Required fields are marked *', 'benariz' ) . '</span></div>'
        ,'comment_notes_after'  => ''
        ,'id_form'              => 'commentform'
        ,'id_submit'            => 'submit'
        ,'title_reply'          => esc_html__( 'Write A Review', 'benariz' )
        ,'title_reply_to'       => esc_html__( 'Write a Reply to %s', 'benariz')
        ,'cancel_reply_link'    => esc_html__( 'Cancel reply', 'benariz' )
        ,'label_submit'         => esc_html__( 'Post comment', 'benariz' )
    );
    $args = wp_parse_args( $args, apply_filters( 'comment_form_defaults', $defaults ) );
    ?>
        <?php if ( comments_open() ) : ?>
            <?php do_action( 'comment_form_before' ); ?>
            <section id="comment-wrapper">
                <header class="heading-wrapper">
                    <h4 id="reply-title" class="heading-title"><?php comment_form_title( $args['title_reply'], $args['title_reply_to'] ); ?> <small><?php cancel_comment_reply_link( $args['cancel_reply_link'] ); ?></small></h4>
                    <?php
                        if ( ! is_user_logged_in() ) {
                            echo wp_kses($args['comment_notes_before'], $allowed_html);
                        }
                    ?>
                </header>
                <?php
                    if( get_option( 'comment_registration' ) && !is_user_logged_in() ):
                        echo wp_kses($args['must_log_in'], $allowed_html);
                        do_action( 'comment_form_must_log_in_after' );
                    else:
                ?>
                    <form action="<?php echo site_url( '/wp-comments-post.php' ); ?>" method="post" id="<?php echo esc_attr( $args['id_form'] ); ?>">
                        <?php
                            do_action( 'comment_form_top' );
                            if ( is_user_logged_in() ){
                                echo wp_kses( apply_filters( 'comment_form_logged_in', $args['logged_in_as'], $commenter, $user_identity ), $allowed_html );
                                do_action( 'comment_form_logged_in_after', $commenter, $user_identity );
                            }
                            echo apply_filters( 'comment_form_field_comment', $args['comment_field'] );
                            if ( !is_user_logged_in() ) {
                                echo wp_kses($args['fields_before'], $allowed_html);
                                do_action( 'comment_form_before_fields' );
                                foreach ( (array) $args['fields'] as $name => $field ) {
                                    echo apply_filters( "comment_form_field_{$name}", $field ) . "\n";
                                }
                                echo wp_kses($args['fields_after'], $allowed_html);
                            }
                            echo wp_kses($args['comment_notes_after'], $allowed_html);
                            if ( !is_user_logged_in() ){
                                do_action( 'comment_form_after_fields' );
                            }
                        ?>
                        <p class="form-submit">
                            <button class=" explore__btn button button-2" type="submit" id="<?php echo esc_attr( $args['id_submit'] ); ?>"><?php echo esc_html( $args['label_submit'] ); ?></button>
                            <?php comment_id_fields( $post_id ); ?>
                        </p>
                        <?php do_action( 'comment_form', $post_id ); ?>
                    </form>
                <?php endif; ?>
            </section>
            <?php do_action( 'comment_form_after' ); ?>
        <?php else : ?>
            <?php do_action( 'comment_form_comments_closed' ); ?>
        <?php endif; ?>
<?php
}