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
                            <h1 class="mb-0">About Us</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php" title="">Home</a></li>
                                <li class="breadcrumb-item active">About Us</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>

         <!-- About Section Start-->
          <?php include('components/aboutSection.php'); ?>
        <!-- About Section End -->

        <!-- why-choose Start -->
        <!-- < ?php include('components/health.php'); ?> -->
        <!-- why-choose End -->


        <!-- why-choose Start -->
        <?php include('components/why-choose.php'); ?>
        <!-- why-choose End -->

        <section style="margin-top: 50px;">
            <div class="w-100 position-relative" style="background-color: #528eb287;">
                <div class="find-thera-wrap position-relative w-100">
                    <div class="row align-items-center mrg">
                        <div class="col-md-12 col-sm-12 col-lg-6">
                            <div class="find-thera-img position-relative"><img class="img-fluid w-100" src="assets/doctor/connect.jpg" alt="Find Therapist Image"></div>
                        </div>
                        <div class="col-md-12 col-sm-12 col-lg-6">
                            <div class="find-thera-cap position-relative">
                                <div class="find-thera-cap-inner">
                                    <h2 class="mb-0 text-color3">Connect for Expert Neuro Care: Contact Dr. Abhinav Agrahari - Transforming Lives, One Call Away.</h2>
                                    <div class="btns-group d-inline-flex flex-wrap align-items-center w-100">
                                        <a class="thm-btn v2 bg-color5 brd-rd5 d-inline-block position-relative overflow-hidden" href="contact.php" title="">CONTACT US NOW</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- Find Therapist Wrap -->
            </div>
        </section>

        <?php include('include/footer.php') ?>

    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>


</html>