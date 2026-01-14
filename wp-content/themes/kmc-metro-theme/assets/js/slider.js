/**
 * KMC Metro Theme - Hero Slider
 *
 * @package KMC_Metro_Theme
 */

(function ($) {
  "use strict";

  var HeroSlider = {
    $slider: null,
    $slides: null,
    $dots: null,
    $prevBtn: null,
    $nextBtn: null,
    currentSlide: 0,
    totalSlides: 0,
    autoPlayInterval: null,
    autoPlaySpeed: 5000,
    isPlaying: true,

    init: function () {
      this.$slider = $(".hero-slider");

      if (!this.$slider.length) {
        return;
      }

      this.$slides = this.$slider.find(".hero-slide");
      this.$dots = this.$slider.find(".hero-nav-dot");
      this.$prevBtn = this.$slider.find(".hero-arrow-prev");
      this.$nextBtn = this.$slider.find(".hero-arrow-next");
      this.totalSlides = this.$slides.length;

      if (this.totalSlides < 2) {
        this.$slider.find(".hero-nav, .hero-arrow").hide();
        return;
      }

      this.bindEvents();
      this.startAutoPlay();
    },

    bindEvents: function () {
      var self = this;

      // Navigation dots
      this.$dots.on("click", function () {
        var index = $(this).index();
        self.goToSlide(index);
      });

      // Arrow buttons
      this.$prevBtn.on("click", function () {
        self.prevSlide();
      });

      this.$nextBtn.on("click", function () {
        self.nextSlide();
      });

      // Keyboard navigation
      $(document).on("keydown", function (e) {
        if (!self.$slider.is(":visible")) return;

        if (e.key === "ArrowLeft") {
          self.prevSlide();
        } else if (e.key === "ArrowRight") {
          self.nextSlide();
        }
      });

      // Pause on hover
      this.$slider.on("mouseenter", function () {
        self.stopAutoPlay();
      });

      this.$slider.on("mouseleave", function () {
        self.startAutoPlay();
      });

      // Touch support
      var touchStartX = 0;
      var touchEndX = 0;

      this.$slider.on("touchstart", function (e) {
        touchStartX = e.originalEvent.touches[0].clientX;
      });

      this.$slider.on("touchend", function (e) {
        touchEndX = e.originalEvent.changedTouches[0].clientX;
        var diff = touchStartX - touchEndX;

        if (Math.abs(diff) > 50) {
          if (diff > 0) {
            self.nextSlide();
          } else {
            self.prevSlide();
          }
        }
      });

      // Accessibility - reduce motion
      if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        this.stopAutoPlay();
        this.isPlaying = false;
      }
    },

    goToSlide: function (index) {
      if (index < 0) {
        index = this.totalSlides - 1;
      } else if (index >= this.totalSlides) {
        index = 0;
      }

      // Update slides
      this.$slides.removeClass("active").attr("aria-hidden", "true");
      this.$slides.eq(index).addClass("active").attr("aria-hidden", "false");

      // Update dots
      this.$dots.removeClass("active").attr("aria-selected", "false");
      this.$dots.eq(index).addClass("active").attr("aria-selected", "true");

      this.currentSlide = index;
    },

    nextSlide: function () {
      this.goToSlide(this.currentSlide + 1);
    },

    prevSlide: function () {
      this.goToSlide(this.currentSlide - 1);
    },

    startAutoPlay: function () {
      var self = this;

      if (!this.isPlaying) return;

      this.stopAutoPlay();
      this.autoPlayInterval = setInterval(function () {
        self.nextSlide();
      }, this.autoPlaySpeed);
    },

    stopAutoPlay: function () {
      if (this.autoPlayInterval) {
        clearInterval(this.autoPlayInterval);
        this.autoPlayInterval = null;
      }
    },
  };

  // Initialize on DOM Ready
  $(document).ready(function () {
    HeroSlider.init();
  });

  // Make available globally
  window.HeroSlider = HeroSlider;
})(jQuery);
