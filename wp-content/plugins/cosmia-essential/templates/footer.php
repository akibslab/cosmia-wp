<?php

/**
 * Template for displaying footer
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnFooterColumns              = tjn_option("tjn_footer_widget_column", 4);
$tjnFooterMenu                 = tjn_option("tjn_footer_menu", '0');
$tjnFooterCopyrightMiddleClass = !empty($tjnFooterMenu) ? 'justify-content-center justify-content-md-between' : 'justify-content-center';

$footer_class = [];

for ($num = 1; $num <= $tjnFooterColumns; $num++) {

  switch ($num) {
    case '1':
      $footer_class[1] = 'col-12';
      break;
    case '2':
      $footer_class[1] = 'col-md-6';
      $footer_class[2] = 'col-md-6';
      break;
    case '3':
      $footer_class[1] = 'col-md-6 col-lg-4';
      $footer_class[2] = 'col-md-6 col-lg-4';
      $footer_class[3] = 'col-md-6 col-lg-4';
      break;
    case '4':
      $footer_class[1] = 'col-md-6 col-lg-4 col-xl-3';
      $footer_class[2] = 'col-md-6 col-lg-4 col-xl-3';
      $footer_class[3] = 'col-md-6 col-lg-4 col-xl-3';
      $footer_class[4] = 'col-md-6 col-lg-4 col-xl-3';
      break;
    default:
      $footer_class = 'col-md-6 col-lg-4 col-xl-3';
      break;
  }
} ?>

<!-- start: Theme Default Footer -->
<footer class="tjn-footer tjn-footer-1 dark-bg">

  <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')): ?>
    <!-- footer widgets -->
    <div class="footer_widgets">
      <div class="container">
        <div class="row">
          <?php
          for ($num = 1; $num <= $tjnFooterColumns; $num++) {

            echo '<div class="' . esc_attr($footer_class[$num]) . '">';
            dynamic_sidebar('footer-' . $num);
            echo '</div>';
          } ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- footer bottom -->
  <div class="footer_bottom">
    <div class="container">
      <div class="row">
        <div class="col">
          <div class="footer_bottom_wrap d-flex column-gap-4 row-gap-3 flex-wrap align-items-center <?php echo esc_attr($tjnFooterCopyrightMiddleClass); ?>">
            <div class="tjn_copyright_text">
              <?php tjn_copyright_text(); ?>
            </div>

            <?php if (!empty($tjnFooterMenu)): ?>
              <div class="tjn_footer_bottom_menu">
                <?php tjn_footer_menu(); ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- end: Theme Default Footer -->