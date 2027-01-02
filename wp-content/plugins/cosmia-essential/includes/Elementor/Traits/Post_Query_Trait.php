<?php

/**
 * Post Query Trait
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Elementor\Traits;

use Elementor\Controls_Manager;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
  exit;
}
// Basic posts query
trait Post_Query_Trait {
  // Get taxonomy terms for dropdown
  protected function get_taxonomy_terms($taxonomy) {
    $terms = get_terms([
      'taxonomy'   => $taxonomy,
      'hide_empty' => false,
    ]);

    $options = [];
    if (!is_wp_error($terms)) {
      foreach ($terms as $term) {
        $options[$term->name] = $term->name;
      }
    }

    return $options;
  }

  // Get all types posts
  protected function get_all_types_posts($post_type) {
    $posts_args = get_posts([
      'post_type'      => $post_type,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'post_status'    => 'publish',
      'posts_per_page' => -1,
    ]);

    $posts = [];

    if (!empty($posts_args) && !is_wp_error($posts_args)) {
      foreach ($posts_args as $post) {
        $posts[$post->ID] = $post->post_title;
      }
    }

    return $posts;
  }

  // register query controls
  protected function register_query_controls($post_type = null, $taxonomy = null) {
    // Post Query
    $this->start_controls_section(
      '_tjn_post_query',
      [
        'label' => esc_html__('Post Query', 'cosmia-essential'),
      ]
    );
    $this->add_control(
      'query_type',
      [
        'label'   => esc_html__('Query Type', 'cosmia-essential'),
        'type'    => Controls_Manager::SELECT,
        'default' => 'custom',
        'options' => [
          'custom'  => esc_html__('Custom', 'cosmia-essential'),
          'archive' => esc_html__('Archive', 'cosmia-essential'),
          'related' => esc_html__('Related', 'cosmia-essential'),
        ],
      ]
    );
    $this->add_control(
      'posts_per_page',
      [
        'label'       => esc_html__('Posts Per Page', 'cosmia-essential'),
        'description' => esc_html__('Leave blank or enter -1 for all.', 'cosmia-essential'),
        'type'        => Controls_Manager::NUMBER,
        'default'     => '3',
      ]
    );

    $this->start_controls_tabs('post_in_ex_tabs');
    $this->start_controls_tab(
      'query_include',
      [
        'label'     => esc_html__('Include', 'cosmia-essential'),
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'include',
      [
        'label'       => esc_html__('Include By', 'cosmia-essential'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'multiple'    => true,
        'options'     => [
          'terms'   => esc_html__('Term', 'cosmia-essential'),
          'authors' => esc_html__('Author', 'cosmia-essential'),
          'posts'   => esc_html__('Posts', 'cosmia-essential'),
        ],
        'condition'   => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'include_term_ids',
      [
        'label'       => esc_html__('Term', 'cosmia-essential'),
        'description' => esc_html__('Add coma separated, terms id', 'cosmia-essential'),
        'placeholder' => esc_html__('All', 'cosmia-essential'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'include'    => 'terms',
          'query_type' => 'custom',
        ],
      ]
    );
    if ('post' == $post_type && 'category' == $taxonomy) {
      $this->add_control(
        'include_categories',
        [
          'label'     => esc_html__('Post Categories', 'cosmia-essential'),
          'type'      => Controls_Manager::SELECT2,
          'default'   => [],
          'multiple'  => true,
          'options'   => $this->get_taxonomy_terms($taxonomy), // Fetch categories dynamically
          'condition' => ['include' => 'terms'],
        ]
      );
    }
    if ('post' == $post_type) {
      $this->add_control(
        'include_tags',
        [
          'label'     => esc_html__('Post Tags', 'cosmia-essential'),
          'type'      => Controls_Manager::SELECT2,
          'default'   => [],
          'multiple'  => true,
          'options'   => $this->get_taxonomy_terms('post_tag'), // Fetch tags dynamically
          'condition' => ['include' => 'terms'],
        ]
      );
    }
    $this->add_control(
      'include_authors',
      [
        'label'       => esc_html__('Author', 'cosmia-essential'),
        'description' => esc_html__('Add separated, authors ID', 'cosmia-essential'),
        'placeholder' => esc_html__('All', 'cosmia-essential'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'include'    => 'authors',
          'query_type' => 'custom',
        ],
      ]
    );
    $this->add_control(
      'include_posts',
      [
        'label'       => esc_html__('Posts', 'cosmia-essential'),
        'type'        => Controls_Manager::SELECT2,
        'options'     => $this->get_all_types_posts($post_type),
        'multiple'    => true,
        'label_block' => true,
        'condition'   => [
          'include'    => 'posts',
          'query_type' => 'custom',
        ],
      ]
    );
    $this->end_controls_tab();

    $this->start_controls_tab(
      'query_exclude',
      [
        'label'     => esc_html__('Exclude', 'cosmia-essential'),
        'condition' => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'exclude',
      [
        'label'       => esc_html__('Exclude By', 'cosmia-essential'),
        'type'        => Controls_Manager::SELECT2,
        'label_block' => true,
        'multiple'    => true,
        'options'     => [
          'terms'   => esc_html__('Term', 'cosmia-essential'),
          'authors' => esc_html__('Author', 'cosmia-essential'),
          'posts'   => esc_html__('Posts', 'cosmia-essential'),
        ],
        'condition'   => ['query_type' => 'custom'],
      ]
    );
    $this->add_control(
      'exclude_term_ids',
      [
        'label'       => esc_html__('Term', 'cosmia-essential'),
        'description' => esc_html__('Add coma separated, terms id', 'cosmia-essential'),
        'placeholder' => esc_html__('All', 'cosmia-essential'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'exclude'    => 'terms',
          'query_type' => 'custom',
        ],
      ]
    );
    if ('post' == $post_type && 'category' == $taxonomy) {
      $this->add_control(
        'exclude_categories',
        [
          'label'     => esc_html__('Post Categories', 'cosmia-essential'),
          'type'      => Controls_Manager::SELECT2,
          'default'   => [],
          'multiple'  => true,
          'options'   => $this->get_taxonomy_terms($taxonomy), // Fetch category dynamically
          'condition' => ['exclude' => 'terms'],
        ]
      );
    }
    if ('post' == $post_type) {
      $this->add_control(
        'exclude_tags',
        [
          'label'     => esc_html__('Post Tags', 'cosmia-essential'),
          'type'      => Controls_Manager::SELECT2,
          'default'   => [],
          'multiple'  => true,
          'options'   => $this->get_taxonomy_terms('post_tag'), // Fetch tags dynamically
          'condition' => ['exclude' => 'terms'],
        ]
      );
    }
    $this->add_control(
      'exclude_authors',
      [
        'label'       => esc_html__('Author', 'cosmia-essential'),
        'description' => esc_html__('Add separated, authors ID', 'cosmia-essential'),
        'placeholder' => esc_html__('All', 'cosmia-essential'),
        'label_block' => true,
        'ai'          => [
          'active' => false,
        ],
        'condition'   => [
          'exclude'    => 'authors',
          'query_type' => 'custom',
        ],
      ]
    );
    $this->add_control(
      'exclude_posts',
      [
        'label'       => esc_html__('Posts', 'cosmia-essential'),
        'type'        => Controls_Manager::SELECT2,
        'options'     => $this->get_all_types_posts($post_type),
        'multiple'    => true,
        'label_block' => true,
        'condition'   => [
          'exclude'    => 'posts',
          'query_type' => 'custom',
        ],
      ]
    );
    $this->end_controls_tab();
    $this->end_controls_tabs();

    if ('post' == $post_type) {
      $this->add_control(
        'post_format',
        [
          'label'     => esc_html__('Post Format', 'cosmia-essential'),
          'type'      => Controls_Manager::SELECT2,
          'default'   => [],
          'multiple'  => true,
          'options'   => [
            'post-format-image'   => esc_html__('Image', 'cosmia-essential'),
            'post-format-video'   => esc_html__('Video', 'cosmia-essential'),
            'post-format-audio'   => esc_html__('Audio', 'cosmia-essential'),
            'post-format-gallery' => esc_html__('Gallery', 'cosmia-essential'),
          ],
          'condition' => ['query_type' => ['custom']],
          'separator' => 'before',
        ]
      );
    }
    $this->add_control(
      'post_date',
      [
        'label'     => esc_html__('Date', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'anytime',
        'options'   => [
          'anytime'  => esc_html__('All', 'cosmia-essential'),
          '-1 day'   => esc_html__('Past Day', 'cosmia-essential'),
          '-3 day'   => esc_html__('Past 3 Day', 'cosmia-essential'),
          '-1 week'  => esc_html__('Past Week', 'cosmia-essential'),
          '-2 week'  => esc_html__('Past Two Weeks', 'cosmia-essential'),
          '-1 month' => esc_html__('Past Month', 'cosmia-essential'),
          '-3 month' => esc_html__('Past Quarter', 'cosmia-essential'),
          '-1 year'  => esc_html__('Past Year', 'cosmia-essential'),
        ],
        'condition' => ['query_type' => ['custom']],
      ]
    );
    $this->add_control(
      'offset',
      [
        'label'     => esc_html__('Offset', 'cosmia-essential'),
        'type'      => Controls_Manager::NUMBER,
        'default'   => '0',
        'condition' => ['query_type' => ['custom']],
      ]
    );
    $this->add_control(
      'post_order_by',
      [
        'label'     => esc_html__('Order By', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'date',
        'options'   => [
          'ID'            => esc_html__('Post ID', 'cosmia-essential'),
          'date'          => esc_html__('Date', 'cosmia-essential'),
          'title'         => esc_html__('Title', 'cosmia-essential'),
          'author'        => esc_html__('Post Author', 'cosmia-essential'),
          'menu_order'    => esc_html__('Menu Order', 'cosmia-essential'),
          'modified'      => esc_html__('Last Modified', 'cosmia-essential'),
          'comment_count' => esc_html__('Comment Count', 'cosmia-essential'),
          'rand'          => esc_html__('Random', 'cosmia-essential'),
        ],
        'condition' => ['query_type' => ['custom']],
      ]
    );
    $this->add_control(
      'post_order',
      [
        'label'     => esc_html__('Order', 'cosmia-essential'),
        'type'      => Controls_Manager::SELECT,
        'default'   => 'desc',
        'options'   => [
          'asc'  => esc_html__('Ascending', 'cosmia-essential'),
          'desc' => esc_html__('Descending', 'cosmia-essential'),
        ],
        'condition' => ['query_type' => ['custom']],
      ]
    );
    if ('post' == $post_type) {
      $this->add_control(
        'post_sticky_ignore',
        [
          'label'        => esc_html__('Ignore Sticky Posts', 'cosmia-essential'),
          'type'         => Controls_Manager::SWITCHER,
          'label_on'     => esc_html__('Yes', 'cosmia-essential'),
          'label_off'    => esc_html__('No', 'cosmia-essential'),
          'return_value' => 'yes',
          'default'      => 'yes',
          'condition'    => ['query_type' => ['custom']],
        ]
      );
    }
    $this->end_controls_section();
  }

  public function get_current_page() {
    return max(1, get_query_var('paged'), get_query_var('page'));
  }

  //query_args
  protected function query_arg($post_type, $post_taxonomy) {
    $query_args = [];

    // related post
    if ('related' === $this->get_settings('query_type') && is_singular()) {
      $post_id         = get_queried_object_id();
      $related_post_id = is_singular() && (0 !== $post_id) ? $post_id : null;

      $taxonomies    = get_object_taxonomies(get_post_type($related_post_id));
      $tax_query_arg = [];

      foreach ($taxonomies as $taxonomy) {

        $terms = get_the_terms($post_id, $taxonomy);

        if (empty($terms)) {
          continue;
        }

        $term_list = wp_list_pluck($terms, 'slug');

        if (!empty($tax_query_arg) && empty($tax_query_arg['relation'])) {
          $tax_query_arg['relation'] = 'OR';
        }

        $tax_query_arg[] = [
          'taxonomy' => $taxonomy,
          'field'    => 'slug',
          'terms'    => $term_list,
        ];
      }

      $query_args['post_type']      = $post_type;
      $query_args['posts_per_page'] = $this->get_settings('posts_per_page');
      $query_args['post__not_in']   = [$related_post_id];
      $query_args['orderby']        = 'rand';

      if (!empty($tax_query_arg)) { //backward compatibility if post has no taxonomies
        $query_args['tax_query'] = $tax_query_arg;
      }

      return $query_args;
    }

    $query_args = [
      'post_type'      => $post_type,
      'posts_per_page' => $this->get_settings('posts_per_page'),
      'paged'          => $this->get_current_page(),
      'order'          => $this->get_settings('post_order'),
      'orderby'        => $this->get_settings('post_order_by'),
    ];

    if ('post' == $post_type) {
      $query_args['ignore_sticky_posts'] = empty($this->get_settings('post_sticky_ignore')) ? false : true;
    }

    // offset
    if (!empty($this->get_settings('offset'))) {
      $posts_per_page = $this->get_settings('posts_per_page');
      $off            = $this->get_settings('offset');

      if ($posts_per_page != -1) {
        $query_args['offset'] = $off + (($this->get_current_page() - 1) * $posts_per_page);
      }
    }

    // date query
    if ('anytime' !== $this->get_settings('post_date')) {
      $query_args['date_query'] = ['after' => $this->get_settings('post_date')];
    }

    // include
    if (!empty($this->get_settings('include'))) {
      if (in_array('terms', $this->get_settings('include'))) {
        if (!isset($query_args['tax_query'])) {
          $query_args['tax_query'] = [];
        }

        if (!empty($this->get_settings('include_term_ids'))) {
          $terms = [];

          foreach (explode(',', $this->get_settings('include_term_ids')) as $id) {
            $term_data = get_term_by('term_taxonomy_id', $id);

            if (!$term_data) {
              continue;
            }

            $taxonomy           = $term_data->taxonomy;
            $terms[$taxonomy][] = $id;
          }
          foreach ($terms as $taxonomy => $ids) {
            $query = [
              'taxonomy' => $taxonomy,
              'field'    => 'term_taxonomy_id',
              'terms'    => $ids,
            ];

            $query_args['tax_query'][] = $query;
          }
        }

        if ('post' == $post_type && 'category' == $post_taxonomy) {
          //post_categories
          if (!empty($this->get_settings('include_categories'))) {
            // Add category filter using term names
            $query_args['tax_query'][] = [
              'taxonomy' => 'category',
              'field'    => 'name', // Use 'name' instead of 'term_id'
              'terms'    => $this->get_settings('include_categories'),
            ];
          }
        }

        if ('post' == $post_type) {
          // post tags
          if (!empty($this->get_settings('include_tags'))) {
            // Add tag filter using term names
            $query_args['tax_query'][] = [
              'taxonomy' => 'post_tag',
              'field'    => 'name', // Use 'name' instead of 'term_id'
              'terms'    => $this->get_settings('include_tags'),
            ];
          }
        }
      }

      // author
      if (!empty($this->get_settings('include_authors'))) {
        $query_args['author__in'] = explode(',', $this->get_settings('include_authors'));
      }

      // posts
      if (!empty($this->get_settings('include_posts'))) {
        $postIDs = array_map('intval', $this->get_settings('include_posts'));

        $query_args['post__in'] = $postIDs;
      }
    }

    // exclude
    if (!empty($this->get_settings('exclude'))) {
      if (in_array('terms', $this->get_settings('exclude'))) {
        $query_args['tax_query']['relation'] = 'AND';

        if (!empty($this->get_settings('exclude_term_ids'))) {
          $terms = [];

          foreach (explode(',', $this->get_settings('exclude_term_ids')) as $id) {
            $term_data = get_term_by('term_taxonomy_id', $id);
            if (!$term_data) {
              continue;
            }

            $taxonomy           = $term_data->taxonomy;
            $terms[$taxonomy][] = $id;
          }
          foreach ($terms as $taxonomy => $ids) {
            $query = [
              'taxonomy' => $taxonomy,
              'field'    => 'term_taxonomy_id',
              'terms'    => $ids,
              'operator' => 'NOT IN',
            ];

            $query_args['tax_query'][] = $query;
          }
        }

        if ('post' == $post_type && 'category' == $post_taxonomy) {
          //post_categories
          if (!empty($this->get_settings('exclude_categories'))) {
            // Add category filter using term names
            $query_args['tax_query'][] = [
              'taxonomy' => 'category',
              'field'    => 'name', // Use 'name' instead of 'term_id'
              'terms'    => $this->get_settings('exclude_categories'),
              'operator' => 'NOT IN',
            ];
          }
        }

        if ('post' == $post_type) {
          // post tags
          if (!empty($this->get_settings('exclude_tags'))) {
            // Add tag filter using term names
            $query_args['tax_query'][] = [
              'taxonomy' => 'post_tag',
              'field'    => 'name', // Use 'name' instead of 'term_id'
              'terms'    => $this->get_settings('exclude_tags'),
              'operator' => 'NOT IN',
            ];
          }
        }
      }

      // author
      if (!empty($this->get_settings('exclude_authors'))) {
        $query_args['author__not_in'] = explode(',', $this->get_settings('exclude_authors'));
      }

      // posts
      if (!empty($this->get_settings('exclude_posts'))) {
        $postIDs = array_map('intval', $this->get_settings('exclude_posts'));

        $query_args['post__not_in'] = $postIDs;
      }
    }

    if ('post' == $post_type) {
      // post formate
      if ($this->get_settings('post_format') && is_array($this->get_settings('post_format'))) {
        $query_args['tax_query'][] = [
          'taxonomy' => 'post_format',
          'field'    => 'slug',
          'terms'    => $this->get_settings('post_format'),
        ];
      }
    }

    return $query_args;
  }

  // get query
  public function get_query($post_type = null, $taxonomy = null) {
    global $wp_query;

    // Check custom post type archive
    if ('archive' === $this->get_settings('query_type') && !\Elementor\Plugin::$instance->editor->is_edit_mode() && is_tax()) {

      if ($post_type != 'post') {
        $query_object = get_queried_object();
        $tax_query    = [];
        if (isset($query_object->taxonomy) && isset($query_object->term_id)) {
          $tax_query = [
            [
              'taxonomy' => $query_object->taxonomy,
              'field'    => 'term_id',
              'terms'    => $query_object->term_id,
            ],
          ];
        }
        // Create a new WP_Query instance
        $GLOBALS['wp_query'] = new \WP_Query([
          'post_type' => $post_type,
          'tax_query' => $tax_query,
        ]);

        return $GLOBALS['wp_query'];
      }
    }

    if ('archive' === $this->get_settings('query_type') && !\Elementor\Plugin::$instance->editor->is_edit_mode() && ($wp_query->is_archive || $wp_query->is_search)) {
      return $this->query = $wp_query;
    } else {
      return $this->query = new \WP_Query($this->query_arg($post_type, $taxonomy));
    }
  }
}
