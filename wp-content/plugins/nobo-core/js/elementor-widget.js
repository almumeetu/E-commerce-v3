// SZ countdown Timer Widget JS 
(function($) {
    function initializeCountdownWidget($scope) {
        const countdownElement = $scope.find('.countdown__counters');
        const countdownEndDate = countdownElement.data('countdown-date');

        if (countdownEndDate) {
            const endTime = new Date(countdownEndDate).getTime();

            function updateCountdown() {
                const now = new Date().getTime();
                const timeRemaining = endTime - now;

                if (timeRemaining <= 0) {
                    countdownElement.find('#days').text('00');
                    countdownElement.find('#hours').text('00');
                    countdownElement.find('#minutes').text('00');
                    countdownElement.find('#seconds').text('00');
                    return; 
                }

                const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                countdownElement.find('#days').text(String(days).padStart(2, '0'));
                countdownElement.find('#hours').text(String(hours).padStart(2, '0'));
                countdownElement.find('#minutes').text(String(minutes).padStart(2, '0'));
                countdownElement.find('#seconds').text(String(seconds).padStart(2, '0'));
            }

            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
    }

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-countdown.default', initializeCountdownWidget);
    });
})(jQuery);


// SZ Marquee Widget JS
document.addEventListener('DOMContentLoaded', function () {
    const marqueeContent = document.querySelector('.marquee__content');
    if (marqueeContent) {
        marqueeContent.setAttribute('data-text', marqueeContent.innerHTML);
    }
});





// Video PopUp JQuery
document.addEventListener('DOMContentLoaded', function () {
    Fancybox.bind('[data-fancybox="video-gallery"]', {
        loop: true,            
        infobar: true,         
        toolbar: false,        
        buttons: ['close', 'play', 'fullscreen', 'slideshow'],
        iframe: {
            css: {
                width: '80%',
                height: '80%'
            }
        }
    });
});

// Video PopUp for Hero Banner
document.addEventListener('DOMContentLoaded', function () {
    Fancybox.bind('[data-fancybox="video-hero-banner"]', {
        loop: false,            
        infobar: true,         
        toolbar: false,        
        buttons: ['close', 'play', 'fullscreen'],
        iframe: {
            css: {
                width: '80%',
                height: '80%'
            }
        }
    });
});

jQuery(document).ready(function ($) {
  $("#faqAccordion").on("hide.bs.collapse", function (e) {
    $(e.target)
      .prev(".accordion-header")
      .find(".icon__toggle")
      .removeClass("fa-minus")
      .addClass("fa-plus");
  });
  $("#faqAccordion").on("show.bs.collapse", function (e) {
    $(e.target)
      .prev(".accordion-header")
      .find(".icon__toggle")
      .removeClass("fa-plus")
      .addClass("fa-minus");
  });
});

jQuery(function ($) {
  "use strict";
  $(".nt-product-row").each(function () {
    var $this = $(this);
    var settings = $this.closest(".ts-slider").data("settings");
    if (!settings) {
      console.error("Settings not found for slider:", $this);
      return;
    }
    const dataNav = settings.data_nav === "1";

    var columns = settings.data_columns || 4; // Default to 4 columns if not set

    $this.slick({
      dots: settings.data_dots === "1",
      infinite: settings.loop === "1",
      speed: 300,
      slidesToShow: columns,
      slidesToScroll: 1,
      arrows: dataNav,
      autoplay: settings.data_autoplay === "1",
      autoplaySpeed: 2000,
      responsive: [
        {
          breakpoint: 1024,
          settings: {
            slidesToShow: Math.min(columns, 3),
            slidesToScroll: 1,
            infinite: true,
            dots: true,
          },
        },
        {
          breakpoint: 600,
          settings: {
            slidesToShow: Math.min(columns, 2),
            slidesToScroll: 1,
          },
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
          },
        },
      ],
    });
  });
  $(".nt-items-row").each(function () {
    var $this = $(this);
    var settings = $this.closest(".ts-slider").data("settings");
    if (!settings) {
      console.error("Settings not found for slider:", $this);
      return;
    }

    var columns = settings.columns || 4; // Default to 4 columns if not set

    $this.slick({
      dots: false,
      infinite: settings.loop === "1",
      speed: 300,
      slidesToShow: columns,
      slidesToScroll: 1,
      arrows: settings.show_nav === "1",
      autoplay: settings.auto_play === "1",
      autoplaySpeed: 2000,
      responsive: [
        {
          breakpoint: 1024,
          settings: {
            slidesToShow: Math.min(columns, 3),
            slidesToScroll: 1,
            infinite: true,
            dots: true,
          },
        },
        {
          breakpoint: 600,
          settings: {
            slidesToShow: Math.min(columns, 2),
            slidesToScroll: 1,
          },
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
          },
        },
      ],
    });
  });

  $(".products").each(function () {
    var $this = $(this);
    var settings = $this.closest(".ts-slider").data("settings");
    if (!settings) {
      console.error("Settings not found for slider:", $this);
      return;
    }

    var columns = settings.data_columns || 4; // Default to 4 columns if not set

    $this.slick({
      dots: false,
      infinite: settings.loop === "1",
      speed: 300,
      slidesToShow: columns,
      slidesToScroll: 1,
      arrows: settings.data_nav === "1",
      autoplay: settings.data_autoplay === "1",
      autoplaySpeed: 2000,
      responsive: [
        {
          breakpoint: 1024,
          settings: {
            slidesToShow: Math.min(columns, 3),
            slidesToScroll: 1,
            infinite: true,
            dots: true,
          },
        },
        {
          breakpoint: 600,
          settings: {
            slidesToShow: Math.min(columns, 2),
            slidesToScroll: 1,
          },
        },
        {
          breakpoint: 480,
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1,
          },
        },
      ],
    });
  });
});



