<?php
namespace FTFWCWP\Callbacks\OptionsPanel\RenderFields;

use FTFWCWP\Helpers\PluginConstants;

use BwlFaqManager\Traits\OptionsFieldsTraits;

/**
 * Class for rendering the fields.
 *
 * @package FTFWCWP
 * @since: 1.0.0
 * @author: Mahbub Alam Khan
 */
class DisplayFieldsRenderCb {

	use OptionsFieldsTraits;

	/**
	 * Options array.
     *
	 * @var array
	 */
	public $options;

	/**
	 * Options ID.
	 *
	 * @var string
	 */
	public $options_id;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->options    = PluginConstants::$addon_options;
		$this->options_id = FTFWCWP_OPTIONS_ID; // change here.
	}

	/**
	 * Tab title field.
	 */
	public function get_tab_title() {

		$field_id   = 'faqftw_tab_title'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? esc_html__( 'FAQ', 'baf-faqtfw' ); // change default value.

		echo $this->get_text_field( $field_name, $field_id, $value ); //phpcs:ignore
	}

	/**
	 * Tab position field.
	 */
	public function get_tab_position() {

		$field_id   = 'faqftw_tab_position'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 100; // change default value.
		$hints      = esc_html__(
			'Set number like- 1,2,3. Set big number(100, 200, 300) to display FAQ tab at the last of tab contain.',
			'baf-faqtfw'
		);

		echo $this->get_text_field( $field_name, $field_id, ( intval($value) === 0 ) ? 100: $value, '', 'small-text', $hints ); //phpcs:ignore
	}

	/**
	 * Tab counter field.
	 */
	public function get_faq_counter() {

		$field_id   = 'faqftw_faq_counter'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 1; // change default value.
		$hints      = esc_html__( 'Show total number of FAQ items.', 'baf-faqtfw' );

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value, $hints  ); //phpcs:ignore
	}


	/**
	 * Tab auto hide field.
	 */
	public function get_auto_hide_tab() {

		$field_id   = 'faqftw_auto_hide_tab'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 0; // change default value.

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value  ); //phpcs:ignore
	}

	/**
	 * Tab search box field.
	 */
	public function get_show_search_box() {

		$field_id   = 'faqftw_show_search_box'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 1; // change default value.

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value  ); //phpcs:ignore
	}

	/**
	 * Tab voting box field.
	 */
	public function get_show_voting_box() {

		$field_id   = 'faqftw_show_voting_box'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 1; // change default value.

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value  ); //phpcs:ignore
	}

	/**
	 * Accordion theme field.
	 */
	public function get_accordion_theme() {

		$field_id   = 'faqftw_accordion_theme';
		$field_name = $this->options_id . "[{$field_id}]";
		$options    = [
			'default' => esc_html__( 'Default', 'baf-faqtfw' ),
			'light'   => esc_html__( 'Light', 'baf-faqtfw' ),
			'red'     => esc_html__( 'Red', 'baf-faqtfw' ),
			'blue'    => esc_html__( 'Blue', 'baf-faqtfw' ),
			'green'   => esc_html__( 'Green', 'baf-faqtfw' ),
			'pink'    => esc_html__( 'Pink', 'baf-faqtfw' ),
			'orange'  => esc_html__( 'Orange', 'baf-faqtfw' ),
			'custom'  => esc_html__( 'Custom Theme', 'baf-faqtfw' ),
		];
		$value      = $this->options[ $field_id ] ?? 'default';

		if ( ! array_key_exists( $value, $options ) ) {
			$value = 'default';
		}

		echo $this->get_select_field( $field_name, $field_id, $options, $value ); // phpcs:ignore

		$settings_url = admin_url( 'edit.php?post_type=' . BAF_POST_TYPE . '&page=bwl-advanced-faq-settings' );
		printf(
			'<p class="description">%1$s <a href="%2$s">%3$s</a>.</p>',
			esc_html__( 'Custom Theme colors are configured in the', 'baf-faqtfw' ),
			esc_url( $settings_url ),
			esc_html__( 'FAQ Manager Settings', 'baf-faqtfw' )
		);
	}

	/**
	 * Tab meta box field.
	 */
	public function get_show_meta_box() {

		$field_id   = 'faqftw_show_meta_box'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 1; // change default value.

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value  ); //phpcs:ignore
	}

	/**
	 * Tab pagination field.
	 */
	public function get_enable_pagination() {

		$field_id   = 'faqftw_enable_pagination'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 1; // change default value.

		echo $this->get_select_field( $field_name, $field_id, $this->get_boolean_dropdown_options(), $value  ); //phpcs:ignore
	}

	/**
	 * FAQ item per page field.
	 */
	public function get_item_per_page() {

		$field_id   = 'faqftw_item_per_page'; // change the id.
		$field_name = $this->options_id . "[{$field_id}]";
		$value      = $this->options[ $field_id ] ?? 5; // change default value.

		echo $this->get_text_field( $field_name, $field_id, ( intval($value) === 0 ) ? 5: $value  , '', 'small-text' ); //phpcs:ignore
	}
}
