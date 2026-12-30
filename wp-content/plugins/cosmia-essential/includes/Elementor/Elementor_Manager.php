<?php

/**
 * Elementor manager.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor;

use ThemeJunction\Cosmia\Elementor\Extensions\Animation;
use ThemeJunction\Cosmia\Elementor\Extensions\Backdrop_Filter;
use ThemeJunction\Cosmia\Elementor\Extensions\Text_Animation;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Elementor_Manager class.
 */
class Elementor_Manager {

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
    // Load extensions for Elementor widgets functionality
    add_action('elementor/init', [$this, 'init_extensions']);

    // Register custom category
    add_action('elementor/elements/categories_registered', [$this, 'register_categories']);

    // Register Elementor Widgets
    add_action('elementor/widgets/register', [$this, 'register_widgets']);

    // Register custom icons
    add_filter('elementor/icons_manager/additional_tabs', [$this, 'register_custom_icons_tab']);

    // Enqueue Editor Styles
    add_action('elementor/editor/after_enqueue_styles', [$this, 'enqueue_editor_styles']);

    // Enqueue Editor Scripts
    add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_editor_scripts']);

    // Register Frontend Styles
    add_action('elementor/frontend/after_register_styles', [$this, 'register_frontend_styles']);

    // Register Frontend Scripts
    add_action('elementor/frontend/after_register_scripts', [$this, 'register_frontend_scripts']);
  }


  /**
   * Initialize Extensions
   */
  public function init_extensions() {
    Animation::instance();
    Text_Animation::instance();
    Backdrop_Filter::instance();
  }


  /**
   * Register Custom Categories
   */
  public function register_categories($elements_manager) {
    // Get all existing categories
    $all_categories = $elements_manager->get_categories();

    // Extract the 'layout' category first
    $layout_category = [];
    if (isset($all_categories['layout'])) {
      $layout_category['layout'] = $all_categories['layout'];
      unset($all_categories['layout']); // Remove it from the rest
    }

    // Define custom categories
    $custom_categories = [
      'cosmia-essential' => [
        'title' => esc_html__('Cosmia Essential', 'cosmia-essential'),
        'icon'  => 'eicon-code',
      ],
    ];

    // Merge in desired order: layout → custom → remaining
    $final_categories = array_merge($layout_category, $custom_categories, $all_categories);

    // Apply the final category list
    $set_categories = function ($categories) {
      $this->categories = $categories;
    };

    $set_categories->call($elements_manager, $final_categories);
  }


  /**
   * Auto-register widgets, supports dependencies and subfolders
   */
  public function register_widgets($widgets_manager) {

    $widgets_path = trailingslashit(COSMIA_ESSENTIAL_ELEMENTOR_PATH . 'Widgets');

    $iterator = new \RecursiveIteratorIterator(
      new \RecursiveDirectoryIterator(
        $widgets_path,
        \FilesystemIterator::SKIP_DOTS
      )
    );

    foreach ($iterator as $file) {

      if (! $file->isFile() || 'php' !== strtolower($file->getExtension())) {
        continue;
      }

      // Full file path
      $file_path = $file->getPathname();

      // Normalize slashes for ALL OS
      $file_path = wp_normalize_path($file_path);
      $widgets_path_normalized = wp_normalize_path($widgets_path);

      // Relative path
      $relative_path = str_replace(
        $widgets_path_normalized,
        '',
        $file_path
      );

      // Remove leading slash
      $relative_path = ltrim($relative_path, '/');

      // Convert path to namespace
      $class_path = str_replace(
        ['/', '.php'],
        ['\\', ''],
        $relative_path
      );

      // Final class
      $full_class = '\\ThemeJunction\\Cosmia\\Elementor\\Widgets\\' . $class_path;

      // Skip if class not found
      if (! class_exists($full_class)) {
        continue;
      }

      $widget_instance = new $full_class();

      // Optional dependency check
      if (
        property_exists($widget_instance, 'required_plugins') &&
        is_array($widget_instance->required_plugins)
      ) {

        $skip = false;

        foreach ($widget_instance->required_plugins as $dependency) {

          if (
            ! class_exists($dependency) &&
            ! function_exists($dependency)
          ) {
            $skip = true;
            break;
          }
        }

        if ($skip) {
          continue;
        }
      }

      // Register widget
      $widgets_manager->register($widget_instance);
    }
  }


  /**
   * Register Custom Icons
   */
  public function register_custom_icons_tab($tabs = []) {
    $tabs['tjn-icons'] = [
      'name'          => 'tjn-icons',
      'label'         => esc_html__('Cosmia Icons', 'cosmia-essential'),
      'labelIcon'     => 'eicon-shape',
      'prefix'        => 'tjni-',
      'displayPrefix' => 'tjn-icon',
      'url'           => COSMIA_ESSENTIAL_ASSETS_URL . '/css/icons/frontend-icons.min.css',
      'fetchJson'     => COSMIA_ESSENTIAL_ASSETS_URL . '/fonts/frontend-icons/frontend-icons.json',
      'ver'           => '1.0.0',
    ];

    return $tabs;
  }


  /**
   * Enqueue Editor Style
   */
  public function enqueue_editor_styles() {
    wp_enqueue_style('tjn-elementor-editor', COSMIA_ESSENTIAL_ASSETS_URL . 'css/editor/el-editor.min.css', [], COSMIA_ESSENTIAL_VERSION);
  }

  /**
   * Enqueue Editor Scripts
   */
  public function enqueue_editor_scripts() {
    wp_enqueue_script('tjn-elementor-editor', COSMIA_ESSENTIAL_ASSETS_URL . 'js/editor/el-editor.min.js', ['jquery', 'elementor-editor'], COSMIA_ESSENTIAL_VERSION, true);
  }

  /**
   * Register Frontend Styles
   */
  public function register_frontend_styles() {
    foreach (self::get_library_styles() as $key => $style) {
      wp_register_style($style['handler'],  COSMIA_ESSENTIAL_LIB_URL . $style['src'], $style['dep'], $style['version'], $style['media']);
    }

    foreach (self::get_widget_styles() as $key => $style) {
      wp_register_style($style['handler'],  COSMIA_ESSENTIAL_ASSETS_URL . 'css/' . $style['src'], $style['dep'], $style['version'], $style['media']);
    }
  }

  /**
   * Register Frontend Scripts
   */
  public function register_frontend_scripts() {
    foreach (self::get_library_scripts() as $key => $script) {
      wp_register_script($script['handler'], COSMIA_ESSENTIAL_LIB_URL . $script['src'], $script['dep'], $script['version'], $script['arg']);
    }

    foreach (self::get_widget_scripts() as $key => $script) {
      wp_register_script($script['handler'], COSMIA_ESSENTIAL_ASSETS_URL . 'js/' . $script['src'], $script['dep'], $script['version'], $script['arg']);
    }
  }

  /**
   * Function library_styles
   */
  private static function get_library_styles() {
    return [
      // 'glightbox'         => [
      //   'handler' => 'glightbox',
      //   'src'     => 'glightbox/glightbox.min.css',
      //   'dep'     => [],
      //   'version' => '3.2.0',
      //   'media'   => 'all',
      // ],
    ];
  }

  /**
   * Function library_scripts
   */
  private static function get_library_scripts() {
    return [
      // 'glightbox'         => [
      //   'handler' => 'glightbox',
      //   'src'     => 'glightbox/glightbox.min.js',
      //   'dep'     => [],
      //   'version' => '3.2.0',
      //   'arg'     => true,
      // ],
    ];
  }


  /**
   * Function widget_style
   */
  private static function get_widget_styles() {
    return [
      'section-title'         => [
        'handler' => 'tjn-section-title',
        'src'     => 'widgets/section-title.min.css',
        'dep'     => [],
        'version' => false,
        'media'   => 'all',
      ],
    ];
  }

  /**
   * Function widget_scripts
   */
  private static function get_widget_scripts() {
    return [
      'accordion'          => [
        'handler' => 'tjn-accordion',
        'src'     => 'widgets/accordion.min.js',
        'dep'     => ['jquery'],
        'version' => false,
        'arg'     => true,
      ],
    ];
  }
}
