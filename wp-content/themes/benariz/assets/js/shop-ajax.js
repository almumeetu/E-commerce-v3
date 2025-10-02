
jQuery(document).ready(function($) {
    "use strict";

    // Filter responsive shop page
    $('#toggle-filter').on('click', function() {
        $('.filter__sidebar-area').css({
            display: 'block',
            left: 0
        });
        $('#filter__sidebar').toggleClass('active');
    });
    
    $('#close-filter').on('click', function() {
        $('.filter__sidebar-area').css('display', 'none');
    });
  
    /** Shop page price slider real time update */

    // Listen for changes on the price slider
    $(document.body).on('price_slider_change', function() {
        var minPrice = $('#min_price').val();
        var maxPrice = $('#max_price').val();
        let productsPerPage = $('#products-per-page').val();

        // Serialize form data
        var formData = $('#filter-products-form').serialize();

        // Send AJAX request with the updated price filter values
        $.ajax({
            url: woocommerce_params.ajax_url, 
            type: 'POST',
            data: {
                action: 'filter_products', 
                min_price: minPrice,
                max_price: maxPrice,
                filters: formData 
            },
            beforeSend: function() {
            },
            success: function(response) {
            
                var productsHtml = response.data.products_html;
                var totalProducts = response.data.total_products;
            
                // Update the product list
                $('.products').html(productsHtml);
            
                // Show or hide pagination based on the number of products
                if (totalProducts <= productsPerPage) {
                    $('.shop__pagination').hide(); 
                } else {
                    $('.shop__pagination').show(); 
                }

                // Reinitialize styles after AJAX
                $('.list__color.product__variation-color').each(function() {
                    let borderColor = $(this).data('border-color');
                    let bgColor = $(this).find('.color-option').data('bg-color');
                    
                    $(this).css('border-color', borderColor);
                    $(this).find('.color-option').css('background-color', bgColor);
                });
            },
            error: function(xhr, status, error) {
                console.log('AJAX request failed: ' + error);
            }
        });
    });

    // Trigger the AJAX request when the slider is moved (without submit button)
    $('body').on('slidechange', '.price_slider', function(event, ui) {
        $(document.body).trigger('price_slider_change');
    });

    // Optionally, add debounce to reduce the number of AJAX requests (preventing too many requests on rapid sliding)
    var debounceTimeout;
    $('body').on('slide', '.price_slider', function(event, ui) {
        clearTimeout(debounceTimeout);
        debounceTimeout = setTimeout(function() {
            $(document.body).trigger('price_slider_change');
        }, 300); 
    });

    /** Shop page: Price slider range on hover show price */

    // Add a span to display the hovered price
    $('.price_slider').append('<span id="price-hover-value" style="position: absolute; top: -25px; font-weight: bold; display: none;"></span>');

    // Handle mouse move over the slider range
    $(document).on('mousemove', '.price_slider', function(event) {
        var $slider = $(this);
        var sliderOffset = $slider.offset();
        var sliderWidth = $slider.width();

        // Calculate the percentage position on the slider
        var mouseX = event.pageX - sliderOffset.left;
        var positionPercentage = mouseX / sliderWidth;

        // Get the price range
        var minPrice = $slider.slider('option', 'min');
        var maxPrice = $slider.slider('option', 'max');

        // Calculate the price at the hover position
        var hoveredPrice = Math.round(minPrice + (maxPrice - minPrice) * positionPercentage);

        // Update the hover price display
        $('#price-hover-value')
            //.text(woocommerce_price_slider_params.currency_symbol + ' ' + hoveredPrice)
            .text(hoveredPrice)
            .css({
                'left': mouseX + 'px',
                'display': 'block'
            });
    });

    // Hide the hover value when leaving the slider area
    $('.price_slider').on('mouseleave', function() {
        $('#price-hover-value').hide();
    });

    /** Shop page: Ajax filter on select input checkbox */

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
                var colorValue = $link.css('background-color') || $link.data('color');
                var $countSpan = $li.find('.count');
                
                if ($link.length) {
                    var value = $link.attr('href');
                    var text = $link.text();
                    var count = $countSpan.length ? $countSpan.text().replace(/[()]/g, '') : ''; 

                    // Create the color block HTML
                    var isColorAttribute = $link.attr('data-color');
                    var colorBlockHtml = '';

                    var checkboxHtml = '<label><input type="checkbox" name="filters[]" value="' + value + '">'  + text + ' <span class="product__count">(' + count + ')</span></label><br>';

                    // Only create the color block if this is a color attribute
                    if (isColorAttribute) {
                        var colorValue = $link.attr('data-color'); 
                        colorBlockHtml = '<span class="filter__color-value" style="background-color:' + colorValue + ';"></span>';
                        var checkboxHtml = '<label><input type="checkbox" name="filters[]" value="' + value + '">' + colorBlockHtml + '<div class="color__product-count"><span class="color__level">' + text + '</span> <span class="product__count product__count-color">(' + count + ')</span></div></label><br>';
                    } else {
                        // Construct the checkbox HTML
                        var checkboxHtml = '<label><input type="checkbox" name="filters[]" value="' + value + '">'  + text + ' <span class="product__count">(' + count + ')</span></label><br>';
                    }

                    // Append to the checkbox container
                    if (index < maxVisible) {
                        $checkboxContainer.append(checkboxHtml);
                    } else {
                        // Initially hide the extra checkboxes and their associated <br>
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
                        // Hide extra items when "See Less" is clicked
                        $checkboxContainer.find('label').slice(maxVisible).hide();
                        $checkboxContainer.find('br').slice(maxVisible).hide();
                        $seeMoreButton.text('+' + (totalItems - maxVisible) + ' More'); 
                    }
                });
            }
    
            // Replace the UL with the checkboxes
            $ul.replaceWith($checkboxContainer);
        });
    }
    

    function convertRatingTextToStars(ulSelector, checkboxContainerClass, maxVisible = 5, increment = 3) {
        $(ulSelector).each(function() {
            var $ul = $(this);
            var $checkboxContainer = $('<div class="' + checkboxContainerClass + '"></div>');
            var $listItems = $ul.find('li');
    
            // Create checkboxes for each list item
            $listItems.each(function(index) {
                var $li = $(this);
                var $link = $li.find('a');
                if ($link.length) {
                    var value = $link.attr('href'); // Get the value from the link
                    var text = $link.text(); // Get the text (like "Rated 5 out of 5 (5)")
                    
                    // Use regex to extract the rating and count
                    var matches = text.match(/Rated (\d) out of 5 \((\d+)\)/);
                    if (matches) {
                        var rating = parseInt(matches[1]); // Extract the rating
                        var count = matches[2]; // Extract the count
    
                        // Create star representation
                        var stars = '';
                        for (var i = 1; i <= 5; i++) {
                            if (i <= rating) {
                                stars += '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/></svg>'; 
                            } else {
                                stars += '<svg width="18" height="19" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_2538_10484)"><path d="M7.53834 1.50987C7.70914 1.09922 8.29086 1.09922 8.46166 1.50987L9.99874 5.20546C10.0707 5.37858 10.2336 5.49686 10.4204 5.51185L14.4102 5.8317C14.8535 5.86724 15.0332 6.42049 14.6955 6.70983L11.6557 9.31368C11.5133 9.43566 11.4512 9.62705 11.4947 9.80943L12.4234 13.7027C12.5265 14.1353 12.0559 14.4772 11.6764 14.2454L8.26063 12.1591C8.10062 12.0614 7.89938 12.0614 7.73937 12.1591L4.32363 14.2454C3.94408 14.4772 3.47345 14.1353 3.57665 13.7027L4.50534 9.80943C4.54884 9.62705 4.48665 9.43566 4.34426 9.31368L1.30453 6.70983C0.966758 6.4205 1.14652 5.86724 1.58985 5.8317L5.57955 5.51185C5.76645 5.49686 5.92925 5.37858 6.00126 5.20546L7.53834 1.50987Z" fill="#E8E8EA"/></g><defs><clipPath id="clip0_2538_10484"><rect width="18" height="19" fill="white"/></clipPath></defs></svg>';
                            }
                        }
    
                        // Create checkbox HTML
                        var checkboxHtml = '<label><input type="checkbox" name="filters[]" value="' + value + '">' + stars + '<span class="product__count">(' + count + ')<span></label><br>';
                        
                        // Append to the checkbox container
                        if (index < maxVisible) {
                            $checkboxContainer.append(checkboxHtml);
                        } else {
                            // Initially hide the extra checkboxes and their associated <br>
                            var $extraCheckbox = $(checkboxHtml).hide();
                            $checkboxContainer.append($extraCheckbox);
                        }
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
                        // Hide extra items when "See Less" is clicked
                        $checkboxContainer.find('label').slice(maxVisible).hide();
                        $checkboxContainer.find('br').slice(maxVisible).hide();
                        $seeMoreButton.text('+' + (totalItems - maxVisible) + ' More'); 
                    }
                });
            }
    
            // Replace the UL with the checkboxes
            $ul.replaceWith($checkboxContainer);
        });
    }
    
    // Apply to categories widget
    convertListToCheckboxes('.widget_product_categories ul', 'benariz__category-checkboxes');
    convertRatingTextToStars('.widget_rating_filter ul', 'benariz__rating-checkboxes');

    // Apply to attribute widget
    convertListToCheckboxes('.woocommerce-widget-layered-nav ul', 'benariz__filter-attributes', 5, 3);

    // Function to handle pagination logic (both for page numbers and arrows) in shop page
    function handlePagination(pageNumber) {
        var orderby = $('#orderby').val();
        var formData = $('#filter-products-form').serialize();
        $.ajax({
            url: woocommerce_params.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_products',
                filters: formData,
                paged: pageNumber,
                orderby: orderby 
            },
            success: function(response) {
                $('.products').html(response.data.products_html);
                $('html, body').animate({
                    scrollTop: $('.shop__product-wrapper').offset().top
                }, 0);

                // Remove 'current' class from previous current page
                $('.shop__pagination .page-numbers.current').removeClass('current');

                // Update 'current' page
                $('.shop__pagination .page-numbers').each(function() {
                    if ($(this).text().trim() == pageNumber.toString()) {
                        $(this).addClass('current').removeAttr('href');
                    }
                });

                // Reinitialize styles after AJAX
                $('.list__color.product__variation-color').each(function() {
                    let borderColor = $(this).data('border-color');
                    let bgColor = $(this).find('.color-option').data('bg-color');
                    
                    $(this).css('border-color', borderColor);
                    $(this).find('.color-option').css('background-color', bgColor);
                });
            },
            error: function(xhr, status, error) {
                console.log('AJAX request failed: ' + error);
            }
        });
    }

    $(document).on('click', '.shop__pagination .page-numbers', function(e) {
        var $this = $(this);
        if ($this.hasClass('current')) {
            e.preventDefault(); 
            return;
        }
        e.preventDefault();

        var pageNumber = $(this).data('page');
        if (pageNumber > 1) {
            $('.prev-arrow').show();
            $('.prev-arrow').css('display', 'inline-block');
        } else {
            $('.prev-arrow').hide();
        }

        // Ignore non-numeric pagination items
        if (isNaN(pageNumber)) {
            return;
        }

        handlePagination(pageNumber);
    });

    $(document).on('click', '.shop__pagination .pagination-arrow', function(e) {
        e.preventDefault();

        var $this = $(this);
        var currentPage = $('.shop__pagination .page-numbers.current').text().trim();
        var pageNumber = parseInt(currentPage);

        // Determine if it's a "next" or "previous" arrow
        if ($this.hasClass('next')) {
            pageNumber++;
        } else if ($this.hasClass('prev')) {
            pageNumber--;
        }

        // Get total pages (you can adjust this based on your pagination setup)
        var totalPages = $('.shop__pagination .page-numbers').last().text().trim();
        totalPages = parseInt(totalPages);

        // Ensure page number is within valid range
        if (pageNumber < 1) pageNumber = 1;
        if (pageNumber > totalPages) pageNumber = totalPages;

        if (pageNumber > 1) {
            $('.prev-arrow').show();
            $('.prev-arrow').css('display', 'inline-block');
        } else {
            $('.prev-arrow').hide();
        }

        handlePagination(pageNumber);
    });
 

    /** Shop Page: Grid view, list view  */

    // Shop grid view/list view
    $('.product__grid-view').show();
    $('.product-list-view').hide();
    // When the grid view button is clicked
    $('#shop__grid-view').on('click', function() {
        $('.product-grid-view').show();  
        $('.product-list-view').hide();  
        

        // Update active button class
        $('#shop__grid-view').addClass('active');
        $('#shop__list-view').removeClass('active');

        localStorage.setItem('viewMode', 'grid');
    });

    // When the list view button is clicked
    $('#shop__list-view').on('click', function() {
        $('.product-grid-view').hide();  
        $('.product-list-view').show(); 

        // Update active button class
        $('#shop__list-view').addClass('active');
        $('#shop__grid-view').removeClass('active');

        localStorage.setItem('viewMode', 'list');
    });

    //  Shop number of products per page to show
    // $('#products-per-page').on('change', function() {
    //     var selectedValue = $(this).val();
    //     var currentUrl = window.location.href;
    //     var newUrl = updateQueryStringParameter(currentUrl, 'products_per_page', selectedValue);
    //     window.location.href = newUrl;
    // });

    // Helper function to update the query string parameter
    function updateQueryStringParameter(uri, key, value) {
        var re = new RegExp("([?&])" + key + "=.*?(&|$)", "i");
        var separator = uri.indexOf('?') !== -1 ? "&" : "?";
        if (uri.match(re)) {
            return uri.replace(re, '$1' + key + "=" + value + '$2');
        }
        else {
            return uri + separator + key + "=" + value;
        }
    }

    // Event listener for checkbox changes
    $(document).on('change', '#products-per-page, input[type="checkbox"]', function(e) {
        updateSelectedFilters();
        // Trigger the product filtering if no AJAX request is in progress
        if (!ajaxInProgress) {
            ajaxInProgress = true; 
            triggerProductFiltering();
        }
    });

    /** Selected filter at top with close icon, input checkbox chnage */

    let ajaxInProgress = false; 
    // Function to update the selected filters display
    function updateSelectedFilters() {
     let selectedFilters = [];
 
     // Iterate through all checkboxes and find selected filters
     $('input[type="checkbox"]:checked').each(function() {
         let filterValue = $(this).val(); // Get the value of the filter
         let isRatingFilter = filterValue.includes('rating_filter='); // Check if it's a rating filter
         
         let filterName;
         // For rating filters, extract the rating value directly from the 'value' attribute
         if (isRatingFilter) {
             let rating = filterValue.match(/rating_filter=(\d+)/); // Extract the rating number from the URL
             if (rating) {
                 filterName = 'Rating: ' + rating[1]; // Show "Rating: X"
             }
         } else {
             // For non-rating filters, get the label text as before
             filterName = $(this).closest('label').text().trim();
         }
 
         // Push the formatted filter with a close icon
         selectedFilters.push('<span class="filter-item" data-filter-name="' + $(this).attr('name') + '" data-filter-value="' + filterValue + '"><span class="remove-filter"><i class="ri-close-line"></i></span> ' + filterName + '</span>');

     });
 
     // Display the selected filters or hide if none selected
     if (selectedFilters.length > 0) {
         $('.selected-filters').html(selectedFilters.join(' '));
         $('.woocommerce-filters-selected').show();
     } else {
         $('.selected-filters').html('');
         $('.woocommerce-filters-selected').hide();
     }
    }  
 
     // Call updateSelectedFilters when the page loads to show pre-selected filters
     updateSelectedFilters();
     
     // Remove individual filter
     $(document).on('click', '.remove-filter', function(e) {
        e.preventDefault();
    
        let currentUrl = new URL(window.location.href);
        let isCategoryPage = currentUrl.pathname.includes("/product-category/");
        
        // Get the current category slug from the URL if on a category page
        let currentCategorySlug = '';
        if (isCategoryPage) {
            // Assuming category slug is the last part of the path after /product-category/
            let pathParts = currentUrl.pathname.split('/');
            currentCategorySlug = pathParts[pathParts.length - 1] || pathParts[pathParts.length - 2]; // Handle trailing slash case
        }
        // Get current filters
        let filters = new URLSearchParams(currentUrl.search);
        let filterName = $(this).parent().data('filter-name');
        let filterValue = $(this).parent().data('filter-value');
        
        // Remove the specific filter from the filters object
        $('input[name="' + filterName + '"][value="' + filterValue + '"]').prop('checked', false);
        updateSelectedFilters();
    
        // Update the URL without reloading the page
        currentUrl.search = filters.toString();
        window.history.pushState({}, '', currentUrl.href); // Update the URL in the browser
        // Trigger AJAX filtering based on the updated URL parameters and current category
        triggerProductFiltering(currentCategorySlug);
    });
    
     // Clear all filters
    $('.clear-filters').on('click', function(e) {
        e.preventDefault();
        if (!ajaxInProgress) {

            let currentUrl = new URL(window.location.href);
            let isCategoryPage = currentUrl.pathname.includes("/product-category/");
            
            let currentCategorySlug = '';
            if (isCategoryPage) {
                // Assuming category slug is the last part of the path after /product-category/
                let pathParts = currentUrl.pathname.split('/');
                currentCategorySlug = pathParts[pathParts.length - 1] || pathParts[pathParts.length - 2]; // Handle trailing slash case

                // Get current filters
                let filters = new URLSearchParams(currentUrl.search);
                let filterName = $(this).parent().data('filter-name');
                let filterValue = $(this).parent().data('filter-value');
                
                // Remove the specific filter from the filters object
                $('input[type="checkbox"]').prop('checked', false);
                updateSelectedFilters();
            
                // Update the URL without reloading the page
                currentUrl.search = filters.toString();
                window.history.pushState({}, '', currentUrl.href); // Update the URL in the browser
            
                // Trigger AJAX filtering based on the updated URL parameters and current category
                triggerProductFiltering(currentCategorySlug);
            } else {
                // If not on a category page, clear filters as usual
                $('input[type="checkbox"]').prop('checked', false);
                updateSelectedFilters();

                // Trigger the product filtering after a delay to ensure all checkboxes are unchecked
                setTimeout(() => {
                    triggerProductFiltering();
                }, 100); 
            }
        }
    });
 
     // Function to handle the AJAX product filtering
    function triggerProductFiltering(currentCategorySlug) {
        let formData = $('#filter-products-form').serialize(); 
        let currentPage = $('.woocommerce-pagination .current').text() || 1;
        let productsPerPage = $('#products-per-page').val();
        let searchQuery = new URLSearchParams(window.location.search).get('s');
        var orderby = $('#orderby').val();
        
        // If on a category page, extract the current category
        formData += '&category=' + encodeURIComponent(currentCategorySlug);
    
        $.ajax({
            url: woocommerce_params.ajax_url,
            type: 'POST',
            data: {
                action: 'filter_products', 
                filters: formData,
                paged: currentPage,
                products_per_page: productsPerPage,
                search_query: searchQuery,
                category: currentCategorySlug,
                orderby: orderby
            },
            success: function(response) {
                $('.products').html(response.data.products_html);
                if (response.data.total_products <= productsPerPage) {
                    $('.shop__pagination').hide(); 
                } else {
                    $('.shop__pagination').show(); 
                }
                $('html, body').animate({
                    scrollTop: $('.shop__product-wrapper').offset().top
                }, 0);
                // Reinitialize styles after AJAX
                $('.list__color.product__variation-color').each(function() {
                    let borderColor = $(this).data('border-color');
                    let bgColor = $(this).find('.color-option').data('bg-color');
                    
                    $(this).css('border-color', borderColor);
                    $(this).find('.color-option').css('background-color', bgColor);
                });
                    
            },
            error: function(xhr, status, error) {
                console.log('AJAX request failed: ' + error);
            },
            complete: function() {
                ajaxInProgress = false; 
            }
        });
    }
});






