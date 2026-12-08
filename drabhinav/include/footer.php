<footer>
    <div class="w-100 style3 pt-85 dark-layer2 opc87 position-relative">
        <div class="fixed-bg" style="background-image: url(assets/images/bg10.jpg);"></div>
        <div class="container">
            <div class="footer-data w-100">
                <div class="row justify-content-between mrg30">
                    <div class="col-md-6 col-sm-6 col-lg-3">
                        <div class="widget-box v2 w-100">
                            <div class="logo position-relative">
                                <h1 class="mb-0"><a class="d-block" href="index.php" title="Home"><img class="img-fluid" src="assets/images/logo.png" alt="Logo" srcset="assets/images/logo.png" style="border-radius: 19px; background: white; padding: 18px;"></a></h1>
                            </div>
                            <p class="mb-0">Dr. Abhinav Agrahari is an associate consultant in the Neuro & Spine Surgery department at Fortis Escorts Heart Institute, Okhla, New Delhi.</p>
                            <div class="social-links3 d-flex flex-wrap align-items-center" style="margin-top: 0.84375rem;">
                                <a class="brd-rd5 facebook-hvr" href="https://www.facebook.com/profile.php?id=61554154727557" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <a class="brd-rd5 youtube-hvr" href="https://www.youtube.com/@abhinavagrahari" title="Youtube" target="_blank"><i class="fab fa-youtube"></i></a>
                                <a class="brd-rd5 linkedin-hvr" href="https://www.linkedin.com/company/dr-abhinav-agrahari/" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <a class="brd-rd5 linkedin-hvr" href="https://www.instagram.com/drabhinavagrahari/" title="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-2">
                        <div class="widget-box v2 w-100">
                            <h4 class="widget-title2 position-relative"><i class="flaticon-idea thm-clr position-absolute"></i>Quick Links</h4>
                            <ul class="mb-0 list-unstyled w-100">
                                <li><a href="index.php" title="">Home</a></li>
                                <li><a href="about.php" title="">About</a></li>
                                <li><a href="services.php" title="">Services</a></li>
                                <li><a href="blogs.php" title="">Blogs</a></li>
                                <li><a href="contact.php" title="">contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-3">
                        <div class="serv-box2 position-relative w-100">
                            <div class="widget-box v2 w-100">
                                <h4 class="widget-title2 position-relative"><i class="flaticon-idea thm-clr position-absolute"></i>Services</h4>
                                <?php
                                include("include/connectdb.php");

                                $sql = "SELECT * FROM `services` limit 6";
                                $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {

                                ?>
                                    <ul class="mb-0 list-unstyled w-100">
                                        <li><a href="service.php?url=<?php echo $row['url'] ?>" title=""><?php echo $row['title'] ?></a></li>

                                    </ul>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6 col-lg-4">
                        <div class="widget-box v2 w-100">
                            <h4 class="widget-title2 position-relative"><i class="flaticon-idea thm-clr position-absolute"></i>Information</h4>
                            <ul class="contact-info-list mb-0 list-unstyled w-100">
                                <li><strong><svg xmlns="http://www.w3.org/2000/svg" height="25" width="25" viewBox="0 0 640 640">
                                            <path fill="#ffffff" d="M224.2 89C216.3 70.1 195.7 60.1 176.1 65.4L170.6 66.9C106 84.5 50.8 147.1 66.9 223.3C104 398.3 241.7 536 416.7 573.1C493 589.3 555.5 534 573.1 469.4L574.6 463.9C580 444.2 569.9 423.6 551.1 415.8L453.8 375.3C437.3 368.4 418.2 373.2 406.8 387.1L368.2 434.3C297.9 399.4 241.3 341 208.8 269.3L253 233.3C266.9 222 271.6 202.9 264.8 186.3L224.2 89z" />
                                        </svg> </strong><a href="tel:+919891267653">+91 9891267653</a></li>

                                <li><strong><svg xmlns="http://www.w3.org/2000/svg" height="25" width="25" viewBox="0 0 640 640">
                                            <path fill="#ffffff" d="M112 128C85.5 128 64 149.5 64 176C64 191.1 71.1 205.3 83.2 214.4L291.2 370.4C308.3 383.2 331.7 383.2 348.8 370.4L556.8 214.4C568.9 205.3 576 191.1 576 176C576 149.5 554.5 128 528 128L112 128zM64 260L64 448C64 483.3 92.7 512 128 512L512 512C547.3 512 576 483.3 576 448L576 260L377.6 408.8C343.5 434.4 296.5 434.4 262.4 408.8L64 260z" />
                                        </svg> </strong><a href="mailto:abhinavagrahari@gmail.com" title="">abhinavagrahari@gmail.com</a></li>

                                <li><strong><svg xmlns="http://www.w3.org/2000/svg" height="25" width="25" viewBox="0 0 640 640">
                                            <path fill="#ffffff" d="M128 252.6C128 148.4 214 64 320 64C426 64 512 148.4 512 252.6C512 371.9 391.8 514.9 341.6 569.4C329.8 582.2 310.1 582.2 298.3 569.4C248.1 514.9 127.9 371.9 127.9 252.6zM320 320C355.3 320 384 291.3 384 256C384 220.7 355.3 192 320 192C284.7 192 256 220.7 256 256C256 291.3 284.7 320 320 320z" />
                                        </svg> </strong><a href="https://maps.app.goo.gl/EZReGy3JNaQiPsyT8" target="_blank" title="">Fortis Escort Heart institute and Research Center Ltd.Okhla Road,New Delhi-110025</a></li>

                                <li><strong><svg xmlns="http://www.w3.org/2000/svg" height="25" width="25" viewBox="0 0 640 640">
                                            <path fill="#ffffff" d="M128 252.6C128 148.4 214 64 320 64C426 64 512 148.4 512 252.6C512 371.9 391.8 514.9 341.6 569.4C329.8 582.2 310.1 582.2 298.3 569.4C248.1 514.9 127.9 371.9 127.9 252.6zM320 320C355.3 320 384 291.3 384 256C384 220.7 355.3 192 320 192C284.7 192 256 220.7 256 256C256 291.3 284.7 320 320 320z" />
                                        </svg> </strong><a href="https://maps.app.goo.gl/MTTZa7k4gzfCaq4e9" target="_blank" title="">Mind Spine Clinic, F 39, Block D, Lajpat Nagar 4, East of Kailash, South Delhi, New Delhi, Delhi 110065</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div><!-- Footer Data -->
        </div>
        <div class="bottom-bar v3 w-100" style="background: #0480a0; padding: 22px; margin-top: 30px; padding-left: 180px;">
            <div class="container">
                <div class="bottom-bar-inner d-flex flex-wrap align-items-center justify-content-between w-100">
                    <p class="mb-0"><a href="index.html" title="Neurology">Dr. Abhinav Agrahari</a> - Copyright 2026. Designed & Developed by <a href="https://digitechhealthcare.com/" title="Nauthemes" target="_blank">Digitech Healtcare (Healtcare Digital Marketing Company)</a></p>
                </div>
            </div>
        </div><!-- Bottom Bar -->
    </div>
</footer><!-- Footer -->
<!-- <a class="for-call-button" target="_blank" href="https://wa.me/919891267653?text=Hello, I want to book an appointment." style="position: fixed;
    z-index: 9999;
    bottom: 20px;
    font-size: 35px;
    right: 20px;
    color: #ffffff;
    border-radius: 100%;
    height: 50px;
    background: #37a832;
    width: 50px;
    text-align: center;
    line-height: 50px;">
    <i class="fab fa-whatsapp" aria-hidden="true"></i>
</a> -->
<!-- <div class="social-links3 d-flex flex-wrap align-items-center">
    <h3 class="mb-0">Follow Us</h3>
    <a class="brd-rd5 twitter-hvr" href="https://twitter.com/" title="Twtiiter" target="_blank"><i class="fab fa-twitter"></i></a>
    <a class="brd-rd5 facebook-hvr" href="https://www.facebook.com/" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
    <a class="brd-rd5 youtube-hvr" href="https://www.youtube.com/" title="Youtube" target="_blank"><i class="fab fa-youtube"></i></a>
    <a class="brd-rd5 linkedin-hvr" href="https://www.linkedin.com/" title="Linkedin" target="_blank"><i class="fab fa-linkedin-in"></i></a>
</div> -->

<!-- FOOTERSTICKEY -->
<?php include('components/footer_sticky.php'); ?>