import React, { useState } from 'react';

type TabKey = 'seo' | 'fb' | 'pricing' | 'growth' | 'keyword' | 'ltv' | 'cac' | 'cro' | 'speed';

const TABS: { key: TabKey; label: string }[] = [
  { key: 'seo', label: 'SEO ROI Calculator' },
  { key: 'fb', label: 'FB Ad Budget Estimator' },
  { key: 'pricing', label: 'Service Pricing Calculator' },
  { key: 'growth', label: 'Growth Result Predictor' },
  { key: 'keyword', label: 'Keyword Density Checker' },
  { key: 'ltv', label: 'Customer LTV Calculator' },
  { key: 'cac', label: 'CAC Calculator' },
  { key: 'cro', label: 'Conversion Rate Optimizer' },
  { key: 'speed', label: 'Speed Impact Analyzer' },
];

const PRICING_ITEMS = [
  { label: 'AI-Powered SEO & Technical Audit', price: 1500, suffix: '$1,500/mo', defaultChecked: true },
  { label: 'LLM SEO (ChatGPT / Gemini / Claude GEO)', price: 1200, suffix: '$1,200/mo', defaultChecked: false },
  { label: 'Premium WordPress / Shopify Web Design', price: 2500, suffix: '$2,500', defaultChecked: false },
  { label: 'Geo-Precision Ads Management', price: 1400, suffix: '$1,400/mo', defaultChecked: false },
  { label: 'AI Voice Agent & 24/7 Chatbot', price: 1800, suffix: '$1,800', defaultChecked: false },
  { label: 'Short-Form Video Editing & AI UGC', price: 1100, suffix: '$1,100/mo', defaultChecked: false },
];

const fmtUSD = (n: number) => `$${Math.round(n).toLocaleString('en-US')}`;

