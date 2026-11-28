<?php
/**
 * Template Name: Reviews Page
 *
 * @package EverSolveds
 */

get_header();

$reviews = array_merge(
	eversolveds_get_reviews_data(),
	eversolveds_get_reviews_page_initial_samples(),
	eversolveds_get_reviews_page_additional_samples()
);
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">VERIFIED CLIENT STORIES</span>
			<h1 class="es-section-title es-text-white">Real Results, <span class="es-text-lavender">Real Clients</span></h1>
			<p class="es-section-sub es-text-muted-dark">Discover how elite brands worldwide achieve peak performance with EverSolveds.</p>
			<div class="es-grid-4" style="margin-top:42px;">
				<div class="es-dark-card es-text-center"><div class="es-stat-num es-text-white">5.0/5.0</div><div class="es-stat-label es-text-lavender">AVERAGE RATING</div></div>
				<div class="es-dark-card es-text-center"><div class="es-stat-num es-text-white">500+</div><div class="es-stat-label es-text-lavender">HAPPY CLIENTS</div></div>
				<div class="es-dark-card es-text-center"><div class="es-stat-num es-text-white">99.9%</div><div class="es-stat-label es-text-lavender">SUCCESS RATE</div></div>
				<div class="es-dark-card es-text-center"><div class="es-stat-num es-text-white">94%</div><div class="es-stat-label es-text-lavender">RETENTION</div></div>
			</div>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-grid-3 es-reviews-grid" id="esReviewsGrid">
				<?php foreach ( $reviews as $idx => $rev ) : ?>
					<article class="es-review-card es-review-card-grid<?php echo ( $idx >= 12 ) ? ' es-review-hidden' : ''; ?>">
						<div class="es-review-top">
							<span class="es-avatar" style="background:<?php echo esc_attr( $rev['color'] ); ?>;" aria-hidden="true"><?php echo esc_html( $rev['initials'] ); ?></span>
							<div>
								<strong><?php echo esc_html( $rev['name'] ); ?></strong>
								<span><?php echo esc_html( $rev['role'] ); ?></span>
							</div>
							<?php if ( ! empty( $rev['is_sample'] ) ) : ?>
								<span class="es-review-sample-tag">Sample Review</span>
							<?php endif; ?>
						</div>
						<?php echo eversolveds_stars(); ?>
						<p><?php echo esc_html( $rev['quote'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $reviews ) > 12 ) : ?>
				<div class="es-reviews-more-wrap es-text-center">
					<button type="button" id="esReviewsShowMore" class="es-btn es-btn-outline-dark es-btn-pill" data-initial-count="12" data-more-label="Show More Reviews" data-less-label="Show Fewer Reviews">Show More Reviews</button>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
