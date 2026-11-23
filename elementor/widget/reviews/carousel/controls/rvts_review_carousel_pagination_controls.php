
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_pagination_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'show_pagination',
            [
                'label' => esc_html__(
                    'Show Pagination',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'reviewits' ),
                'label_off' => esc_html__( 'No', 'reviewits' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
    }
}
