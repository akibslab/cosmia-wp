<?php

/**
 * Template for search form
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$unique_id = esc_attr(uniqid('search-'));
?>
<div class="widget_search_box search-box">
  <form class="tjn_search_form" id="<?php echo esc_attr($unique_id); ?>" method="GET" action="<?php echo esc_url(home_url('/')); ?>" role="search">
    <input type="search" placeholder="<?php esc_attr_e('Search...', 'cosmia-essential'); ?>" name="s" value="<?php echo esc_attr(get_search_query()); ?>" required>

    <button type="submit"><i class="tji-search"></i></button>
  </form>
</div>