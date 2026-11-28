<?php
/**
 * Header Template — Sticky Announcement Marquee + Glassmorphic Header + Mobile Drawer (1:1 EverSolveds.com)
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$es_settings = eversolveds_get_settings();
$megamenu    = eversolveds_get_megamenu_columns();
$reviews     = array_slice( eversolveds_get_reviews_data(), 0, 3 );
$is_home_active = is_front_page();
$is_srv_active  = is_page( array( 'services', 'seo', 'seo-services', 'ai-seo', 'llm-seo', 'agency-seo', 'enterprise-seo', 'ecommerce-seo', 'local-seo', 'international-seo', 'website-design-development', 'wordpress', 'shopify', 'custom-react', 'landing-pages', 'ai-services', 'chatbots', 'customer-support-systems', 'product-creation-tools', 'ugc-generation', 'creative', 'video-editing', 'social-media-content', 'geo-precision-ads' ) ) || is_singular( 'es_service' );
$is_blog_active = is_home() || is_single() || is_category() || is_archive();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" href="<?php echo esc_url( eversolveds_img_url( 'eversolveds-logo.png' ) ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'eversolveds' ); ?></a>

<div class="es-sticky-chrome">
	<!-- Announcement Bar Marquee -->
	<div class="es-announcement-bar" role="region" aria-label="Client Highlights">
		<div class="es-marquee-track">
			<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
				<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
					<span class="es-ann-item"><span class="es-ann-stars">★★★★★</span> "EVERSOLVEDS TRANSFORMED OUR SHOPIFY STORE. OUR CONVERSION RATE JUMPED 3.5X" — SARAH JENKINS</span>
					<span class="es-ann-sep">•</span>
					<span class="es-ann-item"><span class="es-ann-stars">★★★★★</span> "THE LLM SEO STRATEGY THEY IMPLEMENTED IS INCREDIBLE. TOP RECOMMENDATION IN CHATGPT" — MICHAEL CHEN</span>
					<span class="es-ann-sep">•</span>
					<span class="es-ann-item"><span class="es-ann-stars">★★★★★</span> "5X BRAND VISIBILITY WITH AI UGC &amp; VIDEO EDITING" — ELENA RODRIGUEZ</span>
					<span class="es-ann-sep">•</span>
				</div>
			<?php endfor; ?>
		</div>
	</div>

	<!-- Glassmorphic Header -->
	<header class="es-header" id="esHeader">
		<div class="es-container es-header-inner">
			<div class="es-brand-wrap">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link es-logo-link" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img src="<?php echo esc_url( eversolveds_get_logo_url() ); ?>" class="custom-logo" alt="EverSolveds AI Marketing Agency">
				</a>
				<span class="es-award-pill"><?php echo esc_html( $es_settings['award_pill'] ); ?></span>
			</div>

			<nav class="es-nav" aria-label="Primary Navigation">
				<ul class="es-nav-list">
					<li>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo $is_home_active ? 'is-active' : ''; ?>">Home</a>
					</li>
					<li class="es-has-dropdown es-has-megamenu">
						<button type="button" class="es-dropdown-trigger <?php echo $is_srv_active ? 'is-active' : ''; ?>" aria-expanded="false" aria-haspopup="true">
							Services
							<?php echo eversolveds_icon( 'chevron-down', 'es-chevron' ); ?>
						</button>
						<div class="es-megamenu" role="menu" aria-hidden="true">
							<div class="es-megamenu-grid">
								<?php foreach ( $megamenu as $col ) : ?>
									<div class="es-mega-col">
										<h4 class="es-mega-title">
											<a href="<?php echo esc_url( eversolveds_page_url( $col['slug'] ) ); ?>"><?php echo esc_html( $col['title'] ); ?></a>
										</h4>
										<ul>
											<?php foreach ( $col['items'] as $item ) : ?>
												<li><a href="<?php echo esc_url( eversolveds_page_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</li>
					<li><a href="<?php echo esc_url( eversolveds_page_url( 'tools' ) ); ?>" class="<?php echo is_page( 'tools' ) ? 'is-active' : ''; ?>">Tools</a></li>
					<li><a href="<?php echo esc_url( eversolveds_page_url( 'ceo' ) ); ?>" class="<?php echo is_page( 'ceo' ) ? 'is-active' : ''; ?>">CEO</a></li>
					<li><a href="<?php echo esc_url( eversolveds_page_url( 'about' ) ); ?>" class="<?php echo is_page( 'about' ) ? 'is-active' : ''; ?>">About</a></li>
					<li><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>" class="<?php echo $is_blog_active ? 'is-active' : ''; ?>">Blog</a></li>
					<li class="es-has-dropdown">
						<button type="button" class="es-dropdown-trigger <?php echo is_page( 'reviews' ) ? 'is-active' : ''; ?>" aria-expanded="false" aria-haspopup="true">
							Reviews
							<?php echo eversolveds_icon( 'chevron-down', 'es-chevron' ); ?>
						</button>
						<div class="es-reviews-dropdown" role="menu" aria-hidden="true">
							<div class="es-dropdown-eyebrow">FEATURED REVIEWS</div>
							<?php foreach ( $reviews as $rev ) : ?>
								<div class="es-mini-review">
									<div class="es-mini-review-head">
										<span class="es-avatar" style="background:<?php echo esc_attr( $rev['color'] ); ?>;" aria-hidden="true"><?php echo esc_html( $rev['initials'] ); ?></span>
										<div>
											<strong><?php echo esc_html( $rev['name'] ); ?></strong>
											<span><?php echo esc_html( str_replace( array( 'CEO @ ', 'Chief Growth Officer @ ', 'Founder @ ' ), '', $rev['role'] ) ); ?></span>
										</div>
										<?php echo eversolveds_stars(); ?>
									</div>
									<p><?php echo esc_html( $rev['short'] ); ?></p>
								</div>
							<?php endforeach; ?>
							<a href="<?php echo esc_url( eversolveds_page_url( 'reviews' ) ); ?>" class="es-btn es-btn-purple es-btn-full es-btn-sm">
								See All Reviews
							</a>
						</div>
					</li>
					<li><a href="<?php echo esc_url( eversolveds_page_url( 'contact' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'is-active' : ''; ?>">Contact</a></li>
				</ul>
			</nav>

			<div class="es-header-actions">
				<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill">
					<?php echo esc_html( $es_settings['hero_cta_label'] ); ?>
				</a>
				<button type="button" class="es-mobile-toggle" id="esMobileToggle" aria-label="Open Menu" aria-expanded="false">
					<?php echo eversolveds_icon( 'menu', 'es-icon-md' ); ?>
				</button>
			</div>
		</div>
	</header>
</div>

<!-- Mobile Drawer -->
<div class="es-mobile-drawer" id="esMobileDrawer" aria-hidden="true">
	<div class="es-mobile-drawer-head">
		<span class="es-logo-text">EverSolveds Ai Marketing Agency</span>
		<button type="button" class="es-mobile-close" id="esMobileClose" aria-label="Close Menu">
			<?php echo eversolveds_icon( 'x', 'es-icon-md' ); ?>
		</button>
	</div>
	<ul class="es-mobile-nav">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
		<li>
			<button type="button" class="es-mobile-services-trigger" id="esMobileServicesToggle" aria-expanded="false">
				<span>Services</span>
				<?php echo eversolveds_icon( 'chevron-down', 'es-chevron' ); ?>
			</button>
			<div class="es-mobile-services-panel" id="esMobileServicesPanel" hidden>
				<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>" class="es-card-link">
					All Services Overview
					<?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
				</a>
				<?php foreach ( $megamenu as $col ) : ?>
					<div>
						<a href="<?php echo esc_url( eversolveds_page_url( $col['slug'] ) ); ?>" class="es-mobile-silo-title"><?php echo esc_html( $col['title'] ); ?></a>
						<ul class="es-mobile-silo-list">
							<?php foreach ( $col['items'] as $item ) : ?>
								<li><a href="<?php echo esc_url( eversolveds_page_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'tools' ) ); ?>">Tools &amp; Calculators</a></li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'ceo' ) ); ?>">CEO</a></li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'about' ) ); ?>">About</a></li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>">Blog</a></li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'reviews' ) ); ?>">Reviews</a></li>
		<li><a href="<?php echo esc_url( eversolveds_page_url( 'contact' ) ); ?>">Contact</a></li>
	</ul>
	<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">
		<?php echo esc_html( $es_settings['hero_cta_label'] ); ?>
	</a>
</div>
