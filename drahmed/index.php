<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">
        <?php include('include/header.php'); ?>

        <style>
            .mbh-video-hero {
                position: relative;
                width: 100%;
                overflow: hidden;
            }

            @media(max-width: 767px) {
                .mbh-video-hero {

                    position: relative;
                    width: 100%;
                    height: 119px;
                    overflow: hidden;
                }
            }

            .mbh-hero-media {
                display: block;
                width: 100%;
                height: auto;
                object-fit: contain;
            }
        </style>
        <section class="mbh-video-hero">

            <!-- Background Video -->
            <video
                class="mbh-hero-media"
                autoplay
                muted
                loop
                playsinline
                preload="metadata">

                <source src="assets/images/updated/banner.mp4" type="video/mp4">

                Your browser does not support HTML5 video.
            </video>

            <!-- Video Overlay -->
            <div class="mbh-hero-shade"></div>



        </section>

        <!-- END HERO VIDEO BANNER -->

        <?php include('component/about.php'); ?>


        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const sliderElement = document.querySelector(
                    ".service-style-two-slider"
                );

                if (!sliderElement || typeof Swiper === "undefined") {
                    return;
                }

                const slides = sliderElement.querySelectorAll(
                    ".swiper-wrapper > .swiper-slide"
                );

                // Avoid loop problems when there are too few slides
                const totalSlides = slides.length;

                const serviceSwiper = new Swiper(sliderElement, {
                    loop: totalSlides > 3,
                    speed: 700,

                    slidesPerView: 1,
                    slidesPerGroup: 1,
                    spaceBetween: 25,

                    autoplay: totalSlides > 1 ? {
                        delay: 2500,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true
                    } : false,

                    grabCursor: true,
                    watchOverflow: true,
                    observer: true,
                    observeParents: true,

                    breakpoints: {
                        576: {
                            slidesPerView: 1,
                            spaceBetween: 20
                        },

                        768: {
                            slidesPerView: 2,
                            spaceBetween: 25
                        },

                        992: {
                            slidesPerView: 3,
                            spaceBetween: 30
                        }
                    }
                });

                // Recalculate dimensions after images finish loading
                sliderElement.querySelectorAll("img").forEach(function(img) {
                    if (!img.complete) {
                        img.addEventListener("load", function() {
                            serviceSwiper.update();
                        }, {
                            once: true
                        });

                        img.addEventListener("error", function() {
                            serviceSwiper.update();
                        }, {
                            once: true
                        });
                    }
                });

            });
        </script>
        <style>
            /* Main Swiper container */
            .service-style-two-slider {
                width: 100%;
                max-width: 100%;
                overflow: hidden;
                position: relative;
                padding-bottom: 10px;
            }

            /* Swiper track */
            .service-style-two-slider>.swiper-wrapper {
                display: flex;
                align-items: stretch;
            }

            /* Individual slide */
            .service-style-two-slider>.swiper-wrapper>.swiper-slide {
                flex-shrink: 0;
                height: auto;
                box-sizing: border-box;
                min-width: 0;
            }

            /* Maintain original service card layout */
            .service-style-two-slider .service-block,
            .service-style-two-slider .service-block-one,
            .service-style-two-slider .inner-box {
                height: 100%;
                width: 100%;
            }

            .service-style-two-slider .inner-box {
                display: flex;
                flex-direction: column;
                margin-bottom: 0;
            }

            .service-style-two-slider .inner-box .lower-content {
                display: flex;
                flex: 1;
                flex-direction: column;
                padding: 28px;
            }

            .service-style-two-slider .service-read-more {
                align-self: flex-start;
                margin-top: auto;
                padding: 12px 0 0;
                color: var(--title-color);
                font-size: 15px;
                font-weight: 600;
                line-height: 24px;
                text-decoration: underline;
                text-underline-offset: 5px;
                transition: color 0.2s ease;
            }

            .service-style-two-slider .service-read-more:hover {
                color: var(--theme-color);
            }

            .service-style-two-slider .service-read-more:focus-visible {
                outline: 2px solid currentColor;
                outline-offset: 5px;
            }

            /* Image sizing */
            .service-style-two-slider .image-box {
                flex-shrink: 0;
                overflow: hidden;
            }

            .service-style-two-slider .image img {
                display: block;
                width: 100%;
                height: 240px;
                object-fit: cover;
            }

            /* Prevent theme animation styles from affecting slide widths */
            .service-style-two-slider .service-block {
                float: none;
                margin-bottom: 0;
            }

            /* Tablet */
            @media (max-width: 991px) {
                .service-style-two-slider .image img {
                    height: 220px;
                }
            }

            /* Mobile */
            @media (max-width: 767px) {
                .service-style-two-slider {
                    padding-left: 5px;
                    padding-right: 5px;
                }

                .service-style-two .sec-title h2 {
                    font-size: 26px;
                    line-height: 1.4;
                }

                .service-style-two-slider .image img {
                    height: 210px;
                }
            }
        </style>

        <!-- service-style-two -->
        <section class="service-style-two sec-pad">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url(assets/images/shape/shape-27.png);"></div>
                <div class="pattern-2" style="background-image: url(assets/images/shape/shape-28.png);"></div>
            </div>
            <div class="auto-container">
                <div class="sec-title mb_50 light centred">
                    <span class="sub-title">Our Services</span>
                    <h2>Comprehensive Urology Services<br /> Tailored To Your Needs</h2>
                </div>

                <!-- Swiper Slider -->
                <div class="swiper service-style-two-slider">
                    <div class="swiper-wrapper">
                        <?php
                        $qry = "SELECT * FROM services where `status` = 1 LIMIT 6 ";
                        $res = mysqli_query($conn, $qry);
                        while ($row = mysqli_fetch_assoc($res)) {
                        ?>


                            <!-- Service Slide 1 -->
                            <div class="swiper-slide">
                                <div class="service-block">
                                    <div class="service-block-one wow fadeInUp animated"
                                        data-wow-delay="00ms"
                                        data-wow-duration="1500ms">

                                        <div class="inner-box">
                                            <div class="image-box">
                                                <figure class="image">
                                                    <a href="service-details.php?url=<?= $row['url']; ?>">
                                                        <img src="uploads/service/<?= $row['image'] ?>" alt="">
                                                    </a>
                                                </figure>
                                                <div class="icon-box">
                                                    <img
                                                        src="uploads/service/<?= htmlspecialchars($row['icon'] ?? 'default.png'); ?>"
                                                        alt="<?= htmlspecialchars($row['title']); ?> icon"
                                                        class="service-icon-img"

                                                        loading="lazy">
                                                </div>
                                            </div>

                                            <div class="lower-content">
                                                <h3>
                                                    <a href="service-details.php?url=<?= $row['url']; ?>"><?= $row['title']; ?></a>
                                                </h3>
                                                <a href="service-details.php?url=<?= rawurlencode($row['url']); ?>" class="service-read-more">
                                                    Read More <span aria-hidden="true">&rarr;</span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        <?php } ?>
                    </div>
                </div>
                <!-- Swiper Slider End -->
            </div>
        </section>
        <!-- service-style-two end -->

        <!-- feature-section -->
        <section class="feature-section pt_120 pb_90">
            <div class="shape" style="background-image: url(assets/images/shape/shape-6.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-9"></i></div>
                                <h3><a href="javascript:void(0);">Kidney Stone Treatment</a></h3>
                                <p>Laser and endoscopic removal of kidney, ureter with minimal pain</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-10"></i></div>
                                <h3><a href="javascript:void(0);">Kidney Transplant</a></h3>
                                <p>Complete care from donor evaluation and surgery to lifelong follow-up </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-11"></i></div>
                                <h3><a href="javascript:void(0);">Prostate Care</a></h3>
                                <p>Advanced treatment for enlarged prostate, urinary blockage and prostate cancer </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-12"></i></div>
                                <h3><a href="javascript:void(0);">Men's Sexual Health</a></h3>
                                <p>Confidential evaluation and treatment of erectile dysfunction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- feature-section end -->

        <!-- testimonial-section -->
        <section class="testimonial-section testimonial-refresh sec-pad bg-color-1">
            <div class="bg-layer" aria-hidden="true" style="background-image: url(assets/images/updated/testi.png);"></div>
            <div class="pattern-layer" aria-hidden="true" style="background-image: url(assets/images/shape/shape-21.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-xl-6 col-lg-12 col-md-12 offset-xl-6 content-column">
                        <div class="content-box p_relative ml_45">
                            <div class="sec-title mb_50">
                                <span class="sub-title">Testimonials</span>
                                <h2>What Our Client Says</h2>
                            </div>
                            <div class="testimonial-carousel owl-carousel owl-theme">
                                <?php
                                $qry = "SELECT * FROM testimonial WHERE status = 1 ORDER BY id DESC";
                                $res = mysqli_query($conn, $qry);

                                while ($row = mysqli_fetch_assoc($res)) {
                                ?>
                                    <div class="testimonial-block-one">

                                        <div class="inner-box">
                                            <div class="icon-box" aria-hidden="true"><i class="icon-23"></i></div>
                                            <blockquote>
                                                <p><?= nl2br(htmlspecialchars($row['comment'], ENT_QUOTES, 'UTF-8')) ?></p>
                                            </blockquote>
                                            <div class="author-box">
                                                <div class="author-thumb" aria-hidden="true"><i class="fas fa-user"></i></div>
                                                <ul class="rating clearfix" aria-label="4 out of 5 stars">
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="far fa-star"></i></li>
                                                </ul>
                                                <h3><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></h3>

                                            </div>
                                        </div>

                                    </div>
                                <?php } ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- testimonial-section end -->

        <link rel="stylesheet" href="assets/css/module-css/appointment-cta.css">

