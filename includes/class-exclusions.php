<?php
/**
 * Decide when Digits' DONOTCACHEPAGE should be ignored.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Safe-page / must-remain-uncached logic.
 */
final class Exclusions {

	/**
	 * Last decision reason (for debug UI).
	 *
	 * @var string
	 */
	private static $last_reason = '';

	/**
	 * Last decision: true = allow override (restore cache), false = keep no-cache.
	 *
	 * @var bool|null
	 */
	private static $last_allow = null;

	/**
	 * @return string
	 */
	public static function last_reason() {
		return self::$last_reason;
	}

	/**
	 * @return bool|null
	 */
	public static function last_allow() {
		return self::$last_allow;
	}

	/**
	 * Should we neutralize Digits' DONOTCACHEPAGE for this request?
	 *
	 * Returns true when the current request is safe to cache again
	 * (i.e. Digits' blanket no-cache should be ignored).
	 *
	 * @return bool
	 */
	public static function should_allow_cache() {
		// Avoid sticky wrong answers before the main query / conditionals are ready.
		$can_memoize = (bool) did_action( 'template_redirect' );

		if ( $can_memoize && null !== self::$last_allow ) {
			return self::$last_allow;
		}

		$allow = self::evaluate();
		$allow = (bool) apply_filters( 'digits_cache_compat_should_allow_cache', $allow, self::$last_reason );

		if ( $can_memoize ) {
			self::$last_allow = $allow;

			if ( Settings::is_on( 'debug_log' ) && defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				error_log(
					sprintf(
						'[Digits Cache Compat] allow_cache=%s reason=%s uri=%s',
						$allow ? 'yes' : 'no',
						self::$last_reason,
						isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : ''
					)
				);
			}
		}

		return $allow;
	}

	/**
	 * Core evaluation (no filter, no cache).
	 *
	 * @return bool
	 */
	private static function evaluate() {
		if ( ! Settings::is_on( 'enabled' ) ) {
			return self::deny( 'plugin_disabled' );
		}

		// Never interfere with admin / cron / CLI / AJAX / REST.
		if ( is_admin() && ! wp_doing_ajax() ) {
			return self::deny( 'wp_admin' );
		}

		if ( wp_doing_ajax() ) {
			return self::deny( 'ajax' );
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return self::deny( 'rest' );
		}

		if ( wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return self::deny( 'cron_or_cli' );
		}

		// Only GET/HEAD are typically page-cache candidates.
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( (string) $_SERVER['REQUEST_METHOD'] ) : 'GET';
		if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
			return self::deny( 'non_get_request' );
		}

		// Digits auth query args — must stay uncached (nonces / redirects).
		$sensitive_qs = array( 'login', 'logout', 'lnounce' );
		foreach ( $sensitive_qs as $key ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( isset( $_GET[ $key ] ) ) {
				return self::deny( 'sensitive_query:' . $key );
			}
		}

		if ( Settings::is_on( 'protect_wp_login' ) && self::is_wp_login_request() ) {
			return self::deny( 'wp_login' );
		}

		if ( Settings::is_on( 'protect_digits_pages' ) && self::is_digits_sensitive_page() ) {
			return self::deny( 'digits_sensitive_page' );
		}

		if ( Settings::is_on( 'protect_woocommerce' ) && self::is_woocommerce_sensitive() ) {
			return self::deny( 'woocommerce_sensitive' );
		}

		if ( self::matches_custom_exclude_path() ) {
			return self::deny( 'custom_exclude_path' );
		}

		/**
		 * Let third parties force no-cache (return false from this filter via should_allow_cache).
		 * Extra deny hooks:
		 */
		if ( (bool) apply_filters( 'digits_cache_compat_force_nocache', false ) ) {
			return self::deny( 'forced_by_filter' );
		}

