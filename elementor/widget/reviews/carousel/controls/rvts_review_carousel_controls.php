<?php

use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_controls {

    public function register(Widget_Base $widget ) {

        /*
         * Review Template section.
         */
        $widget->start_controls_section(
            'template_section',
            [
                'label' => esc_html__(
                    'Review Template',
                    'reviewits'
                ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        /*
         * Template selection.
         */
        $template_options = (
            new rvts_review_grid_template_options()
        )->get();

        $widget->add_control(
            'template_id',
            [
                'label' => esc_html__(
                    'Choose Template',
                    'reviewits'
                ),
                'type' => \Elementor\Controls_Manager::SELECT2,
                'label_block' => true,
                'options' => $template_options,
                'default' => '',
                'select2options' => [
                    'placeholder' => esc_html__(
                        'Select a Review Template',
                        'reviewits'
                    ),
                ],
            ]
        );

        /*
         * Create template link.
         */
        $create_url = rvts_review_loop_item_document::get_create_url();

        $widget->add_control(
            'create_template',
            [
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw' => sprintf(
                    '<a href="%s" target="_blank" class="elementor-button elementor-button-success" style="display:block;text-align:center;margin-top:5px;">+ %s</a>',
                    esc_url( $create_url ),
                    esc_html__(
                        'Create a template',
                        'reviewits'
                    )
                ),
            ]
        );

        /*
         * Review selection.
         */
        ( new rvts_review_carousel_reviews_controls() )->register(
            $widget
        );

        /*
         * Slides per view selection.
         */
        ( new rvts_review_carousel_slides_per_view_controls() )->register(
            $widget
        ); 

        /*
         * Arrows selection.
         */
        ( new rvts_review_carousel_arrows_controls() )->register(
            $widget
        );
        

        /*
         * Pagination selection.
         */
        ( new rvts_review_carousel_pagination_controls() )->register(
            $widget
        );

        /*
         * arrow icon selection.
         */

        ( new rvts_review_carousel_arrow_icon_controls() )->register(
            $widget 
        );
        
        /*
         * Slides to Scroll selection.
         */
        ( new rvts_review_carousel_slides_to_scroll_controls() )->register(
            $widget
        );     
        
        /*
         * Arrow Position selection.
         */
        ( new rvts_review_carousel_arrow_position_controls() )->register(
            $widget
        ); 
        
        /**
         * Arrow Position Selector
         */

        ( new rvts_review_carousel_previous_arrow_position_controls() )-> register(
            $widget
        );

        ( new rvts_review_carousel_next_arrow_position_controls() )->register(
            $widget
        ); 

        /*
         * Autoplay selection.
         */
        ( new rvts_review_carousel_autoplay_controls() )->register(
            $widget
        );
        
        /**
         * Autoplay Speed selection.
         */
        ( new rvts_review_carousel_autoplay_speed_controls() )->register( 
            $widget 
        );
        
        /**
         * Pause On Hover
         */

        ( new rvts_review_carousel_pause_on_hover_controls() )->register( 
            $widget 
        );

        $widget->end_controls_section();
    }
}