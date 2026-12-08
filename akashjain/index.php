<?php
$pageTitle = 'Kidney Specialist | Dr. Akash Jain - NephroCare';
$pageDesc  = 'NephroCare offers expert kidney care by nephrologist Dr. Akash Jain: kidney disease, dialysis and stone treatment. Book your appointment today.';

$__cfg = require __DIR__ . '/includes/site-config.php';
$__phys = [
    '@context' => 'https://schema.org',
    '@type' => ['Physician', 'MedicalBusiness'],
    'name' => $__cfg['doctor'] . ' - ' . $__cfg['brand'],
    'url' => rtrim($__cfg['site_url'], '/') . '/',
    'image' => rtrim($__cfg['site_url'], '/') . '/images/hero-bg-image.jpg',
    'medicalSpecialty' => $__cfg['specialty'],
    'telephone' => $__cfg['phone_tel'],
    'email' => $__cfg['email'],
];
if ($__cfg['address'] !== '') {
    $__phys['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $__cfg['address'],
        'addressLocality' => $__cfg['city'], 'addressRegion' => $__cfg['region'], 'addressCountry' => 'IN'];
}
if (!empty($__cfg['social'])) { $__phys['sameAs'] = $__cfg['social']; }
$schemas = [$__phys];
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<style>
/* ===== Our Services: image + heading only ===== */
.service-slider .swiper { padding: 10px 5px 50px; }
.service-slider .swiper-slide { height: auto; display: flex; }

.service-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    text-decoration: none;
    transition: transform .3s ease, box-shadow .3s ease;
}
.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14);
}

/* Image: fully visible, no overlay, no cropping */
.service-card-img {
    margin: 0;
    background: #eef3f6;
    overflow: hidden;
}
.service-card-img img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform .5s ease;
}
.service-card:hover .service-card-img img { transform: scale(1.04); }

/* Heading only */
.service-card-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 22px;
    min-height: 78px;
    margin-top: auto;
}
.service-card-title h3 {
    margin: 0;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 600;
    color: #0b2a4a;
}
.service-card-arrow {
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #008e7e;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform .3s ease;
}
.service-card:hover .service-card-arrow { transform: rotate(-45deg); }

/* Pagination dots */
.service-pagination { text-align: center; margin-top: 25px; }
.service-pagination .swiper-pagination-bullet { background: #c9d3da; opacity: 1; }
.service-pagination .swiper-pagination-bullet-active { background: #008e7e; width: 28px; border-radius: 10px; }

@media (max-width: 575px) {
    .service-card-title { padding: 14px 16px; min-height: 64px; }
    .service-card-title h3 { font-size: 18px; }
}

/* ===== Blog card image: show uncropped ===== */
.post-featured-image figure {
    position: relative;
    width: 100%;
    height: auto;
    overflow: hidden;
    margin: 0;
}
.post-featured-image figure img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: contain;
}
.post-featured-image figure::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    background: linear-gradient(180deg, transparent 50%, rgba(28, 28, 29, 0.90) 90%);
    width: 100%;
    height: 100%;
    z-index: 1;
    pointer-events: none;
}
</style>

<!-- Hero Video Section Start -->
<style>
/* ===== Hero banner: whole video always visible, no black bars, every screen size =====
   (overrides the fixed height + object-fit:contain + black bg in css/fit-screen.css) */
body .hero-video-section{
    height: auto !important;
    min-height: 0 !important;
    max-height: none !important;
    background: transparent !important;
    line-height: 0;
    overflow: hidden;
}
body .hero-video-section .hero-video{
    display: block;
    width: 100% !important;
    height: auto !important;
    max-width: 100%;
    aspect-ratio: 4766 / 1738;      /* real video ratio: space is reserved before it loads */
    object-fit: cover !important;   /* box already matches the video ratio, so nothing is cropped */
    background: transparent !important;
}
</style>
<section class="hero-video-section">
    <video class="hero-video" autoplay muted loop playsinline preload="auto">
        <source src="images/kidney-care.mp4" type="video/mp4">
    </video>
</section>
<!-- Hero Video Section End -->
<!-- About Us Section Start -->
    <div class="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <!-- About Us Image Box Start -->
                <div class="about-us-image-box wow fadeInUp">
                    <div class="about-us-image-box-1">
                        <div class="about-us-image">
                            <figure class="image-anime">
                                <img src="images/about-us-image-1.png" alt="About us image - NephroCare">
                            </figure>
                        </div>

                        <!-- Contact Us Circle Start -->
                        <div class="contact-us-circle">
                            <a href="contact.php">
                                <img src="images/contact-us-circle.png" alt="Contact us">
                            </a>
                        </div>
                        <!-- Contact Us Circle End -->
                    </div>
                </div>
                <!-- About Us Image Box End -->
            </div>

            <div class="col-xl-6">
                <!-- About Us Content Start -->
                <div class="about-us-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">About Us</span>
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Trusted Kidney <span>Care Specialist</span></h1>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Dr. Akash Jain is a Consultant in Nephrology and Kidney Transplant at Yatharth Super Speciality Hospital, Noida Extension. Trained at Sir Ganga Ram Hospital, he provides evidence-based, patient-centric care for complex kidney diseases, dialysis, and transplantation, backed by over 12 years of clinical experience and a commitment to excellent patient outcomes.</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- About Us Item List Start -->
                    <div class="about-us-item-list">
                        <div class="about-us-item wow fadeInUp">
                            <div class="about-us-item-content">
                                <h3>
                                    <img src="images/sir-ganga-ram-icon.png" alt="Sir Ganga Ram Hospital">
                                    Sir Ganga Ram Trained
                                </h3>
                                <p>
                                    Trained at Sir Ganga Ram Hospital, New Delhi, he brings deep expertise
                                    in managing critically ill kidney patients with confidence.
                                </p>
                            </div>
                        </div>

                        <div class="about-us-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="about-us-item-content">
                                <h3>
                                    <img src="images/kidney-expert-icon.png" alt="Kidney Expert">
                                    Procedure-Skilled Kidney Expert
                                </h3>
                                <p>
                                    Proficient in kidney biopsy, tunneled dialysis catheter insertion,
                                    hemodialysis, peritoneal dialysis, CRRT, and transplant care across
                                    all kidney disease stages.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- About Us Item List End -->

                    <!-- About Us Btn Start -->
                    <div class="about-us-btn wow fadeInUp" data-wow-delay="0.4s">
                        <a href="about.php" class="btn-default">More About Us</a>
                    </div>
                    <!-- About Us Btn End -->
                </div>
                <!-- About Us Content End -->
            </div>
        </div>
    </div>
</div>

<style>
/* ===== About Us: clean card design (override template) ===== */

/* --- Section spacing: no margin, only 20px top & bottom padding --- */
.about-us {
    margin: 0 !important;
    padding: 50px 0 !important;
}

/* --- Image: full column width, rounded, uncropped --- */
.about-us .about-us-image-box {
    position: relative;
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}
.about-us .about-us-image-box-1 {
    position: relative;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}
.about-us .about-us-image {
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 20px;
    overflow: hidden;
    background: #eef3f6;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
}
.about-us .about-us-image figure {
    width: 100% !important;
    height: auto !important;
    margin: 0 !important;
    border-radius: 20px;
    overflow: hidden;
}
.about-us .about-us-image figure img {
    display: block;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: auto !important;
    object-fit: contain !important;
}

/* --- Contact circle: bottom-right corner of the image, not over the face --- */
.about-us .contact-us-circle {
    position: absolute !important;
    top: auto !important;
    left: auto !important;
    right: 20px !important;
    bottom: 20px !important;
    transform: none !important;
    width: 100px;
    height: 100px;
    margin: 0 !important;
    z-index: 2;
}
.about-us .contact-us-circle a,
.about-us .contact-us-circle img { display: block; width: 100%; height: 100%; }

