
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel extends \Elementor\Widget_Base {

    public function get_name() {

        return 'rvts_review_carousel';

    }


    public function get_title() {

        return esc_html__(
            'Review Carousel',
            'reviewits'
        );

    }


    public function get_icon() {

        return 'eicon-slider-push';

    }


    public function get_categories() {

        return [ 'reviewits' ];

    }


    protected function register_controls() {

        ( new rvts_review_carousel_controls() )->register( $this );

        ( new rvts_review_carousel_style_controls() )->register( $this );

    }


    protected function render() {

        $settings = $this->get_settings_for_display();

        ( new rvts_review_carousel_render() )->render(
            $settings
        );
        

    }

}
