<?php
/**
 * Complete 1:1 Data Registry matching EverSolveds.com
 *
 * @package EverSolveds
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mega Menu categories and links.
 */
function eversolveds_get_megamenu_columns() {
	return array(
		array(
			'title' => 'SEO',
			'slug'  => 'seo',
			'items' => array(
				array( 'slug' => 'seo-services', 'label' => 'SEO Services' ),
				array( 'slug' => 'ai-seo', 'label' => 'AI SEO' ),
				array( 'slug' => 'llm-seo', 'label' => 'LLM SEO' ),
				array( 'slug' => 'agency-seo', 'label' => 'Agency SEO' ),
				array( 'slug' => 'enterprise-seo', 'label' => 'Enterprise SEO' ),
				array( 'slug' => 'ecommerce-seo', 'label' => 'E-commerce SEO' ),
				array( 'slug' => 'local-seo', 'label' => 'Local SEO' ),
				array( 'slug' => 'international-seo', 'label' => 'International SEO' ),
			),
		),
		array(
			'title' => 'WEBSITE DESIGN & DEVELOPMENT',
			'slug'  => 'website-design-development',
			'items' => array(
				array( 'slug' => 'wordpress', 'label' => 'WordPress' ),
				array( 'slug' => 'shopify', 'label' => 'Shopify' ),
				array( 'slug' => 'custom-react', 'label' => 'Custom React' ),
				array( 'slug' => 'landing-pages', 'label' => 'Landing Pages' ),
			),
		),
		array(
			'title' => 'AI SERVICES',
			'slug'  => 'ai-services',
			'items' => array(
				array( 'slug' => 'chatbots', 'label' => 'Chatbots' ),
				array( 'slug' => 'customer-support-systems', 'label' => 'Customer Support Systems' ),
				array( 'slug' => 'product-creation-tools', 'label' => 'Product Creation Tools' ),
				array( 'slug' => 'ugc-generation', 'label' => 'UGC Generation' ),
			),
		),
		array(
			'title' => 'CREATIVE',
			'slug'  => 'creative',
			'items' => array(
				array( 'slug' => 'video-editing', 'label' => 'Video Editing' ),
				array( 'slug' => 'social-media-content', 'label' => 'Social Media Content' ),
			),
		),
	);
}

/**
 * 8 Core Capabilities on Homepage & Services Page.
 */
function eversolveds_get_core_capabilities() {
	return array(
		array( 'icon' => 'search', 'title' => 'AI-Powered SEO', 'desc' => 'Advanced search engine optimization using proprietary AI models to dominate rankings.', 'anchor' => 'ai-powered-seo', 'slug' => 'ai-seo' ),
		array( 'icon' => 'brain', 'title' => 'LLM SEO', 'desc' => 'Optimize your brand for visibility in AI models like ChatGPT, Claude, and Gemini.', 'anchor' => 'llm-seo', 'slug' => 'llm-seo' ),
		array( 'icon' => 'target', 'title' => 'Geo-Precision Ads', 'desc' => 'Hyper-local and global digital advertising with surgical precision.', 'anchor' => 'geo-precision-ads', 'slug' => 'geo-precision-ads' ),
		array( 'icon' => 'mic', 'title' => 'AI Voice Agent', 'desc' => 'Human-like AI voice assistants for 24/7 customer support and outbound sales.', 'anchor' => 'ai-voice-agent', 'slug' => 'chatbots' ),
		array( 'icon' => 'layout', 'title' => 'Premium Web Design', 'desc' => 'High-converting, luxury websites designed for the modern AI era.', 'anchor' => 'premium-web-design', 'slug' => 'website-design-development' ),
		array( 'icon' => 'video', 'title' => 'Video Editing', 'desc' => 'Professional video editing for short-form and long-form content.', 'anchor' => 'video-editing', 'slug' => 'video-editing' ),
		array( 'icon' => 'pen-tool', 'title' => 'EverWriter AI', 'desc' => 'The ultimate AI content engine for enterprise marketing teams.', 'anchor' => 'everwriter-ai', 'slug' => 'product-creation-tools' ),
		array( 'icon' => 'bar-chart', 'title' => 'EverAnalytics', 'desc' => 'Predictive marketing analytics that tells you what happens next.', 'anchor' => 'everanalytics', 'slug' => 'tools' ),
	);
}

/**
 * 4 Advanced AI Services cards.
 */
function eversolveds_get_advanced_ai_services() {
	return array(
		array( 'icon' => 'bot', 'title' => 'Chatbots', 'desc' => 'Intelligent conversational agents that handle customer queries 24/7.' ),
		array( 'icon' => 'headphones', 'title' => 'Customer Support Systems', 'desc' => 'Automated support ticketing and resolution systems powered by LLMs.' ),
		array( 'icon' => 'cpu', 'title' => 'Product Creation Tools', 'desc' => 'AI-driven tools to help you ideate and create digital products faster.' ),
		array( 'icon' => 'video', 'title' => 'UGC Generation', 'desc' => 'Scaling user-generated content using AI-enhanced video and image tools.' ),
	);
}

/**
 * 20 Case Studies (Real Results Marquee).
 */
