<!DOCTYPE html>
<html lang="en">
<?php include('layouts/head.php'); ?>

<body>
    <?php
    include('include/connect.php'); // Database connection

    $serviceQuery = mysqli_query($con, "SELECT id, title FROM services WHERE status='1' ");
    ?>
    <div class="page-wrapper">

        <!-- Start header -->
        <?php include('layouts/header.php'); ?>
        <!-- start wpo-page-title -->
 
        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>Contact Us</h2>
                             <div class="breadcrumb-nav">
                                   <a href="index.php">Home</a>
                                    <span>•</span>
                               <span>Contact</span>
                                 </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end page-title -->
        <!-- start wpo-contact-pg-section -->
        <section class="wpo-contact-pg-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-10 offset-lg-1">
                        <div class="office-info">
                            <div class="row">
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-maps-and-flags"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Address</h2>
                                            <p> Near E.S.T.C Institute Uttarakhand </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-email"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Email Us</h2>

                                            <p style="font-size:16px;">thebelpatraweddings@gmail.com</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-xl-4 col-lg-6 col-md-6 col-12">
                                    <div class="office-info-item">
                                        <div class="office-info-icon">
                                            <div class="icon">
                                                <i class="fi flaticon-phone-call"></i>
                                            </div>
                                        </div>
                                        <div class="office-info-text">
                                            <h2>Call Now</h2>
                                            <p>
                                                +917275065017</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wpo-contact-title">
                            <h2>Have Any Question?</h2>
                            <p>It is a long established fact that a reader will be distracted
                                content of a page when looking.</p>
                        </div>
                        <div class="wpo-contact-form-area">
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
                                    <button type="submit" name="submit" class="theme-btn">
                                        Get in Touch
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-contact-pg-section -->

        <!--  start wpo-contact-map -->
        <section class="wpo-contact-map-section">
            <h2 class="hidden">Contact map</h2>
            <div class="wpo-contact-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d1787215.9666734778!2d76.90237311746272!3d28.96792053196851!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m3!3m2!1d28.558558599999998!2d77.3797865!4m5!1s0x390a139dca30a92d%3A0x61ad11a71c820859!2sRamnagar%2C%20Uttarakhand%20244715!3m2!1d29.3947643!2d79.1264997!5e0!3m2!1sen!2sin!4v1783919325641!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </section>
        <!-- end wpo-contact-map -->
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