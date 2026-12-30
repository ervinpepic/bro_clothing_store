<?php
/** Cache policy for personal wishlist responses, independent of browser cookies. */
defined( 'ABSPATH' ) || exit;

class TInvWL_Cache {

	public static function init(): void {
		add_action( 'wp_loaded', array( __CLASS__, 'request' ), 0 );
		add_action( 'wp', array( __CLASS__, 'page' ), 0 );
		add_action( 'template_redirect', array( __CLASS__, 'before_template' ), 0 );
		add_filter( 'pre_do_shortcode_tag', array( __CLASS__, 'shortcode' ), 0, 2 );
		add_action( 'woocommerce_before_template_part', array( __CLASS__, 'template' ), 0 );
		add_filter( 'rest_post_dispatch', array( __CLASS__, 'rest' ), 10, 3 );
	}

	/** Never undo cache restrictions imposed by WordPress, WooCommerce or extensions. */
	public static function prevent(): void {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private' );
		}
		do_action( 'litespeed_control_set_nocache', 'Personal wishlist response' );
		do_action( 'tinvwl_no_cache' );
	}

	/** Personal endpoints must also be protected for a visitor without credentials. */
	public static function request(): void {
		$ajax = $_GET['wc-ajax'] ?? '';
		if ( in_array( $ajax, array( 'tinvwl', 'tinvwl_request_nonce' ), true ) || isset( $_GET['tinvwl_download_wishlist'] )
			|| isset( $_POST['tinv_wishlist_id'] ) || isset( $_POST['tinvwl-action'] )
			|| isset( $_POST['cart_to_wishlist_id'] ) || isset( $_POST['cart_item_to_wishlist_id'] )
			|| isset( $_POST['tinvwl-action-create'] ) || isset( $_POST['tinvwl-action-notifications'] )
			|| isset( $_GET['tinv-miniwishlist-action'] ) || isset( $_GET['tiwp'] ) ) {
			self::prevent();
		}
	}

	/** Shortcodes which render the visitor's own lists. [ti_miniwishlist] renders a client-filled placeholder. */
	private static function personal_shortcodes(): array {
		return array( 'ti_wishlistsview', 'ti_wishlists_manage_lists', 'ti_wishlists_create', 'ti_wishlists_notifications' );
	}

	/**
	 * Templates whose output depends on the visitor's wishlists. Counters, buttons, search forms and
	 * public lists are shared catalog HTML and must stay cacheable.
	 *
	 * @return string[] Template file names.
	 */
	public static function personal_templates(): array {
		return array_values( array_filter( (array) apply_filters( 'tinvwl_personal_templates', array(
			'ti-wishlist.php',
			'ti-wishlist-empty.php',
			'ti-wishlist-null.php',
			'ti-wishlist-header.php',
			'ti-wishlist-user.php',
			'ti-wishlist-social.php',
			'ti-wishlist-navigation.php',
			'ti-wishlist-manage.php',
			'ti-wishlist-manage-rename.php',
			'ti-wishlist-create.php',
			'ti-wishlist-create-message.php',
			'ti-wishlist-notifications.php',
			'ti-wishlist-estimate.php',
			'ti-wishlist-subscribe.php',
			'ti-wishlist-move-dialogbox.php',
			'ti-wishlist-login.php',
			'ti-wishlist-form-login.php',
			'ti-wishlist-pdf.php',
			'ti-miniwishlist.php',
			'ti-addtowishlist-dialogbox.php',
		) ), 'is_string' ) );
	}

	/**
	 * Permalinks of the personal wishlist routes (wishlist, manage and create pages with WPML translations,
	 * and the My Account endpoint).
	 *
	 * @param bool $account_page Also include the whole My Account page when the endpoint is enabled.
	 *
	 * @return string[]
	 */
	private static function personal_permalinks( bool $account_page ): array {
		$ids = array_filter( array_map( 'absint', array(
			tinv_get_option( 'page', 'wishlist' ), tinv_get_option( 'page', 'manage' ), tinv_get_option( 'page', 'create' ),
		) ) );
		$languages = apply_filters( 'wpml_active_languages', array(), array( 'skip_missing' => 0 ) );
		foreach ( $ids as $id ) {
			foreach ( (array) $languages as $language ) {
				if ( ! empty( $language['language_code'] ) ) {
					$ids[] = absint( apply_filters( 'wpml_object_id', $id, 'page', true, $language['language_code'] ) );
				}
			}
		}
		if ( $account_page && tinv_get_option( 'general', 'my_account_endpoint' ) && function_exists( 'wc_get_page_id' ) ) {
			$ids[] = wc_get_page_id( 'myaccount' );
		}
		$permalinks = array_map( 'get_permalink', array_unique( array_filter( $ids ) ) );
		if ( tinv_get_option( 'general', 'my_account_endpoint' ) && function_exists( 'wc_get_endpoint_url' ) ) {
			$permalinks[] = wc_get_endpoint_url( tinv_get_option( 'general', 'my_account_endpoint_slug' ), '', wc_get_page_permalink( 'myaccount' ) );
		}

		return array_values( array_filter( $permalinks, 'is_string' ) );
	}

	/**
	 * Paths of the personal wishlist routes relative to the site home, with a leading and trailing slash
	 * (for example "/wishlist/"), for caches that match URL prefixes. Never returns the home path itself:
	 * a wishlist on the front page or query-style permalinks rely on the runtime no-cache headers.
	 *
	 * @return string[]
	 */
	public static function personal_paths(): array {
		$home  = trailingslashit( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ) );
		$paths = array();
		foreach ( self::personal_permalinks( false ) as $url ) {
			if ( wp_parse_url( $url, PHP_URL_QUERY ) ) {
				continue;
			}
			$path = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
			if ( 0 !== strpos( $path, $home ) ) {
				continue;
			}
			$path = '/' . ltrim( (string) substr( $path, strlen( $home ) ), '/' );
			if ( '/' !== $path ) {
				$paths[] = $path;
			}
		}

		return array_values( array_unique( $paths ) );
	}

	/** Explicit URI exclusions for caches which serve files before WordPress starts. */
	public static function reject_urls( $urls ): array {
		$urls = (array) $urls;
		foreach ( self::personal_permalinks( true ) as $url ) {
			// Query-style permalinks share '/' with the catalog; never exclude that
			// whole path for ?page_id=N. Runtime guards and query cache rules apply.
			if ( wp_parse_url( $url, PHP_URL_QUERY ) ) {
				continue;
			}
			$path = wp_parse_url( $url, PHP_URL_PATH );
			if ( is_string( $path ) && '' !== $path ) {
				// Restrict home/translated-home exclusions to real TI routes, not
				// the whole language or installation directory. Capturing (/...)
				// also lets Rocket strip its home_root before adding it back.
				$base = preg_quote( untrailingslashit( $path ), '#' );
				// Rocket passes rules through esc_url_raw(): [] are URL-encoded,
				// and braces/backslashes are removed. Use URL-safe regex syntax.
				$hex = '(a|b|c|d|e|f|0|1|2|3|4|5|6|7|8|9)';
				// Count only characters inside the key segment, never its slash/pagination.
				$key = '(?=(' . str_repeat( '(?!/).', 6 ) . '|' . str_repeat( '(?!/).', 32 ) . ')(/|$))' . $hex . '+';
				$number = '(0|1|2|3|4|5|6|7|8|9)+';
				$route = '(' . $key . '(/(wl_page|page)/' . $number . ')?|(wl_page|page)/' . $number . ')';
				$urls[] = '' === $base ? '/(' . $route . '/?)?' : $base . '(/' . $route . ')?/?';
			}
		}
		return array_values( array_unique( $urls ) );
	}

	/** Query context is available before the template emits any HTML. No owner lookup. */
	public static function page(): void {
		if ( self::is_personal_page() ) {
			self::prevent();
		}
	}

	/**
	 * Whether the main query shows the visitor's own lists: the wishlist, manage or create page (or a
	 * translation), the My Account wishlist endpoint, or a post containing a personal wishlist shortcode.
	 *
	 * @return bool
	 */
	public static function is_personal_page(): bool {
		foreach ( array( 'wishlist', 'manage', 'create' ) as $setting ) {
			$id = absint( tinv_get_option( 'page', $setting ) );
			$translated = absint( apply_filters( 'wpml_object_id', $id, 'page', true ) );
			if ( ( $id && is_page( $id ) ) || ( $translated && is_page( $translated ) ) ) {
				return true;
			}
		}
		$endpoint = tinv_get_option( 'general', 'my_account_endpoint_slug' );
		if ( tinv_get_option( 'general', 'my_account_endpoint' ) && is_string( $endpoint ) && '' !== $endpoint && null !== get_query_var( $endpoint, null ) ) {
			return true;
		}
		global $wp_query;
		foreach ( (array) ( $wp_query->posts ?? array() ) as $post ) {
			if ( ! $post instanceof WP_Post ) {
				continue;
			}
			foreach ( self::personal_shortcodes() as $tag ) {
				if ( has_shortcode( $post->post_content, $tag ) ) {
					return true;
				}
			}
		}

		return false;
	}

	/**
	 * Keep headers mutable for personal fragments called directly by a theme/widget.
	 *
	 * A detected wishlist route is marked uncacheable before any output, so it needs no buffer. Other
	 * HTML pages are buffered so a wishlist embedded by a widget or page builder can still send no-cache
	 * headers; return false from tinvwl_buffer_page_output where wishlists render only on their own pages.
	 */
	public static function before_template(): void {
		if ( self::is_personal_page() ) {
			self::prevent();
			return;
		}
		$buffer = ob_get_status();
		if ( ! is_admin() && ! wp_doing_ajax() && ! is_feed() && ! is_trackback() && ! is_robots() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
			&& in_array( $_SERVER['REQUEST_METHOD'] ?? 'GET', array( 'GET', 'HEAD' ), true )
			&& ! headers_sent() && ( ! $buffer || ! empty( $buffer['chunk_size'] ) )
			&& apply_filters( 'tinvwl_buffer_page_output', true ) ) {
			// WordPress flushes at shutdown; an existing unlimited cache buffer suffices.
			ob_start();
		}
	}

	public static function shortcode( $return, $tag ) {
		if ( in_array( $tag, self::personal_shortcodes(), true ) ) {
			self::prevent();
		}
		return $return;
	}

	/** Runs for native calls and theme overrides, including empty and not-found views. */
	public static function template( $name ): void {
		if ( is_string( $name ) && in_array( basename( $name ), self::personal_templates(), true ) ) {
			self::prevent();
		}
	}

	public static function rest( $response, $server, $request ) {
		if ( preg_match( '#^/(?:tinvwl/v1|wc/v3)/wishlist(?:/|$)#i', $request->get_route() ) ) {
			self::prevent();
			$response = rest_ensure_response( $response );
			if ( $response instanceof WP_HTTP_Response ) {
				$response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private' );
			}
		}
		return $response;
	}
}
