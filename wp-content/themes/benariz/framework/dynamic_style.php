<?php
function benariz_add_dynamic_css() {
    global $benariz_option; // Ensure you have access to the global Redux options

    // Retrieve the footer background color from Redux options
    $footer_background_color = ! empty( $benariz_option['ts_footer_background_color']['color'] ) ? $benariz_option['ts_footer_background_color']['color'] : '#36458d'; // Default color

    // Define the custom CSS
    // $custom_css = "
    //     .esoft-footer-container {
    //         --ts-footer-bg: {$footer_background_color};
    //         background: var(--ts-footer-bg);
    //     }
    // ";

    // Add the inline style
   // wp_add_inline_style( 'benariz-main-style', $custom_css );
   global $post;
    if (is_page() && !is_front_page() || is_post_type_archive('product') || is_tax('product_cat') || is_shop() || is_archive() || is_search()) {

        // Retrieve the breadcrumb settings from custom fields
        if (is_shop() || is_tax('product_cat')) {
            $shop_page_id = wc_get_page_id('shop');
            $post_id = $shop_page_id; 
        } elseif (is_page() && !is_front_page()) {
            $post_id = $post->ID; 
        } elseif (is_singular('product')) {
            $post_id = $post->ID; 
        } elseif (is_search() && isset($post)) {
            $post_id = $post->ID; 
        } else {
            $post_id = 0; 
        }
        $breadcrumb_bg_color = get_post_meta($post_id, 'ts_benariz_bg_color_breadcrumbs', true);
        $breadcrumb_color = get_post_meta($post_id, 'ts_benariz_breadcrumbs_text', true);
        $breadcrumb_bg_image = get_post_meta($post_id, '_breadcrumb_image_url', true);
        $breadcrumb_heading_color = get_post_meta($post_id, 'ts_benariz_heading_text_color', true);
        $breadcrumb_link_color = get_post_meta($post_id, 'ts_benariz_link_text_color', true);
        $background_style = '';
        $background_img_style = '';
        $breadcreumb_text = '';
        $breadcrumb_heading = '';
        $breadcrumb_link = '';
        $background_style = !empty($breadcrumb_bg_color) ? 'background-color: ' . esc_attr($breadcrumb_bg_color) . ';' : '';
        $background_img_style = !empty($breadcrumb_bg_image) ? "background-image: url('". esc_url($breadcrumb_bg_image) . "');":'';
        $breadcreumb_text = !empty($breadcrumb_color) ? 'color: ' . esc_attr($breadcrumb_color) . ';' : '';
        $breadcrumb_heading = !empty($breadcrumb_heading_color) ? 'color: ' . esc_attr($breadcrumb_heading_color) . ';' : '';
        $breadcrumb_link = !empty($breadcrumb_link_color) ? 'color: ' . esc_attr($breadcrumb_link_color) . ';' : '';

        if(!$background_style && !$background_img_style){
            $background_style = 'background-color: #f2f4f7;';
            $background_img_style = "background-image: url('".get_template_directory_uri()."/assets/img/shop-page/Catagory Background Banner.png');');";
            $breadcrumb_css = "
            .breadcrumb-container {
                {$background_style}
                {$background_img_style}
            }
            .breadcrumb-container h1{
                {$breadcrumb_heading}
            }
            .breadcrumb-container a, .breadcrumb-container i{
                {$breadcrumb_link}
            }
            .breadcrumb-container .custom-breadcrumb  span{
                {$breadcreumb_text}
            }
            ";
        }
        else if($background_style && !$background_img_style){
            $breadcrumb_css = "
            .breadcrumb-container {
                {$background_style}
            }
            .breadcrumb-container h1{
                {$breadcrumb_heading}
            }
            .breadcrumb-container a, .breadcrumb-container i{
                {$breadcrumb_link}
            }
            .breadcrumb-container .custom-breadcrumb  span{
                {$breadcreumb_text}
            }
            ";
        }
        else{
            $breadcrumb_css = "
            .breadcrumb-container {
                {$background_style}
                {$background_img_style}
            }
            .breadcrumb-container h1{
                {$breadcrumb_heading}
            }
            .breadcrumb-container a, .breadcrumb-container i{
                {$breadcrumb_link}
            }
            .breadcrumb-container .custom-breadcrumb  span{
                {$breadcreumb_text}
            }
            ";
        }
        wp_add_inline_style( 'benariz-main-style', $breadcrumb_css );
    }

    //Product details pages thumbnail setting
    $thumbnail_url = esc_url(isset($benariz_option['benariz_bg_breadcrumb']['url']) ? $benariz_option['benariz_bg_breadcrumb']['url'] : '');
    $thumbnail_bg_color = esc_attr(isset($benariz_option['benariz_breadcrumb_color']['color']) ? $benariz_option['benariz_breadcrumb_color']['color'] : '');
    $page_title_color = esc_attr(isset($benariz_option['benariz_page_title_color']['color']) ? $benariz_option['benariz_page_title_color']['color'] : '');
    $page_link_color = esc_attr(isset($benariz_option['benariz_link_text_color']['color']) ? $benariz_option['benariz_link_text_color']['color'] : '');
    $breadcrumb_text_color = esc_attr(isset($benariz_option['benariz_breadcrumb_text_color']['color']) ? $benariz_option['benariz_breadcrumb_text_color']['color'] : '');

    $product_details_breadcrumb_css = "
        .single_product_breadcrumb_wrap{
          background-image : url('{$thumbnail_url}');
          background-color : {$thumbnail_bg_color};
        }
        .single_product_breadcrumb_wrap .breadcrumb-container h1{
           color: {$page_title_color};
        }
        .single_product_breadcrumb_wrap a, .single_product_breadcrumb_wrap i{
            color: {$page_link_color};
        }
        .single_product_breadcrumb_wrap span.breadcrumb-item{
            color: {$breadcrumb_text_color};
        }
    ";
    wp_add_inline_style( 'benariz-main-style', $product_details_breadcrumb_css );

    //Theme option typography control
	$body_text_font_family = isset($benariz_option['benariz_body_font']['font-family'])? $benariz_option['benariz_body_font']['font-family'] : '';
	$body_text_font_size = isset($benariz_option['benariz_body_font']['font-size']) ? $benariz_option['benariz_body_font']['font-size']:'';
	$body_text_font_weight = isset($benariz_option['benariz_body_font']['font-weight']) ? $benariz_option['benariz_body_font']['font-weight']:'';
    $body_text_line_height = isset($benariz_option['benariz_body_font']['line-height']) ? $benariz_option['benariz_body_font']['line-height']:'';
	$heading_font_family = isset($benariz_option['benariz_heading_font']['font-family']) ? $benariz_option['benariz_heading_font']['font-family']:'';
	$heading_font_weight = isset($benariz_option['benariz_heading_font']['font-weight']) ? $benariz_option['benariz_heading_font']['font-weight']:'';
	$button_font_family = isset($benariz_option['benariz_button_font']['font-family']) ? $benariz_option['benariz_button_font']['font-family']:'';
	$button_font_weight = isset($benariz_option['benariz_button_font']['font-weight']) ? $benariz_option['benariz_button_font']['font-weight']:'';
    $button_font_line_height = isset($benariz_option['benariz_button_font']['line-height']) ? $benariz_option['benariz_button_font']['line-height']:'';
	$button_font_size = isset($benariz_option['benariz_button_font']['font-size']) ? $benariz_option['benariz_button_font']['font-size']:'';
	$menu_font_family = isset($benariz_option['benariz_menu_font']['font-family']) ? $benariz_option['benariz_menu_font']['font-family']:'';
	$menu_font_size = isset($benariz_option['benariz_menu_font']['font-size']) ? $benariz_option['benariz_menu_font']['font-size']:'';
	$menu_font_weight = isset($benariz_option['benariz_menu_font']['font-weight'])? $benariz_option['benariz_menu_font']['font-weight']:'';
    $menu_font_line_height = isset($benariz_option['benariz_menu_font']['line-height']) ?$benariz_option['benariz_menu_font']['line-height']:'';

	$heading_h1_font_size = esc_attr(isset($benariz_option['benariz_fs_h1_font']['font-size']) ? $benariz_option['benariz_fs_h1_font']['font-size']:'');
	$heading_h1_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h1_font']['line-height']) ? $benariz_option['benariz_fs_h1_font']['line-height']:'');
	$heading_h2_font_size = esc_attr(isset($benariz_option['benariz_fs_h2_font']['font-size']) ? $benariz_option['benariz_fs_h2_font']['font-size']:'');
	$heading_h2_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h2_font']['line-height']) ? $benariz_option['benariz_fs_h2_font']['line-height']:'');
	$heading_h3_font_size = esc_attr(isset($benariz_option['benariz_fs_h3_font']['font-size']) ? $benariz_option['benariz_fs_h3_font']['font-size']:'');
	$heading_h3_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h3_font']['line-height']) ? $benariz_option['benariz_fs_h3_font']['line-height'] :'');
	$heading_h4_font_size = esc_attr(isset($benariz_option['benariz_fs_h4_font']['font-size']) ? $benariz_option['benariz_fs_h4_font']['font-size']:'');
	$heading_h4_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h4_font']['line-height']) ? $benariz_option['benariz_fs_h4_font']['line-height']:'');
	$heading_h5_font_size = esc_attr(isset($benariz_option['benariz_fs_h5_font']['font-size']) ? $benariz_option['benariz_fs_h5_font']['font-size']:'');
	$heading_h5_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h5_font']['line-height']) ? $benariz_option['benariz_fs_h5_font']['line-height']:'');
	$heading_h6_font_size = esc_attr(isset($benariz_option['benariz_fs_h6_font']['font-size']) ? $benariz_option['benariz_fs_h6_font']['font-size']:'');
	$heading_h6_font_line_height = esc_attr(isset($benariz_option['benariz_fs_h6_font']['line-height']) ? $benariz_option['benariz_fs_h6_font']['line-height']:'');

    //Font size for responsive
    $heading_body_font_size_ipad = esc_attr(isset($benariz_option['benariz_fs_body_ipad_font']['font-size']) ? $benariz_option['benariz_fs_body_ipad_font']['font-size'] : '');
    $heading_body_line_height_ipad = esc_attr(isset($benariz_option['benariz_fs_body_ipad_font']['line-height']) ? $benariz_option['benariz_fs_body_ipad_font']['line-height'] : '');
    $heading_button_font_size_ipad = esc_attr(isset($benariz_option['benariz_fs_button_ipad_font']['font-size']) ? $benariz_option['benariz_fs_button_ipad_font']['font-size'] : '');
    $heading_button_line_height_ipad = esc_attr(isset($benariz_option['benariz_fs_button_ipad_font']['line-height']) ? $benariz_option['benariz_fs_button_ipad_font']['line-height'] : '');
	$heading_h1_font_size_ipad = esc_attr(isset($benariz_option['benariz_h1_ipad_font']['font-size']) ? $benariz_option['benariz_h1_ipad_font']['font-size'] : '');
	$heading_h1_line_height_ipad = esc_attr(isset($benariz_option['benariz_h1_ipad_font']['line-height']) ? $benariz_option['benariz_h1_ipad_font']['line-height'] : '');
	$heading_h2_font_size_ipad = esc_attr(isset($benariz_option['benariz_h2_ipad_font']['font-size']) ? $benariz_option['benariz_h2_ipad_font']['font-size'] : '');
	$heading_h2_line_height_ipad = esc_attr(isset($benariz_option['benariz_h2_ipad_font']['line-height']) ? $benariz_option['benariz_h2_ipad_font']['line-height'] : '');
	$heading_h3_font_size_ipad = esc_attr(isset($benariz_option['benariz_h3_ipad_font']['font-size']) ? $benariz_option['benariz_h3_ipad_font']['font-size'] : '');
	$heading_h3_line_height_ipad = esc_attr(isset($benariz_option['benariz_h3_ipad_font']['line-height']) ? $benariz_option['benariz_h3_ipad_font']['line-height'] : '');
	$heading_h4_font_size_ipad = esc_attr(isset($benariz_option['benariz_h4_ipad_font']['font-size']) ? $benariz_option['benariz_h4_ipad_font']['font-size'] : '');
	$heading_h4_line_height_ipad = esc_attr(isset($benariz_option['benariz_h4_ipad_font']['line-height']) ? $benariz_option['benariz_h4_ipad_font']['line-height'] : '');
	$heading_h5_font_size_ipad = esc_attr(isset($benariz_option['benariz_h5_ipad_font']['font-size']) ? $benariz_option['benariz_h5_ipad_font']['font-size'] : '');
	$heading_h5_line_height_ipad = esc_attr(isset($benariz_option['benariz_h5_ipad_font']['line-height']) ? $benariz_option['benariz_h5_ipad_font']['line-height'] : '');
	$heading_h6_font_size_ipad = esc_attr(isset($benariz_option['benariz_h6_ipad_font']['font-size']) ? $benariz_option['benariz_h6_ipad_font']['font-size'] : '');
	$heading_h6_line_height_ipad = esc_attr(isset($benariz_option['benariz_h6_ipad_font']['line-height']) ? $benariz_option['benariz_h6_ipad_font']['line-height'] : '');

    $heading_h1_font_size_phone = esc_attr(isset($benariz_option['benariz_h1_mobile_font']['font-size']) ? $benariz_option['benariz_h1_mobile_font']['font-size'] : '');
    $heading_h1_line_height_phone = esc_attr(isset($benariz_option['benariz_h1_mobile_font']['line-height']) ? $benariz_option['benariz_h1_mobile_font']['line-height'] : '');
	$heading_h2_font_size_phone = esc_attr(isset($benariz_option['benariz_h2_mobile_font']['font-size']) ? $benariz_option['benariz_h2_mobile_font']['font-size'] : '');
	$heading_h2_line_height_phone = esc_attr(isset($benariz_option['benariz_h2_mobile_font']['line-height']) ? $benariz_option['benariz_h2_mobile_font']['line-height'] : '');
	$heading_h3_font_size_phone = esc_attr(isset($benariz_option['benariz_h3_mobile_font']['font-size']) ? $benariz_option['benariz_h3_mobile_font']['font-size'] : '');
	$heading_h3_line_height_phone = esc_attr(isset($benariz_option['benariz_h3_mobile_font']['line-height']) ? $benariz_option['benariz_h3_mobile_font']['line-height'] : '');
	$heading_h4_font_size_phone = esc_attr(isset($benariz_option['benariz_h4_mobile_font']['font-size']) ? $benariz_option['benariz_h4_mobile_font']['font-size'] : '');
	$heading_h4_line_height_phone = esc_attr(isset($benariz_option['benariz_h4_mobile_font']['line-height']) ? $benariz_option['benariz_h4_mobile_font']['line-height'] : '');
	$heading_h5_font_size_phone = esc_attr(isset($benariz_option['benariz_h5_mobile_font']['font-size']) ? $benariz_option['benariz_h5_mobile_font']['font-size'] : '');
	$heading_h5_line_height_phone = esc_attr(isset($benariz_option['benariz_h5_mobile_font']['line-height']) ? $benariz_option['benariz_h5_mobile_font']['line-height'] : '');
	$heading_h6_font_size_phone = esc_attr(isset($benariz_option['benariz_h6_mobile_font']['font-size']) ? $benariz_option['benariz_h6_mobile_font']['font-size'] : '');
	$heading_h6_line_height_phone = esc_attr(isset($benariz_option['benariz_h6_mobile_font']['line-height']) ? $benariz_option['benariz_h6_mobile_font']['line-height'] : '');
	
	$body_typography_css="
    :root{
        --st-fz-body: {$body_text_font_size};
        --st-ff-body: {$body_text_font_family};
        --st-ff-p: {$body_text_font_family};
        --st-lh-body: {$body_text_line_height};
        --st-fz-h1: {$heading_h1_font_size};
        --st-fz-h2: {$heading_h2_font_size};
        --st-fz-h3: {$heading_h3_font_size};
        --st-fz-h4: {$heading_h4_font_size};
        --st-fz-h5: {$heading_h5_font_size};
        --st-fz-h6: {$heading_h6_font_size};
        --st-fz-menu: {$menu_font_size};
        --st-fw-menu: {$menu_font_weight};
        --st-ff-menu: {$menu_font_family};
        --st-fz-mob-h1: {$heading_h1_font_size_phone};
        --st-fz-mob-h2: {$heading_h2_font_size_phone};
        --st-fz-mob-h3: {$heading_h3_font_size_phone};
        --st-fz-mob-h4: {$heading_h4_font_size_phone};
        --st-fz-mob-h5: {$heading_h5_font_size_phone};
        --st-fz-mob-h6: {$heading_h6_font_size_phone};
        --st-fz-tab-body: {$heading_body_font_size_ipad};
        --st-fz-tab-h1: {$heading_h1_font_size_ipad};
        --st-fz-tab-h2: {$heading_h2_font_size_ipad};
        --st-fz-tab-h3: {$heading_h3_font_size_ipad};
        --st-fz-tab-h4: {$heading_h4_font_size_ipad};
        --st-fz-tab-h5: {$heading_h5_font_size_ipad};
        --st-fz-tab-h6: {$heading_h6_font_size_ipad};
        --st-ff-heading: {$heading_font_family};
        --st-fz-button: {$button_font_size};
        --st-fw-button: {$button_font_weight};
        --st-lh-button: {$button_font_line_height};
        --st-ff-button: {$button_font_family};
        --st-fw-heading: {$heading_font_weight};
        --st-lh-h1: {$heading_h1_font_line_height};
        --st-lh-h2: {$heading_h2_font_line_height};
        --st-lh-h3: {$heading_h3_font_line_height};
        --st-lh-h4: {$heading_h4_font_line_height};
        --st-lh-h5: {$heading_h5_font_line_height};
        --st-lh-h6: {$heading_h6_font_line_height};
        --st-lh-h1-tab: {$heading_h1_line_height_ipad};
        --st-lh-h2-tab: {$heading_h2_line_height_ipad};
        --st-lh-h3-tab: {$heading_h3_line_height_ipad};
        --st-lh-h4-tab: {$heading_h4_line_height_ipad};
        --st-lh-h5-tab: {$heading_h5_line_height_ipad};
        --st-lh-h6-tab: {$heading_h6_line_height_ipad};
        --st-lh-h1-mob: {$heading_h1_line_height_phone};
        --st-lh-h2-mob: {$heading_h2_line_height_phone};
        --st-lh-h3-mob: {$heading_h3_line_height_phone};
        --st-lh-h4-mob: {$heading_h4_line_height_phone};
        --st-lh-h5-mob: {$heading_h5_line_height_phone};
        --st-lh-h6-mob: {$heading_h6_line_height_phone};
    }
	";
	wp_add_inline_style( 'benariz-main-style', $body_typography_css );

    //Theme basic color control
    $heading_color = isset($benariz_option['benariz_heading_color']['color']) ? $benariz_option['benariz_heading_color']['color'] : '';
    $secondery_color = isset($benariz_option['benariz_text_color_in_bg_primary']['color']) ? $benariz_option['benariz_text_color_in_bg_primary']['color'] : '';
    $primary_color = isset($benariz_option['benariz_primary_color']['color']) ? $benariz_option['benariz_primary_color']['color'] : '';
    $body_text_color = isset($benariz_option['benariz_text_color']['color']) ? $benariz_option['benariz_text_color']['color'] : '';
    $body_gray_color = isset($benariz_option['benariz_gray_color']['color']) ? $benariz_option['benariz_gray_color']['color'] : '';
    $menu_color = isset($benariz_option['benariz_menu_color']['color']) ? $benariz_option['benariz_menu_color']['color'] : '';
    $menu_hover_color = isset($benariz_option['benariz_menu_color_hover']['color']) ? $benariz_option['benariz_menu_color_hover']['color'] : '';
    $button_text_color = isset($benariz_option['benariz_button_text_color']['color']) ? $benariz_option['benariz_button_text_color']['color'] : '';
    $button_bg_color = isset($benariz_option['benariz_button_bg']['color']) ? $benariz_option['benariz_button_bg']['color'] : '';
    $button_border_color = isset($benariz_option['benariz_button_border']['color']) ? $benariz_option['benariz_button_border']['color'] : '';
    $button_text_color_hover = isset($benariz_option['benariz_button_text_hover_color']['color']) ? $benariz_option['benariz_button_text_hover_color']['color'] : '';
    $button_bg_color_hover = isset($benariz_option['benariz_button_hover_bg']['color']) ? $benariz_option['benariz_button_hover_bg']['color'] : '';
    $button_border_color_hover = isset($benariz_option['benariz_button_hover_border']['color']) ? $benariz_option['benariz_button_hover_border']['color'] : '';
    $top_header_background = isset($benariz_option['benariz_header_top_background_color']['color']) ? $benariz_option['benariz_header_top_background_color']['color'] : '';
    $top_header_text_color = isset($benariz_option['benariz_header_top_text_color']['color']) ? $benariz_option['benariz_header_top_text_color']['color'] : '';
    $top_header_text_color_hover = isset($benariz_option['benariz_header_top_link_hover_color']['color']) ? $benariz_option['benariz_header_top_link_hover_color']['color'] : '';
    $top_header_menu_color = isset($benariz_option['benariz_header_top_menu_color']['color']) ? $benariz_option['benariz_header_top_menu_color']['color'] : '';
    $top_header_menu_color_hover = isset($benariz_option['benariz_header_top_menu_hover_color']['color']) ? $benariz_option['benariz_header_top_menu_hover_color']['color'] : '';

    //Product details page
    $benariz_price_color = isset($benariz_option['benariz_price_color']['color']) ? $benariz_option['benariz_price_color']['color'] : '';
    $sale_price_text_color = isset($benariz_option['benariz_sale_price_color']['color']) ? $benariz_option['benariz_sale_price_color']['color'] : '';
    $rating_star_color = isset($benariz_option['benariz_rating_color']['color']) ? $benariz_option['benariz_rating_color']['color'] : '';
    $rating_text_color = isset($benariz_option['benariz_rating_text_color']['color']) ? $benariz_option['benariz_rating_text_color']['color'] : '';
    $stock_status_color = isset($benariz_option['benariz_product_outstock_label_text_color']['color']) ? $benariz_option['benariz_product_outstock_label_text_color']['color'] : '';
    $onsale_status_color = isset($benariz_option['benariz_product_sale_label_text_color']['color']) ? $benariz_option['benariz_product_sale_label_text_color']['color'] : '';
    $onsale_status_bg_color = isset($benariz_option['benariz_product_sale_label_bg_color']['color']) ? $benariz_option['benariz_product_sale_label_bg_color']['color'] : '';

    $theme_color_settings="
        :root{    
            --st-heading-primary: {$heading_color};
            --st-theme-secondery: {$secondery_color};
            --st-theme-primary : {$primary_color};
            --st-theme-1: {$primary_color};
            --st-theme-2: {$secondery_color};
            --st-text-body:{$body_text_color};
            --st-grey-1 : {$body_gray_color};
            --st-text-menu: {$menu_color};
            --st-text-menu-hover: {$menu_hover_color};
            --st-text-button: {$button_text_color};
            --st-theme-button: {$button_bg_color};
            --st-border-button: {$button_border_color};
            --st-text-btn-hover: {$button_text_color_hover};
            --st-theme-btn-hover: {$button_bg_color_hover};
            --st-border-btn-hover: {$button_border_color_hover};
            --st-theme-top-header: {$top_header_background};
            --st-text-top-header: {$top_header_text_color};
            --st-text-top-header-hover: {$top_header_text_color_hover};
             --st-text-price: {$benariz_price_color};
            --st-text-sale-price: {$sale_price_text_color};
            --st-common-star: {$rating_star_color};
            --st-text-rating: {$rating_text_color};
            --st-text-topmenu: {$top_header_menu_color};
            --st-text-topmenu-hover: {$top_header_menu_color_hover};
            --st-text-stock: {$stock_status_color};
            --st-text-onsale: {$onsale_status_color};
            --st-theme-onsale: {$onsale_status_bg_color};
        }
    ";
    wp_add_inline_style( 'benariz-main-style', $theme_color_settings );
}
add_action( 'wp_enqueue_scripts', 'benariz_add_dynamic_css', 20 );