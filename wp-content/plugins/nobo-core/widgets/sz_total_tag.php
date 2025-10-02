<?php

add_action('widgets_init', 'benariz_total_tag');

function benariz_total_tag()
{
	register_widget('Benariz_Total_Tag');
}

if (!class_exists('Benariz_Total_Tag')) {
	class Benariz_Total_Tag extends WP_Widget
	{
		public function __construct()
		{
			parent::__construct(
				'benariz_total_tag_widget',
				esc_html__('SZ Total Tags', 'nobo-core'),
				array('description' => esc_html__('Displays total tags of the posts', 'nobo-core'))
			);
		}

		public function widget($args, $instance) {
			echo esc_attr($args['before_widget']);
	
			$title = !empty($instance['title']) ? $instance['title'] : esc_html__('Total Tags', 'nobo-core');
			echo '<div class="blog__tags content-wrapper" id="blog__tags">';
			echo '<div class="categories__heading"><h3 class="widget-title heading-title">' . esc_html($title) . '</h3></div>';
			echo '<div class="blog__tags-content">';
	
			// Get all post's tags
			
			$tags = get_tags();

			if ($tags) {
				foreach ($tags as $tag) {
					$tag_link = get_tag_link($tag->term_id);
					echo '<a href="' . esc_url($tag_link) . '">' . esc_html($tag->name) . '</a>';
				}
			} else {
				echo '<p>' . esc_html__('No tags found.', 'nobo-core') . '</p>';
			}
	
			echo '</div></div>';
			echo esc_attr($args['after_widget']);
		}

		public function form($instance)
		{
			$title = !empty($instance['title']) ? $instance['title'] : esc_html__('Total Tags', 'nobo-core');
			?>
			<p>
				<label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php esc_attr_e('Title:', 'nobo-core'); ?></label>
				<input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
					name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
					value="<?php echo esc_attr($title); ?>">
			</p>
			<?php


		}
		

		public function update($new_instance, $old_instance)
		{
			$instance = array();
			$instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
			return $instance;
		}
	}
}