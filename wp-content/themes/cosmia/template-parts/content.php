<?php

/**
 * Template part for displaying posts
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

if (is_single()): ?>

  <?php if (has_post_thumbnail()): ?>
    <!-- post thumbnail -->
    <div class="tjn_post_thumbnail">
      <?php the_post_thumbnail('full', ['class' => 'img-responsive']); ?>
    </div>
  <?php endif; ?>

  <div class="tjn_post_details_content">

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

    <div class="tjn_post_content">

      <!-- entry-meta -->
      <?php get_template_part('template-parts/blog/post-meta'); ?>

      <!-- entry title -->
      <?php the_title('<h2 class="post_title entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>'); ?>

      <?php if (get_the_excerpt(get_the_ID())): ?>
        <!-- post excerpt -->
        <div class="post_excerpt">
          <?php echo wp_trim_words(get_the_excerpt(get_the_ID()), 40, '...'); ?>
        </div>
      <?php endif; ?>

      <!-- post btn -->
      <?php get_template_part('template-parts/blog/post-btn'); ?>
    </div>
    <div class="tjn-clearfix"></div>
  </article><!-- !post-<?php the_ID(); ?> -->

<?php endif; ?>