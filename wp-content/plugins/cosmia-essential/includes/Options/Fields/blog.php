<?php

/**
 * Theme Blog option field
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title' => esc_html__('Blog', 'cosmia-essential'),
  'id'    => $prefix . 'blog_section',
  'icon'  => 'el el-file-edit',
]);

// Archive Blog
Redux::set_section('cosmia_options', [
  'title'      => esc_html__('Archive', 'cosmia-essential'),
  'id'         => $prefix . 'blog_archive',
  'subsection' => true,
  'fields'     => [
    [
      'id'       => $prefix . 'blog_page_header',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Page Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable page header on the blog archive page.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_page_header_title',
      'type'     => 'text',
      'title'    => esc_html__('Page Header Title', 'cosmia-essential'),
      'subtitle' => esc_html__('Set the title for the blog page header.', 'cosmia-essential'),
      'default'  => esc_html__('Latest Blog', 'cosmia-essential'),
      'required' => [
        [$prefix . 'blog_page_header', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'blog_page_header_img',
      'type'     => 'media',
      'url'      => true,
      'title'    => esc_html__('Page Header Image', 'cosmia-essential'),
      'subtitle' => esc_html__('Upload an image for the page header background.', 'cosmia-essential'),
      'required' => [
        [$prefix . 'blog_page_header', 'equals', 1],
      ],
    ],

    [
      'id'      => $prefix . 'blog_sidebar_position',
      'type'    => 'image_select',
      'title'   => esc_html__('Sidebar Position', 'cosmia-essential'),
      'options' => [
        'left-sidebar'  => [
          'alt'   => esc_html__('Left Sidebar', 'cosmia-essential'),
          'img'   => COSMIA_ESSENTIAL_IMAGE_URL . 'admin/left-sidebar.png',
          'title' => esc_html__('Left Sidebar', 'cosmia-essential'),
        ],
        'right-sidebar' => [
          'alt'   => esc_html__('Right Sidebar', 'cosmia-essential'),
          'img'   => COSMIA_ESSENTIAL_IMAGE_URL . 'admin/right-sidebar.png',
          'title' => esc_html__('Right Sidebar', 'cosmia-essential'),
        ],
        'no-sidebar'    => [
          'alt'   => esc_html__('No Sidebar', 'cosmia-essential'),
          'img'   => COSMIA_ESSENTIAL_IMAGE_URL . 'admin/no-sidebar.png',
          'title' => esc_html__('No Sidebar', 'cosmia-essential'),
        ],
      ],
      'default' => 'right-sidebar',
    ],
    [
      'id'       => $prefix . 'blog_author',
      'type'     => 'switch',
      'title'    => esc_html__('Show Author', 'cosmia-essential'),
      'subtitle' => esc_html__('Display the author on blog posts.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_category',
      'type'     => 'switch',
      'title'    => esc_html__('Show Category', 'cosmia-essential'),
      'subtitle' => esc_html__('Display the post category on blog posts.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_date',
      'type'     => 'switch',
      'title'    => esc_html__('Show Date', 'cosmia-essential'),
      'subtitle' => esc_html__('Display the post date on blog posts.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_comment',
      'type'     => 'switch',
      'title'    => esc_html__('Show Comments', 'cosmia-essential'),
      'subtitle' => esc_html__('Display the number of comments on blog posts.', 'cosmia-essential'),
      'default'  => 0,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_button',
      'type'     => 'switch',
      'title'    => esc_html__('Show Button', 'cosmia-essential'),
      'subtitle' => esc_html__('Show a button on blog posts.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_button_text',
      'type'     => 'text',
      'title'    => esc_html__('Button Text', 'cosmia-essential'),
      'default'  => esc_html__('Read More', 'cosmia-essential'),
      'required' => [
        [$prefix . 'blog_button', 'equals', true],
      ],
    ],
  ],
]);

// Single Blog
Redux::set_section('cosmia_options', [
  'title'      => esc_html__('Single', 'cosmia-essential'),
  'id'         => $prefix . 'blog_single',
  'subsection' => true,
  'fields'     => [
    [
      'id'       => $prefix . 'blog_single_page_header',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Page Header', 'cosmia-essential'),
      'subtitle' => esc_html__('Enable page header on single blog posts.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Enabled', 'cosmia-essential'),
      'off'      => esc_html__('Disabled', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_single_page_header_title',
      'type'     => 'text',
      'title'    => esc_html__('Page Header Title', 'cosmia-essential'),
      'subtitle' => esc_html__('Set the title for the single blog page header.', 'cosmia-essential'),
      'required' => [
        [$prefix . 'blog_single_page_header', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'blog_single_page_header_img',
      'type'     => 'media',
      'url'      => true,
      'title'    => esc_html__('Page Header Image', 'cosmia-essential'),
      'subtitle' => esc_html__('Upload an image for the page header background.', 'cosmia-essential'),
      'required' => [
        [$prefix . 'blog_single_page_header', 'equals', 1],
      ],
    ],
    [
      'id'       => $prefix . 'blog_tags',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Blog Tags', 'cosmia-essential'),
      'subtitle' => esc_html__('Allow to post tag lists on post content bottom.', 'cosmia-essential'),
      'default'  => 1,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_social_share',
      'type'     => 'switch',
      'title'    => esc_html__('Enable Social Share', 'cosmia-essential'),
      'subtitle' => esc_html__('Allow to share blog posts on social media.', 'cosmia-essential'),
      'default'  => 0,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
    [
      'id'       => $prefix . 'blog_post_navigation',
      'type'     => 'switch',
      'title'    => esc_html__('Show Post Navigation', 'cosmia-essential'),
      'subtitle' => esc_html__('Display the post navigation on blog single.', 'cosmia-essential'),
      'default'  => 0,
      'on'       => esc_html__('Yes', 'cosmia-essential'),
      'off'      => esc_html__('No', 'cosmia-essential'),
    ],
  ],
]);
