jQuery(document).ready(function ($) {

    $('.rvts-review-carousel').each(function () {

        const $carousel = $(this);
        const $track = $carousel.find('.rvts-review-carousel-track');
        const $slides = $track.find('.rvts-review-carousel-item');
        const $pagination = $carousel.find('.rvts-review-carousel-pagination');

        const $prev = $carousel.find('.rvts-review-carousel-prev');
        const $next = $carousel.find('.rvts-review-carousel-next');

        if (!$slides.length) {
            return;
        }

        let currentPage = 0;
        let slidePositions = [];
        let autoplayTimer = null;

        /*
         * Autoplay settings.
         */
        const autoplayEnabled =
            $carousel.attr('data-carousel-autoplay') === 'yes';

        const autoplaySpeed =
            parseInt($carousel.attr('data-carousel-autoplay-speed')) || 5000;

        const pauseOnHover =
            $carousel.attr('data-carousel-pause-on-hover') === 'yes';


        /*
         * Get responsive slides per view.
         */
        function getSlidesPerView() {

            const width = $(window).width();

            if (width <= 767) {
                return parseInt($carousel.data('slides-mobile')) || 1;
            }

            if (width <= 1024) {
                return parseInt($carousel.data('slides-tablet')) || 2;
            }

            return parseInt($carousel.data('slides-desktop')) || 3;
        }


        /*
         * Get slides to scroll.
         */
        function getSlidesToScroll() {
            return parseInt($carousel.data('slides-scroll')) || 1;
        }


        /*
         * Stop autoplay.
         */
        function stopAutoplay() {

            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }


        /*
         * Start autoplay.
         */
        function startAutoplay() {

            stopAutoplay();

            if (!autoplayEnabled || slidePositions.length <= 1) {
                return;
            }

            autoplayTimer = setInterval(function () {

                if (currentPage < slidePositions.length - 1) {
                    currentPage++;
                } else {
                    currentPage = 0;
                }

                updateCarousel();

            }, autoplaySpeed);
        }


        /*
         * Reset autoplay timer.
         */
        function resetAutoplay() {

            if (autoplayEnabled) {
                startAutoplay();
            }
        }


        /*
         * Build pagination positions.
         */
        function buildPagination() {

            const visibleSlides = getSlidesPerView();
            const scrollAmount = getSlidesToScroll();

            const maxPosition = Math.max(
                0,
                $slides.length - visibleSlides
            );

            slidePositions = [];

            for (let i = 0; i <= maxPosition; i += scrollAmount) {
                slidePositions.push(i);
            }

            if (
                slidePositions.length &&
                slidePositions[slidePositions.length - 1] !== maxPosition
            ) {
                slidePositions.push(maxPosition);
            }

            if ($pagination.length) {

                $pagination.empty();

                slidePositions.forEach(function (position, index) {

                    const $dot = $('<button>', {
                        type: 'button',
                        class: 'rvts-review-carousel-dot',
                        'aria-label': 'Go to carousel page ' + (index + 1)
                    });

                    $pagination.append($dot);
                });
            }

            currentPage = Math.min(
                currentPage,
                slidePositions.length - 1
            );

            updateCarousel();
            resetAutoplay();
        }


        /*
         * Move carousel and update active pagination.
         */
        function updateCarousel() {

            const slideIndex = slidePositions[currentPage] || 0;

            const slideOffset = $slides.eq(slideIndex).position().left;

            $track.css(
                'transform',
                'translateX(-' + slideOffset + 'px)'
            );

            if ($pagination.length) {

                $pagination.find('.rvts-review-carousel-dot')
                    .removeClass('active')
                    .eq(currentPage)
                    .addClass('active');
            }
        }


        /*
         * Pagination click.
         */
        $pagination.on(
            'click',
            '.rvts-review-carousel-dot',
            function () {

                currentPage = $(this).index();

                updateCarousel();
                resetAutoplay();
            }
        );


        /*
         * Next arrow.
         */
        $next.on('click', function () {

            if (currentPage < slidePositions.length - 1) {
                currentPage++;
                updateCarousel();
            }

            resetAutoplay();
        });


        /*
         * Previous arrow.
         */
        $prev.on('click', function () {

            if (currentPage > 0) {
                currentPage--;
                updateCarousel();
            }

            resetAutoplay();
        });


        /*
         * Individual Arrow Positioning.
         */
        function updateArrowPositions() {

            const prevHorizontal =
                parseFloat($carousel.attr('data-prev-horizontal')) || 0;

            const prevVertical =
                parseFloat($carousel.attr('data-prev-vertical')) || 0;

            const nextHorizontal =
                parseFloat($carousel.attr('data-next-horizontal')) || 0;

            const nextVertical =
                parseFloat($carousel.attr('data-next-vertical')) || 0;

            $prev.css({
                left: prevHorizontal + 'px',
                top: prevVertical + 'px'
            });

            $next.css({
                left: nextHorizontal + 'px',
                top: nextVertical + 'px'
            });
        }


        /*
         * Pause autoplay on hover.
         */
        if (autoplayEnabled && pauseOnHover) {

            $carousel.on('mouseenter', function () {
                stopAutoplay();
            });

            $carousel.on('mouseleave', function () {
                startAutoplay();
            });
        }


        /*
         * Initialise carousel.
         */
        buildPagination();
        updateArrowPositions();


        /*
         * Recalculate on responsive changes.
         */
        let resizeTimer;

        $(window).on('resize', function () {

            clearTimeout(resizeTimer);

            resizeTimer = setTimeout(function () {
                buildPagination();
            }, 150);

        });

    });

});