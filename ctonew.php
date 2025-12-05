<?php
/**
 * Plugin Name: CtoNew
 * Plugin URI: https://github.com/olatutudi22-ops/ctonew
 * Description: A WordPress plugin with configurable whitelist/blacklist functionality and caching support.
 * Version: 1.0.0
 * Author: CtoNew Team
 * Author URI: https://github.com/olatutudi22-ops
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ctonew
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package CtoNew
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

/**
 * Currently plugin version.
 */
define( 'CTONEW_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'CTONEW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'CTONEW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin base name.
 */
define( 'CTONEW_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Plugin slug.
 */
define( 'CTONEW_SLUG', 'ctonew' );

/**
 * The code that runs during plugin activation.
 */
function activate_ctonew() {
    require_once CTONEW_PLUGIN_DIR . 'includes/class-ctonew-activator.php';
    CtoNew_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_ctonew() {
    require_once CTONEW_PLUGIN_DIR . 'includes/class-ctonew-deactivator.php';
    CtoNew_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ctonew' );
register_deactivation_hook( __FILE__, 'deactivate_ctonew' );

/**
 * Register the autoloader for plugin classes.
 */
require_once CTONEW_PLUGIN_DIR . 'includes/class-ctonew-autoloader.php';
CtoNew_Autoloader::register();

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require CTONEW_PLUGIN_DIR . 'includes/class-ctonew.php';

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 */
function run_ctonew() {
    $plugin = new CtoNew();
    $plugin->run();
}
run_ctonew();