// Product Counter
(function ($) {
  function initializeCountdownWidget($scope) {
    const countdownElement = $scope.find(".counters");
    const countdownEndDate = countdownElement.data("countdown_end_date");

    if (countdownEndDate) {
      const endTime = new Date(countdownEndDate).getTime();

      function updateCountdown() {
        const now = new Date().getTime();
        const timeRemaining = endTime - now;

        if (timeRemaining <= 0) {
          countdownElement.find("#countdown-days").text("00");
          countdownElement.find("#countdown-hours").text("00");
          countdownElement.find("#countdown-minutes").text("00");
          countdownElement.find("#countdown-seconds").text("00");
          return;
        }

        const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
        const hours = Math.floor(
          (timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
        );
        const minutes = Math.floor(
          (timeRemaining % (1000 * 60 * 60)) / (1000 * 60)
        );
        const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

        countdownElement
          .find("#countdown-days")
          .text(String(days).padStart(2, "0"));
        countdownElement
          .find("#countdown-hours")
          .text(String(hours).padStart(2, "0"));
        countdownElement
          .find("#countdown-minutes")
          .text(String(minutes).padStart(2, "0"));
        countdownElement
          .find("#countdown-seconds")
          .text(String(seconds).padStart(2, "0"));
      }

      updateCountdown();
      setInterval(updateCountdown, 1000);
    }
  }

  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/single_product_widget.default",
      initializeCountdownWidget
    );
  });
})(jQuery);

