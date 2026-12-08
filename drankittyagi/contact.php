<!DOCTYPE html>
<html lang="zxx">

<?php include('include/head.php'); ?>

<body>

    <?php include('include/header.php'); ?>

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2>Contact Us</h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Hospital Information Area -->
    <div class="hospital-information-area pt-4 pb-2">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="hospital-information-card">
                        <div class="content">
                            <div class="icon">
                                <i class='bx bx-map'></i>
                            </div>
                            <h3>Sir Ganga Ram Hospital Marg</h3>
                            <p>Old Rajinder Nagar, Rajinder Nagar, New Delhi, Delhi, 110060</p>
                        </div>
                        <!-- <div class="shape">
                                <img src="assets/images/hospital/info-shape.png" alt="image">
                            </div> -->
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="hospital-information-card">
                        <div class="content">
                            <div class="icon">
                                <i class='bx bx-envelope'></i>
                            </div>
                            <h3>Email Us</h3>
                            <p>
                                <a href="mailto:info@drankittyagi.com"><span>info@drankittyagi.com</span></a>
                            </p>
                        </div>
                        <!-- <div class="shape">
                                <img src="assets/images/hospital/info-shape.png" alt="image">
                            </div> -->
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="hospital-information-card">
                        <div class="content">
                            <div class="icon">
                                <i class='bx bx-phone-call'></i>
                            </div>
                            <h3>Contact Us Free</h3>
                            <p><a href="tel:+919910911241">+91 9910911241</a></p>
                            <!-- <p><a href="tel:+918765432101">(+91) 87654 32101</a></p> -->
                        </div>
                        <!-- <div class="shape">
                                <img src="assets/images/hospital/info-shape.png" alt="image">
                            </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Hospital Information Area -->

    <!-- Start Contact Area -->
    <section class="contact-area ptb-100" style="background-color: #03a9f430;">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">
                    <i class="flaticon-hashtag-symbol"></i>
                    Message Us
                </span>
                <h2>Get in Touch with Dr. Ankit Tyagi</h2>
                <p>Have questions or need consultation? Reach out to us and our team will assist you promptly.</p>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <input type="text" name="name" id="name" class="form-control" required
                                    data-error="Please enter your name" placeholder="Full Name">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <input type="email" name="email" id="email" class="form-control" required
                                    data-error="Please enter your email address" placeholder="Email Address">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <input type="text" name="phone" id="phone" required
                                    data-error="Please enter your phone number" class="form-control"
                                    placeholder="Phone Number">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group">
                                <input type="text" name="subject" id="subject" class="form-control" required
                                    data-error="Please enter your subject" placeholder="Subject (e.g., Appointment, Query)">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <div class="form-group">
                                <textarea name="message" class="form-control" id="message" cols="30" rows="5" required
                                    data-error="Please write your message" placeholder="Your Message"></textarea>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12">
                            <button type="submit" name="submit" class="default-btn">Send Message</button>
                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info">
                <div class="contact-info-content">
                    <h3>Contact Us Directly</h3>
                    <h2>
                        <a href="tel:+919910911241">+91 9910911241</a>
                        <span>OR</span>
                        <a href="mailto:info@drankittyagi.com">info@drankittyagi.com</a>
                    </h2>

                    <ul class="social">

                        <!--<li>-->
                        <!--    <a href="https://youtube.com/" target="_blank">-->
                        <!--        <i class='bx bxl-youtube'></i>-->
                        <!--    </a>-->
                        <!--</li>-->
                        <li>
                            <a href="https://www.facebook.com/people/Dr-Ankit-Tyagi/61569556327943/" target="_blank">
                                <i class='bx bxl-facebook'></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/company/dr-ankit-tyagi/?viewAsMember=true" target="_blank">
                                <i class='bx bxl-linkedin'></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/drankittyagiurologist/" target="_blank">
                                <i class='bx bxl-instagram'></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Embedded Map Section -->
    <section class="map-section">
        <div class="map-container">

            <!-- Location 1 -->
            <div class="map-card">
                <div class="map-header">
                    <i class="flaticon-red-cross"></i>
                    <h3>Sir Ganga Ram Hospital</h3>
                </div>
                <p>Sir Ganga Ram Hospital Marg, Old Rajinder Nagar, New Delhi – 110060</p>
                <iframe
                    src="https://www.google.com/maps?q=Sir+Ganga+Ram+Hospital+Marg,+New+Delhi&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Location 2 -->
            <div class="map-card">
                <div class="map-header">
                    <i class="flaticon-red-cross"></i>
                    <h3>Punjabi Bagh Branch</h3>
                </div>
                <p>63 West Avenue Road, Near Kotak Mahindra Bank, Punjabi Bagh, Delhi – 110026</p>
                <iframe
                    src="https://www.google.com/maps?q=63+West+Avenue+Road,+Punjabi+Bagh,+Delhi&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>
    <!-- Embedded Map Section End -->

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Capture form data
        $name = htmlspecialchars(trim($_POST['name']));
        $email = htmlspecialchars(trim($_POST['email']));
        $phone = htmlspecialchars(trim($_POST['phone']));
        $subject = htmlspecialchars(trim($_POST['subject']));
        $message = htmlspecialchars(trim($_POST['message']));

        // Basic email setup
        $to = "info@drankittyagi.com"; // Replace with your email address
        $email_subject = "New Message from Contact Form: $subject";
        $email_body = "
        Name: $name\n
        Email: $email\n
        Phone: $phone\n
        Subject: $subject\n
        Message:\n$message\n
    ";

        $headers = "From: $email\n";
        $headers .= "Reply-To: $email\n";

        // Send the email
        if (mail($to, $email_subject, $email_body, $headers)) {
            echo "<script>alert('Thank you for contacting us. We will get back to you shortly!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Sorry, something went wrong. Please try again later.'); window.location.href='contact.php';</script>";
        }
    }
    ?>

    <!-- End Contact Area -->

    <!-- Start Footer Area -->
    <?php include('include/footer.php'); ?>

    <?php include('include/foot.php'); ?>
</body>

</html>