/* --- Text (the heading is an h1 in the markup, h2 kept for safety) --- */
.about-us .about-us-content { margin: 0; padding: 0; }
.about-us .section-title { margin-bottom: 0; }
.about-us .section-title h1,
.about-us .section-title h2 { color: #0b2a4a; }
.about-us .section-title h1 span,
.about-us .section-title h2 span { color: #008e7e; }
.about-us .section-title p { color: #4a5b6a; line-height: 1.7; margin-bottom: 0; }

/* --- Remove the gray box around the two cards --- */
.about-us .about-us-item-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 18px !important;
    margin: 28px 0 32px !important;
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* --- Cards --- */
.about-us .about-us-item {
    width: 100% !important;
    margin: 0 !important;
    padding: 22px 24px !important;
    background: #fff !important;
    border: 0 !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08) !important;
    transition: transform .3s ease, box-shadow .3s ease;
}
.about-us .about-us-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14) !important;
}
.about-us .about-us-item-content { margin: 0; padding: 0; width: 100%; }
.about-us .about-us-item-content h3 {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 0 0 10px;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 600;
    color: #0b2a4a;
}
.about-us .about-us-item-content h3 img {
    flex: 0 0 46px;
    width: 46px !important;
    height: 46px !important;
    max-width: none;
    padding: 10px;
    object-fit: contain;
    border-radius: 50%;
    background: #e6f4f2;
    margin: 0 !important;
}
.about-us .about-us-item-content p {
    margin: 0;
    color: #4a5b6a;
    font-size: 15px;
    line-height: 1.65;
}

