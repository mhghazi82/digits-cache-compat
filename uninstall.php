<?php
/**
 * Uninstall cleanup for Digits Cache Compat.
 *
 * @package DigitsCacheCompat
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'dcc_settings' );
delete_option( 'dcc_version' );

if ( is_multisite() ) {
	$sites = get_sites( array( 'fields' => 'ids', 'number' => 0 ) );
	foreach ( $sites as $site_id ) {
		delete_blog_option( (int) $site_id, 'dcc_settings' );
		delete_blog_option( (int) $site_id, 'dcc_version' );
	}
}
