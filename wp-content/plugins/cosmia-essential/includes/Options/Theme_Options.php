<?php

/**
 * Theme Options - Redux Configuration
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Options;

use Redux;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Theme_Options {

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
   * Option name (opt_name)
   */
  private string $opt_name = 'cosmia_options';

  /**
   * Constructor.
   */
  public function __construct() {
    $this->initialize_redux();
  }

  /**
   * Initialize Redux.
   */
  public function initialize_redux() {
    if (!class_exists('Redux')) {
      return;
    }

    $this->set_args();
    $this->load_fields();
  }

  /**
   * Set Redux arguments.
   */
  private function set_args() {
    $current_theme = wp_get_theme();

    if ($current_theme->parent()) {
      $theme         = $current_theme->parent();
      $theme_name    = $theme->get('Name');
      $theme_version = $theme->get('Version');
    } else {
      $theme_name    = $current_theme->get('Name');
      $theme_version = $current_theme->get('Version');
    }

    $args = [
      'opt_name'           => $this->opt_name,
      'display_name'       => $theme_name,
      'display_version'    => $theme_version,
      'menu_type'          => 'submenu',
      'allow_sub_menu'     => true,
      'menu_title'         => esc_html__('Theme Options', 'cosmia-essential'),
      'page_title'         => esc_html__('Theme Options', 'cosmia-essential'),
      'admin_bar'          => true,
      'admin_bar_icon'     => 'dashicons-portfolio',
      'admin_bar_priority' => 50,
      'global_variable'    => '',
      'dev_mode'           => false,
      'update_notice'      => false,
      'customizer'         => false,
      'page_parent'        => 'cosmia_dashboard',
      'page_permissions'   => 'manage_options',
      'page_slug'          => $this->opt_name,
      'save_defaults'      => true,
      'default_show'       => false,
      'default_mark'       => '',
      'show_import_export' => true,
      'output'             => true,
      'footer_credit'      => '&nbsp;',
      'output_tag'         => true,
      'use_cdn'            => true,
      'hints'              => [
        'icon'          => 'el el-question-sign',
        'icon_position' => 'right',
        'icon_color'    => 'lightgray',
        'icon_size'     => 'normal',
        'tip_style'     => [
          'color'   => 'red',
          'shadow'  => true,
          'rounded' => false,
          'style'   => '',
        ],
        'tip_position'  => [
          'my' => 'top left',
          'at' => 'bottom right',
        ],
        'tip_effect'    => [
          'show' => [
            'effect'   => 'slide',
            'duration' => '500',
            'event'    => 'mouseover',
          ],
          'hide' => [
            'effect'   => 'slide',
            'duration' => '500',
            'event'    => 'click mouseleave',
          ],
        ],
      ],
      'share_icons'        => [
        [
          'url'   => '#',
          'title' => 'Like us on Facebook',
          'icon'  => 'el el-facebook',
        ],
        [
          'url'   => '#',
          'title' => 'Follow us on Twitter',
          'icon'  => 'el el-twitter',
        ],
      ],
    ];

    Redux::set_args($this->opt_name, $args);

    // Force disable dev_mode
    // Load the code editor from the plugin instead of a CDN.
    add_filter('redux/' . $this->opt_name . 'fields/ace/script', function () {
      return COSMIA_ESSENTIAL_LIB_URL . 'ace/ace.min.js';
    });

    // Force disable dev_mode
    add_filter('redux/options/' . $this->opt_name . '/args', function ($args) {
      $args['dev_mode'] = false;
      return $args;
    });

    // Remove Redux standalone plugin notice
    add_action('redux/loaded', function () {
      if (class_exists('ReduxFrameworkPlugin')) {
        remove_action('admin_notices', [ReduxFrameworkPlugin::instance(), 'admin_notices']);
      }
    });
  }

  /**
   * Load Redux field config files.
   */
  private function load_fields() {
    $fields_path = COSMIA_ESSENTIAL_PATH . 'includes/Options/Fields/';

    $fields = [
      'general',
      'logos-favicon',
      'typography',
      'styling',
      'header',
      'page-header',
      'blog',
      'footer',
      '404',
      'custom-code',
    ];

    foreach ($fields as $field) {
      $file = $fields_path . $field . '.php';
      if (file_exists($file)) {
        require_once $file;
      }
    }
  }
}