/* --- Button --- */
.about-us .about-us-btn { margin: 0 !important; padding: 0 !important; }
.about-us .about-us-btn .btn-default {
    background: #008e7e;
    color: #fff;
    border-radius: 30px;
}
.about-us .about-us-btn .btn-default:hover { background: #0b2a4a; color: #fff; }

/* --- Responsive --- */
@media (max-width: 991px) {
    .about-us .about-us-image-box { margin-bottom: 30px !important; }
    .about-us .contact-us-circle { width: 85px; height: 85px; right: 14px !important; bottom: 14px !important; }
}
@media (max-width: 575px) {
    .about-us .about-us-item { padding: 18px 16px !important; }
    .about-us .about-us-item-content h3 { font-size: 18px; gap: 10px; }
    .about-us .about-us-item-content h3 img { flex: 0 0 40px; width: 40px !important; height: 40px !important; padding: 8px; }
    .about-us .contact-us-circle { width: 70px; height: 70px; }
}
</style>
<!-- About Us Section End -->
    
<!-- Our Service Section Start -->
        <style>
            /* ===== Our Services: section spacing (no margin, only 20px top & bottom) ===== */
            .our-services{
                margin: 0 !important;
                padding: 50px 0 !important;
            }

            .our-services .section-row{
                margin-bottom: 20px !important;
            }

            .our-services .section-title{
                margin-bottom: 0 !important;
            }

            /* Heading on one line (large screens); wraps normally on small screens */
            @media (min-width: 1200px){
                .our-services .section-title h2{
                    font-size: 40px;
                    white-space: nowrap;
                }
                .our-services .section-title h2 div,
                .our-services .section-title h2 span{
                    white-space: nowrap;
                }
            }
            @media (min-width: 992px) and (max-width: 1199px){
                .our-services .section-title h2{
                    font-size: 32px;
                }
            }

            .our-services .section-footer-text{
                margin-top: 0 !important;
            }

            /* ===== Our Services: image + heading cards ===== */
            .our-services .service-slider .swiper{
                height: 100%;
                padding: 0;
            }

            .our-services .service-slider .swiper-slide{
                height: auto;
                display: flex;
            }

            .our-services .service-card{
                display: flex;
                flex-direction: column;
                width: 100%;
                background: #fff;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
                text-decoration: none;
                transition: transform .3s ease, box-shadow .3s ease;
            }

            .our-services .service-card:hover{
                transform: translateY(-6px);
                box-shadow: 0 14px 35px rgba(0, 0, 0, .14);
            }

            /* Image: fully visible, no overlay, no cropping */
            .our-services .service-card-img{
                margin: 0;
                background: #eef3f6;
                overflow: hidden;
            }

            .our-services .service-card-img img{
                display: block;
                width: 100%;
                height: auto;
                transition: transform .5s ease;
            }

            .our-services .service-card:hover .service-card-img img{
                transform: scale(1.04);
            }

            .our-services .service-card-img.no-img{
                aspect-ratio: 4 / 3;
                background: linear-gradient(135deg, #008e7e, #00366f);
            }

            /* Heading only */
            .our-services .service-card-title{
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: auto;
                min-height: 78px;
                padding: 18px 22px;
            }

            .our-services .service-card-title h3{
                margin: 0;
                font-size: 20px;
                line-height: 1.3em;
                font-weight: 600;
                color: #00366f;
                transition: color .3s ease;
            }

            .our-services .service-card:hover .service-card-title h3{
                color: #008e7e;
            }

            .our-services .service-card-arrow{
                flex: 0 0 38px;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: #008e7e;
                color: #fff;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: transform .3s ease;
            }

            .our-services .service-card:hover .service-card-arrow{
                transform: rotate(-45deg);
            }

            .our-services .service-empty{
                width: 100%;
                text-align: center;
                padding: 40px 20px;
            }

            /* Pagination dots */
            .our-services .service-pagination.swiper-pagination-bullets{
                position: absolute;
                bottom: 0;
                text-align: center;
                z-index: 1;
            }

            .our-services .service-pagination .swiper-pagination-bullet{
                width: 10px;
                height: 10px;
                margin: 0 3px;
                background: #c9d3da;
                border-radius: 10px;
                opacity: 1;
                transition: all .3s ease;
            }

            .our-services .service-pagination .swiper-pagination-bullet-active{
                width: 30px;
                background: #008e7e;
            }

            @media (max-width: 991px){
                .our-services{
                    padding: 20px 0 !important;
                }
            }

            @media (max-width: 575px){
                .our-services .service-card-title{
                    min-height: 64px;
                    padding: 14px 16px;
                }
                .our-services .service-card-title h3{
                    font-size: 18px;
                }
            }
        </style>

    <div class="our-services light-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-xl-12">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Our Services</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Comprehensive Kidney Care <span>Services For Every Patient</span></h2>
                    </div>
                </div>

                <!--<div class="col-xl-6">-->
                <!--    <div class="section-content-btn">-->
                <!--        <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">-->
                <!--            <p>Chronic Kidney Disease Management | Acute Kidney Injury | Kidney Transplantation | Hemodialysis | Peritoneal Dialysis | CRRT &amp; Critical Care Nephrology | Kidney Biopsy &amp; Dialysis Catheter Insertion | Glomerular Diseases | Hypertension &amp; Electrolyte Disorders</p>-->
                <!--        </div>-->

                <!--        <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">-->
                <!--            <a href="services.php" class="btn-default">View All Services</a>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Service Slider: slides are injected by js/dynamic-home-services.js -->
                    <div class="service-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper"></div>
                            <!--<div class="service-pagination"></div>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Service Section End -->


  <!-- Why Choose Us Section Start -->
   <div class="why-choose-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="why-choose-image-box wow fadeInUp">
                    <div class="why-choose-image-1">
                        <figure>
                            <img src="images/why-choose-image-1.png" alt="Why choose image - NephroCare">
                        </figure>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="why-choose-us-content">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Why Choose Us</span>
                        <!--<h2 class="text-anime-style-3" data-cursor="-opaque">Dr. Akash Jain <span>Nephrology Care</span></h2>-->
                        <p class="wow fadeInUp" data-wow-delay="0.2s">Experience, precision, and compassion come together to deliver dependable kidney care, guided by evidence and focused on your long-term health.</p>
                    </div>

                    <div class="why-choose-item-list wow fadeInUp" data-wow-delay="0.4s">
                        <div class="why-choose-item">
                            <div class="why-choose-item-content">
                                <h3>Evidence-Based Treatment Plans</h3>
                                <p>Personalized, evidence-based treatment plans designed for effective, lasting health outcomes.</p>
                            </div>
                        </div>

                        <div class="why-choose-item">
                            <div class="why-choose-item-content">
                                <h3>Patient-Centric Kidney Care</h3>
                                <p>Compassionate kidney care focused on personalized treatment, comfort, recovery, and long-term wellness.</p>
                            </div>
                        </div>
                    </div>

                    <div class="why-choose-btn wow fadeInUp" data-wow-delay="0.6s">
                        <a href="contact.php" class="btn-default">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== Why Choose Us: image height = text column height ===== */

/* --- Both columns same height --- */
.why-choose-us .row.align-items-center {
    align-items: stretch !important;
}
.why-choose-us .col-xl-6:first-child {
    align-self: stretch !important;
    display: flex;
}

/* --- Image box fills the whole column --- */
.why-choose-us .why-choose-image-box {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    height: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    position: static !important;      /* no sticky: it must match the text height */
}
.why-choose-us .why-choose-image-1 {
    position: relative;
    width: 100% !important;
    max-width: 100% !important;
    height: 100% !important;
    min-height: 320px;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 20px;
    overflow: hidden;
    background: #eef3f6;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
}
.why-choose-us .why-choose-image-1 figure {
    position: absolute;
    inset: 0;
    width: 100% !important;
    height: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 20px;
    overflow: hidden;
}
.why-choose-us .why-choose-image-1 figure::before,
.why-choose-us .why-choose-image-1 figure::after { display: none !important; }

/* image fills the box (cropped to fit), so its height follows the text column */
.why-choose-us .why-choose-image-1 figure img {
    display: block;
    width: 100% !important;
    height: 100% !important;
    aspect-ratio: auto !important;
    object-fit: cover !important;
    object-position: center top;
    transition: transform .5s ease;
}
.why-choose-us .why-choose-image-1:hover img { transform: scale(1.03); }

/* --- Text --- */
.why-choose-us .why-choose-us-content { margin: 0; padding: 0; }
.why-choose-us .section-title { margin-bottom: 0; }
.why-choose-us .section-title h2 { color: #0b2a4a; }
.why-choose-us .section-title h2 span { color: #008e7e; }
.why-choose-us .section-title p { color: #4a5b6a; line-height: 1.7; margin-bottom: 0; }

/* --- Remove any box/background around the list --- */
.why-choose-us .why-choose-item-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 18px !important;
    margin: 28px 0 32px !important;
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
}

/* --- Cards --- */
.why-choose-us .why-choose-item {
    position: relative;
    width: 100% !important;
    margin: 0 !important;
    padding: 22px 24px !important;
    background: #fff !important;
    border: 0 !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08) !important;
    transition: transform .3s ease, box-shadow .3s ease;
}
.why-choose-us .why-choose-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14) !important;
}
.why-choose-us .why-choose-item::before,
.why-choose-us .why-choose-item::after { display: none !important; }

.why-choose-us .why-choose-item-content { margin: 0; padding: 0; width: 100%; }
.why-choose-us .why-choose-item-content h3 {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 0 0 10px;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 600;
    color: #0b2a4a;
}
/* teal check circle before the title (no icon file needed) */
.why-choose-us .why-choose-item-content h3::before {
    content: '\2713';
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #008e7e;
    color: #fff;
    font-size: 16px;
    line-height: 38px;
    text-align: center;
}
.why-choose-us .why-choose-item-content p {
    margin: 0;
    color: #4a5b6a;
    font-size: 15px;
    line-height: 1.65;
}

/* --- Button --- */
.why-choose-us .why-choose-btn { margin-bottom: 0 !important; }
.why-choose-us .why-choose-btn .btn-default {
    background: #008e7e;
    color: #fff;
    border-radius: 30px;
}
.why-choose-us .why-choose-btn .btn-default:hover { background: #0b2a4a; color: #fff; }

/* --- Tablet / mobile: columns stack, so the image gets its own height --- */
@media (max-width: 1199px) {
    .why-choose-us .col-xl-6:first-child { display: block; }
    .why-choose-us .why-choose-image-box { height: auto !important; margin-bottom: 30px !important; }
    .why-choose-us .why-choose-image-1 { height: auto !important; min-height: 0; aspect-ratio: 16 / 10; }
}
@media (max-width: 575px) {
    .why-choose-us .why-choose-image-1 { aspect-ratio: 4 / 3; }
    .why-choose-us .why-choose-item { padding: 18px !important; }
    .why-choose-us .why-choose-item-content h3 { font-size: 18px; }
}
</style>
    <!-- Why Choose Us Section End -->

    <!-- Intro Video Section Start -->
    <div class="intro-video light-section">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="intro-video-box">
                        <div class="intro-video-image-box">
                            <div class="intro-video-image">
                                <figure>
                                    <img src="images/intro-video-image.png" alt="Intro video image - NephroCare">
                                </figure>
                            </div>

                            <div class="intro-video-circle">
                                <a href="images/Dr-Akash-Jain-Website-Video-Section.mp4" class="popup-video" data-cursor-text="Play">
                                    <img src="images/watch-video-circle.svg" alt="Play Video">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Intro Video Section End -->

    <!-- Our Feature Section Start -->
   <div class="our-features">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="feature-image-box wow fadeInUp">
                    <div class="feature-image-box-1">
                        <div class="feature-image">
                            <figure class="image-anime">
                                <img src="images/our-feature-image-1.png" alt="Our feature image - NephroCare">
                            </figure>
                        </div>

                        <div class="feature-counter-box">
                            <div class="feature-counter-content">
                                <h2><span class="counter">15</span>K+</h2>
                                <p>Patients Cared For</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="our-feature-content">
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">Our Core Features</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Advanced Kidney Care Built <span>Around Every Patient</span></h2>
                        <p class="wow fadeInUp" data-wow-delay="0.2s">From early kidney disease detection to dialysis and transplantation, Dr. Jain combines modern nephrology techniques with compassionate guidance. Every treatment plan is personalised, transparent, and supported by a dedicated care team, helping patients recover confidently and live longer, healthier lives.</p>
                    </div>

                    <div class="feature-item-list wow fadeInUp" data-wow-delay="0.4s">
                        <div class="feature-item">
                            <div class="feature-item-image">
                                <figure class="image-anime">
                                    <img src="images/feature-item-image.png" alt="Feature item image - NephroCare">
                                </figure>
                            </div>

                            <div class="feature-item-content">
                                <h3>Precise Diagnosis</h3>
                                <p>Accurate testing and kidney biopsy guide timely, targeted treatment decisions.</p>
                            </div>
                        </div>

                        <div class="feature-item">
                            <div class="feature-item-content">
                                <p>Dialysis, CRRT, and transplant care are delivered with safety, comfort, and continuous monitoring throughout treatment.</p>
                            </div>

                            <div class="feature-item-counter">
                                <h2><span class="counter">2,500</span>+</h2>
                                <h3>Patients Treated</h3>
                            </div>
                        </div>
                    </div>

                    <div class="our-feature-btn wow fadeInUp" data-wow-delay="0.6s">
                        <a href="contact.php" class="btn-default">View All Features</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== Our Features: same style as Services / Blog / About / Why Choose Us ===== */

/* --- Both columns start from the top --- */
.our-features .row.align-items-center { align-items: flex-start !important; }
.our-features .col-xl-6:first-child { align-self: flex-start !important; }

/* --- Image: full column width, rounded, uncropped --- */
.our-features .feature-image-box {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}
.our-features .feature-image-box-1 {
    position: relative;
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}
.our-features .feature-image-box-1 .feature-image {
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 20px;
    overflow: hidden;
    background: #eef3f6;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
}
.our-features .feature-image-box-1 .feature-image figure {
    width: 100% !important;
    height: auto !important;
    margin: 0 !important;
    border-radius: 20px;
    overflow: hidden;
}
.our-features .feature-image-box-1 .feature-image figure img {
    display: block;
    width: 100% !important;
    height: auto !important;
    aspect-ratio: auto !important;
    object-fit: contain !important;
}

/* --- Counter badge: bottom-left corner of the image --- */
.our-features .feature-counter-box {
    position: absolute !important;
    top: auto !important;
    right: auto !important;
    left: 20px !important;
    bottom: 20px !important;
    width: auto !important;
    margin: 0 !important;
    padding: 16px 22px !important;
    background: #fff !important;
    border-radius: 16px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .14) !important;
    z-index: 2;
}
.our-features .feature-counter-content { margin: 0; padding: 0; }
.our-features .feature-counter-content h2 {
    margin: 0 0 4px;
    font-size: 32px;
    line-height: 1.1;
    font-weight: 700;
    color: #008e7e;
}
.our-features .feature-counter-content p {
    margin: 0;
    font-size: 14px;
    color: #0b2a4a;
}

/* --- Heading block: left aligned --- */
.our-features .section-title,
.our-features .section-title-center { text-align: left !important; }
.our-features .section-title h2 { color: #0b2a4a; }
.our-features .section-title h2 span { color: #008e7e; }
.our-features .section-title p { color: #4a5b6a; line-height: 1.7; margin-bottom: 0; }

/* --- Feature cards: 2 per row --- */
.our-features .feature-item-list {
    display: grid !important;
    grid-template-columns: 1fr 1fr;
    gap: 18px !important;
    margin: 28px 0 32px !important;
    padding: 0 !important;
    background: transparent !important;
    border: 0 !important;
    box-shadow: none !important;
}
.our-features .feature-item {
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between;
    gap: 14px;
    width: 100% !important;
    margin: 0 !important;
    padding: 22px 24px !important;
    background: #fff !important;
    border: 0 !important;
    border-radius: 20px !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08) !important;
    transition: transform .3s ease, box-shadow .3s ease;
}
.our-features .feature-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14) !important;
}
.our-features .feature-item::before,
.our-features .feature-item::after { display: none !important; }

/* Small icon image in card 1 */
.our-features .feature-item-image {
    flex: 0 0 auto;
    width: 56px;
    height: 56px;
    margin: 0 !important;
    border-radius: 50%;
    background: #e6f4f2;
    overflow: hidden;
}
.our-features .feature-item-image figure {
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 12px;
}
.our-features .feature-item-image img {
    display: block;
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
}

.our-features .feature-item-content { margin: 0; padding: 0; width: 100%; }
.our-features .feature-item-content h3 {
    margin: 0 0 8px;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 600;
    color: #0b2a4a;
}
.our-features .feature-item-content p {
    margin: 0;
    color: #4a5b6a;
    font-size: 15px;
    line-height: 1.65;
}

/* Counter inside card 2 */
.our-features .feature-item-counter {
    margin: 0;
    padding: 14px 0 0;
    border-top: 1px solid #e3ebef;
}
.our-features .feature-item-counter h2 {
    margin: 0 0 2px;
    font-size: 32px;
    line-height: 1.1;
    font-weight: 700;
    color: #008e7e;
}
.our-features .feature-item-counter h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #0b2a4a;
}

