<?php
/**
 * ReduxFramework Sample Config File
 * For full documentation, please visit: http://devs.redux.io/
 *
 * @package Redux Framework
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Redux' ) ) {
	return;
}

// This is your option name where all the Redux data is stored.
$opt_name = 'benariz_option';  // YOU MUST CHANGE THIS.  DO NOT USE 'benariz_option' IN YOUR PROJECT!!!

// Uncomment to disable demo mode.
/* Redux::disable_demo(); */  // phpcs:ignore Squiz.PHP.CommentedOutCode

$dir = __DIR__ . DIRECTORY_SEPARATOR;

/*
 * --> Used within different fields. Simply examples. Search for ACTUAL DECLARATION for field examples
 */

// Background Patterns Reader.
$sample_patterns_path = Redux_Core::$dir . '../sample/patterns/';
$sample_patterns_url  = Redux_Core::$url . '../sample/patterns/';
$sample_patterns      = array();

if ( is_dir( $sample_patterns_path ) ) {
	$sample_patterns_dir = opendir( $sample_patterns_path );

	if ( $sample_patterns_dir ) {

		// phpcs:ignore WordPress.CodeAnalysis.AssignmentInCondition
		while ( false !== ( $sample_patterns_file = readdir( $sample_patterns_dir ) ) ) {
			if ( stristr( $sample_patterns_file, '.png' ) !== false || stristr( $sample_patterns_file, '.jpg' ) !== false ) {
				$name              = explode( '.', $sample_patterns_file );
				$name              = str_replace( '.' . end( $name ), '', $sample_patterns_file );
				$sample_patterns[] = array(
					'alt' => $name,
					'img' => $sample_patterns_url . $sample_patterns_file,
				);
			}
		}
	}
}

// Used to except HTML tags in description arguments where esc_html would remove.
$kses_exceptions = array(
	'a'      => array(
		'href' => array(),
	),
	'strong' => array(),
	'br'     => array(),
	'code'   => array(),
);

$redux_url = '';
if( class_exists('ReduxFramework') ){
	$redux_url = ReduxFramework::$_url;
}

$header_layout_options = array();
$header_image_folder = get_template_directory_uri() . '/admin/assets/images/headers/';
for( $i = 1; $i <= 6; $i++ ){
	$header_layout_options['v' . $i] = array(
		'alt'  => sprintf(esc_html__('Header Layout %s', 'benariz'), $i)
		,'img' => $header_image_folder . 'header_v'.$i.'.png'
	);
}

require_once ('register_sidebar.php');
$sidebar_options = array();
$default_sidebars = benariz_get_list_sidebars();
if( is_array($default_sidebars) ){
	foreach( $default_sidebars as $key => $_sidebar ){
		$sidebar_options[$_sidebar['id']] = $_sidebar['name'];
	}
}

/*
 * ---> BEGIN ARGUMENTS
 */

/**
 * All the possible arguments for Redux.
 * For full documentation on arguments, please refer to: https://devs.redux.io/core/arguments/
 */
$theme = wp_get_theme(); // For use with some settings. Not necessary.

// TYPICAL -> Change these values as you need/desire.
$args = array(
	// This is where your data is stored in the database and also becomes your global variable name.
	'opt_name'                  => $opt_name,

	// Name that appears at the top of your panel.
	'display_name'              => $theme->get( 'Name' ),

	// Version that appears at the top of your panel.
	'display_version'           => $theme->get( 'Version' ),

	// Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only).
	'menu_type'                 => 'menu',

	// Show the sections below the admin menu item or not.
	'allow_sub_menu'            => true,

	// The text to appear in the admin menu.
	'menu_title'                => esc_html__( 'Theme Settings', 'benariz' ),

	// The text to appear on the page title.
	'page_title'                => esc_html__( 'Theme Settings', 'benariz' ),

	// Disable to create your own Google fonts loader.
	'disable_google_fonts_link' => false,

	// Show the panel pages on the admin bar.
	'admin_bar'                 => false,

	// Icon for the admin bar menu.
	'admin_bar_icon'            => 'dashicons-portfolio',

	// Priority for the admin bar menu.
	'admin_bar_priority'        => 50,

	// Sets a different name for your global variable other than the opt_name.
	'global_variable'           => $opt_name,

	// Show the time the page took to load, etc. (forced on while on localhost or when WP_DEBUG is enabled).
	'dev_mode'                  => false,

	// Enable basic customizer support.
	'customizer'                => false,

	// Allow the panel to open expanded.
	'open_expanded'             => false,

	// Disable the save warning when a user changes a field.
	'disable_save_warn'         => false,

	// Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
	'page_priority'             => 90,

	// For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters.
	'page_parent'               => 'themes.php',

	// Permissions needed to access the options panel.
	'page_permissions'          => 'manage_options',

	// Specify a custom URL to an icon.
	'menu_icon'                 => '',

	// Force your panel to always open to a specific tab (by id).
	'last_tab'                  => '',

	// Icon displayed in the admin panel next to your menu_title.
	'page_icon'                 => 'icon-themes',

	// Page slug used to denote the panel, will be based off page title, then menu title, then opt_name if not provided.
	'page_slug'                 => $opt_name,

	// On load save the defaults to DB before user clicks save.
	'save_defaults'             => true,

	// Display the default value next to each field when not set to the default value.
	'default_show'              => false,

	// What to print by the field's title if the value shown is default.
	'default_mark'              => '*',

	// Shows the Import/Export panel when not used as a field.
	'show_import_export'        => true,

	// The time transients will expire when the 'database' arg is set.
	'transient_time'            => 60 * MINUTE_IN_SECONDS,

	// Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output.
	'output'                    => true,

	// Allows dynamic CSS to be generated for customizer and google fonts,
	// but stops the dynamic CSS from going to the page head.
	'output_tag'                => true,

	// Disable the footer credit of Redux. Please leave if you can help it.
	'footer_credit'             => '',

	// If you prefer not to use the CDN for ACE Editor.
	// You may download the Redux Vendor Support plugin to run locally or embed it in your code.
	'use_cdn'                   => true,

	// Set the theme of the option panel.  Use 'wp' to use a more modern style, default is classic.
	'admin_theme'               => 'wp',

	// Enable or disable flyout menus when hovering over a menu with submenus.
	'flyout_submenus'           => true,

	// Mode to display fonts (auto|block|swap|fallback|optional)
	// See: https://developer.mozilla.org/en-US/docs/Web/CSS/@font-face/font-display.
	'font_display'              => 'swap',

	// HINTS.
	'hints'                     => array(
		'icon'          => 'el el-question-sign',
		'icon_position' => 'right',
		'icon_color'    => 'lightgray',
		'icon_size'     => 'normal',
		'tip_style'     => array(
			'color'   => 'red',
			'shadow'  => true,
			'rounded' => false,
			'style'   => '',
		),
		'tip_position'  => array(
			'my' => 'top left',
			'at' => 'bottom right',
		),
		'tip_effect'    => array(
			'show' => array(
				'effect'   => 'slide',
				'duration' => '500',
				'event'    => 'mouseover',
			),
			'hide' => array(
				'effect'   => 'slide',
				'duration' => '500',
				'event'    => 'click mouseleave',
			),
		),
	),

	// FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
	// Possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
	'database'                  => '',
	'network_admin'             => true,
	'search'                    => true,
);


// ADMIN BAR LINKS -> Setup custom links in the admin bar menu as external items.
// PLEASE CHANGE THESE SETTINGS IN YOUR THEME BEFORE RELEASING YOUR PRODUCT!!
// If these are left unchanged, they will not display in your panel!
$args['admin_bar_links'][] = array(
	'id'    => 'redux-docs',
	'href'  => '//devs.redux.io/',
	'title' => __( 'Documentation', 'benariz' ),
);

$args['admin_bar_links'][] = array(
	'id'    => 'redux-support',
	'href'  => '//github.com/ReduxFramework/redux-framework/issues',
	'title' => __( 'Support', 'benariz' ),
);

