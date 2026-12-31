<?php

/**
 * Template for displaying post navigation
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


$prev_post = get_adjacent_post(false, '', true);
$next_post = get_adjacent_post(false, '', false);

if (is_a($prev_post, 'WP_Post') || is_a($next_post, 'WP_Post')) :
  $blog_url = get_post_type_archive_link('post'); ?>

  <div class="tjn_post_navigation">
    <!-- previous post -->
    <div class="tjn_navigation prev">
      <?php if (is_a($prev_post, 'WP_Post')) : ?>
        <a href="<?php echo esc_url(get_permalink($prev_post->ID)); ?>" class="navigation">
          <div class="arrows">
            <span class="navigation_icon"><i class="tji-angle-left" aria-hidden="true"></i></span>
            <span class="navigation_text"><?php esc_html_e('Previous post', 'cosmia-essential'); ?></span>
          </div>
          <h3 class="title"><?php echo esc_html(get_the_title($prev_post->ID)); ?></h3>
        </a>
      <?php endif; ?>
    </div>

    <?php if ($blog_url) : ?>
      <div class="navigation_home">
        <a href="<?php echo esc_url($blog_url); ?>" aria-label="<?php esc_attr_e('Back to all posts', 'cosmia-essential'); ?>">
          <i class="tji-cube" aria-hidden="true"></i>
        </a>
      </div>
    <?php endif; ?>

    <!-- next post -->
    <div class="tjn_navigation next">
      <?php if (is_a($next_post, 'WP_Post')) : ?>
        <a href="<?php echo esc_url(get_permalink($next_post->ID)); ?>" class="navigation">
          <div class="arrows">
            <span class="navigation_text"><?php esc_html_e('Next post', 'cosmia-essential'); ?></span>
            <span class="navigation_icon"><i class="tji-angle-right" aria-hidden="true"></i></span>
          </div>
          <h3 class="title"><?php echo esc_html(get_the_title($next_post->ID)); ?></h3>
        </a>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>