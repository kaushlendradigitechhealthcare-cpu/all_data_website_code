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
                            <h1 class="mb-0">Videos</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.html" title="">Home</a></li>
                                <li class="breadcrumb-item active">Video</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>

        <style>
            .video-frame {
                position: relative;
                padding-top: 56.25%;
                /* 16:9 ratio */
            }

            .video-frame iframe {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                border-radius: 15px;
            }
        </style>

        <section>
            <div class="w-100 pt-110 pb-110 position-relative">
                <div class="container">
                    <div class="gallery-wrap text-center position-relative w-100">
                        <div class="row mrg10">

                            <?php
                            $sql = "SELECT * FROM `videos` WHERE `status` = '1'";
                            $res = mysqli_query($conn, $sql);

                            while ($row = mysqli_fetch_assoc($res)) {

                                $video_url = $row['video_url'];
                                $video_id = '';

                                // youtu.be link
                                if (strpos($video_url, 'youtu.be/') !== false) {
                                    $video_id = substr(parse_url($video_url, PHP_URL_PATH), 1);
                                }
                                // youtube.com/watch?v=
                                elseif (strpos($video_url, 'watch?v=') !== false) {
                                    parse_str(parse_url($video_url, PHP_URL_QUERY), $vars);
                                    $video_id = $vars['v'];
                                }
                                // already embed
                                elseif (strpos($video_url, 'embed/') !== false) {
                                    $video_id = basename($video_url);
                                }

                                if ($video_id) {
                                    $embed_url = "https://www.youtube.com/embed/" . $video_id;
                                } else {
                                    continue;
                                }
                            ?>
                                <div class="col-md-6 col-sm-6 col-lg-3 mb-4">
                                    <div class="video-frame br-15 overflow-hidden">
                                        <iframe
                                            width="100%"
                                            height="250"
                                            src="<?= htmlspecialchars($embed_url); ?>"
                                            frameborder="0"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen>
                                        </iframe>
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