<?php

namespace CustomLeafletMap;

use Carbon_Fields\Container;
use Carbon_Fields\Field;


add_action('carbon_fields_register_fields', __NAMESPACE__ . '\create_options_page');


function register_additional_fields_from_map_features(): array {
    return [


        ...Posts::register_carbon_fields_options()

    ];
}

function create_options_page() {
    // Container::make( 'post_meta', __( 'Post Options', 'crb' ) )
    // ->where('post_type', '=', "bennet_map_post")
    // ->add_fields(array(
    //     Field::make('text', 'map_post_title', 'Map Post Title'),
    // ));

    $parent = Container::make( 'theme_options', __('Custom Leaflet Maps', 'general') ) 
    ->set_page_file('general')
    ->set_page_menu_position(32)
    ->set_icon('dashicons-admin-site')
    ->add_fields( array(
        Field::make( 'complex', 'crb_maps' )
        ->add_fields( array(
            Field::make( 'checkbox', 'crb_show_map_title', 'Show Map Title' ),
            Field::make( 'text', 'crb_map_title', 'Map Title' )
                ->set_conditional_logic( array(
                    array(
                        'field' => 'crb_show_map_title',
                        'value' => true,
                    )
                ) ),
            Field::make( 'select', 'crb_theme', __( 'Choose Theme' ) )
            ->set_options( MapThemes::get_all_map_theme_titles() ),
            ...register_additional_fields_from_map_features(),
            Field::make( 'text', 'crb_map_shortcode' ),
        ) )

    ) ); 
 

    create_theme_tab($parent);
}



function create_theme_tab($parent) {

    Container::make( 'theme_options', __('Map Themes', 'map-themes') )
    ->set_page_file('map-themes')
    ->set_page_parent($parent)
    ->add_fields(array(
        Field::make( 'html', 'crb_html', __( 'Section Description' ) )
	->set_html( sprintf( '<p>View, edit, or create map themes</p>', __( 'Here, you can add some useful description for the fields below / above this text.' ) ) ),
    MapThemes::make()
    )); 
}