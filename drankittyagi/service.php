<!DOCTYPE html>
<html lang="zxx">

<?php include('include/head.php');?>

<body>

    <!-- Start Preloader Area -->
    <?php include('include/header.php');?>

    <!-- Start Page Banner -->
    <div class="page-banner-area">
        <div class="container">
            <div class="page-banner-content">
                <h2>Services</h2>

                <ul class="pages-list">
                    <li><a href="index.php">Home</a></li>
                    <li>Services</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- End Page Banner -->

    <!-- Start Services Area -->
    <section class="services-area pt-100 pb-70">
        <div class="container">
            <div class="section-title">
                <span class="sub-title">
                    <i class="flaticon-hashtag-symbol"></i>
                    Our Best  Services
                </span>
                <h2>Enjoy Specialized Care Through Precision, Artistry, and Experience</h2>
               
            </div>

            <div class="row">
                <?php 
                $sql= "SELECT * FROM `services`";
                $result = mysqli_query($con ,$sql); 
                while($row = mysqli_fetch_assoc($result)){
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="single-services">
                        <div class="services-image">
                            <a href="service-details.php?url=<?php echo $row['url']?>"><img src="Uploads/services/<?php echo $row['image'] ?>"
                                    alt="image"></a>

                           
                        </div>

                        <div class="services-content">
                            <h3>
                                <a href="service-details.php?url=<?php echo $row['url']?>"><?php echo $row['title'] ?></a>
                            </h3>
                            <p style="
                          overflow: hidden;
                          display: -webkit-box;
                          -webkit-line-clamp: 3;
                          line-clamp: 3;
                          -webkit-box-orient: vertical;"><?php echo $row['short_description'] ?></p>
                        </div>
                    </div>
                </div>
                <?php }?>
              
            </div>
        </div>
    </section>
    <!-- End Services Area -->

    <!-- Start Footer Area -->
    <?php include('include/footer.php');?>
    <!-- End Go Top Area -->

    <!-- Jquery Slim JS -->
    <?php include('include/foot.php');?>
</body>

</html>