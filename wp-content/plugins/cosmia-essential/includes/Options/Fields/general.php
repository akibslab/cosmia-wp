<?php

/**
 * Theme General option field
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('General', 'cosmia-essential'),
  'id'     => 'general',
  'icon'   => 'el el-cog',
  'fields' => [
    [
      'id'       => $prefix . 'site_width',
      'type'     => 'button_set',
      'title'    => esc_html__('Site Container Width', 'cosmia-essential'),
      'subtitle' => esc_html__('Select website container width.', 'cosmia-essential'),
      'options'  => [
        '1170px' => '1140px',
        '1350px' => '1320px',
        '1470px' => '1440px',
        '100%'   => esc_html__('Full Width', 'cosmia-essential'),
      ],
      'default'  => '1350px',
    ],
    [
      'id'       => $prefix . 'smooth_scroll',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Smooth Scroll', 'cosmia-essential'),
      'subtitle' => esc_html__('Turn this on to enable smooth scrolling across the website.', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'scroll_to_top',
      'type'     => 'switch',
      'title'    => esc_html__('Scroll to Top', 'cosmia-essential'),
      'subtitle' => esc_html__('Show the scroll-to-top button', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'preloader',
      'type'     => 'switch',
      'title'    => esc_html__('Site Preloader', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable the site preloader', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'           => $prefix . 'preloader_logo',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Preloader Logo', 'cosmia-essential'),
      'default'      => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . 'logos/loader.svg'],
      'subtitle'     => esc_html__('Upload a loader logo for the preloader.', 'cosmia-essential'),
      'required'     => [
        [$prefix . 'preloader', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'custom_cursor',
      'type'     => 'switch',
      'title'    => esc_html__('Custom Cursor', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable the site custom cursor', 'cosmia-essential'),
      'default'  => '0',
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
  ],
]);
