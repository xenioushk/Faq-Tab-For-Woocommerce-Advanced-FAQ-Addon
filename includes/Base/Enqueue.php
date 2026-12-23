<?php
namespace FTFWCWP\Base;

use FTFWCWP\Helpers\PluginConstants;

/**
 * Class for registering the plugin scripts and styles.
 *
 * @package FTFWCWP
 */
class Enqueue {

	/**
	 * Frontend script slug.
	 *
	 * @var string $frontend_script_slug
	 */
	private $frontend_script_slug;

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Frontend script slug.
		// This is required to hook the loclization texts.
		$this->frontend_script_slug = 'baf-faqtfw-frontend';
	}

	/**
	 * Register the plugin scripts and styles loading actions.
	 */
	public function register() {

		// Enqueue scripts and styles.
		add_action( 'wp_enqueue_scripts', [ $this, 'get_the_styles' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'get_the_scripts' ] );
	}

	/**
	 * Load the plugin styles.
	 */
	public function get_the_styles() {
		if ( ! $this->is_faq_product_page() ) {
			return;
		}

		wp_enqueue_style(
            $this->frontend_script_slug,
            FTFWCWP_PLUGIN_STYLES_ASSETS_DIR . 'frontend.css',
            [],
            FTFWCWP_PLUGIN_VERSION
		);
	}

	/**
	 * Load the plugin scripts.
	 */
	public function get_the_scripts() {
		if ( ! $this->is_faq_product_page() ) {
			return;
		}

		// Register JS
		wp_enqueue_script(
            $this->frontend_script_slug,
            FTFWCWP_PLUGIN_SCRIPTS_ASSETS_DIR . 'frontend.js',
            [ 'jquery' ],
            FTFWCWP_PLUGIN_VERSION,
            true
		);

		// Load frontend variables used by the JS files.
		$this->get_the_localization_texts();
	}

	/**
	 * Load the localization texts.
	 */
	private function get_the_localization_texts() {

		// Localize scripts.
		// Frontend.
		// Access data: BafFtfwcData.version

		$show_faq_counter = PluginConstants::$addon_options['faqftw_faq_counter'] ?? 1;

		wp_localize_script(
            $this->frontend_script_slug,
            'BafFtfwcData',
            [
				'version'            => FTFWCWP_PLUGIN_VERSION,
				'faqftw_faq_counter' => $show_faq_counter,
			]
		);
	}

	/**
	 * Check whether the current product has a visible FAQ tab.
	 *
	 * @return bool
	 */
	private function is_faq_product_page() {
		if ( ! is_singular( 'product' ) ) {
			return false;
		}

		$product_id = get_queried_object_id();
		$faq_ids    = get_post_meta( $product_id, 'faqftw_faq_post_ids', false );
		$tab_hidden = (int) get_post_meta( $product_id, 'baf_woo_tab_hide_status', true );

		if ( 1 === count( $faq_ids ) && is_array( $faq_ids[0] ) ) {
			$faq_ids = $faq_ids[0];
		}

		$faq_ids = array_filter( array_map( 'absint', $faq_ids ) );

		return ! empty( $faq_ids ) && 1 !== $tab_hidden;
	}
}
