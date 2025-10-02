<?php
get_header(); 

// Get the selected page layout option
$page_layout = get_post_meta(get_the_ID(), 'ts_benariz_page_layout', true);

// Set up the classes or styles based on the selected layout
if ($page_layout == 'full_width') {
    $body_class = 'full-width-layout';
} elseif ($page_layout == 'left_sidebar') {
    $body_class = 'left-sidebar-layout';
} elseif ($page_layout == 'right_sidebar') {
    $body_class = 'right-sidebar-layout';
} else {
    $body_class = 'default-layout'; // Fallback
}

?>

<div class="page-wrapper <?php echo esc_attr($body_class); ?>">
    <div class="page-content">
        <h1><?php the_title(); ?></h1>
        <div class="content">
            <?php
            // The content of the page
            while (have_posts()) : the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </div>

    <?php
    // Conditionally display sidebars
    if ($page_layout == 'left_sidebar') {
        ?>
        <div class="left-sidebar">
            <?php dynamic_sidebar('left-sidebar'); ?>
        </div>
        <?php
    }

    if ($page_layout == 'right_sidebar') {
        ?>
        <div class="right-sidebar">
            <?php dynamic_sidebar('right-sidebar'); ?>
        </div>
        <?php
    }
    ?>
</div>

<?php
get_footer();
