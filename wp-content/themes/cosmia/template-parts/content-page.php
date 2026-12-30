<?php

/**
 * Template part for displaying page content in page.php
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

<!-- post-<?php the_ID(); ?> -->
<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <?php if (has_post_thumbnail()) : ?>
    <!-- page thumbnail -->
    <div class="tjn_post_thumbnail">
      <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
    </div>
  <?php endif; ?>

  <!-- page content -->
  <div class="tjn_post_content">

    <?php the_content(); ?>

    <?php wp_link_pages([
      'before'      => '<div class="tjn-page__links"> <span class="tjn-page-links__title">' . esc_html__('Pages:', 'cosmia') . '</span>',
      'after'       => '</div>',
      'link_before' => '<span>',
      'link_after'  => '</span>',
      'pagelink'    => '<span class="screen-reader-text">' . esc_html__('Page', 'cosmia') . ' </span>%',
      'separator'   => '<span class="screen-reader-text"> </span>',
    ]); ?>
  </div>

  <?php if (comments_open() || get_comments_number()) :
    comments_template();
  endif; ?>
</div> <!-- !post-<?php the_ID(); ?> -->