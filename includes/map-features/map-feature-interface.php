<?php

namespace CustomLeafletMap;

interface IMapFeature {

    public static function get_key(): string;
    
    public static function get_name(): string;

    public static function register_feature(): void;

    // Registers fields in Map Themes custom posts for feature.
    public static function register_feature_map_themes_fields(): array;

    // Registers fields in options for feature.
    public static function register_carbon_fields_options(): array;

}

?>