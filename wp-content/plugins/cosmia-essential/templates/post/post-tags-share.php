<?php

/**
 * Template for displaying post tags share
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$tjnBlogTags     = tjn_option("tjn_blog_tags", 1);
$tjnBlogSingleSocials     = tjn_option("tjn_blog_social_share", 0);
?>

<div class="tjn_post_tags_share">

  <!-- tags -->
  <?php if (has_tag() && !empty($tjnBlogTags)) : ?>
    <?php echo tjn_cosmia_get_tag(); ?>
  <?php endif; ?>

  <?php if (!empty($tjnBlogSingleSocials)) : ?>
    <!-- social share -->
    <div class="tjn_post_social_share">
      <span class="share_title"><?php esc_html_e('Share:', 'cosmia-essential'); ?> </span>

      <a href="https://www.facebook.com/sharer?u=<?php the_permalink(); ?>" target="_blank" rel="noopener noreferrer" class="facebook" title="<?php echo esc_attr__('Share this on Facebook', 'cosmia-essential'); ?>">
        <i class="tjni-facebook"></i>
      </a>

      <a href="http://twitter.com/intent/tweet?url=<?php the_permalink(); ?>" class="twitter" title="<?php echo esc_attr__('Share this on Twitter', 'cosmia-essential'); ?>" target="_blank">
        <i class="tjni-x-twitter"></i>
      </a>

      <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?php the_permalink() ?>&amp;summary=&amp;source=<?php bloginfo('name'); ?>" class="linkedin" title="<?php echo esc_attr__('Share this on Linkedin', 'cosmia-essential'); ?>" target="_blank">
        <i class="tjni-linkedin"></i>
      </a>

      <a target="blank" href="http://pinterest.com/pin/create/button/?url=<?php the_permalink() ?>&media=<?php the_post_thumbnail_url('full'); ?>" class="pinteres" title="<?php echo esc_attr__('Pin this post on Pinterest', 'cosmia-essential'); ?>">
        <i class="tjni-pinterest"></i>
      </a>
    </div>
  <?php endif; ?>
</div>