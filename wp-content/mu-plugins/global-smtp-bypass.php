<?php

/**
 * Plugin Name: Centralized Demo Mail Fix
 * Description: Forces subdomains to inherit main site mail logic without configuration panels.
 */

add_action('phpmailer_init', 'bypass_hostinger_subdomain_block');
function bypass_hostinger_subdomain_block($phpmailer) {
  $phpmailer->isSMTP();
  $phpmailer->Host       = 'smtp.titan.email'; // Host for Titan Email
  $phpmailer->SMTPAuth   = true;
  $phpmailer->Port       = 465; // Use 465 for SSL or 587 for TLS
  $phpmailer->Username   = 'no-reply@themejunction.net'; // Your main domain email
  $phpmailer->Password   = 'Tj@2019_26';   // Your email password
  $phpmailer->SMTPSecure = 'ssl'; // Use 'tls' if using port 587
  $phpmailer->From       = 'no-reply@themejunction.net';
  $phpmailer->FromName   = 'Theme Junction Demo Preview';
}
