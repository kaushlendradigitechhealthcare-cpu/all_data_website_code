<style>
    .top-bar {
        background: #008e7e;
        /* change to your theme color */
        color: #fff;
        padding: 8px 0;
        font-size: 14px;
    }

    .top-bar-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .top-bar-address {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .top-bar-address i {
        font-size: 14px;
    }

    .top-bar .nf-social {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .top-bar .nf-social li a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 13px;
        transition: all 0.3s ease;
    }

    .top-bar .nf-social li a:hover {
        background: #fff;
        color: #0b5ed7;
        /* match the background color above */
    }

    /* Mobile: stack the address above the icons */
    @media (max-width: 767px) {
        .top-bar-inner {
            flex-direction: column;
            text-align: center;
            gap: 6px;
        }

        .top-bar-address {
            font-size: 12px;
        }
    }


    /* Header "Book Appointment" button: keep it visible on hover */
    .header-btn .btn-default.btn-highlighted,
    body:not(#fit) .header-btn .btn-default.btn-highlighted {
        background: #F5B83D !important;
        color: #082F2E !important;
        border-radius: 999px !important;
        font-weight: 700 !important;
    }

    .header-btn .btn-default.btn-highlighted::after {
        background: #082F2E !important;
        /* hover fill (was white = invisible) */
    }

    .header-btn .btn-default.btn-highlighted:hover,
    body:not(#fit) .header-btn .btn-default.btn-highlighted:hover {
        background: #F5B83D !important;
        /* fill is drawn by ::after */
        color: #ffffff !important;
    }

    .header-btn .btn-default.btn-highlighted::before {
        filter: brightness(0) !important;
        /* dark arrow by default */
    }

    .header-btn .btn-default.btn-highlighted:hover::before {
        filter: brightness(0) invert(1) !important;
        /* white arrow on hover */
    }
</style>
<!-- Header Start -->
<!-- kidney-bean photo masks used by css/fit-screen-v4.css -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
        <clipPath id="bean" clipPathUnits="objectBoundingBox">
            <path d="M0.58,0.01 C0.82,0.01 0.99,0.18 0.99,0.45 C0.99,0.72 0.82,0.99 0.55,0.99 C0.30,0.99 0.10,0.88 0.07,0.70 C0.05,0.58 0.22,0.56 0.30,0.50 C0.20,0.44 0.02,0.46 0.02,0.30 C0.02,0.13 0.30,0.01 0.58,0.01 Z" />
        </clipPath>
        <clipPath id="bean2" clipPathUnits="objectBoundingBox">
            <path transform="translate(1 0) scale(-1 1)" d="M0.58,0.01 C0.82,0.01 0.99,0.18 0.99,0.45 C0.99,0.72 0.82,0.99 0.55,0.99 C0.30,0.99 0.10,0.88 0.07,0.70 C0.05,0.58 0.22,0.56 0.30,0.50 C0.20,0.44 0.02,0.46 0.02,0.30 C0.02,0.13 0.30,0.01 0.58,0.01 Z" />
        </clipPath>
    </defs>
</svg>
<header class="main-header">


    <!-- Top Bar Start -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-inner">
                <!-- Left: Address -->
                <div class="top-bar-address">
                    <i class="fa-solid fa-location-dot"></i>

                    <span style="color: #fff;">
                        <a
                            href="https://www.google.com/maps/place/Dr.+Akash+Jain+%E2%80%93+Nephrologist+%26+Kidney+Transplant+Specialist+in+Noida+Extension/@28.5695274,77.4369284,17z/data=!3m1!4b1!4m6!3m5!1s0x390cc1cef41e5aed:0x7f6fc904615ce82c!8m2!3d28.5695274!4d77.4369284!16s%2Fg%2F11wfp2y8yw?entry=ttu&g_ep=EgoyMDI2MTAxMi4wIKXMDSoASAFQAw%3D%3D"
                            target="_blank"
                            rel="noopener noreferrer"
                            style="color: #fff; text-decoration: none;">
                            Yatharth Hospital, Noida Extension, Uttar Pradesh
                        </a>
                    </span>

                </div>

                <!-- Right: Social Links -->
                <ul class="nf-social">
                    <li><a href="https://www.instagram.com/drakashjain87/" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="https://www.facebook.com/profile.php?id=61594928120297" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="https://www.linkedin.com/in/dr-akash-jain-030aa0439/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    <li><a href="https://www.youtube.com/@Dr.AkashJain-87" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a></li>

                </ul>
            </div>
        </div>
    </div>
    <!-- Top Bar End -->
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="index.php">
                    <img src="images/logo.jpg" alt="NephroCare logo">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                            <li class="nav-item submenu"><a class="nav-link" href="services.php">Services</a>
                                <ul id="services-submenu">
                                    <li class="nav-item"><a class="nav-link" href="services.php">View All Services</a></li>
                                </ul>
                            </li>
                            <li class="nav-item submenu"><a class="nav-link" href="#">Pages</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="image-gallery.php"> Gallery</a></li>
                                    <li class="nav-item"><a class="nav-link" href="video-gallery.php">Video </a></li>
                                    <li class="nav-item"><a class="nav-link" href="faqs.php">FAQ</a></li>
                                    <li class="nav-item"><a class="nav-link" href="testimonials.php">Testimonial</a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
                            <li class="nav-item"><a class="nav-link" href="online-consultation.php">Online Consult</a></li>
                            <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Header Btn Start -->
                    <div class="header-btn">
                        <a href="online-consultation.php" class="btn-default btn-highlighted">
                            Book Appointment
                        </a>
                    </div>

                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->