<?php

/**
 * Template for displaying content page
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<!-- post-<?php the_ID(); ?> -->
<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
  <?php if (has_post_thumbnail(get_the_ID())) : ?>
    <!-- page thumbnail -->
    <div class="tjn_post_thumbnail">
      <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
    </div>
  <?php endif; ?>

  <!-- page content -->
  <div class="tjn_post_content">

    <?php the_content(); ?>

    <?php wp_link_pages([
      'before'      => '<div class="tjn-page__links"> <span class="tjn-page-links__title">' . esc_html__('Pages:', 'cosmia-essential') . '</span>',
      'after'       => '</div>',
      'link_before' => '<span>',
      'link_after'  => '</span>',
      'pagelink'    => '<span class="screen-reader-text">' . esc_html__('Page', 'cosmia-essential') . ' </span>%',
      'separator'   => '<span class="screen-reader-text"> </span>',
    ]); ?>
  </div>

  <?php if (comments_open() || get_comments_number()) :
    comments_template();
  endif; ?>
</div> <!-- !post-<?php the_ID(); ?> -->