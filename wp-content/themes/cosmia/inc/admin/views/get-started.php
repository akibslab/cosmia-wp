<?php

/**
 * Get start page
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$current_user = wp_get_current_user();
?>

<div class="tjn-admin-wrapper">
  <?php get_template_part('inc/admin/views/header'); ?>

  <div class="tjn-admin-content">
    <div class="tjn-admin-content-inner">
      <!-- title -->
      <h2 class="admin-content-title"> <?php esc_html_e('Welcome to Cosmia Theme', 'cosmia'); ?></h2>

      <!-- desc -->
      <div class="admin-content-desc">
        <?php esc_html_e("Thank you for installing the Cosmia theme! Everything in Cosmia is streamlined to make your website building experience as simple and intuitive as possible. We hope you'll turn it into a powerful marketing asset that brings customers to your digital doorstep.", 'cosmia') ?>
      </div>

      <div class="tjn-row">
        <div class="tjn-box-shadow">
          <div class="tjn_icon" style="background-image: url(<?php echo esc_url(TJN_IMAGE_URI . "admin/icon-documentation.svg") ?>)"></div>
          <div class="tjn_h2"><?php esc_html_e('Documentation', 'cosmia'); ?></div>
          <p><?php esc_html_e('Cut your learning curve and get started with Cosmia in no time! Read our documentation.', 'cosmia'); ?></p>
          <a href="<?php echo esc_url('https://cosmia.themejunction.net/docs/'); ?>" target="_blank" class="tjn_btn tjn_btn-secondary"><?php esc_html_e('Start Reading', 'cosmia'); ?></a>
        </div>

        <div class="tjn-box-shadow">
          <div class="tjn_icon" style="background-image: url(<?php echo esc_url(TJN_IMAGE_URI . "admin/icon-help.svg") ?>)"></div>
          <div class="tjn_h2"><?php esc_html_e('Support', 'cosmia'); ?></div>
          <p><?php esc_html_e("We've got your back. Looking forward to helping you design a website you can be proud of.", 'cosmia'); ?></p>
          <a href="<?php echo esc_url("https://support.themejunction.net/"); ?>" target="_blank" class="tjn_btn tjn_btn-secondary"><?php esc_html_e('Get Support', 'cosmia'); ?></a>
        </div>

        <div class="tjn-box-shadow">
          <div class="tjn_icon" style="background-image: url(<?php echo esc_url(TJN_IMAGE_URI . "admin/icon-suggest-feature.svg") ?>)"></div>
          <div class="tjn_h2"><?php esc_html_e('Suggest a Feature', 'cosmia'); ?></div>
          <p><?php esc_html_e("We're always working to improve Cosmia, so we'd love to hear how we can do better.", 'cosmia'); ?></p>
          <?php if (class_exists('\Theme Junction\Cosmia\Core')) { ?>
            <a href="?page=cosmia_feedback" class="tjn_btn tjn_btn-secondary"><?php esc_html_e('Feedback', 'cosmia'); ?></a>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>