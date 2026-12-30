<?php

/**
 * The template for displaying the footer
 *
 * Contains the body & html closing tags.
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

// Theme Default Footer
if (tjn_should_render_theme_location('footer')) {
  if (has_action('tjn_cosmia_render_footer')) {
    do_action("tjn_cosmia_render_footer");
  } else {
    get_template_part('template-parts/footer');
  }
} ?>

<?php wp_footer(); ?>

</body>

</html>