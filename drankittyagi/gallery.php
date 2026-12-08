<!DOCTYPE html>
<html lang="zxx">

<?php include 'include/head.php'; ?>

<body>


    <!-- End Middle Header Area -->
    <?php include 'include/header.php'; ?>

    <!-- Search Modal -->

    <!-- End Search Modal -->

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2>Gallery</h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Media</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Gallery Area -->
    <section class="gallery-area pt-100 pb-100">
        <div class="container">
            <!-- <div class="section-title">
                <span class="sub-title">
                    <i class="flaticon-hashtag-symbol"></i>
                    Patient Success Stories
                </span>
                <h2>Real Patient Cases & Transformations by Dr. Ankit Tyagi</h2>
                <p>At Dr. Ankit Tyagi's clinic, we take pride in providing exceptional urological care. Our patient's
                    well-being is our top priority, and we are proud to share their success stories of healing and
                    recovery.</p>
            </div> -->

            <div class="row">
                <?php
            $sql = "SELECT * FROM `gallery` WHERE `status` = '1'  ";
            $result = mysqli_query($con, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="single-gallery">
                        <img src="Uploads/gallery/<?php echo $row['image']; ?>" alt="Patient Success Story">
                        <div class="content">
                            <div class="icon">
                                <a href="Uploads/gallery/<?php echo $row['image']; ?>"><i
                                        class="flaticon-right-arrow"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>

            </div>
        </div>
    </section>

    <!-- End Gallery Area -->

    <!-- Start Footer Area -->
    <?php include 'include/footer.php'; ?>
    <!-- End Go Top Area -->

    <!-- Jquery Slim JS -->
    <?php include 'include/foot.php'; ?>
</body>

</html>
