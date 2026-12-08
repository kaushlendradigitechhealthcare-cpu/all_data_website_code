<?php
$pageTitle = 'Kidney Health Videos | NephroCare';
$pageDesc  = 'Watch kidney health videos and patient education from nephrologist Dr. Akash Jain at NephroCare.';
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
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Video gallery</h1>
                        <nav class="wow fadeInUp" >
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Video Gallery</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Video Gallery Start -->
    <div class="page-video-gallery">
        <div class="container">
            <div class="row" id="video-gallery-row">
                <div class="col-12"><p style="text-align:center;padding:40px 0;">Loading videos...</p></div>
            </div>
        </div>
    </div>
    <!-- Page Video Gallery End -->
<?php include __DIR__ . '/includes/footer.php'; ?>
<?php
$extraScripts = '<script src="js/dynamic-videos.js?v=20260924c"></script>
';
include __DIR__ . '/includes/foot.php';
?>
