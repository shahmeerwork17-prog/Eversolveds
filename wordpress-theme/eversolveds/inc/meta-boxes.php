<?php
/**
 * Admin Meta Boxes for Services, Case Studies, and Client Reviews
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function eversolveds_add_meta_boxes() {
	add_meta_box(
		'es_service_details',
		__( 'Service Page Details', 'eversolveds' ),
		'eversolveds_render_service_meta_box',
		'es_service',
		'normal',
		'high'
	);

	add_meta_box(
		'es_case_study_details',
		__( 'Case Study Analytics & KPIs', 'eversolveds' ),
		'eversolveds_render_case_study_meta_box',
		'es_case_study',
		'normal',
		'high'
	);

	add_meta_box(
		'es_review_details',
		__( 'Client Review Metadata', 'eversolveds' ),
		'eversolveds_render_review_meta_box',
		'es_review',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'eversolveds_add_meta_boxes' );

/**
 * Service Meta Box UI.
 */
function eversolveds_render_service_meta_box( $post ) {
	wp_nonce_field( 'es_save_service_meta', 'es_service_meta_nonce' );
	$eyebrow   = get_post_meta( $post->ID, '_es_service_eyebrow', true );
	$includes  = get_post_meta( $post->ID, '_es_service_includes', true );
	$benefits  = get_post_meta( $post->ID, '_es_service_benefits', true );
	$process   = get_post_meta( $post->ID, '_es_service_process', true );
	$why_us    = get_post_meta( $post->ID, '_es_service_why_us', true );
	$faqs      = get_post_meta( $post->ID, '_es_service_faqs', true );
	$cta_label = get_post_meta( $post->ID, '_es_service_cta', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="es_service_eyebrow"><?php esc_html_e( 'Hero Eyebrow Label', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_service_eyebrow" name="es_service_eyebrow" value="<?php echo esc_attr( $eyebrow ); ?>" class="regular-text" placeholder="SEO &amp; Generative Search"></td>
		</tr>
		<tr>
			<th><label for="es_service_includes"><?php esc_html_e( 'What Is Included (one item per line)', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_service_includes" name="es_service_includes" rows="4" class="large-text"><?php echo esc_textarea( $includes ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="es_service_benefits"><?php esc_html_e( 'Key Benefits (one item per line)', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_service_benefits" name="es_service_benefits" rows="4" class="large-text"><?php echo esc_textarea( $benefits ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="es_service_process"><?php esc_html_e( 'Workflow Steps (Title | Description per line)', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_service_process" name="es_service_process" rows="4" class="large-text"><?php echo esc_textarea( $process ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="es_service_why_us"><?php esc_html_e( 'Why Choose EverSolveds (one point per line)', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_service_why_us" name="es_service_why_us" rows="3" class="large-text"><?php echo esc_textarea( $why_us ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="es_service_faqs"><?php esc_html_e( 'FAQs (Question | Answer per line)', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_service_faqs" name="es_service_faqs" rows="4" class="large-text"><?php echo esc_textarea( $faqs ); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="es_service_cta"><?php esc_html_e( 'CTA Button Label', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_service_cta" name="es_service_cta" value="<?php echo esc_attr( $cta_label ); ?>" class="regular-text" placeholder="Schedule Strategy Call"></td>
		</tr>
	</table>
	<?php
}

/**
 * Case Study Meta Box UI.
 */
function eversolveds_render_case_study_meta_box( $post ) {
	wp_nonce_field( 'es_save_case_meta', 'es_case_meta_nonce' );
	$fields = array(
		'location' => get_post_meta( $post->ID, '_es_case_location', true ),
		'industry' => get_post_meta( $post->ID, '_es_case_industry', true ),
		'period'   => get_post_meta( $post->ID, '_es_case_period', true ),
		'status'   => get_post_meta( $post->ID, '_es_case_status', true ),
		'currency' => get_post_meta( $post->ID, '_es_case_currency', true ),
		'is_demo'  => get_post_meta( $post->ID, '_es_case_is_demo', true ),
		'k1_label' => get_post_meta( $post->ID, '_es_case_k1_label', true ),
		'k1_val'   => get_post_meta( $post->ID, '_es_case_k1_val', true ),
		'k2_label' => get_post_meta( $post->ID, '_es_case_k2_label', true ),
		'k2_val'   => get_post_meta( $post->ID, '_es_case_k2_val', true ),
		'k3_label' => get_post_meta( $post->ID, '_es_case_k3_label', true ),
		'k3_val'   => get_post_meta( $post->ID, '_es_case_k3_val', true ),
		'k4_label' => get_post_meta( $post->ID, '_es_case_k4_label', true ),
		'k4_val'   => get_post_meta( $post->ID, '_es_case_k4_val', true ),
		'chart'    => get_post_meta( $post->ID, '_es_case_chart', true ),
		'summary'  => get_post_meta( $post->ID, '_es_case_summary', true ),
	);
	?>
	<table class="form-table">
		<tr>
			<th><label for="es_case_location"><?php esc_html_e( 'Location', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_location" name="es_case_location" value="<?php echo esc_attr( $fields['location'] ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="es_case_industry"><?php esc_html_e( 'Industry', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_industry" name="es_case_industry" value="<?php echo esc_attr( $fields['industry'] ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="es_case_period"><?php esc_html_e( 'Campaign Date / Period', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_period" name="es_case_period" value="<?php echo esc_attr( $fields['period'] ); ?>" class="regular-text" placeholder="Q1–Q3 2025"></td>
		</tr>
		<tr>
			<th><label for="es_case_status"><?php esc_html_e( 'Status', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_status" name="es_case_status" value="<?php echo esc_attr( $fields['status'] ); ?>" class="regular-text" placeholder="Active / Completed"></td>
		</tr>
		<tr>
			<th><label for="es_case_currency"><?php esc_html_e( 'Currency (optional)', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_currency" name="es_case_currency" value="<?php echo esc_attr( $fields['currency'] ); ?>" class="small-text" placeholder="USD"></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Demo Data Label', 'eversolveds' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="es_case_is_demo" value="1" <?php checked( $fields['is_demo'], '1' ); ?>>
					<?php esc_html_e( 'Display "Illustrative Demo Data" label (uncheck only for verified real client results)', 'eversolveds' ); ?>
				</label>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( '2x2 KPI Grid', 'eversolveds' ); ?></th>
			<td>
				<p><input type="text" name="es_case_k1_label" value="<?php echo esc_attr( $fields['k1_label'] ); ?>" placeholder="KPI 1 Label"> <input type="text" name="es_case_k1_val" value="<?php echo esc_attr( $fields['k1_val'] ); ?>" placeholder="KPI 1 Value"></p>
				<p><input type="text" name="es_case_k2_label" value="<?php echo esc_attr( $fields['k2_label'] ); ?>" placeholder="KPI 2 Label"> <input type="text" name="es_case_k2_val" value="<?php echo esc_attr( $fields['k2_val'] ); ?>" placeholder="KPI 2 Value"></p>
				<p><input type="text" name="es_case_k3_label" value="<?php echo esc_attr( $fields['k3_label'] ); ?>" placeholder="KPI 3 Label"> <input type="text" name="es_case_k3_val" value="<?php echo esc_attr( $fields['k3_val'] ); ?>" placeholder="KPI 3 Value"></p>
				<p><input type="text" name="es_case_k4_label" value="<?php echo esc_attr( $fields['k4_label'] ); ?>" placeholder="KPI 4 Label"> <input type="text" name="es_case_k4_val" value="<?php echo esc_attr( $fields['k4_val'] ); ?>" placeholder="KPI 4 Value"></p>
			</td>
		</tr>
		<tr>
			<th><label for="es_case_chart"><?php esc_html_e( 'Trend Chart Series (comma-separated numbers)', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_case_chart" name="es_case_chart" value="<?php echo esc_attr( $fields['chart'] ); ?>" class="regular-text" placeholder="18,26,34,48,62,79,95"></td>
		</tr>
		<tr>
			<th><label for="es_case_summary"><?php esc_html_e( 'Short Performance Explanation', 'eversolveds' ); ?></label></th>
			<td><textarea id="es_case_summary" name="es_case_summary" rows="3" class="large-text"><?php echo esc_textarea( $fields['summary'] ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

/**
 * Review Meta Box UI.
 */
function eversolveds_render_review_meta_box( $post ) {
	wp_nonce_field( 'es_save_review_meta', 'es_review_meta_nonce' );
	$role    = get_post_meta( $post->ID, '_es_review_role', true );
	$company = get_post_meta( $post->ID, '_es_review_company', true );
	$rating  = get_post_meta( $post->ID, '_es_review_rating', true );
	$is_demo = get_post_meta( $post->ID, '_es_review_is_demo', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="es_review_role"><?php esc_html_e( 'Client Role / Designation', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_review_role" name="es_review_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="es_review_company"><?php esc_html_e( 'Company / Brand', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_review_company" name="es_review_company" value="<?php echo esc_attr( $company ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label for="es_review_rating"><?php esc_html_e( 'Rating (e.g. 5.0)', 'eversolveds' ); ?></label></th>
			<td><input type="text" id="es_review_rating" name="es_review_rating" value="<?php echo esc_attr( $rating ? $rating : '5.0' ); ?>" class="small-text"></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Sample Review Label', 'eversolveds' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="es_review_is_demo" value="1" <?php checked( $is_demo, '1' ); ?>>
					<?php esc_html_e( 'Label as Sample Review (uncheck when verified client testimonial is supplied)', 'eversolveds' ); ?>
				</label>
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save meta box values securely.
 */
function eversolveds_save_meta_boxes( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['es_service_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['es_service_meta_nonce'] ) ), 'es_save_service_meta' ) ) {
		$text_fields = array(
			'_es_service_eyebrow' => 'es_service_eyebrow',
			'_es_service_cta'     => 'es_service_cta',
		);
		foreach ( $text_fields as $meta_key => $post_key ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
			}
		}
		$area_fields = array(
			'_es_service_includes' => 'es_service_includes',
			'_es_service_benefits' => 'es_service_benefits',
			'_es_service_process'  => 'es_service_process',
			'_es_service_why_us'   => 'es_service_why_us',
			'_es_service_faqs'     => 'es_service_faqs',
		);
		foreach ( $area_fields as $meta_key => $post_key ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) );
			}
		}
	}

	if ( isset( $_POST['es_case_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['es_case_meta_nonce'] ) ), 'es_save_case_meta' ) ) {
		$case_fields = array(
			'_es_case_location' => 'es_case_location',
			'_es_case_industry' => 'es_case_industry',
			'_es_case_period'   => 'es_case_period',
			'_es_case_status'   => 'es_case_status',
			'_es_case_currency' => 'es_case_currency',
			'_es_case_k1_label' => 'es_case_k1_label',
			'_es_case_k1_val'   => 'es_case_k1_val',
			'_es_case_k2_label' => 'es_case_k2_label',
			'_es_case_k2_val'   => 'es_case_k2_val',
			'_es_case_k3_label' => 'es_case_k3_label',
			'_es_case_k3_val'   => 'es_case_k3_val',
			'_es_case_k4_label' => 'es_case_k4_label',
			'_es_case_k4_val'   => 'es_case_k4_val',
			'_es_case_chart'    => 'es_case_chart',
		);
		foreach ( $case_fields as $meta_key => $post_key ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
			}
		}
		if ( isset( $_POST['es_case_summary'] ) ) {
			update_post_meta( $post_id, '_es_case_summary', sanitize_textarea_field( wp_unslash( $_POST['es_case_summary'] ) ) );
		}
		update_post_meta( $post_id, '_es_case_is_demo', isset( $_POST['es_case_is_demo'] ) ? '1' : '0' );
	}

	if ( isset( $_POST['es_review_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['es_review_meta_nonce'] ) ), 'es_save_review_meta' ) ) {
		$rev_fields = array(
			'_es_review_role'    => 'es_review_role',
			'_es_review_company' => 'es_review_company',
			'_es_review_rating'  => 'es_review_rating',
		);
		foreach ( $rev_fields as $meta_key => $post_key ) {
			if ( isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
			}
		}
		update_post_meta( $post_id, '_es_review_is_demo', isset( $_POST['es_review_is_demo'] ) ? '1' : '0' );
	}
}
add_action( 'save_post', 'eversolveds_save_meta_boxes' );
