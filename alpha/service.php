<!DOCTYPE html>
<html class="no-js" lang="zxx">
<?php include 'include/head.php'; ?>
<body>
 <?php include 'include/header.php'; ?>
  <main class="vs-main">

    <!-- Breadcrumb Start-->
    <div class="vs-breadcrumb overflow-hidden">
      <div class="vs-breadcrumb__bg">
        <img src="assets/img/updated/breadcrum.png" alt="breadcrumb image">
      </div>
      <div class="container">
        <div class="vs-breadcrumb__content wow animate__fadeInUp" data-wow-delay="0.45s">
          <h1>Our Services</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Services</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Service Part Start -->
    <section class="vs-service service-page z-index-common space space-extra-bottom">
      <div class="container">
        <div class="row align-items-center justify-content-center">
           <?php 
            $sql="SELECT * FROM `services`";
            $result=mysqli_query($con,$sql);
              while($row=mysqli_fetch_assoc($result)){
            ?>
          <div class="col-lg-4 col-md-6">
            
            <div class="vs-service__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
             
              <div class="vs-service__icon">
                <div class="ser_icon"><img src="uploads/service-icons/<?= $row['icon'] ?>" alt="Icon"></div>
                <span class="ser_number"><?= $row['id'] ?></span>
              </div>
              <div class="vs-service__txt">
              <a href="service/<?= $row['url'] ?>">
                  <h2><?= $row['title'] ?></h2>
                </a>
                <p><?= substr($row['meta_desc'],0,100) ?>...</p>
                <a href="service/<?= $row['url'] ?>" class="ser_btn">read more</a>
                 
              </div>
             
            </div>
            
          </div>
          <?php }  ?>
         
        </div>
      </div>
    </section>
    <!-- Service Part End -->


    

  </main>
<?php include 'include/footer.php'; ?>
  <!--********************************
			Back To Top  
	******************************** -->
  <button class="back-to-top" id="backToTop" aria-label="Back to Top">
    <span class="progress-circle">
      <svg viewBox="0 0 100 100">
        <circle class="bg" cx="50" cy="50" r="40"></circle>
        <circle class="progress" cx="50" cy="50" r="40"></circle>
      </svg>
      <span class="progress-percentage" id="progressPercentage">0%</span>
    </span>
  </button>
    <?php include 'include/foot.php'; ?>
</body>

</html>