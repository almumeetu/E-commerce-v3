jQuery(document).ready(function($) {
    "use strict";

    var image_frame;

    // Open the media library on button click
    $('#custom_featured_image_button').click(function () {
        if (image_frame) {
            image_frame.open();
            return;
        }

        // Create a new media frame
        image_frame = wp.media({
            title: 'Select or Upload an Image',
            button: {
                text: 'Use this image'
            },
            multiple: false 
        });

        // When an image is selected
        image_frame.on('select', function () {
            var media_attachment = image_frame.state().get('selection').first().toJSON();
            
            $('#breadcrumb_image_url').val(media_attachment.url); 
            $('#custom-featured-image-preview').attr('src', media_attachment.url).show();
            $('#custom_featured_image_remove_button').show();
        });

        image_frame.open();
    });

    // Remove the image on button click
    $('#custom_featured_image_remove_button').click(function () {
        $('#breadcrumb_image_url').val(''); 
        $('#custom-featured-image-preview').hide(); 
        $('#custom_featured_image_remove_button').hide();
    });

    var existingImageUrl = $('#ts_benariz_bg_breadcrumbs_img').val();
    if (existingImageUrl) {
        $('#custom-featured-image-preview').attr('src', existingImageUrl).show();
        $('#custom_featured_image_remove_button').show();
    }
    //Color Picker for page option
    $('.layout-colorpicker').wpColorPicker();
    $('.text-colorpicker').wpColorPicker();
    $('.heading-colorpicker').wpColorPicker();
    $('.link-colorpicker').wpColorPicker();

    // Add Row functionality
    $('body').on('click', '.add-row', function(e) {
        e.preventDefault();
        
        var $table = $(this).closest('table');
        var $tbody = $table.find('tbody');
        var $lastRow = $tbody.find('tr:last');
        var $newRow = $lastRow.clone(); // Clone the last row
        
        // Clear the input values in the cloned row
        $newRow.find('input').val('');
        
        // Append the cloned row to the tbody
        $tbody.append($newRow);
    });

    // Remove Row functionality
    $('body').on('click', '.del-row', function(e) {
        e.preventDefault();
        
        var $table = $(this).closest('table');
        var $tbody = $table.find('tbody');
        
        // Ensure at least one row remains
        if ($tbody.find('tr').length > 1) {
            $(this).closest('tr').remove();
        }
    });

    // Add Column functionality
    $('body').on('click', '.add-col', function(e) {
        e.preventDefault();

        var $table = $(this).closest('table');
        var $thead = $table.find('thead tr');
        var $tbody = $table.find('tbody');
        
        // Add a new column in the header
        $thead.append('<td><a href="#" class="add-col table-button">+</a><a href="#" class="del-col table-button">-</a></td>');
        
        // Add new inputs to each row in the table body
        $tbody.find('tr').each(function() {
            $(this).append('<td><input type="text" value=""></td>');
        });
    });

    // Remove Column functionality
    $('body').on('click', '.del-col', function(e) {
        e.preventDefault();

        var $table = $(this).closest('table');
        var $thead = $table.find('thead tr');
        var $tbody = $table.find('tbody');
        
        // Ensure at least one column remains
        if ($thead.find('td').length > 1) {
            $thead.find('td:last').remove();
            $tbody.find('tr').each(function() {
                $(this).find('td:last').remove();
            });
        }
    });
});



/** Product Category **/
jQuery(function($){
	"use strict";
	
	/* Only show the "remove image" button when needed */
	$('.ts-product-cat-upload-field').each(function(){
		if( ! $(this).find('.value-field').val() ){
			$(this).find('.remove-button').hide();
		}
	});

	/* Uploading files */
	var file_frame;
	var upload_button;

	$( document ).on( 'click', '.ts-product-cat-upload-field .upload-button', function( event ) {

		event.preventDefault();
		
		upload_button = $(this);

		/* If the media frame already exists, reopen it. */
		if ( file_frame ) {
			file_frame.open();
			return;
		}

		/* Create the media frame. */
		file_frame = wp.media.frames.downloadable_file = wp.media({
			title: 'Upload Image/Icon',
			button: {
				text: 'Upload Image/Icon'
			},
			multiple: false
		});

		/* When an image is selected, run a callback. */
		file_frame.on( 'select', function() {
			var attachment = file_frame.state().get( 'selection' ).first().toJSON();
			var thumb_url = attachment.url;
			if( typeof attachment.sizes.thumbnail != 'undefined' ){
				thumb_url = attachment.sizes.thumbnail.url;
			}

			upload_button.siblings('.value-field').val( attachment.id );
			upload_button.parents('.ts-product-cat-upload-field').find('.preview-image img').attr( {'src': thumb_url, 'width': '', 'height': ''} );
			upload_button.siblings('.remove-button').show();
		});

		/* Finally, open the modal. */
		file_frame.open();
	});

	$( document ).on( 'click', '.ts-product-cat-upload-field .remove-button', function() {
		var button = $(this);
		button.parents('.ts-product-cat-upload-field').find('.preview-image img').remove();
		button.parents('.ts-product-cat-upload-field').find('.preview-image').append( '<img src="' + button.siblings('.placeholder-image-url').val() + '" class="woocommerce-placeholder wp-post-image" width="60" height="60" alt="Placeholder" />' );
		button.siblings('.value-field').val('');
		button.hide();
		return false;
	});
	
	if( typeof $.fn.wpColorPicker == 'function' ){
		$('.ts-color-picker').wpColorPicker();
	}
});