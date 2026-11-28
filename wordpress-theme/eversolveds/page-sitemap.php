<?php
/**
 * Template Name: Sitemap & Visual Mindmap
 *
 * @package EverSolveds
 */

get_header();

$silos = array(
	array(
		'title' => 'SEO Silo',
		'slug'  => 'seo',
		'color' => '#7E22CE',
		'items' => array(
			array( 'slug' => 'seo-services', 'label' => 'SEO Services' ),
			array( 'slug' => 'ai-seo', 'label' => 'AI SEO' ),
			array( 'slug' => 'llm-seo', 'label' => 'LLM SEO' ),
			array( 'slug' => 'agency-seo', 'label' => 'Agency SEO' ),
			array( 'slug' => 'enterprise-seo', 'label' => 'Enterprise SEO' ),
			array( 'slug' => 'ecommerce-seo', 'label' => 'E-commerce SEO' ),
			array( 'slug' => 'local-seo', 'label' => 'Local SEO' ),
			array( 'slug' => 'international-seo', 'label' => 'International SEO' ),
			array( 'slug' => 'geo-precision-ads', 'label' => 'Geo-Precision Ads' ),
		),
	),
	array(
		'title' => 'Website Design & Dev Silo',
		'slug'  => 'website-design-development',
		'color' => '#2563EB',
		'items' => array(
			array( 'slug' => 'wordpress', 'label' => 'WordPress' ),
			array( 'slug' => 'shopify', 'label' => 'Shopify' ),
			array( 'slug' => 'custom-react', 'label' => 'Custom React' ),
			array( 'slug' => 'landing-pages', 'label' => 'Landing Pages' ),
		),
	),
	array(
		'title' => 'AI Services Silo',
		'slug'  => 'ai-services',
		'color' => '#DB2777',
		'items' => array(
			array( 'slug' => 'chatbots', 'label' => 'Chatbots' ),
			array( 'slug' => 'customer-support-systems', 'label' => 'Customer Support Systems' ),
			array( 'slug' => 'product-creation-tools', 'label' => 'Product Creation Tools' ),
			array( 'slug' => 'ugc-generation', 'label' => 'UGC Generation' ),
		),
	),
	array(
		'title' => 'Creative Silo',
		'slug'  => 'creative',
		'color' => '#059669',
		'items' => array(
			array( 'slug' => 'video-editing', 'label' => 'Video Editing' ),
			array( 'slug' => 'social-media-content', 'label' => 'Social Media Content' ),
		),
	),
);
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">GOOGLE &amp; AI CRAWLER ARCHITECTURE</span>
			<h1 class="es-section-title es-text-white">Website Sitemap &amp; <span class="es-text-lavender">Visual Mindmap</span></h1>
			<p class="es-section-sub es-text-muted-dark">Complete semantic topic-cluster architecture of EverSolveds — engineered for instant Google indexing, LLM clarity, and effortless human navigation.</p>
			<div style="margin-top:22px;">
				<a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>" target="_blank" rel="noopener noreferrer" class="es-btn es-btn-outline-dark es-btn-pill es-btn-sm">
					<?php echo eversolveds_icon( 'globe', 'es-icon-xs' ); ?> Open XML Sitemap (/wp-sitemap.xml)
				</a>
			</div>
		</div>
	</section>

	<!-- Visual Interactive Mindmap Tree -->
	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-mindmap-wrap">
				<!-- Root Node -->
				<div class="es-mm-root-row">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="es-mm-root-node">
						<span class="es-logo-mark es-logo-mark-sm"><?php echo eversolveds_icon( 'sparkles', 'es-icon-xs' ); ?></span>
						<div>
							<strong>EverSolveds.ai</strong>
							<span>Root Domain • Main Authority Hub</span>
						</div>
					</a>
				</div>
				<div class="es-mm-stem"></div>
				<div class="es-mm-crossbar"></div>

				<!-- 4 Primary Service Silo Branches -->
				<div class="es-mm-branches">
					<?php foreach ( $silos as $silo ) : ?>
						<div class="es-mm-branch">
							<div class="es-mm-branch-stem"></div>
							<a href="<?php echo esc_url( eversolveds_page_url( $silo['slug'] ) ); ?>" class="es-mm-hub-node" style="border-color:<?php echo esc_attr( $silo['color'] ); ?>;">
								<span class="es-mm-dot" style="background:<?php echo esc_attr( $silo['color'] ); ?>;"></span>
								<strong><?php echo esc_html( $silo['title'] ); ?></strong>
							</a>
							<ul class="es-mm-children">
								<?php foreach ( $silo['items'] as $child ) : ?>
									<li>
										<a href="<?php echo esc_url( eversolveds_page_url( $child['slug'] ) ); ?>">
											<?php echo esc_html( $child['label'] ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>

				<!-- Secondary Core, Blog & Legal Nodes -->
				<div class="es-mm-secondary-grid">
					<div class="es-dark-card">
						<span class="es-blog-cat">CORE AGENCY PAGES</span>
						<ul class="es-mm-flat-links">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Home</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> All Services</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'tools' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Tools &amp; 9 Calculators</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'ceo' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> CEO — Asim Naseem</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'about' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> About EverSolveds</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> EverSolveds Insights (Blog)</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'reviews' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Client Reviews</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'contact' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Contact Us</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Book an Appointment</a></li>
						</ul>
					</div>
					<div class="es-dark-card">
						<span class="es-blog-cat">LEGAL &amp; CRAWLER ENDPOINTS</span>
						<ul class="es-mm-flat-links">
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'privacy-policy' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Privacy Policy</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'terms-of-service' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Terms of Service</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'cookie-policy' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Cookie Policy</a></li>
							<li><a href="<?php echo esc_url( eversolveds_page_url( 'disclaimer' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> Disclaimer</a></li>
							<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>"><?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?> WordPress XML Sitemap</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
