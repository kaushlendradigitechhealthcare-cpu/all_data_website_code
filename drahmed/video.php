<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">    
     <?php include('include/header.php'); ?>

      


        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Videos</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Video</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- gallery-page-section -->
        <section class="gallery-page-section sec-pad-2">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-6 col-sm-12 gallery-block">

                     <?php

include('include/connection.php');

$sql = "SELECT * FROM videos where `status` = 1";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Video query failed: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {

    $youtubeUrl = trim($row['video_url']);

    /*
    |--------------------------------------------------------------------------
    | Get YouTube Video ID
    |--------------------------------------------------------------------------
    */

    $videoId = '';

    // https://www.youtube.com/watch?v=VIDEO_ID
    if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $youtubeUrl, $matches)) {
        $videoId = $matches[1];
    }

    // https://youtu.be/VIDEO_ID
    elseif (preg_match('/youtu\.be\/([^?&]+)/', $youtubeUrl, $matches)) {
        $videoId = $matches[1];
    }

    // https://www.youtube.com/embed/VIDEO_ID
    elseif (preg_match('/youtube\.com\/embed\/([^?&]+)/', $youtubeUrl, $matches)) {
        $videoId = $matches[1];
    }

    if (empty($videoId)) {
        continue;
    }

    // YouTube thumbnail
    $thumbnail = "https://img.youtube.com/vi/" . htmlspecialchars($videoId) . "/hqdefault.jpg";

    // YouTube embed URL
    $embedUrl = "https://www.youtube.com/embed/" . htmlspecialchars($videoId) . "?autoplay=1";
?>
                        <div class="gallery-block-one">
                            <div class="inner-box">
                                <figure class="image-box">
                <img src="<?= $thumbnail; ?>"
                     alt="YouTube Video"
                     loading="lazy">
            </figure>
                                <div class="view-btn">
                                 
                                    <a href="<?= $embedUrl; ?>"
           class="lightbox-image"
           data-cursor-text="Play"><i class="icon-4"></i>

            

        </a>
                                </a>
                                </div>
                            </div>
                        </div>
                        <?php  } ?>
                    </div>
                    
                   
                   
                   
                </div>
                
            </div>
        </section>
        <!-- gallery-page-section end -->
      <?php include('include/footer.php'); ?>


    
        
    </div>

 <?php include('include/foot.php'); ?>

</body>
</html>




