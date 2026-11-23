
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_empty_state {

    public function render( string $type = 'template' ) {

        /*
         * Empty state content.
         */
        if ( 'reviews' === $type ) {

            $title = esc_html__(
                'No Reviews Found',
                'reviewits'
            );

            $description = esc_html__(
                'There are no reviews to display yet.',
                'reviewits'
            );

        } else {

            $title = esc_html__(
                'Select a Review Template',
                'reviewits'
            );

            $description = esc_html__(
                'Choose a Review Template to display your reviews.',
                'reviewits'
            );
        }

        /*
         * Empty state HTML.
         */
        echo '
        <div class="rvts-review-carousel-empty">

            <div class="rvts-review-carousel-empty-icon">
                <i class="eicon-slider-push"></i>
            </div>

            <h3>
                ' . esc_html( $title ) . '
            </h3>

            <p>
                ' . esc_html( $description ) . '
            </p>

        </div>';
    }
}
