<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">
        <?php include('include/header.php'); ?>
        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>About Us</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->



        <!-- about-style-three -->
        <!--<section class="doctor-overview" aria-labelledby="about-doctor-title">-->
        <!--    <div class="doctor-overview__decoration" aria-hidden="true">-->
        <!--        <span></span><span></span><span></span><span></span>-->
        <!--    </div>-->
        <!--    <div class="auto-container">-->
        <!--        <div class="doctor-overview__layout">-->
        <!--            <div class="doctor-overview__collage">-->
        <!--                <figure class="doctor-overview__medical">-->
        <!--                    <img src="assets/images/updated/aboutimg-2.png" alt="Surgical care in an operating theatre">-->
        <!--                </figure>-->
        <!--                <div class="doctor-overview__experience">-->
        <!--                    <span class="doctor-overview__icon"><i class="fas fa-file-medical" aria-hidden="true"></i></span>-->
        <!--                    <strong>18+</strong>-->
        <!--                    <span>Years of Medical<br>Experience</span>-->
        <!--                    <p class="doctor-overview__specialist">Urology &amp; Kidney Transplant Specialist</p>-->
        <!--                </div>-->
        <!--                <figure class="doctor-overview__portrait">-->
        <!--                    <img src="assets/images/updated/Drabout.png" alt="Dr. Ahmed Kamaal" width="1748" height="1950">-->
        <!--                </figure>-->
        <!--            </div>-->
        <!--            <div class="doctor-overview__content">-->
        <!--                <h2 id="about-doctor-title">Dr. Ahmed Kamaal</h2>-->
        <!--                <p class="doctor-overview__intro">Dr. Ahmed Kamaal brings over 18 years of experience in urology and kidney transplantation. He combines minimally invasive treatment with compassionate, personalised care to help patients make informed decisions about their health.</p>-->
        <!--                <div class="doctor-overview__detail">-->
        <!--                    <h3><i class="fas fa-check-circle" aria-hidden="true"></i> Patient-First Care</h3>-->
        <!--                    <p>With more than <strong>18 years in urology and kidney transplantation</strong>, Dr. Ahmed Kamaal delivers precise, minimally invasive treatment with honesty, empathy and a patient-first approach.</p>-->
        <!--                </div>-->
        <!--                <div class="doctor-overview__detail">-->
        <!--                    <h3><i class="fas fa-check-circle" aria-hidden="true"></i> Specialist Training &amp; Experience</h3>-->
        <!--                    <p>Completed fellowship training in <strong>renal transplantation at Medanta Medicity, Gurugram</strong>. As a <strong>former faculty member at ILBS</strong>, he taught urology and renal transplant surgery.</p>-->
        <!--                </div>-->
        <!--                <div class="doctor-overview__detail">-->
        <!--                    <h3><i class="fas fa-check-circle" aria-hidden="true"></i> Educational Background</h3>-->
        <!--                    <p>Completed his <strong>MBBS in 2001</strong> and <strong>MS in General Surgery in 2007</strong>. He also completed DNB urology training at <strong>Indraprastha Apollo Hospital, New Delhi</strong>.</p>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        <!-- about-style-three end -->



        
        
        
<!-- DR. AHMED KAMAAL - ABOUT SECTION -->
<section class="ak-about-section doctor-overview" id="doctor-about">
  <div class="ak-about-container">

    <!-- LEFT: STATIC DOCTOR PROFILE -->
    <div class="ak-about-left">
      <div class="ak-profile-layout">

        <div class="ak-surgery-image">
          <img
            src="assets/images/updated/aboutimg-2.png"
            alt="Dr. Ahmed Kamaal performing surgery"
          >
        </div>

        <div class="ak-experience-card">
          <div class="ak-experience-icon"><i class="fas fa-file-medical" aria-hidden="true"></i></div>
          <h2>18+</h2>
          <p>Years of Medical<br>Experience</p>
          <div class="ak-card-line"></div>
          <span>Urology &amp; Kidney<br>Transplant Specialist</span>
        </div>
        <div class="ak-doctor-photo">
          <img
            src="assets/images/updated/Drabout.png"
            alt="Dr. Ahmed Kamaal - Urologist"
          >
        </div>

      </div>
    </div>

    <!-- RIGHT: SCROLLABLE CONTENT -->
    <div class="ak-about-right" id="akAboutScroll">
      <div class="ak-about-content">

        <span class="ak-eyebrow">ABOUT THE DOCTOR</span>

        <h2>Dr. Ahmed Kamaal </h2>

        <h3 class="ak-main-heading">
          Dedicated Urologist, Trusted Care (DMC-18834)
        </h3>
        
        <p class="ak-intro">
          Dr. Ahmed Kamaal is Director of Urology and Kidney
          Transplant at ShardaCare Health City, Greater Noida.
          Trained at Apollo and Medanta, he combines advanced
          endoscopic, laparoscopic and transplant expertise with
          compassionate, personalised care for every patient
          and their loved ones.
        </p>
        

     

