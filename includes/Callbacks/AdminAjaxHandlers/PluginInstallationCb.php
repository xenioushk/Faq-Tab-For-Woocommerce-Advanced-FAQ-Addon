<?php
namespace FTFWCWP\Callbacks\AdminAjaxHandlers;

use FTFWCWP\Traits\PluginInstallationTraits;

/**
 * Class for plugin installation callback.
 *
 * @package FTFWCWP
 */
class PluginInstallationCb {

	use PluginInstallationTraits;

	/**
	 * Save the installation data.
	 */
	public function save() {

		// Default.
		$data = [
			'status' => 0,
		];

		if ( ! current_user_can( 'manage_options' ) ) {
			echo wp_json_encode( $data );
			wp_die();
		}

		check_ajax_referer( 'baf_ftfwc_installation_counter', 'nonce' );

		$api_url     = $this->bwl_api_url();
		$site_url    = get_site_url();
		$product_id  = FTFWCWP_PRODUCT_ID;
		$ip          = isset( $_SERVER['REMOTE_ADDR'] )
			? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
			: '';
		$ver         = FTFWCWP_PLUGIN_VERSION;
		$request_url = add_query_arg(
			[
				'product_id' => $product_id,
				'site'       => $site_url,
				'referer'    => $ip,
				'ver'        => $ver,
			],
			$api_url . 'wp-json/bwlapi/v1/installation/count'
		);

		$output = wp_remote_get( $request_url );

		if ( is_array( $output ) && ! is_wp_error( $output ) && wp_remote_retrieve_response_code( $output ) === 200 ) {

			$data = wp_remote_retrieve_body( $output ); // Get the response body.

			$output_decode = json_decode( $data, true );

			if ( isset( $output_decode['status'] ) && (int) $output_decode['status'] !== 0 ) {

				update_option( FTFWCWP_PRODUCT_INSTALLATION_TAG, 1 ); // change the tag

				$data = [
					'status' => $output_decode['status'],
					'msg'    => $output_decode['msg'],
				];
			}
		} elseif ( is_wp_error( $output ) ) {
				// Handle WP_Error case.
				$error_message = $output->get_error_message();
				$data          = [
					'msg' => $error_message,
				];
		} else {
			// Handle non-200 status codes.
			$status_code = wp_remote_retrieve_response_code( $output );

			$data = [
				'msg' => "Request failed with status code: $status_code",
			];
		}

		echo wp_json_encode( $data );

		wp_die();
	}
}
