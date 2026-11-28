<?php
/**
 * 404 Not Found Template
 *
 * @package EverSolveds
 */

get_header();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center es-container-narrow">
			<span class="es-eyebrow-dark">404 ERROR</span>
			<h1 class="es-section-title es-text-white">Page <span class="es-text-lavender">Not Found</span></h1>
			<p class="es-section-sub es-text-muted-dark" style="margin-bottom:28px;">
				The page you requested could not be found. Explore our AI-driven services, free growth tools, or architecture sitemap below.
			</p>
			<div class="es-hero-btns" style="justify-content:center;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">Return Home</a>
				<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>" class="es-btn es-btn-outline-dark es-btn-pill es-btn-lg">Explore Services</a>
				<a href="<?php echo esc_url( eversolveds_page_url( 'sitemap' ) ); ?>" class="es-btn es-btn-outline-dark es-btn-pill es-btn-lg">View Sitemap</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
