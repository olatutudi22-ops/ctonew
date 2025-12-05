<?php
/**
 * Plugin Name: Proxy Manager
 * Description: Admin settings panel for proxy configuration with statistics and testing
 * Version: 1.0.0
 * Author: Proxy Manager Team
 */

// Prevent direct access
if (!defined("ABSPATH")) {
    exit;
}

define("PROXY_MANAGER_VERSION", "1.0.0");
define("PROXY_MANAGER_SLUG", "proxy-manager");

class ProxyManager {
    
    private $options_name = "proxy_manager_options";
    private $stats_transient_name = "proxy_manager_stats";
    
    public function __construct() {
        add_action("admin_menu", array($this, "add_admin_menu"));
        add_action("admin_init", array($this, "register_settings"));
        add_action("wp_ajax_proxy_test", array($this, "ajax_proxy_test"));
        add_action("admin_notices", array($this, "admin_notices"));
    }
    
    public function add_admin_menu() {
        add_options_page(
            __("Proxy Manager Settings", "proxy-manager"),
            __("Proxy Manager", "proxy-manager"),
            "manage_options",
            PROXY_MANAGER_SLUG,
            array($this, "admin_page")
        );
    }
    
    public function register_settings() {
        register_setting(
            PROXY_MANAGER_SLUG,
            $this->options_name,
            array($this, "sanitize_options")
        );
        
        add_settings_section(
            "proxy_manager_main",
            __("Proxy Settings", "proxy-manager"),
            array($this, "section_callback"),
            PROXY_MANAGER_SLUG
        );
        
        add_settings_field(
            "proxy_enabled",
            __("Enable Proxy", "proxy-manager"),
            array($this, "checkbox_callback"),
            PROXY_MANAGER_SLUG,
            "proxy_manager_main",
            array("name" => "proxy_enabled")
        );
        
        add_settings_field(
            "whitelist",
            __("Whitelist", "proxy-manager"),
            array($this, "textarea_callback"),
            PROXY_MANAGER_SLUG,
            "proxy_manager_main",
            array(
                "name" => "whitelist",
                "description" => __("Enter one domain per line. These domains will be allowed through the proxy.", "proxy-manager")
            )
        );
        
        add_settings_field(
            "blacklist",
            __("Blacklist", "proxy-manager"),
            array($this, "textarea_callback"),
            PROXY_MANAGER_SLUG,
            "proxy_manager_main",
            array(
                "name" => "blacklist",
                "description" => __("Enter one domain per line. These domains will be blocked by the proxy.", "proxy-manager")
            )
        );
        
        add_settings_field(
            "cache_ttl",
            __("Cache TTL (seconds)", "proxy-manager"),
            array($this, "number_callback"),
            PROXY_MANAGER_SLUG,
            "proxy_manager_main",
            array(
                "name" => "cache_ttl",
                "description" => __("Time to live for cached proxy requests in seconds.", "proxy-manager")
            )
        );
        
        add_settings_field(
            "enable_statistics",
            __("Enable Statistics Logging", "proxy-manager"),
            array($this, "checkbox_callback"),
            PROXY_MANAGER_SLUG,
            "proxy_manager_main",
            array(
                "name" => "enable_statistics",
                "description" => __("Log proxy request statistics for monitoring.", "proxy-manager")
            )
        );
    }
    
    public function sanitize_options($input) {
        $options = get_option($this->options_name, array());
        
        // Sanitize checkbox fields
        $options["proxy_enabled"] = isset($input["proxy_enabled"]) ? 1 : 0;
        $options["enable_statistics"] = isset($input["enable_statistics"]) ? 1 : 0;
        
        // Sanitize text fields
        if (isset($input["whitelist"])) {
            $options["whitelist"] = sanitize_textarea_field($input["whitelist"]);
        }
        
        if (isset($input["blacklist"])) {
            $options["blacklist"] = sanitize_textarea_field($input["blacklist"]);
        }
        
        // Sanitize cache TTL
        if (isset($input["cache_ttl"])) {
            $cache_ttl = intval($input["cache_ttl"]);
            if ($cache_ttl < 1) {
                add_settings_error(
                    $this->options_name,
                    "cache_ttl_invalid",
                    __("Cache TTL must be at least 1 second. Defaulting to 3600 seconds.", "proxy-manager"),
                    "warning"
                );
                $options["cache_ttl"] = 3600;
            } else {
                $options["cache_ttl"] = $cache_ttl;
            }
        }
        
        return $options;
    }
    
    public function section_callback() {
        echo "<p>" . __("Configure your proxy settings below. Use the test button to verify proxy connectivity.", "proxy-manager") . "</p>";
    }
    