<style>
/* Doctor Registration Badge */
.doctor-registration {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 11px 18px;
    margin: 12px 0 18px;

    background: #f8f3f5;
    border: 1px solid #eadce2;
    border-radius: 8px;

    transition: all 0.3s ease;
}

.doctor-registration:hover {
    background: #f2e8ed;
    border-color: #a34f69;
    transform: translateY(-2px);
}

.registration-icon {
    width: 36px;
    height: 36px;
    background: #a34f69;
    color: #ffffff;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;
    font-size: 16px;
    flex-shrink: 0;
}

.registration-content {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.registration-label {
    font-size: 11px;
    font-weight: 500;
    color: #69758a;
    letter-spacing: 0.5px;
}

.registration-number {
    font-size: 16px;
    font-weight: 700;
    color: #17345d;
    letter-spacing: 0.4px;
}

/* Mobile Responsive */
@media (max-width: 576px) {
    .doctor-registration {
        padding: 9px 13px;
        gap: 10px;
        margin: 10px 0 15px;
    }

    .registration-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .registration-number {
        font-size: 14px;
    }
}
</style>

        <!-- EXPERTISE POINTS -->
        <div class="ak-content-block">
          <h3>Clinical Expertise</h3>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <h4>Advanced Kidney Transplant Surgery</h4>
              <p>
                Performed over 300 independent kidney transplant
                surgeries, including highly complex dual, repeat
                and ABO-incompatible cases.
              </p>
            </div>
          </div>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <h4>Minimally Invasive Urology</h4>
              <p>
                Skilled in minimally invasive stone and prostate
                surgery, including URS, RIRS, PCNL, TURP and TURBT.
              </p>
            </div>
          </div>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <h4>Laparoscopic &amp; Robotic Expertise</h4>
              <p>
                Completed more than 200 laparoscopic donor
                nephrectomies, with exposure to robotic
                prostatectomy and reconstructive urology.
              </p>
            </div>
          </div>
        </div>

        <!-- TRAINING AND EXPERIENCE -->
        <div class="ak-content-block">
          <h3>Specialist Training &amp; Experience</h3>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <p>
                Completed fellowship training in renal
                transplantation at Medanta Medicity, Gurugram.
              </p>
            </div>
          </div>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <p>
                Completed DNB urology training at Indraprastha
                Apollo Hospital, New Delhi.
              </p>
            </div>
          </div>

          <div class="ak-detail-item">
            <span class="ak-check">✓</span>
            <div>
              <p>
                Former faculty at ILBS, teaching urology
                and renal transplant surgery.
              </p>
            </div>
          </div>
        </div>

        <!-- EDUCATION AND CAREER -->
        <div class="ak-content-block">
          <h3>Educational Background &amp; Career</h3>

          <p>
            Dr. Ahmed Kamaal completed his MBBS in 2001 and
            his MS in General Surgery in 2007, building a
            strong surgical foundation.
          </p>

          <p>
            He then trained in urology at Indraprastha Apollo
            Hospital, earning his DNB in 2013. A renal transplant
            fellowship at Medanta, Gurugram, followed, after
            which he served as Associate Consultant at Medanta,
            Assistant Professor at ILBS, New Delhi, and Senior
            Consultant at Amrita Hospital, Faridabad.
          </p>

          <p>
            Today he leads, as Director, the Urology and Kidney
            Transplant department at ShardaCare Health City,
            Greater Noida, treating complex stone, prostate,
            cancer and transplant cases with advanced,
            minimally invasive techniques.
          </p>
        </div>

        <!-- SKILLS -->
        <div class="ak-content-block">
          <h3>Skills And Expertise</h3>

          <p>
            Dr. Kamaal's skills span endourology, laparoscopic
            surgery, kidney transplantation and onco-urology.
            Years of hands-on training help him choose the
            safest, least invasive option for each patient's
            condition, backed by research and continuous
            clinical learning.
          </p>

          <div class="ak-skill-tags">
            <span>Endourology</span>
            <span>Kidney Transplantation</span>
            <span>Laparoscopic Surgery</span>
            <span>Onco-Urology</span>
            <span>Stone Surgery</span>
            <span>Prostate Surgery</span>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<style>
/* SECTION */
.ak-about-section {
  position: relative;
  padding: 70px 20px;
  background: #faf9fb;
  font-family: 'Poppins', Arial, sans-serif;
  overflow: hidden;
}

.ak-about-section * {
  box-sizing: border-box;
}

.ak-about-container {
  max-width: 1140px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 43% 52%;
  gap: 5%;
  align-items: start;
}

/* STATIC LEFT SIDE */
.ak-about-left {
  position: relative;
  height: 570px;
}

.ak-profile-layout {
  position: relative;
  width: 100%;
  height: 100%;
}

.ak-surgery-image {
  position: absolute;
  top: 0;
  left: 0;
  width: 88%;
  height: 235px;
  overflow: hidden;
  border-radius: 14px;
}

.ak-surgery-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.ak-experience-card {
  position: absolute;
  top: 255px;
  left: 0;
 
  min-height: 280px;
  padding: 30px 35px;
  color: white;
  border-radius: 13px;
  background: linear-gradient(
    145deg,
    #1b345d 20%,
    #663f5b 100%
  );
}

.ak-experience-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 43px;
  height: 43px;
  border-radius: 50%;
  background: #fbe8ed;
  color: #20375c;
  font-size: 22px;
  margin-bottom: 16px;
}

