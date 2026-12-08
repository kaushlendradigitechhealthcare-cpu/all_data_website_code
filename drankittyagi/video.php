<!DOCTYPE html>
<html lang="zxx">

<?php include('include/head.php'); ?>

<body>


    <!-- End Middle Header Area -->
    <?php include('include/header.php'); ?>

    <!-- Search Modal -->
    <div class="modal fade fade-scale searchmodal" id="searchmodal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <i class='bx bx-x'></i>
                    </button>
                </div>

                <div class="modal-body">
                    <form class="modal-search-form">
                        <input type="search" class="search-field" placeholder="Search...">

                        <button type="submit"><i class='bx bx-search-alt'></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Search Modal -->

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2>Videos</h2>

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
            <h2>Real Stories, Real Results</h2>
            <p>Discover how Dr. Ankit Tyagi has transformed lives through advanced urological care. Watch these success stories and learn about the treatments and outcomes achieved by our dedicated team.</p>
        </div> -->
            <div class="row">
                <?php
                $sql = "SELECT * FROM `videos`";
                $result = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-sm-12 col-md-6 d-flex justify-content-center align-item-center gap-3 mt-2">
                        <iframe width="560" height="300" src="<?php echo $row['link'] ?>" title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    </div>
                <?php } ?>
            </div>
        </div>
        </div>
    </section>
    
    
    
    <!-- End Gallery Area -->

    <!-- Start Footer Area -->
    <?php include('include/footer.php'); ?>
    <!-- End Go Top Area -->

    <!-- Jquery Slim JS -->
    <?php include('include/foot.php'); ?>
</body>

</html>