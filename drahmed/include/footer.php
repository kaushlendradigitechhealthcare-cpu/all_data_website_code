   <section class="subscribe-section bg-color-1">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-12 col-sm-12 text-column">
                            <div class="text-box">
                                <h2>Schedule Your <span>Consultation Today!</span></h2>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 form-column">
                            <div class="form-inner">
                                <form method="post" action="appointments.php">
                                    <div class="form-group">

                                        <button type="submit" class="theme-btn btn-one"><span>Book Appointment</span></button>
                                    </div>


                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- main-footer -->
        <footer class="main-footer">
            <div class="pattern-layer">
                <!-- <div class="pattern-1" style="background-image: url(assets/images/shape/shape-23.png);"></div> -->
                <div class="pattern-2" style="background-image: url(assets/images/shape/shape-24.png);"></div>
                <div class="pattern-3" style="background-image: url(assets/images/shape/shape-25.png);"></div>
                <!-- <div class="pattern-4"></div> -->
            </div>
            <div class="widget-section pt_120 pb_100">
                <div class="auto-container">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget logo-widget">
                                <figure class="footer-logo"><a href="index.php"><img src="assets/images/updated/logo.png" alt=""></a></figure>
                                <p>Dr. Ahmed Kamaal is a senior urologist and kidney transplant surgeon offering advanced, compassionate, ethical urology care in Greater Noida.</p>
                                <ul class="social-links clearfix">
                                    <li><a href="https://www.facebook.com/profile.php?id=61594161666170" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.instagram.com/drakamaaluro/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.linkedin.com/in/ahmed-kamaal-81904a11/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fab fa-linkedin-in" aria-hidden="true"></i></a></li>
                                    <li><a href="https://www.youtube.com/@Drakamaaluro" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget links-widget ml_110">
                                <div class="widget-title">
                                    <h3>Quick Link</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="links-list clearfix">
                                        <li><a href="index.php">Home</a></li>
                                        <li><a href="about.php">About Us</a></li>
                                        <li><a href="service.php">Services</a></li>
                                        <li><a href="blog.php">Blogs</a></li>
                                        <li><a href="contact.php">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget links-widget ml_55">
                                <div class="widget-title">
                                    <h3>Services</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="links-list clearfix">

                                        <?php

            include('include/connection.php');

            $sql = "SELECT * FROM services limit 5";

            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Blog query failed: " . mysqli_error($conn));
            }

            while ($row = mysqli_fetch_assoc($result)) {

            ?>
                                         <li><a href="service-details.php?url=<?= $row['url']; ?>"><?= $row['title']; ?></a></li>
                                        
                                     <?php } ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                            <div class="footer-widget contact-widget">
                                <div class="widget-title">
                                    <h3>Contact us</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="info-list">
                                        <li><img src="assets/images/icons/icon-1.png" alt="">1357 Tilak Bzaar Gali Zakarya Delhi 110006</li>
                                        <li><i class="icon-2"></i><a href="tel:+919910574411">+91-9910574411</a></li>
                                        <li><i class="icon-26"></i><a href="mailto:drakamaaluro@gmail.com">drakamaaluro@gmail.com</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="bottom-inner">
                       
                        <div class="copyright">
                            <p>&copy; 2026 Dr Ahmed Kamaal <span>by <a href="https:digitechhealthcare.com">Digitech Healthcare</a></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- main-footer end -->


            
<div class="floating-contact">

    <!-- Call -->
    <a href="tel:+917698402706" class="contact-item call" aria-label="Call">
        <i class="fa-solid fa-phone"></i>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/917698402706"
        target="_blank"
        class="contact-item whatsapp"
        aria-label="WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

     <button id="back-top" class="contact-item cal">
    <i class="fa-solid fa-arrow-up"></i>
</button>

</div>

<style>
    .floating-contact {
        position: fixed;
        right: 25px;
        bottom: 105px;
        z-index: 2147483647;

        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .contact-item {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;

        color: #fff;
        text-decoration: none;
        font-size: 22px;

        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.20);
        transition: all 0.3s ease;
    }

    .contact-item:hover {
        transform: scale(1.1);
        color: #fff;
    }

    .call {
        background: #2d9cdb;
    }
    /* .cal {
        background: #d8a55f;
    } */

    .cal {
    background: conic-gradient(
       #d8a55f var(--scroll-progress, 0deg),
        rgba(255, 255, 255, 0.35) var(--scroll-progress, 0deg)
    );

    position: relative;
    padding: 3px;
}

/* Inner circle */
.cal::before {
    content: "";
    position: absolute;
    inset: 3px;
    background: #d8a55f;
    border-radius: 50%;
}

/* Arrow stays above the progress circle */
.cal i {
    position: relative;
    z-index: 2;
}

    .whatsapp {
        background: #25d366;
    }

    @media (max-width: 575px) {
        .floating-contact {
            right: 15px;
            bottom: 90px;
            gap: 10px;
        }

        .contact-item {
            width: 50px;
            height: 50px;
            font-size: 20px;
        }
    }
</style>


<script>
document.addEventListener("DOMContentLoaded", function () {

    const backTop = document.getElementById("back-top");

    if (!backTop) return;

    function updateScrollProgress() {

        const scrollTop = window.scrollY;

        const documentHeight =
            document.documentElement.scrollHeight - window.innerHeight;

        if (documentHeight <= 0) {
            backTop.style.setProperty("--scroll-progress", "0deg");
            return;
        }

        const scrollPercent = scrollTop / documentHeight;

        const progress = scrollPercent * 360;

        backTop.style.setProperty(
            "--scroll-progress",
            progress + "deg"
        );
    }

    window.addEventListener("scroll", updateScrollProgress);

    // Run once when page loads
    updateScrollProgress();


    // Back to top
    backTop.addEventListener("click", function () {

        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });

    });

});
</script>