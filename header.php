<?php
/**
 * ===========================================================================
 *  SHARED HEADER  (Dehradun Defence Institute)
 * ---------------------------------------------------------------------------
 *  Call at the very top of every page, right after </head>:
 *
 *      <?php include 'header.php'; ?>
 *
 *  Detects the current page automatically and applies the correct active
 *  state to the desktop navigation, the course dropdown sub-links and the
 *  mobile bottom navigation (used by footer.php).
 * ===========================================================================
 */

if (!isset($page)) {
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? ($_SERVER['PHP_SELF'] ?? 'index');
    $page = strtolower(pathinfo(basename($scriptName), PATHINFO_FILENAME));
    if ($page === '') {
        $page = 'index';
    }
}

/* --- Which top-level desktop nav item is active on this page ('' = none) --- */
$navActive = '';
switch ($page) {
    case 'index':
        $navActive = 'home';
        break;
    case 'about':
        $navActive = 'about';
        break;
    case 'courses':
    case 'nda':
    case 'cds':
    case 'ssb':
    case 'afcat':
    case 'direct-entry':
        $navActive = 'courses';
        break;
    case 'facilities':
        $navActive = 'facilities';
        break;
    case 'results':
        $navActive = 'results';
        break;
    case 'gallery':
        $navActive = 'gallery';
        break;
    case 'contact':
        $navActive = 'contact';
        break;
    default:
        /* admissions, privacy-policy, terms -> no matching nav item */
        $navActive = '';
        break;
}

/* --- Course dropdown sub-link highlighted on its own detail page ---------- */
$subActive = in_array($page, ['nda', 'cds', 'ssb', 'afcat', 'direct-entry'], true) ? $page : '';
$subStyle  = ' style="color:var(--color-saffron-bright); background:rgba(255,107,0,0.12);"';

/* --- Mobile bottom nav section (rendered inside footer.php) --------------- */
$mbnActive = '';
switch ($page) {
    case 'about':
        $mbnActive = 'about';
        break;
    case 'courses':
    case 'nda':
    case 'cds':
    case 'ssb':
    case 'afcat':
    case 'direct-entry':
        $mbnActive = 'courses';
        break;
    case 'contact':
        $mbnActive = 'contact';
        break;
    case 'results':
        $mbnActive = 'results';
        break;
    default:
        /* index, admissions, facilities, gallery, privacy-policy, terms */
        $mbnActive = '';
        break;
}

