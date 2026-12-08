<!DOCTYPE html>
<html lang="en">


<?php include('layouts/head.php'); ?>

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
        <!-- start preloader -->

        <!-- end preloader -->
        <!-- Start header -->
        <?php include('layouts/header.php'); ?>
        <!-- end of header -->
        <!-- start wpo-page-title -->

        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>About Us</h2>
                            <div class="breadcrumb-nav">
                                <a href="index.php">Home</a>
                                <span>•</span>
                                <span>About</span>
                            </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end page-title -->
        <!-- start of wpo-about-section -->
        <section class="wpo-about-section section-padding">
            <div class="container">
                <div class="wpo-about-wrap">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-item wow fadeInLeftSlow" data-wow-duration="1500ms">
                                <div class="wpo-about-img">
                                    <img src="assets/belpatraimages/about1.png" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-text wow fadeInRightSlow" data-wow-duration="1600ms">
                                <h2>About Us</h2>
                                <h4>We Are The Best Wedding Planner & Decor.</h4>
                                <p>
                                    At The Belpatra Weddings, we believe every love story deserves a celebration as unique as the two people at its heart. Nestled close to the misty hills of Nainital and the wild beauty of Jim Corbett, we have built our name on turning dreams into unforgettable, real-life moments. From intimate mountain ceremonies to grand destination weddings across India, we bring together creativity, precision, and heart to craft weddings that feel effortless — even when a thousand details are being managed behind the scenes.
                                    We understand that weddings in India are as much about family and tradition as they are about romance, which is why our planning process always makes space for rituals, elders' wishes, and cultural nuances alongside modern aesthetics. </p>
                                <!-- <a href="contact.html" class="theme-btn">APPOINMENT</a> -->
                            </div>
                        </div>
                    </div>
                </div>

                <section class="wpo-story-section-s3 section-padding pb-0" id="story">
                    <div class="container">
                        <div class="wpo-section-title">

                            <h2> Memorable Wedding Experiences</h2>
                        </div>

                        <div class="wpo-story-wrap">
                            <!-- Story 3 -->
                            <div class="wpo-story-item">
                                <div class="wpo-story-img-wrap wow fadeInLeftSlow" data-wow-duration="1700ms">
                                    <div class="wpo-story-img">
                                        <img src="assets/belpatraimages/head-new.png" alt="Wedding Celebration">
                                    </div>
                                </div>

                                <div class="wpo-story-content wow fadeInRightSlow" data-wow-duration="1700ms">
                                    <div class="wpo-story-content-inner">
                                        <h2>Meet Our Founder</h2>
                                        <span>-Divyanshu Sharma</span>

                                        <p>
                                            At the heart of our journey is Divyanshu Sharma, the visionary founder whose passion for creating unforgettable celebrations has transformed countless weddings into timeless memories. With over 8 years of experience in the wedding and event industry, Divyanshu has successfully planned and managed weddings across PAN India, earning a reputation for creativity, precision, and excellence.

                                            From intimate ceremonies to lavish destination weddings, Divyanshu believes that every celebration should reflect the unique story of the couple. His expertise lies in understanding clients' dreams and turning them into beautifully curated experiences that are elegant, seamless, and deeply personal.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </section>

                <div class="wpo-about-wrap">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-12 order-lg-1 order-2">
                            <div class="wpo-about-text wow fadeInLeftSlow" data-wow-duration="1700ms">
                                <h2>Our Story</h2>
                                <h4>Our Company Has a Great Mission & Policy</h4>
                                <p>The Belpatra Weddings was born out of a simple realisation — that wedding planning in India needed more heart and less chaos. Our founders, coming from backgrounds in interior design, event management, and corporate celebrations, joined forces with one shared mission: to take the stress out of one of life's biggest milestones and replace it with joy, ease, and beauty.
                                </p>
                                <a href="contact.php" class="theme-btn">CONTACT US</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12 order-lg-2 order-1">
                            <div class="wpo-about-item wow fadeInRightSlow" data-wow-duration="1800ms">
                                <div class="wpo-about-img">
                                    <img src="assets/belpatraimages/about-3.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of wpo-about-section -->
        <!-- start wpo-Service-section -->
        <!-- <section class="wpo-Service-section section-padding pt-0" id="Service">
            <div class="container">
                <div class="wpo-section-title">
                    <h4>Our Services</h4>
                    <h2>WHAT WE OFFER FOR YOU</h2>
                </div>


                <div class="wpo-Service-wrap">
                    <div class="row">
                        < ?php
                        include('include/connect.php');

                        $result = mysqli_query($con, "SELECT * FROM services WHERE status = 1");

                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                                <div class="wpo-Service-item">
                                    <div class="wpo-Service-img">
                                        <img src="uploads/service/< ?php echo $row['image']; ?>" alt="< ?php echo htmlspecialchars($row['title']); ?>">
                                    </div>
                                    <div class="wpo-Service-text">
                                        <a href="service-details.php?id=< ?php echo $row['id']; ?>">
                                            < ?php echo htmlspecialchars($row['title']); ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        < ?php } ?>
                    </div>


                </div>
            </div> 
        </section> -->
        <!-- end Service-section -->
        <!-- start wpo-fun-fact-section -->
        <section class="wpo-fun-fact-section">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-fun-fact-grids clearfix">
                            <div class="grid">
                                <div class="info">
                                    <h3><span class="odometer" data-count="1360">00</span>+</h3>
                                    <p>Happy Couples</p>
                                </div>
                                <div class="flower"><img src="assets/belpatraimages/happycouple.png" alt=""></div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <h3><span class="odometer" data-count="503">00</span>+</h3>
                                    <p>Decoration</p>
                                </div>
                                <div class="flower"><img src="assets/belpatraimages/decoration.png" alt=""></div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <h3><span class="odometer" data-count="250">00</span>+</h3>
                                    <p>Wedding</p>
                                </div>
                                <div class="flower"><img src="assets/belpatraimages/thumbnail_session.png" alt=""></div>
                            </div>
                            <div class="grid">
                                <div class="info">
                                    <h3><span class="odometer" data-count="200">00</span>+</h3>
                                    <p>Location</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <section class="wpo-banner-section">
            <h4>We Are Waiting for Celebrate Your Happiness</h4>
        </section>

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