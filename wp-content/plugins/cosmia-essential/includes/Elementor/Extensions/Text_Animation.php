<?php

/**
 * Text Animation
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
 * Text_Animation class.
 */
class Text_Animation {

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
   * get animation elements
   */
  private static function get_text_elements() {
    return [
      ['name' => 'heading', 'section' => 'section_title'],
      ['name' => 'text-editor', 'section' => 'section_editor'],
      ['name' => 'tjn-heading', 'section' => '_tjn_section_content'],
    ];
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    foreach (self::get_text_elements() as $element) {
      add_action('elementor/element/' . $element['name'] . '/' . $element['section'] . '/after_section_end', [
        $this,
        'register_text_animation_controls',
      ], 10, 2);
    }

    add_filter('elementor/widget/render_content', [
      $this,
      'render_content',
    ], 10, 2);
  }

  /**
   * Render Content
   */
  public static function render_content($content, $element) {

    if ($element->get_type() === 'widget' && in_array($element->get_name(), array_column(self::get_text_elements(), 'name'))) {
      if (Plugin::$instance->experiments->is_feature_active('e_optimized_markup')) {
        $content = '<div class="elementor-widget-container">' . $content . '</div>';
      }
    }
    return $content;
  }

  /**
   * Animation controls
   */
  public static function register_text_animation_controls($element) {
    $element->start_controls_section(
      '_ts_text_animation',
      [
        'label' => sprintf('<span class="tjni-logo"></span> %s', esc_html__('Text Animation', 'cosmia-essential')),
      ]
    );

    $animation = [
      'none'        => esc_html__('None', 'cosmia-essential'),
      'char'        => esc_html__('Character', 'cosmia-essential'),
      'word'        => esc_html__('Word', 'cosmia-essential'),
      'text_move'   => esc_html__('Text Move', 'cosmia-essential'),
      'text_reveal' => esc_html__('Text Reveal', 'cosmia-essential'),
    ];

    if (in_array($element->get_name(), ['heading', 'tjn-heading'])) {
      $animation['text_invert'] = esc_html__('Text Invert', 'cosmia-essential');
      $animation['text_spin']   = esc_html__('3D Spin', 'cosmia-essential');
    }

    $element->add_control(
      'tjn_text_animation',
      [
        'label'              => esc_html__('Animation', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'none',
        'separator'          => 'before',
        'options'            => $animation,
        'render_type'        => 'none',
        'prefix_class'       => 'tjn-animation-',
        'frontend_available' => true,
      ]
    );
    $element->add_control(
      'tjn_text_animation_editor',
      [
        'label'              => esc_html__('Enable On Editor', 'cosmia-essential'),
        'description'        => esc_html__('For better performance in editor mode, keep the setting turned off.', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'frontend_available' => true,
        'return_value'       => 'yes',
        'condition'          => [
          'tjn_text_animation!' => 'none',
        ],
      ]
    );
    $element->add_control(
      'play_image_animation',
      [
        'label'       => esc_html__('Play Animation', 'cosmia-essential'),
        'type'        => Controls_Manager::BUTTON,
        'separator'   => 'after',
        'button_type' => 'success',
        'text'        => esc_html__('Play', 'cosmia-essential'),
        'event'       => 'tjn:editor:play_animation',
        'condition'   => [
          'tjn_text_animation!'       => 'none',
          'tjn_text_animation_editor' => 'yes',
        ],
      ]
    );
    $element->add_control(
      'text_delay',
      [
        'label'              => esc_html__('Delay', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'min'                => 0,
        'max'                => 10,
        'step'               => 0.1,
        'default'            => 0.15,
        'condition'          => [
          'tjn_text_animation' => ['char', 'word', 'text_reveal', 'text_move', 'text_spin'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_duration',
      [
        'label'              => esc_html__('Duration', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'min'                => 0,
        'max'                => 10,
        'step'               => 0.1,
        'default'            => 1,
        'condition'          => [
          'tjn_text_animation' => ['char', 'word', 'text_reveal', 'text_invert', 'text_move'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_stagger',
      [
        'label'              => esc_html__('Stagger', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'min'                => 0,
        'max'                => 10,
        'step'               => 0.01,
        'default'            => 0.02,
        'condition'          => [
          'tjn_text_animation' => ['char', 'word', 'text_reveal', 'text_invert', 'text_move'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_on_scroll',
      [
        'label'              => esc_html__('Animation on scroll', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'label_on'           => esc_html__('Yes', 'cosmia-essential'),
        'label_off'          => esc_html__('No', 'cosmia-essential'),
        'return_value'       => 'yes',
        'default'            => 'yes',
        'condition'          => [
          'tjn_text_animation!' => 'none',
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_translate_x',
      [
        'label'              => esc_html__('Transform-X', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 20,
        'condition'          => [
          'tjn_text_animation' => ['char', 'word', 'text_invert'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_translate_y',
      [
        'label'              => esc_html__('Transform-Y', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => 0,
        'condition'          => [
          'tjn_text_animation' => ['char', 'word', 'text_reveal'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_rotation_di',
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
          'tjn_text_animation' => ['text_move'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_rotation',
      [
        'label'              => esc_html__('Rotation Value', 'cosmia-essential'),
        'type'               => Controls_Manager::NUMBER,
        'default'            => '-80',
        'condition'          => [
          'tjn_text_animation' => ['text_move'],
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'text_transform_origin',
      [
        'label'              => esc_html__('Transform Origin', 'cosmia-essential'),
        'type'               => Controls_Manager::TEXT,
        'frontend_available' => true,
        'default'            => esc_html__('top center -50', 'cosmia-essential'),
        'placeholder'        => esc_html__('top center', 'cosmia-essential'),
        'condition'          => [
          'tjn_text_animation' => ['text_move', 'text_spin'],
        ],
        'render_type'        => 'none',
      ]
    );
    //3d spin
    $element->add_control(
      'spin_text_color',
      [
        'label'     => esc_html__('Spin Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .duplicate-text' => 'color: {{VALUE}} !important',
        ],
        'condition' => [
          'tjn_text_animation' => ['text_spin'],
        ],
      ]
    );
    $element->add_control(
      'spin_text_start',
      [
        'label'              => esc_html__('Start', 'cosmia-essential'),
        'type'               => Controls_Manager::TEXT,
        'frontend_available' => true,
        'default'            => esc_html__('top 85%', 'cosmia-essential'),
        'placeholder'        => esc_html__('top center', 'cosmia-essential'),
        'condition'          => [
          'tjn_text_animation!' => 'none',
          'text_on_scroll'      => 'yes',
        ],
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'spin_text_end',
      [
        'label'              => esc_html__('End', 'cosmia-essential'),
        'type'               => Controls_Manager::TEXT,
        'frontend_available' => true,
        'default'            => esc_html__('bottom 20%', 'cosmia-essential'),
        'placeholder'        => esc_html__('bottom 20%', 'cosmia-essential'),
        'condition'          => [
          'tjn_text_animation!' => 'none',
          'text_on_scroll'      => 'yes',
        ],
        'render_type'        => 'none',
      ]
    );
    $element->add_control(
      'spin_text_scrub',
      [
        'label'              => esc_html__('Scrub', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'frontend_available' => true,
        'return_value'       => 'yes',
        'condition'          => [
          'tjn_text_animation' => ['text_spin', 'text_invert'],
          'text_on_scroll'     => 'yes',
        ],
      ]
    );
    $element->add_control(
      'spin_text_toggle_action',
      [
        'label'              => esc_html__('Toggle Actions', 'cosmia-essential'),
        'type'               => Controls_Manager::TEXT,
        'frontend_available' => true,
        'default'            => esc_html__('play none none reverse', 'cosmia-essential'),
        'placeholder'        => esc_html__('play none none reverse', 'cosmia-essential'),
        'condition'          => [
          'tjn_text_animation' => ['text_spin', 'text_invert'],
          'text_on_scroll'     => 'yes',
        ],
        'render_type'        => 'none',
      ]
    );

    //breakpoint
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
      'text_animation_breakpoint',
      [
        'label'              => esc_html__('Breakpoint', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'description'        => esc_html__('Note: Choose at which breakpoint animation will work.', 'cosmia-essential'),
        'options'            => $dropdown_options,
        'frontend_available' => true,
        'render_type'        => 'none',
        'default'            => '',
        'condition'          => [
          'tjn_text_animation!' => 'none',
        ],
      ]
    );
    $element->add_control(
      'text_breakpoint_min_max',
      [
        'label'              => esc_html__('Breakpoint Min/Max', 'cosmia-essential'),
        'type'               => Controls_Manager::SELECT,
        'default'            => 'min',
        'options'            => [
          'min' => esc_html__('Min(>)', 'cosmia-essential'),
          'max' => esc_html__('Max(<)', 'cosmia-essential'),
        ],
        'frontend_available' => true,
        'render_type'        => 'none',
        'condition'          => [
          'tjn_text_animation!'        => 'none',
          'text_animation_breakpoint!' => '',
        ],
      ]
    );
    $element->add_control(
      'tjn_text_show_markers',
      [
        'label'              => esc_html__('Show Scroll Markers', 'cosmia-essential'),
        'type'               => Controls_Manager::SWITCHER,
        'label_on'           => esc_html__('Yes', 'cosmia-essential'),
        'label_off'          => esc_html__('No', 'cosmia-essential'),
        'return_value'       => 'yes',
        'default'            => '',
        'separator'          => 'before',
        'condition'          => [
          'tjn_text_animation!' => 'none',
          'text_on_scroll'      => 'yes',
        ],
        'frontend_available' => true,
      ]
    );
    $element->end_controls_section();
  }
}
