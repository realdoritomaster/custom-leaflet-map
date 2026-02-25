<?php

namespace CustomLeafletMap;

use ArrayObject;
use Carbon_Fields\Container;
use Carbon_Fields\Field;

class MapThemes {


    static public $map_themes;

    // Map Features as key pairs.
    static private $map_features;

    static public function init() {
        add_action('init', [self::class, 'create_map_themes_post_type']);
        
        add_action("carbon_fields_register_fields", [self::class, 'create_carbon_post_fields'], 10);
        // add_action('carbon_fields_fields_registered', [self::class, 'register_feature_map_themes_fields'], 11);

        self::$map_themes = self::get_map_theme_posts();
        self::$map_features = MapFeatures::get_map_features_as_key_pairs();
        // self::create_map_themes_html();
    }

    static public function get_map_theme_posts() {
        $args = array(
            'post_type' => 'map_theme',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        );
        $posts = get_posts($args);
        return $posts;
    }

    static public function get_map_theme_by_name($map_theme_name) {
        $map_themes = self::$map_themes;

        if ($map_themes) {
            foreach ($map_themes as $key => $map_theme) {
                $current_theme = get_map_post_meta($map_theme->ID, 'crb_map_theme_tag');
                
                if ($current_theme == $map_theme_name) {
                    syslog(LOG_WARNING, "Theme:".$map_theme->ID);
                    return $map_theme;
                } 
            }
        }
        return null;
    }

    // Creates custom 'Carbon Fields' field
    static public function make() {
        $element = Field::make( 'html', 'crb_information_text' )
        ->set_html( self::map_themes_field_wrapper());

        return $element;
    }

    static public function get_all_map_theme_titles() {
        $array = [];

        $map_themes = self::$map_themes;

        if ($map_themes) {
            foreach ($map_themes as $map_theme) {
                $array = $array + array(get_map_post_meta($map_theme->ID, 'crb_map_theme_tag') => get_map_post_meta($map_theme->ID, 'crb_map_theme_title'));
            }
        }

        return $array;
        
    }

    static public function get_all_map_themes_with_feature($map_feature_tag) {
        $array = [];

        $map_themes = self::$map_themes;

        if ($map_themes) {
            foreach ($map_themes as $map_theme) {
                $features = get_map_post_meta($map_theme->ID, 'crb_map_features');
                $tag = get_map_post_meta($map_theme->ID, 'crb_map_theme_tag');

                if (in_array($map_feature_tag, $features)) {
                    array_push($array, $tag);
                } 
            }
        }

        return $array;
        
    }

