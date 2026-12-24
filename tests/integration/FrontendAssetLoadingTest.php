<?php

namespace FTFWCWP\Tests\Integration;

use FTFWCWP\Base\Enqueue;
use FTFWCWP\Controllers\Cmb\BafCmbFramework;
use WP_UnitTestCase;

class FrontendAssetLoadingTest extends WP_UnitTestCase {
	public function set_up(): void {
		parent::set_up();

		register_post_type(
			'product',
			[
				'public'  => true,
				'rewrite' => false,
			]
		);
	}

	public function test_assets_do_not_load_on_non_product_pages(): void {
		$post_id = self::factory()->post->create();
		$this->go_to( '?p=' . $post_id );

		$enqueue = new Enqueue();
		$enqueue->get_the_styles();
		$enqueue->get_the_scripts();

		$this->assertNotContains( 'baf-faqtfw-frontend', wp_styles()->queue );
		$this->assertNotContains( 'baf-faqtfw-frontend', wp_scripts()->queue );
	}

	public function test_assets_do_not_load_for_products_without_visible_faqs(): void {
		$product_id = $this->create_product();
		$this->go_to( '?post_type=product&p=' . $product_id );

		$enqueue = new Enqueue();
		$enqueue->get_the_styles();
		$enqueue->get_the_scripts();

		$this->assertNotContains( 'baf-faqtfw-frontend', wp_styles()->queue );
		$this->assertNotContains( 'baf-faqtfw-frontend', wp_scripts()->queue );
	}

	public function test_assets_load_for_products_with_visible_assigned_faqs(): void {
		$product_id = $this->create_product();
		$faq_id     = self::factory()->post->create();
		update_post_meta( $product_id, 'faqftw_faq_post_ids', [ $faq_id ] );
		update_post_meta( $product_id, 'baf_woo_tab_hide_status', 2 );
		$this->go_to( '?post_type=product&p=' . $product_id );

		$enqueue = new Enqueue();
		$enqueue->get_the_styles();
		$enqueue->get_the_scripts();

		$this->assertContains( 'baf-faqtfw-frontend', wp_styles()->queue );
		$this->assertContains( 'baf-faqtfw-frontend', wp_scripts()->queue );
	}

	public function test_product_faq_meta_requires_nonce_and_sanitizes_duplicate_ids(): void {
		$product_id = $this->create_product();
		wp_set_current_user( 1 );
		$meta_box = new BafCmbFramework(
			[
				'fields' => [
					[
						'name' => 'baf_woo_tab_hide_status',
					],
					[
						'name' => 'faqftw_faq_post_ids',
					],
				],
			]
		);

		$_POST = [
			'ftfwc_product_faqs_nonce' => 'invalid-nonce',
			'baf_woo_tab_hide_status'  => '1',
			'faqftw_faq_post_ids'      => [ '101', '101', '-202' ],
		];
		$meta_box->save_cmb_data( $product_id );
		$this->assertSame( '', get_post_meta( $product_id, 'baf_woo_tab_hide_status', true ) );

		$_POST['ftfwc_product_faqs_nonce'] = wp_create_nonce( 'ftfwc_save_product_faqs' );
		$meta_box->save_cmb_data( $product_id );

		$this->assertSame( '1', get_post_meta( $product_id, 'baf_woo_tab_hide_status', true ) );
		$this->assertSame( [ 101, 202 ], get_post_meta( $product_id, 'faqftw_faq_post_ids', true ) );
		$_POST = [];
	}

	private function create_product(): int {
		return self::factory()->post->create(
			[
				'post_type'   => 'product',
				'post_status' => 'publish',
			]
		);
	}
}
