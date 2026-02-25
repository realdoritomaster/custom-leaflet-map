<?php

namespace CustomLeafletMap;

use Carbon_Fields\Container;
use Carbon_Fields\Field;


class Posts implements IMapFeature {

    public static function get_key(): string {
        return 'posts';
    }

	public static function get_name(): string {
		return 'Posts';
	}

	public static function register_feature(): void {

        add_action('init', function() {
            Posts::create_custom_post_type();
        }, 10); 
        
        add_action('after_setup_theme', function () {
            add_action("carbon_fields_register_fields", function() {
                Posts::create_carbon_post_meta_box();
            }, 10);
        }, 10);

	}

    // Registers fields in Map Themes custom posts for feature.
    public static function register_feature_map_themes_fields():array {
        return array( 
        Field::make( 'complex', 'crb_map_post_fields', __( 'Map Post Fields' ) )
        ->add_fields('rich_text', array(
            Field::make( 'text', 'crb_field_name', 'Field Name' )
            ->set_default_value( 'Untitled' ),
            Field::make( 'text', 'crb_field_tag', 'Field Tag' )
            ->set_default_value( 'untitled' )
        ) ) 
        ->add_fields('text', array(
            Field::make( 'text', 'crb_field_name', 'Field Name' )
            ->set_default_value( 'Untitled' ),
            Field::make( 'text', 'crb_field_tag', 'Field Tag' )
            ->set_default_value( 'untitled' ),
            Field::make( 'checkbox', 'crb_field_post_column_checkbox', __( 'Show Field Name as Post Column' ) )
            ->set_option_value( 'yes' ),
            Field::make( 'checkbox', 'crb_field_searchable_checkbox', __( 'Make Field Name Searchable' ) )
            ->set_option_value( 'yes' )
        ) ) 
        ->add_fields('date', array(
            Field::make( 'text', 'crb_field_name', 'Field Name' )
            ->set_default_value( 'Untitled' ),
            Field::make( 'text', 'crb_field_tag', 'Field Tag' )
            ->set_default_value( 'untitled' ),
            Field::make( 'checkbox', 'crb_field_post_column_checkbox', __( 'Show Field Name as Post Column' ) )
            ->set_option_value( 'yes' ),
            Field::make( 'checkbox', 'crb_field_searchable_checkbox', __( 'Make Field Name Searchable' ) )
            ->set_option_value( 'no' )
        ) )
        ->add_fields('multi_select', array(
            Field::make( 'text', 'crb_field_name', 'Field Name' )
            ->set_default_value( 'Untitled' ),
            Field::make( 'text', 'crb_field_tag', 'Field Tag' )
            ->set_default_value( 'untitled' ),
            Field::make( 'text', 'crb_field_multi_select_list', 'Pre-Defined Options List (Separate by Commas)' )
            ->set_default_value( 'untitled' )
        ))
        ->add_fields('image', array(
            Field::make( 'text', 'crb_field_name', 'Field Name' )
            ->set_default_value( 'Untitled' ),
            Field::make( 'text', 'crb_field_tag', 'Field Tag' )
            ->set_default_value( 'untitled' )
        ))
        ->set_layout('tabbed-vertical')
        ->set_duplicate_groups_allowed( true )
        ->set_collapsed( false )
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
                'field' => 'crb_map_features',
                'value' => self::get_key(),
                'compare' => 'INCLUDES'
            ))),
        Field::make( 'radio', 'crb_post_loading_options', __( 'Choose Option' ) )
            ->set_options( array(
                'crb_static' => 'Static loading',
                'crb_dynamic' => 'Dynamic loading (REST API)',
            ) )
            ->set_conditional_logic( array(
                'relation' => 'AND',
                array(
                    'field' => 'crb_map_features',
                    'value' => self::get_key(),
                    'compare' => 'INCLUDES'
                ))),
        Field::make( 'text', 'crb_static_variable', __( 'Static Variable' ) )
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
            'field' => 'crb_map_features',
            'value' => self::get_key(),
            'compare' => 'INCLUDES'
            ),
            array(
            'field' => 'crb_post_loading_options',
            'value' => 'crb_static',
            'compare' => '='
            )
        )),
        Field::make( 'multiselect', 'crb_additional_post_features', __( 'Additional Post Features' ) ) 
        ->add_options( array(
            'crb_show_author_column' => 'Show Author on Post Column',
            'crb_show_date_published_column' => 'Show Date Published on Post Column'
        ) )
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
                'field' => 'crb_map_features',
                'value' => self::get_key(),
                'compare' => 'INCLUDES'
            ))),
        
        );
    }

    // Registers fields in options for feature.
    public static function register_carbon_fields_options(): array
    {
        return array(
        Field::make( 'checkbox', 'crb_create_custom_map_posts', 'Create Custom Map Posts' )
            ->set_conditional_logic( array(
                'relation' => 'AND',
                array(
                    'field' => 'crb_theme',
                    'value' => MapThemes::get_all_map_themes_with_feature(self::get_key()),
                    'compare' => 'IN'
                )
        ) ),
        Field::make( 'text', 'crb_post_type_name', 'Post Type Name' )                
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
                'field' => 'crb_create_custom_map_posts',
                'value' => true,
            ),
            array(
                'field' => 'crb_theme',
                'value' => MapThemes::get_all_map_themes_with_feature(self::get_key()),
                'compare' => 'IN'
            )
        ) ),
        Field::make( 'text', 'crb_post_type_name_singular', 'Post Type Name (Singular)' )                
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
                'field' => 'crb_create_custom_map_posts',
                'value' => true,
            ),
            array(
                'field' => 'crb_theme',
                'value' => MapThemes::get_all_map_themes_with_feature(self::get_key()),
                'compare' => 'IN'
            )
        ) ),
        Field::make( 'text', 'crb_post_type_name_tag', 'Post Type Name Tag' )                
        ->set_conditional_logic( array(
            'relation' => 'AND',
            array(
                'field' => 'crb_create_custom_map_posts',
                'value' => true,
            ),
            array(
                'field' => 'crb_theme',
                'value' => MapThemes::get_all_map_themes_with_feature(self::get_key()),
                'compare' => 'IN'
            )
        ) )
        );
    }

    public static function create_custom_post_type() {
        $maps = get_plugin_options('crb_maps');
    
        if ( $maps ) {
            foreach ($maps as $map) {
               $create_custom_map_posts = $map['crb_create_custom_map_posts'];
    
               if ($create_custom_map_posts) {
                $map_title = $map['crb_map_title'];
                $post_type_name = $map['crb_post_type_name'];
                $post_type_name_singular = $map['crb_post_type_name_singular'];
                $post_type_name_tag = $map['crb_post_type_name_tag'];

                // if ($post_type_name_tag !== $post_type_tag) continue;
                
    
                $args = array(
                    "public"=> true,
                    "map_meta_cap" => true,
                    "has_archive" => true,
                    "menu_position" => 30,
                    "publicly_queryable" => false,
                    "labels"=> array(
                        "name"=> $post_type_name,
                        "singular_name"=> $post_type_name_singular,
                    ),
                    "capability_type" => "post",
                    "capabilities" => array(
                        "create_posts"=> true
                    ),
                    "supports" => ['author'],
                );
    
                register_post_type($post_type_name_tag, $args);
                
                // Force remove custom-fields support
                remove_post_type_support($post_type_name_tag, 'custom-fields'); 
                
                // add_filter("manage_" . $post_type_name_tag . "_posts_columns", [__CLASS__, 'custom_submission_columns']);
                // add_action("manage_" . $post_type_name_tag . "_posts_custom_column", [__CLASS__, 'fill_submission_columns'], 10, 2);
               }
            }
        
            // update_option( 'my_time_option_timestamp', $time );
        }
    }

    public static function get_map_post_fields_by_theme($theme_name) {
        $map_themes = MapThemes::$map_themes;
        $fields = [];

        foreach ($map_themes as $map_theme) {
            $name = get_map_post_meta($map_theme->ID, 'crb_map_theme_tag');

            if ($name === $theme_name) {
                $fields = get_map_post_meta($map_theme->ID, 'crb_map_post_fields');
                syslog(LOG_INFO, json_encode($fields[1], JSON_PRETTY_PRINT));
            }
            // syslog(LOG_INFO, 'Theme Name: ' . $name);
            
        }

        return $fields;
    }

    public static function create_carbon_post_meta_box() {
        $maps = get_plugin_options('crb_maps');
        
    
        if ( $maps ) {
            foreach ($maps as $map) {
               $create_custom_map_posts = $map['crb_create_custom_map_posts'];
    
               if ($create_custom_map_posts) {
                $post_type_name_tag = $map['crb_post_type_name_tag'];
                $post_theme = $map['crb_theme'];

                
                $fields = self::get_map_post_fields_by_theme($post_theme);


                // $theme_meta = get_map_post_meta(post_id: $post_id, $post_theme);
    
                self::create_carbon_post_fields($post_type_name_tag, $fields);
    
               }
            }
        }
    }

    private static function get_carbon_field_from_field_type($field_type, $index) {
        
        switch($field_type['_type']) {
            case 'text':
                $index--;
            return Field::make('text', $field_type['crb_field_tag'], $field_type['crb_field_name']);

            case 'rich_text':
                $index--;
            return Field::make( 'rich_text', $field_type['crb_field_tag'] . $index, $field_type['crb_field_name'] );

            case 'date':
                $index--;
            return Field::make( 'date', $field_type['crb_field_tag'], $field_type['crb_field_name'] );

            case 'multi_select':
                $index--;
                $multi_select_list = $field_type['crb_field_multi_select_list'];

                // Parse the options string into an associative array
                $options = [];
                if (!empty($multi_select_list)) {
                    $pairs = explode(',', $multi_select_list);
                    foreach ($pairs as $pair) {
                        $pair = trim($pair);
                        if (strpos($pair, '=>') !== false) {
                            list($key, $value) = explode('=>', $pair, 2);
                            $options[trim($key)] = trim($value);
                        } else {
                            // fallback: use value as both key and label
                            $options[$pair] = $pair;
                        }
                    }
                }

                return Field::make('multiselect', $field_type['crb_field_tag'], $field_type['crb_field_name'])
                    ->add_options($options);

            case 'image':
                $index--;
            return Field::make( 'image', $field_type['crb_field_tag'], $field_type['crb_field_name'] )
            ->set_value_type( 'url' );
        }

        return Field::make( 'separator', 'crb_separator_error_' . $index, 
        __( 'Something went wrong with registering a custom field.' ) );

    }

    // private static function setup_search() {
    //     global $typenow;
    //     if ($typenow === 'bennet_map_post') {
    //         add_filter('posts_search', function($search, $query) { return Posts::map_post_search_override($search, $query); }, 10, 2);
    //     }
    // }

    // private static function map_post_search_override($search, $query) {
    //     global $wpdb;
    //     if ($query->is_main_query() && !empty($query->query['s'])) {
    //         $sql = "
    //         or exists (
    //             select * from {$wpdb->postmeta} where post_id={$wpdb->posts}.ID
    //             and meta_key in ('crb_title', 'crb_description', 'crb_date')
    //             and meta_value like %s
    //         )
    //         ";
    //         $like = '%' . $wpdb->esc_like($query->query['s']) .'%';
    //         $search = preg_replace("#\({$wpdb->posts}.post_title LIKE [^)]+\)\K#",
    //         $wpdb->prepare($sql, $like), $search);
    //     }
    //     return $search;
    // }

    // Create Carbon Fields from selected fields in from Map Theme.
    private static function create_carbon_fields_from_fields($post_type_name_tag, $fields) {

        $carbon_fields = [];
        $post_column_fields = [];
        $fill_column_info = [];

        $index = 1;

        foreach($fields as $field) {
            $index++;
            array_push($carbon_fields, self::get_carbon_field_from_field_type($field, $index));  

            if (isset($field['crb_field_post_column_checkbox']) && $field['crb_field_post_column_checkbox'] == true) {

                $post_column_fields[$field['crb_field_tag'] . '_column'] = __($field['crb_field_name'], 'custom-leaflet-map');
                $fill_column_info[$field['crb_field_tag'] . '_column'] = $field['crb_field_tag'];
            }
            
        }

        // Create post column fields

        add_filter("manage_" . $post_type_name_tag . "_posts_columns", function() use($post_column_fields)  
        {
            return $post_column_fields;
        });

        // Assign values to post column fields
        
        add_action("manage_{$post_type_name_tag}_posts_custom_column", 
        function($column, $post_id) use($fill_column_info) {
            if (isset($fill_column_info[$column])) {
                echo esc_html(get_map_post_meta($post_id, $fill_column_info[$column]));
            }
        }, 10, 2);

        return $carbon_fields;
    }
    
    private static function create_carbon_post_fields($post_type_name_tag, $fields) {
    
        Container::make( 'post_meta', __( 'Post Options', 'crb' ) )
        ->where('post_type', '=', $post_type_name_tag)
        ->add_fields(array(
            ...self::create_carbon_fields_from_fields($post_type_name_tag, $fields)
        ));
    
    }
    
    
    private static function display_submission() {
        $post_metas = get_post_meta(get_the_ID());
    
    
        unset($post_metas['_edit_lock']);
        echo json_encode(get_post_meta(get_the_ID()));
        echo '<ul>';
        foreach($post_metas as $key => $value) {
            syslog(1, $key);
            echo '<li> <strong>' . ucfirst($key) . '</strong>:<br/> ' . esc_html($value[0]) .'</li>';
        }
        echo '</ul>';
    
        // Hard Code
        // echo 'Name:'.get_post_meta(get_the_ID(),'name', true);
    }
}



?>