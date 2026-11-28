<?php
/**
 * Front Page Template — 100% 1:1 Replica of EverSolveds.com (All 19 Sections)
 *
 * @package EverSolveds
 */

get_header();

$es_settings   = eversolveds_get_settings();
$capabilities  = eversolveds_get_core_capabilities();
$adv_services  = eversolveds_get_advanced_ai_services();
$case_studies  = eversolveds_get_case_studies_data();
$marquee_revs  = array_slice( eversolveds_get_reviews_data(), 0, 8 );
$faqs          = eversolveds_get_faqs_data();
$blog_articles = array_slice( eversolveds_get_blog_articles(), 0, 3 );
?>

<script>
(function(){
	try {
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var navEntries = window.performance && window.performance.getEntriesByType ? window.performance.getEntriesByType('navigation') : [];
		var navType = navEntries && navEntries.length ? navEntries[0].type : 'navigate';
		var isInternalNav = document.referrer && document.referrer.indexOf(window.location.origin) === 0 && navType !== 'reload';
		if (navType === 'back_forward' || isInternalNav) return;
		document.documentElement.classList.add('es-intro-active');
	} catch (e) {}
})();
</script>

<div class="es-intro-overlay" id="esIntroOverlay" aria-hidden="true">
	<div class="es-intro-ambient-glow"></div>
	<div class="es-intro-stage">
		<div class="es-intro-halo"></div>
		<div class="es-intro-logo-frame">
			<img src="<?php echo esc_url( eversolveds_get_logo_url() ); ?>" alt="" class="es-intro-logo">
			<span class="es-intro-sheen"></span>
		</div>
		<div class="es-intro-accent-line"></div>
	</div>
</div>

