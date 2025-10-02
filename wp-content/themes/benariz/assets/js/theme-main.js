jQuery(function($){
    "use strict";

    function initializeProductGridSwiper() {
        if (typeof Swiper !== 'undefined') {
            $('.product-grid-swiper').each(function() {
                let swiperContainer = $(this);
                let columns = swiperContainer.data('columns') || 4; // Default to 4 if not set
                let enableSlider = swiperContainer.data('enable-slider') == 'yes';
                let autoplayEnabled = swiperContainer.data('autoplay') == 'yes'; 
                let autoplaySpeed = swiperContainer.data('autoplay-speed') || 3000;
                
                if (enableSlider) {
                    new Swiper(this, {
                        slidesPerView: columns,
                        spaceBetween: 10,
                        autoplay: autoplayEnabled ? {
                            delay: autoplaySpeed,
                            disableOnInteraction: false,
                        } : false,
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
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
                            1200: {
                                slidesPerView: columns,
                                spaceBetween: 40,
                            },
                        }
                    });
                }
                
            });
        }
    }
    $(document).ready(function() {
        initializeProductGridSwiper();
    });
   
    if (window.elementorFrontend && elementorFrontend.hooks) {
        elementorFrontend.hooks.addAction('frontend/element_ready/nt-product-grid.default', function () {
            setTimeout(function() { 
                initializeProductGridSwiper(); 
            }, 500); // Delay execution to ensure elements are fully loaded
        });
    }

    // Product views counter ajax for single product page
    let productId = $('#product-view-count').data('product-id');

    if (productId) {
        function updateViewCount() {
            $.ajax({
                type: 'POST',
                url: ajaxurl.ajaxurl, // Use wp_localize_script to define this in your functions.php
                data: {
                    action: 'get_product_views',
                    product_id: productId,
                },
                success: function (response) {
                    if (response.success) {
                        $('#view-count').text(response.data.views);
                    }
                }
            });
        }

        updateViewCount();
        setInterval(updateViewCount, 5000); // Update every 5 seconds
    }

    // Category dropdown icon on click responsive
    $(document).on('click', '.sub-menu li a i', function(e) {
        e.preventDefault();
        // Find the related .submenu__inner-menu div
        const $innerMenu = $(this).closest('li').find('.submenu__inner-menu');

        // Toggle classes based on current state
        if ($innerMenu.hasClass('inner__menu-open')) {
            $innerMenu.removeClass('inner__menu-open').addClass('inner__menu-close');
        } else {
            $innerMenu.removeClass('inner__menu-close').addClass('inner__menu-open');
        }
    });

    // Main menu dropdown icon on click responsive
    $(document).on('click', '.menu-items li a i', function(e) {
        e.preventDefault();
        // Find the related .submenu__inner-menu div
        const $innerMenu = $(this).closest('li').find('.menu__items-inner-menu');
        // Toggle classes based on current state
        if ($innerMenu.hasClass('inner__menu-open')) {
            $innerMenu.removeClass('inner__menu-open').addClass('inner__menu-close');
        } else {
            $innerMenu.removeClass('inner__menu-close').addClass('inner__menu-open');
        }
    });

    // Product variation color
    $('.color-options .product__variation-color.active__border').css('border-color', function() {
        return $(this).data('border-color');
    });
    $('.product__variation-color').each(function() {
        var $listItem = $(this);
        var $colorOption = $listItem.find('.color-option');

        if ($colorOption.length) {
            var bgColor = $colorOption.data('bg-color');
            $colorOption.css('background-color', bgColor);
        }
    });

    // Handle click event on color options; shop page
    $('.color-options .product__variation-color').on('click', function(e) {
        e.preventDefault();

        var $productGrid = $(this).closest('.f__product');
        $productGrid.find('.color-options .product__variation-color').removeClass('active__border').css('border-color', '');
        $(this).addClass('active__border').css('border-color', $(this).data('border-color'));

   });

    // Single product image zoom effect
    $('#single__product-zoom').elevateZoom({
        zoomType: "lens", 
        lensShape: "round",
        lensSize: 200,
        scrollZoom: true,
        zoomWindowOffetx: 10,
        zoomWindowOffety: 10,
    });

    // Click event for thumbnail images
    $('.img-item a').on('click', function(e) {
        e.preventDefault();
        var newImageSrc = $(this).data('large');
        $('#single__product-zoom').removeAttr('id');

        // Find and set the new main image in .img-showcase with the data-large URL
        $('.img-showcase img').each(function() {
            if ($(this).attr('src') === newImageSrc) {
                $(this).attr('id', 'single__product-zoom').attr('data-zoom-image', newImageSrc);
            }
        });

        // Remove any existing zoom instance
        $('.zoomContainer').remove(); 
        $('#single__product-zoom').removeData('elevateZoom'); 

        // Reinitialize zoom on the new main image
        $('#single__product-zoom').elevateZoom({
            zoomType: "lens", 
            lensShape: "round",
            lensSize: 200,
            scrollZoom: true,
            zoomWindowOffetx: 10,
            zoomWindowOffety: 10,
        });
    });


    // Convert UL list items into checkboxes and see more functionality
    function convertListToCheckboxes(ulSelector, checkboxContainerClass, maxVisible = 5, increment = 3) {
        $(ulSelector).each(function() {
            var $ul = $(this);
            var $checkboxContainer = $('<div class="' + checkboxContainerClass + '"></div>');
            var $listItems = $ul.find('li');

            // Create checkboxes for each list item
            $listItems.each(function(index) {
                var $li = $(this);
                var $link = $li.find('a');  
                var liText = $li.text().trim();   
                var countMatch = liText.match(/\((\d+)\)/);  
                if ($link.length) {
                    var value = $link.attr('href'); 
                    var text = $link.text(); 
                    var count = countMatch ? countMatch[1] : ''; 

                    // Construct the checkbox HTML
                    var checkboxHtml = '<label><input type="checkbox" name="filters[]" value="' + value + '">' + text + ' <span class="product__count">(' + count + ')</span></label><br>';

                    // Append to the checkbox container
                    if (index < maxVisible) {
                        $checkboxContainer.append(checkboxHtml);
                    } else {
                        var $extraCheckbox = $(checkboxHtml).hide();
                        $checkboxContainer.append($extraCheckbox);
                    }
                }
            });

            // If there are more items than maxVisible, add the "See More" text dynamically
            var totalItems = $listItems.length;
            if (totalItems > maxVisible) {
                var hiddenItemsCount = totalItems - maxVisible;
                var $seeMoreButton = $('<button class="see-more-btn">+' + hiddenItemsCount + ' More</button>');
                $checkboxContainer.append($seeMoreButton);

                // Handle see more/see less functionality
                $seeMoreButton.on('click', function(e) {
                    e.preventDefault();
                    var $hiddenLabels = $checkboxContainer.find('label:hidden, br:hidden');
                    if ($hiddenLabels.length > 0) {
                        $hiddenLabels.slice(0, increment * 2).show(); 
                        hiddenItemsCount = $checkboxContainer.find('label:hidden').length;

                        if (hiddenItemsCount === 0) {
                            $seeMoreButton.text('See Less'); 
                        } else {
                            $seeMoreButton.text('+' + hiddenItemsCount + ' More'); 
                        }
                    } else {
                        $checkboxContainer.find('label').slice(maxVisible).hide();
                        $checkboxContainer.find('br').slice(maxVisible).hide();
                        $seeMoreButton.text('+' + (totalItems - maxVisible) + ' More'); 
                    }
                });
            }

            // Replace the UL with the checkboxes
            $ul.replaceWith($checkboxContainer);
        });

        // Redirect to category page when a checkbox is clicked
        $(document).on('change', '.' + checkboxContainerClass + ' input[type="checkbox"]', function() {
            var categoryUrl = $(this).val(); // Get the URL from the value attribute of the checkbox
            if (categoryUrl) {
                window.location.href = categoryUrl; // Redirect to the category page
            }
        });
    }

    // Blog
    // convertListToCheckboxes('.widget_categories ul', 'benariz__blog-category');

    // convertListToCheckboxes('.widget_archive ul', 'benariz__blog-category');


    // Toast message 
    function showToastMessage(message, type = 'success') {
        var notificationClass = type === 'success' ? 'notification-success' : 'notification-error';
        
        // Create the notification element
        var notification = $('<div class="notification ' + notificationClass + '">' + message + '</div>');

        $('#toast__message-area').empty();
        
        // Append the notification to the notification area
        $('#toast__message-area').append(notification).fadeIn();
    
        // Automatically hide the notification after 5 seconds
        setTimeout(function() {
            notification.fadeOut(function() {
                notification.remove();
            });
        }, 8000); 
    }

    // Function to update cart details
    function updateCartDetails() {
        $.ajax({
            url: wishlist_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'get_cart_details'
            },
            success: function(response) {
                if (response.success) {
                    $('.cart-count').text(response.data.count);
                    $('.sz-cart-total').text('$' + response.data.total); // Format as needed
                }
            }
        });
    }

    // header search
    $( "#product-category-dropdown" ).change(function () {
        var selectedCategory = $(this).val();
        // If a category is selected (not "All Categories")
        if (selectedCategory) {
            // Redirect to the category archive page
            window.location.href = '/product-category/' + selectedCategory;
        }
    });
    $(document).ready(function() {
        const voiceSearchBtn = document.getElementById('voice-search-btn');
        const searchInput = document.querySelector('.search-field');
        
        if (window.SpeechRecognition || window.webkitSpeechRecognition) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();
            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                searchInput.value = transcript;
                document.querySelector('.search-form').submit();
            };
    
            if(voiceSearchBtn){
                voiceSearchBtn.addEventListener('click', function() {
                    recognition.start();
                });
            }
        } else {
            voiceSearchBtn.style.display = 'none'; // Hide button if speech recognition is not supported
        }
        
    });

    $('.search-field').on('input', function() {
        var query = $(this).val(); // Get the input value
        var category = $('.category-filter').val(); // Get the selected category

        if (query.length >= 3) { // Only trigger search if query length is 3 or more
            $.ajax({
                url: ajaxurl.ajaxurl,
                type: 'GET',
                data: {
                    action: 'ajax_search',
                    query: query,
                    //category: category
                },
                success: function(response) {
                    $('.search-suggestions').html(response).show();
                },
                error: function() {
                    $('.search-suggestions').html('<div>Error loading results.</div>').show();
                }
            });
        } else {
            $('.search-suggestions').hide();
        }
    });

    $(document).on('click', '.search-suggestion-item', function() {
        $('.search-field').val($(this).text());
        $('.search-suggestions').hide();
        $('.search-form').submit(); 
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest('.search-form').length) {
            $('.search-suggestions').hide();
        }
    });

    // Single product page buy now
    $(document).on('click', '#buy-now-button', function(e) {
        e.preventDefault();
        var $form = $(this).closest('form.cart'); 
        var button = $(this);
        var product_id = $(this).val();
        var quantity = button.closest('.cart').find('.qty').val() || 1;
        var quantities = {}; // To store child product quantities for group product

        var isVariable = $form.find('input[name="is_variable"]').val(); 
        var isGrouped = $form.find('input[name="is_grouped"]').val();
        var allSelected = true;
        var variation_id = '';
        var variation = {};
          // Check if it's a variable product
          if (isVariable == '1') {
            // For variable products, check if all variation attributes are selected
            $form.find('select[data-attribute_name]').each(function() {
                var attribute_name = $(this).data('attribute_name');
                var attribute_value = $(this).val();
    
                if (!attribute_value) {
                    allSelected = false;
                    $(this).addClass('error');
                } else {
                    $(this).removeClass('error');
                    variation[attribute_name] = attribute_value; 
                }
            });
    
            if (!allSelected) {
                alert('Please select all variation options.');
                return;
            }

            $form.wc_variation_form();
            var variations_data = $form.data('product_variations');

              // Loop through the variations data to find the matching variation
              for (var i = 0; i < variations_data.length; i++) {
                var isMatch = true;

                // Check if the selected variation matches
                for (var attribute in variation) {
                    if (variation.hasOwnProperty(attribute)) {
                        var selected_value = variation[attribute];
                        var variation_value = variations_data[i].attributes[attribute];

                        // Allow for "Any Size" by checking if the variation value is empty or matches the selected value
                        if (variation_value && variation_value !== "" && variation_value !== selected_value) {
                            isMatch = false;
                            break;
                        }
                    }
                }

                // If a matching variation is found
                if (isMatch) {
                    variation_id = variations_data[i].variation_id;
                    break;
                }
            }
            // Ensure a matching variation is found
            if (!variation_id) {
                $('#modal__message').html('This variation is not available.').fadeIn();
                return;
            }

        }

        if (isGrouped) {
            // For grouped products, get each child product and its quantity
            $form.find('input[name^="quantity["]').each(function() {
                var childProductId = $(this).attr('name').match(/\d+/)[0]; // Extract child product ID
                var childQuantity = parseInt($(this).val(), 10);
                
                if (childQuantity > 0) {
                    quantities[childProductId] = childQuantity; // Only add if quantity > 0
                }
            });
    
            if ($.isEmptyObject(quantities)) {
                $('#modal__message').html('Please select quantities for the products.').fadeIn();
                return;
            }
        }
    
        // AJAX call to add product to cart
        $.ajax({
            type: 'POST',
            url: ajaxurl.ajaxurl,
            data: {
                action: 'add_to_cart_and_redirect',
                product_id: product_id,
                variation_id: variation_id, 
                variation: variation,
                quantity: quantity,
                quantities: quantities,
            },
            success: function(response) {
                if (response.success) {
                    updateCartDetails();
                    window.location.href = ajaxurl.checkout_url;
                } else {
                    alert('Failed to add product to cart.');
                }
            }
        });
    });

    /** My Account Notification  */
    // Handle tab switching
    $('#all_tab').on('click', function(e) {
        e.preventDefault();
        $('.single__notifications').show();
        $('#all_tab').addClass('active'); 
        $('#unread_tab').removeClass('active'); 
    });

    $('#unread_tab').on('click', function(e) {
        e.preventDefault();
        $('.single__notifications').hide(); 
        $('.single__notifications[data-is-read="0"]').show(); 
        $('#unread_tab').addClass('active'); 
        $('#all_tab').removeClass('active'); 
    });
    // My account notification read unread status
    $('#notifications_wrapper').on('click', '.single__notifications', function(e) {
        e.preventDefault();

         // Check if the click was on the delete button, if so, exit
         if ($(e.target).closest('.notification__delete').length) {
            return; 
        }

        var $notification = $(this).closest('.single__notifications');
        var orderId = $(this).data('order-id'); // Get the order ID from the data attribute
        // Send an AJAX request to mark the notification as read
        $.ajax({
            url: ajaxurl.ajaxurl,
            type: 'POST',
            data: {
                action: 'mark_notification_read',
                order_id: orderId
            },
            success: function(response) {
                if (response.success) {
                    // Remove the grey background for read notifications
                    $notification.removeClass('graay_bg');
                    $('.unread_count').html('Unread (' + response.data.unread_count + ')');
                }
            }
        });
    });

    // When the "Mark All As Read" link is clicked
    $('.read__mark a').on('click', function(e) {
        e.preventDefault();

        // Send an AJAX request to mark all notifications as read
        $.ajax({
            url: ajaxurl.ajaxurl, 
            type: 'POST',
            data: {
                action: 'mark_all_notifications_read'
            },
            success: function(response) {
                if (response.success) {
                    // Remove the grey background from all unread notifications
                    $('.single__notifications.graay_bg').removeClass('graay_bg');

                    // Update the unread count to zero
                    $('.notification__label .unread_count').text('Unread(0)');
                } else {
                    console.log('Error: ' + response.data);
                }
            }
        });
    });

    // Delete account notification when trash icon is clicked
    $('#notifications_wrapper').on('click', '.notification__delete', function(e) {
        e.preventDefault();

        // Get the order ID from the data attribute
        var orderId = $(this).data('order-id');
        var $notification = $(this).closest('.single__notifications'); 
        var isUnread = $notification.data('is-read') == 0;

        // Confirm deletion
        if (confirm('Are you sure you want to delete this notification?')) {
            // Send AJAX request to delete the notification
            $.ajax({
                url: ajaxurl.ajaxurl, 
                type: 'POST',
                data: {
                    action: 'delete_notification',
                    order_id: orderId
                },
                success: function(response) {
                    if (response.success) {
                        // Remove the notification from the UI
                        $notification.remove();
                        if (isUnread) {
                            var $unreadTab = $('#unread_tab'); 
                            var unreadText = $unreadTab.text(); 
                            var currentCount = parseInt(unreadText.match(/\d+/), 10);
                            // Decrement the unread count if it's greater than 0
                            if (currentCount > 0) {
                                var newCount = currentCount - 1;
                                $unreadTab.text('Unread (' + newCount + ')'); 
                            }
                        }

                    } else {
                        alert('Failed to delete the notification.');
                    }
                }
            });
        }
        // Prevent the event from propagating to the parent .single__notifications div
        e.stopPropagation();
    });

    // Handle dropdown filter selection for notification filter in my account
    $('#notification-filter').on('change', function() {
        var filterValue = $(this).val(); 

        // Send an AJAX request to fetch filtered notifications
        $.ajax({
            url: ajaxurl.ajaxurl, 
            type: 'POST',
            data: {
                action: 'filter_notifications', 
                filter: filterValue
            },
            success: function(response) {
                if (response.success) {
                    // Replace the notification area with filtered notifications
                    $('#notifications_wrapper').html(response.data.notifications_html);
                    $('.unread_count').html('Unread (' + response.data.unread_count + ')');
                } else {
                    $('#notifications_wrapper').html('<div class="notification__not-found"><p>No notifications found for the selected filter.</p></div>');
                    $('.unread_count').html('Unread (0)');
                }
            },
            error: function() {
                alert('An error occurred while filtering notifications.');
            }
        });
    });

     // Handle dropdown filter selection for orders filter in my account
     $('#orders-filter').on('change', function() {
        var filterValue = $(this).val(); 
        let page_number = 1;

        // Send an AJAX request to fetch filtered notifications
        $.ajax({
            url: ajaxurl.ajaxurl, 
            type: 'POST',
            data: {
                action: 'filter_orders', 
                filter: filterValue,
                paged: page_number
            },
            success: function(response) {
                if (response.success) {
                    // Replace the notification area with filtered notifications
                    $('#orders__container').html(response.data.orders_html);
                    if (response.data.totalPages > 1) {
                        $('.orders__pagination').show();
                    } else {
                        $('.orders__pagination').hide();
                    }
                } else {
                    $('#orders__container').html('<div class="notification__not-found"><p>No orders found for the selected filter.</p></div>');
                    $('.orders__pagination').hide();
                }
            },
            error: function() {
                alert('An error occurred while filtering orders.');
            }
        });
     });
     
    //  $(document).on('click', '.woocommerce-pagination .page-numbers', function(e) {

    //     var $this = $(this);
    //     if ($this.hasClass('current')) {
    //         e.preventDefault(); 
    //         return;
    //     }
    //     e.preventDefault();
    //     var pageUrl = $this.attr('href');
    //     var pageNumber = $this.text().trim();
        
    //     // Ignore non-numeric pagination items
    //     if (isNaN(pageNumber)) {
    //         return;
    //     }

    //     let filter_value = $('#orders-filter').val();
    //     console.group("Pagination Click");
    //     console.log("pageUrl", pageUrl);
    //     console.log('filter_value', filter_value);
    //     console.log('page_number', pageNumber);
    //     // Send an AJAX request to fetch filtered notifications
    //     $.ajax({
    //         url: ajaxurl.ajaxurl, // WordPress AJAX URL
    //         type: 'POST',
    //         data: {
    //             action: 'filter_orders', // AJAX action hook
    //             filter: filter_value,
    //             paged: pageNumber
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 // Replace the notification area with filtered orders
    //                 $('#orders__container').html(response.data.orders_html);
    //                  // Remove 'current' class from previous current page
    //                 $('.woocommerce-pagination .page-numbers.current')
    //                 .removeClass('current')
    //                 .attr('href', pageUrl); 
                
    //                 // Add 'current' class to the newly clicked page number
    //                 $this.addClass('current').removeAttr('href');
    //             } else {
    //                 $('#orders__container').html('<div class="notification__not-found"><p>No orders found for the selected filter.</p></div>');
    //             }
    //         },
    //         error: function() {
    //             alert('An error occurred while filtering orders.');
    //         }
    //     });
    //  });

    // Coupon code or promo code copy functionality in user account area
    $('.copy-icon').on('click', function() {
        // Get the coupon code text
        var couponCode = $('#coupon-code').text();

        // Copy the coupon code to clipboard
        navigator.clipboard.writeText(couponCode).then(function() {
            showToastMessage('Promo Code ' + couponCode + ' has been copied into your clipboard.', 'success');
        }).catch(function(error) {
            // Handle any errors
            alert('Failed to copy promo code.');
            console.error('Error copying promo code:', error);
        });
    });

    // Sidecart or mini cart js logic start here

    // Function to show the cart sidebar
    function showCartSidebar() {
        $.ajax({
            url: wpc_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'wpc_get_cart_contents',
            },
            success: function(response) {
                if (response.success) {
                    $('#wpc-cart-items').html(response.data);
                    $('#wpc-cart-sidebar').addClass('open');
                } else {
                    alert(response.data);
                }
            }
        });
    }

    // Handle closing the cart sidebar
    $('#wpc-close-sidebar').on('click', function() {
        $('#wpc-cart-sidebar').removeClass('open');
    });

      // Handle removing item from cart in sidebar/mini-cart
      $(document).on('click', '.remove__side-cart', function(e) {
        e.preventDefault();
        var product_key = $(this).data('product-key');
        $.ajax({
            url: wpc_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'wpc_remove_from_cart',
                product_key: product_key,
            },
            success: function(response) {
                if (response.success) {
                    showCartSidebar();
                } else {
                    alert(response.data);
                }
            }
        });
    });

    // buy again on my acount-> orders page
    $(document).on('click', '.orders__buy-again', function(e) {
        e.preventDefault();
        var product_id = $(this).data('product-id');
        var quantity = $(this).data('quantity');
        $.ajax({
            url: ajaxurl.ajaxurl,
            type: 'POST',
            data: {
                action: 'orders_buy_again',
                product_id: product_id,
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    showCartSidebar();
                } else {
                    alert(response.data);
                }
            }
        });
    });

    // Buy all on my account -> orders page
    $(document).on('click', '.order__buy-all', function(e) {
        e.preventDefault();
        var order_id = $(this).data('order-id'); // Get the order ID

        // AJAX request to get the order items and quantities
        $.ajax({
            url: ajaxurl.ajaxurl,
            type: 'POST',
            data: {
                action: 'get_buy_all_order_items',
                order_id: order_id
            },
            success: function(response) {
                if (response.success) {
                    // Loop through all the products in the order and add them to the cart
                    var products = response.data.products;
                    products.forEach(function(product) {
                        var product_id = product.product_id;
                        var quantity = product.quantity;

                        // AJAX to add each product to the cart
                        $.ajax({
                            url: ajaxurl.ajaxurl,
                            type: 'POST',
                            data: {
                                action: 'orders_buy_again',
                                product_id: product_id,
                                quantity: quantity
                            },
                            success: function(cartResponse) {
                                if (cartResponse.success) {
                                    showCartSidebar(); 
                                } else {
                                    alert(cartResponse.data);
                                }
                            }
                        });
                    });
                } else {
                    alert(response.data);
                }
            }
        });
    });
    

       
    // Show the popup when the cancel button is clicked
    $('.cancell__order-button').on('click', function(e) {
        e.preventDefault();
        $('.cancell__order-popup').css('display', 'block');
    });

    // Handle the cancell order form submission via AJAX
    $(document).on('submit', '#cancelOrderForm', function(e) {
        e.preventDefault();

        var formData = $(this).serialize(); 


        $.ajax({
            type: 'POST',
            url: ajaxurl.ajaxurl,
            data: {
                action: 'cancel_order',
                form_data: formData,
            },
            success: function(response) {
                alert('Order has been cancelled.');
                $('#cancelOrderPopup').hide(); 
                location.reload(); 
            },
            error: function() {
                alert('There was an error processing your request.');
            }
        });
    });

    // Close the cancell popup when the close button is clicked
    $('#closePopup').click(function() {
        $('#cancelOrderPopup').hide();
    });

    // Optional: Close the popup when clicking outside of the popup content
    $(window).click(function(event) {
        if ($(event.target).is('#cancelOrderPopup')) {
            $('#cancelOrderPopup').hide();
        }
    });

    // Blog page & single page sidebar ajax filter
   
    // Function to add See More/See Less functionality in blog and single blog
    function addToggleFeature($listContainer, maxVisibleItems) {
        const $listItems = $listContainer.find('li');
        const totalItems = $listItems.length;

        if (totalItems > maxVisibleItems) {
            let hiddenItemsCount = totalItems - maxVisibleItems;

            // Create and append the "See More" button dynamically
            const $seeMoreButton = $('<button class="see-more-btn">+' + hiddenItemsCount + ' More</button>');
            $listContainer.after($seeMoreButton);

            // Hide additional items initially
            $listItems.slice(maxVisibleItems).hide();

            // Toggle visibility on button click
            let isExpanded = false;
            $seeMoreButton.on('click', function (e) {
                e.preventDefault();

                if (!isExpanded) {
                    // Show hidden items and change button text to "See Less"
                    $listItems.slice(maxVisibleItems).slideDown();
                    $seeMoreButton.text('See Less');
                } else {
                    // Hide extra items and change button text back to "+X More"
                    $listItems.slice(maxVisibleItems).slideUp();
                    hiddenItemsCount = totalItems - maxVisibleItems;
                    $seeMoreButton.text('+' + hiddenItemsCount + ' More');
                }
                
                isExpanded = !isExpanded;
            });
        }
    }

    // Apply the toggle feature to both categories and archives
    addToggleFeature($('.widget_categories ul'), 5);    // For the category list
    addToggleFeature($('.widget_archive ul'), 5); 


    // My account - order details print
    $('.print__icon').on('click', function(e) {
        e.preventDefault();

        // Grab the content of the order details
        var orderDetails = $('.print__order-details').html();

        // Open a new window for the print view
        var printWindow = window.open("", "", "height=900,width=800");

        // Write the HTML for the print window with styles
        printWindow.document.write('<html><head><title>Order Details</title>');
        
        // Add custom CSS for print layout
        printWindow.document.write(`
                 <style>
                /* Basic styling */
                body { font-family: Poppins, sans-serif; margin: 0; padding: 20px; color: #333; }
                title { font-size: 30px; font-weight: 600; }
                /* Main container styling */
                .order_det { max-width: 900px; margin: auto; }
                .order_det h3, .order_det h5 { color: #333; }
                .order_det p { margin: 0; }
                
                /* Order and status styling */
                .ord__details-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
                .ord__no h3 { margin: 0; }
                .order__status { color: #fff; padding: 4px 10px; border-radius: 5px; }
                
                /* Items ordered styling */
                .ordered__title, .customer__details, .payment_details { margin-top: 20px; margin-bottom: 10px; }
                .ordered__product { display: flex; margin-bottom: 15px; }
                .ordered__product-img img { width: 80px; height: auto; margin-right: 15px; }

                /* Styling product info in columns */
                .products__des ul { list-style-type: none; padding: 0; }
                .products__des ul li { font-size: 14px; color: #555; }
                .color__dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-left: 5px; }

                /* Layout for Customer and Payment details in the same row */
                .customer-payment-wrapper { display: flex; justify-content: space-between; margin-top: 20px; }
                .customer__details, .payment_details { width: 48%; }
                
                /* Styling for inline labels and values */
                .customer__inffo ul, .payment__inffo ul { list-style: none; padding: 0; }
                .customer__inffo ul li, .payment__inffo ul li { display: flex; justify-content: space-between; margin: 5px 0; }
                .customer__inffo ul li span, .payment__inffo ul li span { flex: 1; }
                .label { font-weight: bold; margin-right: 10px; }
                .value { flex: 2; text-align: left; }

                /* Payment status colors */
                .paid_color { color: green; }
                .pending_color { color: red; }
            </style>
        `);

        // Add the HTML content to the print window
       // printWindow.document.write('</head><body>');
        printWindow.document.write(orderDetails);
       // printWindow.document.write('</body></html>');
        
        // Close the document and initiate printing
        printWindow.document.close();
        printWindow.print();
    });
  
});


 


