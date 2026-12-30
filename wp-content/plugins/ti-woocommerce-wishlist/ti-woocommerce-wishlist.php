<?php
/**
 * TI WooCommerce Wishlist.
 * Plugin Name:       TI WooCommerce Wishlist
 * Plugin URI:        https://wordpress.org/plugins/ti-woocommerce-wishlist/
 * Description:       Wishlist functionality for your WooCommerce store.
 * Version:           2.15.1
 * Requires at least: 6.1
 * Tested up to: 7.2
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 7.1
 * WC tested up to: 11.3.2
 * Author:            TemplateInvaders
 * Author URI:        https://templateinvaders.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ti-woocommerce-wishlist
 * Domain Path:       /languages
 *
 * @package           TInvWishlist
 */

// If this file is called directly, abort.
defined('ABSPATH') || exit;

// Define constants.
defined('TINVWL_URL') || define('TINVWL_URL', plugins_url('/', __FILE__));
defined('TINVWL_PATH') || define('TINVWL_PATH', plugin_dir_path(__FILE__));
defined('TINVWL_PREFIX') || define('TINVWL_PREFIX', 'tinvwl');
defined('TINVWL_DOMAIN') || define('TINVWL_DOMAIN', 'ti-woocommerce-wishlist');
defined('TINVWL_FVERSION') || define('TINVWL_FVERSION', '2.15.1');
defined('TINVWL_LOAD_FREE') || define('TINVWL_LOAD_FREE', plugin_basename(__FILE__));
defined('TINVWL_NAME') || define('TINVWL_NAME', 'TI WooCommerce Wishlist');

if (!function_exists('tinv_array_merge')) {
	/**
	 * Function to merge arrays with replacement options
	 *
	 * @param array $array1 Array.
	 * @param array|null $_ Array.
	 *
	 * @return array
	 */
	function tinv_array_merge(array $array1, ?array $_ = null): array
	{
		$args = func_get_args();
		array_shift($args);
		foreach ($args as $array2) {
			if (is_array($array2)) {
				$array1 = array_merge($array1, $array2);
			}
		}

		return $array1;
	}
}

if (!function_exists('tinv_get_integration_defaults')) {
	/**
	 * Default state of every registered integration: enabled, as on the Integrations settings tab.
	 *
	 * Integrations register themselves while they load, so the list is read live instead of
	 * being frozen in a cached snapshot. A missing key therefore always means "enabled".
	 *
	 * @return array<string, bool>
	 */
	function tinv_get_integration_defaults(): array
	{
		global $tinvwl_integrations;

		$defaults = array();
		foreach ((array)$tinvwl_integrations as $slug => $settings) {
			$defaults[$slug] = true;
		}

		return (array)apply_filters('tinvwl_integration_defaults', $defaults);
	}
}

if (!function_exists('tinv_build_option_defaults')) {
	/**
	 * Builds the default settings of every category from the settings classes.
	 *
	 * Before `init` translations must not be loaded yet, so the plugin text domain is answered by a
	 * no-op translator while the defaults are collected (the strings stay untranslated and the result
	 * is not cached for the rest of the request).
	 *
	 * @return array
	 */
	function tinv_build_option_defaults(): array
	{
		static $building = false;

		$dir = TINVWL_PATH . 'admin/settings/';
		if ($building || !file_exists($dir) || !is_dir($dir)) {
			return array();
		}
		$building = true;

		global $l10n;
		$domain = TINVWL_DOMAIN;
		$guard = !did_action('init') && !isset($l10n[$domain]) && class_exists('NOOP_Translations');
		if ($guard) {
			$l10n[$domain] = new NOOP_Translations();
		}

		try {
			$files = array_filter(scandir($dir), static function ($file) {
				return preg_match('/\.class\.php$/i', $file);
			});

			$classFiles = array_map(static function ($value) {
				return preg_replace('/\.class\.php$/i', '', $value);
			}, $files);

			$defaults = array();

			foreach ($classFiles as $file) {
				$className = 'TInvWL_Admin_Settings_' . ucfirst($file);
				$classInstance = $className::instance(TINVWL_PREFIX, TINVWL_FVERSION);

				$classMethods = get_class_methods($classInstance);

				foreach ($classMethods as $method) {
					if (preg_match('/_data$/i', $method)) {
						$settings = $classInstance->get_defaults($classInstance->$method());
						$defaults = tinv_array_merge($defaults, $settings);
					}
				}
			}
		} finally {
			if ($guard && isset($l10n[$domain]) && $l10n[$domain] instanceof NOOP_Translations) {
				unset($l10n[$domain]);
			}
			$building = false;
		}

		// Integration defaults depend on the live registry and are never part of a snapshot.
		unset($defaults['integrations']);

		do_action('tinvwl_option_defaults_built', $defaults);

		return $defaults;
	}
}