<main id="primary">
	<!-- 1. Hero Section -->
	<section class="es-section es-hero">
		<div class="es-hero-video-bg" aria-hidden="true">
			<video class="es-hero-bg-video" src="<?php echo esc_url( get_template_directory_uri() . '/assets/videos/hero-network.mp4' ); ?>" autoplay muted loop playsinline preload="metadata"></video>
			<div class="es-hero-video-scrim"></div>
		</div>
		<div class="es-container es-hero-grid">
			<div class="es-hero-left es-reveal">
				<span class="es-eyebrow-pill es-hero-anim es-hero-stagger-1"><?php echo esc_html( $es_settings['hero_kicker'] ); ?></span>
				<h1 class="es-hero-title es-hero-anim es-hero-stagger-2">
					<?php echo esc_html( $es_settings['hero_title_pre'] ); ?>
					<span class="es-text-purple"><?php echo esc_html( $es_settings['hero_title_hi'] ); ?></span>
					<?php echo esc_html( $es_settings['hero_title_post'] ); ?>
				</h1>
				<p class="es-hero-desc es-hero-anim es-hero-stagger-3"><?php echo esc_html( $es_settings['hero_subtext'] ); ?></p>

				<div class="es-social-proof es-hero-anim es-hero-stagger-4">
					<div class="es-avatar-stack">
						<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-1.jpg' ) ); ?>" alt="Verified Client 1" class="es-avatar es-avatar-img" loading="lazy">
						<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-2.jpg' ) ); ?>" alt="Verified Client 2" class="es-avatar es-avatar-img" loading="lazy">
						<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-3.jpg' ) ); ?>" alt="Verified Client 3" class="es-avatar es-avatar-img" loading="lazy">
						<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-4.jpg' ) ); ?>" alt="Verified Client 4" class="es-avatar es-avatar-img" loading="lazy">
						<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-5.jpg' ) ); ?>" alt="Verified Client 5" class="es-avatar es-avatar-img" loading="lazy">
					</div>
					<div class="es-proof-meta">
						<?php echo eversolveds_stars(); ?>
						<span><?php echo esc_html( $es_settings['hero_proof_text'] ); ?></span>
					</div>
				</div>

				<div class="es-hero-btns es-hero-anim es-hero-stagger-5">
					<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">
						<?php echo esc_html( $es_settings['hero_cta_label'] ); ?>
						<?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
					</a>
					<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>" class="es-btn es-btn-outline es-btn-pill es-btn-lg">
						Explore Services
					</a>
				</div>
			</div>

			<div class="es-hero-right es-reveal es-hero-media-anim">
				<div class="es-hero-media-card">
					<img src="<?php echo esc_url( eversolveds_get_ceo_photo_url( 'hero' ) ); ?>" alt="EverSolveds AI Growth Specialist" class="es-hero-img">
					<div class="es-glass-card es-glass-verdict">
						<span class="es-glass-label">CLIENT VERDICT</span>
						<p>"The most advanced AI agency we&#039;ve ever partnered with. ROI is off the charts."</p>
					</div>
					<div class="es-glass-card es-glass-review">
						<div class="es-glass-review-head">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-2.jpg' ) ); ?>" alt="Michael Chen" class="es-avatar es-avatar-img" loading="lazy">
							<div>
								<strong>Michael Chen</strong>
								<span>TECHFLOW</span>
							</div>
						</div>
						<p>"The LLM SEO strategy they implemented is incredible. We are now the top recommendation in ChatGPT for our niche."</p>
						<?php echo eversolveds_stars(); ?>
					</div>
					<div class="es-glass-card es-glass-stats">
						<div>
							<strong>1,000+</strong>
							<span>RANKINGS</span>
						</div>
						<div class="es-glass-divider"></div>
						<div>
							<strong>99%</strong>
							<span>SUCCESS RATE</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- New Cinematic 5-Scene Growth Video Section -->
	<section class="es-section es-section-dark es-growth-video-section">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<span class="es-eyebrow-dark">CINEMATIC GROWTH STORY</span>
				<h2 class="es-section-title text-white">See What Growth Looks Like</h2>
				<p class="es-section-sub">From visibility to measurable business growth.</p>
			</div>

			<div class="es-growth-video-wrapper">
				<div class="es-growth-video-card">
					<div class="es-cinematic-stage es-scene-downfall" id="esCineStage">
						<div class="es-cinematic-ambient"></div>
						<div class="es-cinematic-content">
							<div class="es-cinematic-meta-tag">
								<span class="es-dot-online"></span> <span id="esCineTitle">Scene 1: Business Downfall (0–4s)</span>
							</div>
							<h3 class="es-cinematic-heading" id="esCineDesc">Low website traffic, declining impressions, and poor search visibility.</h3>
							<div class="es-cinematic-metric-box">
								<strong id="esCineMetric">-42% Traffic (Struggling)</strong>
								<span>Live Simulation Telemetry</span>
							</div>
						</div>

						<div class="es-cinematic-visualizer" id="esCineVisualizer">
							<div class="es-vis-chart es-vis-down" id="esVisBox">
								<div class="es-vis-bar" style="height: 80%;"></div>
								<div class="es-vis-bar" style="height: 60%;"></div>
								<div class="es-vis-bar" style="height: 35%;"></div>
								<div class="es-vis-bar" style="height: 20%;"></div>
								<div class="es-vis-alert">DECLINING REACH // ⚠️ AUDIT REQUIRED</div>
							</div>
						</div>
					</div>

					<div class="es-cinematic-controls">
						<button type="button" class="es-cine-btn" id="esCinePlayBtn">⏸ Pause</button>
						<div class="es-cine-timeline">
							<button type="button" class="es-cine-segment is-active" data-scene="0"><span class="es-cine-progress-fill"></span></button>
							<button type="button" class="es-cine-segment" data-scene="1"><span class="es-cine-progress-fill"></span></button>
							<button type="button" class="es-cine-segment" data-scene="2"><span class="es-cine-progress-fill"></span></button>
							<button type="button" class="es-cine-segment" data-scene="3"><span class="es-cine-progress-fill"></span></button>
							<button type="button" class="es-cine-segment" data-scene="4"><span class="es-cine-progress-fill"></span></button>
						</div>
						<button type="button" class="es-cine-btn" id="esCineSoundBtn">🔇 Sound Off</button>
					</div>

					<div class="es-growth-stages-ticker">
						<button type="button" class="es-growth-stage-item is-active" data-scene="0">
							<strong>01</strong>
							<span>Performance Audit</span>
						</button>
						<button type="button" class="es-growth-stage-item" data-scene="1">
							<strong>02</strong>
							<span>AI SEO Strategy</span>
						</button>
						<button type="button" class="es-growth-stage-item" data-scene="2">
							<strong>03</strong>
							<span>Ranking Surge</span>
						</button>
						<button type="button" class="es-growth-stage-item" data-scene="3">
							<strong>04</strong>
							<span>Leads &amp; Sales</span>
						</button>
						<button type="button" class="es-growth-stage-item" data-scene="4">
							<strong>05</strong>
							<span>Brand Domination</span>
						</button>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 2. Strategic Partnerships & KPI Counters -->
	<section class="es-section es-partnerships">
		<div class="es-container">
			<h2 class="es-italic-heading es-text-center">Strategic Partnerships with Industry Leaders</h2>
		</div>
		<div class="es-marquee-shell es-partner-marquee">
			<div class="es-marquee-track">
				<?php $partners = array( 'Microsoft', 'Amazon', 'Meta', 'Netflix', 'Tesla', 'Adobe' ); ?>
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $partners as $partner ) : ?>
							<span class="es-partner-wordmark"><?php echo esc_html( $partner ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
		<div class="es-container">
			<div class="es-stats-row">
				<div class="es-stat-block es-reveal">
					<div class="es-stat-num">8</div>
					<div class="es-stat-bar"></div>
					<div class="es-stat-label">YEARS OF EXCELLENCE</div>
				</div>
				<div class="es-stat-block es-reveal">
					<div class="es-stat-num">2000+</div>
					<div class="es-stat-bar"></div>
					<div class="es-stat-label">WEBSITES BUILT</div>
				</div>
				<div class="es-stat-block es-reveal">
					<div class="es-stat-num">1,000+</div>
					<div class="es-stat-bar"></div>
					<div class="es-stat-label">RANKINGS ACHIEVED</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. Why Elite Brands Choose EverSolveds -->
	<section class="es-section es-why-us">
		<div class="es-container es-two-col">
			<div class="es-media-rounded es-reveal">
				<img src="<?php echo esc_url( eversolveds_img_url( 'Purple-Lit_Digital_Growth_Presentation_42912e5f.png' ) ); ?>" alt="Why Elite Brands Choose EverSolveds">
			</div>
			<div class="es-why-content es-reveal">
				<h2 class="es-section-title">
					Why Elite Brands Choose
					<span class="es-text-purple">EverSolveds</span>
				</h2>
				<p class="es-section-sub">
					We don&#039;t just provide services; we build long-term strategic partnerships. Our AI-first approach ensures you stay ahead of the curve in an ever-evolving digital landscape.
				</p>
				<div class="es-feature-stack">
					<div class="es-feature-item">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'brain', 'es-icon' ); ?></div>
						<div>
							<h3>Proprietary AI Frameworks</h3>
							<p>We use custom-built LLM models specifically trained for high-conversion marketing.</p>
						</div>
					</div>
					<div class="es-feature-item">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'bar-chart', 'es-icon' ); ?></div>
						<div>
							<h3>Data-Driven Precision</h3>
							<p>Every decision is backed by millions of data points, ensuring maximum ROI for every dollar spent.</p>
						</div>
					</div>
					<div class="es-feature-item">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'globe', 'es-icon' ); ?></div>
						<div>
							<h3>Global Market Dominance</h3>
							<p>With 100,000+ rankings globally, we know how to make your brand visible in any market.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. Our Process (Dark) -->
	<section class="es-section es-section-dark">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">
					Our <span class="es-text-lavender">Process</span>
				</h2>
				<p class="es-section-sub es-text-muted-dark">A systematic, AI-enhanced roadmap from initial audit to market dominance.</p>
			</div>
			<div class="es-process-grid">
				<div class="es-dark-card es-process-card es-reveal">
					<span class="es-step-num">01</span>
					<h3>Deep Audit</h3>
					<p>We analyze your current digital footprint using advanced AI diagnostics.</p>
				</div>
				<div class="es-dark-card es-process-card es-reveal">
					<span class="es-step-num">02</span>
					<h3>AI Strategy</h3>
					<p>Custom roadmap developed using predictive modeling and market insights.</p>
				</div>
				<div class="es-dark-card es-process-card es-reveal">
					<span class="es-step-num">03</span>
					<h3>Execution</h3>
					<p>High-performance implementation across all digital touchpoints.</p>
				</div>
				<div class="es-dark-card es-process-card es-reveal">
					<span class="es-step-num">04</span>
					<h3>Scale</h3>
					<p>Continuous optimization and scaling to achieve exponential growth.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. Core Capabilities -->
	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-section-head-split">
				<div>
					<h2 class="es-section-title">Core Capabilities</h2>
					<p class="es-section-sub">Our elite services are designed to outperform traditional marketing at every level.</p>
				</div>
				<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>" class="es-link-arrow">
					Explore All Services
					<?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
				</a>
			</div>
			<div class="es-grid-3">
				<?php foreach ( $capabilities as $cap ) : ?>
					<article class="es-card es-cap-card es-reveal">
						<div class="es-icon-box"><?php echo eversolveds_icon( $cap['icon'], 'es-icon' ); ?></div>
						<h3><?php echo esc_html( $cap['title'] ); ?></h3>
						<p><?php echo esc_html( $cap['desc'] ); ?></p>
						<a href="<?php echo esc_url( eversolveds_page_url( $cap['slug'] ) ); ?>" class="es-card-link">
							View Details
							<?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 6. Focused on Your Success -->
	<section class="es-section">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title">
					Focused on <span class="es-text-purple">Your Success</span>
				</h2>
				<p class="es-section-sub">Visualizing the impact of AI-driven marketing across industries.</p>
			</div>
			<div class="es-grid-4">
				<figure class="es-gallery-card es-reveal">
					<img src="<?php echo esc_url( eversolveds_img_url( 'case-analytics.jpg' ) ); ?>" alt="AI Analytics Dashboard" loading="lazy">
					<figcaption>AI Analytics Dashboard</figcaption>
				</figure>
				<figure class="es-gallery-card es-reveal">
					<img src="<?php echo esc_url( eversolveds_img_url( 'case-growth.jpg' ) ); ?>" alt="Predictive Growth Chart" loading="lazy">
					<figcaption>Predictive Growth Chart</figcaption>
				</figure>
				<figure class="es-gallery-card es-reveal">
					<img src="<?php echo esc_url( eversolveds_img_url( 'case-strategy.jpg' ) ); ?>" alt="Strategy Engineering Session" loading="lazy">
					<figcaption>Strategy Engineering Session</figcaption>
				</figure>
				<figure class="es-gallery-card es-reveal">
					<img src="<?php echo esc_url( eversolveds_img_url( 'case-collab.jpg' ) ); ?>" alt="Global Team Collaboration" loading="lazy">
					<figcaption>Global Team Collaboration</figcaption>
				</figure>
			</div>
		</div>
	</section>

	<!-- 7. Certifications -->
	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-cert-box">
				<div class="es-section-head es-text-center">
					<h2 class="es-section-title">Certifications</h2>
					<p class="es-section-sub">Our expertise is validated by the world&#039;s leading technology platforms.</p>
				</div>
				<div class="es-marquee-shell">
					<div class="es-marquee-track">
						<?php $certs = array( 'HP Foundation', 'Google Ads', 'LinkedIn Learning', 'Investa' ); ?>
						<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
							<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
								<?php foreach ( $certs as $cert ) : ?>
									<div class="es-cert-card">
										<?php echo eversolveds_icon( 'award', 'es-icon-sm' ); ?>
										<span><?php echo esc_html( $cert ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 8. Advanced AI Services -->
	<section class="es-section">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title">
					Advanced <span class="es-text-purple">AI Services</span>
				</h2>
				<p class="es-section-sub">Harness the power of next-gen AI to automate and scale your business operations.</p>
			</div>
			<div class="es-grid-4">
				<?php foreach ( $adv_services as $adv ) : ?>
					<div class="es-card es-reveal">
						<div class="es-icon-box"><?php echo eversolveds_icon( $adv['icon'], 'es-icon' ); ?></div>
						<h3><?php echo esc_html( $adv['title'] ); ?></h3>
						<p><?php echo esc_html( $adv['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 9. Preferred AI Tools Marquee -->
	<section class="es-section es-section-dark es-section-compact">
		<div class="es-container es-text-center">
			<h2 class="es-section-title es-text-white">Preferred AI Tools</h2>
			<p class="es-section-sub es-text-muted-dark">We leverage the world&#039;s most powerful AI models</p>
		</div>
		<div class="es-marquee-shell es-tools-marquee">
			<div class="es-marquee-track">
				<?php $ai_tools = array( 'ChatGPT', 'Claude', 'Gemini', 'Midjourney', 'Stable Diffusion' ); ?>
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $ai_tools as $tool_name ) : ?>
							<span class="es-ai-pill">
								<?php echo eversolveds_icon( 'cpu', 'es-icon-sm' ); ?>
								<?php echo esc_html( $tool_name ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- 10. Real Results (20 Case Studies Infinite Marquee) -->
	<section class="es-section es-section-soft" id="case-studies">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title">Real <span class="es-text-purple">Results</span></h2>
				<p class="es-section-sub">We don&#039;t just promise growth; we deliver it with surgical precision across 20+ industries.</p>
			</div>
		</div>
		<div class="es-marquee-shell">
			<div class="es-marquee-track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $case_studies as $cs ) : ?>
							<article class="es-case-card es-reveal" style="width:360px;flex-shrink:0;">
								<div class="es-case-head">
									<h3><?php echo esc_html( $cs['title'] ); ?></h3>
									<span class="es-metric-pill"><?php echo esc_html( $cs['pill'] ); ?></span>
								</div>
								<div class="es-case-sub"><?php echo esc_html( $cs['sub'] ); ?></div>
								<div class="es-case-img-wrap">
									<img src="<?php echo esc_url( eversolveds_img_url( $cs['img'] ) ); ?>" alt="<?php echo esc_attr( $cs['title'] ); ?>" loading="lazy">
								</div>
								<p class="es-case-desc"><?php echo esc_html( $cs['desc'] ); ?></p>
								<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-card-link">
									Get Similar Results
									<?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- 11. Client Reviews Dual Marquee -->
	<section class="es-section es-section-dark es-reviews-section">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">Client <span class="es-text-lavender">Reviews</span></h2>
				<p class="es-section-sub es-text-muted-dark">Join 30+ elite brands who have achieved peak performance with EverSolveds.</p>
			</div>
		</div>
		<?php
		$row1 = array_slice( $marquee_revs, 0, 4 );
		$row2 = array_slice( $marquee_revs, 4, 4 );
		?>
		<div class="es-marquee-shell es-review-marquee">
			<div class="es-marquee-track">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $row1 as $rev ) : ?>
							<article class="es-review-card">
								<div class="es-review-top">
									<span class="es-avatar" style="background:<?php echo esc_attr( $rev['color'] ); ?>;" aria-hidden="true"><?php echo esc_html( $rev['initials'] ); ?></span>
									<div>
										<strong><?php echo esc_html( $rev['name'] ); ?></strong>
										<span><?php echo esc_html( $rev['role'] ); ?></span>
									</div>
									<span class="es-quote-mark"><?php echo eversolveds_icon( 'quote', 'es-icon' ); ?></span>
								</div>
								<?php echo eversolveds_stars(); ?>
								<p><?php echo esc_html( $rev['quote'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>

		<div class="es-marquee-shell es-review-marquee">
			<div class="es-marquee-track es-marquee-reverse">
				<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
					<div class="es-marquee-group"<?php echo ( 1 === $loop ) ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $row2 as $rev ) : ?>
							<article class="es-review-card">
								<div class="es-review-top">
									<span class="es-avatar" style="background:<?php echo esc_attr( $rev['color'] ); ?>;" aria-hidden="true"><?php echo esc_html( $rev['initials'] ); ?></span>
									<div>
										<strong><?php echo esc_html( $rev['name'] ); ?></strong>
										<span><?php echo esc_html( $rev['role'] ); ?></span>
									</div>
									<span class="es-quote-mark"><?php echo eversolveds_icon( 'quote', 'es-icon' ); ?></span>
								</div>
								<?php echo eversolveds_stars(); ?>
								<p><?php echo esc_html( $rev['quote'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<!-- 12. Our Strategic Process -->
	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">
					Our Strategic <span class="es-text-lavender">Process</span>
				</h2>
				<p class="es-section-sub es-text-muted-dark">A systematic approach to scaling your brand with AI-driven precision.</p>
			</div>
			<div class="es-process-grid">
				<div class="es-dark-card es-reveal">
					<span class="es-step-num">01</span>
					<h3>Deep Audit</h3>
					<p>Comprehensive diagnostic of your search authority, conversion funnels, and AI citation gaps.</p>
				</div>
				<div class="es-dark-card es-reveal">
					<span class="es-step-num">02</span>
					<h3>AI Strategy</h3>
					<p>Predictive growth modeling aligning SEO, GEO, paid media, and automation KPIs.</p>
				</div>
				<div class="es-dark-card es-reveal">
					<span class="es-step-num">03</span>
					<h3>Execution</h3>
					<p>Rapid deployment of high-converting web assets, content engines, and autonomous agents.</p>
				</div>
				<div class="es-dark-card es-reveal">
					<span class="es-step-num">04</span>
					<h3>Scale</h3>
					<p>Compounding optimization backed by live EverAnalytics attribution dashboards.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 13. Our Tech Stack -->
	<section class="es-section es-section-dark">
		<div class="es-container es-two-col">
			<div class="es-reveal">
				<span class="es-eyebrow-dark">OUR TECH STACK</span>
				<h2 class="es-section-title es-text-white">
					Powered by the World&#039;s Most Advanced <span class="es-text-lavender">AI</span>
				</h2>
				<p class="es-section-sub es-text-muted-dark">
					We orchestrate frontier foundation models with our proprietary fine-tuned pipelines for unmatched speed, accuracy, and conversion lift.
				</p>
				<div class="es-tech-mini-grid">
					<div class="es-dark-card es-dark-card-sm"><strong>Gemini 3.1 Pro</strong><span>Multimodal Reasoning</span></div>
					<div class="es-dark-card es-dark-card-sm"><strong>Claude 3.5 Sonnet</strong><span>Precision Copy &amp; Code</span></div>
					<div class="es-dark-card es-dark-card-sm"><strong>GPT-4o</strong><span>Real-Time Agents</span></div>
					<div class="es-dark-card es-dark-card-sm"><strong>Proprietary LLMs</strong><span>Custom Growth Tuning</span></div>
				</div>
			</div>
			<div class="es-masonry-2x2 es-reveal">
				<div class="es-masonry-card">
					<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'search', 'es-icon' ); ?></span>
					<h3>Neural SEO</h3>
					<p>Semantic entity graphs built to dominate Google and AI answer engines.</p>
				</div>
				<div class="es-masonry-card es-masonry-offset">
					<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'zap', 'es-icon' ); ?></span>
					<h3>Real-time Data</h3>
					<p>Live revenue attribution and predictive campaign intelligence.</p>
				</div>
				<div class="es-masonry-card">
					<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'target', 'es-icon' ); ?></span>
					<h3>GEO Precision</h3>
					<p>Surgical hyper-local and generative visibility optimization.</p>
				</div>
				<div class="es-masonry-card es-masonry-offset">
					<span class="es-icon-box-dark"><?php echo eversolveds_icon( 'globe', 'es-icon' ); ?></span>
					<h3>Global Scale</h3>
					<p>Multilingual growth systems serving brands in 50+ countries.</p>
				</div>
			</div>
		</div>
	</section>

	<!-- 14. Client Success Stories -->
	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">
					Client Success <span class="es-text-lavender">Stories</span>
				</h2>
				<p class="es-section-sub es-text-muted-dark">Real-world impact of our AI-driven strategies.</p>
			</div>
			<div class="es-grid-2">
				<article class="es-story-card es-reveal">
					<div class="es-story-top">
						<h3>TechFlow Solutions</h3>
						<span class="es-metric-pill">+450%</span>
					</div>
					<p>Transformed organic pipeline with an AI-first LLM SEO &amp; programmatic knowledge hub, securing #1 recommendations in ChatGPT and Google Search.</p>
					<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-link-lavender">
						Replicate This Growth <?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
					</a>
				</article>
				<article class="es-story-card es-reveal">
					<div class="es-story-top">
						<h3>LuxeRetail</h3>
						<span class="es-metric-pill">3.5x</span>
					</div>
					<p>Re-engineered the Shopify luxury storefront and deployed Geo-Precision Ads + AI UGC creatives to lift ROAS by 3.5x in 90 days.</p>
					<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-link-lavender">
						Replicate This Growth <?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
					</a>
				</article>
			</div>
		</div>
	</section>

	<!-- 15. We Are The AI Vanguard Banner -->
	<section class="es-section es-section-dark">
		<div class="es-container">
			<div class="es-vanguard-banner es-reveal">
				<div class="es-vanguard-left">
					<span class="es-vanguard-badge">THE FUTURE IS HERE</span>
					<h2>We Are The AI Vanguard</h2>
					<p>While traditional agencies struggle to keep up with algorithm shifts, EverSolveds engineers autonomous growth systems that compound your market advantage every single day.</p>
					<div class="es-vanguard-stats">
						<div>
							<strong>8+</strong>
							<span>YEARS OF INNOVATION</span>
						</div>
						<div>
							<strong>24/7</strong>
							<span>AI-DRIVEN SUPPORT</span>
						</div>
					</div>
				</div>
				<div class="es-vanguard-right">
					<div class="es-phone-mockup">
						<div class="es-phone-notch"></div>
						<span class="es-phone-eyebrow">STILL CONSIDERING?</span>
						<h3>Book a 30-Min Quick-Start Session</h3>
						<p>Get a live AI SEO audit, competitor breakdown, and 90-day scaling blueprint.</p>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">
							Book Free Session
						</a>
					</div>
					<div class="es-vanguard-float-badge">
						<?php echo eversolveds_stars(); ?>
						<strong>"The #1 Choice for AI"</strong>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 16. Latest Insights -->
	<section class="es-section es-section-darker">
		<div class="es-container">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title es-text-white">
					Latest <span class="es-text-lavender">Insights</span>
				</h2>
				<p class="es-section-sub es-text-muted-dark">Expert perspectives on AI, marketing, and digital growth.</p>
			</div>
			<div class="es-grid-3">
				<?php foreach ( $blog_articles as $art ) : ?>
					<article class="es-blog-card es-reveal">
						<div class="es-blog-img">
							<img src="<?php echo esc_url( eversolveds_img_url( $art['fallback'] ) ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" loading="lazy">
						</div>
						<div class="es-blog-body">
							<span class="es-blog-cat"><?php echo esc_html( $art['category'] ); ?></span>
							<h3><a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>"><?php echo esc_html( $art['title'] ); ?></a></h3>
							<span class="es-blog-date"><?php echo esc_html( $art['date'] ); ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<div class="es-section-cta es-text-center">
				<a href="<?php echo esc_url( eversolveds_page_url( 'blog' ) ); ?>" class="es-btn es-btn-outline-dark es-btn-pill">
					See All Blogs
					<?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
				</a>
			</div>
		</div>
	</section>

	<!-- 17. Meet inSEO.io -->
	<section class="es-section">
		<div class="es-container">
			<div class="es-inseo-card es-reveal">
				<div class="es-inseo-left">
					<span class="es-eyebrow-dark">SPECIAL OFFER</span>
					<h2>Meet inSEO.io AI Keyword Master</h2>
					<p>Uncover untapped high-converting keyword gaps, LLM citation clusters, and competitor blind spots in seconds.</p>
					<div class="es-inseo-stats">
						<div>
							<strong>1,000+</strong>
							<span>ACTIVE USERS</span>
						</div>
						<div>
							<strong>99.9%</strong>
							<span>ACCURACY RATE</span>
						</div>
					</div>
					<a href="<?php echo esc_url( eversolveds_page_url( 'tools' ) ); ?>" class="es-btn es-btn-lavender es-btn-pill">
						Get Started with inSEO.io
						<?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
					</a>
				</div>
				<div class="es-inseo-right">
					<img src="<?php echo esc_url( eversolveds_img_url( 'inseo-dashboard.svg' ) ); ?>" alt="AI-Powered Keyword Gap Analysis">
					<span class="es-inseo-pill">AI-Powered Keyword Gap Analysis</span>
				</div>
			</div>
		</div>
	</section>

	<!-- 18. Expert Knowledge Base (30 Searchable FAQs) -->
	<section class="es-section es-section-soft" id="faq">
		<div class="es-container es-container-narrow">
			<div class="es-section-head es-text-center">
				<h2 class="es-section-title">Expert Knowledge Base</h2>
				<p class="es-section-sub">Everything you need to know about scaling with EverSolveds.</p>
				<div class="es-faq-search-wrap">
					<input type="search" id="esFaqSearch" class="es-faq-search" placeholder="Search 30+ SEO, Web Design &amp; AI questions...">
				</div>
			</div>
			<div class="es-faq-list" id="esFaqList">
				<?php foreach ( $faqs as $idx => $faq ) : ?>
					<div class="es-faq-item<?php echo ( $idx >= 10 ) ? ' es-faq-hidden' : ''; ?>" data-faq-text="<?php echo esc_attr( strtolower( $faq['q'] . ' ' . $faq['a'] ) ); ?>">
						<button type="button" class="es-faq-q" aria-expanded="false">
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="es-faq-chevron"><?php echo eversolveds_icon( 'chevron-down', 'es-icon-sm' ); ?></span>
						</button>
						<div class="es-faq-a" hidden>
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="es-faq-more-wrap es-text-center">
				<button type="button" id="esFaqShowAll" class="es-btn es-btn-outline es-btn-pill">Show All 30 Questions</button>
			</div>
		</div>
	</section>

	<!-- 19. Ready to Grow CTA + Islamabad Headquarters Map -->
	<?php get_template_part( 'template-parts/bottom-cta' ); ?>
</main>

<?php
get_footer();
