<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php include('include/head.php') ?>

<body>

  <?php include('include/header.php') ?>

  <main class="vs-main">
    <!-- Hero -->
    <!-- ================================
     Kliniko Video Hero Section
================================ -->

    <section class="klinik-video-hero">
      <video
        class="klinik-video-hero__video"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        aria-hidden="true">

        <source src="assets/img/updated/banner.mp4" type="video/mp4">

        Your browser does not support the video tag.
      </video>

    </section>

    <!-- Hero End -->

    <style>
      .klinik-video-hero {
        position: relative;
        width: 100%;
        height: 650px;
        overflow: hidden;
      }

      .klinik-video-hero__video {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        transform: translate(-50%, -50%);
        display: block;
      }

      @media (max-width: 767px) {
        .klinik-video-hero {
          width: 100%;
          height: auto;
          min-height: 0;
          aspect-ratio: 16 / 9;
          overflow: hidden;
        }

        .klinik-video-hero__video {
          position: absolute;
          top: 40px;
          left: 0;
          width: 100%;
          height: 100%;
          transform: none;
          object-fit: contain;
          object-position: center center;
        }
      }
      
      /* Desktop View */
.doctor-btn {
    margin-left: 209px;
}

/* Tablet View */
@media (max-width: 991px) {
    .doctor-btn {
        margin-left: 100px;
    }
}

/* Mobile View */
@media (max-width: 767px) {
    .doctor-btn {
        margin-left: 0;
        text-align: center;
    }
    
    .doctor-btn .vsBtn {
        display: inline-block;
    }
}

