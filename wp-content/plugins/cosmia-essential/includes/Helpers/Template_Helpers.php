<?php

/**
 * Template Helpers
 *
 * @package Cosmia_Essential
 */

use ThemeJunction\Cosmia\Vendors\Tjn_Navwalker_Class;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

/**
 * Get all pages
 */
if (!function_exists('tjn_get_all_pages')) {
  function tjn_get_all_pages() {
    $page_list = get_posts(array(
      'post_type'      => 'page',
      'orderby'        => 'date',
      'order'          => 'DESC',
      'posts_per_page' => -1,
    ));

    $pages = array();

    if (!empty($page_list) && !is_wp_error($page_list)) {
      foreach ($page_list as $page) {
        $pages[$page->ID] = $page->post_title;
      }
    }

    return $pages;
  }
}

/**
 * Get All Types Post
 */
if (!function_exists('tjn_get_all_types_post')) {
  function tjn_get_all_types_post($post_type) {
    $posts_args = get_posts(array(
      'post_type'      => $post_type,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'post_status'    => 'publish',
      'posts_per_page' => -1,
    ));

    $posts = [];

    if (!empty($posts_args) && !is_wp_error($posts_args)) {
      foreach ($posts_args as $post) {
        $posts[$post->ID] = $post->post_title;
      }
    }

    return $posts;
  }
}

/**
 * TJN Header Logo
 */
