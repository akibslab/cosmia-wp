<?php

/**
 * Theme blocks
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


/**
 * register block features
 */
function tjn_register_block_features() {
  // Register block styles         
  if (function_exists('register_block_style')) {
    register_block_style(
      'core/paragraph',
      [
        'name'  => 'cosmia-custom-style',
        'label' => __('Custom Style', 'cosmia'),
      ]
    );
  }

  // Register block patterns         
  if (function_exists('register_block_pattern')) {
    register_block_pattern(
      'cosmia/custom-pattern',
      [
        'title'       => __('Custom Pattern', 'cosmia'),
        'description' => _x('A custom block pattern for cosmia theme', 'Block pattern description', 'cosmia'),
        'content'     => "<!-- wp:paragraph --><p>" . __('Hello World', 'cosmia') . "</p><!-- /wp:paragraph -->",
      ]
    );
  }
}
add_action('init', 'tjn_register_block_features');
