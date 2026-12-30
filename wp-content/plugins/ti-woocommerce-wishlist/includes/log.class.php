<?php
/**
 * Plugin log.
 *
 * @since             2.15.0
 * @package           TInvWishlist
 */

// If this file is called directly, abort.
defined( 'ABSPATH' ) || exit;

/**
 * Writes plugin messages to the WooCommerce log (WooCommerce > Status > Logs).
 */
class TInvWL_Log {

	/**
	 * Default log source.
	 */
	const SOURCE = 'ti-wishlist';

	/**
	 * Logs an error.
	 *
	 * @param string $message Message.
	 * @param string $source  WooCommerce log source.
	 *
	 * @return void
	 */
	public static function error( $message, $source = self::SOURCE ) {
		self::log( 'error', $message, $source );
	}

	/**
	 * Logs a message. Without the WooCommerce logger (activation while WooCommerce is inactive) or
	 * when it fails, the message goes to the PHP error log: logging never breaks the caller.
	 *
	 * @param string $level   PSR-3 level (WC_Log_Levels).
	 * @param string $message Message.
	 * @param string $source  WooCommerce log source.
	 *
	 * @return void
	 */
	public static function log( $level, $message, $source = self::SOURCE ) {
		$message = (string) $message;
		if ( function_exists( 'wc_get_logger' ) ) {
			try {
				wc_get_logger()->log( $level, $message, array( 'source' => $source ) );

				return;
			} catch ( Throwable $e ) {
				$message .= ' (WooCommerce log failed: ' . $e->getMessage() . ')';
			}
		}
		error_log( 'TI Wishlist [' . $source . '] ' . $level . ': ' . $message ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}
}
