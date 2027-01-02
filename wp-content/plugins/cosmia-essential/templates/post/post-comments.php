<?php

/**
 * Template for displaying post comments
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}
?>

<div id="comments" class="tjn_comments_container">
  <?php if (get_comments_number() >= 1) : ?>
    <div class="tjn_comments_wrap">
      <?php
      $comment_count = (int) get_comments_number();
      $comment_no    = ($comment_count > 0) ? zeroise($comment_count, 2) : '0';

      $comment_text = (!empty($comment_no) and ($comment_no > 1)) ? esc_html__('Comments ', 'cosmia-essential') : esc_html__('Comment ', 'cosmia-essential');
      $comment_no   = (!empty($comment_no) and ($comment_no > 0)) ? '<h3 class="comment_title">' . esc_html($comment_no . ' ' . $comment_text) . '</h3>' : ' ';
      print sprintf("%s", $comment_no);
      ?>

      <div class="tjn_latest_comments">
        <ul>
          <?php wp_list_comments([
            'style'       => 'ul',
            'callback'    => 'tjn_cosmia_comment',
            'avatar_size' => 100,
            'short_ping'  => true,
          ]); ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
    <!-- comment pagination -->
    <div class="tjn-comment__pagination">
      <nav id="comment-nav-below" class="comment__navigation" role="navigation">
        <h1 class="screen-reader-text"><?php esc_html_e('Comment navigation', 'cosmia-essential'); ?></h1>
        <div class="row">
          <div class="col-md-6">
            <div class="nav-previous "><?php previous_comments_link(esc_html__('&larr; Older ', 'cosmia-essential')); ?></div>
          </div>
          <div class="col-md-6">
            <div class="nav-next "><?php next_comments_link(esc_html__('Newer &rarr;', 'cosmia-essential')); ?></div>
          </div>
        </div>
        <div class="clearfix"></div>
      </nav><!-- #comment-nav-below -->
    </div>
  <?php endif; // check for comment navigation


  $post_id = '';
  if (null === $post_id) {
    $post_id = get_the_ID();
  } else {
    $id = $post_id;
  }

  $commenter     = wp_get_current_commenter();
  $user          = wp_get_current_user();
  $user_identity = $user->exists() ? $user->display_name : '';

  $req      = get_option('require_name_email');
  $aria_req = ($req ? " aria-required='true'" : '');

  $fields = [
    'author' => '<div class="row"><div class="col-lg-4"><div class="form-input"><label for="name">' . esc_html__('Full name', '') . ' <span class="required">*</span></label><input class="tjn_form_control" id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . ' /></div></div>',
    'email'  => '<div class="col-lg-4"><div class="form-input"><label for="email">' . esc_html__('Enter email', '') . ' <span class="required">*</span></label><input class="tjn_form_control" id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' . $aria_req . ' /></div></div>',
    'url'    => '<div class="col-lg-4"><div class="form-input"> <label for="website">' . esc_html__('Website', '') . ' <span class="optional">' . esc_html__('(Optional)', '') . '</span></label><input class="tjn_form_control" id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></div></div></div>',
  ];

  if (is_user_logged_in()) {
    $cl = 'loginformuser';
  } else {
    $cl = '';
  }
  $defaults = [
    'comment_field' => '
          <div class="row cg-20">
              <div class="col-12 ' . $cl . '">
                <div class="form-input">
                  <label for="comment">' . esc_html__('Write your comment', 'cosmia-essential') . ' <span class="required">*</span></label>
                  <textarea class="tjn_form_control msg-box" id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea>
                </div>
              </div>
              <div class="clearfix"></div>
          </div>',
    'fields'        => $fields,

    'id_form'       => 'tjnCommentForm',
    'class_form'         => 'tjn_comment_form tj_wpost_comment_form',
    'title_reply'        => esc_html__('Leave a Comment', 'cosmia-essential'),
    'title_reply_to'     => esc_html__('Leave a Reply to %s', 'cosmia-essential'),
    'id_submit'       => 'submit',
    'class_submit'     => 'submit tj-btn tj-btn-dark',
    'label_submit'     => esc_html__('Submit Now', 'cosmia-essential'),
    'submit_field' =>  '<div class="form-submit default-details__cmtbtn comments-btn">%1$s %2$s</div>',
    'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="%3$s" >
            <span class="btn-text"><span>%4$s</span></span>
            <span class="btn-icon"><i class="tji-arrow-right"></i></span>
          </button>',
    'format'        => 'xhtml',
  ];

  comment_form($defaults);
  ?>

</div><!-- #comments -->