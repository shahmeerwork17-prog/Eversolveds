<?php
/**
 * EverSolveds Theme Settings & Admin Management
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default editable theme settings matching EverSolveds.com 1:1.
 */
function eversolveds_default_settings() {
	return array(
		'logo_url'         => '',
		'hero_photo_url'   => '',
		'ceo_photo_url'    => '',
		'award_pill'       => 'AWARDED #1 AI AGENCY 2026',
		'hero_kicker'      => 'ELITE AI MARKETING AGENCY • 8 YEARS OF EXCELLENCE',
		'hero_title_pre'   => 'Scale Your',
		'hero_title_hi'    => 'AI-Driven',
		'hero_title_post'  => 'Empire',
		'hero_subtext'     => "EverSolveds is the world's premier AI-first growth agency. We don't just use AI; we pioneer it. With 2000+ high-performance platforms engineered and 1,000+ top-tier rankings secured.",
		'hero_proof_text'  => '5.5/5.0 Stars • 100% Customer Satisfaction',
		'hero_cta_label'   => 'Book an Appointment',
		'ceo_name'         => 'Asim Naseem',
		'ceo_title'        => 'CEO & FOUNDER',
		'ceo_intro'        => 'A visionary leader with over a decade of experience in AI and digital marketing. Asim has helped thousands of businesses scale using cutting-edge technology and data-driven strategies.',
		'ceo_quote'        => 'To democratize high-end AI marketing tools for businesses of all sizes, ensuring that innovation is accessible to everyone.',
		'contact_email'    => 'info@eversolveds.com',
		'support_email'    => 'support@eversolveds.com',
		'contact_phone'    => '03189375460',
		'contact_address'  => 'Islamabad, Pakistan',
		'footer_bio'       => "The world's premier AI-first growth agency engineering high-converting digital platforms, LLM SEO dominance, and intelligent automation.",
		'footer_copyright' => '© 2026 EverSolveds Ai Marketing Agency. All rights reserved. • Operating for 8 Years',
		'social_linkedin'  => '#',
		'social_youtube'   => '#',
		'social_facebook'  => '#',
		'social_instagram' => '#',
		'social_tiktok'    => '#',
		'social_x'         => '#',
	);
}

/**
 * Retrieve merged theme settings.
 */
