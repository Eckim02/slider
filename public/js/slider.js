/**
 * Smart Slider Pro — Frontend JS
 */
(function () {
    'use strict';

    function SSPSlider(wrapper) {
        this.wrapper    = wrapper;
        this.slides     = Array.from(wrapper.querySelectorAll('.ssp-slide'));
        this.dots       = Array.from(wrapper.querySelectorAll('.ssp-dot'));
        this.prevBtn    = wrapper.querySelector('.ssp-prev');
        this.nextBtn    = wrapper.querySelector('.ssp-next');
        this.counter    = wrapper.querySelector('.ssp-current');
        this.current    = 0;
        this.total      = this.slides.length;
        this.timer      = null;
        this.isAnimating = false;

        this.autoplay   = wrapper.dataset.autoplay === '1';
        this.speed      = parseInt(wrapper.dataset.speed) || 5000;
        this.transSpeed = parseInt(wrapper.dataset.transitionSpeed) || 600;
        this.transition = wrapper.dataset.transition || 'fade';
        this.pauseHover = wrapper.dataset.pause === '1';

        if (this.total < 2) {
            // Show only one slide statically
            if (this.slides[0]) this.activateSlide(0, false);
            return;
        }

        this.init();
    }

    SSPSlider.prototype.init = function () {
        var self = this;

        // Set transition speed from CSS variable
        this.wrapper.style.setProperty('--ssp-speed', this.transSpeed + 'ms');

        // Initial slide
        this.activateSlide(0, false);

        // Arrow buttons
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', function () { self.prev(); });
        }
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', function () { self.next(); });
        }

        // Dot buttons
        this.dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () { self.goTo(i); });
        });

        // Keyboard navigation
        this.wrapper.setAttribute('tabindex', '0');
        this.wrapper.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft')  self.prev();
            if (e.key === 'ArrowRight') self.next();
        });

        // Touch/swipe support
        this.initTouch();

        // Autoplay
        if (this.autoplay) {
            this.startAutoplay();
        }

        // Pause on hover
        if (this.pauseHover && this.autoplay) {
            this.wrapper.addEventListener('mouseenter', function () { self.stopAutoplay(); });
            this.wrapper.addEventListener('mouseleave', function () { self.startAutoplay(); });
        }
    };

    SSPSlider.prototype.activateSlide = function (index, animate) {
        var self   = this;
        var prev   = this.current;
        this.current = index;

        this.slides.forEach(function (slide, i) {
            slide.classList.remove('active', 'prev');
            if (self.transition === 'slide') {
                slide.style.transform = '';
            }
        });

        if (animate !== false && self.transition === 'slide') {
            this.slides[prev].classList.add('prev');
        }

        var active = this.slides[index];
        active.classList.add('active');

        // Reset animations on active slide
        var animEls = active.querySelectorAll('.ssp-anim');
        animEls.forEach(function (el) {
            el.style.animation = 'none';
            // Force reflow
            void el.offsetWidth;
            el.style.animation = '';
        });

        // Update dots
        this.dots.forEach(function (dot, i) {
            dot.classList.toggle('active', i === index);
        });

        // Update counter
        if (this.counter) {
            this.counter.textContent = index + 1;
        }

        // Allow next transition
        if (animate !== false) {
            this.isAnimating = true;
            setTimeout(function () { self.isAnimating = false; }, this.transSpeed);
        }
    };

    SSPSlider.prototype.goTo = function (index) {
        if (this.isAnimating) return;
        if (index === this.current) return;
        this.activateSlide(index, true);
        if (this.autoplay) {
            this.stopAutoplay();
            this.startAutoplay();
        }
    };

    SSPSlider.prototype.next = function () {
        var next = (this.current + 1) % this.total;
        this.goTo(next);
    };

    SSPSlider.prototype.prev = function () {
        var prev = (this.current - 1 + this.total) % this.total;
        this.goTo(prev);
    };

    SSPSlider.prototype.startAutoplay = function () {
        var self = this;
        this.stopAutoplay();
        this.timer = setInterval(function () { self.next(); }, this.speed);
    };

    SSPSlider.prototype.stopAutoplay = function () {
        if (this.timer) {
            clearInterval(this.timer);
            this.timer = null;
        }
    };

    SSPSlider.prototype.initTouch = function () {
        var self       = this;
        var startX     = 0;
        var startY     = 0;
        var isDragging = false;

        this.wrapper.addEventListener('touchstart', function (e) {
            startX     = e.touches[0].clientX;
            startY     = e.touches[0].clientY;
            isDragging = true;
        }, { passive: true });

        this.wrapper.addEventListener('touchend', function (e) {
            if (!isDragging) return;
            isDragging = false;

            var dx = e.changedTouches[0].clientX - startX;
            var dy = e.changedTouches[0].clientY - startY;

            // Only trigger if horizontal swipe is dominant
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 40) {
                if (dx < 0) self.next();
                else self.prev();
            }
        }, { passive: true });
    };

    // Init all sliders on page
    function initAll() {
        var wrappers = document.querySelectorAll('.ssp-slider-wrapper');
        wrappers.forEach(function (w) {
            if (!w._sspInstance) {
                w._sspInstance = new SSPSlider(w);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    // Support for dynamic content (AJAX page builders)
    window.SSPInit = initAll;

})();
