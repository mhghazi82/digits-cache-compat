<?php
/**
 * PSR-4-lite autoloader for DigitsCacheCompat classes.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Maps DigitsCacheCompat\Foo_Bar → includes/class-foo-bar.php
 */
final class Autoloader {

	/**
	 * Register spl autoload.
	 */
	public static function register() {
		spl_autoload_register( array( __CLASS__, 'load' ) );
	}

	/**
	 * @param string $class Fully-qualified class name.
	 */
	public static function load( $class ) {
		if ( 0 !== strpos( $class, __NAMESPACE__ . '\\' ) ) {
			return;
		}

		$relative = substr( $class, strlen( __NAMESPACE__ . '\\' ) );
		$relative = strtolower( str_replace( '_', '-', $relative ) );
		$file     = DCC_PATH . 'includes/class-' . $relative . '.php';

		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
}
