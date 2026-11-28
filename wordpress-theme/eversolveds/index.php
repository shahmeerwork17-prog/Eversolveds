<?php
/**
 * Main Fallback Index Template
 *
 * @package EverSolveds
 */

get_header();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">INSIGHTS &amp; UPDATES</span>
			<h1 class="es-section-title es-text-white"><?php bloginfo( 'name' ); ?></h1>
			<p class="es-section-sub es-text-muted-dark"><?php bloginfo( 'description' ); ?></p>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<?php if ( have_posts() ) : ?>
				<div class="es-grid-3">
					<?php while ( have_posts() ) : the_post(); ?>
						<article class="es-blog-card">
							<div class="es-blog-img">
								<img src="<?php echo esc_url( eversolveds_img_url( 'case-analytics.jpg' ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
							</div>
							<div class="es-blog-body">
								<span class="es-blog-cat">INSIGHT</span>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<span class="es-blog-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="es-dark-card es-text-center">
					<p>No posts published yet.</p>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
