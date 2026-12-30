<?php

/**
 * Plugin Name: Cosmia Essential
 * Plugin URI: https://cosmia.themejunction.net/
 * Description: Essential plugin for the Cosmia WordPress Theme.
 * Version: 1.0.0
 * Author: Theme Junction
 * Author URI: https://themejunction.net/
 * Text Domain: cosmia-essential
 * Domain Path: /languages
 * License: GPL v2 or later
 * 
 * Elementor requires at least: 3.5
 * 
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

define('COSMIA_ESSENTIAL_VERSION', '1.0.0');
define('COSMIA_ESSENTIAL_FILE', __FILE__);
define('COSMIA_ESSENTIAL_PATH', plugin_dir_path(__FILE__));
define('COSMIA_ESSENTIAL_URL', plugin_dir_url(__FILE__));
define('COSMIA_ESSENTIAL_ASSETS_URL', COSMIA_ESSENTIAL_URL . 'assets/');
define('COSMIA_ESSENTIAL_LIB_URL', COSMIA_ESSENTIAL_URL . 'assets/lib/');
define('COSMIA_ESSENTIAL_IMAGE_URL', COSMIA_ESSENTIAL_URL . 'assets/images/');
define('COSMIA_ESSENTIAL_TEMPLATES_PATH', COSMIA_ESSENTIAL_PATH . 'templates/');
define('COSMIA_ESSENTIAL_FRAMEWORK_PATH', COSMIA_ESSENTIAL_PATH . 'includes/Framework/');
define('COSMIA_ESSENTIAL_ELEMENTOR_PATH', COSMIA_ESSENTIAL_PATH . 'includes/Elementor/');
define('COSMIA_ESSENTIAL_WIDGET_PATH', COSMIA_ESSENTIAL_PATH . 'includes/Widgets/');

/*
 * Autoloader
 */
require_once COSMIA_ESSENTIAL_PATH . 'includes/Autoloader.php';
\ThemeJunction\Cosmia\Autoloader::register();


/**
 * Activation hook
 */
register_activation_hook(
  COSMIA_ESSENTIAL_FILE,
  ['\ThemeJunction\Cosmia\Core', 'on_activate']
);


/*
 * Initialize plugin
 */
add_action('plugins_loaded', function () {
  if (class_exists('\\ThemeJunction\\Cosmia\\Core')) {
    \ThemeJunction\Cosmia\Core::instance();
  }
});
