<?php

/**
 * Template part for displaying default footer
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnFooterColumns = 4;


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
}
?>
<!-- start: Theme Default Footer -->
<footer class="tjn-default-footer tjn-footer">

  <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3') || is_active_sidebar('footer-4')) : ?>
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
          <div class="footer_bottom_wrap d-flex flex-wrap align-items-center justify-content-center">
            <div class="tjn_copyright_text">
              <?php printf(
                '&copy; %s <a href="%s">%s</a>. %s',
                wp_date('Y'),
                esc_url(home_url('/')),
                esc_html(get_bloginfo('name')),
                esc_html__('All rights reserved.', 'cosmia')
              ); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- end: Theme Default Footer -->