<?php
/**
 * Search Results Template
 *
 * @package EverSolveds
 */

get_header();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">SEARCH RESULTS</span>
			<h1 class="es-section-title es-text-white">
				<?php printf( esc_html__( 'Results for: “%s”', 'eversolveds' ), esc_html( get_search_query() ) ); ?>
			</h1>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<?php if ( have_posts() ) : ?>
				<div class="es-grid-3">
					<?php while ( have_posts() ) : the_post(); ?>
						<article class="es-dark-card">
							<span class="es-blog-cat"><?php echo esc_html( strtoupper( get_post_type_object( get_post_type() )->labels->singular_name ) ); ?></span>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p style="margin-bottom:16px;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?></p>
							<a href="<?php the_permalink(); ?>" class="es-link-lavender">
								Open Page <?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
							</a>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="es-dark-card es-text-center">
					<h2>No results matched your search.</h2>
					<p style="margin-bottom:24px;">Try another search term or explore our core services and interactive tools.</p>
					<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>" class="es-btn es-btn-red es-btn-pill">Explore Services</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
