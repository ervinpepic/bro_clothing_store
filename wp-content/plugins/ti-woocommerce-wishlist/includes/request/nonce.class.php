<?php
/** Session-bound nonces for ordinary wishlist POST requests. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class TInvWL_Request_Nonce {
	const COOKIE = 'tinvwl_csrf';
	const SECURE_COOKIE = '__Host-tinvwl_csrf';

	private static function cookie_name() {
		return self::is_secure_request() ? self::SECURE_COOKIE : self::COOKIE;
	}

	/**
	 * Whether the visitor's connection is HTTPS, also behind a TLS-terminating proxy or CDN.
	 *
	 * With Cloudflare "Flexible" SSL or a load balancer the origin sees plain HTTP, so is_ssl() is false
	 * while the browser is on HTTPS. The cookie name and Secure flag must follow the browser's scheme,
	 * otherwise the guest cookie is renamed between requests and every nonce is rejected.
	 * A forged header only affects the sender's own cookies.
	 *
	 * @return bool
	 */
	public static function is_secure_request() {
		$secure = is_ssl();
		if ( ! $secure ) {
			$proto = strtolower( trim( explode( ',', (string) ( $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '' ) )[0] ) );
			$ssl = strtolower( trim( (string) ( $_SERVER['HTTP_X_FORWARDED_SSL'] ?? '' ) ) );
			$visitor = json_decode( wp_unslash( (string) ( $_SERVER['HTTP_CF_VISITOR'] ?? '' ) ), true );
			$secure = 'https' === $proto || 'on' === $ssl || ( is_array( $visitor ) && 'https' === ( $visitor['scheme'] ?? '' ) );
		}
		return (bool) apply_filters( 'tinvwl_secure_request', $secure );
	}

	/**
	 * Error code for a rejected nonce: a guest whose browser did not send the session cookie needs a
	 * different fix (cookies, HTTPS or proxy settings) than an expired page.
	 *
	 * @return string missing_guest_identity|invalid_nonce
	 */
	public static function failure_reason() {
		return ( ! is_user_logged_in() && '' === self::guest_identity() ) ? 'missing_guest_identity' : 'invalid_nonce';
	}

	/**
	 * Message shown for failure_reason().
	 *
	 * @param string $reason Error code.
	 * @param string $fallback Message for an ordinary invalid nonce.
	 *
	 * @return string
	 */
	public static function failure_message( $reason, $fallback ) {
		if ( 'missing_guest_identity' === $reason ) {
			return __( 'Your browser did not send the wishlist session cookie. Please allow cookies for this site and reload the page.', 'ti-woocommerce-wishlist' );
		}
		return $fallback;
	}

	public static function guest_identity() {
		$value = $_COOKIE[ self::cookie_name() ] ?? '';
		return is_string( $value ) && preg_match( '/^[a-f0-9]{64}$/D', $value ) ? $value : '';
	}

	private static function action( $action, $cookie = '' ) {
		$action .= '|site|' . get_current_blog_id();
		return is_user_logged_in() ? $action : $action . '|guest|' . hash( 'sha256', $cookie );
	}

	/** Rotate the secret when ownership/session changes, retaining HttpOnly protection. */
	public static function rotate_guest_identity() {
		return self::set_guest_identity( bin2hex( random_bytes( 32 ) ) );
	}

	private static function set_guest_identity( $cookie ) {
		if ( headers_sent() ) { return ''; }
		$created = setcookie( self::cookie_name(), $cookie, array(
			'expires' => time() + 30 * DAY_IN_SECONDS,
			'path' => '/', 'domain' => '', 'secure' => self::is_secure_request(),
			'httponly' => true, 'samesite' => 'Lax',
		) );
		if ( ! $created ) { return ''; }
		$_COOKIE[ self::cookie_name() ] = $cookie;
		return $cookie;
	}

	/** Only a same-origin preflight may initialize the independent CSRF/guest secret. */
	public static function create( $action ) {
		$cookie = self::guest_identity();
		if ( ! is_user_logged_in() && '' === $cookie ) {
			$bootstrap = $_SERVER['HTTP_X_TINVWL_GUEST_BOOTSTRAP'] ?? '';
			if ( is_string( $bootstrap ) && preg_match( '/^[a-f0-9]{64}$/D', $bootstrap ) ) {
				// IndexedDB atomically shares this random bootstrap across virgin tabs.
				// The browser never learns the HttpOnly credential derived by the server.
				$cookie = hash_hmac( 'sha256', 'tinvwl-guest-bootstrap|' . $bootstrap, wp_salt( 'auth' ) );
			} elseif ( '1' === ( $_SERVER['HTTP_X_TINVWL_GUEST_LOCKED'] ?? '' ) ) {
				$cookie = bin2hex( random_bytes( 32 ) );
			} else {
				return ''; // Do not race independent initializers when browser storage is unavailable.
			}
			$cookie = self::set_guest_identity( $cookie );
			if ( '' === $cookie ) { return ''; }
		}
		return wp_create_nonce( self::action( $action, $cookie ) );
	}

	/** Verification never creates a cookie or grants wishlist ownership. */
	public static function verify( $nonce, $action ) {
		if ( ! is_string( $nonce ) || '' === $nonce ) {
			return false;
		}
		$cookie = self::guest_identity();
		if ( ! is_user_logged_in() && '' === $cookie ) {
			return false;
		}
		return false !== wp_verify_nonce( $nonce, self::action( $action, $cookie ) );
	}

	/**
	 * Keep a personal response out of browser, server and CDN caches. A cached nonce response loses its
	 * Set-Cookie header, which leaves guests without a session cookie and every request rejected.
	 */
	public static function no_cache() {
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0, private' );
			header( 'CDN-Cache-Control: no-store' );
			header( 'Cloudflare-CDN-Cache-Control: no-store' );
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
			header( 'Vary: Cookie', false );
		}
		do_action( 'litespeed_control_set_nocache', 'TI WooCommerce Wishlist personal response' );
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}

	/** Fresh nonces stay outside cached product pages and cannot be read cross-origin. */
	public static function endpoint() {
		self::no_cache();
		send_nosniff_header();
		header_remove( 'Access-Control-Allow-Origin' );
		header_remove( 'Access-Control-Allow-Credentials' );
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
			wp_send_json( array( 'status' => false, 'error' => 'invalid_method' ), 405 );
		}
		$add_nonce = self::create( 'tinvwl_add_to_wishlist' );
		if ( '' === $add_nonce ) {
			wp_send_json( array( 'status' => false, 'error' => 'guest_identity_unavailable' ), 409 );
		}
		$response = array(
			'add_nonce' => $add_nonce,
			'cart_nonce' => self::create( 'tinvwl_save_cart' ),
			'table_nonce' => self::create( 'tinvwl_table_action' ),
			'rest_nonce' => wp_create_nonce( 'wp_rest' ),
		);
		if ( filter_input( INPUT_POST, 'tinvwl-snapshot', FILTER_VALIDATE_BOOLEAN ) && class_exists( 'TInvWL_Public_AddToWishlist' ) ) {
			try {
				$response['wishlists_data'] = TInvWL_Public_AddToWishlist::instance()->get_initial_wishlists_data();
			} catch ( Throwable $error ) {
				// An optional read must not prevent session-bound mutation nonces.
			}
		}
		wp_send_json( $response );
	}
}
