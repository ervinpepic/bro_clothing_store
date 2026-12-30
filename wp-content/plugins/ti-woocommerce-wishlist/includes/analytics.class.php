<?php
/**
 * Analytics function class
 *
 * @since             1.10.0
 * @package           TInvWishlist\Analytics
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

/**
 * Analytics function class
 */
class TInvWL_Analytics {

	/**
	 * Database table
	 *
	 * @var string
	 */
	private $table;

	/**
	 * Plugin name
	 *
	 * @var string
	 */
	private $_name;

	/**
	 * The wishlist data.
	 *
	 * @var array
	 */
	private $wishlist;

	/**
	 * Wishlist views counted in this request: table => wishlist ID => type and product rows.
	 *
	 * @var array
	 */
	private static $views = array();

	/**
	 * Registers the retention hooks.
	 */
	public static function init() {
		add_action( 'tinvwl_wishlist_removed', array( __CLASS__, 'delete_wishlist' ) );
		add_action( 'tinvwl_cart_debits', array( __CLASS__, 'cleanup_orphans' ) );
	}

	/**
	 * Whether rows of removed wishlists are deleted. Return false from
	 * tinvwl_delete_analytics_with_wishlist to keep them, for example for historical totals.
	 *
	 * @param int $wishlist_id Removed wishlist, or 0 for the one-time cleanup.
	 *
	 * @return bool
	 */
	private static function delete_with_wishlist( $wishlist_id ) {
		return (bool) apply_filters( 'tinvwl_delete_analytics_with_wishlist', true, (int) $wishlist_id );
	}

	/**
	 * Deletes the rows of a removed wishlist (tinvwl_wishlist_removed); they can no longer be updated.
	 *
	 * @param int $wishlist_id Wishlist ID.
	 *
	 * @return int|false
	 */
	public static function delete_wishlist( $wishlist_id ) {
		global $wpdb;
		$wishlist_id = absint( $wishlist_id );
		if ( ! $wishlist_id || ! self::delete_with_wishlist( $wishlist_id ) ) {
			return false;
		}

		return $wpdb->delete( $wpdb->prefix . TINVWL_PREFIX . '_analytics', array( 'wishlist_id' => $wishlist_id ), array( '%d' ) );
	}

	/**
	 * One-time removal of rows left behind by wishlists removed before delete_wishlist() existed.
	 * Walks the analytics index by wishlist_id (cursor in tinvwl_analytics_orphans_cursor) in batches of
	 * 200 wishlists, up to 10 batches per hourly run, and marks tinvwl_analytics_orphans_cleaned when done.
	 *
	 * @return int Deleted rows.
	 */
	public static function cleanup_orphans() {
		global $wpdb;
		if ( '1' === (string) get_option( 'tinvwl_analytics_orphans_cleaned' ) || ! self::delete_with_wishlist( 0 ) ) {
			return 0;
		}
		$analytics = $wpdb->prefix . TINVWL_PREFIX . '_analytics';
		$lists     = $wpdb->prefix . TINVWL_PREFIX . '_lists';
		$cursor    = absint( get_option( 'tinvwl_analytics_orphans_cursor', 0 ) );
		$deleted   = 0;
		for ( $batch = 0; $batch < 10; $batch++ ) {
			$orphans = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT analytics.wishlist_id FROM `{$analytics}` AS analytics LEFT JOIN `{$lists}` AS list ON list.ID = analytics.wishlist_id WHERE analytics.wishlist_id > %d AND list.ID IS NULL ORDER BY analytics.wishlist_id ASC LIMIT 200", $cursor ) ); // phpcs:ignore WordPress.DB
			if ( $wpdb->last_error || ! is_array( $orphans ) ) {
				return $deleted;
			}
			if ( ! $orphans ) {
				update_option( 'tinvwl_analytics_orphans_cleaned', '1', false );
				delete_option( 'tinvwl_analytics_orphans_cursor' );

				return $deleted;
			}
			$orphans = array_map( 'intval', $orphans );
			$rows    = $wpdb->query( $wpdb->prepare( "DELETE FROM `{$analytics}` WHERE wishlist_id IN (" . implode( ', ', array_fill( 0, count( $orphans ), '%d' ) ) . ')', $orphans ) ); // phpcs:ignore WordPress.DB
			if ( false === $rows ) {
				return $deleted;
			}
			$deleted += (int) $rows;
			$cursor   = max( $orphans );
			update_option( 'tinvwl_analytics_orphans_cursor', $cursor, false );
		}

		return $deleted;
	}

