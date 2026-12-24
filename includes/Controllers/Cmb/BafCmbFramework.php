<?php
namespace FTFWCWP\Controllers\Cmb;

/**
 * Class for Initialize plugin custom meta box.
 *
 * @since: 1.1.0
 * @package FTFWCWP
 */
class BafCmbFramework {

    /**
     * Custom fields data.
     *
     * @var array
     */
    public $custom_fields = [];

    /**
     * Constructor.
     *
     * @param array $custom_fields Custom fields data.
     */
    public function __construct( $custom_fields ) {

        $this->custom_fields = $custom_fields; // Set custom field data as global value.

        add_action( 'add_meta_boxes', [ $this, 'register_metaboxes' ] );
        add_action( 'save_post_product', [ $this, 'save_cmb_data' ] );
    }

    /**
     * Register the meta boxes.
     *
     * @return void
     */
    public function register_metaboxes() {

        $fields = $this->custom_fields;

        add_meta_box(
            $fields['meta_box_id'],
            $fields['meta_box_heading'],
            [ $this, 'show_meta_box' ],
            $fields['post_type'],
            $fields['context'],
            $fields['priority']
        );
    }

	/**
	 * Render the product FAQ meta box.
	 *
	 * @param \WP_Post $post Current product post.
	 * @return void
	 */
	public function show_meta_box( $post ) {

        $bwl_cmb_custom_fields = $this->custom_fields;
		wp_nonce_field( 'ftfwc_save_product_faqs', 'ftfwc_product_faqs_nonce' );

        foreach ( $bwl_cmb_custom_fields['fields'] as $custom_field ) :

            $field_value = get_post_meta( $post->ID, $custom_field['id'], true );
			?>

			<?php if ( 'text' === $custom_field['type'] ) : ?>

<p class="bwl_cmb_row">
    <label for="<?php echo esc_attr( $custom_field['id'] ); ?>">
				<?php echo esc_html( $custom_field['title'] ); ?>
    </label>
    <input type="<?php echo esc_attr( $custom_field['type'] ); ?>"
    id="<?php echo esc_attr( $custom_field['id'] ); ?>"
    name="<?php echo esc_attr( $custom_field['name'] ); ?>"
    class="<?php echo esc_attr( $custom_field['class'] ); ?>"
    value="<?php echo esc_attr( $field_value ); ?>" />
</p>

			<?php endif; ?>

			<?php if ( 'select' === $custom_field['type'] ) : ?>

				<?php
                $values = get_post_custom( $post->ID );

				$selected = isset( $values[ $custom_field['name'] ] )
					? esc_attr( $values[ $custom_field['name'] ][0] )
					: $custom_field['default_value'];
				?>

<p class="bwl_cmb_row">
    <label for="<?php echo esc_attr( $custom_field['id'] ); ?>">
				<?php echo esc_html( $custom_field['title'] ); ?>
    </label>
    <select name="<?php echo esc_attr( $custom_field['name'] ); ?>"
        id="<?php echo esc_attr( $custom_field['id'] ); ?>">

    <option value="" selected="selected">- Select -</option>

				<?php foreach ( $custom_field['value'] as $key => $value ) : ?>
    <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $selected, $key ); ?>>
					<?php echo esc_html( $value ); ?>
    </option>
    <?php endforeach; ?>

    </select>

				<?php if ( isset( $custom_field['desc'] ) && '' !== $custom_field['desc'] ) { ?>
    <i><?php echo esc_html( $custom_field['desc'] ); ?></i>
    <?php } ?>
</p>

			<?php endif; ?>

			<?php if ( 'repeatable_select' === $custom_field['type'] ) : ?>

<p class="bwl_cmb_row bwl_cmb_db">
    <label for="<?php echo esc_attr( $custom_field['id'] ); ?>">
				<?php echo esc_html( $custom_field['title'] ); ?>:
    </label>

				<?php if ( isset( $custom_field['desc'] ) && '' !== $custom_field['desc'] ) : ?>
    <small class="small-text"><?php echo esc_html( $custom_field['desc'] ); ?></small>
    <?php endif; ?>
</p>
<textarea id="bwl_cmb_data_set"
    style="display: none;"><?php echo esc_textarea( wp_json_encode( $custom_field['default_value'] ) ); ?></textarea>

<ul class="bwl_cmb_repeat_field_container">

