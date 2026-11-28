<?php
/**
 * Custom Post Types for EverSolveds Theme
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Services, Case Studies, Client Reviews, and Inquiries post types.
 */
function eversolveds_register_cpts() {
	// 1. Services CPT
	register_post_type(
		'es_service',
		array(
			'labels' => array(
				'name'               => __( 'Services', 'eversolveds' ),
				'singular_name'      => __( 'Service', 'eversolveds' ),
				'add_new_item'       => __( 'Add New Service', 'eversolveds' ),
				'edit_item'          => __( 'Edit Service', 'eversolveds' ),
				'all_items'          => __( 'All Services', 'eversolveds' ),
				'view_item'          => __( 'View Service', 'eversolveds' ),
			),
			'public'              => true,
			'has_archive'         => false,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-chart-line',
			'menu_position'       => 20,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'             => array( 'slug' => 'service', 'with_front' => false ),
		)
	);

	// Service Category taxonomy
	register_taxonomy(
		'es_service_group',
		array( 'es_service' ),
		array(
			'labels' => array(
				'name'          => __( 'Service Categories', 'eversolveds' ),
				'singular_name' => __( 'Service Category', 'eversolveds' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'service-category' ),
		)
	);

	// 2. Case Studies CPT
	register_post_type(
		'es_case_study',
		array(
			'labels' => array(
				'name'          => __( 'Case Studies', 'eversolveds' ),
				'singular_name' => __( 'Case Study', 'eversolveds' ),
				'add_new_item'  => __( 'Add New Case Study', 'eversolveds' ),
				'edit_item'     => __( 'Edit Case Study', 'eversolveds' ),
				'all_items'     => __( 'All Case Studies', 'eversolveds' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-analytics',
			'menu_position'=> 21,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'rewrite'      => array( 'slug' => 'case-study', 'with_front' => false ),
		)
	);

	// 3. Client Reviews CPT
	register_post_type(
		'es_review',
		array(
			'labels' => array(
				'name'          => __( 'Client Reviews', 'eversolveds' ),
				'singular_name' => __( 'Client Review', 'eversolveds' ),
				'add_new_item'  => __( 'Add Client Review', 'eversolveds' ),
				'edit_item'     => __( 'Edit Client Review', 'eversolveds' ),
				'all_items'     => __( 'All Client Reviews', 'eversolveds' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-star-filled',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'page-attributes' ),
		)
	);

	// 4. Inquiries (Contact & Strategy Booking Submissions)
	register_post_type(
		'es_inquiry',
		array(
			'labels' => array(
				'name'          => __( 'Inquiries', 'eversolveds' ),
				'singular_name' => __( 'Inquiry', 'eversolveds' ),
				'all_items'     => __( 'All Inquiries', 'eversolveds' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-email-alt',
			'menu_position'=> 23,
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'eversolveds_register_cpts' );
