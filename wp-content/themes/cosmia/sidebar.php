<?php

/**
 * The sidebar containing the main widget area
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

if (!is_active_sidebar('blog-sidebar')) {
  return;
}
?>
	<?php dynamic_sidebar('blog-sidebar'); ?>