<?php
/**
 * Plugin Name:       Digits Cache Compat
 * Plugin URI:        https://github.com/mhghazi82/digits-cache-compat
 * Description:       Restores page caching when Digits sets DONOTCACHEPAGE site-wide. Works with LiteSpeed Cache, WP Rocket, W3 Total Cache, and more — while keeping login, Digits forms, and checkout safely uncached.
 * Version:           1.2.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            WebiLoper
 * Author URI:        https://webiloper.ir
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       digits-cache-compat
 * Domain Path:       /languages
 *
 * @package DigitsCacheCompat
 */

defined( 'ABSPATH' ) || exit;

define( 'DCC_VERSION', '1.2.0' );
define( 'DCC_FILE', __FILE__ );
define( 'DCC_PATH', plugin_dir_path( __FILE__ ) );
define( 'DCC_URL', plugin_dir_url( __FILE__ ) );
define( 'DCC_BASENAME', plugin_basename( __FILE__ ) );

require_once DCC_PATH . 'includes/class-autoloader.php';
DigitsCacheCompat\Autoloader::register();

/**
 * Bootstrap the plugin.
 */
function dcc_init() {
	load_plugin_textdomain( 'digits-cache-compat', false, dirname( DCC_BASENAME ) . '/languages' );
	DigitsCacheCompat\I18n::register();
	DigitsCacheCompat\Plugin::instance()->init();
}
add_action( 'plugins_loaded', 'dcc_init', 5 );

/**
 * Activation defaults.
 */
function dcc_activate() {
	$defaults = DigitsCacheCompat\Settings::defaults();
	if ( false === get_option( DigitsCacheCompat\Settings::OPTION_KEY, false ) ) {
		add_option( DigitsCacheCompat\Settings::OPTION_KEY, $defaults, '', false );
	}
	update_option( 'dcc_version', DCC_VERSION, false );
}
register_activation_hook( __FILE__, 'dcc_activate' );
