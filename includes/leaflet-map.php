<?php

namespace CustomLeafletMap;

function register_shortcodes_from_maps() {
    $maps = get_plugin_options('crb_maps');
        if ( $maps ) {
            foreach ($maps as $key => $map) {
                if (isset($map['crb_map_shortcode'])) {
                    $map_post_shortcode = $map['crb_map_shortcode'];
                    $map_post_theme = $map['crb_theme'];
                    $map_post_post_type = $map['crb_post_type_name_tag'];

                    // Get the shortcode without brackets
                    if (is_string($map_post_shortcode)) {
                        $map_post_shortcode = trim($map_post_shortcode, '[]');
                    }

                   add_shortcode($map_post_shortcode, 
                   function() use($map_post_shortcode, $map_post_theme, $map_post_post_type) 
                   {
                    return create_template($map_post_shortcode, $map_post_theme, $map_post_post_type);
                    });
                } else {
                    return "<p>Map does not have set Shortcode.</p>";
                }
            }
        }
}

function prepare_javascript($script, $theme, $post_type) {
        
        if ($theme && isset($theme->ID)) {
            $option = get_map_post_meta($theme->ID, 'crb_post_loading_options');
            $variable = get_map_post_meta($theme->ID, 'crb_static_variable');
            $map_post_fields = get_map_post_meta($theme->ID, 'crb_map_post_fields');
        } else {
            $option = null;
            $variable = null;
            $map_post_fields = null;
        }
        
        if (isset($option) && isset($variable)) {

            switch ($option) {

                case "crb_static":

                    $locations = [];
                    
                    $args = array(
                        'post_type' => $post_type,
                        'posts_per_page' => -1,
                        'post_status' => 'publish'
                    );
                    $posts = get_posts($args);

                    foreach ($posts as $post) {
                        $obj = [];

                        foreach($map_post_fields as $field) {
                            $field_tag = $field['crb_field_tag']; 

                            $name = get_map_post_meta($post->ID, $field_tag);
                            
                            $obj[$field_tag] = $name;
                        }

                        array_push($locations, $obj);
                    }
                            
                    // Convert locations to JSON string for JavaScript
                    $locations_json = json_encode($locations);

                    if (strpos($script, "%%".$variable."%%") !== false) {

                        // Replace %%locations%% in the script with the JSON string
                        $script = str_replace("%%".$variable."%%", $locations_json, $script);
                    }

                    break;

                default:
                return "";

            }   

        }
    
    return "<script>".$script."</script>";
}

function prepare_css($css) {
    return "<style>".$css."</style>";
}

// Optimize this function, Several loops are being called here.
function get_templates_from_themes($shortcode, $theme, $post_type) {
    $map_theme = MapThemes::get_map_theme_by_name($theme);
    
    if ($map_theme && isset($map_theme)) {
        $templates = get_map_post_meta($map_theme->ID, 'crb_templates');

        $html_key = array_search('html', array_column($templates, '_type'));
        $js_key = array_search('javascript', array_column($templates, '_type'));
        $css_key = array_search('css', array_column($templates, '_type'));

        $html = $templates[$html_key]['crb_html_template'];
        $js = prepare_javascript($templates[$js_key]['crb_js_template'], $map_theme, $post_type);
        $css = prepare_css($templates[$css_key]['crb_css_template']);

        return $html . $js . $css;
    }


    return "Something went wrong.";
}

function create_template($shortcode, $theme, $post_type) {
    ob_start();
    echo get_templates_from_themes($shortcode, $theme, $post_type);
    return ob_get_clean();
}

add_action('init', 'CustomLeafletMap\\register_shortcodes_from_maps', 10);