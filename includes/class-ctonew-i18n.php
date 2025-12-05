<?php
/**
 * Define the internationalization functionality
 *
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */
class CtoNew_i18n {

	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since 1.0.0
	 */
	public function load_plugin_textdomain() {
		load_plugin_textdomain(
			'ctonew',
			false,
			dirname( CTONEW_PLUGIN_BASENAME ) . '/languages/'
		);
	}
}
