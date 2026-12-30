<?php

/**
 * Template part for displaying post share & tags
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<div class="tjn_post_tags_share">

  <!-- tags -->
  <?php if (has_tag()) : ?>
    <?php echo tjn_get_tag(); ?>
  <?php endif; ?>
</div>