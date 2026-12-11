/**
 * DEHRADUN DEFENCE INSTITUTE - OFFICIAL APPLICATION SCRIPT
 * Functionality: Smooth Scroll, Navigation, GSAP ScrollTrigger Animations,
 *                Course Details Modal, Admissions Modal, and Form Validation.
 */

(function () {
  'use strict';

  // Check reduced motion preference
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* =========================================================================
     1. DOM REFERENCES
     ========================================================================= */
  const header = document.getElementById('header');
  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileMenuBackdrop = document.getElementById('mobileMenuBackdrop');
  const mobileCloseBtn = document.getElementById('mobileCloseBtn');
  const mobileNavLinks = document.querySelectorAll('.mobile-nav-link');
  const backToTopBtn = document.getElementById('backToTop');
  const currentYearSpan = document.getElementById('currentYear');

  // Modals
  const enquiryModal = document.getElementById('enquiryModal');
  const modalCloseBtn = document.getElementById('modalCloseBtn');
  const openEnquiryButtons = document.querySelectorAll('.open-enquiry-modal');

  const programDetailModal = document.getElementById('programDetailModal');
  const detailModalCloseBtn = document.getElementById('detailModalCloseBtn');
  const detailModalContent = document.getElementById('detailModalContent');
  const programTriggers = document.querySelectorAll('.program-modal-trigger');

  // Form Elements
  const enquiryForm = document.getElementById('enquiryForm');
  const formSuccessMessage = document.getElementById('formSuccessMessage');
  const resetFormBtn = document.getElementById('resetFormBtn');
  const submitBtn = document.getElementById('submitBtn');

  /* =========================================================================
     2. COPYRIGHT YEAR
     ========================================================================= */
  if (currentYearSpan) {
    currentYearSpan.textContent = new Date().getFullYear();
  }

  /* =========================================================================
     3b. HERO BACKGROUND SLIDER (slider-img-01 / 02 / 03)
     ========================================================================= */
  const heroSlider = document.getElementById('heroSlider');
  const heroSlides = heroSlider ? heroSlider.querySelectorAll('.hero-slide') : [];
  const heroTextSlides = document.querySelectorAll('.hero-text-slide');
  const heroDots = document.querySelectorAll('.hero-dot');
  const heroPrev = document.getElementById('heroPrev');
  const heroNext = document.getElementById('heroNext');
  const heroCurrent = document.getElementById('heroCurrent');
  const heroUI = document.querySelector('.hero-slider-ui');
  const heroSection = document.getElementById('hero');

  if (heroSlider && heroSlides.length > 1) {
    let heroIndex = 0;
    let heroTimer = null;
    const HERO_DELAY = 5500;
    let heroPaused = false;

    function padNum(n) {
      return (n + 1).toString().padStart(2, '0');
    }

    function renderHeroDots() {
      heroDots.forEach(function (dot, i) {
        const active = i === heroIndex;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-selected', active ? 'true' : 'false');
        dot.setAttribute('tabindex', active ? '0' : '-1');
        // Restart progress-bar animation on active dot
        const bar = dot.querySelector('.hero-dot-bar');
        if (bar && active && !prefersReducedMotion && !heroPaused) {
          bar.style.animation = 'none';
          void bar.offsetWidth;
          bar.style.animation = '';
        }
      });
      if (heroCurrent) heroCurrent.textContent = padNum(heroIndex);
    }

    function showHeroSlide(next) {
      const total = heroSlides.length;
      const prev = heroIndex;
      heroIndex = ((next % total) + total) % total;
      if (prev === heroIndex) {
        renderHeroDots();
        return;
      }
      heroSlides[prev].classList.add('is-leaving');
      heroSlides[prev].classList.remove('is-active');
      heroSlides[prev].setAttribute('aria-hidden', 'true');
      heroSlides[heroIndex].classList.add('is-active');
      heroSlides[heroIndex].removeAttribute('aria-hidden');
      setTimeout(function () {
        heroSlides[prev].classList.remove('is-leaving');
      }, 1200);
      // Sync per-slide text content
      if (heroTextSlides.length) {
        heroTextSlides.forEach(function (t, i) {
          const active = i === heroIndex;
          t.classList.toggle('is-active', active);
          if (active) {
            t.removeAttribute('aria-hidden');
            t.removeAttribute('inert');
          } else {
            t.setAttribute('aria-hidden', 'true');
            t.setAttribute('inert', '');
          }
        });
      }
      renderHeroDots();
    }

    function startHeroAutoplay() {
      stopHeroAutoplay();
      if (prefersReducedMotion || heroPaused) return;
      heroTimer = setInterval(function () {
        if (!document.hidden) showHeroSlide(heroIndex + 1);
      }, HERO_DELAY);
    }

    function stopHeroAutoplay() {
      if (heroTimer) {
        clearInterval(heroTimer);
        heroTimer = null;
      }
    }

    function restartHeroAutoplay() {
      // Re-trigger dot progress animation
      renderHeroDots();
      startHeroAutoplay();
    }

    if (heroNext) {
      heroNext.addEventListener('click', function () {
        showHeroSlide(heroIndex + 1);
        restartHeroAutoplay();
      });
    }
    if (heroPrev) {
      heroPrev.addEventListener('click', function () {
        showHeroSlide(heroIndex - 1);
        restartHeroAutoplay();
      });
    }

    heroDots.forEach(function (dot) {
      dot.addEventListener('click', function () {
        const n = parseInt(dot.getAttribute('data-slide'), 10);
        if (!isNaN(n)) {
          showHeroSlide(n);
          restartHeroAutoplay();
        }
      });
      dot.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
          e.preventDefault();
          const dir = e.key === 'ArrowRight' ? 1 : -1;
          const n = (heroIndex + dir + heroSlides.length) % heroSlides.length;
          showHeroSlide(n);
          restartHeroAutoplay();
          if (heroDots[n]) heroDots[n].focus();
        }
      });
    });

    // Pause on hover / focus, resume on leave (desktop UX)
    if (heroSection) {
      heroSection.addEventListener('mouseenter', function () {
        heroPaused = true;
        stopHeroAutoplay();
        if (heroUI) heroUI.classList.add('is-paused');
      });
      heroSection.addEventListener('mouseleave', function () {
        heroPaused = false;
        if (heroUI) heroUI.classList.remove('is-paused');
        startHeroAutoplay();
        renderHeroDots();
      });
    }

    // Touch swipe support
    let touchX = null;
    heroSection.addEventListener('touchstart', function (e) {
      touchX = e.touches[0].clientX;
    }, { passive: true });
    heroSection.addEventListener('touchend', function (e) {
      if (touchX === null) return;
      const dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 45) {
        showHeroSlide(heroIndex + (dx < 0 ? 1 : -1));
        restartHeroAutoplay();
      }
      touchX = null;
    }, { passive: true });

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stopHeroAutoplay();
      else if (!heroPaused) startHeroAutoplay();
    });

    renderHeroDots();
    startHeroAutoplay();
  }

  // Initial inert state for hidden text slides (so keyboard skips them)
  if (heroTextSlides.length) {
    heroTextSlides.forEach(function (t, i) {
      if (i !== 0) t.setAttribute('inert', '');
    });
  }

  /* =========================================================================
     3. STICKY HEADER & SCROLL BEHAVIOR
     ========================================================================= */
  let headerScrolled = false;
  let backToTopVisible = false;
  let scrollTicking = false;

  function updateScrollState() {
    const scrollY = window.pageYOffset || document.documentElement.scrollTop;
    const shouldHeaderScroll = scrollY > 50;
    const shouldBackToTop = scrollY > 400;

    if (shouldHeaderScroll !== headerScrolled) {
      headerScrolled = shouldHeaderScroll;
      header.classList.toggle('scrolled', headerScrolled);
    }

    if (backToTopBtn && shouldBackToTop !== backToTopVisible) {
      backToTopVisible = shouldBackToTop;
      backToTopBtn.classList.toggle('visible', backToTopVisible);
    }
    scrollTicking = false;
  }

  function handleScroll() {
    if (!scrollTicking) {
      scrollTicking = true;
      window.requestAnimationFrame(updateScrollState);
    }
  }

  window.addEventListener('scroll', handleScroll, { passive: true });
  updateScrollState();

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* =========================================================================
     3b. FLOAT ACTION MENU (Indian Flag Toggle)
     ========================================================================= */
  const floatMenu = document.getElementById('floatMenu');
  const floatMenuToggle = document.getElementById('floatMenuToggle');

  function closeFloatMenu() {
    if (!floatMenu || !floatMenuToggle) return;
    floatMenu.classList.remove('open');
    floatMenuToggle.setAttribute('aria-expanded', 'false');
    floatMenuToggle.setAttribute('aria-label', 'Open quick contact menu');
  }

  if (floatMenu && floatMenuToggle) {
    floatMenuToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      const isOpen = floatMenu.classList.toggle('open');
      floatMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      floatMenuToggle.setAttribute(
        'aria-label',
        isOpen ? 'Close quick contact menu' : 'Open quick contact menu'
      );
    });

    document.addEventListener('click', function (e) {
      if (floatMenu.classList.contains('open') && !floatMenu.contains(e.target)) {
        closeFloatMenu();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && floatMenu.classList.contains('open')) {
        closeFloatMenu();
        floatMenuToggle.focus();
      }
    });
  }

  /* =========================================================================
     4. MOBILE DRAWER MENU
     ========================================================================= */
  function openMobileNav() {
    mobileMenu.classList.add('open');
    mobileMenu.setAttribute('aria-hidden', 'false');
    mobileMenuBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeMobileNav() {
    mobileMenu.classList.remove('open');
    mobileMenu.setAttribute('aria-hidden', 'true');
    mobileMenuBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', function () {
      const isOpen = mobileMenu.classList.contains('open');
      if (isOpen) closeMobileNav();
      else openMobileNav();
    });

    if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', closeMobileNav);
    if (mobileMenuBackdrop) mobileMenuBackdrop.addEventListener('click', closeMobileNav);

    mobileNavLinks.forEach(function (link) {
      link.addEventListener('click', closeMobileNav);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileMenu.classList.contains('open')) {
        closeMobileNav();
      }
    });
  }

  /* =========================================================================
     5. ENQUIRY MODAL (ENROLL NOW POPUP)
     ========================================================================= */
  function openEnquiry() {
    if (enquiryModal) {
      enquiryModal.classList.add('active');
      enquiryModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeEnquiry() {
    if (enquiryModal) {
      enquiryModal.classList.remove('active');
      enquiryModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
  }

  openEnquiryButtons.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      closeMobileNav();
      openEnquiry();
    });
  });

  if (modalCloseBtn) {
    modalCloseBtn.addEventListener('click', closeEnquiry);
  }

  if (enquiryModal) {
    enquiryModal.addEventListener('click', function (e) {
      if (e.target === enquiryModal) closeEnquiry();
    });
  }

  /* =========================================================================
     6. PROGRAM DETAIL MODAL (SYLLABUS & ELIGIBILITY)
     ========================================================================= */
  const programDetails = {
    nda: {
      title: 'NDA (National Defence Academy)',
      sub: 'Join the Army, Navy & Air Force after 10+2',
      badge: 'UPSC ENTRANCE EXAMINATION',
      points: [
        'Paper I: Mathematics (300 Marks) - Comprehensive 11th & 12th syllabus coverage.',
        'Paper II: General Ability Test / GAT (600 Marks) - English, Physics, Chemistry, Indian History, Geography & Current Affairs.',
        'Daily OMR practice tests and negative marking elimination drills.',
        'Integrated SSB screening and physical fitness conditioning.'
      ]
    },
    cds: {
      title: 'CDS (Combined Defence Services)',
      sub: 'Become a Commissioned Officer (IMA, INA, AFA, OTA)',
      badge: 'GRADUATES & FINAL YEAR STUDENTS',
      points: [
        'In-depth coaching for English Comprehension, Elementary Mathematics, and General Knowledge.',
        'Dedicated OTA stream with double-paper focus (English + GK).',
        'Daily national security analysis, international relations, and constitutional law modules.',
        'One-on-one performance reviews and mistake log tracking.'
      ]
    },
    ssb: {
      title: 'SSB 5-Day Interview Training Wing',
      sub: 'Master the Two-Stage Board Evaluation & 15 OLQs',
      badge: 'PERSONALITY • INTELLIGENCE • LEADERSHIP',
      points: [
        'Stage 1: OIR (Officer Intelligence Rating) and PPDT screening with group discussion.',
        'Stage 2: Complete psychological battery (TAT, WAT, SRT, Self Description).',
        'GTO Ground Tasks: Progressive Group Task, Command Task, Snake Race, and Lecturette.',
        'Mock Personal Interviews simulating real board interviewing officers.'
      ]
    },
    afcat: {
      title: 'AFCAT (Air Force Common Admission Test)',
      sub: 'Fly High with the Indian Air Force',
      badge: 'FLYING & GROUND DUTY BRANCHES',
      points: [
        'Computer-Based Exam (CBT) training covering Verbal, Numerical, Reasoning, and Military Aptitude.',
        'Speed-maths shortcuts and spatial pattern recognition tricks.',
        'Comprehensive General Awareness and defence aviation history.',
        'AFSB Interview orientation upon clearing the cut-off.'
      ]
    }
  };

  function openProgramModal(programKey) {
    const data = programDetails[programKey] || programDetails.nda;
    if (!detailModalContent) return;

    detailModalContent.innerHTML = `
      <div class="modal-form-header">
        <span class="modal-badge">${data.badge}</span>
        <h3 class="modal-title">${data.title}</h3>
        <p class="modal-subtitle">${data.sub}</p>
      </div>
      <div style="margin: 20px 0;">
        <h4 style="font-size:1rem; font-weight:800; color:#FFFFFF; margin-bottom:12px;">Key Syllabus & Modules:</h4>
        <ul style="display:flex; flex-direction:column; gap:10px;">
          ${data.points.map(pt => `<li style="font-size:0.88rem; color:#CBDCEE; position:relative; padding-left:18px;"><span style="position:absolute; left:0; color:#FF6B00;">✓</span>${pt}</li>`).join('')}
        </ul>
      </div>
      <div style="margin-top:24px; padding-top:16px; border-top:1px solid rgba(203,220,238,0.2); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <span style="font-size:0.85rem; color:#E5F0FC; font-weight:700;">Batches commencing every Monday</span>
        <button type="button" class="btn btn-pill-enroll open-enquiry-from-detail">ENROLL NOW ↗</button>
      </div>
    `;

    const detailEnrollBtn = detailModalContent.querySelector('.open-enquiry-from-detail');
    if (detailEnrollBtn) {
      detailEnrollBtn.addEventListener('click', function () {
        closeProgramDetailModal();
        openEnquiry();
      });
    }

    if (programDetailModal) {
      programDetailModal.classList.add('active');
      programDetailModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }
  }

  function closeProgramDetailModal() {
    if (programDetailModal) {
      programDetailModal.classList.remove('active');
      programDetailModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }
  }

  programTriggers.forEach(function (card) {
    card.addEventListener('click', function () {
      const key = card.getAttribute('data-program') || 'nda';
      openProgramModal(key);
    });

    card.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        const key = card.getAttribute('data-program') || 'nda';
        openProgramModal(key);
      }
    });
  });

  if (detailModalCloseBtn) {
    detailModalCloseBtn.addEventListener('click', closeProgramDetailModal);
  }

  if (programDetailModal) {
    programDetailModal.addEventListener('click', function (e) {
      if (e.target === programDetailModal) closeProgramDetailModal();
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeEnquiry();
      closeProgramDetailModal();
    }
  });

  /* =========================================================================
     7. ENQUIRY FORM VALIDATION
     ========================================================================= */
  if (enquiryForm) {
    const nameInput = document.getElementById('fullName');
    const phoneInput = document.getElementById('phoneNumber');
    const emailInput = document.getElementById('emailAddress');
    const progSelect = document.getElementById('programSelect');

    function checkValid(field, cond) {
      const parent = field.closest('.form-group');
      if (!cond) {
        parent.classList.add('has-error');
        return false;
      } else {
        parent.classList.remove('has-error');
        return true;
      }
    }

    [nameInput, phoneInput, emailInput, progSelect].forEach(function (inp) {
      if (inp) {
        inp.addEventListener('input', function () {
          inp.closest('.form-group').classList.remove('has-error');
        });
      }
    });

    enquiryForm.addEventListener('submit', function (e) {
      e.preventDefault();

      let valid = true;
      if (!checkValid(nameInput, nameInput.value.trim().length >= 2)) valid = false;
      if (!checkValid(phoneInput, phoneInput.value.trim().replace(/\D/g, '').length === 10)) valid = false;
      if (!checkValid(emailInput, /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim()))) valid = false;
      if (!checkValid(progSelect, progSelect.value !== '')) valid = false;

      if (!valid) return;

      submitBtn.disabled = true;
      submitBtn.querySelector('.btn-text').textContent = 'SUBMITTING...';

      setTimeout(function () {
        submitBtn.disabled = false;
        submitBtn.querySelector('.btn-text').textContent = 'SUBMIT APPLICATION';
        enquiryForm.style.display = 'none';
        formSuccessMessage.removeAttribute('hidden');
      }, 600);
    });

    if (resetFormBtn) {
      resetFormBtn.addEventListener('click', function () {
        enquiryForm.reset();
        enquiryForm.style.display = 'flex';
        formSuccessMessage.setAttribute('hidden', '');
        nameInput.focus();
      });
    }
  }

  /* =========================================================================
     8. GSAP SCROLLTRIGGER ANIMATIONS
     ========================================================================= */
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined' && !prefersReducedMotion) {
    gsap.registerPlugin(ScrollTrigger);
    // Recalc triggers after heavy images/fonts load — prevents sections stuck at opacity 0
    window.addEventListener('load', function () { ScrollTrigger.refresh(); });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(function () { ScrollTrigger.refresh(); });
    }

    // NOTE: course cards intentionally have NO scroll-hide animation —
    // they must stay visible even if a trigger mis-fires (hover zoom + pill reveal handle the flair).

    // Hero entrance (container-level only — per-slide text animates via CSS .is-active)
    const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    heroTl.from('.site-header', { y: -30, opacity: 0, duration: 0.7 });
    if (document.querySelector('.hero-editorial-col')) {
      heroTl.from('.hero-editorial-col', { y: 30, opacity: 0, duration: 0.8 }, '-=0.3');
    }
    if (document.querySelector('.hero-slider-ui')) {
      heroTl.from('.hero-slider-ui', { y: 20, opacity: 0, duration: 0.6 }, '-=0.4');
    }
    if (document.querySelector('.hero-down-chevron')) {
      heroTl.from('.hero-down-chevron', { opacity: 0, duration: 0.6 }, '-=0.3');
    }
    if (document.querySelector('.page-hero-content')) {
      heroTl.from('.page-hero-content', { y: 25, opacity: 0, duration: 0.7 }, '-=0.3');
    }

    // Safety net: gsap.from() paints the "from" state (opacity 0) immediately
    // and only animates it back on the next ticker frames. If those frames
    // never come — background tab, occluded window, restored session — the
    // fixed header would be left invisible. Force the natural state after 3s.
    setTimeout(function () {
      const hdr = document.querySelector('.site-header');
      if (hdr && parseFloat(window.getComputedStyle(hdr).opacity) < 1) {
        hdr.style.opacity = '';
        hdr.style.transform = '';
      }
    }, 3000);

    // Wings Ribbon
    gsap.from('.wing-item', {
      scrollTrigger: { trigger: '.wings-ribbon-section', start: 'top 90%', once: true },
      y: 20,
      opacity: 0,
      stagger: 0.08,
      duration: 0.5,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // About section
    gsap.from('.about-content-col', {
      scrollTrigger: { trigger: '.about-section', start: 'top 80%', once: true },
      x: -30,
      opacity: 0,
      duration: 0.8,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
    gsap.from('.about-bg-img', {
      scrollTrigger: { trigger: '.about-section', start: 'top 80%', once: true },
      opacity: 0,
      duration: 1,
      ease: 'power2.out',
      clearProps: 'opacity'
    });
    gsap.from('.pillar-box', {
      scrollTrigger: { trigger: '.about-pillars-grid', start: 'top 85%', once: true },
      y: 24,
      opacity: 0,
      stagger: 0.1,
      duration: 0.6,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Courses cards — smooth entrance reveal once with clearProps
    gsap.set('.course-visual-card', { y: 36, opacity: 0 });
    ScrollTrigger.batch('.course-visual-card', {
      start: 'top 92%',
      once: true,
      onEnter: function (batch) {
        gsap.to(batch, { y: 0, opacity: 1, stagger: 0.08, duration: 0.7, ease: 'power3.out', overwrite: true, clearProps: 'transform,opacity' });
      }
    });

    // Facilities cards — smooth entrance reveal once with clearProps
    gsap.set('.facility-card', { y: 30, opacity: 0 });
    ScrollTrigger.batch('.facility-card', {
      start: 'top 92%',
      once: true,
      onEnter: function (batch) {
        gsap.to(batch, { y: 0, opacity: 1, stagger: 0.08, duration: 0.6, ease: 'power3.out', overwrite: true, clearProps: 'transform,opacity' });
      }
    });

    // Results section
    gsap.from('.student-card', {
      scrollTrigger: { trigger: '.students-grid', start: 'top 85%', once: true },
      y: 40,
      opacity: 0,
      stagger: 0.1,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Success stats section
    gsap.from('.success-copy', {
      scrollTrigger: { trigger: '.success-stats-section', start: 'top 80%', once: true },
      x: -30,
      opacity: 0,
      duration: 0.8,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
    gsap.from('.stat-card', {
      scrollTrigger: { trigger: '.success-stats-grid', start: 'top 85%', once: true },
      opacity: 0,
      stagger: 0.12,
      duration: 0.6,
      ease: 'power2.out',
      clearProps: 'opacity'
    });

    // Why choose us
    gsap.from('.why-top-copy > *', {
      scrollTrigger: { trigger: '.why-us-section', start: 'top 80%', once: true },
      y: 26,
      opacity: 0,
      stagger: 0.1,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
    gsap.from('.why-item', {
      scrollTrigger: { trigger: '.why-bottom-grid', start: 'top 85%', once: true },
      y: 34,
      opacity: 0,
      stagger: 0.1,
      duration: 0.6,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Testimonials — wrapper-only reveal; cards are positioned by the 3D carousel
    gsap.from('.testimonials-carousel', {
      scrollTrigger: { trigger: '.testimonials-section', start: 'top 85%', once: true },
      y: 30,
      opacity: 0,
      duration: 0.8,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Training process
    gsap.from('.process-step', {
      scrollTrigger: { trigger: '.process-steps', start: 'top 85%', once: true },
      y: 36,
      opacity: 0,
      stagger: 0.14,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Blog cards
    gsap.from('.blog-card', {
      scrollTrigger: { trigger: '.blog-cards-scroll', start: 'top 85%', once: true },
      y: 36,
      opacity: 0,
      stagger: 0.12,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Video reel cards (about page carousel)
    gsap.from('.vid-card', {
      scrollTrigger: { trigger: '.vid-cards-scroll', start: 'top 85%', once: true },
      y: 40,
      opacity: 0,
      stagger: 0.1,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });

    // Gallery Polaroids
    gsap.from('.stack-card', {
      scrollTrigger: { trigger: '.gallery-stack-col', start: 'top 85%', once: true },
      scale: 0.85,
      opacity: 0,
      stagger: 0.12,
      duration: 0.7,
      ease: 'power2.out',
      clearProps: 'transform,opacity'
    });
  }

  /* =========================================================================
     8b. COURSES CAROUSEL (arrow buttons + progress bar)
     ========================================================================= */
  const coursesTrack = document.querySelector('.courses-cards-scroll');
  const coursesPrev = document.getElementById('coursesPrev');
  const coursesNext = document.getElementById('coursesNext');
  const coursesBar = document.getElementById('coursesBar');
  if (coursesTrack) {
    function courseStep() {
      const card = coursesTrack.querySelector('.course-visual-card');
      return card ? card.getBoundingClientRect().width + 20 : 320;
    }
    let coursesBarTicking = false;
    function updateCoursesBar() {
      if (!coursesBar) return;
      const max = coursesTrack.scrollWidth - coursesTrack.clientWidth;
      coursesBar.style.width = (max > 0 ? (coursesTrack.scrollLeft / max) * 100 : 100) + '%';
      coursesBarTicking = false;
    }
    function requestCoursesBarUpdate() {
      if (!coursesBarTicking) {
        coursesBarTicking = true;
        window.requestAnimationFrame(updateCoursesBar);
      }
    }
    if (coursesPrev) {
      coursesPrev.addEventListener('click', function () {
        coursesTrack.scrollBy({ left: -courseStep(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
      });
    }
    if (coursesNext) {
      coursesNext.addEventListener('click', function () {
        coursesTrack.scrollBy({ left: courseStep(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
      });
    }
    coursesTrack.addEventListener('scroll', requestCoursesBarUpdate, { passive: true });
    window.addEventListener('resize', requestCoursesBarUpdate, { passive: true });
    updateCoursesBar();
  }

  /* =========================================================================
     7c. INFRA 3D SHOWCASE TILT (desktop hover only)
     ========================================================================= */
  {
    const campusScene = document.querySelector('.campus-scene');
    const infraCards = document.querySelectorAll('.facility-cards .facility-card');
    const fineHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (campusScene && fineHover) {
      let mouseX = 0, mouseY = 0, tiltTicking = false;
      let sceneRect = null;

      function updateTilt() {
        if (!sceneRect) return;
        const x = (mouseX - sceneRect.left) / sceneRect.width - 0.5;
        const y = (mouseY - sceneRect.top) / sceneRect.height - 0.5;
        campusScene.style.transform = 'rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 5) + 'deg)';
        tiltTicking = false;
      }

      campusScene.addEventListener('mouseenter', function () {
        sceneRect = campusScene.getBoundingClientRect();
      });

      campusScene.addEventListener('mousemove', function (event) {
        mouseX = event.clientX;
        mouseY = event.clientY;
        if (!tiltTicking) {
          tiltTicking = true;
          window.requestAnimationFrame(updateTilt);
        }
      });
      campusScene.addEventListener('mouseleave', function () {
        sceneRect = null;
        campusScene.style.transform = '';
      });
    }
    infraCards.forEach(function (card) {
      card.addEventListener('mouseenter', function () {
        card.style.filter = 'brightness(1.15)';
      });
      card.addEventListener('mouseleave', function () {
        card.style.filter = '';
      });
    });
  }

    /* =========================================================================
       8c. BLOG CAROUSEL (infinite loop + arrows + progress bar)
       ========================================================================= */
    const blogTrack = document.querySelector('.blog-cards-scroll');
    const blogPrev = document.getElementById('blogPrev');
    const blogNext = document.getElementById('blogNext');
    const blogBar = document.getElementById('blogBar');
    if (blogTrack) {
      const blogOriginals = Array.prototype.slice.call(blogTrack.children);

      blogOriginals.forEach(function (card) {
        const clone = card.cloneNode(true);
        clone.removeAttribute('style');
        clone.setAttribute('aria-hidden', 'true');
        clone.setAttribute('data-clone', 'true');
        clone.querySelectorAll('a').forEach(function (link) {
          link.setAttribute('tabindex', '-1');
        });
        blogTrack.appendChild(clone);
      });

      let blogLoopWidth = 0;

      function measureBlogLoop() {
        const children = blogTrack.children;
        if (children.length > blogOriginals.length) {
          blogLoopWidth = children[blogOriginals.length].offsetLeft - children[0].offsetLeft;
        }
      }

      function blogStep() {
        const card = blogTrack.querySelector('.blog-card');
        return card ? card.getBoundingClientRect().width + 20 : 320;
      }

      function blogAtEnd() {
        return blogTrack.scrollLeft + blogTrack.clientWidth >= blogTrack.scrollWidth - 4;
      }

      function moveBlog(dir) {
        measureBlogLoop();
        const behavior = prefersReducedMotion ? 'auto' : 'smooth';
        if (dir > 0) {
          if (blogLoopWidth > 0 && (blogTrack.scrollLeft >= blogLoopWidth - 1 || blogAtEnd())) {
            blogTrack.scrollTo({ left: blogTrack.scrollLeft - blogLoopWidth, behavior: 'auto' });
          }
          blogTrack.scrollBy({ left: blogStep(), behavior: behavior });
        } else {
          if (blogLoopWidth > 0 && blogTrack.scrollLeft <= 8) {
            blogTrack.scrollTo({ left: blogTrack.scrollLeft + blogLoopWidth, behavior: 'auto' });
          }
          blogTrack.scrollBy({ left: -blogStep(), behavior: behavior });
        }
      }

      let blogBarTicking = false;
      function updateBlogBar() {
        if (!blogBar) return;
        const max = blogTrack.scrollWidth - blogTrack.clientWidth;
        blogBar.style.width = (max > 0 ? (blogTrack.scrollLeft / max) * 100 : 100) + '%';
        blogBarTicking = false;
      }

      function requestBlogBarUpdate() {
        if (!blogBarTicking) {
          blogBarTicking = true;
          window.requestAnimationFrame(updateBlogBar);
        }
      }

      if (blogPrev) {
        blogPrev.addEventListener('click', function () {
          moveBlog(-1);
        });
      }
      if (blogNext) {
        blogNext.addEventListener('click', function () {
          moveBlog(1);
        });
      }
      blogTrack.addEventListener('scroll', requestBlogBarUpdate, { passive: true });
      window.addEventListener('resize', function () {
        requestBlogBarUpdate();
        measureBlogLoop();
      }, { passive: true });
      updateBlogBar();
    }

    /* =========================================================================
       8d. VIDEO REEL CAROUSEL (about page — arrows + progress + play/pause)
       ========================================================================= */
    const vidTrack = document.getElementById('vidTrack');
    const vidPrev = document.getElementById('vidPrev');
    const vidNext = document.getElementById('vidNext');
    const vidBar = document.getElementById('vidBar');
    if (vidTrack) {
      function vidStep() {
        const card = vidTrack.querySelector('.vid-card');
        return card ? card.getBoundingClientRect().width + 20 : 300;
      }

      if (vidPrev) {
        vidPrev.addEventListener('click', function () {
          vidTrack.scrollBy({ left: -vidStep(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
      }
      if (vidNext) {
        vidNext.addEventListener('click', function () {
          vidTrack.scrollBy({ left: vidStep(), behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
      }

      let vidBarTicking = false;
      function updateVidBar() {
        if (!vidBar) return;
        const max = vidTrack.scrollWidth - vidTrack.clientWidth;
        vidBar.style.width = (max > 0 ? (vidTrack.scrollLeft / max) * 100 : 100) + '%';
        vidBarTicking = false;
      }
      function requestVidBarUpdate() {
        if (!vidBarTicking) {
          vidBarTicking = true;
          window.requestAnimationFrame(updateVidBar);
        }
      }
      vidTrack.addEventListener('scroll', requestVidBarUpdate, { passive: true });
      window.addEventListener('resize', requestVidBarUpdate, { passive: true });
      updateVidBar();

      /* Play / pause — only one reel plays at a time */
      const vidCards = Array.prototype.slice.call(vidTrack.querySelectorAll('.vid-card'));

      function pauseAllReels(exceptCard) {
        vidCards.forEach(function (card) {
          if (card === exceptCard) return;
          const v = card.querySelector('video');
          if (v && !v.paused) v.pause();
          card.classList.remove('is-playing');
        });
      }

      vidCards.forEach(function (card) {
        const video = card.querySelector('video');
        const btn = card.querySelector('.vid-play');
        if (!video || !btn) return;

        btn.addEventListener('click', function () {
          if (video.paused) {
            pauseAllReels(card);
            video.muted = false;
            const playPromise = video.play();
            if (playPromise && typeof playPromise.catch === 'function') {
              playPromise.catch(function () {
                /* sound autoplay blocked — retry muted */
                video.muted = true;
                video.play().catch(function () {});
              });
            }
            card.classList.add('is-playing');
            btn.setAttribute('aria-label', btn.getAttribute('aria-label').replace('Play', 'Pause'));
          } else {
            video.pause();
            card.classList.remove('is-playing');
            btn.setAttribute('aria-label', btn.getAttribute('aria-label').replace('Pause', 'Play'));
          }
        });

        video.addEventListener('ended', function () {
          card.classList.remove('is-playing');
          btn.setAttribute('aria-label', btn.getAttribute('aria-label').replace('Pause', 'Play'));
        });

        /* Pause the reel automatically when it scrolls fully out of view */
        if ('IntersectionObserver' in window) {
          const vidObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
              if (!entry.isIntersecting && entry.intersectionRatio === 0) {
                const v = entry.target.querySelector('video');
                if (v && !v.paused) {
                  v.pause();
                  entry.target.classList.remove('is-playing');
                }
              }
            });
          }, { threshold: 0 });
          vidObserver.observe(card);
        }
      });
    }

    /* =========================================================================
      10. IN-PAGE SMOOTH SCROLLING
      ========================================================================= */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#' || targetId === '') return;

      const el = document.querySelector(targetId);
      if (el) {
        e.preventDefault();
        const headerOffset = 90;
        const elPos = el.getBoundingClientRect().top;
        const offsetPos = elPos + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPos,
          behavior: prefersReducedMotion ? 'auto' : 'smooth'
        });
      }
    });
  });
})();

/* =========================================================================
   11. MOBILE BOTTOM NAVIGATION (active state + scroll spy)
   ========================================================================= */
(function () {
  'use strict';

  var nav = document.getElementById('mobileBottomNav');
  if (!nav) return;

  var items = Array.prototype.slice.call(nav.querySelectorAll('.mbn-item'));
  var order = ['hero', 'about', 'courses', 'results', 'contact'];
  var sections = {};

  order.forEach(function (id) {
    var el = document.getElementById(id);
    if (el) sections[id] = el;
  });

  var current = null;

  function setActive(id) {
    if (id === current) return;
    current = id;
    items.forEach(function (item) {
      var on = item.getAttribute('data-section') === id;
      item.classList.toggle('is-active', on);
      if (on) {
        item.setAttribute('aria-current', 'location');
      } else {
        item.removeAttribute('aria-current');
      }
    });
  }

  items.forEach(function (item) {
    item.addEventListener('click', function () {
      setActive(item.getAttribute('data-section'));
    });
  });

  var ticking = false;
  var cachedTops = {};

  function recalcTops() {
    if (window.innerWidth > 767) return;
    var scrollY = window.pageYOffset || document.documentElement.scrollTop;
    order.forEach(function (id) {
      var el = sections[id];
      if (el) {
        cachedTops[id] = el.getBoundingClientRect().top + scrollY;
      }
    });
  }

  function update() {
    ticking = false;
    // On desktop (>767px), mobile bottom nav is display: none. Skip completely.
    if (window.innerWidth > 767) return;

    var probe = (window.pageYOffset || document.documentElement.scrollTop) + window.innerHeight * 0.45;
    var winner = 'hero';
    order.forEach(function (id) {
      if (cachedTops[id] !== undefined && cachedTops[id] <= probe) {
        winner = id;
      }
    });
    setActive(winner);
  }

  function requestUpdate() {
    if (window.innerWidth > 767) return;
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(update);
  }

  var resizeTimer = null;
  function onWindowResize() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      recalcTops();
      requestUpdate();
    }, 150);
  }

  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', onWindowResize, { passive: true });
  window.addEventListener('orientationchange', onWindowResize, { passive: true });
  window.addEventListener('load', function () {
    recalcTops();
    requestUpdate();
  });
  recalcTops();
  update();
})();

/* =========================================================================
   11b. PERFORMANCE: OFF-SCREEN OBSERVER & VIDEO MANAGEMENT
   ========================================================================= */
(function () {
  'use strict';

  // Pause campus 3D float keyframe animations when off-screen
  var campusSection = document.getElementById('facilities');
  if (campusSection && 'IntersectionObserver' in window) {
    var animObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        campusSection.classList.toggle('campus-paused', !entry.isIntersecting);
      });
    }, { rootMargin: '120px 0px' });
    animObserver.observe(campusSection);
  }

  // Manage fixed flag video: pause when backgrounded or reduced motion
  var flagVideo = document.querySelector('.flag-video-fixed video');
  if (flagVideo) {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) {
      flagVideo.pause();
    }
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        flagVideo.pause();
      } else if (!reduced) {
        flagVideo.play().catch(function () {});
      }
    });
  }
})();

/* =========================================================================
   12. TESTIMONIALS 3D COVERFLOW CAROUSEL (center focus + side peeks + dots)
   ========================================================================= */
(function () {
  'use strict';

  var track = document.getElementById('testimonialsTrack');
  if (!track) return;

  var prevBtn = document.getElementById('testimonialsPrev');
  var nextBtn = document.getElementById('testimonialsNext');
  var dotsWrap = document.getElementById('testimonialsDots');
  var cards = Array.prototype.slice.call(track.querySelectorAll('.testimonial-card'));
  var count = cards.length;
  if (!count) return;

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var index = 0;
  var timer = null;
  var dots = [];

  if (dotsWrap) {
    cards.forEach(function (_, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'testimonials-dot';
      dot.setAttribute('role', 'tab');
      dot.setAttribute('aria-label', 'Show testimonial ' + (i + 1));
      dot.addEventListener('click', function () { goTo(i); });
      dotsWrap.appendChild(dot);
      dots.push(dot);
    });
  }

  function syncHeight() {
    var active = cards[index];
    if (active && active.offsetHeight) {
      var nextH = (active.offsetHeight + 56) + 'px';
      if (track.style.height !== nextH) {
        track.style.height = nextH;
      }
    }
  }

  function render() {
    cards.forEach(function (card, i) {
      var diff = (i - index + count) % count;
      card.classList.toggle('is-active', diff === 0);
      card.classList.toggle('is-next', diff === 1);
      card.classList.toggle('is-prev', diff === count - 1);
      if (diff === 0) {
        card.removeAttribute('aria-hidden');
      } else {
        card.setAttribute('aria-hidden', 'true');
      }
    });

    dots.forEach(function (dot, i) {
      dot.classList.toggle('is-active', i === index);
      dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
    });

    syncHeight();
  }

  function goTo(i) {
    index = ((i % count) + count) % count;
    render();
  }

  function move(dir) {
    goTo(index + dir);
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', function () { move(-1); });
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', function () { move(1); });
  }

  cards.forEach(function (card) {
    card.addEventListener('click', function () {
      if (card.classList.contains('is-prev')) {
        move(-1);
      } else if (card.classList.contains('is-next')) {
        move(1);
      }
    });
  });

  var startX = 0;
  var startY = 0;
  var swiping = false;

  track.addEventListener('touchstart', function (e) {
    if (!e.touches.length) return;
    startX = e.touches[0].clientX;
    startY = e.touches[0].clientY;
    swiping = true;
    stopAuto();
  }, { passive: true });

  track.addEventListener('touchend', function (e) {
    if (!swiping) return;
    swiping = false;
    var touch = e.changedTouches[0];
    var dx = touch.clientX - startX;
    var dy = touch.clientY - startY;
    if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
      move(dx < 0 ? 1 : -1);
    }
    startAuto();
  }, { passive: true });

  function startAuto() {
    if (reduced || timer) return;
    timer = window.setInterval(function () {
      move(1);
    }, 5000);
  }

  function stopAuto() {
    if (timer) {
      window.clearInterval(timer);
      timer = null;
    }
  }

  track.addEventListener('pointerenter', stopAuto);
  track.addEventListener('pointerleave', startAuto);
  track.addEventListener('focusin', stopAuto);
  track.addEventListener('focusout', startAuto);

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      stopAuto();
    } else {
      startAuto();
    }
  });

  window.addEventListener('resize', syncHeight);
  window.addEventListener('load', syncHeight);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(syncHeight);
  }

  render();
  startAuto();
})();

/* =========================================================================
   13. FAQ ACCORDION INTERACTION
   ========================================================================= */
(function () {
  'use strict';
  const faqQuestions = document.querySelectorAll('.faq-question');
  faqQuestions.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const parent = btn.closest('.faq-item');
      if (!parent) return;
      const isOpen = parent.classList.contains('active');
      // Optional: close other open items in the same container
      const container = parent.closest('.faq-container') || document;
      container.querySelectorAll('.faq-item.active').forEach(function (item) {
        if (item !== parent) {
          item.classList.remove('active');
          const q = item.querySelector('.faq-question');
          if (q) q.setAttribute('aria-expanded', 'false');
        }
      });
      parent.classList.toggle('active', !isOpen);
      btn.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
    });
  });
})();

/* =========================================================================
   14. FILTER TABS (FOR GALLERY & COURSES)
   ========================================================================= */
(function () {
  'use strict';
  const filterButtons = document.querySelectorAll('.filter-tab-btn');
  const filterItems = document.querySelectorAll('[data-category]');

  if (filterButtons.length && filterItems.length) {
    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        const filterVal = btn.getAttribute('data-filter') || 'all';
        filterButtons.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        filterItems.forEach(function (item) {
          const itemCat = item.getAttribute('data-category');
          if (filterVal === 'all' || itemCat === filterVal || (itemCat && itemCat.includes(filterVal))) {
            item.style.display = '';
            item.classList.remove('is-hidden');
          } else {
            item.style.display = 'none';
            item.classList.add('is-hidden');
          }
        });
      });
    });
  }
})();