.ak-experience-card h2 {
  font-size: 34px;
  line-height: 1.2;
  color: #fff;
  margin: 0 0 8px;
  font-weight: 700;
}

.ak-experience-card p {
  font-size: 11px;
  line-height: 1.7;
  margin-bottom: 14px;
  color: beige;
}

.ak-card-line {
  height: 1px;
  background: rgba(255,255,255,0.35);
  margin-bottom: 12px;
}

.ak-experience-card span {
  font-size: 10px;
  line-height: 1.7;
  display: block;
}

.ak-doctor-photo {
  position: absolute;
  top: 155px;
  right: 0;
  width: 60%;
  height: 390px;
  background: #fff;
  border: 7px solid #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 10px 35px rgba(0,0,0,0.08);
}

.ak-doctor-photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
}


/* RIGHT SIDE - SCROLL ENABLED, SCROLLBAR HIDDEN */
.ak-about-right {
  height: 570px;
  overflow-y: auto;
  overflow-x: hidden;
  overscroll-behavior: contain;
  padding: 8px 22px 20px 0;

  /* Hide scrollbar in Firefox */
  scrollbar-width: none;

  /* Hide scrollbar in IE/old Edge */
  -ms-overflow-style: none;
}

/* Hide scrollbar in Chrome, Safari, Edge */
.ak-about-right::-webkit-scrollbar {
  display: none;
  width: 0;
  height: 0;
}


/* CONTENT */
.ak-eyebrow {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 2px;
  color: #a05469;
}

.ak-about-content > h2 {
  font-size: 34px;
  font-weight: 600;
  line-height: 1.3;
  color: #1b345d;
  margin: 8px 0 10px;
}

.ak-main-heading {
  font-size: 19px;
  font-weight: 600;
  color: #9b4d63;
  margin: 0 0 14px;
}

.ak-about-content p {
  font-size: 13px;
  line-height: 1.85;
  color: #50617c;
  margin: 0 0 15px;
}

.ak-intro {
  margin-bottom: 25px !important;
}