/* --- Button --- */
.our-features .our-feature-btn .btn-default {
    background: #008e7e;
    color: #fff;
    border-radius: 30px;
}
.our-features .our-feature-btn .btn-default:hover { background: #0b2a4a; color: #fff; }

@media (max-width: 991px) {
    .our-features .feature-image-box { margin-bottom: 30px !important; }
}
@media (max-width: 575px) {
    .our-features .feature-item-list { grid-template-columns: 1fr; }
    .our-features .feature-item { padding: 18px !important; }
    .our-features .feature-item-content h3 { font-size: 18px; }
    .our-features .feature-counter-box { left: 12px !important; bottom: 12px !important; padding: 12px 16px !important; }
    .our-features .feature-counter-content h2 { font-size: 26px; }
}
</style>
    <!-- Our Feature Section End -->

    <!-- What We Do Section Start -->
<style>
/* ===== What We Do - new design (scoped with .wwd) ===== */
.wwd{
    padding: 100px 0;
    background: linear-gradient(180deg, #008e7e  0%, #008e7e 100%);
    position: relative;
    overflow: hidden;
}
.wwd::before,
.wwd::after{
    content: '';
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.wwd::before{
    width: 420px; height: 420px;
    top: -160px; right: -120px;
    background: radial-gradient(circle, rgba(0,142,126,.35), transparent 70%);
}
.wwd::after{
    width: 380px; height: 380px;
    bottom: -160px; left: -120px;
    background: radial-gradient(circle, rgba(255,255,255,.08), transparent 70%);
}
.wwd .container{ position: relative; z-index: 1; }

.wwd-head{ text-align: center; margin-bottom: 40px; }
.wwd-head .section-sub-title{
    margin-bottom: 0;
    font-size: 16px;
    font-weight: 600;
    color: #fff !important;
    border-radius: 10px;
    background: rgba(255,255,255,.15) !important;
    border: 1px solid rgba(255,255,255,.25);
    padding: 12px 24px 12px 38px;
}
.wwd-head .section-sub-title::before{
    background: #fff !important;
    left: 22px;
}

/* ---- Tabs ---- */
.wwd-tabs{
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
    list-style: none;
    padding: 8px;
    margin: 0 auto 40px;
    width: fit-content;
    max-width: 100%;
    border: none;
    background: rgba(255,255,255,.08);
    border-radius: 100px;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}
.wwd-tabs .nav-link{
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: var(--accent-font);
    font-size: 17px;
    line-height: 1.2em;
    color: #fff;
    background: transparent;
    border: none;
    border-radius: 100px;
    padding: 14px 26px;
    transition: all .35s ease;
}
.wwd-tabs .nav-link .wwd-num{
    width: 26px; height: 26px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    transition: all .35s ease;
}
.wwd-tabs .nav-link:hover{ background: rgba(255,255,255,.12); }
.wwd-tabs .nav-link.active{
    background: #004670;
    box-shadow: 0 8px 20px rgba(0,142,126,.4);
}
.wwd-tabs .nav-link.active .wwd-num{
    background: #fff;
    color: var(--accent-color);
}

/* ---- Card ---- */
.wwd-card{
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    background: #fff;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0,0,0,.3);
}
.wwd-image{
    position: relative;
    width: 46%;
    min-height: 460px;
}
.wwd-image figure{
    position: absolute;
    inset: 0;
    margin: 0;
    overflow: hidden;
}
.wwd-image img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .8s ease;
}
.wwd-card:hover .wwd-image img{ transform: scale(1.05); }
.wwd-image::after{
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 55%, rgba(0,54,111,.55) 100%);
    pointer-events: none;
}
.wwd-badge{
    position: absolute;
    left: 24px;
    bottom: 24px;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: var(--primary-color);
    background: #fff;
    border-radius: 100px;
    padding: 10px 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,.2);
}
.wwd-badge::before{
    content: '';
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--accent-color);
}

