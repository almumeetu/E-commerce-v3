/***************************************************
==================== JS INDEX ======================
****************************************************
****************************************************/

document.addEventListener("DOMContentLoaded", function () {
    const preloader = document.getElementById('preloader');

    // Add delay after the page has fully loaded
    window.addEventListener('load', function () {
        setTimeout(function () {
            preloader.style.display = 'none';
        }, 1000); // Delay in milliseconds (e.g., 2000 = 2 seconds)
    });
});

//Header Top bar notification animation
document.addEventListener("DOMContentLoaded", function () {
  const notifications = document.querySelectorAll(".notification_header");
  let currentIndex = 0;

  function showNextNotification() {
    // Hide the current notification
    notifications[currentIndex].style.opacity = 0;
    notifications[currentIndex].style.transform = "translateY(100%)";

    // Update index to the next notification
    currentIndex = (currentIndex + 1) % notifications.length;

    // Show the next notification
    notifications[currentIndex].style.opacity = 1;
    notifications[currentIndex].style.transform = "translateY(0)";

    // Schedule the next notification change
    setTimeout(showNextNotification, 5000); // Change notification every 3 seconds
  }

  // Start the notification cycle
  showNextNotification();
});
    
//Testimonial Widgets Carousel initialize
function testimonialSlider() {
    var carousel = jQuery(".testimonial__content");
    var slidesss = jQuery(".testimonial__icon");
    var sliderr = jQuery(".testimonial-swiper");

    // Get the settings values from data attributes
    var slidesPerView = parseInt(carousel.data('slideperview'), 10); 
    var slideCount = parseInt(slidesss.data('slides'), 10);
    var autoplayEnabled = sliderr.data('autoplay'); 
    var autoplayDelay = sliderr.data('autoplay-delay') || 3000;
    var showNavigation = sliderr.data('show-navigation');

    // Initialize the Swiper
    var swiper = new Swiper(".testimonial-swiper", {
        slidesPerView: slidesPerView,
        slidesPerGroup: slideCount,
        spaceBetween: 30,
        loop: true,
        speed: 800,  
        autoplay: autoplayEnabled ? {
            delay: parseInt(autoplayDelay, 10),
            disableOnInteraction: false,
        } : false,
        navigation: showNavigation ? {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        } : false,
        breakpoints: {
            350: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 2,
            },
            1024: {
                slidesPerView: slidesPerView,
            }
        }
    });
}
function heroSliderJewelry($) {
    var slideAttribute = $(".jewelry__image-wrapper");
    
    var autoPlay = slideAttribute.data("auto_play");
    var loop = slideAttribute.data("loop");
    enableAutoPlay = (autoPlay == "yes") ? true : false;
    enableLoop = (loop == "yes") ? true : false;

    const swiperJewelryImage = new Swiper(".jewelry__image-slider", {
        effect: 'fade', 
        slidesPerView: 1,
        slidesPerGroup: 1,
        loop: enableLoop,
        autoplay: (enableAutoPlay) ? {
            delay: 3000,
            disableOnInteraction: false,
        } : 0,
        speed: 100,
        centeredSlides: true,
        keyboard: {
            enabled: true,
            onlyInViewport: false
        },
        runCallbacksOnInit: true
    });

    const swiperJewelry = new Swiper(".hero__left", {
        effect: "fade",
        loop: enableLoop,
        autoplay: (enableAutoPlay) ? {
            delay: 3200,
            disableOnInteraction: false,
        } : 0,
        speed: 1000,
        centeredSlides: true,
        keyboard: {
            enabled: true,
            onlyInViewport: false
        },
        runCallbacksOnInit: true
    });
}

