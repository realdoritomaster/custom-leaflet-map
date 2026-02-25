<?php

namespace CustomLeafletMap;

class MapFeatures {

    static public $map_features = [
        Posts::class,
        TestFeature::class
    ];

    static public function get_map_features_as_key_pairs() {
        $array = [];

        foreach (self::$map_features as $feature) {
            $array += array($feature::get_key() => $feature::get_name());
        }

        return $array;
    }

}

?>