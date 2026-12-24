<?php
namespace FTFWCWP\Helpers;

/**
 * Class for plugin dependency manager.
 *
 * @package FTFWCWP
 */
class DependencyManager {

	/**
	 * Allowed themes.
	 *
	 * @var array
	 */
	public static $allowed_themes = [];

	/**
	 * Plugin parent BAF URL.
	 *
	 * @var string
	 */
	public static $baf_url;
	/**
	 * Plugin parent BAF license URL.
	 *
	 * @var string
	 */
	public static $baf_license_url;

	/**
     * Plugin parent WooCommerce URL.
     *
     * @var string
     */
	public static $woocommerce_url;

	/**
	 * Plugin addon title.
	 *
	 * @var string
	 */
	public static $addon_title;

	/**
	 * Register the plugin constants.
	 */
	public static function register() {
		self::set_dependency_constants();
		self::set_urls();
	}

	/**
	 * Set the plugin dependency URLs.
	 */
	private static function set_urls() {
		self::$baf_url  = '<strong><a href="https://1.envato.market/baf-wp" target="_blank">';
		self::$baf_url .= 'BWL Advanced FAQ Manager</a></strong>';

		$license_url            = admin_url( 'edit.php?post_type=bwl_advanced_faq&page=baf-license' );
		self::$baf_license_url  = '<strong><a href="' . esc_url( $license_url ) . '">';
		self::$baf_license_url .= 'BWL Advanced FAQ Manager license</a></strong>';

		self::$addon_title  = '<strong>';
		self::$addon_title .= 'FAQ Tab For WooCommerce For BWL Advanced FAQ Manager</strong>';

		self::$woocommerce_url  = '<strong><a href="';
		self::$woocommerce_url .= 'https://downloads.wordpress.org/plugin/woocommerce.zip"';
		self::$woocommerce_url .= ' target="_blank">WooCommerce</a></strong>';
	}

	/**
	 * Set the plugin dependency constants.
	 */
	private static function set_dependency_constants() {
		define( 'FTFWCWP_MIN_BAF_VERSION', '3.0.0' );
		define( 'FTFWCWP_MIN_PHP_VERSION', '8.2' );
	}

	/**
	 * Check the minimum version requirement status.
	 *
	 * @return int
	 */
	public static function check_minimum_version_requirement_status() {
		// This is super important to check if the get_plugin_data function is already loaded or not.
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$plugin_data = get_plugin_data( WP_PLUGIN_DIR . '/bwl-advanced-faq-manager/bwl_advanced_faq_manager.php' );

		if ( ! defined( 'BAF_CURRENT_PLUGIN_VERSION' ) ) {
			define( 'BAF_CURRENT_PLUGIN_VERSION', $plugin_data['Version'] );
		}

		return ( version_compare( BAF_CURRENT_PLUGIN_VERSION, FTFWCWP_MIN_BAF_VERSION, '>=' ) );
	}

	/**
	 * Set the product activation constants.
     *
	 * @return bool
	 */
	public static function get_product_activation_status() {

		return intval( get_option( 'baf_purchase_verified' ) );

	}

	/**
     * Function to handle the minimum version of parent plugin notice.
     *
     * @return void
     */
	public static function notice_min_version_main_plugin() {

		$message = sprintf(
				// translators: 1: Plugin name, 2: Addon title, 3: Current version, 4: Minimum required version
            esc_html__( 'The %2$s requires %1$s %4$s or higher. You are using %3$s', 'baf-faqtfw' ),
            self::$baf_url,
            self::$addon_title,
            BAF_CURRENT_PLUGIN_VERSION,
            FTFWCWP_MIN_BAF_VERSION
        );

		printf( '<div class="notice notice-error"><p>⚠️ %1$s</p></div>', $message ); // phpcs:ignore
	}

	/**
     * Function to handle the missing plugin notice.
     *
     * @return void
     */
	public static function notice_missing_main_plugin() {

		$message = sprintf(
						// translators: 1: Plugin name, 2: Addon title
            esc_html__( 'Please install and activate the %1$s plugin to use %2$s.', 'baf-faqtfw' ),
            self::$baf_url,
            self::$addon_title
		);

	printf( '<div class="notice notice-error"><p>⚠️ %1$s</p></div>', $message ); // phpcs:ignore
	}

	/**
     * Function to handle the missing woocommerce plugin notice.
     *
     * @return void
     */
	public static function notice_missing_woocommerce_plugin() {

		$message = sprintf(
						// translators: 1: Plugin name, 2: Addon title
            esc_html__( 'Please install and activate the %1$s plugin to use %2$s.', 'baf-faqtfw' ),
            self::$woocommerce_url,
            self::$addon_title
		);

		printf( '<div class="notice notice-error"><p>⚠️ %1$s</p></div>', $message ); // phpcs:ignore
	}

	/**
     * Function to handle the purchase verification notice.
     *
     * @return void
     */
	public static function notice_missing_purchase_verification() {

		$message = sprintf(
						// translators: 1: Plugin activation link, 2: Addon title
            esc_html__( 'Please Activate the %1$s to use the %2$s.', 'baf-faqtfw' ),
            self::$baf_license_url,
            self::$addon_title
		);

		printf( '<div class="notice notice-error"><p>🔑 %1$s</p></div>', $message ); // phpcs:ignore
	}
}