    static public function create_map_themes_html() {
        ?>

        <style>

        .map-themes-container {
            /* padding: 10px; */
            /* background-color: whitesmoke; */
            display: flex;
            flex-direction: row;
            column-gap: 10px;
            row-gap: 10px;
            column-count: 3;
            flex-wrap: wrap;
            width: 100%;
        }

        .map-theme {
            border-bottom: 5px solid gray !important;
            justify-content: space-between;
            
        }

        .title-container {
            /* padding: 10px; */
            background-color: rgba(0,0,0,.5);
            backdrop-filter: blur(5px);
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .title {
            padding: 10px;
        }

        .description {
            padding: 10px;
            transition: .3s all ease-in-out;
            font-weight: 400;
            background-color: rgba(0,0,0,.5);
            backdrop-filter: blur(5px);
        }


        .map-theme-box:hover .description {
            
            
        }

        .map-theme-box {
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            
            cursor: default;

            background-color: darkgray;
            color: whitesmoke;
            font-weight: bold;
            /* padding: 10px; */
            height: 15rem;
            width: calc(100% / 3 - (10px * 2 + 7px));
            border-bottom: 5px solid darkgray;
        }

        .create-map-theme {
            justify-content: center;
            align-items: center;
        }


        .create-map-theme .excerpt {
            font-size: 1rem;
            /* line-height: 0px; */
        }
        .create-map-theme .plus {
            font-size: 6rem;
            /* line-height: 0px; */
        }

        .map-theme-btn-container {
            display: flex;
        }

        .edit-map-theme-btn {
            padding: 10px;
        }

        .edit-map-theme-btn:hover {
            background-color: rgba(255, 255, 255, .1);
            cursor: pointer;
            outline: 1px solid white;
        }

        </style>

        <div class="map-themes-container">
        
        <?php
        $map_themes = self::$map_themes;

        if ($map_themes) {
            foreach ($map_themes as $map_theme) {

                syslog(1, json_encode($map_theme));
                syslog(1, "id: ".$map_theme->ID);
                $title = get_map_post_meta($map_theme->ID, "crb_map_theme_title");
                $description = get_map_post_meta($map_theme->ID, "crb_map_theme_description");
                $thumbnail_url = get_map_post_meta($map_theme->ID, "crb_map_theme_thumbnail");

                $map_theme_instance = new MapTheme($title, $description, $thumbnail_url);
                $map_theme_instance->get_map_theme_field((object)['display_toolbox' => true]);

            }
        }
        ?>

            <div class="create-map-theme map-theme-box">
                <span class="excerpt">Create new map theme</span>
                <span class="plus">+</span>
            </div>

        </div>

        <?php
    }

    static public function map_themes_field_wrapper() {
        ob_start();
        self::create_map_themes_html();
        return ob_get_clean();
    }

    static public function make_select_map_theme() {
        $element = Field::make( 'html', 'crb_information_text' )
        ->set_html( self::select_map_themes_field_wrapper());

        return $element;
    }

    static public function create_select_map_themes_html() {
        ?>

        <style>

        .map-themes-container {
            /* padding: 10px; */
            /* background-color: whitesmoke; */
            display: flex;
            flex-direction: row;
            column-gap: 10px;
            row-gap: 10px;
            column-count: 3;
            flex-wrap: wrap;
            width: 100%;
        }

        .map-theme {
            border-bottom: 5px solid gray !important;
            justify-content: space-between;
            
        }

        .title-container {
            /* padding: 10px; */
            background-color: rgba(0,0,0,.5);
            backdrop-filter: blur(5px);
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .title {
            padding: 10px;
        }

        .description {
            padding: 10px;
            transition: .3s all ease-in-out;
            font-weight: 400;
            background-color: rgba(0,0,0,.5);
            backdrop-filter: blur(5px);
        }


        .map-theme-box:hover .description {
            
            
        }

        .map-theme-box {
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            
            cursor: default;

            background-color: darkgray;
            color: whitesmoke;
            font-weight: bold;
            /* padding: 10px; */
            height: 15rem;
            width: calc(100% / 3 - (10px * 2 + 7px));
            border-bottom: 5px solid darkgray;
        }

        .create-map-theme {
            justify-content: center;
            align-items: center;
        }


        .create-map-theme .excerpt {
            font-size: 1rem;
            /* line-height: 0px; */
        }
        .create-map-theme .plus {
            font-size: 6rem;
            /* line-height: 0px; */
        }

        .map-theme-btn-container {
            display: flex;
        }

        .edit-map-theme-btn {
            padding: 10px;
        }

        .edit-map-theme-btn:hover {
            background-color: rgba(255, 255, 255, .1);
            cursor: pointer;
            outline: 1px solid white;
        }

        </style>

        <div class="select-map-themes-container">
        
        <?php
        $map_themes = self::$map_themes;

        if ($map_themes) {
            foreach ($map_themes as $map_theme) {

                syslog(1, json_encode($map_theme));
                syslog(1, "id: ".$map_theme->ID);
                $title = get_map_post_meta($map_theme->ID, "crb_map_theme_title");
                $description = get_map_post_meta($map_theme->ID, "crb_map_theme_description");
                $thumbnail_url = get_map_post_meta($map_theme->ID, "crb_map_theme_thumbnail");

                $map_theme_instance = new MapTheme($title, $description, $thumbnail_url);
                $map_theme_instance->get_map_theme_field((object)['display_toolbox' => false]);

            }
        }
        ?>

        </div>

        <?php
    }

    static public function select_map_themes_field_wrapper() {
        ob_start();
        self::create_map_themes_html();
        return ob_get_clean();
    }

    static public function create_map_themes_post_type() {
        $args = array(
            "public"=> true,
            "map_meta_cap" => true,
            "has_archive" => true,
            "menu_position" => 30,
            "publicly_queryable" => false,
            "labels"=> array(
				'name'          => __( 'Map Themes', 'custom-leaflet-map' ),
				'singular_name' => __( 'Map Theme', 'custom-leaflet-map' ),
            ),
            "capability_type" => "post",
            "capabilities" => array(
                "create_posts"=> true
            ),
            "supports" => false,
        );

        register_post_type('map_theme', $args);

        add_filter("manage_map_theme_posts_columns",[self::class,'custom_submission_columns']);
        add_action("manage_map_theme_posts_custom_column",[self::class,'fill_submission_columns'], 10, 2);
    }
    

    public static function register_feature_map_themes_fields() {
        // return Posts::register_feature_map_themes_fields();


        $array = [];

        foreach (MapFeatures::$map_features as $feature) {
            $array = [...$array, ...$feature::register_feature_map_themes_fields()];
        }

        return $array;

        //MapThemes::get_all_map_themes_with_feature();
    }

    public static function create_carbon_post_fields() {


        Container::make( 'post_meta', __( 'Map Theme Options', '' ) )
        ->where('post_type', '=', 'map_theme')
        ->add_fields(array(

            Field::make('text', 'crb_map_theme_title', 'Title'),
            Field::make('text', 'crb_map_theme_tag', 'Name Tag'),
            Field::make( 'text', 'crb_map_theme_description', 'Description' ),
            Field::make( 'image', 'crb_map_theme_thumbnail', 'Thumbnail' )
            ->set_value_type( 'url' ),
            Field::make( 'separator', 'crb_map_theme_config_seperator', 'Advanced Config' ),
            Field::make( 'multiselect', 'crb_map_features', __( 'Map Features' ) )
            ->add_options(self::$map_features)
            ->set_help_text( 'Map Features add back-end functionality to your interactive maps.' ),

            ...self::register_feature_map_themes_fields(),

            Field::make( 'complex', 'crb_templates', __( 'Templates' ) )
                ->add_fields('html', array(
                    Field::make( 'textarea', 'crb_html_template', __( 'HTML Template' ) )
                        ->set_default_value('<div></div>')
                ) ) 
                ->add_fields('javascript', array(
                    Field::make( 'textarea', 'crb_js_template', __( 'JS Template' ) )
                        ->set_default_value('document.addEventListener("DOMContentLoaded", function() {});')
                ) ) 
                ->add_fields('css', array(
                    Field::make( 'textarea', 'crb_css_template', __( 'CSS Template' ) )
                        ->set_default_value('/* Add your CSS here */')
                ) )
                ->set_layout('tabbed-vertical')
                ->set_max( 3 )
                ->set_duplicate_groups_allowed( false )
                ->set_collapsed( false )
        ));

        // syslog(LOG_DEBUG, 'DEBUG ' . get_the_ID());


    }


    public static function fill_submission_columns($column, $post_id) {

        switch( $column ) {
            case "map_theme_title":
                echo esc_html(get_map_post_meta($post_id,"crb_map_theme_title"));
            break;
            case "map_theme_description":
                echo esc_html(get_map_post_meta($post_id,"crb_map_theme_description"));
            break;
    
        }
    
    }
    
    public static function custom_submission_columns($columns) {
        $columns = array(
            'cb' => $columns['cb'],
            'map_theme_title' => __('Title', 'custom-leaflet-map'),
            'map_theme_description' => __('Description', 'custom-leaflet-map'),
        );
    
        return $columns;
    }


}

?>