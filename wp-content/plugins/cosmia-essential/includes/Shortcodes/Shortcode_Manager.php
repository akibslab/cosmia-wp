<?php

/**
 * Theme Shortcodes
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Shortcodes;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Shortcode_Manager {

  /**
   * Instance.
   *
   * @var Core
   */
  private static $instance = null;


  /**
   * Get instance.
   *
   * @return Core
   */
  public static function instance() {
    if (null === self::$instance) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  private function __construct() {
    add_action('init', [$this, 'register_shortcodes']);
  }

  /**
   * Register plugin shortcodes
   */
  public function register_shortcodes() {
    add_shortcode('year', [$this, 'year_shortcode']);
  }

  /**
   * [year]
   */
  public function year_shortcode() {
    return wp_date('Y');
  }
}
