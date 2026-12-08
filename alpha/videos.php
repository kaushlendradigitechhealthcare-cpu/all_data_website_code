<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php include 'include/head.php'; ?>

<body>
   <style>
        .video-item {
            position: relative;
            overflow: hidden;
        }

        .video-btn {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #e63946;
            font-size: 28px;
            transition: .4s;
            z-index: 2;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }

        .video-btn:hover {
            background: #e63946;
            color: #fff;
            transform: translate(-50%, -50%) scale(1.1);
        }

        .video-modal {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .85);
            z-index: 99999;
        }

        .video-modal-content {
            width: 90%;
            max-width: 900px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .video-modal iframe {
            width: 100%;
            height: 500px;
            border-radius: 12px;
        }

        .video-close {
            position: absolute;
            right: -15px;
            top: -40px;
            color: #fff;
            font-size: 40px;
            cursor: pointer;
        }

        @media(max-width:768px) {

            .video-modal iframe {
                height: 250px;
            }

            .video-btn {
                width: 60px;
                height: 60px;
                font-size: 22px;
            }

        }
    </style>
  <?php include 'include/header.php'; ?>
  <main class="vs-main">

    <!-- Breadcrumb Start-->
    <div class="vs-breadcrumb overflow-hidden">
      <div class="vs-breadcrumb__bg wow animate__fadeInUp" data-wow-delay="0.15s">
        <img src="assets/img/updated/breadcrum.png" alt="breadcrumb image">
      </div>
      <div class="container">
        <div class="vs-breadcrumb__content wow animate__fadeInUp" data-wow-delay="0.45s">
          <h1>Videos</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Video</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->


<!-- =========================================
     Videos / News Section Start
========================================= -->

<section class="custom-video-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="custom-video-heading">

            <span class="custom-video-subtitle">
                <img src="assets/img/updated/fav.svg" width="46" alt="Icon">
                OUR VIDEOS
            </span>

            <h2>
                Explore Our Latest Videos
            </h2>

            <p>
                Watch our latest videos to learn more about our treatments,
                healthcare services, expert guidance, and patient care.
            </p>

        </div>


        <!-- Video Grid -->
        <div class="custom-video-grid">

            <?php

            include('include/connection.php');

            $query = "SELECT * FROM videos WHERE status='1' ORDER BY id DESC";

            $videos = mysqli_query($con, $query);

            if ($videos && mysqli_num_rows($videos) > 0) {

                while ($result = mysqli_fetch_assoc($videos)) {

                    $videoUrl = $result['video_url'];

                    /*
                     * Extract YouTube Video ID
                     */
                    $videoId = '';

                    preg_match(
                        '/(?:youtu\.be\/|youtube\.com\/watch\?v=|youtube\.com\/embed\/|youtube\.com\/shorts\/)([^&?\/]+)/',
                        $videoUrl,
                        $matches
                    );

                    if (!empty($matches[1])) {
                        $videoId = $matches[1];
                    }

                    /*
                     * Skip invalid YouTube URLs
                     */
                    if (empty($videoId)) {
                        continue;
                    }

                    $thumbnail =
                        "https://img.youtube.com/vi/" .
                        htmlspecialchars($videoId) .
                        "/maxresdefault.jpg";

                    $fallbackThumbnail =
                        "https://img.youtube.com/vi/" .
                        htmlspecialchars($videoId) .
                        "/hqdefault.jpg";

            ?>

                    <!-- Video Item -->
                    <div class="custom-video-item">

                        <div class="custom-video-card">

                            <!-- Thumbnail -->
                            <div class="custom-video-thumb">

                                <img
                                    src="<?php echo $thumbnail; ?>"
                                    onerror="this.onerror=null; this.src='<?php echo $fallbackThumbnail; ?>';"
                                    alt="Video Thumbnail"
                                    loading="lazy"
                                >


                                <!-- Dark Overlay -->
                                <div class="custom-video-overlay"></div>


                                <!-- Play Button -->
                                <a
                                    href="javascript:void(0);"
                                    class="custom-video-play"
                                    data-video="https://www.youtube.com/embed/<?php echo htmlspecialchars($videoId); ?>?autoplay=1&rel=0"
                                    aria-label="Play Video"
                                >

                                    <i class="fa-solid fa-play"></i>

                                </a>

                            </div>

                        </div>

                    </div>

            <?php

                }

            } else {

            ?>

                <div class="custom-video-empty">
                    <i class="fa-regular fa-circle-play"></i>

                    <h3>No Videos Available</h3>

                    <p>
                        Videos will be available here soon.
                    </p>
                </div>

            <?php } ?>

        </div>

    </div>

</section>


<!-- =========================================
     Video Popup
========================================= -->

<div
    class="custom-video-modal"
    id="customVideoModal"
    aria-hidden="true"
>

    <div class="custom-video-modal-overlay"></div>


    <div class="custom-video-modal-content">

        <!-- Close Button -->
        <button
            type="button"
            class="custom-video-close"
            id="customVideoClose"
            aria-label="Close video"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>


        <!-- YouTube Video -->
        <div class="custom-video-frame">

            <iframe
                id="customVideoIframe"
                src=""
                title="YouTube video player"
                frameborder="0"
                allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen
            ></iframe>

        </div>

    </div>

</div>


<!-- =========================================
     VIDEO CSS
========================================= -->



<!-- =========================================
     VIDEO JAVASCRIPT
========================================= -->

<script>

document.addEventListener("DOMContentLoaded", function () {

    const videoButtons =
        document.querySelectorAll(".custom-video-play");

    const modal =
        document.getElementById("customVideoModal");

    const iframe =
        document.getElementById("customVideoIframe");

    const closeButton =
        document.getElementById("customVideoClose");

    const modalOverlay =
        document.querySelector(".custom-video-modal-overlay");


    /* =========================================
       OPEN VIDEO
    ========================================= */

    videoButtons.forEach(function (button) {

        button.addEventListener("click", function (e) {

            e.preventDefault();

            const videoUrl =
                this.getAttribute("data-video");

            iframe.src = videoUrl;

            modal.classList.add("active");

            modal.setAttribute("aria-hidden", "false");

            document.body.classList.add(
                "custom-video-modal-open"
            );

        });

    });


    /* =========================================
       CLOSE VIDEO
    ========================================= */

    function closeVideo() {

        modal.classList.remove("active");

        modal.setAttribute("aria-hidden", "true");

        document.body.classList.remove(
            "custom-video-modal-open"
        );

        /*
         * Remove iframe source so YouTube
         * stops playing when popup closes.
         */

        iframe.src = "";

    }


    /* Close Button */

    closeButton.addEventListener(
        "click",
        closeVideo
    );


    /* Click Outside */

    modalOverlay.addEventListener(
        "click",
        closeVideo
    );


    /* ESC Key */

    document.addEventListener("keydown", function (e) {

        if (
            e.key === "Escape" &&
            modal.classList.contains("active")
        ) {

            closeVideo();

        }

    });

});

</script>

            <!-- Video Popup -->
            <div id="videoModal" class="video-modal">
                <div class="video-modal-content">

                    <span class="video-close">&times;</span>

                    <iframe
                        id="youtubeFrame"
                        src=""
                        frameborder="0"
                        allow="autoplay; encrypted-media"
                        allowfullscreen>
                    </iframe>

                </div>
            </div>


   
  </main>
<?php include 'include/footer.php'; ?>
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

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const modal = document.getElementById("videoModal");
            const iframe = document.getElementById("youtubeFrame");
            const closeBtn = document.querySelector(".video-close");

            document.querySelectorAll(".video-btn").forEach(function(btn) {

                btn.addEventListener("click", function() {

                    iframe.src = this.dataset.video;
                    modal.style.display = "block";
                    document.body.style.overflow = "hidden";

                });

            });

            function closeVideo() {

                modal.style.display = "none";
                iframe.src = "";
                document.body.style.overflow = "";

            }

            closeBtn.addEventListener("click", closeVideo);

            modal.addEventListener("click", function(e) {

                if (e.target === modal) {
                    closeVideo();
                }

            });

            document.addEventListener("keydown", function(e) {

                if (e.key === "Escape") {
                    closeVideo();
                }

            });

        });
    </script>
</body>

</html>