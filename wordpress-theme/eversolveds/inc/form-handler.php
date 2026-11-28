<?php
/**
 * Secure AJAX Form & Assistant Handlers (Contact, Booking, Newsletter, AI Assistant)
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Verify AJAX request nonce.
 */
function eversolveds_verify_ajax_nonce() {
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'es_ajax_nonce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Security check failed. Please refresh and try again.', 'eversolveds' ) ), 403 );
	}
}

/**
 * Handle Contact Form AJAX submission.
 */
function eversolveds_ajax_contact_handler() {
	eversolveds_verify_ajax_nonce();

	$name    = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email   = isset( $_POST['work_email'] ) ? sanitize_email( wp_unslash( $_POST['work_email'] ) ) : '';
	$service = isset( $_POST['service_interest'] ) ? sanitize_text_field( wp_unslash( $_POST['service_interest'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( mb_strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your full name.', 'eversolveds' ) ), 400 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please provide a valid work email address.', 'eversolveds' ) ), 400 );
	}
	if ( mb_strlen( $message ) < 5 ) {
		wp_send_json_error( array( 'message' => __( 'Please share a brief overview of your project goals.', 'eversolveds' ) ), 400 );
	}

	$body = sprintf(
		"Type: Contact Message\nName: %s\nEmail: %s\nService Interest: %s\n\nMessage:\n%s",
		$name,
		$email,
		$service ? $service : 'General',
		$message
	);

	wp_insert_post(
		array(
			'post_type'    => 'es_inquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( 'Contact: %s — %s', $name, $service ? $service : 'General' ),
			'post_content' => $body,
		)
	);

	$settings = eversolveds_get_settings();
	$to_email = is_email( $settings['contact_email'] ) ? $settings['contact_email'] : get_option( 'admin_email' );
	if ( $to_email ) {
		wp_mail( $to_email, '[EverSolveds Contact] ' . $name, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}

	wp_send_json_success( array( 'message' => __( 'Thank you! Your message has been sent to our AI strategy team.', 'eversolveds' ) ) );
}
add_action( 'wp_ajax_eversolveds_contact', 'eversolveds_ajax_contact_handler' );
add_action( 'wp_ajax_nopriv_eversolveds_contact', 'eversolveds_ajax_contact_handler' );

/**
 * Handle Appointment Booking AJAX submission.
 */
function eversolveds_ajax_booking_handler() {
	eversolveds_verify_ajax_nonce();

	$name    = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$date    = isset( $_POST['preferred_date'] ) ? sanitize_text_field( wp_unslash( $_POST['preferred_date'] ) ) : '';
	$time    = isset( $_POST['preferred_time'] ) ? sanitize_text_field( wp_unslash( $_POST['preferred_time'] ) ) : '';
	$info    = isset( $_POST['additional_info'] ) ? sanitize_textarea_field( wp_unslash( $_POST['additional_info'] ) ) : '';

	if ( mb_strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your full name.', 'eversolveds' ) ), 400 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please provide a valid email address.', 'eversolveds' ) ), 400 );
	}
	if ( empty( $service ) || empty( $date ) || empty( $time ) ) {
		wp_send_json_error( array( 'message' => __( 'Please select a service, preferred date, and preferred time.', 'eversolveds' ) ), 400 );
	}

	$body = sprintf(
		"Type: Strategy Session Booking\nName: %s\nEmail: %s\nService: %s\nPreferred Date: %s\nPreferred Time: %s\n\nNotes:\n%s",
		$name,
		$email,
		$service,
		$date,
		$time,
		$info ? $info : 'N/A'
	);

	wp_insert_post(
		array(
			'post_type'    => 'es_inquiry',
			'post_status'  => 'publish',
			'post_title'   => sprintf( 'Booking: %s — %s (%s)', $name, $service, $date ),
			'post_content' => $body,
		)
	);

	$settings = eversolveds_get_settings();
	$to_email = is_email( $settings['support_email'] ) ? $settings['support_email'] : get_option( 'admin_email' );
	if ( $to_email ) {
		wp_mail( $to_email, '[EverSolveds Booking] ' . $name . ' (' . $date . ')', $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}

	wp_send_json_success(
		array(
			'message' => sprintf(
				/* translators: 1: date, 2: time */
				__( 'Appointment requested for %1$s at %2$s! We have emailed confirmation details.', 'eversolveds' ),
				$date,
				$time
			),
		)
	);
}
add_action( 'wp_ajax_eversolveds_booking', 'eversolveds_ajax_booking_handler' );
add_action( 'wp_ajax_nopriv_eversolveds_booking', 'eversolveds_ajax_booking_handler' );

