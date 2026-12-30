<?php

/**
 * Theme Logos & Favicon option field
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Logos & Favicon', 'cosmia-essential'),
  'id'     =>  $prefix . 'logo_favicon',
  'icon'   => 'el el-icon-picture',
  'fields' => [
    [
      'id'           => $prefix . 'brand_logo',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Brand Logo', 'cosmia-essential'),
      'default'      => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . 'logos/brand-logo.png'],
      'subtitle'     => esc_html__('Upload a brand logo.', 'cosmia-essential'),
    ],
    [
      'id'           => $prefix . 'favicon',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Favicon', 'cosmia-essential'),
      'default'      => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . 'favicon.png'],
      'subtitle'     => esc_html__('Upload a favicon.', 'cosmia-essential'),
    ],
    [
      'id'           => $prefix . 'primary_logo',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Primary Logo', 'cosmia-essential'),
      'default'      => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . 'logos/primary-logo.png'],
      'subtitle'     => esc_html__('Upload a primary logo for theme default header.', 'cosmia-essential'),
    ],
    [
      'id'           => $prefix . 'mobile_logo',
      'type'         => 'media',
      'url'          => true,
      'preview_size' => 'thumbnail',
      'title'        => esc_html__('Mobile Logo', 'cosmia-essential'),
      'default'      => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . 'logos/mobile-logo.png'],
      'subtitle'     => esc_html__('Upload a mobile logo for theme default.', 'cosmia-essential'),
    ],
  ],
]);
