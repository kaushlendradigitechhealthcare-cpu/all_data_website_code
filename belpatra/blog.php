<!DOCTYPE html>
<html lang="en">
<?php include 'layouts/head.php'; ?>

<body>
    <!-- start page-wrapper -->
    <div class="page-wrapper">
<?php include 'layouts/header.php'; ?>
        <!-- start wpo-page-title -->

        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>Latest Blogs</h2>
                            <div class="breadcrumb-nav">
                                   <a href="index.php">Home</a>
                                    <span>•</span>
                               <span>Blog</span>
                                 </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
   <?php
include('include/connect.php');

$sql = "SELECT * FROM blogs WHERE status='1' ORDER BY id DESC";
$result = mysqli_query($con, $sql);
?>

<section class="wpo-blog-pg-section section-padding">
    <div class="container">
        <div class="row">

            <?php while($blog = mysqli_fetch_assoc($result)){ ?>

            <div class="col-lg-10 offset-lg-1 mb-5">
                <div class="wpo-blog-content">

                    <div class="post format-standard-image">

                        <div class="entry-media">
                            <a href="blog-details.php?url=<?= $blog['blog_url']; ?>">
                                <img src="uploads/blog/<?= $blog['image']; ?>"
                                     alt="<?= htmlspecialchars($blog['title']); ?>">
                            </a>
                        </div>

                        <div class="entry-meta">
                            <ul>
                               
                            </ul>
                        </div>

                        <div class="entry-details">

                            <h3>
                                <a href="blog-details.php?url=<?= $blog['blog_url']; ?>">
                                    <?= htmlspecialchars($blog['title']); ?>
                                </a>
                            </h3>

                            <p>
                                <?= substr(strip_tags($blog['short_description']), 0, 180); ?>...
                            </p>

                            <a href="blog-details.php?url=<?= $blog['blog_url']; ?>" class="read-more">
                                READ MORE...
                            </a>

                        </div>

                    </div>

                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</section>
        <!-- end wpo-blog-pg-section -->

    <?php include('layouts/footer.php'); ?>

      

    </div>
    <!-- end of page-wrapper -->

    <!-- All JavaScript files
    ================================================== -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Plugins for this template -->
    <script src="assets/js/modernizr.custom.js"></script>
    <script src="assets/js/jquery.dlmenu.js"></script>
    <script src="assets/js/jquery-plugin-collection.js"></script>
    <!-- Custom script for this template -->
    <script src="assets/js/script.js"></script>
</body>
</html>