.ak-content-block {
  margin-top: 24px;
}

.ak-content-block > h3 {
  font-size: 18px;
  font-weight: 600;
  color: #1b345d;
  margin: 0 0 18px;
}

.ak-detail-item {
  display: flex;
  gap: 12px;
  padding: 0 0 16px;
  margin-bottom: 16px;
  border-bottom: 1px solid #e6dfe3;
}

.ak-check {
  flex-shrink: 0;
  width: 19px;
  height: 19px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #934b63;
  color: #fff;
  border-radius: 50%;
  font-size: 12px;
  margin-top: 3px;
}

.ak-detail-item h4 {
  font-size: 14px;
  color: #934b63;
  font-weight: 600;
  margin: 0 0 8px;
}

.ak-detail-item p {
  margin-bottom: 0;
}

.ak-skill-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 9px;
  margin-top: 20px;
}

.ak-skill-tags span {
  background: #f5e9ee;
  border: 1px solid #e9d2db;
  color: #89455b;
  border-radius: 20px;
  padding: 8px 13px;
  font-size: 11px;
  font-weight: 500;
}

/* TABLET */
@media (max-width: 991px) {
  .ak-about-container {
    grid-template-columns: 44% 52%;
    gap: 4%;
  }

  .ak-about-left,
  .ak-about-right {
    height: 530px;
  }

  .ak-about-content > h2 {
    font-size: 28px;
  }

  .ak-doctor-photo {
    height: 360px;
  }

  .ak-experience-card {
    padding: 22px 12px;
  }
}

/* MOBILE */
@media (max-width: 767px) {
  .ak-about-section {
    padding: 45px 15px;
  }

  .ak-about-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
  }

  .ak-about-left {
    width: 100%;
    max-width: 430px;
    height: 490px;
    margin: 0 auto;
  }

  .ak-surgery-image {
    height: 210px;
  }

  .ak-doctor-photo {
    top: 140px;
    height: 335px;
    width: 60%;
  }

  .ak-experience-card {
    top: 225px;
    min-height: 245px;
    width: 43%;
    padding: 20px 13px;
  }

  .ak-experience-card h2 {
    font-size: 28px;
  }

  .ak-about-right {
    width: 100%;
    height: auto;
    max-height: none;
    overflow: visible;
    padding: 0;
  }

  .ak-about-content > h2 {
    font-size: 28px;
  }

  .ak-main-heading {
    font-size: 17px;
  }

  .ak-about-content p {
    font-size: 13px;
  }
}

