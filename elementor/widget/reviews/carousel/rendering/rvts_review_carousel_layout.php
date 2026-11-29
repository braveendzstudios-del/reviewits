
<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class rvts_review_carousel_layout {

    public function render(
        array $settings,
        array $reviews,
        int $template_id
    ) {

        /*
         * Responsive slides settings.
         */
        $desktop_slides = isset( $settings['slides_per_view'] )
            ? max( 1, absint( $settings['slides_per_view'] ) )
            : 3;

        $tablet_slides = isset( $settings['slides_per_view_tablet'] )
            ? max( 1, absint( $settings['slides_per_view_tablet'] ) )
            : 2;

        $mobile_slides = isset( $settings['slides_per_view_mobile'] )
            ? max( 1, absint( $settings['slides_per_view_mobile'] ) )
            : 1;

        $slides_to_scroll = isset( $settings['slides_to_scroll'] )
            ? max( 1, absint( $settings['slides_to_scroll'] ) )
            : 1;

        /*
         * Navigation settings.
         */
        $show_arrows = isset( $settings['show_arrows'] )
            && 'yes' === $settings['show_arrows'];

        $show_pagination = isset( $settings['show_pagination'] )
            && 'yes' === $settings['show_pagination'];

        /*
         * Responsive CSS variables.
         */
        $carousel_style = sprintf(
            '--rvts-slides-desktop:%d;
            --rvts-slides-tablet:%d;
            --rvts-slides-mobile:%d;',
            $desktop_slides,
            $tablet_slides,
            $mobile_slides
        );

        /*
         * Unique carousel instance.
         */
        $carousel_id = wp_unique_id(
            'rvts-review-carousel-'
        );


                /*
        * Individual arrow positioning.
        */
        $previous_arrow_horizontal = isset( $settings['previous_arrow_horizontal_position']['size'] )
            ? floatval( $settings['previous_arrow_horizontal_position']['size'] )
            : 0;

        $previous_arrow_vertical = isset( $settings['previous_arrow_vertical_position']['size'] )
            ? floatval( $settings['previous_arrow_vertical_position']['size'] )
            : 0;

        $next_arrow_horizontal = isset( $settings['next_arrow_horizontal_position']['size'] )
            ? floatval( $settings['next_arrow_horizontal_position']['size'] )
            : 0;

        $next_arrow_vertical = isset( $settings['next_arrow_vertical_position']['size'] )
            ? floatval( $settings['next_arrow_vertical_position']['size'] )
            : 0;

        /*
        * Arrow position.
        */
        $arrow_position = isset( $settings['arrow_position'] )
            ? $settings['arrow_position']
            : 'outside';
        
        /*
        * Autoplay settings.
        */
        $carousel_autoplay = isset( $settings['carousel_autoplay'] )
            && 'yes' === $settings['carousel_autoplay'];

        $carousel_autoplay_speed = isset( $settings['carousel_autoplay_speed'] )
            ? max( 1000, absint( $settings['carousel_autoplay_speed'] ) )
            : 5000;

        $carousel_pause_on_hover = isset( $settings['carousel_pause_on_hover'] )
            && 'yes' === $settings['carousel_pause_on_hover'];
            

        /*
         * Carousel wrapper.
         */
        echo '<div
            id="' . esc_attr( $carousel_id ) . '"
            class="rvts-review-carousel"
            style="' . esc_attr( $carousel_style ) . '"
            data-slides-desktop="' . esc_attr( $desktop_slides ) . '"
            data-slides-tablet="' . esc_attr( $tablet_slides ) . '"
            data-slides-mobile="' . esc_attr( $mobile_slides ) . '"
            data-slides-scroll="' . esc_attr( $slides_to_scroll ) . '"
            data-arrow-position="' . esc_attr( $arrow_position ) . '"
            data-prev-horizontal="' . esc_attr( $previous_arrow_horizontal ) . '"
            data-prev-vertical="' . esc_attr( $previous_arrow_vertical ) . '"
            data-next-horizontal="' . esc_attr( $next_arrow_horizontal ) . '"
            data-next-vertical="' . esc_attr( $next_arrow_vertical ) . '"
            data-next-vertical="' . esc_attr( $next_arrow_vertical ) . '"
            data-carousel-autoplay="' . esc_attr( $carousel_autoplay ? 'yes' : 'no' ) . '"
            data-carousel-autoplay-speed="' . esc_attr( $carousel_autoplay_speed ) . '"
            data-carousel-pause-on-hover="' . esc_attr( $carousel_pause_on_hover ? 'yes' : 'no' ) . '"
            
        >';

        /*
         * Viewport and track.
         */
        echo '<div class="rvts-review-carousel-viewport">';
        echo '<div class="rvts-review-carousel-track">';

        /*
         * Render review cards.
         */
        foreach ( $reviews as $review ) {

            if ( empty( $review['id'] ) ) {
                continue;
            }

            echo '<div class="rvts-review-carousel-item">';

            ( new rvts_review_loop() )->render(
                $template_id,
                [ $review ]
                
            );

            echo '</div>';
        }

        echo '</div>';
        echo '</div>';

            /*
            * Arrow icon settings.
            */
            $previous_arrow_icon = ! empty( $settings['carousel_prev_arrow_icon']['url'] )
                ? $settings['carousel_prev_arrow_icon']['url']
                : plugins_url( '../../../../assets/svg/arrow-left.svg', __FILE__ );

            $next_arrow_icon = ! empty( $settings['carousel_next_arrow_icon']['url'] )
                ? $settings['carousel_next_arrow_icon']['url']
                : plugins_url( '../../../../assets/svg/arrow-right.svg', __FILE__ );

        /*
         * Navigation arrows.
         */
        if ( $show_arrows ) {

            echo '<div class="rvts-review-carousel-arrows">';

            
            echo '<button
                type="button"
                class="rvts-review-carousel-prev"
                aria-label="' . esc_attr__(
                    'Previous reviews',
                    'reviewits'
                ) . '">
                <span
                    class="rvts-review-carousel-arrow-icon"
                    aria-hidden="true"
                    style="--rvts-arrow-icon-url: url(&quot;' . esc_url( $previous_arrow_icon ) . '&quot;);">
                </span>
            </button>';

            echo '<button
                type="button"
                class="rvts-review-carousel-next"
                aria-label="' . esc_attr__(
                    'Next reviews',
                    'reviewits'
                ) . '">
                <span
                    class="rvts-review-carousel-arrow-icon"
                    aria-hidden="true"
                    style="--rvts-arrow-icon-url: url(&quot;' . esc_url( $next_arrow_icon ) . '&quot;);">
                </span>
            </button>';

            echo '</div>';
        }

        /*
         * Pagination.
         */
        if ( $show_pagination ) {

            echo '<div
                class="rvts-review-carousel-pagination"
                aria-label="' . esc_attr__(
                    'Carousel pagination',
                    'reviewits'
                ) . '"
            ></div>';
        }

        echo '</div>';
    }
}
