<?php
if ( ! defined( 'ABSPATH' ) ) exit; 

class Benariz_Product_Tab extends Benariz_Elementor_Widget_Base {

    public function get_name() {
        return 'product-tab';
    }

    public function get_title() {
        return __( 'NT Product Tab', 'nobo-core' );
    }

    public function get_icon() {
        return 'eicon-mega-menu';
    }

    public function get_categories() {
        return array( 'nt-elements', 'woocommerce-elements' );
    }

    protected function _register_controls() {}

    protected function render() {}
}
$widgets_manager->register( new Benariz_Product_Tab() );
?>