/* Helper: desktop nav link class with active state */
$navCls = function ($key) use ($navActive) {
    return $key === $navActive ? 'nav-link active' : 'nav-link';
};
?>
<body class="theme-ddi">

    <!-- National Tiranga Top Accent Strip -->
    <div class="tiranga-top-strip" aria-hidden="true"></div>

    <!-- SKIP TO MAIN CONTENT LINK -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <!-- Flag Video — fixed left-bottom, loops -->
    <div class="flag-video-fixed" aria-hidden="true">
        <video src="flag-2.webm" autoplay muted loop playsinline preload="metadata"></video>
    </div>

    <!-- =========================================================================
       1. NAVIGATION BAR  (shared include: header.php)
       ========================================================================= -->
    <header class="site-header" id="header" role="banner">
        <div class="nav-container">

            <!-- Logo Badge -->
            <a href="index.php" class="brand-logo" aria-label="Dehradun Defence Institute Home">
                <div class="brand-logo-badge">
                    <img src="logo.png" alt="Dehradun Defence Institute" class="brand-logo-img" decoding="async">
                </div>
            </a>

            <!-- Desktop Navigation Menu -->
            <nav class="desktop-nav" role="navigation" aria-label="Primary Navigation">
                <ul class="nav-list">
                    <li><a href="index.php" class="<?= $navCls('home') ?>">HOME</a></li>
                    <li><a href="about.php" class="<?= $navCls('about') ?>">ABOUT US</a></li>
                    <li class="nav-dropdown-item">
                        <a href="courses.php" class="<?= $navCls('courses') ?>">COURSES <span class="dropdown-caret">▾</span></a>
                        <div class="nav-dropdown-menu">
                            <a href="nda.php" class="dropdown-link"<?= $subActive === 'nda' ? $subStyle : '' ?>>NDA (National Defence Academy)</a>
                            <a href="cds.php" class="dropdown-link"<?= $subActive === 'cds' ? $subStyle : '' ?>>CDS (Combined Defence Services)</a>
                            <a href="ssb.php" class="dropdown-link"<?= $subActive === 'ssb' ? $subStyle : '' ?>>SSB 5-Day Interview Wing</a>
                            <a href="afcat.php" class="dropdown-link"<?= $subActive === 'afcat' ? $subStyle : '' ?>>AFCAT (Air Force Exam)</a>
                            <a href="direct-entry.php" class="dropdown-link"<?= $subActive === 'direct-entry' ? $subStyle : '' ?>>Army, Navy & Air Force Direct</a>
                        </div>
                    </li>
                    <li><a href="facilities.php" class="<?= $navCls('facilities') ?>">FACILITIES</a></li>
                    <li><a href="results.php" class="<?= $navCls('results') ?>">RESULTS</a></li>
                    <li><a href="gallery.php" class="<?= $navCls('gallery') ?>">GALLERY</a></li>
                    <li><a href="contact.php" class="<?= $navCls('contact') ?>">CONTACT</a></li>
                </ul>
            </nav>

            <!-- Action Button & Mobile Menu Trigger -->
            <div class="nav-actions">
                <button type="button" class="btn btn-pill-enroll open-enquiry-modal" aria-label="Enroll in Defence Batch">
                    <span>ENROLL NOW</span>
                    <span class="btn-arrow-icon" aria-hidden="true">↗</span>
                </button>

                <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileMenu">
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                    <span class="hamburger-bar"></span>
                </button>
            </div>
        </div>
    </header>

    <!-- =========================================================================
       MOBILE DRAWER NAVIGATION
       NOTE: deliberately placed OUTSIDE <header> — .site-header has
       backdrop-filter: blur(), which makes it the containing block for
       position:fixed descendants. Inside the header the drawer would be
       clipped to the header bar height instead of covering the viewport.
       ========================================================================= -->
        <div class="mobile-menu-drawer" id="mobileMenu" aria-hidden="true">
            <div class="mobile-menu-backdrop" id="mobileMenuBackdrop"></div>
            <div class="mobile-menu-content">
                <div class="mobile-menu-header">
                    <div class="mobile-brand-box">
                        <img src="logo.png" alt="Dehradun Defence Institute" class="mobile-brand-img" loading="lazy" decoding="async">
                    </div>
                    <button class="mobile-close-btn" id="mobileCloseBtn" aria-label="Close menu">&times;</button>
                </div>
                <div class="mobile-motto">DREAM • PREPARE • ACHIEVE</div>
                <ul class="mobile-nav-list">
                    <li><a href="index.php" class="mobile-nav-link">HOME</a></li>
                    <li><a href="about.php" class="mobile-nav-link">ABOUT US</a></li>
                    <li><a href="courses.php" class="mobile-nav-link">COURSES WE OFFER</a></li>
                    <li><a href="facilities.php" class="mobile-nav-link">FACILITIES & CAMPUS</a></li>
                    <li><a href="results.php" class="mobile-nav-link">RESULTS & SELECTIONS</a></li>
                    <li><a href="gallery.php" class="mobile-nav-link">MOMENTS OF PRIDE</a></li>
                    <li><a href="contact.php" class="mobile-nav-link">CONTACT & ADMISSIONS</a></li>
                </ul>
                <div class="mobile-menu-footer">
                    <button type="button" class="btn btn-primary btn-block open-enquiry-modal">ENROLL NOW ↗</button>
                </div>
            </div>
        </div>
