<?php
/**
 * Fired during plugin deactivation
 *
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */
class CtoNew_Deactivator {

	/**
	 * Deactivate the plugin.
	 *
	 * @since 1.0.0
	 */
	public static function deactivate() {
		// Update flag to indicate plugin is disabled
		$options = get_option( 'ctonew_options', array() );

		if ( ! empty( $options ) ) {
			$options['enabled'] = false;
			update_option( 'ctonew_options', $options );
		}

		// Flush rewrite rules if necessary
		flush_rewrite_rules();
	}
}
