<?php
$pageTitle = 'About Dr. Akash Jain, Nephrologist | NephroCare';
$pageDesc  = 'Meet nephrologist Dr. Akash Jain and the NephroCare team. Learn about our experience and patient-first approach to kidney care.';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

<!-- Page Header Start (full-screen banner) -->
<div class="page-header dark-section ab-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <nav class="wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About us</li>
                        </ol>
                    </nav>
                    <h1 class="text-anime-style-3" data-cursor="-opaque">About us</h1>
                    <p class="ab-lead">Dr. Akash Jain is a consultant nephrologist and kidney transplant physician at Yatharth Super Speciality Hospital, Noida Extension.</p>
                    <div class="ab-actions">
                        <a href="online-consultation.php" class="btn-default">Book online consultation</a>
                        <a href="#about-profile" class="ab-link">Meet the doctor</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="#about-profile" class="ab-scroll" aria-label="Scroll to the doctor profile"></a>
</div>
<!-- Page Header End -->

<!-- About Us Section Start -->
<!-- About Us Start -->
<section class="about-us nc-about" id="about-profile">
    <div class="container">
        <div class="row align-items-center nc-about-row">

            <!-- Portrait column -->
            <div class="col-lg-5">
                <div class="nc-portrait wow fadeInUp">
                    <figure class="nc-portrait-photo">
                        <img src="images/about.png" alt="Dr. Akash Jain, Consultant Nephrologist and Kidney Transplant Physician">
                    </figure>

                    <div class="nc-portrait-plate">
                        <strong>Yatharth Super Speciality Hospital</strong>
                        <span>Sector-1, Noida Extension</span>
                    </div>
                </div>
            </div>

            <!-- Content column -->
            <div class="col-lg-7">
                <div class="nc-content wow fadeInUp" data-wow-delay="0.2s">

                    <header class="nc-intro">
                        <h2 class="nc-name">Dr. Akash Jain</h2>
                        <p class="nc-role">Consultant – Nephrology &amp; Kidney Transplant</p>
                        <p class="nc-quals">MBBS, MD (Internal Medicine), DrNB (Nephrology)</p>
                    </header>

                    <p class="nc-bio">
                        Dr. Akash Jain is a highly skilled nephrologist with over 12 years of clinical experience in the management of complex kidney diseases, dialysis, and kidney transplantation. Trained at Sir Ganga Ram Hospital, New Delhi, he has extensive experience in managing critically ill renal patients and performing advanced nephrology procedures, providing evidence-based and patient-centric care focused on better clinical outcomes.

                    </p>
                    <!-- <p class="nc-bio">
                        He is proficient in kidney biopsy, tunneled dialysis catheter insertion, hemodialysis, peritoneal dialysis, CRRT, and renal transplant care. Known for his evidence-based approach and patient-centric care, Dr. Jain is committed to delivering comprehensive renal care with excellent clinical outcomes.
                    </p> -->

                    <div class="nc-details">
                        <!-- Experience timeline -->
                        <div class="nc-block nc-experience">
                            <h3 class="nc-block-title">Previous Experience</h3>
                            <ol class="nc-timeline">
                                <li>
                                    <span class="nc-tl-role">Consultant – Nephrology &amp; Kidney Transplant</span>
                                    <span class="nc-tl-place">Yatharth Super Speciality Hospital, Greater Noida</span>
                                </li>
                                <li>
                                    <span class="nc-tl-role">Associate Consultant – Nephrology &amp; Kidney Transplant</span>
                                    <span class="nc-tl-place">Max Hospital, Noida</span>
                                </li>
                                <li>
                                    <span class="nc-tl-role">Associate Consultant – Nephrology &amp; Kidney Transplant</span>
                                    <span class="nc-tl-place">Jaypee Hospital, Noida</span>
                                </li>
                                <li>
                                    <span class="nc-tl-role">Consultant – Nephrology &amp; Kidney Transplant</span>
                                    <span class="nc-tl-place">Apollo Spectra Hospital, Greater Noida</span>
                                </li>
                                <li>
                                    <span class="nc-tl-role">Assistant Professor</span>
                                    <span class="nc-tl-place">Ruxmaniben Deepchand Gardi Medical College, Ujjain</span>
                                </li>
                            </ol>
                        </div>

                        <!-- Education -->
                        <div class="nc-block nc-education">
                            <h3 class="nc-block-title">Education</h3>
                            <dl class="nc-edu-list">
                                <div>
                                    <dt>2023</dt>
                                    <dd>DrNB (Nephrology)</dd>
                                </div>
                                <div>
                                    <dt>2019</dt>
                                    <dd>MD (Internal Medicine)</dd>
                                </div>
                                <div>
                                    <dt>2014</dt>
                                    <dd>MBBS</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!--<div class="nc-actions">-->
                    <!--    <a href="contact.php" class="btn-default">Book an Appointment</a>-->
                    <!--</div>-->
                </div>
            </div>

        </div>
    </div>
