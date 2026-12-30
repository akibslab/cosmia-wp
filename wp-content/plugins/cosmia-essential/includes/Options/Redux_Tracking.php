<?php

/**
 * Redux Tracking
 * Disables Redux tracking/newsletter popups.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Options;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Redux_Tracking {

  public $options = [];
  public $parent;

  private static $instance = null;

  public static function get_instance() {
    if (null === self::$instance) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  public function __construct() {
  }

  public function load($parent) {
  }

  public function _enqueue_tracking() {
  }

  public function _enqueue_newsletter() {
  }

  public function tracking_request() {
  }

  public function newsletter_request() {
  }

  public function print_scripts($selector, $options, $button1, $button2 = false, $button2_function = '', $button1_function = '') {
  }

  public function tracking() {
  }
}
