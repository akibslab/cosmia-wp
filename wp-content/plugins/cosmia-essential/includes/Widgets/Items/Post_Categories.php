<?php

/**
 * Post Categories
 *
 * @package Cosmia_Essential
 */

namespace ThemeJunction\Cosmia\Widgets\Items;

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

use WP_Widget;

/**
 * Post_Categories class.
 */
class Post_Categories extends WP_Widget {
  /**
   * Constructor.
   */
  public function __construct() {
    $widget_opt = [
      'classname'   => 'tjn_post-categories',
      'description' => esc_html__('Displays post category with count.', 'cosmia-essential'),
    ];
    parent::__construct('tjn_post_categories', esc_html__('TJN Post Category', 'cosmia-essential'), $widget_opt);
  }

  /**
   * Frontend output
   */
  public function widget($args, $instance) {

    $title      = $instance['title'] ?? esc_html__('Categories', 'cosmia-essential');
    $number     = !empty($instance['number']) ? (int) $instance['number'] : 5;
    $orderby    = !empty($instance['orderby']) ? $instance['orderby'] : 'name';
    $order      = !empty($instance['order']) ? $instance['order'] : 'ASC';
    $show_count = !empty($instance['show_count']);
    $hide_empty = !empty($instance['hide_empty']);

    echo $args['before_widget'];

    if (!empty($title)) {
      echo $args['before_title'] . esc_html($title) . $args['after_title'];
    }

    $cat_args = [
      'taxonomy'   => 'category',
      'number'     => $number,
      'orderby'    => $orderby,
      'order'      => $order,
      'hide_empty' => $hide_empty,
    ];

    $categories = get_categories($cat_args);

    if (!empty($categories)) {
      echo '<ul class="tjn_category_widget">';

      foreach ($categories as $cat) {

        echo '<li>';

        echo '<a class="category" href="' . esc_url(get_category_link($cat->term_id)) . '">';
        echo '<span class="text">' . esc_html($cat->name) . '</span>';
        if ($show_count) {
          echo '<span class="count">(' . esc_html($cat->count) . ')</span>';
        }
        echo '</a>';

        echo '</li>';
      }

      echo '</ul>';
    } else {
      printf("%s", esc_html__("No categories available", 'cosmia-essential'));
    }

    echo $args['after_widget'];
  }

  /**
   * Backend form
   */
  public function form($instance) {

    $title      = $instance['title'] ?? esc_html__('Categories', 'cosmia-essential');
    $number     = $instance['number'] ?? 5;
    $orderby    = $instance['orderby'] ?? 'name';
    $order      = $instance['order'] ?? 'ASC';
    $show_count = !empty($instance['show_count']);
    $hide_empty = $instance['hide_empty'] ?? 0;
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
        <?php esc_html_e('Number of Item:', 'cosmia-essential'); ?>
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
      <label for="<?php echo esc_attr($this->get_field_id('orderby')); ?>">
        <?php esc_html_e('Order By:', 'cosmia-essential'); ?>
      </label>
      <select class="widefat"
        id="<?php echo esc_attr($this->get_field_id('orderby')); ?>"
        name="<?php echo esc_attr($this->get_field_name('orderby')); ?>">
        <option value="name" <?php if ($orderby == 'name') {
                                echo 'selected="selected"';
                              } ?>><?php echo esc_html__('Name', 'cosmia-essential'); ?></option>
        <option value="term_id" <?php if ($orderby == 'term_id') {
                                  echo 'selected="selected"';
                                } ?>><?php echo esc_html__('ID', 'cosmia-essential'); ?></option>
        <option value="count" <?php if ($orderby == 'count') {
                                echo 'selected="selected"';
                              } ?>><?php echo esc_html__('Count', 'cosmia-essential'); ?></option>
        <option value="include" <?php if ($orderby == 'include') {
                                  echo 'selected="selected"';
                                } ?>><?php echo esc_html__('Include', 'cosmia-essential'); ?></option>
      </select>
    </p>

    <p>
      <label for="<?php echo esc_attr($this->get_field_id('order')); ?>">
        <?php _e('Order:', 'cosmia-essential'); ?>
      </label>
      <select class="widefat"
        id="<?php echo esc_attr($this->get_field_id('order')); ?>"
        name="<?php echo esc_attr($this->get_field_name('order')); ?>">
        <option value=""><?php esc_html_e('Select Order', 'cosmia-essential'); ?></option>
        <option value="ASC" <?php if ($order == 'ASC') {
                              echo 'selected="selected"';
                            } ?>><?php echo esc_html__('Ascending', 'cosmia-essential'); ?></option>
        <option value="DESC" <?php if ($order == 'DESC') {
                                echo 'selected="selected"';
                              } ?>><?php echo esc_html__('Descending', 'cosmia-essential'); ?></option>
      </select>
    </p>

    <p>
      <input type="checkbox"
        <?php checked(!empty($show_count), true); ?>
        id="<?php echo esc_attr($this->get_field_id('show_count')); ?>"
        name="<?php echo esc_attr($this->get_field_name('show_count')); ?>" />

      <label for="<?php echo esc_attr($this->get_field_id('show_count')); ?>">
        <?php esc_html_e('Show Post Count', 'cosmia-essential'); ?>
      </label>
    </p>

    <p>
      <label for="<?php echo esc_attr($this->get_field_id('hide_empty')); ?>">
        <?php _e('Hide Empty:', 'cosmia-essential'); ?>
      </label>
      <input type="checkbox"
        <?php checked($hide_empty, true); ?>
        id="<?php echo esc_attr($this->get_field_id('hide_empty')); ?>"
        name="<?php echo esc_attr($this->get_field_name('hide_empty')); ?>"
        value="1" />
    </p>
<?php
  }

  /**
   * Save settings
   */
  public function update($new_instance, $old_instance) {

    return [
      'title'      => sanitize_text_field($new_instance['title']),
      'number'     => absint($new_instance['number']),
      'orderby'    => in_array($new_instance['orderby'], ['name', 'term_id', 'count', 'include'], true)
        ? $new_instance['orderby']
        : 'name',
      'order'      => in_array($new_instance['order'], ['ASC', 'DESC'], true)
        ? $new_instance['order']
        : 'ASC',
      'show_count' => !empty($new_instance['show_count']) ? 1 : 0,
      'hide_empty' => !empty($new_instance['hide_empty']) ? 1 : 0,
    ];
  }
}
