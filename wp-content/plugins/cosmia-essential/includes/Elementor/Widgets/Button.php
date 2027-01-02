<?php

/**
 * Button Elementor Widget.
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Widget_Base;
use ThemeJunction\Cosmia\Elementor\Traits\Elementor_Styling;
use Elementor\Utils;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}

// Class definition
class Button extends Widget_Base {

  use Elementor_Styling;

  // Widget slug
  public function get_name() {
    return 'tjn-button';
  }

  // Widget title
  public function get_title() {
    return esc_html__('Button', 'cosmia-essential');
  }

  // Widget icon
  public function get_icon() {
    return 'tjn-icon eicon-button';
  }

  // Widget categories
  public function get_categories() {
    return ['cosmia-essential'];
  }

  // Styles dependencies
  public function get_style_depends() {
    return ['tjn-frontend', 'tjn-button'];
  }

  // Scripts dependencies
  public function get_script_depends() {
    return ['tjn-frontend'];
  }

  // Widget keyword
  public function get_keywords() {
    return ['button', 'btn', 'cta', 'tjn-button', 'tjn', 'tjn addons', 'cosmia-essential', 'cosmia-essential'];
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
    $this->tjn_button_style_control('btn', 'Button', '.tjn_el_btn', ["tjn_btn_style" => "1"]);
    $this->tjn_inline_button_style_control('inline_btn', 'Button', '.tjn_el_btn', ["tjn_btn_style" => "2"]);
  }

  // content
  protected function register_content_controls() {
    $this->start_controls_section(
      '_tjn_section_content',
      [
        'label' => esc_html__('Button', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'tjn_btn_style',
      [
        'label'     => esc_html__('Button Style', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          '1' => esc_html__('Default', 'cosmia-essential'),
          '2' => esc_html__('Inline', 'cosmia-essential'),
        ],
        'default'   => '1',
        'separator' => 'after',
      ]
    );
    $this->add_control(
      'btn_text',
      [
        'label'     => esc_html__('Button Text', 'cosmia-essential'),
        'type'      => Controls_Manager::TEXT,
        'default'   => esc_html__('Click here', 'cosmia-essential'),
        'dynamic'   => [
          'active' => true,
        ],
      ]
    );
    $this->add_control(
      'btn_icon',
      [
        'label'       => esc_html__('Button Icon', 'cosmia-essential'),
        'type'        => Controls_Manager::ICONS,
        'default'     => [
          'value'   => 'tjni-arrow-right',
          'library' => 'tjn-icon',
        ],
        'skin'        => 'inline',
        'label_block' => false,
      ]
    );
    $this->add_control(
      'btn_link_type',
      [
        'label'     => esc_html__('Link Type', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'options'   => [
          '1' => esc_html__('Custom Link', 'cosmia-essential'),
          '2' => esc_html__('Internal Page', 'cosmia-essential'),
        ],
        'default'   => '1',
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'btn_link',
      [
        'label'       => esc_html__('link', 'cosmia-essential'),
        'type'        => Controls_Manager::URL,
        'placeholder' => esc_html__('https://your-link.com', 'cosmia-essential'),
        'default'     => [
          'url'               => '#',
          'is_external'       => false,
          'nofollow'          => false,
          'custom_attributes' => '',
        ],
        'condition'   => [
          'btn_link_type' => '1',
        ],
        'dynamic'     => [
          'active' => true,
        ],
        'label_block' => true,
      ]
    );
    $this->add_control(
      'btn_page_link',
      [
        'label'       => esc_html__('Select Page', 'cosmia-essential'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'options'     => tjn_get_all_pages(),
        'condition'   => [
          'btn_link_type' => '2',
        ],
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
          'right'    => [
            'title' => esc_html__('Right', 'cosmia-essential'),
            'icon'  => 'eicon-text-align-right',
          ],
        ],
        'default'      => 'center',
        'prefix_class' => 'tjn_el_button elementor%s-align-',
      ]
    );
    $this->add_control(
      'tjn_btn_class',
      [
        'label'     => esc_html__('Button Class', 'cosmia-essential'),
        'type'      => Controls_Manager::TEXT,
        'dynamic'   => [
          'active' => true,
        ],
        'ai'        => [
          'active' => false,
        ],
        'title'     => esc_html__('Add your custom class. e.g: my-class', 'cosmia-essential'),
        'separator' => 'before',
      ]
    );
    $this->add_control(
      'tjn_btn_id',
      [
        'label'       => esc_html__('Button ID', 'cosmia-essential'),
        'type'        => Controls_Manager::TEXT,
        'dynamic'     => [
          'active' => true,
        ],
        'ai'          => [
          'active' => false,
        ],
        'title'       => esc_html__('Add your custom id WITHOUT the Pound key. e.g: my-id', 'cosmia-essential'),
        'description' => sprintf(
          esc_html__('Please make sure the ID is unique and not used elsewhere on the page this form is displayed. This field allows %1$sA-z 0-9%2$s & underscore chars without spaces.', 'cosmia-essential'),
          '<code>',
          '</code>'
        ),
      ]
    );
    $this->end_controls_section();
  }

  /**
   * Render widget output.
   */
  protected function render() {
    $settings = $this->get_settings_for_display();

    $tjnBtnStyle    = $settings['tjn_btn_style'] ?? "";
    $tjnBtnText     = $settings['btn_text'] ?? "";
    $tjnBtnLinkType = $settings['btn_link_type'] ?? "";
    $tjnBtnLink     = $settings['btn_link'] ?? "";
    $tjnBtnPageLink = $settings['btn_page_link'] ?? "";
    $tjnBtnClass    = $settings['tjn_btn_class'] ?? "";

    if ("3" === $tjnBtnStyle) {
      $buttonClass = "tjn_circle_btn tjn_el_btn " . $tjnBtnClass;
    } elseif ("2" === $tjnBtnStyle) {
      $buttonClass = "tjn-btn-text-inline tjn_el_btn " . $tjnBtnClass;
    } else {
      $buttonClass = "tjn-btn-primary tjn_el_btn " . $tjnBtnClass;
    }

    if ('2' == $tjnBtnLinkType) {
      $this->add_render_attribute('button_arg', 'href', get_permalink($tjnBtnPageLink));
      $this->add_render_attribute('button_arg', 'target', '_self');
    } else {
      if (!empty($tjnBtnLink['url'])) {
        $this->add_link_attributes('button_arg', $tjnBtnLink);
      }
    }
    $this->add_render_attribute('button_arg', 'role', 'button');
    $this->add_render_attribute('button_arg', 'class', $buttonClass);

    if (!empty($settings['tjn_btn_id'])) {
      $this->add_render_attribute('button_arg', 'id', $settings['tjn_btn_id']);
    }

    if ('2' === $tjnBtnStyle):
?>
      <a <?php $this->print_render_attribute_string('button_arg'); ?>>
        <span class="btn_text"><span><?php echo esc_html($tjnBtnText); ?></span></span>

        <?php if (isset($settings['btn_icon']['value']) && !empty($settings['btn_icon']['value'])): ?>
          <span class="btn_icon">
            <?php Icons_Manager::render_icon($settings['btn_icon'], array('aria-hidden' => 'true')); ?>
          </span>
        <?php endif; ?>
      </a>

    <?php else: ?>
      <a <?php $this->print_render_attribute_string('button_arg'); ?>>
        <span class="btn_text"><span><?php echo esc_html($tjnBtnText); ?></span></span>

        <?php if (isset($settings['btn_icon']['value']) && !empty($settings['btn_icon']['value'])): ?>
          <span class="btn_icon">
            <?php Icons_Manager::render_icon($settings['btn_icon'], array('aria-hidden' => 'true')); ?>
          </span>
        <?php endif; ?>
      </a>
<?php endif;
  }
}