	/**
	 * Constructor
	 *
	 * @param array $wishlist Array wishlist.
	 * @param string $plugin_name Plugin name.
	 *
	 * @global wpdb $wpdb
	 */
	function __construct( $wishlist, $plugin_name = TINVWL_PREFIX ) {
		global $wpdb;

		$this->wishlist = (array) $wishlist;
		$this->_name    = $plugin_name;
		$this->table    = sprintf( '%s%s_%s', $wpdb->prefix, $this->_name, 'analytics' );
	}

	/**
	 * Get wishlist id
	 *
	 * @return int
	 */
	function wishlist_id() {
		if ( is_array( $this->wishlist ) && array_key_exists( 'ID', $this->wishlist ) ) {
			return $this->wishlist['ID'];
		}

		return 0;
	}

	/**
	 * Get author wishlist
	 *
	 * @return int
	 */
	function wishlist_author() {
		if ( is_array( $this->wishlist ) && array_key_exists( 'author', $this->wishlist ) ) {
			return $this->wishlist['author'];
		}

		return 0;
	}

	/**
	 * Get product info
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 *
	 * @return mixed
	 */
	private function product_data( $product_id, $variation_id = 0 ) {
		$product_id   = absint( $product_id );
		$variation_id = absint( $variation_id );

		if ( 'product_variation' == get_post_type( $product_id ) ) { // WPCS: loose comparison ok.
			$variation_id = $product_id;
			$product_id   = wp_get_post_parent_id( $variation_id );
		}

		$product_data = wc_get_product( $variation_id ? $variation_id : $product_id );

		if ( ! $product_data || 'trash' === $product_data->get_status() ) {
			return null;
		}

		return $product_data;
	}

	/**
	 * Add views analitycs
	 *
	 * @param integer $wishlist_id If exist wishlist object, you can put 0.
	 * @param boolean $author is author wislist.
	 *
	 */
	function view_products( $wishlist, $author = null ) {
		$wishlist_id = absint( is_array( $wishlist ) && isset( $wishlist['ID'] ) ? $wishlist['ID'] : 0 );
		if ( ! $wishlist_id || isset( self::$views[ $this->table ][ $wishlist_id ] ) ) {
			return false;
		}
		$products = TInvWL_Public_Wishlist_View::instance()->get_current_products_query();
		if ( empty( $products ) || ! is_array( $products ) ) {
			return false;
		}
		$rows = array();
		foreach ( $products as $product ) {
			$rows[ absint( $product['product_id'] ) . ':' . absint( $product['variation_id'] ) ] = array( absint( $product['product_id'] ), absint( $product['variation_id'] ) );
		}
		$type = $author ? 'author' : 'visite';
		if ( 'visite' === $type ) {
			$user = wp_get_current_user();
			if ( $user->exists() && (int) $this->wishlist_author() === (int) $user->ID ) {
				$type = 'author';
			}
		}
		/**
		 * Whether this page view is counted. By default bots, link previews, prefetches and HEAD requests
		 * are not, and a visitor with a WooCommerce session counts once per session and wishlist.
		 *
		 * @param bool   $count    Whether the view counts.
		 * @param array  $wishlist Wishlist.
		 * @param string $type     visite or author.
		 */
		if ( ! apply_filters( 'tinvwl_count_wishlist_view', self::countable_request(), $wishlist, $type ) || ! self::first_view_in_session( $wishlist_id ) ) {
			return false;
		}
		if ( ! self::$views ) {
			add_action( 'shutdown', array( __CLASS__, 'flush_views' ) );
		}
		self::$views[ $this->table ][ $wishlist_id ] = array( 'type' => $type, 'products' => $rows );

		return true;
	}

