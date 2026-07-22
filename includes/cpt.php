<?php
/**
 * Registers the "Testimonial" custom post type and its meta fields.
 *
 * @package Diksha_Testimonial_Plugin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Testimonial custom post type.
 */
function dtp_register_testimonial_cpt() {
	$labels = array(
		'name'          => __( 'Testimonials', 'diksha-testimonials' ),
		'singular_name' => __( 'Testimonial', 'diksha-testimonials' ),
		'add_new_item'  => __( 'Add New Testimonial', 'diksha-testimonials' ),
		'edit_item'     => __( 'Edit Testimonial', 'diksha-testimonials' ),
		'all_items'     => __( 'Testimonials', 'diksha-testimonials' ),
		'search_items'  => __( 'Search Testimonials', 'diksha-testimonials' ),
		'not_found'     => __( 'No testimonials found', 'diksha-testimonials' ),
		'menu_name'     => __( 'Testimonials', 'diksha-testimonials' ),
	);

	register_post_type( 'dtp_testimonial', array(
		'labels'       => $labels,
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'show_in_rest' => true, // Required so the Gutenberg block can query it via REST.
		'menu_icon'    => 'dashicons-format-quote',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
	) );
}
add_action( 'init', 'dtp_register_testimonial_cpt' );

/**
 * Register meta fields: client name, role/company, star rating.
 */
function dtp_register_testimonial_meta() {
	register_post_meta( 'dtp_testimonial', 'dtp_client_name', array(
		'type'         => 'string',
		'single'       => true,
		'show_in_rest' => true,
	) );

	register_post_meta( 'dtp_testimonial', 'dtp_client_role', array(
		'type'         => 'string',
		'single'       => true,
		'show_in_rest' => true,
	) );

	register_post_meta( 'dtp_testimonial', 'dtp_rating', array(
		'type'         => 'integer',
		'single'       => true,
		'default'      => 5,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'dtp_register_testimonial_meta' );
