# Proxy Manager Plugin

A WordPress plugin that provides an admin settings panel for proxy configuration with statistics and testing capabilities.

## Features

- **Admin Settings Panel**: Located under Settings → Proxy Manager
- **Capability Checks**: Only users with `manage_options` can access the settings
- **Security**: Nonce verification and proper sanitization of all inputs
- **Settings API**: Uses WordPress Settings API for persistent configuration
- **Proxy Configuration**:
  - Enable/disable proxy toggle
  - Whitelist/blacklist textareas for domain filtering
  - Cache TTL configuration
  - Statistics logging toggle
- **AJAX Proxy Test**: Test proxy connectivity with real-time feedback
- **Statistics Dashboard**: Displays request counts and status information
- **Transient-based Storage**: Statistics stored in WordPress transients

## Settings

- **Enable Proxy**: Toggle to enable or disable proxy functionality
- **Whitelist**: Enter one domain per line to allow through the proxy
- **Blacklist**: Enter one domain per line to block by the proxy
- **Cache TTL**: Time to live for cached proxy requests (in seconds)
- **Enable Statistics Logging**: Toggle to enable/disable request statistics

## Testing

The plugin includes an AJAX-powered proxy test feature that:
- Tests proxy connectivity
- Displays response time and status code
- Updates statistics based on test results
- Shows last test result information

## Statistics

When statistics logging is enabled, the plugin tracks:
- Total requests
- Successful requests
- Blocked requests
- Error requests
- Last updated timestamp

## Security

- All admin pages require `manage_options` capability
- AJAX endpoints use nonce verification
- All user inputs are properly sanitized
- Settings are stored using WordPress Settings API
- Output is properly escaped

## Installation

1. Upload the `proxy-manager.php` file to your WordPress plugins directory
2. Activate the plugin through the WordPress admin panel
3. Navigate to Settings → Proxy Manager to configure the plugin

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher

## License

This plugin is released under the GPL v2 or later license.