function heroSliderMedicalEquipment($) {
    var slideAttribute = $(".equipment__image-wrapper");
    
    var autoPlay = slideAttribute.data("auto_play");
    var loop = slideAttribute.data("loop");
    enableAutoPlay = (autoPlay == "yes") ? true : false;
    enableLoop = (loop == "yes") ? true : false;

    const swiperEquipment = new Swiper(".hero__left-text", {
        effect: "fade",
        loop: enableLoop,
        autoplay: (enableAutoPlay) ? {
            delay: 3200,
            disableOnInteraction: false,
        } : 0,
        speed: 1000,
        centeredSlides: true,
        keyboard: {
            enabled: true,
            onlyInViewport: false
        },
        runCallbacksOnInit: true
    });

    const swiperEquipmentImage = new Swiper(".equipment__image-slider", {
        effect: 'slide', 
        slidesPerView: 1,
        slidesPerGroup: 1,
        loop: enableLoop,
        autoplay: (enableAutoPlay) ? {
            delay: 3200,
            disableOnInteraction: false,
        } : 0,
        speed: 1000,
        centeredSlides: true,
        keyboard: {
            enabled: true,
            onlyInViewport: false
        },
        runCallbacksOnInit: true
    });
}

/////////////////////////////////////
function bestDealCounter($) {
    const $countdownWrapper = $('.best-deal-counters');
    const endDate = $countdownWrapper.data('countdown_end_date');

    if (!endDate) return; // Exit if no end date provided

    // Ensure correct date parsing
    const countdownDate = new Date(endDate.replace(" ", "T")).getTime();

    if (isNaN(countdownDate)) {
        return;
    }

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = countdownDate - now;

        if (distance <= 0) {
            $('#countdown-days, #countdown-hours, #countdown-minutes, #countdown-seconds').text('00');
            clearInterval(countdownInterval);
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        $('#countdown-days').text(String(days).padStart(2, '0'));
        $('#countdown-hours').text(String(hours).padStart(2, '0'));
        $('#countdown-minutes').text(String(minutes).padStart(2, '0'));
        $('#countdown-seconds').text(String(seconds).padStart(2, '0'));
    }

    const countdownInterval = setInterval(updateCountdown, 1000);
    updateCountdown();
}

function heroSliderVersionThree($) {
    // Title Slider
    var titleSwiper = new Swiper('.slider-v3-title', {
        slidesPerView: 1,
        loop: true,
        speed: 500,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false
        },
        effect: 'slide',
    });

    // Banner Image Slider
    var bannerImageSwiper = new Swiper('.banner__slider-wrapper', {
        slidesPerView: 1,
        loop: true,
        speed: 500,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false
        },
        effect: 'cube',
        cubeEffect: {
            slideShadows: false,
            shadow: false,
        },
    });

    // Product Image Slider
    var productImageSwiper = new Swiper('.product__slider-wrapper', {
        slidesPerView: 1,
        loop: true,
        speed: 500,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false
        },
        effect: 'slide',
        breakpoints: {
            1850: {
                slidesPerView: 1.5,
                gap: 90,
            },
        },
        on: {
            slideChange: function () {
                updatePagination(this);
                updateProgressBar(this);
            },
        },
    });

    // Synchronize Pagination
    function updatePagination(swiper) {
        var currentSlide = swiper.realIndex + 1; // realIndex for looped sliders
        var totalSlides = swiper.slides.length - swiper.loopedSlides * 2;
        $('.active__pagination').text(currentSlide.toString().padStart(2, '0'));
        $('.upcomming__pagination').text('/' + totalSlides.toString().padStart(2, '0'));
    }

    // Synchronize Progress Bar
    function updateProgressBar(swiper) {
        var progress = ((swiper.realIndex + 1) / (swiper.slides.length - swiper.loopedSlides * 2)) * 100;
        $('.progress-bar').css('width', progress + '%');
    }

    // Initial Load
    updatePagination(productImageSwiper);
    updateProgressBar(productImageSwiper);
}

// Home v3 slider end here

/////////////////////////////////////////
// Search responsive overlay on click
function initializeSearchOverlay() {
    const searchIcon = document.querySelector(".search-icon");
    const searchOverlay = document.querySelector(".search-overlay");
    const closeSearch = document.querySelector(".close-search");

    // Show the search overlay when the search icon is clicked
    searchIcon.addEventListener("click", function (e) {
        e.preventDefault();
        searchOverlay.style.display = "flex";
    });

    // Hide the search overlay when the close button is clicked
    closeSearch.addEventListener("click", function (e) {
        e.preventDefault();
        searchOverlay.style.display = "none";
    });

    // Close overlay when clicking outside the form (optional)
    window.addEventListener("click", function (event) {
        if (event.target === searchOverlay) {
            searchOverlay.style.display = "none";
        }
    });
}

