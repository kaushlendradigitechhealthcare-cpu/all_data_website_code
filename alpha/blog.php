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
          <h1>Blog</h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Blog</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Blog Part Start -->
    <section class=" z-index-common space">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <div class="vs-blog__blogGridPage">
               <?php 
            $sql="SELECT * FROM `blogs`";
            $result=mysqli_query($con,$sql);
              while($row=mysqli_fetch_assoc($result)){
            ?>
              <div class="vs-blog__wrap wow animate__fadeInUp" data-wow-delay="0.2s">
                <div class="blog_img">
                  <a href="blog/<?= $row['blog_url'] ?>"><img src="uploads/blogs/<?= $row['image'] ?>"
                      loading="lazy"></a>
                 
                </div>
                <div class="blog_content">
                  
                  <div class="blog-txt">
                   <a href="blog/<?= $row['blog_url'] ?>">
                      <h2><?= $row['title'] ?></h2>
                    </a>
                    <div class="blog-btn">
                      <a class="readMore" href="blog/<?= $row['blog_url'] ?>">read more</a>
                      
                    </div>
                  </div>
                </div>
              </div>
           <?php }  ?>
            </div>

          
          </div>

          <div class="col-lg-4">
           
            <div class="widget service-widget">
              <h3 class="wp-block-heading">Our Services</h3>
              <nav class="services-nav wow animate__fadeInUp" data-wow-delay="0.5s">
                 <?php 
            $sql="SELECT * FROM `services`";
            $result=mysqli_query($con,$sql);
              while($row=mysqli_fetch_assoc($result)){
            ?>
               <a href="service/<?= $row['url'] ?>">
                  <i class="fa-solid fa-angles-right"></i> <?= $row['title'] ?>
                </a>
               
                </a>
                <?php }  ?>
              </nav>
            </div>
            <div class="widget latestNews-widget">
              <h3 class="wp-block-heading">latest News</h3>
              <div class="latestNews-wrap wow animate__fadeInUp" data-wow-delay="0.5s">
                 <?php 
            $sql="SELECT * FROM `blogs`";
            $result=mysqli_query($con,$sql);
              while($row=mysqli_fetch_assoc($result)){
            ?>
                <div class="latestNews">
                  
                  <div class="media-img">
                   <a href="blog/<?= $row['blog_url'] ?>">
                      <img src="uploads/blogs/<?= $row['image'] ?>" alt="latest Post Image">
                    </a>
                  </div>
                  <div class="media-body">
                   
                    <h4 class="post-title">
                     <a href="blog/<?= $row['blog_url'] ?>"><?= $row['title'] ?></a>
                    </h4>
                  </div>
               
                </div>
                <?php }  ?>
               
              </div>
            </div>
           
          </div>
        </div>
      </div>
    </section>
    <!-- Blog Part End -->
  </main>
<?php include('include/footer.php');?>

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