<?php

/**
 * Backdrop Filter
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Extensions;

use Elementor\Controls_Manager;
use Elementor\Plugin;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Animation class.
 */
class Backdrop_Filter {

  /**
   * Instance.
   */
  private static $instance = null;

  /**
   * Get instance.
   */
  public static function instance() {
    if (is_null(self::$instance)) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  /**
   * Constructor.
   */
  private function __construct() {
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    // controls
    add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'register_backdrop_filter_controls']);
    add_action('elementor/element/container/section_layout/after_section_end', [$this, 'register_backdrop_filter_controls']);

    add_action('elementor/preview/enqueue_scripts', [$this, 'enqueue_scripts']);
  }

  /**
   * Enqueue Scripts
   */
  public static function enqueue_scripts() {
  }


  /**
   * Register Controls
   */
  public static function register_backdrop_filter_controls($element) {
    $element->start_controls_section(
      '_section_tjn_backdrop_filter',
      [
        'label' => sprintf('<span class="tjni-logo"></span> %s', esc_html__('Backdrop Filter', 'cosmia-essential')),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $element->add_control(
      'tjn_backdrop_filter_type',
      [
        'label'     => esc_html__('Filter Type', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'none',
        'options'   => [
          'none'       => esc_html__('None', 'cosmia-essential'),
          'blur'       => esc_html__('Blur', 'cosmia-essential'),
          'brightness' => esc_html__('Brightness', 'cosmia-essential'),
          'contrast'   => esc_html__('Contrast', 'cosmia-essential'),
          'grayscale'  => esc_html__('Grayscale', 'cosmia-essential'),
          'hue-rotate' => esc_html__('Hue Rotate', 'cosmia-essential'),
          'invert'     => esc_html__('Invert', 'cosmia-essential'),
          'opacity'    => esc_html__('Opacity', 'cosmia-essential'),
          'sepia'      => esc_html__('Sepia', 'cosmia-essential'),
          'saturate'   => esc_html__('Saturate', 'cosmia-essential'),
        ],
      ]
    );
    // Blur.
    $element->add_control(
      'tjn_backdrop_filter_blur',
      [
        'label'      => esc_html__('Blur', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
        ],
        'default' => [
          'unit' => 'px',
          'size' => 20,
        ],
        'selectors' => [
          '{{WRAPPER}}' => 'backdrop-filter: blur({{SIZE}}{{UNIT}});',
        ],
        'condition' => [
          'tjn_backdrop_filter_type'   => 'blur',
        ],
      ]
    );

    // Percentage-based filters.
    $percentage_filters = [
      'brightness' => esc_html__('Brightness', 'cosmia-essential'),
      'contrast'   => esc_html__('Contrast', 'cosmia-essential'),
      'grayscale'  => esc_html__('Grayscale', 'cosmia-essential'),
      'invert'     => esc_html__('Invert', 'cosmia-essential'),
      'opacity'    => esc_html__('Opacity', 'cosmia-essential'),
      'sepia'      => esc_html__('Sepia', 'cosmia-essential'),
      'saturate'   => esc_html__('Saturate', 'cosmia-essential'),
    ];

    foreach ($percentage_filters as $filter => $label) {
      $element->add_control(
        'tjn_backdrop_filter_' . $filter,
        [
          'label'      => $label,
          'type'       => Controls_Manager::SLIDER,
          'size_units' => ['%'],
          'range'      => [
            '%' => [
              'min'  => 0,
              'max'  => 200,
              'step' => 1,
            ],
          ],
          'default' => [
            'unit' => '%',
            'size' => 100,
          ],
          'selectors' => [
            '{{WRAPPER}}' => "backdrop-filter: {$filter}({{SIZE}}{{UNIT}});",
          ],
          'condition' => [
            'tjn_backdrop_filter_type'   => $filter,
          ],
        ]
      );
    }
    // Hue rotate.
    $element->add_control(
      'tjn_backdrop_filter_hue_rotate',
      [
        'label'      => esc_html__('Hue Rotate', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['deg'],
        'range'      => [
          'deg' => [
            'min'  => 0,
            'max'  => 360,
            'step' => 1,
          ],
        ],
        'default' => [
          'unit' => 'deg',
          'size' => 0,
        ],
        'selectors' => [
          '{{WRAPPER}}' => 'backdrop-filter: hue-rotate({{SIZE}}{{UNIT}});',
        ],
        'condition' => [
          'tjn_backdrop_filter_type'   => 'hue-rotate',
        ],
      ]
    );
    $element->end_controls_section();
  }
}
