<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">        
     <?php include('include/header.php'); ?>

    
        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Gallery</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Gallery</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- gallery-page-section -->
        <section class="gallery-page-section sec-pad-2">
            <div class="auto-container">
                <div class="row clearfix">
                      <?php

            include('include/connection.php');

            $sql = "SELECT * FROM gallery where `status` = 1";

            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Blog query failed: " . mysqli_error($conn));
            }

            while ($row = mysqli_fetch_assoc($result)) {

            ?>
                    <div class="col-lg-4 col-md-6 col-sm-12 gallery-block">
                        <div class="gallery-block-one">
                            <div class="inner-box">
                                <figure class="image-box"><img src="uploads/gallery/<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy"></figure>
                                <div class="view-btn"><a href="uploads/gallery/<?= htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') ?>" class="lightbox-image" data-fancybox="gallery" aria-label="View image"><i class="fas fa-plus" aria-hidden="true"></i></a></div>
                            </div>
                        </div>
                    </div>
                   
                   
                    
                  
                   <?php } ?>
                </div>
                
            </div>
        </section>
        <!-- gallery-page-section end -->
  
          <?php include('include/footer.php'); ?>       
    </div>
 <?php include('include/foot.php'); ?>

</body>
</html>




