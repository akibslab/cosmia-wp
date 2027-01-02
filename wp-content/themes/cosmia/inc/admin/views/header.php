<?php

/**
 * Admin Header
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}


$current_theme = wp_get_theme();
if ($current_theme->parent()) {
  $themeName = $current_theme->parent()->get('Name');
  $themeVersion = $current_theme->parent()->get('Version');
} else {
  $themeName = $current_theme->get('Name');
  $themeVersion = $current_theme->get('Version');
}

$current_tab = isset($_GET['page']) ? esc_attr($_GET['page']) : '';

$tabs = [
  'cosmia_get-started' => esc_html__('Dashboard', 'cosmia'),
  'themes.php?page=one-click-demo-import' => esc_html__('Demo Import', 'cosmia'),
  'cosmia_options' => esc_html__('Theme Option', 'cosmia'),
  'cosmia_status' => esc_html__('Status', 'cosmia'),
  'cosmia_feedback' => esc_html__('Feedback', 'cosmia'),
];

if (!class_exists('\Theme Junction\Cosmia\Core') || !class_exists('OCDI_Plugin')) {
  unset($tabs['themes.php?page=one-click-demo-import']);
};
if (!class_exists('\Theme Junction\Cosmia\Core')) {
  unset($tabs['cosmia_feedback']);
}
if (!class_exists('ReduxFramework')) {
  unset($tabs['cosmia_options']);
}
?>

<header class="tjn_admin_header">
  <div class="tjn_admin_header_inner">
    <div class="tjn_admin_logo">
      <?php if (has_action('tjn_cosmia_render_brand_logo')) {
        do_action('tjn_cosmia_render_brand_logo');
      } else {
        // get logo id
        $logo_id = get_theme_mod('custom_logo');

        if ($logo_id):
          echo wp_get_attachment_image($logo_id, 'full', false, ['alt'   => get_bloginfo('name'),]);
        else:
          echo esc_html($themeName);
        endif;
      } ?>
      <span class="tjn_version"><?php echo esc_html($themeVersion); ?></span>
    </div>
  </div>

  <div class="nav-tab-wrapper tjn_admin_tab_wrapper">
    <?php foreach ($tabs as $slug => $name) {
      $active_tab = ($current_tab === $slug) ? ' nav-tab-active' : '';

      // Check if the slug is already a full URL/path (contains .php)
      if (strpos($slug, '.php') !== false) {
        $href = admin_url($slug);
      } else {
        $href = '?page=' . esc_attr($slug);
      }
    ?>
      <a href="<?php echo esc_url($href); ?>" class="nav-tab tjn_admin_tab <?php echo esc_attr($active_tab); ?>"><?php echo esc_html($name); ?></a>
    <?php } ?>
  </div>
</header>