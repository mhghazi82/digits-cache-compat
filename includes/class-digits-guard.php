<?php
/**
 * Neutralize Digits' aggressive DONOTCACHEPAGE definitions at the source.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Digits registers cache-busting defines in places that run on almost every
 * front-end request (notably digits_login on wp_loaded, and logout_url).
 *
 * This guard keeps Digits behavior for real login/logout flows, but stops the
 * site-wide poisoning that breaks every page cache plugin.
 */
final class Digits_Guard {

	/**
	 * Register guards after Digits has hooked itself.
	 */
	public function register() {
		if ( ! Settings::is_on( 'enabled' ) || ! Settings::is_on( 'digits_source_guard' ) ) {
			return;
		}

		// Digits is included before plugins_loaded; hooks already exist.
		add_action( 'plugins_loaded', array( $this, 'boot' ), 20 );
	}

	/**
	 * Attach replacements.
	 */
	public function boot() {
		$this->guard_digits_login();
		$this->guard_logout_url();
	}

	/**
	 * Digits calls digits_login() on every wp_loaded and defines DONOTCACHEPAGE
	 * BEFORE checking whether ?login= / ?logout= is present.
	 *
	 * @see digits_login() in digit.php
	 */
	private function guard_digits_login() {
		if ( ! function_exists( 'digits_login' ) ) {
			return;
		}

		remove_action( 'wp_loaded', 'digits_login', 100 );
		add_action( 'wp_loaded', array( $this, 'maybe_run_digits_login' ), 100 );
	}

	/**
	 * Run Digits login bootstrap only for actual Digits auth requests.
	 */
	public function maybe_run_digits_login() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$needs_digits = isset( $_GET['login'] ) || isset( $_GET['logout'] ) || isset( $_GET['lnounce'] );

		/**
		 * Filter whether Digits' digits_login handler should run.
		 *
		 * @param bool $needs_digits Whether auth query args are present.
		 */
		$needs_digits = (bool) apply_filters( 'digits_cache_compat_run_digits_login', $needs_digits );

		if ( ! $needs_digits ) {
			return;
		}

		digits_login();
	}

	/**
	 * Digits' logout_url filter defines DONOTCACHEPAGE even when it returns the
	 * original URL unchanged — enough to disable caching whenever a logout link
	 * is rendered (menus, account widgets, etc.).
	 */
	private function guard_logout_url() {
		if ( ! function_exists( 'digits_wp_wc_redirect_logout_uri' ) ) {
			return;
		}

		remove_filter( 'logout_url', 'digits_wp_wc_redirect_logout_uri', 10 );
		add_filter( 'logout_url', array( $this, 'logout_url' ), 10, 2 );
	}

	/**
	 * Digits logout URL rewrite without the DONOTCACHEPAGE side effect.
	 *
	 * @param string $logout_url Logout URL.
	 * @param string $redirect   Redirect target.
	 * @return string
	 */
	public function logout_url( $logout_url, $redirect ) {
		// Keep Digits' constant on sensitive requests; otherwise skip it.
		if ( ! Exclusions::should_allow_cache() ) {
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}

		$custom_logout_url = get_option( 'digits_logoutred' );

		if ( empty( $custom_logout_url ) || empty( $_SERVER['HTTP_HOST'] ) ) {
			return $logout_url;
		}

		$new_url = '//' . wp_unslash( $_SERVER['HTTP_HOST'] ) . ( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/' );

		$query = wp_parse_url( $new_url, PHP_URL_QUERY );
		if ( $query ) {
			$new_url .= '&logout=true&lnounce=' . wp_create_nonce( 'lnounce' );
		} else {
			$new_url .= '?logout=true&lnounce=' . wp_create_nonce( 'lnounce' );
		}

		$wc_url = '';
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$wc_url = apply_filters( 'woocommerce_logout_default_redirect_url', wc_get_page_permalink( 'myaccount' ) );
		}

		if ( $wc_url && $wc_url === $redirect ) {
			return $new_url;
		}

		return $logout_url;
	}
}