function eversolveds_get_settings() {
	$saved = get_option( 'eversolveds_theme_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, eversolveds_default_settings() );
}

/**
 * Register Settings Page under Appearance -> EverSolveds Settings.
 */
function eversolveds_register_settings_page() {
	add_theme_page(
		__( 'EverSolveds Settings', 'eversolveds' ),
		__( 'EverSolveds Settings', 'eversolveds' ),
		'manage_options',
		'eversolveds-settings',
		'eversolveds_render_settings_page'
	);
}
add_action( 'admin_menu', 'eversolveds_register_settings_page' );

/**
 * Handle settings save & manual starter content sync.
 */
function eversolveds_handle_settings_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['es_save_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['es_save_settings_nonce'] ) ), 'es_save_settings_action' ) ) {
		$defaults = eversolveds_default_settings();
		$updated  = array();
		foreach ( $defaults as $key => $default_val ) {
			if ( isset( $_POST['es_settings'][ $key ] ) ) {
				$raw = wp_unslash( $_POST['es_settings'][ $key ] );
				if ( false !== strpos( $key, '_url' ) || false !== strpos( $key, 'social_' ) ) {
					$updated[ $key ] = esc_url_raw( $raw );
				} elseif ( false !== strpos( $key, 'email' ) ) {
					$updated[ $key ] = sanitize_email( $raw );
				} elseif ( in_array( $key, array( 'hero_subtext', 'ceo_intro', 'ceo_quote', 'footer_bio' ), true ) ) {
					$updated[ $key ] = sanitize_textarea_field( $raw );
				} else {
					$updated[ $key ] = sanitize_text_field( $raw );
				}
			} else {
				$updated[ $key ] = $default_val;
			}
		}
		update_option( 'eversolveds_theme_settings', $updated );
		add_settings_error( 'eversolveds_settings', 'settings_saved', __( 'EverSolveds settings saved.', 'eversolveds' ), 'updated' );
	}

	if ( isset( $_POST['es_sync_starter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['es_sync_starter_nonce'] ) ), 'es_sync_starter_action' ) ) {
		eversolveds_provision_starter_content( true );
		add_settings_error( 'eversolveds_settings', 'starter_synced', __( 'All EverSolveds.com pages, services, menus, case studies, reviews, and insights have been provisioned.', 'eversolveds' ), 'updated' );
	}
}
add_action( 'admin_init', 'eversolveds_handle_settings_post' );

/**
 * Render Theme Settings Admin Screen.
 */
function eversolveds_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = eversolveds_get_settings();
	settings_errors( 'eversolveds_settings' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'EverSolveds Theme Settings', 'eversolveds' ); ?></h1>
		<p><?php esc_html_e( 'Manage brand logos, homepage copy, CEO profile, contact details, and footer links directly from WordPress.', 'eversolveds' ); ?></p>

		<form method="post" style="margin: 16px 0 28px; padding: 16px; background: #fff; border: 1px solid #ccd0d4;">
			<?php wp_nonce_field( 'es_sync_starter_action', 'es_sync_starter_nonce' ); ?>
			<strong><?php esc_html_e( 'Starter Content & Page Provisioner:', 'eversolveds' ); ?></strong>
			<p class="description"><?php esc_html_e( 'Provision or repair all 34+ pages (core pages + all 24 service detail pages + legal pages), navigation menu, CPT records, and starter insights.', 'eversolveds' ); ?></p>
			<p><button type="submit" class="button button-secondary"><?php esc_html_e( 'Sync Default Pages & Starter Content', 'eversolveds' ); ?></button></p>
		</form>

		<form method="post">
			<?php wp_nonce_field( 'es_save_settings_action', 'es_save_settings_nonce' ); ?>
			<table class="form-table" role="presentation">
				<?php
				$labels = array(
					'logo_url'         => 'Custom Logo URL Override (leave blank for original EverSolveds logo)',
					'hero_photo_url'   => 'Hero Photo URL Override (leave blank for bundled Asim photo)',
					'ceo_photo_url'    => 'CEO Portrait Override (leave blank for bundled portrait)',
					'award_pill'       => 'Header Award Pill Text',
					'hero_kicker'      => 'Hero Eyebrow Pill',
					'hero_title_pre'   => 'Hero Title Start',
					'hero_title_hi'    => 'Hero Title Highlight (Purple)',
					'hero_title_post'  => 'Hero Title End',
					'hero_subtext'     => 'Hero Description',
					'hero_proof_text'  => 'Hero Rating Meta Line',
					'hero_cta_label'   => 'Primary CTA Label',
					'ceo_name'         => 'CEO Name',
					'ceo_title'        => 'CEO Designation',
					'ceo_intro'        => 'CEO Bio Paragraph',
					'ceo_quote'        => 'CEO Quote',
					'contact_email'    => 'Primary Contact Email',
					'support_email'    => 'Booking Support Email',
					'contact_phone'    => 'Contact Phone / WhatsApp',
					'contact_address'  => 'Global Headquarters Location',
					'footer_bio'       => 'Footer Agency Description',
					'footer_copyright' => 'Footer Copyright Line',
					'social_linkedin'  => 'LinkedIn URL',
					'social_youtube'   => 'YouTube URL',
					'social_facebook'  => 'Facebook URL',
					'social_instagram' => 'Instagram URL',
					'social_tiktok'    => 'TikTok URL',
					'social_x'         => 'X (Twitter) URL',
				);
				foreach ( $labels as $key => $label ) :
					$val     = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
					$is_area = in_array( $key, array( 'hero_subtext', 'ceo_intro', 'ceo_quote', 'footer_bio' ), true );
					?>
					<tr>
						<th scope="row"><label for="es_field_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<?php if ( $is_area ) : ?>
								<textarea id="es_field_<?php echo esc_attr( $key ); ?>" name="es_settings[<?php echo esc_attr( $key ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( $val ); ?></textarea>
							<?php else : ?>
								<input type="text" id="es_field_<?php echo esc_attr( $key ); ?>" name="es_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>" class="regular-text">
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( __( 'Save All EverSolveds Settings', 'eversolveds' ) ); ?>
		</form>
	</div>
	<?php
}
