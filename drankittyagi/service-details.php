<!DOCTYPE html>
<html lang="zxx">

<?php include('include/head.php'); ?>

<body>

    <!-- Start Preloader Area -->
    <?php include('include/header.php'); ?>


    <?php
    if (isset($_GET['url'])) {
        $url = $_GET['url'];
        $sql = "SELECT * from `services` where `status` = '1' AND `url` = '$url'";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_assoc($result);
    }
    ?>
    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2><?php echo $row['title']; ?></h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Services Details</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Services Details Area -->
    <section class="services-details-area ptb-100" style="background-color: #12baff1a;">
        <div class="container">
            <div class="row">

                <div class="col-lg-8 col-md-12">
                    <div class="services-details-image">
                        <img src="Uploads/services/<?php echo $row['image']; ?>" alt="image">
                    </div>

                    <div class="services-details-content">
                        <h3><?php echo $row['title']; ?></h3>
                        <p><?php echo $row['description']; ?></p>
                        
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <aside class="widget-area">
                        <div class="widget widget_grin_posts_thumb">
                            <h3 class="widget-title">Relevant Services</h3>
                            <?php
                            $sql = "SELECT * FROM `services` WHERE `status` = '1' ORDER BY `id` DESC ";
                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <article class="item">
                                    <a href="service-details.php?url=<?php echo $row['url'] ?>" class="thumb">
                                        <span class=" cover bg1" role="img">
                                            <img src="Uploads/services/<?php echo $row['image'] ?>" alt="image"></span>
                                    </a>
                                    <div class="info">
                                        <span></span>
                                        <h4 class="title usmall">
                                            <a href="service-details.php?url=<?php echo $row['url'] ?>"><?php echo $row['title'] ?></a>
                                        </h4>
                                    </div>
                                </article>
                            <?php } ?>
                        </div>

                        <div class="widget widget_instagram">
                            <!-- <h3 class="widget-title">Facebook Posts</h3>
                            <iframe frameborder="0" width="200" height="200" src="https://www.facebook.com/v9.0/plugins/page.php?adapt_container_width=true&amp;app_id=113869198637480&amp;channel=https%3A%2F%2Fstaticxx.facebook.com%2Fx%2Fconnect%2Fxd_arbiter%2F%3Fversion%3D46%23cb%3Df310a21b6f5a654%26domain%3Ddevelopers.facebook.com%26origin%3Dhttps%253A%252F%252Fdevelopers.facebook.com%252Ff3cf179cd85d47c%26relation%3Dparent.parent&amp;container_width=500&amp;height=500&amp;hide_cover=true&amp;href=https%3A%2F%2Fwww.facebook.com%2F/profile.php?id=61569556327943&amp;locale=en_US&amp;sdk=joey&amp;show_facepile=true&amp;small_header=true&amp;tabs=timeline&amp;width=500"></iframe>
                            <script type="text/javascript" src="https://www.embedista.com/j/fbwidget.js"></script> -->
                            <div id="fbroot">

                            </div>
                            <div class="widget widget_instagram">
                                <h3 class="widget-title">Gallery</h3>
                                <ul>
                                    <?php
                                    $sql = "SELECT * FROM `gallery` WHERE `status` = '1'  ";
                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                        <li>
                                            <div class="box">
                                                <img src="Uploads/gallery/<?php echo $row['image'] ?>" alt="image">
                                                <i class="bx bxl-instagram"></i>
                                                <a href="Uploads/gallery/<?php echo $row['image'] ?>" target="_blank" class="link-btn"></a>
                                            </div>
                                        </li>
                                    <?php  } ?>
                                </ul>
                            </div>
    </section>
    <!-- End Services Details Area -->

    <!-- Start Footer Area -->
    <?php include('include/footer.php'); ?>
    <!-- End Go Top Area -->

    <!-- Jquery Slim JS -->
    <?php include('include/foot.php'); ?>
</body>

</html>