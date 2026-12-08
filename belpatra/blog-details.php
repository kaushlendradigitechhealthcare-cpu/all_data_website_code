<!DOCTYPE html>
<html lang="en">

<?php include('layouts/head.php'); ?>

<body>
    <?php
include("include/connect.php");

$url = mysqli_real_escape_string($con, $_GET['url']);

$sql = "SELECT * FROM blogs WHERE blog_url='$url' LIMIT 1";
$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) > 0){
    $blog = mysqli_fetch_assoc($result);
}else{
    header("Location: blog.php");
    exit;
}
?>

    <!-- start page-wrapper -->
    <div class="page-wrapper">
       <?php include('layouts/header.php'); ?>
        <!-- start wpo-page-title -->
        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <li><h2><?= $blog['title']; ?></h2></li>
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
        <!-- end page-title -->

        <!-- start wpo-blog-single-section -->
        <section class="wpo-blog-single-section wpo-blog-single-left-sidebar-section section-padding">
            <div class="container">
                <div class="row">
                    <div class="col col-lg-10 col-12 offset-lg-1">
                        <div class="wpo-blog-content">
                            <div class="post format-standard-image">
                                <div class="entry-media">
                                    <img
                                                src="uploads/blog/<?php echo $blog['image']; ?>"
                                                alt="<?php echo $blog['title']; ?>">
                                </div>
                                <div class="entry-meta">
                                    <ul>
                                        <!--<li><i class="fi flaticon-user"></i> By <a href="#">Aliza Anny</a> </li>-->
                                        <!--<li><i class="fi flaticon-comment-white-oval-bubble"></i> Comments 35 </li>-->
                                        <!--<li><i class="fi flaticon-calendar"></i> 24 Jun 2022</li>-->
                                    </ul>
                                </div>
                                <h2><?php echo $blog['title']; ?></h2>
                                <p><?php echo $blog['short_description'] ?></p>
                                <blockquote>
                                   Every celebration deserves a setting as unique as your love story. At Belpatra Weddings, we transform your vision into timeless memories with thoughtfully curated venues and flawless planning.
                                </blockquote>
                                <p><?php echo $blog['description'] ?></p>

                               
                            </div>

                          
                           
                    </div>
                </div>
            </div> <!-- end container -->
        </section>
        <!-- end wpo-blog-single-section -->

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