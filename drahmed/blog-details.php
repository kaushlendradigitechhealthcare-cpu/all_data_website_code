
<?php
include('include/head.php');
?>

<body>
<div class="boxed_wrapper ltr">

    <?php include('include/header.php'); ?>

    <?php
    include('include/connection.php');

    $url = $_GET['url'] ?? '';

    $sql = "SELECT * FROM blogs WHERE blog_url = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $url);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    ?>

    <style>
    /* BLOG DETAILS PAGE */
    .custom-blog-section {
        padding: 70px 0;
    }

    .custom-blog-section .row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
    }

    .custom-blog-section .sidebar-side,
    .custom-blog-section .content-side {
        min-width: 0;
    }

    /* BLOG CONTENT */
    .custom-blog-details {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        display: block;
        background: #ffffff;
    }

    .custom-blog-details .blog-image {
        width: 100%;
        margin: 0 0 30px;
        overflow: hidden;
        border-radius: 12px;
    }

    .custom-blog-details .blog-image img {
        display: block;
        width: 100%;
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        object-fit: cover;
    }

    .custom-blog-details .blog-content {
        width: 100%;
        max-width: 100%;
        padding: 0;
    }

    .custom-blog-details .blog-title {
        font-size: 34px;
        line-height: 1.3;
        font-weight: 700;
        color: #101d3a;
        margin-bottom: 22px;
        overflow-wrap: break-word;
    }

    .custom-blog-details .blog-short-description {
        font-size: 16px;
        line-height: 1.9;
        color: #555555;
        margin-bottom: 25px;
    }

    .custom-blog-details .blog-description {
        width: 100%;
        max-width: 100%;
        font-size: 16px;
        line-height: 1.9;
        color: #444444;
        overflow-wrap: break-word;
    }

    .custom-blog-details .blog-description p {
        margin-bottom: 18px;
    }

    .custom-blog-details .blog-description h2 {
        font-size: 27px;
        line-height: 1.4;
        font-weight: 700;
        color: #101d3a;
        margin: 30px 0 15px;
    }

    .custom-blog-details .blog-description h3 {
        font-size: 23px;
        line-height: 1.4;
        font-weight: 600;
        color: #101d3a;
        margin: 25px 0 12px;
    }

    .custom-blog-details .blog-description ul,
    .custom-blog-details .blog-description ol {
        padding-left: 25px;
        margin-bottom: 20px;
    }

    .custom-blog-details .blog-description li {
        margin-bottom: 10px;
        list-style: inherit;
    }

    .custom-blog-details .blog-description img {
        max-width: 100%;
        height: auto;
    }

    .custom-blog-details .blog-description table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-blog-details .blog-description th,
    .custom-blog-details .blog-description td {
        border: 1px solid #dddddd;
        padding: 12px;
    }

    /* DOCTOR QUOTE */
    .custom-blog-details .doctor-quote {
        background: #f4f7fb;
        border-left: 4px solid #1254bc;
        padding: 28px;
        margin: 30px 0;
        border-radius: 8px;
    }

    .custom-blog-details .doctor-quote p {
        font-size: 17px;
        line-height: 1.8;
        margin-bottom: 15px;
        color: #333333;
    }

    .custom-blog-details .doctor-quote h4 {
        font-size: 20px;
        font-weight: 700;
        color: #101d3a;
        margin-bottom: 5px;
    }

    .custom-blog-details .doctor-quote .designation {
        font-size: 14px;
        color: #666666;
    }

    /* SIDEBAR */
    .custom-blog-section .blog-sidebar {
        width: 100%;
        max-width: 100%;
    }

    .custom-blog-section .post-widget .post {
        display: flow-root;
        margin-bottom: 20px;
    }

    .custom-blog-section .post-widget .post-thumb {
        float: left;
        width: 85px;
        margin: 0 15px 8px 0;
    }

    .custom-blog-section .post-widget .post-thumb img {
        width: 85px;
        height: 75px;
        object-fit: cover;
        border-radius: 6px;
    }

    /* DESKTOP: STATIC LEFT + SCROLLABLE RIGHT */
    @media only screen and (min-width: 992px) {

        .custom-blog-section .auto-container > .row {
            display: flex;
            align-items: flex-start;
        }

        /* Left sidebar remains static */
        .custom-blog-section .sidebar-side {
            position: sticky !important;
            top: 100px;
            align-self: flex-start;
            height: auto;
        }

        /* Right blog content scrolls */
        .custom-blog-section .content-side {
            height: 70vh !important;
            max-height: 700px;
            overflow-y: scroll !important;
            overflow-x: hidden !important;
            padding-right: 20px;
            scrollbar-width: thin;
            scrollbar-color: #1254BC #f1f1f1;
            overscroll-behavior-y: contain;
        }

        /* Chrome, Edge, Safari scrollbar */
        .custom-blog-section .content-side::-webkit-scrollbar {
            width: 7px;
        }

        .custom-blog-section .content-side::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .custom-blog-section .content-side::-webkit-scrollbar-thumb {
            background: #1254BC;
            border-radius: 10px;
        }

        .custom-blog-section .content-side::-webkit-scrollbar-thumb:hover {
            background: #0CADC8;
        }
    }

    /* TABLET AND MOBILE */
    @media only screen and (max-width: 991px) {

        .custom-blog-section {
            padding: 45px 0;
        }

        .custom-blog-section .sidebar-side {
            display: none !important;
        }

        .custom-blog-section .content-side {
            height: auto !important;
            max-height: none !important;
            overflow: visible !important;
            padding-right: 15px;
        }

        .custom-blog-details .blog-title {
            font-size: 28px;
        }
    }

    @media only screen and (max-width: 767px) {

        .custom-blog-section {
            padding: 30px 0;
        }

        .custom-blog-details .blog-title {
            font-size: 24px;
        }

        .custom-blog-details .blog-description h2 {
            font-size: 22px;
        }

        .custom-blog-details .blog-description h3 {
            font-size: 20px;
        }

        .custom-blog-details .blog-image {
            margin-bottom: 20px;
        }

        .custom-blog-details .doctor-quote {
            padding: 20px;
        }
    }
    </style>

    <!-- BLOG SECTION -->
    <section class="sidebar-page-container custom-blog-section">

        <div class="auto-container">
            <div class="row clearfix">

                <!-- LEFT STATIC SIDEBAR -->
                <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">

                    <div class="blog-sidebar default-sidebar mr_10">

                        

                        <!-- LATEST POSTS -->
                        <div class="sidebar-widget post-widget">

                            <div class="widget-title">
                                <h3>Latest Post</h3>
                            </div>

                            <div class="widget-content post-inner">

                                <?php
                                $qry = "SELECT * FROM blogs
                                        WHERE status = 1
                                        LIMIT 5";

                                $res = mysqli_query($conn, $qry);

                                while ($row3 = mysqli_fetch_assoc($res)) {
                                ?>

                                <div class="post">

                                    <figure class="post-thumb">
                                        <a href="blog-details.php?url=<?= urlencode($row3['blog_url']); ?>">

                                            <img
                                                src="uploads/blogs/<?= htmlspecialchars($row3['image']); ?>"
                                                alt="<?= htmlspecialchars($row3['title']); ?>">

                                        </a>
                                    </figure>

                                    <h6>
                                        <a href="blog-details.php?url=<?= urlencode($row3['blog_url']); ?>">
                                            <?= htmlspecialchars($row3['title']); ?>
                                        </a>
                                    </h6>

                                </div>

                                <?php } ?>

                            </div>
                        </div>

                       

                    </div>
                </div>
                <!-- LEFT SIDEBAR END -->

                <!-- RIGHT SCROLLABLE BLOG CONTENT -->
                <div class="col-lg-8 col-md-12 col-sm-12 content-side">

                    <?php if ($row) { ?>

                    <article class="custom-blog-details">

                        <!-- BLOG IMAGE -->
                        <figure class="blog-image">

                            <img
                                src="uploads/blogs/<?= htmlspecialchars($row['image']); ?>"
                                alt="<?= htmlspecialchars($row['title']); ?>">

                        </figure>

                        <!-- BLOG CONTENT -->
                        <div class="blog-content">

                            <h2 class="blog-title">
                                <?= htmlspecialchars($row['title']); ?>
                            </h2>

                            <!-- SHORT DESCRIPTION -->
                            <div class="blog-short-description">

                                <?= nl2br(htmlspecialchars($row['short_description'] ?? '')); ?>

                            </div>

                            <!-- DOCTOR QUOTE -->
                            <div class="doctor-quote">

                                <p>
                                    “Committed to advancing urological care
                                    through clinical expertise, innovative
                                    treatments, and compassionate patient care.”
                                </p>

                                <h4>Dr Ahmed Kamaal</h4>

                                <span class="designation">
                                    MBBS, MS, DNB UROLOGY
                                </span>

                            </div>

                            <!-- DYNAMIC BLOG DESCRIPTION -->
                            <div class="blog-description">

                                <?php
                                // Render only trusted or sanitized HTML
                                echo $row['description'] ?? '';
                                ?>

                            </div>

                        </div>

                    </article>

                    <?php } else { ?>

                    <div class="custom-blog-details">
                        <h2>Blog Not Found</h2>
                        <p>The requested blog could not be found.</p>
                    </div>

                    <?php } ?>

                </div>
                <!-- RIGHT BLOG CONTENT END -->

            </div>
        </div>

    </section>
    <!-- BLOG SECTION END -->

    <?php include('include/footer.php'); ?>

</div>

<?php include('include/foot.php'); ?>

</body>
</html>