jQuery(document).ready(function ($) {
    let currentPage = 1; // Track the current page

    function loadOrders(page) {
        $.ajax({
            url: ajaxurl.ajaxurl,
            type: 'POST',
            data: {
                action: 'load_orders_pagination',
                page: page
            },
            beforeSend: function () {
                $('#orders__container').html('<p>Loading...</p>');
            },
            success: function (response) {
                if (response.success) {
                    $('#orders__container').html(response.data.orders_html);
                    currentPage = page; // Update current page
                    updatePagination();

                    // Show/hide pagination
                    if (response.data.has_more_pages) {
                        $('#pagination').show();
                    } else {
                        $('#pagination').hide();
                    }
                } else {
                    $('#orders__container').html('<p>No orders found.</p>');
                }
            },
            error: function () {
                $('#orders__container').html('<p>An error occurred while loading orders.</p>');
            }
        });
    }

    function updatePagination() {
        // Update current page class
        $('.page-numbers').removeClass('current');
        $('.page-numbers[data-page="' + currentPage + '"]').addClass('current');

        // Show/hide previous and next arrows
        if (currentPage > 1) {
            $('.prev-arrow').show();
        } else {
            $('.prev-arrow').hide();
        }

        if (currentPage < totalPages) {
            $('.next-arrow').show();
        } else {
            $('.next-arrow').hide();
        }
    }

    // Bind click event to numbered pagination links
    $(document).on('click', '.orders__pagination .page-numbers', function (e) {
        e.preventDefault();

        const page = $(this).data('page');
        if (page) {
            loadOrders(page);
        }
    });

    // Bind click event to previous and next arrows
    $(document).on('click', '.orders__pagination .pagination-arrow', function (e) {
        e.preventDefault();

        const direction = $(this).hasClass('prev') ? -1 : 1;
        const nextPage = currentPage + direction;

        loadOrders(nextPage);
    });
});

