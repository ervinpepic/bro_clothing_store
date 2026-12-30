<?php
/**
 * TI WooCommerce Wishlist integration with:
 *
 * @name SiteGround Speed Optimizer
 *
 * @version 7.8.6
 *
 * @slug sg-cachepress
 *
 * @url https://wordpress.org/plugins/sg-cachepress/
 *
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load integration depends on current settings.
global $tinvwl_integrations;

$slug = "sg-cachepress";

$name = "SiteGround Speed Optimizer";

$available = defined( 'SiteGround_Optimizer\VERSION' );

$tinvwl_integrations = is_array( $tinvwl_integrations ) ? $tinvwl_integrations : [];

$tinvwl_integrations[ $slug ] = array(
	'name'      => $name,
	'available' => $available,
);

if ( ! function_exists( 'tinvwl_sg_cachepress_exclude_urls' ) ) {
	/**
	 * Excludes the personal wishlist routes from SiteGround Dynamic Cache and File Cache.
	 *
	 * Speed Optimizer matches each entry as home_url() . $part . '$' with '*' as a wildcard. Only the
	 * wishlist, manage, create and My Account endpoint paths are added: product and category pages stay
	 * cacheable because counters and mini wishlists are filled by the front-end script. Wishlist cookies
	 * are deliberately not added to the bypass cookies.
	 *
	 * @param array $parts URL parts excluded by the site owner.
	 *
	 * @return array
	 */
	function tinvwl_sg_cachepress_exclude_urls( $parts ) {
		$parts = is_array( $parts ) ? $parts : array();
		foreach ( TInvWL_Cache::personal_paths() as $path ) {
			$parts[] = $path . '*';
			$parts[] = untrailingslashit( $path );
		}

		return array_values( array_unique( array_filter( $parts, static function ( $part ) {
			return is_string( $part ) && '' !== $part && '/*' !== $part && '*' !== $part;
		} ) ) );
	}
}

if ( ! tinv_get_option( 'integrations', $slug ) ) {
	return;
}

if ( ! $available ) {
	return;
}

add_filter( 'sgo_exclude_urls_from_cache', 'tinvwl_sg_cachepress_exclude_urls' );
