jQuery(document).ready(function($) {

    function updateWishlistCount() {
        // Check if user is logged in
        if (wishlist_ajax_object.is_user_logged_in === '1') {
            // Logged-in users: get wishlist count from the server via AJAX
            $.ajax({
                url: wishlist_ajax_object.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_wishlist_count'
                },
                success: function(response) {
                    if (response.success) {
                        $('.wishlist-count').text(response.data.count);
                    }
                }
            });
        } else {
            // Non-logged-in users: get wishlist count from localStorage
            var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            $('.wishlist-count').text(wishlist.length); 
        }
    }
    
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
        }, 6000); 
    }

    $(document).on('click', '.add-to-wishlist', function(e) {
        e.preventDefault();
    
        var button = $(this);
        var productId = button.data('product-id');
        var site_url = button.data('site-url');
        var quantity = button.closest('.cart').find('.qty').val() || 1;
    
        $.ajax({
            type: 'POST',
            url: wishlist_ajax_object.ajax_url,
            data: {
                action: 'add_to_wishlist',
                product_id: productId,
                quantity: quantity,
            },
            success: function(response) {
                $('.wishlist-message').remove(); // Remove previous messages
    
                if (response.success) {
                    var productName = response.data.product_name || "Product";
    
                    var styledProductName = '<span class="wishlist-product-name">' + productName + '</span>';
                    var successMessage = styledProductName + ' added to Wishlist';
    
                    if (response.data.is_guest) {
                        var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
                        var productExists = wishlist.some(function(item) {
                            return item.product_id === productId;
                        });
    
                        if (!productExists) {
                            wishlist.push({ product_id: productId, quantity: quantity });
                            localStorage.setItem('wishlist', JSON.stringify(wishlist));
                        } else {
                            button.after('<div class="add__success-message wishlist-message text-danger">' + styledProductName + ' is already in the wishlist</div>');
                            return;
                        }
    
                        button.hide();
                        button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/my-wishlist" target="_blank" class="page-link-style"> View Wishlist </a></div> <button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'+site_url+'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>');

                    } else {
                        button.hide();
                        button.before('<div class="add__success-message wishlist-message text-success">' + successMessage + '<a href="'+site_url+'/my-wishlist" target="_blank" class="page-link-style"> View Wishlist </a></div> <button class="wpc-tooltip-cart" data-tooltip="Already Added"><a href="'+site_url+'/my-wishlist"><i class="ri-heart-3-line active__icon-cart"></i></a></button>');
                    }
    
                    updateWishlistCount();
    
                    $('#modal__message').html(successMessage + ' <a href="'+site_url+'/my-wishlist" class="modal__view-cart">View wishlist</a>').fadeIn();
                    setTimeout(function() {
                        $('#sz-product-modal').modal('hide');
                    }, 5000);
                } else {
                    button.after('<div class="add__success-message wishlist-message text-danger">' + response.data.message + '</div>');
                }
    
                setTimeout(function() {
                    $('.wishlist-message').fadeOut();
                }, 6000);
            },
            error: function() {
                button.after('<div class="add__success-message wishlist-message text-danger">Failed to add to wishlist</div>');
                setTimeout(function() {
                    $('.wishlist-message').fadeOut();
                }, 6000);
            }
        });
    });
    
    

    // Iterate over all wishlist buttons
    $('.add-to-wishlist').each(function() {
        var button = $(this);
        var productId = button.data('product-id');
        var isLoggedIn = button.data('logged-in');

        // If the user is not logged in, check the wishlist in localStorage
        if (!isLoggedIn) {
            var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

            // Check if the product is in the wishlist
            var inWishlist = wishlist.some(function(item) {
                return item.product_id == productId;
            });

            // Update the button based on the result
            if (inWishlist) {
                button.replaceWith('<button class="wishlist-view-link wpc-tooltip-cart" data-tooltip="Already Added"><i class="ri-heart-3-line active__icon-cart"></i> </button>');
            }
        }
    });

    $(document).on('click', '.remove-from-wishlist', function(e) {
        e.preventDefault();
    
        var button = $(this);
        var productName = button.data('product-name');
        // Check if the user is logged in
        if (wishlist_ajax_object.is_user_logged_in === '1') {
            // Logged-in user: Send AJAX request to remove from database
            var wishlistId = button.data('wishlist-id');
            $.ajax({
                type: 'POST',
                url: wishlist_ajax_object.ajax_url,
                data: {
                    action: 'remove_from_wishlist',
                    wishlist_id: wishlistId
                },
                success: function(response) {
                    if (response.success) {
                        showToastMessage(productName + ' has been removed from your wishlist.', 'success');
                        button.closest('.table__content').remove();
                        //For smaller screen
                        updateWishlistCount();
                    } else {
                        $('.benariz__wishlist-message').append('<span class="wishlist-message text-danger">' + response.data.message + '</span>');
                    }
                }
            });
        } else {
            // Non-logged-in user: Remove product from localStorage
            var productId = button.data('product-id');
            // Fetch wishlist from localStorage
            var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
            
            // Filter out the item to be removed
            wishlist = wishlist.filter(function(item) {
                return item.product_id != productId;
            });
            console.log("wishlist after remove", wishlist);
    
            // Save the updated wishlist back to localStorage
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
    
            // Remove the product from the display
            button.closest('.table__content').remove();
    
            // Update the wishlist count
            updateWishlistCount();
    
            showToastMessage(productName + ' has been removed from your wishlist.', 'success');
        }
    });
    

    updateWishlistCount();

    $(document).on('click', '.add-to-cart', function(e) {
        e.preventDefault();

        var button = $(this);
        var productId = button.data('product-id');
        var site_url = button.data('site-url');
        var productName = button.data('product-name');
        //var quantity = button.closest('.cart').find('.qty').val();


        $.ajax({
            type: 'POST',
            url: wishlist_ajax_object.ajax_url,
            data: {
                action: 'add_to_cart',
                product_id: productId,
                //quantity: quantity
            },
            success: function(response) {
                $('.wishlist-message').remove();
                if (response.success) {
                    showToastMessage(productName + ' has been added to your cart. <a href="'+site_url+'/cart">View Cart</a>', 'success');
                    updateCartDetails();
                } else {
                    $('.benariz__wishlist-message').append('<span class="wishlist-message text-danger">' + response.data.message + '</span>');
                }
              
            }
        });
    });

    $(document).on('click', '.wc-block-cart-item__quantity .wc-block-cart-item__remove-link', function(e) {
        e.preventDefault();
        var cartItemKey = $(this).data('cart-item-key');

        $.ajax({
            url: wishlist_ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'remove_from_cart',
                cart_item_key: cartItemKey
            },
            success: function(response) {
                if (response.success) {
                    //updateCartCount(); // Update the count after removing
                    updateCartDetails();
                } else {
                    alert(response.data.message);
                }
            }
        });
    });

    //updateCartCount();
    updateCartDetails();

    // Function to display wishlist for non-logged in user
 
    var wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    if (wishlist.length > 0) {
        wishlist.forEach(function(item) {
            // Make AJAX request to get product details by product_id
            $.ajax({
                url: wishlist_ajax_object.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_product_details',
                    product_id: item.product_id
                },
                success: function(response) {
                    if (response.success) {
                        var product = response.data.product;
                        var stockStatus = product.is_in_stock ? 'In Stock' : 'Out of Stock';
                        var stockIcon = product.is_in_stock ? '<i class="ri-check-line"></i>' : '<i class="ri-close-line out__stock-color"></i>';
                        var addToCartButton = product.is_in_stock 
                        ? `  <div class="product__add-cart main__btn coupon__btn add-to-cart product-quantity" data-product-name="${product.name}" data-product-id="${product.id}">
                                <button>Add To Cart</button>
                             </div>`
                        : `<div class="button__disabled" data-product-id="${product.id}">
                               <button disabled>Add to Cart</button>
                           </div>`;
                        // Append the product to the guest wishlist table
                        $('#guest-wishlist-items').append(`
                            <tr class="table__content">
                                <td>
                                    <div class="product__content">
                                        <img src="${product.image}" alt="${product.name}">
                                        <h5><a href="${product.url}">${product.name}</a></h5>
                                    </div>
                                </td>
                                <td>${product.price}</td>
                                <td class="out__of-stock">${stockStatus}</td>
                                <td><i class="ri-delete-bin-line remove-from-wishlist" data-product-name="${product.name}" data-product-id="${product.id}"></i></td>
                                <td>
                               
                                ${addToCartButton}
                                </td>
                            </tr>
                        `);
                          // Append the product to the guest wishlist table for mobile view
                          $('#guest__wishlist-items-mobile').append(`
                            <li class="table__content">
                                <div class="wishlist__item-wrapper d-flex">
                                    <div class="product__thumbnail">
                                        <a href="${product.url}">
                                            <img src="${product.image}" alt="${product.name}">
                                        </a>
                                    </div>

                                    <div class="wishlist__product-details">
                                        <div class="product__name">
                                            <h5><a href="${product.url}">${product.name}</a></h5>
                                        </div>

                                        <table class="wishlist__details-table">
                                            <tbody>
                                                <tr>
                                                    <td class="label"></td>
                                                    <td class="value"><span>${product.price}</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="additional__info-wrapper">
                                    <table class="additional__info">
                                        <tbody>
                                            <tr>
                                                <td class="label">${stockIcon}</td>
                                                <td class="value">
                                                    <span class="wishlist-in-stock">${stockStatus}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <!-- Add to cart button -->
                                    ${addToCartButton}
                                    <!-- Remove from wishlist button -->
                                    <div class="product__remove">
                                        <i class="ri-delete-bin-line remove-from-wishlist" data-product-name="${product.name}" data-product-id="${product.id}"></i>
                                    </div>
                                </div>
                            </li>
                        `);
                    }
                }
            });
        });
    } else {
        $('#guest-wishlist-items').append('<tr><td colspan="5">Your wishlist is empty.</td></tr>');
    }
  
    
});


