<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package CtoNew
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete options created by the plugin.
delete_option( 'ctonew_options' );
delete_option( 'ctonew_activation_time' );

// For multisite installations.
delete_site_option( 'ctonew_options' );
delete_site_option( 'ctonew_activation_time' );
