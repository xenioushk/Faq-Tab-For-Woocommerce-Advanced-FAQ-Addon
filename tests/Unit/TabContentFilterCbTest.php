<?php

namespace FTFWCWP\Tests\Unit;

use FTFWCWP\Callbacks\Filters\TabContentFilterCb;
use PHPUnit\Framework\TestCase;

class TabContentFilterCbTest extends TestCase {
	public function test_returns_nested_faq_content_from_current_storage_format(): void {
		$callback = new TabContentFilterCb();

		$this->assertSame( [ 101, 202 ], $callback->modify_content( [ [ 101, 202 ] ] ) );
	}

	public function test_returns_faq_content_from_legacy_storage_format(): void {
		$callback = new TabContentFilterCb();

		$this->assertSame( [ 303, 404 ], $callback->modify_content( [ 303, 404 ] ) );
	}

	public function test_returns_empty_array_for_empty_or_invalid_content(): void {
		$callback = new TabContentFilterCb();

		$this->assertSame( [], $callback->modify_content( [] ) );
		$this->assertSame( [], $callback->modify_content( 'invalid' ) );
	}
}
