<?php

/**
 * Template part for displaying default header
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<header class="tjn-wp-header">
  <div class="container">
    <div class="row">
      <div class="col">
        <div class="tjn_header_main_wrap d-flex flex-wrap align-items-center">

          <!-- logo -->
          <?php
          // get logo id
          $logo_id = get_theme_mod('custom_logo');

          if ($logo_id): ?>
            <a class="tjn_site_logo" href="<?php echo esc_url(home_url('/')); ?>">
              <?php echo wp_get_attachment_image($logo_id, 'full', false, ['alt'   => get_bloginfo('name'),]); ?>
            </a>
          <?php else: ?>
            <a class="tjn_site_title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
          <?php endif; ?>

          <!-- navigation -->
          <nav class="tjn_wp_main_navigation tjn-wp-main-menu d-none d-lg-inline-block">
            <?php wp_nav_menu([
              'theme_location' => 'main-menu',
              'menu_class'     => 'main-menu_list',
              'container'      => '',
            ]); ?>
          </nav>

          <!-- offcanvas toggle -->
          <button class="tjn_offcanvas_toggle tjn-wp-offcanvas-toggle d-lg-none">
            <span class="text"><?php esc_html_e('Menu', 'cosmia'); ?></span>
            <span class="icon"><i class="tjni-t-menu"></i></span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>


<!-- start: Offcanvas -->
<div class="tjn_wp_offcanvas_overlay tjn-wp-offcanvas-overlay"></div>
<div class="tjn_wp_offcanvas tjn-wp-offcanvas">
  <div class="offcanvas_bg"></div>
  <div class="offcanvas_wrapper">

    <!-- top -->
    <div class="offcanvas_top d-flex flex-wrap align-items-center justify-content-between gap-3">
      <!-- mobile logo -->
      <?php
      // get logo id
      $logo_id = get_theme_mod('custom_logo');

      if ($logo_id): ?>
        <a class="offcanvas_logo" href="<?php echo esc_url(home_url('/')); ?>">
          <?php echo wp_get_attachment_image($logo_id, 'full', false, ['alt'   => get_bloginfo('name'),]); ?>
        </a>
      <?php else : ?>
        <a class="offcanvas_site_title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
      <?php endif; ?>

      <button class="offcanvas_close tjn-wp-offcanvas-close">
        <span class="text"><?php esc_html_e('Close', 'cosmia'); ?></span>
        <span class="icon"><i class="tjni-t-close"></i></span>
      </button>
    </div>

    <!-- mobile menu -->
    <div class="tjn-wp-mobile-menu d-lg-none"></div>
  </div>
</div>
<!-- end: Offcanvas -->