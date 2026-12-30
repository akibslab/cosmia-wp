<?php

/**
 * Template for displaying post navigation
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

?>

<div class="tjn_post_navigation">

  <?php $prevPost = get_adjacent_post(false, '', true);
  if (is_a($prevPost, 'WP_Post')) :

    $prevLink      = get_permalink($prevPost->ID); ?>
    <!-- previous post -->
    <a href="<?php echo esc_url($prevLink); ?>" class="navigation prev">
      <span class="navigation_icon"><i class="tjni-arrow-left-2"></i></span>
      <span class="navigation_text"><?php echo esc_html__('Previous', 'cosmia-essential'); ?></span>
    </a>
  <?php endif; ?>

  <?php $nextPost = get_adjacent_post(false, '', false);
  if (is_a($nextPost, 'WP_Post')) :

    $nextLink      = get_permalink($nextPost->ID); ?>
    <!-- next post -->
    <a href="<?php echo esc_url($nextLink); ?>" class="navigation next">
      <span class="navigation_text"><?php echo esc_html__('Next', 'cosmia-essential'); ?></span>
      <span class="navigation_icon"><i class="tjni-arrow-right-2"></i></span>
    </a>
  <?php endif; ?>
</div>