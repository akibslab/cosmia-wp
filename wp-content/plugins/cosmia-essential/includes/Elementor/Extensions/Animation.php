<?php

/**
 * Animation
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
class Animation {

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
    add_action('elementor/element/section/section_advanced/after_section_end', [$this, 'register_animation_controls']);
    add_action('elementor/element/column/section_advanced/after_section_end', [$this, 'register_animation_controls']);
    add_action('elementor/element/common/_section_style/after_section_end', [$this, 'register_animation_controls']);
    add_action('elementor/element/container/section_layout/after_section_end', [$this, 'register_animation_controls']);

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
  public static function register_animation_controls($element) {
    $element->start_controls_section(
      '_section_tjn_animation',
      [
        'label' => sprintf('<span class="tjni-logo"></span> %s', esc_html__('Animation', 'cosmia-essential')),
        'tab'   => Controls_Manager::TAB_ADVANCED,
      ]
    );
    $element->add_control(
      'tjn_animation',
      [
        'label'              => esc_html__('Animation', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'none',
        'separator'          => 'before',
        'options'            => [
          'none' => esc_html__('None', 'cosmia-essential'),
          'fade' => esc_html__('Fade Animation', 'cosmia-essential'),
          'move' => esc_html__('3D Move', 'cosmia-essential'),
        ],
        'prefix_class'       => 'tjn-animation-',
        'render_type'        => 'none', // template
        'frontend_available' => true,
      ]
    );
    $element->add_control(
      'tjn_enable_animation_editor',
      [
        'label'              => esc_html__('Enable On Editor', 'cosmia-essential'),
        'description'        => esc_html__('For better performance in editor mode, keep the setting turned off.', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'frontend_available' => true,
        'return_value'       => 'yes',
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
      ]
    );
    $element->add_control(
      'play_animation_content',
      [
        'label'       => esc_html__('Play Animation', 'cosmia-essential'),
        'type'        => Controls_Manager::BUTTON,
        'separator'   => 'after',
        'button_type' => 'success',
        'text'        => esc_html__('Play', 'cosmia-essential'),
        'event'       => 'tjn:editor:play_animation',
        'condition'   => [
          'tjn_animation!'              => 'none',
          'tjn_enable_animation_editor' => 'yes',
        ],
      ]
    );
    $element->add_control(
      'delay',
      [
        'label'              => esc_html__('Delay', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'min'                => 0,
        'max'                => 10,
        'step'               => 0.1,
        'default'            => .15,
        'render_type'        => 'none', // template
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
        'frontend_available' => true,
      ]
    );
    $element->add_control(
      'tjn_on_scroll',
      [
        'label'              => esc_html__('Animation on scroll', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'label_on'           => esc_html__('Yes', 'cosmia-essential'),
        'label_off'          => esc_html__('No', 'cosmia-essential'),
        'return_value'       => 1,
        'default'            => 1,
        'render_type'        => 'none', // template
        'frontend_available' => true,
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
      ]
    );
    $element->add_control(
      'tjn_fade_from',
      [
        'label'              => esc_html__('Fade from', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'bottom',
        'render_type'        => 'none', // template
        'options'            => [
          'top'    => esc_html__('Top', 'cosmia-essential'),
          'bottom' => esc_html__('Bottom', 'cosmia-essential'),
          'left'   => esc_html__('Left', 'cosmia-essential'),
          'right'  => esc_html__('Right', 'cosmia-essential'),
          'in'     => esc_html__('In', 'cosmia-essential'),
          'scale'  => esc_html__('Zoom', 'cosmia-essential'),
        ],
        'frontend_available' => true,
        'condition'          => [
          'tjn_animation' => 'fade',
        ],
      ]
    );
    $element->add_control(
      'data_duration',
      [
        'label'              => esc_html__('Duration', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 1.5,
        'render_type'        => 'none', // template
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
        'frontend_available' => true,
      ]
    );
    $element->add_control(
      'ease',
      [
        'label'              => esc_html__('Ease', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'power2.out',
        'render_type'        => 'none', // template
        'options'            => [
          'power2.out' => esc_html__('Power2.out', 'cosmia-essential'),
          'bounce'     => esc_html__('Bounce', 'cosmia-essential'),
          'back'       => esc_html__('Back', 'cosmia-essential'),
          'elastic'    => esc_html__('Elastic', 'cosmia-essential'),
          'slowmo'     => esc_html__('Slowmo', 'cosmia-essential'),
          'stepped'    => esc_html__('Stepped', 'cosmia-essential'),
          'sine'       => esc_html__('Sine', 'cosmia-essential'),
          'expo'       => esc_html__('Expo', 'cosmia-essential'),
        ],
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
        'frontend_available' => true,
      ]
    );
    $element->add_control(
      'fade_offset',
      [
        'label'              => esc_html__('Fade offset', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 50,
        'render_type'        => 'none', // template
        'condition'          => [
          'tjn_fade_from!' => ['in', 'scale'],
          'tjn_animation'  => 'fade',
        ],
        'frontend_available' => true,
      ]
    );

    //scale
    $element->add_control(
      'tjn_a_scale',
      [
        'label'              => esc_html__('Start Scale', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 0.7,
        'condition'          => [
          'tjn_fade_from' => 'scale',
          'tjn_animation' => 'fade',
        ],
        'render_type'        => 'none',
        'frontend_available' => true,
      ]
    );

    //move
    $element->add_control(
      'tjn_a_rotation_di',
      [
        'label'              => esc_html__('Rotation Direction', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'x',
        'separator'          => 'before',
        'options'            => [
          'x' => esc_html__('X', 'cosmia-essential'),
          'y' => esc_html__('Y', 'cosmia-essential'),
        ],
        'condition'          => [
          'tjn_animation' => 'move',
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );

    $element->add_control(
      'tjn_a_rotation',
      [
        'label'              => esc_html__('Rotation Value', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => '-80',
        'condition'          => [
          'tjn_animation' => 'move',
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );

    $element->add_control(
      'tjn_a_transform_origin',
      [
        'label'              => esc_html__('Transform Origin', 'cosmia-essential'),
        'type'               => Controls_Manager::TEXT,
        'frontend_available' => true,
        'default'            => esc_html__('top center -50', 'cosmia-essential'),
        'placeholder'        => esc_html__('top center', 'cosmia-essential'),
        'condition'          => [
          'tjn_animation' => 'move',
        ],
        'render_type'        => 'none',
      ]
    );

    $dropdown_options = [
      '' => esc_html__('All', 'cosmia-essential'),
    ];

    foreach (Plugin::$instance->breakpoints->get_active_breakpoints() as $breakpoint_key => $breakpoint_instance) {

      $dropdown_options[$breakpoint_key] = sprintf(
        /* translators: 1: Breakpoint label, 2: `>` character, 3: Breakpoint value. */
        esc_html__('%1$s (%2$dpx)', 'cosmia-essential'),
        $breakpoint_instance->get_label(),
        $breakpoint_instance->get_value()
      );
    }

    $element->add_control(
      'fade_animation_breakpoint',
      [
        'label'              => esc_html__('Breakpoint', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'description'        => esc_html__('Note: Choose at which breakpoint animation will work.', 'cosmia-essential'),
        'options'            => $dropdown_options,
        'frontend_available' => true,
        'render_type'        => 'none', // template
        'default'            => '',
        'condition'          => [
          'tjn_animation!' => 'none',
        ],
      ]
    );

    $element->add_control(
      'fade_breakpoint_min_max',
      [
        'label'              => esc_html__('Breakpoint Min/Max', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'min',
        'render_type'        => 'none', // template
        'options'            => [
          'min' => esc_html__('Min(>)', 'cosmia-essential'),
          'max' => esc_html__('Max(<)', 'cosmia-essential'),
        ],
        'frontend_available' => true,
        'condition'          => [
          'tjn_animation!'             => 'none',
          'fade_animation_breakpoint!' => '',
        ],
      ]
    );
    $element->add_control(
      'tjn_show_markers',
      [
        'label'              => esc_html__('Show Scroll Markers', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'label_on'           => esc_html__('Yes', 'cosmia-essential'),
        'label_off'          => esc_html__('No', 'cosmia-essential'),
        'return_value'       => 'yes',
        'default'            => '',
        'condition'          => [
          'tjn_animation!' => 'none',
          'tjn_on_scroll'  => 1,
        ],
        'frontend_available' => true,
      ]
    );
    $element->end_controls_section();
  }
}
