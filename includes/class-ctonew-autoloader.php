<?php
/**
 * Autoloader for plugin classes.
 *
 * @package    CtoNew
 * @subpackage CtoNew/includes
 */

/**
 * Simple autoloader for plugin classes following the naming convention
 * CtoNew_Class_Name located in includes/class-ctonew-class-name.php.
 *
 * @since 1.0.0
 */
class CtoNew_Autoloader {

    /**
     * Register the autoloader.
     *
     * @since 1.0.0
     */
    public static function register() {
        spl_autoload_register( array( __CLASS__, 'autoload' ) );
    }

    /**
     * Autoload the class file.
     *
     * @since 1.0.0
     * @param string $class The class name to autoload.
     */
    public static function autoload( $class ) {
        if ( 0 !== strpos( $class, 'CtoNew_' ) ) {
            return;
        }

        $filename = 'class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';
        $file     = CTONEW_PLUGIN_DIR . 'includes/' . $filename;

        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}
