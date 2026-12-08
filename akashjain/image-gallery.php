<?php
$pageTitle = 'Clinic Photo Gallery | NephroCare';
$pageDesc  = 'Browse photos of the NephroCare clinic, facilities and team.';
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
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Image gallery</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Image Gallery</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Photo Gallery Start -->
    <div class="page-gallery">
        <div class="container">
            <!-- gallery section start -->
            <div class="row gallery-items page-gallery-box" id="gallery-items-row">
                <div class="col-12"><p style="text-align:center;padding:40px 0;">Loading gallery...</p></div>
            </div>
        </div>
    </div>
    <!-- Photo Gallery End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '<script src="js/dynamic-gallery.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>
