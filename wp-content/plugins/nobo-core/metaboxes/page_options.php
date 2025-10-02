<?php
$options = array();
$default_sidebars = function_exists('ecomall_get_list_sidebars')? ecomall_get_list_sidebars(): array();
$sidebar_options = array();
foreach( $default_sidebars as $key => $_sidebar ){
	$sidebar_options[$_sidebar['id']] = $_sidebar['name'];
}

$options[] = array(
				'id'		=> 'benariz_page_layout'
				,'label'	=> esc_html__('Page Layout', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'select'
				,'options'	=> array(
					'full_width' => 'Fluid Width',
        			'left_sidebar' => 'Left Sidebar',
        			'right_sidebar' => 'Right Sidebar',
					'default'		=> 'Default'
				)
			);		
			
$options[] = array(
    'id'      => 'benariz_show_page_title',
    'label'   => esc_html__('Show Page Title', 'nobo-core'),
    'desc'    => '',
    'type'    => 'select',
    'options' => array(
        '1' => esc_html__('Yes', 'nobo-core'),
        '0' => esc_html__('No', 'nobo-core'),
    ),
);
$options[] = array(
    'id'      => 'benariz_heading_text_color',
    'label'   => esc_html__('Heading Color', 'nobo-core'),
    'desc'    => '',
    'type'    => 'colorpicker',
	'class'   => 'heading-colorpicker'	
);
$options[] = array(
				'id'		=> 'benariz_show_breadcrumb'
				,'label'	=> esc_html__('Show Breadcrumb', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'select'
				,'options'	=> array(
					'1'		=> esc_html__('Yes', 'nobo-core'),
					'0'	=> esc_html__('No', 'nobo-core')
				)
			);		
$options[] = array(
    'id'      => 'benariz_bg_color_breadcrumbs',
    'label'   => esc_html__('Breadcrumb Background Color', 'nobo-core'),
    'desc'    => '',
    'type'    => 'colorpicker',	
);
$options[] = array(
    'id'      => 'benariz_breadcrumbs_text',
    'label'   => esc_html__('Breadcrumb Text Color', 'nobo-core'),
    'desc'    => '',
    'type'    => 'colorpicker',
	'class'   => 'text-colorpicker'	
);
$options[] = array(
    'id'      => 'benariz_link_text_color',
    'label'   => esc_html__('Link Color', 'nobo-core'),
    'desc'    => '',
    'type'    => 'colorpicker',
	'class'   => 'link-colorpicker'	
);

?>