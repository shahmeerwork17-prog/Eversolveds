<?php
/**
 * Starter Content Provisioner — Creates All 34+ EverSolveds.com Pages, Services, Reviews, Case Studies, and Blog Posts
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create a published page if its slug does not already exist, assigning the template.
 */
function eversolveds_ensure_page( $slug, $title, $template = '', $content = '' ) {
	$existing = get_page_by_path( $slug );
	if ( $existing instanceof WP_Post ) {
		if ( 'publish' !== $existing->post_status ) {
			$update_args = array(
				'ID'          => $existing->ID,
				'post_status' => 'publish',
			);
			if ( $content && 'privacy-policy' === $slug ) {
				$update_args['post_content'] = $content;
			}
			wp_update_post( $update_args );
		}
		if ( $template ) {
			update_post_meta( $existing->ID, '_wp_page_template', $template );
		}
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);

	if ( ! is_wp_error( $page_id ) && $template ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

/**
 * Provision complete EverSolveds starter content cleanly and idempotently.
 */
function eversolveds_provision_starter_content( $force = false ) {
	if ( ! $force && get_option( 'eversolveds_starter_v2_provisioned' ) ) {
		return;
	}

	// 1. Core Agency Pages (matching eversolveds.com 1:1)
	$home_id = eversolveds_ensure_page( 'home', 'Home', '' );
	eversolveds_ensure_page( 'services', 'Services', 'page-services.php' );
	eversolveds_ensure_page( 'tools', 'Tools', 'page-tools.php' );
	eversolveds_ensure_page( 'ceo', 'CEO', 'page-ceo.php' );
	eversolveds_ensure_page( 'about', 'About', 'page-about.php' );
	$blog_id = eversolveds_ensure_page( 'blog', 'Blog', '' );
	eversolveds_ensure_page( 'reviews', 'Reviews', 'page-reviews.php' );
	eversolveds_ensure_page( 'contact', 'Contact', 'page-contact.php' );
	eversolveds_ensure_page( 'booking', 'Booking', 'page-booking.php' );
	eversolveds_ensure_page( 'sitemap', 'Sitemap & Website Mindmap', 'page-sitemap.php' );

	// Legal Pages referenced in Footer & Sitemap
	eversolveds_ensure_page( 'privacy-policy', 'Privacy Policy', '', '<p>EverSolveds AI Marketing Agency respects your privacy and protects personal and business information collected via strategy bookings, contact inquiries, and newsletter subscriptions. We never sell client data to third parties.</p>' );
	eversolveds_ensure_page( 'terms-of-service', 'Terms of Service', '', '<p>By accessing EverSolveds websites, calculators, or agency consulting services, you agree to abide by applicable intellectual property laws and mutually executed Master Service Agreements.</p>' );
	eversolveds_ensure_page( 'cookie-policy', 'Cookie Policy', '', '<p>EverSolveds uses essential session cookies and privacy-conscious performance analytics to ensure reliable page delivery and responsive interactive marketing tools.</p>' );
	eversolveds_ensure_page( 'disclaimer', 'Disclaimer', '', '<p>Case study projections, calculator estimates, and benchmark growth metrics represent illustrative agency models and historical campaign outcomes. Actual client results depend on industry competition and scope.</p>' );

	// 2. All 23 Service Detail Pages (matching eversolveds.com URL structure 1:1)
	$service_pages = array(
		'seo'                        => 'SEO',
		'seo-services'               => 'SEO Services',
		'ai-seo'                     => 'AI SEO',
		'llm-seo'                    => 'LLM SEO',
		'agency-seo'                 => 'Agency SEO',
		'enterprise-seo'             => 'Enterprise SEO',
		'ecommerce-seo'              => 'E-commerce SEO',
		'local-seo'                  => 'Local SEO',
		'international-seo'          => 'International SEO',
		'website-design-development' => 'Website Design & Development',
		'wordpress'                  => 'WordPress',
		'shopify'                    => 'Shopify',
		'custom-react'               => 'Custom React',
		'landing-pages'              => 'Landing Pages',
		'ai-services'                => 'AI Services',
		'chatbots'                   => 'Chatbots',
		'customer-support-systems'   => 'Customer Support Systems',
		'product-creation-tools'     => 'Product Creation Tools',
		'ugc-generation'             => 'UGC Generation',
		'creative'                   => 'Creative',
		'video-editing'              => 'Video Editing',
		'social-media-content'       => 'Social Media Content',
		'geo-precision-ads'          => 'Geo-Precision Ads',
	);
	foreach ( $service_pages as $slug => $title ) {
		eversolveds_ensure_page( $slug, $title, 'page-service-detail.php' );
	}

	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}
	if ( $blog_id ) {
		update_option( 'page_for_posts', $blog_id );
	}

	// 3. Provision CPT Services
	if ( 0 === (int) wp_count_posts( 'es_service' )->publish ) {
		$order = 1;
		foreach ( eversolveds_get_services_catalog() as $slug => $item ) {
			$sid = wp_insert_post(
				array(
					'post_type'    => 'es_service',
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_name'    => $slug,
					'post_excerpt' => $item['desc'],
					'post_content' => '<p>' . $item['desc'] . '</p>',
					'menu_order'   => $order++,
				)
			);
			if ( ! is_wp_error( $sid ) ) {
				update_post_meta( $sid, '_es_service_eyebrow', $item['eyebrow'] );
				if ( ! empty( $item['benefits'] ) ) {
					update_post_meta( $sid, '_es_service_benefits', implode( "\n", $item['benefits'] ) );
				}
				if ( ! empty( $item['steps'] ) ) {
					update_post_meta( $sid, '_es_service_process', implode( "\n", $item['steps'] ) );
				}
			}
		}
	}

	// 4. Provision CPT Case Studies
	if ( 0 === (int) wp_count_posts( 'es_case_study' )->publish ) {
		$order = 1;
		foreach ( eversolveds_get_case_studies_data() as $cs ) {
			$cid = wp_insert_post(
				array(
					'post_type'    => 'es_case_study',
					'post_status'  => 'publish',
					'post_title'   => $cs['title'],
					'post_content' => '<p>' . $cs['desc'] . '</p>',
					'menu_order'   => $order++,
				)
			);
			if ( ! is_wp_error( $cid ) ) {
				update_post_meta( $cid, '_es_case_k1_val', $cs['pill'] );
				update_post_meta( $cid, '_es_case_k1_label', $cs['sub'] );
				update_post_meta( $cid, '_es_case_summary', $cs['desc'] );
			}
		}
	}

	// 5. Provision CPT Client Reviews
	if ( 0 === (int) wp_count_posts( 'es_review' )->publish ) {
		$order = 1;
		foreach ( eversolveds_get_reviews_data() as $rev ) {
			$rid = wp_insert_post(
				array(
					'post_type'    => 'es_review',
					'post_status'  => 'publish',
					'post_title'   => $rev['name'],
					'post_content' => trim( $rev['quote'], '"' ),
					'menu_order'   => $order++,
				)
			);
			if ( ! is_wp_error( $rid ) ) {
				update_post_meta( $rid, '_es_review_role', $rev['role'] );
				update_post_meta( $rid, '_es_review_rating', '5.0' );
			}
		}
	}

	// 6. Provision Starter Blog Posts
	if ( 0 === (int) wp_count_posts( 'post' )->publish ) {
		foreach ( eversolveds_get_blog_articles() as $art ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'post',
					'post_status'  => 'publish',
					'post_title'   => $art['title'],
					'post_name'    => $art['slug'],
					'post_excerpt' => $art['excerpt'],
					'post_content' => $art['content'],
				)
			);
			if ( ! is_wp_error( $pid ) ) {
				$term = term_exists( $art['category'], 'category' );
				if ( ! $term ) {
					$term = wp_insert_term( $art['category'], 'category' );
				}
				if ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) {
					wp_set_post_categories( $pid, array( (int) $term['term_id'] ) );
				}
			}
		}
	}

	// 7. Primary Navigation Menu
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu_name = 'EverSolveds Primary Menu';
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );
		if ( $menu_id > 0 && ! is_wp_error( $menu_id ) ) {
			$top_links = array(
				'Home'     => eversolveds_page_url( 'home' ),
				'Services' => eversolveds_page_url( 'services' ),
				'Tools'    => eversolveds_page_url( 'tools' ),
				'CEO'      => eversolveds_page_url( 'ceo' ),
				'About'    => eversolveds_page_url( 'about' ),
				'Blog'     => eversolveds_page_url( 'blog' ),
				'Reviews'  => eversolveds_page_url( 'reviews' ),
				'Contact'  => eversolveds_page_url( 'contact' ),
			);
			foreach ( $top_links as $label => $url ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $label,
						'menu-item-url'    => $url,
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
					)
				);
			}
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'eversolveds_starter_v2_provisioned', 1 );
	update_option( 'eversolveds_starter_provisioned', 1 );
}
