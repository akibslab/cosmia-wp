<?php

/**
 * Widget manager.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Widgets;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Widget_Manager class.
 */
class Widget_Manager {

  /**
   * Instance.
   */
  private static $instance = null;

  /**
   * Get instance.
   */
  public static function instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  private function __construct() {
    add_action('widgets_init', [$this, 'register_widgets']);
  }


  /**
   * Register Widgets
   */
  public function register_widgets() {

    $widget_path = COSMIA_ESSENTIAL_WIDGET_PATH . 'Items/';

    // Load all widget files
    foreach (glob($widget_path . '*.php') as $file) {
      if (is_readable($file)) {
        require_once $file;
      }
    }

    // Register all widget classes dynamically
    foreach (get_declared_classes() as $class) {

      // Only load your plugin widgets
      if (strpos($class, 'ThemeJunction\\Cosmia\\Widgets\\Items\\') === 0) {

        // Make sure it's a valid WP_Widget
        if (is_subclass_of($class, \WP_Widget::class)) {
          register_widget($class);
        }
      }
    }
  }
}
