<?php
/**
 * Template Name: About Page
 *
 * @package EverSolveds
 */

get_header();

$team = array(
	array( 'name' => 'Asim Naseem', 'role' => 'CEO & FOUNDER', 'img' => eversolveds_get_ceo_photo_url( 'portrait' ) ),
	array( 'name' => 'Sarah Chen', 'role' => 'HEAD OF AI STRATEGY', 'img' => eversolveds_img_url( 'team-sarah.jpg' ) ),
	array( 'name' => 'Marcus Thorne', 'role' => 'CREATIVE DIRECTOR', 'img' => eversolveds_img_url( 'team-marcus.jpg' ) ),
	array( 'name' => 'Elena Vance', 'role' => 'LEAD DEVELOPER', 'img' => eversolveds_img_url( 'team-elena.jpg' ) ),
);
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">OUR LEGACY OF INNOVATION</span>
			<h1 class="es-section-title es-text-white">8 Years of <span class="es-text-lavender">AI Excellence</span></h1>
			<p class="es-section-sub es-text-muted-dark">EverSolveds was founded on the principle that technology should empower creativity, not replace it. Over the last 8 years, we&#039;ve redefined what&#039;s possible in digital marketing.</p>
		</div>
	</section>

	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-grid-4">
				<div class="es-card es-text-center"><div class="es-stat-num">8</div><div class="es-stat-bar"></div><div class="es-stat-label">YEARS OPERATING</div></div>
				<div class="es-card es-text-center"><div class="es-stat-num">2000+</div><div class="es-stat-bar"></div><div class="es-stat-label">WEBSITES BUILT</div></div>
				<div class="es-card es-text-center"><div class="es-stat-num">1,000+</div><div class="es-stat-bar"></div><div class="es-stat-label">GLOBAL RANKINGS</div></div>
				<div class="es-card es-text-center"><div class="es-stat-num">50+</div><div class="es-stat-bar"></div><div class="es-stat-label">AI EXPERTS</div></div>
			</div>

			<div class="es-grid-2" style="margin-top:40px;">
				<div class="es-card">
					<span class="es-eyebrow-pill">OUR MISSION</span>
					<h2>Our Mission</h2>
					<p>To bridge the gap between human intuition and artificial intelligence, providing brands with the tools and strategies they need to dominate the digital landscape.</p>
				</div>
				<div class="es-card">
					<span class="es-eyebrow-pill">OUR VISION</span>
					<h2>Our Vision</h2>
					<p>To be the world&#039;s most trusted partner for AI-driven growth, setting the standard for ethics, performance, and creativity in the digital age.</p>
				</div>
			</div>

			<div class="es-section-head es-text-center" style="margin-top:72px;">
				<h2 class="es-section-title">Our Core <span class="es-text-purple">Values</span></h2>
				<p class="es-italic-heading">"Innovation is in our DNA."</p>
			</div>

			<div class="es-grid-4">
				<div class="es-card">
					<div class="es-icon-box"><?php echo eversolveds_icon( 'shield-check', 'es-icon' ); ?></div>
					<h3>Integrity First</h3>
					<p>Transparent reporting, ethical AI standards, and long-term client trust above everything else.</p>
				</div>
				<div class="es-card">
					<div class="es-icon-box"><?php echo eversolveds_icon( 'bar-chart', 'es-icon' ); ?></div>
					<h3>Data Driven</h3>
					<p>Every campaign, design decision, and optimization is backed by verified analytics and predictive models.</p>
				</div>
				<div class="es-card">
					<div class="es-icon-box"><?php echo eversolveds_icon( 'sparkles', 'es-icon' ); ?></div>
					<h3>Elite Quality</h3>
					<p>Luxury aesthetics paired with high-conversion engineering across every website and campaign.</p>
				</div>
				<div class="es-card">
					<div class="es-icon-box"><?php echo eversolveds_icon( 'globe', 'es-icon' ); ?></div>
					<h3>Global Reach</h3>
					<p>Scalable multilingual strategies serving ambitious brands across 50+ countries worldwide.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="es-section es-section-dark">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">The Minds Behind <span class="es-text-lavender">EverSolveds</span></h2>
			</div>
			<div class="es-grid-4">
				<?php foreach ( $team as $member ) : ?>
					<article class="es-dark-card es-text-center">
						<img src="<?php echo esc_url( $member['img'] ); ?>" alt="<?php echo esc_attr( $member['name'] ); ?>" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin:0 auto 18px;border:3px solid var(--es-lavender);">
						<h3><?php echo esc_html( $member['name'] ); ?></h3>
						<span class="es-blog-cat"><?php echo esc_html( $member['role'] ); ?></span>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="es-section-cta es-text-center">
				<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">Work With Our Team</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
