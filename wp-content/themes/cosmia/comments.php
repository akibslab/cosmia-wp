<?php

/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if (post_password_required()) {
  return;
}

if (have_comments() || comments_open()) :

  if (has_action('tjn_cosmia_render_post_comments')) {
    do_action('tjn_cosmia_render_post_comments');
  } else {
?>
    <div id="comments" class="tjn_comments_container">

      <?php if (get_comments_number() >= 1) : ?>
        <div class="tjn_comments_wrap">
          <?php
          $comment_no   = number_format_i18n(get_comments_number());
          $comment_text = (!empty($comment_no) and ($comment_no > 1)) ? esc_html__('Comments ', 'cosmia') : esc_html__('Comment ', 'cosmia');
          $comment_no   = (!empty($comment_no) and ($comment_no > 0)) ? '<h3 class="comment_title">' . esc_html($comment_text . '(' . $comment_no . ')') . '</h3>' : ' ';
          print sprintf("%s", $comment_no);
          ?>

          <div class="tjn_latest_comments">
            <ul>
              <?php wp_list_comments([
                'style'       => 'ul',
                'callback'    => 'tjn_comment',
                'avatar_size' => 80,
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
            <h1 class="screen-reader-text"><?php esc_html_e('Comment navigation', 'cosmia'); ?></h1>
            <div class="row">
              <div class="col-md-6">
                <div class="nav-previous "><?php previous_comments_link(esc_html__('&larr; Older ', 'cosmia')); ?></div>
              </div>
              <div class="col-md-6">
                <div class="nav-next "><?php next_comments_link(esc_html__('Newer &rarr;', 'cosmia')); ?></div>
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
        'author' => '<div class="row"><div class="col-md-6"><input class="tjn_form_control" placeholder="' . esc_attr__('Enter Name', 'cosmia') . '" id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . ' /></div>',
        'email'  => '<div class="col-md-6"><input class="tjn_form_control" placeholder="' . esc_attr__('Enter Email', 'cosmia') . '" id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' . $aria_req . ' /></div>',
        'url'    => '<div class="col-md-12"><input class="tjn_form_control" placeholder="' . esc_attr__('Enter Website', 'cosmia') . '" id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></div></div>',
      ];

      if (is_user_logged_in()) {
        $cl = 'loginformuser';
      } else {
        $cl = '';
      }
      $defaults = [
        'fields'        => $fields,
        'comment_field' => '
          <div class="row">
              <div class="col-12 ' . $cl . '">
                <textarea class="tjn_form_control msg-box" placeholder="' . esc_attr__('Type Your Comments', 'cosmia') . '" id="comment" name="comment" cols="45" rows="8" aria-required="true"></textarea>
              </div>
              <div class="clearfix"></div>
          </div>',

        'id_form'       => 'tjnCommentForm',
        'class_form'         => 'tjn_comment_form',
        'id_submit'       => 'submit',
        'class_submit'     => 'submit tjn-btn-primary',
        'label_submit'     => esc_html__('Submit Now', 'cosmia'),
        'submit_field' =>  '<div class="form-submit default-details__cmtbtn">%1$s %2$s</div>',
        'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="%3$s" >
            <span class="btn_text"><span>%4$s</span></span>
            <span class="btn_icon"><i class="tjni-t-arrow-right"></i></span>
          </button>',
        'format'        => 'xhtml',
      ];

      comment_form($defaults);
      ?>

    </div><!-- #comments -->
<?php }
endif; ?>