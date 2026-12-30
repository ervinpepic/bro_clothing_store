<?php
/**
 * TI WooCommerce Wishlist integration with:
 *
 * @name WP Rocket
 *
 * @version 3.22.0.1
 *
 * @slug wp-rocket
 *
 * @url https://wp-rocket.me/
 *
 */

// If this file is called directly, abort.
if (!defined('ABSPATH')) {
	exit;
}

// Load integration depends on current settings.
global $tinvwl_integrations;

$slug = "wp-rocket";

$name = "WP Rocket";

$available = defined('WP_ROCKET_VERSION');

$tinvwl_integrations = is_array( $tinvwl_integrations ) ? $tinvwl_integrations : [];

$tinvwl_integrations[$slug] = array(
	'name' => $name,
	'available' => $available,
);

// Personal URLs bypass the cache; TI cookies do not personalize public catalog HTML.
if ( $available ) {
	add_filter( 'rocket_cache_reject_uri', array( 'TInvWL_Cache', 'reject_urls' ) );

	if ( ! function_exists( 'tinvwl_rocket_upgrade_owner_cache_policy' ) ) {
		/**
		 * Regenerates the WP Rocket rules once and purges HTML cached by older versions per wishlist cookie.
		 *
		 * Runs for an administrator in wp-admin, never on front-end requests: one request holds a lock, and a
		 * failed attempt waits before the next one instead of purging on every request.
		 */
		function tinvwl_rocket_upgrade_owner_cache_policy() {
			$option = 'tinvwl_rocket_owner_cache_policy';
			if ( 4 <= (int) get_option( $option ) || wp_doing_ajax() || ! current_user_can( 'manage_options' )
				|| ! function_exists( 'flush_rocket_htaccess' ) || ! function_exists( 'rocket_generate_config_file' ) || ! function_exists( 'rocket_clean_domain' ) ) {
				return;
			}
			if ( get_transient( 'tinvwl_rocket_policy_retry' ) ) {
				return;
			}
			$lock = 'tinvwl_rocket_policy_lock';
			if ( ! add_option( $lock, time(), '', 'no' ) ) {
				// Another request is purging; take over a lock left by a request that died.
				if ( (int) get_option( $lock ) > time() - 10 * MINUTE_IN_SECONDS ) {
					return;
				}
				update_option( $lock, time(), false );
			}
			set_transient( 'tinvwl_rocket_policy_retry', 1, 15 * MINUTE_IN_SECONDS );
			try {
				flush_rocket_htaccess();
				rocket_generate_config_file();
				// Regenerate the old cookie exclusions and purge previously personalized HTML.
				$before = did_action( 'after_rocket_clean_domain' );
				$result = rocket_clean_domain();
				if ( false !== $result && did_action( 'after_rocket_clean_domain' ) > $before ) {
					update_option( $option, 4, false );
					delete_transient( 'tinvwl_rocket_policy_retry' );
				}
			} finally {
				delete_option( $lock );
			}
		}
	}
	add_action( 'admin_init', 'tinvwl_rocket_upgrade_owner_cache_policy', 20 );
}

if (!tinv_get_option('integrations', $slug)) {
	return;
}

if (!$available) {
	return;
}

if (!function_exists('tinvwl_rocket_cache_dynamic_cookies')) {
	/**
	 * Use dynamic cache with WP Rocket
	 *
	 * @param array $cookies Cookies.
	 *
	 * @return array
	 */
	function tinvwl_rocket_cache_dynamic_cookies($cookies = array())
	{
		return $cookies;
	}
}

if (!function_exists('tinvwl_rocket_flush')) {
	/**
	 * Use dynamic cache with WP Rocket
	 *
	 * @param array $cookies Cookies.
	 *
	 * @return array
	 */

	function tinvwl_rocket_flush()
	{
		if (!function_exists('flush_rocket_htaccess')
			|| !function_exists('rocket_generate_config_file')) {
			return false;
		}

		// Update WP Rocket .htaccess rules.
		flush_rocket_htaccess();

		// Regenerate WP Rocket config file.
		rocket_generate_config_file();
	}
}

