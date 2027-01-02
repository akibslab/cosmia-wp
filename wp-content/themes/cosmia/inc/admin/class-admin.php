<?php

/**
 * Theme admin class
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class TJN_Admin {
  public static $instance;
  private $template_path = TJN_ADMIN . 'views/';
  public $license_message;
  public $show_message = false;
  public $slug = 'cosmia_dashboard';

  public function __construct() {
    add_action('admin_menu', [$this, 'tjn_register_admin_pages']);
    add_action('admin_menu', [$this, 'tjn_remove_parent_menu']);
    add_action('after_switch_theme', [$this, 'tjn_theme_activated']);

    // https://github.com/elementor/elementor/issues/6022
    add_action('admin_init', function () {
      if (did_action('elementor/loaded')) {
        remove_action('admin_init', [\Elementor\Plugin::$instance->admin, 'maybe_redirect_to_getting_started']);
      }
    }, 1);
  }

  public static function instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  public function tjn_register_admin_pages() {
    $sub_menus = [];

    $current_theme = wp_get_theme();
    if ($current_theme->parent()) {
      $themeName = $current_theme->parent()->get('Name');
    } else {
      $themeName = $current_theme->get('Name');
    }

    add_menu_page(
      $themeName,
      $themeName,
      'manage_options',
      $this->slug,
      '',
      TJN_IMAGE_URI . 'admin/dashboard-icon.svg',
      '4'
    );

    $sub_menus['get-started'] = [
      'cosmia_dashboard',
      esc_html__('Get Started', 'cosmia'),
      esc_html__('Get Started', 'cosmia'),
      'manage_options',
      'cosmia_get-started',
      [$this, 'get_started'],
    ];


    if (class_exists('\Theme Junction\Cosmia\Core') && class_exists('OCDI_Plugin')) {
      $sub_menus['demo-import'] = [
        'cosmia_dashboard',
        esc_html__('Demo Import', 'cosmia'),
        esc_html__('Demo Import', 'cosmia'),
        'manage_options',
        admin_url('themes.php?page=one-click-demo-import'),
      ];
    }

    $sub_menus['status'] = [
      'cosmia_dashboard',
      esc_html__('Status', 'cosmia'),
      esc_html__('Status', 'cosmia'),
      'manage_options',
      'cosmia_status',
      [$this, 'status'],
    ];

    if (class_exists('\Theme Junction\Cosmia\Core')) {
      $sub_menus['feedback'] = [
        'cosmia_dashboard',
        esc_html__('Feedback', 'cosmia'),
        esc_html__('Feedback', 'cosmia'),
        'manage_options',
        'cosmia_feedback',
        [$this, 'feedback'],
      ];
    }

    $sub_menus = apply_filters('cosmia_after_licensed_sub_menus', $sub_menus, 20);

    if ($sub_menus) {
      foreach ($sub_menus as $sub_menu) {
        call_user_func_array('add_submenu_page', $sub_menu);
      }
    }
  }

  public function get_started() {
    require_once $this->template_path . 'get-started.php';
  }

  public function status() {
    require_once $this->template_path . 'status.php';
  }

  public function feedback() {
    if (has_action('tjn_cosmia_render_feedback')) {
      do_action('tjn_cosmia_render_feedback');
    }
  }

  // Remove parent menu
  public function tjn_remove_parent_menu() {
    global $submenu;
    unset($submenu['cosmia_dashboard'][0]);
  }

  // Redirect after theme activated
  public function tjn_theme_activated() {
    if (isset($_GET['activated'])) {
      wp_safe_redirect(admin_url('admin.php?page=cosmia_get-started'));
      exit;
    }
  }
}
return TJN_Admin::instance();
