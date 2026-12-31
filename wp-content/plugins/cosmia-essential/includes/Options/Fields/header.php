<?php

/**
 * Theme Header option field
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Header', 'cosmia-essential'),
  'id'     => $prefix . 'header_section',
  'icon'   => 'el el-icon-website',
  'desc'    => wp_kses_post('<span class="tjn-alert warning">This feature is supported only with the default header and is not compatible with Elementor Header templates.</span>'),
  'fields' => [
    [
      'id'       => $prefix . 'header_transparent',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Transparent Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Turn the transparent header on or off.', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'header_sticky',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Sticky Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Turn the sticky header on or off.', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'header_button',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Button in Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Turn the header button on or off.', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'header_button_text',
      'type'     => 'text',
      'title'    => esc_html__('Button Text', 'cosmia-essential'),
      'default'  => esc_html__('Get Started', 'cosmia-essential'),
      'required' => [
        [$prefix . 'header_button', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'header_button_link',
      'type'     => 'text',
      'title'    => esc_html__('Button Link', 'cosmia-essential'),
      'default'  => esc_attr("#"),
      'required' => [
        [$prefix . 'header_button', 'equals', 1],
      ],
    ],
  ],
]);
