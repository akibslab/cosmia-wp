<?php

/**
 * Theme Loader
 *
 * Loads all required theme files and integrations.
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Load required theme files
 *
 * @return void
 */
function tjn_load_theme_files() {
  $required_files = [
    TJN_INC . 'setup.php',
    TJN_INC . 'blocks.php',
    TJN_INC . 'widgets.php',
    TJN_INC . 'filters.php',
    TJN_INC . 'enqueue.php',
    TJN_INC . 'hooks.php',
    TJN_INC . 'template-tags.php',
    TJN_INC . 'helpers.php',

    TJN_INC . 'vendors/class-tgm-plugin-activation.php',
    TJN_INC . 'vendors/required-plugins.php',

    TJN_ADMIN . 'enqueue-admin.php',
  ];

  foreach ($required_files as $file) {
    if (file_exists($file)) {
      require_once $file;
    }
  }

  /**
   * Admin files
   */
  if (is_admin()) {
    $admin_files = [
      TJN_ADMIN . 'class-admin.php',
    ];

    foreach ($admin_files as $file) {
      if (file_exists($file)) {
        require_once $file;
      }
    }
  }
}

/**
 * Load optional integrations
 *
 * @return void
 */
function tjn_load_integrations() {
  // Jetpack support
  if (defined('JETPACK__VERSION')) {
    $file = TJN_INC . 'integrations/jetpack.php';

    if (file_exists($file)) {
      require_once $file;
    }
  }
}

/**
 * Initialize loader
 *
 * @return void
 */
function tjn_theme_loader_init() {
  tjn_load_theme_files();
  tjn_load_integrations();
}

tjn_theme_loader_init();
