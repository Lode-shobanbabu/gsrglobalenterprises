/**
 * GSR GLOBAL ENTERPRISES - Corporate Frontend Script
 * Minimal vanilla JS for performance, smooth navigation, and client validation
 */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  // 1. Navigation Scroll Effect
  const navbar = document.querySelector('.navbar-corporate');
  const header = document.querySelector('header.sticky-top') || document.querySelector('header');
  const backToTopBtn = document.getElementById('backToTopBtn');

  const handleScroll = () => {
    const scrollY = window.scrollY || window.pageYOffset;

    // Navbar solid / elevated state on scroll
    if (scrollY > 30) {
      navbar?.classList.add('scrolled');
      header?.classList.add('header-scrolled');
    } else {
      navbar?.classList.remove('scrolled');
      header?.classList.remove('header-scrolled');
    }

    // Back to top visibility
    if (scrollY > 400) {
      backToTopBtn?.classList.add('show');
    } else {
      backToTopBtn?.classList.remove('show');
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll(); // Initial check

  // Back to top click handler
  backToTopBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });

  // 2. Mobile Nav auto-close on link click (Side Offcanvas Drawer)
  const navLinks = document.querySelectorAll('#navbarOffcanvas .nav-link, #navbarOffcanvas .header-cta-orange');
  const offcanvasEl = document.getElementById('navbarOffcanvas');
  navLinks.forEach((link) => {
    link.addEventListener('click', () => {
      if (offcanvasEl?.classList.contains('show')) {
        const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasEl) || new bootstrap.Offcanvas(offcanvasEl);
        bsOffcanvas.hide();
      }
    });
  });

  // 3. ScrollSpy / Active Link Highlighting
  // Bootstrap's ScrollSpy on <body> already tracks sections and manages active link states cleanly
  if (typeof bootstrap !== 'undefined' && bootstrap.ScrollSpy) {
    const scrollSpyInstance = bootstrap.ScrollSpy.getInstance(document.body) || new bootstrap.ScrollSpy(document.body, {
      target: '#mainNavbar',
      offset: 90
    });
    scrollSpyInstance?.refresh();
  }

  // 4. Subtle Section Reveal using IntersectionObserver
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            observer.unobserve(entry.target);
          }
        });
      },
      {
        root: null,
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
      }
    );

    document.querySelectorAll('.fade-up-element').forEach((el) => {
      revealObserver.observe(el);
    });
  } else {
    // Fallback if browser doesn't support IntersectionObserver
    document.querySelectorAll('.fade-up-element').forEach((el) => {
      el.classList.add('in-view');
    });
  }

  // 5. Service Quick Details Data and Modal Integration
  // const serviceDetailsData = {
  //   'medical': {
  //     title: 'Medical & Healthcare Supplies',
  //     category: 'Procurement Sector 01',
  //     description: 'Procurement and supply of hospital-grade medical equipment, clinical diagnostic devices, surgical instruments, sterilization systems, and certified clinical consumables. Compliant with ISO and CE standards.',
  //     items: [
  //       'Diagnostic & Patient Monitoring Systems',
  //       'Hospital Surgical Instruments & Equipment',
  //       'Clinical Laboratory Diagnostic Analyzers',
  //       'Healthcare Disposables & Sterilization Gear',
  //       'Emergency Care & ICU Support Hardware',
  //       'Direct OEM Healthcare Sourcing'
  //     ],
  //     compliance: 'Strict adherence to medical-grade standards, manufacturer calibration records, and rapid institutional delivery.'
  //   },
  //   'medical-equipment': {
  //     title: 'Medical & Healthcare Supplies',
  //     category: 'Procurement Sector 01',
  //     description: 'Procurement and supply of medical equipment, healthcare devices, and related clinical requirements.',
  //     items: ['Diagnostic Systems', 'Surgical Instruments', 'Clinical Disposables'],
  //     compliance: 'ISO/CE certified'
  //   },
  //   'it': {
  //     title: 'GCC & IT Infrastructure',
  //     category: 'Procurement Sector 02',
  //     description: 'Comprehensive computing, server hardware, cloud workstations, high-speed networking, and enterprise infrastructure tailored for Global Capability Centers and corporate enterprises.',
  //     items: [
  //       'Enterprise Servers & Data Center Racks',
  //       'High-Performance Workstations & Smart Laptops',
  //       'Managed Switches, Routers & Structured Cabling',
  //       'Modular UPS Power & Secure Server Cabinets',
  //       'GCC Command Center Systems & Displays',
  //       'Multi-facility Enterprise IT Hardware Deployment'
  //     ],
  //     compliance: 'OEM-backed warranty support, bulk configuration, and turn-key deployment.'
  //   },
  //   'it-infrastructure': {
  //     title: 'GCC & IT Infrastructure',
  //     category: 'Procurement Sector 02',
  //     description: 'Supply of enterprise servers and IT infrastructure.',
  //     items: ['Enterprise Servers', 'Networking Hardware', 'Cloud Workstations'],
  //     compliance: 'OEM-backed warranty'
  //   },
  //   'govt-education': {
  //     title: 'Government & Education Projects',
  //     category: 'Procurement Sector 03',
  //     description: 'Institutional procurement, school transformation programs, interactive digital classroom setups, and turnkey equipment deployments for state government initiatives.',
  //     items: [
  //       'Interactive Smart Boards & Digital Classroom Panels',
  //       'Computer Labs & Educational Hardware Systems',
  //       'Institutional Furniture & STEM Lab Equipment',
  //       'Public Infrastructure Project Hardware',
  //       'School Transformation & Turnkey Sourcing',
  //       'State-Wide Bulk Logistics Coordination'
  //     ],
  //     compliance: 'Government tender specifications compliance, rigorous pre-dispatch testing, and on-site commissioning.'
  //   },
  //   'industrial': {
  //     title: 'Industrial & Manufacturing Supplies',
  //     category: 'Procurement Sector 04',
  //     description: 'Certified structural TMT steel, heavy plates, industrial fabrication sections, raw materials, and commercial-grade textile yarn for production and manufacturing plants.',
  //     items: [
  //       'TMT Steel Bars (Fe 500 / 550 Grade Standards)',
  //       'Structural Steel Sections (Beams, Channels, Angles, Pipes)',
  //       'Industrial Grade Plates & Cold-Rolled Sheets',
  //       'Commercial & Industrial Cotton/Synthetic Yarn',
  //       'Specialty Textile Fibers & Heavy Filament Yarns',
  //       'Custom Bulk Mill-Direct Freight Coordination'
  //     ],
  //     compliance: 'Certified mill test reports (MTR), standard metallurgical tolerances, and transparent weight verification.'
  //   },
  //   'steel-yarn': {
  //     title: 'Industrial & Manufacturing Supplies',
  //     category: 'Procurement Sector 04',
  //     description: 'Structural steel and industrial supplies.',
  //     items: ['TMT Steel', 'Industrial Sections', 'Commercial Yarn'],
  //     compliance: 'MTR certified'
  //   },
  //   'auto': {
  //     title: 'Automobile & Transportation Supplies',
  //     category: 'Procurement Sector 05',
  //     description: 'Sourcing and procurement of commercial transport vehicle spares, heavy bus assemblies, braking components, suspension units, and certified maintenance hardware for public transport workshops.',
  //     items: [
  //       'Commercial Bus Chassis & Suspension Components',
  //       'Heavy-Duty Braking Drums, Liners & Air Brake Valves',
  //       'Engine Overhaul Components, Gaskets & Bearings',
  //       'Transmission Gears, Clutch Assemblies & Propeller Shafts',
  //       'Electrical Starters, Alternators & Fleet Lighting Systems',
  //       'OEM & Grade-A Aftermarket Maintenance Spares'
  //     ],
  //     compliance: 'High endurance benchmarks, precision dimensional matching for commercial fleet durability.'
  //   },
  //   'automobile-parts': {
  //     title: 'Automobile & Transportation Supplies',
  //     category: 'Procurement Sector 05',
  //     description: 'Fleet vehicle spares and transit components.',
  //     items: ['Chassis Components', 'Braking Systems', 'Engine Parts'],
  //     compliance: 'Fleet endurance certified'
  //   }
  // };

  // const serviceModalElement = document.getElementById('serviceDetailModal');
  // const serviceModal = serviceModalElement ? new bootstrap.Modal(serviceModalElement) : null;
  // const modalTitle = document.getElementById('modalServiceTitle');
  // const modalCategory = document.getElementById('modalServiceCategory');
  // const modalDesc = document.getElementById('modalServiceDesc');
  // const modalList = document.getElementById('modalServiceList');
  // const modalCompliance = document.getElementById('modalServiceCompliance');
  // const modalEnquireBtn = document.getElementById('modalEnquireBtn');


  // document.querySelectorAll('[data-service-key]').forEach((button) => {
  //   button.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     const serviceKey = button.getAttribute('data-service-key');
  //     const data = serviceDetailsData[serviceKey];

  //     if (data && serviceModal) {
  //       if (modalTitle) modalTitle.textContent = data.title;
  //       if (modalCategory) modalCategory.textContent = data.category;
  //       if (modalDesc) modalDesc.textContent = data.description;
  //       if (modalCompliance) modalCompliance.textContent = data.compliance;

  //       if (modalList) {
  //         modalList.innerHTML = '';
  //         data.items.forEach((item) => {
  //           const li = document.createElement('li');
  //           li.className = 'mb-2 d-flex align-items-center gap-2';
  //           li.innerHTML = `<i class="bi bi-check-circle-fill text-bronze"></i> <span>${item}</span>`;
  //           modalList.appendChild(li);
  //         });
  //       }


  //       if (modalEnquireBtn) {
  //         modalEnquireBtn.onclick = () => {
  //           serviceModal.hide();
  //           directEnquiryEmail(data.title);
  //         };
  //       }

  //       serviceModal.show();
  //     }
  //   });
  // });


  // const directEnquiryEmail = (serviceName) => {
  //   const subject = encodeURIComponent(`Procurement Enquiry: ${serviceName || 'GSR Global Services'}`);
  //   const body = encodeURIComponent(
  //     `Dear GSR Global Enterprises,\n\nI would like to enquire about your procurement and supply solutions for ${serviceName || 'your services'}.\n\nPlease share technical specifications, pricing, and supply timelines.\n\nBest regards`
  //   );
  //   window.location.href = `mailto:gsrglobalenterprises@gmail.com?subject=${subject}&body=${body}`;
  // };


  // document.querySelectorAll('.service-enquire-btn').forEach((btn) => {
  //   btn.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     const targetService = btn.getAttribute('data-service-name');
  //     directEnquiryEmail(targetService || '');
  //   });
  // });

  // 6. About Section Pill Tab Switcher
  // const aboutPillButtons = document.querySelectorAll('#aboutTab .nav-link');
  // aboutPillButtons.forEach((btn) => {
  //   btn.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     const targetSelector = btn.getAttribute('data-bs-target');
  //     if (!targetSelector) return;


  //     aboutPillButtons.forEach((b) => {
  //       b.classList.remove('active');
  //       b.setAttribute('aria-selected', 'false');
  //     });
  //     btn.classList.add('active');
  //     btn.setAttribute('aria-selected', 'true');


  //     const allPanes = document.querySelectorAll('#aboutTabContent .tab-pane');
  //     allPanes.forEach((pane) => {
  //       pane.classList.remove('show', 'active');
  //     });

  //     const targetPane = document.querySelector(targetSelector);
  //     if (targetPane) {
  //       targetPane.classList.add('show', 'active');
  //     }
  //   });
  // });

  // 7. Service Card Enquire Action Handler
  // document.querySelectorAll('.btn-pro-enquire').forEach((btn) => {
  //   btn.addEventListener('click', (e) => {
  //     const card = btn.closest('.service-pro-card');
  //     const serviceTitle = card?.querySelector('.service-pro-title')?.textContent?.trim() || 'Procurement Service';

  //     const contactSection = document.getElementById('contact');
  //     if (contactSection) {
  //       contactSection.scrollIntoView({ behavior: 'smooth' });
  //     }
  //   });
  // });

  // 9. Dedicated Professional Hero Cross-Fade Auto-Slider Engine
  // const initHeroSlider = () => {
  //   const sliderEl = document.getElementById('heroSlider');
  //   const slides = document.querySelectorAll('.hero-slide');
  //   const prevBtn = document.getElementById('heroPrevBtn');
  //   const nextBtn = document.getElementById('heroNextBtn');
  //   const heroSection = document.getElementById('hero');

  //   if (!sliderEl || slides.length === 0) return;

  //   let currentSlide = 0;
  //   const totalSlides = slides.length;
  //   const slideDuration = 5500;
  //   let autoPlayTimer = null;

  //   const showSlide = (index) => {

  //     if (index >= totalSlides) {
  //       currentSlide = 0;
  //     } else if (index < 0) {
  //       currentSlide = totalSlides - 1;
  //     } else {
  //       currentSlide = index;
  //     }


  //     slides.forEach((slide, idx) => {
  //       if (idx === currentSlide) {
  //         slide.classList.add('active');
  //         slide.setAttribute('aria-hidden', 'false');
  //       } else {
  //         slide.classList.remove('active');
  //         slide.setAttribute('aria-hidden', 'true');
  //       }
  //     });
  //   };

  //   const nextSlide = () => {
  //     showSlide(currentSlide + 1);
  //   };

  //   const prevSlide = () => {
  //     showSlide(currentSlide - 1);
  //   };

  //   const startAutoPlay = () => {
  //     stopAutoPlay();
  //     autoPlayTimer = setInterval(nextSlide, slideDuration);
  //   };

  //   const stopAutoPlay = () => {
  //     if (autoPlayTimer) {
  //       clearInterval(autoPlayTimer);
  //       autoPlayTimer = null;
  //     }
  //   };


  //   prevBtn?.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     prevSlide();
  //     startAutoPlay();
  //   });

  //   nextBtn?.addEventListener('click', (e) => {
  //     e.preventDefault();
  //     nextSlide();
  //     startAutoPlay();
  //   });


  //   heroSection?.addEventListener('mouseenter', () => {
  //     stopAutoPlay();
  //   });

  //   heroSection?.addEventListener('mouseleave', () => {
  //     startAutoPlay();
  //   });


  //   let touchStartX = 0;
  //   let touchEndX = 0;

  //   heroSection?.addEventListener('touchstart', (e) => {
  //     touchStartX = e.changedTouches[0].screenX;
  //   }, { passive: true });

  //   heroSection?.addEventListener('touchend', (e) => {
  //     touchEndX = e.changedTouches[0].screenX;
  //     if (touchStartX - touchEndX > 50) {
  //       nextSlide();
  //       startAutoPlay();
  //     } else if (touchEndX - touchStartX > 50) {
  //       prevSlide();
  //       startAutoPlay();
  //     }
  //   }, { passive: true });


  //   document.addEventListener('keydown', (e) => {
  //     const heroRect = heroSection?.getBoundingClientRect();
  //     const isHeroVisible = heroRect && heroRect.top < window.innerHeight && heroRect.bottom > 0;
  //     if (isHeroVisible) {
  //       if (e.key === 'ArrowLeft') {
  //         prevSlide();
  //         startAutoPlay();
  //       } else if (e.key === 'ArrowRight') {
  //         nextSlide();
  //         startAutoPlay();
  //       }
  //     }
  //   });


  //   showSlide(0);
  //   startAutoPlay();
  // };

  // initHeroSlider();

  // 10. Client Logos Infinite Auto-Scroll Carousel Engine
  const initClientCarousel = () => {
    const track = document.getElementById('clientCarouselTrack');
    const viewport = document.getElementById('clientCarouselViewport');
    const dots = document.querySelectorAll('.client-carousel-dot');
    if (!track || !viewport || dots.length === 0) return;

    let isPaused = false;
    let currentX = 0;
    const speed = 0.85; // smooth gliding speed in px per frame
    let animId = null;
    let isTransitioning = false;

    // Helper: calculate stride (card width + gap)
    const getStride = () => {
      const firstCard = track.querySelector('.client-logo-card');
      if (!firstCard) return 380;
      const cardRect = firstCard.getBoundingClientRect();
      const style = window.getComputedStyle(track);
      const gap = parseFloat(style.gap) || 24;
      return cardRect.width + gap;
    };

    const updateDots = (activeIdx) => {
      dots.forEach((dot, idx) => {
        if (idx === activeIdx) {
          dot.classList.add('active');
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.classList.remove('active');
          dot.setAttribute('aria-current', 'false');
        }
      });
    };

    const itemCount = dots.length;

    const loop = () => {
      if (!isPaused && !isTransitioning) {
        const stride = getStride();
        const cycle = stride * itemCount;
        currentX += speed;

        if (currentX >= cycle) {
          currentX = currentX % cycle;
        }

        track.style.transform = `translate3d(-${currentX}px, 0, 0)`;

        // Calculate active card index based on current scroll position
        const activeIdx = Math.floor((currentX + stride * 0.4) / stride) % itemCount;
        updateDots(activeIdx);
      }
      animId = requestAnimationFrame(loop);
    };

    animId = requestAnimationFrame(loop);

    // Pause on hover
    viewport.addEventListener('mouseenter', () => { isPaused = true; });
    viewport.addEventListener('mouseleave', () => { isPaused = false; });

    // Touch swipe support for mobile
    let touchStartX = 0;
    let touchLastX = 0;
    let isTouching = false;

    viewport.addEventListener('touchstart', (e) => {
      isTouching = true;
      isPaused = true;
      touchStartX = e.touches[0].clientX;
      touchLastX = touchStartX;
    }, { passive: true });

    viewport.addEventListener('touchmove', (e) => {
      if (!isTouching) return;
      const touchX = e.touches[0].clientX;
      const deltaX = touchLastX - touchX;
      touchLastX = touchX;
      const stride = getStride();
      const cycle = stride * itemCount;
      currentX += deltaX;
      if (currentX < 0) currentX += cycle;
      if (currentX >= cycle) currentX = currentX % cycle;
      track.style.transform = `translate3d(-${currentX}px, 0, 0)`;
      const activeIdx = Math.floor((currentX + stride * 0.4) / stride) % itemCount;
      updateDots(activeIdx);
    }, { passive: true });

    viewport.addEventListener('touchend', () => {
      isTouching = false;
      setTimeout(() => {
        isPaused = false;
      }, 800);
    }, { passive: true });

    // Dot click interaction
    dots.forEach((dot) => {
      dot.addEventListener('click', (e) => {
        e.preventDefault();
        const targetIdx = parseInt(dot.getAttribute('data-index') || '0', 10);
        const stride = getStride();
        const cycle = stride * itemCount;

        isTransitioning = true;
        // Target scroll alignment
        const baseCycle = Math.floor(currentX / cycle) * cycle;
        let targetX = baseCycle + (targetIdx * stride);
        if (targetX < currentX - 10) {
          targetX += cycle;
        }

        // Smoothly interpolate to target position
        const startX = currentX;
        const diff = targetX - startX;
        const duration = 450;
        const startTime = performance.now();

        const stepAnim = (now) => {
          const elapsed = now - startTime;
          const progress = Math.min(elapsed / duration, 1);
          // Ease-out cubic
          const ease = 1 - Math.pow(1 - progress, 3);
          currentX = startX + diff * ease;
          track.style.transform = `translate3d(-${currentX}px, 0, 0)`;

          if (progress < 1) {
            requestAnimationFrame(stepAnim);
          } else {
            currentX = currentX % cycle;
            track.style.transform = `translate3d(-${currentX}px, 0, 0)`;
            updateDots(targetIdx);
            setTimeout(() => {
              isTransitioning = false;
            }, 800);
          }
        };

        requestAnimationFrame(stepAnim);
      });
    });
  };

  initClientCarousel();



  // 8. Procurement Quote Form Interactive Live Validation & AJAX Submission
  const quoteForm = document.getElementById('procurementQuoteForm');
  const quoteAlert = document.getElementById('quoteFormAlert');
  const quoteSubmitBtn = document.getElementById('quoteSubmitBtn');

  if (quoteForm) {
    let formLoadedAt = Date.now();
    let isSubmitting = false;
    let alertAutoHideTimer = null;
    const defaultBtnHtml = quoteSubmitBtn
      ? quoteSubmitBtn.innerHTML
      : '<span>Submit Your Enquiry</span><i class="bi bi-arrow-right ms-2"></i>';

    const fieldRules = {
      fullName: (val) => {
        const v = val.trim();
        if (!v) return 'Please enter your full name.';
        if (v.length < 2) return 'Full name must be at least 2 characters.';
        if (v.length > 120) return 'Full name must not exceed 120 characters.';
        if (!/^[\p{L}\p{M}\s.'’-]+$/u.test(v)) {
          return 'Name can only contain letters, spaces, dots, hyphens, or apostrophes.';
        }
        return '';
      },




      company: (val) => {
        const v = val.trim();
        if (!v) return 'Please enter your company or organization name.';
        if (v.length < 2) return 'Company name must be at least 2 characters.';
        if (v.length > 150) return 'Company name must not exceed 150 characters.';
        return '';
      },
      email: (val) => {
        const v = val.trim();
        if (!v) return 'Please enter your business email address.';
        if (v.length > 160 || !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) {
          return 'Please enter a valid email address (e.g., name@company.com).';
        }
        return '';
      },
      phone: (val) => {
        const v = val.trim();
        if (!v) return 'Please enter your contact number.';
        if (!/^[+\d\s().-]+$/.test(v)) {
          return 'Please enter a valid contact number.';
        }
        const digits = v.replace(/\D/g, '');
        if (v.startsWith('+')) {
          if (digits.length < 8 || digits.length > 13) {
            return 'Please enter a valid contact number.';
          }
        } else if (digits.length !== 10) {
          return 'Please enter a valid contact number.';
        }
        return '';
      },
      industry: (val) => {
        if (!val || !val.trim()) return 'Please select your industry sector.';
        return '';
      },
      // product: (val) => {
      //   const v = val.trim();
      //   if (!v) return 'Please enter the product or service required.';
      //   if (v.length < 2) return 'Please enter at least 2 characters for product or service.';
      //   if (v.length > 200) return 'Product / service required must not exceed 200 characters.';
      //   return '';
      // },
      // quantity: (val) => {
      //   const v = val.trim();
      //   if (v.length > 200) return 'Quantity / requirements must not exceed 200 characters.';
      //   return '';
      // },
      message: (val) => {
        const v = val.trim();
        if (!v) return 'Please enter your enquiry message.';
        if (v.length < 5) return 'Please enter at least 5 characters in your message.';
        if (v.length > 3000) return 'Message must not exceed 3000 characters.';
        return '';
      }
    };

    const getFeedbackEl = (input) => {
      return input?.parentElement?.querySelector('.invalid-feedback') || null;
    };

    const applyFieldValidation = (input, explicitError = null) => {
      if (!input || !input.name || !(input.name in fieldRules)) return true;

      const errorMsg = explicitError !== null ? explicitError : fieldRules[input.name](input.value || '');
      const feedbackEl = getFeedbackEl(input);

      if (errorMsg) {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        input.setCustomValidity(errorMsg);
        if (feedbackEl) {
          feedbackEl.textContent = errorMsg;
          feedbackEl.style.display = 'block';
        }
        return false;
      }

      input.classList.remove('is-invalid');
      input.setCustomValidity('');
      if (feedbackEl) {
        feedbackEl.textContent = '';
        feedbackEl.style.display = '';
      }
      if ((input.value || '').trim() !== '') {
        input.classList.add('is-valid');
      } else {
        input.classList.remove('is-valid');
      }
      return true;
    };

    const clearAllFieldStates = () => {
      Object.keys(fieldRules).forEach((name) => {
        const input = quoteForm.elements.namedItem(name);
        if (!input) return;
        input.classList.remove('is-invalid', 'is-valid');
        input.setCustomValidity('');
        const feedbackEl = getFeedbackEl(input);
        if (feedbackEl) {
          feedbackEl.textContent = '';
          feedbackEl.style.display = '';
        }
      });
    };

    // Real-time live validation directly while typing or selecting
    Object.keys(fieldRules).forEach((name) => {
      const input = quoteForm.elements.namedItem(name);
      if (!input) return;

      const eventType = input.tagName === 'SELECT' ? 'change' : 'input';
      input.addEventListener(eventType, () => {
        applyFieldValidation(input);
      });
      input.addEventListener('blur', () => {
        if ((input.value || '').trim() !== '' || input.classList.contains('is-invalid')) {
          applyFieldValidation(input);
        }
      });
    });

    const hideQuoteAlert = () => {
      if (alertAutoHideTimer) {
        window.clearTimeout(alertAutoHideTimer);
        alertAutoHideTimer = null;
      }
      if (!quoteAlert) return;
      quoteAlert.classList.add('d-none');
    };

    const showQuoteAlert = (type, message) => {
      if (!quoteAlert) return;

      if (alertAutoHideTimer) {
        window.clearTimeout(alertAutoHideTimer);
        alertAutoHideTimer = null;
      }

      const isSuccess = type === 'success';
      const alertClass = isSuccess ? 'alert-success' : 'alert-danger';
      const iconClass = isSuccess ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

      const alertBox = document.createElement('div');
      alertBox.className = `alert ${alertClass} d-flex align-items-start gap-2 mb-0`;
      alertBox.setAttribute('role', 'alert');

      const iconEl = document.createElement('i');
      iconEl.className = `bi ${iconClass} fs-5 flex-shrink-0`;
      iconEl.setAttribute('aria-hidden', 'true');

      const textEl = document.createElement('span');
      textEl.textContent = message;

      alertBox.appendChild(iconEl);
      alertBox.appendChild(textEl);

      quoteAlert.replaceChildren(alertBox);
      quoteAlert.classList.remove('d-none');

      // Auto-dismiss success message after 5 seconds
      if (isSuccess) {
        alertAutoHideTimer = window.setTimeout(() => {
          hideQuoteAlert();
        }, 5000);
      }
    };

    const setSubmittingState = (loading) => {
      isSubmitting = loading;
      if (!quoteSubmitBtn) return;

      quoteSubmitBtn.disabled = loading;
      if (loading) {
        quoteSubmitBtn.setAttribute('aria-busy', 'true');
        quoteSubmitBtn.innerHTML =
          '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span><span>Sending...</span>';
      } else {
        quoteSubmitBtn.removeAttribute('aria-busy');
        quoteSubmitBtn.innerHTML = defaultBtnHtml;
      }
    };

    quoteForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (isSubmitting) return;

      hideQuoteAlert();

      // Validate all fields using exact shared rules
      let firstInvalidInput = null;
      Object.keys(fieldRules).forEach((name) => {
        const input = quoteForm.elements.namedItem(name);
        if (!input) return;
        const ok = applyFieldValidation(input);
        if (!ok && !firstInvalidInput) {
          firstInvalidInput = input;
        }
      });

      if (firstInvalidInput) {
        e.stopPropagation();
        firstInvalidInput.focus();
        showQuoteAlert('error', 'Please enter valid details in the highlighted field(s) above.');
        return;
      }

      setSubmittingState(true);

      const formData = new FormData(quoteForm);
      formData.set('form_elapsed_ms', String(Math.max(0, Date.now() - formLoadedAt)));

      const controller = new AbortController();
      const timeoutId = window.setTimeout(() => controller.abort(), 20000);

      try {
        const response = await fetch(quoteForm.getAttribute('action') || 'send-mail.php', {
          method: 'POST',
          body: formData,
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          signal: controller.signal
        });

        const rawText = await response.text();
        let result = null;
        try {
          result = JSON.parse(rawText);
        } catch {
          result = null;
        }

        if (response.ok && result && result.success) {
          showQuoteAlert(
            'success',
            result.message || 'Thank you! Your procurement enquiry has been received. Our team will contact you shortly.'
          );
          quoteForm.reset();
          clearAllFieldStates();
          formLoadedAt = Date.now();
        } else {
          // Highlight any specific field errors returned by server
          if (result && result.errors && typeof result.errors === 'object') {
            let serverFirstInvalid = null;
            Object.entries(result.errors).forEach(([fieldName, errMsg]) => {
              const input = quoteForm.elements.namedItem(fieldName);
              if (input) {
                applyFieldValidation(input, String(errMsg));
                if (!serverFirstInvalid) serverFirstInvalid = input;
              }
            });
            serverFirstInvalid?.focus();
          }
          const errorMessage =
            (result && result.message) ||
            'Unable to send your enquiry right now. Please try again or email us directly at gsrglobalenterprises@gmail.com.';
          showQuoteAlert('error', errorMessage);
        }
      } catch (err) {
        const isTimeout = err && err.name === 'AbortError';
        showQuoteAlert(
          'error',
          isTimeout
            ? 'The request timed out while contacting the mail server. Please check your connection and try again.'
            : 'Unable to reach the mail server. If testing locally, please ensure a PHP server is running, or email us at gsrglobalenterprises@gmail.com.'
        );
      } finally {
        window.clearTimeout(timeoutId);
        setSubmittingState(false);
      }
    });
  }
});
