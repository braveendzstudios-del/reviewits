
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_reviews_controls {

    public function register( \Elementor\Widget_Base $widget ) {

        $widget->add_control(
            'carousel_reviews_to_show',
            [
                'label' => esc_html__(
                    'Reviews to Show',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'all' => esc_html__(
                        'All',
                        'reviewits'
                    ),
                    'custom' => esc_html__(
                        'Custom Number',
                        'reviewits'
                    ),
                ],
                'default' => 'all',
            ]
        );

        $widget->add_control(
            'carousel_reviews_number',
            [
                'label' => esc_html__(
                    'Number of Reviews',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'step' => 1,
                'default' => 6,
                'condition' => [
                    'carousel_reviews_to_show' => 'custom',
                ],
            ]
        );
    }
}