<!-- APPOINTMENT CTA SECTION -->
<section class="appointment-cta" aria-label="Book a Urology Consultation">
    <div class="auto-container">

        <div class="appointment-banner">

            <a href="appointments.php"
               class="appointment-banner__link"
               aria-label="Make an appointment with Dr. Ahmed Kamaal">

                <picture>
                    <img
                        src="assets/images/updated/thumbnail.png"
                        alt="Expert urology care by Dr. Ahmed Kamaal, including kidney transplant, kidney stone care, prostate treatment and uro-oncology. Book your consultation."
                        class="appointment-banner__image"
                        loading="lazy"
                        decoding="async">
                </picture>

            </a>

        </div>

    </div>
</section>

<style>
/* ===================================
   APPOINTMENT BANNER SECTION
=================================== */

.appointment-cta {
    position: relative;
    width: 100%;
    padding: 65px 0;
    background: #ffffff;
}

/* BANNER WRAPPER */
.appointment-banner {
    position: relative;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    border-radius: 28px;
    overflow: hidden;
    background: #faf5f8;
    box-shadow: 0 15px 45px rgba(25, 48, 85, 0.08);
    transition: box-shadow 0.3s ease,
                transform 0.3s ease;
}

/* CLICKABLE AREA */
.appointment-banner__link {
    display: block;
    width: 100%;
    text-decoration: none;
    cursor: pointer;
}