if (!function_exists('tinv_get_option_defaults')) {
	/**
	 * Extracts default options from settings class.
	 *
	 * The defaults are collected once per request (they used to be rebuilt on every lookup of a
	 * missing option, about 60 times per request). Integration defaults always come from the live
	 * integration registry.
	 *
	 * @param string $category Name of the category settings.
	 * @param bool $refresh Rebuild instead of using the per-request copy.
	 *
	 * @return array Default settings for a given category or all settings.
	 */
	function tinv_get_option_defaults(string $category, bool $refresh = false): array
	{
		static $defaults = null;

		if ('integrations' === $category) {
			return tinv_get_integration_defaults();
		}

		if ($refresh) {
			$defaults = null;
		}

		$values = $defaults;
		if (null === $values) {
			$values = tinv_build_option_defaults();
			// Before init the strings are untranslated: keep them for this call only.
			if (did_action('init') && !empty($values)) {
				$defaults = $values;
			}
		}

		if ('all' === $category) {
			$values['integrations'] = tinv_get_integration_defaults();

			return $values;
		}

		return $values[$category] ?? [];
	}
}

if (!function_exists('tinv_store_integration_defaults')) {
	/**
	 * Saves every registered integration that is missing from the stored settings as enabled, once,
	 * so the settings page and later requests read a complete integrations option.
	 */
	function tinv_store_integration_defaults(): void
	{
		$name = TINVWL_PREFIX . '-integrations';
		$stored = get_option($name, array());
		$stored = is_array($stored) ? $stored : array();
		$missing = array_diff_key(tinv_get_integration_defaults(), $stored);
		if (!empty($missing)) {
			update_option($name, array_merge($stored, $missing));
		}
	}
}

if (!function_exists('activation_tinv_wishlist_free')) {
	/**
	 * Activation of the free edition.
	 *
	 * Each edition registers callbacks with its own name: the functions are shared otherwise and the
	 * edition loaded first would handle the other edition's activation and uninstall.
	 *
	 * @param bool $network_wide Network activation: sets up every site of the network.
	 */
	function activation_tinv_wishlist_free(bool $network_wide = false): void
	{
		// The premium edition is loaded in this request, so its classes would run instead. It switches
		// the free edition off again on the next admin page view.
		if (defined('TINVWL_LOAD_PREMIUM')) {
			return;
		}
		if (dependency_tinv_wishlist(false)) {
			/**
			 * Filters how many sites a network activation sets up at once. The others are set up on
			 * their first request.
			 *
			 * @param int $limit Number of sites (0: all).
			 */
			$limit = (int) apply_filters('tinvwl_network_activation_limit', 100);
			TInvWL_Multisite::run(static function () {
				TInvWL_Activator::activate();
				TInvWL_Multisite::flush_rewrite_rules();
			}, $network_wide, $limit, get_current_network_id());
		}
	}
}

if (!function_exists('deactivation_tinv_wishlist_free')) {
	/**
	 * Deactivation of the free edition: removes its scheduled events.
	 *
	 * The plugin schedules them again when it runs (cart debits on every request, the guest wishlist
	 * cleanup on admin requests).
	 *
	 * @param bool $network_wide Network deactivation: cleans up every site of the network.
	 */
	function deactivation_tinv_wishlist_free(bool $network_wide = false): void
	{
		TInvWL_Multisite::run(static function () {
			TInvWL_Multisite::flush_rewrite_rules();

			// Restart the notice postponement cycle on reactivation.
			wp_clear_scheduled_hook('tinvwl_disable_notifications_event');
			delete_option('tinvwl_notifications_postponed');

			// The other events are shared with the premium edition: keep them where it takes over.
			$premium = TInvWL_Multisite::is_switched() ? TInvWL_Multisite::is_active('ti-woocommerce-wishlist-premium.php') : defined('TINVWL_LOAD_PREMIUM');
			$hooks = $premium ? array() : array(
				'tinvwl_remove_without_author_wishlist',
				'tinvwl_remove_without_author_wishlist_batch',
				'tinvwl_schema_repair',
				'tinvwl_cart_debits',
				'tinvwl_cart_debit_retry',
				'tinvwl_flush_rewrite_rules',
			);

			/**
			 * Filters the scheduled events (without arguments) removed when the plugin is deactivated.
			 *
			 * @param string[] $hooks Cron hook names.
			 */
			foreach ((array) apply_filters('tinvwl_deactivation_scheduled_hooks', $hooks) as $hook) {
				wp_clear_scheduled_hook($hook);
			}
		}, $network_wide, 0, get_current_network_id());
	}
}

