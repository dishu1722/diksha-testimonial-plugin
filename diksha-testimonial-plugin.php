<?php
/**
 * Plugin Name: Diksha Testimonial Manager
 * Plugin URI: https://github.com/dishu1722
 * Description: A small custom plugin that adds a Testimonials post type and a native Gutenberg block to display them. Built from scratch to demonstrate plugin + block development skills.
 * Version: 1.0.0
 * Author: Diksha Sharma
 * Author URI: https://github.com/dishu1722
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: diksha-testimonials
 *
 * @package Diksha_Testimonial_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'DTP_VERSION', '1.0.0' );
define( 'DTP_PATH', plugin_dir_path( __FILE__ ) );
define( 'DTP_URL', plugin_dir_url( __FILE__ ) );

require_once DTP_PATH . 'includes/cpt.php';
require_once DTP_PATH . 'includes/block.php';

/**
 * Activation hook: flush rewrite rules so the CPT's archive works immediately.
 */
function dtp_activate() {
	dtp_register_testimonial_cpt();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'dtp_activate' );

/**
 * Deactivation hook: clean up rewrite rules.
 */
function dtp_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'dtp_deactivate' );
