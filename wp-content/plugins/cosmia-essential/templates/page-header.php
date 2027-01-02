<?php

/**
 * Template for displaying page header
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

global $post;

// id
$_id = get_the_ID();

$page_header_class = '';
$page_header_show  = 1;

$tjnPageHeader           = tjn_option("tjn_enable_page_header", 1);
$tjnBlogPageHeader       = tjn_option("tjn_blog_page_header", 1);
$tjnBlogSinglePageHeader = tjn_option("tjn_blog_single_page_header", 1);

// page page header title
$tjnPagePageHeaderTitle = get_post_meta($_id, 'tjn_page_header_title', true);

if (!empty($tjnPageHeader)):
  // title
  if (is_front_page() && is_home()) {
    $title             = tjn_option("tjn_blog_page_header_title", esc_html__('Latest Blog', 'cosmia-essential'));
    $page_header_class = 'tjn_home_front_page';
  } elseif (is_front_page()) {
    $title            = tjn_option("tjn_blog_page_header_title", esc_html__('Latest Blog', 'cosmia-essential'));
    $page_header_show = 0;
  } elseif (is_home()) {
    $title             = tjn_option("tjn_blog_page_header_title", esc_html__('Latest Blog', 'cosmia-essential'));
    $page_header_class = 'tjn_blog_page';
    $page_header_show  = !empty($tjnBlogPageHeader) ? "1" : "";
  } elseif (is_single() && 'post' == get_post_type()) {
    if (!empty(tjn_option("tjn_blog_single_page_header_title"))) {
      $title = tjn_option("tjn_blog_single_page_header_title", esc_html__('Blog Details', 'cosmia-essential'));
    } else {
      $title = get_the_title();
    }
    $page_header_class = 'tjn_blog_single';
    $page_header_show  = !empty($tjnBlogSinglePageHeader) ? 1 : 0;
  } elseif (is_single() && 'product' == get_post_type()) {
    $title = tjn_option('tjn_page_header_product_details', esc_html__('Shop', 'cosmia-essential'));
  } elseif (is_search()) {
    $title = esc_html__('Search Results for : ', 'cosmia-essential') . get_search_query();
  } elseif (is_404()) {
    $title            = tjn_option('tjn_error_title', esc_html__('404', 'cosmia-essential'));
    $page_header_show = 0;
  } elseif (function_exists('is_woocommerce') && is_woocommerce()) {
    $title = tjn_option('page_header_shop', esc_html__('Shop', 'cosmia-essential'));
  } elseif (is_archive()) {
    $title = get_the_archive_title();
  } else {
    $title = !empty($tjnPagePageHeaderTitle) ? $tjnPagePageHeaderTitle : get_the_title();
  }

  if (is_single() && 'product' == get_post_type()) {
    $_id = $post->ID;
  } elseif (function_exists("is_shop") and is_shop()) {
    $_id = wc_get_page_id('shop');
  } elseif (is_home() && get_option('page_for_posts')) {
    $_id = get_option('page_for_posts');
  }

  // hide page page header
  $isPageHeader = 1; // Default: show header

  if ((is_singular() && get_post_type() !== 'post') || is_page()) {
    $tjnPagePageHeader = get_post_meta($_id, 'tjn_page_header_enable', true);

    if ($tjnPagePageHeader === "0") {
      $isPageHeader = 0; // Explicitly disabled via meta
    }
  }

  if ((1 == $isPageHeader) && $page_header_show == 1) {
    // page image
    $page_image_id            = get_post_meta($_id, 'tjn_page_header_bg_image', true);
    $tjnPagePageHeaderBgImage = wp_get_attachment_image_src($page_image_id, 'full');

    // page header img
    $tjnPageHeaderBgImage = tjn_option('tjn_page_header_img', '', 'url');

    $tjnBlogPageHeaderBgImage       = tjn_option('tjn_blog_page_header_img', '', 'url');
    $tjnBlogSinglePageHeaderBgImage = tjn_option('tjn_blog_single_page_header_img', '', 'url');
    $tjnErrorPageHeaderBgImage      = tjn_option('tjn_error_page_header_img', '', 'url');

    // image
    if (is_front_page() && is_home()) {
      $bg_img = $tjnBlogPageHeaderBgImage ? $tjnBlogPageHeaderBgImage : $tjnPageHeaderBgImage;
    } elseif (is_front_page()) {
      $bg_img = $tjnBlogPageHeaderBgImage ? $tjnBlogPageHeaderBgImage : $tjnPageHeaderBgImage;
    } elseif (is_home()) {
      $bg_img = $tjnBlogPageHeaderBgImage ? $tjnBlogPageHeaderBgImage : $tjnPageHeaderBgImage;
    } elseif (is_single() && 'post' == get_post_type()) {
      $bg_img = $tjnBlogSinglePageHeaderBgImage ? $tjnBlogSinglePageHeaderBgImage : $tjnPageHeaderBgImage;
    } elseif (is_404()) {
      $bg_img = $tjnErrorPageHeaderBgImage ? $tjnErrorPageHeaderBgImage : $tjnPageHeaderBgImage;
    } elseif (is_single()) {
      $bg_img = !empty($tjnPagePageHeaderBgImage['0']) ? $tjnPagePageHeaderBgImage['0'] : $tjnPageHeaderBgImage;
    } else {
      $bg_img = !empty($tjnPagePageHeaderBgImage['0']) ? $tjnPagePageHeaderBgImage['0'] : $tjnPageHeaderBgImage;
    }

    // page header bg image
    if (!empty($bg_img)) {
      $bgImage = 'data-bg-image="' . $bg_img . '"';
    } else {
      $bgImage = "";
    }

    $tjnPageHeaderNavigation = tjn_option("tjn_page_header_navigation", 0);
?>
    <!-- start: Page Header -->
    <div class="tj-page-header <?php echo esc_attr($page_header_class); ?>" <?php echo esc_attr($bgImage); ?>>
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="tj-page-header-content text-center">
              <?php if (!empty($tjnPageHeaderNavigation)) {
                do_action('tjn_cosmia_render_breadcrumbs');
              }; ?>

              <h1 class="tj-page-title"><?php echo tjn_kses($title); ?></h1>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end: Page Header -->
<?php
  }
endif;
