<?php
/*
Plugin Name: Seraphinite Accelerator
Plugin URI: http://wordpress.org/plugins/seraphinite-accelerator
Description: Turns on site high speed to be attractive for people and search engines.
Text Domain: seraphinite-accelerator
Domain Path: /languages
Version: 1.6.4
Author: Seraphinite Solutions
Author URI: https://www.s-sols.com
License: GPLv2 or later (if another license is not provided)
Requires PHP: 7.0
Requires at least: 4.5


*/



























include( __DIR__ . '/main.php' );

// #######################################################################

register_activation_hook( __FILE__, 'seraph_accel\\OnActivate' );
register_deactivation_hook( __FILE__, 'seraph_accel\\OnDeactivate' );
//register_uninstall_hook( __FILE__, 'seraph_accel\\OnUninstall' );

// #######################################################################
// #######################################################################
