<?php

/**
 * Template for displaying page
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnErrorImage = tjn_option('tjn_error_img', COSMIA_ESSENTIAL_IMAGE_URL . '404/error-img.png', 'url');
$tjnErrorTitle = tjn_option('tjn_error_title', esc_html__('Oops! Page Not Found', 'cosmia-essential'));
$tjnErrorDesc = tjn_option('tjn_error_desc', esc_html__("The page you are looking for doesn't exist or has been moved. Please go back to the homepage.", 'cosmia-essential'));
$tjnErrorButtonText = tjn_option('tjn_error_button_text', esc_html__('Back To Home', 'cosmia-essential'));

do_action('tjn_before_main_content'); // Before Main Content
?>

<main id="content" class="site-main tjn-content">

  <?php do_action('tjn_cosmia_render_page_header'); // page header
  ?>

  <div class="tjn-error-page error-404 not-found section-padding">
    <div class="container">
      <div class="row">
        <div class="col">
          <div class="tjn_error_content_wrap text-center">

            <?php if (!empty($tjnErrorImage)): ?>
              <div class="error_img">
                <img src="<?php echo esc_url($tjnErrorImage); ?>" alt="<?php esc_attr_e('Page Not Found', 'cosmia-essential'); ?>">
              </div>
            <?php endif;

            if (!empty($tjnErrorTitle)) : ?>
              <h2 class="error_title"><?php echo esc_html($tjnErrorTitle); ?></h2>
            <?php endif;

            if (!empty($tjnErrorDesc)) : ?>
              <div class="error_desc"><?php echo cosmia_kses($tjnErrorDesc); ?></div>
            <?php endif;

            if (!empty($tjnErrorButtonText)) : ?>
              <a href="<?php echo esc_url(home_url('/')); ?>" class="error_btn tjn-btn-primary">
                <span class="btn_text"><span><?php echo esc_html($tjnErrorButtonText); ?></span></span>
                <span class="btn_icon"><i class="tjni-arrow-right"></i></span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div> <!-- .error-404 -->

</main> <!-- #content -->