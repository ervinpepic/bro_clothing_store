<?php
/**
 * Bounds for what anonymous or scripted callers can store through public wishlist requests.
 *
 * Every limit is filterable and 0 disables it:
 * - tinvwl_formdata_max_bytes: stored product configuration JSON per item (8 KB).
 * - tinvwl_wishlist_max_items: items per wishlist added through public requests (500).
 *
 * @package TInvWishlist
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TInvWL_Request_Limits {
	const FORMDATA_BYTES = 8192;
	const ITEMS_PER_LIST = 500;

	/**
	 * Largest product configuration (JSON bytes) a public request may store; 0 = unlimited.
	 *
	 * @return int
	 */
	public static function formdata_max_bytes() {
		return max( 0, (int) apply_filters( 'tinvwl_formdata_max_bytes', self::FORMDATA_BYTES ) );
	}

	/**
	 * Most items a public request may add to one wishlist; 0 = unlimited.
	 *
	 * @param int $wishlist_id Wishlist ID.
	 *
	 * @return int
	 */
	public static function max_items( $wishlist_id ) {
		return max( 0, (int) apply_filters( 'tinvwl_wishlist_max_items', self::ITEMS_PER_LIST, (int) $wishlist_id ) );
	}
}