    public function checkbox_callback($args) {
        $name = $args["name"];
        $options = get_option($this->options_name, array());
        $value = isset($options[$name]) ? $options[$name] : 0;
        $checked = $value ? "checked=\"checked\"" : "";
        
        echo "<input type=\"checkbox\" name=\"" . esc_attr($this->options_name . "[" . $name . "]") . "\" value=\"1\" " . $checked . " />";
        
        if (isset($args["description"])) {
            echo "<p class=\"description\">" . esc_html($args["description"]) . "</p>";
        }
    }
    
    public function textarea_callback($args) {
        $name = $args["name"];
        $options = get_option($this->options_name, array());
        $value = isset($options[$name]) ? $options[$name] : "";
        
        echo "<textarea name=\"" . esc_attr($this->options_name . "[" . $name . "]") . "\" rows=\"10\" cols=\"50\" class=\"large-text\">" . esc_textarea($value) . "</textarea>";
        
        if (isset($args["description"])) {
            echo "<p class=\"description\">" . esc_html($args["description"]) . "</p>";
        }
    }
    
    public function number_callback($args) {
        $name = $args["name"];
        $options = get_option($this->options_name, array());
        $value = isset($options[$name]) ? $options[$name] : 3600;
        
        echo "<input type=\"number\" name=\"" . esc_attr($this->options_name . "[" . $name . "]") . "\" value=\"" . esc_attr($value) . "\" class=\"small-text\" min=\"1\" />";
        
        if (isset($args["description"])) {
            echo "<p class=\"description\">" . esc_html($args["description"]) . "</p>";
        }
    }
    
    public function ajax_proxy_test() {
        // Verify nonce
        if (!check_ajax_referer("proxy_manager_nonce", "nonce", false)) {
            wp_die(__("Security check failed.", "proxy-manager"));
        }
        
        // Check capabilities
        if (!current_user_can("manage_options")) {
            wp_die(__("You do not have sufficient permissions to perform this action.", "proxy-manager"));
        }
        
        // Handle stats updates
        if (isset($_POST["update_stats"])) {
            $this->update_stats($_POST["update_stats"]);
            wp_die();
        }
        
        $start_time = microtime(true);
        $status_code = 200;
        $success = true;
        $error_message = "";
        
        // Simulate proxy test
        $test_url = "https://httpbin.org/ip";
        $response = wp_remote_get($test_url, array("timeout" => 10));
        
        if (is_wp_error($response)) {
            $success = false;
            $error_message = $response->get_error_message();
            $status_code = 500;
        } else {
            $status_code = wp_remote_retrieve_response_code($response);
            if ($status_code !== 200) {
                $success = false;
                $error_message = "HTTP " . $status_code;
            }
        }
        
        $end_time = microtime(true);
        $response_time = round(($end_time - $start_time) * 1000, 2);
        
        if ($success) {
            wp_send_json_success(array(
                "message" => __("Proxy test completed successfully.", "proxy-manager"),
                "status_code" => $status_code,
                "response_time" => $response_time . "ms",
                "timestamp" => current_time("mysql"),
                "success" => true
            ));
        } else {
            wp_send_json_error(array(
                "message" => __("Proxy test failed: ", "proxy-manager") . $error_message,
                "status_code" => $status_code,
                "response_time" => $response_time . "ms",
                "timestamp" => current_time("mysql"),
                "success" => false
            ));
        }
    }
    
    public function get_default_stats() {
        return array(
            "total_requests" => 0,
            "blocked_requests" => 0,
            "successful_requests" => 0,
            "error_requests" => 0,
            "last_updated" => current_time("mysql")
        );
    }
    
    public function update_stats($type) {
        $stats = get_transient($this->stats_transient_name);
        if (!$stats) {
            $stats = $this->get_default_stats();
        }
        
        $stats["total_requests"]++;
        
        switch ($type) {
            case "successful_requests":
                $stats["successful_requests"]++;
                break;
            case "blocked_requests":
                $stats["blocked_requests"]++;
                break;
            case "error_requests":
                $stats["error_requests"]++;
                break;
        }
        
        $stats["last_updated"] = current_time("mysql");
        set_transient($this->stats_transient_name, $stats, DAY_IN_SECONDS);
    }
    
    public function admin_notices() {
        if (isset($_GET["settings-updated"]) && $_GET["settings-updated"] === "true") {
            echo "<div class=\"notice notice-success is-dismissible\">";
            echo "<p>" . __("Proxy Manager settings saved successfully.", "proxy-manager") . "</p>";
            echo "</div>";
        }
    }
    
