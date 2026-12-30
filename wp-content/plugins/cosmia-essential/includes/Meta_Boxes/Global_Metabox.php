<?php

/**
 * Theme Metabox
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Meta_Boxes;

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Global_Metabox {

  /**
   * Instance.
   *
   * @var Core
   */
  private static $instance = null;


  /**
   * Get instance.
   *
   * @return Core
   */
  public static function instance() {
    if (null === self::$instance) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  public function __construct() {
    add_filter('rwmb_meta_boxes', [$this, 'tjn_page_sidebar_metaboxes']);
    add_filter('rwmb_meta_boxes', [$this, 'tjn_page_metaboxes']);
  }

  /**
   * Page Sidebar
   */
  public function tjn_page_sidebar_metaboxes($meta_boxes) {
    $prefix = 'tjn_';

    $meta_boxes[] = [
      'id'         => $prefix . 'page_sidebar_metabox',
      'title'      => esc_html__('Page Sidebar', 'cosmia-essential'),
      'post_types' => ['page'],
      'context'    => 'side',
      'priority'   => 'high',
      'fields'     => [
        [
          'id'        => $prefix . 'page_sidebar_enable',
          'name'      => esc_html__('Show Specific Sidebar?', 'cosmia-essential'),
          'type'      => 'switch',
          'style'     => 'rounded',
          'on_label'  => esc_html__('Yes', 'cosmia-essential'),
          'off_label' => esc_html__('No', 'cosmia-essential'),
          'std'       => false,
        ],
        [
          'id'       => $prefix . 'page_selected_sidebar',
          'name'     => esc_html__('Select Sidebar', 'cosmia-essential'),
          'type'     => 'select',
          'multiple' => false,
          'options'  => tjn_get_registered_sidebars(),
          'std'      => 'none',
          'visible' => [$prefix . 'page_sidebar_enable', '=', 1],
        ],
        [
          'id'       => $prefix . 'page_sidebar_position',
          'name'     => esc_html__('Sidebar Position', 'cosmia-essential'),
          'type'     => 'select',
          'multiple' => false,
          'options'  => [
            'right' => esc_html__('Right Sidebar', 'cosmia-essential'),
            'left'  => esc_html__('Left Sidebar', 'cosmia-essential'),
          ],
          'std'      => 'right',
          'visible' => [$prefix . 'page_sidebar_enable', '=', 1],
        ],
      ],
    ];

    return apply_filters('tjn_page_sidebar_meta', $meta_boxes);
  }


  /**
   * Page Header
   */
  public function tjn_page_metaboxes($meta_boxes) {
    $prefix = 'tjn_';

    // $post_types = get_post_types(
    //   [
    //     'public' => true,
    //   ],
    //   'names'
    // );
    // unset($post_types['attachment']);
    // unset($post_types['e-floating-buttons']);
    // unset($post_types['elementor_library']);

    $meta_boxes[] = [
      'id'         => $prefix . 'page_header_metabox',
      'title'      => esc_html__('Page Header Settings', 'cosmia-essential'),
      'post_types' => ['page',], // Apply to pages
      'context'    => 'normal',
      'priority'   => 'high',
      'fields'     => [
        [
          'id'        => $prefix . 'page_header_enable',
          'name'      => esc_html__('Enable Page Header', 'cosmia-essential'),
          'type'      => 'switch',
          'style'     => 'rounded',
          'desc'      => esc_html__('Enable or Disable page header.', 'cosmia-essential'),
          'on_label'  => esc_html__('Enable', 'cosmia-essential'),
          'off_label' => esc_html__('Disable', 'cosmia-essential'),
          'std'       => true,
        ],
        [
          'id'      => $prefix . 'page_header_title',
          'name'    => esc_html__('Page Header Title', 'cosmia-essential'),
          'type'    => 'text',
          'desc'    => esc_html__('Enter the title for the page header.', 'cosmia-essential'),
          'visible' => [$prefix . 'page_header_enable', '=', 1],
        ],
        [
          'id'               => $prefix . 'page_header_bg_image',
          'name'             => esc_html__('Page Header Background Image', 'cosmia-essential'),
          'type'             => 'image_advanced',
          'desc'             => esc_html__('Upload an image for the page header background.', 'cosmia-essential'),
          'max_file_uploads' => 1,
          'visible'          => [$prefix . 'page_header_enable', '=', 1],
        ],
      ],
    ];

    return apply_filters('tjn_page_meta', $meta_boxes);
  }
}
