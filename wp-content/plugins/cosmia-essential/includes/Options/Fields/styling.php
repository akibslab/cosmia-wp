<?php

/**
 * Theme Styling option field
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Styling', 'cosmia-essential'),
  'id'     => $prefix . 'styling_section',
  'icon'   => 'el el-icon-brush',
  'fields' => [
    [
      'id'          => $prefix . 'body_bg_color',
      'type'        => 'color',
      'title'       => esc_html__('Body Background Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Set the body background color for the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the body background color', 'cosmia-essential'),
      'default'     => '#f8f5f0',
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'body_text_color',
      'type'        => 'color',
      'title'       => esc_html__('Body Text Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Set the global text color for the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the body text color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'heading_color',
      'type'        => 'color',
      'title'       => esc_html__('All Heading Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site all headings color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the heading color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'primary_color',
      'type'        => 'color',
      'title'       => esc_html__('Primary Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site primary color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the primary color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'secondary_color',
      'type'        => 'color',
      'title'       => esc_html__('Secondary Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site secondary color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the secondary color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],

    [
      'id'     => 'tjn-general-style-section-1',
      'type'   => 'section',
      'title'  => esc_html__('Common Color', 'cosmia-essential'),
      'indent' => false,
    ],
    [
      'id'          => $prefix . 'common_black_color',
      'type'        => 'color',
      'title'       => esc_html__('Black Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site black color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the black color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
      'default'     => '#000000',
    ],
    [
      'id'          => $prefix . 'common_white_color',
      'type'        => 'color',
      'title'       => esc_html__('White Color', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site white color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the light white color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
      'default'     => '#ffffff',
    ],

    [
      'id'     => 'tjn-general-style-section-2',
      'type'   => 'section',
      'title'  => esc_html__('Background Color', 'cosmia-essential'),
      'indent' => false,
    ],
    [
      'id'          => $prefix . 'dark_bg_color',
      'type'        => 'color',
      'title'       => esc_html__('Dark Background', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site dark background color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the dark background color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'light_bg_color',
      'type'        => 'color',
      'title'       => esc_html__('Light Background', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site light background color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the light background color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],

    [
      'id'     => 'tjn-general-style-section-3',
      'type'   => 'section',
      'title'  => esc_html__('Border Color', 'cosmia-essential'),
      'indent' => false,
    ],
    [
      'id'          => $prefix . 'dark_border_color',
      'type'        => 'color',
      'title'       => esc_html__('Dark Border', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site dark border color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the dark border color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
    [
      'id'          => $prefix . 'light_border_color',
      'type'        => 'color',
      'title'       => esc_html__('Light Border', 'cosmia-essential'),
      'subtitle'    => esc_html__('Insert your site light border color HEX code. this color option work all over the site.', 'cosmia-essential'),
      'desc'        => esc_html__('Select the light border color.', 'cosmia-essential'),
      'color_alpha' => true,
      'transparent' => false,
    ],
  ],
]);
