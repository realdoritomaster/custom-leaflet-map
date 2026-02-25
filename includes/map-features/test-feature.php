<?php

namespace CustomLeafletMap;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

class TestFeature implements IMapFeature {

    public static function get_key(): string {
        return 'test_feature';
    }

	public static function get_name(): string {
		return 'Test Feature';
	}

	public static function register_feature(): void {

	}

	public static function register_feature_map_themes_fields(): array {
		return array(
			Field::make( 'checkbox', 'crb_create_custom_map_test', 'Test Feature' )
			->set_conditional_logic( array(
				'relation' => 'AND',
				array(
					'field' => 'crb_map_features',
					'value' => self::get_key(),
					'compare' => 'INCLUDES'
				)))
			);
	}

	public static function register_carbon_fields_options(): array {
		return [];
	}
}

?>