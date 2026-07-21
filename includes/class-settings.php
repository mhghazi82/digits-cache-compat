<?php
/**
 * Plugin settings storage.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Handles option defaults, get, and sanitize.
 */
final class Settings {

	const OPTION_KEY = 'dcc_settings';

	/**
	 * @return array<string,mixed>
	 */
	public static function defaults() {
		return array(
			'enabled'               => 1,
			'digits_source_guard'   => 1,
			'bridge_litespeed'      => 1,
			'bridge_wp_rocket'      => 1,
			'bridge_flyingpress'    => 1,
			'bridge_w3tc'           => 1,
			'bridge_hummingbird'    => 1,
			'bridge_cache_enabler'  => 1,
			'protect_woocommerce'   => 1,
			'protect_digits_pages'  => 1,
			'protect_wp_login'      => 1,
			'custom_exclude_paths'  => "my-account\ncart\ncheckout\naccount-security",
			'debug_admin_bar'       => 0,
			'debug_log'             => 0,
		);
	}

	/**
	 * @return array<string,mixed>
	 */
	public static function get_all() {
		$stored = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $stored ) ) {
			$stored = array();
		}
		return array_merge( self::defaults(), $stored );
	}

	/**
	 * @param string $key Setting key.
	 * @param mixed  $default Fallback.
	 * @return mixed
	 */
	public static function get( $key, $default = null ) {
		$all = self::get_all();
		if ( array_key_exists( $key, $all ) ) {
			return $all[ $key ];
		}
		return $default;
	}

	/**
	 * Whether a checkbox-style setting is on.
	 *
	 * @param string $key Setting key.
	 * @return bool
	 */
	public static function is_on( $key ) {
		return (int) self::get( $key, 0 ) === 1;
	}

	/**
	 * @param array<string,mixed> $input Raw form input.
	 * @return array<string,mixed>
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		$out      = $defaults;

		if ( ! is_array( $input ) ) {
			return $out;
		}

		$checkboxes = array(
			'enabled',
			'digits_source_guard',
			'bridge_litespeed',
			'bridge_wp_rocket',
			'bridge_flyingpress',
			'bridge_w3tc',
			'bridge_hummingbird',
			'bridge_cache_enabler',
			'protect_woocommerce',
			'protect_digits_pages',
			'protect_wp_login',
			'debug_admin_bar',
			'debug_log',
		);

		foreach ( $checkboxes as $key ) {
			$out[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
		}

		$paths = isset( $input['custom_exclude_paths'] ) ? (string) $input['custom_exclude_paths'] : '';
		$paths = str_replace( array( "\r\n", "\r" ), "\n", $paths );
		$lines = array_filter(
			array_map(
				static function ( $line ) {
					$line = trim( $line );
					// Keep path-like characters only.
					$line = preg_replace( '/[^\w\-\/\.\?\=\&\%]/u', '', $line );
					return is_string( $line ) ? $line : '';
				},
				explode( "\n", $paths )
			)
		);

		$out['custom_exclude_paths'] = implode( "\n", array_slice( array_values( $lines ), 0, 100 ) );

		return $out;
	}

	/**
	 * Custom exclude path fragments as array.
	 *
	 * @return string[]
	 */
	public static function exclude_paths() {
		$raw = (string) self::get( 'custom_exclude_paths', '' );
		if ( '' === $raw ) {
			return array();
		}
		return array_values(
			array_filter(
				array_map( 'trim', explode( "\n", str_replace( array( "\r\n", "\r" ), "\n", $raw ) ) )
			)
		);
	}
}
