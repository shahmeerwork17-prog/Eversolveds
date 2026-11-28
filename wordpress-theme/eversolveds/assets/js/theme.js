(function () {
  'use strict';

  document.documentElement.classList.add('js-enabled');

  // 0. Cinematic Opening Sequence & Hero Video Reduced-Motion Handling
  var rootEl = document.documentElement;
  var introOverlay = document.getElementById('esIntroOverlay');
  var heroBgVideo = document.querySelector('.es-hero-bg-video');
  var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  if (heroBgVideo && prefersReducedMotion) {
    heroBgVideo.pause();
  }

  if (rootEl.classList.contains('es-intro-active')) {
    if (prefersReducedMotion || !introOverlay) {
      rootEl.classList.remove('es-intro-active', 'es-intro-revealing');
      if (introOverlay && introOverlay.parentNode) introOverlay.parentNode.removeChild(introOverlay);
    } else {
      setTimeout(function () {
        rootEl.classList.add('es-intro-revealing');
        rootEl.classList.remove('es-intro-active');
      }, 840);
      setTimeout(function () {
        rootEl.classList.remove('es-intro-active', 'es-intro-revealing');
        if (introOverlay && introOverlay.parentNode) {
          introOverlay.parentNode.removeChild(introOverlay);
        }
      }, 1440);
    }
  }

  // 1. Sticky header scroll state
  var header = document.getElementById('esHeader');
  if (header) {
    window.addEventListener('scroll', function () {
      header.classList.toggle('is-scrolled', window.scrollY > 24);
    }, { passive: true });
  }

  // 2. Desktop Services & Reviews dropdown state + Mobile drawer & Services panel
  var mobileToggle = document.getElementById('esMobileToggle');
  var mobileDrawer = document.getElementById('esMobileDrawer');
  var mobileClose = document.getElementById('esMobileClose');
  var mobileServicesToggle = document.getElementById('esMobileServicesToggle');
  var mobileServicesPanel = document.getElementById('esMobileServicesPanel');
  var dropdownItems = document.querySelectorAll('.es-has-dropdown');

  function closeAllDropdowns() {
    dropdownItems.forEach(function (li) {
      li.classList.remove('is-open');
      var trigger = li.querySelector('.es-dropdown-trigger');
      var menu = li.querySelector('[role="menu"]');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      if (menu) menu.setAttribute('aria-hidden', 'true');
    });
  }

  function setMobileServices(open) {
    if (!mobileServicesToggle || !mobileServicesPanel) return;
    mobileServicesToggle.classList.toggle('is-open', open);
    mobileServicesToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    mobileServicesPanel.hidden = !open;
  }

  function setDrawer(open) {
    if (!mobileDrawer) return;
    mobileDrawer.classList.toggle('is-open', open);
    mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (!open) setMobileServices(false);
  }

  var hoverLeaveTimer = null;

  function clearHoverTimer() {
    if (hoverLeaveTimer !== null) {
      clearTimeout(hoverLeaveTimer);
      hoverLeaveTimer = null;
    }
  }

  function openDropdownItem(li) {
    clearHoverTimer();
    closeAllDropdowns();
    var trigger = li.querySelector('.es-dropdown-trigger');
    var menu = li.querySelector('[role="menu"]');
    li.classList.add('is-open');
    if (trigger) trigger.setAttribute('aria-expanded', 'true');
    if (menu) menu.setAttribute('aria-hidden', 'false');
  }

  dropdownItems.forEach(function (li) {
    var trigger = li.querySelector('.es-dropdown-trigger');
    var menu = li.querySelector('[role="menu"]');
    var hoverOpenedAt = 0;
    if (!trigger) return;

    li.addEventListener('pointerenter', function (e) {
      if (e.pointerType === 'touch') return;
      hoverOpenedAt = Date.now();
      openDropdownItem(li);
    });

    li.addEventListener('pointerleave', function (e) {
      if (e.pointerType === 'touch') return;
      clearHoverTimer();
      hoverLeaveTimer = setTimeout(function () {
        if (li.classList.contains('is-open')) {
          closeAllDropdowns();
        }
      }, 90);
    });

    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      clearHoverTimer();
      if (li.classList.contains('is-open') && (Date.now() - hoverOpenedAt) < 450) {
        return;
      }
      if (li.classList.contains('is-open')) {
        closeAllDropdowns();
      } else {
        openDropdownItem(li);
      }
    });

    if (menu) {
      menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) {
          clearHoverTimer();
          closeAllDropdowns();
          if (document.activeElement && document.activeElement.blur) {
            document.activeElement.blur();
          }
        }
      });
    }
  });

  document.addEventListener('mousedown', function (e) {
    if (!e.target.closest('.es-has-dropdown')) {
      closeAllDropdowns();
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAllDropdowns();
      setDrawer(false);
    }
  });

  if (mobileToggle) {
    mobileToggle.addEventListener('click', function () {
      closeAllDropdowns();
      setDrawer(true);
    });
  }
  if (mobileClose) mobileClose.addEventListener('click', function () { setDrawer(false); });
  if (mobileServicesToggle) {
    mobileServicesToggle.addEventListener('click', function () {
      setMobileServices(mobileServicesPanel ? mobileServicesPanel.hidden : false);
    });
  }
  if (mobileDrawer) {
    mobileDrawer.addEventListener('click', function (e) {
      if (e.target.closest('a')) {
        setDrawer(false);
      }
    });
  }

  // 3. Scroll reveal observer
  var reveals = document.querySelectorAll('.es-reveal');
  if ('IntersectionObserver' in window && reveals.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-visible'); });
  }

  // 4. FAQ Accordion + Search + Show More / Show All
  document.querySelectorAll('.es-faq-list').forEach(function (faqList) {
    var scope = faqList.closest('section') || document;
    var faqShowBtn = scope.querySelector('#esFaqShowAll, .es-faq-more-wrap button');
    var faqSearch = scope.querySelector('#esFaqSearch, .es-faq-search');
    var initialCount = faqShowBtn ? parseInt(faqShowBtn.getAttribute('data-initial-count') || '10', 10) : 10;
    var isExpanded = false;

    faqList.addEventListener('click', function (e) {
      var btn = e.target.closest('.es-faq-q');
      if (!btn) return;
      var item = btn.closest('.es-faq-item');
      var ans = item.querySelector('.es-faq-a');
      var isOpen = item.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (ans) ans.hidden = !isOpen;
    });

    if (faqShowBtn) {
      faqShowBtn.addEventListener('click', function () {
        var moreLabel = faqShowBtn.getAttribute('data-more-label');
        var lessLabel = faqShowBtn.getAttribute('data-less-label');
        if (moreLabel && lessLabel) {
          isExpanded = !isExpanded;
          faqList.querySelectorAll('.es-faq-item').forEach(function (el, idx) {
            if (isExpanded || idx < initialCount) {
              el.classList.remove('es-faq-hidden');
            } else {
              el.classList.add('es-faq-hidden');
            }
          });
          faqShowBtn.textContent = isExpanded ? lessLabel : moreLabel;
        } else {
          isExpanded = true;
          faqList.querySelectorAll('.es-faq-hidden').forEach(function (el) {
            el.classList.remove('es-faq-hidden');
          });
          faqShowBtn.style.display = 'none';
        }
      });
    }

    if (faqSearch) {
      faqSearch.addEventListener('input', function () {
        var q = faqSearch.value.trim().toLowerCase();
        faqList.querySelectorAll('.es-faq-item').forEach(function (el, idx) {
          var txt = el.getAttribute('data-faq-text') || '';
          if (!q) {
            el.style.display = '';
            if (!isExpanded && idx >= initialCount) {
              el.classList.add('es-faq-hidden');
            }
          } else {
            el.classList.remove('es-faq-hidden');
            el.style.display = txt.indexOf(q) !== -1 ? '' : 'none';
          }
        });
      });
    }
  });

  // 5. Floating AI Assistant Chat Popup
  var chatToggle = document.getElementById('esChatToggle');
  var chatPopup = document.getElementById('esChatPopup');
  var chatClose = document.getElementById('esChatClose');
  var chatForm = document.getElementById('esChatForm');
  var chatInput = document.getElementById('esChatInput');
  var chatMessages = document.getElementById('esChatMessages');

  function setChat(open) {
    if (!chatPopup) return;
    chatPopup.classList.toggle('is-open', open);
    chatPopup.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (chatToggle) chatToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && chatInput) chatInput.focus();
  }
  if (chatToggle) chatToggle.addEventListener('click', function () { setChat(!chatPopup.classList.contains('is-open')); });
  if (chatClose) chatClose.addEventListener('click', function () { setChat(false); });

  function appendChatMsg(text, isUser) {
    if (!chatMessages) return;
    var div = document.createElement('div');
    div.className = 'es-chat-msg ' + (isUser ? 'es-chat-msg-user' : 'es-chat-msg-bot');
    div.textContent = text;
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  if (chatForm) {
    chatForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = chatInput.value.trim();
      if (!msg) return;
      appendChatMsg(msg, true);
      chatInput.value = '';

      if (window.everSolvedsData && window.everSolvedsData.ajaxUrl) {
        var fd = new FormData();
        fd.append('action', 'eversolveds_ai_chat');
        fd.append('nonce', window.everSolvedsData.nonce);
        fd.append('message', msg);
        fetch(window.everSolvedsData.ajaxUrl, { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            appendChatMsg(res.success && res.data && res.data.reply ? res.data.reply : 'Thanks for reaching out! Click "Book an Appointment" to speak with our team.', false);
          })
          .catch(function () {
            appendChatMsg('Thanks for reaching out! Book a free 30-min consultation or message us on WhatsApp.', false);
          });
      } else {
        appendChatMsg('Thanks for asking! EverSolveds specializes in AI SEO, LLM SEO (GEO), Web Design, and AI Automation. Click "Book an Appointment" to get started.', false);
      }
    });
  }

  // 6. Generic WP AJAX Form Helper
  function bindAjaxForm(formId, feedbackId, actionName) {
    var form = document.getElementById(formId);
    var fb = document.getElementById(feedbackId);
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (fb) { fb.textContent = 'Sending...'; fb.className = 'es-form-feedback'; }
      var fd = new FormData(form);
      fd.append('action', actionName);
      if (window.everSolvedsData && window.everSolvedsData.nonce) {
        fd.append('nonce', window.everSolvedsData.nonce);
      }
      if (!window.everSolvedsData || !window.everSolvedsData.ajaxUrl) {
        if (fb) { fb.textContent = 'Submitted! (Connect to WordPress admin-ajax.php on live server)'; fb.className = 'es-form-feedback is-success'; }
        form.reset();
        return;
      }
      fetch(window.everSolvedsData.ajaxUrl, { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (fb) {
            fb.textContent = res.data && res.data.message ? res.data.message : 'Request processed.';
            fb.className = 'es-form-feedback ' + (res.success ? 'is-success' : 'is-error');
          }
          if (res.success) form.reset();
        })
        .catch(function () {
          if (fb) { fb.textContent = 'Network error. Please try again.'; fb.className = 'es-form-feedback is-error'; }
        });
    });
  }

  bindAjaxForm('esNewsletterForm', 'esNewsletterFeedback', 'eversolveds_newsletter');
  bindAjaxForm('esContactForm', 'esContactFeedback', 'eversolveds_contact');
  bindAjaxForm('esBookingForm', 'esBookingFeedback', 'eversolveds_booking');

  // 7. Reviews Page Show More / Show Fewer Toggle
  var reviewsGrid = document.getElementById('esReviewsGrid');
  var reviewsShowMoreBtn = document.getElementById('esReviewsShowMore');
  if (reviewsGrid && reviewsShowMoreBtn) {
    var reviewsInitialCount = parseInt(reviewsShowMoreBtn.getAttribute('data-initial-count') || '12', 10);
    var reviewsExpanded = false;
    reviewsShowMoreBtn.addEventListener('click', function () {
      reviewsExpanded = !reviewsExpanded;
      var moreLabel = reviewsShowMoreBtn.getAttribute('data-more-label') || 'Show More Reviews';
      var lessLabel = reviewsShowMoreBtn.getAttribute('data-less-label') || 'Show Fewer Reviews';
      reviewsGrid.querySelectorAll('.es-review-card-grid').forEach(function (card, idx) {
        if (idx >= reviewsInitialCount) {
          if (reviewsExpanded) {
            card.classList.remove('es-review-hidden');
            card.classList.add('es-review-reveal');
          } else {
            card.classList.add('es-review-hidden');
            card.classList.remove('es-review-reveal');
          }
        }
      });
      reviewsShowMoreBtn.textContent = reviewsExpanded ? lessLabel : moreLabel;
    });
  }

  // 8. Cinematic 5-Scene Growth Video Controller
  var cineStage = document.getElementById('esCineStage');
  var cineTitle = document.getElementById('esCineTitle');
  var cineDesc = document.getElementById('esCineDesc');
  var cineMetric = document.getElementById('esCineMetric');
  var cineVisBox = document.getElementById('esVisBox');
  var cinePlayBtn = document.getElementById('esCinePlayBtn');
  var cineSoundBtn = document.getElementById('esCineSoundBtn');
  var cineSegments = document.querySelectorAll('.es-cine-segment');
  var growthStageItems = document.querySelectorAll('.es-growth-stage-item');

  if (cineStage) {
    var scenes = [
      { title: 'Scene 1: Business Downfall (0–4s)', desc: 'Low website traffic, declining impressions, and poor search visibility.', metric: '-42% Traffic (Struggling)', type: 'downfall', html: '<div class="es-vis-chart es-vis-down"><div class="es-vis-bar" style="height:80%;"></div><div class="es-vis-bar" style="height:60%;"></div><div class="es-vis-bar" style="height:35%;"></div><div class="es-vis-bar" style="height:20%;"></div><div class="es-vis-alert">DECLINING REACH // ⚠️ AUDIT REQUIRED</div></div>' },
      { title: 'Scene 2: SEO & Strategy (4–8s)', desc: 'Comprehensive SEO audit, keyword matrix, and digital marketing roadmap.', metric: '150+ Target Keywords Mapped', type: 'strategy', html: '<div class="es-vis-audit"><div class="es-vis-node">SEO Audit Engine: Running...</div><div class="es-vis-node">Keyword Vector Mapped: +150</div><div class="es-vis-node">Technical Core Web Vitals: 99/100</div></div>' },
      { title: 'Scene 3: Ranking Surge (8–13s)', desc: 'Search rankings climbing into top 3 positions with exponential traffic growth.', metric: '+340% Organic Impressions', type: 'ranking', html: '<div class="es-vis-chart es-vis-up"><div class="es-vis-bar" style="height:30%;"></div><div class="es-vis-bar" style="height:55%;"></div><div class="es-vis-bar" style="height:85%;"></div><div class="es-vis-bar" style="height:100%;"></div><div class="es-vis-surge">🚀 RANKINGS SURGE #1 IN CHATGPT &amp; GOOGLE</div></div>' },
      { title: 'Scene 4: Business Growth (13–17s)', desc: 'Surging customer enquiries, qualified inbound leads, and closed sales.', metric: '4.8X Revenue & Orders', type: 'growth', html: '<div class="es-vis-leads"><div class="es-vis-lead-card">🔥 New Client Enquiry: $45,000 Enterprise SEO</div><div class="es-vis-lead-card">📈 Shopify Orders Spike: +320% Today</div></div>' },
      { title: 'Scene 5: Brand Reveal (17–20s)', desc: 'See What Growth Looks Like — EverSolveds Digital Empire.', metric: 'Dominant Market Authority', type: 'reveal', html: '<div class="es-vis-reveal"><h2>EVERSOLVEDS</h2><p>See What Growth Looks Like</p></div>' }
    ];

    var currentScene = 0;
    var isPlaying = true;
    var soundOn = false;
    var timer = null;

    function renderScene(idx) {
      currentScene = idx;
      var s = scenes[idx];
      if (cineTitle) cineTitle.textContent = s.title;
      if (cineDesc) cineDesc.textContent = s.desc;
      if (cineMetric) cineMetric.textContent = s.metric;
      if (cineVisBox) cineVisBox.innerHTML = s.html;
      cineStage.className = 'es-cinematic-stage es-scene-' + s.type;

      cineSegments.forEach(function (seg, i) {
        seg.classList.toggle('is-active', i === idx);
      });
      growthStageItems.forEach(function (item, i) {
        item.classList.toggle('is-active', i === idx);
      });
    }

    function startTimer() {
      if (timer) clearInterval(timer);
      if (!isPlaying) return;
      timer = setInterval(function () {
        currentScene = (currentScene + 1) % scenes.length;
        renderScene(currentScene);
      }, 4000);
    }

    if (cinePlayBtn) {
      cinePlayBtn.addEventListener('click', function () {
        isPlaying = !isPlaying;
        cinePlayBtn.textContent = isPlaying ? '⏸ Pause' : '▶ Play';
        if (isPlaying) {
          startTimer();
        } else {
          if (timer) clearInterval(timer);
        }
      });
    }

    if (cineSoundBtn) {
      cineSoundBtn.addEventListener('click', function () {
        soundOn = !soundOn;
        cineSoundBtn.textContent = soundOn ? '🔊 Sound On' : '🔇 Sound Off';
      });
    }

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-scene]');
      if (!btn) return;
      var idx = parseInt(btn.getAttribute('data-scene'), 10);
      if (!isNaN(idx)) {
        isPlaying = false;
        if (cinePlayBtn) cinePlayBtn.textContent = '▶ Play';
        if (timer) clearInterval(timer);
        renderScene(idx);
      }
    });

    startTimer();
  }
})();
