<?php

/**
 * Template for displaying content none
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<div class="no-results not-found">
  <div class="tjn-page__header">
    <h2 class="page__title"><?php esc_html_e('Nothing Found', 'cosmia-essential'); ?></h3>
  </div>

  <div class="tjn-entry__content">
    <?php if (is_home() && current_user_can('publish_posts')) :

      printf('<p>' . wp_kses(__('Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'cosmia-essential'), ['a' => ['href' => []]]) . '</p>', esc_url(admin_url('post-new.php')));

    elseif (is_search()) : ?>

      <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'cosmia-essential'); ?></p>

    <?php get_search_form();
    else : ?>

      <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'cosmia-essential'); ?></p>

    <?php get_search_form();
    endif; ?>
  </div><!-- !page content -->
</div><!-- no results -->