<?php

/**
 * Theme filters
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Rearrange Comment Form
 */
function tjn_rearrange_comment_form($fields) {
  $comment = $fields['comment'];
  $author  = $fields['author'];
  $email   = $fields['email'];
  $url     = $fields['url'];
  $cookies = $fields['cookies'];

  unset($fields['comment']);
  unset($fields['author']);
  unset($fields['email']);
  unset($fields['url']);
  unset($fields['cookies']);

  $fields['comment'] = $comment;
  $fields['author']  = $author;
  $fields['email']   = $email;
  $fields['url']     = $url;
  $fields['cookies'] = $cookies;

  return $fields;
}
add_filter('comment_form_fields', 'tjn_rearrange_comment_form');
