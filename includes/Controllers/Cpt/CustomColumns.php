<?php
namespace FTFWCWP\Controllers\Cpt;

/**
 * Custom Columns
 *
 * @package FTFWCWP
 */
class CustomColumns {

	/**
     * Register the column filters.
     */
	public function register() {
		add_action( 'admin_init', [ $this, 'initialize' ] );
	}

    /**
     * Initialize column actions.
     */
	public function initialize() {
		add_filter( 'manage_product_posts_columns', [ $this, 'columns_header' ] );
		add_action( 'manage_product_posts_custom_column', [ $this, 'columns_content' ] );
	}

    /**
     * Add custom columns to the post type.
     *
     * @param array $columns The columns.
     *
     * @return array
     */
	public function columns_header( $columns ) {

		$columns['faqftw_faq_post_ids'] = esc_html__( 'FAQs', 'baf-faqtfw' );

		$columns['baf_woo_tab_hide_status'] = esc_html__( 'FAQs Visibility', 'baf-faqtfw' );

		return $columns;
	}

	/**
     * Add content to the custom columns.
     *
     * @param string $column The column.
     */
	public function columns_content( $column ) {

		// Add A Custom Image Size For Admin Panel.

		global $post;

		switch ( $column ) {

			case 'faqftw_faq_post_ids':
				$faq_meta                = get_post_meta( $post->ID, 'faqftw_faq_post_ids', false );
				$get_faqftw_faq_post_ids = apply_filters(
					'filter_baftfwc_content_data',
					$faq_meta
				);
				$faqftw_faq_post_ids     = count( $get_faqftw_faq_post_ids );
				$output                  = '<div id="faqftw_faq_post_ids-' . esc_attr( $post->ID ) . '">&nbsp;';
				$output                 .= esc_html( $faqftw_faq_post_ids ) . '</div>';
				echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

				break;

			case 'baf_woo_tab_hide_status':
				$baf_woo_tab_hide_status = get_post_meta( $post->ID, 'baf_woo_tab_hide_status', true );

				// FAQ Display Status In Text.

				$visibilityIcon = FTFWCWP_PLUGIN_LIBS_DIR . 'images/';

				$iconType = ( '1' === (string) $baf_woo_tab_hide_status ) ? 'hidden.png' : 'visible.png';

				$output  = '<div id="baf_woo_tab_hide_status-' . esc_attr( $post->ID );
				$output .= '" data-status_code="' . esc_attr( $baf_woo_tab_hide_status ) . '">';
				$output .= '<img src="' . esc_url( $visibilityIcon . $iconType ) . '" alt=""></div>';
				echo $output; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

				break;
		}
	}
}
