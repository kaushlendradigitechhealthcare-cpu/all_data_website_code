<?php include('include/head.php'); ?>

<body>

  

   <!-- <header-start> -->
   <?php include('include/server.php'); ?>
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
                     <h1>Blog</h1>
                  </div>
                  <div class="pq-breadcrumb-container">
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/prajit/"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="breadcrumb-item active">Blog</li>
                     </ol>
                  </div>
               </nav>
            </div>
         </div>
      </div>
   </div>
   <!--=================================
         Banner end-->

   <section class="3-colume-grid">
      <div class="container">
         <div class="row">
            <div class="col-xl-12">
               <div class="pq-blog pq-blog-col-3">
                  <div class="row">
                     <?php
                     $results_per_page = 9;
                     if (isset($_GET['page']) && is_numeric($_GET['page'])) {
                        $current_page = $_GET['page'];
                     } else {
                        $current_page = 1;
                     }

                     $start_from = ($current_page - 1) * $results_per_page;
                     $sql = "SELECT * FROM `blogs` ORDER BY id DESC LIMIT $start_from, $results_per_page";
                     $res = mysqli_query($con, $sql);
                     while ($row = mysqli_fetch_assoc($res)) {
                     ?>

                        <div class="col-lg-4">
                           <div class="pq-blog-post pq-main-post-blog">
                             
                    <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                 <div class="pq-post-media">
                                    <img src="<?php echo "/prajit/images/blog/" . $row['image']; ?>" alt="pq-form-img" class="pq-post-img">
                                 </div>
                                 <div class="pq-blog-contain">
                                    <div class="pq-post-meta">
                                       <ul>
                                          <li class="pq-post-author">
                                             <i class="fa fa-user"></i>Dr. Prajit Majumdar
                                          </li>
                                       </ul>
                                    </div>

                                    <h5 class="pq-blog-title">
                    <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                          <?php echo substr($row['title'], 0, 50) . "..."; ?> </a></h5>

                                    <div class="pq-blog-info">
                                       <p> <?php echo substr($row['short_description'], 0, 250) . "..."; ?></p>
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

                     <?php
                     $sql_count = "SELECT COUNT(id) AS total FROM `blogs`";
                     $res_count = mysqli_query($con, $sql_count);
                     $row_count = mysqli_fetch_assoc($res_count);
                     $total_posts = $row_count['total'];

                     $total_pages = ceil($total_posts / $results_per_page);
                     ?>
                     <div class="col-lg-12">
                        <div class="pq-pagination">
                           <nav aria-label="Page navigation">
                              <ul class="page-numbers" style="display: flex; justify-content: center;"> 
                                 <li>
                                    <a class="next disabled next page-numbers" href="?page=<?php echo ($current_page < $total_pages) ? $current_page - 1 : $current_page ; ?>"> Prev </a>
                                 </li>
 
                                 <div class="pegi-dots page-numbers">
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                       <li><a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $current_page) ? 'active' : ''; ?> page-numbers">
                                             <?php echo $i; ?></a></li>
                                    <?php endfor; ?>
                                 </div>

                                 <li>
                                    <a class="next disabled next page-numbers" href="?page=<?php echo ($current_page < $total_pages) ? $current_page + 1 : $current_page ; ?>"> Next</a>
                                 </li>
                                  
                              </ul>
                           </nav>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!--=================================
         3-colume-grid end-->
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
   <!-- custom scrollbar js -->
   <script src="js/jquery.mCustomScrollbar.min.js"></script>
   <!-- wow js -->
   <script src="js/wow.min.js"></script>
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