<?php
/**
 * The file that defines the core plugin class.
 *
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, hooks, and maintain
 * shared functionality across both the public-facing side of the site and the admin area.
 *
 * @since      1.0.0
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */
class CtoNew {

    /**
     * The loader that's responsible for maintaining and registering all hooks that power the plugin.
     *
     * @since 1.0.0
     * @var   CtoNew_Loader Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since 1.0.0
     * @var   string $plugin_name The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since 1.0.0
     * @var   string $version The current version of the plugin.
     */
    protected $version;

    /**
     * Default plugin options.
     *
     * @since 1.0.0
     * @var   array $default_options Default options for the plugin.
     */
    protected $default_options;

    /**
     * Initialize the class and set its properties.
     *
     * @since 1.0.0
     */
    public function __construct() {
        $this->plugin_name     = CTONEW_SLUG;
        $this->version         = CTONEW_VERSION;
        $this->default_options = array(
            'enabled'   => true,
            'whitelist' => array(),
            'blacklist' => array(),
            'cache_ttl' => 3600,
            'version'   => $this->version,
        );

        $this->load_dependencies();
        $this->set_locale();
        $this->define_global_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * @since 1.0.0
     */
    private function load_dependencies() {
        $this->loader = new CtoNew_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * @since 1.0.0
     */
    private function set_locale() {
        $plugin_i18n = new CtoNew_i18n();

        $this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
    }

    /**
     * Register hooks that should run both on the admin area and the public-facing side.
     *
     * @since 1.0.0
     */
    private function define_global_hooks() {
        $this->loader->add_action( 'init', $this, 'ensure_default_options' );
    }

    /**
     * Ensure default options exist and are up to date.
     *
     * @since 1.0.0
     */
    public function ensure_default_options() {
        $options = get_option( 'ctonew_options', array() );

        if ( empty( $options ) ) {
            add_option( 'ctonew_options', $this->default_options );
            return;
        }

        $merged_options = wp_parse_args( $options, $this->default_options );
        if ( $merged_options !== $options ) {
            update_option( 'ctonew_options', $merged_options );
        }
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since 1.0.0
     */
    public function run() {
        if ( $this->loader ) {
            $this->loader->run();
        }
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since  1.0.0
     * @return string The name of the plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since  1.0.0
     * @return string The version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }

    /**
     * Get default options for external usage/testing.
     *
     * @since  1.0.0
     * @return array Default plugin options.
     */
    public function get_default_options() {
        return $this->default_options;
    }
}
