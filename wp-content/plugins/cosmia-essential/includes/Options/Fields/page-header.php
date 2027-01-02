<?php

/**
 * Theme Page Header option field
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Page Header', 'cosmia-essential'),
  'id'     => $prefix . 'page_header_section',
  'icon'   => 'el el-minus',
  'fields' => [
    [
      'id'       => $prefix . 'enable_page_header',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Page Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable page header on the site.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'           => $prefix . 'page_header_img',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Page Header Image', 'cosmia-essential'),
      'subtitle'     => esc_html__('Upload an image for the page header background.', 'cosmia-essential'),
      'required'     => [
        [$prefix . 'enable_page_header', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'page_header_navigation',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Page Header Navigation', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable or disable page header navigation.', 'cosmia-essential'),
      'default'  => 0,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
      'required' => [
        [$prefix . 'enable_page_header', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'page_header_navigation_parent_title',
      'type'     => 'text',
      'title'    => esc_html__('Page Header Parent Title', 'cosmia-essential'),
      'subtitle' => esc_html__('Set the title for the page header navigation parent link.', 'cosmia-essential'),
      'default'  => esc_html__('Home', 'cosmia-essential'),
      'required' => [
        [$prefix . 'enable_page_header', 'equals', 1],
        [$prefix . 'page_header_navigation', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'page_header_navigation_current_title_length',
      'type'     => 'text',
      'validate' => ['numeric'],
      'title'    => esc_html__('Current Title Length', 'cosmia-essential'),
      'subtitle' => esc_html__('Set the title length for the page header navigation current title.', 'cosmia-essential'),
      'default'  => esc_html__('3', 'cosmia-essential'),
      'required' => [
        [$prefix . 'enable_page_header', 'equals', 1],
        [$prefix . 'page_header_navigation', 'equals', 1],
      ],
    ],
  ],
]);
