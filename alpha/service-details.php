<!DOCTYPE html>
<html class="no-js" lang="zxx">

<?php include 'include/head.php'; ?>
<body>
  <?php
        $url=$_GET['url'];
        $sql="SELECT * FROM `services` WHERE url='$url'";
        $result=mysqli_query($con,$sql);
        $row=mysqli_fetch_assoc($result);
  ?>
  <?php include 'include/header.php'; ?>
  <main class="vs-main">

    <!-- Breadcrumb Start-->
    <div class="vs-breadcrumb overflow-hidden">
      <div class="vs-breadcrumb__bg">
        <img src="assets/img/updated/breadcrum.png" alt="breadcrumb image">
      </div>
      <div class="container">
        <div class="vs-breadcrumb__content wow animate__fadeInUp" data-wow-delay="0.45s">
          <h1><?=$row['title'] ?></h1>
          <div class="vs-breadcrumb__menu">
            <ul>
              <li><a href="index.php">Home</a></li>
              <li>Service</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Service Part Start -->
    <section class="vs-service service-Dpage z-index-common space">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <div class="services-contents">
              <div id="panel-1" class="content-panel active">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="uploads/service/<?= $row['image'] ?>" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2><?= $row['title'] ?></h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p><?= $row['short_description'] ?></p>
                    <h3>Our Approach to Care</h3>
                    <p><?= $row['description'] ?></p>
                    
                  </div>
                </div>
              </div>
              <div id="panel-2" class="content-panel">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="assets/img/service/serD-img1.jpg" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2>General Medicine And Primary Care</h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p>General Medicine and Primary Care focus on providing comprehensive healthcare for individuals and
                      families. Our experienced physicians diagnose, treat, and manage a wide range of medical
                      conditions while emphasizing preventive care and long-term wellness. We serve as the first point
                      of contact for patients seeking reliable, continuous medical support.</p>
                    <h3>Our Approach to Care</h3>
                    <p>We believe in a patient-centered approach that combines accurate diagnosis, clear communication,
                      and personalized treatment plans. Our doctors take time to understand each patient’s medical
                      history and lifestyle to provide effective and sustainable healthcare solutions.</p>
                    <ul>
                      <li><i class="fa-solid fa-badge-check"></i> Common illnesses and infections</li>
                      <li><i class="fa-solid fa-badge-check"></i> Chronic condition as diabetes & hypertnsion</li>
                      <li><i class="fa-solid fa-badge-check"></i> Respiratory and digestive issues</li>
                      <li><i class="fa-solid fa-badge-check"></i> Fever, flu, and seasonal illnesses</li>
                      <li><i class="fa-solid fa-badge-check"></i> General health concerns and routine checkups</li>
                    </ul>

                    <div class="image-box">
                      <img src="assets/img/service/serD-img2.jpg" alt="Doctor visiting patient">
                      <img src="assets/img/service/serD-img3.jpg" alt="Doctor visiting patient">
                    </div>

                    <h3>Preventive & Ongoing Care</h3>
                    <p>Preventive healthcare is a key part of our service. We offer regular health screenings,
                      vaccinations, lifestyle guidance, and follow-up care to help patients maintain good health and
                      detect potential issues early.</p>
                    <ul class="mb-0">
                      <li><i class="fa-solid fa-badge-check"></i> Experienced and qualified physicians</li>
                      <li><i class="fa-solid fa-badge-check"></i> Personalized treatment plans</li>
                      <li><i class="fa-solid fa-badge-check"></i> Trusted, patient-first medical support</li>
                      <li><i class="fa-solid fa-badge-check"></i> Comprehensive and continuous care</li>
                      <li><i class="fa-solid fa-badge-check"></i> Focus on prevention and wellness</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div id="panel-3" class="content-panel">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="assets/img/service/serD-img1.jpg" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2>General Medicine And Primary Care</h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p>General Medicine and Primary Care focus on providing comprehensive healthcare for individuals and
                      families. Our experienced physicians diagnose, treat, and manage a wide range of medical
                      conditions while emphasizing preventive care and long-term wellness. We serve as the first point
                      of contact for patients seeking reliable, continuous medical support.</p>
                    <h3>Our Approach to Care</h3>
                    <p>We believe in a patient-centered approach that combines accurate diagnosis, clear communication,
                      and personalized treatment plans. Our doctors take time to understand each patient’s medical
                      history and lifestyle to provide effective and sustainable healthcare solutions.</p>
                    <ul>
                      <li><i class="fa-solid fa-badge-check"></i> Common illnesses and infections</li>
                      <li><i class="fa-solid fa-badge-check"></i> Chronic condition as diabetes & hypertnsion</li>
                      <li><i class="fa-solid fa-badge-check"></i> Respiratory and digestive issues</li>
                      <li><i class="fa-solid fa-badge-check"></i> Fever, flu, and seasonal illnesses</li>
                      <li><i class="fa-solid fa-badge-check"></i> General health concerns and routine checkups</li>
                    </ul>

                    <div class="image-box">
                      <img src="assets/img/service/serD-img2.jpg" alt="Doctor visiting patient">
                      <img src="assets/img/service/serD-img3.jpg" alt="Doctor visiting patient">
                    </div>

                    <h3>Preventive & Ongoing Care</h3>
                    <p>Preventive healthcare is a key part of our service. We offer regular health screenings,
                      vaccinations, lifestyle guidance, and follow-up care to help patients maintain good health and
                      detect potential issues early.</p>
                    <ul class="mb-0">
                      <li><i class="fa-solid fa-badge-check"></i> Experienced and qualified physicians</li>
                      <li><i class="fa-solid fa-badge-check"></i> Personalized treatment plans</li>
                      <li><i class="fa-solid fa-badge-check"></i> Trusted, patient-first medical support</li>
                      <li><i class="fa-solid fa-badge-check"></i> Comprehensive and continuous care</li>
                      <li><i class="fa-solid fa-badge-check"></i> Focus on prevention and wellness</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div id="panel-4" class="content-panel">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="assets/img/service/serD-img1.jpg" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2>General Medicine And Primary Care</h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p>General Medicine and Primary Care focus on providing comprehensive healthcare for individuals and
                      families. Our experienced physicians diagnose, treat, and manage a wide range of medical
                      conditions while emphasizing preventive care and long-term wellness. We serve as the first point
                      of contact for patients seeking reliable, continuous medical support.</p>
                    <h3>Our Approach to Care</h3>
                    <p>We believe in a patient-centered approach that combines accurate diagnosis, clear communication,
                      and personalized treatment plans. Our doctors take time to understand each patient’s medical
                      history and lifestyle to provide effective and sustainable healthcare solutions.</p>
                    <ul>
                      <li><i class="fa-solid fa-badge-check"></i> Common illnesses and infections</li>
                      <li><i class="fa-solid fa-badge-check"></i> Chronic condition as diabetes & hypertnsion</li>
                      <li><i class="fa-solid fa-badge-check"></i> Respiratory and digestive issues</li>
                      <li><i class="fa-solid fa-badge-check"></i> Fever, flu, and seasonal illnesses</li>
                      <li><i class="fa-solid fa-badge-check"></i> General health concerns and routine checkups</li>
                    </ul>

                    <div class="image-box">
                      <img src="assets/img/service/serD-img2.jpg" alt="Doctor visiting patient">
                      <img src="assets/img/service/serD-img3.jpg" alt="Doctor visiting patient">
                    </div>

                    <h3>Preventive & Ongoing Care</h3>
                    <p>Preventive healthcare is a key part of our service. We offer regular health screenings,
                      vaccinations, lifestyle guidance, and follow-up care to help patients maintain good health and
                      detect potential issues early.</p>
                    <ul class="mb-0">
                      <li><i class="fa-solid fa-badge-check"></i> Experienced and qualified physicians</li>
                      <li><i class="fa-solid fa-badge-check"></i> Personalized treatment plans</li>
                      <li><i class="fa-solid fa-badge-check"></i> Trusted, patient-first medical support</li>
                      <li><i class="fa-solid fa-badge-check"></i> Comprehensive and continuous care</li>
                      <li><i class="fa-solid fa-badge-check"></i> Focus on prevention and wellness</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div id="panel-5" class="content-panel">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="assets/img/service/serD-img1.jpg" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2>General Medicine And Primary Care</h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p>General Medicine and Primary Care focus on providing comprehensive healthcare for individuals and
                      families. Our experienced physicians diagnose, treat, and manage a wide range of medical
                      conditions while emphasizing preventive care and long-term wellness. We serve as the first point
                      of contact for patients seeking reliable, continuous medical support.</p>
                    <h3>Our Approach to Care</h3>
                    <p>We believe in a patient-centered approach that combines accurate diagnosis, clear communication,
                      and personalized treatment plans. Our doctors take time to understand each patient’s medical
                      history and lifestyle to provide effective and sustainable healthcare solutions.</p>
                    <ul>
                      <li><i class="fa-solid fa-badge-check"></i> Common illnesses and infections</li>
                      <li><i class="fa-solid fa-badge-check"></i> Chronic condition as diabetes & hypertnsion</li>
                      <li><i class="fa-solid fa-badge-check"></i> Respiratory and digestive issues</li>
                      <li><i class="fa-solid fa-badge-check"></i> Fever, flu, and seasonal illnesses</li>
                      <li><i class="fa-solid fa-badge-check"></i> General health concerns and routine checkups</li>
                    </ul>

                    <div class="image-box">
                      <img src="assets/img/service/serD-img2.jpg" alt="Doctor visiting patient">
                      <img src="assets/img/service/serD-img3.jpg" alt="Doctor visiting patient">
                    </div>

                    <h3>Preventive & Ongoing Care</h3>
                    <p>Preventive healthcare is a key part of our service. We offer regular health screenings,
                      vaccinations, lifestyle guidance, and follow-up care to help patients maintain good health and
                      detect potential issues early.</p>
                    <ul class="mb-0">
                      <li><i class="fa-solid fa-badge-check"></i> Experienced and qualified physicians</li>
                      <li><i class="fa-solid fa-badge-check"></i> Personalized treatment plans</li>
                      <li><i class="fa-solid fa-badge-check"></i> Trusted, patient-first medical support</li>
                      <li><i class="fa-solid fa-badge-check"></i> Comprehensive and continuous care</li>
                      <li><i class="fa-solid fa-badge-check"></i> Focus on prevention and wellness</li>
                    </ul>
                  </div>
                </div>
              </div>
              <div id="panel-6" class="content-panel">
                <div class="vs-service__wrap">
                  <div class="vs-service__img">
                    <img src="assets/img/service/serD-img1.jpg" alt="Image">
                  </div>
                  <div class="vs-service__Dtxt">
                    <h2>General Medicine And Primary Care</h2>
                    <svg width="120" height="10" viewBox="0 0 120 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        d="M0 2C0 0.89543 0.895431 0 2 0H59.1716C59.702 0 60.2107 0.210714 60.5858 0.585786L66.5858 6.58579C67.8457 7.84572 66.9534 10 65.1716 10H2C0.89543 10 0 9.10457 0 8V2Z"
                        fill="#0E1D4C" />
                      <path
                        d="M73.4142 3.41421C72.1543 2.15428 73.0466 0 74.8284 0H109.172C109.702 0 110.211 0.210714 110.586 0.585786L116.586 6.58579C117.846 7.84572 116.953 10 115.172 10H80.8284C80.298 10 79.7893 9.78929 79.4142 9.41421L73.4142 3.41421Z"
                        fill="#159AAF" />
                    </svg>

                    <p>General Medicine and Primary Care focus on providing comprehensive healthcare for individuals and
                      families. Our experienced physicians diagnose, treat, and manage a wide range of medical
                      conditions while emphasizing preventive care and long-term wellness. We serve as the first point
                      of contact for patients seeking reliable, continuous medical support.</p>
                    <h3>Our Approach to Care</h3>
                    <p>We believe in a patient-centered approach that combines accurate diagnosis, clear communication,
                      and personalized treatment plans. Our doctors take time to understand each patient’s medical
                      history and lifestyle to provide effective and sustainable healthcare solutions.</p>
                    <ul>
                      <li><i class="fa-solid fa-badge-check"></i> Common illnesses and infections</li>
                      <li><i class="fa-solid fa-badge-check"></i> Chronic condition as diabetes & hypertnsion</li>
                      <li><i class="fa-solid fa-badge-check"></i> Respiratory and digestive issues</li>
                      <li><i class="fa-solid fa-badge-check"></i> Fever, flu, and seasonal illnesses</li>
                      <li><i class="fa-solid fa-badge-check"></i> General health concerns and routine checkups</li>
                    </ul>

                    <div class="image-box">
                      <img src="assets/img/service/serD-img2.jpg" alt="Doctor visiting patient">
                      <img src="assets/img/service/serD-img3.jpg" alt="Doctor visiting patient">
                    </div>

                    <h3>Preventive & Ongoing Care</h3>
                    <p>Preventive healthcare is a key part of our service. We offer regular health screenings,
                      vaccinations, lifestyle guidance, and follow-up care to help patients maintain good health and
                      detect potential issues early.</p>
                    <ul class="mb-0">
                      <li><i class="fa-solid fa-badge-check"></i> Experienced and qualified physicians</li>
                      <li><i class="fa-solid fa-badge-check"></i> Personalized treatment plans</li>
                      <li><i class="fa-solid fa-badge-check"></i> Trusted, patient-first medical support</li>
                      <li><i class="fa-solid fa-badge-check"></i> Comprehensive and continuous care</li>
                      <li><i class="fa-solid fa-badge-check"></i> Focus on prevention and wellness</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="widget service-widget mt-40 mt-lg-0">
              <h3>Our Services</h3>
              <nav class="services-nav wow animate__fadeInUp" data-wow-delay="0.5s">
                <?php 
            $sql="SELECT * FROM `services`";
            $result=mysqli_query($con,$sql);
              while($row=mysqli_fetch_assoc($result)){
            ?>
                <h4 class="post-title">
                     <a href="service/<?= $row['url'] ?> "><?= $row['title'] ?></a>
                    </h4>
               
                 <?php }  ?>
              </nav>
            </div>
            
                <div class="widget latestNews-widget">
              <h3 class="wp-block-heading">latest News</h3>
              <div class="latestNews-wrap wow animate__fadeInUp" data-wow-delay="0.2s">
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
    <!-- Service Part End -->
  </main>
<?php include 'include/footer.php'; ?>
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