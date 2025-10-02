<?php

class Benariz_Elementor_Table_Widget extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'benariz_custom_table';
    }

    public function get_title() {
        return __('NT Table', 'nobo-core');
    }

    public function get_icon() {
        return 'eicon-table';
    }

    public function get_categories() {
        return ["nt-elements", "general"];
    }

    // Widget controls area
    protected function _register_controls() {

        // Section for Headings
        $this->start_controls_section(
            'table_headings_section',
            [
                'label' => __('Headings', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Repeater to dynamically add headings
        $repeater_heading = new \Elementor\Repeater();

        $repeater_heading->add_control(
            'heading_title',
            [
                'label' => __('Title', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::TEXT,
            ]
        );

        // Add the repeater control for headings
        $this->add_control(
            'table_headings',
            [
                'label' => __('Headings', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_heading->get_controls(),
                'default' => [
                    ['heading_title' => __('Heading 1', 'nobo-core')],
                    ['heading_title' => __('Heading 2', 'nobo-core')],
                    ['heading_title' => __('Heading 3', 'nobo-core')],
                    ['heading_title' => __('Heading 4', 'nobo-core')],
                ],
                'title_field' => '{{{ heading_title }}}',
            ]
        );
        
        $this->end_controls_section();

        // Section for Table content and Columns
        $this->start_controls_section(
            'table_content_section',
            [
                'label' => __('Content', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Repeater to add multiple Content
        $repeater = new \Elementor\Repeater();

        // Add dynamic number of columns based on headings
        for ($i = 1; $i <= 4; $i++) { // Adjust 4 to a dynamic count if needed
            $repeater->add_control(
                'column_' . $i,
                [
                    'label' => __('Column ' . $i, 'nobo-core'),
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => __('', 'nobo-core'),
                ]
            );
        }

        // Add the repeater control for content
        $this->add_control(
            'table_content',
            [
                'label' => __('Content', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'column_1' => __('', 'nobo-core'),
                        'column_2' => __('', 'nobo-core'),
                        'column_3' => __('', 'nobo-core'),
                        'column_4' => __('', 'nobo-core'),
                    ],
                    [
                        'column_1' => __('', 'nobo-core'),
                        'column_2' => __('', 'nobo-core'),
                        'column_3' => __('', 'nobo-core'),
                        'column_4' => __('', 'nobo-core'),
                    ],
                ],
                'title_field' => '{{{ column_1 }}} | {{{ column_2 }}} | {{{ column_3 }}} | {{{ column_4 }}}',
            ]
        );

        $this->end_controls_section();

        // Styling  Heading
        $this->start_controls_section(
            'table_body_style',
            [
                'label' => __('Heading', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'Table_typography',
                'label' => __('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .table-container table thead tr th',
			]
		);

        $this->add_responsive_control(
            'table_color',
            [
                'label' => __('Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-container table thead tr th' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'table_background',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-container table thead' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Styling content
        $this->start_controls_section(
            'table_style',
            [
                'label' => __(' content', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'content_typography',
                'label' => __('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .table-container table tbody tr td',
			]
		);
         $this->add_responsive_control(
            'content_color',
            [
                'label' => __('Text Color', 'nobo-core'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-container table tbody tr td' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'content_background',
            [
                'label' => __( 'Background Color', 'nobo-core' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .table-container table tbody ' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
        // Styling Table Heading
        $this->start_controls_section(
            'table_body_style',
            [
                'label' => __('Table Heading', 'nobo-core'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'Table_typography',
                'label' => __('Typography', 'nobo-core'),
				'selector' => '{{WRAPPER}} .table-container table thead tr th',
			]
		);
        $this->end_controls_section();
    }

    protected function render() {
    // Get settings from Elementor controls
    $settings = $this->get_settings_for_display();

    ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <?php
                    if ($settings['table_headings']) {
                        foreach ($settings['table_headings'] as $heading) {
                            echo '<th>' . esc_html($heading['heading_title']) . '</th>';
                        }
                    }
                    ?>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($settings['table_content']) {
                    foreach ($settings['table_content'] as $content) {
                        ?>
                        <tr>
                            <?php
                            for ($i = 1; $i <= count($settings['table_headings']); $i++) {
                                // Ensure the key exists in the content before accessing it
                                $column_key = 'column_' . $i;
                                echo '<td>' . esc_html(isset($content[$column_key]) ? $content[$column_key] : '') . '</td>';
                            }
                            ?>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    <?php
}
}
$widgets_manager->register(new Benariz_Elementor_Table_Widget());
