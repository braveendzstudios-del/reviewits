<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_autoplay_speed_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'carousel_autoplay_speed',
            [
                'label' => esc_html__( 'Autoplay Speed', 'reviewits' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1000,
                'max' => 20000,
                'step' => 500,
                'default' => 5000,
                'condition' => [
                    'carousel_autoplay' => 'yes',
                ],
            ]
        );

    }
}