<?php

/**
 * Theme hooks
 *
 * @package Cosmia_Theme
 * @since Cosmia 1.0.0
 * @author Theme Junction
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * TJN Page Header Function
 */
add_action('tjn_page_header', 'tjn_page_header_function');
function tjn_page_header_function() {
  $page_header_class = '';
  $page_header_show  = 1;

  // title
  if (is_front_page() && is_home()) {
    $title             = esc_html__('Latest Posts', 'cosmia');
    $page_header_class = 'tjn_home_front_page';
  } elseif (is_front_page()) {
    $title             = esc_html__('Latest Posts', 'cosmia');
    $page_header_show = 0;
  } elseif (is_home()) {
    $title             = esc_html__('Latest Posts', 'cosmia');
    $page_header_class = 'tjn_blog_page';
  } elseif (is_singular()) {
    $title = get_the_title();
    $page_header_class = 'tjn_single';
  } elseif (is_search()) {
    $title = esc_html__('Search Results for : ', 'cosmia') . get_search_query();
  } elseif (is_404()) {
    $title = esc_html__('404', 'cosmia');
    $page_header_show = 0;
  } elseif (is_archive()) {
    $title = get_the_archive_title();
  } elseif (class_exists('WooCommerce') && is_woocommerce()) {
    if (is_shop()) {
      $title = esc_html__('Shop', 'cosmia');
    }
  } else {
    $title = get_the_title();
  }

  if ($page_header_show == 1) {
?>
    <!-- start: Page Header -->
    <div class="tjn-default-page-header <?php echo esc_attr($page_header_class); ?>">
      <div class="container">
        <div class="row">
          <div class="col">
            <div class="tjn_page_header_content">
              <h1 class="title"><?php echo cosmia_kses($title); ?></h1>

              <?php if ('post' === get_post_type() && is_singular()) {
                get_template_part('template-parts/blog/post-meta');
              } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end: Page Header -->
<?php
  }
}


/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function tjn_pingback_header() {
  if (is_singular() && pings_open()) {
    printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
  }
}
add_action('wp_head', 'tjn_pingback_header');
