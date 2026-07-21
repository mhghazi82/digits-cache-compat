<?php
/**
 * Front-end admin bar debug indicator.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Shows whether Digits Cache Compat would restore caching on this request.
 */
final class Debug_Bar {

	/**
	 * Register hooks.
	 */
	public function register() {
		add_action( 'admin_bar_menu', array( $this, 'add_node' ), 100 );
	}

	/**
	 * @param \WP_Admin_Bar $bar Admin bar.
	 */
	public function add_node( $bar ) {
		if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Evaluate late enough for conditional tags when possible.
		$allow  = Exclusions::should_allow_cache();
		$reason = Exclusions::last_reason();
		$label  = Exclusions::reason_label( $reason );
		$donot  = Detector::is_donotcachepage_set();

		$title = $allow
			? __( 'DCC: cache OK', 'digits-cache-compat' )
			: __( 'DCC: keep no-cache', 'digits-cache-compat' );

		$bar->add_node(
			array(
				'id'    => 'digits-cache-compat',
				'title' => esc_html( $title ),
				'href'  => admin_url( 'options-general.php?page=digits-cache-compat' ),
				'meta'  => array(
					'title' => sprintf(
						/* translators: 1: reason label, 2: yes/no for DONOTCACHEPAGE */
						__( 'Reason: %1$s | DONOTCACHEPAGE set: %2$s', 'digits-cache-compat' ),
						$label,
						$donot ? __( 'yes', 'digits-cache-compat' ) : __( 'no', 'digits-cache-compat' )
					),
				),
			)
		);
	}
}
