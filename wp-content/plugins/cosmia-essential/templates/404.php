<?php

/**
 * Template for displaying page
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnErrorImage      = tjn_option('tjn_error_img', COSMIA_ESSENTIAL_IMAGE_URL . '404/error-img.png', 'url');
$tjnErrorTitle      = tjn_option('tjn_error_title', esc_html__('Oooop! Page not found', 'cosmia-essential'));
$tjnErrorDesc       = tjn_option('tjn_error_desc', esc_html__("You are here because you entered the address of a page that no longer exists or has been moved to a different address", 'cosmia-essential'));
$tjnErrorButtonText = tjn_option('tjn_error_button_text', esc_html__('Go back to home', 'cosmia-essential'));

do_action('tjn_cosmia_render_before_main_content'); // Before Main Content
?>

<main id="content" class="site-main tjn-content">

  <?php do_action('tjn_cosmia_render_page_header'); // page header
  ?>

  <div class="tj-error-page tj-gap">
    <div class="container">
      <div class="row">
        <div class="col">
          <div class="tj-error-content text-center">

            <?php if (!empty($tjnErrorImage)): ?>
              <div class="error_img">
                <img src="<?php echo esc_url($tjnErrorImage); ?>" alt="<?php esc_attr_e('Page Not Found', 'cosmia-essential'); ?>">
              </div>
            <?php endif;

            if (!empty($tjnErrorTitle)): ?>
              <h1 class="error_title"><?php echo esc_html($tjnErrorTitle); ?></h1>
            <?php endif;

            if (!empty($tjnErrorDesc)): ?>
              <div class="error_desc"><?php echo cosmia_kses($tjnErrorDesc); ?></div>
            <?php endif;

            if (!empty($tjnErrorButtonText)): ?>
              <a href="<?php echo esc_url(home_url('/')); ?>" class="tj-btn error_btn tj-btn-primary">
                <span class="btn-text"><span><?php echo esc_html($tjnErrorButtonText); ?></span></span>
                <span class="btn-icon"><i class="tji-arrow-right"></i></span>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div> <!-- .error-404 -->

</main> <!-- #content -->