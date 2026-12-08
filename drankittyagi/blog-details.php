<!DOCTYPE html>
<html lang="zxx">
<?php include 'include/head.php'; ?>

<body>

    <!-- Start Top Header Area -->
    <?php include 'include/header.php'; ?>
    <?php
    if (isset($_GET['blog_url'])) {
        $blog_url = $_GET['blog_url'];
        $sql = "SELECT * from `blogs` where `status` = '1' AND `blog_url` = '$blog_url'";
        $result = mysqli_query($con, $sql);
        $row = mysqli_fetch_assoc($result);
    }
    ?>

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2><?php echo $row['title']; ?></h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Blog Details</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Blog Details Area -->
    <section class="blog-details-area ptb-100" style="background-color: #12baff1a;">
        <div class="container">
            <div class="row">

                <div class="col-lg-8 col-md-12">
                    <div class="blog-details-desc">
                        <div class="article-image">
                            <img src="Uploads/blogs/<?php echo $row['image']; ?>" width="100%" alt="image">
                        </div>

                        <div class="article-content">
                            <div class="entry-meta">
                                <ul>

                                    <li>
                                        <span>Posted By:</span>
                                        <a href="#">Dr. Ankit Tyagi</a>
                                    </li>
                                </ul>
                            </div>
                            <h3><?php echo $row['title']; ?></h3>
                            <?php echo $row['description']; ?>
                            <!-- <div class="blog-content">
                                <div>
                                </div>
                            </div> -->

                        </div>

                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <aside class="widget-area">
                        <div class="widget widget_grin_posts_thumb">
                            <h3 class="widget-title">Recent Blogs</h3>
                            <?php
                            $sql = "SELECT * FROM `blogs` WHERE `status` = '1' ORDER BY `id` DESC ";
                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <article class="item">
                                    <a href="blog-details.php?blog_url=<?php echo $row['blog_url']; ?>" class="thumb">
                                        <span class=" cover bg1" role="img">
                                            <img src="Uploads/blogs/<?php echo $row['image']; ?>" alt="image"></span>
                                    </a>
                                    <div class="info">
                                        <span></span>
                                        <h4 class="title usmall">
                                            <a
                                                href="blog-details.php?blog_url=<?php echo $row['blog_url']; ?>"><?php echo $row['title']; ?></a>
                                        </h4>
                                    </div>
                                </article>
                            <?php } ?>
                        </div>

                        <div class="widget widget_instagram">
                            <h3 class="widget-title">Instagram Posts</h3>
                            <ul style="justify-content: center;">
                                <!-- <blockquote class="instagram-media"
                                    data-instgrm-permalink="https://www.instagram.com/drankittyagiurologist"
                                    data-instgrm-version="12"
                                    style="background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin:1px; max-width:540px; min-width:326px; padding:0; width:99.375%;">
                                    <div style="padding:16px;">
                                        <a id="main_link" href="https://www.instagram.com/drankittyagiurologist"
                                            style="background:#FFFFFF; line-height:0; padding:0; text-align:center; text-decoration:none; width:100%;"
                                            target="_blank">
                                            <div style="display: flex; flex-direction: row; align-items: center;">
                                                <div
                                                    style="background-color: #F4F4F4; border-radius: 50%; height: 40px; margin-right: 14px; width: 40px;">
                                                </div>
                                                <div
                                                    style="display: flex; flex-direction: column; justify-content: center;">
                                                    <div
                                                        style="background-color: #F4F4F4; border-radius: 4px; height: 14px; margin-bottom: 6px; width: 100px;">
                                                    </div>
                                                    <div
                                                        style="background-color: #F4F4F4; border-radius: 4px; height: 14px; width: 60px;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div style="padding: 19% 0;"></div>
                                            <div
                                                style="display: block; height: 50px; margin: 0 auto 12px; width: 50px;">
                                                <svg width="50px" height="50px" viewBox="0 0 60 60"
                                                    xmlns="https://www.w3.org/2000/svg">
                                                    <g fill="none" fill-rule="evenodd">
                                                        <g transform="translate(-511.000000, -20.000000)"
                                                            fill="#000000">
                                                            <g>
                                                                <path d="..."></path> <!-- Truncated for simplicity 
                                                            </g>
                                                        </g>
                                                    </g>
                                                </svg>
                                            </div>
                                            <div
                                                style="padding-top: 8px; text-align: center; color:#3897f0; font-family:Arial, sans-serif; font-size:14px; font-weight:550;">
                                                View this post on Instagram
                                            </div>
                                            <p
                                                style="color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; margin:8px 0 0; text-align:center;">
                                                <a href="https://www.instagram.com/drankittyagiurologist"
                                                    target="_blank" style="color:#c9c8cd; text-decoration:none;">Shared
                                                    post</a>
                                                on <time>Time</time>
                                            </p>
                                        </a>
                                    </div>
                                </blockquote> -->
                                <iframe class="instagram-media instagram-media-rendered" id="instagram-embed-0" src="https://www.instagram.com/drankittyagiurologist/embed/?cr=1&amp;v=12&amp;wp=652&amp;rd=http%3A%2F%2Flocalhost&amp;rp=%2Fankittyagi%2Fblog-details.php%3Fblog_url%3Ditind-therapy-prostate-care-without-surgery#%7B%22ci%22%3A0%2C%22os%22%3A3636.2000000001863%2C%22ls%22%3A220.90000000037253%2C%22le%22%3A3619.2000000001863%7D" allowtransparency="true" allowfullscreen="true" frameborder="0" height="396" data-instgrm-payload-id="instagram-media-payload-0" scrolling="no"></iframe>
                                <script async src="https://www.instagram.com/embed.js"></script>

                            </ul>
                        </div>
                        
                        <div class="widget widget_instagram">
                            <h3 class="widget-title">Gallery</h3>
                            <ul>
                                <?php
                                $sql = "SELECT * FROM `gallery` WHERE `status` = '1'  ";
                                $result = mysqli_query($con, $sql);
                                while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                    <li>
                                        <div class="box">
                                            <img src="Uploads/gallery/<?php echo $row['image']; ?>" alt="image">
                                            <i class="bx bxl-instagram"></i>
                                            <a href="Uploads/gallery/<?php echo $row['image']; ?>" target="_blank"
                                                class="link-btn"></a>
                                        </div>
                                    </li>
                                <?php  } ?>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- End Blog Details Area -->

    <!-- Start Footer Area -->
    <?php include 'include/footer.php'; ?>

    <!-- Jquery Slim JS -->
    <?php include 'include/foot.php'; ?>
</body>

</html>