@media (max-width: 380px) {
  .ak-about-left {
    height: 445px;
  }

  .ak-surgery-image {
    height: 185px;
  }

  .ak-doctor-photo {
    top: 125px;
    height: 300px;
  }

  .ak-experience-card {
    top: 200px;
    min-height: 225px;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const scrollArea = document.getElementById('akAboutScroll');

  if (!scrollArea) return;

  // Keep scrollable content keyboard accessible.
  scrollArea.setAttribute('tabindex', '0');
  scrollArea.setAttribute('role', 'region');
  scrollArea.setAttribute(
    'aria-label',
    'Dr. Ahmed Kamaal biography and expertise'
  );
});
</script>




      
        
        
<!-- PROCESS SECTION START -->
<section class="process-section sec-pad ak-process-section">

    <!-- Existing Background Shapes -->
    <div class="pattern-layer"
         style="background-image: url(assets/images/shape/shape-19.png);">
    </div>

    <div class="shape">
        <div class="shape-1 float-bob-x"
             style="background-image: url(assets/images/shape/shape-20.png);">
        </div>
        <div class="shape-3"></div>
    </div>

    <div class="auto-container">

        <!-- Section Heading -->
        <div class="sec-title mb_50 centred">
            <span class="sub-title">Our Process</span>
            <h2>How We Help You <br>Stay Healthy</h2>
            <p class="ak-process-intro">
                From your first consultation to diagnosis,
                personalised treatment and recovery, we guide
                you through every step with expert care.
            </p>
        </div>

        <div class="inner-container ak-process-grid">

            <!-- CARD 01 -->
            <div class="processing-block-one wow fadeInUp"
                 data-wow-delay="00ms"
                 data-wow-duration="1200ms">

                <div class="inner-box ak-process-card">

                    <span class="count-text">01</span>

                    <div class="ak-process-icon">
                        <figure class="image-box">
                            <img src="assets/images/updated/book.png"
                                 alt="Book Your Consultation">
                        </figure>
                    </div>

                    <div class="lower-content">
                        <h3>Book Your Consultation</h3>

                        <p>
                            Take the first step towards better
                            urological health. Schedule your
                            appointment online or by phone,
                            discuss your symptoms, and share
                            any previous medical reports for
                            an informed consultation.
                        </p>
                    </div>

                    <div class="ak-card-bottom">
                        <span>Step 01</span>
                        <span class="ak-bottom-arrow">&#8594;</span>
                    </div>

                </div>
            </div>

            <!-- CARD 02 -->
            <div class="processing-block-one wow fadeInUp"
                 data-wow-delay="200ms"
                 data-wow-duration="1200ms">

                <div class="inner-box ak-process-card">

                    <span class="count-text">02</span>

                    <div class="ak-process-icon">
                        <figure class="image-box">
                            <img src="assets/images/updated/diagnosis.png"
                                 alt="Diagnosis and Evaluation">
                        </figure>
                    </div>

                    <div class="lower-content">
                        <h3>Diagnosis and Evaluation</h3>

                        <p>
                            Receive a thorough clinical
                            evaluation based on your symptoms
                            and medical history. Ultrasound,
                            blood tests or advanced imaging
                            may be recommended to identify
                            the underlying condition and
                            determine appropriate care.
                        </p>
                    </div>

                    <div class="ak-card-bottom">
                        <span>Step 02</span>
                        <span class="ak-bottom-arrow">&#8594;</span>
                    </div>

                </div>
            </div>

            <!-- CARD 03 -->
            <div class="processing-block-one wow fadeInUp"
                 data-wow-delay="400ms"
                 data-wow-duration="1200ms">

                <div class="inner-box ak-process-card">

                    <span class="count-text">03</span>

                    <div class="ak-process-icon">
                        <figure class="image-box">
                            <img src="assets/images/updated/treat.png"
                                 alt="Treatment and Follow-up">
                        </figure>
                    </div>

                    <div class="lower-content">
                        <h3>Treatment and Follow-up</h3>

                        <p>
                            Get a personalised treatment
                            plan suited to your diagnosis.
                            Care may include medication,
                            minimally invasive procedures
                            or surgery when required,
                            followed by recovery guidance
                            and regular follow-up visits.
                        </p>
                    </div>

                    <div class="ak-card-bottom">
                        <span>Step 03</span>
                        <span class="ak-bottom-arrow">&#10003;</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
<!-- PROCESS SECTION END -->

<style>
    
/* ====================================
   MODERN PROCESS SECTION
==================================== */

.ak-process-section {
    position: relative;
    
    background: #f8f9fc;
    overflow: hidden;
}

.ak-process-section .auto-container {
    position: relative;
    z-index: 2;
}

/* HEADING */
.ak-process-section .sec-title h2 {
    color: #1b345d;
    font-weight: 700;
    line-height: 1.3;
}

.ak-process-intro {
    max-width: 650px;
    margin: 18px auto 0;
    color: #607089;
    font-size: 15px;
    line-height: 1.8;
}

/* CARD GRID */
.ak-process-section .ak-process-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
    align-items: stretch;
    position: relative;
}

/* OVERRIDE OLD THEME LAYOUT */
.ak-process-section .processing-block-one {
    width: 100%;
    max-width: 100%;
    padding: 0;
    margin: 0;
    float: none;
    position: relative;
    display: flex;
}

/* MAIN CARD */
.ak-process-section .ak-process-card {
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    min-height: 415px;
    padding: 34px 28px 25px;
    background: #ffffff;
    border: 1px solid #e9eaf0;
    border-radius: 20px;
    box-shadow: 0 8px 35px rgba(24, 48, 87, 0.07);
    overflow: hidden;
    transition:
        transform 0.35s ease,
        box-shadow 0.35s ease,
        border-color 0.35s ease;
}

