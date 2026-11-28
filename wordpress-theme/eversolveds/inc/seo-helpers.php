<?php
/**
 * Helper functions for URLs, Logos, Images, Reading Time, and SEO Metadata
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the URL of the original EverSolveds brand logo.
 */
function eversolveds_get_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		$image = wp_get_attachment_image_src( $custom_logo_id, 'full' );
		if ( ! empty( $image[0] ) ) {
			return esc_url( $image[0] );
		}
	}

	$settings = eversolveds_get_settings();
	if ( ! empty( $settings['logo_url'] ) ) {
		return esc_url( $settings['logo_url'] );
	}

	return esc_url( get_template_directory_uri() . '/assets/images/eversolveds-logo.png' );
}

/**
 * Return a bundled theme image URL.
 */
function eversolveds_img_url( $filename ) {
	return esc_url( get_template_directory_uri() . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Return the CEO photograph URL (defaults to bundled Asim Naseem assets).
 */
function eversolveds_get_ceo_photo_url( $variant = 'hero' ) {
	$settings = eversolveds_get_settings();
	if ( 'portrait' === $variant && ! empty( $settings['ceo_photo_url'] ) ) {
		return esc_url( $settings['ceo_photo_url'] );
	}
	if ( 'hero' === $variant && ! empty( $settings['hero_photo_url'] ) ) {
		return esc_url( $settings['hero_photo_url'] );
	}

	$file = ( 'hero' === $variant ) ? 'ceo-asim-hero.jpg' : 'ceo-asim-portrait.png';
	return esc_url( get_template_directory_uri() . '/assets/images/' . $file );
}

/**
 * Compute reading time in minutes for a post.
 */
function eversolveds_reading_time( $post_id = null ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return '3 min read';
	}
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$mins  = max( 1, (int) ceil( $words / 210 ) );
	return sprintf( _n( '%d min read', '%d min read', $mins, 'eversolveds' ), $mins );
}

/**
 * Find permalink for a page by slug, falling back cleanly to home_url.
 */
function eversolveds_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Output meta description and OpenGraph tags in wp_head when no SEO plugin handles it.
 */
function eversolveds_output_seo_meta() {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	$desc = get_bloginfo( 'description' );
	if ( is_singular() ) {
		$excerpt = get_the_excerpt();
		if ( ! empty( $excerpt ) ) {
			$desc = wp_strip_all_tags( $excerpt );
		}
	}
	$desc = wp_trim_words( $desc ? $desc : "EverSolveds — The world's premier AI-first growth agency engineering high-converting digital platforms, LLM SEO dominance, and intelligent automation.", 28, '...' );
	?>
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:type" content="<?php echo is_single() ? 'article' : 'website'; ?>">
	<?php
}
add_action( 'wp_head', 'eversolveds_output_seo_meta', 5 );
