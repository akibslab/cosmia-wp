<?php

/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

get_header();

if (tjn_should_render_theme_location('single')) {

  if (has_action('tjn_cosmia_render_single')) {
    do_action('tjn_cosmia_render_single');
  } else {
    do_action('tjn_page_header'); // page header
?>

    <main id="content" class="site-main tjn-content">

      <section class="tjn-post-details section-padding">
        <div class="container">
          <div class="row">
            <!-- post details content -->
            <div class="col-lg-8">
              <div id="post-<?php the_ID(); ?>" <?php post_class("tjn_post_details_wrap"); ?>>

                <!-- start the loop -->
                <?php while (have_posts()) {
                  the_post();

                  // content
                  get_template_part('template-parts/content', get_post_format());

                  if (has_tag()) {
                    // post tags
                    get_template_part('template-parts/blog/post-tags');
                  }

                  // If comments are open or we have at least one comment, load up the comment template.
                  if (comments_open() || get_comments_number()) {
                    comments_template();
                  }
                }; // End of the loop.
                ?>
              </div> <!-- !single post -->
            </div>

            <?php if (is_active_sidebar('blog-sidebar')) : ?>
              <!-- sidebar -->
              <div class="col-lg-4">
                <aside class="tjn_sidebar">
                  <?php get_sidebar(); ?>
                </aside>
              </div>
              <!--!sidebar -->
            <?php endif; ?>

          </div>
        </div>
      </section>

    </main> <!-- #content -->

<?php
  }
}
get_footer();
