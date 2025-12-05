# CtoNew WordPress Plugin

A WordPress plugin with configurable whitelist/blacklist functionality and caching support.

## Features

- Configurable enabled/disabled flag
- Whitelist and blacklist management
- Caching with configurable TTL (Time To Live)
- Full internationalization support
- Follows WordPress coding standards (PHPCS)

## Plugin Structure

```
ctonew/
├── ctonew.php                          # Main plugin file with headers and bootstrap
├── includes/                            # Core plugin classes
│   ├── class-ctonew.php                # Main plugin class
│   ├── class-ctonew-activator.php      # Plugin activation handler
│   ├── class-ctonew-deactivator.php    # Plugin deactivation handler
│   ├── class-ctonew-loader.php         # Hooks and filters loader
│   ├── class-ctonew-autoloader.php     # Autoloader for plugin classes
│   └── class-ctonew-i18n.php           # Internationalization handler
├── assets/                              # Frontend assets
│   ├── css/                            # Stylesheets
│   ├── js/                             # JavaScript files
│   └── images/                         # Images
├── languages/                           # Translation files
│   └── ctonew.pot                      # Translation template
└── README.md                           # This file
```

## Installation

1. Upload the `ctonew` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress

## Default Options

On activation, the plugin creates the following default options:

- `enabled`: `true` - Plugin is enabled by default
- `whitelist`: `[]` - Empty whitelist array
- `blacklist`: `[]` - Empty blacklist array
- `cache_ttl`: `3600` - Cache TTL of 1 hour (in seconds)
- `version`: Current plugin version

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher

## License

GPL v2 or later

## Authors

CtoNew Team