jQuery(document).ready(function ($) {

  function upcomingCountdownUpdate() {
    $(".upcoming-counters").each(function () {
        let counter = $(this);
        let publishTime = parseInt(counter.data("time")) * 1000; // Convert to milliseconds
        let now = new Date().getTime();
        let timeLeft = publishTime - now;

        if (timeLeft > 0) {
            let days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
            let hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

            counter.find(".count-days").text(days);
            counter.find(".count-hours").text(hours);
            counter.find(".count-minutes").text(minutes);
            counter.find(".count-seconds").text(seconds);
        } else {
            counter.html("<p>Now Available!</p>");
        }
    });
  }

  upcomingCountdownUpdate(); 
  setInterval(upcomingCountdownUpdate, 1000);

  // Upcoming Widget JS
  function initProductSlider() {
    let sliderElement = document.querySelector('.content__slider1');

    if (!sliderElement) return;

    let autoplayEnabled = sliderElement.getAttribute('data-autoplay') === 'true';
    let autoplayDelay = parseInt(sliderElement.getAttribute('data-delay'), 10) || 2000;

    let swiper = new Swiper(sliderElement, {
        loop: true,
        speed: 600,
        autoplay: autoplayEnabled ? {
          delay: autoplayDelay,
          disableOnInteraction: false
      } : false,
        centeredSlides: true,
        pagination: {
            el: '.content__slider .swiper-pagination',
            clickable: true,
        },
        watchOverflow: true,
        breakpoints: {
            1050: {
                slidesPerView: 3,
            },
            500: {
                slidesPerView: 2,
            },
            0: {
                slidesPerView: 1,
            }
        },
        on: {
          slideChangeTransitionEnd: function () {
              let slides = document.querySelectorAll('.content__slider1 .swiper-slide');
              slides.forEach(slide => {
                  slide.style.transform = "scale(0.8)"; // Shrink all slides
                  slide.style.opacity = ".5"; 
              });
              let activeSlide = document.querySelector('.content__slider1 .swiper-slide-active');
              if (activeSlide) {
                  activeSlide.style.transform = "scale(1)"; 
                  activeSlide.style.opacity = "1";
              }
          }
        }
    });
  }
  // Call the function to initialize the slider
  initProductSlider();



    // Brand Carousel widget JS
    function initBrandCarousel() {
      var brand_carousel = $(".benariz__brand-carousel");
  
      // Check if the carousel is enabled
      if (brand_carousel.length) {
          var autoPlay = brand_carousel.data("auto_play");
          var slides_per_view = brand_carousel.data("slides_per_view");
  
          let swiper = new Swiper('.benariz__brand-carousel .swiper-container', {
              slidesPerView: slides_per_view,
              loop: true,
              autoplay: {
                  delay: autoPlay,
              },
              navigation: {
                  nextEl: '.swiper-button-next',
                  prevEl: '.swiper-button-prev',
              },
              breakpoints: {
                  1200: { slidesPerView: slides_per_view },
                  1024: { slidesPerView: 4 },
                  768: { slidesPerView: 3 },
                  576: { slidesPerView: 3 },
                  320: { slidesPerView: 2 },
              },
          });
  
          // Pause autoplay on hover
          $('.benariz__brand-carousel .swiper-slide').hover(function () {
              swiper.autoplay.stop();
          }, function () {
              swiper.autoplay.start();
          });
      }
  
      // If the slider is disabled, the grid system is applied.
      var grid = $(".benariz__brand-grid");
      if (grid.length) {
          var grid_columns = grid.data("grid_columns");
          grid.css({
            'grid-template-columns': 'repeat(' + grid_columns + ', 1fr)',
            'justify-items': 'center', 
            'align-items': 'center'    
          });
      }
    }
  
    initBrandCarousel();

    // SZ Image carousel Widget JS 
   
    function initImageCarousel() {
        var image_carousel = $(".benariz__image-carousel");
        var autoPlay = image_carousel.data("auto_play");
        var slides_per_view = image_carousel.data("slides_per_view");
        var space_between = image_carousel.data("space_between"); 

        let swiper = new Swiper('.benariz__image-carousel .swiper-container', {
            slidesPerView: slides_per_view, 
            spaceBetween: space_between,
            loop: true,
            centeredSlides: true,
            autoplay: {
                delay: autoPlay,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                1200: { slidesPerView: slides_per_view },
                1024: { slidesPerView: 3 },
                768: { slidesPerView: 2 },
                576: { slidesPerView: 1 },
            },
        });
    }
    
    initImageCarousel();

    // Product Category Widget JS 
    
    function initCategorySwiper() {
      var swiperContainer = document.querySelector('.category-v4');

      if (!swiperContainer) return;

      var slidesPerView = parseInt(swiperContainer.getAttribute('data-slides_per_view')) || 3;
      var autoplayDelay = parseInt(swiperContainer.getAttribute('data-auto_play')) || 3000;
      var enableAutoplay = swiperContainer.getAttribute('data-enable_autoplay') === 'yes';

      // Destroy existing Swiper instance if it already exists
      if (swiperContainer.swiper) {
          swiperContainer.swiper.destroy(true, true);
      }

      // Initialize Swiper
      new Swiper(".category-v4", {
          slidesPerView: slidesPerView,
          spaceBetween: 40,
          loop: true,
          navigation: {
              nextEl: ".swiper-button-next",
              prevEl: ".swiper-button-prev",
          },
          pagination: {
              el: ".swiper-pagination",
              clickable: true,
          },
          autoplay: enableAutoplay ? {
              delay: autoplayDelay,
          } : false,
          breakpoints: {
              320: { slidesPerView: 1 },
              520: { slidesPerView: 2 },
              768: { slidesPerView: 3 },
              1200: { slidesPerView: 4 },
              1500: { slidesPerView: slidesPerView }
          }
      });
    }

    // Initialize Swiper on page load
    initCategorySwiper();

    // Elementor frontend initialization
    if (window.elementorFrontend && elementorFrontend.hooks) {
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-custom-product-category.default', function () {
            initCategorySwiper();
        });
    }

    // Elementor editor panel initialization with delay
    $(window).on('elementor/frontend/init', function () {
        setTimeout(function () {
            elementorFrontend.hooks.addAction('frontend/element_ready/global', function () {
                initCategorySwiper();
            });
        }, 500); 
    });


    if (window.elementorFrontend && elementorFrontend.hooks) {
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-brand-carousel.default', function () {
            initBrandCarousel();
        });
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-image-carousel.default', function () {
            initImageCarousel();
        });
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-upcoming-product.default', function () {
            initProductSlider();
        });
    }

    // TODO: comment this since video popup working without this
    // $(".gallery a").jqueryVideoLightning({
    //     autoplay: 1,
    //     backdrop_color:"#ddd",
    //     backdrop_opacity: 0.6,
    //     glow: 20,
    //     glow_color:"#000"
    // });

    // Hotspot Widget JS

    function updateHotspotFunctionality() {
      $(".hotspot__dot").off("click").on("click", function () {

        // Remove the active class from all dots
        $(".hotspot__dot").removeClass("active__hotspot");

        // Add the active class to the clicked dot
        $(this).addClass("active__hotspot");

          let $hotspot = $(this).closest(".hotspot");
          let productId = $hotspot.data("product-id");
          let productTitle = $hotspot.data("product-title");
          let productImage = $hotspot.data("product-image");
          let productPrice = $hotspot.data("product-price");
          let averageRating = $hotspot.data("product-rating");

          // Convert average rating to number of full stars, half stars, and empty stars
          let fullStars = Math.floor(averageRating);
          let halfStar = (averageRating - fullStars) >= 0.5 ? 1 : 0;
          let emptyStars = 5 - fullStars - halfStar;

          // Build the stars HTML
          let starsHtml = '';
          for (let i = 0; i < fullStars; i++) {
              starsHtml += '<i class="ri-star-fill"></i>';
          }
          if (halfStar) {
              starsHtml += '<i class="ri-star-half-line"></i>';
          }
          for (let i = 0; i < emptyStars; i++) {
              starsHtml += '<i class="ri-star-line"></i>';
          }
  
          // Fetch color variations dynamically
          $.ajax({
              url: ajax_object.ajax_url, // Make sure `ajaxurl` is defined in WordPress
              type: "POST",
              data: {
                  action: "get_product_colors",
                  product_id: productId,
              },
              success: function (response) {
                let colorOptions = '';

                if (response.success) {
                    colorOptions = response.data || '';
                } else {
                    colorOptions = '';
                }
  
                  // Update the product wrapper with new structure
                  $(".single__product-wrapper").html(`
                      <div class="tab__area">
                          <div class="f__product tab__product" data-product_id="${productId}" data-is-variable="false">
                              <div class="f__product-img text-center" data-default_image_url="${productImage}">
                                  <a href="#">
                                      <img src="${productImage}" alt="${productTitle}">
                                  </a>
                              </div>
                              <div class="featured__author">
                                  <div class="f__p-content">
                                      <div class="product__review d-flex">
                                          ${starsHtml}
                                      </div>
                                      <h6><a href="#">${productTitle}</a></h6>
                                      <div class="f__p-price">
                                          <p class="current__price">${productPrice}</p>
                                      </div>
                                      <!-- Color variation section -->
                                      <ul class="d-flex color-options">
                                          ${colorOptions}
                                      </ul>
                                  </div>
                              </div>
                          </div>
                      </div>
                  `);
                  // Reinitialize styles after AJAX
                  $('.list__color.product__variation-color').each(function() {
                    let borderColor = $(this).data('border-color');
                    let bgColor = $(this).find('.color-option').data('bg-color');
                    
                    $(this).css('border-color', borderColor);
                    $(this).find('.color-option').css('background-color', bgColor);
                  }); 
              },
          });
      });
    }
  
   
  
    // Ensure it works in both the frontend and Elementor editor
    $(document).ready(function () {
    
      updateHotspotFunctionality();
    });

    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction("frontend/element_ready/global", function () {
            updateHotspotFunctionality();
        });
    });
});


