<?php

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! defined( 'BAF_POST_TYPE' ) ) {
	define( 'BAF_POST_TYPE', 'bwl_advanced_faq' );
}

if ( ! function_exists( 'shortcode_atts' ) ) {
	function shortcode_atts( $defaults, $attributes ) {
		return array_merge( $defaults, array_intersect_key( $attributes, $defaults ) );
	}
}

if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) {
		return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) );
	}
}

if ( ! function_exists( 'absint' ) ) {
	function absint( $value ) {
		return abs( (int) $value );
	}
}

if ( ! function_exists( 'do_shortcode' ) ) {
	function do_shortcode( $content ) {
		return $content;
	}
}