</section>
<!-- About Us End -->
<style>
/* ==========================================================
   About section – Dr. Akash Jain
   Everything is scoped under .nc-about so it won't clash with
   the theme. Colours follow the hospital branding.
   Spacing: no margin, only 20px top & bottom padding.
   ========================================================== */

.nc-about {
    --nc-blue: #0b5d85;
    --nc-blue-dark: #083f5b;
    --nc-orange: #f39c1f;
    --nc-ink: #1d2b36;
    --nc-muted: #5d6b76;
    --nc-line: #d9e3ea;
    --nc-tint: #f1f6f9;

    margin: 0 !important;
    padding: 50px 0 !important;     /* overrides theme .about-us padding */
    background: #fff;
}

.nc-about .nc-about-row {
    --bs-gutter-x: 48px;
}

/* ---------- Portrait ---------- */

.nc-portrait {
    position: relative;
    max-width: 440px;
    margin: 0 auto;
    padding: 0 0 28px 28px;
}

/* offset blue panel behind the photo */
.nc-portrait::before {
    content: "";
    position: absolute;
    left: 0;
    top: 28px;
    right: 28px;
    bottom: 0;
    background: var(--nc-blue);
    border-radius: 28px 28px 28px 140px;
    z-index: 0;
}

/* orange accent arc */
.nc-portrait::after {
    content: "";
    position: absolute;
    right: -6px;
    top: -6px;
    width: 120px;
    height: 120px;
    border-top: 6px solid var(--nc-orange);
    border-right: 6px solid var(--nc-orange);
    border-radius: 0 40px 0 0;
    z-index: 0;
}

.nc-portrait-photo {
    position: relative;
    z-index: 1;
    margin: 0;
    aspect-ratio: 4 / 5;
    overflow: hidden;
    border-radius: 28px 28px 28px 140px;
    background: var(--nc-tint);
    box-shadow: 0 24px 48px rgba(8, 63, 91, 0.18);
}

.nc-portrait-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
    display: block;
}

.nc-portrait-plate {
    position: absolute;
    z-index: 2;
    left: 0;
    bottom: 0;
    max-width: calc(100% - 20px);
    padding: 16px 22px;
    background: #fff;
    border-left: 5px solid var(--nc-orange);
    border-radius: 0 14px 14px 0;
    box-shadow: 0 14px 34px rgba(8, 63, 91, 0.2);
}

.nc-portrait-plate strong {
    display: block;
    font-size: 16px;
    line-height: 1.3;
    color: var(--nc-blue-dark);
}

.nc-portrait-plate span {
    display: block;
    margin-top: 2px;
    font-size: 14px;
    color: var(--nc-muted);
}

/* ---------- Intro ---------- */

.nc-about .nc-content {
    margin: 0;
    padding: 0;
}

.nc-intro {
    margin: 0 0 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--nc-line);
}

.nc-about .nc-name {
    margin: 0 0 6px;
    font-size: clamp(32px, 4vw, 44px);
    line-height: 1.1;
    color: var(--nc-blue-dark);
}

