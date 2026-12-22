<?php
/**
 * Configuration overrides for WP_ENV === 'development'
 */

use Roots\WPConfig\Config;

Config::define('SAVEQUERIES', true);
Config::define('WP_DEBUG', true);
Config::define('WP_DEBUG_DISPLAY', true);
Config::define('WP_DISABLE_FATAL_ERROR_HANDLER', true);
Config::define('SCRIPT_DEBUG', true);

ini_set('display_errors', '1');

// Enable plugin and theme updates and installation from the admin
Config::define('DISALLOW_FILE_MODS', false);

// HACK for local dev
if (in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true) && !defined('WP_CLI') && isset($_SERVER['HTTP_HOST'])) {
    if (in_array(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), ['/wp/wp-admin/', '/wp/wp-admin'], true)) {
        header('Location: /wp/wp-admin/index.php');
        exit();
    }
}
