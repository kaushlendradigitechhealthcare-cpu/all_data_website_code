<!DOCTYPE html>
<html lang="en">

<head>
    <?php include('include/head.php') ?>
</head>

<body>
    <main>
        <?php include('include/header.php') ?>
        <section>
            <div class="w-100 pt-100 black-layer opc5 pb-80 position-relative">
                <div class="fixed-bg" style="background-image: url(assets/doctor/breadcrumb.jpg);"></div>
                <div class="container">
                    <div class="page-title-wrap text-center w-100">
                        <div class="page-title-inner d-inline-block">
                            <h1 class="mb-0">Gallery</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php" title="">Home</a></li>
                                <li class="breadcrumb-item active">Gallery</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>
        <section>
            <div class="w-100 pt-110 pb-110 position-relative">
                <div class="container">
                    <div class="gallery-wrap text-center position-relative w-100">
                        <div class="row mrg10">
                            <?php
                            $sql = "SELECT * FROM `gallery` WHERE `status` = '1'";
                            $res = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($res)) {
                            ?>
                                <div class="col-md-6 col-sm-6 col-lg-3">
                                    <a class="d-inline-block" href="Uploads/Gallery/<?php echo $row['image'] ?>" data-fancybox="gallery" title="">
                                        <div class="gallery-box brd-rd10 position-relative overflow-hidden w-100">
                                            <img class="img-fluid w-100" src="Uploads/Gallery/<?php echo $row['image'] ?>" alt="<?php echo $row['image_alt_tag'] ?>">
                                            <div class="gallery-info position-absolute">

                                                <i class="flaticon-plus"></i>
                                            </div>
                                    </a>
                                </div>
                        </div>
                    <?php } ?>
                    </div>
                </div>

            </div>
            </div>
        </section>

        <?php include('include/footer.php') ?>

    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>

</html>