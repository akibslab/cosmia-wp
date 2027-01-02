<?php

/**
 * The template for displaying search form
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

if (has_action('tjn_cosmia_render_search_form')) {
  do_action('tjn_cosmia_render_search_form');
} else {
  $unique_id = esc_attr(uniqid('search-'));
?>
  <div class="widget_search_box">
    <form class="tjn_search_form" id="<?php echo esc_attr($unique_id); ?>" method="GET" action="<?php echo esc_url(home_url('/')); ?>" role="search">
      <input type="search" placeholder="<?php esc_attr_e('Search here...', 'cosmia'); ?>" name="s" value="<?php echo esc_attr(get_search_query()); ?>" required>

      <button type="submit"><i class="tjni-t-magnifying-glass"></i></button>
    </form>
  </div>
<?php
}
