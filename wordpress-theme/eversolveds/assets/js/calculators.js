(function () {
  'use strict';

  var tabs = document.querySelectorAll('.es-calc-tab');
  var panels = document.querySelectorAll('.es-calc-panel');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-tab');
      tabs.forEach(function (t) {
        t.classList.toggle('is-active', t === tab);
        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
      });
      panels.forEach(function (p) {
        p.classList.toggle('is-active', p.id === 'tab-' + target);
      });
    });
  });

  function num(id, fallback) {
    var el = document.getElementById(id);
    if (!el) return fallback || 0;
    var v = parseFloat(el.value);
    return isNaN(v) ? (fallback || 0) : v;
  }
  function setText(id, text) {
    var el = document.getElementById(id);
    if (el) el.textContent = text;
  }
  function fmtUSD(n) {
    return '$' + Math.round(n).toLocaleString('en-US');
  }

  // 1. SEO ROI
  function calcSeo() {
    var traffic = num('seoTraffic', 10000);
    var growth = num('seoGrowth', 200);
    var conv = num('seoConv', 2.5);
    var aov = num('seoAov', 250);
    var cost = Math.max(1, num('seoCost', 2500));
    setText('seoGrowthVal', growth + '%');
    var leads = traffic * (growth / 100) * (conv / 100);
    var rev = leads * aov;
    var roi = ((rev - cost) / cost) * 100;
    setText('seoOutRev', fmtUSD(rev));
    setText('seoOutLeads', Math.round(leads).toLocaleString('en-US'));
    setText('seoOutRoi', Math.round(roi).toLocaleString('en-US') + '%');
  }
  ['seoTraffic', 'seoGrowth', 'seoConv', 'seoAov', 'seoCost'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcSeo);
  });
  calcSeo();

  // 2. FB Ad Budget
  function calcFb() {
    var goal = num('fbGoal', 50000);
    var aov = Math.max(1, num('fbAov', 120));
    var cpc = num('fbCpc', 1.2);
    var conv = Math.max(0.1, num('fbConv', 3.0));
    var clicks = (goal / aov) / (conv / 100);
    var budget = clicks * cpc;
    var roas = budget > 0 ? goal / budget : 0;
    setText('fbOutBudget', fmtUSD(budget));
    setText('fbOutClicks', Math.round(clicks).toLocaleString('en-US'));
    setText('fbOutRoas', roas.toFixed(1) + 'x');
  }
  ['fbGoal', 'fbAov', 'fbCpc', 'fbConv'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcFb);
  });
  calcFb();

  // 3. Service Pricing
  function calcPricing() {
    var total = 0;
    document.querySelectorAll('#pricingChecks input[type="checkbox"]').forEach(function (c) {
      if (c.checked) total += parseFloat(c.value) || 0;
    });
    setText('pricingOutTotal', fmtUSD(total));
  }
  document.querySelectorAll('#pricingChecks input[type="checkbox"]').forEach(function (c) {
    c.addEventListener('change', calcPricing);
  });
  calcPricing();

  // 4. Growth Result Predictor
  function calcGrowth() {
    var rev = num('grRev', 25000);
    var rate = num('grRate', 18) / 100;
    var months = num('grMonths', 12);
    var projected = rev * Math.pow(1 + rate, months);
    var mult = rev > 0 ? projected / rev : 1;
    setText('grOutRev', fmtUSD(projected));
    setText('grOutMult', mult.toFixed(1) + 'x');
    setText('grOutArr', '$' + ((projected * 12) / 1000000).toFixed(2) + 'M');
  }
  ['grRev', 'grRate', 'grMonths'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcGrowth);
  });
  calcGrowth();

  // 5. Keyword Density Checker
  function calcKw() {
    var kwEl = document.getElementById('kwTarget');
    var txtEl = document.getElementById('kwText');
    if (!kwEl || !txtEl) return;
    var kw = kwEl.value.trim().toLowerCase();
    var txt = txtEl.value.trim();
    var words = txt ? txt.split(/\s+/).length : 0;
    var matches = 0;
    if (kw && txt) {
      var escaped = kw.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
      var found = txt.toLowerCase().match(new RegExp(escaped, 'g'));
      matches = found ? found.length : 0;
    }
    var kwWords = kw ? kw.split(/\s+/).length : 1;
    var density = words > 0 ? ((matches * kwWords) / words) * 100 : 0;
    setText('kwOutDensity', density.toFixed(1) + '%');
    setText('kwOutWords', String(words));
    setText('kwOutMatches', String(matches));
  }
  ['kwTarget', 'kwText'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcKw);
  });
  calcKw();

  // 6. Customer LTV
  function calcLtv() {
    var aov = num('ltvAov', 150);
    var freq = num('ltvFreq', 4);
    var years = num('ltvYears', 3);
    var annual = aov * freq;
    var total = annual * years;
    setText('ltvOutTotal', fmtUSD(total));
    setText('ltvOutAnnual', fmtUSD(annual));
    setText('ltvOutMaxCac', fmtUSD(total / 3));
  }
  ['ltvAov', 'ltvFreq', 'ltvYears'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcLtv);
  });
  calcLtv();

  // 7. CAC Calculator
  function calcCac() {
    var spend = num('cacSpend', 12000);
    var sales = num('cacSales', 4000);
    var cust = Math.max(1, num('cacCust', 80));
    var total = spend + sales;
    var cac = total / cust;
    setText('cacOutVal', fmtUSD(cac));
    setText('cacOutTotal', fmtUSD(total));
    setText('cacOut10', fmtUSD(cac * 10));
  }
  ['cacSpend', 'cacSales', 'cacCust'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcCac);
  });
  calcCac();

  // 8. Conversion Rate Optimizer
  function calcCro() {
    var vis = num('croVis', 20000);
    var curr = num('croCurr', 1.8) / 100;
    var target = num('croTarget', 3.5) / 100;
    var aov = num('croAov', 180);
    var extraOrders = Math.max(0, vis * (target - curr));
    var lift = extraOrders * aov;
    setText('croOutLift', '+' + fmtUSD(lift));
    setText('croOutOrders', '+' + Math.round(extraOrders).toLocaleString('en-US'));
    setText('croOutAnnual', '+' + fmtUSD(lift * 12));
  }
  ['croVis', 'croCurr', 'croTarget', 'croAov'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcCro);
  });
  calcCro();

  // 9. Speed Impact Analyzer (~7% conversion lift per second saved)
  function calcSpeed() {
    var rev = num('spdRev', 40000);
    var curr = num('spdCurr', 4.5);
    var target = num('spdTarget', 1.5);
    var saved = Math.max(0, curr - target);
    var gain = rev * (saved * 0.07);
    setText('spdOutGain', '+' + fmtUSD(gain));
    setText('spdOutSec', saved.toFixed(1) + 's');
    setText('spdOutAnnual', '+' + fmtUSD(gain * 12));
  }
  ['spdRev', 'spdCurr', 'spdTarget'].forEach(function (id) {
    var el = document.getElementById(id); if (el) el.addEventListener('input', calcSpeed);
  });
  calcSpeed();
})();