				<?php
                    $i             = 0;
                    $saved_faq_ids = get_post_meta( $post->ID, $custom_field['id'], false );
                    $field_value   = apply_filters(
						'filter_baftfwc_content_data',
						$saved_faq_ids
					);

				if ( ! empty( $field_value ) && is_array( $field_value ) ) {

					foreach ( $field_value as $db_save_key => $db_save_value ) {

						// Find Current Selected Field.
						?>

    <li class="bwl_cmb_repeat_row" data-row_count="<?php echo esc_attr( $i ); ?>">

						<?php
						if ( ! empty( $custom_field['label_text'] ) ) {
							echo '<span class="label">' . esc_html( $custom_field['label_text'] ) . '</span>';
						}
						?>

    <select class="baf-faq-searchable" id="<?php echo esc_attr( $custom_field['id'] . '_' . $i ); ?>"
        name="<?php echo esc_attr( $custom_field['name'] . '[' . $i . ']' ); ?>">

        <option value="" selected="selected"><?php esc_html_e( '- Select -', 'baf-faqtfw' ); ?></option>

						<?php foreach ( $custom_field['default_value'] as $default_key => $default_value ) : ?>
        <option value="<?php echo esc_attr( $default_key ); ?>"
							<?php selected( $db_save_value, $default_key ); ?>><?php echo esc_html( $default_value ); ?>
        </option>
        <?php endforeach; ?>

    </select>

    <a class="delete_row"
        title="<?php esc_attr_e( 'Delete', 'baf-faqtfw' ); ?>"
        aria-label="<?php esc_attr_e( 'Delete', 'baf-faqtfw' ); ?>">&times;</a>
    </li>

						<?php
						++$i;
					}
				}
				?>
</ul>

<input id="add_new_row" type="button" class="button" value="<?php echo esc_attr( $custom_field['btn_text'] ); ?>"
    data-delete_text="<?php esc_html_e( 'Delete', 'baf-faqtfw' ); ?>"
    data-confirm-delete="<?php esc_attr_e( 'Are you sure you want to remove this FAQ item?', 'baf-faqtfw' ); ?>"
    data-duplicate-message="<?php esc_attr_e( 'This FAQ is already selected.', 'baf-faqtfw' ); ?>"
    data-upload_text="<?php esc_html_e( 'Upload', 'baf-faqtfw' ); ?>"
    data-field_type="<?php echo esc_attr( $custom_field['type'] ); ?>"
    data-field_name="<?php echo esc_attr( $custom_field['name'] ); ?>"
    data-label_text="<?php echo esc_attr( $custom_field['label_text'] ); ?>">


			<?php endif; ?>

			<?php
        endforeach;
    }

	/**
	 * Save product FAQ meta box data.
	 *
	 * @param int $id Product post ID.
	 * @return void
	 */
	public function save_cmb_data( $id ) {

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! isset( $_POST['ftfwc_product_faqs_nonce'] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['ftfwc_product_faqs_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'ftfwc_save_product_faqs' ) || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		$custom_fields        = $this->custom_fields['fields'];
		$excluded_fields      = [ 'faqftw_faq_post_ids' ];
		$raw_selected_faq_ids = isset( $_POST['faqftw_faq_post_ids'] ) && is_array( $_POST['faqftw_faq_post_ids'] )
			? array_map( 'absint', wp_unslash( $_POST['faqftw_faq_post_ids'] ) )
			: [];

		foreach ( $custom_fields as $custom_field ) {
			$field_name = $custom_field['name'];
			if ( isset( $_POST[ $field_name ] ) && ! in_array( $field_name, $excluded_fields, true ) ) {
				$value = sanitize_text_field( (string) wp_unslash( $_POST[ $field_name ] ) );
				update_post_meta( $id, $field_name, $value );
			}
		}

		if ( ! empty( $raw_selected_faq_ids ) ) {
			$previous_faq_meta = get_post_meta( $id, 'faqftw_faq_post_ids', false );
			if ( count( $previous_faq_meta ) > 1 ) {
				delete_post_meta( $id, 'faqftw_faq_post_ids' );
			}

			$faq_post_ids = array_values( array_unique( array_filter( $raw_selected_faq_ids ) ) );
			update_post_meta( $id, 'faqftw_faq_post_ids', $faq_post_ids );
		} elseif ( isset( $_POST['action'] ) && 'inline-save' !== sanitize_key( wp_unslash( $_POST['action'] ) ) ) {
			delete_post_meta( $id, 'faqftw_faq_post_ids' );
		}
    }
}