export default function CalculatorsSuite({ onBook }: { onBook: () => void }) {
  const [activeTab, setActiveTab] = useState<TabKey>('seo');

  // 1. SEO ROI
  const [seoTraffic, setSeoTraffic] = useState(10000);
  const [seoGrowth, setSeoGrowth] = useState(200);
  const [seoConv, setSeoConv] = useState(2.5);
  const [seoAov, setSeoAov] = useState(250);
  const [seoCost, setSeoCost] = useState(2500);
  const seoLeads = seoTraffic * (seoGrowth / 100) * (seoConv / 100);
  const seoRev = seoLeads * seoAov;
  const seoRoi = ((seoRev - Math.max(1, seoCost)) / Math.max(1, seoCost)) * 100;

  // 2. FB Ad Budget
  const [fbGoal, setFbGoal] = useState(50000);
  const [fbAov, setFbAov] = useState(120);
  const [fbCpc, setFbCpc] = useState(1.2);
  const [fbConv, setFbConv] = useState(3.0);
  const fbClicks = fbGoal / Math.max(1, fbAov) / (Math.max(0.1, fbConv) / 100);
  const fbBudget = fbClicks * fbCpc;
  const fbRoas = fbBudget > 0 ? fbGoal / fbBudget : 0;

  // 3. Service Pricing
  const [selectedServices, setSelectedServices] = useState<number[]>([0]);
  const pricingTotal = selectedServices.reduce((acc, idx) => acc + PRICING_ITEMS[idx].price, 0);

  // 4. Growth Predictor
  const [grRev, setGrRev] = useState(25000);
  const [grRate, setGrRate] = useState(18);
  const [grMonths, setGrMonths] = useState(12);
  const grProjected = grRev * Math.pow(1 + grRate / 100, grMonths);
  const grMult = grRev > 0 ? grProjected / grRev : 1;

  // 5. Keyword Density
  const [kwTarget, setKwTarget] = useState('AI SEO');
  const [kwText, setKwText] = useState(
    'EverSolveds delivers industry-leading AI SEO and LLM SEO strategies. With AI SEO frameworks, brands dominate Google Search and ChatGPT recommendations.'
  );
  const kwClean = kwTarget.trim().toLowerCase();
  const txtTrim = kwText.trim();
  const totalWords = txtTrim ? txtTrim.split(/\s+/).length : 0;
  let kwMatches = 0;
  if (kwClean && txtTrim) {
    const esc = kwClean.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const found = txtTrim.toLowerCase().match(new RegExp(esc, 'g'));
    kwMatches = found ? found.length : 0;
  }
  const kwWords = kwClean ? kwClean.split(/\s+/).length : 1;
  const kwDensity = totalWords > 0 ? ((kwMatches * kwWords) / totalWords) * 100 : 0;

  // 6. Customer LTV
  const [ltvAov, setLtvAov] = useState(150);
  const [ltvFreq, setLtvFreq] = useState(4);
  const [ltvYears, setLtvYears] = useState(3);
  const ltvAnnual = ltvAov * ltvFreq;
  const ltvTotal = ltvAnnual * ltvYears;

  // 7. CAC Calculator
  const [cacSpend, setCacSpend] = useState(12000);
  const [cacSales, setCacSales] = useState(4000);
  const [cacCust, setCacCust] = useState(80);
  const cacTotal = cacSpend + cacSales;
  const cacVal = cacTotal / Math.max(1, cacCust);

  // 8. Conversion Rate Optimizer
  const [croVis, setCroVis] = useState(20000);
  const [croCurr, setCroCurr] = useState(1.8);
  const [croTarget, setCroTarget] = useState(3.5);
  const [croAov, setCroAov] = useState(180);
  const croOrders = Math.max(0, croVis * (croTarget / 100 - croCurr / 100));
  const croLift = croOrders * croAov;

  // 9. Speed Impact Analyzer
  const [spdRev, setSpdRev] = useState(40000);
  const [spdCurr, setSpdCurr] = useState(4.5);
  const [spdTarget, setSpdTarget] = useState(1.5);
  const spdSaved = Math.max(0, spdCurr - spdTarget);
  const spdGain = spdRev * (spdSaved * 0.07);

  const togglePricing = (idx: number) => {
    setSelectedServices((prev) =>
      prev.includes(idx) ? prev.filter((i) => i !== idx) : [...prev, idx]
    );
  };

  return (
    <section className="es-section es-section-soft">
      <div className="es-container">
        <div className="es-calc-tabs" role="tablist" aria-label="Marketing Calculators">
          {TABS.map((t) => (
            <button
              key={t.key}
              type="button"
              className={`es-calc-tab ${activeTab === t.key ? 'is-active' : ''}`}
              role="tab"
              aria-selected={activeTab === t.key}
              onClick={() => setActiveTab(t.key)}
            >
              {t.label}
            </button>
          ))}
        </div>

        {activeTab === 'seo' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>SEO ROI Calculator</h3>
              <p>Calculate the potential return on investment for your SEO campaigns.</p>
              <label className="es-field">
                <span>Current Monthly Organic Traffic</span>
                <input type="number" value={seoTraffic} min={0} step={500} onChange={(e) => setSeoTraffic(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Target Traffic Growth (%): <strong>{seoGrowth}%</strong></span>
                <input type="range" value={seoGrowth} min={25} max={500} step={25} onChange={(e) => setSeoGrowth(Number(e.target.value) || 25)} />
              </label>
              <label className="es-field">
                <span>Conversion Rate (%)</span>
                <input type="number" value={seoConv} min={0.1} max={30} step={0.1} onChange={(e) => setSeoConv(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Average Customer Value ($)</span>
                <input type="number" value={seoAov} min={10} step={10} onChange={(e) => setSeoAov(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Monthly SEO Investment ($)</span>
                <input type="number" value={seoCost} min={100} step={100} onChange={(e) => setSeoCost(Number(e.target.value) || 1)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">PROJECTED MONTHLY IMPACT</span>
              <div className="es-calc-kpi"><span>Projected Monthly Revenue</span><strong>{fmtUSD(seoRev)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>New Monthly Leads</span><strong>{Math.round(seoLeads).toLocaleString('en-US')}</strong></div>
                <div><span>Estimated ROI</span><strong>{Math.round(seoRoi).toLocaleString('en-US')}%</strong></div>
              </div>
              <button type="button" onClick={onBook} className="es-btn es-btn-red es-btn-pill es-btn-full">Launch Your AI SEO Campaign</button>
            </div>
          </div>
        )}

        {activeTab === 'fb' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>FB Ad Budget Estimator</h3>
              <p>Estimate the budget needed to reach your target revenue on Meta &amp; Social.</p>
              <label className="es-field">
                <span>Monthly Revenue Goal ($)</span>
                <input type="number" value={fbGoal} min={1000} step={1000} onChange={(e) => setFbGoal(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Average Order Value ($)</span>
                <input type="number" value={fbAov} min={10} step={5} onChange={(e) => setFbAov(Number(e.target.value) || 1)} />
              </label>
              <label className="es-field">
                <span>Estimated Cost Per Click ($)</span>
                <input type="number" value={fbCpc} min={0.1} step={0.1} onChange={(e) => setFbCpc(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Landing Page Conversion Rate (%)</span>
                <input type="number" value={fbConv} min={0.5} max={20} step={0.5} onChange={(e) => setFbConv(Number(e.target.value) || 0.1)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">RECOMMENDED BUDGET</span>
              <div className="es-calc-kpi"><span>Recommended Monthly Ad Spend</span><strong>{fmtUSD(fbBudget)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Required Clicks</span><strong>{Math.round(fbClicks).toLocaleString('en-US')}</strong></div>
                <div><span>Projected ROAS</span><strong>{fbRoas.toFixed(1)}x</strong></div>
              </div>
              <button type="button" onClick={onBook} className="es-btn es-btn-red es-btn-pill es-btn-full">Launch Geo-Precision Ads</button>
            </div>
          </div>
        )}

        {activeTab === 'pricing' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>Service Pricing Calculator</h3>
              <p>Determine the ideal pricing for your digital services.</p>
              <div className="es-check-list">
                {PRICING_ITEMS.map((item, idx) => (
                  <label key={item.label} className="es-check-item">
                    <input
                      type="checkbox"
                      checked={selectedServices.includes(idx)}
                      onChange={() => togglePricing(idx)}
                    />
                    <span>{item.label}</span>
                    <strong>{item.suffix}</strong>
                  </label>
                ))}
              </div>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">ESTIMATED INVESTMENT</span>
              <div className="es-calc-kpi"><span>Estimated Package Total</span><strong>{fmtUSD(pricingTotal)}</strong></div>
              <p className="es-text-muted-dark">Includes dedicated strategist, EverAnalytics reporting, and 24/7 AI support.</p>
              <button type="button" onClick={onBook} className="es-btn es-btn-red es-btn-pill es-btn-full">Lock In Custom Proposal</button>
            </div>
          </div>
        )}

        {activeTab === 'growth' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>Growth Result Predictor</h3>
              <p>Predict your business growth based on current marketing metrics.</p>
              <label className="es-field">
                <span>Current Monthly Revenue ($)</span>
                <input type="number" value={grRev} min={1000} step={1000} onChange={(e) => setGrRev(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Monthly Compounding Growth Rate (%)</span>
                <input type="number" value={grRate} min={1} max={100} step={1} onChange={(e) => setGrRate(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Time Horizon (Months)</span>
                <input type="number" value={grMonths} min={3} max={36} step={1} onChange={(e) => setGrMonths(Number(e.target.value) || 1)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">COMPOUNDED FORECAST</span>
              <div className="es-calc-kpi"><span>Projected Monthly Revenue</span><strong>{fmtUSD(grProjected)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Total Growth Multiple</span><strong>{grMult.toFixed(1)}x</strong></div>
                <div><span>Annualized Run Rate</span><strong>${((grProjected * 12) / 1000000).toFixed(2)}M</strong></div>
              </div>
              <button type="button" onClick={onBook} className="es-btn es-btn-red es-btn-pill es-btn-full">Build Your AI Growth Roadmap</button>
            </div>
          </div>
        )}

        {activeTab === 'keyword' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">ANALYZER</span>
              <h3>Keyword Density Checker</h3>
              <p>Analyze your content for optimal keyword distribution.</p>
              <label className="es-field">
                <span>Target Keyword</span>
                <input type="text" value={kwTarget} onChange={(e) => setKwTarget(e.target.value)} />
              </label>
              <label className="es-field">
                <span>Paste Content</span>
                <textarea rows={5} value={kwText} onChange={(e) => setKwText(e.target.value)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">CONTENT ANALYSIS</span>
              <div className="es-calc-kpi"><span>Keyword Density</span><strong>{kwDensity.toFixed(1)}%</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Total Words</span><strong>{totalWords}</strong></div>
                <div><span>Exact Matches</span><strong>{kwMatches}</strong></div>
              </div>
              <p className="es-text-muted-dark">Ideal natural density for primary SEO keywords is typically 1.0% – 2.5%.</p>
            </div>
          </div>
        )}

        {activeTab === 'ltv' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>Customer LTV Calculator</h3>
              <p>Calculate the lifetime value of your customers.</p>
              <label className="es-field">
                <span>Average Purchase Value ($)</span>
                <input type="number" value={ltvAov} min={5} step={5} onChange={(e) => setLtvAov(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Purchases Per Year</span>
                <input type="number" value={ltvFreq} min={1} step={1} onChange={(e) => setLtvFreq(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Average Customer Lifespan (Years)</span>
                <input type="number" value={ltvYears} min={1} step={0.5} onChange={(e) => setLtvYears(Number(e.target.value) || 0)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">LIFETIME VALUE</span>
              <div className="es-calc-kpi"><span>Customer Lifetime Value (LTV)</span><strong>{fmtUSD(ltvTotal)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Annual Value</span><strong>{fmtUSD(ltvAnnual)}</strong></div>
                <div><span>Max Healthy CAC (3:1)</span><strong>{fmtUSD(ltvTotal / 3)}</strong></div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'cac' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">CALCULATOR</span>
              <h3>CAC Calculator</h3>
              <p>Measure your Customer Acquisition Cost across channels.</p>
              <label className="es-field">
                <span>Total Marketing &amp; Ad Spend ($)</span>
                <input type="number" value={cacSpend} min={100} step={500} onChange={(e) => setCacSpend(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Sales &amp; Agency Costs ($)</span>
                <input type="number" value={cacSales} min={0} step={250} onChange={(e) => setCacSales(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>New Customers Acquired</span>
                <input type="number" value={cacCust} min={1} step={1} onChange={(e) => setCacCust(Number(e.target.value) || 1)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">ACQUISITION METRICS</span>
              <div className="es-calc-kpi"><span>Customer Acquisition Cost (CAC)</span><strong>{fmtUSD(cacVal)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Total Investment</span><strong>{fmtUSD(cacTotal)}</strong></div>
                <div><span>Cost per 10 Customers</span><strong>{fmtUSD(cacVal * 10)}</strong></div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'cro' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">OPTIMIZER</span>
              <h3>Conversion Rate Optimizer</h3>
              <p>Estimate the impact of conversion rate improvements.</p>
              <label className="es-field">
                <span>Monthly Visitors</span>
                <input type="number" value={croVis} min={100} step={500} onChange={(e) => setCroVis(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Current Conversion Rate (%)</span>
                <input type="number" value={croCurr} min={0.1} step={0.1} onChange={(e) => setCroCurr(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Target Conversion Rate (%)</span>
                <input type="number" value={croTarget} min={0.2} step={0.1} onChange={(e) => setCroTarget(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Average Order Value ($)</span>
                <input type="number" value={croAov} min={10} step={10} onChange={(e) => setCroAov(Number(e.target.value) || 0)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">CONVERSION LIFT</span>
              <div className="es-calc-kpi"><span>Monthly Revenue Lift</span><strong>+{fmtUSD(croLift)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Extra Monthly Orders</span><strong>+{Math.round(croOrders).toLocaleString('en-US')}</strong></div>
                <div><span>Annualized Revenue Lift</span><strong>+{fmtUSD(croLift * 12)}</strong></div>
              </div>
            </div>
          </div>
        )}

        {activeTab === 'speed' && (
          <div className="es-calc-grid">
            <div className="es-card">
              <span className="es-eyebrow-pill">ANALYZER</span>
              <h3>Speed Impact Analyzer</h3>
              <p>See how website speed affects your bottom line.</p>
              <label className="es-field">
                <span>Current Monthly Revenue ($)</span>
                <input type="number" value={spdRev} min={1000} step={1000} onChange={(e) => setSpdRev(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Current Page Load Time (Seconds)</span>
                <input type="number" value={spdCurr} min={1} max={15} step={0.5} onChange={(e) => setSpdCurr(Number(e.target.value) || 0)} />
              </label>
              <label className="es-field">
                <span>Target Load Time (Seconds)</span>
                <input type="number" value={spdTarget} min={0.5} max={10} step={0.5} onChange={(e) => setSpdTarget(Number(e.target.value) || 0)} />
              </label>
            </div>
            <div className="es-dark-card es-calc-result">
              <span className="es-eyebrow-dark">PERFORMANCE REVENUE GAIN</span>
              <div className="es-calc-kpi"><span>Estimated Monthly Gain</span><strong>+{fmtUSD(spdGain)}</strong></div>
              <div className="es-calc-kpi-row">
                <div><span>Seconds Saved</span><strong>{spdSaved.toFixed(1)}s</strong></div>
                <div><span>Annual Revenue Boost</span><strong>+{fmtUSD(spdGain * 12)}</strong></div>
              </div>
            </div>
          </div>
        )}
      </div>
    </section>
  );
}
