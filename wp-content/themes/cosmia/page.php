<?php

/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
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

if (has_action('tjn_cosmia_render_page')) {
  do_action('tjn_cosmia_render_page');
} else {
  do_action('tjn_page_header'); // page header
?>

  <main id="content" class="site-main tjn-content">

    <div class="tjn-page__area section-padding">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="tjn-page__container">
              <?php if (have_posts()) {
                while (have_posts()) {
                  the_post();
                  get_template_part('template-parts/content', 'page');
                }
                wp_reset_query();
              } else {
                get_template_part('template-parts/content', 'none');
              } ?>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main> <!-- #content -->

<?php }
get_footer();
