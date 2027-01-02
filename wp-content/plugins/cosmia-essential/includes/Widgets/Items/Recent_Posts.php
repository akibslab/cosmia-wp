<?php

/**
 * Recent Posts
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Widgets\Items;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

use WP_Widget;

/**
 * Recent_Posts class.
 */
class Recent_Posts extends WP_Widget {

  /**
   * Constructor.
   */
  public function __construct() {
    $widget_opt = [
      'classname'   => 'tjn_recent-posts',
      'description' => esc_html__('Displays recent posts with thumbnail.', 'cosmia-essential'),
    ];
    parent::__construct('tjn_recent_posts', esc_html__('TJN Recent Posts', 'cosmia-essential'), $widget_opt);
  }

  /**
   * Frontend output
   */
  public function widget($args, $instance) {

    $title           = $instance['title'] ?? esc_html__('Recent Posts', 'cosmia-essential');
    $number          = !empty($instance['number']) ? (int) $instance['number'] : 3;
    $order           = !empty($instance['posts_order']) ? $instance['posts_order'] : 'DESC';
    $skip_current    = !empty($instance['skip_current']);
    $current_post_id = get_the_ID();

    echo $args['before_widget'];

    if (!empty($title)) {
      echo $args['before_title'] . esc_html($title) . $args['after_title'];
    }

    $args_query = [
      'post_type'      => 'post',
      'post_status'    => 'publish',
      'posts_per_page' => $number,
      'order'          => $order,
      'orderby'        => 'date',
    ];

    if ($skip_current && is_singular('post')) {
      $args_query['post__not_in'] = [$current_post_id];
    }

    $query = new \WP_Query($args_query);

    if ($query->have_posts()) {
      echo '<ul class="tjn_recent_posts">';

      while ($query->have_posts()) {
        $query->the_post();

        echo '<li class="post">';

        if (has_post_thumbnail()) {
          echo '<div class="thumb">';
          echo '<a href="' . esc_url(get_permalink()) . '">';
          the_post_thumbnail('thumbnail');
          echo '</a>';
          echo '</div>';
        }

        echo '<div class="post_content">';

        echo '<span class="meta"><i class="tjni-calendar"></i>' . esc_html(get_the_date()) . '</span>';

        echo '<h3 class="post_title"><a href="' . esc_url(get_permalink()) . '">';
        echo esc_html(get_the_title());
        echo '</a></h3>';

        echo '</div>';

        echo '</li>';
      }

      echo '</ul>';
      wp_reset_postdata();
    }

    echo $args['after_widget'];
  }

  /**
   * Backend form
   */
  public function form($instance) {

    $title  = $instance['title'] ?? esc_html__('Recent Posts', 'cosmia-essential');
    $number = $instance['number'] ?? 3;
    $order  = $instance['posts_order'] ?? 'DESC';
?>
    <p>
      <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
        <?php esc_html_e('Title:', 'cosmia-essential'); ?>
      </label>
      <input class="widefat"
        id="<?php echo esc_attr($this->get_field_id('title')); ?>"
        name="<?php echo esc_attr($this->get_field_name('title')); ?>"
        type="text"
        value="<?php echo esc_attr($title); ?>">
    </p>

    <p>
      <label for="<?php echo esc_attr($this->get_field_id('number')); ?>">
        <?php esc_html_e('Number of posts:', 'cosmia-essential'); ?>
      </label>
      <input class="widefat"
        id="<?php echo esc_attr($this->get_field_id('number')); ?>"
        name="<?php echo esc_attr($this->get_field_name('number')); ?>"
        type="number"
        step="1"
        min="1"
        value="<?php echo esc_attr($number); ?>">
    </p>

    <p>
      <label for="<?php echo esc_attr($this->get_field_id('posts_order')); ?>">
        <?php esc_html_e('Posts Order', 'cosmia-essential') ?>
      </label>
      <select class="widefat"
        name="<?php echo esc_attr($this->get_field_name('posts_order')); ?>"
        id="<?php echo esc_attr($this->get_field_id('posts_order')); ?>">
        <option value="" disabled="disabled">
          <?php esc_html_e('Select Post Order', 'cosmia-essential'); ?>
        </option>
        <option value="ASC" <?php if ($order === 'ASC') {
                              echo 'selected="selected"';
                            } ?>><?php esc_html_e('ASC', 'cosmia-essential'); ?></option>
        <option value="DESC" <?php if ($order === 'DESC') {
                                echo 'selected="selected"';
                              } ?>><?php esc_html_e('DESC', 'cosmia-essential'); ?></option>
      </select>
    </p>

    <p>
      <input class="checkbox"
        type="checkbox"
        <?php checked(!empty($instance['skip_current']), true); ?>
        id="<?php echo esc_attr($this->get_field_id('skip_current')); ?>"
        name="<?php echo esc_attr($this->get_field_name('skip_current')); ?>" />

      <label for="<?php echo esc_attr($this->get_field_id('skip_current')); ?>">
        <?php esc_html_e('Skip Current Post', 'cosmia-essential'); ?>
      </label>
    </p>
<?php
  }

  /**
   * Save settings
   */
  public function update($new_instance, $old_instance) {

    return [
      'title'        => sanitize_text_field($new_instance['title']),
      'number'       => absint($new_instance['number']),
      'posts_order'  => in_array($new_instance['posts_order'], ['ASC', 'DESC'], true)
        ? $new_instance['posts_order']
        : 'DESC',
      'skip_current' => !empty($new_instance['skip_current']) ? 1 : 0,
    ];
  }
}
