<?php

namespace CustomLeafletMap;

class MapTheme {
    public $name;
    public $description;
    public $thumbnail_url;

    function __construct($name, $description, $thumbnail_url) {
        $this->name = $name;
        $this->description = $description;
        $this->thumbnail_url = $thumbnail_url;
    }

    function get_map_features() {
        
    }

    function get_map_theme_field($args) {

        ?>
                <div class="map-theme map-theme-box" style="background-image: url(<?php echo $this->thumbnail_url ?>); background-size: cover; background-repeat: no-repeat;">
                    <span class="title-container">
                        <div class="title"><?php echo $this->name ?> </div>

                        

                        <?php if (is_object($args) && property_exists($args, 'display_toolbox') && $args->display_toolbox) { ?>
                        
                        <div class="map-theme-btn-container">
                            <div class="edit-map-theme-btn">
                                <span class="dashicons dashicons-edit"></span>
                            </div>
                            <div class="edit-map-theme-btn">
                                <span class="dashicons dashicons-visibility"></span>
                            </div>
                        </div>

                        <?php } ?>


                                
                    </span>
                    <span class="description"><?php echo $this->description ?></span>
                </div>
	<?php
    }


}

?>