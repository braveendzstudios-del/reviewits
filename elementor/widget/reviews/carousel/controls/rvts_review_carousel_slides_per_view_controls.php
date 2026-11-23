
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_slides_per_view_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_responsive_control(
            'slides_per_view',
            [
                'label' => esc_html__(
                    'Slides Per View',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 3,
                'tablet_default' => 2,
                'mobile_default' => 1,
            ]
        );
    }
}
