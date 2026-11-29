
<?php

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_button_border_controls {

    public function register( Widget_Base $widget ) {

        /*
         * Border Type.
         */
        $widget->add_control(
            'carousel_arrow_button_border_type',
            [
                'label' => esc_html__(
                    'Border Type',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'none',
                'options' => [
                    'none'   => esc_html__( 'None', 'reviewits' ),
                    'solid'  => esc_html__( 'Solid', 'reviewits' ),
                    'double' => esc_html__( 'Double', 'reviewits' ),
                    'dotted' => esc_html__( 'Dotted', 'reviewits' ),
                    'dashed' => esc_html__( 'Dashed', 'reviewits' ),
                ],
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'border-style: {{VALUE}};',
                ],
            ]
        );

        /*
         * Border Width.
         */
        $widget->add_control(
            'carousel_arrow_button_border_width',
            [
                'label' => esc_html__(
                    'Border Width',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'default' => [
                    'top' => 1,
                    'right' => 1,
                    'bottom' => 1,
                    'left' => 1,
                    'unit' => 'px',
                    'isLinked' => true,
                ],
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => [
                    'carousel_arrow_button_border_type!' => 'none',
                ],
            ]
        );

        /*
         * Border Color.
         */
        $widget->add_control(
            'carousel_arrow_button_border_color',
            [
                'label' => esc_html__(
                    'Border Color',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#DDDDDD',
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'border-color: {{VALUE}};',
                ],
                'condition' => [
                    'carousel_arrow_button_border_type!' => 'none',
                ],
            ]
        );

        /*
         * Border Radius.
         */
        $widget->add_control(
            'carousel_arrow_button_border_radius',
            [
                'label' => esc_html__(
                    'Border Radius',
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
                        'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

    }

}
