<?php
/**
 * Template Name: Service Detail Page
 * Renders both Template A (Dark Purple Authority) and Template B (Light Creative Studio) for all 23 service pages.
 *
 * @package EverSolveds
 */

get_header();

$es_settings = eversolveds_get_settings();
$catalog     = eversolveds_get_services_catalog();
$post_obj    = get_post();
$slug        = ( $post_obj instanceof WP_Post ) ? $post_obj->post_name : 'ai-seo';

if ( ! isset( $catalog[ $slug ] ) ) {
	$slug = 'ai-seo';
}

$service       = $catalog[ $slug ];
$layout        = isset( $service['layout'] ) ? $service['layout'] : 'A';
$blog_articles = array_slice( eversolveds_get_blog_articles(), 0, 3 );

$service_faqs = array(
	array(
		'q' => 'How long does SEO take to show results?',
		'a' => 'Technical wins and early AI citation lifts often appear within 30 to 45 days, while compounding organic traffic and top-3 commercial rankings accelerate between months 3 and 6.',
	),
	array(
		'q' => 'What is LLM SEO?',
		'a' => 'Generative Engine Optimization (GEO) optimizes your brand entities, structured schema, and authoritative citations so ChatGPT, Claude, Perplexity, and Google Gemini recommend your business first.',
	),
	array(
		'q' => 'What is a technical SEO audit?',
		'a' => 'A deep AI-assisted diagnostic covering crawlability, Core Web Vitals, site architecture, indexation, canonicalization, and JSON-LD schema markup.',
	),
	array(
		'q' => 'Do you offer international SEO?',
		'a' => 'Yes. We engineer multilingual hreflang setups, localized keyword intent, and regional authority signals for brands scaling across 50+ countries.',
	),
	array(
		'q' => 'How do you measure SEO success?',
		'a' => 'We track qualified organic revenue, commercial keyword rankings, AI/LLM brand citation share, conversion rates, and live attribution inside EverAnalytics.',
	),
	array(
		'q' => 'What is the difference between SEO and SEM?',
		'a' => 'SEO builds compounding, long-term organic and AI-engine visibility, while SEM (Geo-Precision Paid Ads) delivers immediate targeted traffic.',
	),
	array(
		'q' => 'How often do you provide SEO reports?',
		'a' => 'Clients get 24/7 live dashboard access plus detailed bi-weekly or monthly executive reports.',
	),
	array(
		'q' => 'What is the importance of mobile SEO?',
		'a' => 'Google uses mobile-first indexing — fast mobile load times and responsive UX directly govern rankings and conversions.',
	),
	array(
		'q' => 'Do you offer SEO for startups?',
		'a' => 'Yes. We build lean, high-impact SEO foundations targeting quick-win commercial queries while scaling authority.',
	),
	array(
		'q' => 'Is SEO included in web design?',
		'a' => 'Every website we build includes technical on-page SEO fundamentals, clean semantic HTML, fast loading, XML sitemaps, and schema.',
	),
);

$initial_faq_questions = wp_list_pluck( $service_faqs, 'q' );
$all_service_faqs      = $service_faqs;
foreach ( eversolveds_get_faqs_data() as $kb_faq ) {
	if ( ! in_array( $kb_faq['q'], $initial_faq_questions, true ) ) {
		$all_service_faqs[]      = $kb_faq;
		$initial_faq_questions[] = $kb_faq['q'];
	}
}
foreach ( eversolveds_get_service_extra_faqs_data() as $extra_faq ) {
	if ( ! in_array( $extra_faq['q'], $initial_faq_questions, true ) ) {
		$all_service_faqs[]      = $extra_faq;
		$initial_faq_questions[] = $extra_faq['q'];
	}
}

$schema_graph = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'Service',
			'name'        => $service['title'],
			'description' => $service['desc'],
			'provider'    => array(
				'@type' => 'Organization',
				'name'  => 'EverSolveds AI Marketing Agency',
				'url'   => home_url( '/' ),
			),
			'areaServed'  => 'Worldwide',
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => eversolveds_page_url( 'services' ) ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => $service['crumb'], 'item' => eversolveds_page_url( $slug ) ),
			),
		),
	),
);
?>

