<?php

/**
 * Admin status page
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

global $wpdb;

$current_theme = wp_get_theme();
if ($current_theme->parent()) {
  $theme      = $current_theme->parent();
  $themeName = $theme->get('Name');
  $themeVersion = $theme->get('Version');
} else {
  $themeName = $current_theme->get('Name');
  $themeVersion = $current_theme->get('Version');
}
$wpVersion = get_bloginfo('version');
if (function_exists('phpversion')) {
  $phpVersion = esc_html(phpversion());
}
$time_limit = ini_get('max_execution_time');
$upload_max_size = size_format(wp_max_upload_size());
if (function_exists('ini_get')) {
  $memory_limit = ini_get('memory_limit');
}
if (\class_exists('WP_Site_Health')) {
  $memory_limit = \WP_Site_Health::get_instance()->php_memory_limit;
}
$post_max_size = ini_get('post_max_size');
$max_input_vars = ini_get('max_input_vars');
$active_plugins = get_option('active_plugins');
$activePluginsCount = count($active_plugins);

/**
 * Requirements
 */
$max_memory_limit = 512;
$max_post_max_size = 1000;
$max_upload_max_filesize = 300;
$max_execution_time = 1200;
$max_input_var_count = 4000;

/**
 * Labels
 */
// memory limit
$memory_limit_num = preg_match('/\d+/', $memory_limit, $matches);
$memory_limit_num = $matches[0];
$memoryLimitLabel = $memory_limit_num < $max_memory_limit ? esc_html($memory_limit) . sprintf("<span class='tjn-danger'> (Required at last %dM) </span>", $max_memory_limit) : $memory_limit;

// post max size
$post_max_size_num = preg_match('/\d+/', $post_max_size, $matches);
$post_max_size_num = $matches[0];
$postMaxSizeLabel = $post_max_size_num < $max_post_max_size ? esc_html($post_max_size) . sprintf("<span class='tjn-danger'> (Required at last %dM) </span>", $post_max_size_num) : $post_max_size;

// upload max size
$upload_max_size_num = preg_match('/\d+/', $upload_max_size, $matches);
$upload_max_size_num = $matches[0];
$uploadMaxSizeLabel = $upload_max_size_num < $max_upload_max_filesize ? esc_html($upload_max_size) . sprintf("<span class='tjn-danger'> (Required at last %dM) </span>", $max_upload_max_filesize) : $upload_max_size;

// max execution time
$maxExecutionTimeLabel = (int)$time_limit < $max_execution_time ? esc_html($time_limit) . sprintf("<span class='tjn-danger'> (Required at last %dM) </span>", $max_execution_time) : $time_limit;

// max input vars
$maxInputVarLabel = (int)$max_input_vars < $max_input_var_count ? esc_html($max_input_vars) . sprintf("<span class='tjn-danger'> (Required at last %dM) </span>", $max_input_var_count) : $max_input_vars;
$current_user = wp_get_current_user();
$username = $current_user->user_login;
ob_start();
?>

<div class="tjn-admin-wrapper">
  <?php get_template_part('inc/admin/views/header'); ?>

  <div class="tjn-admin-content">
    <div class="tjn-admin-content-inner">
      <!-- title -->
      <h2 class="admin-content-title"><?php esc_html_e('Status', 'cosmia'); ?></h2>

      <div class="tjn-table_wrap">
        <h3 class="tjn_h3"><?php echo esc_html__('WordPress', 'cosmia'); ?></h3>

        <div class="tjn-table">
          <div class="tjn-table-row">
            <div><?php echo esc_html__('Theme Name:', 'cosmia'); ?></div>
            <div><?php echo esc_html($themeName); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Theme Version:', 'cosmia'); ?></div>
            <div><?php echo esc_html($themeVersion); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Language:', 'cosmia'); ?></div>
            <div><?php echo esc_html(get_locale()); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('WP Version:', 'cosmia'); ?></div>
            <div><?php echo esc_html($wpVersion); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Home Url:', 'cosmia'); ?></div>
            <div><?php echo esc_html(home_url()); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Site Url:', 'cosmia'); ?></div>
            <div><?php echo esc_html(site_url()); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('WP Multisite:', 'cosmia'); ?></div>
            <div><?php echo is_multisite() ? __('true', 'cosmia') : __('false', 'cosmia'); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('WP Debug Mode:', 'cosmia'); ?></div>
            <div><?php echo defined('WP_DEBUG') && WP_DEBUG ? __('true', 'cosmia') : __('false', 'cosmia'); ?></div>
          </div>
        </div>

        <h3 class="tjn_h3"><?php echo esc_html__('Server', 'cosmia'); ?></h3>
        <div class="tjn-table">
          <div class="tjn-table-row">
            <div><?php echo esc_html__('MySQL Version:', 'cosmia'); ?></div>
            <div><?php echo esc_html($wpdb->db_version()); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Version:', 'cosmia'); ?></div>
            <div><?php echo esc_html($phpVersion); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Post Max Size:', 'cosmia'); ?></div>
            <div><?php echo wp_kses_post($postMaxSizeLabel); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Time Limit:', 'cosmia'); ?></div>
            <div><?php echo wp_kses_post($maxExecutionTimeLabel); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Max Input Vars:', 'cosmia'); ?></div>
            <div>
              <span><?php echo wp_kses_post($maxInputVarLabel); ?></span>
            </div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Memory Limit:', 'cosmia'); ?></div>
            <div><?php echo wp_kses_post($memoryLimitLabel); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('PHP Function "file_get_content":', 'cosmia'); ?></div>
            <div><?php echo function_exists('file_get_contents') ? __('On', 'cosmia') : __('Off', 'cosmia'); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Max Upload Size:', 'cosmia'); ?></div>
            <div><?php echo wp_kses_post($uploadMaxSizeLabel); ?></div>
          </div>

          <div class="tjn-table-row">
            <div><?php echo esc_html__('Active Plugins:', 'cosmia'); ?></div>
            <div><?php echo esc_html($activePluginsCount); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>