.appointment-banner__link:focus-visible {
    outline: 3px solid #a33e5b;
    outline-offset: -4px;
    border-radius: 28px;
}

/* BANNER IMAGE */
.appointment-banner__image {
    display: block;
    width: 100%;
    height: auto;
    max-width: 100%;
    object-fit: contain;
}

/* HOVER EFFECT */
@media (hover: hover) {
    .appointment-banner:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 55px rgba(25, 48, 85, 0.13);
    }
}

/* LARGE DESKTOP */
@media (min-width: 1400px) {
    .appointment-banner {
        max-width: 1200px;
    }
}

/* LAPTOP */
@media (max-width: 1199px) {
    .appointment-cta {
        padding: 55px 0;
    }

    .appointment-banner {
        border-radius: 22px;
    }
}

/* TABLET */
@media (max-width: 991px) {
    .appointment-cta {
        padding: 45px 0;
    }

    .appointment-banner {
        border-radius: 18px;
    }
}

/* MOBILE */
@media (max-width: 767px) {
    .appointment-cta {
        padding: 35px 0;
    }

    .appointment-cta .auto-container {
        padding-left: 12px;
        padding-right: 12px;
    }

    .appointment-banner {
        border-radius: 14px;
    }

    .appointment-banner__image {
        width: 100%;
        height: auto;
    }
}

/* SMALL MOBILE */
@media (max-width: 480px) {
    .appointment-cta {
        padding: 25px 0;
    }

    .appointment-banner {
        border-radius: 12px;
    }
}

