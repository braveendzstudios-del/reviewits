
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_previous_arrow_position_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        /*
         * Previous Arrow Horizontal Position.
         */
        $widget->add_control(
            'previous_arrow_horizontal_position',
            [
                'label' => esc_html__(
                    'Previous Arrow Horizontal Position',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' , '%' , 'em' ],
                'range' => [
                    'px' => [
                        'min' => -1000,
                        'max' => 1000,
                    ],

                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],

                    'em' => [
                        'min' => -10,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],

                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-prev' =>
                        'left: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        /*
         * Previous Arrow Vertical Position.
         */
        $widget->add_control(
            'previous_arrow_vertical_position',
            [
                'label' => esc_html__(
                    'Previous Arrow Vertical Position',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' , '%' , 'em' ],
                'range' => [
                    'px' => [
                        'min' => -200,
                        'max' => 200,
                    ],
                    
                    '%' => [
                        'min' => -100,
                        'max' => 100,
                    ],

                    'em' => [
                        'min' => -10,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 0,
                ],

                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-prev' =>
                        'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }
}
