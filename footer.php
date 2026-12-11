<?php
/**
 * ===========================================================================
 *  SHARED FOOTER  (Dehradun Defence Institute)
 * ---------------------------------------------------------------------------
 *  Call at the very bottom of every page, after the page's own content:
 *
 *      <?php include 'footer.php'; ?>
 *
 *  Includes: site footer, enquiry & program modals, float action menu,
 *  back-to-top button, mobile bottom navigation and the main scripts.
 *  (header.php must be included first — it defines $page / $mbnActive)
 * ===========================================================================
 */
$page      = $page      ?? 'index';
$mbnActive = $mbnActive ?? '';
?>
    <!-- =========================================================================
       FOOTER (shared include: footer.php)
       ========================================================================= -->
    <footer class="site-footer" role="contentinfo">
        <!-- Top Tiranga Gradient Trim -->
        <div class="footer-tiranga-strip" aria-hidden="true"></div>

        <!-- Main Footer Grid Content -->
        <div class="footer-main-area">
            <div class="container">
                <div class="footer-grid-layout">

                    <!-- Col 1: Brand & Philosophy -->
                    <div class="footer-col footer-col-brand">
                        <a href="<?= $page === 'index' ? '#hero' : 'index.php' ?>" class="footer-brand-link" aria-label="Dehradun Defence Institute Home">
                            <div class="footer-logo-wrap">
                                <img src="logo.png" alt="Dehradun Defence Institute Crest" class="footer-logo-img" loading="lazy" decoding="async">
                            </div>
                        </a>
                        <p class="footer-brand-tagline">
                            Northern India’s premier defence coaching institute dedicated to transforming ambitious youth into commissioned officers of the Indian Armed Forces with unyielding discipline and academic excellence.
                        </p>

                        <div class="footer-accreditation-badge">
                            <span class="badge-icon">🎖️</span>
                            <div class="badge-text">
                                <strong>GOVT. REGD. DEFENCE ACADEMY</strong>
                                <small>Est. 2014 &bull; Dehradun Valley</small>
                            </div>
                        </div>

                        <!-- Social Media Hub -->
                        <div class="footer-social-hub">
                            <span class="social-hub-label">Connect With Us:</span>
                            <div class="social-pills-row">
                                <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="Facebook">
                                    <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                </a>
                                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="Instagram">
                                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                </a>
                                <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="YouTube">
                                    <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#002B5C"/></svg>
                                </a>
                                <a href="https://t.me" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="Telegram Community">
                                    <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.8 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.65-.35-1.01.22-1.59.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.19-.08-.05-.19-.02-.27 0-.12.03-1.97 1.25-5.56 3.68-.53.36-1 .54-1.43.53-.47-.01-1.37-.26-2.04-.48-.82-.27-1.47-.42-1.42-.88.03-.24.38-.49 1.05-.75 4.12-1.79 6.87-2.98 8.26-3.56 3.93-1.63 4.74-1.92 5.27-1.93.12 0 .38.03.55.17.14.12.18.28.2.4.01.07.02.21.01.35z"/></svg>
                                </a>
                                <a href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer" class="social-pill-btn" aria-label="WhatsApp Helpline">
                                    <svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm5.78 14.07c-.24.68-1.2 1.26-1.68 1.3-.47.04-.97.1-3.23-.78-2.68-1.04-4.38-3.79-4.52-3.97-.13-.19-1.09-1.45-1.09-2.77 0-1.32.69-1.97.94-2.23.25-.26.54-.33.72-.33.18 0 .36 0 .52.01.17.01.39-.06.61.47.23.55.78 1.9.85 2.04.07.14.12.3.02.49-.09.19-.14.3-.28.47-.14.16-.3.37-.43.49-.14.14-.29.29-.12.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.41.29.14.46.12.63-.07.17-.19.74-.86.94-1.16.2-.29.4-.24.67-.14.28.1 1.76.83 2.06.98.3.15.5.22.58.35.07.13.07.75-.17 1.43z"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Col 2: Defence Wings & Courses -->
                    <div class="footer-col">
                        <h4 class="footer-col-title">
                            <span class="col-title-bar"></span> Defence Courses
                        </h4>
                        <ul class="footer-links-list">
                            <li><a href="nda.php"><span class="link-bullet">›</span> NDA Written + SSB (11th/12th)</a></li>
                            <li><a href="cds.php"><span class="link-bullet">›</span> CDS (IMA / INA / AFA / OTA)</a></li>
                            <li><a href="ssb.php"><span class="link-bullet">›</span> SSB 5-Day Comprehensive Interview</a></li>
                            <li><a href="afcat.php"><span class="link-bullet">›</span> AFCAT (Flying & Ground Duty)</a></li>
                            <li><a href="direct-entry.php#army"><span class="link-bullet">›</span> Indian Army Officer Entries</a></li>
                            <li><a href="direct-entry.php#navy"><span class="link-bullet">›</span> Indian Navy INET & Executive</a></li>
                            <li><a href="courses.php#capf"><span class="link-bullet">›</span> CAPF (AC) & Territorial Army</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Quick Links & Cadet Life -->
                    <div class="footer-col">
                        <h4 class="footer-col-title">
                            <span class="col-title-bar"></span> Cadet Life & Campus
                        </h4>
                        <ul class="footer-links-list">
                            <li><a href="about.php"><span class="link-bullet">›</span> About Our Institute</a></li>
                            <li><a href="facilities.php#gto"><span class="link-bullet">›</span> GTO Ground & Obstacle Course</a></li>
                            <li><a href="facilities.php#hostel"><span class="link-bullet">›</span> On-Campus Hostel & Mess</a></li>
                            <li><a href="results.php"><span class="link-bullet">›</span> Hall of Fame & Selections</a></li>
                            <li><a href="gallery.php"><span class="link-bullet">›</span> Photo & Drill Moments</a></li>
                            <li><a href="admissions.php#scholarship"><span class="link-bullet">›</span> Scholarship & Entrance Test</a></li>
                            <li><a href="admissions.php"><span class="link-bullet">›</span> Download Prospectus 2026</a></li>
                        </ul>
                    </div>

                    <!-- Col 4: Campus Contact & Helpdesk -->
                    <div class="footer-col footer-col-contact">
                        <h4 class="footer-col-title">
                            <span class="col-title-bar"></span> Campus & Admissions
                        </h4>

                        <div class="footer-contact-items">
                            <div class="contact-item-row">
                                <span class="item-icon">📍</span>
                                <div class="item-details">
                                    <span class="item-title">Campus Headquarters:</span>
                                    <span class="item-val">Defence Colony, Nawada Rd, Kuthla, Nawada, Dehradun, Uttarakhand – 248005</span>
                                </div>
                            </div>

                            <div class="contact-item-row">
                                <span class="item-icon">📞</span>
                                <div class="item-details">
                                    <span class="item-title">Admissions Hotline:</span>
                                    <a href="tel:+919876543210" class="item-link phone-link">+91 98765 43210</a>
                                    <span class="toll-free">Toll-Free: 1800-DEFENCE</span>
                                </div>
                            </div>

                            <div class="contact-item-row">
                                <span class="item-icon">✉️</span>
                                <div class="item-details">
                                    <span class="item-title">Email Enquiries:</span>
                                    <a href="mailto:admissions@ddi-dehradun.com" class="item-link">admissions@ddi-dehradun.com</a>
                                </div>
                            </div>

                            <div class="contact-item-row">
                                <span class="item-icon">⏰</span>
                                <div class="item-details">
                                    <span class="item-title">Counseling Hours:</span>
                                    <span class="item-val">Mon &ndash; Sat: 08:00 AM &ndash; 07:30 PM (IST)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Action Button in Footer -->
                        <button type="button" class="btn btn-footer-cta open-enquiry-modal">
                            <span>BOOK COUNSELING SESSION</span>
                            <span class="btn-arrow" aria-hidden="true">↗</span>
                        </button>

                    </div>

                </div>

                <!-- Middle Trust Badges Strip -->
                <div class="footer-trust-strip">
                    <div class="trust-item">
                        <span class="trust-icon">🛡️</span>
                        <div class="trust-text">
                            <strong>OFFICER-LED MENTORSHIP</strong>
                            <span>Retd. Brigadiers & Col. Staff</span>
                        </div>
                    </div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">
                        <span class="trust-icon">🏔️</span>
                        <div class="trust-text">
                            <strong>DEHRADUN VALLEY CAMPUS</strong>
                            <span>Ideal High-Altitude Defence Ambience</span>
                        </div>
                    </div>
                    <div class="trust-divider"></div>
                    <div class="trust-item">
                        <span class="trust-icon">🎯</span>
                        <div class="trust-text">
                            <strong>12+ YEARS OF EXCELLENCE</strong>
                            <span>5,000+ Selections Nationwide</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bottom Copyright & Legal Sub-Footer -->
        <div class="footer-bottom-bar">
            <div class="container">
                <div class="footer-bottom-flex">

                    <div class="footer-copyright-text">
                        &copy; <span id="currentYear">2026</span> <strong>Dehradun Defence Institute</strong>. All Rights Reserved.
                    </div>

                    <div class="footer-legal-links">
                        <a href="privacy-policy.php">Privacy Policy</a>
                        <span class="dot-sep">&bull;</span>
                        <a href="terms.php">Terms of Admission</a>
                        <span class="dot-sep">&bull;</span>
                        <a href="terms.php#code-of-conduct">Cadet Code of Conduct</a>
                        <span class="dot-sep">&bull;</span>
                        <a href="contact.php">Sitemap</a>
                    </div>

                    <div class="footer-tribute-text">
                        <span>Jai Hind! Serving the Nation with Pride 🇮🇳</span>
                    </div>

                </div>
            </div>
        </div>
    </footer>

    <!-- =========================================================================
       ADMISSIONS ENQUIRY POPUP MODAL
       ========================================================================= -->
    <div class="modal-backdrop" id="enquiryModal" aria-hidden="true">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="enquiryModalTitle">
            <button class="modal-close-btn" id="modalCloseBtn" aria-label="Close dialog">&times;</button>

            <div class="modal-body">
                <div class="modal-form-header">
                    <span class="modal-badge">ADMISSIONS OPEN 2026–27</span>
                    <h3 class="modal-title" id="enquiryModalTitle">Enroll in Dehradun Defence Institute</h3>
                    <p class="modal-subtitle">Fill in your details below and an academic counsellor will reach out with course details and batch dates.</p>
                </div>

                <form id="enquiryForm" class="enquiry-form" novalidate>
                    <div class="form-group">
                        <label for="fullName" class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" id="fullName" name="fullName" class="form-input" placeholder="e.g. Vikramaditya Sharma" required minlength="2" autocomplete="name">
                        <span class="form-error" id="nameError">Please enter your full name.</span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phoneNumber" class="form-label">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="phoneNumber" name="phoneNumber" class="form-input" placeholder="10-digit mobile number" required pattern="[0-9]{10}" inputmode="numeric" autocomplete="tel">
                            <span class="form-error" id="phoneError">Please enter a valid 10-digit number.</span>
                        </div>

                        <div class="form-group">
                            <label for="emailAddress" class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" id="emailAddress" name="emailAddress" class="form-input" placeholder="cadet@example.com" required autocomplete="email">
                            <span class="form-error" id="emailError">Please enter a valid email address.</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="programSelect" class="form-label">Target Examination Course <span class="required">*</span></label>
                            <select id="programSelect" name="program" class="form-select" required>
                                <option value="" disabled selected>Select Course</option>
                                <option value="NDA">NDA (National Defence Academy)</option>
                                <option value="CDS">CDS (Combined Defence Services)</option>
                                <option value="SSB">SSB 5-Day Interview Training</option>
                                <option value="AFCAT">AFCAT (Air Force Common Admission)</option>
                                <option value="ARMY">Indian Army Officer Entry</option>
                                <option value="NAVY">Indian Navy Officer Entry</option>
                                <option value="AIRFORCE">Indian Air Force Officer Entry</option>
                            </select>
                            <span class="form-error" id="programError">Please select a course.</span>
                        </div>

                        <div class="form-group">
                            <label for="targetYear" class="form-label">Target Cycle</label>
                            <select id="targetYear" name="targetYear" class="form-select">
                                <option value="2026-I">2026 – Cycle I (April / May)</option>
                                <option value="2026-II">2026 – Cycle II (Sept / Oct)</option>
                                <option value="2027">2027 Foundation Batch</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="enquiryMessage" class="form-label">Message / Queries (Optional)</label>
                        <textarea id="enquiryMessage" name="message" class="form-textarea" rows="3" placeholder="Tell us your qualification or hostel requirements..."></textarea>
                    </div>

                    <div class="form-submit-wrap">
                        <button type="submit" class="btn btn-pill-cta btn-block" id="submitBtn">
                            <span class="btn-text">SUBMIT APPLICATION</span>
                        </button>
                    </div>
                </form>

                <!-- Success Banner -->
                <div class="form-success-state" id="formSuccessMessage" hidden>
                    <div class="success-icon-box" aria-hidden="true">✓</div>
                    <h4 class="success-title">Enquiry Successfully Recorded</h4>
                    <p class="success-desc">
                        Thank you for contacting Dehradun Defence Institute. Our admissions cell will contact you shortly with batch schedules and fee details.
                    </p>
                    <button type="button" class="btn btn-outline-pill btn-sm" id="resetFormBtn">Submit Another Query</button>
                </div>

            </div>
        </div>
    </div>

    <!-- =========================================================================
       PROGRAM DETAIL MODAL (SYLLABUS & ELIGIBILITY DETAILS)
       ========================================================================= -->
    <div class="modal-backdrop" id="programDetailModal" aria-hidden="true">
        <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
            <button class="modal-close-btn" id="detailModalCloseBtn" aria-label="Close dialog">&times;</button>
            <div class="modal-body" id="detailModalContent">
                <!-- Dynamically injected program details -->
            </div>
        </div>
    </div>

    <!-- Float Action Menu (Indian Flag Toggle) -->
    <div class="main-flat-icon">
        <div class="float-menu" id="floatMenu">
            <div class="float-menu-items">
                <a href="https://wa.me/919876543210" target="_blank" rel="noopener noreferrer" class="float-menu-item float-menu-whatsapp" aria-label="Chat on WhatsApp" title="WhatsApp">
                    <span class="float-menu-label">WhatsApp</span>
                    <span class="float-menu-icon-box">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                    </span>
                </a>
                <a href="tel:+919876543210" class="float-menu-item float-menu-call" aria-label="Call us now" title="Call Now">
                    <span class="float-menu-label">Call Now</span>
                    <span class="float-menu-icon-box">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 16.92z"/>
                        </svg>
                    </span>
                </a>
            </div>
            <button class="float-menu-toggle" id="floatMenuToggle" aria-label="Open quick contact menu" aria-expanded="false" title="Quick Contact">
                <span class="float-menu-flag" aria-hidden="true">
                    <svg viewBox="0 0 32 32" width="42" height="42">
                        <rect width="32" height="10.67" fill="#FF9933"/>
                        <rect y="10.67" width="32" height="10.66" fill="#FFFFFF"/>
                        <rect y="21.33" width="32" height="10.67" fill="#138808"/>
                        <circle cx="16" cy="16" r="4.2" fill="none" stroke="#000080" stroke-width="1"/>
                        <circle cx="16" cy="16" r="0.9" fill="#000080"/>
                        <g stroke="#000080" stroke-width="0.55">
                            <line x1="16" y1="11.8" x2="16" y2="20.2"/>
                            <line x1="11.8" y1="16" x2="20.2" y2="16"/>
                            <line x1="13.03" y1="13.03" x2="18.97" y2="18.97"/>
                            <line x1="18.97" y1="13.03" x2="13.03" y2="18.97"/>
                            <line x1="13.9" y1="12.15" x2="18.1" y2="19.85"/>
                            <line x1="12.15" y1="13.9" x2="19.85" y2="18.1"/>
                            <line x1="18.1" y1="12.15" x2="13.9" y2="19.85"/>
                            <line x1="19.85" y1="13.9" x2="12.15" y2="18.1"/>
                        </g>
                    </svg>
                </span>
            </button>
        </div>

        <!-- Back to Top Button -->
        <button class="back-to-top" id="backToTop" aria-label="Back to top" title="Back to top">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 15l-6-6-6 6"/>
            </svg>
        </button>

    </div>

    <!-- =====================================================================
         MOBILE APP-STYLE BOTTOM NAVIGATION (visible only <=767px)
         ===================================================================== -->
    <nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile quick navigation">
        <a href="about.php" class="mbn-item<?= $mbnActive === 'about' ? ' is-active' : '' ?>" data-section="about">
            <span class="mbn-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c1.3-3.9 4.3-6 8-6s6.7 2.1 8 6"/>
                </svg>
            </span>
            <span class="mbn-label">About</span>
        </a>
        <a href="courses.php" class="mbn-item<?= $mbnActive === 'courses' ? ' is-active' : '' ?>" data-section="courses">
            <span class="mbn-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 9 12 4 2 9l10 5 10-5Z"/>
                    <path d="M6 11.5V17c0 1.7 2.7 3 6 3s6-1.3 6-3v-5.5"/>
                    <path d="M22 9v5"/>
                </svg>
            </span>
            <span class="mbn-label">Courses</span>
        </a>
        <a href="index.php" class="mbn-item mbn-home<?= $mbnActive === 'home' ? ' is-active' : '' ?>" data-section="hero" aria-label="Home">
            <span class="mbn-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3.5 10.5 12 3l8.5 7.5"/>
                    <path d="M5.5 9.5V21h13V9.5"/>
                    <path d="M10 21v-5.5h4V21"/>
                </svg>
            </span>
            <span class="mbn-label">Home</span>
        </a>
        <a href="results.php" class="mbn-item<?= $mbnActive === 'results' ? ' is-active' : '' ?>" data-section="results">
            <span class="mbn-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/>
                    <path d="M8 5H5a3 3 0 0 0 3.2 3.6"/>
                    <path d="M16 5h3a3 3 0 0 1-3.2 3.6"/>
                    <path d="M12 13v4"/>
                    <path d="M9 21h6"/>
                </svg>
            </span>
            <span class="mbn-label">Results</span>
        </a>
        <a href="contact.php" class="mbn-item<?= $mbnActive === 'contact' ? ' is-active' : '' ?>" data-section="contact">
            <span class="mbn-icon-wrap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                    <path d="m3.5 7.5 8.5 6 8.5-6"/>
                </svg>
            </span>
            <span class="mbn-label">Contact</span>
        </a>
    </nav>

    <!-- GSAP Core & ScrollTrigger CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Main Application Script -->
    <script src="script.js?v=53"></script>
</body>

</html>
