/**
 * Image Slider Frontend JavaScript
 * Vanilla JS implementation for the image slider
 */
(function() {
    'use strict';

    var ImageSlider = {
        instances: [],

        init: function() {
            this.instances = document.querySelectorAll('.image-slider-container');
            this.instances.forEach(function(container) {
                this.setupSlider(container);
            }.bind(this));
        },

        setupSlider: function(container) {
            var slides = container.querySelectorAll('.image-slider-slide');
            var indicators = container.querySelectorAll('.image-slider-indicator');

            if (slides.length <= 1) {
                return;
            }

            var timerDuration = parseInt(container.dataset.timer, 10) || 3000;
            var transitionSpeed = parseInt(container.dataset.transition, 10) || 500;
            var currentIndex = 0;
            var timer = null;

            function showSlide(index) {
                if (index < 0) {
                    index = slides.length - 1;
                } else if (index >= slides.length) {
                    index = 0;
                }

                slides.forEach(function(slide, i) {
                    slide.classList.toggle('active', i === index);
                });

                indicators.forEach(function(indicator, i) {
                    indicator.classList.toggle('active', i === index);
                });

                currentIndex = index;
            }

            function nextSlide() {
                showSlide(currentIndex + 1);
            }

            function startTimer() {
                if (timer) {
                    clearInterval(timer);
                }
                timer = setInterval(nextSlide, timerDuration);
            }

            // Indicator click handlers
            indicators.forEach(function(indicator, i) {
                indicator.addEventListener('click', function() {
                    showSlide(i);
                    startTimer();
                });
            });

            // Pause on hover
            container.addEventListener('mouseenter', function() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            });

            container.addEventListener('mouseleave', function() {
                startTimer();
            });

            // Touch support for mobile
            var touchStartX = 0;
            var touchEndX = 0;

            container.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });

            container.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            }, { passive: true });

            function handleSwipe() {
                var diff = touchStartX - touchEndX;
                if (Math.abs(diff) > 50) {
                    if (diff > 0) {
                        // Swipe left - next
                        showSlide(currentIndex + 1);
                    } else {
                        // Swipe right - previous
                        showSlide(currentIndex - 1);
                    }
                    startTimer();
                }
            }

            // Keyboard navigation
            container.setAttribute('tabindex', '0');
            container.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowLeft') {
                    showSlide(currentIndex - 1);
                    startTimer();
                } else if (e.key === 'ArrowRight') {
                    showSlide(currentIndex + 1);
                    startTimer();
                }
            });

            // Initialize
            showSlide(0);
            startTimer();
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            ImageSlider.init();
        });
    } else {
        ImageSlider.init();
    }

})();
