<?php
$pageTitle = 'Patient Reviews & Testimonials | NephroCare';
$pageDesc  = 'See what patients say about their kidney care experience at NephroCare with Dr. Akash Jain.';
include __DIR__ . '/includes/head.php';
include __DIR__ . '/includes/header.php';
?>

    <!-- Page Header Start -->
    <div class="page-header dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Our testimonials</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Testimonials Start -->
    <div class="page-testimonials">
        <div class="container">
            <div class="row" id="testimonials-cards-row" data-static="true">
            </div>
        </div>
    </div>
    <!-- Page Testimonials End -->

   
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '<script src="js/dynamic-testimonials.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>
