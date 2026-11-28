<?php
/**
 * Standard Page Template (e.g. Privacy Policy, Terms of Service, Cookie Policy, Disclaimer)
 *
 * @package EverSolveds
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-container-narrow">
			<nav class="es-breadcrumbs es-breadcrumbs-dark" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1 class="es-section-title es-text-white"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="es-section">
		<div class="es-container es-container-narrow">
			<div class="es-single-article-wrap es-prose">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
</main>
<?php endwhile; ?>

<?php
get_footer();
