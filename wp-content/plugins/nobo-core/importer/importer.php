<?php 
// function ocdi_import_files() {
//     return [
//       [
//         'import_file_name'           => 'Demo Import',
//         'import_file_url'            => plugin_dir_url( __FILE__ ) . 'data/content.xml',
//         'import_widget_file_url'     => plugin_dir_url( __FILE__ ) . 'data/widgets.wie',
//         'import_customizer_file_url' => plugin_dir_url( __FILE__ ) . 'data/customizer.dat',
//         'import_redux'               => [
//           [
//             'file_url'    => plugin_dir_url( __FILE__ ) . 'data/redux.json',
//             'option_name' => 'redux_option_name',
//           ],
//         ],
//         'preview_url'                => 'https://benariz.nobothemes.com',
//       ],
//     ];
//   }
//   add_filter( 'ocdi/import_files', 'ocdi_import_files' );

function ocdi_import_files() {
  return [
      [
          'import_file_name'           => 'Fashion Demo',
          'import_file_url'            => plugin_dir_url(__FILE__) . 'data/fashion/fashion.content.xml',
          'import_widget_file_url'     => plugin_dir_url(__FILE__) . 'data/fashion/fashion-widgets.wie',
          'import_customizer_file_url' => plugin_dir_url(__FILE__) . 'data/fashion/fashion-customizer.dat',
          'import_redux'               => [
              [
                  'file_url'    => plugin_dir_url(__FILE__) . 'data/fashion/fashion-redux.json',
                  'option_name' => 'redux_option_name',
              ],
          ],
          'preview_url'                => 'https://benariz.nobothemes.com',
      ],
      [
          'import_file_name'           => 'Jewellery Demo',
          'import_file_url'            => plugin_dir_url(__FILE__) . 'data/jewellery/jewellery.content.xml',
          'import_widget_file_url'     => plugin_dir_url(__FILE__) . 'data/jewellery/jewellery-widgets.wie',
          'import_customizer_file_url' => plugin_dir_url(__FILE__) . 'data/jewellery/jewellery-customizer.dat',
          'import_redux'               => [
              [
                  'file_url'    => plugin_dir_url(__FILE__) . 'data/jewellery/jewellery-redux.json',
                  'option_name' => 'redux_option_name',
              ],
          ],
          'preview_url'                => 'https://benariz.nobothemes.com/jewellery',
      ],
  ];
}
add_filter('ocdi/import_files', 'ocdi_import_files');


