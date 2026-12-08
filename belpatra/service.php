<!DOCTYPE html>
<html lang="en">

<?php include 'layouts/head.php'; ?>

<body>


    <!-- start page-wrapper -->
    <div class="page-wrapper">
         <div class="preloader">
            <div class="vertical-centered-box">
                <div class="content">
                    <div class="loader-circle"></div>
                    <div class="loader-line-mask">
                        <div class="loader-line"></div>
                    </div>
                    <img src="assets/images/preloader.svg" alt="">
                </div>
            </div>
        </div>
        
        <?php include 'layouts/header.php'; ?>
        <!-- end of header -->
        <!-- start wpo-page-title -->
        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>Service</h2>
                            <div class="breadcrumb-nav">
                                   <a href="index.php">Home</a>
                                    <span>•</span>
                               <span>Service</span>
                                 </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end page-title -->
        <!-- start wpo-Service-section -->
        <section class="wpo-Service-section-s3 section-padding" id="Service">
            <div class="container">
                <div class="wpo-Service-wrap">
                    <div class="row">

                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="wpo-Service-item wow fadeInUp" data-wow-duration="1000ms">
                                <div class="wpo-Service-img">
                                    <img src="assets/images/service/img-7.jpg" alt="">
                                </div>
                                <div class="wpo-Service-text">
                                    <h2>Our Best
                                        Services</h2>
                                </div>
                            </div>
                        </div>
                        <?php
                        include('include/connect.php');

                        $result = mysqli_query($con, "SELECT * FROM services WHERE status = 1");

                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="wpo-Service-item wow fadeInUp" data-wow-duration="1200ms">
                                    <div class="wpo-Service-img">
                                        <img src="uploads/service/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                                    </div>
                                    <div class="wpo-Service-text">
                                        <a href="service-details.php?url=<?= $row['url']; ?>">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end Service-section -->

        <?php include('layouts/footer.php'); ?>

    </div>
    <!-- end of page-wrapper -->

    <!-- All JavaScript files
    ================================================== -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Plugins for this template -->
    <script src="assets/js/modernizr.custom.js"></script>
    <script src="assets/js/jquery.dlmenu.js"></script>
    <script src="assets/js/jquery-plugin-collection.js"></script>
    <!-- Custom script for this template -->
    <script src="assets/js/script.js"></script>
</body>
</html>