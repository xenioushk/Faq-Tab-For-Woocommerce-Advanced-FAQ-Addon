<?php
namespace FTFWCWP\Callbacks\Actions\Admin;

/**
 * Class for registering the atfc tab callabck.
 *
 * @package FTFWCWP
 * @since: 1.0.0
 * @author: Mahbub Alam Khan
 */
class QuickEditSaveCb {

	/**
	 * Save data.
     *
	 * @param id     $post_id post id.
	 * @param object $post post.
	 *
	 * @return mixed
	 */
	public function save_data( $post_id, $post ) {

		// pointless if $_POST is empty (this happens on bulk edit)
		if ( empty( $_POST ) ) {
				return $post_id;
		}

		$nonce = isset( $_POST['_inline_edit'] )
			? sanitize_text_field( wp_unslash( $_POST['_inline_edit'] ) )
			: '';

		if ( '' === $nonce || ! wp_verify_nonce( $nonce, 'inlineeditnonce' ) ) {
				return $post_id;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return $post_id;
		}

		// don't save for autosave
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
				return $post_id;
		}

		// dont save for revisions
		if ( isset( $post->post_type ) && 'revision' === $post->post_type ) {
				return $post_id;
		}

		switch ( $post->post_type ) {

			case $post->post_type:
				/**
				 * Because this action is run in several places, checking for the array key
				 * keeps WordPress from editing data that wasn't in the form, i.e. if you had
				 * this post meta on your "Quick Edit" but didn't have it on the "Edit Post" screen.
				 */
				$custom_fields = [ 'baf_woo_tab_hide_status' ];

				foreach ( $custom_fields as $field ) {

					if ( isset( $_POST[ $field ] ) ) {
						$value = sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
						update_post_meta( $post_id, $field, $value );
					}
				}

                break;
		}
	}
}
