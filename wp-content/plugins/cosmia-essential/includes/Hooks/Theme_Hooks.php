<?php

/**
 * Theme Hooks
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Hooks;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class Theme_Hooks {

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
    $this->init_hooks();
  }

  /**
   * Initialize hooks.
   */
  private function init_hooks() {
    add_action('wp_body_open', [$this, 'render_preloader']);

    add_action('wp_footer', [$this, 'render_back_to_top']);

    add_action('wp_footer', [$this, 'render_custom_cursor']);

    add_action('tjn_cosmia_render_breadcrumbs', [$this, 'render_breadcrumbs']);

    add_action('tjn_cosmia_render_header', [$this, 'render_header']);

    add_action('tjn_cosmia_render_footer', [$this, 'render_footer']);

    add_action('tjn_cosmia_render_archive', [$this, 'render_archive']);

    add_action('tjn_cosmia_render_single', [$this, 'render_single']);

    add_action('tjn_cosmia_render_page', [$this, 'render_page']);

    add_action('tjn_cosmia_render_404', [$this, 'render_404']);

    add_action('tjn_cosmia_render_page_header', [$this, 'render_page_header']);

    add_action('tjn_cosmia_render_content_main', [$this, 'render_content_main']);

    add_action('tjn_cosmia_render_post_content', [$this, 'render_post_content']);

    add_action('tjn_cosmia_render_post_content_none', [$this, 'render_post_content_none']);

    add_action('tjn_cosmia_render_post_content_page', [$this, 'render_post_content_page']);

    add_action('tjn_cosmia_render_search_form', [$this, 'render_search_form']);

    add_action('tjn_cosmia_render_post_meta', [$this, 'render_post_meta']);

    add_action('tjn_cosmia_render_post_button', [$this, 'render_post_button']);

    add_action('tjn_cosmia_render_post_tags_share', [$this, 'render_post_tags_share']);

    add_action('tjn_cosmia_render_post_navigation', [$this, 'render_post_navigation']);

    add_action('tjn_cosmia_render_post_comments', [$this, 'render_post_comments']);

    add_action('tjn_cosmia_render_brand_logo', [$this, 'render_brand_logo']);

    add_action('wp_head', [$this, 'render_favicon_icon']);

    add_action('elementor/page_templates/header-footer/before_content', [$this, 'render_content_open']);

    add_action('elementor/page_templates/header-footer/after_content', [$this, 'render_content_close']);

    add_action('elementor/page_templates/canvas/before_content', [$this, 'render_content_open']);

    add_action('elementor/page_templates/canvas/after_content', [$this, 'render_content_close']);

    add_action('tjn_cosmia_render_before_main_content', [$this, 'render_smooth_wrapper_open']);
    add_action('elementor/page_templates/header-footer/before_content', [$this, 'render_smooth_wrapper_open'], 5);
    add_action('elementor/page_templates/canvas/before_content', [$this, 'render_smooth_wrapper_open'], 5);

    add_action('wp_footer', [$this, 'render_smooth_wrapper_close'], -1);

    add_filter('body_class', [$this, 'render_body_classes']);

    add_action('tjn_cosmia_render_feedback', [$this, 'render_feedback']);

    if (!is_admin()) {
      add_action('wp_head', [$this, 'render_header_scripts']);
      add_action('wp_footer', [$this, 'render_footer_scripts'], 100);
    }
  }

  /**
   * Preloader
   */
  public function render_preloader() {
    $tjnPreloader  = tjn_option('tjn_preloader', 0);
    $tjnLoaderLogo = tjn_option('tjn_preloader_logo', COSMIA_ESSENTIAL_IMAGE_URL . 'logos/loader.svg', 'url');

    if (!empty($tjnPreloader)):
?>
      <!-- Preloader Start -->
      <div class="preloader tjn-preloader ">
        <div class="loader_content">
          <div class="loading"></div>
          <?php if (!empty($tjnLoaderLogo)): ?>
            <div class="loader_image">
              <img src="<?php echo esc_url($tjnLoaderLogo); ?>" alt="<?php echo esc_attr("Loader"); ?>">
            </div>
          <?php endif; ?>
        </div>
      </div>
      <!-- Preloader End -->
    <?php endif;
  }

  /**
   * Back To Top
   */
  public function render_back_to_top() {

    $tjnScrollToTop = tjn_option('tjn_scroll_to_top', 0);
    $tjnCosmiaToTop = !empty($tjnScrollToTop) ? "" : "d-none";
    ?>
    <!-- start: Back To Top -->
    <div class="tjn_back-to-top <?php echo esc_attr($tjnCosmiaToTop); ?>">
      <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
      </svg>
    </div>
    <!-- end: Back To Top -->
    <?php
  }

  /**
   * Custom Cursor
   */
  public function render_custom_cursor() {

    $tjnCustomCursor = tjn_option('tjn_custom_cursor', 0);

    if (!empty($tjnCustomCursor)): ?>
      <!-- Magic Cursor -->
      <div class="mouse-cursor cursor-outer"></div>
      <div class="mouse-cursor cursor-inner"></div>
      <!-- Magic Cursor -->
    <?php endif;
  }

  /**
   * Breadcrumbs
   */
  public function render_breadcrumbs($args = []) {
    $defaults = [
      'tag'       => 'nav',
      'class'     => 'tjn_breadcrumbs tj-page-link',
      'separator' => '<i class="tji-chevron-right"></i>',
    ];

    $tjnCurrentTitleLength = tjn_option("tjn_page_header_navigation_current_title_length", esc_html__("3", 'cosmia-essential'));

    $args = wp_parse_args($args, $defaults);

    $items = tjn_get_breadcrumbs();

    if (empty($items)) {
      return;
    }

    echo '<' . esc_attr($args['tag']) . ' class="' . esc_attr($args['class']) . '">';
    echo '<span><i class="tji-home"></i></span>';

    $total = count($items);

    foreach ($items as $index => $item) {

      $is_last = ($index === $total - 1);

      echo '<span>';

      if (!empty($item['url']) && !$is_last) {
        echo '<a href="' . esc_url($item['url']) . '">' . esc_html($item['label']) . '</a>';
      } else {
        echo '<span class="current">' . esc_html(wp_trim_words($item['label'], $tjnCurrentTitleLength, '...')) . '</span>';
      }

      echo '</span>';

      if (!$is_last) {
        echo '<span class="sep">' . tjn_kses($args['separator']) . '</span>';
      }
    }

    echo '</' . esc_attr($args['tag']) . '>';
  }

  /**
   * Render header
   */
  public static function render_header() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'header.php';
  }

  /**
   * Render footer
   */
  public static function render_footer() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'footer.php';
  }

  /**
   * Render archive
   */
  public static function render_archive() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'archive.php';
  }

  /**
   * Render single
   */
  public static function render_single() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'single.php';
  }

  /**
   * Render page
   */
  public static function render_page() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'page.php';
  }

  /**
   * Render 404
   */
  public static function render_404() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . '404.php';
  }

  /**
   * Render page header
   */
  public static function render_page_header() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'page-header.php';
  }

  /**
   * Render content main
   */
  public static function render_content_main() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'layout/content-main.php';
  }

  /**
   * Render post content
   */
  public static function render_post_content() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'content.php';
  }

  /**
   * Render post content none
   */
  public static function render_post_content_none() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'content-none.php';
  }

  /**
   * Render post content
   */
  public static function render_post_content_page() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'content-page.php';
  }

  /**
   * Render search form
   */
  public static function render_search_form() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'searchform.php';
  }

  /**
   * Render post meta
   */
  public static function render_post_meta() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'post/post-meta.php';
  }

  /**
   * Render post button
   */
  public static function render_post_button() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'post/post-button.php';
  }

  /**
   * Render post tags share
   */
  public static function render_post_tags_share() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'post/post-tags-share.php';
  }

  /**
   * Render post navigation
   */
  public static function render_post_navigation() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'post/post-navigation.php';
  }

  /**
   * Render post comments
   */
  public static function render_post_comments() {
    require COSMIA_ESSENTIAL_TEMPLATES_PATH . 'post/post-comments.php';
  }

  /**
   * Branding Logo
   */
  public function render_brand_logo() {
    // Get the brand logo with a default fallback
    $tjnBrandLogo = tjn_option('tjn_brand_logo', '', 'url');

    if (!empty($tjnBrandLogo)) {
      $img = $tjnBrandLogo;
    } else {
      $img = COSMIA_ESSENTIAL_IMAGE_URL . 'logos/brand-logo.png';
    }

    echo tjn_kses(
      '<img src="' . esc_url($img) . '" alt="' . esc_attr(get_bloginfo('name')) . '">'
    );
  }

  /**
   * Favicon
   */
  public function render_favicon_icon() {
    // Check if WordPress Site Icon (Customizer > Site Identity) is set
    if (has_site_icon()) {
      return; // Exit early if native site icon is already set
    }

    $allowed_html_array = [
      'link' => [
        'rel'   => [],
        'sizes' => [],
        'href'  => [],
      ],
    ];

    $output     = '';
    $tjnFavicon = tjn_option('tjn_favicon', '', 'url');

    // Fallback Favicon
    if (!empty($tjnFavicon)) {
      $output .= '<!-- Favicon -->';
      $output .= '<link rel="shortcut icon" href="' . esc_url($tjnFavicon) . '">';
    }

    echo wp_kses($output, $allowed_html_array);
  }

  /**
   * Header custom JS
   */
  public function render_header_scripts() {

    $custom_js_header = tjn_option('tjn_custom_js_header');

    if ($custom_js_header != '') {
      $allowed_tags           = wp_kses_allowed_html('post');
      $allowed_tags['script'] = [
        'type'  => true,
        'src'   => true,
        'async' => true,
        'defer' => true,
      ];
      echo wp_kses($custom_js_header, $allowed_tags);
    }
  }

  /**
   * Footer custom JS
   */
  public function render_footer_scripts() {
    $custom_js_footer = tjn_option('tjn_custom_js_footer');

    if ($custom_js_footer != '') {
      $allowed_tags           = wp_kses_allowed_html('post');
      $allowed_tags['script'] = [
        'type'  => true,
        'src'   => true,
        'async' => true,
        'defer' => true,
      ];
      echo wp_kses($custom_js_footer, $allowed_tags);
    }
  }

  /**
   * Open content wrapper
   */
  function render_content_open() {
    echo '<div id="content" class="site-main tjn-content">';
  }

  /**
   * Close content wrapper
   */
  function render_content_close() {
    echo '</div>';
  }

  /**
   * Open smooth scroll wrapper
   */
  function render_smooth_wrapper_open() {
    $tjnSmoothScroll = tjn_option('tjn_smooth_scroll', 0);

    if ($tjnSmoothScroll) {
      echo '<div id="smooth-wrapper"><div id="smooth-content">';
    }
  }

  /**
   * close smooth scroll wrapper
   */
  function render_smooth_wrapper_close() {
    $tjnSmoothScroll = tjn_option('tjn_smooth_scroll', 0);

    if ($tjnSmoothScroll) {
      echo '</div></div>';
    }
  }

  /**
   * Body Class
   */
  public function render_body_classes($classes) {
    global $post;

    if (isset($post)) {
      $classes[] = $post->post_type . '-' . $post->post_name;
    }

    $classes[] = 'tjn-theme';

    // Run code only for Single post page
    if (is_single() && 'post' == get_post_type()) {
      $classes[] = 'single-post';
    }

    if ('post' == get_post_type()) {
      $tjnBlogSidebarPosition = tjn_option('tjn_blog_sidebar_position', 'right-sidebar');
      if ('left-sidebar' == $tjnBlogSidebarPosition) {
        $classes[] = 'left-sidebar';
      } else {
        $classes[] = 'right-sidebar';
      }
    }

    $tjnPageSidebarEnable = get_post_meta(get_the_ID(), 'tjn_page_sidebar_enable', 0);
    if ('page' == get_post_type() && !empty($tjnPageSidebarEnable)) {
      $tjnPageSidebarPosition = get_post_meta(get_the_ID(), 'tjn_page_sidebar_position', 'right-sidebar');

      if ('left-sidebar' == $tjnPageSidebarPosition) {
        $classes[] = 'left-sidebar';
      } else {
        $classes[] = 'right-sidebar';
      }
    }

    $tjnHeaderTransparent = tjn_option('tjn_header_transparent', 0);
    $tjnHeaderSticky      = tjn_option("tjn_header_sticky", 0);

    $classes[] = $tjnHeaderTransparent ? 'absolute-header' : '';
    $classes[] = $tjnHeaderSticky ? 'sticky-header' : '';

    return $classes;
  }

  /**
   * Render feedback
   * for admin dashboard
   */
  public static function render_feedback() {
    $current_user = wp_get_current_user(); ?>
    <div class="tjn-admin-wrapper">
      <?php get_template_part('inc/admin/views/header'); ?>

      <div class="tjn-admin-content">
        <div class="tjn-admin-content-inner">
          <!-- title -->
          <h2 class="admin-content-title"><?php esc_html_e('Feedback', 'cosmia-essential'); ?></h2>

          <div class="tjn-feedback-wrap">
            <h2 class="tjn_h2 feedback-title">
              <i class="dashicons-before dashicons-megaphone"></i>
              <?php esc_html_e('Send your feedback', 'cosmia-essential'); ?>
            </h2>

            <p><?php esc_html_e('Your feedback and comments have played a major role in determining the features incorporated into Cosmia. We’d like to hear your thoughts and ideas on what we should be considering for the next or future updates.', 'cosmia-essential'); ?></p>

            <div class="tjn-feedback-form">
              <form id="admin-tjn-form" class="admin-tjn-form">
                <input type="hidden" name="action" value="cosmia_feedback">
                <?php wp_nonce_field('tjn_feedback_security', 'tjn_feedback_nonce'); ?>

                <div class="form-field">
                  <label><?php esc_html_e('Email', 'cosmia-essential'); ?> *</label>
                  <input type="email" id="tjn_feedback_email" value="<?php echo esc_attr($current_user->user_email); ?>" placeholder="<?php esc_attr_e('Enter your email', 'cosmia-essential'); ?>">
                </div>

                <div class="form-field">
                  <label><?php esc_html_e('Subject', 'cosmia-essential'); ?> *</label>
                  <select id="tjn_feedback_subject" class="">
                    <option value=""><?php esc_html_e('Select', 'cosmia-essential'); ?></option>
                    <option value="Feature Request"><?php esc_html_e('Feature Request', 'cosmia-essential'); ?></option>
                    <option value="Demo Request"><?php esc_html_e('Demo Request', 'cosmia-essential'); ?></option>
                    <option value="Business Inquiry"><?php esc_html_e('Business Inquiry', 'cosmia-essential'); ?></option>
                    <option value="Suggestions"><?php esc_html_e('Suggestions', 'cosmia-essential'); ?></option>
                    <option value="Other"><?php esc_html_e('Other', 'cosmia-essential'); ?></option>
                  </select>
                </div>

                <div class="form-field">
                  <label><?php esc_html_e('Message', 'cosmia-essential'); ?> *</label>
                  <textarea rows="6" id="tjn_feedback_message" placeholder="<?php esc_attr_e('Enter your message', 'cosmia-essential'); ?>"></textarea>
                </div>

                <div>
                  <?php esc_html_e('Any data submitted through this form is not stored on our servers but just sent to our support email address, so that we are able to process your request.', 'cosmia-essential'); ?>
                </div>
                <button id="tjn-feedback-submit" type="submit" class="tjn_btn tjn_btn-secondary"><?php esc_html_e('Send Feedback', 'cosmia-essential'); ?></button>
                <div class="form-field" id="form-messages"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php }

  public function tjn_cosmia_feedback() {

    $headers      = [];
    $current_user = wp_get_current_user();

    $target_email   = is_email("support@themejunction.net");
    $website        = get_bloginfo('name');
    $web_url        = get_home_url();
    $sender_name    = $current_user->display_name;
    $sender_email   = sanitize_email($_POST['email']);
    $sender_email   = is_email($sender_email);
    $sender_subject = sanitize_text_field($_POST['subject']);
    $message        = stripslashes($_POST['message']);

    $nonce = $_POST['feedback_nonce'];
    if (!wp_verify_nonce($nonce, 'tjn_feedback_security')) {
      echo json_encode([
        'success' => false,
        'msg'     => esc_html__('Invalid Nonce!', 'cosmia-essential'),
      ]);
      wp_die();
    }

    if (!$sender_email) {
      echo json_encode([
        'success' => false,
        'msg'     => esc_html__('Email address is Invalid!', 'cosmia-essential'),
      ]);
      wp_die();
    }

    if (empty($message)) {
      echo json_encode([
        'success' => false,
        'msg'     => esc_html__('Your message is empty!', 'cosmia-essential'),
      ]);
      wp_die();
    }

    $subject = sprintf(esc_html__('New Feedback by %s from %s for (Cosmia Theme)', 'cosmia-essential'), $sender_name, $website);

    $body = esc_html__("You have received new message from: ", 'cosmia-essential') . $sender_name . " <br/>";

    if (!empty($website)) {
      $body .= esc_html__("Website : ", 'cosmia-essential') . '<a href="' . esc_url($web_url) . '" target="_blank">' . $website . "</a><br/><br/>";
    }

    if (!empty($sender_subject)) {
      $body .= esc_html__("Subject : ", 'cosmia-essential') . $sender_subject . "<br/>";
    }

    $body .= "<br/>" . esc_html__("Message:", 'cosmia-essential') . " <br/>";
    $body .= wpautop($message) . " <br/>";
    $body .= sprintf(esc_html__('You can contact %s via email %s', 'cosmia-essential'), $sender_name, $sender_email);

    $headers[] = "Reply-To: $sender_name <$sender_email>";
    $headers[] = "Content-Type: text/html; charset=UTF-8";
    $headers   = apply_filters("cosmia_feedback_mail_header", $headers);

    if (wp_mail($target_email, $subject, $body, $headers)) {
      echo json_encode([
        'success' => true,
        'msg'     => esc_html__("Thank you for your feedback!", 'cosmia-essential'),
      ]);
    } else {
      echo json_encode(
        [
          'success' => false,
          'msg'     => esc_html__("Server Error: Make sure Email function working on your server!", 'cosmia-essential'),
        ]
      );
    }
    wp_die();
  }
}
