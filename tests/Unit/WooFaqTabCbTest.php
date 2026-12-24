<?php

namespace FTFWCWP\Tests\Unit;

use FTFWCWP\Callbacks\Shortcodes\WooFaqTabCb;
use PHPUnit\Framework\TestCase;

class WooFaqTabCbTest extends TestCase {
	public function test_builds_nested_shortcode_with_supported_values(): void {
		$callback = new WooFaqTabCb();

		$output = $callback->get_the_output(
			[
				'post_ids' => '101,202,101',
				'orderby'  => 'title',
				'order'    => 'DESC',
				'sbox'     => '0',
				'paginate' => '1',
				'pag_limit' => '12',
				'meta_info' => '0',
				'voting'    => '1',
			]
		);

		$this->assertSame(
			'[bwla_faq post_ids="101,202" orderby="title" order="DESC" sbox="0" paginate="1" pag_limit="12" meta_info="0" voting="1" theme_id="default" /]',
			$output
		);
	}

	public function test_rejects_shortcode_delimiters_and_invalid_order_values(): void {
		$callback = new WooFaqTabCb();

		$output = $callback->get_the_output(
			[
				'post_ids' => '12"] [evil /],not-an-id,34',
				'orderby'  => 'title"] [evil /]',
				'order'    => 'DESC"] [evil /]',
				'sbox'     => '1"] [evil /]',
				'paginate' => '0',
				'pag_limit' => '1000',
			]
		);

		$this->assertSame(
			'[bwla_faq post_ids="12,34" orderby="post__in" order="ASC" sbox="1" paginate="0" pag_limit="5" meta_info="1" voting="1" theme_id="default" /]',
			$output
		);
		$this->assertStringNotContainsString( '[evil', $output );
	}

	public function test_invalid_nonempty_post_ids_do_not_fall_back_to_all_faqs(): void {
		$callback = new WooFaqTabCb();
		$output   = $callback->get_the_output( [ 'post_ids' => 'invalid' ] );

		$this->assertStringContainsString( 'post_ids="0"', $output );
	}
}