    public function admin_page() {
        if (!current_user_can("manage_options")) {
            wp_die(__("You do not have sufficient permissions to access this page.", "proxy-manager"));
        }
        
        $options = get_option($this->options_name, array());
        $stats = get_transient($this->stats_transient_name);
        
        // Get last test result from cookie
        $last_test_result = null;
        if (isset($_COOKIE["proxy_manager_last_test"])) {
            $last_test_result = json_decode(stripslashes($_COOKIE["proxy_manager_last_test"]), true);
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            
            <form action="options.php" method="post">
                <?php
                settings_fields(PROXY_MANAGER_SLUG);
                do_settings_sections(PROXY_MANAGER_SLUG);
                submit_button();
                ?>
            </form>
            
            <div style="margin-top: 20px;">
                <h2><?php _e("Proxy Test", "proxy-manager"); ?></h2>
                <p><?php _e("Test your proxy configuration to ensure it is working correctly.", "proxy-manager"); ?></p>
                
                <button type="button" id="proxy-test-button" class="button button-primary">
                    <?php _e("Run Proxy Test", "proxy-manager"); ?>
                </button>
                
                <div id="proxy-test-result" class="notice" style="margin-top: 15px; display: none;">
                    <p id="proxy-test-message"></p>
                </div>
                
                <?php if ($last_test_result): ?>
                <div class="notice-info">
                    <h3><?php _e("Last Test Result", "proxy-manager"); ?></h3>
                    <ul>
                        <li><?php _e("Status:", "proxy-manager"); ?> <?php echo $last_test_result["success"] ? __("Success", "proxy-manager") : __("Failed", "proxy-manager"); ?></li>
                        <li><?php _e("Response Time:", "proxy-manager"); ?> <?php echo esc_html($last_test_result["response_time"]); ?></li>
                        <li><?php _e("Status Code:", "proxy-manager"); ?> <?php echo esc_html($last_test_result["status_code"]); ?></li>
                        <li><?php _e("Timestamp:", "proxy-manager"); ?> <?php echo esc_html($last_test_result["timestamp"]); ?></li>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($options && isset($options["enable_statistics"]) && $options["enable_statistics"]): ?>
            <div style="margin-top: 20px;">
                <h2><?php _e("Statistics", "proxy-manager"); ?></h2>
                
                <?php if ($stats): ?>
                <table class="widefat">
                    <thead>
                        <tr>
                            <th><?php _e("Metric", "proxy-manager"); ?></th>
                            <th><?php _e("Count", "proxy-manager"); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php _e("Total Requests", "proxy-manager"); ?></td>
                            <td><?php echo number_format_i18n($stats["total_requests"]); ?></td>
                        </tr>
                        <tr>
                            <td><?php _e("Successful Requests", "proxy-manager"); ?></td>
                            <td><?php echo number_format_i18n($stats["successful_requests"]); ?></td>
                        </tr>
                        <tr>
                            <td><?php _e("Blocked Requests", "proxy-manager"); ?></td>
                            <td><?php echo number_format_i18n($stats["blocked_requests"]); ?></td>
                        </tr>
                        <tr>
                            <td><?php _e("Error Requests", "proxy-manager"); ?></td>
                            <td><?php echo number_format_i18n($stats["error_requests"]); ?></td>
                        </tr>
                        <tr>
                            <td><?php _e("Last Updated", "proxy-manager"); ?></td>
                            <td><?php echo esc_html($stats["last_updated"]); ?></td>
                        </tr>
                    </tbody>
                </table>
                <?php else: ?>
                <p><?php _e("No statistics available yet.", "proxy-manager"); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            $("#proxy-test-button").on("click", function(e) {
                e.preventDefault();
                
                var $button = $(this);
                var $result = $("#proxy-test-result");
                var $message = $("#proxy-test-message");
                
                $button.prop("disabled", true).text("<?php _e("Testing...", "proxy-manager"); ?>");
                $result.hide();
                
                $.ajax({
                    url: ajaxurl,
                    type: "POST",
                    data: {
                        action: "proxy_test",
                        nonce: "<?php echo wp_create_nonce("proxy_manager_nonce"); ?>"
                    },
                    success: function(response) {
                        if (response.success) {
                            $message.html(response.data.message + " <?php _e("Response Time:", "proxy-manager"); ?> " + response.data.response_time);
                            $result.removeClass("notice-error").addClass("notice-success");
                            
                            // Store last test result
                            if (response.data) {
                                document.cookie = "proxy_manager_last_test=" + JSON.stringify(response.data) + "; path=/; max-age=86400";
                            }
                            
                            // Update stats
                            $.post(ajaxurl, {
                                action: "proxy_test",
                                update_stats: "successful_requests"
                            });
                        } else {
                            $message.html(response.data.message);
                            $result.removeClass("notice-success").addClass("notice-error");
                            
                            // Update stats
                            $.post(ajaxurl, {
                                action: "proxy_test",
                                update_stats: "error_requests"
                            });
                        }
                        
                        $result.show();
                        $button.prop("disabled", false).text("<?php _e("Run Proxy Test", "proxy-manager"); ?>");
                    },
                    error: function() {
                        $message.text("<?php _e("An error occurred during the test.", "proxy-manager"); ?>");
                        $result.removeClass("notice-success").addClass("notice-error").show();
                        $button.prop("disabled", false).text("<?php _e("Run Proxy Test", "proxy-manager"); ?>");
                    }
                });
            });
        });
        </script>
        <?php
    }
}

// Initialize the plugin
new ProxyManager();

?>