// Function initialize responsive menu  toggle
function initializeMenuToggle() {
    const menuToggle = document.querySelector(".menu-toggle");
    const menuContent = document.querySelector(".menu-content");
    const menu = document.querySelector(".main-menu");
    const backButton = document.querySelector(".back-btn");
    const closeMenu = document.querySelector(".close-menu");
    const overlay = document.createElement("div");
    overlay.classList.add("menu-overlay");

    document.body.appendChild(overlay);

    // Toggle Menu Visibility
    menuToggle.addEventListener("click", function () {
        menu.classList.toggle("active");
        menuContent.classList.toggle("active");
        overlay.classList.toggle("active");

        backButton.style.display = menuContent.classList.contains("active")
            ? "block"
            : "none";
    });
    backButton.addEventListener('click', function() {
        // Check if the menu has the 'active' class, and remove it
        if (menu.classList.contains('active')) {
            menu.classList.remove('active');
            menuContent.classList.remove("active");
        }
        overlay.classList.remove("active");
    });
    // Optional: Uncomment if you want to add back button functionality
    backButton.addEventListener("click", function() {
        menuContent.classList.remove("active");
        backButton.style.display = 'none'; // Hide back button when menu is closed
    });

    // Close Menu if overlay is clicked
    overlay.addEventListener("click", function () {
        menu.classList.remove("active");
        menuContent.classList.remove("active");
        overlay.classList.remove("active");

        backButton.style.display = menuContent.classList.contains("active")
            ? "block"
            : "none";
    });
}
function initializeDropdownMenuToggle( $ ) {
    // Get the elements
    var $menuToggle = $(".dropdown__menu-toggle");
    var $menuContent = $(".dropdown__menu-content");
    var $menu = $(".dropdown__category-menu");
    var $closeMenu = $(".close-menu");
    var $overlay = $("<div>").addClass("menu-overlay");

    // Append overlay to the body
    $("body").append($overlay);

    // Toggle Menu Visibility
    $menuToggle.on("click", function () {
        $menu.toggleClass("active");
        $menuContent.toggleClass("active");
        $overlay.toggleClass("active");
    });

    // Close Menu if overlay is clicked
    $overlay.on("click", function () {
        $menu.removeClass("active");
        $menuContent.removeClass("active");
        $overlay.removeClass("active");
    });
}


//HERO SLIDER
function heroSlider() {
    var swiper = new Swiper(".mySwipers", {
        loop: true, // Enable continuous loop mode
        spaceBetween: 10,
        centeredSlides: true,
        // autoplay: {
        //   delay: 4000,
        //   disableOnInteraction: false,
        // },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + '">' + (index + 1) + "</span>";
            },
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        speed: 1000,
    });
}

// Product carousel
function initProductCarousel() {
    var $carousel = jQuery(".product__carousel");
    var autoPlay = $carousel.data("auto_play");
    var autoPlaySpeed = $carousel.data("autoplay_speed");
    var swiper = new Swiper(".product__carousel", {
        loop: true,
        spaceBetween: 10,
        centeredSlides: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + '">' + (index + 1) + "</span>";
            },
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        speed: 1500,
        autoplay: autoPlay
            ? {
                delay: autoPlaySpeed,
                disableOnInteraction: false,
            }
            : false,
        on: {
            init: function () { },
            slideChangeTransitionEnd: function () {
                jQuery(".product__carousel .f__product-img").each(function () {
                    var defaultImageUrl = jQuery(this).data("default_image_url");
                    jQuery(this).find("img").attr("src", defaultImageUrl);
                    jQuery(this).find("img").attr("srcset", defaultImageUrl);
                });
            },
        },
    });
}

