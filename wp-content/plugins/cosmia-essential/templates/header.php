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
$tjnHeaderButtonText   = tjn_option("tjn_header_button_text", esc_html__("Get Started", 'cosmia-essential'));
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
          <nav class="tjn_default_main_navigation tjn_main_navigation tjnMainMenu d-none d-lg-inline-block">
            <?php tjn_header_menu(); ?>
          </nav>

          <?php if (!empty($tjnHeaderButton)) : ?>
            <!-- right info -->
            <div class="header-action-box tjn_header_right d-none d-md-inline-flex">
              <!-- button -->
              <a href="<?php echo esc_url($tjnHeaderButtonLink) ?>" class="tj-btn tj-btn-primary small tjn_header_btn">
                <span class="btn-text"><span><?php echo esc_html($tjnHeaderButtonText); ?></span></span>
                <span class="btn-icon"><i class="tji-arrow-right"></i></span>
              </a>
            </div>
          <?php endif; ?>

          <!-- offcanvas toggle -->
          <button class="header-menu-btn mobile_menu_bar tjn_default_offcanvas_toggle tjnDefaultOffcanvasToggle d-lg-none">
            <span class="bars">
              <span></span>
              <span></span>
              <span></span>
            </span>
          </button>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- start: Offcanvas -->
<div class="tjn_default_offcanvas_overlay tjnDefaultOffcanvasOverlay"></div>
<div class="tjn_default_offcanvas tjnDefaultOffcanvas">
  <div class="offcanvas_bg hamburger_bg"></div>
  <div class="hamburger_wrapper offcanvas_wrapper">
    <div class="hamburger_inner">

      <!-- top -->
      <div class="hamburger_top offcanvas_top d-flex align-items-center justify-content-between">
        <!-- mobile logo -->
        <div class="hamburger_logo offcanvas_logo">
          <?php tjn_mobile_logo(); ?>
        </div>

        <!-- close -->
        <div class="hamburger_close offcanvas_close">
          <button class="hamburger_close_btn offcanvas_close_btn">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
              <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
          </button>
        </div>
      </div>

      <!-- mobile menu -->
      <div class="tjn_default_offcanvas_menu tjnMobileMenu d-lg-none"></div>
    </div>

    <?php if (!empty($tjnHeaderButton)) : ?>
      <!-- button -->
      <a href="<?php echo esc_url($tjnHeaderButtonLink) ?>" class="offcanvas_button tj-btn tj-btn-primary d-md-none">
        <span class="btn-text"><span><?php echo esc_html($tjnHeaderButtonText); ?></span></span>
        <span class="btn-icon"><i class="tji-arrow-right"></i></span>
      </a>
    <?php endif; ?>
  </div>
</div>
<!-- end: Offcanvas -->