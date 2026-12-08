<?php include('include/server.php') ?>

   <?php
   $blog_url = $_GET['blog_url'];
   $sql = "SELECT * FROM `blogs` WHERE `blog_url` = '" . $_GET['blog_url'] . "'";
   $result = mysqli_query($con, $sql);
   $row = mysqli_fetch_assoc($result);
   ?>
   <title><?php echo $row['title']; ?></title>

   
<?php include('include/head.php'); ?>

<style>
   .recent-post {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      gap: 25px;
      border-radius: 10px;
   }
</style>

<body>

 

   <!-- <header-start> -->
   <?php include('include/header.php'); ?>

   <!-- <header-end> -->
   <!--=================================
         Banner start-->
   <div class="pq-breadcrumb" style="background-image:url('images/Breadcrumb-img.png');">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-lg-8">
               <nav aria-label="breadcrumb">
                  <div class="pq-breadcrumb-container">
                     <?php
                     $sql = "SELECT * FROM `blogs` WHERE `blog_url` = '" . $_GET['blog_url'] . "'";
                     $result = mysqli_query($con, $sql);
                     $row = mysqli_fetch_assoc($result);
                     ?>
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/prajit/"><i class="fas fa-home me-2"></i>Home</a></li>
                        <li class="breadcrumb-item"><a href="#">blog</a></li>
                        <li class="breadcrumb-item active"><?php echo $row['title']; ?></li>
                     </ol>
                  </div>
               </nav>
            </div>
            <div class="col-lg-4">
               <div class="pq-breadcrumb-img text-right wow fadeInRight"></div>
            </div>
         </div>
      </div>
   </div>
   <!--=================================
         Banner end-->
   <!--=================================
         single-blog-start-->
        <style>
/* ================================
   Blog Responsive Layout
================================ */

.blog-section {
    width: 100%;
    overflow: hidden;
}

/* Blog image */
.pq-post-media {
    width: 100%;
    overflow: hidden;
}

.pq-post-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
}

/* Blog content */
.pq-blog-contain {
    width: 100%;
    padding: 25px 0;
}

.pq-single-blog-title h3 {
    margin: 10px 0 15px;
    line-height: 1.35;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.text-dis {
    width: 100%;
}

.text-dis p {
    line-height: 1.8;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* Author */
.pq-post-meta ul {
    padding: 0;
    margin: 0;
    list-style: none;
}

.pq-post-author {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 14px;
}


/* ================================
   Sidebar
================================ */

.pq-sidebar-post {
    width: 100%;
}

.pq-main-menu.sidebar {
    width: 100%;
}

.pq-main-menu.sidebar .footer-title {
    margin-bottom: 20px;
}


/* Recent Post */
.pq-foote-recent-post {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
    margin-bottom: 18px;
}

.pq-foote-recent-post-media {
    flex: 0 0 90px;
    width: 90px;
    height: 75px;
    overflow: hidden;
    border-radius: 5px;
}

.pq-foote-recent-post-media img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.pq-foote-recent-post-info {
    min-width: 0;
    flex: 1;
}

.pq-foote-recent-post-info h6 {
    margin: 0;
    line-height: 1.4;
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.pq-foote-recent-post-info h6 a {
    text-decoration: none;
}


/* ================================
   Tablet
================================ */

@media (max-width: 991px) {

    .pq-blog-contain {
        padding: 20px 0;
    }

    .pq-single-blog-title h3 {
        font-size: 26px;
    }

    .pq-foote-recent-post {
        gap: 12px;
    }

    .pq-foote-recent-post-media {
        flex-basis: 85px;
        width: 85px;
        height: 70px;
    }
}


/* ================================
   Mobile
================================ */

@media (max-width: 767px) {

    .blog-section {
        padding-left: 0;
        padding-right: 0;
    }

    .pq-blog-contain {
        padding: 18px 0;
    }

    .pq-single-blog-title h3 {
        font-size: 22px;
        line-height: 1.4;
    }

    .text-dis p {
        font-size: 15px;
        line-height: 1.7;
    }

    .pq-post-author {
        font-size: 13px;
    }

    /* Sidebar spacing */
    .pq-sidebar-post {
        margin-top: 15px;
    }

    .pq-foote-recent-post {
        gap: 12px;
        margin-bottom: 15px;
    }

    .pq-foote-recent-post-media {
        flex: 0 0 80px;
        width: 80px;
        height: 65px;
    }

    .pq-foote-recent-post-info h6 {
        font-size: 15px;
    }
}


/* ================================
   Small Mobile
================================ */

@media (max-width: 480px) {

    .pq-single-blog-title h3 {
        font-size: 20px;
    }

    .text-dis p {
        font-size: 14px;
    }

    .pq-foote-recent-post-media {
        flex-basis: 75px;
        width: 75px;
        height: 60px;
    }

    .pq-foote-recent-post-info h6 {
        font-size: 14px;
    }

    .pq-post-author {
        font-size: 12px;
    }
}
    
</style>
        <section class="blog-section py-4">
    <div class="container">
        <div class="row g-4">

            <!-- Main Blog Content -->
            <div class="col-12 col-lg-8">
                <div class="pq-blog">
                    <div class="pq-blog-post">

                        <!-- Blog Image -->
                        <div class="pq-post-media">
                            <img 
                                src="<?php echo "/prajit/images/blog/" . $row['image']; ?>" 
                                alt="<?php echo htmlspecialchars($row['title']); ?>" 
                                class="pq-post-img img-fluid"
                            >
                        </div>

                        <!-- Blog Content -->
                        <div class="pq-blog-contain">

                            <div class="pq-post-meta">
                                <ul>
                                    <li class="pq-post-author">
                                        <i class="fa fa-user"></i>
                                        Dr. Prajit Majumdar
                                    </li>
                                </ul>
                            </div>

                            <div class="pq-single-blog-title">
                                <h3>
                                    <?php echo $row['title']; ?>
                                </h3>
                            </div>

                            <div class="text-dis">
                                <p>
                                    <?php echo $row['description']; ?>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            <!-- Sidebar -->
            <div class="col-12 col-lg-4">
                <div class="pq-sidebar-post pq-sidebars">

                    <div class="pq-main-menu sidebar">

                        <h4 class="footer-title">
                            Recent Posts
                        </h4>

                        <?php
                        $sql = "SELECT * FROM `blogs` ORDER BY `id` DESC LIMIT 3";
                        $result = mysqli_query($con, $sql);

                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <div class="pq-foote-recent-post">

                                <div class="pq-foote-recent-post-media">
                                    
                    <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                        <img 
                                            src="<?php echo "/prajit/images/blog/" . $row['image']; ?>" 
                                            alt="<?php echo htmlspecialchars($row['title']); ?>"
                                        >
                                    </a>
                                </div>

                                <div class="pq-foote-recent-post-info">
                                    <h6>
                                       
                    <a href="/prajit/blog/<?= $row['blog_url']; ?>">
                                            <?php echo $row['title']; ?>
                                        </a>
                                    </h6>
                                </div>

                            </div>

                        <?php } ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
   <!--=================================
         single-blog-end-->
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