//Product gallery flip/fade
function initProductGalleryFlip() {
    // Loop through each product gallery container
    jQuery(".product-gallery-container").each(function () {
        var galleryContainer = jQuery(this);
        var mainImage = galleryContainer.data("main-image");
        var galleryImages = galleryContainer.data("gallery");
        var variationImages = galleryContainer.data("variation-images");

        if (mainImage || (variationImages && variationImages.length > 0)) {
            // Build the swiper slides dynamically with the main image first, followed by the gallery images
            var swiperWrapper = '<div class="swiper-wrapper">';

            // Add the main product image as the first slide
            if (mainImage) {
                swiperWrapper +=
                    '<div class="swiper-slide"><img src="' +
                    mainImage +
                    '" class="img-fluid main-product-image" /></div>';
            }

            // Add gallery images as the subsequent slides
            if (variationImages && variationImages.length > 0) {
                variationImages.forEach(function (imageUrl) {
                    swiperWrapper +=
                        '<div class="swiper-slide"><img src="' +
                        imageUrl +
                        '" class="img-fluid" /></div>';
                });
            }
            swiperWrapper += "</div>";

            // Append Swiper container and slides to the current product image container
            galleryContainer
                .find(".f__product-img")
                .html(
                    '<div class="swiper-container myFlipSwiper">' +
                    swiperWrapper +
                    "</div>"
                );

            // Initialize Swiper for the current product gallery with a delayed start
            setTimeout(function () {
                new Swiper(galleryContainer.find(".myFlipSwiper")[0], {
                    effect: "fade",
                    grabCursor: true,
                    speed: 2000, // Slow down the fade effect
                    fadeEffect: {
                        crossFade: true, // Smooth fade effect
                    },
                    autoplay: {
                        delay: 3000, // Time between transitions (in milliseconds)
                        disableOnInteraction: false, // Autoplay won't stop after user interactions
                    },
                });
            }, 1000); // Delay the gallery fade start by 5 seconds
        }
    });
}

// Single product related product
function initRelatedProductCarousel() {
    var swiper = new Swiper(".mySwiperrr", {
        spaceBetween: 10,
        loop: true, // Enable continuous loop mode
        centeredSlides: false,
        slidesPerView: 4,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        speed: 1000,
        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 10,
            },
            612: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
    
            1024: {
                slidesPerView: 4,
                spaceBetween: 40,
            },
        },
    });
}

//Product details page product quabtity increament and decreament
function increaseValue() {

    var quantityInput = document.querySelector('.qty');
    var currentValue = parseInt(quantityInput.value);
    var maxValue = parseInt(quantityInput.max);

    quantityInput.value = currentValue + 1;

}

function decreaseValue() {

    var quantityInput = document.querySelector('.qty');
    var currentValue = parseInt(quantityInput.value);
    var minValue = parseInt(quantityInput.min);

    if (currentValue > minValue) {
        quantityInput.value = currentValue - 1;
    }
}
// for group product quantity increament
function increaseValueGroup(productId) {

    var quantityInput = document.querySelector('input[name="quantity[' + productId + ']"]');
    var currentValue = parseInt(quantityInput.value) || 0;
    var maxValue = parseInt(quantityInput.max);

    quantityInput.value = currentValue + 1;

}

function decreaseValueGroup(productId) {


    var quantityInput = document.querySelector('input[name="quantity[' + productId + ']"]');
    var currentValue = parseInt(quantityInput.value) || 0;

    if (currentValue > 0) {
        quantityInput.value = currentValue - 1;
    }
}

//for cart item quantity increament in cart page
function increaseValueCart(element) {
    const input = element.parentNode.querySelector('.qty');
    let value = parseInt(input.value, 10);
    const max = parseInt(input.max, 10);

    if (value < max) {
        input.value = value + 1;
        input.dispatchEvent(new Event('change'));
    }
}

function decreaseValueCart(element) {
    const input = element.parentNode.querySelector('.qty');
    console.group("Cart Page");
    console.log("Input", input);
    let value = parseInt(input.value, 10);
    const min = parseInt(input.min, 10);

    console.log("value", value);

    if (value > min) {
        input.value = value - 1;
        input.dispatchEvent(new Event('change'));
    }
}

//preview review form image in product details page
function previewImages(event) {

    const previewContainer = document.getElementById('image-preview');
    const files = Array.from(event.target.files);
    previewContainer.innerHTML = '';

    files.forEach((file) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('image-preview');
                img.style.maxWidth = '100px';
                img.style.margin = '5px';

                previewContainer.appendChild(img);
            };

            reader.readAsDataURL(file);
        }
    });
}