<main id="primary">
	<script type="application/ld+json"><?php echo wp_json_encode( $schema_graph ); ?></script>

	<?php if ( 'B' === $layout ) : ?>
		<!-- Template B: Light Creative Studio Layout -->
		<section class="es-section es-srv-light-hero">
			<div class="es-container es-text-center es-container-narrow">
				<nav class="es-breadcrumbs es-breadcrumbs-light" aria-label="Breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>/</span>
					<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>">Services</a> <span>/</span>
					<span><?php echo esc_html( $service['crumb'] ); ?></span>
				</nav>
				<span class="es-eyebrow-pill"><?php echo esc_html( $service['eyebrow'] ); ?></span>
				<h1 class="es-hero-title"><?php echo esc_html( $service['title'] ); ?></h1>
				<p class="es-section-sub" style="margin:0 auto 28px;max-width:680px;"><?php echo esc_html( $service['desc'] ); ?></p>
			</div>
		</section>

		<?php if ( ! empty( $service['hub_cards'] ) ) : ?>
			<section class="es-section es-section-soft" style="padding-top:40px;padding-bottom:40px;">
				<div class="es-container">
					<div class="es-grid-2">
						<?php foreach ( $service['hub_cards'] as $hc ) : ?>
							<article class="es-card">
								<span class="es-eyebrow-pill"><?php echo esc_html( $hc['eyebrow'] ); ?></span>
								<h3><?php echo esc_html( $hc['title'] ); ?></h3>
								<p><?php echo esc_html( $hc['desc'] ); ?></p>
								<a href="<?php echo esc_url( eversolveds_page_url( $hc['slug'] ) ); ?>" class="es-card-link">
									<?php echo esc_html( $hc['cta'] ); ?> <?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $service['deliverables'] ) ) : ?>
			<section class="es-section" style="padding-top:24px;">
				<div class="es-container">
					<div class="es-grid-2">
						<?php foreach ( $service['deliverables'] as $del ) : ?>
							<article class="es-card es-deliverable-card">
								<h2><?php echo esc_html( $del['title'] ); ?></h2>
								<p><?php echo esc_html( $del['desc'] ); ?></p>
								<ul class="es-service-checklist" style="margin:22px 0 28px;">
									<?php foreach ( $del['items'] as $item ) : ?>
										<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span><?php echo esc_html( $item ); ?></span></li>
									<?php endforeach; ?>
								</ul>
								<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-purple es-btn-pill">
									Get Started <?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<section class="es-section es-section-soft">
			<div class="es-container">
				<div class="es-section-head es-text-center">
					<h2 class="es-section-title">Our <span class="es-text-purple">Process</span></h2>
					<p class="es-section-sub">How we turn raw footage into digital gold.</p>
				</div>
				<div class="es-grid-4">
					<div class="es-card es-text-center">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'box', 'es-icon-md' ); ?></div>
						<h3>Upload</h3>
						<p>Send us your raw footage via our secure portal.</p>
					</div>
					<div class="es-card es-text-center">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'cpu', 'es-icon-md' ); ?></div>
						<h3>AI Analysis</h3>
						<p>We use AI to identify key moments and hooks.</p>
					</div>
					<div class="es-card es-text-center">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'film', 'es-icon-md' ); ?></div>
						<h3>Elite Edit</h3>
						<p>Our human editors craft the final masterpiece.</p>
					</div>
					<div class="es-card es-text-center">
						<div class="es-icon-box"><?php echo eversolveds_icon( 'check', 'es-icon-md' ); ?></div>
						<h3>Review</h3>
						<p>Unlimited revisions until you are 100% satisfied.</p>
					</div>
				</div>
			</div>
		</section>

		<section class="es-section">
			<div class="es-container">
				<div class="es-section-head es-text-center">
					<h2 class="es-section-title">Recent <span class="es-text-purple">Work</span></h2>
				</div>
				<div class="es-grid-3">
					<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
						<div class="es-viral-card">
							<img src="<?php echo esc_url( eversolveds_img_url( 'case-' . $i . '.svg' ) ); ?>" alt="Viral Campaign #<?php echo esc_attr( $i ); ?>" loading="lazy">
							<div class="es-viral-overlay">
								<span class="es-metric-pill">2.4M+ Views • 15% CTR</span>
								<h3>Viral Campaign #<?php echo esc_html( $i ); ?></h3>
							</div>
						</div>
					<?php endfor; ?>
				</div>
				<div class="es-bottom-cta" style="margin-top:64px;margin-bottom:0;">
					<h2>Ready to Go Viral?</h2>
					<p>Stop wasting hours in the edit suite. Let EverSolveds handle your production while you focus on creating.</p>
					<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-white es-btn-pill es-btn-lg">Book Your Video Strategy</a>
				</div>
			</div>
		</section>

	<?php else : ?>
		<!-- Template A: Dark Purple Authority Hero Layout -->
		<section class="es-section es-srv-dark-hero">
			<div class="es-container">
				<nav class="es-breadcrumbs es-breadcrumbs-dark" aria-label="Breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> <span>/</span>
					<a href="<?php echo esc_url( eversolveds_page_url( 'services' ) ); ?>">Services</a> <span>/</span>
					<span><?php echo esc_html( $service['crumb'] ); ?></span>
				</nav>
				<div class="es-two-col">
					<div>
						<span class="es-eyebrow-dark"><?php echo esc_html( $service['eyebrow'] ); ?></span>
						<h1 class="es-hero-title es-text-white"><?php echo esc_html( $service['title'] ); ?></h1>
						<p class="es-section-sub es-text-muted-dark" style="margin-bottom:28px;"><?php echo esc_html( $service['desc'] ); ?></p>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg">
							Book a Strategy Call <?php echo eversolveds_icon( 'arrow-right', 'es-icon-sm' ); ?>
						</a>
					</div>
					<div class="es-media-rounded">
						<img src="<?php echo esc_url( eversolveds_img_url( $service['img'] ) ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>">
					</div>
				</div>
			</div>
		</section>

		<?php if ( ! empty( $service['children'] ) ) : ?>
			<section class="es-section es-section-darker">
				<div class="es-container">
					<div class="es-section-head es-text-center">
						<h2 class="es-section-title es-text-white"><?php echo esc_html( $service['crumb'] ); ?> <span class="es-text-lavender">Specializations</span></h2>
					</div>
					<div class="es-grid-3">
						<?php foreach ( $service['children'] as $child ) : ?>
							<article class="es-dark-card">
								<span class="es-blog-cat"><?php echo esc_html( $child['label'] ); ?></span>
								<h3><?php echo esc_html( $child['title'] ); ?></h3>
								<p style="margin-bottom:16px;"><?php echo esc_html( $child['desc'] ); ?></p>
								<a href="<?php echo esc_url( eversolveds_page_url( $child['slug'] ) ); ?>" class="es-link-lavender">
									View <?php echo esc_html( $child['title'] ); ?> <?php echo eversolveds_icon( 'arrow-right', 'es-icon-xs' ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- Key Benefits & Our Process -->
		<section class="es-section es-section-dark">
			<div class="es-container es-grid-2">
				<div class="es-dark-card">
					<h2 class="es-text-white">Key Benefits</h2>
					<ul class="es-check-benefits">
						<?php foreach ( $service['benefits'] as $ben ) : ?>
							<li><?php echo eversolveds_icon( 'check', 'es-icon-sm' ); ?> <span><?php echo esc_html( $ben ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="es-dark-card">
					<h2 class="es-text-white">Our Process</h2>
					<ol class="es-srv-steps">
						<?php foreach ( $service['steps'] as $s_idx => $step_name ) : ?>
							<li><span class="es-srv-step-circle"><?php echo esc_html( $s_idx + 1 ); ?></span> <strong><?php echo esc_html( $step_name ); ?></strong></li>
						<?php endforeach; ?>
					</ol>
				</div>
			</div>
		</section>

		<!-- Latest Insights -->
		<section class="es-section es-section-darker">
			<div class="es-container">
				<div class="es-section-head es-text-center">
					<h2 class="es-section-title es-text-white">Latest <span class="es-text-lavender">Insights</span></h2>
					<p class="es-section-sub es-text-muted-dark">Expert perspectives on <?php echo esc_html( $service['crumb'] ); ?> and AI marketing.</p>
				</div>
				<div class="es-grid-3">
					<?php foreach ( $blog_articles as $art ) : ?>
						<article class="es-blog-card">
							<div class="es-blog-img">
								<img src="<?php echo esc_url( eversolveds_img_url( $art['img'] ) ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" loading="lazy">
							</div>
							<div class="es-blog-body">
								<span class="es-blog-cat"><?php echo esc_html( $art['category'] ); ?></span>
								<h3><?php echo esc_html( $art['title'] ); ?></h3>
								<span class="es-blog-date"><?php echo esc_html( $art['date'] ); ?></span>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Service FAQs (10 Initially Visible + Show More) -->
		<section class="es-section es-section-dark">
			<div class="es-container es-container-narrow">
				<div class="es-section-head es-text-center">
					<h2 class="es-section-title es-text-white">Service <span class="es-text-lavender">FAQs</span></h2>
					<p class="es-section-sub es-text-muted-dark">Everything you need to know about our <?php echo esc_html( $service['crumb'] ); ?> approach.</p>
				</div>
				<div class="es-faq-list" id="esFaqList">
					<?php foreach ( $all_service_faqs as $s_idx => $s_faq ) : ?>
						<div class="es-faq-item<?php echo ( $s_idx >= 10 ) ? ' es-faq-hidden' : ''; ?>">
							<button type="button" class="es-faq-q" aria-expanded="false">
								<span><?php echo esc_html( $s_faq['q'] ); ?></span>
								<span class="es-faq-chevron"><?php echo eversolveds_icon( 'chevron-down', 'es-icon-sm' ); ?></span>
							</button>
							<div class="es-faq-a" hidden><p><?php echo esc_html( $s_faq['a'] ); ?></p></div>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $all_service_faqs ) > 10 ) : ?>
					<div class="es-faq-more-wrap es-text-center">
						<button type="button" id="esFaqShowAll" class="es-btn es-btn-outline-dark es-btn-pill" data-initial-count="10" data-more-label="Show More" data-less-label="Show Less">Show More</button>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<!-- Bottom CEO CTA Card -->
		<section class="es-section es-section-darker">
			<div class="es-container es-container-narrow">
				<div class="es-dark-card es-text-center" style="padding:48px 32px;border-color:rgba(192,132,252,0.35);">
					<img src="<?php echo esc_url( eversolveds_get_ceo_photo_url( 'portrait' ) ); ?>" alt="<?php echo esc_attr( $es_settings['ceo_name'] ); ?>" style="width:76px;height:76px;border-radius:50%;object-fit:cover;margin:0 auto 12px;border:2px solid var(--es-lavender);">
					<div style="font-weight:700;color:#fff;"><?php echo esc_html( $es_settings['ceo_name'] ); ?></div>
					<div class="es-blog-cat" style="margin-bottom:16px;">CEO &amp; FOUNDER</div>
					<h2 class="es-section-title es-text-white">Ready to <?php echo esc_html( $service['cta_verb'] ); ?>?</h2>
					<p class="es-section-sub es-text-muted-dark" style="margin:0 auto 26px;max-width:580px;">
						Join 10,000+ businesses that have scaled their revenue with our AI-driven strategies. Let&#039;s build your digital future together.
					</p>
					<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-lg" style="margin-bottom:22px;">
						Book a Strategy Call Now
					</a>
					<div class="es-social-proof" style="justify-content:center;margin-bottom:0;">
						<div class="es-avatar-stack">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-1.jpg' ) ); ?>" alt="Client" class="es-avatar es-avatar-img" loading="lazy">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-2.jpg' ) ); ?>" alt="Client" class="es-avatar es-avatar-img" loading="lazy">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-3.jpg' ) ); ?>" alt="Client" class="es-avatar es-avatar-img" loading="lazy">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-4.jpg' ) ); ?>" alt="Client" class="es-avatar es-avatar-img" loading="lazy">
							<img src="<?php echo esc_url( eversolveds_img_url( 'avatar-5.jpg' ) ); ?>" alt="Client" class="es-avatar es-avatar-img" loading="lazy">
						</div>
						<span class="es-text-muted-dark" style="font-size:0.86rem;font-weight:600;">Trusted by 500+ Enterprises</span>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