if (!function_exists('uninstall_tinv_wishlist_free')) {
	/**
	 * Uninstall of the free edition, on every site of a multisite network. Data shared with an active
	 * premium edition is kept.
	 */
	function uninstall_tinv_wishlist_free(): void
	{
		if (!defined('TINVWL_LOAD_PREMIUM')) {

			require_once TINVWL_PATH . 'tinv-wishlists-function.php';

			TInvWL_Multisite::run(static function () {
				if (TInvWL_Multisite::is_switched() && TInvWL_Multisite::is_active('ti-woocommerce-wishlist-premium.php')) {
					return;
				}
				if (tinv_get_option('uninstall', 'delete_data')) {
					TInvWL_Activator::uninstall();
				}
				TInvWL_Multisite::flush_rewrite_rules();
				wp_clear_scheduled_hook('tinvwl_remove_without_author_wishlist');
				wp_clear_scheduled_hook('tinvwl_remove_without_author_wishlist_batch');
			}, is_multisite());
		}
	}
}

if (!function_exists('activation_tinv_wishlist')) {
	/**
	 * Activation plugin.
	 *
	 * @deprecated 2.15.0 Use activation_tinv_wishlist_free().
	 */
	function activation_tinv_wishlist(): void
	{
		activation_tinv_wishlist_free();
	}
}

if (!function_exists('deactivation_tinv_wishlist')) {
	/**
	 * Deactivation plugin.
	 *
	 * @deprecated 2.15.0 Use deactivation_tinv_wishlist_free().
	 */
	function deactivation_tinv_wishlist(): void
	{
		deactivation_tinv_wishlist_free();
	}
}

if (!function_exists('uninstall_tinv_wishlist')) {
	/**
	 * Uninstall plugin.
	 *
	 * @deprecated 2.15.0 WordPress stores the uninstall callback name, so sites that did not load the
	 *             plugin since the update still call this one: it runs the uninstall of the edition
	 *             being removed.
	 */
	function uninstall_tinv_wishlist(): void
	{
		if (defined('TINVWL_LOAD_PREMIUM') && doing_action('uninstall_' . TINVWL_LOAD_PREMIUM) && function_exists('uninstall_tinv_wishlist_premium')) {
			uninstall_tinv_wishlist_premium();
		} else {
			uninstall_tinv_wishlist_free();
		}
	}
}

if (!function_exists('tinvwl_autoload_file')) {
	/**
	 * File of a plugin class: TInvWL_Foo_Bar is foo/bar.class.php or foo/bar.helper.php, in the plugin
	 * root or in includes/.
	 *
	 * @param string $class Class name.
	 *
	 * @return string Absolute path, or an empty string.
	 */
	function tinvwl_autoload_file(string $class): string
	{
		static $missing = array();

		$parts = explode('_', $class);
		if ('TInvWL' !== array_shift($parts) || isset($missing[$class])) {
			return '';
		}
		if (empty($parts)) {
			$parts = array('TInvWL');
		}
		$path = strtolower(implode(DIRECTORY_SEPARATOR, $parts));
		// Admin and public classes live in the plugin root, the others in includes/: look there first.
		$roots = 1 < count($parts) && in_array(strtolower($parts[0]), array('admin', 'public'), true)
			? array('', 'includes' . DIRECTORY_SEPARATOR)
			: array('includes' . DIRECTORY_SEPARATOR, '');
		foreach ($roots as $root) {
			foreach (array('.class.php', '.helper.php') as $suffix) {
				$file = TINVWL_PATH . $root . $path . $suffix;
				if (is_file($file)) {
					return $file;
				}
			}
		}
		$missing[$class] = true;

		return '';
	}
}

