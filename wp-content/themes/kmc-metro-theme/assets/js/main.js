/**
 * KMC Metro Theme - Main JavaScript
 *
 * @package KMC_Metro_Theme
 */

(function ($) {
  "use strict";

  // DOM Ready
  $(document).ready(function () {
    KMC.init();
  });

  // Global KMC Object
  var KMC = {
    init: function () {
      this.mobileMenu();
      this.stickyHeader();
      this.smoothScroll();
      this.noticeTabs();
      this.dropdownMenu();
      this.backToTop();
      this.lazyLoadImages();
    },

    /**
     * Mobile Menu Toggle
     */
    mobileMenu: function () {
      var $toggle = $(".menu-toggle");
      var $nav = $(".primary-navigation");

      $toggle.on("click", function (e) {
        e.preventDefault();
        var $this = $(this);
        var expanded = $this.attr("aria-expanded") === "true";

        $this.attr("aria-expanded", !expanded);
        $nav.toggleClass("is-open");
        $("body").toggleClass("menu-open");
      });

      // Close menu on escape key
      $(document).on("keydown", function (e) {
        if (e.key === "Escape" && $nav.hasClass("is-open")) {
          $toggle.attr("aria-expanded", "false");
          $nav.removeClass("is-open");
          $("body").removeClass("menu-open");
        }
      });

      // Mobile submenu toggle
      $(".nav-menu .menu-item-has-children > a").on("click", function (e) {
        if (window.innerWidth < 1024) {
          e.preventDefault();
          $(this).siblings(".sub-menu").toggleClass("is-open");
        }
      });
    },

    /**
     * Sticky Header
     */
    stickyHeader: function () {
      var $header = $(".site-header");
      var $mainHeader = $(".main-header");
      var headerTop = $mainHeader.offset() ? $mainHeader.offset().top : 0;
      var lastScroll = 0;

      if (!$("body").hasClass("has-sticky-header")) {
        return;
      }

      $(window).on("scroll", function () {
        var currentScroll = $(this).scrollTop();

        if (currentScroll > headerTop + 100) {
          $header.addClass("is-sticky");
        } else {
          $header.removeClass("is-sticky");
        }

        lastScroll = currentScroll;
      });
    },

    /**
     * Smooth Scroll for Anchor Links
     */
    smoothScroll: function () {
      $('a[href*="#"]:not([href="#"])').on("click", function (e) {
        if (
          location.pathname.replace(/^\//, "") ===
            this.pathname.replace(/^\//, "") &&
          location.hostname === this.hostname
        ) {
          var $target = $(this.hash);
          $target = $target.length
            ? $target
            : $("[name=" + this.hash.slice(1) + "]");

          if ($target.length) {
            e.preventDefault();
            $("html, body").animate(
              {
                scrollTop: $target.offset().top - 100,
              },
              500
            );
          }
        }
      });
    },

    /**
     * Notice Tabs
     */
    noticeTabs: function () {
      var $tabs = $(".notice-tabs");
      var $tabButtons = $tabs.find(".notice-tab");
      var $tabContents = $(".notice-tab-content");

      $tabButtons.on("click", function (e) {
        e.preventDefault();
        var $this = $(this);
        var target = $this.data("tab");

        // Update active states
        $tabButtons.removeClass("active").attr("aria-selected", "false");
        $this.addClass("active").attr("aria-selected", "true");

        // Show corresponding content
        $tabContents.removeClass("active").attr("hidden", true);
        $("#" + target)
          .addClass("active")
          .removeAttr("hidden");
      });

      // Keyboard navigation
      $tabButtons.on("keydown", function (e) {
        var $this = $(this);
        var $allTabs = $tabButtons;
        var index = $allTabs.index($this);

        if (e.key === "ArrowRight") {
          e.preventDefault();
          var nextIndex = (index + 1) % $allTabs.length;
          $allTabs.eq(nextIndex).focus().click();
        } else if (e.key === "ArrowLeft") {
          e.preventDefault();
          var prevIndex = (index - 1 + $allTabs.length) % $allTabs.length;
          $allTabs.eq(prevIndex).focus().click();
        }
      });
    },

    /**
     * Dropdown Menu Accessibility
     */
    dropdownMenu: function () {
      var $menuItems = $(".nav-menu .menu-item-has-children");

      $menuItems.each(function () {
        var $item = $(this);
        var $link = $item.children("a");
        var $submenu = $item.children(".sub-menu");

        // Add aria attributes
        $link.attr("aria-haspopup", "true");
        $link.attr("aria-expanded", "false");

        // Toggle on hover for desktop
        $item.on("mouseenter", function () {
          if (window.innerWidth >= 1024) {
            $link.attr("aria-expanded", "true");
          }
        });

        $item.on("mouseleave", function () {
          if (window.innerWidth >= 1024) {
            $link.attr("aria-expanded", "false");
          }
        });

        // Keyboard navigation
        $link.on("keydown", function (e) {
          if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            var expanded = $(this).attr("aria-expanded") === "true";
            $(this).attr("aria-expanded", !expanded);
            $submenu.toggleClass("is-open");
          }
        });
      });
    },

    /**
     * Back to Top Button
     */
    backToTop: function () {
      var $btn = $("<button>", {
        class: "back-to-top",
        "aria-label": "Back to top",
        html: '<i class="fas fa-arrow-up"></i>',
      });

      $("body").append($btn);

      $(window).on("scroll", function () {
        if ($(this).scrollTop() > 300) {
          $btn.addClass("visible");
        } else {
          $btn.removeClass("visible");
        }
      });

      $btn.on("click", function () {
        $("html, body").animate({ scrollTop: 0 }, 500);
      });
    },

    /**
     * Lazy Load Images
     */
    lazyLoadImages: function () {
      if ("IntersectionObserver" in window) {
        var lazyImages = document.querySelectorAll("img[data-src]");

        var imageObserver = new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              var img = entry.target;
              img.src = img.dataset.src;
              img.removeAttribute("data-src");
              imageObserver.unobserve(img);
            }
          });
        });

        lazyImages.forEach(function (img) {
          imageObserver.observe(img);
        });
      }
    },
  };

  // Make KMC available globally
  window.KMC = KMC;
})(jQuery);

// Add CSS for back-to-top button
(function () {
  var style = document.createElement("style");
  style.textContent = `
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-medium-blue);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        .back-to-top:hover {
            background: var(--primary-dark-blue);
            transform: translateY(-3px);
        }
    `;
  document.head.appendChild(style);
})();
