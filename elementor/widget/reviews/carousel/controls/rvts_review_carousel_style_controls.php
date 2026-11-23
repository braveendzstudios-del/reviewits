<?php
use Elementor\Widget_Base;
class rvts_review_carousel_style_controls {

    public function register( Widget_Base $widget ) {

        $widget->start_controls_section(
            'carousel_style_section',
            [
                'label' => esc_html__( 'Carousel Style', 'reviewits' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        ( new rvts_review_carousel_gap_controls() )->register( $widget );

        $widget->end_controls_section();
    }
}