if (function_exists('spl_autoload_register') && !function_exists('autoload_tinv_wishlist')) {
	/**
	 * Autoloader of the plugin classes.
	 *
	 * @param string $_class Required class name.
	 *
	 * @return boolean Whether the class was loaded.
	 */
	function autoload_tinv_wishlist(string $_class): bool
	{
		$file = tinvwl_autoload_file($_class);
		if ('' === $file) {
			return false;
		}
		require_once $file;

		return class_exists($_class, false) || interface_exists($_class, false) || trait_exists($_class, false);
	}

	spl_autoload_register('autoload_tinv_wishlist');
}

if (!function_exists('tinvwl_vendor_loaded')) {
	/**
	 * Loads the bundled Composer libraries once.
	 *
	 * @return boolean False when vendor/autoload.php is missing (an incomplete plugin package).
	 */
	function tinvwl_vendor_loaded(): bool
	{
		static $loaded = null;
		if (null === $loaded) {
			$file = TINVWL_PATH . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
			$loaded = is_readable($file) && false !== (require_once $file);
		}

		return $loaded;
	}
}

if (!function_exists('tinvwl_vendor_missing_notice')) {
	/**
	 * Admin notice shown instead of running the plugin when its libraries are missing.
	 */
	function tinvwl_vendor_missing_notice(): void
	{
		if (!current_user_can('activate_plugins')) {
			return;
		}
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html(sprintf(
				/* translators: %s: plugin name */
				__('%s is not running: its vendor folder is missing. Please reinstall the plugin from a complete package.', 'ti-woocommerce-wishlist'),
				'TI WooCommerce Wishlist'
			))
		);
	}
}

tinvwl_vendor_loaded();

if (!function_exists('dependency_tinv_wishlist')) {
	/**
	 * Dependency plugin
	 *
	 * @param boolean $run For run hooks dependency or return error message.
	 *
	 * @return boolean
	 */
	function dependency_tinv_wishlist(bool $run = true): bool
	{
		$ext = new TInvWL_PluginExtend(null, __FILE__, TINVWL_PREFIX);
		$ext->set_dependency('woocommerce/woocommerce.php', 'WooCommerce')->need();

		if ($run) {
			$ext->run();
		}

		return $ext->status_dependency();
	}
}

if (!function_exists('run_tinv_wishlist')) {
	/**
	 * Run plugin
	 */
	function run_tinv_wishlist(): void
	{
		global $tinvwl_integrations;
		$tinvwl_integrations = [];

		require_once TINVWL_PATH . 'tinv-wishlists-function.php';

		if (defined('TINVWL_LOAD_PREMIUM') && defined('TINVWL_LOAD_FREE')) {
			// Both editions are active: neither runs until the free edition is switched off.
			$redirect = tinv_wishlist_switch_edition(plugin_basename(__FILE__));
			if ($redirect) {
				wp_safe_redirect($redirect);
				exit;
			}

			return;
		}

		if (!tinvwl_vendor_loaded()) {
			add_action('admin_notices', 'tinvwl_vendor_missing_notice');

			return;
		}

		TInvWL_Multisite::init(plugin_basename(__FILE__));

		add_action('init', function () {
			foreach (glob(TINVWL_PATH . 'integrations' . DIRECTORY_SEPARATOR . '*.php') as $file) {
				require_once $file;
			}
		}, 1);
		add_action('admin_init', 'tinv_store_integration_defaults');

		if (dependency_tinv_wishlist()) {
			// Register TI triggers before AutomateWoo caches its registry during WooCommerce init.
			require_once TINVWL_PATH . 'integrations/automatewoo.php';
			$plugin = new TInvWL();
			$plugin->run();
		}
	}
}

add_action('before_woocommerce_init', function () {
	if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('custom_order_tables', __FILE__, true);
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility('product_block_editor', __FILE__, true);
	}
});

register_activation_hook(__FILE__, 'activation_tinv_wishlist_free');
register_deactivation_hook(__FILE__, 'deactivation_tinv_wishlist_free');
register_uninstall_hook(__FILE__, 'uninstall_tinv_wishlist_free');
add_action('plugins_loaded', 'run_tinv_wishlist', 20);
