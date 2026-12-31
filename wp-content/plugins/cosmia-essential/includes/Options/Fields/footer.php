<?php

/**
 * Theme footer option field
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Footer', 'cosmia-essential'),
  'id'     => $prefix . 'footer_section',
  'icon'   => 'el el-photo',
  'desc'    => tjn_kses('<span class="tjn-alert warning">This feature is supported only with the default footer and is not compatible with Elementor Footer templates.</span>'),
  'fields' => [
    [
      'id'       => $prefix . 'footer_widget_column',
      'type'     => 'select',
      'title'    => esc_html__('Footer Widget Columns', 'cosmia-essential'),
      'subtitle' => esc_html__('Choose the number of columns for footer widgets.', 'cosmia-essential'),
      'options'  => [
        '4' => esc_html__('4 Columns', 'cosmia-essential'),
        '3' => esc_html__('3 Columns', 'cosmia-essential'),
        '2' => esc_html__('2 Columns', 'cosmia-essential'),
      ],
      'default'  => '4',
    ],
    [
      'id'       => $prefix . 'footer_menu',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Footer Menu', 'cosmia-essential'),
      'subtitle' => esc_html__('Display a menu in the footer bottom section.', 'cosmia-essential'),
      'default'  => 0,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'          => $prefix . 'footer_copyright',
      'type'        => 'textarea',
      'rows'        => 3,
      'title'       => esc_html__('Copyright Text', 'cosmia-essential'),
      'default'     => tjn_kses('&copy; [year] <a target="_blank" href="#">Cosmia</a>. All Rights Reserved.'),
      'description' => esc_html__('Enter the footer copyright text here.', 'cosmia-essential'),
    ]
  ]
]);
