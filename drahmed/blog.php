<?php include('include/head.php'); ?>

<body>

    <div class="boxed_wrapper ltr">
       <?php include('include/header.php');?>

        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1>Blogs</h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Blog</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->


        <!-- news-section -->
        <section class="news-section sec-pad-2">
            <div class="auto-container">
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
                                <figure class="image-box"><a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><img src="uploads/blogs/<?= $row['image'] ?>" alt=""></a></figure>
                                <div class="lower-content">
                                   
                                    <h3>  <a href="blog-details.php?url=<?php echo $row['blog_url']; ?>"><?php
                                        echo htmlspecialchars(
                                            $row['title']
                                        );
                                        ?></a></h3>
                                   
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




