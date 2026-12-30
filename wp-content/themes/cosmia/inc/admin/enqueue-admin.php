<?php

/**
 * Theme admin scripts
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Enqueue Admin JS & CSS Files
 */
function tjn_enqueue_admin_assets() {
  wp_enqueue_style('tjn-admin-magnific-popup', TJN_CSS_URI . 'admin/magnafic-popup.min.css', [], '1.1.0', 'all');
  wp_enqueue_style('tjn-cosmia-admin', TJN_CSS_URI . 'admin/tjn-admin.css', [], TJN_VERSION, 'all');

  wp_enqueue_script('tjn-admin-magnific-popup', TJN_JS_URI . 'admin/magnific-popup.min.js', ['jquery'], '1.1.0');
  wp_enqueue_script('tjn-cosmia-admin-ajax', TJN_JS_URI . 'admin/tjn-admin.js', ['jquery'], null, true);
  wp_localize_script(
    'tjn-cosmia-admin-ajax',
    'tjn_cosmia_admin_vars',
    [
      'nonce'        => wp_create_nonce('cosmia-admin-nonce'),
      'ajaxurl'      => admin_url('admin-ajax.php'),
      'redirect_deactivate' => admin_url('admin.php?page=cosmia_get-started'),
      'redirect_activate'  => admin_url('admin.php?page=cosmia-install-plugins'),
    ]
  );
}
add_action('admin_enqueue_scripts', 'tjn_enqueue_admin_assets');
