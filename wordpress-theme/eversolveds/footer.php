<?php
/**
 * Footer Template — Dark Purple Frame + Rounded Black Footer + Floating FABs & AI Chat Popup (1:1 EverSolveds.com)
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$es_settings = eversolveds_get_settings();
$phone_clean = preg_replace( '/\s+/', '', $es_settings['contact_phone'] );
?>

<div class="es-footer-frame">
	<footer class="es-footer">
		<div class="es-container">
			<div class="es-footer-grid">
				<!-- Col 1: Brand -->
				<div class="es-footer-brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="es-logo-link es-logo-light">
						<span class="es-logo-mark"><?php echo eversolveds_icon( 'sparkles', 'es-icon-sm' ); ?></span>
						<span class="es-logo-text">EVERSOLVEDS AI MARKETING AGENCY</span>
					</a>
					<p class="es-footer-bio"><?php echo esc_html( $es_settings['footer_bio'] ); ?></p>
					<div class="es-social-row">
						<a href="<?php echo esc_url( $es_settings['social_linkedin'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Linkedin"><?php echo eversolveds_icon( 'linkedin', 'es-icon-sm' ); ?></a>
						<a href="<?php echo esc_url( $es_settings['social_youtube'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Youtube"><?php echo eversolveds_icon( 'youtube', 'es-icon-sm' ); ?></a>
						<a href="<?php echo esc_url( $es_settings['social_facebook'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><?php echo eversolveds_icon( 'facebook', 'es-icon-sm' ); ?></a>
						<a href="<?php echo esc_url( $es_settings['social_instagram'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><?php echo eversolveds_icon( 'instagram', 'es-icon-sm' ); ?></a>
						<a href="<?php echo esc_url( $es_settings['social_tiktok'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Tiktok"><?php echo eversolveds_icon( 'tiktok', 'es-icon-sm' ); ?></a>
						<a href="<?php echo esc_url( $es_settings['social_x'] ); ?>" class="es-social-btn" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><?php echo eversolveds_icon( 'twitter', 'es-icon-sm' ); ?></a>
					</div>
				</div>

				<!-- Col 2: Our Services -->
				<div class="es-footer-col">
					<h4>Our Services</h4>
					<ul>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'ai-seo' ) ); ?>">AI SEO Optimization</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'llm-seo' ) ); ?>">LLM SEO (GEO)</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'geo-precision-ads' ) ); ?>">Geo-Precision Ads</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'chatbots' ) ); ?>">AI Voice Agents</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'website-design-development' ) ); ?>">Premium Web Design</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'video-editing' ) ); ?>">Video Editing</a></li>
					</ul>
				</div>

				<!-- Col 3: Company -->
				<div class="es-footer-col">
					<h4>Company</h4>
					<ul>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'about' ) ); ?>">About EverSolveds</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>">Insights &amp; News</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'contact' ) ); ?>">Contact Support</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'tools' ) ); ?>">SaaS Products &amp; Tools</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'reviews' ) ); ?>">Client Reviews</a></li>
						<li><a href="<?php echo esc_url( eversolveds_page_url( 'sitemap' ) ); ?>">Sitemap &amp; Mindmap</a></li>
					</ul>
				</div>

				<!-- Col 4: Global Impact & Newsletter -->
				<div class="es-footer-col">
					<h4>Global Impact</h4>
					<div class="es-footer-stats">
						<div class="es-fstat-box">
							<strong>2000+</strong>
							<span>WEBSITES</span>
						</div>
						<div class="es-fstat-box">
							<strong>1,000+</strong>
							<span>RANKINGS</span>
						</div>
					</div>
					<div class="es-newsletter-wrap">
						<label for="esNewsletterEmail" class="es-newsletter-label">Newsletter</label>
						<form class="es-newsletter-form" id="esNewsletterForm">
							<input type="email" id="esNewsletterEmail" name="email" placeholder="Email address" required>
							<button type="submit" aria-label="Subscribe">
								<?php echo eversolveds_icon( 'mail', 'es-icon-sm' ); ?>
							</button>
						</form>
						<div class="es-form-feedback" id="esNewsletterFeedback" aria-live="polite"></div>
					</div>
				</div>
			</div>

			<div class="es-footer-bottom">
				<div class="es-footer-copy"><?php echo esc_html( $es_settings['footer_copyright'] ); ?></div>
				<div class="es-footer-legal">
					<a href="mailto:<?php echo esc_attr( $es_settings['contact_email'] ); ?>"><?php echo esc_html( $es_settings['contact_email'] ); ?></a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'terms-of-service' ) ); ?>">Terms of Service</a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'cookie-policy' ) ); ?>">Cookie Policy</a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'disclaimer' ) ); ?>">Disclaimer</a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'sitemap' ) ); ?>">Sitemap</a>
				</div>
			</div>
		</div>
	</footer>
</div>

<!-- Floating Action Buttons -->
<div class="es-floating-actions">
	<a href="https://wa.me/<?php echo esc_attr( $phone_clean ); ?>" target="_blank" rel="noopener noreferrer" class="es-fab es-fab-green" aria-label="Call or WhatsApp EverSolveds">
		<?php echo eversolveds_icon( 'phone', 'es-icon-md' ); ?>
	</a>
	<button type="button" class="es-fab es-fab-purple" id="esChatToggle" aria-label="Open EverSolveds AI Assistant" aria-expanded="false">
		<?php echo eversolveds_icon( 'message-circle', 'es-icon-md' ); ?>
	</button>
</div>

<!-- Glassmorphic AI Assistant Popup -->
<div class="es-ai-chat-popup" id="esChatPopup" role="dialog" aria-label="EverSolveds AI Assistant" aria-hidden="true">
	<div class="es-chat-header">
		<div class="es-chat-brand">
			<span class="es-logo-mark es-logo-mark-sm"><?php echo eversolveds_icon( 'sparkles', 'es-icon-xs' ); ?></span>
			<div>
				<strong>EverSolveds AI Assistant</strong>
				<span class="es-chat-status"><i class="es-dot-online"></i> Online • AI Powered</span>
			</div>
		</div>
		<button type="button" class="es-chat-close" id="esChatClose" aria-label="Close Chat">
			<?php echo eversolveds_icon( 'x', 'es-icon-sm' ); ?>
		</button>
	</div>
	<div class="es-chat-messages" id="esChatMessages">
		<div class="es-chat-msg es-chat-msg-bot">
			Hi! I am EverSolveds AI. How can I help you grow your business today?
		</div>
	</div>
	<form class="es-chat-input-row" id="esChatForm">
		<input type="text" id="esChatInput" placeholder="Ask anything..." autocomplete="off" required>
		<button type="submit" aria-label="Send Message">
			<?php echo eversolveds_icon( 'send', 'es-icon-sm' ); ?>
		</button>
	</form>
</div>

<?php wp_footer(); ?>
</body>
</html>
