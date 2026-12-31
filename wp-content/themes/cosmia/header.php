<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <div class="menu-overlay"></div>

  <?php wp_body_open(); ?>

  <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'cosmia'); ?></a>

  <?php
  // Theme Default Header
  if (tjn_should_render_theme_location('header')) {
    if (has_action('tjn_cosmia_render_header')) {
      do_action('tjn_cosmia_render_header');
    } else {
      get_template_part('template-parts/header');
    }
  }