/* Small Mobile View */
@media (max-width: 480px) {
    .doctor-btn {
        margin-left: 0;
        text-align: center;
    }

    .doctor-btn .vsBtn {
        font-size: 14px;
    }
}
    </style>

    <!-- About Part Start-->
    <section class="vs-about style2 space" id="doctor-about">
      <div class="container">
        <div class="row">
          <div class="col-xl-6 col-lg-12">
            <div class="abImg style2 wow animate__fadeInUp" data-wow-delay="0.2s">
              <img src="assets/img/updated/home_1.jpg" alt="image" loading="lazy">
              <!-- <div class="vs-about__wrap">
                <div class="ab-experience ">
                  <h1>25+</h1>
                  <p>Years of Experience</p>
                </div>
              </div> -->
              <div class="circle">
                <div class="circle-logo"><img src="assets/img/updated/fav.svg" alt="logo"></div>
                <svg viewBox="0 0 100 100" class="rotating-svg">
                  <path id="circlePath" d="M 50,50 m -40,0 a 40,40 0 1,1 80,0 a 40,40 0 1,1 -80,0" fill="transparent" />
                  <text>
                    <textPath href="#circlePath" startOffset="0%">
                      Your Smile, Our Priority
                    </textPath>
                  </text>
                </svg>
              </div>
            </div>
          </div>
            <!--<img src="assets/img/icons/title-icon.svg" alt="Icon"> About Doctor-->
          <div class="col-xl-6 col-lg-12 ps-xl-5">
            <div class="vs-title home3 mb-35 mt-5 animation-style2">
              <p class="vs-title__sub">
                <img src="assets/img/updated/fav.svg" alt="Icon" width="50" >
                    About Doctor
              </p>
              <h2 class="vs-title__main title-anime">Dr. Saurabh Kumar Rawat</h2>
            </div>
            <div class="vs-about__right wow animate__fadeInUp" data-wow-delay="0.2s">
              <p>
                            Dr. Saurabh Kumar Rawat is a dedicated
                            Consultant Oral &amp; Maxillofacial Surgeon
                            committed to delivering precise, safe, and
                            patient-focused surgical care.
                        </p>

                        <p>
                            At alphaDENT, every treatment begins with
                            one belief: your face and smile deserve the
                            same precision, safety, and surgical
                            discipline you would expect from a
                            super-speciality hospital — not just a
                            dental chair.
                        

                            With a strong focus on advanced oral and
                            maxillofacial care, Dr. Saurabh combines
                            clinical expertise, modern techniques, and
                            compassionate patient care to create a
                            comfortable treatment experience.
                      
                            Every patient receives an individualized
                            treatment approach designed around safety,
                            accuracy, comfort, and long-term oral health.
                        </p>
                        
                        <p>
                            Reconnecting you to health ? That is always his top prority .
                        </p>
                        
                    
                    <div>
                  <a href="about.php" class="vsBtn">Meet Dr. Saurabh Rawat
                    <span></span>
                  </a>
                </div>
              <div class="ab-Box">
                <div class="question">
                  <h3>Have Any Question?</h3>
                  <p>ast, friendly, and reliable call support for any medical help you need.</p>
                  <div class="d-inline-flex align-items-center">
                    <div class="call-icon">
                      <svg width="80" height="80" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M14 14
                             C17 10 23 9 28 12
                             C29.2 12.8 30.8 12.8 32 12
                             C37 9 43 10 46 14
                             C50 19 48 25 45.5 30
                             C43.5 34 42.5 38 42 43
                             C41.5 49 39.5 53 35.5 53
                             C31.5 53 31 47 30.5 43
                             C30.3 41 29.7 41 29.5 43
                             C29 47 28.5 53 24.5 53
                             C20.5 53 18.5 49 18 43
                             C17.5 38 16.5 34 14.5 30
                             C12 25 10 19 14 14Z"
                          fill="url(#paint0_linear_27581_27)" />
                        <defs>
                          <linearGradient id="paint0_linear_27581_27" x1="60" y1="30" x2="0" y2="30"
                            gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="#159AAF" />
                            <stop offset="1" stop-color="#5959EB" />
                          </linearGradient>
                        </defs>
                      </svg>
                      <i class="fa-solid fa-headphones"></i>
                    </div>
                    <p class="e-call"><span>Emergency Call</span><a style="color :#004f58;"href="tel:+919897380733">9897380733</a></p>
                  </div>
                </div>
                <div>
                  <ul>
                    <li><i class="fa-solid fa-badge-check"></i> Trusted Healthcare Team</li>
                    <li><i class="fa-solid fa-badge-check"></i> Home-Based Medical Services</li>
                    <li><i class="fa-solid fa-badge-check"></i> Patient-Focused Approach</li>
                    <li><i class="fa-solid fa-badge-check"></i> Emergency & On-Call Assistance</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- About Part End-->
    <section class="vs-service z-index-common ">

      <div class="container">

        <!-- Section Title -->
        <div class="vs-title text-center animation-style2 space">

          <p class="vs-title__sub">
            <img src="assets/img/updated/fav.svg" width="46"
              alt="Icon"
              class="pe-1">

            service

          

          <h2 class="vs-title__main title-anime">
            Delivering Trusted Medical Care With Precision
          </h2>

        </div>


        <!-- =====================================================
         UNIQUE HOME SERVICE SLIDER
    ====================================================== -->
        <div class="vs-service--style5">

          <div class="home-service-swiper swiper">

            <div class="home-service-wrapper swiper-wrapper">
              <?php
              $sql = "SELECT * FROM `services`";
              $result = mysqli_query($con, $sql);
              while ($row = mysqli_fetch_assoc($result)) {
              ?>

                <!-- Service 1 -->
                <div class="home-service-slide swiper-slide">
                  <div class="vs-service__wrap">
                    <div class="vs-service__img">
                      <img src="uploads/service/<?= $row['image'] ?>"
                        alt="Image"
                        class="serImg">

                      <div class="ser_icon">
                        <img src="uploads/service-icons/<?= $row['icon'] ?>"
                          alt="Icon">
                      </div>
                    </div>

                    <div class="vs-service__txt">
                      <a href="service/<?= $row['url'] ?>"
                        <h3><?= $row['title'] ?></h3>
                      </a>
                      <a href="service/<?= $row['url'] ?>" class="ser_btn">
                        read more
                        <i class="fa-solid fa-arrow-right-long"></i>
                      </a>
                    </div>
                  </div>
                </div>



                <!-- Navigation -->
                <!-- <div class="home-service-prev">
                  <i class="fa-solid fa-arrow-left"></i>
                </div>

                <div class="home-service-next">
                  <i class="fa-solid fa-arrow-right"></i>
                </div> -->
              <?php }  ?>

            </div>

          </div>
        </div>

      </div>

    </section>

    <script>
      document.addEventListener("DOMContentLoaded", function() {

        if (typeof Swiper === "undefined") {
          console.error("Swiper JS is not loaded.");
          return;
        }

        new Swiper(".home-service-swiper", {

          slidesPerView: 3,

          spaceBetween: 30,

          loop: true,

          speed: 700,

          autoplay: {
            delay: 4000,
            disableOnInteraction: false
          },

          navigation: {
            nextEl: ".home-service-next",
            prevEl: ".home-service-prev"
          },

          breakpoints: {

            0: {
              slidesPerView: 1,
              spaceBetween: 15
            },

            576: {
              slidesPerView: 1,
              spaceBetween: 20
            },

            768: {
              slidesPerView: 2,
              spaceBetween: 20
            },

            992: {
              slidesPerView: 3,
              spaceBetween: 25
            },

            1200: {
              slidesPerView: 3,
              spaceBetween: 30
            }

          }

        });

      });
    </script>
    
    <style>
        .vs-videoCount{
            margin-top: -184px;
        }
    </style>

    <section class="vs-videoCount z-index-common space-top space-extra-bottom bg-title bg-fixed"
      data-bg>
      <div class="container">
        <!--<div class="vs-videoCount__button text-center">-->
        <!--  <a href="https://www.youtube.com/watch?v=o8OgzQdA70c" class="play-btn popup-video">-->
        <!--    <i class="fa-solid fa-play"></i>-->
        <!--  </a>-->
        <!--</div>-->

        <div class="vs-counter" style="background:#0a4c57;">
          <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.2s">
            <div class="counter-txt">
              <h2><span class="counter-number" data-counter="10">10</span>+ yrs</h2>
              <h3>Surgical & Clinical Experience</h3>
            </div>
          </div>
          <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.3s">
            <div class="counter-txt">
              <h2><span class="counter-number" data-counter="98">0</span>%</h2>
              <h3>Patient Satisfaction</h3>
            </div>
          </div>
          <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.4s">
            <div class="counter-txt">
              <h2><span class="counter-number" data-counter="1">1</span>k+</h2>
              <h3>Surgeries & Procedures Performed</h3>
            </div>
          </div>
          <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.5s">
            <div class="counter-txt">
              <h2><span class="counter-number" data-counter="5">1</span>k+</h2>
              <h3>Happy Patients Treated</h3>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VideoCount Part Start -->
    <!--<section class="vs-videoCount z-index-common space-top space-extra-bottom bg-title bg-fixed"-->
    <!--  data-bg-src="assets/img/bg/countVideo-h2-bg.png">-->
    <!--  <div class="container">-->
    <!--    <div class="vs-videoCount__button text-center">-->
    <!--      <a href="https://www.youtube.com/watch?v=o8OgzQdA70c" class="play-btn popup-video">-->
    <!--        <i class="fa-solid fa-play"></i>-->
    <!--      </a>-->
    <!--    </div>-->

    <!--    <div class="vs-counter" data-bg-src="assets/img/bg/count-h2-bg.jpg">-->
    <!--      <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.2s">-->
    <!--        <div class="counter-txt">-->
    <!--          <h2><span class="counter-number" data-counter="10">10</span>+ yrs</h2>-->
    <!--          <h3>Surgical & Clinical Experience</h3>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.3s">-->
    <!--        <div class="counter-txt">-->
    <!--          <h2><span class="counter-number" data-counter="98">0</span>%</h2>-->
    <!--          <h3>Patient Satisfaction</h3>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.4s">-->
    <!--        <div class="counter-txt">-->
    <!--          <h2><span class="counter-number" data-counter="1">1</span>k+</h2>-->
    <!--          <h3>Surgeries & Procedures Performed</h3>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div class="counter-body wow animate__fadeInUp" data-wow-delay="0.5s">-->
    <!--        <div class="counter-txt">-->
    <!--          <h2><span class="counter-number" data-counter="5">1</span>k+</h2>-->
    <!--          <h3>Happy Patients Treated</h3>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</section>-->
    <!-- VideoCount Part End -->
    
    

    <!-- Testimoni Part Start -->
    <section class="vs-testimoni z-index-common space bg-img-color">
      <div class="container">
        <div class="d-flex align-items-center justify-content-lg-between">
          <div class="vs-title animation-style2">
            <p class="vs-title__sub">
           <img src="assets/img/updated/fav.svg" width="46" class="pe-1"> Testimonials
            </p>
            <h2 class="vs-title__main title-anime">Feedback & Review From Our Patient</h2>
          </div>

          <div id="style3_prev" class="vs-navigation style2">
            <div class="swiper-prevBtn">
              <i class="fa-solid fa-arrow-left"></i>
            </div>
            <div id="style3_next" class="swiper-nextBtn">
              <i class="fa-solid fa-arrow-right"></i>
            </div>
          </div>
        </div>
        <div class="swiper" data-swiper data-xl="3" data-gap-xl="30" data-nav-next="#style3_next"
          data-nav-prev="#style3_prev">
          <div class="swiper-wrapper">
            <?php
            $sql = "SELECT * FROM `testimonial`";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>


              <div class="swiper-slide" style="border-radius:15px; border:2px solid #0a4c57;">
                <div class="vs-testimoni__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                  <div class="vs-testimoni__img">
                    <div class="test_img">
                      <div class="testimonial-avatar">
                        <?= strtoupper(substr(trim($row['name']), 0, 1)); ?>
                      </div>
                    </div>
                    <div class="test-icon">
                      <img src="assets/img/icons/comma.svg" alt="Image" class="comma1">
                      <img src="assets/img/icons/comma2.svg" alt="Image" class="comma2">
                    </div>
                  </div>
                  <div class="test_txt">
                    <span class="star">
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star"></i>
                      <i class="fas fa-star"></i>
                      <i class="fa-solid fa-star-half-stroke"></i>
                    </span>
                    <p>"<?= $row['comment'] ?>”</p>
                    <div class="test-admin">
                      <h3><?= $row['name'] ?></h3>

                    </div>
                  </div>
                  <div class="gradient-border-corner"></div>
                  <div class="gradient-border-corner style2"></div>
                </div>
              </div>

            <?php }  ?>
          </div>
        </div>
      </div>
    </section>
    <!-- Testimoni Part End -->
    <style>
      .cta-section {
        width: 100%;
        margin: 0;
        padding: 0;
      }

      .cta-wrapper {
        position: relative;
        width: 100%;
        max-width: none;
        margin: 0;
        padding: 0;
        overflow: hidden;
      }

      .cta-wrapper img {
        display: block;
        width: 100%;
        height: auto;
        max-width: none;
      }

      @media (max-width: 1199px) {
        .cta-wrapper::before {
          position: absolute;
          top: 0;
          left: 0;
          right: 0;
          bottom: 0;
          width: 100%;
          height: 100%;
          content: "";
          /* background-color: #000; */
          /* opacity: 0.2; */
          z-index: 1;
        }
      }
    </style>


    

    <!-- Appoint Part Start-->
    <section class="vs-appoint style3 space" data-bg-src="assets/img/updated/appointform.png">
      <div class="container">
        <div class="row">
          <div class="col-lg-9">
            <div class="d-flex align-items-center justify-content-lg-between">
              <div class="vs-title mb-0 animation-style2">
                <p class="vs-title__sub text-white">
                  <img src="assets/img/updated/fav.svg" width="46" alt="Icon"> Appointment
                </p>
                <h2 class="vs-title__main title-anime text-white">Make An Appointment For Consulting</h2>
              </div>
              <div class="vs-appoint__box">
                <div class="appoint-content">
                  <div class="appoint-icon">
                    <i class="fa-solid fa-headphones"></i>
                  </div>
                  <div class="appoint-txt">
                    <p><span style="color:black">Call Us </span><a style="color:#a0a073" href="contact.php">24/7</a></p>
                  </div>
                </div>
              </div>
            </div>
            <div class="vs-appoint__form wow animate__fadeInUp" data-wow-delay="0.4s">
              <form action="form.php" method="post">
                <div class="appoint_form">
                  <input name="name" type="text" placeholder="your name">
                  <input name="email" type="text" placeholder="email address" required>
                  <input name="phone" type="text" placeholder="phone" required>
                  <select name="service">
                    <option>Select Services</option>
                    <?php
                    $sql = "SELECT * FROM `services` ORDER BY `id`";
                    $result = mysqli_query($con, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                      <option><?= $row['title'] ?></option>

                    <?php } ?>
                  </select>



                  <input type="date" name="date" placeholder="date" required>

                  <div class="text-center">
                    <button name="submit" type="submit" class="appoint_btn">Make An Appointment</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Appoint Part End-->
    
    
    <!-- Process Part Start-->
    <section class="vs-process space bg-img-color" data-bg-src="assets/img/service/proces-bg-h2.png">
      <div class="container">
        <div class="d-flex align-items-center justify-content-lg-between">
          <div class="vs-title animation-style2">
            <p class="vs-title__sub">
             <img src="assets/img/updated/fav.svg" width="46" alt="Icon"> Working Process
            </p>
            <h2 class="vs-title__main title-anime">How We Care for Your Smile Process</h2>
          </div>
          <p>Our step-by-step dental process is designed to deliver accurate diagnosis, effective treatment, and
            long-lasting oral health.</p>

        </div>
        <div class="vs-process_navigation">
          <div class="swiper processNav">
            <div class="swiper-wrapper">
              <div class="swiper-slide">Step 1.</div>
              <div class="swiper-slide">Step 2.</div>
              <div class="swiper-slide">Step 3.</div>
              <div class="swiper-slide">Step 4.</div>
            </div>
          </div>

          <div class="vs-navigation style2">
            <div class="swiper-prevBtn process-prev">
              <i class="fa-solid fa-arrow-left"></i>
            </div>
            <div class="swiper-nextBtn process-next ">
              <i class="fa-solid fa-arrow-right"></i>
            </div>
          </div>
        </div>

        <div class="vs-process__wrap ">
          <div class="swiper processSlider">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="process-box">
                  <div class="process-img">
                    <img src="assets/img/updated/BookAppointment.png" alt="Icon">
                  </div>
                  <div class="vs-service">
                    <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                      <div class="vs-service__icon">
                        <div class="ser_icon"><img src="assets/img/updated/BookApointment.svg" alt="Icon"></div>
                        <span class="ser_number">01</span>
                      </div>
                      <div class="vs-service__txt">
                        <a href="service.php">
                          <h3>Book Appointment</h3>
                        </a>
                        <p>Easily schedule your dental visit online or by phone at a convenient time that fits your
                          schedule
                          perfectly, ensuring a smooth, stress-free, and comfortable start to your care.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="process-box">
                  <div class="process-img">
                    <img src="assets/img/updated/DentalConsulation.png" alt="Image">
                  </div>
                  <div class="vs-service">
                    <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                      <div class="vs-service__icon">
                        <div class="ser_icon"><img src="assets/img/updated/consultation.svg" alt="Icon"></div>
                        <span class="ser_number">02</span>
                      </div>
                      <div class="vs-service__txt">
                        <a href="service.php">
                          <h3>Dental Consultation</h3>
                        </a>
                        <p>Easily schedule your dental visit online or by phone at a convenient time that fits your
                          schedule
                          perfectly, ensuring a smooth, stress-free, and comfortable start to your care.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="process-box">
                  <div class="process-img">
                    <img src="assets/img/updated/EmergencyDentalCare.png" alt="Icon">
                  </div>
                  <div class="vs-service">
                    <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                      <div class="vs-service__icon">
                        <div class="ser_icon"><img src="assets/img/updated/consultation.svg" alt="Icon"></div>
                        <span class="ser_number">03</span>
                      </div>
                      <div class="vs-service__txt">
                        <a href="service.php">
                          <h3>Emergency Dental Care</h3>
                        </a>
                        <p>Dental emergencies can happen unexpectedly and often require immediate attention. We provide prompt dental care for problems broken or damaged teeth.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="process-box">
                  <div class="process-img">
                    <img src="assets/img/updated/PersonalizedDentalTreatment.png" alt="Image">
                  </div>
                  <div class="vs-service">
                    <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                      <div class="vs-service__icon">
                        <div class="ser_icon"><img src="assets/img/updated/Personalizedicon.svg" alt="Icon"></div>
                        <span class="ser_number">04</span>
                      </div>
                      <div class="vs-service__txt">
                        <a href="service.php">
                          <h3>Personalized Dental Treatment</h3>
                        </a>
                        <p>Every patient has unique dental needs, which is why we provide personalized treatment plans based on your condition, goals, and comfort.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="process-box">
                  <div class="process-img">

                    <img src="assets/img/updated/TeethCleaningCheckup.png" alt="Image">
                  </div>
                  <div class="vs-service">
                    <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                      <div class="vs-service__icon">
                        <div class="ser_icon"><img src="assets/img/updated/teethcleanicon.svg" alt="Icon"></div>
                        <span class="ser_number">05</span>
                      </div>
                      <div class="vs-service__txt">
                        <a href="service.php">
                          <h3>Teeth Cleaning & Checkup</h3>
                        </a>
                        <p>Regular dental checkups and professional cleaning are essential for maintaining healthy teeth and gums.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Process Part End-->




    <section class="cta-section">
      <div class="cta-wrapper">
        <img data-speed=".8" src="assets/img/updated/thumb.png" alt="img">
      </div>
    </section>

    <section class="modern-faq-section" id="faqs">

      <div class="modern-faq-container">

        <!-- LEFT CONTENT -->
        <div class="faq-content">

          <div class="faq-label">
            <span></span>
            Frequently Asked Questions
          </div>

          <h2>
            Everything You Need to
            Know
          </h2>

          <p class="faq-intro">
            Have questions? We've got answers. Explore our most
            frequently asked questions to learn more about our
            services, process and support.
          </p>

          <!-- FAQ ITEMS -->
          <div class="modern-faq-list">

            <!-- FAQ 1 -->
            <div class="modern-faq-item active">

              <button class="modern-faq-question">
                <div class="faq-question-left">
                  <span class="faq-number">01</span>
                  <span>What makes alphaDENT different?</span>
                </div>

                <span class="faq-toggle">+</span>
              </button>

              <div class="modern-faq-answer">
                <p>
                  It's led by a Consultant Oral & Maxillofacial Surgeon with trauma-centre surgical experience, not just a general dentist.
                </p>
              </div>

            </div>


            <!-- FAQ 2 -->
            <div class="modern-faq-item">

              <button class="modern-faq-question">
                <div class="faq-question-left">
                  <span class="faq-number">02</span>
                  <span>Do you treat dental emergencies?</span>
                </div>

                <span class="faq-toggle">+</span>
              </button>

              <div class="modern-faq-answer">
                <p>
                  Yes — including facial injuries, jaw trauma, and severe tooth pain or infections.
                </p>
              </div>

            </div>


            <!-- FAQ 3 -->
            <div class="modern-faq-item">

              <button class="modern-faq-question">
                <div class="faq-question-left">
                  <span class="faq-number">03</span>
                  <span>Is tooth extraction painful?</span>
                </div>

                <span class="faq-toggle">+</span>
              </button>

              <div class="modern-faq-answer">
                <p>
                  No, we use modern anaesthesia and painless dentistry techniques for a comfortable experience.
                </p>
              </div>

            </div>


            <!-- FAQ 4 -->
            <div class="modern-faq-item">

              <button class="modern-faq-question">
                <div class="faq-question-left">
                  <span class="faq-number">04</span>
                  <span>When should my child first see a dentist?</span>
                </div>

                <span class="faq-toggle">+</span>
              </button>

              <div class="modern-faq-answer">
                <p>
                  By their first birthday or as soon as the first tooth appears.
                </p>
              </div>

            </div>

          </div>


          <!-- BUTTON -->
          <a href="contact.php" class="faq-contact-btn">
            Still have questions?
            <span>Contact Us →</span>
          </a>

        </div>


        <!-- RIGHT IMAGE -->
        <div class="faq-visual">

          <div class="faq-image-wrapper">

            <!-- Replace this image with your own -->
            <img
              src="assets/img/updated/faq.png"
              alt="Professional support team">

            <!-- Dark Overlay -->
            <div class="faq-image-overlay"></div>


            <!-- Floating Top Card -->
            <div class="faq-floating-card faq-floating-top">

              <div class="floating-icon">
                ✓
              </div>

              <div>
                <strong>Quick Support</strong>
                <span>We're here to help</span>
              </div>

            </div>


            <!-- Bottom Info Card -->
            <div class="faq-floating-card faq-floating-bottom">

              <div class="support-icon">
                ?
              </div>

              <div>
                <span>Need assistance?</span>
                <strong>Let's talk</strong>
              </div>

              <div class="arrow-circle">
                →
              </div>

            </div>

          </div>


          <!-- Decorative Elements -->
          <div class="faq-decoration faq-dot-one"></div>
          <div class="faq-decoration faq-dot-two"></div>
          <div class="faq-decoration faq-ring"></div>

        </div>

      </div>

    </section>



    <style>
      /* -----------------------------------------
       MAIN SECTION
    ----------------------------------------- */

      .modern-faq-section {
        position: relative;
        width: 100%;
        padding: 27px 20px;
        /*background:*/
        /*  radial-gradient(circle at 10% 20%,*/
        /*    rgba(37, 99, 235, 0.07),*/
        /*    transparent 30%),*/
        /*  #f8fafc;*/
        overflow: hidden;
      }


      .modern-faq-container {
        max-width: 1250px;
        margin: 0 auto;

        display: grid;
        grid-template-columns: 1fr 0.9fr;

        gap: 80px;
        align-items: center;
      }


      /* -----------------------------------------
       LEFT CONTENT
    ----------------------------------------- */

      .faq-content {
        width: 100%;
      }


      .faq-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        margin-bottom: 18px;

        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;

        /*color: #2563eb;*/
      }


      .faq-label span {
        width: 30px;
        height: 3px;

        border-radius: 10px;

        background: #2563eb;
      }


      .faq-content h2 {
        max-width: 600px;

        margin: 0 0 20px;

        font-size: clamp(36px, 4vw, 54px);
        line-height: 1.12;

        font-weight: 700;

        color: #0f172a;
        letter-spacing: -1.5px;
      }


      .faq-content h2 strong {
        color: #2563eb;
        font-weight: 700;
      }


      .faq-intro {
        max-width: 590px;

        margin: 0 0 35px;

        color: #00000;

        font-size: 16px;
        line-height: 1.8;
      }


      /* -----------------------------------------
       FAQ LIST
    ----------------------------------------- */

      .modern-faq-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
      }


      .modern-faq-item {
        position: relative;

        background: #ffffff;

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        overflow: hidden;

        transition: all 0.35s ease;
      }


      .modern-faq-item:hover {
        border-color: #bfdbfe;

        transform: translateX(4px);

        box-shadow:
          0 10px 30px rgba(15, 23, 42, 0.06);
      }


      .modern-faq-item.active {
        border-color: #bfdbfe;

        box-shadow:
          0 12px 35px rgba(37, 99, 235, 0.08);
      }


      /* -----------------------------------------
       QUESTION
    ----------------------------------------- */

      .modern-faq-question {
        width: 100%;

        border: none;
        outline: none;

        background: transparent;

        padding: 20px 22px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 15px;

        cursor: pointer;

        text-align: left;
      }


      .faq-question-left {
        display: flex;
        align-items: center;

        gap: 16px;

        color: #1e293b;

        font-size: 15px;
        font-weight: 600;

        transition: color 0.3s ease;
      }


      /*.modern-faq-item.active .faq-question-left {*/
      /*  color: #2563eb;*/
      /*}*/


      .faq-number {
        font-size: 12px;
        font-weight: 700;

        color: #94a3b8;

        min-width: 25px;
      }


      .modern-faq-item.active .faq-number {
        color: #2563eb;
      }


      /* -----------------------------------------
       TOGGLE
    ----------------------------------------- */

      .faq-toggle {
        flex-shrink: 0;

        width: 34px;
        height: 34px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #f1f5f9;

        color: #475569;

        font-size: 22px;
        font-weight: 300;

        transition:
          transform 0.35s ease,
          background 0.35s ease,
          color 0.35s ease;
      }


      .modern-faq-item.active .faq-toggle {
        background: #2563eb;

        color: #ffffff;

        transform: rotate(45deg);
      }


      /* -----------------------------------------
       ANSWER
    ----------------------------------------- */

      .modern-faq-answer {
        max-height: 0;

        overflow: hidden;

        opacity: 0;

        transition:
          max-height 0.45s ease,
          opacity 0.35s ease;
      }


      .modern-faq-answer p {
        margin: 0;

        padding:
          0 65px 22px;

        color: #00000;

        font-size: 14px;

        line-height: 1.75;
      }


      .modern-faq-item.active .modern-faq-answer {
        max-height: 250px;

        opacity: 1;
      }


      /* -----------------------------------------
       CONTACT BUTTON
    ----------------------------------------- */

      .faq-contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;

        margin-top: 28px;

        padding: 14px 20px;

        border-radius: 10px;

        background: #0f172a;

        color: #ffffff;

        text-decoration: none;

        font-size: 14px;
        font-weight: 600;

        transition: all 0.3s ease;
      }


      .faq-contact-btn span {
        color: #93c5fd;
      }


      .faq-contact-btn:hover {
        background: #2563eb;

        transform: translateY(-3px);

        box-shadow:
          0 10px 25px rgba(37, 99, 235, 0.25);
      }


      .faq-contact-btn:hover span {
        color: #ffffff;
      }


      /* -----------------------------------------
       RIGHT IMAGE
    ----------------------------------------- */

      .faq-visual {
        position: relative;

        min-height: 620px;

        display: flex;
        align-items: center;
        justify-content: center;
      }


      .faq-image-wrapper {
        position: relative;

        width: 100%;
        height: 570px;

        border-radius: 28px;

        overflow: hidden;

        box-shadow:
          0 30px 70px rgba(15, 23, 42, 0.18);
      }


      .faq-image-wrapper img {
        width: 100%;
        height: 100%;

        /* object-fit: cover; */

        display: block;

        transition: transform 0.8s ease;
      }


      .faq-image-wrapper:hover img {
        transform: scale(1.04);
      }


      /* -----------------------------------------
       IMAGE OVERLAY
    ----------------------------------------- */

      .faq-image-overlay {
        position: absolute;

        inset: 0;

        background:
          linear-gradient(180deg,
            rgba(15, 23, 42, 0.05) 0%,
            rgba(15, 23, 42, 0.15) 45%,
            rgba(15, 23, 42, 0.75) 100%);
      }


      /* -----------------------------------------
       FLOATING CARDS
    ----------------------------------------- */

      .faq-floating-card {
        position: absolute;

        z-index: 5;

        display: flex;
        align-items: center;

        background: rgba(255, 255, 255, 0.95);

        backdrop-filter: blur(15px);

        border: 1px solid rgba(255, 255, 255, 0.7);

        box-shadow:
          0 20px 50px rgba(15, 23, 42, 0.18);

        border-radius: 14px;
      }


      .faq-floating-top {
        top: 35px;
        left: 9px;

        padding: 14px 18px;

        gap: 12px;
      }


      .floating-icon {
        width: 40px;
        height: 40px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 11px;

        background: #dbeafe;

        color: #2563eb;

        font-size: 20px;
        font-weight: 700;
      }


      .faq-floating-card strong {
        display: block;

        color: #0f172a;

        font-size: 13px;

        margin-bottom: 3px;
      }


      .faq-floating-card span {
        display: block;

        color: #64748b;

        font-size: 11px;
      }


      .faq-floating-bottom {
        left: 30px;
        right: 30px;
        bottom: 30px;

        padding: 16px 18px;

        gap: 13px;
      }


      .support-icon {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #eff6ff;

        color: #2563eb;

        font-size: 20px;
        font-weight: 700;
      }


      .faq-floating-bottom>div:nth-child(2) {
        flex: 1;
      }


      .faq-floating-bottom span {
        margin-bottom: 4px;
      }


      .faq-floating-bottom strong {
        font-size: 15px;
      }


      .arrow-circle {
        width: 38px;
        height: 38px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #2563eb;

        color: #ffffff;

        font-size: 18px;

        transition: transform 0.3s ease;
      }


      .faq-floating-bottom:hover .arrow-circle {
        transform: translateX(4px);
      }


      /* -----------------------------------------
       DECORATIONS
    ----------------------------------------- */

      .faq-decoration {
        position: absolute;

        pointer-events: none;
      }


      .faq-dot-one {
        width: 80px;
        height: 80px;

        right: -15px;
        top: 40px;

        border-radius: 50%;

        background-image:
          radial-gradient(#2563eb 1.5px, transparent 1.5px);

        background-size: 10px 10px;

        opacity: 0.4;
      }


      .faq-dot-two {
        width: 60px;
        height: 60px;

        left: -15px;
        bottom: 70px;

        border-radius: 50%;

        background-image:
          radial-gradient(#94a3b8 1.5px, transparent 1.5px);

        background-size: 9px 9px;

        opacity: 0.5;
      }


      .faq-ring {
        width: 100px;
        height: 100px;

        border: 2px solid #dbeafe;

        border-radius: 50%;

        right: -35px;
        bottom: 80px;
      }


      /* =========================================================
       TABLET
    ========================================================= */

      @media (max-width: 1024px) {

        .modern-faq-section {
          padding: 80px 25px;
        }


        .modern-faq-container {
          grid-template-columns: 1fr 0.85fr;

          gap: 45px;
        }


        .faq-content h2 {
          font-size: 40px;
        }


        .faq-visual {
          min-height: 520px;
        }


        .faq-image-wrapper {
          height: 500px;
        }


        .faq-floating-top {
          left: -20px;
        }

      }


      /* =========================================================
       MOBILE / TABLET
    ========================================================= */

      @media (max-width: 767px) {

        .modern-faq-section {
          padding: 65px 16px;
        }


        .modern-faq-container {
          display: flex;
          flex-direction: column;

          gap: 55px;
        }


        .faq-content h2 {
          font-size: 35px;

          letter-spacing: -0.8px;
        }


        .faq-intro {
          font-size: 15px;

          line-height: 1.7;

          margin-bottom: 28px;
        }


        .modern-faq-question {
          padding: 17px 15px;
        }


        .faq-question-left {
          gap: 10px;

          font-size: 14px;
        }


        .faq-number {
          min-width: 22px;

          font-size: 10px;
        }


        .faq-toggle {
          width: 30px;
          height: 30px;

          font-size: 19px;
        }


        .faq-answer p {
          padding: 0 47px 19px;

          font-size: 13px;
        }


        .faq-visual {
          width: 100%;

          min-height: 450px;
        }


        .faq-image-wrapper {
          height: 440px;

          border-radius: 22px;
        }


        .faq-floating-top {
          top: 20px;
          left: 15px;
        }


        .faq-floating-bottom {
          left: 15px;
          right: 15px;

          bottom: 18px;
        }


        .faq-dot-one {
          right: 0;
        }


        .faq-ring {
          display: none;
        }

      }


      /* =========================================================
       SMALL MOBILE
    ========================================================= */

      @media (max-width: 480px) {

        .modern-faq-section {
          padding: 55px 13px;
        }


        .faq-label {
          font-size: 11px;

          letter-spacing: 1px;
        }


        .faq-label span {
          width: 22px;
        }


        .faq-content h2 {
          font-size: 30px;
        }


        .faq-intro {
          font-size: 14px;
        }


        .modern-faq-list {
          gap: 8px;
        }


        .modern-faq-item {
          border-radius: 11px;
        }


        .modern-faq-question {
          padding: 15px 12px;
        }


        .faq-question-left {
          gap: 8px;

          font-size: 13px;
        }


        .faq-number {
          display: none;
        }


        .faq-toggle {
          width: 28px;
          height: 28px;

          font-size: 18px;
        }


        .faq-answer p {
          padding:
            0 13px 17px;

          font-size: 13px;
        }


        .faq-contact-btn {
          width: 100%;

          justify-content: center;

          font-size: 13px;
        }


        .faq-visual {
          min-height: 390px;
        }


        .faq-image-wrapper {
          height: 380px;

          border-radius: 18px;
        }


        .faq-floating-top {
          top: 15px;
          left: 10px;

          padding: 10px 12px;
        }


        .floating-icon {
          width: 34px;
          height: 34px;

          font-size: 16px;
        }


        .faq-floating-bottom {
          left: 10px;
          right: 10px;

          bottom: 10px;

          padding: 12px;
        }


        .support-icon {
          width: 35px;
          height: 35px;

          font-size: 17px;
        }


        .arrow-circle {
          width: 33px;
          height: 33px;

          font-size: 15px;
        }

      }
    </style>


    <!-- =========================================================
     JAVASCRIPT
========================================================= -->

    <script>
      document.addEventListener("DOMContentLoaded", function() {

        const faqItems = document.querySelectorAll(".modern-faq-item");

        faqItems.forEach(function(item) {

          const question = item.querySelector(".modern-faq-question");

          question.addEventListener("click", function() {

            const isActive = item.classList.contains("active");


            /* Close all FAQ items */
            faqItems.forEach(function(faq) {

              faq.classList.remove("active");

            });


            /* Open clicked FAQ */
            if (!isActive) {

              item.classList.add("active");

            }

          });

        });

      });
    </script>

    <style>
      .vs-blog__wrap {
        border: 2px solid black;
        border-radius: 22px;
      }
    </style>

    <!-- Blog Part Start -->
    <section class="vs-blog z-index-common space">
      <div class="container">
        <div class="vs-title text-center animation-style2">
          <p class="vs-title__sub">
            <img src="assets/img/updated/fav.svg" width="46" alt="Icon" class="pe-1"> Blog & News 
          </p>
          <h2 class="vs-title__main title-anime">Our Most Latest Health News & Articles</h2>
        </div>
        <div class="swiper blogSlider" data-swiper data-xl="3" data-md="2" data-sm="1">
          <div class="swiper-wrapper">
            <?php
            $sql = "SELECT * FROM `blogs`";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
              <div class="swiper-slide">
                <div class="vs-blog__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                  <div class="blog_img">
                    <a href="blog/<?= $row['blog_url'] ?>"><img src="uploads/blogs/<?= $row['image'] ?>" alt="Image" loading="lazy"></a>

                  </div>
                  <div class="blog_content">

                    <div class="blog-txt">
                      <a href="blog/<?= $row['blog_url'] ?>">
                        <h3><?= $row['title'] ?></h3>
                      </a>
                      <div class="blog-btn">
                        <a class="readMore" <a href="blog/<?= $row['blog_url'] ?>">read more</a>

                      </div>
                    </div>
                  </div>
                </div>
              </div>

            <?php }  ?>
          </div>
        </div>
      </div>
    </section>
    <!-- Blog Part End -->
  </main>

  <?php include 'include/footer.php'; ?>

  <!--********************************
			Back To Top  
	******************************** -->
  <button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <span class="progress-circle">
      <svg viewBox="0 0 100 100">
        <circle class="bg" cx="50" cy="50" r="40"></circle>
        <circle class="progress" cx="50" cy="50" r="40"></circle>
      </svg>
      <span class="progress-percentage" id="progressPercentage">0%</span>
    </span>
  </button>

  <!-- Jquery -->
  <?php include 'include/foot.php'; ?>

</body>

</html>