<?php
/**
 * Template Name: Services Page
 *
 * @package EverSolveds
 */

get_header();

$megamenu     = eversolveds_get_megamenu_columns();
$capabilities = eversolveds_get_core_capabilities();
$adv_services = eversolveds_get_advanced_ai_services();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">FULL-STACK AI GROWTH</span>
			<h1 class="es-section-title es-text-white">Our Elite <span class="es-text-lavender">Services</span></h1>
			<p class="es-section-sub es-text-muted-dark">From AI SEO &amp; LLM Optimization to Custom Web Engineering, Paid Media, AI Voice Agents, and Creative Production.</p>
		</div>
	</section>

	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-grid-2">
				<?php foreach ( $megamenu as $col ) : ?>
					<div class="es-card">
						<span class="es-eyebrow-pill"><?php echo esc_html( $col['title'] ); ?></span>
						<ul class="es-service-checklist">
							<?php foreach ( $col['items'] as $item ) : ?>
								<li id="<?php echo esc_attr( sanitize_title( $item['label'] ) ); ?>">
									<?php echo eversolveds_icon( 'check-circle', 'es-icon-sm' ); ?>
									<a href="<?php echo esc_url( eversolveds_page_url( $item['slug'] ) ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-section-head-split">
				<div>
					<h2 class="es-section-title">Core Capabilities</h2>
					<p class="es-section-sub">Our elite services are designed to outperform traditional marketing at every level.</p>
				</div>
				<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-link-arrow">
					Book Strategy Session
					<?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
				</a>
			</div>
			<div class="es-grid-3">
				<?php foreach ( $capabilities as $cap ) : ?>
					<article class="es-card es-cap-card es-reveal" id="<?php echo esc_attr( $cap['anchor'] ); ?>">
						<div class="es-icon-box"><?php echo eversolveds_icon( $cap['icon'], 'es-icon' ); ?></div>
						<h3><?php echo esc_html( $cap['title'] ); ?></h3>
						<p><?php echo esc_html( $cap['desc'] ); ?></p>
						<a href="<?php echo esc_url( eversolveds_page_url( $cap['slug'] ) ); ?>" class="es-card-link">
							View Details
							<?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="es-section">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title">Advanced <span class="es-text-purple">AI Services</span></h2>
				<p class="es-section-sub">Harness the power of next-gen AI to automate and scale your business operations.</p>
			</div>
			<div class="es-grid-4">
				<?php foreach ( $adv_services as $adv ) : ?>
					<div class="es-card es-reveal">
						<div class="es-icon-box"><?php echo eversolveds_icon( $adv['icon'], 'es-icon' ); ?></div>
						<h3><?php echo esc_html( $adv['title'] ); ?></h3>
						<p><?php echo esc_html( $adv['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/bottom-cta' ); ?>
</main>

<?php
get_footer();
