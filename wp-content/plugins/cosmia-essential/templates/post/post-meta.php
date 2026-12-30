<?php

/**
 * Template for displaying post meta
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$categories = get_the_terms(get_the_ID(), 'category');

$tjnBlogAuthor   = tjn_option("tjn_blog_author", 1);
$tjnBlogDate     = tjn_option("tjn_blog_date", 1);
$tjnBlogComment  = tjn_option("tjn_blog_comment", 0);
$tjnBlogCategory = tjn_option("tjn_blog_category", 1);

if (!empty($tjnBlogAuthor || $tjnBlogDate || $tjnBlogComment || $tjnBlogCategory)):
?>
  <div class="tjn_post_meta entry-meta">
    <?php if (!empty($tjnBlogAuthor)):
      global $post;
      $author_id = get_the_author_meta('ID');
      $name = get_the_author() ? get_the_author() : get_the_author_meta('display_name', $author_id);
    ?>
      <div class="meta">
        <i class="tjni-author"></i>
        <span class="meta_text">
          <?php printf("%s <a href='%s'>%s</a>", esc_html__('By', 'cosmia-essential'), esc_url(get_author_posts_url($author_id)),  $name) ?>
        </span>
      </div>
    <?php endif; ?>

    <?php if (!empty($tjnBlogCategory) && ! empty($categories) && ! is_wp_error($categories)):  ?>
      <div class="meta">
        <i class="tjni-file"></i>
        <span class="meta_text">
          <a href="<?php echo esc_url(get_category_link($categories[0]->term_id)); ?>">
            <?php echo esc_html($categories[0]->name); ?>
          </a>
        </span>
      </div>
    <?php endif; ?>

    <?php if (!empty($tjnBlogDate)): ?>
      <div class="meta">
        <i class="tjni-calendar"></i>
        <span class="meta_text"><?php the_time(get_option('date_format')); ?></span>
      </div>
    <?php endif; ?>

    <?php if (!empty($tjnBlogComment)): ?>
      <div class="meta">
        <i class="tjni-comments"></i>
        <span class="meta_text"><a href="<?php comments_link(); ?>"><?php comments_number(); ?></a></span>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>