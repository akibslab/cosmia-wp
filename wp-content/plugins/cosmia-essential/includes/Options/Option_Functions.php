<?php

/**
 * Option Helper Functions
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit;
}

if (! function_exists('tjn_option')) {

  /**
   * Get a theme option value.
   *
   * @param string $id       Option key.
   * @param mixed  $fallback Fallback value if option not found.
   * @param string $param    Optional sub-key for array options.
   * @return mixed
   */
  function tjn_option(string $id, mixed $fallback = false, ?string $param = null): mixed {
    global $cosmia_options;

    // Ensure $cosmia_options is loaded
    if (! isset($cosmia_options) || empty($cosmia_options)) {
      $cosmia_options = get_option('cosmia_options');
    }

    // Check if option exists
    if (isset($cosmia_options[$id])) {
      if ($param && isset($cosmia_options[$id][$param])) {
        return $cosmia_options[$id][$param];
      }
      return $cosmia_options[$id];
    }

    return $fallback;
  }
}
