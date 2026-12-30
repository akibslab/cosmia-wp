<?php

/**
 * Template part for displaying post btn
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
} ?>

<a href="<?php the_permalink(get_the_ID()); ?>" class="post_btn tjn-btn-text-inline">
  <span class="btn_text"><span><?php echo esc_html__('Read More', 'cosmia'); ?></span></span>
  <span class="btn_icon"><i class="tjni-t-arrow-right"></i></span>
</a>