/* =========================================================================
   15. LIGHTBOX MODAL FOR GALLERY
   ========================================================================= */
(function () {
  'use strict';
  const galleryItems = document.querySelectorAll('.gallery-grid-item[data-lightbox]');
  const lightboxModal = document.getElementById('galleryLightboxModal');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxClose = document.getElementById('lightboxClose');

  if (lightboxModal && galleryItems.length) {
    function openLightbox(src, alt, caption) {
      if (lightboxImg) {
        lightboxImg.src = src;
        lightboxImg.alt = alt || 'DDI Gallery';
      }
      if (lightboxCaption) lightboxCaption.textContent = caption || alt || '';
      lightboxModal.classList.add('active');
      lightboxModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
      lightboxModal.classList.remove('active');
      lightboxModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (lightboxImg) lightboxImg.src = '';
    }

    galleryItems.forEach(function (item) {
      item.addEventListener('click', function (e) {
        e.preventDefault();
        const img = item.querySelector('img');
        const src = item.getAttribute('data-full') || (img ? img.src : '');
        const caption = item.getAttribute('data-caption') || (img ? img.alt : '');
        if (src) openLightbox(src, img ? img.alt : '', caption);
      });
    });

    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    lightboxModal.addEventListener('click', function (e) {
      if (e.target === lightboxModal) closeLightbox();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightboxModal.classList.contains('active')) closeLightbox();
    });
  }
})();

