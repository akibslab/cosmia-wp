<?php

/**
 * Functions which enhance the theme
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * TJN Pagination
 */
if (!function_exists('tjn_pagination')) {

  function _tjn_pagi_callback($pagination) {
    return $pagination;
  }

  //page navigation
  function tjn_pagination($prev, $next, $pages, $args) {
    global $wp_query, $wp_rewrite;
    $menu                                         = '';
    $wp_query->query_vars['paged'] > 1 ? $current = $wp_query->query_vars['paged'] : $current = 1;

    if ($pages == '') {
      global $wp_query;
      $pages = $wp_query->max_num_pages;

      if (!$pages) {
        $pages = 1;
      }
    }

    $pagination = [
      'base'      => add_query_arg('paged', '%#%'),
      'format'    => '',
      'total'     => $pages,
      'current'   => $current,
      'prev_text' => $prev,
      'next_text' => $next,
      'type'      => 'array',
    ];

    //rewrite permalinks
    if ($wp_rewrite->using_permalinks()) {
      $pagination['base'] = user_trailingslashit(trailingslashit(remove_query_arg('s', get_pagenum_link(1))) . 'page/%#%/', 'paged');
    }

    if (!empty($wp_query->query_vars['s'])) {
      $pagination['add_args'] = ['s' => get_query_var('s')];
    }

    $pagi = '';
    if (paginate_links($pagination) != '') {
      $paginations = paginate_links($pagination);
      $pagi .= '<div class="tjn_pagination">';
      foreach ($paginations as $key => $pg) {
        $pagi .= $pg;
      }
      $pagi .= '</div>';
    }

    echo _tjn_pagi_callback($pagi);
  }
}

/**
 * Get Post Tag
 */
if (!function_exists('tjn_get_tag')) {
  function tjn_get_tag() {
    $html = '';
    if (has_tag()) {
      $html .= '<div class="tjn_post_tags tagcloud"><span class="tags_title">' . esc_html__('Tags: ', 'cosmia') . '</span>';
      $html .= get_the_tag_list('', ' ', '');
      $html .= '</div>';
    }
    return $html;
  }
}

/**
 * TJN Comments
 */
if (!function_exists('tjn_comment')) {
  function tjn_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    $args['reply_text'] = '<i class="tjni-t-reply"></i> Reply';
    $replayClass        = 'comment-depth-' . esc_attr($depth);
    $avatar             = get_avatar($comment, 120, null, null, ['class' => []]);
?>

    <li class="tjn_comment" id="comment-<?php comment_ID(); ?>">
      <div class="comment_header">
        <?php if ($avatar !== false) : ?>
          <div class="comment_avatar">
            <?php echo cosmia_kses($avatar); ?>
          </div>
        <?php endif; ?>

        <div class="comment_author">
          <h5 class="author_name">
            <?php echo get_comment_author_link(); ?>
          </h5>
          <span class="date"><?php comment_time(get_option('date_format')); ?></span>
        </div>

        <?php comment_reply_link(array_merge($args, ['depth' => $depth, 'max_depth' => $args['max_depth']])); ?>
      </div>

      <div class="comment_text">
        <?php comment_text(); ?>
      </div>
  <?php
  }
}
