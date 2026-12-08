<?php include('include/head.php'); ?>

<body>
  <!-- <header-start> -->
   <?php include('include/header.php'); ?>
   <!-- <header-end> -->
   <!--================================= Banner start-->
   <div class="pq-breadcrumb" style="background-image:url('images/Breadcrumb-img.png');">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-8">
               <nav aria-label="breadcrumb">
                  <div class="pq-breadcrumb-title">
                     <?php
                     $sql = "SELECT * FROM `services` WHERE `url` = '" . $_GET['url'] . "'";
                     $result = mysqli_query($con, $sql);
                     $row = mysqli_fetch_assoc($result);
                     ?>
                     <h1><?php echo $row['title']; ?></h1>
                  </div>
                  <div class="pq-breadcrumb-container">
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/prajit/"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="breadcrumb-item active"><?php echo $row['title']; ?></li>
                     </ol>
                  </div>
               </nav>
            </div>
         </div>
      </div>
   </div>

   <section>
      <div class="container">
         <div class="row discription-ser">
            <div class="col-lg-4">

               <div class="service-type service-port">
                  <?php
                  $current_url = isset($_GET['url']) ? $_GET['url'] : '';
                  ?>

                  <div class="menu-service-menu-container">
                     <ul class="menu">
                        <?php
                        $sql = "SELECT * FROM `services`";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_array($result)) {
                           $active_class = ($current_url == $row['url']) ? 'active' : '';
                        ?>
                           <li class="<?php echo $active_class; ?>">
                             
                    <a href="/prajit/service/<?= $row['url']; ?>">
                                 <?php echo $row['title']; ?>
                              </a>
                           </li>
                        <?php } ?>
                     </ul>
                  </div>

               </div>
            </div>

            <div class="col-lg-8">
               <?php
               $sql = "SELECT * FROM `services` WHERE `url` = '" . $_GET['url'] . "'";
               $result = mysqli_query($con, $sql);
               $row = mysqli_fetch_assoc($result);
               ?>
               <div class="pq-service-img">
                  <img src="<?php echo "/prajit/images/services/" . $row['image']; ?>" width="100%" alt="service" class="img-fluid"style="border-radius: 20px;">
               </div>
               <h4 class="pq-service-tittle"><?php echo $row['title']; ?></h4>
               <p class="pq-service-description"><?php echo $row['description']; ?></p>

            </div>
         </div>
      </div>
   </section>
   <!-- <Balance Body & Mind-service-end> -->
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
   <!-- custom scrollbar js -->
   <script src="js/jquery.mCustomScrollbar.min.js"></script>
   <!-- wow js -->
   <script src="js/wow.min.js"></script>
   <!--countTo js-->
   <script src="js/jquery.countTo.min.js"></script>
   <!--Maginfic-Popup js-->
   <script src="js/jquery.magnific-popup.min.js"></script>
   <!--custom js-->
   <script src="js/custom.js"></script>
</body>

<style>
   .menu li.active > a {
   color: #7FB82D !important;
   font-weight: bold;
}

</style>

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