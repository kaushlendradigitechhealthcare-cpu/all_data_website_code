<?php include('include/head.php'); ?>
<body>
    <div class="boxed_wrapper ltr">
        <?php include('include/header.php'); ?>

        <?php
        $url = $_GET['url'];
        include('include/connection.php');
        $sql = "SELECT * FROM services where url='$url' ";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>


        <!-- page-title -->
        <section class="page-title p_relative centred">
            <div class="bg-layer" style="background-image: url(assets/images/updated/breadcrumb.png);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h1><?= $row['title'] ?></h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>Services Details</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- page-title end -->
<style>
@media only screen and (max-width: 991px) {
    .service-details .sidebar-side {
        display: none !important;
    }
}

    
/* Desktop layout */
@media only screen and (min-width: 992px) {

    .service-details .row {
        align-items: flex-start;
    }

    /* Left sidebar stays static */
    .service-details .sidebar-side {
        position: sticky;
        top: 100px;
        align-self: flex-start;
        height: fit-content;
    }

    /* Right content scrolls independently */
    .service-details .content-side {
        height: calc(100vh - 140px);
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 15px;
        overscroll-behavior: contain;
    }

    /* Right-side scrollbar */
    .service-details .content-side::-webkit-scrollbar {
        width: 6px;
    }

    .service-details .content-side::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .service-details .content-side::-webkit-scrollbar-thumb {
        background: #1254BC;
        border-radius: 10px;
    }

    .service-details .content-side::-webkit-scrollbar-thumb:hover {
        background: #0CADC8;
    }
}

/* Tablet and mobile */
@media only screen and (max-width: 991px) {

    .service-details .sidebar-side {
        display: none !important;
    }

    .service-details .content-side {
        height: auto;
        overflow: visible;
        padding-right: 15px;
    }
}
</style>



        <!-- service-details -->
        <section class="service-details pt_120 pb_110">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="default-sidebar service-sidebar mr_15">
                            <div class="sidebar-widget category-widget">
                                <div class="widget-title">
                                    <h3>Services</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="category-list clearfix">
                                         <?php 
                                          include('include/connection.php');
                                    $qry= "SELECT * FROM services WHERE `status`= 1 LIMIT 6";
                                     $res = mysqli_query($conn, $qry);
                                                    while ($row2 = mysqli_fetch_assoc($res)) {
                                                    ?>
                                        <li><a href="service-details.php?url=<?= $row2['url']; ?>"><?php echo $row2['title']; ?></a></li>
                                       <?php } ?>
                                    </ul>
                                </div>
                            </div>
                         
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="service-details-content">
                            <div class="content-one mb_60">
                                <figure class="image-box mb_40"><img src="uploads/service/<?= $row['image'] ?>" alt=""></figure>
                                <div class="text-box">
                                    <h2><?= $row['title'] ?></h2>
                                    <p><?= $row['short_description'] ?></p>
                                    <p><?= $row['description'] ?></p>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- service-details end -->
        <?php include('include/footer.php'); ?>


    </div>
 <?php include('include/foot.php'); ?>

</body>
</html>