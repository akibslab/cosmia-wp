<?php

/**
 * Elementor Styling Trait
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Traits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Elementor Styling
trait Elementor_Styling {

  /**
   * Add section styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_section_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_section_styling',
      $tab_args
    );

    $this->start_controls_tabs('_tjn_' . $control_id . '_section_tabs');
    $this->start_controls_tab(
      '_tjn_' . $control_id . '_section_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_section_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->end_controls_tab();
    $this->start_controls_tab(
      '_tjn_' . $control_id . '_section_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_section_hover_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} ' . $control_selector . ':hover',
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_section_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_section_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_section_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_section_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add basic typography styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_basic_typo_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_styling',
      $tab_args
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_typography',
        'label'    => esc_html__('Typography', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->start_controls_tabs('tjn_' . $control_id . '_style_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_style_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_color',
      [
        'label'     => esc_html__('Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->start_controls_tab(
      'tjn_' . $control_id . '_style_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_hover_color',
      [
        'label'     => esc_html__('Link Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' a:hover' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();
    $this->add_responsive_control(
      'tjn_' . $control_id . '_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add subtitle typography styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_subtitle_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_sub_styling',
      $tab_args
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_sub_typography',
        'label'    => esc_html__('Typography', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_sub_color',
      [
        'label'     => esc_html__('Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_sub_background',
        'types'    => ['classic', 'gradient'],
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_sub_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_sub_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_sub_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_sub_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add icon styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_icon_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_styling',
      $tab_args
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'font-size: {{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_icon_border',
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_icon_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add button styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_button_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_styling',
      $tab_args
    );

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_btn_typography',
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_options',
      [
        'label'     => esc_html__('Icon', 'textdomain'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_btn_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .btn_icon' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_btn_gap',
      [
        'label'      => esc_html__('Gap', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('tjn_' . $control_id . '_btn_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_btn_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .btn_icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_btn_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_hover_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_hover_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_hover_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover .btn_icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_btn_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_btn_border_border!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_btn_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_btn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_btn_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_btn_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add inline button styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_inline_button_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_btn_inline_styling',
      $tab_args
    );

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_btn_inline_typography',
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_inline_btn_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .btn_icon' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_inline_btn_gap',
      [
        'label'      => esc_html__('Gap', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('tjn_' . $control_id . '_inline_btn_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_btn_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .btn_icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_inline_btn_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_hover_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_hover_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_hover_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover .btn_icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_inline_btn_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_inline_btn_border_border!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_inline_btn_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_inline_btn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_inline_btn_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_inline_btn_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add circle button styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_circle_button_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_circle_styling',
      $tab_args
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_options',
      [
        'label'     => esc_html__('Icon', 'textdomain'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_icon_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_icon_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('tjn_' . $control_id . '_circle_btn_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_circle_btn_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_icon_bg_color',
      [
        'label'     => esc_html__('Icon Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_circle_btn_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_hover_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_hover_icon_bg_color',
      [
        'label'     => esc_html__('Icon Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover .icon' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_hover_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover .icon' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_circle_btn_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover, {{WRAPPER}} ' . $control_selector . ':focus' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_circle_btn_border_border!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_circle_btn_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ',{{WRAPPER}} ' . $control_selector . ':before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_circle_btn_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add form label styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_form_label_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_label_styling',
      $tab_args
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_label_typography',
        'label'    => esc_html__('Typography', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_label_color',
      [
        'label'     => esc_html__('Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_label_background',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}};',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_label_border',
        'label'    => esc_html__('Border', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} ' . $control_selector,
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_label_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
        'size_units' => ['px', '%', 'em'],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_label_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_label_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add form field styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_form_field_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_form_field_styling',
      $tab_args
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          '%'  => [
            'min' => 1,
            'max' => 100,
          ],
          'px' => [
            'min' => 1,
            'max' => 500,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} select'                                                                => 'width: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .nice-select'                                                          => 'width: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'width: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} textarea'                                                              => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_height',
      [
        'label'      => esc_html__('Input/Select Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 8,
            'max'  => 100,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => '',
        ],
        'selectors'  => [
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'height: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} select'                                                                => 'height: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} .nice-select'                                                          => 'height: {{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_message_height',
      [
        'label'      => esc_html__('Textarea Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range'      => [
          'px' => [
            'min'  => 8,
            'max'  => 500,
            'step' => 1,
          ],
        ],
        'default'    => [
          'unit' => 'px',
          'size' => '',
        ],
        'selectors'  => [
          '{{WRAPPER}} textarea' => 'height: {{SIZE}}{{UNIT}};',
        ],
        'separator'  => 'after',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_form_field_typography',
        'selector' => '{{WRAPPER}} select, {{WRAPPER}} .nice-select, {{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"]), {{WRAPPER}} textarea',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_field_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'color: {{VALUE}}',
          '{{WRAPPER}} select'                                                                => 'color: {{VALUE}}',
          '{{WRAPPER}} .nice-select'                                                          => 'color: {{VALUE}}',
          '{{WRAPPER}} textarea'                                                              => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_field_placeholder_color',
      [
        'label'     => esc_html__('Placeholder Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])::placeholder' => 'color: {{VALUE}}',
          '{{WRAPPER}} select::placeholder'                                                                => 'color: {{VALUE}}',
          '{{WRAPPER}} .nice-select::placeholder'                                                          => 'color: {{VALUE}}',

          '{{WRAPPER}} textarea::placeholder'                                                              => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->start_controls_tabs('tjn_' . $control_id . '_form_field_style_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_form_field_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_bg_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} select'                                                                => 'background-color: {{VALUE}}',
          '{{WRAPPER}} .nice-select'                                                          => 'background-color: {{VALUE}}',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'background-color: {{VALUE}}',
          '{{WRAPPER}} textarea'                                                              => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_form_field_shadow',
        'label'    => esc_html__('Field Shadow', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} select, {{WRAPPER}} .nice-select, {{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"]), {{WRAPPER}} textarea',
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_form_field_Focus_tab',
      [
        'label' => esc_html__('Focus', 'cosmia-essential'),
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_focused_bg_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} select:focus'                                                                => 'background-color: {{VALUE}}',
          '{{WRAPPER}} .nice-select:focus'                                                          => 'background-color: {{VALUE}}',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"]):focus' => 'background-color: {{VALUE}}',
          '{{WRAPPER}} textarea:focus'                                                              => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Box_Shadow::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_form_field_focused_shadow',
        'label'    => esc_html__('Field Shadow', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} select:focus, {{WRAPPER}} .nice-select:focus, {{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"]):focus, {{WRAPPER}} textarea:focus',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_field_focused_border',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"]):focus' => 'border-color: {{VALUE}}',
          '{{WRAPPER}} select:focus'                                                                => 'border-color: {{VALUE}}',
          '{{WRAPPER}} .nice-select:focus'                                                          => 'border-color: {{VALUE}}',
          '{{WRAPPER}} textarea:focus'                                                              => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_form_field_border_border!' => ['none', ''],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_form_field_border',
        'label'     => esc_html__('Border', 'cosmia-essential'),
        'selector'  => '{{WRAPPER}} select, {{WRAPPER}} .nice-select, {{WRAPPER}} input:not([type="submit"]):not([type="range"]):not([type="radio"]):not([type="checkbox"]), {{WRAPPER}} textarea',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} select'                                                                => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .nice-select'                                                          => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} textarea'                                                              => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} select'                                                                => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .nice-select'                                                          => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} textarea'                                                              => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_field_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} select'                                                                => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} .nice-select'                                                          => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} input:not([type="submit"]):not([type="radio"]):not([type="checkbox"])' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} textarea'                                                              => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add form button styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_form_button_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_form_btn_styling',
      $tab_args
    );

    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_form_btn_typography',
        'selector' => '{{WRAPPER}} input[type=submit], {{WRAPPER}} button[type=submit]',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_options',
      [
        'label'     => esc_html__('Icon', 'textdomain'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_icon_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit] .btn_icon'  => 'width: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit] .btn_icon' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_icon_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit] .btn_icon'  => 'height: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit] .btn_icon' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit] .btn_icon, {{WRAPPER}} input[type=submit] i'   => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit] .btn_icon, {{WRAPPER}} button[type=submit] i' => 'font-size: {{SIZE}}{{UNIT}};',
          '{{WRAPPER}} input[type=submit] svg, {{WRAPPER}} button[type=submit] svg'      => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_icon_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit] .btn_icon'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit] .btn_icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    $this->start_controls_tabs('tjn_' . $control_id . '_form_btn_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_form_btn_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]'  => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]'  => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit] .btn_icon, {{WRAPPER}} input[type=submit] i'   => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit] .btn_icon, {{WRAPPER}} button[type=submit] i' => 'color: {{VALUE}}',
          '{{WRAPPER}} input[type=submit] svg, {{WRAPPER}} button[type=submit] svg'      => 'fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_icon_bg_color',
      [
        'label'     => esc_html__('Icon Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit] .btn_icon'  => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit] .btn_icon' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_form_btn_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_hover_text_color',
      [
        'label'     => esc_html__('Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]:hover, {{WRAPPER}} input[type=submit]:focus'   => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]:hover, {{WRAPPER}} button[type=submit]:focus' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_hover_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]:hover, {{WRAPPER}} input[type=submit]:focus'   => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]:hover, {{WRAPPER}} button[type=submit]:focus' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_hover_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]:hover .btn_icon, {{WRAPPER}} input[type=submit]:hover i'   => 'color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]:hover .btn_icon, {{WRAPPER}} button[type=submit]:hover i' => 'color: {{VALUE}}',
          '{{WRAPPER}} input[type=submit]:hover svg, {{WRAPPER}} button[type=submit]:hover svg'      => 'fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_hover_icon_bg_color',
      [
        'label'     => esc_html__('Icon Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]:hover .btn_icon'  => 'background-color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]:hover .btn_icon' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_form_btn_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} input[type=submit]:hover, {{WRAPPER}} input[type=submit]:focus'   => 'border-color: {{VALUE}}',
          '{{WRAPPER}} button[type=submit]:hover, {{WRAPPER}} button[type=submit]:focus' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_form_btn_border_border!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_form_btn_border',
        'selector'  => '{{WRAPPER}} input[type=submit], {{WRAPPER}} button[type=submit]',
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit]'  => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit]' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit]'  => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit]' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_form_btn_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'selectors'  => [
          '{{WRAPPER}} input[type=submit]'  => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} button[type=submit]' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add form message styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_form_message_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_message_styling',
      $tab_args
    );

    $this->add_control(
      'tjn_' . $control_id . '_empty_options',
      [
        'label' => esc_html__('Error Field', 'cosmia-essential'),
        'type'  => Controls_Manager::HEADING,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_empty_typo',
        'selector' => '{{WRAPPER}} .wpcf7-not-valid-tip',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_empty_color',
      [
        'label'     => esc_html__('Error Field Text Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .wpcf7-not-valid-tip' => 'color: {{VALUE}}',
        ],
      ]
    );

    $this->add_control(
      'tjn_' . $control_id . '_form_options',
      [
        'label'     => esc_html__('From Message', 'cosmia-essential'),
        'type'      => Controls_Manager::HEADING,
        'separator' => 'before',
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_' . $control_id . '_message_typo',
        'selector' => '{{WRAPPER}} .wpcf7-response-output',
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_error_msg_color',
      [
        'label'     => esc_html__('Error Message Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .invalid .wpcf7-response-output' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_success_msg_color',
      [
        'label'     => esc_html__('Success Message Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sent .wpcf7-response-output' => 'color: {{VALUE}}',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add nav arrows styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_arrows_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_styling',
      $tab_args
    );

    $this->add_responsive_control(
      'tjn_' . $control_id . '_arrow_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_arrow_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_arrow_icon_size',
      [
        'label'      => esc_html__('Icon Size', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'font-size: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->start_controls_tabs('tjn_' . $control_id . '_arrow_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_arrow_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_arrow_icon_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' i:first-child'   => 'color: {{VALUE}}',
          '{{WRAPPER}} ' . $control_selector . ' svg:first-child' => 'fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_arrow_icon_bg_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_arrow_hover_tab',
      [
        'label' => esc_html__('Hover', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_arrow_icon_hover_color',
      [
        'label'     => esc_html__('Icon Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover i:last-child'   => 'color: {{VALUE}}',
          '{{WRAPPER}} ' . $control_selector . ':hover svg:last-child' => 'fill: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_arrow_icon_hover_bg_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_arrow_icon_hover_border_color',
      [
        'label'     => esc_html__('Border Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ':hover' => 'border-color: {{VALUE}}',
        ],
        'condition' => [
          'tjn_' . $control_id . '_arrow_border_border!' => ['', 'none'],
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_group_control(
      Group_Control_Border::get_type(),
      [
        'name'      => 'tjn_' . $control_id . '_arrow_border',
        'selector'  => '{{WRAPPER}} ' . $control_selector,
        'separator' => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_arrow_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_arrow_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }

  /**
   * Add dots styling controls.
   *
   * @param string $control_id Unique control ID.
   * @param string $control_name Label for the control section.
   * @param string $control_selector CSS selector for the element.
   * @param array  $condition (Optional) Conditional logic for displaying the controls.
   */
  protected function tjn_dots_style_control($control_id = null, $control_name = null, $control_selector = null, $condition = [], $callback = null) {

    $tab_args = [
      'label' => esc_html__($control_name, 'cosmia-essential'),
      'tab'   => Controls_Manager::TAB_STYLE,
    ];

    if ($condition) {
      $tab_args['condition'] = $condition;
    }

    $this->start_controls_section(
      '_tjn_' . $control_id . '_styling',
      $tab_args
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_dot_alignment',
      [
        'label'     => esc_html__('Alignment', 'cosmia-essential'),
        'type'      => Controls_Manager::CHOOSE,
        'options'   => [
          'start'  => [
            'title' => esc_html__('Left', 'cosmia-essential'),
            'icon'  => 'eicon-text-align-left',
          ],
          'center' => [
            'title' => esc_html__('Center', 'cosmia-essential'),
            'icon'  => 'eicon-text-align-center',
          ],
          'end'    => [
            'title' => esc_html__('Right', 'cosmia-essential'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector => 'justify-content: {{VALUE}}; text-align: {{VALUE}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_dot_width',
      [
        'label'      => esc_html__('Width', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_dot_height',
      [
        'label'      => esc_html__('Height', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 1000,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet' => 'height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_dots_gap',
      [
        'label'      => esc_html__('Gap', 'cosmia-essential'),
        'type'       => Controls_Manager::SLIDER,
        'size_units' => ['px', '%', 'em', 'rem', 'custom'],
        'range'      => [
          'px' => [
            'min'  => 0,
            'max'  => 100,
            'step' => 1,
          ],
          '%'  => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'gap: {{SIZE}}{{UNIT}};',
        ],
      ]
    );
    $this->start_controls_tabs('tjn_' . $control_id . '_dot_tabs');
    $this->start_controls_tab(
      'tjn_' . $control_id . '_dot_normal_tab',
      [
        'label' => esc_html__('Normal', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_dot_color',
      [
        'label'     => esc_html__('Dot Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet::after' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_dot_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'tjn_' . $control_id . '_dot_hover_tab',
      [
        'label' => esc_html__('Active', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_dot_active_color',
      [
        'label'     => esc_html__('Dot Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet.swiper-pagination-bullet-active::after' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->add_control(
      'tjn_' . $control_id . '_dot_active_background_color',
      [
        'label'     => esc_html__('Background Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet.swiper-pagination-bullet-active' => 'background-color: {{VALUE}}',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    $this->add_control(
      'pnx_' . $control_id . '_dot_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet'        => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
          '{{WRAPPER}} ' . $control_selector . ' .swiper-pagination-bullet::after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_' . $control_id . '_dot_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} ' . $control_selector => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );

    // callback controls
    if (is_callable($callback)) {
      call_user_func($callback, $this);
    }
    $this->end_controls_section();
  }
}
