<?php

/**
 * Template for displaying single
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnBlogSidebar     = tjn_option('tjn_blog_sidebar_position', 'right');
$tjnBlogColumn      = is_active_sidebar('blog-sidebar') && !('no-sidebar' == $tjnBlogSidebar) ? 8 : 12;
$tjnSidebarPosition = ('left-sidebar' == $tjnBlogSidebar) ? "flex-row-reverse" : "";

$tjnBlogTags           = tjn_option("tjn_blog_tags", 1);
$tjnBlogSingleSocials  = tjn_option("tjn_blog_social_share", 0);
$tjnBlogPostNavigation = tjn_option("tjn_blog_post_navigation", 0);

do_action('tjn_cosmia_render_before_main_content'); // Before Main Content
?>

<main id="content" class="site-main tjn-content">

  <?php do_action('tjn_cosmia_render_page_header'); // page header
  ?>

  <section class="tjn-post-details tj-gap">
    <div class="container">
      <div class="row <?php echo esc_attr($tjnSidebarPosition); ?>">
        <!-- post details content -->
        <div class="col-lg-<?php echo esc_attr($tjnBlogColumn); ?>">
          <div id="post-<?php the_ID(); ?>" <?php post_class("tjn_post_details_wrap"); ?>>

            <!-- start the loop -->
            <?php while (have_posts()) {
              the_post();

              // content
              if (has_action('tjn_cosmia_render_post_content')) {
                do_action('tjn_cosmia_render_post_content');
              } else {
                get_template_part('template-parts/content', get_post_format());
              }

              if (has_tag() && !empty($tjnBlogTags) || !empty($tjnBlogSingleSocials)) {
                // post tags & share icons
                if (has_action('tjn_cosmia_render_post_tags_share')) {
                  do_action('tjn_cosmia_render_post_tags_share');
                } else {
                  // post tags
                  get_template_part('template-parts/blog/post-tags');
                }
              }

              if (!empty($tjnBlogPostNavigation)) {
                // post navigation
                if (get_previous_post_link() || get_next_post_link()) {
                  if (has_action('tjn_cosmia_render_post_navigation')) {
                    do_action('tjn_cosmia_render_post_navigation');
                  }
                }
              }

              // If comments are open or we have at least one comment, load up the comment template.
              if (comments_open() || get_comments_number()) {
                comments_template();
              }
            }; // End of the loop.
            ?>
          </div> <!-- !single post -->
        </div>

        <?php if (is_active_sidebar('blog-sidebar') && !('no-sidebar' == $tjnBlogSidebar)): ?>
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