<?php
/**
 * Single Blog Post Template
 *
 * @package EverSolveds
 */

get_header();

while ( have_posts() ) :
	the_post();
	$pid       = get_the_ID();
	$cats      = get_the_category( $pid );
	$cat_name  = ! empty( $cats ) ? strtoupper( $cats[0]->name ) : 'AI SEO';
	$read_time = eversolveds_reading_time( $pid );
	$date_str  = get_the_date( 'F j, Y', $pid );
	$related   = array_slice( eversolveds_get_blog_articles(), 0, 3 );
	?>
<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-container-narrow">
			<nav class="es-breadcrumbs es-breadcrumbs-dark" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>">Blog</a>
				<span>/</span>
				<span><?php echo esc_html( $cat_name ); ?></span>
			</nav>
			<span class="es-eyebrow-dark"><?php echo esc_html( $cat_name ); ?> • <?php echo esc_html( $date_str ); ?> • <?php echo esc_html( $read_time ); ?></span>
			<h1 class="es-hero-title es-text-white"><?php the_title(); ?></h1>
			<p class="es-section-sub es-text-muted-dark" style="margin:0;">
				By <?php echo esc_html( get_the_author() ); ?>
			</p>
		</div>
	</section>

	<section class="es-section">
		<div class="es-container es-container-narrow">
			<div class="es-single-article-wrap">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="es-single-thumb">
						<?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
					</div>
				<?php endif; ?>
				<article class="es-prose">
					<?php the_content(); ?>
				</article>
			</div>
		</div>
	</section>

	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">Latest <span class="es-text-lavender">Insights</span></h2>
			</div>
			<div class="es-grid-3">
				<?php foreach ( $related as $art ) : ?>
					<article class="es-blog-card">
						<div class="es-blog-img">
							<img src="<?php echo esc_url( eversolveds_img_url( $art['img'] ) ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" loading="lazy">
						</div>
						<div class="es-blog-body">
							<span class="es-blog-cat"><?php echo esc_html( $art['category'] ); ?></span>
							<h3><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>"><?php echo esc_html( $art['title'] ); ?></a></h3>
							<span class="es-blog-date"><?php echo esc_html( $art['date'] ); ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<?php endwhile; ?>

<?php
get_footer();
