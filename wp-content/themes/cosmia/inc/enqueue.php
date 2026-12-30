<?php

/**
 * Theme scripts
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Frontend styles & scripts
 */
function tjn_enqueue_frontend_assets() {

  /**
   * Enqueue All CSS Files
   */
  wp_enqueue_style('tjn-theme-fonts', TJN_CSS_URI . 'fonts.css', [], TJN_VERSION);

  if (is_rtl()) {
    wp_enqueue_style('bootstrap-rtl', TJN_CSS_URI . 'bootstrap.rtl.min.css', [], "5.3.8");
  } else {
    wp_enqueue_style('bootstrap', TJN_CSS_URI . 'bootstrap.min.css', [], "5.3.8");
  }
  wp_enqueue_style('tjn-theme-icons', TJN_CSS_URI . 'tjn-icons.css', [], TJN_VERSION);
  wp_enqueue_style('nice-select', TJN_CSS_URI . 'nice-select.min.css', [], "1.0.0");

  wp_enqueue_style('tjn-theme-base', TJN_CSS_URI . 'tjn-theme-base.min.css', [], TJN_VERSION);

  wp_enqueue_style('tjn-theme-unit', TJN_CSS_URI . 'tjn-theme-unit.min.css', [], TJN_VERSION);

  wp_enqueue_style('tjn-style', get_stylesheet_uri(), [], TJN_VERSION);

  /**
   * ---------------------------------------------------------------------------------------
   * Enqueue All JS Files
   * ---------------------------------------------------------------------------------------
   */
  wp_enqueue_script('bootstrap', TJN_JS_URI . 'bootstrap.min.js', ['jquery'], '5.3.8', true);
  wp_enqueue_script('nice-select', TJN_JS_URI . 'nice-select.min.js', ['jquery'], '1.0.0', true);

  wp_enqueue_script('tjn-theme-base', TJN_JS_URI . 'tjn-theme-base.js', ['jquery'], TJN_VERSION, true);

  if (is_singular() && comments_open() && get_option('thread_comments')) {
    wp_enqueue_script('comment-reply');
  }
}
add_action('wp_enqueue_scripts', 'tjn_enqueue_frontend_assets');
