<?php

/**
 * Template for displaying archive
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

do_action('tjn_cosmia_render_before_main_content'); // Before Main Content
?>

<main id="content" class="site-main tjn-content">

  <?php do_action('tjn_cosmia_render_page_header'); // page header

  do_action('tjn_cosmia_render_content_main');
  ?>

</main> <!-- #content -->