<?php include('include/head.php'); ?>


<body>
   <!-- <header-start> -->
   <?php include('include/server.php') ?>
   <?php include('include/header.php'); ?>
   <!-- <header-end> -->
   <!--=================================
         Banner start-->
   <div class="pq-breadcrumb" style="background-image:url('images/Breadcrumb-img.png');">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-8">
               <nav aria-label="breadcrumb">
                  <div class="pq-breadcrumb-title">
                     <h1>our service</h1>
                  </div>
                  <div class="pq-breadcrumb-container">
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/prajit/"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="breadcrumb-item active">our service</li>
                     </ol>
                  </div>
               </nav>
            </div>
         </div>
      </div>
   </div>
   <!--=================================
         Banner end-->
   <!-- <services-box-section-start> -->
   <section class="services-box">
      <div class="container">
         <div class="row">
            <div class="col-lg-12">
               <div class="pq-section-title-style-1 text-center">
                  <span class="pq-section-sub-title">WHAT WE OFFER</span>
                  <h5 class="pq-section-title">Our Diet & Nutrition Services</h5>
               </div>
            </div>
         </div>




         <div class="row pq-main2-fancy-box">
            <?php
            $sql = "SELECT * FROM `services`";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
               <div class="col-lg-6 col-md-6 col-xl-4 d-flex" style="margin-top: 15px;">
                  <div class="pq-fancy-box-2 ">
                     <div class="hfdfeoi">
                        <a href="/prajit/service/<?= $row['url']; ?>" class="pq-fancy-box" style="color: white;">
                           <div class="pq-fancy-box-hoverbg"
                              style="background-image: url('<?php echo "/prajit/images/services/" . $row['image']; ?>'); width: 100%; background-size: cover;">
                           </div>
                           <div class="pq-fancy-box-info">
                           <div class="pq-icon">
                              <img src="<?php echo "/prajit/images/services/" . $row['image']; ?>" width="100%" alt="">
                           </div>
                           <div class="pq-fancy-box-info">
                              <h5 class="pq-fancy-box-title"><?php echo $row['title']; ?></h5>
                              <div class="pq-fancy-box-content">
                                 <p class="pq-fancybox-description"><?= substr($row['short_description'], 0, 150)  ?>...</p>
                              </div>
                           </div>     
                        </div>
                           <div class="pq-button-container">
                              <a class="pq-button pq-btn-link" href="/prajit/service/<?= $row['url']; ?>">
                                 <span class="pq-btn-text">Read More</span>
                              </a>
                           </div>
                        </a>
                     </div>
                  </div>
               </div>
            <?php } ?>
         </div>


      </div>
   </section>
   <!-- <services-box-section-end> -->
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

                           <h5 class="pq-blog-title">
                    <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                 <?php echo substr($row['title'], 0, 50) . "..."; ?> </a></h5>

                           <div class="pq-blog-info">
                              <p> <?php echo substr($row['short_description'], 0, 200) . "..."; ?></p>
                           </div>

                           <div class="pq-button-container">
                              <a class="pq-button pq-btn-link"
                     href="/prajit/blog/<?= $row['blog_url']; ?>">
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
   <!-- custom scrollbar js -->
   <script src="js/jquery.mCustomScrollbar.min.js"></script>
   <!-- wow js -->
   <script src="js/wow.min.js"></script>
   <!--progress-bar js-->
   <script src="js/progressbar.js"></script>
   <!--countTo js-->
   <script src="js/jquery.countTo.min.js"></script>
   <!--Maginfic-Popup js-->
   <script src="js/jquery.magnific-popup.min.js"></script>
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