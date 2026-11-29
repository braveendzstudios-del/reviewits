
<?php

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_arrow_icon_controls {

    public function register( Widget_Base $widget ) {

        // Previous Arrow SVG.
        $widget->add_control(
            'carousel_prev_arrow_icon',
            [
                'label' => esc_html__(
                    'Previous Arrow',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'media_types' => [ 'svg' ],
                'default' => [
                    'url' => plugins_url(
                        '../../../../assets/svg/arrow-left.svg',
                        __FILE__
                    ),
                ],
            ]
        );

        // Next Arrow SVG.
        $widget->add_control(
            'carousel_next_arrow_icon',
            [
                'label' => esc_html__(
                    'Next Arrow',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'media_types' => [ 'svg' ],
                'default' => [
                    'url' => plugins_url(
                        '../../../../assets/svg/arrow-right.svg',
                        __FILE__
                    ),
                ],
            ]
        );

    }

}