		return self::allow( 'safe_public_page' );
	}

	/**
	 * @param string $reason Reason code.
	 * @return bool
	 */
	private static function allow( $reason ) {
		self::$last_reason = $reason;
		return true;
	}

	/**
	 * @param string $reason Reason code.
	 * @return bool
	 */
	private static function deny( $reason ) {
		self::$last_reason = $reason;
		return false;
	}

	/**
	 * @return bool
	 */
	private static function is_wp_login_request() {
		if ( isset( $GLOBALS['pagenow'] ) && 'wp-login.php' === $GLOBALS['pagenow'] ) {
			return true;
		}
		$uri = self::request_uri();
		return (bool) preg_match( '#/wp-login\.php#i', $uri );
	}

	/**
	 * Digits login / account / modal full-page contexts.
	 *
	 * @return bool
	 */
	private static function is_digits_sensitive_page() {
		if ( function_exists( 'is_dig_page' ) && is_dig_page() ) {
			return true;
		}

		$account_page = (int) get_option( 'digits_manage_account_page_id', 0 );
		if ( $account_page > 0 && function_exists( 'is_page' ) && is_page( $account_page ) ) {
			return true;
		}

		// Common Digits shortcodes that embed live nonces in page HTML.
		if ( self::content_has_digits_form_shortcode() ) {
			return true;
		}

		return false;
	}

	/**
	 * Detect dedicated Digits form pages (not modal login buttons in menus).
	 *
	 * @return bool
	 */
	private static function content_has_digits_form_shortcode() {
		if ( ! is_singular() ) {
			return false;
		}

		$post = get_post();
		if ( ! $post || empty( $post->post_content ) ) {
			return false;
		}

		// Dedicated form/account shortcodes only — not modal/menu login buttons.
		$needles = array(
			'[digits-form',
			'[df-form',
			'[df-account',
			'[digits-page-',
			'[digits-edit-phone',
			'[dm-login-page',
			'[dm-signup-page',
			'[dm-registration-page',
			'[dm-forgot-password-page',
			'[dm-edit-phone',
			'[df-edit-phone',
		);

		$content = $post->post_content;
		foreach ( $needles as $needle ) {
			if ( false !== strpos( $content, $needle ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @return bool
	 */
	private static function is_woocommerce_sensitive() {
		if ( ! class_exists( '\WooCommerce', false ) ) {
			return false;
		}

		if ( function_exists( 'is_cart' ) && is_cart() ) {
			return true;
		}
		if ( function_exists( 'is_checkout' ) && is_checkout() ) {
			return true;
		}
		if ( function_exists( 'is_account_page' ) && is_account_page() ) {
			return true;
		}
		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) {
			return true;
		}

		return false;
	}

	/**
	 * Match configured path fragments against REQUEST_URI.
	 *
	 * @return bool
	 */
	private static function matches_custom_exclude_path() {
		$uri   = self::request_uri();
		$paths = Settings::exclude_paths();

		foreach ( $paths as $fragment ) {
			if ( '' === $fragment ) {
				continue;
			}
			if ( false !== stripos( $uri, $fragment ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @return string
	 */
	private static function request_uri() {
		if ( empty( $_SERVER['REQUEST_URI'] ) ) {
			return '/';
		}
		return (string) wp_unslash( $_SERVER['REQUEST_URI'] );
	}

	/**
	 * Human labels for admin UI.
	 *
	 * @return array<string,string>
	 */
	public static function reason_labels() {
		return array(
			'plugin_disabled'         => __( 'Plugin is disabled in settings', 'digits-cache-compat' ),
			'wp_admin'                => __( 'WordPress admin area', 'digits-cache-compat' ),
			'ajax'                    => __( 'AJAX request', 'digits-cache-compat' ),
			'rest'                    => __( 'REST API request', 'digits-cache-compat' ),
			'cron_or_cli'             => __( 'Cron or WP-CLI request', 'digits-cache-compat' ),
			'non_get_request'         => __( 'Non-GET/HEAD request', 'digits-cache-compat' ),
			'sensitive_query:login'   => __( 'Digits login query parameter', 'digits-cache-compat' ),
			'sensitive_query:logout'  => __( 'Digits logout query parameter', 'digits-cache-compat' ),
			'sensitive_query:lnounce' => __( 'Digits logout nonce parameter', 'digits-cache-compat' ),
			'wp_login'                => __( 'wp-login.php', 'digits-cache-compat' ),
			'digits_sensitive_page'   => __( 'Digits login/account form page', 'digits-cache-compat' ),
			'woocommerce_sensitive'   => __( 'WooCommerce cart/checkout/account', 'digits-cache-compat' ),
			'custom_exclude_path'     => __( 'Matched a custom exclude path', 'digits-cache-compat' ),
			'forced_by_filter'        => __( 'Blocked by digits_cache_compat_force_nocache filter', 'digits-cache-compat' ),
			'safe_public_page'        => __( 'Safe public page — Digits DONOTCACHEPAGE can be ignored', 'digits-cache-compat' ),
		);
	}

	/**
	 * @param string $code Reason code.
	 * @return string
	 */
	public static function reason_label( $code ) {
		$labels = self::reason_labels();
		if ( isset( $labels[ $code ] ) ) {
			return $labels[ $code ];
		}
		if ( 0 === strpos( $code, 'sensitive_query:' ) ) {
			return __( 'Sensitive Digits query parameter', 'digits-cache-compat' );
		}
		return $code;
	}
}
