<?php

/**
 * Template part for displaying post meta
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

$categories = get_the_terms($post->ID, 'category');
?>
<div class="tjn_post_meta entry-meta">
  <?php
  global $post;
  $author_id = $post->post_author;
  $id = $author_id ? $author_id : get_the_author_meta('ID');
  $name = get_the_author() ? get_the_author() : get_the_author_meta('display_name', $id);
  ?>
  <div class="meta">
    <i class="tjni-t-author"></i>
    <span class="meta_text">
      <?php printf("%s <a href='%s'>%s</a>", esc_html__('By', 'cosmia'), esc_url(get_author_posts_url($id)),  $name) ?>
    </span>
  </div>

  <?php if (!empty($categories[0]->name)): ?>
    <div class="meta">
      <i class="tjni-t-file"></i>
      <span class="meta_text">
        <a href="<?php print esc_url(get_category_link($categories[0]->term_id)); ?>"><?php echo esc_html($categories[0]->name); ?></a>
      </span>
    </div>
  <?php endif; ?>

  <div class="meta">
    <i class="tjni-t-calendar"></i>
    <span class="meta_text"><?php the_time(get_option('date_format')); ?></span>
  </div>

</div>