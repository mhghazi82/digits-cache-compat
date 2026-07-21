<?php
/**
 * Detect Digits and cache plugins.
 *
 * @package DigitsCacheCompat
 */

namespace DigitsCacheCompat;

defined( 'ABSPATH' ) || exit;

/**
 * Environment detection helpers.
 */
final class Detector {

	/**
	 * Whether Digits appears to be installed/active.
	 *
	 * @return bool
	 */
	public static function is_digits_active() {
		if ( defined( 'DIGITS_VERSION' ) || defined( 'DIGITS_PLUGIN' ) ) {
			return true;
		}
		if ( function_exists( 'digits_forms' ) || function_exists( 'digit_get_login_fields' ) ) {
			return true;
		}
		if ( class_exists( '\DigitsFormHandler\Handler', false ) ) {
			return true;
		}
		return (bool) apply_filters( 'digits_cache_compat_is_digits_active', false );
	}

	/**
	 * @return bool
	 */
	public static function is_litespeed_active() {
		return defined( 'LSCWP_V' )
			|| defined( 'LITESPEED_DIR' )
			|| class_exists( '\LiteSpeed\Core', false )
			|| defined( 'LSCACHE_ADV_CACHE' );
	}

	/**
	 * @return bool
	 */
	public static function is_wp_rocket_active() {
		return defined( 'WP_ROCKET_VERSION' ) || function_exists( 'rocket_init' );
	}

	/**
	 * @return bool
	 */
	public static function is_flyingpress_active() {
		return defined( 'FLYING_PRESS_VERSION' )
			|| class_exists( '\FlyingPress\Caching', false )
			|| class_exists( '\FlyingPress\FlyingPress', false );
	}

	/**
	 * @return bool
	 */
	public static function is_w3tc_active() {
		return defined( 'W3TC' ) || defined( 'W3TC_VERSION' ) || function_exists( 'w3tc_flush_all' );
	}

	/**
	 * @return bool
	 */
	public static function is_hummingbird_active() {
		return defined( 'WPHB_VERSION' )
			|| class_exists( '\Hummingbird\WP_Hummingbird', false )
			|| class_exists( '\WP_Hummingbird', false );
	}

	/**
	 * @return bool
	 */
	public static function is_cache_enabler_active() {
		return defined( 'CACHE_ENABLER_VERSION' )
			|| class_exists( '\Cache_Enabler', false )
			|| class_exists( '\Cache_Enabler_Engine', false );
	}

	/**
	 * @return bool
	 */
	public static function is_wp_super_cache_active() {
		return defined( 'WPCACHEHOME' ) || function_exists( 'wp_cache_postload' );
	}

	/**
	 * @return bool
	 */
	public static function is_wp_fastest_cache_active() {
		return class_exists( '\WpFastestCache', false ) || defined( 'WPFC_WP_PLUGIN_DIR' );
	}

	/**
	 * @return bool
	 */
	public static function is_sg_optimizer_active() {
		return defined( 'SiteGround_Optimizer\VERSION' )
			|| function_exists( 'sg_cachepress_purge_cache' )
			|| class_exists( '\SiteGround_Optimizer\Loader\Loader', false );
	}

	/**
	 * @return bool
	 */
	public static function is_breeze_active() {
		return defined( 'BREEZE_VERSION' ) || class_exists( '\Breeze_Admin', false );
	}

	/**
	 * Human-readable list of detected cache stacks.
	 *
	 * @return array<string,array{label:string,support:string}>
	 */
	public static function detected_caches_detailed() {
		$map = array(
			'litespeed'      => array(
				'label'   => 'LiteSpeed Cache',
				'support' => 'full',
				'active'  => self::is_litespeed_active(),
			),
			'wp_rocket'      => array(
				'label'   => 'WP Rocket',
				'support' => 'full',
				'active'  => self::is_wp_rocket_active(),
			),
			'flyingpress'    => array(
				'label'   => 'FlyingPress',
				'support' => 'full',
				'active'  => self::is_flyingpress_active(),
			),
			'w3tc'           => array(
				'label'   => 'W3 Total Cache',
				'support' => 'full',
				'active'  => self::is_w3tc_active(),
			),
			'hummingbird'    => array(
				'label'   => 'Hummingbird',
				'support' => 'full',
				'active'  => self::is_hummingbird_active(),
			),
			'cache_enabler'  => array(
				'label'   => 'Cache Enabler',
				'support' => 'full',
				'active'  => self::is_cache_enabler_active(),
			),
			'wp_super_cache' => array(
				'label'   => 'WP Super Cache',
				'support' => 'partial',
				'active'  => self::is_wp_super_cache_active(),
			),
			'wp_fastest'     => array(
				'label'   => 'WP Fastest Cache',
				'support' => 'partial',
				'active'  => self::is_wp_fastest_cache_active(),
			),
			'sg_optimizer'   => array(
				'label'   => 'SiteGround Speed Optimizer',
				'support' => 'partial',
				'active'  => self::is_sg_optimizer_active(),
			),
			'breeze'         => array(
				'label'   => 'Breeze',
				'support' => 'partial',
				'active'  => self::is_breeze_active(),
			),
		);

		$found = array();
		foreach ( $map as $row ) {
			if ( ! empty( $row['active'] ) ) {
				$found[] = $row;
			}
		}
		return $found;
	}

	/**
	 * Simple label list for badges.
	 *
	 * @return string[]
	 */
	public static function detected_caches() {
		$labels = array();
		foreach ( self::detected_caches_detailed() as $row ) {
			$labels[] = $row['label'];
		}
		return $labels;
	}

	/**
	 * Whether DONOTCACHEPAGE is currently defined as truthy.
	 *
	 * @return bool
	 */
	public static function is_donotcachepage_set() {
		return defined( 'DONOTCACHEPAGE' ) && (bool) DONOTCACHEPAGE;
	}
}