if (!function_exists('tjn_header_logo')) {
  function tjn_header_logo() {
    // Get the primary logo with a default fallback
    $tjnPrimaryLogo = tjn_option('tjn_primary_logo', '', 'url');

    if (!empty($tjnPrimaryLogo)): ?>
      <a class="tjn_site_logo" href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url($tjnPrimaryLogo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
      </a>
    <?php else: ?>
      <a class="tjn_site_title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
    <?php endif;
  }
}

/**
 * TJN Mobile Logo
 */
if (!function_exists('tjn_mobile_logo')) {
  function tjn_mobile_logo() {
    // Get the mobile logo with a default fallback
    $tjnMobileLogo = tjn_option('tjn_mobile_logo', '', 'url');

    if (!empty($tjnMobileLogo)): ?>
      <a class="offcanvas_logo mobile_logo" href="<?php echo esc_url(home_url('/')); ?>">
        <img src="<?php echo esc_url($tjnMobileLogo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
      </a>
    <?php else: ?>
      <a class="offcanvas_site_title" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
    <?php endif;
  }
}

/**
 * TJN Header Menu
 */
if (!function_exists('tjn_header_menu')) {
  function tjn_header_menu() {

    if (has_nav_menu('main-menu')) {
      wp_nav_menu([
        'theme_location' => 'main-menu',
        'menu_class'     => 'main-menu_list',
        'container'      => '',
        'fallback_cb'    => 'Tjn_Navwalker_Class::fallback',
        'walker'         => new Tjn_Navwalker_Class,
      ]);
    } else {
      wp_nav_menu([
        'menu_class' => 'main-menu_list',
        'container'  => '',
      ]);
    }
  }
}

/**
 * TJN Footer Menu
 */
if (!function_exists('tjn_footer_menu')) {
  function tjn_footer_menu() {

    if (has_nav_menu('footer-menu')) {
      wp_nav_menu([
        'theme_location' => 'footer-menu',
        'menu_class'     => 'footer-menu',
        'container'      => '',
        'fallback_cb'    => 'Tjn_Navwalker_Class::fallback',
        'walker'         => new Tjn_Navwalker_Class,
      ]);
    } else {
      wp_nav_menu([
        'menu_class' => 'footer_menu',
        'container'  => '',
      ]);
    }
  }
}

/**
 * Get Breadcrumbs
 */
if (!function_exists('tjn_get_breadcrumbs')) {
  function tjn_get_breadcrumbs() {

    $tjnParentTitle = tjn_option("tjn_page_header_navigation_parent_title", esc_html__("Home", 'cosmia-essential'));

    global $post;

    $breadcrumbs = [];

    // HOME
    $breadcrumbs[] = [
      'label' => $tjnParentTitle,
      'url'   => home_url('/'),
    ];

    // FRONT PAGE
    if (is_front_page()) {
      $breadcrumbs[count($breadcrumbs) - 1]['url'] = null;
      return apply_filters('tjn/breadcrumbs/items', $breadcrumbs);
    }

    // BLOG PAGE (Posts page)
    if (is_home()) {
      $page_for_posts = get_option('page_for_posts');

      if ($page_for_posts) {
        $breadcrumbs[] = [
          'label' => get_the_title($page_for_posts),
          'url'   => null,
        ];
      } else {
        $breadcrumbs[] = [
          'label' => esc_html__('Blog', 'cosmia-essential'),
          'url'   => null,
        ];
      }

      return apply_filters('ts/breadcrumbs/items', $breadcrumbs);
    }

    // CATEGORY + BLOG POST
    if (is_category() || (is_single() && get_post_type() === 'post')) {

      if (is_category()) {

        $category = get_queried_object();
        $original = $category;

        $parents = [];

        while ($category->parent) {
          $category = get_category($category->parent);

          if ($category && !is_wp_error($category)) {
            $parents[] = [
              'label' => $category->name,
              'url'   => get_category_link($category->term_id),
            ];
          }
        }

        $breadcrumbs = array_merge($breadcrumbs, array_reverse($parents));

        $breadcrumbs[] = [
          'label' => $original->name,
          'url'   => null,
        ];
      } elseif (is_single()) {

        $cat = get_the_category();

        if (!empty($cat)) {

          $category = $cat[0];

          $breadcrumbs[] = [
            'label' => $category->name,
            'url'   => get_category_link($category->term_id),
          ];
        }

        $breadcrumbs[] = [
          'label' => get_the_title(),
          'url'   => null,
        ];
      }
    }

    // PAGE
    elseif (is_page()) {

      if (!empty($post->post_parent)) {

        $parents   = [];
        $parent_id = $post->post_parent;

        while ($parent_id) {

          $page = get_post($parent_id);

          if ($page) {
            $parents[] = [
              'label' => get_the_title($page->ID),
              'url'   => get_permalink($page->ID),
            ];
            $parent_id = $page->post_parent;
          } else {
            break;
          }
        }

        $breadcrumbs = array_merge($breadcrumbs, array_reverse($parents));
      }

      $breadcrumbs[] = [
        'label' => get_the_title(),
        'url'   => null,
      ];
    }

    // SINGULAR (CPT READY)
    elseif (is_singular()) {

      $post_type     = get_post_type();
      $post_type_obj = get_post_type_object($post_type);

      // CPT archive
      if ($post_type_obj && $post_type_obj->has_archive) {
        $breadcrumbs[] = [
          'label' => $post_type_obj->labels->name,
          'url'   => get_post_type_archive_link($post_type),
        ];
      }

      // taxonomy hierarchy
      $taxonomies = get_object_taxonomies($post_type);

      if (!empty($taxonomies)) {

        foreach ($taxonomies as $taxonomy) {

          $terms = get_the_terms(get_the_ID(), $taxonomy);

          if (!empty($terms) && !is_wp_error($terms)) {

            $term = current($terms);

            if ($term) {

              $parents = [];
              $current = $term;

              while ($current->parent) {
                $current = get_term($current->parent, $taxonomy);

                if ($current && !is_wp_error($current)) {
                  $parents[] = [
                    'label' => $current->name,
                    'url'   => get_term_link($current),
                  ];
                }
              }

              $breadcrumbs = array_merge($breadcrumbs, array_reverse($parents));

              $breadcrumbs[] = [
                'label' => $term->name,
                'url'   => null,
              ];
            }

            break;
          }
        }
      }

      $breadcrumbs[] = [
        'label' => get_the_title(),
        'url'   => null,
      ];
    }

    // ARCHIVE
    elseif (is_archive()) {

      if (is_post_type_archive()) {

        $obj = get_post_type_object(get_post_type());

        $breadcrumbs[] = [
          'label' => $obj ? $obj->labels->name : post_type_archive_title('', false),
          'url'   => null,
        ];
      } elseif (is_tax() || is_category() || is_tag()) {

        $term = get_queried_object();

        if ($term) {

          $breadcrumbs[] = [
            'label' => $term->name,
            'url'   => null,
          ];
        }
      } elseif (is_day() || is_month() || is_year()) {

        $breadcrumbs[] = [
          'label' => get_the_date(),
          'url'   => null,
        ];
      }
    }

    // SEARCH
    elseif (is_search()) {

      $breadcrumbs[] = [
        'label' => sprintf(
          __('Search Results for: %s', 'cosmia-essential'),
          get_search_query()
        ),
        'url'   => null,
      ];
    }

    // 404
    elseif (is_404()) {

      $breadcrumbs[] = [
        'label' => __('404', 'cosmia-essential'),
        'url'   => null,
      ];
    }

    // WOOCOMMERCE (FIXED POSITION)
    elseif (function_exists('is_woocommerce') && is_woocommerce()) {

      if (is_shop()) {

        $breadcrumbs[] = [
          'label' => woocommerce_page_title(false),
          'url'   => null,
        ];
      }

      if (is_product()) {

        $shop_id = wc_get_page_id('shop');

        $breadcrumbs[] = [
          'label' => get_the_title($shop_id),
          'url'   => get_permalink($shop_id),
        ];

        $breadcrumbs[] = [
          'label' => get_the_title(),
          'url'   => null,
        ];
      }
    }

    return apply_filters('tjn/breadcrumbs/items', $breadcrumbs);
  }

  // FOR MODIFY with add_filter
  // add_filter('tjn/breadcrumbs/items', function ($items) {

  //   // Add "Blog" before posts
  //   if (is_single()) {
  //     array_splice($items, 1, 0, [[
  //       'label' => 'Blog',
  //       'url'   => get_permalink(get_option('page_for_posts')),
  //     ]]);
  //   }

  //   return $items;
  // });

  add_action('wp_head', function () {

    if (is_admin() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION')) {
      return;
    }

    $items = tjn_get_breadcrumbs();

    if (empty($items)) {
      return;
    }

    $schema = [
      '@context'        => 'https://schema.org',
      '@type'           => 'BreadcrumbList',
      'itemListElement' => [],
    ];

    $position = 1;

    foreach ($items as $item) {

      if (empty($item['label'])) {
        continue;
      }

      $schema_item = [
        '@type'    => 'ListItem',
        'position' => $position++,
        'name'     => wp_strip_all_tags($item['label']),
      ];

      if (!empty($item['url'])) {
        $schema_item['item'] = esc_url($item['url']);
      }

      $schema['itemListElement'][] = $schema_item;
    }

    echo "\n<script type=\"application/ld+json\">" .
      wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
      "</script>\n";
  });
}

/**
 * Cosmia Pagination
 */
if (!function_exists('tjn_cosmia_pagination')) {

  function _tjn_cosmia_pagi_callback($pagination) {
    return $pagination;
  }

  //page navigation
  function tjn_cosmia_pagination($prev, $next, $pages, $args) {
    global $wp_query, $wp_rewrite;
    $menu                                         = '';
    $wp_query->query_vars['paged'] > 1 ? $current = $wp_query->query_vars['paged'] : $current = 1;

    if ($pages == '') {
      global $wp_query;
      $pages = $wp_query->max_num_pages;

      if (!$pages) {
        $pages = 1;
      }
    }

    $pagination = [
      'base'      => add_query_arg('paged', '%#%'),
      'format'    => '',
      'total'     => $pages,
      'current'   => $current,
      'prev_text' => $prev,
      'next_text' => $next,
      'type'      => 'array',
    ];

    //rewrite permalinks
    if ($wp_rewrite->using_permalinks()) {
      $pagination['base'] = user_trailingslashit(trailingslashit(remove_query_arg('s', get_pagenum_link(1))) . 'page/%#%/', 'paged');
    }

    if (!empty($wp_query->query_vars['s'])) {
      $pagination['add_args'] = ['s' => get_query_var('s')];
    }

    $pagi = '';
    if (paginate_links($pagination) != '') {
      $paginations = paginate_links($pagination);
      $pagi .= '<div class="tjn_pagination">';
      foreach ($paginations as $key => $pg) {
        $pagi .= $pg;
      }
      $pagi .= '</div>';
    }

    echo _tjn_cosmia_pagi_callback($pagi);
  }
}

/**
 * Get Post Tag
 */
if (!function_exists('tjn_cosmia_get_tag')) {
  function tjn_cosmia_get_tag() {
    $html = '';
    if (has_tag()) {
      $html .= '<div class="tjn_post_tags tagcloud"><span class="tags_title">' . esc_html__('Tags: ', 'cosmia-essential') . '</span>';
      $html .= get_the_tag_list('', ' ', '');
      $html .= '</div>';
    }
    return $html;
  }
}

/**
 * Cosmia Comments
 */
if (!function_exists('tjn_cosmia_comment')) {
  function tjn_cosmia_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    $args['reply_text'] = '<i class="tjni-reply"></i> Reply';
    $replayClass        = 'comment-depth-' . esc_attr($depth);
    $avatar             = get_avatar($comment, 120, null, null, ['class' => []]);
    ?>

    <li class="tjn_comment tj_wpost_comment" id="comment-<?php comment_ID(); ?>">
      <div class="tjn_comment_inner tj_wpost_comment_inner">
        <?php if ($avatar !== false): ?>
          <div class="tjn_comment_thumb tj_wpost_comment_thumb">
            <?php echo cosmia_kses($avatar); ?>
          </div>
        <?php endif; ?>

        <div class="tjn_comment_content tj_wpost_comment_content">
          <div class="tjn_comment_author tj_wpost_comment_author">
            <h6 class="name"><?php echo get_comment_author_link(); ?></h6>
            <span class="date"><?php comment_time(get_option('date_format')); ?></span>
          </div>
          <div class="tjn_comment_text tj_wpost_comment_text"><?php comment_text(); ?></div>
          <div class="tjn_comment_reply tj_wpost_comment_reply">
            <?php comment_reply_link(array_merge($args, ['depth' => $depth, 'max_depth' => $args['max_depth']])); ?>
          </div>
        </div>
      </div>
  <?php
  }
}

