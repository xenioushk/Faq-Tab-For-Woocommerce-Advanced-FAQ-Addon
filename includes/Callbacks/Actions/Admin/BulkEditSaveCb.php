<?php
namespace FTFWCWP\Callbacks\Actions\Admin;

/**
 * Class for registering the bulk edit save callback.
 *
 * @package FTFWCWP
 * @since: 1.0.0
 * @author: Mahbub Alam Khan
 */
class BulkEditSaveCb {

	/**
	 * Save data.
	 *
	 * @return mixed
	 */
	public function save_data() {
		check_ajax_referer( 'ftfwc_bulk_edit', 'nonce' );

		$post_ids   = isset( $_POST['post_ids'] ) && is_array( $_POST['post_ids'] )
			? array_filter( array_map( 'absint', wp_unslash( $_POST['post_ids'] ) ) )
			: [];
		$visibility = isset( $_POST['baf_woo_tab_hide_status'] )
			? sanitize_text_field( wp_unslash( $_POST['baf_woo_tab_hide_status'] ) )
			: '';

		if ( '' === $visibility || ! in_array( $visibility, [ '1', '2' ], true ) ) {
			return;
		}

		foreach ( $post_ids as $post_id ) {
			if ( ! current_user_can( 'edit_post', $post_id ) ) {
				continue;
			}

			$value = '1' === $visibility ? 1 : '';
			update_post_meta( $post_id, 'baf_woo_tab_hide_status', $value );
		}
	}
}
