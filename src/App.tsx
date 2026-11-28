import React, { useEffect, useRef, useState } from 'react';
import CalculatorsSuite from './components/CalculatorsSuite';
import { EsIcon, EsStars } from './components/Icons';
import {
  ADVANCED_AI_SERVICES,
  BLOG_ARTICLES,
  BlogArticle,
  CASE_STUDIES,
  CORE_CAPABILITIES,
  FAQS_DATA,
  LEGAL_PAGES,
  MEGAMENU_COLUMNS,
  REVIEWS_DATA,
  REVIEWS_PAGE_ADDITIONAL_SAMPLES,
  REVIEWS_PAGE_INITIAL_SAMPLES,
  SERVICE_ALL_FAQS,
  SERVICE_FAQS,
  SERVICES_CATALOG,
  SITEMAP_SILOS,
} from './data/eversolvedsData';

type PageKey =
  | 'home'
  | 'services'
  | 'service-detail'
  | 'tools'
  | 'ceo'
  | 'about'
  | 'blog'
  | 'blog-post'
  | 'reviews'
  | 'contact'
  | 'booking'
  | 'sitemap'
  | 'legal'
  | 'theme-guide';

interface ChatMsg {
  sender: 'bot' | 'user';
  text: string;
}

const SERVICE_SLUGS = new Set(Object.keys(SERVICES_CATALOG));

function getAiAssistantReply(input: string): string {
  const q = input.toLowerCase();
  if (q.includes('seo') || q.includes('llm') || q.includes('chatgpt') || q.includes('rank')) {
    return 'Our AI SEO & LLM SEO (GEO) systems optimize your entity authority so both Google and ChatGPT/Gemini/Claude recommend your brand first. Visit the AI SEO page or book a free audit session!';
  }
  if (q.includes('price') || q.includes('cost') || q.includes('budget') || q.includes('calculator')) {
    return 'Explore our 9 interactive ROI, Ad Spend & Service Pricing calculators on the Tools page — or book a strategy call for a tailored enterprise proposal.';
  }
  if (q.includes('video') || q.includes('ugc') || q.includes('creative')) {
    return 'Our Creative Studio produces retention-engineered short-form reels, long-form YouTube documentaries, and AI UGC ads. Check out our Video Editing showcase!';
  }
  if (q.includes('web') || q.includes('shopify') || q.includes('wordpress') || q.includes('react')) {
    return 'We have engineered 2000+ high-converting WordPress themes, luxury Shopify stores, and custom React web applications built for sub-2s Core Web Vitals.';
  }
  if (q.includes('book') || q.includes('call') || q.includes('consult') || q.includes('contact')) {
    return 'You can lock in a 30-minute Quick-Start Strategy Session on our Book an Appointment page or reach us anytime at info@eversolveds.com or +92 315 5163689.';
  }
  return 'EverSolveds specializes in AI-Powered SEO, LLM SEO (GEO), Geo-Precision Ads, AI Voice Agents, Custom Web Design, and Viral Video Editing. Would you like to book a free 30-minute strategy session?';
}

function BottomCtaAndMap({
  onContact,
  onBooking,
}: {
  onContact: () => void;
  onBooking: () => void;
}) {
  return (
    <section className="es-section">
      <div className="es-container">
        <div className="es-bottom-cta es-reveal">
          <h2>Ready to Grow Your AI Power?</h2>
          <p>
            Join the 2000+ brands that have already transformed their digital presence with
            EverSolveds. Let&apos;s build your future today.
          </p>
          <div className="es-bottom-cta-btns">
            <button
              type="button"
              onClick={onContact}
              className="es-btn es-btn-white es-btn-pill es-btn-lg"
            >
              Start Your Project Now
            </button>
            <button
              type="button"
              onClick={onBooking}
              className="es-btn es-btn-red es-btn-pill es-btn-lg"
            >
              Book Free Consultation
            </button>
          </div>
          <div className="es-trust-note">Trusted by 10,000+ customers globally</div>
        </div>

        <div className="es-map-card es-reveal">
          <div className="es-map-head">
            <div>
              <h3>Our Global Headquarters</h3>
              <p>Blue Area, Sector G-6/F-6, Islamabad, Pakistan</p>
            </div>
            <span className="es-map-pill">
              <EsIcon name="globe" className="es-icon-xs" />
              Serving Clients in 50+ Countries
            </span>
          </div>
          <div className="es-map-embed">
            <iframe
              title="EverSolveds Global Headquarters Map"
              src="https://maps.google.com/maps?q=Islamabad%2C%20Pakistan&t=&z=12&ie=UTF8&iwloc=&output=embed"
              loading="lazy"
              referrerPolicy="no-referrer-when-downgrade"
              allowFullScreen
            />
          </div>
        </div>
      </div>
    </section>
  );
}

