<?php
/**
 * Multisite support: network activation and deactivation, uninstall on every site, and sites that
 * are created or deleted while the plugin is network active.
 *
 * @since             2.15.0
 * @package           TInvWishlist
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Multisite helper.
 */
class TInvWL_Multisite {

	/**
	 * Basename of the plugin that registered the site handlers.
	 *
	 * @var string
	 */
	private static $plugin = '';

	/**
	 * Registers the handlers for sites that are created or deleted.
	 *
	 * @param string $plugin Plugin basename.
	 */
	public static function init( string $plugin ): void {
		if ( ! is_multisite() ) {
			return;
		}
		self::$plugin = $plugin;
		// After WordPress has created the tables and options of the new site.
		add_action( 'wp_initialize_site', array( __CLASS__, 'initialize_site' ), 200 );
		// wp_uninitialize_site() drops the tables returned by this filter when a site is deleted.
		add_filter( 'wpmu_drop_tables', array( __CLASS__, 'drop_tables' ), 10, 2 );
	}

	/**
	 * Runs a callback on the current site, or on every site in batches.
	 *
	 * @param callable $callback     Code to run on each site.
	 * @param bool     $network_wide Run on every site instead of the current one.
	 * @param int      $limit        Stop after this many sites (0: no limit).
	 * @param int      $network_id   Only sites of this network (0: every network).
	 *
	 * @return int Number of sites the callback ran on.
	 */
	public static function run( callable $callback, bool $network_wide = false, int $limit = 0, int $network_id = 0 ): int {
		if ( ! $network_wide || ! is_multisite() ) {
			$callback();

			return 1;
		}

		/**
		 * Filters the number of sites loaded per query when the plugin works on every site.
		 *
		 * @param int $batch Sites per query.
		 */
		$batch  = max( 1, (int) apply_filters( 'tinvwl_multisite_batch_size', 100 ) );
		$done   = 0;
		$offset = 0;
		do {
			$ids = array_map( 'intval', (array) get_sites( array(
				'fields'                 => 'ids',
				'number'                 => $batch,
				'offset'                 => $offset,
				'network_id'             => $network_id,
				'orderby'                => 'id',
				'order'                  => 'ASC',
				'update_site_meta_cache' => false,
			) ) );
			foreach ( $ids as $id ) {
				if ( $limit && $done >= $limit ) {
					return $done;
				}
				switch_to_blog( $id );
				try {
					$callback();
				} finally {
					restore_current_blog();
				}
				++$done;
			}
			$offset += $batch;
		} while ( count( $ids ) === $batch );

		return $done;
	}

	/**
	 * Sets the plugin up on a new site of a network where it is network active.
	 *
	 * @param WP_Site $site New site.
	 */
	public static function initialize_site( $site ): void {
		if ( ! $site instanceof WP_Site || '' === self::$plugin ) {
			return;
		}
		$network = (array) get_network_option( (int) $site->network_id, 'active_sitewide_plugins', array() );
		if ( ! isset( $network[ self::$plugin ] ) ) {
			return;
		}
		switch_to_blog( (int) $site->blog_id );
		try {
			TInvWL_Activator::activate();
			self::flush_rewrite_rules();
		} finally {
			restore_current_blog();
		}
	}

	/**
	 * Adds the plugin tables of a deleted site to the tables WordPress drops.
	 *
	 * @param string[] $tables  Tables to drop.
	 * @param int      $site_id Deleted site.
	 *
	 * @return string[]
	 */
	public static function drop_tables( $tables, $site_id ) {
		global $wpdb;

		$prefix = $wpdb->get_blog_prefix( (int) $site_id ) . TINVWL_PREFIX . '_';
		$own    = $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $prefix ) . '%' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		return array_values( array_unique( array_merge( (array) $tables, (array) $own ) ) );
	}

	/**
	 * Whether a plugin, identified by its main file name, is active on the current site.
	 *
	 * @param string $main_file Main file name, e.g. ti-woocommerce-wishlist-premium.php.
	 *
	 * @return bool
	 */
	public static function is_active( string $main_file ): bool {
		$plugins = (array) get_option( 'active_plugins', array() );
		if ( is_multisite() ) {
			$plugins = array_merge( $plugins, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
		}
		foreach ( $plugins as $plugin ) {
			if ( basename( (string) $plugin ) === $main_file ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether the current user may deactivate a plugin: a network-active one only by a network admin.
	 *
	 * @param string $plugin Plugin basename.
	 *
	 * @return bool
	 */
	public static function can_deactivate( string $plugin ): bool {
		if ( ! is_multisite() ) {
			return true;
		}
		if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		return ! is_plugin_active_for_network( $plugin ) || current_user_can( 'manage_network_plugins' );
	}

	/**
	 * Whether the code runs on a site switched to with switch_to_blog().
	 *
	 * @return bool
	 */
	public static function is_switched(): bool {
		return is_multisite() && ms_is_switched();
	}

	/**
	 * Flushes the rewrite rules, or lets a switched site regenerate them on its next request (the
	 * rules of another site cannot be built from the current request).
	 */
	public static function flush_rewrite_rules(): void {
		if ( self::is_switched() ) {
			delete_option( 'rewrite_rules' );
		} else {
			flush_rewrite_rules();
		}
	}
}
