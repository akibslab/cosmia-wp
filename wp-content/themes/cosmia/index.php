<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


get_header();

if (tjn_should_render_theme_location('archive')) {

  if (has_action('tjn_cosmia_render_archive')) {
    do_action('tjn_cosmia_render_archive');
  } else {
    do_action('tjn_page_header'); // page header
    get_template_part('template-parts/layout/content-main');
  }
}

get_footer();
