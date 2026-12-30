<?php
/**
 * Handles the REST API endpoints of the plugin.
 *
 * @since             1.13.0
 * @package           TInvWishlist
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class TInvWL_API
 *
 * This class is responsible for the initialization of the REST API and registration of routes.
 */
class TInvWL_API {
	/**
	 * Initializes the class by adding the necessary filters and actions.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'rest_api_init', [ self::class, 'register_routes' ], 15 );
	}

	/**
	 * Formerly added the wishlist controller to the legacy WooCommerce REST API (removed from
	 * WooCommerce 9.0), which it never implemented.
	 *
	 * @deprecated 2.15.0 The routes are registered with the WordPress REST API only.
	 *
	 * @param array $wc_api_classes The list of currently registered WooCommerce API classes.
	 *
	 * @return array The list, unchanged.
	 */
	public static function includes( array $wc_api_classes ): array {
		return $wc_api_classes;
	}

	/**
	 * Registers the routes for the Wishlist REST API.
	 *
	 * @return void
	 */
	public static function register_routes(): void {
		$controller = new TInvWL_Includes_API_Wishlist();
		$controller->register_routes();
	}
}
