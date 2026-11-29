
<?php

if (! defined('ABSPATH')) {
    exit;
}

class rvts_review_carousel_gap_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_responsive_control(
            'slides_gap',
            [
                'label' => esc_html__(
                    'Slides Gap',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-track' =>
                        '--rvts-carousel-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
    }
}
