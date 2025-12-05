<?php
/**
 * Fired during plugin activation
 *
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */
class CtoNew_Activator {

	/**
	 * Activate the plugin.
	 *
	 * Set up default options with sensible defaults for the plugin.
	 *
	 * @since 1.0.0
	 */
	public static function activate() {
		// Set default options.
		$default_options = array(
			'enabled'      => true,
			'whitelist'    => array(),
			'blacklist'    => array(),
			'cache_ttl'    => 3600, // 1 hour in seconds
			'version'      => CTONEW_VERSION,
		);

		// Only add options if they don't already exist.
		if ( false === get_option( 'ctonew_options' ) ) {
			add_option( 'ctonew_options', $default_options );
		}

		// Set activation timestamp.
		if ( false === get_option( 'ctonew_activation_time' ) ) {
			add_option( 'ctonew_activation_time', time() );
		}

		// Flush rewrite rules if needed.
		flush_rewrite_rules();
	}
}
