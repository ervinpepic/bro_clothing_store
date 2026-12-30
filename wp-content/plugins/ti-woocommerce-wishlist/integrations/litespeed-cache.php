<?php
/**
 * TI WooCommerce Wishlist integration with:
 *
 * @name LiteSpeed Cache
 *
 * @version 7.9.3
 *
 * @slug litespeed-cache
 *
 * @url https://www.litespeedtech.com/products/cache-plugins/wordpress-acceleration
 *
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load integration depends on current settings.
global $tinvwl_integrations;

$slug = "litespeed-cache";

$name = "LiteSpeed Cache";

$available = defined( 'LSWCP_PLUGIN_URL' );

$tinvwl_integrations = is_array( $tinvwl_integrations ) ? $tinvwl_integrations : [];

$tinvwl_integrations[ $slug ] = array(
	'name'      => $name,
	'available' => $available,
);

if ( $available ) {
	// Cached exclusions follow the wishlist pages, their slugs and the permalink settings.
	foreach ( array( 'update_option_tinvwl-page', 'update_option_tinvwl-general', 'update_option_permalink_structure', 'update_option_home', 'save_post_page', 'tinvwl_flush_rewrite_rules' ) as $tinvwl_litespeed_hook ) {
		add_action( $tinvwl_litespeed_hook, 'tinvwl_litespeed_reset_exclusions' );
	}
	unset( $tinvwl_litespeed_hook );
}

if ( ! function_exists( 'tinvwl_litespeed_reset_exclusions' ) ) {
	/**
	 * Clears the cached LiteSpeed exclusions.
	 */
	function tinvwl_litespeed_reset_exclusions() {
		delete_option( 'tinvwl_litespeed_cache_exc' );
	}
}

if ( ! tinv_get_option( 'integrations', $slug ) ) {
	return;
}

if ( ! $available ) {
	return;
}

if ( ! function_exists( 'tinvwl_litespeed_conf_esi_nonce' ) ) {
	/**
	 * Serves the wp_rest nonce through ESI on the wishlist pages only.
	 *
	 * Registering it on every page made LiteSpeed add an ESI block to every cached page that prints a
	 * wp_rest nonce; the wishlist script receives its nonces from an uncached endpoint.
	 */
	function tinvwl_litespeed_conf_esi_nonce() {
		$wishlist_page = did_action( 'wp' ) && ( TInvWL_Cache::is_personal_page() || ( class_exists( 'TInvWL_Public_TInvWL' ) && TInvWL_Public_TInvWL::instance()->is_pluginpage() ) );
		/**
		 * Whether to register the wp_rest nonce as a LiteSpeed ESI nonce on this request.
		 *
		 * @param bool $register Default true on the wishlist pages; return true to register it on every page.
		 */
		if ( apply_filters( 'tinvwl_litespeed_esi_rest_nonce', $wishlist_page ) ) {
			do_action( 'litespeed_nonce', 'wp_rest' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tinvwl_litespeed_conf_esi_nonce', 9 );
add_action( 'litespeed_load_thirdparty', 'tinvwl_litespeed_conf_esi_nonce' );

if ( ! function_exists( 'tinvwl_litespeed_exclusions' ) ) {
	/**
	 * LiteSpeed "Do Not Cache URIs" rules for the wishlist routes: begins-with rules (^) on the full path,
	 * so a product such as /product/wishlist-pillow/ is not excluded. Cached in an option until the pages
	 * or permalinks change.
	 *
	 * @return string[]
	 */
	function tinvwl_litespeed_exclusions() {
		$cached = get_option( 'tinvwl_litespeed_cache_exc' );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$paths = TInvWL_Cache::personal_paths();
		// Public list and search pages (premium) have always been excluded too.
		$ids = array_filter( array_map( 'absint', array(
			tinv_get_option( 'page', 'search' ),
			tinv_get_option( 'page', 'public' ),
			tinv_get_option( 'page', 'searchp' ),
		) ) );
		$home = trailingslashit( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ) );
		foreach ( $ids as $id ) {
			$url  = get_permalink( $id );
			$path = is_string( $url ) && ! wp_parse_url( $url, PHP_URL_QUERY ) ? trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) : '';
			if ( '' !== $path && 0 === strpos( $path, $home ) && $path !== $home ) {
				$paths[] = '/' . ltrim( (string) substr( $path, strlen( $home ) ), '/' );
			}
		}
		$rules = array();
		foreach ( array_unique( $paths ) as $path ) {
			$full    = untrailingslashit( $home ) . $path;
			$rules[] = '^' . $full;
			$rules[] = '^' . untrailingslashit( $full ) . '$';
		}
		$rules = array_values( array_unique( $rules ) );
		update_option( 'tinvwl_litespeed_cache_exc', $rules, true );

		return $rules;
	}
}

if ( ! function_exists( 'tinvwl_litespeed_conf_exc_uri' ) ) {
	/**
	 * Adds the wishlist routes to LiteSpeed's excluded URIs for this request.
	 */
	function tinvwl_litespeed_conf_exc_uri() {
		$rules = tinvwl_litespeed_exclusions();
		if ( empty( $rules ) ) {
			return;
		}
		$val = apply_filters( 'litespeed_conf', 'cache-exc' );
		$val = is_array( $val ) ? $val : array();

		do_action( 'litespeed_conf_force', 'cache-exc', array_values( array_unique( array_merge( $val, $rules ) ) ) );
	}
}
add_action( 'init', 'tinvwl_litespeed_conf_exc_uri' );
