<?php

/**
 * Template for displaying post button
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnBlogButton     = tjn_option("tjn_blog_button", 1);
$tjnBlogButtonText = tjn_option("tjn_blog_button_text", esc_html__('Read More', 'cosmia-essential'));
?>

<?php if (!empty($tjnBlogButton)): ?>
  <a href="<?php the_permalink(get_the_ID()); ?>" class="post_btn tjn-btn-text-inline">
    <span class="btn_text"><span><?php echo esc_html($tjnBlogButtonText); ?></span></span>
    <span class="btn_icon"><i class="tjni-arrow-right"></i></span>
  </a>
<?php endif; ?>