// SOCIAL ICONS -> Setup custom links in the footer for quick links in your panel footer icons.
// PLEASE CHANGE THESE SETTINGS IN YOUR THEME BEFORE RELEASING YOUR PRODUCT!!
// If these are left unchanged, they will not display in your panel!
$args['share_icons'][] = array(
	'url'   => '//github.com/ReduxFramework/ReduxFramework',
	'title' => 'Visit us on GitHub',
	'icon'  => 'el el-github',
);
$args['share_icons'][] = array(
	'url'   => '//www.facebook.com/pages/Redux-Framework/243141545850368',
	'title' => 'Like us on Facebook',
	'icon'  => 'el el-facebook',
);
$args['share_icons'][] = array(
	'url'   => '//twitter.com/reduxframework',
	'title' => 'Follow us on Twitter',
	'icon'  => 'el el-twitter',
);
$args['share_icons'][] = array(
	'url'   => '//www.linkedin.com/company/redux-framework',
	'title' => 'Find us on LinkedIn',
	'icon'  => 'el el-linkedin',
);

// Panel Intro text -> before the form.
if ( ! isset( $args['global_variable'] ) || false !== $args['global_variable'] ) {
	if ( ! empty( $args['global_variable'] ) ) {
		$v = $args['global_variable'];
	} else {
		$v = str_replace( '-', '_', $args['opt_name'] );
	}

	// translators:  Panel opt_name.
	$args['intro_text'] = '<p>' . sprintf( esc_html__( 'Did you know that Redux sets a global variable for you? To access any of your saved options from within your code you can use your global variable: $%1$s', 'benariz' ), '<strong>' . $v . '</strong>' ) . '<p>';
} else {
	$args['intro_text'] = '<p>' . esc_html__( 'This text is displayed above the options panel. It isn\'t required, but more info is always better! The intro_text field accepts all HTML.', 'benariz' ) . '</p>';
}

// Add content after the form.
$args['footer_text'] = '<p>' . esc_html__( 'This text is displayed below the options panel. It isn\'t required, but more info is always better! The footer_text field accepts all HTML.', 'benariz' ) . '</p>';

Redux::set_args( $opt_name, $args );

/*
 * ---> END ARGUMENTS
 */

/*
 * ---> START HELP TABS
 */
$help_tabs = array(
	array(
		'id'      => 'redux-help-tab-1',
		'title'   => esc_html__( 'Theme Information 1', 'benariz' ),
		'content' => '<p>' . esc_html__( 'This is the tab content, HTML is allowed.', 'benariz' ) . '</p>',
	),
	array(
		'id'      => 'redux-help-tab-2',
		'title'   => esc_html__( 'Theme Information 2', 'benariz' ),
		'content' => '<p>' . esc_html__( 'This is the tab content, HTML is allowed.', 'benariz' ) . '</p>',
	),
);
Redux::set_help_tab( $opt_name, $help_tabs );

// Set the help sidebar.
$content = '<p>' . esc_html__( 'This is the sidebar content, HTML is allowed.', 'benariz' ) . '</p>';

Redux::set_help_sidebar( $opt_name, $content );

/*
 * <--- END HELP TABS
 */

/*
 * ---> START SECTIONS
 */

// -> START Basic Fields
Redux::set_section(
	$opt_name,
	array(
		'title'            => esc_html__( 'Preloader', 'benariz' ),
		'id'               => 'benariz_preloader',
		'desc'             => esc_html__( 'This option is for preloader', 'benariz' ),
		'customizer_width' => '400px',
		'icon'             => 'el el-home',
	)
);
Redux::set_section(
	$opt_name,
	array(
		'title'            => esc_html__( 'Preloader', 'benariz' ),
		'id'               => 'softzino_preloader_option',
		'subsection'       => true,
		'customizer_width' => '450px',
		//'desc'             => esc_html__( 'Soft For full documentation on this field, visit: ', 'benariz' ) . '<a href="https://devs.redux.io/core-fields/checkbox.html" target="_blank">https://devs.redux.io/core-fields/checkbox.html</a>',
		'fields'           => array(
			array(
				'id'       => 'softzino_preloader_text',
				'type'     => 'text',
				'title'    => esc_html__( 'Preloader Text', 'benariz' ),
				'subtitle' => esc_html__( 'Change your preloader text', 'benariz' ),
				//'desc'     => esc_html__( 'This is the description field, again good for additional info.', 'benariz' ),
				'default'  => 'Cancell preloader', // 1 = on | 0 = off.
			),
			array(
				'id'          => 'softzino_preloader_color',
				'type'        => 'color',
				'output'      => array(
					'color'     => '.test-title',
					'important' => true,
				),
				'title'       => esc_html__( 'Site Title Color', 'benariz' ),
				'subtitle'    => esc_html__( 'Pick a title color for the theme (default: #000).', 'benariz' ),
				'default'     => '#000000',
				// 'color_alpha' => true,
				'transparent' => false,
				'validate'    => 'color',
			),
            
            array(
				'id'       => 'softzino_preloader_subtitle',
				'type'     => 'text',
				'title'    => esc_html__( 'Preloader Subtitle', 'benariz' ),
				'subtitle' => esc_html__( 'Change your preloader subtitle', 'benariz' ),
				//'desc'     => esc_html__( 'This is the description field, again good for additional info.', 'benariz' ),
				'default'  => 'Subtitle', // 1 = on | 0 = off.
			),
		),
	)
);


Redux::set_section(
	$opt_name,
	array(
		'title'      => esc_html__( 'SoftZino Multi Text', 'benariz' ),
		'id'         => 'basic-multi-text',
		'desc'       => esc_html__( 'For full documentation on this field, visit: ', 'benariz' ) . '<a href="https://devs.redux.io/core-fields/multi-text.html" target="_blank">https://devs.redux.io/core-fields/multi-text.html</a>',
		'subsection' => true,
		'fields'     => array(
			array(
				'id'       => 'opt-multitext',
				'type'     => 'multi_text',
				'title'    => esc_html__( 'Multi Text Option', 'benariz' ),
				'subtitle' => esc_html__( 'Field subtitle', 'benariz' ),
				'desc'     => esc_html__( 'Field Description', 'benariz' ),
			),
		),
	)
);



//require_once Redux_Core::$dir . '../sample/sections/basic-fields/checkbox.php';
require_once Redux_Core::$dir . '../sample/sections/basic-fields/radio.php';
require_once Redux_Core::$dir . '../sample/sections/basic-fields/sortable.php';
require_once Redux_Core::$dir . '../sample/sections/basic-fields/text.php';
//require_once Redux_Core::$dir . '../sample/sections/basic-fields/multi-text.php';
require_once Redux_Core::$dir . '../sample/sections/basic-fields/password.php';
require_once Redux_Core::$dir . '../sample/sections/basic-fields/textarea.php';