/* TOP ACCENT */
.ak-process-section .ak-process-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(
        90deg,
        #1b345d,
        #a05268
    );
}

/* HOVER */
.ak-process-section .ak-process-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 18px 45px rgba(24, 48, 87, 0.13);
    border-color: #e2cbd4;
}

/* NUMBER BADGE */
.ak-process-section .ak-process-card .count-text {
    position: absolute;
    top: 24px;
    right: 25px;
    left: auto;
    bottom: auto;
    width: auto;
    height: auto;
    line-height: 1;
    display: block;
    background: transparent;
    border: 0;
    box-shadow: none;
    font-size: 45px;
    font-weight: 700;
    color: #edf0f6;
    z-index: 1;
}

/* ICON BACKGROUND */
.ak-process-section .ak-process-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 95px;
    height: 95px;
    margin-bottom: 26px;
    background: #f5eaf0;
    border-radius: 22px;
    position: relative;
    z-index: 2;
    transition: background 0.3s ease;
}

.ak-process-section .ak-process-card:hover
.ak-process-icon {
    background: #e8edf6;
}

/* IMAGE RESET */
.ak-process-section .ak-process-icon .image-box {
    position: static;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    margin: 0;
    padding: 0;
    border: 0;
    background: transparent;
    box-shadow: none;
}

.ak-process-section .ak-process-icon img {
    display: block;
    width: 62px;
    height: 62px;
    max-width: 100%;
    object-fit: contain;
    border-radius: 0;
}

/* CONTENT */
.ak-process-section .lower-content {
    position: relative;
    flex: 1;
    padding: 0;
    margin: 0;
    background: transparent;
    text-align: left;
}

.ak-process-section .lower-content h3 {
    color: #1b345d;
    font-size: 20px;
    font-weight: 650;
    line-height: 1.4;
    margin: 0 0 15px;
}

.ak-process-section .lower-content p {
    color: #5c6c82;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.85;
    margin: 0;
}

/* CARD BOTTOM */
.ak-process-section .ak-card-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 26px;
    padding-top: 17px;
    border-top: 1px solid #edf0f4;
    color: #9a4d64;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.ak-process-section .ak-bottom-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 33px;
    height: 33px;
    border-radius: 50%;
    background: #f5eaf0;
    color: #934b63;
    font-size: 18px;
    transition: all 0.3s ease;
}

.ak-process-section .ak-process-card:hover
.ak-bottom-arrow {
    background: #934b63;
    color: #ffffff;
}

/* HIDE OLD ARROW OVERLAY */
.ak-process-section .arrow-shape {
    display: none;
}

/* TABLET */
@media (max-width: 991px) {
    .ak-process-section .ak-process-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .ak-process-section .ak-process-card {
        min-height: 390px;
        padding: 30px 24px 24px;
    }
}

/* MOBILE */
@media (max-width: 767px) {
    .ak-process-section {
        padding: 60px 0;
    }

    .ak-process-section .ak-process-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .ak-process-section .ak-process-card {
        min-height: auto;
        padding: 28px 24px 22px;
    }

    .ak-process-section .ak-process-icon {
        width: 80px;
        height: 80px;
        margin-bottom: 22px;
    }

    .ak-process-section .ak-process-icon img {
        width: 54px;
        height: 54px;
    }

    .ak-process-section .lower-content h3 {
        font-size: 19px;
    }

    .ak-process-section .lower-content p {
        font-size: 13px;
    }

    .ak-process-section .ak-process-card .count-text {
        font-size: 38px;
    }
}

/* REDUCED MOTION */
@media (prefers-reduced-motion: reduce) {
    .ak-process-section .ak-process-card,
    .ak-process-section .ak-process-icon,
    .ak-process-section .ak-bottom-arrow {
        transition: none;
    }
}

