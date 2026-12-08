<!DOCTYPE html>
<html lang="en">
<?php include('layouts/head.php'); ?>

<body>
    <?php
    session_start();
    ?>
    <?php
    include('include/connect.php'); // Database connection

    $serviceQuery = mysqli_query($con, "SELECT id, title FROM services WHERE status='1' ");
    ?>

    <!-- start page-wrapper -->
    <div class="page-wrapper">
        <!-- start preloader -->
        <div class="preloader">
            <div class="vertical-centered-box">
                <div class="content">
                    <div class="loader-circle"></div>
                    <div class="loader-line-mask">
                        <div class="loader-line"></div>
                    </div>
                    <!-- <img src="assets/images/preloader.svg" alt=""> -->
                </div>
            </div>
        </div>
        <!-- end preloader -->
        <!-- Start header -->

        <?php
        include('include/connect.php');

        $serviceMenu = mysqli_query($con, "SELECT title, url FROM services WHERE status = 1 ORDER BY id DESC");
        ?>

        <?php include 'layouts/header.php'; ?>

        <!-- < ?php include('layouts/header.php'); ?> -->
        <!-- start of wpo-hero-section -->
        <section class="wpo-hero-section">

            <video class="hero-video" autoplay muted loop playsinline preload="auto">
                <source src="assets/videos/banner.mp4" type="video/mp4">
            </video>

        </section>
        <!-- end of wpo-hero-section-->
        <!-- start of wpo-about-section -->
        <section class="wpo-about-section section-padding">
            <div class="container">
                <div class="wpo-about-wrap about-bg">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-item wow fadeInLeftSlow" data-wow-duration="1500ms">
                                <div class="wpo-about-img">
                                    <img src="assets/belpatraimages/homeabout2.png" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="wpo-about-text wow fadeInRightSlow" data-wow-duration="1600ms">
                                <h2>About Us</h2>
                                <h4> We Are The Best Wedding.</h4>
                                <p>At The Belpatra Weddings, we believe every love story deserves a celebration as unique as the two people at its heart. Nestled close to the misty hills of Nainital and the wild beauty of Jim Corbett, we have built our name on turning dreams into unforgettable, real-life moments. From intimate mountain ceremonies to grand destination weddings across India, we bring together creativity, precision, and heart to craft weddings that feel effortless — even when a thousand details are being managed behind the scenes.
                                </p>
                                <a href="contact.php" class="theme-btn">APPOINTMENT</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- end of wpo-about-section -->
        <!-- start wpo-Service-section -->
        <section class="wpo-Service-section-s2 section-padding">
            <h2 class="hidden">Services</h2>

            <div class="container">
                <div class="row">
                    <div class="wpo-Service-text">
                        <h2>Our Best
                            Services</h2>
                    </div>

                    <?php
                    include('include/connect.php');

                    $result = mysqli_query($con, "SELECT * FROM services WHERE status = 1");

                    while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                        <div class="col-lg-4 col-md-6 col-12 mb-4">
                            <div class="wpo-Service-item">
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
        </section>


        <section class="wpo-about-section section-padding">
            <div class="container">

                <div class="wpo-about-wrap ">
                    <div class="row">
                        <div class="col-lg-6 col-md-12 col-12 order-lg-1 order-2">
                            <div class="wpo-about-text wow fadeInLeftSlow" data-wow-duration="1700ms">
                                <h2>Our Story</h2>
                                <h4>Our Company Has a Great Mission & Policy</h4>
                                <p>The Belpatra Weddings was born out of a simple realisation — that wedding planning in India needed more heart and less chaos.Our mission is straightforward — every couple, regardless of budget or scale, deserves a wedding that feels personal, organised, and magical.Our policy is built on three pillars: transparency, creativity, and reliability. We believe in honest communication with our clients at every stage — clear timelines, clear costs, and clear expectations.
                                </p>
                                <a href="contact.php" class="theme-btn">CONTACT US</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12 order-lg-2 order-1">
                            <div class="wpo-about-item wow fadeInRightSlow" data-wow-duration="1800ms">
                                <div class="wpo-about-img">
                                    <img src="assets/belpatraimages/3.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
        <section class="wpo-video-section-s2 section-padding pt-0">
            <h2 class="hidden">some</h2>
            <div class="container">
                <div class="video-wrap">
                    <img src="assets/belpatraimages/thumb_new.svg" alt="">
                    <!--<a href="https://www.youtube.com/embed/ZpeFEBMRCyM" class="video-btn" data-type="iframe"><i-->
                    <!--        class="fi flaticon-play"></i></a>-->
                </div>
            </div>
        </section>
        <!-- start wpo-portfolio-section -->
        <section class="wpo-portfolio-section-s2 pb-0 section-padding" id="gallery">
            <div class="container">
                <div class="wpo-section-title">
                    <h4>Sweet Memories</h4>
                    <h2>Our Captured Moments</h2>
                </div>
                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/images/portfolio/10.jpg" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/images/portfolio/10.jpg" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/belpatraimages/memories-1.png" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/belpatraimages/memories-1.png" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/belpatraimages/memories-2.png" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/belpatraimages/memories-2.png" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/belpatraimages/memories-3.png" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/belpatraimages/memories-3.png" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/belpatraimages/memories-4.png" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/belpatraimages/memories-4.png" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/belpatraimages/memories-5.png" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/belpatraimages/memories-5.png" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="grid">
                                    <div class="img-holder">
                                        <a href="assets/images/portfolio/11.jpg" class="fancybox"
                                            data-fancybox-group="gall-1">
                                            <img src="assets/images/portfolio/11.jpg" alt class="img img-responsive">
                                            <div class="hover-content">
                                                <i class="ti-plus"></i>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>

        <section class="instagram-section">
            <div class="instagram-overlay"></div>

            <div class="container">

                <div class="section-title">
                    <span>FOLLOW OUR LOVE STORY</span>
                    <h2>Captured Moments</h2>
                </div>

                <div class="instagram-grid">

                    <div class="insta-card">
                        <iframe src="https://www.instagram.com/reel/DXQS6GsD7uh/embed"
                            frameborder="0"
                            scrolling="no"
                            allowtransparency="true">
                        </iframe>
                    </div>

                    <div class="insta-card">
                        <iframe src="https://www.instagram.com/reel/DXQS6GsD7uh/embed"
                            frameborder="0"
                            scrolling="no"
                            allowtransparency="true">
                        </iframe>
                    </div>

                    <div class="insta-card">
                        <iframe src="https://www.instagram.com/reel/DXQS6GsD7uh/embed"
                            frameborder="0"
                            scrolling="no"
                            allowtransparency="true">
                        </iframe>
                    </div>

                    <div class="insta-card">
                        <iframe src="https://www.instagram.com/reel/DXQS6GsD7uh/embed"
                            frameborder="0"
                            scrolling="no"
                            allowtransparency="true">
                        </iframe>
                    </div>

                </div>

                <div class="instagram-btn">
                    <a href="https://instagram.com/" target="_blank">
                        Follow On Instagram
                    </a>
                </div>

            </div>
        </section>

        <section class="wpo-portfolio-section section-padding pt-120" >
            <div class="container">
                <div class="wpo-section-title">
                    <h4>Amazing Work</h4>
                    <h2>FEATURED WEDDING STORY</h2>
                </div>
                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">
                                <div class="grid wow fadeInUp" data-wow-duration="1000ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/mehandi2.png" alt="">
                                        <div class="portfolio-content">


                                        </div>
                                    </div>
                                </div>
                                <div class="grid wow fadeInUp" data-wow-duration="1300ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/mehandirachene.png" alt="">
                                        <div class="portfolio-content">


                                        </div>
                                    </div>
                                </div>
                                <div class="grid wow fadeInUp" data-wow-duration="1000ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/feature-wed-3.png" alt="">
                                        <div class="portfolio-content">
                                            <h4>Alia & Gaurav</h4>
                                            <span>India - 14 Sep 2019</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid wow fadeInUp" data-wow-duration="1300ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/feature-wed-1.png" alt="">
                                        <div class="portfolio-content">
                                            <h4>Rihanna & Ishan</h4>
                                            <span>India - 28 Oct 2020</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid wow fadeInUp" data-wow-duration="1600ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/feature-wed-4.png" alt="">
                                        <div class="portfolio-content">
                                            <h4>Kirti & Lokesh</h4>
                                            <span>Uttarakhand - 22 June 2022</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid wow fadeInUp" data-wow-duration="1900ms">
                                    <div class="img-holder">
                                        <img src="assets/belpatraimages/feature-wed-2.png" alt="">
                                        <div class="portfolio-content">
                                            <h4>Sara & Deepak</h4>
                                            <span>Singapore - 16 May 2022</span>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>

            </div> <!-- end container -->
        </section>
        <section class="wpo-banner-section">
            <h4>We Are Waiting for Celebrate Your Happiness</h4>
        </section>

        <section class="wpo-contact-section section-padding pt-0">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col col-xl-4 col-lg-3 col-md-3 col-12">
                        <div class="contact-img">
                            <img src="assets/belpatraimages/enquiry1.png" alt="">
                        </div>
                    </div>
                    <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                        <div class="wpo-contact-section-wrapper">
                            <div class="wpo-contact-form-area">
                                <div class="wpo-section-title">
                                    <h4>Lets Meet</h4>
                                    <h2>Make An Inquiry</h2>
                                </div>
                                <form method="post" action="form.php">

                                    <div>
                                        <input type="text" class="form-control" name="name" id="name"
                                            placeholder="Your Name*" required>
                                    </div>

                                    <div>
                                        <input type="email" class="form-control" name="email" id="email"
                                            placeholder="Your Email*" required>
                                    </div>

                                    <div>
                                        <input type="tel" class="form-control" name="phone" id="phone"
                                            placeholder="Your Phone*" required>
                                    </div>

                                    <div>
                                        <select name="service" class="form-control" required>
                                            <option value="">Select Service</option>

                                            <?php while ($service = mysqli_fetch_assoc($serviceQuery)) { ?>
                                                <option value="<?= $service['id']; ?>">
                                                    <?= htmlspecialchars($service['title']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>

                                    <div class="fullwidth">
                                        <textarea class="form-control" name="message" id="message"
                                            placeholder="Message..." required></textarea>
                                    </div>

                                    <div class="submit-area">
                                        <button type="submit" name="submit" class="theme-btn-s3">
                                            Get in Touch
                                        </button>

                                        <div id="c-loader">
                                            <i class="ti-reload"></i>
                                        </div>
                                    </div>



                                </form>
                            </div>
                            <div class="vector-1">
                                <img src="assets/images/contact/1.png" alt="">
                            </div>
                            <div class="vector-2">
                                <img src="assets/images/contact/2.png" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col col-xl-4 col-lg-3 col-md-3 col-12">
                        <div class="contact-img">
                            <img src="assets/belpatraimages/enquiry-bg.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- gallery -->

        <section class="wpo-portfolio-section-s4 pt-120 pb-0 section-padding"  style="background: linear-gradient(45deg, #b53f9aba, #cbae647a);">
            <div class="container">

                <div class="wpo-section-title">
                    <h4>Amazing Work</h4>
                    <h2>Our Best Captured Moments</h2>
                </div>

                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">

                                <!-- Gallery Item 1 -->
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/homegallery/5.png" alt="Royal Wedding">
                                        <div class="portfolio-content">
                                            <h4>
                                                <a href="javascript:void(0);" class="gallery-open"
                                                    data-image="assets/homegallery/5.png">
                                                    Royal Wedding Celebration
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gallery Item 2 -->
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/homegallery/6.png" alt="Destination Wedding">
                                        <div class="portfolio-content">
                                            <h4>
                                                <a href="javascript:void(0);" class="gallery-open"
                                                    data-image="assets/homegallery/6.png">
                                                    Destination Wedding
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gallery Item 3 -->
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/homegallery/haldi-ceremony.png" alt="Haldi Ceremony">
                                        <div class="portfolio-content">
                                            <h4>
                                                <a href="javascript:void(0);" class="gallery-open"
                                                    data-image="assets/homegallery/haldi-ceremony.png">
                                                    Haldi Ceremony
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gallery Item 4 -->
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/homegallery/8.png" alt="Wedding Decor">
                                        <div class="portfolio-content">
                                            <h4>
                                                <a href="javascript:void(0);" class="gallery-open"
                                                    data-image="assets/homegallery/8.png">
                                                    Luxury Wedding Decor
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gallery Item 5 -->
                                <div class="grid">
                                    <div class="img-holder">
                                        <img src="assets/homegallery/9.png" alt="Mandap Decoration">
                                        <div class="portfolio-content">
                                            <h4>
                                                <a href="javascript:void(0);" class="gallery-open"
                                                    data-image="assets/homegallery/9.png">
                                                    Floral Mandap Design
                                                </a>
                                            </h4>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <?php include('testimonial.php'); ?>


        <?php include('component/faq.php'); ?>

        <section class="wpo-blog-section section-padding" style="background: beige;">
            <div class="container">

                <div class="wpo-section-title">
                    <h4>Latest News</h4>
                    <h2>Read Our Wedding News</h2>
                </div>

                <div class="wpo-blog-items">
                    <div class="sortable-gallery">
                        <div class="gallery-filters"></div>

                        <div class="row">
                            <div class="col-lg-12">

                                <div class="wpo-blog-grids gallery-container clearfix">

                                    <?php
                                    include('include/connect.php');

                                    $result = mysqli_query($con, "SELECT * FROM blogs WHERE status=1 LIMIT 4");

                                    while ($row = mysqli_fetch_assoc($result)) {
                                    ?>

                                        <div class="grid" style="position: absolute;left: 0px; top: 0px;padding: 10px;">

                                            <div class="wpo-blog-item" style="border: 2px solid green; border-radius: 10px;">

                                                <div class="wpo-blog-img">
                                                    <img src="uploads/blog/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>" style="border-radius: 10px;">
                                                </div>

                                                <div class="wpo-blog-content" style="padding:10px;">
                                                    <h2>
                                                        <a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><?php echo $row['title']; ?></a>
                                                    </h2>

                                                </div>

                                            </div>

                                        </div>

                                    <?php } ?>

                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>
        <!-- end wpo-blog-section -->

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

    <script>
    document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("galleryModal");
    const modalImg = document.getElementById("galleryImage");
    const closeBtn = document.querySelector(".gallery-close");

    document.querySelectorAll(".gallery-open").forEach(item => {

        item.addEventListener("click", function(e){

            e.preventDefault();

            modal.style.display = "flex";
            modalImg.src = this.dataset.image;

            document.body.style.overflow = "hidden";
        });

    });

    closeBtn.addEventListener("click", function(){

        modal.style.display = "none";
        modalImg.src = "";
        document.body.style.overflow = "";

    });

    modal.addEventListener("click", function(e){

        if(e.target === modal){

            modal.style.display = "none";
            modalImg.src = "";
            document.body.style.overflow = "";

        }

    });

    document.addEventListener("keydown", function(e){

        if(e.key === "Escape"){

            modal.style.display = "none";
            modalImg.src = "";
            document.body.style.overflow = "";

        }

    });

});
</script>
  <div id="galleryModal" class="gallery-modal">
    <span class="gallery-close">&times;</span>

    <img id="galleryImage" src="" alt="">
</div>
</body>

</html>