// -> START Header.
Redux::set_section(
	$opt_name,
	array(
		'title'            => esc_html__( 'Header', 'benariz' ),
		'id'               => 'benariz_header',
		'customizer_width' => '500px',
		'icon'             => 'el el-lines',
		'fields'           => array(
			array(
				'id'        => 'benariz_header_layout',
				'type'     => 'select_image',
				'title'    => esc_html__( 'Header Layout', 'benariz' ),
				'subtitle' => '',
				'desc'     => '',
				// 'options'  => array(
				// 	array (
				// 		'alt'  => 'Image Name 1',
				// 		'img' => 'http://elementor-widgets-development.local/wp-content/uploads/2024/07/hoodie_1_back.jpg',
				// 	),
				// 	array (
				// 		'alt'  => 'Image Name 2',
				// 		'img' => 'http://elementor-widgets-development.local/wp-content/uploads/2024/07/poster_5_up.jpg',
				// 	)
				// ),
				//'default'  => $url_to_img_1,
				'options'  => $header_layout_options,
				'default'  => 'v1',
			),
			array(
				'id'       => 'benariz-promo-switch',
				'type'     => 'switch',
				'title'    => esc_html__( 'Enable promo banner', 'benariz' ),
				'default'  => false,
				'on'       => 'Enabled',
				'off'      => 'Disabled',
			),
			array(
				'id'       => 'benariz-promo-text',
				'type'     => 'text',
				'required' => array( 'benariz-promo-switch', '=', true ),
				'title'    => esc_html__( 'Promo Text', 'benariz' ),
				'subtitle' => esc_html__( 'Change your promo text', 'benariz' ),
				//'desc'     => esc_html__( 'This is the description field, again good for additional info.', 'benariz' ),
				'default'  => 'Add promot text here', // 1 = on | 0 = off.
			),
			array(
				'id'                => 'opt-typography-promo-text',
				'type'              => 'typography',
				'required' => array( 'benariz-promo-switch', '=', true ),
				'title'             => esc_html__( 'Promo text Font', 'benariz' ),
				'subtitle'          => esc_html__( 'Specify the promo text font properties.', 'benariz' ),
				'google'            => true,
				'font_family_clear' => false,
				'text-shadow'       => true,
				'color_alpha'       => true,
				'margin-top'        => true,
				'margin-bottom'     => true,
				'default'           => array(
					'color'         => '',
					'font-size'     => '30px',
					'font-family'   => 'Arial, Helvetica, sans-serif',
					'font-weight'   => 'Normal',
					'margin-top'    => '20px',
					'margin-bottom' => '20px',
				),
				'output'            => array( '.header .promo-text' ),
			),
			array(
				'id'       => 'benariz-header-topbar',
				'type'     => 'switch',
				'title'    => esc_html__( 'Header Topbar', 'benariz' ),
				'default'  => true,
				'on'       => 'Enabled',
				'off'      => 'Disabled',
			),
			array(
				'id'       => 'benariz-contact-email',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Email', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Email', 'benariz' ),
				'default'  => 'support@benariz.com',
			),
			array(
				'id'       => 'benariz-opening-day',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Opening Day', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Opening Day', 'benariz' ),
				'default'  => 'Mon-Fri',
			),
			array(
				'id'       => 'benariz-opening-hour',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Opening Hour', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Opening Hour', 'benariz' ),
				'default'  => '8:00am-7:00pm',
			),
			array(
				'id'       => 'benariz-topbar-text-1',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Promo Text 1', 'benariz' ),
				'subtitle' => esc_html__( 'Change your promo text', 'benariz' ),
				'default'  => "World's Fastest Online Shopping Destination",
			),
			array(
				'id'       => 'benariz-topbar-text-2',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Promo Text 2', 'benariz' ),
				'subtitle' => esc_html__( 'Change your promo text', 'benariz' ),
				'default'  => "Shop the latest trends at unbeatable prices!",
			),
			array(
				'id'       => 'benariz-topbar-text-3',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Promo Text 3', 'benariz' ),
				'subtitle' => esc_html__( 'Change your promo text', 'benariz' ),
				'default'  => "Fast, reliable shipping right to your door.",
			),
			array(
				'id'       => 'benariz-location-icon',
				'type'     => 'icon_select',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Icon', 'benariz' ),
				'subtitle' => esc_html__( 'Select your icon', 'benariz' ),
				'default'  => 'ri-map-pin-line',
				'stylesheet' => array(
					 array(
						'url'    => 'https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css',
						'title'  => 'Remix Icons',
						'prefix' => 'ri',
					),
				)
			),
			array(
				'id'       => 'benariz-location-text',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Location Text', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your location text', 'benariz' ),
				'default'  => 'Find Store Location',
			),

			array(
				'id'       => 'benariz-location-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Location URL', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your location URL', 'benariz' ),
				'default'  => '#',
			),
			array(
				'id'       => 'benariz-contact-no',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Contact No', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your contact number', 'benariz' ),
				'default'  => '5098478119',
			),
			array(
				'id'       => 'benariz-button-text',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Button Text', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your button text', 'benariz' ),
				'default'  => 'See Our Special Offers',
			),
			array(
				'id'       => 'benariz-button-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Button Url', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your button url', 'benariz' ),
				'default'  => '#',
			),
			array(
				'id'       => 'benariz-facebook-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Facebook Url', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Facebook url', 'benariz' ),
				'default'  => '#',
			),
			array(
				'id'       => 'benariz-intagram-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Instagram Url', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Instagram url', 'benariz' ),
				'default'  => '#',
			),
			array(
				'id'       => 'benariz-linkedin-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'Linkedin Url', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your Linkedin url', 'benariz' ),
				'default'  => '#',
			),
			array(
				'id'       => 'benariz-x-url',
				'type'     => 'text',
				'required' => array( 'benariz-header-topbar', '=', true ),
				'title'    => esc_html__( 'X Url', 'benariz' ),
				'subtitle' => esc_html__( 'Enter your X url', 'benariz' ),
				'default'  => '#',
			),
			// array(
			// 	'id'       => 'benariz-search-icon',
			// 	'type'     => 'media',
			// 	'title'    => esc_html__( 'Change Search Icon', 'benariz' ),
			// 	'subtitle' => esc_html__( 'Upload your search icon', 'benariz' ),
			// 	'default'  => array( 'url' => get_template_directory_uri() . '/assets/img/icon/search-refraction.png' ),
			// ),
			// array(
			// 	'id'       => 'benariz-wishlist-icon',
			// 	'type'     => 'media',
			// 	'title'    => esc_html__( 'Change Wishlist Icon', 'benariz' ),
			// 	'subtitle' => esc_html__( 'Upload your wishlish icon', 'benariz' ),
			// 	'default'  => array( 'url' => get_template_directory_uri() . '/assets/img/icon/wishlist.png' ),
			// ),
			// array(
			// 	'id'       => 'benariz-cart-icon',
			// 	'type'     => 'media',
			// 	'title'    => esc_html__( 'Change Cart Icon', 'benariz' ),
			// 	'subtitle' => esc_html__( 'Upload your cart icon', 'benariz' ),
			// 	'default'  => array( 'url' => get_template_directory_uri() . '/assets/img/icon/shop.png' ),
			// ),
			// array(
			// 	'id'       => 'benariz-user-icon',
			// 	'type'     => 'media',
			// 	'title'    => esc_html__( 'Change User Icon', 'benariz' ),
			// 	'subtitle' => esc_html__( 'Upload your user icon', 'benariz' ),
			// 	'default'  => array( 'url' => get_template_directory_uri() . '/assets/img/icon/account.png' ),
			// ),
			array(
				'id'       => 'benariz-hotline-number',
				'type'     => 'text',
				'title'    => esc_html__( 'Hotline Number', 'benariz' ),
				'subtitle' => esc_html__( 'Add your hotline number', 'benariz' ),
				'default'  => '509-847-8119',
			),
			array(
				'id'       => 'benariz-support-text',
				'type'     => 'text',
				'title'    => esc_html__( 'Support Text', 'benariz' ),
				'subtitle' => esc_html__( 'Add your support text', 'benariz' ),
				'default'  => '24/7 Support Center',
			),
		),
	)
);

