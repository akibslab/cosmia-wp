<?php

/**
 * Cosmia Child Theme functions and definitions.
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

add_action('wp_enqueue_scripts', 'cosmia_child_enqueue_styles', 99);

function cosmia_child_enqueue_styles() {
   // The parent theme enqueues its own stylesheet as "tj-style".
   wp_enqueue_style('cosmia-child-style', get_stylesheet_uri(), ['tj-style'], wp_get_theme()->get('Version'));
}
