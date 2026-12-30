<?php

/**
 * Assets management.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Assets;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Assets Handler
 */
class Assets {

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
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets'], 20);
    add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
  }

  /**
   * Enqueue frontend assets.
   */
  public function enqueue_frontend_assets() {
    wp_enqueue_style('tjn-fonts', COSMIA_ESSENTIAL_LIB_URL . 'fonts/fonts.css', [], COSMIA_ESSENTIAL_VERSION);

    // CSS
    wp_enqueue_style('tjn-icons', COSMIA_ESSENTIAL_ASSETS_URL . 'css/icons/frontend-icons.min.css', [], COSMIA_ESSENTIAL_VERSION);
    wp_enqueue_style('tjn-frontend', COSMIA_ESSENTIAL_ASSETS_URL . 'css/frontend/frontend.min.css', [], COSMIA_ESSENTIAL_VERSION);

    // JS
    foreach (self::get_library_scripts() as $key => $script) {
      wp_enqueue_script($script['handler'], COSMIA_ESSENTIAL_LIB_URL . $script['src'], $script['dep'], $script['version'], $script['arg']);
    }

    wp_enqueue_script('tjn-back-to-top', COSMIA_ESSENTIAL_ASSETS_URL . 'js/frontend/backtotop.min.js', ['jquery'], COSMIA_ESSENTIAL_VERSION, true);
    wp_enqueue_script('tjn-frontend', COSMIA_ESSENTIAL_ASSETS_URL . 'js/frontend/frontend.min.js', ['jquery', 'elementor-frontend'], COSMIA_ESSENTIAL_VERSION, true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
      wp_enqueue_script('comment-reply');
    }
  }

  /**
   * Enqueue Admin Assets
   */
  public function enqueue_admin_assets($hook) {
    // Admin CSS
    wp_enqueue_style('tjn-admin', COSMIA_ESSENTIAL_ASSETS_URL . 'css/admin/admin.min.css', [], COSMIA_ESSENTIAL_VERSION);

    // Admin JS
    wp_enqueue_script('tjn-admin', COSMIA_ESSENTIAL_ASSETS_URL . 'js/admin/admin.min.js', ['jquery'], COSMIA_ESSENTIAL_VERSION, true);

    wp_localize_script(
      'tjn-admin',
      'tjn_admin_vars',
      [
        'nonce'        => wp_create_nonce('tjn-admin-nonce'),
        'ajaxurl'      => admin_url('admin-ajax.php'),
      ]
    );
  }

  /**
   * Function library_scripts
   */
  private static function get_library_scripts() {
    return [
      'gsap'         => [
        'handler' => 'gsap',
        'src'     => 'gsap/gsap.min.js',
        'dep'     => ['wp-mediaelement'],
        'version' => '3.15.1',
        'arg'     => true,
      ],
      'scroll-trigger'      => [
        'handler' => 'scroll-trigger',
        'src'     => 'gsap/gsap-scroll-trigger.min.js',
        'dep'     => ['gsap'],
        'version' => '3.15.1',
        'arg'     => true,
      ],
      'scroll-smoother'      => [
        'handler' => 'scroll-smoother',
        'src'     => 'gsap/gsap-scroll-smoother.min.js',
        'dep'     => ['gsap'],
        'version' => '3.15.1',
        'arg'     => true,
      ],
      'scroll-to-plugin'      => [
        'handler' => 'scroll-to-plugin',
        'src'     => 'gsap/gsap-scroll-to-plugin.min.js',
        'dep'     => ['gsap'],
        'version' => '3.15.1',
        'arg'     => true,
      ],
      'split-text'      => [
        'handler' => 'split-text',
        'src'     => 'gsap/gsap-split-text.min.js',
        'dep'     => ['gsap'],
        'version' => '3.15.1',
        'arg'     => true,
      ],
    ];
  }
}
