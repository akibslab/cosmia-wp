<?php

/**
 * Template for displaying page
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnPageSidebarEnable   = get_post_meta(get_the_ID(), 'tjn_page_sidebar_enable', true);
$tjnPageSelectedSidebar = get_post_meta(get_the_ID(), 'tjn_page_selected_sidebar', 'no-sidebar');
$tjnPageSidebarPosition = get_post_meta(get_the_ID(), 'tjn_page_sidebar_position', 'right');
$tjnSidebarPosition     = ('left' == $tjnPageSidebarPosition) ? "flex-row-reverse" : "";

$tjnSidebarColumn = !empty($tjnPageSidebarEnable) ? 8 : 12;

do_action('tjn_cosmia_render_before_main_content'); // Before Main Content
?>

<main id="content" class="site-main tjn-content">

  <?php do_action('tjn_cosmia_render_page_header'); // page header
  ?>

  <div class="tjn-page__area section-padding">
    <div class="container">
      <div class="row <?php echo esc_attr($tjnSidebarPosition); ?>">
        <div class="col-lg-<?php echo esc_attr($tjnSidebarColumn); ?>">
          <div class="tjn-page__container">
            <?php if (have_posts()) {
              while (have_posts()) {
                the_post();

                if (has_action('tjn_cosmia_render_post_content_page')) {
                  do_action('tjn_cosmia_render_post_content_page');
                } else {
                  get_template_part('template-parts/content', 'page');
                }
              }
              wp_reset_query();
            } else {
              if (has_action('tjn_cosmia_render_post_content_none')) {
                do_action('tjn_cosmia_render_post_content_none');
              } else {
                get_template_part('template-parts/content', 'none');
              }
            } ?>
          </div>
        </div>

        <?php if (!empty($tjnPageSidebarEnable)): ?>
          <!-- sidebar -->
          <div class="col-lg-4">
            <aside class="tjn_sidebar">
              <?php dynamic_sidebar($tjnPageSelectedSidebar); ?>
            </aside>
          </div>
          <!--!sidebar -->
        <?php endif; ?>
      </div>
    </div>
  </div>

</main> <!-- #content -->