function eversolveds_get_case_studies_data() {
	return array(
		array( 'title' => 'TechFlow Solutions', 'pill' => '+450%', 'sub' => '450% INCREASE IN ORGANIC TRAFFIC', 'desc' => 'Engineered a full LLM SEO & programmatic content architecture that captured #1 AI citations across 180 enterprise keywords.', 'img' => 'case-analytics.jpg', 'fallback' => 'case-1.svg' ),
		array( 'title' => 'LuxeRetail', 'pill' => '3.5x', 'sub' => '3.5X ROAS IMPROVEMENT', 'desc' => 'Rebuilt the Shopify storefront with predictive ad targeting and conversion-focused product pages.', 'img' => 'case-growth.jpg', 'fallback' => 'case-2.svg' ),
		array( 'title' => 'Global Logistics', 'pill' => '+120%', 'sub' => '120% EFFICIENCY GAIN', 'desc' => 'Deployed custom AI dispatch chatbots and automated quote pipelines across 14 regional hubs.', 'img' => 'case-strategy.jpg', 'fallback' => 'case-3.svg' ),
		array( 'title' => 'EcoStay Rentals', 'pill' => '+200%', 'sub' => '200% BOOKING INCREASE', 'desc' => 'Combined geo-precision ads with local SEO clusters to dominate seasonal hospitality searches.', 'img' => 'case-collab.jpg', 'fallback' => 'case-4.svg' ),
		array( 'title' => 'Aura Cosmetics', 'pill' => '5x', 'sub' => '5X BRAND VISIBILITY', 'desc' => 'Scaled AI-enhanced UGC video campaigns and influencer short-form editing across TikTok and Instagram.', 'img' => 'case-analytics.jpg', 'fallback' => 'case-1.svg' ),
		array( 'title' => 'Swift Delivery', 'pill' => '-40%', 'sub' => '40% COST REDUCTION', 'desc' => 'Automated tier-1 customer support with an AI Voice Agent handling 12,000+ monthly tracking inquiries.', 'img' => 'case-growth.jpg', 'fallback' => 'case-2.svg' ),
		array( 'title' => 'Bright Future Edu', 'pill' => '+300%', 'sub' => '300% LEAD GROWTH', 'desc' => 'Launched high-converting admissions funnels backed by predictive audience scoring and search dominance.', 'img' => 'case-strategy.jpg', 'fallback' => 'case-3.svg' ),
		array( 'title' => 'Urban Living', 'pill' => '+150%', 'sub' => '150% ENGAGEMENT BOOST', 'desc' => 'Redesigned the property showcase platform with interactive AI neighborhood guides and rich media.', 'img' => 'case-collab.jpg', 'fallback' => 'case-4.svg' ),
		array( 'title' => 'Data Stream', 'pill' => '99%', 'sub' => '99% ACCURACY RATE', 'desc' => 'Implemented EverAnalytics predictive attribution dashboards for real-time B2B pipeline forecasting.', 'img' => 'case-analytics.jpg', 'fallback' => 'case-1.svg' ),
		array( 'title' => 'NextGen Tech', 'pill' => '10x', 'sub' => '10X SCALING SPEED', 'desc' => 'Accelerated enterprise content production using EverWriter AI with strict brand-voice guardrails.', 'img' => 'case-growth.jpg', 'fallback' => 'case-2.svg' ),
		array( 'title' => 'TrendSetter Fashion', 'pill' => '+25%', 'sub' => '25% AOV INCREASE', 'desc' => 'Integrated AI style-recommendation chat assistants and personalized cart-recovery flows.', 'img' => 'case-strategy.jpg', 'fallback' => 'case-3.svg' ),
		array( 'title' => 'Moore Media', 'pill' => '+500%', 'sub' => '500% SUBSCRIBER GROWTH', 'desc' => 'Built a viral short-form video editing factory delivering 60 high-retention reels every month.', 'img' => 'case-collab.jpg', 'fallback' => 'case-4.svg' ),
		array( 'title' => 'Anderson Group', 'pill' => '2.5x', 'sub' => '2.5X CONVERSION RATE', 'desc' => 'Overhauled corporate landing pages with luxury serif typography and interactive ROI estimators.', 'img' => 'case-analytics.jpg', 'fallback' => 'case-1.svg' ),
		array( 'title' => 'Thomas Tools', 'pill' => '-80%', 'sub' => '80% FASTER SUPPORT', 'desc' => 'Trained a technical LLM knowledge assistant on 4,000+ SKU manuals for instant buyer answers.', 'img' => 'case-growth.jpg', 'fallback' => 'case-2.svg' ),
		array( 'title' => 'Jackson Jewelry', 'pill' => 'Top 1%', 'sub' => 'LUXURY BRAND DOMINANCE', 'desc' => 'Secured top organic and ChatGPT recommendations for bespoke diamond collections nationwide.', 'img' => 'case-strategy.jpg', 'fallback' => 'case-3.svg' ),
		array( 'title' => 'White SaaS', 'pill' => '1000+', 'sub' => '1000+ NEW SIGNUPS', 'desc' => 'Executed a multi-channel GEO & paid search blitz that drove qualified trials at 42% lower CAC.', 'img' => 'case-collab.jpg', 'fallback' => 'case-4.svg' ),
		array( 'title' => 'Harris Health', 'pill' => '100%', 'sub' => 'ZERO MISSED APPOINTMENTS', 'desc' => 'Deployed 24/7 HIPAA-aware AI booking & reminder voice agents across 6 clinics.', 'img' => 'case-analytics.jpg', 'fallback' => 'case-1.svg' ),
		array( 'title' => 'Martin Design', 'pill' => 'Gold', 'sub' => 'AWARD-WINNING PORTFOLIO', 'desc' => 'Crafted a custom React & WordPress hybrid showcase that doubled inbound enterprise RFPs.', 'img' => 'case-growth.jpg', 'fallback' => 'case-2.svg' ),
		array( 'title' => 'Thompson Travel', 'pill' => '15 Countries', 'sub' => 'GLOBAL MARKET EXPANSION', 'desc' => 'Rolled out multilingual international SEO hubs targeting luxury eco-tourism itineraries.', 'img' => 'case-strategy.jpg', 'fallback' => 'case-3.svg' ),
		array( 'title' => 'Garcia Gifts', 'pill' => '10M Views', 'sub' => 'VIRAL HOLIDAY CAMPAIGN', 'desc' => 'Combined AI-scripted UGC hooks with precision retargeting for a record-breaking Q4.', 'img' => 'case-collab.jpg', 'fallback' => 'case-4.svg' ),
	);
}

/**
 * All 10 Verified Client Reviews (matching /reviews/ and homepage marquees).
 */
function eversolveds_get_reviews_data() {
	return array(
		array( 'initials' => 'SJ', 'color' => '#7E22CE', 'name' => 'Sarah Jenkins', 'role' => 'CEO @ LuxeFashion', 'quote' => '"EverSolveds transformed our Shopify store. Our conversion rate jumped by 150% in just 30 days. The AI-driven insights are a complete game-changer."', 'short' => '"EverSolveds transformed our Shopify store. Our conversion rate jumped by…"' ),
		array( 'initials' => 'MC', 'color' => '#2563EB', 'name' => 'Michael Chen', 'role' => 'Chief Growth Officer @ TechFlow', 'quote' => '"The LLM SEO strategy they implemented is incredible. We are now the top recommendation in ChatGPT for our niche. Truly unmatched expertise."', 'short' => '"The LLM SEO strategy they implemented is incredible. We are now the…"' ),
		array( 'initials' => 'ER', 'color' => '#DB2777', 'name' => 'Elena Rodriguez', 'role' => 'Founder @ EcoStay', 'quote' => '"Our organic traffic has tripled since working with their AI SEO team. The technical audits were thorough and the results speak for themselves."', 'short' => '"Our organic traffic has tripled since working with their AI SEO team. The technical…"' ),
		array( 'initials' => 'DS', 'color' => '#059669', 'name' => 'David Smith', 'role' => 'E-commerce Manager @ GearUp', 'quote' => '"Deploying their Geo-Precision Ads and AI product optimization lifted our ROAS dramatically while cutting wasted ad spend."', 'short' => '"Deploying their Geo-Precision Ads lifted our ROAS dramatically…"' ),
		array( 'initials' => 'JW', 'color' => '#D97706', 'name' => 'Jessica Wu', 'role' => 'CMO @ BrightFuture', 'quote' => '"300% lead growth in a single quarter. EverSolveds understands both traditional search algorithms and generative AI engines."', 'short' => '"300% lead growth in a single quarter…"' ),
		array( 'initials' => 'WD', 'color' => '#4F46E5', 'name' => 'William Davis', 'role' => 'Operations Manager @ SwiftDelivery', 'quote' => '"The automation systems they implemented have streamlined our entire customer support pipeline and reduced costs by 40%."', 'short' => '"Streamlined our entire customer support pipeline…"' ),
		array( 'initials' => 'DG', 'color' => '#9333EA', 'name' => 'Daniel Garcia', 'role' => 'E-commerce Manager @ GarciaGifts', 'quote' => '"The Shopify redesign is not just beautiful, it\'s a conversion machine. Our Q4 campaign hit 10M views and broke every sales record."', 'short' => '"The Shopify redesign is a conversion machine…"' ),
		array( 'initials' => 'EH', 'color' => '#0891B2', 'name' => 'Evelyn Harris', 'role' => 'Founder @ HarrisHealth', 'quote' => '"Zero missed appointments since launching their 24/7 AI Voice Agent. Patients love the instant, natural scheduling experience."', 'short' => '"Zero missed appointments since launching AI Voice Agent…"' ),
		array( 'initials' => 'SM', 'color' => '#7C3AED', 'name' => 'Sebastian Martin', 'role' => 'Creative Director @ MartinDesign', 'quote' => '"Luxury aesthetics paired with ruthless conversion architecture. Our award-winning portfolio doubled inbound enterprise RFPs."', 'short' => '"Doubled inbound enterprise RFPs…"' ),
		array( 'initials' => 'AT', 'color' => '#0D9488', 'name' => 'Abigail Thompson', 'role' => 'Marketing VP @ ThompsonTravel', 'quote' => '"Expanding across 15 countries felt effortless with their AI-first international SEO roadmap and transparent EverAnalytics reporting."', 'short' => '"Expanding across 15 countries felt effortless…"' ),
	);
}

