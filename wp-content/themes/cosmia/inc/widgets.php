<?php

/**
 * Theme widgets
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function tjn_register_widgets() {

  // Blog sidebar
  register_sidebar([
    'name'          => esc_html__('Blog Sidebar', 'cosmia'),
    'id'            => 'blog-sidebar',
    'before_widget' => '<div id="%1$s" class="tjn_sidebar_widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h2 class="sidebar_title">',
    'after_title'   => '</h2>',
  ]);

  $tjnFooterColumns = 4;

  // Footer default
  for ($num = 1; $num <= $tjnFooterColumns; $num++) {
    register_sidebar([
      'name'          => sprintf(esc_html__('Footer Column %1$s', 'cosmia'), $num),
      'id'            => 'footer-' . $num,
      'description'   => sprintf(esc_html__('This widget content will be show column %1$s', 'cosmia'), $num),
      'before_widget' => '<div id="%1$s" class="tjn_footer_widget widget_column-' . $num . ' %2$s">',
      'after_widget'  => '</div>',
      'before_title'  => '<h2 class="footer_title">',
      'after_title'   => '</h2>',
    ]);
  }
}
add_action('widgets_init', 'tjn_register_widgets');