jQuery(document).ready(function ($) {
    $(document).on('click', '.page-numbers-ajax', function (e) {
    //     e.preventDefault();

    //     var page = $(this).data('page');
    //     var status = $(this).data('status'); // Add current filter parameters
    //     console.log("status", status);
    //     var date = $(this).data('date');

    //     $.ajax({
    //         url: ajaxurl.ajaxurl, // or your AJAX endpoint
    //         type: 'POST',
    //         data: {
    //             action: 'filter_orders',
    //             page: page,
    //             status: status,
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 $('#orders__container').html(response.data.orders_html);
    //                 if (response.data.totalPages > 1) {
    //                     $('.orders__pagination').show();
    //                 } else {
    //                     $('.orders__pagination').hide();
    //                 }
    //             }
    //         }
    //     });

    var filterValue = $(this).val(); 
    var status = $(this).data('status');
    const page = $(this).data('page');

    // Send an AJAX request to fetch filtered notifications
    $.ajax({
        url: ajaxurl.ajaxurl, 
        type: 'POST',
        data: {
            action: 'filter_orders2', 
            status: status,
            filter: status,
            paged: 2,
        },
        success: function(response) {
            if (response.success) {
                // Replace the notification area with filtered notifications
                $('#orders__container').html(response.data.orders_html);
                if (response.data.totalPages > 1) {
                    $('.orders__pagination').show();
                } else {
                    $('.orders__pagination').hide();
                }
            } else {
                $('#orders__container').html('<div class="notification__not-found"><p>No orders found for the selected filter.</p></div>');
                $('.orders__pagination').hide();
            }
        },
        error: function() {
            alert('An error occurred while filtering orders.');
        }
    });
    });

});
