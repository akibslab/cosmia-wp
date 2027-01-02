<?php

/**
 * Heading Elementor Widget.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Widget_Base;
use ThemeJunction\Cosmia\Elementor\Traits\Elementor_Styling;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Heading extends Widget_Base {

  use Elementor_Styling;

  // Widget slug
  public function get_name() {
    return 'tjn-heading';
  }

  // Widget title
  public function get_title() {
    return esc_html__('Heading', 'cosmia-essential');
  }

  // Widget icon
  public function get_icon() {
    return 'tjn-icon eicon-heading';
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
    return ['heading', 'Title', 'tjn', 'tjn addons', 'cosmia-essential', 'cosmia-essential'];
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

    $this->tjn_basic_typo_style_control('heading', 'Heading', '.sec_title');
    $this->tjn_basic_typo_style_control('highlight', 'Highlight', '.sec-title .highlight');

    $this->register_heading_style_controls();
    $this->register_highlight_style_controls();
  }

  protected function register_content_controls() {
    $this->start_controls_section(
      '_tjn_section_content',
      [
        'label' => esc_html__('Content', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_title',
      [
        'label'       => esc_html__('Title', 'cosmia-essential'),
        'type'        => Controls_Manager::TEXTAREA,
        'ai'          => [
          'type' => 'text',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'placeholder' => esc_html__('Enter your title', 'cosmia-essential'),
        'default'     => esc_html__('Add Your Heading [Text] Here', 'cosmia-essential'),
        'description' => esc_html__('For Highlight, keep text in [ ]. Ex. [ Text ]', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_link',
      [
        'label'   => esc_html__('Link', 'cosmia-essential'),
        'type'    => Controls_Manager::URL,
        'dynamic' => [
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
        'default' => 'h2',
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

  private function get_html_tag() {
    $html_tag = $this->get_settings('html_tag');

    if (empty($html_tag)) {
      $html_tag = 'h2';
    }

    return Utils::validate_html_tag($html_tag);
  }

  /**
   * Render widget output.
   */
  protected function render() {
    $settings = $this->get_settings_for_display();

    if ('' === $settings['tjn_title']) {
      return;
    }

    $tjnTitle = $settings['tjn_title'];
    preg_match_all('/\[([^\]]*)\]/', $tjnTitle, $matches);

    foreach ($matches[0] as $key => $value) {
      $tjnTitle = str_replace($value, "<span class='highlight'>{$matches[1][$key]}</span>", $tjnTitle,);
    }

    if (!empty($settings['tjn_link']['url'])) {
      $this->add_link_attributes('tjn_heading_link', $settings['tjn_link']);
      $tjnTitle = sprintf(
        '<a %s>%s</a>',
        $this->get_render_attribute_string('tjn_heading_link'),
        $tjnTitle
      );
    }

    $this->add_render_attribute('title_args', 'class', 'sec_title');

    printf(
      '<%1$s %2$s>%3$s</%1$s>',
      $this->get_html_tag(),
      $this->get_render_attribute_string('title_args'),
      wp_kses_post($tjnTitle)
    );
  }
}
