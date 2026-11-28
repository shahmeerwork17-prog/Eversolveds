<?php
/**
 * Template Name: Booking Page
 *
 * @package EverSolveds
 */

get_header();

$es_settings = eversolveds_get_settings();
?>

<main id="primary">
	<section class="es-section es-section-dark es-booking-page">
		<div class="es-container es-booking-grid">
			<div class="es-dark-card es-form-card">
				<span class="es-eyebrow-dark">STRATEGY SESSION</span>
				<h1 class="es-section-title es-text-white">Book an <span class="es-text-lavender">Appointment</span></h1>
				<p class="es-section-sub es-text-muted-dark" style="margin-bottom:24px;">
					Ready to transform your digital future? Schedule a strategy session with our AI experts at EverSolveds.
				</p>
				<form id="esBookingForm" class="es-form-dark">
					<div class="es-grid-2">
						<label class="es-field">
							<span>Full Name *</span>
							<input type="text" name="full_name" placeholder="John Doe" required>
						</label>
						<label class="es-field">
							<span>Email Address *</span>
							<input type="email" name="email" placeholder="john@example.com" required>
						</label>
					</div>
					<label class="es-field">
						<span>Select Service *</span>
						<select name="service" required>
							<option value="">Choose a service...</option>
							<option value="AI-Powered SEO">AI-Powered SEO</option>
							<option value="LLM SEO">LLM SEO</option>
							<option value="Geo-Precision Ads">Geo-Precision Ads</option>
							<option value="AI Voice Agent">AI Voice Agent</option>
							<option value="Premium Web Design">Premium Web Design</option>
							<option value="Video Editing">Video Editing</option>
						</select>
					</label>
					<div class="es-grid-2">
						<label class="es-field">
							<span>Preferred Date *</span>
							<input type="date" name="preferred_date" required>
						</label>
						<label class="es-field">
							<span>Preferred Time *</span>
							<input type="time" name="preferred_time" required>
						</label>
					</div>
					<label class="es-field">
						<span>Additional Information</span>
						<textarea name="additional_info" rows="3" placeholder="Tell us about your project goals..."></textarea>
					</label>
					<button type="submit" class="es-btn es-btn-red es-btn-pill es-btn-full es-btn-lg">
						Confirm Appointment
					</button>
					<div class="es-form-feedback" id="esBookingFeedback" aria-live="polite"></div>
				</form>
			</div>

			<aside style="display:grid;gap:24px;">
				<div class="es-dark-card es-booking-sidebar">
					<h2>Why Book With Us?</h2>
					<ul class="es-check-benefits">
						<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span>Direct access to AI specialists</span></li>
						<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span>Customized strategy roadmap</span></li>
						<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span>ROI-focused implementation plan</span></li>
						<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span>Full technical audit included</span></li>
					</ul>
				</div>
				<div class="es-dark-card">
					<h3>Need Help?</h3>
					<p>Our team is available 24/7 to answer your questions.</p>
					<a href="mailto:<?php echo esc_attr( $es_settings['support_email'] ); ?>" class="es-link-lavender" style="margin-top:12px;">
						<?php echo esc_html( $es_settings['support_email'] ); ?>
					</a>
				</div>
			</aside>
		</div>
	</section>
</main>

<?php
get_footer();
