<?php

/**
 * Template for displaying content
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


if (is_single()): ?>

  <div class="tjn_post_singular">
    <?php if (has_post_thumbnail()): ?>
      <!-- post thumbnail -->
      <div class="tjn_post_thumbnail">
        <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
      </div>
    <?php endif; ?>

    <!-- entry-meta -->
    <?php if (has_action('tjn_cosmia_render_post_meta')) {
      do_action('tjn_cosmia_render_post_meta');
    } else {
      get_template_part('template-parts/blog/post-meta');
    }; ?>

    <!-- entry title -->
    <?php the_title('<h2 class="tjn_post_title entry-title">', '</h2>'); ?>

    <div class="tjn_post_details_content">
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
  </div>

<?php else: ?>

  <!-- post-<?php the_ID(); ?> -->
  <article id="post-<?php the_ID(); ?>" <?php post_class("tjn_post_standard"); ?>>

    <?php if (has_post_thumbnail(get_the_ID())): ?>
      <!-- post thumbnail -->
      <div class="tjn_post_thumbnail">
        <a href="<?php the_permalink(get_the_ID()); ?>">
          <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
        </a>
      </div>
    <?php endif; ?>

    <div class="tjn_post_content tj_wpost_content">
      <!-- entry-meta -->
      <?php if (has_action('tjn_cosmia_render_post_meta')) {
        do_action('tjn_cosmia_render_post_meta');
      } else {
        get_template_part('template-parts/blog/post-meta');
      }; ?>

      <!-- entry title -->
      <?php the_title('<h2 class="tjn_post_title entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>

      <?php if (get_the_excerpt(get_the_ID())): ?>
        <!-- post excerpt -->
        <div class="tjn_post_excerpt">
          <?php echo wp_trim_words(get_the_excerpt(get_the_ID()), 40, '...'); ?>
        </div>
      <?php endif; ?>

      <!-- post btn -->
      <?php if (has_action('tjn_cosmia_render_post_button')) {
        do_action('tjn_cosmia_render_post_button');
      } else {
        get_template_part('template-parts/blog/post-btn');
      }; ?>
    </div>
    <div class="tjn-clearfix"></div>
  </article><!-- !post-<?php the_ID(); ?> -->

<?php endif; ?>