// Single Product page image horizontal carousel
class ProductTab {
    constructor(tabElement) {
        this.tabElement = tabElement;
        this.imgs = this.tabElement.querySelectorAll(".img-select a");
        this.imgBtns = [...this.imgs];
        this.imgId = 1;
        this.init();
    }

    init() {
        this.imgBtns.forEach((imgItem) => {
            imgItem.addEventListener("click", (event) => {
                event.preventDefault();
                this.imgId = imgItem.dataset.id;
                this.slideImage();
            });
        });

        window.addEventListener("resize", () => this.slideImage());
        this.slideImage(); // Initial call to set the correct image on load
    }

    slideImage() {
        const displayWidth = this.tabElement.querySelector(
            ".img-showcase img:first-child"
        ).clientWidth;
        this.tabElement.querySelector(
            ".img-showcase"
        ).style.transform = `translateX(${-(this.imgId - 1) * displayWidth}px)`;
    }
}

jQuery(document).ready(function($) {
  
});

//Image Gallery Slider For Comming soon product
function commingSoonSlider( $ ) {
    jQuery(document).ready(function() {
        jQuery(".image-container .gallery-slide").first().addClass("active").fadeIn();

    
        function changeSlide() {
            var currentSlide = jQuery(".image-container .gallery-slide.active");
            var nextSlide = currentSlide.next(".image-container .gallery-slide");

            if (nextSlide.length === 0) {

                nextSlide = jQuery(".image-container .gallery-slide").first();
            }
            currentSlide.fadeOut(700, function() {
                currentSlide.removeClass("active");
                nextSlide.fadeIn(700).addClass("active");
            });
        }
        setInterval(changeSlide, 5000);
    });
    jQuery(document).ready(function() {
        jQuery(".image-container .gallery-slide-phone").first().addClass("active").fadeIn();


        function changeSlidePhone() {
            var currentSlide = jQuery(".image-container .gallery-slide-phone.active");
            var nextSlide = currentSlide.next(".image-container .gallery-slide-phone");

            if (nextSlide.length === 0) {

                nextSlide = jQuery(".image-container .gallery-slide-phone").first();
            }

            currentSlide.fadeOut(700, function() {
                currentSlide.removeClass("active");
                nextSlide.fadeIn(700).addClass("active");
            });
        }
        setInterval(changeSlidePhone, 5000);
    });
}

