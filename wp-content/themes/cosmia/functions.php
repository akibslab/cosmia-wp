<?php

/**
 * Cosmia Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Theme constants
 */
define('TJN_THEME_URI', trailingslashit(get_template_directory_uri()));
define('TJN_THEME_DIR', trailingslashit(get_template_directory()));

define('TJN_INC', TJN_THEME_DIR . 'inc/');
define('TJN_COMMON', TJN_INC . 'common/');
define('TJN_ADMIN', TJN_INC . 'admin/');

define('TJN_IMAGE_URI', TJN_THEME_URI . 'assets/images/');
define('TJN_CSS_URI', TJN_THEME_URI . 'assets/css/');
define('TJN_JS_URI', TJN_THEME_URI . 'assets/js/');

define('TJN_VERSION',  WP_DEBUG ? wp_get_theme()->get('Version') . '.' . filemtime(__FILE__) : wp_get_theme()->get('Version'));

/**
 * Theme init hook
 */
do_action('cosmia_theme_init');

/**
 * Load theme files
 */
require_once TJN_INC . 'loader.php';
