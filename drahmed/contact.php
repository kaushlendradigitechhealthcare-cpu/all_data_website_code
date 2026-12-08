<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">
        <?php include('include/header.php'); ?>


        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Contact Us</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- contact-info-section -->
        <section class="contact-info-section pt_120">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="info-block-one">
                            <h3>Quick Contact</h3>
                            <div class="inner-box" style="padding-top: 10px;">
                                <div class="icon-box"><i class="icon-2"></i></div>
                                <p><a href="tel::+919910574411">+91-9910574411</a><br /></p>
                            </div>
                            <br />
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-26"></i></div>
                                <p><a href="mailto:drakamaaluro@gmail.com">drakamaaluro@gmail.com</a><br /></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="info-block-one">
                            <h3> Address</h3>
                            <div class="inner-box">
                                <div class="icon-box"><img src="assets/images/icons/icon-2.png" alt=""></div>
                                <p><a href="">Shardacare healthcity, KP 3 <br />
                                        Greater Noida ,Gautam Buddha Nagar 
                                        UP 201310
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="info-block-one">
                            <h3>Address</h3>
                            <div class="inner-box">
                                <div class="icon-box"><img src="assets/images/icons/icon-2.png" alt=""></div>
                                <p>1357 Tilak Bzaar Gali Zakarya <br />Delhi 110006</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-info-section end -->


        <!-- contact-style-three -->
        <section class="contact-style-three pt_90 pb_120">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 form-column">
                        <div class="form-inner mr_40">
                            <div class="sec-title mb_50">
                                <h2>Send a Message</h2>
                            </div>
                            <form method="post" action="form.php" id="contact-form" class="default-form">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="name" placeholder="First Name" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="email" name="email" placeholder="Your email" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="phone" required="" placeholder="Phone">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <select name="services" class="form-control" required>
                                            <option>Select service</option>
                                            <?php
                                            include('include/connection.php');
                                            $sql = "SELECT * FROM `services`";
                                            $result = mysqli_query($conn, $sql);
                                            while ($row = mysqli_fetch_assoc($result)) {
                                            ?>

                                                <option><?= $row['title'] ?></option>
                                            <?php } ?>

                                        </select>
                                    </div>

                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <textarea name="message" placeholder="message"></textarea>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                        <button class="theme-btn btn-one" type="submit" name="submit"><span>Send Message</span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 image-column">
                        <figure class="image-box"><img src="assets/images/updated/contact.png" alt=""></figure>
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-style-three end -->
        <style>
            /* Google Map Section */
            .google-map-section {
                position: relative;
                width: 100%;
                overflow: hidden;
            }

            .google-map-section .map-inner {
                width: 100%;
            }

            .google-map-wrapper {
                width: 100%;
                height: 450px;
                overflow: hidden;
            }

            .google-map-wrapper iframe {
                display: block;
                width: 100%;
                height: 100%;
                border: 0;
            }

            /* Tablet */
            @media (max-width: 991px) {
                .google-map-wrapper {
                    height: 380px;
                }
            }

            /* Mobile */
            @media (max-width: 576px) {
                .google-map-wrapper {
                    height: 300px;
                }
            }
        </style>


        <!-- Google Map Section Start -->
        <section class="google-map-section">
            <div class="map-inner">
                <div class="google-map-wrapper">
                    <iframe
                        title="Clinic Location on Google Maps"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.203792396211!2d77.4820326!3d28.473408700000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cbf9befa2f827%3A0xe553140eb2bb478d!2sShardaCare%20Healthcity!5e0!3m2!1sen!2sin!4v1793098688056!5m2!1sen!2sin"
                        width="100%"
                        height="450"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
        <!-- Google Map Section End -->
        <?php include('include/footer.php'); ?>
    </div>
     <?php include('include/foot.php'); ?>

</body>
</html>