// Initizlize carosuel/slider function here
jQuery(document).ready(function ($) {

    "use strict";
      ////////////////////////////////////////////////////
    // 14. Wow Js
    new WOW().init();

    // Gallery widget lightbox
    $('.gallery .gallery-item a').simpleLightbox({
   
    });
    $('.popup-gallery .popup-item a').simpleLightbox({
    
    });


    //////////////////////////////////////////////////////
    // Sanitary Slider Js


    // var swiper = new Swiper(".mySwiper", {
    //     spaceBetween: 10,
    //     slidesPerView: 3,
    //     slidesPerGroup: 1,
    //     loop: true,
    //     watchSlidesVisibility: true, 
    //     watchSlidesProgress: true, 
    //     centeredSlides: true, 
    //     autoplay: {  
    //         delay: 5000,
    //         disableOnInteraction: false,
    //     }
    // });
    
    // var swiper2 = new Swiper(".mySwiper2", {
    //     spaceBetween: 10,
    //     // effect: "fade",  
    //     // fadeEffect: {
    //     //     crossFade: true 
    //     // },
    //     loop: true,
    //     navigation: {
    //         nextEl: ".swiper-button-next",
    //         prevEl: ".swiper-button-prev",
    //     },
    //     thumbs: {
    //         swiper: swiper, 
    //     },
    //     autoplay: {  
    //         delay: 5000,  
    //         disableOnInteraction: false,  
    //     }
    // });
    

    ////////////////////////////////////////////////////
    // Mobile Menu Drop Down Functionality
    var mobileMenuList = $('.main-menu .menu-item-has-children');
    mobileMenuList.each(function() {
        var iconButton = $('<button class="menu-close"><i class="ri-arrow-down-s-line"></i></button>'); 
        $(this).append(iconButton);
    });

    var sideMenuList = $('.main-menu .menu-close');
    $(sideMenuList).on('click', function (e) {
		e.preventDefault();
		if (!($(this).parent().hasClass('active'))) {
			$(this).parent().addClass('active');
			$(this).siblings('.sub-menu').slideDown();
		} else {
			$(this).siblings('.sub-menu').slideUp();
			$(this).parent().removeClass('active');
		}
	});

    // responsive search
    initializeSearchOverlay();

    // responsive menu toggle
    initializeMenuToggle();

    initializeDropdownMenuToggle( $ );

    //Comming Soon Product Slider Home 2
    commingSoonSlider( );

    // Cart page quantity increase dreasce
    $(document).on('click', '.quantity .plus', function () {
        var $input = $(this).prev('input.qty');
        var currentVal = parseInt($input.val());
        if (!isNaN(currentVal)) {
            $input.val(currentVal + 1).change();
        }
    });

    ///////////////////////////////////////////
    $(document).on('click', '.quantity .minus', function () {
        var $input = $(this).next('input.qty');
        var currentVal = parseInt($input.val());
        if (!isNaN(currentVal) && currentVal > 0) {
            $input.val(currentVal - 1).change();
        }
    });



    $(".custom-select").on("click", function() {
        $(this).toggleClass("open");
    });

    // Close dropdown and reset arrow if clicked outside
    $(document).on("click", function(e) {
        if (!$(e.target).closest(".custom-select").length) {
            $(".custom-select").removeClass("open");
        }
    });


    //When color swatches click
    $("body").on("click", ".color-option", function (e) {
        e.preventDefault();
        var $this = $(this);
        var color = $(this).data("color");
        var productId = $(this).closest(".f__product").data("product_id");
        var $productContainer = $(this).closest(".f__product");
        var defaultImageUrl = $productContainer
            .find(".f__product-img")
            .data("default_image_url");
        var selectedPrice = $(this).data("price");
        $(this).closest(".f__product").find(".current__price").html(selectedPrice);

        $(".color-option").removeClass("selected");
        $this.addClass("selected");

        // Store the selected variation in the Add to Cart button
        $('.sz-add-to-cart-button[data-product-id="' + productId + '"]').data(
            "variation-color",
            color
        );

        // AJAX request to get the variation image based on color
        $.ajax({
            url: customSwiperData.ajax_url,
            type: "POST",
            data: {
                action: "load_color_image",
                color: color,
                product_id: productId,
            },
            success: function (response) {
                if (response.success && response.data.image_url) {
                    // Update the image for the specific product container
                    $productContainer
                        .find(".f__product-img img")
                        .attr("src", response.data.image_url);
                    $productContainer
                        .find(".f__product-img img")
                        .attr("srcset", response.data.image_url);

                    $productContainer
                        .find(".f__product-img")
                        .data("variation_image_url", response.data.image_url);
                }
                // Reinitialize styles after AJAX
                $('.list__color.product__variation-color').each(function() {
                    let borderColor = $(this).data('border-color');
                    let bgColor = $(this).find('.color-option').data('bg-color');
                    
                    $(this).css('border-color', borderColor);
                    $(this).find('.color-option').css('background-color', bgColor);
                });
            },
        });
          // Color option click event
        $(document).on('click', '.color-option', function(e) {
            e.preventDefault();
            var $this = $(this);

            // Remove the active class from all color options
            $this.closest('.color-options').find('.active__border').removeClass('active__border');
            
            // Add the active class to the clicked color option
            $this.closest('li').addClass('active__border');
        });
        
        // Track current image to restore it when the carousel changes
        //	$productContainer.find('.f__product-img').data('current_image', defaultImageUrl);
    });

    //Hero Slider
    heroSlider();

    //Product Carousel
    initProductCarousel();

    //Product Gallery Flip/Fade JS
    initProductGalleryFlip();

    //Testimonial Widget Slider
    testimonialSlider();

    // related product carousel
    initRelatedProductCarousel();

    //Home Version 3 hero slider
    heroSliderVersionThree($);
    heroSliderJewelry($);
    heroSliderMedicalEquipment($);
    bestDealCounter($);

    //Product type; Top rated, best selling, on sale
    function productTypeSwiper() {
        const swiperConfigs = [
            { container: ".mySwiperr-best_selling", next: ".swiper-button-next-best_selling", prev: ".swiper-button-prev-best_selling" },
            { container: ".mySwiperr-top_rated", next: ".swiper-button-next-top_rated", prev: ".swiper-button-prev-top_rated" },
            { container: ".mySwiperr-new_arrivals", next: ".swiper-button-next-new_arrivals", prev: ".swiper-button-prev-new_arrivals" },
            { container: ".mySwiperr-featured", next: ".swiper-button-next-featured", prev: ".swiper-button-prev-featured" },
            { container: ".mySwiperr-on_sale", next: ".swiper-button-next-on_sale", prev: ".swiper-button-prev-on_sale" },
            { container: ".mySwiperr-recent_viewed", next: ".swiper-button-next-recent_viewed", prev: ".swiper-button-prev-recent_viewed" },
            { container: ".mySwiperr-recommended", next: ".swiper-button-next-recommended", prev: ".swiper-button-prev-recommended" }
        ];
    
        swiperConfigs.forEach(({ container, next, prev }) => {
            $(container).each(function (index, element) {
                new Swiper(element, {
                    loop: true, // Enable continuous loop mode
                    spaceBetween: 10,
                    slidesPerView: 1,
                    centeredSlides: true,
                    navigation: {
                        nextEl: next,
                        prevEl: prev,
                    },
                    speed: 1000,
                });
            });
        });
    }
    productTypeSwiper();

    jQuery(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/sz-custom-product-type.default",
            function ($scope, $) {
                productTypeSwiper();
            }
        );
    });

    // Single Product page image horizontal carousel
    $(".product-imgs").each(function() {
        new ProductTab(this);
    });

    // Progress Dynamic functionality in cart page, checkout page, thank you page
    // Get the progress bar fill element
    const $fillBar = $('.progress-bar .fill');
    let step = 0;

    if ($('body').hasClass('woocommerce-checkout')) {
        if (!$('body').hasClass('woocommerce-order-received')) {
            step = 1;
        } else {
            step = 2;
        }
    } else if ($('body').hasClass('woocommerce-cart')) {
        step = 0;
    }

    let progress = 0;
    if (step === 0) {
        progress = 25;
    } else if (step === 1) {
        progress = 50;
    } else if (step === 2) {
        progress = 100;
    }

    if ($fillBar.length) {
        $fillBar.css('width', progress + '%');
    }

    // Single product review image lightbox
    if (!$._fancyboxBound) {
        Fancybox.bind('[data-fancybox^="gallery-"]', {
            Hash: false,
            Thumbs: false,
            compact: false,
            contentClick: "toggleCover",
            wheel: "slide",
            Toolbar: {
                display: {
                    left: [],
                    middle: [],
                    right: ["close"],
                },
            },
            Images: {
                Panzoom: {
                    panMode: "mousemove",
                    mouseMoveFactor: 1.1,
                    mouseMoveFriction: 0.12
                },
            },
        });

        // Set a flag to indicate Fancybox is bound
        $._fancyboxBound = true;
    }

    // Gallery popup widget
    const $galleryPopup = $('#galleryPopup');

    // Open gallery popup
    $('#openGalleryBtn').on('click', function() {
        $galleryPopup.show();
    });

    // Close gallery popup
    $('#closeGalleryBtn').on('click', function() {
        $galleryPopup.hide();
    });

    // Close gallery if clicked outside content
    $(window).on('click', function(event) {
        if ($(event.target).is($galleryPopup)) {
            $galleryPopup.hide();
        }
    });
    
});


// Initialize Slider or Carousel Here
jQuery(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
        "frontend/element_ready/widget",
        function () {
            initProductCarousel();
            heroSlider();
            initProductGalleryFlip();
            testimonialSlider();
            //Comming Soon Product Slider Home 2
            commingSoonSlider( );
            //productTypeSwiper(); // Not working, don't know; need to find reason
            heroSliderVersionThree(jQuery);
            heroSliderJewelry(jQuery);
            heroSliderMedicalEquipment(jQuery);
            bestDealCounter(jQuery);
        }
    );
});