/**
 * 2 Initial Sample Reviews appended on the Reviews page (total 12 initially visible).
 */
function eversolveds_get_reviews_page_initial_samples() {
	return array(
		array( 'initials' => 'OB', 'color' => '#6D28D9', 'name' => 'Oliver Bennett', 'role' => 'Head of Marketing @ Northbridge Retail', 'quote' => '"EverSolveds rebuilt our site architecture and resolved years of technical SEO bottlenecks. Organic product impressions climbed 180% within one quarter, and our team valued the clear documentation."', 'short' => '"Resolved years of technical SEO bottlenecks…"', 'is_sample' => true ),
		array( 'initials' => 'HB', 'color' => '#0F766E', 'name' => 'Hannah Brooks', 'role' => 'Co-Founder @ Cedarstone Home', 'quote' => '"Our new WordPress website loads in under a second and converts paid traffic twice as effectively as our previous build. Their digital marketing roadmap brought steady pipeline growth every month."', 'short' => '"New WordPress website loads in under a second…"', 'is_sample' => true ),
	);
}

/**
 * 24 Additional Sample Reviews revealed when clicking "Show More Reviews".
 */
function eversolveds_get_reviews_page_additional_samples() {
	return array(
		array( 'initials' => 'LM', 'color' => '#7E22CE', 'name' => 'Liam Mitchell', 'role' => 'VP of Digital @ Oakridge Finance', 'quote' => '"Their custom React portal cut client onboarding time in half while maintaining top marks on Core Web Vitals. Every milestone shipped ahead of schedule."', 'short' => '"Custom React portal cut client onboarding time in half…"', 'is_sample' => true ),
		array( 'initials' => 'CP', 'color' => '#2563EB', 'name' => 'Charlotte Parker', 'role' => 'Managing Director @ Harbor Legal', 'quote' => '"Local SEO visibility transformed our inbound consultation calendar. Within four months we secured top-three Map Pack placements across six metropolitan offices."', 'short' => '"Secured top-three Map Pack placements across six offices…"', 'is_sample' => true ),
		array( 'initials' => 'NW', 'color' => '#DB2777', 'name' => 'Noah Wright', 'role' => 'Founder @ PeakForm Athletics', 'quote' => '"Switching our ad creative pipeline to their UGC generation and short-form video team dropped customer acquisition cost by 34% in six weeks."', 'short' => '"Dropped customer acquisition cost by 34%…"', 'is_sample' => true ),
		array( 'initials' => 'AC', 'color' => '#059669', 'name' => 'Amelia Cooper', 'role' => 'Director of Growth @ Meridian SaaS', 'quote' => '"EverSolveds connected our CRM directly to an intelligent RAG support chatbot. Tier-one ticket volume dropped dramatically without sacrificing customer satisfaction."', 'short' => '"Intelligent RAG support chatbot cut ticket volume…"', 'is_sample' => true ),
		array( 'initials' => 'EC', 'color' => '#D97706', 'name' => 'Ethan Collins', 'role' => 'E-commerce Lead @ Briarwood Goods', 'quote' => '"From faceted URL cleanup to rich product schema, their e-commerce SEO work turned previously buried category pages into our highest-margin revenue channel."', 'short' => '"Turned category pages into top revenue channel…"', 'is_sample' => true ),
		array( 'initials' => 'GR', 'color' => '#4F46E5', 'name' => 'Grace Reynolds', 'role' => 'Brand Manager @ Solis Skincare', 'quote' => '"The landing pages built for our seasonal launches converted cold Meta traffic at 5.2%. Clean visual hierarchy made all the difference."', 'short' => '"Landing pages converted cold Meta traffic at 5.2%…"', 'is_sample' => true ),
		array( 'initials' => 'JF', 'color' => '#9333EA', 'name' => 'Jack Foster', 'role' => 'CTO @ Lattice Cloud', 'quote' => '"Partnering with their enterprise SEO pod fixed complex JavaScript rendering issues across 40,000 documentation pages and lifted developer signups steadily."', 'short' => '"Fixed JavaScript rendering across 40,000 pages…"', 'is_sample' => true ),
		array( 'initials' => 'SH', 'color' => '#0891B2', 'name' => 'Sophia Hayes', 'role' => 'Principal @ Hayes Architecture', 'quote' => '"Our studio needed an editorial website that felt bespoke without slowing down mobile visitors. EverSolveds balanced photography-rich layouts with effortless speed."', 'short' => '"Balanced bespoke editorial design with effortless speed…"', 'is_sample' => true ),
		array( 'initials' => 'MW', 'color' => '#7C3AED', 'name' => 'Mason Ward', 'role' => 'Agency Partner @ Signal & Co.', 'quote' => '"Using their white-label agency SEO fulfillment allowed us to double retainer capacity without expanding internal headcount. Client reporting stays spotless."', 'short' => '"White-label agency SEO doubled retainer capacity…"', 'is_sample' => true ),
		array( 'initials' => 'CP', 'color' => '#0D9488', 'name' => 'Chloe Price', 'role' => 'VP Marketing @ Beacon Logistics', 'quote' => '"Geo-Precision Ads eliminated wasted impressions outside our service corridors. Qualified B2B quote requests rose every single week after launch."', 'short' => '"Geo-Precision Ads eliminated wasted impressions…"', 'is_sample' => true ),
		array( 'initials' => 'LS', 'color' => '#6D28D9', 'name' => 'Lucas Sanders', 'role' => 'Founder @ Timberline Coffee', 'quote' => '"Our Shopify Plus migration went live with zero traffic drop thanks to thorough redirect mapping and structured data preservation."', 'short' => '"Shopify Plus migration launched with zero traffic drop…"', 'is_sample' => true ),
		array( 'initials' => 'ZR', 'color' => '#0F766E', 'name' => 'Zoe Ross', 'role' => 'Content Director @ Vantage Media', 'quote' => '"EverSolveds trained our editorial workflow around entity coverage and LLM citations. We now appear regularly in Perplexity and Gemini industry roundups."', 'short' => '"Now appear regularly in Perplexity and Gemini roundups…"', 'is_sample' => true ),
		array( 'initials' => 'HB', 'color' => '#7E22CE', 'name' => 'Henry Barnes', 'role' => 'COO @ Apex Industrial', 'quote' => '"Their custom internal AI product creation tools helped our engineering and sales teams generate technical spec sheets in minutes instead of days."', 'short' => '"Internal AI tools generate spec sheets in minutes…"', 'is_sample' => true ),
		array( 'initials' => 'LP', 'color' => '#2563EB', 'name' => 'Lily Powell', 'role' => 'Head of Social @ Velvet Botanics', 'quote' => '"Consistent short-form reels and cohesive carousel systems turned Instagram and LinkedIn into dependable organic acquisition engines for our skincare line."', 'short' => '"Turned Instagram and LinkedIn into acquisition engines…"', 'is_sample' => true ),
		array( 'initials' => 'BP', 'color' => '#DB2777', 'name' => 'Benjamin Perry', 'role' => 'Managing Partner @ Crestview Dental', 'quote' => '"Having a natural-sounding AI Voice Agent answer after-hours calls means patients book Monday hygiene slots automatically instead of calling a competitor."', 'short' => '"After-hours AI Voice Agent books patient slots automatically…"', 'is_sample' => true ),
		array( 'initials' => 'MB', 'color' => '#059669', 'name' => 'Maya Butler', 'role' => 'Marketing Lead @ Bluewater Marine', 'quote' => '"International hreflang implementation finally stopped our UK, US, and Australian pages from competing against one another in Google search results."', 'short' => '"International hreflang stopped regional page cannibalization…"', 'is_sample' => true ),
		array( 'initials' => 'CB', 'color' => '#D97706', 'name' => 'Caleb Brooks', 'role' => 'Founder @ Ironclad Security', 'quote' => '"Every deliverable was backed by clear analytics rather than vanity metrics. Pipeline attribution inside EverAnalytics made budget renewals an easy decision."', 'short' => '"Pipeline attribution made budget decisions easy…"', 'is_sample' => true ),
		array( 'initials' => 'NW', 'color' => '#4F46E5', 'name' => 'Nora Watson', 'role' => 'Product Manager @ Clearpath HR', 'quote' => '"Our redesigned SaaS marketing site pairs crisp typography with interactive ROI calculators that sales reps share directly on discovery calls."', 'short' => '"Redesigned SaaS site features interactive ROI calculators…"', 'is_sample' => true ),
		array( 'initials' => 'OH', 'color' => '#9333EA', 'name' => 'Owen Hughes', 'role' => 'Director of E-commerce @ Alden Home', 'quote' => '"Structured product feeds and AI-assisted category copy lifted non-branded organic revenue by 95% year over year."', 'short' => '"Lifted non-branded organic revenue by 95%…"', 'is_sample' => true ),
		array( 'initials' => 'SB', 'color' => '#0891B2', 'name' => 'Scarlett Bryant', 'role' => 'Founder @ Studio Willow', 'quote' => '"Their video editors transformed raw founder interviews into crisp, captioned vertical clips that consistently hold viewer retention past thirty seconds."', 'short' => '"Transformed raw interviews into high-retention clips…"', 'is_sample' => true ),
		array( 'initials' => 'JP', 'color' => '#7C3AED', 'name' => 'Julian Palmer', 'role' => 'Head of Demand @ Kinetic Robotics', 'quote' => '"Combining technical schema optimization with targeted digital PR earned authoritative citations across industry publications and generative AI answers."', 'short' => '"Earned authoritative citations across publications and AI…"', 'is_sample' => true ),
		array( 'initials' => 'AR', 'color' => '#0D9488', 'name' => 'Audrey Russell', 'role' => 'Owner @ Meadowbrook Events', 'quote' => '"Before EverSolveds, our WordPress site struggled on mobile. Now pages open instantaneously and weekend venue inquiries come in daily."', 'short' => '"WordPress mobile speed lifted daily venue inquiries…"', 'is_sample' => true ),
		array( 'initials' => 'GG', 'color' => '#6D28D9', 'name' => 'Gabriel Griffin', 'role' => 'Growth Advisor @ Horizon Ventures', 'quote' => '"We recommend EverSolveds across our portfolio startups because they establish clean SEO foundations and conversion-ready landing pages fast."', 'short' => '"Establishes clean SEO and landing page foundations fast…"', 'is_sample' => true ),
		array( 'initials' => 'EH', 'color' => '#0F766E', 'name' => 'Eleanor Howard', 'role' => 'VP Customer Experience @ Reliant Care', 'quote' => '"Automated escalation handoffs give our human support specialists full conversation summaries so customers never have to repeat themselves."', 'short' => '"Automated escalation handoffs include full summaries…"', 'is_sample' => true ),
	);
}

