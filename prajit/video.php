<?php include('include/head.php'); ?>


<?php include('include/server.php'); ?>
<?php include('include/header.php'); ?>


<div class="pq-breadcrumb" style="background-image:url('images/Breadcrumb-img.png');">
   <div class="container">
      <div class="row align-items-center">
         <div class="col-lg-8">
            <nav aria-label="breadcrumb">
               <div class="pq-breadcrumb-title">
                  <h1>Video</h1>
               </div>
               <div class="pq-breadcrumb-container">
                  <ol class="breadcrumb">
                     <li class="breadcrumb-item"><a href="/prajit/"><i class="fas fa-home me-2"></i>Home</a></li>
                     <li class="breadcrumb-item active">Video</li>
                  </ol>
               </div>
            </nav>
         </div>
      </div>
   </div>
</div>

<div class="row pq-main2-fancy-box" style="margin-top: 15px; margin-bottom: 15px;">
   <?php
   function getYoutubeVideoID($url)
   {
      preg_match("/(?:youtube\\.com\\/(?:[^\\/\\n\\s]+\\/\\S+\\/|(?:v|e(?:mbed)?)\\/|\\S*?[?&]v=)|youtu\\.be\\/)([a-zA-Z0-9_-]{11})/", $url, $matches);
      return $matches[1] ?? null;
   }
   $qry = "SELECT * FROM youtube WHERE `status` = 1";
   $res = mysqli_query($con, $qry);
   while ($row = mysqli_fetch_assoc($res)) {
      $url = $row['youtube'];
      $videoID = getYoutubeVideoID($url);
   ?>
      <div class="col-lg-6 col-md-6 col-xl-4 d-flex">
         <div class="pq-fancy-box-2 ">
            <div class="hfdfeoi">

               <div class="pq-fancy-box-info">
                  <div class="pq-icon">
                     <iframe width="560" height="315" src="https://www.youtube.com/embed/<?= $videoID ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                  </div>
                  <div class="pq-fancy-box-info">
                     <!--<h5 class="pq-fancy-box-title"><?php echo $row['title']; ?></h5>-->
                     <div class="pq-fancy-box-content">
                        <p class="pq-fancybox-description"><a href="video.php?	youtube=<?= $row['youtube'] ?>"></a></p>
                     </div>
                  </div>
               </div>
               <!--<div class="pq-button-container">-->
               <!--   <a class="pq-button pq-btn-link" href="service-detail.php?url=< ?php echo $row['url']; ?>">-->
               <!--      <span class="pq-btn-text">Read More</span>-->
               <!--   </a>-->
               <!--</div>-->

            </div>
         </div>
      </div>
   <?php } ?>
</div>

<?php include('include/footer.php'); ?>