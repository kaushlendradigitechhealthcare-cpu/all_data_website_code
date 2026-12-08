<!DOCTYPE html>
<html lang="en">

<head>



    <?php
    include("include/connectdb.php");
    $url = $_GET['url'];
    $sql = "SELECT * FROM `services` where `url` = '$url'";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {

    ?>
        <title><?php echo $row['meta_title'] ?></title>
        <meta name="meta_title" content="<?= $row['meta_title'] ?>" />
        <meta name="meta_desc" content="<?= $row['meta_desc'] ?>" />
        <meta name="meta_keyword" content="<?= $row['meta_keyword'] ?>" />


    <?php } ?>

    <?php include('include/head.php') ?>
</head>

<body>
    <main>
        <?php include('include/header.php') ?>

        <?php
        include("./include/connectdb.php");
        if (isset($_GET['url'])) {
            $url = $_GET['url'];
            $sql = "SELECT * FROM `services` where `url` = '$url' ";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
        }
        ?>
        <section>
            <div class="w-100 pt-100 black-layer opc5 pb-80 position-relative">
                <div class="fixed-bg" style="background-image: url(assets/doctor/breadcrumb.jpg);"></div>
                <div class="container">
                    <div class="page-title-wrap text-center w-100">
                        <div class="page-title-inner d-inline-block">
                            <h1 class="mb-0"><?php echo $row['title'] ?></h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php" title="">Home</a></li>
                                <!-- <li class="breadcrumb-item active">Neurology Services</li> -->
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>

        <style>
            .blog-content {
                all: revert;
            }

            .blog-content * {
                all: revert;
            }
        </style>

        <section>
            <div class="w-100 pt-90 pb-90 position-relative" style="background: #d5dde92b;">
                <div class="container">
                    <div class="page-wrap position-relative w-100">
                        <div class="row mrg30">
                            <div class="col-md-12 col-sm-12 col-lg-8">
                                <div class="post-detail w-100">
                                    <div class="post-feat-img serv-detail-img brd-rd10 position-relative overflow-hidden w-100">
                                        <img class="img-fluid w-100" src="./Uploads/Services/<?php echo $row['image'] ?>" alt="Service Detail Image">

                                    </div>
                                    <div class="blog-content">
                                        <div>
                                            <p class="mb-0"><?php echo $row['description'] ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-8 col-lg-4">
                                <aside class="sidebar w-100">

                                    <div class="widget-box v3 brd-rd10 services_widget overflow-hidden w-100" style="background-color: #deeaff;">
                                        <h4 class="position-relative tit-shp thm-shp widget-title3">Related Services</h4>
                                        <ul class="mb-0 list-unstyled w-100">
                                            <?php
                                            include("include/connectdb.php");

                                            $sql = "SELECT * FROM `services`";
                                            $result = mysqli_query($conn, $sql);

                                            while ($row = mysqli_fetch_assoc($result)) {

                                            ?>
                                                <li class="text-dark"><a href="service.php?url=<?php echo $row['url'] ?>" title=""><?php echo $row['title'] ?></a></li>
                                            <?php } ?>
                                    </div>

                                </aside><!-- Sidebar -->
                            </div>
                        </div>
                    </div><!-- Page Wrap -->
                </div>
            </div>
        </section>

        <?php include('include/footer.php') ?>

        <!-- Bottom Bar -->

    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>


</html>