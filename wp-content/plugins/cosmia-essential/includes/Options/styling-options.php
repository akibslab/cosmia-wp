<?php

/**
 * Theme Stylesheet Options
 * Refer to Theme Options
 *
 * @package Cosmia_Essential
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

if (!function_exists('tjn_custom_styling')) {
  function tjn_custom_styling() {

    $siteWidth = '';
    $tjnSiteWidth = tjn_option('tjn_site_width', '1350px');

    // var_dump($tjnSiteWidth);

    if (! empty($tjnSiteWidth)) {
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
    $bodyTypo = tjn_option('tjn_typo_body');
    $bodyFontFamily = !empty($bodyTypo['font-family']) ? $bodyTypo['font-family'] : "'Urbanist', sans-serif";
    $bodyFontSize = !empty($bodyTypo['font-size']) ? $bodyTypo['font-size'] : '16px';
    $bodyFontWeight = !empty($bodyTypo['font-weight']) ? $bodyTypo['font-weight'] : '400';
    $bodyLineHeight = !empty($bodyTypo['line-height']) ? $bodyTypo['line-height'] : '1.6';

    $headingTypo = tjn_option('tjn_typo_heading');
    $headingFontFamily = !empty($headingTypo['font-family']) ? $headingTypo['font-family'] : "'Urbanist', sans-serif";
    $headingFontWeight = !empty($headingTypo['font-weight']) ? $headingTypo['font-weight'] : '700';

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
    $bodyBgColor = tjn_option('tjn_body_bg_color', '#ffffff');
    $bodyTextColor = !empty(tjn_option('tjn_body_text_color')) ? tjn_option('tjn_body_text_color') : '#7e7e7a';
    $primaryColor = !empty(tjn_option('tjn_primary_color')) ? tjn_option('tjn_primary_color') : '#fbd819';
    $secondaryColor = !empty(tjn_option('tjn_secondary_color')) ? tjn_option('tjn_secondary_color') : '#063d2f';
    $commonBlackColor = !empty(tjn_option('tjn_common_black_color')) ? tjn_option('tjn_common_black_color') : '#000000';
    $commonWhiteColor = !empty(tjn_option('tjn_common_white_color')) ? tjn_option('tjn_common_white_color') : '#ffffff';
    $darkBgColor = !empty(tjn_option('tjn_dark_bg_color')) ? tjn_option('tjn_dark_bg_color') : '#063d2f';
    $lightBgColor = !empty(tjn_option('tjn_light_bg_color')) ? tjn_option('tjn_light_bg_color') : '#f5f5f5';
    $darkBorderColor = !empty(tjn_option('tjn_dark_border_color')) ? tjn_option('tjn_dark_border_color') : 'rgba(6, 61, 47, 0.15)';
    $lightBorderColor = !empty(tjn_option('tjn_light_border_color')) ? tjn_option('tjn_light_border_color') : 'rgba(255, 255, 255, 0.15)';

    $tjnStyling = "
        :root {
          --tjn-color-common-white: {$commonWhiteColor};
          --tjn-color-common-black: {$commonBlackColor};
          --tjn-color-text-body: {$bodyTextColor};
          --tjn-color-theme-primary: {$primaryColor};
          --tjn-color-theme-secondary: {$secondaryColor};
          --tjn-color-theme-bg-primary: {$darkBgColor};
          --tjn-color-theme-bg-secondary: {$lightBgColor};
          --tjn-color-border-1: {$darkBorderColor};
          --tjn-color-border-2: {$lightBorderColor};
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
