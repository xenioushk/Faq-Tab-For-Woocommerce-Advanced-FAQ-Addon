<?php

$test_env_file = dirname( __DIR__, 2 ) . '/.env.testing';
$test_env      = is_readable( $test_env_file ) ? parse_ini_file( $test_env_file, false, INI_SCANNER_RAW ) : false;
$test_env      = is_array( $test_env ) ? $test_env : [];

foreach ( [ 'FTFWC_WP_CORE_DIR', 'FTFWC_TEST_DB_NAME', 'FTFWC_TEST_DB_USER', 'FTFWC_TEST_DB_PASSWORD', 'FTFWC_TEST_DB_HOST', 'FTFWC_TEST_DB_PORT' ] as $test_env_key ) {
	$environment_value = getenv( $test_env_key );
	if ( false !== $environment_value && '' !== $environment_value ) {
		$test_env[ $test_env_key ] = $environment_value;
	}
}

$core_dir = rtrim( $test_env['FTFWC_WP_CORE_DIR'] ?? '', '/\\' ) . DIRECTORY_SEPARATOR;
if ( DIRECTORY_SEPARATOR === $core_dir || ! is_file( $core_dir . 'wp-settings.php' ) ) {
	fwrite( STDERR, "Set FTFWC_WP_CORE_DIR to an isolated WordPress core checkout in .env.testing.\n" );
	exit( 1 );
}

$db_name = $test_env['FTFWC_TEST_DB_NAME'] ?? '';
if ( 'ftfwc_wordpress_tests' !== $db_name ) {
	fwrite( STDERR, "Integration tests require the dedicated ftfwc_wordpress_tests database.\n" );
	exit( 1 );
}

$db_host = $test_env['FTFWC_TEST_DB_HOST'] ?? '127.0.0.1';
if ( ! in_array( $db_host, [ '127.0.0.1', 'wordpress-test-db' ], true ) ) {
	fwrite( STDERR, "FTFWC_TEST_DB_HOST must be 127.0.0.1 or wordpress-test-db.\n" );
	exit( 1 );
}

$db_port = (int) ( $test_env['FTFWC_TEST_DB_PORT'] ?? 0 );
if ( $db_port < 1 || $db_port > 65535 ) {
	fwrite( STDERR, "FTFWC_TEST_DB_PORT must be a valid TCP port.\n" );
	exit( 1 );
}

define( 'ABSPATH', $core_dir );
define( 'WP_DEFAULT_THEME', 'default' );
define( 'WP_DEBUG', true );
define( 'DB_NAME', $db_name );
define( 'DB_USER', $test_env['FTFWC_TEST_DB_USER'] ?? '' );
define( 'DB_PASSWORD', $test_env['FTFWC_TEST_DB_PASSWORD'] ?? '' );
define( 'DB_HOST', $db_host . ':' . $db_port );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
$table_prefix = 'wptests_';

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'FAQ Tab for WooCommerce Integration Tests' );
define( 'WP_PHP_BINARY', PHP_BINARY );

foreach ( [ 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY' ] as $key ) {
	define( $key, 'ftfwc integration test key only' );
}

foreach ( [ 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ] as $salt ) {
	define( $salt, 'ftfwc integration test salt only' );
}
