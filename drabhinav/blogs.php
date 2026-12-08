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
                            <h1 class="mb-0">News & Updates</h1>
                            <ol class="breadcrumb mb-0 justify-content-center">
                                <li class="breadcrumb-item"><a href="index.html" title="">Home</a></li>
                                <li class="breadcrumb-item active">News & Updates</li>
                            </ol>
                        </div>
                    </div><!-- Page Title Wrap -->
                </div>
            </div>
        </section>
        <section>
            <div class="w-100 pt-50 pb-110 position-relative">
                <div class="container">
                    <div class="news-wrap position-relative w-100">
                        <div class="row mrg30">
                            <?php
                            include("./include/connectdb.php");

                            $sql = "SELECT * FROM `blogs` ORDER BY `id` DESC";
                            $result = mysqli_query($conn, $sql);

                            while ($row = mysqli_fetch_assoc($result)) {

                            ?>
                                <div class="col-md-6 col-sm-6 col-lg-4 d-flex">
                                    <div class="news-box w-100 d-flex"
                                        data-url="blog.php?url=<?= $row['blog_url'] ?>">

                                        <div class="news-box-inner brd-rd10 position-relative w-100 d-flex flex-column">

                                            <img class="w-100 brd-rd5 blog-img"
                                                src="Uploads/Blogs/<?= $row['image'] ?>"
                                                alt="Author Image">

                                            <h3 class="mb-2 mt-2">
                                                <a href="blog.php?url=<?= $row['blog_url'] ?>">
                                                    <?= substr($row['title'], 0, 55) ?>...
                                                </a>
                                            </h3>

                                            <p class="mb-0 text-dark">
                                                <?= substr($row['short_description'], 0, 60) ?>...
                                            </p>

                                        </div>
                                    </div>
                                </div>


                            <?php } ?>
                        </div>
                    </div>
        </section>

        <?php include('include/footer.php') ?>

    </main><!-- Main Wrapper -->

    <?php include('include/foot.php') ?>
</body>
<script>
    document.querySelectorAll('.news-box').forEach(card => {
        card.addEventListener('click', function(e) {

            // prevent double redirect when clicking the title link
            if (e.target.closest('a')) return;

            window.location.href = this.dataset.url;
        });
    });
</script>


</html>