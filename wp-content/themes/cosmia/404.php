<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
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

  if (has_action('tjn_cosmia_render_404')) {
    do_action('tjn_cosmia_render_404');
  } else {
    do_action('tjn_page_header'); // page header
?>

    <main id="content" class="site-main tjn-content">

      <div class="tjn-error-page error-404 not-found section-padding">
        <div class="container">
          <div class="row">
            <div class="col">
              <div class="tjn_error_content_wrap text-center">

                <div class="error_img">
                  <img src="<?php echo esc_url(TJN_IMAGE_URI . '404/error-img.png'); ?>" alt="<?php esc_attr_e('Page Not Found', 'cosmia'); ?>">
                </div>

                <h2 class="error_title"><?php echo esc_html__('Oops! Page Not Found', 'cosmia'); ?></h2>

                <div class="error_desc"><?php echo esc_html__("The page you are looking for doesn't exist or has been moved. Please go back to the homepage.", 'cosmia'); ?></div>

                <a href="<?php echo esc_url(home_url('/')); ?>" class="error_btn tjn-btn-primary">
                  <span class="btn_text"><span><?php echo esc_html__('Back To Home', 'cosmia'); ?></span></span>
                  <span class="btn_icon"><i class="tjni-t-arrow-right"></i></span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div> <!-- .error-404 -->

    </main> <!-- #content -->

<?php
  }
}

get_footer();