.nc-about .nc-role {
    margin: 0 0 4px;
    font-size: 20px;
    font-weight: 600;
    line-height: 1.35;
    color: var(--nc-orange);
}

.nc-about .nc-quals {
    margin: 0;
    font-size: 16px;
    color: var(--nc-muted);
}

.nc-about .nc-bio {
    max-width: 62ch;
    margin: 0 0 10px;
    font-size: 16px;
    line-height: 1.7;
    color: var(--nc-ink);
}

/* ---------- Experience + Education ---------- */

.nc-details {
    display: grid;
    grid-template-columns: 1.45fr 1fr;
    gap: 32px;
    margin: 16px 0 0;
    padding: 24px;
    background: var(--nc-tint);
    border-radius: 20px;
}

.nc-about .nc-block-title {
    margin: 0 0 14px;
    font-size: 20px;
    line-height: 1.2;
    color: var(--nc-blue-dark);
}

/* timeline */
.nc-timeline {
    list-style: none;
    margin: 0;
    padding: 0 0 0 22px;
    position: relative;
}

.nc-timeline::before {
    content: "";
    position: absolute;
    left: 5px;
    top: 8px;
    bottom: 8px;
    width: 2px;
    background: var(--nc-line);
}

.nc-timeline li {
    position: relative;
    margin: 0 0 14px;
    padding: 0;
}

.nc-timeline li:last-child {
    margin-bottom: 0;
}

.nc-timeline li::before {
    content: "";
    position: absolute;
    left: -22px;
    top: 6px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid var(--nc-blue);
}

.nc-timeline li:first-child::before {
    border-color: var(--nc-orange);
}

.nc-tl-role {
    display: block;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
    color: var(--nc-ink);
}

.nc-tl-place {
    display: block;
    margin-top: 2px;
    font-size: 14px;
    line-height: 1.45;
    color: var(--nc-muted);
}

/* education */
.nc-edu-list {
    margin: 0;
}

.nc-edu-list > div {
    display: flex;
    align-items: baseline;
    gap: 16px;
    padding: 12px 0;
    border-bottom: 1px solid var(--nc-line);
}

.nc-edu-list > div:first-child {
    padding-top: 0;
}

.nc-edu-list > div:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.nc-edu-list dt {
    flex: 0 0 52px;
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--nc-blue);
}

.nc-edu-list dd {
    margin: 0;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.4;
    color: var(--nc-ink);
}

/* ---------- Button ---------- */

.nc-actions {
    margin-top: 20px;
}

/* ---------- Responsive ---------- */

@media (max-width: 1199.98px) {
    .nc-about .nc-about-row {
        --bs-gutter-x: 32px;
    }

    .nc-details {
        grid-template-columns: 1fr;
        gap: 24px;
    }
}

@media (max-width: 991.98px) {
    .nc-about {
        padding: 20px 0 !important;
    }

    .nc-portrait {
        max-width: 380px;
        margin-bottom: 30px;
    }
}

@media (max-width: 575.98px) {
    .nc-portrait {
        padding: 0 0 24px 18px;
    }

    .nc-portrait::before {
        top: 18px;
        right: 18px;
        border-radius: 22px 22px 22px 90px;
    }

    .nc-portrait-photo {
        border-radius: 22px 22px 22px 90px;
    }

    .nc-portrait-plate {
        padding: 12px 16px;
    }

    .nc-details {
        padding: 20px 16px;
    }

    .nc-about .nc-role {
        font-size: 18px;
    }
}
</style>
<!-- About Us Section End -->

<!-- Our Approach Section Start -->

<style>
/* ===== Our Approach: new card design, minimal spacing ===== */

