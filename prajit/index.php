<?php include('include/head.php'); ?>

<body>
   <!-- <header-start> -->
   <?php include('include/server.php') ?>
   <?php include('include/header.php'); ?>
   <!-- <header-end> -->
   <!-- <banner-start> -->
   <div class="banner py-0">
      <!-- START Home 2 REVOLUTION SLIDER 6.6.3 -->
      <p class="rs-p-wp-fix"></p>

      <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel" data-ride="carousel">
         <div class="carousel-inner">
            <div class="carousel-item active">
               <img src="images/Dr Prajit Website banner/1.jpeg" class="d-block " width="100%" height="650px" alt="Slider">
            </div>
            <div class="carousel-item">
               <img src="images/Dr Prajit Website banner/2.png" class="d-block " width="100%" height="650px" alt="Slider">
            </div>
            <div class="carousel-item">
               <img src="images/Dr Prajit Website banner/3.jpeg" class="d-block" width="100%" height="650px" alt="Slider">
            </div>
         </div>
         <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
         </button>
         <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
         </button>
      </div>
      <!-- END REVOLUTION SLIDER -->
   </div>
   <!-- <banner-end> -->

   <!-- <about-section-start> -->
  <section class="about pq-grey-bg-color">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-12 col-xl-6 wow animated fadeInLeft">

                <div class="pq-section-title-style-1">

                    <span class="pq-section-sub-title">
                        ABOUT THE DOCTOR
                    </span>

                    <h5 class="pq-section-title">
                        Dr. Prajit Mazumdar
                    </h5>

                    <h6 class="about-doctor-qualification">
                        MBBS, MD (Medicine), DM (Nephrology) – Gold Medalist
                        <br>
                        <span>
                            Senior Consultant Nephrologist | Delhi &amp; NCR
                        </span>
                    </h6>

                    <p class="pq-section-description">
                        Dr. Prajit Mazumdar is a highly respected and experienced
                        nephrologist serving patients across Delhi and the NCR region.
                        With a strong academic background and a Gold Medal in
                        Nephrology, he is dedicated to providing expert, compassionate,
                        and evidence-based care for a wide range of kidney-related
                        conditions.
                    </p>

                    <p class="pq-section-description">
                        With years of clinical expertise, he specializes in the
                        diagnosis and management of:
                    </p>

                    <!-- EXPERTISE LIST -->
                    <div class="row g-0 pb-10 about-expertise-list">

                        <div class="col-lg-6 col-md-6">
                            <ul>
                                <li>Chronic Kidney Disease (CKD)</li>
                                <li>Diabetic Nephropathy</li>
                                <li>Glomerulonephritis</li>
                                <li>Renal Transplantation</li>
                                <li>Hemodialysis &amp; Peritoneal Dialysis</li>
                            </ul>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <ul>
                                <li>Kidney Stones</li>
                                <li>Elevated Serum Creatinine</li>
                                <li>Decreased Urine Output</li>
                                <li>Chronic Urinary Tract Infections (UTI)</li>
                                <li>Kidney-Related Hypertension</li>
                            </ul>
                        </div>

                    </div>

                    <!-- READ MORE BUTTON -->
                    <div class="col-lg-12 col-md-12 col-xl-12 px-0">
                        <div class="d-flex flex-column-reverse flex-md-row">

                            <div class="pq-button-container pq-about-btn">

                                <a class="pq-button pq-btn-flat" href="/prajit/about">

                                    <span class="pq-btn-text">
                                        Read More
                                    </span>

                                    <div class="pq-btn-cover">

                                        <span class="pq-btn-text pq-btn-cover-text">
                                            Read More
                                        </span>

                                        <div class="pq-btn-cover-bgrnd"></div>

                                    </div>

                                </a>

                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-lg-12 col-md-12 col-xl-6 wow animated fadeInRight">

                <div class="pq-about-img about-doctor-image">

                    <img
                        src="/prajit/images/about-img.png"
                        class="img-fluid"
                        alt="Dr. Prajit Mazumdar, Senior Consultant Nephrologist"
                        loading="lazy"
                    >

                </div>

            </div>

        </div>
    </div>
