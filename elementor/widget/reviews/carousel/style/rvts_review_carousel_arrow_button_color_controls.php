
<?php

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_button_color_controls {

    public function register( Widget_Base $widget ) {

        $widget->add_control(
            'carousel_arrow_button_background',
            [
                'label' => esc_html__(
                    'Button Background Color',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'transparent',
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrows button' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

    }

}
