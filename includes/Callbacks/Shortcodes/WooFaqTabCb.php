<?php
namespace FTFWCWP\Callbacks\Shortcodes;

use FTFWCWP\Helpers\PluginConstants;

/**
 * Class for Woo FAQ Tab shortcode callback.
 *
 * @package FTFWCWP
 * @since: 1.0.0
 * @author: Mahbub Alam Khan
 */
class WooFaqTabCb {

	/**
	 * Get the output.
	 *
	 * @param array $atts Attributes.
	 *
	 * @return string
	 */
	public function get_the_output( $atts ) {

		$atts = shortcode_atts([
			'post_type'        => BAF_POST_TYPE,
			'post_ids'         => '',
			'orderby'          => 'post__in',
			'order'            => 'ASC',
			'limit'            => -1,
			'suppress_filters' => 0,
			'sbox'             => 1,
			'paginate'         => 1,
			'pag_limit'        => 5,
			'meta_info'        => 1,
			'voting'           => 1,
		], $atts);

		$allowed_themes = [ 'default', 'light', 'red', 'blue', 'green', 'pink', 'orange', 'custom' ];
		$theme_id       = PluginConstants::$addon_options['faqftw_accordion_theme'] ?? 'default';
		$theme_id       = is_string( $theme_id ) && in_array( $theme_id, $allowed_themes, true )
			? $theme_id
			: 'default';

		$post_ids  = $this->sanitize_post_ids( $atts['post_ids'] );
		$orderby   = $this->sanitize_orderby( $atts['orderby'] );
		$order     = $this->sanitize_order( $atts['order'] );
		$sbox      = $this->sanitize_flag( $atts['sbox'], 1 );
		$paginate  = $this->sanitize_flag( $atts['paginate'], 1 );
		$pag_limit = $this->sanitize_page_limit( $atts['pag_limit'] );

		return do_shortcode(
			sprintf(
				'[bwla_faq post_ids="%s" orderby="%s" order="%s" ' .
				'sbox="%s" paginate="%s" pag_limit="%s" meta_info="%s" voting="%s" theme_id="%s" /]',
				$post_ids,
				$orderby,
				$order,
				$sbox,
				$paginate,
				$pag_limit,
				$this->sanitize_flag( $atts['meta_info'], 1 ),
				$this->sanitize_flag( $atts['voting'], 1 ),
				$theme_id
			)
		);
	}

	/**
	 * Reduce a post ID list to comma-separated positive integers.
	 *
	 * @param mixed $value Submitted post IDs.
	 * @return string
	 */
	private function sanitize_post_ids( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}

		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}

		$post_ids = array_map( 'absint', explode( ',', $value ) );
		$post_ids = array_values( array_unique( array_filter( $post_ids ) ) );

		return empty( $post_ids ) ? '0' : implode( ',', $post_ids );
	}

	/**
	 * Allow only supported FAQ ordering values.
	 *
	 * @param mixed $value Submitted ordering value.
	 * @return string
	 */
	private function sanitize_orderby( $value ) {
		$allowed = [ 'post__in', 'ID', 'title', 'menu_order', 'date', 'rand' ];
		$value   = is_string( $value ) ? sanitize_key( $value ) : '';

		foreach ( $allowed as $orderby ) {
			if ( strtolower( $orderby ) === strtolower( $value ) ) {
				return $orderby;
			}
		}

		return 'post__in';
	}

	/**
	 * Allow only ascending or descending order.
	 *
	 * @param mixed $value Submitted order value.
	 * @return string
	 */
	private function sanitize_order( $value ) {
		$value = is_string( $value ) ? strtoupper( sanitize_key( $value ) ) : '';

		return in_array( $value, [ 'ASC', 'DESC' ], true ) ? $value : 'ASC';
	}

	/**
	 * Normalize a display flag to zero or one.
	 *
	 * @param mixed $value Submitted flag.
	 * @param int   $fallback Fallback value.
	 * @return int
	 */
	private function sanitize_flag( $value, $fallback ) {
		if ( ! is_scalar( $value ) ) {
			return $fallback;
		}

		if ( '1' === (string) $value ) {
			return 1;
		}

		if ( '0' === (string) $value ) {
			return 0;
		}

		return $fallback;
	}

	/**
	 * Keep the rendered FAQ page size within a reasonable range.
	 *
	 * @param mixed $value Submitted page size.
	 * @return int
	 */
	private function sanitize_page_limit( $value ) {
		$page_limit = is_scalar( $value ) ? absint( $value ) : 0;

		return $page_limit >= 1 && $page_limit <= 100 ? $page_limit : 5;
	}
}
