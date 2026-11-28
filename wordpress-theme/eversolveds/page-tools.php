<?php
/**
 * Template Name: Tools & Calculators Page
 *
 * @package EverSolveds
 */

get_header();
?>

<main id="primary">
	<section class="es-page-hero es-section-dark">
		<div class="es-container es-text-center">
			<span class="es-eyebrow-dark">ELITE MARKETING SUITE</span>
			<h1 class="es-section-title es-text-white">Smart Tools for <span class="es-text-lavender">Growth Hacking</span></h1>
			<p class="es-section-sub es-text-muted-dark">Data-driven decision making made simple. Use our professional-grade calculators and analyzers to optimize your marketing performance.</p>
		</div>
	</section>

	<section class="es-section es-section-soft">
		<div class="es-container">
			<div class="es-calc-tabs" role="tablist" aria-label="Marketing Calculators">
				<button type="button" class="es-calc-tab is-active" data-tab="seo" role="tab" aria-selected="true">SEO ROI Calculator</button>
				<button type="button" class="es-calc-tab" data-tab="fb" role="tab" aria-selected="false">FB Ad Budget Estimator</button>
				<button type="button" class="es-calc-tab" data-tab="pricing" role="tab" aria-selected="false">Service Pricing Calculator</button>
				<button type="button" class="es-calc-tab" data-tab="growth" role="tab" aria-selected="false">Growth Result Predictor</button>
				<button type="button" class="es-calc-tab" data-tab="keyword" role="tab" aria-selected="false">Keyword Density Checker</button>
				<button type="button" class="es-calc-tab" data-tab="ltv" role="tab" aria-selected="false">Customer LTV Calculator</button>
				<button type="button" class="es-calc-tab" data-tab="cac" role="tab" aria-selected="false">CAC Calculator</button>
				<button type="button" class="es-calc-tab" data-tab="cro" role="tab" aria-selected="false">Conversion Rate Optimizer</button>
				<button type="button" class="es-calc-tab" data-tab="speed" role="tab" aria-selected="false">Speed Impact Analyzer</button>
			</div>

			<!-- 1. SEO ROI Calculator -->
			<div class="es-calc-panel is-active" id="tab-seo">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>SEO ROI Calculator</h3>
						<p>Calculate the potential return on investment for your SEO campaigns.</p>
						<label class="es-field"><span>Current Monthly Organic Traffic</span><input type="number" id="seoTraffic" value="10000" min="0" step="500"></label>
						<label class="es-field"><span>Target Traffic Growth (%): <strong id="seoGrowthVal">200%</strong></span><input type="range" id="seoGrowth" value="200" min="25" max="500" step="25"></label>
						<label class="es-field"><span>Conversion Rate (%)</span><input type="number" id="seoConv" value="2.5" min="0.1" max="30" step="0.1"></label>
						<label class="es-field"><span>Average Customer Value ($)</span><input type="number" id="seoAov" value="250" min="10" step="10"></label>
						<label class="es-field"><span>Monthly SEO Investment ($)</span><input type="number" id="seoCost" value="2500" min="100" step="100"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">PROJECTED MONTHLY IMPACT</span>
						<div class="es-calc-kpi"><span>Projected Monthly Revenue</span><strong id="seoOutRev">$50,000</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>New Monthly Leads</span><strong id="seoOutLeads">200</strong></div>
							<div><span>Estimated ROI</span><strong id="seoOutRoi">1,900%</strong></div>
						</div>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">Launch Your AI SEO Campaign</a>
					</div>
				</div>
			</div>

			<!-- 2. FB Ad Budget Estimator -->
			<div class="es-calc-panel" id="tab-fb">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>FB Ad Budget Estimator</h3>
						<p>Estimate the budget needed to reach your target revenue on Meta &amp; Social.</p>
						<label class="es-field"><span>Monthly Revenue Goal ($)</span><input type="number" id="fbGoal" value="50000" min="1000" step="1000"></label>
						<label class="es-field"><span>Average Order Value ($)</span><input type="number" id="fbAov" value="120" min="10" step="5"></label>
						<label class="es-field"><span>Estimated Cost Per Click ($)</span><input type="number" id="fbCpc" value="1.20" min="0.10" step="0.10"></label>
						<label class="es-field"><span>Landing Page Conversion Rate (%)</span><input type="number" id="fbConv" value="3.0" min="0.5" max="20" step="0.5"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">RECOMMENDED BUDGET</span>
						<div class="es-calc-kpi"><span>Recommended Monthly Ad Spend</span><strong id="fbOutBudget">$16,667</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Required Clicks</span><strong id="fbOutClicks">13,889</strong></div>
							<div><span>Projected ROAS</span><strong id="fbOutRoas">3.0x</strong></div>
						</div>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">Launch Geo-Precision Ads</a>
					</div>
				</div>
			</div>

			<!-- 3. Service Pricing Calculator -->
			<div class="es-calc-panel" id="tab-pricing">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>Service Pricing Calculator</h3>
						<p>Determine the ideal pricing for your digital services.</p>
						<div class="es-check-list" id="pricingChecks">
							<label class="es-check-item"><input type="checkbox" value="1500" checked> <span>AI-Powered SEO &amp; Technical Audit</span><strong>$1,500/mo</strong></label>
							<label class="es-check-item"><input type="checkbox" value="1200"> <span>LLM SEO (ChatGPT / Gemini / Claude GEO)</span><strong>$1,200/mo</strong></label>
							<label class="es-check-item"><input type="checkbox" value="2500"> <span>Premium WordPress / Shopify Web Design</span><strong>$2,500</strong></label>
							<label class="es-check-item"><input type="checkbox" value="1400"> <span>Geo-Precision Ads Management</span><strong>$1,400/mo</strong></label>
							<label class="es-check-item"><input type="checkbox" value="1800"> <span>AI Voice Agent &amp; 24/7 Chatbot</span><strong>$1,800</strong></label>
							<label class="es-check-item"><input type="checkbox" value="1100"> <span>Short-Form Video Editing &amp; AI UGC</span><strong>$1,100/mo</strong></label>
						</div>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">ESTIMATED INVESTMENT</span>
						<div class="es-calc-kpi"><span>Estimated Package Total</span><strong id="pricingOutTotal">$1,500</strong></div>
						<p class="es-text-muted-dark">Includes dedicated strategist, EverAnalytics reporting, and 24/7 AI support.</p>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">Lock In Custom Proposal</a>
					</div>
				</div>
			</div>

			<!-- 4. Growth Result Predictor -->
			<div class="es-calc-panel" id="tab-growth">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>Growth Result Predictor</h3>
						<p>Predict your business growth based on current marketing metrics.</p>
						<label class="es-field"><span>Current Monthly Revenue ($)</span><input type="number" id="grRev" value="25000" min="1000" step="1000"></label>
						<label class="es-field"><span>Monthly Compounding Growth Rate (%)</span><input type="number" id="grRate" value="18" min="1" max="100" step="1"></label>
						<label class="es-field"><span>Time Horizon (Months)</span><input type="number" id="grMonths" value="12" min="3" max="36" step="1"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">COMPOUNDED FORECAST</span>
						<div class="es-calc-kpi"><span>Projected Monthly Revenue</span><strong id="grOutRev">$182,190</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Total Growth Multiple</span><strong id="grOutMult">7.3x</strong></div>
							<div><span>Annualized Run Rate</span><strong id="grOutArr">$2.19M</strong></div>
						</div>
						<a href="<?php echo esc_url( eversolveds_page_url( 'booking' ) ); ?>" class="es-btn es-btn-red es-btn-pill es-btn-full">Build Your AI Growth Roadmap</a>
					</div>
				</div>
			</div>

			<!-- 5. Keyword Density Checker -->
			<div class="es-calc-panel" id="tab-keyword">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">ANALYZER</span>
						<h3>Keyword Density Checker</h3>
						<p>Analyze your content for optimal keyword distribution.</p>
						<label class="es-field"><span>Target Keyword</span><input type="text" id="kwTarget" value="AI SEO"></label>
						<label class="es-field"><span>Paste Content</span><textarea id="kwText" rows="5">EverSolveds delivers industry-leading AI SEO and LLM SEO strategies. With AI SEO frameworks, brands dominate Google Search and ChatGPT recommendations.</textarea></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">CONTENT ANALYSIS</span>
						<div class="es-calc-kpi"><span>Keyword Density</span><strong id="kwOutDensity">9.5%</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Total Words</span><strong id="kwOutWords">21</strong></div>
							<div><span>Exact Matches</span><strong id="kwOutMatches">2</strong></div>
						</div>
						<p class="es-text-muted-dark" id="kwOutAdvice">Ideal natural density for primary SEO keywords is typically 1.0% – 2.5%.</p>
					</div>
				</div>
			</div>

			<!-- 6. Customer LTV Calculator -->
			<div class="es-calc-panel" id="tab-ltv">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>Customer LTV Calculator</h3>
						<p>Calculate the lifetime value of your customers.</p>
						<label class="es-field"><span>Average Purchase Value ($)</span><input type="number" id="ltvAov" value="150" min="5" step="5"></label>
						<label class="es-field"><span>Purchases Per Year</span><input type="number" id="ltvFreq" value="4" min="1" step="1"></label>
						<label class="es-field"><span>Average Customer Lifespan (Years)</span><input type="number" id="ltvYears" value="3" min="1" step="0.5"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">LIFETIME VALUE</span>
						<div class="es-calc-kpi"><span>Customer Lifetime Value (LTV)</span><strong id="ltvOutTotal">$1,800</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Annual Value</span><strong id="ltvOutAnnual">$600</strong></div>
							<div><span>Max Healthy CAC (3:1)</span><strong id="ltvOutMaxCac">$600</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- 7. CAC Calculator -->
			<div class="es-calc-panel" id="tab-cac">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">CALCULATOR</span>
						<h3>CAC Calculator</h3>
						<p>Measure your Customer Acquisition Cost across channels.</p>
						<label class="es-field"><span>Total Marketing &amp; Ad Spend ($)</span><input type="number" id="cacSpend" value="12000" min="100" step="500"></label>
						<label class="es-field"><span>Sales &amp; Agency Costs ($)</span><input type="number" id="cacSales" value="4000" min="0" step="250"></label>
						<label class="es-field"><span>New Customers Acquired</span><input type="number" id="cacCust" value="80" min="1" step="1"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">ACQUISITION METRICS</span>
						<div class="es-calc-kpi"><span>Customer Acquisition Cost (CAC)</span><strong id="cacOutVal">$200</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Total Investment</span><strong id="cacOutTotal">$16,000</strong></div>
							<div><span>Cost per 10 Customers</span><strong id="cacOut10">$2,000</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- 8. Conversion Rate Optimizer -->
			<div class="es-calc-panel" id="tab-cro">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">OPTIMIZER</span>
						<h3>Conversion Rate Optimizer</h3>
						<p>Estimate the impact of conversion rate improvements.</p>
						<label class="es-field"><span>Monthly Visitors</span><input type="number" id="croVis" value="20000" min="100" step="500"></label>
						<label class="es-field"><span>Current Conversion Rate (%)</span><input type="number" id="croCurr" value="1.8" min="0.1" step="0.1"></label>
						<label class="es-field"><span>Target Conversion Rate (%)</span><input type="number" id="croTarget" value="3.5" min="0.2" step="0.1"></label>
						<label class="es-field"><span>Average Order Value ($)</span><input type="number" id="croAov" value="180" min="10" step="10"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">CONVERSION LIFT</span>
						<div class="es-calc-kpi"><span>Monthly Revenue Lift</span><strong id="croOutLift">+$61,200</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Extra Monthly Orders</span><strong id="croOutOrders">+340</strong></div>
							<div><span>Annualized Revenue Lift</span><strong id="croOutAnnual">+$734,400</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- 9. Speed Impact Analyzer -->
			<div class="es-calc-panel" id="tab-speed">
				<div class="es-calc-grid">
					<div class="es-card">
						<span class="es-eyebrow-pill">ANALYZER</span>
						<h3>Speed Impact Analyzer</h3>
						<p>See how website speed affects your bottom line.</p>
						<label class="es-field"><span>Current Monthly Revenue ($)</span><input type="number" id="spdRev" value="40000" min="1000" step="1000"></label>
						<label class="es-field"><span>Current Page Load Time (Seconds)</span><input type="number" id="spdCurr" value="4.5" min="1.0" max="15" step="0.5"></label>
						<label class="es-field"><span>Target Load Time (Seconds)</span><input type="number" id="spdTarget" value="1.5" min="0.5" max="10" step="0.5"></label>
					</div>
					<div class="es-dark-card es-calc-result">
						<span class="es-eyebrow-dark">PERFORMANCE REVENUE GAIN</span>
						<div class="es-calc-kpi"><span>Estimated Monthly Gain</span><strong id="spdOutGain">+$8,400</strong></div>
						<div class="es-calc-kpi-row">
							<div><span>Seconds Saved</span><strong id="spdOutSec">3.0s</strong></div>
							<div><span>Annual Revenue Boost</span><strong id="spdOutAnnual">+$100,800</strong></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
