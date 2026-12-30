<?php

/**
 * Helper Functions which enhance the theme
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Should render theme location
 */
function tjn_should_render_theme_location($location) {
  return ! function_exists('elementor_theme_do_location') || ! elementor_theme_do_location($location);
}


/**
 * WP kses allowed tags
 */
if (!function_exists('cosmia_kses')) {
  function cosmia_kses($raw) {
    $content = do_shortcode($raw);

    $allowed = wp_kses_allowed_html('post');

    $allowed['svg'] = [
      'class'       => true,
      'xmlns'       => true,
      'viewbox'     => true,
      'width'       => true,
      'height'      => true,
    ];

    $allowed['path'] = [
      'd'    => true,
      'fill' => true,
    ];

    return wp_kses($content, $allowed);
  }
}
