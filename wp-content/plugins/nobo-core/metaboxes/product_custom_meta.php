<?php 
	$options = array();

	$options[] = array(
		'id'		=> 'delivery_note'
		,'label'	=> esc_html__('Delivery Note', 'nobo-core')
		,'desc'		=> ''
		,'type'		=> 'textarea'
	);
	$options[] = array(
		'id'		=> 'enable_express_delivery'
		,'label'	=> esc_html__('Enable Express Delivery', 'nobo-core')
		,'desc'		=> ''
		,'type'		=> 'radio'
		,'options'	=> array(
					'0'	=> esc_html__('No', 'nobo-core'),
					'1'		=> esc_html__('Yes', 'nobo-core')
				)
	);
	$options[] = array(
		'id'		=> 'express_delivery_note'
		,'label'	=> esc_html__('Express Delivery Note', 'nobo-core')
		,'desc'		=> ''
		,'type'		=> 'textarea'
	);
	$options[] = array(
		'id'		=> 'return_note'
		,'label'	=> esc_html__('Return Policy Note', 'nobo-core')
		,'desc'		=> ''
		,'type'		=> 'textarea'
	);
?>