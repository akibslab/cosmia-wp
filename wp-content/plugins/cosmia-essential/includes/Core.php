<?php

/**
 * Main Plugin Class
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia;

use ThemeJunction\Cosmia\Assets\Assets;
use ThemeJunction\Cosmia\Sidebar\Sidebar_Manager;
use ThemeJunction\Cosmia\Shortcodes\Shortcode_Manager;
use ThemeJunction\Cosmia\Elementor\Elementor_Manager;
use ThemeJunction\Cosmia\Widgets\Widget_Manager;
use ThemeJunction\Cosmia\Hooks\Theme_Hooks;
use ThemeJunction\Cosmia\Options\Redux_Tracking;
use ThemeJunction\Cosmia\Options\Theme_Options;
use ThemeJunction\Cosmia\Meta_Boxes\Global_Metabox;
use ThemeJunction\Cosmia\Import\Demo_Importer;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


/**
 * Core class.
 */
final class Core {

  /**
   * Minimum Elementor Version
   *
   * @var string Minimum Elementor version required to run the plugin.
   */
  const MINIMUM_ELEMENTOR_VERSION = '3.5';

  /**
   * Minimum PHP Version
   *
   * @var string Minimum PHP version required to run the plugin.
   */
  const MINIMUM_PHP_VERSION = '8.1';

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
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    add_action('init', [$this, 'load_textdomain'], 1);
    add_action('init', [$this, 'load_helpers_on_init'], 2);
    add_action('init', [$this, 'load_frameworks_on_init'], 3);
    add_action('plugins_loaded', [$this, 'on_plugins_loaded'], 20);
  }

  /**
   * Load Textdomain
   */
  public function load_textdomain() {
    load_plugin_textdomain(
      'cosmia-essential',
      false,
      dirname(plugin_basename(COSMIA_ESSENTIAL_FILE)) . '/languages'
    );
  }

  // load helpers
  public function load_helpers_on_init() {
    $this->load_helpers();
  }

  // load frameworks
  public function load_frameworks_on_init() {
    $this->load_frameworks();
  }


  /**
   * On plugins loaded.
   */
  public function on_plugins_loaded() {
    // Check if Elementor installed and activated
    if (! did_action('elementor/loaded')) {
      add_action('admin_notices', [$this, 'admin_notice_missing_main_plugin']);
      return;
    }

    // Check for required Elementor version
    if (! version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
      add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
      return;
    }

    // Check for required PHP version
    if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
      add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
      return;
    }

    // remove cf7 p tag
    add_filter('wpcf7_autop_or_not', '__return_false');

    // Initialize core components.
    $this->init_components();
  }


  /**
   * Load global helper files
   */
  private function load_helpers() {
    require_once COSMIA_ESSENTIAL_PATH . 'includes/Helpers/Template_Helpers.php';
    require_once COSMIA_ESSENTIAL_PATH . 'includes/Options/Option_Functions.php';
  }


  /**
   * Load plugin frameworks
   */
  private function load_frameworks() {
    if (! class_exists('Redux')) {
      require_once COSMIA_ESSENTIAL_FRAMEWORK_PATH . 'redux-core/framework.php';
    }
    if (! class_exists('RW_Meta_Box')) {
      require_once COSMIA_ESSENTIAL_FRAMEWORK_PATH . 'meta-box/meta-box.php';
    }
    if (! class_exists('MB_Conditional_Logic')) {
      if (file_exists(COSMIA_ESSENTIAL_FRAMEWORK_PATH . 'meta-box/addons/meta-box-conditional-logic/meta-box-conditional-logic.php')) {
        require_once COSMIA_ESSENTIAL_FRAMEWORK_PATH . 'meta-box/addons/meta-box-conditional-logic/meta-box-conditional-logic.php';
      }
    }

    if (class_exists('RW_Meta_Box') && is_admin()) {
      Global_Metabox::instance();
    }

    // Override Redux tracking with empty stub
    Redux_Tracking::get_instance();

    if (class_exists('ReduxFramework')) {
      // Initialize theme options
      Theme_Options::instance();

      // Load styling option
      require_once COSMIA_ESSENTIAL_PATH . 'includes/Options/styling-options.php';
    }
  }


  /**
   * Initialize plugin components.
   */
  private function init_components() {
    Sidebar_Manager::instance();
    Shortcode_Manager::instance();
    Assets::instance();

    Widget_Manager::instance();

    if (did_action('elementor/loaded')) {
      Elementor_Manager::instance();
    }

    Theme_Hooks::instance();

    Demo_Importer::instance();
  }

  /**
   * Run on plugin activation
   */
  public static function on_activate() {
    self::set_elementor_defaults();
  }

  /**
   * Override Elementor default options
   */
  private static function set_elementor_defaults() {
    update_option('elementor_disable_color_schemes', 'yes');
    update_option('elementor_disable_typography_schemes', 'yes');
    update_option('elementor_experiment-e_font_icon_svg', 'inactive');
    update_option('elementor_unfiltered_files_upload', '1');
  }


  /**
   * Admin notice
   *
   * Warning when the site doesn't have Elementor installed or activated.
   */
  public function admin_notice_missing_main_plugin() {
    if (! current_user_can('activate_plugins')) {
      return;
    }

    $plugin_slug = 'elementor';
    $plugin_file = 'elementor/elementor.php';

    // Check if Elementor is installed but not active.
    if (file_exists(WP_PLUGIN_DIR . '/' . $plugin_file)) {
      $button_text = __('Activate Elementor', 'cosmia-essential');
      $button_link = wp_nonce_url(
        add_query_arg(
          [
            'action' => 'activate',
            'plugin' => $plugin_file,
          ],
          admin_url('plugins.php')
        ),
        'activate-plugin_' . $plugin_file
      );

      $message = sprintf(
        /* translators: 1: Plugin name 2: Elementor */
        esc_html__('%1$s requires %2$s to be activated. Please activate %2$s to continue.', 'cosmia-essential'),
        '<strong>' . esc_html__('Cosmia Essential', 'cosmia-essential') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'cosmia-essential') . '</strong>'
      );
    } else {
      $button_text = __('Install Elementor', 'cosmia-essential');
      $button_link = wp_nonce_url(
        add_query_arg(
          [
            'action' => 'install-plugin',
            'plugin' => $plugin_slug,
          ],
          admin_url('update.php')
        ),
        'install-plugin_' . $plugin_slug
      );

      $message = sprintf(
        /* translators: 1: Plugin name 2: Elementor */
        esc_html__('%1$s requires %2$s to be installed and activated. Please install %2$s to continue.', 'cosmia-essential'),
        '<strong>' . esc_html__('Cosmia Essential', 'cosmia-essential') . '</strong>',
        '<strong>' . esc_html__('Elementor', 'cosmia-essential') . '</strong>'
      );
    }

    printf(
      '<div class="notice notice-error is-dismissible"><p>%s</p><p><a href="%s" class="button-primary">%s</a></p></div>',
      wp_kses_post($message),
      esc_url($button_link),
      esc_html($button_text)
    );
  }

  /**
   * Admin notice
   *
   * Warning when the site doesn't have a minimum required Elementor version.
   */
  public function admin_notice_minimum_elementor_version() {
    if (! current_user_can('update_plugins')) {
      return;
    }

    $message = sprintf(
      /* translators: 1: Plugin name 2: Elementor 3: Required Elementor version 4: Current Elementor version */
      esc_html__('%1$s requires %2$s version %3$s or higher. You are running version %4$s. Please update %2$s.', 'cosmia-essential'),
      '<strong>' . esc_html__('Cosmia Essential', 'cosmia-essential') . '</strong>',
      '<strong>' . esc_html__('Elementor', 'cosmia-essential') . '</strong>',
      self::MINIMUM_ELEMENTOR_VERSION,
      ELEMENTOR_VERSION
    );

    $update_link = wp_nonce_url(
      self_admin_url('update.php?action=upgrade-plugin&plugin=elementor/elementor.php'),
      'upgrade-plugin_elementor/elementor.php'
    );

    printf(
      '<div class="notice notice-warning is-dismissible"><p>%s</p><p><a href="%s" class="button-primary">%s</a></p></div>',
      wp_kses_post($message),
      esc_url($update_link),
      esc_html__('Update Elementor', 'cosmia-essential')
    );
  }

  /**
   * Admin notice
   *
   * Warning when the site doesn't have a minimum required PHP version.
   */
  public function admin_notice_minimum_php_version() {
    if (isset($_GET['activate'])) {
      unset($_GET['activate']);
    }

    $message = sprintf(
      /* translators: 1: Plugin name 2: PHP 3: Required PHP version */
      esc_html__('"%1$s" requires "%2$s" version %3$s or higher. You are running version %4$s. Please update %2$s.', 'cosmia-essential'),
      '<strong>' . esc_html__('Cosmia Essential', 'cosmia-essential') . '</strong>',
      '<strong>' . esc_html__('PHP', 'cosmia-essential') . '</strong>',
      self::MINIMUM_PHP_VERSION,
      PHP_VERSION
    );

    printf('<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', wp_kses_post($message));
  }
}
