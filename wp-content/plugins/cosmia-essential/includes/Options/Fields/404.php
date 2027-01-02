<?php

/**
 * Theme 404 option field
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('404 Page', 'cosmia-essential'),
  'id'     => $prefix . '404_page_section',
  'icon'   => 'el el-error',
  'fields' => [
    [
      'id'       => $prefix . 'error_img',
      'type'     => 'media',
      'url'      => true,
      'title'    => esc_html__('Error Image', 'cosmia-essential'),
      'default'  => ['url' => COSMIA_ESSENTIAL_IMAGE_URL . '404/error-img.png'],
      'subtitle' => esc_html__('Upload an image for the 404 error page.', 'cosmia-essential'),
    ],
    [
      'id'      => $prefix . 'error_title',
      'type'    => 'text',
      'title'   => esc_html__('Title', 'cosmia-essential'),
      'desc'    => esc_html__('Set the title displayed on the 404 error page.', 'cosmia-essential'),
      'default' => esc_attr__('Oooop! Page not found', 'cosmia-essential'),
    ],
    [
      'id'      => $prefix . 'error_desc',
      'type'    => 'textarea',
      'rows'    => 3,
      'title'   => esc_html__('Description', 'cosmia-essential'),
      'desc'    => esc_html__('Enter the description displayed on the 404 error page.', 'cosmia-essential'),
      'default' => esc_html__("You are here because you entered the address of a page that no longer exists or has been moved to a different address", 'cosmia-essential'),
    ],
    [
      'id'      => $prefix . 'error_button_text',
      'type'    => 'text',
      'title'   => esc_html__('Button Text', 'cosmia-essential'),
      'desc'    => esc_html__('Customize the button text for returning to the homepage.', 'cosmia-essential'),
      'default' => esc_attr__('Go back to home', 'cosmia-essential'),
    ],
  ],
]);