/* REDUCED MOTION */
@media (prefers-reduced-motion: reduce) {
    .appointment-banner {
        transition: none;
    }
}
</style>
<!-- APPOINTMENT CTA SECTION END -->


        <!-- faq-section -->
        <section class="faq-section faq-home" aria-labelledby="faq-heading">
            <div class="auto-container">
                <div class="sec-title centred mb_50">
                    <span class="sub-title">YOUR QUESTIONS, ANSWERED</span>
                    <h2 id="faq-heading">Frequently Asked Questions About <br />Urology Care Answered</h2>
                </div>
                <div class="row clearfix align-items-center">
                    <div class="col-lg-5 faq-visual-column">
                        <figure class="faq-illustration"><img src="assets/images/updated/faqq.png" alt="" loading="lazy" style="transform: scale(1.4);"></figure>
                        <!-- <div class="faq-visual-caption"><span>HERE TO HELP</span><p>Clarity for every step of your care.</p></div> -->
                    </div>
                    <div class="col-lg-7 col-md-12 content-column">
                        <div class="content-box">
                            <ul class="accordion-box">
                                <li class="accordion block active-block">
                                    <div class="acc-btn active">
                                        <div class="icon-box"><i class="icon-34"></i></div>
                                        <h5>When should I see a urologist?</h5>
                                    </div>
                                    <div class="acc-content current">
                                        <div class="text">
                                            <p>Consult a urologist for blood in urine, burning or painful urination, flank pain, frequent urination, weak urine flow, kidney stones, or sexual health concerns.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <div class="icon-box"><i class="icon-34"></i></div>
                                        <h5>Do all kidney stones need surgery?</h5>
                                    </div>
                                    <div class="acc-content">
                                        <div class="text">
                                            <p>No. Small stones often pass with medicines and fluids. Larger or blocking stones are removed with laser, RIRS, URS or PCNL, depending on size and location.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <div class="icon-box"><i class="icon-34"></i></div>
                                        <h5>Is kidney transplant a safe treatment?</h5>
                                    </div>
                                    <div class="acc-content">
                                        <div class="text">
                                            <p>Yes. For end-stage kidney failure, transplant offers better survival and quality of life than long-term dialysis, when the donor and recipient are carefully evaluated.</p>
                                        </div>
                                    </div>
                                </li>
                                <li class="accordion block">
                                    <div class="acc-btn">
                                        <div class="icon-box"><i class="icon-34"></i></div>
                                        <h5>What should I bring to my first consultation?</h5>
                                    </div>
                                    <div class="acc-content">
                                        <div class="text">
                                            <p>Bring previous prescriptions, ultrasound or CT reports, blood and urine tests, and a list of current medicines, so Dr. Kamaal can plan accurately.</p>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- faq-section end -->

        <!-- chooseus-section Start -->
        <section class="chooseus-section chooseus-home">
            <div class="bg-layer" style="background-image: url(assets/images/updated/whychoose.png);"></div>
            <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-12.png);"></div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title light mb_50">
                                <span class="sub-title">Why Choose Us</span>
                                <h2>Choose The Best For Your Health</h2>
                            </div>
                            <div class="row clearfix">
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-18"></i></div>
                                            <h3>Transplant Expertise</h3>
                                            <p>Over 300 independent kidney transplants, including complex repeat and ABO-incompatible cases.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-21"></i></div>
                                            <h3>Minimally Invasive Approach</h3>
                                            <p>Laser, endoscopic and laparoscopic techniques mean less pain, smaller wounds and faster recovery.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-19"></i></div>
                                            <h3>Elite Training</h3>
                                            <p>Trained at Apollo, Medanta and ILBS, three of India's leading medical institutes.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 chooseus-block">
                                    <div class="chooseus-block-one">
                                        <div class="inner-box">
                                            <div class="icon-box"><i class="icon-20"></i></div>
                                            <h3>Patient-First Care</h3>
                                            <p>Clear explanations, ethical advice and personal follow-up at every stage of treatment.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- chooseus-section End -->



        <!-- funfact-section Start -->
        <section class="funfact-section centred">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row clearfix">
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="1500" data-stop="18">18</span><span class="symble">+</span>
                                    </div>
                                    <span class="text">Years of Experience</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="300" data-stop="500">0</span><span>+</span>
                                    </div>
                                    <span class="text">Independent Kidney Transplants</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="200" data-stop="500">0</span><span>+</span>
                                    </div>
                                    <span class="text">Laparoscopic Donor Nephrectomies</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-12 funfact-block">
                            <div class="funfact-block-one">
                                <div class="inner-box">
                                    <div class="count-outer count-box counted">
                                        <span class="count-text" data-speed="500" data-stop="500">15</span><span>+</span>
                                    </div>
                                    <span class="text">Assisted Transplant Surgeries</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- funfact-section End -->






        <!-- news-section -->
        <section class="news-section sec-pad bg-color-1">
            <div class="auto-container">
                <div class="sec-title mb_50 centred">
                    <span class="sub-title">Our Blog</span>
                    <h2>Take a look at our most <br />recent articles</h2>
                </div>
                <div class="row clearfix">
                    <?php

                    include('include/connection.php');

                    $sql = "SELECT * FROM blogs ORDER BY id DESC";

                    $result = mysqli_query($conn, $sql);

                    if (!$result) {
                        die("Blog query failed: " . mysqli_error($conn));
                    }

                    while ($row = mysqli_fetch_assoc($result)) {

                    ?>
                        <div class="col-lg-4 col-md-6 col-sm-12 news-block">
                            <div class="news-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                                <div class="inner-box">
                                    <figure class="image-box"><a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><img src="uploads/blogs/<?php echo htmlspecialchars($row['image']); ?>"
                                                alt="<?php echo htmlspecialchars($row['title']); ?>"></a></figure>
                                    <div class="lower-content">

                                        <h3><a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><?= $row['title'] ?></a></h3>

                                        <div class="link">
                                            <a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><span>Read More</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>


                </div>
            </div>
        </section>
        <!-- news-section end -->
        <?php include('include/footer.php'); ?>

    </div>
    <?php include('include/foot.php'); ?>

</body>

</html>
