<?php
/**
 * Orders
 *
 * Shows orders on the account page.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/orders.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders ); ?>

<?php if ( $has_orders ) : ?>
<div class="account__wrapper">
	 <!-- Sorting dropdown -->
	        <div class="title__sorts d-flex justify-content-between">
                <div class="wrapper__title">
                    <h4>My Orders</h4>
                </div>
				<div class="filter-dropdown">
					<label for="orders-filter" class="visually-hidden">Filter Notifications</label>
					<select id="orders-filter" class="form-select" data-filter-type="orders">
						<option value="latest">Latest</option>
						<option value="oldest">Oldest</option>
						<option value="processing">Processing</option>
						<option value="completed">Completed</option>
						<option value="failed">Failed</option>
						<option value="cancelled">Cancelled</option>
					</select>
                </div>
            </div>
			
			<div id="orders__container">
				<div class="orders__heading">
					<div class="p-relative">
						<div class="order__no border_t">
							<div class="row align-items-center">
								<div class="col-xxl-3 col-md-3 col-12">
									<li>Order No.</li>
								</div>
								<div class="col-xxl-4 col-md-4 col-12">
									<li>Date <span></span></li>
								</div>
								<div class="col-xxl-2 col-md-2 col-12">
									<li>Amount</span></li>
								</div>
								<div class="col-xxl-3 col-md-3 col-12">
									<div class="d-flex justify-content-between">
									<li>Status</li>
									<li>Action</li>
									</div>
								</div>
			
							</div>
						</div>
					</div>
				</div>
				
				<?php
    			foreach ( $customer_orders->orders as $customer_order ) {
    				$order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
    				if (!$order || !is_a($order, 'WC_Order')) {
                            continue; // Skip invalid orders
                    }
					
					$item_count = $order->get_item_count() - $order->get_item_count_refunded();

					$order_id = $order->get_id();
					$order_date = wc_format_datetime($order->get_date_created());
					$order_total = $order->get_total();
					$order_status = wc_get_order_status_name($order->get_status());
					
					if($order_status === 'Completed') {
						$li_class = 'completed';
					} elseif($order_status === 'Processing') {
						$li_class = 'processing';
					} elseif($order_status === 'Cancelled') {
						$li_class = 'canceled';
					} elseif($order_status === 'On hold') {
						$li_class = 'onhold';
					} elseif($order_status === 'Refunded' || $order_status === 'Pending payment') {
						$li_class = 'refunded';
					} elseif($order_status === 'Failed') {
						$li_class = 'failed';
					} 
    				?>
    				<details>
    				    <summary class="p-relative">
							<div class="order__no border_t">
								<div class="row align-items-center">
									<div class="col-xxl-3 col-md-3 col-12">
										<li>#<?php echo esc_attr($order_id); ?></li>
									</div>
									<div class="col-xxl-4 col-md-4 col-12">
										<li><span><?php echo esc_attr($order_date); ?></span></li>
									</div>
									<div class="col-xxl-2 col-md-2 col-12">
										<li> <span>$<?php echo esc_attr($order_total); ?></span></li>
									</div>
									<div class="col-xxl-3 col-md-3 col-12">
										<li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
									</div>
								</div>
							</div>
							<div class="order__no order__no--mobile border_t">
								<div class="row align-items-center">
									<div class="col-xxl-3 col-md-3 col-12">
										<li>Order No: #<?php echo esc_attr($order_id); ?></li>
									</div>
									<div class="col-xxl-4 col-md-4 col-12">
										<li>Date: <span><?php echo esc_attr($order_date); ?></span></li>
									</div>
									<div class="col-xxl-2 col-md-2 col-12">
										<li>Amount: <span>$<?php echo esc_attr($order_total); ?></span></li>
									</div>
									<div class="col-xxl-3 col-md-3 col-12">
										<li class="statuss <?php echo esc_attr($li_class); ?>"><?php echo esc_attr($order_status); ?></li>
									</div>
								</div>
							</div>
						</summary>
						<div class="content">
							<div class="ordered__title d-flex justify-content-between align-items-center">
								<h5>Items Ordered</h5>
								<div class="d-flex">
								
									<?php 
									if($order_status != 'Cancelled' && $order_status != 'Completed') {
									?>
									<!-- <a href="#" class="cancell__order-button view__btn">Cancel Order</a> -->
									<?php
									}
									?>
									
								
									<a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="view__btn d-inline">View Details</a>
									<a href="#" data-order-id="<?php echo esc_attr( $order->get_id() ); ?>" class="explore__btn order__buy-all d-inline">Buy All</a>
									
								</div>
								
							</div>
							<?php 
							foreach ($order->get_items() as $item_id => $item) :
							    $product = $item->get_product();
							    if (!$product) {
                                    continue; // Skip if product is invalid
                                }
								
								$product_name = $product->get_name();
								$product_image = wp_get_attachment_image_src( $product->get_image_id(), 'medium' )[0];
								$product_price = wc_price($product->get_price());
								$product_qty = $item->get_quantity();
								$product_subtotal = wc_price($item->get_total());
							?>
							<div class="ordered__details border_b d-flex justify-content-between align-items-center">
								<div class="ordered__product d-flex align-items-center">
									<a class="ordered__product-img" href="<?php echo get_permalink($product->get_id()); ?>">
										<img src="<?php echo esc_attr($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>">
									</a>
									<div class="products__des">
										<ul>
											<li>
												<h6><?php echo esc_html($product_name); ?></h6>
												<div class="mini_reverse d-flex">
													<ul class="first_ul">
														<li>Price: <span><?php echo wp_kses_post($product_price); ?></span></li>
														<li>Subtotal: <span><?php echo wp_kses_post($product_subtotal); ?></span></li>
													</ul>
													<ul class="second_ul">
														<li>Quantity: <span><?php echo esc_attr($product_qty); ?></span></li>
														<li>Estimated Delivery: <span>30 June, 2024</span></li>
													</ul>
												</div>
											</li>
										</ul>
									</div>
									
								</div>
								<div class="orders__buy-right">
									<a href="#" class="orders__buy-again" data-quantity="<?php echo esc_html($product_qty); ?>" data-product-id="<?php echo esc_html($product->get_id()); ?>">Buy Again</a>
								</div>

								<!-- Popup Modal for Cancel Order -->
								<div id="cancelOrderPopup" class="cancell__order-popup">
									<div class="popup-content">
									<button id="closePopup" class="close-popup-btn">&times;</button>
										<h5>Cancel Your Orders</h5>
										<p>Your request will be solved in 48 hours</p>
										<div class="alert__area d-flex">
											<span><i class="fa fa-warning"></i></span>
											<span class="alert__message">We value your feedback! Please take a moment to share your reasons for canceling this order, 
												so we can enhance our service for you and other customers.</span>
										</div>
										<p class="reasons__heading">Reasons for Cancellation</p>
										<form id="cancelOrderForm" class="reasons__form">
										
											<input type="hidden" name="order_id" value="<?php echo esc_html($order_id); ?>">
											<label><input type="checkbox" name="cancellation_reason[]" value="Wrong Shipping Address"> Wrong Shipping Address</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Found a Better Price Elsewhere"> Found a Better Price Elsewhere</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Item Not Needed Anymore"> Item Not Needed Anymore</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Delayed Shipping"> Delayed Shipping</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Unsatisfactory Customer Service"> Unsatisfactory Customer Service</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Shipping Costs Too High"> Shipping Costs Too High</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Order Placed by Mistake"> Order Placed by Mistake</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Technical Difficulties on the Website"> Technical Difficulties on the Website</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Waiting Too Long for Delivery"> Waiting Too Long for Delivery</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Difficulty with Returns or Exchanges"> Difficulty with Returns or Exchanges</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Lack of Trust in the Seller"> Lack of Trust in the Seller</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Preference for Local Purchase"> Preference for Local Purchase</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Concerns about Product Quality"> Concerns about Product Quality</label><br>
											<label><input type="checkbox" name="cancellation_reason[]" value="Others"> Others</label><br>
											<p class="reasons__heading">Additional Comments:</p>
											<textarea id="additional_comments" name="additional_comments" rows="4" cols="60" placeholder="Writing Comments"></textarea>
											<button type="submit" class="submit-cancel-order explore__btn">Cancel Order</button>
										</form>
									</div>
								</div>
							</div>
							<?php endforeach; ?>
						</div>
    				</details>
    			
    				<?php
    			}
				
			
				?>
			</div>
	<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>
</div> <!-- end account__wrapper -->


<?php 

if (1 < $customer_orders->max_num_pages) : ?>
	<div class="orders__pagination woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination">
		<?php
		$base_url = 'https://elementor-widgets-development.local/my-account/orders/';
		
		if ($customer_orders->total > 0) {
			echo '<ul class="page-numbers custom__pagination">';

			// Previous Page Link
			//if ($current_page > 1) {
				echo '<li class="prev-arrow"><a id="prev-arrow" class="prev pagination-arrow" href="#" data-page="' . ($current_page - 1) . '"><i class="ri-arrow-left-line" aria-hidden="true"></i></a></li>';
			//}

			// Loop through pages
			for ($i = 1; $i <= $customer_orders->max_num_pages; $i++) {
				echo '<li class="next-arrow"><a class="page-numbers" href="#" data-page="' . $i . '">' . $i . '</a></li>';
			}

			// Next Page Link
			//if ($current_page < $customer_orders->max_num_pages) {
				echo '<li><a id="next-arrow" class="next pagination-arrow" href="#" data-page="' . ($current_page + 1) . '"><i class="ri-arrow-right-line" aria-hidden="true"></i></a></li>';
			//}

			echo '</ul>';
		}
		?>
	</div>
<?php endif; ?>



<?php else : ?>

	<?php wc_print_notice( esc_html__( 'No order has been made yet.', 'benariz' ) . ' <a class="woocommerce-Button wc-forward button' . esc_attr( $wp_button_class ) . '" href="' . esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ) . '">' . esc_html__( 'Browse products', 'benariz' ) . '</a>', 'notice' ); // phpcs:ignore WooCommerce.Commenting.CommentHooks.MissingHookComment ?>

<?php endif; ?>


<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
