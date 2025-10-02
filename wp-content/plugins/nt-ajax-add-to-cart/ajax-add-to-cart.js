
jQuery(document).ready(function($) {

    "use strict";
    // Gallery image change on popup modal
    $('#sz-product-modal').on('shown.bs.modal', function () {
        var $imgShowcase = $('.img-showcase img');

        $('.img-item a').on('click', function(e) {
            e.preventDefault();
            var selectedImageSrc = $(this).find('img').attr('src');
            $imgShowcase.attr('src', selectedImageSrc);
        });
    });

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
    // Ajax add to cart icon click event
    $(document).on('click', '.sz-add-to-cart-button', function(e) {
        e.preventDefault();
        
        var button = $(this);
        var product_id = button.data('product-id');
        var site_url = button.data('site-url');
        var variation_id = button.data('variation-id'); // Get variation ID
        var is_variable = variation_id ? true : false;
        var selectedColor = button.closest('.f__product').find('.color-option.selected').data('color');
        var quantity = button.closest('.cart').find('.qty').val() || 1;

        if (is_variable && !selectedColor) {
            alert('Please select a color variation before adding to cart.');
            return;
        }
        
        var data = {
            action: 'benariz_add_to_cart',
            product_id: product_id,
            quantity: quantity,
            variation: variation_id ? { attribute_pa_color: selectedColor } : {}
        };

        $.ajax({
            type: 'POST',
            url: benariz_cart_ajax_object.ajax_url,
            data: data,
            success: function(response) {
                $('.wishlist-message').remove();
                
                if (response.success) {
                    var productName = response.data.product_name || "Product";
                    var styledProductName = '<span class="cart-product-name">' + productName + '</span>';
                    var successMessage = styledProductName + ' has been added to your Cart';

                    updateCartDetails();
                    
                    if (is_variable) {
                        if (selectedColor) {
                            button.hide();
                            button.closest('.icons').find('.sz-add-to-cart-button').before(
                                '<div class="add__success-message wishlist-message text-success"><span>Added to Cart</span></div>' +
                                '<button class="wpc-tooltip-cart" data-tooltip="Already Added">' +
                                '<a href="'+site_url+'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a>' +
                                '</button>'
                            );
                        }
                    } else {
                        button.hide();
                        button.closest('.icons').find('.sz-add-to-cart-button').before(
                            '<div class="add__success-message wishlist-message text-success"><span>Added to Cart</span></div>' +
                            '<button class="wpc-tooltip-cart" data-tooltip="Already Added">' +
                            '<a href="'+site_url+'/cart"><i class="ri-shopping-cart-2-line active__icon-cart"></i></a>' +
                            '</button>'
                        );

                        if (button.hasClass('add-to-cart-quick-view')) {
                            button.after('<div class="quickview__success-message"><span>Added to Cart</span></div>');
                        }
                    }
                } else {
                    button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
                }
                
                setTimeout(function() {
                    $('.wishlist-message');
                }, 6000);
            },
            error: function() {
                alert('There was an error.');
            }
        });
    });

    // Quick view, Select options icon click; popup content; move to main.js

   
});