</section>
   <!-- <about-section-end> -->

   <!-- <how-work-start> -->
   <?php include('include/howtostart.php') ?>
   <!-- <how-work-end> -->

   <!-- <services-box-section-start> -->
 <section class="sv2 services-box">
   <div class="container">
      <div class="sv2-head">
         <div>
            <div class="sv2-eyebrow">WHAT WE OFFER</div>
            <h2 class="sv2-title">Our <span>Services</span></h2>
         </div>
         <div class="sv2-arrows">
            <button class="sv2-arrow sv2-prev" type="button" aria-label="Previous">&#8249;</button>
            <button class="sv2-arrow sv2-next" type="button" aria-label="Next">&#8250;</button>
         </div>
      </div>
 
      <div class="swiper sv2-swiper">
         <div class="swiper-wrapper">
            <?php
            $sql = "SELECT * FROM `services` LIMIT 6";
            $result = mysqli_query($con, $sql);
            $i = 0;
            while ($row = mysqli_fetch_assoc($result)) {
               $i++;
               $url   = htmlspecialchars($row['url'], ENT_QUOTES, 'UTF-8');
               $title = htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8');
               $img   = htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8');
               $plain = trim(strip_tags($row['short_description']));
               $desc  = htmlspecialchars(mb_strimwidth($plain, 0, 150, '...', 'UTF-8'), ENT_QUOTES, 'UTF-8');
            ?>
               <div class="swiper-slide">
                  <a href="/prajit/service/<?= $url ?>" class="sv2-card">
                     <img src="/prajit/images/services/<?= $img ?>" alt="<?= $title ?>" loading="lazy">
                     <!-- <span class="sv2-idx"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></span> -->
                     <div class="sv2-panel">
                        <h3 class="sv2-card-title"><?= $title ?></h3>
                        <p class="sv2-desc"><?= $desc ?></p>
                        <span class="sv2-link">Read More <b>&rarr;</b></span>
                     </div>
                  </a>
               </div>
            <?php } ?>
         </div>
      </div>
 
      <div class="sv2-foot">
         <!-- <div class="swiper-pagination sv2-progress"></div> -->
         <a class="sv2-btn" href="/prajit/service">View All Services <span>&rarr;</span></a>
      </div>
   </div>
</section>
 
<!-- Swiper JS (remove if already loaded in your footer) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
   document.addEventListener('DOMContentLoaded', function() {
      new Swiper('.sv2-swiper', {
         slidesPerView: 1.12,
         spaceBetween: 16,
         grabCursor: true,
         speed: 700,
         autoplay: {
            delay: 4500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
         },
         navigation: {
            nextEl: '.sv2-next',
            prevEl: '.sv2-prev'
         },
         pagination: {
            el: '.sv2-progress',
            type: 'progressbar'
         },
         breakpoints: {
            576: {
               slidesPerView: 1.5,
               spaceBetween: 18
            },
            768: {
               slidesPerView: 2,
               spaceBetween: 22
            },
            1200: {
               slidesPerView: 3,
               spaceBetween: 28
            }
         }
      });
   });
</script>
 
   <!-- <services-box-section-end> -->
      




   <!-- <counter-start> -->
<section class="counter cnl">
   <div class="container">
      <div class="cnl-head wow animated fadeInDown">
         <span class="cnl-sub">Why Choose Dr. Prajit Mazumdar</span>
         <h2 class="cnl-title">Expert care in Nephrology and Transplant</h2>
      </div>
 
      <div class="cnl-grid">
         <!-- Experience -->
         <div class="cnl-card wow animated fadeInUp">
            <div class="cnl-icon">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="9" r="6" />
                  <path d="M8.5 14.5 7 22l5-3 5 3-1.5-7.5" />
               </svg>
            </div>
            <div class="cnl-num">
               <h5 class="timer" data-to="12" data-speed="5000">12</h5>
               <span class="pq-counter-prefix">+</span>
            </div>
            <h5 class="cnl-label">Years of Experience</h5>
         </div>
 
         <!-- Patients -->
         <div class="cnl-card wow animated fadeInUp" data-wow-delay=".1s">
            <div class="cnl-icon">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                  <circle cx="9.5" cy="7" r="4" />
                  <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
               </svg>
            </div>
            <div class="cnl-num">
               <h5 class="timer" data-to="2500" data-speed="5000">2500</h5>
               <span class="pq-counter-prefix">+</span>
            </div>
            <h5 class="cnl-label">Happy Patients</h5>
         </div>
 
         <!-- Clinics -->
         <div class="cnl-card wow animated fadeInUp" data-wow-delay=".2s">
            <div class="cnl-icon">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M3 21h18M5 21V7l7-4 7 4v14" />
                  <path d="M12 9v6M9 12h6" />
               </svg>
            </div>
            <div class="cnl-num">
               <h5 class="timer" data-to="3" data-speed="5000">3</h5>
               <span class="pq-counter-prefix">+</span>
            </div>
            <h5 class="cnl-label">Clinics &amp; Hospitals</h5>
         </div>
 
         <!-- Publications -->
         <div class="cnl-card wow animated fadeInUp" data-wow-delay=".3s">
            <div class="cnl-icon">
               <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14z" />
                  <path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5M9 8h7M9 12h5" />
               </svg>
            </div>
            <div class="cnl-num">
               <h5 class="timer" data-to="20" data-speed="5000">20</h5>
               <span class="pq-counter-prefix">+</span>
            </div>
            <h5 class="cnl-label">Research Publications</h5>
         </div>
      </div>
   </div>
