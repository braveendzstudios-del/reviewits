<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_pause_on_hover_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'carousel_pause_on_hover',
            [
                'label' => esc_html__( 'Pause on Hover', 'reviewits' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Yes', 'reviewits' ),
                'label_off' => esc_html__( 'No', 'reviewits' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'carousel_autoplay' => 'yes',
                ],
            ]
        );

    }
}