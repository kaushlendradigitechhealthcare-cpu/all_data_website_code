<!DOCTYPE html>
<html lang="en">




<head>
    <?php include 'layouts/head.php'; ?>
</head>

<body>
    <?php
    include("include/connect.php");

    $url = mysqli_real_escape_string($con, $_GET['url']);

    $sql = "SELECT * FROM services WHERE url='$url' LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        $services = mysqli_fetch_assoc($result);
    } else {
        header("Location: service-details.php");
        exit;
    }
    ?>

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
        <style>
            .wpo-service-details-area .row {
                align-items: flex-start;
            }

            .service-details-scroll-area {
                display: flex;
                flex-wrap: wrap;
                align-items: flex-start;
            }

            .service-details-left {
                height: calc(100vh - 180px);
                min-height: 560px;
                overflow-y: auto;
                padding-right: 20px;
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            .service-details-left::-webkit-scrollbar {
                width: 0;
                background: transparent;
            }

            .wpo-minimal-img {
                overflow: hidden;
                border-radius: 24px;
                margin-bottom: 30px;
                max-height: 420px;
            }

            .wpo-minimal-img img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 24px;
                display: block;
            }

            .sticky-sidebar {
                position: sticky;
                top: 120px;
            }

            @media(max-width:991px) {
                .service-details-left {
                    height: auto;
                    max-height: none;
                    overflow: visible;
                    padding-right: 0;
                }

                .sticky-sidebar {
                    position: relative;
                    top: 0;
                }
            }
        </style>

        <!-- Start header -->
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
                                <span>Service Details</span>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end page-title -->
        <!-- start wpo-Service-single -->
        <div class="wpo-service-details-area section-padding" style="margin-top: 66px;">
            <div class="container">
                <div class="row service-details-scroll-area">
                    <div class="col-lg-8 col-12 service-details-left">
                        <div class="wpo-minimal-wrap">
                            <div class="wpo-minimal-img">
                                <img src="uploads/service/<?php echo $services['image']; ?>" alt="<?php echo $services['title']; ?>">
                            </div>
                            <ul>

                            </ul>
                        </div>
                        <div class="wpo-p-details-section">
                            <h2><?php echo $services['title']; ?></h2>
                            <p><?php echo $services['short_description']; ?></p>
                            <p>The majority have suffered alteration in some form or randomised words which don't
                                look even slightly believable. If you are going to use a passage of Lorem Ipsum, you
                                need to be sure there isn't anything embarrassing hidden.</p>
                            <div class="process-wrap">
                                <h5>Our Work Process</h5>

                                <div class="row">

                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="process-item">
                                            <div class="process-icon">
                                                <i class="fi flaticon-dove"></i>
                                            </div>

                                            <div class="process-text">
                                                <h3>Consultation & Planning</h3>
                                                <p>We begin by understanding your vision, preferences, budget, and expectations to create a personalized wedding plan that reflects your unique love story.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="process-item">
                                            <div class="process-icon">
                                                <i class="fi flaticon-edit"></i>
                                            </div>

                                            <div class="process-text">
                                                <h3>Design & Coordination</h3>
                                                <p>Our team curates elegant décor, selects trusted vendors, manages timelines, and coordinates every detail to ensure a seamless wedding experience.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-md-6 col-12">
                                        <div class="process-item">
                                            <div class="process-icon">
                                                <i class="fi flaticon-wedding"></i>
                                            </div>

                                            <div class="process-text">
                                                <h3>Execution & Celebration</h3>
                                                <p>On your special day, we oversee every aspect of the event with precision, allowing you and your family to enjoy each beautiful moment without any stress.</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <p><?php echo $services['description']; ?></p>
                        </div>
                        <!-- end wpo-faq-section -->
                    </div>
                    <div class="col-lg-4 col-12 service-details-right">
                        <div class="sticky-sidebar">
                            <div class="blog-sidebar">


                                <div class="widget category-widget">
                                    <h3>Services</h3>
                                    <ul>
                                        <?php
                                        include('include/connect.php');

                                        $result = mysqli_query($con, "SELECT * FROM services WHERE status = 1");

                                        while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                            <li>
                                                <a href="service-details.php?url=<?= $row['url']; ?>">
                                                    <?php echo htmlspecialchars($row['title']); ?>
                                                </a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                                <div class="widget wpo-instagram-widget">
                                    <div class="widget-title">
                                        <h3>Gallery</h3>
                                    </div>

                                    <ul class="d-flex flex-wrap">

                                        <?php
                                        include('include/connect.php');

                                        $gallery = mysqli_query($con, "SELECT id, title, image FROM gallery WHERE status = 1 ORDER BY id DESC LIMIT 6");

                                        while ($row = mysqli_fetch_assoc($gallery)) {
                                        ?>

                                            <li>
                                                <a href="uploads/gallery/<?php echo $row['image']; ?>" target="_blank">
                                                    <img src="uploads/gallery/<?php echo $row['image']; ?>"
                                                        alt="<?php echo htmlspecialchars($row['title']); ?>">
                                                </a>
                                            </li>

                                        <?php } ?>

                                    </ul>
                                </div>
                                <!-- <div class="widget category-widget">
                                    <h3>Blogs</h3>
                                    <ul>
                                        < ?php
                                        include('include/connect.php');

                                        $result = mysqli_query($con, "SELECT * FROM blogs WHERE status = 1");

                                        while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                            <li>
                                                <a href="blog-details.php?url=< ?= $row['blog_url']; ?>">
                                                    < ?php echo htmlspecialchars($row['title']); ?>
                                                </a>
                                            </li>
                                        < ?php } ?>
                                    </ul>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end Service-single -->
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