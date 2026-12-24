<?php

$project_root = dirname( __DIR__, 2 );
$wp_tests_dir = $project_root . '/vendor/wp-phpunit/wp-phpunit';

require_once $project_root . '/vendor/autoload.php';

if ( ! is_file( $wp_tests_dir . '/includes/bootstrap.php' ) ) {
	fwrite( STDERR, "WordPress test framework is missing. Run composer install.\n" );
	exit( 1 );
}

if ( ! defined( 'WP_TESTS_CONFIG_FILE_PATH' ) ) {
	define( 'WP_TESTS_CONFIG_FILE_PATH', __DIR__ . '/wp-tests-config.php' );
}

if ( ! defined( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH' ) ) {
	define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $project_root . '/vendor/yoast/phpunit-polyfills' );
}

require_once $wp_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () use ( $project_root ) {
		define( 'BAF_POST_TYPE', 'bwl_advanced_faq' );
		define( 'FTFWCWP_PLUGIN_VERSION', '2.1.4' );
		define( 'FTFWCWP_PLUGIN_STYLES_ASSETS_DIR', 'https://example.org/wp-content/plugins/faq-tab-for-woocommerce/assets/styles/' );
		define( 'FTFWCWP_PLUGIN_SCRIPTS_ASSETS_DIR', 'https://example.org/wp-content/plugins/faq-tab-for-woocommerce/assets/scripts/' );

		require_once $project_root . '/includes/Base/Enqueue.php';
	}
);

require $wp_tests_dir . '/includes/bootstrap.php';
