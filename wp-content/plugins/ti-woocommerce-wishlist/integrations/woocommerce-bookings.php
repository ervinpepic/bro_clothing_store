<?php
/**
 * TI WooCommerce Wishlist integration with:
 *
 * @name WooCommerce Bookings
 *
 * @version 3.13.0
 *
 * @slug woocommerce-bookings
 *
 * @url https://woocommerce.com/products/woocommerce-bookings/
 *
 */

// If this file is called directly, abort.
if (!defined('ABSPATH')) {
	exit;
}

// Load integration depends on current settings.
global $tinvwl_integrations;

$slug = "woocommerce-bookings";

$name = "WooCommerce Bookings";

$available = class_exists('WC_Bookings');

$tinvwl_integrations = is_array( $tinvwl_integrations ) ? $tinvwl_integrations : [];

$tinvwl_integrations[$slug] = array(
	'name' => $name,
	'available' => $available,
);

if (!tinv_get_option('integrations', $slug)) {
	return;
}

if (!$available) {
	return;
}

if (class_exists('WC_Bookings')) {

	if (!function_exists('tinvwl_woocommerce_bookings_legacy')) {

		/**
		 * Whether WooCommerce Bookings is older than 1.15 (bookings calculated by WC_Booking_Form).
		 *
		 * @return bool
		 */
		function tinvwl_woocommerce_bookings_legacy()
		{
			return defined('WC_BOOKINGS_VERSION') && version_compare(WC_BOOKINGS_VERSION, '1.15.0', '<');
		}

		/**
		 * Whether the WooCommerce Bookings API this version needs is loaded.
		 *
		 * @return bool
		 */
		function tinvwl_woocommerce_bookings_api()
		{
			if (!function_exists('is_wc_booking_product')) {
				return false;
			}

			return tinvwl_woocommerce_bookings_legacy() ? class_exists('WC_Booking_Form') : (class_exists('WC_Bookings_Cost_Calculation') && function_exists('wc_bookings_get_posted_data'));
		}

		/**
		 * Booking data of a wishlist item.
		 *
		 * @param array $post_data Posted booking fields.
		 * @param \WC_Product $product Booking product.
		 *
		 * @return array|null Null when WooCommerce Bookings fails.
		 */
		function tinvwl_woocommerce_bookings_posted_data($post_data, $product)
		{
			try {
				if (tinvwl_woocommerce_bookings_legacy()) {
					$booking_form = new WC_Booking_Form($product);

					return (array)$booking_form->get_posted_data($post_data);
				}

				return (array)wc_bookings_get_posted_data($post_data, $product);
			} catch (Throwable $e) {
				wc_get_logger()->error('WooCommerce Bookings data could not be read: ' . $e->getMessage(), array('source' => 'ti-wishlist'));

				return null;
			}
		}

		/**
		 * Booking cost of a wishlist item.
		 *
		 * @param array $meta Posted booking fields.
		 * @param \WC_Product $product Booking product.
		 *
		 * @return mixed Cost or WP_Error from WooCommerce Bookings; null when it fails.
		 */
		function tinvwl_woocommerce_bookings_cost($meta, $product)
		{
			try {
				if (tinvwl_woocommerce_bookings_legacy()) {
					$booking_form = new WC_Booking_Form($product);

					return $booking_form->calculate_booking_cost($meta);
				}
				$booking_form = new WC_Bookings_Cost_Calculation();

				return $booking_form->calculate_booking_cost(wc_bookings_get_posted_data($meta, $product), $product);
			} catch (Throwable $e) {
				wc_get_logger()->error('WooCommerce Bookings cost could not be calculated: ' . $e->getMessage(), array('source' => 'ti-wishlist'));

				return null;
			}
		}
	}

	if (!function_exists('tinv_wishlist_metasupport_woocommerce_bookings')) {

		/**
		 * Set description for meta WooCommerce Bookings
		 *
		 * @param array $meta Meta array.
		 * @param integer $product_id Priduct ID.
		 * @param integer $variation_id Variation Product ID.
		 *
		 * @return array
		 */
		function tinv_wishlist_metasupport_woocommerce_bookings($meta, $product_id, $variation_id)
		{
			if (!tinvwl_woocommerce_bookings_api() || !function_exists('get_wc_booking_data_label')) {
				return $meta;
			}
			$product = wc_get_product($variation_id ? $variation_id : $product_id);
			if (is_wc_booking_product($product)) {
				$post_data = array();
				foreach ($meta as $data) {
					$post_data[$data['key']] = $data['display'];
				}
				$booking_data = tinvwl_woocommerce_bookings_posted_data($post_data, $product);
				if (null === $booking_data) {
					return $meta;
				}
				$meta = array();
				foreach ($booking_data as $key => $value) {
					if (!preg_match('/^_/', $key)) {
						$meta[$key] = array(
							'key' => get_wc_booking_data_label($key, $product),
							'display' => $value,
						);
					}
				}
			}

			return $meta;
		}

		add_filter('tinvwl_wishlist_item_meta_post', 'tinv_wishlist_metasupport_woocommerce_bookings', 10, 3);
	} // End if().

	if (!function_exists('tinvwl_item_price_woocommerce_bookings')) {

		/**
		 * Modify price for WooCommerce Bookings
		 *
		 * @param string $price Returned price.
		 * @param array $wl_product Wishlist Product.
		 * @param \WC_Product $product Woocommerce Product.
		 *
		 * @return string
		 */
		function tinvwl_item_price_woocommerce_bookings($price, $wl_product, $product)
		{
			if (!tinvwl_woocommerce_bookings_api()) {
				return $price;
			}
			if (is_wc_booking_product($product) && array_key_exists('meta', $wl_product)) {
				$cost = tinvwl_woocommerce_bookings_cost($wl_product['meta'], $product);
				if (null === $cost || is_wp_error($cost)) {
					return $price;
				}

				if ('incl' === get_option('woocommerce_tax_display_shop')) {
					$display_price = wc_get_price_including_tax($product, array('price' => $cost));
				} else {
					$display_price = wc_get_price_excluding_tax($product, array('price' => $cost));
				}

				$price = wc_price($display_price) . $product->get_price_suffix($cost, 1);
			}

			return $price;
		}

		add_filter('tinvwl_wishlist_item_price', 'tinvwl_item_price_woocommerce_bookings', 10, 3);
	} // End if().

	if (!function_exists('tinvwl_item_status_woocommerce_bookings')) {

		/**
		 * Modify availability for WooCommerce Bookings
		 *
		 * @param string $status Status availability.
		 * @param string $availability Default availability.
		 * @param array $wl_product Wishlist Product.
		 * @param \WC_Product $product Woocommerce Product.
		 *
		 * @return type
		 */
		function tinvwl_item_status_woocommerce_bookings($status, $availability, $wl_product, $product)
		{
			if (!tinvwl_woocommerce_bookings_api()) {
				return $status;
			}
			if (is_wc_booking_product($product) && array_key_exists('meta', $wl_product)) {
				$cost = tinvwl_woocommerce_bookings_cost($wl_product['meta'], $product);
				if (is_wp_error($cost)) {
					return '<p class="stock out-of-stock"><span><i class="ftinvwl ftinvwl-times" aria-hidden="true"></i></span><span>' . wp_kses_post($cost->get_error_message()) . '</span></p>';
				}
			}

			return $status;
		}

		add_filter('tinvwl_wishlist_item_status', 'tinvwl_item_status_woocommerce_bookings', 10, 4);
	}

	add_filter('tinvwl_wishlist_product_query_args', 'tinvwl_item_product_type_woocommerce_bookings');

	function tinvwl_item_product_type_woocommerce_bookings($args)
	{
		// Extend only wishlist product lookups; other callers keep their requested types.
		$types = isset($args['type']) ? (array) $args['type'] : array_keys(wc_get_product_types());
		$args['type'] = array_values(array_unique(array_merge($types, array('booking'))));

		return $args;
	}
}
