<!-- Start Footer Area -->
<footer class="footer-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="single-footer-widget">
                    <h2>
                        <img style="background: #fff; border-radius: 15px; padding: 12px;" src="assets/images/logo.png"
                            class="main-logo" alt="logo">
                    </h2>
                    <p>Dr. Ankit Tyagi is a trusted urologist in Delhi NCR, dedicated to providing exceptional care for
                        kidney stones, prostate health, male infertility, and more. Your well-being is our mission.</p>

                    <div class="social-links3 d-flex flex-wrap align-items-center" style="margin-top: 0.84375rem;">
                        <a class="brd-rd5 facebook-hvr" href="https://www.facebook.com/profile.php?id=61554154727557" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a class="brd-rd5 youtube-hvr" href="https://www.youtube.com/@abhinavagrahari" title="Youtube" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a class="brd-rd5 linkedin-hvr" href="https://www.linkedin.com/company/dr-abhinav-agrahari/" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <a class="brd-rd5 linkedin-hvr" href="https://www.instagram.com/drabhinavagrahari/" title="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Useful Links</h3>

                    <ul class="quick-links">
                        <li class="fs-5">
                            <a href="index.php">Home</a>
                        </li>
                        <li class="fs-5">
                            <a href="about.php">About</a>
                        </li>
                        <li class="fs-5">
                            <a href="service.php">Our Services</a>
                        </li>
                        <li class="fs-5">
                            <a href="blog.php">Blogs</a>
                        </li>
                        <li class="fs-5">
                            <a href="contact.php">Contact Us</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Our Services</h3>

                    <div class="footer-widget-blog">
                        <?php
                        $sql =  "SELECT * FROM `services` limit 4 ";
                        $result = mysqli_query($con, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <article class="item">
                                <a href="service-details.php?url=<?php echo $row['url']; ?>" class="thumb">
                                    <span class="cover bg1" role="img">
                                        <img src="Uploads/services/<?php echo $row['image']; ?>" alt="image"></span>
                                </a>
                                <div class="info">
                                    <span>By <a href="service-details.php?url=<?php echo $row['url']; ?>">Dr. Ankit Tyagi</a></span>
                                    <h4><a href="service-details.php?url=<?php echo $row['url']; ?>"><?php echo $row['title']; ?></a></h4>
                                </div>
                            </article>

                        <?php  } ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="single-footer-widget">
                    <h3>Contact Information</h3>

                    <ul class="footer-information">
                        <style>
                            /* Basic list item style */
                            .popup-item {
                                display: flex;
                                align-items: center;
                                font-size: 26px;
                            }

                            /* Initial state of the phone number (hidden or small) */
                            .popup-phone {
                                display: inline-block;
                                font-weight: bold;
                                color: #000;
                                opacity: 0;
                                /* Initially hidden */
                                transform: scale(0.8);
                                /* Initially smaller */
                                transition: all 0.3s ease-in-out;
                            }

                            /* Popup animation for phone number */
                            .popup-item:hover .popup-phone {
                                opacity: 1;
                                transform: scale(1.2);
                                /* Slightly bigger on hover */
                            }

                            /* Optional: Animate the phone number on page load */
                            .popup-phone {
                                animation: popupAnimation 0.6s ease-out forwards;
                            }

                            /* Popup effect when page loads */
                            @keyframes popupAnimation {
                                0% {
                                    opacity: 0;
                                    transform: scale(0.8);
                                    /* Start small */
                                }

                                100% {
                                    opacity: 1;
                                    transform: scale(1);
                                    /* End at normal size */
                                }
                            }
                        </style>
                        <li class="popup-item">
                            <i class="flaticon-emergency-call"></i>
                            Call Today
                            <span><a href="tel:+919910911241" class="popup-phone">+91 9910911241</a></span>
                        </li>


                        <li>
                            <i class="flaticon-wall-clock"></i>
                            Open Hours
                            <span>09:00 AM to 07:00 PM</span>
                        </li>

                        <li>
                            <i class="flaticon-red-cross"></i>
                            Our Location
                            <span><a href="https://maps.app.goo.gl/N25EwWMEJaahWGbB6" target="_blank"> Sir Ganga Ram Hospital Marg, Old Rajinder Nagar, Rajinder Nagar, New Delhi, Delhi,
                                    110060</a></span>
                        </li>
                        <li>
                            <i class="flaticon-red-cross"></i>
                            Our Location
                            <span><a href="https://maps.app.goo.gl/53sAd7yifHqJKtYF9" target="_blank">63 West avenue road,near Kotak Mahindra bank,Punjabi bagh Delhi, 110026</a></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- End Footer Area -->

<!-- Start Copy Right Area -->
<div class="copyright-area">
    <div class="container">
        <div class="copyright-area-content">
            <p>
                &copy; Copyright 2026 All Rights Reserved |
                <a href="https://digitechhealthcare.com/" target="_blank">
                    Digitech Healthcare
                </a>
            </p>
        </div>
    </div>
</div>
<!-- End Copy Right Area -->

<!-- Start Go Top Area -->
<div class="go-top">
    <i class='bx bx-up-arrow-alt'></i>
</div>
<!-- End Go Top Area -->