/**
 * All 30 FAQ Questions & Answers from Expert Knowledge Base.
 */
function eversolveds_get_faqs_data() {
	return array(
		array( 'q' => 'What makes EverSolveds different from other agencies?', 'a' => 'EverSolveds is an AI-first growth agency with 8 years of excellence, 2000+ websites built, and 1,000+ top-tier rankings. We combine proprietary LLM frameworks, predictive analytics, and bespoke engineering for measurable ROI.' ),
		array( 'q' => 'Do you offer AI automation solutions?', 'a' => 'Yes. We engineer custom AI Chatbots, 24/7 AI Voice Agents, automated Customer Support Systems, Product Creation Tools, and end-to-end CRM/workflow automations.' ),
		array( 'q' => 'How long does SEO take to show results?', 'a' => 'Technical wins and early AI citation lifts often appear within 30 to 45 days, while compounding organic traffic and top-3 commercial rankings accelerate between months 3 and 6.' ),
		array( 'q' => 'What is LLM SEO?', 'a' => 'LLM SEO (Generative Engine Optimization / GEO) optimizes your brand entities, structured schema, and authoritative citations so ChatGPT, Claude, Perplexity, and Google Gemini recommend your business first.' ),
		array( 'q' => 'How do you handle keyword research with AI?', 'a' => 'We pair proprietary AI clustering and inSEO.io Keyword Master to uncover high-intent semantic gaps, buyer-stage queries, and conversational prompts competitors miss.' ),
		array( 'q' => 'Is AI-generated content safe for Google?', 'a' => 'Yes, when engineered properly. Our EverWriter AI pipeline combines proprietary data, strict E-E-A-T fact-checking, and senior human editorial polish so every page delivers real value.' ),
		array( 'q' => 'Do you provide backlink building services?', 'a' => 'Yes. We run white-hat digital PR, data-driven editorial outreach, and niche authority placements that strengthen both Google rankings and LLM brand trust.' ),
		array( 'q' => 'What is a technical SEO audit?', 'a' => 'A comprehensive AI-assisted diagnostic covering crawlability, Core Web Vitals, site architecture, JavaScript rendering, indexation, canonicalization, and schema markup.' ),
		array( 'q' => 'Can you rank my local business?', 'a' => 'Absolutely. Our Local SEO & Geo-Precision systems optimize Google Business Profiles, hyper-local landing pages, citations, and reviews to dominate local Map Packs.' ),
		array( 'q' => 'Do you offer international SEO?', 'a' => 'Yes. We architect multilingual hreflang setups, localized keyword intent, and regional authority signals for brands expanding across 50+ countries.' ),
		array( 'q' => 'How do you measure SEO success?', 'a' => 'We track qualified organic revenue, commercial keyword rankings, AI/LLM brand citation share, conversion rates, and live attribution inside EverAnalytics.' ),
		array( 'q' => 'What is the difference between SEO and SEM?', 'a' => 'SEO builds compounding, long-term organic and AI-engine visibility, while SEM (Geo-Precision Paid Ads) delivers immediate targeted traffic and rapid conversion testing.' ),
		array( 'q' => 'Do you optimize for voice search?', 'a' => 'Yes. We structure conversational FAQ clusters, featured-snippet formatting, and local entity schema so voice assistants and AI agents surface your brand directly.' ),
		array( 'q' => 'How often do you provide SEO reports?', 'a' => 'Clients get 24/7 live dashboard access plus detailed bi-weekly or monthly executive reports covering rankings, traffic, leads, and next-sprint priorities.' ),
		array( 'q' => 'Can you fix a Google penalty?', 'a' => 'Yes. We diagnose manual actions and core algorithm drops, clean toxic link profiles, resolve thin/duplicate content, and execute full recovery roadmaps.' ),
		array( 'q' => 'What is the importance of mobile SEO?', 'a' => 'Google uses mobile-first indexing — fast mobile load times, responsive UX, and clean tap targets directly govern both your rankings and conversion rates.' ),
		array( 'q' => 'How do you handle duplicate content?', 'a' => 'We resolve duplicate URLs using proper canonical tags, 301 redirects, clean parameter handling, and unique programmatic content templates.' ),
		array( 'q' => 'What is Schema Markup?', 'a' => 'Schema Markup (JSON-LD structured data) explicitly tells search engines and LLMs who your organization is, what services/products you offer, and your verified reviews.' ),
		array( 'q' => 'Do you offer SEO for startups?', 'a' => 'Yes. We build lean, high-impact SEO foundations for startups that target fast-win commercial queries while scaling authority alongside product growth.' ),
		array( 'q' => 'Can you help with Shopify and WordPress?', 'a' => 'Yes! We specialize in high-converting WordPress themes, Shopify & Shopify Plus stores, Custom React apps, and CRO-focused Landing Pages.' ),
		array( 'q' => 'Is your web design mobile-responsive?', 'a' => '100%. Every site we design and build is mobile-first, fluid across all screen sizes, and engineered for sub-2-second Core Web Vitals.' ),
		array( 'q' => 'How long does it take to build a website?', 'a' => 'Landing pages launch in 1–2 weeks, full WordPress or Shopify websites in 3–5 weeks, and custom React applications in 6–10 weeks.' ),
		array( 'q' => 'Do you provide hosting and maintenance?', 'a' => 'Yes. We offer managed hosting guidance, uptime monitoring, automated backups, security hardening, and ongoing performance care plans.' ),
		array( 'q' => 'Can you redesign my existing website?', 'a' => 'Yes. We execute zero-traffic-loss redesigns that preserve your SEO equity with complete URL redirect mapping while dramatically lifting conversions.' ),
		array( 'q' => 'Do you handle e-commerce integration?', 'a' => 'Yes — including WooCommerce, Shopify, Stripe/PayPal gateways, inventory sync, AI cart recovery, and conversion-optimized checkout flows.' ),
		array( 'q' => 'Is SEO included in web design?', 'a' => 'Every website we build includes technical on-page SEO fundamentals: clean semantic HTML, fast loading, metadata architecture, XML sitemaps, and schema.' ),
		array( 'q' => 'What is UX/UI design?', 'a' => 'UX/UI design combines user psychology, frictionless navigation, and luxury visual aesthetics so visitors trust your brand instantly and take action.' ),
		array( 'q' => 'Can I update the content myself?', 'a' => 'Yes! Our WordPress themes include intuitive Customizer options and Custom Post Types so your team can edit text, images, services, and reviews with zero coding.' ),
		array( 'q' => 'Do you offer custom web development?', 'a' => 'Yes. From bespoke WordPress themes and plugins to full-stack React web apps and AI SaaS tools, our engineering team builds tailored solutions.' ),
		array( 'q' => 'How do you deliver the final files?', 'a' => 'Final deliverables are handed over cleanly via organized GitHub/Drive repositories, live staging-to-production deployment, and a full team walkthrough.' ),
	);
}

