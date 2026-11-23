
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_next_arrow_position_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        /*
         * Next Arrow Horizontal Position.
         */
        $widget->add_control(
            'next_arrow_horizontal_position',
            [
                'label' => esc_html__(
                    'Next Arrow Horizontal Position',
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
                    '{{WRAPPER}} .rvts-review-carousel-next' =>
                        'right: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        /*
         * Next Arrow Vertical Position.
         */
        $widget->add_control(
            'next_arrow_vertical_position',
            [
                'label' => esc_html__(
                    'Next Arrow Vertical Position',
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
                    '{{WRAPPER}} .rvts-review-carousel-next' =>
                        'top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }
}
