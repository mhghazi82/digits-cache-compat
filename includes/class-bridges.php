<?php
/**
 * Bridges to popular page-cache plugins.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Hooks into cache-plugin-specific APIs so Digits' DONOTCACHEPAGE
 * no longer disables caching on safe public pages.
 *
 * Also registers Digits source guards that help plugins without an override API.
 */
final class Bridges {

	/**
	 * Register all bridges.
	 */
	public function register() {
		if ( ! Settings::is_on( 'enabled' ) ) {
			return;
		}

		if ( Settings::is_on( 'bridge_litespeed' ) ) {
			add_filter( 'litespeed_const_DONOTCACHEPAGE', array( $this, 'filter_litespeed' ), 9999 );
		}

		if ( Settings::is_on( 'bridge_wp_rocket' ) ) {
			add_filter( 'rocket_override_donotcachepage', array( $this, 'filter_wp_rocket' ), PHP_INT_MAX );
		}

		if ( Settings::is_on( 'bridge_flyingpress' ) ) {
			add_filter( 'flying_press_is_cacheable', array( $this, 'filter_flyingpress' ), 9999 );
		}

		if ( Settings::is_on( 'bridge_w3tc' ) ) {
			add_filter( 'w3tc_can_cache', array( $this, 'filter_w3tc' ), 9999, 3 );
		}

		if ( Settings::is_on( 'bridge_hummingbird' ) ) {
			add_filter( 'wphb_should_cache_request_pre', array( $this, 'filter_hummingbird' ), 9999 );
		}

		if ( Settings::is_on( 'bridge_cache_enabler' ) ) {
			add_filter( 'cache_enabler_bypass_cache', array( $this, 'filter_cache_enabler' ), 9999 );
		}

		/**
		 * Fires after Digits Cache Compat registers cache bridges.
		 *
		 * @param Bridges $bridges Bridge instance.
		 */
		do_action( 'digits_cache_compat_register_bridges', $this );
	}

	/**
	 * Whether Digits (or similar) forced DONOTCACHEPAGE and we should ignore it.
	 *
	 * @return bool
	 */
	private function should_override_donotcache() {
		return Detector::is_donotcachepage_set() && Exclusions::should_allow_cache();
	}

	/**
	 * LiteSpeed: returning false means "do not treat DONOTCACHEPAGE as no-cache".
	 *
	 * @param mixed $value Current DONOTCACHEPAGE value passed through the filter.
	 * @return mixed
	 */
	public function filter_litespeed( $value ) {
		if ( ! $value ) {
			return $value;
		}

		if ( Exclusions::should_allow_cache() ) {
			return false;
		}

		return $value;
	}

	/**
	 * WP Rocket: returning true means "ignore DONOTCACHEPAGE and allow cache".
	 *
	 * @param bool $override Current override flag.
	 * @return bool
	 */
	public function filter_wp_rocket( $override ) {
		if ( Exclusions::should_allow_cache() ) {
			return true;
		}
		return (bool) $override;
	}

	/**
	 * FlyingPress: only force true when Digits likely poisoned the request and page is safe.
	 *
	 * @param bool $cacheable Current cacheable flag.
	 * @return bool
	 */
	public function filter_flyingpress( $cacheable ) {
		if ( $cacheable ) {
			return $cacheable;
		}

		if ( $this->should_override_donotcache() ) {
			return true;
		}

		return $cacheable;
	}

	/**
	 * W3 Total Cache: force cache write when Digits set DONOTCACHEPAGE on a safe page.
	 *
	 * @param bool  $can_cache Whether W3TC thinks the page can be cached.
	 * @param mixed $grabber  Page grabber instance.
	 * @param mixed $buffer   Output buffer.
	 * @return bool
	 */
	public function filter_w3tc( $can_cache, $grabber = null, $buffer = null ) {
		unset( $grabber, $buffer );

		if ( $can_cache ) {
			return $can_cache;
		}

		if ( $this->should_override_donotcache() ) {
			return true;
		}

		return $can_cache;
	}

	/**
	 * Hummingbird: non-null short-circuits default logic.
	 *
	 * @param bool|null $pre Pre-check result.
	 * @return bool|null
	 */
	public function filter_hummingbird( $pre ) {
		if ( $this->should_override_donotcache() ) {
			return true;
		}
		return $pre;
	}

	/**
	 * Cache Enabler: false = do not bypass = allow caching.
	 *
	 * @param bool $bypass Whether cache should be bypassed.
	 * @return bool
	 */
	public function filter_cache_enabler( $bypass ) {
		if ( ! $bypass ) {
			return $bypass;
		}

		if ( $this->should_override_donotcache() ) {
			return false;
		}

		return $bypass;
	}
}
