<?php

/**
 * Theme Extra Sidebars
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Sidebar;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Sidebar_Manager {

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
    add_action('widgets_init', [$this, 'register_sidebars']);
  }

  /**
   * register sidebars
   */
  public function register_sidebars() {

    // page sidebar
    register_sidebar([
      'name'          => esc_html__('Page Sidebar', 'cosmia-essential'),
      'id'            => 'page-sidebar',
      'before_widget' => '<div id="%1$s" class="tjn_sidebar_widget %2$s">',
      'after_widget'  => '</div>',
      'before_title'  => '<h2 class="sidebar_title">',
      'after_title'   => '</h2>',
    ]);
  }
}
