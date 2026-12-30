<?php

/**
 * TGM Plugins
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

// TGM Config class
class TGM_Required_Plugins {

  public function __construct() {
    add_action('tgmpa_register', [$this, 'register_required_plugins']);
  }

  public function register_required_plugins() {

    $plugins = [];

    // Bundled plugins
    $plugins[] = [
      'name'         => esc_html__('Cosmia Essential', 'cosmia'),
      'slug'         => 'cosmia-essential',
      'source'       => 'cosmia-essential.zip',
      'version'  => defined('COSMIA_ESSENTIAL_VERSION') ? COSMIA_ESSENTIAL_VERSION : '',
      'required'     => true,
    ];

    // Repository plugins (always available)
    $repo_plugins = [
      [
        'name'     => esc_html__('Elementor', 'cosmia'),
        'slug'     => 'elementor',
        'required' => true,
      ],
      [
        'name'     => esc_html__('DesignSuite', 'cosmia'),
        'slug'     => 'designsuite',
        'required' => true,
      ],
      [
        'name'     => esc_html__('Contact Form 7', 'cosmia'),
        'slug'     => 'contact-form-7',
        'required' => true,
      ],
      [
        'name'     => esc_html__('One Click Demo Import', 'cosmia'),
        'slug'     => 'one-click-demo-import',
        'required' => false,
      ],
    ];

    $plugins = array_merge($plugins, $repo_plugins);

    // TGMPA Config
    $config = [
      'id'           => 'cosmia',
      'default_path' => get_template_directory() . "/inc/plugins/",
      'menu'         => 'cosmia-install-plugins',
      'parent_slug'  => 'cosmia_dashboard',
      'capability'   => 'manage_options',
      'has_notices'  => true,
      'dismissable'  => true,
      'is_automatic' => false,
      'message'      => cosmia_kses("<p class='notice notice-warning'>The following plugins are required or recommended for the Cosmia theme. Please install and activate them.</p>"),
    ];

    tgmpa($plugins, $config);
  }
}
new TGM_Required_Plugins;
