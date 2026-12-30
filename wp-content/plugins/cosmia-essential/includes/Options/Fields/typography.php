<?php

/**
 * Theme General option field
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

$prefix = 'tjn_';

Redux::set_section('cosmia_options', [
  'title'  => esc_html__('Typography', 'cosmia-essential'),
  'id'     => $prefix . 'typography_section',
  'icon'   => 'el el-icon-font',
  'fields' => [
    [
      'id'             => $prefix . 'typo_body',
      'type'           => 'typography',
      'title'          => esc_html__('Body Font (Paragraph)', 'cosmia-essential'),
      'subtitle'       => esc_html__('The body font, by default, affects all elements under the body except for certain special elements that fall under the heading font.', 'cosmia-essential'),
      'google'         => true,
      'font-family'    => true,
      'color'          => false,
      'font-backup'    => false,
      'text-transform' => false,
      'text-align'     => false,
      'font-style'     => false,
      'subsets'        => false,
      'word-spacing'   => false,
      'letter-spacing' => false,
      'all_styles'     => true,
      'units'          => 'px',
    ],
    [
      'id'             => $prefix . 'typo_heading',
      'type'           => 'typography',
      'title'          => esc_html__('Heading Font', 'cosmia-essential'),
      'subtitle'       => esc_html__('These typography settings apply only to headings and certain special elements.', 'cosmia-essential'),
      'google'         => true,
      'color'          => false,
      'subsets'        => false,
      'word-spacing'   => false,
      'letter-spacing' => false,
      'font-size'      => false,
      'line-height'    => false,
      'text-align'     => false,
      'all_styles'     => true,
      'units'          => 'px',
    ],
  ],
]);
