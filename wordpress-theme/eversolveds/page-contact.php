<?php
/**
 * Template Name: Contact Page
 *
 * @package EverSolveds
 */

get_header();

$es_settings = eversolveds_get_settings();
$phone_clean = preg_replace( '/\s+/', '', $es_settings['contact_phone'] );
?>

<main id="primary">
	<section class="es-section es-section-dark es-contact-page">
		<div class="es-container es-two-col">
			<div>
				<span class="es-eyebrow-dark">CONTACT OUR EXPERTS</span>
				<h1 class="es-section-title es-text-white">
					Let&#039;s Build the <span class="es-text-lavender">Future Together</span>
				</h1>
				<p class="es-section-sub es-text-muted-dark">
					Ready to scale your brand with AI? Our team of experts is ready to craft a custom strategy for your business. Whether you&#039;re looking for AI SEO, custom automation, or a premium digital presence, we&#039;ve got you covered.
				</p>
				<div class="es-contact-cards">
					<div class="es-dark-card es-contact-info-card">
						<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'mail', 'es-icon-md' ); ?></span>
						<div>
							<small>EMAIL US</small>
							<a href="mailto:<?php echo esc_attr( $es_settings['contact_email'] ); ?>"><?php echo esc_html( $es_settings['contact_email'] ); ?></a>
						</div>
					</div>
					<div class="es-dark-card es-contact-info-card">
						<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'phone', 'es-icon-md' ); ?></span>
						<div>
							<small>CALL US</small>
							<a href="tel:<?php echo esc_attr( $phone_clean ); ?>"><?php echo esc_html( $es_settings['contact_phone'] ); ?></a>
						</div>
					</div>
					<div class="es-dark-card es-contact-info-card">
						<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'map-pin', 'es-icon-md' ); ?></span>
						<div>
							<small>OUR HEADQUARTERS</small>
							<span><?php echo esc_html( $es_settings['contact_address'] ); ?></span>
						</div>
					</div>
				</div>
				<div class="es-chat-status" style="margin-bottom:18px;font-size:0.88rem;">
					<i class="es-dot-online"></i> Currently accepting new projects
				</div>
				<a href="https://wa.me/<?php echo esc_attr( $phone_clean ); ?>" target="_blank" rel="noopener noreferrer" class="es-btn es-btn-green es-btn-pill">
					<?php echo eversolveds_icon( 'phone', 'es-icon-sm' ); ?>
					Or chat with us instantly: WhatsApp
				</a>
			</div>

			<div class="es-dark-card es-form-card">
				<h2>Send Us a Message</h2>
				<form id="esContactForm" class="es-form-dark">
					<label class="es-field">
						<span>Full Name *</span>
						<input type="text" name="full_name" placeholder="John Doe" required>
					</label>
					<label class="es-field">
						<span>Work Email *</span>
						<input type="email" name="work_email" placeholder="john@company.com" required>
					</label>
					<label class="es-field">
						<span>Service Interest</span>
						<select name="service_interest">
							<option value="AI-Powered SEO">AI-Powered SEO</option>
							<option value="LLM SEO">LLM SEO</option>
							<option value="Geo-Precision Ads">Geo-Precision Ads</option>
							<option value="AI Voice Agent">AI Voice Agent</option>
							<option value="Premium Web Design">Premium Web Design</option>
							<option value="Video Editing">Video Editing</option>
						</select>
					</label>
					<label class="es-field">
						<span>Message *</span>
						<textarea name="message" rows="4" placeholder="Tell us about your project goals..." required></textarea>
					</label>
					<button type="submit" class="es-btn es-btn-red es-btn-pill es-btn-full es-btn-lg">
						Send Message
					</button>
					<div class="es-form-feedback" id="esContactFeedback" aria-live="polite"></div>
				</form>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