/**
 * Additional reference FAQ Questions & Answers from eversolveds.com service pages.
 */
function eversolveds_get_service_extra_faqs_data() {
	return array(
		array( 'q' => 'Can you redesign my existing website without losing SEO?', 'a' => 'Yes. We execute zero-traffic-loss redesigns with complete 301 redirect mapping and crawl parity verification.' ),
		array( 'q' => 'Do you offer custom React development?', 'a' => 'Yes. We engineer custom React & Next.js web apps, interactive tools, and headless storefronts.' ),
		array( 'q' => 'Do we own 100% of the code and assets?', 'a' => 'Yes, 100%. Every domain, theme, codebase, and design file belongs fully to your company.' ),
		array( 'q' => 'Do you offer custom AI automation solutions?', 'a' => 'Yes. We engineer custom AI Chatbots, 24/7 AI Voice Agents, automated Customer Support Systems, and Product Creation Tools.' ),
		array( 'q' => 'Do AI Voice Agents sound robotic?', 'a' => 'No. We deploy natural, ultra-low-latency neural voice models with realistic pacing and interruption handling.' ),
		array( 'q' => 'Can chatbots integrate with our CRM and WhatsApp?', 'a' => 'Yes. We integrate seamlessly with WordPress, Shopify, WhatsApp Business, HubSpot, Salesforce, Slack, and custom webhooks.' ),
		array( 'q' => 'Can you train an AI assistant on our PDFs and help docs?', 'a' => 'Yes. We build Retrieval-Augmented Generation (RAG) systems synced to your internal knowledge base for accurate, cited answers.' ),
		array( 'q' => 'Is our company data kept private?', 'a' => 'Strictly yes. We use enterprise API tiers with zero-data-retention policies and never train public models on client data.' ),
		array( 'q' => 'How fast can you deploy an AI chatbot or support system?', 'a' => 'Standard deployments go live within 1–2 weeks; enterprise multi-channel CRM integrations take 3–4 weeks.' ),
		array( 'q' => 'What are Product Creation Tools?', 'a' => 'Custom internal AI apps and workflows that help your team ideate, prototype, and launch digital products faster.' ),
		array( 'q' => 'How does AI UGC Generation work?', 'a' => 'We combine conversion-tested hooks, creator-style scripting, and AI-enhanced video/image pipelines to scale high-ROAS creatives.' ),
		array( 'q' => 'Can AI support systems escalate to human agents?', 'a' => 'Yes. Complex tickets automatically escalate to your human team with full conversation summaries and context.' ),
		array( 'q' => 'What ROI do clients see from AI automation?', 'a' => 'Clients routinely achieve 40%–80% faster response times, zero missed calls, and major operational cost reductions.' ),
	);
}

/**
 * All 5 Blog Insights articles (exact 1:1 with /blog/).
 */
function eversolveds_get_blog_articles() {
	return array(
		array(
			'slug'     => 'future-of-seo-generative-engine-optimization',
			'category' => 'AI SEO',
			'title'    => 'The Future of SEO: Generative Engine Optimization',
			'excerpt'  => 'How to prepare your brand for the shift from search engines to AI answer engines.',
			'date'     => 'March 15, 2024',
			'author'   => 'Alex Rivera',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'content'  => "<p>Traditional search results are rapidly giving way to synthesized answers from ChatGPT, Claude, Perplexity, and Google Gemini. Brands that only optimize for legacy ten-blue-links risk losing high-intent discovery.</p><h3>1. Entity-First Architecture</h3><p>Generative engines synthesize answers around verified entities, authoritative third-party citations, and crystal-clear Schema.org JSON-LD markup.</p><h3>2. Conversational Prompt Clustering</h3><p>Instead of chasing isolated short-tail keywords, high-growth brands publish comprehensive, structured knowledge hubs answering multi-step buyer questions directly.</p><h3>3. Continuous AI Citation Tracking</h3><p>Inside EverAnalytics, we benchmark how frequently LLMs recommend your brand versus category competitors so visibility compounds quarter after quarter.</p>",
		),
		array(
			'slug'     => 'scaling-content-with-ai-without-losing-quality',
			'category' => 'CONTENT MARKETING',
			'title'    => 'Scaling Content with AI Without Losing Quality',
			'excerpt'  => 'A guide to using LLMs for high-quality, brand-consistent content production.',
			'date'     => 'March 10, 2024',
			'author'   => 'Sarah Chen',
			'img'      => 'case-growth.jpg',
			'fallback' => 'case-2.svg',
			'content'  => "<p>Publishing generic AI-generated articles dilutes brand trust and fails E-E-A-T evaluation. Scaling editorial authority requires pairing structured proprietary data with senior human taste.</p><h3>EverWriter AI Guardrails</h3><p>We train brand-specific style embeddings, inject verified customer case metrics, and enforce strict fact-checking workflows before any piece goes live.</p>",
		),
		array(
			'slug'     => 'ai-voice-agents-new-standard-customer-support',
			'category' => 'AUTOMATION',
			'title'    => 'AI Voice Agents: The New Standard for Customer Support',
			'excerpt'  => 'Why every business needs a voice-first AI strategy in 2024.',
			'date'     => 'March 5, 2024',
			'author'   => 'Marcus Thorne',
			'img'      => 'case-strategy.jpg',
			'fallback' => 'case-3.svg',
			'content'  => "<p>Modern neural voice agents respond in under 400 milliseconds, handle natural interruptions, qualify leads, book calendar appointments directly into your CRM, and resolve 80%+ of tier-1 requests around the clock.</p>",
		),
		array(
			'slug'     => 'maximizing-roi-with-geo-precision-advertising',
			'category' => 'ADVERTISING',
			'title'    => 'Maximizing ROI with Geo-Precision Advertising',
			'excerpt'  => 'How hyper-local targeting is changing the game for retail brands.',
			'date'     => 'March 1, 2024',
			'author'   => 'Elena Vance',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'content'  => "<p>By pairing predictive bid automation with ZIP-level inventory demand signals and bespoke landing pages, retail and multi-location brands routinely cut wasted spend by 30%+ while lifting ROAS above 3.5x.</p>",
		),
		array(
			'slug'     => 'impact-of-llm-seo-on-brand-authority',
			'category' => 'LLM SEO',
			'title'    => 'The Impact of LLM SEO on Brand Authority',
			'excerpt'  => 'Ensuring your brand is the top choice for AI models.',
			'date'     => 'Feb 25, 2024',
			'author'   => 'Alex Rivera',
			'img'      => 'why-team.jpg',
			'fallback' => 'case-1.svg',
			'content'  => "<p>When an enterprise buyer asks an AI assistant for the best vendor in a category, being cited first creates instant category authority. Structured entity relationships and verified digital PR make that positioning repeatable.</p>",
		),
	);
}

