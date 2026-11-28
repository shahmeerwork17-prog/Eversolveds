<?php
/**
 * EverSolveds Theme Functions and Setup
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EVERSOLVEDS_VERSION', '2.0.0' );

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/data-registry.php';
require_once get_template_directory() . '/inc/custom-post-types.php';
require_once get_template_directory() . '/inc/seo-helpers.php';
require_once get_template_directory() . '/inc/theme-settings.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/starter-content.php';
require_once get_template_directory() . '/inc/form-handler.php';

/**
 * Configure theme supports and navigation menus.
 */
function eversolveds_theme_setup() {
	load_theme_textdomain( 'eversolveds', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 380,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'eversolveds' ),
		)
	);
}
add_action( 'after_setup_theme', 'eversolveds_theme_setup' );

/**
 * Enqueue Google Fonts (Playfair Display + Plus Jakarta Sans), Theme CSS, and JS.
 */
function eversolveds_enqueue_assets() {
	wp_enqueue_style(
		'eversolveds-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'eversolveds-style',
		get_stylesheet_uri(),
		array(),
		EVERSOLVEDS_VERSION
	);

	wp_enqueue_style(
		'eversolveds-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array( 'eversolveds-style' ),
		EVERSOLVEDS_VERSION
	);

	wp_enqueue_script(
		'eversolveds-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		EVERSOLVEDS_VERSION,
		true
	);

	wp_localize_script(
		'eversolveds-theme',
		'everSolvedsData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'es_ajax_nonce' ),
		)
	);

	if ( is_page_template( 'page-tools.php' ) || is_page( 'tools' ) ) {
		wp_enqueue_script(
			'eversolveds-calculators',
			get_template_directory_uri() . '/assets/js/calculators.js',
			array( 'eversolveds-theme' ),
			EVERSOLVEDS_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'eversolveds_enqueue_assets' );

/**
 * Provision pages, CPT records, and navigation upon theme activation.
 */
function eversolveds_on_activate() {
	eversolveds_provision_starter_content( false );
}
add_action( 'after_switch_theme', 'eversolveds_on_activate' );

/**
 * Fallback safety check in WP Admin if after_switch_theme did not run.
 */
function eversolveds_maybe_provision_on_admin_init() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! get_option( 'eversolveds_starter_v2_provisioned' ) ) {
		eversolveds_provision_starter_content( false );
	}
}
add_action( 'admin_init', 'eversolveds_maybe_provision_on_admin_init' );

/**
 * Custom excerpt length and clean ellipsis.
 */
add_filter(
	'excerpt_length',
	function () {
		return 22;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '...';
	}
);
