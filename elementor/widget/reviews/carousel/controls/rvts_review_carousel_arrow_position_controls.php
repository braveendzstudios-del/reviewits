
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_position_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'arrow_position',
            [
                'label' => esc_html__(
                    'Arrow Position',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'inside' => esc_html__(
                        'Inside',
                        'reviewits'
                    ),
                    'outside' => esc_html__(
                        'Outside',
                        'reviewits'
                    ),
                ],
                'default' => 'outside',
            ]
        );
    }
}
