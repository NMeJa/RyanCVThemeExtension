<?php
/*
Plugin Name: RyanCV Elinis Extended Widgets
Plugin URI: https://example.com
Description: Custom widgets for RyanCV theme, separated to survive theme updates.
Version: 1.0.0
Author: Elinis
Author URI: https://example.com
Text Domain: ryancv-plugin
Domain Path: /languages
*/

if (! defined('ABSPATH')) exit; // Exit if accessed directly

// this changed: Added plugin-wide constants so widget files (and this bootstrap) never have to
// guess their own path/URL/version. Bump RYANCV_EXT_VERSION on every release.
define('RYANCV_EXT_VERSION', '1.0.0');
define('RYANCV_EXT_PATH', plugin_dir_path(__FILE__));
define('RYANCV_EXT_URL', plugin_dir_url(__FILE__));

// this changed: Guard against the class being loaded twice (e.g. plugin present in two locations).
if (class_exists('RyanCV_Elinis_Extended_Widgets')) {
    return;
}

class RyanCV_Elinis_Extended_Widgets
{

    private static $instance = null;

    public static function get_instance()
    {
        if (! self::$instance)
            self::$instance = new self;
        return self::$instance;
    }

    public function init()
    {
        // this changed: Load translations, if a /languages folder with .mo files is ever added.
        add_action('plugins_loaded', array($this, 'load_textdomain'));

        // Only run if Elementor is active
        add_action('plugins_loaded', array($this, 'register_widgets'));
    }

    public function load_textdomain()
    {
        load_plugin_textdomain('ryancv-plugin', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    public function register_widgets()
    {
        if (! did_action('elementor/loaded')) return;

        // Register your widgets
        add_action('elementor/widgets/register', array($this, 'load_my_widgets'));

        // Use the same category slug as the theme to keep them organized together
        add_action('elementor/elements/categories_registered', array($this, 'register_my_category'));
    }

    public function load_my_widgets($widgets_manager)
    {
        // this changed: Auto-requires every *.php file inside /widgets/ instead of one manual
        // require line per widget. Drop a new widget file in that folder and it's picked up on
        // the next request automatically — no edits needed here.
        $widgets_dir = RYANCV_EXT_PATH . 'widgets/';

        if (! is_dir($widgets_dir)) {
            return;
        }

        foreach (glob($widgets_dir . '*.php') as $widget_file) {
            require_once($widget_file);
        }
    }

    public function register_my_category($elements_manager)
    {
        // This will append to the existing category if the slug matches
        $elements_manager->add_category(
            'ryancv-category',
            [
                'title' => esc_html__('RyanCV Theme', 'ryancv-plugin'),
                'icon' => 'fa fa-plug',
            ]
        );
    }
}

// this changed: added the init call properly
RyanCV_Elinis_Extended_Widgets::get_instance()->init();
