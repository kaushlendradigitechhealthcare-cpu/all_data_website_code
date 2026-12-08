<!DOCTYPE html>
<html lang="en">

<?php include 'layouts/head.php'; ?>

<body>
<script>
    document.addEventListener("DOMContentLoaded", function () {

    const modal = document.getElementById("galleryModal");
    const modalImg = document.getElementById("galleryImage");
    const closeBtn = document.querySelector(".gallery-close");

    document.querySelectorAll(".gallery-open").forEach(item => {

        item.addEventListener("click", function(e){

            e.preventDefault();

            modal.style.display = "flex";
            modalImg.src = this.dataset.image;

            document.body.style.overflow = "hidden";
        });

    });

    closeBtn.addEventListener("click", function(){

        modal.style.display = "none";
        modalImg.src = "";
        document.body.style.overflow = "";

    });

    modal.addEventListener("click", function(e){

        if(e.target === modal){

            modal.style.display = "none";
            modalImg.src = "";
            document.body.style.overflow = "";

        }

    });

    document.addEventListener("keydown", function(e){

        if(e.key === "Escape"){

            modal.style.display = "none";
            modalImg.src = "";
            document.body.style.overflow = "";

        }

    });

});
</script>


    <!-- start page-wrapper -->
    <div class="page-wrapper">

        <?php include 'layouts/header.php'; ?>
        <!-- start wpo-page-title -->
        <section class="wpo-page-title">
            <div class="container">
                <div class="row">
                    <div class="col col-xs-12">
                        <div class="wpo-breadcumb-wrap">
                            <h2>Memorable Moments</h2>
                             <div class="breadcrumb-nav">
                                   <a href="index.php">Home</a>
                                    <span>•</span>
                               <span>Gallery</span>
                                 </div>
                        </div>
                    </div>
                </div> <!-- end row -->
            </div> <!-- end container -->
        </section>
        <!-- end page-title -->
        <!-- start wpo-portfolio-section -->
        <section class="wpo-portfolio-section-s4 pt-120 pb-0 section-padding">
            <div class="container">

                <div class="wpo-section-title">
                    <h4>Amazing Work</h4>
                    <h2>FEATURED REAL WEDDINGS</h2>
                </div>

                <div class="sortable-gallery">
                    <div class="gallery-filters"></div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="portfolio-grids gallery-container clearfix">

                                <?php
                                include('include/connect.php');

                                $sql = "SELECT * FROM gallery ORDER BY id DESC";
                                $result = mysqli_query($con, $sql);

                                if (mysqli_num_rows($result) > 0) {

                                    while ($row = mysqli_fetch_assoc($result)) {
                                ?>

                                        <div class="grid">
                                            <div class="img-holder">

                                                <img src="uploads/gallery/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">

                                                <div class="portfolio-content">
                                                    <h4>
                                                        <a href="javascript:void(0);"
                                                            class="gallery-open"
                                                            data-image="uploads/gallery/<?php echo $row['image']; ?>">
                                                            <?php echo htmlspecialchars($row['title']); ?>
                                                        </a>
                                                    </h4>

                                                
                                        </span>

                                                </div>

                                            </div>
                                        </div>

                                <?php
                                    }
                                } else {
                                    echo "<h3>No Gallery Found</h3>";
                                }
                                ?>

                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- end wpo-portfolio-section -->
        <!-- start wpo-partners-section -->
       
        <!-- end wpo-partners-section-->

        <?php include('layouts/footer.php'); ?>

      
    </div>
    <!-- end of page-wrapper -->

    <!-- All JavaScript files
    ================================================== -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Plugins for this template -->
    <script src="assets/js/modernizr.custom.js"></script>
    <script src="assets/js/jquery.dlmenu.js"></script>
    <script src="assets/js/jquery-plugin-collection.js"></script>
    <!-- Custom script for this template -->
    <script src="assets/js/script.js"></script>

    <div id="galleryModal" class="gallery-modal">
    <span class="gallery-close">&times;</span>

    <img id="galleryImage" src="" alt="">
</div>
</body>
</html>