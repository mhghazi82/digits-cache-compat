<?php
/**
 * Main plugin orchestrator.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Singleton entry point.
 */
final class Plugin {

	/**
	 * @var self|null
	 */
	private static $instance = null;

	/**
	 * @var Digits_Guard
	 */
	private $guard;

	/**
	 * @var Bridges
	 */
	private $bridges;

	/**
	 * @var Admin|null
	 */
	private $admin;

	/**
	 * @return self
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {}

	/**
	 * Boot hooks.
	 */
	public function init() {
		$this->maybe_upgrade();

		$this->guard = new Digits_Guard();
		$this->guard->register();

		$this->bridges = new Bridges();
		$this->bridges->register();

		if ( is_admin() ) {
			$this->admin = new Admin();
			$this->admin->register();
		}

		if ( Settings::is_on( 'debug_admin_bar' ) ) {
			$debug = new Debug_Bar();
			$debug->register();
		}

		add_filter( 'plugin_action_links_' . DCC_BASENAME, array( $this, 'action_links' ) );
	}

	/**
	 * Merge new default settings after updates.
	 */
	private function maybe_upgrade() {
		$stored = get_option( Settings::OPTION_KEY, null );
		if ( ! is_array( $stored ) ) {
			return;
		}

		$defaults = Settings::defaults();
		$missing  = array_diff_key( $defaults, $stored );
		if ( ! empty( $missing ) ) {
			update_option( Settings::OPTION_KEY, array_merge( $defaults, $stored ), false );
		}

		$prev = get_option( 'dcc_version', '0' );
		if ( version_compare( (string) $prev, DCC_VERSION, '<' ) ) {
			update_option( 'dcc_version', DCC_VERSION, false );
		}
	}

	/**
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=digits-cache-compat' );
		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( $url ),
				esc_html__( 'Settings', 'digits-cache-compat' )
			)
		);
		return $links;
	}
}