	/**
	 * Whether the current request looks like a person opening the page.
	 *
	 * @return bool
	 */
	private static function countable_request() {
		$server = wp_unslash( $_SERVER ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 'HEAD' === strtoupper( (string) ( $server['REQUEST_METHOD'] ?? 'GET' ) ) ) {
			return false;
		}
		foreach ( array( 'HTTP_SEC_PURPOSE', 'HTTP_PURPOSE', 'HTTP_X_PURPOSE', 'HTTP_X_MOZ' ) as $header ) {
			if ( isset( $server[ $header ] ) && preg_match( '/prefetch|prerender|preview/i', (string) $server[ $header ] ) ) {
				return false;
			}
		}
		$agent = trim( (string) ( $server['HTTP_USER_AGENT'] ?? '' ) );

		return '' !== $agent && ! preg_match( '/bot\b|bot\/|crawl|spider|slurp|archiver|facebookexternalhit|embedly|preview|headless|lighthouse|pingdom|uptime|monitor|curl\/|wget\/|python-|java\/|go-http-client|okhttp|httpclient|axios\/|node-fetch|scrapy|phantomjs/i', $agent );
	}

	/**
	 * With a WooCommerce session, the first view of a wishlist in that session is the only one counted.
	 * Visitors without a session are counted on every view.
	 *
	 * @param int $wishlist_id Wishlist ID.
	 *
	 * @return bool
	 */
	private static function first_view_in_session( $wishlist_id ) {
		$session = function_exists( 'WC' ) && WC() && isset( WC()->session ) ? WC()->session : null;
		if ( ! $session || ! is_callable( array( $session, 'has_session' ) ) || ! $session->has_session() ) {
			return true;
		}
		$viewed = (array) $session->get( 'tinvwl_viewed_wishlists', array() );
		if ( isset( $viewed[ $wishlist_id ] ) ) {
			return false;
		}
		$viewed[ $wishlist_id ] = 1;
		$session->set( 'tinvwl_viewed_wishlists', array_slice( $viewed, -100, null, true ) );

		return true;
	}

	/**
	 * Writes the views counted in this request with one multi-row upsert per table (runs on shutdown).
	 *
	 * @return int|false Affected rows.
	 */
	public static function flush_views() {
		global $wpdb;
		$views       = self::$views;
		self::$views = array();
		$result      = 0;
		foreach ( $views as $table => $wishlists ) {
			$values = array();
			foreach ( $wishlists as $wishlist_id => $view ) {
				$visite = 'visite' === $view['type'] ? 1 : 0;
				foreach ( $view['products'] as $ids ) {
					$values[] = $wpdb->prepare( '(%s, %d, %d, %d, %d, %d)', md5( $wishlist_id . '|' . $ids[0] . '|' . $ids[1] ), $wishlist_id, $ids[0], $ids[1], $visite, 1 - $visite );
				}
			}
			if ( ! $values ) {
				continue;
			}
			$rows = $wpdb->query( "INSERT INTO `{$table}` (`ID`,`wishlist_id`,`product_id`,`variation_id`,`visite`,`visite_author`) VALUES " . implode( ',', $values ) . ' ON DUPLICATE KEY UPDATE `visite` = `visite` + VALUES(`visite`), `visite_author` = `visite_author` + VALUES(`visite_author`)' ); // phpcs:ignore WordPress.DB
			$result = false === $rows || false === $result ? false : $result + $rows;
		}

		return $result;
	}

	/**
	 * Apply analytics actions
	 *
	 * @param string $type Type action.
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	private function _product( $type, $product_id, $variation_id = 0, $quantity = 1 ) {
		$wishlist_id = $this->wishlist_id();
		$quantity    = absint( $quantity );

		return $this->add( $type, $wishlist_id, $product_id, $variation_id, $quantity );
	}

	/**
	 * Add to wishlist product
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function added( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'added', $product_id, $variation_id, $quantity );
	}

	/**
	 * Add to cart product
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function cart_product( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'add_to_cart', $product_id, $variation_id, $quantity );
	}

	/**
	 * Bougt product
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function sell_product( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'sell', $product_id, $variation_id, $quantity );
	}

	/**
	 * Click to product page from wishlist
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function click_product_from_wl( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'click', $product_id, $variation_id, $quantity );
	}

	/**
	 * Click to product page from wishlist by author
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function click_author_product_from_wl( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'author_click', $product_id, $variation_id, $quantity );
	}

	/**
	 * Bought product from wishlist
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function sell_product_from_wl( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'wishlist', $product_id, $variation_id, $quantity );
	}

	/**
	 * Gifted product
	 *
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applyed product.
	 *
	 * @return boolean
	 */
	function gifted_product( $product_id, $variation_id = 0, $quantity = 1 ) {
		return $this->_product( 'gift', $product_id, $variation_id, $quantity );
	}