/**
 * Handle Footer Newsletter subscription.
 */
function eversolveds_ajax_newsletter_handler() {
	eversolveds_verify_ajax_nonce();

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'eversolveds' ) ), 400 );
	}

	$subscribers = get_option( 'eversolveds_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	if ( ! in_array( $email, $subscribers, true ) ) {
		$subscribers[] = $email;
		update_option( 'eversolveds_newsletter_subscribers', $subscribers );
	}

	wp_send_json_success( array( 'message' => __( 'Subscribed! Watch your inbox for AI growth insights.', 'eversolveds' ) ) );
}
add_action( 'wp_ajax_eversolveds_newsletter', 'eversolveds_ajax_newsletter_handler' );
add_action( 'wp_ajax_nopriv_eversolveds_newsletter', 'eversolveds_ajax_newsletter_handler' );

/**
 * Handle Floating AI Assistant Chat Popup queries.
 */
function eversolveds_ajax_ai_chat_handler() {
	eversolveds_verify_ajax_nonce();

	$message = isset( $_POST['message'] ) ? sanitize_text_field( wp_unslash( $_POST['message'] ) ) : '';
	$q       = strtolower( $message );

	if ( false !== strpos( $q, 'seo' ) || false !== strpos( $q, 'llm' ) || false !== strpos( $q, 'geo' ) ) {
		$reply = 'Our AI-Powered SEO and LLM SEO (GEO) teams rank brands across both Google Search and AI engines like ChatGPT, Claude, and Gemini. Visit our AI SEO page or book a 30-min audit via "Book an Appointment".';
	} elseif ( false !== strpos( $q, 'price' ) || false !== strpos( $q, 'cost' ) || false !== strpos( $q, 'pricing' ) ) {
		$reply = 'Packages start at $1,100/mo depending on SEO, Web Design, AI Automation, or Video production scope. Try our interactive Service Pricing Calculator on the Tools page for an instant estimate!';
	} elseif ( false !== strpos( $q, 'web' ) || false !== strpos( $q, 'shopify' ) || false !== strpos( $q, 'wordpress' ) || false !== strpos( $q, 'react' ) ) {
		$reply = 'We engineer custom WordPress themes, luxury Shopify stores, Custom React apps, and CRO-focused Landing Pages with 2000+ websites built. Would you like to book a strategy session?';
	} elseif ( false !== strpos( $q, 'book' ) || false !== strpos( $q, 'call' ) || false !== strpos( $q, 'contact' ) ) {
		$reply = 'You can schedule a 30-minute Quick-Start Strategy Session on our Booking page, call us at 03189375460, or email info@eversolveds.com.';
	} else {
		$reply = 'Thanks for asking! EverSolveds specializes in AI SEO, LLM SEO (GEO), Web Design (WordPress, Shopify, React), Geo-Precision Ads, AI Voice Agents, and Video Editing. Click "Book an Appointment" to get a custom roadmap.';
	}

	wp_send_json_success( array( 'reply' => $reply ) );
}
add_action( 'wp_ajax_eversolveds_ai_chat', 'eversolveds_ajax_ai_chat_handler' );
add_action( 'wp_ajax_nopriv_eversolveds_ai_chat', 'eversolveds_ajax_ai_chat_handler' );