/**
 * TJN Copyright Text
 */
if (!function_exists('tjn_copyright_text')) {
  function tjn_copyright_text() {
    $default_text = sprintf(
      '&copy; %s <a href="%s">%s</a>. %s',
      wp_date('Y'),
      esc_url(home_url('/')),
      esc_html(get_bloginfo('name')),
      esc_html__('All rights reserved.', 'cosmia-essential')
    );

    $copyright_text = tjn_option(
      'tjn_footer_copyright',
      $default_text
    );

    echo tjn_kses($copyright_text);
  }
}

/**
 * Get Registered Sidebars
 */
if (!function_exists('tjn_get_registered_sidebars')) {
  function tjn_get_registered_sidebars() {
    global $wp_registered_sidebars;
    $sidebars = [
      'no-sidebar' => esc_html__('No Sidebar', 'cosmia-essential'),
    ];

    foreach ($wp_registered_sidebars as $id => $sidebar) {
      $sidebars[$id] = $sidebar['name'];
    }

    return $sidebars;
  }
}

/**
 * WP kses allowed tags
 */
if (!function_exists('tjn_kses')) {
  function tjn_kses($raw) {
    $content = do_shortcode($raw);

    $allowed = wp_kses_allowed_html('post');

    $allowed['svg'] = [
      'class'   => true,
      'xmlns'   => true,
      'viewbox' => true,
      'width'   => true,
      'height'  => true,
    ];

    $allowed['path'] = [
      'd'    => true,
      'fill' => true,
    ];

    return wp_kses($content, $allowed);
  }
}
