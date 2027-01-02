<?php

/**
 * Subtitle Elementor Widget.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Typography;
use Elementor\Utils;
use Elementor\Widget_Base;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Subtitle extends Widget_Base {

  // Widget slug
  public function get_name() {
    return 'tjn-subtitle';
  }

  // Widget title
  public function get_title() {
    return esc_html__('Subtitle', 'cosmia-essential');
  }

  // Widget icon
  public function get_icon() {
    return 'tjn-icon eicon-site-title';
  }

  // Widget categories
  public function get_categories() {
    return ['cosmia-essential'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['tjn-frontend', 'tjn-section-title'];
  }

  // Scripts dependencies
  public function get_script_depends() {
    return ['tjn-frontend'];
  }

  // Widget keyword
  public function get_keywords() {
    return ['subtitle', 'subheading', 'heading', 'title', 'tjn', 'tjn addons', 'cosmia-essential', 'cosmia-essential'];
  }

  // Widget help url
  public function get_custom_help_url() {
    return 'https://go.elementor.com/';
  }

  protected function is_dynamic_content(): bool {
    return false;
  }

  public function has_widget_inner_wrapper(): bool {
    return false;
  }

  /**
   * Register widget controls.
   */
  protected function register_controls() {
    $this->register_content_controls();

    /** ---------------------------------------------------------------
     * TAB_STYLE
     * -------------------------------------------------------------* */

    $this->register_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_tjn_section_content',
      [
        'label' => esc_html__('Content', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_subtitle',
      [
        'label'       => esc_html__('Subtitle', 'cosmia-essential'),
        'type'        => Controls_Manager::TEXTAREA,
        'rows'        => '3',
        'default'     => esc_html__('Section Subtitle', 'cosmia-essential'),
        'label_block' => true,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'html_tag',
      [
        'label'   => __('HTML Tag', 'cosmia-essential'),
        'type'    => Controls_Manager::SELECT,
        'options' => [
          'h1'   => 'H1',
          'h2'   => 'H2',
          'h3'   => 'H3',
          'h4'   => 'H4',
          'h5'   => 'H5',
          'h6'   => 'H6',
          'div'  => 'div',
          'span' => 'span',
          'p'    => 'p',
        ],
        'default' => 'span',
      ]
    );
    $this->add_responsive_control(
      'tjn_alignment',
      [
        'label'        => esc_html__('Alignment', 'cosmia-essential'),
        'type'         => Controls_Manager::CHOOSE,
        'options'      => [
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
        'default'      => 'start',
        'prefix_class' => 'tjn_subtitle_align elementor%s-align-',
        'separator'    => 'before',
      ]
    );
    $this->end_controls_section();
  }

  protected function register_style_controls() {
    $this->start_controls_section(
      '_tjn_content_styling',
      [
        'label' => esc_html__("Style", 'cosmia-essential'),
        'tab'   => Controls_Manager::TAB_STYLE,
      ]
    );
    $this->add_group_control(
      Group_Control_Typography::get_type(),
      [
        'name'     => 'tjn_typography',
        'label'    => esc_html__('Typography', 'cosmia-essential'),
        'selector' => '{{WRAPPER}} .sec_sub',
      ]
    );
    $this->add_responsive_control(
      'tjn_color',
      [
        'label'     => esc_html__('Color', 'cosmia-essential'),
        'type'      => Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sec_sub' => 'color: {{VALUE}}',
        ],
      ]
    );
    $this->add_group_control(
      Group_Control_Background::get_type(),
      [
        'name'     => 'tjn_background',
        'types'    => ['classic', 'gradient', 'video'],
        'selector' => '{{WRAPPER}} .sec_sub',
      ]
    );
    $this->add_responsive_control(
      'tjn_border_radius',
      [
        'label'      => esc_html__('Border Radius', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sec_sub' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->add_responsive_control(
      'tjn_padding',
      [
        'label'      => esc_html__('Padding', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sec_sub' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
        'separator'  => 'before',
      ]
    );
    $this->add_responsive_control(
      'tjn_margin',
      [
        'label'      => esc_html__('Margin', 'cosmia-essential'),
        'type'       => Controls_Manager::DIMENSIONS,
        'size_units' => ['px', '%', 'em'],
        'selectors'  => [
          '{{WRAPPER}} .sec_sub' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
      ]
    );
    $this->end_controls_section();
  }

  private function get_html_tag() {
    $html_tag = $this->get_settings('html_tag');

    if (empty($html_tag)) {
      $html_tag = 'span';
    }

    return Utils::validate_html_tag($html_tag);
  }

  /**
   * Render widget output.
   */
  protected function render() {
    $settings = $this->get_settings_for_display();

    if ('' === $settings['tjn_subtitle']) {
      return;
    }

    $tjnSubtitle = $settings['tjn_subtitle'];

    $this->add_render_attribute('subtitle_args', 'class', 'sec_sub');

    printf(
      '<%1$s %2$s>%3$s</%1$s>',
      $this->get_html_tag(),
      $this->get_render_attribute_string('subtitle_args'),
      wp_kses_post($tjnSubtitle)
    );
  }
}