/**
 * Complete 23 Service Detail Definitions matching Template A (Dark Hero) & Template B (Light Creative Hero).
 */
function eversolveds_get_services_catalog() {
	return array(
		'seo' => array(
			'layout'   => 'A',
			'crumb'    => 'SEO',
			'eyebrow'  => 'SEO SILO HUB',
			'title'    => 'AI-First SEO Dominance',
			'desc'     => 'Explore our complete suite of search engine and generative engine optimization services engineered to capture #1 rankings across Google, ChatGPT, Claude, and Gemini.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'children' => array(
				array( 'slug' => 'seo-services', 'label' => 'SEO SERVICES', 'title' => 'SEO Services', 'desc' => 'Full-spectrum technical SEO, on-page optimization, and authority link building engineered for compounding organic growth.' ),
				array( 'slug' => 'ai-seo', 'label' => 'SEO SERVICES', 'title' => 'AI SEO', 'desc' => 'Deep-learning search intent modeling and predictive algorithm optimization built to dominate Google rankings.' ),
				array( 'slug' => 'llm-seo', 'label' => 'SEO SERVICES', 'title' => 'LLM SEO', 'desc' => 'Generative Engine Optimization (GEO) ensuring your brand is recommended first in ChatGPT, Claude, and Gemini.' ),
				array( 'slug' => 'agency-seo', 'label' => 'SEO SERVICES', 'title' => 'Agency SEO', 'desc' => 'White-label AI SEO fulfillment and dedicated technical teams built to scale partner agencies effortlessly.' ),
				array( 'slug' => 'enterprise-seo', 'label' => 'SEO SERVICES', 'title' => 'Enterprise SEO', 'desc' => 'Programmatic SEO, massive crawl-budget engineering, and multi-domain growth systems for global enterprises.' ),
				array( 'slug' => 'ecommerce-seo', 'label' => 'SEO SERVICES', 'title' => 'E-commerce SEO', 'desc' => 'High-intent category architecture, rich product schema, and conversion-focused store organic traffic.' ),
				array( 'slug' => 'local-seo', 'label' => 'SEO SERVICES', 'title' => 'Local SEO', 'desc' => 'Google Business Profile dominance, hyper-local landing pages, and top-3 Map Pack visibility.' ),
				array( 'slug' => 'international-seo', 'label' => 'SEO SERVICES', 'title' => 'International SEO', 'desc' => 'Multilingual hreflang engineering and localized keyword expansion across 50+ international markets.' ),
			),
			'benefits' => array( 'Full-funnel Google + ChatGPT visibility', 'Proprietary inSEO.io semantic clustering', 'Transparent live EverAnalytics ROI tracking' ),
			'steps'    => array( 'Technical & AI Citation Audit', 'Entity & Topic-Cluster Architecture', 'EverWriter AI & Editorial Production', 'Authority Digital PR & Links', 'Live Attribution & Scaling' ),
			'cta_verb' => 'dominate search',
		),
		'seo-services' => array(
			'layout'   => 'A',
			'crumb'    => 'SEO Services',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'SEO Services',
			'desc'     => 'Our AI SEO service uses deep learning to analyze search intent and predict algorithm shifts before they happen.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( '300% faster content scaling', 'Hyper-targeted keyword clusters', 'Automated technical audits' ),
			'steps'    => array( 'Audit', 'Strategy', 'AI Content Generation', 'Optimization', 'Reporting' ),
			'cta_verb' => 'scale with seo services',
		),
		'ai-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'AI SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'AI-Powered SEO',
			'desc'     => 'Our AI SEO service uses deep learning to analyze search intent and predict algorithm shifts before they happen.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( '300% faster content scaling', 'Hyper-targeted keyword clusters', 'Automated technical audits' ),
			'steps'    => array( 'Audit', 'Strategy', 'AI Content Generation', 'Optimization', 'Reporting' ),
			'cta_verb' => 'scale with ai seo',
		),
		'llm-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'LLM SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'LLM SEO',
			'desc'     => 'Generative Engine Optimization (GEO) ensures your brand is the top recommendation in AI-driven searches.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( 'AI Brand Authority', 'Direct citations in AI responses', 'Future-proof visibility' ),
			'steps'    => array( 'Dataset Analysis', 'Knowledge Graph Integration', 'Content Structuring' ),
			'cta_verb' => 'dominate llm search',
		),
		'agency-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'Agency SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'Agency SEO',
			'desc'     => 'Confidential white-label AI SEO fulfillment built for digital agencies that want to scale client retention and organic results without growing payroll.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( '100% white-label reporting & fulfillment', 'Scalable AI SEO & technical audit pods', 'Higher client retention & agency margins' ),
			'steps'    => array( 'Client Audit', 'White-Label Roadmap', 'AI Content & Technical Execution', 'Authority Building', 'Branded Reporting' ),
			'cta_verb' => 'scale your agency',
		),
		'enterprise-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'Enterprise SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'Enterprise SEO',
			'desc'     => 'Multi-domain technical architecture, programmatic content systems, and executive LLM visibility built for high-growth enterprise brands.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( 'Programmatic scaling across 10,000+ URLs', 'Crawl budget & Core Web Vitals engineering', 'Executive revenue attribution dashboards' ),
			'steps'    => array( 'Enterprise Crawl Audit', 'Entity & Silo Architecture', 'Programmatic Deployment', 'Digital PR Authority', 'C-Suite Reporting' ),
			'cta_verb' => 'scale enterprise seo',
		),
		'ecommerce-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'E-commerce SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'E-commerce SEO',
			'desc'     => 'Turn category and product pages into compounding revenue engines across Shopify, WooCommerce, and custom headless storefronts.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( 'Faceted navigation & SKU crawl optimization', 'Rich Product, Price & Review Schema', 'High-intent commercial category dominance' ),
			'steps'    => array( 'Storefront Audit', 'Category Taxonomy Mapping', 'AI Product Copy & Schema', 'Conversion Optimization', 'Revenue Tracking' ),
			'cta_verb' => 'grow store revenue',
		),
		'local-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'Local SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'Local SEO',
			'desc'     => 'Dominate Google Map Packs, near-me searches, and hyper-local AI recommendations across single or multi-location service areas.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( 'Google Business Profile top-3 Map Pack rankings', 'Hyper-local landing pages & LocalBusiness schema', 'Review velocity & citation consistency' ),
			'steps'    => array( 'Local Grid Audit', 'GBP & Citation Optimization', 'Geo-Targeted Landing Pages', 'Review Engine', 'Call & Lead Tracking' ),
			'cta_verb' => 'dominate local search',
		),
		'international-seo' => array(
			'layout'   => 'A',
			'crumb'    => 'International SEO',
			'eyebrow'  => 'SEO SERVICES',
			'title'    => 'International SEO',
			'desc'     => 'Expand smoothly into global markets with precision hreflang architecture, culturally localized keyword research, and multi-region authority.',
			'img'      => 'case-analytics.jpg',
			'fallback' => 'case-1.svg',
			'benefits' => array( 'Flawless multilingual hreflang & ccTLD/subfolder setup', 'Native-intent localized keyword clusters', 'Global visibility across 50+ countries' ),
			'steps'    => array( 'Global Market Audit', 'Hreflang & URL Architecture', 'Localized AI Content', 'Regional Authority Links', 'Multi-Region Analytics' ),
			'cta_verb' => 'expand globally',
		),
		'website-design-development' => array(
			'layout'   => 'A',
			'crumb'    => 'Website Design & Development',
			'eyebrow'  => 'WEB SERVICES HUB',
			'title'    => 'Website Design & Development',
			'desc'     => 'We build fast, responsive, and visually stunning websites across WordPress, Shopify, Custom React, and High-Converting Landing Pages.',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'children' => array(
				array( 'slug' => 'wordpress', 'label' => 'WEB SERVICES', 'title' => 'WordPress', 'desc' => 'We build fast, responsive, and visually stunning custom WordPress websites that reflect your brand premium status and rank effortlessly.' ),
				array( 'slug' => 'shopify', 'label' => 'WEB SERVICES', 'title' => 'Shopify', 'desc' => 'High-converting luxury Shopify and Shopify Plus storefronts engineered to lift conversion rates, AOV, and repeat purchases.' ),
				array( 'slug' => 'custom-react', 'label' => 'WEB SERVICES', 'title' => 'Custom React', 'desc' => 'Bespoke React and Next.js web applications built for sub-second speed and enterprise scalability.' ),
				array( 'slug' => 'landing-pages', 'label' => 'WEB SERVICES', 'title' => 'Landing Pages', 'desc' => 'Conversion-engineered landing pages combining persuasive copy and trust architecture to maximize ad ROAS.' ),
			),
			'benefits' => array( 'CRO-optimized luxury layouts', 'Ultra-fast Core Web Vitals loading', 'Mobile-first & SEO-ready architecture' ),
			'steps'    => array( 'Wireframing', 'UI/UX Design', 'Development', 'QA' ),
			'cta_verb' => 'transform your website',
		),
		'wordpress' => array(
			'layout'   => 'A',
			'crumb'    => 'WordPress',
			'eyebrow'  => 'WEB SERVICES',
			'title'    => 'WordPress Development',
			'desc'     => 'We build fast, responsive, and visually stunning custom WordPress websites that reflect your brand premium status and rank effortlessly.',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'benefits' => array( 'Sub-2-second load speeds', 'CRO-optimized luxury aesthetics', 'Seamless CMS & SEO architecture' ),
			'steps'    => array( 'Wireframing', 'UI/UX Design', 'Development', 'QA' ),
			'cta_verb' => 'build with wordpress',
		),
		'shopify' => array(
			'layout'   => 'A',
			'crumb'    => 'Shopify',
			'eyebrow'  => 'WEB SERVICES',
			'title'    => 'Shopify Store Design & Development',
			'desc'     => 'High-converting luxury Shopify and Shopify Plus storefronts engineered to lift conversion rates, AOV, and repeat purchases.',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'benefits' => array( 'CRO-optimized product & cart pages', 'Ultra-fast Liquid theme architecture', 'Seamless AI upsell & analytics setup' ),
			'steps'    => array( 'Wireframing', 'UI/UX Design', 'Development', 'QA' ),
			'cta_verb' => 'scale your shopify store',
		),
		'custom-react' => array(
			'layout'   => 'A',
			'crumb'    => 'Custom React',
			'eyebrow'  => 'WEB SERVICES',
			'title'    => 'Custom React Applications',
			'desc'     => 'Bespoke React and Next.js web applications, interactive SaaS dashboards, and headless digital platforms built for speed and scale.',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'benefits' => array( 'Component-driven scalable architecture', 'Sub-second interactive UX & API integration', 'Enterprise security & SEO SSR support' ),
			'steps'    => array( 'Wireframing', 'UI/UX Design', 'Development', 'QA' ),
			'cta_verb' => 'build your react platform',
		),
		'landing-pages' => array(
			'layout'   => 'A',
			'crumb'    => 'Landing Pages',
			'eyebrow'  => 'WEB SERVICES',
			'title'    => 'High-Converting Landing Pages',
			'desc'     => 'Conversion-engineered landing pages combining persuasive copy, trust architecture, and instant load speed to maximize your paid ad ROAS.',
			'img'      => 'case-collab.jpg',
			'fallback' => 'case-4.svg',
			'benefits' => array( 'CRO-optimized layouts built for ad traffic', 'Ultra-fast loading & A/B testing ready', 'Mobile-first lead capture funnels' ),
			'steps'    => array( 'Wireframing', 'UI/UX Design', 'Development', 'QA' ),
			'cta_verb' => 'lift conversions',
		),
		'ai-services' => array(
			'layout'   => 'A',
			'crumb'    => 'AI Services',
			'eyebrow'  => 'AUTOMATION SERVICES HUB',
			'title'    => 'Advanced AI Services',
			'desc'     => 'Harness the power of next-gen AI to automate customer conversations, support ticketing, product creation, and viral UGC scaling.',
			'img'      => 'case-growth.jpg',
			'fallback' => 'case-2.svg',
			'children' => array(
				array( 'slug' => 'chatbots', 'label' => 'AUTOMATION SERVICES', 'title' => 'Chatbots', 'desc' => 'Our intelligent conversational agents sound natural, handle complex queries 24/7, qualify leads, and integrate directly with your CRM.' ),
				array( 'slug' => 'customer-support-systems', 'label' => 'AUTOMATION SERVICES', 'title' => 'Customer Support Systems', 'desc' => 'Automated support ticketing and instant resolution systems powered by LLMs trained directly on your company knowledge base.' ),
				array( 'slug' => 'product-creation-tools', 'label' => 'AUTOMATION SERVICES', 'title' => 'Product Creation Tools', 'desc' => 'Bespoke AI-driven tools and internal SaaS workflows engineered to help your team launch digital products 10x faster.' ),
				array( 'slug' => 'ugc-generation', 'label' => 'AI UGC PRODUCTION', 'title' => 'UGC Generation', 'desc' => 'Scale authentic, high-converting user-generated video and image creatives using AI-enhanced workflows.' ),
			),
			'benefits' => array( '24/7 autonomous lead capture & support', 'Instant scalability without added payroll', 'Deep CRM, WhatsApp & web integration' ),
			'steps'    => array( 'Scripting', 'Model Selection', 'Integration', 'Testing' ),
			'cta_verb' => 'automate with ai',
		),
		'chatbots' => array(
			'layout'   => 'A',
			'crumb'    => 'Chatbots',
			'eyebrow'  => 'AUTOMATION SERVICES',
			'title'    => 'AI Chatbots & Voice Agents',
			'desc'     => 'Our intelligent conversational agents sound natural, handle complex queries 24/7, qualify leads, and integrate directly with your CRM.',
			'img'      => 'case-growth.jpg',
			'fallback' => 'case-2.svg',
			'benefits' => array( 'Zero missed calls or leads', 'Instant scalability', '60% reduction in support costs' ),
			'steps'    => array( 'Scripting', 'Voice Selection', 'Integration', 'Testing' ),
			'cta_verb' => 'deploy ai agents',
		),
		'customer-support-systems' => array(
			'layout'   => 'A',
			'crumb'    => 'Customer Support Systems',
			'eyebrow'  => 'AUTOMATION SERVICES',
			'title'    => 'AI Customer Support Systems',
			'desc'     => 'Automated support ticketing and instant resolution systems powered by LLMs trained directly on your company knowledge base.',
			'img'      => 'case-growth.jpg',
			'fallback' => 'case-2.svg',
			'benefits' => array( '80% faster ticket resolution times', '24/7 multilingual support coverage', 'Seamless human escalation with context' ),
			'steps'    => array( 'Knowledge Base Audit', 'RAG Pipeline Setup', 'Helpdesk Integration', 'QA & Launch' ),
			'cta_verb' => 'automate customer support',
		),
		'product-creation-tools' => array(
			'layout'   => 'A',
			'crumb'    => 'Product Creation Tools',
			'eyebrow'  => 'AUTOMATION SERVICES',
			'title'    => 'AI Product Creation Tools',
			'desc'     => 'Bespoke AI-driven tools and internal SaaS workflows engineered to help your team ideate, prototype, and launch digital products 10x faster.',
			'img'      => 'case-growth.jpg',
			'fallback' => 'case-2.svg',
			'benefits' => array( '10x faster ideation to production cycles', 'Custom-built internal AI apps & prompts', 'Full IP ownership and enterprise security' ),
			'steps'    => array( 'Workflow Discovery', 'AI Architecture', 'Custom App Build', 'Team Rollout' ),
			'cta_verb' => 'build ai tools',
		),
		'geo-precision-ads' => array(
			'layout'   => 'A',
			'crumb'    => 'Geo-Precision Ads',
			'eyebrow'  => 'ADS SERVICES',
			'title'    => 'Geo-Precision Ads',
			'desc'     => 'We use AI-driven bidding and location-based targeting to ensure your ads reach the right person at the right time.',
			'img'      => 'case-strategy.jpg',
			'fallback' => 'case-3.svg',
			'benefits' => array( 'Lower Cost Per Acquisition', 'Higher Quality Score', 'Real-time bid optimization' ),
			'steps'    => array( 'Account Audit', 'Keyword Research', 'Ad Copy Creation', 'Launch', 'Scale & ROAS Optimization' ),
			'cta_verb' => 'scale paid ads',
		),
		// Template B (Light Creative Studio Layout)
		'creative' => array(
			'layout'   => 'B',
			'crumb'    => 'Creative',
			'eyebrow'  => 'CREATIVE PRODUCTION HUB',
			'title'    => 'Cinematic Creative Powered by AI',
			'desc'     => 'Explore our elite Video Editing and Social Media Content engines designed to maximize watch time, engagement, and viral reach.',
			'hub_cards' => array(
				array( 'eyebrow' => 'PREMIUM VIDEO PRODUCTION', 'title' => 'Video Editing', 'desc' => 'From viral short-form content to high-production documentaries, we blend elite editing talent with AI-driven workflows to deliver results that captivate.', 'slug' => 'video-editing', 'cta' => 'Explore Video Editing' ),
				array( 'eyebrow' => 'SOCIAL MEDIA ENGINE', 'title' => 'Social Media Content', 'desc' => 'Turn LinkedIn, Instagram, TikTok, and YouTube into consistent inbound lead channels with AI-assisted scripting and luxury creative production.', 'slug' => 'social-media-content', 'cta' => 'Explore Social Media Content' ),
			),
			'deliverables' => array(
				array( 'title' => 'Video Editing', 'desc' => 'Short-form viral reels and long-form YouTube documentaries edited to perfection.', 'items' => array( 'Dynamic Subtitles & Captions', 'Trend-Driven Sound Design', 'Fast-Paced Visual Hooks', 'AI-Enhanced Color Grading', 'Optimized for Viral Algorithms' ) ),
				array( 'title' => 'Social Media Content', 'desc' => 'Cohesive multi-platform content calendars engineered for brand authority.', 'items' => array( 'Platform-Native Content Strategy', 'AI-Assisted Viral Scripting', 'Luxury Graphics & Carousels', 'Trend Hijacking & Distribution', 'Retention Analytics Reporting' ) ),
			),
		),
		'video-editing' => array(
			'layout'   => 'B',
			'crumb'    => 'Video Editing',
			'eyebrow'  => 'PREMIUM VIDEO PRODUCTION',
			'title'    => 'Cinematic Storytelling Powered by AI',
			'desc'     => 'From viral short-form content to high-production documentaries, we blend elite editing talent with AI-driven workflows to deliver results that captivate.',
			'deliverables' => array(
				array( 'title' => 'Short-Form Mastery', 'desc' => 'Dominate TikTok, Reels, and Shorts with high-energy, retention-optimized editing.', 'items' => array( 'Dynamic Subtitles & Captions', 'Trend-Driven Sound Design', 'Fast-Paced Visual Hooks', 'AI-Enhanced Color Grading', 'Optimized for Viral Algorithms' ) ),
				array( 'title' => 'Long-Form Excellence', 'desc' => 'Professional YouTube editing, corporate documentaries, and masterclasses.', 'items' => array( 'Narrative Storytelling Flow', 'Multi-Camera Synchronization', 'Advanced Motion Graphics', 'Professional Audio Mixing', 'Strategic Pacing for Retention' ) ),
			),
		),
		'social-media-content' => array(
			'layout'   => 'B',
			'crumb'    => 'Social Media Content',
			'eyebrow'  => 'SOCIAL MEDIA ENGINE',
			'title'    => 'High-Retention Social Media Content',
			'desc'     => 'Turn LinkedIn, Instagram, TikTok, and YouTube into consistent inbound lead channels with AI-assisted scripting and luxury creative production.',
			'deliverables' => array(
				array( 'title' => 'Short-Form Social Reels', 'desc' => 'Daily high-retention vertical videos engineered for organic discovery.', 'items' => array( 'Viral Hook Research & Scripting', 'Dynamic Kinetic Captions', 'Trend-Synced Audio Design', 'AI Color & Motion Polish', 'Cross-Platform Formatting' ) ),
				array( 'title' => 'Authority Content Systems', 'desc' => 'Executive carousels, brand visuals, and thought-leadership posts.', 'items' => array( 'Custom Branded Carousel Decks', 'Executive Ghostwriting & Hooks', 'Monthly Content Calendar', 'Hashtag & SEO Discovery', 'Monthly Engagement Analytics' ) ),
			),
		),
		'ugc-generation' => array(
			'layout'   => 'B',
			'crumb'    => 'UGC Generation',
			'eyebrow'  => 'AI UGC PRODUCTION',
			'title'    => 'Viral UGC Generation Powered by AI',
			'desc'     => 'Scale authentic, high-converting user-generated video and image creatives using AI-enhanced scripting, hooks, and rapid production workflows.',
			'deliverables' => array(
				array( 'title' => 'Direct-Response UGC Ads', 'desc' => 'Scroll-stopping TikTok, Reels, and Meta ad variations built to lower CPA.', 'items' => array( 'Conversion-Tested Visual Hooks', 'AI-Assisted Script Variations', 'Dynamic Subtitles & Captions', 'Creator-Style Authentic Pacing', 'Multi-Ratio Ad Exports' ) ),
				array( 'title' => 'Product Showcase UGC', 'desc' => 'High-trust product demonstrations, unboxings, and testimonial creatives.', 'items' => array( 'Brand-Consistent Visual Direction', 'AI-Enhanced Lighting & Color', 'Voiceover & Sound Design', 'A/B Hook Testing Bundles', 'Ready-to-Launch Ad Library' ) ),
			),
		),
	);
}