</style>


        <!-- solutions-section -->
        <section class="solutions-section solutions-refined bg-color-1 p_relative" aria-labelledby="solutions-title">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title mb_50">
                                <span class="sub-title">Better Solutions</span>
                                <h2 id="solutions-title">Specialist care.<br><span>A personal approach.</span></h2>
                                <p class="solutions-intro">Urology and kidney transplant care with Dr. Ahmed Kamaal, with clear guidance and personalised support at every step.</p>
                            </div>
                            <div class="progress-inner mb_50">
                                <div class="progress-box">
                                    <p>Kidney Transplant Surgery</p>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="95%"></div>
                                        <div class="count-text">95%</div>
                                    </div>
                                </div>
                                <div class="progress-box">
                                    <p>Endourology &amp; Stones</p>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="92%"></div>
                                        <div class="count-text">92%</div>
                                    </div>
                                </div>
                                <div class="progress-box">
                                    <p>Laparoscopic Urological Surgery</p>
                                    <div class="bar">
                                        <div class="bar-inner count-bar" data-percent="90%"></div>
                                        <div class="count-text">90%</div>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-box">
                                <a href="appointment.php" class="theme-btn btn-one"><span>Book a Consultation <i class="fas fa-arrow-right" aria-hidden="true"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image_block_two">
                            <div class="image-box">
                                <figure class="image image-1"><img src="assets/images/updated/bettersol.png" alt="" loading="lazy" decoding="async"></figure>
                                <figure class="image image-2"><img src="assets/images/updated/better1.png" alt="" loading="lazy" decoding="async"></figure>
                                <div class="solutions-care-note"><i class="fas fa-user-md" aria-hidden="true"></i>
                                    <div><strong>Care built around you</strong><span>From consultation to follow-up</span></div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- solutions-section end -->



        <!-- chooseus-section Start -->
        <section class="chooseus-section chooseus-home">
            <div class="bg-layer" style="background-image: url(assets/images/updated/whychoose.png);"></div>
            <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-12.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title light mb_50">
                                <span class="sub-title">Why Choose Us</span>
                                <h2>Choose The Best For Your Health</h2>
                            </div>
                            <div class="row clearfix">
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-18"></i></div>
                                            <h3>Transplant Expertise</h3>
                                            <p>Over 300 independent kidney transplants, including complex repeat and ABO-incompatible cases.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-21"></i></div>
                                            <h3>Minimally Invasive Approach</h3>
                                            <p>Laser, endoscopic and laparoscopic techniques mean less pain, smaller wounds and faster recovery.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-19"></i></div>
                                            <h3>Elite Training</h3>
                                            <p>Trained at Apollo, Medanta and ILBS, three of India's leading medical institutes.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-20"></i></div>
                                            <h3>Patient-First Care</h3>
                                            <p>Clear explanations, ethical advice and personal follow-up at every stage of treatment.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- chooseus-section End -->


        <!-- feature-section -->
        <section class="feature-section pt_120 pb_90">
            <div class="shape" style="background-image: url(assets/images/shape/shape-6.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-9"></i></div>
                                <h3><a href="javascript:void(0);">Kidney Stone Treatment</a></h3>
                                <p>Laser and endoscopic removal of kidney, ureter with minimal pain</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-10"></i></div>
                                <h3><a href="javascript:void(0);">Kidney Transplant</a></h3>
                                <p>Complete care from donor evaluation and surgery to lifelong follow-up </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-11"></i></div>
                                <h3><a href="javascript:void(0);">Prostate Care</a></h3>
                                <p>Advanced treatment for enlarged prostate, urinary blockage and prostate cancer </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-12"></i></div>
                                <h3><a href="javascript:void(0);">Men's Sexual Health</a></h3>
                                <p>Confidential evaluation and treatment of erectile dysfunction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- feature-section end -->





        <!-- funfact-section Start -->
        <!-- <section class="funfact-section centred">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="1500" data-stop="18">18</span><span class="symble">+</span>
                                    </div>
                                    <span class="text">Years of Experience</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="300" data-stop="500">0</span><span>+</span>
                                    </div>
                                    <span class="text">Independent Kidney Transplants</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="200" data-stop="500">0</span><span>+</span>
                                    </div>
                                    <span class="text">Laparoscopic Donor Nephrectomies</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="500" data-stop="500">15</span><span>+</span>
                                    </div>
                                    <span class="text">Assisted Transplant Surgeries</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- funfact-section End -->
        <?php include('include/footer.php'); ?>

    </div>

    <?php include('include/foot.php'); ?>

    <script src="assets/js/doctor-overview.js" defer></script>
</body>

</html>