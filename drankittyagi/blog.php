<!DOCTYPE html>
<html lang="zxx">

<?php include('include/head.php');?>

<body>

<?php include('include/header.php');?>

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2>Blog</h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Blog</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Blog Area -->
    <section class="blog-area pt-4 pb-50">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="section-title-warp">
                        <span class="sub-title">
                            <i class="flaticon-hashtag-symbol"></i>
                            Update News and Blogs
                        </span>
                        <h2>Stay Updated with Our Latest News and Blog</h2>
                    </div>
                </div>

               
            </div>

            <div class="row">
                <?php
                $sql =  "SELECT * FROM `blogs` ORDER BY `id` DESC";
                $result = mysqli_query($con ,$sql);
                while ($row = mysqli_fetch_assoc($result)){
                ?>
               
                <div class="col-lg-4 col-md-6">
                    <div class="single-blog">
                        <div class="blog-image">
                            <a href="blog-details.php?blog_url=<?php echo $row['blog_url']?>"><img src="Uploads/blogs/<?php echo $row['image'];?>" alt="image"></a>
                        </div>
                        <div class="blog-content">
                            <h3>
                                <a href="blog-details.php?blog_url=<?php echo $row['blog_url']?>"><?php echo $row['title'];?></a>
                            </h3>
                            <p style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; line-clamp: 3; -webkit-box-orient: vertical;"><?= substr($row['short_description'], 0, 80); ?>...</p>
                            <a href="blog-details.php?blog_url=<?php echo $row['blog_url']?>" class="blog-btn">Read More</a>

                            <!-- <ul class="entry-meta">
                                <li>
                                    <i class='bx bxs-user'></i>
                                    <span>By <a href="blog-details.php?blog_url=<?php echo $row['blog_url']?>">Dr. Ankit Tyagi</a></span>
                                </li>
                                    <li>
                                        <i class='bx bxs-comment'></i>
                                        2 Comments
                                    </li>
                            </ul> -->
                        </div>
                    </div>
                </div>
            <?php  }?>
              
            </div>
        </div>
    </section>
    <!-- End Blog Area -->

    <!-- Start Footer Area -->
    <?php include('include/footer.php');?>

    <?php include('include/foot.php');?>
</body>

</html>