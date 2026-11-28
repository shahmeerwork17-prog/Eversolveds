<?php
/**
 * Blog Index Template — Matches eversolveds.com/blog/ 1:1
 *
 * @package EverSolveds
 */

get_header();

$articles = eversolveds_get_blog_articles();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">INSIGHTS &amp; NEWS</span>
			<h1 class="es-section-title es-text-white">EverSolveds <span class="es-text-lavender">Insights</span></h1>
			<p class="es-section-sub es-text-muted-dark">Expert perspectives on AI, marketing, and the future of digital growth.</p>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-grid-3">
				<?php
				$idx = 0;
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						$cats = get_the_category();
						$cat_name = ! empty( $cats ) ? strtoupper( $cats[0]->name ) : 'AI SEO';
						$img_files = array( 'case-analytics.jpg', 'case-growth.jpg', 'case-strategy.jpg', 'case-collab.jpg', 'why-team.jpg' );
						$thumb = $img_files[ $idx % count( $img_files ) ];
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
								<span class="es-blog-date"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?> • By <?php echo esc_html( get_the_author() ); ?></span>
							</div>
						</article>
						<?php
					endwhile;
				else :
					foreach ( $articles as $art ) :
						?>
						<article class="es-blog-card">
							<div class="es-blog-img">
								<img src="<?php echo esc_url( eversolveds_img_url( $art['img'] ) ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" loading="lazy">
							</div>
							<div class="es-blog-body">
								<span class="es-blog-cat"><?php echo esc_html( $art['category'] ); ?></span>
								<h3><?php echo esc_html( $art['title'] ); ?></h3>
								<p class="es-text-muted-dark"><?php echo esc_html( $art['excerpt'] ); ?></p>
								<span class="es-blog-date"><?php echo esc_html( $art['date'] ); ?> • By <?php echo esc_html( $art['author'] ); ?></span>
							</div>
						</article>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
