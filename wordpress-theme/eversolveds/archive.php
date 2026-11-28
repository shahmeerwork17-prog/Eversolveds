<?php
/**
 * Archive & Category Template
 *
 * @package EverSolveds
 */

get_header();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">TOPIC ARCHIVE</span>
			<h1 class="es-section-title es-text-white"><?php the_archive_title(); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<p class="es-section-sub es-text-muted-dark"><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<?php if ( have_posts() ) : ?>
				<div class="es-grid-3">
					<?php
					$idx       = 0;
					$img_files = array( 'case-analytics.jpg', 'case-growth.jpg', 'case-strategy.jpg', 'case-collab.jpg', 'why-team.jpg' );
					while ( have_posts() ) :
						the_post();
						$cats     = get_the_category();
						$cat_name = ! empty( $cats ) ? strtoupper( $cats[0]->name ) : 'AI SEO';
						$thumb    = $img_files[ $idx % count( $img_files ) ];
						$idx++;
						?>
						<article class="es-blog-card">
							<div class="es-blog-img">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( eversolveds_img_url( $thumb ) ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								<?php endif; ?>
							</div>
							<div class="es-blog-body">
								<span class="es-blog-cat"><?php echo esc_html( $cat_name ); ?></span>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="es-text-muted-dark"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?></p>
								<span class="es-blog-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></span>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<div class="es-dark-card es-text-center">
					<h2>No articles found in this category.</h2>
					<a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>" class="es-btn es-btn-purple es-btn-pill">Back to Blog</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
