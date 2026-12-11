<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Primary Meta Tags -->
    <title>Life at DDI & Photo Gallery | Dehradun Defence Institute (DDI)</title>
    <meta name="title" content="Life at DDI & Photo Gallery | Dehradun Defence Institute">
    <meta name="description" content="Step inside life at Dehradun Defence Institute. Explore photo galleries covering GTO obstacle training, smart classrooms, drill parades, victory ceremonies, and cadet campus life.">
    <meta name="keywords" content="DDI photo gallery, defence institute campus photos, GTO ground images, cadet life Dehradun, SSB training photos">

    <!-- Open Graph -->
    <meta property="og:title" content="Life at DDI & Photo Gallery | Dehradun Defence Institute">
    <meta property="og:description" content="Witness the passion, training, and camaraderie of India's future defence officers at DDI Dehradun.">
    <meta property="og:image" content="about-bg-img.png">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="fav-icon.jpeg">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.cdnfonts.com/css/signpainter" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="style.css?v=66">
</head>

<?php include 'header.php'; ?>

    <!-- MAIN CONTENT CONTAINER -->
    <main id="main-content">

        <!-- =========================================================================
           BREADCRUMB PAGE HEADER (compact inner-page header)
           ========================================================================= -->
        <section class="page-crumb-banner" aria-labelledby="gallery-hero-title">
            <div class="container page-crumb-inner">
                <nav class="page-breadcrumb" aria-label="Breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="crumb-sep" aria-hidden="true">/</span>
                    <span class="crumb-current" aria-current="page">Gallery</span>
                </nav>
                <h1 class="page-crumb-title" id="gallery-hero-title">Gallery</h1>
            </div>
        </section>

        <!-- =========================================================================
           INTERACTIVE GALLERY FILTER & SHOWCASE
           ========================================================================= -->
        <section class="inner-page-section" id="interactive-gallery">
            <div class="site-container">
                <div class="section-badge-center">
                    <span class="sub-badge-text">CAMPUS MEDIA REPOSITORY</span>
                </div>
                <h2 class="section-title-center">
                    Glimpses of <span class="gradient-text-gold">Discipline, Grit & Triumph</span>
                </h2>
                <p class="section-desc-center">
                    Filter through different dimensions of cadet life at Dehradun Defence Institute. Click any image for an expanded high-resolution preview.
                </p>

                <!-- Filter Tab Bar -->
                <div class="filter-tab-bar" style="margin-top: 35px;">
                    <button type="button" class="filter-tab-btn active" data-filter="all">All Photos</button>
                    <button type="button" class="filter-tab-btn" data-filter="gto">GTO Grounds</button>
                    <button type="button" class="filter-tab-btn" data-filter="academics">Classrooms & Academics</button>
                    <button type="button" class="filter-tab-btn" data-filter="drill">Drill & Physical Training</button>
                    <button type="button" class="filter-tab-btn" data-filter="celebrations">Results & Celebrations</button>
                </div>

                <!-- Showcase Grid -->
                <div class="gallery-showcase-grid" style="margin-top: 35px;">

                    <!-- Photo 1: GTO Grounds -->
                    <div class="gallery-grid-item" data-category="gto" data-lightbox="course_ssb.jpg" data-caption="GTO Ground Obstacle Training: Cadets tackling the Burma Bridge and cantilever balancing tasks under retired officer assessment.">
                        <img src="course_ssb.jpg" alt="SSB GTO Obstacle Training" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">GTO GROUNDS</span>
                            <h4 class="gallery-grid-title">Burma Bridge & Obstacle Rigour</h4>
                            <p class="gallery-grid-desc">Real-time simulation of SSB Day-3 & Day-4 outdoor tasks.</p>
                        </div>
                    </div>

                    <!-- Photo 2: Academics -->
                    <div class="gallery-grid-item" data-category="academics" data-lightbox="course_nda.jpg" data-caption="Smart Multimedia Classrooms: Interactive mathematics and defence analysis lectures in session.">
                        <img src="course_nda.jpg" alt="NDA Classroom Lecture" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">ACADEMICS</span>
                            <h4 class="gallery-grid-title">Interactive Smart Classroom</h4>
                            <p class="gallery-grid-desc">Rigorous conceptual learning for UPSC NDA & CDS examinations.</p>
                        </div>
                    </div>

                    <!-- Photo 3: Drill & PT -->
                    <div class="gallery-grid-item" data-category="drill" data-lightbox="slider-img-01.png" data-caption="Morning Physical Conditioning: 06:00 AM cross-country and drill practice on the Dehradun foothill tracks.">
                        <img src="slider-img-01.png" alt="Cadet Physical Training" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">DRILL & PT</span>
                            <h4 class="gallery-grid-title">Morning Cross-Country Run</h4>
                            <p class="gallery-grid-desc">Building stamina and endurance required for military standards.</p>
                        </div>
                    </div>

                    <!-- Photo 4: Celebrations -->
                    <div class="gallery-grid-item" data-category="celebrations" data-lightbox="our-result.png" data-caption="Victory & Recommendation Celebrations: Successful candidates felicitated by senior officers at DDI campus.">
                        <img src="our-result.png" alt="Cadet Selections Felicitation" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">CELEBRATIONS</span>
                            <h4 class="gallery-grid-title">SSB Recommendation Felicitation</h4>
                            <p class="gallery-grid-desc">Celebrating cadets who secured their officer recommendation.</p>
                        </div>
                    </div>

                    <!-- Photo 5: Drill & PT -->
                    <div class="gallery-grid-item" data-category="drill" data-lightbox="hero_cadet_himalayas.jpg" data-caption="Cadet Pride: Embracing the mountain spirit of Uttarakhand where countless heroes of the Armed Forces are forged.">
                        <img src="hero_cadet_himalayas.jpg" alt="Cadet against Himalayan backdrop" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">DRILL & PT</span>
                            <h4 class="gallery-grid-title">Himalayan Spirit & Discipline</h4>
                            <p class="gallery-grid-desc">Fostering mental toughness and patriotic dedication.</p>
                        </div>
                    </div>

                    <!-- Photo 6: Academics -->
                    <div class="gallery-grid-item" data-category="academics" data-lightbox="course_cds.jpg" data-caption="Officer-Led Mentorship: Senior retired military commanders conducting mock personal interview sessions.">
                        <img src="course_cds.jpg" alt="Officer Mentorship Session" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">ACADEMICS</span>
                            <h4 class="gallery-grid-title">Officer Mentorship Board</h4>
                            <p class="gallery-grid-desc">Personalized feedback on PIQ, Current Affairs, and OLQ alignment.</p>
                        </div>
                    </div>

                    <!-- Photo 7: Celebrations -->
                    <div class="gallery-grid-item" data-category="celebrations" data-lightbox="success.png" data-caption="Hall of Fame Recognition: Awarding cadets who achieved top All India Ranks in UPSC merit lists.">
                        <img src="success.png" alt="Hall of Fame Award Ceremony" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">CELEBRATIONS</span>
                            <h4 class="gallery-grid-title">Merit Trophy Presentation</h4>
                            <p class="gallery-grid-desc">Honouring hard work, discipline, and uncompromising merit.</p>
                        </div>
                    </div>

                    <!-- Photo 8: GTO Grounds -->
                    <div class="gallery-grid-item" data-category="gto" data-lightbox="slider-img-02.png" data-caption="Progressive Group Task: Cadets collaborating on bridge structures and cantilever ropes.">
                        <img src="slider-img-02.png" alt="Cadets on GTO ground" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">GTO GROUNDS</span>
                            <h4 class="gallery-grid-title">Group Obstacle Race (Snake Race)</h4>
                            <p class="gallery-grid-desc">Team spirit, tactical coordination, and stamina under stress.</p>
                        </div>
                    </div>

                    <!-- Photo 9: Academics -->
                    <div class="gallery-grid-item" data-category="academics" data-lightbox="about-bg-img.png" data-caption="Dehradun Campus Environment: A quiet and focused academic sanctuary surrounded by green valley vistas.">
                        <img src="about-bg-img.png" alt="DDI Dehradun Campus" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">ACADEMICS</span>
                            <h4 class="gallery-grid-title">Dehradun Valley Learning Sanctum</h4>
                            <p class="gallery-grid-desc">Ideal distraction-free environment for intense defence study.</p>
                        </div>
                    </div>

                    <!-- Photo 10: Celebrations -->
                    <div class="gallery-grid-item" data-category="celebrations" data-lightbox="defence_trophy_mountain.jpg" data-caption="DDI Honour Trophy: Symbolizing the supreme courage and dedication of our commissioned officers.">
                        <img src="defence_trophy_mountain.jpg" alt="Defence Honour Trophy" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">CELEBRATIONS</span>
                            <h4 class="gallery-grid-title">The Sword of Honour Tradition</h4>
                            <p class="gallery-grid-desc">Instilling values of selfless service, honour, and valor.</p>
                        </div>
                    </div>

                    <!-- Photo 11: Drill & PT -->
                    <div class="gallery-grid-item" data-category="drill" data-lightbox="slider-img-03.png" data-caption="Calisthenics & Physical Conditioning: Push-ups, pull-ups, and core workout circuits.">
                        <img src="slider-img-03.png" alt="Cadet Calisthenics Routine" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">DRILL & PT</span>
                            <h4 class="gallery-grid-title">Military PT & Calisthenics</h4>
                            <p class="gallery-grid-desc">Every cadet achieves 10+ pull-ups and sub-10 minute 2.4km runs.</p>
                        </div>
                    </div>

                    <!-- Photo 12: Celebrations -->
                    <div class="gallery-grid-item" data-category="celebrations" data-lightbox="ashoka_stambh_tiranga.jpg" data-caption="National Pride & Flag Reverence: Independence Day and Republic Day celebrations at DDI campus.">
                        <img src="ashoka_stambh_tiranga.jpg" alt="National Pride at DDI" class="gallery-grid-img" loading="lazy">
                        <div class="gallery-grid-overlay">
                            <span class="gallery-category-pill">CELEBRATIONS</span>
                            <h4 class="gallery-grid-title">Sovereignty & The Tri-Colour</h4>
                            <p class="gallery-grid-desc">Reminding every cadet of the sacred oath they aspire to take.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- =========================================================================
           A DAY IN THE LIFE SECTION
           ========================================================================= -->
        <section class="inner-page-section bg-surface-alt">
            <div class="site-container">
                <div class="section-badge-center">
                    <span class="sub-badge-text">DAILY DISCIPLINE</span>
                </div>
                <h2 class="section-title-center">
                    A Day in the Life of a <span class="gradient-text-gold">DDI Cadet</span>
                </h2>
                <p class="section-desc-center">
                    Discipline is formed through rhythm. Our daily timetable mirrors the schedule of national defence academies to build mental and physical stamina from day one.
                </p>

                <div class="inner-grid-4" style="margin-top: 40px;">
                    <div class="card-glass">
                        <span class="card-badge-gold">05:45 AM</span>
                        <h4 style="color: #fff; margin: 10px 0 6px;">Reveille & Physical Drill</h4>
                        <p style="font-size: 0.88rem; color: var(--color-lite-white); opacity: 0.85;">
                            Roll call, 2.4 km conditioning run, calisthenics, and obstacle drills on the athletic track.
                        </p>
                    </div>

                    <div class="card-glass">
                        <span class="card-badge-gold">08:30 AM</span>
                        <h4 style="color: #fff; margin: 10px 0 6px;">Academic Lectures</h4>
                        <p style="font-size: 0.88rem; color: var(--color-lite-white); opacity: 0.85;">
                            Intensive sessions in Mathematics, General Science, English comprehension, and Current Affairs.
                        </p>
                    </div>

                    <div class="card-glass">
                        <span class="card-badge-gold">03:30 PM</span>
                        <h4 style="color: #fff; margin: 10px 0 6px;">GTO Grounds & Group Tasks</h4>
                        <p style="font-size: 0.88rem; color: var(--color-lite-white); opacity: 0.85;">
                            Hands-on practice on PGT, HGT, command tasks, and group discussions in the conference hall.
                        </p>
                    </div>

                    <div class="card-glass">
                        <span class="card-badge-gold">07:30 PM</span>
                        <h4 style="color: #fff; margin: 10px 0 6px;">Supervised Night Study</h4>
                        <p style="font-size: 0.88rem; color: var(--color-lite-white); opacity: 0.85;">
                            Self-study in the silent library, daily test evaluations, newspaper analysis, and lights out at 22:30.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================================
           CALL TO ACTION SECTION
           ========================================================================= -->
        <section class="cta-banner" style="background: linear-gradient(135deg, rgba(0, 43, 92, 0.95), rgba(8, 20, 44, 0.95)), url('about-bg-img.png') center/cover; padding: 70px 0; text-align: center;">
            <div class="site-container">
                <div class="hero-pill-badge" style="margin: 0 auto 15px;">
                    <span class="badge-dot"></span>
                    <span>VISIT DEHRADUN VALLEY CAMPUS</span>
                </div>
                <h2 style="font-family: var(--font-display); font-size: 2.3rem; color: #fff; margin-bottom: 15px;">
                    See the Campus in Person: <span class="gradient-text-gold">Schedule Your Visit</span>
                </h2>
                <p style="color: var(--color-lite-white); max-width: 680px; margin: 0 auto 30px; font-size: 1.05rem; line-height: 1.7;">
                    Experience the energy, discipline, and military ethos firsthand. Meet our instructors, inspect the GTO obstacles, and consult with our senior academic counselors.
                </p>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                    <a href="contact.php#visit-campus" class="btn btn-primary">
                        <span>BOOK A CAMPUS VISIT</span>
                        <span class="btn-arrow-icon" aria-hidden="true">↗</span>
                    </a>
                    <button type="button" class="btn btn-secondary open-enquiry-modal">
                        <span>REQUEST PROSPECTUS</span>
                        <span class="btn-arrow-icon" aria-hidden="true">→</span>
                    </button>
                </div>
            </div>
        </section>

    </main>

    <!-- LIGHTBOX MODAL FOR GALLERY PREVIEW -->
    <div class="lightbox-modal" id="galleryLightboxModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="galleryLightboxCaption">
        <div class="lightbox-content">
            <button class="lightbox-close" id="galleryLightboxClose" aria-label="Close image preview">&times;</button>
            <img src="" alt="DDI Campus Preview" class="lightbox-img" id="galleryLightboxImg">
            <div class="lightbox-caption" id="galleryLightboxCaption"></div>
        </div>
    </div>

    <!-- =========================================================================
       FOOTER
       ========================================================================= -->
    <?php include 'footer.php'; ?>
