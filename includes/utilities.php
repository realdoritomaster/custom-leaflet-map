<?php

namespace CustomLeafletMap;

function get_plugin_options($name) {
    return carbon_get_theme_option($name);
}

function get_map_post_meta($post_id, $name) {
    return carbon_get_post_meta($post_id, $name);
}

function get_current_post_values($name) {
    return carbon_get_the_post_meta($name);
}

function setup_search($post_type) {
    add_filter('posts_search', __NAMESPACE__ . '\\map_post_search_override', 10, 2);
}

// Not Working!
function map_post_search_override($search, $query) {
    global $wpdb;

    // Debug: log the search term and post type.
    $search_term_raw = $query->get('s');
    $pt = $query->get('post_type');
    error_log("map_post_search_override: s = '{$search_term_raw}', post_type = '{$pt}'");

    // For debugging remove the post type check (or ensure it matches your actual post type)
    if ($query->is_main_query() && $query->is_search() && !empty($search_term_raw)
        // && $pt === 'bennet_map_post' // Optionally remove this during testing.
    ) {
        $search_term = '%' . $wpdb->esc_like($search_term_raw) . '%';
        // Build a new search clause that only returns posts that have a 'crb_title' meta value matching the search term.
        $meta_search = $wpdb->prepare(
            " AND {$wpdb->posts}.ID IN (
                SELECT post_id FROM {$wpdb->postmeta}
                WHERE meta_key = 'crb_title'
                AND meta_value LIKE %s
            )",
            $search_term
        );
        error_log("map_post_search_override: meta_search clause = '{$meta_search}'");
        return $meta_search;
    }
    error_log("map_post_search_override: returning unmodified search: '{$search}'");
    return $search;
}