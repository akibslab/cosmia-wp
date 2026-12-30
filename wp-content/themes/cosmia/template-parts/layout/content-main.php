<?php

/**
 * Template main content layout
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<main id="content" class="site-main tjn-content">

  <div class="full-width tjn-posts-page section-padding">
    <div class="container">
      <div class="row">
        <!-- post content -->
        <div class="col-lg-8">
          <div class="tjn_posts_wrap">
            <?php if (have_posts()) {

              /* start the loop */
              while (have_posts()) {
                the_post();

                get_template_part('template-parts/content', get_post_format());
              }

              // pagination
              global $wp_query;
              $pages = $wp_query->max_num_pages;
              if ($pages > 1) {
                tjn_pagination('<i class="tjni-t-angle-left"></i>', '<i class="tjni-t-angle-right"></i>', '', ['class' => '']);
              }
            } else {
              get_template_part('template-parts/content', 'none');
            } ?>
          </div>
        </div>

        <?php if (is_active_sidebar('blog-sidebar')) : ?>
          <!-- sidebar -->
          <div class="col-lg-4">
            <aside class="tjn_sidebar">
              <?php get_sidebar(); ?>
            </aside>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

</main> <!-- #content -->