// -> START Typography.
Redux::set_section(
    $opt_name,
    array(
        'title'            => esc_html__( 'Typography', 'benariz' ),
        'id'               => 'benariz_typography',
        'customizer_width' => '500px',
        'icon'             => 'el el-font',
        'fields'           => array(
            array(
                'id'                => 'benariz_body_font',
                'type'              => 'typography',
                'title'             => esc_html__( 'Body Font', 'benariz' ),
                'subtitle'          => esc_html__( 'Specify the body font properties.', 'benariz' ),
                'units'             => 'px',
                'google'            => true,
                'all_styles'        => true,
                'text-shadow'       => false,
                'text-align'        => false,
                'color'             => false,
                'font-size'         => true,
                'font-weight'       => true,
                'letter-spacing'    => false,
                'default'           => array(
                    'font-family'    => 'Poppins', 
                    'font-weight'    => '400',
					'font-size'      => '18px',
                    'line-height'    => '28px',
                    'letter-spacing' => '1px',
                    'google'         => true,
                ),
                //'output'            => array( '.header .promo-text' ),
            ),
			array(
                'id'                => 'benariz_heading_font',
                'type'              => 'typography',
                'title'             => esc_html__( 'Heading Font', 'benariz' ),
                'subtitle'          => esc_html__( 'Specify the heading font properties.', 'benariz' ),
                'units'             => 'px',
                'google'            => true,
                'all_styles'        => true,
                'text-shadow'       => false,
                'text-align'        => false,
                'color'             => false,
                'font-size'         => false,
                'font-weight'       => true,
                'letter-spacing'    => false,
                'default'           => array(
                    'font-family'    => 'Poppins', // Example Google Font
                    'font-weight'    => '600',
                    'line-height'    => '',
                    'letter-spacing' => '',
                    'google'         => true,
                ),
                //'output'            => array( '.header .promo-text' ),
            ),
			array(
                'id'                => 'benariz_button_font',
                'type'              => 'typography',
                'title'             => esc_html__( 'Button Font', 'benariz' ),
                'subtitle'          => esc_html__( 'Specify the button font properties.', 'benariz' ),
                'units'             => 'px',
                'google'            => true,
                'all_styles'        => true,
                'text-shadow'       => false,
                'text-align'        => false,
                'color'             => false,
                'font-size'         => true,
                'font-weight'       => true,
                'letter-spacing'    => false,
                'default'           => array(
                    'font-family'    => 'Poppins', // Example Google Font
                    'font-weight'    => '400',
					'font-size'      => '18px',
                    'line-height'    => '28px',
                    'letter-spacing' => '',
                    'google'         => true,
                ),
                //'output'            => array( '.header .promo-text' ),
            ),
			array(
                'id'                => 'benariz_menu_font',
                'type'              => 'typography',
                'title'             => esc_html__( 'Menu Font', 'benariz' ),
                'subtitle'          => esc_html__( 'Specify the menu font properties.', 'benariz' ),
                'units'             => 'px',
                'google'            => true,
                'all_styles'        => true,
                'text-shadow'       => false,
                'text-align'        => false,
                'color'             => false,
                'font-size'         => true,
                'font-weight'       => true,
                'letter-spacing'    => false,
                'default'           => array(
                    'font-family'    => 'Poppins', // Example Google Font
                    'font-weight'    => '400',
					'font-size'      => '18px',
                    'line-height'    => '28px',
                    'letter-spacing' => ' ',
                    'google'         => true,
                ),
                //'output'            => array( '.header .promo-text' ),
            ),
			array(
				'id'        => 'section-font-size'
				,'type'     => 'section'
				,'title'    => esc_html__( 'FONT SIZE', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			),
			array(
				'id'       			=> 'benariz_fs_h1_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H1', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '80px'
					,'line-height'      => '90px'
					,'google'	   		=> false
				)
			),
			array(
				'id'       			=> 'benariz_fs_h2_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H2', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '60px'
					,'line-height'      => '70px'
					,'google'	   		=> false
				)
			),
			array(
				'id'       			=> 'benariz_fs_h3_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H3', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '48px'
					,'line-height'      => '58px'
					,'google'	   		=> false
				)
			),
			array(
				'id'       			=> 'benariz_fs_h4_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H4', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '32px'
					,'line-height'      => '42px'
					,'google'	   		=> false
				)
			),
			array(
				'id'       			=> 'benariz_fs_h5_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H5', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'line-height'		=> ''
					,'font-size'   		=> '24px'
					,'line-height'      => '34px'
					,'google'	   		=> false
				)
			),
			array(
				'id'       			=> 'benariz_fs_h6_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H6', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'line-height'   	=>''
					,'font-size'   		=> '20px'
					,'line-height'      => '30px'
					,'google'	   		=> false
				)
			),
			array(
				'id'        => 'section-font-sizes-responsive'
				,'type'     => 'section'
				,'title'    => esc_html__( 'RESPONSIVE FONT SIZE', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			),
			array(
				'id'      => 'info-font-size-tablet'
				,'type'   => 'info'
				,'notice' => false
				,'title'  => esc_html__( 'Tablet', 'benariz' )
				,'desc'   => ''
			),
			array(
				'id'       			=> 'benariz_fs_body_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'Body', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'line-height'      => '28px'
					,'font-size'   		=> '18px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_fs_button_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'Button', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'line-height'      => '28px'
					,'font-size'   		=> '18px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h1_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H1', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '65px'
					,'line-height'      => '70px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h2_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H2', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '40px'
					,'line-height'      => '50px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h3_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H3', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '38px'
					,'line-height'      => '48px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h4_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H4', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '32px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h5_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H5', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '24px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h6_ipad_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H6', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '20px'
					,'google'	   		=> false
				)
			),
			array(
				'id'      => 'info-font-size-mobile'
				,'type'   => 'info'
				,'notice' => false
				,'title'  => esc_html__( 'Mobile', 'benariz' )
				,'desc'   => ''
			)
			,array(
				'id'       			=> 'benariz_h1_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H1', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '40px'
					,'line-height'      => '50px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h2_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H2', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '48px'
					,'line-height'      => '58px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h3_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H3', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '38px'
					,'line-height'      => '48px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h4_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H4', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '32px'
					,'line-height'      => '42px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h5_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H5', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '24px'
					,'line-height'      => '34px'
					,'google'	   		=> false
				)
			)
			,array(
				'id'       			=> 'benariz_h6_mobile_font'
				,'type'     		=> 'typography'
				,'title'    		=> esc_html__( 'H6', 'benariz' )
				,'subtitle' 		=> ''
				,'class' 			=> 'typography-no-preview'
				,'google'   		=> false
				,'font-family'  	=> false
				,'font-weight'  	=> false
				,'font-style'   	=> false
				,'letter-spacing' 	=> false
				,'line-height' 		=> true
				,'text-align'  	 	=> false
				,'color'   			=> false
				,'preview'			=> array('always_display' => false)
				,'default'  		=> array(
					'font-family'  		=> ''
					,'font-weight' 		=> ''
					,'font-size'   		=> '20px'
					,'line-height'      => '30px'
					,'google'	   		=> false
				)
			)
        ),
    )
);

