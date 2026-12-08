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
                            <h1 class="mb-0">Neurology Services</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php" title="">Home</a></li>
                                <li class="breadcrumb-item active">Neurology Services</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>
        <section>
            <div class="w-100 pt-90 pb-110 position-relative" style="background: linear-gradient(45deg, #01ccff7a, #7eb6e145);">
                <div class="container">
                    <div class="serv-wrap2 position-relative w-100">
                        <div class="row mrg30">
                            <?php
                            include("include/connectdb.php");

                            $sql = "SELECT * FROM `services`";
                            $result = mysqli_query($conn, $sql);

                            while ($row = mysqli_fetch_assoc($result)) {

                            ?>

                                <div class="col-md-6 col-sm-6 col-lg-4">
                                    <div class="serv-box2 position-relative w-100" style="border: 1.5px solid var(--color5); border-radius: 10px;">




                                        <div class="serv-img2 brd-rd10 position-relative overflow-hidden w-100">
                                            <img class="img-fluid w-100" src="./Uploads/Services/<?php echo $row['image'] ?>" alt="Services Image 1">
                                            <a class="position-absolute" href="service.php?url=<?php echo $row['url'] ?>" title="./Uploads/Services/<?php echo $row['image'] ?>"><i class="flaticon-plus"></i></a>
                                        </div>
                                        <div class="serv-info2 position-absolute">
                                            <h3 class="mb-0"><a href="service.php?url=<?php echo $row['url'] ?>" title=""><?php echo $row['title'] ?></a></h3>
                                        </div>





                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div><!-- Services Wrap 2 -->

            </div>
            </div>
        </section>
        
        <!--<section>-->
        <!--    <div class="w-100 pt-110 blue-layer3 opc9 pb-110 position-relative">-->
        <!--        <div class="fixed-bg back-blend-lighten bg-color16" style="background-image: url(assets/images/parallax-bg7.jpg);"></div>-->
        <!--        <div class="container">-->
        <!--            <div class="sec-title v2 text-center w-100">-->
        <!--                <div class="sec-title-inner d-inline-block">-->
        <!--                    <h2 class="mb-0">Thing in Psychology Treatment</h2>-->
        <!--                    <p class="mb-0 position-relative sub-shap v2 scndry-shp d-inline-block">Praising pain was born give you a complete.</p>-->
        <!--                </div>-->
        <!--            </div><!-- Sec Title -->
        <!--            <div class="serv-wrap3 text-center position-relative w-100">-->
        <!--                <div class="row mrg justify-content-center">-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-schizophrenia scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Troubling Emotions</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-individual scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Individual Counselling</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-baby-boy scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Child Counselling</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-puzzle scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Personality Disorders</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-group scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Group Counselling</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                    <div class="col-md-4 col-sm-6 col-lg-3">-->
        <!--                        <div class="serv-box3 v2 d-flex flex-wrap align-items-center justify-content-center position-relative overflow-hidden text-center w-100">-->
        <!--                            <div class="serv-info3 d-inline-block">-->
        <!--                                <i class="flaticon-women scndry-clr d-inline-block"></i>-->
        <!--                                <h3 class="mb-0"><a href="service-detail.html" title="">Couple Counselling</a></h3>-->
        <!--                            </div>-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div><!-- Services Wrap 3 -->
        <!--            <div class="view-more mt-70 d-inline-block text-center w-100">-->
        <!--                <p class="mb-0">Want to search any other treatment? Explore <a class="simple-link scndry-clr d-inline-block" href="services.html" title="">More Treatments</a> section.</p>-->
        <!--            </div><!-- View More -->
        <!--        </div>-->
        <!--    </div>-->
        <!--</section>-->
        
        
        
        <?php include('include/footer.php') ?>
       
    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>
</html>