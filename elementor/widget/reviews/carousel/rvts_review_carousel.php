
<?php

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

        // Carousel controls will be registered here.

    }

    protected function render() {

        // Carousel rendering will be implemented here.

    }

}