// -> START Color Scheme.
Redux::set_section(
    $opt_name,
    array(
        'title'            => esc_html__( 'Color Palette', 'benariz' ),
        'id'               => 'benariz_color_scheme',
        'customizer_width' => '500px',
        'icon'             => 'el-icon-edit',
        'fields'           => array(
			array(
				'id'        => 'section-general-colors'
				,'type'     => 'section'
				,'title'    => esc_html__( 'Main Colors', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)
			,array(
				'id'       => 'benariz_primary_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Primary Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_text_color_in_bg_primary'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Secondery Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#002366'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#70747D'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_heading_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Heading Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#002366'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_gray_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Gray Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#414652'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_menu_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Menu Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#ffffff'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_menu_color_hover'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Manu Color Hover', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#f04a00'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'      => 'button-colors'
				,'type'   => 'info'
				,'notice' => false
				,'title'  => esc_html__( 'Button', 'benariz' )
				,'desc'   => ''
			)
			,array(
				'id'       => 'benariz_button_bg'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Background Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_button_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#ffffff'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_button_border'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Border Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'      => 'button-hover-colors'
				,'type'   => 'info'
				,'notice' => false
				,'title'  => esc_html__( 'Button Hover', 'benariz' )
				,'desc'   => ''
			)
			,array(
				'id'       => 'benariz_button_hover_bg'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Background Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#ffffff'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_button_text_hover_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_button_hover_border'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Border Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			)

				,array(
					'id'        => 'section-product-colors'
					,'type'     => 'section'
					,'title'    => esc_html__( 'Product', 'benariz' )
					,'subtitle' => ''
					,'indent'   => false
				)
				,array(
					'id'      => 'info-product-price-color'
					,'type'   => 'info'
					,'notice' => false
					,'title'  => esc_html__( 'Price', 'benariz' )
					,'desc'   => ''
				)
				,array(
					'id'       => 'benariz_price_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Product Price Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#dd2831'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_sale_price_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Product Price Sale Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#848484'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'      => 'info-product-rating-color'
					,'type'   => 'info'
					,'notice' => false
					,'title'  => esc_html__( 'Rating', 'benariz' )
					,'desc'   => ''
				)
				,array(
					'id'       => 'benariz_rating_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Product Rating Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#FDB022'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_rating_text_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Product Rating Text Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#f04a00'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'      => 'info-product-label-color'
					,'type'   => 'info'
					,'notice' => false
					,'title'  => esc_html__( 'Product Label', 'benariz' )
					,'desc'   => ''
				)
				,array(
					'id'       => 'benariz_product_sale_label_text_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Sale Label Text Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#70747d'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_product_sale_label_bg_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Sale Label Background Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#ffffff'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_product_outstock_label_text_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'OutStock Label Text Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#5fa745'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'        => 'section-header-colors'
					,'type'     => 'section'
					,'title'    => esc_html__( 'HEADER', 'benariz' )
					,'subtitle' => ''
					,'indent'   => false
				)
				,array(
					'id'      => 'info-hd-top-colors'
					,'type'   => 'info'
					,'notice' => false
					,'title'  => esc_html__( 'Header Top', 'benariz' )
					,'desc'   => ''
				)
				,array(
					'id'       => 'benariz_header_top_background_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Background Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#111827'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_header_top_text_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Text Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#f5ba68'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_header_top_link_hover_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Text Hover Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#f04a00'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_header_top_menu_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Menu Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#F2F4F7'
						,'alpha'	=> 1
					)
				)
				,array(
					'id'       => 'benariz_header_top_menu_hover_color'
					,'type'     => 'color_rgba'
					,'title'    => esc_html__( 'Menu Hover Color', 'benariz' )
					,'subtitle' => ''
					,'default'  => array(
						'color' 	=> '#70747d'
						,'alpha'	=> 1
					)
				)
		),
		)
);

//-> START Breadcrumb Setting
Redux::set_section(
	$opt_name,
	array(
		'title'            => esc_html__( 'Breadcrumb Option', 'benariz' ),
        'id'               => 'benariz_breadcrumb_option',
        'customizer_width' => '500px',
        'icon'             => 'el el-lines',
		'fields'		   => array(
			array(
				'id'      => 'info-breadcrumb-colors'
				,'type'   => 'info'
				,'notice' => false
				,'title'  => esc_html__( 'Breadcrumb Colors', 'benariz' )
				,'desc'   => ''
			)
			,array(
				'id'       => 'benariz_breadcrumb_background_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb Background Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#f4f4f4'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_breadcrumb_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#000000'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_breadcrumb_link_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb Link Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#848484'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_breadcrumb_v3_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb v3 Text Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#ffffff'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'       => 'benariz_breadcrumb_v3_link_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb v3 Link Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#ffffff'
					,'alpha'	=> 1
				)
			),
		)
	)
);


$header_image_folder = get_template_directory_uri() . '/admin/assets/images/headers/';