	/**
	 * Add action product
	 *
	 * @param string $type Action field.
	 * @param integer $wishlist_id If exist wishlist object, you can put 0.
	 * @param integer $product_id Product id.
	 * @param integer $variation_id Product variation id.
	 * @param integer $quantity Quantity applied actions.
	 *
	 * @return boolean
	 * @global wpdb $wpdb
	 */
	function add( $type = 'visite', $wishlist_id = 0, $product_id = 0, $variation_id = 0, $quantity = 1 ) {
		if ( ! in_array( $type, array(
			'added',
			'add_to_cart',
			'author',
			'author_click',
			'click',
			'gift',
			'visite',
			'wishlist',
		) ) ) { // @codingStandardsIgnoreLine WordPress.PHP.StrictInArray.MissingTrueStrict
			return false;
		}
		if ( empty( $wishlist_id ) ) {
			$wishlist_id = $this->wishlist_id();
		}
		if ( empty( $wishlist_id ) ) {
			return false;
		}

		$product_id   = ( is_array( $product_id ) ) ? $product_id : array( $product_id );
		$variation_id = ( is_array( $variation_id ) ) ? $variation_id : array( $variation_id );
		if ( empty( $product_id ) && ! empty( $variation_id ) ) {
			$ids = array();
			foreach ( $product_id as $key => $id ) {
				$product_data = $this->product_data( $id, $variation_id[ $key ] );
				if ( $product_data ) {
					$ids['product_id'][ $key ]   = $product_data->is_type( 'variation' ) ? $product_data->get_parent_id() : $product_data->get_id();
					$ids['variation_id'][ $key ] = $product_data->is_type( 'variation' ) ? $product_data->get_id() : 0;
				}
			}
			if ( empty( $ids ) ) {
				return false;
			}
			$product_id   = $ids['product_id'];
			$variation_id = $ids['variation_id'];
		}
		$data = array(
			'wishlist_id'  => $wishlist_id,
			'product_id'   => $product_id,
			'variation_id' => $variation_id,
		);

		foreach ( $product_id as $key => $id ) {
			$data['ID'][ $key ] = md5( implode( '|', array(
				'wishlist_id'  => $wishlist_id,
				'product_id'   => $id,
				'variation_id' => $variation_id[ $key ],
			) ) );
		}

		if ( 'visite' == $type ) { // WPCS: loose comparison ok.
			$user = wp_get_current_user();
			if ( $user->exists() ) {
				if ( $this->wishlist_author() == $user->ID ) { // WPCS: loose comparison ok.
					$type = 'author';
				}
			}
		}
		switch ( $type ) {
			case 'author':
				$data['visite_author'] = $quantity;
				break;
			case 'visite':
				$data['visite'] = $quantity;
				break;
			case 'author_click':
				$data['click_author'] = $quantity;
				break;
			case 'click':
				$data['click'] = $quantity;
				break;
			case 'add_to_cart':
				$data['cart'] = $quantity;
				break;
			case 'gift':
				$data['sell_as_gift'] = $quantity;
				break;
			case 'wishlist':
				$data['sell_of_wishlist'] = $quantity;
				break;
		}
		switch ( $type ) {
			case 'added':
			case 'author':
			case 'visite':
				break;
			default :
				if ( empty( $product_id ) ) {
					return false;
				}
		}
		$fields     = array();
		$values     = array();
		$duplicates = array();
		$first_index = array_key_first( $product_id );
		foreach ( array_keys( $product_id ) as $index ) {
			foreach ( $data as $key => $value ) {
				if ( $first_index === $index ) {
					$fields[] = $key;
					if ( in_array( $key, array(
						'cart',
						'sell_as_gift',
						'click_author',
						'click',
						'sell_of_wishlist',
						'visite',
						'visite_author',
						'added',
					) ) ) { // @codingStandardsIgnoreLine WordPress.PHP.StrictInArray.MissingTrueStrict
						$duplicates[] = sprintf( '`%s`=`%s`+%d', $key, $key, $value );
					}
				}

				if ( in_array( $key, array( 'product_id', 'variation_id', 'ID' ) ) ) {
					$values[ $index ][] = $value[ $index ];
				} else {
					$values[ $index ][] = $value;
				}
			}
		}

		$fields = '`' . implode( '`,`', $fields ) . '`';
		$data   = array();
		foreach ( $values as $value ) {
			$data[] = "('" . implode( "','", $value ) . "')";
		}
		$data       = implode( ",", $data );
		// An added wishlist item initializes analytics without changing existing event counters.
		$duplicates = $duplicates ? implode( ',', $duplicates ) : '`ID`=`ID`';

		global $wpdb;

		return $wpdb->query( "INSERT INTO `$this->table` ($fields) VALUES $data ON DUPLICATE KEY UPDATE $duplicates" ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
	}

	/**
	 * Get products
	 *
	 * @param array $data Request.
	 *
	 * @return array
	 * @global wpdb $wpdb
	 */
	function get( $data = array() ) {
		global $wpdb;

		$default = array(
			'count'    => 10,
			'field'    => null,
			'offset'   => 0,
			'order'    => 'ASC',
			'order_by' => 'visite',
			'external' => true,
			'sql'      => '',
		);

		foreach ( array_keys( $default ) as $_k ) {
			if ( array_key_exists( $_k, $data ) ) {
				$default[ $_k ] = $data[ $_k ];
				unset( $data[ $_k ] );
			}
		}

		$default['offset'] = absint( $default['offset'] );
		$default['count']  = absint( $default['count'] );
		//the order value is passed directly to the db so it needs to be protected against sql_injections
		$valid_order_values = array( 'ASC', 'DESC' );
		if ( ! in_array( strtoupper( $default['order'] ), $valid_order_values, true ) ) {
			$default['order'] = 'ASC';
		}

		if ( is_array( $default['field'] ) ) {
			$default['field'] = '`' . implode( '`,`', $default['field'] ) . '`';
		} elseif ( is_string( $default['field'] ) ) {
			$default['field'] = array( 'ID', $default['field'] );
			$default['field'] = '`' . implode( '`,`', $default['field'] ) . '`';
		} else {
			$default['field'] = '*';
		}
		$sql = "SELECT {$default[ 'field' ]} FROM `{$this->table}`";

		$where = '1';
		if ( ! empty( $data ) && is_array( $data ) ) {
			foreach ( $data as $f => $v ) {
				$s = is_array( $v ) ? ' IN ' : '=';
				if ( is_array( $v ) ) {
					foreach ( $v as $_f => $_v ) {
						$v[ $_f ] = $wpdb->prepare( '%s', $_v );
					}
					$v = implode( ',', $v );
					$v = "($v)";
				} else {
					$v = $wpdb->prepare( '%s', $v );
				}
				$data[ $f ] = sprintf( '`%s`%s%s', $f, $s, $v );
			}
			$where = implode( ' AND ', $data );
			$sql   .= ' WHERE ' . $where;
		}

		$sql .= sprintf( ' ORDER BY `%s` %s LIMIT %d,%d;', $default['order_by'], $default['order'], $default['offset'], $default['count'] );
		if ( ! empty( $default['sql'] ) ) {
			$replacer    = $replace = array();
			$replace[0]  = '{table}';
			$replacer[0] = $this->table;
			$replace[1]  = '{where}';
			$replacer[1] = $where;

			foreach ( $default as $key => $value ) {
				$i = count( $replace );

				$replace[ $i ]  = '{' . $key . '}';
				$replacer[ $i ] = $value;
			}

			$sql = str_replace( $replace, $replacer, $default['sql'] );
		}

		$products = $wpdb->get_results( $sql, ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.

		if ( empty( $products ) ) {
			return array();
		}
		if ( $default['external'] ) {
			foreach ( $products as $k => $product ) {
				$product_data = $this->product_data( $product['variation_id'], $product['product_id'] );
				if ( $product_data ) {
					$product['product_id']   = $product_data->is_type( 'variation' ) ? $product_data->get_parent_id() : $product_data->get_id();
					$product['variation_id'] = $product_data->is_type( 'variation' ) ? $product_data->get_id() : 0;
				}
				$product['data'] = $product_data;
				$products[ $k ]  = $product;
			}
		}

		return $products;
	}

	/**
	 * Get Analytics
	 *
	 * @param integer $wishlist_id If exist wishlist object, you can put 0.
	 *
	 * @return array
	 * @global wpdb $wpdb
	 */
	function get_wishlist( $wishlist_id = 0 ) {
		$wishlist_id = absint( $wishlist_id );
		if ( empty( $wishlist_id ) ) {
			$wishlist_id = $this->wishlist_id();
		}
		global $wpdb;

		if ( empty( $wishlist_id ) ) {
			$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`visite`, `visite_author` FROM `$this->table` WHERE `product_id`=%d AND `variation_id`=%d;", 0, 0 ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
		} else {
			$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`visite`, `visite_author` FROM `$this->table` WHERE `wishlist_id`=%d AND `product_id`=%d AND `variation_id`=%d;", $wishlist_id, 0, 0 ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
		}
		if ( empty( $analytics ) ) {
			return array();
		}
		foreach ( $analytics as $key => $analytic ) {
			foreach ( $analytic as $field => $value ) {
				$analytic[ $field ] = absint( $value );
			}
			$analytics[ $key ] = $analytic;
		}

		return $analytics;
	}

	/**
	 * Get Analytics Product
	 *
	 * @param int $wishlist_id If exist wishlist object, you can put 0.
	 * @param int $product_id Product id.
	 * @param int $variation_id Product variation id.
	 *
	 * @return array
	 * @global wpdb $wpdb
	 */
	function get_product( $wishlist_id = 0, $product_id = 0, $variation_id = 0 ) {

		$wishlist_id = absint( $wishlist_id );
		if ( empty( $wishlist_id ) ) {
			$wishlist_id = $this->wishlist_id();
		}
		$wishlist_id  = absint( $wishlist_id );
		$product_id   = absint( $product_id );
		$variation_id = absint( $variation_id );
		if ( ! empty( $product_id ) || ! empty( $variation_id ) ) {
			$product_data = $this->product_data( $product_id, $variation_id );
			if ( $product_data ) {
				$product_id   = $product_data->is_type( 'variation' ) ? $product_data->get_parent_id() : $product_data->get_id();
				$variation_id = $product_data->is_type( 'variation' ) ? $product_data->get_id() : 0;
			} else {
				$product_id   = 0;
				$variation_id = 0;
			}
		} else {
			$product_id   = 0;
			$variation_id = 0;
		}

		global $wpdb;
		$analytics = array();
		if ( empty( $product_id ) && empty( $variation_id ) ) {
			if ( empty( $wishlist_id ) ) {
				$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`product_id`,`variation_id`,`sell`, `sell_of_wishlist`, `sell_as_gift` FROM `$this->table` WHERE `product_id`<>%d AND `variation_id`<>%d;", 0, 0 ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
			} else {
				$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`product_id`,`variation_id`,`sell`, `sell_of_wishlist`, `sell_as_gift` FROM `$this->table` WHERE `wishlist_id`=%d AND `product_id`<>%d AND `variation_id`<>%d;", $wishlist_id, 0, 0 ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
			}
		} else {
			if ( empty( $wishlist_id ) ) {
				$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`product_id`,`variation_id`,`sell`, `sell_of_wishlist`, `sell_as_gift` FROM `$this->table` WHERE `product_id`=%d AND `variation_id`=%d;", $product_id, $variation_id ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
			} else {
				$analytics = $wpdb->get_results( $wpdb->prepare( "SELECT `wishlist_id`,`product_id`,`variation_id`,`sell`, `sell_of_wishlist`, `sell_as_gift` FROM `$this->table` WHERE `wishlist_id`=%d AND `product_id`=%d AND `variation_id`=%d;", $wishlist_id, $product_id, $variation_id ), ARRAY_A ); // WPCS: db call ok; no-cache ok; unprepared SQL ok.
			}
		}
		if ( empty( $analytics ) ) {
			return array();
		}

		foreach ( $analytics as $key => $analytic ) {
			foreach ( $analytic as $field => $value ) {
				$analytic[ $field ] = absint( $value );
			}
			$analytics[ $key ] = $analytic;
		}

		return $analytics;
	}
}
