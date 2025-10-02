/* quick-view.js */
jQuery(document).ready(function($) {
    "use strict";
       // Function to update the cart count and total price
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
      // Quick view, Select options icon click; popup open
    $(document).on('click', '.benariz__quickview-button', function(e) {
    
        e.preventDefault();

        var productId = $(this).data('product-id');

        $.ajax({
            url: wc_quick_view.ajax_url,
            type: 'POST',
            data: {
                action: 'quick_view',
                product_id: productId
            },
            success: function(response) {
                $('#sz-product-modal .modal-body').html(response);
                $('#sz-product-modal').modal('show');

                // var swiper = new Swiper('.swiper__container-quickview', {
                //     slidesPerView: 1,
                //     spaceBetween: 10,
                //     pagination: {
                //         el: '.swiper-pagination',
                //         clickable: true,
                //     },
                //     navigation: {
                //         nextEl: '.swiper-button-next',
                //         prevEl: '.swiper-button-prev',
                //     },
                //     loop: true,
                // });
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    });
    $(document).on('click', '#wc-quick-view-modal', function(e) {
        if ($(e.target).is('#wc-quick-view-modal') || $(e.target).is('.close-quick-view')) {
            $('#wc-quick-view-modal').fadeOut();
        }
    });

    // Add to cart in popup modal
    $(document).on('click', '.modal__ajax-cart', function(e) {
        e.preventDefault();
        
        var $form = $(this).closest('form.cart'); 
        var button = $(this);
        var product_id = button.data('product-id');
        var quantity = button.closest('.cart').find('.qty').val() || 1;
        var quantities = {}; // To store child product quantities for group product

       
        var isVariable = $form.find('input[name="is_variable"]').val();
        var isGrouped = $form.find('input[name="is_grouped"]').val();
        var allSelected = true;
        var variation_id = '';
        var variation = {};

        var grouped_products = {};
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
                $('#modal__message').html('Please select all variation options.').fadeIn();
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
 
        // AJAX request to add to cart
        $.ajax({
            url: benariz_cart_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'benariz_add_to_cart',
                product_id: product_id,
                variation_id: variation_id, 
                variation: variation,
                quantity: quantity,
                quantities: quantities,
            },
            success: function(response) {
                if (response.success) {
                    updateCartDetails();
                    $('#modal__message').html('Product added to cart successfully! <a href="/cart" class="modal__view-cart">View Cart</a>').fadeIn();
                    setTimeout(function() {
                        $('#sz-product-modal').modal('hide');
                    }, 6000);
                    $(document.body).trigger('wc_fragment_refresh');
                } else {
                    $('#modal__message').html(response.data.error).fadeIn();
                }
            },
            error: function() {
                $('#modal__message').html('There was an error adding the product to the cart.').fadeIn();
            }
        });
    });   

});