// --> START Blog
Redux::set_section(
    $opt_name,
    array(	
        'title'            => esc_html__( 'Blog', 'benariz' ),
        'id'               => 'benariz_blog',
        'customizer_width' => '500px',
        'icon'             => 'el el-bullhorn',
        'fields'           => array(
			array(
				'id'        => 'benariz_blog_layout'
				,'type'     => 'image_select'
				,'title'    => esc_html__( 'Blog Layout', 'benariz' )
				,'subtitle' => esc_html__( 'This option is available when Front page displays the latest posts', 'benariz' )
				,'desc'     => ''
				,'options'  => array(
					'0-1-0' => array(
						'alt'  => esc_html__('Fullwidth', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/1col.png'
					)
					,'1-1-0' => array(
						'alt'  => esc_html__('Left Sidebar', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cl.png'
					)
					,'0-1-1' => array(
						'alt'  => esc_html__('Right Sidebar', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cr.png'
					)
				)
				,'default'  => '0-1-1'
			)
			,array(
				'id'       	=> 'benariz_blog_left_sidebar'
				,'type'     => 'select'
				,'required' => array( 'benariz_blog_layout', '=', '1-1-0')
				,'title'    => esc_html__( 'Left Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'blog-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'       	=> 'benariz_blog_right_sidebar'
				,'type'     => 'select'
				,'required' => array( 'benariz_blog_layout', '=', '0-1-1')
				,'title'    => esc_html__( 'Right Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'blog-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'       	=> 'benariz_blog_columns'
				,'type'     => 'select'
				,'title'    => esc_html__( 'Blog Columns', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => array(
					1	=> 1
					,2	=> 2
					,3	=> 3
				)
				,'default'  => '2'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'        => 'benariz_blog_thumbnail'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Thumbnail', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_date'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Date', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_reading_time'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Reading Time', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_author'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Author', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_title'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Title', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_read_more'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Read More Button', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_total_view'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Total View', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_excerpt'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Excerpt', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_excerpt_strip_tags'
				,'type'     => 'switch'
				,'required' => array( 'benariz_blog_excerpt', '=', true)
				,'title'    => esc_html__( 'Blog Excerpt Strip All Tags', 'benariz' )
				,'subtitle' => esc_html__( 'Strip all html tags in Excerpt', 'benariz' )
				,'default'  => false
			)
			,array(
				'id'        => 'benariz_blog_excerpt_max_words'
				,'type'     => 'text'
				,'required' => array( 'benariz_blog_excerpt', '=', true)
				,'title'    => esc_html__( 'Blog Excerpt Max Words', 'benariz' )
				,'subtitle' => esc_html__( 'Input -1 to show full excerpt', 'benariz' )
				,'desc'     => ''
				,'default'  => '-1'
			)
			// ,array(
			// 	'id'        => 'benariz_blog_categories'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Blog Categories', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => false
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )
		
			,array(
				'id'        => 'section-blog-details'
				,'type'     => 'section'
				,'title'    => esc_html__( 'Blog Details', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)
			,array(
				'id'        => 'benariz_blog_details_layout'
				,'type'     => 'image_select'
				,'title'    => esc_html__( 'Blog Details Layout', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => array(
					'0-1-0' => array(
						'alt'  => esc_html__('Fullwidth', 'benariz')
						,'img' => $redux_url . 'assets/img/1col.png'
					)
					,'1-1-0' => array(
						'alt'  => esc_html__('Left Sidebar', 'benariz')
						,'img' => $redux_url . 'assets/img/2cl.png'
					)
					,'0-1-1' => array(
						'alt'  => esc_html__('Right Sidebar', 'benariz')
						,'img' => $redux_url . 'assets/img/2cr.png'
					)
				)
				,'default'  => '0-1-1'
			)
			,array(
				'id'       	=> 'benariz_blog_details_left_sidebar'
				,'type'     => 'select'
				,'required' => array( 'benariz_blog_details_layout', '=', '1-1-0')
				,'title'    => esc_html__( 'Left Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'blog-detail-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'       	=> 'benariz_blog_details_right_sidebar'
				,'type'     => 'select'
				,'required' => array( 'benariz_blog_details_layout', '=', '0-1-1')
				,'title'    => esc_html__( 'Right Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'blog-detail-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'        => 'benariz_blog_details_thumbnail'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Thumbnail', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_date'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Date', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_reading_time'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Reading Time', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_author'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Author', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_total_views'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Total Views', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_title'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Title', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_content'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Content', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_tags'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Tags', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_sharing'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Sharing', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_author_box'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Author Box', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_navigation'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Navigation', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_blog_details_comment'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Blog Comment', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
		),
		)
);

// --> START Shop/Product Category

Redux::set_section(
    $opt_name,
    array(
        'title'            => esc_html__( 'Shop/Product Category', 'benariz' ),
        'id'               => 'benariz_shop_prod_layout',
        'customizer_width' => '500px',
        'icon'             => 'el el-gift',
        'fields'           => array(
			array(
				'id'        => 'benariz_prod_cat_layout'
				,'type'     => 'image_select'
				,'title'    => esc_html__( 'Shop/Product Category Layout', 'benariz' )
				,'subtitle' => esc_html__( 'Sidebar is only available if Filter Widget Area is disabled', 'benariz' )
				,'desc'     => ''
				,'options'  => array(
					'0-1-0' => array(
						'alt'  => esc_html__('Fullwidth', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/1col.png'
					)
					,'1-1-0' => array(
						'alt'  => esc_html__('Left Sidebar', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cl.png'
					)
					,'0-1-1' => array(
						'alt'  => esc_html__('Right Sidebar', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cr.png'
					)
				)
				,'default'  => '1-1-0'
		
			),
			array(
				'id'       	=> 'benariz_prod_cat_left_sidebar'
				,'required' => array( 'benariz_prod_cat_layout', '=', '1-1-0')
				,'type'     => 'select'
				,'title'    => esc_html__( 'Left Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'product-category-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'       	=> 'benariz_prod_cat_right_sidebar'
				,'required' => array( 'benariz_prod_cat_layout', '=', '0-1-1')
				,'type'     => 'select'
				,'title'    => esc_html__( 'Right Sidebar', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => $sidebar_options
				,'default'  => 'product-category-sidebar'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			),
			array(
				'id'        => 'section-shop-filters'
				,'type'     => 'section'
				,'title'    => esc_html__( 'SORT & FILTERS', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)
			,array(
				'id'       	=> 'benariz_prod_cat_columns'
				,'type'     => 'select'
				,'title'    => esc_html__( 'Product Columns', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'options'  => array(
					'2'			=> '2'
					,'3'		=> '3'
					,'4'		=> '4'
					,'6'		=> '6'
				)
				,'default'  => '3'
				,'select2'	=> array('allowClear' => false, 'minimumResultsForSearch' => 'Infinity')
			)
			,array(
				'id'        => 'benariz_prod_cat_per_page'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Products Per Page', 'benariz' )
				,'subtitle' => esc_html__( 'Number of products per page', 'benariz' )
				,'desc'     => ''
				,'default'  => '12'
			),
			array(
				'id'        => 'section-shop-product-options'
				,'type'     => 'section'
				,'title'    => esc_html__( 'PRODUCT OPTIONS', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)
			,array(
				'id'        => 'benariz_prod_cat_thumbnail'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Thumbnail', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_cat'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Categories', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_title'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Title', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_variation'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Variation', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_price'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Price', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_desc'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Short Description(List View)', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_cat_size'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Available Size(List View)', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			// ,array(
			// 	'id'        => 'benariz_prod_cat_label'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Product Label', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => true
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )
			// ,array(
			// 	'id'        => 'benariz_prod_cat_brand'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Product Brands', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => false
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )
			
			
			// ,array(
			// 	'id'        => 'benariz_prod_cat_sku'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Product SKU', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => false
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )
			// ,array(
			// 	'id'        => 'benariz_prod_cat_rating'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Product Rating', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => false
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )

			// ,array(
			// 	'id'        => 'benariz_prod_cat_add_to_cart'
			// 	,'type'     => 'switch'
			// 	,'title'    => esc_html__( 'Product Add To Cart Button', 'benariz' )
			// 	,'subtitle' => ''
			// 	,'default'  => true
			// 	,'on'		=> esc_html__( 'Show', 'benariz' )
			// 	,'off'		=> esc_html__( 'Hide', 'benariz' )
			// )
		)
	),
);

// --> START Product Details
Redux::set_section(
    $opt_name,
    array(
        'title'            => esc_html__( 'Product Details', 'benariz' ),
        'id'               => 'benariz_shop_prod_details',
        'customizer_width' => '500px',
        'icon'             => 'el el-info-circle',
        'fields'           => array(
			array(
				'id'        => 'benariz_prod_details_layout'
				,'type'     => 'image_select'
				,'title'    => esc_html__( 'Product Details Layout', 'benariz' )
				,'desc'     => ''
				,'options'  => array(
					'1-0' => array(
						'alt'  => esc_html__('Left Side Image', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cr.png'
					)
					,'0-1' => array(
						'alt'  => esc_html__('Right Side Image', 'benariz')
						,'img' => get_template_directory_uri() . '/admin/assets/images/2cl.png'
					)
					
				)
				,'default'  => '1-0'
		
			),
			array(
				'id'        => 'benariz_prod_breadcrumb'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Breadcrumb', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
			),
			array(
				'id'        => 'benariz_bg_breadcrumb'
				,'type'     => 'media'
				,'title'    => esc_html__( 'Breadcrumb Image', 'benariz' )
				,'subtitle' => '',
				'default'  => array( 'url' => get_template_directory_uri() . '/assets/img/shop-page/Catagory Background Banner.png' ),
			)
			,array(
				'id'       => 'benariz_breadcrumb_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb Background Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#f2f4f7'
					,'alpha'	=> 1
				)
			),
			array(
				'id'       => 'benariz_page_title_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Title Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#002366'
					,'alpha'	=> 1
				)
			),
			array(
				'id'       => 'benariz_breadcrumb_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Breadcrumb Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#F04A00'
					,'alpha'	=> 1
				)
			),
			array(
				'id'       => 'benariz_link_text_color'
				,'type'     => 'color_rgba'
				,'title'    => esc_html__( 'Link Color', 'benariz' )
				,'subtitle' => ''
				,'default'  => array(
					'color' 	=> '#414652'
					,'alpha'	=> 1
				)
			)
			,array(
				'id'        => 'benariz_prod_cat'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Categories', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_title'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Title', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_rating'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Rating', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_price'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Price', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_discount_percent'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Discount Percent', 'benariz' )
				,'subtitle' => esc_html__( 'Show discount percent next to the price', 'benariz' )
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
				,'required'	=> array( 'benariz_prod_price', 'equals', '1' )
			)
			,array(
				'id'        => 'benariz_prod_short_desc'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Short Description', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_availability'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Availability', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'       => 'benariz_add_to_cart_btn_text',
				'type'     => 'text',
				'title'    => esc_html__( 'Add to Cart Button Text', 'benariz' ),
				'subtitle' => esc_html__( 'Set custom text for the Add to Cart button', 'benariz' ),
				'default'  => esc_html__( 'Add to Cart', 'benariz' ),
			)
			,array(
				'id'        => 'benariz_buy_now_btn'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Buy Now Button', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_buy_now_btn_text',
				'type'      => 'text',
				'title'     => esc_html__( 'Buy Now Button Text', 'benariz' ),
				'subtitle'  => esc_html__( 'Set custom text for the Buy Now button', 'benariz' ),
				'default'   => esc_html__( 'Buy Now', 'benariz' ),
				'required'  => array( 'benariz_buy_now_btn', '=', '1' )
			)
			,array(
				'id'        => 'benariz_wishlist_btn'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Wishlist Button', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'       => 'benariz_wishlist_btn_text',
				'type'     => 'text',
				'title'    => esc_html__( 'Wishlist Product Button Text', 'benariz' ),
				'subtitle' => esc_html__( 'Set custom text for the Wishlist Product button', 'benariz' ),
				'default'  => esc_html__( 'Add to Wishlist', 'benariz' ),
				'required'  => array( 'benariz_wishlist_btn', '=', '1' )
			)
			,array(
				'id'        => 'benariz_compare_btn'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Compare Button', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'       => 'benariz_compare_btn_text',
				'type'     => 'text',
				'title'    => esc_html__( 'Compare Product Button Text', 'benariz' ),
				'subtitle' => esc_html__( 'Set custom text for the Compare Product button', 'benariz' ),
				'default'  => esc_html__( 'Compare Product', 'benariz' ),
				'required'  => array( 'benariz_compare_btn', '=', '1' )
			)
			,array(
				'id'        => 'benariz_selling_update'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Total Items Sold', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_sku'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product SKU', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_delivery'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Delivery', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_express_delivery'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Express Delivery', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_return'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Return Note', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_review_tab'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Review Tab', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_custom_tab'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Product Custom Tab', 'benariz' )
				,'subtitle' => ''
				,'default'  => false
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			,array(
				'id'        => 'benariz_prod_custom_tab_title'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Product Custom Tab Title', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Custom tab'
				,'required'  => array( 'benariz_prod_custom_tab', '=', '1' )
			)
			,array(
				'id'        => 'benariz_prod_custom_tab_content'
				,'type'     => 'editor'
				,'title'    => esc_html__( 'Product Custom Tab Content', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => esc_html__( 'Your custom content goes here. You can add the content for individual product', 'benariz' )
				,'args'     => array(
					'wpautop'        => false
					,'media_buttons' => true
					,'textarea_rows' => 5
					,'teeny'         => false
					,'quicktags'     => true
				)
				,'required'  => array( 'benariz_prod_custom_tab', '=', '1' )
			)
			,array(
				'id'        => 'benariz_prod_related'
				,'type'     => 'switch'
				,'title'    => esc_html__( 'Related Product', 'benariz' )
				,'subtitle' => ''
				,'default'  => true
				,'on'		=> esc_html__( 'Show', 'benariz' )
				,'off'		=> esc_html__( 'Hide', 'benariz' )
			)
			
			
			
			
		)
	),
);

// --> START Footer
Redux::set_section(
	$opt_name,
	array(
		'title'            => esc_html__( 'Footer', 'benariz' ),
		'id'               => 'benariz_footer',
		'customizer_width' => '500px',
		'icon'             => 'el el-lines',
		'fields'           => array(
			array(
				'id'       => 'benariz-footer-blocks',
				'type'     => 'select',
				'data'     => 'post',
				'args'     => array( 'post_type' =>  array( 'benariz_footer_areas'), 'numberposts' => -1 ),
				'title'    => esc_html__( 'Footer block', 'benariz' ),
				//'subtitle' => esc_html__( 'No validation can be done on this field type', 'benariz' ),
				'//desc'     => esc_html__( 'This is the description field, again good for additional info.', 'benariz' ),
			),
		),
	)
);

//Account Section
Redux::set_section(
    $opt_name,
    array(
        'title'            => esc_html__( 'Account', 'benariz' ),
        'id'               => 'benariz_account',
        'customizer_width' => '500px',
        'icon' => 'el el-user',
		'fields'           => array(
           
			// Subsection for Account - Login 
			array(
				'id'        => 'section-account-login'
				,'type'     => 'section'
				,'title'    => esc_html__( 'LOGIN', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)
			,array(
				'id'        => 'benariz_acc_login_heading'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Heading', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Welcome Back!'
			)
			,array(
				'id'        => 'benariz_acc_login_text'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Text', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'We’re excited to welcome you, to our online shop. Your arrival marks of something great.'
			)
			,array(
				'id'        => 'benariz_acc_login_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Username/Email Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the username/email input', 'benariz' ),
				'desc'      => '',
				'default'   => 'E-mail/ Username',
			)
			,array(
				'id'        => 'benariz_acc_login_pass_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Password Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the password input', 'benariz' ),
				'desc'      => '',
				'default'   => 'Password',
			)
			,array(
				'id'        => 'benariz_acc_login_remember'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Remember Me Text', 'benariz' )
				,'subtitle' => esc_html__( 'Text for the "Remember Me" checkbox', 'benariz' )
				,'desc'     => ''
				,'default'  => 'Remember me'
			)
			,array(
				'id'        => 'benariz_acc_login_lost_pass'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Forgot Password Text', 'benariz' )
				,'subtitle' => esc_html__( 'Change your text for lost password', 'benariz')
				,'desc'     => ''
				,'default'  => 'Lost Your Password?'
			)
			,array(
				'id'        => 'benariz_acc_login_btn'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Button', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Log in'
			)
			,array(
				'id'        => 'benariz_acc_login_error_message'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Login Error Message', 'benariz' )
				,'subtitle' => esc_html__( 'Change your text for error message', 'benariz' )
				,'desc'     => ''
				,'default'  => 'Error: Incorrect username or password. Please try again.'
			)
		
			// Subsection for Account - Register 	
			,array(
				'id'        => 'section-account-register'
				,'type'     => 'section'
				,'title'    => esc_html__( 'REGISTER', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)	
			,array(
				'id'        => 'benariz_acc_register_heading'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Heading', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Create an Account'
			)
			,array(
				'id'        => 'benariz_acc_register_text'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Text', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'   => 'Your personal data will be used to support your experience throughout this website <a href="#">privacy policy</a>',
			)
			,array(
				'id'        => 'benariz_acc_register_user_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Username Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the username input', 'benariz' ),
				'desc'      => '',
				'default'   => 'Username',
			)
			,array(
				'id'        => 'benariz_acc_register_email_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Email Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the email input', 'benariz' ),
				'desc'      => '',
				'default'   => 'E-mail Address',
			)
			,array(
				'id'        => 'benariz_acc_register_pass_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Password Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the password input', 'benariz' ),
				'desc'      => '',
				'default'   => 'Password',
			)
			,array(
				'id'        => 'benariz_acc_register_policy'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Privacy Policy Text', 'benariz' )
				,'subtitle' => esc_html__( 'Text for the "Privacy Policy" checkbox', 'benariz' )
				,'default'  => 'I accept the Terms/ privacy policy.'
			)
			,array(
				'id'        => 'benariz_acc_register_btn'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Button', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Register'
			)

			// Subsection for Account - Reset 	
			,array(
				'id'        => 'section-account-reset'
				,'type'     => 'section'
				,'title'    => esc_html__( 'RESET PASSWORD', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)	
			,array(
				'id'        => 'benariz_acc_reset_heading'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Heading', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Reset Your Password'
			)
			,array(
				'id'        => 'benariz_acc_reset_text'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Text', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'   => 'Lost your password? Please enter your email address. You will receive a link to create a new password via email.',
			)
			,array(
				'id'        => 'benariz_acc_reset_user_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Email Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the email input', 'benariz' ),
				'desc'      => '',
				'default'   => 'E-mail Address',
			)
			,array(
				'id'        => 'benariz_acc_reset_btn'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Account Reset Button', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Reset Password'
			)
			,array(
				'id'        => 'benariz_acc_reset_error_message'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Account Reset Error Message', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Error: Please Provide Correct Email Address'
			)

			// Subsection for Account - New Password
			,array(
				'id'        => 'section-account-new-password'
				,'type'     => 'section'
				,'title'    => esc_html__( 'NEW PASSWORD', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)	
			,array(
				'id'        => 'benariz_acc_new_pass_heading'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Heading', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Enter your new password'
			)
			,array(
				'id'        => 'benariz_acc_new_pass_text'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Text', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'   => 'Enter your password and submit. You will receive a verification code. After entering the verification code, your password will be changed.',
			)
			,array(
				'id'        => 'benariz_acc_new_pass_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'New Password Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the new password input', 'benariz' ),
				'desc'      => '',
				'default'   => 'New Password',
			)
			,array(
				'id'        => 'benariz_acc_confirm_pass_placeholder',
				'type'      => 'text',
				'title'     => esc_html__( 'Confirm Password Placeholder', 'benariz' ),
				'subtitle'  => esc_html__( 'Change the placeholder text for the confirm password input', 'benariz' ),
				'desc'      => '',
				'default'   => 'Confirm Password',
			)
			,array(
				'id'        => 'benariz_acc_new_pass_btn'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Button', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Set New Password'
			)
			,array(
				'id'        => 'benariz_acc_new_pass_mismatch_error'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Password Mismatch Error', 'benariz' )
				,'subtitle' => esc_html__( 'Change the message for password mismatch', 'benariz' )
				,'desc'     => ''
				,'default'  => 'Error: Passwords do not match.'
			)
			// Subsection for Account - Code Verification
			,array(
				'id'        => 'section-account-verification'
				,'type'     => 'section'
				,'title'    => esc_html__( 'CODE VERIFICATION', 'benariz' )
				,'subtitle' => ''
				,'indent'   => false
			)	
			,array(
				'id'        => 'benariz_acc_verification_heading'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Heading', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Enter Verification Code'
			)
			,array(
				'id'        => 'benariz_acc_verification_btn'
				,'type'     => 'text'
				,'title'    => esc_html__( 'Button', 'benariz' )
				,'subtitle' => ''
				,'desc'     => ''
				,'default'  => 'Verify'
			)
			,array(
				'id'        => 'benariz_acc_verification_code_invalid_error'
				,'type'     => 'textarea'
				,'title'    => esc_html__( 'Code Invalid Error', 'benariz' )
				,'subtitle' => esc_html__( 'Change the message for invalid verification code', 'benariz' )
				,'desc'     => ''
				,'default'  => 'Verification code is invalid! Try again.'
			)
        ),
    )
);

/**
 * Metaboxes
 */
require_once Redux_Core::$dir . '../sample/metaboxes.php';

/**
 * Raw README
 */
if ( file_exists( $dir . '/../README.md' ) ) {
	$section = array(
		'icon'   => 'el el-list-alt',
		'title'  => esc_html__( 'Documentation', 'benariz' ),
		'fields' => array(
			array(
				'id'           => 'opt-raw-documentation',
				'type'         => 'raw',
				'markdown'     => true,
				'content_path' => __DIR__ . '/../README.md', // FULL PATH, not relative, please.
			),
		),
	);

	Redux::set_section( $opt_name, $section );
}

Redux::set_section(
	$opt_name,
	array(
		'icon'            => 'el el-list-alt',
		'title'           => esc_html__( 'Customizer Only', 'benariz' ),
		'desc'            => '<p class="description">' . esc_html__( 'This Section should be visible only in Customizer', 'benariz' ) . '</p>',
		'customizer_only' => true,
		'fields'          => array(
			array(
				'id'              => 'opt-customizer-only',
				'type'            => 'select',
				'title'           => esc_html__( 'Customizer Only Option', 'benariz' ),
				'subtitle'        => esc_html__( 'The subtitle is NOT visible in customizer', 'benariz' ),
				'desc'            => esc_html__( 'The field desc is NOT visible in customizer.', 'benariz' ),
				'customizer_only' => true,
				'options'         => array(
					'1' => esc_html__( 'Opt 1', 'benariz' ),
					'2' => esc_html__( 'Opt 2', 'benariz' ),
					'3' => esc_html__( 'Opt 3', 'benariz' ),
				),
				'default'         => '2',
			),
		),
	)
);

/*
 * <--- END SECTIONS
 */

/*
 * YOU MUST PREFIX THE FUNCTIONS BELOW AND ACTION FUNCTION CALLS OR OTHER CONFIGS MAY OVERRIDE YOUR CODE.
 */

/*
 * --> Action hook examples.
 */

// Function to test the compiler hook and demo CSS output.
// Above 10 is a priority, but 2 is necessary to include the dynamically generated CSS to be sent to the function.
// add_filter('redux/options/' . $opt_name . '/compiler', 'compiler_action', 10, 3);
//
// Change the arguments after they've been declared, but before the panel is created.
// add_filter('redux/options/' . $opt_name . '/args', 'change_arguments' );
//
// Change the default value of a field after it's been set, but before it's been used.
// add_filter('redux/options/' . $opt_name . '/defaults', 'change_defaults' );
//
// Dynamically add a section.
// It can be also used to modify sections/fields.
// add_filter('redux/options/' . $opt_name . '/sections', 'dynamic_section');
// .
if ( ! function_exists( 'compiler_action' ) ) {
	/**
	 * This is a test function that will let you see when the compiler hook occurs.
	 * It only runs if a field's value has changed and compiler=>true is set.
	 *
	 * @param array  $options        Options values.
	 * @param string $css            Compiler selector CSS values  compiler => array( CSS SELECTORS ).
	 * @param array  $changed_values Any values changed since last save.
	 */
	function compiler_action( array $options, string $css, array $changed_values ) {
		echo '<h1>The compiler hook has run!</h1>';
		echo '<pre>';
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions
		print_r( $changed_values ); // Values that have changed since the last save.
		// echo '<br/>';
		// print_r($options); //Option values.
		// echo '<br/>';
		// print_r($css); // Compiler selector CSS values compiler => array( CSS SELECTORS ).
		echo '</pre>';
	}
}

if ( ! function_exists( 'redux_validate_callback_function' ) ) {
	/**
	 * Custom function for the callback validation referenced above
	 *
	 * @param array $field          Field array.
	 * @param mixed $value          New value.
	 * @param mixed $existing_value Existing value.
	 *
	 * @return array
	 */
	function redux_validate_callback_function( array $field, $value, $existing_value ): array {
		$error   = false;
		$warning = false;

		// Do your validation.
		if ( 1 === (int) $value ) {
			$error = true;
			$value = $existing_value;
		} elseif ( 2 === (int) $value ) {
			$warning = true;
			$value   = $existing_value;
		}

		$return['value'] = $value;

		if ( true === $error ) {
			$field['msg']    = 'your custom error message';
			$return['error'] = $field;
		}

		if ( true === $warning ) {
			$field['msg']      = 'your custom warning message';
			$return['warning'] = $field;
		}

		return $return;
	}
}


if ( ! function_exists( 'dynamic_section' ) ) {
	/**
	 * Custom function for filtering the section array.
	 * Good for child themes to override or add to the sections.
	 * Simply include this function in the child themes functions.php file.
	 * NOTE: the defined constants for URLs and directories will NOT be available at this point in a child theme,
	 * so you must use get_template_directory_uri() if you want to use any of the built-in icons.
	 *
	 * @param array $sections Section array.
	 *
	 * @return array
	 */
	function dynamic_section( array $sections ): array {
		$sections[] = array(
			'title'  => esc_html__( 'Section via hook', 'benariz' ),
			'desc'   => '<p class="description">' . esc_html__( 'This is a section created by adding a filter to the sections array. Can be used by child themes to add/remove sections from the options.', 'benariz' ) . '</p>',
			'icon'   => 'el el-paper-clip',

			// Leave this as a blank section, no options just some intro text set above.
			'fields' => array(),
		);

		return $sections;
	}
}

if ( ! function_exists( 'change_arguments' ) ) {
	/**
	 * Filter hook for filtering the args.
	 * Good for child themes to override or add to the args array.
	 * It can also be used in other functions.
	 *
	 * @param array $args Global arguments array.
	 *
	 * @return array
	 */
	function change_arguments( array $args ): array {
		$args['dev_mode'] = true;

		return $args;
	}
}

if ( ! function_exists( 'change_defaults' ) ) {
	/**
	 * Filter hook for filtering the default value of any given field. Very useful in development mode.
	 *
	 * @param array $defaults Default value array.
	 *
	 * @return array
	 */
	function change_defaults( array $defaults ): array {
		$defaults['str_replace'] = esc_html__( 'Testing filter hook!', 'benariz' );

		return $defaults;
	}
}

if ( ! function_exists( 'redux_custom_sanitize' ) ) {
	/**
	 * Function to be used if the field sanitizes argument.
	 * Return value MUST be formatted or cleaned text to display.
	 *
	 * @param string $value Value to evaluate or clean.  Required.
	 *
	 * @return string
	 */
	function redux_custom_sanitize( string $value ): string {
		$return = '';

		foreach ( explode( ' ', $value ) as $w ) {
			foreach ( str_split( $w ) as $k => $v ) {
				if ( ( $k + 1 ) % 2 !== 0 && ctype_alpha( $v ) ) {
					$return .= mb_strtoupper( $v );
				} else {
					$return .= $v;
				}
			}

			$return .= ' ';
		}

		return $return;
	}
}