.wwd-body{
    width: 54%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 50px 50px 50px 46px;
}
.wwd-body h3{
    font-size: 26px;
    line-height: 1.35em;
    color: var(--primary-color);
    margin-bottom: 16px;
}
.wwd-body > p{
    color: var(--text-color);
    margin-bottom: 24px;
}
.wwd-list{
    list-style: none;
    margin: 0 0 32px;
    padding: 0;
    display: grid;
    gap: 14px;
}
.wwd-list li{
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 18px;
    line-height: 1.5em;
    color: var(--primary-color);
    background: #f1f7f6;
    border-left: 4px solid var(--accent-color);
    border-radius: 12px;
    transition: transform .3s ease, background .3s ease;
}
.wwd-list li:hover{
    transform: translateX(6px);
    background: #e6f3f1;
}
.wwd-list li::before{
    content: '\2713';
    flex: 0 0 24px;
    width: 24px; height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    background: var(--accent-color);
    border-radius: 50%;
    margin-top: 1px;
}

/* ---- Tab switch animation ---- */
.wwd .tab-pane.active .wwd-card{ animation: wwdFade .5s ease; }
@keyframes wwdFade{
    from{ opacity: 0; transform: translateY(16px); }
    to{ opacity: 1; transform: none; }
}

/* ---- Responsive ---- */
@media (max-width: 991px){
    .wwd{ padding: 60px 0; }
    .wwd-tabs{ border-radius: 24px; gap: 8px; }
    .wwd-tabs .nav-link{ font-size: 15px; padding: 12px 18px; }
    .wwd-image, .wwd-body{ width: 100%; }
    .wwd-image{ min-height: 300px; }
    .wwd-body{ padding: 30px 24px; }
    .wwd-body h3{ font-size: 21px; }
}
@media (max-width: 575px){
    .wwd-tabs{ width: 100%; flex-direction: column; }
    .wwd-tabs .nav-link{ width: 100%; justify-content: flex-start; }
    .wwd-image{ min-height: 240px; }
    .wwd-list li{ padding: 13px 14px; }
}
</style>

<div class="wwd">
    <div class="container">

        <div class="wwd-head">
            <span class="section-sub-title wow fadeInUp">What We Do</span>
        </div>

        <div class="tab-content wow fadeInUp" data-wow-delay="0.2s" id="WhatWetab">

            <!-- Tabs -->
            <ul class="nav nav-tabs wwd-tabs" id="mytab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="interior-tab" data-bs-toggle="tab" data-bs-target="#interior" type="button" role="tab" aria-controls="interior" aria-selected="true"><span class="wwd-num">1</span>Kidney Disease Management</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="treatment-tab" data-bs-toggle="tab" data-bs-target="#treatment" type="button" role="tab" aria-controls="treatment" aria-selected="false"><span class="wwd-num">2</span>Dialysis And CRRT Care</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="waterproofing-tab" data-bs-toggle="tab" data-bs-target="#waterproofing" type="button" role="tab" aria-controls="waterproofing" aria-selected="false"><span class="wwd-num">3</span>Kidney Transplant Support</button>
                </li>
            </ul>

            <!-- Tab 1 -->
            <div class="tab-pane fade show active" id="interior" role="tabpanel" aria-labelledby="interior-tab">
                <div class="wwd-card">
                    <div class="wwd-image">
                        <figure><img src="images/KidneyDiseaseManagement.png" alt="Kidney Disease Management - NephroCare"></figure>
                        <span class="wwd-badge">Kidney Disease Management</span>
                    </div>
                    <div class="wwd-body">
                        <h3>Personalised treatment plans that protect kidney function, control complications, and help you stay healthy longer.</h3>
                        <p>Comprehensive management of chronic kidney disease, acute kidney injury, glomerular diseases, hypertension, and electrolyte disorders with regular monitoring.</p>
                        <ul class="wwd-list">
                            <li>Early detection and long-term care plans for chronic kidney disease patients.</li>
                            <li>Careful control of blood pressure, electrolytes, and kidney injury complications</li>
                        </ul>
                        <div><a href="contact.php" class="btn-default">Learn More</a></div>
                    </div>
                </div>
            </div>

            <!-- Tab 2 -->
            <div class="tab-pane fade" id="treatment" role="tabpanel" aria-labelledby="treatment-tab">
                <div class="wwd-card">
                    <div class="wwd-image">
                        <figure><img src="images/DialysisAndCRRTCare.png" alt="Dialysis and CRRT Care - NephroCare"></figure>
                        <span class="wwd-badge">Dialysis And CRRT Care</span>
                    </div>
                    <div class="wwd-body">
                        <h3>Safe, comfortable dialysis and critical care support designed to stabilise patients and protect kidney recovery</h3>
                        <p>Hemodialysis, peritoneal dialysis, and CRRT for critically ill patients with strict safety protocols, vigilant monitoring, and compassionate attention.</p>
                        <ul class="wwd-list">
                            <li>Hemodialysis and peritoneal dialysis tailored to each patient's condition and lifestyle.</li>
                            <li>Round-the-clock CRRT support for critically ill patients with acute kidney failure</li>
                        </ul>
                        <div><a href="contact.php" class="btn-default">Learn More</a></div>
                    </div>
                </div>
            </div>

            <!-- Tab 3 -->
            <div class="tab-pane fade" id="waterproofing" role="tabpanel" aria-labelledby="waterproofing-tab">
                <div class="wwd-card">
                    <div class="wwd-image">
                        <figure><img src="images/KidneyTransplantSupport.png" alt="Kidney Transplant Support - NephroCare"></figure>
                        <span class="wwd-badge">Kidney Transplant Support</span>
                    </div>
                    <div class="wwd-body">
                        <h3>Guiding patients and families through every stage of kidney transplantation, from evaluation to lifelong follow-up</h3>
                        <p>Complete renal transplant care including donor and recipient evaluation, post-transplant monitoring, immunosuppression management, and prompt treatment of complications.</p>
                        <ul class="wwd-list">
                            <li>Thorough donor and recipient evaluation before transplantation for safer, better outcomes</li>
                            <li>Lifelong post-transplant follow-up to protect graft function and overall health</li>
                        </ul>
                        <div><a href="contact.php" class="btn-default">Learn More</a></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
    <!-- What We Do Section End -->

    <!-- How It Work Section Start -->
    <div class="how-it-work">
        <div class="container">
            <div class="row section-row">
                <div class="col-xl-12">
                    <div class="section-title section-title-center">
                        <span class="section-sub-title wow fadeInUp">How It Works</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Your Kidney Care <span>Journey Explained</span></h2>
                        <!--<p class="wow fadeInUp" data-wow-delay="0.2s">Getting expert nephrology care is simple. Follow these three steps to book your consultation, receive an accurate diagnosis, and begin a personalised treatment plan today.</p>-->
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="how-work-item-list">
                        <div class="how-work-item wow fadeInUp">
                            <div class="how-work-item-step-no"><span>Step 01</span></div>
                            <div class="how-work-item-image">
                                <figure><img src="images/BookYourAppointment.png" alt="Book your appointment - NephroCare"></figure>
                            </div>
                            <div class="how-work-item-content">
                                <h3>Book Your Appointment</h3>
                                <!--<p>Call us or use the online form to schedule a convenient consultation slot.</p>-->
                            </div>
                        </div>

                        <div class="how-work-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="how-work-item-step-no"><span>Step 02</span></div>
                            <div class="how-work-item-image">
                                <figure><img src="images/ConsultationandDiagnosis.png" alt="Consultation and diagnosis - NephroCare"></figure>
                            </div>
                            <div class="how-work-item-content">
                                <h3>Consultation and Diagnosis</h3>
                                <!--<p>Dr. Jain reviews your history, orders essential tests, and explains your kidney condition clearly.</p>-->
                            </div>
                        </div>

                        <div class="how-work-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="how-work-item-step-no"><span>Step 03</span></div>
                            <div class="how-work-item-image">
                                <figure><img src="images/PersonalisedTreatment.png" alt="Personalised treatment - NephroCare"></figure>
                            </div>
                            <div class="how-work-item-content">
                                <h3>Personalised Treatment And Follow-Up</h3>
                                <!--<p>Receive a tailored treatment plan, ongoing monitoring, and dependable follow-up support for lasting kidney health.</p>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- How It Work Section End -->

    <!-- Our Faqs Section Start -->
    <div class="our-faqs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-6">
                <div class="faq-image-box wow fadeInUp">
                    <div class="faq-image-box-1">
                        <div class="faq-image-1">
                            <figure class="image-anime">
                                <img src="images/faq-image-1.png" alt="Faq image - NephroCare">
                            </figure>
                        </div>

                        <div class="contact-us-circle">
                            <a href="contact.php">
                                <img src="images/contact-us-circle.png" alt="Contact us">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="faq-content">
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Frequently Asked Questions</span>
                        <!--<h2 class="text-anime-style-3" data-cursor="-opaque">Frequently Asked Questions <span>About Kidney Care Treatment</span></h2>-->
                    </div>

                    <div class="faq-accordion" id="accordion">
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Q1. What does a nephrologist treat?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>A nephrologist diagnoses and treats diseases of the kidneys, including chronic kidney disease, acute kidney injury, kidney stone-related damage, glomerular disorders, hypertension, and electrolyte imbalances. Nephrologists also manage dialysis and care for kidney transplant patients.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Q2. When should I see a nephrologist?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Consult a nephrologist if you have foamy urine, swelling in the feet or face, blood in urine, persistent high blood pressure, reduced urine output, or abnormal kidney function tests. People with diabetes or hypertension should get regular kidney screening.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Q3. Can kidney disease be reversed?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Acute kidney injury can often recover with prompt treatment. Chronic kidney disease usually cannot be reversed, but early diagnosis and proper management can slow its progression and protect remaining kidney function.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    Q4. Which tests are needed to check kidney health?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Common tests include serum creatinine, eGFR, urine routine and albumin-to-creatinine ratio, blood pressure monitoring, and ultrasound. Dr. Jain may advise a kidney biopsy for selected cases.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                            <h2 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    Q5. How can I book an appointment with Dr. Akash Jain?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Call 8800110084 or 8800110086, or fill in the appointment form on this website. Our team will confirm your slot at Yatharth Super Speciality Hospital, Noida Extension.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== FAQs: one dark-teal theme, identical on laptop and mobile ===== */
.our-faqs{
    background: #082F2E !important;
    background-image: none !important;
    margin: 0 !important;
    padding: 70px 0 !important;
}
.our-faqs .row.align-items-center { align-items: flex-start !important; }
.our-faqs .col-xl-6:first-child { align-self: flex-start !important; }

