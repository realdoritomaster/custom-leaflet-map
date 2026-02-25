<?php
/**
* Plugin Name: Custom Leaflet Map
* Plugin URI: https://www.your-site.com/
* Description: Custom Leaflet Map plugin. Create interactive maps powered by leaflet, fully featured with functionality and looks.
* Version: 0.1
* Author: Noah Burykin
* Author URI: https://www.your-site.com/
* Text Domain: custom-leaflet-map
**/

namespace CustomLeafletMap;

if (!defined('ABSPATH')) {
    die('You cannot be here!');
}


if (!class_exists('CustomLeafletMapPlugin')) {
    class CustomLeafletMapPlugin {
        public function __construct()
        {
            add_action('after_setup_theme', function() {\Carbon_Fields\Carbon_Fields::boot();});

            define('CUSTOM_LEAFLET_MAP_PLUGIN_PATH', plugin_dir_path( __FILE__ ));

            syslog(1, CUSTOM_LEAFLET_MAP_PLUGIN_PATH);

            define('CUSTOM_LEAFLET_MAP_PLUGIN_URL', plugin_dir_url( __FILE__ ));

            require_once( CUSTOM_LEAFLET_MAP_PLUGIN_PATH .'/vendor/autoload.php');
        }

        public function initialize() {
            // require_once(ABSPATH . 'wp-includes/plugin.php');

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/utilities.php';

            add_action("admin_init", function() {
                setup_search("bennet_map_post");
            }, 10);

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-features/map-feature-interface.php';

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-features/map-features.php';

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-features/posts.php';
            Posts::register_feature();

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-features/test-feature.php';

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-themes/map-theme.php';

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/map-themes/map-themes.php';
            MapThemes::init();
            
            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/options-page.php';

            include_once CUSTOM_LEAFLET_MAP_PLUGIN_PATH . 'includes/leaflet-map.php';


        }
    }

    $customLeafletMapPlugin = new CustomLeafletMapPlugin;

    $customLeafletMapPlugin->initialize();
}
