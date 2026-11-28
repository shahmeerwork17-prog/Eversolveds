<?php
/**
 * Shared Section 19: Bottom CTA Gradient Banner + Global Headquarters Map Card
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$es_settings = eversolveds_get_settings();
?>
<section class="es-section">
	<div class="es-container">
		<!-- Gradient CTA Banner -->
		<div class="es-bottom-cta es-reveal">
			<h2>Ready to Grow Your AI Power?</h2>
			<p>Join the 2000+ brands that have already transformed their digital presence with EverSolveds. Let&#039;s build your future today.</p>
			<div class="es-bottom-cta-btns">
				<a href="<?php echo esc_url( eversolveds_page_url( 'contact' ) ); ?>" class="es-btn es-btn-white es-btn-pill es-btn-lg">
					Start Your Project Now
				</a>
				<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">
					Book Free Consultation
				</a>
			</div>
			<div class="es-trust-note">Trusted by 10,000+ customers globally</div>
		</div>

		<!-- Global Headquarters Map Card -->
		<div class="es-map-card es-reveal">
			<div class="es-map-head">
				<div>
					<h3>Our Global Headquarters</h3>
					<p><?php echo esc_html( $es_settings['contact_address'] ); ?></p>
				</div>
				<span class="es-map-pill">
					<?php echo eversolveds_icon( 'globe', 'es-icon-xs' ); ?>
					Serving Clients in 50+ Countries
				</span>
			</div>
			<div class="es-map-embed">
				<iframe
					title="EverSolveds Global Headquarters Map"
					src="https://maps.google.com/maps?q=Islamabad%2C%20Pakistan&amp;t=&amp;z=12&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					allowfullscreen>
				</iframe>
			</div>
		</div>
	</div>
</section>
