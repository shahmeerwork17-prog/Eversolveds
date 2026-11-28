<?php
/**
 * Template Name: CEO Page
 *
 * @package EverSolveds
 */

get_header();

$es_settings = eversolveds_get_settings();
?>

<main id="primary">
	<section class="es-section es-section-dark">
		<div class="es-container es-two-col">
			<div class="es-media-rounded">
				<img src="<?php echo esc_url( eversolveds_get_ceo_photo_url( 'portrait' ) ); ?>" alt="<?php echo esc_attr( $es_settings['ceo_name'] . ' — CEO & Founder of EverSolveds' ); ?>">
			</div>
			<div>
				<span class="es-eyebrow-dark">THE VISIONARY BEHIND EVERSOLVEDS</span>
				<h1 class="es-section-title es-text-white">Asim <span class="es-text-lavender">Naseem</span></h1>
				<p class="es-blog-cat" style="font-size:0.85rem;margin-bottom:18px;"><?php echo esc_html( $es_settings['ceo_title'] ); ?></p>
				<p class="es-section-sub es-text-muted-dark"><?php echo esc_html( $es_settings['ceo_intro'] ); ?></p>
				<blockquote class="es-ceo-quote">“<?php echo esc_html( $es_settings['ceo_quote'] ); ?>”</blockquote>
				<div class="es-dark-card" style="margin-bottom:24px;">
					<span class="es-blog-cat">GLOBAL IMPACT • INDUSTRY LEADER</span>
					<p>Recognized globally for pioneering AI-first marketing strategies and scaling 2000+ businesses.</p>
				</div>
				<div class="es-inseo-stats" style="margin-top:0;">
					<div><strong>8+</strong><span>YEARS EXPERIENCE</span></div>
					<div><strong>2k+</strong><span>CLIENTS HELPED</span></div>
				</div>
				<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">
					Book a Strategy Call
				</a>
			</div>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">A Legacy of <span class="es-text-lavender">Excellence</span></h2>
			</div>
			<div class="es-grid-3">
				<div class="es-dark-card">
					<span class="es-step-num">2016</span>
					<h3>Founded EverSolveds in 2016</h3>
					<p>Launched EverSolveds with a bold vision to fuse data science, search engineering, and creative storytelling.</p>
				</div>
				<div class="es-dark-card">
					<span class="es-step-num">#1</span>
					<h3>Awarded #1 AI Agency 2024</h3>
					<p>Honored as the leading AI-first digital marketing agency with 2000+ platforms engineered worldwide.</p>
				</div>
				<div class="es-dark-card">
					<span class="es-step-num">GEO</span>
					<h3>Pioneered LLM SEO (GEO) Frameworks</h3>
					<p>Built industry-defining methodologies to rank brands inside ChatGPT, Claude, and Google Gemini.</p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
