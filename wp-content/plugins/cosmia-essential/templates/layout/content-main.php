<?php

/**
 * Template for displaying content main
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnBlogSidebar     = tjn_option('tjn_blog_sidebar_position', 'right-sidebar');
$tjnBlogColumn      = is_active_sidebar('blog-sidebar') && !('no-sidebar' == $tjnBlogSidebar) ? 8 : 12;
$tjnSidebarPosition = ('left-sidebar' == $tjnBlogSidebar) ? "flex-row-reverse" : "";
?>

<div class="full-width tjn-posts-page tj-gap">
  <div class="container">
    <div class="row <?php echo esc_attr($tjnSidebarPosition); ?>">
      <!-- post content -->
      <div class="col-lg-<?php echo esc_attr($tjnBlogColumn); ?>">
        <div class="tjn_posts_wrap blog-post-wrapper">
          <?php if (have_posts()) {

            /* start the loop */
            while (have_posts()) {
              the_post();

              // content
              if (has_action('tjn_cosmia_render_post_content')) {
                do_action('tjn_cosmia_render_post_content');
              } else {
                get_template_part('template-parts/content', get_post_format());
              }
            }

            // pagination
            global $wp_query;
            $pages = $wp_query->max_num_pages;
            if ($pages > 1) {
              tjn_cosmia_pagination('<i class="tji-angle-left"></i>', '<i class="tji-angle-right"></i>', '', ['class' => '']);
            }
          } else {
            if (has_action('tjn_cosmia_render_post_content_none')) {
              do_action('tjn_cosmia_render_post_content_none');
            } else {
              get_template_part('template-parts/content', 'none');
            }
          } ?>
        </div>
      </div>

      <?php if (is_active_sidebar('blog-sidebar') && !('no-sidebar' == $tjnBlogSidebar)): ?>
        <!-- sidebar -->
        <div class="col-lg-4">
          <aside class="tjn_sidebar <?php echo esc_attr('left-sidebar' == $tjnBlogSidebar ? 'left-sidebar' : ''); ?>">
            <?php get_sidebar(); ?>
          </aside>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>