export default function App() {
  const [page, setPage] = useState<PageKey>('home');
  const [serviceSlug, setServiceSlug] = useState<string>('ai-seo');
  const [legalSlug, setLegalSlug] = useState<string>('privacy-policy');
  const [activeArticle, setActiveArticle] = useState<BlogArticle>(BLOG_ARTICLES[0]);

  const [scrolled, setScrolled] = useState(false);
  const [introPhase, setIntroPhase] = useState<'playing' | 'revealing' | 'done'>(() => {
    if (typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches) {
      return 'done';
    }
    return 'playing';
  });
  const [openDropdown, setOpenDropdown] = useState<'services' | 'reviews' | null>(null);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [mobileServicesOpen, setMobileServicesOpen] = useState(false);
  const navRef = useRef<HTMLElement>(null);
  const heroVideoRef = useRef<HTMLVideoElement>(null);
  const [isTransitioning, setIsTransitioning] = useState(false);
  const [growthScene, setGrowthScene] = useState(0);
  const [growthPlaying, setGrowthPlaying] = useState(true);
  const [growthMuted, setGrowthMuted] = useState(true);
  const [growthProgress, setGrowthProgress] = useState(0); // 0 to 100%

  const growthScenesList = [
    { title: 'Scene 1: Business Downfall (0–4s)', desc: 'Low website traffic, declining impressions, and poor search visibility.', metric: '-42% Traffic (Struggling)', type: 'downfall' },
    { title: 'Scene 2: SEO & Strategy (4–8s)', desc: 'Comprehensive SEO audit, keyword matrix, and digital marketing roadmap.', metric: '150+ Target Keywords Mapped', type: 'strategy' },
    { title: 'Scene 3: Ranking Surge (8–13s)', desc: 'Search rankings climbing into top 3 positions with exponential traffic growth.', metric: '+340% Organic Impressions', type: 'ranking' },
    { title: 'Scene 4: Business Growth (13–17s)', desc: 'Surging customer enquiries, qualified inbound leads, and closed sales.', metric: '4.8X Revenue & Orders', type: 'growth' },
    { title: 'Scene 5: Brand Reveal (17–20s)', desc: 'See What Growth Looks Like — EverSolveds Digital Empire.', metric: 'Dominant Market Authority', type: 'reveal' }
  ];

  useEffect(() => {
    if (!growthPlaying) return;
    const intervalTime = 50; // 50ms ticks
    const totalDuration = 20000; // 20 seconds total
    const increment = (intervalTime / totalDuration) * 100;

    const t = setInterval(() => {
      setGrowthProgress((prev) => {
        const next = prev + increment;
        if (next >= 100) {
          return 0;
        }
        return next;
      });
    }, intervalTime);

    return () => clearInterval(t);
  }, [growthPlaying]);

  useEffect(() => {
    const sceneIdx = Math.min(4, Math.floor((growthProgress / 100) * 5));
    setGrowthScene(sceneIdx);
  }, [growthProgress]);

  const hoverLeaveTimerRef = useRef<number | null>(null);
  const hoverOpenedAtRef = useRef<{ services: number; reviews: number }>({
    services: 0,
    reviews: 0,
  });

  // Home FAQ states
  const [faqQuery, setFaqQuery] = useState('');
  const [showAllFaqs, setShowAllFaqs] = useState(false);
  const [openFaqIndices, setOpenFaqIndices] = useState<Record<number, boolean>>({});
  const [openSrvFaqIndices, setOpenSrvFaqIndices] = useState<Record<number, boolean>>({});
  const [showAllSrvFaqs, setShowAllSrvFaqs] = useState(false);
  const [showAllReviews, setShowAllReviews] = useState(false);

  // Contact form state
  const [contactForm, setContactForm] = useState({
    fullName: '',
    workEmail: '',
    serviceInterest: 'AI-Powered SEO',
    message: '',
  });
  const [contactFeedback, setContactFeedback] = useState('');

  // Booking form state
  const [bookingForm, setBookingForm] = useState({
    fullName: '',
    email: '',
    service: '',
    preferredDate: '',
    preferredTime: '',
    additionalInfo: '',
  });
  const [bookingFeedback, setBookingFeedback] = useState('');

  // Newsletter state
  const [newsletterEmail, setNewsletterEmail] = useState('');
  const [newsletterFeedback, setNewsletterFeedback] = useState('');

  // AI Assistant popup state
  const [chatOpen, setChatOpen] = useState(false);
  const [chatInput, setChatInput] = useState('');
  const [chatMessages, setChatMessages] = useState<ChatMsg[]>([
    { sender: 'bot', text: 'Hi! I am EverSolveds AI. How can I help you grow your business today?' },
  ]);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 24);
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)');
    if (reducedMotion?.matches) {
      setIntroPhase('done');
      heroVideoRef.current?.pause();
      return;
    }

    const revealTimer = window.setTimeout(() => {
      setIntroPhase('revealing');
    }, 840);
    const doneTimer = window.setTimeout(() => {
      setIntroPhase('done');
    }, 1440);

    return () => {
      window.clearTimeout(revealTimer);
      window.clearTimeout(doneTimer);
    };
  }, []);



  useEffect(() => {
    const handlePointerDown = (e: MouseEvent) => {
      if (navRef.current && !navRef.current.contains(e.target as Node)) {
        setOpenDropdown(null);
      }
    };
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setOpenDropdown(null);
        setMobileServicesOpen(false);
        setMobileOpen(false);
      }
    };
    document.addEventListener('mousedown', handlePointerDown);
    document.addEventListener('keydown', handleKeyDown);
    return () => {
      document.removeEventListener('mousedown', handlePointerDown);
      document.removeEventListener('keydown', handleKeyDown);
    };
  }, []);

  const clearHoverLeaveTimer = () => {
    if (hoverLeaveTimerRef.current !== null) {
      window.clearTimeout(hoverLeaveTimerRef.current);
      hoverLeaveTimerRef.current = null;
    }
  };

  const handleDropdownPointerEnter = (
    key: 'services' | 'reviews',
    e: React.PointerEvent<HTMLLIElement>
  ) => {
    if (e.pointerType === 'touch') return;
    clearHoverLeaveTimer();
    hoverOpenedAtRef.current[key] = Date.now();
    setOpenDropdown(key);
  };

  const handleDropdownPointerLeave = (
    key: 'services' | 'reviews',
    e: React.PointerEvent<HTMLLIElement>
  ) => {
    if (e.pointerType === 'touch') return;
    clearHoverLeaveTimer();
    hoverLeaveTimerRef.current = window.setTimeout(() => {
      setOpenDropdown((prev) => (prev === key ? null : prev));
    }, 90);
  };

  const handleDropdownTriggerClick = (key: 'services' | 'reviews') => {
    clearHoverLeaveTimer();
    if (openDropdown === key && Date.now() - hoverOpenedAtRef.current[key] < 450) {
      return;
    }
    setOpenDropdown((prev) => (prev === key ? null : key));
  };

  const closeAllMenus = () => {
    clearHoverLeaveTimer();
    setOpenDropdown(null);
    setMobileServicesOpen(false);
    setMobileOpen(false);
    if (document.activeElement instanceof HTMLElement) {
      document.activeElement.blur();
    }
  };

  const navigate = (target: PageKey, slug?: string) => {
    setIsTransitioning(true);
    window.setTimeout(() => {
      if (target === 'service-detail' && slug && SERVICE_SLUGS.has(slug)) {
        setServiceSlug(slug);
        setOpenSrvFaqIndices({});
        setShowAllSrvFaqs(false);
      } else if (target === 'legal' && slug && LEGAL_PAGES[slug]) {
        setLegalSlug(slug);
      } else if (target === 'reviews') {
        setShowAllReviews(false);
      }
      setPage(target);
      closeAllMenus();
      window.scrollTo({ top: 0, behavior: 'smooth' });
      window.setTimeout(() => setIsTransitioning(false), 220);
    }, 380);
  };

  const navigateBySlug = (slug: string) => {
    if (slug === 'tools') {
      navigate('tools');
    } else if (SERVICE_SLUGS.has(slug)) {
      navigate('service-detail', slug);
    } else {
      navigate('services');
    }
  };

  const selectService = (slug: string | 'all') => {
    closeAllMenus();
    if (slug === 'all') {
      navigate('services');
    } else {
      navigate('service-detail', slug);
    }
  };

  const openArticle = (art: BlogArticle) => {
    setActiveArticle(art);
    navigate('blog-post');
  };

  const toggleFaq = (idx: number) => {
    setOpenFaqIndices((prev) => ({ ...prev, [idx]: !prev[idx] }));
  };

  const toggleSrvFaq = (idx: number) => {
    setOpenSrvFaqIndices((prev) => ({ ...prev, [idx]: !prev[idx] }));
  };

  const handleContactSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!contactForm.fullName.trim() || !contactForm.workEmail.trim() || !contactForm.message.trim()) {
      return;
    }
    setContactFeedback(
      `Thank you, ${contactForm.fullName}! Our AI growth strategists will reply to ${contactForm.workEmail} within 2 business hours.`
    );
    setContactForm({
      fullName: '',
      workEmail: '',
      serviceInterest: 'AI-Powered SEO',
      message: '',
    });
  };

  const handleBookingSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (
      !bookingForm.fullName.trim() ||
      !bookingForm.email.trim() ||
      !bookingForm.service ||
      !bookingForm.preferredDate ||
      !bookingForm.preferredTime
    ) {
      return;
    }
    setBookingFeedback(
      `Strategy session confirmed for ${bookingForm.preferredDate} at ${bookingForm.preferredTime} (${bookingForm.service}). A calendar invite has been dispatched to ${bookingForm.email}.`
    );
    setBookingForm({
      fullName: '',
      email: '',
      service: '',
      preferredDate: '',
      preferredTime: '',
      additionalInfo: '',
    });
  };

  const handleNewsletterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newsletterEmail.trim()) return;
    setNewsletterFeedback(`Subscribed ${newsletterEmail} to weekly AI SEO & growth insights.`);
    setNewsletterEmail('');
  };

  const handleChatSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const trimmed = chatInput.trim();
    if (!trimmed) return;
    const reply = getAiAssistantReply(trimmed);
    setChatMessages((prev) => [
      ...prev,
      { sender: 'user', text: trimmed },
      { sender: 'bot', text: reply },
    ]);
    setChatInput('');
  };

  const isServiceActive = page === 'services' || page === 'service-detail';
  const isBlogActive = page === 'blog' || page === 'blog-post';
  const normalizedQuery = faqQuery.trim().toLowerCase();

  const currentService = SERVICES_CATALOG[serviceSlug] || SERVICES_CATALOG['ai-seo'];
  const currentLegal = LEGAL_PAGES[legalSlug] || LEGAL_PAGES['privacy-policy'];

  const pageStageClass =
    page === 'home' && introPhase === 'playing'
      ? 'is-intro-playing'
      : page === 'home' && introPhase === 'revealing'
        ? 'is-intro-revealing'
        : '';

  return (
    <>
      {introPhase !== 'done' && (
        <div
          className={`es-intro-overlay ${introPhase === 'revealing' ? 'is-revealing' : ''}`}
          aria-hidden="true"
        >
          <div className="es-intro-ambient-glow" />
          <div className="es-intro-stage">
            <div className="es-intro-halo" />
            <div className="es-intro-logo-frame">
              <img
                src="/assets/images/eversolveds-logo.png"
                alt=""
                className="es-intro-logo"
              />
              <span className="es-intro-sheen" />
            </div>
            <div className="es-intro-accent-line" />
          </div>
        </div>
      )}

      <div id="page" className={pageStageClass}>
      {/* Slim WordPress Theme Deliverable & Verification Utility Bar */}
      <div className="bg-[#18072E] text-white border-b border-purple-400/25 px-4 py-2 text-xs font-semibold">
        <div className="es-container flex flex-wrap items-center justify-between gap-2">
          <div className="flex items-center gap-2 text-purple-100">
            <span className="inline-block w-2 h-2 rounded-full bg-emerald-400" />
            <span>
              WordPress Theme Deliverable Ready (<strong className="text-white">eversolveds-theme.zip</strong> — Verified Clean under WP_DEBUG)
            </span>
          </div>
          <div className="flex items-center gap-2">
            <a
              href="/eversolveds-theme.zip"
              download="eversolveds-theme.zip"
              className="inline-flex items-center gap-1.5 rounded-full bg-purple-600 hover:bg-purple-500 text-white px-3 py-1 font-bold transition-colors"
            >
              Download Theme ZIP
            </a>
            <button
              type="button"
              onClick={() => navigate('theme-guide')}
              className="inline-flex items-center gap-1 rounded-full border border-purple-300/40 hover:border-purple-200 text-purple-100 hover:text-white px-3 py-1 font-bold transition-colors cursor-pointer bg-transparent"
            >
              Installation &amp; Test Report
            </button>
          </div>
        </div>
      </div>

      {/* Sticky Announcement Marquee & Glassmorphic Header */}
      <div className="es-sticky-chrome">
        <div className="es-announcement-bar" role="region" aria-label="Client Highlights">
          <div className="es-marquee-track">
            {[0, 1].map((loop) => (
              <div
                key={loop}
                className="es-marquee-group"
                aria-hidden={loop === 1 ? true : undefined}
              >
                <span className="es-ann-item">
                  <span className="es-ann-stars">★★★★★</span> &quot;EVERSOLVEDS TRANSFORMED OUR SHOPIFY
                  STORE. OUR CONVERSION RATE JUMPED 3.5X&quot; — SARAH JENKINS
                </span>
                <span className="es-ann-sep">•</span>
                <span className="es-ann-item">
                  <span className="es-ann-stars">★★★★★</span> &quot;THE LLM SEO STRATEGY THEY
                  IMPLEMENTED IS INCREDIBLE. TOP RECOMMENDATION IN CHATGPT&quot; — MICHAEL CHEN
                </span>
                <span className="es-ann-sep">•</span>
                <span className="es-ann-item">
                  <span className="es-ann-stars">★★★★★</span> &quot;5X BRAND VISIBILITY WITH AI UGC
                  &amp; VIDEO EDITING&quot; — ELENA RODRIGUEZ
                </span>
                <span className="es-ann-sep">•</span>
              </div>
            ))}
          </div>
        </div>

        <header className={`es-header ${scrolled ? 'is-scrolled' : ''}`} id="esHeader">
          <div className="es-container es-header-inner">
            <div className="es-brand-wrap">
              <a
                href="#home"
                onClick={(e) => {
                  e.preventDefault();
                  navigate('home');
                }}
                className="custom-logo-link es-logo-link"
                aria-label="EverSolveds AI Marketing Agency"
              >
                <img
                  src="/assets/images/eversolveds-logo.png"
                  className="custom-logo"
                  alt="EverSolveds AI Marketing Agency"
                />
              </a>
              <span className="es-award-pill">AWARDED #1 AI AGENCY 2026</span>
            </div>

            <nav ref={navRef} className="es-nav" aria-label="Primary Navigation">
              <ul className="es-nav-list">
                <li>
                  <a
                    href="#home"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('home');
                    }}
                    className={page === 'home' ? 'is-active' : ''}
                  >
                    Home
                  </a>
                </li>
                <li
                  className={`es-has-dropdown es-has-megamenu ${
                    openDropdown === 'services' ? 'is-open' : ''
                  }`}
                  onPointerEnter={(e) => handleDropdownPointerEnter('services', e)}
                  onPointerLeave={(e) => handleDropdownPointerLeave('services', e)}
                >
                  <button
                    type="button"
                    onClick={() => handleDropdownTriggerClick('services')}
                    className={`es-dropdown-trigger ${isServiceActive ? 'is-active' : ''}`}
                    aria-expanded={openDropdown === 'services'}
                    aria-haspopup="true"
                  >
                    Services
                    <EsIcon name="chevron-down" className="es-chevron" />
                  </button>
                  <div className="es-megamenu" role="menu" aria-hidden={openDropdown !== 'services'}>
                    <div className="es-megamenu-grid">
                      {MEGAMENU_COLUMNS.map((col) => (
                        <div key={col.slug} className="es-mega-col">
                          <h4 className="es-mega-title">
                            <a
                              href={`#${col.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                selectService(col.slug);
                              }}
                            >
                              {col.title}
                            </a>
                          </h4>
                          <ul>
                            {col.items.map((item) => (
                              <li key={item.slug}>
                                <a
                                  href={`#${item.slug}`}
                                  onClick={(e) => {
                                    e.preventDefault();
                                    selectService(item.slug);
                                  }}
                                >
                                  {item.label}
                                </a>
                              </li>
                            ))}
                          </ul>
                        </div>
                      ))}
                    </div>
                  </div>
                </li>
                <li>
                  <a
                    href="#tools"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('tools');
                    }}
                    className={page === 'tools' ? 'is-active' : ''}
                  >
                    Tools
                  </a>
                </li>
                <li>
                  <a
                    href="#ceo"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('ceo');
                    }}
                    className={page === 'ceo' ? 'is-active' : ''}
                  >
                    CEO
                  </a>
                </li>
                <li>
                  <a
                    href="#about"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('about');
                    }}
                    className={page === 'about' ? 'is-active' : ''}
                  >
                    About
                  </a>
                </li>
                <li>
                  <a
                    href="#blog"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('blog');
                    }}
                    className={isBlogActive ? 'is-active' : ''}
                  >
                    Blog
                  </a>
                </li>
                <li
                  className={`es-has-dropdown ${
                    openDropdown === 'reviews' ? 'is-open' : ''
                  }`}
                  onPointerEnter={(e) => handleDropdownPointerEnter('reviews', e)}
                  onPointerLeave={(e) => handleDropdownPointerLeave('reviews', e)}
                >
                  <button
                    type="button"
                    onClick={() => handleDropdownTriggerClick('reviews')}
                    className={`es-dropdown-trigger ${page === 'reviews' ? 'is-active' : ''}`}
                    aria-expanded={openDropdown === 'reviews'}
                    aria-haspopup="true"
                  >
                    Reviews
                    <EsIcon name="chevron-down" className="es-chevron" />
                  </button>
                  <div
                    className="es-reviews-dropdown"
                    role="menu"
                    aria-hidden={openDropdown !== 'reviews'}
                  >
                    <div className="es-dropdown-eyebrow">FEATURED REVIEWS</div>
                    {REVIEWS_DATA.slice(0, 3).map((rev) => (
                      <div key={rev.name} className="es-mini-review">
                        <div className="es-mini-review-head">
                          <span
                            className="es-avatar"
                            style={{ background: rev.color }}
                            aria-hidden="true"
                          >
                            {rev.initials}
                          </span>
                          <div>
                            <strong>{rev.name}</strong>
                            <span>
                              {rev.role
                                .replace('CEO @ ', '')
                                .replace('Chief Growth Officer @ ', '')
                                .replace('Founder @ ', '')}
                            </span>
                          </div>
                          <EsStars />
                        </div>
                        <p>{rev.short}</p>
                      </div>
                    ))}
                    <a
                      href="#reviews"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('reviews');
                      }}
                      className="es-btn es-btn-purple es-btn-full es-btn-sm"
                    >
                      See All Reviews
                    </a>
                  </div>
                </li>
                <li>
                  <a
                    href="#contact"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('contact');
                    }}
                    className={page === 'contact' ? 'is-active' : ''}
                  >
                    Contact
                  </a>
                </li>
              </ul>
            </nav>

            <div className="es-header-actions">
              <a
                href="#booking"
                onClick={(e) => {
                  e.preventDefault();
                  navigate('booking');
                }}
                className="es-btn es-btn-red es-btn-pill"
              >
                Book an Appointment
              </a>
              <button
                type="button"
                className="es-mobile-toggle"
                onClick={() => {
                  setOpenDropdown(null);
                  setMobileOpen(true);
                }}
                aria-label="Open Menu"
                aria-expanded={mobileOpen}
              >
                <EsIcon name="menu" className="es-icon-md" />
              </button>
            </div>
          </div>
        </header>
      </div>

      {/* Mobile Drawer */}
      <div className={`es-mobile-drawer ${mobileOpen ? 'is-open' : ''}`} aria-hidden={!mobileOpen}>
        <div className="es-mobile-drawer-head">
          <span className="es-logo-text">EverSolveds Ai Marketing Agency</span>
          <button
            type="button"
            className="es-mobile-close"
            onClick={() => {
              setMobileServicesOpen(false);
              setMobileOpen(false);
            }}
            aria-label="Close Menu"
          >
            <EsIcon name="x" className="es-icon-md" />
          </button>
        </div>
        <ul className="es-mobile-nav">
          <li>
            <a
              href="#home"
              onClick={(e) => {
                e.preventDefault();
                navigate('home');
              }}
            >
              Home
            </a>
          </li>
          <li>
            <button
              type="button"
              className={`es-mobile-services-trigger ${mobileServicesOpen ? 'is-open' : ''}`}
              aria-expanded={mobileServicesOpen}
              onClick={() => setMobileServicesOpen((prev) => !prev)}
            >
              <span>Services</span>
              <EsIcon name="chevron-down" className="es-chevron" />
            </button>
            {mobileServicesOpen && (
              <div className="es-mobile-services-panel">
                <a
                  href="#services"
                  onClick={(e) => {
                    e.preventDefault();
                    selectService('all');
                  }}
                  className="es-card-link"
                >
                  All Services Overview
                  <EsIcon name="arrow-right" className="es-icon-xs" />
                </a>
                {MEGAMENU_COLUMNS.map((col) => (
                  <div key={col.slug}>
                    <a
                      href={`#${col.slug}`}
                      onClick={(e) => {
                        e.preventDefault();
                        selectService(col.slug);
                      }}
                      className="es-mobile-silo-title"
                    >
                      {col.title}
                    </a>
                    <ul className="es-mobile-silo-list">
                      {col.items.map((item) => (
                        <li key={item.slug}>
                          <a
                            href={`#${item.slug}`}
                            onClick={(e) => {
                              e.preventDefault();
                              selectService(item.slug);
                            }}
                          >
                            {item.label}
                          </a>
                        </li>
                      ))}
                    </ul>
                  </div>
                ))}
              </div>
            )}
          </li>
          <li>
            <a
              href="#tools"
              onClick={(e) => {
                e.preventDefault();
                navigate('tools');
              }}
            >
              Tools &amp; Calculators
            </a>
          </li>
          <li>
            <a
              href="#ceo"
              onClick={(e) => {
                e.preventDefault();
                navigate('ceo');
              }}
            >
              CEO
            </a>
          </li>
          <li>
            <a
              href="#about"
              onClick={(e) => {
                e.preventDefault();
                navigate('about');
              }}
            >
              About
            </a>
          </li>
          <li>
            <a
              href="#blog"
              onClick={(e) => {
                e.preventDefault();
                navigate('blog');
              }}
            >
              Blog
            </a>
          </li>
          <li>
            <a
              href="#reviews"
              onClick={(e) => {
                e.preventDefault();
                navigate('reviews');
              }}
            >
              Reviews
            </a>
          </li>
          <li>
            <a
              href="#contact"
              onClick={(e) => {
                e.preventDefault();
                navigate('contact');
              }}
            >
              Contact
            </a>
          </li>
          <li>
            <a
              href="#sitemap"
              onClick={(e) => {
                e.preventDefault();
                navigate('sitemap');
              }}
            >
              Sitemap &amp; Mindmap
            </a>
          </li>
        </ul>
        <button
          type="button"
          onClick={() => navigate('booking')}
          className="es-btn es-btn-red es-btn-pill es-btn-full"
        >
          Book an Appointment
        </button>
      </div>

      {/* Main Page View */}
      <main id="primary" className={isTransitioning ? 'es-service-transition' : ''}>
        {page === 'home' && (
          <>
            {/* 1. Hero Section */}
            <section className="es-section es-hero">
              <div className="es-hero-video-bg" aria-hidden="true">
                <video
                  ref={heroVideoRef}
                  className="es-hero-bg-video"
                  src="/assets/videos/hero-network.mp4"
                  autoPlay
                  muted
                  loop
                  playsInline
                  preload="metadata"
                />
                <div className="es-hero-video-scrim" />
              </div>
              <div className="es-container es-hero-grid">
                <div className="es-hero-left es-reveal">
                  <span className="es-eyebrow-pill es-hero-anim es-hero-stagger-1">
                    THE #1 AI-POWERED MARKETING AGENCY IN THE WORLD
                  </span>
                  <h1 className="es-hero-title es-hero-anim es-hero-stagger-2">
                    Scale Your <span className="es-text-purple">AI-Driven</span> Empire
                  </h1>
                  <p className="es-hero-desc es-hero-anim es-hero-stagger-3">
                    EverSolveds combines elite human strategy with proprietary AI frameworks to
                    dominate search engines, automate growth, and deliver unmatched ROI.
                  </p>

                  <div className="es-social-proof es-hero-anim es-hero-stagger-4">
                    <div className="es-avatar-stack">
                      {[1, 2, 3, 4, 5].map((n) => (
                        <img
                          key={n}
                          src={`/assets/images/avatar-${n}.jpg`}
                          alt={`Verified Client ${n}`}
                          className="es-avatar es-avatar-img"
                          loading="lazy"
                        />
                      ))}
                    </div>
                    <div className="es-proof-meta">
                      <EsStars />
                      <span>500+ Satisfied Clients Worldwide</span>
                    </div>
                  </div>

                  <div className="es-hero-btns es-hero-anim es-hero-stagger-5">
                    <button
                      type="button"
                      onClick={() => navigate('booking')}
                      className="es-btn es-btn-red es-btn-pill es-btn-lg"
                    >
                      Start Your Growth
                      <EsIcon name="arrow-right" className="es-icon-sm" />
                    </button>
                    <button
                      type="button"
                      onClick={() => navigate('services')}
                      className="es-btn es-btn-outline es-btn-pill es-btn-lg"
                    >
                      Explore Services
                    </button>
                  </div>
                </div>

                <div className="es-hero-right es-reveal es-hero-media-anim">
                  <div className="es-hero-media-card">
                    <img
                      src="/assets/images/ceo-asim-hero.jpg"
                      alt="EverSolveds AI Growth Specialist"
                      className="es-hero-img"
                    />
                    <div className="es-glass-card es-glass-verdict">
                      <span className="es-glass-label">CLIENT VERDICT</span>
                      <p>
                        &quot;The most advanced AI agency we&apos;ve ever partnered with. ROI is
                        off the charts.&quot;
                      </p>
                    </div>
                    <div className="es-glass-card es-glass-review">
                      <div className="es-glass-review-head">
                        <img
                          src="/assets/images/avatar-2.jpg"
                          alt="Michael Chen"
                          className="es-avatar es-avatar-img"
                          loading="lazy"
                        />
                        <div>
                          <strong>Michael Chen</strong>
                          <span>TECHFLOW</span>
                        </div>
                      </div>
                      <p>
                        &quot;The LLM SEO strategy they implemented is incredible. We are now the
                        top recommendation in ChatGPT for our niche.&quot;
                      </p>
                      <EsStars />
                    </div>
                    <div className="es-glass-card es-glass-stats">
                      <div>
                        <strong>1,000+</strong>
                        <span>RANKINGS</span>
                      </div>
                      <div className="es-glass-divider" />
                      <div>
                        <strong>99%</strong>
                        <span>SUCCESS RATE</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* New Cinematic 5-Scene Growth Video Section */}
            <section className="es-section es-section-dark es-growth-video-section">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <span className="es-eyebrow-dark">CINEMATIC GROWTH STORY</span>
                  <h2 className="es-section-title text-white">See What Growth Looks Like</h2>
                  <p className="es-section-sub">From visibility to measurable business growth.</p>
                </div>

                <div className="es-growth-video-wrapper">
                  <div className="es-growth-video-card">
                    <div className={`es-cinematic-stage es-scene-${growthScenesList[growthScene].type}`}>
                      <div className="es-cinematic-ambient" />
                      <div className="es-cinematic-content">
                        <div className="es-cinematic-meta-tag">
                          <span className="es-dot-online" /> {growthScenesList[growthScene].title}
                        </div>
                        <h3 className="es-cinematic-heading">{growthScenesList[growthScene].desc}</h3>
                        <div className="es-cinematic-metric-box">
                          <strong>{growthScenesList[growthScene].metric}</strong>
                          <span>Live Simulation Telemetry</span>
                        </div>
                      </div>

                      <div className="es-cinematic-visualizer">
                        {growthScene === 0 && (
                          <div className="es-vis-chart es-vis-down">
                            <div className="es-vis-bar" style={{height: '80%'}} />
                            <div className="es-vis-bar" style={{height: '60%'}} />
                            <div className="es-vis-bar" style={{height: '35%'}} />
                            <div className="es-vis-bar" style={{height: '20%'}} />
                            <div className="es-vis-alert">DECLINING REACH // ⚠️ AUDIT REQUIRED</div>
                          </div>
                        )}
                        {growthScene === 1 && (
                          <div className="es-vis-audit">
                            <div className="es-vis-node">SEO Audit Engine: Running...</div>
                            <div className="es-vis-node">Keyword Vector Mapped: +150</div>
                            <div className="es-vis-node">Technical Core Web Vitals: 99/100</div>
                          </div>
                        )}
                        {growthScene === 2 && (
                          <div className="es-vis-chart es-vis-up">
                            <div className="es-vis-bar" style={{height: '30%'}} />
                            <div className="es-vis-bar" style={{height: '55%'}} />
                            <div className="es-vis-bar" style={{height: '85%'}} />
                            <div className="es-vis-bar" style={{height: '100%'}} />
                            <div className="es-vis-surge">🚀 RANKINGS SURGE #1 IN CHATGPT &amp; GOOGLE</div>
                          </div>
                        )}
                        {growthScene === 3 && (
                          <div className="es-vis-leads">
                            <div className="es-vis-lead-card">🔥 New Client Enquiry: $45,000 Enterprise SEO</div>
                            <div className="es-vis-lead-card">📈 Shopify Orders Spike: +320% Today</div>
                          </div>
                        )}
                        {growthScene === 4 && (
                          <div className="es-vis-reveal">
                            <h2>EVERSOLVEDS</h2>
                            <p>See What Growth Looks Like</p>
                          </div>
                        )}
                      </div>
                    </div>

                    <div className="es-cinematic-controls">
                      {(() => {
                        const radius = 22;
                        const circumference = 2 * Math.PI * radius;
                        const strokeDashoffset = circumference - (growthProgress / 100) * circumference;
                        return (
                          <div className="es-cine-play-ring-wrapper">
                            <svg className="es-cine-progress-svg" viewBox="0 0 52 52">
                              <circle cx="26" cy="26" r={radius} className="es-cine-progress-track" />
                              <circle
                                cx="26"
                                cy="26"
                                r={radius}
                                className="es-cine-progress-circle"
                                style={{
                                  strokeDasharray: circumference,
                                  strokeDashoffset: strokeDashoffset,
                                }}
                              />
                            </svg>
                            <button
                              type="button"
                              onClick={() => setGrowthPlaying(!growthPlaying)}
                              className="es-cine-btn"
                              aria-label={growthPlaying ? 'Pause' : 'Play'}
                            >
                              {growthPlaying ? '⏸ Pause' : '▶ Play'}
                            </button>
                          </div>
                        );
                      })()}
                      <div className="es-cine-timeline">
                        {growthScenesList.map((s, idx) => (
                          <button
                            key={idx}
                            type="button"
                            onClick={() => { setGrowthScene(idx); setGrowthProgress(idx * 20); setGrowthPlaying(false); }}
                            className={`es-cine-segment ${idx === growthScene ? 'is-active' : ''}`}
                            title={s.title}
                          >
                            <span
                              className="es-cine-progress-fill"
                              style={{
                                transform: idx === growthScene ? `scaleX(${(growthProgress % 20) / 20})` : idx < growthScene ? 'scaleX(1)' : 'scaleX(0)'
                              }}
                            />
                          </button>
                        ))}
                      </div>
                      <button
                        type="button"
                        onClick={() => setGrowthMuted(!growthMuted)}
                        className="es-cine-btn"
                        aria-label={growthMuted ? 'Unmute' : 'Mute'}
                      >
                        {growthMuted ? '🔇 Sound Off' : '🔊 Sound On'}
                      </button>
                    </div>

                    <div className="es-growth-stages-ticker">
                      {growthScenesList.map((s, idx) => (
                        <button
                          key={idx}
                          type="button"
                          onClick={() => { setGrowthScene(idx); setGrowthProgress(idx * 20); setGrowthPlaying(false); }}
                          className={`es-growth-stage-item ${idx === growthScene ? 'is-active' : ''}`}
                        >
                          <strong>0{idx + 1}</strong>
                          <span>{s.title.split('(')[0].replace(/Scene \d+: /, '')}</span>
                        </button>
                      ))}
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* 2. Strategic Partnerships & KPI Counters */}
            <section className="es-section es-partnerships">
              <div className="es-container">
                <h2 className="es-italic-heading es-text-center">
                  Strategic Partnerships with Industry Leaders
                </h2>
              </div>
              <div className="es-marquee-shell es-partner-marquee">
                <div className="es-marquee-track">
                  {[0, 1].map((loop) => (
                    <div
                      key={loop}
                      className="es-marquee-group"
                      aria-hidden={loop === 1 ? true : undefined}
                    >
                      {['Microsoft', 'Amazon', 'Meta', 'Netflix', 'Tesla', 'Adobe'].map((p) => (
                        <span key={p} className="es-partner-wordmark">
                          {p}
                        </span>
                      ))}
                    </div>
                  ))}
                </div>
              </div>
              <div className="es-container">
                <div className="es-stats-row">
                  <div className="es-stat-block es-reveal">
                    <div className="es-stat-num">8</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">YEARS OF EXCELLENCE</div>
                  </div>
                  <div className="es-stat-block es-reveal">
                    <div className="es-stat-num">2000+</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">WEBSITES BUILT</div>
                  </div>
                  <div className="es-stat-block es-reveal">
                    <div className="es-stat-num">1,000+</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">RANKINGS ACHIEVED</div>
                  </div>
                </div>
              </div>
            </section>

            {/* 3. Why Elite Brands Choose EverSolveds */}
            <section className="es-section es-why-us">
              <div className="es-container es-two-col">
                <div className="es-media-rounded es-reveal">
                  <img
                    src="/assets/aistudio/Purple-Lit_Digital_Growth_Presentation_42912e5f.png"
                    alt="Why Elite Brands Choose EverSolveds"
                  />
                </div>
                <div className="es-why-content es-reveal">
                  <h2 className="es-section-title">
                    Why Elite Brands Choose <span className="es-text-purple">EverSolveds</span>
                  </h2>
                  <p className="es-section-sub">
                    We don&apos;t just provide services; we build long-term strategic partnerships.
                    Our AI-first approach ensures you stay ahead of the curve in an ever-evolving
                    digital landscape.
                  </p>
                  <div className="es-feature-stack">
                    <div className="es-feature-item">
                      <div className="es-icon-box">
                        <EsIcon name="brain" className="es-icon" />
                      </div>
                      <div>
                        <h3>Proprietary AI Frameworks</h3>
                        <p>
                          We use custom-built LLM models specifically trained for high-conversion
                          marketing.
                        </p>
                      </div>
                    </div>
                    <div className="es-feature-item">
                      <div className="es-icon-box">
                        <EsIcon name="bar-chart" className="es-icon" />
                      </div>
                      <div>
                        <h3>Data-Driven Precision</h3>
                        <p>
                          Every decision is backed by millions of data points, ensuring maximum ROI
                          for every dollar spent.
                        </p>
                      </div>
                    </div>
                    <div className="es-feature-item">
                      <div className="es-icon-box">
                        <EsIcon name="globe" className="es-icon" />
                      </div>
                      <div>
                        <h3>Global Market Dominance</h3>
                        <p>
                          With 100,000+ rankings globally, we know how to make your brand visible in
                          any market.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* 4. Our Process (Dark) */}
            <section className="es-section es-section-dark">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    Our <span className="es-text-lavender">Process</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    A systematic, AI-enhanced roadmap from initial audit to market dominance.
                  </p>
                </div>
                <div className="es-process-grid">
                  {[
                    {
                      num: '01',
                      title: 'Deep Audit',
                      desc: 'We analyze your current digital footprint using advanced AI diagnostics.',
                    },
                    {
                      num: '02',
                      title: 'AI Strategy',
                      desc: 'Custom roadmap developed using predictive modeling and market insights.',
                    },
                    {
                      num: '03',
                      title: 'Execution',
                      desc: 'High-performance implementation across all digital touchpoints.',
                    },
                    {
                      num: '04',
                      title: 'Scale',
                      desc: 'Continuous optimization and scaling to achieve exponential growth.',
                    },
                  ].map((step) => (
                    <div key={step.num} className="es-dark-card es-process-card es-reveal">
                      <span className="es-step-num">{step.num}</span>
                      <h3>{step.title}</h3>
                      <p>{step.desc}</p>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 5. Core Capabilities */}
            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-section-head-split">
                  <div>
                    <h2 className="es-section-title">Core Capabilities</h2>
                    <p className="es-section-sub">
                      Our elite services are designed to outperform traditional marketing at every
                      level.
                    </p>
                  </div>
                  <a
                    href="#services"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('services');
                    }}
                    className="es-link-arrow"
                  >
                    Explore All Services
                    <EsIcon name="arrow-right" className="es-icon-sm" />
                  </a>
                </div>
                <div className="es-grid-3">
                  {CORE_CAPABILITIES.map((cap) => (
                    <article key={cap.title} className="es-card es-cap-card es-reveal">
                      <div className="es-icon-box">
                        <EsIcon name={cap.icon} className="es-icon" />
                      </div>
                      <h3>{cap.title}</h3>
                      <p>{cap.desc}</p>
                      <a
                        href={`#${cap.slug}`}
                        onClick={(e) => {
                          e.preventDefault();
                          navigateBySlug(cap.slug);
                        }}
                        className="es-card-link"
                      >
                        View Details
                        <EsIcon name="arrow-right" className="es-icon-xs" />
                      </a>
                    </article>
                  ))}
                </div>
              </div>
            </section>

            {/* 6. Focused on Your Success */}
            <section className="es-section">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title">
                    Focused on <span className="es-text-purple">Your Success</span>
                  </h2>
                  <p className="es-section-sub">
                    Visualizing the impact of AI-driven marketing across industries.
                  </p>
                </div>
                <div className="es-grid-4">
                  {[
                    { img: 'case-analytics.jpg', cap: 'AI Analytics Dashboard' },
                    { img: 'case-growth.jpg', cap: 'Predictive Growth Chart' },
                    { img: 'case-strategy.jpg', cap: 'Strategy Engineering Session' },
                    { img: 'case-collab.jpg', cap: 'Global Team Collaboration' },
                  ].map((item) => (
                    <figure key={item.cap} className="es-gallery-card es-reveal">
                      <img src={`/assets/images/${item.img}`} alt={item.cap} loading="lazy" />
                      <figcaption>{item.cap}</figcaption>
                    </figure>
                  ))}
                </div>
              </div>
            </section>

            {/* 7. Certifications */}
            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-cert-box">
                  <div className="es-section-head es-text-center">
                    <h2 className="es-section-title">Certifications</h2>
                    <p className="es-section-sub">
                      Our expertise is validated by the world&apos;s leading technology platforms.
                    </p>
                  </div>
                  <div className="es-marquee-shell">
                    <div className="es-marquee-track">
                      {[0, 1].map((loop) => (
                        <div
                          key={loop}
                          className="es-marquee-group"
                          aria-hidden={loop === 1 ? true : undefined}
                        >
                          {['HP Foundation', 'Google Ads', 'LinkedIn Learning', 'Investa'].map(
                            (cert) => (
                              <div key={cert} className="es-cert-card">
                                <EsIcon name="award" className="es-icon-sm" />
                                <span>{cert}</span>
                              </div>
                            )
                          )}
                        </div>
                      ))}
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* 8. Advanced AI Services */}
            <section className="es-section">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title">
                    Advanced <span className="es-text-purple">AI Services</span>
                  </h2>
                  <p className="es-section-sub">
                    Harness the power of next-gen AI to automate and scale your business operations.
                  </p>
                </div>
                <div className="es-grid-4">
                  {ADVANCED_AI_SERVICES.map((adv) => (
                    <div key={adv.title} className="es-card es-reveal">
                      <div className="es-icon-box">
                        <EsIcon name={adv.icon} className="es-icon" />
                      </div>
                      <h3>{adv.title}</h3>
                      <p>{adv.desc}</p>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 9. Preferred AI Tools Marquee */}
            <section className="es-section es-section-dark es-section-compact">
              <div className="es-container es-text-center">
                <h2 className="es-section-title es-text-white">Preferred AI Tools</h2>
                <p className="es-section-sub es-text-muted-dark">
                  We leverage the world&apos;s most powerful AI models
                </p>
              </div>
              <div className="es-marquee-shell es-tools-marquee">
                <div className="es-marquee-track">
                  {[0, 1].map((loop) => (
                    <div
                      key={loop}
                      className="es-marquee-group"
                      aria-hidden={loop === 1 ? true : undefined}
                    >
                      {['ChatGPT', 'Claude', 'Gemini', 'Midjourney', 'Stable Diffusion'].map(
                        (toolName) => (
                          <span key={toolName} className="es-ai-pill">
                            <EsIcon name="cpu" className="es-icon-sm" />
                            {toolName}
                          </span>
                        )
                      )}
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 10. Real Results (20 Case Studies Infinite Marquee) */}
            <section className="es-section es-section-soft" id="case-studies">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title">
                    Real <span className="es-text-purple">Results</span>
                  </h2>
                  <p className="es-section-sub">
                    We don&apos;t just promise growth; we deliver it with surgical precision across
                    20+ industries.
                  </p>
                </div>
              </div>
              <div className="es-marquee-shell">
                <div className="es-marquee-track">
                  {[0, 1].map((loop) => (
                    <div
                      key={loop}
                      className="es-marquee-group"
                      aria-hidden={loop === 1 ? true : undefined}
                    >
                      {CASE_STUDIES.map((cs) => (
                        <article
                          key={`${loop}-${cs.title}`}
                          className="es-case-card es-reveal"
                          style={{ width: '360px', flexShrink: 0 }}
                        >
                          <div className="es-case-head">
                            <h3>{cs.title}</h3>
                            <span className="es-metric-pill">{cs.pill}</span>
                          </div>
                          <div className="es-case-sub">{cs.sub}</div>
                          <div className="es-case-img-wrap">
                            <img
                              src={`/assets/images/${cs.img}`}
                              alt={cs.title}
                              loading="lazy"
                            />
                          </div>
                          <p className="es-case-desc">{cs.desc}</p>
                          <a
                            href="#booking"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('booking');
                            }}
                            className="es-card-link"
                          >
                            Get Similar Results
                            <EsIcon name="arrow-right" className="es-icon-xs" />
                          </a>
                        </article>
                      ))}
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 11. Client Reviews Dual Marquee */}
            <section className="es-section es-section-dark es-reviews-section">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    Client <span className="es-text-lavender">Reviews</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    Join 30+ elite brands who have achieved peak performance with EverSolveds.
                  </p>
                </div>
              </div>

              <div className="es-marquee-shell es-review-marquee">
                <div className="es-marquee-track">
                  {[0, 1].map((loop) => (
                    <div
                      key={loop}
                      className="es-marquee-group"
                      aria-hidden={loop === 1 ? true : undefined}
                    >
                      {REVIEWS_DATA.slice(0, 4).map((rev) => (
                        <article key={`${loop}-${rev.name}`} className="es-review-card">
                          <div className="es-review-top">
                            <span
                              className="es-avatar"
                              style={{ background: rev.color }}
                              aria-hidden="true"
                            >
                              {rev.initials}
                            </span>
                            <div>
                              <strong>{rev.name}</strong>
                              <span>{rev.role}</span>
                            </div>
                            <span className="es-quote-mark">
                              <EsIcon name="quote" className="es-icon" />
                            </span>
                          </div>
                          <EsStars />
                          <p>{rev.quote}</p>
                        </article>
                      ))}
                    </div>
                  ))}
                </div>
              </div>

              <div className="es-marquee-shell es-review-marquee">
                <div className="es-marquee-track es-marquee-reverse">
                  {[0, 1].map((loop) => (
                    <div
                      key={loop}
                      className="es-marquee-group"
                      aria-hidden={loop === 1 ? true : undefined}
                    >
                      {REVIEWS_DATA.slice(4, 8).map((rev) => (
                        <article key={`${loop}-${rev.name}`} className="es-review-card">
                          <div className="es-review-top">
                            <span
                              className="es-avatar"
                              style={{ background: rev.color }}
                              aria-hidden="true"
                            >
                              {rev.initials}
                            </span>
                            <div>
                              <strong>{rev.name}</strong>
                              <span>{rev.role}</span>
                            </div>
                            <span className="es-quote-mark">
                              <EsIcon name="quote" className="es-icon" />
                            </span>
                          </div>
                          <EsStars />
                          <p>{rev.quote}</p>
                        </article>
                      ))}
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 12. Our Strategic Process */}
            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    Our Strategic <span className="es-text-lavender">Process</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    A systematic approach to scaling your brand with AI-driven precision.
                  </p>
                </div>
                <div className="es-process-grid">
                  {[
                    {
                      num: '01',
                      title: 'Deep Audit',
                      desc: 'Comprehensive diagnostic of your search authority, conversion funnels, and AI citation gaps.',
                    },
                    {
                      num: '02',
                      title: 'AI Strategy',
                      desc: 'Predictive growth modeling aligning SEO, GEO, paid media, and automation KPIs.',
                    },
                    {
                      num: '03',
                      title: 'Execution',
                      desc: 'Rapid deployment of high-converting web assets, content engines, and autonomous agents.',
                    },
                    {
                      num: '04',
                      title: 'Scale',
                      desc: 'Compounding optimization backed by live EverAnalytics attribution dashboards.',
                    },
                  ].map((s) => (
                    <div key={s.num} className="es-dark-card es-reveal">
                      <span className="es-step-num">{s.num}</span>
                      <h3>{s.title}</h3>
                      <p>{s.desc}</p>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            {/* 13. Our Tech Stack */}
            <section className="es-section es-section-dark">
              <div className="es-container es-two-col">
                <div className="es-reveal">
                  <span className="es-eyebrow-dark">OUR TECH STACK</span>
                  <h2 className="es-section-title es-text-white">
                    Powered by the World&apos;s Most Advanced{' '}
                    <span className="es-text-lavender">AI</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    We orchestrate frontier foundation models with our proprietary fine-tuned
                    pipelines for unmatched speed, accuracy, and conversion lift.
                  </p>
                  <div className="es-tech-mini-grid">
                    <div className="es-dark-card es-dark-card-sm">
                      <strong>Gemini 3.1 Pro</strong>
                      <span>Multimodal Reasoning</span>
                    </div>
                    <div className="es-dark-card es-dark-card-sm">
                      <strong>Claude 3.5 Sonnet</strong>
                      <span>Precision Copy &amp; Code</span>
                    </div>
                    <div className="es-dark-card es-dark-card-sm">
                      <strong>GPT-4o</strong>
                      <span>Real-Time Agents</span>
                    </div>
                    <div className="es-dark-card es-dark-card-sm">
                      <strong>Proprietary LLMs</strong>
                      <span>Custom Growth Tuning</span>
                    </div>
                  </div>
                </div>
                <div className="es-masonry-2x2 es-reveal">
                  <div className="es-masonry-card">
                    <span className="es-icon-box-dark">
                      <EsIcon name="search" className="es-icon" />
                    </span>
                    <h3>Neural SEO</h3>
                    <p>Semantic entity graphs built to dominate Google and AI answer engines.</p>
                  </div>
                  <div className="es-masonry-card es-masonry-offset">
                    <span className="es-icon-box-dark">
                      <EsIcon name="zap" className="es-icon" />
                    </span>
                    <h3>Real-time Data</h3>
                    <p>Live revenue attribution and predictive campaign intelligence.</p>
                  </div>
                  <div className="es-masonry-card">
                    <span className="es-icon-box-dark">
                      <EsIcon name="target" className="es-icon" />
                    </span>
                    <h3>GEO Precision</h3>
                    <p>Surgical hyper-local and generative visibility optimization.</p>
                  </div>
                  <div className="es-masonry-card es-masonry-offset">
                    <span className="es-icon-box-dark">
                      <EsIcon name="globe" className="es-icon" />
                    </span>
                    <h3>Global Scale</h3>
                    <p>Multilingual growth systems serving brands in 50+ countries.</p>
                  </div>
                </div>
              </div>
            </section>

            {/* 14. Client Success Stories */}
            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    Client Success <span className="es-text-lavender">Stories</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    Real-world impact of our AI-driven strategies.
                  </p>
                </div>
                <div className="es-grid-2">
                  <article className="es-story-card es-reveal">
                    <div className="es-story-top">
                      <h3>TechFlow Solutions</h3>
                      <span className="es-metric-pill">+450%</span>
                    </div>
                    <p>
                      Transformed organic pipeline with an AI-first LLM SEO &amp; programmatic
                      knowledge hub, securing #1 recommendations in ChatGPT and Google Search.
                    </p>
                    <a
                      href="#booking"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('booking');
                      }}
                      className="es-link-lavender"
                    >
                      Replicate This Growth <EsIcon name="arrow-right" className="es-icon-xs" />
                    </a>
                  </article>
                  <article className="es-story-card es-reveal">
                    <div className="es-story-top">
                      <h3>LuxeRetail</h3>
                      <span className="es-metric-pill">3.5x</span>
                    </div>
                    <p>
                      Re-engineered the Shopify luxury storefront and deployed Geo-Precision Ads + AI
                      UGC creatives to lift ROAS by 3.5x in 90 days.
                    </p>
                    <a
                      href="#booking"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('booking');
                      }}
                      className="es-link-lavender"
                    >
                      Replicate This Growth <EsIcon name="arrow-right" className="es-icon-xs" />
                    </a>
                  </article>
                </div>
              </div>
            </section>

            {/* 15. We Are The AI Vanguard Banner */}
            <section className="es-section es-section-dark">
              <div className="es-container">
                <div className="es-vanguard-banner es-reveal">
                  <div className="es-vanguard-left">
                    <span className="es-vanguard-badge">THE FUTURE IS HERE</span>
                    <h2>We Are The AI Vanguard</h2>
                    <p>
                      While traditional agencies struggle to keep up with algorithm shifts,
                      EverSolveds engineers autonomous growth systems that compound your market
                      advantage every single day.
                    </p>
                    <div className="es-vanguard-stats">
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
                  <div className="es-vanguard-right">
                    <div className="es-phone-mockup">
                      <div className="es-phone-notch" />
                      <span className="es-phone-eyebrow">STILL CONSIDERING?</span>
                      <h3>Book a 30-Min Quick-Start Session</h3>
                      <p>
                        Get a live AI SEO audit, competitor breakdown, and 90-day scaling blueprint.
                      </p>
                      <button
                        type="button"
                        onClick={() => navigate('booking')}
                        className="es-btn es-btn-red es-btn-pill es-btn-full"
                      >
                        Book Free Session
                      </button>
                    </div>
                    <div className="es-vanguard-float-badge">
                      <EsStars />
                      <strong>&quot;The #1 Choice for AI&quot;</strong>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* 16. Latest Insights */}
            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    Latest <span className="es-text-lavender">Insights</span>
                  </h2>
                  <p className="es-section-sub es-text-muted-dark">
                    Expert perspectives on AI, marketing, and digital growth.
                  </p>
                </div>
                <div className="es-grid-3">
                  {BLOG_ARTICLES.slice(0, 3).map((art) => (
                    <article key={art.slug} className="es-blog-card es-reveal">
                      <div className="es-blog-img">
                        <img
                          src={`/assets/images/${art.fallback}`}
                          alt={art.title}
                          loading="lazy"
                        />
                      </div>
                      <div className="es-blog-body">
                        <span className="es-blog-cat">{art.category}</span>
                        <h3>
                          <a
                            href={`#${art.slug}`}
                            onClick={(e) => {
                              e.preventDefault();
                              openArticle(art);
                            }}
                          >
                            {art.title}
                          </a>
                        </h3>
                        <span className="es-blog-date">{art.date}</span>
                      </div>
                    </article>
                  ))}
                </div>
                <div className="es-section-cta es-text-center">
                  <a
                    href="#blog"
                    onClick={(e) => {
                      e.preventDefault();
                      navigate('blog');
                    }}
                    className="es-btn es-btn-outline-dark es-btn-pill"
                  >
                    See All Blogs
                    <EsIcon name="arrow-right" className="es-icon-sm" />
                  </a>
                </div>
              </div>
            </section>

            {/* 17. Meet inSEO.io */}
            <section className="es-section">
              <div className="es-container">
                <div className="es-inseo-card es-reveal">
                  <div className="es-inseo-left">
                    <span className="es-eyebrow-dark">SPECIAL OFFER</span>
                    <h2>Meet inSEO.io AI Keyword Master</h2>
                    <p>
                      Uncover untapped high-converting keyword gaps, LLM citation clusters, and
                      competitor blind spots in seconds.
                    </p>
                    <div className="es-inseo-stats">
                      <div>
                        <strong>1,000+</strong>
                        <span>ACTIVE USERS</span>
                      </div>
                      <div>
                        <strong>99.9%</strong>
                        <span>ACCURACY RATE</span>
                      </div>
                    </div>
                    <button
                      type="button"
                      onClick={() => navigate('tools')}
                      className="es-btn es-btn-lavender es-btn-pill"
                    >
                      Get Started with inSEO.io
                      <EsIcon name="arrow-right" className="es-icon-sm" />
                    </button>
                  </div>
                  <div className="es-inseo-right">
                    <img
                      src="/assets/images/inseo-dashboard.svg"
                      alt="AI-Powered Keyword Gap Analysis"
                    />
                    <span className="es-inseo-pill">AI-Powered Keyword Gap Analysis</span>
                  </div>
                </div>
              </div>
            </section>

            {/* 18. Expert Knowledge Base (30 Searchable FAQs) */}
            <section className="es-section es-section-soft" id="faq">
              <div className="es-container es-container-narrow">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title">Expert Knowledge Base</h2>
                  <p className="es-section-sub">
                    Everything you need to know about scaling with EverSolveds.
                  </p>
                  <div className="es-faq-search-wrap">
                    <input
                      type="search"
                      className="es-faq-search"
                      placeholder="Search 30+ SEO, Web Design & AI questions..."
                      value={faqQuery}
                      onChange={(e) => setFaqQuery(e.target.value)}
                    />
                  </div>
                </div>
                <div className="es-faq-list" id="esFaqList">
                  {FAQS_DATA.map((faq, idx) => {
                    const matchesSearch =
                      !normalizedQuery ||
                      `${faq.q} ${faq.a}`.toLowerCase().includes(normalizedQuery);
                    const hiddenByLimit = !normalizedQuery && !showAllFaqs && idx >= 10;
                    if (!matchesSearch || hiddenByLimit) return null;
                    const isOpen = !!openFaqIndices[idx];
                    return (
                      <div key={faq.q} className={`es-faq-item ${isOpen ? 'is-open' : ''}`}>
                        <button
                          type="button"
                          className="es-faq-q"
                          aria-expanded={isOpen}
                          onClick={() => toggleFaq(idx)}
                        >
                          <span>{faq.q}</span>
                          <span className="es-faq-chevron">
                            <EsIcon name="chevron-down" className="es-icon-sm" />
                          </span>
                        </button>
                        {isOpen && (
                          <div className="es-faq-a">
                            <p>{faq.a}</p>
                          </div>
                        )}
                      </div>
                    );
                  })}
                </div>
                {!normalizedQuery && (
                  <div className="es-faq-more-wrap es-text-center">
                    <button
                      type="button"
                      className="es-btn es-btn-outline es-btn-pill"
                      onClick={() => setShowAllFaqs((prev) => !prev)}
                    >
                      {showAllFaqs ? 'Show Fewer Questions' : 'Show All 30 Questions'}
                    </button>
                  </div>
                )}
              </div>
            </section>

            {/* 19. Ready to Grow CTA + Islamabad Headquarters Map */}
            <BottomCtaAndMap
              onContact={() => navigate('contact')}
              onBooking={() => navigate('booking')}
            />
          </>
        )}

        {page === 'services' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">FULL-STACK AI GROWTH</span>
                <h1 className="es-section-title es-text-white">
                  Our Elite <span className="es-text-lavender">Services</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  From AI SEO &amp; LLM Optimization to Custom Web Engineering, Paid Media, AI Voice
                  Agents, and Creative Production.
                </p>
              </div>
            </section>

            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-grid-2">
                  {MEGAMENU_COLUMNS.map((col) => (
                    <div key={col.slug} className="es-card">
                      <span className="es-eyebrow-pill">{col.title}</span>
                      <ul className="es-service-checklist">
                        {col.items.map((item) => (
                          <li key={item.slug}>
                            <EsIcon name="check-circle" className="es-icon-sm" />
                            <a
                              href={`#${item.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                navigate('service-detail', item.slug);
                              }}
                            >
                              {item.label}
                            </a>
                          </li>
                        ))}
                      </ul>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-section-head-split">
                  <div>
                    <h2 className="es-section-title">Core Capabilities</h2>
                    <p className="es-section-sub">
                      Our elite services are designed to outperform traditional marketing at every
                      level.
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() => navigate('booking')}
                    className="es-link-arrow bg-transparent border-0 cursor-pointer"
                  >
                    Book Strategy Session
                    <EsIcon name="arrow-right" className="es-icon-sm" />
                  </button>
                </div>
                <div className="es-grid-3">
                  {CORE_CAPABILITIES.map((cap) => (
                    <article key={cap.title} className="es-card es-cap-card es-reveal">
                      <div className="es-icon-box">
                        <EsIcon name={cap.icon} className="es-icon" />
                      </div>
                      <h3>{cap.title}</h3>
                      <p>{cap.desc}</p>
                      <a
                        href={`#${cap.slug}`}
                        onClick={(e) => {
                          e.preventDefault();
                          navigateBySlug(cap.slug);
                        }}
                        className="es-card-link"
                      >
                        View Details
                        <EsIcon name="arrow-right" className="es-icon-xs" />
                      </a>
                    </article>
                  ))}
                </div>
              </div>
            </section>

            <section className="es-section">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title">
                    Advanced <span className="es-text-purple">AI Services</span>
                  </h2>
                  <p className="es-section-sub">
                    Harness the power of next-gen AI to automate and scale your business operations.
                  </p>
                </div>
                <div className="es-grid-4">
                  {ADVANCED_AI_SERVICES.map((adv) => (
                    <div key={adv.title} className="es-card es-reveal">
                      <div className="es-icon-box">
                        <EsIcon name={adv.icon} className="es-icon" />
                      </div>
                      <h3>{adv.title}</h3>
                      <p>{adv.desc}</p>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            <BottomCtaAndMap
              onContact={() => navigate('contact')}
              onBooking={() => navigate('booking')}
            />
          </>
        )}

        {page === 'service-detail' && (
          <>
            {currentService.layout === 'B' ? (
              <>
                <section className="es-section es-srv-light-hero">
                  <div className="es-container es-text-center es-container-narrow">
                    <nav className="es-breadcrumbs es-breadcrumbs-light" aria-label="Breadcrumb">
                      <a
                        href="#home"
                        onClick={(e) => {
                          e.preventDefault();
                          navigate('home');
                        }}
                      >
                        Home
                      </a>{' '}
                      <span>/</span>
                      <a
                        href="#services"
                        onClick={(e) => {
                          e.preventDefault();
                          navigate('services');
                        }}
                      >
                        Services
                      </a>{' '}
                      <span>/</span>
                      <span>{currentService.crumb}</span>
                    </nav>
                    <span className="es-eyebrow-pill">{currentService.eyebrow}</span>
                    <h1 className="es-hero-title">{currentService.title}</h1>
                    <p
                      className="es-section-sub"
                      style={{ margin: '0 auto 28px', maxWidth: '680px' }}
                    >
                      {currentService.desc}
                    </p>
                  </div>
                </section>

                {currentService.hubCards && currentService.hubCards.length > 0 && (
                  <section
                    className="es-section es-section-soft"
                    style={{ paddingTop: '40px', paddingBottom: '40px' }}
                  >
                    <div className="es-container">
                      <div className="es-grid-2">
                        {currentService.hubCards.map((hc) => (
                          <article key={hc.slug} className="es-card">
                            <span className="es-eyebrow-pill">{hc.eyebrow}</span>
                            <h3>{hc.title}</h3>
                            <p>{hc.desc}</p>
                            <a
                              href={`#${hc.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                navigate('service-detail', hc.slug);
                              }}
                              className="es-card-link"
                            >
                              {hc.cta} <EsIcon name="arrow-right" className="es-icon-xs" />
                            </a>
                          </article>
                        ))}
                      </div>
                    </div>
                  </section>
                )}

                {currentService.deliverables && currentService.deliverables.length > 0 && (
                  <section className="es-section" style={{ paddingTop: '24px' }}>
                    <div className="es-container">
                      <div className="es-grid-2">
                        {currentService.deliverables.map((del) => (
                          <article key={del.title} className="es-card es-deliverable-card">
                            <h2>{del.title}</h2>
                            <p>{del.desc}</p>
                            <ul className="es-service-checklist" style={{ margin: '22px 0 28px' }}>
                              {del.items.map((item) => (
                                <li key={item}>
                                  <EsIcon name="check" className="es-icon-sm" />
                                  <span>{item}</span>
                                </li>
                              ))}
                            </ul>
                            <button
                              type="button"
                              onClick={() => navigate('booking')}
                              className="es-btn es-btn-purple es-btn-pill"
                            >
                              Get Started <EsIcon name="arrow-right" className="es-icon-sm" />
                            </button>
                          </article>
                        ))}
                      </div>
                    </div>
                  </section>
                )}

                <section className="es-section es-section-soft">
                  <div className="es-container">
                    <div className="es-section-head es-text-center">
                      <h2 className="es-section-title">
                        Our <span className="es-text-purple">Process</span>
                      </h2>
                      <p className="es-section-sub">How we turn raw footage into digital gold.</p>
                    </div>
                    <div className="es-grid-4">
                      {[
                        {
                          icon: 'box',
                          title: 'Upload',
                          desc: 'Send us your raw footage via our secure portal.',
                        },
                        {
                          icon: 'cpu',
                          title: 'AI Analysis',
                          desc: 'We use AI to identify key moments and hooks.',
                        },
                        {
                          icon: 'film',
                          title: 'Elite Edit',
                          desc: 'Our human editors craft the final masterpiece.',
                        },
                        {
                          icon: 'check',
                          title: 'Review',
                          desc: 'Unlimited revisions until you are 100% satisfied.',
                        },
                      ].map((step) => (
                        <div key={step.title} className="es-card es-text-center">
                          <div className="es-icon-box" style={{ marginInline: 'auto' }}>
                            <EsIcon name={step.icon} className="es-icon-md" />
                          </div>
                          <h3>{step.title}</h3>
                          <p>{step.desc}</p>
                        </div>
                      ))}
                    </div>
                  </div>
                </section>

                <section className="es-section">
                  <div className="es-container">
                    <div className="es-section-head es-text-center">
                      <h2 className="es-section-title">
                        Recent <span className="es-text-purple">Work</span>
                      </h2>
                    </div>
                    <div className="es-grid-3">
                      {[1, 2, 3].map((i) => (
                        <div key={i} className="es-viral-card">
                          <img
                            src={`/assets/images/case-${i}.svg`}
                            alt={`Viral Campaign #${i}`}
                            loading="lazy"
                          />
                          <div className="es-viral-overlay">
                            <span className="es-metric-pill">2.4M+ Views • 15% CTR</span>
                            <h3>Viral Campaign #{i}</h3>
                          </div>
                        </div>
                      ))}
                    </div>
                    <div
                      className="es-bottom-cta"
                      style={{ marginTop: '64px', marginBottom: 0 }}
                    >
                      <h2>Ready to Go Viral?</h2>
                      <p>
                        Stop wasting hours in the edit suite. Let EverSolveds handle your production
                        while you focus on creating.
                      </p>
                      <button
                        type="button"
                        onClick={() => navigate('booking')}
                        className="es-btn es-btn-white es-btn-pill es-btn-lg"
                      >
                        Book Your Video Strategy
                      </button>
                    </div>
                  </div>
                </section>
              </>
            ) : (
              <>
                <section className="es-section es-srv-dark-hero">
                  <div className="es-container">
                    <nav className="es-breadcrumbs es-breadcrumbs-dark" aria-label="Breadcrumb">
                      <a
                        href="#home"
                        onClick={(e) => {
                          e.preventDefault();
                          navigate('home');
                        }}
                      >
                        Home
                      </a>{' '}
                      <span>/</span>
                      <a
                        href="#services"
                        onClick={(e) => {
                          e.preventDefault();
                          navigate('services');
                        }}
                      >
                        Services
                      </a>{' '}
                      <span>/</span>
                      <span>{currentService.crumb}</span>
                    </nav>
                    <div className="es-two-col">
                      <div>
                        <span className="es-eyebrow-dark">{currentService.eyebrow}</span>
                        <h1 className="es-hero-title es-text-white">{currentService.title}</h1>
                        <p
                          className="es-section-sub es-text-muted-dark"
                          style={{ marginBottom: '28px' }}
                        >
                          {currentService.desc}
                        </p>
                        <button
                          type="button"
                          onClick={() => navigate('booking')}
                          className="es-btn es-btn-red es-btn-pill es-btn-lg"
                        >
                          Book a Strategy Call <EsIcon name="arrow-right" className="es-icon-sm" />
                        </button>
                      </div>
                      <div className="es-media-rounded">
                        <img
                          src={`/assets/images/${currentService.img || 'case-analytics.jpg'}`}
                          alt={currentService.title}
                        />
                      </div>
                    </div>
                  </div>
                </section>

                {currentService.children && currentService.children.length > 0 && (
                  <section className="es-section es-section-darker">
                    <div className="es-container">
                      <div className="es-section-head es-text-center">
                        <h2 className="es-section-title es-text-white">
                          {currentService.crumb}{' '}
                          <span className="es-text-lavender">Specializations</span>
                        </h2>
                      </div>
                      <div className="es-grid-3">
                        {currentService.children.map((child) => (
                          <article key={child.slug} className="es-dark-card">
                            <span className="es-blog-cat">{child.label}</span>
                            <h3>{child.title}</h3>
                            <p style={{ marginBottom: '16px' }}>{child.desc}</p>
                            <a
                              href={`#${child.slug}`}
                              onClick={(e) => {
                                e.preventDefault();
                                navigate('service-detail', child.slug);
                              }}
                              className="es-link-lavender"
                            >
                              View {child.title}{' '}
                              <EsIcon name="arrow-right" className="es-icon-xs" />
                            </a>
                          </article>
                        ))}
                      </div>
                    </div>
                  </section>
                )}

                <section className="es-section es-section-dark">
                  <div className="es-container es-grid-2">
                    <div className="es-dark-card">
                      <h2 className="es-text-white">Key Benefits</h2>
                      <ul className="es-check-benefits">
                        {(currentService.benefits || []).map((ben) => (
                          <li key={ben}>
                            <EsIcon name="check" className="es-icon-sm" />
                            <span>{ben}</span>
                          </li>
                        ))}
                      </ul>
                    </div>
                    <div className="es-dark-card">
                      <h2 className="es-text-white">Our Process</h2>
                      <ol className="es-srv-steps">
                        {(currentService.steps || []).map((stepName, sIdx) => (
                          <li key={stepName}>
                            <span className="es-srv-step-circle">{sIdx + 1}</span>
                            <strong>{stepName}</strong>
                          </li>
                        ))}
                      </ol>
                    </div>
                  </div>
                </section>

                <section className="es-section es-section-darker">
                  <div className="es-container">
                    <div className="es-section-head es-text-center">
                      <h2 className="es-section-title es-text-white">
                        Latest <span className="es-text-lavender">Insights</span>
                      </h2>
                      <p className="es-section-sub es-text-muted-dark">
                        Expert perspectives on {currentService.crumb} and AI marketing.
                      </p>
                    </div>
                    <div className="es-grid-3">
                      {BLOG_ARTICLES.slice(0, 3).map((art) => (
                        <article key={art.slug} className="es-blog-card">
                          <div className="es-blog-img">
                            <img
                              src={`/assets/images/${art.img}`}
                              alt={art.title}
                              loading="lazy"
                            />
                          </div>
                          <div className="es-blog-body">
                            <span className="es-blog-cat">{art.category}</span>
                            <h3>
                              <a
                                href={`#${art.slug}`}
                                onClick={(e) => {
                                  e.preventDefault();
                                  openArticle(art);
                                }}
                              >
                                {art.title}
                              </a>
                            </h3>
                            <span className="es-blog-date">{art.date}</span>
                          </div>
                        </article>
                      ))}
                    </div>
                  </div>
                </section>

                <section className="es-section es-section-dark">
                  <div className="es-container es-container-narrow">
                    <div className="es-section-head es-text-center">
                      <h2 className="es-section-title es-text-white">
                        Service <span className="es-text-lavender">FAQs</span>
                      </h2>
                      <p className="es-section-sub es-text-muted-dark">
                        Everything you need to know about our {currentService.crumb} approach.
                      </p>
                    </div>
                    <div className="es-faq-list">
                      {(showAllSrvFaqs ? SERVICE_ALL_FAQS : SERVICE_FAQS).map((sFaq, idx) => {
                        const isOpen = !!openSrvFaqIndices[idx];
                        return (
                          <div key={sFaq.q} className={`es-faq-item ${isOpen ? 'is-open' : ''}`}>
                            <button
                              type="button"
                              className="es-faq-q"
                              aria-expanded={isOpen}
                              onClick={() => toggleSrvFaq(idx)}
                            >
                              <span>{sFaq.q}</span>
                              <span className="es-faq-chevron">
                                <EsIcon name="chevron-down" className="es-icon-sm" />
                              </span>
                            </button>
                            {isOpen && (
                              <div className="es-faq-a">
                                <p>{sFaq.a}</p>
                              </div>
                            )}
                          </div>
                        );
                      })}
                    </div>
                    <div className="es-faq-more-wrap es-text-center">
                      <button
                        type="button"
                        className="es-btn es-btn-outline-dark es-btn-pill"
                        onClick={() => setShowAllSrvFaqs((prev) => !prev)}
                      >
                        {showAllSrvFaqs ? 'Show Less' : 'Show More'}
                      </button>
                    </div>
                  </div>
                </section>

                <section className="es-section es-section-darker">
                  <div className="es-container es-container-narrow">
                    <div
                      className="es-dark-card es-text-center"
                      style={{
                        padding: '48px 32px',
                        borderColor: 'rgba(192,132,252,0.35)',
                      }}
                    >
                      <img
                        src="/assets/images/ceo-asim-portrait.png"
                        alt="Asim Naseem"
                        style={{
                          width: '76px',
                          height: '76px',
                          borderRadius: '50%',
                          objectFit: 'cover',
                          margin: '0 auto 12px',
                          border: '2px solid var(--es-lavender)',
                        }}
                      />
                      <div style={{ fontWeight: 700, color: '#fff' }}>Asim Naseem</div>
                      <div className="es-blog-cat" style={{ marginBottom: '16px' }}>
                        CEO &amp; FOUNDER
                      </div>
                      <h2 className="es-section-title es-text-white">
                        Ready to {currentService.ctaVerb || 'scale'}?
                      </h2>
                      <p
                        className="es-section-sub es-text-muted-dark"
                        style={{ margin: '0 auto 26px', maxWidth: '580px' }}
                      >
                        Join 10,000+ businesses that have scaled their revenue with our AI-driven
                        strategies. Let&apos;s build your digital future together.
                      </p>
                      <button
                        type="button"
                        onClick={() => navigate('booking')}
                        className="es-btn es-btn-red es-btn-pill es-btn-lg"
                        style={{ marginBottom: '22px' }}
                      >
                        Book a Strategy Call Now
                      </button>
                      <div
                        className="es-social-proof"
                        style={{ justifyContent: 'center', marginBottom: 0 }}
                      >
                        <div className="es-avatar-stack">
                          {[1, 2, 3, 4, 5].map((n) => (
                            <img
                              key={n}
                              src={`/assets/images/avatar-${n}.jpg`}
                              alt="Client"
                              className="es-avatar es-avatar-img"
                              loading="lazy"
                            />
                          ))}
                        </div>
                        <span
                          className="es-text-muted-dark"
                          style={{ fontSize: '0.86rem', fontWeight: 600 }}
                        >
                          Trusted by 500+ Enterprises
                        </span>
                      </div>
                    </div>
                  </div>
                </section>
              </>
            )}
          </>
        )}

        {page === 'tools' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">ELITE MARKETING SUITE</span>
                <h1 className="es-section-title es-text-white">
                  Smart Tools for <span className="es-text-lavender">Growth Hacking</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Data-driven decision making made simple. Use our professional-grade calculators
                  and analyzers to optimize your marketing performance.
                </p>
              </div>
            </section>
            <CalculatorsSuite onBook={() => navigate('booking')} />
          </>
        )}

        {page === 'ceo' && (
          <>
            <section className="es-section es-section-dark">
              <div className="es-container es-two-col">
                <div className="es-media-rounded">
                  <img
                    src="/assets/images/ceo-asim-portrait.png"
                    alt="Asim Naseem — CEO & Founder of EverSolveds"
                  />
                </div>
                <div>
                  <span className="es-eyebrow-dark">THE VISIONARY BEHIND EVERSOLVEDS</span>
                  <h1 className="es-section-title es-text-white">
                    Asim <span className="es-text-lavender">Naseem</span>
                  </h1>
                  <p
                    className="es-blog-cat"
                    style={{ fontSize: '0.85rem', marginBottom: '18px' }}
                  >
                    CEO &amp; Founder of EverSolveds • #1 AI Marketing Strategist
                  </p>
                  <p className="es-section-sub es-text-muted-dark">
                    Asim Naseem has pioneered the integration of large language models and
                    generative search engineering into modern business growth, transforming
                    EverSolveds into the world&apos;s premier AI marketing agency.
                  </p>
                  <blockquote className="es-ceo-quote">
                    &ldquo;Artificial intelligence does not replace human ingenuity — it amplifies
                    visionary brands into unstoppable category leaders.&rdquo;
                  </blockquote>
                  <div className="es-dark-card" style={{ marginBottom: '24px' }}>
                    <span className="es-blog-cat">GLOBAL IMPACT • INDUSTRY LEADER</span>
                    <p>
                      Recognized globally for pioneering AI-first marketing strategies and scaling
                      2000+ businesses.
                    </p>
                  </div>
                  <div className="es-inseo-stats" style={{ marginTop: 0 }}>
                    <div>
                      <strong>8+</strong>
                      <span>YEARS EXPERIENCE</span>
                    </div>
                    <div>
                      <strong>2k+</strong>
                      <span>CLIENTS HELPED</span>
                    </div>
                  </div>
                  <button
                    type="button"
                    onClick={() => navigate('booking')}
                    className="es-btn es-btn-red es-btn-pill es-btn-lg"
                  >
                    Book a Strategy Call
                  </button>
                </div>
              </div>
            </section>

            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    A Legacy of <span className="es-text-lavender">Excellence</span>
                  </h2>
                </div>
                <div className="es-grid-3">
                  <div className="es-dark-card">
                    <span className="es-step-num">2016</span>
                    <h3>Founded EverSolveds in 2016</h3>
                    <p>
                      Launched EverSolveds with a bold vision to fuse data science, search
                      engineering, and creative storytelling.
                    </p>
                  </div>
                  <div className="es-dark-card">
                    <span className="es-step-num">#1</span>
                    <h3>Awarded #1 AI Agency 2024</h3>
                    <p>
                      Honored as the leading AI-first digital marketing agency with 2000+ platforms
                      engineered worldwide.
                    </p>
                  </div>
                  <div className="es-dark-card">
                    <span className="es-step-num">GEO</span>
                    <h3>Pioneered LLM SEO (GEO) Frameworks</h3>
                    <p>
                      Built industry-defining methodologies to rank brands inside ChatGPT, Claude,
                      and Google Gemini.
                    </p>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'about' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">OUR LEGACY OF INNOVATION</span>
                <h1 className="es-section-title es-text-white">
                  8 Years of <span className="es-text-lavender">AI Excellence</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  EverSolveds was founded on the principle that technology should empower
                  creativity, not replace it. Over the last 8 years, we&apos;ve redefined
                  what&apos;s possible in digital marketing.
                </p>
              </div>
            </section>

            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-grid-4">
                  <div className="es-card es-text-center">
                    <div className="es-stat-num">8</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">YEARS OPERATING</div>
                  </div>
                  <div className="es-card es-text-center">
                    <div className="es-stat-num">2000+</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">WEBSITES BUILT</div>
                  </div>
                  <div className="es-card es-text-center">
                    <div className="es-stat-num">1,000+</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">GLOBAL RANKINGS</div>
                  </div>
                  <div className="es-card es-text-center">
                    <div className="es-stat-num">50+</div>
                    <div className="es-stat-bar" />
                    <div className="es-stat-label">AI EXPERTS</div>
                  </div>
                </div>

                <div className="es-grid-2" style={{ marginTop: '40px' }}>
                  <div className="es-card">
                    <span className="es-eyebrow-pill">OUR MISSION</span>
                    <h2>Our Mission</h2>
                    <p>
                      To bridge the gap between human intuition and artificial intelligence,
                      providing brands with the tools and strategies they need to dominate the
                      digital landscape.
                    </p>
                  </div>
                  <div className="es-card">
                    <span className="es-eyebrow-pill">OUR VISION</span>
                    <h2>Our Vision</h2>
                    <p>
                      To be the world&apos;s most trusted partner for AI-driven growth, setting the
                      standard for ethics, performance, and creativity in the digital age.
                    </p>
                  </div>
                </div>

                <div className="es-section-head es-text-center" style={{ marginTop: '72px' }}>
                  <h2 className="es-section-title">
                    Our Core <span className="es-text-purple">Values</span>
                  </h2>
                  <p className="es-italic-heading">&quot;Innovation is in our DNA.&quot;</p>
                </div>

                <div className="es-grid-4">
                  {[
                    {
                      icon: 'shield-check',
                      title: 'Integrity First',
                      desc: 'Transparent reporting, ethical AI standards, and long-term client trust above everything else.',
                    },
                    {
                      icon: 'bar-chart',
                      title: 'Data Driven',
                      desc: 'Every campaign, design decision, and optimization is backed by verified analytics and predictive models.',
                    },
                    {
                      icon: 'sparkles',
                      title: 'Elite Quality',
                      desc: 'Luxury aesthetics paired with high-conversion engineering across every website and campaign.',
                    },
                    {
                      icon: 'globe',
                      title: 'Global Reach',
                      desc: 'Scalable multilingual strategies serving ambitious brands across 50+ countries worldwide.',
                    },
                  ].map((val) => (
                    <div key={val.title} className="es-card">
                      <div className="es-icon-box">
                        <EsIcon name={val.icon} className="es-icon" />
                      </div>
                      <h3>{val.title}</h3>
                      <p>{val.desc}</p>
                    </div>
                  ))}
                </div>
              </div>
            </section>

            <section className="es-section es-section-dark">
              <div className="es-container">
                <div className="es-section-head es-text-center">
                  <h2 className="es-section-title es-text-white">
                    The Minds Behind <span className="es-text-lavender">EverSolveds</span>
                  </h2>
                </div>
                <div className="es-grid-4">
                  {[
                    {
                      name: 'Asim Naseem',
                      role: 'CEO & FOUNDER',
                      img: '/assets/images/ceo-asim-portrait.png',
                    },
                    {
                      name: 'Sarah Chen',
                      role: 'HEAD OF AI STRATEGY',
                      img: '/assets/images/team-sarah.jpg',
                    },
                    {
                      name: 'Marcus Thorne',
                      role: 'CREATIVE DIRECTOR',
                      img: '/assets/images/team-marcus.jpg',
                    },
                    {
                      name: 'Elena Vance',
                      role: 'LEAD DEVELOPER',
                      img: '/assets/images/team-elena.jpg',
                    },
                  ].map((member) => (
                    <article key={member.name} className="es-dark-card es-text-center">
                      <img
                        src={member.img}
                        alt={member.name}
                        style={{
                          width: '120px',
                          height: '120px',
                          borderRadius: '50%',
                          objectFit: 'cover',
                          margin: '0 auto 18px',
                          border: '3px solid var(--es-lavender)',
                        }}
                      />
                      <h3>{member.name}</h3>
                      <span className="es-blog-cat">{member.role}</span>
                    </article>
                  ))}
                </div>
                <div className="es-section-cta es-text-center">
                  <button
                    type="button"
                    onClick={() => navigate('booking')}
                    className="es-btn es-btn-red es-btn-pill es-btn-lg"
                  >
                    Work With Our Team
                  </button>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'blog' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">INSIGHTS &amp; NEWS</span>
                <h1 className="es-section-title es-text-white">
                  EverSolveds <span className="es-text-lavender">Insights</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Expert perspectives on AI, marketing, and the future of digital growth.
                </p>
              </div>
            </section>

            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-grid-3">
                  {BLOG_ARTICLES.map((art) => (
                    <article key={art.slug} className="es-blog-card">
                      <div className="es-blog-img">
                        <img src={`/assets/images/${art.img}`} alt={art.title} loading="lazy" />
                      </div>
                      <div className="es-blog-body">
                        <span className="es-blog-cat">{art.category}</span>
                        <h3>
                          <a
                            href={`#${art.slug}`}
                            onClick={(e) => {
                              e.preventDefault();
                              openArticle(art);
                            }}
                          >
                            {art.title}
                          </a>
                        </h3>
                        <p className="es-text-muted-dark">{art.excerpt}</p>
                        <span className="es-blog-date">
                          {art.date} • By {art.author}
                        </span>
                      </div>
                    </article>
                  ))}
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'blog-post' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-container-narrow es-text-center">
                <span className="es-eyebrow-dark">{activeArticle.category}</span>
                <h1 className="es-section-title es-text-white">{activeArticle.title}</h1>
                <p className="es-section-sub es-text-muted-dark">
                  {activeArticle.date} • By {activeArticle.author}
                </p>
              </div>
            </section>

            <section className="es-section es-section-soft">
              <div className="es-container es-container-narrow">
                <article className="es-single-article-wrap">
                  <div className="es-single-thumb">
                    <img src={`/assets/images/${activeArticle.img}`} alt={activeArticle.title} />
                  </div>
                  <div className="es-prose">
                    {activeArticle.paragraphs.map((p, idx) => (
                      <p key={idx}>{p}</p>
                    ))}
                  </div>
                  <div
                    style={{
                      marginTop: '32px',
                      display: 'flex',
                      gap: '12px',
                      flexWrap: 'wrap',
                    }}
                  >
                    <button
                      type="button"
                      onClick={() => navigate('blog')}
                      className="es-btn es-btn-outline es-btn-pill"
                    >
                      Back to All Insights
                    </button>
                    <button
                      type="button"
                      onClick={() => navigate('booking')}
                      className="es-btn es-btn-red es-btn-pill"
                    >
                      Book Strategy Session
                    </button>
                  </div>
                </article>
              </div>
            </section>
          </>
        )}

        {page === 'reviews' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">VERIFIED CLIENT STORIES</span>
                <h1 className="es-section-title es-text-white">
                  Real Results, <span className="es-text-lavender">Real Clients</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Discover how elite brands worldwide achieve peak performance with EverSolveds.
                </p>
                <div className="es-grid-4" style={{ marginTop: '42px' }}>
                  <div className="es-dark-card es-text-center">
                    <div className="es-stat-num es-text-white">5.0/5.0</div>
                    <div className="es-stat-label es-text-lavender">AVERAGE RATING</div>
                  </div>
                  <div className="es-dark-card es-text-center">
                    <div className="es-stat-num es-text-white">500+</div>
                    <div className="es-stat-label es-text-lavender">HAPPY CLIENTS</div>
                  </div>
                  <div className="es-dark-card es-text-center">
                    <div className="es-stat-num es-text-white">99.9%</div>
                    <div className="es-stat-label es-text-lavender">SUCCESS RATE</div>
                  </div>
                  <div className="es-dark-card es-text-center">
                    <div className="es-stat-num es-text-white">94%</div>
                    <div className="es-stat-label es-text-lavender">RETENTION</div>
                  </div>
                </div>
              </div>
            </section>

            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-grid-3 es-reviews-grid">
                  {[
                    ...REVIEWS_DATA,
                    ...REVIEWS_PAGE_INITIAL_SAMPLES,
                    ...(showAllReviews ? REVIEWS_PAGE_ADDITIONAL_SAMPLES : []),
                  ].map((rev, idx) => (
                    <article
                      key={`${rev.name}-${idx}`}
                      className={`es-review-card es-review-card-grid ${
                        idx >= 12 ? 'es-review-reveal' : ''
                      }`}
                    >
                      <div className="es-review-top">
                        <span
                          className="es-avatar"
                          style={{ background: rev.color }}
                          aria-hidden="true"
                        >
                          {rev.initials}
                        </span>
                        <div>
                          <strong>{rev.name}</strong>
                          <span>{rev.role}</span>
                        </div>
                        {rev.isSample && (
                          <span className="es-review-sample-tag">Sample Review</span>
                        )}
                      </div>
                      <EsStars />
                      <p>{rev.quote}</p>
                    </article>
                  ))}
                </div>
                <div className="es-reviews-more-wrap es-text-center">
                  <button
                    type="button"
                    className="es-btn es-btn-outline-dark es-btn-pill"
                    onClick={() => setShowAllReviews((prev) => !prev)}
                  >
                    {showAllReviews ? 'Show Fewer Reviews' : 'Show More Reviews'}
                  </button>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'contact' && (
          <section className="es-section es-section-dark es-contact-page">
            <div className="es-container es-two-col">
              <div>
                <span className="es-eyebrow-dark">CONTACT OUR EXPERTS</span>
                <h1 className="es-section-title es-text-white">
                  Let&apos;s Build the <span className="es-text-lavender">Future Together</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Ready to scale your brand with AI? Our team of experts is ready to craft a custom
                  strategy for your business. Whether you&apos;re looking for AI SEO, custom
                  automation, or a premium digital presence, we&apos;ve got you covered.
                </p>
                <div className="es-contact-cards">
                  <div className="es-dark-card es-contact-info-card">
                    <span className="es-icon-box-dark">
                      <EsIcon name="mail" className="es-icon-md" />
                    </span>
                    <div>
                      <small>EMAIL US</small>
                      <a href="mailto:info@eversolveds.com">info@eversolveds.com</a>
                    </div>
                  </div>
                  <div className="es-dark-card es-contact-info-card">
                    <span className="es-icon-box-dark">
                      <EsIcon name="phone" className="es-icon-md" />
                    </span>
                    <div>
                      <small>CALL US</small>
                      <a href="tel:+923155163689">+92 315 5163689</a>
                    </div>
                  </div>
                  <div className="es-dark-card es-contact-info-card">
                    <span className="es-icon-box-dark">
                      <EsIcon name="map-pin" className="es-icon-md" />
                    </span>
                    <div>
                      <small>OUR HEADQUARTERS</small>
                      <span>Blue Area, Sector G-6/F-6, Islamabad, Pakistan</span>
                    </div>
                  </div>
                </div>
                <div
                  className="es-chat-status"
                  style={{ marginBottom: '18px', fontSize: '0.88rem' }}
                >
                  <i className="es-dot-online" /> Currently accepting new projects
                </div>
                <a
                  href="https://wa.me/923155163689"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="es-btn es-btn-green es-btn-pill"
                >
                  <EsIcon name="phone" className="es-icon-sm" />
                  Or chat with us instantly: WhatsApp
                </a>
              </div>

              <div className="es-dark-card es-form-card">
                <h2>Send Us a Message</h2>
                <form onSubmit={handleContactSubmit} className="es-form-dark">
                  <label className="es-field">
                    <span>Full Name *</span>
                    <input
                      type="text"
                      placeholder="John Doe"
                      required
                      value={contactForm.fullName}
                      onChange={(e) =>
                        setContactForm({ ...contactForm, fullName: e.target.value })
                      }
                    />
                  </label>
                  <label className="es-field">
                    <span>Work Email *</span>
                    <input
                      type="email"
                      placeholder="john@company.com"
                      required
                      value={contactForm.workEmail}
                      onChange={(e) =>
                        setContactForm({ ...contactForm, workEmail: e.target.value })
                      }
                    />
                  </label>
                  <label className="es-field">
                    <span>Service Interest</span>
                    <select
                      value={contactForm.serviceInterest}
                      onChange={(e) =>
                        setContactForm({ ...contactForm, serviceInterest: e.target.value })
                      }
                    >
                      <option value="AI-Powered SEO">AI-Powered SEO</option>
                      <option value="LLM SEO">LLM SEO</option>
                      <option value="Geo-Precision Ads">Geo-Precision Ads</option>
                      <option value="AI Voice Agent">AI Voice Agent</option>
                      <option value="Premium Web Design">Premium Web Design</option>
                      <option value="Video Editing">Video Editing</option>
                    </select>
                  </label>
                  <label className="es-field">
                    <span>Message *</span>
                    <textarea
                      rows={4}
                      placeholder="Tell us about your project goals..."
                      required
                      value={contactForm.message}
                      onChange={(e) =>
                        setContactForm({ ...contactForm, message: e.target.value })
                      }
                    />
                  </label>
                  <button type="submit" className="es-btn es-btn-red es-btn-pill es-btn-full es-btn-lg">
                    Send Message
                  </button>
                  <div
                    className={`es-form-feedback ${contactFeedback ? 'is-success' : ''}`}
                    aria-live="polite"
                  >
                    {contactFeedback}
                  </div>
                </form>
              </div>
            </div>
          </section>
        )}

        {page === 'booking' && (
          <section className="es-section es-section-dark es-booking-page">
            <div className="es-container es-booking-grid">
              <div className="es-dark-card es-form-card">
                <span className="es-eyebrow-dark">STRATEGY SESSION</span>
                <h1 className="es-section-title es-text-white">
                  Book an <span className="es-text-lavender">Appointment</span>
                </h1>
                <p
                  className="es-section-sub es-text-muted-dark"
                  style={{ marginBottom: '24px' }}
                >
                  Ready to transform your digital future? Schedule a strategy session with our AI
                  experts at EverSolveds.
                </p>
                <form onSubmit={handleBookingSubmit} className="es-form-dark">
                  <div className="es-grid-2">
                    <label className="es-field">
                      <span>Full Name *</span>
                      <input
                        type="text"
                        placeholder="John Doe"
                        required
                        value={bookingForm.fullName}
                        onChange={(e) =>
                          setBookingForm({ ...bookingForm, fullName: e.target.value })
                        }
                      />
                    </label>
                    <label className="es-field">
                      <span>Email Address *</span>
                      <input
                        type="email"
                        placeholder="john@example.com"
                        required
                        value={bookingForm.email}
                        onChange={(e) =>
                          setBookingForm({ ...bookingForm, email: e.target.value })
                        }
                      />
                    </label>
                  </div>
                  <label className="es-field">
                    <span>Select Service *</span>
                    <select
                      required
                      value={bookingForm.service}
                      onChange={(e) =>
                        setBookingForm({ ...bookingForm, service: e.target.value })
                      }
                    >
                      <option value="">Choose a service...</option>
                      <option value="AI-Powered SEO">AI-Powered SEO</option>
                      <option value="LLM SEO">LLM SEO</option>
                      <option value="Geo-Precision Ads">Geo-Precision Ads</option>
                      <option value="AI Voice Agent">AI Voice Agent</option>
                      <option value="Premium Web Design">Premium Web Design</option>
                      <option value="Video Editing">Video Editing</option>
                    </select>
                  </label>
                  <div className="es-grid-2">
                    <label className="es-field">
                      <span>Preferred Date *</span>
                      <input
                        type="date"
                        required
                        value={bookingForm.preferredDate}
                        onChange={(e) =>
                          setBookingForm({ ...bookingForm, preferredDate: e.target.value })
                        }
                      />
                    </label>
                    <label className="es-field">
                      <span>Preferred Time *</span>
                      <input
                        type="time"
                        required
                        value={bookingForm.preferredTime}
                        onChange={(e) =>
                          setBookingForm({ ...bookingForm, preferredTime: e.target.value })
                        }
                      />
                    </label>
                  </div>
                  <label className="es-field">
                    <span>Additional Information</span>
                    <textarea
                      rows={3}
                      placeholder="Tell us about your project goals..."
                      value={bookingForm.additionalInfo}
                      onChange={(e) =>
                        setBookingForm({ ...bookingForm, additionalInfo: e.target.value })
                      }
                    />
                  </label>
                  <button type="submit" className="es-btn es-btn-red es-btn-pill es-btn-full es-btn-lg">
                    Confirm Appointment
                  </button>
                  <div
                    className={`es-form-feedback ${bookingFeedback ? 'is-success' : ''}`}
                    aria-live="polite"
                  >
                    {bookingFeedback}
                  </div>
                </form>
              </div>

              <aside style={{ display: 'grid', gap: '24px' }}>
                <div className="es-dark-card es-booking-sidebar">
                  <h2>Why Book With Us?</h2>
                  <ul className="es-check-benefits">
                    <li>
                      <EsIcon name="check" className="es-icon-sm" />
                      <span>Direct access to AI specialists</span>
                    </li>
                    <li>
                      <EsIcon name="check" className="es-icon-sm" />
                      <span>Customized strategy roadmap</span>
                    </li>
                    <li>
                      <EsIcon name="check" className="es-icon-sm" />
                      <span>ROI-focused implementation plan</span>
                    </li>
                    <li>
                      <EsIcon name="check" className="es-icon-sm" />
                      <span>Full technical audit included</span>
                    </li>
                  </ul>
                </div>
                <div className="es-dark-card">
                  <h3>Need Help?</h3>
                  <p>Our team is available 24/7 to answer your questions.</p>
                  <a
                    href="mailto:support@eversolveds.com"
                    className="es-link-lavender"
                    style={{ marginTop: '12px' }}
                  >
                    support@eversolveds.com
                  </a>
                </div>
              </aside>
            </div>
          </section>
        )}

        {page === 'sitemap' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-text-center">
                <span className="es-eyebrow-dark">GOOGLE &amp; AI CRAWLER ARCHITECTURE</span>
                <h1 className="es-section-title es-text-white">
                  Website Sitemap &amp; <span className="es-text-lavender">Visual Mindmap</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Complete semantic topic-cluster architecture of EverSolveds — engineered for
                  instant Google indexing, LLM clarity, and effortless human navigation.
                </p>
              </div>
            </section>

            <section className="es-section es-section-darker">
              <div className="es-container">
                <div className="es-mindmap-wrap">
                  <div className="es-mm-root-row">
                    <a
                      href="#home"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('home');
                      }}
                      className="es-mm-root-node"
                    >
                      <span className="es-logo-mark es-logo-mark-sm">
                        <EsIcon name="sparkles" className="es-icon-xs" />
                      </span>
                      <div>
                        <strong>EverSolveds.ai</strong>
                        <span>Root Domain • Main Authority Hub</span>
                      </div>
                    </a>
                  </div>
                  <div className="es-mm-stem" />
                  <div className="es-mm-crossbar" />

                  <div className="es-mm-branches">
                    {SITEMAP_SILOS.map((silo) => (
                      <div key={silo.slug} className="es-mm-branch">
                        <div className="es-mm-branch-stem" />
                        <a
                          href={`#${silo.slug}`}
                          onClick={(e) => {
                            e.preventDefault();
                            navigate('service-detail', silo.slug);
                          }}
                          className="es-mm-hub-node"
                          style={{ borderColor: silo.color }}
                        >
                          <span className="es-mm-dot" style={{ background: silo.color }} />
                          <strong>{silo.title}</strong>
                        </a>
                        <ul className="es-mm-children">
                          {silo.items.map((child) => (
                            <li key={child.slug}>
                              <a
                                href={`#${child.slug}`}
                                onClick={(e) => {
                                  e.preventDefault();
                                  navigate('service-detail', child.slug);
                                }}
                              >
                                {child.label}
                              </a>
                            </li>
                          ))}
                        </ul>
                      </div>
                    ))}
                  </div>

                  <div className="es-mm-secondary-grid">
                    <div className="es-dark-card">
                      <span className="es-blog-cat">CORE AGENCY PAGES</span>
                      <ul className="es-mm-flat-links">
                        <li>
                          <a
                            href="#home"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('home');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Home
                          </a>
                        </li>
                        <li>
                          <a
                            href="#services"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('services');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> All Services
                          </a>
                        </li>
                        <li>
                          <a
                            href="#tools"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('tools');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Tools &amp; 9
                            Calculators
                          </a>
                        </li>
                        <li>
                          <a
                            href="#ceo"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('ceo');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> CEO — Asim Naseem
                          </a>
                        </li>
                        <li>
                          <a
                            href="#about"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('about');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> About EverSolveds
                          </a>
                        </li>
                        <li>
                          <a
                            href="#blog"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('blog');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> EverSolveds
                            Insights (Blog)
                          </a>
                        </li>
                        <li>
                          <a
                            href="#reviews"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('reviews');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Client Reviews
                          </a>
                        </li>
                        <li>
                          <a
                            href="#contact"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('contact');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Contact Us
                          </a>
                        </li>
                        <li>
                          <a
                            href="#booking"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('booking');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Book an Appointment
                          </a>
                        </li>
                      </ul>
                    </div>
                    <div className="es-dark-card">
                      <span className="es-blog-cat">LEGAL &amp; DELIVERABLE PAGES</span>
                      <ul className="es-mm-flat-links">
                        <li>
                          <a
                            href="#privacy-policy"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('legal', 'privacy-policy');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Privacy Policy
                          </a>
                        </li>
                        <li>
                          <a
                            href="#terms-of-service"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('legal', 'terms-of-service');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Terms of Service
                          </a>
                        </li>
                        <li>
                          <a
                            href="#cookie-policy"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('legal', 'cookie-policy');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Cookie Policy
                          </a>
                        </li>
                        <li>
                          <a
                            href="#disclaimer"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('legal', 'disclaimer');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> Disclaimer
                          </a>
                        </li>
                        <li>
                          <a
                            href="#theme-guide"
                            onClick={(e) => {
                              e.preventDefault();
                              navigate('theme-guide');
                            }}
                          >
                            <EsIcon name="arrow-right" className="es-icon-xs" /> WordPress Theme
                            Install &amp; Test Report
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}

        {page === 'legal' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-container-narrow es-text-center">
                <span className="es-eyebrow-dark">LEGAL &amp; COMPLIANCE</span>
                <h1 className="es-section-title es-text-white">{currentLegal.title}</h1>
              </div>
            </section>
            <section className="es-section es-section-soft">
              <div className="es-container es-container-narrow">
                <article className="es-single-article-wrap es-prose">
                  {currentLegal.body.map((para, idx) => (
                    <p key={idx}>{para}</p>
                  ))}
                  <button
                    type="button"
                    onClick={() => navigate('home')}
                    className="es-btn es-btn-purple es-btn-pill"
                    style={{ marginTop: '16px' }}
                  >
                    Return Home
                  </button>
                </article>
              </div>
            </section>
          </>
        )}

        {page === 'theme-guide' && (
          <>
            <section className="es-page-hero es-section-dark">
              <div className="es-container es-container-narrow es-text-center">
                <span className="es-eyebrow-dark">INSTALLABLE WORDPRESS THEME ZIP</span>
                <h1 className="es-section-title es-text-white">
                  EverSolveds <span className="es-text-lavender">WordPress Theme</span>
                </h1>
                <p className="es-section-sub es-text-muted-dark">
                  Complete custom WordPress theme package matching eversolveds.com 1:1 — tested and
                  packaged as an installable ZIP file.
                </p>
                <div style={{ marginTop: '28px' }}>
                  <a
                    href="/eversolveds-theme.zip"
                    download="eversolveds-theme.zip"
                    className="es-btn es-btn-red es-btn-pill es-btn-lg"
                  >
                    Download eversolveds-theme.zip
                  </a>
                </div>
              </div>
            </section>

            <section className="es-section es-section-soft">
              <div className="es-container">
                <div className="es-grid-2">
                  <div className="es-card">
                    <span className="es-eyebrow-pill">WORDPRESS INSTALLATION STEPS</span>
                    <h2>How to Install on Local or Live WordPress</h2>
                    <ol className="es-srv-steps" style={{ color: 'var(--es-text)' }}>
                      <li style={{ color: 'var(--es-text)' }}>
                        <span className="es-srv-step-circle">1</span>
                        <span>
                          Click <strong>Download eversolveds-theme.zip</strong> above.
                        </span>
                      </li>
                      <li style={{ color: 'var(--es-text)' }}>
                        <span className="es-srv-step-circle">2</span>
                        <span>
                          In WordPress Admin, open{' '}
                          <strong>Appearance → Themes → Add New Theme → Upload Theme</strong>.
                        </span>
                      </li>
                      <li style={{ color: 'var(--es-text)' }}>
                        <span className="es-srv-step-circle">3</span>
                        <span>
                          Upload <code>eversolveds-theme.zip</code>, click <strong>Install Now</strong>,
                          then click <strong>Activate</strong>.
                        </span>
                      </li>
                      <li style={{ color: 'var(--es-text)' }}>
                        <span className="es-srv-step-circle">4</span>
                        <span>
                          On activation, all 34 pages, 5 blog posts, 20 case studies, 10 client
                          reviews, and primary navigation menus auto-provision automatically.
                        </span>
                      </li>
                      <li style={{ color: 'var(--es-text)' }}>
                        <span className="es-srv-step-circle">5</span>
                        <span>
                          Customize brand copy, CEO &amp; logo media, and contact details via{' '}
                          <strong>Appearance → Customize</strong> and Custom Post Types.
                        </span>
                      </li>
                    </ol>
                  </div>

                  <div className="es-dark-card">
                    <span className="es-eyebrow-dark">ACTUAL TEST &amp; VERIFICATION LOG</span>
                    <h2>Verified Clean Build</h2>
                    <ul className="es-check-benefits">
                      <li>
                        <EsIcon name="check" className="es-icon-sm" />
                        <span>
                          <strong>PHP Syntax Check:</strong> 30 / 30 PHP files passed{' '}
                          <code>php -l</code> with zero syntax errors.
                        </span>
                      </li>
                      <li>
                        <EsIcon name="check" className="es-icon-sm" />
                        <span>
                          <strong>ZIP Integrity:</strong> <code>unzip -tq eversolveds-theme.zip</code>{' '}
                          verified clean archive with all local SVG/JPG/PNG assets bundled.
                        </span>
                      </li>
                      <li>
                        <EsIcon name="check" className="es-icon-sm" />
                        <span>
                          <strong>Live WordPress Activation (WP_DEBUG = true):</strong> All 17
                          tested routes returned HTTP 200 with zero PHP notices, warnings, or fatal
                          errors — including Home, Services, Tools, CEO, About, Blog, Reviews,
                          Contact, Booking, Sitemap, Service Details, Legal pages, and XML Sitemap.
                        </span>
                      </li>
                      <li>
                        <EsIcon name="check" className="es-icon-sm" />
                        <span>
                          <strong>Interactive AJAX Handlers:</strong> Contact inquiry, Appointment
                          booking, Newsletter subscription, and AI Assistant responses all verified
                          passing with WordPress nonces &amp; sanitization.
                        </span>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>
          </>
        )}
      </main>

      {/* Dark Purple Frame -> Rounded Black Footer */}
      <div className="es-footer-frame">
        <footer className="es-footer">
          <div className="es-container">
            <div className="es-footer-grid">
              <div className="es-footer-brand">
                <a
                  href="#home"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('home');
                  }}
                  className="es-logo-link es-logo-light"
                >
                  <span className="es-logo-mark">
                    <EsIcon name="sparkles" className="es-icon-sm" />
                  </span>
                  <span className="es-logo-text">EVERSOLVEDS AI MARKETING AGENCY</span>
                </a>
                <p className="es-footer-bio">
                  Engineering the future of digital dominance through AI-first strategies, LLM SEO,
                  and custom high-converting development.
                </p>
                <div className="es-social-row">
                  <a
                    href="https://www.linkedin.com/company/eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="LinkedIn"
                  >
                    <EsIcon name="linkedin" className="es-icon-sm" />
                  </a>
                  <a
                    href="https://www.youtube.com/@eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="YouTube"
                  >
                    <EsIcon name="youtube" className="es-icon-sm" />
                  </a>
                  <a
                    href="https://www.facebook.com/eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Facebook"
                  >
                    <EsIcon name="facebook" className="es-icon-sm" />
                  </a>
                  <a
                    href="https://www.instagram.com/eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Instagram"
                  >
                    <EsIcon name="instagram" className="es-icon-sm" />
                  </a>
                  <a
                    href="https://www.tiktok.com/@eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="TikTok"
                  >
                    <EsIcon name="tiktok" className="es-icon-sm" />
                  </a>
                  <a
                    href="https://x.com/eversolveds"
                    className="es-social-btn"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="X"
                  >
                    <EsIcon name="twitter" className="es-icon-sm" />
                  </a>
                </div>
              </div>

              <div className="es-footer-col">
                <h4>Our Services</h4>
                <ul>
                  <li>
                    <a
                      href="#ai-seo"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'ai-seo');
                      }}
                    >
                      AI SEO Optimization
                    </a>
                  </li>
                  <li>
                    <a
                      href="#llm-seo"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'llm-seo');
                      }}
                    >
                      LLM SEO (GEO)
                    </a>
                  </li>
                  <li>
                    <a
                      href="#geo-precision-ads"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'geo-precision-ads');
                      }}
                    >
                      Geo-Precision Ads
                    </a>
                  </li>
                  <li>
                    <a
                      href="#chatbots"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'chatbots');
                      }}
                    >
                      AI Voice Agents
                    </a>
                  </li>
                  <li>
                    <a
                      href="#website-design-development"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'website-design-development');
                      }}
                    >
                      Premium Web Design
                    </a>
                  </li>
                  <li>
                    <a
                      href="#video-editing"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('service-detail', 'video-editing');
                      }}
                    >
                      Video Editing
                    </a>
                  </li>
                </ul>
              </div>

              <div className="es-footer-col">
                <h4>Company</h4>
                <ul>
                  <li>
                    <a
                      href="#about"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('about');
                      }}
                    >
                      About EverSolveds
                    </a>
                  </li>
                  <li>
                    <a
                      href="#blog"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('blog');
                      }}
                    >
                      Insights &amp; News
                    </a>
                  </li>
                  <li>
                    <a
                      href="#contact"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('contact');
                      }}
                    >
                      Contact Support
                    </a>
                  </li>
                  <li>
                    <a
                      href="#tools"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('tools');
                      }}
                    >
                      SaaS Products &amp; Tools
                    </a>
                  </li>
                  <li>
                    <a
                      href="#reviews"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('reviews');
                      }}
                    >
                      Client Reviews
                    </a>
                  </li>
                  <li>
                    <a
                      href="#sitemap"
                      onClick={(e) => {
                        e.preventDefault();
                        navigate('sitemap');
                      }}
                    >
                      Sitemap &amp; Mindmap
                    </a>
                  </li>
                </ul>
              </div>

              <div className="es-footer-col">
                <h4>Global Impact</h4>
                <div className="es-footer-stats">
                  <div className="es-fstat-box">
                    <strong>2000+</strong>
                    <span>WEBSITES</span>
                  </div>
                  <div className="es-fstat-box">
                    <strong>1,000+</strong>
                    <span>RANKINGS</span>
                  </div>
                </div>
                <div className="es-newsletter-wrap">
                  <label htmlFor="esNewsletterEmail" className="es-newsletter-label">
                    Newsletter
                  </label>
                  <form className="es-newsletter-form" onSubmit={handleNewsletterSubmit}>
                    <input
                      type="email"
                      id="esNewsletterEmail"
                      placeholder="Email address"
                      required
                      value={newsletterEmail}
                      onChange={(e) => setNewsletterEmail(e.target.value)}
                    />
                    <button type="submit" aria-label="Subscribe">
                      <EsIcon name="mail" className="es-icon-sm" />
                    </button>
                  </form>
                  <div
                    className={`es-form-feedback ${newsletterFeedback ? 'is-success' : ''}`}
                    aria-live="polite"
                  >
                    {newsletterFeedback}
                  </div>
                </div>
              </div>
            </div>

            <div className="es-footer-bottom">
              <div className="es-footer-copy">
                &copy; 2026 EverSolveds AI Marketing Agency. All rights reserved.
              </div>
              <div className="es-footer-legal">
                <a href="mailto:info@eversolveds.com">info@eversolveds.com</a>
                <a
                  href="#privacy-policy"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('legal', 'privacy-policy');
                  }}
                >
                  Privacy Policy
                </a>
                <a
                  href="#terms-of-service"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('legal', 'terms-of-service');
                  }}
                >
                  Terms of Service
                </a>
                <a
                  href="#cookie-policy"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('legal', 'cookie-policy');
                  }}
                >
                  Cookie Policy
                </a>
                <a
                  href="#disclaimer"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('legal', 'disclaimer');
                  }}
                >
                  Disclaimer
                </a>
                <a
                  href="#sitemap"
                  onClick={(e) => {
                    e.preventDefault();
                    navigate('sitemap');
                  }}
                >
                  Sitemap
                </a>
              </div>
            </div>
          </div>
        </footer>
      </div>

      {/* Floating Action Buttons */}
      <div className="es-floating-actions">
        <a
          href="https://wa.me/923155163689"
          target="_blank"
          rel="noopener noreferrer"
          className="es-fab es-fab-green"
          aria-label="Call or WhatsApp EverSolveds"
        >
          <EsIcon name="phone" className="es-icon-md" />
        </a>
        <button
          type="button"
          className="es-fab es-fab-purple"
          onClick={() => setChatOpen((prev) => !prev)}
          aria-label="Open EverSolveds AI Assistant"
          aria-expanded={chatOpen}
        >
          <EsIcon name="message-circle" className="es-icon-md" />
        </button>
      </div>

      {/* Glassmorphic AI Assistant Popup */}
      <div
        className={`es-ai-chat-popup ${chatOpen ? 'is-open' : ''}`}
        role="dialog"
        aria-label="EverSolveds AI Assistant"
        aria-hidden={!chatOpen}
      >
        <div className="es-chat-header">
          <div className="es-chat-brand">
            <span className="es-logo-mark es-logo-mark-sm">
              <EsIcon name="sparkles" className="es-icon-xs" />
            </span>
            <div>
              <strong>EverSolveds AI Assistant</strong>
              <span className="es-chat-status">
                <i className="es-dot-online" /> Online • AI Powered
              </span>
            </div>
          </div>
          <button
            type="button"
            className="es-chat-close"
            onClick={() => setChatOpen(false)}
            aria-label="Close Chat"
          >
            <EsIcon name="x" className="es-icon-sm" />
          </button>
        </div>
        <div className="es-chat-messages">
          {chatMessages.map((msg, idx) => (
            <div
              key={idx}
              className={`es-chat-msg ${msg.sender === 'bot' ? 'es-chat-msg-bot' : 'es-chat-msg-user'}`}
            >
              {msg.text}
            </div>
          ))}
        </div>
        <form className="es-chat-input-row" onSubmit={handleChatSubmit}>
          <input
            type="text"
            placeholder="Ask anything..."
            autoComplete="off"
            required
            value={chatInput}
            onChange={(e) => setChatInput(e.target.value)}
          />
          <button type="submit" aria-label="Send Message">
            <EsIcon name="send" className="es-icon-sm" />
          </button>
        </form>
      </div>
      </div>
    </>
  );
}
