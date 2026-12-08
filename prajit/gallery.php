<?php include('include/head.php'); ?>

<body>

    <?php include('include/server.php'); ?>
    <?php include('include/header.php'); ?>

    <!-- Breadcrumb Banner -->
    <div class="pq-breadcrumb"
        style="background-image:url('images/Breadcrumb-img.png');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb">
                        <div class="pq-breadcrumb-title">
                            <h1>Our Gallery</h1>
                        </div>
                        <div class="pq-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="index.php">
                                        <i class="fas fa-home me-2"></i>Home
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Gallery
                                </li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Gallery Section -->
    <section class="pm-gallery">
        <div class="container">

            <div class="pm-gallery-heading">
                <span class="pm-gallery-subtitle">Moments & Memories</span>
                <h2>Explore Our Gallery</h2>
              
            </div>


            <?php
            $galleryImages = [];

            $sql = "SELECT id, image, image_alt_tag
        FROM gallery
        WHERE status = 1
        ORDER BY id DESC";

            $result = mysqli_query($con, $sql);

            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $galleryImages[] = $row;
                }
            }
            ?>

            <?php if (!empty($galleryImages)) { ?>

                <div class="pm-gallery-grid">

                    <?php foreach ($galleryImages as $index => $row) {

                        $imageName = trim($row['image'] ?? '');
                        $imageAlt = trim($row['image_alt_tag'] ?? '');

                        // Update this path if your images are stored elsewhere.
                        $imagePath = 'images/gallery/' . basename($imageName);

                        if ($imageName === '') {
                            continue;
                        }

                        if ($imageAlt === '') {
                            $imageAlt = 'Dr. Prajit Mazumdar nephrology gallery image ' . ($index + 1);
                        }
                    ?>

                        <div class="pm-gallery-item">
                            <button
                                type="button"
                                class="pm-gallery-image"
                                data-image="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>"
                                aria-label="View gallery image <?php echo $index + 1; ?>">

                                <img
                                    src="<?php echo htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8'); ?>"
                                    loading="lazy">

                                <span class="pm-gallery-overlay">
                                    <span class="pm-gallery-zoom">
                                        <i class="fas fa-search-plus"></i>
                                    </span>
                                </span>

                            </button>
                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <div class="pm-gallery-empty">
                    <i class="far fa-images"></i>
                    <h3>Gallery Coming Soon</h3>
                    <p>Our gallery images will be available here soon.</p>
                </div>

            <?php } ?>


        </div>
    </section>

    <!-- Image Lightbox -->
    <div class="pm-lightbox" id="pmLightbox"
        role="dialog" aria-modal="true" aria-label="Gallery image viewer"
        aria-hidden="true">

        <button type="button" class="pm-lightbox-close"
            aria-label="Close image viewer">&times;</button>

        <button type="button" class="pm-lightbox-nav pm-lightbox-prev"
            aria-label="Previous image">&#10094;</button>

        <img src="" alt="Gallery preview" id="pmLightboxImage">

        <button type="button" class="pm-lightbox-nav pm-lightbox-next"
            aria-label="Next image">&#10095;</button>
    </div>

    <style>
        /* Gallery Section */
        .pm-gallery {
            padding: 85px 0 100px;
            background: #fff;
        }

        .pm-gallery-heading {
            max-width: 720px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .pm-gallery-subtitle {
            display: inline-block;
            margin-bottom: 12px;
            color: #ad606d;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .pm-gallery-heading h2 {
            margin-bottom: 18px;
            color: #0f445f;
            font-size: clamp(30px, 4vw, 44px);
            font-weight: 700;
        }

        .pm-gallery-heading p {
            margin: 0;
            color: #687784;
            font-size: 16px;
            line-height: 1.9;
        }

        /* Responsive Grid */
        .pm-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .pm-gallery-item {
            min-width: 0;
            overflow: hidden;
            border-radius: 16px;
            background: #f3f6f7;
            box-shadow: 0 8px 25px rgba(15, 68, 95, 0.08);
        }

        .pm-gallery-image {
            position: relative;
            display: block;
            width: 100%;
            padding: 0;
            overflow: hidden;
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .pm-gallery-image img {
            display: block;
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .pm-gallery-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(6, 52, 74, 0.55);
            opacity: 0;
            transition: opacity 0.35s ease;
        }

        .pm-gallery-zoom {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            color: #fff;
            font-size: 20px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            transform: scale(0.8);
            transition: transform 0.35s ease;
        }

        .pm-gallery-item:hover img {
            transform: scale(1.08);
        }

        .pm-gallery-item:hover .pm-gallery-overlay,
        .pm-gallery-image:focus-visible .pm-gallery-overlay {
            opacity: 1;
        }

        .pm-gallery-item:hover .pm-gallery-zoom {
            transform: scale(1);
        }

        .pm-gallery-image:focus-visible {
            outline: 3px solid #ad606d;
            outline-offset: -3px;
        }

        /* Empty Gallery */
        .pm-gallery-empty {
            padding: 65px 20px;
            text-align: center;
            background: #f5f8f9;
            border-radius: 16px;
        }

        .pm-gallery-empty>i {
            margin-bottom: 20px;
            color: #ad606d;
            font-size: 48px;
        }

        .pm-gallery-empty h3 {
            color: #0f445f;
        }

        .pm-gallery-empty p {
            margin-bottom: 0;
            color: #687784;
        }

        /* Lightbox */
        .pm-lightbox {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 65px;
            background: rgba(5, 19, 28, 0.94);
        }

        .pm-lightbox.is-open {
            display: flex;
        }

        .pm-lightbox img {
            display: block;
            max-width: 100%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 5px;
        }

        .pm-lightbox button {
            position: absolute;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            border: 0;
            background: rgba(255, 255, 255, 0.12);
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .pm-lightbox button:hover {
            background: #ad606d;
        }

        .pm-lightbox-close {
            top: 20px;
            right: 25px;
            width: 45px;
            height: 45px;
            font-size: 34px;
            border-radius: 50%;
        }

        .pm-lightbox-nav {
            top: 50%;
            width: 45px;
            height: 55px;
            font-size: 22px;
            border-radius: 8px;
            transform: translateY(-50%);
        }

        .pm-lightbox-prev {
            left: 20px;
        }

        .pm-lightbox-next {
            right: 20px;
        }

        body.pm-lightbox-active {
            overflow: hidden;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .pm-gallery {
                padding: 65px 0 75px;
            }

            .pm-gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .pm-gallery-image img {
                height: 270px;
            }
        }

        /* Mobile */
        @media (max-width: 575px) {
            .pm-gallery {
                padding: 48px 0 55px;
            }

            .pm-gallery-heading {
                margin-bottom: 30px;
            }

            .pm-gallery-heading p {
                font-size: 15px;
            }

            .pm-gallery-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .pm-gallery-image img {
                height: 260px;
            }

            .pm-gallery-overlay {
                opacity: 1;
                background: linear-gradient(0deg,
                        rgba(6, 52, 74, 0.25),
                        transparent 40%);
            }

            .pm-gallery-zoom {
                position: absolute;
                right: 15px;
                bottom: 15px;
                width: 42px;
                height: 42px;
                font-size: 16px;
                background: rgba(6, 52, 74, 0.8);
            }

            .pm-lightbox {
                padding: 20px;
            }

            .pm-lightbox-prev {
                left: 5px;
            }

            .pm-lightbox-next {
                right: 5px;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lightbox = document.getElementById('pmLightbox');
            const preview = document.getElementById('pmLightboxImage');
            const closeBtn = lightbox.querySelector('.pm-lightbox-close');
            const prevBtn = lightbox.querySelector('.pm-lightbox-prev');
            const nextBtn = lightbox.querySelector('.pm-lightbox-next');
            const galleryButtons = Array.from(
                document.querySelectorAll('.pm-gallery-image')
            );

            let currentIndex = 0;
            let previousFocus = null;

            function showImage(index) {
                if (!galleryButtons.length) return;

                currentIndex =
                    (index + galleryButtons.length) % galleryButtons.length;

                preview.src = galleryButtons[currentIndex].dataset.image;
                preview.alt = galleryButtons[currentIndex]
                    .querySelector('img').alt;
            }

            function openLightbox(index) {
                previousFocus = document.activeElement;
                showImage(index);

                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('pm-lightbox-active');
                closeBtn.focus();
            }

            function closeLightbox() {
                lightbox.classList.remove('is-open');
                lightbox.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('pm-lightbox-active');
                preview.src = '';

                if (previousFocus) previousFocus.focus();
            }

            galleryButtons.forEach(function(button, index) {
                button.addEventListener('click', function() {
                    openLightbox(index);
                });
            });

            closeBtn.addEventListener('click', closeLightbox);

            prevBtn.addEventListener('click', function() {
                showImage(currentIndex - 1);
            });

            nextBtn.addEventListener('click', function() {
                showImage(currentIndex + 1);
            });

            lightbox.addEventListener('click', function(event) {
                if (event.target === lightbox) closeLightbox();
            });

            document.addEventListener('keydown', function(event) {
                if (!lightbox.classList.contains('is-open')) return;

                if (event.key === 'Escape') closeLightbox();
                if (event.key === 'ArrowLeft') showImage(currentIndex - 1);
                if (event.key === 'ArrowRight') showImage(currentIndex + 1);
            });
        });
    </script>

    <?php include('include/footer.php'); ?>

    <div id="back-to-top">
        <div class="top" id="top">
            <a id="pq-back-to-top" href="#" class="on">
                <span class="pq-icon-up">
                    <i class="ion-ios-arrow-up"></i>
                </span>
                <span class="pq-icon-up pq-icon-up-hover">
                    <i class="ion-ios-arrow-up"></i>
                </span>
            </a>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/progressbar.js"></script>
    <script src="js/jquery.mCustomScrollbar.min.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/jquery.countTo.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/custom.js"></script>

</body>

</html>