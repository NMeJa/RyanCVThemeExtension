<?php
/*
Plugin Name: RyanCV Elinis Extended Widgets
Description: Custom widgets for RyanCV theme, separated to survive theme updates.
Version: 1.0
Author: Elinis
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class RyanCV_Elinis_Extended_Widgets {

    private static $instance = null;

    public static function get_instance() {
        if ( ! self::$instance )
           self::$instance = new self;
        return self::$instance;
    }

    public function init() {
        // Only run if Elementor is active
        add_action( 'plugins_loaded', array( $this, 'register_widgets' ) );
    }

    public function register_widgets() {
        if ( ! did_action( 'elementor/loaded' ) ) return;

        // Register your widgets
        add_action( 'elementor/widgets/register', array( $this, 'load_my_widgets' ) );
        
        // Use the same category slug as the theme to keep them organized together
        add_action( 'elementor/elements/categories_registered', array( $this, 'register_my_category' ) );
    }

    public function load_my_widgets( $widgets_manager ) {
        // Require your widget files here
        // require_once( plugin_dir_path( __FILE__ ) . 'widgets/my-widget-1.php' );
    }

    public function register_my_category( $elements_manager ) {
        // This will append to the existing category if the slug matches
        $elements_manager->add_category(
            'ryancv-category',
            [
                'title' => esc_html__( 'RyanCV Theme', 'ryancv-plugin' ),
                'icon' => 'fa fa-plug',
            ]
        );
    }
}

// this changed: added the init call properly
RyanCV_Elinis_Extended_Widgets::get_instance()->init();