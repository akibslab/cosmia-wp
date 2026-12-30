<?php

/**
 * Template for displaying header
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnHeaderTransparent  = tjn_option('tjn_header_transparent', 0);
$tjnHeaderSticky       = tjn_option("tjn_header_sticky", 0);

$tjnHeaderButton       = tjn_option("tjn_header_button", 0);
$tjnHeaderButtonText   = tjn_option("tjn_header_button_text", esc_html__("Get Quote", 'cosmia-essential'));
$tjnHeaderButtonLink   = tjn_option("tjn_header_button_link", "#");

$isTransparentHeader = $tjnHeaderTransparent ? 'header-absolute' : '';
$isStickyHeader = $tjnHeaderSticky ? 'header-sticky' : '';
?>

<header class="tjn-default-header tjnDefaultHeader <?php echo esc_attr($isTransparentHeader . " " . $isStickyHeader); ?>">
  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <div class="tjn_default_header_main_wrap d-flex flex-wrap align-items-center">

          <!-- logo -->
          <?php tjn_header_logo(); ?>

          <!-- navigation -->
          <nav class="tjn_default_main_navigation tjnMainMenu d-none d-lg-inline-block">
            <?php tjn_header_menu(); ?>
          </nav>

          <?php if (!empty($tjnHeaderButton)) : ?>
            <!-- right info -->
            <div class="tjn_header_right d-none d-md-inline-flex">
              <!-- button -->
              <a href="<?php echo esc_url($tjnHeaderButtonLink) ?>" class="tjn_header_btn tjn-btn-primary">
                <span class="btn_text"><span><?php echo esc_html($tjnHeaderButtonText); ?></span></span>
                <span class="btn_icon"><i class="tjni-arrow-right"></i></span>
              </a>
            </div>
          <?php endif; ?>

          <!-- offcanvas toggle -->
          <button class="tjn_default_offcanvas_toggle tjnDefaultOffcanvasToggle d-lg-none">
            <span class="text"><?php esc_html_e('Menu', 'cosmia-essential'); ?></span>
            <span class="icon"><i class="tjni-menu"></i></span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- start: Offcanvas -->
<div class="tjn_default_offcanvas_overlay tjnDefaultOffcanvasOverlay"></div>
<div class="tjn_default_offcanvas tjnDefaultOffcanvas">
  <div class="offcanvas_bg"></div>
  <div class="offcanvas_wrapper">

    <!-- top -->
    <div class="offcanvas_top d-flex flex-wrap align-items-center justify-content-between gap-3">
      <!-- mobile logo -->
      <?php tjn_mobile_logo(); ?>

      <button class="offcanvas_close tjnDefaultOffcanvasClose">
        <span class="text"><?php esc_html_e('Close', 'cosmia-essential'); ?></span>
        <span class="icon"><i class="tjni-close"></i></span>
      </button>
    </div>

    <!-- mobile menu -->
    <div class="tjn_default_offcanvas_menu tjnMobileMenu d-lg-none"></div>

    <?php if (!empty($tjnHeaderButton)) : ?>
      <!-- button -->
      <a href="<?php echo esc_url($tjnHeaderButtonLink) ?>" class="offcanvas_button tjn-btn-primary d-md-none">
        <span class="btn_text"><span><?php echo esc_html($tjnHeaderButtonText); ?></span></span>
        <span class="btn_icon"><i class="tjni-arrow-right"></i></span>
      </a>
    <?php endif; ?>
  </div>
</div>
<!-- end: Offcanvas -->