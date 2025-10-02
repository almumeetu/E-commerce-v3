<?php 
$options = array();

$options[] = array(
				'id'		=> 'gravatar_email'
				,'label'	=> esc_html__('Gravatar Email Address', 'nobo-core')
				,'desc'		=> esc_html__('Enter an e-mail address to display Gravatar profile image instead of using the "Featured Image". You have to remove the "Featured Image".', 'nobo-core')
				,'type'		=> 'text'
			);
			
$options[] = array(
				'id'		=> 'byline'
				,'label'	=> esc_html__('Byline', 'nobo-core')
				,'desc'		=> esc_html__('Enter a byline for the customer giving this testimonial. For example: CEO of Theme-Sky', 'nobo-core')
				,'type'		=> 'text'
			);
			
$options[] = array(
				'id'		=> 'url'
				,'label'	=> esc_html__('URL', 'nobo-core')
				,'desc'		=> esc_html__('Enter an URL that applies to this customer. For example: http://theme-sky.com/', 'nobo-core')
				,'type'		=> 'text'
			);
			
$options[] = array(
				'id'		=> 'rating'
				,'label'	=> esc_html__('Rating', 'nobo-core')
				,'desc'		=> ''
				,'type'		=> 'select'
				,'options'	=> array(
						'-1'	=> esc_html__('no rating', 'nobo-core')
						,'1'	=> esc_html__('1 star', 'nobo-core')
						,'1.5'	=> esc_html__('1.5 star', 'nobo-core')
						,'2'	=> esc_html__('2 stars', 'nobo-core')
						,'2.5'	=> esc_html__('2.5 stars', 'nobo-core')
						,'3'	=> esc_html__('3 stars', 'nobo-core')
						,'3.5'	=> esc_html__('3.5 stars', 'nobo-core')
						,'4'	=> esc_html__('4 stars', 'nobo-core')
						,'4.5'	=> esc_html__('4.5 stars', 'nobo-core')
						,'5'	=> esc_html__('5 stars', 'nobo-core')
				)
			);
?>