function set_homepage_and_menu_after_import($selected_import) {
  if (!empty($selected_import['import_file_name'])) {
      $demo_name = $selected_import['import_file_name'];

      // Define theme options for each demo
      $theme_options = [
         'Fashion Demo' => [
                'benariz_primary_color'   => ['color' => '#F04A00', 'alpha' => 1, 'rgba' => ''],
                'benariz_secondary_color' => ['color' => '#002366', 'alpha' => 1, 'rgba' => ''],
                'benariz_text_color' => ['color' => '#70747D', 'alpha' => 1, 'rgba' => ''],
                'benariz_heading_color' => ['color' => '#002366', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_bg' => ['color' => '#f04a00', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_text_color' => ['color' => '#ffffff', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_border' => ['color' => '#F04A00', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_hover_bg' => ['color' => '#ffffff', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_text_hover_color' => ['color' => '#f04a00', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_hover_border' => ['color' => '#F04A00', 'alpha' => 1, 'rgba' => ''],
                'benariz_menu_color' => ['color' => '#ffffff', 'alpha' => 1, 'rgba' => ''],
                'benariz_menu_color_hover' => ['color' => '#f04a00', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_background_color' => ['color' => '#111827', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_text_color' => ['color' => '#f5ba68', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_link_hover_color' => ['color' => '#f04a00', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_menu_color' => ['color' => '#F2F4F7', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_menu_hover_color' => ['color' => '#70747d', 'alpha' => 1, 'rgba' => ''],
                'benariz_price_color' => ['color' => '#a0a3a9', 'alpha' => 1, 'rgba' => ''],
                'benariz_sale_price_color' => ['color' => '#F04A00', 'alpha' => 1, 'rgba' => ''],
                'benariz_rating_color' => ['color' => '#fdb022', 'alpha' => 1, 'rgba' => ''],
                'benariz_rating_text_color' => ['color' => '#f04a00', 'alpha' => 1, 'rgba' => ''],
                'benariz_breadcrumb_text_color' => ['color' => '#F04A00', 'alpha' => 1, 'rgba' => ''],
                'benariz_body_font'     => ['font-family' => 'Poppins', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '28px'],
                'benariz_heading_font' => ['font-family' => 'Poppins', 'font-options' => '', 'google' => 1, 'font-weight' => '600', 'font-style' =>'', 'subsets' => '', 'line-height' => ''],
                'benariz_button_font' => ['font-family' => 'Poppins', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '28px'],
                'benariz_manu_font' => ['font-family' => 'Poppins', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '28px'],
            ],
            'Jewellery Demo' => [
                'benariz_primary_color'   => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_secondary_color' => ['color' => '#F6F2EF', 'alpha' => 1, 'rgba' => ''],
                'benariz_text_color' => ['color' => '#414652', 'alpha' => 1, 'rgba' => ''],
                'benariz_heading_color' => ['color' => '#002366', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_bg' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_text_color' => ['color' => '#ffffff', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_border' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_hover_bg' => ['color' => '#111827', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_text_hover_color' => ['color' => '#ffffff', 'alpha' => 1, 'rgba' => ''],
                'benariz_button_hover_border' => ['color' => '#111827', 'alpha' => 1, 'rgba' => ''],
                'benariz_menu_color' => ['color' => '#111827', 'alpha' => 1, 'rgba' => ''],
                'benariz_menu_color_hover' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_background_color' => ['color' => '#FFFFFF', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_text_color' => ['color' => '#414652', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_link_hover_color' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_menu_color' => ['color' => '#414652', 'alpha' => 1, 'rgba' => ''],
                'benariz_header_top_menu_hover_color' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_price_color' => ['color' => '#70747D', 'alpha' => 1, 'rgba' => ''],
                'benariz_sale_price_color' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_rating_color' => ['color' => '#fdb022', 'alpha' => 1, 'rgba' => ''],
                'benariz_rating_text_color' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_breadcrumb_text_color' => ['color' => '#A57E60', 'alpha' => 1, 'rgba' => ''],
                'benariz_body_font'     => ['font-family' => 'Jost', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '28px'],
                'benariz_heading_font' => ['font-family' => 'Marcellus', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'line-height' => ''],
                'benariz_button_font' => ['font-family' => 'Marcellus', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '24px'],
                'benariz_manu_font' => ['font-family' => 'Marcellus', 'font-options' => '', 'google' => 1, 'font-weight' => '400', 'font-style' =>'', 'subsets' => '', 'font-size' => '18px', 'line-height' => '24px'],
            ],
      ];

      $redux_option_name = 'benariz_option';

      // Set theme options dynamically
      if (isset($theme_options[$demo_name])) {
          $options = get_option($redux_option_name, []);

          $options['benariz_primary_color']   = $theme_options[$demo_name]['benariz_primary_color'];
          $options['benariz_text_color_in_bg_primary'] = $theme_options[$demo_name]['benariz_secondary_color'];
          $options['benariz_text_color'] = $theme_options[$demo_name]['benariz_text_color'];
          $options['benariz_heading_color'] = $theme_options[$demo_name]['benariz_heading_color'];
          $options['benariz_button_bg'] = $theme_options[$demo_name]['benariz_button_bg'];
          $options['benariz_button_text_color'] = $theme_options[$demo_name]['benariz_button_text_color'];
          $options['benariz_button_border'] = $theme_options[$demo_name]['benariz_button_border'];
          $options['benariz_button_hover_bg'] = $theme_options[$demo_name]['benariz_button_hover_bg'];
          $options['benariz_button_text_hover_color'] = $theme_options[$demo_name]['benariz_button_text_hover_color'];
          $options['benariz_button_hover_border'] = $theme_options[$demo_name]['benariz_button_hover_border'];
          $options['benariz_menu_color'] = $theme_options[$demo_name]['benariz_menu_color'];
          $options['benariz_menu_color_hover'] = $theme_options[$demo_name]['benariz_menu_color_hover'];
          $options['benariz_header_top_background_color'] = $theme_options[$demo_name]['benariz_header_top_background_color'];
          $options['benariz_header_top_text_color'] = $theme_options[$demo_name]['benariz_header_top_text_color'];
          $options['benariz_header_top_link_hover_color'] = $theme_options[$demo_name]['benariz_header_top_link_hover_color'];
          $options['benariz_header_top_menu_color'] = $theme_options[$demo_name]['benariz_header_top_menu_color'];
          $options['benariz_header_top_menu_hover_color'] = $theme_options[$demo_name]['benariz_header_top_menu_hover_color'];
          $options['benariz_price_color'] = $theme_options[$demo_name]['benariz_price_color'];
          $options['benariz_sale_price_color'] = $theme_options[$demo_name]['benariz_sale_price_color'];
          $options['benariz_rating_color'] = $theme_options[$demo_name]['benariz_rating_color'];
          $options['benariz_rating_text_color'] = $theme_options[$demo_name]['benariz_rating_text_color'];
          $options['benariz_breadcrumb_text_color'] = $theme_options[$demo_name]['benariz_breadcrumb_text_color'];

          $options['benariz_body_font']     = $theme_options[$demo_name]['benariz_body_font'];
          $options['benariz_heading_font']     = $theme_options[$demo_name]['benariz_heading_font'];
          $options['benariz_button_font']     = $theme_options[$demo_name]['benariz_button_font'];
          $options['benariz_manu_font']     = $theme_options[$demo_name]['benariz_manu_font'];

          update_option($redux_option_name, $options);

           // **Force Redux to refresh its options panel**
          //  if (class_exists('ReduxFramework')) {
          //   $redux_instance = new ReduxFramework([], $options);
          //   $redux_instance->set_options($options);
          //  }
      }

      // Define homepage titles based on demo name
      $home_pages = [
          'Electronics Demo' => 'Home - Electronics',
          'Fashion Demo'     => 'Home',
          'Jewellery Demo'   => 'Home – Jewellery',
      ];

      // Set homepage dynamically
      if (isset($home_pages[$demo_name])) {
          $homepage = get_page_by_title($home_pages[$demo_name]);
          if ($homepage) {
              update_option('page_on_front', $homepage->ID);
              update_option('show_on_front', 'page');
          }
      }

      // Set the blog page (optional)
      $blog_page = get_page_by_title('Blog');
      if ($blog_page) {
          update_option('page_for_posts', $blog_page->ID);
      }

      // Set the primary menu dynamically
      $menu_name = 'Primary'; // Change this if your theme has a different menu location
      $menu = get_term_by('name', $menu_name, 'nav_menu');
      if ($menu) {
          set_theme_mod('nav_menu_locations', [
              'primary' => $menu->term_id, 
          ]);
      }
  }
}
add_action('ocdi/after_import', 'set_homepage_and_menu_after_import');


		
?>