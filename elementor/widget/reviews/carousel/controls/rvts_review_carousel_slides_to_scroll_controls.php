
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_slides_to_scroll_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'slides_to_scroll',
            [
                'label' => esc_html__(
                    'Slides to Scroll',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 1,
            ]
        );
    }
}