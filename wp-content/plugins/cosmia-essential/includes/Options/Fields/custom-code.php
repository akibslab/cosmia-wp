<?php

/**
 * Theme Custom Code option field
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'      => esc_html__('Custom Code', 'cosmia-essential'),
  'id'         => $prefix . 'custom_code_section',
  'icon'       => 'el el-cogs',
  'fields'     => [
    [
      'id'       => $prefix . 'custom_css',
      'type'     => 'ace_editor',
      'title'    => esc_html__('Custom CSS Code', 'cosmia-essential'),
      'subtitle' => esc_html__('Paste your custom CSS styles here.', 'cosmia-essential'),
      'mode'     => 'css',
      'theme'    => 'monokai',
      'args'     => ['useWorker' => false], // The syntax-check helper is not bundled.
    ],
    [
      'id'       => $prefix . 'custom_js_header',
      'type'     => 'ace_editor',
      'title'    => esc_html__('Header JavaScript', 'cosmia-essential'),
      'subtitle' => esc_html__('Insert JavaScript (e.g., analytics) before the closing </head> tag.', 'cosmia-essential'),
      'mode'     => 'javascript',
      'theme'    => 'chrome',
      'args'     => ['useWorker' => false], // The syntax-check helper is not bundled.
    ],
    [
      'id'       => $prefix . 'custom_js_footer',
      'type'     => 'ace_editor',
      'title'    => esc_html__('Footer JavaScript', 'cosmia-essential'),
      'subtitle' => esc_html__('Insert JavaScript before the closing </body> tag.', 'cosmia-essential'),
      'mode'     => 'javascript',
      'theme'    => 'chrome',
      'args'     => ['useWorker' => false], // The syntax-check helper is not bundled.
    ]
  ]
]);
