<!DOCTYPE html>
<html lang="en">

<head>
    <?php
    include('include/connectdb.php');
    
    if (!isset($_GET['url']) || $_GET['url'] == '') {
        header("location: blogs.php");
        exit;
    }
    
    $blog_url = mysqli_real_escape_string($conn, $_GET['url']);
    
    $blog_sql = mysqli_query(
        $conn,
        "SELECT * FROM blogs WHERE blog_url='$blog_url' AND status=1 LIMIT 1"
    );
    
    if (mysqli_num_rows($blog_sql) == 0) {
        echo "<h2>Blog Not Found</h2>";
        exit;
    }
    
    $blog = mysqli_fetch_assoc($blog_sql);
    
    // SEO META
    $meta_title = $blog['meta_title'];
    $meta_desc = $blog['meta_desc'];
    $meta_keyword = $blog['meta_keyword'];
?>

    <?php
    include("include/head.php");
    ?>
</head>

<body>
    <main>
        <?php
        include("include/header.php");
        ?>

        <?php
        include("./include/connectdb.php");
        $url = $_GET['url'];
        $sql = "SELECT * FROM `blogs` where `blog_url` = '$url'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>
        <section>
            <div class="w-100 pt-100 black-layer opc5 pb-80 position-relative">
                <div class="fixed-bg" style="background-image: url(assets/doctor/breadcrumb.jpg);"></div>
                <div class="container">
                    <div class="page-title-wrap text-center w-100">
                        <div class="page-title-inner d-inline-block">
                            <h1 class="mb-0"><?php echo "$row[title]"; ?></h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.php" title="">Home</a></li>
                                <li class="breadcrumb-item"><a href="blogs.php" title="">Blogs Page</a></li>
                                <!--<li class="breadcrumb-item active">< ?php echo "$row[title]"; ?></li>-->
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>
        
        <section>
            <div class="w-100 pt-110 pb-110 position-relative">
                <div class="container">
                    <div class="page-wrap position-relative w-100">
                        <div class="row mrg30">
                            <div class="col-md-12 col-sm-12 col-lg-8">
                                <div class="post-detail blog-detail w-100">
                                    <div class="post-feat-img brd-rd10 position-relative overflow-hidden w-100">
                                        <img class="img-fluid w-100" src="./Uploads/Blogs/<?php echo $row['image'] ?>" alt="Blog Detail Image">
                                    </div>
                                    <p style="margin:0;"><?php echo "$row[description]"; ?></p>
                                </div>
                            </div>
                            <?php
                            include("./include/connectdb.php");

                            $sql = "SELECT * FROM `blogs`";
                            $result = mysqli_query($conn, $sql);
                            ?>

                            <div class="col-md-6 col-sm-8 col-lg-4">
                                <aside class="sidebar w-100">
                                    <div class="widget-box v3 brd-rd10 bg-color6 overflow-hidden w-100">
                                        <h4 class="position-relative tit-shp thm-shp widget-title3">Popular News</h4>
                                        <div class="mini-posts-wrap w-100">
                                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                                <div class="mini-post-box d-flex flex-wrap align-items-center">
                                                    <a class="brd-rd5 overflow-hidden"
                                                        href="blog.php?url=<?php echo $row['blog_url']; ?>">
                                                        <img class="img-fluid"
                                                            src="Uploads/Blogs/<?php echo $row['image']; ?>"
                                                            alt="<?php echo $row['title']; ?>">
                                                    </a>
                                                    <div class="mini-post-info">
                                                        <h5 class="mb-0">
                                                            <a href="blog.php?url=<?php echo $row['blog_url']; ?>">
                                                                <?php echo $row['title']; ?>
                                                            </a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </aside>
                            </div>
                        </div><!-- Page Wrap -->
                    </div>
                </div>
        </section>
        <?php
        include("include/footer.php");
        ?>

    </main><!-- Main Wrapper -->

    <?php include("include/foot.php"); ?>
</body>
</html>