
<?php

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_color_controls {

    public function register( Widget_Base $widget ) {

        $widget->add_control(
            'carousel_arrow_icon_color',
            [
                'label' => esc_html__(
                    'Arrow Icon Color',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .rvts-review-carousel-arrow-icon' =>
                        'background-color: {{VALUE}};',
                ],
            ]
        );

    }

}