/* --- Image --- */
.our-faqs .faq-image-box{display:block !important;width:100% !important;max-width:100% !important;margin:0 !important;padding:0 !important}
.our-faqs .faq-image-box-1{position:relative;width:100% !important;max-width:100% !important;margin:0 !important;padding:0 !important}
.our-faqs .faq-image-1{width:100% !important;margin:0 !important;padding:0 !important;border-radius:20px;overflow:hidden;background:#0d4a47;box-shadow:0 8px 25px rgba(0,0,0,.3)}
.our-faqs .faq-image-1 figure{width:100% !important;height:auto !important;margin:0 !important;border-radius:20px;overflow:hidden}
.our-faqs .faq-image-1 figure img{display:block;width:100% !important;height:auto !important;aspect-ratio:auto !important;object-fit:contain !important}
.our-faqs .contact-us-circle{position:absolute !important;top:auto !important;left:auto !important;right:20px !important;bottom:20px !important;width:100px;height:100px;margin:0 !important;z-index:2}
.our-faqs .contact-us-circle a,.our-faqs .contact-us-circle img{display:block;width:100%;height:100%}

/* --- Small heading pill --- */
.our-faqs .section-title .section-sub-title{
    color:#fff !important;
    background:rgba(255,255,255,.12) !important;
    border:1px solid rgba(255,255,255,.25);
    border-radius:10px;
}
.our-faqs .section-title .section-sub-title::before{background:#F5B83D !important}
.our-faqs .section-title h2{color:#fff}
.our-faqs .section-title h2 span{color:#F5B83D}

/* --- Accordion list --- */
.our-faqs .faq-accordion{display:flex;flex-direction:column;gap:14px;margin:28px 0 0 !important;padding:0 !important;background:transparent !important;border:0 !important;box-shadow:none !important}

/* --- Each question = card --- */
.our-faqs .faq-accordion .accordion-item{
    margin:0 !important;padding:0 !important;
    background:rgba(255,255,255,.07) !important;
    border:1px solid rgba(255,255,255,.18) !important;
    border-radius:16px !important;
    box-shadow:none !important;
    overflow:hidden;
    transition:background .3s ease,border-color .3s ease;
}
.our-faqs .faq-accordion .accordion-item:hover{background:rgba(255,255,255,.11) !important}
.our-faqs .faq-accordion .accordion-item:has(.accordion-button:not(.collapsed)){
    background:rgba(255,255,255,.12) !important;
    border-color:#F5B83D !important;
}
.our-faqs .faq-accordion .accordion-item::before,
.our-faqs .faq-accordion .accordion-item::after,
.our-faqs .faq-accordion .accordion-collapse::before,
.our-faqs .faq-accordion .accordion-collapse::after,
.our-faqs .faq-accordion .accordion-body::before,
.our-faqs .faq-accordion .accordion-body::after,
.our-faqs .faq-accordion .accordion-button::before{display:none !important;content:none !important}
.our-faqs .faq-accordion .accordion-header{margin:0 !important}

/* --- Question --- */
.our-faqs .faq-accordion .accordion-button{
    display:flex !important;align-items:center;justify-content:space-between;gap:14px;
    width:100%;min-height:68px;padding:16px 20px !important;
    background:transparent !important;border:0 !important;border-radius:0 !important;box-shadow:none !important;
    font-size:18px;line-height:1.4;font-weight:600;
    color:#fff !important;text-align:left;white-space:normal;word-break:break-word;
}
.our-faqs .faq-accordion .accordion-button:not(.collapsed){color:#F5B83D !important}

/* + / - icon: yellow circle, dark symbol */
.our-faqs .faq-accordion .accordion-button::after{
    content:'+' !important;
    position:static !important;
    flex:0 0 36px;width:36px;height:36px;margin:0 !important;
    border-radius:50%;
    background:#F5B83D !important;background-image:none !important;
    color:#082F2E !important;
    font-family:inherit !important;
    font-size:22px;font-weight:600;line-height:36px;text-align:center;
    transform:none !important;
}
.our-faqs .faq-accordion .accordion-button:not(.collapsed)::after{content:'\2212' !important;background-image:none !important}

/* --- Answer: light text on dark card, padded --- */
.our-faqs .faq-accordion .accordion-collapse{background:transparent !important}
.our-faqs .faq-accordion .accordion-body{padding:0 20px 20px !important;background:transparent !important;border:0 !important}
.our-faqs .faq-accordion .accordion-body p{
    margin:0;padding-top:14px;
    border-top:1px solid rgba(255,255,255,.2);
    color:#e6f4f2 !important;
    font-size:15px;line-height:1.75;opacity:1 !important;word-break:break-word;
}

@media (max-width:991px){
    .our-faqs{padding:50px 0 !important}
    .our-faqs .faq-image-box{margin-bottom:30px !important}
}
@media (max-width:575px){
    .our-faqs{padding:40px 0 !important}
    .our-faqs .faq-accordion .accordion-button{padding:14px 16px !important;font-size:16px;min-height:60px}
    .our-faqs .faq-accordion .accordion-button::after{flex:0 0 32px;width:32px;height:32px;line-height:32px;font-size:20px}
    .our-faqs .faq-accordion .accordion-body{padding:0 16px 16px !important}
    .our-faqs .faq-accordion .accordion-body p{font-size:14px}
    .our-faqs .contact-us-circle{width:80px;height:80px;right:12px !important;bottom:12px !important}
}
</style>
    <!-- Our Faqs Section End -->

    <!-- Our Testimonials Section Start -->
<style>
/* =====================================================================
   TESTIMONIALS - full width, no image
   Base styles = tablet / mobile.  The desktop block further down beats
   css/fit-screen-v4.css (which builds the old image + slider grid).
   ===================================================================== */
.our-testimonials.light-section{
    background: #D8F0EA !important;
    background-image: none !important;
    margin: 0;
    padding: 64px 0;
}

/* ---------- Heading ---------- */
.our-testimonials .section-row{ margin-bottom: 32px; }
.our-testimonials .section-title{ margin-bottom: 0; text-align: center; }
.our-testimonials .section-title h2{ font-size: 34px; line-height: 1.2; color: #082F2E; text-align: center; }
.our-testimonials .section-title h2 span{ color: #0E7C74; }

/* ---------- Slider: plain, full width ---------- */
.our-testimonials .testimonial-slider{
    position: relative;
    width: 100%;
    background: none;
    border: 0;
    box-shadow: none;
    padding: 0;
    height: auto;
}
.our-testimonials .testimonial-slider .swiper{
    overflow: hidden;
    cursor: grab;
    height: auto;
    padding: 12px 8px 74px;      /* bottom space holds the arrows */
    margin: -12px -8px 0;
}
/* NO width / margin overrides: Swiper sets slide widths itself */
.our-testimonials .testimonial-slider .swiper-slide{ height: auto; display: flex; }

/* ---------- Review card ---------- */
.our-testimonials .testimonial-item{
    position: relative;
    flex: 1 1 auto;
    height: auto;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    gap: 14px;
    background: #fff;
    border: 0;
    border-radius: 24px;
    padding: 28px 26px 22px;
    box-shadow: 0 14px 36px rgba(8, 47, 46, .10);
    overflow: hidden;
    transition: transform .3s ease, box-shadow .3s ease;
}
.our-testimonials .testimonial-item:hover{
    transform: translateY(-6px);
    box-shadow: 0 22px 46px rgba(8, 47, 46, .16);
}
/* teal accent bar + big faded quote mark */
.our-testimonials .testimonial-item::before{
    content: '';
    position: absolute;
    left: 0; top: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, #0E7C74, #F5B83D);
}
.our-testimonials .testimonial-item::after{
    content: '\201C';
    position: absolute;
    top: 14px; right: 22px;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 96px;
    line-height: 1;
    color: #0E7C74;
    opacity: .13;
    pointer-events: none;
}
.our-testimonials .testimonial-item-rating i{ color: #F5B83D; font-size: 16px; margin-right: 2px; }
.our-testimonials .testimonial-item-body{ display: flex; flex-direction: column; flex: 1 1 auto; gap: 16px; }
.our-testimonials .testimonial-item-content{ flex: 1; }
.our-testimonials .testimonial-item-content p{
    margin: 0;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.7;
    color: #29403f;
}
.our-testimonials .testimonial-item-author{
    border-top: 1px solid #E1ECE9;
    padding: 14px 0 0;
    margin: 0;
}
.our-testimonials .testimonial-item-author h2{ margin: 0; font-size: 18px; font-weight: 600; color: #082F2E; }
.our-testimonials .testimonial-item-author p{ font-size: 13px; margin: 3px 0 0; color: #5b7473; }

/* ---------- Arrows: centred under the cards ---------- */
.our-testimonials .testimonial-btn{
    position: absolute;
    left: 0; right: 0; bottom: 8px;
    margin: 0;
    justify-content: center;
    gap: 14px;
    z-index: 3;
}
.our-testimonials .testimonial-slider .testimonial-button-next,
.our-testimonials .testimonial-slider .testimonial-button-prev{
    width: 46px;
    height: 46px;
    border-radius: 50%;
    border: 0;
    background: #fff;
    box-shadow: 0 8px 20px rgba(8, 47, 46, .12);
    pointer-events: auto;
    cursor: pointer;
}
.our-testimonials .testimonial-slider .testimonial-button-next:hover,
.our-testimonials .testimonial-slider .testimonial-button-prev:hover{
    background: #0E7C74;
}

/* ---------- Tablet / mobile ---------- */
@media (max-width: 991px){
    .our-testimonials.light-section{ padding: 50px 0; }
}
@media (max-width: 767px){
    .our-testimonials.light-section{ padding: 40px 0; }
    .our-testimonials .section-row{ margin-bottom: 24px; }
    .our-testimonials .section-title h2{ font-size: 26px; }
    .our-testimonials .testimonial-item{ padding: 24px 18px 18px; }
}

/* =====================================================================
   DESKTOP (>= 992px): beat css/fit-screen-v4.css
   Old layout = 2-column grid (bean image left, slider right).
   New layout = 1 column: heading on top, 3 cards underneath.
   ===================================================================== */
@media (min-width: 992px){
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section > .container{
        grid-template-columns: minmax(0, 1fr) !important;
        grid-template-rows: auto auto !important;
        align-content: center !important;
        row-gap: clamp(18px, 4vh, 44px) !important;
    }
    /* heading: centred, full width */
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .section-row{
        grid-column: 1 !important;
        grid-row: 1 !important;
        text-align: center !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .section-title h2{
        text-align: center !important;
        font-size: clamp(28px, 6vh, 52px) !important;
        color: var(--ink) !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .section-title h2 span{
        color: var(--teal) !important;
    }
    /* slider column: whole width, second row */
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section > .container > .row:not(.section-row) > .testimonial-col{
        grid-column: 1 !important;
        grid-row: 2 !important;
        align-self: center !important;
        justify-self: stretch !important;
        width: 100% !important;
        min-width: 0 !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .testimonial-slider .swiper{
        padding: 14px 10px clamp(60px, 10vh, 84px) !important;
        margin: -14px -10px 0 !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .testimonial-btn{
        left: 0 !important; right: 0 !important;
        bottom: 6px !important;
        margin: 0 !important;
        justify-content: center !important;
    }
    /* cards: equal height, no staggered middle card */
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .swiper-slide{
        display: flex !important;
        height: auto !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .swiper-slide:nth-child(2n) .testimonial-item,
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .testimonial-item{
        margin-top: 0 !important;
        flex: 1 1 auto !important;
        height: auto !important;
        border-radius: clamp(18px, 3vh, 26px) !important;
        padding: clamp(18px, 3.2vh, 30px) clamp(18px, 2vw, 28px) clamp(14px, 2.4vh, 22px) !important;
        box-shadow: 0 14px 36px rgba(8, 47, 46, .10) !important;
    }
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .testimonial-item-content p{
        display: -webkit-box !important;
        -webkit-box-orient: vertical !important;
        -webkit-line-clamp: 6 !important;
        overflow: hidden !important;
    }
}
@media (min-width: 992px) and (max-height: 700px){
    body:not(#fit):has(.hero-video-section) .our-testimonials.light-section .testimonial-item-content p{ -webkit-line-clamp: 4 !important; }
}
</style>

<div class="our-testimonials light-section">
    <div class="container">
        <div class="row section-row">
            <div class="col-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Testimonials</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">What Our <span>Patients Say</span></h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 testimonial-col">
                <?php include __DIR__ . '/includes/testimonial-slider.php'; ?>
            </div>
        </div>
    </div>
</div>

<!-- Keep AFTER your main JS files (swiper + your own script): 3 / 2 / 1 cards per view -->
<script>
window.addEventListener('load', function () {
    var el = document.querySelector('.our-testimonials .testimonial-slider .swiper');
    var s  = el && el.swiper;            // the slider your JS already started
    if (!s) return;

    function cardsPerView() {
        var w = window.innerWidth;
        return w >= 1200 ? 3 : (w >= 768 ? 2 : 1);
    }

    function apply() {
        var n = cardsPerView();
        if (s.params.slidesPerView === n && s.params.spaceBetween === 24) return;

        s.params.slidesPerView = n;
        s.params.spaceBetween  = 24;
        s.params.breakpoints   = {};     // stop old breakpoints overriding this

        if (s.params.loop && s.loopDestroy) { s.loopDestroy(); s.loopCreate(); }
        s.update();
    }

    apply();
    window.addEventListener('resize', apply);
});
</script>
    <!-- Our Testimonials Section End -->

    <!-- Our Blog Section Start -->
    <div class="our-blog">
    <div class="container">
        <div class="row section-row">
            <div class="col-xl-12">
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Latest Blogs</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Kidney Health Insights and <span>Expert Nephrology Advice</span></h2>
                </div>
            </div>
        </div>

        <div class="row" id="home-blog-row">
            <!-- Blog card -->
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp">
                    <div class="post-featured-image">
                        <a href="blog-details.php?slug=early-signs-of-kidney-disease">
                            <figure>
                                <img src="images/blog-1.jpg" alt="Early Signs of Kidney Disease You Should Never Ignore">
                            </figure>
                        </a>
                    </div>
                    <div class="post-item-body">
                        <div class="post-item-content">
                            <h2><a href="blog-details.php?slug=early-signs-of-kidney-disease">Early Signs of Kidney Disease You Should Never Ignore</a></h2>
                        </div>
                        <div class="post-item-btn">
                            <a href="blog-details.php?slug=early-signs-of-kidney-disease" class="readmore-btn" aria-label="Read More">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog card end -->

            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                    <div class="post-featured-image">
                        <a href="blog-details.php?slug=your-second-post">
                            <figure><img src="images/blog-2.jpg" alt="Second blog title"></figure>
                        </a>
                    </div>
                    <div class="post-item-body">
                        <div class="post-item-content">
                            <h2><a href="blog-details.php?slug=your-second-post">Second blog title goes here</a></h2>
                        </div>
                        <div class="post-item-btn">
                            <a href="blog-details.php?slug=your-second-post" class="readmore-btn" aria-label="Read More">Read More</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="post-featured-image">
                        <a href="blog-details.php?slug=your-third-post">
                            <figure><img src="images/blog-3.jpg" alt="Third blog title"></figure>
                        </a>
                    </div>
                    <div class="post-item-body">
                        <div class="post-item-content">
                            <h2><a href="blog-details.php?slug=your-third-post">Third blog title goes here</a></h2>
                        </div>
                        <div class="post-item-btn">
                            <a href="blog-details.php?slug=your-third-post" class="readmore-btn" aria-label="Read More">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* BLOG-IMG-FIT: image box = image size (no grey bars), overrides css/fit-screen-v4.css */
@media (min-width: 992px) {
  body:not(#fit):has(.hero-video-section) .our-blog,
  body:not(#fit):has(.hero-video-section) .our-blog > .container { height: auto !important; min-height: 0 !important; }
  body:not(#fit):has(.hero-video-section) .our-blog #home-blog-row { grid-template-rows: auto auto !important; align-items: start !important; }
  body:not(#fit):has(.hero-video-section) .our-blog .post-item { height: auto !important; align-self: start !important; }
  body:not(#fit):has(.hero-video-section) .our-blog #home-blog-row > :not(:first-child) .post-item { align-items: flex-start !important; }
  body:not(#fit):has(.hero-video-section) .our-blog .post-featured-image,
  body:not(#fit):has(.hero-video-section) .our-blog #home-blog-row > :not(:first-child) .post-featured-image {
      position: relative !important;
      flex: 0 0 42% !important;
      height: auto !important;
      min-height: 0 !important;
      background: transparent !important;
  }
  body:not(#fit):has(.hero-video-section) .our-blog #home-blog-row > :first-child .post-featured-image { flex: 0 0 auto !important; }
  body:not(#fit):has(.hero-video-section) .our-blog .post-featured-image a,
  body:not(#fit):has(.hero-video-section) .our-blog .post-featured-image figure {
      position: static !important;
      inset: auto !important;
      width: 100% !important;
      height: auto !important;
      display: block !important;
  }
  body:not(#fit):has(.hero-video-section) .our-blog .post-featured-image img {
      width: 100% !important;
      height: auto !important;
      aspect-ratio: auto !important;
      object-fit: contain !important;
      display: block !important;
  }
}
/* all screen sizes: no grey behind the image */
.our-blog .post-featured-image { background: transparent !important; }
.our-blog .post-featured-image figure img { height: auto !important; aspect-ratio: auto !important; object-fit: contain !important; }

/* ===== Latest Blogs: same style as Our Services cards ===== */
.our-blog .post-item {
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    margin-bottom: 30px;
    transition: transform .3s ease, box-shadow .3s ease;
}
.our-blog .post-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14);
}

/* Image: fully visible, no overlay, no cropping */
.our-blog .post-featured-image { margin: 0; background: #eef3f6; }
.our-blog .post-featured-image a { display: block; cursor: pointer; }
.our-blog .post-featured-image figure {
    position: relative;
    width: 100%;
    height: auto;
    margin: 0;
    overflow: hidden;
}
.our-blog .post-featured-image figure::before,
.our-blog .post-featured-image figure::after { display: none; }
.our-blog .post-featured-image figure img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: auto;
    object-fit: contain;
    transition: transform .5s ease;
}
.our-blog .post-item:hover .post-featured-image img { transform: scale(1.04); }
/* Body: title left, arrow right */
.our-blog .post-item-body {
    position: static;
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 14px;
    width: 100%;
    padding: 18px 22px;
    min-height: 78px;
    margin: 0;
    margin-top: auto;
    background: transparent;
}
.our-blog .post-item-content {
    flex: 1 1 auto !important;
    width: auto !important;
    min-width: 0;
    margin: 0;
    padding: 0;
}
.our-blog .post-item-content h2 {
    margin: 0;
    font-size: 20px;
    line-height: 1.3;
    font-weight: 600;
}
.our-blog .post-item-content h2 a { color: #0b2a4a; text-decoration: none; }
.our-blog .post-item-content h2 a:hover { color: #008e7e; }

/* Arrow button stays on the right */
.our-blog .post-item-btn {
    flex: 0 0 38px !important;
    width: 38px !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Read More becomes a green circle arrow */
.our-blog .post-item-btn { flex: 0 0 38px; margin: 0; }
.our-blog .readmore-btn {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    padding: 0;
    border-radius: 50%;
    background: #008e7e;
    color: transparent;
    font-size: 0;
    text-decoration: none;
    transition: transform .3s ease;
}
.our-blog .readmore-btn::before { content: none; }
.our-blog .readmore-btn::after {
    content: '\2192';
    display: block;
    color: #fff;
    font-size: 18px;
    line-height: 1;
}
.our-blog .post-item:hover .readmore-btn { transform: rotate(-45deg); }

@media (max-width: 575px) {
    .our-blog .post-item-body { padding: 14px 16px; min-height: 64px; }
    .our-blog .post-item-content h2 { font-size: 18px; }
}
</style>
    <!-- Our Blog Section End -->

<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '
    <!-- Live database data for the homepage (runs after function.js so the
         service swiper is already initialized before we swap its slides) -->
    <script src="js/dynamic-home-services.js?v=20260924c"></script>
    <script src="js/dynamic-home-blogs.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>