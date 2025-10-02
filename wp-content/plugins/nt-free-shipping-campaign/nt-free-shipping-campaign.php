<?php
/**
 * Plugin Name: NT Free Shipping Campaign
 * Plugin URI: http://nobo.com
 * Description: Adds custom text and a free delivery message to the WooCommerce cart page.
 * Version: 1.0.0
 * Author: Nobo Team
 * Author URI: http://nobo.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: nt-free-shipping
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if WooCommerce is active before running the plugin
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

    // Register settings
    function benariz_register_settings() {
        register_setting('benariz_options_group', 'benariz_free_delivery_enabled', 'intval');
        register_setting('benariz_options_group', 'benariz_campaign_start_date', 'sanitize_text_field');
        register_setting('benariz_options_group', 'benariz_campaign_end_date', 'sanitize_text_field');
    }
    add_action('admin_init', 'benariz_register_settings');

    // Create the admin menu
    function benariz_create_admin_menu() {
        add_menu_page(
            'Delivery Option Setting', 
            'Free Shipping',
            'manage_options', 
            'sz-delivery-option-settings', 
            'benariz_settings_page', 
            'dashicons-calendar', 
            56
        );
        // Submenu page for styling options
    add_submenu_page(
        'sz-delivery-option-settings', 
        'Style Settings',
        'Style Settings', 
        'manage_options', 
        'sz-style-settings', 
        'benariz_style_settings_page' 
    );
    }
    add_action('admin_menu', 'benariz_create_admin_menu');
    function benariz_style_settings_page() {
        ?>
        <div class="wrap">
            <h1>Style Settings</h1>
            <form method="post" action="options.php">
                <?php
                // Use settings API to display fields
                settings_fields('benariz_style_options_group'); 
                do_settings_sections('sz-style-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    // Register settings for style customization
    function benariz_register_style_settings() {
        register_setting('benariz_style_options_group', 'benariz_cart_bg_color');
        
        register_setting('benariz_style_options_group', 'benariz_cart_text_color');
    
        add_settings_section(
            'benariz_style_settings_section',
            'Customize Cart Text Style',
            null, 
            'sz-style-settings'
        );
    
        add_settings_field(
            'benariz_cart_bg_color',
            'Cart Background Color',
            'benariz_cart_bg_color_field_callback',
            'sz-style-settings',
            'benariz_style_settings_section'
        );

        add_settings_field(
            'benariz_cart_text_color',
            'Cart Text Color',
            'benariz_cart_text_color_field_callback',
            'sz-style-settings',
            'benariz_style_settings_section'
        );
    }
    add_action('admin_init', 'benariz_register_style_settings');

    // Enqueue the color picker script and styles
    function benariz_enqueue_color_picker($hook_suffix) {

        if ($hook_suffix === 'cart-text_page_sz-style-settings') {
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('sz-custom-color-picker', plugins_url('color-picker.js', __FILE__), array('wp-color-picker'), false, true);
        }
    }
    add_action('admin_enqueue_scripts', 'benariz_enqueue_color_picker');

    // Background color field callback
    function benariz_cart_bg_color_field_callback() {
        $bg_color = get_option('benariz_cart_bg_color', '#ffffff');
        echo '<input type="text" name="benariz_cart_bg_color" value="' . esc_attr($bg_color) . '" class="sz-color-field" />';
    }

    function benariz_cart_text_color_field_callback() {
        $text_color = get_option('benariz_cart_text_color', '#000000');
        echo '<input type="text" name="benariz_cart_text_color" value="' . esc_attr($text_color) . '" class="sz-color-field" />';
    }

    function benariz_settings_page() {

        $min_delivery_total = get_option('benariz_min_delivery_total', 50);
        $free_delivery_enabled = get_option('benariz_free_delivery_enabled', 1);
        $campaign_start_date = get_option('benariz_campaign_start_date', '');
        $campaign_end_date = get_option('benariz_campaign_end_date', '');
        ?>
        <div class="wrap">
            <h1>Free Delivery Campaign Settings</h1>
            <h5 style="color:red;font-size:18px; line-height: 24px;">If you want to start the delivery campaign for free delivery, 
                you to need to create delivery zone from woocommerce setting. Also you need to select free shipping 
                requires a minimun order option. And enter a minimum oreder value.
            </h5>
            <p style="font-size:18px; line-height: 24px;">Steps: Woocommerce>> Settings>> Shipping>> Add Zone>> Add Shipping Method>> Free Shipping</p>
            <form method="post" action="options.php">
                <?php settings_fields('benariz_options_group'); ?>
                <table class="form-table">
                <tr valign="top">
                    <th scope="row">Enable Free Delivery</th>
                    <td>
                        <input type="checkbox" name="benariz_free_delivery_enabled" value="1" <?php checked(1, $free_delivery_enabled, true); ?> /> 
                        Enable free delivery
                    </td>
                </tr>
                <tr valign="top">
                    <th scope="row">Free Delivery Campaign Start Date</th>
                    <td><input type="date" name="benariz_campaign_start_date" value="<?php echo esc_attr($campaign_start_date); ?>" /></td>
                </tr>
                <tr valign="top">
                    <th scope="row">Free Delivery Campaign End Date</th>
                    <td><input type="date" name="benariz_campaign_end_date" value="<?php echo esc_attr($campaign_end_date); ?>" /></td>
                </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    // Check if current date is within the free delivery campaign period
    function is_free_delivery_active() {
        $free_delivery_enabled = get_option('benariz_free_delivery_enabled', 1);
        $campaign_start_date = get_option('benariz_campaign_start_date', '');
        $campaign_end_date = get_option('benariz_campaign_end_date', '');

        $current_date = strtotime(date('Y-m-d'));
        $start_date = strtotime($campaign_start_date);
        $end_date = strtotime($campaign_end_date);

        if ($free_delivery_enabled && (!$campaign_start_date || !$campaign_end_date)) {
            return true;
        }

        if ($free_delivery_enabled && $current_date >= $start_date && $current_date <= $end_date) {
            return true;
        }

        return false;
    }

    // Display custom cart text and free delivery message if active
    function benariz_custom_cart_text() {
        if ( WC()->cart && ! WC()->cart->is_empty() ) {
            $custom_text = get_option('benariz_custom_text', 'Default custom message goes here.');
            $min_delivery_total = get_option('benariz_min_delivery_total', 50);
            $cart_total = WC()->cart->get_cart_contents_total();

            if ( is_free_delivery_active() ) {
                $shipping_zones = WC_Shipping_Zones::get_zones();
                $min_free_shipping_amount = null;
                foreach ( $shipping_zones as $zone ) {
                    foreach ( $zone['shipping_methods'] as $method ) {
                        if ( $method->id === 'free_shipping' && isset( $method->min_amount ) && $method->min_amount > 0 ) {
                            $min_free_shipping_amount = $method->min_amount;
                            break 2;
                        }
                    }
                }
                if ( $min_free_shipping_amount ) {
                    $remaining_amount = max(0, $min_free_shipping_amount - $cart_total);
                    $progress = min(100, ($cart_total / $min_free_shipping_amount) * 100);
                        ?>
                        <div class="progress__bar-bottom">
                            <div class="container">
                                <div class="bar__bottom-wrapper">
                                    <?php if ( $remaining_amount > 0 ) { ?>
                                        <p>Buy <span><?php echo esc_attr( $remaining_amount); ?></span> more to enjoy <span>Free Shipping</span></p>
                                    <?php } else{ ?>
                                        <p> <span>Congratulation!</span> You can now enjoy <span>Free Shipping</span></p>
                                    <?php } ?>
                                    <div class="progress__bar-wrapper">
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                <div class="progress-icon">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M17.7785 16.4427H12.4997C12.1878 17.206 11.7251 17.5658 11.0641 17.5631C10.4118 17.5599 9.95127 17.1979 9.64154 16.4319H8.32075C7.70506 16.4319 7.342 16.0742 7.34146 15.4564C7.33931 12.9635 7.33931 10.4704 7.34146 7.97713C7.34146 7.35767 7.70344 7 8.31752 7H16.0791C16.6829 7 17.0411 7.35929 17.0443 7.96474C17.0443 8.23892 17.0443 8.51309 17.0443 8.81259H17.2754C18.0953 8.81259 18.9151 8.81959 19.7349 8.81259C20.2817 8.80666 20.6506 9.03667 20.8607 9.54947C21.1936 10.3628 21.5491 11.1655 21.8842 11.9799C21.9531 12.1533 21.9897 12.3379 21.9919 12.5245C22.0021 13.5479 21.9973 14.5676 21.9968 15.5889C21.9968 16.1373 21.6978 16.4508 21.1489 16.4276C20.8117 16.4141 20.6038 16.4578 20.4379 16.8262C20.1949 17.3649 19.6838 17.6003 19.0912 17.5545C18.4987 17.5087 18.0834 17.1844 17.8485 16.6355C17.8205 16.5752 17.8022 16.5111 17.7785 16.4427ZM9.64154 15.7888C9.86994 15.1014 10.3149 14.6748 11.0517 14.6667C11.8059 14.6581 12.2654 15.0869 12.4964 15.7753H16.3893V11.8657H7.98623V13.3244C7.98623 14.0365 7.98623 14.7486 7.98623 15.4613C7.98623 15.6875 8.06165 15.7845 8.2518 15.7845C8.71397 15.7925 9.17722 15.7888 9.64154 15.7888ZM7.99594 9.97124H16.399C16.399 9.29415 16.399 8.62998 16.399 7.96582C16.399 7.71965 16.3231 7.64909 16.0672 7.64909H8.32721C8.05788 7.64909 7.98571 7.71965 7.98517 7.99975C7.98517 8.59766 7.98517 9.19558 7.98517 9.79349C7.98517 9.85059 7.99217 9.90984 7.99594 9.96963V9.97124ZM21.3514 13.5738C21.3514 13.2576 21.3671 12.9748 21.3466 12.6942C21.3365 12.4827 21.2944 12.274 21.2216 12.0752C20.9124 11.3109 20.5752 10.5578 20.2628 9.7951C20.1648 9.55648 20.0129 9.45629 19.7565 9.45898C18.9172 9.46652 18.0775 9.45898 17.2382 9.46221C17.1801 9.46221 17.1214 9.46867 17.0578 9.47191V15.7904C17.2393 15.7904 17.4068 15.7801 17.5728 15.7936C17.7225 15.806 17.7882 15.7581 17.8448 15.6115C18.0602 15.0368 18.4912 14.7136 19.1042 14.6673C19.7172 14.6209 20.2779 14.9409 20.4977 15.4941C20.6054 15.7634 20.7481 15.8324 20.9992 15.7909C21.0124 15.7898 21.0258 15.7898 21.039 15.7909C21.3665 15.7909 21.3757 15.7801 21.3326 15.4295C21.2162 15.4295 21.0972 15.4327 20.9782 15.4295C20.6733 15.4198 20.4632 15.2383 20.4449 14.9371C20.4282 14.6488 20.4282 14.3598 20.4449 14.0715C20.4621 13.7693 20.6711 13.5867 20.9744 13.5754C21.0923 13.5684 21.2114 13.5722 21.3514 13.5722V13.5738ZM16.3823 11.1967V10.637H8.00186V11.1978L16.3823 11.1967ZM11.0728 15.3056C10.9128 15.3047 10.7561 15.3514 10.6227 15.4397C10.4893 15.5279 10.385 15.6538 10.3232 15.8014C10.2614 15.9489 10.2448 16.1115 10.2755 16.2685C10.3061 16.4256 10.3828 16.5699 10.4956 16.6834C10.6084 16.7968 10.7524 16.8742 10.9092 16.9057C11.0661 16.9372 11.2287 16.9215 11.3766 16.8605C11.5245 16.7994 11.651 16.6959 11.74 16.5629C11.8289 16.4299 11.8764 16.2736 11.8764 16.1136C11.8769 16.0078 11.8564 15.9029 11.8163 15.805C11.7761 15.7071 11.717 15.6181 11.6424 15.543C11.5678 15.468 11.4792 15.4084 11.3815 15.3676C11.2838 15.3269 11.1791 15.3058 11.0733 15.3056H11.0728ZM18.3958 16.1136C18.3957 16.2195 18.4166 16.3244 18.4573 16.4223C18.4979 16.5201 18.5575 16.609 18.6325 16.6837C18.7076 16.7585 18.7968 16.8176 18.8948 16.8578C18.9929 16.898 19.0979 16.9184 19.2038 16.9178C19.3143 16.9249 19.4251 16.9093 19.5293 16.8718C19.6336 16.8343 19.729 16.7758 19.8096 16.6999C19.8903 16.6241 19.9545 16.5324 19.9982 16.4306C20.042 16.3289 20.0643 16.2193 20.0639 16.1085C20.0635 15.9978 20.0403 15.8883 19.9958 15.7869C19.9513 15.6855 19.8865 15.5943 19.8053 15.519C19.7241 15.4437 19.6282 15.3859 19.5238 15.3492C19.4193 15.3125 19.3083 15.2976 19.1979 15.3056C19.092 15.3051 18.987 15.3258 18.8891 15.3663C18.7913 15.4069 18.7024 15.4665 18.6278 15.5417C18.5532 15.6169 18.4944 15.7062 18.4546 15.8043C18.4149 15.9025 18.3951 16.0077 18.3964 16.1136H18.3958ZM21.0945 14.2229V14.7702H21.338V14.2229H21.0945Z" fill="#F04A00"/>
                                                    <path d="M4.96737 12.0381C5.58539 12.0381 6.20305 12.0381 6.82035 12.0381C7.07837 12.0381 7.22595 12.1534 7.23026 12.351C7.23457 12.5487 7.0746 12.6823 6.81174 12.6823C5.57641 12.6823 4.34109 12.6823 3.10576 12.6823C2.78795 12.6823 2.59188 12.4372 2.74378 12.2132C2.78445 12.164 2.8348 12.1238 2.89171 12.0949C2.94861 12.0661 3.01084 12.0493 3.07452 12.0456C3.70528 12.0279 4.3366 12.0381 4.96737 12.0381Z" fill="#F04A00"/>
                                                    <path d="M3.92627 11.2389C3.4167 11.2389 2.90713 11.2389 2.39702 11.2389C2.14331 11.2389 1.99787 11.116 2.00002 10.9157C2.00218 10.7153 2.15085 10.5962 2.4051 10.5957C3.43142 10.5957 4.45774 10.5957 5.48407 10.5957C5.73939 10.5957 5.87944 10.7158 5.87783 10.9232C5.87621 11.1306 5.73724 11.2389 5.47599 11.2394C4.95942 11.2399 4.44284 11.2389 3.92627 11.2389Z" fill="#F04A00"/>
                                                    <path d="M5.25847 9.80473H3.76747C3.61395 9.80473 3.46905 9.75625 3.4335 9.60273C3.41248 9.48872 3.43475 9.37098 3.49598 9.27253C3.54015 9.20628 3.66835 9.1648 3.75938 9.1648C4.75338 9.15726 5.74722 9.15618 6.74086 9.16157C6.96656 9.16157 7.10715 9.29193 7.10985 9.47669C7.11254 9.66145 6.96441 9.79988 6.72901 9.79988C6.23883 9.80796 5.74865 9.80527 5.25847 9.80473Z" fill="#F04A00"/>
                                                    <path d="M19.1357 12.5292C18.6461 12.5292 18.1559 12.5292 17.6663 12.5292C17.3856 12.5292 17.2784 12.4215 17.2773 12.1398C17.2773 11.4485 17.2773 10.7574 17.2773 10.0665C17.2773 9.80038 17.3878 9.68942 17.6576 9.68942C18.3423 9.68511 19.0264 9.68942 19.7105 9.68942C19.8941 9.68942 20.0089 9.77076 20.08 9.94097C20.3725 10.6412 20.6725 11.3334 20.9655 12.0315C21.091 12.3315 20.9521 12.5325 20.6246 12.5341C20.1285 12.5308 19.6318 12.5292 19.1357 12.5292ZM17.9313 11.8704H20.1996C19.9879 11.3711 19.7875 10.8906 19.5763 10.4161C19.5575 10.373 19.4735 10.3374 19.418 10.3353C19.1966 10.3256 18.9752 10.331 18.7538 10.331H17.9313V11.8704Z" fill="#F04A00"/>
                                                    <path d="M11.4539 16.1174C11.4532 16.1676 11.4425 16.2171 11.4225 16.2631C11.4024 16.3091 11.3733 16.3506 11.337 16.3852C11.3007 16.4198 11.2578 16.4469 11.2109 16.4647C11.1641 16.4825 11.1141 16.4908 11.0639 16.4891C11.0137 16.4892 10.9641 16.4791 10.9179 16.4594C10.8717 16.4398 10.83 16.411 10.7952 16.3748C10.7605 16.3386 10.7334 16.2958 10.7156 16.2489C10.6978 16.202 10.6897 16.152 10.6917 16.1018C10.6917 16.0514 10.7018 16.0015 10.7214 15.955C10.741 15.9085 10.7698 15.8665 10.8059 15.8313C10.8421 15.7962 10.8849 15.7686 10.9319 15.7503C10.9789 15.732 11.0291 15.7233 11.0795 15.7248C11.1812 15.7274 11.2776 15.7703 11.3478 15.8438C11.4179 15.9174 11.4561 16.0158 11.4539 16.1174Z" fill="#F04A00"/>
                                                    <path d="M19.2091 16.4894C19.1078 16.4921 19.0096 16.4546 18.936 16.385C18.8624 16.3154 18.8194 16.2195 18.8164 16.1182C18.8159 16.0167 18.8551 15.919 18.9255 15.8459C18.9959 15.7728 19.092 15.73 19.1935 15.7266C19.2438 15.7257 19.2939 15.7347 19.3407 15.7532C19.3876 15.7717 19.4303 15.7992 19.4665 15.8342C19.5027 15.8693 19.5316 15.9111 19.5516 15.9574C19.5716 16.0036 19.5822 16.0533 19.5829 16.1037C19.5841 16.1537 19.5753 16.2033 19.557 16.2499C19.5388 16.2964 19.5115 16.3389 19.4767 16.3748C19.4419 16.4106 19.4004 16.4393 19.3544 16.4589C19.3085 16.4786 19.2591 16.489 19.2091 16.4894Z" fill="#F04A00"/>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <script type="text/javascript">
                            jQuery(document).ready(function($) {
                                var progress = <?php echo intval($progress); ?>;
                                $('.progress-bar').css('width', progress + '%');
                            });
                            
                        </script>
                        <?php
                }
            }
        }
    }
    add_action('woocommerce_before_cart', 'benariz_custom_cart_text', 2);

    // Enqueue the compiled CSS file in the plugin
    function benariz_plugin_enqueue_styles() {
        wp_enqueue_style( 'sz-delivery-option-styles', plugin_dir_url( __FILE__ ) . 'src/sz-style.css' );
    }
    add_action( 'wp_enqueue_scripts', 'benariz_plugin_enqueue_styles' );

}