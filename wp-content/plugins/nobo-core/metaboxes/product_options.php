<?php 
$options = array();
$default_sidebars = function_exists('ecomall_get_list_sidebars')? ecomall_get_list_sidebars(): array();
$sidebar_options = array(
				'0'	=> esc_html__('Default', 'nobo-core')
				);
foreach( $default_sidebars as $key => $_sidebar ){
	$sidebar_options[$_sidebar['id']] = $_sidebar['name'];
}

$size_chart_ids = array( '' => '' );
$args = array(
	'post_type'			=> 'ts_size_chart'
	,'post_status' 		=> 'publish'
	,'posts_per_page' 	=> -1
);

$size_charts = new WP_Query($args);
if( $size_charts->have_posts() ){
	foreach( $size_charts->posts as $p ){
		$size_chart_ids[$p->ID] = $p->post_title;
	} 
}

wp_reset_postdata();

// $options[] = array(
// 				'id'		=> 'prod_layout_heading'
// 				,'label'	=> esc_html__('Product Layout', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'heading'
// 			);
			
// $options[] = array(
// 				'id'		=> 'prod_layout'
// 				,'label'	=> esc_html__('Product Layout', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'select'
// 				,'options'	=> array(
// 									'0'			=> esc_html__('Default', 'nobo-core')
// 									,'0-1-0'  	=> esc_html__('Fullwidth', 'nobo-core')
// 									,'1-1-0' 	=> esc_html__('Left Sidebar', 'nobo-core')
// 									,'0-1-1' 	=> esc_html__('Right Sidebar', 'nobo-core')
// 									,'1-1-1' 	=> esc_html__('Left & Right Sidebar', 'nobo-core')
// 								)
// 			);
			
// $options[] = array(
// 				'id'		=> 'prod_left_sidebar'
// 				,'label'	=> esc_html__('Left Sidebar', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'select'
// 				,'options'	=> $sidebar_options
// 			);
			
// $options[] = array(
// 				'id'		=> 'prod_right_sidebar'
// 				,'label'	=> esc_html__('Right Sidebar', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'select'
// 				,'options'	=> $sidebar_options
// 			);

$options[] = array(
				'id'		=> 'prod_summary_custom_content_heading'
				,'label'	=> esc_html__('Product Summary Custom Content', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'heading'
			);
			
$options[] = array(
				'id'		=> 'prod_summary_custom_content'
				,'label'	=> esc_html__('Product Summary Custom Content', 'nobo-core')
				,'desc'		=> esc_html__('If added, it will override content in Theme Options', 'nobo-core')
				,'type'		=> 'editor'
			);

$options[] = array(
				'id'		=> 'prod_custom_tab_heading'
				,'label'	=> esc_html__('Custom Tab', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'heading'
			);
			
$options[] = array(
				'id'		=> 'prod_custom_tab'
				,'label'	=> esc_html__('Custom Tab', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'select'
				,'options'	=> array(
									'0'		=> esc_html__('Default', 'nobo-core')
									,'1'	=> esc_html__('Override', 'nobo-core')
								)
			);
			
$options[] = array(
				'id'		=> 'prod_custom_tab_title'
				,'label'	=> esc_html__('Custom Tab Title', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'text'
			);
			
$options[] = array(
				'id'		=> 'prod_custom_tab_content'
				,'label'	=> esc_html__('Custom Tab Content', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'editor'
			);
			
// $options[] = array(
// 				'id'		=> 'prod_breadcrumb_heading'
// 				,'label'	=> esc_html__('Breadcrumbs', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'heading'
// 			);

// $options[] = array(
// 				'id'		=> 'bg_breadcrumbs'
// 				,'label'	=> esc_html__('Breadcrumb Background Image', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'upload'
// 			);
			
$options[] = array(
				'id'		=> 'prod_video_heading'
				,'label'	=> esc_html__('Video', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'heading'
			);

$options[] = array(
				'id'		=> 'prod_video_url'
				,'label'	=> esc_html__('Video URL', 'nobo-core')
				,'desc'		=> esc_html__('Enter Youtube or Vimeo video URL', 'nobo-core')
				,'type'		=> 'text'
			);

// $options[] = array(
// 				'id'		=> 'prod_360_heading'
// 				,'label'	=> esc_html__('360 Gallery', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'heading'
// 			);

// $options[] = array(
// 				'id'		=> 'prod_360_gallery'
// 				,'label'	=> ''
// 				,'desc'		=> ''
// 				,'class'	=> 'context-normal'
// 				,'type'		=> 'gallery'
// 			);		

// $options[] = array(
// 				'id'		=> 'prod_size_chart_heading'
// 				,'label'	=> esc_html__('Size Chart', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'heading'
// 			);	

// $options[] = array(
// 				'id'		=> 'prod_size_chart'
// 				,'label'	=> esc_html__('Size Chart', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'select'
// 				,'options'	=> $size_chart_ids
// 			);	

// $options[] = array(
// 				'id'		=> 'prod_dimensions_heading'
// 				,'label'	=> esc_html__('Specifications', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'heading'
// 			);

// $options[] = array(
// 				'id'		=> 'prod_dimensions'
// 				,'label'	=> esc_html__('Specifications', 'nobo-core')
// 				,'desc'		=> ''
// 				,'type'		=> 'table'
// 				,'simple_table'	=> true
// 			);			
?>