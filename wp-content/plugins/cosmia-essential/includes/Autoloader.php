<?php

/**
 * Plugin Autoloader
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Autoloader {

  /**
   * Register autoloader
   */
  public static function register() {
    spl_autoload_register([__CLASS__, 'autoload']);
  }

  /**
   * Autoload classes based on PSR-4.
   *
   * @param string $class Fully qualified class name.
   */
  public static function autoload($class) {
    $prefix = 'ThemeJunction\\Cosmia\\';

    // Does the class use the namespace prefix?
    if (strpos($class, $prefix) !== 0) {
      return;
    }

    // Remove the prefix
    $relative_class = substr($class, strlen($prefix));

    // Convert namespace separators to directory separators
    $file = COSMIA_ESSENTIAL_PATH . 'includes/' . str_replace('\\', '/', $relative_class) . '.php';

    // If file exists, require it
    if (file_exists($file)) {
      require_once $file;
    }
  }
}
