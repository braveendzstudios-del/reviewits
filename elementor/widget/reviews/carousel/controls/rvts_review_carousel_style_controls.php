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

        /*
         * Arrow size controls.
         */
        ( new rvts_review_carousel_arrow_size_controls() )->register( $widget );
        ( new rvts_review_carousel_arrow_button_size_controls() )->register( $widget );

        /*
         * Arrow color controls.
         */
        ( new rvts_review_carousel_arrow_color_controls() )->register( $widget );

        /*
         * Arrow button color controls.
         */
        ( new rvts_review_carousel_arrow_button_color_controls() )->register( $widget );

        /*
         * Arrow button border controls.
         */
        ( new rvts_review_carousel_arrow_button_border_controls() )->register( $widget );  


        $widget->end_controls_section();
    }
}