</section>


   <!-- <counter-end> -->

   <!-- why choose  section start -->
       <?php include('include/whychoose.php') ?>
   <!-- why choose  section end -->

   <!-- faq section start -->
       <?php include('include/faq.php') ?>
   <!-- faq section end -->
   <!-- <blog-section-start> -->
   <section class="blog pq-blog1-bg-color">

      <div class="container">
         <div class="row">
            <div class="col-lg-12 wow animated fadeInDown">
               <div class="pq-section-title-style-1 text-center">
                  <span class="pq-section-sub-title">Our Blogs</span>
                  <h5 class="pq-section-title">Featured News And Advice</h5>
               </div>
            </div>
            <div class="col-lg-12 wow animated fadeInUp">
               <div class="owl-carousel owl-loaded owl-drag" data-dots="false" data-nav="false" data-desk_num="3" data-lap_num="2"
                  data-tab_num="2" data-mob_num="1" data-mob_sm="1" data-autoplay="true" data-loop="true" data-margin="30">
                  <?php
                  $sql = "SELECT * FROM `blogs`";
                  $result = mysqli_query($con, $sql);
                  while ($row = mysqli_fetch_assoc($result)) {

                  ?>
                     <div class="col-lg-4" style="width: 100%;">
                        <div class="pq-blog-post pq-main-post-blog">
                          <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                              <div class="pq-post-media">
                                 <img src="<?php echo "/prajit/images/blog/" . $row['image']; ?>" width="100%" alt="pq-form-img" class="pq-post-img">
                              </div>
                              <div class="pq-blog-contain">
                                 <div class="pq-post-meta">
                                    <ul>
                                       <li class="pq-post-author">
                                          <i class="fa fa-user"></i>Dr. Prajit Mazumdar
                                       </li>
                                    </ul>
                                 </div>

                                 <h5 class="pq-blog-title"><a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                       <?php echo substr($row['title'], 0, 50) . "..."; ?> </a></h5>

                                 <div class="pq-blog-info">
                                    <p> <?php echo substr($row['short_description'], 0, 200) . "..."; ?></p>
                                 </div>

                                 <div class="pq-button-container">
                                    <a class="pq-button pq-btn-link"href="/prajit/blog/<?= $row['blog_url']; ?>">
                                       <span class="pq-btn-text">Read More</span>
                                    </a>
                                 </div>

                              </div>
                           </a>
                        </div>
                     </div>

                  <?php } ?>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- <blog-section-end> -->

   <!-- <diet-palan-chart> -->

   <!-- <diet-palan-chart> -->
   <!-- <footer-start> -->
   <?php include 'include/footer.php'; ?>

   <!-- <footer-end> -->
   <!--Back To Top start-->
   <div id="back-to-top">
      <div class="top" id="top">
         <a id="pq-back-to-top" href="#" class="on">
            <span class="pq-icon-up">
               <i class="ion-ios-arrow-up"></i> </span>
            <span class="pq-icon-up pq-icon-up-hover">
               <i class="ion-ios-arrow-up"></i> </span>
         </a>
      </div>
   </div>
   <!--Back To Top End-->
   <!--jquery js-->
   <script src="js/jquery.min.js"></script>
   <!--bootstrap js-->
   <script src="js/bootstrap.min.js"></script>
   <!--owl-carousal-->
   <script src="js/owl.carousel.min.js"></script>
   <!--progress-bar js-->
   <script src="js/progressbar.js"></script>
   <!--countTo js-->
   <script src="js/jquery.countTo.min.js"></script>
   <!-- wow js -->
   <script src="js/wow.min.js"></script>
   <!--Maginfic-Popup js-->
   <script src="js/jquery.magnific-popup.min.js"></script>
   <!-- Rev-Slider -->
   <script src="rev/js/rbtools.min.js"></script>
   <script src="rev/js/rs6.min.js"></script>
   <script src="js/rev-custom.js"></script>
   <!-- <isotope js> -->
   <script src="js/isotope.pkgd.min.js"></script>
   <!--custom js-->
   <script src="js/custom.js"></script>
</body>

<script>
   'undefined' === typeof _trfq || (window._trfq = []);
   'undefined' === typeof _trfd && (window._trfd = []), _trfd.push({
      'tccl.baseHost': 'secureserver.net'
   }, {
      'ap': 'cpbh-mt'
   }, {
      'server': 'sg2plmcpnl492384'
   }, {
      'dcenter': 'sg2'
   }, {
      'cp_id': '9858662'
   }, {
      'cp_cache': ''
   }, {
      'cp_cl': '8'
   }) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.
</script>
<script src='../../../../img1.wsimg.com/signals/js/clients/scc-c2/scc-c2.min.js'></script>


</html>