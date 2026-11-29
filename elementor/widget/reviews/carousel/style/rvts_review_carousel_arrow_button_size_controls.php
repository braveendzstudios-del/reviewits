<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_button_size_controls {

    /**
     * Register arrow button size controls.
     *
     * @param \Elementor\Widget_Base $widget
     * @return void
     */
    public function register( $widget ) {

        /*
         * Button Width.
         */
        $widget->add_control(
            'carousel_arrow_button_width',
            [
                'label' => esc_html__( 'Button Width', 'reviewits' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        /*
         * Button Height.
         */
        $widget->add_control(
            'carousel_arrow_button_height',
            [
                'label' => esc_html__( 'Button Height', 'reviewits' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 20,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 1,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        
/*
 * Button Padding.
 */
$widget->add_control(
    'carousel_arrow_button_padding',
    [
        'label' => esc_html__(
            'Button Padding',
            'reviewits'
        ),
        'type' => \Elementor\Controls_Manager::DIMENSIONS,
        'size_units' => [ 'px', '%', 'em' ],
        'default' => [
            'top' => 0,
            'right' => 0,
            'bottom' => 0,
            'left' => 0,
            'unit' => 'px',
            'isLinked' => true,
        ],
        'selectors' => [
            '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
    ]
);


    }   

}