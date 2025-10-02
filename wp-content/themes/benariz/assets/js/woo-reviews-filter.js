
jQuery(document).ready(function($) {
  "use strict";

    //Product Details Page Review Filter Ajax with pagination
    let currentPage = 1; 
    const reviewsPerPage = 2; 
    let totalReviews = 0; 

    // Function to load reviews
    function loadReviews(page, sortOption) {

        var product_id = ajax_object.product_id;
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'sort_reviews',
                sort_option: sortOption,
                product_id: product_id,
                page: page
            },
            success: function(response) {
               if (response.success) {
               const reviewsHtml = response.data.data; 
               if (page === 1) {
                   $('#sz-review-results').html(reviewsHtml); 
               } else {
                  $('#sz-review-results').append(reviewsHtml); 
               }
               totalReviews = response.data.total; 
               updateButtons(); 
              } else {
               console.error("Error: " + response.data);
              }
             },
            error: function(xhr, status, error) {
                console.error("AJAX Error: " + error);
            }
        });
    }

    
    function updateButtons() {
        const showMore = currentPage * reviewsPerPage < totalReviews-2;
        $('#loadMore').toggle(showMore);
        $('#seeLess').toggle(currentPage > 1);
    }

    
    $('#sort_reviews').on('change', function() {
        currentPage = 1; 
        const sort_option = $(this).val();
        loadReviews(currentPage, sort_option);
    });

    
    $('#loadMore').on('click', function() {
        currentPage++; 
        const sort_option = $('#sort_reviews').val(); 
        loadReviews(currentPage, sort_option);
    });

    
    $('#seeLess').on('click', function() {

      currentPage=1; 
      const sort_option = $('#sort_reviews').val(); 
      loadReviews(currentPage, sort_option); 

    });

    loadReviews(currentPage, 'latest');
 
    //Custom review form submission handler in product details page
    $('#custom-comment-form').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this); 
        formData.append('action', 'handle_custom_comment_submission');
        formData.append('custom_comment_nonce', ajax_object.nonce);

        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                    $('#modal__note').html('<h5>Thank you for your review!</h5>');
                    $('#custom-comment-form')[0].reset();
                    $('#image-preview').empty();
                    $('#custom-comment-form').hide();
                    loadReviews(currentPage, 'latest');
                } else {
                    alert(response.data.message);
                }
            },
            error: function(xhr, status, error) {
                alert('An error occurred: ' + error);
            }
        });
    });
 
    // Refreshing comment data after closing the form modal in product details page
    $('.close[data-bs-dismiss="modal"]').on('click', function() {
        // Reset the form
        $('#custom-comment-form')[0].reset();
        $('#link-input').val(''); 

        // Clear the image preview
        $('#image-preview').empty();
        $('#custom-comment-form').show();
        $('#modal__note').html('<label>Note: </label> <span>Your email address will not be published. Required fields are marked *</span>');
    });

    //Add place holder of comment field in blog details page
    var $textarea = $('#comment');
    if ($textarea.length) {
        $textarea.attr('placeholder', 'Comment*');
        $textarea.attr('rows', '4');
    }
});


// TODO(Where it is using ; unknown): Single Product page Show more button control
document.addEventListener("DOMContentLoaded", function () {
  let comments = document.querySelectorAll(".comment");
  let commentsToShow = 2;

  let loadMoreBtn = document.getElementById("loadMoreComment");
  let seeLessBtn = document.getElementById("seeLessComment");
  if(seeLessBtn){
    seeLessBtn.style.display = "none";
  }

  if (comments.length <= commentsToShow) {
    if(loadMoreBtn){
      loadMoreBtn.style.display = "none";
    }
  }
  else{
    if(loadMoreBtn){
      loadMoreBtn.style.display = "block";
    }
  }

  for (let i = commentsToShow; i < comments.length; i++) {
    comments[i].style.display = "none";
  }

  // Load More button functionality
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener("click", function () {
      let hiddenComments = Array.from(comments).filter(function (comment) {
        return comment.style.display === "none";
      });

      for (let i = 0; i < commentsToShow && i < hiddenComments.length; i++) {
        hiddenComments[i].style.display = "block";
      }

      let remainingHiddenComments = Array.from(comments).filter(function (
        comment
      ) {
        return comment.style.display === "none";
      });

      if (remainingHiddenComments.length === 0) {
        loadMoreBtn.style.display = "none";
      }

      seeLessBtn.style.display = "inline-block";

      // Scroll to the last visible comment
      if (hiddenComments.length > 0) {
        hiddenComments[0].scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  }

  // See Less button functionality
  if (seeLessBtn) {
    seeLessBtn.addEventListener("click", function () {
      for (let i = commentsToShow; i < comments.length; i++) {
        comments[i].style.display = "none";
      }

      loadMoreBtn.style.display = "inline-block";

      seeLessBtn.style.display = "none";

      // Scroll back to the first visible comment
      if (comments.length > 0) {
        comments[0].scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  }
});
