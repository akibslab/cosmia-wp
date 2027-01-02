<?php

/**
 * Theme Stylesheet Options
 * Refer to Theme Options
 *
 * @package Cosmia_Essential
 */

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

if (!function_exists('tjn_custom_styling')) {
  function tjn_custom_styling() {

    $siteWidth    = '';
    $tjnSiteWidth = tjn_option('tjn_site_width', '1350px');

    // var_dump($tjnSiteWidth);

    if (!empty($tjnSiteWidth)) {
      $siteWidth = "
          .container,
          .container-lg,
          .container-md,
          .container-sm,
          .container-xl,
          .container-xxl {
              max-width: {$tjnSiteWidth};
          }";
    }

    /*------------------------------------Typography-----------------------------------*/
    $bodyTypo       = tjn_option('tjn_typo_body');
    $bodyFontFamily = !empty($bodyTypo['font-family']) ? $bodyTypo['font-family'] : "'Instrument Sans', sans-serif";
    $bodyFontSize   = !empty($bodyTypo['font-size']) ? $bodyTypo['font-size'] : '16px';
    $bodyFontWeight = !empty($bodyTypo['font-weight']) ? $bodyTypo['font-weight'] : '400';
    $bodyLineHeight = !empty($bodyTypo['line-height']) ? $bodyTypo['line-height'] : '1.6';

    $headingTypo       = tjn_option('tjn_typo_heading');
    $headingFontFamily = !empty($headingTypo['font-family']) ? $headingTypo['font-family'] : "'Prata', serif";
    $headingFontWeight = !empty($headingTypo['font-weight']) ? $headingTypo['font-weight'] : '400';

    $tjnTypography = "
      body {
        font-family: {$bodyFontFamily};
        font-size: {$bodyFontSize};
        font-weight: {$bodyFontWeight};
        line-height: {$bodyLineHeight};
      }

      h1, h2, h3, h4, h5, h6 {
        font-family: {$headingFontFamily};
        font-weight: {$headingFontWeight};
      }
    ";
    /*------------------------------------ End Typography -----------------------------------*/

    /*------------------------------------ Styling -----------------------------------*/
    $bodyBgColor      = tjn_option('tjn_body_bg_color', '#f8f5f0');
    $bodyTextColor    = !empty(tjn_option('tjn_body_text_color')) ? tjn_option('tjn_body_text_color') : '#4a403d';
    $primaryColor     = !empty(tjn_option('tjn_primary_color')) ? tjn_option('tjn_primary_color') : '#c7332b';
    $secondaryColor   = !empty(tjn_option('tjn_secondary_color')) ? tjn_option('tjn_secondary_color') : '#8e2018';
    $commonBlackColor = !empty(tjn_option('tjn_common_black_color')) ? tjn_option('tjn_common_black_color') : '#000000';
    $commonWhiteColor = !empty(tjn_option('tjn_common_white_color')) ? tjn_option('tjn_common_white_color') : '#ffffff';
    $darkBgColor      = !empty(tjn_option('tjn_dark_bg_color')) ? tjn_option('tjn_dark_bg_color') : '#241c1b';
    $lightBgColor     = !empty(tjn_option('tjn_light_bg_color')) ? tjn_option('tjn_light_bg_color') : '#eee9e1';
    $darkBorderColor  = !empty(tjn_option('tjn_dark_border_color')) ? tjn_option('tjn_dark_border_color') : '#ccc8c2';
    $lightBorderColor = !empty(tjn_option('tjn_light_border_color')) ? tjn_option('tjn_light_border_color') : '#4a403d';

    $tjnStyling = "
        :root {
          --tj-color-common-white: {$commonWhiteColor};
          --tj-color-common-black: {$commonBlackColor};
          --tj-color-text-body: {$bodyTextColor};
          --tj-color-theme-primary: {$primaryColor};
          --tj-color-theme-secondary: {$secondaryColor};
          --tj-color-theme-bg-dark: {$darkBgColor};
          --tj-color-theme-bg-light-1: {$lightBgColor};
          --tj-color-border-1: {$darkBorderColor};
          --tj-color-border-2: {$lightBorderColor};
        }
        body {
          background-color: {$bodyBgColor};
        }
      ";

    /*------------------------------------ End Styling -----------------------------------*/

    $tjnCustomCSS = tjn_option('tjn_custom_css');

    wp_add_inline_style(
      'tjn-frontend',
      $siteWidth .
        $tjnTypography .
        $tjnStyling .
        $tjnCustomCSS
    );
  }
}
add_action('wp_enqueue_scripts', 'tjn_custom_styling', 20);
