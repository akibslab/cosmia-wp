<?php

/**
 * Demo Importer
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Import;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

use TJN_Admin;

class Demo_Importer {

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
  public function __construct() {
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    // Filter hooks
    add_filter('ocdi/import_files', [$this, 'tjn_import_files']);
    add_filter('ocdi/disable_pt_branding', '__return_true');
    add_filter('ocdi/plugin_page_setup', [$this, 'tjn_oneclick_admin_page']);
    add_filter('ocdi/confirmation_dialog_options', [$this, 'tjn_ocdi_confirmation_dialog_options'], 10, 1);
    add_filter('ocdi/plugin_intro_text', [$this, 'tjn_ocdi_plugin_intro_text']);

    // Action hooks
    add_action('ocdi/after_import', [$this, 'tjn_import_menu_setup']);
    add_action('ocdi/after_import', [$this, 'tjn_import_page_setup']);
    add_action('ocdi/after_import', [$this, 'tjn_import_elementor_kit']);
  }

  /**
   * Demo import files
   */
  public function tjn_import_files() {
    $base = COSMIA_ESSENTIAL_PATH . 'demo-data/';

    $contents_demo   = $base . 'contents-demo.xml';
    $widget_settings = $base . 'widget-settings.wie';
    $customizer_data = $base . 'customizer-data.dat';
    $redux_options = $base . 'redux-options.json';

    return [
      // Home 1 Setup
      [
        'import_file_name'             => 'Home One',
        'categories'                   => ['Multipage'],
        'local_import_file'            => $contents_demo,
        'local_import_widget_file'     => $widget_settings,
        'local_import_customizer_file' => $customizer_data,
        'local_import_redux'           => [
          [
            'file_path'   => $redux_options,
            'option_name' => 'cosmia_options',
          ],
        ],
        'import_preview_image_url'     => COSMIA_ESSENTIAL_URL . "demo-data/preview/home-1.jpg",
        'preview_url'                  => 'https://cosmia.themejunction.net/',
        'import_notice'                => wp_kses_post("Importing may take a few minutes. <strong>After importing, please update your permalinks.</strong>"),
      ],
      // Home 2 Setup
      [
        'import_file_name'             => 'Home Two',
        'categories'                   => ['Multipage'],
        'local_import_file'            => $contents_demo,
        'local_import_widget_file'     => $widget_settings,
        'local_import_customizer_file' => $customizer_data,
        'local_import_redux'           => [
          [
            'file_path'   => $redux_options,
            'option_name' => 'cosmia_options',
          ],
        ],
        'import_preview_image_url'     => COSMIA_ESSENTIAL_URL . "demo-data/preview/home-2.jpg",
        'preview_url'                  => 'https://cosmia.themejunction.net/home-two/',
        'import_notice'                => wp_kses_post("Importing may take a few minutes. <strong>After importing, please update your permalinks.</strong>"),
      ],
      // Home 1 Setup
      [
        'import_file_name'             => 'Home Three',
        'categories'                   => ['Multipage'],
        'local_import_file'            => $contents_demo,
        'local_import_widget_file'     => $widget_settings,
        'local_import_customizer_file' => $customizer_data,
        'local_import_redux'           => [
          [
            'file_path'   => $redux_options,
            'option_name' => 'cosmia_options',
          ],
        ],
        'import_preview_image_url'     => COSMIA_ESSENTIAL_URL . "demo-data/preview/home-3.jpg",
        'preview_url'                  => 'https://cosmia.themejunction.net/home-three/',
        'import_notice'                => wp_kses_post("Importing may take a few minutes. <strong>After importing, please update your permalinks.</strong>"),
      ],
    ];
  }

  /**
   * Assign menus to their locations
   */
  public function tjn_import_menu_setup($selected_import) {
    $main_menu   = get_term_by('name', 'Main Menu', 'nav_menu');
    $footer_menu = get_term_by('name', 'Footer Menu', 'nav_menu');

    set_theme_mod('nav_menu_locations', [
      'main-menu'   => $main_menu ? $main_menu->term_id : 0,
      'footer-menu' => $footer_menu ? $footer_menu->term_id : 0,
    ]);
  }

  private function get_page_by_title($title, $post_type = 'page') {
    $query = new \WP_Query([
      'post_type'      => $post_type,
      'title'          => $title,
      'post_status'    => 'publish',
      'posts_per_page' => 1,
      'no_found_rows'  => true,
    ]);

    return $query->have_posts() ? $query->posts[0] : null;
  }

  /**
   * Assign front page and posts page
   */
  public function tjn_import_page_setup($selected_import) {
    $front_page = $this->get_page_by_title($selected_import['import_file_name']);

    if ($front_page) {
      update_option('show_on_front', 'page');
      update_option('page_on_front', $front_page->ID);
    }

    $blog_page = $this->get_page_by_title('Blog');
    if ($blog_page) {
      update_option('page_for_posts', $blog_page->ID);
    }

    // Flush permalinks
    flush_rewrite_rules();
  }


  /**
   * Assign Elementor kit data.
   */
  public function tjn_import_elementor_kit($selected_import) {
    if (did_action('elementor/loaded')) {
      $tjn_kit_data = COSMIA_ESSENTIAL_PATH . 'demo-data/elementor-kit.zip';

      if (file_exists($tjn_kit_data)) {
        $import_export_module = \Elementor\Plugin::$instance->app->get_component('import-export');
        if ($import_export_module && method_exists($import_export_module, 'import_kit')) {
          $import_export_module->import_kit($tjn_kit_data, ['referrer' => 'remote']);
        }
      }
    }
  }


  /**
   * Customize admin page settings for demo import
   */
  public function tjn_oneclick_admin_page($default_settings) {
    $default_settings['parent_slug'] = 'themes.php'; // admin.php
    $default_settings['page_title']  = esc_html__('Install Theme Demos', 'cosmia-essential');
    $default_settings['menu_title']  = esc_html__('Install Theme Demos', 'cosmia-essential');
    $default_settings['capability']  = 'import';
    // $default_settings['menu_slug']   = 'cosmia_demo-import';

    return $default_settings;
  }


  /**
   * Customize confirmation popup options
   */
  public function tjn_ocdi_confirmation_dialog_options($options) {
    return array_merge($options, [
      'width'       => 600,
      'dialogClass' => 'wp-dialog',
      'resizable'   => false,
      'height'      => 'auto',
      'modal'       => true,
    ]);
  }


  /**
   * Customize intro content on importer page
   */
  public function tjn_ocdi_plugin_intro_text($default_text) {
    $default_text .= '
        <div class="tjn-core_intro-text tsdemo-one-click">
            <div id="poststuff">
                <div class="postbox important-notes alert-success">
                    <h3><span>Important Notes:</span></h3>
                    <div class="inside">
                        <ol>
                            <li>Please note that the import process may take some time. Please be patient during the process.</li>
                            <li>Ensure you have installed all required plugins before importing the demo content.</li>
                            <li>All images are for demo purposes only, so they may appear repeatedly across your site content.</li>
                        </ol>
                    </div>
                </div>

                <div class="postbox ts-support-box ts-error-box alert-warning">
                    <h3><span>Do Not Edit Parent Theme Files:</span></h3>
                    <div class="inside">
                        <p>Do not edit any files from the parent theme! Use only a <strong>Child Theme</strong> for your customizations.</p>
                        <p>Editing the parent theme directly will cause you to lose your customizations when updating the theme.</p>
                    </div>
                </div>

                <div class="postbox ts-support-box">
                    <h3><span>Need Support?</span> <a href="https://themeforest.net/user/theme-junction/" target="_blank" class="ts-how"><span>How to?</span></a></h3>
                    <div class="inside">
                        <p>If you have any questions about this installation or other issues, feel free to create a ticket at <a target="_blank" href="https://support.themejunction.net/">https://support.themejunction.net/</a>.</p>
                        <a href="https://cosmia.themejunction.net/docs/" class="button-primary" target="_blank">Documentation</a>
                        <a href="https://support.themejunction.net/" class="button-primary" target="_blank">Support</a>
                    </div>
                </div>

            </div>
        </div>';
    return $default_text;
  }
}