/* --- Section spacing: no margin, only 20px top & bottom --- */
.our-approach{
    margin: 0 !important;
    padding: 20px 0 !important;
    background: var(--secondary-color, #eeeeee);
}
.our-approach .container{ padding-left: 15px; padding-right: 15px; }

/* --- Equal height columns --- */
.our-approach .row{
    align-items: stretch;
}
.our-approach .row > [class*="col-"]{
    display: flex;
    flex-direction: column;
}

/* --- Left content: remove the template's big padding --- */
.our-approach .our-approach-content{
    height: auto !important;
    margin: 0 !important;
    padding: 0 !important;
    align-content: flex-start;
}
.our-approach .section-title{ margin-bottom: 20px !important; }
.our-approach .section-title h2{
    font-size: 38px;
    line-height: 1.2em;
    color: #0b2a4a;
}
.our-approach .section-title h2 span{ color: #008e7e; }
.our-approach .section-title p{
    margin-top: 12px;
    margin-bottom: 0;
    color: #dddedf;
    line-height: 1.7;
}

/* --- Card list --- */
.our-approach .approach-item-list{
    display: flex;
    flex-direction: column;
    gap: 16px;
    counter-reset: approach;
}

.our-approach .approach-item{
    position: relative;
    display: block !important;
    margin: 0 !important;
    padding: 20px 22px 20px 78px !important;
    background: #fff;
    border: 0 !important;
    border-left: 4px solid #008e7e !important;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
    transition: transform .3s ease, box-shadow .3s ease;
}
.our-approach .approach-item:last-child{
    margin: 0 !important;
    padding-bottom: 20px !important;
}
.our-approach .approach-item:hover{
    transform: translateY(-5px);
    box-shadow: 0 14px 35px rgba(0, 0, 0, .14);
}

/* numbered circle */
.our-approach .approach-item::before{
    counter-increment: approach;
    content: counter(approach);
    position: absolute;
    left: 20px;
    top: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #008e7e;
    color: #fff;
    font-family: var(--accent-font, inherit);
    font-size: 17px;
    line-height: 40px;
    text-align: center;
}

.our-approach .approach-item-content{
    width: 100% !important;
    margin: 0;
    padding: 0;
}
.our-approach .approach-item-content h3{
    margin: 0 0 6px;
    font-size: 21px;
    line-height: 1.3;
    font-weight: 600;
    color: #0b2a4a;
}
.our-approach .approach-item-content p{
    margin: 0;
    font-size: 15px;
    line-height: 1.6;
    color: #4a5b6a;
}
.our-approach .approach-item-content br{ display: none; }

/* --- Bullets: two-column pills row --- */
.our-approach .approach-item-content ul{
    list-style: none;
    margin: 12px 0 0;
    padding: 12px 0 0;
    border-top: 1px dashed rgba(0, 54, 111, .18);
    display: grid;
    gap: 8px;
}
.our-approach .approach-item-content ul li{
    position: relative;
    margin: 0;
    padding-left: 26px;
    font-size: 14.5px;
    line-height: 1.5;
    color: #2f4152;
}
.our-approach .approach-item-content ul li::before{
    content: '\2713';
    position: absolute;
    left: 0;
    top: 1px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: rgba(0, 142, 126, .12);
    color: #008e7e;
    font-size: 11px;
    font-weight: 700;
    line-height: 18px;
    text-align: center;
}

/* --- Right image: same height as the text side --- */
.our-approach .our-approach-image{
    position: relative;
    flex: 1 1 auto;
    height: 100% !important;
    min-height: 380px;
    border-radius: 20px;
    overflow: hidden;
    background: #dfe8ec;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
}
.our-approach .our-approach-image figure{
    position: absolute;
    inset: 0;
    height: 100% !important;
    margin: 0;
    border-radius: 20px;
    overflow: hidden;
}
.our-approach .our-approach-image figure::before{ display: none !important; }
.our-approach .our-approach-image figure img{
    display: block;
    width: 100% !important;
    height: 100% !important;
    aspect-ratio: auto !important;
    object-fit: cover !important;
    object-position: center;
    transition: transform .6s ease;
}
.our-approach .our-approach-image:hover img{ transform: scale(1.04); }

/* --- Tablet / mobile --- */
@media (max-width: 1199px){
    .our-approach .row > [class*="col-"]{ display: block; }
    .our-approach .our-approach-content{ margin-bottom: 24px !important; }
    .our-approach .our-approach-image{
        height: auto !important;
        min-height: 0;
        aspect-ratio: 16 / 10;
    }
}
@media (max-width: 767px){
    .our-approach .section-title h2{ font-size: 26px; }
    .our-approach .approach-item{ padding: 18px 16px 18px 66px !important; }
    .our-approach .approach-item::before{ left: 14px; top: 18px; width: 36px; height: 36px; line-height: 36px; font-size: 15px; }
    .our-approach .approach-item-content h3{ font-size: 19px; }
    .our-approach .our-approach-image{ aspect-ratio: 4 / 3; }
}
</style>

<div class="our-approach light-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <!-- Our Approach Content Start -->
                <div class="our-approach-content">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <span class="section-sub-title wow fadeInUp">Our Approach</span>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our Evidence-Based, Patient-Centric <span>Approach to Kidney Care</span></h2>
                        <p>We combine modern nephrology, clear communication, and compassion to deliver comprehensive renal care for every patient and family.</p>
                    </div>
                    <!-- Section Title End -->

                    <!-- Our Approach Item List Start -->
                    <div class="approach-item-list">
                        <!-- Our Approach Item Start -->
                        <div class="approach-item wow fadeInUp">
                            <div class="approach-item-content">
                                <h3>Our Mission</h3>
                                <p>Our mission is to deliver accurate, ethical, and accessible kidney care that improves patient outcomes and lives.</p>
                                <ul>
                                    <li>Accurate diagnosis and timely treatment</li>
                                    <li>Ethical, transparent patient communication always</li>
                                    <li>Accessible care for every patient</li>
                                </ul>
                            </div>
                        </div>
                        <!-- Our Approach Item End -->

                        <!-- Our Approach Item Start -->
                        <div class="approach-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="approach-item-content">
                                <h3>Our Vision</h3>
                                <p>Our vision is to be a trusted name in nephrology, known for clinical excellence, compassion, and trust.</p>
                                <ul>
                                    <li>Clinical excellence in every treatment</li>
                                    <li>Advancing kidney care through education</li>
                                    <li>Lifelong trust with every patient</li>
                                </ul>
                            </div>
                        </div>
                        <!-- Our Approach Item End -->

                        <!-- Our Approach Item Start -->
                        <div class="approach-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="approach-item-content">
                                <h3>Our Values</h3>
                                <p>We are guided by integrity, empathy, and scientific rigor, placing patient well-being at the heart of decisions.</p>
                                <ul>
                                    <li>Integrity in every medical decision</li>
                                    <li>Empathy toward patients and families</li>
                                    <li>Evidence-based, scientifically sound treatment choices</li>
                                </ul>
                            </div>
                        </div>
                        <!-- Our Approach Item End -->
                    </div>
                    <!-- Our Approach Item List End -->
                </div>
                <!-- Our Approach Content End -->
            </div>

            <div class="col-xl-6">
                <!-- Our Approach Image Start -->
                <div class="our-approach-image">
                    <figure class="image-anime">
                        <img src="images/our-approach-image.png" alt="Our approach image - NephroCare">
                    </figure>
                </div>
                <!-- Our Approach Image End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Approach Section End -->

<!-- Our Work Section Start -->
<div class="our-work">
    <div class="container">
        <div class="row section-row">
            <div class="col-xl-12">
                <!-- Section Title Start -->
                <div class="section-title section-title-center">
                    <span class="section-sub-title wow fadeInUp">Our Work</span>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Delivering Advanced Kidney Care <span>With Excellent Outcomes</span></h2>
                    <p>Dr. Jain manages kidney conditions and performs nephrology procedures, ensuring safe, effective treatment for patients in critical care, dialysis, and transplant settings.</p>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6 col-lg-5">
                <!-- Our Work Image Box Start -->
                <div class="our-work-image-box wow fadeInUp">
                    <!-- Our Work Image Start -->
                    <div class="our-work-image">
                        <figure>
                            <img src="images/our-work-image.png" alt="Our work image - NephroCare">
                        </figure>
                    </div>
                    <!-- Our Work Image End -->

                    
                    <!-- Work Cta Box End -->
                </div>
                <!-- Our Work Image Box End -->
            </div>

            <div class="col-xl-6 col-lg-7">
                <!-- Work Item List Start -->
                <div class="work-item-list wow fadeInUp">
                    <!-- Work Item Start -->
                    <div class="work-item">
                        <div class="work-item-header">
                            <ul>
                                <li>Clinical Expertise Highlights</li>
                            </ul>
                        </div>
                        <div class="work-item-content">
                            <!-- <h2><span class="counter">250</span>+</h2> -->
                            <p>Kidney biopsy procedures</p>
                            <p>Transplant follow-up care</p>
                        </div>
                    </div>
                    <!-- Work Item End -->

                    <!-- Work Item Start -->
                    <div class="work-item">
                        <div class="work-item-header">
                            <ul>
                                <li>Procedures We Perform</li>
                            </ul>
                        </div>
                        <div class="work-item-content">
                            <!-- <h2><span class="counter">50</span>+</h2> -->
                            <p>Tunneled dialysis catheters</p>
                            <p> Hemodialysis and CRRT</p>
                        </div>
                    </div>
                    <!-- Work Item End -->

                    <!-- Work Item Start -->
                    <div class="work-item">
                        <div class="work-item-header">
                            <ul>
                                <li>Tunneled dialysis catheters</li>
                            </ul>
                        </div>
                        <div class="work-item-content">
                            <!-- <h2><span class="counter">500</span>+</h2> -->
                             <p>Provides long-term vascular access for patients requiring hemodialysis.</p>
                            <p>rted under the skin to reduce infection and displacement risks.</p>
                        </div>
                    </div>
                    <!-- Work Item End -->

                    <!-- Work Item Start -->
                    <div class="work-item">
                        <div class="work-item-header">
                            <ul>
                                <li>Hemodialysis and CRRT</li>
                            </ul>
                        </div>
                        <div class="work-item-content">
                            <!-- <h2><span class="counter">100</span>%</h2> -->
                             <p>Removes waste and excess fluid from blood.  </p>
                            <p>Usually performed intermittently for several hours.</p>
                        </div>
                    </div>
                    <!-- Work Item End -->
                </div>
                <!-- Work Item List End -->
            </div>
        </div>
    </div>
</div>
<!-- Our Work Section End -->

<!-- Intro Video Section Start -->
<!--<div class="intro-video light-section">-->
<!--        <div class="container-fluid">-->
<!--            <div class="row align-items-center">-->
<!--                <div class="col-lg-12">-->
                    <!-- Intro Video Box Start -->
<!--                    <div class="intro-video-box ">-->
                        <!-- Intro Video Content Box Start -->
                        
                        <!-- Intro Video Content Box End -->

                        <!-- Intro Video Image Box Start -->
<!--                        <div class="intro-video-image-box">-->
                            <!-- Intro Video Image Start -->
<!--                            <div class="intro-video-image">-->
<!--                                <figure>-->
<!--                                    <img src="images/intro-video-image.png" alt="Intro video image - NephroCare">-->
<!--                                </figure>-->
<!--                            </div>-->
                            <!-- Intro Video Image End -->

                            <!-- Intro Video Circle Start -->
<!--                            <div class="intro-video-circle">-->
<!--                                <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">-->
<!--                                    <img src="images/watch-video-circle.svg" alt="">-->
<!--                                </a>-->
<!--                            </div>-->
                            <!-- Intro Video Circle End -->
<!--                        </div>-->
                        <!-- Intro Video Image Box End -->
<!--                    </div>-->
                    <!-- Intro Video Box End -->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!-- Intro Video Section End -->


<?php include __DIR__ . '/includes/footer.php'; ?>
<?php include __DIR__ . '/includes/foot.php'; ?>