<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">
            
     <?php include('include/header.php'); ?>

        


        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Services</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Services</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- service-section -->
        <section class="service-section services-page sec-pad-2">
            <div class="auto-container">
                <div class="row clearfix">
                     <?php

            include('include/connection.php');

            $sql = "SELECT * FROM services";

            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Blog query failed: " . mysqli_error($conn));
            }

            while ($row = mysqli_fetch_assoc($result)) {

            ?>
                    <div class="col-lg-4 col-md-6 col-sm-12 service-block">
                        <div class="service-block-one wow fadeInUp animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="service-details.php?url=<?= $row['url']; ?>"><img src="uploads/service/<?= $row['image'] ?>" alt=""></a></figure>
                                    <div class="icon-box"><img
                        src="uploads/service/<?= htmlspecialchars($row['icon'] ?? 'default.png'); ?>"
                        alt="<?= htmlspecialchars($row['title']); ?> icon"
                        class="service-icon-img"
                        width="45"
                        height="45"
                        loading="lazy"></div>
                                </div>
                                <div class="lower-content">
                                    <h3><a href="service-details.php?url=<?= $row['url']; ?>"><?= $row['title']; ?></a></h3>
                                    <p><?= substr($row['short_description'],0,80); ?>&nbsp...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                   
                    
                    
                    <?php } ?>
                    
                </div>
                
            </div>
        </section>
       
        <?php include('include/footer.php'); ?>
    </div>

 <?php include('include/foot.php'); ?>

</body>
</html>




