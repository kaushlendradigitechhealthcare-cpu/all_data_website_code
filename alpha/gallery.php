<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php include 'include/head.php'; ?>
<body>
  <?php include 'include/header.php'; ?>
  <main class="vs-main">

    <!-- Breadcrumb Start-->
    <div class="vs-breadcrumb overflow-hidden">
      <div class="vs-breadcrumb__bg wow animate__fadeInUp" data-wow-delay="0.15s">
        <img src="assets/img/updated/breadcrum.png" alt="breadcrumb image">
      </div>
      <div class="container">
        <div class="vs-breadcrumb__content wow animate__fadeInUp" data-wow-delay="0.45s">
          <h1>Gallery</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Gallery</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->

<!-- =========================
     Gallery Section Start
========================= -->

<section class="custom-gallery-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="custom-gallery-heading">
            <span class="gallery-subtitle"><img src="assets/img/updated/fav.svg" width="46" alt="Icon"> OUR GALLERY</span>

            <h2>
                Moments of Care & Excellence
            </h2>

            <p>
                Explore our gallery and discover the environment, expertise,
                and moments that reflect our commitment to exceptional patient care.
            </p>
        </div>


        <!-- Gallery Grid -->
        <div class="custom-gallery-grid">

            <?php
            $sql = "SELECT * FROM gallery ORDER BY id DESC";
            $result = mysqli_query($con, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $image = htmlspecialchars($row['image']);
                $imagePath = "uploads/gallery/" . $image;
            ?>

                <div class="custom-gallery-item">

                    <div class="custom-gallery-card">

                        <a href="<?php echo $imagePath; ?>"
                           class="custom-gallery-popup">

                            <img
                                src="<?php echo $imagePath; ?>"
                                alt="Gallery Image"
                                loading="lazy"
                            >

                            <div class="custom-gallery-overlay">

                                <div class="custom-gallery-view">
                                    <i class="fa-regular fa-eye"></i>
                                </div>

                            </div>

                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</section>


<!-- =========================
     Gallery Lightbox
========================= -->

<div class="custom-lightbox" id="customLightbox">

    <button
        type="button"
        class="custom-lightbox-close"
        id="customLightboxClose"
        aria-label="Close image">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <button
        type="button"
        class="custom-lightbox-prev"
        id="customLightboxPrev"
        aria-label="Previous image">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <div class="custom-lightbox-content">

        <img
            src=""
            id="customLightboxImage"
            alt="Gallery Image"
        >

    </div>

    <button
        type="button"
        class="custom-lightbox-next"
        id="customLightboxNext"
        aria-label="Next image">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

</div>



<!-- =========================
     Gallery JavaScript
========================= -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const galleryLinks =
        document.querySelectorAll(".custom-gallery-popup");

    const lightbox =
        document.getElementById("customLightbox");

    const lightboxImage =
        document.getElementById("customLightboxImage");

    const closeButton =
        document.getElementById("customLightboxClose");

    const prevButton =
        document.getElementById("customLightboxPrev");

    const nextButton =
        document.getElementById("customLightboxNext");


    let currentIndex = 0;


    /* --------------------------------
       Open Image
    -------------------------------- */

    galleryLinks.forEach(function (link, index) {

        link.addEventListener("click", function (e) {

            e.preventDefault();

            currentIndex = index;

            showImage(currentIndex);

            lightbox.classList.add("active");

            document.body.classList.add(
                "custom-lightbox-open"
            );

        });

    });


    /* --------------------------------
       Show Image
    -------------------------------- */

    function showImage(index) {

        if (galleryLinks.length === 0) {
            return;
        }

        if (index < 0) {
            index = galleryLinks.length - 1;
        }

        if (index >= galleryLinks.length) {
            index = 0;
        }

        currentIndex = index;

        const imageUrl =
            galleryLinks[currentIndex].getAttribute("href");

        lightboxImage.src = imageUrl;

    }


    /* --------------------------------
       Next
    -------------------------------- */

    nextButton.addEventListener("click", function (e) {

        e.stopPropagation();

        showImage(currentIndex + 1);

    });


    /* --------------------------------
       Previous
    -------------------------------- */

    prevButton.addEventListener("click", function (e) {

        e.stopPropagation();

        showImage(currentIndex - 1);

    });


    /* --------------------------------
       Close
    -------------------------------- */

    function closeLightbox() {

        lightbox.classList.remove("active");

        document.body.classList.remove(
            "custom-lightbox-open"
        );

        setTimeout(function () {

            lightboxImage.src = "";

        }, 300);

    }


    closeButton.addEventListener(
        "click",
        closeLightbox
    );


    /* --------------------------------
       Click Outside
    -------------------------------- */

    lightbox.addEventListener("click", function (e) {

        if (e.target === lightbox) {

            closeLightbox();

        }

    });


    /* --------------------------------
       ESC + Arrow Keys
    -------------------------------- */

    document.addEventListener("keydown", function (e) {

        if (!lightbox.classList.contains("active")) {
            return;
        }

        if (e.key === "Escape") {
            closeLightbox();
        }

        if (e.key === "ArrowRight") {
            showImage(currentIndex + 1);
        }

        if (e.key === "ArrowLeft") {
            showImage(currentIndex - 1);
        }

    });


    /* --------------------------------
       Touch Swipe Support
    -------------------------------- */

    let touchStartX = 0;

    let touchEndX = 0;


    lightbox.addEventListener("touchstart", function (e) {

        touchStartX = e.changedTouches[0].screenX;

    });


    lightbox.addEventListener("touchend", function (e) {

        touchEndX = e.changedTouches[0].screenX;

        handleSwipe();

    });


    function handleSwipe() {

        const swipeDistance =
            touchEndX - touchStartX;

        if (Math.abs(swipeDistance) < 50) {
            return;
        }

        if (swipeDistance < 0) {

            showImage(currentIndex + 1);

        } else {

            showImage(currentIndex - 1);

        }

    }

});

</script>


   
  </main>
<?php include 'include/footer.php'; ?>
  <!--********************************
			Back To Top  
	******************************** -->
  <button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <span class="progress-circle">
      <svg viewBox="0 0 100 100">
        <circle class="bg" cx="50" cy="50" r="40"></circle>
        <circle class="progress" cx="50" cy="50" r="40"></circle>
      </svg>
      <span class="progress-percentage" id="progressPercentage">0%</span>
    </span>
  </button>
  <?php include 'include/foot.php'; ?>
</body>

</html>