if (!function_exists('tivnwl_wp_rocket')) {
	/**
	 * Update WP Rocket config.
	 *
	 */
	function tivnwl_wp_rocket()
	{
		tinvwl_rocket_flush();
	}
}

add_action('tinvwl_flush_rewrite_rules', 'tivnwl_wp_rocket');
add_action('after_rocket_clean_domain', 'tivnwl_wp_rocket');

// Wishlist changes no longer purge cache files: public pages hold no per-visitor HTML or key-bound files.

if (!function_exists('tinvwl_rocket_empty_cart')) {
	/**
	 * Drops WP Rocket's cached empty-cart fragments when the tinvwl_rocket_disable_fragmetns_cache filter
	 * returns true. Off by default: the wishlist adds no cart fragments, and deleting the transient on every
	 * request was a database write per page that defeated WP Rocket's own fragments cache.
	 *
	 */
	function tinvwl_rocket_empty_cart()
	{

		if ((empty($_COOKIE['woocommerce_cart_hash']) || empty($_COOKIE['woocommerce_items_in_cart'])) && apply_filters('tinvwl_rocket_disable_fragmetns_cache', false)) {

			$lang = function_exists('rocket_get_current_language') ? rocket_get_current_language() : false;

			if ($lang) {
				delete_transient('rocket_get_refreshed_fragments_cache_' . $lang);
			}

			delete_transient('rocket_get_refreshed_fragments_cache');
		}
	}
}
add_action('init', 'tinvwl_rocket_empty_cart');

if (!function_exists('tinvwl_rocket_is_wishlist_request')) {
	/**
	 * Whether the current request is a wishlist endpoint (wc-ajax or the wishlist REST routes).
	 *
	 * @return bool
	 */
	function tinvwl_rocket_is_wishlist_request()
	{
		$ajax = isset($_GET['wc-ajax']) ? (string) wp_unslash($_GET['wc-ajax']) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if (in_array($ajax, array('tinvwl', 'tinvwl_request_nonce'), true)) {
			return true;
		}
		$route = isset($_GET['rest_route']) ? (string) wp_unslash($_GET['rest_route']) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ('' === $route && function_exists('rest_get_url_prefix')) {
			$path = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$prefix = '/' . trim(rest_get_url_prefix(), '/') . '/';
			$position = strpos($path, $prefix);
			$route = false === $position ? '' : '/' . substr($path, $position + strlen($prefix));
		}

		return (bool) preg_match('#^/wc/v3/wishlist(/|$)#', $route);
	}
}

if (!function_exists('tinvwl_revert_uid_for_nonce_actions')) {
	/**
	 * Set $user_id to 0 for the wp_rest nonce on wishlist requests.
	 *
	 * WooCommerce bases the nonce $uid of a guest with a cart on the customer session. WP Rocket caches
	 * pages generated with $uid 0, so a wp_rest nonce from a cached page fails for such a guest. The
	 * replacement is limited to the wishlist endpoints: elsewhere guests keep WooCommerce's per-session
	 * nonces. The tinvwl_rocket_revert_rest_nonce_uid filter can widen it again.
	 *
	 * @param string|int $user_id ID of the nonce-owning user.
	 * @param string|int $action The nonce action.
	 *
	 * @return int|string $uid ID of the nonce-owning user.
	 *
	 */
	function tinvwl_revert_uid_for_nonce_actions($user_id, $action)
	{
		// User ID is invalid.
		if (empty($user_id) || 0 === $user_id) {
			return $user_id;
		}

		if (!$action || 'wp_rest' !== $action) {
			return $user_id;
		}

		/**
		 * Whether to verify and create the wp_rest nonce of a guest with $uid 0 on this request.
		 *
		 * @param bool $revert Default true only on the wishlist endpoints.
		 */
		if (!apply_filters('tinvwl_rocket_revert_rest_nonce_uid', tinvwl_rocket_is_wishlist_request())) {
			return $user_id;
		}

		return 0;
	}
}
add_filter('nonce_user_logged_out', 'tinvwl_revert_uid_for_nonce_actions', 100, 2);
