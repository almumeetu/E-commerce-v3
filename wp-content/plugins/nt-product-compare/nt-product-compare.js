jQuery(document).ready(function($) {
    "use strict";

    // Handle compare button click
    // $(document).on('click', '.wpc-compare-button', function(e) {
    //     e.preventDefault();
    
    //     var button = $(this);
    //     var product_id = button.data('product-id');
    //     var site_url = button.data('site-url');
    
    //     $.ajax({
    //         url: wpc_ajax_object.ajax_url,
    //         type: 'POST',
    //         data: {
    //             action: 'wpc_compare_product',
    //             product_id: product_id,
    //         },
    //         success: function(response) {
    //             $('.wishlist-message').remove();
    
    //             if (response.success) {
    //                 var productName = response.data.product_name || "Product";
    //                 var styledProductName = '<span class="compare-product-name">' + productName + '</span>';
    //                 var successMessage = styledProductName + ' added to Compare List';
    
    //                 button.hide();
    //                 button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/product-compare" target="_blank" class="page-link-style"> View Compare</a></div> <button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'+site_url+'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>');
    
    //                 $('#modal__message').html(successMessage + ' <a href="'+site_url+'/product-compare" target="_blank" class="modal__view-cart">View Compare</a>').fadeIn();

    //                 // Update compare count dynamically
    //                 var compareCount = $('.compare-count').text();
    //                 $('.compare-count').text(parseInt(compareCount) + 1);

    //                 setTimeout(function() {
    //                     $('#sz-product-modal').modal('hide');
    //                 }, 5000);
    //             } else {
    //                 button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
    //             }
    
    //             setTimeout(function() {
    //                 $('.wishlist-message').fadeOut();
    //             }, 6000);
    //         }
    //     });
    // });

    $(document).on('click', '.wpc-compare-button', function(e) {
    e.preventDefault();

    var button = $(this);
    var product_id = button.data('product-id');
    var site_url = button.data('site-url');

    $.ajax({
        url: wpc_ajax_object.ajax_url,
        type: 'POST',
        data: {
            action: 'wpc_compare_product',
            product_id: product_id,
        },
        success: function(response) {
            $('.wishlist-message').remove();

            if (response.success) {
                var productName = response.data.product_name || "Product";
                var styledProductName = '<span class="compare-product-name">' + productName + '</span>';
                var successMessage = styledProductName + ' added to Compare List';

                button.hide();
                button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/product-compare" target="_blank" class="page-link-style"> View Compare</a></div> <button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'+site_url+'/product-compare"><i class="ri-shuffle-line active__icon-cart"></i></a></button>');

                $('#modal__message').html(successMessage + ' <a href="'+site_url+'/product-compare" target="_blank" class="modal__view-cart">View Compare</a>').fadeIn();

                // Update compare count dynamically
                var compareCount = $('.compare-count').text();
                $('.compare-count').text(parseInt(compareCount) + 1);

                // Update remaining slots dynamically
                var remainingSlots = 3 - response.data.compare_count;
                $('.compare-remaining').text(remainingSlots + ' slots remaining');

                setTimeout(function() {
                    $('#sz-product-modal').modal('hide');
                }, 5000);
            } else {
                button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
            }

            setTimeout(function() {
                $('.wishlist-message').fadeOut();
            }, 6000);
        }
    });
});

    

    

    // Handle delete button click
    // $(document).on('click', '.wpc-delete-button', function() {
    //     var product_id = $(this).data('product-id');
    //     $.ajax({
    //         url: wpc_ajax_object.ajax_url,
    //         type: 'POST',
    //         data: {
    //             action: 'wpc_delete_compare_product',
    //             product_id: product_id,
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 $('.compare__table-wrapper').html(response.data.data);
    //             } else {
    //                 alert(response.data);
    //             }
    //         }
    //     });
    // });

    // $(document).on('click', '.wpc-delete-button', function() {
    //     var product_id = $(this).data('product-id');

    //     $.ajax({
    //         url: wpc_ajax_object.ajax_url,
    //         type: 'POST',
    //         data: {
    //             action: 'wpc_delete_compare_product',
    //             product_id: product_id,
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 // Update the comparison table
    //                 $('.compare__table-wrapper').html(response.data.data);
    //                 console.log("response.data.data", response.data.data);

    //                 // Add the removed product back to the main product table if available
    //                 if (response.data.product_row) {
    //                      // If using a unique identifier, remove any existing row first, then add the updated row
    //                     $('.compare__product-table').find(`tr[data-product-id="${product_id}"]`).remove();
    //                     $('.compare__product-table').append(response.data.product_row);
    //                 }
    //                 initializeCompareSearch();
    //             } else {
    //                 alert(response.data);
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             alert("An error occurred: " + error);
    //         }
    //     });
    // });

    $(document).on('click', '.wpc-delete-button', function() {
        var product_id = $(this).data('product-id');

        $.ajax({
            url: wpc_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'wpc_delete_compare_product',
                product_id: product_id,
            },
            success: function(response) {
                if (response.success) {
                    // Update the comparison table
                    $('.compare__table-wrapper').html(response.data.data);
                    console.log("response.data.data", response.data.data);

                    // Update compare count dynamically
                    $('.compare-count').text(response.data.compare_count);

                    // Add the removed product back to the main product table if available
                    if (response.data.product_row) {
                        $('.compare__product-table').find(`tr[data-product-id="${product_id}"]`).remove();
                        $('.compare__product-table').append(response.data.product_row);
                    }

                    // Reinitialize search if needed
                    initializeCompareSearch();
                } else {
                    alert(response.data);
                }
            },
            error: function(xhr, status, error) {
                alert("An error occurred: " + error);
            }
        });
    });

    // Handle add to cart button click with quantity
    $(document).on('click', '.wpc-add-to-cart-button', function(e) {
        e.preventDefault();
        var product_id = $(this).data('product-id');
        var quantity = $(this).closest('tr').find('.quantity .qty').val();
        $.ajax({
            url: wpc_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'wpc_add_to_cart',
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

    // Open the compare popup when .compare__product-btn is clicked
    $(document).on('click', '.compare__product-btn', function(e) {
        e.preventDefault();
        $('#compareProductOverlay').show();
        $('#compareProductPopup').show();
        initializeCompareSearch();

    });

    // Close the compare popup when the close button is clicked
    $(document).on('click', '#closePopup', function() {
        $('#compareProductOverlay').hide();
        $('#compareProductPopup').hide();
        location.reload();
    });

    // Optional: Close the popup when clicking outside of the popup content
    $(window).on('click', function(event) {
        if ($(event.target).is('#compareProductOverlay')) {
            $('#compareProductOverlay').hide();
            $('#compareProductPopup').hide();
            location.reload();
        }
    });

    // Function to initialize the search functionality
    function initializeCompareSearch() {
        $('.benariz__compare-search').off('keyup').on('keyup', function() {
            const filter = $(this).val().toLowerCase();
            const rows = $('.compare__product-table .table__content');
            let visibleCount = 0;

            rows.each(function() {
                const productName = $(this).find('.product__content h5').text().toLowerCase();
                if (productName.includes(filter)) {
                    $(this).show();
                    visibleCount++;
                } else {
                    $(this).hide();
                }
            });

            // Show or hide "No products found" message
            if (visibleCount === 0) {
                if (!$('.no-results').length) {
                    $('.compare__product-table').append('<tr class="no-results"><td colspan="3">No products found.</td></tr>');
                }
            } else {
                $('.no-results').remove();
            }
        });
    }

});

    
  
    
   

